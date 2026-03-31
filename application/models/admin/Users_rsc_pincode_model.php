<?php

class Users_rsc_pincode_model extends MY_model {
    public function __construct(){
        parent::__construct();
        $this->table = 'user_rsc_pincode';
	}
    
	function getRecordsUserID($user_id = false) {
        if (!$user_id)
            return false;
		
		$this->db->select("user_rsc_pincode.id, user_rsc_pincode.rsc_pincode, user_rsc_pincode.disabled_rsc_pincode,");
        $this->db->where('user_rsc_pincode.user_id',$user_id);
        $q = $this->db->get($this->table);
        return $q->row();    
    }

	function getusercourierid($user_id) {
       	$this->db->select("user_rsc_pincode.user_id as userids, user_rsc_pincode.id");
        $this->db->where('user_rsc_pincode.user_id',$user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
	
	function insert_courier($save_data){
		return $this->db->insert('user_rsc_pincode', $save_data);
    }
	
	function update_courier($id, $change_data){
		if (!$id)
        return false;
        $this->db->where('user_rsc_pincode.id', $id);
        return $this->db->update($this->table, $change_data);
        
	}

    function getEnablePincode($pincode = false ,$user_id = false ){
        if (!$pincode || !$user_id)
            return false;

        $this->db->select("user_rsc_pincode.id, user_rsc_pincode.rsc_pincode");
        $this->db->where('user_rsc_pincode.user_id',$user_id);
        $q = $this->db->get($this->table);
        return $q->row(); 

    }
}
