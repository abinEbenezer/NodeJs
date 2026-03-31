<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ivrcalls extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('apps/ivr_lib');
    }

    function call_order()
    {

        $this->load->library('orders_lib');

        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }


        //check if orders ivr is enabled for this user

        $ivr_enabled = $this->ivr_lib->isOrdersIVREnabled($this->user->account_id);
        if (!$ivr_enabled) {
            $this->data['error'] = 'IVR is not enabled.';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $order_id = $this->input->post('order_id');

        $order = $this->orders_lib->getbyID($order_id);
        if (empty($order) || $order->user_id != $this->user->account_id) {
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



        if (!$this->ivr_lib->make_ivr_call($from, $to, 'order', $order_id)) {
            $this->data['error'] = $this->ivr_lib->get_error();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $this->layout('apps/ivr/make_call', 'NONE');
        return;
    }

    function order_history()
    {

        $this->load->library('orders_lib');

        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }


        $order_id = $this->input->post('order_id');

        $order = $this->orders_lib->getbyID($order_id);
        if (empty($order) || $order->user_id != $this->user->account_id) {
            $this->data['error'] = 'Order Not Found';
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }

        $history = $this->ivr_lib->getHistory('order', $order_id);


        $this->data['records'] = $history;
        $this->layout('apps/ivr/ivr_history', 'NONE');
        return;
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


        //check if NDR ivr is enabled for this user

        $ivr_enabled = $this->ivr_lib->isNdrIVREnabled($this->user->account_id);
        if (!$ivr_enabled) {
            $this->data['error'] = 'IVR is not enabled.';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $ndr_id = $this->input->post('ndr_id');

        $ndr = $this->ndr_lib->getbyID($ndr_id);
        if (empty($ndr) || $ndr->user_id != $this->user->account_id) {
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
        if (empty($ndr) || $ndr->user_id != $this->user->account_id) {
            $this->data['error'] = 'NDR Not Found';
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }

        $history = $this->ivr_lib->getHistory('ndr', $ndr_id);


        $this->data['records'] = $history;
        $this->layout('apps/ivr/ivr_history', 'NONE');
        return;
    }


    function call_abandoned()
    {

        $this->load->library('apps/checkouts_lib');

        $config = array(
            array(
                'field' => 'abandoned_id',
                'label' => 'Abandoned ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }


        //check if Abandoned ivr is enabled for this user

        $ivr_enabled = $this->ivr_lib->isAbandonedIVREnabled($this->user->account_id);
        if (!$ivr_enabled) {
            $this->data['error'] = 'IVR is not enabled.';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $abandoned_id = $this->input->post('abandoned_id');

        $abandoned = $this->checkouts_lib->getbyID($abandoned_id);
        if (empty($abandoned)) {
            $this->data['error'] = 'Record Not Found';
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
        $to = $abandoned->shipping_phone;

        $this->data['from'] = $from;
        $this->data['to'] = $to;



        if (!$this->ivr_lib->make_ivr_call($from, $to, 'abandoned', $abandoned_id)) {
            $this->data['error'] = $this->ivr_lib->get_error();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $this->layout('apps/ivr/make_call', 'NONE');
        return;
    }

    function abandoned_history()
    {

        $this->load->library('apps/checkouts_lib');

        $config = array(
            array(
                'field' => 'abandoned_id',
                'label' => 'Abandoned ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }


        $abandoned_id = $this->input->post('abandoned_id');

        $abandoned = $this->checkouts_lib->getbyID($abandoned_id);
        if (empty($abandoned)) {
            $this->data['error'] = 'Record Not Found';
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }

        $history = $this->ivr_lib->getHistory('abandoned', $abandoned_id);


        $this->data['records'] = $history;
        $this->layout('apps/ivr/ivr_history', 'NONE');
        return;
    }

    function call_escalation()
    {

        $this->load->library('escalation_lib');

        $config = array(
            array(
                'field' => 'escalation_id',
                'label' => 'Escalation ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }



        $escalation_id = $this->input->post('escalation_id');

        $escalation = $this->escalation_lib->getUSerbyEscID($escalation_id);
        if (empty($escalation) || empty($escalation->phone)) {
            $this->data['error'] = 'Seller mobile number not available';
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
        $to = $escalation->phone;

        if ($escalation->type == 'callback') {
            $to  = trim(substr($escalation->subject, -10, 10));
        }


        $this->data['from'] = $from;
        $this->data['to'] = $to;

        if (!$this->ivr_lib->make_ivr_call($from, $to, 'escalation', $escalation_id, true)) {
            $this->data['error'] = $this->ivr_lib->get_error();
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $this->layout('apps/ivr/make_call', 'NONE');
        return;
    }

    function escalation_history()
    {

        $this->load->library('escalation_lib');

        $config = array(
            array(
                'field' => 'escalation_id',
                'label' => 'Escalation ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->layout('apps/ivr/ivr_history', 'NONE');
            return;
        }


        $escalation_id = $this->input->post('escalation_id');

        $escalation = $this->escalation_lib->getUSerbyEscID($escalation_id);
        if (empty($escalation)) {
            $this->data['error'] = 'Record not found.';
            $this->layout('apps/ivr/make_call', 'NONE');
            return;
        }

        $history = $this->ivr_lib->getHistory('escalation', $escalation_id);


        $this->data['records'] = $history;
        $this->layout('apps/ivr/ivr_history', 'NONE');
        return;
    }
}
