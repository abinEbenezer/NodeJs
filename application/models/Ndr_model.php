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

    function getByActionID($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->limit(1);
        $q = $this->db->get($this->action_table);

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

    function getBuyerLastAction($ndr_id = false)
    {
        if (!$ndr_id)
            return false;

        $this->db->where('ndr_id', $ndr_id);
        $this->db->where('source', 'buyer');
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

    function getByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select(
            'ndr.*,'
                . ' order_shipping.awb_number,'
                . ' order_shipping.ship_status,'
                . ' order_shipping.rto_status, '
                . ' orders.channel_id,'
                . ' orders.order_id as order_number,'
                . ' orders.order_amount,'
                . ' orders.order_payment_type as order_payment_type,'
                . ' orders.shipping_fname,'
                . ' orders.shipping_lname,'
                . ' orders.shipping_phone,'
                . ' orders.shipping_address,'
                . ' orders.shipping_address_2,'
                . ' orders.shipping_city,'
                . ' orders.shipping_state, '
                . ' orders.shipping_zip, '
                . ' orders.alternate_phone, '
                . ' order_shipping.pickup_time, '
                . ' order_shipping.edd,'
                . ' order_shipping.pdd,'
                . ' ndr.last_action as ndr_action,'
                . ' ndr.last_action_by as ndr_source,'
                . ' ndr.total_attempts as ndr_attempt,'
                . ' ndr.latest_remarks as ndr_remarks, '
                . ' ndr.applied_tags as ndr_applied_tags, '
                .' (Select group_concat(product_name) from order_products where order_products.order_id= orders.id group by order_id limit 1) as products,'
                .' (Select name from courier where courier.id= order_shipping.courier_id) as courier_name'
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
        $this->db->where('ndr.user_id', $user_id);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        //$this->db->group_by('order_products.order_id, order_shipping.id');
        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        //$this->db->join('courier', 'courier.id = order_shipping.courier_id');
        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function countByUserID($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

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


        $this->db->where('ndr.user_id', $user_id);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');

        //$this->db->group_by('order_products.order_id, order_shipping.id');

        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');


        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function countByUserIDStatusGrouped($user_id = false, $filter = array())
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




        $this->db->where('ndr.user_id', $user_id);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');

        //$this->db->group_by('order_shipping.ship_status');

        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');


        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);


        return $q->row();
    }

    function ndrsheetforCourier($filter = array())
    {

        $this->db->select("
            order_shipping.courier_id,
             order_shipping.awb_number,
            ndr.last_action as ndr_action,
                 ndr.latest_remarks as ndr_remarks, 
                 ndr.last_action_by as ndr_source, 
                 order_shipping.ship_status, 
                 shipment_tracking.last_attempt_date,
                  shipment_tracking.last_ndr_reason,
                  shipment_tracking.total_ofd_attempts,
                  orders.shipping_fname,
                  orders.shipping_lname,
                  orders.shipping_address,
                  orders.shipping_address_2,
                  orders.shipping_phone,
                  orders.shipping_city,
                  orders.shipping_state,
                  orders.shipping_zip,
                  orders.shipping_phone,
                  ");

        $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));

        $this->db->where_in('ndr.last_action_by', array('seller', 'buyer'));

        if (!empty($filter['start_date'])) {
            $this->db->where("ndr.last_event >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("ndr.last_event <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_ids'])) {
            $this->db->where_in('order_shipping.courier_id', $filter['courier_ids']);
        }

        $this->db->where('order_shipping.ship_status !=', 'cancelled');

        $this->db->where('shipment_tracking.total_ofd_attempts <', '3');

        $this->db->group_by('order_shipping.id');

        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('shipment_tracking', 'shipment_tracking.shipment_id = order_shipping.id', 'LEFT');

        $this->db->order_by('ndr.id', 'desc');


        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getAllTags($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("group_concat(applied_tags) as applied_tags");

        $this->db->where('user_id', $user_id);
        $this->db->where('applied_tags !=', '');

        $this->db->where('created >', strtotime('-1 month'));

        $this->db->order_by('id', 'desc');

        return $this->db->get($this->table)->row();
    }

    function getAllNDR($shipment_ids = array())
    {
        if (empty($shipment_ids))
            return false;

        $this->db->where_in('ndr.shipment_id', $shipment_ids);

        $this->db->join('ndr_action', "ndr_action.ndr_id = ndr.id and ndr_action.source='courier'");
        return $this->db->get('ndr')->result();
    }

    function getIVRforCaller($caller_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$caller_id)
            return false;

        if (empty($filter))
            return false;

        $this->db->select(
            'ndr.*,'
                . 'orders.order_id as order_number,'
                . ' ndr.last_action as ndr_action,'
                . ' ndr.last_action_by as ndr_source,'
                . ' ndr.total_attempts as ndr_attempt,'
                . ' ndr.latest_remarks as ndr_remarks, '
                . ' ndr.applied_tags as ndr_applied_tags, '
                . ' ndr.caller_status as caller_status, '
                . ' user_channels.channel_name as channel_name, '
                . ' group_concat(order_products.product_name)  as products,'
        );

        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->where('ndr.caller_id', $caller_id);

        $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));

        $this->db->where('ndr.last_action_by', 'courier');



        if (!empty($filter['seller_ids']))
            $this->db->where_in('ndr.user_id', $filter['seller_ids']);

        if (!empty($filter['sku_in']))
            $this->db->where_in('order_products.product_sku', $filter['sku_in']);


        if (!empty($filter['call_status']))
            $this->db->where('ndr.caller_status', $filter['call_status']);


        $this->db->group_by('ndr.id');

        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id');


        $this->db->order_by('ndr.id', 'desc');


        $q = $this->db->get($this->table);


        return $q->result();
    }

    function countIVRforCaller($caller_id = false, $filter = array())
    {
        if (!$caller_id)
            return false;

        if (empty($filter))
            return false;

        $this->db->select('count(ndr.id) as total');


        $this->db->where('ndr.caller_id', $caller_id);

        $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));

        $this->db->where('ndr.last_action_by', 'courier');



        if (!empty($filter['seller_ids']))
            $this->db->where_in('ndr.user_id', $filter['seller_ids']);

        if (!empty($filter['call_status']))
            $this->db->where('ndr.caller_status', $filter['call_status']);


        if (!empty($filter['sku_in']))
            $this->db->where_in('order_products.product_sku', $filter['sku_in']);



        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');

        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id');


        $this->db->order_by('ndr.id', 'desc');


        $q = $this->db->get($this->table);


        return $q->row()->total;
    }

    function getNDRforDailer($filter = array())
    {

        if (empty($filter))
            return false;

        $this->db->select(
            'ndr.*'
        );

        $this->db->where_not_in('order_shipping.ship_status', $this->config->item('shipment_closed_status'));


        $this->db->where('ndr.last_action_by', 'courier');
        $this->db->where('ndr.caller_id', '0');

        $this->db->limit(1);

        if (!empty($filter['seller_ids']))
            $this->db->where_in('ndr.user_id', $filter['seller_ids']);

        if (!empty($filter['sku_in']))
            $this->db->where_in('order_products.product_sku', $filter['sku_in']);

        $this->db->where('order_shipping.ship_status !=', 'cancelled');

        $this->db->order_by('ndr.id', 'asc');

        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id');



        $q = $this->db->get($this->table);


        return $q->row();
    }

    function assignCaller($ndr_id = false, $caller_id = false)
    {
        if (!$ndr_id || !$caller_id)
            return false;

        $this->db->where('id', $ndr_id);
        $this->db->set('caller_id', $caller_id);
        $this->db->update($this->table);
        return true;
    }

    function getByUserIDndrAPI($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        
        if (!$user_id)
            return false;

        $this->db->select(
            'ndr.*,'
                . ' order_shipping.awb_number,'
                . ' order_shipping.ship_status,'
                . ' order_shipping.rto_status as rto_status'
        );

        $this->db->limit($limit);
        $this->db->offset($offset);

        $ship_status = array('rto', 'delivered');
        $action_source = array('courier');
      
        if (!empty($filter['awb_number'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_number']);
        }

        if (!empty($filter['last_action'])) {
            $this->db->where('ndr.last_action', $filter['last_action']);
        }

        $this->db->where_not_in('order_shipping.ship_status', $ship_status);
        $this->db->where_in('ndr.last_action_by', $action_source);
        $this->db->where('ndr.user_id', $user_id);
        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->group_by('order_shipping.id');
        $this->db->join('order_shipping', 'order_shipping.id = ndr.shipment_id');
        $this->db->order_by('ndr.id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getshipmentdata($ndr_ids = false)
    {
        if (!$ndr_ids)
            return false;

        $this->db->select('ndr.shipment_id,ndr.order_id');
        $this->db->where('ndr.id', $ndr_ids);
        $q = $this->db->get('ndr');
        return $q->row();
    }

    function getByAwbNumberByship($id = false){

        if (!$id)
        return false;

        $this->db->select('awb_number');
        $this->db->where('id', $id);
        $this->db->limit(1);
        $q = $this->db->get('order_shipping');

        return $q->row();

    }

    function getSellerReattemptData($ndr_id = false)
    {

        if (!$ndr_id)
            return false;

        $this->db->where('ndr_id', $ndr_id);
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $q = $this->db->get($this->action_table);

        return $q->row();
    }
}
?>