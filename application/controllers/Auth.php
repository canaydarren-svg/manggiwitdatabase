<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Settings_model']);
        $this->load->library('session');
    }

    public function login() {
        if ($this->session->userdata('customer')) redirect('/');
        $data = ['title' => 'Sign In – Mang Inasar', 'error' => '', 'settings' => $this->Settings_model->get_all()];
        $this->load->view('auth/login', $data);
    }

    public function do_login() {
        $identifier = trim($this->input->post('identifier'));
        $password   = trim($this->input->post('password'));
        $customer   = $this->User_model->validate_customer($identifier, $password);
        if (!$customer) {
            $data = ['title' => 'Sign In – Mang Inasar', 'error' => 'Incorrect email/phone or password.', 'settings' => $this->Settings_model->get_all()];
            $this->load->view('auth/login', $data);
            return;
        }
        $this->session->set_userdata('customer', [
            'id'    => $customer['id'],
            'name'  => $customer['full_name'],
            'email' => $customer['email'],
            'phone' => $customer['phone'],
            'address' => $customer['address'],
        ]);
        redirect('/');
    }

    public function register() {
        if ($this->session->userdata('customer')) redirect('/');
        $data = ['title' => 'Create Account – Mang Inasar', 'error' => '', 'settings' => $this->Settings_model->get_all()];
        $this->load->view('auth/register', $data);
    }

    public function do_register() {
        $fname    = trim($this->input->post('fname'));
        $lname    = trim($this->input->post('lname'));
        $email    = trim($this->input->post('email'));
        $phone    = trim($this->input->post('phone'));
        $address  = trim($this->input->post('address'));
        $password = trim($this->input->post('password'));
        $confirm  = trim($this->input->post('confirm'));

        $error = '';
        if (!$fname || !$lname || !$email || !$phone || !$password)   $error = 'Please fill in all required fields.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))            $error = 'Please enter a valid email address.';
        elseif (strlen($password) < 6)                                 $error = 'Password must be at least 6 characters.';
        elseif ($password !== $confirm)                                $error = 'Passwords do not match.';
        elseif (!$this->input->post('terms'))                          $error = 'Please agree to the Terms of Service.';

        if ($error) {
            $data = ['title' => 'Create Account – Mang Inasar', 'error' => $error, 'settings' => $this->Settings_model->get_all()];
            $this->load->view('auth/register', $data);
            return;
        }

        $result = $this->User_model->register_customer([
            'full_name' => "$fname $lname",
            'email'     => $email,
            'phone'     => $phone,
            'address'   => $address,
            'password'  => $password,
        ]);

        if (!$result['success']) {
            $data = ['title' => 'Create Account – Mang Inasar', 'error' => $result['message'], 'settings' => $this->Settings_model->get_all()];
            $this->load->view('auth/register', $data);
            return;
        }

        $c = $result['customer'];
        $this->session->set_userdata('customer', [
            'id' => $c['id'], 'name' => $c['full_name'],
            'email' => $c['email'], 'phone' => $c['phone'], 'address' => $address,
        ]);
        $this->session->set_flashdata('success', 'Account created! Welcome to Mang Inasar 🎉');
        redirect('/');
    }

    public function logout() {
        $this->session->unset_userdata('customer');
        redirect('/login');
    }
}
