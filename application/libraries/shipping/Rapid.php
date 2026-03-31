<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rapid extends MY_lib
{

    private $api_client;
    private $api_key;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_client = $this->CI->config->item('rapid_api_client');
        $this->api_key = $this->CI->config->item('rapid_api_token');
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

        $payment_type = (strtolower($ord['payment_method']) == 'prepaid') ? 'prepaid' : 'cod';

        $product_name = !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 50) : '';
        $product_name = str_replace("'", "", $product_name);
        $product_name = str_replace('"', "", $product_name);

        $json_data = array(
            'client' => $this->api_client,
            'token' => $this->api_key,
            'oid' => $ord['shipment_id'],
            'consignee' => !empty($customer['name']) ? $customer['name'] : '',
            'add1' => str_replace("'", "", ((!empty($customer['address']) ? $customer['address'] : ''))),
            'add2' => str_replace("'", "", ((!empty($customer['address_2']) ? $customer['address_2'] : ''))),
            'pin' => !empty($customer['zip']) ? $customer['zip'] : '',
            'city' => !empty($customer['city']) ? $customer['city'] : '',
            'state' => !empty($customer['state']) ? $customer['state'] : '',
            'country' => 'IN',
            'phone' => !empty($customer['phone']) ? $customer['phone'] : '',
            'weight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
            'mode' => $payment_type,
            'amt' => $ord['total'],
            'ret_add' => $rto['contact_name'] . ', ' . $rto['address_1'] . ', ' . $rto['address_2'] . ', ' . $rto['city'] . ', ' . $rto['state'] . ', ' . $rto['phone'],
            'ship_pin' => $pickup['zip'],
            'ship_phone' => $pickup['phone'],
            'ship_company' => $pickup['name'] . '/' . $pickup['seller_company'],
            'product' => $product_name,
        );

        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://trace.rapiddelivery.co/api/v2/createpackage.php',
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


        if (empty($response->status)) {
            $this->error = 'Internal Error';
            return false;
        }

        $return = array();

        if ($response->status == 200) {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $response->waybill;
        } else {
            $return[$ord['shipment_id']]['status'] = 'error';
            $return[$ord['shipment_id']]['awb'] = $response->error;
        }

        return $return;
    }

    function pickup($packets = 1, $warehouse = false)
    {
        if (!$packets || empty($warehouse))
            return false;

        $warehouse = (array) $warehouse;

        $json_data = array(
            'client' => $this->api_client,
            'token' => $this->api_key,
            'day' => '0',
            'address' => $warehouse['address_1'] . ', ' . $warehouse['address_2'] . ', ' . $warehouse['city'] . ', ' . $warehouse['state'],
            'pincode' => $warehouse['zip'],
            'name' => $warehouse['contact_name'],
            'shipments' => $packets,
            'phone' => $warehouse['phone'],
        );

        if (date('H') >= 12)
            $json_data['day'] = '1';

        $rand = date('H_i_s');


        // $log = new Logs();
        // $log->create('Pickup_Request_Rapid_' . $rand, 'Request Data', $json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://trace.rapiddelivery.co/api/pickup.php',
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

        //$log->create('Pickup_Request_Rapid_' . $rand, 'Response Data', $response);


        if (!empty($response->Pickup[0]->pickup_no))
            return $response->Pickup[0]->pickup_no;

        return false;
    }


    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $data = array(
            'client' => $this->api_client,
            'token' => $this->api_key,
            'waybill' => $awb
        );


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://trace.rapiddelivery.co/api/track.php?' . http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);


        $return = array();
        if (empty($response) || $response->code < 1)
            return false;


        $shipment = $response;


        $history = array();
        $retn = array();
        $reached_at_destination = array();
        $status_wise_logs = array();
        if (!empty($shipment->scans)) {
            foreach ($shipment->scans as $scan) {
                $ship_status = $this->getShipStatus($scan->flow, $scan->status);
                $his = array(
                    'event_time' => strtotime($scan->timestamp),
                    'status_code' => $scan->status,
                    'location' => '',
                    'message' => $scan->remarks,
                    'status' => $scan->status,
                    'ship_status' => $ship_status,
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
                            $retn['last_attempt_date'] = $of_log['event_time'];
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

            array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
            $retn['shipment_status'] = strtolower($history[0]['status']);
        }

        $return[$awb] = $retn;




        return $return;
    }

    function getShipStatus($flow = false, $status = false)
    {
        $ship_status = '';
        $flow = strtolower($flow);
        $status = strtolower($status);
        if (in_array($flow, array('delivery', 'delivered'))) {
            switch ($status) {
                case 'manifested':
                    $ship_status = 'pending pickup';
                    break;
                case 'in transit':
                case 'picked':
                    $ship_status = 'in transit';
                    break;
                case 'dispatched':
                    $ship_status = 'out for delivery';
                    break;
                case 'delivered':
                    $ship_status = 'delivered';
                    break;
                case 'pending':
                    $ship_status = 'exception';
                    break;
                default:
                    $ship_status = '';
            }
        } else  if ($flow == 'returning') {
            switch ($status) {
                case 'in transit':
                case 'pending':
                    $ship_status = 'rto in transit';
                    break;
                default:
                    $ship_status = '';
            }
        }


        return $ship_status;
    }
}
