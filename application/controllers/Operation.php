<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Operation extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('operation_lib');
    }

    function index()
    {
        $this->v();
    }

    function v($page = 'dashboard', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'dashboard':
                $inner_content = $this->dashboard();
                break;
            
            default:
                $inner_content = $this->dashboard();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('operation/view');
    }

    function dashboard()
    {
        $ndr_keys = array(
            'wrong_mobile' => 'Wrong Mobile',
            'reschedule' => 'Future Delivery',
            'wrong_address' => 'Wrong Address',
            'customer_cancelled' => 'Cancelled by Customer',
            'amount_not_ready' => 'Payment Not Ready',
            'unavailable' => 'Customer Not Available',
            'open_delivery' => 'Requested Open Delivery',
            'contact_courier' => 'Contact Courier',
            'others' => 'Others',
            'closed' => 'Premises Closed',
            'restricted' => 'Restricted Area',
            'need_details' => 'Incomplete Address',
            'oda' => 'ODA Location',
            'self_collect' => 'Self Collect',
            'wrong_pincode' => 'Wrong Pincode'
        );
        $records = $this->operation_lib->NDRByMessageGrouped($this->user->account_id);


        $this->load->library('ndr_lib');

        $ndrs = array();

        foreach ($records as $record) {
            $s = $this->ndr_lib->filterExceptionMessage($record->ndr_remarks);

            if ($s != '') {
                $ndrs[$s][] = $record;
            } else {
                $ndrs['others'][] = $record;
            }
        }

        $ndr_data = array();
        if (!empty($ndrs)) {
            foreach ($ndrs as $key => $single) {
                $total_count = array_sum(array_column($single, 'total_count'));
                $ndr_ids = implode(',', array_column($single, 'ndr_ids'));
                $ndr_data[] = array(
                    'ndr_remarks' => array_key_exists($key, $ndr_keys) ? $ndr_keys[$key] : $key,
                    'total_count' => $total_count,
                    'ndr_ids' => $ndr_ids
                );
            }
        }

        array_multisort(array_column($ndr_data, 'total_count'), SORT_DESC, $ndr_data);

        $this->data['ndr_data'] = $ndr_data;

        return $this->load->view('operation/dashboard', $this->data, true);
    }

    function stuck_shipments()
    {

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();

        $this->load->library('shipping_lib');
        //fetch shipments whihc are stuck at courier company from 3 days
        $records = $this->operation_lib->stuckedShipments($this->user->account_id);

        $this->data['stucks'] = $records;
        $this->data['couriers'] = $couriers;

        return $this->load->view('operation/stuck', $this->data, true);
    }
}
