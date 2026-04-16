<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Menu_model', 'Order_model', 'Settings_model']);
        header('Content-Type: application/json');
    }

    private function json($data, $code = 200) {
        http_response_code($code);
        echo json_encode($data);
        exit;
    }

    public function menu() {
        $this->json(['success' => true, 'categories' => $this->Menu_model->get_menu_with_categories()]);
    }

    public function featured() {
        $this->json(['success' => true, 'items' => $this->Menu_model->get_featured()]);
    }

    public function categories() {
        $this->json(['success' => true, 'categories' => $this->Menu_model->get_categories()]);
    }

    public function settings() {
        $s = $this->Settings_model->get_all();
        // never expose gcash_qr full base64 to public — just whether it exists
        $this->json([
            'success'      => true,
            'gcash_number' => $s['gcash_number'] ?? '',
            'gcash_name'   => $s['gcash_name']   ?? 'Mang Inasar',
            'has_qr'       => !empty($s['gcash_qr']),
            'delivery_fee' => $s['delivery_fee']  ?? '50.00',
        ]);
    }
}
