<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Shopify extends MY_lib
{

    private $api_key;
    private $api_password;
    private $api_secret;
    private $api_host;
    private $install_type;

    private $api_version;

    public function __construct($config = false)
    {
        parent::__construct();

        if (empty($config['channel_id']))
            return false;

        if (!$this->_init_properties($config['channel_id']))
            return false;

        $this->api_version = '2023-04';
    }

    function processWebookOrders($data = false, $headers = false)
    {

        //validate webhook token 
        $headers = array_change_key_case($headers, CASE_LOWER);
        if (!array_key_exists('x-shopify-hmac-sha256', $headers))
            return false;

        $hmac_header = $headers['x-shopify-hmac-sha256'];
        $calculated_hmac = base64_encode(hash_hmac('sha256', $data, $this->api_secret, true));

        $verified = hash_equals($hmac_header, $calculated_hmac);



        if (!$verified)
            return false;

        $return = array();
        // $auth = new Auth();
        // $logged_in_user = $auth->logged_in();
        // echo "Asdfasfa".$logged_in_user->user_id;
        //die();

        $order = $this->formatOrder(json_decode($data));




        if (empty($order['api_order_id']))
            return false;

        $return[] = $order;

        return $return;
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

        $this->install_type = $channel->integration_type;

        if ($channel->integration_type == 'auto') {
            $this->api_key = $this->CI->config->item('shopify_key');
            $this->api_secret = $this->CI->config->item('shopify_secret');
        } else {
            $this->api_key = $channel->api_field_2;
            $this->api_secret = $channel->api_field_4;
        }

        $this->api_host = $channel->api_field_1;
        $this->api_password = $channel->api_field_3;
        $this->channel_id = $channel_id;
        return true;
    }

    function fetchUnshippedOrders($limit = 250)
    {

        $filters = array(
            'fulfillment_status' => 'unshipped',
            'limit' => $limit
        );
        $orders = $this->execute('orders', 'GET', $filters);

        $api_orders = array();
        if (!empty($orders->orders)) {
            foreach ($orders->orders as $order) {
                $api_order = $this->formatOrder($order);
                $api_orders[$api_order['api_order_id']] = $api_order;
            }
        }
        return $api_orders;
    }
    function fetchAllOrders($limit = 250)
    {

        $filters = array(
            'limit' => $limit
        );
        $orders = $this->execute('orders', 'GET', $filters);

        $api_orders = array();
        if (!empty($orders->orders)) {
            foreach ($orders->orders as $order) {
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

    function formatOrderold($order = false)
    {
        if (!$order)
            return false;

        if ($order->fulfillment_status == 'fulfilled')
            return false;

        $tax_amount = "0";
        $current_weight = "0"; //gram;
        if (empty($order->taxes_included)) {
            $tax_amount = $order->current_total_tax;
        }

        $collectibleAmount = 0;
        if (strtolower($order->financial_status) != 'paid') {
            if ($order->total_outstanding > 0) {
                $collectibleAmount = $order->total_outstanding;
            } else {
                $collectibleAmount = $order->current_total_price;
            }
        }

        $api_order = array(
            'api_order_id' => $order->id,
            'order_id' => $order->name,
            'order_date' => strtotime($order->created_at),
            'checkout_id' => !empty($order->checkout_id) ? $order->checkout_id : '',
            //'collectable_amount'=>!empty($order->total_outstanding) ? round($order->total_outstanding, 2) : 0,
            'collectable_amount' => $collectibleAmount,
            'order_amount' => !empty($order->current_total_price) ? round($order->current_total_price, 2) : 0,
            'order_payment_type' => (strtolower($order->financial_status) == 'paid' ? 'prepaid' : 'COD'),
            'customer_name' => $order->customer->first_name . ' ' . $order->customer->last_name,
            'customer_phone' => !empty($order->customer->phone) ?  $this->formatPhone($order->customer->phone) : '',
            'customer_email' => !empty($order->customer->email) ?  $order->customer->email : '',
            'shipping_fname' => !empty($order->shipping_address->first_name) ? $order->shipping_address->first_name : (!empty($order->billing_address->first_name) ? $order->billing_address->first_name : ''),
            'shipping_company_name' => !empty($order->shipping_address->company) ? $order->shipping_address->company : (!empty($order->billing_address->company) ? $order->billing_address->company : ''),
            'shipping_lname' => !empty($order->shipping_address->last_name) ? $order->shipping_address->last_name : (!empty($order->billing_address->last_name) ? $order->billing_address->last_name : ''),
            'shipping_address' => !empty($order->shipping_address->address1) ? $order->shipping_address->address1 : (!empty($order->billing_address->address1) ? $order->billing_address->address1 : ''),
            'shipping_address_2' => !empty($order->shipping_address->address2) ? $order->shipping_address->address2 : (!empty($order->billing_address->address2) ? $order->billing_address->address2 : ''),
            'shipping_phone' => $this->formatPhone(!empty($order->shipping_address->phone) ? $order->shipping_address->phone : (!empty($order->billing_address->phone) ? $order->billing_address->phone : '')),
            'shipping_city' => !empty($order->shipping_address->city) ? $order->shipping_address->city : (!empty($order->billing_address->city) ? $order->billing_address->city : ''),
            'shipping_state' => !empty($order->shipping_address->province) ? $order->shipping_address->province : (!empty($order->billing_address->province) ? $order->billing_address->province : ''),
            'shipping_country' => !empty($order->shipping_address->country) ? $order->shipping_address->country : (!empty($order->billing_address->country) ? $order->billing_address->country : ''),
            'shipping_zip' => preg_replace('/\D/', '', !empty($order->shipping_address->zip) ? $order->shipping_address->zip : (!empty($order->billing_address->zip) ? $order->billing_address->zip : '')),
            'order_tags' =>  !empty($order->tags) ? $order->tags : '',
            'tax_amount' => $tax_amount,
            'products' => array(),
            'status' => !empty($order->cancelled_at) ? 'cancelled' : 'new',
            'shipping_charges' => !empty($order->total_shipping_price_set->shop_money->amount) ? $order->total_shipping_price_set->shop_money->amount : '0',
            'discount' => !empty($order->total_discounts_set->shop_money->amount) ? $order->total_discounts_set->shop_money->amount : '0',
            //  'package_weight' => $order->total_weight,
        );
        foreach ($order->line_items as $product) {
            if (empty($product->fulfillable_quantity)) {
                continue;
            }
            $api_order['products'][] = array(
                'product_id' => $product->variant_id,
                'product_name' => $product->name,
                'product_qty' => (!empty($product->fulfillable_quantity) && $product->fulfillable_quantity != $product->quantity) ? $product->fulfillable_quantity : $product->quantity,
                'product_sku' => $product->sku,
                'product_weight' => $product->grams,
                'product_price' => round($product->price, 2),
            );
            $current_weight += $product->grams * $product->fulfillable_quantity;
        }
        $api_order['package_weight'] = $current_weight;


        return $api_order;
    }

    function formatOrder($order = false)
    {
        if (!$order)
            return false;

        $status = "new";
        if ($order->fulfillment_status == 'fulfilled') {
            $this->updateOrderstatus($order->id, $this->channel_id);
            return false;
        }
        if (!empty($order->cancelled_at))
            $status = 'cancelled';

        $tax_amount = "0";
        $current_weight = "0"; //gram;
        if (empty($order->taxes_included)) {
            $tax_amount = $order->current_total_tax;
        }

        $collectibleAmount = 0;
        if (strtolower($order->financial_status) != 'paid') {
            if ($order->total_outstanding > 0) {
                $collectibleAmount = $order->total_outstanding;
            } else {
                $collectibleAmount = $order->current_total_price;
            }
        }

        $api_order = array(
            'api_order_id' => $order->id,
            'order_id' => $order->name,
            'order_date' => strtotime($order->created_at),
            'checkout_id' => !empty($order->checkout_id) ? $order->checkout_id : '',
            //'collectable_amount'=>!empty($order->total_outstanding) ? round($order->total_outstanding, 2) : 0,
            'collectable_amount' => $collectibleAmount,
            'order_amount' => !empty($order->current_total_price) ? round($order->current_total_price, 2) : 0,
            'order_payment_type' => (strtolower($order->financial_status) == 'paid' ? 'prepaid' : 'COD'),
            'customer_name' => !empty($order->customer->first_name) ? $order->customer->first_name . ' ' . $order->customer->last_name : '',
            'customer_phone' => !empty($order->customer->phone) ?  $this->formatPhone($order->customer->phone) : '',
            'customer_email' => !empty($order->customer->email) ?  $order->customer->email : '',
            'shipping_fname' => !empty($order->shipping_address->first_name) ? $order->shipping_address->first_name : (!empty($order->billing_address->first_name) ? $order->billing_address->first_name : ''),
            'shipping_company_name' => !empty($order->shipping_address->company) ? $order->shipping_address->company : (!empty($order->billing_address->company) ? $order->billing_address->company : ''),
            'shipping_lname' => !empty($order->shipping_address->last_name) ? $order->shipping_address->last_name : (!empty($order->billing_address->last_name) ? $order->billing_address->last_name : ''),
            'shipping_address' => !empty($order->shipping_address->address1) ? $order->shipping_address->address1 : (!empty($order->billing_address->address1) ? $order->billing_address->address1 : ''),
            'shipping_address_2' => !empty($order->shipping_address->address2) ? $order->shipping_address->address2 : (!empty($order->billing_address->address2) ? $order->billing_address->address2 : ''),
            'shipping_phone' => $this->formatPhone(!empty($order->shipping_address->phone) ? $order->shipping_address->phone : (!empty($order->billing_address->phone) ? $order->billing_address->phone : '')),
            'shipping_city' => !empty($order->shipping_address->city) ? $order->shipping_address->city : (!empty($order->billing_address->city) ? $order->billing_address->city : ''),
            'shipping_state' => !empty($order->shipping_address->province) ? $order->shipping_address->province : (!empty($order->billing_address->province) ? $order->billing_address->province : ''),
            'shipping_country' => !empty($order->shipping_address->country) ? $order->shipping_address->country : (!empty($order->billing_address->country) ? $order->billing_address->country : ''),
            'shipping_zip' => preg_replace('/\D/', '', !empty($order->shipping_address->zip) ? $order->shipping_address->zip : (!empty($order->billing_address->zip) ? $order->billing_address->zip : '')),
            'order_tags' =>  !empty($order->tags) ? $order->tags : '',
            'tax_amount' => $tax_amount,
            'products' => array(),
            'status' => $status,
            'shipping_charges' => !empty($order->total_shipping_price_set->shop_money->amount) ? $order->total_shipping_price_set->shop_money->amount : '0',
            'discount' => !empty($order->total_discounts_set->shop_money->amount) ? $order->total_discounts_set->shop_money->amount : '0',
            //  'package_weight' => $order->total_weight,
        );
        foreach ($order->line_items as $product) {
            if (empty($product->fulfillable_quantity)) {
                continue;
            }
            $product_quantity=(int) !empty($product->fulfillable_quantity) ? $product->fulfillable_quantity: $product->quantity;
            
            $api_order['products'][] = array(
                'product_id' => $product->variant_id,
                'product_name' => $product->name,
                'product_qty' => $product_quantity,
                'product_sku' => $product->sku,
                'product_weight' => $product->grams,
                'product_price' => round($product->price*$product_quantity, 2),
            );
            $current_weight += $product->grams * $product->fulfillable_quantity;
        }
        $api_order['package_weight'] = $current_weight;


        return $api_order;
    }

    function lisWebhooks()
    {
        $orders = $this->execute('webhooks', 'GET');
        return $orders->webhooks;
    }

    function createOrderWebhook($url = false, $order_status = false)
    {
        $post_data = array(
            'webhook' => array(
                'topic' => 'orders/create',
                'address' => $url,
                'format' => 'json'
            )
        );

        if ($order_status == 'cancelled') {
            $post_data['webhook']['topic'] = 'orders/cancelled';
        }
        if ($order_status == 'updated') {
            $post_data['webhook']['topic'] = 'orders/updated';
        }

        $postdata = http_build_query($post_data);

        $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/webhooks.json";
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
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "X-Shopify-Access-Token: " . $this->api_password
            ),
            CURLOPT_POSTFIELDS => $postdata
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (!empty($response->errors))
            return false;

        return true;
    }

    function fulfill_order($order_id = false, $courier = false, $tracking_no = false)
    {

        if (!$order_id || !$courier || !$tracking_no) {
            $this->error = 'Invalid Data';
            return false;
        }

        $fulfill = $this->fulfill_order_new($order_id, $courier, $tracking_no);
        return $fulfill;

        //get locations from shopify
        $locations = $this->execute('locations', 'GET', array('active' => 'true'));
        if (empty($locations)) {
            $this->error = 'Invalid API URL';
            return false;
        }


        if (empty($locations->locations)) {
            $this->error = 'No Location Found';
            return false;
        }




        //mark an order as fulfilled inside shopify

        switch ($courier) {
            case 'Delhivery Air':
            case 'Delhivery Surface':
            case 'Delhivery Surface 2 K.G':
            case 'Delhivery Surface 5 K.G':
                $courier = 'Delhivery';
                break;
            case 'DTDC Air':
            case 'DTDC Surface':
            case 'DTDC Surface 5 K.G':
                $courier = 'DTDC';
                break;
            default:
        }
        $flag = false;
        foreach ($locations->locations as $location) {

            $post_data = array(
                'fulfillment' => array(
                    'location_id' => $location->id,
                    'tracking_company' => $courier,
                    'tracking_number' => $tracking_no,
                    'tracking_url' => 'https://ship.xpressbees.com/shipping/tracking/' . $tracking_no,
                )
            );

            $postdata = http_build_query($post_data);


            $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/orders/{$order_id}/fulfillments.json";
            $handle = curl_init($api_url);
            curl_setopt($handle,  CURLOPT_RETURNTRANSFER, TRUE);

            $response = curl_exec($handle);
            $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            curl_close($handle);

            if ($httpCode == 200) {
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
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_HTTPHEADER => array(
                        "content-type: application/x-www-form-urlencoded",
                        "X-Shopify-Access-Token: " . $this->api_password
                    ),
                    CURLOPT_POSTFIELDS => $postdata
                ));
                $response = curl_exec($curl);
                $err = curl_error($curl);
                curl_close($curl);
                if (!empty($err)) {
                    $this->error = "Error in API Request";
                    return false;
                }
                $response = json_decode($response);
                if (!empty($response->fulfillment)) {
                    return true;
                }
            } else {
                $flag = true;
                $this->error = 'Invalid Fulfillment Location';
                break;
            }
        }

        if($flag)
            return false;

        if (!empty($response->errors)) {
            $this->error = json_encode($response->errors);
            return false;
        }

        return true;
    }

    function codMarkAsPaid($order_id = false)
    {

        if (!$order_id)
            return false;

        $post_data = array(
            'transaction' => array(
                'kind' => 'capture',
            )
        );

        $postdata = http_build_query($post_data);

        $api_url1 = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/orders/{$order_id}/transactions.json";
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $api_url1,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "X-Shopify-Access-Token: " . $this->api_password
            ),
            CURLOPT_POSTFIELDS => $postdata
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (!empty($response->errors))
            return false;

        return true;
    }

    function cancel_order($order_id = false)
    {

        if (!$order_id)
            return false;


        $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/orders/{$order_id}/cancel.json";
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
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "X-Shopify-Access-Token: " . $this->api_password
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        if (!empty($response->error))
            return false;

        return true;
    }

    function execute($endpoint = false, $method = 'GET', $send_data = array())
    {
        try {
            // $api_result = '';
            $postdata = http_build_query($send_data);
            $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/{$endpoint}.json";
            $handle = curl_init($api_url);
            curl_setopt($handle,  CURLOPT_RETURNTRANSFER, TRUE);

            $response = curl_exec($handle);
            $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            curl_close($handle);

            if ($httpCode == 200) {
                switch ($method) {
                    case 'POST':
                        $opts = array(
                            'http' =>
                            array(
                                'method' => 'POST',
                                'header' => array(
                                    'Content-type: application/x-www-form-urlencoded',
                                    "X-Shopify-Access-Token: " . $this->api_password
                                ),
                                'content' => $postdata
                            )
                        );

                        $context = stream_context_create($opts);
                        $api_result = file_get_contents($api_url, false, $context);
                        break;
                    case 'PUT':
                        $opts = array(
                            'http' =>
                            array(
                                'method' => 'PUT',
                                'header' => array(
                                    'Content-type: application/x-www-form-urlencoded',
                                    "X-Shopify-Access-Token: " . $this->api_password
                                ),
                                'content' => $postdata
                            )
                        );

                        $context = stream_context_create($opts);
                        $api_result = file_get_contents($api_url, false, $context);
                        break;
                    default:
                        $opts = array(
                            'http' =>
                            array(
                                'method' => 'GET',
                                'header' => array(
                                    'Content-type: application/x-www-form-urlencoded',
                                    "X-Shopify-Access-Token: " . $this->api_password
                                ),
                                //'content' => $postdata
                            )
                        );

                        $context = stream_context_create($opts);
                        $api_result = file_get_contents($api_url . '?' . $postdata, false, $context);
                }
                $api_result = json_decode($api_result);
                return $api_result;
            } else {
                $this->error = 'Invalid API URL.';
                return false;
            }
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    function fetchAbandonedCheckouts($limit = 250)
    {
        $filters = array(
            //'status' => 'open',
            'limit' => $limit,
            'order' => 'created_at desc',
            'created_at_max' => date('Y-m-d\TH:i:s')
        );

        $postdata = http_build_query($filters);
        $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/checkouts.json";

        try {
            $opts = array(
                'http' =>
                array(
                    'method' => 'GET',
                    'header' => array(
                        'Content-type: application/x-www-form-urlencoded',
                        "X-Shopify-Access-Token: " . $this->api_password
                    ),
                    //'content' => $postdata
                )
            );

            $context = stream_context_create($opts);
            $api_result = file_get_contents($api_url . '?' . $postdata, false, $context);

            $api_result = json_decode($api_result);



            if (empty($api_result->checkouts))
                return false;

            return $api_result->checkouts;
        } catch (Exception $e) {
            return false;
        }
    }
    /**catalog functions */
    public function productFeed()
    {
        $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/products.json";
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
                "X-Shopify-Access-Token: " . $this->api_password
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        $response = $this->formatProduct($response);
        return $response;
    }
    function formatProduct($product = array())
    {
        if (empty($product->products)) {
            return false;
        }
        $productData = $product->products;
        $data = array();
        $reqData = array();
        foreach ($productData as $productArr) {
            $data['parent_product_id'] = $productArr->id;
            $data['product_image'] = isset($productArr->image->src) ? $productArr->image->src : '';
            $productVariants = $productArr->variants;
            foreach ($productVariants as $variants) {
                $data['product_id'] = $variants->id;
                $data['product_name'] = $productArr->title . '-' . $variants->title;
                $data['product_weight'] = $variants->grams;
                $data['product_sku'] = $variants->sku;
                $data['product_price'] = $variants->price;
                $reqData[$variants->id] = $data;
            }
        }
        return $reqData;
    }
    /**end catalog functions */

    function updateOrderstatus($api_order_id, $channel_id)
    {
        $this->CI->load->library('channels_lib');
        $checkautofulfilled = $this->CI->channels_lib->checkacceptfulfilled($channel_id);
        if (empty($checkautofulfilled)) {
            return false;
        } else {
            if ($checkautofulfilled->accept_fulfilled == '1') {
                $this->CI->load->library('orders_lib');
                $result =  $this->CI->orders_lib->checkShopifyOrderExist($api_order_id, $channel_id);
                if (empty($result))
                    return false;
                $orderId = isset($result->id) ? $result->id : "";
                if (!empty($orderId)) {
                    $save = array(
                        'fulfilled_from_api' => "fulfill from store",
                        'fulfillment_status' => "fulfilled",
                    );
                    $this->CI->orders_lib->update($orderId, $save);
                }
            } else {
                return false;
            }
        }
        return false;
    }

    function fulfill_order_new($order_id = false, $courier = false, $tracking_no = false)
    {
        if (!$order_id || !$courier || !$tracking_no) {
            $this->error = 'Invalid Data';
            return false;
        }
        $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/orders/{$order_id}/fulfillment_orders.json";
        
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
                "content-type: application/json",
                "X-Shopify-Access-Token: " . $this->api_password
            )
        ));
        $fulfillmentOrder = curl_exec($curl);
       
        $err = curl_error($curl);
        curl_close($curl);
        $fulfillmentOrder = json_decode($fulfillmentOrder);

        if (empty($fulfillmentOrder) || empty($fulfillmentOrder->fulfillment_orders)) {
            $this->error = 'Fulfill id not found';
            return false;
        }

        $fulfillment_order_id = $fulfillmentOrder->fulfillment_orders[0]->id;

        $post_data = array(
            'fulfillment' => array(
                'line_items_by_fulfillment_order' => array(
                    array(
                        'fulfillment_order_id' => $fulfillment_order_id
                    )
                ),
                'tracking_info' => array(
                    'number' => $tracking_no,
                    'url' => 'https://ship.xpressbees.com/shipping/tracking/' . $tracking_no,
                    "company" => 'XpressBees'
                )
            )

        );

        $postdata = json_encode($post_data);

        $api_url = "https://{$this->api_key}:{$this->api_password}@{$this->api_host}/admin/api/2023-04/fulfillments.json";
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
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
            ),
            CURLOPT_POSTFIELDS => $postdata
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        
        if (!empty($response->fulfillment))
            return true;


        if (!empty($response->errors)) {
            $this->error = json_encode($response->errors);
            return false;
        }

        return true;
    }

     //Update tracking status for shopify 
     function shopify_ship_status_update($order_id = '', $ship_status = '')
     {
      if ($order_id != '' && $ship_status != '') {
           $fullfillment_id = $this->shopify_get_fulfillmentid($order_id);
           if ($fullfillment_id) {
               if ($this->push_shopify_status($order_id, $ship_status,$fullfillment_id))
                   return true;
               else
                   return false;
           }
          
           return false;
       }
    }
   function shopify_get_fulfillmentid($order_id = '')
    {
       if ($order_id != '')
       {
           try {
               $api_url = "https://{$this->api_host}/admin/api/2022-04/orders/{$order_id}/fulfillments.json";
               $curl       = curl_init();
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
                       "X-Shopify-Access-Token: " . $this->api_password,
                   ),
               ));
               $response = curl_exec($curl);
               $err = curl_error($curl);
               curl_close($curl);
               if ($response) {
                   $response      = json_decode($response);
                  
                   if (isset($response->fulfillments[0]->id))
                       return  $response->fulfillments[0]->id;
                   else
                       return false;
               } else {
                   return false;
               }
           } catch (Exception $e) {
               return false;
           }
       }
       return false;
   }


   function push_shopify_status($orderid = '', $ship_status = '',$fullfillment_id = '')
   {

       $api_url = "https://{$this->api_host}/admin/api/2022-04/orders/{$orderid}/fulfillments/{$fullfillment_id}/events.json";
      
       $status = '';
       $ship_status = trim(strtolower(str_replace(" ", "_", $ship_status)));
       switch($ship_status)
       {
           
           case 'exception':
               $status='attempted_delivery';
               break;
           case 'pending_pickup':
               $status='label_printed';
               break; 
            default:
               $status=$ship_status;   
       }
      
       $mapped = array('in_transit','out_for_delivery', 'delivered','attempted_delivery','label_printed');
       if (in_array($status, $mapped)) {

           $date       = date(DATE_ISO8601, strtotime(date("Y-m-d H:i:s")));
           $postdata   = array('event' => array('status' => $status));
           $this->log=new Logs();
           try {
               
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
                   CURLOPT_CUSTOMREQUEST => "POST",
                   CURLOPT_HTTPHEADER => array(
                       // "content-type: application/x-www-form-urlencoded",
                       "X-Shopify-Access-Token: " . $this->api_password,
                       'Content-Type: application/json'
                   ),
                   CURLOPT_POSTFIELDS => json_encode($postdata)
               ));
               $response   = curl_exec($curl);
               $err        = curl_error($curl);
               curl_close($curl);

               $response      = json_decode($response);
               
               if(!empty($response->errors))
               {
                 
                   $this->log->create('push_shipment_status_' . $status . '_' . $orderid, 'Request Data (Errors in shopify tracking)', $response->errors, 'shopify_tracking_error');
               }

               if ($response)
                   return true;
               else
                   return false;
           } catch (Exception $e) {
               
                   $this->log->create('push_shipment_status_' . $status . '_' . $orderid, 'Request Data (Errors in shopify tracking)', $e->getMessage(), 'shopify_tracking_error');
               return false;
           }
       }
       return false;
   }

   // Single order fetching code.
   function fetch_signle_order($order_id)
   {
       $data = $this->execute('orders/' . $order_id, 'GET');

       $response = $this->formatOrder($data->order);

       if (!empty($response)) {
           $order[] = $response;
           return $order;
       }

       return false;
   }

//    page by fetch order
function fetchUnshippedOrdersPaginate($limit = 250,$page_info='',$is_debug=false)
{
    $api_url = "https://{$this->api_host}/admin/api/$this->api_version/orders.json?limit=$limit";
    if(!empty($page_info)){
        $api_url.="&page_info=$page_info";
    }else{
        $api_url.="&fulfillment_status=unshipped";
    }
    $curl = curl_init();
    curl_setopt_array($curl, array(
    CURLOPT_URL => $api_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_HEADER=>1,
    CURLOPT_RETURNTRANSFER=>1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        "X-Shopify-Access-Token: $this->api_password"
      ),
    ));
    $response = curl_exec($curl);
    $headers = $this->get_headers_from_curl_response($response);
    $body = $this->get_body_from_curl_response($response);
    $nextlink='';
    if(!empty($headers['link'])){
        // $nextlink=$headers['Link'];
        preg_match_all('#\bhttps?://[^,\s()<>]+(?:\([\w\d]+\)|([^,[:punct:]\s]|/))#', $headers['link'], $match);
        $totalcount=count($match[0]);
        $nextlink=$match[0][$totalcount-1];
        $parts = parse_url($nextlink);
        parse_str($parts['query'], $query);
        $nextlink= $query['page_info'];
        if(!empty($page_info) && $totalcount==1){
            $nextlink='';
        }

    }
    $orders=json_decode($body);
    if (!empty($orders->orders)) {
        foreach ($orders->orders as $order) {
            $api_order = $this->formatOrder($order);
            if($is_debug){
                pr($api_order);
            }
            $orders=[];
            if ($api_order && !empty($api_order['api_order_id'])){
                do_action('processorder.shopify',$this->channel_id, [$api_order['api_order_id']=>$api_order]);
            }
        }
    }else{
        $nextlink='';
    }
    return $nextlink;
}

function get_headers_from_curl_response($response)
{
    $headers = array();

    $header_text = substr($response, 0, strpos($response, "\r\n\r\n"));
    foreach (explode("\r\n", $header_text) as $i => $line)
        if ($i === 0)
            $headers['http_code'] = $line;
        else
        {
            list ($key, $value) = explode(': ', $line);

            $headers[$key] = $value;
        }
        
    return $headers;
}
function get_body_from_curl_response($response)
{

    return $header_text = substr($response,strpos($response, "\r\n\r\n"));
}

    function fetchUnshippedOrders_new($limit = 250, $start_date = false, $end_date = false)
    {

        $filters = array(
            'fulfillment_status' => 'unshipped',
            'limit' => $limit,

        );
        if ($start_date) {
            $filters['created_at_min'] = $start_date;
            $filters['created_at_max'] = empty($end_date) ? date('Y-m-d h:i:s') : $end_date;
        }
        $orders = $this->execute('orders', 'GET', $filters);

        $api_orders = array();
        if (!empty($orders->orders)) {
            foreach ($orders->orders as $order) {
                $api_order = $this->formatOrder($order);
                $api_orders[$api_order['api_order_id']] = $api_order;
            }
        }
        return $api_orders;
    }

}
