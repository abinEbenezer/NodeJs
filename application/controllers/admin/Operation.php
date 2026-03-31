<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Operation extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/operation_lib');
    }

    function index()
    {
        $this->v();
    }

    function v($page = 'stuck', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'stuck':
                $inner_content = $this->stuck_shipments();
                break;
            default:
                $inner_content = $this->stuck_shipments();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('operation/view');
    }


    function stuck_shipments()
    {

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();


        $records = $this->operation_lib->stuckedShipments();

        $this->data['stucks'] = $records;
        $this->data['couriers'] = $couriers;

        return $this->load->view('admin/operation/stuck', $this->data, true);
    }
}
