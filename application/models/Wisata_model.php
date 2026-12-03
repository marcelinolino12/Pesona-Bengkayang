<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wisata_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Memuat database secara manual agar $this->db selalu siap digunakan
        $this->load->database();
    }

    public function get_all_wisata() {
        return $this->db->get('destinasi')->result_array();
    }

    public function get_wisata_by_id($id) {
        return $this->db->get_where('destinasi', array('id_wisata' => $id))->row_array();
    }

    public function get_filtered_wisata($kategori) {
        if($kategori == 'Semua' || empty($kategori)) {
            return $this->get_all_wisata();
        } else {
            return $this->db->get_where('destinasi', array('kategori' => $kategori))->result_array();
        }
    }
}