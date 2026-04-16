<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_model');
        $this->load->library('session');
        header('Content-Type: application/json');
    }

    private function json($data) { echo json_encode($data); exit; }

    private function get_cart() {
        return $this->session->userdata('cart') ?: [];
    }

    private function save_cart($cart) {
        $this->session->set_userdata('cart', $cart);
    }

    public function get() {
        $this->json(['success' => true, 'cart' => $this->get_cart()]);
    }

    public function add() {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);
        $id   = (int)($data['id'] ?? 0);
        $item = $this->Menu_model->get_item($id);
        if (!$item || !$item['is_available']) {
            $this->json(['success' => false, 'message' => 'Item not available']);
        }
        $cart = $this->get_cart();
        $found = false;
        foreach ($cart as &$ci) {
            if ($ci['id'] == $id) { $ci['qty']++; $found = true; break; }
        }
        if (!$found) {
            $cart[] = [
                'id'    => $item['id'],
                'name'  => $item['name'],
                'price' => (float)$item['price'],
                'image' => $item['image'],
                'qty'   => 1,
            ];
        }
        $this->save_cart($cart);
        $this->json(['success' => true, 'cart' => $cart, 'count' => array_sum(array_column($cart, 'qty'))]);
    }

    public function update() {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);
        $id   = (int)($data['id'] ?? 0);
        $qty  = (int)($data['qty'] ?? 1);
        $cart = $this->get_cart();
        if ($qty <= 0) {
            $cart = array_values(array_filter($cart, fn($c) => $c['id'] != $id));
        } else {
            foreach ($cart as &$ci) { if ($ci['id'] == $id) { $ci['qty'] = $qty; break; } }
        }
        $this->save_cart($cart);
        $this->json(['success' => true, 'cart' => $cart, 'count' => array_sum(array_column($cart, 'qty'))]);
    }

    public function remove() {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);
        $id   = (int)($data['id'] ?? 0);
        $cart = array_values(array_filter($this->get_cart(), fn($c) => $c['id'] != $id));
        $this->save_cart($cart);
        $this->json(['success' => true, 'cart' => $cart, 'count' => array_sum(array_column($cart, 'qty'))]);
    }

    public function clear() {
        $this->save_cart([]);
        $this->json(['success' => true]);
    }
}
