<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Forms extends MY_Controller {

    public function __construct() {
        parent::__construct();
        error_reporting(-1);
        ini_set('display_errors', 1);
    }

    function index() {
        
    }

    function success() {
        $this->load->view('ndr/ndr_response_success');
        return;
    }

    function ndr($shipment_id = false, $ndr_id = false) {

        $this->load->library('ndr_lib');
        $this->load->library('shipping_lib');
        $this->load->library('orders_lib');
        $ndr = $this->ndr_lib->getByID($ndr_id);
        if (empty($ndr) || $ndr->shipment_id != $shipment_id)
            die('No Records Found');

        $action = $this->ndr_lib->ndrCourierLastAction($ndr_id);

        $buyer_action = $this->ndr_lib->getBuyerLastAction($ndr_id);

        if (empty($action))
            die('No Records Found');

        if (!empty($buyer_action) && $buyer_action->attempt == $action->attempt)
            die('Your response has been already submitted');

        $shipment = $this->shipping_lib->getShipmentByID($shipment_id);

        if (empty($shipment))
            die('No Records Found');


        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'action',
                'label' => 'Action',
                'rules' => 'trim|required|in_list[re-attempt,rto]'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required|min_length[1]|max_length[200]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $remarks = $this->input->post('remarks');
            $post_action = $this->input->post('action');

            $save = array(
                'ndr_id' => $ndr_id,
                'action' => $post_action,
                'remarks' => $remarks,
                'source' => 'buyer'
            );
            $this->ndr_lib->AddNDRAction($save);

            redirect(base_url('forms/success'), true);
        } else {
            $this->data['error'] = validation_errors();
        }


        $this->data['ndr'] = $ndr;
        $this->data['action'] = $action;
        $this->data['shipment'] = $shipment;


        $this->load->view('ndr/ndr_response', $this->data);
    }

}
