<?php

class Franchies_model extends MY_model {

    public function __construct() {
        parent::__construct();
    }

    function countUsers($start_date = false, $end_date = false) {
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
        $this->db->where('is_franchise ', 'yes');
        $this->db->where('is_rsc ', 'no');

        $q = $this->db->get('users');
        return $q->row()->total;
    }


    function countactiveUsers($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $start_date = date('Y-m-d', $start_date) . ' 00:00:00';
        $end_date = date('Y-m-d', $end_date) . ' 23:59:59';
        $this->db->select('count(*) as total');
        $this->db->where('created >=', $start_date);
        $this->db->where('is_admin', '0');
        $this->db->where('verified', '1');
        $this->db->where('created <=', $end_date);
        $this->db->where('is_franchise ', 'yes');
        $this->db->where('is_rsc ', 'no');
        $q = $this->db->get('users');
        return $q->row()->total;
    }

    function countOrders($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(orders.id) as total');
        $this->db->where('orders.order_date >=', $start_date);
        $this->db->where('orders.order_date <=', $end_date);
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
      
        $q = $this->db->get('orders');
		return $q->row()->total;
    }

    function countShipments($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('count(order_shipping.id) as total');
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
		$this->db->where('order_shipping.ship_status !=', 'new');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->row()->total;
    }

    function countcurrentmonthShipments()
    {
        $start_date = strtotime(date('Y-m-01') . ' 00:00:00');
        $end_date = strtotime(date('Y-m-t') . ' 23:59:59');
        $this->db->select('count(order_shipping.id) as total');
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('ship_status !=', 'cancelled');
        $this->db->where('ship_status !=', 'new');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $q = $this->db->get('order_shipping');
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
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('payments');
        return $q->row()->total;
    }

    function countrevenuePayments($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('sum(amount) as total');
        $this->db->where('revenue_payments.created >=', $start_date);
        $this->db->where('revenue_payments.created <=', $end_date);
        $this->db->where('revenue_payments.paid', '1');
        $this->db->join('users', 'users.id = revenue_payments.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('revenue_payments');
        return $q->row()->total;
    }

    function sellerWiseOrdersCount($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(""
                . "sum(case when (fulfillment_status = 'new') then 1 else 0 end) as new,"
                . "sum(case when (fulfillment_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(1) as total,"
                . "users.id as user_id, users.company_name as company_name,"
        );
        $this->db->where('order_date >=', $start_date);
        $this->db->where('order_date <=', $end_date);
        $this->db->where('orders.fulfillment_status !=', 'cancelled');
        $this->db->where('orders.order_type', 'ecom');
        $this->db->order_by('total', 'desc');
        $this->db->group_by('users.id');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('orders');
        return $q->result();
    }


    function sellerWiseOrdersCountb2b($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(""
                . "sum(case when (fulfillment_status = 'new') then 1 else 0 end) as new,"
                . "sum(case when (fulfillment_status = 'booked') then 1 else 0 end) as booked,"
                . "sum(1) as total,"
                . "users.id as user_id, users.company_name as company_name,"
        );
        $this->db->where('order_date >=', $start_date);
        $this->db->where('order_date <=', $end_date);
        $this->db->where('orders.fulfillment_status !=', 'cancelled');
        $this->db->where('orders.order_type', 'cargo');
        $this->db->order_by('total', 'desc');
        $this->db->group_by('users.id');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('orders');
        return $q->result();
    }

    function sellerWiseShipmentCount($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(""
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
        $this->db->where('order_shipping.ship_status !=', 'new');
        
        $this->db->group_by('users.id');
        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
       
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->where('orders.order_type', 'ecom');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }


    function sellerWiseShipmentCountb2c($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

            $this->db->select("GROUP_CONCAT( distinct(order_shipping.order_id) ,'@#', order_shipping.ship_status ) as total,GROUP_CONCAT( distinct(order_shipping.order_id) ,'@#', order_shipping.ship_status ) as total,, GROUP_CONCAT( distinct(order_shipping.order_id)) as status,users.id as user_id, users.company_name as company_name "
        );
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
         $this->db->group_by('users.id');
        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
       
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
       $this->db->where('orders.order_type', 'ecom');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('order_shipping');
      //  echo $this->db->last_query();
                return $q->result();
    }

    function sellerWiseShipmentCountb2bremotw($start_date = false, $end_date = false) {

        if (!$start_date)
        $start_date = strtotime("yesterday");

    if (!$end_date)
        $end_date = time();
       
    $this->db->select("GROUP_CONCAT( distinct(order_shipping.order_id) ,'@#', order_shipping.ship_status ) as total, GROUP_CONCAT( distinct(order_shipping.order_id)) as status,users.id as user_id, users.company_name as company_name "
    );
    $this->db->where('order_shipping.created >=', $start_date);
    $this->db->where('order_shipping.created <=', $end_date);
    $this->db->where('order_shipping.ship_status !=', 'cancelled');
    $this->db->group_by('users.id');
   
    $this->db->order_by('total', 'desc');
    $this->db->join('order_shipping', ' order_shipping.order_id = orders.id', 'LEFT');
    $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
    $this->db->where('orders.order_type', 'cargo');
    $this->db->where('users.is_franchise ', 'yes');
    $this->db->where('users.is_rsc ', 'no');
    $q = $this->db->get('orders');
   
    return $q->result();


    }


    

    function sellerWiseShipmentCountb2b($start_date = false, $end_date = false) {

        if (!$start_date)
        $start_date = strtotime("yesterday");

    if (!$end_date)
        $end_date = time();
       
    $this->db->select(""
            . "sum(case when (order_shipping.ship_status = 'booked')  then 1 else 0 end) as booked,"
            . "sum(case when (order_shipping.ship_status = 'pending pickup') then 1 else 0 end) as pending_pickup,"
            . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (order_shipping.ship_status = 'exception') then 1 else 0 end) as exception,"
            
            . "sum(1) as total,"
            . "users.id as user_id, users.company_name as company_name "
    );
    $this->db->where('order_shipping.created >=', $start_date);
    $this->db->where('order_shipping.created <=', $end_date);
    $this->db->where('order_shipping.ship_status !=', 'cancelled');
    $this->db->group_by('users.id');
   
 
    $this->db->order_by('total', 'desc');
    $this->db->join('order_shipping', ' order_shipping.order_id = orders.id', 'LEFT');
    $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
    $this->db->where('orders.order_type', 'cargo');
    $q = $this->db->get('orders');
   // echo $this->db->last_query();
    return $q->result();


    }
    function courierWiseStatusDistribution($start_date = false, $end_date = false) {

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select(""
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
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
        $q = $this->db->get('order_shipping');
        return $q->result();
    }


    function export_data_load($start_date = false, $end_date = false) {

       $this->db->select("order_shipping.*,order_shipping.created as shipping_created,orders.package_weight,orders.shipping_zip,
        orders.shipping_city,users.fname,users.lname,users.company_name,
        customer_user.fname as c_fname,customer_user.phone as c_phone,orders.order_type,orders.courier_mode as courire_data,orders.order_payment_type,orders.order_amount,customer_user.pickup_location
        ,(orders.package_length * orders.package_height * orders.package_breadth) as total_quantity, order_shipping.awb_number as awb_ship_patent , order_shipping.parent_awb_number as petse_ship_patent" );

       $this->db->where('order_shipping.created >=', $start_date);
       $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->group_by('order_shipping.awb_number');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->join('customer_user', 'customer_user.parent_id = order_shipping.user_id', 'LEFT');       
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');
     //  $this->db->where('customer_user.pickup_location', 'franchaise');
    
        $q = $this->db->get('order_shipping');
       
        return $q->result();
    }



    function courier_wise_data($start_date = false, $end_date = false) {
        if (!$start_date)
        $start_date = strtotime("yesterday");

    if (!$end_date)
        $end_date = time();
        $this->db->select("order_shipping.*,count(order_shipping.ship_status ) as filip_status,sum(order_shipping.courier_fees) as couriert_fees,sum(order_shipping.total_fees) as total_fesss, sum(order_shipping.updated_charges) as billing_amopunt_fees ,users.id as user_id, users.company_name as company_name");
        $this->db->where('order_shipping.created >=', $start_date);
        $this->db->where('order_shipping.created <=', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->where('order_shipping.ship_status !=', 'new');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->where('users.is_franchise ', 'yes');
        $this->db->where('users.is_rsc ', 'no');    
        $this->db->group_by('users.id');
        $this->db->order_by('filip_status', 'desc');
        $q = $this->db->get('order_shipping');
        return $q->result();
     }

    // cron functionality start here
    //  function getTodyCreateCourierList(){

    //    $query =  $this->db->query("SELECT franchise_courier.courier_id FROM franchise_courier WHERE courier_id NOT IN (SELECT courier_id FROM awb_list GROUP by courier_id ) AND FROM_UNIXTIME(franchise_courier.`created`, '%Y-%m-%d') = CURDATE()");
    //    return $query->result();

    //  }


    function autoCheckUserEnabled($courierIds = array()){
        $this->db->select('c.id, c.name, fc.courier_code');
        $this->db->from('courier as c');
        $this->db->where('c.status', '1');
        $this->db->where('fc.status', '1');
        $this->db->where_in('c.id',$courierIds);
        $this->db->join('franchise_courier as fc', 'c.id = fc.courier_id', 'LEFT');
        $q = $this->db->get();
        return $q->result();
    
    }


   function getFranchiseCourierDetails($id = false, $cids = array()){
        $this->db->where('status', '1');
        $this->db->where_in('courier_id', $cids);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get('franchise_courier');
        return $q->result();
   }

   function getXBKeyByCid($cId =false){
        $this->db->select('id, courier_id, name, api_field_1');
        $this->db->where('courier_id', $cId);
        $q = $this->db->get('franchise_courier');
        return $q->result_array();
   }

   function insertAWBNumberSr($data = array()){
        $this->db->insert_batch('awb_list',$data);
        return true;
   }

   function insertBatchId($data = array())
   {
       $this->db->insert('auto_awb_batchid', $data);
       return true;
   }
   
    
}
