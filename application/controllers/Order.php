<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Order_model', 'Menu_model']);
        $this->load->library('session');
        header('Content-Type: application/json');
    }

    private function json($data, $code = 200) {
        http_response_code($code);
        echo json_encode($data);
        exit;
    }

    public function place() {
        if ($this->input->method() !== 'post') $this->json(['success' => false], 405);

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);

        $cart = $this->session->userdata('cart') ?: [];
        if (empty($cart)) $this->json(['success' => false, 'message' => 'Cart is empty'], 400);

        // Validate customer fields
        $name    = trim($data['customer_name']    ?? '');
        $phone   = trim($data['customer_phone']   ?? '');
        $address = trim($data['customer_address'] ?? '');
        $method  = $data['payment_method'] ?? 'cash';

        if (!$name || !$phone || !$address) {
            $this->json(['success' => false, 'message' => 'Please fill in Name, Phone, and Address'], 422);
        }

        // Validate GCash fields
        if ($method === 'gcash') {
            if (empty($data['gcash_number']))    $this->json(['success' => false, 'message' => 'Enter your GCash number'], 422);
            if (empty($data['gcash_reference'])) $this->json(['success' => false, 'message' => 'Enter your GCash reference number'], 422);
        }

        $order = $this->Order_model->place_order($data, $cart);
        // Clear cart after order
        $this->session->set_userdata('cart', []);

        $this->json([
            'success'      => true,
            'order_number' => $order['order_number'],
            'total'        => $order['total_amount'],
            'message'      => 'Order placed successfully!',
        ]);
    }

    public function track() {
        $num   = strtoupper(trim($this->input->get('order_number') ?? ''));
        if (!$num) $this->json(['success' => false, 'message' => 'Order number required'], 400);
        $order = $this->Order_model->get_order_by_number($num);
        if (!$order) $this->json(['success' => false, 'message' => 'Order not found'], 404);
        $this->json(['success' => true, 'order' => $order]);
    }
}
