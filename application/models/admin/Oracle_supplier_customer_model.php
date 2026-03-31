<?php

class Oracle_supplier_customer_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'users';
        $this->slave = $this->load->database('slave', TRUE);
    }

    
    function fetchByUserID($limit = 50, $offset = 0, $filter = array())
    {
        // pr($filter,1);

        $this->slave->select("users.*,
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
        users.account_manager_id as manager_id,
        admin_users.fname as manager_fname,
        admin_users.lname as manager_lname,
        users.sale_manager_id as sale_id,
        admin_sales_users.fname as sale_fname,
        admin_sales_users.lname as sale_lname,
        freeze_remittance.reason_freeze_remittance,
        freeze_remittance.reason_freeze_remark,
        users.remittance_transfer,
        users.cod_hybrid_status");

        if (!empty($filter['start_date'])) {
            $this->slave->where("users.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("users.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['id'])) {
             $this->slave->where_in('users.id', array_map('intval', $filter['id']));
        }

        if (!empty($filter['seller_ID'])) {
            $this->slave->where_in('users.id', $filter['seller_ID']);
        }

        // if (!empty($filter['franchise_done'])) {
        //     $this->db->where('users.is_franchise', $filter['franchise_done']);
        // }

        if (!empty($filter['status']) && $filter['status'] == 'active') {
            $this->slave->where('users.parent_id', '0');
            $this->slave->where_in('users.verified', ['1', '3']);
            $this->slave->where('users.is_admin !=', '1');
        }
       

        $this->slave->limit($limit);
        $this->slave->offset($offset);
        $this->slave->order_by('created', 'desc');
        $this->slave->group_by('users.id');
        $this->slave->join('warehouse', 'warehouse.user_id = users.id', 'left');
        $this->slave->join('user_channels', 'user_channels.user_id = users.id', 'left');
        $this->slave->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        $this->slave->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
        $this->slave->join("(
            SELECT    id,fname, lname 
             FROM      users
            where is_admin = '1'
        ) admin_users", 'admin_users.id = users.account_manager_id', 'left');
        $this->slave->join("(
            SELECT    id,fname, lname 
             FROM      users
            where is_admin = '1'
        ) admin_sales_users", 'admin_sales_users.id = users.sale_manager_id', 'left');
        $q = $this->slave->get($this->table);
        // echo $this->slave->last_query();die;
        return $q->result();
    }

    function countByUserID($filter = array())
    {
        
        $this->slave->select('count(*) as total');

        if (!empty($filter['start_date'])) {
            $this->slave->where("users.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->slave->where("users.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['id'])) {
             $this->slave->where_in('users.id', array_map('intval', $filter['id']));
        }


        if (!empty($filter['seller_ID'])) {
            $this->slave->where_in('users.id', $filter['seller_ID']);
        }


        if (!empty($filter['franchise_pricing_plan'])) {
            $this->slave->where('users.franchise_pricing_plan', $filter['franchise_pricing_plan']);
        }
       
        if (!empty($filter['franchise_done'])) {
            $this->slave->where('users.is_franchise', $filter['franchise_done']);
        }

      
        if (!empty($filter['status']) && $filter['status'] == 'active') {
            $this->slave->where('users.parent_id', '0');
            $this->slave->where_in('users.verified', ['1', '3']);
            $this->slave->where('users.is_admin !=', '1');
        }


        $this->slave->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        $this->slave->join('freeze_remittance', 'freeze_remittance.user_id = users.id', 'left');
        $q = $this->slave->get($this->table);
        
        return $q->row()->total;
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

    public function getAdminUserSalesParsion($user_id = null)
    {
        return $this->db->get_where('users', array('id' => $user_id))->row();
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

    // function getSellerDetailsByIds($user_id=false){

    //     $this->db->select("users.id as seller_id,users.fname,users.lname,users.company_name,users.phone,users.email,company_details.cmp_address,company_details.cmp_city,company_details.cmp_state,company_details.cmp_pincode,company_details.cmp_pan,company_details.cmp_accifsc,company_details.cmp_acctype,,company_details.cmp_accno,company_details.cmp_accntholder,company_details.cmp_accifsc,company_details.companytype,company_details.cin,users.sale_manager_id,users.account_manager_id,company_details.cmp_tanno");
                      
    //     // ifsc_code cmp_accntholder
    //     $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
    //     $this->db->where('users.id',$user_id);
    //     $q = $this->db->get($this->table);
    //     return $q->row();
    // }

    function getSellerDetailsByIds($user_id=false){
        $this->db->select("users.id as seller_id,users.created,users.fname,users.lname,users.company_name,users.phone,users.email,users.is_franchise,users.is_rsc,company_details.cmp_address,company_details.cmp_city,company_details.cmp_state,company_details.cmp_pincode,company_details.cmp_pan,company_details.cmp_accifsc,company_details.cmp_acctype,company_details.cmp_accno,company_details.cmp_accntholder,company_details.companytype,company_details.cin,users.sale_manager_id,users.account_manager_id,company_details.cmp_tanno,company_details.cmppanname,company_details.cmp_gstno,company_details.pan_card_name,admin_sales_users.fname as sale_fname,admin_sales_users.lname as sale_lname,admin_users.fname as acc_manager_fname,admin_users.lname as acc_manager_lname");
        // ifsc_code cmp_accntholder 
        $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        $this->db->join("(
            SELECT    id,fname, lname
                FROM      users
            where is_admin = '1'
        ) admin_sales_users", 'admin_sales_users.id = users.sale_manager_id', 'left');
        $this->db->join("(
            SELECT    id,fname, lname
                FROM      users
            where is_admin = '1'
        ) admin_users", 'admin_users.id = users.account_manager_id', 'left');
        $this->db->where('users.id',$user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }


    public function insertOrUpdateResponse($seller_id = false, $code = false, $message = false, $type =false, $data = []) {
        if(!$seller_id)
            return false;

        $timestamp = time();
        
        // Ensure $data has at least partyId, registryId, supplierAddressId if available
        $defaults = [
            'partyId' => null,
            'registryId' => null,
            'supplierAddressId' => null,
            'supplierSiteId' => null,
        ];
        $data = array_merge($defaults, $data);
    
        // Check if record exists
        $existing = $this->db->get_where('oracle_response', ['seller_id' => $seller_id, 'type'   => $type])->row();
    // pr($existing,1);
        if ($existing) {
            // Update
            $this->db->where('seller_id', $seller_id);
            $this->db->where('type', $type);
            return $this->db->update('oracle_response', [
                'partyId' => $data['partyId'],
                'registryId' => $data['registryId'],
                'supplierAddressId' => $data['supplierAddressId'],
                'supplierSiteId' => $data['supplierSiteId'],
                'code' => $code,
                'message' => $message,
                'type'    => $type,
                'modified' => $timestamp
            ]);
        } else {
            // Insert
            $insertData = array_merge($data, [
                'seller_id' => $seller_id,
                'code' => $code,
                'message' => $message,
                'type' => $type,
                'created' => $timestamp,
                'modified' => $timestamp
            ]);
            return $this->db->insert('oracle_response', $insertData);
        }
    }
    

    function fetchByOracleUserIDAllExports($limit = 50, $offset = 0, $filter = array()) 
    {
        $this->db->select("
        users.*,
        users.id as seller_id,
        company_details.*,
        sum(wallet_limit_history.amount) as sd_total,
        admin_users.fname as manager_fname,
        admin_users.lname as manager_lname,
        admin_sales_users.fname as sale_fname,
        admin_sales_users.lname as sale_lname,
        freeze_remittance.reason_freeze_remittance,
        freeze_remittance.reason_freeze_remark,
        users.remittance_transfer,
        users.cod_hybrid_status");

        if (!empty($filter['start_date'])) {
            $this->db->where("users.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("users.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['id'])) {
            $this->db->where_in('users.id', array_map('intval', $filter['id']));
        }

        if (!empty($filter['seller_ID'])) {
            $this->db->where_in('users.id', $filter['seller_ID']);
        }

        if (!empty($filter['status']) && $filter['status'] == 'active') {
            $this->db->where('users.parent_id', '0');
            $this->db->where_in('users.verified', ['1', '3']);
            $this->db->where('users.is_admin !=', '1');
        }
        
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('created', 'desc');
        $this->db->group_by('users.id');
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
        $this->db->join('wallet_limit_history', 'wallet_limit_history.user_id = users.id', 'left');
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
        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }
    
    public function getOracleData($seller_id =  false){
       
        if(!$seller_id)
            return false;

        $this->db->where('seller_id',$seller_id);
        $q = $this->db->get('oracle_response');
        return $q->result();
    }

    function getPartyAddressI($seller_id = false){

        if(!$seller_id)
             return false;

        $this->db->where('seller_id', $seller_id);
        $this->db->where('registryId!=', '');
        $this->db->where('supplierAddressId!=', '');
        $this->db->limit(1);
        $q = $this->db->get('oracle_response');
        return $q->row();

    }
  
}
?>