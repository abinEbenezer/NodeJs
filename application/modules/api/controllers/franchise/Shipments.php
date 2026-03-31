<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Shipments extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();

        $this->methods['index_post']['limit'] = 10;
        $this->methods['courier_get']['limit'] = 10;

        if (!empty($this->_apiuser))
            $this->account_id = $this->_apiuser->user_id;
        $this->load->library('orders_lib');
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');
        $this->load->library('user_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0') {

                $user = $this->user_lib->getUserByEmailAndId($api_data->user_id, $api_data->email);

                if($user == 1){
                        $this->account_id = $api_data->user_id;
                        $this->child_id = 0;
                }else{
                    $this->response([
                        'status' => false,
                        'message' => 'Kindly check the correct end point as per given API document.'
                    ], 404);
                }
            } else {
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
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD]'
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
                'rules' => 'trim|min_length[2]|max_length[200]|required'
            ),
            array(
                'field' => 'consigner_state',
                'label' => 'Consignor State',
                'rules' => 'trim|min_length[2]|max_length[200]|required'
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
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|max_length[100]|required'
            ),
            array(
                'field' => 'consignee_phone',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]|numeric|required'
            ),
            array(
                'field' => 'consignee_pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric|required'
            ),
            array(
                'field' => 'consignee_city',
                'label' => 'Consignee City',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'consignee_state',
                'label' => 'Consignee State',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'consignee_address',
                'label' => 'Consignee Address',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'consignee_gst_number',
                'label' => 'Consignee GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|numeric|required'
            ),
            array(
                'field' => 'length',
                'label' => 'Length',
                'rules' => 'trim|numeric|required'
            ),
            array(
                'field' => 'height',
                'label' => 'Height',
                'rules' => 'trim|numeric|required'
            ),
            array(
                'field' => 'breadth',
                'label' => 'Breadth',
                'rules' => 'trim|numeric|required'
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier Id',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'pickup_location',
                'label' => 'Pickup Location',
                'rules' => 'trim|required|in_list[franchise,customer]'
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
            array(
                'field' => 'order_amount',
                'label' => 'Order Total',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'collectable_amount',
                'label' => 'Collectable Amount',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {

            $this->load->library('orders_lib');
            $this->load->model('orders_model');
            $order_id =  $this->orders_model->getByUserOrderID_orderid($this->account_id, $input_data['id']);

            if (!empty($order_id)) {
                $res = ['response' => false, 'message' => 'ID already in use.'];
                echo json_encode($res);
                exit;
            }

            if ($input_data['weight'] > 20000) {
                $error = 'B2C courier is not available for more then 20KG';
                $res = ['status' => false, 'message' => $error];
                $this->response($res, 404);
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
                $error = 'The Consignee Pincode field have only numbers. No whitespace allowed.';
                $res = ['status' => false, 'message' => $error];
                $this->response($res, 422);
            }

            $this->load->library('franchise_pincode_lib');

            if (!$pincode_service = $this->franchise_pincode_lib->getPincodeService($this->account_id, $input_data['consignee_pincode'], $input_data['payment_method'], strtolower('ecom'))) {
                $error = 'Pincode not serviceable.';
                $res = ['status' => false, 'message' => $error];
                $this->response($res, 422);
            }

            if (!$pincode_service = $this->franchise_pincode_lib->getPickupService($input_data['consigner_pincode'], 'ecom')) {
                $error = 'Pickup not available.';
                $res = ['status' => false, 'message' => $error];
                $this->response($res, 422);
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

            if (!empty($input_data['warehouse_id']) &&  $input_data['warehouse_id'] != '0') {
                $warehouse_id =  $input_data['warehouse_id'];
            } else {
                $existing_warehouse = $this->warehouse_lib->getUserWarehouseByName($this->account_id, $input_data['consigner_name']);

                if ($existing_warehouse) {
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
                    if (empty($warehouse_id)) {
                        if ($input_data['pickup_location'] == 'customer') {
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
                        } else {
                            $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->account_id);
                            $warehouse_id =  $default_warehouse->id;
                        }
                    }else{
                       
                        if ($input_data['pickup_location'] == 'customer') {
                            $warehouse_id =  $existing_warehouse->id;
                        } else {
                            $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->account_id);
                            $warehouse_id =  $default_warehouse->id;
                        }
                    }
                } else {
                    if ($input_data['pickup_location'] == 'customer') {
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
                    } else {
                        $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->account_id);
                        $warehouse_id =  $default_warehouse->id;
                    }
                }
            }

            $this->load->library('Customer_lib');
            $this->load->model('customer_model');
            $existing_user =  $this->customer_model->getCustomerUserByName($this->account_id, $input_data['consigner_name']);
           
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



                    $products = $input_data['products'] ?? [];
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
                   
                    if (strtolower($input_data['payment_method']) == 'cod' && $input_data['collectable_amount'] > $input_data['order_amount']) {
                        $error = 'Collectable amount should be less than or equal to order amount';
                        $res = ['status' => false, 'message' => $error];
                        $this->response($res, 422);
                    }

                    // if ($input_data['order_amount'] != $total_amonut) { 
                    //     $error = 'Order amount do not match product amounts. ';
                    //     $res = ['status' => false, 'message' => $error];
                    //     $this->response($res, 422);
                    // }
                    
                    $collectibleAmount = 0;
                    if(strtolower($input_data['payment_method']) == 'cod'){
                        if($input_data['collectable_amount'] > 0){
                           $collectibleAmount = $input_data['collectable_amount'];
                        }else{
                            $collectibleAmount = $input_data['order_amount'];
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
                        } else if ($total_amonut > 49999 && !empty($invoice['ebill_number'])) {
                            $this->load->library('customer_lib');
                            $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                             
                            if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                                $this->data['error'] = $ebn_response->ebnMessage;
                                $res = ['response' => false, 'message' => $this->data['error']];
                                echo json_encode($res);
                                exit;
                               
                            }
                            $invoice['ebill_expiry_date'] =  ($ebn_response->validUpto) ? $ebn_response->validUpto : $invoice['ebill_expiry_date'];
                                                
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
                    // pr($save_invoice,1); die;
                    $save_order = array(
                        'user_id'               => $this->account_id,
                        'order_id'              => $input_data['id'],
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
                        'order_source'          => 'franchise api',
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
    
            $res = ['response' => true, 'message' => 'Order Saved', 'id' => $order_id, 'warehouse_id' => $warehouse_id];
            
         

            $this->ship($order_id, $courier_id);
            exit;
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
    }

    function ship($order_id = false, $courier_id = false)
    {
        $this->load->model('User_logs_model');

        $this->load->library('allocation_lib');
        $this->load->library('orders_lib');
        $order = $this->orders_lib->getByID($order_id);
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

        $this->load->library('courier_lib');
        $courier = $this->courier_lib->getByID($courier_id);
        
        if (empty($order) || ($order->user_id != $this->account_id) || empty($order->warehouse_id)) {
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

                $shipment = $this->shipping_lib->getByID($shipment_id);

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

                $shipment->products = $products;
                $shipment->order = $order;
                $shipment->consigner = $consigner;

                $invoices = $this->orders_lib->getOrderInvoice($order_id);
                $shipment->invoices = $invoices;

                $this->load->library('user_lib');
                $user = $this->user_lib->getByID($this->account_id);

                $shipmentIdForLabel = array($shipment->id);

                $label = $this->shipping_lib->generateLabel($shipmentIdForLabel, $user->label_format);

                $this->shipping_lib->update($shipment->id, array('child_id' => $this->child_id));

                $fwd_destination_code = $this->shipping_lib->getFwdDestinationCodeFrranchise($order->shipping_zip,$order->order_payment_type);
                $fwd_destination_code = !empty($fwd_destination_code) ? $fwd_destination_code : '';


                // $res=['response'=>true, 'message'=>'booked', 'shipping_id'=>$shipment_id, 'shipment'=>$shipment];

                $res = ['response' => true, 'message' => 'booked', 'shipping_id' => $shipment_id, 'awb_number' => $shipment->awb_number, 'courier_id' => $shipment->courier_id,'courier_name'=>$courier->name, 'fwd_destination_code' =>$fwd_destination_code, 'label' => $label];
                echo json_encode($res);
                exit;
            }
        }
    }

    function courier_get()
    {
        $return = array();

        $this->load->library('courier_lib');
        $results = $this->courier_lib->userAvailableFranchiseCouriers($this->account_id, $order_type = 'ecom');

        if (!empty($results)) {
            foreach ($results as $result) {
                $return[] = array(
                    'id' => $result->id,
                    'name' => $result->name
                );
            }
        }

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }



    function cancel_shipment_post()
    {

        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'awb_number',
                'label' => 'AWB Number',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $awb_number = $input_data['awb_number'];
            $this->load->library('shipping_lib');
            $shipment = $this->shipping_lib->getByAWB($awb_number);
            if (!$shipment) {
                $error = 'Please provide a valid AWB number';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            if (!in_array(strtolower($shipment->ship_status), array('new', 'booked', 'pending pickup'))) {
                $error = 'Unable to cancel - current status: ' . $shipment->ship_status;
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            //get user details
            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($shipment->user_id);

            if ($user->is_franchise == 'yes') {
                //get courier details
                $this->load->library('courier_lib');
                $courier = $this->courier_lib->getByID($shipment->courier_id);
                $this->load->library('shipping/xpressbees_new_beta');
                $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier' => $courier));
                $cleared = $xb->cancelAWB($awb_number);

                //update shipment
                $update = array(
                    'ship_status' => 'cancelled'
                );

                $this->shipping_lib->update($shipment->id, $update);

                $this->load->library('orders_lib');
                $order = $this->orders_lib->getByID($shipment->order_id);

                //update order
                $update_order = array(
                    'fulfillment_status' => 'new',
                );

                $this->orders_lib->update($order->id, $update_order);

                $this->load->library('wallet_lib');
                //refund the courier fees
                if ($shipment->courier_fees > 0) {
                    $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                    $wallet->setAmount($shipment->courier_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('Freight charges reversed for cancelled shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('freight');
                    //revert the fees
                    $wallet->creditDebitWallet();
                    $this->shipping_lib->update($shipment->id, array('fees_refunded' => '1'));
                }

                //refund the COD fees
                if ($shipment->cod_fees > 0) {
                    $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                    $wallet->setAmount($shipment->cod_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('COD charges reversed for cancelled shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('cod');
                    //revert the fees
                    $wallet->creditDebitWallet();
                }

                $res = ['response' => true, 'message' => 'Shipment cancelled successfully.', 'awb_number' => $shipment->awb_number];
                echo json_encode($res);
                exit;
            }
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
    }


    // function track_shipment_post()
    // {
    //     header('Content-Type: application/json; charset=utf-8');
    //     $this->load->library('form_validation');
    //     $input_json = $this->input->raw_input_stream;
    //     $input_data = json_decode($input_json, true);
    //     $this->form_validation->set_data($input_data);
    //     $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

    //     $config = array(
    //         array(
    //             'field' => 'awb_number',
    //             'label' => 'AWB Number',
    //             'rules' => 'trim|alpha_dash|min_length[1]|max_length[20]|required',
    //         ),
    //     );
    //     $this->form_validation->set_rules($config);
    //     if (!$this->form_validation->run() && !empty(validation_errors()))
    //     {
    //         $this->response([
    //             'status' => false,
    //             'message' => strip_tags(validation_errors())
    //         ], 404);
    //     }
    //     $awb = $input_data['awb_number'];
    //     $this->load->library('shipping_lib');
    //     $filters = array(
    //         'awb_number' => $awb,
    //         'user_id' => $this->account_id
    //     );

    //     $return = array();
    //     $results = $this->shipping_lib->getAPIShipments($filters);
        
    //     if (empty($results))
    //         $this->response([
    //             'status' => false,
    //             'message' => 'Record not found'
    //         ], 400);

    //     $return = $results[0];
    //     if (!empty($return['awb_number']))
    //     {
    //         $this->load->library('tracking_lib');
    //         $tracking = $this->tracking_lib->getByAWB($return['awb_number']);    
    //         if (!empty($return['rto_awb']))
    //         {
    //             $rto_tracking = $this->tracking_lib->getByAWB($return['rto_awb']);
    //             if (!empty($rto_tracking)) {
    //                 $tracking = array_merge($tracking, $rto_tracking);
    //             }
    //         }
    //         array_multisort(array_column($tracking, 'event_time'), SORT_DESC, $tracking);
    //         $history = array();
    //         if (!empty($tracking))
    //         {
    //             foreach ($tracking as $trk)
    //             {
    //                 switch ($trk->ship_status)
    //                 {
    //                     case 'pending pickup':
    //                         $status_code = 'PP';
    //                         break;
    //                     case 'in transit':
    //                         $status_code = 'IT';
    //                         break;
    //                     case 'exception':
    //                         $status_code = 'EX';
    //                         break;
    //                     case 'out for delivery':
    //                         $status_code = 'OFD';
    //                         break;
    //                     case 'delivered':
    //                         $status_code = 'DL';
    //                         break;
    //                     case 'lost':
    //                         $status_code = 'LT';
    //                         break;
    //                     case 'damaged':
    //                         $status_code = 'DG';
    //                         break;
    //                     case 'rto':
    //                         $status_code = 'RT';
    //                         break;
    //                     case 'rto in transit':
    //                         $status_code = 'RT-IT';
    //                         break;
    //                     case 'rto lost':
    //                         $status_code = 'RT-LT';
    //                         break;
    //                     case 'rto damaged':
    //                         $status_code = 'RT-DG';
    //                         break;
    //                     case 'rto delivered':
    //                         $status_code = 'RT-DL';
    //                         break;
    //                     default:
    //                         $status_code = 'N/A';
    //                 }
    //                 $history[] = array(
    //                     'status_code' => $status_code,
    //                     'location' => $trk->location,
    //                     'event_time' => date('Y-m-d H:i', $trk->event_time),
    //                     'message' => $trk->message
    //                 );
    //             }
    //         }
    //         $return['history'] = $history;
    //     }
    //     $this->response([
    //         'status' => true,
    //         'data' => $return
    //     ], 200);
    // }

    function track_shipment_post()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'awb_number',
                'label' => 'AWB Number',
                'rules' => 'trim|alpha_dash|min_length[1]|max_length[20]|required',
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run() && !empty(validation_errors()))
        {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $awb = $input_data['awb_number'];
        $this->load->library('shipping_lib');
        $filters = array(
            'awb_number' => $awb,
            'user_id' => $this->account_id
        );
        $results = $this->shipping_lib->getAPIShipments($filters);

        if (empty($results))
            $this->response([
                'status' => false,
                'message' => 'AWB Record Not Found'
        ], 400);
       
        if (!empty($results))
        {
            $this->load->library('tracking_lib');
            $tracking = $this->tracking_lib->getByAWB($awb);
          
            if (!empty($tracking))
            {
                $status_wise_logs = array();
                foreach ($tracking as $th)
                {
                   
                    if(isset($th->ship_status) && ($th->ship_status == 'delivered')){
                        $th->pod_link = $this->shipping_lib->getPodLindByShipId($results[0]['id'], $results[0]['awb_number']);
                    }
                    $status_wise_logs[strtolower($th->ship_status)][] = (array)$th;
                }
                $res = ['response' => true, 'message' => 'Shipment Track Record Found.', 'tracking_data' => $status_wise_logs];
                echo json_encode($res);
                exit;
            }
        }
        else
        {
            $res = ['response' => false, 'message' => 'No Record Found.'];
            echo json_encode($res);
            exit;
        }    
    }

    function pickup_post()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'awb_numbers[]',
                'label' => 'AWB Numbers',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $awb_numbers = array_map('trim', explode(',', $input_data['awb_numbers']));
         
            $this->load->library('shipping_lib');
            //get all shipments by shipment ids
            $shipments = $this->shipping_lib->getByAWBBulk($awb_numbers);

            if (empty($shipments)) {
                $error = 'No AWB Found';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($this->account_id);

            //get warehouse data
            $this->load->library('warehouse_lib');
            $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->account_id);


            if (empty($warehouses)) {
                $error = 'Warehouse Details Missing';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $warehouse_array = array();
            foreach ($warehouses as $warehouse) {
                $warehouse_array[$warehouse->id] = $warehouse;
                if ($warehouse->is_default)
                    $warehouse_array['default'] = $warehouse;
            }


            $courier_count = array();
            foreach ($shipments as $shipment) {
                if (in_array($shipment->ship_status, array('booked', 'pending pickup')))
                    $courier_count[$shipment->courier_id][$shipment->warehouse_id][] = $shipment->id;
            }

            if (empty($courier_count)) {
                $error = 'No Shipments Found For Pickup';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $pickup_id = array();
            foreach ($courier_count as $c_key => $c_ount) {
                foreach ($c_ount as $warehouse_key => $warehouse_value) {
                    //mark shipments for this courier as pending pickup
                    $this->shipping_lib->markPickupRequested($courier_count[$c_key][$warehouse_key]);
                    //save pickup info in DB
                    $this->load->library('pickups_lib');
                    $pickup_info = array(
                        'user_id' => $this->account_id,
                        'courier_id' => $c_key,
                        'pickup_number' => 'N/A',
                        //'shipment_ids' => implode(',', $courier_count[$c_key][$warehouse_key]),
                        'warehouse_id' => $warehouse_key,
                    );

                   
                    $pickup_id = $this->pickups_lib->insert($pickup_info);
                  
                    foreach ($courier_count[$c_key][$warehouse_key] as $shipment_id) {
                        $pickup_data = array(
                            'user_id' => $this->account_id,
                            'pickup_id' => $pickup_id,
                            'shipment_id' => $shipment_id
                        );

                        $match_pickup_id = $this->pickups_lib->matchPickupData($pickup_data);

                        if (empty($match_pickup_id->id)) {
                            $this->pickups_lib->insert_pickup_data($pickup_data);
                        }
                    }
                }
            }

            if (empty($pickup_id)) {
                $error = $this->shipping_lib->get_error();
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }
           
            // now generate manifest for all these shipments
            $this->load->library('pickups_lib');

            $manifest = $this->pickups_lib->download_manifest(array($pickup_id), $this->account_id);

            $res = ['response' => true, 'message' => 'Pickup manifest generated successfully.', 'data' => $manifest];
            echo json_encode($res);
            exit;
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
    }

    function pincode_serviceable_get()
    {
        $return = array();

        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD]'
            ),
            array(
                'field' => 'consigner_pincode',
                'label' => 'Consignor Pin Code',
                'rules' => 'trim|exact_length[6]|numeric|required'
            ),
            array(
                'field' => 'consignee_pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|exact_length[6]|numeric|required'
            ),

        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $consigner_pincode = $input_data['consigner_pincode'];
            $consignee_pincode = $input_data['consignee_pincode'];
            $payment_method = $input_data['payment_method'];

            $this->db->where(['pincode' => $consigner_pincode]);
            if ($consigner_pincode) {
                $this->db->where(['pickup' => 'Y']);
            }
            $this->db->limit(1);
            $consignerPincode = $this->db->get('franchise_pincodes')->result();

            $this->db->where(['pincode' => $consignee_pincode]);
            if ($payment_method == 'COD') {
                $this->db->where(['cod' => 'Y']);
            } elseif ($payment_method == 'prepaid') {
                $this->db->where(['prepaid' => 'Y']);
            }
            $this->db->limit(1);
            $consigneePincode = $this->db->get('franchise_pincodes')->result();

            if (empty($consigneePincode) && !empty($consignerPincode)) {
                $this->response(['status' => false, 'message' => 'Consignee Pincode is not serviceable.'], 404);
            } else if (empty($consignerPincode) && !empty($consigneePincode)) {
                $this->response(['status' => false, 'message' => 'Consignor Pincode is not serviceable.'], 404);
            } else if (empty($consigneePincode) && empty($consignerPincode)) {
                $this->response(['status' => false, 'message' => 'Consignor & Consignee Pincode is not serviceable.'], 404);
            } else {
                $this->response(['status' => true, 'message' => 'Consignor & Consignee Pincode are serviceable.'], 200);
            }
        }
    }
    function calculate_pricing_post()
    {
        $this->validateAPIToken();
        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);


        $this->load->library('form_validation');
        $this->form_validation->set_data($input_data);

        $ecom = $input_data['order_type_user'];

        $config = array(
            array(
                'field' => 'order_type_user',
                'label' => 'order type user',
                'rules' => 'trim|required|in_list[ecom,cargo,ECOM,CARGO]'
            ),
        );

        if (!empty($ecom) && $ecom == 'cargo') {
            $config = array(
                array(
                    'field' => 'origin',
                    'label' => 'Origin Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'destination',
                    'label' => 'Destination Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'weight',
                    'label' => 'Weight',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'no_of_boxes[]',
                    'label' => 'no of boxes',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'length[]',
                    'label' => 'length',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'height[]',
                    'label' => 'height',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'breadth[]',
                    'label' => 'breadth',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),

            );
        } else if (!empty($ecom) && $ecom == 'ecom') {
            $config = array(
                array(
                    'field' => 'origin',
                    'label' => 'Origin Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'destination',
                    'label' => 'Destination Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'weight',
                    'label' => 'Weight',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),

                array(
                    'field' => 'order_type_user',
                    'label' => 'order type user',
                    'rules' => 'trim|required|in_list[ecom,cargo,ECOM,CARGO]'
                ),
                array(
                    'field' => 'cod',
                    'label' => 'COD',
                    'rules' => 'trim|required|in_list[yes,no]'
                ),

                array(
                    'field' => 'length',
                    'label' => 'length',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'height',
                    'label' => 'height',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'breadth',
                    'label' => 'breadth',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'cod_amount',
                    'label' => 'cod amount',
                    'rules' => 'trim|numeric|greater_than[0]'
                ),
            );

            
        }

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }


        if ($this->form_validation->run()) {

            $users_id = $this->account_id;
            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($users_id);

            $origin = $input_data['origin'];
            $destination = $input_data['destination'];
            $weight = $input_data['weight'] * 1000;
            $length = $input_data['length'];
            $height = $input_data['height'];
            $breadth = $input_data['breadth'];



            if (!empty($ecom) && $ecom == 'ecom') {
                $cod = $input_data['cod'];
                if ($cod == 'yes') {
                    $order_type = 'cod';
                } else {
                    $order_type = 'prepaid';
                }
            } else {
                $order_type = 'cod';
            }
            if (!empty($ecom) && $ecom == 'ecom') {
                $cod_amount = $input_data['cod_amount'];
            }

            $return = array();
            if ($user->is_franchise == 'yes') {
                $this->load->library('courier_lib');

                $user_couriers = $this->courier_lib->userAvailableFranchiseCouriers($users_id, strtolower($ecom));


                $ecom = $input_data['order_type_user'];
                if ($ecom == "ecom") {
                    $this->load->library('franchise_pincode_lib');

                    $couriers = $this->franchise_pincode_lib->getPincodeService($users_id, $destination, $order_type, strtolower($ecom));
                } else {
                    $this->load->library('admin/cargo_pincode_lib');
                    $couriers = $this->cargo_pincode_lib->getPincodeService($users_id, $destination, $order_type, strtolower($ecom));
                }
                if ($ecom == 'ecom' && !empty($couriers)) {
                    if ($input_data['cod'] == 'yes' && $input_data['cod_amount']=='') {
                     $this->response([
                            'status' => false,
                            'message' => "The Cod Amount field is required."
                        ], 404);
                        exit;
                    }

                    $new = [];
                    foreach ($couriers as $key => $courier) {
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$key]);
                            continue;
                        }

                        $pricing = new Pricing_lib();
                        $pricing->setFranchisePlan($user->franchise_pricing_plan);

                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($origin);
                        $pricing->setDestination($destination);
                        $pricing->setType($order_type);
                        $pricing->setAmount($cod_amount);
                        $pricing->setWeight($weight);
                        $pricing->setLength($length);
                        $pricing->setBreadth($breadth);
                        $pricing->setHeight($height);

                        $price = $pricing->calculateCostFranchise_new();

                        $new['name'] = $courier->name;
                        $new['courier_charges'] = $price['courier_charges'];
                        $new['cod_charges'] = $price['cod_charges'];
                        $new['total_price'] = $price['total'];

                        $return[] = $new;
                    }

                    $this->response(['status' => true, 'message' => $return], 200);
                    exit;
                } else if ($ecom == 'cargo' && !empty($couriers)) {
                    $this->load->library('cargo_pricing_lib');
                    $new = [];
                    foreach ($couriers as $key => $courier) {
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$key]);
                            continue;
                        }


                        $pricing = new Cargo_pricing_lib();
                        $pricing->setPlan($user->cargo_pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrderId($input_data);
                        $pricing->setOrigin($origin);
                        $pricing->setDestination($destination);
                        $pricing->setType($order_type);
                        $price = $pricing->calculateCost();

                        $courier->courier_charges = $price['courier_charges'];
                        $courier->cod_charges = $price['cod_charges'];
                        $courier->total_price = $price['total'];
                        $courier->cargo_charges = $price['cargo_charges1'];

                        $new['name'] = $courier->name;
                        $new['courier_charges'] = $price['cargo_charges1'];
                    }
                    $this->response(['status' => true, 'message' => $new], 200);
                    exit;
                }
            } else {
                $this->response([
                    'status' => false,
                    'message' => strip_tags(validation_errors())
                ], 401);
                exit;
            }
        }
    }



    function warehouse_create_post()
    {
        $this->validateAPIToken();
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $this->load->library('warehouse_lib');


        $this->load->library('form_validation');
        $this->form_validation->set_data($input_data);
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Warehouse Name',
                'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
            ),
            array(
                'field' => 'contact_name',
                'label' => 'Contact Name',
                'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
            ),
            array(
                'field' => 'phone',
                'label' => 'Contact No.',
                'rules' => 'trim|required|exact_length[10]|numeric'
            ),
            array(
                'field' => 'address_1',
                'label' => 'Address 1',
                'rules' => 'trim|required|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'address_2',
                'label' => 'Address 2',
                'rules' => 'trim|min_length[3]|max_length[200]'
            ),

            array(
                'field' => 'zip',
                'label' => 'Pin Code',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'gst_number',
                'label' => 'GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),

            array(
                'field' => 'support_email',
                'label' => 'Support Email',
                'rules' => 'trim|valid_email'
            ),
            array(
                'field' => 'support_phone',
                'label' => 'Support Phone',
                'rules' => 'trim|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        if ($this->form_validation->run()) {

            $user_id = $this->account_id;

            $this->db->where(['pincode' => $input_data['zip']]);

            $this->db->limit(1);
            $consignerPincode = $this->db->get('franchise_pincodes')->result();

            if (empty($consignerPincode)) {
                $this->response(['status' => false, 'message' => 'Consignee Pincode is not serviceable.'], 404);
            }
            $save = array(
                'user_id' => $user_id,
                'name' => $input_data['name'] ? $input_data['name'] : '',
                'contact_name' => $input_data['contact_name'] ? $input_data['contact_name'] : '',
                'phone' => $input_data['phone'] ? $input_data['phone'] : '',
                'address_1' => $input_data['address_1'] ? $input_data['address_1'] : '',
                'address_2' => $input_data['address_2'] ?  $input_data['address_2'] : '',
                'city' => $consignerPincode[0]->city,
                'state' => $consignerPincode[0]->state_code,
                'country' => 'India',
                'zip' => $input_data['zip'] ? $input_data['zip'] : '',
                'gst_number' => $input_data['gst_number'] ? $input_data['gst_number'] : '',
                'support_email' => $input_data['support_email'] ? $input_data['support_email'] : '',
                'support_phone' => $input_data['support_phone'] ? $input_data['support_phone'] : '',
            );

            $existing_warehouse = $this->warehouse_lib->getUserWarehouseByName($this->account_id, $save['name']);
            if ($existing_warehouse) {
                //match all keys with the posted data
                if (
                    url_title($existing_warehouse->name, '', true) ==  url_title($save['name'], '', true) &&
                    url_title($existing_warehouse->contact_name, '', true) ==  url_title($save['contact_name'], '', true) &&
                    url_title($existing_warehouse->phone, '', true) ==  url_title($save['phone'], '', true) &&
                    url_title($existing_warehouse->city, '', true) ==  url_title($save['city'], '', true) &&
                    url_title($existing_warehouse->state, '', true) ==  url_title($save['state'], '', true) &&
                    url_title($existing_warehouse->zip, '', true) ==  url_title($save['zip'], '', true)
                )
                    return  $this->response([
                        'status' => true,
                        'pickup_warehouse_id' => (int)$existing_warehouse->id
                    ], 200);
            }
            $user_warehouse = $this->warehouse_lib->getUserAllWarehouse($this->account_id, true);
            if (empty($user_warehouse)) {
                $save['is_default'] = '1';
            }
            $save['active'] = '1';
            $new_id = $this->warehouse_lib->create($save);
            $this->warehouse_lib->createUpdateWarehouseWithCourier($new_id);
            $this->response([
                'status' => true,
                'pickup_warehouse_id' => $new_id
            ], 200);
        } else {
            $data = array('status' => 'false', 'message' => strip_tags(validation_errors()), 'error' => 404);
            echo json_encode($data);
            die;
        }
    }
}
