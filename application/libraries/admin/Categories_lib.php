<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Categories_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('admin/categories_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->categories_model, $method)){
            throw new Exception('Undefined method categories_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->categories_model, $method], $arguments);
    }
}
