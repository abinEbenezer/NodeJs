<?php

class Reports_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
    }

    function daily_order_summary($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select("DATE_FORMAT(FROM_UNIXTIME(order_shipping.created), '%Y-%m-%d') as shipment_date, "
            . "sum(case when (order_shipping.ship_status = 'in transit' || order_shipping.ship_status = 'out for delivery' ) then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
            . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then 1 else 0 end) as total,");

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }
        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }
        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }
        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }

        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('shipment_date');
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('shipment_date', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function seller_report($filter = array())
    {
        $this->db->select("
            u.id as user_id,
            u.company_name,
            u.fname,
            u.lname,u.is_franchise,

            sum(case when (s.created >= " . strtotime('first day of last month midnight') . " AND s.created <= " . strtotime('last month yesterday 23:59:59') . ") then 1 else 0 end) as last_month_till_date,
            sum(case when (s.created >= " . strtotime('yesterday midnight') . " AND s.created <= " . strtotime('Yesterday 23:59:59') . ") then 1 else 0 end) as yesterday_total,
            sum(case when (s.created >= " . strtotime('first day of this month midnight') . " AND s.created <= " . strtotime('Yesterday 23:59:59') . ") then 1 else 0 end) as current_month_till_date,
        ");

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('u.id', $filter['seller_id']);
        }
        if (!empty($filter['is_franchise'])) {
            $this->db->where_in('u.is_franchise', $filter['is_franchise']);
        }
        

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['account_manager_id']);
        }

        $this->db->where('s.created >=', strtotime('first day of last month'));
        $this->db->where('s.ship_status !=', 'cancelled');

        $this->db->order_by('last_month_till_date', 'desc');
        $this->db->group_by('s.user_id');
        $this->db->join('users as u', 'u.id = s.user_id');
        $q = $this->db->get('order_shipping as s');
        return $q->result();
    }

    function count_daily_order_summary($filter = array())
    {
        $this->db->select("DATE_FORMAT(FROM_UNIXTIME(order_shipping.created), '%Y-%m-%d') as shipment_date, "
            . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
            . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then 1 else 0 end) as total,");

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('users.account_manager_id', $filter['account_manager_id']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }
        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }
        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('shipment_date');
        $this->db->order_by('shipment_date', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id');
        $q = $this->db->get('order_shipping');
        return $q->num_rows();
    }

    function productWiseStatusDistribution($start_date = false, $end_date = false, $franchise=false , $cargo_data=false)
    {


        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();


        $this->db->select("users.company_name,users.fname,users.lname,"
            . "sum(case when (order_shipping.ship_status = 'in transit' || order_shipping.ship_status = 'out for delivery' ) then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
            . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then 1 else 0 end) as total,");


        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        if (!empty($franchise) && $franchise == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }
        if (!empty($franchise) && $franchise == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }

        if (!empty($cargo_data) && $cargo_data == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }
        if (!empty($cargo_data) && $cargo_data == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }
        $this->db->where('users.company_name !=', '');
        $this->db->group_by('users.id');
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id');
        $q = $this->db->get('order_shipping');
  
        return $q->result();
    }

    function pincode_wise_summary($filter = array())
    {
        $this->db->select("substr(orders.shipping_zip,1,2) as pincode_first_letter, "
            . "sum(case when (order_shipping.ship_status = 'in transit' || order_shipping.ship_status = 'out for delivery' ) then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
            . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then 1 else 0 end) as total,");

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }


        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }
        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }
        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('pincode_first_letter');
        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }

    function courierWiseStateStatusDistribution($pincodes = array(), $start_date = false, $end_date = false, $franchise=false, $cargo_data=false)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();


        $this->db->select("courier.name as courier_name,"
            . "substr(orders.shipping_zip,1,2) as pincode_first_letter,"
            . "sum(case when (order_shipping.ship_status = 'in transit' || order_shipping.ship_status = 'out for delivery' ) then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
            . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then 1 else 0 end) as total,");


        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        if (!empty($franchise) && $franchise == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }
        if (!empty($franchise) && $franchise == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }

        if (!empty($cargo_data) && $cargo_data == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }
        if (!empty($cargo_data) && $cargo_data == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }

        $like = array();
        foreach ($pincodes as $pin) {
            $like[] = " orders.shipping_zip like '" . $pin . "%' ";
        }

        $like = implode('OR', $like);

        $this->db->where(" ({$like}) ");

        $this->db->where('order_shipping.ship_status != ', 'cancelled');

        $this->db->order_by('total', 'desc');
        $this->db->group_by('courier_name');

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id');
        $q = $this->db->get('order_shipping');

        return $q->result();
    }

    function seller_load_distribution($filter = array())
    {

        $date_format = '%Y-%m-%d';
        if (!empty($filter['comparison'])) {
            switch (strtolower($filter['comparison'])) {
                case 'daily':
                    $date_format = '%Y-%m-%d';
                    break;
                case 'weekly':
                    $date_format = '%v';
                    break;
                case 'monthly':
                    $date_format = '%M';
                    break;
                default:
            }
        }

        $this->db->select(
            "
            u.id as user_id,
            u.company_name,
            u.fname,
            u.lname,
            DATE_FORMAT(FROM_UNIXTIME(s.created), '{$date_format}') as shipment_date,
            sum(1)  as total_shipments,
            sum(case when (o.order_payment_type = 'COD') then 1 else 0 end) as cod_shipments,
            sum(case when (o.order_payment_type = 'Prepaid') then 1 else 0 end) as prepaid_shipments"
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("s.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['manager_id']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['account_manager_id']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('u.is_franchise', 'yes');
        }
        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('u.is_franchise', 'no');
        }
        
        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('o.order_type', 'cargo');
        }
        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('o.order_type', 'ecom');
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('u.id', $filter['seller_id']);
        }

        if (!empty($filter['is_rsc'])) {
            $this->db->where('u.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('u.login_role', $filter['login_role']);
        }
        $this->db->where('s.ship_status != ', 'cancelled');
        $this->db->group_by('s.user_id, shipment_date');
        $this->db->join('orders as o', 'o.id = s.order_id', 'LEFT');
        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');
        $q = $this->db->get('order_shipping as s');
        return $q->result();
    }

    function seller_order_report_weekly($filter = array())
    {
        $this->db->select(
            "
            o.user_id user_id,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(o.order_date), 'SYSTEM', 'Asia/Kolkata'), '%v') as shipment_week_ord,
            count(o.id) as total_order"
        );

        
        // DATE_FORMAT(FROM_UNIXTIME(o.order_date), '%v') as shipment_week_ord,
        $start_date = strtotime(date("Y-m-01") . ' 00:00:00');

        if (!empty($start_date)) {
            $this->db->where("o.order_date >= " . $start_date);
        }
        $end_date = strtotime(date("Y-m-t") . ' 23:59:59');

        if (!empty($end_date)) {
            $this->db->where("o.order_date <= " . $end_date);
        }

        if (!empty($filter['manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('u.id', $filter['sellers_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('u.pricing_plan', $filter['plan']);
        }
        // $this->db->where('u.verified', '1');
        // $this->db->or_where('u.verified', '3');
        // $this->db->or_where('u.is_franchise', 'no');
        $status = array('1', '3');
        $this->db->where_in('u.verified', $status);
        $this->db->where('u.is_franchise', 'no');
        $this->db->where('o.fulfillment_status !=', 'cancelled');
        $this->db->group_by('user_id,shipment_week_ord');
        $this->db->join('users as u', 'o.user_id = u.id', 'LEFT');
        $q = $this->db->get('orders as o');
        // echo $this->db->last_query();
        return $q->result();


    }
    function seller_ship_report_weekly($filter = array())
    {
        $this->db->select(
            "
            s.user_id,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(s.created), 'SYSTEM', 'Asia/Kolkata'), '%v') as shipment_week,
            count(s.id) as booked"
        );
        
        // DATE_FORMAT(FROM_UNIXTIME(s.created), '%v') as shipment_week,
        $start_date = strtotime(date("Y-m-01") . ' 00:00:00');

        if (!empty($start_date)) {
            $this->db->where("s.created >= " . $start_date);
        }
        $end_date = strtotime(date("Y-m-t") . ' 23:59:59');

        if (!empty($end_date)) {
            $this->db->where("s.created <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('us.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('us.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('us.id', $filter['sellers_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('us.pricing_plan', $filter['plan']);
        }
        // $this->db->where('us.verified', '1');
        // $this->db->or_where('us.verified', '3');
        $status = array('1', '3');
        $this->db->where_in('us.verified', $status);
        $this->db->where('us.is_franchise', 'no');
        $this->db->where('s.ship_status!=', 'cancelled');
        $this->db->group_by('s.user_id,shipment_week');
        $this->db->join('users as us', 's.user_id = us.id', 'LEFT');
        $q  = $this->db->get('order_shipping as s');
        // echo $this->db->last_query();die;
        return $q->result();
    }

    function seller_order_report_monthly($filter = array())
    {
        $this->db->select(
            "
            o.user_id user_id,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(o.order_date), 'SYSTEM', 'Asia/Kolkata'), '%M') as shipment_mon_ord,
            count(o.id) as total_order"
        );
        
        $start_date = strtotime(date('Y-m-01', strtotime('-3 MONTH')) . ' 00:00:00');
        $end_date = strtotime(date('Y-m-t', strtotime('-1 MONTH')) . ' 23:59:59');
        if (!empty($start_date)) {

            $this->db->where("o.order_date >= " . $start_date);
        }

        if (!empty($end_date)) {

            $this->db->where("o.order_date <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('u.id', $filter['sellers_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('u.pricing_plan', $filter['plan']);
        }
        // $this->db->where('u.verified', '1');
        // $this->db->or_where('u.verified', '3');
        // $this->db->or_where('u.is_franchise', 'no');
        $status = array('1', '3');
        $this->db->where_in('u.verified', $status);
        $this->db->where('u.is_franchise', 'no');
        $this->db->where('o.fulfillment_status !=', 'cancelled');
        $this->db->group_by('user_id,shipment_mon_ord');
        $this->db->join('users as u', 'o.user_id = u.id', 'LEFT');
        $q = $this->db->get('orders as o');
        // echo $this->db->last_query();die;
        return $q->result();
    }
    function seller_ship_report_monthly($filter = array())
    {
        $this->db->select(
            "
            s.user_id,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(s.created), 'SYSTEM', 'Asia/Kolkata'), '%M') as shipment_mon,
            count(s.id) as booked"
        );
        // DATE_FORMAT(FROM_UNIXTIME(s.created), '%M') as shipment_mon,

        $start_date = strtotime(date('Y-m-01', strtotime('-3 MONTH')) . ' 00:00:00');
        $end_date = strtotime(date('Y-m-t', strtotime('-1 MONTH')) . ' 23:59:59');
        if (!empty($start_date)) {
            $this->db->where("s.created >= " . $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where("s.created <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('us.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('us.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('us.id', $filter['sellers_id']);
        }

        if (!empty($filter['plan'])) {
            $this->db->where('us.pricing_plan', $filter['plan']);
        }
        // $this->db->where('us.verified', '1');
        // $this->db->or_where('us.verified', '3');
        // $this->db->or_where('us.is_franchise', 'no');
        $status = array('1', '3');
        $this->db->where_in('us.verified', $status);
        $this->db->where('us.is_franchise', 'no');
        $this->db->where('s.ship_status !=', 'cancelled');
        $this->db->group_by('s.user_id,shipment_mon');
        $this->db->join('users as us', 's.user_id = us.id', 'LEFT');
        $q = $this->db->get('order_shipping as s');
        // echo $this->db->last_query();die;
        return $q->result();
    }

    function kam_users_data($all_users_id = false, $filter = array())
    {
        $this->db->select(
            "ud.id user_id,
            ud.company_name,
            ud.fname,
            ud.pricing_plan,
            ud.lname,ud.phone,ud.status,CONCAT(am.fname,' ',am.lname ) as am_name,CONCAT(sm.fname,' ',sm.lname ) as sm_name,"
        );

        if (!empty($filter['manager_id'])) {
            $this->db->where('ud.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('ud.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('ud.pricing_plan', $filter['plan']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('ud.id', $filter['sellers_id']);
        }
        
      
        // $this->db->where('ud.verified', '1');
        // $this->db->or_where('ud.verified', '3');
        // $this->db->or_where('ud.is_franchise', 'no');
        $status = array('1', '3');
        $this->db->where_in('ud.verified', $status);
        $this->db->where('ud.is_franchise', 'no');
        $this->db->where('ud.is_admin', '0');
        $this->db->where_in('ud.id in (' . $all_users_id . ')');
        $this->db->join('users as am', 'am.id = ud.account_manager_id', 'INNER');
        $this->db->join('users as sm', 'sm.id = ud.sale_manager_id', 'INNER');
        $q = $this->db->get('users as ud');
        return $q->result();
    }

    function seller_kam_report($filter = array())
    {

        $this->db->select(
            "
            o.user_id user_id_ord,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(o.order_date), 'SYSTEM', 'Asia/Kolkata'), '%v') as shipment_week_ord,
            count(o.id) as total_order"
        );

        // DATE_FORMAT(FROM_UNIXTIME(o.order_date), '%v') as shipment_week_ord,
        $start_date = strtotime(date("Y-m-01") . ' 00:00:00');

        if (!empty($start_date)) {
            $this->db->where("o.order_date >= " . $start_date);
        }
        $end_date = strtotime(date("Y-m-t") . ' 23:59:59');

        if (!empty($end_date)) {
            $this->db->where("o.order_date <= " . $end_date);
        }

        if (!empty($filter['manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('u.id', $filter['sellers_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('u.pricing_plan', $filter['plan']);
        }
        $status = array('1', '3');
        $this->db->where_in('u.verified', $status);
        $this->db->where('u.is_franchise', 'no');
        $this->db->where('o.fulfillment_status !=', 'cancelled');
        $this->db->group_by('user_id_ord,shipment_week_ord');
        $this->db->join('users as u', 'o.user_id = u.id', 'LEFT');
        $this->db->from('orders as o');
        $order_sub_query = $this->db->get_compiled_select();

        $this->db->select(
            "
            s.user_id,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(s.created), 'SYSTEM', 'Asia/Kolkata'), '%v') as shipment_week,
            count(s.id) as booked"
        );

        // DATE_FORMAT(FROM_UNIXTIME(s.created), '%v') as shipment_week,

        if (!empty($start_date)) {
            $this->db->where("s.created >= " . $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where("s.created <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('us.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('us.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('us.id', $filter['sellers_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('us.pricing_plan', $filter['plan']);
        }
        // $this->db->where('us.verified', '1');
        // $this->db->or_where('us.verified', '3');
        // $this->db->or_where('us.is_franchise', 'no');
        $status = array('1', '3');
        $this->db->where_in('us.verified', $status);
        $this->db->where('us.is_franchise', 'no');
        $this->db->where('s.ship_status!=', 'cancelled');
        $this->db->group_by('s.user_id,shipment_week');
        $this->db->join('users as us', 's.user_id = us.id', 'LEFT');

        $this->db->from('order_shipping as s');
        $ship_sub_query = $this->db->get_compiled_select();

        $this->db->select(
            "ud.id user_id,
            ud.company_name,
            ud.fname,
            ud.pricing_plan,
            ud.lname,ud.phone,ud.status,CONCAT(am.fname,' ',am.lname ) as am_name,CONCAT(sm.fname,' ',sm.lname ) as sm_name,GROUP_CONCAT(DISTINCT ship.shipment_week,'-',ship.booked) booked,GROUP_CONCAT(DISTINCT ord.shipment_week_ord,'-',ord.total_order) total_order"
        );

        if (!empty($filter['manager_id'])) {
            $this->db->where('ud.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('ud.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('ud.id', $filter['sellers_id']);
        }
        if (!empty($filter['plan'])) {
            $this->db->where('ud.pricing_plan', $filter['plan']);
        }
        $status = array('1', '3');
        $this->db->where_in('ud.verified', $status);
        $this->db->where('ud.is_franchise', 'no');
        $this->db->where('ud.is_admin', '0');
        $this->db->group_by('ud.id');
        $this->db->join('(' . $order_sub_query . ') as ord', 'ord.user_id_ord=ud.id', 'LEFT');
        $this->db->join('(' . $ship_sub_query . ') as ship', 'ship.user_id=ud.id', 'LEFT');

        $this->db->join('users as am', 'am.id = ud.account_manager_id', 'INNER');
        $this->db->join('users as sm', 'sm.id = ud.sale_manager_id', 'INNER');
        $q = $this->db->get('users as ud');
        return $q->result();
    }

    function seller_kam_report_monthly($filter = array())
    {

        $this->db->select(
            "
            o.user_id user_id_ord,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(o.order_date), 'SYSTEM', 'Asia/Kolkata'), '%M') as shipment_mon_ord,
            count(o.id) as total_order"
        );

        // DATE_FORMAT(FROM_UNIXTIME(o.order_date), '%M') as shipment_mon_ord,

        $start_date = strtotime(date('Y-m-01', strtotime('-3 MONTH')) . ' 00:00:00');
        if (!empty($start_date)) {

            $this->db->where("o.order_date >= " . $start_date);
        }
        $end_date = strtotime(date('Y-m-t', strtotime('-1 MONTH')) . ' 23:59:59');
        if (!empty($end_date)) {

            $this->db->where("o.order_date <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('u.id', $filter['sellers_id']);
        }
        $status = array('1', '3');
        $this->db->where_in('u.verified', $status);
        $this->db->where('u.is_franchise', 'no');
        $this->db->where('o.fulfillment_status !=', 'cancelled');
        $this->db->group_by('user_id_ord,shipment_mon_ord');
        $this->db->join('users as u', 'o.user_id = u.id', 'LEFT');
        $this->db->from('orders as o');
        $order_sub_query = $this->db->get_compiled_select();

        $this->db->select(
            "
            s.user_id,
            DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(s.created), 'SYSTEM', 'Asia/Kolkata'), '%M') as shipment_mon,
            
            count(s.id) as booked"
        );
        // DATE_FORMAT(FROM_UNIXTIME(s.created), '%M') as shipment_mon,
        if (!empty($start_date)) {
            $this->db->where("s.created >= " . $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where("s.created <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('us.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('us.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('us.id', $filter['sellers_id']);
        }
        $status = array('1', '3');
        $this->db->where_in('us.verified', $status);
        $this->db->where('us.is_franchise', 'no');
        $this->db->where('s.ship_status !=', 'cancelled');
        $this->db->group_by('s.user_id,shipment_mon');
        $this->db->join('users as us', 's.user_id = us.id', 'LEFT');

        $this->db->from('order_shipping as s');
        $ship_sub_query = $this->db->get_compiled_select();

        $this->db->select(
            "ud.id user_id,
            GROUP_CONCAT(DISTINCT ship.shipment_mon,'-',ship.booked) booked,GROUP_CONCAT(DISTINCT ord.shipment_mon_ord,'-',ord.total_order) total_order"
        );
        if (!empty($filter['manager_id'])) {
            $this->db->where('ud.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('ud.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('ud.id', $filter['sellers_id']);
        }
        $status = array('1', '3');
        $this->db->where_in('ud.verified', $status);
        $this->db->where('ud.is_franchise', 'no');
        $this->db->where('ud.is_admin', '0');
        $this->db->group_by('ud.id');
        $this->db->join('(' . $order_sub_query . ') as ord', 'ord.user_id_ord=ud.id', 'LEFT');
        $this->db->join('(' . $ship_sub_query . ') as ship', 'ship.user_id=ud.id', 'LEFT');

        $this->db->join('users as am', 'am.id = ud.account_manager_id', 'LEFT');
        $q = $this->db->get('users as ud');

        return $q->result();
    }

    function seller_kam_notes($filter = array())
    {
        $this->db->select(
            "ud.id user_id,GROUP_CONCAT(un.category_issue,'<->',un.remarks,'<->',am.fname,' ',am.lname,'<->',un.created SEPARATOR '|||') notes"
        );
        if (!empty($filter['manager_id'])) {
            $this->db->where('ud.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where_in('ud.id', $filter['sellers_id']);
        }
        $this->db->where('ud.verified', '1');
        $this->db->or_where('ud.verified', '3');
        $this->db->or_where('ud.is_franchise', 'no');
        $this->db->group_by('ud.id');
        $this->db->join('user_notes as un', 'un.user_id=ud.id', 'LEFT');
        $this->db->join('users as am', 'am.id = un.by_user_id', 'LEFT');
        $q = $this->db->get('users as ud');

        return $q->result();
    }

    function getPricing_plans()
    {
        $q = $this->db->get('pricing_plans');
        return $q->result();  
    }

   //Added By Simran Swati for MPS Data
    function mps_data($filter = array())
    {
        $date_format = '%Y-%m-%d';
        $this->db->select(
            "
            s.id as shipment_id,
            o.order_id as order_number,
            DATE_FORMAT(FROM_UNIXTIME(o.order_date), '{$date_format}') as order_date,
            DATE_FORMAT(FROM_UNIXTIME(s.created), '{$date_format}') as shipment_date,
            o.id as order_id,
            u.id  as seller_id,
            concat(u.fname,' ',u.lname) as seller_name,
            u.company_name,
            s.awb_number,
            s.calculated_weight as total_weight,
            om.mps_number,
            om.package_weight as mps_weight,
            om.package_length as mps_length,
            om.package_breadth as mps_breadth,
            om.package_height as mps_height,
            s.ship_status as status
           
            "
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("s.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('u.id', $filter['seller_id']);
        }
        if (!empty($filter['awb_no'])) {
            $this->db->where_in('s.awb_number', $filter['awb_no']);
        }
      
        $this->db->where('u.is_franchise', 'yes');
        $this->db->where('s.ship_status !=', 'cancelled');
        $this->db->where('o.order_type', 'cargo');
        $this->db->group_by('s.user_id, shipment_date');
        $this->db->join('orders as o', 'o.id = s.order_id', 'LEFT');
        $this->db->join('order_mps as om', 'om.order_id = o.id', 'LEFT');
        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');
        $q = $this->db->get('order_shipping as s');
        return $q->result();
    }
     //Added By Simran Swati for export MPS Data
    function export_mps_data($filter = array())
    {
        $date_format = '%Y-%m-%d';
        $this->db->select(
            "
            s.id as shipment_id,
            o.order_id as order_number,
            DATE_FORMAT(FROM_UNIXTIME(o.order_date), '{$date_format}') as order_date,
            DATE_FORMAT(FROM_UNIXTIME(s.created), '{$date_format}') as shipment_date,
            o.id as order_id,
            u.id  as seller_id,
            u.fname,
            u.lname,
            u.company_name,
            s.awb_number,
            s.calculated_weight as total_weight,
            om.mps_number,
            om.package_weight as mps_weight,
            om.package_length as mps_length,
            om.package_breadth as mps_breadth,
            om.package_height as mps_height,
            s.ship_status as status
           
            "
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("s.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("s.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('u.id', $filter['seller_id']);
        }
        if (!empty($filter['awb_no'])) {
            $this->db->where_in('s.awb_number', $filter['awb_no']);
        }
        $this->db->where('u.is_franchise', 'yes');
        
       // $this->db->where('s.ship_status !=', 'cancelled');
        $this->db->where('o.order_type', 'cargo');
       // $this->db->group_by('s.user_id, shipment_date');
        $this->db->join('orders as o', 'o.id = s.order_id', 'LEFT');
        $this->db->join('order_mps as om', 'om.order_id = o.id', 'LEFT');
        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');
        $this->db->from('order_shipping as s');
        return $query =   $this->db->get_compiled_select();
        
    }
}
