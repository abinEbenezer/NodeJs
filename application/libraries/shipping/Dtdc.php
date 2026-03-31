<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dtdc extends MY_lib
{

    private $cust_id;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->cust_id = $this->CI->config->item('dtdc_cust_id');
        $this->service_type = 'express';
        if (!empty($config['mode']))
            switch ($config['mode']) {
                case 'surface':
                    $this->service_type = 'ground express';
                    break;
                default:
                    $this->service_type = 'express';
            }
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

        $product_code = !empty($products) ? implode(',', array_column($products, 'sku')) : '0022';
        if ($product_code == '')
            $product_code = '0022';

        $data = array(
            'Customer' => array(
                'CUSTCD' => $this->cust_id
            ),
            'DocketList' => array(
                array(
                    'AgentID' => '',
                    'AwbNo' => '',
                    'CPD' => '',
                    'CollectableAmount' => (strtolower($ord['payment_method']) == 'cod') ? $ord['total'] : 0,
                    'CustomerName' => !empty($customer['name']) ? $customer['name'] : '',
                    'Consg_Number' => '',
                    'Consolidate_EW' => '',
                    'Ewb_Number' => '',
                    'GST_REG_STATUS' => 'N',
                    'HSN_code' => '',
                    'Invoice_Ref' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
                    'IsPudo' => 'N',
                    'ItemName' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 50) : '',
                    'Mode' => (strtolower($ord['payment_method']) == 'cod') ? 'C' : 'P',
                    'NoOfPieces' => !empty($products) ? array_sum(array_column($products, 'qty')) : '1',
                    'OrderConformation' => 'Y',
                    'OrderNo' => !empty($ord['shipment_id']) ? $ord['shipment_id'] : rand(11111, 99999),
                    'ProductCode' => $product_code,
                    'PudoId' => '',
                    'RateCalculation' => 'N',
                    'REASON_TRANSPORT' => '',
                    'Seller_GSTIN' => '',
                    'ShippingAdd1' => !empty($customer['address']) ? $customer['address'] : '',
                    'ShippingAdd2' => !empty($customer['address_2']) ? $customer['address_2'] : '',
                    'ShippingCity' => !empty($customer['city']) ? $customer['city'] : '',
                    'ShippingState' => !empty($customer['state']) ? $customer['state'] : '',
                    'ShippingEmailId' => '',
                    'ShippingMobileNo' => !empty($customer['phone']) ? $customer['phone'] : '',
                    'ShippingTelephoneNo' => !empty($customer['phone']) ? $customer['phone'] : '',
                    'ShippingZip' => !empty($customer['zip']) ? $customer['zip'] : '',
                    'Shipping_GSTIN' => $pickup['gst'],
                    'TotalAmount' => !empty($ord['total']) ? $ord['total'] : '',
                    'TransDistance' => '',
                    'TransporterID' => '',
                    'TransporterName' => '',
                    'TypeOfDelivery' => 'Home delivery',
                    'TypeOfService' => $this->service_type,
                    'UOM' => 'Per KG',
                    'VendorAddress1' => $pickup['address_1'],
                    'VendorAddress2' => $pickup['address_2'] . ',' . $pickup['city'] . ', ' . $pickup['state'],
                    'VendorName' => $pickup['name'],
                    'VendorPincode' => $pickup['zip'],
                    'VendorTeleNo' => $pickup['phone'],
                    'Weight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                    'Length' => !empty($ord['length']) ? $ord['length'] : '10',
                    'Breath' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
                    'Height' => !empty($ord['height']) ? $ord['height'] : '10',
                ),
            )
        );

        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $data);


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://instacom.dotzot.in/restservice/pushorderdataservice.svc/pushorderdata_pudo_gst',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json"
            ),
            CURLOPT_POSTFIELDS => json_encode($data),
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

        foreach ($response as $pkg) {
            $return[$pkg->OrderNo]['status'] = 'success';
            $return[$pkg->OrderNo]['awb'] = $pkg->DockNo;
            if ($pkg->Succeed == 'No') {
                $return[$pkg->OrderNo]['status'] = 'error';
                $return[$pkg->OrderNo]['awb'] = $pkg->Reason;
            }
        }

        return $return;
    }

    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $data = array(
            'DocketNo' => $awb
        );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://instacom.dotzot.in/RestService/DocketTrackingService.svc/GetDocketTrackingDetails',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json"
            ),
            CURLOPT_POSTFIELDS => json_encode($data),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);


        $response = json_decode($response);


        $return = array();

        foreach ($response as $shipment) {
            $delivered_time = 0;
            $history = array();
            $status_wise_logs = array();
            $hub_wise_logs = array();
            if (!empty($shipment->Detail)) {
                foreach ($shipment->Detail as $scan) {
                    $ship_status = $this->getShipStatus($scan->TRACKING_CODE);
                    $date = explode('/', $scan->EVENTDATE);
                    $his = array(
                        'event_time' => strtotime($date[2] . '-' . $date[1] . '-' . $date[0] . ' ' . $scan->EVENTTIME),
                        'status_code' => $scan->TRACKING_CODE,
                        'location' => $scan->CURRENT_CITY,
                        'message' => $scan->CURRENT_STATUS,
                        'status' => $scan->CURRENT_STATUS,
                        'ship_status' => $ship_status,
                    );
                    $history[] = $his;

                    $status_wise_logs[$ship_status][] = $his;
                }
            }
            $return_awb = array(
                'weight' => (!empty($shipment->CHARGED_WEIGHT)) ? $shipment->CHARGED_WEIGHT * 1000 :  0,
                'shipment_status' => (!empty($shipment->CURRENT_STATUS)) ? $shipment->CURRENT_STATUS : '',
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

            $return[$shipment->DOCKNO] = $return_awb;
        }



        return $return;
    }

    function getShipStatus($status_code = false)
    {

        $status_code = strtoupper($status_code);

        switch ($status_code) {
            case 'PRSFAIL':
            case 'DOU':
                $ship_status = 'pending pickup';
                break;
            case 'DEXC':
            case 'DFCSUI':
            case 'DMFGEN':
            case 'DMMFGEN':
            case 'DMMFGEN':
            case 'PRSCLS':
            case 'BOK':
            case 'CDIN':
            case 'CDOUT':
            case 'DARR':
            case 'DBKNG':
            case 'DCLAIM':
            case 'DDHOGEN':
            case 'DDMG':
            case 'DODEX':
            case 'DOPKY':
            case 'DPBSI':
            case 'DRRT':
            case 'DODEI':
            case 'FDM':
            case 'HLDUP':
            case 'IBM':
            case 'IMF':
            case 'IPMF':
            case 'MMF':
            case 'MMFB':
            case 'PFDM':
            case 'PMF':
            case 'DMBGEN':
                $ship_status = 'in transit';
                break;
            case 'DDRSGEN':
            case 'DDRS':
            case 'DRS':
                $ship_status = 'out for delivery';
                break;
            case 'DDRSUND':
            case 'DDRSUND001':
            case 'DDRSUND002':
            case 'DDRSUND003':
            case 'DDRSUND004':
            case 'DDRSUND005':
            case 'DDRSUND006':
            case 'DDRSUND007':
            case 'DDRSUND008':
            case 'DDRSUND009':
            case 'DDRSUND010':
            case 'DDRSUND011':
            case 'DDRSUND012':
            case 'DDRSUND013':
            case 'DDRSUND014':
            case 'DDRSUND015':
            case 'DDTND':
            case 'ATMP':
            case 'ATMP001':
            case 'ATMP002':
            case 'ATMP003':
            case 'ATMP004':
            case 'ATMP005':
            case 'ATMP006':
            case 'ATMP007':
            case 'ATMP008':
            case 'ATMP009':
            case 'ATMP010':
            case 'ATMP011':
            case 'ATMP012':
            case 'ATMP013':
            case 'ATMP014':
            case 'ATMP015':
            case 'DODEN':
            case 'DKTCRUA':
                $ship_status = 'exception';
                break;
            case 'DDRSDEL':
            case 'DODEZ':
            case 'DODEY':
            case 'DLVD':
                $ship_status = 'delivered';
                break;
            case 'DRMFGEN':
            case 'DRTO':
            case 'IRTO':
            case 'RDARR':
            case 'RDDMG':
            case 'RDEXC':
            case 'RDRS':
            case 'RDSRT':
            case 'RELHLD':
            case 'RHOGEN':
            case 'RHOUN':
            case 'RMMFGEN':
            case 'ROBO':
            case 'RPRSCLS':
                //case 'RPRSFAIL':
                //case 'RPRSGEN':
            case 'RTO':
            case 'RTOD':
            case 'RMMF':
            case 'RPMF':
            case 'RCDIN':
            case 'RIBM':
            case 'RCDOUT':
            case 'SRTO':
            case 'RTOW':
            case 'SRTOC':
            case 'RDLVD':

                $ship_status = 'rto in transit';
                break;
            case 'RHODEL':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        // $status = strtolower($status);
        // if (strpos($status, 'rto') !== false) {
        //     $status = 'rto';
        // }

        // if (strpos($status, 'processing at') !== false) {
        //     $status = 'in transit';
        // }
        // if (strpos($status, 'processing bag for') !== false) {
        //     $status = 'in transit';
        // }
        // if (strpos($status, 'arrived at') !== false) {
        //     $status = 'in transit';
        // }
        // if (strpos($status, 'undelivered due to') !== false) {
        //     $status = 'exception';
        // }
        // if (strpos($status, 'available for rto') !== false) {
        //     $status = 'rto';
        // }
        // if (strpos($status, 'in transit to') !== false) {
        //     $status = 'in transit';
        // }
        // if (strpos($status, 'in transit from') !== false) {
        //     $status = 'in transit';
        // }
        // if (strpos($status, 'connected to') !== false) {
        //     $status = 'in transit';
        // }


        // switch (strtolower($status)) {
        //     case 'request for pick up received':
        //         $ship_status = 'pending pickup';
        //         break;
        //     case 'shipment arrived at dotzot facility':
        //     case 'picked up and booking processed':
        //     case 'in tansit to':
        //     case 'in transit':
        //     case 'processing at':
        //     case 'arrived at':
        //     case 'arrived at dotzot sorting facility':
        //     case 'delivery manifest prepared':
        //     case 'misroute':
        //         $ship_status = 'in transit';
        //         break;
        //     case 'out for delivery':
        //         $ship_status = 'out for delivery';
        //         break;
        //     case 'exception':
        //         $ship_status = 'exception';
        //         break;
        //     case 'delivered':
        //         $ship_status = 'delivered';
        //         break;
        //     case 'rto':
        //         $ship_status = 'rto';
        //         break;
        //     default :
        //         $ship_status = '';
        // }

        return $ship_status;
    }
}
