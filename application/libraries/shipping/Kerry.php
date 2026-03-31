<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kerry extends MY_lib
{

    public function __construct($config = false)
    {
        parent::__construct();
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


        $json_data = array(
            array(
                'brand_name' => 'nothing',
                'product_name' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 100) : 'nothing',
                'Order_ID' => $ord['shipment_id'],
                'Drop_City' => !empty($customer['city']) ? $customer['city'] : 'nothing',
                'Drop_State' => !empty($customer['state']) ? $customer['state'] : 'nothing',
                'Drop_Address' => !empty($customer['address']) ? $customer['address'] : '-',
                'Drop_Landmark' => !empty($customer['address_2']) ? $customer['address_2'] : '-',
                'Drop_Pincode' => !empty($customer['zip']) ? $customer['zip'] : '0',
                'Drop_Phoneno' => !empty($customer['phone']) ? $customer['phone'] : '0',
                'Drop_Alt_Phoneno' => !empty($customer['phone']) ? $customer['phone'] : '0',
                'Drop_Name' => !empty($customer['name']) ? $customer['name'] : '-',
                'Drop_Emailid' => 'nothing',

                'Pickup_City' => $pickup['city'],
                'Pickup_State' => $pickup['state'],
                'Pickup_Address' => $pickup['address_1'],
                'Pickup_Landmark' => $pickup['address_2'],
                'Pickup_Pincode' => $pickup['zip'],
                'Pickup_Phoneno' => $pickup['phone'],
                'Pickup_Alt_Phoneno' => $pickup['phone'],
                'Pickup_Name' => $pickup['name'],
                'Pickup_Emailid' => 'nothing',

                'ServiceType' => ($payment_type == 'cod') ? 'COD' : 'PAID',
                'Schedule_date' => date('Y-m-d', strtotime('tomorrow')),
                'From_Time' => '00:00',
                'To_Time' => '00:00',
                'secret_code' => '0',


                'Reference_id' => $ord['shipment_id'],
                'Shipment_value' => $ord['total'],
                'Length' => !empty($ord['length']) ? $ord['length'] : '10',
                'Breadth' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
                'Height' => !empty($ord['height']) ? $ord['height'] : '10',
                'Weight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                'Quantity' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,

            )
        );

        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $json_data);

        $json_data = json_encode($json_data);


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://123.108.45.4/Nimbus_API/api/Product',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $json_data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode(json_decode($response));


        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $response);


        if (empty($response[0]->status)) {
            $this->error = 'Internal Error';
            return false;
        }

        $response = $response[0];

        $return = array();

        if ($response->status == 'Success') {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $response->awbno;
        } else {
            $return[$ord['shipment_id']]['status'] = 'error';
            $return[$ord['shipment_id']]['awb'] = $response->reason;
        }

        return $return;
    }

    function cancelAWB($awb = false)
    {
        if (!$awb)
            return false;

        $post_data = array(
            array(
                'Awbno' => $awb,
                'RequestType' => 'Cancel'
            )
        );

        $post_data = json_encode($post_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://123.108.45.4/Nimbus_API/api/Cancel',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
            ),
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
            CURLOPT_URL => 'http://123.108.45.4/Nimbus_Track/api/Track?' . http_build_query($data),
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
        if (empty($response))
            return false;


        $shipment = $response[0];

        if (empty($shipment->Parent))
            return false;


        $history = array();
        $retn = array();

        $rto_awb = '';

        $status_wise_logs = array();

        if (!empty($shipment->Parent[0]->Pickupdate))
            $retn['pickup_time'] = strtotime($shipment->Parent[0]->Pickupdate);

        if (!empty($shipment->Parent[0]->RTOAwbno))
            $rto_awb = $shipment->Parent[0]->RTOAwbno;

        if (!empty($shipment->Child)) {
            foreach ($shipment->Child as $scan) {
                $ship_status = $this->getShipStatus($scan->Statuscode);
                $his = array(
                    'event_time' => strtotime($scan->Statusdate . ' ' . $scan->Statustime),
                    'status_code' => $scan->Statuscode,
                    'location' => $scan->Location,
                    'message' => $scan->Remarks,
                    'status' => $scan->Remarks,
                    'ship_status' => $ship_status,
                    'rto_awb' => $rto_awb
                );

                $status_wise_logs[$ship_status][] = $his;

                $history[] = $his;
            }


            foreach ($status_wise_logs as $sw_key => $s_w_l) {
                switch ($sw_key) {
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

    function getShipStatus($code = false)
    {
        $code = strtoupper($code);

        switch ($code) {
            case 'SPU':
                $ship_status = 'pending pickup';
                break;
            case 'LDP':
            case 'SAO':
            case 'SMR':
            case 'PUD':
                $ship_status = 'in transit';
                break;
            case 'OFD':
                $ship_status = 'out for delivery';
                break;
            case 'SPD':
                $ship_status = 'delivered';
                break;
            case 'CNS':
            case 'CRF':
            case 'DRC':
            case 'ICA':
            case 'OSA':
            case 'RTA':
            case 'SPH':
            case 'CNA':
            case 'COS':
            case 'ERA':
            case 'DPT':
            case 'DIS':
                $ship_status = 'exception';
                break;
            case 'RTS':
                $ship_status = 'rto in transit';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}
