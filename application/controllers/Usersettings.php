<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usersettings extends CI_Controller {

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
     * Halaman User Settings/Preferences
     */
    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        
        $data['title'] = 'User Settings';
        $data['page'] = 'usersettings';
        $data['preferences_grouped'] = $this->userprofile_model->get_user_preferences_grouped($user_id);
        
        $this->load->view('templates/header', $data);
        $this->load->view('usersettings/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Save preference via AJAX
     */
    public function save_preference()
    {
        header('Content-Type: application/json');
        
        $user_id = $this->session->userdata('user_id');
        $template_id = $this->input->post('template_id');
        $value = $this->input->post('value');

        if (!$template_id || $value === null) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        // Verify template exists
        $template = $this->userprofile_model->get_template($template_id);
        if (!$template) {
            echo json_encode(['success' => false, 'message' => 'Template tidak ditemukan']);
            return;
        }

        if ($this->userprofile_model->save_preference($user_id, $template_id, $value)) {
            log_activity('usersettings', 'update', $template_id, "Ubah preferensi: {$template->description}");
            echo json_encode([
                'success' => true, 
                'message' => 'Preferensi berhasil disimpan',
                'template' => $template->description
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan preferensi']);
        }
    }

    /**
     * Get all preferences
     */
    public function get_preferences()
    {
        header('Content-Type: application/json');
        
        $user_id = $this->session->userdata('user_id');
        $preferences = $this->userprofile_model->get_user_preferences($user_id);
        
        echo json_encode(['success' => true, 'data' => $preferences]);
    }

    /**
     * Reset preferences to default
     */
    public function reset_preferences()
    {
        header('Content-Type: application/json');
        
        $user_id = $this->session->userdata('user_id');
        
        if ($this->userprofile_model->reset_preferences($user_id)) {
            log_activity('usersettings', 'reset', null, 'Reset semua preferensi ke default');
            echo json_encode(['success' => true, 'message' => 'Semua preferensi berhasil direset ke default']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mereset preferensi']);
        }
    }
}
