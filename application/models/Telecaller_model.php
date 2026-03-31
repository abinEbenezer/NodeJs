<?php

class Telecaller_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->rules_table = 'telecallers_rules';
    }

    function delete_user_rule($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->delete($this->rules_table);

        return true;
    }

    function getByUserID($user_id = false)
    {
        if (!$user_id)
            return false;

        return $this->db->get_where($this->rules_table, array('user_id' => $user_id))->row();
        
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert($this->rules_table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $this->db->where('id', $id);
        $this->db->update($this->rules_table, $save);
        return true;
    }
}
