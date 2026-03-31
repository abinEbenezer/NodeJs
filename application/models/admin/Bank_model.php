<?php

class Bank_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'wallet_bank_transfer';
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $update = false)
    {
        if (!$id || !$update)
            return false;

        $this->db->where('id', $id);
        $this->db->set($update);
        $this->db->update($this->table);
        return true;
    }


    function getHistory($limit = 50, $offset = 0, $filter = array())
    {
        if (!empty($filter['start_date'])) {
            $this->db->where("w.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("w.created <= " . $filter['end_date']);
        }

        if (!empty($filter['withdraw_id'])) {
            $this->db->where_in('w.id', $filter['withdraw_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->where_in("utr_number", $filter['utr_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('w.user_id', $filter['seller_id']);
        }


        if (!empty($filter['paid_status'])) {
            if ($filter['paid_status'] == 'yes')
                $this->db->where('paid', '1');

            if ($filter['paid_status'] == 'no')
                $this->db->where('paid', '0');
        }

        $this->db->limit($limit);
        $this->db->offset($offset);


        $this->db->select("w.*, users.fname as user_fname, users.email as seller_email,users.lname as user_lname, users.company_name as user_company, users.wallet_balance as wallet_balance, company_details.cmp_accntholder as account_name, company_details.cmp_accno as account_number, company_details.cmp_accifsc as ifsc_code ,company_details.cmp_bankname,company_details.cmp_bankbranch,company_details.cmp_accifsc,company_details.cmp_chequeimg,company_details.companytype,company_details.cmp_accno,company_details.cmp_acctype,company_details.cmp_bank_city,company_details.cmp_bank_state,company_details.cmp_bank_add,");
        $this->db->order_by('w.id', 'desc');
        $this->db->join('users', 'users.id = w.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = w.user_id', 'LEFT');
        $q = $this->db->get($this->table . ' as w');
        return $q->result();
    }

    function countHistory($filter = array())
    {
        if (!empty($filter['start_date'])) {
            $this->db->where("w.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("w.created <= " . $filter['end_date']);
        }


        if (!empty($filter['withdraw_id'])) {
            $this->db->where_in('w.id', $filter['withdraw_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->where_in("utr_number", $filter['utr_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('w.user_id', $filter['seller_id']);
        }

        if (!empty($filter['paid_status'])) {
            if ($filter['paid_status'] == 'yes')
                $this->db->where('paid', '1');

            if ($filter['paid_status'] == 'no')
                $this->db->where('paid', '0');
        }



        $this->db->select('count(*) as total');
        $this->db->order_by('w.id', 'desc');
        $this->db->join('users', 'users.id = w.user_id', 'LEFT');
        $q = $this->db->get($this->table . ' as w');

        return $q->row()->total;
    }
}
