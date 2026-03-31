<?php

class Warehouse_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'warehouse';
        $this->user_courier = 'user_couriers';
    }

    function getUserWarehouse($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->limit(1);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByWarehousID($warehouse_id = false)
    {
        if (!$warehouse_id)
            return false;
         $this->db->select("name,contact_name,phone,email,address_1,address_2,city,state,country,zip,gst_number");
        $this->db->where('id', $warehouse_id);
        $this->db->limit(1);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->row();
    }
    
    function getUserAllWarehouse($user_id = false, $only_active = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);

        if ($only_active)
            $this->db->where('active', '1');

        $this->db->order_by('id', 'desc');

        $q = $this->db->get($this->table);
        return $q->result();
    }
}
