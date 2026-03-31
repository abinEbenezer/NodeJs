<?php

class Tariff_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'cargo_tariff_rates';
    }

    function get()
    {
        $this->db->select("*");
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($filter = array())
    {
        $this->db->select('count(DISTINCT cargo_tariff_rates.id) as total');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function edit_rate($updaterate,$id)
    {
        if (!$id || !$updaterate)
            return false;

        $this->db->where('id', $id);
        $this->db->set($updaterate);
        $this->db->update($this->table);
        return true;
    }
}
?>