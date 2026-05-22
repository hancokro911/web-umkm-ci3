<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Cart_model', 'Order_model'));
    }

    public function index()
    {
        $items = $this->Cart_model->items();
        if (!$items) {
            $this->session->set_flashdata('error', 'Keranjang masih kosong.');
            redirect('cart');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('customer_name', 'Nama', 'required');
            $this->form_validation->set_rules('customer_email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('customer_phone', 'No. WhatsApp', 'required');
            $this->form_validation->set_rules('shipping_address', 'Alamat', 'required|min_length[10]');

            if ($this->form_validation->run()) {
                $customer = array(
                    'customer_name' => $this->input->post('customer_name', TRUE),
                    'customer_email' => $this->input->post('customer_email', TRUE),
                    'customer_phone' => $this->input->post('customer_phone', TRUE),
                    'shipping_address' => $this->input->post('shipping_address', TRUE),
                    'notes' => $this->input->post('notes', TRUE)
                );
                $order_id = $this->Order_model->create_from_cart($customer, $items, $this->Cart_model->total());
                if ($order_id) {
                    $this->Cart_model->clear();
                    $this->session->set_flashdata('success', 'Checkout berhasil. Pesanan Anda sedang diproses.');
                    redirect('checkout/success/' . $order_id);
                }
                $this->session->set_flashdata('error', 'Checkout gagal. Silakan coba lagi.');
            }
        }

        $user = $this->session->userdata('user');
        $data = array(
            'title' => 'Checkout',
            'items' => $items,
            'total' => $this->Cart_model->total(),
            'user' => $user,
            'cart_count' => $this->Cart_model->count_items()
        );
        $this->load->view('layouts/header', $data);
        $this->load->view('shop/checkout', $data);
        $this->load->view('layouts/footer');
    }

    public function success($id)
    {
        $order = $this->Order_model->find($id);
        if (!$order) {
            show_404();
        }
        $data = array('title' => 'Checkout Berhasil', 'order' => $order, 'cart_count' => 0);
        $this->load->view('layouts/header', $data);
        $this->load->view('shop/success', $data);
        $this->load->view('layouts/footer');
    }
}
