<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Menu_model', 'Order_model', 'Settings_model']);
        $this->load->library('session');
    }

    // ── Homepage ──────────────────────────────────────────────
    public function index() {
        $data = [
            'title'    => 'Mang Inasar – Online Food Ordering',
            'featured' => $this->Menu_model->get_featured(),
            'settings' => $this->Settings_model->get_all(),
            'customer' => $this->session->userdata('customer'),
        ];
        $this->load->view('customer/layout_header', $data);
        $this->load->view('customer/home', $data);
        $this->load->view('customer/layout_footer', $data);
    }

    // ── Full Menu ─────────────────────────────────────────────
    public function menu() {
        $data = [
            'title'      => 'Menu – Mang Inasar',
            'categories' => $this->Menu_model->get_menu_with_categories(),
            'settings'   => $this->Settings_model->get_all(),
            'customer'   => $this->session->userdata('customer'),
        ];
        $this->load->view('customer/layout_header', $data);
        $this->load->view('customer/menu', $data);
        $this->load->view('customer/layout_footer', $data);
    }

    // ── Track Order ───────────────────────────────────────────
    public function track($order_number = null) {
        $order = null;
        if ($order_number) {
            $order = $this->Order_model->get_order_by_number(strtoupper($order_number));
        }
        $data = [
            'title'        => 'Track Order – Mang Inasar',
            'order'        => $order,
            'order_number' => $order_number,
            'settings'     => $this->Settings_model->get_all(),
            'customer'     => $this->session->userdata('customer'),
        ];
        $this->load->view('customer/layout_header', $data);
        $this->load->view('customer/track', $data);
        $this->load->view('customer/layout_footer', $data);
    }

    public function track_order($order_number = null) {
        $this->track($order_number);
    }
}
