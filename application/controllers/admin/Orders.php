<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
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
        if ($this->input->method() === 'post') {
            $this->Order_model->update_status($this->input->post('order_id'), $this->input->post('status', TRUE));
            $this->session->set_flashdata('success', 'Status pesanan diperbarui.');
            redirect('admin/orders');
        }

        $data = array('title' => 'Manajemen Pesanan', 'orders' => $this->Order_model->all());
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/orders/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function detail($id)
    {
        $order = $this->Order_model->find($id);
        if (!$order) {
            show_404();
        }
        $data = array(
            'title' => 'Detail Pesanan',
            'order' => $order,
            'items' => $this->Order_model->items($id)
        );
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/orders/detail', $data);
        $this->load->view('admin/layout/footer');
    }
}
