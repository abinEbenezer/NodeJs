<?php

class Shipping_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'order_shipping';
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
            . "sum(case when (order_shipping.ship_status = 'in transit') then 1 else 0 end) as in_transit,"
            . "sum(1) as total_shipments,");

        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->row();
    }

    function courierWiseStatusDistribution($user_id = false, $start_date = false, $end_date = false)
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

        $this->db->group_by('order_shipping.courier_id');

        $this->db->order_by('total', 'desc');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }
    function getByOrderID($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select("id,order_id,user_id,courier_id,warehouse_id,rto_warehouse_id,awb_number,ship_status, courier_fees,
        cod_fees,total_fees,fees_refunded,shipment_info_1");
        $this->db->where('order_id', $order_id);
        $this->db->where('ship_status !=', 'cancelled');
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {

        if (!$user_id)
            return false;

        $this->db->start_cache();
        
        $this->db->select("orders.id ,orders.user_id,orders.channel_id,orders.order_id as order_number,orders.order_amount,orders.order_payment_type,orders.package_weight,orders.fulfillment_status as order_status, group_concat(order_products.product_name) as products, group_concat(order_products.product_sku)  as products_sku,order_shipping.awb_number as awb_number, order_shipping.id as shipping_id, order_shipping.ship_status as ship_status, order_shipping.message as ship_message, order_shipping.created as shipping_created,order_shipping.receipt_amount as receipt_amount, order_shipping.delivered_time as delivered_time, order_shipping.charged_weight as charged_weight, order_shipping.extra_weight_charges as extra_weight_charges, order_shipping.courier_fees as courier_fees, order_shipping.cod_fees as cod_fees, order_shipping.total_fees as total_fees, order_shipping.fees_refunded as fees_refunded, order_shipping.rto_extra_weight_charges as rto_extra_weight_charges , order_shipping.rto_charges as rto_charges,order_shipping.rto_date as rto_date, order_shipping.cod_reverse_amount as cod_reverse_amount, order_shipping.remittance_id as remittance_id, order_shipping.status_updated_at as status_updated_at, order_shipping.rto_status as rto_status, order_shipping.rto_awb as rto_awb, order_shipping.applied_tags as shipment_applied_tags,orders.shipping_fname,orders.shipping_lname,orders.billing_fname,orders.billing_lname,courier.display_name");

        if (!empty($filter['order_id'])) {
            $this->db->where('orders.order_id', $filter['order_id']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->db->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->db->where('order_shipping.rto_status', $filter['rto_status']);
        }


        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->group_by('order_products.order_id, order_shipping.id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');

        $this->db->stop_cache();

        $count = $this->db->count_all_results($this->table);
        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->limit($limit);
        $this->db->offset($offset);
        $q = $this->db->get($this->table)->result();
        $this->db->flush_cache();
        $return['totalRecords'] = $count;
        $return['data'] = $q;
        return (object) $return;

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function nextRemittance($user_id = false)
    {
        if (!$user_id)
            return false;


        //$this->db->select("sum(orders.order_amount) as total_due");
        $this->db->select("SUM(
            CASE WHEN(
                order_shipping.collectable_amount > '0'
            ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END
            ) AS total_due");

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where("order_shipping.remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');

        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->where('order_shipping.delivered_time <= UNIX_TIMESTAMP() - 24*60*60*(users.remittance_cycle)');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function totalRemittanceDue($user_id = false)
    {
        if (!$user_id)
            return false;


        //$this->db->select("sum(orders.order_amount) as total_due");
        $this->db->select("SUM(
            CASE WHEN(
                order_shipping.collectable_amount > '0'
            ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END
            ) AS total_due");

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where("order_shipping.remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');

        $this->db->where('order_shipping.ship_status', 'delivered');

        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');

        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function getDetailByAwb($awb_number = false, $user_id = false)
    {
        if (empty($awb_number)) {
            return false;
        }
        $this->db->start_cache();

        $this->db->select("orders.*,
        group_concat(order_products.product_name)  as products,
        group_concat(order_products.product_sku)  as products_sku,
        sum(order_products.product_qty)  as products_qty,
        order_shipping.awb_number as awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status as ship_status,
        order_shipping.message as ship_message,
        order_shipping.created as shipping_created,
        courier.id as courier_ids,
        courier.name as courier_name,
        courier.code as courier_code,
        courier.display_name as display_name,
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
        order_shipping.cod_reverse_amount as cod_reverse_amount,
        order_shipping.charged_weight as charged_weight,
        order_shipping.calculated_weight as calculated_weight,
        order_shipping.courier_billed_weight as courier_billed_weight,
        order_shipping.courier_actual_weight as courier_dead_weight,
        order_shipping.weight_upload_date,
        order_shipping.weight_applied_date,
        order_shipping.weight_dispute_raised,
        order_shipping.weight_credit_applied,
        order_shipping.pending_weight_charges,
        order_shipping.lost_cn_issued,
        order_shipping.damaged_cn_issued,
        order_shipping.pending_pickup_date,
        order_shipping.courier_billed as courier_billed,
        order_shipping.status_updated_at as status_updated_at,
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
        shipment_tracking.pickup_time as pickup_time,
        shipment_tracking.expected_delivery_date as edd,
        shipment_tracking.delivered_time as delivered_time,
        shipment_tracking.reached_at_destination_hub as reached_at_destination_date,
        shipment_tracking.last_ndr_reason,
        shipment_tracking.last_ndr_date,
        shipment_tracking.total_ofd_attempts,
        shipment_tracking.ofd_attempt_1_date as first_delivery_attempt_date,
        shipment_tracking.last_attempt_date,
        shipment_tracking.rto_mark_date as rto_initiated_date,
        shipment_tracking.rto_delivered_date as rto_delivered_date,
        essential_order");

        if($user_id) {
            $this->db->where('order_shipping.user_id', $user_id);
        }

        $this->db->where('order_shipping.awb_number', $awb_number);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id');
        $this->db->join('shipment_tracking', 'order_shipping.id = shipment_tracking.shipment_id', 'LEFT');
        $this->db->stop_cache();

        $q = $this->db->get($this->table)->result();
        $this->db->flush_cache();
        
        $return['data'] = $q;
        return (object) $return;

        $q = $this->db->get($this->table);
        return $q->result();
    }
}
