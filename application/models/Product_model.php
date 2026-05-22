<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model
{
    public function all($filters = array())
    {
        $this->db->select('products.*, categories.name AS category_name')
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left');

        if (!empty($filters['category_id'])) {
            $this->db->where('products.category_id', $filters['category_id']);
        }

        if (!empty($filters['keyword'])) {
            $this->db->group_start()
                ->like('products.name', $filters['keyword'])
                ->or_like('products.description', $filters['keyword'])
                ->group_end();
        }

        return $this->db->order_by('products.created_at', 'DESC')->get()->result();
    }

    public function featured($limit = 6)
    {
        return $this->db->select('products.*, categories.name AS category_name')
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_featured', 1)
            ->order_by('products.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result();
    }

    public function find($id)
    {
        return $this->db->select('products.*, categories.name AS category_name')
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.id', $id)
            ->get()
            ->row();
    }

    public function create($data)
    {
        $data['slug'] = url_title($data['name'], '-', TRUE);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('products', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        if (isset($data['name'])) {
            $data['slug'] = url_title($data['name'], '-', TRUE);
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update('products', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('products');
    }

    public function count_all()
    {
        return $this->db->count_all('products');
    }
}
