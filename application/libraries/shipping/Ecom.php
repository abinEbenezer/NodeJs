<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ecom extends MY_lib
{

    private $api_username;
    private $api_password;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_username = urlencode($this->CI->config->item('ecom_username'));
        $this->api_password = urlencode($this->CI->config->item('ecom_password'));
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

        //first fetch waybill
        $data = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
            'count' => 1,
            'type' => (strtolower($ord['payment_method']) == 'prepaid') ? 'PPD' : 'COD',
        );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.ecomexpress.in/apiv2/fetch_awb/',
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


        if (empty($response) || $response->success != 'yes') {
            $this->error = 'Unable to generate AWB';
            return false;
        }

        $awb = $response->awb[0];

        $data_1 = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
        );

        $json_data = array(
            array(
                'AWB_NUMBER' => "{$awb}",
                'ORDER_NUMBER' => $ord['shipment_id'],
                'PRODUCT' => (strtolower($ord['payment_method']) == 'prepaid') ? 'PPD' : 'COD',
                'CONSIGNEE' => !empty($customer['name']) ? $customer['name'] : '',
                'CONSIGNEE_ADDRESS1' => !empty($customer['address']) ? $customer['address'] : '',
                'CONSIGNEE_ADDRESS2' => !empty($customer['address_2']) ? $customer['address_2'] : '',
                'CONSIGNEE_ADDRESS3' => '',
                'DESTINATION_CITY' => !empty($customer['city']) ? $customer['city'] : '',
                'STATE' => !empty($customer['state']) ? $customer['state'] : '',
                'PINCODE' => !empty($customer['zip']) ? $customer['zip'] : '',
                'MOBILE' => !empty($customer['phone']) ? $customer['phone'] : '',
                'TELEPHONE' => '',
                'ITEM_DESCRIPTION' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 400) : '',
                'PIECES' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,
                'COLLECTABLE_VALUE' => (strtolower($ord['payment_method']) == 'cod') ? $ord['total'] : 0,
                'DECLARED_VALUE' => $ord['total'],
                'ACTUAL_WEIGHT' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                'VOLUMETRIC_WEIGHT' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                'LENGTH' => !empty($ord['length']) ? $ord['length'] : '10',
                'BREADTH' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
                'HEIGHT' => !empty($ord['height']) ? $ord['height'] : '10',
                'PICKUP_NAME' => $pickup['name'],
                'PICKUP_ADDRESS_LINE1' => $pickup['address_1'],
                'PICKUP_ADDRESS_LINE2' => $pickup['address_2'] . ',' . $pickup['city'] . ', ' . $pickup['state'],
                'PICKUP_PINCODE' => $pickup['zip'],
                'PICKUP_PHONE' => $pickup['phone'],
                'PICKUP_MOBILE' => $pickup['phone'],
                'RETURN_NAME' => $rto['name'],
                'RETURN_ADDRESS_LINE1' => $rto['address_1'],
                'RETURN_ADDRESS_LINE2' => $rto['address_2'] . ',' . $rto['city'] . ', ' . $rto['state'],
                'RETURN_PINCODE' => $rto['zip'],
                'RETURN_PHONE' => $rto['phone'],
                'RETURN_MOBILE' => $rto['phone'],
                'DG_SHIPMENT' => "false",
                //                'ADDITIONAL_INFORMATION' => array(
                //                    'INVOICE_NUMBER' => $ord['seller_order_id'],
                //                    'INVOICE_DATE' => date('d-M-Y', $ord['shipment_created']),
                //                    'SELLER_GSTIN' => '0',
                //                    'GST_HSN' => '0',
                //                    'GST_TAX_NAME' => 'NA',
                //                    'GST_TAX_BASE' => '0',
                //                    'GST_TAX_RATE_CGSTN' => '0',
                //                    'GST_TAX_RATE_SGSTN' => '0',
                //                    'GST_TAX_RATE_IGSTN' => '0',
                //                    'GST_TAX_TOTAL' => '0',
                //                    'GST_TAX_CGSTN' => '0',
                //                    'GST_TAX_SGSTN' => '0',
                //                    'GST_TAX_IGSTN' => '0'
                //                ),
            )
        );


        $data_1['json_input'] = json_encode($json_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.ecomexpress.in/apiv3/manifest_awb/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data_1,
        ));
        $response1 = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response1 = json_decode($response1);

        if (empty($response1)) {
            $this->error = 'Internal Error';
            return false;
        }

        $return = array();

        foreach ($response1->shipments as $pkg) {
            $return[$pkg->order_number]['status'] = 'success';
            $return[$pkg->order_number]['awb'] = $pkg->awb;
            if ($pkg->success != '1') {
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


        $data = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
            'awbs' => $awb,
        );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.ecomexpress.in/apiv2/cancel_awb/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($data),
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

        $data = array(
            'username' => $this->api_username,
            'password' => $this->api_password,
            'awb' => $awb,
            'order' => ''
        );



        $api_result = file_get_contents('https://plapi.ecomexpress.in/track_me/api/mawbd/?' . http_build_query($data));
        $xmlObject = new \SimpleXMLElement($api_result);
        $array = [];
        foreach ($xmlObject->object as $object) {
            $awb = [];
            foreach ($object->field as $field) {
                if ($field['name'] == 'scans') {
                    $awb[(string) $field['name']] = [];
                    foreach ($field as $stageObject) {
                        $scanStage = [];
                        foreach ($stageObject->field as $stageField) {
                            $scanStage[(string) $stageField['name']] = (string) $stageField;
                        }
                        $awb[(string) $field['name']] = array_merge($awb[(string) $field['name']], [$scanStage]);
                    }
                } else {
                    $awb[(string) $field['name']] = (string) $field;
                }
            }
            $array[$awb['awb_number']] = $awb;
        }


        if (empty($array))
            return false;

        $array = json_decode(json_encode($array));

        $return = array();
        foreach ($array as $shipment) {
            $history = array();
            if (!empty($shipment->scans)) {
                foreach ($shipment->scans as $scan) {
                    $ship_status = $this->getShipStatus($scan->status);
                    $history[] = array(
                        'event_time' => strtotime(str_replace(',', '', $scan->updated_on)),
                        'status_code' => $scan->reason_code_number,
                        'location' => $scan->city_name,
                        'message' => !empty($scan->reason_code) ? $scan->reason_code : $scan->status,
                        'status' => $scan->status,
                        'ship_status' => $ship_status,
                    );
                }
            }
            $return[$shipment->awb_number]['history'] = $history;
        }


        return $return;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        if (strpos($status, 'shipment connected') !== false) {
            $status = 'in transit';
        }
        if (strpos($status, 'shipment out for delivery') !== false) {
            $status = 'out for delivery';
        }

        if (strpos($status, 'shipment attempted') !== false) {
            $status = 'exception';
        }

        if (strpos($status, 'delivery attempt to be made') !== false) {
            $status = 'in transit';
        }

        if (strpos($status, 'pickup failed') !== false) {
            $status = 'pickup assigned';
        }

        if (strpos($status, 'picked rescheduled') !== false) {
            $status = 'pickup assigned';
        }

        if (strpos($status, 'redirection under new airwaybill number') !== false) {
            $status = 'rto';
        }


        switch (strtolower($status)) {
            case 'soft data uploaded':
            case 'pickup assigned':
            case 'out for pickup':
            case 'pickup rescheduled for next day':
                $ship_status = 'pending pickup';
                break;
            case 'shipment picked up':
            case 'shipment in-scan':
            case 'in transit':
            case 'bag connected from dc':
            case 'in-transit':
            case 'bag scanned at dc':
            case 'shipment in-scan':
            case 'bag scanned at hub':
            case 'bag connected from hub':
            case 'shipment in-scan at dc':
            case 'redirection under same airwaybill':
            case 'ofd lock applied':
            case 'ofd lock revoked':
                $ship_status = 'in transit';
                break;
            case 'exception':
            case 'shipment un-delivered':
                $ship_status = 'exception';
                break;
            case 'out for delivery':

                $ship_status = 'out for delivery';
                break;
            case 'shipment delivered':
                $ship_status = 'delivered';
                break;
            case 'shipment rto lock':
            case 'rto':
                $ship_status = 'rto';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}
