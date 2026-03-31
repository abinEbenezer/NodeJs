<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Orders extends RestController
{
    var $account_id = false;

    public function __construct()
    {

        parent::__construct('rest_app');

        $this->validateAPIToken();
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

    function index_get()
    {
     
        $input_data = $this->input->get();
        $limit = 50;
        $page_no = 1;
        $apply_filters = array();
        
        if(!empty($input_data)){
            $this->form_validation->set_data($input_data);
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'order_status',
                    'label' => 'order_status',
                    'rules' => 'trim|in_list[new,booked,cancelled]'
                ),
                array(
                    'field' => 'pay_method',
                    'label' => 'pay_method',
                    'rules' => 'trim|in_list[cod,prepaid,reverse]'
                )
            );
            $this->form_validation->set_rules($config);
            if (!$this->form_validation->run()) {
                $this->response([
                    'status' => false,
                    'message' => strip_tags(validation_errors())
                ], 404);
            }
        }
      
     
        if (!empty($input_data['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($input_data['start_date']) . ' 00:00:00');
        }
        if (!empty($input_data['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($input_data['end_date']) . ' 23:59:59');
        }
        if (!empty($input_data['order_id'])) {
            $apply_filters['order_id'] = $input_data['order_id'];
        }
        if (!empty($input_data['search_query'])) {
            $apply_filters['search_query'] = $input_data['search_query'];
        }
        if (!empty($input_data['pay_method'])) {
            $apply_filters['pay_method'] = strtolower($input_data['pay_method']);
        }
        if (!empty($input_data['channel_id'])) {
            $apply_filters['channel_id'] = $input_data['channel_id'];
        }
        if (!empty($input_data['product_name'])) {
            $apply_filters['product_name'] = $input_data['product_name'];
        }
        if (!empty($input_data['order_status'])) {
            $apply_filters['order_status'] = strtolower($input_data['order_status']);
        }
        if (!empty($input_data['page_no'])) {
            $page_no = $input_data['page_no'];
        }
        if (!empty($input_data['limit'])) {
            $limit = $input_data['limit'];
        }
        $offset = ($page_no-1) * $limit;
        $orders = array();
        $this->load->library('orders_lib');
        $orders = $this->orders_lib->fetchByUserID($this->account_id, $limit, $offset, $apply_filters);
        if($orders->totalRecords == 0){ // by sahil
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }
        $this->response([
            'status' => true,
            'data' => $orders->data,
            'totalRecords' => $orders->totalRecords// by sahil
        ], 200); 
    }

    function view_get()
    {

        $input_data = $this->input->get();
        if (empty($input_data)) {
            $this->response([
                'status' => false,
                'message' => "The order_id field is required"
            ], 404);
        }
        $this->form_validation->set_data($input_data);
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'order_id',
                'rules' => 'trim|required|numeric'
            )
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $return = array();
        $order_details = $courier_details = $shipping_details = $billing_details = array();
        $order = $this->orders_lib->getByUserOrderID($this->account_id, $input_data['order_id']);
        if (empty($order) || $order->user_id != $this->account_id) {
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }
        
    $order_details['order_number'] = $order->order_number;
    $order_details['order_date'] = date('M d, Y', $order->order_date);
    $order_details['order_payment_type'] = $order->order_payment_type;
    $order_details['order_weight'] = is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0'; 
    $order_details['order_dimension'] = $order->package_length.'x'.$order->package_height.'x'.$order->package_breadth; 
   
    $order_details['shipping_charges'] = $order->shipping_charges; 
    $order_details['cod_charges'] = $order->cod_charges; 
    $order_details['discount'] = $order->discount; 
    $order_details['order_amount'] = $order->order_amount; 


    $shipping_details['shipping_fname'] = $order->shipping_fname;
    $shipping_details['shipping_lname'] = $order->shipping_lname;
    $shipping_details['shipping_address'] = $order->shipping_address;
    $shipping_details['shipping_address_2'] = $order->shipping_address_2;
    $shipping_details['shipping_phone'] =  $order->shipping_phone;
    $shipping_details['shipping_city'] =  $order->shipping_city;
    $shipping_details['shipping_state'] =  $order->shipping_state;
    $shipping_details['shipping_country'] =  $order->shipping_country;
    $shipping_details['shipping_company_name'] =  $order->shipping_company_name;
    $shipping_details['shipping_zip'] =  $order->shipping_zip;

    $billing_details['billing_fname'] = $order->billing_fname;
    $billing_details['billing_lname'] = $order->billing_lname;
    $billing_details['billing_address'] = $order->billing_address;
    $billing_details['billing_address_2'] = $order->billing_address_2;
    $billing_details['billing_phone'] =  $order->billing_phone;
    $billing_details['billing_state'] =  $order->billing_state;
    $billing_details['billing_city'] =  $order->billing_city;
    $billing_details['billing_country'] =  $order->billing_country;
    $billing_details['billing_company_name'] =  $order->billing_company_name;
    $billing_details['billing_zip'] =  $order->billing_zip;
    $billing_details['billing_gst_number'] =  $order->billing_gst_number;
    

        $warehouse = false;
        $rtowarehouse = false;
        $this->load->library('shipping_lib');
        $shipping = $this->shipping_lib->getByOrderID($order->id);
        $courier = false;
        if (!empty($shipping)) {
            //get courioer details
            $this->load->library('courier_lib');
            $courier = $this->courier_lib->getByCourierid($shipping->courier_id);

            $courier_details['courier_name'] =  $courier->name;
            $courier_details['awb'] =  $shipping->awb_number;
            $courier_details['esenstial'] = 'No';
            //get warehouse details
            $this->load->library('warehouse_lib');
            if ($shipping->warehouse_id == '0') {
                $warehouse = $this->warehouse_lib->getUserWarehouse($order->user_id);
               
            } else {
                $warehouse = $this->warehouse_lib->getByWarehousID($shipping->warehouse_id);
                $rtowarehouse = $this->warehouse_lib->getByWarehousID($shipping->rto_warehouse_id);
            }
        }

        $products = $this->orders_lib->getOrderProducts($order->id);
        $return['order_details'] = $order_details;
        $return['courier_details'] = $courier_details;
        $return['warehouse_details'] = $warehouse;
        $return['rto_warehouse_details'] = $rtowarehouse;
        $return['products'] = $products;
        $return['shipping_details'] = $shipping_details;
        $return['billing_details'] = $billing_details;

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }

    function create_post()
    {

        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_number',
                'label' => 'Order Number',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]',
            ),
            array(
                'field' => 'shipping_name',
                'label' => 'Shipping First Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'shipping_company_name',
                'label' => 'Shipping Company Name',
                'rules' => 'trim',
            ),
            array(
                'field' => 'shipping_address_1',
                'label' => 'Shipping Address 1',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'shipping_address_2',
                'label' => 'Shipping Address 2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'shipping_city',
                'label' => 'Shipping City',
                'rules' => 'trim',
            ),
            array(
                'field' => 'shipping_state',
                'label' => 'Shipping State',
                'rules' => 'trim',
            ),
            array(
                'field' => 'shipping_pincode',
                'label' => 'Shipping Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'shipping_phone',
                'label' => 'Shipping Phone Number',
                'rules' => 'trim|required|exact_length[10]|numeric',
            ),
            array(
                'field' => 'billing_name',
                'label' => 'Billing Customer First Name',
                'rules' => 'trim',
            ),
            array(
                'field' => 'billing_company_name',
                'label' => 'Billing Company Name',
                'rules' => 'trim',
            ),
            array(
                'field' => 'billing_address_1',
                'label' => 'Billing Address 1',
                'rules' => 'trim',
            ),
            array(
                'field' => 'billing_address_2',
                'label' => 'Billing Address 2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'billing_city',
                'label' => 'Billing City',
                'rules' => 'trim',
            ),
            array(
                'field' => 'billing_ state',
                'label' => 'Billing State',
                'rules' => 'trim',
            ),
            array(
                'field' => 'billing_pincode',
                'label' => 'Billing Pincode',
                'rules' => 'trim|exact_length[6]|numeric',
            ),
            array(
                'field' => 'billing_phone',
                'label' => 'Billing Phone Number',
                'rules' => 'trim|exact_length[10]|numeric',
            ),
            array(
                'field' => 'billing_gst_number',
                'label' => 'Billing GST Number',
                'rules' => 'trim|exact_length[15]',
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'length',
                'label' => 'Length',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'height',
                'label' => 'Height',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'width',
                'label' => 'Width',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'shipping_charges',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'cod_charges',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'discount',
                'label' => 'Discount',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'products[0][product_name]',
                'label' => 'product name',
                'rules' => 'trim|required',
            ), array(
                'field' => 'products[0][product_price]',
                'label' => 'product price',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ), array(
                'field' => 'products[0][product_qty]',
                'label' => 'product qty',
                'rules' => 'trim|required|numeric|greater_than[0]',
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_product = array();
            $order_total = 0;
            $products = $input_data['products'];
            foreach ($products as $product) {
                if (!empty($product['product_name']) && !empty($product['product_qty']) && !empty($product['product_price'])) {
                    $save_product[] = array(
                        'product_name' => $product['product_name'],
                        'product_qty' => $product['product_qty'],
                        'product_sku' => $product['product_sku'],
                        'product_price' => $product['product_price']
                    );
                    // $order_total += $product['product_qty'] * $product['product_price'];
                    $order_total += $product['product_price'];
                } else {
                    continue;
                }
            }
            $shipping_charges = isset($input_data['shipping_charges']) ? $input_data['shipping_charges'] : '0';
            $cod_charges = isset($input_data['cod_charges']) ? $input_data['cod_charges'] : '0';
            $discount = isset($input_data['discount']) ? $input_data['discount'] : '0';
            $order_total = $order_total + $shipping_charges + $cod_charges - $discount;
            $order_save = array(
                'order_id' => $input_data['order_number'],
                'order_amount' => $order_total,
                'order_payment_type' =>  isset($input_data['payment_method']) ? $input_data['payment_method'] : '',
                'billing_fname' =>  isset($input_data['billing_fname']) ? $input_data['billing_fname'] : '',
                'billing_lname' => isset($input_data['billing_lname']) ? $input_data['billing_lname'] : '',
                'billing_company_name' => isset($input_data['billing_company_name']) ? $input_data['billing_company_name'] : '',
                'billing_address' =>  isset($input_data['billing_address_1']) ? $input_data['billing_address_1'] : '',
                'billing_address_2' =>  isset($input_data['billing_address_2']) ? $input_data['billing_address_2'] : '',
                'billing_phone' =>  isset($input_data['billing_phone']) ? $input_data['billing_phone'] : '',
                'billing_city' =>  isset($input_data['billing_city']) ? $input_data['billing_city'] : '',
                'billing_state' =>  isset($input_data['billing_state']) ? $input_data['billing_state'] : '',
                'billing_country' => 'India',
                'billing_zip' =>  isset($input_data['billing_pincode']) ? $input_data['billing_pincode'] : '',
                'billing_gst_number' => isset($input_data['billing_gst_number']) ? $input_data['billing_gst_number'] : '',
                'shipping_fname' => isset($input_data['shipping_name']) ? $input_data['shipping_name'] : '',
                'shipping_lname' => isset($input_data['shipping_lname']) ? $input_data['shipping_lname'] : '',
                'shipping_company_name' => isset($input_data['shipping_company_name']) ? $input_data['shipping_company_name'] : '',
                'shipping_address' => isset($input_data['shipping_address_1']) ? $input_data['shipping_address_1'] : '',
                'shipping_address_2' => isset($input_data['shipping_address_2']) ? $input_data['shipping_address_2'] : '',
                'shipping_phone' => isset($input_data['shipping_phone']) ? $input_data['shipping_phone'] : '',
                'shipping_city' => isset($input_data['shipping_city']) ? $input_data['shipping_city'] : '',
                'shipping_state' => isset($input_data['shipping_state']) ? $input_data['shipping_state'] : '',
                'shipping_country' => 'India',
                'shipping_zip' => isset($input_data['shipping_pincode']) ? $input_data['shipping_pincode'] : '',
                'package_weight' => (!empty($input_data['weight']) && floor($input_data['weight'] / 500) >= 1) ? $input_data['weight'] : 500,
                'package_length' => isset($input_data['length']) ? $input_data['length'] : '',
                'package_height' => isset($input_data['height']) ? $input_data['height'] : '',
                'package_breadth' => isset($input_data['breadth']) ? $input_data['breadth'] : '',
                'shipping_charges' => $shipping_charges,
                'cod_charges' => $cod_charges,
                'discount' =>  $discount
            );
            $order_save['user_id'] =  $this->account_id;
            $order_save['order_date'] = time();
            $order_id = $this->orders_lib->insertOrder($order_save);
            if ($order_id) {

                foreach ($save_product as $single_product) {
                    $single_product['order_id'] = $order_id;
                    $this->orders_lib->insertProduct($single_product);
                }
            }

            $this->response([
                'status' => true,
                'data' => 'Order Saved successfully'
            ], 200);
        } else {

            $this->response([
                'status' => false,
                'message' => validation_errors()
            ], 404);
        }
    }
}
