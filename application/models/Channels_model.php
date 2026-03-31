<?php

class Channels_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'user_channels';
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
        return $this->db->insert_id();
    }

    function getChannelsByUserID($user_id = false, $is_child_account = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        if($is_child_account){
            $this->db->where('channel_child_id', $is_child_account);
        }
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getChannelsByUserIDOwn($user_id = false){

        if (!$user_id)
          return false;

        $this->db->where('user_id', $user_id);
         
        $this->db->where('channel_child_id', 0);
        
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getChannelsByUserIDChild($user_id = false){

        if (!$user_id)
          return false;

        $this->db->where('user_id', $user_id);
         
        $this->db->where('channel_child_id !=', 0);
        
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function delete($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->delete($this->table);

        return true;
    }

    function fetchChannels($filter = array())
    {
        if (!empty($filter['channel_in'])) {
            $this->db->where_in('channel', $filter['channel_in']);
        }

        if (!empty($filter['channel_not_in'])) {
            $this->db->where_not_in('channel', $filter['channel_not_in']);
        }
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function isChannelExists($user_id = false, $channel = false, $host = false)
    {
        if (!$user_id || !$channel || !$host)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where('channel', strtolower($channel));
        $this->db->where('api_field_1', $host);


        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getChannelsByChannelName($user_id = false, $channel = false, $abandoned_active = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        if ($channel)
            $this->db->where_in('channel', $channel);
        if ($abandoned_active)
            $this->db->where('abandoned_checkouts', '1');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function checkacceptfulfilled($channel_id)
    {
        if (!$channel_id)
            return false;
        
        $this->db->where('id', $channel_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
    function fetchmarkelplace($filter = array())
    {
       
        $this->db->select("user_channels.*,users.id as user_id");
        $this->db->where('user_channels.channel', 'amazon');
        $this->db->where('users.is_franchise', 'yes');
        $this->db->order_by('user_channels.id', 'asc');
        $this->db->join('users', 'users.id = user_channels.user_id');
        $q = $this->db->get($this->table);
        return $q->result();
    }
    function Countmarkelplace()
    {
        $this->db->select("count(*) as total");
        $this->db->where('user_channels.channel', 'amazon');
        $this->db->where('users.is_franchise', 'yes');
       // $this->db->order_by('user_channels.id', 'asc');
        $this->db->join('users', 'users.id = user_channels.user_id');
       // $this->db->order_by('user_channels.id', 'asc');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }
    function getUserIdByChannelId($c_id){

        if(!$c_id)
            return false;

		$this->db->where('id', $c_id);
        $q = $this->db->get('user_channels');
		return $q->row();
    }
    public function getChannels(){
		$this->db->select("user_channels.channel,user_channels.id as channel_id, users.fname,users.lname,users.company_name,users.id as userid");
		
		$this->db->join('users', 'users.id = user_channels.user_id');
       
        $q = $this->db->get($this->table);
        return $q->result();
    }
   
    function getOtherChannelsByUserID($user_id = false, $is_child_account = false)
    {
        if (!$user_id)
            return false;

        $this->db->where('user_id', $user_id);
        $this->db->where_not_in('channel', array('woocommerce','shopify','amazon'));
        if($is_child_account){
            $this->db->where('channel_child_id', $is_child_account);
        }
        $q = $this->db->get($this->table);

        return $q->result();
    }


}
