<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bluedart extends MY_lib
{

    private $api_url;
    private $licence_key;
    private $tracking_key;
    private $login_id;
    private $customer_code;
    private $area_code;
    private $api_version;

    private $account_type;

    public function __construct($config = false)
    {
        parent::__construct();


        $this->licence_key = $this->CI->config->item('bluedart_licence_key');
        $this->tracking_key = $this->CI->config->item('bluedart_tracking_key');
        $this->api_version = $this->CI->config->item('bluedart_api_version');
        $this->login_id = $this->CI->config->item('bluedart_login_id');
        $this->customer_code = $this->CI->config->item('bluedart_customer_code');
        $this->area_code = $this->CI->config->item('bluedart_area_code');
        $api_mode = $this->CI->config->item('bluedart_api_mode');

        if (!empty($config['mode']))
            switch ($config['mode']) {
                case 'bluedart_24':
                    $this->licence_key = $this->CI->config->item('bluedart_24_licence_key');
                    $this->tracking_key = $this->CI->config->item('bluedart_24_tracking_key');
                    $this->api_version = $this->CI->config->item('bluedart_24_api_version');
                    $this->login_id = $this->CI->config->item('bluedart_24_login_id');
                    $this->customer_code = $this->CI->config->item('bluedart_24_customer_code');
                    $this->area_code = $this->CI->config->item('bluedart_24_area_code');
                    $api_mode = $this->CI->config->item('bluedart_24_api_mode');

                    $this->account_type = 'bluedart_24';
                    break;
            }

        $this->api_url = "http://netconnect.bluedart.com/Ver{$this->api_version}/";
        if ($api_mode == 'demo')
            $this->api_url .= 'Demo/';
    }

    function createOrder($order = array())
    {
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }

        $path_to_wsdl = "{$this->api_url}ShippingAPI/WayBill/WayBillGeneration.svc?wsdl";
        $soap = new SoapClient($path_to_wsdl, array(
            'trace' => 1,
            'style' => SOAP_DOCUMENT,
            'use' => SOAP_LITERAL,
            'soap_version' => SOAP_1_2
        ));
        ini_set("soap.wsdl_cache_enabled", "0");
        $soap->__setLocation("{$this->api_url}ShippingAPI/WayBill/WayBillGeneration.svc");

        $soap->sendRequest = true;
        $soap->printRequest = false;
        $soap->formatXML = true;

        $actionHeader = new SoapHeader('http://www.w3.org/2005/08/addressing', 'Action', 'http://tempuri.org/IWayBillGeneration/GenerateWayBill', true);
        $soap->__setSoapHeaders($actionHeader);

        $pickup = $order['pickup'];
        $customer = $order['customer'];
        $ord = $order['order'];
        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;

        $products = $order['products'];
        $product_full_name = !empty($products) ? implode(', ', array_column($products, 'name')) : '';
        $product_name = str_split($product_full_name, 30);
        $params = array(
            'Request' =>
            array(
                'Consignee' =>
                array(
                    'ConsigneeAddress1' => !empty($customer['address']) ? $customer['address'] : '',
                    'ConsigneeAddress2' => !empty($customer['address_2']) ? $customer['address_2'] : '',
                    'ConsigneeAddress3' => (!empty($customer['city']) ? $customer['city'] : '') . (!empty($customer['state']) ? ',' . $customer['state'] : ''),
                    'ConsigneeMobile' => !empty($customer['phone']) ? $customer['phone'] : '',
                    'ConsigneeName' => !empty($customer['name']) ? $customer['name'] : '',
                    'ConsigneePincode' => !empty($customer['zip']) ? $customer['zip'] : '',
                ),
                'Returnadds' => array(
                    'ReturnAddress1' => $rto['address_1'],
                    'ReturnAddress2' => $rto['address_2'],
                    'ReturnAddress3' => $rto['city'],
                    'ReturnPincode' => $rto['zip'],
                    'ReturnMobile' => $rto['phone'],
                    'ReturnContact' => $rto['contact_name'],
                ),
                'Services' =>
                array(
                    'ActualWeight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                    'CollectableAmount' => ($ord['payment_method'] == 'prepaid') ? '0' : $ord['total'],
                    'SubProductCode' => ($ord['payment_method'] == 'prepaid') ? 'P' : 'C',
                    'Commodity' =>
                    array(
                        'CommodityDetail1' => (!empty($product_name[0])) ? $product_name[0] : '',
                        'CommodityDetail2' => (!empty($product_name[1])) ? $product_name[1] : '',
                        'CommodityDetail3' => (!empty($product_name[2])) ? $product_name[2] : '',
                    ),
                    'CreditReferenceNo' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
                    'DeclaredValue' => $ord['total'],
                    'Dimensions' => array(
                        'Dimension' =>
                        array(
                            'Breadth' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
                            'Count' => '1',
                            'Height' => !empty($ord['height']) ? $ord['height'] : '10',
                            'Length' => !empty($ord['length']) ? $ord['length'] : '10',
                        ),
                    ),
                    'PickupDate' => date("Y-m-d", strtotime("+1 day")),
                    'PickupTime' => '1800',
                    'PieceCount' => '1',
                    'ProductCode' => 'A',
                    'ProductType' => 'Dutiables',
                    'PDFOutputNotRequired' => true,
                    'RegisterPickup' => false,
                    'PackType' => '', //'L',
                    'SpecialInstruction' => mb_strimwidth($product_full_name, 0, 50),
                ),
                'Shipper' =>
                array(
                    'CustomerAddress1' => $pickup['address_1'],
                    'CustomerAddress2' => $pickup['address_2'],
                    'CustomerAddress3' => $pickup['city'] . ', ' . $pickup['state'],
                    'CustomerCode' => $this->customer_code,
                    'CustomerMobile' => $pickup['phone'],
                    'CustomerName' => $pickup['name'],
                    'CustomerPincode' => $pickup['zip'],
                    'IsToPayCustomer' => false,
                    'OriginArea' => ($this->account_type == 'bluedart_24') ? $pickup['area_code'] : 'GGN',
                    'Sender' => $pickup['name'],
                    'VendorCode' => sprintf("%06d", $ord['user_id'])
                ),

            ),
            'Profile' =>
            array(
                'Api_type' => 'S',
                'Area' => $this->area_code,
                'Customercode' => $this->customer_code,
                'LicenceKey' => $this->licence_key,
                'LoginID' => $this->login_id,
                'Version' => $this->api_version
            )
        );

        if (empty($this->account_type)) {
            $pickup_four_digit = substr($pickup['zip'], 0, 4);

            if ($pickup_four_digit == '4740') {
                $params['Request']['Shipper']['OriginArea'] = 'GWL';
                $params['Request']['Shipper']['CustomerCode'] = '282004';
                $params['Profile']['Area'] = 'ALL';
                $params['Profile']['Customercode'] = '282004';
            }

            if ($pickup_four_digit == '3950') {
                $params['Request']['Shipper']['OriginArea'] = 'SUR';
                $params['Request']['Shipper']['CustomerCode'] = '283345';
                $params['Profile']['Area'] = 'ALL';
                $params['Profile']['Customercode'] = '283345';
            }
        }


        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $params);


        try {
            $result = $soap->__soapCall('GenerateWayBill', array($params));

            $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $result);

            if (empty($result->GenerateWayBillResult)) {
                $this->error = 'Unable to create shipment';
                return false;
            }



            if ($result->GenerateWayBillResult->IsError == '1') {
                $this->error = $result->GenerateWayBillResult->Status->WayBillGenerationStatus->StatusInformation;
                return false;
            }

            if (!empty($result->GenerateWayBillResult->AWBNo)) {

                $return[$ord['shipment_id']] = array(
                    'awb' => $result->GenerateWayBillResult->AWBNo,
                    'status' => 'success',
                    'shipment_info_1' => $result->GenerateWayBillResult->DestinationArea . ' / ' . $result->GenerateWayBillResult->DestinationLocation,
                );

                return $return;
            }

            $this->error = 'Unable to create shipment';
            return false;
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }


    function cancelAWB($awb = false)
    {
        if (!$awb)
            return false;

        $path_to_wsdl = "{$this->api_url}ShippingAPI/WayBill/WayBillGeneration.svc?wsdl";
        $soap = new SoapClient($path_to_wsdl, array(
            'trace' => 1,
            'style' => SOAP_DOCUMENT,
            'use' => SOAP_LITERAL,
            'soap_version' => SOAP_1_2
        ));
        ini_set("soap.wsdl_cache_enabled", "0");
        $soap->__setLocation("{$this->api_url}ShippingAPI/WayBill/WayBillGeneration.svc");

        $soap->sendRequest = true;
        $soap->printRequest = false;
        $soap->formatXML = true;

        $actionHeader = new SoapHeader('http://www.w3.org/2005/08/addressing', 'Action', 'http://tempuri.org/IWayBillGeneration/CancelWaybill', true);
        $soap->__setSoapHeaders($actionHeader);

        $params = array(
            'Request' =>
            array(
                'AWBNo' => $awb
            ),
            'Profile' =>
            array(
                'Api_type' => 'S',
                'Area' => $this->area_code,
                'Customercode' => $this->customer_code,
                'LicenceKey' => $this->licence_key,
                'LoginID' => $this->login_id,
                'Version' => $this->api_version
            )
        );


        try {
            $result = $soap->__soapCall('CancelWaybill', array($params));
            if (empty($result->CancelWaybillResult)) {
                $this->error = 'Unable to cancel AWB';
                return false;
            }

            if ($result->CancelWaybillResult->IsError == '1') {
                $this->error = $result->CancelWaybillResult->Status->WayBillGenerationStatus->StatusInformation;
                return false;
            }


            return true;
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    function pickup($packets = 1, $date = false, $time = false, $location = array())
    {
        $path_to_wsdl = "{$this->api_url}ShippingAPI/Pickup/PickupRegistrationService.svc?wsdl";
        $soap = new SoapClient($path_to_wsdl, array(
            'trace' => 1,
            'style' => SOAP_DOCUMENT,
            'use' => SOAP_LITERAL,
            'soap_version' => SOAP_1_2
        ));
        ini_set("soap.wsdl_cache_enabled", "0");
        $soap->__setLocation("{$this->api_url}ShippingAPI/Pickup/PickupRegistrationService.svc");

        $soap->sendRequest = true;
        $soap->printRequest = false;
        $soap->formatXML = true;

        $actionHeader = new SoapHeader('http://www.w3.org/2005/08/addressing', 'Action', 'http://tempuri.org/IPickupRegistration/RegisterPickup', true);
        $soap->__setSoapHeaders($actionHeader);


        $params = array(
            'request' =>
            array(
                'AreaCode' => ($this->account_type == 'bluedart_24') ? $location->area_code : $this->area_code,
                'CustomerCode' => $this->customer_code,
                'ProductCode' => 'A',
                'ShipmentPickupDate' => $date,
                'ShipmentPickupTime' => date('H:i', strtotime($date . ' ' . $time)),
                'OfficeCloseTime' => '19:30',
                'ContactPersonName' => $location->contact_name,
                'CustomerAddress1' => mb_strimwidth($location->address_1, 0, 30),
                'CustomerAddress2' => mb_strimwidth($location->address_2, 0, 30),
                'CustomerAddress3' => mb_strimwidth($location->city, 0, 30),
                'CustomerName' => $location->name,
                'CustomerPincode' => $location->zip,
                'CustomerTelephoneNumber' => $location->phone,
                'MobileTelNo' => $location->phone,
                'NumberofPieces' => $packets,
                'VolumeWeight' => round($packets * 0.5),
                'WeightofShipment' => round($packets * 0.5),
                'SubProducts' => ['DART PLUS'],
            ),
            'profile' =>
            array(
                'Api_type' => 'S',
                'Area' => $this->area_code,
                'Customercode' => $this->customer_code,
                'LicenceKey' => $this->licence_key,
                'LoginID' => $this->login_id,
                'Version' => $this->api_version
            )
        );

        if (empty($this->account_type)) {
            $pickup_four_digit = substr($location->zip, 0, 4);


            if ($pickup_four_digit == '4740') {
                $params['request']['AreaCode'] = 'GWL';
                $params['request']['CustomerCode'] = '282004';
                $params['profile']['Area'] = 'ALL';
                $params['profile']['Customercode'] = '282004';
            }

            if ($pickup_four_digit == '3950') {
                $params['request']['AreaCode'] = 'SUR';
                $params['request']['CustomerCode'] = '283345';
                $params['profile']['Area'] = 'ALL';
                $params['profile']['Customercode'] = '283345';
            }
        }

        $rand = date('H_i_s');


        // $log = new Logs();
        // $log->create('Pickup_Request_BD_' . $rand, 'Request Data', $params);



        try {
            $result = $soap->__soapCall('RegisterPickup', array($params));

            //$log->create('Pickup_Request_BD_' . $rand, 'Response Data', $result);

            if (empty($result->RegisterPickupResult))
                return false;

            if ($result->RegisterPickupResult->IsError == '1')
                return false;

            return $result->RegisterPickupResult->TokenNumber;
        } catch (Exception $e) {
            echo $this->error = $e->getMessage();
            return false;
        }
    }

    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $data = array(
            'handler' => 'tnt',
            'action' => 'custawbquery',
            'loginid' => $this->login_id,
            'awb' => 'awb',
            'numbers' => $awb,
            'format' => 'json',
            'lickey' => $this->tracking_key,
            'verno' => '1.9',
            'scan' => '1'
        );


        $opts = array(
            'http' =>
            array(
                'method' => 'GET',
                'header' => array(
                    'Content-type: application/x-www-form-urlencoded\r\n',
                ),
            ),
            "ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
            ),
        );

        $context = stream_context_create($opts);
        $api_result = file_get_contents('https://api.bluedart.com/servlet/RoutingServlet?' . http_build_query($data), false, $context);
        $xml = simplexml_load_string($api_result);
        $json = json_encode($xml);
        $response = json_decode($json);




        if (empty($response))
            return false;



        $shipment = false;
        if (is_array($response->Shipment) && isset($response->Shipment[0])) {
            $shipment = $response->Shipment[0];
        } else {
            $shipment = $response->Shipment;
        }

        $rto_awb = '';

        if ($shipment->StatusType == 'RT' && !empty($shipment->NewWaybillNo)) {
            $rto_awb = $shipment->NewWaybillNo;
        }


        if (empty($shipment->Scans->ScanDetail))
            return false;

        $return = array();

        $scans = $shipment->Scans->ScanDetail;


        if (!array_key_exists('0', $scans)) {
            $a_scan = $scans;
            $scans = array();
            $scans[0] = $a_scan;
        }

        $delivered_time = 0;
        $history = array();
        $status_wise_logs = array();
        $hub_wise_logs = array();
        foreach ($scans as $scan) {
            $scan_status = trim(rtrim($scan->Scan, "|"));
            $ship_status = $this->getShipStatus($scan->ScanCode, $scan->ScanGroupType);
            $his = array(
                'event_time' => strtotime($scan->ScanDate . ' ' . $scan->ScanTime),
                'status_code' => $scan->ScanType,
                'location' => $scan->ScannedLocation . " ({$scan->ScannedLocationCode})",
                'message' => $scan_status,
                'status' => $scan_status,
                'ship_status' => $ship_status,
                'rto_awb' => $rto_awb
            );
            $history[] = $his;
            if ($ship_status == 'delivered') {
                $delivered_time = strtotime($scan->ScanDate . ' ' . $scan->ScanTime);
            }

            $status_wise_logs[$ship_status][] = $his;
            $hub_wise_logs[strtolower($scan->ScannedLocationCode)][] = strtotime($scan->ScanDate . ' ' . $scan->ScanTime);
        }

        //calculate reached at destination hub date
        $reached_at_des_hub = '';
        if (!empty($hub_wise_logs[strtolower($shipment->DestinationAreaCode)])) {
            sort($hub_wise_logs[strtolower($shipment->DestinationAreaCode)]);
            $reached_at_des_hub = $hub_wise_logs[strtolower($shipment->DestinationAreaCode)][0];
        }

        $return_awb = array(
            'pickup_time' => (!empty($shipment->PickUpDate)) ? strtotime($shipment->PickUpDate . ' ' . $shipment->PickUpTime) :  '',
            'delivered_time' => $delivered_time,
            'weight' => (!empty($shipment->Weight)) ? $shipment->Weight * 1000 :  0,
            'shipment_status' => (!empty($shipment->Status)) ? strtolower($shipment->Status) :  '',
            'expected_delivery_date' => (!empty($shipment->ExpectedDeliveryDate)) ? strtotime($shipment->ExpectedDeliveryDate . ' 19:00:00') :  '',
            'reached_at_destination_hub' => $reached_at_des_hub,
            'history' => $history
        );

        //calculate out for delivery attempts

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
                    $return_awb['total_ofd_attempts'] = count($ofd_logs);
                    array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                    $i = 0;
                    foreach ($ofd_logs as $of_key => $of_log) {
                        $return_awb['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                        $return_awb['last_attempt_date'] = $of_log['event_time'];
                    }
                    break;
                case 'rto in transit':
                    $rto_logs = $s_w_l;
                    array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                    $return_awb['rto_mark_date'] = $rto_logs[0]['event_time'];
                    break;
                case 'exception':
                    $exception_logs = $s_w_l;
                    array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                    $return_awb['last_ndr_date'] = $exception_logs[0]['event_time'];
                    $return_awb['last_ndr_reason'] = $exception_logs[0]['message'];
                    break;
            }
        }



        $return[$awb] = $return_awb;

        return $return;
    }

    function getShipStatus($scan_code = false, $scan_group = false)
    {

        $group = strtoupper($scan_code . '-' . $scan_group);

        switch ($group) {
            case '016-S':
            case '017-S':
            case '018-S':
            case '500-T':
            case '501-S':
            case '501-T':
            case '502-S':
            case '502-T':
            case '503-T':
            case '504-S':
            case '504-T':
            case '505-T':
            case '506-T':
            case '507-T':
            case '508-T':
            case '509-T':
            case '510-T':
            case '511-T':
            case '512-T':
            case '513-T':
            case '514-T':
            case '531-T':
            case '532-T':
            case '533-T':
            case '534-T':
            case '535-T':
            case '536-T':
            case '537-T':
            case '539-T':
            case '540-T':
            case '541-T':
            case '542-T':
            case '543-T':
            case '544-T':
            case '555-T':
            case '590-T':
            case '591-T':
            case '592-T':
            case '593-T':
            case '594-T':
            case '595-T':
            case '007-T':
            case '351-T':
            case '596-T':
            case '505-S':
                $ship_status = 'pending pickup';
                break;
            case '024-S':
            case '025-S':
            case '538-T':
            case '001-S':
            case '001-T':
            case '003-S':
            case '004-S':
            case '005-T':
            case '007-S':
            case '009-S':
            case '011-S':
            case '012-S':
            case '015-S':
            case '017-T':
            case '020-S':
            case '021-S':
            case '021-T':
            case '022-S':
            case '023-S':
            case '024-T':
            case '027-T':
            case '033-T':
            case '045-T':
            case '046-T':
            case '049-T':
            case '050-T':
            case '052-T':
            case '055-T':
            case '057-T':
            case '059-T':
            case '060-T':
            case '062-T':
            case '066-T':
            case '068-T':
            case '077-T':
            case '080-T':
            case '100-S':
            case '101-T':
            case '103-T':
            case '106-T':
            case '107-T':
            case '111-T':
            case '132-T':
            case '142-T':
            case '143-T':
            case '146-T':
            case '147-T':
            case '152-T':
            case '174-T':
            case '206-T':
            case '207-T':
            case '208-T':
            case '209-T':
            case '210-T':
            case '211-T':
            case '212-T':
            case '213-T':
            case '214-T':
            case '215-T':
            case '006-S':
            case '014-S':
            case '070-T':
            case '065-T':
            case '030-T':
            case '301-T':
            case '312-T':
            case '353-T':
            case '303-T':
            case '313-T':
            case '305-T':
            case '311-T':
            case '306-T':
            case '307-T':
            case '166-T':
            case '027-S':
            case '302-T':
            case '304-T':
            case '310-T':
            case '315-T':
            case '026-S':
            case '185-T':
            case '106-S':
            case '140-T':
            case '179-T':
            case '180-T':
            case '181-T':
            case '182-T':
            case '183-T':
            case '189-T':
            case '224-T':
            case '221-T':
            case '222-T':
            case '316-T':
            case '220-T':
            case '121-T':
            case '120-T':
            case '192-T':
            case '028-S':
                $ship_status = 'in transit';
                break;
            case '002-T':
            case '003-T':
            case '004-T':
            case '008-T':
            case '009-T':
            case '010-S':
            case '010-T':
            case '011-T':
            case '012-T':
            case '013-T':
            case '014-T':
            case '015-T':
            case '019-T':
            case '020-T':
            case '025-T':
            case '029-T':
            case '032-T':
            case '034-T':
            case '036-T':
            case '037-T':
            case '044-T':
            case '048-T':
            case '054-T':
            case '058-T':
            case '067-T':
            case '071-T':
            case '073-T':
            case '076-T':
            case '078-T':
            case '095-T':
            case '096-T':
            case '097-T':
            case '099-T':
            case '100-T':
            case '110-T':
            case '130-T':
            case '133-T':
            case '135-T':
            case '136-T':
            case '137-T':
            case '139-T':
            case '145-T':
            case '148-T':
            case '150-T':
            case '151-T':
            case '154-T':
            case '175-T':
            case '178-T':
            case '186-T':
            case '201-T':
            case '202-T':
            case '203-T':
            case '204-T':
            case '205-T':
            case '308-T':
            case '309-T':
            case '314-T':
            case '008-S':
            case '217-T':
            case '218-T':
            case '777-T':
            case '042-T':
            case '056-T':
            case '190-T':
                $ship_status = 'exception';
                break;
            case '002-S':
            case '035-T':
            case '219-T':
                $ship_status = 'out for delivery';
                break;
            case '000-T':
            case '005-S':
                $ship_status = 'delivered';
                break;
            case '074-T':
            case '019-S':
            case '503-S':
            case '016-T':
            case '104-T':
            case '123-T':
            case '223-T':
            case '024-RS':
            case '025-RS':
            case '001-RS':
            case '001-RT':
            case '002-RS':
            case '002-RT':
            case '003-RS':
            case '003-RT':
            case '004-RS':
            case '004-RT':
            case '005-RS':
            case '005-RT':
            case '007-RS':
            case '007-RT':
            case '008-RT':
            case '009-RS':
            case '009-RT':
            case '010-RS':
            case '010-RT':
            case '011-RS':
            case '011-RT':
            case '012-RS':
            case '012-RT':
            case '013-RT':
            case '014-RT':
            case '015-RS':
            case '015-RT':
            case '016-RT':
            case '017-RT':
            case '019-RT':
            case '020-RS':
            case '020-RT':
            case '021-RS':
            case '021-RT':
            case '022-RS':
            case '023-RS':
            case '024-RT':
            case '025-RT':
            case '027-RT':
            case '029-RT':
            case '032-RT':
            case '033-RT':
            case '034-RT':
            case '035-RT':
            case '036-RT':
            case '037-RT':
            case '044-RT':
            case '045-RT':
            case '046-RT':
            case '048-RT':
            case '049-RT':
            case '050-RT':
            case '052-RT':
            case '054-RT':
            case '055-RT':
            case '057-RT':
            case '058-RT':
            case '059-RT':
            case '060-RT':
            case '062-RT':
            case '066-RT':
            case '067-RT':
            case '068-RT':
            case '071-RT':
            case '073-RT':
            case '074-RT':
            case '076-RT':
            case '077-RT':
            case '078-RT':
            case '080-RT':
            case '095-RT':
            case '096-RT':
            case '097-RT':
            case '099-RT':
            case '100-RS':
            case '100-RT':
            case '101-RT':
            case '103-RT':
            case '104-RT':
            case '106-RT':
            case '107-RT':
            case '110-RT':
            case '111-RT':
            case '123-RT':
            case '129-RT':
            case '130-RT':
            case '132-RT':
            case '133-RT':
            case '135-RT':
            case '136-RT':
            case '137-RT':
            case '139-RT':
            case '142-RT':
            case '143-RT':
            case '145-RT':
            case '146-RT':
            case '147-RT':
            case '148-RT':
            case '150-RT':
            case '151-RT':
            case '152-RT':
            case '154-RT':
            case '174-RT':
            case '175-RT':
            case '178-RT':
            case '186-RT':
            case '188-RT':
            case '201-RT':
            case '202-RT':
            case '203-RT':
            case '204-RT':
            case '205-RT':
            case '206-RT':
            case '207-RT':
            case '208-RT':
            case '209-RT':
            case '210-RT':
            case '211-RT':
            case '212-RT':
            case '213-RT':
            case '214-RT':
            case '215-RT':
            case '006-RS':
            case '014-RS':
            case '070-RT':
            case '065-RT':
            case '030-RT':
            case '301-RT':
            case '312-RT':
            case '353-RT':
            case '303-RT':
            case '308-RT':
            case '309-RT':
            case '313-RT':
            case '305-RT':
            case '311-RT':
            case '314-RT':
            case '306-RT':
            case '307-RT':
            case '166-RT':
            case '027-RS':
            case '351-RT':
            case '302-RT':
            case '304-RT':
            case '310-RT':
            case '315-RT':
            case '105-RT':
            case '026-RT':
            case '008-RS':
            case '026-RS':
            case '217-RT':
            case '218-RT':
            case '187-RT':
            case '185-RT':
            case '106-RS':
            case '140-RT':
            case '179-RT':
            case '180-RT':
            case '181-RT':
            case '182-RT':
            case '183-RT':
            case '098-RT':
            case '777-RT':
            case '219-RT':
            case '223-RT':
            case '189-RT':
            case '224-RT':
            case '221-RT':
            case '222-RT':
            case '316-RT':
            case '220-RT':
            case '352-RT':
            case '121-RT':
            case '120-RT':
            case '042-RT':
            case '056-RT':
            case '190-RT':
            case '191-RT':
            case '192-RT':
            case 'QC -RS':
            case 'QC -RT':
            case 'FED-RT':
            case 'FEP-RT':
            case 'SIG-RT':
            case 'POD-RT':
            case '028-RS':
                $ship_status = 'rto in transit';
                break;
            case '188-T':
            case '105-T':
            case '000-RT':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        // if ($status_code == 'RT') {
        //     return 'rto';
        // }

        // if (strpos($status, 'shipment handed over for further') !== false) {
        //     $status = 'in transit';
        // }
        // $status = strtolower($status);
        // switch ($status) {
        //     case 'shipment returned to shipper at pickup point':
        //     case 'shipment manifested - not received':
        //     case 'pickup registered':
        //         $ship_status = 'pending pickup';
        //         break;
        //     case 'undelivered shipment held at location':
        //     case 'shipment scan tallied':
        //     case 'pickup successful, sent for processing':
        //     case 'shipment arrived':
        //     case 'shipment further connected':
        //     case 'holiday, delivery on next business day':
        //     case 'transit connection scan':
        //     case 'shipment picked up':
        //     case 'delay caused beyond our control':
        //     case 'shipment arrived at hub':
        //     case 'canvas bag arrived at delivery loc':
        //     case 'clubbed canvas bag scan':
        //     case "network delay, will impact timely delivery":
        //     case 'shipment redirected on new airway bill':
        //     case 'shipment in transit':
        //     case 'held for octori/taxes':
        //     case 'on hold for regulatory paperwork':
        //     case 'shipment misrouted-will impact delivery':
        //     case 'shipment redirected on same awb':
        //     case 'in transit':
        //     case 'shpt rcvd at destn loc for dlvry attempt':
        //     case 'delivery  scheduled for next working day':
        //     case 'delivery delayed':
        //     case 'load on hold;space constraint in net veh':
        //     case 'necessary charges pending from consignee':
        //     case 'network delay, will impact delivery':
        //     case 'network delay, will impact timely | delivery':
        //         $ship_status = 'in transit';
        //         break;
        //     case 'attempt on next business day, p/u missed':
        //     case 'out of delivery area':
        //     case 'delivery attempted-premises closed':
        //     case "consignee's office on strike":
        //     case "consignee's address unlocatable/landmark needed":
        //     case 'contact customer service':
        //     case "consignee's address incorrect":
        //     case 'consignee refused to accept':
        //     case 'no such consignee at the given address':
        //     case 'consignee not available':
        //     case "c'nee shifted from the given address":
        //     case 'shipment refused-tender expired':
        //     case 'consignee not yet available':
        //     case 'consignee out of station':
        //     case 'shipment misplaced':
        //     case 'shipment destroyed':
        //     case 'scheduled for delivery next day':
        //     case 'on hold as requested by shipper':
        //     case 'delivery on next business day':
        //     case 'consignee refused to pay necessary charges':
        //     case 'wrong pincode, will impact delivery':
        //     case 'transporter strike-shipment undelivered':
        //     case 'natural disaster-shipment undelivered':
        //     case 'consignee refusing to give necesary identification':
        //     case 'shipment impounded by regulatory authority':
        //     case 'shipment damaged / lost':
        //     case 'prohibited area-entry restricted for delivery':
        //     case 'need department name/extention number':
        //     case 'consignee not available at given address':
        //     case 'bulk order, refused by consignee':
        //     case 'consignee wants open delivery, request declined':
        //     case 'consignee refused-wrong order':
        //     case 'no entry':
        //     case 'cnee name / surname mis-match':
        //     case 'consignee has given bde hal address':
        //     case 'consignee wants open delivery, request | declined':
        //     case 'consignee\'s address incomplete/incorrect':
        //     case 'consignee\'s address unlocatable/landmark | needed':
        //     case 'customer requested future delivery: hal':
        //     case 'delay caused beyond control':
        //     case 'fake booking/fake address':
        //     case 'consignee add is educational institution':
        //         $ship_status = 'exception';
        //         break;
        //     case 'shipment out for delivery':
        //     case 'out for delivery,  details awaited':
        //     case 'out for delivery; awaiting status':
        //         $ship_status = 'out for delivery';
        //         break;
        //     case 'shipment delivered':
        //     case 'shipment delivered-delv detail capture in progress':
        //         $ship_status = 'delivered';
        //         break;
        //     case 'rto at origin outscan for delivery':
        //     case 'shipment returned from origin':
        //     case 'return to shipper':
        //     case 'shipment returned':
        //     case 'delivered back to shipper':
        //     case 'shipment returned back to shipper':
        //     case 'undelivered return/redirect initiated':
        //         $ship_status = 'rto';
        //         break;
        //     default:
        //         $ship_status = '';
        // }

        return $ship_status;
    }
}
