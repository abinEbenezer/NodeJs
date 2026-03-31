<?php

class Checkouts_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'checkouts';
        $this->products_table = 'checkout_products';
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updateByCheckoutID($checkout_id = false, $save = array())
    {
        if (!$checkout_id || empty($save))
            return false;

        $save['modified'] = time();

        $this->db->where('checkout_id', $checkout_id);
        $this->db->update($this->table, $save);
        return true;
    }

    function update($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $save['modified'] = time();

        $this->db->where('id', $id);
        $this->db->update($this->table, $save);
        return true;
    }

    function fetchByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select("checkouts.*, group_concat(checkout_products.product_name) as products, group_concat(checkout_products.product_sku)  as products_sku,");

        if (!empty($filter['channel_id'])) {
            $this->db->where('channel_id', $filter['channel_id']);
        }



        if (!empty($filter['completed'])) {
            if ($filter['completed'] == 'yes')
                $this->db->where('completed', '1');
            if ($filter['completed'] == 'no')
                $this->db->where('completed', '0');
        }


        if (!empty($filter['start_date'])) {
            $this->db->where('checkout_created >', $filter['start_date']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['channel_id'])) {
            $this->db->where('channel_id', $filter['channel_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('checkout_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (checkouts.shipping_fname like '{$query}%' or checkouts.shipping_lname like '{$query}%' or checkouts.shipping_phone like '{$query}%' or checkouts.shipping_address like '{$query}%' or checkouts.shipping_address_2 like '{$query}%' or checkouts.shipping_city  like '{$query}%' or checkouts.shipping_state like '{$query}%') ");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where('checkout_created <', $filter['end_date']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('user_id', $user_id);
        $this->db->order_by('checkout_created', 'desc');

        $this->db->group_by('checkouts.id');

        $this->db->join('checkout_products', 'checkout_products.checkout_id = checkouts.id', 'left');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('count(DISTINCT checkouts.id) as total');

        if (!empty($filter['channel_id'])) {
            $this->db->where('channel_id', $filter['channel_id']);
        }



        if (!empty($filter['completed'])) {
            if ($filter['completed'] == 'yes')
                $this->db->where('completed', '1');
            if ($filter['completed'] == 'no')
                $this->db->where('completed', '0');
        }


        if (!empty($filter['start_date'])) {
            $this->db->where('checkout_created >', $filter['start_date']);
        }

        if (!empty($filter['tags'])) {
            $this->db->where(" (find_in_set('{$filter['tags']}', applied_tags))");
        }

        if (!empty($filter['search_query'])) {
            $query = $filter['search_query'];
            $this->db->where(" (checkouts.shipping_fname like '{$query}%' or checkouts.shipping_lname like '{$query}%' or checkouts.shipping_phone like '{$query}%' or checkouts.shipping_address like '{$query}%' or checkouts.shipping_address_2 like '{$query}%' or checkouts.shipping_city  like '{$query}%' or checkouts.shipping_state like '{$query}%') ");
        }

        if (!empty($filter['channel_id'])) {
            $this->db->where('channel_id', $filter['channel_id']);
        }

        if (!empty($filter['product_name'])) {
            $this->db->like('checkout_products.product_name', $filter['product_name']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where('checkout_created <', $filter['end_date']);
        }

        $this->db->where('user_id', $user_id);

        $this->db->join('checkout_products', 'checkout_products.checkout_id = checkouts.id', 'left');

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function get_existing_checkouts($channel_id = false, $ids = array())
    {
        if (!$channel_id || empty($ids))
            return false;

        $this->db->where('channel_id', $channel_id);
        $this->db->where_in('checkout_id', $ids);

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getChannelCheckoutID($channel_id = false, $id = false)
    {
        if (!$channel_id || !$id)
            return false;

        $this->db->where('channel_id', $channel_id);
        $this->db->where('checkout_id', $id);

        $q = $this->db->get($this->table);
        return $q->row();
    }

    function channelsToFetchAbandoned()
    {
        return $this->db->get_where('user_channels', array('abandoned_checkouts' => '1'))->result();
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

    function insertProduct($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert($this->products_table, $save);
        return $this->db->insert_id();
    }

    function deleteCheckoutProduct($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('checkout_id', $id);
        $this->db->delete($this->products_table);

        return true;
    }

    function getCheckoutProducts($order_id = false)
    {
        if (!$order_id)
            return false;

        $this->db->where('checkout_id', $order_id);
        $q = $this->db->get($this->products_table);
        return $q->result();
    }
}
