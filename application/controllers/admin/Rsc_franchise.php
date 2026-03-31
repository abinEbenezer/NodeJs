<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rsc_franchise extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/franchies_lib_rsc');
       
    }

    function index()
    {
        if ($this->canAccess('franchies_rsc_dashboard'))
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

       
        $total_orders = $this->franchies_lib_rsc->countOrders($start_date, $end_date);


        $this->data['total_orders'] = $total_orders;

        $total_shipments = $this->franchies_lib_rsc->countShipments($start_date, $end_date);
        $this->data['total_shipments'] = $total_shipments;
        
        $new_users = $this->franchies_lib_rsc->countUsers($start_date, $end_date);
        $this->data['total_users'] = $new_users;

        $active_users = $this->franchies_lib_rsc->countactiveUsers($start_date, $end_date);
        $this->data['active_users'] = $active_users;

        $total_payments = $this->franchies_lib_rsc->countPayments($start_date, $end_date);
        $total_payments_revune = $this->franchies_lib_rsc->countrevenuePayments($start_date, $end_date);
       
        $this->data['total_payments'] = $total_payments + $total_payments_revune ;

        $seller_orders = $this->franchies_lib_rsc->sellerWiseOrdersCount($start_date, $end_date);
        $this->data['seller_orders'] = $seller_orders;
        //pr($this->data['seller_orders']);die;

        $seller_orders1 = $this->franchies_lib_rsc->sellerWiseOrdersCountb2b($start_date, $end_date);
        $this->data['seller_orders1'] = $seller_orders1;
        
    
        $seller_shipments = $this->franchies_lib_rsc->sellerWiseShipmentCount($start_date, $end_date);
        $this->data['seller_shipments'] = $seller_shipments;

        // $seller_shipmentsb2c = $this->franchies_lib_rsc->sellerWiseShipmentCountb2c($start_date, $end_date);
        // $this->data['seller_shipmentsb2c'] = $seller_shipmentsb2c;      

        // $seller_shipments1 = $this->franchies_lib_rsc->sellerWiseShipmentCountb2b($start_date, $end_date);
        // $this->data['seller_shipments1'] = $seller_shipments1;
        
      
        $seller_shipments12 = $this->franchies_lib_rsc->sellerWiseShipmentCountb2bremotw($start_date, $end_date);
        $this->data['seller_shipments12'] = $seller_shipments12;

      $courier_data = $this->franchies_lib_rsc->courier_wise_data($start_date, $end_date);
      $this->data['courier_data'] = $courier_data;


        $courier_status = $this->franchies_lib_rsc->courierWiseStatusDistribution($start_date, $end_date);
        $this->data['courier_status'] = $courier_status;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->list_couriers();
        $this->data['couriers'] = $couriers;
        $this->data['filter'] = $filter;
        $this->layout('analytics/rsc_franchise');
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
}
