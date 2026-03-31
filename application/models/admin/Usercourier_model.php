<?php

class Usercourier_model extends MY_model {
    public function __construct(){
        parent::__construct();
        $this->table = 'user_couriers';
	}
    
	function getRecordsUserID($user_id = false) {
        if (!$user_id)
            return false;
		
		$this->db->select("user_couriers.id, user_couriers.courier_ids, user_couriers.disabled_couriers,");
        $this->db->where('user_couriers.user_id',$user_id);
        $q = $this->db->get($this->table);
        return $q->row();    
    }

	function getusercourierid($user_id) {
       	$this->db->select("user_couriers.user_id as userids, user_couriers.id");
        $this->db->where('user_couriers.user_id',$user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
	
	function insert_courier($save_data){
		return $this->db->insert('user_couriers', $save_data);
    }
	
	function update_courier($id, $change_data){
		if (!$id)
        return false;
        $this->db->where('user_couriers.id', $id);
        return $this->db->update($this->table, $change_data);
        
	}
}
