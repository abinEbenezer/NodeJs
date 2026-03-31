<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Oracle_supplier_customer_lib extends MY_lib
{

    public function __construct()
    { 
        parent::__construct();
        $this->CI->load->model('admin/oracle_supplier_customer_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->oracle_supplier_customer_model, $method)) {
            throw new Exception('Undefined method oracle_supplier_customer_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->oracle_supplier_customer_model, $method], $arguments);
    }
}
