<?php

class Orders_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'orders';
        $this->products_table = 'order_products';
        $this->slave = $this->load->database('slave', TRUE);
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

    function fetchByUserID($limit = 50, $offset = 0, $filter = array())
    {
        $this->slave->select("orders.id,orders.user_id,orders.channel_id,orders.order_type,orders.id,orders.api_order_id,orders.order_id,orders.order_date,orders.order_amount,orders.order_payment_type,orders.customer_name,orders.customer_phone,orders.customer_email,orders.shipping_fname,orders.shipping_lname,orders.shipping_address,orders.shipping_address_2,orders.shipping_phone,orders.shipping_email,orders.shipping_city,orders.shipping_state,orders.shipping_company_name,orders.shipping_country,orders.shipping_zip,orders.package_weight,orders.fulfillment_status,orders.order_tags, 
        group_concat(order_products.product_name) as products, users.fname as user_fname, users.lname as user_lname,users.company_name,users.id as userid,users.is_franchise,users.is_rsc,users.login_role");

        if (!empty($filter['channel_id'])) {
            $this->slave->where('channel_id', $filter['channel_id']);
        }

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
            $this->slave->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->slave->where('fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['login_role'])) {
            $this->slave->where('users.login_role', $filter['login_role']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {

            $this->slave->where('users.is_franchise', 'yes');
            $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");

        }

        // if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
        //     $this->slave->where('orders.order_type', 'cargo');
        // }


        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        // if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
        //     $this->slave->where('orders.order_type', 'ecom');
        // }

        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->slave->where('orders.order_type', $filter['order_type']);
        }



        $this->slave->limit($limit);
        $this->slave->offset($offset);
        $this->slave->order_by('order_date', 'desc');
        $this->slave->group_by('order_products.order_id');
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->slave->join('users', 'users.id = orders.user_id');
        $q = $this->slave->get($this->table);
        return $q->result();
    }

    function countByUserID($filter = array())
    {

        $this->slave->select('count(DISTINCT order_products.order_id) as total');
        if (!empty($filter['channel_id'])) {
            $this->slave->where('channel_id', $filter['channel_id']);
        }
        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }
       
        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }
       

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%'  or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['product_name'])) {
            $this->slave->like('order_products.product_name', $filter['product_name']);
        }
        if (!empty($filter['pay_method'])) {
            $this->slave->where('order_payment_type', $filter['pay_method']);
        }
        if (!empty($filter['start_date'])) {
            $this->slave->where("order_date >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->slave->where("order_date <= '" . $filter['end_date'] . "'");
        }
        if (!empty($filter['fulfillment'])) {
            $this->slave->where('fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {

            $this->slave->where('users.is_franchise', 'yes');
            $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");
        }

        // if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
        //     $this->slave->where('orders.order_type', 'cargo');
            
        // }
        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        // if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
        //     $this->slave->where('orders.order_type', 'ecom');
        // }
        if (!empty($filter['order_type']) && in_array($filter['order_type'],['cargo', 'ecom'])) {
            $this->slave->where('orders.order_type', $filter['order_type']);
        }
       
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->slave->join('users', 'users.id = orders.user_id');
        $q = $this->slave->get($this->table);
         //echo $this->slave->last_query();die;
        return $q->row()->total;
    }


    function countByUserIDStatusGrouped($filter = array())
    {  
        $this->slave->select("orders.fulfillment_Status as fulfillment_status, count(DISTINCT order_products.order_id) as total_count");

        if (!empty($filter['channel_id'])) {
            $this->slave->where('channel_id', $filter['channel_id']);
        }

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['product_name'])) {
            $this->slave->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }
        
        
        
       

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }
        if (!empty($filter['login_role'])) {
            $this->slave->where('users.login_role', $filter['login_role']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {

            $this->slave->where('users.is_franchise', 'yes');
            $this->slave->where("(orders.business_type != 'b2c_heavy' OR orders.business_type IS null )");

        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->slave->where('orders.order_type', 'cargo');
        }


        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->slave->where('orders.order_type', 'ecom');
        }
        //pr($filter,1);
        $this->slave->group_by('orders.fulfillment_status');
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->slave->join('users', 'users.id = orders.user_id');
        $q = $this->slave->get($this->table);
       // echo $this->slave->last_query();
        //die();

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

    function getOrderProductsGrouped($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->select('group_concat(product_name) as product_name, count(*) as total');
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

    
    function get_allDetails($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('user_logs.*,users.fname,users.lname,users.company_name');
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("user_logs.created_at >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("user_logs.created_at <= '" . $filter['end_date'] . "'");
        }
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('user_logs.created_at', 'desc');
        $this->db->join('users', 'users.id = user_logs.user_id', 'LEFT');
        $q = $this->db->get('user_logs');

        return $q->result();
    }

    function get_logDetails($id)
    {
        $this->db->select('*');
        $this->db->where('id',$id);
        $q = $this->db->get('user_logs');
        return $q->row();
    }
    function countBySellerID($filter = array())
    {
        $this->db->select('count(*) as total');
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("user_logs.created_at >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("user_logs.created_at <= '" . $filter['end_date'] . "'");
        }
        $this->db->join('users', 'users.id = user_logs.user_id', 'LEFT');
        $q = $this->db->get('user_logs');
        //echo $this->db->last_query();die;
        return $q->row()->total;
    }

    function get_allPannelDetails($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('panel_log.*,users.fname,users.lname,users.company_name');
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("panel_log.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("panel_log.created <= '" . $filter['end_date'] . "'");
        }
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('panel_log.created', 'desc');
        $this->db->join('users', 'users.id = panel_log.user_id', 'LEFT');
        $q = $this->db->get('panel_log');
        
        return $q->result();
    }

    function get_pannellogDetails($id)
    {
        $this->db->select('*');
        $this->db->where('id',$id);
        $q = $this->db->get('panel_log');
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

    // b2ch below are code 
    function fetchB2chByUserID($limit = 50, $offset = 0, $filter = array())
    {  
        $this->slave->select("orders.*, group_concat(order_products.product_name) as products, users.fname as user_fname, users.lname as user_lname,users.company_name,users.id as userid,users.is_franchise,users.is_rsc");

        if (!empty($filter['channel_id'])) {
            $this->slave->where('channel_id', $filter['channel_id']);
        }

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
            $this->slave->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['fulfillment'])) {
            $this->slave->where('fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->slave->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->slave->where('orders.order_type', 'cargo');
        }


        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->slave->where('orders.order_type', 'ecom');
        }



        $this->slave->limit($limit);
        $this->slave->offset($offset);
        $this->slave->where('orders.business_type', 'b2c_heavy');
        $this->slave->order_by('order_date', 'desc');
        $this->slave->group_by('order_products.order_id');
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'inner');
        $this->slave->join('users', 'users.id = orders.user_id');
        $q = $this->slave->get($this->table);
       //echo $this->db->last_query();die;
        return $q->result();
    }

    function countB2chByUserID($filter = array())
    {
       
        $this->slave->select('count(DISTINCT order_products.order_id) as total');
        if (!empty($filter['channel_id'])) {
            $this->slave->where('channel_id', $filter['channel_id']);
        }
        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }
       
        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }
       

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%'  or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['product_name'])) {
            $this->slave->like('order_products.product_name', $filter['product_name']);
        }
        if (!empty($filter['pay_method'])) {
            $this->slave->where('order_payment_type', $filter['pay_method']);
        }
        if (!empty($filter['start_date'])) {
            $this->slave->where("order_date >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->slave->where("order_date <= '" . $filter['end_date'] . "'");
        }
        if (!empty($filter['fulfillment'])) {
            $this->slave->where('fulfillment_status', $filter['fulfillment']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->slave->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->slave->where('orders.order_type', 'cargo');
            
        }
        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->slave->where('orders.order_type', 'ecom');
        }


        $this->slave->where('orders.business_type', 'b2c_heavy');
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->slave->join('users', 'users.id = orders.user_id');
        $q = $this->slave->get($this->table);
        return $q->row()->total;
    }

    function countB2chByUserIDStatusGrouped($filter = array())
    {  
        $this->slave->select("orders.fulfillment_Status as fulfillment_status, count(DISTINCT order_products.order_id) as total_count");

        if (!empty($filter['channel_id'])) {
            $this->slave->where('channel_id', $filter['channel_id']);
        }

        if (!empty($filter['order_ids'])) {
            $this->slave->where_in('orders.order_id', $filter['order_ids']);
        }

        if (!empty($filter['product_name'])) {
            $this->slave->like('order_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['pay_method'])) {
            $this->slave->where('order_payment_type', $filter['pay_method']);
        }

        if (!empty($filter['start_date'])) {
            $this->slave->where("order_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("order_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->slave->where_in('users.id', $filter['seller_id']);
        }
       

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->slave->where(" (orders.customer_name like '%{$query}%' or orders.shipping_phone like '%{$query}%' or orders.shipping_address like '%{$query}%' or orders.shipping_address_2 like '%{$query}%' or orders.shipping_city  like '%{$query}%' or orders.shipping_state like '%{$query}%' or order_products.product_name like '%{$query}%' or orders.order_tags like '%{$query}%' ) ");
        }

        if (!empty($filter['account_manager_id'])) {
            $this->slave->where('users.account_manager_id', $filter['account_manager_id']);
        }
        if (!empty($filter['is_rsc'])) {
            $this->slave->where('users.is_rsc', $filter['is_rsc']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'franchise') {
            $this->slave->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'cargo') {
            $this->slave->where('orders.order_type', 'cargo');
        }


        if (!empty($filter['status']) && $filter['status'] == 'userr') {
            $this->slave->where('users.is_franchise', 'no');
        }

        if (!empty($filter['order_type']) && $filter['order_type'] == 'ecom') {
            $this->slave->where('orders.order_type', 'ecom');
        }

        $this->slave->where('orders.business_type', 'b2c_heavy');
        $this->slave->group_by('orders.fulfillment_status');
        $this->slave->join('order_products', 'order_products.order_id = orders.id', 'LEFT');
        $this->slave->join('users', 'users.id = orders.user_id');
        $q = $this->slave->get($this->table);
        return $q->result();
    }

}
