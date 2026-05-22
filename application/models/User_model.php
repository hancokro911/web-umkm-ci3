<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function find_by_email($email)
    {
        return $this->db->get_where('users', array('email' => $email))->row();
    }

    public function find($id)
    {
        return $this->db->get_where('users', array('id' => $id))->row();
    }

    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['role'] = isset($data['role']) ? $data['role'] : 'customer';
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }
}
