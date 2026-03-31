<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Checkouts extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('apps/checkouts_lib');
    }

    function index()
    {
        $this->all();
    }

    function settings()
    {
        $this->userHasAccess('apps');

        $this->load->library('channels_lib');
        $stores = $this->channels_lib->getChannelsByChannelName($this->user->account_id, array('shopify', 'kwikfunnels'));

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'stores[]',
                'label' => 'Stores',
                'rules' => 'trim'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $post_stores = $this->input->post('stores');
            if (empty($post_stores))
                $post_stores = array();


            foreach ($stores as $store) {
                if (in_array($store->id, $post_stores)) {
                    //checked
                    $this->checkouts_lib->enableAbandonedChackout($store->id);
                    do_action('channels.fetchAbandoned', $store->id);
                } else {
                    //unchecked
                    $this->checkouts_lib->disableAbandonedChackout($store->id);
                }
            }

            $stores = $this->channels_lib->getChannelsByChannelName($this->user->account_id, array('shopify', 'kwikfunnels'));
            $this->data['success'] = 'Settings Saved';
        } else {
            $this->data['error'] = strip_tags(validation_errors());
        }


        $this->data['stores'] = $stores;
        $this->layout('apps/checkouts/settings');
    }

    function all($page = 1)
    {
        $this->userHasAccess('abandoned_checkouts');

        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['pay_method'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['completed'])) {
            $apply_filters['completed'] = $filter['completed'];
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);


        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);


        $total_row = $this->checkouts_lib->countByUserID($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('apps/checkouts/all'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;

        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $this->data['filter'] = $filter;

        $orders = $this->checkouts_lib->fetchByUserID($this->user->account_id, $limit, $offset, $apply_filters);
        $this->data['orders'] = $orders;


        $this->load->library('channels_lib');
        $stores = $this->channels_lib->getChannelsByChannelName($this->user->account_id, array('shopify', 'kwikfunnels'));

        //check ivr is enabled
        $ivr_enabled = apply_filters('ivr.abandoned_enabled', false, $this->user->account_id);

        $this->data['ivr_enabled'] = $ivr_enabled;

        $this->data['stores'] = $stores;
        $this->layout('apps/checkouts/index');
    }

    function exportCSV()
    {
        $this->userHasAccess('abandoned_checkouts');

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['pay_method'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }


        if (!empty($filter['completed'])) {
            $apply_filters['completed'] = $filter['completed'];
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);


        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);


        $this->data['filter'] = $filter;
        $orders = $this->checkouts_lib->fetchByUserID($this->user->account_id, 10000, 0, $apply_filters);

        $this->load->library('channels_lib');
        $stores = $this->channels_lib->getChannelsByChannelName($this->user->account_id, array('shopify', 'kwikfunnels'));

        $user_channels = array();
        if (!empty($stores)) {
            foreach ($stores as $channel) {
                $user_channels[$channel->id] = $channel->channel_name;
            }
        }

        $filename = 'Abandoned_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Channel", "Checkout ID", "Date", "Amount", "First Name", "Last Name", "Phone", "Address 1", "Address 2", "City", "State", "Country", "Pincode", "Recovered", "Checkout URL", "Tags", "Products");
        fputcsv($file, $header);
        foreach ($orders as $order) {
            $row = array(
                array_key_exists($order->channel_id, $user_channels) ? $user_channels[$order->channel_id] : '',
                $order->checkout_id,
                date('Y-m-d', $order->checkout_created),
                $order->order_amount,
                $order->shipping_fname,
                $order->shipping_lname,
                $order->shipping_phone,
                $order->shipping_address,
                $order->shipping_address_2,
                $order->shipping_city,
                $order->shipping_state,
                $order->shipping_country,
                $order->shipping_zip,
                ($order->completed == '1') ? 'Yes' : 'No',
                $order->checkout_url,
                $order->applied_tags,
                $order->products,

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }
}
