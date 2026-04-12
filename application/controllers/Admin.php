<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // security gate
        if (!$this->session->userdata('login') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
    }

    /* ================= DASHBOARD ================= */
   public function index() {

    // total buku
    $data['total_buku'] = $this->db->count_all('buku');

    // total anggota
    $data['total_anggota'] = $this->db->count_all('anggota');

    // transaksi dipinjam (pending)
    $this->db->where('status', 'dipinjam');
    $data['pending'] = $this->db->count_all_results('peminjaman');

    // total laporan (anggap dari peminjaman semua)
    $data['laporan'] = $this->db->count_all('peminjaman');

    $this->load->view('admin/dashboard', $data);
}

    /* ================= BUKU ================= */
public function buku() {

    // ambil input
    $keyword  = $this->input->get('keyword');
    $kategori = $this->input->get('kategori');
    $status   = $this->input->get('status');

    // ================= QUERY BUKU =================
    $this->db->from('buku');

    // search judul
    if ($keyword) {
        $this->db->like('judul', $keyword);
    }

    // filter kategori (pastikan kolom ada di DB)
    if ($kategori) {
        $this->db->where('kategori', $kategori);
    }

    // filter status
    if ($status == 'available') {
        $this->db->where('stok >', 0);
    }

    if ($status == 'habis') {
        $this->db->where('stok', 0);
    }

    // ambil data buku
    $data['buku'] = $this->db->get()->result();


    // ================= STATISTIK =================

    // total buku
    $data['total_buku'] = $this->db->count_all('buku');

    // available
    $this->db->where('stok >', 0);
    $data['available'] = $this->db->count_all_results('buku');

    // habis
    $this->db->where('stok', 0);
    $data['habis'] = $this->db->count_all_results('buku');

    // dipinjam
    $this->db->where('status', 'dipinjam');
    $data['dipinjam'] = $this->db->count_all_results('peminjaman');

    // overdue
    $this->db->where('status', 'dipinjam');
    $this->db->where('tanggal_jatuh_tempo <', date('Y-m-d'));
    $data['overdue'] = $this->db->count_all_results('peminjaman');


    // ================= VIEW =================
    $this->load->view('admin/buku', $data);
    if ($kategori) {
    $this->db->where('kategori', $kategori);
}
}

    public function tambah_buku() {
        $this->load->view('admin/tambah_buku');
    }

    public function simpan() {

        $this->db->insert('buku', [
            'judul'    => $this->input->post('judul'),
            'penulis'  => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit'),
            'tahun'    => $this->input->post('tahun'),
            'stok'     => $this->input->post('stok'),
            'cover'    => 'default.png'
        ]);

        redirect('admin/buku');
        $this->db->insert('buku', [
    'judul'    => $this->input->post('judul'),
    'penulis'  => $this->input->post('penulis'),
    'penerbit' => $this->input->post('penerbit'),
    'tahun'    => $this->input->post('tahun'),
    'stok'     => $this->input->post('stok'),
    'kategori' => $this->input->post('kategori'),
    'cover'    => 'default.png'
]);
    }

    public function edit_buku($id) {

        $data['buku'] = $this->db->get_where('buku', ['id' => $id])->row();
        $this->load->view('admin/edit_buku', $data);
    }

  public function update_buku() {

    $id = $this->input->post('id');

    if (!$id) {
        redirect('admin/buku');
    }

    $data = [
        'judul'    => $this->input->post('judul'),
        'penulis'  => $this->input->post('penulis'),
        'penerbit' => $this->input->post('penerbit'),
        'tahun'    => $this->input->post('tahun'),
        'stok'     => $this->input->post('stok')
    ];

    $this->db->where('id', $id);
    $this->db->update('buku', $data);

    redirect('admin/buku');
}
    public function hapus_buku($id) {

        $this->db->delete('buku', ['id' => $id]);
        redirect('admin/buku');
    }

    /* ================= PEMINJAMAN ================= */
 public function transaksi() {

    $this->db->select('peminjaman.*, buku.judul, anggota.nama');
    $this->db->from('peminjaman');
    $this->db->join('buku', 'buku.id = peminjaman.buku_id');
    $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id');

    $data['transaksi'] = $this->db->get()->result();

    $this->load->view('admin/transaksi', $data);
}

    public function form_pinjam() {

        $data['anggota'] = $this->db->get('anggota')->result();
        $data['buku'] = $this->db->get_where('buku', ['stok >' => 0])->result();

        $this->load->view('admin/transaksi_pinjam', $data);
    }

    public function simpan_peminjaman() {

        $buku_id = $this->input->post('buku_id');

        $this->db->insert('peminjaman', [
            'anggota_id' => $this->input->post('anggota_id'),
            'buku_id' => $buku_id,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_jatuh_tempo' => date('Y-m-d', strtotime('+7 days')),
            'status' => 'dipinjam'
        ]);

        // kurangi stok
        $this->db->set('stok', 'stok-1', FALSE);
        $this->db->where('id', $buku_id);
        $this->db->update('buku');

        redirect('admin/peminjaman');
    }

    public function kembali($id) {

        $p = $this->db->get_where('peminjaman', ['id' => $id])->row();

        $telat = max(0, floor((strtotime(date('Y-m-d')) - strtotime($p->tanggal_jatuh_tempo)) / 86400));
        $denda = $telat * 2000;

        $this->db->where('id', $id);
        $this->db->update('peminjaman', [
            'tanggal_kembali' => date('Y-m-d'),
            'denda' => $denda,
            'status' => 'dikembalikan'
        ]);

        // tambah stok
        $this->db->set('stok', 'stok+1', FALSE);
        $this->db->where('id', $p->buku_id);
        $this->db->update('buku');

        redirect('admin/peminjaman');
    }

    /* ================= ANGGOTA ================= */
    public function anggota() {

        $data['anggota'] = $this->db->get('anggota')->result();
        $this->load->view('admin/anggota', $data);
    }

    public function form_anggota() {
        $this->load->view('admin/form_anggota');
    }

    public function simpan_anggota() {

        $this->db->insert('anggota', [
            'nama'   => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'no_hp'  => $this->input->post('no_hp')
        ]);

        redirect('admin/anggota');
    }
        /* ================= LAPORAN ================= */
    public function laporan() {

        $this->db->select('peminjaman.*, buku.judul, anggota.nama');
        $this->db->from('peminjaman');
        $this->db->join('buku', 'buku.id = peminjaman.buku_id');
        $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id');

        $data['laporan'] = $this->db->get()->result();

        $this->load->view('admin/laporan', $data);
    }

    /* ================= HISTORY ================= */
    public function history() {

        $this->db->where('status', 'dikembalikan');
        $data['history'] = $this->db->get('peminjaman')->result();

        $this->load->view('admin/history', $data);
    }
}