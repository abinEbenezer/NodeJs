<?php

class Warehousedrop_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'warehousedrop';
    }


    function getUserWarehouseByName($user_id = false, $name = false, $warehouse = array())
    {
        if (!$user_id || !$name)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('name', $name);
        if ($warehouse) {

            $this->db->where('phone', $warehouse['phone']);
            $this->db->where('city', $warehouse['city']);
            $this->db->where('state', $warehouse['state']);
            $this->db->where('zip', $warehouse['pincode']);
        }

        $this->db->limit(1);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);

        return $q->row();
    }

    function getUserWarehouse($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->limit(1);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getUserDefaultWarehouse($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('is_default', '1');
        $this->db->where('active', '1');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getUserAllWarehouse($user_id = false, $only_active = false)
    {
        if (!$user_id)
            return false;

        $this->db->select('w.*');
        $this->db->from("$this->table w");
        $this->db->where('w.user_id', $user_id);

        if (!empty($this->session->userdata('user_info')->is_child)) {
            $this->db->where('cus.id', $this->session->userdata('user_info')->is_child);
        }
        // if(!empty($this->session->userdata('user_info')->is_franchise=='yes')){
        //      $this->db->where('w.is_default', '1');

        // }

        if ($only_active)
            $this->db->where('w.active', '1');

        $this->db->join('customer_user cus', 'w.id = cus.warehouse_id', 'left');
        $this->db->order_by('w.id', 'desc');
        $this->db->group_by('w.id');

        $q = $this->db->get();

        return $q->result();
    }

    function create_drop($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert('warehousedrop', $save);
        return $this->db->insert_id();
    }

    function getUserhub($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->limit(1);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get('user_hub_details');
        return $q->row();
    }

    function gethubId($hubid = false)
    {
        if (!$hubid)
            return false;

        $this->db->where_in('hubid', $hubid);
        $this->db->order_by('hubid', 'asc');
        $q = $this->db->get('hubdetails');
        return $q->result();
    }

    function create_user_hub($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert('user_hub_details', $save);
        return $this->db->insert_id();
    }

    

    function create($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $this->db->where('order_id', $id);
        $this->db->set($save);
        $this->db->update($this->table);
        return true;
    }


    function update_user_hub($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $this->db->where('user_id', $id);
        $this->db->set($save);
        $this->db->update('user_hub_details');
        return true;
    }
    function markDefault($warehouse_id = false, $user_id = false)
    {
        if (empty($warehouse_id) || empty($user_id))
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->set('is_default', '0');
        $this->db->update($this->table);

        $save = array(
            'is_default' => '1'
        );
        $this->update($warehouse_id, $save);
        return true;
    }

    function getUserWarehouseByKey($array = array(), $parent_id = false)
    {
        $this->db->where('user_id', $parent_id);
        $this->db->where($array);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
        //    echo $this->db->last_query(); die;
        return $q->row();
    }
    function getBycustomerphone($phone)
    {
        if (!$phone)
            return false;
        $this->db->select("warehousedrop.id, warehousedrop.name,warehousedrop.contact_name,warehousedrop.phone,warehousedrop.address_1,warehousedrop.address_2,warehousedrop.city,warehousedrop.state,warehousedrop.zip");
        $this->db->where('warehousedrop.phone', $phone);
        $this->db->where('warehousedrop.is_default', '1');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getUserDefaultWarehousebyPhone($user_id = false, $phone)
    {
        if (!$user_id)
            return false;
        $this->db->where('warehousedrop.phone', $phone);
        $this->db->where('user_id', $user_id);
        $this->db->where('is_default', '1');
        $this->db->where('active', '1');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    // get warehouse 
    function getAllWarehouseIsFranchiseCount()
    {

        $query =  $this->db->query("SELECT w.id,w.user_id,COUNT(w.user_id) as total FROM `warehousedrop` w LEFT JOIN users u ON u.id=w.user_id WHERE w.is_default ='1' AND u.is_franchise='yes' GROUP by w.user_id HAVING(COUNT(w.user_id)) > 1");
        return $query->result();
    }

    function getAllWarehouseIsFranchise($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        //$this->db->where('is_default', '1');
        $this->db->where('active', '1');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getCompanyDetails($user_id = false)
    {

        if (!$user_id)
            return false;
        $this->db->select('company_details.*, u.company_name');
        $this->db->where('user_id', $user_id);
        $this->db->join('users u', 'company_details.user_id = u.id', 'left');
        $q = $this->db->get('company_details');
        return $q->row();
    }

    function getAllWarehouse()
    {

        $this->db->where('warehouse_all_details IS NULL');
        $this->db->limit(1500);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function updatebyuserId($user_id = false, $save = array())
    {
        if (!$user_id || empty($save))
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->set($save);
        $this->db->update($this->table);
        return true;
    }


    function getWarehouseLists($limit = false)
    {

        $this->db->select('id, zip,billing_state');
        $this->db->where('billing_state IS NULL');
        $this->db->limit($limit);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        // print_r($this->db->last_query());   die;

        return $q->result();
    }


    function getCitybyHubId($city=false)
    {
        if(!$city)
        return false;
        
       $this->db->select('group_concat(DISTINCT hubid) as hubid');
        $this->db->where_in('city',$city);
        $q = $this->db->get('hubdetails');
        return $q->row();
    }

    function getUserHubDetails()
    {
        $this->db->select('city');
        $this->db->group_by('city');
        $q = $this->db->get('hubdetails');
        return $q->result();
    }

    function getByOrderID($order_id = false)
    {

        if (!$order_id)
            return false;
        $this->db->select('warehousedrop.*,hubdetails.hubname,hubdetails.city as hub_city,hubdetails.hubaddress,hubdetails.state as hub_state,hubdetails.pincode as hub_pinc');
        $this->db->where('order_id', $order_id);
        $this->db->join('hubdetails', 'hubdetails.hubid = warehousedrop.hub_center_id', 'left');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getByOrderIDdetail($order_id = false)
    {

        if (!$order_id)
            return false;
        $this->db->select('warehousedrop.*,hubdetails.hubname,hubdetails.city as hub_city,hubdetails.hubaddress,hubdetails.state as hub_state,hubdetails.pincode as hub_pinc');
        $this->db->where('order_id', $order_id);
        $this->db->join('hubdetails', 'hubdetails.hubid = warehousedrop.hub_center_id', 'left');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getByHubID($hubid = false)
    {
         if (!$hubid)
            return false;

        $this->db->where('hubid', $hubid);
        $this->db->limit(1);
        $q = $this->db->get('hubdetails');
        return $q->row();
    } 


    
}
