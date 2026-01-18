<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Persediaan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
        
        if (!$this->session->userdata('user_id')) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => 'Session expired']);
                exit;
            }
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Persediaan';
        $data['page'] = 'persediaan';
        $data['products'] = $this->db->get_where('products', ['status' => 'active'])->result();
        
        $this->load->view('templates/header', $data);
        $this->load->view('persediaan/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_all()
    {
        $products = $this->db->select('p.*, c.name as category_name')
            ->from('products p')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.status', 'active')
            ->order_by('p.stock', 'ASC')
            ->get()->result();
        
        echo json_encode(['success' => true, 'data' => $products]);
    }

    public function adjust()
    {
        $product_id = $this->input->post('product_id');
        $type = $this->input->post('type');
        $quantity = (int) $this->input->post('quantity');
        $reason = $this->input->post('reason');
        
        if (!$product_id || !$type || $quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid!']);
            return;
        }
        
        $product = $this->db->get_where('products', ['id' => $product_id])->row();
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan!']);
            return;
        }
        
        $old_stock = $product->stock;
        $new_stock = $old_stock;
        
        switch ($type) {
            case 'increase':
                $new_stock = $old_stock + $quantity;
                break;
            case 'decrease':
                $new_stock = max(0, $old_stock - $quantity);
                break;
            case 'set':
                $new_stock = $quantity;
                break;
        }
        
        // Update product stock
        $this->db->where('id', $product_id)->update('products', ['stock' => $new_stock]);
        
        // Update inventory if exists
        $this->db->where('product_id', $product_id)->update('inventory', ['quantity_on_hand' => $new_stock]);
        
        // Log adjustment (optional - if table exists)
        if ($this->db->table_exists('inventory_adjustments')) {
            $adj_number = 'ADJ-' . date('YmdHis');
            $this->db->insert('inventory_adjustments', [
                'adjustment_number' => $adj_number,
                'product_id' => $product_id,
                'adjustment_type' => $type == 'increase' ? 'increase' : ($type == 'decrease' ? 'decrease' : 'correction'),
                'quantity_before' => $old_stock,
                'quantity_adjusted' => $quantity,
                'quantity_after' => $new_stock,
                'reason' => $reason,
                'adjusted_by' => $this->session->userdata('user_id')
            ]);
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Stok berhasil disesuaikan! ' . $old_stock . ' → ' . $new_stock
        ]);
    }
}
