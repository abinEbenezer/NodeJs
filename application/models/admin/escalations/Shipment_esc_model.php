<?php
class Shipment_esc_model extends Escalation_model
{

    public function __construct()
    {
        parent::__construct();

        $this->setEscTypeFilter('shipment');
    }

    function setMultiAwbFilter($value = false)
    {
        $this->filters['awb_in'] = $value;
    }

    function applyMultiAwbFilter()
    {
        if (!empty($this->filters['awb_in']))
            $this->db->where_in('order_shipping.awb_number', $this->filters['awb_in']);
    }

    function setShipStatusFilter($value = false)
    {
        $this->filters['ship_status'] = $value;
    }
    function setPriorityFilter($value=false)
    {
        $this->filters['priority'] = $value; 
    }
    

    function applyShipStatusFilter()
    {
        if (!empty($this->filters['ship_status']))
            $this->db->where('order_shipping.ship_status', $this->filters['ship_status']);
    }

    function applyFilters()
    {

        $this->applyMultiAwbFilter();
        $this->applyShipStatusFilter();
        $this->applyPriorityFilter();
        

        parent::applyFilters();
    }

    function getEscalations()
    {
        $this->db->select(
            "users.fname as user_fname,
        users.lname as user_lname,
        users.id as user_id,
        users.company_name as user_company,
		users.phone as user_phone,
        users.is_franchise,
        users.is_rsc,
        users.login_role,
		users.account_manager_id as manager_id,
        order_shipping.awb_number as awb_number,
        order_shipping.created as shipment_date,
        order_shipping.ship_status as ship_status,
        order_shipping.rto_status as rto_status,
		courier.name as courier_name,
        escalation_action.remarks,
        escalations.created as escalation_date,
        escalations.id as escalation_id,
        escalations.priority as escalation_priority,
        escalations.sub_type as issue,
        escalation_status as escalation_status,
        escalations.created_by as created_by,
        escalation_action.action_by as last_action_by,
        escalations.allocated_by,
        escalations.agent_id as agent_id,
        escalations.allocated_date");

        $this->applyFilters();

        $this->applyStatusFilter();

        $this->applyLimit();
        $this->applyOffset();

        $this->db->order_by('escalations.id', 'desc');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countEscalations()
    {
        $this->db->select('count(*) as total');


        $this->applyFilters();

        $this->applyStatusFilter();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);
      // echo $this->db->last_query();die;
        return $q->row()->total;
    }

    function countStatusGrouped()
    {
        $this->db->select('escalations.escalation_status as escalation_status, count(*) as total');

        $this->applyFilters();

        $this->db->group_by('escalations.escalation_status');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->result();
    }


    function countSellerReplied()
    {
        $this->db->select('count(*) as total');

        $this->db->where_not_in('escalation_status', array('new', 'closed'));
        $this->db->where('escalations.last_action_by', 'seller');

        $this->applyFilters();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->row()->total;
    }
    function getagentname($id)
    {
        $this->db->select("users.fname as agentfname,users.lname as agentlname");
        $this->db->where('users.id',$id);
        $q = $this->db->get('users');
        return $q->row();
    }

    function getallocatecname($id)
    {
        $this->db->select("users.fname as allocatefname,users.lname as allocatelname");
        $this->db->where('users.id',$id);
        $q = $this->db->get('users');
        return $q->row();

    }

    function countReopened()
    {
        $this->db->select('count(*) as total');

        $this->db->where_in('escalation_status', array('closed'));
        $this->db->where('escalations.last_action_by', 'seller');

        $this->applyFilters();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->row()->total;
    }



    function countByCourier()
    {
        $this->db->select('courier.name as courier_name, count(*) as total');

        $this->db->group_by('courier.id');
        $this->db->order_by('total', 'desc');

        $this->applyFilters();

        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();


        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getCsvEscalations()
    {
        $this->db->select(
            "users.fname as user_fname,
        users.lname as user_lname,
        users.id as user_id,
        users.company_name as user_company,
		users.phone as user_phone,
		users.account_manager_id as manager_id,
        order_shipping.awb_number as awb_number,
        order_shipping.created as shipment_date,
        order_shipping.ship_status as ship_status,
        order_shipping.rto_status as rto_status,
		courier.name as courier_name,
        escalations.created as escalation_date,
        escalations.modified as modified_date,
        escalations.close_date as close_date,
        escalations.id as escalation_id,
        escalations.priority as escalation_priority,
        escalations.sub_type as issue,
        escalations.last_action_by as last_action_by,
        escalation_status as escalation_status,
        escalations.created_by as created_by,
        group_concat(escalation_action.action_by,'<->',escalation_action.created,'<->',remarks,'<->',escalation_action.attachments SEPARATOR '|||') as remarks,
        shipment_tracking.pickup_time as pickup_date,
        order_shipping.zone as zone,
        shipment_tracking.expected_delivery_date as edd,
        shipment_tracking.reached_at_destination_hub as reached_at_destination_date, 
        shipment_tracking.last_ndr_reason, 
        shipment_tracking.total_ofd_attempts, 
        shipment_tracking.ofd_attempt_1_date as first_delivery_attempt_date, 
        shipment_tracking.ofd_attempt_1_date, 
        shipment_tracking.ofd_attempt_2_date, 
        shipment_tracking.ofd_attempt_3_date, 
        shipment_tracking.rto_mark_date as rto_initiated_date, 
        shipment_tracking.rto_mark_date as rto_delivered_date,
        concat(warehouse.address_1,' ',warehouse.address_2) as seller_address,
        warehouse.city as seller_city,
        warehouse.state as seller_state,
        warehouse.zip as seller_pincode,
        users.support_category,
        escalations.agent_id,
        escalations.allocated_by,
        escalations.allocated_date");
        $this->applyFilters();
        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();
        $this->db->order_by('escalations.id', 'desc');
        $this->db->group_by('escalations.id');
        $this->db->join('escalation_action', 'escalation_action.escalation_id=escalations.id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->join('shipment_tracking', 'order_shipping.id = shipment_tracking.shipment_id', 'LEFT');
        $this->db->join('warehouse', 'order_shipping.warehouse_id = warehouse.id', 'LEFT');

        $this->db->from($this->table);
       // $this->db->get();
        // echo $this->db->last_query();
        // die();
       return $query =   $this->db->get_compiled_select();
    }
}
