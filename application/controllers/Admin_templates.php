<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_templates extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('userprofile_model');
        $this->load->helper(['url', 'activity']);
        $this->load->database();
        
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    /**
     * Halaman manage templates (Admin only)
     */
    public function index()
    {
        $data['title'] = 'Manage Templates';
        $data['page'] = 'admin_templates';
        $data['templates'] = $this->userprofile_model->get_templates();
        $data['sections'] = $this->userprofile_model->get_sections();
        
        $this->load->view('templates/header', $data);
        $this->load->view('admin_templates/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Get templates by section
     */
    public function get_by_section($section)
    {
        header('Content-Type: application/json');
        
        $templates = $this->userprofile_model->get_templates_by_section($section);
        echo json_encode(['success' => true, 'data' => $templates]);
    }

    /**
     * Add new template
     */
    public function add()
    {
        header('Content-Type: application/json');
        
        $id = strtoupper($this->input->post('id'));
        $section = $this->input->post('section');
        $description = $this->input->post('description');
        $default = $this->input->post('default');

        if (empty($id) || empty($section) || empty($description)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        // Check if ID already exists
        if ($this->userprofile_model->get_template($id)) {
            echo json_encode(['success' => false, 'message' => 'Template ID sudah ada']);
            return;
        }

        $data = [
            'id' => $id,
            'section' => $section,
            'description' => $description,
            'default' => $default
        ];

        if ($this->db->insert('xusers_template', $data)) {
            log_activity('admin_templates', 'create', null, "Tambah template: {$id} ({$description})");
            echo json_encode(['success' => true, 'message' => 'Template berhasil ditambahkan']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan template']);
        }
    }

    /**
     * Update template
     */
    public function update()
    {
        header('Content-Type: application/json');
        
        $id = $this->input->post('id');
        $description = $this->input->post('description');
        $default = $this->input->post('default');

        $template = $this->userprofile_model->get_template($id);
        if (!$template) {
            echo json_encode(['success' => false, 'message' => 'Template tidak ditemukan']);
            return;
        }

        $data = [
            'description' => $description,
            'default' => $default
        ];

        if ($this->db->where('id', $id)->update('xusers_template', $data)) {
            log_activity('admin_templates', 'update', null, "Update template: {$id}");
            echo json_encode(['success' => true, 'message' => 'Template berhasil diupdate']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal update template']);
        }
    }

    /**
     * Delete template
     */
    public function delete($id)
    {
        header('Content-Type: application/json');
        
        $template = $this->userprofile_model->get_template($id);
        if (!$template) {
            echo json_encode(['success' => false, 'message' => 'Template tidak ditemukan']);
            return;
        }

        // Delete user profiles associated with this template
        $this->db->delete('xuser_profile', ['template_id' => $id]);
        
        // Delete template
        if ($this->db->delete('xusers_template', ['id' => $id])) {
            log_activity('admin_templates', 'delete', null, "Hapus template: {$id}");
            echo json_encode(['success' => true, 'message' => 'Template berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus template']);
        }
    }

    /**
     * Get user preferences for specific template
     */
    public function user_preferences($template_id)
    {
        header('Content-Type: application/json');
        
        $template = $this->userprofile_model->get_template($template_id);
        if (!$template) {
            echo json_encode(['success' => false, 'message' => 'Template tidak ditemukan']);
            return;
        }

        $preferences = $this->db->select('p.*, u.username, u.email')
            ->from('xuser_profile p')
            ->join('users u', 'u.id = p.user_id', 'left')
            ->where('p.template_id', $template_id)
            ->get()
            ->result();

        echo json_encode([
            'success' => true, 
            'template' => $template,
            'data' => $preferences
        ]);
    }

    /**
     * Get all user preferences stats
     */
    public function preferences_stats()
    {
        header('Content-Type: application/json');
        
        $stats = $this->db->select('
            t.id,
            t.section,
            t.description,
            t.default,
            COUNT(p.id) as users_customized,
            COUNT(DISTINCT p.user_id) as unique_users
        ')
            ->from('xusers_template t')
            ->join('xuser_profile p', 'p.template_id = t.id', 'left')
            ->group_by('t.id')
            ->get()
            ->result();

        echo json_encode(['success' => true, 'data' => $stats]);
    }
}
