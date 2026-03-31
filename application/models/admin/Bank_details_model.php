<?php

class Bank_details_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'bank_details';
    }

    function fetchbankdetails($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select("bank_details.*");

        if (!empty($filter['identifier'])) {
            $this->db->where('bank_details.payment_identifier', $filter['identifier']);
        }
        if (!empty($filter['acc_typr'])) {
            $this->db->where_in('bank_details.acc_type', $filter['acc_typr']);
        }
        if (!empty($filter['ifsc_code'])) {
            $this->db->where('bank_details.bank_ifsc', $filter['ifsc_code']);
        }
        if (!empty($filter['ifsc_code'])) {
            $this->db->where('bank_details.bank_ifsc', $filter['ifsc_code']);
        }
        if (!empty($filter['branch_name'])) {
            $this->db->where('bank_details.bank_branch', $filter['branch_name']);
        }
        if (!empty($filter['branch_city'])) {
            $this->db->where('bank_details.bank_city', $filter['branch_city']);
        }
        if (!empty($filter['branch_state'])) {
            $this->db->where('bank_details.bank_state', $filter['branch_state']);
        }


        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->group_by('bank_details.bank_id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($filter = array())
    {
        $this->db->select('count(DISTINCT bank_details.bank_id) as total');
        
        if (!empty($filter['identifier'])) {
            $this->db->where('bank_details.payment_identifier', $filter['identifier']);
        }
        if (!empty($filter['acc_typr'])) {
            $this->db->where_in('bank_details.acc_type', $filter['acc_typr']);
        }
        if (!empty($filter['ifsc_code'])) {
            $this->db->where('bank_details.bank_ifsc', $filter['ifsc_code']);
        }
        if (!empty($filter['ifsc_code'])) {
            $this->db->where('bank_details.bank_ifsc', $filter['ifsc_code']);
        }
        if (!empty($filter['branch_name'])) {
            $this->db->where('bank_details.bank_branch', $filter['branch_name']);
        }
        if (!empty($filter['branch_city'])) {
            $this->db->where('bank_details.bank_city', $filter['branch_city']);
        }
        if (!empty($filter['branch_state'])) {
            $this->db->where('bank_details.bank_state', $filter['branch_state']);
        }
        
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function add_new_bank($insertaccountdata)
    {
        return $this->db->insert("bank_details", $insertaccountdata);
    }


    public function edit_new_bank($editaccountdata)
    {
        $this->db->set('payment_identifier',$editaccountdata['payment_identifier']);
        $this->db->set('acc_type',$editaccountdata['acc_type']);
        $this->db->set('bank_name',$editaccountdata['bank_name']);
        $this->db->set('bank_ifsc',$editaccountdata['bank_ifsc']);
        $this->db->set('bank_branch',$editaccountdata['bank_branch']);
        $this->db->set('bank_address',$editaccountdata['bank_address']);
        $this->db->set('bank_city',$editaccountdata['bank_city']);
        $this->db->set('bank_district',$editaccountdata['bank_district']);
        $this->db->set('bank_state',$editaccountdata['bank_state']);
        $this->db->where('bank_id',$editaccountdata['bank_id']);
        $this->db->update('bank_details');
    }

    public function delete($id)
    {
        $this->db->where('bank_id',$id);
        $this->db->delete('bank_details');
    }

    public function all_BankDetails_list($bank_id=false)
    {
        $this->db->where('bank_id',$bank_id);
        $q=$this->db->get('bank_details');
        return $q->result();
    }

    function update($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $this->db->where('bank_id', $id);
        $this->db->update('bank_details', $save);
        return true;
    }

    function deleteBankRecords()
    {
        $this->db->empty_table($this->table);
        return true;
    }

    function batchInsert($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert_batch('bank_details_new', $save);
        return true;
    }

    // razor pay logs
    function countByRazorpayLogsID($filter = array())
    {

        $this->db->select('count(DISTINCT razorpay_logs.id) as total');

        if (!empty($filter['start_date'])) {
            $this->db->where("razorpay_logs.created_at >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("razorpay_logs.created_at <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['payment_id'])) {
            $this->db->where_in('razorpay_logs.payment_id', $filter['payment_id']);
        }

        if (!empty($filter['razorpay_payment_id'])) {
            $this->db->where('razorpay_logs.gateway_payment_id', $filter['razorpay_payment_id']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('razorpay_logs.user_id', $filter['seller_id']);
        }

        $q = $this->db->get('razorpay_logs');
        return $q->row()->total;
    }

    function fetchRazorpayLogs($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select("razorpay_logs.*,users.fname,users.lname,users.company_name");

        if (!empty($filter['start_date'])) {
            $this->db->where("razorpay_logs.created_at >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("razorpay_logs.created_at <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['payment_id'])) {
            $this->db->where_in('razorpay_logs.payment_id', $filter['payment_id']);
        }

        if (!empty($filter['razorpay_payment_id'])) {
            $this->db->where('razorpay_logs.gateway_payment_id', $filter['razorpay_payment_id']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('razorpay_logs.user_id', $filter['seller_id']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->group_by('razorpay_logs.id');
        $this->db->order_by('razorpay_logs.id', 'desc');
        $this->db->join('users', 'users.id = razorpay_logs.user_id', 'LEFT');
        $q = $this->db->get('razorpay_logs');
        return $q->result();
    }
    
    function getRazorpayLogDetails($id=false){

        $this->db->select('*');
        $this->db->where('id',$id);
        $q = $this->db->get('razorpay_logs');
        return $q->row();
    }
       
}
?>