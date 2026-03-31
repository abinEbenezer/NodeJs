<?php

class Operation_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
    }

    function stuckedShipments()
    {
        
        $this->db->select('courier_id, count(*) as total');

        $this->db->where('status_updated_at <', strtotime('-3 days midnight'));
        $this->db->where('status_updated_at !=', '');

        $this->db->where_in('ship_status', $this->config->item('shipment_in_transit_status'));

        $this->db->group_by('courier_id');

        $this->db->order_by('total', 'desc');

        $q = $this->db->get('order_shipping');
        //echo $this->db->last_query();
        // exit;

        return $q->result();
    }
}
