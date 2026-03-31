<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class B2ch_pincode_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('b2ch_pincode_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->b2ch_pincode_model, $method)) {
            throw new Exception('Undefined method b2ch_pincode_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->b2ch_pincode_model, $method], $arguments);
    }

}
