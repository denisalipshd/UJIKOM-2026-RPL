<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Das_anggota extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('status') != "login_anggota"){
            redirect(base_url("login"));
        }
        $this->load->model(['M_buku', 'M_transaksi']);
    }

    public function index() {
        $data['page'] = 'beranda';
        $id = $this->session->userdata('id');
        $data['pinjaman_aktif'] = $this->M_buku->get_pinjaman_aktif($id);
        $data['riwayat_pinjam'] = $this->M_buku->get_riwayat_pinjam($id);

        $this->load->view('v_das_anggota', $data);
    }

    public function cari() {
        $data['page'] = 'cari';
        $keyword = $this->input->get('keyword');

        if($keyword) {
            $this->db->like('judul_buku', $keyword);
            $this->db->or_like('pengarang', $keyword);
        }
        
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('v_cari_buku', $data);
    }

    public function profil() {
        $data['page'] = 'profil';
        $id = $this->session->userdata('id');
        $data['me'] = $this->db->get_where('anggota', ['id_anggota' => $id])->row();
        $this->load->view('v_profil_anggota', $data);
    }

    public function pinjam_buku() {
        $id_buku = $this->input->post('id_buku');
        $id_anggota = $this->session->userdata('id');
        
        $buku = $this->db->get_where('buku', ['id_buku' => $id_buku])->row();

        if($buku && $buku->status == 'tersedia') {
            // Update status buku
            $this->db->where('id_buku', $id_buku);
            $this->db->update('buku', ['status' => 'dipinjam']);

            // Tambahkan data peminjaman
            $data_peminjaman = [
                'id_anggota' => $id_anggota,
                'id_buku' => $id_buku,
                'tgl_pinjam' => $this->input->post('tgl_pinjam'),
                'tgl_kembali' => $this->input->post('tgl_kembali'),
                'status_transaksi' => 'peminjaman'
            ];
            
            $this->M_transaksi->insert_data($data_peminjaman);
            $this->session->set_flashdata('pesan', 'Buku berhasil dipinjam!');
        } else {
            $this->session->set_flashdata('pesan', 'Buku tidak tersedia untuk dipinjam.');
        }

        redirect(base_url('das_anggota/cari'));
    }

    public function selesai($id_transaksi)
    {
        $data_transaksi = $this->db->get_where('transaksi', ['id_transaksi' => $id_transaksi])->row();
        $id_buku = $data_transaksi->id_buku;

        $this->db->where('id_transaksi', $id_transaksi);
        $this->db->update('transaksi', ['status_transaksi' => 'pengembalian']);

        $this->db->where('id_buku', $id_buku);
        $this->db->update('buku', ['status' => 'tersedia']);

        $this->session->set_flashdata('pesan', 'Buku telah dikembalikan!');
        redirect(base_url('das_anggota'));
    }

    public function hapus($id_transaksi)
    {
        $data_transaksi = $this->db->get_where('transaksi', ['id_transaksi' => $id_transaksi])->row();
        if($data_transaksi->status_transaksi == 'peminjaman') {
            $this->db->where('id_buku', $data_transaksi->id_buku);
            $this->db->update('buku', ['status' => 'tersedia']);
        }

        $this->db->where('id_transaksi', $id_transaksi);
        $this->db->delete('transaksi');

        $this->session->set_flashdata('pesan', 'Data Riwayat berhasil dihapus!');
        redirect(base_url('das_anggota'));
    }
}