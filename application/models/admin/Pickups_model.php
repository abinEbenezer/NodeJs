<?php

class Pickups_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'pickups';
        $this->shippingtable = 'order_shipping';
    }

    function getUserPickups($limit = 50, $offset = 0, $filter = array())
    { 
      
        $this->db->simple_query('SET SESSION group_concat_max_len=55555555');
        $where_clause = NULL;
        if (!empty($filter['awb_number'])) {

            $this->db->select('order_shipping.id as oid');

            $this->db->where_in('order_shipping.awb_number', $filter['awb_number']);

            $where_clause = $this->db->get($this->shippingtable)->result();

            foreach ($where_clause as $clouse) {

                $awb_array[] = $clouse->oid;
            }

            $this->db->flush_cache();
        }

        $this->db->select("pickups.*,
        GROUP_CONCAT(`pickup_data`.`shipment_id`) as `shipment_ids`,
		users.fname as user_fname,
		users.lname as user_lname,
		users.company_name as user_company,
		users.email as company_emails,
		users.phone as company_phone,
        users.is_franchise as is_franchise,
        users.is_rsc as is_rsc,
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
        order_shipping.awb_number as awb_number,
        ");

        if (!empty($filter['start_date'])) {
            $this->db->where("pickups.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("pickups.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['pickup_number'])) {
            $this->db->where_in('pickups.pickup_number', $filter['pickup_number']);
        }
        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }
        if (!empty($filter['company_emails'])) {
            $this->db->where('users.email', $filter['company_emails']);
        }
        if (!empty($filter['company_phone'])) {
            $this->db->where('users.phone', $filter['company_phone']);
        }
        if (!empty($filter['warehouse_phone'])) {
            $this->db->where('users.phone', $filter['warehouse_phone']);
        }
        if (!empty($filter['courier_id'])) {
            $this->db->where('pickups.courier_id', $filter['courier_id']);
        }
        if (!empty($filter['pickup_done'])) {
            if ($filter['pickup_done'] == 'yes') {
                $this->db->where('pickups.pickup_done', '1');
            } else {
                $this->db->where('pickups.pickup_done', '0');
            }
        }

        if (!empty($filter['users'])) {

            if ($filter['users'] == 'rsc') {
                $this->db->where_in('users.is_rsc', 'yes');
                $this->db->where('users.is_franchise', 'yes');
            } else {
                $this->db->where_in('users.is_rsc', 'no');
                $this->db->where('users.is_franchise', $filter['users']);
            }
        }
        else{
            $this->db->where('users.is_franchise', 'yes'); 
        }


        if ($where_clause != NULL) {
            pr($awb_array,1);
            if (count($awb_array) > 0) {
                $awbqry .= '(pickups.id IN (SELECT pickup_id FROM `pickup_data` WHERE shipment_id in ('.implode(',', $awb_array).')))';
                $this->db->where(($awbqry));
            }
        }

        $this->db->limit($limit);

        $this->db->offset($offset);

        $this->db->order_by('pickups.created', 'desc');

        $this->db->where('pickups.pickup_done', '0');

        $this->db->join('warehouse', 'warehouse.id = pickups.warehouse_id', 'LEFT');

        $this->db->join('users', 'users.id = pickups.user_id', 'LEFT');

        $this->db->join('courier', 'courier.id = pickups.courier_id', 'LEFT');

        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');

        $this->db->join('order_shipping', "order_shipping.id = pickup_data.shipment_id and order_shipping.ship_status != 'cancelled' ", 'LEFT');

        $this->db->group_by('pickup_data.pickup_id');

        $q = $this->db->get($this->table);

        return $q->result();
    }

    function countUserPickups($filter = array())
    {
       // pr($filter,1);
        $where_clause = NULL;
        if (!empty($filter['awb_number'])) {
            $this->db->select('order_shipping.id as oid');

            $this->db->where_in('order_shipping.awb_number', $filter['awb_number']);

            $where_clause = $this->db->get($this->shippingtable)->result();

            foreach ($where_clause as $clouse) {
                $awb_array[] = $clouse->oid;
            }

            $this->db->flush_cache();

          
        }

        $this->db->select('count(DISTINCT(pickup_data.pickup_id)) as total');

        if (!empty($filter['start_date'])) {
            $this->db->where("pickups.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("pickups.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['pickup_number'])) {
            $this->db->where_in('pickups.pickup_number', $filter['pickup_number']);
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where_in('users.id', $filter['seller_id']);
        }

        if (!empty($filter['company_emails'])) {
            $this->db->where('users.email', $filter['company_emails']);
        }
        if (!empty($filter['company_phone'])) {
            $this->db->where('users.phone', $filter['company_phone']);
        }
        if (!empty($filter['warehouse_phone'])) {
            $this->db->where('users.phone', $filter['warehouse_phone']);
        }

        if (!empty($filter['courier_id'])) {
            $this->db->where('pickups.courier_id', $filter['courier_id']);
        }
        if (!empty($filter['order_type'])) {
            $this->db->where('courier.order_type', $filter['order_type']);
            $this->db->join('courier', 'courier.id = pickups.courier_id', 'LEFT');

        }

        if (!empty($filter['pickup_done'])) {
            if ($filter['pickup_done'] == 'yes') {
                $this->db->where('pickups.pickup_done', '1');
            } else {
                $this->db->where('pickups.pickup_done', '0');
            }
        }

        $this->db->where('pickup_data.pickup_done', '0');
        if ($where_clause != NULL) {
            if (count($awb_array) > 0) {
                pr($awb_array,1);
                $awbqry = '(pickups.id IN (SELECT pickup_id FROM `pickup_data` WHERE shipment_id in ('.implode(',', $awb_array).')))';

                $this->db->where(($awbqry));
            }
        }


        // use users join only if we get users data in filter
        if(isset($filter['seller_id']) || isset($filter['warehouse_phone']) || isset($filter['company_phone']) || isset($filter['company_emails'])){
            $this->db->join('users', 'users.id = pickups.user_id', 'LEFT');  
        }

        $this->db->join('pickup_data', 'pickup_data.pickup_id = pickups.id', 'LEFT');
        // comment courier table join as it does not use while counting rows
  
        $q = $this->db->get($this->table);

        if (!empty($q->row())) {
            return $q->row()->total;
        } else {
            return 0;
        }
    }
    function dateWisePendingCount($filter = array())
    {

        $this->db->select("users.is_franchise,".
            "DATE_FORMAT(CONVERT_TZ(FROM_UNIXTIME(order_shipping.created),'SYSTEM','Asia/Kolkata'), '%Y-%m-%d') as shipment_date,"
                . " count(*) as total_count"
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['order_types'])) {
            $this->db->where('order_shipping.order_type'  , $filter['order_types']);
        }
        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }
        if (!empty($filter['is_franchise']) && !empty($filter['is_rsc'])) {
            $this->db->where('users.is_rsc', $filter['is_rsc']);
                $this->db->where('users.is_franchise', $filter['is_franchise']);
        }

        $this->db->where('order_shipping.ship_status', 'pending pickup');
        $this->db->group_by('shipment_date');
        $this->db->order_by('shipment_date', 'desc');
        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');

        $q = $this->db->get($this->shippingtable);
        // print_r($this->db->last_query());    
        // die;

        return $q->result();
    }

    function sellerCourierPendingCount($filter = array())
    {
        $this->db->select(
            "users.company_name as company_name,order_shipping.order_type, "
                . " users.id as user_id,users.is_franchise as is_franchise, "
                . " courier.name as courier_name, "
                . " courier.id as courier_id, "
                . " count(*) as total_count"
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }
        if (!empty($filter['order_types'])) {
            $this->db->where('order_shipping.order_type'  , $filter['order_types']);
        }

        $this->db->where('order_shipping.ship_status', 'pending pickup');

        $this->db->group_by('users.id, courier.id');
        $this->db->order_by('total_count', 'desc');

        $this->db->join('users', 'users.id = order_shipping.user_id', 'LEFT');
        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');
        if (!empty($filter['is_franchise']) && !empty($filter['is_rsc'])) {
            $this->db->where_in('users.is_rsc', $filter['is_rsc']);
                $this->db->where('users.is_franchise', $filter['is_franchise']);
        }

        $q = $this->db->get($this->shippingtable);


        return $q->result();
    }
}
