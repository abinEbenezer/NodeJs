<?php

class Payment_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'payments';
        $this->neft_table = 'neft_payments';
    }

    function insert($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array()) {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return true;
    }

    function markAsPaid($id = false, $gateway_id = false) {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->set('paid', '1');

        if ($gateway_id)
            $this->db->set('gateway_payment_id', $gateway_id);

        $this->db->update($this->table);
        return true;
    }

    function getPaymentId($payment_id= false,  $user_id = false){
    
        $this->db->where('user_id', $user_id);
    

        $this->db->where('id', $payment_id);
        $q = $this->db->get($this->table);
        return $q->result();

    }

    function getidwaypaymentid($getway= false,  $user_id = false){

        $this->db->where('user_id', $user_id);
        

        // $this->db->where('gateway_order_id', 'FPU_'.$getway);
        $this->db->where('gateway_order_id', $getway);
        $q = $this->db->get($this->table);
        return $q->result();

    }

    function saveNeftPayment($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->neft_table, $save);
        return $this->db->insert_id();
    }

    function saveRazorpayPaymentLogs($save = array()) {
        if (empty($save))
            return false;

        $save['created_at'] = time();

        $this->db->insert('razorpay_logs', $save);
        return $this->db->insert_id();
    }

    function insertPayuLogs($save = array()) {
        if (empty($save))
            return false;

        $this->db->insert('payu_logs', $save);
        return $this->db->insert_id();
    }

      // PayU
        function getUnpaidDataByPayU($user_id =  false){

        $this->db->select('*');

        if($user_id){
            $this->db->where('user_id', $user_id);
        }else{
            $this->db->where('DATE(FROM_UNIXTIME(created))', date('Y-m-d'));
            $this->db->where('created <', time() - (5 * 60));
        }
        $this->db->where('paid', '0');
        $this->db->where('gateway', 'payu');
     
        $this->db->order_by('created', 'desc');
        $q = $this->db->get($this->table);
        //  echo $this->db->last_query();
        // die();
        return $result = $q->result_array();
    
    }

}

?>