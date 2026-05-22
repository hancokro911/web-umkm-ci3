<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Product_model', 'Order_model'));
        $this->require_admin();
    }

    private function require_admin()
    {
        $user = $this->session->userdata('user');
        if (!$user || $user['role'] !== 'admin') {
            $this->session->set_flashdata('error', 'Silakan login sebagai admin.');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = array(
            'title' => 'Dashboard Admin',
            'product_count' => $this->Product_model->count_all(),
            'order_count' => $this->Order_model->count_all(),
            'revenue' => $this->Order_model->revenue(),
            'orders' => array_slice($this->Order_model->all(), 0, 6)
        );
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }
}
