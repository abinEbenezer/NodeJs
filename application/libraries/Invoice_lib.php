<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Invoice_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('invoice_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->invoice_model, $method)) {
            throw new Exception('Undefined method invoice_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->invoice_model, $method], $arguments);
    }

    function sendInvoiceEmail($invoice_id = false)
    {
        if (!$invoice_id)
            return false;

        $invoice = $this->getByID($invoice_id);

        if (empty($invoice))
            return false;

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($invoice->user_id);

        $this->CI->load->library('email_lib');
        $email = new Email_lib();
        $email->attach(array('assets/invoice/' . $invoice->csv_file, 'assets/invoice/' . $invoice->pdf_file));

        $email->to($user->email);
        $email->set_bcc($this->CI->config->item('invoice_email_bcc'));


        $email->subject("Xpressbess Invoice No. XB/{$invoice->id}");
        $email->message($this->CI->load->view('emails/send_invoice', array('invoice' => $invoice, 'user' => $user), true));
        $email->send();

        return true;
    }

    function sendInvoiceCreditNoteEmail($invoice_id = false)
    {
        if (!$invoice_id)
            return false;

        $invoice = $this->getInvoiceCNByID($invoice_id);

        if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) { 
            if($invoice->is_franchise =='yes' && $invoice->is_rsc =='no'){
               
                $invoice_no ='BB/M/FCN/';
            }else if($invoice->is_franchise =='yes' && $invoice->is_rsc =='yes'){
                $invoice_no ='BB/M/RCN/';
            }else{
                $invoice_no='BB/MH/WCN/';
            }
        }else{
            $invoice_no='BB/MH/WCN/';
        }


        // $invoice_no = 'BB/MH/WCN/';
        // if($invoice->id >= 980)
        // {
        //     $invoice_no= 'BB/MH/WCN/';
        // }
        // else
        // {
        //     $invoice_no = 'BB/MH/FCN/';
        // }
        
        // if($invoice->order_data=='ecom'){
        //     $invoice_no='BLS/MH/WE/';
        // }
        // else if($invoice->order_data=='cargo'){
        //     $invoice_no='BLS/MH/WC/';
        // }else{
        //     $invoice_no='BLS/MH/WE/';
        // }

        if (empty($invoice))
            return false;

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($invoice->user_id);

        $this->CI->load->library('email_lib');
        $email = new Email_lib();
        $email->attach(array('assets/invoice/' . $invoice->csv_file, 'assets/invoice/' . $invoice->pdf_file));

        $email->to($user->email);
        $email->set_bcc($this->CI->config->item('invoice_email_bcc'));


        $email->subject("Xpressbess Credit Note No. {$invoice_no}{$invoice->id}");
        $email->message($this->CI->load->view('emails/send_invoice_credit_note', array('invoice' => $invoice, 'user' => $user), true));
        $email->send();

        return true;
    }

    // TAT functionality 

    function getUserListLastMonthInvoice(){
        
        $userListBylastMonth = $this->getByUserList();

        if(empty($userListBylastMonth))
            return false;

        foreach($userListBylastMonth as $key => $user_lists){

            $getRechargeAmountByUser = $this->getRechargeAmountByUserRecord($user_lists->user_id);

            if($getRechargeAmountByUser->wallet_limit < 0){
                    $this->block_status($user_lists,$getRechargeAmountByUser);
            }

            if($getRechargeAmountByUser->wallet_limit >= 0 && $getRechargeAmountByUser->cl_status =='1'){
                $this->block_status($user_lists,$getRechargeAmountByUser);
            }
          
        }
      
    }

    function block_status($user_lists = array(),$getRechargeAmountByUser =array()){

        if(empty($user_lists) && empty($getRechargeAmountByUser))
            return false;

        if ($getRechargeAmountByUser->recharge_total_amount < $user_lists->invoice_total_amount) {
            $this->updateInvoiceBlockStatus($user_lists->id, $user_lists->user_id);
            $this->updateUserBlockStatus($user_lists->user_id);
        }

    }
    
}
