<?php

class Sales_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'order_shipping';
    }


    function getActiveAccounts($filter = array())
    {
        $start_date = strtotime("fist day of this month midnight");
        $end_date = strtotime("last day of this month 23:59:59");

        if (!empty($filter['start_date'])) {
            $start_date = $filter['start_date'];
        }

        if (!empty($filter['end_date'])) {
            $end_date = $filter['end_date'];
        }


        $this->db->select(
            "u.id as user_id,"
                . "u.company_name,"
                . " u.company_name, u.fname, u.lname, "
                . " u.sale_manager_id, u.account_manager_id, am.fname as sales_manager_fname , am.lname as sales_manager_lname, "
                . " sum(case when (s.created > '{$start_date}' and s.created < '{$end_date}')  then 1 else 0 end) as current_range, "
                . " sum(case when (s.created < '{$start_date}')  then 1 else 0 end) as before_range"
        );

        if (!empty($filter['sales_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sales_manager_id']);
        }

        if (!empty($filter['account_manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['account_manager_id']);
        }

        $this->db->where('s.ship_status != ', 'cancelled');

        $this->db->group_by('s.user_id');

      // $this->db->having('current_range > ', '10');
      //  $this->db->having('before_range < ', '10');

        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');

        $this->db->join('users as am', 'am.id = u.sale_manager_id', 'LEFT');
        $q = $this->db->get('order_shipping as s');
      //echo $this->db->last_query();

        return $q->result();
    }


    function getShipmentStats($filter = array())
    {

        $date_format = '%Y-%m';

        $start_date = strtotime("fist day of this month midnight");

        $this->db->select('s.user_id as user_id');

        if (!empty($filter['start_date']))
            $start_date = $filter['start_date'];

        $this->db->where('s.created <', $start_date);
        $this->db->where('s.ship_status != ', 'cancelled');

        $this->db->group_by('s.user_id');

        $this->db->from('order_shipping as s');

        $where_clause = $this->db->get_compiled_select();


        $this->db->select(
            "u.id as user_id,"
                . "u.company_name,"
                . " u.company_name, u.fname, u.lname, "
                . " u.sale_manager_id, am.fname as sales_manager_fname , am.lname as sales_manager_lname, "
                . " DATE_FORMAT(FROM_UNIXTIME(s.created), '{$date_format}') as shipment_date, "
                . " sum(1)  as total_shipments, "
        );

        if (!empty($filter['sales_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sales_manager_id']);
        }
        if (!empty($filter['account_manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['account_manager_id']);
        }


        $this->db->where('s.ship_status != ', 'cancelled');

        $this->db->group_by('s.user_id, shipment_date');

        if (!empty($filter['start_date'])) {
            $this->db->where("s.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.created <= '" . $filter['end_date'] . "'");
        }

        // $this->db->where(" s.user_id not in ($where_clause)", NULL, FALSE);

        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');

        $this->db->join('users as am', 'am.id = u.sale_manager_id', 'LEFT');
        $q = $this->db->get('order_shipping as s');

        return $q->result();
    }
}
