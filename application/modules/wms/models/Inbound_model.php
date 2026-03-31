<?php

class Inbound_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'wms_inbounds';
    }

    function getUserAllInbounds($user_id = false)
    {

        if (!$user_id)
            return false;

        $this->db->select("i.*, c.product_name, c.product_sku, c.master_sku");

        $this->db->where('i.user_id', $user_id);
        $this->db->order_by('i.id', 'desc');

        $this->db->join('catalog_products c', 'c.id = i.catalog_id', 'LEFT');
        $q = $this->db->get($this->table . ' as i');
        return $q->result();
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id, $update = array())
    {
        if (empty($id) || empty($update))
            return false;
        $this->db->set($update);
        $this->db->where('id', $id);
        return $this->db->update($this->table);
    }
}
