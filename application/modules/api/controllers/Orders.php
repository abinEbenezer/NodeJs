<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Orders extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();
        $this->methods['index_get']['limit'] = 10;
        $this->methods['create_post']['limit'] = 10;
        $this->methods['autoship_order_post']['limit'] = 10;
        $this->methods['cancel_post']['limit'] = 10;
        $this->methods['ship_post']['limit'] = 10;

        if (!empty($this->_apiuser))
            $this->account_id = $this->_apiuser->user_id;
        $this->load->library('orders_lib');
    }
    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }
    //get all orders from the db. Default is 50
    function index_get($id = false)
    {

        // if ($id) {
        //     $this->getOrder($id);
        //     return;
        // }
        $this->form_validation->set_data($this->input->get());
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'page_no',
                'label' => 'Page No',
                'rules' => 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            ),
            array(
                'field' => 'limit',
                'label' => 'Limit',
                'rules' => 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[250]',
            ),
            array(
                'field' => 'sort',
                'label' => 'sort',
                'rules' => 'trim|in_list[asc,desc]',
            ),
            array(
                'field' => 'sort_by',
                'label' => 'sort_by',
                'rules' => 'trim|in_list[id,order_date,status]',
            ),
            array(
                'field' => 'from',
                'label' => 'from',
                'rules' => 'trim',
            ),
            array(
                'field' => 'to',
                'label' => 'to',
                'rules' => 'trim',
            ),
            array(
                'field' => 'order_type',
                'label' => 'Order Type',
                'rules' => 'trim|in_list[ecom,cargo]',
            ),
            
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        
        $page = 1;
        $limit = 50;
        $sort = 'DESC';
        $sort_by = 'order_date';
        $from = '';
        $to = '';
        if (!empty($this->input->get('page_no'))) {
            $page = $this->input->get('page_no');
        }
        if (!empty($this->input->get('limit'))) {
            $limit = $this->input->get('limit');
        }

        if (!empty($this->input->get('sort'))) {
            $sort = $this->input->get('sort');
        }
        if (!empty($this->input->get('sort_by'))) {
            $sort_by = $this->input->get('sort_by');
        }
        $offset = $limit * ($page - 1);

        $filters = array(
            'user_id' => $this->account_id,
            'limit' => $limit,
            'offset' => $offset,
            'order_by' => $sort_by,
            'order_dir' => $sort,
            // 'start_date' => $from,
            // 'end_date' => $to
        );
        
        $order_type = 'ecom';
        if (!empty($this->input->get('order_type'))) {
            $order_type = $this->input->get('order_type');
        }
        $filters['order_type'] = $order_type;
        if (!empty($this->input->get('order_id'))) {
            $filters['order_ids'] = $this->input->get('order_id');
        }
        
        if (!empty($this->input->get('customer_id'))) {
            $filters['customer_ids'] = $this->input->get('customer_id');
        }
        if (!empty($this->input->get('search_query'))) {
            $filters['search_query'] = $this->input->get('search_query');
        }

        if (!empty($this->input->get('start_date')))
            $filters['start_date'] = strtotime(trim($this->input->get('start_date')) . ' 00:00:00');
        else
            $filters['start_date'] = strtotime("-30 days midnight");


        if (!empty($this->input->get('end_date')))
            $filters['end_date'] = strtotime(trim($this->input->get('end_date')) . ' 23:59:59');
        else
            $filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($this->input->get('pay_method'))) {
            $filters['pay_method'] = $this->input->get('pay_method');
        }


        if (!empty($this->input->get('channel_id'))) {
            $filters['channel_id'] = $this->input->get('channel_id');
        }

        if (!empty($this->input->get('fulfillment'))) {
            $filters['fulfillment'] = $this->input->get('fulfillment');
        }

        if (!empty($this->input->get('product_name'))) {
            $filters['product_name'] = $this->input->get('product_name');
        }
        $results = $this->orders_lib->getAPIOrders($filters);

        if (count($results) > 0){
            $response = [
                'status'        => true, 
                'totalRecords'  => $this->orders_lib->fetchAPIOrdersCount($filters),
                'data'          => $results
            ];
        }
        else
        {
            $response = [
                'status'  => false,
                'message' => 'No data Found.'
            ];
        }
        $this->response($response, 200);
    }

    function show_get($id = false)
    {
        $this->form_validation->set_data($this->input->get());
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|integer|min_length[1]|max_length[11]|required',
            ),
            array(
                'field' => 'order_type',
                'label' => 'Order Type',
                'rules' => 'trim|in_list[ecom,cargo]',
            ),

        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 422);
        }
        $id = $this->input->get('id');
        $order_type = $this->input->get('order_type');
        $filters = array(
            'id' => $id,
            'user_id' => $this->account_id,
            'order_type' => $order_type,
        );
        $return = $shipping=  array();
        $results = $this->orders_lib->getAPIOrders($filters);
        if (count($results) > 0){
            //New
            $order = $results[0];
    
            $warehouse = false;
            $rtowarehouse = false;
            //get shipping details
            $this->load->library('shipping_lib');
            $shipping = $this->shipping_lib->getByOrderID($order['id'], $order_type);
            $courier = false;
            if (!empty($shipping)) {
                //get courioer details
                $this->load->library('courier_lib');
                $courier = $this->courier_lib->getByID($shipping->courier_id);
    
                //get warehouse details
                $this->load->library('warehouse_lib');
                if ($shipping->warehouse_id == '0') {
                    $warehouse = $this->warehouse_lib->getUserWarehouse($order->user_id);
                } else {
                    $warehouse = $this->warehouse_lib->getByID($shipping->warehouse_id);
                    $rtowarehouse = $this->warehouse_lib->getByID($shipping->rto_warehouse_id);
                }
            }
    
            // $products = array();
            // $cargo_sellers = array();
            // if($order_type && in_array($order_type, array('cargo'))) {
            //     //get cargo order products
            //     $products = $this->orders_lib->getCargoOrderProducts($order->id);
    
            //     //get cargo sellers
            //     $cargo_sellers = $this->orders_lib->getCargoSeller($id);
            //     $cargo_sellers = $cargo_sellers[0];
            // } else {
            //     //get order products
            //     $products = $this->orders_lib->getOrderProducts($order->id);
            // }
    
            // pr($products, 1);
    
            $data['orders']= $results[0];
            $data['warehouse'] = $warehouse;
            $data['rtowarehouse'] = $rtowarehouse;
            $data['shipping'] = $shipping;
            $data['courier'] = $courier;
           // $this->data['order_type'] = $order_type;
            //$this->data['cargo_sellers'] = $cargo_sellers;
            //New
            $response = [
                'status' => true,
                'data' => $data
            ];
            $type=200;
        }
        else
        {
            $response = [
                'status'  => false,
                'message' => 'No data Found.'
            ];
            $type=422;
        }
        $this->response($response, $type);
    }

    function create_post()
    {
        $user_id = $this->account_id;
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|numeric'
            ),
            // array(
            //     'field' => 'order_id',
            //     'label' => 'Order ID',
            //     'rules' => 'trim|required'
            // ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]'
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'consignee_phone',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]|numeric'
            ),
            array(
                'field' => 'consignee_pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'consignee_city',
                'label' => 'City',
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
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'length',
                'label' => 'Length',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'height',
                'label' => 'Height',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'breadth',
                'label' => 'Breadth',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'shipping_charges',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'cod_charges',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'discount',
                'label' => 'Discount',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'seller_name',
                'label' => 'Seller Name',
                'rules' => 'trim|min_length[2]|max_length[20]|alpha_numeric_spaces'
            ),
            array(
                'field' => 'seller_phone',
                'label' => 'Seller Contact No.',
                'rules' => 'trim|exact_length[10]|numeric'
            ),
            array(
                'field' => 'seller_pincode',
                'label' => 'Seller Pin Code',
                'rules' => 'trim|exact_length[6]|numeric'
            ),
            array(
                'field' => 'seller_city',
                'label' => 'Seller City',
                'rules' => 'trim|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'seller_state',
                'label' => 'Seller State',
                'rules' => 'trim|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'seller_address_1',
                'label' => 'Seller Address',
                'rules' => 'trim|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'seller_gst_number',
                'label' => 'Seller GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) 
        {
            
            $order_id = $input_data['id']?? '';
            $order = $this->orders_lib->getByID($order_id);
            if($order_id && empty($order)) {
                $res = ['status'=>false, 'message'=>'Invalid order id.'];
                $this->response($res, 422);
            }
            $this->load->library('warehouse_lib');
            $warehouse_id = $input_data['seller_id'];
            if(empty($warehouse_id)) {
                $warehouse_data = [
                    'user_id'       => $user_id,
                    'name'          => $input_data['seller_name'],
                    'contact_name'  => $input_data['seller_name'],
                    'phone'         => $input_data['seller_phone'],
                    'zip'           => $input_data['seller_pincode'],
                    'city'          => $input_data['seller_city'],
                    'state'         => $input_data['seller_state'],
                    'country'       => 'India',
                    'address_1'     => trim($input_data['seller_address']),
                    'gst_number'    => strtoupper($input_data['seller_gst_number']),
                    'is_franchisee' => $input_data['is_warehouse']==1 ? '1':'2', 
                ];
                $warehouse_id = $this->warehouse_lib->create($warehouse_data);
            }
            $this->load->library('Customer_lib');
            $cus_data = $this->customer_lib->getByMobile($input_data['seller_phone']);
            if(empty($cus_data)){
                $customer_data = [
                    'fname'           => $input_data['seller_name'],
                    'address'         => $input_data['seller_address'],
                    'phone'           => $input_data['seller_phone'],
                    'email'           => '',
                    'city'            => $input_data['seller_city'],
                    'state'           => $input_data['seller_state'],
                    'country'         => 'India',
                    'pincode'         => $input_data['seller_pincode'],
                    'gst_number'      => $input_data['seller_gst_number'],
                    'parent_id'       => $this->account_id,
                    'pickup_location' => 'franchaise',
                    'is_login'        => 0,
                    'status'          => '1',
                    'warehouse_id'    => $warehouse_id,
                    'password'        => 12345,
                ];
                $cus_id = $this->customer_lib->create($customer_data);
            }
            else
            {
                $cus_id = $cus_data->id;
            }

            $save_product = array();
            $save_invoice = array();
            $order_total = 0;
            
            $business_type = strtolower($input_data['business_type']);
            switch ($business_type) {
                case 'b2c':
                    // if(empty($input_data['weight']) || !is_numeric($input_data['weight'])) {
                    //     $error = 'Required Item Weight';
                    //     $res = ['status'=>false, 'message'=>$error];
                    //     $this->response($res, 422);
                    // } else if(empty($input_data['length']) || !is_numeric($input_data['length'])) {
                    //     $error = 'Required Item Length';
                    //     $res = ['status'=>false, 'message'=>$error];
                    //     $this->response($res, 422);
                    // } else if(empty($input_data['breadth']) || !is_numeric($input_data['length'])) {
                    //     $error = 'Required Item Breadth';
                    //     $res = ['status'=>false, 'message'=>$error];
                    //     $this->response($res, 422);
                    // } else if(empty($input_data['height']) || !is_numeric($input_data['length'])) {
                    //     $error = 'Required Item Height';
                    //     $res = ['status'=>false, 'message'=>$error];
                    //     $this->response($res, 422);
                    // }

                    $products = $input_data['products'] ?? [];
                    foreach ($products as $product) {
                        if(empty($product['product_qty']) || !is_numeric($product['product_qty']) || $product['product_qty'] < 1) {
                            $error = 'Only numeric value allowed for Quantity';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if(empty($product['product_price']) || !is_numeric($product['product_price']) || $product['product_price'] < 1) {
                            $error = 'Only numeric value allowed for Amount';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if(empty($product['product_hsn']) && $product['product_price'] >= 50000) {
                            $error = 'Please enter value for HSN Code';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if(!empty($product['product_hsn']) && (!is_numeric($product['product_hsn']) || $product['product_hsn'] < 1)) {
                            $error = 'Only numeric value allowed for HSN Code';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        }

                        $save_product[] = array(
                            'product_name' => $product['product_name'],
                            'product_qty' => $product['product_qty'],
                            'product_sku' => $product['product_sku'],
                            'product_price' => $product['product_price'],
                            'product_hsn_code' => !empty($product['product_hsn']) ? $product['product_hsn'] : ''
                        );

                        // $order_total += $product['product_qty'] * $product['product_price'];
                        $order_total += $product['product_price'];
                    }
                    $invoice_value = 0;
                    $invoices = $input_data['invoice'] ?? [];
                    foreach ($invoices as $invoice) {
                        if($order_total > 49999 && empty($invoice['invoice_number'])) {
                            $error = 'Invoice Number Required';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($order_total > 49999 && empty($invoice['invoice_date'])) {
                            $error = 'Invoice Date Required';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($order_total > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($order_total > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($order_total > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date';
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        }

                        if($invoice['invoice_number'] && $invoice['invoice_date']) {
                            $save_invoice[] = array(
                                'invoice_number'    => $invoice['invoice_number'],
                                'invoice_date'      => date('Y-m-d', strtotime($invoice['invoice_date'])),
                                'invoice_value'     => $order_total,
                                'ebill_number'      => $invoice['ebill_number'],
                                'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                            );
                        }

                        $invoice_value += $order_total;
                    }

                    $save_order = array(
                        'user_id'               => $user_id,
                        'order_id'              => time(),
                        'order_amount'          => $order_total,
                        'order_type'            => 'ecom',
                        'order_payment_type'    => $input_data['payment_method'],
                        'shipping_fname'        => $input_data['consignee_name'],
                        'shipping_lname'        => '',
                        'shipping_address'      => $input_data['consignee_address'],
                        'shipping_phone'        => $input_data['consignee_phone'],
                        'shipping_city'         => $input_data['consignee_city'],
                        'shipping_state'        => $input_data['consignee_state'],
                        'shipping_country'      => 'India',
                        'shipping_zip'          => $input_data['consignee_pincode'],
                        'shipping_gst_number'   => strtoupper($input_data['consignee_gst_number']),
                        'package_weight'        => (!empty($input_data['weight']) && is_numeric($input_data['weight'])) ? $input_data['weight'] : 500,
                        'package_length'        => $input_data['length'] ?? 10,
                        'package_height'        => $input_data['height'] ?? 10,
                        'package_breadth'       => $input_data['breadth'] ?? 10,
                        'warehouse_id'          => $warehouse_id,
                        'order_date'            => time(),
                        'business_type'         => 'b2c',
                        'customer_id'           => $cus_id,
                        'platform_type'         => 'app',
                        // 'awb_numbers'           => json_encode(['parent_awb'=>12345,'awb_numbers'=>[]])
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

                    if($save_invoice) {
                        foreach ($save_invoice as $single_invoice) {
                            $single_invoice['order_id'] = $order_id;
                            $single_invoice['order_type'] = 'ecom';
                            $this->orders_lib->insertInvoice($single_invoice);
                        }
                    }
                    break;

                // case 'b2c_heavy':
                //     $no_of_invoices = $input_data['no_of_invoices');
                //     $order_invoice_value = $input_data['invoice_value');
                //     $no_of_boxes = $input_data['no_of_boxes');

                //     $save_invoice = array();
                //     $product_weight = 0;
                //     $product_length = 0;
                //     $product_breadth = 0;
                //     $product_height = 0;
                //     $product_qty = 0;
                //     $invoice_value = 0;

                //     $products = $input_data['products');
                //     $invoices = $input_data['invoice');

                //     foreach ($products as $product_key => $product) {
                //         $error = '';

                //         $inch_to_cm = 1;
                //         $kg_to_gram = 1;

                //         if(!is_numeric($product['product_hsn_code'])) {
                //             $error = 'Only numeric value allowed for HSN Code';
                //         } else if(empty($product['product_lbh_unit'])) {
                //             $error = 'Required Product LBH Unit';
                //         } else if(empty($product['product_length'])) {
                //             $error = 'Required Product Length';
                //         } else if(!is_numeric($product['product_length'])) {
                //             $error = 'Only numeric value allowed for Product Length';
                //         } else if(empty($product['product_breadth'])) {
                //             $error = 'Required Product Breadth';
                //         } else if(!is_numeric($product['product_breadth'])) {
                //             $error = 'Only numeric value allowed for Product Breadth';
                //         } else if(empty($product['product_height'])) {
                //             $error = 'Required Product Height';
                //         } else if(!is_numeric($product['product_height'])) {
                //             $error = 'Only numeric value allowed for Product Height';
                //         } else if(empty($product['product_weight_unit'])) {
                //             $error = 'Required Product Weight Unit';
                //         } else if(empty($product['product_weight'])) {
                //             $error = 'Required Product Weight';
                //         } else if(!is_numeric($product['product_weight'])) {
                //             $error = 'Only numeric value allowed for Product Weight';
                //         } else if(!is_numeric($product['product_qty'])) {
                //             $error = 'Only numeric value allowed for No of Boxes';
                //         }

                //         if($error) {
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         }

                //         if(strtolower($product['product_lbh_unit']) == 'inch') {
                //             $inch_to_cm = 2.54;
                //         }

                //         if(strtolower($product['product_weight_unit']) == 'kg') {
                //             $kg_to_gram = 1000;
                //         }

                //         $save_product[] = array(
                //             'product_name'          => $product['product_name'],
                //             'product_qty'           => $product['product_qty'],
                //             'product_sku'           => $product['product_name'],
                //             'product_hsn_code'      => $product['product_hsn_code'],
                //             'product_length'        => (int) ($product['product_length'] * $inch_to_cm),
                //             'product_breadth'       => (int) ($product['product_breadth'] * $inch_to_cm),
                //             'product_height'        => (int) ($product['product_height'] * $inch_to_cm),
                //             'product_lbh_unit'      => $product['product_lbh_unit'],
                //             'product_weight'        => $product['product_weight'] * $kg_to_gram,
                //             'product_weight_unit'   => $product['product_weight_unit'],
                //             'product_price'         => !empty($invoices[$product_key]['invoice_value']) ? $invoices[$product_key]['invoice_value'] : 0,
                //         );

                //         $product_weight += $product['product_weight'] * $kg_to_gram;
                //         $product_qty += $product['product_qty'];

                //         $product_length += (int) ($product['product_length'] * $inch_to_cm);
                //         $product_breadth += (int) ($product['product_breadth'] * $inch_to_cm);
                //         $product_height += (int) ($product['product_height'] * $inch_to_cm);
                //     }

                //     if($product_weight > 20000) {
                //         $error = 'Product weight should be less than 20kg';
                //         $res = ['status'=>false, 'message'=>$error];
                //         $this->response($res, 422);
                //     }

                //     if($no_of_boxes != $product_qty) {
                //         $error = 'Mismatch Total No of Boxes.';
                //         $res = ['status'=>false, 'message'=>$error];
                //         $this->response($res, 422);
                //     }

                //     if($order_invoice_value && $order_invoice_value > 49999) {
                //         if(empty($input_data['seller_gst_number')) || empty($input_data['consignee_gst_number'))) {
                //             $error = 'GST Details Required';
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         }
                //     }

                //     foreach ($invoices as $invoice) {
                //         if($invoice['invoice_value'] > 49999 && empty($invoice['invoice_number'])) {
                //             $error = 'Invoice Number Required';
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         } else if($invoice['invoice_value'] > 49999 && empty($invoice['invoice_date'])) {
                //             $error = 'Invoice Date Required';
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         } else if($invoice['invoice_value'] > 49999 && empty($invoice['ebill_number'])) {
                //             $error = 'EBN Number Required';
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         } else if($invoice['invoice_value'] > 49999 && empty($invoice['ebill_expiry_date'])) {
                //             $error = 'EBN Expiry Required';
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         } else if($invoice['invoice_value'] > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                //             $error = 'Invalid EBN Expiry Date';
                //             $res = ['status'=>false, 'message'=>$error];
                //             $this->response($res, 422);
                //         }

                //         $save_invoice[] = array(
                //             'invoice_number'    => $invoice['invoice_number'],
                //             'invoice_date'      => date('Y-m-d', strtotime($invoice['invoice_date'])),
                //             'invoice_value'     => $invoice['invoice_value'],
                //             'ebill_number'      => $invoice['ebill_number'],
                //             'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                //         );

                //         $invoice_value += $invoice['invoice_value'];
                //     }

                //     if($order_invoice_value != $invoice_value) {
                //         $error = 'Mismatch Total Invoice Value.';
                //         $res = ['status'=>false, 'message'=>$error];
                //         $this->response($res, 422);
                //     }

                //     $save_order = array(
                //         'user_id'               => $user_id,
                //         'order_id'              => $input_data['order_id'),
                //         'order_type'            => 'ecom',
                //         'order_amount'          => $order_invoice_value,
                //         'order_payment_type'    => $input_data['payment_method'),
                //         'shipping_fname'        => $input_data['consignee_name'),
                //         'shipping_lname'        => '',
                //         'shipping_company_name' => '',
                //         'shipping_address'      => $input_data['consignee_address'),
                //         'shipping_phone'        => $input_data['consignee_phone'),
                //         'shipping_email'        => $input_data['consignee_email'),
                //         'shipping_city'         => $input_data['consignee_city'),
                //         'shipping_state'        => $input_data['consignee_state'),
                //         'shipping_country'      => 'India',
                //         'shipping_zip'          => $input_data['consignee_pincode'),
                //         'shipping_gst_number'   => strtoupper($input_data['consignee_gst_number')),
                //         'package_weight'        => $product_weight,
                //         'package_length'        => $product_length ?? 10,
                //         'package_height'        => $product_height ?? 10,
                //         'package_breadth'       => $product_breadth ?? 10,
                //         'no_of_invoices'        => $no_of_invoices,
                //         'invoice_value'         => $order_invoice_value,
                //         'no_of_boxes'           => $no_of_boxes,
                //         'warehouse_id'          => $warehouse_id,
                //         'order_date'            => time(),
                //         'business_type'         => 'b2c_heavy',
                //         'customer_id'           => $cus_id,
                //         'platform_type'         => 'app',   
                //     );

                //     if (!empty($order_id)) {
                //         $this->orders_lib->update($order_id, $save_order);

                //         //delte existing products for this order
                //         $this->orders_lib->deleteOrderProduct($order_id);
                //         $this->orders_lib->deleteOrderInvoice($order_id);
                //     } else {
                //         //insert the product and get the order ID
                //         $order_id = $this->orders_lib->insertOrder($save_order);
                //     }

                //     foreach ($save_product as $single_product) {
                //         $single_product['order_id'] = $order_id;
                //         $this->orders_lib->insertProduct($single_product);
                //     }

                //     foreach ($save_invoice as $single_invoice) {
                //         $single_invoice['order_id'] = $order_id;
                //         $single_invoice['order_type'] = 'ecom';
                //         $this->orders_lib->insertInvoice($single_invoice);
                //     }

                //     break;
                
                case 'b2b':
                    $no_of_invoices = $input_data['no_of_boxes'];
                    $order_invoice_value = $input_data['invoice_value'];
                    $no_of_boxes = $input_data['no_of_boxes'];

                    $save_invoice = array();
                    $product_weight = 0;
                    $product_qty = 0;
                    $invoice_value = 0;

                    $products = $input_data['products'] ?? [];

                    $invoices = $input_data['invoice'] ?? [];

                    foreach ($products as $product_key => $product) {
                        $error = '';
                        $inch_to_cm = 1;
                        $kg_to_gram = 1000;
                        $product_weight = $input_data['box_weight']/count($products);
                        if(!is_numeric($product['product_hsn_code'])) {
                            $error = 'Only numeric value allowed for HSN Code';
                         } 
                         //else if(empty($product['product_lbh_unit'])) {
                        //     $error = 'Required Product LBH Unit';
                        // } else if(empty($product['product_length'])) {
                        //     $error = 'Required Product Length';
                        // } else if(!is_numeric($product['product_length'])) {
                        //     $error = 'Only numeric value allowed for Product Length';
                        // } else if(empty($product['product_breadth'])) {
                        //     $error = 'Required Product Breadth';
                        // } else if(!is_numeric($product['product_breadth'])) {
                        //     $error = 'Only numeric value allowed for Product Breadth';
                        // } else if(empty($product['product_height'])) {
                        //     $error = 'Required Product Height';
                        // } else if(!is_numeric($product['product_height'])) {
                        //     $error = 'Only numeric value allowed for Product Height';
                        // } else if(empty($product['product_weight_unit'])) {
                        //     $error = 'Required Product Weight Unit';
                        // } else if(empty($product['product_weight'])) {
                        //     $error = 'Required Product Weight';
                        // } else if(!is_numeric($product['product_weight'])) {
                        //     $error = 'Only numeric value allowed for Product Weight';
                        //  } else if(!is_numeric($product['product_qty'])) {
                        //     $error = 'Only numeric value allowed for No of Boxes';
                        // }

                        if($error) {
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        }

                        // if(strtolower($product['product_lbh_unit']) == 'inch') {
                        //     $inch_to_cm = 2.54;
                        // }

                        // if(strtolower($product['product_weight_unit']) == 'kg') {
                        //     $kg_to_gram = 1000;
                        // }

                        $save_product[] = array(
                            'product_name'          => $product['product_name'],
                            'product_qty'           => 1,
                            'product_sku'           => $product['product_name'],
                            'product_hsn_code'      => $product['product_hsn_code'],
                            // 'product_length'        => (int) ($product['product_length'] * $inch_to_cm),
                            // 'product_breadth'       => (int) ($product['product_breadth'] * $inch_to_cm),
                            // 'product_height'        => (int) ($product['product_height'] * $inch_to_cm),
                            // 'product_price'         => !empty($invoices[$product_key]['invoice_value']) ? (int) ($invoices[$product_key]['invoice_value'] / $product['product_qty']) : 0,
                            //'product_lbh_unit'      => $product['product_lbh_unit'],
                            'product_weight'        => $product_weight*$kg_to_gram,
                            'product_weight_unit'   => 'gram',
                        );

                        //$product_weight += $product['product_weight'] * $kg_to_gram;
                        //$product_qty += $product['product_qty'];
                    }

                    // if($no_of_boxes != $product_qty) {
                    //     $error = 'Mismatch Total No of Boxes.';
                    //     $res = ['status'=>false, 'message'=>$error];
                    //     $this->response($res, 422);
                    // }

                    // if($order_invoice_value && $order_invoice_value > 49999) {
                    //     if(empty($input_data['seller_gst_number']) || empty($input_data['consignee_gst_number'])) {
                    //         $error = 'GST Details Required';
                    //         $res = ['status'=>false, 'message'=>$error];
                    //         $this->response($res, 422);
                    //     }
                    // }

                    foreach ($invoices as $invoice_key => $invoice) {
                        $key = $invoice_key + 1;
                        if(empty($invoice['invoice_number']) || empty($invoice['invoice_date']) || empty($invoice['invoice_value'])) {
                            $error = 'Invalid Invoice Details for Product ' . $key;
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if(!is_numeric($invoice['invoice_value'])) {
                            $error = 'Invalid Invoice Value for Product ' . $key;
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($invoice['invoice_value'] > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required for Product ' . $key;
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($invoice['invoice_value'] > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required for Product ' . $key;
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        } else if($invoice['invoice_value'] > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date for Product ' . $key;
                            $res = ['status'=>false, 'message'=>$error];
                            $this->response($res, 422);
                        }

                        $save_invoice[] = array(
                            'invoice_number'    => $invoice['invoice_number'],
                            'invoice_date'      => date('Y-m-d', strtotime($invoice['invoice_date'])),
                            'invoice_value'     => $invoice['invoice_value'],
                            'ebill_number'      => $invoice['ebill_number'],
                            'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                        );

                        $invoice_value += $invoice['invoice_value'];
                    }

                    // if($order_invoice_value != $invoice_value) {
                    //     $error = 'Mismatch Total Invoice Value.';
                    //     $res = ['status'=>false, 'message'=>$error];
                    //     $this->response($res, 422);
                    // }

                    $warehouse = $this->warehouse_lib->getByID($warehouse_id);

                    $cargo_seller_save = array(
                        'user_id'               => $user_id,
                        'seller_name'           => $warehouse->name,
                        'seller_company_name'   => $warehouse->name,
                        'seller_address'        => $warehouse->address_1,
                        'seller_phone'          => $warehouse->phone,
                        'seller_email'          => $warehouse->email,
                        'seller_city'           => $warehouse->city,
                        'seller_state'          => $warehouse->state,
                        'seller_country'        => 'India',
                        'seller_pincode'        => $warehouse->zip,
                        'seller_gst_number'     => strtoupper($warehouse->gst_number)
                    );

                    $save_order = array(
                        'user_id'               => $user_id,
                        'order_id'              => time(),
                        'order_type'            => 'cargo',
                        'order_amount'          => $order_invoice_value,
                        'order_payment_type'    => $input_data['payment_method'],
                        'shipping_fname'        => $input_data['consignee_name'],
                        'shipping_lname'        => '',
                        //'shipping_company_name' => $input_data['consignee_company_name'],
                        'shipping_address'      => $input_data['consignee_address'],
                        'shipping_phone'        => $input_data['consignee_phone'],
                        //'shipping_email'        => $input_data['consignee_email'],
                        'shipping_city'         => $input_data['consignee_city'],
                        'shipping_state'        => $input_data['consignee_state'],
                        'shipping_country'      => 'India',
                        'shipping_zip'          => $input_data['consignee_pincode'],
                        'shipping_gst_number'   => strtoupper($input_data['consignee_gst_number']),
                        'package_weight'        => $product_weight,
                        'no_of_invoices'        => $no_of_invoices,
                        'invoice_value'         => $order_invoice_value,
                        'no_of_boxes'           => $no_of_boxes,
                        'warehouse_id'          => $warehouse_id,
                        'order_date'            => time(),
                        'business_type'         => 'b2b',
                        'customer_id'           => $cus_id,
                        'platform_type'         => 'app',
                    );

                    if (!empty($order_id)) {
                        $this->orders_lib->update($order_id, $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($order_id);
                        $this->orders_lib->deleteOrderInvoice($order_id);

                        $cargo_seller_save['order_id'] = $order_id;
                        $this->orders_lib->updateCargoSeller($order_id, $cargo_seller_save);
                    } else {
                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insertOrder($save_order);

                        $cargo_seller_save['order_id'] = $order_id;
                        $this->orders_lib->insertCargoSeller($cargo_seller_save);
                    }

                    foreach ($save_product as $single_product) {
                        $single_product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($single_product);
                    }

                    foreach ($save_invoice as $single_invoice) {
                        $single_invoice['order_id'] = $order_id;
                        $single_invoice['order_type'] = 'cargo';
                        $this->orders_lib->insertInvoice($single_invoice);
                    }
                    break;
                default:
            }
            $this->get_delivery_info($order_id);
            //$res=['status'=>true, 'message'=>'Order Saved', 'data'=>'http://nimbus-wl.test/assets/order_slip/20211222165447-29.pdf'];
            //$this->response($res, 200);
            
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res=['status'=>false, 'message'=>$errors];
            $this->response($res, 422);
        }
        
    }
    function update_courier_post()
    {
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Please Select Courier',
                'rules' => 'trim|required'
            ),

            array(
                'field' => 'courier_mode',
                'label' => 'Please Select Courier',
                'rules' => 'trim|required|in_list[air,surface]'
            ),
            
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) 
        {
            $order_id = $input_data['order_id'];
            $order = $this->orders_lib->getByID($order_id);
            if (empty($order) || $order->user_id != $this->account_id) {
                $res=['status'=>false, 'message'=>'Invalid Order'];
                $this->response($res, 422);
            }
            $save_data= [
                'courier_id'=>$input_data['courier_id'],
                'courier_mode'=>$input_data['courier_mode'],
                
            ];
            $this->load->library('admin/awb_lib');
            $unset_awb=[];
            if($order->order_type=='ecom')
            {
                $awb_data = $this->awb_lib->get_awb_list($input_data['courier_id'], $order->order_payment_type,1);
                if(empty($awb_data))
                {
                    $res= ['status'=>false, 'message'=>'AWb not found'];
                    $this->response($data, 200);

                }
                $unset_awb[] =$awb_data[0]->awb_number;
                $awb_no = json_encode(['parent_awb'=>'', 'awb_numbers'=>[$awb_data[0]->awb_number]]);  
                $order_type= 'b2c';
            }
            else
            {
                $order_type= 'b2b';
                $limit = $order->no_of_boxes >0 ?$order->no_of_boxes : 1;
            
                $p_awb_data = $this->awb_lib->get_parent_awb_list($input_data['courier_id']);
                if (empty($p_awb_data)) {
                    $res=['status'=>false, 'message'=>'Parent AWB not found'];
                    $this->response($res, 422);
                }
                $c_awb_data = $this->awb_lib->get_child_awb_list($input_data['courier_id'], $limit);
                if (empty($c_awb_data) && count($c_awb_data) != $limit) {
                    $res=['status'=>false, 'message'=>'Child AWB not found'];
                    $this->response($res, 422);
                }
                $parentawb = $p_awb_data->awb_number;
                $child_awb =[];
                $unset_awb[] = $p_awb_data->awb_number;
                foreach ($c_awb_data as $k=> $awb)
                {
                    $unset_awb[] = $awb->awb_number;
                    $child_awb[] = $awb->awb_number;
                   
                }
                $awb_no = json_encode(['parent_awb'=>$parentawb, 'awb_numbers'=>$child_awb]);
            }
            $save_data['awb_numbers']= $awb_no;
            
           if($this->orders_lib->update($order_id, $save_data))
           {
                $this->awb_lib->update_awb($unset_awb, $order_type);
                // $res=['status'=>true, 'message'=>'Order Saved Successfully'];
                $data = $this->orders_lib->generate_acknowledgement($this->account_id,[$order_id], $order_type);
                $this->response($data, 200);
                //$this->response($res, 200);
           }
           else
           {
                $res=['status'=>false, 'message'=>'Something went wrong Please try again later.'];
                $this->response($res, 422);
               // generate_ack_post
            }
        }
        else
        {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res=['status'=>false, 'message'=>$errors];
            $this->response($res, 422);
        }
    }
    function get_delivery_info($order_id = false)
    {
        if (empty($order_id) || !is_numeric($order_id)){
            $res=['status'=>false, 'message'=>'Invalid Request1'];
            $this->response($res, 422);
            exit;
        }

        $order = $this->orders_lib->getByID($order_id);
        if (empty($order) || $order->user_id != $this->account_id) {
            $res=['status'=>false, 'message'=>'Invalid Request'];
            $this->response($res, 422);
        } else {
            $order_type = $order->order_type;

            //get warehouse details
            $this->load->library('warehouse_lib');
            $warehouse = $this->warehouse_lib->getByID($order->warehouse_id);

            //get user details
            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($order->user_id);

            //check user wallet balance
            $this->load->library('wallet_lib');
            if (!$this->wallet_lib->checkUserCanShip($order->user_id)) {
                $res=['status'=>false, 'message'=>'Wallet balance is low. Please recharge.'];
                $this->response($res, 422);
            }

            if (empty($warehouse) || empty($warehouse->zip)) {
                $res=['status'=>false, 'message'=>'Warehouse Details Missing'];
                $this->response($res, 422);
            } else {
                $this->load->library('franchise_pincode_lib');

                $pin_code = $order->shipping_zip;

                //check for pickup availale
                $pickups_couriers = $this->franchise_pincode_lib->getPickupService($warehouse->zip, $order_type);
                if (empty($pickups_couriers)) {
                    $res=['status'=>false, 'message'=>'Pickup Not Available'];
                    $this->response($res, 422);
                }

                $pickup_courier_list = array();
                foreach ($pickups_couriers as $pickups_courier) {
                    $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
                }

                $this->load->library('courier_lib');
                $user_couriers = $this->courier_lib->userAvailableFranchiseCouriers($this->account_id);
                if (empty($user_couriers)) {
                    $res=['status'=>false, 'message'=>'Couriers Not Available1'];
                    $this->response($res, 422);
                }

                //check pin code serviceblity
                $couriers = $this->franchise_pincode_lib->getPincodeService($this->account_id, $pin_code, $order->order_payment_type, $order_type);
                if (empty($couriers)) {
                    $res=['status'=>false, 'message'=>'Couriers Not Available2'];
                    $this->response($res, 422);
                }

                if ($order_type == 'ecom' && !empty($couriers)) { //get courier price
                   

                    $this->load->config('pricing');
                    $cargo_pricing_plans = $this->config->item('cargo_pricing_plans');

                    foreach ($couriers as $c_key => $courier) {
                        if (($user->is_franchise == 'yes') && !array_key_exists($courier->courier_type, $cargo_pricing_plans)) {
                            unset($couriers[$c_key]);
                            continue;
                        }
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$c_key]);
                        }
                        //  common lib get parent and child couries types NY
                        $this->load->library('Common_types_lib');
                        $types_data = $this->common_types_lib->common_types_data($order->user_id,$order);
                        if(!empty($types_data['customer']->child_pricing_plan_id)){
                            
                            $this->load->library('child_pricing_lib');
                            $pricing = new Child_pricing_lib();
                            $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);
                            
                        }else{
                            $this->load->library('pricing_lib');
                            $pricing = new Pricing_lib();
                            $pricing->setFranchisePlan($user->franchise_pricing_plan);

                        }

                       
                        $pricing->setPlan($user->pricing_plan);
                       
                        $pricing->setUserFranchise($user->is_franchise);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($warehouse->zip);
                        $pricing->setDestination($pin_code);
                        $pricing->setType($order->order_payment_type);
                        $pricing->setAmount($order->order_amount);
                        $pricing->setWeight($order->package_weight);
                        $pricing->setLength($order->package_length);
                        $pricing->setBreadth($order->package_breadth);
                        $pricing->setHeight($order->package_height);

                        $shipping_cost = $pricing->calculateCost();
                        
                        if (($user->is_franchise == 'yes') && empty($shipping_cost['total'])) {
                            unset($couriers[$c_key]);
                            continue;
                        }

                        $courier->charges = '';
                        if (!empty($shipping_cost)) {
                            $courier->charges = $shipping_cost['total'];
                        }

                        if(empty($courier->courier_id))
                            $courier->courier_id = $courier->id;
                    }
                } else if($order_type == 'cargo' && !empty($couriers)) {
                    //calculate shipping fees
                    $this->load->library('cargo_pricing_lib');

                    //get order products
                    $order_products = $this->orders_lib->getOrderProducts($order_id);

                    foreach ($couriers as $c_key => $courier) {
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            unset($couriers[$c_key]);
                        }

                        $courier_charges = 0;
                        foreach ($order_products as $order_product) {
                            $pricing = new Cargo_pricing_lib();
                            $pricing->setPlan($user->cargo_pricing_plan);
                            $pricing->setCourier($courier->id);
                            $pricing->setOrderId($order_id);
                            $pricing->setOrderProductId($order_product->id);
                            $pricing->setOrigin($warehouse->zip);
                            $pricing->setDestination($pin_code);
                            $pricing->setType($order->order_payment_type);

                            $shipping_cost = $pricing->calculateCost();

                            if (!empty($shipping_cost)) {
                                $courier_charges += $shipping_cost['total'];
                            }
                        }

                        if (empty($courier_charges)) {
                            unset($couriers[$c_key]);
                            continue;
                        }

                        $courier->charges = round($courier_charges, 2);
                    }
                }

                if (empty($couriers)) {
                    $res=['status'=>false, 'message'=>'Couriers Not Available'];
                    $this->response($res, 422);
                }

                array_multisort(array_column($couriers, 'charges'), SORT_ASC, $couriers);

                $couriers = apply_filters('order_ship.available_couriers', $couriers, $this->account_id);

                // condition to send only one courier in data (used by 13-Dec-2021)

                $res=['status'=>true, 'data'=>$couriers, 'order_id'=>$order_id, 'warehouse_id'=>$order->warehouse_id];
                // $res=['response'=>true, 'data'=>array($couriers[0]), 'order_id'=>$order_id, 'warehouse_id'=>$order->warehouse_id];
                $this->response($res, 200);
            }
        }
    }

    function cancel_post()
    {
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'trim|required|integer|greater_than_equal_to[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $order_id = $this->input->post('id');

        if (!$this->orders_lib->cancelOrder($order_id, $this->account_id)) {
            $this->response([
                'status' => false,
                'message' => $this->orders_lib->get_error(),
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'message' => 'Order Cancelled',
            ], 200);
        }
    }

    function ship_post()
    {
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $this->load->library('autoload_lib_sellers');

        $config = array(
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'trim|required|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'courier_id',
                'label' => 'courier_id',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'warehouse_id',
                'rules' => 'trim|required|integer|greater_than_equal_to[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $order_id = $this->input->post('id');
        $courier_id = $this->input->post('courier_id');
        $warehouse_id = $this->input->post('warehouse_id');

        if (!$shipment_id = $this->orders_lib->processOrderShipment($order_id, $courier_id, $this->account_id, $warehouse_id)) {
            $this->response([
                'status' => false,
                'message' => $this->orders_lib->get_error(),
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'data' => $shipment_id,
            ], 200);
        }
    }


    function autoship_order_post()
    {

        $this->load->library('autoload_lib_sellers');

        $this->load->library('warehouse_lib');
        $this->load->library('shipping_lib');

        $this->form_validation->set_message('required', '%s is required');

        $config = array(
            array(
                'field' => 'order_number',
                'label' => 'order_number',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'payment_method',
                'label' => 'payment_method',
                'rules' => 'trim|required|in_list[prepaid,COD,cod,reverse]',
            ),
            array(
                'field' => 'amount',
                'label' => 'amount',
                'rules' => 'trim|required|greater_than[0]|numeric',
            ),
            array(
                'field' => 'fname',
                'label' => 'fname',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'lname',
                'label' => 'lname',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'address',
                'label' => 'address',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'address_2',
                'label' => 'address_2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'phone',
                'label' => 'phone',
                'rules' => 'trim|required|exact_length[10]',
            ),
            array(
                'field' => 'city',
                'label' => 'city',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'state',
                'label' => 'state',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'country',
                'label' => 'country',
                'rules' => 'trim',
            ),
            array(
                'field' => 'pincode',
                'label' => 'pincode',
                'rules' => 'trim|required|exact_length[6]|integer',
            ),
            array(
                'field' => 'weight',
                'label' => 'weight',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'length',
                'label' => 'length',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'height',
                'label' => 'height',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'breadth',
                'label' => 'breadth',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'Warehouse ID',
                'rules' => 'trim|required|integer|greater_than[0]',
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $products = $this->input->post('products');
        if (empty($products) || !is_array($products)) {
            $this->response([
                'status' => false,
                'message' => 'Products details are required',
            ], 404);
        }
        foreach ($products as $product) {
            if (empty($product['name'])) {
                $this->response([
                    'status' => false,
                    'message' => 'product[name] is required',
                ], 404);
            }
            if (empty($product['qty'])) {
                $this->response([
                    'status' => false,
                    'message' => 'product[qty] is required',
                ], 404);
            }
            if (empty($product['price'])) {
                $this->response([
                    'status' => false,
                    'message' => 'product[price] is required',
                ], 404);
            }
        }

        $warehouse = $this->warehouse_lib->getByID($this->input->post('warehouse_id'));

        if (empty($warehouse) || $warehouse->user_id != $this->account_id) {
            $this->response([
                'status' => false,
                'message' => 'Incorrect warehouse details.',
            ], 404);
        }


        $this->load->library('wallet_lib');

        if (!$this->wallet_lib->checkUserCanShip($this->account_id)) {
            $this->response([
                'status' => false,
                'message' => 'Wallet balance is low.',
            ], 404);
        }

        $payment_method = $this->input->post('payment_method');
        if (strtolower($payment_method) == 'cod') {
            $payment_method = 'COD';
        }

        $order_save = array(
            'user_id' => $this->account_id,
            'order_date' => time(),
            'order_id' => $this->input->post('order_number'),
            'order_amount' => $this->input->post('amount'),
            'order_payment_type' => $payment_method,
            'shipping_fname' => $this->input->post('fname'),
            'shipping_lname' => $this->input->post('lname'),
            'shipping_address' => $this->input->post('address'),
            'shipping_address_2' => $this->input->post('address_2'),
            'shipping_phone' => $this->input->post('phone'),
            'shipping_city' => $this->input->post('city'),
            'shipping_state' => $this->input->post('state'),
            'shipping_country' => $this->input->post('country'),
            'shipping_zip' => $this->input->post('pincode'),
            'package_weight' => (floor($this->input->post('weight') / 500) >= 1) ? $this->input->post('weight') : 500,
            'package_length' => $this->input->post('length'),
            'package_height' => $this->input->post('height'),
            'package_breadth' => $this->input->post('breadth'),
            'order_source' => 'api'
        );

        $order_id = $this->orders_lib->insertOrder($order_save);

        foreach ($products as $single_product) {
            $product_save = array(
                'order_id' => $order_id,
                'product_name' => $single_product['name'],
                'product_qty' => $single_product['qty'],
                'product_price' => $single_product['price'],
                'product_sku' => !empty($single_product['sku']) ? $single_product['sku'] : '',
            );

            $this->orders_lib->insertProduct($product_save);
        }

        $awb_data = $this->orders_lib->shipAPIOrder($order_id, $this->account_id, $this->input->post('warehouse_id'), $this->input->post('warehouse_id'));

        if (!$awb_data) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'cancelled');
            $this->response([
                'status' => false,
                'message' => $this->orders_lib->get_error(),
            ], 404);
        }

        $shipment = $this->shipping_lib->getShipmentByID($awb_data['shipment_id']);

        $return = array(
            'order_id' => $order_id,
            'shipment_id' => (int)$shipment->shipping_id,
            'awb_number' => $shipment->awb_number,
            'courier_id' => $shipment->courier_id,
            'courier_name' => $shipment->display_name,
            'status' => $shipment->ship_status,
            'additional_info' => $shipment->shipment_info_1,
            'payment_type' => strtolower($shipment->order_payment_type),
        );

        $this->response([
            'status' => true,
            'data' => $return,
        ], 200);
    }

    function getcitystate_post()
    {
        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $config = array(
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|integer|exact_length[6]|required',
            ),
        );
        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $pincode = $input_data['pincode'];
        $this->load->library('pincode_lib');
        $pin_code = $this->pincode_lib->get_citystate($pincode);
        if(!empty($pin_code))
        {
            $arr['district']= $pin_code['0']->city;
            $arr['state']= $pin_code['0']->state_code;
            $this->response([
                'status' => true,
                'data' => $arr,
            ], 200);
        }
        else
        {
            $this->response([
                'status' => false,
                'data' => 'No Data Found',
            ], 200);
        }
    }

    function get_customer_post()
    {
        $this->load->library('customer_lib');
        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $config = array(
            array(
                'field' => 'term',
                'label' => 'Term',
                'rules' => 'trim|required|min_length[3]',
            ),
        );
        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        
        $customer= $this->customer_lib->searchCustomer($this->account_id, $input_data['term']);
        if(!empty($customer))
        {
            $this->response([
                'status' => true,
                'data' => $customer,
            ], 200);
        }
        else
        {
            $this->response([
                'status' => false,
                'data' => 'No Data Found',
            ], 200);
        }

    }

    function get_state_list_get()
    {
        
        $state =  $this->config->item('state_codes');
        if(!empty($state))
        {
            $this->response([
                'status' => true,
                'data' => $state,
            ], 200);
        }
        else
        {
            $this->response([
                'status' => false,
                'data' => 'No Data Found',
            ], 200);
        }

    }

    function generate_ack_post()
    {
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $config = array(
            array(
                'field' => 'ids[]',
                'label' => 'order Id',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'type',
                'label' => 'Order Type',
                'rules' => 'trim|required|in_list[b2b,b2c]',
            ),
        );
        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $data = $this->orders_lib->generate_acknowledgement($this->account_id, $input_data['ids'], $input_data['type']);
        $this->response($data, 200);
    }

    
}