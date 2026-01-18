<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->model('Sales_model');
        $this->load->model('Sales_item_model');
        $this->load->model('Product_model');
        $this->load->model('Customer_model');
        
        // Check session
        require_login();
    }

    public function index()
    {
        $data['title'] = 'Daftar Penjualan';
        $data['page'] = 'penjualan';
        $data['sales'] = $this->Sales_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('sales/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Penjualan';
        $data['page'] = 'penjualan';
        $data['customers'] = $this->Customer_model->get_active();
        $data['products'] = $this->Product_model->get_active();
        $data['next_invoice'] = $this->Sales_model->get_next_invoice();

        $this->load->view('templates/header', $data);
        $this->load->view('sales/create', $data);
        $this->load->view('templates/footer', $data);
    }

    public function store()
    {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('invoice_number', 'No Invoice', 'required|is_unique[sales.invoice_number]');
        $this->form_validation->set_rules('customer_id', 'Pelanggan', 'required');
        $this->form_validation->set_rules('sale_date', 'Tanggal Penjualan', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->create();
        } else {
            $user_id = 1; // Dari session user yang login
            $total_amount = $this->input->post('total_amount');
            
            $data = [
                'invoice_number' => $this->input->post('invoice_number'),
                'customer_id' => $this->input->post('customer_id'),
                'user_id' => $user_id,
                'sale_date' => $this->input->post('sale_date'),
                'subtotal' => $total_amount,
                'total_amount' => $total_amount,
                'payment_method' => $this->input->post('payment_method'),
                'status' => 'completed'
            ];

            $sales_id = $this->db->insert($data);
            
            if ($sales_id) {
                $this->session->set_flashdata('success', 'Penjualan berhasil ditambahkan');
                redirect('sales');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan penjualan');
                redirect('sales/create');
            }
        }
    }

    public function view($id)
    {
        $data['title'] = 'Detail Penjualan';
        $data['page'] = 'penjualan';
        $data['sale'] = $this->Sales_model->get_by_id($id);
        $data['items'] = $this->Sales_model->get_items($id);

        if (!$data['sale']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('sales/view', $data);
        $this->load->view('templates/footer', $data);
    }

    public function delete($id)
    {
        if ($this->Sales_model->delete($id)) {
            $this->session->set_flashdata('success', 'Penjualan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus penjualan');
        }
        redirect('sales');
    }
}
