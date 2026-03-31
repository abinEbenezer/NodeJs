<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Magento2 extends MY_lib
{

    private $api_host;
    private $api_consumer;
    private $api_consumer_secret;
    private $api_access_token;
    private $api_access_token_secret;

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
        $this->channel = $channel;
        $this->api_host = $url = rtrim($channel->api_field_1, "/");
        $this->api_consumer = $channel->api_field_2;
        $this->api_consumer_secret = $channel->api_field_3;
        return true;
    }

    function fetchUnshippedOrders($limit = 250, $after_time = false)
    {

        $user_status = explode(',', $this->channel->status_to_fetch);
        $api_orders = array();
        $postdata = array(
            'searchCriteria' => array(
                'currentPage' => '1',
                'pageSize' => $limit,
                'sort_orders' => array(
                    array(
                        'direction' => 'desc',
                        'field' => 'created_at'
                    )
                ),           
            )
        );

        if (!empty($user_status)){
        foreach ($user_status as $key => $value) {
            $postdata['searchCriteria']['filterGroups'][0]['filters'][$key] = array(
                             'field' => 'status',
                             'value' => $value,
                             'condition_type' => 'eq'
                
                     
                 );
             }
        }
        if (!empty($after_time)) {
            $postdata['searchCriteria']['filterGroups'][] = array(
                'filters' => array(
                    array(
                        'field' => 'created_at',
                        'value' => $after_time,
                        'condition_type' => 'gteq'
                    ),
                )
            );
        }
        $postdata = http_build_query($postdata);
        $api_url = $this->api_host."/rest/V1/orders?" . $postdata;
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
               "Authorization: Bearer " . json_decode($this->token())
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $orders = json_decode($response);
         if (!empty($orders->items)) {
            foreach ($orders->items as $order) {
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

        $status_to_match = explode(',', $this->channel->status_to_fetch);
        $order->status = strtolower($order->status);

        if ($order->status == 'canceled') {

            $order_status = 'cancelled';
        } else if (in_array($order->status, $status_to_match)) {

            $order_status = 'new';
        } else {
            return false;
        }
        $cod_status_to_match = explode(',', $this->channel->cod_titles);
        $prepaid_status_to_match = explode($this->channel->prepaid_separator, $this->channel->prepaid_titles);

        $payment_method_title = strtolower($order->payment->additional_information[0]);
        if (in_array(trim($payment_method_title), $cod_status_to_match)) {
            $pay_method = 'COD';
        } elseif (in_array(trim($payment_method_title), $prepaid_status_to_match)) {
            $pay_method = 'prepaid';
        } else {
            $pay_method = 'COD';
        }

        $collectibleAmount = 0;
        if(strtolower($pay_method) == 'cod'){
            // if($order->total_outstanding > 0){
            //     $collectibleAmount = $order->total_outstanding;
            // }else{
                $collectibleAmount = $order->grand_total;
            // }
        }

        $shipping_address = array();
        if (!empty($order->extension_attributes->shipping_assignments[0]->shipping->address))
            $shipping_address = $order->extension_attributes->shipping_assignments[0]->shipping->address;

        $shipping_address = (object) $shipping_address;
        $billing_address = (object) $order->billing_address;
        $api_order = array(
            'api_order_id' => $order->entity_id,
            'order_id' => $order->increment_id,
            'order_date' => strtotime($order->created_at),
            'order_amount' => round($order->grand_total, 2),
            'collectable_amount'=> $collectibleAmount,
            'shipping_charges' => isset($order->shipping_amount) ? round($order->shipping_amount, 2) : '0',
            'discount' => isset($order->discount_amount) ? round($order->discount_amount, 2) : '0',
            'order_payment_type' => $pay_method,
            'customer_name' => !empty($order->customer_firstname) ? $order->customer_firstname : (!empty($order->customer_lastname) ? $order->customer_lastname : ''),
            'customer_phone' => $this->formatPhone(!empty($shipping_address->telephone) ? $shipping_address->telephone : (!empty($order->billing_address->telephone) ? $order->billing_address->telephone : '')),
            'customer_email' => $order->customer_email,
            'shipping_fname' => !empty($shipping_address->firstname) ? $shipping_address->firstname : (!empty($order->billing_address->firstname) ? $order->billing_address->firstname : ''),
            'shipping_company_name' => '',
            'shipping_lname' => !empty($shipping_address->lastname) ? $shipping_address->lastname : (!empty($order->billing_address->lastname) ? $order->billing_address->lastname : ''),
            'shipping_address' => !empty($shipping_address->street[0]) ? $shipping_address->street[0] : (!empty($order->billing_address->street[0]) ? $order->billing_address->street[0] : ''),
            'shipping_address_2' => !empty($shipping_address->street[1]) ? $shipping_address->street[1] : (!empty($order->billing_address->street[1]) ? $order->billing_address->street[1] : ''),
            'shipping_phone' => $this->formatPhone(!empty($shipping_address->telephone) ? $shipping_address->telephone : (!empty($order->billing_address->telephone) ? $order->billing_address->telephone : '')),
            'shipping_city' => !empty($shipping_address->city) ? $shipping_address->city : (!empty($order->billing_address->city) ? $order->billing_address->city : ''),
            'shipping_state' => !empty($shipping_address->region) ? $shipping_address->region : (!empty($order->billing_address->region) ? $order->billing_address->region : ''),
            'shipping_country' => 'India',
            'shipping_zip' => preg_replace('/\D/', '', !empty($shipping_address->postcode) ? $shipping_address->postcode : (!empty($order->billing_address->postcode) ? $order->billing_address->postcode : '')),
            'package_weight' => 0, // $order->weight,
            'products' => array(),
            'status' => $order_status
        );

        foreach ($order->items as $product) {
            if ($product->row_total == 0) {
                continue;
            }
            $api_order['products'][] = array(
                'product_id' => $product->item_id,
                'product_name' => $product->name,
                'product_qty' => $product->qty_ordered,
                'product_sku' => $product->sku,
                'product_weight' => 0, //$product->weight,
                'product_price' => round($product->row_total_incl_tax, 2),
            );
        }
        return $api_order;
    }

    function token()
    {
        $userData = array("username" => $this->api_consumer, "password" => $this->api_consumer_secret);
        $ch = curl_init($this->api_host."/rest/V1/integration/admin/token");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($userData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", 
            "Content-Lenght: " . strlen(json_encode($userData))));
        return $token = curl_exec($ch);
    }

    function productFeed($limit = 250)
    {
        try {
            $postdata['searchCriteria']['page_size'] = $limit;
            $postdata = http_build_query($postdata);
            $api_url = $this->api_host."/rest/V1/products?" . $postdata;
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
                "Authorization: Bearer " . json_decode($this->token())
                ),
            ));
                    $response = curl_exec($curl);
                    $err = curl_error($curl);
                    curl_close($curl);

                    $products = json_decode($response);

                $api_products = array();
                if (!empty($products->items)) {
                        foreach ($products->items as $product) {
                            $api_product = $this->formatProduct($product);
                            $api_products[$api_product['parent_product_id']] = $api_product;
                        }
                    } 
                return $api_products;
                
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    function formatProduct($product)
    {

        $productData = $product;
        $data['parent_product_id'] = $productData->id;
        $data['product_id'] = $productData->id;
        $data['product_image'] = isset($productData->media_gallery_entries[0]->file) ? str_replace('/index.php','',$this->api_host).'/pub/media/catalog/product'.$productData->media_gallery_entries[0]->file : '';
        $data['product_name'] = isset($productData->name) ? $productData->name : ''; 
        $data['product_weight'] = isset($productData->weight) ? $productData->weight : '';
        $data['product_sku'] = isset($productData->sku) ? $productData->sku : '';
        $data['product_price'] = isset($productData->price) ? $productData->price : ''; 
        return $data;
    }
    
    function fulfill_order($api_order_id = false, $couriername = false, $awb_number = false)
    {
        if(empty($this->token())){
            $this->error =  "Possible reasons include Access Denied,Unauthorized";
            return false;
        }
        if (empty($api_order_id) && empty($couriername) && empty($awb_number)){
            return false;
        }

        try {
            $entity_id = $api_order_id; 
              $commentData = array(
               'id' => $entity_id, //order_id
               'statusHistory' => array(
                   'comment' => "AWB : ".$awb_number." <br> Courier Name : ".$couriername,
                   'entity_id' => null,
                   'parent_id' => $entity_id, //order_id
                   'entity_name' => 'order',
                   'status' => 'complete', //assign new status to order
               )
           ); 
        
           $commentData = json_encode($commentData,true);
          $orderStatusApiUrl = $this->api_host . "/rest/V1/orders/".$api_order_id."/comments";
          
           $ch = curl_init();
           curl_setopt($ch, CURLOPT_URL,$orderStatusApiUrl);
           curl_setopt($ch, CURLOPT_POST, 1);
           curl_setopt($ch, CURLOPT_POSTFIELDS, $commentData );
           curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
           curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Authorization: Bearer " . json_decode($this->token()))); 
           $response = json_decode(curl_exec($ch));
           if (!empty($response->message)) {
               $this->error = $response->message;
               return false;
           }
           return true;
        } catch (Exception $e) {
            $this->error =  $e->getMessage();
            return false;
        }
        return false;
    }
}
?>