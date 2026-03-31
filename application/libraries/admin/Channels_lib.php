<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Channels_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('admin/channels_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->channels_model, $method)) {
            throw new Exception('Undefined method channels_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->channels_model, $method], $arguments);
    }
    
    

    

}
