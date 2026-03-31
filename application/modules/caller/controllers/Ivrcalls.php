<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ivrcalls extends Caller_controller
{

    public function __construct()
    {
        parent::__construct();
    }


    function call_ndr()
    {

        $this->load->library('ndr_lib');
        $this->load->library('orders_lib');

        $config = array(
            array(
                'field' => 'ndr_id',
                'label' => 'NDR ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }




        $ndr_id = $this->input->post('ndr_id');

        $ndr = $this->ndr_lib->getbyID($ndr_id);
        if (empty($ndr) || $ndr->caller_id != $this->user->user_id) {
            $this->data['error'] = 'NDR Not Found';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $order = $this->orders_lib->getbyID($ndr->order_id);
        if (empty($order)) {
            $this->data['error'] = 'Order Not Found';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id); // fetch details for this suer

        if (empty($user) || empty($user->phone)) {
            $this->data['error'] = 'Please add your mobile number in account settings.';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $from = $user->phone;
        $to = $order->shipping_phone;

        $this->data['from'] = $from;
        $this->data['to'] = $to;



        if (!$this->ivr_lib->make_ivr_call($from, $to, 'ndr', $ndr_id)) {
            $this->data['error'] = $this->ivr_lib->get_error();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $this->layout('apps/ivr/make_call', 'NONE');
        return;
    }

    function ndr_history()
    {
        $this->load->library('ndr_lib');

        $config = array(
            array(
                'field' => 'ndr_id',
                'label' => 'NDr ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }


        $ndr_id = $this->input->post('ndr_id');

        $ndr = $this->ndr_lib->getbyID($ndr_id);

        if (empty($ndr) || $ndr->caller_id != $this->user->user_id) {
            $this->data['error'] = 'NDR Not Found';
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }

        $history = $this->ivr_lib->getHistory('ndr', $ndr_id);


        $this->data['records'] = $history;
        $this->layout('apps/ivr/ivr_history', 'NONE');
        return;
    }
}
