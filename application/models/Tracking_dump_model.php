<?php

class Tracking_dump_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'tracking_dump';
    }

    function insertDump($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function delete($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', (int) $id);
        $this->db->delete($this->table);

        return true;
    }

    function get_pending_tracking()
    {
        $this->slave = $this->load->database('slave', TRUE);
        $this->slave->select('id');
        $this->slave->where('created <', strtotime('-2 minutes'));
        $q = $this->slave->get($this->table);
        return $q->result();
    }
    function checkShipmentExists($awb_number){
        $this->slave = $this->load->database('slave', TRUE);
        $this->slave->select('id');
        $this->slave->where('awb_number',$awb_number);
        $q = $this->slave->get("order_shipping");
        return $q->row();
    }
}