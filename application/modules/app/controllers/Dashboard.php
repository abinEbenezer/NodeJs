<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Dashboard extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_app');

        $this->validateAPIToken();

    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }
    function index_get()
    {

     
        $input_data = $this->input->get();
        $start_date = strtotime("today");
        $end_date = time();
        if (!empty($input_data['start_date'])) {
            $start_date = strtotime(trim($input_data['start_date']) . ' 00:00:00');
        }
        if (!empty($input_data['end_date'])) {
            $end_date  = strtotime(trim($input_data['end_date']) . ' 23:59:59');
        }

        $status_orders = array();
        $return = array();
        $this->load->library('orders_lib');
        $status_order_count = $this->orders_lib->countByUserIDStatusGrouped($this->account_id, $start_date, $end_date);
     
        if(empty($status_order_count)){
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }
       $totalcount = 0; $totalrevenue = 0;
        if (!empty($status_order_count)){
            foreach ($status_order_count as $status_count) {
                $status_orders[strtolower($status_count->fulfillment_status)] = $status_count->total_count;
                $totalcount += $status_count->total_count;
                $totalrevenue += $status_count->order_amount;
            }
        }

        $return['total_order'] = $totalcount;
        $return['total_revenue'] = round($totalrevenue,0);
        $return['not_shipped'] = !empty($status_orders['new']) ? $status_orders['new'] : '0'; ;
        $return['booked'] = !empty($status_orders['booked']) ? $status_orders['booked'] : '0'; 
        $return['cancelled'] = !empty($status_orders['cancelled']) ? $status_orders['cancelled'] : '0';

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }

    function shipment_get()
    {

        $input_data = $this->input->get();

        $start_date = strtotime("-30 days midnight");
        $end_date = strtotime('now');

        if (!empty($input_data['start_date'])) {
            $start_date = strtotime(trim($input_data['start_date']) . ' 00:00:00');
        }
        if (!empty($input_data['end_date'])) {
            $end_date  = strtotime(trim($input_data['end_date']) . ' 23:59:59');
        }

        $return = array();
        $this->load->library('shipping_lib');
        $stats = $this->shipping_lib->userShipmentStats($this->account_id, $start_date, $end_date);

        if(empty($stats)){
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }

        $return['total_shipments'] = !empty($stats->total_shipments) ? $stats->total_shipments : '0';
        $return['delivered_shipments'] = !empty($stats->delivered) ? $stats->delivered : '0';
        $return['in_transit'] = !empty($stats->in_transit) ? $stats->in_transit : '0';
        $return['revenue'] = !empty($stats->revenue) ? round($stats->revenue,0) : '0';
        $return['rto'] = !empty($stats->rto) ? $stats->rto : '0';

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }
    function courier_get()
    {

        $input_data = $this->input->get();

        $start_date = strtotime("-30 days midnight");
        $end_date = strtotime('now');

        if (!empty($input_data['start_date'])) {
            $start_date = strtotime(trim($input_data['start_date']) . ' 00:00:00');
        }
        if (!empty($input_data['end_date'])) {
            $end_date  = strtotime(trim($input_data['end_date']) . ' 23:59:59');
        }
        $this->load->library('shipping_lib');
        $courier_status = $this->shipping_lib->courierWiseStatusDistribution($this->account_id, $start_date, $end_date);
         
        if(empty($courier_status)){
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();
        foreach ($couriers as $courier) {
            $courier_list[$courier->id] = $courier;
        }
        $courier_load_dataset = array();
        if (!empty($courier_status)) {
            foreach ($courier_status as $courier_load) {
                if (isset($courier_list[$courier_load->courier_id])) {
                    $courier_load_dataset[$courier_list[$courier_load->courier_id]->name] = $courier_load->total;
                }
            }
        }

        $this->response([
            'status' => true,
            'data' => $courier_load_dataset
        ], 200);
    }

    function order_get()
    {

        $input_data = $this->input->get();
        $start_date = strtotime("-30 days midnight");
        $end_date = strtotime('now');

        if (!empty($input_data['start_date'])) {
            $start_date = strtotime(trim($input_data['start_date']) . ' 00:00:00');
        }
        if (!empty($input_data['end_date'])) {
            $end_date  = strtotime(trim($input_data['end_date']) . ' 23:59:59');
        }

        $order_dataset = array();
        $this->load->library('orders_lib');
        $orders = $this->orders_lib->dashboardOrder($this->account_id, $start_date, $end_date);

        if(empty($orders)){
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }

        if (!empty($orders)) {
            foreach ($orders as $order) {
                $order_dataset[$order->date] = $order->total;
            }
        }
 
        $this->response([
            'status' => true,
            'data' => $order_dataset
        ], 200);
    }
}
