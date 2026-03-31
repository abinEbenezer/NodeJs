<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Aftership_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('apps/aftership_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->aftership_model, $method)) {
            throw new Exception('Undefined method aftership_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->aftership_model, $method], $arguments);
    }

    function is_subdomain_available($subdomain = false)
    {
        if (!$subdomain)
            return false;

        $subdomain = strtolower($subdomain);

        $reserved = array(
            'track', 'trk', 'tracking', 'ship', 'nimbus', 'nimbuspost', 'app', 'web', 'post', 'bludart', 'fedex',
            'delhivery', 'xpressbees', 'dtdc', 'ekart', 'www', 'http', 'https'
        );
        if (in_array($subdomain, $reserved))
            return false;

        $exists = $this->getBySubdomain($subdomain);
        if (!empty($exists))
            return false;

        return true;
    }
}
