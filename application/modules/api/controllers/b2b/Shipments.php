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
                'rules' => 'trim|required|in_list[prepaid]'
            ),

            array(
                'field' => 'consigner_name',
                'label' => 'Consignor Name',
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces|required'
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
                'rules' => 'trim|alpha_numeric'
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
                'rules' => 'trim|alpha_numeric'
            ),          
            array(
                'field' => 'courier_id',
                'label' => 'Courier Id',
                'rules' => 'trim|numeric|required'
            ),
            array(
                'field' => 'pickup_location',
                'label' => 'Pickup Location',
                'rules' => 'trim|required|in_list[franchise,customer]'
            ),
            array(
                'field' => 'order_amount',
                'label' => 'Order Total',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),           
            array(
                'field' => 'no_of_invoices',
                'label' => 'Number of Invoices',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'no_of_boxes',
                'label' => 'Number of Boxes',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'global_weight_unit',
                'label' => 'Weight Unit',
                'rules' => 'trim|required|in_list[kg,gram,inch,cm]'
            )
        );

       $order_amount = isset($input_data['order_amount']) ? $input_data['order_amount'] : 0;

        if ($order_amount >= 50000) {
            foreach ($config as &$rule) {
                if (
                    $rule['field'] == 'consigner_gst_number' ||
                    $rule['field'] == 'consignee_gst_number'
                ) {
                    $rule['rules'] .= '|required';
                }
            }
            unset($rule);
        }

        $this->form_validation->set_rules($config);

        // Custom GST validation for high value orders
        if ($order_amount >= 50000) {
            $gst_fields = ['consigner_gst_number', 'consignee_gst_number'];
            foreach ($gst_fields as $gst_field) {
                $gst_value = isset($input_data[$gst_field]) ? strtoupper(trim($input_data[$gst_field])) : '';
                if ($gst_value !== 'URP' && !preg_match('/^[A-Z0-9]{15}$/i', $gst_value)) {
                    $errors = $this->form_validation->error_array();
                    $errors[$gst_field] = 'The ' . str_replace('_', ' ', ucfirst($gst_field)) . ' must be either "URP" or a valid 15 digit GST number.';
                    $res = ['status' => false, 'message' => 'Validation Error', 'errors' => $errors];
                    $this->response($res, 422);
                }
            }
        }

        if ($this->form_validation->run()) {
            $this->load->library('orders_lib');
            $this->load->model('orders_model');
            $order_id = $this->orders_model->getByUserOrderID_orderid($this->account_id, $input_data['id']);

            if (!empty($order_id)) {
                $res = ['response' => false, 'message' => 'ID already in use.'];
                echo json_encode($res);
                exit;
            }

            if (!empty($input_data['courier_id'])) {
                $this->load->model('franchise_model');
                $courier_id = $input_data['courier_id'];
                $existing_courier = $this->franchise_model->getByIDsb2b($courier_id, $this->account_id);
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


            // $this->load->library('franchise_pincode_lib');

            $this->cargoPincodeBToB($input_data['consignee_pincode'],$input_data['consigner_pincode'],$input_data['payment_method']);
             
            // if (!$pincode_service = $this->franchise_pincode_lib->getPincodeService($this->account_id, $input_data['consignee_pincode'], $input_data['payment_method'], strtolower('ecom'))) {
            //     $error = 'Pincode not serviceable.';
            //     $res = ['status' => false, 'message' => $error];
            //     $this->response($res, 422);
            // }

            // if (!$pincode_service = $this->franchise_pincode_lib->getPickupService($input_data['consigner_pincode'], 'ecom')) {
            //     $error = 'Pickup not available.';
            //     $res = ['status' => false, 'message' => $error];
            //     $this->response($res, 422);
            // }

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

            // Process products
            $save_product = array();
            $product_weight = 0;
            $product_qty = 0;
            $product_price = 0;
            $products = $input_data['products'] ?? [];
            $invoices = $input_data['invoice'] ?? [];
            
            $inch_to_cm = 1;
            $kg_to_gram = 1;

            if (strtolower($input_data['global_weight_unit']) == 'inch') {
                $inch_to_cm = 2.54;
            }

            if (strtolower($input_data['global_weight_unit']) == 'kg') {
                $kg_to_gram = 1000;
            }

            foreach ($products as $product_key => $product) {
                $error = '';

                if (!is_numeric($product['product_hsn_code'])) {
                    $error = 'Only numeric value allowed for HSN Code';
                } else if (strlen($product['product_hsn_code']) > 8) {
                    $error = 'HSN Code should not exceed 8 digits';
                } else if (!is_numeric($product['product_price'])) {
                    $error = 'Only numeric value allowed for Product Price';
                } else if (!is_numeric($product['product_tax_per'])) {
                    $error = 'Only numeric value allowed for Product Tax Rate';
                } else if (empty($product['product_lbh_unit'])) {
                    $error = 'Required Product LBH Unit';
                } else if (empty($product['product_length'])) {
                    $error = 'Required Product Length';
                } else if (!is_numeric($product['product_length'])) {
                    $error = 'Only numeric value allowed for Product Length';
                } else if (empty($product['product_breadth'])) {
                    $error = 'Required Product Breadth';
                } else if (!is_numeric($product['product_breadth'])) {
                    $error = 'Only numeric value allowed for Product Breadth';
                } else if (empty($product['product_height'])) {
                    $error = 'Required Product Height';
                } else if (!is_numeric($product['product_height'])) {
                    $error = 'Only numeric value allowed for Product Height';
                } else if (!is_numeric($product['product_qty'])) {
                    $error = 'Only numeric value allowed for No of Boxes';
                }

                if ($error) {
                    $res = ['response' => false, 'message' => $error];
                    echo json_encode($res);
                    exit;
                }

                $product_weight = ($input_data['weight'] / $input_data['no_of_boxes']);
                
                $save_product[] = array(
                    'product_name' => $product['product_name'],
                    'product_qty' => $product['product_qty'],
                    'product_sku' => $product['product_name'],
                    'product_hsn_code' => $product['product_hsn_code'],
                    'product_length' => (int) ($product['product_length'] * $inch_to_cm),
                    'product_breadth' => (int) ($product['product_breadth'] * $inch_to_cm),
                    'product_height' => (int) ($product['product_height'] * $inch_to_cm),
                    'product_price' => $product['product_price'],
                    'product_tax_per' => $product['product_tax_per'],
                    'product_lbh_unit' => $product['product_lbh_unit'],
                    'product_weight' => $product_weight * $kg_to_gram,
                    'product_weight_unit' => $input_data['global_weight_unit']
                );

                $product_weight += $product_weight * $kg_to_gram;
                $product_qty += $product['product_qty'];
                $product_price += $product['product_price'] * $product['product_qty'];
            }

            if ($input_data['no_of_boxes'] != $product_qty) {
                $error = 'Mismatch Total No of Boxes.';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            // Process invoices
            $save_invoice = array();
            $invoice_value = 0;

            $this->load->config('pricing');
            
            // Validate invoice count
            if (count($invoices) != $input_data['no_of_invoices']) {
                $error = 'Number of invoices does not match with no_of_invoices value';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            foreach ($invoices as $invoice_key => $invoice) {
                if (!in_array($products[0]['product_hsn_code'], $this->config->item('cargo_hsn_code'))) {
                    $key = $invoice_key + 1;
                    if (empty($invoice['invoice_number']) || empty($invoice['invoice_date']) || empty($invoice['invoice_value'])) {
                        $error = 'Invalid Invoice Details for Product ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (!is_numeric($invoice['invoice_value'])) {
                        $error = 'Invalid Invoice Value for Product ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (strtotime($invoice['invoice_date']) > time()) {
                        $error = 'Invoice date cannot be greater than today\'s date for Product ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (!empty($invoice['ebill_number']) && strlen((string) $invoice['ebill_number']) != 12) {
                        $error = 'Please enter 12 digit valid EBN number ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if ($invoice['invoice_value'] > 49999 && empty($invoice['ebill_number'])) {
                        $error = 'EBN Number Required for Product ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if ($invoice['invoice_value'] > 49999 && empty($invoice['ebill_expiry_date'])) {
                        $error = 'EBN Expiry Required for Product ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if ($invoice['invoice_value'] > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                        $error = 'Invalid EBN Expiry Date for Product ' . $key;
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if ($invoice['invoice_value'] > 49999 && !empty($invoice['ebill_number'])) {
                        $this->load->library('customer_lib');
                        $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                         
                        if(!$ebn_response->isValid){
                            $error = !empty($ebn_response->message) ? $ebn_response->message : 'Invalid EBN number';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                        $invoice['ebill_expiry_date'] =  (!empty($ebn_response->validUpto)) ? $ebn_response->validUpto : $invoice['ebill_expiry_date'];
                    }
                }

                $save_invoice[] = array(
                    'invoice_number' => $invoice['invoice_number'],
                    'invoice_date' => date('Y-m-d', strtotime($invoice['invoice_date'])),
                    'invoice_value' => $invoice['invoice_value'],
                    'ebill_number' => $invoice['ebill_number'],
                    'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                );

                $invoice_value += $invoice['invoice_value'];
            }

            if ($input_data['order_amount'] != $invoice_value) {
                $error = 'Mismatch Total Invoice Value.';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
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
                        strtolower($existing_warehouse->city == $input_data['consigner_city']) &&
                        strtolower($existing_warehouse->state == $input_data['consigner_state']) &&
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
                                'city' => $input_data['consigner_city'],
                                'state' => $input_data['consigner_state'],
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
                            'city' => $input_data['consigner_city'],
                            'state' => $input_data['consigner_state'],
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

            // Save cargo seller information
            $cargo_seller_save = array(
                'user_id' => $this->account_id,
                'seller_name' => $input_data['consigner_name'],
                'seller_company_name' => $input_data['consigner_name'],
                'seller_address' => $input_data['consigner_address'],
                'seller_phone' => $input_data['consigner_phone'],
                'seller_city' => $input_data['consigner_city'],
                'seller_state' => $input_data['consigner_state'],
                'seller_country' => 'India',
                'seller_pincode' => $input_data['consigner_pincode'],
                'seller_gst_number' => $input_data['consigner_gst_number']
            );           

            // Save order
            $save_order = array(
                'user_id' => $this->account_id,
                'order_id' => $input_data['id'],
                'order_type' => 'cargo',
                'order_amount' => $input_data['order_amount'],
                'order_payment_type' => $input_data['payment_method'],
                'shipping_fname' => $input_data['consignee_name'],
                'shipping_lname' => '',
                'shipping_company_name' => $input_data['consignee_name'],
                'shipping_address' => $input_data['consignee_address'],
                'shipping_phone' => $input_data['consignee_phone'],
                'shipping_email' => '',
                'shipping_city' => $input_data['consignee_city'],
                'shipping_state' => $input_data['consignee_state'],
                'shipping_country' => 'India',
                'shipping_zip' => $input_data['consignee_pincode'],
                'shipping_gst_number' => strtoupper($input_data['consignee_gst_number']),
                'package_weight' => $input_data['weight'] * $kg_to_gram,
                'no_of_invoices' => $input_data['no_of_invoices'],
                'invoice_value' => $input_data['order_amount'],
                'no_of_boxes' => $input_data['no_of_boxes'],
                'warehouse_id' => $warehouse_id,
                'order_date' => time(),
                'business_type' => 'b2b',
                'customer_id' => $this->account_id,
                'platform_type'=> 'web',
                'order_source'=> 'b2b_api',
            );

            // Insert order
            $order_id = $this->orders_lib->insertOrder($save_order);
            
            // Insert cargo seller
            $cargo_seller_save['order_id'] = $order_id;
            $this->orders_lib->insertCargoSeller($cargo_seller_save);

            // Insert products
            foreach ($save_product as $single_product) {
                $single_product['order_id'] = $order_id;
                $this->orders_lib->insertProduct($single_product);
            }

            // Insert invoices
            foreach ($save_invoice as $single_invoice) {
                $single_invoice['order_id'] = $order_id;
                $single_invoice['order_type'] = 'cargo';
                $this->orders_lib->insertInvoice($single_invoice);
            }

            $res = ['response' => true, 'message' => 'Order Saved', 'id' => $order_id, 'warehouse_id' => $warehouse_id];

            // Ship the order
            $this->ship($order_id, $input_data['courier_id']);
            exit;
        } else {
            $errors = $this->form_validation->error_array();
            $res = ['status' => false, 'message' => 'Validation Error', 'errors' => $errors];
            $this->response($res, 422);
        }
    }

    function ship($order_id = false, $courier_id = false)
    {
        $this->load->model('User_logs_model');
        $this->load->library('allocation_lib');
        $this->load->library('orders_lib');
        
        $order = $this->orders_lib->getByID($order_id);
        if (empty($order)) {
            $res = ['response' => false, 'message' => 'Order not found'];
            echo json_encode($res);
            exit;
        }

        $order_products = $this->orders_lib->getOrderProductsGrouped($order_id);
        if (empty($order_products)) {
            $res = ['response' => false, 'message' => 'Order products not found'];
            echo json_encode($res);
            exit;
        }
      
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;
        
        $this->load->library('warehouse_lib');
        $warehouse = $this->warehouse_lib->getByID($order->warehouse_id);
        if (empty($warehouse)) {
            $res = ['response' => false, 'message' => 'Warehouse not found'];
            echo json_encode($res);
            exit;
        }

        $selected_courier = $courier_id;
        $courier_id = apply_filters('order_ship.courier_filter', $selected_courier, $order, $warehouse, true);

        $this->load->library('courier_lib');
        $courier = $this->courier_lib->getByID($courier_id);
        if (empty($courier)) {
            $res = ['response' => false, 'message' => 'Courier not found'];
            echo json_encode($res);
            exit;
        }
        
        if (empty($order) || ($order->user_id != $this->account_id) || empty($order->warehouse_id)) {
            $res = ['response' => false, 'message' => 'Invalid Request'];
            echo json_encode($res);
            exit;
        } elseif ($order->fulfillment_status != 'new') {
            $res = ['response' => false, 'message' => 'Order is already booked'];
            echo json_encode($res);
            exit;
        }

        $this->orders_lib->update($order_id, array('courier_id' => $courier_id, 'courier_mode' => $courier->courier_type));

  
        if (!$awb_data = $this->orders_lib->shipAPIOrder($order_id, $order->user_id, $order->warehouse_id, $order->warehouse_id, $courier_id)) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');
            $res = ['response' => false, 'message' => $this->orders_lib->get_error()];
            echo json_encode($res);
            exit;
        }
       

        $order = $this->orders_lib->getByID($order_id);
        if (empty($order)) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');
            $res = ['response' => false, 'message' => 'Order not found'];
            echo json_encode($res);
            exit;
        }

        $this->load->library('customer_lib');
        $consigner = $this->customer_lib->getUserAndWarehouseByID_B2bAPI($order->customer_id);
        if (empty($consigner)) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');
            $res = ['response' => false, 'message' => 'Consignor details not found'];
            echo json_encode($res);
            exit;
        }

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

        if (empty($shipment)) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');
            $res = ['response' => false, 'message' => 'Shipment not found'];
            echo json_encode($res);
            exit;
        }

        if (empty($shipment->awb_number)) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');
            $res = ['response' => false, 'message' => 'AWB number not generated'];
            echo json_encode($res);
            exit;
        }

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
        $label = $this->shipping_lib->generateLabelCargo($shipmentIdForLabel, $user->label_format);

        $this->shipping_lib->update($shipment->id, array('child_id' => $this->child_id));

        $fwd_destination_code = $this->shipping_lib->getFwdDestinationCodeFrranchise($order->shipping_zip, $order->order_payment_type);
        $fwd_destination_code = !empty($fwd_destination_code) ? $fwd_destination_code : '';
        $mps_numbers_result = $this->shipping_lib->getMPSNumbers([$shipment->awb_number]);
        $mps_numbers = '';
        if ($mps_numbers_result && is_array($mps_numbers_result)) {
            $mps_numbers = implode(',', array_map(function($obj) { return $obj->mps_number; }, $mps_numbers_result));
        }
        $res = [
            'response' => true, 
            'message' => 'booked', 
            'shipping_id' => $shipment_id, 
            'awb_number' => $shipment->awb_number, 
            'courier_id' => $shipment->courier_id,
            'courier_name' => $courier->name, 
            'fwd_destination_code' => $fwd_destination_code, 
            'mps_numbers' => $mps_numbers,
            'label' => $label
        ];
        echo json_encode($res);
        exit;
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

            if (!in_array(strtolower($shipment->ship_status), array('new', 'booked'))) {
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
                $this->load->library('shipping/xpressbees_cargo');
                $xb = new xpressbees_cargo(array('mode' => 'franchise', 'courier' => $courier));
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


      function cargoPincodeBToB($seller_pincode = false, $consigner_pincode=false, $payment_method=false){
        $this->db->where(['pincode' => $consigner_pincode]);
        if ($consigner_pincode) {
            $this->db->where(['pickup' => 'Y']);
        }
        $this->db->limit(1);
        $consignerPincode = $this->db->get('cargo_pincodes')->result();

        $payment_method = $payment_method;

        $this->db->where(['pincode' => $seller_pincode]);
        if ($payment_method == 'COD') {
            $this->db->where(['cod' => 1]);
        } elseif ($payment_method == 'prepaid') {
            $this->db->where(['prepaid' => 1]);
        }
        $this->db->limit(1);
          
        $cargoConsigneePincode = $this->db->get('cargo_pincodes')->result();

        $this->checkPincodeStatus($cargoConsigneePincode, $consignerPincode);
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
            return true;
            // $res=['response'=>true, 'message'=>'Success'];
            // echo json_encode($res); 
        }
    }

}
