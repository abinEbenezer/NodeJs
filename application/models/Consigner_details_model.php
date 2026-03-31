<?php
class Consigner_details_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'consigner_details';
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

    function update($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return true;
    }

    function getConsignerByOrderId($order_id = false, $user_id = false)
    {
        $this->db->where('order_id', $order_id);
        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
}