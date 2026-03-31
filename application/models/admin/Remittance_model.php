<?php

class Remittance_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->receipts_table = 'cod_receipts';
        $this->table = 'remittance';
    }

    function saveCODUpload($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->receipts_table, $save);
        return $this->db->insert_id();
    }

    function getReceiptByID($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $q = $this->db->get($this->receipts_table);
        return $q->row();
    }

    function codUploadHistory($limit = 50, $offset = 0, $filter = array())
    {

        $this->db->select("cod_receipts.*, courier.name as courier_name");

        if (!empty($filter['courier_id'])) {
            $this->db->where("courier_id", $filter['courier_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->like("utr_number", $filter['utr_no']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->order_by('cod_receipts.id', 'desc');
        $this->db->join('courier', 'courier.id = cod_receipts.courier_id');
        $q = $this->db->get($this->receipts_table);
        return $q->result();
    }

    function countCodUploadHistory($filter = array())
    {

        $this->db->select('count(*) as total');

        if (!empty($filter['courier_id'])) {
            $this->db->where("courier_id", $filter['courier_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->like("utr_number", $filter['utr_no']);
        }

        $this->db->join('courier', 'courier.id = cod_receipts.courier_id');
        $q = $this->db->get($this->receipts_table);
        return $q->row()->total;
    }

    function codUploadHistoryByUTR($courier_id = false, $utr = false)
    {
        if (!$courier_id || !$utr)
            return false;

        $this->db->limit('1');
        $this->db->order_by('id', 'desc');
        $this->db->where('courier_id', $courier_id);
        $this->db->where('utr_number', $utr);
        $q = $this->db->get($this->receipts_table);
        return $q->row();
    }

    function createRemittance($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function remittanceHistory($limit = 50, $offset = 0, $filter = array())
    {
        
        if (!empty($filter['start_date'])) {
            $this->db->where("remittance.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("remittance.created <= " . $filter['end_date']);
        }


        if (!empty($filter['remittance_id'])) {
            $this->db->where_in('remittance.id', $filter['remittance_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->where_in("utr_number", $filter['utr_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('remittance.user_id', $filter['seller_id']);
        }

        if (!empty($filter['paid_status'])) {
            if ($filter['paid_status'] == 'yes')
                $this->db->where('paid', '1');

            if ($filter['paid_status'] == 'no')
                $this->db->where('paid', '0');
        }

        if (!empty($filter['created_by'])) {
            if ($filter['created_by'] == 'seller')
                $this->db->where('seller_created', '1');

            if ($filter['created_by'] == 'xpressbees')
                $this->db->where('seller_created', '0');
        }
        if (!empty($filter['cod_hybrid_status']))
        {
            $this->db->where('users.cod_hybrid_status', $filter['cod_hybrid_status']);
        }

        if (!empty($filter['is_franchise'])) {
            if($filter['is_franchise'] != '' && $filter['is_franchise'] == 'yes'){
                $this->db->where('users.is_franchise', $filter['is_franchise']); 
                $this->db->where('users.is_rsc', 'no'); 
            }

            if($filter['is_franchise'] != '' && $filter['is_franchise'] == 'rsc'){
                $this->db->where('users.is_franchise', 'yes'); 
                $this->db->where('users.is_rsc', 'yes'); 
            }
        }
        else
        {
            $this->db->where('users.is_franchise', 'yes');   
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        $this->db->select("remittance.*, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company,users.email as seller_email,users.phone as seller_phone, users.wallet_balance as wallet_balance,users.is_franchise,users.is_rsc,users.cod_hybrid_status,company_details.cmp_accntholder as account_name, company_details.cmp_accno as account_number, company_details.cmp_accifsc as ifsc_code,bank_details.payment_identifier,bank_details.acc_type,bank_details.bank_name");
        $this->db->order_by('remittance.id', 'desc');
        $this->db->where('bank_details.bank_status', '0');
        $this->db->join('users', 'users.id = remittance.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = remittance.user_id', 'LEFT');
        $this->db->join('bank_details', 'bank_details.bank_ifsc = company_details.cmp_accifsc', 'LEFT');
        $q = $this->db->get($this->table);
       // echo $this->db->last_query();die;
        return $q->result();
    }

    function countRemittanceHistory($filter = array())
    {
        if (!empty($filter['start_date'])) {
            $this->db->where("remittance.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("remittance.created <= " . $filter['end_date']);
        }


        if (!empty($filter['remittance_id'])) {
            $this->db->where_in('remittance.id', $filter['remittance_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->where_in("utr_number", $filter['utr_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('remittance.user_id', $filter['seller_id']);
        }

        if (!empty($filter['cod_hybrid_status']))
        {
            $this->db->where('users.cod_hybrid_status', $filter['cod_hybrid_status']);
        }
        
        if (!empty($filter['paid_status'])) {
            if ($filter['paid_status'] == 'yes')
                $this->db->where('paid', '1');

            if ($filter['paid_status'] == 'no')
                $this->db->where('paid', '0');
        }

        if (!empty($filter['created_by'])) {
            if ($filter['created_by'] == 'seller')
                $this->db->where('seller_created', '1');

            if ($filter['created_by'] == 'xpressbees')
                $this->db->where('seller_created', '0');
        }

        if (!empty($filter['is_franchise'])) {
            if($filter['is_franchise'] != '' && $filter['is_franchise'] != 'rsc'){
                $this->db->where('users.is_franchise', $filter['is_franchise']);
                $this->db->where('users.is_rsc', 'no');  
            }

            if($filter['is_franchise'] != '' && $filter['is_franchise'] == 'rsc'){
                $this->db->where('users.is_franchise', 'yes'); 
                $this->db->where('users.is_rsc', 'yes'); 
            }
        }
        else
        {
            $this->db->where('users.is_franchise', 'yes');   
        }
        $this->db->select('count(*) as total');
        $this->db->order_by('remittance.id', 'desc');
        $this->db->where('bank_details.bank_status', '0');
        $this->db->join('users', 'users.id = remittance.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = remittance.user_id', 'LEFT');
        $this->db->join('bank_details', 'bank_details.bank_ifsc = company_details.cmp_accifsc', 'LEFT');
        $q = $this->db->get($this->table);
        return $q->row()->total;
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

    function remittanceMissingBankDetails()
    {

        $this->db->select('users.id as user_id, users.fname as user_fname,users.is_franchise,users.is_rsc, users.lname as user_lname, users.company_name as user_company, users.phone as user_phone, users.wallet_balance as wallet_balance, '
            . "sum(case when (order_shipping.ship_status = 'delivered' and order_shipping.remittance_id = '0' and orders.order_payment_type = 'COD') then orders.order_amount else 0 end) as projected_remittance,");

        $this->db->where('company_details.cmp_accno', '');
        $this->db->where('users.is_franchise', 'yes');

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = orders.user_id', 'LEFT');


        $this->db->having('projected_remittance > ', '0');

        $this->db->group_by('users.id');

        $this->db->order_by('projected_remittance', 'desc');
        $q = $this->db->get('order_shipping');

        return $q->result();
    }

    function bulkremittanceexport($limit = 50, $offset = 0, $filter = array())
    {
       
        if (!empty($filter['start_date'])) {
            $this->db->where("remittance.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("remittance.created <= " . $filter['end_date']);
        }

        if (!empty($filter['remittance_id'])) {
            $this->db->where_in('remittance.id', $filter['remittance_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->where_in("utr_number", $filter['utr_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('remittance.user_id', $filter['seller_id']);
        }
        if (!empty($filter['created_by'])) {
            if ($filter['created_by'] == 'seller')
                $this->db->where('seller_created', '1');

            if ($filter['created_by'] == 'xpressbees')
                $this->db->where('seller_created', '0');
        }

        if (!empty($filter['paid_status'])) {
            if ($filter['paid_status'] == 'yes')
                $this->db->where('paid', '1');

            if ($filter['paid_status'] == 'no')
                $this->db->where('paid', '0');
        }

        if (!empty($filter['is_franchise'])) {
            if($filter['is_franchise'] != ''){
                $this->db->where('users.is_franchise', $filter['is_franchise']); 
            }
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        
        $this->db->select("remittance.*, users.id as seller_id, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company,users.email as seller_email,users.phone as seller_phone,courier.name as courier,order_shipping.awb_number as awb_number, order_shipping.created  as shipment_date, order_shipping.delivered_time as delivered_date,order_shipping.order_total_amount as order_total,
        CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS amount,
             order_shipping.ship_status as shipment_status, users.remittance_cycle as remittance_cycle, order_shipping.order_payment_type as order_type");
        $this->db->order_by('remittance.id', 'desc');
        $this->db->join('users', 'users.id = remittance.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = remittance.user_id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.remittance_id = remittance.id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        // $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
       // $this->db->group_by('remittance.id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function bulkremittanceexportcompile($limit = 50, $offset = 0, $filter = array())
    {
       
        if (!empty($filter['start_date'])) {
            $this->db->where("remittance.created >=", $filter['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("remittance.created <= " . $filter['end_date']);
        }

        if (!empty($filter['remittance_id'])) {
            $this->db->where_in('remittance.id', $filter['remittance_id']);
        }

        if (!empty($filter['utr_no'])) {
            $this->db->where_in("utr_number", $filter['utr_no']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where('remittance.user_id', $filter['seller_id']);
        }
        if (!empty($filter['created_by'])) {
            if ($filter['created_by'] == 'seller')
                $this->db->where('seller_created', '1');

            if ($filter['created_by'] == 'xpressbees')
                $this->db->where('seller_created', '0');
        }

        if (!empty($filter['paid_status'])) {
            if ($filter['paid_status'] == 'yes')
                $this->db->where('paid', '1');

            if ($filter['paid_status'] == 'no')
                $this->db->where('paid', '0');
        }

        if (!empty($filter['is_franchise'])) {
            if($filter['is_franchise'] != ''){
                $this->db->where('users.is_franchise', $filter['is_franchise']); 
            }
        }

        $this->db->limit($limit);
        $this->db->offset($offset);
        
        $this->db->select("remittance.*, users.id as seller_id, users.fname as user_fname, users.lname as user_lname, users.company_name as user_company,users.email as seller_email,users.phone as seller_phone,courier.name as courier,order_shipping.awb_number as awb_number, order_shipping.created  as shipment_date, order_shipping.delivered_time as delivered_date,order_shipping.order_total_amount as order_total,
        CASE WHEN(
            order_shipping.collectable_amount > '0'
                ) THEN order_shipping.collectable_amount ELSE order_shipping.order_total_amount
            END  AS amount,
             order_shipping.ship_status as shipment_status, users.remittance_cycle as remittance_cycle, order_shipping.order_payment_type as order_type");
        $this->db->order_by('remittance.id', 'desc');
        $this->db->join('users', 'users.id = remittance.user_id', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id = remittance.user_id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.remittance_id = remittance.id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }

    function frseller_remittance_report($filter = array())
    {
        $this->db->select("
        order_shipping.awb_number,
        order_shipping.ship_status,
        order_shipping.remittance_id,
        FROM_UNIXTIME(order_shipping.created) AS booking_date,
        FROM_UNIXTIME(order_shipping.delivered_time) AS order_shipping_delivered_time,
        order_shipping.cod_fees,
        order_shipping.order_total_amount,
        order_shipping.collectable_amount,
        order_shipping.id as ship_id,
        users.id as seller_id,
        CONCAT(users.fname,' ',users.lname) as seller_name,
        users.company_name");
        $this->db->where('order_shipping.ship_status','delivered');
        $this->db->where('order_shipping.remittance_id','');
        $this->db->where('LOWER(orders.order_payment_type)','cod');
        $this->db->where('order_shipping.order_total_amount >','0');
        $this->db->where('users.is_franchise','yes');
        $this->db->where('users.is_rsc','no');
        $this->db->where('users.is_admin !=','1');
        if (!empty($filter['start_date']))
        {
            $this->db->where("order_shipping.delivered_time >=", $filter['start_date']);
        }
        if (!empty($filter['end_date']))
        {
            $this->db->where("order_shipping.delivered_time <= " . $filter['end_date']);
        }
        $this->db->order_by('order_shipping.id','desc');
        $this->db->join('users', 'order_shipping.user_id = users.id', 'LEFT');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $q = $this->db->get("order_shipping");
        return $q->result();
    }

    function fr_rsc_seller_remittance_report($filter = array())
    {
        $this->db->select("
        order_shipping.awb_number,
        order_shipping.ship_status,
        order_shipping.remittance_id,
        FROM_UNIXTIME(order_shipping.created) AS booking_date,
        FROM_UNIXTIME(order_shipping.delivered_time) AS order_shipping_delivered_time,
        order_shipping.cod_fees,
        order_shipping.order_total_amount,
        order_shipping.collectable_amount,
        order_shipping.id as ship_id,
        users.id as seller_id,
        CONCAT(users.fname,' ',users.lname) as seller_name,
        users.company_name");
        $this->db->where('order_shipping.ship_status','delivered');
        $this->db->where('order_shipping.remittance_id','');
        $this->db->where('LOWER(orders.order_payment_type)','cod');
        $this->db->where('order_shipping.order_total_amount >','0');
        $this->db->where('users.is_franchise','yes');
        $this->db->where('users.is_rsc','yes');
        $this->db->where('users.is_admin !=','1');
        if (!empty($filter['start_date']))
        {
            $this->db->where("order_shipping.delivered_time >=", $filter['start_date']);
        }
        if (!empty($filter['end_date']))
        {
            $this->db->where("order_shipping.delivered_time <= " . $filter['end_date']);
        }
        $this->db->order_by('order_shipping.id','desc');
        $this->db->join('users', 'order_shipping.user_id = users.id', 'LEFT');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $q = $this->db->get("order_shipping");
        return $q->result();
    }
}
