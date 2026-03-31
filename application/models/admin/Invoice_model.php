<?php

class Invoice_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'invoice';
        $this->cn_table = 'invoice_credits';
        $this->data_table = 'invoice_data';
    }

    function insert($save = array())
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

    function fetchInvocie($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('invoice.*,users.id as sellerid,users.fname as firstname,users.lname as lastname,users.company_name as company_name, users.email as user_email, company_details.cmp_gstno, company_details.cmp_state,company_details.cmp_address,company_details.cmp_city,users.is_franchise,users.is_rsc,users.login_role');

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice.user_id', $filter['seller_id']);
        }

        if (!empty($filter['month'])) {
            $this->db->where('invoice.month', $filter['month']);
        }

        // if (!empty($filter['company_type']) && $filter['company_type'] == 'ecom') {
        //     $this->db->where('users.is_franchise', 'no');
        // }
        
        if (!empty($filter['company_type'])) {
            if ($filter['company_type'] == 'franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'no');
            } elseif ($filter['company_type'] == 'is_fba') {
                $this->db->where('users.login_role', '1');
            } elseif ($filter['company_type'] == 'is_rsc_franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'yes');
            }
        } else {
            $this->db->group_start();
             $this->db->or_where('users.is_franchise', 'yes');
             $this->db->or_where('users.login_role', '1');
             $this->db->group_end();
        }
        

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice.state', strtolower($filter['fil_state_code']), 'both');
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('users.is_admin', '0');
        $this->db->order_by('invoice.id', 'desc');
        $this->db->join('users', 'users.id = invoice.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function countInvoice($filter = array())
    {
        $this->db->select('count(*) as total');

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice.user_id', $filter['seller_id']);
        }

        if (!empty($filter['month'])) {
            $this->db->where('invoice.month', $filter['month']);
        }
        // if (!empty($filter['company_type']) && $filter['company_type'] == 'ecom') {
        //     $this->db->where('users.is_franchise', 'no');
        // }
        if (!empty($filter['company_type'])) {
            if ($filter['company_type'] == 'franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'no');
            } elseif ($filter['company_type'] == 'is_fba') {
                $this->db->where('users.login_role', '1');
            } elseif ($filter['company_type'] == 'is_rsc_franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'yes');
            }
        } else {
            $this->db->group_start();
             $this->db->or_where('users.is_franchise', 'yes');
             $this->db->or_where('users.login_role', '1');
             $this->db->group_end();
        }

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice.state', strtolower($filter['fil_state_code']), 'both');
        }

        $this->db->order_by('invoice.id', 'desc');
        $this->db->join('users', 'users.id = invoice.user_id', 'LEFT');
        
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function fetchInvoiceMonthrouped()
    {
        $this->db->select('month');
        $this->db->group_by('month');
        $this->db->order_by('invoice.id', 'desc');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function fetchCreditNotesMonthrouped()
    {
        $this->db->select('month');
        $this->db->group_by('month');
        $this->db->order_by('invoice_credits.id', 'desc');

        $q = $this->db->get($this->cn_table);
        return $q->result();
    }


    function fetchCreditNotes($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('invoice_credits.*,users.id as sellerid,users.fname as firstname,users.lname as lastname,users.company_name as company_name, users.email as user_email, company_details.cmp_gstno, company_details.cmp_state,company_details.cmp_address,company_details.cmp_city,users.is_franchise,users.is_rsc');

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice_credits.user_id', $filter['seller_id']);
        }

        if (!empty($filter['month'])) {
            $this->db->where('invoice_credits.month', $filter['month']);
        }

        // if (!empty($filter['company_type']) && $filter['company_type'] == 'ecom') {
        //     $this->db->where('users.is_franchise', 'no');
        // }
        if (!empty($filter['company_type'])) {
            if ($filter['company_type'] == 'franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'no');
            } elseif ($filter['company_type'] == 'is_fba') {
                $this->db->where('users.login_role', '1');
            } elseif ($filter['company_type'] == 'is_rsc_franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'yes');
            }
        } else {
            $this->db->where('users.is_franchise', 'yes');
        }
        

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice_credits.state', strtolower($filter['fil_state_code']), 'both');
        }

        $this->db->limit($limit);
        $this->db->offset($offset);

        $this->db->order_by('invoice_credits.id', 'desc');
        $this->db->join('users', 'users.id = invoice_credits.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        $q = $this->db->get($this->cn_table);
        // print_r($this->db->last_query());    
        // die;
        return $q->result();
    }

    function countCreditNotes($filter = array())
    {
        $this->db->select('count(*) as total');

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice_credits.user_id', $filter['seller_id']);
        }

        if (!empty($filter['month'])) {
            $this->db->where('invoice_credits.month', $filter['month']);
        }

        // if (!empty($filter['company_type']) && $filter['company_type'] == 'ecom') {
        //     $this->db->where('users.is_franchise', 'no');
        // }
        if (!empty($filter['company_type'])) {
            if ($filter['company_type'] == 'franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'no');
            } elseif ($filter['company_type'] == 'is_fba') {
                $this->db->where('users.login_role', '1');
            } elseif ($filter['company_type'] == 'is_rsc_franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'yes');
            }
        } else {
            $this->db->where('users.is_franchise', 'yes');
        }
        

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice_credits.state', strtolower($filter['fil_state_code']), 'both');
        }


        $this->db->order_by('invoice_credits.id', 'desc');
        $this->db->join('users', 'users.id = invoice_credits.user_id', 'LEFT');
        $q = $this->db->get($this->cn_table);

        return $q->row()->total;
    }

    function exportInvoiceDataReport($filter = array())
    {
        $this->db->select('
        invoice_data.*,
        users.id as sellerid,
        users.fname as firstname,
        users.lname as lastname,
        users.company_name as company_name,
        invoice.month,invoice.id as invoice_id,
        invoice.invoice_no as invoice_no,
        invoice.first_day_month,invoice.state as billing_state,
        invoice.last_day_month');

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice.user_id', $filter['seller_id']);
        }
        if (!empty($filter['month'])) {
            $this->db->where('invoice.month', $filter['month']);
        }
        // if (!empty($filter['company_type']) && $filter['company_type'] == 'ecom') {
        //     $this->db->where('users.is_franchise', 'no');
        // }
        if (!empty($filter['company_type']) && $filter['company_type'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
            $this->db->where('users.is_rsc', 'no');
        }

        else
        if (!empty($filter['company_type']) && $filter['company_type'] == 'is_rsc_franchise') {
            $this->db->where('users.is_franchise', 'yes');
            $this->db->where('users.is_rsc', 'yes');
        }
        else if(!empty($filter['company_type']) && $filter['company_type'] == 'is_fba')
        {
             $this->db->where('users.login_role', 1);            
        }
        else{
            $this->db->group_start();
            $this->db->where('users.is_franchise', 'yes');
            $this->db->or_where('users.login_role', 1);
            $this->db->group_end();
        }

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice.state', strtolower($filter['fil_state_code']), 'both');
        }

        $this->db->where('invoice_data.type', 'invoice');
        $this->db->order_by('invoice.id', 'desc');
        $this->db->join('invoice', 'invoice.id = invoice_data.ref_id', 'INNER');
        $this->db->join('users', 'users.id = invoice.user_id', 'LEFT');
      
        $this->db->from($this->data_table);
        return $this->db->get_compiled_select();
    }

    function exportCreditNoteDataReport($filter = array())
    {
        $this->db->select('invoice_data.*,
        users.id as sellerid,
        users.fname as firstname,
        users.lname as lastname,
        users.company_name as company_name,
        invoice_credits.month,invoice_credits.id as invoice_id,
        invoice_credits.first_day_month,
        invoice_credits.last_day_month,
        invoice_credits.invoice_credit_no,
        invoice_credits.state as billing_state'
         );

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice_credits.user_id', $filter['seller_id']);
        }
        if (!empty($filter['month'])) {
            $this->db->where('invoice_credits.month', $filter['month']);
        }
        if (!empty($filter['company_type']) && $filter['company_type'] == 'franchise') {
            $this->db->where('users.is_franchise', 'yes');
            $this->db->where('users.is_rsc', 'no');
        }

        else
        if (!empty($filter['company_type']) && $filter['company_type'] == 'is_rsc_franchise') {
            $this->db->where('users.is_franchise', 'yes');
            $this->db->where('users.is_rsc', 'yes');
        }
        else{
            $this->db->where('users.is_franchise', 'yes');  
        }
        $this->db->where('invoice_data.type', 'credit');
        $this->db->order_by('invoice_credits.id', 'desc');
        $this->db->join('invoice_credits', 'invoice_credits.id = invoice_data.ref_id', 'INNER');
        $this->db->join('users', 'users.id = invoice_credits.user_id', 'LEFT');
        $this->db->from($this->data_table);
    //    $this->db->get();
    //    echo $this->db->last_query();
    //    die();
                
        return $this->db->get_compiled_select();
    }

    function fetchInvocieOutstanding($limit = 50, $offset = 0, $filter = array())
    {
        $this->db->select('invoice.*,users.id as sellerid,users.fname as firstname,users.lname as lastname,users.company_name as company_name, users.email as user_email, company_details.cmp_gstno, company_details.cmp_state,company_details.cmp_address,company_details.cmp_city,users.is_franchise,users.is_rsc,users.recharge_total_amount');

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('invoice.user_id', $filter['seller_id']);
        }

        if (!empty($filter['month'])) {
            $this->db->where('invoice.month', $filter['month']);
        }

        // if (!empty($filter['company_type']) && $filter['company_type'] == 'ecom') {
        //     $this->db->where('users.is_franchise', 'no');
        // }
        if (!empty($filter['company_type'])) {
            if ($filter['company_type'] == 'franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'no');
            } elseif ($filter['company_type'] == 'is_fba') {
                $this->db->where('users.login_role', '1');
            } elseif ($filter['company_type'] == 'is_rsc_franchise') {
                $this->db->where('users.is_franchise', 'yes');
                $this->db->where('users.is_rsc', 'yes');
            }
        } else {
            $this->db->where('users.is_franchise', 'yes');
        }

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice.state', strtolower($filter['fil_state_code']), 'both');
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->where('users.is_admin', '0');
        $this->db->order_by('invoice.id', 'asc');
        $this->db->join('users', 'users.id = invoice.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = users.id', 'LEFT');
        $q = $this->db->get($this->table);
        //echo $this->db->last_query();die;
        return $q->result();
    }
}
