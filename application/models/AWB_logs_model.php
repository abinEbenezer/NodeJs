<?php

class AWB_logs_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'awb_logs';
    }


    function saveAWBLog($source = false, $awb = false, $data = array())
    {
     
        $save = array(
            'awb' => $awb,
            'data' => $data,
            'source' => $source,
            'created_at' => date("Y-m-d H:i:s"),
        );

        $this->db->insert($this->table, $save);
        return;
       
    }
}
