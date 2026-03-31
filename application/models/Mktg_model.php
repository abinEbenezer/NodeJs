<?php

class Mktg_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->users_table = 'marketing_users';
    }

    function create_user($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->users_table, $save);
        return $this->db->insert_id();
    }

    function update_user($id = false, $save = array()) {
        if (!$id || empty($save))
            return false;


        $save['modified'] = time();

        $this->db->where('id', $id);
        $this->db->set($save);
        $this->db->update($this->users_table);
        return true;
    }

}
