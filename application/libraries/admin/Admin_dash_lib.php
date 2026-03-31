<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dash_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/Admin_dash_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->Admin_dash_model, $method)) {
            throw new Exception('Undefined method Admin_dash_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->Admin_dash_model, $method], $arguments);
    }

}

?>