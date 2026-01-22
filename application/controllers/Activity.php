<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'activity']);
        $this->load->database();
        
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    /**
     * Halaman Activity Log
     */
    public function index()
    {
        // Pagination config
        $config['base_url'] = base_url('activity/index');
        $config['total_rows'] = count_activities();
        $config['per_page'] = 50;
        $config['uri_segment'] = 3;
        
        $this->pagination->initialize($config);
        
        $offset = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['title'] = 'Activity Log';
        $data['page'] = 'activity';
        $data['activities'] = get_activities($config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        
        $this->load->view('templates/header', $data);
        $this->load->view('activity/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Get activities dengan filter (AJAX)
     */
    public function get_activities()
    {
        header('Content-Type: application/json');
        
        $filters = [];
        
        if ($this->input->get('user_id')) {
            $filters['user_id'] = $this->input->get('user_id');
        }
        
        if ($this->input->get('module')) {
            $filters['module'] = $this->input->get('module');
        }
        
        if ($this->input->get('action')) {
            $filters['action'] = $this->input->get('action');
        }
        
        if ($this->input->get('date_from')) {
            $filters['date_from'] = $this->input->get('date_from');
        }
        
        if ($this->input->get('date_to')) {
            $filters['date_to'] = $this->input->get('date_to');
        }
        
        $activities = get_activities(100, 0, $filters);
        
        echo json_encode(['success' => true, 'data' => $activities]);
    }

    /**
     * Get user activity summary
     */
    public function user_summary($user_id)
    {
        header('Content-Type: application/json');
        
        $summary = get_user_activity_summary($user_id, 30);
        
        echo json_encode(['success' => true, 'data' => $summary]);
    }

    /**
     * Get module statistics
     */
    public function module_stats($module)
    {
        header('Content-Type: application/json');
        
        $stats = get_module_activity_stats($module, 30);
        
        echo json_encode(['success' => true, 'data' => $stats]);
    }

    /**
     * Export activity log to CSV
     */
    public function export_csv()
    {
        $filters = [];
        
        if ($this->input->get('module')) {
            $filters['module'] = $this->input->get('module');
        }
        
        if ($this->input->get('date_from')) {
            $filters['date_from'] = $this->input->get('date_from');
        }
        
        if ($this->input->get('date_to')) {
            $filters['date_to'] = $this->input->get('date_to');
        }
        
        $activities = get_activities(10000, 0, $filters);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="activity_log_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Header
        fputcsv($output, ['ID', 'User', 'Module', 'Action', 'Object ID', 'Description', 'IP Address', 'Date']);
        
        // Data
        foreach ($activities as $activity) {
            fputcsv($output, [
                $activity->id,
                $activity->username,
                $activity->module,
                $activity->action,
                $activity->object_id,
                $activity->description,
                $activity->ip_address,
                $activity->created_at
            ]);
        }
        
        fclose($output);
        exit;
    }
}
