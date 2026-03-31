<?php
class Other_esc_model extends Escalation_model
{

    public function __construct()
    {
        parent::__construct();
    }


    function getEscalations($data=false)
    {
        $this->db->select(
            "users.id as user_id,
		users.fname as user_fname,
        users.lname as user_lname,
        users.company_name as user_company,
        users.phone as user_phone,
		users.account_manager_id as manager_id,
        users.is_franchise,
        users.is_rsc,
        users.login_role,
        escalations.created as escalation_date,
        escalations.type as issue_type,
        escalations.sub_type as issue_sub_type,
        escalations.subject as subject,
        escalations.id as escalation_id,
        escalations.priority as escalation_priority,
        escalations.escalation_status as escalation_status,
        escalation_action.action_by as last_action_by,
        escalation_action.remarks,
        escalation_transfer.type as tranfer_issue_type,
        escalation_transfer.sub_type as tranfer_issue_sub_type,
        escalation_transfer.remarks as tranfer_subject,
        escalation_transfer.id as tranfer_escalation_id,
        escalation_transfer.user_id as tranfer_user_id,
        escalation_transfer.escalation_status as transfer_escalation_status,
        escalations.escalation_close_date,
        "
        );

        $this->applyFilters();

        $this->applyStatusFilter();

        $this->applyLimit();
        $this->applyOffset();

        $this->db->order_by('escalations.id', 'desc');
        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('escalation_transfer', 'escalation_transfer.esc_id=escalations.id', 'LEFT');
       
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        // $this->db->join('users', 'users.id = escalation_transfer.tranfer_user_id','LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countEscalations()
    {
     
        $this->db->select('count(*) as total');

        $this->applyFilters();

        $this->applyStatusFilter();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('escalation_transfer', 'escalation_transfer.esc_id=escalations.id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        
        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function countStatusGrouped()
    {
        
        $this->db->select('escalations.escalation_status as escalation_status, escalation_transfer.escalation_status as transfer_escalation_status, count(*) as total');

        $this->applyFilters();

        $this->db->group_by('escalations.escalation_status');
       
        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('escalation_transfer', 'escalation_transfer.esc_id=escalations.id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->result();
    }


    function countSellerReplied()
    {
        
        $this->db->select('count(*) as total');

        $this->db->where_not_in('escalations.escalation_status', array('new', 'closed'));
        $this->db->where('escalations.last_action_by', 'seller');

        $this->applyFilters();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function countReopened()
    {
        
        $this->db->select('count(*) as total');

        $this->db->where_in('escalations.escalation_status', array('closed'));
        $this->db->where('escalations.last_action_by', 'seller');

        $this->applyFilters();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    public function count_tranfer()
    {
        $this->db->select('count(*) as total');
        $this->db->where_in('old_type','callback');
        $q = $this->db->get('escalation_transfer');
        return $q->row()->total;
    }

    function getCsvEscalations()
    {
        $this->db->select(
            "users.id as user_id,
		users.fname as user_fname,
        users.lname as user_lname,
        users.company_name as user_company,
        users.phone as user_phone,
		users.account_manager_id as manager_id,
        escalations.created as escalation_date,
        escalations.modified as modified_date,
        escalations.close_date as close_date,
        escalations.type as issue_type,
        escalations.sub_type as issue_sub_type,
        escalations.subject as subject,
        escalations.id as escalation_id,
        escalations.escalation_close_date,
        escalations.priority as escalation_priority,
        escalations.escalation_status as escalation_status,
        escalations.last_action_by as last_action_by,
        group_concat(escalation_action.action_by,'<->',escalation_action.created,'<->',remarks,'<->',escalation_action.attachments SEPARATOR '|||') as remarks,
        users.support_category"
        );

        $this->applyFilters();

        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();



        $this->db->order_by('escalations.id', 'desc');

        $this->db->group_by('escalations.id');

        $this->db->join('escalation_action', 'escalation_action.escalation_id=escalations.id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');

        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }
}
