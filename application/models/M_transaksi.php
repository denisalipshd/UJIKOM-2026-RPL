<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model {
    public function get_data()
    {
        $this->db->select('transaksi.*, buku.cover, buku.judul_buku, anggota.nama_anggota');
        $this->db->from('transaksi');
        $this->db->join('buku', 'transaksi.id_buku = buku.id_buku');
        $this->db->join('anggota', 'transaksi.id_anggota = anggota.id_anggota');
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get();
    }

    public function insert_data($data)
    {
        $this->db->insert('transaksi', $data);
    }
}