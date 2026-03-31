<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Escalations extends Admin_controller
{

    var $page_type = '';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/escalation_lib');
        $this->load->library('admin/fba_user_lib');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'dash', $page_no = 1)
    {
        $inner_content = '';
        $this->page_type = $page;
        switch ($page) {
            case 'dash':
                $inner_content = $this->dash();
                break;
            case 'stats':
                $inner_content = $this->stats();
                break;
            case 'pickups':
                $inner_content = $this->pickups($page_no);
                break;
            case 'shipments':
                $inner_content = $this->shipments($page_no);
                break;
            case 'weight':
                $inner_content = $this->weight($page_no);
                break;
            case 'tech':
            case 'billing':
            case 'callback':
                $inner_content = $this->other_issues($page_no);
                break;
            default:
        }


        $this->data['view_page'] = $page;
        $this->data['inner_content'] = $inner_content;

        $this->layout('escalation/view');
    }

    function statsold()
    {
        $stats = $this->escalation_lib->escalationStatsCal();

        
        $am_stats = $this->escalation_lib->escalationStatsCalAccountManagerWise();
        
        $account_manager_stats = array();
        foreach ($am_stats as $a_stat) {
            $account_manager_stats[$a_stat->escalation_type][] = $a_stat;
        }
        $this->data['stats'] = $stats;
        $shipment_stats = $this->escalation_lib->shipemntEscalationStatsCal();
        echo $this->db->last_query();
        die();
        $this->data['shipment_stats'] = $shipment_stats;
        $courier_stats = array();
        $shipment_courier_stats = $this->escalation_lib->shipemntEscalationCourierWise();
        foreach ($shipment_courier_stats as $ship_st) {
            $courier_stats[$ship_st->shipment_type][] = $ship_st;
        }
        $am_shipment_stats = $this->escalation_lib->shipemntEscalationAccountManagerWise();
        $account_manager_shipment_stats = array();
        foreach ($am_shipment_stats as $a_s_stat) {
            $account_manager_shipment_stats[$a_s_stat->shipment_type][] = $a_s_stat;
        }
        $this->data['courier_stats'] = (object) $courier_stats;
        $this->data['courier_stats'] = (object) $courier_stats;
        $this->data['am_escalation_stats'] = (object) $account_manager_stats;
        $this->data['am_shipment_stats'] = (object) $account_manager_shipment_stats;
        return $this->load->view('admin/escalation/pages/stats', $this->data, true);
    }

    function stats()
    {
        $this->load->library('admin/analytics_lib');
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $start_date = strtotime('today midnight');
        $end_date = time();

        if (!empty($filter['start_date'])) {
            $start_date = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $start_date);
        }

        if (!empty($filter['end_date'])) {
            $end_date  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $end_date);
        }

        $total_tickets = $this->escalation_lib->countTickets($start_date, $end_date);
        $this->data['total_tickets'] = $total_tickets->total_tikets;
        

        $total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date);
        $this->data['total_tickets_open'] = $total_open->total_tikets_open;

        $total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date);
        $this->data['total_tickets_close'] = $total_tickets_close->total_tikets_close;

        $total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date);
        $this->data['total_tickets_pending_from_seller'] = $total_tickets_pending_from_seller->total_tikets_pending;
        

        $total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date);
        $this->data['total_tickets_replied_from_seller'] = $total_tickets_replied_from_seller->total_replied;

      //shipment wise
        $shipment_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'shipment');
        $this->data['shipment_total_tickets'] = $shipment_total_tickets->total_tikets;
        $this->data['prioritywise_shipment_total_tickets']=$shipment_total_tickets;

        $shipment_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'shipment');
        $this->data['shipment_total_tickets_open'] = $shipment_total_open->total_tikets_open;
        $this->data['prioritywise_shipment_total_tickets_open']=$shipment_total_open;
        
        $shipment_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'shipment');
        $this->data['shipment_total_tickets_close'] = $shipment_total_tickets_close->total_tikets_close;
        $this->data['prioritywise_shipment_total_tickets_close']=$shipment_total_tickets_close;
        
        $shipment_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'shipment');
        $this->data['shipment_total_tickets_pending_from_seller'] = $shipment_total_tickets_pending_from_seller->total_tikets_pending;
        $this->data['prioritywise_shipment_total_tickets_pending'] = $shipment_total_tickets_pending_from_seller;
        $shipment_total_tickets_pending_from_seller->total_tikets_pending;
       

        $shipment_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'shipment');
        $this->data['shipment_total_tickets_replied_from_seller'] = $shipment_total_tickets_replied_from_seller->total_replied;
        $this->data['prioritywise_shipment_total_tickets_replied'] = $shipment_total_tickets_replied_from_seller;
       
        //pickup wise
        $pickup_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'pickup');
        $this->data['pickup_total_tickets'] = $pickup_total_tickets->total_tikets;
        $this->data['prioritywise_pickup_total_tickets'] = $pickup_total_tickets;
 
        $pickup_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'pickup');
        $this->data['pickup_total_tickets_open'] = $pickup_total_open->total_tikets_open;
        $this->data['prioritywise_pickup_total_tickets_open'] = $pickup_total_open;

        $pickup_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'pickup');
        $this->data['pickup_total_tickets_close'] = $pickup_total_tickets_close->total_tikets_close;
        $this->data['prioritywise_pickup_total_tickets_close'] = $pickup_total_tickets_close;

        $pickup_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'pickup');
        $this->data['pickup_total_tickets_pending_from_seller'] = $pickup_total_tickets_pending_from_seller->total_tikets_pending;
        $this->data['prioritywise_pickup_total_tickets_pending'] = $pickup_total_tickets_pending_from_seller;
        

        $pickup_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'pickup');
        $this->data['pickup_total_tickets_replied_from_seller'] = $pickup_total_tickets_replied_from_seller->total_replied;
        $this->data['prioritywise_pickup_total_tickets_replied'] = $pickup_total_tickets_replied_from_seller;
       

         //billing and remittance wise
         $billing_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'billing');
         $this->data['billing_total_tickets'] = $billing_total_tickets->total_tikets;
         $this->data['prioritywise_billing_total_tickets'] = $billing_total_tickets;
 

         $billing_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'billing');
         $this->data['billing_total_tickets_open'] = $billing_total_open->total_tikets_open;
         $this->data['prioritywise_billing_total_tickets_open'] = $billing_total_open;
 
         $billing_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'billing');
         $this->data['billing_total_tickets_close'] = $billing_total_tickets_close->total_tikets_close;
         $this->data['prioritywise_billing_total_tickets_close'] = $billing_total_tickets_close;
 
         $billing_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'billing');
         $this->data['billing_total_tickets_pending_from_seller'] = $billing_total_tickets_pending_from_seller->total_tikets_pending;
         $this->data['prioritywise_billing_total_tickets_pending'] = $billing_total_tickets_pending_from_seller;
        
         $billing_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'billing');
         $this->data['billing_total_tickets_replied_from_seller'] = $billing_total_tickets_replied_from_seller->total_replied;
         $this->data['prioritywise_billing_total_tickets_replied'] = $billing_total_tickets_replied_from_seller;
        
        //Weight wise
        
        $weight_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'weight');
        $this->data['weight_total_tickets'] = $weight_total_tickets->total_tikets;
        $this->data['prioritywise_weight_total_tickets'] = $weight_total_tickets;

        $weight_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'weight');
        $this->data['weight_total_tickets_open'] = $weight_total_open->total_tikets_open;
        $this->data['prioritywise_weight_total_tickets_open'] = $weight_total_open;

        $weight_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'weight');
        $this->data['weight_total_tickets_close'] = $weight_total_tickets_close->total_tikets_close;
        $this->data['prioritywise_weight_total_tickets_close'] = $weight_total_tickets_close;

        $weight_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'weight');
        $this->data['weight_total_tickets_pending_from_seller'] = $weight_total_tickets_pending_from_seller->total_tikets_pending;
        $this->data['prioritywise_weight_total_tickets_pending'] = $weight_total_tickets_pending_from_seller;
       
        $weight_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'weight');
        $this->data['weight_total_tickets_replied_from_seller'] = $weight_total_tickets_replied_from_seller->total_replied;
        $this->data['prioritywise_weight_total_tickets_replied'] = $weight_total_tickets_replied_from_seller;
       
      
        //tech wise
        $tech_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'tech');
        $this->data['tech_total_tickets'] = $tech_total_tickets->total_tikets;
        $this->data['prioritywise_tech_total_tickets'] = $tech_total_tickets;
  
        $tech_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'tech');
        $this->data['tech_total_tickets_open'] = $tech_total_open->total_tikets_open;
        $this->data['prioritywise_tech_total_tickets_open'] = $tech_total_open;
  
        $tech_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'tech');
        $this->data['tech_total_tickets_close'] = $tech_total_tickets_close->total_tikets_close;
        $this->data['prioritywise_tech_total_tickets_close'] = $tech_total_tickets_close;

        $tech_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'tech');
        $this->data['tech_total_tickets_pending_from_seller'] = $tech_total_tickets_pending_from_seller->total_tikets_pending;
        $this->data['prioritywise_tech_total_tickets_pending'] = $tech_total_tickets_pending_from_seller;
       
        $tech_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'techs');
        $this->data['tech_total_tickets_replied_from_seller'] = $tech_total_tickets_replied_from_seller->total_replied;
        $this->data['prioritywise_tech_total_tickets_replied'] = $tech_total_tickets_replied_from_seller;
        
        $shipment_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'shipment');
        
        // echo $this->db->last_query();
        // die();
        $shipment_less_than_1=0;
        $shipment_less_than_2=0;
        $shipment_less_than_3=0;
        $shipment_less_than_7=0;
        $shipment_less_than_15=0;
        foreach($shipment_stats as $shipment_stats)
        {
            $shipment_less_than_1=$shipment_less_than_1+$shipment_stats->less_than_1;
            $shipment_less_than_2=$shipment_less_than_2+$shipment_stats->less_than_2;
            $shipment_less_than_3=$shipment_less_than_3+$shipment_stats->less_than_3;
            $shipment_less_than_7=$shipment_less_than_7+$shipment_stats->less_than_7;
           // $shipment_less_than_15=$shipment_less_than_15+$shipment_stats->less_than_15;
 
        }
        $this->data['shipment_less_than_1']=$shipment_less_than_1;
        $this->data['shipment_less_than_2']=$shipment_less_than_2;
        $this->data['shipment_less_than_3']=$shipment_less_than_3;
        $this->data['shipment_less_than_7']=$shipment_less_than_7;
       // $this->data['shipment_less_than_15']=$shipment_less_than_15;


        $pickup_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'pickup');
        
        
        $pickup_less_than_1=0;
        $pickup_less_than_2=0;
        $pickup_less_than_3=0;
        $pickup_less_than_7=0;
        $pickup_less_than_15=0;
        foreach($pickup_stats as $pickup_stats)
        {
            $pickup_less_than_1=$pickup_less_than_1+$pickup_stats->less_than_1;
            $pickup_less_than_2=$pickup_less_than_2+$pickup_stats->less_than_2;
            $pickup_less_than_3=$pickup_less_than_3+$pickup_stats->less_than_3;
            $pickup_less_than_7=$pickup_less_than_7+$pickup_stats->less_than_7;
           // $pickup_less_than_15=$pickup_less_than_15+$pickup_stats->less_than_15;
 
        }
        $this->data['pickup_less_than_1']=$pickup_less_than_1;
        $this->data['pickup_less_than_2']=$pickup_less_than_2;
        $this->data['pickup_less_than_3']=$pickup_less_than_3;
        $this->data['pickup_less_than_7']=$pickup_less_than_7;
      //  $this->data['pickup_less_than_15']=$pickup_less_than_15;

        
        $billing_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'billing');
        
        
        $billing_less_than_1=0;
        $billing_less_than_2=0;
        $billing_less_than_3=0;
        $billing_less_than_7=0;
        $billing_less_than_15=0;
        foreach($billing_stats as $billing_stats)
        {
            $billing_less_than_1=$billing_less_than_1+$billing_stats->less_than_1;
            $billing_less_than_2=$billing_less_than_2+$billing_stats->less_than_2;
            $billing_less_than_3=$billing_less_than_3+$billing_stats->less_than_3;
            $billing_less_than_7=$billing_less_than_7+$billing_stats->less_than_7;
          //  $billing_less_than_15=$billing_less_than_15+$billing_stats->less_than_15;
        
        }
        $this->data['billing_less_than_1']=$billing_less_than_1;
        $this->data['billing_less_than_2']=$billing_less_than_2;
        $this->data['billing_less_than_3']=$billing_less_than_3;
        $this->data['billing_less_than_7']=$billing_less_than_7;
       // $this->data['billing_less_than_15']=$billing_less_than_15;

        $weight_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'weight');
        
        
        $weight_less_than_1=0;
        $weight_less_than_2=0;
        $weight_less_than_3=0;
        $weight_less_than_7=0;
        $weight_less_than_15=0;
        foreach($weight_stats as $weight_stats)
        {
            $weight_less_than_1=$weight_less_than_1+$weight_stats->less_than_1;
            $weight_less_than_2=$weight_less_than_2+$weight_stats->less_than_2;
            $weight_less_than_3=$weight_less_than_3+$weight_stats->less_than_3;
            $weight_less_than_7=$weight_less_than_7+$weight_stats->less_than_7;
            //$weight_less_than_15=$weight_less_than_15+$weight_stats->less_than_15;
        
        }
        $this->data['weight_less_than_1']=$weight_less_than_1;
        $this->data['weight_less_than_2']=$weight_less_than_2;
        $this->data['weight_less_than_3']=$weight_less_than_3;
        $this->data['weight_less_than_7']=$weight_less_than_7;
       // $this->data['weight_less_than_15']=$weight_less_than_15;

        $tech_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'tech');
        
        
        $tech_less_than_1=0;
        $tech_less_than_2=0;
        $tech_less_than_3=0;
        $tech_less_than_7=0;
       // $tech_less_than_15=0;
        foreach($tech_stats as $tech_stats)
        {
            $tech_less_than_1=$tech_less_than_1+$tech_stats->less_than_1;
            $tech_less_than_2=$tech_less_than_2+$tech_stats->less_than_2;
            $tech_less_than_3=$tech_less_than_3+$tech_stats->less_than_3;
            $tech_less_than_7=$tech_less_than_7+$tech_stats->less_than_7;
          // $tech_less_than_15=$tech_less_than_15+$tech_stats->less_than_15;
        
        }
        $this->data['tech_less_than_1']=$tech_less_than_1;
        $this->data['tech_less_than_2']=$tech_less_than_2;
        $this->data['tech_less_than_3']=$tech_less_than_3;
        $this->data['tech_less_than_7']=$tech_less_than_7;
      //  $this->data['tech_less_than_15']=$tech_less_than_15;

        $userwisedata = $this->escalation_lib->UserWiseEscalation($start_date, $end_date);
       
        $this->data['userwisedata']=$userwisedata;
        //  echo $this->db->last_query();
        // die();
        
       
        $this->data['filter'] = $filter;
      
        return $this->load->view('admin/escalation/pages/statistics', $this->data, true);

    }
    public function exportescalationtype(){
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $start_date = strtotime('today midnight');
        $end_date = time();

        if (!empty($filter['start_date'])) {
            $start_date = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $start_date);
        }

        if (!empty($filter['end_date'])) {
            $end_date  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $end_date);
        }

          //shipment wise
            $shipment_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'shipment');
           
            $shipment_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'shipment');
           
            $shipment_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'shipment');
           
            $shipment_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'shipment');
            
    
            $shipment_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'shipment');
           
            //pickup wise
            $pickup_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'pickup');
           
            $pickup_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'pickup');
           
            $pickup_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'pickup');
           
            $pickup_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'pickup');
            
            $pickup_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'pickup');
           
           
    
             //billing and remittance wise
             $billing_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'billing');
           
             $billing_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'billing');
           
             $billing_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'billing');
           
             $billing_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'billing');
            
             $billing_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'billing');
            
            //Weight wise
            
            $weight_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'weight');
           
            $weight_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'weight');
           
            $weight_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'weight');
           
            $weight_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'weight');
           
            $weight_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'weight');
           
          
            //tech wise
            $tech_total_tickets = $this->escalation_lib->countTickets($start_date, $end_date,'tech');
           
            $tech_total_open = $this->escalation_lib->countTicketsOpen($start_date, $end_date,'tech');
           
            $tech_total_tickets_close = $this->escalation_lib->countTicketsclose($start_date, $end_date,'tech');
           
            $tech_total_tickets_pending_from_seller = $this->escalation_lib->countTicketsPendingfromseller($start_date, $end_date,'tech');
           
            $tech_total_tickets_replied_from_seller = $this->escalation_lib->countTicketsRepliedseller($start_date, $end_date,'tech');
           
           
            $filename = 'escalation_type_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Escalation Type","Total Tickets","Open","Closed","Pending from sellers", "Seller Replied");
            fputcsv($file, $header);
    
                $row = array(
                    "Shipments",
                    $shipment_total_tickets->total_tikets,
                    $shipment_total_open->total_tikets_open,
                    $shipment_total_tickets_close->total_tikets_close,
                    $shipment_total_tickets_pending_from_seller->total_tikets_pending,
                    $shipment_total_tickets_replied_from_seller->total_replied
                );
                fputcsv($file, $row);
                $row = array(
                    "Pickup",
                    $pickup_total_tickets->total_tikets,
                    $pickup_total_open->total_tikets_open,
                    $pickup_total_tickets_close->total_tikets_close,
                    $pickup_total_tickets_pending_from_seller->total_tikets_pending,
                    $pickup_total_tickets_replied_from_seller->total_replied
                );                
                fputcsv($file, $row);

                $row = array(
                    "Remittance & Billing",
                    $billing_total_tickets->total_tikets,
                    $billing_total_open->total_tikets_open,
                    $billing_total_tickets_close->total_tikets_close,
                    $billing_total_tickets_pending_from_seller->total_tikets_pending,
                    $billing_total_tickets_replied_from_seller->total_replied
                );                
                fputcsv($file, $row);
                $row = array(
                    "Weight",
                    $weight_total_tickets->total_tikets,
                    $weight_total_open->total_tikets_open,
                    $weight_total_tickets_close->total_tikets_close,
                    $weight_total_tickets_pending_from_seller->total_tikets_pending,
                    $weight_total_tickets_replied_from_seller->total_replied
                );                
                fputcsv($file, $row);
                $row = array(
                    "Tech",
                    $tech_total_tickets->total_tikets,
                    $tech_total_open->total_tikets_open,
                    $tech_total_tickets_close->total_tikets_close,
                    $tech_total_tickets_pending_from_seller->total_tikets_pending,
                    $tech_total_tickets_replied_from_seller->total_replied
                );                
                fputcsv($file, $row);
            fclose($file);
            exit;
    } 

    public function export_tatbreach()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $start_date = strtotime('today midnight');
        $end_date = time();

        if (!empty($filter['start_date'])) {
            $start_date = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $start_date);
        }

        if (!empty($filter['end_date'])) {
            $end_date  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $end_date);
        }
        $shipment_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'shipment');
        
        $shipment_less_than_1=0;
        $shipment_less_than_2=0;
        $shipment_less_than_3=0;
        $shipment_less_than_7=0;
        $shipment_less_than_15=0;
        foreach($shipment_stats as $shipment_stats)
        {
            $shipment_less_than_1=$shipment_less_than_1+$shipment_stats->less_than_1;
            $shipment_less_than_2=$shipment_less_than_2+$shipment_stats->less_than_2;
            $shipment_less_than_3=$shipment_less_than_3+$shipment_stats->less_than_3;
            $shipment_less_than_7=$shipment_less_than_7+$shipment_stats->less_than_7;
          //  $shipment_less_than_15=$shipment_less_than_15+$shipment_stats->less_than_15;
 
        }
        
        $pickup_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'pickup');
        
        $pickup_less_than_1=0;
        $pickup_less_than_2=0;
        $pickup_less_than_3=0;
        $pickup_less_than_7=0;
        $pickup_less_than_15=0;
        foreach($pickup_stats as $pickup_stats)
        {
            $pickup_less_than_1=$pickup_less_than_1+$pickup_stats->less_than_1;
            $pickup_less_than_2=$pickup_less_than_2+$pickup_stats->less_than_2;
            $pickup_less_than_3=$pickup_less_than_3+$pickup_stats->less_than_3;
            $pickup_less_than_7=$pickup_less_than_7+$pickup_stats->less_than_7;
            //$pickup_less_than_15=$pickup_less_than_15+$pickup_stats->less_than_15;
 
        }
       
        
        $billing_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'billing');
        
        $billing_less_than_1=0;
        $billing_less_than_2=0;
        $billing_less_than_3=0;
        $billing_less_than_7=0;
        $billing_less_than_15=0;
        foreach($billing_stats as $billing_stats)
        {
            $billing_less_than_1=$billing_less_than_1+$billing_stats->less_than_1;
            $billing_less_than_2=$billing_less_than_2+$billing_stats->less_than_2;
            $billing_less_than_3=$billing_less_than_3+$billing_stats->less_than_3;
            $billing_less_than_7=$billing_less_than_7+$billing_stats->less_than_7;
            //$billing_less_than_15=$billing_less_than_15+$billing_stats->less_than_15;
        
        }
        $weight_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'weight');
        
        $weight_less_than_1=0;
        $weight_less_than_2=0;
        $weight_less_than_3=0;
        $weight_less_than_7=0;
        $weight_less_than_15=0;
        foreach($weight_stats as $weight_stats)
        {
            $weight_less_than_1=$weight_less_than_1+$weight_stats->less_than_1;
            $weight_less_than_2=$weight_less_than_2+$weight_stats->less_than_2;
            $weight_less_than_3=$weight_less_than_3+$weight_stats->less_than_3;
            $weight_less_than_7=$weight_less_than_7+$weight_stats->less_than_7;
           // $weight_less_than_15=$weight_less_than_15+$weight_stats->less_than_15;
        
        }
        $tech_stats = $this->escalation_lib->shipemntEscalationStatsCal($start_date, $end_date,'tech');
        $tech_less_than_1=0;
        $tech_less_than_2=0;
        $tech_less_than_3=0;
        $tech_less_than_7=0;
        $tech_less_than_15=0;
        foreach($tech_stats as $tech_stats)
        {
            $tech_less_than_1=$tech_less_than_1+$tech_stats->less_than_1;
            $tech_less_than_2=$tech_less_than_2+$tech_stats->less_than_2;
            $tech_less_than_3=$tech_less_than_3+$tech_stats->less_than_3;
            $tech_less_than_7=$tech_less_than_7+$tech_stats->less_than_7;
           // $tech_less_than_15=$tech_less_than_15+$tech_stats->less_than_15;
        
        }
        
            $filename = 'escalation_tatbreached_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Escalation Type","24 Hrs","48 Hrs","72 Hrs","7 Days");
            fputcsv($file, $header);
    
                $row = array(
                    "Shipments",
                    $shipment_less_than_1,
                    $shipment_less_than_2,
                    $shipment_less_than_3,
                    $shipment_less_than_7
                    //$shipment_less_than_15
                );
                fputcsv($file, $row);
                $row = array(
                    "Pickup",
                    $pickup_less_than_1,
                    $pickup_less_than_2,
                    $pickup_less_than_3,
                    $pickup_less_than_7
                   // $pickup_less_than_15
                );                
                fputcsv($file, $row);

                $row = array(
                    "Remittance & Billing",
                    $billing_less_than_1,
                    $billing_less_than_2,
                    $billing_less_than_3,
                    $billing_less_than_7
                    //$billing_less_than_15
                );                
                fputcsv($file, $row);
                $row = array(
                    "Weight",
                    $weight_less_than_1,
                    $weight_less_than_2,
                    $weight_less_than_3,
                    $weight_less_than_7
                    //$weight_less_than_15
                );                
                fputcsv($file, $row);
                $row = array(
                    "Tech",
                    $tech_less_than_1,
                    $tech_less_than_2,
                    $tech_less_than_3,
                    $tech_less_than_7
                    //$tech_less_than_15
                );                
                fputcsv($file, $row);
            fclose($file);
            exit;

    }

    public function export_userwise()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $start_date = strtotime('today midnight');
        $end_date = time();

        if (!empty($filter['start_date'])) {
            $start_date = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $start_date);
        }

        if (!empty($filter['end_date'])) {
            $end_date  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $end_date);
        }
        $userwisedata = $this->escalation_lib->exportUserWiseEscalation($start_date, $end_date);
       
       
        $export = new Export_db();
        $export->query($userwisedata);

       
            $filename = 'escalation_userwise_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
           
            $header1 = array("Agent Name","Total Tickets","Open Tickets","Closed Tickets","Pending From Sellers","Seller Replied");
            fputcsv($file, $header1);
            while ($escl_userwise = $export->next()) {
    
                $row = array(
                    $escl_userwise->fname."  ".$escl_userwise->lname,
                    $escl_userwise->total_p1+$escl_userwise->total_p2+$escl_userwise->total_p3,
                    $escl_userwise->total_open_p1+$escl_userwise->total_open_p2+$escl_userwise->total_open_p3,
                    $escl_userwise->total_closed_p1+$escl_userwise->total_closed_p2+$escl_userwise->total_closed_p3,
                    $escl_userwise->total_pending_p1+$escl_userwise->total_pending_p2+$escl_userwise->total_pending_p3,
                    $escl_userwise->total_replied_p1+$escl_userwise->total_replied_p2+$escl_userwise->total_replied_p3
                    
                );
                fputcsv($file, $row);
            }
                
            fclose($file);
            exit;

    }

    function other_issues($page = 1)
    {
        $this->load->library('admin/escalations/other_esc_lib');
        $esc = new Other_esc_lib();
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $this->load->library('courier_lib');


        $filter = $this->input->get('filter');


        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);


        $esc->setEscTypeFilter($this->page_type);

        $this->data['type'] = $this->page_type;

        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }


        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }


        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }

        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }

        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }


        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }


        if (!empty($filter['issue'])) {
            $esc->setEscSubTypeFilter($filter['issue']);
        }

        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }


        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }

        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }
        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }

        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }

        $total_row = $esc->countEscalations();

        $config = array(
            'base_url' => base_url('admin/escalations/v/' . $this->page_type),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;

        $esc->setLimit($limit);
        $esc->setOffset($offset);


        $escalations = $esc->getEscalations();
      //  pr($escalations);die;

        $status_order_count = array();
        $status_orders = $esc->countStatusGrouped();

        $action_required_count = $esc->countSellerReplied();


        $this->data['action_required_count'] = $action_required_count;

        $this->data['count_transfer'] = $esc->count_tranfer();

        $count_reopened = $esc->countReopened();
        $this->data['count_reopened'] = $count_reopened;

        if (!empty($status_orders)) {
            foreach ($status_orders as $s_o) {
                $status_order_count[$s_o->escalation_status] = $s_o->total;
            }
        }
        // pr($status_order_count, true);
        $status_order_count = (object) $status_order_count;

        $this->data['count_by_status'] = $status_order_count;


        $this->load->library('admin/user_lib');
        $seller_details = $this->fba_user_lib->getUserList();
        $this->data['users'] = $seller_details;

        $this->data['escalations'] = $escalations;
       

        $this->data['filter'] = $filter;

        $admin_users = $this->fba_user_lib->getAdminUsers();
        // pr($admin_users);die;
        $this->data['admin_users'] = $admin_users;

        $selleid = '';
       if (!empty($filter['seller_id'])) {
           if ($filter['seller_id'] != '') {

               $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
           }
       }

       $this->data['seller_namee'] = $selleid;

        return $this->load->view('admin/escalation/pages/others', $this->data, true);
    }


    function exportOthers($type = false)
    {
        if (!$type)
            return false;

        $this->load->library('admin/escalations/other_esc_lib');

        $esc = new Other_esc_lib();

        $this->page_type = $type;

        $filter = $this->input->get('filter');

        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);


        $esc->setEscTypeFilter($this->page_type);


        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }


        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }

        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }

        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }

        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }


        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }


        if (!empty($filter['issue'])) {
            $esc->setEscSubTypeFilter($filter['issue']);
        }

        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }


        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }

        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }
        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }
        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }

        $query = $esc->getCsvEscalations();
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'Others_Escalation_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Escalation ID", "Escalation Date", "Modified Date","Closed Date", "Escalation Status","Seller Id", "Seller Name", "Company Name", "Escalation subject", "Support Category");
        for ($i = 1; $i <= 5; $i++) {
            $header[] = "Remark {$i} By";
            $header[] = "Remark {$i} Date";
            $header[] = "Remark {$i} Comments";
            $header[] = "Remark {$i} Attachments";
        }

        fputcsv($file, $header);
        while ($escl = $export->next()) {
            $row = array(
                $escl->escalation_id,
                date('M d, Y H:i', $escl->escalation_date),
                ($escl->modified_date == '0') ? '' : date('m/d/Y h:i', $escl->modified_date),
                ($escl->close_date == '0') ? '' : date('m/d/Y h:i', $escl->close_date),
                ucwords($esc->mergeEscStatus($escl->escalation_status, $escl->last_action_by)),
                $escl->user_id,
                ucwords($escl->user_fname . ' ' . $escl->user_lname),
                ucwords($escl->user_company),
                ucwords($escl->subject),
                ucwords($escl->support_category),
            );
            $remarks = $this->addRemarksToCSV($escl->remarks);
            if (!empty($remarks))
                foreach ($remarks as $remark) {
                    $row[] = ucwords($remark['action_by']);
                    $row[] = date('Y-m-d', (int)$remark['created']);
                    $row[] = $remark['remarks'];
                    $row[] = $this->create_url($remark['attachments']);
                }

            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function dash()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'esc_id',
                'label' => 'Escalation ID',
                'rules' => 'trim|required|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $esc_id = $this->input->post('esc_id');

            $escalation = $this->escalation_lib->getByID($esc_id);
            if (!empty($escalation)) {
                $url = '';
                switch ($escalation->type) {
                    case 'pickup':
                        $url = 'pickups';
                        break;
                    case 'shipment':
                        $url = 'shipments';
                        break;
                    case 'tech':
                        $url = 'tech';
                        break;
                    case 'billing':
                        $url = 'billing';
                        break;
                    case 'weight':
                        $url = 'weight';
                        break;
                    case 'callback':
                        $url = 'callback';
                        break;
                    default:
                        $url = 'pickups';
                }
                $url = 'admin/escalations/v/' . $url;
                $filters = array(
                    'filter' => array(
                        'escalation_id' => $escalation->id,
                        'start_date' => '2019-10-01',
                        'end_date' => date('Y-m-d'),
                        //'status' => $escalation->escalation_status
                    )
                );
                redirect(base_url($url) . '?' . http_build_query($filters));
            } else {
                $this->data['error'] = 'No records found';
            }
        } else {
            $this->data['error'] = strip_tags(validation_errors());
        }


        return $this->load->view('admin/escalation/pages/dash', $this->data, true);
    }

    function add_remarks()
    {
        $this->load->library('s3');
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_ids',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required|min_length[10]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $config1 = array();
            $config1['upload_path'] = 'assets/escalations/';
            $config1['allowed_types'] = '*';
            $config1['max_size'] = 5000;
            $config1['encrypt_name'] = TRUE;

            $this->load->library('upload', $config1);

            $filesCount =  (!empty($_FILES['importFile'])) ? count($_FILES['importFile']['name']) : 0;

            $uploadData = array();
            $upload_folder = "escalations";

            for ($i = 0; $i < $filesCount; $i++) {
                if (!empty($_FILES['importFile']['name'][$i])) {
                    $extension = explode(".", $_FILES['importFile']['name'][$i]);
                    $new_name = time() . rand(100, 999) . '.' . end($extension);

                    $config['file_name'] = $new_name;

                    $fileTempName = $_FILES['importFile']['tmp_name'][$i];
                    $image_name = $new_name;

                    $file_name = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);

                    if ($file_name) {
                        $uploadData[] = $file_name;
                    } else {
                        $this->data['json'] = array('error' => "Unable to upload file");
                        $this->layout(false, 'json');
                        return;
                    }
                }
            }

            $esc_ids = $this->input->post('escalation_ids');
            $status = $this->input->post('status');
            $remarks = $this->input->post('remarks');
            $close_date ="";
            $esc_ids = explode(',', $esc_ids);
            if($status == "closed")
            {
                foreach ($esc_ids as $pickup_id)
                {
                    //update action
                    $update = array(
                        'remarks' => $remarks,
                        'action_by' => 'Xpressbees',
                        'status' => $status,
                        'attachments' => implode(',', $uploadData),
                        'action_user_id' => $this->user->user_id,
                        'close_date' =>time(),
                    );
                    $this->escalation_lib->submit_action($pickup_id, $update);
                    $this->data['json'] = array('success' => 'done');
                }
            }
            else
            {
                foreach ($esc_ids as $pickup_id)
                {
                    $update = array(
                        'remarks' => $remarks,
                        'action_by' => 'Xpressbees',
                        'status' => $status,
                        'attachments' => implode(',', $uploadData),
                        'action_user_id' => $this->user->user_id,
                    );
                    $this->escalation_lib->submit_action($pickup_id, $update);
                    $this->data['json'] = array('success' => 'done');
                }
                
            }
             
        }
        else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }


    public function change_department()
    {

        switch ($this->input->post('type')) {



            case 'shipment':
                $inner_content = $this->department_transfer_With_awbnumber($this->input->post());
                break;
            case 'pickup':
                $inner_content = $this->pickup_department_transfer($this->input->post());
                break;

            default:
        }
    }

    public function department_transfer_With_awbnumber($data = 'false')
    {



        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_ids',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'awb_numbers',
                'label' => 'Awb Numbers',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'issue',
                'label' => 'Select Issue',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'type',
                'label' => 'Department Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required'
            ),

        );
        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {

            $esc_ids = $this->input->post('escalation_ids');
            $type = $this->input->post('type');
            $issue = $this->input->post('issue');
            $awb_numbers = $this->input->post('awb_numbers');
            $remarks = $this->input->post('remarks');




            $awb_numbers = explode(',', $awb_numbers);

            if (empty($esc_ids) && count($esc_ids) > 1 && count($awb_numbers) == '0') {


                $this->data['json'] = array('error' => 'Something wrong please select escaltion id are put Awb  numbers ');

                exit;
            }



            for ($i = 0; $i < count($awb_numbers); $i++) {

                // update action
                $update = array(
                    'esc_ids' => $esc_ids,
                    'type' => $type,
                    'sub_type' => $issue,
                    'awb_numbers' => $awb_numbers[$i] ? $awb_numbers[$i] : '',
                    'remarks' => $remarks,
                    'user_id' => $this->user->user_id,
                    'escalation_status' => 'closed',

                );

                $this->load->library('shipping_lib');
                $shipments = $this->shipping_lib->getByAWBsMultipleWithUserID($this->user->user_id, $update['awb_numbers']);
                if (!empty($shipments)) {
                    $checkdata =   $this->escalation_lib->change_department_with_awbnumber($update['esc_ids'], $update);
                    if ($checkdata == 'false') {
                        $this->data['json'] = array('error' => 'Awb number is already forwarded to the department');
                    } else {
                        $this->data['json'] = array('success' => 'Department forwarded is successfull');
                    }
                } else {
                    $this->data['json'] = array('error' => 'Awb number is not valid');
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }




    public function pickup_department_transfer($data = false)
    {


        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_ids',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'type',
                'label' => 'Department Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'manifest_id',
                'label' => 'Manifest ID',
                'rules' => 'trim|required'
            ),

        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $esc_ids = $this->input->post('escalation_ids');
            $type = $this->input->post('type');
            $manifest_id = $this->input->post('manifest_id');
            $user_id = $this->user->user_id;


            $escid = array(
                "esc_id" => $esc_ids
            );

            if (empty($esc_ids) || count($escid) > 1) {


                $this->data['json'] = array('error' => 'Something wrong please select escaltion id are put Awb  numbers ');

                exit;
            }

            $manifest_id = explode(',', $manifest_id);

            foreach ($manifest_id as $pickup_id) {
                $update = array(
                    'esc_ids' => $esc_ids,
                    'type' => $type,
                    'user_id' => $this->user->user_id,
                    'manifest_id' => $pickup_id,
                    'escalation_status' => 'closed',
                    'awb_numbers' => '',

                );


                $this->escalation_lib->pickup_tranfer($esc_ids, $update);
            }
            $this->data['json'] = array('success' => 'Department forwarded is successfull');
            $this->layout(false, 'json');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
        }
    }

    function change_issue_type()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_ids',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'type',
                'label' => 'Issue Type',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $esc_ids = $this->input->post('escalation_ids');
            $issue = $this->input->post('type');

            $esc_ids = explode(',', $esc_ids);
            foreach ($esc_ids as $esc_id) {
                //update action
                $update = array(
                    'sub_type' => strtolower($issue),
                );

                $this->escalation_lib->update($esc_id, $update);
                $this->data['json'] = array('success' => 'done');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function set_priority()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'id',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'priority',
                'label' => 'Priority',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $esc_id = $this->input->post('id');
            $priority = $this->input->post('priority');

            //update action
            $update = array(
                'priority' => strtolower($priority),
            );

            $this->escalation_lib->update($esc_id, $update);
            $this->data['json'] = array('success' => 'done');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function view($id = false)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'No records found');
            redirect('admin/escalations');
        }
    }

    function pickups($page = 1)
    {

        $this->load->library('admin/escalations/pickup_esc_lib');
        $esc = new Pickup_esc_lib();
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();
        $this->data['couriers'] = $couriers;

        $filter = $this->input->get('filter');

        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);


        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }


        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }

        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }

        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }


        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }


        if (!empty($filter['pickup_number'])) {
            $esc->setMultiPikcupNumberFilter(array_map('trim', explode(',', $filter['pickup_number'])));
        }

        if (!empty($filter['courier_id'])) {
            $esc->setCourierFilter($filter['courier_id']);
        }

        if (!empty($filter['courier_ids'])) {
            $esc->setMultiCourierFilter($filter['courier_ids']);
        }

        if (!empty($filter['pickup_done'])) {
            $esc->setPickupDoneFilter($filter['pickup_done']);
        }

        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }

        if (!empty($filter['raised_by'])) {
            $esc->setRaisedByFilter($filter['raised_by']);
        }

        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }

        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }

        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }

        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }

        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }
        $total_row = $esc->countEscalations();
        $config = array(
            'base_url' => base_url('admin/escalations/v/pickups'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $esc->setLimit($limit);
        $esc->setOffset($offset);
        $pickups = $esc->getEscalations();
        $status_order_count = array();
        $status_orders = $esc->countStatusGrouped();
        if (!empty($status_orders)) {
            foreach ($status_orders as $s_o) {
                $status_order_count[$s_o->escalation_status] = $s_o->total;
            }
        }

        $action_required_count = $esc->countSellerReplied();
        $this->data['action_required_count'] = $action_required_count;

        $count_reopened = $esc->countReopened();
        $this->data['count_reopened'] = $count_reopened;

        // /pr($status_order_count, true);
        $status_order_count = (object) $status_order_count;
        $this->data['count_by_status'] = $status_order_count;

        $count_by_courier = $esc->countByCourier();

        $this->data['count_by_courier'] = $count_by_courier;
        $this->load->library('admin/user_lib');
          $seller_details = $this->fba_user_lib->getUserList();
           $this->data['users'] = $seller_details;
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }

        $this->data['seller_namee'] = $selleid;

        $this->data['pickups'] = $pickups;


        $admin_users = $this->fba_user_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;

        $this->data['filter'] = $filter;
        return $this->load->view('admin/escalation/pages/pickups', $this->data, true);
    }


    function shipments($page = 1)
    {
        $this->load->library('admin/escalations/shipment_esc_lib');

        $esc = new Shipment_esc_lib();

        $per_page = $this->input->get('perPage');

        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();
        $this->data['couriers'] = $couriers;
        $filter = $this->input->get('filter');
        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);
        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }

        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }

        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }

        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }

        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }

        if (!empty($filter['awb_number'])) {
            $esc->setMultiAwbFilter(array_map('trim', explode(',', $filter['awb_number'])));
        }

        if (!empty($filter['ship_status'])) {
            $esc->setShipStatusFilter($filter['ship_status']);
        }

        if (!empty($filter['raised_by'])) {
            $esc->setRaisedByFilter($filter['raised_by']);
        }

        if (!empty($filter['courier_id'])) {
            $esc->setCourierFilter($filter['courier_id']);
        }

        if (!empty($filter['courier_ids'])) {
            $esc->setMultiCourierFilter($filter['courier_ids']);
        }


        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }

        if (!empty($filter['issue'])) {
            $esc->setEscSubTypeFilter($filter['issue']);
        }
        if (!empty($filter['priority'])) {
            $esc->setPriorityFilter($filter['priority']);
        }

        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }


        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }

        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }

        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }

        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }

        $total_row = $esc->countEscalations();
        $config = array(
            'base_url' => base_url('admin/escalations/v/shipments'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $esc->setLimit($limit);
        $esc->setOffset($offset);
        $shipments = $esc->getEscalations();
        //echo $this->db->last_query();die();


        $status_order_count = array();
        $status_orders = $esc->countStatusGrouped();

        $action_required_count = $esc->countSellerReplied();


        $this->data['action_required_count'] = $action_required_count;

        $count_reopened = $esc->countReopened();
        $this->data['count_reopened'] = $count_reopened;

        if (!empty($status_orders)) {
            foreach ($status_orders as $s_o) {
                $status_order_count[$s_o->escalation_status] = $s_o->total;
            }
        }
        // /pr($status_order_count, true);
        $status_order_count = (object) $status_order_count;
        $this->data['count_by_status'] = $status_order_count;

        $count_by_courier = $esc->countByCourier();

        $this->data['count_by_courier'] = $count_by_courier;

        $this->load->library('admin/user_lib');
          $seller_details = $this->fba_user_lib->getUserList();
          $this->data['users'] = $seller_details;
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }

        $this->data['seller_namee'] = $selleid;

        $this->data['shipments'] = $shipments;

        $admin_users = $this->fba_user_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;

        $this->data['filter'] = $filter;
        return $this->load->view('admin/escalation/pages/shipments', $this->data, true);
    }

    function weight($page = 1)
    {
        $this->load->library('admin/escalations/weight_esc_lib');

        $esc = new Weight_esc_lib();


        $per_page = $this->input->get('perPage');

        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();

        $this->data['couriers'] = $couriers;

        $filter = $this->input->get('filter');
        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);



        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }


        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }

        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }


        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }


        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }

        if (!empty($filter['awb_number'])) {
            $esc->setMultiAwbFilter(array_map('trim', explode(',', $filter['awb_number'])));
        }

        if (!empty($filter['ship_status'])) {
            $esc->setShipStatusFilter($filter['ship_status']);
        }


        if (!empty($filter['raised_by'])) {
            $esc->setRaisedByFilter($filter['raised_by']);
        }


        if (!empty($filter['courier_id'])) {
            $esc->setCourierFilter($filter['courier_id']);
        }

        if (!empty($filter['courier_ids'])) {
            $esc->setMultiCourierFilter($filter['courier_ids']);
        }


        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }


        if (!empty($filter['issue'])) {
            $esc->setEscSubTypeFilter($filter['issue']);
        }


        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }
        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }


        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }


        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }
        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }

        $total_row = $esc->countEscalations();
        $config = array(
            'base_url' => base_url('admin/escalations/v/weight'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;

        $esc->setLimit($limit);
        $esc->setOffset($offset);

        $shipments = $esc->getEscalations();

        $status_order_count = array();
        $status_orders = $esc->countStatusGrouped();

        $action_required_count = $esc->countSellerReplied();


        $this->data['action_required_count'] = $action_required_count;

        $count_reopened = $esc->countReopened();
        $this->data['count_reopened'] = $count_reopened;

        if (!empty($status_orders)) {
            foreach ($status_orders as $s_o) {
                $status_order_count[$s_o->escalation_status] = $s_o->total;
            }
        }
        // /pr($status_order_count, true);
        $status_order_count = (object) $status_order_count;
        $this->data['count_by_status'] = $status_order_count;

        $count_by_courier = $esc->countByCourier();

        $this->data['count_by_courier'] = $count_by_courier;

        $this->load->library('admin/user_lib');
        $seller_details = $this->fba_user_lib->getUserList();
        $this->data['users'] = $seller_details;

       $selleid = '';
       if (!empty($filter['seller_id'])) {
           if ($filter['seller_id'] != '') {

               $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
           }
       }

       $this->data['seller_namee'] = $selleid;

        $this->data['shipments'] = $shipments;

        $admin_users = $this->fba_user_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;
        // pr($admin_users);die;
        $this->data['filter'] = $filter;
        return $this->load->view('admin/escalation/pages/weight', $this->data, true);
    }


    function exportWeight()
    {

        $this->load->library('admin/escalations/weight_esc_lib');

        $esc = new Weight_esc_lib();

        $filter = $this->input->get('filter');

        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);



        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }


        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }

        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }


        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }


        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }

        if (!empty($filter['awb_number'])) {
            $esc->setMultiAwbFilter(array_map('trim', explode(',', $filter['awb_number'])));
        }

        if (!empty($filter['ship_status'])) {
            $esc->setShipStatusFilter($filter['ship_status']);
        }


        if (!empty($filter['raised_by'])) {
            $esc->setRaisedByFilter($filter['raised_by']);
        }


        if (!empty($filter['courier_id'])) {
            $esc->setCourierFilter($filter['courier_id']);
        }

        if (!empty($filter['courier_ids'])) {
            $esc->setMultiCourierFilter($filter['courier_ids']);
        }


        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }


        if (!empty($filter['issue'])) {
            $esc->setEscSubTypeFilter($filter['issue']);
        }


        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }


        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }
        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }

        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }
        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }
        $query = $esc->getCsvEscalations();
        //pr($query,true);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query('SET SESSION group_concat_max_len = 555555');
        $export->query($query);
        // pr($export->next()); die;
        $filename = 'Weight_Escalation_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Escalation ID","Escalation Date", "Modified Date","Closed Date", "Escalation Status","Escalation Priority", "Raised By", "Seller Id", "Seller Name", "Company Name", "Order ID", "Product Name", "Quantity", "Order Amount", "Product SKU", "Shipment Date", "Weight Applied Date", "Seller Entered Weight", "Seller Charged Weight", "Seller Product LHB", "Courier Billed Weight", "Courier Actual Weight", "Courier Vol Weight", "Courier Product LHB", "Courier Charge Applied", "Shipment Mode", "Courier Extra Charges", "Courier Name", "AWB Number", "Subject", "Support Category");
        for ($i = 1; $i <= 5; $i++) {
            $header[] = "Remark {$i} By";
            $header[] = "Remark {$i} Date";
            $header[] = "Remark {$i} Comments";
            $header[] = "Remark {$i} Attachments";
        }
        fputcsv($file, $header);
        while ($wegt = $export->next()) {
            $Sellerdimension = '';
            if (empty($wegt->package_length))
                $Sellerdimension .= "0x";
            else
                $Sellerdimension .= $wegt->package_length . "x";

            if (empty($wegt->package_height))
                $Sellerdimension .= "0x";
            else
                $Sellerdimension .= $wegt->package_height . "x";

            if (empty($wegt->package_breadth))
                $Sellerdimension .= "0";
            else
                $Sellerdimension .= $wegt->package_breadth;

            $courierdimension = '';
            if (empty($wegt->courier_length))
                $courierdimension .= "0x";
            else
                $courierdimension .= $wegt->courier_length . "x";

            if (empty($wegt->courier_height))
                $courierdimension .= "0x";
            else
                $courierdimension .= $wegt->courier_height . "x";

            if (empty($wegt->courier_breadth))
                $courierdimension .= "0";
            else
                $courierdimension .= $wegt->courier_breadth;

            if ($wegt->pending_weight_charges > 0)  // add NTS
                $extra_weight_charges = round($wegt->pending_weight_charges, 2);
            else
                $extra_weight_charges = round($wegt->extra_weight_charges, 2);

            $row = array(
                $wegt->escalation_id,
                date('Y-m-d H:i', $wegt->escalation_date),
                ($wegt->modified_date == '0') ? '' : date('m/d/Y h:i', $wegt->modified_date),
                ($wegt->close_date == '0') ? '' : date('m/d/Y h:i', $wegt->close_date),
                ucwords($esc->mergeEscStatus($wegt->escalation_status, $wegt->last_action_by)),
                ucwords($wegt->escalation_priority),
                ucwords($wegt->created_by),
                $wegt->user_id,
                ucwords($wegt->user_fname . ' ' . $wegt->user_lname),
                ucwords($wegt->user_company),
                $wegt->order_id,
                $wegt->products,
                $wegt->products_qty,
                $wegt->order_amount,
                $wegt->products_sku,
                ($wegt->shipment_date == "") ? " " : date('Y-m-d', $wegt->shipment_date),
                ($wegt->weight_applied_date == "") ? " " : date('Y-m-d', $wegt->weight_applied_date),
                ($wegt->package_weight == "") ? "" : $wegt->package_weight . "" . "g",
                ($wegt->calculated_weight == "") ? "" : $wegt->calculated_weight . "" . "g",
                $Sellerdimension,
                ($wegt->courier_billed_weight == "") ? "" : $wegt->courier_billed_weight . "" . "g",
                ($wegt->courier_actual_weight == "") ? "" : $wegt->courier_actual_weight . "" . "g",
                ($wegt->courier_volumetric_weight == "") ? "" : $wegt->courier_volumetric_weight . "" . "g",
                $courierdimension,
                ($wegt->pending_weight_charges > 0) ? 'No' : 'Yes',
                ($wegt->ship_status == 'rto') ? 'RTO' : 'FORWARD',
                $extra_weight_charges,
                $wegt->courier_name,
                $wegt->awb_number,
                $wegt->subject,
                ucfirst($wegt->support_category)

            );
            $remarks = $this->addRemarksToCSV($wegt->remarks);
            if (!empty($remarks))
                foreach ($remarks as $remark) {
                    $row[] = ucwords($remark['action_by']);
                    $row[] = date('Y-m-d', (int)$remark['created']);
                    $row[] = $remark['remarks'];
                    $row[] = $this->create_url($remark['attachments']);
                }

            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function exportPickups()
    {
        $this->load->library('admin/escalations/pickup_esc_lib');
        $esc = new Pickup_esc_lib();
        $filter = $this->input->get('filter');
        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);
        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }
        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }
        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }
        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }
        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }
        if (!empty($filter['pickup_number'])) {
            $esc->setMultiPikcupNumberFilter(array_map('trim', explode(',', $filter['pickup_number'])));
        }
        if (!empty($filter['courier_id'])) {
            $esc->setCourierFilter($filter['courier_id']);
        }
        if (!empty($filter['courier_ids'])) {
            $esc->setMultiCourierFilter($filter['courier_ids']);
        }
        if (!empty($filter['pickup_done'])) {
            $esc->setPickupDoneFilter($filter['pickup_done']);
        }
        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }
        if (!empty($filter['raised_by'])) {
            $esc->setRaisedByFilter($filter['raised_by']);
        }
        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }
        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }
        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }
        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }
        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }
        $query = $esc->getCsvEscalations();
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);


        $filename = 'Pickup_Escalation_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Escalation ID", "Escalation Date", "Modified Date","Closed Date", "Raised By", "Escalation Status","Courier Name", "Pickup Date", "Pickup Id", "Seller Id", "Seller Name", "Company Name", "Company Email", "Company Phone", "Warehouse Name", "Contact Name", "Contact Number", "Seller Address", "City", "State", "Pincode", "Pickup Status", "AWB Number", "Remarks", "Support Category");
        fputcsv($file, $header);
        while ($pickup = $export->next()) {
            $row = array(
                $pickup->escalation_id,
                date('M d, Y H:i', $pickup->escalation_date),
                date('M d, Y H:i', $pickup->modified_date),
                date('M d, Y H:i', $pickup->close_date),
                ucwords($pickup->created_by),
                ucwords($pickup->escalation_status),
                ucwords($pickup->courier_name),
                date('M d, Y H:i', $pickup->created),
                $pickup->pickup_number,
                $pickup->user_id,
                ucwords($pickup->user_fname . ' ' . $pickup->user_lname),
                ucwords($pickup->user_company),
                ucwords($pickup->company_emails),
                ucwords($pickup->company_phone),
                ucwords($pickup->warehosuename),
                ucwords($pickup->contact_name),
                $pickup->warehouse_phone,
                ucwords($pickup->address_1 . ' ' . $pickup->address_2),
                $pickup->city,
                $pickup->state,
                $pickup->zip,
                ($pickup->pickup_done == '1') ? 'Yes' : 'No',
                $pickup->awb_number,
                $pickup->remarks,
                ucwords($pickup->support_category),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    private function addRemarksToCSV($grouped_remarks = array())
    {
        $remarks = array();
        if (!empty($grouped_remarks)) {
            $all_remarks =   explode("|||", $grouped_remarks);
            if (!empty($all_remarks)) {
                foreach ($all_remarks as $single_remark) {
                    $single_remark = explode('<->', $single_remark);
                    $remarks[] = array(
                        'action_by' => (!empty($single_remark[0])) ? $single_remark[0] : '',
                        'created' => (!empty($single_remark[1])) ? $single_remark[1] : '',
                        'remarks' => (!empty($single_remark[2])) ? $single_remark[2] : '',
                        'attachments' => (!empty($single_remark[3])) ? $single_remark[3] : '',
                    );
                }
                array_multisort(array_column($remarks, 'created'), SORT_DESC, $remarks);
            }
        }

        return $remarks;
    }


    function exportShipment()
    {

        $this->load->library('admin/escalations/shipment_esc_lib');

        $esc = new Shipment_esc_lib();

        $filter = $this->input->get('filter');
        $apply_filters = array();


        $start_time = strtotime("-30 days midnight");
        $end_time = strtotime("tomorrow midnight") - 1;
        $esc->setStartDateFilter($start_time);
        $esc->setEndDateFilter($end_time);


        if (!empty($filter['start_date'])) {
            $esc->setStartDateFilter(strtotime(trim($filter['start_date']) . ' 00:00:00'));
        } else {
            $filter['start_date'] = date('Y-m-d', $start_time);
        }
        if (!empty($filter['end_date'])) {
            $esc->setEndDateFilter(strtotime(trim($filter['end_date']) . ' 23:59:59'));
        } else {
            $filter['end_date'] = date('Y-m-d', $end_time);
        }

        if (!empty($filter['status'])) {
            $esc->setStatusFilter($filter['status']);
        }

        if (!empty($filter['status_in'])) {
            $esc->setMultiStatusFilter($filter['status_in']);
        }

        if (!empty($filter['status_not_in'])) {
            $esc->setMultiStatusNotInFilter($filter['status_not_in']);
        }

        if (!empty($filter['escalation_id'])) {
            $esc->setEscalationIDFilter(array_map('trim', explode(',', $filter['escalation_id'])));
        }

        if (!empty($filter['awb_number'])) {
            $esc->setMultiAwbFilter(array_map('trim', explode(',', $filter['awb_number'])));
        }

        if (!empty($filter['ship_status'])) {
            $esc->setShipStatusFilter($filter['ship_status']);
        }

        if (!empty($filter['raised_by'])) {
            $esc->setRaisedByFilter($filter['raised_by']);
        }

        if (!empty($filter['courier_id'])) {
            $esc->setCourierFilter($filter['courier_id']);
        }

        if (!empty($filter['courier_ids'])) {
            $esc->setMultiCourierFilter($filter['courier_ids']);
        }


        if (!empty($filter['seller_id'])) {
            $esc->setSellerFilter($filter['seller_id']);
        }

        if (!empty($filter['issue'])) {
            $esc->setEscSubTypeFilter($filter['issue']);
        }


        if (!empty($filter['manager_id'])) {
            $esc->setManagerFilter($filter['manager_id']);
        }

        if (!empty($filter['manager_id_in'])) {
            $esc->setMultiManagerFilter($filter['manager_id_in']);
        }

        if (!empty($filter['support_category'])) {
            $esc->setSupportCategoryFilter($filter['support_category']);
        }

        if (!empty($filter['seller_ids_in'])) {
            $esc->setMultiSellerFilter($filter['seller_ids_in']);
        }
        if (!empty($filter['users'])) {
            $esc->setSupport_user($filter['users']);
        }
        if (!empty($filter['priority'])) {
            $esc->setPriorityFilter($filter['priority']);
        }


        $query = $esc->getCsvEscalations();
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);


        $filename = 'Shipment_Escalation_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Escalation ID", "Escalation Date", "Modified Date", "Closed Date", "Raised By", "Escalation Status","Seller Id", "Seller Name", "Shipment Date", "Courier", "AWB Number", "Shipment Status", "Issue Type","Aging Day","TAT","Priority","Allocated By","Agent Name","Allocated Date","Pickup Date", "EDD", "Zone", "Reached At Destination Date", "Latest NDR Reason", "No.Of Delivery Attempts", "First Delivery Attempt Date", "Last Delivery Attempt Date", "RTO Initiated Date", "RTO Delivered Date", "Seller Address", "Seller Pincode", "Seller City", "Seller State", "Support Category");
        for ($i = 1; $i <= 5; $i++) {
            $header[] = "Remark {$i} By";
            $header[] = "Remark {$i} Date";
            $header[] = "Remark {$i} Comments";
            $header[] = "Remark {$i} Attachments";
        }
        fputcsv($file, $header);
        while ($shipment = $export->next())
        {
            if(!empty($shipment->agent_id))
            {
                $agent_name = $esc->getagentname($shipment->agent_id);
                $agent_full_name = $agent_name->agentfname.' '.$agent_name->agentlname;
            }
            else
            {
                $agent_full_name = "";  
            }
            if(!empty($shipment->allocated_by))
            {
                $allocated_by = $esc->getallocatecname($shipment->allocated_by);
                $allocated_by_name = $allocated_by->allocatefname.' '.$allocated_by->allocatelname;
            }
            else
            {
                $allocated_by_name = "";  
            }
            switch($shipment->issue)
            {
                case 'OTP request':  
                case 're-attempt':  
                case 'RTO instruction': 
                case 'self collect - branch address required': 
                case 'alternate contact / address': 
                case 'tech-error':  
                case 'hold shipment':
                case 'shipment status': 
                       $tat="24 Hrs"; 
                       break;                       

                case 'urgent delivery':
                case 'fake NDR': 
                case 'fake delivery updated':  
                case 'RTO undelivered' : 
                case 'wrong product received':
                     
                     $tat="48 Hrs"; 
                     break;
                
                case 'POD required':
                case 'forward stuck in transit':
                case 'RTO stuck in transit':
                
                    $tat="72 Hrs";
                    break;
               
                case 'claim status': 
                    $tat="7 Days";
                    break;  
                default:
                  $tat="No TAT";                 

            }
            $now = time(); 
            $created_date = $shipment->escalation_date;
            $datediff = abs($now - $created_date);

            $years = floor($datediff / (365*60*60*24));

            $months = floor(($datediff - $years * 365*60*60*24)
            / (30*60*60*24));
            $noofday = floor(($datediff - $years * 365*60*60*24 -
            $months*30*60*60*24)/ (60*60*24));
            
           
            $row = array(
                $shipment->escalation_id,
                date('Y-m-d H:i', $shipment->escalation_date),
                date('Y-m-d H:i', $shipment->modified_date),
                date('Y-m-d H:i', $shipment->close_date),
                ucwords($shipment->created_by),
                ucwords($esc->mergeEscStatus($shipment->escalation_status, $shipment->last_action_by)),
                $shipment->user_id,
                ucwords($shipment->user_company . ' (' . $shipment->user_fname . ' ' . $shipment->user_lname . ')'),
                date('M d, Y', $shipment->shipment_date),
                ucwords($shipment->courier_name),
                ucwords($shipment->awb_number),
                ucwords($shipment->ship_status . (($shipment->ship_status == 'rto' && !empty($shipment->rto_status)) ? ' ' . ucwords($shipment->rto_status) : '')),
                ucwords($shipment->issue),
                $noofday."  Days",
                $tat,
                ucwords($shipment->escalation_priority),
                ucwords($allocated_by_name),
                ucwords($agent_full_name),
                ($shipment->allocated_date != 0) ? date('Y-m-d', $shipment->allocated_date) : "",
                ($shipment->pickup_date != 0) ? date("Y-m-d", $shipment->pickup_date) : "",
                ($shipment->edd != 0) ? date("Y-m-d", $shipment->edd) : '',
                ucwords($shipment->zone),
                ($shipment->reached_at_destination_date != 0) ? date("Y-m-d", $shipment->reached_at_destination_date) : '',
                ($shipment->last_ndr_reason != '0') ? $shipment->last_ndr_reason : '',
                $shipment->total_ofd_attempts,
                ($shipment->first_delivery_attempt_date != 0) ? date("Y-m-d", $shipment->first_delivery_attempt_date) : '',
                ($shipment->ofd_attempt_1_date == 0 && $shipment->ofd_attempt_2_date == 0 && $shipment->ofd_attempt_3_date == 0) ? '' : (date('Y-m-d', (max($shipment->ofd_attempt_1_date, $shipment->ofd_attempt_2_date, $shipment->ofd_attempt_3_date)))),
                ($shipment->rto_initiated_date != 0) ? date("Y-m-d", $shipment->rto_initiated_date) : '',
                ($shipment->rto_delivered_date != 0) ? date("Y-m-d", $shipment->rto_delivered_date) : '',
                ($shipment->seller_address != '') ? $shipment->seller_address : '',
                ($shipment->seller_pincode != '') ? $shipment->seller_pincode : '',
                ($shipment->seller_city != '') ? ucfirst($shipment->seller_city) : '',
                ($shipment->seller_state != '') ? ucfirst($shipment->seller_state) : '',
                ucfirst($shipment->support_category),
            );
            $actions = $this->escalation_lib->getEscalationAction($shipment->escalation_id);
            
            $remarks = $this->addRemarksToCSV($shipment->remarks);
            if (!empty($remarks))
                foreach ($remarks as $key=>$remark) {
                    if($actions[$key]->is_admin == 1){
                    $action='Xpressbees - '. ucwords($actions[$key]->fname . ' ' . $actions[$key]->lname); 
               
                         }else{
                    $action='Seller - '. ucwords($actions[$key]->fname . ' ' . $actions[$key]->lname);
                             }
                             $row[] = $action;
                  //  $row[] = ucwords($remark['action_by']);
                    $row[] = date('Y-m-d', (int)$remark['created']);
                    $row[] = $remark['remarks'];
                    $row[] = $this->create_url($remark['attachments']);
                }

            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function escalation_history($id = false)
    {
        if (empty($id)) {
            $this->data['error'] = 'Invalid Escalation ID';
            $this->layout('escalation/pages/actions', 'NONE');
            return;
        }

        $escalation = $this->escalation_lib->getByID($id);
        $actions = $this->escalation_lib->getEscalationAction($id);
        $this->data['actions'] = $actions;
        $this->data['escalation_id'] = $id;
        $this->data['escalation'] = $escalation;
        $this->layout('escalation/pages/actions', 'NONE');
        return;
    }

    function import_remarks($redirect = false)
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('admin/escalations/v/' . $redirect, true);
        }


        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->session->set_flashdata('error', 'Blank CSV File');
                redirect('admin/escalations/v/' . $redirect, true);
            }
            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_upload_data($row)) {
                    $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                    redirect('admin/escalations/v/' . $redirect, true);
                }
            }
            $status = '';
            foreach ($csvData as $row_key_2 => $row2)
            {
                $esclation_status = $row2['Escalation Status'];
                if($esclation_status == 'fu')
                {
                    $status = 'follow up';
                }
                elseif($esclation_status == 'sr')
                {
                    $status = 'seller replied';
                }
                elseif($esclation_status == 'ro')
                {
                    $status = 'reopened';
                }
                elseif($esclation_status == 'ec')
                {
                    $status = 'escalated to operation';
                }
                elseif($esclation_status == 'ass')
                {
                    $status = 'assigned';
                }
                elseif($esclation_status == 'eo')
                {
                    $status = 'escalated to operation';
                }
                elseif($esclation_status == 'pfs')
                {
                    $status = 'pending from seller';
                }
                elseif($esclation_status == 'closed')
                {
                    $status = 'closed';
                }
                elseif($esclation_status == 'cancelled')
                {
                    $status = 'cancelled';
                }
                elseif($esclation_status == 'deleted')
                {
                    $status = 'deleted';
                }
                else
                {
                    $status = '';
                }
                //update action
                $update = array(
                    'status' => $status,
                    'remarks' => $row2['Remarks'],
                    'action_by' => 'Xpressbees',
                );
                //pr($update);die;
                $this->escalation_lib->submit_action($row2['Escalation ID'], $update);
                $this->data['json'] = array('success' => 'done');
            }
            $this->session->set_flashdata('success', 'Remarks Added Successfull');
            redirect('admin/escalations/v/' . $redirect, true);
        }
    }

    private function validate_upload_data($data)
    {
        if (!empty($data['Seller Action']))
            $data['Seller Action'] = strtolower($data['Seller Action']);

        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Escalation ID',
                'label' => 'Escalation ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Escalation Status',
                'label' => 'Escalation Status',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required',
            ),

        );


        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }

    function file_check()
    {
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (isset($_FILES['importFile']['name']) && $_FILES['importFile']['name'] != "") {
            $mime = get_mime_by_extension($_FILES['importFile']['name']);
            $fileAr = explode('.', $_FILES['importFile']['name']);
            $ext = end($fileAr);
            if (($ext == 'csv') && in_array($mime, $allowed_mime_types)) {
                return true;
            } else {
                $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');
                return false;
            }
        } else {
            $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');
            return false;
        }
    }

    function create_url($links = '')
    {
        if ($links == '') {
            return;
        }

        $arrLink = explode(',', $links);
        foreach ($arrLink as $k => $link) {
            if (strpos($link, "amazonaws.com") !== false) {
                $arrLink[$k] = $link;
            } else {
                $arrLink[$k] = base_url("assets/escalations/" . $link);
            }
        }
        return implode(',', $arrLink);
    }

    function close_weight_dispute()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_ids',
                'label' => 'Escalation IDs',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'won_by',
                'label' => 'Dispute Won By',
                'rules' => 'trim|required|in_list[seller,courier]'
            ),
            array(
                'field' => 'final_weight',
                'label' => 'Final Weight',
                'rules' => 'trim|numeric|greater_than[0]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            //close weight dispute for escalation
            $esc_ids = $this->input->post('escalation_ids');
            $won_by = $this->input->post('won_by');
            $final_weight = $this->input->post('final_weight');


            $esc_ids = explode(',', $esc_ids);

            foreach ($esc_ids as $esc_id) {
                $this->escalation_lib->close_weight_dispute($esc_id, $won_by, $final_weight, $this->user->user_id);
            }
            $this->data['json'] = array('success' => 'Weight dispute closed successfully');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function import_awb_weight()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('admin/escalations/v/weight', true);
        }


        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->session->set_flashdata('error', 'Blank CSV File');
                redirect('admin/escalations/v/weight', true);
            }
            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_weight_upload_data($row)) {
                    $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                    redirect('admin/escalations/v/weight', true);
                }
            }

            $esc_not_found = array();

            foreach ($csvData as $row_key_2 => $row2) {

                //get esc id using awb number

                $esc_id = $this->escalation_lib->getWeightEscIDUsingAWBNumber($row2['AWB Number']);

                if (!$esc_id) {
                    $esc_not_found[] = $row2['AWB Number'];
                    continue;
                }

                $this->escalation_lib->close_weight_dispute($esc_id, $row2['Won By'], $row2['Approved Weight(gm)'], $this->user->user_id);
            }

            if (!empty($esc_not_found)) {
                $this->session->set_flashdata('error', 'Partial Submitted. No escalation found for AWB: ' . implode(', ', $esc_not_found));
            }

            $this->session->set_flashdata('success', 'Upload Successfull.');
            redirect('admin/escalations/v/weight', true);
        }
    }

    private function validate_weight_upload_data($data)
    {

        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'AWB Number',
                'label' => 'AWB Number',
                'rules' => 'trim|required|min_length[5]',
            ),
            array(
                'field' => 'Won By',
                'label' => 'Won By',
                'rules' => 'trim|required|in_list[courier,seller]',
            ),
            array(
                'field' => 'Approved Weight(gm)',
                'label' => 'Approved Weight(gm)',
                'rules' => 'trim|numeric|greater_than_equal_to[500]',
            ),

        );


        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }


    function allocate_agent()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_ids',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'agent_id',
                'label' => 'Agent Name',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $esc_ids = $this->input->post('escalation_ids');
            $agent_id = $this->input->post('agent_id');
            $allocated_by = $this->input->post('user_id');

            $esc_ids = explode(',', $esc_ids);
            foreach ($esc_ids as $esc_id) {
                //update action
                $update = array(
                    'allocated_by'=>$allocated_by,
                    'agent_id' => $agent_id,
                    'allocated_date' =>time(),
                );

                $this->escalation_lib->update($esc_id, $update);
                $this->data['json'] = array('success' => 'done');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

}
