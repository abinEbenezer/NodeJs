<?php

class Franchise_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'franchise_courier';
    }

    function getByIDs($courier_id = false, $user_id = false)
    {
        $this->db->where('courier_id', $courier_id);
        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

     function getByIDsb2b($courier_id = false, $user_id = false)
    {
        $this->db->where('courier_id', $courier_id);
        $this->db->where('user_id', $user_id);
        $this->db->where('api_field_6', 'b2b');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function login_role($userid)
     {
         $this->db->where('id', $userid);
         $q = $this->db->get('users');
         return $q->row();
     }
}