<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_buku extends CI_Model {

    public function get_data($table) {
        return $this->db->get($table);
    }

    public function insert_data($data, $table) {
        $this->db->insert($table, $data);
    }

    public function edit_data($where, $table) {
        return $this->db->get_where($table, $where);
    }

    public function update_data($where, $data, $table) {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    public function hapus_data($where, $table) {
        $this->db->where($where);
        $this->db->delete($table);
    }

    public function get_pinjaman_aktif($id_user) {
        $this->db->select('transaksi.*, buku.cover, buku.judul_buku, buku.pengarang');
        $this->db->from('transaksi');
        $this->db->join('buku', 'transaksi.id_buku = buku.id_buku');
        $this->db->where('transaksi.id_anggota', $id_user);
        $this->db->where('transaksi.status_transaksi', 'peminjaman');
        return $this->db->get()->result();
    }
    
    public function get_riwayat_pinjam($id_user) {
        $this->db->select('transaksi.*, buku.cover, buku.judul_buku, buku.pengarang');
        $this->db->from('transaksi');
        $this->db->join('buku', 'transaksi.id_buku = buku.id_buku');
        $this->db->where('transaksi.id_anggota', $id_user);
        $this->db->where('transaksi.status_transaksi', 'pengembalian');
        $this->db->order_by('id_transaksi', 'DESC');
        $this->db->limit(5); 
        return $this->db->get()->result();
    }
}