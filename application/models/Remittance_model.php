<?php

class Remittance_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'remittance';
    }

    function remittedAmount($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select('sum(amount) as  total');
        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function lastRemittance($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select('amount as  total');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $total = $q->row();
        return !empty($total) ? $total->total : '0';
    }

    function remittanceHistory($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select('*');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);

        return $q->result();
    }
}
