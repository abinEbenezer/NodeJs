<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Sales_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/sales_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->sales_model, $method)) {
            throw new Exception('Undefined method sales_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->sales_model, $method], $arguments);
    }
}
