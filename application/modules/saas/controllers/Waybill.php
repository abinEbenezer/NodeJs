<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Waybill extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();

        $this->load->library('orders_lib');
        $this->load->library('shipping_lib');
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0'){
                $this->account_id = $api_data->user_id;
                $this->child_id = 0;
                
            }
            else{
                $this->account_id = $api_data->parent_id;
                $this->child_id = $api_data->user_id;
            }
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    function index_post()
    {
        $this->load->library('jwt_lib');
        $api_data = $this->jwt_lib->validateAPI();
        if($api_data->is_franchise == 'no')
        {
            $this->saasecombooking();
        }
        else
        {
            $this->saasfracnhisebooking();
        }
    }


    private function saasecombooking()
    { 
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        
       $b['user_id'] = $this->account_id;
       $input_json=  json_encode(array_merge(json_decode($input_json, true),json_decode(json_encode($b), true)));

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->config->item("xb_prewallet_url")."saas/Waybillduplicate",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $input_json,
            CURLOPT_HTTPHEADER => array(
                "NP-API-KEY: 9843cd81a7be410daf34cf5b4f579c74c80a53f7979",
            ),
        ));

        $response = curl_exec($curl);

         echo $response; die;

        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $this->load->library('autoload_lib_sellers');

        $config = array(
            array(
                'field' => 'order_number',
                'label' => 'Order Number',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[cod,prepaid]',
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee name',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee_address',
                'label' => 'Consignee Address',
                'rules' => 'trim|required|min_length[5]|max_length[200]',
            ),
            array(
                'field' => 'consignee_address_2',
                'label' => 'Consignee Address 2',
                'rules' => 'trim|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee_city',
                'label' => 'Consignee City',
                'rules' => 'trim|required|min_length[1]|max_length[40]|regex_match[/^[][a-zA-Z@# ,().]+$/]',
            ),
            array(
                'field' => 'consignee_state',
                'label' => 'Consignee State',
                'rules' => 'trim|required|min_length[1]|max_length[40]|regex_match[/^[][a-zA-Z@# ,().]+$/]',
            ),
            array(
                'field' => 'consignee_pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|integer',
            ),
            array(
                'field' => 'consignee_phone',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]|integer',
            ),
            array(
                'field' => 'package_weight',
                'label' => 'Package Weight',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'package_length',
                'label' => 'Package Length',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'package_breadth',
                'label' => 'Package Breadth',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'package_height',
                'label' => 'Package Height',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'shipping_charges',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'cod_charges',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'discount',
                'label' => 'Discount',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            // array(
            //     'field' => 'order_amount',
            //     'label' => 'Order Total',
            //     'rules' => 'trim|required|numeric|greater_than[0]',
            // ),
            array(
                'field' => 'collectable_amount',
                'label' => 'Collectable Amount',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|integer|greater_than[0]',
            ),
            array(
                'field' => 'consigner_name',
                'label' => 'Consignor Name',
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces|required'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'warehouse Id',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'consigner_phone',
                'label' => 'Consignor Contact No.',
                'rules' => 'trim|exact_length[10]|numeric|required'
            ),
            array(
                'field' => 'consigner_pincode',
                'label' => 'Consignor Pin Code',
                'rules' => 'trim|exact_length[6]|numeric|required'
            ),
            array(
                'field' => 'consigner_city',
                'label' => 'Consignor City',
                'rules' => 'trim|min_length[2]|max_length[200]|required|regex_match[/^[][a-zA-Z@# ,().]+$/]'
            ),
            array(
                'field' => 'consigner_state',
                'label' => 'Consignor State',
                'rules' => 'trim|min_length[2]|max_length[200]|required|regex_match[/^[][a-zA-Z@# ,().]+$/]'
            ),
            array(
                'field' => 'consigner_address',
                'label' => 'Consignor Address',
                'rules' => 'trim|min_length[3]|max_length[200]|required'
            ),
            array(
                'field' => 'consigner_gst_number',
                'label' => 'Consignor GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'consignee_gst_number',
                'label' => 'Consignee GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'pickup_location',
                'label' => 'Pickup Location',
                'rules' => 'trim|required|in_list[franchise,customer]'
            ),
        );
       
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run())
        {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $this->load->library('wallet_lib');

        $this->load->model('orders_model');
        $order_id =  $this->orders_model->getByUserOrderID_orderid($this->account_id, $input_data['order_number']);

        if (!empty($order_id)) {
            $this->response([
                'status' => false,
                'message' => 'Order number already in use.',
            ], 404);

            // $res = ['response' => false, 'message' => 'ID already in use.'];
            // echo json_encode($res);
            // exit;
        }

        if (!$this->wallet_lib->checkUserCanShip($this->account_id))
        {
            $this->response([
                'status' => false,
                'message' => 'Wallet Balance is Low.',
            ], 404);
        }
        if (empty($input_data['products']) || !is_array($input_data['products']))
        {
            $this->response([
                'status' => false,
                'message' => 'products Items are required',
            ], 404);
        }
        if(strtolower($input_data['payment_method']) == 'prepaid' && $input_data['collectable_amount'] > 0)
        {
            $this->response([
                'status' => false,
                'message' => 'Incase prepaid, collectable amount should be zero',
            ], 404);
        }
        if (strtolower($input_data['payment_method']) == 'cod' && $input_data['collectable_amount'] == 0)
        {
            $this->response([
                'status' => false,
                'message' => 'Incase COD, collectable amount is required',
            ], 404);
        }
        if (!preg_match('/^\S.*\S$/', $input_data['consignee_pincode']))
        {
            $this->response([
                'status' => false,
                'message' => 'No whitespace allowed, only numbers.',
            ], 404);
        }

// pr($input_data,1);
        $this->load->library('pincode_lib'); 
        if (!$pincode_service = $this->pincode_lib->saascheckpincodeservicebycourier($input_data['consignee_pincode'], $input_data['courier_id'], $input_data['payment_method']))
        {
            $this->response([
                'status' => false,
                'message' => 'Pincode Not Serviceable.',
            ], 404);
        }
        if (!$pickup_pincode_service = $this->pincode_lib->saascheckpickupservicebycourier($input_data['consigner_pincode'], $input_data['courier_id'])) {
            $this->response([
                'status' => false,
                'message' => 'Pickup Not Available.',
            ], 404);
        }
        // pr($pincode_service);
        // pr($pickup_pincode_service);die;
        $products = $input_data['products'] ?? [];
        $order_total = 0;
        $save_product = array();
        $save_invoice = array();
        foreach ($products as $product) {
            if (empty($product['product_name'])) {
                $error = 'Please enter value for Product Name';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            } else if (empty($product['product_qty']) || !is_numeric($product['product_qty']) || $product['product_qty'] < 1) {
                $error = 'Only numeric value allowed for Quantity';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            } else if (empty($product['product_price']) || !is_numeric($product['product_price']) || $product['product_price'] < 1) {
                $error = 'Only numeric value allowed for Amount';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            // } else if (empty($product['product_hsn']) && $product['product_price'] >= 50000) {
            //     $error = 'Please enter value for HSN Code';
            //     $res = ['response' => false, 'message' => $error];
            //     echo json_encode($res);
            //     exit;
            // } else if (empty($product['product_tax_per']) && $product['product_price'] >= 50000) {
            //     $error = 'Please enter value for Product Tax Rate';
            //     $res = ['response' => false, 'message' => $error];
            //     echo json_encode($res);
            //     exit;
            // } else if (!empty($product['product_hsn']) && (!is_numeric($product['product_hsn']) || $product['product_hsn'] < 1)) {
            //     $error = 'Only numeric value allowed for HSN Code';
            //     $res = ['response' => false, 'message' => $error];
            //     echo json_encode($res);
            //     exit;
            }
            $save_product[] = array(
                'product_name' => $product['product_name'],
                'product_qty' => $product['product_qty'],
                'product_sku' => !empty($product['product_sku']) ? $product['product_sku'] : '',
                'product_price' => $product['product_price'],
                'product_hsn_code' => !empty($product['product_hsn']) ? $product['product_hsn'] : '',
                'product_tax_per' => !empty($product['product_tax_per']) ? $product['product_tax_per'] : ''
            );

            // $order_total += $product['product_qty'] * $product['product_price'];
            $order_total += $product['product_price'];
        }

        $shipping_charges=  isset($input_data['shipping_charges']) ? $input_data['shipping_charges'] : '0';
        $cod_charges=  isset($input_data['cod_charges']) ? $input_data['cod_charges'] : '0';
        $discount= isset($input_data['discount']) ? $input_data['discount'] : '0';
        $total_amonut=($order_total + $shipping_charges + $cod_charges) - $discount;

      

        if (strtolower($input_data['payment_method']) == 'cod' && $input_data['collectable_amount'] > $total_amonut) {
            $this->response([
                'status' => false,
                'message' => 'Collectable amount should be less than or equal to order amount 1',
            ], 404);
        }
        $collectibleAmount = 0;
        if(strtolower($input_data['payment_method']) == 'cod')
        {
            if($input_data['collectable_amount'] > 0)
            {
                $collectibleAmount = $input_data['collectable_amount'];
            }
            else
            {
                $collectibleAmount = $total_amonut;
            }
        }



        $consignee =  isset($input_data['consignee_name']) ? $input_data['consignee_name'] : array();

        $pickup_warehouse =  isset($input_data['consigner_name']) ? array('warehouse_name' =>$input_data['consigner_name'],'name' =>$input_data['consigner_name'],'phone' =>$input_data['consigner_phone'],'city' =>$input_data['consigner_city'],'state' =>$input_data['consigner_state'],'pincode' =>$input_data['consigner_pincode'],'address' =>$input_data['consigner_address'],'address_2'=>'','gst_number'=>$input_data['consigner_gst_number']) : array();

        $rto_warehouse =  isset($input_data['consigner_name']) ? array('warehouse_name' =>$input_data['consigner_name'],'name' =>$input_data['consigner_name'],'phone' =>$input_data['consigner_phone'],'city' =>$input_data['consigner_city'],'state' =>$input_data['consigner_state'],'pincode' =>$input_data['consigner_pincode'],'address' =>$input_data['consigner_address'],'address_2'=>'','gst_number'=>$input_data['consigner_gst_number']) : array();
        $order_data = array();
        // $order_items =  isset($input_data['order_items']) ? $input_data['order_items'] : array();
        $this->load->library('warehouse_lib');
       // pr($pickup_warehouse,1);
        $pickup_warehouse_id  = $this->matchWarehouse($pickup_warehouse);
        $rto_warehouse_id  = $this->matchWarehouse($rto_warehouse);
        
        if (strtolower($input_data['payment_method']) == 'cod')
        {
            $order_data['payment_method'] = 'COD';
        }
        $order_save = array(
            'user_id' => $this->account_id,
            'order_date' => time(),
            'order_id' => isset($input_data['order_number']) ? $input_data['order_number'] : '',
            'shipping_charges' => $shipping_charges,
            'cod_charges' => $cod_charges,
            'discount' => $discount,
            'order_amount' => $total_amonut,
            'collectable_amount' =>  $collectibleAmount,
            'order_payment_type' => isset($input_data['payment_method']) ? $input_data['payment_method'] : 'COD',
            'shipping_fname' => isset($input_data['consignee_name']) ? $input_data['consignee_name'] : '',
            'shipping_lname' => '',
            'shipping_address' => isset($input_data['consignee_address']) ? $input_data['consignee_address'] : '',
            'shipping_address_2' => isset($input_data['consignee_address_2']) ? $input_data['consignee_address_2'] : '',
            'shipping_phone' => isset($input_data['consignee_phone']) ? $input_data['consignee_phone'] : '',
            'shipping_city' => isset($input_data['consignee_city']) ? $input_data['consignee_city'] : '',
            'shipping_state' => isset($input_data['consignee_state']) ? $input_data['consignee_state'] : '',
            'shipping_country' => 'India',
            'shipping_zip' => isset($input_data['consignee_pincode']) ? $input_data['consignee_pincode'] : '',
            'package_weight' => isset($input_data['package_weight']) ? ((floor($input_data['package_weight'] / 500) >= 1) ? $input_data['package_weight'] : 500) : 500,
            'package_length' => isset($input_data['package_length']) ? $input_data['package_length'] : '',
            'package_breadth' => isset($input_data['package_breadth']) ? $input_data['package_breadth'] : '',
            'package_height' => isset($input_data['package_height']) ? $input_data['package_height'] : '',
            'order_source' => 'SAAS ECOM API',
        );
        $order_id = $this->orders_lib->insertOrder($order_save);

        foreach ($save_product as $single_product)
        {
            $product_save = array(
                'order_id' => $order_id,
                'product_name' => $single_product['product_name'],
                'product_qty' => $single_product['product_qty'],
                'product_price' => $single_product['product_price'],
                'product_sku' => !empty($single_product['product_sku']) ? $single_product['product_sku'] : '',
            );
            $this->orders_lib->insertProduct($product_save);
        }
        $awb_data = $this->orders_lib->ecomsaasorderbook($order_id, $this->account_id, $pickup_warehouse_id, $rto_warehouse_id, $input_data['courier_id']);
     
        if (!$awb_data)
        {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'cancelled');
            $this->response([
                'status' => false,
                'message' => $this->orders_lib->get_error(),
            ], 404);
        }
      
        $shipment = $this->shipping_lib->saasgetshipmentbyid($awb_data['shipment_id']);
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->account_id);
        $label = $this->shipping_lib->generateLabel(array($shipment->ship_id), $user->label_format, $this->account_id);
        $return = array(
            'order_id' => $shipment->order_number,
            'shipment_id' => $shipment->ship_id,
            'awb_number' => $shipment->awb_number,
            'courier_id' => $shipment->courier_id,
            'courier_name' => $shipment->name,
            'status' => $shipment->ship_status,
            'payment_method' => strtolower($shipment->order_payment_type),
            "fwd_destination_code" =>!empty($pincode_service->area_code) ? $pincode_service->area_code : '',
            'label' => $label
        );
        $this->response([
            'status' => true,
            'data' => $return,
        ], 200);
    }

    private function saasfracnhisebooking()
    {
        $this->load->library('warehouse_lib');
        $this->load->library('courier_lib');
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'order_number',
                'label' => 'Order Number',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[cod,prepaid]',
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee name',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee_address',
                'label' => 'Consignee Address',
                'rules' => 'trim|required|min_length[5]|max_length[200]',
            ),
            array(
                'field' => 'consignee_address_2',
                'label' => 'Consignee Address 2',
                'rules' => 'trim|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee_city',
                'label' => 'Consignee City',
                'rules' => 'trim|required|min_length[1]|max_length[40]|regex_match[/^[][a-zA-Z@# ,().]+$/]',
            ),
            array(
                'field' => 'consignee_state',
                'label' => 'Consignee State',
                'rules' => 'trim|required|min_length[1]|max_length[40]|regex_match[/^[][a-zA-Z@# ,().]+$/]',
            ),
            array(
                'field' => 'consignee_pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|integer',
            ),
            array(
                'field' => 'consignee_phone',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]|integer',
            ),
            array(
                'field' => 'package_weight',
                'label' => 'Package Weight',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'package_length',
                'label' => 'Package Length',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'package_breadth',
                'label' => 'Package Breadth',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'package_height',
                'label' => 'Package Height',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'shipping_charges',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'cod_charges',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'discount',
                'label' => 'Discount',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            // array(
            //     'field' => 'order_amount',
            //     'label' => 'Order Total',
            //     'rules' => 'trim|required|numeric|greater_than[0]',
            // ),
            array(
                'field' => 'collectable_amount',
                'label' => 'Collectable Amount',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|integer|greater_than[0]',
            ),
            array(
                'field' => 'consigner_name',
                'label' => 'Consignor Name',
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces|required'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'warehouse Id',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'consigner_phone',
                'label' => 'Consignor Contact No.',
                'rules' => 'trim|exact_length[10]|numeric|required'
            ),
            array(
                'field' => 'consigner_pincode',
                'label' => 'Consignor Pin Code',
                'rules' => 'trim|exact_length[6]|numeric|required'
            ),
            array(
                'field' => 'consigner_city',
                'label' => 'Consignor City',
                'rules' => 'trim|min_length[2]|max_length[200]|required|regex_match[/^[][a-zA-Z@# ,().]+$/]'
            ),
            array(
                'field' => 'consigner_state',
                'label' => 'Consignor State',
                'rules' => 'trim|min_length[2]|max_length[200]|required|regex_match[/^[][a-zA-Z@# ,().]+$/]'
            ),
            array(
                'field' => 'consigner_address',
                'label' => 'Consignor Address',
                'rules' => 'trim|min_length[3]|max_length[200]|required'
            ),
            array(
                'field' => 'consigner_gst_number',
                'label' => 'Consignor GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'consignee_gst_number',
                'label' => 'Consignee GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'pickup_location',
                'label' => 'Pickup Location',
                'rules' => 'trim|required|in_list[franchise,customer]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
        {
            $this->load->library('orders_lib');
            $this->load->model('orders_model');
            $order_id =  $this->orders_model->getByUserOrderID_orderid($this->account_id, $input_data['order_number']);

            if (!empty($order_id)) {
                $res = ['response' => false, 'message' => 'Order number already in use.'];
                echo json_encode($res);
                exit;
            }
            if (!empty($input_data['courier_id'])) {
                $this->load->model('franchise_model');
                $courier_id = $input_data['courier_id'];
                $existing_courier = $this->franchise_model->getByIDs($courier_id, $this->account_id);
                if (empty($existing_courier)) {
                    $res = ['response' => false, 'message' => 'Please check courier Id.'];
                    echo json_encode($res);
                    exit;
                } else {
                    $courier_id = $input_data['courier_id'];
                }
            }else{
                $courier_id = 'autoship';
            }

            if (!preg_match('/^\S.*\S$/', $input_data['consignee_pincode'])) {
                $res = ['response' => false, 'message' => 'The Consignee Pincode field have only numbers. No whitespace allowed.'];
                echo json_encode($res);
                exit;
            }

            $this->load->library('franchise_pincode_lib');

            if (!$pincode_service = $this->franchise_pincode_lib->getPincodeService($this->account_id, $input_data['consignee_pincode'], $input_data['payment_method'], strtolower('ecom'))) {
                $res = ['response' => false, 'message' => 'Pincode not serviceable.'];
                echo json_encode($res);
                exit;

            }

            if (!$pincode_service = $this->franchise_pincode_lib->getPickupService($input_data['consigner_pincode'], 'ecom')) {
                $res = ['response' => false, 'message' => 'Pickup not available.'];
                echo json_encode($res);
                exit;
            }

            //check user wallet balance
            $this->load->library('wallet_lib');

            if (!$this->wallet_lib->checkUserCanShip($this->account_id)) {
                $error = 'Wallet balance is low. Please recharge.';
                $res = ['status' => false, 'message' => $error];
                $this->response($res, 422);
            }

            // Used for TAT
            if (!$this->wallet_lib->checkUserByTatStatus($this->account_id)) {
                $error =  $this->wallet_lib->getMessageBillingBlockStatus();
                $res = ['status' => false, 'message' => $error];
                $this->response($res, 422);
            }
            

            $this->db->where(['pincode' =>  $input_data['consigner_pincode']]);

            $this->db->limit(1);
            $consignerPincode = $this->db->get('franchise_pincodes')->row();
            if(!empty($input_data['consignee_pincode'])){
                $this->db->where(['pincode' =>  $input_data['consignee_pincode']]);

                $this->db->limit(1);
                $consigneePincode = $this->db->get('franchise_pincodes')->row();
    
            }
            

            $this->load->library('warehouse_lib');

            if (!empty($input_data['warehouse_id']) &&  $input_data['warehouse_id'] != '0')
            {
                $warehouse_id =  $input_data['warehouse_id'];
            }
            else
            {
                $existing_warehouse = $this->warehouse_lib->getUserWarehouseByName($this->account_id, $input_data['consigner_name']);
                if ($existing_warehouse)
                {
                    //match all keys with the posted data
                    if (
                        strtolower($existing_warehouse->name == $input_data['consigner_name']) &&
                        strtolower($existing_warehouse->contact_name == $input_data['consigner_name']) &&
                        strtolower($existing_warehouse->phone == $input_data['consigner_phone']) &&
                        strtolower($existing_warehouse->city == $consignerPincode->city) &&
                        strtolower($existing_warehouse->state == $consignerPincode->state_code) &&
                        strtolower($existing_warehouse->zip == $input_data['consigner_pincode'])
                    )
                        $warehouse_id =  $existing_warehouse->id;
                    if (empty($warehouse_id))
                    {
                        if ($input_data['pickup_location'] == 'customer')
                        {
                            $save = array(
                                'user_id' => $this->account_id,
                                'name' => $input_data['consigner_name'],
                                'contact_name' => $input_data['consigner_name'],
                                'phone' => $input_data['consigner_phone'],
                                'address_1' => $input_data['consigner_address'],
                                'city' => $consignerPincode->city,
                                'state' => $consignerPincode->state_code,
                                'country' => 'India',
                                'zip' => $input_data['consigner_pincode'],
                                'gst_number' => !empty($input_data['consigner_gst_number']) ? $input_data['consigner_gst_number'] : '',
                                'active' => '1'
                            );
                            $warehouse_id = $this->warehouse_lib->create($save);
                        }
                        else
                        {
                            $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->account_id);
                            $warehouse_id =  $default_warehouse->id;
                        }
                    }
                }
                else
                {
                    if ($input_data['pickup_location'] == 'customer')
                    {
                        $save = array(
                            'user_id' => $this->account_id,
                            'name' => $input_data['consigner_name'],
                            'contact_name' => $input_data['consigner_name'],
                            'phone' => $input_data['consigner_phone'],
                            'address_1' => $input_data['consigner_address'],
                            'city' => $consignerPincode->city,
                            'state' => $consignerPincode->state_code,
                            // 'city' =>   $input_data['consigner_city'],
                            // 'state' => $input_data['consigner_state'],
                            'country' => 'India',
                            'zip' => $input_data['consigner_pincode'],
                            'gst_number' => !empty($input_data['consigner_gst_number']) ? $input_data['consigner_gst_number'] : '',
                            'active' => '1'
                        );

                        $warehouse_id = $this->warehouse_lib->create($save);
                    }
                    else
                    {
                        $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->account_id);
                        $warehouse_id =  $default_warehouse->id;
                    }
                }
            }

            $this->load->library('Customer_lib');
            $this->load->model('customer_model');
            $existing_user =  $this->customer_model->getCustomerUserByName($this->account_id, $input_data['consigner_name']);
            //   $cus_id;
            if ($existing_user) {
                //match all keys with the posted data
                if (
                    strtolower($existing_user->fname == $input_data['consigner_name']) &&
                    strtolower($existing_user->phone == $input_data['consigner_phone']) &&
                    strtolower($existing_user->city == $consignerPincode->city) &&
                    strtolower($existing_user->state == $consignerPincode->state_code) &&
                    strtolower($existing_user->pincode == $input_data['consigner_pincode']) &&
                    strtolower($existing_user->address == $input_data['consigner_address'])
                )
                    $cus_id =  $existing_user->id;

                if (empty($cus_id)) {
                    $customer_data = [
                        'fname'           => $input_data['consigner_name'],
                        'address'         => $input_data['consigner_address'],
                        'phone'           => $input_data['consigner_phone'],
                        'email'           => '',
                        'city'            => $consignerPincode->city,
                        'state'           => $consignerPincode->state_code,
                        'country'         => 'India',
                        'pincode'         => $input_data['consigner_pincode'],
                        'gst_number'      => !empty($input_data['consigner_gst_number']) ? $input_data['consigner_gst_number'] : '',
                        'parent_id'       => $this->account_id,
                        'pickup_location' => $input_data['pickup_location'],
                        'is_login'        => 0,
                        'status'          => '1',
                        'warehouse_id'    => $warehouse_id,
                        'password'        => 12345,
                    ];

                    $cus_id = $this->customer_lib->create_user($customer_data);
                } else {
                    if ($input_data['pickup_location'] == 'customer') {
                        $this->customer_model->update($cus_id, ['pickup_location' => 'customer']);
                    }
                }
            } else {
                $customer_data = [
                    'fname'           => $input_data['consigner_name'],
                    'address'         => $input_data['consigner_address'],
                    'phone'           => $input_data['consigner_phone'],
                    'email'           => '',
                    // 'city'            => $input_data['consigner_city'],
                    // 'state'           => $input_data['consigner_state'],
                    'city' => $consignerPincode->city,
                    'state' => $consignerPincode->state_code,
                    'country'         => 'India',
                    'pincode'         => $input_data['consigner_pincode'],
                    'gst_number'      => !empty($input_data['consigner_gst_number']) ? $input_data['consigner_gst_number'] : '',
                    'parent_id'       => $this->account_id,
                    'pickup_location' => $input_data['pickup_location'],
                    'is_login'        => 0,
                    'status'          => '1',
                    'warehouse_id'    => $warehouse_id,
                    'password'        => 12345,
                ];

                $cus_id = $this->customer_lib->create_user($customer_data);
            }

            $save_product = array();
            $save_invoice = array();
            $order_total = 0;

            // $business_type = isset($input_data['business_type'])?strtolower($input_data['business_type']):'b2c';
            $business_type = 'b2c';
            // pr( $business_type ,1);
            switch ($business_type) {
                case 'b2c':
                    if (empty($input_data['weight']) || !is_numeric($input_data['weight'])) {
                        $error = 'Required Item Weight';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    } else if (empty($input_data['length']) || !is_numeric($input_data['length'])) {
                        $error = 'Required Item Length';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    } else if (empty($input_data['breadth']) || !is_numeric($input_data['length'])) {
                        $error = 'Required Item Breadth';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    } else if (empty($input_data['height']) || !is_numeric($input_data['length'])) {
                        $error = 'Required Item Height';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    }
                    if(strtolower($input_data['payment_method']) == 'prepaid' && $input_data['collectable_amount'] > 0){
                        $error = 'Incase prepaid, collectable amount should be zero';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    }
                    if (strtolower($input_data['payment_method']) == 'cod' && $input_data['collectable_amount'] == 0) {
                        $error = 'Incase COD, collectable amount is required';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    }



                    // $products = $input_data['order_items'] ?? [];
                    $products = $input_data['products'] ?? [];
                    // pr( $products,1);
                    foreach ($products as $product) {
                        if (empty($product['product_name'])) {
                            $error = 'Please enter value for Product Name';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (empty($product['product_qty']) || !is_numeric($product['product_qty']) || $product['product_qty'] < 1) {
                            $error = 'Only numeric value allowed for Quantity';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (empty($product['product_price']) || !is_numeric($product['product_price']) || $product['product_price'] < 1) {
                            $error = 'Only numeric value allowed for Amount';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (empty($product['product_hsn']) && $product['product_price'] >= 50000) {
                            $error = 'Please enter value for HSN Code';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (empty($product['product_tax_per']) && $product['product_price'] >= 50000) {
                            $error = 'Please enter value for Product Tax Rate';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (!empty($product['product_hsn']) && (!is_numeric($product['product_hsn']) || $product['product_hsn'] < 1)) {
                            $error = 'Only numeric value allowed for HSN Code';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                        $save_product[] = array(
                            'product_name' => $product['product_name'],
                            'product_qty' => $product['product_qty'],
                            'product_sku' => !empty($product['product_sku']) ? $product['product_sku'] : '',
                            'product_price' => $product['product_price'],
                            'product_hsn_code' => !empty($product['product_hsn']) ? $product['product_hsn'] : '',
                            'product_tax_per' => !empty($product['product_tax_per']) ? $product['product_tax_per'] : ''
                        );

                        // $order_total += $product['product_qty'] * $product['product_price'];
                        $order_total += $product['product_price'];
                    }
                    
                    $shipping_charges=  isset($input_data['shipping_charges']) ? $input_data['shipping_charges'] : '0';
                    $cod_charges=  isset($input_data['cod_charges']) ? $input_data['cod_charges'] : '0';
                    $discount= isset($input_data['discount']) ? $input_data['discount'] : '0';
                    $total_amonut=($order_total+$shipping_charges+$cod_charges)-$discount;
                
                    if (strtolower($input_data['payment_method']) == 'cod' && $input_data['collectable_amount'] > $total_amonut) {
                        $error = 'Collectable amount should be less than or equal to order amount';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    }

                    $collectibleAmount = 0;
                    if(strtolower($input_data['payment_method']) == 'cod'){
                        if($input_data['collectable_amount'] > 0){
                        $collectibleAmount = $input_data['collectable_amount'];
                        }else{
                            $collectibleAmount = $total_amonut;
                        }
                    }

                    $invoice_value = 0;
                    $invoices = $input_data['invoice'] ?? [];
                    foreach ($invoices as $invoice) {
                        if ($total_amonut > 49999 && empty($invoice['invoice_number'])) {
                            $error = 'Invoice Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($total_amonut > 49999 && empty($invoice['invoice_date'])) {
                            $error = 'Invoice Date Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($total_amonut > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($total_amonut > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($total_amonut > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        if (!empty($invoice['invoice_number']) && !empty($invoice['invoice_date'])) {
                            $save_invoice[] = array(
                                'invoice_number'    => !empty($invoice['invoice_number']) ? $invoice['invoice_number'] : '',
                                'invoice_date'      => !empty($invoice['invoice_date']) ?  date('Y-m-d', strtotime($invoice['invoice_date'])) : '',
                                'invoice_value'     => $total_amonut,
                                'ebill_number'      => !empty($invoice['ebill_number']) ? $invoice['ebill_number'] : '',
                                'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                            );
                        }

                        // $invoice_value += $order_total;
                        $invoice_value += $total_amonut;
                    }
                    $save_order = array(
                        'user_id'               => $this->account_id,
                        'order_id'              => $input_data['order_number'],
                        'order_amount'          =>  $total_amonut,
                        'order_type'            => 'ecom',
                        'order_payment_type'    => $input_data['payment_method'],
                        'shipping_fname'        => $input_data['consignee_name'],
                        'shipping_lname'        => '',
                        'shipping_address'      => $input_data['consignee_address'],
                        'shipping_phone'        => $input_data['consignee_phone'],
                        'shipping_city'         => $consigneePincode->city,
                        'shipping_state'        => $consigneePincode->state_code,
                        'shipping_country'      => 'India',
                        'shipping_zip'          => $input_data['consignee_pincode'],
                        'shipping_gst_number'   => !empty($input_data['consignee_gst_number']) ? $input_data['consignee_gst_number'] : '',
                        'package_weight'        => (!empty($input_data['weight']) && is_numeric($input_data['weight'])) ? $input_data['weight'] : 500,
                        'package_length'        => $input_data['length'] ?? 10,
                        'package_height'        => $input_data['height'] ?? 10,
                        'package_breadth'       => $input_data['breadth'] ?? 10,
                        'warehouse_id'          => $warehouse_id,
                        'order_date'            => time(),
                        'business_type'         => 'b2c',
                        'customer_id'           => $cus_id,
                        'child_id'              => $this->child_id,
                        'shipping_charges'      => isset($input_data['shipping_charges']) ? $input_data['shipping_charges'] : '0',
                        'cod_charges'           => isset($input_data['cod_charges']) ? $input_data['cod_charges'] : '0',
                        'discount'              => isset($input_data['discount']) ? $input_data['discount'] : '0',
                        'collectable_amount'    => $collectibleAmount,
                        'order_source'          => 'SAAS Franchise API',
                    );
                    if (!empty($order_id)) {
                        $this->orders_lib->update($order_id, $save_order);
                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($order_id);
                    } else {
                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    foreach ($save_product as $single_product) {
                        $single_product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($single_product);
                    }

                    if ($save_invoice) {
                        foreach ($save_invoice as $single_invoice) {
                            $single_invoice['order_id'] = $order_id;
                            $single_invoice['order_type'] = 'ecom';
                            $this->orders_lib->insertInvoice($single_invoice);
                        }
                    }
                    break;
            }
            // $courier_id = $input_data['courier_id'];
            $res = ['response' => true, 'message' => 'Order Saved', 'id' => $order_id, 'warehouse_id' => $warehouse_id];
            // echo json_encode($res);exit;
            $this->ship($order_id, $courier_id);
            exit;
        }
        else
        {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
        $this->response([
            'status' => true,
            'data' => $return,
        ], 200);
    }

    private function matchWarehouse($warehouse = array())
    {
      
        if (empty($warehouse['warehouse_name']))
            return false;

        //first check if existing warehouse by name
     
        $existing_warehouse = $this->warehouse_lib->getUserWarehouseByName($this->account_id, $warehouse['warehouse_name']);
        // pr($existing_warehouse,1);
        if ($existing_warehouse) {
            //match all keys with the posted data
            if (
                strtolower($existing_warehouse->name == $warehouse['warehouse_name']) &&
                strtolower($existing_warehouse->contact_name == $warehouse['name']) &&
                strtolower($existing_warehouse->phone == $warehouse['phone']) &&
                strtolower($existing_warehouse->city == $warehouse['city']) &&
                strtolower($existing_warehouse->state == $warehouse['state']) &&
                strtolower($existing_warehouse->zip == $warehouse['pincode'])
            )
                return $existing_warehouse->id;
        }

        //create warehosue using the details
        $save = array(
            'user_id' => $this->account_id,
            'name' => $warehouse['warehouse_name'],
            'contact_name' => $warehouse['name'],
            'phone' => $warehouse['phone'],
            'address_1' => $warehouse['address'],
            'address_2' => $warehouse['address_2'],
            'city' => $warehouse['city'],
            'state' => $warehouse['state'],
            'country' => 'India',
            'zip' => $warehouse['pincode'],
            'gst_number' => !empty($warehouse['gst_number']) ? $warehouse['gst_number'] : '',
            'active' => '1'
        );
// pr( $save ,1);
        $new_id = $this->warehouse_lib->create($save);
        $this->warehouse_lib->createUpdateWarehouseWithCourier($new_id);

        return $new_id;
    }

    function ship($order_id = false, $courier_id = false)
    {
        $this->load->model('User_logs_model');
        $this->load->library('allocation_lib');
        $this->load->library('orders_lib');
        $order = $this->orders_lib->getByID($order_id);
        $this->load->library('courier_lib');

        $order_products = $this->orders_lib->getOrderProductsGrouped($order_id);
       
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;
        $this->load->library('warehouse_lib');
        $warehouse = $this->warehouse_lib->getByID($order->warehouse_id);

        $selected_courier = $courier_id;
        $courier_id = apply_filters('order_ship.courier_filter', $selected_courier, $order, $warehouse, true);

        if (!$courier_id) {
            $res = ['response' => false, 'message' => 'No Autoship rule found'];
            echo json_encode($res);
            exit;
        }
        
        $courier = $this->courier_lib->getByID($courier_id);
        if (empty($order) || empty($courier) || ($order->user_id != $this->account_id) || empty($order->warehouse_id)) {
            $res = ['response' => false, 'message' => 'Invalid Request'];
            echo json_encode($res);
            exit;
        } elseif ($order->fulfillment_status != 'new') {
            // $this->user_logs_model->saveLogInDB('Order is already_' .$order->fulfillment_status,'Request Data(User Id_'.$order->user_id.')','error_Order_booked');
            $res = ['response' => false, 'message' => 'Order is already booked'];
            echo json_encode($res);
            exit;
        } else {
            $this->orders_lib->update($order_id, array('courier_id' => $courier_id, 'courier_mode' => $courier->courier_type));

            //process order for shipment
            if (!$awb_data = $this->orders_lib->shipAPIOrder($order_id, $order->user_id, $order->warehouse_id, $order->warehouse_id, $courier_id)) {
                $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                $res = ['response' => false, 'message' => $this->orders_lib->get_error()];
                echo json_encode($res);
                exit;
            } else {
                $order = $this->orders_lib->getByID($order_id);
                if (empty($order)) {
                    $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                    $res = ['response' => false, 'message' => 'Order not found'];
                    echo json_encode($res);
                    exit;
                }


                $this->load->library('customer_lib');
                $consigner = $this->customer_lib->getUserAndWarehouseByID($order->customer_id);
                if (empty($consigner)) {
                    $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                    $res = ['response' => false, 'message' => 'Consignor details not found'];
                    echo json_encode($res);
                    exit;
                }

                //get order product name
                $products = $this->orders_lib->getOrderProducts($order_id);
                if (empty($products)) {
                    $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                    $res = ['response' => false, 'message' => 'Product Details Missing'];
                    echo json_encode($res);
                    exit;
                }

                $this->load->library('shipping_lib');

                $this->load->config('pricing');

                $shipment_id = $awb_data['shipment_id'];

                // $shipment = $this->shipping_lib->getByID($shipment_id);
                $shipment = $this->shipping_lib->saasgetshipmentbyid($awb_data['shipment_id']);

                if (empty($shipment->awb_number)) {
                    $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                    $res = ['response' => false, 'message' => 'Order not booked'];
                    echo json_encode($res);
                    exit;
                }

                // update orders - add courier id in table
                $this->orders_lib->update($order_id, array('courier_id' => $courier_id, 'shipment_id' => $shipment_id));

                $courier_type = !empty($courier->courier_type) ? $courier->courier_type : 'surface';
                if (empty($shipment->updated_charges)) {
                    $mrp_markup = $this->config->item('mrp_markup');

                    $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                    $flat_percentage = ($shipment->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                    $shipment->updated_charges_value = ($flat_percentage) ? round(($shipment->total_fees * $flat_percentage) / 100, 2) : '';
                }

                // $shipment->products = $products;
                // $shipment->order = $order;
                // $shipment->consigner = $consigner;

                $invoices = $this->orders_lib->getOrderInvoice($order_id);
               // $shipment->invoices = $invoices;

                $this->load->library('user_lib');
                $user = $this->user_lib->getByID($this->account_id);

                $shipmentIdForLabel = array($shipment->ship_id);

                $label = $this->shipping_lib->generateLabel($shipmentIdForLabel, $user->label_format);

                $this->shipping_lib->update($shipment->ship_id, array('child_id' => $this->child_id));

                $fwd_destination_code = $this->shipping_lib->getFwdDestinationCodeFrranchise($order->shipping_zip,$order->order_payment_type);
                $fwd_destination_code = !empty($fwd_destination_code) ? $fwd_destination_code : '';


                // $res=['response'=>true, 'message'=>'booked', 'shipping_id'=>$shipment_id, 'shipment'=>$shipment];

                // $res = ['message' => 'booked', 'shipping_id' => $shipment_id, 'awb_number' => $shipment->awb_number, 'courier_id' => $shipment->courier_id, 'fwd_destination_code' =>$fwd_destination_code, 'label' => $label];
                //echo $shipment->order->order_number;"-----t3eee--".$order->order_number;

                $return = array(
                    'order_id' => $shipment->order_number,
                    'shipment_id' => $shipment->ship_id,
                    'awb_number' => $shipment->awb_number,
                    'courier_id' => $shipment->courier_id,
                    'courier_name' => $shipment->name,
                    'status' => $shipment->ship_status,
                    'payment_method' => strtolower($shipment->order_payment_type),
                    "fwd_destination_code" =>!empty($fwd_destination_code) ? $fwd_destination_code : '',
                    'label' => $label
                );

                $this->response([
                    'status' => true,
                    'data' => $return,
                ], 200);

               
                // echo json_encode($res);
                // exit;
            }
        }
    }
}
