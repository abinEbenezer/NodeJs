<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Orders_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->library('quickkyc_lib');
        $this->CI->load->model('orders_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->orders_model, $method)) {
            throw new Exception('Undefined method orders_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->orders_model, $method], $arguments);
    }

    function fetchOrders($channel_id = false)
    {
        if (!$channel_id)
            return false;
        //fetch channel api details for this user
        $this->CI->load->library('channels_lib');
        if (!$channel = $this->CI->channels_lib->getByID($channel_id))
            return false;

        switch ($channel->channel) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel_id
                );

                // if($channel_id == '2415'){

                //     $load_name = 'shopify_' . $channel_id;
                //     $this->CI->load->library('channels/shopifyupdated', $config, $load_name);
    
                //     $orders = $this->CI->{$load_name}->fetchUnshippedOrders();
                        
                // }else{

                    $load_name = 'shopify_' . $channel_id;
                    $this->CI->load->library('channels/shopify', $config, $load_name);
    
                    $orders = $this->CI->{$load_name}->fetchUnshippedOrders();
                // }

                break;
            case 'woocommerce':
                $config = array(
                    'channel_id' => $channel_id
                );

                $load_name = 'woocommerce_' . $channel_id;
                $this->CI->load->library('channels/woocommerce', $config, $load_name);

                $orders = $this->CI->{$load_name}->fetchUnshippedOrders();

                break;
            case 'magento2':
                $config = array(
                    'channel_id' => $channel_id
                );

                $load_name = 'magento2_' . $channel_id;
                $this->CI->load->library('channels/magento2', $config, $load_name);

                $orders = $this->CI->{$load_name}->fetchUnshippedOrders();

                break;
                
            case 'amazon':
                $config = array(
                    'channel_id' => $channel_id
                );
                $lastOrder = $this->getLastOrder($channel_id);
               
                if (!empty($lastOrder))
                    $created_after = $lastOrder->order_date;
                else
                    $created_after = false;
                
                $this->CI->load->library('channels/amazon');
                $amazon = new Amazon($config);
                $orders = $amazon->fetchUnshippedOrders($created_after);
                if (!empty($orders)) {
                    $orders =  $this->uniqueOrderAmazon($orders,$channel,$channel_id);
                }
                break;    
                    
            
            default:
                return false;
        }

        if (!empty($orders)) {
            foreach ($orders as $order) {
                $order['channel_id'] = isset($channel_id)? $channel_id : NULL;
                $order['user_id'] = isset($channel->user_id)? $channel->user_id : NULL;
                $order['fulfillment_status'] = isset($order['status'])? $order['status'] : 'new';
                unset($order['status']);
                $order_id = $this->insertOrder($order);
            }
        }
        return true;
    }

    function insertOrder($order = false, $id = false)
    {
       
        if (!$order)
            return false;
        
        $order_products = !empty($order['products']) ? $order['products'] : array();
        unset($order['products']);

        $order_id = false;
        if ($id) {
            $this->update($id, $order);
            $order_id = $id;
        } else
            $order_id = $this->CI->orders_model->insertOrder($order);

        if ($id && !empty($order_products)) {
            $this->deleteOrderProduct($id);
        }

        if (!empty($order_products)) {
            foreach ($order_products as $product) {
                $save_prod = array();
                $save_prod['order_id'] = $order_id;
                $save_prod['product_name'] = $product['product_name'];
                $save_prod['product_qty'] = $product['product_qty'];
                $save_prod['product_sku'] = $product['product_sku'];
                $save_prod['product_price'] = $product['product_price'];
                $save_prod['product_tax_per'] = !empty($product['product_tax_per']) ? $product['product_tax_per'] : '';
                $this->CI->orders_model->insertProduct($save_prod);
            }
        }
        return $order_id;
    }

    function insertimportOrder($order = false, $id = false)
    {
        
        if (!$order)
            return false;
            $order_id = $this->CI->orders_model->insertOrder($order);

        return $order_id;
    }

    function insert_reverse_Order($order = false, $id = false)
    {
        if (!$order)
            return false;

        $order_products = !empty($order['products']) ? $order['products'] : array();
        unset($order['products']);

        $order_id = false;
        if ($id) {
            $this->update($id, $order);
            $order_id = $id;
        } else
            $order_id = $this->CI->orders_model->insertOrder($order);

        if ($id && !empty($order_products)) {
            $this->deleteOrderProduct($id);
        }
        return $order_id;
    }

    function bulk_insert_reverse_Product($products)
    {
        $this->CI->orders_model->insert_reverse_Product_bulk($products);
        return true;
    }

    function insertReverseOrder($order_save = false)
    {
        if (!$order_save)
            return false;
        $order_id = $this->CI->orders_model->insertReverseorders($order_save);
        return $order_id;
    }
    
    function insertreverseProduct($save_product = false)
    {
        $this->CI->orders_model->insertReverseProduct($save_product);
        return true;
    }

    function processOrderShipment($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $essential_order = false, $dg_order = false)
    {

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2'){
            $this->error = 'Please complete your KYC in profile section.';
            return false;
        }
        
        if (!$order_id || !$courier_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);

        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->session->set_flashdata('error', 'Duplicate User -  Please contact to support team.');
           return false;
        }

        $order_products = $this->getOrderProductsGrouped($order_id);
        
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);


          //  check collectble amount 
        $this->CI->load->library('wallet_lib');
        if (!$this->CI->wallet_lib->CheckOrderAmountCollectableLessThan($order)) {
            $this->error = $this->CI->wallet_lib->getMessageCollectableLess();
            return false;
        }

        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if ($warehouse->user_id != $order->user_id) {
            $this->error = 'Warehouse not matched';
            return false;
        }

        $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, $warehouse);

        if (!$courier_id) {
            $this->error = 'No Autoship rule found';
            return false;
        }

        //check if courier is approved to user
        $this->CI->load->library('courier_lib');
        if (!$this->CI->courier_lib->isUSerApprovedToCourier($order->user_id, $courier_id)) {
            $this->error = 'Courier is inactive.';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        //check if order is serviceable by this courier
        $this->CI->load->library('pincode_lib');

        if (strtolower($order->order_payment_type) == 'reverse') {
            if (!$pincode_service = $this->CI->pincode_lib->checkReversePincodeServiceByCourier($warehouse->zip, $courier_id, $order->order_payment_type)) {
                $this->error = 'Pincode not serviceable.';
                return false;
            }

            if (!$pincode_service = $this->CI->pincode_lib->checkReversePickupServiceByCourier($order->shipping_zip, $courier_id)) {
                $this->error = 'Pickup not available.';
                return false;
            }
        } else {
            
            if (!$pincode_service = $this->CI->pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, $courier_id, $order->order_payment_type)) {
                $this->error = 'Pincode not serviceable.';
                return false;
            }

            if (!$pincode_service = $this->CI->pincode_lib->checkPickupServiceByCourier($warehouse->zip, $courier_id)) {
                $this->error = 'Pickup not available.';
                return false;
            }

        }




        if ($order->order_type == 'cargo') {
            $this->CI->load->library('cargo_shipping_lib');
            if(!$ship_id = $this->CI->cargo_shipping_lib->processCargoShipment($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id)) {
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');

                $this->error = ($this->CI->cargo_shipping_lib->get_error()) ? $this->CI->cargo_shipping_lib->get_error() : 'Unable to create cargo shipment.';
                return false;
            }
            return true;
        }

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        //do_action('order.status.booked', $order_id);

        //add shipping details to shipping table

        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $order->user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'essential_order' => $essential_order,
            'dg_order' => $dg_order,
            'order_payment_type' =>$order->order_payment_type,
            'order_total_amount' =>$order->order_amount,
            'collectable_amount' =>$order->collectable_amount
        );

        $this->CI->load->library('shipping_lib');

        $ship_id = $this->CI->shipping_lib->insert($shipping_save);

        do_action('shipping.new', $ship_id, $courier_id);

        return $ship_id;
    }

    function processOrderReverseShipment($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $essential_order = false, $dg_order = false)
    {
        if (!$order_id || !$courier_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);

        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        $order_products = $this->getOrderProductsGrouped($order_id);
        
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);

        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if ($warehouse->user_id != $order->user_id) {
            $this->error = 'Warehouse not matched';
            return false;
        }

        $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, $warehouse);

        if (!$courier_id) {
            $this->error = 'No Autoship rule found';
            return false;
        }

        //check if courier is approved to user
        $this->CI->load->library('courier_lib');
        if (!$this->CI->courier_lib->isUSerApprovedToCourier($order->user_id, $courier_id)) {
            $this->error = 'Courier is inactive.';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        //check if order is serviceable by this courier
        $this->CI->load->library('pincode_lib');

        if (strtolower($order->order_payment_type) == 'reverse') {
            if (!$pincode_service = $this->CI->pincode_lib->checkReversePincodeServiceByCourier($warehouse->zip, $courier_id, $order->order_payment_type)) {
                $this->error = 'Pincode not serviceable.';
                return false;
            }

            if (!$pincode_service = $this->CI->pincode_lib->checkReversePickupServiceByCourier($order->shipping_zip, $courier_id)) {
                $this->error = 'Pickup not available.';
                return false;
            }
        } else {
            if (!$pincode_service = $this->CI->pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, $courier_id, $order->order_payment_type)) {
                $this->error = 'Pincode not serviceable.';
                return false;
            }

            if (!$pincode_service = $this->CI->pincode_lib->checkPickupServiceByCourier($warehouse->zip, $courier_id)) {
                $this->error = 'Pickup not available.';
                return false;
            }
        }

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2'){
            $this->error = 'Please complete your KYC in profile section.';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->error = 'Duplicate User -  Please contact to support team.';
           return false;
        }

        if ($order->order_type == 'cargo') {
            $this->CI->load->library('cargo_shipping_lib');
            if(!$ship_id = $this->CI->cargo_shipping_lib->processCargoShipment($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id)) {
                $this->error = ($this->CI->cargo_shipping_lib->get_error()) ? $this->CI->cargo_shipping_lib->get_error() : 'Unable to create cargo shipment.';
                return false;
            }
            return true;
        }

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        do_action('order.status.booked', $order_id);

        //add shipping details to shipping table

        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $order->user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'essential_order' => $essential_order,
            'dg_order' => $dg_order,
            'order_payment_type' =>$order->order_payment_type,
            'order_total_amount' =>$order->order_amount,
            'collectable_amount' =>$order->collectable_amount
        );

        $this->CI->load->library('shipping_lib');

        $ship_id = $this->CI->shipping_lib->insert($shipping_save);

        do_action('shipping.new', $ship_id, $courier_id);

        return $ship_id;
    }
    function webhookOrders($channel_id = false, $order_data = false, $headers = false, $fetch_via_api = true)
    {
        
        if (!$channel_id)
            return false;
        //fetch channel api details for this user
        $this->CI->load->library('channels_lib');
        $this->CI->load->library('orders_lib');
        if (!$channel = $this->CI->channels_lib->getByID($channel_id))
            return false;

             

        switch ($channel->channel) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel_id
                );

                // if($channel_id == '2415'){

                //     $load_name = 'shopify_' . $channel_id;
                //     $this->CI->load->library('channels/shopifyupdated', $config, $load_name);

                //     if ($fetch_via_api)
                //         $orders = $this->CI->{$load_name}->fetchUnshippedOrders();
                        
                        
                //     else
                //         $orders = $this->CI->{$load_name}->processWebookOrders($order_data, $headers);
                        
                // }else{

                    $load_name = 'shopify_' . $channel_id;
                    $this->CI->load->library('channels/shopify', $config, $load_name);
    
                    if ($fetch_via_api)
                        $orders = $this->CI->{$load_name}->fetchUnshippedOrders();
                        
                        
                    else
                        $orders = $this->CI->{$load_name}->processWebookOrders($order_data, $headers);
                   
                // }
                break;
                
            case 'woocommerce':
                $config = array(
                    'channel_id' => $channel_id
                );
                $load_name = 'woocommerce_' . $channel_id;
                $this->CI->load->library('channels/woocommerce', $config, $load_name);

                if ($fetch_via_api)
                    $orders = $this->CI->{$load_name}->fetchUnshippedOrders();
                else
                    $orders = $this->CI->{$load_name}->processWebookOrders($order_data, $headers);



                break;
            case 'magento2':
                //this will fetch new orders via API and then insert in the DB
                $config = array(
                    'channel_id' => $channel_id
                );
                $load_name = 'magento2_' . $channel_id;
                $this->CI->load->library('channels/magento2', $config, $load_name);

                //get the latest order date from db for this channel
                $last_order = $this->getLastOrder($channel_id);
                $last_order_date = false;
                if (!empty($last_order))
                    $last_order_date = $last_order->order_date;

                $orders = $this->CI->{$load_name}->fetchUnshippedOrders('1000', $last_order_date);

                break;
            
            case 'storehippo':
                    //this will fetch new orders via API and then insert in the DB
                    $config = array(
                        'channel_id' => $channel_id
                    );
                    $load_name = 'storehippo_' . $channel_id;
                    $this->CI->load->library('channels/storehippo', $config, $load_name);
    
                    //get the latest order date from db for this channel
                    $last_order = $this->getLastOrder($channel_id);
                    $last_order_date = false;
                    if (!empty($last_order))
                        $last_order_date = $last_order->api_order_id;
    
                    $orders = $this->CI->{$load_name}->fetchUnshippedOrders('1000', $last_order_date);
    
                    break;
            case 'kartrocket':
                    //this will fetch new orders via API and then insert in the DB
                    $config = array(
                        'channel_id' => $channel_id
                    );
    
                    //get the latest order date from db for this channel
                    $last_order = $this->getLastOrder($channel_id);
                    $last_order_date = false;
                    if (!empty($last_order))
                        $last_order_date = $last_order->order_date;
    
                    $this->CI->load->library('channels/kartrocket');
                    $kartrocket = new Kartrocket($config);
    
                    $orders = $kartrocket->fetchUnshippedOrders($last_order_date);
    
                    break;
             //Added By Simran Swati       
             case 'amazon':
   
                $config = array(
                    'channel_id' => $channel_id
                );

                $created_after = strtotime("yesterday");
                $lastOrder = $this->getLastOrder($channel_id);
                
                if (!empty($lastOrder))
                    $created_after = $lastOrder->order_date;

                if ($order_data)
                    $created_after = false;
                
                $this->CI->load->library('channels/amazon');
                $amazon = new Amazon($config);
                $orders = $amazon->fetchUnshippedOrders($created_after, $order_data);
              break;    

            default:
                return false;
        }
       
        

        if (!empty($orders)) {
            foreach ($orders as $order) {
                if(!is_array($order)){
                    continue;
                }
                $order["channel_id"] = $channel_id;
                $order["user_id"] = $channel->user_id;
                if(!empty($order["status"]))
                {
                    $order_status = $order["status"];
                    unset($order["status"]);
                }
                // remove status from array
                //get order from db if exists for api order id
                $existing = $this->CI->orders_lib->getByChannelOrderID($channel_id, $order['api_order_id']);
                if (empty($existing)) {
                    if ($order_status != 'cancelled') {
                        $order_id = $this->insertOrder($order);
                        do_action('orders.new', $order_id);

                        if (!empty($order['checkout_id'])) {
                            //mark as checkout complete inside abandoned
                            do_action('checkout.complete', $order['checkout_id']);
                        }
                    }
                } else {
                    $update = array();

                    if ($order_status == 'cancelled') {
                        //cancel order at our end
                        $update = array(
                            'fulfillment_status' => 'cancelled',
                        );

                        $this->update($existing->id, $update);

                        do_action('order.channel_cancelled', $existing->id);
                    } else {
                        //update order tags
                        $update = array(
                            'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                        );

                        if ($existing->fulfillment_status == 'new') {
                            $update = array(
                                'order_amount' => !empty($order['order_amount']) ? $order['order_amount'] : '',
                                'tax_amount' => !empty($order['tax_amount']) ? $order['tax_amount'] : '',
                                'shipping_charges' => !empty($order['shipping_charges']) ? $order['shipping_charges'] : '',
                                'discount' => !empty($order['discount']) ? $order['discount'] : '',
                                'collectable_amount' => !empty($order['collectable_amount']) ? $order['collectable_amount'] : '',
                                'shipping_fname' => !empty($order['shipping_fname']) ? $order['shipping_fname'] : '',
                                'shipping_company_name' => !empty($order['shipping_company_name']) ? $order['shipping_company_name'] : '',
                                'shipping_lname' => !empty($order['shipping_lname']) ? $order['shipping_lname'] : '',
                                'shipping_address' => !empty($order['shipping_address']) ? $order['shipping_address'] : '',
                                'shipping_address_2' => !empty($order['shipping_address_2']) ? $order['shipping_address_2'] : '',
                                'shipping_phone' => !empty($order['shipping_phone']) ? $order['shipping_phone'] : '',
                                'shipping_city' => !empty($order['shipping_city']) ? $order['shipping_city'] : '',
                                'shipping_state' => !empty($order['shipping_state']) ? $order['shipping_state'] : '',
                                'shipping_country' => !empty($order['shipping_country']) ? $order['shipping_country'] : '',
                                'shipping_zip' => !empty($order['shipping_zip']) ? $order['shipping_zip'] : '',
                                'package_weight' => !empty($order['package_weight']) ? $order['package_weight'] : '',
                                'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                            );
                            if (strtolower($channel->channel) == 'shopify') {
                                $update['products'] = $order['products'];
                            }
                        }

                        $this->insertOrder($update, $existing->id);
                    }
                }
            }
        }
        return true;
    }

    //Amazon Fetch Order By Date Formate
    
    function webhookordersamazon($channel_id = false, $start_date = false, $end_date= false, $order_data = false, $headers = false, $fetch_via_api = true)
    {
        if (!$channel_id)
            return false;
        $this->CI->load->library('channels_lib');
        $this->CI->load->library('orders_lib');
        if (!$channel = $this->CI->channels_lib->getByID($channel_id))
        return false;
        
        switch ($channel->channel)
        {
             case 'amazon':
                $config = array(
                    'channel_id' => $channel_id
                );
                $this->CI->load->library('channels/amazon');
                $amazon = new Amazon($config);
                $orders = $amazon->fetchUnshippedOrdersmanual($start_date, $end_date, $order_data);
                break;    
                default:
                return false;
        }
        if (!empty($orders))
        {
            foreach ($orders as $order)
            {
                $order['channel_id'] = $channel_id;
                $order['user_id'] = $channel->user_id;
                $order_status = $order['status'];
                unset($order['status']);
                $existing = $this->CI->orders_lib->getByChannelOrderID($channel_id, $order['api_order_id']);
                if (empty($existing))
                {
                    if ($order_status != 'cancelled')
                    {
                        $order_id = $this->insertOrder($order);
                        do_action('orders.new', $order_id);
                        if (!empty($order['checkout_id']))
                        {
                            do_action('checkout.complete', $order['checkout_id']);
                        }
                    }
                }
                else
                {
                    $update = array();
                    if ($order_status == 'cancelled')
                    {
                        $update = array(
                            'fulfillment_status' => 'cancelled',
                        );
                        $this->update($existing->id, $update);
                        do_action('order.channel_cancelled', $existing->id);
                    }
                    else
                    {
                        $update = array(
                            'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                        );
                        if ($existing->fulfillment_status == 'new')
                        {
                            $update = array(
                                'order_amount' => !empty($order['order_amount']) ? $order['order_amount'] : '',
                                'tax_amount' => !empty($order['tax_amount']) ? $order['tax_amount'] : '',
                                'shipping_charges' => !empty($order['shipping_charges']) ? $order['shipping_charges'] : '',
                                'discount' => !empty($order['discount']) ? $order['discount'] : '',
                                'collectable_amount' => !empty($order['collectable_amount']) ? $order['collectable_amount'] : '',
                                'shipping_fname' => !empty($order['shipping_fname']) ? $order['shipping_fname'] : '',
                                'shipping_company_name' => !empty($order['shipping_company_name']) ? $order['shipping_company_name'] : '',
                                'shipping_lname' => !empty($order['shipping_lname']) ? $order['shipping_lname'] : '',
                                'shipping_address' => !empty($order['shipping_address']) ? $order['shipping_address'] : '',
                                'shipping_address_2' => !empty($order['shipping_address_2']) ? $order['shipping_address_2'] : '',
                                'shipping_phone' => !empty($order['shipping_phone']) ? $order['shipping_phone'] : '',
                                'shipping_city' => !empty($order['shipping_city']) ? $order['shipping_city'] : '',
                                'shipping_state' => !empty($order['shipping_state']) ? $order['shipping_state'] : '',
                                'shipping_country' => !empty($order['shipping_country']) ? $order['shipping_country'] : '',
                                'shipping_zip' => !empty($order['shipping_zip']) ? $order['shipping_zip'] : '',
                                'package_weight' => !empty($order['package_weight']) ? $order['package_weight'] : '',
                                'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                            );
                            if (strtolower($channel->channel) == 'shopify')
                            {
                                $update['products'] = $order['products'];
                            }
                        }
                        $this->insertOrder($update, $existing->id);
                    }
                }
            }
        }
        return true;
    }
    
    function cancelOrder($id = false, $user_id = false)
    {
        if (!$id) {
            $this->error = 'Invalid Order ID';
            return false;
        }

        $order = $this->getByID($id);

        if (empty($order) || $order->user_id != $user_id) {
            $this->error = 'No Records Found';
            return false;
        }

        if ($order->fulfillment_status == 'cancelled') {
            $this->error = 'Order is already cancelled';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Order is already booked';
            return false;
        }

        if (empty($order) || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        $update = array(
            'fulfillment_status' => 'cancelled',
        );
        $this->update($id, $update);

        do_action('order.cancelled', $id);

        return true;
    }

    function cancelChannelOrder($order_id = false)
    {
        if (!$order_id)
            return false;

        $order = $this->getByID($order_id);
        if (empty($order))
            return false;

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);

        if (empty($channel) || $channel->auto_cancel != '1')
            return false;

        switch (strtolower($channel->channel)) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel->id
                );


                // if($channel_id == '2415'){

                //     $load_name = 'shopify_' . $channel_id;
                //     $this->CI->load->library('channels/shopifyupdated', $config, $load_name);
    
                //     $this->CI->{$load_name}->cancel_order($order->api_order_id);
                        
                // }else{

                    $load_name = 'shopify_' . $channel->id;
                    $this->CI->load->library('channels/shopify', $config, $load_name);

                    $this->CI->{$load_name}->cancel_order($order->api_order_id);
                // }
                break;
            default:
                return false;
        }

        return true;
    }

    function getAPIOrders($filters = array())
    {
        $return = array();
        $orders = $this->fetchAPIOrders($filters);

        $order_ids = array_column($orders, 'id');

        if (!empty($orders)) {
            $products = array();
            $products_raw = $this->getBulkOrderProducts($order_ids);
            if (!empty($products_raw)) {
                foreach ($products_raw as $product_raw) {
                    $products[$product_raw->order_id][] = array(
                        'product_name' => $product_raw->product_name,
                        'product_qty' => $product_raw->product_qty,
                        'product_sku' => $product_raw->product_sku,
                        'product_weight' => $product_raw->product_weight,
                        'product_price' => $product_raw->product_price
                    );
                }
            }

            foreach ($orders as $order) {
                $order->products = array();
                if (array_key_exists($order->id, $products)) {
                    $order->products = $products[$order->id];
                }

                $return[] = array(
                    'id' => $order->id,
                    'channel_id' => $order->channel_id,
                    'order_number' => $order->order_id,
                    'order_date' => date('Y-m-d', $order->order_date),
                    'order_amount' => $order->order_amount,
                    'payment_method' => $order->order_payment_type,
                    'shipping_fname' => $order->shipping_fname,
                    'shipping_lname' => $order->shipping_lname,
                    'shipping_address' => $order->shipping_address,
                    'shipping_address_2' => $order->shipping_address_2,
                    'shipping_phone' => $order->shipping_phone,
                    'shipping_city' => $order->shipping_city,
                    'shipping_state' => $order->shipping_state,
                    'shipping_country' => $order->shipping_country,
                    'shipping_zip' => $order->shipping_zip,
                    'package_weight' => $order->package_weight,
                    'package_length' => $order->package_length,
                    'package_height' => $order->package_height,
                    'package_breadth' => $order->package_breadth,
                    'awb_numbers'     => $order->awb_numbers,
                    'customer_id'     => $order->customer_id,
                    'status' => $order->fulfillment_status,
                    'products' => $order->products,
                );
            }
        };

        return $return;
    }

    function processDumpOrder($dump_id = false)
    {
        $auth = new Auth();
        $logged_in_user = $auth->logged_in();
        if (!$dump_id)
            return false;

        $this->CI->load->library('dump_lib');
        $dump = $this->CI->dump_lib->getByID($dump_id);
        if (empty($dump))
            return false;
        $channel_id = $dump->channel_id;
        $data = json_decode(base64_decode($dump->order_data));
        $headers = (array)json_decode(base64_decode($dump->order_headers));
        $this->webhookOrders($channel_id, $data, $headers, false);
        $this->CI->dump_lib->delete($dump_id);
        return true;
    }


    function ecomsaasorderbook($order_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $selected_courier = 'autoship')
    {
        if (!$order_id || !$user_id)
        {
            $this->error = 'Invalid Data';
            return false;
        }
        $order = $this->getByID($order_id);
        if (!$order || $order->user_id != $user_id)
        {
            $this->error = 'Invalid Request';
            return false;
        }
        $order_products = $this->getOrderProductsGrouped($order_id);
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);
        if (empty($warehouse) || empty($warehouse->zip))
        {
            $this->error = 'Warehouse Details Missing';
            return false;
        }
        if ($warehouse->user_id != $order->user_id)
        {
            $this->error = 'Warehouse Not Matched';
            return false;
        }
        $courier_id = apply_filters('order_ship.courier_filter', $selected_courier, $order, $warehouse, true);
        if (!$courier_id)
        {
            $this->error = 'Courier Not Servicable';
            return false;
        }
        if ($order->fulfillment_status != 'new')
        {
            $this->error = 'Already Booked.';
            return false;
        }
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2')
        {
            $this->error = 'Please Complete Your KYC.';
            return false;
        }
        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');
        $courier_mode = !empty($order->courier_mode) ? $order->courier_mode : '';
        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $order->user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'courier_mode' => $courier_mode,
            'order_payment_type' => $order->order_payment_type,
            'order_total_amount' => $order->order_amount,
            'collectable_amount' => $order->collectable_amount
        );
        $this->CI->load->library('shipping_lib');
        $ship_id = $this->CI->shipping_lib->insert($shipping_save);
        if (!$awb_data = $this->CI->shipping_lib->saasprocessshipment($ship_id, true, $order))
        {
            //cancel order + shipment
            $this->error = $this->CI->shipping_lib->get_error();
            $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
            return false;
        }
        $awb_data['shipment_id'] = $ship_id;
        return $awb_data;
    }

    function shipAPIOrder($order_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $selected_courier = 'autoship')
    {
        if (!$order_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);

        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        $order_products = $this->getOrderProductsGrouped($order_id);
      
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);
        $this->CI->load->library('warehousedrop_lib');
        $warehouse_drop = $this->CI->warehousedrop_lib->getByID($warehouse_id);
        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if (($warehouse->user_id != $order->user_id) && ($warehouse_drop->user_id != $order->user_id)) {

            $this->error = 'Warehouse not matched sss';
            return false;
        }

        // if ($warehouse->user_id != $order->user_id) {
        //     $this->error = 'Warehouse not matched';
        //     return false;
        // }

        $courier_id = apply_filters('order_ship.courier_filter', $selected_courier, $order, $warehouse, true);

        if (!$courier_id) {
            $this->error = 'Courier not servicable';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2') {
            $this->error = 'Please complete your KYC.';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->error = 'Duplicate User -  Please contact to support team.';
           return false;
        }

        if ($order->order_type == 'cargo') {
            $this->CI->load->library('cargo_shipping_lib');
            if(!$ship_id = $this->CI->cargo_shipping_lib->processCargoShipment($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id)) {
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');

                $this->error = ($this->CI->cargo_shipping_lib->get_error()) ? $this->CI->cargo_shipping_lib->get_error() : 'Unable to create cargo shipment.';
                return false;
         }
           
         $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');
        $awb_data['shipment_id'] = $ship_id;
        return $awb_data;
        } 
         
       $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        $courier_mode = !empty($order->courier_mode) ? $order->courier_mode : '';
        if($user->is_franchise == 'yes' && empty($courier_mode)) {
            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($courier_id);
            $courier_mode = $courier->courier_type;
        }
 
        //add shipping details to shipping table

        if($user->is_franchise == 'yes' && $order->business_type == 'b2c_heavy') {

            if(!$order_products->order_product_id)
                false;

           
            $groupIds = $this->getB2chGroupId(); 
 
            if (!$groupIds) {
                $this->error = 'Group Id is empty.';
                return false;
            }

            $productData =  explode(',',$order_products->order_product_id);
            foreach( $productData as $key => $productid){
                $getProductData = $this->getOrderProductsById($order_id,$productid);
                
                $shipping_save = array(
                    'order_id' => $order_id,
                    'user_id' => $order->user_id,
                    'courier_id' => $courier_id,
                    'warehouse_id' => $warehouse_id,
                    'rto_warehouse_id' => $rto_warehouse_id,
                    'order_product_id' => $productid,
                    'parent_awb_number' => $groupIds->group_id,
                    'business_type'     =>'b2c_heavy',
                    'courier_mode' => $courier_mode,
                    'order_payment_type' => $order->order_payment_type,
                    'order_total_amount' =>!empty($getProductData[0]->product_price) ? $getProductData[0]->product_price : '',
                    'collectable_amount' =>!empty($getProductData[0]->collectible_amount) ? $getProductData[0]->collectible_amount : ''
                );
               // pr($shipping_save,1);
        
                $this->CI->load->library('shipping_lib');
        
                 $ship_id = $this->CI->shipping_lib->insert($shipping_save);
        
                if (!$awb_data = $this->CI->shipping_lib->processShipmentB2ch($ship_id, true)) {
    
                    $this->error = $this->CI->shipping_lib->get_error();
                    $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
                    return false;
                }
            }

        }else{

            $shipping_save = array(
                'order_id' => $order_id,
                'user_id' => $order->user_id,
                'courier_id' => $courier_id,
                'warehouse_id' => $warehouse_id,
                'rto_warehouse_id' => $rto_warehouse_id,
                'courier_mode' => $courier_mode,
                'order_payment_type' => $order->order_payment_type,
                'order_total_amount' => $order->order_amount,
                'collectable_amount' => $order->collectable_amount
            );
    
            $this->CI->load->library('shipping_lib');
    
            $ship_id = $this->CI->shipping_lib->insert($shipping_save);
    
            //now ship this order
    
            if (!$awb_data = $this->CI->shipping_lib->processShipment($ship_id, true)) {
                //cancel order + shipment
                $this->error = $this->CI->shipping_lib->get_error();
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
                return false;
            }
        }

      

        $awb_data['shipment_id'] = $ship_id;

        return $awb_data;
    }

    function franchiseOrderShipmentBulkOrdersdrop_off($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $essential_order = false, $hub_detail=array(),$dg_order = false)
    {
      
        if (!$order_id || !$courier_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);
      
        if ($order->order_pickup_location != 'drop-off')
           {
            $array=array(
                'order_pickup_location'=>'drop-off'
            );
            $this->update($order_id,$array);
           }



        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }


        //  customer assign awb number than customer is shipped order
        $this->CI->load->library('wallet_lib');
        $this->CI->load->library('warehousedrop_lib');
        $this->CI->load->library('customer_lib');
        $drop_data = $this->CI->warehousedrop_lib->getByOrderID($order_id);
        $cus_data = $this->CI->customer_lib->getByID($order->customer_id);
     
        $array = array(
                'hub_center_id' => $hub_detail['hub_center_id'],
                'hub_contact_name' => $hub_detail['hub_contact_name'],
                'hub_phone_no' => $hub_detail['hub_phone_no'],
                'order_id' => $order_id,
                'user_id' => $user_id,
                 'name' =>   $cus_data->fname,
                'phone' => $cus_data->phone,
                 'zip' => $cus_data->pincode,
                 'city' => $cus_data->city,
                 'state' => $cus_data->state,
                 'country' => 'India',
                 'address_1' => $cus_data->address,
                 'gst_number' => $cus_data->gst_number,
                 'is_franchisee' => 3,
        );

      
        if (!empty($drop_data)) {
             $this->CI->warehousedrop_lib->update($order_id, $array);
        } else {
            $this->CI->warehousedrop_lib->create($array);
        }
    
      if (!empty($order->awb_numbers)) {
            if (!$this->CI->wallet_lib->checkAwbNumberByChildIds($order->child_id, $order->awb_numbers)) {
                $this->error = 'Awb Number Not Assign.';
                return false;
            }
        }


        //  check collectble amount 
        if (!$this->CI->wallet_lib->CheckOrderAmountCollectableLessThan($order)) {
            $this->error = $this->CI->wallet_lib->getMessageCollectableLess();
            return false;
        }


        $order_products = $this->getOrderProductsGrouped($order_id);
       
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);


        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if ($warehouse->user_id != $order->user_id) {
            $this->error = 'Warehouse not matched wer';
            return false;
        }

        // $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, $warehouse);

        if (!$courier_id) {
            $this->error = 'No Autoship rule found';
            return false;
        }
        $courier = $this->CI->courier_lib->getByID($courier_id);

        $weight = (floor($order->package_weight / $courier->weight) >= 1) ? $order->package_weight : $courier->weight;

        $volumetric_weight = (($order->package_length * $order->package_breadth * $order->package_height) / $courier->volumetric_divisor) * 1000; //weight in grams

        $weight = max($weight, $volumetric_weight);

        if ($weight > 20000) {
            $this->error = 'B2C courier is not available for more then 20KG.';
            return false;
        }

        //check if courier is approved to user
        $this->CI->load->library('courier_lib');
        if (!$this->CI->courier_lib->isUSerApprovedToCourier($order->user_id, $courier_id)) {
            $this->error = 'Courier is inactive.';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        //check if order is serviceable by this courier
        $this->CI->load->library('pincode_lib');
        $this->CI->load->library('franchise_pincode_lib');

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPincodeService($user_id, $order->shipping_zip, $order->order_payment_type, strtolower($order->order_type))) {
            $this->error = 'Pincode not serviceable.';
            return false;
        }

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPickupService($warehouse->zip, $order->order_type)) {
            $this->error = 'Pickup not available.';
            return false;
        }

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2') {
            $this->error = 'Please complete your KYC in profile section.';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->error = 'Duplicate User -  Please contact to support team.';
           return false;
        }

        if ($order->order_type == 'cargo') {
            $this->CI->load->library('cargo_shipping_lib');
            if (!$ship_id = $this->CI->cargo_shipping_lib->processCargoShipment($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id)) {
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');

                $this->error = ($this->CI->cargo_shipping_lib->get_error()) ? $this->CI->cargo_shipping_lib->get_error() : 'Unable to create cargo shipment.';
                return false;
            }
            return true;
        }

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        $courier_mode = !empty($order->courier_mode) ? $order->courier_mode : '';
        if ($user->is_franchise == 'yes' && empty($courier_mode)) {
            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($courier_id);
            $courier_mode = $courier->courier_type;
        }

        //add shipping details to shipping table

        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $order->user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'essential_order' => $essential_order,
            'dg_order' => $dg_order,
            'courier_mode' => $courier_mode,
            'order_payment_type' => $order->order_payment_type,
            'order_total_amount' => $order->order_amount,
            'collectable_amount' => $order->collectable_amount
        );
   
        $this->CI->load->library('shipping_lib');

        $ship_id = $this->CI->shipping_lib->insert($shipping_save);

        if (!empty($order->child_id)) {
            $child = $this->CI->orders_lib->updateChildIdShipping($order_id, $order->child_id);
        }

         do_action('frbulkshipping.new', $ship_id, $order_id);


      //  $this->CI->orders_lib->fr_bulk_order_ship_rmq($ship_id, $order_id);
        return $ship_id;
    }

    function generate_acknowledgement($user_id = false, $order_ids = [], $type='b2c')
    {
        ini_set("pcre.backtrack_limit", "5000000");

        if (empty($order_ids))
            return false;
        $format= 'thermal';
        if ($format == 'thermal') {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [101, 154],
                'margin_left' => 5,
                'margin_top' => 5,
                'margin_right' => 5,
                'margin_bottom' => 5,
            ]);
        } else {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'margin_left' => 5,
                'margin_top' => 5,
                'margin_right' => 5,
                'margin_bottom' => 5,
            ]);
        }
        $filters = $aws_file_name = $order_cus_wise = [];
        $filters['ids'] = $order_ids;
                    
        $order_data = $this->fetchAPIOrders($filters);
        
        if (empty($order_data))
            return ['status'=>false, 'message'=>'Invalid Order Ids'];
        foreach($order_data as $order)
        {    
            $this->CI->load->library('customer_lib');
            $cus_data = $this->CI->customer_lib->getUserAndWarehouseByID($order->customer_id);
            $name = $phone = $pincode ='';
            if(empty($order->awb_numbers)){ continue; }
            if($cus_data)
            {
                $name = $cus_data->fname;
                $phone = $cus_data->phone;
                $pincode = $cus_data->zip;
                $order_cus_wise[$order->customer_id][] = ['awb_numbers'=>$order->awb_numbers, 'order_date'=>$order->order_date, 'origin_pincode'=>$pincode, 'destination_pincode'=>$order->shipping_zip, 'name'=>$name, 'phone'=>$phone, ];
            }
            
           // $order->awb_numbers
             
        }
        if(count($order_cus_wise)> 1)
        {
            return ['status'=>false, 'data'=> 'Multiple customer not allowded.'];
        }

        foreach($order_cus_wise as $k=> $oc)
        {
            $pdf_content = $this->CI->load->view("orders/acknowledgement_slip/$type", array('order' => $oc, 'format' => ''), true);
            $mpdf->WriteHTML($pdf_content);

            $this->CI->load->library('s3');

            $directory = 'assets/acknowledgement_slip/';
            $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
            $mpdf->Output($directory . $file_name, 'F');
            $aws_file_name[] = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'acknowledgement_slip');
            //$mpdf->Output();
            unlink($directory . $file_name);
        }
        return ['status'=>true, 'data'=> $aws_file_name];
    }    

    function checkPincodeStatus($consignee, $consigner) {
        if (empty($consignee) && !empty($consigner)) {
            $this->data['msg'] = ['response'=>false, 'message'=>'Consignee Pincode is not serviceable.'];
            echo json_encode($this->data['msg']); exit;
        } else if (empty($consigner) && !empty($consignee)) {
            $this->data['msg'] = ['response'=>false, 'message'=>'Consigner Pincode is not serviceable.'];
            echo json_encode($this->data['msg']); exit;
        } else if (empty($consignee) && empty($consigner)) {
            $this->data['msg'] = ['response'=>false, 'message'=>'Consigner & Consignee Pincode is not serviceable.'];
            echo json_encode($this->data['msg']); exit;
        } else {
            $res=['response'=>true, 'message'=>'Success'];
            echo json_encode($res); exit;
        }
    }
    
    function cargo_order_migrate($migrate = false) {
        return false;
        
        $migrate = ($migrate == 'migrate') ? true : false;

        $cargo_order_ids = 0;
        $cargo_orders = $this->getCargoOrders();
        if(!empty($cargo_orders->ids)) {
            echo "<pre>Cargo Orders Ids: "; print_r($cargo_orders->ids);

            $cargo_order_ids = explode(",", $cargo_orders->ids);
            echo "<pre>Count (Cargo Orders Ids): "; print_r(count($cargo_order_ids));

            $cargo_order_ids = array_slice($cargo_order_ids, 0, 10);
            echo "<pre>Top 10 Cargo Orders Ids: "; print_r($cargo_order_ids);
            echo "<pre>Count (Cargo Orders Ids): "; print_r(count($cargo_order_ids));

            $this->CI->load->library('shipping_lib');
            foreach ($cargo_order_ids as $order_id) {
                echo "<pre>Orders Id: "; print_r($order_id);
                $shipmentIds = $this->CI->shipping_lib->getShipmentsParentAWBNoByOrderId($order_id);
                if(!empty($shipmentIds->parent_awb_number)) {
                    $parent_awb_numbers = explode(",", $shipmentIds->parent_awb_number);
                    echo "<pre>Shipment Parent AWB Numbers: "; print_r($parent_awb_numbers);

                    foreach ($parent_awb_numbers as $parent_awb_number) {
                        $shipments = $this->CI->shipping_lib->getShipmentListByParentAWBNo($parent_awb_number);
                        if(!empty($shipments)) {
                            echo "<pre>Count Shipments: "; print_r(count($shipments));
                            echo "<pre>Shipments: "; print_r($shipments);

                            //get order products
                            $order_products = $this->CI->orders_lib->getOrderProducts($order_id);

                            $order_products_arr = array();
                            foreach ($order_products as $order_product) {
                                $order_products_arr[$order_product->id] = $order_product;
                            }
                            echo "<pre>Order Products: "; print_r($order_products_arr);

                            foreach ($shipments as $shipment) {
                                if(!empty($shipment->order_product_id)) {
                                    $awb_number = $shipment->awb_number;
                                    $parent_awb_number = $shipment->parent_awb_number;
                                    $order_product_id = $shipment->order_product_id;

                                    $shipment->order_product_id = '0';
                                    $shipment->awb_number = $parent_awb_number;
                                    $shipment->parent_awb_number = '';
                                    $shipment->order_type = 'cargo';
                                    $shipment->business_type = 'b2b';
                                    $shipment->cargo_charges = '';

                                    $order_mps = array(
                                        'user_id' => $shipment->user_id,
                                        'shipment_id' => $shipment->id,
                                        'order_id' => $shipment->order_id,
                                        'order_product_id' => $order_product_id,
                                        'courier_id' => $shipment->courier_id,
                                        'order_type' => $shipment->order_type,
                                        'awb_number' => $parent_awb_number,
                                        'mps_number' => $awb_number,
                                        'package_weight' => !empty($order_products_arr[$order_product_id]->product_weight) ? $order_products_arr[$order_product_id]->product_weight : '',
                                        'package_length' => !empty($order_products_arr[$order_product_id]->product_length) ? $order_products_arr[$order_product_id]->product_length : '',
                                        'package_breadth' => !empty($order_products_arr[$order_product_id]->product_breadth) ? $order_products_arr[$order_product_id]->product_breadth : '',
                                        'package_height' => !empty($order_products_arr[$order_product_id]->product_height) ? $order_products_arr[$order_product_id]->product_height : '',
                                        'ship_status' => $shipment->ship_status,
                                        'message' => $shipment->message,
                                        'child_id' => $shipment->child_id,
                                        'shipment_info_1' => json_encode($shipment),
                                        'created' => $shipment->created,
                                        'modified' => $shipment->modified,
                                    );

                                    $shipment_mps = $this->CI->shipping_lib->getByMPS($awb_number);
                                    if(empty($shipment_mps)) {
                                        echo "<pre>Order MPS: "; print_r($order_mps);

                                        if($migrate) {
                                            $this->CI->db->insert('order_mps', $order_mps);

                                            $update_shipments = array(
                                                'order_product_id' => '0',
                                                'parent_awb_number' => '',
                                                'awb_number' => $parent_awb_number,
                                                'order_type' => 'cargo',
                                                'business_type' => 'b2b'
                                            );

                                            $this->CI->db->where('id', $shipment->id);
                                            $this->CI->db->update('order_shipping', $update_shipments);
                                        }
                                    }

                                    // echo "<pre>Shipment: "; print_r($shipment);
                                } else {
                                    echo "<pre>Shipment (Without OrderProductId): "; print_r($shipment);
                                }
                            }
                        }
                    }
                }

                if($migrate) {
                    $update_orders = array('is_migrated' => '1');
                    $this->CI->db->where('id', $order_id);
                    $this->CI->db->update('orders', $update_orders);
                }
            }
        }

        /*$not_shipped_cargo_orders = $this->getNotShippedCargoOrders();
        if(($cargo_order_ids == 0) && !empty($not_shipped_cargo_orders->ids)) {
            echo "<pre>Not Shipped Cargo Orders Ids: "; print_r($not_shipped_cargo_orders->ids);

            $cargo_order_ids = explode(",", $not_shipped_cargo_orders->ids);
            echo "<pre>Count (Not Shipped Cargo Orders Ids): "; print_r(count($cargo_order_ids));

            if(count($cargo_order_ids) && $migrate) {
                $update_orders = array('is_migrated' => '1');
                $this->CI->db->where('order_type', 'cargo');
                $this->CI->db->where('is_migrated', '0');
                $this->CI->db->where_in('id', $cargo_order_ids);
                $this->CI->db->update('orders', $update_orders);
            }
        }*/
    }


    function processFranchiseOrderShipment($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $essential_order = false, $dg_order = false)
    {
        if (!$order_id || !$courier_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);

        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        //  customer assign awb number than customer is shipped order
        $this->CI->load->library('wallet_lib');
        if(!empty($order->awb_numbers)){
            if (!$this->CI->wallet_lib->checkAwbNumberByChildIds($order->child_id,$order->awb_numbers)) {
                $this->error = 'Awb Number Not Assign.';
                return false;
            }
        }
        //pr($order); die;

        $order_products = $this->getOrderProductsGrouped($order_id);
        
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);


        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if ($warehouse->user_id != $order->user_id) {
            $this->error = 'Warehouse not matched';
            return false;
        }

        // $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, $warehouse);

        if (!$courier_id) {
            $this->error = 'No Autoship rule found';
            return false;
        }

        //check if courier is approved to user
        $this->CI->load->library('courier_lib');
        if (!$this->CI->courier_lib->isUSerApprovedToCourier($order->user_id, $courier_id)) {
            $this->error = 'Courier is inactive.';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        //check if order is serviceable by this courier
        $this->CI->load->library('pincode_lib');
        $this->CI->load->library('franchise_pincode_lib');

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPincodeService($user_id, $order->shipping_zip, $order->order_payment_type, strtolower($order->order_type))) {
                $this->error = 'Pincode not serviceable.';
                return false;
        }

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPickupService($warehouse->zip, $order->order_type)) {
                $this->error = 'Pickup not available.';
                return false;
        }

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2'){
            $this->error = 'Please complete your KYC in profile section.';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->error = 'Duplicate User -  Please contact to support team.';
           return false;
        }

        if ($order->order_type == 'cargo') {
            $this->CI->load->library('cargo_shipping_lib');
            if(!$ship_id = $this->CI->cargo_shipping_lib->processCargoShipment($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id)) {
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');

                $this->error = ($this->CI->cargo_shipping_lib->get_error()) ? $this->CI->cargo_shipping_lib->get_error() : 'Unable to create cargo shipment.';
                return false;
            }
            return true;
        }

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        $courier_mode = !empty($order->courier_mode) ? $order->courier_mode : '';
        if($user->is_franchise == 'yes' && empty($courier_mode)) {
            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($courier_id);
            $courier_mode = $courier->courier_type;
        }

        //add shipping details to shipping table

        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $order->user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'essential_order' => $essential_order,
            'dg_order' => $dg_order,
            'courier_mode' => $courier_mode,
            'order_payment_type' =>$order->order_payment_type,
            'order_total_amount' =>$order->order_amount,
            'collectable_amount' =>$order->collectable_amount
        );

        $this->CI->load->library('shipping_lib');

        $ship_id = $this->CI->shipping_lib->insert($shipping_save);

        // do_action('shipping.new', $ship_id, $courier_id);
        //now ship this order

        if (!$awb_data = $this->CI->shipping_lib->processShipment($ship_id, true)) {
            //cancel order + shipment
            $this->error = $this->CI->shipping_lib->get_error();
            $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
            $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
            return false;
        }

        $awb_data['shipment_id'] = $ship_id;

        // shipping charges not Found

        $shipment = $this->CI->shipping_lib->getByID($ship_id);
        if($shipment){
            $courier_fees = $shipment->courier_fees;
            if($courier_fees <= 0){
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'new','message' => 'Shipping charges not found'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
                return false;
            }

        }

        if(!empty($order->child_id)){
            $child = $this->CI->orders_lib->updateChildIdShipping($order_id,$order->child_id);
        }

        return $awb_data;
    }


// fr bulk shipping only NY

    function franchiseOrderShipmentBulkOrders($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $essential_order = false, $dg_order = false)
    {
        if (!$order_id || !$courier_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);
        
         $array=array(
             'order_pickup_location'=>'pickup'
         );
         $this->update($order_id,$array);
        


        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        //  customer assign awb number than customer is shipped order
        $this->CI->load->library('wallet_lib');
        if(!empty($order->awb_numbers)){
            if (!$this->CI->wallet_lib->checkAwbNumberByChildIds($order->child_id,$order->awb_numbers)) {
                $this->error = 'Awb Number Not Assign.';
                return false;
            }
        }


        //  check collectble amount 
        if (!$this->CI->wallet_lib->CheckOrderAmountCollectableLessThan($order)) {
            $this->error = $this->CI->wallet_lib->getMessageCollectableLess();
            return false;
        }
//pr($order); die;

        $order_products = $this->getOrderProductsGrouped($order_id);
        
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);


        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if ($warehouse->user_id != $order->user_id) {
            $this->error = 'Warehouse not matched';
            return false;
        }

        $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, $warehouse);

        if (!$courier_id) {
            $this->error = 'No Autoship rule found';
            return false;
        }
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($courier_id);

        $weight = (floor($order->package_weight / $courier->weight) >= 1) ? $order->package_weight : $courier->weight;

        $volumetric_weight = (($order->package_length * $order->package_breadth * $order->package_height) / $courier->volumetric_divisor) * 1000; //weight in grams

        $weight = max($weight, $volumetric_weight);


        if ($weight > 20000) {
            $this->error = 'B2C courier is not available for more then 20KG.';
            return false;
        }

        //check if courier is approved to user
        $this->CI->load->library('courier_lib');
        if (!$this->CI->courier_lib->isUSerApprovedToCourier($order->user_id, $courier_id)) {
            $this->error = 'Courier is inactive.';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        //check if order is serviceable by this courier
        $this->CI->load->library('pincode_lib');
        $this->CI->load->library('franchise_pincode_lib');

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPincodeService($user_id, $order->shipping_zip, $order->order_payment_type, strtolower($order->order_type))) {
                $this->error = 'Pincode not serviceable.';
                return false;
        }

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPickupService($warehouse->zip, $order->order_type)) {
                $this->error = 'Pickup not available.';
                return false;
        }

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2'){
            $this->error = 'Please complete your KYC in profile section.';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->error = 'Duplicate User -  Please contact to support team.';
           return false;
        }

        if ($order->order_type == 'cargo') {
            $this->CI->load->library('cargo_shipping_lib');
            if(!$ship_id = $this->CI->cargo_shipping_lib->processCargoShipment($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id)) {
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');

                $this->error = ($this->CI->cargo_shipping_lib->get_error()) ? $this->CI->cargo_shipping_lib->get_error() : 'Unable to create cargo shipment.';
                return false;
            }
            return true;
        }

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        $courier_mode = !empty($order->courier_mode) ? $order->courier_mode : '';
        if($user->is_franchise == 'yes' && empty($courier_mode)) {
            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($courier_id);
            $courier_mode = $courier->courier_type;
        }

        //add shipping details to shipping table

        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $order->user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'essential_order' => $essential_order,
            'dg_order' => $dg_order,
            'courier_mode' => $courier_mode,
            'order_payment_type' =>$order->order_payment_type,
            'order_total_amount' =>$order->order_amount,
            'collectable_amount' =>$order->collectable_amount
        );

        $this->CI->load->library('shipping_lib');

        $ship_id = $this->CI->shipping_lib->insert($shipping_save);

        if(!empty($order->child_id)){
            $child = $this->CI->orders_lib->updateChildIdShipping($order_id,$order->child_id);
        }

        do_action('frbulkshipping.new', $ship_id, $order_id);

        return $ship_id;
    }

      //  rabinmq bulk upload fr order NY
      public function fr_bulk_order_ship_rmq($ship_id = false, $order_id = false){
        $this->CI->load->library('shipping_lib');

        if (!$ship_id && $order_id)
            return false;

        
        if (!$awb_data = $this->CI->shipping_lib->processShipment($ship_id, true)) {
            //cancel order + shipment
           
            $this->error = $this->CI->shipping_lib->get_error();

            if($this->error == 'AirWayBillNO Already exists'){
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'new'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');
            }else{
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
            }
           
            return false;
        }

        $awb_data['shipment_id'] = $ship_id;

        // shipping charges not Found

        $shipment = $this->CI->shipping_lib->getByID($ship_id);
        if($shipment){
            $courier_fees = $shipment->courier_fees;
            if($courier_fees <= 0){
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'new','message' => 'Shipping charges not found'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
                return false;
            }

        }


    }


    /********************************Bulk upload B2ch order ************************************/

    function b2chOrderShipmentBulkOrders($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false, $essential_order = false, $dg_order = false)
    { 
        if (!$order_id || !$courier_id || !$user_id) {
            $this->error = 'Invalid Data';
            return false;
        }

        $order = $this->getByID($order_id);

        if (!$order || $order->user_id != $user_id) {
            $this->error = 'Invalid Request';
            return false;
        }

        //  customer assign awb number than customer is shipped order
        $this->CI->load->library('wallet_lib');
        if(!empty($order->awb_numbers)){
            if (!$this->CI->wallet_lib->checkAwbNumberByChildIds($order->child_id,$order->awb_numbers)) {
                $this->error = 'Awb Number Not Assign.';
                return false;
            }
        }


        //  check collectble amount 
        if (!$this->CI->wallet_lib->CheckOrderAmountCollectableLessThan($order)) {
            $this->error = $this->CI->wallet_lib->getMessageCollectableLess();
            return false;
        }

        $order_products = $this->getOrderProductsGrouped($order_id);
        
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);


        if (empty($warehouse) || empty($warehouse->zip)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        if ($warehouse->user_id != $order->user_id) {
            $this->error = 'Warehouse not matched';
            return false;
        }

        // $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, $warehouse);

        if (!$courier_id) {
            $this->error = 'No Autoship rule found';
            return false;
        }

        //check if courier is approved to user
        $this->CI->load->library('courier_lib');
        if (!$this->CI->courier_lib->isUSerApprovedToCourier($order->user_id, $courier_id)) {
            $this->error = 'Courier is inactive.';
            return false;
        }

        if ($order->fulfillment_status != 'new') {
            $this->error = 'Already Booked.';
            return false;
        }

        //check if order is serviceable by this courier
        $this->CI->load->library('pincode_lib');
        $this->CI->load->library('franchise_pincode_lib');

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPincodeServiceB2ch($user_id, $order->shipping_zip, $order->order_payment_type, strtolower($order->order_type))) {
                $this->error = 'Pincode not serviceable.';
                return false;
        }
        

        if (!$pincode_service = $this->CI->franchise_pincode_lib->getPickupServiceB2ch($warehouse->zip, $order->order_type)) {
                $this->error = 'Pickup not available.';
                return false;
        }

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        if ($user->verified == '0' || $user->verified == '2'){
            $this->error = 'Please complete your KYC in profile section.';
            return false;
        }

        $blocked_status = $this->CI->quickkyc_lib->fetchDuplicatedata($user_id);
        if($blocked_status == '1'){
           $this->error = 'Duplicate User -  Please contact to support team.';
           return false;
        }

        if ($user->is_user_heavy == '0'){
            $this->error = 'Please Enable To B2CH Status.';
            return false;
        }

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        $courier_mode = !empty($order->courier_mode) ? $order->courier_mode : '';
        if($user->is_franchise == 'yes' && empty($courier_mode)) {
            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($courier_id);
            $courier_mode = $courier->courier_type;
        }

        //add shipping details to shipping table

        if($user->is_franchise == 'yes' && $order->business_type == 'b2c_heavy') {

            if(!$order_products->order_product_id)
                false;

           
            $groupIds = $this->getB2chGroupId(); 
 
            if (!$groupIds) {
                $this->error = 'Group Id is empty.';
                return false;
            }

            $productData =  explode(',',$order_products->order_product_id);
            foreach( $productData as  $productid){
              
                $getProductData = $this->getOrderProductsById($order_id,$productid);
                $shipping_save = array(
                    'order_id' => $order_id,
                    'user_id' => $order->user_id,
                    'courier_id' => $courier_id,
                    'warehouse_id' => $warehouse_id,
                    'rto_warehouse_id' => $rto_warehouse_id,
                    'order_product_id' => $productid,
                    'parent_awb_number' => $groupIds->group_id,
                    'business_type'     =>'b2c_heavy',
                    'courier_mode' => $courier_mode,
                    'order_payment_type' => $order->order_payment_type,
                    'order_total_amount' =>!empty($getProductData[0]->product_price) ? $getProductData[0]->product_price : '',
                    'collectable_amount' =>!empty($getProductData[0]->collectible_amount) ? $getProductData[0]->collectible_amount : ''
                );
        
                $this->CI->load->library('shipping_lib');
        
                 $ship_id = $this->CI->shipping_lib->insert($shipping_save);
        
                 if(!empty($order->child_id)){
                    $child = $this->CI->orders_lib->updateChildIdShipping($order_id,$order->child_id);
                }
        
                do_action('b2chbulkshipping.new', $ship_id, $order_id);
            }

        }


        return $ship_id;
    }

    public function b2ch_bulk_order_ship_rmq($ship_id = false, $order_id = false){
        $this->CI->load->library('shipping_lib');

        if (!$ship_id && $order_id)
            return false;

        
        if (!$awb_data = $this->CI->shipping_lib->processShipmentB2ch($ship_id, true)) {
            //cancel order + shipment
           
            $this->error = $this->CI->shipping_lib->get_error();

            if($this->error == 'AirWayBillNO Already exists'){
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'new'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');
            }else{
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
            }
           
            return false;
        }

        $awb_data['shipment_id'] = $ship_id;

        // shipping charges not Found

        $shipment = $this->CI->shipping_lib->getByID($ship_id);
        if($shipment){
            $courier_fees = $shipment->courier_fees;
            if($courier_fees <= 0){
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'new','message' => 'Shipping charges not found'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
                return false;
            }

        }


    }

    // amazon uniqe order
    function uniqueOrderAmazon($orders = array(), $channel = array(), $channel_id = false)
    {

        if (!empty($orders)) {
            $uniqueArr = array();
            foreach ($orders as $key => $order) {
                $order['channel_id'] = $channel_id;
                $order['user_id'] = $channel->user_id;

                $existing = $this->CI->orders_lib->getByChannelOrderID($channel_id, $order['api_order_id']);
                if (empty($existing)) {
                    $uniqueArr[$key] = $order;
                }
                // else {
                //         return false;
                // }
            }
            return $uniqueArr;
        }
    }

     // Fetch Singal Order shopify

     function fetchSingleOrder($channel_id, $order_id)
     {
         if (!$channel_id)
             return false;
         $this->CI->load->library('channels_lib');
         if (!$channel = $this->CI->channels_lib->getByID($channel_id))
             return false;
         switch ($channel->channel)
         {
             case 'shopify':
             $config = array(
                 'channel_id' => $channel_id
             );
             $load_name = 'shopify_' . $channel_id;
             $this->CI->load->library('channels/shopify', $config, $load_name);
             $orders = $this->CI->{$load_name}->fetch_signle_order($order_id);
             break;
             default:
             return false;
         }
        //  pr($orders,1);
         if (!empty($orders))
         {
             foreach ($orders as $order)
             {
                 $order['channel_id'] = $channel_id;
                 $order['user_id'] = $channel->user_id;
                 $order_status = $order['status'];
                 unset($order['status']); // remove status from array
                 $existing = $this->CI->orders_lib->getByChannelOrderID($channel_id, $order['api_order_id']);
                 if (empty($existing))
                 {
                     if ($order_status != 'cancelled')
                     {
                         $order_id = $this->insertOrder($order);
                         do_action('orders.new', $order_id);
                         if (!empty($order['checkout_id']))
                         {
                             do_action('checkout.complete', $order['checkout_id']);
                         }
                     }
                 }
                 else
                 {
                     $update = array();
                     if ($order_status == 'cancelled')
                     {
                         $update = array(
                             'fulfillment_status' => 'cancelled',
                         );
                         $this->update($existing->id, $update);
                         do_action('order.channel_cancelled', $existing->id);
                     }
                     else
                     {
                         $update = array(
                             'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                         );
                         if ($existing->fulfillment_status == 'new')
                         {
                             $update = array(
                                 'order_amount' => !empty($order['order_amount']) ? $order['order_amount'] : '',
                                 'tax_amount' => !empty($order['tax_amount']) ? $order['tax_amount'] : '',
                                 'shipping_charges' => !empty($order['shipping_charges']) ? $order['shipping_charges'] : '',
                                 'discount' => !empty($order['discount']) ? $order['discount'] : '',
                                 'collectable_amount' => !empty($order['collectable_amount']) ? $order['collectable_amount'] : '',
                                 'shipping_fname' => !empty($order['shipping_fname']) ? $order['shipping_fname'] : '',
                                 'shipping_company_name' => !empty($order['shipping_company_name']) ? $order['shipping_company_name'] : '',
                                 'shipping_lname' => !empty($order['shipping_lname']) ? $order['shipping_lname'] : '',
                                 'shipping_address' => !empty($order['shipping_address']) ? $order['shipping_address'] : '',
                                 'shipping_address_2' => !empty($order['shipping_address_2']) ? $order['shipping_address_2'] : '',
                                 'shipping_phone' => !empty($order['shipping_phone']) ? $order['shipping_phone'] : '',
                                 'shipping_city' => !empty($order['shipping_city']) ? $order['shipping_city'] : '',
                                 'shipping_state' => !empty($order['shipping_state']) ? $order['shipping_state'] : '',
                                 'shipping_country' => !empty($order['shipping_country']) ? $order['shipping_country'] : '',
                                 'shipping_zip' => !empty($order['shipping_zip']) ? $order['shipping_zip'] : '',
                                 'package_weight' => !empty($order['package_weight']) ? $order['package_weight'] : '',
                                 'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                             );
                             if (strtolower($channel->channel) == 'shopify') {
                                 $update['products'] = $order['products'];
                             }
                         }
                         $this->insertOrder($update, $existing->id);
                     }
                 }
             }
         }
         return true;
     }

    function check_shopify_order_data($shipment_id)
    {
        if (empty($shipment_id)) {
            return false;
        }

        // Load required libraries just once optimally
        $this->CI->load->library(array(
            'courier_lib', 
            'orders_lib', 
            'shipping_lib', 
            'apps/aftership_lib', 
            'channels_lib'
        ));

        // Fetch shipment details
        $shipment = $this->CI->shipping_lib->getByID($shipment_id);
        if (empty($shipment)) {
            return false;
        }

        // Fetch courier details
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id ?? null);
        if (empty($courier)) {
            return false;
        }

        // Fetch order details
        $order = $this->CI->orders_lib->getByID($shipment->order_id ?? null);
        if (empty($order) || empty($order->api_order_id) || empty($order->channel_id)) {
            return false;
        }

        // Fetch aftership subdomain if available
        $aftership_data = $this->CI->aftership_lib->getByUserID($shipment->user_id ?? null);
        $trk_subdomain = false;
        if (!empty($aftership_data) && !empty($aftership_data->subdomain)) {
            $trk_subdomain = strtolower($aftership_data->subdomain);
        }

        // Prepare Shopify channel loading config
        $channel_id = $order->channel_id;
        $config = array(
            'channel_id' => $channel_id
        );
        $load_name = 'shopify_' . $channel_id;
        $this->CI->load->library('channels/shopify', $config, $load_name);

        // Ensure required data is available before attempting fulfillment
        if (empty($shipment->awb_number)) {
            return false;
        }

        // Attempt to fulfill the order using the Shopify integration
        $orders = $this->CI->{$load_name}->fulfill_order_new($order->api_order_id, $courier->name, $shipment->awb_number, $trk_subdomain ?? false);
        $fulfilled_error = $this->CI->{$load_name}->get_error();

        return $fulfilled_error;
    }
}





