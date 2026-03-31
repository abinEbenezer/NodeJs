<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Codprepaid extends Admin_controller{

    public function __construct(){
        parent::__construct();
        $this->load->library('admin/codprepaid_lib');
    }

    function all()
	{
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
            default:
                $start_date = strtotime("-1 month");
                $end_date = time();
        }
		$paymenttype = $this->codprepaid_lib->paymentWiseLoadDistribution($start_date, $end_date);
		$this->data['paymenttype'] = $paymenttype;
        $this->data['date_range'] = $date_range_get;
        $this->layout('codprepaid/index');
    }
}
?>