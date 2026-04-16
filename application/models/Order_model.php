<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function generate_order_number() {
        return 'MI-' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
    }

    public function place_order($order_data, $cart_items) {
        $subtotal = 0;
        foreach ($cart_items as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        $delivery_fee = $this->config->item('delivery_fee') ?: 50.00;
        $total        = $subtotal + $delivery_fee;

        // Insert customer if new
        $customer_id = $this->_upsert_customer([
            'full_name' => $order_data['customer_name'],
            'phone'     => $order_data['customer_phone'],
            'email'     => $order_data['customer_email'] ?? '',
            'address'   => $order_data['customer_address'],
        ]);

        $order = [
            'order_number'     => $this->generate_order_number(),
            'customer_id'      => $customer_id,
            'customer_name'    => $order_data['customer_name'],
            'customer_phone'   => $order_data['customer_phone'],
            'customer_address' => $order_data['customer_address'],
            'delivery_notes'   => $order_data['delivery_notes'] ?? '',
            'payment_method'   => $order_data['payment_method'],
            'gcash_number'     => $order_data['gcash_number'] ?? '',
            'gcash_reference'  => $order_data['gcash_reference'] ?? '',
            'subtotal'         => $subtotal,
            'delivery_fee'     => $delivery_fee,
            'total_amount'     => $total,
            'status'           => 'pending',
            'payment_status'   => ($order_data['payment_method'] === 'gcash') ? 'paid' : 'unpaid',
        ];

        $this->db->insert('orders', $order);
        $order_id = $this->db->insert_id();

        // Insert order items
        foreach ($cart_items as $item) {
            $menu_item = $this->db->where('id', $item['id'])->get('menu_items')->row_array();
            if (!$menu_item) continue;
            $this->db->insert('order_items', [
                'order_id'     => $order_id,
                'menu_item_id' => $item['id'],
                'item_name'    => $menu_item['name'],
                'item_price'   => $menu_item['price'],
                'quantity'     => $item['qty'],
                'subtotal'     => $menu_item['price'] * $item['qty'],
            ]);
        }

        // Insert payment
        $this->db->insert('payments', [
            'order_id'         => $order_id,
            'amount'           => $total,
            'payment_method'   => $order_data['payment_method'],
            'reference_number' => $order_data['gcash_reference'] ?? '',
            'status'           => ($order_data['payment_method'] === 'gcash') ? 'completed' : 'pending',
        ]);

        $order['id']           = $order_id;
        $order['total_amount'] = $total;
        return $order;
    }

    private function _upsert_customer($data) {
        $existing = $this->db->where('phone', $data['phone'])->get('customers')->row_array();
        if ($existing) {
            $this->db->where('id', $existing['id'])->update('customers', [
                'full_name' => $data['full_name'],
                'address'   => $data['address'],
            ]);
            return $existing['id'];
        }
        $this->db->insert('customers', $data);
        return $this->db->insert_id();
    }

    public function get_order_by_number($order_number) {
        $order = $this->db->where('order_number', $order_number)->get('orders')->row_array();
        if ($order) {
            $order['items'] = $this->db->where('order_id', $order['id'])->get('order_items')->result_array();
        }
        return $order;
    }

    public function get_order($id) {
        $order = $this->db->where('id', $id)->get('orders')->row_array();
        if ($order) {
            $order['items'] = $this->db->where('order_id', $id)->get('order_items')->result_array();
        }
        return $order;
    }

    public function get_all_orders($status = null, $limit = 100) {
        $this->db->select('o.*, COUNT(oi.id) as item_count')
            ->from('orders o')
            ->join('order_items oi', 'o.id = oi.order_id', 'left')
            ->group_by('o.id')
            ->order_by('o.created_at', 'DESC')
            ->limit($limit);
        if ($status) $this->db->where('o.status', $status);
        return $this->db->get()->result_array();
    }

    public function update_status($id, $status) {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($status === 'delivered') {
            $data['payment_status'] = 'paid';
            $this->db->where('order_id', $id)->update('payments', ['status' => 'completed', 'paid_at' => date('Y-m-d H:i:s')]);
        }
        return $this->db->where('id', $id)->update('orders', $data);
    }

    public function get_stats() {
        $today = date('Y-m-d');
        return [
            'total_orders'    => $this->db->count_all('orders'),
            'pending_orders'  => $this->db->where('status', 'pending')->count_all_results('orders'),
            'todays_orders'   => $this->db->where('DATE(created_at)', $today)->count_all_results('orders'),
            'todays_revenue'  => $this->db->select_sum('total_amount')->where('DATE(created_at)', $today)->where('status !=', 'cancelled')->get('orders')->row()->total_amount ?? 0,
            'total_items'     => $this->db->count_all('menu_items'),
            'total_customers' => $this->db->count_all('customers'),
        ];
    }

    public function get_customers() {
        return $this->db->select('c.*, COUNT(o.id) as total_orders, COALESCE(SUM(o.total_amount),0) as total_spent')
            ->from('customers c')
            ->join('orders o', 'c.id = o.customer_id', 'left')
            ->group_by('c.id')
            ->order_by('c.created_at', 'DESC')
            ->get()->result_array();
    }
}
