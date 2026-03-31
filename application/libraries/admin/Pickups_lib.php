<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pickups_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/pickups_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->pickups_model, $method)) {
            throw new Exception('Undefined method pickups_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->pickups_model, $method], $arguments);
    }

    
        }

?>