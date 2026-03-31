<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Weight_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('weight_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->weight_model, $method)) {
            throw new Exception('Undefined method weight_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->weight_model, $method], $arguments);
    }

}
