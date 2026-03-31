<?php

class Aftership_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'aftership';
    }

    function create($save = array())
    {
        if (empty($save))
            return false;


        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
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

    function getBySubdomain($subdomain = false)
    {
        if (!$subdomain)
            return false;

        $this->db->where('subdomain', $subdomain);
        $this->db->limit(1);
        $q = $this->db->get('aftership');

        return $q->row();
    }

    function getByDomain($domain = false)
    {
        if (!$domain)
            return false;

        $this->db->where('domain', $domain);
        $this->db->limit(1);
        $q = $this->db->get('aftership');

        return $q->row();
    }



    function getByUserID($userid = false)
    {
        if (!$userid)
            return false;

        $this->db->where('user_id', $userid);
        $this->db->limit(1);
        $q = $this->db->get('aftership');

        return $q->row();
    }
}
