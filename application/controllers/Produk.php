<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
        
        if (!$this->session->userdata('user_id')) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Session expired']);
                exit;
            }
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Produk';
        $data['page'] = 'produk';
        $data['categories'] = $this->db->get('categories')->result();
        
        $this->load->view('templates/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_all()
    {
        header('Content-Type: application/json');
        
        $products = $this->db->select('p.*, c.name as category_name')
            ->from('products p')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->order_by('p.id', 'DESC')
            ->get()->result();
        
        echo json_encode(['success' => true, 'data' => $products]);
    }

    public function get($id)
    {
        header('Content-Type: application/json');
        
        $product = $this->db->get_where('products', ['id' => $id])->row();
        if ($product) {
            echo json_encode(['success' => true, 'data' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
    }

    public function store()
    {
        header('Content-Type: application/json');
        
        $last = $this->db->select_max('id')->get('products')->row();
        $next_id = ($last->id ?? 0) + 1;
        $code = 'PRD-' . str_pad($next_id, 5, '0', STR_PAD_LEFT);
        
        $data = [
            'code' => $code,
            'category_id' => $this->input->post('category_id'),
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'price' => $this->input->post('price'),
            'cost' => $this->input->post('cost') ?: 0,
            'stock' => $this->input->post('stock') ?: 0,
            'min_stock' => $this->input->post('min_stock') ?: 5,
            'stock' => $this->input->post('stock') ?: 0,
            'status' => 'active'
        ];
        
        if ($this->db->insert('products', $data)) {
            echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan produk']);
        }
    }

    public function update($id)
    {
        header('Content-Type: application/json');
        
        $data = [
            'category_id' => $this->input->post('category_id'),
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'price' => $this->input->post('price'),
            'cost' => $this->input->post('cost') ?: 0,
            'min_stock' => $this->input->post('min_stock') ?: 5,
            'stock' => $this->input->post('stock') ?: 0,
            'status' => $this->input->post('status')
        ];
        
        $this->db->where('id', $id)->update('products', $data);
        echo json_encode(['success' => true, 'message' => 'Produk berhasil diupdate']);
    }

    public function delete($id)
    {
        header('Content-Type: application/json');
        
        $in_sales = $this->db->where('product_id', $id)->count_all_results('sales_items');
        
        if ($in_sales > 0) {
            $this->db->where('id', $id)->update('products', ['status' => 'inactive']);
            echo json_encode(['success' => false, 'message' => 'Produk tidak bisa dihapus karena sudah ada transaksi. Status diubah menjadi Inactive.']);
        } else {
            $this->db->where('id', $id)->delete('products');
            echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus']);
        }
    }
}