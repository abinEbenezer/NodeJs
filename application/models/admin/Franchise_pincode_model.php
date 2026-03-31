<?php

class Franchise_pincode_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'franchise_pincodes';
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
        if ($courier_id != '')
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

        $this->db->update_batch($this->table, $save, 'id');
        return true;
    }

    function getCourierPincodes($courier_id = false)
    {
        if ($courier_id != '')
            return false;

        $this->db->where('courier_id', $courier_id);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getPincodesList($limit = 50, $offset = 0, $filter = array(), $return_query = false)
    {
        $this->db->select('franchise_pincodes.*, courier.name as courier_name');

        if (!empty($filter['pincode'])) {
            $this->db->where('franchise_pincodes.pincode', $filter['pincode']);
        }
        if (!empty($filter['courier_id'])) {
            $this->db->where('franchise_pincodes.courier_id', $filter['courier_id']);
        }
        if (!empty($filter['order_type'])) {
            $this->db->where('franchise_pincodes.order_type', $filter['order_type']);
        }

        $this->db->limit($limit);

        $this->db->offset($offset);

        $this->db->order_by('franchise_pincodes.id', 'desc');

        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id', 'LEFT');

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
            $this->db->where('franchise_pincodes.pincode', $filter['pincode']);
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('franchise_pincodes.courier_id', $filter['courier_id']);
        }

        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id', 'LEFT');

        $q = $this->db->get($this->table);

        return $q->row()->total;
    }
}