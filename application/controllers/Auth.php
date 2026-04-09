<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

   public function proses_login() {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $user = $this->db->get_where('user', [
        'username' => $username,
        'password' => $password
    ])->row();

    if($user) {
        $this->session->set_userdata([
            'id' => $user->id,
            'nama' => $user->nama,
            'role' => $user->role,
            'login' => TRUE
        ]);

        if($user->role == 'admin') {
            redirect('admin');
        } else {
            redirect('siswa');
        }

    } else {
        echo "Login gagal.";
    }
}

    public function index() {
        $this->load->view('login');
    }
    public function logout() {
    session_start();
    session_destroy();
    redirect('auth');
}
}