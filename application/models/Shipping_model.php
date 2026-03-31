<?php

class Shipping_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'order_shipping';
        $this->table_mps = 'order_mps';
        $this->is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->is_session_franchise = $this->session->userdata('user_info')->is_franchise ?? 'no';
        $this->slave = $this->load->database('slave', TRUE);
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $save['child_id'] = $this->is_child_account;
        }

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function insert_mps($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $save['child_id'] = $this->is_child_account;
        }

        $this->db->insert($this->table_mps, $save);
        return $this->db->insert_id();
    }

    function getFulfillData($limit = false)
    {
        $this->db->select('id');
        $this->db->where_not_in('ship_status', array('cancelled','new'));
        $this->db->where('channel_fulfilled', '0');
        $this->db->order_by('id', 'desc');
        if ($limit)
            $this->db->limit($limit);

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getByOrderID($order_id = false, $order_type = false)
    {

        if (!$order_id)
            return false;

        if ($order_type && in_array($order_type, array('cargo'))) {
            $this->db->select("order_shipping.*, group_concat(order_shipping.awb_number) as awb_number");
        }

        $this->db->where('order_id', $order_id);
        $this->db->where('ship_status !=', 'cancelled');

        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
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

    function getByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    { 
        if (!$user_id)
            return false;

        $this->db->select("orders.*,
        group_concat(order_products.product_name) as products,
        sum(order_products.product_qty) as prod_qty,
        group_concat(order_products.product_sku)  as products_sku,
        order_shipping.awb_number as awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status,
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
        order_shipping.rto_charges,
        order_shipping.rto_date,
        order_shipping.cod_reverse_amount,
        order_shipping.remittance_id,
        order_shipping.status_updated_at,
        order_shipping.rto_status,
        order_shipping.rto_awb,
        order_shipping.applied_tags as shipment_applied_tags,
        order_shipping.updated_charges,
        order_shipping.calculated_weight,
        order_shipping.channel_fulfilled");

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }
        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }
        if (!empty($filter['shipment_ids'])) {
            $this->db->where_in('order_shipping.id', $filter['shipment_ids']);
        }
        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
        }
        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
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
        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }
        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
            $this->db->group_by('order_products.order_id, order_shipping.parent_awb_number');
        } else {
            $this->db->group_by('order_products.order_id, order_shipping.id');
        }
        
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->limit($limit);
        $this->db->offset($offset);
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function countByUserID($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
            $this->db->select('count(DISTINCT order_shipping.awb_number) as total');
        } else {
            $this->db->select('count(DISTINCT order_shipping.id) as total');
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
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
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->db->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->db->where('order_shipping.rto_status', $filter['rto_status']);
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
       // if (!empty($filter['product_name'])) {
            $this->db->join('order_products', 'order_products.order_id = orders.id');
       // }
        $this->db->order_by('order_shipping.created', 'desc');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->row()->total;
    }

    function countByUserIDStatusGrouped($user_id = false, $filter = array())
    {  
        if (!$user_id)
            return false;

        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
            $this->db->select("order_shipping.ship_status, count(DISTINCT order_shipping.awb_number) as total_count");
        } else {
            $this->db->select("order_shipping.ship_status, count(DISTINCT order_shipping.id) as total_count");
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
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
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->group_by('order_shipping.ship_status');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
       // if (!empty($filter['product_name'])) {
            $this->db->join('order_products', 'order_products.order_id = orders.id');
       // }
        $this->db->order_by('order_shipping.created', 'desc');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function exportByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->slave->select("orders.*,
            order_shipping.created as shipping_created,
            order_shipping.id as shipment_id,
            order_shipping.courier_id,
            order_shipping.awb_number,
            order_shipping.rto_awb,
            order_shipping.ship_status,
            order_shipping.status_updated_at,
            order_shipping.delivered_time,
            order_shipping.remittance_id,
            order_shipping.rto_status,
            order_shipping.zone as shipping_zone,
            order_shipping.fulfillment_error,
            order_shipping.edd,
            order_shipping.pdd,
            order_products.product_name,
            order_products.product_qty,
            order_products.product_price,
            order_products.product_sku,
            warehouse.name as warehouse_name,
            warehouse.city as warehouse_city,
            warehouse.state as warehouse_state,
            warehouse.zip as warehouse_pincode,
            remittance.payment_date as remittance_date,
            shipment_tracking.last_ndr_reason,
            shipment_tracking.total_ofd_attempts,
            shipment_tracking.ofd_attempt_1_date as first_delivery_attempt_date,
            shipment_tracking.last_attempt_date,
            shipping_pod.pod_link
        ");

        if (!empty($filter['order_type'])) {
            $this->slave->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['shipment_ids'])) {
            $this->slave->where_in('order_shipping.id', $filter['shipment_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->slave->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->slave->where('order_shipping.courier_id', $filter['courier_id']);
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

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->slave->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->slave->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->slave->where(" ( " . implode(' OR ', $wh) . ")");
        }

        if (!empty($filter['warehouse_id'])) {
            $this->slave->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->slave->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
            $this->slave->group_by('order_products.order_id, order_shipping.parent_awb_number');
        } else {
            $this->slave->group_by('order_products.order_id, order_shipping.id');
        }
        $this->slave->limit($limit);
        $this->slave->offset($offset);

        $this->slave->where('orders.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->slave->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->slave->join('orders', 'orders.id = order_shipping.order_id');
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->slave->join('warehouse', 'warehouse.id = order_shipping.warehouse_id', 'LEFT');
        $this->slave->join('shipment_tracking', 'order_shipping.id = shipment_tracking.shipment_id', 'LEFT');
        $this->slave->join('remittance', 'remittance.id = order_shipping.remittance_id', 'LEFT');
        $this->slave->join('shipping_pod', 'shipping_pod.awb_number = order_shipping.awb_number', 'LEFT');
        $this->slave->order_by('order_shipping.created', 'desc');
        $this->slave->from($this->table);

        return $query =   $this->slave->get_compiled_select();
    }

    function exportShipmentscharges($user_id = false, $limit = 50, $offset = 0, $filter = array())
    { 
        if (!$user_id)
            return false;

        $this->db->select(
        "orders.id,
        orders.order_id,
        orders.order_type,
        orders.channel_id,
        orders.shipping_zip,
        orders.package_weight,
        group_concat(order_products.product_name) as products,
        sum(order_products.product_qty) as prod_qty,
        group_concat(order_products.product_sku)  as products_sku,
        order_shipping.awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status,
        order_shipping.message as ship_message,
        order_shipping.created as shipping_created,
        order_shipping.courier_id,
        courier.name as courier_name,
        courier.code as courier_code,
        order_shipping.receipt_amount,
        order_shipping.delivered_time,
        order_shipping.charged_weight,
        order_shipping.extra_weight_charges,
        order_shipping.courier_fees,
        order_shipping.cod_fees,
        order_shipping.total_fees,
        order_shipping.fees_refunded,
        order_shipping.rto_extra_weight_charges,
        order_shipping.rto_charges,
        order_shipping.rto_date,
        order_shipping.cod_reverse_amount,
        order_shipping.remittance_id,
        order_shipping.status_updated_at,
        order_shipping.rto_status,
        order_shipping.rto_awb,
        order_shipping.applied_tags as shipment_applied_tags,
        order_shipping.parent_awb_number,
        order_shipping.updated_charges,
        order_shipping.calculated_weight");

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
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
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }
        if (!empty($filter['channel_id']))
        {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }
        if (!empty($filter['state_in']))
        {
            $wh = array();
            foreach ($filter['state_in'] as $s_in)
            {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes')
        {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo')))
        {
            $this->db->group_by('order_products.order_id, order_shipping.parent_awb_number');
        }
        else
        {
            $this->db->group_by('order_products.order_id, order_shipping.id');
        }
        $this->db->where('order_shipping.user_id', $user_id);    
        // if(!empty($this->is_session_franchise) && strtolower($this->is_session_franchise) =='yes')
        // {
        //     $this->db->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }
        // $this->db->limit($limit);
        // $this->db->offset($offset);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
        //echo $this->db->last_query();die;
        //$q = $this->db->get($this->table);
        //return $q->result();
    }

    function markPickupRequested($ship_ids = array())
    {
        if (empty($ship_ids))
            return false;

        $this->db->where_in('id', $ship_ids);
        $this->db->where('ship_status', 'booked');
        $this->db->set('ship_status', 'pending pickup');
        $this->db->set('pending_pickup_date', time());
        $this->db->update($this->table);
        return true;
    }

    function getByAWB($awb = false, $user_id = false)
    {
        if (!$awb)
            return false;

        $this->db->where('awb_number', $awb);
        if ($user_id)
            $this->db->where('user_id', $user_id);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByRtoAWB($awb = false, $user_id = false)
    {
        if (!$awb)
            return false;

        $this->db->where('rto_awb', $awb);
        if ($user_id)
            $this->db->where('user_id', $user_id);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByAWBsMultiple($awbs = false)
    {
        if (!$awbs)
            return false;

        $this->db->where_in('awb_number', $awbs);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getByAWBsMultipleWithUserID($user_id = false, $awbs = false)
    {
        if (!$user_id || !$awbs)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where_in('awb_number', $awbs);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getByIDBulk($ids = false)
    {
        if (!$ids)
            return false;

        $this->db->where_in('id', $ids);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function tracableOrders($filter = array())
    {
        $currentDate = date('Y-m-01 00:00:00', strtotime('-3 Month'));

        $this->db->select('order_shipping.id, order_shipping.courier_id');
        if (!empty($filter['status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['status_in']);
        }

        if (!empty($filter['status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['status_not_in']);
        }

        if (!empty($filter['rto_status_in'])) {
            $this->db->where_in('order_shipping.rto_status', $filter['rto_status_in']);
        }

        if (!empty($filter['courier_in'])) {
            $this->db->where_in('order_shipping.courier_id', $filter['courier_in']);
        }

        $this->db->where('order_shipping.created >', strtotime($currentDate));
       // $this->db->where('users.is_franchise =', 'yes');

       $this->db->group_start();
       $this->db->where('users.is_franchise =', 'yes');
       $this->db->or_where('users.login_role =', 1);
       $this->db->group_end();

        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $q = $this->db->get($this->table);
       
        return $q->result();
    }

    function dueFromCourier($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("count(*) as total,SUM(
            CASE WHEN(
                order_shipping.collectable_amount > '0'
            ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END
            ) AS total_due");
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->where("order_shipping.receipt_id", '0');
        $this->db->where("order_shipping.remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        $this->db->limit(1);
        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function nextRemittance($user_id = false)
    {
        if (!$user_id)
            return false;

        // $this->db->select("sum(orders.order_amount) as total_due");

        $this->db->select("SUM(
        CASE WHEN(
            order_shipping.collectable_amount > '0'
        ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
        END
        ) AS total_due");
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where("order_shipping.remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->where('order_shipping.delivered_time <= UNIX_TIMESTAMP() - 24*60*60*(users.remittance_cycle)');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->limit(1);
        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function totalRemittanceDue($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("SUM(
                CASE WHEN(
                    order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
                END
                ) AS total_due");
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where("order_shipping.remittance_id", '0');
        $this->db->where('order_shipping.order_payment_type', 'COD');
        $this->db->where('order_shipping.ship_status', 'delivered');
        $this->db->limit(1);
        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function shipmentDetailsBulkIds($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;
        $this->db->select("order_shipping.id as shipping_id, "
            . "order_shipping.created as shipping_created, "
            . "order_shipping.order_id as order_id, "
            . "orders.order_id as order_no, "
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
        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->order_by('order_shipping.created', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function fetchAPIShipments($filter = array())
    {
        $this->db->select("order_shipping.*, orders.order_id as order_number");

        if (!empty($filter['id'])) {
            $this->db->where('order_shipping.id', $filter['id']);
        }

        if (!empty($filter['awb_number'])) {
            $this->db->where('order_shipping.awb_number', $filter['awb_number']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['limit'])) {
            $this->db->limit($filter['limit']);
        }

        if (!empty($filter['offset'])) {
            $this->db->offset($filter['offset']);
        }

        if (!empty($filter['user_id'])) {
            $this->db->where('order_shipping.user_id', $filter['user_id']);
        }

        if (!empty($filter['order_by'])) {
            $this->db->order_by($filter['order_by'], (!empty($filter['order_dir']) ? $filter['order_dir'] : 'DESC'));
        }

        $this->db->join('orders', 'orders.id = order_shipping.order_id');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countAPIShipments($filter = array())
    {
        $this->db->select("count(DISTINCT order_shipping.id) as total");

        if (!empty($filter['id'])) {
            $this->db->where('order_shipping.id', $filter['id']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }


        if (!empty($filter['user_id'])) {
            $this->db->where('order_shipping.user_id', $filter['user_id']);
        }

        $this->db->join('orders', 'orders.id = order_shipping.order_id');

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function fetchUnshipped($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('order_shipping.id as id');

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }

        $this->db->where_in('order_shipping.ship_status', array('new', 'booked', 'pending pickup'));

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->join('orders', 'orders.id = order_shipping.order_id');

        $this->db->order_by('order_shipping.created', 'asc');

        $q = $this->db->get($this->table);

        return $q->result();
    }

    function fetchRTOShipmentsforInvoice($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.*, group_concat(order_products.product_name)  as products, order_shipping.awb_number as awb_number, order_shipping.id as shipping_id, order_shipping.ship_status as ship_status, order_shipping.message as ship_message, order_shipping.created as shipping_created, courier.name as courier_name, courier.code as courier_code, order_shipping.receipt_amount as receipt_amount, order_shipping.delivered_time as delivered_time, order_shipping.charged_weight as charged_weight, order_shipping.extra_weight_charges as extra_weight_charges, order_shipping.courier_fees as courier_fees, order_shipping.cod_fees as cod_fees, order_shipping.total_fees as total_fees, order_shipping.fees_refunded as fees_refunded, order_shipping.rto_extra_weight_charges as rto_extra_weight_charges , order_shipping.rto_charges as rto_charges,order_shipping.rto_date as rto_date, order_shipping.cod_reverse_amount as cod_reverse_amount");

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.rto_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.rto_date <= '" . $filter['end_date'] . "'");
        }

        //shipment is older than date
        $this->db->where("order_shipping.created <= '" . $filter['start_date'] . "'");

        $this->db->where('order_shipping.rto_charges >', '0');
        $this->db->where('order_shipping.ship_status', 'rto');

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->group_by('order_products.order_id, order_shipping.id');

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        //$this->db->join('user_channels', 'user_channels.id = orders.channel_id');

        $this->db->order_by('order_shipping.created', 'desc');

        $q = $this->db->get($this->table);

        return $q->result();
    }

    function saasgetshipmentbyid($shipment_id = false)
    {
        if (!$shipment_id)
            return false;
        $this->db->select('order_shipping.id as ship_id,order_shipping.awb_number,order_shipping.courier_id,order_shipping.ship_status,order_shipping.shipment_info_1,order_shipping.order_payment_type,courier.name,orders.order_payment_type,orders.order_id as order_number,order_shipping.calculated_weight,order_shipping.updated_charges,order_shipping.total_fees'); 
        // total_fees
        $this->db->where('order_shipping.id', $shipment_id);
        $this->db->limit(1);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getShipmentByID($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->db->select('order_shipping.id as shipping_id, order_shipping.created as shipment_created, orders.order_id as order_number, order_shipping.*, orders.*, courier.*, users.*');
        $this->db->where('order_shipping.id', $shipment_id);

        $this->db->limit(1);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('users', 'users.id = orders.user_id');
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $q = $this->db->get($this->table);

        return $q->row();
    }

    function getByOrderNoMobile($order_no = false, $user_id = false)
    {

        if (!$order_no)
            return false;

        $this->db->select("
        orders.order_id as order_id,
        order_shipping.awb_number as awb_number,
        order_shipping.ship_status as ship_status,
        group_concat(order_products.product_name) as products
        ");
        $this->db->where('orders.order_id', $order_no);
        //$this->db->where('orders.shipping_phone', $mobile);

        if ($user_id)
            $this->db->where('orders.user_id', $user_id);

        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->group_by('orders.id');
        $this->db->order_by('orders.id', 'desc');

        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('order_shipping', 'order_shipping.order_id = orders.id');
        $q = $this->db->get('orders');

        return $q->result();
    }

    function getAllTags($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("group_concat(order_shipping.applied_tags) as applied_tags");

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where('order_shipping.applied_tags !=', '');

        $this->db->where('order_shipping.created >', strtotime('-1 month'));

        $this->db->order_by('order_shipping.id', 'desc');

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        return $this->db->get($this->table)->row();
    }

    function getProcessingShipmentsByID($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->db->select('o.*, s.id as shipment_id, s.courier_id, s.warehouse_id, s.message, s.allocation_skip_courier,s.ship_status,s.awb_number');

        $this->db->where('s.id', $shipment_id);

        $this->db->join('orders as o', 'o.id = s.order_id');
        $this->db->join('allocation_rules as r', 'r.user_id = s.user_id');

        $q = $this->db->get($this->table . ' as s');
        return $q->row();
    }

    function getByOrderByWherehouse($userid = false, $start_date = false, $end_date = false)
    {
        if (!$userid)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('count(*) as total,warehouse.name,warehouse.contact_name');
        $this->db->where('order_shipping.user_id', $userid);
        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id', 'left');
        $this->db->group_by('order_shipping.warehouse_id');
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getShipmentIDsByOrderID($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select("group_concat(order_shipping.id) as ids");

        $this->db->where('order_id', $order_id);
        $this->db->where('ship_status !=', 'cancelled');

        $q = $this->db->get($this->table);
        return $q->row();
    }

    function updateCargo($ids = [], $update = [])
    {
        if (!$ids || !$update)
            return false;

        $update['modified'] = time();

        $this->db->where_in('id', $ids);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }

    function updateByParentAWBNo($awb_number = false, $update = false)
    {
        if (!$awb_number || !$update)
            return false;

        $update['modified'] = time();

        $this->db->where('awb_number', $awb_number);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }

    function getByParentAWBNoWithOrderProductId($awb_number = false, $order_id = false, $order_product_id = false)
    {
        if (!$awb_number || !$order_id || !$order_product_id)
            return false;

        $this->db->where('awb_number', $awb_number);
        $this->db->where('order_id', $order_id);
        $this->db->where('order_product_id', $order_product_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getShipmentsByParentAWBNo($awb_number = false)
    {
        if (!$awb_number)
            return false;

        $this->db->where('awb_number', $awb_number);
        $this->db->where('ship_status !=', 'cancelled');
        $q = $this->db->get($this->table_mps);
        return $q->result();
    }

    function getCargoShipmentIds($order_id = false)
    {
        $this->db->select('group_concat(DISTINCT id) as ids');
        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getCargoShipmentByOrderIds($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select('order_shipping.*');
        $this->db->where('order_id', $order_id);
        // $this->db->group_by('order_id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getShipmentsParentAWBNoByOrderId($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select('group_concat(DISTINCT parent_awb_number) as parent_awb_number');
        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getShipmentListByParentAWBNo($parent_awb_number = false)
    {
        if (!$parent_awb_number)
            return false;

        $this->db->where('parent_awb_number', $parent_awb_number);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function order_mps_shipping($id)
    {
        if (!$id)
            return false;

        $this->db->select("*");
        $this->db->where('awb_number', $id);
        $q = $this->db->get('order_mps');
        return $q->result();
    }

    function countuncutShipmentchagres($ship_id)
    {
        $this->db->select('order_shipping.user_id as user_id,order_shipping.id as shipment_id, order_shipping.courier_id as courier_id, order_shipping.awb_number as awb_number,order_shipping.zone,order_shipping.total_fees,orders,orders.order_amount,orders.order_payment_type,orders.shipping_zip as destination_pincode,orders.package_weight,orders.package_length,orders.package_height,orders.package_breadth,users.pricing_plan,users.cargo_pricing_plan,users.is_franchise,warehouse.zip as pickup_pincode,users.franchise_pricing_plan,order_shipping.base_freight,order_shipping.base_rto_freight,order_shipping.base_add_weight_freight,order_shipping.charged_weight');
        $this->db->where('ship_status !=', 'cancelled');
        $this->db->where('ship_status !=', 'new');
        // $this->db->where('zone !=', '');
        //$this->db->where('users.is_franchise =', 'yes');
        $this->db->where('total_fees', '0');
        $this->db->where('order_shipping.id', $ship_id);
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id');
        $this->db->join('users', 'users.id = order_shipping.user_id');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;  
        return $q->row();
    }

    function updateshipmentchagres($ship_id, $update)
    {
        if (!$ship_id || !$update)
            return false;

        $this->db->where('id', $ship_id);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }

    function getShipmentsDetailByParentAWBNo($awb_number = false)
    {
        if (!$awb_number)
            return false;

        $this->db->select('id, user_id, ship_status, courier_id, awb_number, order_type');
        $this->db->where('awb_number', $awb_number);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getshippingDetails_link($ship_id = false)
    {
        if (!$ship_id)
            return false;
        $this->db->select('*');
        $this->db->where('shipping_pod.shipping_id', $ship_id);
        // $this->db->where('order_type', 'cargo');
        $this->db->limit(1);
        $q = $this->db->get('shipping_pod');
        return $q->row();
    }
    function updateMPSByParentAWBNo($awb_number, $update)
    {
        if (!$awb_number || !$update)
            return false;

        $this->db->where('order_mps.awb_number', $awb_number);
        $this->db->set($update);
        $this->db->update($this->table_mps);
        return true;
    }

    function getByAWBBulk($awb_numbers = false)
    {
        if (!$awb_numbers)
            return false;

        $this->db->where_in('awb_number', $awb_numbers);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function shipping_status_sms($shipment_id = false)
    {
        $this->db->select('order_shipping.*,customer_user.fname as cus_name,customer_user.lname as cusl_name,orders.customer_id,orders.shipping_fname,order_shipping.created as shipment_created,orders.order_payment_type,orders.order_id as order_id_sm,orders.shipping_phone');
        $this->db->join('customer_user', 'customer_user.id = orders.customer_id', 'left');
        $this->db->join('order_shipping', 'order_shipping.order_id = orders.id', 'left');
        $this->db->join('users', 'users.id = orders.user_id');
        $this->db->where('users.is_franchise', 'yes');
        // $this->db->where('users.id', '6046');
        $this->db->where('users.send_sms', '1');
        $this->db->where('order_shipping.id', $shipment_id);
        $this->db->where('order_shipping.ship_status', 'in transit');
        $q = $this->db->get('orders');
        return $q->row();
    }

    function getUserIdbyAwbnumber($awb_numbers = false)
    {
        if (!$awb_numbers)
            return false;

        $this->db->select('user_id,awb_number');

        $this->db->where('awb_number', $awb_numbers);
        $q = $this->db->get($this->table);
        if ($q->num_rows() == 0) {
            return false;
        } else {
            return $q->row()->user_id;
        }
    }

    // only tbl_shipping_ids used Debbit Amount By shiping ids

    function getAllShippingIdsByStatus($status = false)
    {

        $this->db->where_in('status', $status);
        $q = $this->db->get('tbl_shipping_ids');
        return $q->result();
    }

    function updateTblShippingById($id, $update)
    {
        if (!$id || !$update)
            return false;

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update('tbl_shipping_ids');
        return true;
    }

    function trackOrdersFwd($filter = array(), $limit = false)
    {

        $this->db->select('id, courier_id');

        if (!empty($filter['status_not_in'])) {
            $this->db->where_not_in('ship_status', $filter['status_not_in']);
        }

        $this->db->order_by('id', 'desc');
       
        if ($limit)
            $this->db->limit($limit);

        $q = $this->db->get($this->table);

        return $q->result();
    }




    /////////////// b2ch shipping listing pages ///////////////////////////////////

    function getB2chByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    { 
        if (!$user_id)
            return false;

         /* group_concat(order_products.product_name) as products,
        sum(order_products.product_qty) as prod_qty,
        group_concat(order_products.product_sku)  as products_sku, */
        $this->db->select("orders.*,
        order_shipping.awb_number as awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status as ship_status,
        order_shipping.message as ship_message,
        order_shipping.created as shipping_created,
        courier.id as courier_id,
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
        order_shipping.rto_charges as rto_charges,
        order_shipping.rto_date as rto_date,
        order_shipping.cod_reverse_amount as cod_reverse_amount,
        order_shipping.remittance_id as remittance_id,
        order_shipping.status_updated_at as status_updated_at,
        order_shipping.rto_status as rto_status,
        order_shipping.rto_awb as rto_awb,
        order_shipping.applied_tags as shipment_applied_tags,
        order_shipping.parent_awb_number,
        order_shipping.updated_charges,
        order_shipping.calculated_weight,
        GROUP_CONCAT(DISTINCT(CONCAT('Awb Number:- ',COALESCE(`order_shipping`.`awb_number`, '<br>'),'\n','Order Status:- ',`order_shipping`.`ship_status`,'\n'))SEPARATOR '\n') as shipment_status");

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }
        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }
        if (!empty($filter['shipment_ids'])) {
            $this->db->where_in('order_shipping.id', $filter['shipment_ids']);
        }
        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
        }
        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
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
        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }
        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }

        // if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
        //     $this->db->group_by('order_products.order_id, order_shipping.parent_awb_number');
        // } else {
        //     $this->db->group_by('order_products.order_id, order_shipping.id');
        // }

        $this->db->group_by('order_shipping.parent_awb_number');

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');

        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->limit($limit);
        $this->db->offset($offset);
        $q = $this->db->get($this->table);
       // echo $this->db->last_query();die;
        return $q->result();
    }

    function b2chBountByUserID($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
            $this->db->select('count(DISTINCT order_shipping.awb_number) as total');
        } else {
            $this->db->select('count(DISTINCT order_shipping.id) as total');
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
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
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['ship_status'])) {
            $this->db->where('order_shipping.ship_status', $filter['ship_status']);
        }

        if (!empty($filter['rto_status'])) {
            $this->db->where('order_shipping.rto_status', $filter['rto_status']);
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->db->where('order_shipping.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        // $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        // $this->db->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');
        $this->db->order_by('order_shipping.created', 'desc');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->row()->total;
    }
    function b2chExportByUserID($user_id = false, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.*, order_products.product_name, order_products.product_qty, order_products.product_price, order_products.product_sku, order_shipping.created as shipping_created, order_shipping.id as shipment_id, order_shipping.courier_id, order_shipping.parent_awb_number, order_shipping.awb_number, order_shipping.rto_awb, order_shipping.ship_status, order_shipping.status_updated_at, order_shipping.delivered_time, order_shipping.remittance_id, order_shipping.rto_status, courier.name as courier_name,
            warehouse.name as warehouse_name,
            warehouse.city as warehouse_city,
            warehouse.state as warehouse_state,
            warehouse.zip as warehouse_pincode,
            order_shipping.zone as shipping_zone,
            remittance.payment_date as remittance_date,
            shipment_tracking.last_ndr_reason,
            shipment_tracking.total_ofd_attempts,
            shipment_tracking.ofd_attempt_1_date as first_delivery_attempt_date,
            shipment_tracking.last_attempt_date,order_shipping.pdd,
            order_shipping.fulfillment_error
        ");

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['shipment_ids'])) {
            $this->db->where_in('order_shipping.id', $filter['shipment_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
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

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
            $this->db->group_by('order_products.order_id, order_shipping.parent_awb_number');
        } else {
            $this->db->group_by('order_products.order_id, order_shipping.id');
        }

        $this->db->offset($offset);

        $this->db->where('orders.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->join('shipment_tracking', 'order_shipping.id = shipment_tracking.shipment_id', 'LEFT');
        $this->db->join('remittance', 'remittance.id = order_shipping.remittance_id', 'LEFT');
       // $this->db->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');


        $this->db->order_by('order_shipping.created', 'desc');

        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function countB2chByUserIDStatusGrouped($user_id = false, $filter = array())
    {  
        if (!$user_id)
            return false;


        $this->db->select("order_shipping.ship_status, count(DISTINCT order_shipping.parent_awb_number) as total_count");
     

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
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
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['ship_status_in'])) {
            $this->db->where_in('order_shipping.ship_status', $filter['ship_status_in']);
        }

        if (!empty($filter['ship_status_not_in'])) {
            $this->db->where_not_in('order_shipping.ship_status', $filter['ship_status_not_in']);
        }

        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }
        $this->db->group_by('order_shipping.ship_status');
        $this->db->where('orders.business_type', 'b2c_heavy');

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        // $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        //$this->db->join('user_channels', 'user_channels.id = orders.channel_id'); 

       // $this->db->join('shipping_pod', 'shipping_pod.shipping_id = order_shipping.id', 'LEFT');

        $this->db->order_by('order_shipping.created', 'desc');
        $q = $this->db->get($this->table);
//  echo $this->db->last_query();die();
        return $q->result();
    }



    
    function getB2chByOrderID($order_id = false,  $parent_awb_number = false, $order_type = false)
    {

        if (!$order_id && !$parent_awb_number)
            return false;


        $this->db->where('order_id', $order_id);
      //  $this->db->where('parent_awb_number', $parent_awb_number);
        $this->db->where('ship_status !=', 'cancelled');

        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }


    function getByParentID($parent_awb_number = false)
    {
        if (!$parent_awb_number)
            return false;

        $this->db->where_in('parent_awb_number', $parent_awb_number);
        $q = $this->db->get($this->table);
        return $q->result();
    }


    function getParentIdByAwbStatus($parent_awb_number = false)
    {

        if (!$parent_awb_number)
            return false;

        
        $this->db->select("id,awb_number,ship_status");
        $this->db->where_in('parent_awb_number', $parent_awb_number);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function insertEasyecomLogs($api_name = false, $fulfillData = array(), $response = array())
    {
        if (empty($fulfillData) && empty($response))
            return false;

        $save['channel_id'] = $fulfillData['channel_id'];
        $save['shipment_id'] = $fulfillData['shipment_id'];
        $save['api_name'] = $api_name;
        $save['api_response'] = json_encode($response);
        $save['created'] = time();

        $this->db->insert('easyecom_api_log', $save);
        return $this->db->insert_id();
    }

    function getb2chOrderdetail($order_id)
    {
        $this->db->select("
        sum(order_shipping.total_fees) as total_courier_price,order_shipping.updated_charges as total_updated_charges,group_concat(order_shipping.id) as shipping_id");
        $this->db->where('order_shipping.order_id', $order_id);
        $this->db->group_by('order_shipping.order_id');
        $q = $this->db->get($this->table);
        return $q->row();
    }
    function update_charges($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $update['modified'] = time();

        $this->db->where('order_id', $id);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }
    function getb2chshipmentOrderdetail($order_id)
    {
        $this->db->select("*");
        $this->db->where('order_shipping.order_id', $order_id);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getEbnNumberByOrderId($order_id = false){

        if (!$order_id)
            return false;

        $this->db->select("id,ebill_number,ebill_expiry_date");
        $this->db->where('order_id', $order_id);
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get('cargo_order_invoice');
        return $q->row();

    }
    function getByOrderByWherehouse_top5($userid = false, $start_date = false, $end_date = false)
    {
        if (!$userid)
            return false;

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
        $this->db->select('count(*) as total,warehouse.name,warehouse.contact_name');
        $this->db->where('order_shipping.user_id', $userid);
        $this->db->where('order_shipping.created >= ', $start_date);
        $this->db->where('order_shipping.created <= ', $end_date);
        $this->db->where('order_shipping.ship_status != ', 'cancelled');
        $this->db->join('warehouse', 'warehouse.id = order_shipping.warehouse_id', 'left');
        $this->db->group_by('order_shipping.warehouse_id');
        $this->db->order_by('total', 'desc');
        $this->db->limit(5);
        $q = $this->db->get($this->table);

        return $q->result();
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
    

    // Billing Shipping Code For Seller

    function getshippingchargesByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    { 
        if (!$user_id)
            return false;

        $this->db->select("
        orders.package_length,
        orders.package_breadth,
        orders.package_height,
        orders.package_weight,
        orders.order_type,
        order_shipping.awb_number,
        order_shipping.id as shipping_id,
        order_shipping.ship_status,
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
        order_shipping.rto_charges,
        order_shipping.cod_reverse_amount,
        order_shipping.remittance_id,
        order_shipping.updated_charges,
        order_shipping.calculated_weight,
        (select display_name from courier where courier.id = order_shipping.courier_id limit 1) as courier_name
        ");

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }
        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }
        if (!empty($filter['shipment_ids'])) {
            $this->db->where_in('order_shipping.id', $filter['shipment_ids']);
        }
        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', order_shipping.applied_tags))");
        }
        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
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
        if (!empty($filter['stuck'])) {
            $this->db->where('order_shipping.status_updated_at <', strtotime('-3 days midnight'));
            $this->db->where('order_shipping.status_updated_at !=', '');
        }
        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['state_in'])) {
            $wh = array();
            foreach ($filter['state_in'] as $s_in) {
                $wh[] = " orders.shipping_zip like '{$s_in}%'";
            }

            $this->db->where(" ( " . implode(' OR ', $wh) . ")");
        }

        if (!empty($filter['warehouse_id'])) {
            $this->db->where('order_shipping.warehouse_id', $filter['warehouse_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        $this->db->where('order_shipping.user_id', $user_id);
        if ($this->is_child_account > 0 && strtolower($this->is_session_franchise) == 'yes') {
            $this->db->where('order_shipping.child_id', $this->is_child_account);
        }

        // if (!empty($filter['order_type']) && in_array($filter['order_type'], array('cargo'))) {
        //     $this->db->group_by('order_products.order_id, order_shipping.parent_awb_number');
        // } else {
        //     $this->db->group_by('order_products.order_id, order_shipping.id');
        // }
        
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        //$this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->order_by('order_shipping.created', 'desc');
        $this->db->limit($limit);
        $this->db->offset($offset);
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }


    function getPodLindByShipId($ship_id = false, $awb_number = false)
    {
        if (!$ship_id || !$awb_number)
            return false;

        $this->db->select('id, pod_link');
        $this->db->where('shipping_id', $ship_id);
        $this->db->where('awb_number', $awb_number);
        $q = $this->db->get('shipping_pod');

        if ($q->num_rows() > 0) {
            $result = $q->row();
            return $result->pod_link;
        } else {
            return false;
        }
    }

    function getMPSNumbers($awb_numbers = false)
    {
        if (empty($awb_numbers))
            return false;

        $this->db->select('mps_number');
        $this->db->where_in('awb_number', $awb_numbers);
        $q = $this->db->get('order_mps');

        if ($q->num_rows() > 0) {
            return $q->result();
        } else {
            return false;
        }
    }

}
