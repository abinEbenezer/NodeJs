<?php

class Cargo_plans_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'cargo_pricing_plans';
        $this->details_table = 'cargo_plan_details';
        $this->landing_table = 'cargo_landing_price';
        $this->pincode_table = 'cargo_pincodes';
        $this->tariff_rates_table = 'cargo_tariff_rates';
        $this->rsc_pincode_table = 'rsc_cargo_pincodes';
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

    function getAlltariff($plan_id = false)
    {
        $this->db->select("*");
        $this->db->where('plan_id', $plan_id);
        $q = $this->db->get($this->tariff_rates_table);
        return $q->result();
    }

    function getrowByID($id)
    {
        $this->db->select("*");
        $this->db->where('id', $id);
        $q = $this->db->get($this->tariff_rates_table);
        return $q->result();
    }

    function updatetariff($id = false, $save = array())
    {
        if (!$id || empty($save))
            return false;

        $this->db->where('id', $id);
        $this->db->set($save);
        $this->db->update($this->tariff_rates_table);
        return true;
    }

    function insertTariff($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert($this->tariff_rates_table, $save);
        return $this->db->insert_id();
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

    // function getLandingByCourierAndType($courier = false, $type = false)
    // {
    //     if (!$type)
    //         return false;

    //     // $this->db->where('courier_id', $courier);
    //     $this->db->where('type', $type);
    //     $q = $this->db->get($this->landing_table);
    //     return $q->result();
    // }

    function getLandingByCourierAndType($plan_id = false, $type = false)
    {
        if (!$type && !$plan_id)
            return false;

        $this->db->where('plan_id', $plan_id);
        $this->db->where('type', $type);
        $q = $this->db->get($this->details_table);
        return $q->result();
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
        if (!$plan_id || !$type)
            return false;

        $this->db->where('plan_id', $plan_id);
        // $this->db->where('courier_id', $courier_id);
        $this->db->where('type', $type);
        $q = $this->db->get($this->details_table);
        return $q->result();
    }

    function getPlanDetailsByCourierAndTypeAndFieldName($plan_id = false, $courier_id = false, $type = false, $field_name = false)
    {
        if (!$plan_id || !$type || !$field_name)
            return false;

        $this->db->where('plan_id', $plan_id);
        // $this->db->where('courier_id', $courier_id);
        $this->db->where('type', $type);
        $this->db->where('field_name', $field_name);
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

    function getPlanDetailsByCourierId($plan_id = false, $courier_id = false)
    {
        if (!$plan_id)
            return false;

        $this->db->where('plan_id', $plan_id);
        // $this->db->where('courier_id', $courier_id);
        $q = $this->db->get($this->details_table);
        return $q->result();
    }

    function getZoneByPincode($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->limit(1);
        $q = $this->db->get($this->pincode_table);

        return $q->row();
    }

    function getRscZoneByPincode($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->limit(1);
        $q = $this->db->get($this->rsc_pincode_table);

        return $q->row();
    }

    function getCargoTariffRates($pickup = false, $destination = false, $plan_id = false)
    {
        if (!$pickup || !$destination || !$plan_id)
            return false;

        $this->db->where('pickup', $pickup);
        $this->db->where('destination', $destination);
        $this->db->where('plan_id', $plan_id);
        $this->db->limit(1);
        $q = $this->db->get($this->tariff_rates_table);

        return $q->row();
    }
     
    function getCargoPlans($plan_name)
    {
        if (!$plan_name)
            return false;

        $this->db->where('plan_name', $plan_name);
        // $this->db->where('courier_id', $courier_id);
        $q = $this->db->get('cargo_pricing_plans');
        return $q->result();
    }
    
    function getCargoPlans_detailsById($p_id)
    {
        if (!$p_id)
            return false;

        $this->db->where('plan_id', $p_id);
        // $this->db->where('courier_id', $courier_id);
        $q = $this->db->get('cargo_plan_details');
        return $q->result();
    }
      
    // This is for the log save in admin...
    function get_CargoPricingPlansDetails()
    {
        $q = $this->db->get('cargo_pricing_plans');
        return $q->result();

    }

     // This is for the log save in admin...
    function get_cargo_plan_details($plan_id = false)
    {
      //  $this->db->where('plan_id', $plan_id);
        $q = $this->db->get('cargo_plan_details');
        //echo $this->db->last_query();die;
        return $q->result();
    }

    function deleteLandingTariff($plan_id = false)
    {
        if (!$plan_id)
            return false;

        $this->db->where('plan_id', $plan_id);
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

    function getFieldValue($plan = false, $field_name = false)
    { 
        if (!$plan)
            return false;

        $this->db->select("field_value");
        $this->db->where('plan_id', $plan);
        $this->db->where('field_name', $field_name);
        $q = $this->db->get($this->details_table);
        return $q->row();
    }

    function getOdaByPincode($pincode = false)
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('oda', 'Y');
        $this->db->limit(1);
        $q = $this->db->get($this->pincode_table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function getJsonDataById($id = false)
    { 
        if (!$id)
            return false;

        $this->db->select("id,cargo_charges");
        $this->db->where('id', $id);
        $q = $this->db->get('order_shipping');
        return $q->row();
    }

}