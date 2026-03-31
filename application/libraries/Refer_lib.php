<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Refer_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('refer_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->refer_model, $method)) {
            throw new Exception('Undefined method refer_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->refer_model, $method], $arguments);
    }

}

?>