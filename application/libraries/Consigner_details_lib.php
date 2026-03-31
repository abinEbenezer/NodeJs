<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Consigner_details_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('consigner_details_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->consigner_details_model, $method)) {
            throw new Exception('Undefined method consigner_details_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->consigner_details_model, $method], $arguments);
    }
}