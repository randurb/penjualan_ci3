<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Userprofile_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all templates
     */
    public function get_templates()
    {
        return $this->db->order_by('section, id')->get('xusers_template')->result();
    }

    /**
     * Get template by ID
     */
    public function get_template($id)
    {
        return $this->db->get_where('xusers_template', ['id' => $id])->row();
    }

    /**
     * Get templates by section
     */
    public function get_templates_by_section($section)
    {
        return $this->db->where('section', $section)
            ->order_by('id')
            ->get('xusers_template')
            ->result();
    }

    /**
     * Get all sections
     */
    public function get_sections()
    {
        return $this->db->distinct()
            ->select('section')
            ->order_by('section')
            ->get('xusers_template')
            ->result();
    }

    /**
     * Save user preference
     */
    public function save_preference($user_id, $template_id, $value)
    {
        $existing = $this->db->get_where('xuser_profile', [
            'user_id' => $user_id,
            'template_id' => $template_id
        ])->row();

        if ($existing) {
            return $this->db->where('id', $existing->id)
                ->update('xuser_profile', [
                    'value' => $value,
                    'update_by' => $user_id,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        } else {
            return $this->db->insert('xuser_profile', [
                'user_id' => $user_id,
                'template_id' => $template_id,
                'value' => $value,
                'create_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    /**
     * Get user preference value
     */
    public function get_preference($user_id, $template_id)
    {
        $profile = $this->db->get_where('xuser_profile', [
            'user_id' => $user_id,
            'template_id' => $template_id
        ])->row();

        if ($profile) {
            return $profile->value;
        }

        // Return default from template
        $template = $this->get_template($template_id);
        return $template ? $template->default : null;
    }

    /**
     * Get all user preferences with templates
     */
    public function get_user_preferences($user_id)
    {
        $sql = "
            SELECT 
                t.id as template_id,
                t.section,
                t.description,
                t.default,
                COALESCE(p.value, t.default) as value,
                p.id as profile_id
            FROM xusers_template t
            LEFT JOIN xuser_profile p ON p.template_id = t.id AND p.user_id = ?
            ORDER BY t.section, t.id
        ";

        return $this->db->query($sql, [$user_id])->result();
    }

    /**
     * Get user preferences grouped by section
     */
    public function get_user_preferences_grouped($user_id)
    {
        $preferences = $this->get_user_preferences($user_id);
        
        $grouped = [];
        foreach ($preferences as $pref) {
            if (!isset($grouped[$pref->section])) {
                $grouped[$pref->section] = [];
            }
            $grouped[$pref->section][] = $pref;
        }

        return $grouped;
    }

    /**
     * Delete user preference
     */
    public function delete_preference($user_id, $template_id)
    {
        return $this->db->delete('xuser_profile', [
            'user_id' => $user_id,
            'template_id' => $template_id
        ]);
    }

    /**
     * Reset user preferences to default
     */
    public function reset_preferences($user_id)
    {
        return $this->db->delete('xuser_profile', ['user_id' => $user_id]);
    }
}
