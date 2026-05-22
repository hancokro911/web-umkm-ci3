<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Product_model', 'Category_model', 'Cart_model'));
    }

    public function index()
    {
        $data = array(
            'title' => 'Beranda',
            'categories' => $this->Category_model->all(),
            'featured_products' => $this->Product_model->featured(6),
            'cart_count' => $this->Cart_model->count_items()
        );
        $this->load->view('layouts/header', $data);
        $this->load->view('shop/home', $data);
        $this->load->view('layouts/footer');
    }
}
