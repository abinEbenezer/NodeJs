<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Amaze extends MY_lib
{

    private $api_key;
    private $api_url;
    private $customer_code;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_url = 'http://hub.asnmcare.com/';
        $this->api_key = $this->CI->config->item('amaze_api_key');
        $this->customer_code = $this->CI->config->item('amaze_customer_code');
    }

    function createOrder($order = array())
    {
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }

        $ord = $order['order'];
        $products = $order['products'];
        $customer = $order['customer'];
        $pickup = $order['pickup'];
        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;

        //get AWB no from DB

        $payment_type = (strtolower($ord['payment_method']) == 'prepaid') ? 'Prepaid' : 'COD';


        $json_data = array(
            'api_key' => $this->api_key,
            'awb' => $this->customer_code . ((strtolower($ord['payment_method']) == 'cod') ? 'C' : 'P') . sprintf('%010d', explode('/', $ord['shipment_id'])[1]),
            'shippers_reference_number' => $ord['shipment_id'],
            'pickup_location_name' => $pickup['name'],
            'pickup_location_contact_number' => $pickup['phone'],
            'pickup_location_address' => $pickup['address_1'] . ', ' . $pickup['address_2'] . ', ' . $pickup['city'] . ', ' . $pickup['state'],
            'customer_code' => 'NMBS',
            'cod_amount' => (strtolower($ord['payment_method']) == 'prepaid') ? 0 : $ord['total'],
            'payment_mode' => $payment_type,
            'content_description' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 100) : 'nothing',
            'consignee_name' => !empty($customer['name']) ? $customer['name'] : '-',
            'consignee_address_line_1' => !empty($customer['address']) ? $customer['address'] : '-',
            'consignee_address_line_2' => !empty($customer['address_2']) ? $customer['address_2'] : '-',
            'consignee_city' => !empty($customer['city']) ? $customer['city'] : 'city name',
            'consignee_city' => !empty($customer['state']) ? $customer['state'] : 'city name',
            'consignee_pincode' => !empty($customer['zip']) ? $customer['zip'] : 'pincode',
            //'consignee_phone_number' => !empty($customer['phone']) ? $customer['phone'] : '0',
            'consignee_mobile' => !empty($customer['phone']) ? $customer['phone'] : '0',
            'piece' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,
            'box_weightkgs' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
            'declared_value' => $ord['total'],
        );


        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_url . 'api/addconsignment',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $json_data,
            // CURLOPT_HTTPHEADER => array(
            //     "content-type: application/json",
            // ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);


        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $response);


        if (empty($response)) {
            $this->error = 'Internal Error';
            return false;
        }

        $return = array();

        if (!empty($response->data) && strtolower($response->data->message) == 'data successfully inserted') {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $response->data->awb;
        } else {
            $response = array_values((array) $response);
            $return[$ord['shipment_id']]['status'] = 'error';
            $return[$ord['shipment_id']]['awb'] = $response[0][0];
        }

        return $return;
    }

    function cancelAWB($awb = false)
    {
        if (!$awb)
            return false;

        $post_data  = array(
            'api_key' => $this->api_key,
            'awb' => $awb,
            'customer_code' => $this->customer_code
        );


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_url . 'api/cancel-consignment',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            // CURLOPT_HTTPHEADER => array(
            //     "Content-Type: application/json",
            // ),
            CURLOPT_POSTFIELDS => $post_data,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (empty($response))
            return false;

        return true;
    }


    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $data = array(
            'awbno' => $awb
        );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_url . 'api/getaconsignment/' . $awb,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);


        $return = array();
        if (empty($response->data))
            return false;

        $shipment = $response->data;

        if (empty($shipment->history))
            return false;


        $history = array();
        $retn = array();


        $status_wise_logs = array();


        if (!empty($shipment->history)) {
            foreach ($shipment->history as $scan) {
                $ship_status = $this->getShipStatus($scan->status);
                $his = array(
                    'event_time' => strtotime($scan->date),
                    'status_code' => $scan->status,
                    'location' => $scan->location,
                    'message' => $scan->remarks,
                    'status' => $scan->status,
                    'ship_status' => $ship_status
                );

                $status_wise_logs[$ship_status][] = $his;

                $history[] = $his;
            }


            foreach ($status_wise_logs as $sw_key => $s_w_l) {
                switch ($sw_key) {
                    case 'in transit':
                        $transit_logs = $s_w_l;
                        array_multisort(array_column($transit_logs, 'event_time'), SORT_ASC, $transit_logs);
                        $return_awb['pickup_time'] = $transit_logs[0]['event_time'];
                        break;
                    case 'out for delivery':
                        $ofd_logs = $s_w_l;
                        $retn['total_ofd_attempts'] = count($ofd_logs);
                        array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                        $i = 0;
                        foreach ($ofd_logs as $of_key => $of_log) {
                            $retn['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                        }
                        break;
                    case 'rto in transit':
                        $rto_logs = $s_w_l;
                        array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                        $retn['rto_mark_date'] = $rto_logs[0]['event_time'];
                        break;
                    case 'delivered':
                        $delivered_logs = $s_w_l;
                        array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
                        $retn['delivered_time'] = $delivered_logs[0]['event_time'];
                        break;
                    case 'exception':
                        $exception_logs = $s_w_l;
                        array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                        $retn['last_ndr_date'] = $exception_logs[0]['event_time'];
                        $retn['last_ndr_reason'] = $exception_logs[0]['message'];
                        break;
                    case 'rto delivered':
                        $rto_delivered_logs = $s_w_l;
                        array_multisort(array_column($rto_delivered_logs, 'event_time'), SORT_DESC, $rto_delivered_logs);
                        $retn['rto_delivered_date'] = $rto_delivered_logs[0]['event_time'];
                        break;
                }
            }

            //calculate out for delivery attempts

            $retn['history'] = $history;

            $retn['shipment_status'] = $shipment->current_status;
        }

        $return[$awb] = $retn;


        return $return;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'soft data upload':
                $ship_status = 'pending pickup';
                break;
            case 'in scan - hub':
            case 'bagging created':
            case 'in transit':
            case 'bag verified':
            case 'shipment received at branch':
                $ship_status = 'in transit';
                break;
            case 'out for delivery':
                $ship_status = 'out for delivery';
                break;
            case 'delivered':
                $ship_status = 'delivered';
                break;
            case 'undelivered':
                $ship_status = 'exception';
                break;
            case 'process to be rto':
            case 'rto initiated':
            case 'rto - pending to transit':
            case 'rto - transit to hub':
            case 'rto - received by hub':
            case 'rto ofd':
            case 'rto undelivered':
                $ship_status = 'rto in transit';
                break;
            case 'rto delivered':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}
