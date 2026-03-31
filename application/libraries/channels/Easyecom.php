<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Easyecom extends MY_lib
{

    private $api_useremail;
    private $api_password;
    private $api_token;
    private $api_host;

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

        $this->channel          =  $channel;
        $this->api_host         =  'https://api.easyecom.io';
        $this->api_useremail    =  $channel->api_field_1;
        $this->api_password     =  $channel->api_field_2;
        $this->channel_code     =  $channel->api_field_3;
        $this->order_type       =  $channel->api_field_4;
        $this->api_token        =  $channel->api_field_5;

        if (empty($this->api_token))
            $this->getToken($channel_id);

        if (empty($this->api_token))
            return false;

        return true;
    }

    function productFeed($next_url = false)
    {
        $url   =  $this->api_host . '/Products/GetProductMaster';

        $dataArray   = array(
            'api_token'     => $this->channel->api_field_5,
        );

        $data        = http_build_query($dataArray);
        $getUrl      = $url . "?" . $data;

        if ($next_url)
            $getUrl   =  $this->api_host . $next_url;

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $getUrl);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err  = curl_error($curl);
        curl_close($curl);

        if (!empty($err))
            return false;

        $response = json_decode($response);
        $products = $this->formatProduct($response);
        return $products;
    }

    function formatProduct($product = false)
    {
        if (empty($product))
            return false;

        if (empty($product->data))
            return false;

        $productData = $product->data;

        if (!is_array($productData))
            return false;

        $data = array();
        $reqData = array();
        foreach ($productData as $productArr) {
            $data['product_id'] = $productArr->product_id;
            $data['product_name'] = $productArr->product_name;
            $data['product_sku']  = $productArr->sku;
            $data['product_price'] = $productArr->mrp;
            $data['product_image'] = isset($productArr->product_image_url) ? $productArr->product_image_url : '';
            $data['product_weight'] = $productArr->weight;
            $reqData[$productArr->product_id] = $data;
        }

        $reqData['next_url'] = (!empty($product->nextUrl)) ? $product->nextUrl : false;

        return $reqData;
    }

    function fetchUnshippedOrders($created_after = false, $next_url = false, $status = false)
    {
        
        $limit = 250;

        $start_date = date('Y-m-d h:i:s', strtotime("-15 days midnight"));
        // $start_date='2022-12-01 06:00:00';
        $end_date   = date('Y-m-d h:i:s', strtotime("tomorrow midnight"));

        if ($created_after)
            $start_date = date('Y-m-d h:i:s', strtotime('-6 hours', $created_after));
            // $start_date='2022-12-01 06:00:00';

        $url   =  'https://api.easyecom.io/orders/V2/getAllOrders';

        $dataArray   = array(
            'api_token'     => $this->channel->api_field_5,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
            'limit'         => $limit,
            'marketplaceId' => $this->channel_code,
            'order_type'    => 1,
            'status_id'     => ($status) ? $status : '1,2,3,9'
        );
       
        $data        = http_build_query($dataArray);
        $getUrl      = $url . "?" . $data;
    
        if ($next_url)
            $getUrl = $next_url;

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $getUrl);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err  = curl_error($curl);
        curl_close($curl);

        if (!empty($err))
            return false;

        $all_orders = json_decode($response);
        
        if (empty($all_orders->data->orders))
            return false;

        $orders     = $all_orders->data->orders;
        $api_orders = array();
        
        foreach ($orders as $order) {
            if (strtolower($order->order_type) == 'b2c') {
                $api__order = $this->formatOrder($order);
                if (isset($api__order['api_order_id']))
                    $api_orders[$api__order['api_order_id']] = $api__order;
            }
        }

        if (!empty($all_orders->data->nextUrl))
            $api_orders['next_url'] = $all_orders->data->nextUrl;

        if (!empty($api_orders))
            return $api_orders;
        else
            return false;
    }

    function formatOrder($order = false)
    {
        if (!$order)
            return false;

        $order_status = 'new';
        $pay_method   = 'cod';
        $applied_tags = 'selfship';

        if (strtolower($order->courier) != 'selfship')
            $applied_tags = 'easyship';

        if (strtolower(trim($order->order_status)) == 'cancelled')
            $order_status   = 'cancelled';

        if (strtolower(trim($order->payment_mode)) == 'prepaid')
            $pay_method = 'prepaid';

        $orderType = array('selfship', 'easyship');

        if (strtolower($this->order_type) == 'selfship')
            $orderType = array('selfship');

        if (strtolower($this->order_type) == 'easyship')
            $orderType = array('easyship');

        if (in_array($applied_tags, $orderType)) {
            $api_order = array(
                'api_order_id'   => $order->order_id,
                'order_id'       => $order->reference_code,
                'order_date'     => strtotime($order->order_date),
                'order_amount'   => round($order->total_amount, 2),
                'order_payment_type' => $pay_method,

                'customer_name'  => (!empty($order->customer_name)) ? $order->customer_name : $order->billing_name,
                'customer_phone' => $this->formatPhone(!empty($order->contact_num) ? $order->contact_num : $order->billing_mobile),
                'customer_email' => $order->email,

                'shipping_fname' => (!empty($order->customer_name)) ? $order->customer_name : $order->billing_name,
                'shipping_company_name' => '',
                'shipping_lname' =>  '',
                'shipping_address' => (!empty($order->address_line_1)) ? $order->address_line_1 : $order->billing_address_1,
                'shipping_address_2' => (!empty($order->address_line_2)) ? $order->address_line_2 : $order->billing_address_2,
                'shipping_phone' => $this->formatPhone(!empty($order->contact_num) ? $order->contact_num : $order->billing_mobile),
                'shipping_city'  => !empty($order->city) ? $order->city : $order->billing_city,
                'shipping_state' => !empty($order->state) ? $order->state : $order->billing_state,
                'shipping_country' => (!empty($order->country)) ? trim($order->country) : trim($order->billing_country),
                'shipping_zip'   => preg_replace('/\D/', '', !empty($order->pin_code) ? $order->pin_code : $order->billing_pin_code),
                'package_weight' => $order->{'Package Weight'},
                'package_height' => $order->{'Package Height'},
                'package_length' => $order->{'Package Length'},
                'package_breadth' => $order->{'Package Width'},
                'applied_tags'   => $applied_tags,
                'order_tags'     => $applied_tags,
                'products'       => array(),
                'easyecom_invoice_id' => $order->invoice_id,
                'status'         => $order_status
            );
            $order_product_total = 0;
            if (count($order->suborders) > 0) {
                foreach ($order->suborders as $product) {
                    $api_order['products'][] = array(
                        'product_id'    => $product->product_id,
                        'product_name'  => $product->productName,
                        'product_qty'   => $product->item_quantity,
                        'product_sku'   => $product->sku,
                        'product_weight' => $product->weight,
                        'product_price' => round($product->mrp, 2),
                    );
                    $order_product_total = $order_product_total+ (round($product->mrp, 2)*$product->item_quantity);
                }
            }
            $api_order['tax_amount'] = round($order->total_amount, 2) - $order_product_total;
        }

        return $api_order;
    }

    function formatPhone($phone = false)
    {
        if (!$phone)
            return false;
        $phone = preg_replace('/\D/', '', $phone);
        $phone = substr($phone, -10);
        return $phone;
    }

    function getToken($channel_id = false)
    {
        if (!$channel_id)
            return false;

        // $url        =   'https://app.easyecom.io/getApiToken';
        // $dataArray  =   ['email' => $this->api_useremail, 'password' => $this->api_password];
        $url        =   'https://api.easyecom.io/getApiToken';
        $dataArray  =   ['email' => $this->api_useremail, 'password' => $this->api_password];

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $dataArray);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);
        $err      = curl_error($curl);
        curl_close($curl);

        if (!empty($err))
            return false;

        $response = json_decode($response);

        if (empty($response))
            return false;

        if (empty($response->data->api_token))
            return false;

        $this->CI->db->where('id', $channel_id);
        $this->CI->db->set(array('api_field_5' => trim($response->data->api_token)));
        $this->CI->db->update('user_channels');

        $this->api_token = trim($response->data->api_token);
        return true;
    }

    function addCarrier($channel_id = false)
    {
        if (!$channel_id)
            return false;

        $this->CI->load->model('easyecom_model');
        $this->CI->load->library('courier_lib');

        $channelList = $this->CI->easyecom_model->getByChannel($channel_id);

        if (empty($channelList))
            return false;

        foreach ($channelList as $channel) {
            if (!empty($channel->company_carrier_id))
                continue;

            $courier = $this->CI->courier_lib->getByID($channel->courier_id);
            
            if (empty($courier))
                continue;

            $dataArray = [];
            $dataArray = ['carrier_id' => $channel->easyecom_courier_id, 'username' => $courier->code . '1@d2c.com', 'password' => '@1' . $courier->code . '@321', 'token' => '1PIZNWOgb2278JZHf1jCaI'];
            $CarrierData = $this->addNewCarrier($dataArray);

            if (empty($CarrierData))
                continue;

            $update = array(
                'api_response' => json_encode($CarrierData),
                'status' => 2,
            );

            if (!empty($CarrierData->data->companyCarrierId)) {
                $update['status'] = 1;
                $update['company_carrier_id'] = $CarrierData->data->companyCarrierId;
            }
            $this->CI->easyecom_model->update($channel->id, $update);
        }

        return true;
    }

    function addNewCarrier($dataArray = array())
    {
        
        if (empty($dataArray))
            return false;

        $url         =  $this->api_host . '/Credentials/addCarrierCredentials?' . 'api_token=' . $this->api_token;
     
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $dataArray);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err      = curl_error($curl);
        curl_close($curl);

        if (!empty($err))
            return false;

        $response = json_decode($response);

        if ($response)
            return $response;
        else
            return false;
    }

    function fulfill_order($fulfillData = array())
    {
       
        if (empty($fulfillData)) {
            $this->error = 'Invalid data';
            return false;
        }

        if (!is_array($fulfillData)) {
            $fulfillData = (array)$fulfillData;
        }

        if (empty($fulfillData['order_id'])) {
            $this->error = 'Order Id Missing';
            return false;
        }

        if (empty($fulfillData['invoice_id'])) {
            $this->error = 'Invoice Id missing';
            return false;
        }

        if (empty($fulfillData['awb_number'])) {
            $this->error = 'AWB number missing';
            return false;
        }

        if (empty($fulfillData['channel_id']) || empty($fulfillData['courier_id'])) {
            $this->error = 'Channel or courier detail missing';
            return false;
        }
        

        $this->CI->load->model('easyecom_model');
        $channeCourier = $this->CI->easyecom_model->getByChannelCourier($fulfillData['channel_id'], $fulfillData['courier_id']);

        if (empty($channeCourier)) {
            $this->error = 'Easyecom courier detail missing';
            return false;
        }
       

        if (empty($channeCourier->company_carrier_id)) {
            $this->error = 'Easyecom courier mapping detail missing';
            return false;
        }
       

        $dataArray = array(
            'invoiceId'         => $fulfillData['invoice_id'],
            'courier'           => $fulfillData['courier_name'],
            'awbNum'            => $fulfillData['awb_number'],
            'companyCarrierId'  => $channeCourier->company_carrier_id,
            //'shippingLabelUrl'  => $fulfillData['label'],
            'invoiceUrl'        => NULL,
            'origin_code'       => NULL,
            'destination_code'  => NULL,
        );
        
        $url         =  $this->api_host . '/Carrier/assignAWB?api_token=' . $this->api_token;

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $dataArray);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err      = curl_error($curl);
        curl_close($curl);

        if (!empty($err)) {
            $this->error = 'Error in API request.';
            return false;
        }

        $response = json_decode($response);
      //  pr($response);

        if (empty($response)) {
            $this->error = 'Invalid API response.';
            return false;
        }

        if ($response->code != 200) {
            $this->error = (!empty($response->message)) ? $response->message : 'Unable to confirm order.';
            return false;
        }

        if (!$this->confirmOrder($fulfillData['order_id'])) {
            $this->error = (!empty($this->error)) ? $this->error : 'Order Confirmation failed.';
            return false;
        }

        $document = $this->getDocuments($fulfillData['invoice_id']);
        if (empty($document)) {
            $this->error = (!empty($this->error)) ? $this->error : 'Unable to get carrier id.';
            return false;
        }

        $manifestData = array();
        $manifestData = array(
            'api_token' => $this->api_token,
            'carrier_id' => $document->carrier_id,
            'marketplace_id' => $this->channel_code,
            'awb_numbers' => array($fulfillData['awb_number']),
        );

        if (!$this->generateManifest($manifestData)) {
            $this->error = (!empty($this->error)) ? $this->error : 'Order Manifestation failed.';
            return false;
        }

        return true;
    }

    function confirmOrder($order_id = false)
    {
        if (!$order_id)
            return false;

        $getUrl    =  $this->api_host . '/orders/confirm_order?api_token=' . $this->api_token . '&order_id=' . $order_id;
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $getUrl);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err  = curl_error($curl);
        curl_close($curl);

        if (!empty($err)) {
            $this->error = 'Error in API request.';
            return false;
        }

        $response = json_decode($response);

        if (empty($response)) {
            $this->error = 'Invalid API response.';
            return false;
        }

        if ($response->code != 200) {
            $this->error = (!empty($response->message)) ? $response->message : 'Unable to confirm order.';
            return false;
        }

        return true;
    }

    function getDocuments($invoice_id = false)
    {
        if (!$invoice_id)
            return false;

        $getUrl    =  $this->api_host . '/orders/documentsV2?api_token=' . $this->api_token . '&invoice_id' . $invoice_id . '&is_api=1';

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $getUrl);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err  = curl_error($curl);
        curl_close($curl);

        if (!empty($err)) {
            $this->error = 'Error In Get Document API request.';
            return false;
        }

        $response = json_decode($response);

        if (empty($response)) {
            $this->error = 'Invalid Get Document API Response.';
            return false;
        }

        if ($response->code != 200) {
            $this->error = (!empty($response->message)) ? $response->message : 'Unable to get document.';
            return false;
        }

        return (!empty($response->data[0]))?$response->data[0]:false;
    }

    function generateManifest($dataArray = array())
    {
        if (empty($dataArray))
            return false;

        $url         =  $this->api_host . '/Manifest/Generate';
        if (is_array($dataArray))
            $dataArray = json_encode($dataArray);
            
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $dataArray);
        curl_setopt($curl, CURLOPT_TIMEOUT, 80);
        $response = curl_exec($curl);

        $err      = curl_error($curl);
        curl_close($curl);

        if (!empty($err)) {
            $this->error = 'Error in API request.';
            return false;
        }

        $response = json_decode($response);
        
        if (empty($response)) {
            $this->error = 'Invalid API response.';
            return false;
        }

        if ($response->code != 200) {
            $this->error = (!empty($response->message)) ? $response->message : 'Unable to confirm order.';
            return false;
        }

        return true;
    }
}
