<?php
class Child_plans_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'child_pricing_plan';
        $this->tariff_rates_table = 'child_pricing_tariff';
    }

    function getPlanByName($name = false)
    {
        if (!$name)
            return false;


        //$this->db->where('parent_id', $parent_id);
        $this->db->where('plan_name', $name);
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        // print_r($this->db->last_query());    
        // die;
        return $q->row();
    }


    function createPlan($save = array())
    {
        if (empty($save))
            return false;

        $save['created_date'] = time();
        $save['modified_date'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updatePlan($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified_date'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return $this->db->insert_id();
    }

    function createLandingPrice($save = array())
    {
        if (empty($save))
            return false;

        $save['created_date'] = time();
        $save['modified_date'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updateLandingPrice($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified_date'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return $this->db->insert_id();
    }

    function createPrice($save = array())
    {
        if (empty($save))
            return false;

        $save['created_date'] = time();
        $save['modified_date'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updatePrice($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified_date'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return $this->db->insert_id();
    }


    function deletePlan($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->delete($this->table);

        return true;
    }

    function deletePrice($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->delete($this->table);

        return true;
    }


    function getAllPlans($limit = 50, $offset = 0, $filter = array())
    {
        // if(!$parent_id)
        //     return false;

        $this->db->select('child_pricing_plan.*');

        if (!empty($filter['consigner_id'])) {
            $this->db->where('child_pricing_plan.child_id', $filter['consigner_id']);
        }

        //$this->db->where('child_pricing_plan.parent_id', $parent_id);

        $this->db->limit($limit);
        $this->db->offset($offset);


        $this->db->order_by('child_pricing_plan.id', 'asc');

        // $this->db->join('customer_user', 'customer_user.id = child_pricing_plan.child_id', 'LEFT');
        $q = $this->db->get($this->table);

        return $q->result();
    }

    function getTariffDetailsByPlanId($plan_id = false)
    {
        if (!$plan_id)
            return false;

        $this->db->where('plan_id', $plan_id);
        $q = $this->db->get($this->tariff_rates_table);
        return $q->result();
    }

    function deleteLandingTariff($plan_id = false, $type = false)
    {
        if (!$plan_id || !$type)
            return false;

        $this->db->where('plan_id', $plan_id);
        $this->db->where('type', $type);
        $this->db->delete($this->tariff_rates_table);

        return true;
    }

    function batchInsertLandingTariff($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert_batch($this->tariff_rates_table, $save);
        return true;
    }

    function countByAwbNumberID($filter = array())
    {

        // if (!$user_id)
        //     return false;

        $this->db->select('count(child_pricing_plan.id) as total');

        if (!empty($filter['consigner_id'])) {
            $this->db->where('child_pricing_plan.child_id', $filter['consigner_id']);
        }

        // $this->db->where('child_pricing_plan.parent_id', $user_id);

        // $this->db->join('customer_user', 'customer_user.id = child_pricing_plan.child_id', 'LEFT');
        $q = $this->db->get($this->table);

        // print_r($this->db->last_query());    
        // die;
        return $q->row()->total;
    }

    function getUserCountByPlan()
    {
        $this->db->select('child_pricing_plan.plan_name,customer_user.child_pricing_plan_id, count(*) as total');
        // $this->db->where('customer_user.parent_id', $parent_id);
        $this->db->group_by('customer_user.child_pricing_plan_id');
        $this->db->order_by('total', 'desc');

        $this->db->join('child_pricing_plan', 'child_pricing_plan.id = customer_user.child_pricing_plan_id', 'LEFT');

        $q = $this->db->get('customer_user');

        return $q->result();
    }

    function getPlanByParentId($parent_id = false)
    {
        if (!$parent_id)
            return false;

        $this->db->where('parent_id', $parent_id);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getTariffTypeByPlanId($plan_id = false)
    {
        if (!$plan_id)
            return false;
        $this->db->select("type");
        $this->db->where('plan_id', $plan_id);
        $this->db->group_by('type');
        $q = $this->db->get($this->tariff_rates_table);
        return $q->result();
    }

    function getFranchiseTariffWeight($plan_id = false, $type = false)
    {
        if (!$plan_id || !$type)
            return false;
        $this->db->select("weight");
        $this->db->where('plan_id', $plan_id);
        $this->db->where('type', $type);

        $q = $this->db->get($this->tariff_rates_table);
        return $q->result();
    }

    function franchiseTarrifNearestWeight($plan_id = false, $type = false, $weight = false)
    {
        if (!$plan_id || !$type)
            return false;

        $this->db->where('plan_id', $plan_id);
        $this->db->where('type', $type);
        $this->db->where('weight', $weight);

        $this->db->limit(1);

        $q = $this->db->get($this->tariff_rates_table);
        return $q->row();
    }

    function countSellerByConsignor($filter = array())
    {
        // pr( $filter);  die;
        $this->db->select('count(customer_user.id) as total');

        if (!empty($filter['id'])) {
            $this->db->where_in('customer_user.parent_id', $filter['id']);
        }

        if (!empty($filter['consigner_id'])) {
            $this->db->where('customer_user.id', $filter['consigner_id'][0]);
        }

        $this->db->where('customer_user.parent_id!=', '0');

        $this->db->join('child_pricing_plan', 'child_pricing_plan.id = customer_user.child_pricing_plan_id', 'LEFT');
        $this->db->join('users', 'users.id = customer_user.parent_id', 'LEFT');
        $q = $this->db->get('customer_user');

        // print_r($this->db->last_query());    
        // die;
        return $q->row()->total;
    }

    function getAllConsignorList($limit = 50, $offset = 0, $filter = array())
    {

        $this->db->select('customer_user.*,users.id as seller_id,users.company_name,child_pricing_plan.plan_name');

        if (!empty($filter['id'])) {
            $this->db->where_in('customer_user.parent_id', $filter['id']);
        }

        if (!empty($filter['consigner_id'])) {
            $this->db->where('customer_user.id', $filter['consigner_id']);
        }


        $this->db->where('customer_user.parent_id!=', '0');
        $this->db->limit($limit);
        $this->db->offset($offset);


        $this->db->order_by('customer_user.id', 'asc');

        $this->db->join('child_pricing_plan', 'child_pricing_plan.id = customer_user.child_pricing_plan_id', 'LEFT');
        $this->db->join('users', 'users.id = customer_user.parent_id', 'LEFT');
        $q = $this->db->get('customer_user');
        // print_r($this->db->last_query());    
        //         die;
        return $q->result();
    }

    function getUserAndWarehouseByID($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->db->select('cus.id, cus.fname,cus.lname,cus.phone ,w.address_1,w.city,LOWER(w.state) AS state,w.zip,w.gst_number,w.country,cus.warehouse_id,cus.username');
        $this->db->from("customer_user cus");
        $this->db->where_in('cus.parent_id', $user_id);
        // $this->db->where_in('parent_id', $user_ids);
        $this->db->join('warehouse w', 'w.id = cus.warehouse_id', 'left');
        $q = $this->db->get();
        return $q->result();
    }

    function getPlanLists()
    {
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getUserAndWarehouse($user_ids = array())
    {

        if (!$user_ids)
            return false;

        $this->db->select('cus.id, cus.fname,cus.lname,cus.phone ,cus.address AS address_1,cus.city,LOWER(cus.state) AS state,cus.pincode AS zip,cus.gst_number,cus.country,cus.warehouse_id,cus.username');
        $this->db->from("customer_user cus");

        $this->db->where_in('parent_id', $user_ids);
        $this->db->where('warehouse_id !=', 0);
        $this->db->join('warehouse w', 'w.id = cus.warehouse_id', 'left');
        $q = $this->db->get();

        return $q->result();
    }

    function getParentById($id)
    {
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function updateCustomerByParenetId($id = false, $parent_id = false, $save = array())
    {

        if (empty($save) || empty($id) || empty($parent_id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->where('parent_id', $parent_id);
        $this->db->update('customer_user');
        return true;
    }

    function getChildPlanDetails($limit = 50, $offset = 0)
    {
        $this->db->select('customer_user.id,customer_user.fname,customer_user.username,users.id as seller_id,users.company_name,child_pricing_plan.plan_name');

        // if (!empty($filter['id'])) {
        //     $this->db->where_in('customer_user.parent_id', $filter['id']);
        // }

        // if (!empty($filter['consigner_id'])) {
        //     $this->db->where('customer_user.id', $filter['consigner_id']);
        // }


        $this->db->where('customer_user.parent_id!=', '0');
        $this->db->where('customer_user.child_pricing_plan_id!=', '0');
        $this->db->where('child_pricing_plan.plan_name!=', '');

        $this->db->limit($limit);
        $this->db->offset($offset);


        $this->db->order_by('customer_user.id', 'asc');

        $this->db->join('child_pricing_plan', 'child_pricing_plan.id = customer_user.child_pricing_plan_id', 'LEFT');
        $this->db->join('users', 'users.id = customer_user.parent_id', 'LEFT');
        $q = $this->db->get('customer_user');

        // print_r($this->db->last_query());    
        //         die;
        return $q->result();
    }
}
