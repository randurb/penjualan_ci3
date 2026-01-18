<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->database();
    }

    /**
     * Halaman utama - cek session dulu
     */
    public function index()
    {
        // Cek apakah sudah login via session
        if ($this->session->userdata('user_id')) {
            redirect('welcome/dashboard');
            return;
        }
        
        // Belum login, tampilkan halaman login
        $this->load->view('auth/login');
    }

    /**
     * Proses login
     */
    public function login()
    {
        // Validasi input
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Cari user di database
        $user = $this->db->get_where('xusers', [
            'xusername' => $username,
            'xisactive' => 1
        ])->row();

        // Validasi password
        if (!$user || !password_verify($password, $user->xpassword)) {
            $this->session->set_flashdata('error', 'Username atau password salah');
            redirect('auth/index');
            return;
        }

        $browser_id = $this->_get_browser_id();

        // Cek apakah user ini sudah login di tempat lain (status=1)
        $active_sessions = $this->db->get_where('xusers_log', [
            'userid' => $user->xid,
            'status' => 1
        ])->result();

        if (count($active_sessions) > 0) {
            // Ada session aktif, simpan data untuk konfirmasi
            $this->session->set_userdata([
                'pending_user_id' => $user->xid,
                'pending_username' => $user->xusername,
                'pending_browser_id' => $browser_id
            ]);
            
            // Redirect ke halaman konfirmasi dengan data session aktif
            $data['user_id'] = $user->xid;
            $data['username'] = $user->xusername;
            $data['active_sessions'] = $active_sessions;
            $data['browser_id'] = $browser_id;
            
            $this->load->view('auth/confirm_login', $data);
            return;
        }

        // Tidak ada session aktif, langsung login
        $this->_do_login($user, $browser_id);
    }

    /**
     * Konfirmasi login - user memilih untuk lanjut login
     */
    public function do_confirm_login()
    {
        $user_id = $this->session->userdata('pending_user_id');
        $browser_id = $this->session->userdata('pending_browser_id');

        if (!$user_id || !$browser_id) {
            redirect('auth/index');
            return;
        }

        $user = $this->db->get_where('xusers', ['xid' => $user_id])->row();

        if (!$user) {
            $this->session->set_flashdata('error', 'User tidak ditemukan');
            redirect('auth/index');
            return;
        }

        // Update semua session lama menjadi tidak aktif (status=0)
        $this->db->where('userid', $user_id);
        $this->db->update('xusers_log', [
            'status' => 0,
            'logout_at' => date('Y-m-d H:i:s')
        ]);

        // Hapus pending data
        $this->session->unset_userdata(['pending_user_id', 'pending_username', 'pending_browser_id']);

        // Lakukan login
        $this->_do_login($user, $browser_id);
    }

    /**
     * Batal konfirmasi - kembali ke login
     */
    public function cancel_confirm()
    {
        $this->session->unset_userdata(['pending_user_id', 'pending_username', 'pending_browser_id']);
        redirect('auth/index');
    }

    /**
     * Logout
     */
    public function logout()
    {
        $user_id = $this->session->userdata('user_id');
        $browser_id = $this->session->userdata('browser_id');

        if ($user_id && $browser_id) {
            // Update status menjadi 0 dan set logout_at
            $this->db->where('userid', $user_id);
            $this->db->where('sessionid', $browser_id);
            $this->db->update('xusers_log', [
                'status' => 0,
                'logout_at' => date('Y-m-d H:i:s')
            ]);
        }

        $this->session->sess_destroy();
        redirect('auth/index');
    }

    /**
     * Proses login internal
     */
    private function _do_login($user, $browser_id)
    {
        // Set session data
        $this->_set_session_data($user, $browser_id);

        // Insert ke xusers_log dengan status=1
        $log_data = [
            'userid' => $user->xid,
            'sessionid' => $browser_id,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'login_at' => date('Y-m-d H:i:s'),
            'status' => 1
        ];
        $this->db->insert('xusers_log', $log_data);

        redirect('welcome/dashboard');
    }

    /**
     * Set session data
     */
    private function _set_session_data($user, $browser_id)
    {
        $session_data = [
            'user_id' => $user->xid,
            'username' => $user->xusername,
            'name' => isset($user->xname) ? $user->xname : $user->xusername,
            'email' => isset($user->xemail) ? $user->xemail : '',
            'browser_id' => $browser_id,
            'login_time' => date('Y-m-d H:i:s')
        ];
        $this->session->set_userdata($session_data);
    }

    /**
     * Generate browser ID unik
     */
    private function _get_browser_id()
    {
        return md5($this->input->ip_address() . $this->input->user_agent());
    }
}
