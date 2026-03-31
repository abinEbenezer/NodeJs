<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Weight_credits extends MY_lib
{

    protected $user_id = false;
    protected $ref_id = false;
    protected $amount = 0;
    protected $notes = '';
    protected $group_id = '';
    protected $before_weight = '';
    protected $after_weight = '';
    protected $before_charges = '';
    protected $after_charges = '';

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/weight_credits_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->weight_credits_model, $method)) {
            throw new Exception('Undefined method weight_credits_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->weight_credits_model, $method], $arguments);
    }

    function setUserID($value = false)
    {
        $this->user_id = $value;
    }


    function setRef($value = false)
    {
        $this->ref_id = $value;
    }

    function setGroup($value = false)
    {
        $this->group_id = $value;
    }

    function setAmount($value = false)
    {
        $this->amount = $value;
    }

    function setNotes($value = false)
    {
        $this->notes = $value;
    }

    function setBeforeWeight($value = false)
    {
        $this->before_weight = $value;
    }

    function setAfterWeight($value = false)
    {
        $this->after_weight = $value;
    }

    function setBeforeCharges($value = false)
    {
        $this->before_charges = $value;
    }

    function setAfterCharges($value = false)
    {
        $this->after_charges = $value;
    }


    function create_note()
    {
        if (!$this->user_id)
            return false;

        $save = array(
            'user_id' => $this->user_id,
            'group_id' => $this->group_id,
            'ref_id' => $this->ref_id,
            'amount' => $this->amount,
            'notes' => $this->notes,
            'before_weight' => $this->before_weight,
            'after_weight' => $this->after_weight,
            'before_charges' => $this->before_charges,
            'after_charges' => $this->after_charges,
            'refunded_amount' => round($this->before_charges - $this->after_charges, 2),
        );

        return $this->insert_note($save);
    }
}
