<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class My_contract_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/my_contract_model');
    }

    public function __call($method, $arguments){
        if (!method_exists($this->CI->my_contract_model, $method)){
            throw new Exception('Undefined method my_contract_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->my_contract_model, $method], $arguments);
    }
	
	
}

?>