<?php

class Weight_credits_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->credit_table = 'weight_credits';
    }

    function insert_note($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->credit_table, $save);
        return $this->db->insert_id();
    }

    function getWeightCreditHistory($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select("
        cn.group_id, 
        sum(cn.amount) as credit_amount,
        cn.created as credit_created,
        ");

        if (!empty($filter['start_date'])) {
            $this->db->where("cn.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("cn.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('cn.user_id', $filter['seller_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('s.awb_number', $filter['awb_no']);
        }


        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->order_by('cn.created', 'desc');
        $this->db->group_by('cn.group_id');

        $this->db->join('order_shipping as s', 's.id = cn.ref_id', 'LEFT');

        $this->db->from($this->credit_table . " as cn");
        $q = $this->db->get();
        return $q->result();
    }

    function countWeightCreditHistory($filter = array())
    {
        $this->db->select("count(DISTINCT cn.group_id) as total");

        if (!empty($filter['start_date'])) {
            $this->db->where("cn.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("cn.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('cn.user_id', $filter['seller_id']);
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('s.awb_number', $filter['awb_no']);
        }



        $this->db->join('order_shipping as s', 's.id = cn.ref_id', 'LEFT');

        $this->db->from($this->credit_table . " as cn");
        $q = $this->db->get();
        return $q->row()->total;
    }

    function getWeightCreditHistoryAWB($group_id = false)
    {
        if (!$group_id)
            return false;

        $this->db->select("
        cn.*,
        s.awb_number,
        u.company_name,
        u.fname,
        u.lname
        ");

        $this->db->where('cn.group_id', $group_id);

        $this->db->join('order_shipping as s', 's.id = cn.ref_id', 'LEFT');
        $this->db->join('users as u', 'u.id = cn.user_id', 'LEFT');

        $this->db->from($this->credit_table . " as cn");
        $q = $this->db->get();
        return $q->result();
    }

    function getWeightCreditHistorySeller($group_id = false)
    {
        if (!$group_id)
            return false;

        $this->db->select("
        u.fname,
        u.lname,
        u.company_name,
        sum(cn.amount) as amount
        ");

        $this->db->where('cn.group_id', $group_id);

        $this->db->group_by('cn.user_id');

        $this->db->join('users as u', 'u.id = cn.user_id', 'LEFT');

        $this->db->from($this->credit_table . " as cn");
        $q = $this->db->get();
        return $q->result();
    }
}
