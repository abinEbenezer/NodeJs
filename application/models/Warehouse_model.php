<?php

class Warehouse_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'warehouse';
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

    function getUserAllWarehouse($user_id = false, $only_active = false,$filter=array())
    {
        if (!$user_id)
            return false;

        $this->db->select('w.*');
        $this->db->from("$this->table w");
        $this->db->where('w.user_id', $user_id);
        if (!empty($filter['warehouse_type']) && ($filter['warehouse_type']=='primary')) 
        {
        $this->db->where('w.is_default', '1');
        } 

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

        $this->db->where('id', $id);
        $this->db->set($save);
        $this->db->update($this->table);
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
        $this->db->select("warehouse.id, warehouse.name,warehouse.contact_name,warehouse.phone,warehouse.address_1,warehouse.address_2,warehouse.city,warehouse.state,warehouse.zip");
        $this->db->where('warehouse.phone', $phone);
        $this->db->where('warehouse.is_default', '1');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getUserDefaultWarehousebyPhone($user_id = false, $phone)
    {
        if (!$user_id)
            return false;
        $this->db->where('warehouse.phone', $phone);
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

        $query =  $this->db->query("SELECT w.id,w.user_id,COUNT(w.user_id) as total FROM `warehouse` w LEFT JOIN users u ON u.id=w.user_id WHERE w.is_default ='1' AND u.is_franchise='yes' GROUP by w.user_id HAVING(COUNT(w.user_id)) > 1");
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


    function getUserHubDefaultWarehouse($center_id=false)
    {
        $this->db->select('*');
       
        $this->db->where('hubid',$center_id);
       
        $q = $this->db->get('hubdetails');
        return $q->result();
    
    }

    function getUserHubDetailsWarehousecity()
    {

        $this->db->select('city');
        $this->db->group_by('city');
        $q = $this->db->get('hubdetails');
        return $q->result();
    }
}
