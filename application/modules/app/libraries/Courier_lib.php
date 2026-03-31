<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Courier_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('courier_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->courier_model, $method)) {
            throw new Exception('Undefined method courier_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->courier_model, $method], $arguments);
    }

   
}
