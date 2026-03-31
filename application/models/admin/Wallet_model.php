<?php

class Wallet_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->history_table = 'wallet_history';
        $this->revenue_neft_table = 'revenue_neft_payments';
        $this->revenue_online_table = 'revenue_payments';
        $this->wallet_limit_table = 'wallet_limit_history';
        
    }

    function insert_history($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->history_table, $save);
        return $this->db->insert_id();
    }

    function fetchByUserID($limit = 50, $offset = 0, $filter = array())
    { 
        // pr($filter,1);
        $this->db->select('wallet_history.*,users.fname,users.lname,users.company_name,users.id as userid,order_shipping.awb_number as awb_number,users.is_franchise,users.is_rsc,users.login_role');

        if (!empty($filter['txn_for'])) {
            if (strtolower(trim($filter['txn_for'])) == "all_payments") {
                $this->db->where_in('txn_for', array('cod', 'neft', 'recharge'));
            } else {
                $this->db->where('txn_for', $filter['txn_for']);
            }
        }

        if (!empty($filter['shipment_id'])) {
            $this->db->where('ref_id', $filter['shipment_id']);
            $this->db->where('txn_for', 'shipment');
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['users'])) {
            if ($filter['users'] == 'rsc') {
                $this->db->where_in('users.is_rsc', 'yes');
                $this->db->where('users.is_franchise', 'yes');
            } 
            else if($filter['users'] == '1')
            {
                $this->db->where('users.login_role', 1);
            }
            else {
                $this->db->where_in('users.is_rsc', 'no');
                $this->db->where('users.is_franchise', $filter['users']);
            }
        }
        else
        {
            //$this->db->where('users.is_franchise', 'yes');
            $this->db->group_start();
            $this->db->or_where('users.is_franchise', 'yes');
            $this->db->or_where('users.login_role', '1');
            $this->db->group_end();
        }

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
            $this->db->where('txn_for', 'shipment');

        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('wallet_history.created', 'desc');
        $this->db->join('users', 'users.id = wallet_history.user_id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id', 'LEFT');
        $q = $this->db->get($this->history_table);
        // pr($this->db->last_query(),1);    

        return $q->result();
    }

    function countByUserID($filter = array())
    {
        $this->db->select('count(*) as total');

        if (!empty($filter['txn_for'])) {
            if (strtolower(trim($filter['txn_for'])) == "all_payments") {
                $this->db->where_in('txn_for', array('cod', 'neft', 'recharge'));
            } else {
                $this->db->where('txn_for', $filter['txn_for']);
            }
        }
        if (!empty($filter['shipment_id'])) {
            $this->db->where('ref_id', $filter['shipment_id']);
            $this->db->where('txn_for', 'shipment');
        }
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['users'])) {
            if ($filter['users'] == 'rsc') {
                $this->db->where_in('users.is_rsc', 'yes');
                $this->db->where('users.is_franchise', 'yes');
            }
            else {
                $this->db->where_in('users.is_rsc', 'no');
                $this->db->where('users.is_franchise', $filter['users']);
            }
        }
        else if ($this->db->where('users.login_role', '1')) {
            $this->db->where('users.login_role', '1');
        } 
        else{
            $this->db->where('users.is_franchise', 'yes');
        }        

        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
            $this->db->where('txn_for', 'shipment');
        }

        //$this->db->where('wallet_history.txn_for', 'recharge');
        $this->db->join('users', 'users.id = wallet_history.user_id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id', 'LEFT');
        $q = $this->db->get($this->history_table);
        

        return $q->row()->total;
    }

    function shippingChargesLogs($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('wallet_history.id as wallet_id, wallet_history.notes as wallet_note, order_shipping.*, courier.name as courier_name,users.fname,users.lname,users.company_name');
        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('wallet_history.shipment_id !=', '0');
        $this->db->order_by('wallet_history.created', 'desc');
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.shipment_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->join('users', 'users.id = wallet_history.user_id', 'LEFT');
        $q = $this->db->get($this->history_table);
        return $q->result();
    }

    function countShippingChargesLogs($filter = array())
    {
        $this->db->select('count(*) as total');
        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }
        $this->db->where('wallet_history.shipment_id !=', '0');
        $this->db->order_by('wallet_history.created', 'desc');
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.shipment_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->history_table);
        return $q->row()->total;
    }

    function sellerWallerRechargeNAdjustments($user_id = false, $limit = 50, $offset = 0)
    {

        if (!$user_id)
            return false;


        $this->db->where_in('txn_for', array('recharge', 'neft', 'cod'));

        $this->db->where('user_id', $user_id);


        $this->db->order_by('wallet_history.created', 'desc');

        $q = $this->db->get($this->history_table);
        return $q->result();
    }

    function consolidated_wallet($filter = array())
    {
        $this->db->select(
            "u.id as user_id,"
                . "u.fname as user_fname,"
                . "u.lname as user_lname,"
                . "u.company_name as company_name,"
                . "u.wallet_balance,"
                . "sum(case when (w.type = 'credit') then w.amount else 0 end) as credit_amount,"
                . "sum(case when (w.type = 'debit') then w.amount else 0 end) as debit_amount"
        );


        if (!empty($filter['seller_id'])) {
            $this->db->where_in('w.user_id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("w.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("w.created <= '" . $filter['end_date'] . "'");
        }

        $this->db->group_by('u.id');

        $this->db->join('users as u', 'u.id = w.user_id', 'LEFT');
        $this->db->from($this->history_table . ' as w ');
        //echo $this->db->last_query();die;
        return $query =   $this->db->get_compiled_select();
    }


    function exportDetailedWalletReport($filter = array())
    {
   
      $this->db->select('wallet_history.*,users.fname,users.lname,users.company_name,users.id as user_id, order_shipping.id as shipment_id , order_shipping.awb_number');


        if (!empty($filter['seller_id'])) {
            $this->db->where_in('wallet_history.user_id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }
        
        $this->db->order_by('wallet_history.created', 'desc');
        $this->db->join('users', 'users.id = wallet_history.user_id', 'LEFT');
        $this->db->join('order_shipping', "wallet_history.txn_for='shipment' and order_shipping.id = wallet_history.ref_id", 'LEFT');
        $q = $this->db->from($this->history_table);
        return  $query =   $this->db->get_compiled_select();
        
    }


    
   //Function total security deposit Count
     function countSecurityDepositUser($filter = array())
    {
                
                $this->db->select('count(*) as total');

                if (!empty($filter['start_date'])) {
                    $this->db->where("wallet_limit_history.created >= '" . $filter['start_date'] . "'");
                }
                if (!empty($filter['end_date'])) {
                    $this->db->where("wallet_limit_history.created <= '" . $filter['end_date'] . "'");
                }

                if (!empty($filter['seller_id'])) {
                    $this->db->where_in('users.id', $filter['seller_id']);
                }
                // if (!empty($filter['company_type']) && $filter['company_type']=='ecom') {
                //     $this->db->where('users.is_franchise', 'no');
                // }
                if (!empty($filter['company_type']) && $filter['company_type']=='franchise') {
                    $this->db->where('users.is_franchise', 'yes');
                    $this->db->where('users.is_rsc', 'no');
                }
                else
                if (!empty($filter['company_type']) && $filter['company_type']=='is_rsc_franchise') {
                    $this->db->where('users.is_franchise', 'yes');
                    $this->db->where('users.is_rsc', 'yes');
                }
                elseif ($this->db->where('users.login_role', '1')) {
                    $this->db->where('users.login_role', '1');
                } 
                else
                {
                    $this->db->group_start();
                    $this->db->where('users.is_franchise', 'yes'); $this->db->or_group_start();
                    $this->db->where('users.login_role', 1);
                    $this->db->where('users.is_franchise !=', 'yes');  
                    $this->db->where('users.is_rsc !=', 'yes');        
                    $this->db->group_end();

                    $this->db->group_end();
                }
                
                $this->db->join('users', 'users.id = wallet_limit_history.user_id', 'LEFT');
                $q = $this->db->get($this->wallet_limit_table);
                return $q->row()->total;

            
            
    }
    
    function fetchSecurityDepositUser($limit = 50, $offset = 0, $filter = array())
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
                if (!empty($filter['seller_id'])) {
                    $this->db->where_in('users.id', $filter['seller_id']);
                }

                // if (!empty($filter['company_type']) && $filter['company_type']=='ecom') {
                //     $this->db->where('users.is_franchise', 'no');
                // }
                if (!empty($filter['company_type']) && $filter['company_type']=='franchise') {
                    $this->db->where('users.is_franchise', 'yes');
                    $this->db->where('users.is_rsc', 'no');
                }
                else
                if (!empty($filter['company_type']) && $filter['company_type']=='is_rsc_franchise') {
                    $this->db->where('users.is_franchise', 'yes');
                    $this->db->where('users.is_rsc', 'yes');
                }
                else
                {
                    $this->db->group_start();
                    $this->db->where('users.is_franchise', 'yes');
                     $this->db->or_group_start();
                    $this->db->where('users.login_role', 1);
                    $this->db->where('users.is_franchise !=', 'yes');  
                    $this->db->where('users.is_rsc !=', 'yes');
                    $this->db->group_end();                
                    $this->db->group_end();
                }

                $this->db->limit($limit);
                $this->db->offset($offset);
                $this->db->order_by('wallet_limit_history.created', 'desc');
                $this->db->join('users', 'users.id = wallet_limit_history.user_id', 'LEFT');
                $q = $this->db->get($this->wallet_limit_table);
                return $q->result();
    
    }

    
    
    function fetchByUserID_new($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('wallet_history.*,users.fname,users.lname,users.company_name,users.id as userid,order_shipping.awb_number as awb_number,order_shipping.ship_status');
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }
        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where_in('ship_status', array('lost','damaged'));
        $this->db->where_in('wallet_history.txn_ref', array('lost_cn','damaged_cn'));
        $this->db->where('type','credit');
        $this->db->order_by('wallet_history.created', 'desc');
        $this->db->join('users', 'users.id = wallet_history.user_id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id');
        $q = $this->db->get($this->history_table);
        //echo $this->db->last_query();die;
        return $q->result();
    }
   
    function countByUserID_new($filter = array())
    {
        $this->db->select('count(*) as total');
        if (!empty($filter['awb_no'])) {
            $this->db->where_in('order_shipping.awb_number', $filter['awb_no']);
        }
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['start_date'])) {
            $this->db->where("wallet_history.created >= '" . $filter['start_date'] . "'");
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("wallet_history.created <= '" . $filter['end_date'] . "'");
        }
        $this->db->where_in('ship_status', array('lost','damaged'));
        $this->db->where('type','credit');
        $this->db->join('users', 'users.id = wallet_history.user_id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.id = wallet_history.ref_id');
        $q = $this->db->get($this->history_table);
        return $q->row()->total;
    }    
}
