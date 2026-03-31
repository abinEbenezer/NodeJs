<?php

class Shipping_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'order_shipping';
        $this->slave = $this->load->database('slave', TRUE);
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function getByOrderID($order_id = false)
    {

        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $this->db->order_by('id', "desc");
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getUserList($account_manager_id = false, $filter = array())
    {
        $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name,users.is_franchise");
        $this->db->join('orders', 'orders.user_id=users.id');

        $this->db->where('parent_id', '0');
        $this->db->where_in('users.verified', ['1', '3']);
        $this->db->order_by("users.fname", "asc");
        if ($account_manager_id)
            $this->db->where('account_manager_id', $account_manager_id);
        $this->db->group_by('orders.user_id');
        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }

        $q = $this->db->get('users');
        return $q->result();
    }

    //--This function fetch details in order page--//
    function getByOrderhistory($order_id = false)
    {
        $this->db->select("order_shipping.awb_number as awb_number,
		order_shipping.id as shipping_id,
		order_shipping.ship_status as ship_status,
		order_shipping.in_transit_sms as sms,
		order_shipping.message as ship_message,
		order_shipping.created as shipping_created,
		courier.name as courier_name,
		courier.code as courier_code,
        order_shipping.order_id as orderid,
        order_shipping.user_id,
        order_shipping.fees_refunded,
        order_shipping.zone,
        users.fname,
        users.lname,
        users.is_franchise,
        users.is_rsc,
        users.login_role,
        users.company_name");
        $this->db->where('order_id', $order_id);
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $this->db->order_by('order_shipping.order_id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getshipmenttracking($ship_id)
    {
        $this->db->select("shipment_tracking.*");
        $this->db->where('shipment_id', $ship_id);
        $q = $this->db->get('shipment_tracking');
        return $q->result();
    }




    function update($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $update['modified'] = time();

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }

    function getByUserID($limit = 50, $offset = 0, $filter = array())
    {

        $this->slave->select("orders.id,orders.user_id,orders.channel_id,orders.order_type,orders.api_order_id,orders.order_id,orders.order_date,orders.order_amount,orders.order_payment_type,orders.customer_name,orders.customer_phone,orders.customer_email,orders.shipping_fname,orders.shipping_lname,orders.shipping_address,orders.shipping_address_2,orders.shipping_phone,orders.shipping_email,orders.shipping_city,orders.shipping_state,orders.shipping_company_name,orders.shipping_country,orders.shipping_zip,orders.package_weight,orders.fulfillment_status,orders.order_tags,orders.order_pickup_location,
        group_concat(order_products.product_name)  as products,group_concat(order_products.product_sku)  as products_sku,count(order_products.product_qty)  as products_qty,
		order_shipping.awb_number as awb_number,
		order_shipping.id as shipping_id,
		order_shipping.ship_status as ship_status,
		order_shipping.message as ship_message,
		order_shipping.created as shipping_created,
		order_shipping.courier_id,
		
		order_shipping.receipt_amount,
		order_shipping.delivered_time,
		order_shipping.charged_weight,
		order_shipping.extra_weight_charges,
		order_shipping.courier_fees,
		order_shipping.cod_fees,
		order_shipping.total_fees,
		order_shipping.fees_refunded,
		order_shipping.rto_extra_weight_charges,
		order_shipping.rto_status,
		order_shipping.rto_charges,
		order_shipping.rto_date,
		order_shipping.rto_awb,
		order_shipping.cod_reverse_amount,
		users.fname as user_fname,
		users.lname as user_lname,
		users.company_name,
		users.id as userid,
        users.is_franchise,
        users.is_rsc,
        users.login_role,
		order_shipping.courier_billed as courier_billed,
		order_shipping.status_updated_at,
		order_shipping.remittance_id,
        order_shipping.calculated_weight,
        courier.name as courier_name,
        (SELECT pod_link FROM shipping_pod where shipping_pod.shipping_id = order_shipping.id limit 1) as pod_link");

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->slave->where_in("order_shipping.id", $filter['shipment_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_shipping.created >=",(int) $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_shipping.created <= ",(int) $filter['end_date']);
        }

        if (!empty($filter['courier_id'])) {
            $this->slave->where('order_shipping.courier_id',(int) $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->slave->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->slave->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->slave->where('order_shipping.rto_status', $filter['rto_status']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->slave->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->slave->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }

        // if (!empty($filter['status']) && $filter['status'] == 'franchise') {
        //     // $this->slave->where('users.is_franchise', 'yes');
        //     $this->slave->where("(orders.business_type = 'b2c' OR orders.business_type = 'b2b' OR orders.business_type IS null )");

        // }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->slave->where('users.login_role', $filter['login_role']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->slave->where('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['stuck'])) {
            $this->slave->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->slave->where('order_shipping.status_updated_at !=', '');
        }
        if (!empty($filter['users'])) {
            if ($filter['users'] == 'rsc') {
                $this->slave->where_in('users.is_rsc', 'yes');
                $this->slave->where('users.is_franchise', 'yes');
            } else {
                $this->slave->where_in('users.is_rsc', 'no');
                $this->slave->where('users.is_franchise', $filter['users']);
            }
        }
        elseif (!empty($filter['login_role'])) {
            $this->slave->where('users.login_role', $filter['login_role']);
        }
        else
        {
            $this->slave->where('users.is_franchise', 'yes'); 
        }

        if (!empty($filter['open_shipments'])) {
            $this->slave->where(
                "(
                     (order_shipping.ship_status in ('in transit', 'out for delivery', 'exception'))
                     OR (order_shipping.ship_status = 'rto' and rto_status = 'in transit')
                )"
            );
        }

        if (!empty($filter['weight_uploaded'])) {
            if ($filter['weight_uploaded'] == 'yes')
                $this->slave->where('order_shipping.courier_billed_weight >', '0');
            if ($filter['weight_uploaded'] == 'no')
                $this->slave->where('order_shipping.courier_billed_weight <=', '0');
        }

        if (!empty($filter['courier_billed'])) {
            if ($filter['courier_billed'] == 'yes')
                $this->slave->where('order_shipping.courier_billed >', '0');
            if ($filter['courier_billed'] == 'no')
                $this->slave->where('order_shipping.courier_billed <=', '0');
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->slave->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->slave->limit($limit);
        $this->slave->offset($offset);
        $this->slave->group_by('order_products.order_id, order_shipping.id');
        $this->slave->join('orders', 'orders.id = order_shipping.order_id');
        $this->slave->join('order_products', 'order_products.order_id = orders.id');
        $this->slave->join('courier', 'courier.id = order_shipping.courier_id');
        $this->slave->join('users', 'users.id = orders.user_id');
        //$this->slave->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->slave->order_by('order_shipping.created', 'desc');
        $q = $this->slave->get($this->table);
       // echo $this->slave->last_query();
        return $q->result();
    }

    function ExportShippingChargeID($limit = 50, $offset = 0, $filter = array())
    {

        $this->db->select("orders.*, group_concat(order_products.product_name)  as products,group_concat(order_products.product_sku)  as products_sku,count(order_products.product_qty)  as products_qty,
		order_shipping.awb_number as awb_number,
		order_shipping.id as shipping_id,
		order_shipping.ship_status as ship_status,
		order_shipping.message as ship_message,
		order_shipping.created as shipping_created,
		courier.id as courier_ids,
		courier.name as courier_name,
		courier.code as courier_code,
		order_shipping.receipt_amount as receipt_amount,
		order_shipping.delivered_time as delivered_time,
		order_shipping.charged_weight as charged_weight,
		order_shipping.extra_weight_charges as extra_weight_charges,
		order_shipping.courier_fees as courier_fees,
		order_shipping.cod_fees as cod_fees,
		order_shipping.total_fees as total_fees,
		order_shipping.fees_refunded as fees_refunded,
		order_shipping.rto_extra_weight_charges as rto_extra_weight_charges,
		order_shipping.rto_status as rto_status,
		order_shipping.rto_charges as rto_charges,
		order_shipping.rto_date as rto_date,
		order_shipping.rto_awb as rto_awb,
		order_shipping.cod_reverse_amount as cod_reverse_amount,
		users.fname as user_fname,
		users.lname as user_lname,
		users.company_name,
		users.id as userid,
		order_shipping.courier_billed as courier_billed,
		order_shipping.status_updated_at as status_updated_at,
		order_shipping.remittance_id as remittance_id,
        order_shipping.calculated_weight,
        shipping_pod.pod_link");

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->db->where_in("order_shipping.id", $filter['shipment_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >=",(int) $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= ",(int)$filter['end_date']);
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id',(int) $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->db->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->db->where('order_shipping.rto_status', $filter['rto_status']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('users.account_manager_id', $filter['account_manager_id']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
            $this->db->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->db->where('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['open_shipments'])) {
            $this->db->where(
                "(
                     (order_shipping.ship_status in ('in transit', 'out for delivery', 'exception'))
                     OR (order_shipping.ship_status = 'rto' and rto_status = 'in transit')
                )"
            );
        }

        if (!empty($filter['weight_uploaded'])) {
            if ($filter['weight_uploaded'] == 'yes')
                $this->db->where('order_shipping.courier_billed_weight >', '0');
            if ($filter['weight_uploaded'] == 'no')
                $this->db->where('order_shipping.courier_billed_weight <=', '0');
        }

        if (!empty($filter['courier_billed'])) {
            if ($filter['courier_billed'] == 'yes')
                $this->db->where('order_shipping.courier_billed >', '0');
            if ($filter['courier_billed'] == 'no')
                $this->db->where('order_shipping.courier_billed <=', '0');
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->group_by('order_products.order_id, order_shipping.id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('users', 'users.id = orders.user_id');
        $this->db->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->get($this->table);

        return $query =   $this->db->get_compiled_select();
    }
    function exportShipments($limit = 50, $offset = 0, $filter = array())
    {

        $this->slave->select("
        orders.*,
        group_concat(order_products.product_name)  as products,
        group_concat(order_products.product_sku)  as products_sku,
        count(order_products.product_qty)  as products_qty,
        order_shipping.awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status,
        order_shipping.message as ship_message,
        order_shipping.created as shipping_created,
        courier.id as courier_ids,
        courier.name as courier_name,
        courier.code as courier_code,
        order_shipping.receipt_amount,
        order_shipping.delivered_time,
        order_shipping.charged_weight,
        order_shipping.extra_weight_charges,
        order_shipping.courier_fees,
        order_shipping.cod_fees as cod_fees,
        order_shipping.total_fees,
        order_shipping.fees_refunded,
        order_shipping.rto_extra_weight_charges,
        order_shipping.rto_status,
        order_shipping.rto_charges,
        order_shipping.rto_date,
        order_shipping.cod_reverse_amount,
        order_shipping.charged_weight,
        order_shipping.calculated_weight,
        order_shipping.courier_billed_weight,
        order_shipping.courier_actual_weight as courier_dead_weight,
        order_shipping.weight_upload_date,
        order_shipping.weight_applied_date,
        order_shipping.weight_dispute_raised,
        order_shipping.weight_credit_applied,
        order_shipping.pending_weight_charges,
        order_shipping.lost_cn_issued,
        order_shipping.damaged_cn_issued,
        order_shipping.pending_pickup_date,
        order_shipping.edd,
        order_shipping.pdd,
        users.fname as user_fname,
        users.lname as user_lname,
        users.company_name,
        users.id as userid,
        order_shipping.courier_billed as courier_billed,
        order_shipping.status_updated_at as status_updated_at,
        order_shipping.remittance_id as remittance_id,
        order_shipping.remittance_id as remittance_id,
        order_shipping.receipt_id as receipt_id,
        order_shipping.receipt_amount as receipt_amount,
        order_shipping.zone as zone,
        warehouse.name as whname,
        warehouse.phone as whphone,
        warehouse.address_1,
        warehouse.address_2,
        warehouse.city as whcity,warehouse.state as whstate,
        warehouse.zip as whzip,
        shipment_tracking.pickup_time as pickup_date,
        order_shipping.zone as zone,
        shipment_tracking.expected_delivery_date as edd,
        shipment_tracking.reached_at_destination_hub as reached_at_destination_date,
        shipment_tracking.last_ndr_reason,
        shipment_tracking.total_ofd_attempts,
        shipment_tracking.ofd_attempt_1_date as first_delivery_attempt_date,
        shipment_tracking.last_attempt_date,
        shipment_tracking.rto_mark_date as rto_initiated_date,
        shipment_tracking.rto_delivered_date as rto_delivered_date,
        (SELECT pod_link FROM shipping_pod where shipping_pod.shipping_id = order_shipping.id limit 1) as pod_link
        ");

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->slave->where_in("order_shipping.id", $filter['shipment_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_shipping.created >=",(int) $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_shipping.created <=",(int) $filter['end_date']);
        }

        if (!empty($filter['courier_id'])) {
            $this->slave->where('order_shipping.courier_id',(int) $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->slave->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->slave->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->slave->where('order_shipping.rto_status', $filter['rto_status']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->slave->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->slave->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['stuck'])) {
            $this->slave->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->slave->where('order_shipping.status_updated_at !=', '');
        }

        // if (!empty($filter['status']) && $filter['status'] == 'franchise') {
        //     $this->slave->where('users.is_franchise', 'yes');
        //     $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }

        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->slave->where('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['open_shipments'])) {
            $this->slave->where(
                "(
                     (order_shipping.ship_status in ('in transit', 'out for delivery', 'exception'))
                     OR (order_shipping.ship_status = 'rto' and rto_status = 'in transit')
                )"
            );
        }


        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }

        // if (!empty($filter['status']) && $filter['status'] == 'franchise') {
        //     $this->slave->where('users.is_franchise', 'yes');
        //     // $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }


        if (!empty($filter['weight_uploaded'])) {
            if ($filter['weight_uploaded'] == 'yes')
                $this->slave->where('order_shipping.courier_billed_weight >', '0');
            if ($filter['weight_uploaded'] == 'no')
                $this->slave->where('order_shipping.courier_billed_weight <=', '0');
        }

        if (!empty($filter['courier_billed'])) {
            if ($filter['courier_billed'] == 'yes')
                $this->slave->where('order_shipping.courier_billed >', '0');
            if ($filter['courier_billed'] == 'no')
                $this->slave->where('order_shipping.courier_billed <=', '0');
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }
        if (!empty($filter['users'])) {
            if ($filter['users'] == 'rsc') {
                $this->slave->where_in('users.is_rsc', 'yes');
                $this->slave->where('users.is_franchise', 'yes');
            } else {
                $this->slave->where_in('users.is_rsc', 'no');
                $this->slave->where('users.is_franchise', $filter['users']);
            }
        }
        else
        {
            $this->slave->where('users.is_franchise', 'yes'); 
        }

        $this->slave->limit($limit);
        $this->slave->offset($offset);

        $this->slave->group_by('order_products.order_id, order_shipping.id');
        $this->slave->join('orders', 'orders.id = order_shipping.order_id');
        $this->slave->join('warehouse', 'warehouse.id = order_shipping.warehouse_id');
        $this->slave->join('order_products', 'order_products.order_id = orders.id');
        $this->slave->join('courier', 'courier.id = order_shipping.courier_id');

        $this->slave->join('users', 'users.id = orders.user_id');
        $this->slave->join('shipment_tracking', 'order_shipping.id = shipment_tracking.shipment_id', 'LEFT');
        $this->slave->order_by('order_shipping.created', 'desc');
        // $this->slave->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->slave->from($this->table);

        return $query =   $this->slave->get_compiled_select();
    }

    function exportShipmentsfranchies($limit = 50, $offset = 0, $filter = array())
    {

        $this->slave->select("
        orders.*,
        group_concat(order_products.product_name)  as products,
        group_concat(order_products.product_sku)  as products_sku,
        count(order_products.product_qty)  as products_qty,
        count(distinct(order_mps.mps_number)) as mps_number,
        order_shipping.awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status,
        order_shipping.message as ship_message,
        order_shipping.created as shipping_created,
        courier.id as courier_ids,franchise_courier.api_field_3 as api_field_3,
        courier.name as courier_name,
        courier.code as courier_code,
        order_shipping.receipt_amount as receipt_amount,
        order_shipping.delivered_time,
        order_shipping.charged_weight,
        order_shipping.extra_weight_charges,
        order_shipping.courier_fees,
        order_shipping.cod_fees,
        order_shipping.total_fees,
        order_shipping.fees_refunded,
        order_shipping.rto_extra_weight_charges,
        order_shipping.rto_status,
        order_shipping.rto_charges,
        order_shipping.rto_date,
        order_shipping.cod_reverse_amount,
        order_shipping.calculated_weight,
        order_shipping.courier_billed_weight,
        order_shipping.courier_actual_weight as courier_dead_weight,
        order_shipping.weight_upload_date,
        order_shipping.weight_applied_date,
        order_shipping.weight_dispute_raised,
        order_shipping.weight_credit_applied,
        order_shipping.pending_weight_charges,
        order_shipping.lost_cn_issued,
        order_shipping.damaged_cn_issued,
        order_shipping.pending_pickup_date,
        order_shipping.cargo_charges,
        order_shipping.edd,
        order_shipping.pdd,
        order_shipping.pickup_time,
        users.fname as user_fname,
        users.lname as user_lname,
        users.company_name,
        users.id as userid,
        users.franchise_pricing_plan as franchise_pricing_plan,
        users.cargo_pricing_plan as cargo_pricing_plan,
        users.b2ch_pricing_plan as b2ch_pricing_plan,
        order_shipping.courier_billed as courier_billed,
        order_shipping.status_updated_at as status_updated_at,
        order_shipping.remittance_id as remittance_id,
        order_shipping.remittance_id as remittance_id,
        order_shipping.receipt_id as receipt_id,
        order_shipping.receipt_amount as receipt_amount,
        order_shipping.zone as zone,
        warehouse.name as whname,
        warehouse.phone as whphone,
        warehouse.address_1,
        warehouse.address_2,
        warehouse.city as whcity,warehouse.state as whstate,
        warehouse.zip as whzip,
        order_shipping.zone as zone,
        shipment_tracking.expected_delivery_date as edd,
        shipment_tracking.reached_at_destination_hub as reached_at_destination_date,
        shipment_tracking.last_ndr_reason,
        shipment_tracking.total_ofd_attempts,
        shipment_tracking.ofd_attempt_1_date as first_delivery_attempt_date,
        shipment_tracking.last_attempt_date,
        shipment_tracking.rto_mark_date as rto_initiated_date,
        shipment_tracking.rto_delivered_date as rto_delivered_date,
        shipment_tracking.pickup_time as pickup_date,
        shipment_tracking.delivered_time as delivered_date,
        shipping_pod.pod_link,
        courier.courier_type,
        ndr.total_attempts,
        pincodes_zone_matrix.billingzone
        ");

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->slave->where_in("order_shipping.id", $filter['shipment_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_shipping.created >=",(int) $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_shipping.created <=",(int)$filter['end_date']);
        }

        if (!empty($filter['courier_id'])) {
            $this->slave->where('order_shipping.courier_id',(int) $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->slave->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->slave->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->slave->where('order_shipping.rto_status', $filter['rto_status']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->slave->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->slave->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['stuck'])) {
            $this->slave->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->slave->where('order_shipping.status_updated_at !=', '');
        }

        // if (!empty($filter['status']) && $filter['status'] == 'franchise') {
        //     $this->slave->where('users.is_franchise', 'yes');
        //     $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");

        // }

        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['login_role'])) {
            $this->slave->where('users.login_role', $filter['login_role']);
        }
       

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->slave->where('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['open_shipments'])) {
            $this->slave->where(
                "(
                     (order_shipping.ship_status in ('in transit', 'out for delivery', 'exception'))
                     OR (order_shipping.ship_status = 'rto' and rto_status = 'in transit')
                )"
            );
        }


        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }

        // if (!empty($filter['status']) && $filter['status'] == 'franchise') {
        //     $this->slave->where('users.is_franchise', 'yes');
        //     $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }
        // if (!empty($filter['is_rsc'])) {
        //     $this->slave->where('users.is_rsc', $filter['is_rsc']);
        // }

        if (!empty($filter['weight_uploaded'])) {
            if ($filter['weight_uploaded'] == 'yes')
                $this->slave->where('order_shipping.courier_billed_weight >', '0');
            if ($filter['weight_uploaded'] == 'no')
                $this->slave->where('order_shipping.courier_billed_weight <=', '0');
        }

        if (!empty($filter['courier_billed'])) {
            if ($filter['courier_billed'] == 'yes')
                $this->slave->where('order_shipping.courier_billed >', '0');
            if ($filter['courier_billed'] == 'no')
                $this->slave->where('order_shipping.courier_billed <=', '0');
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->slave->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->slave->limit($limit);
        $this->slave->offset($offset);

        $this->slave->group_by('order_products.order_id, order_shipping.id');
        $this->slave->join('orders', 'orders.id = order_shipping.order_id');
        $this->slave->join('order_mps', 'order_mps.shipment_id = order_shipping.id', 'LEFT');
        $this->slave->join('warehouse', 'warehouse.id = order_shipping.warehouse_id');
        $this->slave->join('order_products', 'order_products.order_id = orders.id');
        $this->slave->join('courier', 'courier.id = order_shipping.courier_id');
        $this->slave->join('franchise_courier', 'franchise_courier.courier_id = order_shipping.courier_id', 'LEFT');
        $this->slave->join('users', 'users.id = orders.user_id');
        $this->slave->join('shipment_tracking', 'order_shipping.id = shipment_tracking.shipment_id', 'LEFT');
        $this->slave->join('ndr', 'ndr.shipment_id = order_shipping.id', 'LEFT');
        $this->slave->order_by('order_shipping.created', 'desc');
        $this->slave->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->slave->join('pincodes_zone_matrix', 'pincodes_zone_matrix.pincode = orders.shipping_zip', 'LEFT');
        
        $this->slave->from($this->table);
        // $this->slave->get();
        // echo $this->slave->last_query();
        // die();
        return $query =   $this->slave->get_compiled_select();
    }

    function countByUserID($filter = array())
    {


        $this->slave->select('count(DISTINCT order_shipping.id) as total');

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->slave->where_in("order_shipping.id",(int) $filter['shipment_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_shipping.created >=",(int)$filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_shipping.created <=",(int)$filter['end_date']);
        }

        if (!empty($filter['courier_id'])) {
            $this->slave->where('order_shipping.courier_id',(int) $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->slave->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->slave->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->slave->where('order_shipping.rto_status', $filter['rto_status']);
        }
        if (!empty($filter['ship_status_in'])) {
            $this->slave->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->slave->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->slave->where('users.login_role', $filter['login_role']);
        }
        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->slave->where('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['stuck'])) {
            $this->slave->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->slave->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['open_shipments'])) {
            $this->slave->where(
                "(
                     (order_shipping.ship_status in ('in transit', 'out for delivery', 'exception'))
                     OR (order_shipping.ship_status = 'rto' and rto_status = 'in transit')
                )"
            );
        }


        if (!empty($filter['weight_uploaded'])) {
            if ($filter['weight_uploaded'] == 'yes')
                $this->slave->where('order_shipping.courier_billed_weight >', '0');
            if ($filter['weight_uploaded'] == 'no')
                $this->slave->where('order_shipping.courier_billed_weight <=', '0');
        }

        if (!empty($filter['courier_billed'])) {
            if ($filter['courier_billed'] == 'yes')
                $this->slave->where('order_shipping.courier_billed >', '0');
            if ($filter['courier_billed'] == 'no')
                $this->slave->where('order_shipping.courier_billed <=', '0');
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['users'])) {
            if ($filter['users'] == 'rsc') {
                $this->slave->where_in('users.is_rsc', 'yes');
                $this->slave->where('users.is_franchise', 'yes');
            } else {
                $this->slave->where_in('users.is_rsc', 'no');
                $this->slave->where('users.is_franchise', $filter['users']);
            }
        }
        else
        {
            $this->slave->where('users.is_franchise', 'yes');
        }

        $this->slave->join('orders', 'orders.id = order_shipping.order_id');
        if (!empty($filter['search_query'])) {
        $this->slave->join('order_products', 'order_products.order_id = orders.id');
        }
        // $this->slave->join('courier', 'courier.id = order_shipping.courier_id');
        $this->slave->join('users', 'users.id = orders.user_id');

        $this->slave->order_by('order_shipping.created', 'desc');
        $q = $this->slave->get($this->table);
        // echo $this->slave->last_query();

        return $q->row()->total;
    }

    function countByUserIDStatusGrouped($filter = array())
    {
        $this->db->select("order_shipping.ship_status, count(DISTINCT order_shipping.id) as total_count");

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->db->where_in("order_shipping.id",(int) $filter['shipment_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >=",(int)$filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <=",(int) $filter['end_date']);
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id',(int) $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('orders.user_id', $filter['seller_id']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }
        // if (!empty($filter['status']) && $filter['status'] == 'franchise') {
        //     $this->db->where('users.is_franchise', 'yes');
        //     $this->db->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }
        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->db->where('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['open_shipments'])) {
            $this->db->where(
                "(
                     (order_shipping.ship_status in ('in transit', 'out for delivery', 'exception'))
                     OR (order_shipping.ship_status = 'rto' and rto_status = 'in transit')
                )"
            );
        }



        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }


        if (!empty($filter['weight_uploaded'])) {
            if ($filter['weight_uploaded'] == 'yes')
                $this->db->where('order_shipping.courier_billed_weight >', '0');
            if ($filter['weight_uploaded'] == 'no')
                $this->db->where('order_shipping.courier_billed_weight <=', '0');
        }

        if (!empty($filter['courier_billed'])) {
            if ($filter['courier_billed'] == 'yes')
                $this->db->where('order_shipping.courier_billed >', '0');
            if ($filter['courier_billed'] == 'no')
                $this->db->where('order_shipping.courier_billed <=', '0');
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('users.account_manager_id', $filter['account_manager_id']);
        }

        $this->db->group_by('order_shipping.ship_status');

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        if (!empty($filter['search_query'])) 
        {
            $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        }
            // $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->join('users', 'users.id = order_shipping.user_id');

        $q = $this->db->get($this->table);
        // echo $this->db->last_query();die;
        return $q->result();
    }

    function getByAWB($awb = false)
    {
        if (!$awb)
            return false;

        $this->db->where('awb_number', $awb);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByIDBulk($ids = false)
    {
        if (!$ids)
            return false;

        $this->db->where_in('id', $ids);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function checkReceiptsBulk($awbs = array(), $courier_id = false)
    {
        if (empty($courier_id))
            return false;

        $this->db->where_in('awb_number', $awbs);
        $this->db->where_in('courier_id', $courier_id);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function updateReceiptBYAwb($data = false)
    {
        if (!$data)
            return false;

        $this->db->update_batch($this->table, $data, 'id');

        return true;
    }

    function updateBilledAmountbyAWB($data = false)
    {
        if (!$data)
            return false;

        $this->db->where('courier_billed', '0');
        $this->db->update_batch($this->table, $data, 'awb_number');

        return true;
    }

    function getByReceiptID($id = false)
    {
        if (!$id)
            return false;

        $this->db->select('users.id as user_id, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company, order_shipping.*');

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');

        $this->db->where('receipt_id', $id);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function sellerRecordsbyreceiptID($id = false)
    {
        if (!$id)
            return false;

        $this->db->select('users.fname as user_fname, users.lname as user_lname, users.company_name as user_company, sum(receipt_amount) as receipt_amount');
        $this->db->where('receipt_id', $id);
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');

        $this->db->group_by('users.id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function sellerDues()
    {

        $this->db->select("users.id as user_id, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company,
        SUM(
            CASE WHEN(
                order_shipping.collectable_amount > '0'
            ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END
            ) AS user_total, sum(case when  remittance_id !='0' then order_total_amount.order_total_amount else 0 end) as early_paid");

        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->where("order_shipping.receipt_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');

        $this->db->group_by('users.id');

        $this->db->order_by('user_total', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function courierDues()
    {

        $this->db->select("courier.id as courier_id, courier.name as courier_name,
        SUM(
            CASE WHEN(
                order_shipping.collectable_amount > '0'
            ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END
            ) AS due_total");

        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->where("order_shipping.receipt_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');

        $this->db->group_by('order_shipping.courier_id');

        $this->db->order_by('due_total', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function sellerPendingTotals($filter = array())
    {
        $this->db->select('users.id as user_id,users.is_franchise,users.is_rsc,users.fname as user_fname, users.lname as user_lname, users.company_name as user_company, users.wallet_balance as wallet_balance, users.remittance_cycle as remittance_cycle, users.remittance_on_hold_amount,users.remittance_transfer,users.cod_hybrid_status,company_details.cmp_accntholder,company_details.cmp_bankname,company_details.cmp_bankbranch,company_details.cmp_accifsc,company_details.cmp_chequeimg,company_details.companytype,company_details.cmp_accno,company_details.cmp_acctype,company_details.cmp_bank_city,company_details.cmp_bank_state,company_details.cmp_bank_add,'
        . "sum(case when (receipt_amount > 0 and receipt_id != '0' and remittance_id = '0' and  order_shipping.collectable_amount > '0' ) then order_shipping.collectable_amount
        when (receipt_amount > 0 and receipt_id != '0' and remittance_id = '0' ) then order_shipping.order_total_amount
        else 0 end) as receipt_uploaded,"
        . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.receipt_id = '0' and order_shipping.order_payment_type = 'COD' and  order_shipping.collectable_amount > '0' ) then order_shipping.collectable_amount 
        when (order_shipping.ship_status = 'delivered' and order_shipping.receipt_id = '0' and order_shipping.order_payment_type = 'COD'  ) then order_shipping.order_total_amount             
        else 0 end) as seller_expected,"
        . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.receipt_id = '0' and order_shipping.order_payment_type = 'COD' and order_shipping.remittance_id !='0' and  order_shipping.collectable_amount > '0' ) then order_shipping.collectable_amount
        when (order_shipping.ship_status = 'delivered' and order_shipping.receipt_id = '0' and order_shipping.order_payment_type = 'COD' and order_shipping.remittance_id !='0'  ) then order_shipping.order_total_amount 
        else 0 end) as early_paid,"
        . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.remittance_id = '0' and order_shipping.order_payment_type = 'COD' and  order_shipping.collectable_amount > '0' and order_shipping.delivered_time <= UNIX_TIMESTAMP() - 24*60*60*(users.remittance_cycle)  ) then order_shipping.collectable_amount
        when (order_shipping.ship_status = 'delivered' and order_shipping.remittance_id = '0' and order_shipping.order_payment_type = 'COD' and order_shipping.delivered_time <= UNIX_TIMESTAMP() - 24*60*60*(users.remittance_cycle)  ) then order_shipping.order_total_amount 
        else 0 end) as remittance_cycle_total,"
        . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.remittance_id = '0' and order_shipping.order_payment_type = 'COD' and  order_shipping.collectable_amount > '0' ) then order_shipping.collectable_amount 
        when (order_shipping.ship_status = 'delivered' and order_shipping.remittance_id = '0' and order_shipping.order_payment_type = 'COD' ) then order_shipping.order_total_amount 
        else 0 end) as total_cod_due");
        
        if (!empty($filter['seller_id']))
        {
            $this->db->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['is_block']))
        {
            if($filter['is_block'] == '1')
            {
                $this->db->where('users.block_status', '1');
            }
            if($filter['is_block'] == '2')
            {
                $this->db->where('users.block_status', '0'); 
            }
        }
        
        if (!empty($filter['is_franchise']))
        {
            if($filter['is_franchise'] != '' && $filter['is_franchise'] == 'yes')
            {
                $this->db->where('users.is_franchise', $filter['is_franchise']); 
                $this->db->where('users.is_rsc', 'no'); 
            }
            if($filter['is_franchise'] != '' && $filter['is_franchise'] == 'rsc')
            {
                $this->db->where('users.is_franchise', 'yes'); 
                $this->db->where('users.is_rsc', 'yes'); 
            }
        }
        else
        {
            $this->db->where('users.is_franchise', 'yes');   
        }
        $this->db->where('users.freeze_remittance', '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        $this->db->where('order_shipping.remittance_id', '0');
        $this->db->where('users.is_franchise', 'yes');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        //$this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'LEFT');
        $this->db->group_by('users.id');
        $this->db->having('receipt_uploaded >', '0');
        $this->db->or_having('seller_expected >', '0');
        $this->db->or_having('early_paid >', '0');
        $this->db->or_having('remittance_cycle_total >', '0');
        $this->db->order_by('remittance_cycle_total', 'desc');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function sellerRemittanceAnalysis()
    {

        $this->db->select('users.id as user_id, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company, users.wallet_balance as wallet_balance, '
            . "sum(case when (order_shipping.ship_status = 'delivered') then orders.order_amount else 0 end) as total_delivered_value,"
            . "sum(case when (order_shipping.ship_status = 'delivered' and orders.order_payment_type = 'COD') then orders.order_amount else 0 end) as cod_delivered_value,"
            . "sum(case when ( order_shipping.remittance_id != '0') then orders.order_amount else 0 end) as remitted_amount,"
            . "sum(case when ( order_shipping.fees_refunded = '0') then (order_shipping.total_fees + order_shipping.extra_weight_charges + order_shipping.rto_charges - order_shipping.cod_reverse_amount + order_shipping.rto_extra_weight_charges) else 0 end) as total_freight,"
            . "sum(case when (order_shipping.ship_status = 'in transit' or order_shipping.ship_status = 'out for delivery' or order_shipping.ship_status = 'exception' ) then 1 else 0 end) as in_transit_shipments,"
            . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.remittance_id = '0' and orders.order_payment_type = 'COD' and order_shipping.delivered_time <= " . (strtotime('- 7 days midnight') - 1) . "  ) then orders.order_amount else 0 end) as projected_remittance,"
            . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.receipt_id = '0' and orders.order_payment_type = 'COD'  ) then orders.order_amount else 0 end) as seller_expected,"
            . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.receipt_id = '0' and orders.order_payment_type = 'COD' and order_shipping.remittance_id !='0'  ) then orders.order_amount else 0 end) as early_paid,");



        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');


        $this->db->group_by('users.id');

        $this->db->order_by('total_delivered_value', 'desc');
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function payableAmountOfUser($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("sum(order_amount) as order_amount");

        $this->db->where('orders.user_id', $user_id);
        $this->db->where("remittance_id", '0');
        $this->db->where('receipt_id >', '0');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function rechargeableShipmentsOfUser($user_id = false)
    {
        if (!$user_id)
            return false;

        //$this->db->select("order_shipping.id as id, orders.order_amount as order_amount");
        $this->db->select("order_shipping.id as id, CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS order_amount");

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where("remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        $this->db->where("order_shipping.ship_status", 'delivered');
        $this->db->where('order_shipping.delivered_time <= UNIX_TIMESTAMP() - 24*60*60*(users.remittance_cycle)'); 
       // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');  

        $q = $this->db->get($this->table);
        
        return $q->result();
    }

    function payableShipmentsOfUser($user_id = false, $shipment_ids = array())
    {

        if (empty($user_id) && empty($shipment_ids))
            return false;

        // $this->db->select("order_shipping.*, courier.name as courier_name, orders.order_amount as order_amount, orders.user_id as user_id");
         $this->db->select("order_shipping.*, courier.name as courier_name, order_shipping.user_id as user_id,CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS order_amount");

        if ($user_id)
            $this->db->where('order_shipping.user_id', $user_id);

        if (!empty($shipment_ids))
            $this->db->where_in('order_shipping.id', $shipment_ids);

        $this->db->where("order_shipping.remittance_id", '0');
        $this->db->where('order_shipping.receipt_id !=', '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        // $this->db->join('orders', 'orders.id = order_shipping.order_id');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->order_by('order_shipping.created', 'asc');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function expectedShipmentsOfUser($user_id = false, $shipment_ids = array())
    {

        if (empty($user_id) && empty($shipment_ids))
            return false;

        $this->db->select("order_shipping.*, courier.name as courier_name,order_shipping.order_total_amount as order_total,
        CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS order_amount");

        if ($user_id)
            $this->db->where('order_shipping.user_id', $user_id);

        if (!empty($shipment_ids))
            $this->db->where_in('order_shipping.id', $shipment_ids);

        $this->db->where("order_shipping.ship_status", 'delivered');
        $this->db->where("remittance_id", '0');
        $this->db->where('receipt_id', '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        //$this->db->join('orders', 'orders.id = order_shipping.order_id');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->order_by('order_shipping.delivered_time', 'asc');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function remittanceCycleAWbs($user_id = false, $shipment_ids = array())
    {

        if (empty($user_id) && empty($shipment_ids))
            return false;

       // $this->db->select("order_shipping.*, courier.name as courier_name, orders.order_amount as order_amount, orders.user_id as user_id");

       $this->db->select("order_shipping.*, courier.name as courier_name, order_shipping.user_id as user_id, order_shipping.order_total_amount as order_total,
       CASE WHEN(
        order_shipping.collectable_amount > '0'
            ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
        END  AS order_amount");
      

        if ($user_id)
            $this->db->where('order_shipping.user_id', $user_id);

        if (!empty($shipment_ids))
            $this->db->where_in('order_shipping.id', $shipment_ids);

        $this->db->where("order_shipping.ship_status", 'delivered');
        $this->db->where("remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        $this->db->where('order_shipping.delivered_time <= UNIX_TIMESTAMP() - 24*60*60*(users.remittance_cycle)');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('users', 'users.id = order_shipping.user_id');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->order_by('order_shipping.delivered_time', 'asc');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function remittanceShipmentList($shipment_ids = array())
    {

        if (empty($shipment_ids))
            return false;

        //$this->db->select("order_shipping.*, courier.name as courier_name, //orders.order_amount as order_amount, orders.user_id as user_id");
        $this->db->select("order_shipping.*, courier.name as courier_name, order_shipping.user_id as user_id,
        CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS order_amount");



        if (!empty($shipment_ids))
            $this->db->where_in('order_shipping.id', $shipment_ids);

        $this->db->where("order_shipping.ship_status", 'delivered');
        $this->db->where("remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');


        // $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('users', 'users.id = order_shipping.user_id');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->order_by('order_shipping.delivered_time', 'asc');

        $q = $this->db->get($this->table);
        //         print_r($this->db->last_query());    
        // die;
        return $q->result();
    }

    function updateRemittanceID($shipping_ids = array(), $remittance_id = false)
    {
        if (empty($shipping_ids) || !$remittance_id)
            return false;

        $this->db->where_in('id', $shipping_ids);
        $this->db->set('remittance_id', $remittance_id);
        $this->db->update($this->table);
        return true;
    }

    function shipmentDetailsBulkIds($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select("order_shipping.id as shipping_id, "
            . "order_shipping.created as shipping_created, "
            . "order_shipping.order_id as order_id, "
            . "courier.name as courier_name, "
            . "order_shipping.awb_number as awb_number, order_shipping.receipt_amount as receipt_amount, order_shipping.delivered_time as delivered_time, order_shipping.order_total_amount as order_total,
            CASE WHEN(
                order_shipping.collectable_amount > '0'
                    ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
                END  AS order_amount");

        if (!empty($filter['shipment_ids'])) {
            $this->db->where_in('order_shipping.id', $filter['shipment_ids']);
        }


        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->where('order_shipping.ship_status !=', 'cancelled');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->order_by('order_shipping.created', 'desc');


        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getShipmentsforWeightRec($filter = array())
    {

        $this->db->select("orders.*, group_concat(order_products.product_name)  as products, order_shipping.awb_number as awb_number, order_shipping.id as shipping_id, order_shipping.ship_status as ship_status, order_shipping.message as ship_message, order_shipping.created as shipping_created, courier.name as courier_name, courier.code as courier_code,users.fname as user_fname, users.lname as user_lname,users.company_name,users.id as userid, order_shipping.charged_weight as charged_weight, order_shipping.extra_weight_charges as extra_weight_charges, order_shipping.courier_billed as courier_billed");

        if (!empty($filter['shipment_ids'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['shipment_ids']);
        }

        $this->db->group_by('order_products.order_id, order_shipping.id');

        $this->db->join('orders', 'orders.id = order_shipping.order_id');

        $this->db->join('order_products', 'order_products.order_id = orders.id');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->join('users', 'users.id = orders.user_id');

        $this->db->order_by('order_shipping.created', 'desc');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function expectedDues($filter = array())
    {

        if (empty($filter))
            return false;

        $this->db->select("order_shipping.*, courier.name as courier_name, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company, order_shipping.remittance_id as remittance_id, order_shipping.order_total_amount as order_total,
        CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS order_amount");

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('order_shipping.user_id', $filter['seller_id']);
        }

        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->where("order_shipping.receipt_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id');

        $this->db->join('users', 'users.id = order_shipping.user_id');

        $this->db->order_by('order_shipping.created', 'desc');

        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }

    function calculateTotalPayableRemittance($user_id = false)
    {
        // $this->db->select("sum(o.order_amount) as remittance_due"); NY

        $this->db->select("SUM(
                CASE WHEN(
                    o.collectable_amount > '0'
                ) THEN o.collectable_amount ELSE o.order_amount
            END
        ) AS remittance_due");

        $this->db->where('s.user_id', $user_id);

        $this->db->where('s.ship_status', 'delivered');
        $this->db->where('s.remittance_id <=', '0');

        $this->db->where('o.order_payment_type', 'COD');

        $this->db->join('orders as o', 'o.id = s.order_id');

        $q = $this->db->get('order_shipping as s');

        return $q->row()->remittance_due;
    }



    public function getOrderId($ship_id)
    {
        $this->db->select("order_id");
        $this->db->from('order_shipping');
        $this->db->where('order_shipping.id', $ship_id);
        return $this->db->get()->row()->order_id;
    }

    function getByShippingID($shipping_id = false)
    {
        if (!$shipping_id)
            return false;
        $this->db->select("order_shipping.*,orders.order_payment_type as order_payment_type,orders.shipping_zip,users.id as seller_id,users.fname,users.lname,users.company_name,warehouse.zip");
        $this->db->where('order_shipping.awb_number', $shipping_id);
        $this->db->order_by('order_shipping.id', 'desc');
        $this->db->limit(1);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id');
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByShippingIDcodprepaid($shipping_id = false)
    {
        if (!$shipping_id)
            return false;
        $this->db->select("order_shipping.*,orders.order_payment_type as order_payment_type,orders.shipping_zip,users.id as seller_id,users.fname,users.lname,users.company_name,warehouse.zip");
        $this->db->where('order_shipping.awb_number', $shipping_id);
        $this->db->order_by('order_shipping.id', 'desc');
        $this->db->limit(1);
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'left');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id', 'left');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'left');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->row();
    }

    function updateshipment($shipment_id, $shipmentsave = array())
    {
        if (!$shipment_id || !$shipmentsave)
            return false;
        $this->db->where('id', $shipment_id);
        $this->db->set($shipmentsave);
        $this->db->update($this->table);
        return true;
    }

    function getshippingDetailsByLink($ship_id = false)
    {
        if (!$ship_id)
            return false;
        $this->db->select('*');
        $this->db->where('shipping_pod.shipping_id', $ship_id);
        $this->db->where('order_type', 'cargo');
        $q = $this->db->get('shipping_pod');
        return $q->row();
    }

    function get_allOrderPaymentDetails($seller_id = false)
    {
        $this->db->select("order_shipping.*,orders.order_payment_type as order_payment_type");
        $this->db->where('order_shipping.user_id', $seller_id);
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->row();
    }

    function cutchagres($val)
    {
        $this->db->select('
        order_shipping.id as shipment_id,
        order_shipping.awb_number,
        order_shipping.ship_status,
        order_shipping.courier_fees,
        order_shipping.cod_fees,
        order_shipping.total_fees,
        order_shipping.charged_weight,
        order_shipping.extra_weight_charges,
        order_shipping.rto_charges,
        order_shipping.zone,
        order_shipping.courier_id,
        order_shipping.warehouse_id,
        order_shipping.base_freight,
        order_shipping.base_add_weight_freight,
        order_shipping.base_rto_freight,
        order_shipping.courier_billed_weight,
        order_shipping.courier_actual_weight,
        order_shipping.courier_volumetric_weight,
        order_shipping.calculated_weight,
        order_shipping.updated_charges,
        order_shipping.courier_mode,
        order_shipping.order_id as ord_id,
        orders.id as order_id,
        orders.user_id as seller_id,
        orders.business_type as bt_type,
        orders.order_type as ortp,
        orders.order_amount,
        orders.order_payment_type,
        orders.shipping_zip as destination_pincode,
        orders.package_weight,
        orders.package_length,
        orders.package_height,
        orders.package_breadth,
        orders.no_of_boxes,
        users.pricing_plan,
        users.cargo_pricing_plan,
        users.is_franchise,
        warehouse.zip as pickup_pincode');
        $this->db->where('users.is_franchise =', 'yes');
        $this->db->where_in('order_shipping.id', $val);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id');
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->row();
    }

    public function getshipmentId($ship_id)
    {
        $this->db->select("id");
        $this->db->where('order_shipping.id', $ship_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
    public function getShopifyStatusByDetails($awb_number = false)
    {
        $this->db->select('id, status');
        $this->db->where('awb_number', $awb_number);
        $q = $this->db->get('shopify_update_flags');
        $res=$q->row();
        return $res;
        
    }
   
    public function upsertShopifyDetails($id= false, $save = false)
    {
        if (empty($save))
            return false;
        if($id > 0 ){
        $this->db->where('id', $id);
        $this->db->update('shopify_update_flags',$save);
        }
        else
        {   
            $save['created'] = time();
            $this->db->insert('shopify_update_flags', $save); 
            $id =  $this->db->insert_id(); 

        }
        return $id;
    }
}
