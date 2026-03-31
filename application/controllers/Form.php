<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Form extends User_controller
{

    // private $log;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('orders_lib');

        // $this->log = new Logs();
        $this->load->model('User_logs_model');

    }

    public function create_order()
    {
        if ($this->user->user_id == '3405') {
            $order = $this->orders_lib->getByID('708186');
            $this->data['order'] = ($order->user_id == $this->user->user_id) ? $order : '';
        }

        $this->load->library('customer_lib');
        $this->load->library('warehouse_lib');
        $this->data['default_child_warehouse'] = 1;
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->data['is_child_account'] = $is_child_account;
        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse($this->user->account_id);
      
        if ($is_child_account > 0) {
            $child_details = $this->customer_lib->getByID($is_child_account);
            if (!empty($child_details) && ($child_details->warehouse_id > 0)) {
                $cargo_sellers = $this->warehouse_lib->getByID($child_details->warehouse_id);
                $cargo_sellers->name = $child_details->fname;
                $cargo_sellers->phone = $child_details->phone;
                $this->data['cargo_sellers'] = $cargo_sellers;
                $this->data['default_child_warehouse'] = ($child_details->pickup_location == 'customer') ? 2 : 1;
                $this->data['child_id'] = $child_details->id;
            }
        } else {
            $this->data['cargo_sellers'] = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
            $this->load->library('warehousedrop_lib');
            $hub_details = $this->warehousedrop_lib->getUserhub($this->user->user_id);
        
            if(!empty( $hub_details)){
            $hubid=explode(',',$hub_details->hub_id);
            $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
         
        }
        }

        if (empty($this->data['cargo_sellers'])) {
            $this->session->set_flashdata('error', 'Warehouse not Found.');
            redirect('dash');
        }
        $this->data['login_role'] = $this->user->login_role;
        $this->data['state_codes'] = $this->config->item('state_codes');
        $this->layout('orders/step2');
    }

    public function getorder_id()
    {

        $user_id = $this->user->user_id;
        $order_id = $this->input->post('order_id');
        $this->load->library('pincode_lib');
        $order = $this->orders_lib->getByUserOrderID_orderid($user_id, $order_id);

        if (!empty($order)) {
            $arr['success'] = 'Duplicate order id';


            echo json_encode($arr);
            exit;
        }
    }

    ///////////////////////////////////////////////  SAVE ORDER   //////////////////////////////////////////
    public function save_order_old()
    {


        $this->load->library('form_validation');
        // $this->form_validation->set_message('regex_match', 'The Order ID field must be minimum 1 Number and 1 Alphanumeric character.');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required'
                // 'rules' => 'trim|required|regex_match[/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9]+$/]|min_length[5]|max_length[20]'

            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]'
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|max_length[100]|required'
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
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces'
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

        if ($this->form_validation->run()) {
            $user_id = $this->user->user_id;
            $order_id = $this->input->post('id');
            $order = $this->orders_lib->getByID($order_id);
            if ($order_id && empty($order)) {
                $res = ['response' => false, 'message' => 'Invalid order id.'];
                echo json_encode($res);
                exit;
            }

            $order_duplicate = $this->orders_lib->getByUserOrderID_orderid($user_id, $order_id);
            if (!empty($order_duplicate)) {
                $res = ['response' => false, 'message' => 'Order ID Already Exists.'];
                echo json_encode($res);
                exit;
            }

            $this->load->library('warehouse_lib');
            $warehouse_id = $this->input->post('seller_id');
            if (empty($warehouse_id))
            {
                $warehouse_data = [
                    'user_id' => $user_id,
                    'name' => $this->input->post('seller_name'),
                    'contact_name' => $this->input->post('seller_name'),
                    'phone' => $this->input->post('seller_phone'),
                    'zip' => $this->input->post('seller_pincode'),
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'address_1' => trim($this->input->post('seller_address')),
                    'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                    'is_franchisee' => $this->input->post('is_warehouse') == 1 ? '1' : '2',
                ];
                $warehouse_id = $this->warehouse_lib->create($warehouse_data);
            }
            else
            {
                $warehouse_data = [
                    'user_id' => $user_id,
                    'name' => $this->input->post('seller_name'),
                    'contact_name' => $this->input->post('seller_name'),
                    'phone' => $this->input->post('seller_phone'),
                    'zip' => $this->input->post('seller_pincode'),
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'address_1' => trim($this->input->post('seller_address')),
                    'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                    'is_franchisee' => $this->input->post('is_warehouse') == 1 ? '1' : '2',
                ];
                if ($this->input->post('is_warehouse') == 2) {
                    $this->warehouse_lib->update($warehouse_id, $warehouse_data);
                }
            }
            $this->load->library('Customer_lib');
            $this->load->model('customer_model');
            $existing_user = $this->customer_model->getCustomerUserByName($user_id, $this->input->post('seller_name'));
            if ($existing_user)
            {
                if (
                    strtolower($existing_user->fname == $this->input->post('seller_name')) &&
                    strtolower($existing_user->phone == $this->input->post('seller_phone')) &&
                    strtolower($existing_user->city == $this->input->post('seller_city')) &&
                    strtolower($existing_user->state == $this->input->post('seller_state')) &&
                    strtolower($existing_user->pincode == $this->input->post('seller_pincode')) &&
                    strtolower($existing_user->address == $this->input->post('seller_address'))
                )
                    $cus_id = $existing_user->id;
                if (empty($cus_id))
                {
                    $customer_data = [
                        'fname' => $this->input->post('seller_name'),
                        'address' => $this->input->post('seller_address'),
                        'phone' => $this->input->post('seller_phone'),
                        'email' => '',
                        'city' => $this->input->post('seller_city'),
                        'state' => $this->input->post('seller_state'),
                        'country' => 'India',
                        'pincode' => $this->input->post('seller_pincode'),
                        'gst_number' => $this->input->post('seller_gst_number'),
                        'parent_id' => $this->user->account_id,
                        'pickup_location' => 'franchaise',
                        'is_login' => 0,
                        'status' => '1',
                        'warehouse_id' => $warehouse_id,
                        'password' => 12345,
                    ];
                    $cus_id = $this->customer_lib->create_user($customer_data);
                }
            }
            else
            {
                $customer_data = [
                    'fname' => $this->input->post('seller_name'),
                    'address' => $this->input->post('seller_address'),
                    'phone' => $this->input->post('seller_phone'),
                    'email' => '',
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'pincode' => $this->input->post('seller_pincode'),
                    'gst_number' => $this->input->post('seller_gst_number'),
                    'parent_id' => $this->user->account_id,
                    'pickup_location' => 'franchaise',
                    'is_login' => 0,
                    'status' => '1',
                    'warehouse_id' => $warehouse_id,
                    'password' => 12345,
                ];
                $cus_id = $this->customer_lib->create_user($customer_data);
            }
            $save_product = array();
            $save_invoice = array();
            $order_total = 0;
            $business_type = strtolower($this->input->post('business_type'));
            switch ($business_type)
            {
                case 'b2c_section':
                    if (empty($this->input->post('weight')) || !is_numeric($this->input->post('weight'))) {
                        $error = 'Required Item Weight';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (empty($this->input->post('length')) || !is_numeric($this->input->post('length'))) {
                        $error = 'Required Item Length';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (empty($this->input->post('breadth')) || !is_numeric($this->input->post('length'))) {
                        $error = 'Required Item Breadth';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (empty($this->input->post('height')) || !is_numeric($this->input->post('length'))) {
                        $error = 'Required Item Height';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    $products = $this->input->post('products');
                    foreach ($products as $product) {
                        if (empty($product['product_qty']) || !is_numeric($product['product_qty']) || $product['product_qty'] < 1) {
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
                        } else if (!empty($product['product_tax_per']) && $product['product_price'] >= 50000) {
                            if (strlen($product['product_tax_per']) > 2) {
                                $error = 'Product Tax Rate can not accept more then 2 digits.';
                                $res = ['response' => false, 'message' => $error];
                                echo json_encode($res);
                                exit;
                            }
                        } else if (!empty($product['product_hsn']) && (!is_numeric($product['product_hsn']) || $product['product_hsn'] < 1)) {
                            $error = 'Only numeric value allowed for HSN Code';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                        $save_product[] = array(
                            'product_name' => $product['product_name'],
                            'product_qty' => $product['product_qty'],
                            'product_sku' => $product['product_sku'],
                            'product_price' => $product['product_price'],
                            'product_hsn_code' => !empty($product['product_hsn']) ? $product['product_hsn'] : '',
                            'product_tax_per' => !empty($product['product_tax_per']) ? $product['product_tax_per'] : ''
                        );
                        $order_total += $product['product_price'];
                    }
                    if ($order_total && $order_total > 49999)
                    {
                        if (empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                            $error = 'GST Details Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                    }
                    $invoice_value = 0;
                    $invoices = $this->input->post('invoice');
                    foreach ($invoices as $invoice) {
                        if ($order_total > 49999 && empty($invoice['invoice_number'])) {
                            $error = 'Invoice Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['invoice_date'])) {
                            $error = 'Invoice Date Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (!empty($invoice['ebill_number']) && strlen((string) $invoice['ebill_number']) != 12) {
                            $error = 'Please enter 12 digit valid EBN number ';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && !empty($invoice['ebill_number'])){
                            // call lib
                            $this->load->library('customer_lib');
                            $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                            if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                                $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                                echo json_encode($res);
                                exit;
                            }
                        }

                        if ($invoice['invoice_number'] && $invoice['invoice_date']) {
                            $save_invoice[] = array(
                                'invoice_number' => $invoice['invoice_number'],
                                'invoice_date' => date('Y-m-d', strtotime($invoice['invoice_date'])),
                                'invoice_value' => $order_total,
                                'ebill_number' => $invoice['ebill_number'],
                                'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                            );
                        }

                        $invoice_value += $order_total;
                    }

                    $collectibleAmount = 0;
                    if (strtolower($this->input->post('payment_method')) == 'cod') {
                        $collectibleAmount = $order_total;
                    }

                    $save_order = array(
                        'user_id' => $user_id,
                        'order_id' => $this->input->post('order_id'),
                        'order_amount' => $order_total,
                        'order_type' => 'ecom',
                        'order_payment_type' => $this->input->post('payment_method'),
                        'shipping_fname' => $this->input->post('consignee_name'),
                        'shipping_lname' => '',
                        'shipping_address' => $this->input->post('consignee_address'),
                        'shipping_phone' => $this->input->post('consignee_phone'),
                        'shipping_city' => $this->input->post('consignee_city'),
                        'shipping_state' => $this->input->post('consignee_state'),
                        'shipping_country' => 'India',
                        'shipping_zip' => $this->input->post('consignee_pincode'),
                        'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                        'package_weight' => (!empty($this->input->post('weight')) && is_numeric($this->input->post('weight')) == 1) ? $this->input->post('weight') : 500,
                        'package_length' => $this->input->post('length') ?? 10,
                        'package_height' => $this->input->post('height') ?? 10,
                        'package_breadth' => $this->input->post('breadth') ?? 10,
                        'warehouse_id' => $warehouse_id,
                        'order_date' => time(),
                        'business_type' => 'b2c',
                        'collectable_amount' => $collectibleAmount,
                        //'child_id'              => !empty($cus_id) ? $cus_id : 0,
                        'customer_id' => $cus_id,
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

                case 'b2ch':
                    $no_of_invoices = $this->input->post('no_of_invoices');
                    $order_invoice_value = $this->input->post('invoice_value');
                    $no_of_boxes = $this->input->post('no_of_boxes');

                    // courier_id
                    $save_invoice = array();
                    $product_weight = 0;
                    $product_length = 0;
                    $product_breadth = 0;
                    $product_height = 0;
                    $product_qty = 0;
                    $product_price = 0;
                    $invoice_value = 0;
                    $collectible_amount = 0;
                    $collectibleAmountOrder =0;
                    $products = $this->input->post('products');
                    foreach ($products as $product_key => $product)
                    {
                        $error = '';
                        $product['product_lbh_unit'] = 'cm';
                        $product['product_weight_unit'] = 'gram';
                        $inch_to_cm = 1;
                        $kg_to_gram = 1;
                        $product_price1=$product['product_price']*$product['product_qty'];
                        if (!empty($product['product_hsn_code']) && !is_numeric($product['product_hsn_code']))
                        {
                            $error = 'Only numeric value allowed for HSN Code';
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
                        }
                        else if (!is_numeric($product['product_weight'])) {
                            $error = 'Only numeric value allowed for Product Weight';
                        } else if (!is_numeric($product['product_qty'])) {
                            $error = 'Only numeric value allowed for No of Boxes';
                        }
                        else if($product_price1>49999 && empty($product['product_hsn_code']))
                        {
                            $error = 'Product HSN code is Required';
                            
                        }
                        else if(strtolower($this->input->post('payment_method')) == 'cod')
                        {
                            if(empty($product['collectible_amount']))
                            {
                            $error = 'Collectible Amount is Required';   
                            }
                            if (!empty($product['collectible_amount']) && !is_numeric($product['collectible_amount'])) 
                            {
                                $error = 'Only numeric value allowed for collectible amount';
                            }
                            if (($product['collectible_amount'] > $product['product_price'])) {
                                $error = 'Collectable amount should be less than or equal to box amount.';
                            }
                        }

                        if ($error) {
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        if (strtolower($product['product_lbh_unit']) == 'inch') {
                            $inch_to_cm = 2.54;
                        }

                        if (strtolower($product['product_weight_unit']) == 'kg') {
                            $kg_to_gram = 1000;
                        }

                        if (strtolower($this->input->post('payment_method')) == 'cod') {
                            if ($product['collectible_amount'] > 0) {
                                $collectibleAmount = $product['collectible_amount'];
                            } else {
                                $collectibleAmount = $product['product_price'];
                            }
                            $collectibleAmount = $collectibleAmount;
                        } else {
                            $collectibleAmount = 0;
                        }

                        $save_product[] = array(
                            'product_name' => $product['product_name'],
                            'product_qty' => $product['product_qty'],
                            'product_sku' => $product['product_name'],
                            'product_hsn_code' => $product['product_hsn_code'],
                            'product_length' => (int) ($product['product_length'] * $inch_to_cm),
                            'product_breadth' => (int) ($product['product_breadth'] * $inch_to_cm),
                            'product_height' => (int) ($product['product_height'] * $inch_to_cm),
                            'product_lbh_unit' => $product['product_lbh_unit'],
                            'product_weight' => $product['product_weight'] * $kg_to_gram,
                            'product_weight_unit' => $product['product_weight_unit'],
                            'product_price' => ($product['product_price']),
                            'product_tax_per' => ($product['product_tax_per']),
                            'collectible_amount' => $collectibleAmount,
                        );
                        // product_price
                        $product_weight += $product['product_weight'] * $kg_to_gram;
                        $product_qty += $product['product_qty'];
                        $product_price += $product['product_price'] * $product['product_qty'];
                        $collectibleAmountOrder += (!empty($product['collectible_amount'])) ? $product['collectible_amount'] : '0';
                        $order_total += $product['product_price'] * $product['product_qty'];

                        $product_length += (int) ($product['product_length'] * $inch_to_cm);
                        $product_breadth += (int) ($product['product_breadth'] * $inch_to_cm);
                        $product_height += (int) ($product['product_height'] * $inch_to_cm);
                    } //old foreach end 

                    //  add order table collectible amount
                    // $collectible_amount_order = (!empty($collectibleAmountOrder)) ? $collectibleAmountOrder : $product_price;
                    $collectible_amount_order = 0;
                    if (strtolower($this->input->post('payment_method')) == 'cod') {
                        $collectible_amount_order = (!empty($collectibleAmountOrder)) ? $collectibleAmountOrder : $product_price;
                    }

                    if ($no_of_boxes > 10 && $product_qty > 10) {
                        $error = 'Max. 10 MPS Allowed';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    if ($no_of_boxes != $product_qty) {
                        $error = 'Mismatch Total No of Boxes.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    if ($order_invoice_value < $collectible_amount) {
                        $error = 'Collectable amount should be less than or equal to order amount.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    if ($order_invoice_value && $order_invoice_value > 49999) {
                        if (empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                            $error = 'GST Details Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                    }
                    $invoice_value = 0;
                    $invoices = $this->input->post('invoice');
                    foreach ($invoices as $invoice) {
                        if ($order_total > 49999 && empty($invoice['invoice_number'])) {
                            $error = 'Invoice Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['invoice_date'])) {
                            $error = 'Invoice Date Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (!empty($invoice['ebill_number']) && strlen((string) $invoice['ebill_number']) != 12) {
                            $error = 'Please enter 12 digit valid EBN number ';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && !empty($invoice['ebill_number'])){
                            // call lib
                            $this->load->library('customer_lib');
                            $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                            if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                                $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                                echo json_encode($res);
                                exit;
                            }
                        }
                        

                        if ($invoice['invoice_number'] && $invoice['invoice_date']) {
                            $save_invoice[] = array(
                                'invoice_number' => $invoice['invoice_number'],
                                'invoice_date' => date('Y-m-d', strtotime($invoice['invoice_date'])),
                                'invoice_value' => $order_total,
                                'ebill_number' => $invoice['ebill_number'],
                                'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                            );
                        }

                        $invoice_value += $order_total;
                    }
                    if ($order_invoice_value != $invoice_value) {
                        $error = 'Mismatch Total Invoice Value.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    if ($order_invoice_value != $product_price) {
                        $error = 'Mismatch Total Invoice Value.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    $save_order = array(
                        'user_id' => $user_id,
                        'order_id' => $this->input->post('order_id'),
                        'order_type' => 'ecom',
                        'order_amount' => $order_invoice_value,
                        'order_payment_type' => $this->input->post('payment_method'),
                        'shipping_fname' => $this->input->post('consignee_name'),
                        'shipping_lname' => '',
                        'shipping_company_name' => '',
                        'shipping_address' => $this->input->post('consignee_address'),
                        'shipping_phone' => $this->input->post('consignee_phone'),
                        'shipping_email' => $this->input->post('consignee_email'),
                        'shipping_city' => $this->input->post('consignee_city'),
                        'shipping_state' => $this->input->post('consignee_state'),
                        'shipping_country' => 'India',
                        'shipping_zip' => $this->input->post('consignee_pincode'),
                        'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                        'package_weight' => $product_weight,
                        'package_length' => $product_length ?? 10,
                        'package_height' => $product_height ?? 10,
                        'package_breadth' => $product_breadth ?? 10,
                        'no_of_invoices' => $no_of_invoices,
                        'invoice_value' => $order_invoice_value,
                        'no_of_boxes' => $no_of_boxes,
                        'warehouse_id' => $warehouse_id,
                        'order_date' => time(),
                        'business_type' => 'b2c_heavy',
                        'customer_id' => $cus_id,
                        'collectable_amount' => $collectible_amount_order,
                    );

                    if (!empty($order_id)) {
                        $this->orders_lib->update($order_id, $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($order_id);
                        $this->orders_lib->deleteOrderInvoice($order_id);
                    } else {
                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    foreach ($save_product as $single_product) {

                        $qty = $single_product['product_qty'];
                        for ($i = 1; $i <= $qty; $i++) {

                            $single_product['order_id'] = $order_id;
                            $single_product['product_qty'] = 1;
                            $this->orders_lib->insertProduct($single_product);
                        }
                    }

                    foreach ($save_invoice as $single_invoice) {
                        $single_invoice['order_id'] = $order_id;
                        $single_invoice['order_type'] = 'ecom';
                        $this->orders_lib->insertInvoice($single_invoice);
                    }

                    break;

                case 'b2b_section':
                    $no_of_invoices = $this->input->post('no_of_invoices');
                    $order_invoice_value = $this->input->post('invoice_value');
                    $no_of_boxes = $this->input->post('no_of_boxes');
                    $global_weight_unit = $this->input->post('global_weight_unit');
                    $global_weight = $this->input->post('global_weight');
                    $save_invoice = array();
                    $product_weight = 0;
                    $product_qty = 0;
                    $invoice_value = 0;
                    $product_price = 0;
                    $products = $this->input->post('products');
                    $invoices = $this->input->post('invoice');
                    foreach ($products as $product_key => $product)
                    {
                        $error = '';
                        $inch_to_cm = 1;
                        $kg_to_gram = 1;
                        if (!is_numeric($product['product_hsn_code'])) {
                            $error = 'Only numeric value allowed for HSN Code';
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
                        }
                        else if (!is_numeric($product['product_qty'])) {
                            $error = 'Only numeric value allowed for No of Boxes';
                        }

                        if ($error) {
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        if (strtolower($global_weight_unit) == 'inch') {
                            $inch_to_cm = 2.54;
                        }

                        if (strtolower($global_weight_unit) == 'kg') {
                            $kg_to_gram = 1000;
                        }
                        $product_weight = ($global_weight / $no_of_boxes);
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
                            'product_weight_unit' => $global_weight_unit,
                        );
                        $product_weight += $product_weight * $kg_to_gram;
                        $product_qty += $product['product_qty'];
                        $product_price += $product['product_price'] * $product['product_qty'];
                    }

                    if ($no_of_boxes != $product_qty) {
                        $error = 'Mismatch Total No of Boxes.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    if ($order_invoice_value && $order_invoice_value > 49999) {
                        if (empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                            $error = 'GST Details Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                    }
                    $this->load->config('pricing');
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
                            } else if ($invoice['invoice_value'] > 49999 && !empty($invoice['ebill_number'])){
                                // call lib
                                $this->load->library('customer_lib');
                                $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                                // pr($ebn_response,1);
                                if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                                    $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                                    echo json_encode($res);
                                    exit;
                                }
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

                    if ($order_invoice_value != $invoice_value) {
                        $error = 'Mismatch Total Invoice Value.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    $warehouse = $this->warehouse_lib->getByID($warehouse_id);
                    $cargo_seller_save = array(
                        'user_id' => $user_id,
                        'seller_name' => $this->input->post('seller_name'),
                        'seller_company_name' => $this->input->post('seller_name'),
                        'seller_address' => $this->input->post('seller_address'),
                        'seller_phone' => $this->input->post('seller_phone'),
                        // 'seller_email'          => '',
                        'seller_city' => $this->input->post('seller_city'),
                        'seller_state' => $this->input->post('seller_state'),
                        'seller_country' => 'India',
                        'seller_pincode' => $this->input->post('seller_pincode'),
                        'seller_gst_number' => $this->input->post('seller_gst_number')
                    );

                    $save_order = array(
                        'user_id' => $user_id,
                        'order_id' => $this->input->post('order_id'),
                        'order_type' => 'cargo',
                        'order_amount' => $order_invoice_value,
                        'order_payment_type' => $this->input->post('payment_method'),
                        'shipping_fname' => $this->input->post('consignee_name'),
                        'shipping_lname' => '',
                        'shipping_company_name' => $this->input->post('consignee_company_name'),
                        'shipping_address' => $this->input->post('consignee_address'),
                        'shipping_phone' => $this->input->post('consignee_phone'),
                        'shipping_email' => $this->input->post('consignee_email'),
                        'shipping_city' => $this->input->post('consignee_city'),
                        'shipping_state' => $this->input->post('consignee_state'),
                        'shipping_country' => 'India',
                        'shipping_zip' => $this->input->post('consignee_pincode'),
                        'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                        'package_weight' => $global_weight * $kg_to_gram,
                        'no_of_invoices' => $no_of_invoices,
                        'invoice_value' => $order_invoice_value,
                        'no_of_boxes' => $no_of_boxes,
                        'warehouse_id' => $warehouse_id,
                        'order_date' => time(),
                        'business_type' => 'b2b',
                        'customer_id' => $cus_id,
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
            $res = ['response' => true, 'message' => 'Order Saved', 'id' => $order_id, 'warehouse_id' => $warehouse_id];
            $this->get_delivery_info($order_id);
            exit;
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['response' => false, 'message' => $errors];
        }

        echo json_encode($res);
    }
    //////////////////////////////////////////////  SAVE ORDER  //////////////////////////////////////////

    public function save_order()
    {

        $this->load->library('form_validation');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]'
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|max_length[100]|required'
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
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces'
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
           
        );

       // echo $this->user->login_role; die; 
        if($this->user->login_role == '1')
        {
            $config = array(
                array(
                    'field' => 'seller_gst_number',
                    'label' => 'Seller GST Number',
                    'rules' => 'trim|callback_validate_gst_number'
                ),
                array(
                    'field' => 'consignee_gst_number',
                    'label' => 'Consignee GST Number',
                    'rules' => 'trim|callback_validate_gst_number'
                ),
            );
        }
        // else
        // {
        //     $config = array(
        //         array(
        //             'field' => 'seller_gst_number',
        //             'label' => 'Seller GST Number',
        //             'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //         ),
        //         array(
        //             'field' => 'consignee_gst_number',
        //             'label' => 'Consignee GST Number',
        //             'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //         ),
        //     );
        // }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $user_id = $this->user->user_id;
            $order_id = $this->input->post('id');
            $order = $this->orders_lib->getByID($order_id);
            if ($order_id && empty($order)) {
                $res = ['response' => false, 'message' => 'Invalid order id.'];
                echo json_encode($res);
                exit;
            }

            $order_duplicate = $this->orders_lib->getByUserOrderID_orderid($user_id, $order_id);
            if (!empty($order_duplicate)) {
                $res = ['response' => false, 'message' => 'Order ID Already Exists.'];
                echo json_encode($res);
                exit;
            }

            $this->load->library('warehouse_lib');
            $warehouse_id = $this->input->post('seller_id');
            $warehouse=$this->warehouse_lib->getByID($warehouse_id);
            if ($this->input->post('is_warehouse') != 3) {
                if (empty($warehouse_id)) {
                    $warehouse_data = [
                        'user_id' => $user_id,
                        'name' => $this->input->post('seller_name'),
                        'contact_name' => $this->input->post('seller_name'),
                        'phone' => $this->input->post('seller_phone'),
                        'zip' => $this->input->post('seller_pincode'),
                        'city' => $this->input->post('seller_city'),
                        'state' => $this->input->post('seller_state'),
                        'country' => 'India',
                        'address_1' => trim($this->input->post('seller_address')),
                        'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                        'is_franchisee' => $this->input->post('is_warehouse') == 1 ? '1' : '2',
                    ];
                    $warehouse_id = $this->warehouse_lib->create($warehouse_data);
                } else {
                    $warehouse_data = [
                        'user_id' => $user_id,
                        'name' => $this->input->post('seller_name'),
                        'contact_name' => $this->input->post('seller_name'),
                        'phone' => $this->input->post('seller_phone'),
                        'zip' => $this->input->post('seller_pincode'),
                        'city' => $this->input->post('seller_city'),
                        'state' => $this->input->post('seller_state'),
                        'country' => 'India',
                        'address_1' => trim($this->input->post('seller_address')),
                        'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                        'is_franchisee' => $this->input->post('is_warehouse') == 1 ? '1' : '2',
                    ];
                    if ($this->input->post('is_warehouse') == 2) {
                        $this->warehouse_lib->update($warehouse_id, $warehouse_data);
                    }
                }
            }

            $this->load->library('Customer_lib');
            $this->load->model('customer_model');
            $existing_user = $this->customer_model->getCustomerUserByName($user_id, $this->input->post('seller_name'));
            //  $cus_id;
            if ($existing_user) {
                //match all keys with the posted data
                if (
                    strtolower($existing_user->fname == $this->input->post('seller_name')) &&
                    strtolower($existing_user->phone == $this->input->post('seller_phone')) &&
                    strtolower($existing_user->city == $this->input->post('seller_city')) &&
                    strtolower($existing_user->state == $this->input->post('seller_state')) &&
                    strtolower($existing_user->pincode == $this->input->post('seller_pincode')) &&
                    strtolower($existing_user->address == $this->input->post('seller_address'))
                )
                    $cus_id = $existing_user->id;

                if (empty($cus_id)) {
                    $customer_data = [
                        'fname' => $this->input->post('seller_name'),
                        'address' => $this->input->post('seller_address'),
                        'phone' => $this->input->post('seller_phone'),
                        'email' => '',
                        'city' => $this->input->post('seller_city'),
                        'state' => $this->input->post('seller_state'),
                        'country' => 'India',
                        'pincode' => $this->input->post('seller_pincode'),
                        'gst_number' => $this->input->post('seller_gst_number'),
                        'parent_id' => $this->user->account_id,
                        'pickup_location' => 'franchaise',
                        'is_login' => 0,
                        'status' => '1',
                        'warehouse_id' => $warehouse_id,
                        'password' => 12345,
                    ];
                    $cus_id = $this->customer_lib->create_user($customer_data);
                }
            } else {
                $customer_data = [
                    'fname' => $this->input->post('seller_name'),
                    'address' => $this->input->post('seller_address'),
                    'phone' => $this->input->post('seller_phone'),
                    'email' => '',
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'pincode' => $this->input->post('seller_pincode'),
                    'gst_number' => $this->input->post('seller_gst_number'),
                    'parent_id' => $this->user->account_id,
                    'pickup_location' => 'franchaise',
                    'is_login' => 0,
                    'status' => '1',
                    'warehouse_id' => $warehouse_id,
                    'password' => 12345,
                ];

                $cus_id = $this->customer_lib->create_user($customer_data);
            }

            $save_product = array();
            $save_invoice = array();
            $order_total = 0;

            $business_type = strtolower($this->input->post('business_type'));
            // pr($business_type); die;
            switch ($business_type) {
                case 'b2c_section':
                    if (empty($this->input->post('weight')) || !is_numeric($this->input->post('weight'))) {
                        $error = 'Required Item Weight';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (empty($this->input->post('length')) || !is_numeric($this->input->post('length'))) {
                        $error = 'Required Item Length';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (empty($this->input->post('breadth')) || !is_numeric($this->input->post('length'))) {
                        $error = 'Required Item Breadth';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    } else if (empty($this->input->post('height')) || !is_numeric($this->input->post('length'))) {
                        $error = 'Required Item Height';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    /// ebill_number
                    $products = $this->input->post('products');
                    foreach ($products as $product) {
                        if (empty($product['product_qty']) || !is_numeric($product['product_qty']) || $product['product_qty'] < 1) {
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
                        } else if (!empty($product['product_tax_per']) && $product['product_price'] >= 50000) {
                            if (strlen($product['product_tax_per']) > 2) {
                                $error = 'Product Tax Rate can not accept more then 2 digits.';
                                $res = ['response' => false, 'message' => $error];
                                echo json_encode($res);
                                exit;
                            }
                        } else if (!empty($product['product_hsn']) && (!is_numeric($product['product_hsn']) || $product['product_hsn'] < 1)) {
                            $error = 'Only numeric value allowed for HSN Code';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        $save_product[] = array(
                            'product_name' => $product['product_name'],
                            'product_qty' => $product['product_qty'],
                            'product_sku' => $product['product_sku'],
                            'product_price' => $product['product_price'],
                            'product_hsn_code' => !empty($product['product_hsn']) ? $product['product_hsn'] : '',
                            'product_tax_per' => !empty($product['product_tax_per']) ? $product['product_tax_per'] : ''
                        );

                        // $order_total += $product['product_qty'] * $product['product_price'];
                        $order_total += $product['product_price'];
                    }

                    // pr($save_product, 1);
                    if ($order_total && $order_total > 49999) {
                        if (empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                            $error = 'GST Details Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                    }

                    $invoice_value = 0;
                    $invoices = $this->input->post('invoice');
                    foreach ($invoices as $invoice) {
                        if ($order_total > 49999 && empty($invoice['invoice_number'])) {
                            $error = 'Invoice Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['invoice_date'])) {
                            $error = 'Invoice Date Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (!empty($invoice['ebill_number']) && strlen((string) $invoice['ebill_number']) != 12) {
                            $error = 'Please enter 12 digit valid EBN number ';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && !empty($invoice['ebill_number'])){
                            // call lib
                            $this->load->library('customer_lib');
                            $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                            if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                                $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                                echo json_encode($res);
                                exit;
                            }
                            $invoice['ebill_expiry_date'] =  $ebn_response->validUpto;

                        }else if ($order_total > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        if ($invoice['invoice_number'] && $invoice['invoice_date']) {
                            $save_invoice[] = array(
                                'invoice_number' => $invoice['invoice_number'],
                                'invoice_date' => date('Y-m-d', strtotime($invoice['invoice_date'])),
                                'invoice_value' => $order_total,
                                'ebill_number' => $invoice['ebill_number'],
                                'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                            );
                        }

                        $invoice_value += $order_total;
                    }
                   // pr($save_invoice); die; 
                    $collectibleAmount = 0;
                    if (strtolower($this->input->post('payment_method')) == 'cod') {
                        $collectibleAmount = $order_total;
                    }

                    $save_order = array(
                        'user_id' => $user_id,
                        'order_id' => $this->input->post('order_id'),
                        'order_amount' => $order_total,
                        'order_type' => 'ecom',
                        'order_payment_type' => $this->input->post('payment_method'),
                        'shipping_fname' => $this->input->post('consignee_name'),
                        'shipping_lname' => '',
                        'shipping_address' => $this->input->post('consignee_address'),
                        'shipping_phone' => $this->input->post('consignee_phone'),
                        'shipping_city' => $this->input->post('consignee_city'),
                        'shipping_state' => $this->input->post('consignee_state'),
                        'shipping_country' => 'India',
                        'shipping_zip' => $this->input->post('consignee_pincode'),
                        'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                        'package_weight' => (!empty($this->input->post('weight')) && is_numeric($this->input->post('weight')) == 1) ? $this->input->post('weight') : 500,
                        'package_length' => $this->input->post('length') ?? 10,
                        'package_height' => $this->input->post('height') ?? 10,
                        'package_breadth' => $this->input->post('breadth') ?? 10,
                        'warehouse_id' => $warehouse_id,
                        'order_date' => time(),
                        'business_type' => 'b2c',
                        'collectable_amount' => $collectibleAmount,
                        //'child_id'              => !empty($cus_id) ? $cus_id : 0,
                        'customer_id' => $cus_id,
                        
                    );
                    if( $this->input->post('is_warehouse')==3){
                        $save_order['order_pickup_location']='drop-off';
                    }
                    
                    if (!empty($order_id)) {
                        $this->orders_lib->update($order_id, $save_order);
                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($order_id);
                    } else {


                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    if( $this->input->post('is_warehouse')==3){
                        $warehouse_data = [
                             'user_id' => $user_id,
                             'order_id' => $order_id,
                            'hub_center_id' => $this->input->post('hub_center_id'),
                             'hub_contact_name' => $this->input->post('hub_contact_name'),
                             'hub_phone_no' => $this->input->post('hub_phone_no'),
                             'name' => $this->input->post('seller_name'),
                             'contact_name' => $this->input->post('seller_name'),
                             'phone' => $this->input->post('seller_phone'),
                             'zip' => $this->input->post('seller_pincode'),
                             'city' => $this->input->post('seller_city'),
                             'state' => $this->input->post('seller_state'),
                             'country' => 'India',
                             'address_1' => trim($this->input->post('seller_address')),
                             'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                             'is_franchisee' => $this->input->post('is_warehouse'),
                         ];
         
         
                         $warehouse_id = $this->warehouse_lib->create_drop($warehouse_data);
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

                case 'b2ch':
                    $no_of_invoices = $this->input->post('no_of_invoices');
                    $order_invoice_value = $this->input->post('invoice_value');
                    $no_of_boxes = $this->input->post('no_of_boxes');

                    // courier_id
                    $save_invoice = array();
                    $product_weight = 0;
                    $product_length = 0;
                    $product_breadth = 0;
                    $product_height = 0;
                    $product_qty = 0;
                    $product_price = 0;
                    $invoice_value = 0;
                    $collectible_amount = 0;
                    $collectibleAmountOrder = 0;

                    $products = $this->input->post('products');

                     foreach ($products as $product_key => $product) {
                        $error = '';
                        $product['product_lbh_unit'] = 'cm';
                        $product['product_weight_unit'] = 'gram';
                        $inch_to_cm = 1;
                        $kg_to_gram = 1;
                        $product_price1 = $product['product_price'] * $product['product_qty'];

                        if (!empty($product['product_hsn_code']) && !is_numeric($product['product_hsn_code'])) {
                            $error = 'Only numeric value allowed for HSN Code';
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
                        }
                        else if (!is_numeric($product['product_weight'])) {
                            $error = 'Only numeric value allowed for Product Weight';
                        } else if (!is_numeric($product['product_qty'])) {
                            $error = 'Only numeric value allowed for No of Boxes';
                        } else if ($product_price1 > 49999 && empty($product['product_hsn_code'])) {
                            $error = 'Product HSN code is Required';
                        } else if (strtolower($this->input->post('payment_method')) == 'cod') {
                            if (empty($product['collectible_amount'])) {
                                $error = 'Collectible Amount is Required';
                            }
                            if (!empty($product['collectible_amount']) && !is_numeric($product['collectible_amount'])) {
                                $error = 'Only numeric value allowed for collectible amount';
                            }
                            if (($product['collectible_amount'] > $product['product_price'])) {
                                $error = 'Collectable amount should be less than or equal to box amount.';
                            }
                        }

                        if ($error) {
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        if (strtolower($product['product_lbh_unit']) == 'inch') {
                            $inch_to_cm = 2.54;
                        }

                        if (strtolower($product['product_weight_unit']) == 'kg') {
                            $kg_to_gram = 1000;
                        }

                        if (strtolower($this->input->post('payment_method')) == 'cod') {
                            if ($product['collectible_amount'] > 0) {
                                $collectibleAmount = $product['collectible_amount'];
                            } else {
                                $collectibleAmount = $product['product_price'];
                            }
                            $collectibleAmount = $collectibleAmount;
                        } else {
                            $collectibleAmount = 0;
                        }

                        $save_product[] = array(
                            'product_name' => $product['product_name'],
                            'product_qty' => $product['product_qty'],
                            'product_sku' => $product['product_name'],
                            'product_hsn_code' => $product['product_hsn_code'],
                            'product_length' => (int) ($product['product_length'] * $inch_to_cm),
                            'product_breadth' => (int) ($product['product_breadth'] * $inch_to_cm),
                            'product_height' => (int) ($product['product_height'] * $inch_to_cm),
                            'product_lbh_unit' => $product['product_lbh_unit'],
                            'product_weight' => $product['product_weight'] * $kg_to_gram,
                            'product_weight_unit' => $product['product_weight_unit'],
                            'product_price' => ($product['product_price']),
                            'product_tax_per' => ($product['product_tax_per']),
                            'collectible_amount' => $collectibleAmount,
                        );
                        // product_price
                        $product_weight += $product['product_weight'] * $kg_to_gram;
                        $product_qty += $product['product_qty'];
                        $product_price += $product['product_price'] * $product['product_qty'];
                        $collectibleAmountOrder += (!empty($product['collectible_amount'])) ? $product['collectible_amount'] : '0';
                        $order_total += $product['product_price'] * $product['product_qty'];

                        $product_length += (int) ($product['product_length'] * $inch_to_cm);
                        $product_breadth += (int) ($product['product_breadth'] * $inch_to_cm);
                        $product_height += (int) ($product['product_height'] * $inch_to_cm);
                    } //old foreach end 
                    $collectible_amount_order = 0;
                    if (strtolower($this->input->post('payment_method')) == 'cod') {
                        $collectible_amount_order = (!empty($collectibleAmountOrder)) ? $collectibleAmountOrder : $product_price;
                    }

                    if ($no_of_boxes > 10 && $product_qty > 10) {
                        $error = 'Max. 10 MPS Allowed';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    if ($no_of_boxes != $product_qty) {
                        $error = 'Mismatch Total No of Boxes.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    if ($order_invoice_value < $collectible_amount) {
                        $error = 'Collectable amount should be less than or equal to order amount.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }



                    if ($order_invoice_value && $order_invoice_value > 49999) {
                        if (empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                            $error = 'GST Details Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                    }


                    $invoice_value = 0;
                    $invoices = $this->input->post('invoice');
                    foreach ($invoices as $invoice) {
                        if ($order_total > 49999 && empty($invoice['invoice_number'])) {
                            $error = 'Invoice Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['invoice_date'])) {
                            $error = 'Invoice Date Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_number'])) {
                            $error = 'EBN Number Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if (!empty($invoice['ebill_number']) && strlen((string) $invoice['ebill_number']) != 12) {
                            $error = 'Please enter 12 digit valid EBN number ';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && empty($invoice['ebill_expiry_date'])) {
                            $error = 'EBN Expiry Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if ($order_total > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                            $error = 'Invalid EBN Expiry Date';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        } else if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                            $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                            echo json_encode($res);
                            exit;
                        }

                        if ($invoice['invoice_number'] && $invoice['invoice_date']) {
                            $save_invoice[] = array(
                                'invoice_number' => $invoice['invoice_number'],
                                'invoice_date' => date('Y-m-d', strtotime($invoice['invoice_date'])),
                                'invoice_value' => $order_total,
                                'ebill_number' => $invoice['ebill_number'],
                                'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                            );
                        }

                        $invoice_value += $order_total;
                    }

                    if ($order_invoice_value != $invoice_value) {
                        $error = 'Mismatch Total Invoice Value.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    if ($order_invoice_value != $product_price) {
                        $error = 'Mismatch Total Invoice Value.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    $save_order = array(
                        'user_id' => $user_id,
                        'order_id' => $this->input->post('order_id'),
                        'order_type' => 'ecom',
                        'order_amount' => $order_invoice_value,
                        'order_payment_type' => $this->input->post('payment_method'),
                        'shipping_fname' => $this->input->post('consignee_name'),
                        'shipping_lname' => '',
                        'shipping_company_name' => '',
                        'shipping_address' => $this->input->post('consignee_address'),
                        'shipping_phone' => $this->input->post('consignee_phone'),
                        'shipping_email' => $this->input->post('consignee_email'),
                        'shipping_city' => $this->input->post('consignee_city'),
                        'shipping_state' => $this->input->post('consignee_state'),
                        'shipping_country' => 'India',
                        'shipping_zip' => $this->input->post('consignee_pincode'),
                        'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                        'package_weight' => $product_weight,
                        'package_length' => $product_length ?? 10,
                        'package_height' => $product_height ?? 10,
                        'package_breadth' => $product_breadth ?? 10,
                        'no_of_invoices' => $no_of_invoices,
                        'invoice_value' => $order_invoice_value,
                        'no_of_boxes' => $no_of_boxes,
                        'warehouse_id' => $warehouse_id,
                        'order_date' => time(),
                        'business_type' => 'b2c_heavy',
                        'customer_id' => $cus_id,
                        'collectable_amount' => $collectible_amount_order,
                    );

                    if (!empty($order_id)) {
                        $this->orders_lib->update($order_id, $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($order_id);
                        $this->orders_lib->deleteOrderInvoice($order_id);
                    } else {
                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    foreach ($save_product as $single_product) {

                        $qty = $single_product['product_qty'];
                        for ($i = 1; $i <= $qty; $i++) {

                            $single_product['order_id'] = $order_id;
                            $single_product['product_qty'] = 1;
                            $this->orders_lib->insertProduct($single_product);
                        }
                    }

                    foreach ($save_invoice as $single_invoice) {
                        $single_invoice['order_id'] = $order_id;
                        $single_invoice['order_type'] = 'ecom';
                        $this->orders_lib->insertInvoice($single_invoice);
                    }

                    break;

                case 'b2b_section':
                    $no_of_invoices = $this->input->post('no_of_invoices');
                    $order_invoice_value = $this->input->post('invoice_value');
                    $no_of_boxes = $this->input->post('no_of_boxes');
                    $global_weight_unit = $this->input->post('global_weight_unit');
                    $global_weight = $this->input->post('global_weight');
                    $save_invoice = array();
                    $product_weight = 0;
                    $product_qty = 0;
                    $invoice_value = 0;
                    $product_price = 0;
                    $products = $this->input->post('products');
                    $invoices = $this->input->post('invoice');
                    foreach ($products as $product_key => $product) {
                        $error = '';

                        $inch_to_cm = 1;
                        $kg_to_gram = 1;

                        if($this->user->login_role != '1')
                        {
                        if (!is_numeric($product['product_hsn_code'])) {
                            $error = 'Only numeric value allowed for HSN Code';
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
                        }
                       
                        else if (!is_numeric($product['product_qty'])) {
                            $error = 'Only numeric value allowed for No of Boxes';
                        }
                        }

                        if ($error) {
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }

                        if (strtolower($global_weight_unit) == 'inch') {
                            $inch_to_cm = 2.54;
                        }

                        if (strtolower($global_weight_unit) == 'kg') {
                            $kg_to_gram = 1000;
                        }
                        $product_weight = ($global_weight / $no_of_boxes);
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
                            //   'product_weight'        => $product['product_weight'] * $kg_to_gram,
                            'product_weight' => $product_weight * $kg_to_gram,
                            //  'product_weight_unit'   => $product['product_weight_unit'],
                            'product_weight_unit' => $global_weight_unit,
                        );
                        
                        $product_weight += $product_weight * $kg_to_gram;
                        $product_qty += $product['product_qty'];
                        if($this->user->login_role != '1')
                        {   
                            $product_price += $product['product_price'] * $product['product_qty'];
                        }
                        else
                        {
                            if(empty($product['product_price']) || empty($product['product_qty']))
                            {
                                $product_price = '0';
                            }
                            else
                            {
                                $product_price += $product['product_price'] * $product['product_qty'];
                            }
                            
                        }
                        
                    }

                    if ($no_of_boxes != $product_qty) {
                        $error = 'Mismatch Total No of Boxes.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }
                    
                    if ($order_invoice_value && $order_invoice_value > 49999) {
                        if (empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                            $error = 'GST Details Required';
                            $res = ['response' => false, 'message' => $error];
                            echo json_encode($res);
                            exit;
                        }
                    }
                    $this->load->config('pricing');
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
                            } else if ($invoice['invoice_value'] > 49999 && !empty($invoice['ebill_number'])){
                                // call lib
                                $this->load->library('customer_lib');
                                $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                                if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                                    $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                                    echo json_encode($res);
                                    exit;
                                }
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

                    if ($order_invoice_value != $invoice_value) {
                        $error = 'Mismatch Total Invoice Value.';
                        $res = ['response' => false, 'message' => $error];
                        echo json_encode($res);
                        exit;
                    }

                    $warehouse = $this->warehouse_lib->getByID($warehouse_id);
                    $cargo_seller_save = array(
                        'user_id' => $user_id,
                        'seller_name' => $this->input->post('seller_name'),
                        'seller_company_name' => $this->input->post('seller_name'),
                        'seller_address' => $this->input->post('seller_address'),
                        'seller_phone' => $this->input->post('seller_phone'),
                        // 'seller_email'          => '',
                        'seller_city' => $this->input->post('seller_city'),
                        'seller_state' => $this->input->post('seller_state'),
                        'seller_country' => 'India',
                        'seller_pincode' => $this->input->post('seller_pincode'),
                        'seller_gst_number' => $this->input->post('seller_gst_number')
                    );

                    $save_order = array(
                        'user_id' => $user_id,
                        'order_id' => $this->input->post('order_id'),
                        'order_type' => 'cargo',
                        'order_amount' => $order_invoice_value,
                        'order_payment_type' => $this->input->post('payment_method'),
                        'shipping_fname' => $this->input->post('consignee_name'),
                        'shipping_lname' => '',
                        'shipping_company_name' => $this->input->post('consignee_company_name'),
                        'shipping_address' => $this->input->post('consignee_address'),
                        'shipping_phone' => $this->input->post('consignee_phone'),
                        'shipping_email' => $this->input->post('consignee_email'),
                        'shipping_city' => $this->input->post('consignee_city'),
                        'shipping_state' => $this->input->post('consignee_state'),
                        'shipping_country' => 'India',
                        'shipping_zip' => $this->input->post('consignee_pincode'),
                        'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                        'package_weight' => $global_weight * $kg_to_gram,
                        'no_of_invoices' => $no_of_invoices,
                        'invoice_value' => $order_invoice_value,
                        'no_of_boxes' => $no_of_boxes,
                        'warehouse_id' => $warehouse_id,
                        'order_date' => time(),
                        'business_type' => 'b2b',
                        'customer_id' => $cus_id,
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
                   //  die;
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
            $res = ['response' => true, 'message' => 'Order Saved', 'id' => $order_id, 'warehouse_id' => $warehouse_id];
            $this->get_delivery_info($order_id);
            exit;
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['response' => false, 'message' => $errors];
        }

        echo json_encode($res);
    }

    public function validate_gst_number($gst_number) 
    {
        
        if (empty($gst_number)) {
            return true;
        }
        if ($gst_number === 'URP') {
            return true;
        }
        if (strlen($gst_number) === 15 && ctype_alnum($gst_number)) {
            return true;
        }
        $this->form_validation->set_message('validate_gst_number', 'The GST must be a valid 15-character alphanumeric GST number or "URP".');
        return false;
    }

    function getWarehouseByPhone()
    {
        $this->load->library('warehouse_lib');
        $this->input->post('seller_phone');
        $warehouse = $this->getUserWarehouseByKey(['phone' => $this->input->post('seller_phone'), 'active' => 1]);
        $res = ['response' => true, 'data' => $warehouse];

        echo json_encode($res);
    }

    function get_delivery_info($order_id = false)
    {
       

        if (empty($order_id) || !is_numeric($order_id)) {
            $res = ['response' => false, 'message' => 'Invalid Request'];
            echo json_encode($res);
            exit;
        }

        $order = $this->orders_lib->getByID($order_id);

        if (empty($order) || $order->user_id != $this->user->account_id) {
            $this->User_logs_model->saveLogInDB('Invalid Request_' . $order->user_id, 'Request Data (Invalid Request)', $order->user_id, 'franchise_error');
            $res = ['response' => false, 'message' => 'Invalid Request'];
            echo json_encode($res);
            exit;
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
                $res = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                echo json_encode($res);
                exit;
            }

            // Used for TAT
            if (!$this->wallet_lib->checkUserByTatStatus($order->user_id)) {
                $res = ['response' => false, 'message' => $this->wallet_lib->getMessageBillingBlockStatus()];
                echo json_encode($res);
                exit;
            }

            if (empty($warehouse) || empty($warehouse->zip)) {
                $res = ['response' => false, 'message' => 'Warehouse Details Missing'];
                echo json_encode($res);
                exit;
            } else {
                $this->load->library('franchise_pincode_lib');
                $this->load->library('admin/cargo_pincode_lib');

                $pin_code = $order->shipping_zip;
                $destination_state = $order->shipping_state;

                if ($order_type == 'cargo') {

                    if($user->is_rsc == 'yes'){
                         //Rsc_cargo_pincode_lib
                         $this->load->library('admin/rsc_cargo_pincode_lib');
                         $pickups_couriers = $this->rsc_cargo_pincode_lib->getPickupService($warehouse->zip, $order_type);
                         if (empty($pickups_couriers)) {
                             $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                             $res = ['response' => false, 'message' => 'Pickup Not Available'];
                             echo json_encode($res);
                             exit;
                         }
                    }
                    else{
                            //Cargo_pincode_lib
                            $pickups_couriers = $this->cargo_pincode_lib->getPickupService($warehouse->zip, $order_type);
                            if (empty($pickups_couriers)) {
                                $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                                $res = ['response' => false, 'message' => 'Pickup Not Available'];
                                echo json_encode($res);
                                exit;
                            }
                    }
                   

                } else if ($user->is_user_heavy == 1 && $order->business_type == 'b2c_heavy') {

                    $pickups_couriers = $this->franchise_pincode_lib->getB2chPickupService($warehouse->zip, $order_type);
                    if (empty($pickups_couriers)) {
                        $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Pickup Not Available '];
                        echo json_encode($res);
                        exit;
                    }

                } else {

                    $pickups_couriers = $this->franchise_pincode_lib->getPickupService($warehouse->zip, $order_type);
                    if (empty($pickups_couriers)) {
                        $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Pickup Not Available'];
                        echo json_encode($res);
                        exit;
                    }
                }

                //check for pickup availale

                $pickup_courier_list = array();
                foreach ($pickups_couriers as $pickups_courier) {
                    $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
                }

                $this->load->library('courier_lib');
                $user_couriers = $this->courier_lib->userAvailableFranchiseCouriers($this->user->account_id, strtolower($order_type));

                if (empty($user_couriers)) {
                    // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (user_couriers)', $user_couriers, 'franchise_error');
                    $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (user_couriers)', $user_couriers, 'franchise_error');
                    $res = ['response' => false, 'message' => 'Couriers Not Available'];
                    echo json_encode($res);
                    exit;
                }

                
                //check Destination pin code serviceblity
                if ($order_type == 'cargo') {
                    if($user->is_rsc == 'yes'){
                        $this->load->library('admin/rsc_cargo_pincode_lib');
                         $couriers = $this->rsc_cargo_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                         //pr($couriers); die;
                         if (empty($couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                            $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                            echo json_encode($res);
                            exit;
                        }
                       
                    }else
                    {
                        $couriers = $this->cargo_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));

                        if (empty($couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                            $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                            echo json_encode($res);
                            exit;
                        }
                    }

                } else if ($user->is_user_heavy == 1 && $order->business_type == 'b2c_heavy') {

                    $couriers = $this->franchise_pincode_lib->getPincodeServiceB2ch($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                    if (empty($couriers)) {

                        $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                        echo json_encode($res);
                        exit;
                    }

                } else if ($order->business_type == 'b2c') {
                    // } else {

                    $couriers = $this->franchise_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                    if (empty($couriers)) {
                        // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                        echo json_encode($res);
                        exit;
                    }

                }

                //b2c
                $cargo_charges = 0;
                if ($order_type == 'ecom' && !empty($couriers) && $order->business_type == 'b2c') {

                    $this->load->config('pricing');
                    // $cargo_pricing_plans = $this->config->item('cargo_pricing_plans');

                    //  common lib get parent and child couries types NY
                    $this->load->library('Common_types_lib');
                    $types_data = $this->common_types_lib->common_types_data($this->user->account_id, $order);

                    foreach ($couriers as $c_key => $courier) {

                        $weight = (floor($order->package_weight / $courier->weight) >= 1) ? $order->package_weight : $courier->weight;

                        $volumetric_weight = (($order->package_length * $order->package_breadth * $order->package_height) / $courier->volumetric_divisor) * 1000; //weight in grams

                        $weight = max($weight, $volumetric_weight);

                        if ($weight > 20000) {
                            $res = ['response' => false, 'message' => 'B2C courier is not available for more then 20KG.'];
                            echo json_encode($res);
                            exit;
                        }

                        // If state is andman & nicobar then only air available and service type AIR in API
                        if (strtolower($destination_state) == strtolower('ANDAMAN AND NICOBAR') || strtolower($destination_state) == strtolower('andaman and nicobar islands')) {
                            if ($couriers[$c_key]->courier_type == 'surface') {
                                unset($couriers[$c_key]);
                                continue;
                            }
                        }

                        if (($user->is_franchise == 'yes') && !array_key_exists($courier->courier_type, $types_data['type'])) {

                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }

                        if (!empty($types_data['customer']->child_pricing_plan_id)) {
                            $this->load->library('child_pricing_lib');
                            $pricing = new Child_pricing_lib();
                            $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);

                        } else {
                            $this->load->library('pricing_lib');
                            $pricing = new Pricing_lib();
                            $pricing->setFranchisePlan($user->franchise_pricing_plan); // pricing_plan
                        }
                        if($order->order_pickup_location=='drop-off'){
                            $this->load->library('warehousedrop_lib'); 
                          $warehousdata=  $this->warehousedrop_lib->getByOrderID($order_id);
                            $zip=$warehousdata->zip;
                        }else{
                           $zip=$warehouse->zip; 
                        }
                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                      //  $pricing->setOrigin($warehouse->zip);
                        $pricing->setOrigin($zip);
                        $pricing->setDestination($pin_code);
                        $pricing->setType($order->order_payment_type);
                        $pricing->setAmount($order->order_amount);
                        $pricing->setWeight($order->package_weight);
                        $pricing->setLength($order->package_length);
                        $pricing->setBreadth($order->package_breadth);
                        $pricing->setHeight($order->package_height);
                        if($order->order_pickup_location=='drop-off'){
                        $pricing->setTariff_type($order->order_pickup_location);
                        }
                        //pr($pricing,1);

                        $shipping_cost = $pricing->calculateCost();
                        //pricing changes
                     //  pr($shipping_cost,1);

                        
                        if (($user->is_franchise == 'yes') && empty($shipping_cost['total'])) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }

                        $courier->charges = '';
                        if (!empty($shipping_cost)) {
                            $courier->charges = $shipping_cost['total'];
                            $cost = $shipping_cost['total'];
                            //check user wallet balance deduct only till -100
                            $this->load->library('wallet_lib');
                            if (!$this->wallet_lib->checkUserWalletBalance($order->user_id, $cost)) {
                                $this->data['msg'] = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                                echo json_encode($this->data['msg']);
                                exit;
                            }
                        }

                        if (empty($courier->courier_id))
                            $courier->courier_id = $courier->id;
                    }
                } else if ($order_type == 'cargo' && !empty($couriers)) {
                    //calculate shipping fees
                    $this->load->library('cargo_pricing_lib');
                    //get order products
                    // $order_products = $this->orders_lib->getOrderProducts($order_id);

                    foreach ($couriers as $c_key => $courier) {
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }

                        $courier_charges = 0;
                        // foreach ($order_products as $order_product) {

                          
                        $pricing = new Cargo_pricing_lib();
                        $pricing->setPlan($user->cargo_pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrderId($order_id);
                        $pricing->setOrigin($warehouse->zip);
                        $pricing->setDestination($pin_code);
                        $pricing->setRscStatus($user->is_rsc);
                        $pricing->setType($order->order_payment_type);

                        $shipping_cost = $pricing->calculateCost();
                        if (!empty($shipping_cost)) {
                            $courier_charges += $shipping_cost['total'];
                            $cargo_charges = $shipping_cost['cargo_charges'];

                        }
                        // }

                        if (empty($courier_charges)) {
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }

                        if (!empty($shipping_cost)) {
                            $courier->charges = round($courier_charges, 2);
                            $cost = $shipping_cost['total'];
                            //check user wallet balance deduct only till -500
                            $this->load->library('wallet_lib');
                            if (!$this->wallet_lib->checkB2bUserWalletBalance($order->user_id, $cost)) {
                                $this->data['msg'] = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                                echo json_encode($this->data['msg']);
                                exit;
                            }
                        }

                       
                    }
                } else if ($order->business_type == 'b2c_heavy' && !empty($couriers) && $user->is_user_heavy == 1) {


                    $this->load->config('pricing');

                    $this->load->library('Common_types_lib');
                    $types_data = $this->common_types_lib->common_types_data($this->user->account_id, $order);

                    foreach ($couriers as $c_key => $courier) {

                        $weight = (floor($order->package_weight / $courier->weight) >= 1) ? $order->package_weight : $courier->weight;

                        $volumetric_weight = (($order->package_length * $order->package_breadth * $order->package_height) / $courier->volumetric_divisor) * 1000; //weight in grams

                        $weight = max($weight, $volumetric_weight);


                        // if ($weight > 20000) {
                        //     $res = ['response' => false, 'message' => 'B2C courier is not available for more then 20KG.'];
                        //     echo json_encode($res);
                        //     exit;
                        // }

                        // If state is andman & nicobar then only air available and service type AIR in API
                        if (strtolower($destination_state) == strtolower('ANDAMAN AND NICOBAR') || strtolower($destination_state) == strtolower('andaman and nicobar islands')) {
                            if ($couriers[$c_key]->courier_type == 'surface') {
                                unset($couriers[$c_key]);
                                continue;
                            }
                        }

                        if (($user->is_franchise == 'yes') && !array_key_exists($courier->courier_type, $types_data['type'])) {

                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {

                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }
                        $products = $this->orders_lib->getOrderProducts($order_id);

                        // pr($products,1);

                        $this->load->library('Pricing_b2ch_lib');
                        $pricing = new Pricing_b2ch_lib();
                        $pricing->setFranchisePlan($user->b2ch_pricing_plan); // pricing_plan
                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($warehouse->zip);
                        $pricing->setDestination($pin_code);
                        $pricing->setType($order->order_payment_type);
             
                        $shipping_cost['total'] = 0;
                        foreach($products as $product) {
                            // $pricing->setAmount($order->order_amount);
                            // $pricing->setWeight($order->package_weight);
                            // $pricing->setLength($order->package_length);
                            // $pricing->setBreadth($order->package_breadth);
                            // $pricing->setHeight($order->package_height);

                            $pricing->setAmount($product->product_price);
                            $pricing->setWeight($product->product_weight);
                            $pricing->setLength($product->product_length);
                            $pricing->setBreadth($product->product_breadth);
                            $pricing->setHeight($product->product_height);

                            $pricing_cost = $pricing->calculateCost();

                            $shipping_cost['total'] = $shipping_cost['total'] + $pricing_cost['total'];
                        }

                   
                        if (($user->is_franchise == 'yes') && empty($shipping_cost['total'])) {

                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }

                        $courier->charges = '';
                        if (!empty($shipping_cost)) {
                            $courier->charges = $shipping_cost['total'];
                            $cost = $shipping_cost['total'];
                            //check user wallet balance deduct only till -100
                            $this->load->library('wallet_lib');
                            if (!$this->wallet_lib->checkUserWalletBalance($order->user_id, $cost)) {
                                $this->data['msg'] = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                                echo json_encode($this->data['msg']);
                                exit;
                            }
                        }

                        if (empty($courier->courier_id))
                            $courier->courier_id = $courier->id;
                    }
                }

                //  pr($couriers,1);  // courier_order_type
                if (empty($couriers)) {
                    // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers after pricing)', $couriers, 'franchise_error');
                    $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers after pricing)', $couriers, 'franchise_error');
                    $res = ['response' => false, 'message' => 'Couriers Not Available'];
                    echo json_encode($res);
                    exit;
                }

                array_multisort(array_column($couriers, 'charges'), SORT_ASC, $couriers);

                $couriers = apply_filters('order_ship.available_couriers', $couriers, $this->user->account_id);

                foreach ($couriers as $key => $courier) {

                    if (isset($couriers[$key]->id) && $couriers[$key]->id == 'autoship') {

                        unset($couriers[$key]);
                    }

                }
                // condition to send only one courier in data (used by 13-Dec-2021)

                $res = ['response' => true, 'data' => $couriers, 'cargo_charges' => $cargo_charges, 'order_id' => $order_id, 'warehouse_id' => $order->warehouse_id];


                echo json_encode($res);
                exit;
            }
        }
    }

    public function form2()
    {
        $this->layout('orders/step2new');
    }

    function ship()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required|min_length[1]|max_length[20]|numeric'
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|min_length[1]|max_length[20]|numeric'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $order_id = $this->input->post('order_id');
            $courier_id = $this->input->post('courier_id');
            $order = $this->orders_lib->getByID($order_id);
            $this->load->library('courier_lib');
            $courier = $this->courier_lib->getByID($courier_id);
            if (empty($order) || empty($courier) || ($order->user_id != $this->user->account_id) || empty($order->warehouse_id)) {
                $res = ['response' => false, 'message' => 'Invalid Request'];
                echo json_encode($res);
                exit;
            } elseif ($order->fulfillment_status != 'new') {
                $this->user_logs_model->saveLogInDB('Order is already_' . $order->fulfillment_status, 'Request Data(User Id_' . $order->user_id . ')', 'error_Order_booked');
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

                    // pr($order,1);
                    if (empty($order)) {
                        $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                        $res = ['response' => false, 'message' => 'Order not found'];
                        echo json_encode($res);
                        exit;
                    }

                    // $this->load->library('consigner_details_lib');
                    // $consigner = $this->consigner_details_lib->getConsignerByOrderId($order_id, $order->user_id);
                    // if (empty($consigner)) {
                    //     $res=['response'=>false, 'message'=>'Consigner details not found'];
                    //     echo json_encode($res);exit;
                    // }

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

                    if ($order->order_type == 'cargo') {
                        $shipment_ids = $this->shipping_lib->getShipmentIDsByOrderID($order_id);
                        if (!empty($shipment_ids)) {
                            $shipment_ids = explode(',', $shipment_ids->ids);
                            $shipments = $this->shipping_lib->getByIDBulk($shipment_ids);
                            if (empty($shipments)) {
                                $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                                $res = ['response' => false, 'message' => 'Order not booked'];
                                echo json_encode($res);
                                exit;
                            }

                            $shipment = $shipments[count($shipments) - 1];

                            $shipment_id = $shipment->id;

                            // update orders - add courier id in table
                            $this->orders_lib->update($order_id, array('courier_id' => $courier_id, 'shipment_id' => $shipment_id));
                        } else {
                            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                            $res = ['response' => false, 'message' => 'Order not booked'];
                            echo json_encode($res);
                            exit;
                        }
                    } else {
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
                    }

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
                    // echo "---testsss--"; 
                    $res = ['response' => true, 'message' => 'booked', 'shipping_id' => $shipment_id, 'shipment' => $shipment];
                    echo json_encode($res);
                    exit;
                }
            }
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['response' => false, 'message' => $errors];
            echo json_encode($res);
            exit;
        }
    }

    public function get_order_summary()
    {
        $data['order'] = (object) $this->input->post();
        echo $this->load->view('orders/order_summary', $data, true);
    }

    function updateChargesFranchisee()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'gs_shipping_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'gs_shipping_charges',
                'label' => 'Updated Fees',
                'rules' => 'trim|required|numeric|min_length[1]|max_length[10]'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $shipment_id = $this->input->post('gs_shipping_id');

            $updated_charges = $this->input->post('gs_shipping_charges');

            $this->load->library('shipping_lib');
            $shipment = $this->shipping_lib->getByID($shipment_id);

            if (empty($shipment) || $shipment->user_id != $this->user->account_id) {
                $res = ['response' => false, 'message' => 'Invalid Request'];
                echo json_encode($res);
                exit;
            }

            $this->load->config('pricing');

            $courier_type = !empty($shipment->courier_mode) ? $shipment->courier_mode : 'surface';
            if (empty($shipment->updated_charges)) {
                $mrp_markup = $this->config->item('mrp_markup');

                $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                $flat_percentage = ($shipment->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                $min_charges = $shipment->total_fees;
                $max_charges = ($shipment->total_fees) ? round(($shipment->total_fees * $flat_percentage) / 100, 2) : $shipment->total_fees;

                if (($min_charges > $updated_charges) || ($max_charges < $updated_charges)) {
                    $res = ['response' => false, 'message' => "Please enter charges between $min_charges and $max_charges"];
                    echo json_encode($res);
                    exit;
                } else {
                    $update = array(
                        'updated_charges' => $updated_charges
                    );

                    if (!empty($shipment->awb_number)) {
                        $this->shipping_lib->updateByParentAWBNo($shipment->awb_number, $update);
                    } else {
                        $this->shipping_lib->update($shipment_id, $update);
                    }
                }
            }

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($shipment->user_id);

            if (!empty($shipment_id)) {

                if($shipment->business_type == 'b2c_heavy'){
                    $inovice_type = 'b2ch';
                }else{
                    $inovice_type = 'b2c';
                }

                $pdf = $this->shipping_lib->autoInvoice([$shipment_id], $user->label_format,$shipment->user_id, $inovice_type);
                $res = ['response' => true, 'message' => 'success', 'pdf' => $pdf, 'order_type' => $shipment->order_type, 'business_type' => $shipment->business_type];
                echo json_encode($res);
                exit;
            } else {
                $res = ['response' => false, 'message' => 'Please select Shipments first'];
                echo json_encode($res);
                exit;
            }
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['response' => false, 'message' => $errors];
            echo json_encode($res);
            exit;
        }
    }

    function file_check()
    {
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (isset($_FILES['importFile']['name']) && $_FILES['importFile']['name'] != "") {
            $mime = get_mime_by_extension($_FILES['importFile']['name']);
            $fileAr = explode('.', $_FILES['importFile']['name']);
            $ext = end($fileAr);
            if (($ext == 'csv') && in_array($mime, $allowed_mime_types)) {
                return true;
            } else {
                $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');
                return false;
            }
        } else {
            $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');
            return false;
        }
    }

    public function import()
    {
        $save_invoice = [];
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );
        $collectable_err = $order_error = $warehouse_error = [];
        $invoice_num_err = $invoice_date_err = $invoice_ebn_err = $invoice_ebn_expiry_err = [];
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
                // Load CSV reader library
                $this->load->library('csvreader');
                // Parse data from CSV file
                $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('orders/all', true);
                }
                // foreach ($csvData as $row_key => $row) {
                //     if (!$this->validate_upload_data($row)) {
                //         $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                //         // redirect('orders/all', true);
                //     }
                // }

                foreach ($csvData as $row_key_2 => $row2) {

                    if (!$this->validate_upload_data($row2)) {
                        $order_id_validate = [];
                        $order_id_validate[] = $row_key_2 + 1;
                        continue;
                    }

                    $order_id = false;
                    $payment_type = strtolower($row2['Payment Type']);
                    if ($payment_type == 'cod') {
                        $payment_type = 'COD';
                    } else {
                        $payment_type = 'prepaid';
                    }

                    $products = array();
                    $order_total = 0;
                    // $order_new = $this->orders_lib->getByID($row2['Order ID']);
                    // if($row2['Order ID'] && empty($order_new)) {
                    //     $order_error[] =$row2['Order ID'];
                    //     continue;
                    // }

                    //Insert Warehouse
                    $this->load->library('warehouse_lib');
                    if (strtolower($row2['Pickup From']) == 'franchise') {
                        $is_exist = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);

                        if (empty($is_exist)) {
                            $warehouse_error[] = $row2['Order ID'];
                            continue;
                        }
                        $warehouse_id = $is_exist->id;
                    }

                    if ($payment_type == 'prepaid' && $row2['COD Collectable Amount'] > 0) {
                        $collectable_err[] = 'Collectable amount should be zero in case of prepaid';
                        continue;
                    }

                    $this->load->library('customer_lib');
                    $cus_data = $this->customer_lib->getByMobile($row2['Consigner Phone']);
                    if (strtolower($row2['Pickup From']) == 'consigner') {

                        $warehouse_data = [
                            'user_id' => $this->user->account_id,
                            'name' => $row2['Consigner Name'],
                            'contact_name' => $row2['Consigner Name'],
                            'phone' => $row2['Consigner Phone'],
                            'zip' => $row2['Consigner Pincode'],
                            'city' => $row2['Consigner City'],
                            'state' => $row2['Consigner State'],
                            'country' => 'India',
                            'address_1' => trim($row2['Consigner Address']),
                            'gst_number' => $row2['Consigner GST'],
                            'is_franchisee' => '2',
                            'is_default' => '0',
                        ];

                        // $user_warehouse = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);
                        // if (empty($user_warehouse)) {
                        //     $warehouse_data['is_default'] = '1';
                        // }
                        if (empty($cus_data)) {
                            $warehouse_id = $this->warehouse_lib->create($warehouse_data);
                        } else {
                            $warehouse_id = $cus_data->warehouse_id;
                        }
                    }
                    //Insert WareHouse

                    //Customer
                    if (empty($cus_data)) {
                        $customer_data = [
                            'fname' => $row2['Consigner Name'],
                            'phone' => $row2['Consigner Phone'],
                            'pincode' => $row2['Consigner Pincode'],
                            'city' => $row2['Consigner City'],
                            'state' => $row2['Consigner State'],
                            'country' => 'India',
                            'address' => trim($row2['Consigner Address']),
                            'gst_number' => $row2['Consigner GST'],
                            'email' => '',
                            'parent_id' => $this->user->account_id,
                            'pickup_location' => 'franchaise',
                            'is_login' => 0,
                            'status' => '1',
                            'warehouse_id' => $warehouse_id,
                            'password' => 12345,
                        ];
                        $cus_id = $this->customer_lib->create_user($customer_data);
                    } else {
                        $cus_id = $cus_data->id;
                    }
                    //Customer

                    for ($i = 1; $i <= 3; $i++) {
                        if (!empty($row2["Product({$i})"])) {
                            $products[] = array(
                                'product_name' => $row2["Product({$i})"],
                                'product_sku' => $row2["SKU({$i})"],
                                'product_qty' => $row2["Quantity({$i})"],
                                'product_price' => $row2["Total Price({$i})"],
                                'product_hsn_code' => $row2["HSN({$i})"] ?? '',
                            );
                            $order_total += $row2["Total Price({$i})"];
                            // $order_total += $row2["Quantity({$i})"] * $row2["Total Price({$i})"];

                        }
                    }

                  

                    $collectibleAmount = 0;
                    if (strtolower($payment_type) == 'cod') {
                        $collectibleAmount = $order_total;
                    }

                    $save_order = array(
                        'user_id' => $this->user->account_id,
                        'order_id' => $row2['Order ID'],
                        'order_date' => time(),
                        'order_amount' => $order_total,
                        'order_payment_type' => $payment_type,
                        'shipping_fname' => $row2['Consignee Name'],
                        'shipping_address' => $row2['Consignee Address'],
                        'shipping_phone' => $row2['Consignee Phone'],
                        'shipping_city' => $row2['Consignee City'],
                        'shipping_state' => $row2['Consignee State'],
                        'shipping_country' => 'India',
                        'shipping_zip' => $row2['Consignee Pincode'],
                        'package_weight' => (floor($row2['Weight(gm)'] / 500) >= 1) ? $row2['Weight(gm)'] : 500,
                        'package_length' => $row2['Length(cm)'],
                        'package_height' => $row2['Height(cm)'],
                        'package_breadth' => $row2['Breadth(cm)'],
                        'courier_mode' => strtolower($row2['Courier Mode']),
                        'warehouse_id' => $warehouse_id,
                        'customer_id' => $cus_id,
                        'collectable_amount' => !empty($row2['COD Collectable Amount']) ? $row2['COD Collectable Amount'] : $collectibleAmount,

                    );

                    if (!empty($row2['ID'])) {
                        $order = $this->orders_lib->getByID($row2['ID']);

                        if (empty($order) || $order->user_id != $this->user->account_id || $order->fulfillment_status != 'new')
                            continue;

                        $save_order['order_date'] = $order->order_date;

                        $this->orders_lib->update($row2['ID'], $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($row2['ID']);
                        $order_id = $row2['ID'];
                    } else {

                        $order_id_total = $row2['Order ID'];
                        $order_total_data = $this->orders_lib->getByUserOrderID_orderid($this->user->account_id, $order_id_total);

                        if (!empty($order_total_data)) {
                            $order_id_row = [];
                            $order_id_row[] = $row2['Order ID'];
                            continue;
                        }
                        //insert the product and get the order ID
                        $invoice_value = 0;
                        if ($order_total > 49999 && empty($row2['Invoice Number'])) {
                            $invoice_num_err[] = 'This ' . $row2["Order ID"] . ' Invoice Number Required';
                            continue;
                        } else if ($order_total > 49999 && empty($row2['Invoice Date'])) {
                            $invoice_date_err[] = 'This ' . $row2["Order ID"] . ' Invoice Date Required';
                            continue;
                        } else if ($order_total > 49999 && empty($row2['EBN Number'])) {
                            $invoice_ebn_err[] = 'This ' . $row2["Order ID"] . ' EBN Number Required';
                            continue;
                        } else if ($order_total > 49999 && empty($row2['EBN Expiry'])) {
                            $invoice_ebn_expiry_err[] = 'This ' . $row2["Order ID"] . ' EBN Expiry Number Required';
                            continue;
                        }

                        
                        if ($row2['Invoice Number'] && $row2['Invoice Date']) {
                            $save_invoice = array(
                                'invoice_number' => $row2['Invoice Number'],
                                'invoice_date' => date('Y-m-d', strtotime($row2['Invoice Date'])),
                                'invoice_value' => $order_total,
                                'ebill_number' => $row2['EBN Number'],
                                'ebill_expiry_date' => !empty($row2['EBN Expiry']) ? date('Y-m-d', strtotime($row2['EBN Expiry'])) : ''
                            );
                           
                        }

                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    foreach ($products as $product) {
                        $product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($product);
                    }
                    if ($save_invoice) {
                        $save_invoice['order_id'] = $order_id;
                        $save_invoice['order_type'] = 'ecom';
                        $this->orders_lib->insertInvoice($save_invoice);
                    }

                    $this->load->library('consigner_details_lib');
                    $consigner_details = $this->consigner_details_lib->getConsignerByOrderId($order_id, $this->user->account_id);

                    $consigner_details_data = [
                        'order_id' => $order_id,
                        'user_id' => $this->user->account_id,
                        'consigner_name' => $row2['Consignee Name'],
                        'consigner_address' => $row2['Consignee Address'],
                        'consigner_phone' => $row2['Consignee Phone'],
                        'consigner_city' => $row2['Consignee City'],
                        'consigner_state' => $row2['Consignee State'],
                        'consigner_country' => 'India',
                        'consigner_pincode' => $row2['Consignee Pincode'],
                        'consigner_gst_number' => $row2['Consignee GST']
                    ];

                    if (empty($consigner_details)) {
                        $this->consigner_details_lib->create($consigner_details_data);
                    } else {
                        $this->consigner_details_lib->update($consigner_details->id, $consigner_details_data);
                    }
                }


                if (count($warehouse_error) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($warehouse_error)) . '</b>  these Order Ids franchise warehouse not found.');
                }
                if (count($order_error) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($order_error)) . '</b>  these Order Ids are invalid.');
                }
                if (count($invoice_num_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_num_err)) . '</b>  these Order Ids invoice number required.');
                }
                if (count($invoice_date_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_date_err)) . '</b>  these Order Ids invoice date required.');
                }
                if (count($invoice_ebn_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_ebn_err)) . '</b>  these Order Ids EBN number required.');
                }
                if (count($invoice_ebn_expiry_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_ebn_expiry_err)) . '</b>  these Order Ids EBN Expiry required.');
                }
                if (!empty($order_id_row) && count($order_id_row) > 0) {
                    $this->session->set_flashdata('error', '<b> This Order Ids ' . implode(',', array_unique($order_id_row)) . '  Already Exists.');
                }
                if (!empty($order_id_validate) && count($order_id_validate) > 0) {
                    $this->session->set_flashdata('error', '<b> The row no. ' . implode(',', array_unique($order_id_validate)) . '   is not contains valid order ids');
                }
                if (count($collectable_err) > 0) {
                    $this->session->set_flashdata('error', 'collectable amount should be zero in case of prepaid.');
                } else {
                    $this->session->set_flashdata('success', 'Import Successfull');
                }
                // die();
                redirect('orders/all', true);
            }
        } else {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('orders/all', true);
        }
    }

    public function import_new()
    {

        $save_invoice = [];
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );
        $collectable_err = $order_error = $warehouse_error = $consigner_id = [];
        $invoice_num_err = $invoice_date_err = $invoice_ebn_err = $invoice_ebn_expiry_err = [];
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
                $this->load->library('csvreader');
                $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('orders/all', true);
                }
                foreach ($csvData as $row_key_2 => $row2) {

                    $order_id = false;
                    $payment_type = strtolower($row2['Payment Type']);
                    if ($payment_type == 'cod') {
                        $payment_type = 'COD';
                    } else {
                        $payment_type = 'prepaid';
                    }

                    $products = array();
                    $order_total = 0;

                    $this->load->library('warehouse_lib');
                    if ((strtolower($row2['Pickup From']) == 'franchise') || (strtolower($row2['Pickup From']) == 'drop-off')) {
                    //if (strtolower($row2['Pickup From']) == 'franchise') {
                        $is_exist = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);

                        if (empty($is_exist)) {
                            $warehouse_error[] = $row2['Order ID'];
                            continue;
                        }
                        $warehouse_id = $is_exist->id;
                    }
                    $this->load->library('customer_lib');
                    $cus_data = $this->customer_lib->getByUser($row2['Consigner Id']);


                    if (empty($cus_data)) {
                        $consigner_id[] = $row2['Order ID'];
                        continue;
                    }
                    if (strtolower($row2['Pickup From']) == 'consigner') {


                        $warehouse_id = $cus_data->warehouse_id;

                    }

                    if ($payment_type == 'prepaid' && $row2['COD Collectable Amount'] > 0) {
                        $collectable_err[] = ' collectable amount should be zero in case of prepaid';
                        continue;
                    }

                    $cus_id = $cus_data->id;


                    for ($i = 1; $i <= 3; $i++) {
                        if (!empty($row2["Product({$i})"])) {
                            $products[] = array(
                                'product_name' => $row2["Product({$i})"],
                                'product_sku' => $row2["SKU({$i})"],
                                'product_qty' => $row2["Quantity({$i})"],
                                'product_price' => $row2["Total Price({$i})"],
                                'product_hsn_code' => $row2["HSN({$i})"] ?? '',
                                'product_tax_per' => $row2["Product Tax Rate({$i})"] ?? '',
                            );
                            // $order_total += $row2["Quantity({$i})"] * $row2["Price({$i})"];
                            $order_total += $row2["Total Price({$i})"];
                        }
                    }


                    $collectibleAmount = 0;
                    if (strtolower($payment_type) == 'cod') {
                        $collectibleAmount = $order_total;
                    }

                    

                    $save_order = array(
                        'user_id' => $this->user->account_id,
                        'order_id' => $row2['Order ID'],
                        'order_date' => time(),
                        'order_amount' => $order_total,
                        'order_payment_type' => $payment_type,
                        'shipping_fname' => $row2['Consignee Name'],
                        'shipping_address' => $row2['Consignee Address'],
                        'shipping_phone' => $row2['Consignee Phone'],
                        'shipping_city' => $row2['Consignee City'],
                        'shipping_state' => $row2['Consignee State'],
                        'shipping_country' => 'India',
                        'shipping_zip' => $row2['Consignee Pincode'],
                        'shipping_gst_number' => (!empty($row2['Consignee GST'])) ? $row2['Consignee GST'] : '',
                        'package_weight' => (floor($row2['Weight(gm)'] / 500) >= 1) ? $row2['Weight(gm)'] : 500,
                        'package_length' => $row2['Length(cm)'],
                        'package_height' => $row2['Height(cm)'],
                        'package_breadth' => $row2['Breadth(cm)'],
                        'courier_mode' => strtolower($row2['Courier Mode']),
                        'warehouse_id' => $warehouse_id,
                        'customer_id' => $cus_id,
                        'awb_numbers' => !empty($row2['Awb Number']) ? $row2['Awb Number'] : '',
                        //// add bulk upload csv with awb number
                        'collectable_amount' => !empty($row2['COD Collectable Amount']) ? $row2['COD Collectable Amount'] : $collectibleAmount,
                        'business_type' => 'b2c'

                    );
                    if (strtolower($row2['Pickup From']) == 'drop-off') {
                    $save_order['order_pickup_location'] = 'drop-off';
                     }
                     else{
                        $save_order['order_pickup_location'] = '';
                     }

                    if (!empty($row2['ID'])) {
                        $order = $this->orders_lib->getByID($row2['ID']);

                        if (empty($order) || $order->user_id != $this->user->account_id || $order->fulfillment_status != 'new')
                            continue;

                        $save_order['order_date'] = $order->order_date;

                        $this->orders_lib->update($row2['ID'], $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($row2['ID']);
                        $order_id = $row2['ID'];
                    } else {

                        $order_id_total = $row2['Order ID'];
                        $order_total_data = $this->orders_lib->getByUserOrderID_orderid($this->user->account_id, $order_id_total);

                        if (!empty($order_total_data)) {
                            $order_id_row = [];
                            $order_id_row[] = $row2['Order ID'];
                            continue;
                        }

                        $invoice_value = 0;
                        if ($order_total > 49999 && empty($row2['Invoice Number'])) {
                            $invoice_num_err[] = 'This ' . $row2["Order ID"] . ' Invoice Number Required';
                            continue;
                        } else if ($order_total > 49999 && empty($row2['Invoice Date'])) {
                            $invoice_date_err[] = 'This ' . $row2["Order ID"] . ' Invoice Date Required';
                            continue;
                        } else if ($order_total > 49999 && empty($row2['EBN Number'])) {
                            $invoice_ebn_err[] = 'This ' . $row2["Order ID"] . ' EBN Number Required';
                            continue;
                        } else if ($order_total > 49999 && empty($row2['EBN Expiry'])) {
                            $invoice_ebn_expiry_err[] = 'This ' . $row2["Order ID"] . ' EBN Expiry Number Required';
                            continue;
                        }

                       
                        if ($row2['Invoice Number'] && $row2['Invoice Date']) {
                            $save_invoice = array(
                                'invoice_number' => $row2['Invoice Number'],
                                'invoice_date' => date('Y-m-d', strtotime($row2['Invoice Date'])),
                                'invoice_value' => $order_total,
                                'ebill_number' => $row2['EBN Number'],
                                'ebill_expiry_date' => !empty($row2['EBN Expiry']) ? date('Y-m-d', strtotime($row2['EBN Expiry'])) : ''
                            );
                           
                        }
                      
                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    foreach ($products as $product) {
                        $product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($product);
                    }
                   
                    if ($save_invoice) {
                        $save_invoice['order_id'] = $order_id;
                        $save_invoice['order_type'] = 'ecom';
                       
                        $this->orders_lib->insertInvoice($save_invoice);
                    }

                    $this->load->library('consigner_details_lib');
                    $consigner_details = $this->consigner_details_lib->getConsignerByOrderId($order_id, $this->user->account_id);

                    $consigner_details_data = [
                        'order_id' => $order_id,
                        'user_id' => $this->user->account_id,
                        'consigner_name' => $row2['Consignee Name'],
                        'consigner_address' => $row2['Consignee Address'],
                        'consigner_phone' => $row2['Consignee Phone'],
                        'consigner_city' => $row2['Consignee City'],
                        'consigner_state' => $row2['Consignee State'],
                        'consigner_country' => 'India',
                        'consigner_pincode' => $row2['Consignee Pincode'],
                        'consigner_gst_number' => $row2['Consignee GST']
                    ];

                    if (empty($consigner_details)) {
                        $this->consigner_details_lib->create($consigner_details_data);
                    } else {
                        $this->consigner_details_lib->update($consigner_details->id, $consigner_details_data);
                    }
                }


                if (count($warehouse_error) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($warehouse_error)) . '</b>  these Order Ids franchise warehouse not found.');
                }
                if (count($consigner_id) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($consigner_id)) . '</b>  these Order Ids franchise Consignor Id not found.');
                }
                if (count($order_error) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($order_error)) . '</b>  these Order Ids are invalid.');
                }
                if (count($invoice_num_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_num_err)) . '</b>  these Order Ids invoice number required.');
                }
                if (count($invoice_date_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_date_err)) . '</b>  these Order Ids invoice date required.');
                }
                if (count($invoice_ebn_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_ebn_err)) . '</b>  these Order Ids EBN number required.');
                }
                if (count($invoice_ebn_expiry_err) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_ebn_expiry_err)) . '</b>  these Order Ids EBN Expiry required.');
                }
                if (!empty($order_id_row) && count($order_id_row) > 0) {
                    $this->session->set_flashdata('error', '<b> This Order Ids ' . implode(',', array_unique($order_id_row)) . '  Already Exists.');
                }
                if (!empty($order_id_validate) && count($order_id_validate) > 0) {
                    $this->session->set_flashdata('error', '<b> The row no. ' . implode(',', array_unique($order_id_validate)) . '   is not contains valid order ids');
                }
                if (count($collectable_err) > 0) {
                    $this->session->set_flashdata('error', 'collectable amount should be zero in case of prepaid.');

                } else {
                    $this->session->set_flashdata('success', 'Import Successfull.');
                }
                // die();
                redirect('orders/all', true);
            }
        } else {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('orders/all', true);
        }
    }




    private function validate_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        // $this->form_validation->set_message('regex_match', 'The Order ID field must be minimum 1 Number and 1 Alphanumeric character.');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Order ID',
                'label' => 'Order ID',
                'rules' => 'trim|required',
                'rules' => 'trim|required|alpha_numeric|min_length[5]|max_length[20]',
            ),
            array(
                'field' => 'Payment Type',
                'label' => 'Payment Type',
                'rules' => 'trim|required|in_list[prepaid,COD,Prepaid,cod]',
            ),
            array(
                'field' => 'Pickup From',
                'label' => 'Pickup From',
                'rules' => 'trim|required|in_list[Franchise,Consigner]',
            ),
            array(
                'field' => 'Consigner Name',
                'label' => 'Consignor Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consigner Phone',
                'label' => 'Consignor Phone',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consignee Name',
                'label' => 'Consignee Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consignee Address',
                'label' => 'Consignee Address',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consignee Phone',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]',
            ),
            array(
                'field' => 'Consignee City',
                'label' => 'Consignee City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consignee State',
                'label' => 'Consignee State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consignee Pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'Weight(gm)',
                'label' => 'Weight(gm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Length(cm)',
                'label' => 'Length(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Height(cm)',
                'label' => 'Height(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Breadth(cm)',
                'label' => 'Breadth(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Product(1)',
                'label' => 'Product(1)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'SKU(1)',
                'label' => 'SKU(1)',
                'rules' => 'trim',
            ),
            array(
                'field' => 'HSN(1)',
                'label' => 'HSN(1)',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Price(1)',
                'label' => 'Price(1)',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'Quantity(1)',
                'label' => 'Quanitity(1)',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'Courier Mode',
                'label' => 'Courier Mode',
                'rules' => 'trim|required|in_list[Surface,Air]',
            ),
            array(
                'field' => 'Invoice Number',
                'label' => 'Invoice Number',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Invoice Date',
                'label' => 'Invoice Date',
                'rules' => 'trim',
            ),
            array(
                'field' => 'EBN Number',
                'label' => 'EBN Number',
                'rules' => 'trim',
            ),
            array(
                'field' => 'EBN Expiry',
                'label' => 'EBN Expiry',
                'rules' => 'trim',
            )
        );

        if ($data["Pickup From"] != "Franchise") {
            $config[] = array(
                'field' => 'Consigner Address',
                'label' => 'Consignor Address',
                'rules' => 'trim|required',
            );
            $config[] = array(
                'field' => 'Consigner City',
                'label' => 'Consignor City',
                'rules' => 'trim|required',
            );
            $config[] = array(
                'field' => 'Consigner State',
                'label' => 'Consignor State',
                'rules' => 'trim|required',
            );
            $config[] = array(
                'field' => 'Consigner Pincode',
                'label' => 'Consignor Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            );
        }

        if($this->user->login_role == '1')
        {
            $config = array(
                array(
                    'field' => 'seller_gst_number',
                    'label' => 'Seller GST Number',
                    'rules' => 'trim|callback_validate_gst_number'
                ),
                array(
                    'field' => 'consignee_gst_number',
                    'label' => 'Consignee GST Number',
                    'rules' => 'trim|callback_validate_gst_number'
                ),
            );
        }
        // else
        // {
        //     $config = array(
        //         array(
        //             'field' => 'seller_gst_number',
        //             'label' => 'Seller GST Number',
        //             'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //         ),
        //         array(
        //             'field' => 'consignee_gst_number',
        //             'label' => 'Consignee GST Number',
        //             'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //         ),
        //     );
        // }

        for ($i = 2; $i <= 3; $i++) {
            if (!empty($data["Product({$i})"]) || !empty($data["SKU({$i})"]) || !empty($data["Price({$i})"]) || !empty($data["Quanitity({$i})"])) {
                $config[] = array(
                    'field' => "Product({$i})",
                    'label' => "Product({$i})",
                    'rules' => 'trim|required',
                );
                $config[] = array(
                    'field' => "SKU({$i})",
                    'label' => "SKU({$i})",
                    'rules' => 'trim',
                );
                $config[] = array(
                    'field' => 'HSN({$i})',
                    'label' => 'HSN({$i})',
                    'rules' => 'trim',
                );
                $config[] = array(
                    'field' => "Price({$i})",
                    'label' => "Price({$i})",
                    'rules' => 'trim|required|numeric',
                );
                $config[] = array(
                    'field' => "Quantity({$i})",
                    'label' => "Quanitity({$i})",
                    'rules' => 'trim|required|numeric',
                );
            }
        }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }

    public function ship_order($order_id)
    {
        if (empty($order_id) || !is_numeric($order_id)) {
            $res = ['response' => false, 'message' => 'Invalid Request'];
            echo json_encode($res);
            exit;
        }
     
        $order = $this->orders_lib->getByID($order_id);
        $order_products = $this->orders_lib->getOrderProductsGrouped($order_id);
      
        $order->order_products_grouped = $order_products->product_name;
        $order->order_sku_grouped = $order_products->product_sku;
        $ebn_id = $this->orders_lib->getOrderInvoice($order->id);
        $cargo_ebn_id =  $ebn_id[0]->id;
         //  ebn validation    
         if ($order->order_amount > 49999) {
            $this->load->library('shipping_lib');
            $ebn_number = $this->shipping_lib->getEbnNumberByOrderId($order->id);
          
            if(empty($ebn_number)){
                $res = ['response' => false, 'message' => 'Ebn number is empty'];
                echo json_encode($res);
                exit;
            }

            $this->load->library('customer_lib');
            $ebn_response = $this->customer_lib->validateEbnThroughApi($ebn_number->ebill_number);
            if ((!$ebn_response->isValid) && $ebn_response->statusCode != '200') {
                $res = ['response' => false, 'message' => $ebn_response->ebnMessage];
                echo json_encode($res);
                exit;
            }
        
            $invoice['ebill_expiry_date'] =  ($ebn_response->validUpto) ? $ebn_response->validUpto : $ebn_number->ebill_expiry_date;
            $ebill_expiry_date =  date('Y-m-d', strtotime($invoice['ebill_expiry_date']));
            $data = $this->orders_lib->updateEbnExpiryDate($cargo_ebn_id, $ebill_expiry_date);
        }

        if (empty($order) || $order->user_id != $this->user->account_id) {
            $res = ['response' => false, 'message' => 'Invalid Request'];
            echo json_encode($res);
            exit;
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
                $res = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                echo json_encode($res);
                exit;
            }
            // Used for TAT
            if (!$this->wallet_lib->checkUserByTatStatus($order->user_id)) {
                $res = ['response' => false, 'message' => $this->wallet_lib->getMessageBillingBlockStatus()];
                echo json_encode($res);
                exit;
            }

            //  check collectble amount 
            if (!$this->wallet_lib->CheckOrderAmountCollectableLessThan($order)) {
                $res = ['response' => false, 'message' => $this->wallet_lib->getMessageCollectableLess()];
                echo json_encode($res);
                exit;
            }

            //  awb number child assing condition  NY--
            if (!empty($order->awb_numbers)) {

                if (!$this->wallet_lib->checkAwbNumberByChildIds($order->child_id, $order->awb_numbers)) {
                    $res = ['response' => false, 'message' => 'Awb Number Not Assign.'];
                    echo json_encode($res);
                    exit;
                }
            }
          
            // pr($order); die;  Couriers Not Available

            if (empty($warehouse) || empty($warehouse->zip)) {
                $res = ['response' => false, 'message' => 'Warehouse Details Missing'];
                echo json_encode($res);
                exit;
            } else {
                $this->load->library('franchise_pincode_lib');
                $pin_code = $order->shipping_zip;
                  //Cargo_pincode_lib
                $this->load->library('admin/cargo_pincode_lib');
                $this->load->library('admin/rsc_cargo_pincode_lib');
               
                $approve_rsc_pincode = array();
                if ($order_type == 'cargo') {
    
                    if($user->is_rsc == 'yes'){
                        
                        $pickups_couriers = $this->rsc_cargo_pincode_lib->getPickupService($warehouse->zip, $order_type);
                        if (empty($pickups_couriers)) {
                            $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                            $res = ['response' => false, 'message' => 'Pickup Not Available'];
                            echo json_encode($res);
                            exit;
                        }
                        $checkRscUser = $this->rscUsersPincodeStatus($pickups_couriers,$user->id);
                        if ($checkRscUser['status'] == 'failed') {
                            $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $checkRscUser, 'franchise_error');
                            $res = ['response' => false, 'message' => 'Pickup Not Available'];
                            echo json_encode($res);
                            exit;
                        }

                    }
                    else{
                        $pickups_couriers = $this->cargo_pincode_lib->getPickupService($warehouse->zip, $order_type);
                        
                        if (empty($pickups_couriers)) {
                            $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                            $res = ['response' => false, 'message' => 'Pickup Not Available'];
                            echo json_encode($res);
                            exit;
                        }
                    }
 
                } else {
                    $pickups_couriers = $this->franchise_pincode_lib->getPickupService($warehouse->zip, $order_type);
                    if (empty($pickups_couriers)) {
                        $this->User_logs_model->saveLogInDB('Pickup Not Available Info_' . $warehouse->zip . '_' . $order->id, 'Request Data (Pickup Not Available)', $pickups_couriers, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Pickup Not Available'];
                        echo json_encode($res);
                        exit;
                    }
                }

                $pickup_courier_list = array(); 
                foreach ($pickups_couriers as $pickups_courier) {
                    $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
                }

                $this->load->library('courier_lib');
                // $user_couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);
                $user_couriers = $this->courier_lib->userAvailableFranchiseCouriers($this->user->account_id, strtolower($order_type));
                if (empty($user_couriers)) {
                    // $this->log->create('Franchise_ship_order_' . $order_type . '_' . $order_id, 'Request Data (user_couriers)', $user_couriers, 'franchise_error');

                    $res = ['response' => false, 'message' => 'Couriers Not Available'];
                    echo json_encode($res);
                    exit;
                }

                //check pin code serviceblity

                if ($order_type == 'cargo') {

                    if($user->is_rsc == 'yes'){
                        $this->load->library('admin/rsc_cargo_pincode_lib');
                        $couriers = $this->rsc_cargo_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                        
                        $payment_method = $order->order_payment_type;
                        $this->db->where(['pincode' => $order->shipping_zip]);
                        if ($payment_method == 'COD') {
                        $this->db->where(['cod' => 1]);
                        } elseif ($payment_method == 'prepaid') {
                        $this->db->where(['prepaid' => 1]);
                        }
                        $this->db->limit(1);
                        $cargoConsigneePincode = $this->db->get('rsc_cargo_pincodes')->result();
                       if (empty($cargoConsigneePincode)) {
                        $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable '];
                        echo json_encode($res);
                        exit;
                        }

                    if (empty($couriers)) {
                        // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                        echo json_encode($res);
                        exit;
                    }

                    }
                    else{
                        $couriers = $this->cargo_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                        if (empty($couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                            $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                            echo json_encode($res);
                            exit;
                        }
    
                    }
                    
                } else if ($user->is_user_heavy == 1 && $order->business_type == 'b2c_heavy') {

                    $couriers = $this->franchise_pincode_lib->getPincodeServiceB2ch($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                    if (empty($couriers)) {

                        $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                        echo json_encode($res);
                        exit;
                    }
                    //  } else {  ($user->is_user_heavy == 0)
                } else {

                    $couriers = $this->franchise_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, strtolower($order_type));
                    if (empty($couriers)) {
                        // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');
                        $res = ['response' => false, 'message' => 'Destination Pincode Not Servicable'];
                        echo json_encode($res);
                        exit;
                    }

                }

                // $courier_id ='autoship';
                // $courier_id = apply_filters('order_ship.courier_filter', $courier_id, $order, 
      
                // $couriers = $this->franchise_pincode_lib->getPincodeService($this->user->account_id, $pin_code, $order->order_payment_type, $order_type, $order->courier_mode);

                // if (empty($couriers)) {
                //     // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (pin_code)', $pin_code, 'franchise_error');

                //     $res = ['response' => false, 'message' => 'Couriers Not Available4'];
                //     echo json_encode($res);
                //     exit;
                // }

                $courier_id = '';
                // if ($order_type == 'ecom' && !empty($couriers)) { //get courier price
               
                if ($order_type == 'cargo' && !empty($couriers)) {
                    //calculate shipping fees
                    $this->load->library('cargo_pricing_lib');
                    //get order products
                    foreach ($couriers as $c_key => $courier) {
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                        }
                      
                        $courier_charges = 0;
                        $pricing = new Cargo_pricing_lib();
                        $pricing->setPlan($user->cargo_pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrderId($order_id);
                        // $pricing->setOrderProductId($order_product->id);
                        $pricing->setOrigin($warehouse->zip);
                        $pricing->setDestination($pin_code);
                        $pricing->setRscStatus($user->is_rsc);
                        $pricing->setType($order->order_payment_type);

                        $shipping_cost = $pricing->calculateCost();


                        if (!empty($shipping_cost)) {
                            $courier_charges += $shipping_cost['total'];
                        }
                        if (empty($courier_charges)) {
                            //$this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            $this->User_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }

                        if (!empty($shipping_cost)) {
                            $courier->charges = round($courier_charges, 2);
                            $cost = $shipping_cost['total'];
                            //check user wallet balance deduct only till -500
                            $this->load->library('wallet_lib');
                            if (!$this->wallet_lib->checkB2bUserWalletBalance($order->user_id, $cost)) {
                                $this->data['msg'] = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                                echo json_encode($this->data['msg']);
                                exit;
                            }

                            $courier_id = $courier->id;
                        }
                        

                    }
                } else if ($order->business_type == 'b2c_heavy' && !empty($couriers) && $user->is_user_heavy == 1) {

                    $this->load->config('pricing');


                    //  common lib get parent and child couries types NY
                    $this->load->library('Common_types_lib');
                    $types_data = $this->common_types_lib->common_types_data($this->user->account_id, $order);


                    foreach ($couriers as $c_key => $courier) {

                        
                        // air booked order defualt 
                        if ($couriers[$c_key]->courier_type == 'air') {
                            unset($couriers[$c_key]);
                            continue;
                        }

                        
                        if (($user->is_franchise == 'yes') && !array_key_exists($courier->courier_type, $types_data['type'])) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');

                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');

                            unset($couriers[$c_key]);
                        }

                        $products = $this->orders_lib->getOrderProducts($order_id);

                        $this->load->library('Pricing_b2ch_lib');
                        $pricing = new Pricing_b2ch_lib();
                        $pricing->setFranchisePlan($user->b2ch_pricing_plan); // pricing_plan

                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($warehouse->zip);
                        $pricing->setDestination($pin_code);
                        $pricing->setType($order->order_payment_type);

                        // $pricing->setAmount($order->order_amount);
                        // $pricing->setWeight($order->package_weight);
                        // $pricing->setLength($order->package_length);
                        // $pricing->setBreadth($order->package_breadth);
                        // $pricing->setHeight($order->package_height);
                        $shipping_cost['total'] = 0;
                        foreach($products as $product) {

                            $pricing->setAmount($product->product_price);
                            $pricing->setWeight($product->product_weight);
                            $pricing->setLength($product->product_length);
                            $pricing->setBreadth($product->product_breadth);
                            $pricing->setHeight($product->product_height);

                            $pricing_cost = $pricing->calculateCost();

                            $shipping_cost['total'] = $shipping_cost['total'] + $pricing_cost['total'];
                        }
                        // $shipping_cost = $pricing->calculateCost();

                        //pr($shipping_cost); die;
                        if (($user->is_franchise == 'yes') && empty($shipping_cost['total'])) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');

                            unset($couriers[$c_key]);
                            continue;
                        }

                        if (!empty($shipping_cost)) {
                            $courier->charges = $shipping_cost['total'];
                            $cost = $shipping_cost['total'];
                            //check user wallet balance deduct only till -100
                            $this->load->library('wallet_lib');
                            if (!$this->wallet_lib->checkUserWalletBalance($order->user_id, $cost)) {
                                $this->data['msg'] = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                                echo json_encode($this->data['msg']);
                                exit;
                            }

                            $courier_id = $courier->id;
                        }
                    }

                }else{

                    $this->load->library('Common_types_lib');
                    $types_data = $this->common_types_lib->common_types_data($this->user->account_id, $order);


                    $this->load->config('pricing');
                    // $cargo_pricing_plans = $this->config->item('cargo_pricing_plans');
                    // pr($cargo_pricing_plans);
                    // pr($type,1);

                    foreach ($couriers as $c_key => $courier) {

                        if ($couriers[$c_key]->courier_type == 'air') {
                            unset($couriers[$c_key]);
                            continue;
                        }

                        if (($user->is_franchise == 'yes') && !array_key_exists($courier->courier_type, $types_data['type'])) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier type not in cargo_pricing_plans)', $courier->courier_type, 'franchise_error');
                            unset($couriers[$c_key]);
                            continue;
                        }
                        if (!array_key_exists($courier->id, $pickup_courier_list)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in pickup_courier_list)', $courier->id, 'franchise_error');

                            unset($couriers[$c_key]);
                        }
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (couriers not in user_couriers)', $courier->id, 'franchise_error');

                            unset($couriers[$c_key]);
                        }

                        if (!empty($types_data['customer']->child_pricing_plan_id)) {
                            $this->load->library('child_pricing_lib');
                            $pricing = new Child_pricing_lib();
                            $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);

                        } else {

                            $this->load->library('pricing_lib');
                            $pricing = new Pricing_lib();
                            $pricing->setFranchisePlan($user->franchise_pricing_plan);
                        }
                        // $pricing = new Pricing_lib();
                        // $pricing->setPlan($user->pricing_plan);
                        // $pricing->setFranchisePlan($user->franchise_pricing_plan);
                        $pricing->setPlan($user->pricing_plan);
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

                        //pr($shipping_cost); die;
                        if (($user->is_franchise == 'yes') && empty($shipping_cost['total'])) {
                            // $this->log->create('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');
                            $this->user_logs_model->saveLogInDB('Franchise_get_delivery_info_' . $order_type . '_' . $order_id, 'Request Data (courier_charges not in couriers)', $courier->id, 'franchise_error');

                            unset($couriers[$c_key]);
                            continue;
                        }

                        if (!empty($shipping_cost)) {
                            $courier->charges = $shipping_cost['total'];
                            $cost = $shipping_cost['total'];
                            //check user wallet balance deduct only till -100
                            $this->load->library('wallet_lib');
                            if (!$this->wallet_lib->checkUserWalletBalance($order->user_id, $cost)) {
                                $this->data['msg'] = ['response' => false, 'message' => 'Wallet balance is low. Please recharge.'];
                                echo json_encode($this->data['msg']);
                                exit;
                            }

                            $courier_id = $courier->id;
                        }
                    }

                }


                if (empty($courier_id)) {
                    // $this->log->create('Franchise_ship_order_' . $order_type . '_' . $order_id, 'Request Data (courier_id after pricing)', $courier_id, 'franchise_error');
                    $this->user_logs_model->saveLogInDB('Franchise_ship_order_' . $order_type . '_' . $order_id, 'Request Data (courier_id after pricing)', $courier_id, 'franchise_error');

                    $res = ['response' => false, 'message' => 'Couriers Not Available'];
                    echo json_encode($res);
                    exit;
                }

                if ($courier_id > 0) {
                    //$order = $this->orders_lib->getByID($order_id);
                    $this->load->library('courier_lib');
                    $courier = $this->courier_lib->getByID($courier_id);
                    if (empty($order) || empty($courier) || $order->user_id != $this->user->account_id) {
                        $res = ['response' => false, 'message' => 'Invalid Request'];
                        echo json_encode($res);
                        exit;
                    } elseif ($order->fulfillment_status != 'new') {
                        $res = ['response' => false, 'message' => 'Order is already booked'];
                        echo json_encode($res);
                        exit;
                    } else {
                        // $awb_data = $this->orders_lib->shipAPIOrder($order_id, $order->user_id, $order->warehouse_id, $order->warehouse_id, $courier_id);
                        // $this->orders_lib->processOrderShipment($order_id, $courier_id, $order->user_id, $order->warehouse_id, $order->warehouse_id, $essential_order = false, $dg_order = false);

                        //process order for shipment
                        if (!$awb_data = $this->orders_lib->shipAPIOrder($order_id, $order->user_id, $order->warehouse_id, $order->warehouse_id, $courier_id)) {
                            $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                            $res = ['response' => false, 'message' => $this->orders_lib->get_error()];
                            echo json_encode($res);
                            exit;
                        } else {
                            $order = $this->orders_lib->getByID($order_id);
                            if (empty($order)) {
                                $res = ['response' => false, 'message' => 'Order not found'];
                                echo json_encode($res);
                                exit;
                            }

                            /*$this->load->library('consigner_details_lib');
                            $consigner = $this->consigner_details_lib->getConsignerByOrderId($order_id, $order->user_id);
                            if (empty($consigner)) {
                            $res=['response'=>false, 'message'=>'Consigner details not found'];
                            echo json_encode($res);exit;
                            }*/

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
                                $res = ['response' => false, 'message' => 'Product Details Missing'];
                                echo json_encode($res);
                                exit;
                            }
                            $this->load->library('shipping_lib');
                            $this->load->config('pricing');

                            if ($order->order_type == 'cargo') {
                                $shipment_ids = $this->shipping_lib->getShipmentIDsByOrderID($order_id);
                                if (!empty($shipment_ids)) {
                                    $shipment_ids = explode(',', $shipment_ids->ids);
                                    $shipments = $this->shipping_lib->getByIDBulk($shipment_ids);
                                    if (empty($shipments)) {
                                        $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                                        $res = ['response' => false, 'message' => 'Order not booked'];
                                        echo json_encode($res);
                                        exit;
                                    }

                                    $shipment = $shipments[count($shipments) - 1];

                                    $shipment_id = $shipment->id;

                                    // update orders - add courier id in table
                                    $this->orders_lib->update($order_id, array('courier_id' => $courier_id, 'shipment_id' => $shipment_id));
                                } else {
                                    $this->orders_lib->updateFulfillmentStatus($order_id, 'new');

                                    $res = ['response' => false, 'message' => 'Order not booked'];
                                    echo json_encode($res);
                                    exit;
                                }
                            } else {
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
                            }

                            $courier_type = !empty($shipment->courier_mode) ? $shipment->courier_mode : 'surface';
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
                            // add this child id in order shipping
                            if (!empty($order->child_id)) {
                                $child = $this->orders_lib->updateChildIdShipping($order_id, $order->child_id);
                            }

                            $res = ['response' => true, 'message' => 'booked', 'shipping_id' => $shipment_id, 'shipment' => $shipment];
                            echo json_encode($res);
                            exit;
                        }
                    }
                }
            }
        }
    }

    public function rscUsersPincodeStatus($pickups_couriers, $user_id = false){

        $this->load->library('admin/users_rsc_pincode_lib');
        if($pickups_couriers[0]->on_approval== 1){
            $pincode_rsc = $pickups_couriers[0]->pincode;
            $enableUserspincode = $this->users_rsc_pincode_lib->getEnablePincode($pincode_rsc,$user_id);
            $available_pincode_check = explode(',', $enableUserspincode->rsc_pincode);
            if(in_array($pincode_rsc, $available_pincode_check)){
              $res_data =   array('status' => 'success');
            }else{
                $res_data =   array('status' => 'failed');
            }
            return $res_data;
        }
        else if($pickups_couriers[0]->on_approval== 0){
             return  array('status' => 'success');
        }


    }
    public function check_pincodes_availability()
    {
        // $res=['response'=>true, 'message'=>'success'];
        // echo json_encode($res);exit;

        $this->load->library('form_validation');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]'
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|max_length[100]|required'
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
                'field' => 'seller_name',
                'label' => 'Seller Name',
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces'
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
        );

        if($this->user->login_role == '1')
        {
            $config = array(
                array(
                    'field' => 'seller_gst_number',
                    'label' => 'Seller GST Number',
                    'rules' => 'trim|callback_validate_gst_number'
                ),
                array(
                    'field' => 'consignee_gst_number',
                    'label' => 'Consignee GST Number',
                    'rules' => 'trim|callback_validate_gst_number'
                ),
            );
        }
        // else
        // {
        //     $config = array(
        //         array(
        //             'field' => 'seller_gst_number',
        //             'label' => 'Seller GST Number',
        //             'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //         ),
        //         array(
        //             'field' => 'consignee_gst_number',
        //             'label' => 'Consignee GST Number',
        //             'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //         ),
        //     );
        // }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            // $this->db->where(['pickup_pincode' => $this->input->post('seller_pincode'), 'delivery_pincode' => $this->input->post('consignee_pincode')]);
            // $this->db->limit(1);
            // $q = $this->db->get('pickup_delivery_zone');
            // $data = $q->row();
            // pr( $data,1);
            // if($data) {
            $business_type = $this->input->post('business_type');
            $seller_pincode = $this->input->post('seller_pincode');

            //echo "---yyyy--".$business_type; die;
            if ($business_type == 'B2C_section') {

                $this->db->where(['pincode' => $seller_pincode]);
                if ($seller_pincode) {
                    $this->db->where(['pickup' => 'Y']);
                }
                $this->db->limit(1);
                $consignerPincode = $this->db->get('franchise_pincodes')->result();
                if (empty($consignerPincode)) {
                    $this->user_logs_model->saveLogInDB('Consignor Pincode is not serviceable_' . $seller_pincode, 'Request Data(' . $seller_pincode . ')', $seller_pincode, 'franchise_error');
                }

                $payment_method = $this->input->post('payment_method');
                $this->db->where(['pincode' => $this->input->post('consignee_pincode')]);
                if ($payment_method == 'COD') {
                    $this->db->where(['cod' => 'Y']);
                } elseif ($payment_method == 'prepaid') {
                    $this->db->where(['prepaid' => 'Y']);
                }
                $this->db->limit(1);
                $consigneePincode = $this->db->get('franchise_pincodes')->result();

                if (empty($consigneePincode)) {
                    $this->user_logs_model->saveLogInDB('Consignee Pincode is not serviceable_' . $this->input->post('consignee_pincode'), 'Request Data(Consignee Enter Pincode_' . $this->input->post('consignee_pincode') . ')', $this->input->post('consignee_pincode'), 'franchise_error');
                }

                $this->orders_lib->checkPincodeStatus($consigneePincode, $consignerPincode);

            } elseif ($business_type == 'B2CH') {

                $payment_method = $this->input->post('payment_method');

                $this->load->library('franchise_pincode_lib');
                $order_type = 'ecom';

                $consigneePincode = $this->franchise_pincode_lib->getPincodeServiceB2ch($this->user->account_id, $this->input->post('consignee_pincode'), $payment_method, $order_type);


                $consignerPincode = $this->franchise_pincode_lib->getPickupServiceB2ch($seller_pincode, $order_type);
               
                $this->orders_lib->checkPincodeStatus($consigneePincode, $consignerPincode);

            } elseif ($business_type == 'B2B_section') {

                $this->load->library('user_lib');
                $user = $this->user_lib->getByID($this->user->account_id);
              
                if($user->is_rsc == 'yes'){
                    $consignerRscPincode = $this->consignerRscPincodeStatus($seller_pincode);
                    $payment_method = $this->input->post('payment_method');
                    $this->db->where(['pincode' => $this->input->post('consignee_pincode')]);
                    if ($payment_method == 'COD') {
                    $this->db->where(['cod' => 1]);
                    } elseif ($payment_method == 'prepaid') {
                    $this->db->where(['prepaid' => 1]);
                    }
                    $this->db->limit(1);
                    $cargoConsigneePincode = $this->db->get('rsc_cargo_pincodes')->result();
                    $this->orders_lib->checkPincodeStatus($cargoConsigneePincode, $consignerRscPincode);
                }
                else{
                    $this->cargoPincodeBToB($seller_pincode);
                }
            //   die;
               
            }

            // } else {
            // $this->log->create('Franchise_check_pincodes_availability_seller_pincode_' . $this->input->post('seller_pincode') . '_consignee_pincode_' . $this->input->post('consignee_pincode'), 'Request Data', 'Pincode Not Servicable', 'franchise_error');

            // $res=['response'=>false, 'message'=>'Pincode Not Servicable'];
            // echo json_encode($res);exit;
            // }
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['response' => false, 'message' => $errors];
            echo json_encode($res);
            exit;
        }
    }
    
    function consignerRscPincodeStatus($seller_pincode)
    {
        $this->db->where(['pincode' => $seller_pincode]);
        if ($seller_pincode) {
            $this->db->where(['pickup' => 'Y']);
        }
        $this->db->limit(1);
        $consignerRscPincode = $this->db->get('rsc_cargo_pincodes')->result();
        if (empty($consignerRscPincode)) {
            $this->user_logs_model->saveLogInDB('Consignor Pincode is not serviceable_' . $seller_pincode, 'Request Data(' . $seller_pincode . ')', $seller_pincode, 'franchise_error');
        }
        if(!empty($consignerRscPincode)){
            if($consignerRscPincode[0]->on_approval == 1){

                $this->db->where(['user_id' => $this->user->account_id]);
                $this->db->limit(1);
                $consignerRscUsers = $this->db->get('user_rsc_pincode')->result();
                $available_pincode_check = explode(',', $consignerRscUsers[0]->rsc_pincode);
                if(in_array($seller_pincode, $available_pincode_check)){
                    
                    return $consignerRscPincode;
                }
                else{
                    $this->user_logs_model->saveLogInDB('Consignor Pincode is not serviceable_' . $seller_pincode, 'To the seller', 'Request Data(' . $seller_pincode . ')', $seller_pincode, 'franchise_error');
                }
               
            }
            else{
                return $consignerRscPincode;
            }

        }
       // 
        

    }

    function cargoPincodeBToB($seller_pincode = false){
        $this->db->where(['pincode' => $seller_pincode]);
        if ($seller_pincode) {
            $this->db->where(['pickup' => 'Y']);
        }
        $this->db->limit(1);
        $consignerPincode = $this->db->get('cargo_pincodes')->result();
        if (empty($consignerPincode)) {
            $this->user_logs_model->saveLogInDB('Consignor Pincode is not serviceable_' . $seller_pincode, 'Request Data(' . $seller_pincode . ')', $seller_pincode, 'franchise_error');
        }

        $payment_method = $this->input->post('payment_method');

        $this->db->where(['pincode' => $this->input->post('consignee_pincode')]);
        if ($payment_method == 'COD') {
            $this->db->where(['cod' => 1]);
        } elseif ($payment_method == 'prepaid') {
            $this->db->where(['prepaid' => 1]);
        }
        $this->db->limit(1);
        $cargoConsigneePincode = $this->db->get('cargo_pincodes')->result();
        $this->orders_lib->checkPincodeStatus($cargoConsigneePincode, $consignerPincode);
    }

    function update_order($id = false, $clone = false)
    {
        $this->data['order_type'] = 'new';
        if ($clone == 'clone')
        {
            $clone = true;
        }
        else
            $clone = false;

        $this->load->library('customer_lib');
        $this->load->library('warehouse_lib');
        $this->load->library('channels_lib');
        $this->data['default_child_warehouse'] = 1;
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->data['is_child_account'] = $is_child_account;
        $order = $this->orders_lib->getByID($id);
        $channel = $this->channels_lib->getByID($order->channel_id);
        if ($is_child_account > 0)
        {
            $child_details = $this->customer_lib->getByID($is_child_account);
            if (!empty($child_details) && ($child_details->warehouse_id > 0)) {
                $cargo_sellers = $this->warehouse_lib->getByID($child_details->warehouse_id);
                $cargo_sellers->name = $child_details->fname;
                $cargo_sellers->phone = $child_details->phone;
                $cargo_sellers->pincode = $child_details->pincode;
                $cargo_sellers->address = $child_details->address;
                $cargo_sellers->state = $child_details->state;
                $cargo_sellers->city = $child_details->city;
                $cargo_sellers->gst_number = $child_details->gst_number;
                $this->data['cargo_sellers'] = $cargo_sellers;
                $this->data['default_child_warehouse'] = ($child_details->pickup_location == 'customer') ? 2 : 1;
                $this->data['child_id'] = $child_details->id;
            }
        }
        else
        {
            $this->data['default_warehouse'] = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
            $this->load->library('customer_lib');
            $this->data['cargo_sellers'] =  $this->customer_lib->getByID($order->customer_id);
            $this->load->library('warehousedrop_lib');
            $hub_details = $this->warehousedrop_lib->getUserhub($this->user->account_id);
            if(!empty( $hub_details))
            {
                $hubid=explode(',',$hub_details->hub_id);
                $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
                $this->data['warehouse_drop'] = $this->warehousedrop_lib->getByOrderID($id);
            }
        }
        if(strtolower($order->order_type) != 'ecom'){
            $this->session->set_flashdata('error', 'Invalid Order Id');
            redirect('orders/all', true);
        }
        if (empty($order) || $order->user_id != $this->user->account_id)
        {
            $this->session->set_flashdata('error', 'Not Found');
            redirect('orders/all', true);
        }
        if ($order->fulfillment_status == 'cancelled')
        {
            $this->session->set_flashdata('error', 'Order is not editable');
            redirect('orders/all', true);
        }
        $this->data['order'] = $order;
        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse($this->user->account_id);
        $this->data['state_codes'] = $this->config->item('state_codes');
        $products = $this->orders_lib->getOrderProducts($id);
        $this->data['product'] = $products;
        $invoice = $this->orders_lib->getOrderInvoice($id);
        $this->data['invoice'] = $invoice;
        $this->data['order_id'] = $id;
        $this->data['clone'] = $clone;
        $this->data['channel'] = $channel;
        if ($id && !$clone)
            $this->data['order_type'] = 'edit';
        $this->layout('orders/update_cargo_order');
    }




    public function createUpdateOrder($id)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $config = array(
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]'
            ),
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|max_length[100]|required'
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
                'rules' => 'trim|min_length[2]|max_length[100]|alpha_numeric_spaces'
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
        );
         if($this->input->post('is_warehouse')==3){
            $config = array(
                array(
                    'field' => 'hub_center_id',
                    'label' => 'Hub Details',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'hub_phone_no',
                    'label' => 'Hub Phone No',
                    'rules' => 'trim|required'
                ),
            );
         }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run())
        {
            $save_product = array();
            $order_total = 0;
            $products = $this->input->post('products');
            foreach ($products as $product)
            {
                $save_product[] = array(
                    'product_name' => $product['product_name'],
                    'product_qty' => $product['product_qty'],
                    'product_sku' => $product['product_sku'],
                    'product_price' => $product['product_price'],
                    'product_tax_per' => $product['product_tax_per'],
                    'product_hsn_code' => $product['product_hsn'],

                );

                $order_total += $product['product_price'];

            }
            $user_id = $this->user->user_id;
            $cus_id = $this->input->post('customer_id');
            $this->load->library('customer_lib');
            $cus_data = $this->customer_lib->getByID($this->input->post('customer_id'));
            $warehouse_id = $this->input->post('seller_id');
            if (empty($cus_data))
            {
                $customer_data = [
                    'fname' => $this->input->post('seller_name'),
                    'address' => $this->input->post('seller_address'),
                    'phone' => $this->input->post('seller_phone'),
                    'email' => '',
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'pincode' => $this->input->post('seller_pincode'),
                    'gst_number' => $this->input->post('seller_gst_number'),
                    'parent_id' => $this->user->account_id,
                    'pickup_location' => 'franchaise',
                    'is_login' => 0,
                    'status' => '1',
                    'warehouse_id' => $warehouse_id,
                    'password' => 12345,
                ];
                $cus_id = $this->customer_lib->create_user($customer_data);
            }
            else
            {
                $cus_id = $this->input->post('customer_id');
                $customer_data = [
                    'address' => $this->input->post('seller_address'),
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'pincode' => $this->input->post('seller_pincode'),
                    'gst_number' => $this->input->post('seller_gst_number'),
                    'pickup_location' => 'franchaise'
                   // 'warehouse_id' => $warehouse_id,

                ];
                $this->customer_lib->update($cus_id, $customer_data);
            }
            $shipping_charges = $this->input->post('shipping_charges');
            $cod_charges = $this->input->post('cod_charges');
            $discount = $this->input->post('discount');

            $tax_amount = !empty($this->input->post('tax_amount'))?(float) $this->input->post('tax_amount'):0;
            $total_amonut = round(($order_total + $shipping_charges + $tax_amount + $cod_charges) - $discount,2);

            
            if (strtolower($this->input->post('payment_method')) == 'cod' && $this->input->post('collectable_amount') > $total_amonut) {

                $error = 'Collectable amount should be less than or equal to order amount';
                $this->session->set_flashdata('error', $error);
                redirect('form/update_order/' . $id, true);
                exit;
            }
            $collectibleAmount = 0;
            if (strtolower($this->input->post('payment_method')) == 'cod')
            {
                if ($this->input->post('collectable_amount') > 0)
                {
                    $collectibleAmount = $this->input->post('collectable_amount');
                }
                else
                {
                    $collectibleAmount = $total_amonut;
                }
            }
            $save_order = array(
                'user_id' => $this->input->post('sellers_id'),
                'order_id' => $this->input->post('order_id'),
                'order_type' => 'ecom',
                'order_payment_type' => $this->input->post('payment_method'),
                'shipping_fname' => $this->input->post('consignee_name'),
                'shipping_lname' => '',
                'shipping_company_name' => $this->input->post('consignee_company_name'),
                'shipping_address' => $this->input->post('consignee_address'),
                'shipping_address_2' => '',
                'shipping_phone' => $this->input->post('consignee_phone'),
                'shipping_email' => $this->input->post('consignee_email'),
                'shipping_city' => $this->input->post('consignee_city'),
                'shipping_state' => $this->input->post('consignee_state'),
                'shipping_charges' => $this->input->post('shipping_charges'),
                'cod_charges' => $this->input->post('cod_charges'),
                'discount' => $this->input->post('discount'),
                'shipping_country' => 'India',
                'shipping_zip' => $this->input->post('consignee_pincode'),
                'shipping_gst_number' => strtoupper($this->input->post('consignee_gst_number')),
                'order_date' => time(),
                'business_type' => 'b2c',
                'customer_id' => $cus_id,
                'package_weight' => (!empty($this->input->post('weight')) && is_numeric($this->input->post('weight')) == 1) ? $this->input->post('weight') : 500,
                'package_length' => $this->input->post('length') ?? 10,
                'package_height' => $this->input->post('height') ?? 10,
                'package_breadth' => $this->input->post('breadth') ?? 10,
                'order_amount' => $total_amonut,
                'collectable_amount' => $collectibleAmount,
                'awb_numbers' => !empty($this->input->post('awb_number')) ? $this->input->post('awb_number') : '',
            );
            if( $this->input->post('is_warehouse')==3)
            {
                $save_order['order_pickup_location']='drop-off';
            }
            else
            {
                $save_order['order_pickup_location']='';
            }
            $this->load->library('warehousedrop_lib');
            $this->load->library('warehouse_lib');
            $warehouse_id = $this->input->post('seller_id');
            if ($this->input->post('is_warehouse') != 3)
            {
                $warehouse_data = [
                    'user_id' => $this->input->post('sellers_id'),
                    'phone' => $this->input->post('seller_phone'),
                    'zip' => $this->input->post('seller_pincode'),
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'address_1' => trim($this->input->post('seller_address')),
                    'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                    'is_franchisee' => $this->input->post('is_warehouse') == 1 ? '1' : '2',
                ];
                $this->warehouse_lib->update($warehouse_id, $warehouse_data);
            }
            if( $this->input->post('is_warehouse')==3)
            {
                $warehouse_drop = $this->warehousedrop_lib->getByOrderID($id);
                $warehouse_data = [
                    'user_id' => $user_id,
                    'hub_center_id' => $this->input->post('hub_center_id'),
                    'hub_contact_name' => $this->input->post('hub_contact_name'),
                    'hub_phone_no' => $this->input->post('hub_phone_no'),
                    'name' =>  !empty($this->input->post('seller_name')) ? $this->input->post('seller_name') : $cus_data->fname,
                    'phone' => $this->input->post('seller_phone'),
                    'zip' => $this->input->post('seller_pincode'),
                    'city' => $this->input->post('seller_city'),
                    'state' => $this->input->post('seller_state'),
                    'country' => 'India',
                    'address_1' => trim($this->input->post('seller_address')),
                    'gst_number' => strtoupper($this->input->post('seller_gst_number')),
                    'is_franchisee' => $this->input->post('is_warehouse'),
                ];
            }
            $this->data['order_type'] = 'ecom';
            $id_pro = $this->input->post('products');
            $invoice_value = 0;
            $invoices = $this->input->post('invoice');
            foreach ($invoices as $invoice)
            {
                if ($order_total > 49999 && empty($invoice['invoice_number']))
                {
                    $error = 'Invoice Number Required';
                    $this->session->set_flashdata('error', $error);
                    redirect('form/update_order/' . $id, true);
                    exit;
                }
                else if ($order_total > 49999 && empty($invoice['invoice_date']))
                {
                    $error = 'Invoice Date Required';
                    $this->session->set_flashdata('error', $error);
                    redirect('form/update_order/' . $id, true);
                    exit;
                }
                else if ($order_total > 49999 && empty($invoice['ebill_number']))
                {
                    $error = 'EBN Number Required';
                    $this->session->set_flashdata('error', $error);
                    redirect('form/update_order/' . $id, true);
                    exit;
                }
                else if (!empty($invoice['ebill_number']) && strlen((string) $invoice['ebill_number']) != 12)
                {
                    $error = 'Please enter 12 digit valid EBN number ';
                    $this->session->set_flashdata('error', $error);
                    redirect('form/update_order/' . $id, true);
                    exit;
                }
                else if ($order_total > 49999 && empty($invoice['ebill_expiry_date']))
                {
                    $error = 'EBN Expiry Required';
                    $this->session->set_flashdata('error', $error);
                    redirect('form/update_order/' . $id, true);
                    exit;
                }
                else if ($order_total > 49999 && (time() > strtotime($invoice['ebill_expiry_date'])))
                {
                    $error = 'Invalid EBN Expiry Date';
                    $this->session->set_flashdata('error', $error);
                    redirect('form/update_order/' . $id, true);
                    exit;
                }
                else if ($order_total > 49999 && !empty($invoice['ebill_number']))
                {
                    $this->load->library('customer_lib');
                    $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                    if((!$ebn_response->isValid) && $ebn_response->statusCode!='200')
                    {
                        $error = $ebn_response->ebnMessage;
                        $this->session->set_flashdata('error', $error);
                        redirect('form/update_order/' . $id, true);
                        exit;
                    }
                    $invoice['ebill_expiry_date'] = ($ebn_response->validUpto) ? $ebn_response->validUpto : $invoice['ebill_expiry_date'];
                }
                if ($invoice['invoice_number'] && $invoice['invoice_date'])
                {
                    $save_invoice[] = array(
                        'order_type' => 'ecom',
                        'invoice_number' => $invoice['invoice_number'],
                        'invoice_date' => date('Y-m-d', strtotime($invoice['invoice_date'])),
                        'invoice_value' => $order_total,
                        'ebill_number' => $invoice['ebill_number'],
                        'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                    );
                }
                $invoice_value += $order_total;
            }
            switch ($this->input->post('order_type_new'))
            {
                case 'new':
                case 'checkout':
                    $order_save['user_id'] = $this->user->account_id;
                    $order_save['order_date'] = time();
                    $order_id = $this->orders_lib->insertOrder($save_order);
                    $warehouse_data['order_id'] =$order_id;
                    $warehouse_id = $this->warehousedrop_lib->create_drop($warehouse_data);
                    foreach ($save_product as $key => $single_product)
                    {
                        $single_product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($single_product);
                    }
                    if (!empty($save_invoice))
                    {
                        $invoices_id = $this->input->post('invoice');
                        foreach ($save_invoice as $key => $single_invoice)
                        {
                            $single_invoice['order_id'] = $order_id;
                            $this->orders_lib->insertInvoice($single_invoice);
                        }
                    }
                    break;
                    case 'edit':
                    $this->orders_lib->update($id, $save_order);
                    $this->orders_lib->deleteOrderProduct($id);
                    $order_id = $id;
                    $warehouse_data['order_id'] =$id;
                    if(!empty($warehouse_drop))
                    {
                        $this->warehousedrop_lib->update($id,$warehouse_data);
                        $warehouse_id =$warehouse_drop->id;
                    }
                    else
                    {
                        $warehouse_id = $this->warehousedrop_lib->create_drop($warehouse_data);
                    }                   
                    $id_pro = $this->input->post('products');
                    foreach ($save_product as $key => $single_product)
                    {
                        $single_product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($single_product);
                    }
                    if (!empty($save_invoice))
                    {
                        $invoices_id = $this->input->post('invoice');
                        foreach ($save_invoice as $key => $single_invoice)
                        {
                            $single_invoice['order_id'] = $order_id;
                            if (!empty($invoices[$key]['invo_id']))
                            {
                                $this->orders_lib->updateInvoice($invoices[$key]['invo_id'], $single_invoice);
                            }
                            else 
                            {
                                $this->orders_lib->insertInvoice($single_invoice);
                            }
                        }
                    }
                    break;
                    default:
            }
            $this->session->set_flashdata('success', 'Order Saved');
            redirect('orders/view/' . $order_id, true);
        }
        else
        {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('form/update_order/' . $id, true);
        }
    }

    function delete_product()
    {

        $id = $this->input->post('id');

        $this->orders_lib->delete_product($id);

        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');


    }

    function get_ebill_number()
    {
        $ebn_number = $this->input->post('ebn_number');
        $this->load->library('customer_lib');
        $ebn_response = $this->customer_lib->validateEbnThroughApi($ebn_number);
        $ebn_data = json_decode(json_encode($ebn_response), true);
        if(array_key_exists('validUpto', $ebn_data)) {
            if ($ebn_data['statusCode']!='202' && !empty($ebn_data['validUpto'])) {
                $arr['ebill_expiry_date'] = date('Y-m-d', strtotime($ebn_data['validUpto']));
                
                echo json_encode($arr);
            }
        }
       
        
    }

    /************************************************New order create b2c haevy fn**************************************/

    public function booking_order()
    {

        if ($this->user->user_id == '3405') {
            $order = $this->orders_lib->getByID('708186');
            $this->data['order'] = ($order->user_id == $this->user->user_id) ? $order : '';
        }

        $this->load->library('customer_lib');
        $this->load->library('warehouse_lib');
        $this->data['default_child_warehouse'] = 1;
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->data['is_child_account'] = $is_child_account;
        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse($this->user->account_id);
        if ($is_child_account > 0) {
            $child_details = $this->customer_lib->getByID($is_child_account);
            if (!empty($child_details) && ($child_details->warehouse_id > 0)) {
                $cargo_sellers = $this->warehouse_lib->getByID($child_details->warehouse_id);
                $cargo_sellers->name = $child_details->fname;
                $cargo_sellers->phone = $child_details->phone;
                $this->data['cargo_sellers'] = $cargo_sellers;
                $this->data['default_child_warehouse'] = ($child_details->pickup_location == 'customer') ? 2 : 1;
                $this->data['child_id'] = $child_details->id;
            }
        } else {
            $this->data['cargo_sellers'] = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
            $this->load->library('warehousedrop_lib');
            $hub_details = $this->warehousedrop_lib->getUserhub($this->user->account_id);
           if(!empty( $hub_details)){
            $hubid=explode(',',$hub_details->hub_id);
            $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
           }
        }

        if (empty($this->data['cargo_sellers'])) {
            $this->session->set_flashdata('error', 'Warehouse not Found.');
            redirect('dash');
        }
        $this->data['user'] = $this->user_lib->getByID($this->user->user_id);
        if (empty($this->data['user']->is_user_heavy)) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect('dash');
        }

        $this->data['state_codes'] = $this->config->item('state_codes');
        $this->layout('booking/step2');
    }

    function getHubDetails()
    {
       $postData = $this->input->post();
       $this->load->library('warehouse_lib');
       
       if(!empty($postData['center_id'])){
         $center_id = trim($postData['center_id']);
       }
       else{
        $center_id = '';
       }
        $data = $this->warehouse_lib->getUserHubDefaultWarehouse($center_id);
    
        echo json_encode($data);
    
    }

    function getHubDetailsOrders()
    {
       $postData = $this->input->post();
       $this->load->library('warehousedrop_lib');
       
       if(!empty($postData['orderids'])){
         $orderids = trim($postData['orderids']);
       }
       else{
        $orderids = '';
       }
        $data = $this->warehousedrop_lib->getByOrderIDdetail($orderids);
   
        echo json_encode($data);
    
    }

}