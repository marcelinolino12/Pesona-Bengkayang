<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Destinasi extends CI_Model {

    public function get_data() {
        return $this->db->get('destinasi')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('destinasi', ['id_wisata' => $id])->row();
    }

    public function get_by_kategori($kategori) {
        return $this->db->get_where('destinasi', ['kategori' => $kategori])->result();
    }
}