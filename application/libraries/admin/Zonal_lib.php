<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Zonal_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/Zonal_model');
    }

    public function __call($method, $arguments){
        if (!method_exists($this->CI->Zonal_model, $method)){
            throw new Exception('Undefined method Zonal_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->Zonal_model, $method], $arguments);
    }
}
?>