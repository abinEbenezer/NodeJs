<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Xpressbees extends MY_lib
{

    private $api_key;
    private $mode;

    private $username;
    private $password;
    private $secretkey;
    private $authorization;
    private $business_account_name;
    private $versionnumber;
    private $courier_id; 

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_key = urlencode($this->CI->config->item('xpressbees_api_key'));
        $this->mode = 'air';
        $this->authorization = 'Bearer xyz';
        $this->versionnumber = 'v1';
        if (!empty($config['mode']))
            switch ($config['mode']) {
                case 'air':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key');
                    break;
                case 'surface':
                    $this->api_key = $this->CI->config->item('xpressbees_surface_api_key');
                    $this->mode = 'surface';
                    break;
                default:
                    $this->api_key = $this->CI->config->item('xpressbees_api_key');
            }
    }

    function createOrder($order = array())
    {
        if (empty($order))
        {
            $this->error = 'Invalid Order';
            return false;
        }
        $ord = $order['order'];
        $products = $order['products'];
        $customer = $order['customer'];
        $pickup = $order['pickup'];
        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;
        $user_id = $ord['user_id'];
        //get AWB no from DB
        $payment_type = (strtolower($ord['payment_method']) == 'prepaid') ? 'prepaid' : 'cod';
        $this->CI->db->select('id,awb_number');
        $this->CI->db->where('courier_id','1');
        $this->CI->db->where('used', '0');
        $this->CI->db->where('awb_type', $payment_type);
        $this->CI->db->where('mode', 'forward');
        $this->CI->db->order_by('rand()');
        $this->CI->db->limit(1);
        $q = $this->CI->db->get('ecom_awb_list');
        $awb_row = $q->row();
        if (empty($awb_row))
        {
            $this->error = 'AWB list empty';
            return false;
        }
        $awb = $awb_row->awb_number;

        $collectibleAmount = 0;
        if(strtolower($ord['payment_method']) == 'cod'){
            if($ord['collectable_amount'] > 0){
               $collectibleAmount = $ord['collectable_amount'];
            }else{
                $collectibleAmount = $ord['total'];
            }
        }
        
        $json_data = array(
            'ManifestID' => $ord['shipment_id'],
            'OrderType' => (strtolower($ord['payment_method']) == 'prepaid') ? 'Prepaid' : 'COD',
            'OrderNo' => $ord['shipment_id'],
            'PaymentStatus' => (strtolower($ord['payment_method']) == 'prepaid') ? 'Prepaid' : 'COD',
            'PickupVendor' => $pickup['name'],
            'PickVendorPhoneNo' => $pickup['phone'],
            'PickVendorAddress' => str_replace(',', ' ', $pickup['address_1'] . ', ' . $pickup['address_2']),
            'PickVendorCity' => $pickup['city'],
            'PickVendorState' => $pickup['state'],
            'PickVendorPinCode' => $pickup['zip'],
            'CustomerName' => !empty($customer['name']) ? $customer['name'] : '',
            'CustomerCity' => !empty($customer['city']) ? mb_strimwidth($customer['city'], 0, 50) : '',
            'CustomerState' => !empty($customer['state']) ? $customer['state'] : '',
            'ZipCode' => !empty($customer['zip']) ? $customer['zip'] : '',
            'CustomerAddressDetails' => array(
                array(
                    'Type' => 'Primary',
                    'Address' => str_replace(',', ' ', (!empty($customer['address']) ? $customer['address'] : '') . ', ' . (!empty($customer['address_2']) ? $customer['address_2'] : '') . ', ' . (!empty($customer['city']) ? $customer['city'] : '') . ' ' . (!empty($customer['state']) ? $customer['state'] : ''))
                )
            ),
            'CustomerMobileNumberDetails' => array(
                array(
                    'Type' => 'Primary',
                    'MobileNo' => !empty($customer['phone']) ? $customer['phone'] : '',
                    'AlternateNo' => !empty($customer['alternate_phone']) ? $customer['alternate_phone'] : '',
                )
            ),
            'RTOName' => $rto['contact_name'],
            'RTOMobileNo' => $rto['phone'],
            'RTOAddress' => str_replace(',', ' ', $rto['address_1'] . ', ' . $rto['address_2']),
            'RTOToCity' => $rto['city'],
            'RTOToState' => $rto['state'],
            'RTOPinCode' => $rto['zip'],
            'CollectibleAmount' => $collectibleAmount,
            'DeclaredValue' => (strtolower($ord['payment_method']) == 'cod') ? $ord['total'] : 0,
            'BillableWeight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
            'ShipLength' => !empty($ord['length']) ? $ord['length'] : '10',
            'ShipWidth' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
            'ShipHeight' => !empty($ord['height']) ? $ord['height'] : '10',
            'AirWayBillNO' => $awb,
            'ServiceType' => (strtolower($ord['shipping_state']) == 'andaman and nicobar' || strtolower($ord['shipping_state']) == strtolower('andaman and nicobar islands')) ? 'AIR' : 'SD',//'SD',
            'Quantity' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,
            'PickupVendorCode' => $pickup['warehouse_id'],
            'PickupType' => 'Vendor',
            'IsEssential' => ($ord['essential_order']) ? true : false,
            'IsDGShipmentType' => ($ord['dg_order']) ? true : false,
        );
        
        $data = array(
            'XBkey' => $this->api_key,
            'VersionNumber' => 'V6',
            'ManifestDetails' => $json_data
        );

        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $data, $user_id);

        $data = json_encode($data);

        // $this->CI->db->where('id', $awb);
        // $this->CI->db->set('used', '1');
        // $q = $this->CI->db->update('ecom_awb_list');

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            
            CURLOPT_URL => 'http://xbclientapi.xbees.in/POSTShipmentService.svc/AddManifestDetails',
            // CURLOPT_URL => 'http://api.staging.shipmentmanifestation.xbees.in/shipmentmanifestation/forward',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $response, $user_id);

        if (empty($response->AddManifestDetails)) {
            $this->error = 'Internal Error';
            return false;
        }

        $return = array();
        foreach ($response->AddManifestDetails as $pkg)
        {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $pkg->AWBNo;
            if ($pkg->ReturnMessage != 'successful')
            {
                $return[$ord['shipment_id']]['status'] = 'error';
                $return[$ord['shipment_id']]['awb'] = $pkg->ReturnMessage;
            }
            else
            {
                $this->CI->db->where('id', $awb_row->id);
                $this->CI->db->set('used', '1');
                $q = $this->CI->db->update('ecom_awb_list');
            }
        }
        return $return;
    }

    function cancelAWB($awb = false)
    {
        if (!$awb)
            return false;

        $data = array(
            'XBkey' => $this->api_key,
            'AWBNumber' => $awb,
            'RTOReason' => 'Seller Cancelled'
        );

        $data = json_encode($data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://xbclientapi.xbees.in/POSTShipmentService.svc/RTONotifyShipment',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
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

        $data = array(
            'XBkey' => $this->api_key,
            'AWBNo' => $awb,
        );

        $data = json_encode($data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://xbclientapi.xbees.in/TrackingService.svc/GetShipmentSummaryDetails',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (defined('print_tracking') && print_tracking == 'yes') {
            pr($response);
        }
        

        $return = array();
        if (empty($response))
            return false;

        foreach ($response as $shipment) {
            $history = array();
            $retn = array();
            $reached_at_destination = array();
            $status_wise_logs = array();
            if (!empty($shipment->ShipmentSummary)) {
                foreach ($shipment->ShipmentSummary as $scan) {
                    $ship_status = $this->getShipStatus($scan->StatusCode);
                    $his = array(
                        'event_time' => strtotime($scan->StatusDate . ' ' . $scan->StatusTime),
                        'status_code' => $scan->StatusCode,
                        'location' => $scan->Location,
                        'message' => $scan->Status,
                        'status' => $scan->Status,
                        'ship_status' => $ship_status,
                    );

                    if (!empty($scan->PickUpDate))
                        $retn['pickup_time'] = strtotime($scan->PickUpDate . ' ' . $scan->PickUpTime);

                    if (!empty($scan->ExpectedDeliveryDate))
                        $retn['expected_delivery_date'] = strtotime($scan->ExpectedDeliveryDate);

                    if (!empty($scan->Weight))
                        $retn['weight'] = $scan->Weight;

                    if ($scan->StatusCode == 'RAD')
                        $reached_at_destination[] = strtotime($scan->StatusDate . ' ' . $scan->StatusTime);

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

                $retn['reached_at_destination_hub'] = (!empty($reached_at_destination)) ? min($reached_at_destination) : 0;
                $retn['history'] = $history;

                array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
                $retn['shipment_status'] = strtolower($history[0]['status']);
            }

            $return[$shipment->AWBNo] = $retn;
        }

        if (defined('print_tracking') && print_tracking == 'yes') {
            pr($return);
        }
        

        return $return;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch (strtolower($status)) {
            case 'drc':
            case 'puc':
            case 'ofp':
            case 'pnd':
                $ship_status = 'pending pickup';
                break;
            case 'pud':
            case 'pkd':
            case 'it':
            case 'rad':
            //case 'lost':
           // case 'std':
            case 'stg':
                $ship_status = 'in transit';
                break;
            case 'ofd':
                $ship_status = 'out for delivery';
                break;
            case 'ud':
                $ship_status = 'exception';
                break;
            case 'dlvd':
                $ship_status = 'delivered';
                break;
            case 'rton':
            case 'rto':
            case 'rao':
            case 'rto-it':
            case 'rto-ofd':
            case 'rto-stg':
            case 'rtu':
                $ship_status = 'rto in transit';
                break;
            case 'rtd':
                $ship_status = 'rto delivered';
                break;
            case 'std':
                $ship_status = 'damaged';
                break;
            case 'lost':
                $ship_status = 'lost';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}