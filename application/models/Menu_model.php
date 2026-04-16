<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

    public function get_categories() {
        return $this->db->where('is_active', 1)->order_by('display_order')->get('categories')->result_array();
    }

    public function get_all_categories() {
        return $this->db->order_by('display_order')->get('categories')->result_array();
    }

    public function get_category($id) {
        return $this->db->where('id', $id)->get('categories')->row_array();
    }

    public function get_items_by_category($cat_id) {
        return $this->db->where('category_id', $cat_id)->where('is_available', 1)->order_by('name')->get('menu_items')->result_array();
    }

    public function get_all_items() {
        return $this->db->select('m.*, c.name as category_name')
            ->from('menu_items m')
            ->join('categories c', 'c.id = m.category_id')
            ->order_by('c.display_order, m.name')
            ->get()->result_array();
    }

    public function get_featured() {
        return $this->db->select('m.*, c.name as category_name')
            ->from('menu_items m')
            ->join('categories c', 'c.id = m.category_id')
            ->where('m.is_featured', 1)
            ->where('m.is_available', 1)
            ->limit(8)
            ->get()->result_array();
    }

    public function get_item($id) {
        return $this->db->where('id', $id)->get('menu_items')->row_array();
    }

    public function get_menu_with_categories() {
        $cats  = $this->get_categories();
        foreach ($cats as &$cat) {
            $cat['items'] = $this->get_items_by_category($cat['id']);
        }
        return $cats;
    }

    public function add_item($data) {
        $this->db->insert('menu_items', $data);
        return $this->db->insert_id();
    }

    public function update_item($id, $data) {
        return $this->db->where('id', $id)->update('menu_items', $data);
    }

    public function delete_item($id) {
        return $this->db->where('id', $id)->delete('menu_items');
    }

    public function add_category($data) {
        $this->db->insert('categories', $data);
        return $this->db->insert_id();
    }

    public function update_category($id, $data) {
        return $this->db->where('id', $id)->update('categories', $data);
    }
}
