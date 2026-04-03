<?php
defined('BASEPATH') OR exit('No direct script acces allowed');

class Anggota extends CI_controller {
    public function __construct() {
        parent::__construct();
        if($this->session->userdata('status') != "login_admin") {
            redirect(base_url("login"));
        } 
        $this->load->model('M_anggota');
    }

    public function index() {
        $data['page'] = 'anggota';
        $data['anggota'] = $this->M_anggota->get_data('anggota')->result();
        $this->load->view('admin/v_anggota', $data);
    }

    public function tambah() {
        $data['page'] = 'anggota';
        $this->load->view('admin/v_anggota_tambah', $data);
    }

    public function tambah_aksi() {
        $nama_anggota = $this->input->post('nama_anggota');
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        $nis = $this->input->post('nis');
        $kelas = $this->input->post('kelas');

        $data = array(
            'nama_anggota' => $nama_anggota,
            'username'     => $username,
            'password'     => $password,
            'nis'          => $nis,
            'kelas'        => $kelas
        );

        $this->M_anggota->insert_data($data, 'anggota');
        $this->session->set_flashdata('pesan', 'Data anggota berhasil di tambahkan!');
        redirect(base_url('anggota'));
    }

    public function edit($id_anggota) {
        $where = array('id_anggota' => $id_anggota);
        $data['page'] = 'anggota';
        $data['anggota'] = $this->M_anggota->edit_data($where, 'anggota')->row();
        $this->load->view('admin/v_anggota_edit', $data);
    }

    public function update_aksi() {
        $id_anggota = $this->input->post('id_anggota');
        $nama_anggota = $this->input->post('nama_anggota');
        $username = $this->input->post('username');
        $nis = $this->input->post('nis');
        $kelas = $this->input->post('kelas');

        $where = array(
            'id_anggota' => $id_anggota
        );

        $data = array(
            'nama_anggota' => $nama_anggota,
            'username'     => $username,
            'nis'          => $nis,
            'kelas'        => $kelas
        );

        if($this->input->post('password') != '') {
            $data['password'] = md5($this->input->post('password'));
        }
        
        $this->M_anggota->update_data($where, $data, 'anggota');
        $this->session->set_flashdata('pesan', 'Data anggota berhasil di update!');
        redirect(base_url('anggota'));
    }

    public function hapus($id_anggota)
    {
        $where = array(
            'id_anggota' => $id_anggota
        );

        $this->M_anggota->hapus_data($where, 'anggota');
        $this->session->set_flashdata('pesan', 'Data anggota berhasil di hapus!');
        redirect(base_url('anggota'));
    }
}