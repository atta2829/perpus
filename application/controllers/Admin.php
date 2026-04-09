<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // wajib login
        if(!$this->session->userdata('login')) {
            redirect('auth');
        }

        // hanya admin
        if($this->session->userdata('role') != 'admin') {
            redirect('siswa'); // ⬅️ balik ke siswa, bukan error
        }
    }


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

    public function hapus($id) {
        $this->db->delete('buku', ['id' => $id]);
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
public function peminjaman() {
    $this->db->select('peminjaman.*, buku.judul, anggota.nama');
    $this->db->from('peminjaman');
    $this->db->join('buku', 'buku.id = peminjaman.buku_id');
    $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id');

    $data['pinjam'] = $this->db->get()->result();

    $this->load->view('admin_peminjaman', $data);
}
public function laporan() {
    $this->db->select('peminjaman.*, buku.judul, anggota.nama');
    $this->db->from('peminjaman');
    $this->db->join('buku', 'buku.id = peminjaman.buku_id');
    $this->db->join('anggota', 'anggota.id = peminjaman.anggota_id');

    $data['laporan'] = $this->db->get()->result();

    $this->load->view('admin_laporan', $data);
}
public function index() {

    $data['buku'] = $this->db->get('buku')->result();
    $data['total_buku'] = $this->db->count_all('buku');
    $data['total_pinjam'] = $this->db->count_all('peminjaman');

    $this->load->view('admin_dashboard', $data);
}
public function user() {
    $data['user'] = $this->db->get_where('user', ['role' => 'siswa'])->result();
    $this->load->view('admin_user', $data);
}
}