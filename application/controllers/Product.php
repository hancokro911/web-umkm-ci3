<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Product_model', 'Category_model', 'Cart_model'));
    }

    public function index()
    {
        $filters = array(
            'keyword' => $this->input->get('q', TRUE),
            'category_id' => $this->input->get('category', TRUE)
        );
        $data = array(
            'title' => 'Katalog Produk',
            'products' => $this->Product_model->all($filters),
            'categories' => $this->Category_model->all(),
            'filters' => $filters,
            'cart_count' => $this->Cart_model->count_items()
        );
        $this->load->view('layouts/header', $data);
        $this->load->view('shop/products', $data);
        $this->load->view('layouts/footer');
    }

    public function detail($id)
    {
        $product = $this->Product_model->find($id);
        if (!$product) {
            show_404();
        }

        $data = array(
            'title' => $product->name,
            'product' => $product,
            'cart_count' => $this->Cart_model->count_items()
        );
        $this->load->view('layouts/header', $data);
        $this->load->view('shop/product_detail', $data);
        $this->load->view('layouts/footer');
    }
}
