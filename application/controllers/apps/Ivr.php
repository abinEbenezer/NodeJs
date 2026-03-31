<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ivr extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('apps/ivr_lib');
        $this->userHasAccess('apps');
    }

    function index()
    {

        $user_settings = $this->ivr_lib->getUserSettings($this->user->account_id);

        //get user autoship filters
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'orders_ivr',
                'label' => 'IVR for Orders',
                'rules' => 'trim|required|in_list[0,1]'
            ),
            array(
                'field' => 'ndr_ivr',
                'label' => 'IVR for NDR',
                'rules' => 'trim|required|in_list[0,1]'
            ),
            array(
                'field' => 'abandoned_ivr',
                'label' => 'IVR for Abandoned',
                'rules' => 'trim|required|in_list[0,1]'
            ),
        );



        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'orders_ivr' => $this->input->post('orders_ivr'),
                'ndr_ivr' => $this->input->post('ndr_ivr'),
                'abandoned_ivr' => $this->input->post('abandoned_ivr'),
            );

            if (!empty($user_settings)) {
                $this->ivr_lib->update($user_settings->id, $save);
            } else {
                $this->ivr_lib->create($save);
            }

            $user_settings = $this->ivr_lib->getUserSettings($this->user->account_id);
            $this->data['success'] = 'IVR Settings Saved';
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['ivr'] = $user_settings;

        $this->layout('apps/ivr/index');
    }
}
