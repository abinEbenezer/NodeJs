<?php

class Quickkyc_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'users';
        $this->guarentee_docs_table = 'guarentee_docs';
    }

    function getprofileByUserID($user_id = false)
    {
        if (!$user_id)
            return false;
        $this->db->select("users.*,
		company_details.*");
        $this->db->where('users.id', $user_id);
        $this->db->join('company_details', 'company_details.user_id = users.id', 'left');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function validateDuplicateUsers(Array $data)
	{
		//pr($data,1);
		extract($data);
		//$result=$this->db
		//->select('count(*) count , user_id as old_user_id ')
		// ->select('group_concat(user_id) as old_user_id ')
		// ->from('company_details')
		// ->join('users', 'users.id =company_details.user_id', 'INNER')
		// ->where('users.is_franchise', 'yes')
		// ->where('cmp_email', ($cmp_email?:NULL))
		// ->or_where('cmp_phone', ($cmp_phone?:NULL))
		// ->or_where('cmp_accno', ($cmp_accno?:NULL))
		// ->or_where('cmp_gstno', ($cmp_gstno?:NULL))
		// ->or_where('cmp_pan',($cmp_pan?:NULL))->get()->row();
		$this->db->select("group_concat(company_details.user_id) as old_user_id");
        $this->db->where('cmp_email', ($cmp_email?:NULL));
		$this->db->or_where('cmp_phone', ($cmp_phone?:NULL));
		$this->db->or_where('cmp_gstno', ($cmp_gstno?:NULL));
		$this->db->or_where('cmp_accno',($cmp_accno?:NULL));
		$this->db->or_where('cmp_pan',($cmp_pan?:NULL));
		$this->db->or_where('kycdoc_id',($cmp_adhar_number?:NULL));
		//$this->db->where('users.is_franchise', 'yes');
        //$this->db->join('users', 'users.id = company_details.user_id and users.is_franchise="yes"', 'INNER');
		$this->db->join('users', 'users.id = company_details.user_id AND (users.is_franchise = "yes" OR users.login_role = 1)', 'INNER');
	  	$result = $this->db->get('company_details')->row();
       // pr($this->db->last_query()); die;
		return $result;

	}

	function insertDuplicateRecord(Array $data)
	{
		extract($data);
		if (empty($data))
            return false;

		$this->db->where('user_id',$data['user_id']);
		$q = $this->db->get('duplicate_users');
	 
		if ( $q->num_rows() > 0 ) 
		{
		   $this->db->where('user_id',$data['user_id']);
		   $this->db->update('duplicate_users',$data);
		} else {
			$this->db->insert('duplicate_users', $data);
		}
		
	}

    function fetchDuplicatedata($user_id){
      
        $this->db->select("block_status");
        $this->db->from("duplicate_users");
        $this->db->where('user_id', $user_id);
		$this->db->group_start();
		$this->db->where('is_franchise', 'yes');
		$this->db->or_where('login_role', 1);
		$this->db->group_end();
		// $this->db->where('is_franchise', 'yes');
		//$this->db->or_where('login_role', 1);
        $this->db->order_by("id", "DESC");
        $q = $this->db->get()->row('block_status');
        return $q;
    }
}
?>