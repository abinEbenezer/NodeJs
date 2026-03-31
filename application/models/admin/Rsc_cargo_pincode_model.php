<?php

class Rsc_cargo_pincode_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'rsc_cargo_pincodes';
        $this->courier_table = 'courier';
    }

    function insertpincode($save = array())
    {
        if (empty($save))
            return false;
        return $this->db->insert($this->table, $save);
    }

    function update($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return true;
    }

    function deleteCourierPincodes($courier_id  = false)
    {
        if (!$courier_id)
            return false;

        $this->db->where('courier_id', $courier_id);
        $this->db->delete($this->table);
        return true;
    }

    function batchInsert($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert_batch($this->table, $save);
        return true;
    }
    function batchUpdate($save = array())
    {
        if (empty($save))
            return false;

        $this->db->update_batch($this->table, $save, 'pincode');
        return true;
    }

    function getCourierPincodes($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where_in('pincode', $pincode);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getPincodesList($limit = 50, $offset = 0, $filter = array(), $return_query = false)
    {
        $this->db->select('*');

        if (!empty($filter['pincode'])) {
            $this->db->where_in('rsc_cargo_pincodes.pincode', $filter['pincode']);
        }
        
        $this->db->limit($limit);

        $this->db->offset($offset);

        $this->db->order_by('rsc_cargo_pincodes.id', 'desc');

        if ($return_query) {
            $this->db->from($this->table);
            return $query =   $this->db->get_compiled_select();
        } else {
            $q = $this->db->get($this->table);
            return $q->result();
        }
    }

    function countPincodes($filter = array())
    {
        $this->db->select('count(*) as total');

        if (!empty($filter['pincode'])) {
            $this->db->where_in('rsc_cargo_pincodes.pincode', $filter['pincode']);
        }

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    public function Get_CourierPincodes($courier_id  = false)
    {
        if (!$courier_id)
            return false;

        $this->db->where_in('courier_id', $courier_id);
        $q= $this->db->get($this->table);
        return $q->result();
    }


    function getPickupService($pincode = false, $order_type = 'cargo')
    {
        if (!$pincode)
            return false;

        $this->db->select("rsc_cargo_pincodes.*,courier.*, courier.id AS courier_id");
        $this->db->where('courier.order_type', $order_type);
        $this->db->where('courier.status', '1');
        $this->db->where('courier.reverse_pickup', '0');

        $this->db->where('rsc_cargo_pincodes.pincode', $pincode);
        $this->db->where('rsc_cargo_pincodes.pickup', 'Y');
        //$this->db->where('rsc_cargo_pincodes.on_approval', 1);
        $this->db->group_by('courier.id');

        $this->db->join('rsc_cargo_pincodes', 'rsc_cargo_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');

        $q = $this->db->get($this->courier_table);
        return $q->result();

    }


    function getPincodeService($user_id = false, $pincode = false, $method = false, $order_type = 'cargo', $courier_type = false)
    {
        if (!$pincode || !$user_id)
            return false;

        $this->db->select("rsc_cargo_pincodes.*, courier.*, courier.id AS courier_id, franchise_courier.api_field_6 as courier_order_type");

        $this->db->where('rsc_cargo_pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('franchise_courier.status', '1');

        $this->db->where('courier.user_id', $user_id);
        $this->db->where('courier.order_type', $order_type);
        
        if($courier_type != '') { $this->db->where('courier.courier_type', $courier_type); }
        $this->db->group_by('courier.id');

        $this->db->join('rsc_cargo_pincodes', 'rsc_cargo_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');

        $q = $this->db->get($this->courier_table);
        
        return $q->result();
    }

    function checkpincodeindb($pincode)
    {
        $this->db->select("pincode");
        $this->db->from('rsc_cargo_pincodes');
        $this->db->where('rsc_cargo_pincodes.pincode', $pincode);
        return $this->db->get()->row();
    }

    function rscPincodeShowingToUsers($pincode= false)
    {
        $this->db->where('on_approval', '1');
        $this->db->order_by('id', 'ASC');
        if(!empty($pincode))
        {
            $this->db->where_not_in('pincode', $pincode); 
        }
        $q = $this->db->get($this->table);
        return $q->result();
    
    }
}