<?php

class Franchise_plans_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'franchise_pricing_plans';
        $this->tariff_rates_table = 'franchise_tariff_rates';
    }

    function getPlanByName()
    {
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

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updateLandingPrice($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return $this->db->insert_id();
    }

    function createPrice($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function updatePrice($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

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


    function getAllPlans()
    {
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }


    // function getPlanDetails($plan_id = false)
    // {
    //     if (!$plan_id)
    //         return false;

    //     $this->db->where('plan_id', $plan_id);

    //     $q = $this->db->get($this->details_table);
    //     return $q->result();
    // }

    // function getPlanDetailsByCourierAndType($plan_id = false, $courier_id = false, $type = false)
    // {
    //     if (!$plan_id || !$courier_id || !$type)
    //         return false;

    //     $this->db->where('plan_id', $plan_id);
    //     // $this->db->where('courier_id', $courier_id);
    //     $this->db->where('type', $type);

    //     $this->db->limit(1);

    //     $q = $this->db->get($this->details_table);
    //     return $q->row();
    // }


   
}
