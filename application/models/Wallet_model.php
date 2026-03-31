<?php

class Wallet_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'wallet_history';
        $this->wallet_limit_table = 'wallet_limit_history';
    }

    function insert_history($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function fetchByUserID($user_id = false, $limit = 50, $offset = 0, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('wallet_history.*, order_shipping.awb_number as awb_number,order_shipping.cargo_charges as response,order_shipping.order_type as order_type,order_shipping.business_type as business_type');

        if (!empty($filter['txn_for'])) {
            $this->db->where('txn_for', $filter['txn_for']);
        }

        if (!empty($filter['txn_ref'])) {
            $this->db->where('txn_ref', $filter['txn_ref']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->db->where('ref_id', $filter['shipment_id']);
            $this->db->where('txn_for', 'shipment');
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('wallet_history.user_id', $user_id);

        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id', 'LEFT');
        $this->db->order_by('wallet_history.id', 'desc');


        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        $this->db->select('count(*) as total');

        if (!empty($filter['txn_for'])) {
            $this->db->where('txn_for', $filter['txn_for']);
        }

        if (!empty($filter['txn_ref'])) {
            $this->db->where('txn_ref', $filter['txn_ref']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->db->where('ref_id', $filter['shipment_id']);
            $this->db->where('txn_for', 'shipment');
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }
        
        $this->db->where('wallet_history.user_id', $user_id);
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id', 'LEFT');
        $this->db->order_by('wallet_history.id', 'desc');

        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function walletDeductionsForShipment($id = false)
    {
        if (!$id)
            return false;

        $this->db->select(
            "(SUM(CASE WHEN type = 'debit' THEN amount else 0 END) - SUM(CASE WHEN type = 'credit' THEN amount else 0 END)) as total_charges, "
                . "(SUM(CASE WHEN (type = 'debit' and txn_ref = 'freight' ) THEN amount else 0 END) - SUM(CASE WHEN (type = 'credit' and txn_ref = 'freight' ) THEN amount else 0 END)) as freight_charges,"
                . "(SUM(CASE WHEN (type = 'debit' and txn_ref = 'cod' ) THEN amount else 0 END) - SUM(CASE WHEN (type = 'credit' and txn_ref = 'cod' ) THEN amount else 0 END)) as cod_charges,"
                . "(SUM(CASE WHEN (type = 'debit' and txn_ref = 'freight_weight' ) THEN amount else 0 END) - SUM(CASE WHEN (type = 'credit' and txn_ref = 'freight_weight' ) THEN amount else 0 END)) as extra_weight_charges,"
                . "(SUM(CASE WHEN (type = 'debit' and txn_ref = 'rto' ) THEN amount else 0 END) - SUM(CASE WHEN (type = 'credit' and txn_ref = 'rto' ) THEN amount else 0 END)) as rto_charges,"
                . "(SUM(CASE WHEN (type = 'debit' and txn_ref = 'rto_weight' ) THEN amount else 0 END) - SUM(CASE WHEN (type = 'credit' and txn_ref = 'rto_weight' ) THEN amount else 0 END)) as rto_weight_charges,"
        );
        $this->db->where('txn_for', 'shipment');
        $this->db->where('ref_id', $id);

        $q = $this->db->get($this->table);
        return $q->row();
    }

    function exportByCompiledRechage($user_id = false, $filter = array())
    {

        if (empty($filter))
            return false;

        $this->db->select('wallet_history.*, order_shipping.awb_number as awb_number,order_shipping.cargo_charges as response,order_shipping.order_type as order_type,order_shipping.business_type as business_type');

        if (!empty($filter['txn_for'])) {
            $this->db->where('txn_for', $filter['txn_for']);
        }

        if (!empty($filter['txn_ref'])) {
            $this->db->where('txn_ref', $filter['txn_ref']);
        }

        if (!empty($filter['shipment_id'])) {
            $this->db->where('ref_id', $filter['shipment_id']);
            $this->db->where('txn_for', 'shipment');
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }

        $this->db->where('wallet_history.user_id', $user_id);

        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id', 'LEFT');
        $this->db->order_by('wallet_history.id', 'desc');


        $this->db->from($this->table);
        return $query = $this->db->get_compiled_select();


    }

     //Function total security deposit Count
     function countSecurityDepositUser($user_id=false,$filter = array())
    {
                
                $this->db->select('count(*) as total');

                if (!empty($filter['start_date'])) {
                    $this->db->where("wallet_limit_history.created >= '" . $filter['start_date'] . "'");
                }
                if (!empty($filter['end_date'])) {
                    $this->db->where("wallet_limit_history.created <= '" . $filter['end_date'] . "'");
                }

                $this->db->where('wallet_limit_history.user_id', $user_id);   
                $this->db->join('users', 'users.id = wallet_limit_history.user_id', 'LEFT');
                $q = $this->db->get($this->wallet_limit_table);
                return $q->row()->total;

            
            
    }
    
    function fetchSecurityDepositUser($limit = 50, $offset = 0, $filter = array(),$user_id=false)
    {

                $this->db->select("wallet_limit_history.id as id,
                 wallet_limit_history.created as date,
                 wallet_limit_history.notes,
                 wallet_limit_history.balance_after,
                 wallet_limit_history.type,
                 wallet_limit_history.amount,
                 wallet_limit_history.txn_for,
                 users.fname as fname, 
                 users.lname as lname, 
                 users.company_name as company_name, 
                 users.id as uid");
                if (!empty($filter['start_date'])) {
                    $this->db->where("wallet_limit_history.created >= '" . $filter['start_date'] . "'");
                }
                if (!empty($filter['end_date'])) {
                    $this->db->where("wallet_limit_history.created <= '" . $filter['end_date'] . "'");
                }
                $this->db->where('wallet_limit_history.user_id', $user_id); 
                $this->db->limit($limit);
                $this->db->offset($offset);
                $this->db->order_by('wallet_limit_history.created', 'desc');
                $this->db->join('users', 'users.id = wallet_limit_history.user_id', 'LEFT');
                $q = $this->db->get($this->wallet_limit_table);
                return $q->result();
    
    }

}
