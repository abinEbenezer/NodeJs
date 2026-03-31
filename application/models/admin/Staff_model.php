<?php

class Staff_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
    }

    function getAdminUsers($limit = 0, $offset = 0,$apply_filters=array())
    {
        
        $this->db->select("*");

        if (!empty($apply_filters['start_date'])) {
            $this->db->where("created >= '" . $apply_filters['start_date'] . "'");
        }

        if (!empty($apply_filters['end_date'])) {
            $this->db->where("created <= '" . $apply_filters['end_date'] . "'");
        }

        if (!empty($apply_filters['admin_permission_level'])) {

            $this->db->where('admin_permission_level', $apply_filters['admin_permission_level']);
        }

        if (!empty($apply_filters['id'])) {

            $this->db->where_in('id', $apply_filters['id']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
      //  $this->db->order_by('created', 'desc');
        $this->db->where('is_admin', '1');
        $this->db->where('user_type', 'employee');
        $q = $this->db->get('users');
     
        return $q->result();

      
    }

    function countemployee($filter = array())
    {
	
        $this->db->select('count(*) as total');

        if (!empty($filter['start_date'])) {
            $this->db->where("created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['admin_permission_level'])) {
            
			
			$this->db->where('admin_permission_level', $filter['admin_permission_level']);
        }

        if (!empty($filter['id'])) {
 
            $this->db->where_in('id', $filter['id']);
        }

        $this->db->where('is_admin', '1');
       $this->db->where('user_type','employee'); 
        $q = $this->db->get('users');
		 
        return $q->row()->total;
    }
	
    function deleteuser($exploreids)
    {
        $count = 0;
        foreach ($exploreids as $id) {
            $this->db->set('verified','2');
            $this->db->set('is_admin','0');
            $this->db->set('admin_permissions','');
            $this->db->set('admin_permission_level','');
            $this->db->where('id', $id);
            $this->db->update('users');
           // $this->db->where('user_id', $id);
          
            $count = $count + 1;
        }
        echo '<div class="alert alert-success" style="font-weight:bold">' . $count . ' Users Deleted successfully</div>';
        $count = 0;
    }
    function getAdminTelecallers()
    {
        return $this->db->get_where('users', array('is_admin' => '1', 'user_type' => 'telecaller'))->result();
    }
}
