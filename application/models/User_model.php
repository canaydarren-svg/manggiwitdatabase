<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // ── Admin users ───────────────────────────────────────────
    public function validate_admin($username, $password) {
        $user = $this->db->where('username', $username)->where('is_active', 1)->get('users')->row_array();
        if (!$user) return false;
        if (!password_verify($password, $user['password']) && $password !== $user['password']) return false;
        $this->db->where('id', $user['id'])->update('users', ['last_login' => date('Y-m-d H:i:s')]);
        return $user;
    }

    public function get_admin($id) {
        return $this->db->where('id', $id)->get('users')->row_array();
    }

    public function update_admin($id, $data) {
        return $this->db->where('id', $id)->update('users', $data);
    }

    public function username_exists($username, $exclude_id = null) {
        if ($exclude_id) $this->db->where('id !=', $exclude_id);
        return $this->db->where('username', $username)->count_all_results('users') > 0;
    }

    // ── Customer accounts ─────────────────────────────────────
    public function register_customer($data) {
        $existing = $this->db->where('email', $data['email'])->get('customers')->row_array();
        if ($existing) return ['success' => false, 'message' => 'Email already registered.'];
        $existing_phone = $this->db->where('phone', $data['phone'])->get('customers')->row_array();
        if ($existing_phone) return ['success' => false, 'message' => 'Phone number already registered.'];

        $insert = [
            'full_name' => $data['full_name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'],
            'address'   => $data['address'] ?? '',
            'password'  => password_hash($data['password'], PASSWORD_DEFAULT),
        ];
        $this->db->insert('customers', $insert);
        $id = $this->db->insert_id();
        $insert['id'] = $id;
        return ['success' => true, 'customer' => $insert];
    }

    public function validate_customer($identifier, $password) {
        $customer = $this->db->where('email', $identifier)->or_where('phone', $identifier)->get('customers')->row_array();
        if (!$customer) return false;
        if (!password_verify($password, $customer['password'])) return false;
        return $customer;
    }

    public function get_customer($id) {
        return $this->db->where('id', $id)->get('customers')->row_array();
    }
}
