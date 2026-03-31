<?php

class Courier_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'courier';
        $this->user_courier = 'user_couriers';
    }

    function getByCourierid($courier_id = false)
    {
        if (!$courier_id)
            return false;
        $this->db->select("name");
        $this->db->where('id', $courier_id);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function showingToUsers()
    {

        $this->db->where('show_to_users', '1');
        $this->db->order_by('name', 'ASC');
        $q = $this->db->get($this->table);

        return $q->result();
    }
}
