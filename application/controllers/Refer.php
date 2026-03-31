<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Refer extends User_controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('refer_lib');
        $this->userHasAccess('refers');
    }

    function index() {
        $this->load->library('user_lib');

        $user = $this->user_lib->getByID($this->user->account_id);

        if ($user->can_refer == '0') {
            $this->session->set_flashdata('error', 'No permission to access this page');
            redirect(base_url('dash'));
        }

        $date_range_get = $this->input->get('date_range');
        
        switch (strtolower($date_range_get)) {
            case 'today':
                $start_date = strtotime("today");
                $end_date = time();
                break;
            case 'yesterday':
                $start_date = strtotime("yesterday");
                $end_date = strtotime("yesterday 23:59:59");
                break;
            case 'last7':
                $start_date = strtotime("-7 days midnight");
                $end_date = strtotime('now');
                break;
            case 'last30':
                $start_date = strtotime("-30 days midnight");
                $end_date = strtotime('now');
                break;
            case 'this_month':
                $start_date = strtotime("first day of this month midnight");
                $end_date = strtotime('now');
                break;
            case 'last_month':
                $start_date = strtotime("first day of last month midnight");
                $end_date = strtotime("last day of last month 23:59:59");
                break;
            case 'lifetime':
                $start_date = strtotime("first day of oct 2019 midnight");
                $end_date = strtotime("now");
                break;
            default:
                $start_date = strtotime("-30 days midnight");
                $end_date = time();
        }

        $total_refers = $this->refer_lib->countTotalRefers($this->user->account_id, $start_date, $end_date);
        $this->data['total_refers'] = $total_refers;

        $shipment_stats = $this->refer_lib->countShipments($this->user->account_id, $start_date, $end_date);
        $this->data['shipment_stats'] = $shipment_stats;

        $seller_stats = $this->refer_lib->sellerWiseShipments($this->user->account_id, $start_date, $end_date);
        $this->data['seller_stats'] = $seller_stats;

        $refer_list = $this->refer_lib->referList($this->user->account_id, $start_date, $end_date);
        $this->data['refers'] = $refer_list;

        $refer_rate = $this->refer_lib->userReferRate($this->user->account_id);
        $this->data['refer_rate'] = $refer_rate;


        $this->data['date_range'] = $date_range_get;

        $this->layout('refer/index');
    }

}

?>