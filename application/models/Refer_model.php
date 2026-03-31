<?php

class Refer_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->refer_rate_table = 'referral_rate';
    }

    function userReferRate($user_id = false) {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->limit('1');
        $q = $this->db->get($this->refer_rate_table);
        
        return $q->row();
    }

    function countTotalRefers($user_id = false, $start_date = false, $end_date = false) {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $start_date = date('Y-m-d', $start_date) . ' 00:00:00';
        $end_date = date('Y-m-d', $end_date) . ' 23:59:59';

        $this->db->where('created >= ', $start_date);
        $this->db->where('created <= ', $end_date);

        $this->db->select('count(*) as total');
        $this->db->where('referral_id', $user_id);
        $q = $this->db->get('users');
        return $q->row()->total;
    }

    function countShipments($user_id = false, $start_date = false, $end_date = false) {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();


        $this->db->select(""
                . "sum(case when (orders.order_payment_type = 'cod') then 1 else 0 end) as cod_shipments,"
                . "sum(case when (orders.order_payment_type = 'prepaid') then 1 else 0 end) as prepaid_shipments,"
                . "sum(1) as total_shipments,"
        );

        $this->db->where("orders.user_id IN (Select id from users where referral_id = '{$user_id}')");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);

        $this->db->where_not_in('order_shipping.ship_status', array('new', 'booked', 'pending pickup', 'cancelled'));
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function sellerWiseShipments($user_id = false, $start_date = false, $end_date = false) {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();


        $this->db->select(""
                . "users.id as user_id, users.company_name as company_name,"
                . "sum(1) as total_shipments,"
        );

        $this->db->where("orders.user_id IN (Select id from users where referral_id = '{$user_id}')");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);

        $this->db->group_by('orders.user_id');
        $this->db->order_by('total_shipments', 'desc');

        $this->db->where_not_in('order_shipping.ship_status', array('new', 'booked', 'pending pickup', 'cancelled'));
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function referList($user_id = false, $start_date = false, $end_date = false) {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $start_date = date('Y-m-d', $start_date) . ' 00:00:00';
        $end_date = date('Y-m-d', $end_date) . ' 23:59:59';

        $this->db->where('created >= ', $start_date);
        $this->db->where('created <= ', $end_date);

        $this->db->select('*');
        $this->db->order_by('created', 'desc');
        $this->db->where('referral_id', $user_id);
        $q = $this->db->get('users');
        return $q->result();
    }

}
