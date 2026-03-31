<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('apps/crm_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->crm_model, $method)) {
            throw new Exception('Undefined method crm_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->crm_model, $method], $arguments);
    }

}
