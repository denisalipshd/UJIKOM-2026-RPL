<?php
defined('BASEPATH') OR exit('No direct script acces allowed');

class Buku extends CI_controller {
    public function __construct() {
        parent::__construct();
        if($this->session->userdata('status') != "login_admin"){
            redirect(base_url("login"));
        } 
        $this->load->model('M_buku');
    }

    public function index() {
        $data['page'] = 'buku';
        $data['buku'] = $this->M_buku->get_data('buku')->result();
        $this->load->view('admin/v_buku', $data);
    }

    public function tambah() {
        $data['page'] = 'buku';
        $this->load->view('admin/v_buku_tambah', $data);
    }

    public function tambah_aksi() {
        $judul_buku = $this->input->post('judul_buku');
        $pengarang = $this->input->post('pengarang');
        $penerbit = $this->input->post('penerbit');
        $tahun_terbit = $this->input->post('tahun_terbit');

        // Handle file upload
        $config['upload_path'] = './assets/img/buku/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048; 

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('cover')) {
            $error = $this->upload->display_errors();
            `<script>alert('Gagal mengupload cover buku: $error');</script>`;
            return;
        }

        $fileData = $this->upload->data();
        $cover = $fileData['file_name'];

        $data = [
            'judul_buku' => $judul_buku,
            'pengarang' => $pengarang,
            'penerbit' => $penerbit,
            'tahun_terbit' => $tahun_terbit,
            'cover' => $cover,
            'status' => 'tersedia'
        ];

        $this->M_buku->insert_data($data, 'buku');
        $this->session->set_flashdata('pesan', 'Data buku berhasil di tambahkan!');
        redirect(base_url('buku'));
    }

    public function edit($id_buku) {
        $where = array('id_buku' => $id_buku);
        $data['page'] = 'buku';
        $data['buku'] = $this->M_buku->edit_data($where, 'buku')->row();
        $this->load->view('admin/v_buku_edit', $data);
    }

    public function update_aksi() {
        $id_buku = $this->input->post('id_buku');
        $judul = $this->input->post('judul_buku');
        $pengarang = $this->input->post('pengarang');
        $penerbit = $this->input->post('penerbit');
        $tahun_terbit = $this->input->post('tahun_terbit');
        $status = $this->input->post('status');

        if (!empty($_FILES['cover']['name'])) {
            // Handle file upload
            $config['upload_path'] = './assets/img/buku/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;
    
            $this->load->library('upload', $config);
    
            if ($this->upload->do_upload('cover')) {
                // hapus foto buku lama jika ada
                $buku = $this->db->get_where('buku', ['id_buku' => $id_buku])->row();
                if ($buku && file_exists('./assets/img/buku/' . $buku->cover)) {
                    unlink('./assets/img/buku/' . $buku->cover);
                }
    
                $fileData = $this->upload->data();
                $cover = $fileData['file_name'];
    
                $data = array(
                    'judul_buku'    => $judul,
                    'pengarang'     => $pengarang,
                    'penerbit'      => $penerbit,
                    'tahun_terbit'  => $tahun_terbit,
                    'status'        => $status,
                    'cover'         => $cover
                );
            }
        } else {
            $data = array(
                'judul_buku'    => $judul,
                'pengarang'     => $pengarang,
                'penerbit'      => $penerbit,
                'tahun_terbit'  => $tahun_terbit,
                'status'        => $status
            );
        }

        $where = array(
            'id_buku' => $id_buku
        );
        
        $this->M_buku->update_data($where, $data, 'buku');
        $this->session->set_flashdata('pesan', 'Data buku berhasil di update!');
        redirect(base_url('buku'));
    }

    public function hapus($id_buku)
    {
        // hapus foto buku lama jika ada
        $buku = $this->db->get_where('buku', ['id_buku' => $id_buku])->row();
        if ($buku && file_exists('./assets/img/buku/' . $buku->cover)) {
            unlink('./assets/img/buku/' . $buku->cover);
        }
        
        $where = array(
            'id_buku' => $id_buku
        );

        $this->M_buku->hapus_data($where, 'buku');
        $this->session->set_flashdata('pesan', 'Data buku berhasil di hapus!');
        redirect(base_url('buku'));
    }
}