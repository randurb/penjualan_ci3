<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan extends CI_Controller {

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
        $data['title'] = 'Penjualan';
        $data['page'] = 'penjualan';
        $data['customers'] = $this->db->get_where('customers', ['status' => 'active'])->result();
        $data['products'] = $this->db->where('status', 'active')->where('stock >', 0)->get('products')->result();
        
        $this->load->view('templates/header', $data);
        $this->load->view('penjualan/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_all()
    {
        $sales = $this->db->select('s.*, c.name as customer_name')
            ->from('sales s')
            ->join('customers c', 'c.id = s.customer_id', 'left')
            ->order_by('s.id', 'DESC')
            ->get()->result();
        
        echo json_encode(['success' => true, 'data' => $sales]);
    }

    public function get($id)
    {
        $sale = $this->db->select('s.*, c.name as customer_name')
            ->from('sales s')
            ->join('customers c', 'c.id = s.customer_id', 'left')
            ->where('s.id', $id)
            ->get()->row();
        
        $items = $this->db->select('si.*, p.name as product_name, p.code as product_code')
            ->from('sales_items si')
            ->join('products p', 'p.id = si.product_id')
            ->where('si.sales_id', $id)
            ->get()->result();
        
        echo json_encode(['success' => true, 'data' => $sale, 'items' => $items]);
    }

    public function store()
    {
        $items = json_decode($this->input->post('items'), true);
        
        if (empty($items)) {
            echo json_encode(['success' => false, 'message' => 'Tambahkan minimal 1 item!']);
            return;
        }
        
        $today = date('Y-m-d');
        $count = $this->db->where('DATE(sale_date)', $today)->count_all_results('sales') + 1;
        $invoice = 'INV-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        
        $total_items = 0;
        $total_amount = 0;
        
        foreach ($items as $item) {
            $total_items += $item['qty'];
            $total_amount += $item['subtotal'];
        }
        
        $sales_data = [
            'invoice_number' => $invoice,
            'customer_id' => $this->input->post('customer_id'),
            'user_id' => $this->session->userdata('user_id'),
            'sale_date' => $today,
            'total_items' => $total_items,
            'subtotal' => $total_amount,
            'total_amount' => $total_amount,
            'payment_method' => $this->input->post('payment_method') ?: 'cash',
            'status' => 'completed',
            'notes' => $this->input->post('notes')
        ];
        
        $this->db->insert('sales', $sales_data);
        $sales_id = $this->db->insert_id();
        
        foreach ($items as $item) {
            $item_data = [
                'sales_id' => $sales_id,
                'product_id' => $item['product_id'],
                'quantity' => $item['qty'],
                'unit_price' => $item['price'],
                'subtotal' => $item['subtotal']
            ];
            $this->db->insert('sales_items', $item_data);
            
            // Update stock
            $this->db->set('stock', 'stock - ' . $item['qty'], FALSE);
            $this->db->where('id', $item['product_id']);
            $this->db->update('products');
            
            // Update inventory
            $this->db->set('quantity_on_hand', 'quantity_on_hand - ' . $item['qty'], FALSE);
            $this->db->where('product_id', $item['product_id']);
            $this->db->update('inventory');
        }
        
        echo json_encode(['success' => true, 'message' => 'Penjualan berhasil! Invoice: ' . $invoice]);
    }
}
