<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_model extends CI_Model {

    private $table = 'sales';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        $this->db->select('s.*, c.name as customer_name, u.xusername');
        $this->db->from('sales s');
        $this->db->join('customers c', 's.customer_id = c.id', 'left');
        $this->db->join('xusers u', 's.user_id = u.xid', 'left');
        $this->db->order_by('s.sale_date', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('s.*, c.name as customer_name, u.xusername');
        $this->db->from('sales s');
        $this->db->join('customers c', 's.customer_id = c.id', 'left');
        $this->db->join('xusers u', 's.user_id = u.xid', 'left');
        $this->db->where('s.id', $id);
        return $this->db->get()->row();
    }

    public function get_items($sales_id)
    {
        $this->db->select('si.*, p.name as product_name, p.code');
        $this->db->from('sales_items si');
        $this->db->join('products p', 'si.product_id = p.id');
        $this->db->where('si.sales_id', $sales_id);
        return $this->db->get()->result();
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

    public function get_next_invoice()
    {
        $date = date('Ymd');
        $this->db->like('invoice_number', $date, 'after');
        $this->db->order_by('invoice_number', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get($this->table)->row();
        
        $next_num = 1;
        if ($result) {
            $last_num = intval(substr($result->invoice_number, -4));
            $next_num = $last_num + 1;
        }
        
        return 'INV-' . $date . '-' . str_pad($next_num, 4, '0', STR_PAD_LEFT);
    }

    public function get_today_sales()
    {
        return $this->db->get_where($this->table, ['sale_date' => date('Y-m-d')])->result();
    }

    public function get_total_sales_today()
    {
        $this->db->select_sum('total_amount');
        $this->db->where('sale_date', date('Y-m-d'));
        $result = $this->db->get($this->table)->row();
        return $result->total_amount ?? 0;
    }
}
