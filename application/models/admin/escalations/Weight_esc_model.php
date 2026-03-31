<?php
class Weight_esc_model extends Escalation_model
{

    public function __construct()
    {
        parent::__construct();

        $this->setEscTypeFilter('weight');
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



    function applyFilters()
    {

        $this->applyMultiAwbFilter();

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
		users.account_manager_id as manager_id,
        users.is_franchise,
        users.is_rsc,
        order_shipping.awb_number as awb_number,
        order_shipping.created as shipment_date,
        order_shipping.ship_status as ship_status,
        order_shipping.weight_upload_date,
        order_shipping.weight_applied_date,
        order_shipping.courier_billed_weight,
        order_shipping.courier_actual_weight,
        order_shipping.courier_volumetric_weight,
        order_shipping.courier_length,
        order_shipping.courier_height,
        order_shipping.courier_breadth,
        order_shipping.charged_weight,
        order_shipping.ship_status,
        order_shipping.calculated_weight,
        order_shipping.charged_weight,
        order_shipping.extra_weight_charges,
        order_shipping.rto_extra_weight_charges,
        order_shipping.weight_dispute_closed,
        order_shipping.pending_weight_charges,
        orders.order_id,
        orders.package_weight,
        orders.package_length,
        orders.package_height,
        orders.package_breadth,
		courier.name as courier_name,
        escalation_action.remarks,
        escalations.created as escalation_date,
        escalations.id as escalation_id,
        escalations.priority as escalation_priority,
        escalations.sub_type as issue,
        escalations.subject as subject,
        escalation_status as escalation_status,
        escalations.created_by as created_by,
        escalation_action.action_by as last_action_by,

        "
        );


        $this->applyFilters();

        $this->applyStatusFilter();

        $this->applyLimit();
        $this->applyOffset();

        $this->db->order_by('escalations.id', 'desc');

        $this->db->where('escalations.type', 'weight');
        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id', 'LEFT');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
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


        $this->db->where('escalations.type', 'weight');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->row()->total;
    }

    function countStatusGrouped()
    {
        $this->db->select('escalations.escalation_status as escalation_status, count(*) as total');

        $this->applyFilters();

        $this->db->group_by('escalations.escalation_status');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->result();
    }


    function countSellerReplied($filter = array())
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



    function countByCourier($filter = array())
    {
        $this->db->select('courier.name as courier_name, count(*) as total');

        $this->db->group_by('courier.id');
        $this->db->order_by('total', 'desc');

        $this->applyFilters();

        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();


        $this->db->group_by('courier.id');
        $this->db->order_by('total', 'desc');

        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id', 'LEFT');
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
        order_shipping.weight_upload_date,
        order_shipping.weight_applied_date,
        order_shipping.courier_billed_weight,
        order_shipping.courier_actual_weight,
        order_shipping.courier_volumetric_weight,
        order_shipping.courier_length,
        order_shipping.courier_height,
        order_shipping.courier_breadth,
        order_shipping.charged_weight,
        order_shipping.ship_status,
        order_shipping.calculated_weight,
        order_shipping.charged_weight,
        order_shipping.extra_weight_charges,
        order_shipping.rto_extra_weight_charges,
        order_shipping.pending_weight_charges,
        orders.order_id,
        orders.package_weight,
        orders.package_length,
        orders.package_height,
        orders.package_breadth,
        courier.name as courier_name,
        escalations.created as escalation_date,
        escalations.modified as modified_date,
        escalations.close_date as close_date,
        escalations.id as escalation_id,
        escalations.priority as escalation_priority,
        escalations.sub_type as issue,
        escalations.subject as subject,
        escalation_status as escalation_status,
        escalations.last_action_by as last_action_by,
        escalations.created_by as created_by,
        group_concat(escalation_action.action_by,'<->',escalation_action.created,'<->',remarks,'<->',escalation_action.attachments SEPARATOR '|||') as remarks,
        users.support_category,
        group_concat(order_products.product_name)  as products,
        group_concat(order_products.product_qty)  as products_qty,
        orders.order_amount,
        group_concat(order_products.product_sku)  as products_sku"
        );

        $this->applyFilters();

        $this->applyStatusFilter();
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();



        $this->db->order_by('escalations.id', 'desc');

        $this->db->group_by('escalations.id');

        $this->db->group_by('order_products.order_id');
        $this->db->join('escalation_action', 'escalation_action.escalation_id=escalations.id', 'LEFT');
        $this->db->join('order_shipping', 'order_shipping.id = escalations.ref_id', 'LEFT');
        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        $this->db->join('users', 'users.id = escalations.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        $this->db->join('order_products', 'order_products.order_id = orders.id');
        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }
}
