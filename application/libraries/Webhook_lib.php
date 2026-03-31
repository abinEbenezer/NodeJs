<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Webhook_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('webhook_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->webhook_model, $method)) {
            throw new Exception('Undefined method webhook_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->webhook_model, $method], $arguments);
    }

    function triggetWebhook($user_id = false, $shipment_id = false, $shipment_event = false)
    {
        if (!$user_id || !$shipment_id || empty($shipment_event))
            return false;


        if (
            empty($shipment_event['ship_status'])
            || empty($shipment_event['event_time'])
            || empty($shipment_event['awb_number'])
        )
            return false;

        $shipment_event['shipment_id'] = $shipment_id;




        //check if user have active webhooks
        $webhooks = $this->getUserActiveWebhooks($user_id);

        if (empty($webhooks))
            return false;


        foreach ($webhooks as $webhook) {

            //now check if event is not already pushed and push event to webhook URL
            $last_shipment_event = $this->getShipmentLastEvent($shipment_id, $webhook->id);

            if (!empty($last_shipment_event) && $shipment_event['event_time'] <= $last_shipment_event->last_event_time)
                continue; //do not trigger again

            //now trigger webhook

            do_action('webhook.trigger', $webhook->id, $shipment_event);
        }
    }

    function execute($webhook_id = false, $webhook_data = false)
    {
        if (!$webhook_id || empty($webhook_data))
            return false;

        if (empty($webhook_data['awb_number']) || empty($webhook_data['ship_status']))
            return false;


        $webhook = $this->getByID($webhook_id);

        if (empty($webhook) || $webhook->status != '1')
            return false; //webhook is not active

        $shipment_id = $webhook_data['shipment_id'];

        $send_data = array(
            'order_id' => isset($webhook_data['order_id']) ? $webhook_data['order_id'] : '',
            'order_number' => isset($webhook_data['order_number']) ? $webhook_data['order_number'] : '',
            'awb_number' => isset($webhook_data['awb_number']) ? $webhook_data['awb_number'] : '',
            'status' => strtolower(isset($webhook_data['ship_status']) ? $webhook_data['ship_status'] : ''),
            'event_time' => date('Y-m-d H:i:s', isset($webhook_data['event_time']) ? $webhook_data['event_time'] : time()),
            'location' => isset($webhook_data['location']) ? $webhook_data['location'] : '',
            'message' => isset($webhook_data['message']) ? $webhook_data['message'] : '',
            'rto_awb' => isset($webhook_data['rto_awb']) ? $webhook_data['rto_awb'] : '',
        );
        $webhook_data = json_encode($send_data);

        $hash  = base64_encode(hash_hmac('sha256', $webhook_data, $webhook->secret, true));

        $headers = array(
            'Content-Type: application/json',
            'X-Hmac-SHA256:' . $hash
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $webhook->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $webhook_data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $last_event = $this->getShipmentLastEvent($shipment_id, $webhook->id);

        $save = array(
            'webhook_id' => $webhook->id,
            'shipment_id' => $shipment_id,
            'last_event_time' => isset($webhook_data['event_time']) ? $webhook_data['event_time'] : time(),
            'last_http_status' => $httpcode
        );
        if (!empty($last_event)) {
            //update existing record
            $this->updateEvent($last_event->id, $save);
        } else {
            //create new record
            $this->createEvent($save);
        }

        //update webhook if webhook failed
        $save_webhook = array();

        if ($httpcode != 200) { //increment failed count
            $save_webhook = array(
                'failed_count' => $webhook->failed_count + 1,
            );

            if (($webhook->failed_count + 1) >= $this->CI->config->item('failed_webhook_numbers')) {
                $save_webhook['status'] = '2';
            }
        } elseif ($webhook->failed_count > 0) {
            //reset failed count
            $save_webhook = array(
                'failed_count' => '0',
            );
        }

        if (!empty($save_webhook)) {
            $this->update($webhook_id, $save_webhook);
        }


        return true;
    }
}
