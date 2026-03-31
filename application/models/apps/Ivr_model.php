<?php

class Ivr_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->table = 'ivr_settings';
        $this->calls_table = 'ivr_calls';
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

    function getUserSettings($user_id = false) {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function insert_call($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->calls_table, $save);
        return $this->db->insert_id();
    }

    function update_call($id = false, $save = array()) {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->calls_table);
        return true;
    }

    function updateByCallSid($sid = false, $save = array()) {
        if (empty($save) || empty($sid))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('call_id', $sid);
        $this->db->update($this->calls_table);
        return true;
    }

    function getHistory($type = 'order', $ref_id = false) {
        if (!$ref_id)
            return false;

        $this->db->where('type', $type);
        $this->db->where('ref_id', $ref_id);
        $this->db->where('call_id !=', '');
        $this->db->order_by('created', 'desc');
        $q = $this->db->get($this->calls_table);
        return $q->result();
    }

}
