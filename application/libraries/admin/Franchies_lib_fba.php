<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Franchies_lib_fba extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/Franchies_model_fba');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->Franchies_model_fba, $method)) {
            throw new Exception('Undefined method Franchies_model_fba::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->Franchies_model_fba, $method], $arguments);
    }

}

?>