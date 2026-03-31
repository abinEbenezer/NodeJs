<?php

class Weight_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->shipping_table = 'order_shipping';
    }




    function getWeightUploadHistory($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("
        s.id as shipment_id,
        s.awb_number,
        s.weight_upload_date,
        s.weight_applied_date,
        s.courier_billed_weight,
        s.courier_actual_weight,
        s.courier_volumetric_weight,
        s.courier_length,
        s.courier_height,
        s.courier_breadth,
        s.charged_weight,
        s.ship_status,
        s.calculated_weight,
        s.created,
        s.weight_dispute_raised,
        s.weight_dispute_accepted,
        s.pending_weight_charges,
        s.extra_weight_charges,
        s.rto_extra_weight_charges,
        o.order_id,
        o.package_weight,
        o.package_length,
        o.package_height,
        o.package_breadth,
        c.name as courier_name,
        group_concat(p.product_name) as product_name,
        ");

        if (!empty($filter['start_date'])) {
            $this->db->where("s.weight_applied_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.weight_applied_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.weight_applied_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('s.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('p.product_name', $filter['product_name']);
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('s.courier_id', $filter['courier_id']);
        }

        $this->db->where('s.user_id', $user_id);

        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->order_by('s.weight_applied_date', 'desc');
        $this->db->group_by('s.id');

        $this->db->where("(s.extra_weight_charges > 0 OR s.pending_weight_charges > 0 )");
        $this->db->join('orders as o', 'o.id = s.order_id', "LEFT");
        $this->db->join('order_products as p', 'p.order_id = o.id', 'LEFT');
        $this->db->join('courier as c', 'c.id = s.courier_id', "LEFT");

        $this->db->from($this->shipping_table . " as s");
        $q = $this->db->get();
        //echo $this->db->last_query();
        //exit;
        return $q->result();
    }

    function countWeightUploadHistory($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("count(DISTINCT s.awb_number) as total");

        if (!empty($filter['start_date'])) {
            $this->db->where("s.weight_applied_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.weight_applied_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('s.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('p.product_name', $filter['product_name']);
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('s.courier_id', $filter['courier_id']);
        }

        $this->db->where('s.user_id', $user_id);
        $this->db->where("(s.extra_weight_charges > 0 OR s.pending_weight_charges > 0 )");
        $this->db->join('orders as o', 'o.id = s.order_id', "LEFT");
        $this->db->join('order_products as p', 'p.order_id = o.id', 'LEFT');
        $this->db->join('courier as c', 'c.id = s.courier_id', "LEFT");
        $this->db->from($this->shipping_table . " as s");
        $q = $this->db->get();
        return $q->row()->total;
    }

    function getRecordsForAutoAcceptWeight()
    {
        //$this->db->select('id');
        $this->db->where('pending_weight_charges > ', '0');
        $this->db->where('weight_dispute_raised', '0');
        $this->db->where('weight_dispute_accepted', '0');

        // $this->db->limit(500);
        $this->db->order_by('weight_applied_date', 'asc');

        $this->db->where('weight_applied_date <=', time() - $this->config->item('weight_dispute_time_limit'));

        $q = $this->db->get($this->shipping_table);
        return $q->result();
    }
}
