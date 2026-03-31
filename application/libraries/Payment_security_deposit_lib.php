<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Payment_security_deposit_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('payment_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->payment_model, $method)) {
            throw new Exception('Undefined method payment_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->payment_model, $method], $arguments);
    }

    function OrderPaymentcreate($user_id = false, $amount = '0')
    {
       
        if(!$user_id)
        return false;
        $this->CI->load->library('razorpay');
        $order_id = $this->CI->razorpay->CaptureOrder($amount);
        // pr($order_id,1);
        if (!$order_id)
        {
            $this->error = 'Unauthorized Payment';
            return false;
        }
        return $order_id;
    }
    function createUserPayment($user_id = false, $amount = '0', $order_id = false)
    {
        if (!$user_id)
            return false;

        $save = array(
            'user_id' => $user_id,
            'amount' => $amount,
            'paid' => '0',
            'gateway_order_id' => 'F_'.$order_id,
            'gateway' =>'razorpay',
            'prefix' =>'F'
        );

        return $this->insert($save);
    }

    function webhookCapturedPayment($gateway = false, $data = false, $headers = false)
    {
        $payment_data = array();
        switch ($gateway) {
            case 'razorpay':
                $this->CI->load->library('razorpay');
                $payment_data = $this->CI->razorpay->validateWebhookData($data, $headers);
                break;
            default:
                return false;
        }
        if (empty($payment_data['payment_id']) || empty($payment_data['gateway_id']))
            return false;

        if(!empty($payment_data['user_id'])){

            $this->CI->load->library('user_lib');
            $user_data = $this->CI->user_lib->getByID($payment_data['user_id']);

            if($user_data->is_franchise == 'no' && $user_data->login_role == 0 ){
                return false;
            }
        }

        $payment = $this->getbyID($payment_data['payment_id']);

        if (!empty($payment)) {
            if($payment->gateway_order_id != $payment_data['notes_order_id']){
                $this->error = 'order id not found';
                return false;
            }
        }

        return $this->markAsPaymentreceived($payment_data['payment_id'], $payment_data['gateway_id'], $payment_data['amount']);
    }

    function paymentResponse($gateway = false)
    {
        if (!$gateway) {
            $this->error = 'Invalid Gateway';
            return false;
        }

        $payment_data = array();
        switch (strtolower($gateway)) {
            case 'razorpay':
                $payment_data = $this->razorpay_response();
                break;
            default:
                $this->error = 'Invalid Gateway';
                return false;
        }

        if (empty($payment_data))
            return false;

        $payment_id = $payment_data['payment_id'];
        $amount = $payment_data['amount'];
        $gateway_id = $payment_data['gateway_id'];

        if (empty($payment_id) || empty($amount) || !$gateway_id) {
            $this->error = 'Incomplete payment info';
            return false;
        }

        $this->markAsPaymentreceived($payment_id, $gateway_id, $amount);
    }

    function markAsPaymentreceived($payment_id = false, $gateway_id = false, $amount = 0)
    {
        if (!$payment_id || !$gateway_id)
            return false;

        $payment = $this->getbyID($payment_id);
        if (empty($payment)) {
            $this->error = 'No payment found';
            return false;
        }

        if ($payment->paid == '1') {
            $this->error = 'Payment already processed';
            return false;
        }

        if (round($amount, 2) != round($payment->amount, 2) ) {
            $this->error = 'Payment amount mismatch';
            return false;
        }


        if(!empty($payment->user_id)){

            $this->CI->load->library('user_lib');
            $userdata = $this->CI->user_lib->getByID($payment->user_id);

            if($userdata->is_franchise == 'no' && $userdata->login_role == 0 ){
                return false;
            }
        }

        if (strtotime($this->CI->$config['razorpay_webhook_date']) > $payment->created) {
            return false;
        }

        //mark as paid
        $this->markAsPaid($payment_id, $gateway_id);

        do_action('payment.success', $payment_id);

        //all oky..
        // not save the payment and credit the wallet
        $this->CI->load->library('wallet_lib');

        $wallet = new Wallet_lib(array('user_id' => $payment->user_id));
        $wallet->setAmount($payment->amount);
        $wallet->setTransactionType('credit');
        $wallet->setNotes('Credit Applied for Payment Ref#F_' . $payment_id);
        $wallet->setTxnFor('recharge');
        $wallet->setRefID($payment_id);
        $wallet->creditDebitWallet();
        return true;
    }

    function markAsPaymentreceivedPayu($payment_id = false, $gateway_id = false, $amount = 0, $payment_type = null)
    {
       
        if (!$payment_id || !$gateway_id)
            return false;
      

        $payment = $this->getByID($payment_id);
        if (empty($payment)) {
            $this->error = 'No payment found';
            return false;
        }
       
        if ($payment->paid == '1') {
            $this->error = 'Payment already processed';
            return false;
        }
        
        $this->insertPayuLogs([
            'user_id' => $payment->user_id,
            'function_name' => 'markAsPaymentreceivedPayu_before_roundamount',
            'response' => json_encode(['payu_amount' => $amount, 'amount' => $payment->amount])
        ]);

        if (round($amount, 2) != round($payment->amount, 2) ) {
            $this->error = 'Payment amount mismatch';
            return false;
        }
        $this->insertPayuLogs([
            'user_id' => $payment->user_id,
            'function_name' => 'markAsPaymentreceivedPayu_after_roundamount',
            'response' => json_encode(['payu_amount' => $amount, 'amount' => $payment->amount])
        ]);
     
        if(!empty($payment->user_id)){

            $this->CI->load->library('user_lib');
            $userdata = $this->CI->user_lib->getByID($payment->user_id);

            if($userdata->is_franchise == 'no' && $userdata->login_role == 0 ){
                return false;
            }
        }

    

        //mark as paid
        $this->markAsPaid($payment_id, $gateway_id);
       
        // do_action('payment.success', $payment_id);

        // determine effective payment type: prefer passed param, otherwise value from payment record, default to wallet_recharge
        $effective_payment_type = 'wallet_recharge';
        if (!empty($payment_type)) {
            $effective_payment_type = $payment_type;
        } elseif (!empty($payment->payment_type)) {
            $effective_payment_type = $payment->payment_type;
        }

        $this->insertPayuLogs([
            'user_id' => $payment->user_id,
            'function_name' => 'markAsPaymentreceivedPayu_decision',
            'response' => json_encode(['payment_id' => $payment_id, 'effective_payment_type' => $effective_payment_type])
        ]);

        // Only credit regular wallet on wallet_recharge payments
        if ($effective_payment_type === 'wallet_recharge') {
            $this->CI->load->library('wallet_lib');

            $wallet = new Wallet_lib(array('user_id' => $payment->user_id));
            $wallet->setAmount($payment->amount);
            $wallet->setTransactionType('credit');
            $wallet->setNotes('Credit Applied for Payment Ref#FPU_' . $payment_id);
            $wallet->setTxnFor('rechargepayu');
            $wallet->setRefID($payment_id);
            $wallet->creditDebitWallet();
        } else {
            // For security_deposit (or other types), don't credit the main wallet here.
            // If needed, revenue_guarantee flow should handle crediting specific limits.
        }

        return true;
    }

    private function razorpay_response()
    {
        $this->CI->load->library('razorpay');
        $gateway_id = $this->CI->input->post('razorpay_payment_id');
        $payment_data = $this->CI->razorpay->validateCapturePayment($gateway_id);

        if (!$payment_data) {
            $this->error = 'Unauthorized Payment';
            return false;
        }

        return $payment_data;
    }


    // Payu
    function OrderPaymentcreatePayu($user_id = false, $amount = '0')
    {
       
        if(!$user_id)
        return false;
        $this->CI->load->library('payu');
        $order_id = $this->CI->payu->CaptureOrder($user_id, $amount);
        // pr($order_id,1);
        if (!$order_id)
        {
            $this->error = 'Unauthorized Payment';
            return false;
        }
        return $order_id;
    }
    
    function createUserPaymentPayu($user_id = false, $amount = '0', $order_id = false, $payment_type = 'wallet_recharge')   
    {
        if (!$user_id)
            return false;

        $save = array(
            'user_id' => $user_id,
            'amount' => $amount,
            'paid' => '0',
            'gateway_order_id' => 'FPU_'.$order_id,
            'gateway' =>'payu',
        );


        return $this->insert($save);
    }
}
