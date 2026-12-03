<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Destinasi');
    }

    public function index() {
        $kategori = $this->input->get('kategori');

        // Jika kategori dipilih, ambil data sesuai kategori. Jika belum, kosongkan data.
        if (!empty($kategori)) {
            $data['destinasi'] = $this->M_Destinasi->get_by_kategori($kategori);
        } else {
            $data['destinasi'] = array(); 
        }

        $this->load->view('home_view', $data);
    }
}