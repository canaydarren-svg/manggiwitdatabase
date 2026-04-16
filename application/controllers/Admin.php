<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Menu_model', 'Order_model', 'User_model', 'Settings_model']);
        $this->load->library('session');
    }

    // ── Auth guard ────────────────────────────────────────────
    private function require_admin() {
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
    }

    private function admin_data($extra = []) {
        return array_merge([
            'admin_name' => $this->session->userdata('admin_name'),
            'admin_role' => $this->session->userdata('admin_role'),
        ], $extra);
    }

    private function json($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // ── Login ─────────────────────────────────────────────────
    public function login() {
        if ($this->session->userdata('admin_id')) redirect('admin/dashboard');
        $this->load->view('admin/login', ['error' => '', 'title' => 'Admin Login']);
    }

    public function do_login() {
        $user = $this->User_model->validate_admin(
            $this->input->post('username'),
            $this->input->post('password')
        );
        if (!$user) {
            $this->load->view('admin/login', ['error' => 'Invalid username or password.', 'title' => 'Admin Login']);
            return;
        }
        $this->session->set_userdata([
            'admin_id'   => $user['id'],
            'admin_name' => $user['full_name'],
            'admin_role' => $user['role'],
        ]);
        redirect('admin/dashboard');
    }

    public function logout() {
        $this->session->unset_userdata(['admin_id', 'admin_name', 'admin_role']);
        redirect('admin/login');
    }

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard() {
        $this->require_admin();
        $data = $this->admin_data([
            'title'          => 'Dashboard',
            'stats'          => $this->Order_model->get_stats(),
            'recent_orders'  => $this->Order_model->get_all_orders(null, 8),
            'active_page'    => 'dashboard',
        ]);
        $this->load->view('admin/layout_header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout_footer');
    }

    // ── Orders ────────────────────────────────────────────────
    public function orders() {
        $this->require_admin();
        $status = $this->input->get('status');
        $data   = $this->admin_data([
            'title'       => 'Orders',
            'orders'      => $this->Order_model->get_all_orders($status),
            'status'      => $status,
            'active_page' => 'orders',
        ]);
        $this->load->view('admin/layout_header', $data);
        $this->load->view('admin/orders', $data);
        $this->load->view('admin/layout_footer');
    }

    public function order_detail($id) {
        $this->require_admin();
        if ($this->input->is_ajax_request()) {
            $this->json(['success' => true, 'order' => $this->Order_model->get_order($id)]);
        }
    }

    public function update_order_status() {
        $this->require_admin();
        $raw    = file_get_contents('php://input');
        $data   = json_decode($raw, true);
        $id     = (int)($data['order_id'] ?? 0);
        $status = $data['status'] ?? '';
        $allowed = ['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'];
        if (!$id || !in_array($status, $allowed)) $this->json(['success' => false], 422);
        $this->Order_model->update_status($id, $status);
        $this->json(['success' => true]);
    }

    // ── Menu Items ────────────────────────────────────────────
    public function menu_items() {
        $this->require_admin();
        $data = $this->admin_data([
            'title'       => 'Menu Items',
            'items'       => $this->Menu_model->get_all_items(),
            'categories'  => $this->Menu_model->get_all_categories(),
            'active_page' => 'menu',
        ]);
        $this->load->view('admin/layout_header', $data);
        $this->load->view('admin/menu_items', $data);
        $this->load->view('admin/layout_footer');
    }

    public function add_item() {
        $this->require_admin();
        if ($this->input->method() !== 'post') redirect('admin/menu');

        $image = '';
        if (!empty($_FILES['image']['name'])) {
            $config = [
                'upload_path'   => FCPATH . 'assets/images/food/',
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 5120,
                'file_name'     => 'food_' . time(),
            ];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
            }
        }

        $this->Menu_model->add_item([
            'category_id'  => (int)$this->input->post('category_id'),
            'name'         => $this->input->post('name'),
            'description'  => $this->input->post('description'),
            'price'        => (float)$this->input->post('price'),
            'image'        => $image,
            'is_available' => (int)(bool)$this->input->post('is_available'),
            'is_featured'  => (int)(bool)$this->input->post('is_featured'),
        ]);
        $this->session->set_flashdata('success', 'Menu item added!');
        redirect('admin/menu');
    }

    public function edit_item($id) {
        $this->require_admin();
        if ($this->input->method() !== 'post') redirect('admin/menu');

        $existing = $this->Menu_model->get_item($id);
        $image    = $existing['image'];

        if (!empty($_FILES['image']['name'])) {
            $config = [
                'upload_path'   => FCPATH . 'assets/images/food/',
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 5120,
                'file_name'     => 'food_' . time(),
            ];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
                // Delete old image if exists
                if ($existing['image'] && file_exists(FCPATH . 'assets/images/food/' . $existing['image'])) {
                    @unlink(FCPATH . 'assets/images/food/' . $existing['image']);
                }
            }
        }

        $this->Menu_model->update_item($id, [
            'category_id'  => (int)$this->input->post('category_id'),
            'name'         => $this->input->post('name'),
            'description'  => $this->input->post('description'),
            'price'        => (float)$this->input->post('price'),
            'image'        => $image,
            'is_available' => (int)(bool)$this->input->post('is_available'),
            'is_featured'  => (int)(bool)$this->input->post('is_featured'),
        ]);
        $this->session->set_flashdata('success', 'Menu item updated!');
        redirect('admin/menu');
    }

    public function delete_item($id) {
        $this->require_admin();
        $item = $this->Menu_model->get_item($id);
        if ($item && $item['image']) @unlink(FCPATH . 'assets/images/food/' . $item['image']);
        $this->Menu_model->delete_item($id);
        $this->session->set_flashdata('success', 'Item deleted.');
        redirect('admin/menu');
    }

    // ── Customers ─────────────────────────────────────────────
    public function customers() {
        $this->require_admin();
        $data = $this->admin_data([
            'title'       => 'Customers',
            'customers'   => $this->Order_model->get_customers(),
            'active_page' => 'customers',
        ]);
        $this->load->view('admin/layout_header', $data);
        $this->load->view('admin/customers', $data);
        $this->load->view('admin/layout_footer');
    }

    // ── Settings ──────────────────────────────────────────────
    public function settings() {
        $this->require_admin();
        $admin = $this->User_model->get_admin($this->session->userdata('admin_id'));
        $data  = $this->admin_data([
            'title'       => 'Settings',
            'settings'    => $this->Settings_model->get_all(),
            'admin'       => $admin,
            'active_page' => 'settings',
            'success'     => $this->session->flashdata('success'),
            'error'       => $this->session->flashdata('error'),
        ]);
        $this->load->view('admin/layout_header', $data);
        $this->load->view('admin/settings', $data);
        $this->load->view('admin/layout_footer');
    }

    public function change_password() {
        $this->require_admin();
        $admin  = $this->User_model->get_admin($this->session->userdata('admin_id'));
        $cur    = $this->input->post('current_password');
        $new    = $this->input->post('new_password');
        $confirm= $this->input->post('confirm_password');

        if (!password_verify($cur, $admin['password']) && $cur !== $admin['password']) {
            $this->session->set_flashdata('error', 'Incorrect current password.');
        } elseif (strlen($new) < 6) {
            $this->session->set_flashdata('error', 'New password must be at least 6 characters.');
        } elseif ($new !== $confirm) {
            $this->session->set_flashdata('error', 'Passwords do not match.');
        } else {
            $this->User_model->update_admin($admin['id'], ['password' => password_hash($new, PASSWORD_DEFAULT)]);
            $this->session->set_flashdata('success', '✅ Password updated successfully!');
        }
        redirect('admin/settings');
    }

    public function change_username() {
        $this->require_admin();
        $admin   = $this->User_model->get_admin($this->session->userdata('admin_id'));
        $new_un  = trim($this->input->post('new_username'));
        $cur_pw  = $this->input->post('confirm_password_un');

        if (!password_verify($cur_pw, $admin['password']) && $cur_pw !== $admin['password']) {
            $this->session->set_flashdata('error', 'Incorrect current password.');
        } elseif (strlen($new_un) < 4) {
            $this->session->set_flashdata('error', 'Username must be at least 4 characters.');
        } elseif ($this->User_model->username_exists($new_un, $admin['id'])) {
            $this->session->set_flashdata('error', 'That username is already taken.');
        } else {
            $this->User_model->update_admin($admin['id'], ['username' => $new_un, 'full_name' => $this->input->post('full_name') ?: $admin['full_name']]);
            $this->session->set_userdata('admin_name', $this->input->post('full_name') ?: $admin['full_name']);
            $this->session->set_flashdata('success', '✅ Username updated! Use it on your next login.');
        }
        redirect('admin/settings');
    }

    public function save_gcash() {
        $this->require_admin();
        $this->Settings_model->set_many([
            'gcash_number' => trim($this->input->post('gcash_number')),
            'gcash_name'   => trim($this->input->post('gcash_name')),
        ]);

        // Handle QR upload
        if (!empty($_FILES['gcash_qr']['name'])) {
            $config = [
                'upload_path'   => FCPATH . 'assets/images/',
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'file_name'     => 'gcash_qr',
            ];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('gcash_qr')) {
                $fname = $this->upload->data('file_name');
                $this->Settings_model->set('gcash_qr', 'assets/images/' . $fname);
            }
        }
        $this->session->set_flashdata('success', '✅ GCash settings saved!');
        redirect('admin/settings');
    }
    // ── Save General Settings ─────────────────────────────────
    public function save_settings() {
        $this->require_admin();
        $this->Settings_model->set_many([
            'restaurant_name'    => $this->input->post('restaurant_name'),
            'restaurant_phone'   => $this->input->post('restaurant_phone'),
            'restaurant_address' => $this->input->post('restaurant_address'),
            'restaurant_hours'   => $this->input->post('restaurant_hours'),
        ]);
        $this->session->set_flashdata('success', '✅ Restaurant info saved!');
        redirect('admin/settings');
    }
}
