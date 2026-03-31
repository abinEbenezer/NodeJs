<?php

defined('BASEPATH') or exit('No direct script access allowed');

use Razorpay\Api\Api;

class Razorpay
{

    protected $CI;
    protected $api = [];
    protected $webhook_secret = false;

    function __construct()
    {
        $this->CI = &get_instance();
        $this->api = new Api($this->CI->config->item('razorpay_key'), $this->CI->config->item('razorpay_secret'));
        $this->webhook_secret = $this->CI->config->item('razorpay_webhook_secret');
    }

    function CaptureOrder($amount = false)
    {
        $amount_data = array(
                'amount' => $amount * 100,
                'currency' => 'INR',
        );
        $orderdetails = $this->api->order->create($amount_data);
        
        $order_id = $orderdetails->id;
        return $order_id;
    }

    function validateCapturePayment($gateway_id = false)
    {
        if (!$gateway_id)
            return false;

        try {
            $payment = $this->api->payment->fetch($gateway_id);
        } catch (Exception $e) {
            return false;
        }

        $order_id = $payment->order_id;
        $amount = $payment->amount;
        $db_payment_id = $payment->notes['payment_id'];
        if(empty($db_payment_id))
        return false;

        if($payment['description'] == 'Security Deposit')
        {
            $this->CI->load->library('revenue_guarantee_lib');
            $payment_db = $this->CI->revenue_guarantee_lib->getbyID($db_payment_id);
        }
        else
        {
            $this->CI->load->library('payment_lib');
            $payment_db = $this->CI->payment_lib->getbyID($db_payment_id);
        }
        
        if(empty($payment_db))
        return false;

        // try {
        //     $pr = $this->api->payment->fetch($gateway_id)->capture(array('amount' => $payment_db->amount * 100));
            
        // } catch (Exception $e) {
        //     return false;
        // }
        return array(
            'payment_id' => $db_payment_id,
            'amount' => round($amount / 100, 2),
            'gateway_id' => $gateway_id,
            'order_id' => $order_id,
        );
    }

    function validateWebhookData($data = false, $headers = false)
    {
        if (!$data || !$headers)
            return false;

        $headers = array_change_key_case($headers, CASE_LOWER);

        if (!array_key_exists('x-razorpay-signature', $headers))
            return false;

        $hmac_header = $headers['x-razorpay-signature'];
        $calculated_hmac = hash_hmac('sha256', $data, $this->webhook_secret);
        $verified = hash_equals($hmac_header, $calculated_hmac);

        if (!$verified)
            return false;


       
        $payment = json_decode($data);


        if (empty($payment->payload->payment->entity->id) || empty($payment->payload->payment->entity->notes->payment_id))
            return false;

        if (!empty($payment->payload->payment->entity->notes->Seller_Type) &&  $payment->payload->payment->entity->notes->Seller_Type == 'Ecom')
            return false;

        if (empty($payment->payload->payment->entity->notes->order_id))
            return false; 
            
        
        if(!empty($payment)){

            $this->CI->load->library('payment_lib');

            $razorpayLogs = array(
                'user_id' => !empty($payment->payload->payment->entity->notes->seller_id) ? $payment->payload->payment->entity->notes->seller_id: '',
                'payment_id' => !empty($payment->payload->payment->entity->notes->payment_id) ? $payment->payload->payment->entity->notes->payment_id: '',
                'gateway_payment_id' =>  !empty($payment->payload->payment->entity->id) ? $payment->payload->payment->entity->id: '',
                'gateway_data' => json_encode($payment),
            );

            $this->CI->payment_lib->saveRazorpayPaymentLogs($razorpayLogs);

            // $myfile = fopen("razorpay_log.txt", "a") or die("Unable to open file!");
            // fwrite($myfile, print_r(PHP_EOL, true));
            // fwrite($myfile, print_r($payment, true));
            // fclose($myfile);
        } 
        
        $card = !empty($payment->payload->payment->entity->card->type) ? $payment->payload->payment->entity->card->type: '';

        if($card == 'credit'){
            $amount = round($payment->payload->payment->entity->amount / 100, 2) - round($payment->payload->payment->entity->fee / 100, 2);
        }else{
            $amount = round($payment->payload->payment->entity->amount / 100, 2);
        }
       
        $return = array(
            'gateway_id' => $payment->payload->payment->entity->id,
            'payment_id' => $payment->payload->payment->entity->notes->payment_id,
            'amount' => $amount,
            'order_id' => $payment->payload->payment->entity->order_id,
            'user_id' => $payment->payload->payment->entity->notes->seller_id,
            'notes_order_id' => !empty($payment->payload->payment->entity->notes->order_id)?$payment->payload->payment->entity->notes->order_id: ''
        );

        return $return;
    }
}
