<?php
 
 class Fba_user_model extends MY_model
 {
 
     public function __construct()
     {
         parent::__construct();
         $this->table = 'users';
         $this->channel_table = 'user_channels';
         $this->company_table = 'company_details';
         $this->wallet_history_table = 'wallet_history';
         $this->user_notes_table = 'user_notes';
         $this->freeze_remittance_table = 'freeze_remittance';
     }
 
 
     function getUserList($account_manager_id = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name,users.is_franchise");
         $this->db->where('parent_id', '0');
         $this->db->where_in('users.verified', ['1', '3']);
         $this->db->order_by("users.fname", "asc");
         if ($account_manager_id)
             $this->db->where('account_manager_id', $account_manager_id);
 
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function getUserListForpayment($account_manager_id = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
         $this->db->where('users.is_franchise', 'no');
         $this->db->where_in('users.verified', ['1', '3']);
         $this->db->order_by("users.fname", "asc");
         if ($account_manager_id)
             $this->db->where('account_manager_id', $account_manager_id);
 
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function getUserListForInvoice()
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name, is_admin");
         $this->db->where('parent_id', '0');
         $this->db->where('is_franchise', 'no');
         $this->db->order_by("users.id", "asc");
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function getUserprocessList($account_manager_id = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
         $this->db->where('verified', '0');
         $this->db->order_by("users.fname", "asc");
 
         if ($account_manager_id)
             $this->db->where('account_manager_id', $account_manager_id);
 
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function getUserjunkList($account_manager_id = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
         $this->db->where('verified', '2');
         $this->db->order_by("users.fname", "asc");
         if ($account_manager_id)
             $this->db->where('account_manager_id', $account_manager_id);
 
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function fetchByUserID($limit = 50, $offset = 0, $filter = array())
     {
         $this->db->select("users.*,warehouse.name,warehouse.address_1,warehouse.address_2,warehouse.city,warehouse.state,
 		warehouse.gst_number,warehouse.phone as pickupcell,warehouse.zip,user_channels.channel, group_concat(user_channels.channel_name),user_channels.api_field_1, users.account_manager_id as manager_id, admin_users.fname as manager_fname, admin_users.lname as manager_lname, users.sale_manager_id as sale_id, admin_sales_users.fname as sale_fname, admin_sales_users.lname as sale_lname,freeze_remittance.reason_freeze_remittance,freeze_remittance.reason_freeze_remark,users.remittance_transfer,users.cod_hybrid_status,my_contract_zonal.hub_zone_name as zonal_head_name");
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where_in('users.id', array_map('intval', $filter['id']));
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['manager_id'])) {
             $this->db->where_in('users.account_manager_id', array_map('intval', $filter['manager_id']));
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['sale_manager_id'])) {
             $this->db->where_in('users.sale_manager_id', array_map('intval', $filter['sale_manager_id']));
         }
 
         if (!empty($filter['pricing_plan'])) {
             $this->db->where('users.pricing_plan', $filter['pricing_plan']);
         }
 
         if (!empty($filter['support_category'])) {
             $this->db->where_in('users.support_category', $filter['support_category']);
         }
         if (!empty($filter['lead_source'])) {
             $this->db->where('users.lead_source', $filter['lead_source']);
         }
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         if (!empty($filter['remittance_frequency'])) {
             $this->db->where('users.remittance_transfer', $filter['remittance_frequency']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         if (!empty($filter['bank_details'])) {
             if ($filter['bank_details'] == 'bankdetails') {
                 $this->db->where('company_details.cmp_accntholder !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
                 $this->db->where('company_details.cmp_acctype !=', '');
                 $this->db->where('company_details.cmp_bankname !=', '');
                 $this->db->where('company_details.cmp_bankbranch !=', '');
                 $this->db->where('company_details.cmp_accifsc !=', '');
                 $this->db->where('company_details.cmp_chequeimg !=', '');
             } elseif ($filter['bank_details'] == 'nocancelcheque') {
                 $this->db->where('company_details.cmp_chequeimg', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['kyc_done'])) {
             if ($filter['kyc_done'] == 'yes') {
                 $this->db->where('company_details.companytype !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
         if (!empty($filter['login_role'])) {
             $this->db->where('users.login_role', $filter['login_role']);
         }
         if (!empty($filter['recharge_status'])) {
             if ($filter['recharge_status'] == 'yes')
                 $this->db->where('users.wallet_balance >', '0');
             else
                 $this->db->where('users.wallet_balance', '0');
         }
         if (!empty($filter['status']) && $filter['status'] == 'process') {
             $this->db->where('users.parent_id', '0');
             $this->db->where('users.verified', '0');
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) &&  $filter['status'] == 'seller') {
             $this->db->where('users.parent_id !=', '0');
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'junk') {
             $this->db->where('users.parent_id', '0');
             $this->db->where('users.verified', '2');
             $this->db->where('users.is_admin !=', '1');
         }
 
         if (!empty($filter['status']) && $filter['status'] == 'active') {
             $this->db->where('users.parent_id', '0');
             $this->db->where_in('users.verified', ['1', '3']);
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'Xpressbees Employees') {
             $this->db->where('users.is_admin', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'franchise') {
             $this->db->where('users.is_franchise', 'yes');
         }
         if (!empty($filter['block_status'])) {
             if($filter['block_status'] == 'yes'){
                 $block_status = '1';
             }else{
                 $block_status = '0';
             }
             $this->db->where('users.block_status', $block_status);
         }
         if (!empty($filter['cl_status'])) {
             if($filter['cl_status'] == 'yes'){
                 $cl_status = '1';
             }else{
                 $cl_status = '0';
             }
             $this->db->where('users.cl_status', $cl_status);
         }
 
         if (!empty($filter['franchise_pricing_plan'])) {
             $this->db->where('users.franchise_pricing_plan', $filter['franchise_pricing_plan']);
         }
 
         if (!empty($filter['tags'])) {
             $this->db->where(" (find_in_set('{$filter['tags']}', users.applied_tags))");
         }
         
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->order_by('created', 'desc');
         $this->db->group_by('users.id');
         $this->db->join('warehouse', 'warehouse.user_id = users.id', 'left');
         $this->db->join('user_channels', 'user_channels.user_id = users.id', 'left');
         $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
         $this->db->join('my_contract_zonal', 'my_contract_zonal.state = company_details.cmp_state', 'left');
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
         $q = $this->db->get($this->table);
         //echo $this->db->last_query();die;
         return $q->result();
     }
 
     function countByUserID($filter = array())
     {
         
         $this->db->select('count(*) as total');
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where_in('users.id', $filter['id']);
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['manager_id'])) {
             $this->db->where_in('users.account_manager_id', array_map('intval', $filter['manager_id']));
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['sale_manager_id'])) {
             $this->db->where_in('users.sale_manager_id', array_map('intval', $filter['sale_manager_id']));
         }
 
         if (!empty($filter['pricing_plan'])) {
             $this->db->where('users.pricing_plan', $filter['pricing_plan']);
         }
         if (!empty($filter['support_category'])) {
             $this->db->where_in('users.support_category', $filter['support_category']);
         }
         if (!empty($filter['lead_source'])) {
             $this->db->where('users.lead_source', $filter['lead_source']);
         }
         if (!empty($filter['block_status'])) {
             if($filter['block_status'] == 'yes'){
                 $block_status = '1';
             }else{
                 $block_status = '0';
             }
             $this->db->where('users.block_status', $block_status);
         }
         if (!empty($filter['cl_status'])) {
             if($filter['cl_status'] == 'yes'){
                 $cl_status = '1';
             }else{
                 $cl_status = '0';
             }
             $this->db->where('users.cl_status', $cl_status);
         }
 
         if (!empty($filter['franchise_pricing_plan'])) {
             $this->db->where('users.franchise_pricing_plan', $filter['franchise_pricing_plan']);
         }
 
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         if (!empty($filter['bank_details'])) {
             if ($filter['bank_details'] == 'bankdetails') {
                 $this->db->where('company_details.cmp_accntholder !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
                 $this->db->where('company_details.cmp_acctype !=', '');
                 $this->db->where('company_details.cmp_bankname !=', '');
                 $this->db->where('company_details.cmp_bankbranch !=', '');
                 $this->db->where('company_details.cmp_accifsc !=', '');
                 $this->db->where('company_details.cmp_chequeimg !=', '');
             } elseif ($filter['bank_details'] == 'nocancelcheque') {
                 $this->db->where('company_details.cmp_chequeimg', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['kyc_done'])) {
             if ($filter['kyc_done'] == 'yes') {
                 $this->db->where('company_details.companytype !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
 
         if (!empty($filter['login_role'])) {
             $this->db->where('users.login_role', $filter['login_role']);
         }
 
         if (!empty($filter['recharge_status'])) {
             if ($filter['recharge_status'] == 'yes')
                 $this->db->where('users.wallet_balance >', '0');
             else
                 $this->db->where('users.wallet_balance', '0');
         }
         if (!empty($filter['status']) && $filter['status'] == 'process') {
             $this->db->where('users.parent_id', '0');
             $this->db->where('users.verified', '0');
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) &&  $filter['status'] == 'seller') {
             $this->db->where('users.parent_id !=', '0');
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'junk') {
             $this->db->where('users.parent_id', '0');
             $this->db->where('users.verified', '2');
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'active') {
             $this->db->where('users.parent_id', '0');
             $this->db->where_in('users.verified', ['1', '3']);
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'Xpressbees Employees') {
             $this->db->where('users.is_admin', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'franchise') {
             $this->db->where('users.is_franchise', 'yes');
         }
 
         if (!empty($filter['tags'])) {
             $this->db->where(" (find_in_set('{$filter['tags']}', users.applied_tags))");
         }
 
         $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
         $q = $this->db->get($this->table);
         
         return $q->row()->total;
     }
 
     function fetchByUserIDprocess($limit = 50, $offset = 0, $filter = array())
     {
         $this->db->select("users.*, users.account_manager_id as manager_id, admin_users.fname as manager_fname, admin_users.lname as manager_lname, users.sale_manager_id as sale_id, admin_sales_users.fname as sale_fname, admin_sales_users.lname as sale_lname");
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where_in('users.id', array_map('intval', $filter['id']));
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['bank_details'])) {
             if ($filter['bank_details'] == 'bankdetails') {
                 $this->db->where('company_details.cmp_accntholder !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
                 $this->db->where('company_details.cmp_acctype !=', '');
                 $this->db->where('company_details.cmp_bankname !=', '');
                 $this->db->where('company_details.cmp_bankbranch !=', '');
                 $this->db->where('company_details.cmp_accifsc !=', '');
                 $this->db->where('company_details.cmp_chequeimg !=', '');
             } elseif ($filter['bank_details'] == 'nocancelcheque') {
                 $this->db->where('company_details.cmp_chequeimg', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['kyc_done'])) {
             if ($filter['kyc_done'] == 'yes') {
                 $this->db->where('company_details.companytype !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
 
         if (!empty($filter['recharge_status'])) {
             if ($filter['recharge_status'] == 'yes')
                 $this->db->where('wallet_balance >', '0');
             else
                 $this->db->where('wallet_balance', '0');
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['lead_source'])) {
             $this->db->where('users.lead_source', $filter['lead_source']);
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['manager_id'])) {
             $this->db->where_in('users.account_manager_id', array_map('intval', $filter['manager_id']));
         }
 
         if (!empty($filter['sale_manager_id'])) {
             $this->db->where_in('users.sale_manager_id', array_map('intval', $filter['sale_manager_id']));
         }
 
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         $this->db->where('users.verified', '0');
         $this->db->where('users.parent_id', '0');
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->order_by('created', 'desc');
         $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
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
         $q = $this->db->get($this->table);
 
         return $q->result();
     }
 
     function countByUserIDprocess($filter = array())
     {
         $this->db->select('count(*) as total');
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where_in('users.id', array_map('intval', $filter['id']));
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['lead_source'])) {
             $this->db->where('users.lead_source', $filter['lead_source']);
         }
 
         if (!empty($filter['bank_details'])) {
             if ($filter['bank_details'] == 'bankdetails') {
                 $this->db->where('company_details.cmp_accntholder !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
                 $this->db->where('company_details.cmp_acctype !=', '');
                 $this->db->where('company_details.cmp_bankname !=', '');
                 $this->db->where('company_details.cmp_bankbranch !=', '');
                 $this->db->where('company_details.cmp_accifsc !=', '');
                 $this->db->where('company_details.cmp_chequeimg !=', '');
             } elseif ($filter['bank_details'] == 'nocancelcheque') {
                 $this->db->where('company_details.cmp_chequeimg', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['kyc_done'])) {
             if ($filter['kyc_done'] == 'yes') {
                 $this->db->where('company_details.companytype !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
 
 
         if (!empty($filter['recharge_status'])) {
             if ($filter['recharge_status'] == 'yes')
                 $this->db->where('wallet_balance >', '0');
             else
                 $this->db->where('wallet_balance', '0');
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['manager_id'])) {
             $this->db->where_in('users.account_manager_id', array_map('intval', $filter['manager_id']));
         }
 
         if (!empty($filter['sale_manager_id'])) {
             $this->db->where_in('users.sale_manager_id', array_map('intval', $filter['sale_manager_id']));
         }
 
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         $this->db->where('users.verified', '0');
         $this->db->where('users.parent_id', '0');
         $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
         $q = $this->db->get($this->table);
         return $q->row()->total;
     }
 
     function fetchByUserIDemployee($limit = 50, $offset = 0, $filter = array())
     {
         $this->db->select("users.*");
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->where('users.parent_id !=', '0');
         $this->db->order_by('created', 'desc');
         $this->db->group_by('users.parent_id');
         $this->db->group_by('users.company_name');
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function countByUserIDemployee($filter = array())
     {
         $this->db->select('count(DISTINCT users.parent_id) as total');
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.parent_id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         $this->db->where('users.parent_id !=', '0');
         $this->db->order_by('created', 'desc');
         $q = $this->db->get($this->table);
         return $q->row()->total;
     }
 
     function getUserWalletBalanceList()
     {
         $this->db->select('id, fname, lname, company_name, wallet_balance');
 
         $this->db->order_by('wallet_balance', 'desc');
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function update($id = false, $save = array())
     {
         if (!$id || empty($save))
             return false;
 
         $save['modified'] = date("Y-m-d H:i:s");
 
         $this->db->where('id', $id);
         $this->db->update($this->table, $save);
         echo $this->db->last_query();
         return true;
     }
 
     function updateuserverify($exploreids, $updateverify)
     {
         foreach ($exploreids as $id) {
             $this->db->set($updateverify);
             $this->db->where('id', $id);
             $this->db->update($this->table);
         }
     }
 
     function updateVerifyDate($exploreids = array())
     {
         if (empty($exploreids))
             return false;
 
         foreach ($exploreids as $id) {
             $this->db->set('verified_date', time());
             $this->db->set('verify_kyc_date', time());
             $this->db->where('verified_date', '0');
             $this->db->where('verify_kyc_date', '0');
             $this->db->where('id', $id);
             $this->db->update($this->table);
         }
     }
 
     function updatekycVerifyDate($exploreids = array())
     {
         if (empty($exploreids))
             return false;
 
         foreach ($exploreids as $id) {
             $this->db->set('verify_kyc_date', time());
             $this->db->where('verify_kyc_date', '0');
             $this->db->where('id', $id);
             $this->db->update($this->table);
         }
     }
 
     function updateuserjunk($exploreids, $updatejunk)
     {
         foreach ($exploreids as $id) {
             $this->db->set($updatejunk);
             $this->db->where('id', $id);
             $this->db->update($this->table);
         }
     }
 
     function sellerremovemanager($exploreids, $removemanager)
     {
         foreach ($exploreids as $id) {
             $this->db->set($removemanager);
             $this->db->where('id', $id);
             $this->db->update($this->table);
         }
     }
 
     function updateuserprocess($exploreids, $updateprocess)
     {
         foreach ($exploreids as $id) {
             $this->db->set($updateprocess);
             $this->db->where('id', $id);
             $this->db->update($this->table);
         }
     }
 
     function deleteuser($exploreids)
     {
         $count = 0;
         foreach ($exploreids as $id) {
             $this->db->where('id', $id);
             $this->db->delete($this->table);
             $this->db->where('user_id', $id);
             $this->db->delete('warehouse');
             $count = $count + 1;
         }
         echo '<div class="alert alert-success" style="font-weight:bold">' . $count . ' Users Deleted successfully</div>';
         $count = 0;
     }
 
     function singleuserview($id)
     {
         $this->db->select("users.*,users.id as sellerid,users.created as signup_date,warehouse.name,warehouse.contact_name,warehouse.email as warehouse_email, warehouse.address_1,warehouse.address_2,warehouse.city,warehouse.state,warehouse.gst_number,warehouse.phone as pickupcell,warehouse.zip,warehouse.hide_label_address,company_details.*,referral_rate.*,users.account_manager_id as manager_id, admin_users.fname as manager_fname, admin_users.lname as manager_lname, users.sale_manager_id as sale_id, admin_sales_users.fname as sale_fname, admin_sales_users.lname as sale_lname,freeze_remittance.*");
         $this->db->where('users.id', $id);
         $this->db->join('warehouse', 'warehouse.user_id = users.id', 'left');
         $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
         $this->db->join('referral_rate', 'referral_rate.user_id = users.id', 'left');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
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
 
     function total_remittance($id)
     {
         $this->db->select("remittance.*");
         $this->db->where('remittance.user_id', $id);
         $this->db->order_by('created', 'desc');
         $q = $this->db->get('remittance');
         return $q->result();
     }
 
     function userchannelview($id)
     {
         $this->db->select("user_channels.*");
         $this->db->where('user_channels.user_id', $id);
         $q = $this->db->get($this->channel_table);
         return $q->result();
     }
 
     function sellerwarehouse($id)
     {
         $this->db->select("warehouse.*");
         $this->db->where('warehouse.user_id', $id);
         $q = $this->db->get("warehouse");
         return $q->result();
     }
 
     function selleremployeeview($id)
     {
         $this->db->select("users.*");
         $this->db->where('users.parent_id', $id);
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function sellercompanyview($id)
     {
         $this->db->select("company_details.*");
         $this->db->where('company_details.user_id', $id);
         $q = $this->db->get($this->company_table);
         return $q->result();
     }
 
     function sellerbankview($id)
     {
         $this->db->select("company_details.*");
         $this->db->where('company_details.user_id', $id);
         $q = $this->db->get($this->company_table);
         return $q->result();
     }
 
     function sellerrechargelogview($id)
     {
         $this->db->select('wallet_history.*');
         $this->db->where('wallet_history.user_id', $id);
         $this->db->where('wallet_history.txn_for !=', 'shipment');
         $this->db->limit('20');
         $this->db->order_by('wallet_history.created', 'desc');
         $q = $this->db->get($this->wallet_history_table);
         return $q->result();
     }
 
     function change_pricing_plan($id, $change_data)
     {
         $this->db->set($change_data);
         $this->db->where('id', $id);
         return $this->db->update($this->table);
     }
 
     function change_enable_disable($id, $change_data)
     {
         $this->db->set($change_data);
         $this->db->where('id', $id);
         return $this->db->update($this->table);
     }
 
     function change_cargo_pricing_plan($id, $change_data)
     {
         $this->db->set($change_data);
         $this->db->where('id', $id);
         return $this->db->update($this->table);
     }
 
     function add_wallet_balance($id, $data)
     {
         $this->db->set($data);
         $this->db->where('id', $id);
         return $this->db->update($this->table);
     }
 
 
     function fetchByUserIDjunk($limit = 50, $offset = 0, $filter = array())
     {
         $this->db->select("users.*,warehouse.name,warehouse.address_1,warehouse.address_2,warehouse.city,warehouse.state,warehouse.gst_number,warehouse.phone as pickupcell,warehouse.zip,user_channels.channel,user_channels.channel_name,user_channels.	api_field_1");
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where('users.id', $filter['id']);
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         $this->db->where('users.verified', '2');
         $this->db->where('users.parent_id', '0');
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->order_by('created', 'desc');
         $this->db->group_by('users.id');
         $this->db->join('warehouse', 'warehouse.user_id = users.id', 'left');
         $this->db->join('user_channels', 'user_channels.user_id = users.id', 'left');
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function countByUserIDjunk($filter = array())
     {
         $this->db->select('count(*) as total');
 
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where('users.id', $filter['id']);
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
 
 
 
         $this->db->where('users.verified', '2');
         $this->db->where('users.parent_id', '0');
         $this->db->join('warehouse', 'warehouse.user_id = users.id', 'left');
         $this->db->join('user_channels', 'user_channels.user_id = users.id', 'left');
         $q = $this->db->get($this->table);
         return $q->row()->total;
     }
 
     function referral_name($referral_id)
     {
         $this->db->select("users.fname as referral_fname, users.lname as referral_lname,users.company_name as referral_company_name");
         $this->db->where('users.id', $referral_id);
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function change_user_referral($id, $change_user_data)
     {
         $this->db->where('id', $id);
         $this->db->update($this->table, $change_user_data);
         return true;
     }
 
     function add_user_referral($add_refferal_price)
     {
         $this->db->insert('referral_rate', $add_refferal_price);
         return $this->db->insert_id();
     }
 
     function update_user_referral_price($id, $update_refferal_price)
     {
         $this->db->where('user_id', $id);
         $this->db->update('referral_rate', $update_refferal_price);
         return true;
     }
 
     function disable_user_referral($id, $change_user_data)
     {
         $this->db->where('id', $id);
         $this->db->update($this->table, $change_user_data);
         return true;
     }
 
     function enable_user_referral($id, $change_user_data)
     {
         $this->db->where('id', $id);
         $this->db->update($this->table, $change_user_data);
         return true;
     }
 
     function update_seller_details($id, $edit_seller_info)
     {
         $this->db->where('id', $id);
         $this->db->update('users', $edit_seller_info);
         return true;
     }
 
 
     function update_seller_personal_details($id, $edit_personal_data)
     {
         $this->db->where('user_id', $id);
         $this->db->update($this->company_table, $edit_personal_data);
         return true;
     }
 
 
     function update_residential_details($id, $edit_residential_data)
     {
         $this->db->where('user_id', $id);
         $this->db->update($this->company_table, $edit_residential_data);
         return true;
     }
 
 
     function checksellerrecord($userid = false)
     {
         if (!$userid)
             return false;
         $this->db->select("users.*");
         $this->db->where('users.id', $userid);
         $q = $this->db->get('users');
         return $q->row();
     }
 
     function checkcmprecord($userid = false)
     {
         if (!$userid)
             return false;
         $this->db->select("company_details.*");
         $this->db->where('company_details.user_id', $userid);
         $q = $this->db->get('company_details');
         return $q->row();
     }
 
     function insert_personal($insert_data)
     {
         return $this->db->insert('company_details', $insert_data);
     }
 
     function update_sellercmpbank($id, $updateaccountdata)
     {
         if (empty($id))
             return false;
         $this->db->set($updateaccountdata);
         $this->db->where('user_id', $id);
         return $this->db->update('company_details');
     }
 
     function insert_cmpbankdetails($insertaccountdata)
     {
         return $this->db->insert("company_details", $insertaccountdata);
     }
 
     function insert_kycdetails($kycdata)
     {
         return $this->db->insert("company_details", $kycdata);
     }
 
     function update_kycdetails($id, $kycdata)
     {
         if (empty($id))
             return false;
         $this->db->set($kycdata);
         $this->db->where('user_id', $id);
         return $this->db->update('company_details');
     }
 
     function change_freeze_plan($id, $freeze_save)
     {
         $this->db->where('id', $id);
         $this->db->update($this->table, $freeze_save);
         return true;
     }
 
     function allUsers()
     {
         $this->db->select("users.*");
         $this->db->where('parent_id', '0');
         $this->db->where('users.is_franchise', 'no');
         $this->db->order_by("users.fname", "asc");
         $q = $this->db->get($this->table);
         return $q->result();
         // return $this->db->get_where('users', array('parent_id' => '0'))->result();
     }
 
     function allUserslist()
     {
         $this->db->select("users.id,users.fname,users.lname,users.company_name,users.email");
         $this->db->where('parent_id', '0');
         $this->db->where('users.is_franchise', 'no');
         $this->db->order_by("users.fname", "asc");
         $q = $this->db->get($this->table);
         return $q->result();
         // return $this->db->get_where('users', array('parent_id' => '0'))->result();
     }
 
     function getAdminUsers()
     {
 
         return $this->db->get_where('users', array('is_admin' => '1'))->result();
     }
 
     function assignManager($user_ids = false, $manager_id = false)
     {
         if (empty($user_ids) || !$manager_id)
             return false;
 
         $this->db->where_in('id', $user_ids);
         $this->db->set('account_manager_id', $manager_id);
 
         $this->db->update($this->table);
 
         return true;
     }
 
 
     function assignSales($user_ids = false, $sale_id = false)
     {
         if (empty($user_ids) || !$sale_id)
             return false;
         $this->db->where_in('id', $user_ids);
         $this->db->set('sale_manager_id', $sale_id);
         $this->db->update($this->table);
         return true;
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
 
     function fetchByUserIDAllExports($limit = 50, $offset = 0, $filter = array()) 
     {
         $this->db->select("users.*,
         users.created as u_created,
         users.id as seller_id,
         sum(wallet_limit_history.amount) as sd_total,
         admin_users.fname as manager_fname,
         admin_users.lname as manager_lname,
         admin_sales_users.fname as sale_fname,
         admin_sales_users.lname as sale_lname,
         company_details.*,
         company_details.creation_date as cmp_created,
         freeze_remittance.*,
         freeze_remittance.created as freeze_created,
         my_contract_zonal.hub_zone_name as zonal_head_name");
         if (!empty($filter['start_date'])) {
             $this->db->where("users.u_created >= '" . $filter['start_date'] . "'");
         }
 
         if (!empty($filter['end_date'])) {
             $this->db->where("users.u_created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where_in('users.id', array_map('intval', $filter['id']));
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['manager_id'])) {
             $this->db->where_in('users.account_manager_id', array_map('intval', $filter['manager_id']));
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['sale_manager_id'])) {
             $this->db->where_in('users.sale_manager_id', array_map('intval', $filter['sale_manager_id']));
         }
 
         if (!empty($filter['pricing_plan'])) {
             $this->db->where('users.pricing_plan', $filter['pricing_plan']);
         }
 
         if (!empty($filter['support_category'])) {
             $this->db->where_in('users.support_category', $filter['support_category']);
         }
         if (!empty($filter['lead_source'])) {
             $this->db->where('users.lead_source', $filter['lead_source']);
         }
         if (!empty($filter['remittance_frequency'])) {
             $this->db->where('users.remittance_transfer', $filter['remittance_frequency']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         if (!empty($filter['bank_details'])) {
             if ($filter['bank_details'] == 'bankdetails') {
                 $this->db->where('company_details.cmp_accntholder !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
                 $this->db->where('company_details.cmp_acctype !=', '');
                 $this->db->where('company_details.cmp_bankname !=', '');
                 $this->db->where('company_details.cmp_bankbranch !=', '');
                 $this->db->where('company_details.cmp_accifsc !=', '');
                 $this->db->where('company_details.cmp_chequeimg !=', '');
             } elseif ($filter['bank_details'] == 'nocancelcheque') {
                 $this->db->where('company_details.cmp_chequeimg', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['kyc_done'])) {
             if ($filter['kyc_done'] == 'yes') {
                 $this->db->where('company_details.companytype !=', '');
                 $this->db->where('company_details.cmp_accno !=', '');
             } else {
                 $this->db->where('company_details.companytype', '');
             }
         }
 
         if (!empty($filter['recharge_status'])) {
             if ($filter['recharge_status'] == 'yes')
                 $this->db->where('users.wallet_balance >', '0');
             else
                 $this->db->where('users.wallet_balance', '0');
         }
         if (!empty($filter['status']) && $filter['status'] == 'process') {
             $this->db->where('users.parent_id', '0');
             $this->db->where('users.verified', '0');
         }
         if (!empty($filter['status']) &&  $filter['status'] == 'seller') {
             $this->db->where('users.parent_id !=', '0');
         }
         if (!empty($filter['status']) && $filter['status'] == 'junk') {
             $this->db->where('users.parent_id', '0');
             $this->db->where('users.verified', '2');
         }
         if (!empty($filter['status']) && $filter['status'] == 'active') {
             $this->db->where('users.parent_id', '0');
             $this->db->where_in('users.verified', ['1', '3']);
             $this->db->where('users.is_admin !=', '1');
         }
         if (!empty($filter['status']) && $filter['status'] == 'Xpressbees Employees') {
             $this->db->where('users.is_admin', '1');
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['login_role'])) {
             $this->db->where('users.login_role', $filter['login_role']);
         }
 
         if (!empty($filter['src_done'])) {
             $this->db->where('users.is_rsc', $filter['src_done']);
         }
 
         if (!empty($filter['block_status'])) {
             if($filter['block_status'] == 'yes'){
                 $block_status = '1';
             }else{
                 $block_status = '0';
             }
             $this->db->where('users.block_status', $block_status);
         }
         if (!empty($filter['cl_status'])) {
             if($filter['cl_status'] == 'yes'){
                 $cl_status = '1';
             }else{
                 $cl_status = '0';
             }
             $this->db->where('users.cl_status', $cl_status);
         }
 
         if (!empty($filter['franchise_pricing_plan'])) {
             $this->db->where('users.franchise_pricing_plan', $filter['franchise_pricing_plan']);
         }
 
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->order_by('u_created', 'desc');
         $this->db->group_by('users.id');
         $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
         $this->db->join('wallet_limit_history', 'wallet_limit_history.user_id = users.id', 'left');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
         $this->db->join('my_contract_zonal', 'my_contract_zonal.state = company_details.cmp_state', 'left');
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
         $this->db->from($this->table);
         return $query =   $this->db->get_compiled_select();
     }
 
 
     function fetchByUserIDAllrecords($limit = 50, $offset = 0, $filter = array())
     {
         $this->db->select("users.*,
         warehouse.name,
         warehouse.address_1,
         warehouse.address_2,
         warehouse.city,
         warehouse.state,
 		warehouse.gst_number,
         warehouse.phone as pickupcell,
         warehouse.zip,
         user_channels.channel,
         group_concat(user_channels.channel_name),
         user_channels.api_field_1,
         company_details.*,
         freeze_remittance.*");
         if (!empty($filter['start_date'])) {
             $this->db->where("users.created >= '" . $filter['start_date'] . "'");
         }
         if (!empty($filter['end_date'])) {
             $this->db->where("users.created <= '" . $filter['end_date'] . "'");
         }
 
         if (!empty($filter['id'])) {
             $this->db->where('users.id', $filter['id']);
         }
 
         if (!empty($filter['email'])) {
             $this->db->where('users.email', $filter['email']);
         }
 
         if (!empty($filter['phone'])) {
             $this->db->where('users.phone', $filter['phone']);
         }
 
         if (!empty($filter['account_manager_id'])) {
             $this->db->where('users.account_manager_id', $filter['account_manager_id']);
         }
 
         if (!empty($filter['seller_ID'])) {
             $this->db->where_in('users.id', $filter['seller_ID']);
         }
 
         if (!empty($filter['franchise_done'])) {
             $this->db->where('users.is_franchise', $filter['franchise_done']);
         }
 
         if (!empty($filter['freeze_status'])) {
             $this->db->where('users.freeze_remittance', $filter['freeze_status']);
         }
         if (!empty($filter['hybrid_status'])) {
             $this->db->where('users.cod_hybrid_status', $filter['hybrid_status']);
         }
 
         $this->db->where('users.verified', '1');
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->order_by('created', 'desc');
         $this->db->group_by('users.id');
         $this->db->join('warehouse', 'warehouse.user_id = users.id', 'left');
         $this->db->join('user_channels', 'user_channels.user_id = users.id', 'left');
         $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
         $this->db->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function isEmailExist($selleremail)
     {
         $this->db->select('id');
         $this->db->where('email', $selleremail);
         $query = $this->db->get('users');
         if ($query->num_rows() > 0) {
             return true;
         } else {
             return false;
         }
     }
 
     function getSellerList($query = false, $is_franchise = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
 
 
         if (!empty($is_franchise)) {
             $this->db->where('users.is_franchise', $is_franchise);
         }
 
         $this->db->group_start();
         $this->db->where("CONCAT_WS(' ',fname,lname) LIKE '" . $query . "%'", NULL, FALSE);
         $this->db->or_like('users.company_name', $query);
         $this->db->or_like('users.id', $query);
         $this->db->group_end();
 
         // $this->db->like('fname', $query,'after');
         $this->db->group_by('users.id');
         $this->db->order_by("users.fname", "asc");
 
         $q = $this->db->get($this->table);
         //echo $this->db->last_query();
         return $q->result();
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
 
     function insert_notesdetails($insertaccountdata)
     {
         return $this->db->insert($this->user_notes_table, $insertaccountdata);
     }
 
     function getNotes($id)
     {
         $this->db->select("user_notes.*,users.fname, users.lname");
         $this->db->where('user_notes.user_id', $id);
         $this->db->order_by('user_notes.created', 'desc');
         $this->db->join('users', 'user_notes.by_user_id = users.id', 'inner');
         $q = $this->db->get($this->user_notes_table);
         return $q->result();
     }
 
     function insertreferrallink($id, $refid)
     {
         $this->db->where('id', $id);
         $this->db->set('referral_id', $refid);
         $this->db->update($this->table);
         return true;
     }
 
     function updatesellertofranchise($seller_id, $save)
     {
         if (empty($seller_id))
             return false;
         $this->db->set($save);
         $this->db->where('id', $seller_id);
         return $this->db->update($this->table);
     }
 
     function updatefranchisedetails($seller_id, $save)
     {
         if (empty($seller_id))
             return false;
         $this->db->set($save);
         $this->db->where('id', $seller_id);
         return $this->db->update($this->table);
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
 
     function get_rescitystate($pincode)
     {
         $this->db->select("pincodes.city,pincodes.state_code");
         $this->db->where('pincodes.pincode', $pincode);
         $q = $this->db->get('pincodes');
         return $q->result();
     }
 
     function getShipSellerList($query = false ,$franchies=false,$is_rsc=false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
         if(!empty($franchies)){
             $this->db->where('users.is_franchise', $franchies);
         }
         if(!empty($is_rsc) &&  $is_rsc !='Undefined' && $is_rsc !=null){
             $this->db->where('users.is_rsc', $is_rsc);
         }
 
      //   $this->db->where_in('users.verified', ['1', '3']);
        
         $this->db->group_start();
         $this->db->where("CONCAT_WS(' ',fname,lname) LIKE '" . $query . "%'", NULL, FALSE);
         $this->db->or_like('users.company_name', $query);
         $this->db->or_like('users.id', $query);
         $this->db->group_end();
         $this->db->group_by('users.id');
         $this->db->order_by("users.fname", "asc");
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function getSellerListall($query = false)
     {
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name");
         $this->db->where('parent_id', '0');
         $this->db->group_start();
         $this->db->where("CONCAT_WS(' ',fname,lname) LIKE '" . $query . "%'", NULL, FALSE);
         $this->db->or_like('users.company_name', $query);
         $this->db->or_like('users.id', $query);
         $this->db->group_end();
         $this->db->group_by('users.id');
         $this->db->order_by("users.fname", "asc");
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function getShipSellerName($user_id = false)
     {
         $this->db->select("users.fname as user_fname, users.lname as user_lname,users.company_name");
 
         $this->db->where_in('id', $user_id);
         $q = $this->db->get($this->table);
         return $q->result();
     }
 
     function countByBlockedUser($filter = array()){
 
         $this->db->select('count(*) as total');
         $this->db->where_in('block_status',1);
         $q = $this->db->get('duplicate_users');
         return $q->row()->total;
     }
 
     function fetchByBlockedUsers($limit = 50, $offset = 0, $filter = array()){
 
         $this->db->select("*");
         $this->db->where('block_status',1);
         $this->db->group_start();
 		 $this->db->where('is_franchise', 'yes');
 		 $this->db->or_where('login_role', 1);
 		 $this->db->group_end();
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->group_by('user_id');
         $this->db->order_by("id", "DESC");
         $q = $this->db->get('duplicate_users');
         return $q->result();
     }
 
     function updateBlockedUsersData($userid, $action_data) {
         if (empty($userid))
             return false;
         $this->db->set($action_data);
         $this->db->where('user_id', $userid);
         return $this->db->update('duplicate_users');
     }
 
     function countByDuplicateUser($filter = array())
     {
         $this->db->select("count(distinct(t.duplicate_ids)) as total");
         // $this->db->join("(SELECT user_id, 'pan card' as duplicate_type, cmp_pan as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids FROM `company_details` where cmp_pan != '' group by cmp_pan having count(*) >1
         // UNION
         // SELECT user_id, 'gst number' as duplicate_type, cmp_gstno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids FROM `company_details` where cmp_gstno != '' group by cmp_gstno having count(*) >1
         // UNION 
         // SELECT user_id, 'company phone' as duplicate_type, cmp_phone as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids FROM `company_details` where cmp_phone != '' group by cmp_phone having count(*) >1
         // UNION 
         // SELECT user_id, 'company email' as duplicate_type, cmp_email as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids FROM `company_details` where cmp_email != '' group by cmp_email having count(*) >1
         // UNION 
         // SELECT user_id, 'company Account' as duplicate_type, cmp_accno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids FROM `company_details` where cmp_accno != '' group by cmp_accno having count(*) >1
         $this->db->join("(SELECT user_id, 'pan card' as duplicate_type, cmp_pan as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids, count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_pan != '' and users.is_franchise='yes' or users.login_role=1   group by cmp_pan having count(*) >1
             UNION
             SELECT user_id, 'gst number' as duplicate_type, cmp_gstno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_gstno != '' and users.is_franchise='yes' or users.login_role=1  group by cmp_gstno having count(*) >1
             UNION 
             SELECT user_id, 'company phone' as duplicate_type, cmp_phone as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id  where cmp_phone != '' and users.is_franchise='yes' or users.login_role=1  group by cmp_phone having count(*) >1
             UNION 
             SELECT user_id, 'company email' as duplicate_type, cmp_email as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id  where cmp_email != '' and users.is_franchise='yes' or users.login_role=1 group by cmp_email having count(*) >1
             UNION 
             SELECT user_id, 'company Bank Account' as duplicate_type, cmp_accno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_accno != '' and users.is_franchise='yes' or users.login_role=1  group by cmp_accno having count(*) >1
         ) t", "t.user_id = company_details.user_id", "INNER");
         $this->db->join('users', 'users.id = company_details.user_id', 'inner');
         $this->db->where('users.parent_id', '0');
        //  $this->db->where('users.is_franchise', 'yes');
        $this->db->group_start();
        $this->db->where('users.is_franchise', 'yes');
        $this->db->or_where('users.login_role', 1);
        $this->db->group_end();
         $q = $this->db->get($this->company_table);
         return $q->row()->total;
     }
     function fetchByDuplicateUser($limit = 50, $offset = 0, $filter = array())
     {
         $this->db->select("company_details.user_id, GROUP_CONCAT(t.duplicate_type) as duplicate_type,GROUP_CONCAT(t.duplicate_number) as duplicate_number, t.duplicate_ids,users.company_name as  company_name,users.is_franchise,users.is_rsc,users.login_role,CONCAT_WS(' ',users.fname,users.lname) as name, t.total");
         $this->db->join("(SELECT user_id, 'pan card' as duplicate_type, cmp_pan as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids, count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_pan != '' and users.is_franchise='yes' or users.login_role=1 group by cmp_pan having count(*) >1
         UNION
         SELECT user_id, 'gst number' as duplicate_type, cmp_gstno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_gstno != '' and users.is_franchise='yes' or users.login_role=1 group by cmp_gstno having count(*) >1
         UNION 
         SELECT user_id, 'company phone' as duplicate_type, cmp_phone as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id  where cmp_phone != '' and users.is_franchise='yes' or users.login_role=1 group by cmp_phone having count(*) >1
         UNION 
         SELECT user_id, 'company email' as duplicate_type, cmp_email as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id  where cmp_email != '' and users.is_franchise='yes' or users.login_role=1 group by cmp_email having count(*) >1
         UNION 
         SELECT user_id, 'company Bank Account' as duplicate_type, cmp_accno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_accno != '' and users.is_franchise='yes' or users.login_role=1 group by cmp_accno having count(*) >1
         ) t", "t.user_id = company_details.user_id", "INNER");
         $this->db->join('users', 'users.id = company_details.user_id', 'inner');
         $this->db->where('users.parent_id', '0');

         $this->db->group_start();
 		$this->db->where('users.is_franchise', 'yes');
 		$this->db->or_where('users.login_role', 1);
 		$this->db->group_end();

         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->group_by('t.duplicate_ids');
         $this->db->order_by("company_details.user_id,t.total", "DESC");
         $q = $this->db->get($this->company_table);
         return $q->result();
     }
 
     function all_UsersComp_list($id=false)
     {
         $this->db->select("users.*");              
         $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
         $this->db->where('users.id',$id);
         $q = $this->db->get($this->table);
         return $q->row();
        
     }
 
     function sellercmpbank($id=false)
     {
         $this->db->select("company_details.*");   
         $this->db->where('company_details.user_id',$id);
         $q = $this->db->get('company_details');
         return $q->row();
     }
 
     function sellerrecord($id)
     {
         $this->db->select("company_details.*");
         $this->db->where('company_details.user_id', $id);
         $q = $this->db->get("company_details");
         return $q->result();
     }
 
     function sellerdeleteagg($delete_agg, $id)
     {
         if (empty($id))
             return false;
         $this->db->set($delete_agg);
         $this->db->where('company_details.user_id', $id);
         return $this->db->update('company_details');
     }
 
     function statuschange($status, $user_id)
     {
         if (empty($user_id))
             return false;
         $this->db->set($status);
         $this->db->where('users.id', $user_id);
         return $this->db->update('users');
     }
 
     
     //
     public function all_WalletHistory_list($userid)
     {
         $this->db->where('user_id', $userid);
         $q=$this->db->get('wallet_history');
         return $q->result();
     }
 
     public function getduplicate_data($pan=false ,$aadhar=false, $gst=false){
         if (!$pan || !$aadhar)
         return false;
         $this->db->select("users.fname,users.lname,users.wallet_balance,users.wallet_limit,users.created,company_details.user_id,company_details.cmp_pan,company_details.kycdoc_id,company_details.cmp_gstno,company_details.document_type");
      $where = "cmp_pan='$pan' OR kycdoc_id='$aadhar'OR cmp_gstno='$gst'";
      $this->db->where($where);
      $this->db->where('cmp_pan' !='');
      $this->db->where('kycdoc_id' !='');
      $this->db->where('document_type','Aadhar Card');
      $this->db->where('users.id','Aadhar Card');
     $this->db->join('users', 'users.id =company_details.user_id', 'LEFT');
      $q = $this->db->get('company_details');
      return $q->result();
     }
     
     // Get New bank Ifsc details
     function getBankIfsc($user_id=false)
     {
         $this->db->select("company_details.cmp_accifsc,bank_details.bank_ifsc");              
         $this->db->join('company_details', 'company_details.cmp_accifsc = bank_details.bank_ifsc', 'LEFT');
         $this->db->where('company_details.user_id',$user_id);
         $this->db->where('bank_details.bank_status','1');
         $q = $this->db->get('bank_details');
         return $q->result();
        
     }
     public function user_company_detail($user_id){
        
         $this->db->select("users.id,users.created,,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,company_details.user_id,company_details.cmp_pan,company_details.kycdoc_id,company_details.cmp_gstno,company_details.document_type,company_details.agreement_url,company_details.companytype,company_details.cmp_address,company_details.cmp_state,company_details.cmp_city,company_details.cmp_pincode,company_details.cmp_distr,company_details.cmppanno");
         $this->db->where('users.id' ,$user_id);
         $this->db->join('company_details', 'company_details.user_id =users.id', 'LEFT');
         $q = $this->db->get('users');
      return $q->row();
     }
 
     public function get_mycontract($user_id){
 
         $this->db->select("*");
         $this->db->where_in('user_id' ,$user_id);
          $q = $this->db->get('my_contract');
         //  echo $this->db->last_query();
      return $q->row();
     }
 
 
     function get_zonal($cmp_state)
     {
         $this->db->select("*");
         $this->db->where('my_contract_zonal.state', $cmp_state);
          $this->db->group_by('my_contract_zonal.state');  
          $q = $this->db->get('my_contract_zonal');  
         
         return $q->row();
 
     }
 
 
     function change_franchise_pricing_plan($id, $change_data)
     {
         $this->db->set($change_data);
         $this->db->where('id', $id);
         return $this->db->update($this->table);
     }
 
     function getUserListForFranchiseInvoice($user_id = false)
     {
         $in = array('0','1','2','3');
         $this->db->select("users.id,users.fname as user_fname, users.lname as user_lname,users.company_name, is_admin");
         $this->db->where_in('verified' ,$in);
         $this->db->where('is_franchise', 'yes');
 
         if(!empty($user_id)){
             $this->db->where('id', $user_id);
         }
         $this->db->order_by("users.id", "asc");
         $q = $this->db->get($this->table);
         
         return $q->result();
 
     }
 
     function franchisePlanList()
     {
         $this->db->select("franchise_pricing_plans.id, franchise_pricing_plans.plan_name");
         $q = $this->db->get('franchise_pricing_plans');
         return $q->result();
     }
 
 
     //  add and sub for user table 
 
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
 
     function getBlockInvoiceAmountByUserId($user_id = false, $data = array()){
 
         // $getInvoiceAmount = $this->getInvoiceAmountByUserId($user_id);
         $invoice_sellers_amount = $this->sellerUnblockByPreDate($user_id);
 
         if(!$invoice_sellers_amount)
             return $save = array( 
                     'recharge_total_amount' =>$data['recharge_total_amount'],
                     'block_status'   => 0, 
                     'modified'       => date("Y-m-d H:i:s")
                 );
 
         if($data['recharge_total_amount'] >= $invoice_sellers_amount){
            
                 $save = array( 
                     'recharge_total_amount' =>$data['recharge_total_amount'],
                     'block_status'   => 0, 
                     'modified'       => date("Y-m-d H:i:s")
                 );
 
             }else{
                 $save = array(
                     'recharge_total_amount' =>$data['recharge_total_amount'],
                     'block_status'   => 1,
                     // 'block_status'   => 0, 
                     'modified'       => date("Y-m-d H:i:s")
                 );
             }
 
             return $save;
        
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
 
     function getremittancedata($userid = false)
     {
         if (!$userid)
             return false;
         $this->db->select("freeze_remittance.*");
         $this->db->where('freeze_remittance.user_id', $userid);
         $q = $this->db->get('freeze_remittance');
         return $q->row();
     }
 
     function getsellerdata($userid = false)
     {
         $this->db->select("users.freeze_remittance");
         $this->db->where('users.id', $userid);
         $q = $this->db->get('users');
         return $q->row();
     }
 
     function freeze_remittance_change($sellerid, $remittance_freeze)
     {
         $this->db->set($remittance_freeze);
         $this->db->where('freeze_remittance.user_id', $sellerid);
         return $this->db->update($this->freeze_remittance_table);
     }
 
     function freeze_remittance_add($remittance_freeze)
     {
         return $this->db->insert('freeze_remittance', $remittance_freeze);
     }
     function fetchByDuplicateUserdoctype($duplicateids,$user_doc_details)
     {
 
         $cmp_pan=$user_doc_details["cmp_pan"];
         $cmp_accno=$user_doc_details["cmp_accno"];
         $cmp_email=$user_doc_details["cmp_email"];
         $cmp_gstno=$user_doc_details["cmp_gstno"];
         $cmp_adhar_number=$user_doc_details["cmp_adhar_number"];
         $cmp_phone=$user_doc_details["cmp_phone"];
 
         $this->db->select("GROUP_CONCAT(t.duplicate_type) as duplicate_type");
         $this->db->join("(SELECT user_id, 'pan card' as duplicate_type, cmp_pan as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids, count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_pan != '' and users.is_franchise='yes' and company_details.cmp_pan='$cmp_pan' and company_details.user_id in($duplicateids) group by cmp_pan having count(*) >1
         UNION 
         SELECT user_id, 'Adhar number' as duplicate_type, kycdoc_id as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where kycdoc_id != '' and users.is_franchise='yes' and company_details.kycdoc_id='$cmp_adhar_number' and company_details.user_id in($duplicateids) group by kycdoc_id having count(*) >1
         UNION 
         SELECT user_id, 'gst number' as duplicate_type, cmp_gstno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_gstno != '' and users.is_franchise='yes' and company_details.cmp_gstno='$cmp_gstno' and company_details.user_id in($duplicateids) group by cmp_gstno having count(*) >1
         UNION 
         SELECT user_id, 'company phone' as duplicate_type, cmp_phone as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id  where cmp_phone != '' and users.is_franchise='yes' and company_details.cmp_phone='$cmp_phone' and company_details.user_id in($duplicateids) group by cmp_phone having count(*) >1
         UNION 
         SELECT user_id, 'company email' as duplicate_type, cmp_email as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id  where cmp_email != '' and users.is_franchise='yes' and company_details.cmp_email='$cmp_email' and company_details.user_id in($duplicateids)group by cmp_email having count(*) >1
         UNION
         SELECT user_id, 'company Bank Account' as duplicate_type, cmp_accno as duplicate_number, GROUP_CONCAT(user_id order by user_id asc) as duplicate_ids , count(*) as total FROM `company_details` join users on users.id=company_details.user_id where cmp_accno != '' and users.is_franchise='yes' and company_details.cmp_accno='$cmp_accno' and company_details.user_id in($duplicateids) group by cmp_accno having count(*) >1
         ) t", "t.user_id = company_details.user_id", "INNER");
         $q = $this->db->get($this->company_table);
       // echo $this->db->last_query();
       //  die();
         return $q->row()->duplicate_type;
           
        
     }
     function get_block_user($userid = false)
     {
         if (!$userid)
             return false;
         $this->db->select("*");
         $this->db->where('user_id', $userid);
         $q = $this->db->get('duplicate_users');
         return $q->row();
     }
     function get_duplicate_user($ids)
     {
         $this->db->select("id,is_franchise,is_rsc");
         $this->db->where_in('id', array_map('intval', explode(",",$ids)));
         $q = $this->db->get("users");
         return $q->result();
     }
 
 
 }