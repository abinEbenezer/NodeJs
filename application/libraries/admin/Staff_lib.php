<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('admin/staff_model');
        
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->staff_model, $method)) {
            throw new Exception('Undefined method staff_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->staff_model, $method], $arguments);
    }


    



}
