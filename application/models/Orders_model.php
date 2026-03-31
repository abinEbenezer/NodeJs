<?php

class Orders_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'orders';
        $this->products_table = 'order_products';
        $this->order_invoice_table = 'order_invoice';
        $this->cargo_sellers_table = 'cargo_sellers';
        $this->cargo_invoice = 'cargo_order_invoice';
        $this->is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->is_session_franchise= $this->session->userdata('user_info')->is_franchise ?? 'no';
    }

    function insertOrder($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();
        
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $save['child_id']=$this->is_child_account;
        }else{
            if(isset($save['channel_id']))
              $save['child_id'] = $this->getChildIdByChannelId($save['channel_id']);
        }
        //pr($save); die;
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

    function updateProduct($id = false, $save = false)
    {
        if (empty($save))
            return false;

            $this->db->where('id', $id);
            $this->db->set($save);
            $this->db->update($this->products_table);
       //     echo $this->db->last_query();die;
            return true;
    }

   

    function insertReverseorders($save)
    {
        if (empty($save))
            return false;
        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function insertreverseProduct($save_product = false)
    {
        $this->db->insert($this->products_table, $save_product);
        return true;
    }

    function insert_reverse_Product_bulk($products = false)
    {
        $this->db->insert($this->products_table, $products);
        return true;
    }

    function deleteOrderProduct($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('order_id', $id);
        $this->db->delete($this->products_table);

        return true;
    }

    function delete_product($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->delete($this->products_table);

        return true;
    }

    function getByChannelOrderID($channel = false, $api_order_id = false)
    {
        if (!$channel || !$api_order_id)
            return false;

        $this->db->where('channel_id', $channel);
        $this->db->where('api_order_id', $api_order_id);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getLastOrder($channel = false)
    {
        if (!$channel)
            return false;

        $this->db->where('channel_id', $channel);
        $this->db->limit(1);
        $this->db->order_by('order_date', 'desc');
        $q = $this->db->get($this->table);
        return $q->row();
    }
  
    function fetchByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.*, group_concat(order_products.product_name) as products, group_concat(order_products.product_sku) as products_sku, user_channels.channel_name as channel_name, orders.applied_tags as order_applied_tags, order_products.product_weight_unit	as weight_unit");

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_tags'])) {
           // $this->db->where_in('orders.channel_tags', $filter['channel_tags']);
            $this->db->where(" (find_in_set('{$filter['channel_tags']}', order_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('orders.fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['user_filters_query'])) {
            $this->db->where($filter['user_filters_query']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('orders.user_id', $user_id);

        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }

        // if(!empty($this->is_session_franchise) && strtolower($this->is_session_franchise) =='yes'){
        //     $this->db->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }

        $this->db->order_by('order_date', 'desc');

        $this->db->group_by('order_products.order_id');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($user_id = false, $filter = array())
    {
        
        if (!$user_id)
            return false;

        $this->db->select('count(DISTINCT order_products.order_id) as total');

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_tags'])) {
            $this->db->where(" (find_in_set('{$filter['channel_tags']}', order_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%'  or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['user_filters_query'])) {
            $this->db->where($filter['user_filters_query']);
        }

        $this->db->where('orders.user_id', $user_id);

        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }

        // if(!empty($this->is_session_franchise) && strtolower($this->is_session_franchise) =='yes'){
        //     $this->db->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }
        //$this->db->group_by('order_products.order_id');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function countByUserIDStatusGrouped($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.fulfillment_Status as fulfillment_status, count(DISTINCT order_products.order_id) as total_count ");

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_tags'])) {
            $this->db->where(" (find_in_set('{$filter['channel_tags']}', order_tags))");
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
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

        $this->db->where('orders.user_id', $user_id);

        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }

        // if(!empty($this->is_session_franchise) && strtolower($this->is_session_franchise) =='yes'){
        //     $this->db->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        // }
        
        $this->db->group_by('orders.fulfillment_status');
        $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }


    function exportByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.*, order_products.product_name, order_products.product_qty, order_products.product_price, order_products.product_sku  ");

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('orders.fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['user_filters_query'])) {
            $this->db->where($filter['user_filters_query']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('orders.user_id', $user_id);
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }
        $this->db->order_by('order_date', 'desc');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);

        return $q->result();
    }

    function updateFulfillmentStatus($order_id = false, $status = false)
    {
        if (!$order_id || !$status)
            return false;

        $this->db->where('id', $order_id);
        $this->db->set('fulfillment_status', $status);
        $this->db->update($this->table);
        return true;
    }

    function update($order_id = false, $save = array())
    {
        if (!$order_id || empty($save))
            return false;

        $save['modified'] = time();

        $this->db->where('id', $order_id);
        $this->db->set($save);
        $this->db->update($this->table);
        return true;
    }

    function updatereverseorder($order_id = false, $save = array())
    {
        if (!$order_id || empty($save))
            return false;

        $save['modified'] = time();

        $this->db->where('id', $order_id);
        $this->db->set($save);
        $this->db->update($this->table);
        return true;
    }

    function updatereverseproduct($order_id = false, $save = array())
    {
        if (!$order_id || empty($save))
            return false;
        $this->db->where('order_id', $order_id);
        $this->db->set($save);
        $this->db->update($this->products_table);
        return true;
    }

    function getOrderProductsGrouped($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select('group_concat(id) as order_product_id,group_concat(product_name) as product_name, group_concat(product_sku) as product_sku, count(*) as total');
        $this->db->where('order_id', $order_id);
        $this->db->limit(1);
        $this->db->group_by('order_id');
        $q = $this->db->get($this->products_table);
        return $q->row();
    }

    function getOrderProducts($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->products_table);
        return $q->result();
    }

    function getOrderreverseProducts($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->products_table);
        return $q->row();
    }

    function getOrderProductsById($order_id = false, $id = false)
    {
        if (!$order_id)
            return false;

        if($id != '') { $this->db->where('id', $id); }
        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->products_table);
        return $q->result();
    }

    function getCargoOrderProducts($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select("order_products.*, order_mps.awb_number, order_mps.mps_number as awb_number");

        $this->db->where('order_products.order_id', $order_id);

        $this->db->join('order_mps', 'order_mps.order_product_id = order_products.id', 'left');

        // $this->db->group_by('order_products.id');

        $q = $this->db->get($this->products_table);
        return $q->result();
    }

    function getBulkOrderProducts($order_ids = false)
    {
        if (empty($order_ids))
            return false;

        $this->db->where_in('order_id', $order_ids);
        $q = $this->db->get($this->products_table);
        return $q->result();
    }

    function fetchAPIOrders($filter = array())
    {
        $this->db->select("orders.*, group_concat(order_products.product_name) as products, group_concat(order_products.product_sku)  as products_sku, user_channels.channel_name as channel_name, orders.applied_tags as order_applied_tags");

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }
        if (!empty($filter['channel_id'])) {
            $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }
        if (!empty($filter['customer_ids'])) {
            $this->db->where_in('orders.customer_id', $filter['customer_ids']);
        }

        if (!empty($filter['id'])) {
            $this->db->where('orders.id', $filter['id']);
        }
        if (!empty($filter['ids'])) {
            $this->db->where_in('orders.id', $filter['ids']);
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('orders.fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['limit'])) {
            $this->db->limit($filter['limit']);
        }

        if (!empty($filter['offset'])) {
            $this->db->offset($filter['offset']);
        }

        if (!empty($filter['user_id'])) {
            $this->db->where('orders.user_id', $filter['user_id']);
        }
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }
        if (!empty($filter['order_by'])) {
            $this->db->order_by($filter['order_by'], (!empty($filter['order_dir']) ? $filter['order_dir'] : 'DESC'));
        }

        $this->db->group_by('order_products.order_id');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function fetchAPIOrdersCount($filter = array())
    {

        $this->db->select("orders.id");
        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }
        if (!empty($filter['channel_id'])) {
            $this->db->where('orders.channel_id', $filter['channel_id']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }
        if (!empty($filter['customer_ids'])) {
            $this->db->where_in('orders.customer_id', $filter['customer_ids']);
        }
        if (!empty($filter['id'])) {
            $this->db->where('orders.id', $filter['id']);
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('orders.fulfillment_status', $filter['fulfillment']);
        }

        // if (!empty($filter['limit'])) {
        //     $this->db->limit($filter['limit']);
        // }

        // if (!empty($filter['offset'])) {
        //     $this->db->offset($filter['offset']);
        // }

        if (!empty($filter['user_id'])) {
            $this->db->where('orders.user_id', $filter['user_id']);
        }
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }

        if (!empty($filter['order_by'])) {
            $this->db->order_by($filter['order_by'], (!empty($filter['order_dir']) ? $filter['order_dir'] : 'DESC'));
        }

        $q = $this->db->get($this->table);
        return count($q->result());
    }


    function getAllTags($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("group_concat(applied_tags) as applied_tags");
        $this->db->where('user_id', $user_id);
        $this->db->where('applied_tags !=', '');
        $this->db->where('modified >', strtotime('-1 month'));
        $this->db->order_by('id', 'desc');

        return $this->db->get($this->table)->row();
    }

    function getByUserOrderID($user_id = false, $order_id = false)
    {
        if (!$user_id || !$order_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('order_id', $order_id);
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }
        $this->db->limit(1);
        $this->db->order_by('id', 'desc');

        return $this->db->get($this->table)->row();
    }

    function getCargoSeller($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->cargo_sellers_table);        
        return $q->result();
    }

    function insertCargoSeller($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->cargo_sellers_table, $save);
        return $this->db->insert_id();
    }

    function updateCargoSeller($order_id = false, $save = array())
    {
        if (!$order_id || empty($save))
            return false;

        $save['modified'] = time();

        $this->db->where('order_id', $order_id);
        $this->db->set($save);
        $this->db->update($this->cargo_sellers_table);
        return true;
    }

    function insertInvoice($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();
        $this->db->insert($this->cargo_invoice, $save);
        return $this->db->insert_id();
    }


    function updateInvoice($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $save['modified'] = time();

        $this->db->where('id', $id);
        $this->db->set($save);
        $this->db->update($this->cargo_invoice);
        return true;
    }


    function updateEbnExpiryDate($id = false, $ebill_expiry_date = false)
    {
        if (!$id || empty($ebill_expiry_date))
            return false;
        $this->db->where('id', $id);
        $this->db->set('ebill_expiry_date',$ebill_expiry_date);
        $this->db->update($this->cargo_invoice);
        return true;
    }
 

    function deleteOrderInvoice($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('order_id', $id);
        $this->db->delete($this->cargo_invoice);

        return true;
    }

    function getOrderInvoice($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->cargo_invoice);
        return $q->result();
    }

    function getOrderInvoiceDate($user_id = false, $shippingId = false)
    {
        $this->db->select("invoice_number, created");    
        $this->db->where('user_id', $user_id);
        $this->db->where('shipping_id', $shippingId);
        $this->db->limit(1);
        return $this->db->get($this->order_invoice_table)->row();
    }

    function createOrderInvoiceDate($user_id = false, $shippingId = false)
    {
        if (!$user_id && !$shippingId)
            return false;
        
        $getorderDate = $this->getOrderInvoiceDate($user_id, $shippingId);   
       
        if(empty($getorderDate)){
            $inv_no = time();
            $save['user_id'] = $user_id;
            $save['shipping_id'] = $shippingId;
            $save['invoice_number'] = "INV-".$inv_no;
            $save['created'] = $inv_no;
            $this->db->insert($this->order_invoice_table, $save);
            $getorderDate = $this->getOrderInvoiceDate($user_id, $shippingId);
        }
        return $getorderDate;
    }

    function createOrderInvoiceDatee($user_id = false, $shippingId = false, $order_id = false, $created = false)
    {
        if (!$user_id && !$shippingId)
            return false;
        
        $getorderDate = $this->getOrderInvoiceDate($user_id, $shippingId);   
       
        if(empty($getorderDate)){
           // $inv_no = $order_id."-".$created;
            $save['user_id'] = $user_id;
            $save['shipping_id'] = $shippingId;
            //$save['invoice_number'] = "INV-".$inv_no;
            $save['invoice_number'] = "";
            $save['created'] = time();
            $this->db->insert($this->order_invoice_table, $save);
            $invoice_id = $this->db->insert_id();
            if(!empty($invoice_id))
            {
                $save1['invoice_number'] = "INV-".$invoice_id;
                $this->db->where('id', $invoice_id);
                $this->db->set($save1);
                $this->db->update($this->order_invoice_table);
            

            }

            $getorderDate = $this->getOrderInvoiceDate($user_id, $shippingId);
        }
        return $getorderDate;
    }

    function getOrderProductsWith($product_name = false,$user_id = false,$field=false)
    {
        if (!$user_id && !$product_name && !$field)
            return false;

        $this->db->select("product_details.length,product_details.breadth,product_details.height,product_details.weight,product_details.igst,product_details.hsn_code,product_details.igst");
        $this->db->where('product_details.'.$field.'', $product_name);
        $this->db->where('product_details.user_id', $user_id);
        $this->db->limit(1);
        $q = $this->db->get('product_details');
        return $q->row();
    }

    function getOrdercategories()
    {
        $this->db->select("orders_categories.id,orders_categories.categories_name,");
        $this->db->where('orders_categories.status', '0');
        $q = $this->db->get('orders_categories');
        return $q->result();
    }

    function getb2cSeller($order_id = false)
    {
        if (!$order_id)
            return false;
        $this->db->where('order_id', $order_id);
        $q = $this->db->get($this->b2c_sellers_table);
        return $q->result();
    }

    function getHubName($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->limit(1);
        $q = $this->db->get('cargo_pincodes');
        return $q->row();
    }

    function getByID_orders ($id=false){
        $this->db->select("order_shipping.*, orders.customer_id, orders.id as od_id, orders.package_weight, orders.order_payment_type");
        $this->db->where('order_shipping.id', $id);
        $this->db->where('orders.customer_id !=', '');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
      
        $q = $this->db->get('order_shipping');
        return $q->row();
    }

    function getByID_orders_cargo ($id=false){
        $this->db->select("order_shipping.*");
        $this->db->where('order_shipping.order_id', $id);
        
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
      
        $q = $this->db->get('order_shipping');
        return $q->row();

    }

    function getfranchies($origin=false)
    {
        $this->db->select("franchise_pincodes.pincode, franchise_pincodes.city, franchise_pincodes.state_code, franchise_pincodes.cod, franchise_pincodes.prepaid, franchise_pincodes.pickup");
        $this->db->where(" (franchise_pincodes.cod = 'Y' or franchise_pincodes.prepaid = 'Y' or franchise_pincodes.pickup = 'Y' ) ");
       
        $this->db->where('franchise_pincodes.pincode',$origin);
        $this->db->order_by('franchise_pincodes.pincode', 'asc');
        $this->db->group_by('franchise_pincodes.pincode');
        $q = $this->db->get('franchise_pincodes');
        return $q->result();
    }

    function getCargoOrders()
    {
        $this->db->select('group_concat(DISTINCT orders.id) as ids');
        $this->db->where('orders.order_type', 'cargo');
        $this->db->where('orders.is_migrated', '0');
        /*$this->db->where('orders.fulfillment_status', 'new');
        $this->db->where('orders.shipment_id', '0');*/
        $this->db->join('order_shipping', 'orders.id = order_shipping.order_id');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getNotShippedCargoOrders()
    {
        $this->db->select('group_concat(DISTINCT orders.id) as ids');
        $this->db->where('orders.order_type', 'cargo');
        $this->db->where('orders.is_migrated', '0');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getInvoiceDetailsByOrderID($order_id, $order_type)
    {
        if (!$order_id)
            return false;
        $this->db->where('order_type', $order_type);
        $this->db->where('order_id', $order_id);
        $q = $this->db->get('cargo_order_invoice');
       // echo $this->db->last_query();die;
       return $q->row();
    }

    function getInvoiceDetailsByOrder($order_id)
    {
        if (!$order_id)
            return false;
        $this->db->where('order_id', $order_id);
        $q = $this->db->get('cargo_order_invoice');
       // echo $this->db->last_query();die;
       //return $q->row();
       return $q->result();
    }


    function getByOrderID($order_id = false)
    {

        if (!$order_id)
            return false;

        $this->db->where('order_id', $order_id);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }
    function getByUserOrderID_orderid($user_id = false, $order_id = false)
    {
        if (!$user_id || !$order_id)
            return false;
            $this->db->select("id ,user_id,order_id as order_number");
        $this->db->where('user_id', $user_id);
        $this->db->where('order_id', $order_id);
        $this->db->limit(1);
        $this->db->order_by('id', 'desc');
        return $this->db->get($this->table)->row();
    }

    function GetWareHouseIdByCusId($consigner_id = false){

        if (!$consigner_id)
            return false;

        $this->db->select("id ,warehouse_id");
        $this->db->where('id', $consigner_id);
        $this->db->limit(1);
        return $this->db->get('customer_user')->row();

    }

    function updateChildIdShipping($order_id = false, $child_id = false){
        if (!$order_id || !$child_id)
          return false;

        $this->db->where('order_id', $order_id);
        $this->db->set('child_id', $child_id);
        $this->db->update('order_shipping');
        return true;
    }

    function getChildIdByChannelId($channel_id = false){

        if (!$channel_id)
            return false;

        $this->db->select("id ,channel_child_id");
        $this->db->where('id', $channel_id);
        $this->db->limit(1);
        return $this->db->get('user_channels')->row()->channel_child_id;

    }

    function getdetailsbyID($order_id)
    {
        if (!$order_id)
            return false;
        $this->db->select("orders.id ,orders.discount as db_discount,orders.order_amount");
        $this->db->where('orders.id', $order_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function checkShopifyOrderExist($api_order_id, $channel_id)
    {
        if (!$api_order_id)
            return false;
        $this->db->select("id");
        $this->db->where('api_order_id', $api_order_id);
        $this->db->where('channel_id', $channel_id);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    // b2ch get group ids
    function getB2chGroupId(){
        $this->db->select("id ,group_id");
        $this->db->where('used', 0);
        $this->db->limit(1);
        return $this->db->get('b2ch_group_ids')->row();

    }

    function getOrderProductIds($product_id = false)
    {
        if (!$product_id)
            return false;

        $this->db->where('id', $product_id);
        $q = $this->db->get($this->products_table);
        return $q->result();
    }

    function updateB2chGroupId($group_id = false){

        if (empty($group_id))
            return false;

        $save =  array('used' => 1);
        $this->db->where('group_id', $group_id);
        $this->db->set($save);
        $this->db->update('b2ch_group_ids');
   //     echo $this->db->last_query();die;
        return true;

    }

    ///////////////////// b2ch listing page //////////////////////////////

    function fetchB2chByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.*, group_concat(order_products.product_name) as products, group_concat(order_products.product_sku) as products_sku, user_channels.channel_name as channel_name, orders.applied_tags as order_applied_tags, order_products.product_weight_unit	as weight_unit	");

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_tags'])) {
           // $this->db->where_in('orders.channel_tags', $filter['channel_tags']);
            $this->db->where(" (find_in_set('{$filter['channel_tags']}', order_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('orders.fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['user_filters_query'])) {
            $this->db->where($filter['user_filters_query']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('orders.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }

        $this->db->order_by('order_date', 'desc');

        $this->db->group_by('order_products.order_id');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function b2chCountByUserID($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('count(DISTINCT order_products.order_id) as total');

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_tags'])) {
            $this->db->where(" (find_in_set('{$filter['channel_tags']}', order_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%'  or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['user_filters_query'])) {
            $this->db->where($filter['user_filters_query']);
        }

        $this->db->where('orders.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }
        //$this->db->group_by('order_products.order_id');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    
    function b2chexportByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.*, order_products.product_name, order_products.product_qty, order_products.product_price, order_products.product_sku  ");

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->db->where('orders.fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['user_filters_query'])) {
            $this->db->where($filter['user_filters_query']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('orders.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');
        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }
        $this->db->order_by('order_date', 'desc');

        $this->db->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);

        return $q->result();
    }

    function countB2chByUserIDStatusGrouped($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("orders.fulfillment_Status as fulfillment_status, count(DISTINCT order_products.order_id) as total_count ");

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
        }

        if (!empty($filter['order_type'])) {
            $this->db->where_in('orders.order_type', $filter['order_type']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_tags'])) {
            $this->db->where(" (find_in_set('{$filter['channel_tags']}', order_tags))");
        }

        if (!empty($filter['order_ids'])) {
            $this->db->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['pay_method'])) {
            $this->db->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['channel_id'])) {
            if ($filter['channel_id'] == 'custom')
                $this->db->where(" (orders.channel_id is NULL or orders.channel_id not in (select id from user_channels where user_id = '{$user_id}')) ");
            else
                $this->db->where('user_channels.id', $filter['channel_id']);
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

        $this->db->where('orders.user_id', $user_id);
        $this->db->where('orders.business_type', 'b2c_heavy');

        if($this->is_child_account > 0 && strtolower($this->is_session_franchise) =='yes'){
            $this->db->where('orders.child_id', $this->is_child_account);
        }
        $this->db->group_by('orders.fulfillment_status');
        $this->db->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->db->join('user_channels', 'user_channels.id = orders.channel_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getB2chOrderProducts($order_id = false,$parent_awb_number = false)
    {  
        if (!$order_id)
            return false;

        $this->db->select("order_products.*,order_shipping.id as shipping_id,order_shipping.awb_number,order_shipping.parent_awb_number,order_shipping.total_fees,order_shipping.updated_charges,order_shipping.ship_status");

        $this->db->where('order_products.order_id', $order_id);
        $this->db->where('order_shipping.parent_awb_number',$parent_awb_number);
       // $this->db->group_by('order_shipping.parent_awb_number');
        $this->db->join('order_shipping', 'order_shipping.order_product_id = order_products.id', 'LEFT');

        $q = $this->db->get($this->products_table);

        //parent_awb_number

        return $q->result();
    }

    
    function getB2chProductDetails($id = false)
    {  
        if (!$id)
            return false;

        $this->db->select("order_products.*, order_shipping.awb_number as awb_number");
        $this->db->where('order_products.id', $id);
        $this->db->join('order_shipping', 'order_shipping.order_product_id = order_products.id');
        $q = $this->db->get($this->products_table);
 
    // print_r($this->db->last_query());    
    // die;
        return $q->result();
    }

    function getShippedByParentIds($parent_ids = false)
    {  
        if (!$parent_ids)
            return false;


        $this->db->select("group_concat(order_shipping.id) as shipping_id");

        $this->db->where_in('parent_awb_number', $parent_ids);
        $q = $this->db->get('order_shipping');
//         print_r($this->db->last_query());    
// die;
        return $q->result();
    }


    function getB2chHubName($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->limit(1);
        $q = $this->db->get('cargo_pincodes');
        return $q->row();
    }

    function getB2chProductDetailsIn($id = array())
    {
        if (!$id)
            return false;

        $this->db->select("order_products.*, order_shipping.awb_number as awb_number");
        $this->db->where_in('order_products.id', $id);
        $this->db->join('order_shipping', 'order_shipping.order_product_id = order_products.id');
        $q = $this->db->get($this->products_table);
 
        // print_r($this->db->last_query());    
        // die;
        return $q->result();
    }

    function getShippedByParentProductIds($parent_ids = false)
    {  
        if (!$parent_ids)
            return false;


        $this->db->select("group_concat(order_shipping.order_product_id) as order_product_id");

        $this->db->where_in('parent_awb_number', $parent_ids);
        $q = $this->db->get('order_shipping');
//         print_r($this->db->last_query());    
// die;
        return $q->result();
    }


    function getPickupDataComma()
    {
        // $this->db->where('created > 1659292200');
        // $this->db->where('created <= 1667200000');
        $this->db->where('is_process = 0');
        $this->db->where('shipment_ids IS NOT NULL');
        $this->db->limit(10000);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get('pickups');
        return $q->result();
    }

    function insertPickupData($data = array()){
        if (!$data)
            return false;

        $this->db->insert_batch('pickup_data', $data);
        return true;
    }

    function getOrderShipping($id)
     {
         if (!$id)
             return false;
 
         $this->db->where('order_id', $id);
         $q = $this->db->get('order_shipping');
         return $q->row();
     }
    // function getCargoOrderProductsMpsCount($order_id=false)
    // {
    //     if (!$order_id)
    //         return false;

    //     $this->db->select("count(*) as total");

    //     $this->db->where('order_mps.order_id', $order_id);
    //     $q = $this->db->get('order_mps');
    //     return $q->row()->total;
    // }

}   