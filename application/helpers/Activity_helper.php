<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Activity Log Helper
 * Helper untuk mencatat setiap aktivitas user di sistem
 */

/**
 * Log aktivitas user
 * @param string $module Nama modul (produk, penjualan, pembelian, dll)
 * @param string $action Jenis aksi (create, read, update, delete, view)
 * @param int $object_id ID dari objek yang diakses (optional)
 * @param string $description Deskripsi aktivitas (optional)
 */
function log_activity($module, $action, $object_id = null, $description = '')
{
    $CI = &get_instance();
    $CI->load->database();
    
    $user_id = $CI->session->userdata('user_id');
    if (!$user_id) {
        return false;
    }
    
    $ip_address = $CI->input->ip_address();
    
    $data = [
        'user_id' => $user_id,
        'module' => $module,
        'action' => $action,
        'object_id' => $object_id,
        'description' => $description,
        'ip_address' => $ip_address,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return $CI->db->insert('xactivity_log', $data);
}

/**
 * Get activity logs dengan pagination dan filter
 * @param int $limit Jumlah record per halaman
 * @param int $offset Offset untuk pagination
 * @param array $filters Filter array (user_id, module, action, date_from, date_to)
 * @return array Array activity logs
 */
function get_activities($limit = 50, $offset = 0, $filters = [])
{
    $CI = &get_instance();
    $CI->load->database();
    
    $CI->db->select('al.*, u.username, u.email')
        ->from('xactivity_log al')
        ->join('users u', 'u.id = al.user_id', 'left')
        ->order_by('al.created_at', 'DESC');
    
    // Apply filters
    if (!empty($filters['user_id'])) {
        $CI->db->where('al.user_id', $filters['user_id']);
    }
    
    if (!empty($filters['module'])) {
        $CI->db->where('al.module', $filters['module']);
    }
    
    if (!empty($filters['action'])) {
        $CI->db->where('al.action', $filters['action']);
    }
    
    if (!empty($filters['date_from'])) {
        $CI->db->where('DATE(al.created_at) >=', $filters['date_from']);
    }
    
    if (!empty($filters['date_to'])) {
        $CI->db->where('DATE(al.created_at) <=', $filters['date_to']);
    }
    
    $activities = $CI->db->limit($limit, $offset)->get()->result();
    
    return $activities;
}

/**
 * Get total activities untuk pagination
 * @param array $filters Filter array
 * @return int Total records
 */
function count_activities($filters = [])
{
    $CI = &get_instance();
    $CI->load->database();
    
    $CI->db->from('xactivity_log al')
        ->join('users u', 'u.id = al.user_id', 'left');
    
    // Apply filters
    if (!empty($filters['user_id'])) {
        $CI->db->where('al.user_id', $filters['user_id']);
    }
    
    if (!empty($filters['module'])) {
        $CI->db->where('al.module', $filters['module']);
    }
    
    if (!empty($filters['action'])) {
        $CI->db->where('al.action', $filters['action']);
    }
    
    if (!empty($filters['date_from'])) {
        $CI->db->where('DATE(al.created_at) >=', $filters['date_from']);
    }
    
    if (!empty($filters['date_to'])) {
        $CI->db->where('DATE(al.created_at) <=', $filters['date_to']);
    }
    
    return $CI->db->count_all_results();
}

/**
 * Get user activity summary
 * @param int $user_id User ID
 * @param int $days Jumlah hari untuk statistik
 * @return array Array berisi summary aktivitas
 */
function get_user_activity_summary($user_id, $days = 30)
{
    $CI = &get_instance();
    $CI->load->database();
    
    $date_from = date('Y-m-d', strtotime("-$days days"));
    
    $summary = $CI->db->select('action, COUNT(*) as total')
        ->from('xactivity_log')
        ->where('user_id', $user_id)
        ->where('DATE(created_at) >=', $date_from)
        ->group_by('action')
        ->get()
        ->result_array();
    
    return $summary;
}

/**
 * Get module activity stats
 * @param string $module Module name
 * @param int $days Jumlah hari
 * @return array Array berisi stats
 */
function get_module_activity_stats($module, $days = 30)
{
    $CI = &get_instance();
    $CI->load->database();
    
    $date_from = date('Y-m-d', strtotime("-$days days"));
    
    $stats = $CI->db->select('action, COUNT(*) as total, COUNT(DISTINCT user_id) as users')
        ->from('xactivity_log')
        ->where('module', $module)
        ->where('DATE(created_at) >=', $date_from)
        ->group_by('action')
        ->get()
        ->result_array();
    
    return $stats;
}
