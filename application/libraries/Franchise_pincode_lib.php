<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Franchise_pincode_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('franchise_pincode_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->franchise_pincode_model, $method)) {
            throw new Exception('Undefined method franchise_pincode_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->franchise_pincode_model, $method], $arguments);
    }

}
