<?php

class Ndr_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'ndr';
        $this->action_table = 'ndr_action';
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function insert_action($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->action_table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return true;
    }

    function update_action($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->action_table);
        return true;
    }

    function getByShippingID($shipping_id = false)
    {
        if (!$shipping_id)
            return false;

        $this->db->where('shipment_id', $shipping_id);
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->table);

        return $q->row();
    }

    function ndrCourierLastAction($ndr_id = false)
    {
        if (!$ndr_id)
            return false;

        $this->db->where('ndr_id', $ndr_id);
        $this->db->where('source', 'courier');
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->action_table);
        return $q->row();
    }

    function ndrActionHistory($ndr_id = false)
    {
        if (!$ndr_id)
            return false;

        $this->db->where('ndr_id', $ndr_id);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->action_table);
        return $q->result();
    }

    function getByUserID($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select(
            'ndr.id,ndr.user_id,ndr.order_id,ndr.shipment_id,ndr.created,ndr.applied_tags,ndr.total_attempts,ndr.last_action_by,ndr.latest_remarks,ndr.last_action,ndr.last_event,ndr.caller_id,ndr.caller_status,'
                . ' order_shipping.awb_number,'
                . ' order_shipping.ship_status,'
                . ' order_shipping.rto_status,'
                . ' order_shipping.rto_awb,'
                . ' orders.channel_id as channel_id,'
                . ' group_concat(order_products.product_name)  as products,'
                . 'orders.order_id as order_number,'
                . ' orders.order_amount as order_amount,'
                . ' orders.order_payment_type as order_payment_type,'
                . ' orders.shipping_fname as shipping_fname,'
                . ' orders.shipping_lname as shipping_lname,'
                . ' orders.shipping_fname as shipping_fname,'
                . ' orders.shipping_lname as shipping_lname,'
                . ' orders.shipping_phone as shipping_phone,'
                . ' orders.shipping_address as shipping_address,'
                . ' orders.shipping_address_2 as shipping_address_2,'
                . ' orders.shipping_city as shipping_city,'
                . ' orders.shipping_state as shipping_state, '
                . ' orders.shipping_zip as shipping_zip, '
                . ' order_shipping.pickup_time as pickup_time, '
                . ' courier.id as courier_ids,'
                . ' courier.name as courier_name,'
                . ' ndr.last_action as ndr_action,'
                . ' ndr.last_action_by as ndr_source,'
                . ' ndr.total_attempts as ndr_attempt,'
                . ' ndr.latest_remarks as ndr_remarks, '
                . ' ndr.applied_tags as ndr_applied_tags,'
                . ' users.fname as user_fname,'
                . ' users.lname as user_lname,'
                . ' users.company_name as sellercompany,'
        );

        $this->db->limit($limit);
        $this->db->offset($offset);
        $action_source = false;
        $ship_status = false;
        if (!empty($filter['status'])) {
            switch ($filter['status']) {
                case 'pending':
                    $action_source = array('courier');
                    break;
                case 'submitted':
                    $action_source = array('seller', 'buyer');
                    break;
                case 'delivered':
                    $ship_status = 'delivered';
                    break;
                case 'rto':
                    $ship_status = 'rto';
                    break;
                default:
                    $action_source = array('courier');
            }
        } else {
            $action_source = array('courier');
        }


        if ($ship_status) {
            $this->db->where('order_shipping.ship_status', $ship_status);
        } else {
            $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));
        }

        if ($action_source && empty($filter['export_all'])) {
            $this->db->where_in('ndr.last_action_by', $action_source);
        }


        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', ndr.applied_tags))");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('orders.user_id', $filter['seller_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("ndr.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("ndr.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['attempts'])) {
            $this->db->where('ndr.total_attempts', $filter['attempts']);
        }

        if (!empty($filter['ndr_type'])) {
            $this->db->where('users.ndr_action_type', $filter['ndr_type']);
        }


        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['ndr_id'])) {
            $this->db->where_in('ndr.id', $filter['ndr_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }


        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }

        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('order_products.order_id, order_shipping.id');
        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('users', 'users.id = ndr.user_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($filter = array())
    {
        $this->db->select('count(DISTINCT order_shipping.id) as total');
        $action_source = false;
        $ship_status = false;
        if (!empty($filter['status'])) {
            switch ($filter['status']) {
                case 'pending':
                    $action_source = array('courier');
                    break;
                case 'submitted':
                    $action_source = array('seller', 'buyer');
                    break;
                case 'delivered':
                    $ship_status = 'delivered';
                    break;
                case 'rto':
                    $ship_status = 'rto';
                    break;
                default:
                    $action_source = array('courier');
            }
        } else {
            $action_source = array('courier');
        }

        if ($ship_status) {
            $this->db->where('order_shipping.ship_status', $ship_status);
        } else {
            $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));
        }

        if ($action_source) {
            $this->db->where_in('ndr.last_action_by', $action_source);
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', ndr.applied_tags))");
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("ndr.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("ndr.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['attempts'])) {
            $this->db->where('ndr.total_attempts', $filter['attempts']);
        }
        if (!empty($filter['ndr_type'])) {
            $this->db->where('users.ndr_action_type', $filter['ndr_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['ndr_id'])) {
            $this->db->where_in('ndr.id', $filter['ndr_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('orders.user_id', $filter['seller_id']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }
        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }        

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }


        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('users', 'users.id = ndr.user_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function countByUserIDStatusGrouped($filter = array())
    {
        $this->db->select(""
            . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as delivered,"
            . "sum(case when (order_shipping.ship_status = 'rto') then 1 else 0 end) as rto,"
            . "sum(case when (ndr.last_action = 'ndr' and order_shipping.ship_status not in ('rto', 'delivered','lost','damaged')) then 1 else 0 end) as action_required,"
            . "sum(case when (ndr.last_action != 'ndr' and order_shipping.ship_status not in ('rto', 'delivered','lost','damaged')) then 1 else 0 end) as action_requested,");

        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("ndr.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', ndr.applied_tags))");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("ndr.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['attempts'])) {
            $this->db->where('ndr.total_attempts', $filter['attempts']);
        }

        if (!empty($filter['ndr_type'])) {
            $this->db->where('users.ndr_action_type', $filter['ndr_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['ndr_id'])) {
            $this->db->where_in('ndr.id', $filter['ndr_id']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('orders.user_id', $filter['seller_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }


        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }

        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('users', 'users.id = ndr.user_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getNdrCsvdetails($filter = array())
    {
        $this->db->select("ndr.*,
        order_shipping.awb_number,
        order_shipping.ship_status,
        order_shipping.rto_status,
        order_shipping.rto_awb,
        orders.channel_id as channel_id,
        orders.order_id as order_number,
        orders.order_amount as order_amount,
        orders.order_payment_type as order_payment_type,
        orders.shipping_fname as shipping_fname,
        orders.shipping_lname as shipping_lname,
        orders.shipping_fname as shipping_fname,
        orders.shipping_lname as shipping_lname,
        orders.shipping_phone as shipping_phone,
        orders.alternate_phone as alternate_phone,
        orders.shipping_address as shipping_address,
        orders.shipping_address_2 as shipping_address_2,
        orders.shipping_city as shipping_city,
        orders.shipping_state as shipping_state,
        orders.shipping_zip as shipping_zip,
        group_concat(order_products.product_name) as products,
        order_shipping.pickup_time as pickup_time,
        courier.id as courier_ids,
        courier.name as courier_name,
        users.id as user_id,
        users.fname as user_fname,
        users.lname as user_lname,
        users.ndr_action_type,
        users.company_name as sellercompany,
        group_concat(ndr_action.event_time, '<->',ndr_action.action, '<->',ndr_action.remarks,'<->',ndr_action.attempt, '<->',ndr_action.source SEPARATOR '|||||') as remarks
        ");

        $action_source = false;
        $ship_status = false;
        if (!empty($filter['status'])) {
            switch ($filter['status']) {
                case 'pending':
                    $action_source = array('courier');
                    break;
                case 'submitted':
                    $action_source = array('seller', 'buyer');
                    break;
                case 'delivered':
                    $ship_status = 'delivered';
                    break;
                case 'rto':
                    $ship_status = 'rto';
                    break;
                default:
                    $action_source = array('courier');
            }
        } else {
            $action_source = array('courier');
        }

        if ($ship_status) {
            $this->db->where('order_shipping.ship_status', $ship_status);
        } else {
            $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));
        }

        if ($action_source && empty($filter['export_all'])) {
            $this->db->where_in('ndr.last_action_by', $action_source);
        }


        if (!empty($filter['pay_method'])) {
            $this->db->where('orders.order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', ndr.applied_tags))");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('orders.user_id', $filter['seller_id']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("ndr.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("ndr.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('order_shipping.courier_id', $filter['courier_id']);
        }

        if (!empty($filter['attempts'])) {
            $this->db->where('ndr.total_attempts', $filter['attempts']);
        }

        if (!empty($filter['ndr_type'])) {
            $this->db->where('users.ndr_action_type', $filter['ndr_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['ndr_id'])) {
            $this->db->where_in('ndr.id', $filter['ndr_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->db->where('users.is_franchise', 'no');
        }


        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->db->where('orders.order_type', 'ecom');
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->db->where('orders.order_type', 'cargo');
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->db->where('users.login_role', $filter['login_role']);
        }
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('order_products.order_id, order_shipping.id');
        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('ndr_action', 'ndr_action.ndr_id=ndr.id', 'LEFT');
        $this->db->join('users', 'users.id = ndr.user_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->order_by('ndr.id', 'desc');
        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }
}
