<?php

class Invoice_model extends MY_model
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


        $this->db->select('i.*,u.recharge_total_amount,u.wallet_limit,u.is_franchise,u.is_rsc, iuw.wallet_balance');

        if (!empty($filter['month'])) {
            $this->db->where('i.month', $filter['month']);
        }

        $this->db->where('i.user_id', $user_id);
        $this->db->join('users as u', 'u.id = i.user_id', 'left');
        $this->db->join('invoice_user_wallet as iuw', 'iuw.user_id = i.user_id', 'left');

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

        $this->db->select('cn.*,u.is_franchise,u.is_rsc');

        if (!empty($filter['month'])) {
            $this->db->where('cn.month', $filter['month']);
        }

        $this->db->where('user_id', $user_id);
        $this->db->join('users as u', 'u.id = cn.user_id', 'left');

        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->order_by('cn.id', 'desc');

        $q = $this->db->get('invoice_credits as cn');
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

    function checkUserInvoiceExists($user_id = false, $month = false,$filter=array())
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

    function checkUserCreditNoteExists($user_id = false, $month = false,$filter=array())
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
                . "w.ref_id as shipment_id,"
                . "c.name as courier_name,"
                . "o.order_id,"
                . "o.shipping_city as destination_city,"
                . "o.shipping_state as destination_state,"
                . "o.order_payment_type,"
                . "o.shipping_zip,"
                . "o.shipping_city,"
                . "o.package_weight,"
                . "o.created as order_created,"
                . "s.ship_status,"
                . "s.awb_number,"
                . "s.order_type,"
                . "s.charged_weight,"
                . "s.zone as inv_zone,"
                . "s.created as shipping_created,"
                . "wh.city,"
                . "wh.state,"
                . "wh.zip,"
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
        $this->db->group_by('w.ref_id');
         
        $this->db->join('order_shipping as s', 's.id = w.ref_id', 'left');
        $this->db->join('orders as o', 'o.id = s.order_id', 'left');
        $this->db->join('courier as c', 'c.id = s.courier_id', 'left');
        $this->db->join('warehouse as wh', 'wh.id = s.warehouse_id', 'left');
        $this->db->from('wallet_history as w');
        // echo $this->db->get_compiled_select(); 
       
        // die;
        return $this->db->get_compiled_select();
    }

    function getInvoiceCNByID($id = false)
    {
        if (!$id)
            return false;

        $this->db->select('invoice_credits.*, u.is_franchise, u.is_rsc');
        $this->db->where('invoice_credits.id', $id);
        $this->db->join('users as u', 'u.id = invoice_credits.user_id', 'left');
        $query = $this->db->get($this->cn_table);
        if ($query->num_rows() == 1)
            return $query->row();

        return FALSE;
    }

    function getcheckDateByInvoice($user_id =false, $month =false, $start_date =false, $end_date =false){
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

     function getByUserList(){

       $currentDate =  date("d");
       $time = date("Y-m-d");
       if($currentDate > 15){
             $lasMonth =  strtotime(date("Y-m-15",strtotime("first day of previous month",strtotime($time))));  // 1-15 
       }else{
             $lasMonth = strtotime(date("Y-m-27", strtotime("-2 months",strtotime($time)))); /// 16-31
       }

       $this->db->where("first_day_month <=", $lasMonth);
       $this->db->where("last_day_month >=", $lasMonth);

      // $this->db->where('user_id', '6046');  //// remove this line 

       $q = $this->db->get($this->table);
      //print_r($this->db->last_query());  die;
       return $q->result();  

    }

    function getRechargeAmountByUserRecord($user_id = false){

        $this->db->select('id, email, wallet_limit, is_franchise, recharge_total_amount, block_status, cl_status');
        $this->db->where('id', $user_id);
        $this->db->where('is_franchise', 'yes');
        // $this->db->where('wallet_limit !=', '0');
        $this->db->where('is_rsc','no');
        $this->db->limit(1);
        $q = $this->db->get('users');
        return $q->row();

    }

    function updateInvoiceBlockStatus($id = false, $user_id = false){

        if (!$id || !$user_id)
            return false;

        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $this->db->set('block_status', 1, false);
        $this->db->update($this->table);
        return true;

    }

    function updateUserBlockStatus($user_id = false){
            if (!$user_id)
                 return false;

            $this->db->where('id', $user_id);
            $this->db->set('block_status', 1, false);
            $this->db->update('users');
            return true;
    }

    function getInvoiceAmound($user_id = false){
        if (!$user_id)
            return false;

        $this->db->select('id, total_amount, invoice_total_amount');

        $this->db->where('user_id', $user_id);

        $this->db->order_by('invoice.id', 'desc');
        $this->db->limit(1);

        $q = $this->db->get($this->table);

        return $q->row();
    }


    function getUserListLastMayMonthInvoiceInvoiceAmountTotal($user_id = false){
          error_reporting(E_ALL & ~E_NOTICE);
        //   $user_arr = $userid;
 
        // $array_unic  = array_unique($user_arr);
        $this->db->select('id, user_id, total_amount, invoice_total_amount');
        // $this->db->where("first_day_month <=", 1655365823);
        // $this->db->where("last_day_month >=", 1651343400);

        $this->db->where_in('user_id', $user_id);

        $q = $this->db->get($this->table);

        $datas = $q->result();  
// pr($datas,1);
              
        foreach($datas as $key => $data){

                echo $data->user_id.'<br />';
             
                    if($key == 0){
                        
                        $total_amount = $data->total_amount;
                        $invoice_total_amount = $data->invoice_total_amount;
                        $final_amount = $data->invoice_total_amount + $data->total_amount;
            
                        $this->db->where('id', $data->id);
                        $this->db->where('user_id', $data->user_id);
                        $this->db->set('invoice_total_amount', $final_amount, false);
                        $this->db->update($this->table);

                    }else{
                        
                        $temp = $datas[$key-1]->id; 
 
                        $this->db->select('id, user_id, total_amount, invoice_total_amount');         
                        $this->db->where('id', $temp);  //// remove this line 
                        $this->db->where('user_id', $data->user_id);
                        $q = $this->db->get($this->table);
                        $single = $q->row();  

                        $final_amount = $single->invoice_total_amount + $data->total_amount;
            
                        $this->db->where('id', $data->id);
                        $this->db->where('user_id', $data->user_id);
                        $this->db->set('invoice_total_amount', $final_amount);
                        $this->db->update($this->table);

                    }
            
        }

        return true;
       
    }

    function getAllIncoice($limit = false){
    
        $this->db->select('id, user_id, csv_file, pdf_file');
        $this->db->where('invoice.file_info_pdf IS null');
        $this->db->order_by('invoice.id', 'desc');
        $this->db->limit($limit);
        $q = $this->db->get($this->table);
       
        return $q->result();  
    }

    function getAllCn(){
        
        $this->db->select('id, user_id, csv_file, pdf_file');
        $this->db->order_by('id', 'desc');
        // $this->db->limit(1);
        $q = $this->db->get($this->cn_table);
        return $q->result();  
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

 
    function getAllUserByInvoiceMonth($user_id = false, $month = false, $start_date = false,    $end_date = false){
        
        if(!empty($user_id))
            $this->db->where("user_id", $user_id);

            
        $this->db->where("month", $month);
        $this->db->where("first_day_month", $start_date);
        $this->db->where("last_day_month", $end_date);
        $this->db->where('wallet_balance >', '0');
        $this->db->group_by('user_id');
        $q = $this->db->get('invoice_topay_log');
        // print_r($this->db->last_query());  die;

        return $q->result();  
    }


    function resetUsersTotalRecharge($user_id = false){
    
        if (!$user_id)
            return false;

        $this->db->where('id', $user_id);
        $this->db->set('recharge_total_amount',0);
        $this->db->update('users');
        return TRUE;
    }

     // delete invoice 
     function getInvoiceData($user_id = false, $start_date = false, $end_date = false, $month = false,  $invoice_no = false) {

        if (!$user_id)
              return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('first_day_month >=', $start_date);
        $this->db->where('last_day_month <=', $end_date);
        $this->db->where('month', $month);
        if(!empty($invoice_no)){
            $this->db->where('invoice_no', str_replace('-','/',$invoice_no));
        }
        $q = $this->db->get($this->table);

    //  print_r($this->db->last_query());  die;
     return $q->result();  

    }


    function getCreditNoteData($user_id = false,  $start_date = false, $end_date = false, $month = false,  $invoice_no = false) {

        if (!$user_id)
              return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('first_day_month >=', $start_date);
        $this->db->where('last_day_month <=', $end_date);
        $this->db->where('month', $month);
        if(!empty($invoice_no)){
            $this->db->where('invoice_credit_no', str_replace('-','/',$invoice_no));
        }
        $q = $this->db->get($this->cn_table);

        return $q->result();  

    }

    function deleteInvoiceData($id = false, $type = false)
    {
        if (!$id && !$type)
            return false;

        $this->db->where('ref_id', $id);
        $this->db->where('type', $type);
        $this->db->delete($this->data_table);
        return true;
    }

    function getInvoiceDelete($user_id = false, $start_date = false, $end_date = false, $month = false, $invoice_no = false){

        if (!$user_id && !$start_date && !$end_date)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('first_day_month >=', $start_date);
        $this->db->where('last_day_month <=', $end_date);
        $this->db->where('month', $month);
        if(!empty($invoice_no)){
            $this->db->where('invoice_no', str_replace('-','/',$invoice_no));
        }
        $this->db->delete($this->table);
        return true;
    }


    function getCreditNoteDelete($user_id = false, $start_date = false, $end_date = false, $month = false, $invoice_no = false){

        if (!$user_id && !$start_date && !$end_date)
            return false;


        $this->db->where('user_id', $user_id);
        $this->db->where('first_day_month >=', $start_date);
        $this->db->where('last_day_month <=', $end_date);
        $this->db->where('month', $month);
        if(!empty($invoice_no)){
            $this->db->where('invoice_credit_no', str_replace('-','/',$invoice_no));
        }
        $this->db->delete($this->cn_table);
        return true;
    }

}
