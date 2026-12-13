<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model {

    private $table = 'pengeluaran';

    public function get_all()
    {
        return $this->db->order_by('tanggal', 'DESC')->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function get_total()
    {
        $row = $this->db->select_sum('nominal', 'total')->get($this->table)->row();
        return $row->total ? $row->total : 0;
    }

    public function get_per_kategori()
    {
        return $this->db->select('kategori, SUM(nominal) AS total')
                        ->group_by('kategori')
                        ->order_by('total', 'DESC')
                        ->get($this->table)->result();
    }
}