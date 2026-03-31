<?php

class Warehouse_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'warehouse';
		$this->warehousehub_table = 'warehouse_hub';
    }
    
	function getUserAllWarehouse($limit = 50, $offset = 0,$filter = array())
	{
       	$this->db->select("warehouse.*,users.fname as user_fname, users.lname as user_lname,users.company_name,users.id as userid");
		
		if (!empty($filter['seller_id'])){
            $this->db->where('users.id', $filter['seller_id']);
        }
		
		if (!empty($filter['pincode_id']))
		{
            $this->db->where_in('warehouse.zip', $filter['pincode_id']);
        }
		
		$this->db->join('users', 'users.id = warehouse.user_id');
		$this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('id', 'desc');
		$this->db->group_by('warehouse.id');
        $q = $this->db->get($this->table);
        return $q->result();
    }
	
	function countByAllWarehouse($filter = array())
    {
        $this->db->select('count(*) as total');
        
		if (!empty($filter['seller_id'])){
            $this->db->where('users.id', $filter['seller_id']);
        }
		
		if (!empty($filter['pincode_id']))
		{
            $this->db->where_in('warehouse.zip', $filter['pincode_id']);
        }
		$this->db->join('users', 'users.id = warehouse.user_id');
		
		$q = $this->db->get($this->table);
        return $q->row()->total;
    }
	
	function create($save = array()){
        if (empty($save))
            return false;
        return $this->db->insert($this->warehousehub_table, $save);
    }
	
	function allwarehousehub($expand_pincode)
	{
		$this->db->select("warehouse_hub.*,courier.name as courier_name"
		);
        $this->db->where('warehouse_hub.pincode',$expand_pincode);
        $this->db->order_by('warehouse_hub.id', 'desc');
        $this->db->join('courier', 'courier.id = warehouse_hub.courier_id', 'LEFT');
		$q = $this->db->get($this->warehousehub_table);
        return $q->result();
	}
	
	function getwarehousehub($pincode)
	{
		$this->db->select("warehouse_hub.*,courier.name as courier_name");
        $this->db->where('warehouse_hub.pincode',$pincode);
        $this->db->order_by('warehouse_hub.id', 'desc');
        $this->db->join('courier', 'courier.id = warehouse_hub.courier_id', 'LEFT');
		$q = $this->db->get($this->warehousehub_table);
        return $q->result();
	}
	
	/*function hubrecords($hub_id)
	{
		$this->db->select("warehouse_hub.*,courier.name as courier_name");
        $this->db->where('warehouse_hub.id',$hub_id);
        $this->db->join('courier', 'courier.id = warehouse_hub.courier_id', 'LEFT');
		$q = $this->db->get($this->warehousehub_table);
        return $q->result();
	}*/
	
	function deletehub($id = false)
    {
        if (!$id)
            return false;
        $this->db->where('id', $id);
        $this->db->delete($this->warehousehub_table);
        return true;
    }

    function getUserwiseAllWarehouse($limit ,$offset,$apply_filters = array())
    {
        $this->db->select("users.id as user_id,
        users.fname as user_fname, 
        users.lname as user_lname,
        users.company_name,
        users.is_franchise,
        users.is_rsc,
        users.email,
        users.company_name,
        count('warehouse.user_id') as no_of_warehouse");
       
        if (!empty($apply_filters['seller_id']))
                {
                    $this->db->where_in('users.id', $apply_filters['seller_id']);
                }
        if (!empty($apply_filters['start_date'])) {
                    $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
                }
        
       if (!empty($apply_filters['end_date'])) {
                    $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
                }
        if(!empty($apply_filters['user_type'])) {

        if($apply_filters['user_type']=='franchise')
            {
            $this->db->where("users.is_franchise",'yes');
            $this->db->where("users.is_rsc",'no');
            }
         else
            {
            $this->db->where("users.is_franchise",'yes');
            $this->db->where("users.is_rsc",'yes');  
            }
        }
        else
        {
        $this->db->where("users.is_franchise",'yes');  
        }
        if (!empty($apply_filters['pincode']))
        {
            $this->db->where_in('warehouse.zip', explode(",",$apply_filters['pincode']));
        }
        if (!empty($apply_filters['city']))
        {
            $array_like = explode(',', $apply_filters['city']);
           foreach($array_like as $value) {
                $like_statements[] = "warehouse.city LIKE '%" . $value . "%'";
            }
            $like_string = "(" . implode(' OR ', $like_statements) . ")";
            $this->db->where($like_string);
        }
        
        $this->db->where('parent_id', '0');
        $this->db->group_by('warehouse.user_id'); 
        $this->db->order_by("users.fname", "asc");
        $this->db->join('users', 'warehouse.user_id =users.id', 'LEFT');
              
         $this->db->limit($limit);
         $this->db->offset($offset);
        $q = $this->db->get('warehouse');
        return $q->result();

    }

    function CountUserwiseAllWarehouse($apply_filters = array())
    {
        $this->db->select("count(*) as total");
        $this->db->where('parent_id', '0');
        $this->db->order_by("users.fname", "asc");
      
       if (!empty($apply_filters['seller_id']))
                {
                    $this->db->where_in('users.id', $apply_filters['seller_id']);
                }
        if (!empty($apply_filters['start_date'])) {
            $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
        }

        if (!empty($apply_filters['end_date'])) {
            $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
        }
       if(!empty($apply_filters['user_type'])) {

        if($apply_filters['user_type']=='franchise')
        {
         $this->db->where("users.is_franchise",'yes');
         $this->db->where("users.is_rsc",'no');
        }
        else
        {
        
        $this->db->where("users.is_franchise",'yes');
        $this->db->where("users.is_rsc",'yes');  
        }
       }
        else
        {
            $this->db->where("users.is_franchise",'yes');  
        }
        if (!empty($apply_filters['pincode']))
        {
            $this->db->where_in('warehouse.zip', explode(",",$apply_filters['pincode']));
        }
        if (!empty($apply_filters['city']))
        {
            $array_like = explode(',', $apply_filters['city']);
           foreach($array_like as $value) {
                $like_statements[] = "warehouse.city LIKE '%" . $value . "%'";
            }
            $like_string = "(" . implode(' OR ', $like_statements) . ")";
            $this->db->where($like_string);
        }
        $this->db->where('parent_id', '0');
        $this->db->group_by('warehouse.user_id'); 
        $this->db->join('users', 'warehouse.user_id =users.id', 'LEFT');
        $q = $this->db->get('warehouse');
        return count($q->result());
        

    }
    function CountWarehouse($apply_filters = array())
    {
        if (!empty($apply_filters['pincode']))
        {
            $this->db->where_in('zip', explode(",",$apply_filters['pincode']));
        }
        if (!empty($apply_filters['city']))
        {
            $array_like = explode(',', $apply_filters['city']);
           foreach($array_like as $value) {
                $like_statements[] = "warehouse.city LIKE '%" . $value . "%'";
            }
            $like_string = "(" . implode(' OR ', $like_statements) . ")";
            $this->db->where($like_string);
        }

        $this->db->select('count(*) as total');
        if (!empty($apply_filters['seller_id']))
        {
            $this->db->where_in('user_id', $apply_filters['seller_id']);
        }
       // $this->db->where("user_id",$seller_id);
        $q =  $this->db->get('warehouse');
        return $q->row()->total;


    }
    function getAllWarehouse($limit, $offset ,$apply_filters = array())
    {
        // pr($apply_filters,1);
        $this->db->select('*');
        if (!empty($apply_filters['seller_id']))
        {
            $this->db->where_in('user_id', $apply_filters['seller_id']);
        }
        if (!empty($apply_filters['start_date'])) {
            $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
        }

        if (!empty($apply_filters['end_date'])) {
            $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
        }
       if(!empty($apply_filters['user_type'])) {

        if($apply_filters['user_type']=='franchise')
        {
         $this->db->where("users.is_franchise",'yes');
         $this->db->where("users.is_rsc",'no');
        }
        else
        {
        
        $this->db->where("users.is_franchise",'yes');
        $this->db->where("users.is_rsc",'yes');  
        }
       }
        else
        {
            $this->db->where("users.is_franchise",'yes');  
        }
        if (!empty($apply_filters['pincode']))
        {
            $this->db->where_in('warehouse.zip',explode(",",$apply_filters['pincode']));
        }
        if (!empty($apply_filters['city']))
        {
          //  $this->db->where_in('warehouse.city', explode(",",$apply_filters['city']));
        //  $this->db->like('warehouse.city', array($apply_filters['city']));
           $array_like = explode(',', $apply_filters['city']);

           $like_statements = array();

           foreach($array_like as $value) {
               $like_statements[] = "warehouse.city LIKE '%" . $value . "%'";
           }
           
           $like_string = "(" . implode(' OR ', $like_statements) . ")";
           $this->db->where($like_string);
        }
       // $this->db->where("user_id",$seller_id);
        $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->join('users','users.id = warehouse.user_id');
        $q = $this->db->get('warehouse');
        return $q->result();
    }

    function exportUserwiseAllWarehouseCount($limit ,$offset,$apply_filters = array())
    {
        $this->db->select("users.id as user_id,
        users.fname as user_fname, 
        users.lname as user_lname,
        users.company_name,
        users.is_franchise,
        users.email,
        count('warehouse.user_id') as no_of_warehouse");
       
        if (!empty($apply_filters['seller_id']))
                {
                    $this->db->where_in('users.id', $apply_filters['seller_id']);
                }
        if (!empty($apply_filters['start_date'])) {
                    $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
                }
        
       if (!empty($apply_filters['end_date'])) {
                    $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
                }
    if(!empty($apply_filters['user_type'])) {
       if($apply_filters['user_type']=='franchise')
        {
         $this->db->where("users.is_franchise",'yes');
         $this->db->where("users.is_rsc",'no');
        }
        else
        {
        $this->db->where("users.is_franchise",'yes');
        $this->db->where("users.is_rsc",'yes');  
        }
      }
       else
       {
        $this->db->where("users.is_franchise",'yes');
       }
       if (!empty($apply_filters['pincode']))
        {
            $this->db->where_in('warehouse.zip',explode(",",$apply_filters['pincode']));
        }
        if (!empty($apply_filters['city']))
        {
           $array_like = explode(',', $apply_filters['city']);
           $like_statements = array();
           foreach($array_like as $value) {
               $like_statements[] = "warehouse.city LIKE '%" . $value . "%'";
           }
           $like_string = "(" . implode(' OR ', $like_statements) . ")";
           $this->db->where($like_string);
        }
        $this->db->where('parent_id', '0');
       $this->db->group_by('warehouse.user_id'); 
        $this->db->order_by("users.fname", "asc");
       $this->db->join('users', 'warehouse.user_id =users.id', 'LEFT');
              
         $this->db->limit($limit);
         $this->db->offset($offset);
         $this->db->from('warehouse');
        return $query =   $this->db->get_compiled_select();
      

    }
}
