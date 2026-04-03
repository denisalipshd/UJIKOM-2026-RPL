<?php
defined('BASEPATH') OR exit('No direct script acces allowed');

class Transaksi extends CI_controller {
    public function __construct() {
        parent::__construct();
        if($this->session->userdata('status') != "login_admin"){
            redirect(base_url("login"));
        } 
        $this->load->model(['M_transaksi','M_anggota']);
    }

    public function index() {
        $data['page'] = 'transaksi';
        $data['transaksi'] = $this->M_transaksi->get_data()->result();
        $this->load->view('admin/v_transaksi', $data);
    }

    public function tambah()
    {
        $data['page'] = 'transaksi';
        $data['anggota'] = $this->M_anggota->get_data('anggota')->result();
        $data['buku'] = $this->db->get_where('buku', ['status' => 'tersedia'])->result();
        $this->load->view('admin/v_transaksi_tambah', $data);
    }

    public function tambah_aksi()
    {
        $id_anggota = $this->input->post('id_anggota');
        $id_buku = $this->input->post('id_buku');
        $tgl_pinjam = $this->input->post('tgl_pinjam');
        $tgl_kembali = $this->input->post('tgl_kembali');

        $data = array(
            'id_anggota'  => $id_anggota,
            'id_buku'     => $id_buku,
            'tgl_pinjam'  => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali,
            'status_transaksi' => 'peminjaman'
        );

        $this->M_transaksi->insert_data($data);
        $this->db->where('id_buku', $id_buku);
        $this->db->update('buku', ['status' => 'dipinjam']);

        if($this->db->affected_rows() > 0) {
            $this->session->set_flashdata('pesan', 'Peminjaman berhasil dan status buku telah diperbarui!');
        } else {
            $this->session->set_flashdata('pesan', 'Transaksi berhasil, tapi gagal mengupdate status buku.');
        }

        redirect(base_url('transaksi'));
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
        redirect(base_url('transaksi'));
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

        $this->session->set_flashdata('pesan', 'Data transaksi berhasil dihapus!');
        redirect(base_url('transaksi'));
    }
}