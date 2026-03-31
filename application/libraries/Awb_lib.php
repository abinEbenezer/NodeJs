<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Awb_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/awb_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->orders_model, $method)) {
            throw new Exception('Undefined method awb_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->orders_model, $method], $arguments);
    }

}    