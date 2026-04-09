<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if(!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index() {
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('siswa_dashboard', $data);
    }
    public function pinjam($id_buku) {

    $id_user = $this->session->userdata('id');

    // ambil anggota berdasarkan user
    $anggota = $this->db->get_where('anggota', ['user_id' => $id_user])->row();

    if(!$anggota) {
        echo "Data anggota tidak ditemukan.";
        return;
    }

    // insert ke peminjaman
    $this->db->insert('peminjaman', [
        'anggota_id' => $anggota->id,
        'buku_id' => $id_buku,
        'tanggal_pinjam' => date('Y-m-d'),
        'status' => 'dipinjam'
    ]);

    // kurangi stok buku
    $this->db->set('stok', 'stok-1', FALSE);
    $this->db->where('id', $id_buku);
    $this->db->update('buku');

    redirect('siswa');
}
public function pinjaman() {

    $id_user = $this->session->userdata('id');

    $anggota = $this->db->get_where('anggota', ['user_id' => $id_user])->row();

    $this->db->select('peminjaman.*, buku.judul');
    $this->db->from('peminjaman');
    $this->db->join('buku', 'buku.id = peminjaman.buku_id');
    $this->db->where('anggota_id', $anggota->id);
    $this->db->where('status', 'dipinjam');

    $data['pinjam'] = $this->db->get()->result();

    $this->load->view('siswa_pinjaman', $data);
}
public function kembali($id_peminjaman) {

    // ambil data peminjaman
    $pinjam = $this->db->get_where('peminjaman', ['id' => $id_peminjaman])->row();

    // hitung selisih hari
    $tgl_pinjam = strtotime($pinjam->tanggal_pinjam);
    $tgl_sekarang = strtotime(date('Y-m-d'));

    $hari = ($tgl_sekarang - $tgl_pinjam) / (60*60*24);

    // aturan: max 7 hari
    $denda = 0;
    if($hari > 7) {
        $denda = ($hari - 7) * 1000;
    }

    // insert ke pengembalian
    $this->db->insert('pengembalian', [
        'peminjaman_id' => $id_peminjaman,
        'tanggal_kembali' => date('Y-m-d'),
        'denda' => $denda
    ]);

    // update status peminjaman
    $this->db->where('id', $id_peminjaman);
    $this->db->update('peminjaman', ['status' => 'kembali']);

    // balikin stok
    $this->db->set('stok', 'stok+1', FALSE);
    $this->db->where('id', $pinjam->buku_id);
    $this->db->update('buku');

    echo "Buku dikembalikan. Denda: Rp " . $denda;
}
}