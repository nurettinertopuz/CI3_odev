<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Not_model extends CI_Model {

    private $table = 'ogrenci_not';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_notlar()
    {
        $query = $this->db->get($this->table);
        return $query->result();
    }

    public function get_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    public function insert_not($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_not($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_not($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
