<?php

class Shipping_pod_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'shipping_pod';
    }


    function insert($save=false)
    {
        if (empty($save))
            return false;

        $this->db->insert($this->table, $save);
        return;
       
    }
}
