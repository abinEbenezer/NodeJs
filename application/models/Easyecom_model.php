<?php

class Easyecom_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'easyecom_couriers';
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }


    function update($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $update['modified'] = time();

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }

    function getByChannel($id)
    {
        if (!$id)
            return false;

        $this->db->where('channel_id', $id);

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getByChannelCourier($channel_id = false, $courier_id = false)
    {
        if (!$channel_id || !$courier_id)
            return false;

        $this->db->where('channel_id', $channel_id);
        $this->db->where('courier_id', $courier_id);

        $query = $this->db->get($this->table);
        if ($query->num_rows() == 1)
            return $query->row();

        return FALSE;
    }
}
