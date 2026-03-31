<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Telecaller_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('telecaller_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->telecaller_model, $method)) {
            throw new Exception('Undefined method telecaller_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->telecaller_model, $method], $arguments);
    }

    function delete_telecaller($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->CI->load->library('user_lib');
        $save = array(
            'is_admin' => '0',
        );

        $this->CI->user_lib->update($user_id, $save);

        //delete rules for this user
        $this->delete_user_rule($user_id);

        return true;
    }

    function create_update_rules($user_id = false, $rules = false)
    {
        if (!$user_id || empty($rules))
            return false;

        $json_rules = array(
            'permissions' => !empty($rules['permissions']) ? $rules['permissions'] : '',
            'seller' => !empty($rules['seller']) ? $rules['seller'] : '',
            'sku' => !empty($rules['sku']) ? $rules['sku'] : '',
        );
        $json_rules =  json_encode($json_rules);

        $insert = array(
            'user_id' => $user_id,
            'ivr_type' => !empty($rules['ivr_type']) ? $rules['ivr_type'] : 'ivr',
            'ivr_extension' => !empty($rules['ivr_extension']) ? $rules['ivr_extension'] : '',
            'rules' => $json_rules
        );

        $user_rules = $this->getByUserID($user_id);

        if (!empty($user_rules)) {
            //update
            $this->update($user_rules->id, $insert);
            return true;
        } else {
            //insert

            return $this->create($insert);
        }
    }
}
