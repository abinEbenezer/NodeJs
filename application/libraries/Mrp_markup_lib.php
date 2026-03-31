<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Mrp_markup_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('mrp_markup_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->mrp_markup_model, $method)) {
            throw new Exception('Undefined method mrp_markup_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->mrp_markup_model, $method], $arguments);
    }
}
?>
