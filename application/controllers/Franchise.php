<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchise extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        //$this->load->library('warehouse_lib');
    }

    function index()
    {
        //$get_warehouse = $this->warehouse_lib->getUserWarehousefranchise($this->user->account_id);
        //pr($get_warehouse);die;
        //$this->data['warehouse'] = $get_warehouse;
        $this->layout('franchise/index',);
    }
}
?>