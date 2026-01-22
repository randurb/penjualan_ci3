<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(['url', 'auth', 'userprofile']);
	}

	public function index()
	{
		// Tampilkan landing page (tanpa perlu login)
		$this->load->view('landing');
	}

	public function landing()
	{
		// Tampilkan landing page
		$this->load->view('landing');
	}

	public function dashboard()
	{
		// Cek login menggunakan helper
		require_login();

		// Initialize user templates if not exist
		initialize_user_templates();

		// Load models
		$this->load->model(['Product_model', 'Customer_model', 'Sales_model']);

		// Ambil data dari database dengan error handling
		$all_products = $this->Product_model->get_all();
		$all_customers = $this->Customer_model->get_all();
		$all_sales = $this->Sales_model->get_all();

		// Hitung jumlah
		$total_products = count($all_products) ?? 0;
		$total_customers = count($all_customers) ?? 0;
		$total_sales = count($all_sales) ?? 0;

		// Hitung total penjualan (sum dari amount)
		$this->db->select_sum('total_amount');
		$this->db->where('status', 'completed');
		$sales_sum = $this->db->get('sales')->row()->total_amount ?? 0;

		// Hitung pertumbuhan (simple calculation)
		$growth_percentage = $total_sales > 0 ? round(($total_products / $total_sales) * 100, 2) : 0;

		// Siapkan data untuk view
		$data['title'] = 'Dashboard';
		$data['page'] = 'dashboard';
		$data['total_sales'] = $total_sales;
		$data['total_sales_amount'] = $sales_sum ?? 0;
		$data['growth_percentage'] = $growth_percentage;
		$data['total_products'] = $total_products;
		$data['total_customers'] = $total_customers;
		$data['latest_sales'] = !empty($all_sales) ? array_slice($all_sales, 0, 5) : []; // 5 penjualan terbaru

		$this->load->view('templates/header', $data);
		$this->load->view('dashboard', $data);
		$this->load->view('templates/footer', $data);
	}
}
