<?php

class Pnl_model extends MY_model {

    public function __construct() {
        parent::__construct();

        $this->media_spends = 'media_spends';
        $this->products = 'pnl_products';
    }

    function getByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array()) {
        if (!$user_id)
            return false;

        $this->db->select(" (case when (pnl_products.sku!=''  ) then pnl_products.sku  else order_products.product_sku end) as product_sku, "
                . " order_products.product_name, "
                . "sum(1) as total_orders,"
                . "sum(product_qty) as qty_purchased,"
                . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then 1 else 0 end) as total_shipments,"
                . "sum(case when (order_shipping.ship_status != 'booked' && order_shipping.ship_status != 'pending pickup') then product_qty else 0 end) as qty_shipped,"
                . "sum(case when (order_shipping.ship_status = 'delivered') then 1 else 0 end) as total_delivered,"
                . "sum(case when (order_shipping.ship_status = 'delivered') then order_products.product_price else 0 end) as delivered_value,"
                . "sum((courier_fees+cod_fees +extra_weight_charges+rto_charges-cod_reverse_amount+rto_extra_weight_charges)) as shipment_fees,"
                . " pnl_products.product_cost as product_cost, "
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("orders.order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("orders.order_date <= '" . $filter['end_date'] . "'");
        }


        $this->db->where('orders.user_id', $user_id);

        $this->db->group_by('pnl_products.sku');


        $this->db->order_by('total_orders', 'desc');

        $this->db->join('order_products', 'order_products.order_id = orders.id', "LEFT");
        $this->db->join('order_shipping', "order_shipping.order_id = orders.id and order_shipping.ship_status != 'cancelled' ", "LEFT");
        $this->db->join('pnl_products', "pnl_products.product_name = order_products.product_name and pnl_products.user_id = '{$user_id}'", "LEFT");

        $q = $this->db->get('orders');
        return $q->result();
    }

    function getPerformanceData($user_id = false, $filter = array()) {
        if (!$user_id)
            return false;

        $this->db->select("(case when (pnl_products.sku!=''  ) then pnl_products.sku  else order_products.product_sku end) as product_sku, "
                . " order_products.product_name, "
                . "sum(1) as total_orders,"
                . "DATE_FORMAT(FROM_UNIXTIME(orders.order_date), '%Y-%m-%d') as order_date, "
                . "sum(order_amount) as order_amount,"
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("orders.order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("orders.order_date <= '" . $filter['end_date'] . "'");
        }


        $this->db->where('orders.user_id', $user_id);

        $this->db->group_by("pnl_products.sku, DATE_FORMAT(FROM_UNIXTIME(orders.order_date), '%Y-%m-%d'),");


        $this->db->order_by('order_date', 'desc');

        $this->db->join('order_products', 'order_products.order_id = orders.id', "LEFT");
        $this->db->join('order_shipping', "order_shipping.order_id = orders.id and order_shipping.ship_status != 'cancelled' ", "LEFT");
        $this->db->join('pnl_products', "pnl_products.product_name = order_products.product_name and pnl_products.user_id = '{$user_id}'", "LEFT");

        $q = $this->db->get('orders');
        return $q->result();
    }

    function getUserProducts($user_id = false) {
        if (!$user_id)
            return false;

        $this->db->select(" order_products.product_sku as product_sku, "
                . " order_products.product_name, "
                . " pnl_products.sku as saved_sku, "
                . "pnl_products.product_cost as product_cost"
        );

        $this->db->where('orders.user_id', $user_id);

        $this->db->group_by('order_products.product_name');


        $this->db->order_by('order_products.product_name', 'desc');

        $this->db->join('order_products', 'order_products.order_id = orders.id', "LEFT");
        $this->db->join('pnl_products', "pnl_products.product_name = order_products.product_name and pnl_products.user_id = '{$user_id}'", "LEFT");

        $q = $this->db->get('orders');
        return $q->result();
    }

    function get_saved_products($user_id = false) {
        if (!$user_id)
            return false;
        $this->db->where('user_id', $user_id);
        $this->db->group_by('sku');

        $q = $this->db->get('pnl_products');
        return $q->result();
    }

    function createMediaSpend($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->media_spends, $save);
        return $this->db->insert_id();
    }

    function updateMediaSpend($id = false, $save = array()) {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->media_spends);
        return true;
    }

    function getUserSpendRecords($user_id = false, $offset = false, $limit = false) {
        if (!$user_id)
            return false;
        $this->db->select('media_spends.*, pnl_products.product_name');

        $this->db->where('media_spends.user_id', $user_id);
        $this->db->order_by('id', 'desc');

        $this->db->group_by('pnl_products.sku, media_spends.spend_date');

        $this->db->join('pnl_products', "pnl_products.sku = media_spends.sku  and pnl_products.user_id = '{$user_id}'", "LEFT");
        $this->db->limit($limit);
        $this->db->offset($offset);

        $q = $this->db->get($this->media_spends);
        return $q->result();
    }

    function countUserSpendRecords($user_id = false) {
        if (!$user_id)
            return false;
        $this->db->select('media_spends.*, pnl_products.product_name');

        $this->db->where('media_spends.user_id', $user_id);
        $this->db->order_by('id', 'desc');

        $this->db->group_by('pnl_products.sku, media_spends.spend_date');

        $this->db->join('pnl_products', "pnl_products.sku = media_spends.sku  and pnl_products.user_id = '{$user_id}'", "LEFT");

        $q = $this->db->get($this->media_spends);
        return $q->result();
    }

    function getMediaSpendsForDate($user_id = false, $date = false) {
        if (!$user_id || !$date)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('spend_date', $date);
        $q = $this->db->get($this->media_spends);
        return $q->result();
    }

    function getMediaSpendsForDateRange($user_id = false, $start_date = false, $end_date = false) {
        if (!$user_id || !$start_date || !$end_date)
            return false;

        $this->db->select("sku, sum(amount) as amount");

        $this->db->where('user_id', $user_id);
        $this->db->where('spend_date >=', $start_date);
        $this->db->where('spend_date <=', $end_date);

        $this->db->group_by('sku');

        $q = $this->db->get($this->media_spends);
        return $q->result();
    }

    function getShipmentsSKUWise($user_id = false, $date = false) {

        $this->db->select(" (case when (pnl_products.sku!=''  ) then pnl_products.sku  else order_products.product_sku end) as product_sku,"
                . " order_products.product_name, "
                . "count(*) as total_orders,"
                . "pnl_products.product_cost as product_cost"
        );

        $this->db->where('orders.user_id', $user_id);

        $this->db->where("DATE_FORMAT(FROM_UNIXTIME(orders.order_date), '%Y-%m-%d')=", $date);

        $this->db->group_by('pnl_products.sku ');
        $this->db->order_by('pnl_products.sku', 'desc');



        $this->db->join('order_products', 'order_products.order_id = orders.id', "LEFT");
        $this->db->join('pnl_products', "pnl_products.product_name = order_products.product_name and pnl_products.user_id = '{$user_id}'", "LEFT");

        $q = $this->db->get('orders');

        return $q->result();
    }

    function save_cost($user_id = false, $sku = false, $cost = false) {
        if (!$user_id || !$sku)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('sku', $sku);

        $this->db->set('product_cost', $cost);

        $this->db->update($this->products);
        return true;
    }

    function create_product($save = array()) {
        if (empty($save))
            return false;

        $this->db->insert($this->products, $save);
        return $this->db->insert_id();
    }

    function deleteProducts($user_id = false) {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->delete($this->products);

        return true;
    }

}
