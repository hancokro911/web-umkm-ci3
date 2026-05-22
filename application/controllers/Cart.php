<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Cart_model', 'Product_model'));
    }

    public function index()
    {
        $data = array(
            'title' => 'Keranjang',
            'items' => $this->Cart_model->items(),
            'total' => $this->Cart_model->total(),
            'cart_count' => $this->Cart_model->count_items()
        );
        $this->load->view('layouts/header', $data);
        $this->load->view('shop/cart', $data);
        $this->load->view('layouts/footer');
    }

    public function add($product_id)
    {
        $product = $this->Product_model->find($product_id);
        if (!$product || $product->stock <= 0) {
            $this->session->set_flashdata('error', 'Produk tidak tersedia.');
            redirect('product');
        }

        $quantity = max(1, (int) $this->input->post('quantity'));
        $this->Cart_model->add($product_id, $quantity);
        $this->session->set_flashdata('success', 'Produk ditambahkan ke keranjang.');
        redirect($this->input->server('HTTP_REFERER') ? $this->input->server('HTTP_REFERER') : 'cart');
    }

    public function update()
    {
        $quantities = $this->input->post('quantity');
        if (is_array($quantities)) {
            foreach ($quantities as $id => $quantity) {
                $this->Cart_model->update_quantity($id, $quantity);
            }
        }
        $this->session->set_flashdata('success', 'Keranjang diperbarui.');
        redirect('cart');
    }

    public function remove($id)
    {
        $this->Cart_model->remove($id);
        $this->session->set_flashdata('success', 'Produk dihapus dari keranjang.');
        redirect('cart');
    }
}
