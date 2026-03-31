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

        $this->methods['index_get']['limit'] = 10;
        $this->methods['cancel_post']['limit'] = 10;
        $this->methods['track_get']['limit'] = 100;
        $this->methods['pickup_post']['limit'] = 10;

        

        if (!empty($this->_apiuser))
            $this->account_id = $this->_apiuser->user_id;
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
            }else{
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

    //get all orders from the db. Default is 50
    function index_get_bin($id = false)
    {
        if ($id) {
            $this->getShipment($id);
            return;
        }
        $this->form_validation->set_data($this->input->get());
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'page',
                'label' => 'page',
                'rules' => 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            ),
            array(
                'field' => 'per_page',
                'label' => 'per_page',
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
                'rules' => 'trim|in_list[id,created]',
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
        $sort = 'desc';
        $sort_by = 'id';
        $from = '';
        $to = '';

        if (!empty($this->input->get('page'))) {
            $page = $this->input->get('page');
        }
        if (!empty($this->input->get('per_page'))) {
            $limit = $this->input->get('per_page');
        }

        if (!empty($this->input->get('sort'))) {
            $sort = $this->input->get('sort');
        }
        if (!empty($this->input->get('sort_by'))) {
            $sort_by = $this->input->get('sort_by');
        }

        if (!empty($this->input->get('from'))) {
            $from = strtotime(trim($this->input->get('from')) . ' 00:00:00');
        }
        if (!empty($this->input->get('to'))) {
            $to = strtotime(trim($this->input->get('to')) . ' 23:59:59');
        }



        $offset = $limit * ($page - 1);


        $filters = array(
            'user_id' => $this->account_id,
            'limit' => $limit,
            'offset' => $offset,
            'order_by' => $sort_by,
            'order_dir' => $sort,
            'start_date' => $from,
            'end_date' => $to
        );

        $return = array();
        $results = $this->shipping_lib->getAPIShipments($filters);
        $total_counts = $this->shipping_lib->countAPIShipments($filters);
        if (!empty($results))
            $return = $results;

        $this->response([
            'status' => true,
            'count' => (int)$total_counts,
            'data' => $return
        ], 200);
    }

    protected function getShipment_bin($id = false)
    {
        $this->form_validation->set_data(array('id' => $id));
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'trim|integer|min_length[1]|max_length[11]|required',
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
            'id' => $id,
            'user_id' => $this->account_id
        );

        $return = array();
        $results = $this->shipping_lib->getAPIShipments($filters);
        if (!empty($results))
            $return = $results[0];

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }

    function cancel_post_bin()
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

        if (!$this->shipping_lib->cancelShipment($order_id, $this->account_id)) {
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

    function pickups_post_bin()
    {
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'ids[]',
                'label' => 'ids[]',
                'rules' => 'trim|required',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $shipment_ids = $this->input->post('ids[]');



        if (!$this->shipping_lib->schedulePickup($this->account_id, $shipment_ids)) {
            $this->response([
                'status' => false,
                'message' => $this->shipping_lib->get_error(),
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'message' => 'Pickup Scheduled',
            ], 200);
        }
    }

    function label_post_bin()
    {
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'ids[]',
                'label' => 'ids[]',
                'rules' => 'trim|required',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $shipment_ids = $this->input->post('ids[]');

        $shipment_ids = explode(',', $shipment_ids);

        $this->load->library('user_lib');

        $user = $this->user_lib->getByID($this->account_id);

        if (!$pdf = $this->shipping_lib->generateLabel($shipment_ids, $user->label_format, $this->account_id)) {
            $this->response([
                'status' => false,
                'message' => 'Unable to generate label',
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'message' => $pdf,
            ], 200);
        }
    }


    function track_get_bin($id = false)
    {

        $this->form_validation->set_data(array('id' => $id));
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');


        $config = array(
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'trim|integer|min_length[1]|max_length[11]|required',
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
            'id' => $id,
            'user_id' => $this->account_id
        );

        $return = array();
        $results = $this->shipping_lib->getAPIShipments($filters);
        if (!empty($results))
            $return = $results[0];

        if (!empty($return['awb_number'])) {
            //attach tracking details to this shipment
            $this->load->library('tracking_lib');
            $tracking = $this->tracking_lib->getByAWB($return['awb_number']);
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
                        'event_time' => $trk->event_time,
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

    function track_awb_get_bin($awb = false)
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
                        'event_time' => $trk->event_time,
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

    function create_post_bin()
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
                'rules' => 'trim|required|min_length[1]|max_length[200]',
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
                'field' => 'order[order_number]',
                'label' => 'Order Number',
                'rules' => 'trim|required|min_length[1]|max_length[20]',
            ),
            array(
                'field' => 'order[payment_type]',
                'label' => 'Payment Type',
                'rules' => 'trim|required|in_list[cod,prepaid,reverse]',
            ),
            array(
                'field' => 'order[package_weight]',
                'label' => 'Package Weight',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[package_length]',
                'label' => 'Package Length',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[package_breadth]',
                'label' => 'Package Breadth',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[package_height]',
                'label' => 'Package Height',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[shipping_charges]',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[cod_charges]',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[discount]',
                'label' => 'Discount',
                'rules' => 'trim|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'order[total]',
                'label' => 'Order Total',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),

            //order items
            array(
                'field' => 'order_items[]',
                'label' => 'Order Items',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'pickup_warehouse_id',
                'label' => 'Pickup Warehouse ID',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'rto_warehouse_id',
                'label' => 'RTO Warehouse ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|integer|greater_than[0]',
            )

        );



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

        $warehouse = $this->warehouse_lib->getByID($input_data['pickup_warehouse_id']);

        if (empty($warehouse) || $warehouse->user_id != $this->account_id) {
            $this->response([
                'status' => false,
                'message' => 'Incorrect warehouse ID.',
            ], 404);
        }


        $this->load->library('wallet_lib');

        if (!$this->wallet_lib->checkUserCanShip($this->account_id)) {
            $this->response([
                'status' => false,
                'message' => 'Wallet balance is low.',
            ], 404);
        }


        if (empty($input_data['rto_warehouse_id']))
            $input_data['rto_Warehouse_id'] = $input_data['pickup_warehouse_id'];

        if (empty($input_data['courier_id']))
            $input_data['courier_id'] = 'autoship';


        $order_data =  isset($input_data['order']) ? $input_data['order'] : array();
        $order_items =  isset($input_data['order_items']) ? $input_data['order_items'] : array();
        $consignee =  isset($input_data['consignee']) ? $input_data['consignee'] : array();

        if (strtolower($order_data['payment_type']) == 'cod') {
            $order_data['payment_type'] = 'COD';
        }


        $order_save = array(
            'user_id' => $this->account_id,
            'order_date' => time(),
            'order_id' => isset($order_data['order_number']) ? $order_data['order_number'] : '',
            'order_amount' => isset($order_data['total']) ? $order_data['total'] : '0',
            'shipping_charges' => isset($order_data['shipping_charges']) ? $order_data['shipping_charges'] : '0',
            'cod_charges' => isset($order_data['cod_charges']) ? $order_data['cod_charges'] : '0',
            'discount' => isset($order_data['discount']) ? $order_data['discount'] : '0',
            'order_payment_type' => isset($order_data['payment_type']) ? $order_data['payment_type'] : 'COD',
            'shipping_fname' => isset($consignee['name']) ? $consignee['name'] : '',
            'shipping_lname' => '',
            'shipping_address' => isset($consignee['address']) ? $consignee['address'] : '',
            'shipping_address_2' => isset($consignee['address_2']) ? $consignee['address_2'] : '',
            'shipping_phone' => isset($consignee['phone']) ? $consignee['phone'] : '',
            'shipping_city' => isset($consignee['city']) ? $consignee['city'] : '',
            'shipping_state' => isset($consignee['state']) ? $consignee['state'] : '',
            'shipping_country' => 'India',
            'shipping_zip' => isset($consignee['pincode']) ? $consignee['pincode'] : '',
            'package_weight' => isset($order_data['package_weight']) ? ((floor($order_data['package_weight'] / 500) >= 1) ? $order_data['package_weight'] : 500) : 500,
            'package_length' => isset($order_data['package_length']) ? $order_data['package_length'] : '',
            'package_height' => isset($order_data['package_height']) ? $order_data['package_height'] : '',
            'package_breadth' => isset($order_data['package_breadth']) ? $order_data['package_breadth'] : '',
            'order_source' => 'api'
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

        $awb_data = $this->orders_lib->shipAPIOrder($order_id, $this->account_id, $input_data['pickup_warehouse_id'], $input_data['rto_warehouse_id'], $input_data['courier_id']);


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
}
