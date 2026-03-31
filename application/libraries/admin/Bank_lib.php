<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bank_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/bank_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->bank_model, $method)) {
            throw new Exception('Undefined method bank_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->bank_model, $method], $arguments);
    }
}
