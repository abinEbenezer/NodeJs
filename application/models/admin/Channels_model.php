<?php

class Channels_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'user_channels';
    }

    function getChannelsByUserID($limit = 50, $offset = 0,$filter = array()){
		$this->db->select("user_channels.*, users.fname,users.lname,users.company_name,users.id as userid");
		
		if (!empty($filter['start_date'])){
            $this->db->where("user_channels.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("user_channels.created <= '" . $filter['end_date'] . "'");
        }
		
		if (!empty($filter['seller_id']))
		{
            $this->db->where('users.id', $filter['seller_id']);
        }
		
		if (!empty($filter['channel']))
		{
            $this->db->where('user_channels.channel', $filter['channel']);
        }
		
		if (!empty($filter['auto_fulfill'])){
			if($filter['auto_fulfill'] == 'yes'){
				$this->db->where('user_channels.auto_fulfill','1');
				}
			else{
				$this->db->where('user_channels.auto_fulfill','0');
				}
        }
		
		if (!empty($filter['auto_cancel'])){
			if($filter['auto_cancel'] == 'yes'){
				$this->db->where('user_channels.auto_cancel','1');
				}
			else{
				$this->db->where('user_channels.auto_cancel','0');
				}
        }
		
		if (!empty($filter['auto_cod_paid'])){
			if($filter['auto_cod_paid'] == 'yes'){
				$this->db->where('user_channels.auto_cod_paid','1');
				}
			else{
				$this->db->where('user_channels.auto_cod_paid','0');
				}
        }
		$this->db->join('users', 'users.id = user_channels.user_id');
        $this->db->limit($limit);
        $this->db->offset($offset);
        $q = $this->db->get($this->table);
        return $q->result();
    }
	
	function countByUserID($filter = array())
    {
        $this->db->select('count(DISTINCT user_channels.id) as total');
		
		
		if (!empty($filter['start_date'])){
            $this->db->where("user_channels.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("user_channels.created <= '" . $filter['end_date'] . "'");
        }
		
		if (!empty($filter['seller_id']))
		{
            $this->db->where('users.id', $filter['seller_id']);
        }
		
		if (!empty($filter['channel']))
		{
            $this->db->where('user_channels.channel', $filter['channel']);
        }
		
		if (!empty($filter['auto_fulfill'])){
			if($filter['auto_fulfill'] == 'yes'){
				$this->db->where('user_channels.auto_fulfill','1');
				}
			else{
				$this->db->where('user_channels.auto_fulfill','0');
				}
        }
		
		if (!empty($filter['auto_cancel'])){
			if($filter['auto_cancel'] == 'yes'){
				$this->db->where('user_channels.auto_cancel','1');
				}
			else{
				$this->db->where('user_channels.auto_cancel','0');
				}
        }
		
		if (!empty($filter['auto_cod_paid'])){
			if($filter['auto_cod_paid'] == 'yes'){
				$this->db->where('user_channels.auto_cod_paid','1');
				}
			else{
				$this->db->where('user_channels.auto_cod_paid','0');
				}
        }
		
        $this->db->join('users', 'users.id = user_channels.user_id');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }
	function update($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $update['modified'] = time();

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update('user_channels');
        return true;
    }
}
