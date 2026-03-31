<?php

class Mrp_markup_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'mrp_markup';
    }

    function getByUserId($user_id = false, $mode = 'fwd')
    {
        if (empty($user_id))
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('mode', $mode);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getDetailsByFilters($data = array())
    {
        if (empty($data))
            return false;
        
        $this->db->where('user_id', $data['user_id']);
        $this->db->where('courier_type', $data['courier_type']);
        $this->db->where('mode', $data['mode']);
        $q = $this->db->get($this->table);
        return $q->row();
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
}
?>