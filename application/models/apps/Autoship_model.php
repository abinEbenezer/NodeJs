<?php

class Autoship_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'autoship';
    }

    function create($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array()) {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return true;
    }

    function getUserRule($user_id = false) {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

}
