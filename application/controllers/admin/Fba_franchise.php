<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Fba_franchise extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/franchies_lib_fba');
       
    }

    function index()
    {
        $this->parent_dashboard();
        // if ($this->canAccess('fba_franchise_dashboard'))
        //     $this->parent_dashboard();
        // else
        //     $this->employee_dashboard();
    }

    function employee_dashboard()
    {
        $this->layout('dash/index');
    }

    function parent_dashboard()
    {
        //   error_reporting(0);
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
        $total_orders = $this->franchies_lib_fba->countOrders($start_date, $end_date);
        $this->data['total_orders'] = $total_orders;
        $total_shipments = $this->franchies_lib_fba->countShipments($start_date, $end_date);
        $this->data['total_shipments'] = $total_shipments;
        $new_users = $this->franchies_lib_fba->countUsers($start_date, $end_date);
        $this->data['total_users'] = $new_users;
        $active_users = $this->franchies_lib_fba->countactiveUsers($start_date, $end_date);
        $this->data['active_users'] = $active_users;
        $total_payments = $this->franchies_lib_fba->countPayments($start_date, $end_date);
        $total_payments_revune = $this->franchies_lib_fba->countrevenuePayments($start_date, $end_date);
        $this->data['total_payments'] = $total_payments + $total_payments_revune ;
        $currentmonth_shipments = $this->franchies_lib_fba->countcurrentmonthShipments();
        $t=date('d-m-Y');
        $days= date("d",strtotime($t));
        $lastdayofmonth= date('t');
        $avg_shipments = $currentmonth_shipments/$days;
        $this->data['avg_shipments'] = $avg_shipments;
        $projected_shipment =  $avg_shipments*$lastdayofmonth;
        $this->data['projected_shipment'] = $projected_shipment;
        $this->data['filter'] = $filter;
        $this->layout('analytics/fba_franchise');
    }

    public function getUserAjax($status = false)
    {
        $search = $this->input->get('searchTerm');
        if (empty($search)) {
            $json = [];
        } else {
            $seller_details = $this->user_lib->getSellerList($search, $status);
            if (!empty($seller_details)) {
                foreach ($seller_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' => $ul->id . ' - ' . $ul->user_fname . ' ' . $ul->user_lname . ' (' . $ul->company_name . ')'];
                }
            }
        }
        echo json_encode($json);
        exit();
    }

    function get_analytics($type = false)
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
        switch (strtolower($type)) {
            case 'order_b2c':
                $this->data['data'] = $this->franchies_lib_fba->sellerWiseOrdersCount($start_date, $end_date);
                break;
            case 'order_b2b':
                $this->data['data'] = $this->franchies_lib_fba->sellerWiseOrdersCountb2b($start_date, $end_date);
                break;
            case 'shipment_b2c':
                $this->data['data'] = $this->franchies_lib_fba->sellerWiseShipmentCount($start_date, $end_date);
                break;
            case 'shipment_b2b':
                $this->data['data'] = $this->franchies_lib_fba->sellerWiseShipmentCountb2b($start_date, $end_date);
                break;
            case 'courier_wise_load':
                $this->load->library('courier_lib');
                $couriers = $this->courier_lib->list_couriers();
                $this->data['couriers'] = $couriers;
                $this->data['data'] = $this->franchies_lib_fba->courier_wise_data($start_date, $end_date);
                break;
            case 'courier_wise_status':
                $this->load->library('courier_lib');
                $couriers = $this->courier_lib->list_couriers();
                $this->data['couriers'] = $couriers;
                $this->data['data'] = $this->franchies_lib_fba->courierWiseStatusDistribution($start_date, $end_date);
                break;
            default:
                return false;
            }
            $this->data['type'] = strtolower($type);
            $this->layout('analytics/analytics_list', 'NONE');
    }

}
