<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function login() {
        $this->load->view('auth/login');
    }

    public function proses_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->db->get_where('user', [
            'username' => $username,
            'password' => $password
        ])->row();

        if ($user) {

            $this->session->set_userdata([
                'id'    => $user->id,
                'nama'  => $user->nama,
                'role'  => $user->role,
                'login' => TRUE
            ]);

            // redirect berdasarkan role
            if ($user->role == 'admin') {
                redirect('admin');
            } else {
                redirect('siswa');
            }

        } else {
            echo "Login gagal.";
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}