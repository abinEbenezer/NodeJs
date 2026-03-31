<?php
class Pickup_esc_model extends Escalation_model
{

    public function __construct()
    {
        parent::__construct();

        $this->setEscTypeFilter('pickup');
    }

    function setMultiPikcupNumberFilter(array $value)
    {
        $this->filters['pickup_number'] = $value;
    }

    function applyMultiPikcupNumberFilter()
    {
        if (!empty($this->filters['pickup_number']))
            $this->db->where_in('pickups.pickup_number', $this->filters['pickup_number']);
    }

    function setPickupDoneFilter($value = false)
    {
        $this->filters['pickup_done'] = $value;
    }

    function applyPickupDoneFilter()
    {
        if (!empty($this->filters['pickup_done'])) {
            if ($this->filters['pickup_done'] == 'yes') {
                $this->db->where('pickups.pickup_done', '1');
            } else {
                $this->db->where('pickups.pickup_done', '0');
            }
        }
    }

    function applyFilters()
    {

        $this->applyMultiPikcupNumberFilter();
        $this->applyPickupDoneFilter();

        parent::applyFilters();
    }

    function getEscalations()
    {
        $this->db->select(
            "pickups.*,
        count(pickup_data.id) AS shipment_ids,
		users.fname as user_fname,
        users.lname as user_lname,
        users.id as user_id,
		users.company_name as user_company,
		users.email as company_emails,
		users.phone as company_phone,
        users.is_franchise,
        users.is_rsc,
        users.login_role,
		users.account_manager_id as manager_id,
		courier.name as courier_name,
		warehouse.name as warehosuename,
		warehouse.contact_name,
		warehouse.email as warehouse_emails,
		warehouse.phone as warehouse_phone,
		warehouse.address_1,
		warehouse.address_2,
		warehouse.city,
		warehouse.state,
        warehouse.zip,
        escalation_action.remarks,
        escalations.created as escalation_date,
        escalations.priority as escalation_priority,
        escalation_status as escalation_status,
        escalations.id as escalation_id,
        escalations.created_by as created_by,
        escalation_action.action_by as last_action_by
        "
        );

        $this->applyFilters();

        $this->applyStatusFilter();

        $this->applyLimit();
        $this->applyOffset();

        $this->db->order_by('escalations.id', 'desc');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id');
        $this->db->join('users', 'users.id = pickups.user_id');
        $this->db->join('courier', 'courier.id = pickups.courier_id');
        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');
        $this->db->group_by('pickup_data.pickup_id');
        $q = $this->db->get($this->table);
        

        return $q->result();
    }

    function countEscalations()
    {
        $this->db->select('count(DISTINCT(pickup_data.pickup_id)) as total');


        $this->applyFilters();

        $this->applyStatusFilter();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id');
        $this->db->join('users', 'users.id = pickups.user_id');
        $this->db->join('courier', 'courier.id = pickups.courier_id');
        $this->db->join('pickup_data', 'pickups.id = pickup_data.pickup_id');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');
        $q = $this->db->get($this->table);
        
        return $q->row()->total;
    }

    function countStatusGrouped()
    {
        $this->db->select('escalations.escalation_status as escalation_status, count(DISTINCT(pickup_data.pickup_id)) as total');

        $this->applyFilters();

        $this->db->group_by('escalations.escalation_status');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id');
        $this->db->join('users', 'users.id = pickups.user_id');
        $this->db->join('courier', 'courier.id = pickups.courier_id');
        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');

        $q = $this->db->get($this->table);


        return $q->result();
    }


    function countSellerReplied($filter = array())
    {
        
        $this->db->select('count(DISTINCT(pickup_data.pickup_id)) as total');

        $this->db->where_not_in('escalation_status', array('new', 'closed'));
        $this->db->where('escalations.last_action_by', 'seller');

        $this->applyFilters();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id', 'LEFT');
        $this->db->join('users', 'users.id = pickups.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = pickups.courier_id', 'LEFT');
        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');

        $q = $this->db->get($this->table);


        return $q->row()->total;
    }

    function countReopened()
    {
        $this->db->select('count(DISTINCT(pickup_data.pickup_id)) as total');

        $this->db->where_in('escalation_status', array('closed'));
        $this->db->where('escalations.last_action_by', 'seller');

        $this->applyFilters();

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id', 'LEFT');
        $this->db->join('users', 'users.id = pickups.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = pickups.courier_id', 'LEFT');
        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');

        $q = $this->db->get($this->table);


        return $q->row()->total;
    }




    function countByCourier()
    {
        $this->db->select('courier.name as courier_name, count(DISTINCT(pickup_data.pickup_id)) as total');

        $this->db->group_by('courier.id');
        $this->db->order_by('total', 'desc');

        $this->applyFilters();

        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();


        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id', 'LEFT');
        $this->db->join('users', 'users.id = pickups.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = pickups.courier_id', 'LEFT');
        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');

        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getCsvEscalations()
    {
        $this->db->select(
            "pickups.*,
        users.id as user_id,
        users.fname as user_fname,
		users.lname as user_lname,
		users.company_name as user_company,
		users.email as company_emails,
		users.phone as company_phone,
		users.account_manager_id as manager_id,
		courier.name as courier_name,
		warehouse.name as warehosuename,
		warehouse.contact_name,
		warehouse.email as warehouse_emails,
		warehouse.phone as warehouse_phone,
		warehouse.address_1,
		warehouse.address_2,
		warehouse.city,
		warehouse.state,
        warehouse.zip,
        escalation_action.remarks,
        escalations.priority as escalation_priority,
        escalations.created as escalation_date,
        escalations.modified as modified_date,
        escalations.close_date as close_date,
        escalation_status as escalation_status,
        escalations.created_by as created_by,
        escalations.id as escalation_id,
        order_shipping.awb_number as awb_number,
        users.support_category"
        );

        $this->applyFilters();

        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();


        $this->db->group_by('pickups.id');

        $this->db->order_by('escalations.id', 'desc');

        $this->db->join('escalation_action', 'escalation_action.escalation_id=escalations.id');
        $this->db->join('pickups', 'pickups.id = escalations.ref_id');
        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id', 'LEFT');
        $this->db->join('users', 'users.id = pickups.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = pickups.courier_id', 'LEFT');
        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');
        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');
        $this->db->from($this->table);
        $this->db->group_by('pickup_data.pickup_id');
        return $query =   $this->db->get_compiled_select();
    }
}
