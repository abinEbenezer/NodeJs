<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analytics extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/analytics_lib');
        $this->load->library('admin/fba_user_lib');
    }

    function index()
    {
        if ($this->canAccess('dashboard'))
            $this->parent_dashboard();
        else
            $this->employee_dashboard();
    }

    function employee_dashboard()
    {
        $this->layout('dash/index');
    }

    function parent_dashboard()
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

        $total_orders = $this->analytics_lib->countOrders($start_date, $end_date);
        $this->data['total_orders'] = $total_orders;

        $total_shipments = $this->analytics_lib->countShipments($start_date, $end_date);
        $this->data['total_shipments'] = $total_shipments;

        $new_users = $this->analytics_lib->countUsers($start_date, $end_date);
        $this->data['total_users'] = $new_users;

        // $active_users = $this->analytics_lib->countactiveUsers($start_date, $end_date);
        // $this->data['active_users'] = $active_users;

        $active_usersekyc = $this->analytics_lib->countactiveUsersekyc($start_date, $end_date);
        $this->data['active_users_ekyc'] = $active_usersekyc;

        $total_payments = $this->analytics_lib->countPayments($start_date, $end_date);
        $this->data['total_payments'] = $total_payments;

        $seller_orders = $this->analytics_lib->sellerWiseOrdersCount($start_date, $end_date);
        $this->data['seller_orders'] = $seller_orders;

        $seller_shipments = $this->analytics_lib->sellerWiseShipmentCount($start_date, $end_date);
        $this->data['seller_shipments'] = $seller_shipments;

        $courier_status = $this->analytics_lib->courierWiseStatusDistribution($start_date, $end_date);
        $this->data['courier_status'] = $courier_status;

        $currentmonth_shipments = $this->analytics_lib->countcurrentmonthShipments(); 
        
        $first_day = strtotime('first day of this month midnight');
        $last_day = strtotime('last day of this month 23:59:59');
        $now = time();
        $now_diff = $now - $first_day;
        $hours_till_now = floor($now_diff / (60 * 60));
        $month_diff = $last_day - $first_day;
        $hours_till_month_end = ceil($month_diff / (60 * 60));
        $avg_shipments = round($currentmonth_shipments / $hours_till_now);
        $this->data['avg_shipments'] = $avg_shipments * 24;
        $projected_shipment =  $avg_shipments * $hours_till_month_end;
        $this->data['projected_shipment'] = $projected_shipment;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->list_couriers();
        $this->data['couriers'] = $couriers;
        $this->data['filter'] = $filter;
        $this->layout('analytics/index');
    }

    public function getUserAjax($status = false)
    {
        $search = $this->input->get('searchTerm');
        if (empty($search)) {
            $json = [];
        } else {
            $seller_details = $this->fba_user_lib->getSellerList($search, $status);
            if (!empty($seller_details)) {
                foreach ($seller_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' => $ul->id.' - '.$ul->user_fname . ' ' . $ul->user_lname . ' (' . $ul->company_name . ')'];
                }
            }
        }
        echo json_encode($json); exit();
    }

    public function exportOrder(){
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

            $orders = $this->analytics_lib->exportByOrder($start_date,$end_date,10000, 0, $apply_filters);    
            $filename = 'Order_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Seller Id","Seller","Company Phone","Orders","Not Shipped", "Booked", "Fulfilled");
            fputcsv($file, $header);
            foreach ($orders as $order) {
                $row = array(
                    $order->user_id,
                    $order->company_name,
                    $order->company_phone,
                    $order->total,
                    $order->new,
                    $order->booked,
                    $order->fulfilled,
                );                
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
    } 
    
    public function exportship(){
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

            $shipments = $this->analytics_lib->exportByshipment($start_date,$end_date,10000, 0, $apply_filters);    
            
            $filename = 'Shipment_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Seller Id","Seller","Company Phone","Total","Not Shipping", "Pending Pickup","In Transit","Delivered","Exception","RTO");
            fputcsv($file, $header);
            foreach ($shipments as $shipments) {
                $rto=round(($shipments->rto / $shipments->total) * 100);
                $rtod=$shipments->rto;
                $row = array(
                    $shipments->user_id,
                    $shipments->company_name,
                    $shipments->company_phone,
                    $shipments->total,
                    $shipments->booked,                   
                    $shipments->pending_pickup, 
                    $shipments->in_transit,                   
                    $shipments->delivered,
                    $shipments->exception,                   
                    $rtod .'('.$rto.'%)',                 
                );                
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
    } 

    public function exportCourier(){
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

            $couriers = $this->analytics_lib->exportBycourier($start_date,$end_date,10000, 0, $apply_filters);    
            $filename = 'Courier_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Courier", "Total","Not Shipping", "Pending Pickup","In Transit","Out of delivery","Delivered","Exception","RTO");
            fputcsv($file, $header);
            foreach ($couriers as $couriers) {
                $rto=round(($couriers->rto / $couriers->total) * 100);
                $rtod=$couriers->rto;
                $row = array(
                    $couriers->courier_name,
                    $couriers->total,
                    $couriers->booked,                   
                    $couriers->pending_pickup, 
                    $couriers->in_transit, 
                    $couriers->out_for_delivery,                  
                    $couriers->delivered,
                    $couriers->exception,                   
                    $rtod .'('.$rto.'%)',                  
                );                
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
    } 
        
}
