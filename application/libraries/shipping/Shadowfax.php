<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Shadowfax extends MY_lib
{

    private $api_key;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_key = $this->CI->config->item('shadowfax_token');
        $this->mode = '4';
        if (!empty($config['mode']))
            switch ($config['mode']) {
                case 'shadowfax_21':
                    $this->mode = '21';
                    $this->api_key = $this->CI->config->item('shadowfax_21_token');
                    break;
                default:
                    $this->api_key = $this->CI->config->item('shadowfax_token');
            }
    }

    function createOrder($order = array())
    {
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }

        if ((strtolower($order['order']['payment_method']) == 'reverse')) {
            return $this->createReverseOrder($order);
        }

        $ord = $order['order'];
        $products = $order['products'];
        $customer = $order['customer'];
        $pickup = $order['pickup'];

        //get AWB no from DB


        $this->CI->db->where('courier_id', $this->mode);
        $this->CI->db->where('used', '0');

        $this->CI->db->where('mode', 'forward');
        $this->CI->db->order_by('rand()');
        $this->CI->db->limit(1);
        $q = $this->CI->db->get('awb_list');
        $awb_row = $q->row();


        if (empty($awb_row)) {
            $this->error = 'AWB list empty';
            return false;
        }

        $awb = $awb_row->awb_number;

        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;


        $json_data = array(
            'order_details' => array(
                'client_order_id' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
                'awb_number' => $awb,
                'actual_weight' => !empty($ord['weight']) ? $ord['weight'] : '499',
                'volumetric_weight' => !empty($ord['weight']) ? $ord['weight'] : '499',
                'product_value' => $ord['total'],
                'payment_mode' => ($ord['payment_method'] == 'prepaid') ? 'prepaid' : 'cod',
                'cod_amount' => ($ord['payment_method'] == 'prepaid') ? '0' : round($ord['total']),
                //'promised_delivery_date' => '',
                'total_amount' => round($ord['total']),
            ),
            'customer_details' => array(
                'name' => !empty($customer['name']) ? $customer['name'] : '',
                'contact' => !empty($customer['phone']) ? $customer['phone'] : '',
                'address_line_1' => !empty($customer['address']) ? $customer['address'] : '',
                'address_line_2' => !empty($customer['address_2']) ? $customer['address_2'] : '',
                'city' => !empty($customer['city']) ? $customer['city'] : '',
                'state' => !empty($customer['state']) ? $customer['state'] : '',
                'pincode' => !empty($customer['zip']) ? $customer['zip'] : '',
                'alternate_contact' => '',
            ),
            'pickup_details' => array(
                'name' => $pickup['name'],
                'contact' => $pickup['phone'],
                'address_line_1' => $pickup['address_1'],
                'address_line_2' => $pickup['address_2'],
                'city' => $pickup['city'],
                'state' => $pickup['state'],
                'pincode' => $pickup['zip'],
            ),
            'rts_details' => array(
                'name' => $rto['name'],
                'contact' => $rto['phone'],
                'address_line_1' => $rto['address_1'],
                'address_line_2' => $rto['address_2'],
                'city' => $rto['city'],
                'state' => $rto['state'],
                'pincode' => $rto['zip'],
            ),
        );

        if (!empty($products)) {
            foreach ($products as $product) {
                $json_data['product_details'][] = array(
                    'invoice_no' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
                    'sku_name' => $product['name'],
                    'client_sku_id' => $product['sku'],
                    'price' => $product['price'],
                    'seller_details' => array(
                        'seller_name' => $pickup['name'],
                        'seller_address' => $pickup['address_1'],
                        'seller_state' => $pickup['state'],
                        'gstin_number' => $pickup['gst'],
                    ),
                );
            }
        }


        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $json_data);


        $data = json_encode($json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://dale.shadowfax.in/api/v1/clients/orders/', //'http://dale.staging.shadowfax.in/api/v1/clients/orders/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
                "Authorization: Token " . $this->api_key
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        if (DEBUG == 'yes') {
            pr($err);
        }
        curl_close($curl);

        $response = json_decode($response);

        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $response);


        if (empty($response->message)) {
            $this->error = 'Internal Error';
            return false;
        }

        if (strtolower($response->message) == 'failure') {
            $this->error = $response->errors;
            return false;
        }

        $return = array();

        if (strtolower($response->message) == 'success') {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $response->data->awb_number;

            $this->CI->db->where('id', $awb_row->id);
            $this->CI->db->set('used', '1');
            $q = $this->CI->db->update('awb_list');
        }


        return $return;
    }

    function createReverseOrder($order = array())
    {
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }


        $ord = $order['order'];
        $products = $order['products'];
        $customer = $order['customer'];
        $pickup = $order['pickup'];

        //get AWB no from DB


        $this->CI->db->where('courier_id', $this->mode);
        $this->CI->db->where('used', '0');

        $this->CI->db->where('mode', 'reverse');
        $this->CI->db->order_by('rand()');
        $this->CI->db->limit(1);
        $q = $this->CI->db->get('awb_list');
        $awb_row = $q->row();


        if (empty($awb_row)) {
            $this->error = 'AWB list empty';
            return false;
        }

        $awb = $awb_row->awb_number;


        $json_data = array(
            'client_order_number' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
            'client_request_id' => $awb,
            'total_amount' => $ord['total'],
            'price' => $ord['total'],
            'address_attributes' => array(
                'name' => !empty($customer['name']) ? $customer['name'] : '',
                'phone_number' => !empty($customer['phone']) ? $customer['phone'] : '',
                'address_line' => (!empty($customer['address']) ? $customer['address'] : '') . (!empty($customer['address_2']) ? $customer['address_2'] : ''),
                'city' => !empty($customer['city']) ? $customer['city'] : '',
                'state' => !empty($customer['state']) ? $customer['state'] : '',
                'country' => !empty($customer['country']) ? $customer['country'] : '',
                'pincode' => !empty($customer['zip']) ? $customer['zip'] : '',
            ),
            'seller_attributes' => array(
                'name' => $pickup['name'],
                'phone' => $pickup['phone'],
                'address_line' => $pickup['address_1'] . ' ' . $pickup['address_2'],
                'city' => $pickup['city'],
                'state' => $pickup['state'],
                'pincode' => $pickup['zip'],
            ),
        );

        if (!empty($products)) {
            foreach ($products as $product) {
                $json_data['skus_attributes'][] = array(
                    'invoice_id' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
                    'name' => $product['name'],
                    'client_sku_id' => $product['sku'],
                    'price' => $product['price'],
                    'seller_details' => array(
                        'regd_name' => $pickup['name'],
                        'regd_address' => $pickup['address_1'],
                        'state' => $pickup['state'],
                        'gstin' => $pickup['gst'],
                    ),
                );
            }
        }





        $data = json_encode($json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://reverse.shadowfax.in/api/v3/clients/requests',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
                "Authorization: Token " . $this->api_key
            ),
        ));
        $response = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);



        $response = json_decode($response);



        if (empty($response)) {
            $this->error = 'Internal Error';
            return false;
        }

        if (!empty($response->responseMsg) && strtolower($response->responseMsg) == 'failure') {
            $this->error = $response->errors;
            return false;
        }

        $return = array();

        if (!empty($response->status)) {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $response->awb_number;

            $this->CI->db->where('id', $awb_row->id);
            $this->CI->db->set('used', '1');
            $q = $this->CI->db->update('awb_list');
        }


        return $return;
    }


    function trackOrder($awb = false, $is_reverse = false)
    {
        if (!$awb)
            return false;


        if ($is_reverse) {
            return $this->trackReverseOrder($awb);
        }






        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://dale.shadowfax.in/api/v3/clients/orders/' . $awb . '/track/?format=json', //'http://dale.staging.shadowfax.in/api/v1/clients/orders/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                //"content-type: application/json",
                "Authorization: Token " . $this->api_key
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);




        $return = array();
        if (empty($response->tracking_details))
            return false;



        $history = array();

        $status_wise_logs = array();

        foreach ($response->tracking_details as $scan) {
            $ship_status = $this->getShipStatus($scan->status_id);
            $his = array(
                'event_time' => strtotime($scan->created),
                'status_code' => $scan->status_id,
                'location' => $scan->location,
                'message' => $scan->remarks,
                'status' => $scan->status,
                'ship_status' => $ship_status,
            );

            $history[] = $his;
            $status_wise_logs[$ship_status][] = $his;
        }



        $return_awb = array(
            'history' => $history
        );

        foreach ($status_wise_logs as $sw_key => $s_w_l) {
            switch ($sw_key) {
                case 'in transit':
                    $transit_logs = $s_w_l;
                    array_multisort(array_column($transit_logs, 'event_time'), SORT_ASC, $transit_logs);
                    $return_awb['pickup_time'] = $transit_logs[0]['event_time'];
                    break;
                case 'out for delivery':
                    $ofd_logs = $s_w_l;
                    $return_awb['total_ofd_attempts'] = count($ofd_logs);
                    array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                    $i = 0;
                    foreach ($ofd_logs as $of_key => $of_log) {
                        $return_awb['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                        $return_awb['last_attempt_date'] = $of_log['event_time'];
                    }
                    break;
                case 'delivered':
                    $delivered_logs = $s_w_l;
                    array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
                    $return_awb['delivered_time'] = $delivered_logs[0]['event_time'];
                    break;
                case 'exception':
                    $exception_logs = $s_w_l;
                    array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                    $return_awb['last_ndr_date'] = $exception_logs[0]['event_time'];
                    $return_awb['last_ndr_reason'] = $exception_logs[0]['message'];
                    break;
                case 'rto in transit':
                    $rto_logs = $s_w_l;
                    array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                    $return_awb['rto_mark_date'] = $rto_logs[0]['event_time'];
                    break;
                case 'rto delivered':
                    $rto_d_logs = $s_w_l;
                    array_multisort(array_column($rto_d_logs, 'event_time'), SORT_ASC, $rto_d_logs);
                    $return_awb['rto_delivered_date'] = $rto_d_logs[0]['event_time'];
                    break;
            }
        }

        array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
        $return_awb['shipment_status'] = strtolower($history[0]['message']);

        $return[$awb] = $return_awb;


        return $return;
    }




    function getShipStatus($status_id = false)
    {
        $status_id = strtolower($status_id);

        switch ($status_id) {
            case 'new':
            case 'assigned_for_seller_pickup':
            case 'ofp':
            case 'seller_not_contactable':
            case 'seller_initiated_delay':
                $ship_status = 'pending pickup';
                break;
            case 'recd_at_rev_hub':
            case 'picked':
            case 'recd_at_fwd_hub':
            case 'recd_at_fwd_dc':
            case 'assigned_for_delivery':
                $ship_status = 'in transit';
                break;
            case 'ofd':
                $ship_status = 'out for delivery';
                break;
            case 'delivered':
                $ship_status = 'delivered';
                break;
            case 'cid':
            case 'nc':
            case 'cancelled_by_customer':
            case 'on_hold':
                $ship_status = 'exception';
                break;
            case 'rts':
                $ship_status = 'rto in transit';
                break;
            case 'rts_d':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }

    function trackReverseOrder($awb = false)
    {
        if (!$awb)
            return false;


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://dale.shadowfax.in/api/v3/clients/requests/' . $awb, //'http://dale.staging.shadowfax.in/api/v1/clients/orders/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                //"content-type: application/json",
                "Authorization: Token " . $this->api_key
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);




        $return = array();
        if (empty($response->pickup_request_state_histories))
            return false;



        $history = array();

        $status_wise_logs = array();


        foreach ($response->pickup_request_state_histories as $scan) {
            $ship_status = $this->getReverseShipStatus($scan->state);
            $his = array(
                'event_time' => strtotime($scan->created_at),
                'status_code' => $scan->state,
                'location' => $scan->current_location,
                'message' => $scan->comment,
                'status' => $scan->state,
                'ship_status' => $ship_status,
            );
            $history[] = $his;
            $status_wise_logs[$ship_status][] = $his;
        }

        $return_awb = array(
            'history' => $history
        );

        foreach ($status_wise_logs as $sw_key => $s_w_l) {
            switch ($sw_key) {
                case 'in transit':
                    $transit_logs = $s_w_l;
                    array_multisort(array_column($transit_logs, 'event_time'), SORT_ASC, $transit_logs);
                    $return_awb['pickup_time'] = $transit_logs[0]['event_time'];
                    break;
                case 'out for delivery':
                    $ofd_logs = $s_w_l;
                    $return_awb['total_ofd_attempts'] = count($ofd_logs);
                    array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                    $i = 0;
                    foreach ($ofd_logs as $of_key => $of_log) {
                        $return_awb['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                        $return_awb['last_attempt_date'] = $of_log['event_time'];
                    }
                    break;
                case 'delivered':
                    $delivered_logs = $s_w_l;
                    array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
                    $return_awb['delivered_time'] = $delivered_logs[0]['event_time'];
                    break;
                case 'exception':
                    $exception_logs = $s_w_l;
                    array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                    $return_awb['last_ndr_date'] = $exception_logs[0]['event_time'];
                    $return_awb['last_ndr_reason'] = $exception_logs[0]['message'];
                    break;
                case 'rto in transit':
                    $rto_logs = $s_w_l;
                    array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                    $return_awb['rto_mark_date'] = $rto_logs[0]['event_time'];
                    break;
                case 'rto delivered':
                    $rto_d_logs = $s_w_l;
                    array_multisort(array_column($rto_d_logs, 'event_time'), SORT_ASC, $rto_d_logs);
                    $return_awb['rto_delivered_date'] = $rto_d_logs[0]['event_time'];
                    break;
            }
        }

        array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
        $return_awb['shipment_status'] = strtolower($history[0]['message']);

        $return[$awb] = $return_awb;



        return $return;
    }

    function getReverseShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'new':
            case 'assigned':
            case 'out for pickup':
            case 'cid':
            case 'not contactable':
            case 'not attempted':
                $ship_status = 'pending pickup';
                break;
            case 'picked':
            case 'received':
            case 'undelivered':
                $ship_status = 'in transit';
                break;
            case 'ofd':
                $ship_status = 'out for delivery';
                break;
            case 'returned to client':
                $ship_status = 'delivered';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}
