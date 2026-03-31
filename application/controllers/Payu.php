<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Payu extends User_controller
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
       // $this->load->library('payment_lib');
    }

    function index()
    {
    }
    // function checkoutu(){
        
    //     $this->load->library('form_validation');
    //     $config = array(
    //         array(
    //             'field' => 'amount',
    //             'label' => 'Amount',
    //             'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
    //         ),
    //     );
    //     $this->form_validation->set_rules($config);
    //     if ($this->form_validation->run()) {
    //         $amount = $this->input->post('amount');
    //         if ($amount >= 200) {
    //             $this->load->library('user_lib');
    //             $user = $this->user_lib->getByID($this->user->user_id);
    //                 $product_info = 'Reachare Wallet';
    //                  $customer_name = $this->input->post('name');
    //                 $customer_emial =$this->input->post('email');
    //                 $customer_mobile = $this->input->post('phone');
    //                 $MERCHANT_KEY = $this->merchant_key; 
    //                  $SALT = $this->salt;  
    //                 $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
    //                    //optional udf values 
    //                    $udf1 = '';
    //                    $udf2 = '';
    //                    $udf3 = '';
    //                    $udf4 = '';
    //                    $udf5 = '';
    //                    $hashstring = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' . $product_info . '|' . $customer_name . '|' . $customer_emial . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $SALT;
    //                    $hash = strtolower(hash('sha512', $hashstring));
    //                    $success = base_url() . 'payu/status';
    //                    $fail = base_url() . 'payu/status';
    //                    $payment_id=$this->create_payment_payu($txnid, $amount);
    //                    $getOrder_id=$this->getpaymentid($payment_id, $user->id);
    //                    $data = array(
    //                     'mkey' => $MERCHANT_KEY,
    //                     'tid' => $txnid,
    //                     'hash' => $hash,
    //                     'amount' => $amount,           
    //                     'name' => $customer_name,
    //                     'productinfo' => $product_info,
    //                     'mailid' => $customer_emial,
    //                     'phoneno' => $customer_mobile,
    //                     'action' => $this->config->item('payu_url'),
    //                     'sucess' => $success,
    //                     'failure' => $fail,
                        
                    
    //                 );
    //                    $this->load->view('/payu/confirmation', $data);
    //                 $this->data['json'] = array(
    //                     'success' => array(
    //                         'payment_id' => $payment_id,
    //                         'amount'=>  $amount,
    //                         'order_id' => $getOrder_id->gateway_order_id,
    //                         'taxid' => $txnid,
    //                         'hash' => $hash,
    //                     )
    //                 );
                    

    //         }else {
    //             $this->data['json'] = array('error' => 'Minimum Recharge Amount is Rs.200');
    //         }

    //     }else {
    //             $this->data['json'] = array('error' => strip_tags(validation_errors()));
    //     }
    //     $this->layout(false, 'json');
    // }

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
            if ($amount >= 200) {
       
                    $this->load->library('user_lib');
                    $user = $this->user_lib->getByID($this->user->user_id);
                
                
                    $amount =  $this->input->post('amount'); 
                    $amount = round($amount,2);
                    $product_info = 'Wallet Recharge';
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
                        // $hashstring = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' . $product_info . '|' . $customer_name . '|' . $customer_emial . '|' . $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 . '||||||' . $SALT;
                        // $hash = strtolower(hash('sha512', $hashstring));
                        $payment_id=$this->create_payment_payu($txnid, $amount);
                        $getOrder_id=$this->getpaymentid($payment_id, $user->id);

                        $hashdata = $this->hashcode($amount,$customer_name,$customer_emial,$getOrder_id->gateway_order_id,$user->id,'FPU_'.$getOrder_id->id);

                        $hash = $hashdata['hash'];
                        $txnid = $hashdata['payment_id'];
                        $amount = $hashdata['amount'];
                        $udf1 = $hashdata['udf1'];
                        $udf2 = $hashdata['udf2'];
                        $udf3 = $hashdata['udf3'];
                        $udf4 = $hashdata['udf4'];
                        $udf5 = $hashdata['udf5'];
                        
                        // $order_id=substr(hash('sha256', mt_rand() . microtime()), 0, 20);

                        //  $hashdata = $this->hashcode($amount,$customer_name,$customer_emial, $order_id,$user->id);
                        
                        //  //$txnid ='';
                        //  if(!empty($hashdata['payment_id'])){
                        //     $txnid = $hashdata['payment_id'];
                        //  }
                        //  //$hash='';
                        //  if(!empty($hashdata['hash'])){
                        //         $hash = $hashdata['hash'];
                        //  }
                 

                        // $hash = $this->hashcode($amount,$customer_name,$customer_emial,$getOrder_id->gateway_order_id,$user->id);
                        // echo $hash;
                        // $success = 'http://localhost/payu/success.php';  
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

                            'udf1' => $udf1,
                            'udf2' => $udf2,
                            'udf3' => $udf3,
                            'udf4' => $udf4,
                            'udf5' => $udf5,
                            
                        
                        );
                    
                    } else {
                      
                        $this->session->set_flashdata('error', 'Minimum Recharge Amount is Rs.200');
                        redirect(base_url('dash'));
                    }
                } else {
                 
                    $this->session->set_flashdata('error', 'Payment Verification failed..');
                    redirect(base_url('dash'));
                }
            $this->load->view('/payu/confirmation', $data);

    }
    function create_payment_payu($order_id=false, $amount = false)
    {
       
          

            $amount = $this->input->post('amount');
            $amount = round($amount,2);
            if ($amount >= 200) {


                $this->load->library('payment_lib');
                //$order_id = $this->payment_lib->OrderPaymentcreatePayu($this->user->account_id, $amount);
             
                $payment_id = $this->payment_lib->createUserPaymentPayu($this->user->user_id, $amount, $order_id);
                return $payment_id;

            } else {
              
                $this->data['json'] = array('error' => 'Minimum Recharge Amount is Rs.200');
            }
            return true;
      
        //$this->layout(false, 'json');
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
        $salt = $this->salt; //  Your salt
        // $add = $this->input->post('additionalCharges');
        // If (isset($add)) {
        //     $additionalCharges = $this->input->post('additionalCharges');
        //     $retHashSeq = $additionalCharges . '|' . $salt . '|' . $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;
        // } else {

        //     $retHashSeq = $salt . '|' . $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;
        // }
        //   $data['hash'] = hash("sha512", $retHashSeq);
        //   $data['amount'] = $amount;
        //   $data['txnid'] = $txnid;
        //   $data['posted_hash'] = $posted_hash;
        //   $data['status'] = $status;

        $this->load->library('payment_lib');
        $this->payment_lib->insertPayuLogs([
            'user_id' => $this->input->post('udf2') ?? 1,
            'function_name' => 'status',
            'response' => json_encode($this->input->post())
        ]);
      
          if ($status == 'success') {
        
            // $res=$this->verifyPayment($this->merchant_key, $this->salt, $txnid, $status, $amount);

            $res = $this->verifyPaymentPayu($this->input->post('udf2'),$this->input->post('udf1'),$txnid,$amount);

          
            
          }elseif($status == 'Failure'){
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('dash'));
          }elseif($status == 'Pending'){
            $this->session->set_flashdata('error', 'Payment Pending..');
            redirect(base_url('dash'));
          }else{
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('dash'));
            //echo "Transaction Successful, Hash Verified...Payment Verification failed...";
          }
          //pr($data);
    }
    function failed(){
        $this->session->set_flashdata('error', 'Payment Verification failed..');
        redirect(base_url('dash'));

    }

    function verifyPaymentPayu($user_id=false, $order_id=false, $txnid = false, $amount = false)
    {
        if(!$user_id || !$order_id || !$txnid || !$amount)
            return false;

        try {
            if(!$res = $this->payuPaymentStatus($user_id, $order_id)) {
                $this->session->set_flashdata('error', 'Payment Verification failed..');
                redirect(base_url('dash'));
            }
            $this->load->library('payment_lib');
            $this->payment_lib->insertPayuLogs([
                'user_id' => $user_id,
                'function_name' => 'verifyPaymentPayu',
                'response' => json_encode($res)
            ]);
            if($this->getwaypaymentid($order_id,$amount,$user_id,$res['payment_id'])){
                $this->session->set_flashdata('success', 'Wallet Credited Successfully');
                redirect(base_url('dash'));
            } else {
                $this->session->set_flashdata('error', 'Payment Verification failed..');
                redirect(base_url('dash'));
            }
        } catch (Exception $e){
            $this->session->set_flashdata('error', 'Payment Verification failed..');
            redirect(base_url('dash'));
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
                            $this->session->set_flashdata('success', 'Wallet Credited Successfully');
                            redirect(base_url('dash'));
                        }
                        else{
                            $this->session->set_flashdata('error', 'Payment Verification failed..');
                            redirect(base_url('dash'));
                        }
                    }
                    else {
                        $this->session->set_flashdata('error', 'Payment Verification failed..');
                        redirect(base_url('dash'));
                    }
                }
                catch (Exception $e){
                    $this->session->set_flashdata('error', 'Payment Verification failed..');
                    redirect(base_url('dash'));
                }
    }

    function getpaymentid($payment_id = false, $user_id=false){
        $this->load->library('payment_lib');
        $res=$this->payment_lib->getPaymentId($payment_id, $user_id);
       // pr($res[0]->id,1);
        return $res[0];

    }

    function getwaypaymentid($order_id = false, $amount= false, $user_id=false, $payment_id=false){
    
        $this->load->library('payment_lib');
        $res=$this->payment_lib->getidwaypaymentid($order_id, $user_id);
        $this->payment_lib->insertPayuLogs([
            'user_id' => $user_id,
            'function_name' => 'getwaypaymentid',
            'response' => json_encode($res)
        ]);
        if(!empty($res)&& isset($res[0]->id)) {
            $this->payment_lib->markAsPaymentreceivedPayu($res[0]->id, $payment_id, $amount);
            return true;
        }

        return false;

    }

    function hashcode($amt=false,$fname=false, $email=false, $order_id=false, $user_id,$additional_id=false ){
        $token=$this->payUAuthToken();
        if(!empty($token)){
             $data=array(
                    "gateway" => "payu",
                    "amount"=> $amt,
                    "productinfo" => "Wallet Recharge",
                    "firstname" => $fname,
                    "email"=>  $email,
                    "seller_id"=> $user_id,
                    "order_id" => $order_id,
                    "additional_id" => $additional_id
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

                curl_close($curl);
                $res = json_decode($response, true);
                if($res['code']=='200' && !empty($res['data']) ){
                    return $res['data'];
                }else{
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