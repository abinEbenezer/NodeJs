<?php

class Analytics_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->is_session_franchise = $this->session->userdata('user_info')->is_franchise ?? 'no';
    }

    function countShipmentsAppliedWeight($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("count(DISTINCT s.id) as total");

        $this->db->where('s.weight_applied_date > ', strtotime("- 6 days midnight"));
        $this->db->where('s.weight_dispute_accepted', '0');
        $this->db->where('s.weight_dispute_raised', '0');

        $this->db->where('s.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('s.child_id', $this->is_child_account);
        }

        $this->db->from(" order_shipping as s");
        $q = $this->db->get();
        return $q->row()->total;
    }

    function userShipmentStats($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(""
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'delivered' and orders.order_payment_type!='reverse') then orders.order_amount else 0 end) as revenue,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(1) as total_shipments,"
            . "sum(case when (orders.order_payment_type = 'COD') then 1 else 0 end) as cod_shipments,"
            . "sum(case when (orders.order_payment_type = 'Prepaid') then 1 else 0 end) as prepaid_shipments,");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id',(int) $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get('order_shipping');
      
         return $q->row();
    }

    function topDestinations($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select("count(DISTINCT order_shipping.id) as total, orders.shipping_city as city");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where('order_shipping.ship_status != ', 'cancelled');

        $this->db->group_by('orders.shipping_city');

        $this->db->order_by('total', 'desc');
        $this->db->limit(15);

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function shipmentStatusDistribution($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(""
            . "sum(case when (order_shipping.ship_status = 'booked') then 1 else 0 end) as booked,"
            . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
            . "sum(case when (order_shipping.ship_status = 'in transit' || order_shipping.ship_status = 'out for delivery' || order_shipping.ship_status = 'exception') then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(1) as total,"
            . "order_shipping.courier_id as courier_id,");



        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }

        $this->db->group_by('order_shipping.courier_id');

        $this->db->order_by('total', 'desc');


        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function productWiseStatusDistribution($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        //select top 10 products by order count

        $this->db->select(""
            . "sum(case when (order_shipping.ship_status = 'booked') then 1 else 0 end) as booked,"
            . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
            . "sum(case when (order_shipping.ship_status = 'in transit' || order_shipping.ship_status = 'out for delivery' || order_shipping.ship_status = 'exception') then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(1) as total,"
            . "order_products.product_name as product_name,"
            . "order_products.product_sku as pro_sku");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where('order_products.product_name !=', '');
        $this->db->group_by('order_products.product_name');
        $this->db->where('order_shipping.ship_status != ', 'cancelled');

        $this->db->limit(10);
        $this->db->order_by('total', 'desc');

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');

        $q = $this->db->get('order_shipping');


        return $q->result();
    }

    function getwarehousebyship($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select('count(*) as total,order_shipping.warehouse_id, warehouse.id,warehouse.name,warehouse.contact_name');
        $this->db->group_by('order_shipping.warehouse_id');
        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id', 'LEFT');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }
    function customerWiseStatus($user_id = false, $start_date = false, $end_date = false)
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
                . "customer_user.fname as cus_name,customer_user.lname as cusl_name,orders.customer_id"
        );
        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->where('order_shipping.ship_status !=', 'new');
        $this->db->where('orders.customer_id !=', '');
        $this->db->order_by('total', 'desc');
        $this->db->join('customer_user', 'customer_user.id = orders.customer_id', 'left');
        $this->db->join('order_shipping', 'order_shipping.order_id = orders.id', 'left');
        $this->db->group_by('orders.customer_id');
        $q = $this->db->get('orders');
        return $q->result();
    }

    function get_everifed($user_id = false)
    {
        $this->db->select("users.e_verified,company_details.is_kyc,company_details.is_bank,company_details.is_company_info,company_details.agreement_status");        
        $this->db->where('users.id', $user_id);
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
        $q = $this->db->get('users');    
        return $q->result(); 

    }
    function topDestinations_statewise($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select("count(DISTINCT order_shipping.id) as total, orders.shipping_state as state");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where('order_shipping.ship_status != ', 'cancelled');

        $this->db->group_by('orders.shipping_state');

        $this->db->order_by('total', 'desc');
        $this->db->limit(15);

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->result();
    }

}
