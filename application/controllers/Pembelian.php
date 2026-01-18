<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembelian extends CI_Controller {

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
        $data['title'] = 'Pembelian';
        $data['page'] = 'pembelian';
        $data['suppliers'] = $this->db->get_where('suppliers', ['status' => 'active'])->result();
        $data['products'] = $this->db->get_where('products', ['status' => 'active'])->result();
        
        $this->load->view('templates/header', $data);
        $this->load->view('pembelian/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_all()
    {
        $purchases = $this->db->select('p.*, s.name as supplier_name')
            ->from('purchases p')
            ->join('suppliers s', 's.id = p.supplier_id', 'left')
            ->order_by('p.id', 'DESC')
            ->get()->result();
        
        echo json_encode(['success' => true, 'data' => $purchases]);
    }

    public function get($id)
    {
        $purchase = $this->db->select('p.*, s.name as supplier_name')
            ->from('purchases p')
            ->join('suppliers s', 's.id = p.supplier_id', 'left')
            ->where('p.id', $id)
            ->get()->row();
        
        $items = $this->db->select('pi.*, pr.name as product_name, pr.code as product_code')
            ->from('purchase_items pi')
            ->join('products pr', 'pr.id = pi.product_id')
            ->where('pi.purchase_id', $id)
            ->get()->result();
        
        echo json_encode(['success' => true, 'data' => $purchase, 'items' => $items]);
    }

    public function store()
    {
        $items = json_decode($this->input->post('items'), true);
        
        if (empty($items)) {
            echo json_encode(['success' => false, 'message' => 'Tambahkan minimal 1 item!']);
            return;
        }
        
        $today = date('Y-m-d');
        $count = $this->db->where('DATE(purchase_date)', $today)->count_all_results('purchases') + 1;
        $po_number = 'PO-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        
        $total_items = 0;
        $total_amount = 0;
        
        foreach ($items as $item) {
            $total_items += $item['qty'];
            $total_amount += $item['subtotal'];
        }
        
        $purchase_data = [
            'purchase_number' => $po_number,
            'supplier_id' => $this->input->post('supplier_id'),
            'user_id' => $this->session->userdata('user_id'),
            'purchase_date' => $today,
            'total_items' => $total_items,
            'subtotal' => $total_amount,
            'total_amount' => $total_amount,
            'payment_status' => $this->input->post('payment_status') ?: 'unpaid',
            'status' => 'received',
            'notes' => $this->input->post('notes')
        ];
        
        $this->db->insert('purchases', $purchase_data);
        $purchase_id = $this->db->insert_id();
        
        foreach ($items as $item) {
            $item_data = [
                'purchase_id' => $purchase_id,
                'product_id' => $item['product_id'],
                'quantity' => $item['qty'],
                'unit_cost' => $item['cost'],
                'subtotal' => $item['subtotal']
            ];
            $this->db->insert('purchase_items', $item_data);
            
            // Update stock (tambah)
            $this->db->set('stock', 'stock + ' . $item['qty'], FALSE);
            $this->db->where('id', $item['product_id']);
            $this->db->update('products');
            
            // Update inventory (tambah)
            $this->db->set('quantity_on_hand', 'quantity_on_hand + ' . $item['qty'], FALSE);
            $this->db->where('product_id', $item['product_id']);
            $this->db->update('inventory');
        }
        
        echo json_encode(['success' => true, 'message' => 'Pembelian berhasil! PO: ' . $po_number]);
    }
}
