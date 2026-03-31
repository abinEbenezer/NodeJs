<?php

class Plans_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'pricing_plans';
        $this->details_table = 'plan_details';
        $this->landing_table = 'landing_price';
        $this->franchise_pricing_table = 'franchise_pricing_plans';
        $this->franchise_tarrif_table = 'franchise_tariff_rates';
        $this->b2ch_pricing_table = 'b2ch_pricing_plans';
    }

    function getPlanByName($name = false)
    {
        if (!$name)
            return false;

        $this->db->where('plan_name', $name);

        $this->db->limit(1);

        $q = $this->db->get($this->table);

        return $q->row();
    }

    function createPlan($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updatePlan($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return $this->db->insert_id();
    }

    function createLandingPrice($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->landing_table, $save);
        return $this->db->insert_id();
    }

    function updateLandingPrice($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->landing_table);
        return $this->db->insert_id();
    }

    function createPrice($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->details_table, $save);
        return $this->db->insert_id();
    }

    function updatePrice($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->details_table);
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
        $this->db->delete($this->details_table);

        return true;
    }


    function getAllPlans()
    {
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getLandingByCourierAndType($courier = false, $type = false)
    {
        if (!$courier || !$type)
            return false;

        $this->db->where('courier_id', $courier);
        $this->db->where('type', $type);
        $this->db->limit(1);

        $q = $this->db->get($this->landing_table);
        return $q->row();
    }

    function getAllLandingPrice()
    {
        $q = $this->db->get($this->landing_table);
        return $q->result();
    }

    function getPlanDetails($plan_id = false)
    {
        if (!$plan_id)
            return false;

        $this->db->where('plan_id', $plan_id);

        $q = $this->db->get($this->details_table);
        return $q->result();
    }

    function getPlanDetailsByCourierAndType($plan_id = false, $courier_id = false, $type = false)
    {
        if (!$plan_id || !$courier_id || !$type)
            return false;

        $this->db->where('plan_id', $plan_id);
        $this->db->where('courier_id', $courier_id);
        $this->db->where('type', $type);

        $this->db->limit(1);

        $q = $this->db->get($this->details_table);
        return $q->row();
    }

    function getUserCountByPlan()
    {
        $this->db->select('pricing_plan, count(*) as total');
        $this->db->group_by('pricing_plan');
        $this->db->order_by('total', 'desc');

        $q = $this->db->get('users');
        return $q->result();
    }

    function getNegativePricingPlans()
    {
        $this->db->select('');

        $this->db->join('pricing_plans as pp', 'pp.id = pd.plan_id', 'LEFT');
        $q = $this->db->get($this->details_table . ' as pd');
        return $q->result();
    }

    // This is for the log details ...
    function get_PricingPlansDetails()
    { 
        $q = $this->db->get('pricing_plans');
        return $q->result();
    }
      // This is for the log save in admin...
      function get_plan_details($plan_id = false)
      {
          //$this->db->where('plan_id', $plan_id);
          $q = $this->db->get('plan_details');
          return $q->result();
      }
    // This is for the log save in admin...
    function get_landing_price()
    {
        $q=$this->db->get('landing_price');
        return $q->result();
    }

    // Get Plan name seller id wise...
    function getPlanBySellerIdName($seller_id=false,$name = false)
    {
        if (!$name || !$seller_id)
            return false;
        
        $this->db->select("users.pricing_plan,pricing_plans.plan_name,pricing_plans.id");
        $this->db->where('plan_name', $name);
        $this->db->where('users.id', $seller_id);
        $this->db->join('users', 'users.pricing_plan = pricing_plans.plan_name', 'LEFT');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function getFranchisePlanByName($name = false)
    {
        if (!$name)
            return false;

        $this->db->where('plan_name', $name);

        $this->db->limit(1);

        $q = $this->db->get($this->franchise_pricing_table);

        return $q->row();
    }


    function franchiseTarrifNearestWeight($plan_id = false, $type = false, $weight = false,$tariff_type=false)
    {
        if (!$plan_id || !$type)
            return false;

        $this->db->where('plan_id', $plan_id);
        $this->db->where('type', $type);
        $this->db->where('weight', $weight);
        if(!empty($tariff_type))
        {
            $this->db->where('tariff_type', $tariff_type);

        }
        else
        {
            $this->db->where('tariff_type', $tariff_type);  
        }

        $this->db->limit(1);

        $q = $this->db->get($this->franchise_tarrif_table);
        return $q->row();
    }

    function getFranchiseTariffWeight($plan_id = false, $type = false,$tariff_type=false)
    {
        if (!$plan_id || !$type)
            return false;
        $this->db->select("weight");
        $this->db->where('plan_id', $plan_id);
        $this->db->where('type', $type);
        if(!empty($tariff_type) && $tariff_type=='drop-off')
        {
            $this->db->where('tariff_type', $tariff_type);   
        }
        else
        {
            $this->db->where('tariff_type', $tariff_type);  
        }

        $q = $this->db->get($this->franchise_tarrif_table);
        return $q->result();
    }

    // b2ch get plan name

    function getB2chPlanByName($name = false)
    {
        if (!$name)
            return false;

        $this->db->where('plan_name', $name);

        $this->db->limit(1);

        $q = $this->db->get($this->b2ch_pricing_table);

        return $q->row();
    }

}
