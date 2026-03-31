<?php

class Zonal_head_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'zonal_head';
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

    function deleteAllzonalheads()
    {
        $this->db->where('id>', 0);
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

        $this->db->update_batch($this->table, $save, 'id');
        return true;
    }

    
    function getZonalheadList($limit = 50, $offset = 0, $filter = array(), $return_query = false)
    {
        
        $this->db->select('*');

        // if (!empty($filter['pincode'])) {
        //     $this->db->where('pincodes.pincode', $filter['pincode']);
        // }
       

        $this->db->limit($limit);

        $this->db->offset($offset);

        if ($return_query) {
            $this->db->from($this->table);
            return $query =   $this->db->get_compiled_select();
        } else {
            $q = $this->db->get($this->table);
            return $q->result();
        }
    }

    function countZonalheads($filter = array())
    {
        $this->db->select('count(*) as total');

        // if (!empty($filter['pincode'])) {
        //     $this->db->where('pincodes.pincode', $filter['pincode']);
        // }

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
}