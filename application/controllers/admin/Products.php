<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Product_model', 'Category_model'));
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
            'title' => 'Manajemen Produk',
            'products' => $this->Product_model->all(),
            'categories' => $this->Category_model->all()
        );
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/products/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function create()
    {
        $this->save();
    }

    public function edit($id)
    {
        $this->save($id);
    }

    private function save($id = NULL)
    {
        $product = $id ? $this->Product_model->find($id) : NULL;
        if ($id && !$product) {
            show_404();
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama produk', 'required');
            $this->form_validation->set_rules('category_id', 'Kategori', 'required|integer');
            $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
            $this->form_validation->set_rules('stock', 'Stok', 'required|integer');
            $this->form_validation->set_rules('description', 'Deskripsi', 'required');

            if ($this->form_validation->run()) {
                $data = array(
                    'category_id' => $this->input->post('category_id', TRUE),
                    'name' => $this->input->post('name', TRUE),
                    'description' => $this->input->post('description', TRUE),
                    'price' => $this->input->post('price', TRUE),
                    'stock' => $this->input->post('stock', TRUE),
                    'is_featured' => $this->input->post('is_featured') ? 1 : 0
                );

                $image = $this->upload_image();
                if ($image) {
                    $data['image'] = $image;
                } elseif (!$id) {
                    $data['image'] = 'default-product.jpg';
                }

                if ($id) {
                    $this->Product_model->update($id, $data);
                    $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
                } else {
                    $this->Product_model->create($data);
                    $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
                }
                redirect('admin/products');
            }
        }

        $data = array(
            'title' => $id ? 'Edit Produk' : 'Tambah Produk',
            'product' => $product,
            'categories' => $this->Category_model->all()
        );
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/products/form', $data);
        $this->load->view('admin/layout/footer');
    }

    private function upload_image()
    {
        if (empty($_FILES['image']['name'])) {
            return NULL;
        }

        $config = array(
            'upload_path' => FCPATH . 'uploads/products/',
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 2048,
            'encrypt_name' => TRUE
        );
        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            return $this->upload->data('file_name');
        }

        $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
        return NULL;
    }

    public function delete($id)
    {
        $this->Product_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('admin/products');
    }
}
