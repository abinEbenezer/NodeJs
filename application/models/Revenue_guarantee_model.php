<?php

class Revenue_guarantee_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'revenue_payments';
        $this->neft_table = 'revenue_neft_payments';
        $this->guarentee_docs_table = 'guarentee_docs';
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

    function saveNeftPayment($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->neft_table, $save);
        return $this->db->insert_id();
    }

    function getRevenueNeftPaymentLogs($user_id = false, $id = false) {
        if (empty($user_id))
            return false;

        if($id != '') { $this->db->where('id', $id); }
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->neft_table);
        return $q->result();
    }

    function updateRevenueNeftPayment($save = array(), $id = false) {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->neft_table);
        return true;
    }

    function getOnlinePaymentLog($user_id = false)
    {
        if (empty($user_id))
            return false;


        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getBankGuaranteeDocs($user_id = false, $id = false) {
        if (empty($user_id))
            return false;

        if($id != '') { $this->db->where('id', $id); }
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->guarentee_docs_table);
        return $q->result();
    }
}

?>