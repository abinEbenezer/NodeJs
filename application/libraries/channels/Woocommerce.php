<?php

defined('BASEPATH') or exit('No direct script access allowed');

use Automattic\WooCommerce\Client;

class Woocommerce extends MY_lib
{

    private $channel;
    private $api_host;
    private $consumer_key;
    private $consumer_secret;
    private $woocommerce;

    public function __construct($config = false)
    {
        parent::__construct();

        if (empty($config['channel_id']))
            return false;

        if (!$this->_init_properties($config['channel_id']))
            return false;
        try {
            $this->woocommerce = new Client($this->api_host, $this->consumer_key, $this->consumer_secret, ['version' => 'wc/v3', 'timeout' => '90', 'verify_ssl' => false]);
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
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

        $this->channel = $channel;
        $this->api_host = $channel->api_field_1;
        $this->consumer_key = $channel->api_field_2;
        $this->consumer_secret = $channel->api_field_3;

        return true;
    }

    function processWebookOrders($data = false, $headers = false)
    {

        //validate webhook token 

        $headers = array_change_key_case($headers, CASE_LOWER);
        if (!array_key_exists('x-wc-webhook-signature', $headers))
            return false;


        $hmac_header = $headers['x-wc-webhook-signature'];
        $calculated_hmac = base64_encode(hash_hmac('sha256', $data, $this->consumer_secret, true));
        $verified = hash_equals($hmac_header, $calculated_hmac);

        if (!$verified)
            return false;

        $return = array();
        if ($order = $this->formatOrder(json_decode($data)))
            $return[] = $order;

        return $return;
    }

    function fetchUnshippedOrders($limit = 250)
    {
        $user_status = explode(',', $this->channel->status_to_fetch);
        $filters = ['page' => 1, 'per_page' => '100', 'order' => 'desc', 'orderby' => 'date', 'status' => $user_status, 'consumer_key' => $this->consumer_key, 'consumer_secret' => $this->consumer_secret];

        try {
            $orders = $this->woocommerce->get('orders', $filters);
            $api_orders = array();
            if (!empty($orders)) {
                foreach ($orders as $order) {
                    if ($api_order = $this->formatOrder($order))
                        $api_orders[$api_order['api_order_id']] = $api_order;
                }
            }

            return $api_orders;
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    function formatPhone($phone = false)
    {
        if (!$phone)
            return false;
        $phone = preg_replace('/\D/', '', $phone);
        $phone = substr($phone, -10);
        return $phone;
    }

    function createOrderWebhook($url = false, $order_status = false)
    {
        $post_data = array(
            'name' => 'XpressbeesWebHook Order Create',
            'topic' => 'order.created',
            'delivery_url' => $url,
            'secret' => $this->consumer_secret,
            'consumer_key' => $this->consumer_key,
            'consumer_secret' => $this->consumer_secret
        );

        if ($order_status == 'cancelled') {
            $post_data['topic'] = 'order.updated';
            $post_data['name'] = 'XpressbeesWebHook Order Update';
        }

        try {
            $query_String = array(
                'consumer_key' => $this->consumer_key,
                'consumer_secret' => $this->consumer_secret
            );
            $query_String = http_build_query($query_String);
            $webhook = $this->woocommerce->post('webhooks?' . $query_String, $post_data);
        } catch (Exception $e) {
            echo $e->getMessage();
            return false;
        }

        return true;
    }

    function formatOrder($order = false)
    {
        if (!$order)
            return false;


        $status_to_match = explode(',', $this->channel->status_to_fetch);


        $order->status = strtolower($order->status);

        if (in_array($order->status, $status_to_match)) {
            $order_status = 'new';
        } elseif ($order->status == 'cancelled') {
            $order_status = 'cancelled';
        } else {
            return false;
        }

        $cod_status_to_match = explode(',', $this->channel->cod_titles);
        $prepaid_status_to_match = explode($this->channel->prepaid_separator, $this->channel->prepaid_titles);

        $order->payment_method_title = strtolower($order->payment_method_title);

        if (in_array(trim($order->payment_method_title), $cod_status_to_match)) {
            $payment_type = 'COD';
        } elseif (in_array(trim($order->payment_method_title), $prepaid_status_to_match)) {
            $payment_type = 'prepaid';
        } else {
            $payment_type = 'COD';
        }

        $cod_charges =  '0';

        if (!empty($order->fee_lines)) {
            foreach ($order->fee_lines as $fl) {
                if (strtolower($fl->name) == 'cash on delivery' || 'COD Charge (Make online payment and get 20/- discount)') {
                    $cod_charges = $fl->total;
                }
            }
        }

        $collectibleAmount = 0;
        if(strtolower($payment_type) == 'cod'){
            // if($order->total_outstanding > 0){
            //     $collectibleAmount = $order->total_outstanding;
            // }else{
                $collectibleAmount = $order->total;
            // }
        }
        $billing_shipping_data = $this->formatCityStateWooCom($order);
    
        $shipping_city = !empty($billing_shipping_data['shipping_city'])?$billing_shipping_data['shipping_city']:"";
        $shipping_state = !empty($billing_shipping_data['shipping_state'])?$billing_shipping_data['shipping_state']:"";

        $weight='';
        if(!empty($order->weight))
        {
            $weight=$order->weight*1000;
        }
        $api_order = array(
            'api_order_id' => $order->id,
            'order_id' => $order->number,
            'order_date' => strtotime($order->date_created),
            'order_amount' => round($order->total, 2),
            'collectable_amount'=> $collectibleAmount,
            'order_payment_type' => $payment_type,
            'customer_name' => (!empty($order->shipping->first_name) ? $order->shipping->first_name : $order->billing->first_name) . ' ' . (!empty($order->shipping->last_name) ? $order->shipping->last_name : $order->billing->last_name),
            'customer_phone' => $this->formatPhone(!empty($order->shipping->phone) ? $order->shipping->phone : $order->billing->phone),
            'customer_email' => !empty($order->shipping->email) ? $order->shipping->email : $order->billing->email,
            'shipping_fname' => !empty($order->shipping->first_name) ? $order->shipping->first_name : $order->billing->first_name,
            'shipping_company_name' => !empty($order->shipping->company) ? $order->shipping->company : $order->billing->company,
            'shipping_lname' => !empty($order->shipping->last_name) ? $order->shipping->last_name : $order->billing->last_name,
            'shipping_address' => !empty($order->shipping->address_1) ? $order->shipping->address_1 : $order->billing->address_1,
            'shipping_address_2' => !empty($order->shipping->address_2) ? $order->shipping->address_2 : $order->billing->address_2,
            'shipping_phone' => $this->formatPhone(!empty($order->shipping->phone) ? $order->shipping->phone : $order->billing->phone),
            'shipping_city' => !empty($order->shipping->city) ? $order->shipping->city : $order->billing->city,
            'shipping_state' => !empty($order->shipping->state) ? $order->shipping->state : $order->billing->state,
            'shipping_country' => !empty($order->shipping->country) ? $order->shipping->country : $order->billing->country,
            'shipping_zip' => preg_replace('/\D/', '', !empty($order->shipping->postcode) ? $order->shipping->postcode : $order->billing->postcode),
            'package_length' => 10,
            'package_breadth' => 10,
            'package_height' =>10,
            'package_weight' => !empty($weight)?$weight:500,
            'package_volumatic_weight' => "",
            'shipping_charges' => round($order->shipping_total, 2),
            'cod_charges' => round($cod_charges, 2),
            'discount' => round($order->discount_total, 2),
            'products' => array(),
            'status' => $order_status,
            'order_source' => "Woocommerce",
        );

        foreach ($order->line_items as $product) {
            $variant = array();
            if (!empty($product->meta_data)) {
                foreach ($product->meta_data as $m_data) {
                    if (substr($m_data->key, 0, 1) != '_') {
                        $variant[] = $m_data->value;
                    }
                }
            }
            $api_order['products'][] = array(
                'product_name' => $product->name,
                'product_qty' => $product->quantity,
                'product_sku' => $product->sku,
                //'product_weight' => $product->grams,
               // 'product_price' => round(($product->total + $product->total_tax) / $product->quantity, 2),
                'product_price' => round(($product->total + $product->total_tax), 2),
            );
        }
        if(!empty($order->weight))
        {
            $api_order['package_volumatic_weight'] = $this->calcvolumaticweight($order->line_items);
            $product_dimensions = $this->proddimension($order->line_items);
            $package_length = array();
            $package_breadth = array();
            $package_height = 0;
            foreach($product_dimensions as $dim)
            {
                $package_length []= !empty($dim['length'])?$dim['length']:10;
                $package_breadth [] = !empty($dim['width'])?$dim['width']:10;
                $package_height += !empty($dim['height'])?(int)$dim['height']:0;
            }
            $api_order['package_length']=!empty($package_length)?round(max($package_length),2):10;
            $api_order['package_breadth']=!empty($package_breadth)?round(max($package_breadth),2):10;
            $api_order['package_height']=!empty($package_height)?round($package_height):10;
        }
        return $api_order;
    }

    function calcvolumaticweight($products)
    {
        $volume =0;
        foreach ($products as $product)
        {
            $prod = $this->woocommerce->get('products/'.$product->product_id);
            $vw=(int)$prod->dimensions->length*(int)$prod->dimensions->width*(int)$prod->dimensions->height;
            $volume +=$vw/5000;
        }
        return round($volume,2);
    }
    function proddimension($products)
    {
        $dimension =array();
        foreach ($products as $product)
        {
            $prod = $this->woocommerce->get('products/'.$product->product_id);
            $ht=(float)$prod->dimensions->height;
            $dimenarray=array(
                    'length'=>!empty($prod->dimensions->length)?$prod->dimensions->length:'',
                     'width'=>!empty($prod->dimensions->width)?$prod->dimensions->width:'',
                     'height'=>!empty($ht)?(int)$ht*(int)$product->quantity:'',
                     'qty'=>$product->quantity,
                );
            $dimension []=$dimenarray;
        }
        return $dimension;
    }

    function fulfill_order($order_id = false, $status = false, $tracking_no = false)
    {
        if (!$order_id) {
            $this->error = 'Invalid Data';
            return false;
        }


        $status_to_push = false;

        $push_statuses = (!empty($this->channel->push_status_multiple)) ? json_decode($this->channel->push_status_multiple) : false;

        if (!$push_statuses) {
            $this->error = 'No Push Status Defined';
            return false;
        }


        switch (strtolower($status)) {
            case 'booked':
                $status_to_push = (!empty($push_statuses->booked)) ? $push_statuses->booked : false;
                break;
            case 'in transit':
                $status_to_push = (!empty($push_statuses->in_transit)) ? $push_statuses->in_transit : false;
                break;
            case 'delivered':
                $status_to_push = (!empty($push_statuses->delivered)) ? $push_statuses->delivered : false;
                break;
            case 'rto':
                $status_to_push = (!empty($push_statuses->rto)) ? $push_statuses->rto : false;
                break;
        }

        if (!$status_to_push) {
            $this->error = $status . ' status not available for push';
            return false;
        }

        $post_data = array(
            'status' => $status_to_push,
            "meta_data"=> array(
                array(
                    "key"=> "carrier",
                    "value"=> "Xpressbees"
                ),
                array(
                    "key"=> "tracking_number",
                    "value"=> $tracking_no,
                ),
                array(
                    "key"=> "tracking_status",
                    "value"=> $status,
                ),
                ),
            );

        try {
            $query_String = array(
                'consumer_key' => $this->consumer_key,
                'consumer_secret' => $this->consumer_secret
            );
            $query_String = http_build_query($query_String);
            $update = $this->woocommerce->put('orders/' . $order_id . '?' . $query_String, $post_data);
        
        } catch (Exception $e) {
            $this->error =  $e->getMessage();
            return false;
        }
        return true;
    }
    function formatCityStateWooCom($order)
    {

         $formatdata = array();
         $cityStateData = array();
         $shipping_city = $shipping_state = "";
       
        $shipping_zip = preg_replace('/\D/', '', !empty($order->shipping->postcode) ? $order->shipping->postcode : (!empty($order->billing->postcode) ? $order->billing->postcode : ''));
       
        if(!empty($shipping_zip)){
             $this->CI->db->where('pincode', $shipping_zip);
             $this->CI->db->limit(1);
             $q = $this->CI->db->get('pincodes');
             $cityStateData = $q->row_array();
         }

        $shipping_city = !empty( $cityStateData['city']) ?  $cityStateData['city'] : '';
        $shipping_state = !empty($cityStateData['state_code']) ? $cityStateData['state_code'] :  '';
        $formatdata['shipping_city'] = $shipping_city;
        $formatdata['shipping_state'] = $shipping_state;

        return $formatdata;
    }

    function manuallyfetchUnshippedOrders($limit = 100, $page = false)
    {
        $user_status = explode(',', $this->channel->status_to_fetch);
        $filters = ['page' => $page,  'per_page' => '100', 'order' => 'desc', 'orderby' => 'date', 'status' => $user_status, 'consumer_key' => $this->consumer_key, 'consumer_secret' => $this->consumer_secret];
        try
        {
            $orders = $this->woocommerce->get('orders', $filters);
            $api_orders = array();
            if (!empty($orders))
            {
                foreach ($orders as $order)
                {
                    if ($api_order = $this->formatOrder($order))
                        $api_orders[$api_order['api_order_id']] = $api_order;
                }
            }
            return $api_orders;
        }
        catch (Exception $e)
        {
            $this->error = $e->getMessage();
            return false;
        }
    }
}
?>