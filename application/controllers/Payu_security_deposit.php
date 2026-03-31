<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Payu_security_deposit extends User_controller
{
    protected $webhook_secret = false;
    protected $merchant_key= false;
    protected $salt = false;
    protected $api_endpoint = '';
    public function __construct()
    {
        parent::__construct();
        $this->merchant_key = $this->config->item('payu_merchant_key');
        $this->salt = $this->config->item('payu_salt');
        $this->api_endpoint = $this->config->item('payment_ms_endpoint');
       $this->load->library('Payment_security_deposit_lib');
       $this->load->library('payment_lib');
    }

    function index()
    {
    }
    function checkout(){  
        
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $amount = $this->input->post('amount');
            $minimum_amount = 100; // minimum for security deposit
            
            // Force security_deposit only for this controller
            $payment_type = 'security_deposit';
            $product_info = 'Security Deposit';
            
            if ($amount >= $minimum_amount) {
       
                    $this->load->library('user_lib');
                    $user = $this->user_lib->getByID($this->user->user_id);
                
                
                    $amount =  $this->input->post('amount'); 
                    $amount = round($amount,2);
                    $customer_name = $this->input->post('firstname'); 
                    $customer_emial = $this->input->post('email'); 
                    $customer_mobile = $this->input->post('phone'); 

                    $MERCHANT_KEY = $this->merchant_key; 
                    $SALT = $this->salt; 
                
                    $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);

                        //optional udf values 
                        $udf1 = '';
                        $udf2 = '';
                        $udf3 = '';
                        $udf4 = '';
                        $udf5 = '';
                        
                        $payment_id=$this->create_payment_payu($txnid, $amount, $payment_type);
                       
                       
                        $getOrder_id=$this->getpaymentid($payment_id, $user->id);
                        
                        // Check if payment ID was retrieved successfully
                        if (empty($getOrder_id) || !isset($getOrder_id->gateway_order_id) || !isset($getOrder_id->id)) {
                            $this->load->library('payment_lib');
                            $this->payment_lib->insertPayuLogs([
                                'user_id' => $user->id,
                                'function_name' => 'checkout_getpaymentid_failed',
                                'payment_type' => $payment_type,
                                'response' => json_encode(['payment_id' => $payment_id, 'result' => $getOrder_id])
                            ]);
                            $this->session->set_flashdata('error', 'Failed to retrieve payment information.');
                            redirect(base_url('quickkyc/franchise_security_deposit'));
                        }
                        
                        // Pass payment_type to hashcode function for API creation
                        $hashdata = $this->hashcode($amount,$customer_name,$customer_emial,$getOrder_id->gateway_order_id,$user->id,'FPU_'.$getOrder_id->id, $payment_type);

                        // If API failed or returned incomplete data, log and stop before rendering confirmation
                        if (empty($hashdata) || !is_array($hashdata) || empty($hashdata['hash']) || empty($hashdata['payment_id']) || empty($hashdata['amount'])) {
                            $this->load->library('payment_lib');
                            $this->payment_lib->insertPayuLogs([
                                'user_id' => !empty($user->id) ? $user->id : ($this->user->user_id ?? 0),
                                'function_name' => 'hashcode_failed',
                                'payment_type' => $payment_type,
                                'response' => json_encode($hashdata)
                            ]);
                            $this->session->set_flashdata('error', 'Payment initiation failed: missing required fields (txnid, amount or hash).');
                            redirect(base_url('quickkyc/franchise_security_deposit'));
                        }

                        $hash = $hashdata['hash'];
                        $txnid = $hashdata['payment_id'];
                        $amount = $hashdata['amount'];
                        $udf1 = isset($hashdata['udf1']) ? $hashdata['udf1'] : '';
                        $udf2 = isset($hashdata['udf2']) ? $hashdata['udf2'] : '';
                        $udf3 = isset($hashdata['udf3']) ? $hashdata['udf3'] : '';
                        $udf4 = isset($hashdata['udf4']) ? $hashdata['udf4'] : '';
                        $udf5 = isset($hashdata['udf5']) ? $hashdata['udf5'] : '';

                        $success = $this->input->post('surl'); 
                        $fail =$this->input->post('furl'); 
                
                        $data = array(
                            'mkey' => $MERCHANT_KEY,
                            'tid' => $txnid,
                            'hash' => $hash,
                            'amount' => $amount,           
                            'name' => $customer_name,
                            'productinfo' => $product_info,
                            'mailid' => $customer_emial,
                            'phoneno' => $customer_mobile,
                            'action' => $this->config->item('payu_url'),
                            'sucess' => $success,
                            'failure' => $fail,
                            'payment_type' => $payment_type,
                            'udf1' => $udf1,
                            'udf2' => $udf2,
                            'udf3' => $udf3,
                            'udf4' => $udf4,
                            'udf5' => $udf5,
                        );
                    
                    } else {
                        $this->session->set_flashdata('error', 'Minimum Security Deposit Amount is Rs.100');
                        redirect(base_url('quickkyc/franchise_security_deposit'));
                    }
                } else {
                 
                    $this->session->set_flashdata('error', 'Payment Verification failed..');
                    redirect(base_url('quickkyc/franchise_security_deposit'));
                }
            $this->load->view('/payu/confirmation_secrity_deposit', $data);

    }
    function create_payment_payu($order_id=false, $amount = false, $payment_type = 'security_deposit')
    {
        $amount = $this->input->post('amount');
        $amount = round($amount,2);
        
        $minimum_amount = 100; // security_deposit minimum
        
        if ($amount >= $minimum_amount) {
            // Always create security_deposit in revenue_payments table
            $this->load->library('revenue_guarantee_lib');
            $payment_id = $this->revenue_guarantee_lib->createUserPaymentPayu($this->user->user_id, $amount, 1, $order_id);
            return $payment_id;
        } else {
            $this->data['json'] = array('error' => 'Minimum Security Deposit is Rs.100');
        }
        return false;
  
    }

    function status(){
        $status = $this->input->post('status');
        $firstname = $this->input->post('firstname');
        $amount = $this->input->post('amount');
        $txnid = $this->input->post('txnid');
        $posted_hash = $this->input->post('hash');
        $key = $this->input->post('key');
        $productinfo = $this->input->post('productinfo');
        $email = $this->input->post('email');
        $payment_type = 'security_deposit'; // Always security_deposit for this controller
        $salt = $this->salt;

        $this->load->library('payment_lib');
        $this->payment_lib->insertPayuLogs([
            'user_id' => $this->input->post('udf2') ?? 1,
            'function_name' => 'status',
            'payment_type' => $payment_type,
            'response' => json_encode($this->input->post())
        ]);
      
          if ($status == 'success') {
            $res = $this->verifyPaymentPayu($this->input->post('udf2'),$this->input->post('udf1'),$txnid,$amount, $payment_type);
          }elseif($status == 'Failure'){
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
          }elseif($status == 'Pending'){
            $this->session->set_flashdata('error', 'Payment Pending..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
          }else{
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
          }
    }
    function failed(){
        $this->session->set_flashdata('error', 'Payment Verification failed..');
        redirect(base_url('quickkyc/franchise_security_deposit'));

    }

    function verifyPaymentPayu($user_id=false, $order_id=false, $txnid = false, $amount = false, $payment_type = 'security_deposit')
    {
        if(!$user_id || !$order_id || !$txnid || !$amount)
            return false;

        try {
            if(!$res = $this->payuPaymentStatus($user_id, $order_id)) {
                $this->session->set_flashdata('error', 'Payment Verification failed..');
                redirect(base_url('quickkyc/franchise_security_deposit'));
            }
            $this->load->library('payment_lib');
            $this->payment_lib->insertPayuLogs([
                'user_id' => $user_id,
                'function_name' => 'verifyPaymentPayu',
                'payment_type' => $payment_type,
                'response' => json_encode($res)
            ]);
            
            if($this->getwaypaymentid($order_id,$amount,$user_id,$res['payment_id'], $payment_type)){
                $this->session->set_flashdata('success', 'Security Deposit Credited Successfully');
                redirect(base_url('quickkyc/franchise_security_deposit'));
            } else {
                $this->session->set_flashdata('error', 'Payment Verification failed..');
                redirect(base_url('quickkyc/franchise_security_deposit'));
            }
        } catch (Exception $e){
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('quickkyc/franchise_security_deposit'));
        }
        
            
    }

    function verifyPayment($key,$salt,$txnid,$status, $amount)
    {
                $command = "verify_payment"; //mandatory parameter
                
                $hash_str = $key  . '|' . $command . '|' . $txnid . '|' . $salt ;
                $hash = strtolower(hash('sha512', $hash_str)); //generate hash for verify payment request

                $r = array('key' => $key , 'hash' =>$hash , 'var1' => $txnid, 'command' => $command);
                    
                $qs= http_build_query($r);
              
            
                //for test
                $wsUrl = "https://test.payu.in/merchant/postservice.php?form=2";
                
                try 
                {       
                    $c = curl_init();
                    curl_setopt($c, CURLOPT_URL, $wsUrl);
                    curl_setopt($c, CURLOPT_POST, 1);
                    curl_setopt($c, CURLOPT_POSTFIELDS, $qs);
                    curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 30);
                    curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($c, CURLOPT_SSLVERSION, 6); //TLS 1.2 mandatory
                    curl_setopt($c, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, 0);
                    $o = curl_exec($c);
                    if (curl_errno($c)) {
                        $sad = curl_error($c);
                        throw new Exception($sad);
                    }
                    curl_close($c);
   
                    $response = json_decode($o,true);
                    
                 
                  
                    
                    if(isset($response['status']))
                    {
                       
                        // response is in Json format. Use the transaction_detailspart for status
                        $response = $response['transaction_details'];
                        $response = $response[$txnid];
                        //$response =$response['mihpayid'];
                      
                       // $mihpayid = $response[$txnid]['mihpayid'];
   

                        
                
                       
          
                        
                        if($response['status'] == $status){ //payment response status and verify status matched
                            $this->getwaypaymentid($txnid,$amount,$this->user->user_id,$response['mihpayid']);
                            $this->session->set_flashdata('success', 'Security deposit credited Successfully');
                            redirect(base_url('quickkyc/franchise_security_deposit'));
                        }
                        else{
                            $this->session->set_flashdata('error', 'Payment Verification failed..');
                            redirect(base_url('quickkyc/franchise_security_deposit'));
                        }
                    }
                    else {
                        $this->session->set_flashdata('error', 'Payment Verification failed..');
                        redirect(base_url('quickkyc/franchise_security_deposit'));
                    }
                }
                catch (Exception $e){
                    $this->session->set_flashdata('error', 'Payment Verification failed..');
                    redirect(base_url('quickkyc/franchise_security_deposit'));
                }
    }

    function getpaymentid($payment_id = false, $user_id=false){
        // For security deposits, query revenue_payments table instead of payments table
        $this->load->database();
        $this->db->where('id', $payment_id);
        $this->db->where('user_id', $user_id);
        $q = $this->db->get('revenue_payments');
        $res = $q->result();
       // pr($res[0]->id,1);
        if (!empty($res) && is_array($res) && isset($res[0])) {
            return $res[0];
        }
        return false;

    }

    function getwaypaymentid($order_id = false, $amount= false, $user_id=false, $payment_id=false, $payment_type='security_deposit'){
    
        // For security_deposit, always check revenue_payments table
        $this->load->library('Payment_security_deposit_lib');
        $this->load->library('payment_lib');
        $this->load->library('Revenue_guarantee_lib');
        $this->load->database();
        
        $this->db->where('gateway_order_id', $order_id);
        if (!empty($user_id)) {
            $this->db->where('user_id', $user_id);
        }
        $q = $this->db->get('revenue_payments');
        $row = $q->row();
        
        $this->payment_lib->insertPayuLogs([
            'user_id' => $user_id,
            'function_name' => 'getwaypaymentid_security_deposit',
            'payment_type' => 'security_deposit',
            'response' => json_encode($row)
        ]);
        
        if (!empty($row) && isset($row->id)) {
            // mark as received via revenue guarantee lib
            $this->revenue_guarantee_lib->markAsPaymentreceived($row->id, $payment_id, $amount);
            return true;
        }

        return false;

    }

    function hashcode($amt=false,$fname=false, $email=false, $order_id=false, $user_id,$additional_id=false, $payment_type = 'security_deposit' ){
        $token=$this->payUAuthToken();
        if(!empty($token)){
             // Always Security Deposit for this controller
             $productinfo = 'Security Deposit';
             
             $data=array(
                    "gateway" => "payu",
                    "amount"=> $amt,
                    "productinfo" => $productinfo,
                    "firstname" => $fname,
                    "email"=>  $email,
                    "seller_id"=> $user_id,
                    "order_id" => $order_id,
                    "additional_id" => $additional_id,
                    "payment_type" => $payment_type
                );
          
                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => $this->api_endpoint . 'payment/create',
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

                // capture raw response for debugging
                $raw_response = $response;
                curl_close($curl);
                $res = json_decode($raw_response, true);

                if (is_array($res) && isset($res['code']) && $res['code'] == '200' && !empty($res['data'])) {
                    return $res['data'];
                } else {
                    return false;
                }


        }
       
     
    }

    function payUAuthToken(){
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

    function payuPaymentStatus($user_id=false, $order_id=false) {

        if(!$user_id && !$order_id)
            return false;

        $token=$this->payUAuthToken();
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


}