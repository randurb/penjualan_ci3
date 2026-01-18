<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->model('Product_model');
        $this->load->model('Category_model');
        
        // Check session
        require_login();
    }

    public function index()
    {
        $data['title'] = 'Daftar Produk';
        $data['page'] = 'produk';
        $data['products'] = $this->Product_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('products/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Produk';
        $data['page'] = 'produk';
        $data['categories'] = $this->Category_model->get_all();
        $data['next_code'] = $this->Product_model->get_next_code();

        $this->load->view('templates/header', $data);
        $this->load->view('products/create', $data);
        $this->load->view('templates/footer', $data);
    }

    public function store()
    {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('category_id', 'Kategori', 'required');
        $this->form_validation->set_rules('name', 'Nama Produk', 'required');
        $this->form_validation->set_rules('code', 'Kode Produk', 'required|is_unique[products.code]');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('cost', 'Harga Pokok', 'numeric');
        $this->form_validation->set_rules('stock', 'Stok', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->create();
        } else {
            $data = [
                'category_id' => $this->input->post('category_id'),
                'name' => $this->input->post('name'),
                'code' => $this->input->post('code'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
                'cost' => $this->input->post('cost'),
                'stock' => $this->input->post('stock'),
                'min_stock' => $this->input->post('min_stock'),
                'status' => $this->input->post('status')
            ];

            if ($this->Product_model->insert($data)) {
                $this->session->set_flashdata('success', 'Produk berhasil ditambahkan');
                redirect('products');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan produk');
                redirect('products/create');
            }
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Produk';
        $data['page'] = 'produk';
        $data['product'] = $this->Product_model->get_by_id($id);
        $data['categories'] = $this->Category_model->get_all();

        if (!$data['product']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('products/edit', $data);
        $this->load->view('templates/footer', $data);
    }

    public function update($id)
    {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('category_id', 'Kategori', 'required');
        $this->form_validation->set_rules('name', 'Nama Produk', 'required');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('cost', 'Harga Pokok', 'numeric');
        $this->form_validation->set_rules('stock', 'Stok', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
        } else {
            $data = [
                'category_id' => $this->input->post('category_id'),
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'price' => $this->input->post('price'),
                'cost' => $this->input->post('cost'),
                'stock' => $this->input->post('stock'),
                'min_stock' => $this->input->post('min_stock'),
                'status' => $this->input->post('status')
            ];

            if ($this->Product_model->update($id, $data)) {
                $this->session->set_flashdata('success', 'Produk berhasil diupdate');
                redirect('products');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate produk');
                redirect('products/edit/' . $id);
            }
        }
    }

    public function delete($id)
    {
        if ($this->Product_model->delete($id)) {
            $this->session->set_flashdata('success', 'Produk berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus produk');
        }
        redirect('products');
    }
}
