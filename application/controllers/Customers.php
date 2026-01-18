<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);
        $this->load->model('Customer_model');
        
        // Check session
        require_login();
    }

    public function index()
    {
        $data['title'] = 'Daftar Pelanggan';
        $data['page'] = 'pelanggan';
        $data['customers'] = $this->Customer_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('customers/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Pelanggan';
        $data['page'] = 'pelanggan';
        $data['next_code'] = $this->Customer_model->get_next_code();

        $this->load->view('templates/header', $data);
        $this->load->view('customers/create', $data);
        $this->load->view('templates/footer', $data);
    }

    public function store()
    {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('code', 'Kode Pelanggan', 'required|is_unique[customers.code]');
        $this->form_validation->set_rules('name', 'Nama Pelanggan', 'required');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');
        $this->form_validation->set_rules('phone', 'No Telepon', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->create();
        } else {
            $data = [
                'code' => $this->input->post('code'),
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'postal_code' => $this->input->post('postal_code'),
                'type' => $this->input->post('type'),
                'status' => $this->input->post('status')
            ];

            if ($this->Customer_model->insert($data)) {
                $this->session->set_flashdata('success', 'Pelanggan berhasil ditambahkan');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan pelanggan');
                redirect('customers/create');
            }
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Pelanggan';
        $data['page'] = 'pelanggan';
        $data['customer'] = $this->Customer_model->get_by_id($id);

        if (!$data['customer']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('customers/edit', $data);
        $this->load->view('templates/footer', $data);
    }

    public function update($id)
    {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('name', 'Nama Pelanggan', 'required');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');
        $this->form_validation->set_rules('phone', 'No Telepon', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
        } else {
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'postal_code' => $this->input->post('postal_code'),
                'type' => $this->input->post('type'),
                'status' => $this->input->post('status')
            ];

            if ($this->Customer_model->update($id, $data)) {
                $this->session->set_flashdata('success', 'Pelanggan berhasil diupdate');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate pelanggan');
                redirect('customers/edit/' . $id);
            }
        }
    }

    public function delete($id)
    {
        if ($this->Customer_model->delete($id)) {
            $this->session->set_flashdata('success', 'Pelanggan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pelanggan');
        }
        redirect('customers');
    }
}
