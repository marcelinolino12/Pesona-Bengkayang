<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wisata extends CI_Controller {

    public function index()
    {
        $this->load->view('home_view');
    }

    public function kuis()
    {
        $this->load->view('kuis_view');
    }
}