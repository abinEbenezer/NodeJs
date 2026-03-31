<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Ndr_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/ndr_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->ndr_model, $method)) {
            throw new Exception('Undefined method ndr_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->ndr_model, $method], $arguments);
    }

    function manageNDRAgainstShipStatus($shipment_id = false, $event = false) {
        if (!$shipment_id || empty($event))
            return false;

        $this->CI->load->library('shipping_lib');
        $shipment = $this->CI->shipping_lib->getByID($shipment_id);

        if (empty($shipment))
            return false;

        ////check if shipment is not exception and no existing record of ndr
        $ndr = $this->getByShippingID($shipment_id);

        if (empty($ndr) && $event['ship_status'] != 'exception')  //current status is not exception and no existing record of ndr
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        //if existing ndr then update else create new ndr
        if (empty($ndr)) {
            //create new ndr
            $save = array(
                'user_id' => $order->user_id,
                'order_id' => $shipment->order_id,
                'shipment_id' => $shipment_id,
            );

            $ndr_id = $this->insert($save);
        } else {
            $ndr_id = $ndr->id;
        }

        $this->updateNDRCourierAction($ndr_id, $event);
    }

    function updateNDRCourierAction($ndr_id = false, $event = false) {
        if (!$ndr_id || empty($event))
            return false;

        //get last action by courier
        $last_action = $this->ndrCourierLastAction($ndr_id);
        if (empty($last_action)) { //no previous action for this ndr
            $save = array(
                'ndr_id' => $ndr_id,
                'action' => 'ndr',
                'remarks' => $event['message'],
                'attempt' => 1,
                'source' => 'courier',
                'event_time' => $event['event_time'],
            );
            $this->insert_action($save);
        } elseif ($event['ship_status'] == 'exception' && $event['event_time'] > $last_action->event_time) {
            //another exception received
            $save = array(
                'ndr_id' => $ndr_id,
                'action' => 'ndr',
                'remarks' => $event['message'],
                'attempt' => $last_action->attempt + 1,
                'source' => 'courier',
                'event_time' => $event['event_time'],
            );
            $this->insert_action($save);
        }

        return true;
    }

    function AddNDRAction($action = false) {
        if (empty($action['ndr_id']) || empty($action['source'])) {
            $this->error = 'Invalid Request';
            return false;
        }

        //get latest action bt courier
        $courier_last_action = $this->ndrCourierLastAction($action['ndr_id']);
        if (empty($courier_last_action)) {
            $this->error = 'No Courier Exception Available';
            return false;
        }

        $save = array(
            'ndr_id' => $action['ndr_id'],
            'action' => $action['action'],
            'remarks' => $action['remarks'],
            'attempt' => $courier_last_action->attempt,
            'source' => $action['source'],
        );

        $this->insert_action($save);
        
        return true;
    }

}

?>