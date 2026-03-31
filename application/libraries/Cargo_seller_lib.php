<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cargo_seller_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('cargo_seller_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->cargo_seller_model, $method)) {
            throw new Exception('Undefined method cargo_seller_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->cargo_seller_model, $method], $arguments);
    }
}