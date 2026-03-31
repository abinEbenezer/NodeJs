<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Unicommerce extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();

        $this->load->library('orders_lib');
        $this->load->library('shipping_lib');
    }

    function getJWTFromRequest(): string
    {
        $authenticationHeader = $this->input->get_request_header('Authorization');
        if (is_null($authenticationHeader)) { //JWT is absent
            throw new Exception('Missing or invalid Token in request');
        }


        if (empty($authenticationHeader)) { //JWT is absent
            throw new Exception('Missing or invalid Token in request');
        }

        return $authenticationHeader;
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $token = $this->getJWTFromRequest();

            $api_data = $this->jwt_lib->validateJWTToken($token);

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

    function waybill_post()
    {
        $this->load->library('warehouse_lib');

        $this->load->library('courier_lib');

        $this->load->library('autoload_lib_sellers');

        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $this->form_validation->set_message('required', '%s is required');

        $config = array(
            array(
                'field' => 'returnShipmentFlag',
                'label' => 'Shipment Flag',
                'rules' => 'trim|required|in_list[false,true]',
            ),
            array(
                'field' => 'Shipment[code]',
                'label' => 'Shipment code',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'Shipment[orderCode]',
                'label' => 'Shipment order code',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'Shipment[orderDate]',
                'label' => 'Shipment order date',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Shipment[fullFilllmentTat]',
                'label' => 'Shipment fullFilllmentTat',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Shipment[weight]',
                'label' => 'Shipment weight',
                'rules' => 'trim|required|integer|min_length[1]',
            ),
            array(
                'field' => 'Shipment[height]',
                'label' => 'Shipment height',
                'rules' => 'trim|required|integer|min_length[1]',
            ),
            array(
                'field' => 'Shipment[length]',
                'label' => 'Shipment length',
                'rules' => 'trim|required|integer|min_length[1]',
            ),
            array(
                'field' => 'Shipment[breadth]',
                'label' => 'Shipment breadth',
                'rules' => 'trim|required|integer|min_length[1]',
            ),
            array(
                'field' => 'deliveryAddressDetails[name]',
                'label' => 'Receiver name',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'deliveryAddressDetails[email]',
                'label' => 'Receiver email',
                'rules' => 'trim|valid_email',
            ),
            array(
                'field' => 'deliveryAddressDetails[phone]',
                'label' => 'Receiver Contact no.',
                'rules' => 'trim|integer|required|min_length[10]|max_length[10]',
            ),
            array(
                'field' => 'deliveryAddressDetails[address1]',
                'label' => 'Receiver Address 1.',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'deliveryAddressDetails[address2]',
                'label' => 'Receiver Address 1.',
                'rules' => 'trim|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'deliveryAddressDetails[pincode]',
                'label' => 'Receiver pincode.',
                'rules' => 'trim|required|integer|min_length[6]|max_length[6]',
            ),
            array(
                'field' => 'deliveryAddressDetails[city]',
                'label' => 'Receiver Address 1.',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'deliveryAddressDetails[state]',
                'label' => 'Receiver state.',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'deliveryAddressDetails[country]',
                'label' => 'Receiver country.',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'pickupAddressDetails[name]',
                'label' => 'Sender name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'pickupAddressDetails[phone]',
                'label' => 'Sender Contact no.',
                'rules' => 'trim|required|integer|min_length[10]|max_length[10]',
            ),
            array(
                'field' => 'pickupAddressDetails[address1]',
                'label' => 'Sender Address.',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'pickupAddressDetails[email]',
                'label' => 'Sender email',
                'rules' => 'trim|valid_email',
            ),
            array(
                'field' => 'pickupAddressDetails[pincode]',
                'label' => 'Sender pincode.',
                'rules' => 'trim|required|integer|min_length[6]|max_length[6]',
            ),
            array(
                'field' => 'pickupAddressDetails[city]',
                'label' => 'Sender Address 1.',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'pickupAddressDetails[state]',
                'label' => 'Sender state.',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'pickupAddressDetails[country]',
                'label' => 'Sender country.',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'currencyCode',
                'label' => 'Currency code',
                'rules' => 'trim|required|min_length[3]',
            ),
            array(
                'field' => 'paymentMode',
                'label' => 'Payment mode',
                'rules' => 'trim|required|in_list[cod,COD,PREPAID,prepaid]',
            ),
            array(
                'field' => 'totalAmount',
                'label' => 'Total Amount',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'collectableAmount',
                'label' => 'Amount to be collected at time of delivery',
                'rules' => 'trim|required|numeric',
            ),

        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        if (empty($input_data['Shipment']['items']) || !is_array($input_data['Shipment']['items'])) {
            $this->response([
                'status' => false,
                'message' => 'Order Items are required',
            ], 404);
        }
        foreach ($input_data['Shipment']['items'] as  $p_key => $product) {
            if (empty($product['name'])) {
                $this->response([
                    'status' => false,
                    'message' => 'Item name is required',
                ], 404);
            }
            if (empty($product['description'])) {
                $this->response([
                    'status' => false,
                    'message' => 'Item description is required',
                ], 404);
            }
            if (empty($product['quantity']) || !is_numeric($product['quantity'])) {
                $this->response([
                    'status' => false,
                    'message' => 'Item quantity is required',
                ], 404);
            }
        }

        $this->load->library('wallet_lib');

        if (!$this->wallet_lib->checkUserCanShip($this->account_id)) {
            $this->response([
                'status' => false,
                'message' => 'Wallet balance is low.',
            ], 404);
        }

        if (empty($input_data['courier_id']))
            $input_data['courier_id'] = 'autoship';

        $order_data = array();
        $order_items =  isset($input_data['Shipment']['items']) ? $input_data['Shipment']['items'] : array();
        $consignee =  isset($input_data['deliveryAddressDetails']) ? $input_data['deliveryAddressDetails'] : array();
        $pickup_warehouse =  isset($input_data['pickupAddressDetails']) ? $input_data['pickupAddressDetails'] : array();
        $pickup_warehouse_id  = $this->matchWarehouse($pickup_warehouse);
        if (strtolower($input_data['paymentMode']) == 'cod') {
            $order_data['paymentMode'] = 'COD';
        }

        
        $order_save = array(
            'user_id' => $this->account_id,
            'order_date' => time(),
            'order_id' => isset($input_data['Shipment']['orderCode']) ? $input_data['Shipment']['orderCode'] : '',
            'order_amount' => isset($input_data['totalAmount']) ? $input_data['totalAmount'] : '0',
            'shipping_charges' => isset($input_data['shipping_charges']) ? $input_data['shipping_charges'] : '0',
            'cod_charges' => isset($input_data['cod_charges']) ? $input_data['cod_charges'] : '0',
            'discount' => isset($input_data['discount']) ? $input_data['discount'] : '0',
            'order_payment_type' => isset($input_data['paymentMode']) ? $input_data['paymentMode'] : 'COD',
            'shipping_fname' => isset($consignee['name']) ? $consignee['name'] : '',
            'shipping_lname' => '',
            'shipping_address' => isset($consignee['address1']) ? $consignee['address1'] : '',
            'shipping_address_2' => isset($consignee['address2']) ? $consignee['address2'] : '',
            'shipping_phone' => isset($consignee['phone']) ? $consignee['phone'] : '',
            'shipping_city' => isset($consignee['city']) ? $consignee['city'] : '',
            'shipping_state' => isset($consignee['state']) ? $consignee['state'] : '',
            'shipping_country' => isset($consignee['country']) ? $consignee['country'] : '',
            'shipping_zip' => isset($consignee['pincode']) ? $consignee['pincode'] : '',
            'package_weight' => isset($input_data['Shipment']['weight']) ? ((floor($input_data['Shipment']['weight'] / 500) >= 1) ? $input_data['Shipment']['weight'] : 500) : 500,
            'package_length' => isset($input_data['Shipment']['length']) ? ($input_data['Shipment']['length'] / 10) : '',
            'package_breadth' => isset($input_data['Shipment']['breadth']) ? ($input_data['Shipment']['breadth'] / 10) : '',
            'package_height' => isset($input_data['Shipment']['height']) ? ($input_data['Shipment']['height'] / 10) : '',
            'order_source' => 'api'
        );

        $order_id = $this->orders_lib->insertOrder($order_save);

        foreach ($order_items as $single_product) {
            $product_save = array(
                'order_id' => $order_id,
                'product_name' => $single_product['name'],
                'product_qty' =>  isset($single_product['quantity']) ? $single_product['quantity'] : '1',
                'product_price' => isset($single_product['price']) ? $single_product['price'] : '0',
                'product_sku' => !empty($single_product['sku']) ? $single_product['sku'] : '',
            );

            $this->orders_lib->insertProduct($product_save);
        }
        $awb_data = $this->orders_lib->shipAPIOrder($order_id, $this->account_id, $pickup_warehouse_id, '', $input_data['courier_id']);
        if (!$awb_data) {
            $this->orders_lib->updateFulfillmentStatus($order_id, 'cancelled');
            $this->response([
                'status' => false,
                'message' => $this->orders_lib->get_error(),
            ], 404);
        }

        $shipment = $this->shipping_lib->getShipmentByID($awb_data['shipment_id']);
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->account_id);
        $label = $this->shipping_lib->generateLabel(array($shipment->shipping_id), $user->label_format, $this->account_id);
        $this->response([
            'status' => "SUCCESS",
            'waybill' => $shipment->awb_number,
            'courierName' => $shipment->display_name,
            'shippingLabel' => $label,
        ], 200);
    }

    private function matchWarehouse($warehouse = array())
    {
        if (empty($warehouse['name']))
            return false;

        $existing_warehouse = $this->warehouse_lib->getUserWarehouseByName($this->account_id, $warehouse['name']);

        if ($existing_warehouse) {
            //match all keys with the posted data
            if (
                strtolower($existing_warehouse->name == $warehouse['name']) &&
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
            'name' => $warehouse['name'],
            'contact_name' => $warehouse['name'],
            'phone' => $warehouse['phone'],
            'address_1' => $warehouse['address1'],
            'address_2' => $warehouse['address2'],
            'city' => $warehouse['city'],
            'state' => $warehouse['state'],
            'country' => $warehouse['country'],
            'zip' => $warehouse['pincode'],
            'gst_number' => !empty($warehouse['gst_number']) ? $warehouse['gst_number'] : '',
            'active' => '1'
        );

        $new_id = $this->warehouse_lib->create($save);
        $this->warehouse_lib->createUpdateWarehouseWithCourier($new_id);

        return $new_id;
    }

    function waybillDetails_get()
    {
        $waybills_id = urldecode($this->input->get('waybills'));

        if(empty($waybills_id)){
            $this->response([
                'status' => false,
                'message' => 'Please send waybills.'
            ], 404);
        }
        $webills =explode(',',str_replace('"','',$waybills_id));

        //$input_json = $this->input->raw_input_stream;
      //  $input_data = json_decode($input_json, true);
      $input_data =array();

        $input_data['waybills'] = $webills;
        $this->form_validation->set_data($input_data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'waybills[]',
                'label' => 'waybills Numbers',
                'rules' => 'trim|required',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $awbs = $input_data['waybills'];
      
        if (empty($awbs) || !is_array($awbs))
            $this->response([
                'status' => false,
                'message' => 'Please send waybills in array format.'
            ], 404);

        if (count($awbs) > 100)
            $this->response([
                'status' => false,
                'message' => 'Only 100 waybills are allowed'
            ], 404);
        $returnawbs = array();
        
        if (!empty($awbs)) {
            foreach ($awbs as $awb) {
                $res = array();
                $return = '';
                 $filters = array(
                    'awb_number' => trim($awb),
                    'user_id' => $this->account_id
                );
                $results = $this->shipping_lib->getAPIShipments($filters);
                if (empty($results)) 
                    continue;

                    $return = $results[0];
                    $res['currentStatus'] = isset($return['status']) ? $return['status'] : '';
                    $res['waybill'] = isset($return['awb_number']) ? $return['awb_number'] : $awb;
                    $res['statusDate'] = isset($return['created']) ? date('d-F-Y h:i:s', strtotime($return['created'])) : '';
             
                $returnawbs[] = $res;
            }
        }
        $this->response([
            'status' => "SUCCESS",
            'waybillDetails' => $returnawbs
        ], 200);
    }

    function manifest_post()
    {


        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'awbNumbers[]',
                'label' => 'AWB Numbers',
                'rules' => 'trim|required',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $awbs = $input_data['awbNumbers'];
        if (empty($awbs) || !is_array($awbs))
            $this->response([
                'status' => false,
                'message' => 'Please send awbNumbers in array format.'
            ], 404);

        if (count($awbs) > 100)
            $this->response([
                'status' => false,
                'message' => 'Only 100 awbNumbers are allowed'
            ], 404);
        $shipments = $this->shipping_lib->getByAWBsMultipleWithUserID($this->account_id, $awbs);

        if (empty($shipments))
            $this->response([
                'message' => 'false',
                'message' => 'No records found'
            ], 404);

        $shipment_ids = array_column($shipments, 'id');
        $pickup_ids = $this->shipping_lib->schedulePickup($this->account_id, $shipment_ids);

        if (empty($pickup_ids))
            $this->response([
                'status' => false,
                'message' => $this->shipping_lib->get_error(),
            ], 404);
        $this->load->library('pickups_lib');

        $manifest = $this->pickups_lib->download_manifest($pickup_ids, $this->account_id);

        $this->response([
            'manifestNumber' => isset($shipment_ids[0]) ? (int)$shipment_ids[0] : '',
            'manifestDownloadUrl' => isset($manifest) ? $manifest : '',
        ], 201); 
    }
}
