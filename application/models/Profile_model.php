<?php

class Profile_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'users';
        $this->guarentee_docs_table = 'guarentee_docs';
    }

    function getprofileByUserID($user_id = false) {
        if (!$user_id)
            return false;
        $this->db->select("users.*,
		company_details.*,my_contract.created as aggrement_date");
        $this->db->where('users.id', $user_id);
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
        $this->db->join('my_contract', 'my_contract.user_id = users.id', 'left');
        $q = $this->db->get($this->table);
        return $q->row();
    }
	
	function getbankdetailsByUserID($user_id = false) {
        if (!$user_id)
            return false;
        $this->db->select("users.*,
		company_details.*, bank_details.bank_address as cmp_bankaddress");
        $this->db->where('users.id', $user_id);
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
        $this->db->join('bank_details', 'bank_details.bank_ifsc = company_details.cmp_accifsc', 'left');
        $q = $this->db->get($this->table);
        return $q->result();
    }
	
	function getkycdetailsByUserID($user_id = false) {
        if (!$user_id)
            return false;
        $this->db->select("users.*,
		company_details.*");
        $this->db->where('users.id', $user_id);
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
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

    function checkcmpwarehouse($userid)
    {
        if (!$userid)
            return false;
        $this->db->select("warehouse.*");
        $this->db->where('warehouse.user_id', $userid);
        $this->db->where('warehouse.is_default', '1');
        $q = $this->db->get('warehouse');
        return $q->row();
    }

    function getCompanyByUserID($userid = false) {
        if (!$userid)
            return false;
        $this->db->where('company_details.user_id', $userid);
        $q = $this->db->get('company_details');
        return $q->row();
    }

    function insert_usersdetails($userdata)
    {
        return $this->db->insert("users", $userdata);
    }

    function insert_companydetails($cmpdata)
    {
        return $this->db->insert("company_details", $cmpdata);
    }

    function update_usersdetails($userid, $userdata) {
        if (empty($userid))
            return false;
        $this->db->set($userdata);
        $this->db->where('id', $userid);
        return $this->db->update('users');
    }

    function update_warehousedetails($userid, $warehosue_data) {
        if (empty($userid))
            return false;
        $this->db->set($warehosue_data);
        $this->db->where('user_id', $userid);
        return $this->db->update('warehouse');
    }
 
    function update_warehousedetail($userid, $warehosue_data) {
        if (empty($userid))
            return false;
        $this->db->set($warehosue_data);
        $this->db->where('is_default','1');
        $this->db->where('user_id', $userid);
        return $this->db->update('warehouse');
    }
    

    function update_companydetails($userid, $cmpdata) {
        if (empty($userid))
            return false;
        $this->db->set($cmpdata);
        $this->db->where('user_id', $userid);
        return $this->db->update('company_details');
    }
	
	
	function insert_cmpbankdetails($cmpaccountdata) {
        return $this->db->insert("company_details", $cmpaccountdata);
    }

    function update_cmpbankdetails($userid, $cmpaccountdata) {
        if (empty($userid))
            return false;
        $this->db->set($cmpaccountdata);
        $this->db->where('user_id', $userid);
        return $this->db->update('company_details');
    }
	
	function insert_kycdetails($kycdata)
	{
        return $this->db->insert("company_details", $kycdata);
    }

    function update_kycdetails($userid, $kycdata) {
        if (empty($userid))
            return false;
        $this->db->set($kycdata);
        $this->db->where('user_id', $userid);
        return $this->db->update('company_details');
    }
	
	
	function insert_acceptagreement($accpt_data)
	{
        return $this->db->insert("company_details", $accpt_data);
    }
	
	function acceptagreementupdate($userid, $accpt_data)
	{
		if (empty($userid))
            return false;
        $this->db->set($accpt_data);
        $this->db->where('user_id', $userid);
        return $this->db->update('company_details');
	}
	
	
	function insert_agreementupload($accpt_data)
	{
        return $this->db->insert("company_details", $accpt_data);
    }
	
	function updateuploadagreement($userid, $accpt_data)
	{
		if (empty($userid))
            return false;
        $this->db->set($accpt_data);
        $this->db->where('user_id', $userid);
        return $this->db->update('company_details');
	}

    function insert_warehousedetails($warehosue_data)
    {
        return $this->db->insert("warehouse", $warehosue_data);
    }

    function get_bankdetails($cmp_accifsc)
    {
        $this->db->select("bank_details.bank_name,bank_details.bank_ifsc,bank_details.bank_branch,bank_details.bank_address,bank_details.bank_city,bank_details.bank_district,bank_details.bank_state");
        $this->db->where('bank_details.bank_ifsc', $cmp_accifsc);
        $q = $this->db->get('bank_details');
        return $q->result();
    }
    
    function insert_guarentee_docs($guarentee_docs_data)
    {
        return $this->db->insert($this->guarentee_docs_table, $guarentee_docs_data);
    }

    function get_guarentee_docs($user_id)
    {
        $this->db->select('*');
        $this->db->from($this->guarentee_docs_table);
        $this->db->where(['user_id'=>$user_id]);
        $query = $this->db->get();
        return $query->result();
        
    }

    function checkimg($userid)
    {
        if (!$userid)
            return false;
        $this->db->select("company_details.cmp_gstimg");
        $this->db->where('company_details.user_id', $userid);
        $q = $this->db->get('company_details');
        return $q->row();
    }

    function getCompanyUserByUserID($userid = false) {
        if (!$userid)
            return false;
        $this->db->where('id', $userid);
        $q = $this->db->get('customer_user');
        return $q->row();
    }

    function add_new_bank($insertaccountdata)
    {
        return $this->db->insert("bank_details", $insertaccountdata);
    }

    function get_duplicate_data_kyc($cmp_pan = false, $kyc_id=false,  $gst=false)
    {
        if (!$cmp_pan || !$kyc_id)
            return false;
        $where = "cmp_pan='$cmp_pan' OR kycdoc_id='$kyc_id'OR cmp_gstno='$gst'";
        $this->db->where($where);
        $q = $this->db->get('company_details');
        return $q->result();
    }

    
    function get_new_bank($cmp_accifsc = false)
    {
        if (!$cmp_accifsc)
            return false;
        $this->db->select("bank_details.bank_status");              
        $this->db->join('company_details', 'company_details.cmp_accifsc = bank_details.bank_ifsc', 'LEFT');
        $this->db->where('bank_details.bank_ifsc',$cmp_accifsc);
        $this->db->where('bank_details.bank_status','1');
        $q = $this->db->get('bank_details');
        return $q->result();
    }

    function checkB2chOrders($user_id){

        if (!$user_id)
            return false;
        $this->db->select('count(*) as total');
        $this->db->where('user_id',$user_id);
        $this->db->where('business_type','b2c_heavy');
        $this->db->limit(1);
        $q = $this->db->get('orders');
        return $q->row()->total ?? 0;

    }


    function profile_details($user_id)
    {
        if (!$user_id)
            return false;
        $this->db->select("company_details.*");              
        $this->db->where('company_details.user_id',$user_id);
        $q = $this->db->get('company_details');
        return $q->row();

    }

}

?>