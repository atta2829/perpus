<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if($this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
    }

    /* ================= DASHBOARD ================= */
    public function index() {

        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_peminjaman'] = $this->db->count_all('peminjaman');
        $data['total_user'] = $this->db->count_all('user');

        $this->load->view('admin/dashboard', $data);
    }

    /* ================= BUKU ================= */
    public function buku()
    {
        $keyword = $this->input->get('keyword');

        if ($keyword) {
            $this->db->like('judul', $keyword);
            $this->db->order_by("judul LIKE '$keyword'", 'DESC', false);
        }

        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('admin/buku', $data);
    }

   public function tambah_buku()
{
    $this->load->view('admin/admin_tambah_buku');
}

public function simpan()
{
    $config['upload_path']   = 'assets/upload/img/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    $cover = 'default.png';

    if ($this->upload->do_upload('cover')) {
        $file = $this->upload->data();
        $cover = $file['file_name'];
    }

    $this->db->insert('buku', [
        'judul' => $this->input->post('judul'),
        'penulis' => $this->input->post('penulis'),
        'penerbit' => $this->input->post('penerbit'),
        'tahun' => $this->input->post('tahun'),
        'stok' => $this->input->post('stok'),
        'cover' => $cover
    ]);

    redirect('admin/buku');
}
    public function edit_buku($id)
    {
        $data['buku'] = $this->db->get_where('buku', ['id' => $id])->row();
        $this->load->view('admin/edit_buku', $data);
    }

    public function update_buku()
    {
        $this->db->where('id', $this->input->post('id'));
        $this->db->update('buku', [
            'judul' => $this->input->post('judul'),
            'penulis' => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit'),
            'tahun' => $this->input->post('tahun'),
            'stok' => $this->input->post('stok')
        ]);

        redirect('admin/buku');
    }

    public function hapus_buku($id)
    {
        $this->db->delete('buku', ['id' => $id]);
        redirect('admin/buku');
    }

    /* ================= PEMINJAMAN ================= */
    public function peminjaman()
    {
        $data['peminjaman'] = $this->db
            ->select('peminjaman.*, buku.judul, anggota.nama')
            ->from('peminjaman')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
            ->get()
            ->result();

        $this->load->view('admin/peminjaman', $data);
    }

    public function form_pinjam()
    {
        $data['anggota'] = $this->db->get('anggota')->result();
        $data['buku'] = $this->db->get_where('buku', ['stok >' => 0])->result();

        $this->load->view('admin/transaksi_pinjam', $data);
    }

    public function simpan_peminjaman()
    {
        $buku_id = $this->input->post('buku_id');

        $data = [
            'anggota_id' => $this->input->post('anggota_id'),
            'buku_id' => $buku_id,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_jatuh_tempo' => date('Y-m-d', strtotime('+7 days')),
            'status' => 'dipinjam'
        ];

        $this->db->insert('peminjaman', $data);

        // kurangi stok
        $this->db->set('stok', 'stok-1', FALSE);
        $this->db->where('id', $buku_id);
        $this->db->update('buku');

        redirect('admin/peminjaman');
    }

    public function kembali($id)
    {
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
    public function anggota()
    {
        $data['anggota'] = $this->db->get('anggota')->result();
        $this->load->view('admin/anggota', $data);
    }

    public function form_anggota()
    {
        $this->load->view('admin/form_anggota');
    }

    public function simpan_anggota()
    {
        $this->db->insert('anggota', [
            'nama' => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp')
        ]);

        redirect('admin/anggota');
    }
    
}