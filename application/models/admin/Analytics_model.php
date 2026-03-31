<?php

class Analytics_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
    }

    function countUsers($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $start_date = date('Y-m-d', $start_date) . ' 00:00:00';
        $end_date = date('Y-m-d', $end_date) . ' 23:59:59';
        $this->db->select('count(*) as total');
        $this->db->where('created >=', $start_date);
        $this->db->where('parent_id', '0');
        $this->db->where('created <=', $end_date);
        $this->db->where('is_franchise ', 'no');

        $q = $this->db->get('users');
        return $q->row()->total;
    }


    // function countactiveUsers($start_date = false, $end_date = false)
    // {
    //     if (!$start_date)
    //         $start_date = strtotime("yesterday");

    //     if (!$end_date)
    //         $end_date = time();
    //     $start_date = date('Y-m-d', $start_date) . ' 00:00:00';
    //     $end_date = date('Y-m-d', $end_date) . ' 23:59:59';
    //     $this->db->select('count(*) as total');
    //     $this->db->where('created >=', $start_date);
    //     $this->db->where('is_admin', '0');
    //     $this->db->where('verified', '1');
    //     $this->db->where('created <=', $end_date);
    //     $this->db->where('is_franchise ', 'no');
    //     $q = $this->db->get('users');
    //     return $q->row()->total;
    // }

    function countactiveUsersekyc($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $start_date = date('Y-m-d', $start_date) . ' 00:00:00';
        $end_date = date('Y-m-d', $end_date) . ' 23:59:59';
        $this->db->select('count(*) as total');
        $this->db->where('created >=', $start_date);
        $this->db->where('is_admin', '0');
        $this->db->where('verified', '3');
        $this->db->where('e_verified', '1');
        $this->db->where('is_franchise', 'no');
        $this->db->where('created <=', $end_date);
        $q = $this->db->get('users');
        return $q->row()->total;
    }

    function countcurrentmonthShipments()
    {
        $start_date = strtotime(date('Y-m-01') . ' 00:00:00');
        $end_date = strtotime(date('Y-m-t') . ' 23:59:59');
        $this->db->select('count(DISTINCT order_shipping.id) as total');
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('ship_status !=', 'cancelled');
        $this->db->where('ship_status !=', 'new');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->row()->total;
    }

    function countOrders($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('count(DISTINCT orders.id) as total');
        $this->db->where('order_date >=', $start_date);
        $this->db->where('order_date <=', $end_date);
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('orders');
        return $q->row()->total;
    }

    function countShipmentsssdds($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('count(DISTINCT order_shipping.id) as total');
        $this->db->where('created >=', $start_date);
        $this->db->where('created <=', $end_date);
        $this->db->where('ship_status !=', 'cancelled');
        $this->db->where('ship_status !=', 'new');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->row()->total;
    }

    function countShipments($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('count(DISTINCT order_shipping.id) as total');
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
		$this->db->where('order_shipping.ship_status !=', 'new');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->row()->total;
    }
    function countPaymentszxzx($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('sum(amount) as total');
        $this->db->where('created >=', $start_date);
        $this->db->where('created <=', $end_date);
        $this->db->where('paid', '1');
        $this->db->join('users', 'users.id = payments.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('payments');
        return $q->row()->total;
    }


    function countPayments($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('sum(amount) as total');
        $this->db->where('payments.created >=', $start_date);
        $this->db->where('payments.created <=', $end_date);
        $this->db->where('payments.paid', '1');
        $this->db->join('users', 'users.id = payments.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('payments');
        return $q->row()->total;
    }


    function sellerWiseOrdersCount($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(
            ""
                . "sum(case when (fulfillment_status = 'new') then 1 else 0 end) as new,"
                . "sum(case when (fulfillment_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(case when (fulfillment_status = 'fulfilled') then 1 else 0 end) as fulfilled,"
                . "sum(1) as total,"
                . "users.id as user_id, users.company_name as company_name,"
        );
        $this->db->where('order_date >=', $start_date);
        $this->db->where('order_date <=', $end_date);
        $this->db->where('orders.fulfillment_status !=', 'cancelled');
        $this->db->order_by('total', 'desc');
        $this->db->group_by('users.id');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');

        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('orders');
        return $q->result();
    }

    function sellerWiseShipmentCount($start_date = false, $end_date = false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(
            ""
                . "sum(case when (order_shipping.ship_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
                . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
                . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
                . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
                . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
                . "sum(1) as total,"
                . "users.id as user_id, users.company_name as company_name, "
        );
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('users.id');
        $this->db->order_by('total', 'desc');
        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        // $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function courierWiseStatusDistribution($start_date = false, $end_date = false)
    {

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(
            ""
                . "sum(case when (order_shipping.ship_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
                . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
                . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
                . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
                . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
                . "sum(case when (order_shipping.ship_status = 'out for delivery') then 1 else 0 end) as out_for_delivery,"
                . "sum(1) as total,"
                . "order_shipping.courier_id as courier_id,"
                
        );
        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->group_by('order_shipping.courier_id');
        $this->db->order_by('total', 'desc');
        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        // $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function exportByOrder($start_date = false, $end_date = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

            $this->db->select(
                ""
                    . "sum(case when (fulfillment_status = 'new') then 1 else 0 end) as new,"
                    . "sum(case when (fulfillment_status = 'booked') then 1 else 0 end) as booked,"
                    . "sum(case when (fulfillment_status = 'fulfilled') then 1 else 0 end) as fulfilled,"
                    . "sum(1) as total,"
                    . "users.id as user_id, users.company_name as company_name,phone as company_phone"
            );
            $this->db->where('order_date >=', $start_date);
            $this->db->where('order_date <=', $end_date);
            $this->db->where('orders.fulfillment_status !=', 'cancelled');
            $this->db->order_by('total', 'desc');
            $this->db->group_by('users.id');
            $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
    
            $this->db->where('users.is_franchise ', 'no');
            $this->db->limit($limit);
            $this->db->offset($offset);
            $q = $this->db->get('orders');
            return $q->result();
    }

    public function exportByshipment($start_date = false, $end_date = false,$limit = 50, $offset = 0, $filter = array())
    {
        if (!$start_date)
        $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(
            ""
                . "sum(case when (order_shipping.ship_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
                . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
                . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
                . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
                . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
                . "sum(1) as total,"
                . "users.id as user_id, users.company_name as company_name,phone as company_phone"
        );
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('users.id');
        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    public function exportBycourier($start_date = false, $end_date = false,$limit = 50, $offset = 0, $filter = array())
    {

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(
            ""
                . "sum(case when (order_shipping.ship_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
                . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
                . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
                . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
                . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
                . "sum(case when (order_shipping.ship_status = 'out for delivery') then 1 else 0 end) as out_for_delivery,"
                . "sum(1) as total,"
                . "order_shipping.courier_id as courier_id,"
                . "courier.name as courier_name,"
        );
        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->group_by('order_shipping.courier_id');
        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }
}
