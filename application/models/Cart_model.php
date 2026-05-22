<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart_model extends CI_Model
{
    private function owner_where()
    {
        $user = $this->session->userdata('user');
        if ($user) {
            return array('cart.user_id' => $user['id']);
        }
        return array('cart.session_id' => session_id());
    }

    private function owner_data()
    {
        $user = $this->session->userdata('user');
        return array(
            'user_id' => $user ? $user['id'] : NULL,
            'session_id' => session_id()
        );
    }

    public function items()
    {
        return $this->db->select('cart.*, products.name, products.price, products.image, products.stock')
            ->from('cart')
            ->join('products', 'products.id = cart.product_id')
            ->where($this->owner_where())
            ->order_by('cart.created_at', 'DESC')
            ->get()
            ->result();
    }

    public function add($product_id, $quantity = 1)
    {
        $where = $this->owner_where();
        $where['cart.product_id'] = $product_id;
        $existing = $this->db->get_where('cart', $where)->row();

        if ($existing) {
            return $this->db->where('id', $existing->id)->update('cart', array(
                'quantity' => $existing->quantity + $quantity,
                'updated_at' => date('Y-m-d H:i:s')
            ));
        }

        $data = $this->owner_data();
        $data['product_id'] = $product_id;
        $data['quantity'] = $quantity;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('cart', $data);
    }

    public function update_quantity($id, $quantity)
    {
        $quantity = max(1, (int) $quantity);
        return $this->db->where($this->owner_where())
            ->where('id', $id)
            ->update('cart', array('quantity' => $quantity, 'updated_at' => date('Y-m-d H:i:s')));
    }

    public function remove($id)
    {
        return $this->db->where($this->owner_where())->where('id', $id)->delete('cart');
    }

    public function clear()
    {
        return $this->db->where($this->owner_where())->delete('cart');
    }

    public function total()
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item->price * $item->quantity;
        }
        return $total;
    }

    public function count_items()
    {
        $row = $this->db->select_sum('quantity')
            ->from('cart')
            ->where($this->owner_where())
            ->get()
            ->row();
        return (int) ($row && $row->quantity ? $row->quantity : 0);
    }
}
