<?php

class Zonal_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'my_contract_zonal';
    }

    function get()
    {
        $this->db->select("*");
        $q = $this->db->get($this->table);
        return $q->result();
    }

  
  
   

   
}
