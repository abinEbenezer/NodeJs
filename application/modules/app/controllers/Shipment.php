<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Shipment extends RestController
{
    var $account_id = false;

    public function __construct()
    {

        parent::__construct('rest_app');

        $this->validateAPIToken();
        $this->load->library('shipping_lib');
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

        if (!empty($input_data)) {

            $this->form_validation->set_data($input_data);

            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'ship_status',
                    'label' => 'ship_status',
                    'rules' => 'trim|in_list[booked,processing,pending pickup,in transit,out for delivery,delivered,cancelled,lost,damaged,rto]'
                ),
                array(
                    'field' => 'pay_method',
                    'label' => 'pay_method',
                    'rules' => 'trim|in_list[cod,prepaid,reverse]'
                ),
                array(
                    'field' => 'rto_status',
                    'label' => 'rto_status',
                    'rules' => 'trim|in_list[in transit,delivered,lost,damaged]'
                ),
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
            $apply_filters['order_id'] = trim($input_data['order_id']);
        }

        if (!empty($input_data['courier_id'])) {
            $apply_filters['courier_id'] = trim($input_data['courier_id']);
        }

        if (!empty($input_data['search_query'])) {
            $apply_filters['search_query'] = trim($input_data['search_query']);
        }

        if (!empty($input_data['awb_no'])) {
            $apply_filters['awb_no'] = trim($input_data['awb_no']);
        }

        if (!empty($input_data['pay_method'])) {
            $apply_filters['pay_method'] = strtolower(trim($input_data['pay_method']));
        }
        if (!empty($input_data['channel_id'])) {
            $apply_filters['channel_id'] = trim($input_data['channel_id']);
        }

        if (!empty($input_data['product_name'])) {
            $apply_filters['product_name'] = trim($input_data['product_name']);
        }

        if (!empty($input_data['ship_status'])) {

            if ($input_data['ship_status'] == 'processing') {
                $apply_filters['ship_status'] = 'new';
            } else {
                $apply_filters['ship_status'] = trim($input_data['ship_status']);
            }
        }
        if (!empty($input_data['rto_status'])) {
            $apply_filters['rto_status'] = trim($input_data['rto_status']);
        }

        if (!empty($input_data['warehouse_id'])) {
            $apply_filters['warehouse_id'] = trim($input_data['warehouse_id']);
        }


        if (!empty($input_data['page_no'])) {
            $page_no = trim($input_data['page_no']);
        }

        if (!empty($input_data['limit'])) {
            $limit = trim($input_data['limit']);
        }

        $offset = ($page_no - 1) * $limit;
        $result = array();

        $shipment = $this->shipping_lib->getByUserID($this->account_id, $limit, $offset, $apply_filters);

        if ($shipment->totalRecords == 0) {
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }

        foreach ($shipment->data as $key => $order) {
            $ship_status = $order->ship_status;
            if ($ship_status == 'new') {
                $ship_status = 'processing';
            }
            $result[$key]['id'] = $order->id;
            $result[$key]['shipping_id'] = $order->shipping_id;
            $result[$key]['order_amount'] = $order->order_amount;
            $result[$key]['order_payment_type'] = $order->order_payment_type;
            $result[$key]['ship_status'] = ucfirst($ship_status);
            $result[$key]['rto_status'] = ucfirst($order->rto_status);
            $result[$key]['products'] = $order->products;
            $result[$key]['products_sku'] = $order->products_sku;
            $result[$key]['channel_id'] = $order->channel_id;
            $result[$key]['shipping_created'] = date('M d, Y', $order->shipping_created);
            $result[$key]['order_weight'] = is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0';
            $result[$key]['order_number'] = $order->order_number;
            $result[$key]['awb_number'] = $order->awb_number;
            $result[$key]['customer_name'] = !empty($order->shipping_fname) ? trim($order->shipping_fname . ' ' . $order->shipping_lname) : trim($order->billing_fname . ' ' . $order->billing_lname);
            $result[$key]['courier_name'] = $order->display_name;
            $result[$key]['shipment_date'] =  date('M d, Y', $order->shipping_created);
        }
        $this->response([
            'status' => true,
            'totalRecords' => $shipment->totalRecords,
            'data' => $result
        ], 200);
    }

    public function shipping_details_get($id = false)
    {
        if ($id == false) {
            $this->response([
                'status' => false,
                'message' => 'Invalid Input!!'
            ], 404);
        }

        $result = array();
        
        $shipment = $this->shipping_lib->getById($id, $this->account_id);

        if (empty($shipment) || ($shipment->user_id != $this->account_id)) {
            $this->response([
                'status' => false,
                'message' => 'Invalid Shipment Id!!'
            ], 404);
        }

        $this->load->library('orders_lib');
        $order = $this->orders_lib->getById($shipment->order_id);
        $this->load->library('courier_lib');
        $courier = $this->courier_lib->getByID($shipment->courier_id);
        
        $ship_status = $shipment->ship_status;
        if ($ship_status == 'new') {
            $ship_status = 'processing';
        }

        $result = array(
            "courier" => $courier->name,
            "awb" => $shipment->awb_number,
            "shipment_date" => (!empty($shipment->created) ? date('M d, Y', $shipment->created) : ''),
            "status" => $ship_status,
            "freight_charges" => $shipment->courier_fees,
            "cod_charges" => $shipment->cod_fees,
            "entered_weight" => !empty($order->package_weight) ? round($order->package_weight / 1000, 1) : '0.5',
            "applied_weight" => ($shipment->charged_weight > $order->package_weight) ? round($shipment->charged_weight / 1000, 1) : '-',
            "extra_wgt_charges" => ($shipment->extra_weight_charges > 0) ? round($shipment->extra_weight_charges, 2) : '-',
            "rto_charges" => ($shipment->rto_charges > 0) ? round($shipment->rto_charges, 2) : '-',
            "cod_charges_reversed" => ($shipment->cod_reverse_amount > 0) ? '-' . round($shipment->cod_reverse_amount, 2) : '-',
            "rto_extra_wgt_charges" => ($shipment->rto_extra_weight_charges > 0) ? round($shipment->rto_extra_weight_charges, 2) : '-',
            "total_charges" => (($shipment->courier_fees > 0) ? round($shipment->courier_fees, 2) : '0') + (($shipment->cod_fees > 0) ? round($shipment->cod_fees, 2) : '0') + (($shipment->extra_weight_charges > 0) ? round($shipment->extra_weight_charges, 2) : '0') + (($shipment->rto_charges > 0) ? round($shipment->rto_charges, 2) : '0') + (($shipment->rto_extra_weight_charges > 0) ? round($shipment->rto_extra_weight_charges, 2) : '0') - (($shipment->cod_reverse_amount > 0) ? round($shipment->cod_reverse_amount, 2) : '0')
        );
        
        $this->response([
            'status' => true,
            'data' => $result
        ], 200);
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
            'awb_no' => $awb,
            'user_id' => $this->account_id
        );

        $return = array();
        $results = $this->shipping_lib->getByUserID($this->account_id, 1, $offset = 0, $filters);

        if (empty($results->data))
            $this->response([
                'status' => false,
                'message' => 'Record not found'
            ], 400);


        if (!empty($results->data[0]->awb_number)) {
            $this->load->library('tracking_lib');
            $tracking = $this->tracking_lib->getByAWB($results->data[0]->awb_number);
            if (!empty($results->data[0]->rto_awb)) {
                $rto_tracking = $this->tracking_lib->getByAWB($results->data[0]->rto_awb);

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
        }

        $this->response([
            'status' => true,
            'data' => $history
        ], 200);
    }
}
