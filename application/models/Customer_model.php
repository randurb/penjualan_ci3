<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    private $table = 'customers';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_active()
    {
        return $this->db->get_where($this->table, ['status' => 'active'])->result();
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

    public function get_next_code()
    {
        $this->db->select_max('id');
        $result = $this->db->get($this->table)->row();
        $next_id = intval($result->id) + 1;
        return 'CST-' . str_pad($next_id, 5, '0', STR_PAD_LEFT);
    }
}
