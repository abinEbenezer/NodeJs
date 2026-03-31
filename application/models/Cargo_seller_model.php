<?php
class Cargo_seller_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'cargo_sellers';
    }

    function getConsignerList($query = false, $user_id = false)
    {
        $this->db->group_start();
        $this->db->where("seller_name LIKE '" . $query . "%'", NULL, FALSE);
        $this->db->or_like('seller_company_name', $query);
        $this->db->group_end();

        $this->db->where('user_id', $user_id);

        // $this->db->like('fname', $query,'after');
        $this->db->group_by('id');
        $this->db->order_by("seller_name", "asc");

        $q = $this->db->get($this->table);
        //echo $this->db->last_query();
        return $q->result();
    }

    function getConsignerListById($id = false, $user_id = false)
    {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
}