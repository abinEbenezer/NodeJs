<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kartrocket extends MY_lib
{

    private $api_host;
    private $api_secret;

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

        $this->api_host = $url = $channel->api_field_1;
        $this->api_secret = $channel->api_field_2;

        return true;
    }

    function fetchUnshippedOrders($last_order_date = false)
    {

        $status_array = array('17', '19'); //19 for prepaid , 17 for cod

        $all_orders = array();

        foreach ($status_array as $statu_no) {
            $postdata = array(
                'route' => 'feed/web_api/orders',
                'key' => $this->api_secret,
                'version' => '2',
                'order_status_id' => $statu_no,
            );
            if ($last_order_date) {
                $postdata['date_from'] = $last_order_date;
            }

            $postdata = http_build_query($postdata);

            $api_url = $this->api_host . "/index.php?" . $postdata;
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
                    "content-type: application/x-www-form-urlencoded"
                ),
            ));
            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);
            $orders = json_decode($response);


            if ($orders->success != '1')
                return false;

            if (!empty($orders->orders)) {
                $all_orders = array_merge($all_orders, $orders->orders);
            }
        }


        $api_orders = array();
        if (!empty($all_orders)) {
            foreach ($all_orders as $order) {
                $api_order = $this->formatOrder($order);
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

        switch (strtolower($order->payment_code)) {
            case 'cod':
                $pay_method = 'COD';
                break;
            default:
                $pay_method = 'prepaid';
        }

        $cod_charges =  '0';
        $shipping_charges = '0';
        
        if (!empty($order->order_total)) {
            foreach ($order->order_total as $total) {
                if (strtolower($total->code) == 'transection'){
                    $cod_charges = $total->value;
                }
                if (strtolower($total->code) == 'shipping'){
                    $shipping_charges = $total->value;
                }
            }
        }


        $api_order = array(
            'api_order_id' => $order->order_id,
            'order_id' => $order->order_id,
            'order_date' => strtotime($order->date_added),
            'order_amount' => round($order->total, 2),
            'order_payment_type' => $pay_method,
            'customer_name' => $order->firstname . ' ' . $order->lastname,
            'customer_phone' => $this->formatPhone($order->mobile),
            'customer_email' => $order->email,
            'shipping_fname' => $order->shipping_firstname,
            'shipping_company_name' => '',
            'shipping_lname' => $order->shipping_lastname,
            'shipping_address' => $order->shipping_address_1,
            'shipping_address_2' => $order->shipping_address_2,
            'shipping_phone' => $this->formatPhone($order->shipping_mobile),
            'shipping_city' => $order->shipping_city,
            'shipping_state' => $order->shipping_zone,
            'shipping_country' => $order->shipping_country,
            'shipping_zip' => preg_replace('/\D/', '', $order->shipping_postcode),
            'package_weight' => !empty($order->weight) ? ((float) $order->weight) * 1000 : '',
            'cod_charges' => round($cod_charges, 2),
            'shipping_charges' => round($shipping_charges, 2),
            'products' => array(),
            'status' => 'new'
        );
        foreach ($order->order_product as $product) {
            $single_price = 0;
            if($product->total > 0 && $product->quantity > 0)
            {
                $single_price = $product->total / $product->quantity;
            }
            $api_order['products'][] = array(
                'product_name' => $product->name,
                'product_qty' => $product->quantity,
                'product_sku' => $product->sku,
                'product_weight' => '',
                'product_price' => round($single_price, 2),
            );
        }
        return $api_order;
    }

    function fulfill_order($order_id = false, $courier = false, $tracking_no = false)
    {
        if (!$order_id || !$courier || !$tracking_no) {
            $this->error = 'Invalid Data';
            return false;
        }


        $postdata = array(
            'route' => 'feed/web_api/updateorders',
            'key' => $this->api_secret,
            'version' => '2',
            'order_id' => $order_id,
            'order_status_id' => '18',
            'courier_company' => $courier,
            'awb_number' => $tracking_no
        );


        $postdata = http_build_query($postdata);

        $api_url = $this->api_host . "/index.php?" . $postdata;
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
                "content-type: application/x-www-form-urlencoded"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $orders = json_decode($response);


        return true;
    }
}
