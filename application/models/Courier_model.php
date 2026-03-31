<?php

class Courier_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'courier';
        $this->user_courier = 'user_couriers';
    }

    function list_couriers($active = false, $order_type = 'ecom')
    {
        //if ($active)
        $this->db->where('order_type', $order_type);
        $this->db->where('courier_type !=', 'Express');
        $this->db->where('status', '1');
        $this->db->order_by('name', 'asc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function listAllCouriersecom($order_type = 'ecom')
    {
        $this->db->where('order_type', $order_type);
        $this->db->where('status', '1');
        $this->db->where('user_id', '0');
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function listAllCouriers($order_type = 'ecom')
    {
        $this->db->where('order_type', $order_type);
        $this->db->where('status', '1');
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    // This is for Pricing show in admin side....
    function listAll_CouriersPricing($order_type = 'ecom')
    {
        $this->db->where('order_type', $order_type);
        $this->db->where('status', '1');
        $this->db->where('user_id','0');
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function listAllCouriersDetails($order_type = 'ecom')
    {
        $this->db->where('order_type', $order_type);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function showingToUsers()
    {
        $this->db->where('show_to_users', '1');
        $this->db->order_by('name', 'ASC');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function approvedToUser($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->limit(1);
        $q = $this->db->get($this->user_courier);
        return $q->row();
    }

    function list_franchise_couriers($user_id = false, $order_type = 'ecom')
    {
        if (!$user_id)
            return false;

        $this->db->select("courier.*");
        $this->db->where('courier.user_id', $user_id);
        $this->db->group_start();
        $this->db->where('courier.order_type', $order_type);
        $this->db->or_where('courier.order_type', 'cargo');
        $this->db->group_end();
        $this->db->where('franchise_courier.status', '1');
        $this->db->join('franchise_courier', 'franchise_courier.courier_id = courier.id', 'inner');
        $this->db->order_by('courier.name', 'asc');
        $q = $this->db->get('courier');
        return $q->result();
    }

    function getByUserIdAndType($user_id){

        if(!$user_id)
            return false;

        $this->db->where('api_field_6', 'b2c');
        $this->db->where('status', '1');
        $this->db->where('user_id', $user_id);
        $q = $this->db->get('franchise_courier');
        return $q->result();
    }

    function showinguserscourier($user_id)
    {
        $this->db->select("id,display_name,name");
        $this->db->where('user_id', $user_id);
        $this->db->order_by('name', 'ASC');
        $q = $this->db->get($this->table);
        return $q->result();
    }

}