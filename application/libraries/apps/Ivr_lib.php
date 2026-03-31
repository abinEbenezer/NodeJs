<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ivr_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('apps/ivr_model');
        add_filter('ivr.orders_enabled', $this, '_checkOrdersIVRisEnabled', 1);
        add_filter('ivr.ndr_enabled', $this, '_checkNDRIVRisEnabled', 1);
        add_filter('ivr.abandoned_enabled', $this, '_checkAbandonedIVRisEnabled', 1);
    }

    function __call($method, $arguments)
    {
        if (!method_exists($this->CI->ivr_model, $method)) {
            throw new Exception('Undefined method ivr_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->ivr_model, $method], $arguments);
    }

    function isOrdersIVREnabled($user_id = false)
    {
        if (!$user_id)
            return false;

        $user_settings = $this->getUserSettings($user_id);

        if (empty($user_settings))
            return false;

        if ($user_settings->orders_ivr == '1')
            return true;

        return false;
    }

    function isAbandonedIVREnabled($user_id = false)
    {
        if (!$user_id)
            return false;

        $user_settings = $this->getUserSettings($user_id);

        if (empty($user_settings))
            return false;

        if ($user_settings->abandoned_ivr == '1')
            return true;

        return false;
    }

    function isNdrIVREnabled($user_id = false)
    {
        if (!$user_id)
            return false;

        $user_settings = $this->getUserSettings($user_id);

        if (empty($user_settings))
            return false;

        if ($user_settings->ndr_ivr == '1')
            return true;

        return false;
    }

    function _checkOrdersIVRisEnabled($status = false, $user_id = false)
    {
        if (!$user_id)
            return $status;

        return $this->isOrdersIVREnabled($user_id);
    }

    function _checkNDRIVRisEnabled($status = false, $user_id = false)
    {
        if (!$user_id)
            return $status;

        return $this->isNdrIVREnabled($user_id);
    }

    function _checkAbandonedIVRisEnabled($status = false, $user_id = false)
    {
        if (!$user_id)
            return $status;

        return $this->isAbandonedIVREnabled($user_id);
    }

    function make_ivr_call($from = false, $to = false, $type = 'order', $ref_id = false, $is_admin_calling = false)
    {
        if (!$from || !$to) {
            $this->error = 'Invalid Mobile Number';
            return false;
        }

        if (strlen($from) != '10') {
            $this->error = 'From mobile number is not valid';
            return false;
        }

        if (strlen($to) != '10') {
            $this->error = 'Customer mobile number is not valid';
            return false;
        }

        $save = array(
            'type' => $type,
            'ref_id' => $ref_id,
            'from_no' => $from,
            'to_no' => $to,
            'call_status' => 'new'
        );

        $call_id = $this->insert_call($save);

        $this->CI->load->library('exotel');
        $exotel = new Exotel();

        $exotel->setFrom($from);
        $exotel->setTo($to);
        if ($is_admin_calling)
            $exotel->setAdminCalling();

        $exotel->setCallbackURL(base_url() . '/response/ivr_call/');
        $call_sid = $exotel->make_call();
        if (!$call_sid) {
            $update = array(
                'call_status' => 'error',
                'status_message' => $exotel->get_error(),
            );
            $this->update_call($call_id, $update);

            if (strpos($exotel->get_error(), $from) !== false) {
                $this->error = $from . ' mobile number is in DND. Please make a call to ' . $this->CI->config->item('exotel_callerid') . ' to whitelist this number.';
            } elseif (strpos($exotel->get_error(), $to) !== false) {
                $this->error = 'Customer mobile number ' . $to . ' is in DND.';
            } else {
                $this->error = 'Error in request.';
            }
            return false;
        } else {
            $update = array(
                'call_id' => $call_sid,
            );
            $this->update_call($call_id, $update);
            return true;
        }
    }
}
