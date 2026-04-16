<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {

    public function get($key) {
        $row = $this->db->where('setting_key', $key)->get('settings')->row_array();
        return $row ? $row['setting_value'] : null;
    }

    public function get_all() {
        $rows = $this->db->get('settings')->result_array();
        $out  = [];
        foreach ($rows as $r) $out[$r['setting_key']] = $r['setting_value'];
        return $out;
    }

    public function set($key, $value) {
        if ($this->db->where('setting_key', $key)->count_all_results('settings') > 0) {
            $this->db->where('setting_key', $key)->update('settings', ['setting_value' => $value]);
        } else {
            $this->db->insert('settings', ['setting_key' => $key, 'setting_value' => $value]);
        }
    }

    public function set_many($data) {
        foreach ($data as $key => $value) $this->set($key, $value);
    }
}
