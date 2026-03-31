<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Weight_esc_lib extends Escalation_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('admin/escalations/weight_esc_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->weight_esc_model, $method)) {
            throw new Exception('Undefined method weight_esc_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->weight_esc_model, $method], $arguments);
    }
}
