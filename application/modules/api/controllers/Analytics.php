<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Analytics extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();
        $this->methods['index_get']['limit'] = 10;
        // $this->methods['create_post']['limit'] = 10;
        // $this->methods['autoship_order_post']['limit'] = 10;
        // $this->methods['cancel_post']['limit'] = 10;
        // $this->methods['ship_post']['limit'] = 10;

        if (!empty($this->_apiuser))
            $this->account_id = $this->_apiuser->user_id;
            $this->load->library('analytics_lib');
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
    //get all orders from the db. Default is 50
    function index_get()
    {   
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $start_date = strtotime("-30 days midnight");
        $end_date = time();

        if (!empty($this->input->get('start_date'))) {
            $start_date = strtotime(trim($this->input->get('start_date')) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $start_date);
        }

        if (!empty($this->input->get('end_date'))) {
            $end_date  = strtotime(trim($this->input->get('end_date')) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $end_date);
        }



        $stats = $this->analytics_lib->userShipmentStats($this->account_id, $start_date, $end_date);
        $response['stats'] = $stats;

        $top_destinations = $this->analytics_lib->topDestinations($this->account_id, $start_date, $end_date);
        $response['top_destinations'] = $top_destinations;

        $warehouse = $this->analytics_lib->getwarehousebyship($this->account_id, $start_date, $end_date);
        $response['warehouse'] = $warehouse;
        //pr($response['warehouse']);die;
        
        $ship_status = $this->analytics_lib->shipmentStatusDistribution($this->account_id, $start_date, $end_date);
        $response['ship_status'] = $ship_status;
        
        $productWiseStatus = $this->analytics_lib->productWiseStatusDistribution($this->account_id, $start_date, $end_date);
        $response['product_wise_status'] = $productWiseStatus;

        $number_of_weight_disputes = $this->analytics_lib->countShipmentsAppliedWeight($this->account_id);
        
        $response['total_weight_disputes'] = $number_of_weight_disputes;

        $this->load->library('courier_lib');

        $couriers = $this->courier_lib->showingToUsers();
        $response['couriers'] = $couriers;

        $this->load->library('shipping_lib');
        $wherehouse = $this->shipping_lib->getByOrderByWherehouse($this->account_id,$start_date, $end_date);
        $labels = $total = '';
        if(!empty($wherehouse)){
            foreach($wherehouse as $value){
                $labels .= $value->name.',';
                $total .= $value->total.',';
            }
        }
        $response['wherehouse_lables'] = rtrim($labels,',');
        $response['wherehouse_total'] = rtrim($total,',');

        //$response['filter'] = $filter;
        $this->response(['status'=>true, 'data'=>$response], 200);
        
    }

    
}
