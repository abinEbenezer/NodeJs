<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Actions extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
    }

    function index()
    {
    }

    function create_pickup()
    {
        $this->load->library('form_validation');

        $config = array(
            array(
                'field' => 'start_date',
                'label' => 'Start Date',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'end_date',
                'label' => 'End Date',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'seller_id',
                'label' => 'Seller ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $start_date = strtotime($this->input->post('start_date') . ' 00:00:00');
            $end_date = strtotime($this->input->post('end_date') . ' 23:59:59');
            $seller_id = $this->input->post('seller_id');
            $courier_id = $this->input->post('courier_id');

            //get shipment ids for this seller for pickups

            $this->load->library('shipping_lib');

            $apply_filter = array(
                'start_date' => $start_date,
                'end_date' => $end_date,
                'courier_id' => $courier_id,
                'ship_status' => 'pending pickup'
            );
            $shipments = $this->shipping_lib->getByUserID($seller_id, 10000, 0, $apply_filter);
            $shipment_ids = array_column($shipments, 'shipping_id');

            if (!$this->shipping_lib->schedulePickup($seller_id, $shipment_ids))
                $this->data['json'] = array('error' => $this->shipping_lib->get_error());
            else
                $this->data['json'] = array('success' => 'done');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function escalate_pickup()
    {
        $this->load->library('escalation_lib');
        $this->load->library('pickups_lib');

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pickup_id',
                'label' => 'Pickup ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|min_length[3]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $pickup_ids = $this->input->post('pickup_id');
            $remarks = $this->input->post('remarks');



            $pickup_ids = explode(',', $pickup_ids);
            foreach ($pickup_ids as $pickup_id) {
                $pickup = $this->pickups_lib->getByID($pickup_id);
                if (empty($pickup))
                    continue;
                //submit pickup escalation
                $update = array(
                    'type' => 'pickup',
                    'ref_id' => $pickup_id,
                    'remarks' => $remarks,
                    'action_by' => 'Xpressbees'
                );
                if ($this->escalation_lib->create_escalation($pickup->user_id, $update)) {
                    $this->data['json'] = array('success' => 'done');
                } else {
                    $this->data['json'] = array('error' => $this->escalation_lib->get_error());
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function escalate_shipment()
    {
        $this->load->library('escalation_lib');
        $this->load->library('shipping_lib');

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipment_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'issue',
                'label' => 'Issue Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|min_length[3]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $shipment_ids = $this->input->post('shipment_id');
            $remarks = $this->input->post('remarks');
            $issue = $this->input->post('issue');

            $shipment_ids = explode(',', $shipment_ids);
            foreach ($shipment_ids as $shipment_id) {
                $shipment = $this->shipping_lib->getByID($shipment_id);
                if (empty($shipment))
                    continue;
                //submit shipment escalation
                $update = array(
                    'type' => 'shipment',
                    'sub_type' => $issue,
                    'ref_id' => $shipment_id,
                    'remarks' => $remarks,
                    'action_by' => 'Xpressbees'
                );
                if ($this->escalation_lib->create_escalation($shipment->user_id, $update)) {
                    $this->data['json'] = array('success' => 'done');
                } else {
                    $this->data['json'] = array('error' => $this->escalation_lib->get_error());
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }
}
