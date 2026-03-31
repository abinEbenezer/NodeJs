<?php

class Customer_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'customer_user';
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
        $this->db->where('status', "1");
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
        $this->db->where('status', "1");
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $user = $q->row();
        return !empty($user) ? $user : FALSE;
    }

    function getByUser($username = false)
    {
        if (!$username) {
            $this->error = 'Invalid User';
            return false;
        }
        $this->db->where('status', "1");
        $this->db->where('username', $username);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
        
    }

    function userByEmailPassword($username = false, $password = false)
    {
        if (!$username || !$password)
            return false;

        $this->db->where('username', $username);
        $this->db->where('password', $password);
        $this->db->where('status', "1");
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

    function getUsers($user_id =false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('cus.*,cpp.plan_name'); 
        
        if (!empty($filter['child_pricing_plan_id'])) {
            $this->db->where('cus.child_pricing_plan_id', $filter['child_pricing_plan_id']);
        }

        $this->db->where('cus.parent_id', $user_id);
        $this->db->where('cus.status', "1");
        $this->db->join('child_pricing_plan cpp', 'cpp.id = cus.child_pricing_plan_id', 'left'); 
        $q = $this->db->get("$this->table cus");
        return $q->result();
    }

    function getUserAndWarehouse($user_id =false)
    {

        if (!$user_id)
            return false;

        $this->db->select('cus.id, cus.fname,cus.lname,cus.phone ,cus.address AS address_1,cus.city,LOWER(cus.state) AS state,cus.pincode AS zip,cus.gst_number,cus.country,cus.warehouse_id,cus.username');    
        $this->db->from("$this->table cus");
        if(!empty($this->session->userdata('user_info')->is_child)){
            $this->db->where('cus.id', $this->session->userdata('user_info')->is_child);
        }
        $this->db->where('cus.status', "1");
        $this->db->where('parent_id', $user_id);
        $this->db->where('warehouse_id !=', 0);
        $this->db->join('warehouse w', 'w.id = cus.warehouse_id', 'left'); 
        $q = $this->db->get();

        return $q->result();
    }

    function getUserAndWarehouseByID($user_id =false)
    {
        if (!$user_id)
            return false;

        $this->db->select('cus.id, cus.fname,cus.lname,cus.phone ,w.address_1,w.city,LOWER(w.state) AS state,w.zip,w.gst_number,w.country,cus.warehouse_id');    
        $this->db->from("$this->table cus");
        $this->db->where('cus.id', $user_id);
        $this->db->where('cus.status', "1");
        $this->db->join('warehouse w', 'w.id = cus.warehouse_id', 'left'); 
        $q = $this->db->get();
        return $q->row();
    }

     function getUserAndWarehouseByID_B2bAPI($user_id =false)
    {
        if (!$user_id)
            return false;

        $this->db->select('cus.parent_id, cus.fname,cus.lname,cus.phone ,w.address_1,w.city,LOWER(w.state) AS state,w.zip,w.gst_number,w.country,cus.warehouse_id');    
        $this->db->from("$this->table cus");
        $this->db->where('cus.parent_id', $user_id);
        $this->db->where('cus.status', "1");
        $this->db->join('warehouse w', 'w.id = cus.warehouse_id', 'left'); 
        $q = $this->db->get();
        return $q->row();
    }

    function searchCustomer($user_id =false, $query)
    {
         if (!$user_id)
            return false;

        $this->db->select('cus.id, cus.fname,cus.lname,cus.phone ,w.address_1,w.city,LOWER(w.state) AS state,w.zip,w.gst_number,w.country,cus.warehouse_id');    
        $this->db->from("$this->table cus");
        $this->db->where('cus.parent_id', $user_id);
        $this->db->where('cus.status', "1");
        $this->db->where(" (cus.fname like '%{$query}%' or cus.phone like '%{$query}%' ) ");
        $this->db->join('warehouse w', 'w.id = cus.warehouse_id', 'left'); 
        $q = $this->db->get();
        return $q->result();
    }


    function getUsers_id($user_id =false, $shipment_ids=false)
    {



        if (!$user_id)
            return false;
            $this->db->select('customer_user.*');
        $this->db->where('customer_user.parent_id', $user_id);
        $this->db->where('customer_user.status', "1");
      
        $this->db->where('orders.user_id', $user_id);
        $this->db->where('customer_user.status', "1");
        $this->db->where_in('order_shipping.id', $shipment_ids);

        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->where('order_shipping.ship_status !=', 'new');
     
       //$where = '(order_shipping.ship_status="booked" or order_shipping.ship_status= "pending pickup")';
       // $this->db->where($where);
      
        $this->db->join('customer_user', 'customer_user.id = orders.customer_id', 'left'); 
        $this->db->join('order_shipping', 'order_shipping.order_id = orders.id', 'left'); 
        $this->db->group_by('orders.customer_id');
        $q = $this->db->get('orders');
        return $q->result();
    }

    function getByID($user_id =false)
    {
        if (!$user_id)
            return false;

        $this->db->where('id', $user_id);
        $this->db->where('status', "1");
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $user = $q->row();
        return !empty($user) ? $user : FALSE;
    }

    function getCustomerUserByName($parent_id = false, $name = false)
    {
        if (!$parent_id || !$name)
            return false;

        $this->db->where('parent_id', $parent_id);
        $this->db->where('fname', $name);
        $this->db->where('status', "1");
        $this->db->limit(1);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getB2chUsers_id($user_id =false, $parent_ids=false)
    {



        if (!$user_id)
            return false;
            $this->db->select('customer_user.*');
        $this->db->where('customer_user.parent_id', $user_id);
      
        $this->db->where('orders.user_id', $user_id);
       
        $this->db->where_in('order_shipping.parent_awb_number', $parent_ids);

        $this->db->where('order_shipping.ship_status !=', 'cancelled');
        $this->db->where('order_shipping.ship_status !=', 'new');
      
        $this->db->join('customer_user', 'customer_user.id = orders.customer_id', 'left'); 
        $this->db->join('order_shipping', 'order_shipping.order_id = orders.id', 'left'); 
        $this->db->group_by('orders.customer_id');
        $q = $this->db->get('orders');
        return $q->result();
    }


    function getAllUsers()
    {
        $this->db->where('customer_all_details IS NULL');
        $this->db->limit(1500);
        $q = $this->db->get($this->table);
        return $q->result();
    }

}