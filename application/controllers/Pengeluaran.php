<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengeluaran_model');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');
        $this->form_validation->set_message('greater_than', '{field} harus lebih dari 0.');
    }

    // READ: tampilkan daftar data
    public function index()
    {
        $data['title'] = 'Daftar Pengeluaran';
        $data['pengeluaran'] = $this->Pengeluaran_model->get_all();
        $data['total'] = $this->Pengeluaran_model->get_total();

        $this->load->view('layout/header', $data);
        $this->load->view('pengeluaran/index', $data);
        $this->load->view('layout/footer');
    }

    // CREATE: form tambah + simpan
    public function tambah()
    {
        $this->_set_rules();

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Pengeluaran';
            $this->load->view('layout/header', $data);
            $this->load->view('pengeluaran/form');
            $this->load->view('layout/footer');
        } else {
            $this->Pengeluaran_model->insert($this->_get_input());
            $this->session->set_flashdata('pesan', 'Data berhasil ditambahkan.');
            redirect('pengeluaran');
        }
    }

    // UPDATE: form ubah + simpan perubahan
    public function ubah($id)
    {
        $row = $this->Pengeluaran_model->get_by_id($id);
        if (!$row) {
            show_404();
        }

        $this->_set_rules();

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Ubah Pengeluaran';
            $data['row'] = $row;
            $this->load->view('layout/header', $data);
            $this->load->view('pengeluaran/form', $data);
            $this->load->view('layout/footer');
        } else {
            $this->Pengeluaran_model->update($id, $this->_get_input());
            $this->session->set_flashdata('pesan', 'Data berhasil diubah.');
            redirect('pengeluaran');
        }
    }

    // DELETE
    public function hapus($id)
    {
        $this->Pengeluaran_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data berhasil dihapus.');
        redirect('pengeluaran');
    }

    // Aturan validasi (dipakai tambah & ubah)
    private function _set_rules()
    {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|numeric|greater_than[0]');
    }

    // Ambil data dari form
    private function _get_input()
    {
        return [
            'tanggal'    => $this->input->post('tanggal', TRUE),
            'kategori'   => $this->input->post('kategori', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'nominal'    => $this->input->post('nominal', TRUE),
        ];
    }
}