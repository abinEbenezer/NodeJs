<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kwikfunnels extends MY_lib
{

    private $api_key;
    private $api_password;
    private $api_secret;
    private $api_host;
    private $install_type;

    public function __construct($config = false)
    {
        parent::__construct();

        if (empty($config['channel_id']))
            return false;

        if (!$this->_init_properties($config['channel_id']))
            return false;
    }

    private function _init_properties($channel_id = false)
    {
        if (!$channel_id)
            return false;

        $this->CI->db->where('id', $channel_id);
        $this->CI->db->limit(1);
        $q = $this->CI->db->get('user_channels');

        if ($q->num_rows() >= 1)
            $channel = $q->row();
        else
            return false;

        $this->api_host = $url = rtrim($channel->api_field_1, "/");
        $this->api_key = $channel->api_field_2;
        $this->api_secret = $channel->api_field_3;
        return true;
    }

    function fetchUnshippedOrders()
    {


        $url = $this->api_host . '/kwik-api/get-orders';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_USERPWD => "$this->api_key:$this->api_secret",
            CURLOPT_HTTPHEADER => array(
                "accept: application/json",
                "content-type: application/json"
            ),
        ));


        $response = curl_exec($curl);
        curl_close($curl);
        $data = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response);
        $orders = json_decode($data, true);

        $api_orders = array();
        if (!empty($orders)) {
            foreach ($orders as $order) {
                $api_order = $this->apiFormatOrder((object)$order);
                $api_orders[$api_order['api_order_id']] = $api_order;
            }
        }
        return $api_orders;
    }

    function formatPhone($phone = false)
    {
        if (!$phone)
            return false;
        $phone = preg_replace('/\D/', '', $phone);
        $phone = substr($phone, -10);
        return $phone;
    }

    function formatOrder($order = false)
    {

        if (!$order)
            return false;
        switch ($order->status) {
            case 'cancelled':
                $order_status = 'cancelled';
                break;
            default:
                $order_status = 'new';
        }

        $shipping_address = array();
        $shipping_address = $order->shipping;
        $billing_address = $order->billing;
        $api_order = array(
            'api_order_id' => $order->id,
            'order_id' => $order->id,
            'order_date' => strtotime($order->date_created),
            'order_amount' => round($order->total, 2),
            'order_payment_type' => ($order->payment_method == 'cod' ? 'COD' : 'prepaid'),
            'customer_name' => $billing_address->first_name . ' ' . $billing_address->last_name,
            'customer_phone' => $this->formatPhone(!empty($billing_address->phone) ? $billing_address->phone : (!empty($billing_address->phone) ? $billing_address->phone : '')),
            'customer_email' => $billing_address->email,
            'shipping_fname' => !empty($shipping_address->first_name) ? $shipping_address->first_name : (!empty($billing_address->first_name) ? $billing_address->first_name : ''),
            'shipping_company_name' => '',
            'shipping_lname' => !empty($shipping_address->last_name) ? $shipping_address->last_name : (!empty($billing_address->last_name) ? $billing_address->last_name : ''),
            'shipping_address' => !empty($shipping_address->address_1) ? $shipping_address->address_1 : (!empty($billing_address->address_1) ? $billing_address->address_1 : ''),
            'shipping_address_2' => !empty($shipping_address->address_2) ? $shipping_address->address_2 : (!empty($billing_address->address_2) ? $billing_address->address_2 : ''),
            'shipping_phone' => $this->formatPhone(!empty($shipping_address->phone) ? $shipping_address->phone : (!empty($billing_address->phone) ? $billing_address->phone : '')),
            'shipping_city' => !empty($shipping_address->city) ? $shipping_address->city : (!empty($billing_address->city) ? $billing_address->city : ''),
            'shipping_state' => !empty($shipping_address->state) ? $shipping_address->state : (!empty($billing_address->state) ? $billing_address->state : ''),
            'shipping_country' => 'India',
            'shipping_zip' => preg_replace('/\D/', '', !empty($shipping_address->postcode) ? $shipping_address->postcode : (!empty($billing_address->postcode) ? $billing_address->postcode : '')),
            'order_tags' => '',
            'applied_tags' => '',
            'products' => array(),
            'status' => $order_status,
            'shipping_charges' => !empty($order->total_shipping) ? $order->total_shipping : '0',
            'discount' => !empty($order->total_discount) ? $order->total_discount : '0',
        );
        foreach ($order->line_items as $product) {
            $api_order['products'][] = array(
                'product_name' => preg_replace("/&#?[a-z0-9]{2,8};/i", "", $product->name),
                'product_qty' => $product->quantity,
                'product_sku' => '',
                'product_price' => round($product->subtotal, 2),
            );
        }
        return $api_order;
    }
    function processWebookOrders($data = false, $headers = false)
    {
        $return = array();
        $orders = json_decode($data);
       
        $api_orders = array();
        if (!empty($orders)) {
            $api_order = $this->formatOrder($orders);
            $api_orders[$api_order['api_order_id']] = $api_order;
        }
        //pr($api_orders);exit();
       return $api_orders;
    }


    function apiFormatOrder($order = false)
    {

        if (!$order)
            return false;
        $payment_details = (object)$order->payment_details;
        switch ($order->status) {
            case 'cancelled':
                $order_status = 'cancelled';
                break;
            default:
                $order_status = 'new';
        }

        $shipping_address = array();
        $shipping_address = (object) $order->shipping_address;
        $billing_address = (object) $order->billing_address;
        $api_order = array(
            'api_order_id' => $order->order_number,
            'order_id' => $order->order_number,
            'order_date' => strtotime($order->created_at),
            'order_amount' => round($order->subtotal, 2),
            'order_payment_type' => ($payment_details->method_id == 'cod' ? 'COD' : 'prepaid'),
            'customer_name' => $billing_address->first_name . ' ' . $billing_address->last_name,
            'customer_phone' => $this->formatPhone(!empty($billing_address->phone) ? $billing_address->phone : (!empty($billing_address->phone) ? $billing_address->phone : '')),
            'customer_email' => $billing_address->email,
            'shipping_fname' => !empty($shipping_address->first_name) ? $shipping_address->first_name : (!empty($billing_address->first_name) ? $billing_address->first_name : ''),
            'shipping_company_name' => '',
            'shipping_lname' => !empty($shipping_address->last_name) ? $shipping_address->last_name : (!empty($billing_address->last_name) ? $billing_address->last_name : ''),
            'shipping_address' => !empty($shipping_address->address_1) ? $shipping_address->address_1 : (!empty($billing_address->address_1) ? $billing_address->address_1 : ''),
            'shipping_address_2' => !empty($shipping_address->address_2) ? $shipping_address->address_2 : (!empty($billing_address->address_2) ? $billing_address->address_2 : ''),
            'shipping_phone' => $this->formatPhone(!empty($shipping_address->phone) ? $shipping_address->phone : (!empty($billing_address->phone) ? $billing_address->phone : '')),
            'shipping_city' => !empty($shipping_address->city) ? $shipping_address->city : (!empty($billing_address->city) ? $billing_address->city : ''),
            'shipping_state' => !empty($shipping_address->formated_state) ? $shipping_address->formated_state : (!empty($billing_address->formated_state) ? $billing_address->formated_state : ''),
            'shipping_country' => 'India',
            'shipping_zip' => preg_replace('/\D/', '', !empty($shipping_address->postcode) ? $shipping_address->postcode : (!empty($billing_address->postcode) ? $billing_address->postcode : '')),
            'products' => array(),
            'status' => $order_status,
            'shipping_charges' => !empty($order->total_shipping) ? $order->total_shipping : '0',
            'discount' => !empty($order->total_discount) ? $order->total_discount : '0',
        );
        foreach ($order->line_items as $product) {

            $product = (object)$product;
            $api_order['products'][] = array(
                'product_name' => preg_replace("/&#?[a-z0-9]{2,8};/i", "", $product->product_name),
                'product_qty' => $product->quantity,
                'product_sku' => '',
                'product_price' => round($product->price, 2),
            );
        }
        return $api_order;
    }

    function fetchAbandonedCheckouts($limit = 250)
    {       
          $url = $this->api_host . '/kwik-api/abandoncart-details';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_USERPWD => "$this->api_key: $this->api_secret",
            CURLOPT_HTTPHEADER => array(
                "accept: application/json",
                "content-type: application/json"
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $data = preg_replace('/[\x00-\x1F\x80-\xFF]/','', $response);
        $orders = json_decode($data);
        $api_orders = array();
        if (!empty($orders)) {
            foreach ($orders as $order) {
             
              $api_order = $this->formatCheckouts($order);
                $api_orders[] = (object)$api_order; 
            }
        }
      
            return $api_orders;
        
    }
    
    function formatCheckouts($checkout = false)
    {
    
        $api_order = array(
            'id' => $checkout->id,
            'created_at' => $checkout->create_at,
            'email' => $checkout->email,
            'total_price' => round($checkout->cart_total, 2),
            'order_payment_type' => '',
            'completed' => !empty($checkout->completed_at) ? '1' : '0',
            'abandoned_checkout_url' => $checkout->checkout_url,
            'gateway' => '',
        );
        $api_order['shipping_address']['first_name'] = !empty($checkout->shipping_first_name) ? $checkout->shipping_first_name : (!empty($checkout->billing_first_name) ? $checkout->billing_first_name : '');
        $api_order['shipping_address']['company'] = !empty($checkout->shipping_company) ? $checkout->shipping_company : (!empty($checkout->billing_company) ? $checkout->billing_company : '');
        $api_order['shipping_address']['last_name'] = !empty($checkout->shipping_last_name) ? $checkout->shipping_last_name : (!empty($checkout->billing_last_name) ? $checkout->billing_last_name : '');
        $api_order['shipping_address']['address1'] = !empty($checkout->shipping_address_1) ? $checkout->shipping_address_1 : (!empty($checkout->billing_address_1) ? $checkout->billing_address_1 : '');
        $api_order['shipping_address']['address2'] = !empty($checkout->shipping_address_2) ? $checkout->shipping_address_2 : (!empty($checkout->billing_address_2) ? $checkout->billing_address_2 : '');
        $api_order['shipping_address']['phone'] = $this->formatPhone(!empty($checkout->billing_phone) ? $checkout->billing_phone : '');
        $api_order['shipping_address']['city'] =  !empty($checkout->shipping_city) ? $checkout->shipping_city : (!empty($checkout->billing_city) ? $checkout->billing_city : '');
        $api_order['shipping_address']['province'] =  !empty($checkout->shipping_state) ? $checkout->shipping_state : (!empty($checkout->billing_state) ? $checkout->billing_state : '');
        $api_order['shipping_address']['country'] =  !empty($checkout->shipping_country) ? $checkout->shipping_country : (!empty($checkout->billing_country) ? $checkout->billing_country : '');
        $api_order['shipping_address']['zip'] = preg_replace('/\D/', '',  !empty($checkout->shipping_postcode) ? $checkout->shipping_postcode : (!empty($checkout->billing_postcode) ? $checkout->billing_postcode : ''));
        $api_order['shipping_address'] = (object)$api_order['shipping_address'];
        foreach ($checkout->product_details as $product) {
            $api_order['line_items'][] = (object) array(
                'title' => $product->product_name,
                        'quantity' => $product->quantity,
                        'sku' => '',
                        'price' => '',
                
            );
        }

        return $api_order;
    }
       
}
