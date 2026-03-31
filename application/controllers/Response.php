<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Response extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    function channel($channel_id = false)
    {
        if (!$channel_id)
            die('Invalid ID');

        $this->order_queue($channel_id);
    }

    function channel_queue($channel_id = false)
    {
        if (!$channel_id)
            die('Invalid ID');

        $this->order_queue($channel_id);
    }

    private function insert_direct_order($channel_id = false)
    {
        $headers = getallheaders();

        $data = file_get_contents('php://input');
        $this->load->library('orders_lib');
        if ($this->orders_lib->webhookOrders($channel_id, $data, $headers, false))
            echo 'Complete';
    }

    private function order_queue($channel_id = false)
    {
        $headers = getallheaders();

        $data = file_get_contents('php://input');
        $this->load->library('dump_lib');
        $save = array(
            'channel_id' => $channel_id,
            'order_data' => base64_encode(json_encode($data)),
            'order_headers' => base64_encode(json_encode($headers))
        );

        $dump_id  = $this->dump_lib->insertDump($save);
        do_action('order_dump.new', $dump_id, $channel_id);
        //do_action('order_dump.new', $dump_id);
        echo 'complete';
    }

    function shopify($request = false)
    {
        echo 'Received';
    }

    function xpressbees()
    {
        $headers = getallheaders();
        $data = file_get_contents('php://input');

        $this->load->library('shipping_lib');

        if (empty($data))
            return false;

        $data = json_decode($data);

        $myfile = fopen("xpressbees.txt", "w") or die("Unable to open file!");
        $headers = getallheaders();
        $r_data = file_get_contents('php://input');
        fwrite($myfile, print_r($headers, true));
        fwrite($myfile, print_r($r_data, true));
        fclose($myfile);


        $shipment = $data;

        if (empty($shipment))
            return false;

        $ship_status = '';

        $this->load->library('shipping/xpressbees');
        if (!empty($shipment->StatusCode)) {
            $ship_status = $this->xpressbees->getShipStatus($shipment->StatusCode);
        }


        $history = array(
            'event_time' => strtotime($shipment->StatusDate . ' ' . $shipment->StatusTime),
            'status_code' => !empty($shipment->StatusCode) ? $shipment->StatusCode : '',
            'location' => !empty($shipment->CurrentLocation) ? $shipment->CurrentLocation : '',
            'message' => !empty($shipment->Remarks) ? $shipment->Remarks : '',
            'status' => !empty($shipment->StatusCode) ? $shipment->StatusCode : '',
            'awb' => !empty($shipment->AWBNO) ? $shipment->AWBNO : '',
            'ship_status' => $ship_status,
        );

        $exception_codes = array(
            '2' => 'Residence/Office Closed : Can\'t Deliver',
            '3' => 'Consignee Not Available',
            '4' => 'Add Incomplete/ Incorrect',
            '5' => 'Consignee Refused To Accept',
            '6' => 'COD Amount Not Ready',
            '7' => 'Consignee Refused to Pay COD Amount',
            '8' => 'C\'nee shifted On Given Address',
            '9' => 'Future Delivery : Requested by Consignee',
            '14' => 'Delivery not attempted (time constraint)',
            '15' => 'Address correct -Mobile Unanswered/Not Reachable',
            '17' => 'ODA (Out Of Delivery Area)',
            '18' => 'Customer Out of Station',
            '19' => 'Customer Wants Open Delivery',
            '22' => 'Shipment Missroute',
            '23' => 'C/ment seized by Sales Tax/Government Authority',
            '24' => 'Door Closed',
            '25' => 'ID Proof Not Provided',
            '26' => 'Need Dept Name or Extn No',
            '27' => 'Building Under Construction',
            '28' => 'Consignee Name or Surname Mis-match',
            '29' => 'Consignee Left The Job or Resigned',
            '30' => 'Entry Not Permitted',
            '31' => 'No Such Consignee At The Given Address',
            '32' => 'Natural Calamity Cannot Reach',
            '33' => 'IR-Empty Box (Instant Return)',
            '34' => 'IR- Wrong Product (Instant Return)',
            '35' => 'IR- Damaged Product (Instant Return)',
            '36' => 'Consignee Not Available At Office Address',
            '37' => 'Customer Refused to Accept:Currency not available',
            '38' => 'Out of Delivery Area - Hold At Location',
            '57' => 'IR - Received less items (Instant Return)',
            '58' => 'IR - Seal is broken of the product/brand box (Instant Return)',
            '59' => 'IR - Packaging damaged (Instant Return)',
            '1000' => 'DeliveredDispute',
            '1001' => 'NonDeliveredDispute',
        );

        if ($ship_status == 'exception') {
            if (array_key_exists($shipment->Remarks, $exception_codes)) {
                $history['message'] = $exception_codes[$shipment->Remarks];
            }
        }
        $this->load->library('shipping_lib');
        $this->shipping_lib->saveTrackingStatus($history);
        echo 'success';
    }

    function ivr_call()
    {

        $call_data = json_decode(file_get_contents('php://input'));

        $call_sid = (!empty($call_data->CallSid)) ? $call_data->CallSid : false;

        if (!$call_sid)
            return false;

        $update = array(
            'call_status' => (!empty($call_data->Status)) ? $call_data->Status : '',
            'recording_url' => (!empty($call_data->RecordingUrl)) ? $call_data->RecordingUrl : '',
        );
        $this->load->library('ivr_lib');

        $this->ivr_lib->updateByCallSid($call_sid, $update);
        return true;
    }


    function export_mail_data()
    {
        $this->load->library('admin/franchies_lib');
        $this->load->library('warehouse_lib');
        $this->load->library('Customer_lib');

        //  $start_date = strtotime("12:01 am");
        $start_date = strtotime("-30 days midnight");

        $end_date = strtotime('11:59 pm');


        $export_data = $this->franchies_lib->export_data_load($start_date, $end_date);


        $filename = 'Daily_report' . time() . '.xlsx';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/xlsx; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Sr. No.", "Date", "AWB No.", "Actual Weight", "Volume weight", "Origin City", "Origin Pincode", "Destination City", "Destination Pincode",
            "Franchise Name", "Franchise Company Name", "Consigner Name", "Consigner Number", "Order Type", "Mode", "Payment Type", "Billing Amount to Franchies", "Billing Amount to Customer", "Status of the Shipment"
        );

        fputcsv($file, $header);
        $i = 1;
        foreach ($export_data as $ndr) {

            //
            $origin_city = $this->warehouse_lib->getUserWarehouse($ndr->user_id);


            if (empty($ndr->total_quantity)) {
                $nd = '';
            } else {
                $er = $ndr->total_quantity;
                $nd = $er / 5000;
            }
            if ($ndr->pickup_location == 'franchaise') {
                $c_fname = $ndr->c_fname;
                $c_phone = $ndr->c_phone;
            } else {
                $c_fname = '';
                $c_phone = '';
            }



            if ($ndr->courire_data == '') {
                $courier_data = 'surface';
            } else {
                $courier_data = $ndr->courire_data;
            }
            $usersas = $ndr->fname . ' ' . $ndr->lname;

            $row = array(
                $i++,
                date('d-m-Y', $ndr->shipping_created),

                $ndr->awb_number,
                $ndr->package_weight,
                $nd,
                $origin_city->city,
                $origin_city->zip,
                $ndr->shipping_city,
                $ndr->shipping_zip,
                $usersas,
                $ndr->company_name,
                $c_fname,
                $c_phone,
                $ndr->order_type,
                $courier_data,
                $ndr->order_payment_type,
                $ndr->total_fees,
                $ndr->updated_charges,
                $ndr->ship_status
            );
            fputcsv($file, $row);
        }

        fclose($file);
        exit;
    }

    function export_mail_data_row()
    {
        $this->load->library('admin/franchies_lib');
        $this->load->library('warehouse_lib');
        $this->load->library('Customer_lib');

        $start_date =   strtotime('-30 days');

        $end_date = strtotime('yesterday 11:59 pm');

        $export_data = $this->franchies_lib->export_data_load($start_date, $end_date);

        if (empty($export_data))
            return false;

        $filename = 'Daily_report' . time() . '.csv';
        $file = fopen('assets/ndr/' . $filename, 'w') or die("Can't create file");

        $header = array(
            "Sr. No.", "Date", "AWB No.", "Actual Weight(KG)", "Volume weight(KG)", "Origin City", "Origin Pincode", "Destination City", "Destination Pincode",
            "Franchise Name", "Franchise Company Name", "Consigner Name", "Consigner Number", "Order Type", "Mode", "Payment Type", "Billing Amount to Franchies", "Billing Amount to Customer", "Status of the Shipment"
        );

        fputcsv($file, $header);
        $i = 1;
        foreach ($export_data as $ndr) {
            $origin_city = $this->warehouse_lib->getUserWarehouse($ndr->user_id);

            if (empty($ndr->total_quantity)) {
                $nd = '';
            } else {
                $er = $ndr->total_quantity;
                $nd = $er / 5000;
            }
            if ($ndr->pickup_location == 'franchaise') {
                $c_fname = $ndr->c_fname;
                $c_phone = $ndr->c_phone;
            } else {
                $c_fname = '';
                $c_phone = '';
            }

            if ($ndr->courire_data == '') {
                $courier_data = 'surface';
            } else {
                $courier_data = $ndr->courire_data;
            }

            if ($ndr->order_type == 'ecom') {
                $order_type = 'B2C';
            } else if ($ndr->order_type == 'cargo') {
                $order_type = 'B2B';
            }

            // $actual_weight = $ndr->package_weight / 1000;
            $actual_weight = !empty($ndr->package_weight) ? round($ndr->package_weight / 1000, 3) : '0.0';

            $usersas = $ndr->fname . ' ' . $ndr->lname;

            $row = array(
                $i++,
                date('d-m-Y', $ndr->shipping_created),
                $ndr->awb_ship_patent,
                $actual_weight,
                $nd,
                $origin_city->city,
                $origin_city->zip,
                $ndr->shipping_city,
                $ndr->shipping_zip,
                $usersas,
                $ndr->company_name,
                $c_fname,
                $c_phone,
                $order_type,
                $courier_data,
                $ndr->order_payment_type,
                $ndr->total_fees,
                $ndr->updated_charges,
                $ndr->ship_status
            );
            fputcsv($file, $row);
        }

        fclose($file);
        $send_to = $this->config->item('seller_report_send_to_email');

        $message = "PFA Report";
        if (!$send_to)
            return false;
        $this->load->library('email_lib');
        $email = new Email_lib();
        $email->attach('assets/ndr/' . $filename);
      //  $email->to(array('reshama_p@nimbuspost.com','ankit.b@nimbuspost.com'));

        $email->to(array('ankit.b@nimbuspost.com'));
        $email->from('wallet@xpressbees.in');
        $email->subject("Daily Summary Report. " . date('d/m/Y'));
        $email->message($message);
        $email->send();

        unlink('assets/ndr/' . $filename);
        // return true;
    }

    function b2b_pod_old()
    {
        $headers = getallheaders();
        // $data = file_get_contents('pod.json');
         $data = file_get_contents('php://input');

        if (empty($data))
            return false;

        $pod_data = json_decode($data);

        $awb_no = $pod_data->DocumentNo;
       
        if(!empty($awb_no)){

            $this->load->library('shipping_lib'); 
            header('Content-Type: application/json; charset=utf-8');

            $shipping_order_details = $this->shipping_lib->getShipmentsDetailByParentAWBNo($awb_no);

            if(!empty($shipping_order_details))
            {
                $podUrl = $pod_data->POD->PODLink;
                if(empty($podUrl))
                {
                    echo json_encode(['status_code' => 404, 'error' => 'PODLink not found.']);
                    return;
                }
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
                            'pod_event_date' => strtotime($pod_data->POD->EventDateTime),
                            'order_type' => 'cargo',
                            'pod_info' =>json_encode($pod_data),
                            'created' => time(),
                    );
                    $this->load->model('Shipping_pod_model');
                    
                    $this->Shipping_pod_model->insert($save);
                    
                    unlink($fileTempPath . $file_name);

                    echo json_encode(['status_code' => 200, 'success' => 'Record created successfully.']);
                }
                else
                {
                    echo json_encode(['status_code' => 500, 'error' => 'PODLink not uploaded successfully.']);
                }
            }
            else
            {
                echo json_encode(['status_code' => 404, 'error' => 'AWB No. not found']);
            }
        }else{
            echo json_encode(['status_code' => 404, 'error' => 'Document No. not found']);
            
        }
    }

    public function ship_seller_name()
    {
        
        $search = $this->input->get('searchTerm');
       
        $franchies = $this->input->get('is_franchies');
        $this->load->library('admin/user_lib');

        if(!empty($this->input->get('is_rsc')) &&($this->input->get('is_rsc') !='Undefined')  &&($this->input->get('is_rsc') !=null)){
            $is_rsc = $this->input->get('is_rsc');
        }else{
            $is_rsc = '';
        }
    
        if (empty($search)) {
            $json = [];
        } else {
            $seller_details = $this->user_lib->getShipSellerList($search,$franchies,$is_rsc);
        
            if (!empty($seller_details)) {
                foreach ($seller_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' => $ul->id. ' '.$ul->user_fname . ' ' . $ul->user_lname . '(' . $ul->company_name . ')'];
                }
            }
        }
        echo json_encode($json);
        exit();
    }

    public function all_seller_name()
    {
        
        $search = $this->input->get('searchTerm');
        $this->load->library('admin/user_lib');
        $seller_details = $this->user_lib->getSellerListall($search);
        if (!empty($seller_details))
        {
            foreach ($seller_details as $ul)
            {
                $json[] = ['id' => $ul->id, 'text' => $ul->id. ' '.$ul->user_fname . ' ' . $ul->user_lname . '(' . $ul->company_name . ')'];
            }
        }
        echo json_encode($json);
        exit();
    }

    public function seller_name()
    {
        $search = $this->input->get('searchTerm');
        $this->load->library('admin/user_lib');
        if (empty($search)) {
            $json = [];
        } else {
            $seller_details = $this->user_lib->getSellerList($search);
            if (!empty($seller_details)) {
                foreach ($seller_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' =>$ul->id.' '.$ul->user_fname . ' ' . $ul->user_lname . '(' . $ul->company_name . ')'];
                }
            }
        }
        echo json_encode($json);
        exit();
    }

    // function status_webhook()
    // {
    //     header('Content-Type: application/json; charset=utf-8');
    //     $headers = getallheaders();
    //     $data = file_get_contents('php://input');
    //     if (empty($data))
    //         return false;
    //     $log = new Logs();
    //     $pod_data = json_decode($data);
    //     $log->create('XBWebhook_logs_', 'Request Data', $pod_data, 'XBWebhook_logs_');
    //     $awb_no = $pod_data->AWBNO;
    //     $this->load->library('shipping_lib'); 
    //     $this->load->library('tracking_lib');
    //     if(!empty($awb_no))
    //     {
    //         $shipping_order_details = $this->shipping_lib->getShipmentsDetailByParentAWBNo($awb_no);
    //         if(!empty($shipping_order_details))
    //         {
    //             $history = array();
    //             $retn = array();
    //             $reached_at_destination = array();
    //             $status_wise_logs = array();
    //             if ($shipping_order_details->ship_status == 'cancelled' || $shipping_order_details->ship_status == 'delivered' || $shipping_order_details->ship_status == 'lost' || $shipping_order_details->ship_status == 'damaged')
    //             {
    //               echo json_encode(['status_code' => 404, 'error' => 'Order is '.$shipping_order_details->ship_status]);
    //             }
    //             else
    //             {
    //                 $shipping_tracking_details = $this->tracking_lib->getOrderTrackingHistoryByStatusCode($awb_no, $pod_data->StatusCode, $pod_data->StatusDate, $pod_data->StatusTime);
    //                 $ship_status = $this->getShipStatus($pod_data->StatusCode);
    //                 $tracking = array(
    //                     'awb_number' => $awb_no,
    //                     'event_time' => strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime),  //// date and time passs
    //                     'status_code' => $pod_data->StatusCode,
    //                     'location' => $pod_data->CurrentLocation,
    //                     'message' => !empty($pod_data->Remarks) ? $pod_data->Remarks: $ship_status,
    //                     'status' => !empty($pod_data->Remarks) ? $pod_data->Remarks: $ship_status,
    //                     'ship_status' => $ship_status,
    //                 );
    //                 if ($pod_data->StatusCode == 'PUD')
    //                         $retn['pickup_time'] = strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime);
    //                 if ($pod_data->StatusCode == 'RAD')
    //                         $reached_at_destination[] = strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime);
    //                 $status_wise_logs[$ship_status][] = $tracking;
    //                 $history[] = $tracking;
    //                 $retn['shipment_status'] = $ship_status;
    //                 $retn['shipment_id'] = $shipping_order_details->id;
    //                 foreach ($status_wise_logs as $sw_key => $s_w_l)
    //                 {
    //                     switch ($sw_key)
    //                     {
    //                         case 'out for delivery':
    //                             $ofd_logs = $s_w_l;
    //                             $retn['total_ofd_attempts'] = count($ofd_logs);
    //                             array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
    //                             $i = 0;
    //                             foreach ($ofd_logs as $of_key => $of_log) {
    //                                 $retn['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
    //                                 $retn['last_attempt_date'] = $of_log['event_time'];
    //                             }                               
    //                             break;
    //                         case 'rto in transit':
    //                             $rto_logs = $s_w_l;
    //                             array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
    //                             $retn['rto_mark_date'] = $rto_logs[0]['event_time'];
    //                             break;
    //                         case 'delivered':
    //                             $delivered_logs = $s_w_l;
    //                             array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
    //                             $retn['delivered_time'] = $delivered_logs[0]['event_time'];
    //                             $this->saveDeliveredTime($shipping_order_details->id, $retn['delivered_time']); // add deliverd time
    //                             break;
    //                         case 'exception':
    //                             $exception_logs = $s_w_l;
    //                             array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
    //                             $retn['last_ndr_date'] = $exception_logs[0]['event_time'];
    //                             $retn['last_ndr_reason'] = $exception_logs[0]['message'];
    //                             break;
    //                         case 'rto delivered':
    //                             $rto_delivered_logs = $s_w_l;
    //                             array_multisort(array_column($rto_delivered_logs, 'event_time'), SORT_DESC, $rto_delivered_logs);
    //                             $retn['rto_delivered_date'] = $rto_delivered_logs[0]['event_time'];
    //                             break;
    //                     }
    //                     $this->tracking_lib->createUpdateShipmentTracking($shipping_order_details->id, $retn); // shipping history
    //                 }
    //                 $retn['reached_at_destination_hub'] = (!empty($reached_at_destination)) ? min($reached_at_destination) : 0;
    //                 $retn['history'] = $history;
    //                 array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
    //                 $retn['shipment_status'] = strtolower($history[0]['status']);
    //                 if (!empty($shipping_tracking_details))
    //                 {
    //                             $this->tracking_lib->updateWebHookAwbTracking($shipping_tracking_details->id,$tracking);
    //                 }
    //                 else
    //                 {
    //                         $this->tracking_lib->webhookInsert($tracking);
    //                 }
    //                 if(!empty($pod_data->PODLink))
    //                 {
    //                     $podUrl = $pod_data->PODLink;
    //                     if(!empty($podUrl))
    //                     {
    //                         $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.jpg';
    //                         $fileTempPath = "assets/tmp/".$file_name;
    //                         $file = file_put_contents($fileTempPath, file_get_contents($podUrl));
    //                         $upload_folder = "assets/pod";
    //                         $this->load->library('s3');
    //                         $file_info = $this->s3->amazonS3Upload($file_name, $fileTempPath, $upload_folder);
    //                         if(!empty($file_info))
    //                         {
    //                             $save = array(
    //                                 'shipping_id' => $shipping_order_details->id,
    //                                 'user_id' => $shipping_order_details->user_id,
    //                                 'courier_id' =>$shipping_order_details->courier_id,
    //                                 'awb_number' => $shipping_order_details->awb_number,
    //                                 'pod_link' => $file_info,
    //                                 'pod_event_date' => strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime),
    //                                 'order_type' => 'ecom',
    //                                 'pod_info' =>json_encode($pod_data),
    //                                 'created' => time(),
    //                             );
    //                             $this->load->model('Shipping_pod_model');
    //                             $this->Shipping_pod_model->insert($save);
    //                             unlink($fileTempPath . $file_name);
    //                         }
    //                     }
    //                 }
    //                 $this->updateShipmentMessage($shipping_order_details->id, $pod_data->EDD, $pod_data->PDD,$ship_status);
    //                 do_action('shipping.status', $shipping_order_details->id, $tracking);
    //                 echo json_encode(['status_code' => 200, 'success' => 'Record found successfully.']);
    //             }
    //         }
    //         else
    //         {
    //             echo json_encode(['status_code' => 404, 'error' => 'Record not found.']);
    //         }
    //     }
    //     else
    //     {
    //         echo json_encode(['status_code' => 404, 'error' => 'AWB No. is required.']);
            
    //     }
    // }

// new webhook 
   function status_webhook()
    {

        header('Content-Type: application/json; charset=utf-8');
        $headers = getallheaders();
        $data = file_get_contents('php://input');
        if (empty($data))
            return false;

        $log = new Logs();
        $pod_data = json_decode($data);
        $log->create('XBWebhook_logs_', 'Request Data', $pod_data, 'XBWebhook_logs_');
        $this->load->library('tracking_dump_lib');
        $courier_name = 'xpressbees';
        
        $save = array(
            'courier_name' => $courier_name,
            'tracking_data' => base64_encode(json_encode($data))
        );

        $tracking_id = $this->tracking_dump_lib->insertDump($save);

        do_action('tracking_dump.new', $tracking_id, $courier_name);
        echo 'success';
    }


    function b2b_pod()
    {

        header('Content-Type: application/json; charset=utf-8');
        
        $headers = getallheaders();
    //    $data = file_get_contents('pod.json');
       $data = file_get_contents('php://input');


        if (empty($data))
            return false;

        $pod_data = json_decode($data);
       
        $awb_no = $pod_data->AWBNO;
        
        $this->load->library('shipping_lib'); 
        $this->load->library('tracking_lib');

        if(!empty($awb_no)){

            $shipping_order_details = $this->shipping_lib->getShipmentsDetailByParentAWBNo($awb_no);

            if(!empty($shipping_order_details)){

                $history = array();
                $retn = array();
                $reached_at_destination = array();
                $status_wise_logs = array();

                if ($shipping_order_details->ship_status == 'cancelled' || $shipping_order_details->ship_status == 'delivered' || $shipping_order_details->ship_status == 'lost' || $shipping_order_details->ship_status == 'damaged')
                {
                  echo json_encode(['status_code' => 404, 'error' => 'Order is '.$shipping_order_details->ship_status]);
                }else{
                      $shipping_tracking_details = $this->tracking_lib->getOrderTrackingHistoryByStatusCode($awb_no, $pod_data->StatusCode, $pod_data->StatusDate, $pod_data->StatusTime);
                  
                      $ship_status = $this->getShipStatus($pod_data->StatusCode);

                        $tracking = array(
                            'awb_number' => $awb_no,
                            'event_time' => strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime),  //// date and time passs
                            'status_code' => $pod_data->StatusCode,
                            'location' => $pod_data->CurrentLocation,
                            'message' => $ship_status,
                            'status' => $ship_status,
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

                        $this->tracking_lib->createUpdateShipmentTracking($shipping_order_details->id, $retn); // shipping history

                       }

                        $retn['reached_at_destination_hub'] = (!empty($reached_at_destination)) ? min($reached_at_destination) : 0;
                        $retn['history'] = $history;
        
                        array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
                        $retn['shipment_status'] = strtolower($history[0]['status']);

                        // awb tracking
                        if (!empty($shipping_tracking_details)){
                                 $this->tracking_lib->updateWebHookAwbTracking($shipping_tracking_details->id,$tracking);
                        }else{
                                $this->tracking_lib->webhookInsert($tracking);
                        }
                        // added check for b2b

                        if($shipping_order_details->order_type == 'cargo')
                        {
                            if(!empty($pod_data->PODLink))
                            {
                                $podUrl = $pod_data->PODLink;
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
                                            'pod_event_date' => strtotime($pod_data->StatusDate . ' ' . $pod_data->StatusTime),
                                            'order_type' => 'cargo',
                                            'pod_info' =>json_encode($pod_data),
                                            'created' => time(),
                                        );
                                        $this->load->model('Shipping_pod_model');
                                        $this->Shipping_pod_model->insert($save);
                                        unlink($fileTempPath . $file_name);
                                    }
                                }
                                
                            }
                            
                        }
                    // order shipping  

                    do_action('shipping.status', $shipping_order_details->id, $tracking);

                    echo json_encode(['status_code' => 200, 'success' => 'Record found successfully.']);
                }
            }else{
                echo json_encode(['status_code' => 404, 'error' => 'Record not found.']);
            }
        }else{
            echo json_encode(['status_code' => 404, 'error' => 'AWB No. is required.']);
            
        }
        
    }

    function updateShipmentMessage($shipment_id = false, $edd = false, $pdd = false, $ship_status = false)
    {
        $this->load->model('shipping_model');
        if (!$shipment_id)
            return false;

        $update = array(
            'ship_status' => $ship_status,
            'edd' => strtotime($edd),
            'pdd' => strtotime($pdd),
        );

        $this->shipping_model->update($shipment_id, $update);
        return true;
    }

    function saveDeliveredTime($shipment_id = false, $delivered_time = false)
    {
        if (!$shipment_id)
            return false;
        $shipment = $this->shipping_model->getByID($shipment_id);
        if (!$shipment)
            return false;
        if (in_array($shipment->ship_status, array('delivered')))
            return false;
        if (!empty($shipment->delivered_time))
            return false;
        $update = array(
            'delivered_time' => $delivered_time,
        );
        $this->shipping_model->update($shipment_id, $update);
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
