<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * User Profile Helper
 * Helper untuk setup dan manage user preferences templates
 */

/**
 * Initialize user profile templates
 * Run this once to setup default templates in xusers_template
 */
function initialize_user_templates()
{
    $CI = &get_instance();
    $CI->load->database();

    // Check if templates already exist
    $count = $CI->db->count_all('xusers_template');
    if ($count > 0) {
        return true; // Already initialized
    }

    // Templates data
    $templates = [
        // UI Templates
        ['id' => 'UI_001', 'section' => 'interface', 'description' => 'Theme Mode', 'default' => 'light'],
        ['id' => 'UI_002', 'section' => 'interface', 'description' => 'Sidebar Position', 'default' => 'left'],
        ['id' => 'UI_003', 'section' => 'interface', 'description' => 'Font Size', 'default' => 'medium'],
        ['id' => 'UI_004', 'section' => 'interface', 'description' => 'Language', 'default' => 'id'],

        // Notification Templates
        ['id' => 'NOTIF_001', 'section' => 'notifications', 'description' => 'Email Notifications', 'default' => '1'],
        ['id' => 'NOTIF_002', 'section' => 'notifications', 'description' => 'Desktop Notifications', 'default' => '1'],
        ['id' => 'NOTIF_003', 'section' => 'notifications', 'description' => 'Sound Alerts', 'default' => '1'],
        ['id' => 'NOTIF_004', 'section' => 'notifications', 'description' => 'Email on Low Stock', 'default' => '1'],

        // Dashboard Templates
        ['id' => 'DASH_001', 'section' => 'dashboard', 'description' => 'Dashboard Layout', 'default' => 'grid'],
        ['id' => 'DASH_002', 'section' => 'dashboard', 'description' => 'Items Per Page', 'default' => '10'],
        ['id' => 'DASH_003', 'section' => 'dashboard', 'description' => 'Auto Refresh (seconds)', 'default' => '300'],
        ['id' => 'DASH_004', 'section' => 'dashboard', 'description' => 'Show Charts', 'default' => '1'],

        // Security Templates
        ['id' => 'SEC_001', 'section' => 'security', 'description' => '2FA Enabled', 'default' => '0'],
        ['id' => 'SEC_002', 'section' => 'security', 'description' => 'Session Timeout (minutes)', 'default' => '30'],
        ['id' => 'SEC_003', 'section' => 'security', 'description' => 'Password Change Frequency (days)', 'default' => '90'],
        ['id' => 'SEC_004', 'section' => 'security', 'description' => 'Login Attempts Limit', 'default' => '5'],

        // Report Templates
        ['id' => 'RPT_001', 'section' => 'reports', 'description' => 'Default Report Format', 'default' => 'pdf'],
        ['id' => 'RPT_002', 'section' => 'reports', 'description' => 'Auto Export', 'default' => '0'],
        ['id' => 'RPT_003', 'section' => 'reports', 'description' => 'Report Currency', 'default' => 'IDR'],
        ['id' => 'RPT_004', 'section' => 'reports', 'description' => 'Include Charts', 'default' => '1'],
    ];

    // Insert templates
    foreach ($templates as $template) {
        $CI->db->insert('xusers_template', $template);
    }

    return true;
}

/**
 * Get user preference with section and template info
 */
function get_user_pref($user_id, $template_id)
{
    $CI = &get_instance();
    $CI->load->database();

    $profile = $CI->db->select('p.*, t.description, t.default, t.section')
        ->from('xuser_profile p')
        ->join('xusers_template t', 't.id = p.template_id', 'left')
        ->where('p.user_id', $user_id)
        ->where('p.template_id', $template_id)
        ->get()
        ->row();

    if ($profile) {
        return $profile->value;
    }

    // Return default if not set
    $template = $CI->db->get_where('xusers_template', ['id' => $template_id])->row();
    return $template ? $template->default : null;
}

/**
 * Set user preference
 */
function set_user_pref($user_id, $template_id, $value)
{
    $CI = &get_instance();
    $CI->load->model('userprofile_model');
    
    return $CI->userprofile_model->save_preference($user_id, $template_id, $value);
}

/**
 * Get all user preferences by section
 */
function get_user_section_prefs($user_id, $section)
{
    $CI = &get_instance();
    $CI->load->database();

    $prefs = $CI->db->select('p.*, t.description, t.default')
        ->from('xuser_profile p')
        ->join('xusers_template t', 't.id = p.template_id', 'left')
        ->where('p.user_id', $user_id)
        ->where('t.section', $section)
        ->get()
        ->result_array();

    return $prefs;
}
