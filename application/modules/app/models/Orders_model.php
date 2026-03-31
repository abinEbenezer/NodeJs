<?php

class Orders_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'orders';
        $this->products_table = 'order_products';
        $this->order_invoice_table = 'order_invoice';
    }


    function countByUserIDStatusGrouped($user_id = false, $start_date = false, $end_date = false)
    {

        if (!$user_id && !$start_date && !$end_date)
            return false;

        $this->db->select("orders.fulfillment_Status as fulfillment_status, sum(orders.order_amount) as order_amount, count(DISTINCT orders.id) as total_count");

        if (!empty($start_date)){
            $this->db->where("order_date >= '" .$start_date ."'");
        }

        if (!empty($end_date)) {
            $this->db->where("order_date <= '" . $end_date . "'");
        }

        $this->db->where('orders.user_id', $user_id);
        $this->db->group_by('orders.fulfillment_status');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function dashboardOrder($user_id = false, $start_date = false, $end_date = false)
    {
        if (!$user_id)
            return false;
        $this->db->select("count(*) as total,FROM_UNIXTIME(created,'%Y-%m-%d') as date");
        $this->db->where('orders.created >= ', $start_date);
        $this->db->where('orders.created <= ', $end_date);
        $this->db->where('orders.user_id', $user_id);
        $this->db->group_by("FROM_UNIXTIME(orders.created,'%Y-%m-%d')");
        $this->db->order_by('orders.created', 'desc');
        $q = $this->db->get($this->table );
        return $q->result();
    }

    function fetchByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;
        $this->db->start_cache(); // by sahil
        $this->db->select("orders.id ,orders.user_id,orders.channel_id,orders.order_id as order_number,orders.order_amount,orders.order_payment_type,orders.package_weight,orders.fulfillment_status as order_status, group_concat(order_products.product_name) as products, group_concat(order_products.product_sku)  as products_sku, user_channels.channel_name as channel_name");
        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }
        if (!empty($filter['order_id'])) {
            $this->db->where('orders.order_id', $filter['order_id']);
        }
        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }
        if (!empty($filter['pay_method'])) {
            $this->db->where('LOWER(order_payment_type)', $filter['pay_method']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }
        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }
        if (!empty($filter['order_status'])) {
            $this->db->where('LOWER(orders.fulfillment_status)', $filter['order_status']);
        }
        $this->db->where('orders.user_id', $user_id);
    
        $this->db->group_by('order_products.order_id');
        $this->db->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');
        $this->db->stop_cache();
        $count = $this->db->count_all_results($this->table);
        
        $this->db->order_by('order_date', 'desc');
        $this->db->limit($limit); // move here by sahil
        $this->db->offset($offset);// move here by sahil
        $q = $this->db->get($this->table)->result();// by sahil
        $this->db->flush_cache();// by sahil
        $return['totalRecords'] = $count;// by sahil
        $return['data'] = $q;// by sahil
        return (object) $return;// by sahil
    }

    function getByUserOrderID($user_id = false, $order_id = false)
    {
        if (!$user_id || !$order_id)
            return false;
            $this->db->select("id ,user_id,order_id as order_number,order_date,order_amount,order_payment_type,package_weight,shipping_fname,shipping_lname,shipping_address,shipping_address_2,shipping_phone,shipping_city,shipping_state,shipping_company_name,shipping_country,shipping_zip,package_weight,package_length,package_height,package_breadth,fulfillment_status,shipping_charges,cod_charges,discount,tax_amount,billing_fname,billing_lname,billing_company_name,billing_address,billing_address_2,billing_phone,billing_city,billing_state,billing_country,billing_zip,billing_gst_number");
        $this->db->where('user_id', $user_id);
        $this->db->where('id', $order_id);
        $this->db->limit(1);
        $this->db->order_by('id', 'desc');
        return $this->db->get($this->table)->row();
    }
    function getOrderProducts($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->products_table);
        return $q->result();
    }

    function insertOrder($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function insertProduct($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert($this->products_table, $save);
        return $this->db->insert_id();
    }
}
