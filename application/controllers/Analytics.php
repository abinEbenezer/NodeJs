<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analytics extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('analytics_lib');
        $this->load->library('user_lib');
    }

    function index()
    {
      
        if ($this->user->user_id != $this->user->account_id)
            $this->employee_dashboard();
        else
            $this->parent_dashboard();
    }

    function employee_dashboard()
    {
        $this->layout('dash/index');
    }

    function parent_dashboard()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

       $start_date = strtotime("-30 days midnight");
    //    $start_date = strtotime('today midnight');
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



        $stats = $this->analytics_lib->userShipmentStats($this->user->account_id, $start_date, $end_date);
        $this->data['stats'] = $stats;

        $top_destinations = $this->analytics_lib->topDestinations_statewise($this->user->account_id, $start_date, $end_date);
        $this->data['top_destinations'] = $top_destinations;

        $warehouse = $this->analytics_lib->getwarehousebyship($this->user->account_id, $start_date, $end_date);
        $this->data['warehouse'] = $warehouse;
        //pr($this->data['warehouse']);die;

        $ship_status = $this->analytics_lib->shipmentStatusDistribution($this->user->account_id, $start_date, $end_date);
        $this->data['ship_status'] = $ship_status;

        // $productWiseStatus = $this->analytics_lib->productWiseStatusDistribution($this->user->account_id, $start_date, $end_date);
        // $this->data['product_wise_status'] = $productWiseStatus;
        $customer_user = $this->analytics_lib->customerWiseStatus($this->user->account_id, $start_date, $end_date);
        $this->data['customer_user'] = $customer_user;
        // $number_of_weight_disputes = $this->analytics_lib->countShipmentsAppliedWeight($this->user->account_id);

        // $this->data['total_weight_disputes'] = $number_of_weight_disputes;

        $this->load->library('courier_lib');

        $couriers = $this->courier_lib->showingToUsers();
        $this->data['couriers'] = $couriers;

        $this->load->library('shipping_lib');
        $wherehouse = $this->shipping_lib->getByOrderByWherehouse_top5($this->user->account_id, $start_date, $end_date);
        $labels = $total = '';
        if (!empty($wherehouse)) {
            foreach ($wherehouse as $value) {
                $labels .= $value->name . ',';
                $total .= $value->total . ',';
            }
        }
        $get_everify = $this->analytics_lib->get_everifed($this->user->account_id);

        $this->data['verify'] = $get_everify;
        $this->data['wherehouse_lables'] = rtrim($labels, ',');
        $this->data['wherehouse_total'] = rtrim($total, ',');
        //  message show for invoice
        $this->load->library('wallet_lib');
        $this->data['dynamic_message'] = $this->wallet_lib->getMessageBillingBlockStatus();

        $this->data['filter'] = $filter;
        $this->layout('analytics/index');
    }


    function exportcsv()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $start_date = strtotime("-30 days midnight");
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


        $customer_user = $this->analytics_lib->customerWiseStatus($this->user->account_id, $start_date, $end_date);
         $filename = 'Customer_report_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Customer Name", "Total", "Booked", "Pending Pickup", "In Transit", "Out For Delivery", "Delivered", "Out for Delivery", "RTO");
        fputcsv($file, $header);
        foreach ($customer_user as $value) {
        $rto=round(($value->rto / $value->total) * 100);
        $rtod=$value->rto;

            $row = array(
                $value->cus_name .''. $value->cusl_name,
                $value->total,
                $value->booked,
                $value->pending_pickup,
                $value->in_transit,
                $value->out_for_delivery,
                $value->delivered,
                $value->exception,
                $rtod .'('.$rto.')',

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;


    }
}
