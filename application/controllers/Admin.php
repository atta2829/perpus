<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();


        if($this->session->userdata('role') != 'admin') {
            redirect('siswa');
        }
    }

    /* ================= DASHBOARD ================= */
    public function index() {

        $data['buku'] = $this->db->get('buku')->result();
        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_peminjaman'] = $this->db->count_all('peminjaman');
        $data['total_user'] = $this->db->count_all('user');

        $this->load->view('admin_dashboard', $data);
    }

    /* ================= PEMINJAMAN ================= */
    public function peminjaman() {

        $data['peminjaman'] = $this->db
            ->select('peminjaman.*, buku.judul, anggota.nama')
            ->from('peminjaman')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
            ->get()
            ->result();

        $this->load->view('admin_peminjaman', $data);
    }

    /* ================= LAPORAN ================= */
    public function laporan() {

        $data['laporan'] = $this->db
            ->select('peminjaman.*, buku.judul, anggota.nama')
            ->from('peminjaman')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
            ->get()
            ->result();

        $this->load->view('admin_laporan', $data);
    }



    /* ================= CRUD BUKU ================= */
    public function tambah() {
        $this->load->view('admin_tambah_buku');
    }

    public function simpan() {
        $this->db->insert('buku', [
            'judul' => $this->input->post('judul'),
            'penulis' => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit'),
            'tahun' => $this->input->post('tahun'),
            'stok' => $this->input->post('stok')
        ]);

        redirect('admin');
    }

    public function edit($id) {
        $data['buku'] = $this->db->get_where('buku', ['id' => $id])->row();
        $this->load->view('admin_edit_buku', $data);
    }

    public function update() {
        $this->db->where('id', $this->input->post('id'));
        $this->db->update('buku', [
            'judul' => $this->input->post('judul'),
            'penulis' => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit'),
            'tahun' => $this->input->post('tahun'),
            'stok' => $this->input->post('stok')
        ]);

        redirect('admin');
    }

    public function hapus($id) {
        $this->db->delete('buku', ['id' => $id]);
        redirect('admin');
    }

    /* ================= PINJAM ================= */
    public function form_pinjam() {

        $data['anggota'] = $this->db->get('anggota')->result();
        $data['buku'] = $this->db->get_where('buku', ['stok >' => 0])->result();

        $this->load->view('admin_transaksi_pinjam', $data);
    }

  public function simpan_peminjaman()
{
    // ambil data dari form
    $anggota_id = $this->input->post('anggota_id');
    $buku_id    = $this->input->post('buku_id');

    // tanggal sekarang
    $tanggal_pinjam = date('Y-m-d');

    // otomatis jatuh tempo +7 hari
    $tanggal_jatuh_tempo = date('Y-m-d', strtotime('+7 days', strtotime($tanggal_pinjam)));

    // data yang disimpan
    $data = [
        'anggota_id' => $anggota_id,
        'buku_id' => $buku_id,
        'tanggal_pinjam' => $tanggal_pinjam,
        'tanggal_jatuh_tempo' => $tanggal_jatuh_tempo,
        'status' => 'dipinjam'
    ];

    // insert ke database
    $this->db->insert('peminjaman', $data);

    // redirect balik
    redirect('admin/peminjaman');
}

    /* ================= ANGGOTA ================= */
 /* ================= ANGGOTA ================= */
/* ================= ANGGOTA ================= */
public function anggota() {

    $data['anggota'] = $this->db->get('anggota')->result();

    $this->load->view('admin_anggota', $data);
}

public function simpan_anggota() {

    $data = [
        'nama' => $this->input->post('nama'),
        'alamat' => $this->input->post('alamat'),
        'no_hp' => $this->input->post('no_hp')
    ];

    $this->db->insert('anggota', $data);

    redirect('admin/anggota'); // ✅ INI YANG BENAR
}

    /* ================= KEMBALI + DENDA ================= */
    public function kembali($id)
    {
        $peminjaman = $this->db->get_where('peminjaman', ['id' => $id])->row();

        if (!$peminjaman) {
            redirect('admin/peminjaman');
            return;
        }

        $tanggal_kembali = date('Y-m-d');
        $tanggal_jatuh_tempo = $peminjaman->tanggal_jatuh_tempo;

        $denda_per_hari = 2000;
        $denda = 0;

        if ($tanggal_jatuh_tempo) {

            $selisih = strtotime($tanggal_kembali) - strtotime($tanggal_jatuh_tempo);
            $hari_terlambat = max(0, floor($selisih / 86400));

            if ($hari_terlambat > 0) {
                $denda = $hari_terlambat * $denda_per_hari;
            }
        }

        // update peminjaman
        $this->db->where('id', $id);
        $this->db->update('peminjaman', [
            'tanggal_kembali' => $tanggal_kembali,
            'denda' => $denda,
            'status' => 'dikembalikan'
        ]);

        // balikkan stok buku
        $this->db->set('stok', 'stok+1', FALSE);
        $this->db->where('id', $peminjaman->buku_id);
        $this->db->update('buku');

        redirect('admin/peminjaman');
    }
    public function form_anggota()
{
    $this->load->view('admin_form_anggota');
}
public function tambah_buku()
{
    $this->load->view('admin_tambah_buku');
}
public function buku()
{
    $keyword = $this->input->get('keyword');

    if ($keyword) {
        $this->db->like('judul', $keyword);
        $this->db->or_like('penulis', $keyword);
    }

    $data['buku'] = $this->db->get('buku')->result();
    $this->load->view('admin_buku', $data);
}


}