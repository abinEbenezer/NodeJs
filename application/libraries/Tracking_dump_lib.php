<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Tracking_dump_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('tracking_dump_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->tracking_dump_model, $method)) {
            throw new Exception('Undefined method tracking_dump_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->tracking_dump_model, $method], $arguments);
    }


    function processDumpTracking($tracking_id = false)
    {
        if (!$tracking_id)
            return false;

        $dump = $this->getByID($tracking_id);

        if (empty($dump))
            return false;

        $courier_name = $dump->courier_name;
        $data = json_decode(json_decode(base64_decode($dump->tracking_data)));

        if (empty($data)) {
            $this->delete($tracking_id);
            return false;
        }

        $this->webhookXpressbeesTracking($courier_name, $data);
        // $this->webhookTracking($courier_name, $data);
        $this->delete($tracking_id);

        return true;
    }

    function webhookXpressbeesTracking($courier_name = false, $data = false)
    {
        if (empty($data))
            return false;

        $pod_data = $data;
      
        $awb_no = $pod_data->AWBNO;
        $this->CI->load->library('shipping_lib');
        $this->CI->load->library('tracking_lib');
        if(!empty($awb_no))
        {
            $shipping_order_details = $this->CI->shipping_lib->getShipmentsDetailByParentAWBNo($awb_no);
           
            if(!empty($shipping_order_details))
            {
                $history = array();
                $retn = array();
                $reached_at_destination = array();
                $status_wise_logs = array();
                if ($shipping_order_details->ship_status == 'cancelled' || $shipping_order_details->ship_status == 'delivered' || $shipping_order_details->ship_status == 'lost' || $shipping_order_details->ship_status == 'damaged')
                {
                  echo json_encode(['status_code' => 404, 'error' => 'Order is '.$shipping_order_details->ship_status]);
                }
                else
                {
                    
                    $shipping_tracking_details = $this->CI->tracking_lib->getOrderTrackingHistoryByStatusCode($awb_no, $pod_data->StatusCode, $pod_data->StatusDate, $pod_data->StatusTime);
                    $ship_status = $this->getShipStatus($pod_data->StatusCode);
                    $tracking = array(
                        'awb_number' => $awb_no,
                        'event_time' => strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime),  //// date and time passs
                        'status_code' => $pod_data->StatusCode,
                        'location' => $pod_data->CurrentLocation,
                        'message' => !empty($pod_data->Remarks) ? $pod_data->Remarks: $ship_status,
                        'status' => !empty($pod_data->Remarks) ? $pod_data->Remarks: $ship_status,
                        'ship_status' => $ship_status,
                    );
                   
                    if ($pod_data->StatusCode == 'PUD')
                            $retn['pickup_time'] = strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime);
                    if ($pod_data->StatusCode == 'RAD')
                            $reached_at_destination[] = strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime);
                    $status_wise_logs[$ship_status][] = $tracking;
                    $history[] = $tracking;
                    $retn['shipment_status'] = $ship_status;
                    $retn['shipment_id'] = $shipping_order_details->id;
                    foreach ($status_wise_logs as $sw_key => $s_w_l)
                    {
                        switch ($sw_key)
                        {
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
                                $this->saveDeliveredTime($shipping_order_details->id, $retn['delivered_time']); // add deliverd time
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
                        $this->CI->tracking_lib->createUpdateShipmentTracking($shipping_order_details->id, $retn); // shipping history
                    }
                   
                    $retn['reached_at_destination_hub'] = (!empty($reached_at_destination)) ? min($reached_at_destination) : 0;
                    $retn['history'] = $history;
                    array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
                    $retn['shipment_status'] = strtolower($history[0]['status']);
                    if (!empty($shipping_tracking_details))
                    {
                                $this->CI->tracking_lib->updateWebHookAwbTracking($shipping_tracking_details->id,$tracking);
                    }
                    else
                    {
                            $this->CI->tracking_lib->webhookInsert($tracking);
                    }
                    if(!empty($pod_data->PODLink))
                    {
                        $podUrl = $pod_data->PODLink;
                        if(!empty($podUrl))
                        {
                            $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.jpg';
                            $fileTempPath = "assets/tmp/".$file_name;
                            $file = file_put_contents($fileTempPath, file_get_contents($podUrl));
                            $upload_folder = "assets/pod";
                            $this->CI->load->library('s3');
                            $file_info = $this->CI->s3->amazonS3Upload($file_name, $fileTempPath, $upload_folder);
                            if(!empty($file_info))
                            {
                                $save = array(
                                    'shipping_id' => $shipping_order_details->id,
                                    'user_id' => $shipping_order_details->user_id,
                                    'courier_id' =>$shipping_order_details->courier_id,
                                    'awb_number' => $shipping_order_details->awb_number,
                                    'pod_link' => $file_info,
                                    'pod_event_date' => strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime),
                                    'order_type' => 'ecom',
                                    'pod_info' =>json_encode($pod_data),
                                    'created' => time(),
                                );
                                $this->CI->load->model('Shipping_pod_model');
                                $this->CI->Shipping_pod_model->insert($save);
                                unlink($fileTempPath);
                            }
                        }
                    }

                    //  echo "-tteee--"; pr($ship_status,1);
                    $this->updateShipmentMessage($shipping_order_details->id, $pod_data->EDD, $pod_data->PDD,$ship_status);
                    do_action('shipping.status', $shipping_order_details->id, $tracking);
                    echo json_encode(['status_code' => 200, 'success' => 'Record found successfully.']);
                }
            }
            else
            {
                echo json_encode(['status_code' => 404, 'error' => 'Record not found.']);
            }
        }
        else
        {
            echo json_encode(['status_code' => 404, 'error' => 'AWB No. is required.']);
            
        }
    }

    function webhookTracking($courier_name = false, $data = false)
    {
        if (!$courier_name || !$data)
            return false;

        $this->CI->load->library('shipping_lib');

        $courier_name = strtolower($courier_name);
        $history = '';
        try {
            $history = $this->{$courier_name}($data);
        } catch (\Throwable $th) {
            return false;
        }

        if (!$history)
            return false;
     
        $this->CI->shipping_lib->saveTrackingStatus($history);
        return true;
    }


    private function xpressbees($data = false)
    {
        if (empty($data))
            return false;

        $shipment = $data;

        if (empty($shipment))
            return false;



        if(!empty($shipment->PODLink))
        {
            $podUrl = $shipment->PODLink;
            if(!empty($podUrl))
            {
                $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.jpg';
                $fileTempPath = "assets/tmp/".$file_name;
                $file = file_put_contents($fileTempPath, file_get_contents($podUrl));
                $upload_folder = "assets/pod";
                $this->load->library('s3');
                $file_info = $this->s3->amazonS3Upload($file_name, $fileTempPath, $upload_folder);
                if(!empty($file_info))
                {
                    $save = array(
                        'shipping_id' => $shipping_order_details->id,
                        'user_id' => $shipping_order_details->user_id,
                        'courier_id' =>$shipping_order_details->courier_id,
                        'awb_number' => $shipping_order_details->awb_number,
                        'pod_link' => $file_info,
                        'pod_event_date' => strtotime($shipment->StatusDate . ' ' . $shipment->StatusTime),
                        'order_type' => 'ecom',
                        'pod_info' =>json_encode($shipment),
                        'created' => time(),
                    );
                    $this->load->model('Shipping_pod_model');
                    $this->Shipping_pod_model->insert($save);
                    unlink($fileTempPath . $file_name);
                }
            }
        }

        $ship_status = '';

        // $this->CI->load->library('shipping/xpressbees');
        if (!empty($shipment->StatusCode)) {
            $ship_status = $this->getShipStatus($shipment->StatusCode);
        }

        // if (empty($ship_status)){
        //     $data = [
        //         'awb_number' => $shipment->AWBNO,
        //         'status_code' =>strtolower($shipment->StatusCode),
        //         'courier_name' => 'xpressbees',
        //         'type' => 'webhook',
        //     ];
        //     $this->sendCurlrequest($data);
        //     return false;
        // }

        $history = array(
            'pickup_time' => !empty($shipment->PickUpDate) ? strtotime($shipment->PickUpDate . ' ' . $shipment->PickUpTime) : '',
            'event_time' => strtotime($shipment->StatusDate . ' ' . $shipment->StatusTime),
            'status_code' => !empty($shipment->StatusCode) ? $shipment->StatusCode : '',
            'location' => !empty($shipment->CurrentLocation) ? $shipment->CurrentLocation : '',
            'message' => !empty($shipment->Remarks) ? $shipment->Remarks : '',
            'status' => !empty($shipment->Remarks) ? $shipment->Remarks : '',
            'awb' => !empty($shipment->AWBNO) ? $shipment->AWBNO : '',
            'ship_status' => $ship_status,
            'pod_link' => $aws_file_name,
        );
        if (!empty($shipment->StatusCode) && strtolower($shipment->StatusCode)=='rad') {
            if(!empty($shipment->StatusDate) && !empty($shipment->StatusTime)){
                $datetime = DateTime::createFromFormat('d-m-Y Hi', $shipment->StatusDate . ' ' . $shipment->StatusTime);
                $history['reached_at_destination_hub'] = $datetime->getTimestamp(); 
            }
        }
       
        $exception_codes = array(
            '39' => 'Wrong Pincode',
            '90' => 'Customer not available at given address and not reachable over phone'
        );
        if ($ship_status == 'exception') {
            if (array_key_exists($shipment->Remarks, $exception_codes)) {
                $history['message'] = $exception_codes[$shipment->Remarks];
                $history['status'] = $exception_codes[$shipment->Remarks];
            }
        }



        return $history;
    }



    function sendCurlrequest($data){
        do_action('courier.scan_missing', [$data]);
    }


    function updateShipmentMessage($shipment_id = false, $edd = false, $pdd = false, $ship_status = false)
    {
        $this->CI->load->model('shipping_model');
        if (!$shipment_id)
            return false;

        $update = array(
            'ship_status' => $ship_status,
            'edd' => strtotime($edd),
            'pdd' => strtotime($pdd),
        );

        $this->CI->shipping_model->update($shipment_id, $update);
        return true;
    }


    function saveDeliveredTime($shipment_id = false, $delivered_time = false)
    {
        if (!$shipment_id)
            return false;
        $shipment = $this->CI->shipping_model->getByID($shipment_id);
        if (!$shipment)
            return false;
        if (in_array($shipment->ship_status, array('delivered')))
            return false;
        if (!empty($shipment->delivered_time))
            return false;
        $update = array(
            'delivered_time' => $delivered_time,
        );
        $this->CI->shipping_model->update($shipment_id, $update);
        return true;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'drc':
            case 'puc':
            case 'ofp':
                $ship_status = 'booked';
                break;
            case 'pnd':
                $ship_status = 'pending pickup';
                break;
            case 'pud':
            case 'pkd':
            case 'it':
            case 'rad':
            // case 'lost':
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
