<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Baba extends MY_lib
{

    private $api_username;
    private $api_password;
    private $base_url;

    public function __construct($config = false)
    {
        parent::__construct();

        //        $this->base_url = 'https://www.babaexpress.tech/uat/nimbus/'; // staging
        $this->base_url = 'https://www.babaexpress.tech/nimbus/'; //production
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

        $payment_type = (strtolower($ord['payment_method']) == 'prepaid') ? 'prepaid' : 'cod';

        $this->CI->db->where('courier_id', '19');
        $this->CI->db->where('used', '0');

        $this->CI->db->where('mode', 'forward');
        $this->CI->db->where('awb_type', $payment_type);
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
            'awb' => $awb,
            'amount' => $ord['total'],
            'seller_name' => mb_strimwidth($pickup['seller_company'], 0, 20),
            'pay_type' => ($payment_type == 'cod') ? 'COD' : 'Prepaid',
            'quantity' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,
            'weight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
            'length' => !empty($ord['length']) ? $ord['length'] : '10',
            'width' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
            'height' => !empty($ord['height']) ? $ord['height'] : '10',
            'origin' => $pickup['city'],
            'return_name' => mb_strimwidth($rto['name'], 0, 20),
            'return_phone' => mb_strimwidth($rto['phone'], 0, 20),
            'return_pincode' => $rto['zip'],
            'return_state' => mb_strimwidth($rto['state'], 0, 50),
            'return_city' => mb_strimwidth($rto['city'], 0, 50),
            'return_street' => $rto['address_1'] . ' ' . $rto['address_2'],

            'pickup_name' => mb_strimwidth($pickup['name'], 0, 50),
            'pickup_phone' => $pickup['phone'],
            'pickup_pincode' => $pickup['zip'],
            'pickup_state' => $pickup['state'],
            'pickup_city' => $pickup['city'],
            'pickup_street' => $pickup['address_1'] . ' ' . $pickup['address_2'],

            'consignee_name' => !empty($customer['name']) ? $customer['name'] : '',
            'consignee_phone' => !empty($customer['phone']) ? $customer['phone'] : '',
            'consignee_pincode' => !empty($customer['zip']) ? $customer['zip'] : '',
            'consignee_state' => !empty($customer['state']) ? $customer['state'] : '',
            'consignee_city' => !empty($customer['city']) ? $customer['city'] : '',
            'consignee_street' => $customer['address'] . ' ' . $customer['address_2'],

            'material' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 50) : '',

        );


        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . 'api/pickup',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($json_data),
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/x-www-form-urlencoded",
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);

        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $response);




        if (empty($response->result_code)) {
            $this->error = 'Internal Error';
            return false;
        }

        $return = array();

        if ($response->result_code == '200') {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $awb;

            $this->CI->db->where('id', $awb_row->id);
            $this->CI->db->set('used', '1');
            $q = $this->CI->db->update('awb_list');
        } else {
            $return[$ord['shipment_id']]['status'] = 'error';
            $return[$ord['shipment_id']]['awb'] = $response->error_msg;
        }


        return $return;
    }



    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $json_data = array(
            'awbs' => [$awb]
        );


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . 'api/tracking',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($json_data),
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/x-www-form-urlencoded",
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);


        $return = array();
        if (empty($response) || empty($response->success_msg))
            return false;


        $shipment = $response->success_msg[0];

        if (empty($shipment->status_log))
            return false;


        $history = array();
        $retn = array();

        $rto_awb = '';

        $status_wise_logs = array();



        if (!empty($shipment->status_log)) {
            foreach ($shipment->status_log as $scan) {
                $ship_status = $this->getShipStatus($scan->status);
                $his = array(
                    'event_time' => strtotime($scan->status_update_time),
                    'status_code' => $scan->status,
                    'location' => $scan->location,
                    'message' => $scan->undelivered_reason,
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
                        if (empty($return_awb['pickup_time']))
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

            array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
            $retn['shipment_status'] = strtolower($history[0]['status']);
        }

        $return[$awb] = $retn;


        return $return;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'pickupsheet generated':
            case 'not picked up':
                $ship_status = 'pending pickup';
                break;
            case 'pickup done':
            case 'in transit':
            case 'bag received':
            case 'shipment received':
            case 'newly manifested':
                $ship_status = 'in transit';
                break;
            case 'drs generated':
                $ship_status = 'out for delivery';
                break;
            case 'delivered':
                $ship_status = 'delivered';
                break;
            case 'undelivered':
                $ship_status = 'exception';
                break;
            case 'flag as rto':
            case 'rto manifested':
            case 'rto intransit':
            case 'rto drs generated':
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
