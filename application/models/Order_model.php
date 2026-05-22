<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model
{
    public function create_from_cart($customer, $items, $total)
    {
        $user = $this->session->userdata('user');
        $this->db->trans_start();
        $this->db->insert('orders', array(
            'user_id' => $user ? $user['id'] : NULL,
            'order_code' => 'INV-' . date('YmdHis') . rand(10, 99),
            'customer_name' => $customer['customer_name'],
            'customer_email' => $customer['customer_email'],
            'customer_phone' => $customer['customer_phone'],
            'shipping_address' => $customer['shipping_address'],
            'notes' => $customer['notes'],
            'total' => $total,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ));
        $order_id = $this->db->insert_id();

        foreach ($items as $item) {
            $this->db->insert('order_items', array(
                'order_id' => $order_id,
                'product_id' => $item->product_id,
                'product_name' => $item->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->price * $item->quantity
            ));
            $this->db->set('stock', 'GREATEST(stock - ' . (int) $item->quantity . ', 0)', FALSE)
                ->where('id', $item->product_id)
                ->update('products');
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? $order_id : FALSE;
    }

    public function all()
    {
        return $this->db->order_by('created_at', 'DESC')->get('orders')->result();
    }

    public function find($id)
    {
        return $this->db->get_where('orders', array('id' => $id))->row();
    }

    public function items($order_id)
    {
        return $this->db->get_where('order_items', array('order_id' => $order_id))->result();
    }

    public function update_status($id, $status)
    {
        return $this->db->where('id', $id)->update('orders', array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ));
    }

    public function count_all()
    {
        return $this->db->count_all('orders');
    }

    public function revenue()
    {
        $row = $this->db->select_sum('total')->where('status !=', 'cancelled')->get('orders')->row();
        return (float) ($row && $row->total ? $row->total : 0);
    }
}
