<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Users_dash extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/admin_dash_lib');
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

        $total_orders = $this->admin_dash_lib->countOrders($start_date, $end_date);

        
        $this->data['total_orders'] = $total_orders;

        $total_shipments = $this->admin_dash_lib->countShipments($start_date, $end_date);
        $this->data['total_shipments'] = $total_shipments;

        $new_users = $this->admin_dash_lib->countUsers($start_date, $end_date);
        $this->data['total_users'] = $new_users;

        $active_users = $this->admin_dash_lib->countactiveUsers($start_date, $end_date);
        $this->data['active_users'] = $active_users;

        $total_payments = $this->admin_dash_lib->countPayments($start_date, $end_date);
        $this->data['total_payments'] = $total_payments;

        $seller_orders = $this->admin_dash_lib->sellerWiseOrdersCount($start_date, $end_date);
        $this->data['seller_orders'] = $seller_orders;

        $seller_shipments = $this->admin_dash_lib->sellerWiseShipmentCount($start_date, $end_date);
        $this->data['seller_shipments'] = $seller_shipments;

        $courier_status = $this->admin_dash_lib->courierWiseStatusDistribution($start_date, $end_date);
        $this->data['courier_status'] = $courier_status;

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
            $seller_details = $this->user_lib->getSellerList($search, $status);
            if (!empty($seller_details)) {
                foreach ($seller_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' => $ul->id.' - '.$ul->user_fname . ' ' . $ul->user_lname . ' (' . $ul->company_name . ')'];
                }
            }
        }
        echo json_encode($json); exit();
    }
}

