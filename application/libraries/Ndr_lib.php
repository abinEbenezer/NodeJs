<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ndr_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('ndr_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->ndr_model, $method)) {
            throw new Exception('Undefined method ndr_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->ndr_model, $method], $arguments);
    }

    function sendNdrSms($action_id = false)
    {
        /* As per Rishabh R&D for the Cron Job */
        return false;

        if (!$action_id)
            return false;

        $action = $this->getByActionID($action_id);
        if (empty($action))
            return false;

        if ($action->action != 'ndr')
            return false;

        switch ($action->ndr_code) {
            case 'wrong_mobile':
            case 'wrong_address':
            case 'customer_cancelled':
            case 'reschedule':
            case 'unavailable':
            case 'restricted':
            case 'need_details':
                break;
            default:
                return false;
        }

        $ndr = $this->getByID($action->ndr_id);
        if (empty($ndr))
            return false;

        $this->CI->load->library('shipping_lib');
        $shipment = $this->CI->shipping_lib->getShipmentByID($ndr->shipment_id);
        if (empty($shipment))
            return false;

        $this->data['ndr'] = $ndr;
        $this->data['action'] = $action;
        $this->data['shipment'] = $shipment;

        $sms_content = $this->CI->load->view('sms/ndr', $this->data, true);

        $this->CI->load->library('sms');
        $sms = new sms();
        $sms->send_sms($shipment->shipping_phone, $sms_content);
    }

    function manageNDRAgainstShipStatus($shipment_id = false, $event = false)
    {
        if (!$shipment_id || empty($event))
            return false;

        if ($event['ship_status'] != 'exception')  //current status is not exception 
            return false;

        $this->CI->load->library('shipping_lib');
        $shipment = $this->CI->shipping_lib->getByID($shipment_id);

        if (empty($shipment))
            return false;

        ////check if shipment is not exception and no existing record of ndr
        $ndr = $this->getByShippingID($shipment_id);



        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        //if existing ndr then update else create new ndr
        if (empty($ndr)) {
            //create new ndr
            $save = array(
                'user_id' => $order->user_id,
                'order_id' => $shipment->order_id,
                'shipment_id' => $shipment_id,
                'total_attempts' => '1',
                'last_action_by' => 'courier',
                'last_action' => 'ndr',
                'latest_remarks' => !empty($event['message']) ? $event['message'] : '',
                'last_event' => time(),
            );

            $ndr_id = $this->insert($save);
        } else {
            $ndr_id = $ndr->id;
        }

        $this->updateNDRCourierAction($ndr_id, $event);
    }

    function updateNDRCourierAction($ndr_id = false, $event = false)
    {
        if (!$ndr_id || empty($event))
            return false;

        //get last action by courier
        $last_action = $this->ndrCourierLastAction($ndr_id);
        $save = array(
            'ndr_id' => $ndr_id,
            'action' => 'ndr',
            'remarks' => $event['message'],
            'ndr_code' => $this->filterExceptionMessage($event['message']),
            'attempt' => 1,
            'source' => 'courier',
            'event_time' => $event['event_time'],
        );

        $action_id = false;
        if (empty($last_action)) {
            $action_id = $this->insert_action($save);
        } elseif ($event['event_time'] > $last_action->event_time) {
            //another exception received
            $save['attempt'] = $last_action->attempt + 1;
            $action_id = $this->insert_action($save);

            $update_ndr = array(
                'total_attempts' => $save['attempt'],
                'last_action_by' => 'courier',
                'last_action' => 'ndr',
                'latest_remarks' => $save['remarks'],
                'last_event' => time(),
            );

            $this->update($ndr_id, $update_ndr);
        }

        if ($action_id)
            do_action('ndr.new_action', $action_id);


        return true;
    }

    function filterExceptionMessage($message = false)
    {
        if (!$message)
            return false;

        $message = strtolower($message);

        if (strpos($message, 'address') !== false) {
            $message = 'wrong adddress';
        }
        if (strpos($message, 'mobile not reachable') !== false) {
            $message = 'wrong mobile';
        }
        if (strpos($message, 'refused') !== false) {
            $message = 'customer cancelled';
        }
        if (strpos($message, 'reschedule') !== false) {
            $message = 'reschedule';
        }
        if (strpos($message, 'another date') !== false) {
            $message = 'reschedule';
        }
        if (strpos($message, 'future') !== false) {
            $message = 'reschedule';
        }
        if (strpos($message, 'next business') !== false) {
            $message = 'reschedule';
        }
        if (strpos($message, 'next working day') !== false) {
            $message = 'reschedule';
        }
        if (strpos($message, 'available') !== false) {
            $message = 'unavailable';
        }
        if (strpos($message, 'closed') !== false) {
            $message = 'closed';
        }
        if (strpos($message, 'open delivery') !== false) {
            $message = 'open delivery';
        }
        if (strpos($message, 'restricted') !== false) {
            $message = 'restricted';
        }
        if (strpos($message, 'held') !== false) {
            $message = 'held';
        }
        if (strpos($message, 'seized') !== false) {
            $message = 'held';
        }
        if (strpos($message, 'maximum') !== false) {
            $message = 'maximum';
        }
        if (strpos($message, 'self') !== false) {
            $message = 'self';
        }
        if (strpos($message, 'not ready') !== false) {
            $message = 'amount not ready';
        }
        if (strpos($message, 'contact customer service') !== false) {
            $message = 'contact courier';
        }
        if (strpos($message, 'need') !== false) {
            $message = 'need details';
        }

        if (strpos($message, 'pincode') !== false) {
            $message = 'wrong pincode';
        }

        if (strpos($message, 'out of delivery area') !== false) {
            $message = 'oda';
        }

        $status = '';
        switch ($message) {
            case 'wrong adddress':
                $status = 'wrong_address';
                break;
            case 'wrong mobile':
            case 'customer not contactable':
                $status = 'wrong_mobile';
                break;
            case 'customer cancelled':
            case 'cancelled by customer':
                $status = 'customer_cancelled';
                break;
            case 'reschedule':
                $status = 'reschedule';
                break;

            case 'unavailable':
            case 'consignee out of station':
            case 'customer out of station':
                $status = 'unavailable';
                break;
            case 'closed':
                $status = 'closed';
                break;
            case 'open delivery':
                $status = 'open_delivery';
                break;
            case 'restricted':
            case 'entry not permitted':
                $status = 'restricted';
                break;
            case 'held':
                $status = 'held';
                break;
            case 'maximum':
                $status = 'maximum_attempt';
                break;
            case 'self':
                $status = 'self_collect';
                break;
            case 'amount not ready':
            case 'payment mode / amt dispute':
                $status = 'amount_not_ready';
                break;
            case 'delivery area':
                $status = 'oda';
                break;
            case 'contact courier':
                $status = 'contact_courier';
                break;
            case 'need details':
                $status = 'need_details';
                break;
            case 'wrong pincode':
                $status = 'wrong_pincode';
                break;
            case 'oda':
                $status = 'oda';
                break;
            default:
        }

        return $status;
    }

    function AddNDRAction($action = false, $user_id = false)
    {
        //pr($action);die;
        if (empty($action['ndr_id']) || empty($action['source'])) {
            $this->error = 'Invalid Request';
            return false;
        }

        $ndr = $this->getByID($action['ndr_id']);
        if (empty($ndr)) {
            $this->error = 'NDR not found';
            return false;
        }

        if ($user_id && $ndr->user_id != $user_id) {
            $this->error = 'NDR not found';
            return false;
        }

        if ($ndr->last_action_by != 'courier') {
            $this->error = 'No Courier Exception Available';
            return false;
        }


        $save = array(
            'ndr_id' => $action['ndr_id'],
            'action' => $action['action'],
            'remarks' => $action['remarks'],
            'attempt' => $ndr->total_attempts,
            'seller_reattempt_date'  => $action['seller_reattempt_date'],
            'source' => $action['source']
            //'seller_reattempt_date'=> $action['seller_reattempt_date']
        );
// pr($save, 1); seller_reattempt_date
        $this->insert_action($save);

        $update_ndr = array(
            'total_attempts' => $save['attempt'],
            'last_action_by' => $save['source'],
            'last_action' => $action['action'],
            'latest_remarks' => $save['remarks'],
            'last_event' => time(),
        );

        $this->update($save['ndr_id'], $update_ndr);


        return true;
    }
    
    function reattempt_Action($update, $awbnumber, $seller_contact, $seller_address, $seller_pincode, $user_id)
    {
        $data = array(
            'awb_no' => $awbnumber,
            'ReAttemptDate' => $update['seller_reattempt_date'],
            'action' => $update['action'],
            "customerphoneNo"=> $seller_contact,
            "customeraddress"=> $seller_address,
            "customerpincode"=> $seller_pincode,
            'remarks' => $update['remarks'],
        );
        // if($user_id == '6046'){
        $this->CI->load->library('shipping_lib');
        $courier= $this->CI->shipping_lib->getByAWB($awbnumber);
        $this->CI->load->library('shipping/xpressbees_new_beta');
        $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier'=>(object) ['id'=>$courier->courier_id,'user_id'=>$user_id]));
        // }else{
        //     $this->CI->load->library('shipping/xpressbees_new');
        //     $xb = new Xpressbees_new(array('mode' => 'surface'));
        // }
        
        if (!$awb = $xb->shipment_reattempt($data)) {
            $this->error = $xb->get_error();
            $this->updateShipmentMessage($shipment_id, $xb->get_error());
            return false;
        }
    }
    
    function RTOAction($update, $awbnumber, $user_id)
    {
        $data = array(
            'awb_no' => $awbnumber,
            'action' => $update['action'],
            'remarks' => $update['remarks'],
        );
        // if($user_id == '6046'){

            $this->CI->load->library('shipping_lib');
            $courier= $this->CI->shipping_lib->getByAWB($awbnumber);
            $this->CI->load->library('shipping/xpressbees_new_beta');
            $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier'=>(object) ['id'=>$courier->courier_id,'user_id'=>$user_id]));
            // $this->CI->load->library('shipping/xpressbees_new_beta');
            // $xb = new Xpressbees_new_beta(array('mode' => 'surface'));
        // }else{
        //     $this->CI->load->library('shipping/xpressbees_new');
        //     $xb = new Xpressbees_new(array('mode' => 'surface'));
        // }
        
        if (!$awb = $xb->NDR_RTO_Order($data)) {
            $this->error = $xb->get_error();
            $this->updateShipmentMessage($shipment_id, $xb->get_error());
            return false;
        }
    }

    function sendNdrToCourier($courier_ids = false, $courier_name = false, $time = 'morning')
    {
        if (!$courier_ids)
            return false;

        $courier_name = strtolower($courier_name);

        $filter = array(
            'courier_ids' => $courier_ids,
            'start_date' => ($time == 'morning') ? strtotime('yesterday 16:00') : strtotime('today 06:00'),
            'end_date' => time(),
        );


        $response_list = $this->ndrsheetforCourier($filter);


        if (empty($response_list))
            return false;

        $filename = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.csv';

        $file = fopen('assets/ndr/' . $filename, 'w');
        $header = array(
            "AWB Number",
            "Action",
            "Action By",
            "Remarks",
            "Shipment Status",
            "Last Delivery Attempt Date",
            "Non Delivery Reason",
            "No. Of Delivery Attempts",
            "Customer Name",
            "Customer Address",
            "Customer City",
            "Customer State",
            "Customer Pincode",
            "Customer Contact No."
        );
        fputcsv($file, $header);

        foreach ($response_list as $response) {
            $row = array(
                $response->awb_number,
                strtoupper($response->ndr_action),
                strtoupper($response->ndr_source),
                $response->ndr_remarks,
                ucwords($response->ship_status),
                ($response->last_attempt_date > 0) ? date('Y-m-d', $response->last_attempt_date) : '',
                $response->last_ndr_reason,
                $response->total_ofd_attempts,
                ucwords($response->shipping_fname . ' ' . $response->shipping_lname),
                $response->shipping_address . ', ' . $response->shipping_address_2,
                ucwords($response->shipping_city),
                ucwords($response->shipping_state),
                $response->shipping_zip,
                $response->shipping_phone,
            );
            fputcsv($file, $row);
        }

        fclose($file);

        $send_to = (!empty($this->CI->config->item('courier_ndr_email')[$courier_name])) ? $this->CI->config->item('courier_ndr_email')[$courier_name] : false;

        if (!$send_to)
            return false;

        $this->CI->load->library('email_lib');
        $email = new Email_lib();
        $email->attach('assets/ndr/' . $filename);

        $email->to($send_to);
        $email->from($this->CI->config->item('courier_ndr_from_email'));
        $email->set_cc($this->CI->config->item('courier_ndr_email_cc'));

        $email->subject("[" . strtoupper($courier_name) . "] NDR Actions Date " . date('d-M-Y') . " Client Xpressbess");
        $email->message($this->CI->load->view('emails/ndr_courier_email', false, true));
        $email->send();

        unlink('assets/ndr/' . $filename);
        return true;
    }


    
    // rm query
    
    function updateNdrDataByXp($ndr_id){

        if(!$ndr_id)
            return false;

        $ndr = $this->getByID($ndr_id);
        if(!$ndr->order_id && !$ndr->shipment_id)
            return false;

        $this->CI->load->library('orders_lib');
        $orderData = $this->CI->orders_lib->getByID($ndr->order_id);
       
        if(!$orderData)
            return false;

        $shippindData = $this->getByAwbNumberByship($ndr->shipment_id);
        if(!$shippindData)
            return false;

        $ndrAction = $this->getSellerReattemptData($ndr_id);
        
        if(!empty($ndrAction->seller_reattempt_date)){
            $ndr_arr = array('seller_reattempt_date' =>$ndrAction->seller_reattempt_date , 'action' =>$ndr->last_action ,'remarks' =>$ndr->latest_remarks);
        }else{
            $ndr_arr = array('seller_reattempt_date' =>$ndr->last_event , 'action' =>$ndr->last_action ,'remarks' =>$ndr->latest_remarks);
        }

       

        $this->reattempt_Action($ndr_arr, $shippindData->awb_number, $orderData->alternate_phone, $orderData->shipping_address, $orderData->shipping_zip, $orderData->user_id);
       
    }

}
