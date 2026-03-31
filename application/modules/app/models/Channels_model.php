<?php

class Channels_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'user_channels';
    }

    function getChannelsByUserID($user_id = false)
    {
        if (!$user_id)
            return false;
        $this->db->select("id,channel,channel_name");
        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->result();
    }
}