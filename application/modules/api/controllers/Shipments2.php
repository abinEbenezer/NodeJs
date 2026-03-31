<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Shipments2 extends RestController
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
        $this->response([
            'status' => false,
            'message' => 'Please retry this endpoint (https://shipment.xpressbees.com)'
        ], 404);
        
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

    function index_post()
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
                'field' => 'consignee[name]',
                'label' => 'Consignee name',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee[company_name]',
                'label' => 'Consignee Company',
                'rules' => 'trim|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee[address]',
                'label' => 'Consignee Address',
                'rules' => 'trim|required|min_length[5]|max_length[200]',
            ),
            array(
                'field' => 'consignee[address_2]',
                'label' => 'Consignee Address 2',
                'rules' => 'trim|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'consignee[city]',
                'label' => 'Consignee City',
                'rules' => 'trim|required|min_length[1]|max_length[40]',
            ),
            array(
                'field' => 'consignee[state]',
                'label' => 'Consignee State',
                'rules' => 'trim|required|min_length[1]|max_length[40]',
            ),
            // array(
            //     'field' => 'consignee[country]',
            //     'label' => 'Consignee Country',
            //     'rules' => 'trim|min_length[1]|max_length[40]',
            // ),
            array(
                'field' => 'consignee[pincode]',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|integer',
            ),
            array(
                'field' => 'consignee[phone]',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]|integer',
            ),

            //order details

            array(
                'field' => 'order_number',
                'label' => 'Order Number',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'payment_type',
                'label' => 'Payment Type',
                'rules' => 'trim|required|in_list[cod,prepaid,reverse]',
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
            array(
                'field' => 'order_amount',
                'label' => 'Order Total',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'is_rto_different',
                'label' => 'is_rto_different',
                'rules' => 'trim|in_list[yes,no]',
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|integer|greater_than[0]',
            ),
            //pickup warehoue details
            array(
                'field' => 'pickup[warehouse_name]',
                'label' => 'Pickup Warehouse Name',
                'rules' => 'trim|required|min_length[3]|max_length[20]',
            ),
            array(
                'field' => 'pickup[name]',
                'label' => 'Pickup Contact Name',
                'rules' => 'trim|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'pickup[address]',
                'label' => 'Pickup Address',
                'rules' => 'trim|required|min_length[5]|max_length[200]',
            ),
            array(
                'field' => 'pickup[address_2]',
                'label' => 'Pickup Address 2',
                'rules' => 'trim|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'pickup[city]',
                'label' => 'Pickup City',
                'rules' => 'trim|required|min_length[1]|max_length[40]',
            ),
            array(
                'field' => 'pickup[state]',
                'label' => 'Pickup State',
                'rules' => 'trim|required|min_length[1]|max_length[40]',
            ),
            array(
                'field' => 'pickup[pincode]',
                'label' => 'Pickup Pincode',
                'rules' => 'trim|required|exact_length[6]|integer',
            ),
            array(
                'field' => 'pickup[phone]',
                'label' => 'Pickup Phone',
                'rules' => 'trim|required|exact_length[10]|integer',
            ),
            array(
                'field' => 'pickup[gst_number]',
                'label' => 'GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric',
            ),

            //order items
            array(
                'field' => 'order_items[]',
                'label' => 'Order Items',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'request_auto_pickup',
                'label' => 'Request auto pickup',
                'rules' => 'trim|in_list[yes,no]',
            ),
            array(
                'field' => 'collectable_amount',
                'label' => 'Collectable Amount',
                'rules' => 'trim|required|numeric',
            ),
        );

        $rto_different = false;
        if (!empty($input_data['is_rto_different']) && $input_data['is_rto_different'] == 'yes') {
            $rto_different = true;
            $rto_rules = array( //rto details
                array(
                    'field' => 'rto[warehouse_name]',
                    'label' => 'RTO Warehouse Name',
                    'rules' => 'trim|required|min_length[3]|max_length[20]',
                ),
                array(
                    'field' => 'rto[name]',
                    'label' => 'RTO Contact Name',
                    'rules' => 'trim|required|min_length[1]|max_length[200]',
                ),
                array(
                    'field' => 'rto[address]',
                    'label' => 'RTO Address',
                    'rules' => 'trim|required|min_length[5]|max_length[200]',
                ),
                array(
                    'field' => 'rto[address_2]',
                    'label' => 'RTO Address 2',
                    'rules' => 'trim|min_length[1]|max_length[200]',
                ),
                array(
                    'field' => 'rto[city]',
                    'label' => 'RTO City',
                    'rules' => 'trim|required|min_length[1]|max_length[40]',
                ),
                array(
                    'field' => 'rto[state]',
                    'label' => 'RTO State',
                    'rules' => 'trim|required|min_length[1]|max_length[40]',
                ),
                array(
                    'field' => 'rto[pincode]',
                    'label' => 'RTO Pincode',
                    'rules' => 'trim|required|exact_length[6]|integer',
                ),
                array(
                    'field' => 'rto[phone]',
                    'label' => 'RTO Phone',
                    'rules' => 'trim|required|exact_length[10]|integer',
                ),
                array(
                    'field' => 'rto[gst_number]',
                    'label' => 'RTO GST Number',
                    'rules' => 'trim|exact_length[15]|alpha_numeric',
                ),
            );

            $config = array_merge($config, $rto_rules);
        }

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        if (empty($input_data['order_items']) || !is_array($input_data['order_items'])) {
            $this->response([
                'status' => false,
                'message' => 'Order Items are required',
            ], 404);
        }

        if(strtolower($input_data['payment_type']) == 'prepaid' && $input_data['collectable_amount'] > 0){
            $this->response([
                'status' => false,
                'message' => 'Incase prepaid, collectable amount should be zero',
            ], 404);
        }
        if (strtolower($input_data['payment_type']) == 'cod' && $input_data['collectable_amount'] == 0) {
            $this->response([
                'status' => false,
                'message' => 'Incase COD, collectable amount is required',
            ], 404);
        }

        if (!preg_match('/^\S.*\S$/', $input_data['consignee']['pincode'])) {
            $this->response([
                'status' => false,
                'message' => 'The Consignee Pincode field have only numbers. No whitespace allowed.',
            ], 404);
        }

        $this->load->library('pincode_lib'); 
        if (!$pincode_service = $this->pincode_lib->checkPincodeServiceByCourier($input_data['consignee']['pincode'], $input_data['courier_id'], $input_data['payment_type'])) {
            $this->response([
                'status' => false,
                'message' => 'Pincode not serviceable.',
            ], 404);
        }

        if (!$pincode_service = $this->pincode_lib->checkPickupServiceByCourier($input_data['pickup']['pincode'], $input_data['courier_id'])) {
            $this->response([
                'status' => false,
                'message' => 'Pickup not available.',
            ], 404);
        }
        

        foreach ($input_data['order_items'] as  $p_key => $product) {
            if (empty($product['name'])) {
                $this->response([
                    'status' => false,
                    'message' => 'Item name is required',
                ], 404);
            }
            if (empty($product['qty']) || !is_numeric($product['qty'])) {
                $this->response([
                    'status' => false,
                    'message' => 'item qty is required',
                ], 404);
            }
            $input_data['order_items'][$p_key]['qty'] = (int) $product['qty'];
            if (empty($product['price']) || !is_numeric($product['price'])) {
                $this->response([
                    'status' => false,
                    'message' => 'item price is required',
                ], 404);
            }
            $input_data['order_items'][$p_key]['price'] = (float) $product['price'];
        }
        $order_total = $input_data['order_amount'];
        $shipping_charges=  isset($input_data['shipping_charges']) ? $input_data['shipping_charges'] : '0';
        $cod_charges=  isset($input_data['cod_charges']) ? $input_data['cod_charges'] : '0';
        $discount= isset($input_data['discount']) ? $input_data['discount'] : '0';
        $total_amonut=($order_total+$shipping_charges+$cod_charges)-$discount;

        if (strtolower($input_data['payment_type']) == 'cod' && $input_data['collectable_amount'] > $total_amonut) {
            $this->response([
                'status' => false,
                'message' => 'Collectable amount should be less than or equal to order amount',
            ], 404);
        }

        $collectibleAmount = 0;
        if(strtolower($input_data['payment_type']) == 'cod'){
            if($input_data['collectable_amount'] > 0){
               $collectibleAmount = $input_data['collectable_amount'];
            }else{
                $collectibleAmount = $total_amonut;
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
        {
            $this->response([
                'status' => false,
                'message' => 'Courrier id is missing',
            ], 404);
        }

        $order_data = array();
        $order_items =  isset($input_data['order_items']) ? $input_data['order_items'] : array();
        $consignee =  isset($input_data['consignee']) ? $input_data['consignee'] : array();
        $pickup_warehouse =  isset($input_data['pickup']) ? $input_data['pickup'] : array();
        $rto_warehouse =  isset($input_data['rto']) ? $input_data['rto'] : array();

        $pickup_warehouse_id  = $this->matchWarehouse($pickup_warehouse);
        if ($rto_different) {
            $rto_warehouse_id  = $this->matchWarehouse($rto_warehouse);
        } else {
            $rto_warehouse_id =  $pickup_warehouse_id;
        }


        if (strtolower($input_data['payment_type']) == 'cod') {
            $order_data['payment_type'] = 'COD';
        }


        $order_save = array(
            'user_id' => $this->account_id,
            'order_date' => time(),
            'order_id' => isset($input_data['order_number']) ? $input_data['order_number'] : '',
            'order_amount' => $total_amonut,
            'shipping_charges' => $shipping_charges,
            'cod_charges' => $cod_charges,
            'discount' => $discount,
            'order_payment_type' => isset($input_data['payment_type']) ? $input_data['payment_type'] : 'COD',
            'shipping_fname' => isset($consignee['name']) ? $consignee['name'] : '',
            'shipping_lname' => '',
            'shipping_address' => isset($consignee['address']) ? $consignee['address'] : '',
            'shipping_address_2' => isset($consignee['address_2']) ? $consignee['address_2'] : '',
            'shipping_phone' => isset($consignee['phone']) ? $consignee['phone'] : '',
            'shipping_city' => isset($consignee['city']) ? $consignee['city'] : '',
            'shipping_state' => isset($consignee['state']) ? $consignee['state'] : '',
            'shipping_country' => 'India',
            'shipping_zip' => isset($consignee['pincode']) ? $consignee['pincode'] : '',
            'package_weight' => isset($input_data['package_weight']) ? ((floor($input_data['package_weight'] / 500) >= 1) ? $input_data['package_weight'] : 500) : 500,
            'package_length' => isset($input_data['package_length']) ? $input_data['package_length'] : '',
            'package_breadth' => isset($input_data['package_breadth']) ? $input_data['package_breadth'] : '',
            'package_height' => isset($input_data['package_height']) ? $input_data['package_height'] : '',
            'order_source' => 'api',
            'collectable_amount' =>  $collectibleAmount
        );

        $order_id = $this->orders_lib->insertOrder($order_save);

        foreach ($order_items as $single_product) {
            $product_save = array(
                'order_id' => $order_id,
                'product_name' => $single_product['name'],
                'product_qty' => $single_product['qty'],
                'product_price' => $single_product['price'],
                'product_sku' => !empty($single_product['sku']) ? $single_product['sku'] : '',
            );
            
            $this->orders_lib->insertProduct($product_save);
        }
        
        $awb_data = $this->orders_lib->shipAPIOrder($order_id, $this->account_id, $pickup_warehouse_id, $rto_warehouse_id, $input_data['courier_id']);

        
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

        $manifest = '';
        if (!empty($input_data['request_auto_pickup']) && $input_data['request_auto_pickup'] == "yes") {
            $shipment_ids = array($shipment->shipping_id);
            $pickup_ids[] = $this->shipping_lib->schedulePickup($this->account_id, $shipment_ids);
            // pr($pickup_ids,1);
            if (!empty($pickup_ids)) {

                $this->load->library('pickups_lib');
                $manifest = $this->pickups_lib->download_manifest($pickup_ids, $this->account_id);
            }
        }

        $fwd_destination_code = $this->shipping_lib->getFwdDestinationCode($input_data['courier_id'],$consignee['pincode']);

        $return = array(
            'order_id' => $order_id,
            'shipment_id' => (int)$shipment->shipping_id,
            'awb_number' => $shipment->awb_number,
            'courier_id' => $shipment->courier_id,
            'courier_name' => $shipment->display_name,
            'status' => $shipment->ship_status,
            'additional_info' => $shipment->shipment_info_1,
            'payment_type' => strtolower($shipment->order_payment_type),
            "fwd_destination_code" =>!empty($fwd_destination_code) ? $fwd_destination_code : '',
            'label' => $label,
            'manifest' => $manifest
        );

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

        $existing_warehouse = $this->warehouse_lib->getUserWarehouseByName($this->account_id, trim($warehouse['warehouse_name']),$warehouse);

        
//         echo  strtolower(trim($existing_warehouse->name) .'=='. strtolower(trim($warehouse['warehouse_name'])));
//         echo "<br />";
//         echo strtolower(trim($existing_warehouse->contact_name) .'=='. strtolower(trim($warehouse['name'])));
//         echo "<br />";
//         echo strtolower(trim($existing_warehouse->phone) .'=='.  strtolower(trim($warehouse['phone'])));
//         echo "<br />";
//         echo strtolower(trim($existing_warehouse->city).'=='. strtolower(trim($warehouse['city'])));
//         echo "<br />";
//         echo strtolower(trim($existing_warehouse->state).'=='.  strtolower(trim($warehouse['state'])));
//         echo "<br />";
//         echo strtolower(trim($existing_warehouse->zip) .'=='.  strtolower(trim($warehouse['pincode'])));



// pr($warehouse,1);
        if ($existing_warehouse) {
            //match all keys with the posted data
            if (
                strtolower(trim($existing_warehouse->name)) == strtolower(trim($warehouse['warehouse_name'])) &&
                strtolower(trim($existing_warehouse->contact_name)) == strtolower(trim($warehouse['name'])) &&
                strtolower(trim($existing_warehouse->phone)) ==  strtolower(trim($warehouse['phone'])) &&
                strtolower(trim($existing_warehouse->city)) ==  strtolower(trim($warehouse['city'])) &&
                strtolower(trim($existing_warehouse->state)) ==  strtolower(trim($warehouse['state'])) &&
                strtolower(trim($existing_warehouse->zip)) ==  strtolower(trim($warehouse['pincode']))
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

        $new_id = $this->warehouse_lib->create($save);
        $this->warehouse_lib->createUpdateWarehouseWithCourier($new_id);

        return $new_id;
    }

    function track_get($awb = false)
    {

        $this->form_validation->set_data(array('awb' => $awb));
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'awb',
                'label' => 'AWB Number',
                'rules' => 'trim|alpha_dash|min_length[1]|max_length[20]|required',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $filters = array(
            'awb_number' => $awb,
            'user_id' => $this->account_id
        );

        $return = array();
        $results = $this->shipping_lib->getAPIShipments($filters);
        if (empty($results))
            $this->response([
                'status' => false,
                'message' => 'Record not found'
            ], 400);

        $return = $results[0];
        if (!empty($return['awb_number'])) {
            //attach tracking details to this shipment
            $this->load->library('tracking_lib');
            $tracking = $this->tracking_lib->getByAWB($return['awb_number']);
            
            if (!empty($return['rto_awb'])) {
                $rto_tracking = $this->tracking_lib->getByAWB($return['rto_awb']);

                if (!empty($rto_tracking)) {
                    $tracking = array_merge($tracking, $rto_tracking);
                }
            }


            array_multisort(array_column($tracking, 'event_time'), SORT_DESC, $tracking);

            $history = array();

            if (!empty($tracking)) {
                foreach ($tracking as $trk) {

                    switch ($trk->ship_status) {
                        case 'pending pickup':
                            $status_code = 'PP';
                            break;
                        case 'in tranist':
                            $status_code = 'IT';
                            break;
                        case 'exception':
                            $status_code = 'EX';
                            break;
                        case 'out for delivery':
                            $status_code = 'OFD';
                            break;
                        case 'delivered':
                            $status_code = 'DL';
                            break;
                        case 'lost':
                            $status_code = 'LT';
                            break;
                        case 'damaged':
                            $status_code = 'DG';
                            break;
                        case 'rto':
                            $status_code = 'RT';
                            break;
                        case 'rto in transit':
                            $status_code = 'RT-IT';
                            break;
                        case 'rto lost':
                            $status_code = 'RT-LT';
                            break;
                        case 'rto damaged':
                            $status_code = 'RT-DG';
                            break;
                        case 'rto delivered':
                            $status_code = 'RT-DL';
                            break;
                        default:
                            $status_code = 'N/A';
                    }
                    $history[] = array(
                        'status_code' => $status_code,
                        'location' => $trk->location,
                        'event_time' => date('Y-m-d H:i', $trk->event_time),
                        'message' => $trk->message
                    );
                }
            }
            $return['history'] = $history;
        }

        $this->response([
            'status' => true,
            'data' => $return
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
                'field' => 'awbs[]',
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

        $awbs = $input_data['awbs'];
        if (empty($awbs) || !is_array($awbs))
            $this->response([
                'status' => false,
                'message' => 'Please send awbs in array format.'
            ], 404);

        if (count($awbs) > 100)
            $this->response([
                'status' => false,
                'message' => 'Only 100 AWBs are allowed'
            ], 404);


        //get awb records from DB
        $shipments = $this->shipping_lib->getByAWBsMultipleWithUserID($this->account_id, $awbs);

        if (empty($shipments))
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);

        $shipment_ids = array_column($shipments, 'id');
        $pickup_ids = $this->shipping_lib->schedulePickup($this->account_id, $shipment_ids);
        
        if (empty($pickup_ids))
            $this->response([
                'status' => false,
                'message' => $this->shipping_lib->get_error(),
            ], 404);

        //now generate manifest for all these shipments
        $this->load->library('pickups_lib');

        $manifest = $this->pickups_lib->download_manifest(array($pickup_ids), $this->account_id);

        $this->response([
            'status' => true,
            'data' => $manifest,
        ], 200);
    }

    function cancel_post()
    {

        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);


        $this->form_validation->set_data($input_data);


        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'awb',
                'label' => 'awb',
                'rules' => 'trim|required|alpha_dash',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $awb = $input_data['awb'];

        $shipment = $this->shipping_lib->getByAWB($awb, $this->account_id);
        if (empty($shipment))
            $this->response([
                'status' => false,
                'message' => 'No records found',
            ], 404);

        if (!$this->shipping_lib->cancelShipment($shipment->id, $this->account_id)) {
            $this->response([
                'status' => false,
                'message' => $this->shipping_lib->get_error(),
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'message' => 'Shipment Cancelled',
            ], 200);
        }
    }
}
