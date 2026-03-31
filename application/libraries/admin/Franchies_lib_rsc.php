<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Franchies_lib_rsc extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/franchies_rsc_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->franchies_rsc_model, $method)) {
            throw new Exception('Undefined method franchies_rsc_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->franchies_rsc_model, $method], $arguments);
    }

}

?>