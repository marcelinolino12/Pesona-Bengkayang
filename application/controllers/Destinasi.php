<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Destinasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Destinasi');
    }

    public function detail($id) {
        // Ambil data berdasarkan id_wisata
        $data['wisata'] = $this->M_Destinasi->get_by_id($id);

        // Jika data tidak ditemukan, alihkan kembali ke beranda
        if (!$data['wisata']) {
            redirect('home');
        }

        // Tampilkan halaman detail_view
        $this->load->view('detail_view', $data);
    }
}