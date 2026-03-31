<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Payment_Security_Deposit extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->merchant_key = $this->config->item('payu_merchant_key');
        $this->salt = $this->config->item('payu_salt');
        $this->api_endpoint = $this->config->item('payment_ms_endpoint');
        $this->load->library('payment_lib');
        $this->load->library('Payment_security_deposit_lib');
    }

    function index()
    {
    }

    function payustatus()
    {
        if(empty($this->input->post()) ) {
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
        }

        $this->payment_lib->insertPayuLogs([
            'user_id' => $this->input->post('udf2') ?? 1,
            'function_name' => 'status',
            'response' => json_encode($this->input->post())
        ]);

        if(empty($this->session->userdata('user_info'))) {
            $this->load->library('user_lib');
            $user = $this->user_lib->getById($this->input->post('udf2'));
            $save_session = (object) array(
                'user_id' => $user->id,
                'expire' => !empty($this->session->userdata('sess_expiration')) ? $this->session->userdata('sess_expiration') : time() + 14400,
                'verified' => $user->verified,
                'is_franchise' => $user->is_franchise,
            );
            $this->auth->save_session($save_session);
        }
            
        
        $this->payment_lib->insertPayuLogs([
            'user_id' => $this->input->post('udf2') ?? 1,
            'function_name' => 'payustatus',
            'response' => json_encode($this->input->post())
        ]);

        $status = $this->input->post('status');
        $firstname = $this->input->post('firstname');
        $amount = $this->input->post('amount');
        $txnid = $this->input->post('txnid');
        $posted_hash = $this->input->post('hash');
        $key = $this->input->post('key');
        $productinfo = $this->input->post('productinfo');
        $email = $this->input->post('email');
        $salt = $this->salt; //  Your salt
        $payment_type = 'security_deposit'; // Always security_deposit for this controller

        if ($status == 'success') {
            
            $this->verifyPaymentPayu($this->input->post('udf2'), $this->input->post('udf1'), $txnid, $amount, $payment_type);
        } elseif($status == 'Failure') {
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
        } elseif($status == 'Pending') {
            $this->session->set_flashdata('error', 'Payment Pending..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
        } else {
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
        }
    }

    private function verifyPaymentPayu($user_id=false, $order_id=false, $txnid = false, $amount = false, $payment_type = 'security_deposit')
    {
       

        if(!$user_id || !$order_id || !$txnid || !$amount)
            return false;

        try {
            if(!$res = $this->payuPaymentStatus($user_id, $order_id)) {
                
                $this->session->set_flashdata('error', 'Payment Verification failed..');
                redirect(base_url('quickkyc/franchise_security_deposit'));
            }
            
            $this->payment_lib->insertPayuLogs([
                'user_id' => $user_id,
                'function_name' => 'verifyPaymentPayu',
                'response' => json_encode($res)
            ]);
            if($this->getwaypaymentid($order_id,$amount,$user_id,$res['payment_id'], $payment_type)){
                $this->session->set_flashdata('success', 'Security Deposit Credited Successfully');
                redirect(base_url('quickkyc/franchise_security_deposit'), true);
            } else {
                $this->session->set_flashdata('error', 'Payment Verification failed..');
                redirect(base_url('quickkyc/franchise_security_deposit'));
            }
        } catch (Exception $e){
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
        }
        
            
    }

    private function getwaypaymentid($order_id = false, $amount= false, $user_id=false, $payment_id=false, $payment_type='security_deposit'){
        
        $res=$this->payment_lib->getidwaypaymentid($order_id, $user_id);
        $this->payment_lib->insertPayuLogs([
            'user_id' => $user_id,
            'function_name' => 'getwaypaymentid',
            'payment_type' => $payment_type,
            'response' => json_encode($res)
        ]);
        if(!empty($res)&& isset($res[0]->id)) {
            $this->Payment_security_deposit_lib->markAsPaymentreceivedPayu($res[0]->id, $payment_id, $amount, $payment_type);
            return true;
        }

        // If not found in payments table and this is a security_deposit, check revenue_payments
        if ($payment_type === 'security_deposit') {
            $this->load->library('revenue_guarantee_lib');
            $this->load->database();
            $this->db->where('gateway_order_id', $order_id);
            if (!empty($user_id)) {
                $this->db->where('user_id', $user_id);
            }
            $q = $this->db->get('revenue_payments');
            $row = $q->row();
            $this->payment_lib->insertPayuLogs([
                'user_id' => $user_id,
                'function_name' => 'getwaypaymentid_revenue_check',
                'payment_type' => $payment_type,
                'response' => json_encode($row)
            ]);
            if (!empty($row) && isset($row->id)) {
                // mark as received via revenue guarantee lib
                $this->revenue_guarantee_lib->markAsPaymentreceived($row->id, $payment_id, $amount);
                return true;
            }
        }

        return false;

    }


    private function payUAuthToken(){
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $this->api_endpoint . 'user/generate-token',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "username": "xb_franchise",
            "password": "SdfqaxKgthu44G"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);
  
        curl_close($curl);
        $res = json_decode($response,true);
        // if ($response == 'success'  && $resphash == $CalcHashString) {
        // }
       
        if($res['status']==true && !empty ($res['data'])){
            return $res['data']['data'];
        }else{
            return false;
        }
    }

    private function payuPaymentStatus($user_id=false, $order_id=false) {
      
        if(!$user_id && !$order_id)
            return false;

        $token=$this->payUAuthToken();

        if (empty($token)) {
            $this->load->library('payment_lib');
            $this->payment_lib->insertPayuLogs([
                'user_id' => $user_id,
                'function_name' => 'AuthToken',
                'response' => $order_id
            ]);
        }

        if(!empty($token)) {
            $data=array(
                "gateway" => "payu",
                "seller_id"=> $user_id,
                "order_id" => $order_id
            );
      
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_endpoint . 'payment/status',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '.$token
            ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $res = json_decode($response, true);
            $this->load->library('payment_lib');
            $this->payment_lib->insertPayuLogs([
                'user_id' => $user_id,
                'function_name' => 'payuPaymentStatus_api',
                'response' => $response
            ]);
            if($res['code']=='200' && !empty($res['data']) ){
                return $res['data'];
            }else{
                return false;
            }
        } else {
            return false;
        }
    }


    function captured($gateway = false)
    {
        if (!$gateway)
            return false;

        $gateway = strtolower($gateway);

        $headers = getallheaders();

        $data = file_get_contents('php://input');
        // $data = file_get_contents('razor_log.json');
        $data_sd = json_decode($data);

        if (!empty($data_sd->payload->payment->entity->description) &&  $data_sd->payload->payment->entity->description == 'Security Deposit'){
            $this->load->library('revenue_guarantee_lib');
            if (!$this->revenue_guarantee_lib->webhookCapturedPayment($gateway, $data, $headers)){
                echo $this->revenue_guarantee_lib->get_error();
            }else{
                echo 'Complete';
            }
        }else if (!$this->Payment_security_deposit_lib->webhookCapturedPayment($gateway, $data, $headers)){
            echo $this->Payment_security_deposit_lib->get_error();
        }else{
            echo 'Complete';
        }
    }



    function response($gateway = false)
    {
        if (!$this->Payment_security_deposit_lib->paymentResponse($gateway)) {
            $this->session->set_flashdata('error', $this->Payment_security_deposit_lib->get_error());
            redirect(base_url('quickkyc/franchise_security_deposit'));
        }

        $this->session->set_flashdata('success', 'Security Deposit Paid Successfully');
        redirect(base_url('quickkyc/franchise_security_deposit'));
    }
}
