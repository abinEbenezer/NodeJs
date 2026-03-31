<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Storehippo extends MY_lib {

    private $api_host;
    private $api_secret;

    public function __construct($config = false) {
        parent::__construct();

        if (empty($config['channel_id']))
            return false;

        if (!$this->_init_properties($config['channel_id']))
            return false;
    }

    private function _init_properties($channel_id = false) {
        if (!$channel_id)
            return false;

        $this->CI->db->where('id', $channel_id);
        $this->CI->db->limit(1);
        $q = $this->CI->db->get('user_channels');

        if ($q->num_rows() >= 1)
            $channel = $q->row();
        else
            return false;

        $this->api_host = $url = $channel->api_field_1;
        $this->api_secret = $channel->api_field_2;

        return true;
    }

    function fetchUnshippedOrders($limit = 250, $last_order_date = false)
    {
        $postdata = array(
            'limit' => $limit,
            'start' => 0,
            'sort' => '-created_on',
            'filters' => array(
                array(
                    'field' => 'status',
                    'operator' => 'equal',
                    'value' => 'open',
                ),
            )
        );
        if (!empty($last_order_date)) {
            $postdata['filters'][] = array(
                'field' => '_id',
                'operator' => 'greater_than',
                'value' => $last_order_date
                    )
            ;
        }


        $postdata = http_build_query($postdata);
        $api_url = "https://{$this->api_host}.storehippo.com/api/1.1/entity/ms.orders?" . $postdata;
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $api_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "access-key: {$this->api_secret}"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $orders = json_decode($response);
        $api_orders = array();
        if (!empty($orders->data) && is_array($orders->data)) {
            foreach ($orders->data as $order) {
                $api_order = $this->formatOrder($order);
                $api_orders[$api_order['api_order_id']] = $api_order;
            }
        }
        return $api_orders;
    }

    function formatPhone($phone = false) {
        if (!$phone)
            return false;
        $phone = preg_replace('/\D/', '', $phone);
        $phone = substr($phone, -10);
        return $phone;
    }

    function formatOrder($order = false) {
        if (!$order)
            return false;

        switch (strtolower($order->financial_status)) {
            case 'pending':
                $pay_method = 'COD';
                break;
            case 'paid':
                $pay_method = 'prepaid';
                break;
            default:
                $pay_method = 'COD';
        }

        switch (strtolower($order->status)) {
            case 'open':
                $order_status = 'new';
                break;
            default:
                $order_status = 'new';
        }

        $collectibleAmount = 0;
        if(strtolower($pay_method) == 'cod'){
            // if($order->total_outstanding > 0){
            //     $collectibleAmount = $order->total_outstanding;
            // }else{
                $collectibleAmount = $order->total;
            // }
        }

        $api_order = array(
            'api_order_id' => $order->_id,
            'order_id' => $order->order_id,
            'order_date' => strtotime($order->created_on),
            'order_amount' => round($order->total, 2),
            'collectable_amount'=> $collectibleAmount,
            'order_payment_type' => $pay_method,
            'customer_name' => $order->shipping_address->full_name,
            'customer_phone' => $this->formatPhone($order->shipping_address->phone),
            'customer_email' => $order->email,
            'shipping_fname' => $order->shipping_address->full_name,
            'shipping_company_name' => '',
            'shipping_lname' => '',
            'shipping_address' => $order->shipping_address->address,
            'shipping_address_2' => '',
            'shipping_phone' => $this->formatPhone($order->shipping_address->phone),
            'shipping_city' => $order->shipping_address->city,
            'shipping_state' => $order->shipping_address->state,
            'shipping_country' => $order->shipping_address->country,
            'shipping_zip' => preg_replace('/\D/', '', $order->shipping_address->zip),
            'package_weight' =>  !empty($order->items[0]->weight) ? $order->items[0]->weight : '0',
            'products' => array(),
            'status' => $order_status
        );
        foreach ($order->items as $product) {
            $api_order['products'][] = array(
                'product_name' => $product->name,
                'product_qty' => $product->quantity,
                'product_sku' => $product->sku,
                'product_weight' => !empty($product->weight) ? $product->weight : '0',
                'product_price' => round($product->total, 2),
            );
        }
        return $api_order;
    }

}
