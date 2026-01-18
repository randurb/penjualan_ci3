<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth Helper
 */

if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        $CI = &get_instance();
        return $CI->session->has_userdata('user_id');
    }
}

if (!function_exists('check_session_valid')) {
    function check_session_valid()
    {
        $CI = &get_instance();
        
        // Jika tidak ada session, return false
        if (!$CI->session->has_userdata('user_id')) {
            return false;
        }

        $user_id = $CI->session->userdata('user_id');
        $browser_id = $CI->session->userdata('browser_id');

        // Cek di xusers_log apakah session masih valid
        $CI->load->database();
        $check = $CI->db->get_where('xusers_log', [
            'userid' => $user_id,
            'sessionid' => $browser_id
        ])->row();

        return !empty($check);
    }
}

if (!function_exists('require_login')) {
    function require_login()
    {
        $CI = &get_instance();

        // Jika tidak ada session, redirect ke login
        if (!is_logged_in()) {
            $CI->session->sess_destroy();
            redirect('auth/index');
        }
    }
}

if (!function_exists('get_current_user')) {
    function get_current_user()
    {
        $CI = &get_instance();

        if (!is_logged_in()) {
            return null;
        }

        $user_id = $CI->session->userdata('user_id');
        $CI->load->database();
        
        return $CI->db->get_where('xusers', ['id' => $user_id])->row();
    }
}
