<?php

class Tracking_model extends MY_model
{
    var $tracking_db;

    public function __construct()
    {
        parent::__construct();
        $this->table = 'awb_tracking';
        $this->shipment_tracking = 'shipment_tracking';

        $this->tracking_db = $this->load->database('awb_tracking', TRUE);
    }

    function getByAWB($awb = false)
    {
        if (!$awb)
            return false;

        $this->tracking_db->where('awb_number', $awb);
        $this->tracking_db->order_by('event_time', 'desc');
        $this->tracking_db->group_by('event_time');
        $q = $this->tracking_db->get($this->table);
        return $q->result();
    }

}
