<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Wallet_lib extends MY_lib
{

    var $user_id = false;
    var $amount = false;
    var $type = 'debit';
    var $notes = false;
    var $ref_id = '0';
    var $txn_for = false;
    var $txn_ref = false;

    public function __construct($config = array())
    {
        parent::__construct();
        if (!empty($config['user_id']))
            $this->user_id = $config['user_id'];

        $this->CI->load->model('wallet_model');
        //$this->CI->load->model('User_logs_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->wallet_model, $method)) {
            throw new Exception('Undefined method wallet_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->wallet_model, $method], $arguments);
    }

    function setUserID($user_id = false)
    {
        $this->user_id = $user_id;
    }

    function setAmount($amount = false)
    {
        $this->amount = $amount;
    }

    function setTransactionType($type = false)
    {
        $this->type = $type;
    }

    function setNotes($note = false)
    {
        $this->notes = $note;
    }

    function setTxnFor($for = false)
    {
        $this->txn_for = $for;
    }

    function setRefID($id = false)
    {
        $this->ref_id = $id;
    }
   
    // new 
    function setShipmentId($id = false)
    {
        $this->shipment_id = $id;
    }

    function setTxnRef($ref = false)
    {
        $this->txn_ref = $ref;
    }

    function creditDebitWallet()
    {
        if (!$this->user_id)
            return false;

        $amount = round($this->amount, 2);

        if ($amount <= 0)
            return false;

        $this->CI->load->library('user_lib');

        if (!in_array($this->type, array('credit', 'debit')))
            return false;

        $this->CI->user_lib->credit_debit_wallet($this->user_id, $amount, $this->type);

        $user = $this->CI->user_lib->getByID($this->user_id);

        //  add and sub for user 
        if (in_array(trim($this->txn_for), array('recharge', 'neft', 'volume', 'rechargepayu'))){
            if($this->type == 'credit'){
                $data['recharge_total_amount'] = $user->recharge_total_amount + $amount;
                
            }else if($this->type == 'debit'){
                $data['recharge_total_amount'] = $user->recharge_total_amount - $amount;
            }

            $this->CI->user_lib->add_sub_recharge_invoice_amount($this->user_id, $data);
            do_action('check_user_block', $this->user_id);
        }


        $after_wallet = $user->wallet_balance;
       
         $sid = isset($this->shipment_id) ? $this->shipment_id : '';

         if(isset($sid) && !empty($sid)){
            $notes = $this->notes.'#@'.$sid;
            $ref_id = $sid;
         }else{
            $notes = $this->notes;
            $ref_id = trim($this->ref_id);
         }

        $history = array(
            'user_id' => $this->user_id,
            'amount' => round($amount, 2),
            'balance_after' => round($after_wallet, 2),
            'type' => $this->type,
            'notes' => $notes,
            'ref_id' => $ref_id,
            'txn_for' => trim($this->txn_for),
            'txn_ref' => trim($this->txn_ref),
        ); 

        $history_id = $this->insert_history($history);
        
        do_action('wallet.txn', $history_id);
        switch (trim($this->txn_for)) {
            case 'recharge':
            case 'neft':
            case 'cod':
            case 'volume':
                do_action('user.wallet_recharged', $this->user_id);
                break;
            default:
        }
        return $history_id;
    }

    function getWalletBalance($user_id = false)
    {
        if (!$this->user_id && !$user_id)
            return false;

        if ($user_id)
            $this->user_id = $user_id;

        $this->CI->load->library('user_lib');
        if (!$user = $this->CI->user_lib->getByID($this->user_id))
            return false;

        return $user->wallet_balance;
    }

    function checkUserCanShip($user_id = false)
    {
        $this->CI->load->library('user_lib');
        //get user wallet balance
        if (!$user = $this->CI->user_lib->getByID($user_id))
            return false;
            
        $wallatBalance = $user->wallet_balance - $user->wallet_limit;
        if($wallatBalance < '100')
        {
            return false;
        }
        else
        {
            return true;
        }
    }

    function checkUserWalletBalance($user_id = false, $cost = false )
    {
        $this->CI->load->library('user_lib');
        //get user wallet balance
        if (!$user = $this->CI->user_lib->getByID($user_id))
            return false;

        $wallatBalance = $user->wallet_balance - $user->wallet_limit + 100; 
        
        if($wallatBalance >= $cost){
            return true;
        }else{
            return false;
        }
    }

    // For TAT
    function checkUserByTatStatus($user_id = false)
    {

        $this->CI->load->library('user_lib');
        //get user wallet balance
        if (!$user = $this->CI->user_lib->getBlockStatusById($user_id))
            return false;
         
        if($user->block_status)
        {
            return false;
        }
        else
        {
            return true;
        }
    }

    function getMessageBillingBlockStatus(){

        $day  = date('d');

        $time = strtotime(date("Y/m/d"));
        $start_date = date("Y-m-d H:i:s", strtotime('first day of -2 month',mktime(00,00,00)));
        $last_date_month = date("Y-m-d H:i:s", strtotime('last day of -2 month',mktime(23,59,59)));
        
        if($day >= 15){
            $start_date = date("Y-m-d H:i:s", strtotime('first day of -1 month',mktime(00,00,00)));
            $first	 = date('d',strtotime($start_date));
            $last  	 = date("d M", strtotime('+14 days 23:59:59',strtotime($start_date)));
            $current = date("15S F",$time);
        }else{
           
            $first   = date("d", strtotime('+15 days 23:59:59',strtotime($start_date)));
            $last 	 = date("d M",strtotime($last_date_month));
            $current = date("jS F",strtotime('last day of last month',mktime(23,59,59)));
            
        }
        
         return  $test = "Please make sure the invoice dated ".$first."-".$last." is paid before ".$current." to avoid stopping booking services. Please contact to support team.";
        
    }


    function checkAwbNumberByChildIds($child_id = false,$awb_number)
    {

        $this->CI->load->library('user_lib');
        //get awb number by child id 
        if (!$user = $this->CI->user_lib->getAwbNumberByChildId($child_id,$awb_number)){
            return false;
        }
        else
        {
            return true;
        }
    }

    function CheckOrderAmountCollectableLessThan($order = array()){

        if(!$order)
            return false;
        
        if(strtolower($order->order_payment_type) == 'cod' && $order->collectable_amount > $order->order_amount){
            return false;
        }else{
            return true;
        }
    }

    function getMessageCollectableLess(){
        return "Collectable amount should be less than or equal to order amount";
    }

    function checkB2bUserWalletBalance($user_id = false, $cost = false )
    {
        $this->CI->load->library('user_lib');
        //get user wallet balance
        if (!$user = $this->CI->user_lib->getByID($user_id))
            return false;

        $wallatBalance = $user->wallet_balance - $user->wallet_limit + 500; 
        
        if($wallatBalance >= $cost){
            return true;
        }else{
            return false;
        }
    }

}
