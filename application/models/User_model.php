<?php

class User_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->tag_table = 'user_tags';
        $this->table = 'users';
        $this->is_child_account = $this->session->userdata('user_info')->is_child ?? 0; 
        $this->invoice_user_wallet = 'invoice_user_wallet';
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = date("Y-m-d H:i:s");
        $save['modified'] = date("Y-m-d H:i:s");

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $save['modified'] = date("Y-m-d H:i:s");

        $this->db->where('id', $id);
        $this->db->update($this->table, $save);
        return true;
    }

    function getByEmail($email = false)
    {
        if (!$email) {
            $this->error = 'Invalid Email';
            return false;
        }
        $this->db->where('email', $email);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $user = $q->row();
        return !empty($user) ? $user : FALSE;
    }

    function getByMobile($mobile = false)
    {
        if (!$mobile) {
            $this->error = 'Invalid Mobile';
            return false;
        }
        $this->db->where('phone', $mobile);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $user = $q->row();
        return !empty($user) ? $user : FALSE;
    }

    function userByEmailPassword($email = false, $password = false)
    {
        if (!$email || !$password)
            return false;

        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function savePassword($id = false, $password = false)
    {
        if (!$id || !$password)
            return false;

        $this->db->where('id', $id);
        $this->db->set('password', $password);
        $this->db->update($this->table);
        return true;
    }

    function getChildUsers($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('parent_id', $user_id);
        $this->db->order_by('created', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function credit_debit_wallet($user_id = false, $amount = 0, $type = false)
    {
        if (!$user_id || $amount <= 0 || !$type)
            return false;

        $this->db->where('id', $user_id);
        if ($type == 'credit')
            $this->db->set('wallet_balance', "round(wallet_balance+{$amount},2)", FALSE);
        if ($type == 'debit')
            $this->db->set('wallet_balance', "round(wallet_balance-{$amount},2)", FALSE);

        $this->db->update($this->table);
        return true;
    }

    function hold_release_remittance($user_id = false, $amount = 0, $type = false)
    {

        if (!$user_id || $amount <= 0 || !$type)
            return false;

        $this->db->where('id', $user_id);
        if ($type == 'hold')
            $this->db->set('remittance_on_hold_amount', "round(remittance_on_hold_amount+{$amount},2)", FALSE);
            
        if ($type == 'release')
            $this->db->set('remittance_on_hold_amount', "GREATEST(round(remittance_on_hold_amount-{$amount},2),0)", FALSE);

        $this->db->update($this->table);
        return true;
    }


    function getSubUsers($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;



        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->where('users.parent_client', $user_id);

        $q = $this->db->get($this->table);

        // /echo $this->db->last_query();

        return $q->result();
    }


    function countSubUsers($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('count(DISTINCT users.id) as total');


        $this->db->where('users.parent_client', $user_id);


        $q = $this->db->get($this->table);

        // /echo $this->db->last_query();

        return $q->row()->total;
    }

    function singleuserview($id)
    {
        $this->db->select("users.*,users.id as sellerid,warehouse.name,warehouse.contact_name,warehouse.email as warehouse_email, warehouse.address_1,warehouse.address_2,warehouse.city,warehouse.state,warehouse.gst_number,warehouse.phone as pickupcell,warehouse.zip,warehouse.hide_label_address,company_details.*,referral_rate.*,users.account_manager_id as manager_id, admin_users.fname as manager_fname, admin_users.lname as manager_lname, users.sale_manager_id as sale_id, admin_sales_users.fname as sale_fname, admin_sales_users.lname as sale_lname");
        $this->db->where('users.id', $id);
        $this->db->join('warehouse', 'warehouse.user_id = users.id', 'left');
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
        $this->db->join('referral_rate', 'referral_rate.user_id = users.id', 'left');
        $this->db->join("(
            SELECT    id,fname, lname 
             FROM      users
            where is_admin = '1'
        ) admin_users", 'admin_users.id = users.account_manager_id', 'left');
        $this->db->join("(
            SELECT    id,fname, lname 
             FROM      users
            where is_admin = '1'
        ) admin_sales_users", 'admin_sales_users.id = users.sale_manager_id', 'left');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function credit_debit_wallet_limit($user_id = false, $amount = 0, $type = false)
    {
        if (!$user_id || $amount <= 0 || !$type)
            return false;

        $this->db->where('id', $user_id);
        if ($type == 'credit') {
            $this->db->set('wallet_limit', "round(wallet_limit-{$amount},2)", FALSE);
        } else if ($type == 'debit') {
            $this->db->set('wallet_limit', "round(wallet_limit+{$amount},2)", FALSE);
        }

        $this->db->update($this->table);
        return true;
    }


    function userByEmailPasswordfranchise($email = false, $password = false)
    {
        if (!$email || !$password)
            return false;
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $this->db->where('is_franchise', 'yes');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function userByEmailPasswordfranchisetest($userid = false)
    {
        // if (!$email || !$password)
        //     return false;
        $this->db->where('id', $userid);
       // $this->db->where('password', $password);
        $this->db->where('is_franchise', 'yes');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }
    
    function updateusersdata($userid, $user_data)
    {
        $this->db->where('id', $userid);
        $this->db->update($this->table, $user_data);
        return true;

    }

    function get_companyName($user_id = false)
    {
        $this->db->select("users.company_name,users.is_franchise");        
        $this->db->where('users.id', $user_id);
        $q = $this->db->get($this->table);    
        return $q->result();

    }

    function checkcmprecord($userid = false) {
        if (!$userid)
            return false;
        $this->db->select("company_details.*,users.*");
        $this->db->where('company_details.user_id', $userid);
        $this->db->join('users', 'users.id = company_details.user_id', 'left');
        $q = $this->db->get('company_details');
        return $q->row();
    }

    
    function get_companyAddress($user_id = false)
    {
        $this->db->select("users.company_name,company_details.cmp_address,company_details.cmp_city,company_details.cmp_state,company_details.cmp_pincode,company_details.cmp_phone");        
        $this->db->where('company_details.user_id', $user_id);
        $this->db->join('users', 'users.id = company_details.user_id', 'left');
        $q = $this->db->get('company_details');    
        return $q->result();

    }

    //  TAt functionality

    function getAmountForTat($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select("users.recharge_total_amount");        
        $this->db->where('users.id', $user_id);
        $q = $this->db->get($this->table); 
        $row = $q->row();
        return !empty($row) ? $row : FALSE;   

    }

    function updateUserForTatAmount($user_id = false, $tAmount = false){

        if (!$user_id || empty($tAmount))
            return false;

        $save = array( 
            'recharge_total_amount'      => $tAmount , 
            'modified'       => date("Y-m-d H:i:s")
        );

        $this->db->where('id', $user_id);
        $this->db->update($this->table, $save);
        return true;

    }

    function getBlockStatusById($user_id = false){

        $this->db->select("id,is_franchise,recharge_total_amount,block_status");
        $this->db->group_start();
        $this->db->where('is_franchise', 'yes');
        $this->db->or_where('login_role', '1');
        $this->db->group_end();
        $this->db->where('id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();

    }

    // unblock tat in recharge

    function add_sub_recharge_invoice_amount($user_id = false, $save = array())
    {   
        if (empty($user_id))
            return false;

        // if(!$arrInvoiceAmount = $this->getBlockInvoiceAmountByUserId($user_id,$save))
        //     return false;
        $arrInvoiceAmount = array( 
            'recharge_total_amount' =>$save['recharge_total_amount'],
            // 'block_status'   => 0, 
            'modified'       => date("Y-m-d H:i:s")
        );
        $this->db->set($arrInvoiceAmount);
        $this->db->where('id', $user_id);
        return $this->db->update($this->table);
    }

    function getBlockInvoiceAmountByUserId($user_id = false, $data = array()){

        // $getInvoiceAmount = $this->getInvoiceAmountByUserId($user_id);
        $invoice_sellers_amount = $this->sellerUnblockByPreDate($user_id);
       
        // if(!$invoice_sellers_amount)
            return $save = array( 
                    'recharge_total_amount' =>$data['recharge_total_amount'],
                    // 'block_status'   => 0, 
                    'modified'       => date("Y-m-d H:i:s")
                );

        // if($data['recharge_total_amount'] >= $invoice_sellers_amount){
           
        //         $save = array( 
        //             'recharge_total_amount' =>$data['recharge_total_amount'],
        //             'block_status'   => 0, 
        //             'modified'       => date("Y-m-d H:i:s")
        //         );

        //     }else{
        //         $save = array(
        //             'recharge_total_amount' =>$data['recharge_total_amount'],
        //             'block_status'   => 1, 
        //             // 'block_status'   => 0, 
        //             'modified'       => date("Y-m-d H:i:s")
        //         );
        //     }
            // return $save;
       
    }

    function getInvoiceAmountByUserId($user_id = false){

            $this->db->select("id,user_id,invoice_total_amount,block_status");
            $this->db->where('block_status', 1);
            $this->db->where('user_id', $user_id);
            $this->db->order_by('invoice.id', 'desc');
            $this->db->limit(1);
            $q = $this->db->get('invoice');
            return $q->row();

    }
 
    function countByAwbNumberID($user_id = false, $filter = array()){

        if (!$user_id)
            return false;

        $this->db->select('count(awbl.courier_id) as total');

        if (!empty($filter['courier_type'])) {
            if ($filter['courier_type'] == 'b2c') {
                $this->db->where_in('franchise_courier.api_field_6', array($filter['courier_type'], 'b2c_heavey'));
            } else {
                $this->db->where('franchise_courier.api_field_6', $filter['courier_type']);
            }
        }

        if (!empty($filter['courier_mode'])) {
            $this->db->where('franchise_courier.api_field_7', $filter['courier_mode']);
        }
       
        if (!empty($filter['consigner_id'])) {
            $this->db->where('awbl.user_child_id', $filter['consigner_id']);
        }

        if($this->is_child_account == 0){
            if ($filter['awb_type'] == 'allocated') {
                $this->db->where('awbl.user_child_id !=', 0);
            }else if($filter['awb_type'] == 'unallocated'){
                $this->db->where('awbl.user_child_id', 0);
            }
        }else{
            $this->db->where('awbl.user_child_id', $this->is_child_account);
        }

        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('awbl.used', '0');

        $this->db->join('franchise_courier', 'franchise_courier.courier_id = awbl.courier_id', 'LEFT');

        
        if ($filter['courier_type'] == 'b2c') {
            $q = $this->db->get('awb_list awbl');
        }else{
            $q = $this->db->get('cargo_awb_list awbl');
        }
        // print_r($this->db->last_query());    
        // die;
        return $q->row()->total;
    }

    function fetchByChildIDAwbLists($user_id = false, $limit = 50, $offset = 0, $filter = array()){

        if (!$user_id)
        return false;

        $this->db->select("awbl.id,franchise_courier.api_field_7,awbl.awb_number,awbl.user_child_id,customer_user.fname,customer_user.lname,customer_user.username,customer_user.phone");

        if (!empty($filter['courier_type'])) {
            if ($filter['courier_type'] == 'b2c') {
                $this->db->where_in('franchise_courier.api_field_6', array($filter['courier_type'], 'b2c_heavey'));
            } else {
                $this->db->where('franchise_courier.api_field_6', $filter['courier_type']);
            }
        }

        if (!empty($filter['courier_mode'])) {
            $this->db->where('franchise_courier.api_field_7', $filter['courier_mode']);
        }

        if (!empty($filter['consigner_id'])) {
            $this->db->where('awbl.user_child_id', $filter['consigner_id']);
        }

        if($this->is_child_account == 0){
            if ($filter['awb_type'] == 'allocated') {
                $this->db->where('awbl.user_child_id !=', 0);
            }else if($filter['awb_type'] == 'unallocated'){
                $this->db->where('awbl.user_child_id', 0);
            }
        }else{
            $this->db->where('awbl.user_child_id', $this->is_child_account);
        }

        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('awbl.used', '0');

        $this->db->limit($limit);
        $this->db->offset($offset);


        $this->db->order_by('awbl.id', 'asc');

        $this->db->join('franchise_courier', 'franchise_courier.courier_id = awbl.courier_id', 'LEFT');
        $this->db->join('customer_user', 'customer_user.id = awbl.user_child_id', 'LEFT');

        if ($filter['courier_type'] == 'b2c') {
            $q = $this->db->get('awb_list awbl');
        }else{
            $q = $this->db->get('cargo_awb_list awbl');
        }
       

        // print_r($this->db->last_query());     
        // die;
        return $q->result();

    }

    function updateAwbNumberByIds($id = false, $courier_type = false, $save = array())
    {
        if (!$id || !$courier_type || empty($save))
            return false;

        $this->db->where('id', $id);
        if($courier_type == 'b2c')
             $this->db->update('awb_list', $save);
        else if ($courier_type == 'b2b')
             $this->db->update('cargo_awb_list', $save);

        return true;
    }

    function exportAwbNumberByUSerID($user_id = false, $filter = array()){

        if (!$user_id)
        return false;

        $this->db->select("awbl.id,franchise_courier.api_field_7,awbl.awb_number,customer_user.fname,customer_user.lname,customer_user.username,customer_user.phone");

        if (!empty($filter['courier_type'])) {
            if ($filter['courier_type'] == 'b2c') {
                $this->db->where_in('franchise_courier.api_field_6', array($filter['courier_type'], 'b2c_heavey'));
            } else {
                $this->db->where('franchise_courier.api_field_6', $filter['courier_type']);
            }
        }

        if (!empty($filter['courier_mode'])) {
            $this->db->where('franchise_courier.api_field_7', $filter['courier_mode']);
        }

        if (!empty($filter['consigner_id'])) {
            $this->db->where('awbl.user_child_id', $filter['consigner_id']);
        }

        if($this->is_child_account == 0){
            if ($filter['awb_type'] == 'allocated') {
                $this->db->where('awbl.user_child_id !=', 0);
            }else if($filter['awb_type'] == 'unallocated'){
                $this->db->where('awbl.user_child_id', 0);
            }
        }else{
            $this->db->where('awbl.user_child_id', $this->is_child_account);
        }

        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('awbl.used', '0');

        $this->db->order_by('awbl.id', 'asc');

        $this->db->join('franchise_courier', 'franchise_courier.courier_id = awbl.courier_id', 'LEFT');
        $this->db->join('customer_user', 'customer_user.id = awbl.user_child_id', 'LEFT');

        if ($filter['courier_type'] == 'b2c') {
            $q = $this->db->get('awb_list awbl');
        }else{
            $q = $this->db->get('cargo_awb_list awbl');
        }
        
         
        // print_r($this->db->last_query());     
        // die;
        return $q->result();
    }


    function getAwbNumberByChildId($child_id = false, $awb_number){

        $this->db->select("awb_number");
        $this->db->where('used', '0');
        $this->db->where('user_child_id', $child_id);
        $this->db->where('awb_number', $awb_number);
        $this->db->limit(1);
        $q = $this->db->get('awb_list');
        // print_r($this->db->last_query());    
        // die;
        return $q->row();

    }

    function userByEmailAndId($user_id = false, $email = false)
    {
        if (!$email || !$user_id)
            return false;
        $this->db->select("is_franchise");    
        $this->db->where('id', $user_id);
        $this->db->where('email', $email);
        
        $this->db->limit(1);
        $q = $this->db->get($this->table);
       
        return $q->row();
    }

    function sellerUnblockByPreDate($user_id = false){

        $day = date('d');

        if($day < 15){
            $month = date('M Y', strtotime("last day of -2 month"));
            // $last_date = strtotime("last day of previous  month",mktime(23,59,59)); 
            $last_date = strtotime("last day of -2 month", mktime(23,59,59)); 
            $everyMonth16Date = strtotime(date('Y-m-16 00:00:00',$last_date));
            $start_date = $everyMonth16Date;
            $end_date =  $last_date;
        }else{
            $month = date('M Y', strtotime("last month"));
            $start_date = strtotime("first day of last month midnight");
            $end_date = strtotime('+14 days 23:59:59',$start_date);

        }

        $lastMonthInovoices = $this->getLastMonthInovoiceCheeck($user_id, $month, $start_date, $end_date);

        $total_invoince_amount_last_month = 0;
        if (!empty($lastMonthInovoices)) {
            $total_invoince_amount_last_month = array_sum(array_column($lastMonthInovoices, 'wallet_balance'));
        }
        return $total_invoince_amount_last_month;


    }

    
    function getLastMonthInovoiceCheeck($user_id = false ,$month = false, $start_date = false, $end_date=false){

        $this->db->select("id,user_id,invoice_amount,wallet_balance");
        $this->db->where('month', $month);
        $this->db->where('first_day_month', $start_date);
        $this->db->where('last_day_month', $end_date);
        $this->db->where('wallet_balance >', '0');
        $this->db->where('user_id', $user_id);
        $q = $this->db->get('invoice_topay_log');
        return $q->result();

    }

    function getUsersToPayLogs($user_id = false){

        $this->db->select("*");
        // $this->db->where('month', $month);
        // $this->db->where('first_day_month', $start_date);
        // $this->db->where('last_day_month', $end_date);
        // $this->db->where('wallet_balance >', '0');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'ASC');
        $q = $this->db->get('invoice_topay_log');
        return $q->result();
    }

    

    function getLastBalance($user_id = false){

        $this->db->select("users.recharge_total_amount, invoice_user_wallet.wallet_balance, invoice_user_wallet.total_recharge as previous_recharge");
        // $this->db->where('month', $month);
        // $this->db->where('first_day_month', $start_date);
        // $this->db->where('last_day_month', $end_date);
        // $this->db->where('wallet_balance >', '0');
        $this->db->where('invoice_user_wallet.user_id', $user_id);
        $this->db->order_by('invoice_user_wallet.id', 'desc');
        $this->db->join('users', 'users.id = invoice_user_wallet.user_id', 'left');
        $q = $this->db->get($this->invoice_user_wallet);
        return $q->row();
    }

    function batchUpdate($save = array(), $key='id')
    {
        if (empty($save))
            return false;
        $this->db->update_batch('invoice_topay_log', $save, $key);
        return true;
    }

    function update_user_otp($user_id,$update)
    {
        if (empty($user_id))
            return false;

        $this->db->where('id', $user_id);
        $this->db->update($this->table,$update);
        return true;
    }

    function get_user_otp($user_id)
    {
        $this->db->where('id',$user_id);
        $this->db->select('login_otp,email,created');
        $q = $this->db->get($this->table);
        $user = $q->row();
        return $user;
    }

     //  add tags
 
     function getAllTags($user_id = false, $user_tags = '')
     {
         if (!$user_id)
             return false;
 
	         $this->db->select('tag');
 
         if (!empty($user_tags)) {
             $this->db->where_in('tag', $user_tags);
         }
 
         return $this->db->get($this->tag_table)->result();
     }
 
     function insertUserTag($save = array())
     {
         if (empty($save))
             return false;
 
         $this->db->insert($this->tag_table, $save);
         return $this->db->insert_id();
     }

     function getUserListFilter($user_id = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
         if (!empty($user_id)) {
             $this->db->where_in('users.id', $user_id);
         }
         $this->db->group_by('users.id');
         $this->db->order_by("users.fname", "asc");
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
}
