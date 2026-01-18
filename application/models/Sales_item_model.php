<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_item_model extends CI_Model {

    private $table = 'sales_items';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function get_by_sales($sales_id)
    {
        return $this->db->get_where($this->table, ['sales_id' => $sales_id])->result();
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

    public function delete_by_sales($sales_id)
    {
        return $this->db->delete($this->table, ['sales_id' => $sales_id]);
    }
}
