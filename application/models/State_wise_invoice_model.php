<?php

class State_wise_invoice_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'invoice';
        $this->cn_table = 'invoice_credits';
        $this->data_table = 'invoice_data';
    }

    function batchInsertInvoiceData($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert_batch($this->data_table, $save);
        return true;
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }

    function insert_credit_note($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->cn_table, $save);
        return $this->db->insert_id();
    }

    function update_credit_note($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update($this->cn_table);
        return true;
    }

    function fetchInvocie($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;


        $this->db->select('i.*,u.recharge_total_amount,u.wallet_limit');

        if (!empty($filter['month'])) {
            $this->db->where('i.month', $filter['month']);
        }

        $this->db->where('i.user_id', $user_id);
        $this->db->join('users as u', 'u.id = i.user_id', 'left');

        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->order_by('i.id', 'desc');

        $q = $this->db->get('invoice as i');
        // print_r($this->db->last_query());    
        // die;
        return $q->result();
    }

    function countInvoice($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;
        $this->db->select('count(*) as total');

        if (!empty($filter['month'])) {
            $this->db->where('invoice.month', $filter['month']);
        }

        $this->db->where('user_id', $user_id);

        $this->db->order_by('invoice.id', 'desc');

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function fetchCreditNotes($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        if (!empty($filter['month'])) {
            $this->db->where('invoice_credits.month', $filter['month']);
        }

        $this->db->where('user_id', $user_id);

        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->order_by('invoice_credits.id', 'desc');

        $q = $this->db->get($this->cn_table);
        return $q->result();
    }

    function countCreditNotes($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;
        $this->db->select('count(*) as total');

        if (!empty($filter['month'])) {
            $this->db->where('invoice_credits.month', $filter['month']);
        }

        $this->db->where('user_id', $user_id);

        $this->db->order_by('invoice_credits.id', 'desc');

        $q = $this->db->get($this->cn_table);

        return $q->row()->total;
    }

    function checkUserInvoiceExists($user_id = false, $month = false, $filter = array())
    {
        if (!$user_id || !$month)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('first_day_month', $filter['start_date']);
        $this->db->where('last_day_month', $filter['end_date']);
        //$this->db->where('order_data', 'ecom');
        //$this->db->where('month', $month);
        $this->db->order_by('invoice.id', 'desc');
        $this->db->limit(1);

        $q = $this->db->get($this->table);
        //  print_r($this->db->last_query());
        //  die;
        return $q->row();
    }

    function checkUserCreditNoteExists($user_id = false, $month = false, $filter = array())
    {
        if (!$user_id || !$month)
            return false;

        $this->db->where('user_id', $user_id);

        $this->db->where('first_day_month', $filter['start_date']);
        $this->db->where('last_day_month', $filter['end_date']);
        //$this->db->where('month', $month);

        $this->db->order_by('id', 'desc');
        $this->db->limit(1);

        $q = $this->db->get($this->cn_table);
        // print_r($this->db->last_query());
        //  die;
        return $q->row();
    }

    function getInvoiceTXNs($user_id = false, $filter = array())
    {

        if (!$user_id)
            return false;

        $this->db->select(
            "w.user_id,"
               
                . "s.courier_billed_weight,"
                . "s.calculated_weight,"
                . "cd.cmp_gstno as gstno,"
                . "cd.cmp_state as cmp_state,"
                . "w.ref_id as shipment_id,"
                . "c.name as courier_name,"
                . "o.order_id,"
                . "o.shipping_city as destination_city,"
                . "o.shipping_state as destination_state,"
                . "o.order_payment_type,"
                . "o.shipping_zip,"
                . "o.shipping_city,"
                . "o.package_weight,"
                . "s.ship_status,"
                . "s.awb_number,"
                . "s.order_type,"
                . "s.charged_weight,"
                . "s.zone as inv_zone,"
                . "s.collectable_amount as collectable_amount,"
                . "s.created as shipment_created,"
                . "s.pickup_time as pickup_date,"
                . "s.rto_date as rto_date,"
                . "wh.city,"
                . "wh.state,"
                . "wh.zip,"
                . "wh.billing_state,"
                . "SUM(COALESCE(CASE when w.type = 'debit' and txn_ref = 'freight' THEN amount END,0)) - SUM(COALESCE(CASE when w.type = 'credit' and txn_ref = 'freight' THEN amount END,0)) as freight_charges,"
                . "SUM(COALESCE(CASE when w.type = 'debit' and txn_ref = 'cod' THEN amount END,0)) - SUM(COALESCE(CASE when w.type = 'credit' and txn_ref = 'cod' THEN amount END,0)) as cod_charges,"
                . "SUM(COALESCE(CASE when w.type = 'debit' and txn_ref = 'rto_freight' THEN amount END,0)) - SUM(COALESCE(CASE when w.type = 'credit' and txn_ref = 'rto_freight' THEN amount END,0)) as rto_freight_charges,"
                . "SUM(COALESCE(CASE when w.type = 'debit' and txn_ref = 'extra_weight' THEN amount END,0)) - SUM(COALESCE(CASE when w.type = 'credit' and txn_ref = 'extra_weight' THEN amount END,0)) as extra_weight_charges,"
                . "SUM(COALESCE(CASE when w.type = 'debit' and txn_ref = 'rto_extra_weight' THEN amount END,0)) - SUM(COALESCE(CASE when w.type = 'credit' and txn_ref = 'rto_extra_weight' THEN amount END,0)) as rto_extra_weight_charges,"
        );

        if (!empty($filter['start_date'])) {

            $this->db->where("w.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("w.created <=", $filter['end_date']);
        }

        $this->db->where('w.user_id', $user_id);

        $this->db->where('w.txn_for', 'shipment');
        $this->db->where('w.ref_id !=', '');
        // $this->db->group_by('wh.state');
        $this->db->group_by('w.ref_id');

        $this->db->join('order_shipping as s', 's.id = w.ref_id', 'left');
        $this->db->join('orders as o', 'o.id = s.order_id', 'left');
        $this->db->join('courier as c', 'c.id = s.courier_id', 'left');
        $this->db->join('warehouse as wh', 'wh.id = s.warehouse_id', 'left');
        $this->db->join('company_details as cd', 'cd.user_id = s.user_id', 'left');
        //$this->db->join('company_details as cd', 'cd.user_id = w.user_id', 'left');
        $this->db->from('wallet_history as w');
        // echo $this->db->get_compiled_select(); 

        // die;
        return $this->db->get_compiled_select();
    }

    function getInvoiceCNByID($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $query = $this->db->get($this->cn_table);
        if ($query->num_rows() == 1)
            return $query->row();

        return FALSE;
    }

    function getcheckDateByInvoice($user_id = false, $month = false, $start_date = false, $end_date = false)
    {
        if (!$user_id || !$month)
            return false;

        $this->db->where('user_id', $user_id);

        $this->db->where('month', $month);
        $this->db->where('first_day_month', $start_date);
        $this->db->where('last_day_month', $end_date);

        $this->db->order_by('invoice.id', 'desc');
        $this->db->limit(1);

        $q = $this->db->get($this->table);
        // print_r($this->db->last_query());    
        // die;
        return $q->row();
    }

    // TAT functionality

    function getByUserList()
    {

        $currentDate =  date("d");
        $time = date("Y-m-d");
        if ($currentDate > 15) {
            $lasMonth =  strtotime(date("Y-m-15", strtotime("first day of previous month", strtotime($time))));  // 1-15 
        } else {
            $lasMonth = strtotime(date("Y-m-27", strtotime("-2 months", strtotime($time)))); /// 16-31
        }

        $this->db->where("first_day_month <=", $lasMonth);
        $this->db->where("last_day_month >=", $lasMonth);

        // $this->db->where('user_id', '6046');  //// remove this line 

        $q = $this->db->get($this->table);
        //print_r($this->db->last_query());  die;
        return $q->result();
    }

    function getRechargeAmountByUserRecord($user_id = false)
    {

        $this->db->select('id, email, is_franchise, recharge_total_amount, block_status');
        $this->db->where('id', $user_id);
        $this->db->where('is_franchise', 'yes');
        $this->db->where('wallet_limit !=', '0');
        $this->db->where('is_rsc', 'no');
        $this->db->limit(1);
        $q = $this->db->get('users');
        return $q->row();
    }

    function updateInvoiceBlockStatus($id = false, $user_id = false)
    {

        if (!$id || !$user_id)
            return false;

        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $this->db->set('block_status', 1, false);
        $this->db->update($this->table);
        return true;
    }

    function updateUserBlockStatus($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('id', $user_id);
        $this->db->set('block_status', 1, false);
        $this->db->update('users');
        return true;
    }

    function getInvoiceAmound($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select('id, total_amount, invoice_total_amount');

        $this->db->where('user_id', $user_id);

        $this->db->order_by('invoice.id', 'desc');
        $this->db->limit(1);

        $q = $this->db->get($this->table);

        return $q->row();
    }

    function getByState($state = false)
    {

        if (!$state)
            return false;

        $this->db->select('id, gstin_number, company_name, address, pincode, city, state');

        $this->db->like('state', strtolower($state), 'both');
        $this->db->limit(1);
        $q = $this->db->get('xb_gst_details');

        return $q->row();
    }

    function getInvoiceByID($id = false)
    {
        if (!$id)
            return false;

        $this->db->select('invoice.*, u.is_franchise, u.is_rsc');
        $this->db->where('invoice.id', $id);
        $this->db->join('users as u', 'u.id = invoice.user_id', 'left');
        $query = $this->db->get($this->table);
        if ($query->num_rows() == 1)
            return $query->row();

        return FALSE;
    }

    function getInvoiceNumberByState($state = false, $user_type = false, $mode = false){

        if (!$state)
            return false;

        $this->db->select('id, invoice_prefix, invoice_no,state');

        $this->db->like('state', strtolower($state), 'both');
        $this->db->where('user_type', $user_type);
        // $this->db->where('type', $order_type);
        $this->db->where('mode', $mode);
        $this->db->where('status', '1');

        $this->db->limit(1);
        $q = $this->db->get('invoice_prefix');
        //print_r($this->db->last_query());  die;

        return $q->row();
    }

    function prefixUpdate($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update('invoice_prefix');
        return true;
    }

}
