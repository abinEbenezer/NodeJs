<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cron extends MY_controller
{

    public function __construct()
    {
        parent::__construct();
    }

    function get_history($courier_id = false)
    {
        $this->load->library('shipping_lib');
        $filter = array(
            'status_not_in' => array(
                'delivered',
                'new',
                'cancelled',
                'lost',
                'damaged',
                'rto'
            )
        );

        if ($courier_id)
            $filter['courier_in'] = array($courier_id);

        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }

    function get_history_non_pickup()
    { //only for dtdc and ecom where pickup is not requried
        $this->load->library('shipping_lib');
        $filter = array(
            'status_not_in' => array(
                'delivered',
                'new',
                'cancelled',
                'lost',
                'damaged',
                'rto'
            )
        );
        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }

    function get_all_history($courier_id = false)
    { // tracking history of all shipments
        ini_set('memory_limit', '512M'); 
        $this->load->library('shipping_lib');
        $filter = array(
            'status_not_in' => array(
                'delivered',
                'new',
                'cancelled',
                'lost',
                'damaged',
                'rto'
            )
        );

        if ($courier_id)
            $filter['courier_in'] = array($courier_id);
        
        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }

    function pending_pickup_history()
    { //only for fedex and bludart where pickup request is required
        $this->load->library('shipping_lib');
        $filter = array(
            'status_in' => array(
                'booked',
                'pending pickup'
            )
        );
        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (!empty($shipments)) {
            echo count($shipments);

            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }

    function pending_pickup_history_non_pickup()
    { //only for o=couriers where pickup request is not rquired
        $this->load->library('shipping_lib');
        $filter = array(
            'status_in' => array(
                'pending pickup',
                'booked'
            )
        );
        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (!empty($shipments)) {
            echo count($shipments);

            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }


    function get_rto_tracking($courier_id = false)
    { //only for couriers where rto details are in same awb and no separate awb is assigned
        $this->load->library('shipping_lib');
        $filter = array(
            'status_in' => array(
                'rto'
            ),
            'rto_status_in' => array(
                'in transit'
            )
        );
        if ($courier_id)
            $filter['courier_in'] = array($courier_id);

        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }

    function rto_history($courier_id = false)
    { //only for fedex & bludart where a separate tracking number is issued.
        $this->load->library('shipping_lib');
        $filter = array(
            'status_in' => array(
                'rto'
            ),
            'rto_status_in' => array(
                'in transit'
            )
        );
        if ($courier_id)
            $filter['courier_in'] = array($courier_id);

        $shipments = $this->shipping_lib->tracableOrders($filter);

        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track_rto', $shipment->id);
            }
        }
    }

    function fetchChannelNewOrders($shopify = false)
    {
        $this->load->library('channels_lib');
        $filter = array(
            'channel_in' => array(
                'amazon'
            ),
        );

        if ($shopify)
            $filter['channel_in'][] = 'shopify';

        $channels = $this->channels_lib->fetchChannels($filter);
        if (!empty($channels)) {
            echo count($channels);
            foreach ($channels as $channel) {
                if($channel->channel=='shopify'){
                    do_action('channels.refreshOrders_shopify', $channel->id);

                }
                else if($channel->channel=='woocommerce'){
                    do_action('channels.refreshOrders_woocommerce', $channel->id);
                }
                else if($channel->channel=='amazon'){
                    do_action('channels.refreshOrders_amazon', $channel->id);
                }
                else{
                    do_action('channels.refreshOrders', $channel->id);
                }
               // do_action('channels.refreshOrders', $channel->id);
            }
        }
    }

    function seller_report_franchies()
    {
        $this->load->library('admin/reports_lib');
        $apply_filters = array();
        $apply_filters['is_franchise'] = 'yes';
        $stats = $this->reports_lib->seller_report($apply_filters);
        $ecom='FRANCHISE';
        if (empty($stats))
            return false;
        $filename = 'Xb_Franchise_Report_' . date('Y-m-d') . '.csv';
        $file = fopen('assets/ndr/' . $filename, 'w') or die("Can't create file");
        $header = array(
            "Seller Name",
            "Seller Company Name",
            "Last Month Till Date",
            "Yesterday In Scan Count",
            "Current Month Till Date",
            "GOLM (%)"
        );
        
        fputcsv($file, $header);
        array_multisort(array_column($stats, 'current_month_till_date'), SORT_DESC, $stats);
        foreach ($stats as $stat) {
           
            $row = array(
                ucwords($stat->fname . ' ' . $stat->lname),
                ucwords($stat->company_name),
                $stat->last_month_till_date,
                $stat->yesterday_total,
                $stat->current_month_till_date,
                ($stat->current_month_till_date > 0 && $stat->last_month_till_date > 0) ? round(($stat->current_month_till_date / $stat->last_month_till_date) * 100, 2) : '0'
            );
            
            fputcsv($file, $row);
        }
        fclose($file);
        $send_to = $this->config->item('seller_report_send_to_email');
       
        if (!$send_to)
            return false;
        $this->load->library('email_lib');
        $email = new Email_lib();
        $email->attach('assets/ndr/' . $filename);
        $email->to(array('franchisee.support@xpressbees.com','amitava@xpressbees.com','rahul@xpressbees.com','renuka.patel@xpressbees.com','harshal.bhoi@xpressbees.com'));
        $email->set_bcc(array('vikalps@nimbuspost.com'));
        $email->from('wallet@xpressbees.in');
        $email->subject("Xpressbees Franchise(B2B and B2C) Report Dt. " . date('d-M-Y'));
        $email->message($this->load->view('emails/daily_seller_report', array('stats' => $stats,'ecom'=>$ecom), true));
        $email->send();
        unlink('assets/ndr/' . $filename);
        return true;
    }


    function fetch_abandoned()
    {
        $this->load->library('apps/checkouts_lib');

        $channels = $this->checkouts_lib->channelsToFetchAbandoned();
        if (!empty($channels)) {
            echo count($channels);
            foreach ($channels as $channel) {
                do_action('channels.fetchAbandoned', $channel->id);
            }
        }
    }

    function send_ndr($time = 'evening')
    {
        $courier_array = array(
            'xpressbees' => array('3', '14'),
        );

        $this->load->library('ndr_lib');

        if (!empty($courier_array)) {
            foreach ($courier_array as $key => $courier) {
                echo $key . '<br/>';
                $ndr = $this->ndr_lib->sendNdrToCourier($courier, $key, $time);
            }
        }
    }

    function process_pending_orders()
    {
        $this->load->library('dump_lib');
        $records = $this->dump_lib->get_pending_orders();

        if (!empty($records)) {
            echo count($records);
            foreach ($records as $record) {
                do_action('order_dump.new', $record->id);
            }
        }
    }

    function close_pickup_esc()
    {
        $this->load->library('escalation_lib');
        $this->escalation_lib->autoClosePickupTickets();
    }

    function close_shipment_esc()
    {
        $this->load->library('escalation_lib');
        $this->escalation_lib->autoCloseShipmentTickets();
    }

    function send_esc_email()
    {
        $this->load->library('escalation_lib');
        $results = $this->escalation_lib->getEscalationForEmail();
        if (empty($results))
            return;

        $emails = array();
        foreach ($results as $result) {
            $emails[$result->user_id]['company_name'] = $result->company_name;
            $emails[$result->user_id]['email'] = $result->email;
            $emails[$result->user_id]['esc'][] = $result;
        }

        //send email notifications

        $emails = json_decode(json_encode($emails));

        $this->load->library('email_lib');

        foreach ($emails as $email) {
            $em = new Email_lib();
            $em->subject("Xpressbees Escalation Update");

            $em->to($email->email);

            $em->message($this->load->view('emails/escalation_email', array('company_name' => $email->company_name, 'escalations' => $email->esc), true));
            $em->send();
            //mark all as notified

            $esc_action_ids = array_column($email->esc, 'escalation_action_id');
            $this->escalation_lib->mark_as_notified($esc_action_ids);
        }
    }

    function autoAcceptWeightDisputes()
    {
        $this->load->library('weight_lib');
        $this->load->library('admin/apply_weight');

        $records = $this->weight_lib->getRecordsForAutoAcceptWeight();
        if (!empty($records)) {
            echo count($records);
            foreach ($records as $record) {
                $apply_weight = new Apply_weight();
                $apply_weight->setShipmentID($record->id);
                $apply_weight->setWonBy('courier');
                $apply_weight->applyAndSavePendingWeightCharges();
            }
        }
    }

    //  generate invoice cron function 
    function create_invoice()
    {
        //$this->load->library('generate_invoice');
        $this->load->library('admin/user_lib');
        $sellers = $this->user_lib->getUserListForFranchiseInvoice();
         foreach ($sellers as $seller) {
            $invoice = new Generate_invoice(array('user_id' => $seller->id));
            $invoice->generateInvoiceForUser();
        }
    }

    //  billing block status (TAT) 

    function invoice_block_status(){
    
        $this->load->library('invoice_lib');
        //get all shipments by shipment ids
        $shipments = $this->invoice_lib->getUserListLastMonthInvoice();

    }


    function bulk_stamp_paper_my_contarct()
    {
       
        $api = new mycontarct_lib();
        $api->bulk_stamp_paper_mycontract();
    }

    function bulk_get_signatory()
    {
        
        $api = new mycontarct_lib();
        $api->bulk_get_signatory();
    }


    function bulk_singing_mycontract()
    {
      
        $api = new mycontarct_lib();
        $api->bulk_request_singing_mycontract();
    }

    function cronBelow3KAwbNumberGenerated(){

        $this->load->library('admin/franchise_lib');
        $checkAwbLists = $this->franchise_lib->autoCheckAwbNumberLess3k();
        if(!$checkAwbLists)
            return false;
       
        foreach($checkAwbLists as $checkAwbList){
                do_action('newawbbatch.create',$checkAwbList->courier_id);
        }

    }


    function remove_awb_bin(){
        $this->load->library('admin/franchise_lib');
        $b2cheavey = $this->franchise_lib->fetchb2cheavey();
       
        foreach($b2cheavey as $key => $value ){

          $this->franchise_lib->deleteawblist($value->courier_id);
        

        }
      
    }
    function cronBelow1KCargoAwbNumberGenerated(){

        $this->load->library('admin/franchise_lib');
        $checkAwbLists = $this->franchise_lib->AutoCheckCargoAwbNumberLess1k();
        if(!$checkAwbLists)
            return false;
       
        foreach($checkAwbLists as $checkAwbList){
                do_action('updatecargoawbbatch.update',$checkAwbList->courier_id);
        }

    }

    function cronBelow1KCargoMpsNumberGenerated(){

        $this->load->library('admin/franchise_lib');
        $checkMPSLists = $this->franchise_lib->AutoCheckCargoMpsNumberLess1k();
        if(!$checkMPSLists)
            return false;
       
        foreach($checkMPSLists as $checkMPSLists){
                do_action('updatecargompsbatch.update',$checkAwbList->courier_id);
        }

    }


    // state wise create invoice
    function state_wise_create_invoice($user_id = false)
    {
        $this->load->library('admin/user_lib');
        $sellers = $this->user_lib->getUserListForFranchiseInvoice($user_id);
       
        foreach ($sellers as $seller) {
            do_action('invoice.fr_generate', $seller->id);
        }
    }


    /**
     * Copy wallet balance for invoice to pay
    */

    function getUsersWalletBalance(){

    //    die();

        $table_sets = $this->db->get('invoice_user_wallet')->result();

        if (!empty($table_sets)){
            $delete_set = $this->db->empty_table('invoice_user_wallet');

            if($delete_set == 1){
                $this->insertBalance();
            }
            
        }else{
            $this->insertBalance();
        }
    }

    function insertBalance(){

        $this->db->select('id, wallet_balance, recharge_total_amount');
            $result_sets = $this->db->get('users')->result();

            if(count($result_sets) > 0) {

                foreach($result_sets as $result_set){

                    $save[] = array(
                        'user_id' => $result_set->id,
                        'wallet_balance' => $result_set->wallet_balance,
                        'total_recharge' => $result_set->recharge_total_amount,
                        'created_at' => date("Y-m-d H:i:s")
                    );

                    if($result_set->recharge_total_amount > 0){
                        $this->resetTotalRechargeAmount($result_set->id);
                    }
                }

                if (empty($save))
                return false;

                $this->db->insert_batch('invoice_user_wallet', $save);      

            }

    }

    function resetTotalRechargeAmount($user_id = false){
        if (!$user_id)
            return false;
        $this->load->library('invoice_lib');
        $this->invoice_lib->resetUsersTotalRecharge($user_id);

    }
    function blocked_unblock_by_toPay($user_id = false)
    {
        $this->load->library('user_lib');
        //fetch tracking history
        $this->user_lib->blocked_unblock_by_toPay($user_id);
    }

    // Franchise Remittance Report Email

    function fr_remittance_report()
    {
        $this->load->library('admin/remittance_lib');
        $apply_filters = array();
        $apply_filters['start_date'] = strtotime("02/01/2021");
        $apply_filters['end_date'] = strtotime("today midnight") - 1;
        $rem_report = $this->remittance_lib->frseller_remittance_report($apply_filters);
        $fr='FR_Report';
        if (empty($rem_report))
            return false;
        $filename = 'Franchise_Seller_Remittance__Report' . date('Y-m-d') . '.csv';
        $file = fopen('assets/ndr/' . $filename, 'w') or die("Can't Create File");
        $header = array(
            "AWB Number","Ship Status","Remittance Status","Booking Date and Time",
            "Delivered Date and Time","COD Fees","Order Total Amount",
            "Collectable Amount","Shipment Id","Seller Id","Seller Name","Company Name"
        );
        fputcsv($file, $header);
        array_multisort(array_column($rem_report, 'current_month_till_date'), SORT_DESC, $rem_report);
        foreach ($rem_report as $stat)
        {
            $row = array(
                $stat->awb_number,
                $stat->ship_status,
                ($stat->remittance_id == '0') ? 'No' : 'Yes',
                $stat->booking_date,
                $stat->order_shipping_delivered_time,
                $stat->cod_fees,
                $stat->order_total_amount,
                $stat->collectable_amount,
                $stat->ship_id,
                $stat->seller_id,
                ucwords($stat->seller_name),
                ucwords($stat->company_name)
            );
            fputcsv($file, $row);
        }
        fclose($file);
        $this->load->library('email_lib');
        $email = new Email_lib();
        $email->attach('assets/ndr/' . $filename);
        $email->to(array('avinash.shete@xpressbees.com','sundar.satpute@xpressbees.com', 'bharat.somani1@xpressbees.com','chandan.agrawal@xpressbees.com','ankit.b@nimbuspost.com'));
        $email->set_bcc(array('vikalps@nimbuspost.com')); 
        $email->from('wallet@xpressbees.in');
        $email->subject("Xpressbees Franchise Seller Pending Remittance Report Dt. " .date('d-M-Y'));
        $email->message(array('stats' => $rem_report,'fr'=>$fr), true);
        $email->send();
        unlink('assets/ndr/' . $filename);
        return true;
    }

    // Franchise RSC Remittance Report Email
    function fr_rsc_remittance_report()
    {
        $this->load->library('admin/remittance_lib');
        $apply_filters = array();
        $apply_filters['start_date'] = strtotime("02/01/2021");
        $apply_filters['end_date'] = strtotime("today midnight") - 1;
        $rem_report = $this->remittance_lib->fr_rsc_seller_remittance_report($apply_filters);
        $fr_rsc='FR_Rsc_Report';
        if (empty($rem_report))
            return false;
        $filename = 'Franchise_Seller_Remittance__Report' . date('Y-m-d') . '.csv';
        $file = fopen('assets/ndr/' . $filename, 'w') or die("Can't Create File");
        $header = array(
            "AWB Number","Ship Status","Remittance Status","Booking Date and Time",
            "Delivered Date and Time","COD Fees","Order Total Amount",
            "Collectable Amount","Shipment Id","Seller Id","Seller Name","Company Name"
        );
        fputcsv($file, $header);
        array_multisort(array_column($rem_report, 'current_month_till_date'), SORT_DESC, $rem_report);
        foreach ($rem_report as $stat)
        {
            $row = array(
                $stat->awb_number,
                $stat->ship_status,
                ($stat->remittance_id == '0') ? 'No' : 'Yes',
                $stat->booking_date,
                $stat->order_shipping_delivered_time,
                $stat->cod_fees,
                $stat->order_total_amount,
                $stat->collectable_amount,
                $stat->ship_id,
                $stat->seller_id,
                ucwords($stat->seller_name),
                ucwords($stat->company_name)
            );
            fputcsv($file, $row);
        }
        fclose($file);
        $this->load->library('email_lib');
        $email = new Email_lib();
        $email->attach('assets/ndr/' . $filename);
        $email->to(array('avinash.shete@xpressbees.com','sundar.satpute@xpressbees.com', 'bharat.somani1@xpressbees.com','chandan.agrawal@xpressbees.com','ankit.b@nimbuspost.com'));
        $email->set_bcc(array('vikalps@nimbuspost.com'));
        $email->from('wallet@xpressbees.in');
        $email->subject("Xpressbees Franchise RSC Seller Pending Remittance Report Dt. " .date('d-M-Y'));
        $email->message(array('stats' => $rem_report,'fr_rsc'=>$fr_rsc), true);
        $email->send();
        unlink('assets/ndr/' . $filename);
        return true;
    }

    // for testing only 
    function insertBalancetest($user_id){

        $this->db->select('id, wallet_balance, recharge_total_amount');
        $this->db->where('id',$user_id);
            $result_sets = $this->db->get('users')->result();
            //pr($result_sets,1);

            if(count($result_sets) > 0) {

                foreach($result_sets as $result_set){

                    $save[] = array(
                        'user_id' => $result_set->id,
                        'wallet_balance' => $result_set->wallet_balance,
                        'total_recharge' => $result_set->recharge_total_amount,
                        'created_at' => date("Y-m-d H:i:s")
                    );

                    if($result_set->recharge_total_amount > 0){
                        $this->resetTotalRechargeAmount($result_set->id);
                    }
                }

                if (empty($save))
                return false;

                $this->db->insert_batch('invoice_user_wallet', $save);      

            }

    }

       public function send_autoemailer_fba_report()
    {

        $filename1 = 'FBA_Wallet_Report_' . date('Ymd_His') . '.csv';
        $filepath1 = FCPATH . 'assets/reports/' . $filename1;
        $fw1 = fopen($filepath1, 'w');

        fputcsv($fw1, ['Seller Id', 'FBA/PRC Name', 'Wallet Balance']);
        $this->db->select('id,company_name, wallet_balance');
        $this->db->where('login_role', 1);
        $users = $this->db->get('users')->result();

        foreach ($users as $user) {
            fputcsv($fw1, [$user->id,$user->company_name, $user->wallet_balance]);
        }
        fclose($fw1);

        $filename2 = 'FBA_Bookings_Report_' . date('Ymd_His') . '.csv';
        $filepath2 = FCPATH . 'assets/reports/' . $filename2;
        $fw2 = fopen($filepath2, 'w');

        fputcsv($fw2, ['FBA/PRC Name', 'Total Shipments']);
        $since = strtotime('-2 days');
        $this->db->select('u.company_name, COUNT(o.id) as total_shipments');
        $this->db->from('orders o');
        $this->db->join('users u', 'u.id = o.user_id');
        $this->db->where_in('u.login_role', 1);
        $this->db->where('o.created >=', $since);
        $this->db->group_by('u.company_name');
        $bookings = $this->db->get()->result();

        foreach ($bookings as $booking) {
            fputcsv($fw2, [$booking->company_name, $booking->total_shipments]);
        }
        fclose($fw2);
        $date = date('d-m-Y');
        $this->load->library('email_lib');
        $email = new Email_lib();
         $email->to(array('yogesh.patle@xpressbees.com','upendra.singh@xpressbees.com', 'tushar.kasture@xpressbees.com','ashish.agrawal@xpressbees.com','ankit.b@nimbuspost.com'));
        $email->subject("FBA Wallet Balance & Booking Summary - $date");
        $email->message('Please find attached the following reports:
                1. Wallet Balance Report
                2. Bookings Report (Last 2 Days)');
        $email->attach($filepath1);
        $email->attach($filepath2);

        $result = $email->send();

        if ($result) {
            echo "Autoemailer sent with both reports.";
        } else {
            echo method_exists($email, 'print_debugger') ? $email->print_debugger() : "Failed to send email.";
        }
    }

    
      // PayU captured get 
    function getPayUPayments($user_id = false)
    {
        error_reporting(E_ALL);
        ini_set('display_errors', '1');

        $this->load->library('payment_lib');
        $paymentData = $this->payment_lib->getUnpaidDataByPayU($user_id);
      


        if (!$paymentData || count($paymentData) === 0) {
            return true;
        }

        echo "foreach--";
        foreach ($paymentData as $payment) {
              $paymentObj = (object) $payment;
           
           
            if(empty($paymentObj) || ($paymentObj->gateway != 'payu') || ($paymentObj->paid == '1'))
                continue;

            if(!$res = $this->payuPaymentStatus($paymentObj->user_id, $paymentObj->gateway_order_id))
                // Skip if API call failed
                continue;


            $this->payment_lib->insertPayuLogs([
                'user_id' => $paymentObj->user_id,
                'function_name' => 'mark_payu_paid',
                'response' => json_encode($res)
            ]);


          
            if (isset($res['response']['status']) && $res['response']['status'] === 'success') {
                $this->payment_lib->markAsPaymentreceivedPayu($paymentObj->id, $res['response']['txnid'], $paymentObj->amount);
                echo  "-ok-"; // exit('--done-1-');
            }

        }
        echo "-done";
       
    }

     function payuPaymentStatus($user_id=false, $order_id=false) {

        if(!$user_id && !$order_id)
            return false;


            $data=array(
                "gateway" => "payu",
                "seller_id"=> $user_id,
                "order_id" => $order_id
            );
      
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://xbpanelpayu.xpressbees.com/api/v1/payment/capture/pullpayu',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'content-type: application/x-www-form-urlencoded',
                'Cookie: PHPSESSID=3o5mt58bedeop9id1f5q8vlmk5'
            ),
            // CURLOPT_HTTPHEADER => array(
            //     'Content-Type: application/json',
            //     'Authorization: Bearer '.$token
            // ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
//             $response = '{
//   "status": 1,
//   "code": 200,
//   "data": {
//     "staus": 1,
//     "data": "Payment is updated",
//     "response": {
//       "mihpayid": "23947470291",
//       "request_id": "",
//       "bank_ref_num": "516981471003",
//       "amt": "500.00",
//       "transaction_amount": "500.00",
//       "txnid": "7133e48edf206b9c45548b252047ae5acef",
//       "additional_charges": "0.00",
//       "productinfo": "Wallet Recharge",
//       "firstname": "SWARACHITA DEY",
//       "bankcode": "INTENT",
//       "udf1": "FPU_fdd6b15937753dcc9ebb",
//       "udf2": "84427",
//       "udf3": "franchise",
//       "udf4": "FPU_588263",
//       "udf5": "",
//       "field2": "647905",
//       "field9": "Success|Completed Using Callback",
//       "error_code": "E000",
//       "addedon": "2025-06-18 13:28:15",
//       "payment_source": "payu",
//       "card_type": "",
//       "error_Message": "NO ERROR",
//       "net_amount_debit": "500",
//       "disc": "0.00",
//       "mode": "UPI",
//       "PG_TYPE": "UPI-PG",
//       "card_no": "",
//       "status": "success",
//       "unmappedstatus": "captured",
//       "Merchant_UTR": "",
//       "Settled_At": "0000-00-00 00:00:00",
//       "meCode": "",
//       "cardhash": "",
//       "name_on_card": "",
//       "success_at": "",
//       "App_Name": "GooglePay",
//       "card_token": "",
//       "field1": "",
//       "field3": "",
//       "field4": "",
//       "field5": "",
//       "field6": "",
//       "field7": "",
//       "field8": "",
//       "rupayAuthRefNo": "",
//       "cobranded_card": "",
//       "corporate_card": "",
//       "threeDSVersion": "",
//       "upiAdditionalInformation": "",
//       "offerAvailed": ""
//     }
//   }
// }';
            $res = json_decode($response, true);
          pr($res);
            if($res['code']=='200' && !empty($res['data']) && $res['data']['staus']){

                return $res['data'];
            }else{
                return false;
            }
       
    }

    function process_pending_tracking_1()
    {
        $this->load->library('tracking_dump_lib');
        $records = $this->tracking_dump_lib->get_pending_tracking();

        if (!empty($records)) {
            echo count($records);
            foreach ($records as $record) {
                do_action('tracking_dump.new', $record->id);
            }
        }
    }

}
?>