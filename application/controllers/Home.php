<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengeluaran_model');
    }

    public function index()
    {
        $data['title']    = 'Beranda';
        $data['total']    = $this->Pengeluaran_model->get_total();
        $data['jumlah']   = $this->db->count_all('pengeluaran');
        $data['terbaru']  = array_slice($this->Pengeluaran_model->get_all(), 0, 5);
        $data['kategori'] = $this->Pengeluaran_model->get_per_kategori();

        $this->load->view('layout/header', $data);
        $this->load->view('home', $data);
        $this->load->view('layout/footer');
    }
}