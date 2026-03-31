<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Codprepaid_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/codprepaid_model');
    }

    public function __call($method, $arguments){
        if (!method_exists($this->CI->codprepaid_model, $method)){
            throw new Exception('Undefined method codprepaid_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->codprepaid_model, $method], $arguments);
    }
}
?>