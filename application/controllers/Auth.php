<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('User_model', 'Cart_model'));
    }

    public function login()
    {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $user = $this->User_model->find_by_email($this->input->post('email', TRUE));
                if ($user && password_verify($this->input->post('password'), $user->password)) {
                    $this->session->set_userdata('user', array(
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role
                    ));
                    $this->session->set_flashdata('success', 'Login berhasil. Selamat datang kembali!');
                    redirect($user->role === 'admin' ? 'admin' : 'product');
                }
                $this->session->set_flashdata('error', 'Email atau password tidak sesuai.');
            }
        }

        $data = array('title' => 'Login', 'cart_count' => $this->Cart_model->count_items());
        $this->load->view('layouts/header', $data);
        $this->load->view('auth/login');
        $this->load->view('layouts/footer');
    }

    public function register()
    {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama', 'required|min_length[3]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('phone', 'No. HP', 'required');

            if ($this->form_validation->run()) {
                $id = $this->User_model->create(array(
                    'name' => $this->input->post('name', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'password' => $this->input->post('password'),
                    'phone' => $this->input->post('phone', TRUE),
                    'address' => $this->input->post('address', TRUE)
                ));
                $this->session->set_userdata('user', array(
                    'id' => $id,
                    'name' => $this->input->post('name', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'role' => 'customer'
                ));
                $this->session->set_flashdata('success', 'Akun berhasil dibuat.');
                redirect('product');
            }
        }

        $data = array('title' => 'Register', 'cart_count' => $this->Cart_model->count_items());
        $this->load->view('layouts/header', $data);
        $this->load->view('auth/register');
        $this->load->view('layouts/footer');
    }

    public function logout()
    {
        $this->session->unset_userdata('user');
        $this->session->set_flashdata('success', 'Anda sudah logout.');
        redirect();
    }
}
