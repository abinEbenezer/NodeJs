<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Quickkyc_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('quickkyc_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->quickkyc_model, $method)) {
            throw new Exception('Undefined method quickkyc_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->quickkyc_model, $method], $arguments);
    }
}
?>