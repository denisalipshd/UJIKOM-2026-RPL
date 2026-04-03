<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_login');
    }

    public function index() {
        if($this->session->userdata('status') == "login_admin") {
            redirect(base_url("admin"));
        } else if($this->session->userdata('status') == "login_anggota") {
            redirect(base_url("das_anggota"));
        }
        
        $this->load->view('v_login');
    }

    public function aksi_login() {
        $username = htmlspecialchars($this->input->post('username'));
        $password = htmlspecialchars($this->input->post('password'));
        $level = $this->input->post('level');

        $where = array(
            'username' => $username,
            'password' => md5($password)
        );

        if ($level == "admin"){
            $cek = $this->M_login->cek_login("admin",$where);
            $tujuan = "admin";
            $status = "login_admin";
        } else {
            $cek = $this->M_login->cek_login("anggota",$where);
            $tujuan = "das_anggota";
            $status = "login_anggota";
        }   

        if ($cek->num_rows() > 0) {
            
            $data_user = $cek->row();
            if ($status == "login_admin") {
                $id = $data_user->id_admin; 
            } else {
                $id = $data_user->id_anggota;
            }
            
            
            $data_session = array(
                'username' => $username,
                'status' => $status,
                'id' => $id
            );

            $this->session->set_userdata($data_session);
            redirect(base_url($tujuan));
        } else {
            $this->session->set_flashdata('pesan', 'Username atau Password salah!');
            redirect(base_url('login'));
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url('login'));
    }
}