<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Braazo extends MY_lib
{

    private $api_username;
    private $api_password;
    private $base_url;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_username = $this->CI->config->item('braazo_username');
        $this->api_password = $this->CI->config->item('braazo_password');

        //$this->base_url = 'http://3.215.84.36:8108/'; // staging
        $this->base_url = 'http://braazo.prtouch.com/'; //productionI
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

        $this->CI->db->where('courier_id', '18');
        $this->CI->db->where('used', '0');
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


        //get AWB no from DB


        $json_data = array(

            'AWB_NUMBER' => $awb,
            'ORDER_NUMBER' => $ord['shipment_id'],
            'PRODUCT' => ($payment_type == 'cod') ? 'COD' : 'PPD',
            'CONSIGNEE' => !empty($customer['name']) ? $customer['name'] : '',
            'CONSIGNEE_ADDRESS1' => !empty($customer['address']) ? $customer['address'] : '',
            'CONSIGNEE_ADDRESS2' => !empty($customer['address_2']) ? $customer['address_2'] : '',
            'CONSIGNEE_ADDRESS2' => !empty($customer['address_2']) ? $customer['address_2'] : '',
            'CONSIGNEE_ADDRESS3' => '',
            'DESTINATION_CITY' => !empty($customer['city']) ? $customer['city'] : '',
            'PINCODE' => !empty($customer['zip']) ? $customer['zip'] : '',
            'STATE' => !empty($customer['state']) ? $customer['state'] : '',
            'MOBILE' => !empty($customer['phone']) ? $customer['phone'] : '',
            'TELEPHONE' => !empty($customer['phone']) ? $customer['phone'] : '',
            'ITEM_DESCRIPTION' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 50) : '',
            'PIECES' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,
            'COLLECTABLE_VALUE' => $payment_type == 'cod' ? $ord['total'] : 0,
            'DECLARED_VALUE' => $ord['total'],
            'ACTUAL_WEIGHT' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
            'VOLUMETRIC_WEIGHT' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
            'LENGTH' => !empty($ord['length']) ? $ord['length'] : '10',
            'BREADTH' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
            'HEIGHT' => !empty($ord['height']) ? $ord['height'] : '10',
            'PICKUP_NAME' => $pickup['name'],
            'PICKUP_PHONE' => $pickup['phone'],
            'PICKUP_MOBILE' => $pickup['phone'],
            'PICKUP_ADDRESS_LINE1' => $pickup['address_1'] . ', ' . $pickup['address_2'],
            'PICKUP_ADDRESS_LINE2' => $pickup['city'] . ', ' . $pickup['state'],
            'PICKUP_PINCODE' => $pickup['zip'],

            'RETURN_NAME' => $rto['name'],
            'RETURN_PHONE' => $rto['phone'],
            'RETURN_MOBILE' => $rto['phone'],
            'RETURN_ADDRESS_LINE1' => $rto['address_1'] . ', ' . $rto['address_2'],
            'RETURN_ADDRESS_LINE2' => $rto['city'] . ', ' . $rto['state'],
            'RETURN_PINCODE' => $rto['zip'],
            'ADDITIONAL_INFORMATION' => array(
                'Seller_Name' => $pickup['seller_company'],
                'Warehouse_Name' => $pickup['name']
            )
        );

        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $json_data);

        $json_data = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
            'json_input' => json_encode(array($json_data)),
        );





        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . 'apiv2/manifest_awb/',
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

        if (empty($response->shipments)) {
            $this->error = 'Internal Error';
            return false;
        }

        $return = array();

        foreach ($response->shipments as $pkg) {
            if ($pkg->success == 1) {
                $return[$pkg->order_number]['status'] = 'success';
                $return[$pkg->order_number]['awb'] = $pkg->awb;
                $this->CI->db->where('id', $awb_row->id);
                $this->CI->db->set('used', '1');
                $q = $this->CI->db->update('awb_list');
            } else {
                $return[$pkg->order_number]['status'] = 'error';
                $return[$pkg->order_number]['awb'] = $pkg->reason;
            }
        }

        return $return;
    }

    function cancelAWB($awb = false)
    {
        if (!$awb)
            return false;


        $json_data = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
            'awbs' => $awb,
        );


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . 'apiv2/cancel_awb/',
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

        return true;
    }


    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;


        $json_data = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
            'awb' => $awb,
        );

        $api_result = file_get_contents($this->base_url . 'track_me/api/mawbd/?' . http_build_query($json_data));


        $xmlObject = new \SimpleXMLElement($api_result);
        $array = [];

        foreach ($xmlObject->object as $object) {
            foreach ($object->field as $field) {
                if ($field['name'] == 'scans') {
                    $array[(string) $field['name']] = [];
                    foreach ($field as $stageObject) {
                        $scanStage = [];
                        foreach ($stageObject->field as $stageField) {
                            $scanStage[(string) $stageField['name']] = trim((string) $stageField);
                        }
                        $array[(string) $field['name']] = array_merge($array[(string) $field['name']], [$scanStage]);
                    }
                } else {
                    $array[(string) $field['name']] = trim((string)$field);
                }
            }
        }


        if (empty($array))
            return false;

        $array = json_decode(json_encode($array));

        $shipment = $array;

        $history = array();
        $reached_at_destination = array();
        $status_wise_logs = array();

        $rto_awb = '';

        $retn = array(
            'pickup_time' => (!empty($shipment->pickupdate)) ? strtotime($shipment->pickupdate) :  '',
            'delivered_time' => (!empty($shipment->delivery_date)) ? strtotime($shipment->delivery_date) :  '',
            'expected_delivery_date' => (!empty($shipment->expected_date)) ? strtotime($shipment->expected_date) :  '',
            'shipment_status' => (!empty($shipment->status)) ? $shipment->status :  '',
        );

        $rto_awb = (!empty($shipment->ref_awb)) ? $shipment->ref_awb :  '';

        if (!empty($shipment->scans)) {
            foreach ($shipment->scans as $scan) {
                $ship_status = $this->getShipStatus($scan->reason_code_number);

                $time = str_replace(',', '', $scan->updated_on);
                $time = str_replace(' hrs', '', $time);

                $his = array(
                    'event_time' => strtotime($time),
                    'status_code' => $scan->reason_code_number,
                    'location' => '',
                    'message' => $scan->status,
                    'status' => $scan->status,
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
                            $retn['last_attempt_date'] = $of_log['event_time'];
                        }
                        break;
                    case 'rto in transit':
                        $rto_logs = $s_w_l;
                        array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                        $retn['rto_mark_date'] = $rto_logs[0]['event_time'];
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
        }

        $return[$awb] = $retn;

    



        return $return;
    }

    function getShipStatus($code = false)
    {
        switch ($code) {
            case '001':
            case '013':
            case '1210':
            case '1220':
            case '1230':
            case '1260':
            case '1310':
            case '1320':
            case '1330':
            case '1340':
            case '1350':
            case '1360':
            case '1370':
            case '1380':
            case '1390':
            case '1400':
            case '1410':
            case '1420':
            case '1430':
            case '310':
                $ship_status = 'pending pickup';
                break;
            case '0011':
            case '127':
            case '002':
            case '003':
            case '004':
            case '100':
            case '005':
            case '203':
            case '205':
            case '303':
            case '305':
            case '306':
            case '304':
            case '307':
            case '308':
            case '309':
            case '1224':
            case '202':
            case '207':
            case '400':
                $ship_status = 'in transit';
                break;
            case '006':
                $ship_status = 'out for delivery';
                break;
            case '999':
            case '204':
                $ship_status = 'delivered';
                break;
            case '200':
            case '201':
            case '202':
            case '206':
            case '208':
            case '209':
            case '210':
            case '212':
            case '213':
            case '214':
            case '215':
            case '216':
            case '217':
            case '218':
            case '219':
            case '220':
            case '221':
            case '222':
            case '223':
            case '224':
            case '225':
            case '226':
            case '227':
            case '228':
            case '229':
            case '231':
            case '233':
            case '331':
            case '332':
            case '333':
            case '666':
            case '888':
            case '1225':
                $ship_status = 'exception';
                break;
            case '777':
            case '77':
            case '80':
            case '82':
            case '83':
                $ship_status = 'rto in transit';
                break;
            case 'R999':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}
