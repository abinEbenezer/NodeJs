<?php

class Mktg_model extends MY_model {

    public function __construct() {
        parent::__construct();
        $this->users_table = 'marketing_users';
        $this->upload_table = 'marketing_upload';
        $this->stats_table = 'marketing_stats';
    }

    function create_user($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->users_table, $save);
        return $this->db->insert_id();
    }

    function update_user($id = false, $save = array()) {
        if (!$id || empty($save))
            return false;


        $save['modified'] = time();

        $this->db->where('id', $id);
        $this->db->set($save);
        $this->db->update($this->users_table);
        return true;
    }

    function save_upload($save = array()) {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->upload_table, $save);
        return $this->db->insert_id();
    }

    function batchInsertStats($save = array()) {
        if (empty($save))
            return false;

        $this->db->insert_batch($this->stats_table, $save);
        return true;
    }

    function list_users() {

        $this->db->order_by('created', 'desc');
        $q = $this->db->get($this->users_table);

        return $q->result();
    }

    function upload_history() {

        $this->db->order_by('created', 'desc');
        $q = $this->db->get($this->upload_table);

        return $q->result();
    }

    function getAccount($id = false) {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $q = $this->db->get($this->users_table);

        return $q->row();
    }

    function dailyReport($filter = array()) {
        $this->db->select("DATE_FORMAT(FROM_UNIXTIME(reporting_date), '%Y-%m-%d') as reporting_date,"
                . " marketing_stats.amount as spends, "
                . " marketing_stats.store as store_name, "
                . "marketing_stats.orders as order_count, ");

        if (!empty($filter['start_date'])) {
            $this->db->where("marketing_stats.reporting_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("marketing_stats.reporting_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['ad_id'])) {
            $this->db->where_in('marketing_stats.ad_account_id', $filter['ad_id']);
        }
        if (!empty($filter['store_name'])) {
            $this->db->where_in('marketing_stats.store', $filter['store_name']);
        }
        if (!empty($filter['campaign_name'])) {
            $this->db->where_in('marketing_stats.campaign_name', $filter['campaign_name']);
        }
        if (!empty($filter['sku'])) {
            $this->db->where_in('marketing_stats.sku', $filter['sku']);
        }

        $this->db->order_by('reporting_date', 'asc');
        $this->db->group_by('reporting_date, store_name');
        $q = $this->db->get($this->stats_table);
        return $q->result();
    }
    
    function skuReport($filter = array()) {
        $this->db->select("DATE_FORMAT(FROM_UNIXTIME(reporting_date), '%Y-%m-%d') as reporting_date,"
                . " marketing_stats.amount as spends, "
                . " marketing_stats.sku as sku, "
                . "marketing_stats.orders as order_count, ");

        if (!empty($filter['start_date'])) {
            $this->db->where("marketing_stats.reporting_date >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("marketing_stats.reporting_date <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['ad_id'])) {
            $this->db->where_in('marketing_stats.ad_account_id', $filter['ad_id']);
        }
        if (!empty($filter['store_name'])) {
            $this->db->where_in('marketing_stats.store', $filter['store_name']);
        }
        if (!empty($filter['campaign_name'])) {
            $this->db->where_in('marketing_stats.campaign_name', $filter['campaign_name']);
        }
        if (!empty($filter['sku'])) {
            $this->db->where_in('marketing_stats.sku', $filter['sku']);
        }

        $this->db->order_by('reporting_date', 'asc');
        $this->db->group_by('reporting_date, sku');
        $q = $this->db->get($this->stats_table);
        return $q->result();
    }

}
