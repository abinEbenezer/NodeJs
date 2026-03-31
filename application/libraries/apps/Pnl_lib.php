<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pnl_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('apps/pnl_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->pnl_model, $method)) {
            throw new Exception('Undefined method pnl_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->pnl_model, $method], $arguments);
    }
    
    

}
