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

    function deleteByAWB($awb = false)
    {
        if (!$awb)
            return false;

        $this->tracking_db->where('awb_number', $awb);
        $this->tracking_db->delete($this->table);
        return true;
    }

    function deleteByAWBEventTime($awb = false, $event_time = false)
    {
        if (!$awb || !$event_time)
            return false;

        $this->tracking_db->where('awb_number', $awb);
        $this->tracking_db->where('event_time', $event_time);
        $this->tracking_db->delete($this->table);
        return true;
    }

    function batchInsert($save = array())
    {
        if (empty($save))
            return false;

        $this->tracking_db->insert_batch($this->table, $save);
        return true;
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $this->tracking_db->insert($this->table, $save);
        return true;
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

    function insertShipmentTracking($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert($this->shipment_tracking, $save);
        return true;
    }

    function updateShipmentTracking($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update($this->shipment_tracking);
        return true;
    }

    function getTrackingBYShipmentID($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->db->where('shipment_id', $shipment_id);
        $this->db->limit(1);
        $q = $this->db->get($this->shipment_tracking);
        return $q->row();
    }

    function deleteDuplicateForAWB($awb = false)
    {
        if (!$awb)
            return false;

        $this->tracking_db->query("delete from awb_tracking
            where awb_number = '{$awb}' and id not in(
           SELECT * FROM(
           SELECT max(id) FROM `awb_tracking` where awb_number = '{$awb}' group by event_time
           ) temp)");

        return true;
    }

    function batchInsertNewDB($save = array())
    {
        if (empty($save))
            return false;

        $tracking = $this->load->database('awb_tracking', TRUE);

        $tracking->insert_batch($this->table, $save);
        return true;
    }

    //  wenhook awb_tracking table
    function getOrderTrackingHistoryByStatusCode($awb_no = false, $StatusCode = false, $StatusDate = false, $StatusTime = false){
        $tracking = $this->load->database('awb_tracking', TRUE);

        $this->tracking_db->select("id,awb_number,".
            "FROM_UNIXTIME(awb_tracking.event_time,'%d-%m-%Y %H:%i:%s') as event_date,"
                . " status_code"
        );
        $this->tracking_db->where('awb_number', $awb_no);
        $this->tracking_db->where('status_code', $StatusCode);
        $this->tracking_db->limit(1);
        $q = $this->tracking_db->get($this->table);
        return $q->row();
        //   print_r($this->db->last_query());    
        // die; 
       
    }

    function updateWebHookAwbTracking($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $this->tracking_db->where('id', $id);
        $this->tracking_db->set($update);
        $this->tracking_db->update($this->table);
        return true;
    }

    function webhookInsert($save = array())
    {
        if (empty($save))
            return false;

        $this->tracking_db->insert($this->table, $save);
        return $this->tracking_db->insert_id();
         
    }
}
