<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Lib\Pricing\PlanPrice;
use App\Lib\Pricing\FranchiseeB2chPlanPrice;

class Pricing_b2ch_lib extends MY_lib
{

    protected $plan = false;
    protected $courier_id = false;
    protected $courier = false;
    protected $origin = false;
    protected $destination = false;
    protected $type = false;
    protected $cod_amount = false;
    protected $weight = 5000;
    protected $length = 10;
    protected $height = 10;
    protected $breadth = 10;
    protected $is_franchise = false;
    protected $base_freight = false;
    protected $base_rto_freight = false;
    protected $base_add_weight_freight = false;

    public function __construct($params = false)
    {
        parent::__construct();
        $this->CI->load->model('user_logs_model');
        if (!empty($params)) {
            foreach ($params as $key => $param)
                $this->{$key} = $param;
        }

        $this->is_franchise = !empty($this->CI->session->userdata['user_info']->is_franchise) ? $this->CI->session->userdata['user_info']->is_franchise : false;
    }

    function setPlan($value = false)
    {
        $this->CI->load->library('plans_lib');
        $plan = $this->CI->plans_lib->getPlanByName($value);

        if (empty($plan))
            return false;

        $this->plan = $plan->id;
    }

    function setCourier($value = false)
    {
        $this->courier_id = $value;
        $this->CI->load->library('courier_lib');
        $this->courier = $this->CI->courier_lib->getByID($value);
    }

    function setOrigin($value = false)
    {
        $this->origin = $value;
    }

    function setDestination($value = false)
    {
        $this->destination = $value;
    }

    function setType($value = false)
    {
        $this->type = $value;
    }

    function setAmount($value = false)
    {
        $this->cod_amount = $value;
    }

    function setWeight($value = false)
    {
        if (!empty($value))
            $this->weight = $value;
    }

    function setLength($value = false)
    {
        if (!empty($value))
            $this->length = $value;
    }

    function setHeight($value = false)
    {
        if (!empty($value))
            $this->height = $value;
    }

    function setBreadth($value = false)
    {
        if (!empty($value))
            $this->breadth = $value;
    }

    function setQCcheck($value = false)
    {
        $this->setQCcheck = $value;
    }
    
    function fulfillment_status($value = false)
    {
        $this->fulfillment_status = $value;
    }

    function setUserFranchise($value = false)
    {
        $this->is_franchise = $value;
    }

    function setBaseFreight($value = false)
    {
        if (!empty($value))
            $this->base_freight = $value;
    }

    function setRtoFreight($value = false)
    {
        if (!empty($value))
            $this->base_rto_freight = $value;
    }

    function setExtraFreight($value = false)
    {
        if (!empty($value))
            $this->base_add_weight_freight = $value;
    }

    function setFranchisePlan($value = false)
    {

        $this->CI->load->library('plans_lib');
        $plan = $this->CI->plans_lib->getB2chPlanByName($value);

        if (empty($plan))
            return false;

        $this->fplan = $plan->id;
    }

    function calculateZone()
    { 
        if ($this->is_franchise == 'yes') {
            return $this->calculateZoneFranchise();
        }
        $origin = trim($this->origin);
        $destination = trim($this->destination);
        if (!$origin || !$destination)
            return false;

        if (!is_numeric($origin) || strlen($origin) != 6)
            return false;

        if (!is_numeric($destination) || strlen($destination) != 6)
            return false;

        $this->CI->load->config('pincodes');
        $pincode_states = $this->CI->config->item('pincode_states');
        $zone5_pincodes = $this->CI->config->item('zone_5_pincodes');
        $delhi_ncr_picodes = $this->CI->config->item('delhi_ncr_pincodes');
        $metro_pincodes = $this->CI->config->item('metro_cities_pincodes');

        $origin_two_digit = substr($origin, 0, 2);
        $origin_three_digit = substr($origin, 0, 3);

        $destination_two_digit = substr($destination, 0, 2);
        $destination_three_digit = substr($destination, 0, 3);

        $origin_state = isset($pincode_states[$origin_two_digit]) ? $pincode_states[$origin_two_digit] : false;
        $destination_state = isset($pincode_states[$destination_two_digit]) ? $pincode_states[$destination_two_digit] : false;

        if (!$origin_state || !$destination_state)
            return false;

        //check if any pin code is zone 5. Origin or Desitnation is in zone 5
        if (in_array($origin_two_digit, $zone5_pincodes) || in_array($destination_two_digit, $zone5_pincodes))
            return 'z5'; //north east or j&K           
        //check if both codes are in delhi ncr
        if (in_array($origin_three_digit, $delhi_ncr_picodes) && in_array($destination_three_digit, $delhi_ncr_picodes))
            return 'z1'; //within same city
        // check if courier is within city
        if ($origin_three_digit == $destination_three_digit)
            return 'z1'; //within city
        // check if courier is within state
        if ($origin_state == $destination_state)
            return 'z2'; //within state
        //check if both pincodes are metro to metro
        if (in_array($origin, $metro_pincodes) && in_array($destination, $metro_pincodes))
            return 'z3'; //metro to metro

        return 'z4'; //rest of india
    }
    function calculateZoneFranchise()
    {
        // $log = new Logs();
        if ($this->is_franchise != 'yes') {
            return $this->calculateZone();
        }
        $origin = trim($this->origin);
        $destination = trim($this->destination);
        if (!$origin || !$destination)
            return false;

        if (!is_numeric($origin) || strlen($origin) != 6)
            return false;

        if (!is_numeric($destination) || strlen($destination) != 6)
            return false;

        // $this->CI->db->select('*');
        // $this->CI->db->where(['pickup_pincode'=>$origin, 'delivery_pincode'=>$destination]);
        // $this->CI->db->limit(1);
        // $zone_data = $this->CI->db->get('pickup_delivery_zone')->row();
        // if(empty($zone_data))
        // {
        //     // $log->create('Zone data not found with pickup-'.$origin. ' and Delivery'.$destination,'NA','NA','franchise_error' );
        //     $this->CI->user_logs_model->saveLogInDB('Zone data not found with pickup-' .$origin. ' and Delivery'.$destination,'NA','NA','franchise_error' );
        //     return false;
        // }

        // if(!empty($this->CI->session->userdata('user_info')->user_id)  && $this->CI->session->userdata('user_info')->user_id == '6046'){

        $this->CI->db->select('*');
        $this->CI->db->where('pincode', $origin);
        $this->CI->db->limit(1);
        $origin_data = $this->CI->db->get('pincodes_zone_matrix')->row();

        if (empty($origin_data))
            return false;

        $origin_city = $origin_data->city;
        $origin_state = $origin_data->state;
        $origin_billing_zone = $origin_data->billingzone;
        $origin_is_metro = $origin_data->is_metro;
        $origin_hubzonename = $origin_data->hubzonename;

        $this->CI->db->select('*');
        $this->CI->db->where('pincode', $destination);
        $this->CI->db->limit(1);
        $destination_data = $this->CI->db->get('pincodes_zone_matrix')->row();

        if (empty($destination_data))
            return false;

        $destination_city = $destination_data->city;
        $destination_state = $destination_data->state;
        $destination_billing_zone = $destination_data->billingzone;
        $destination_is_metro = $destination_data->is_metro;
        $destination_hubzonename = $destination_data->hubzonename;

        if (strtolower($origin_city) == strtolower($destination_city)) {
            $zone_data = 'z1';
        } elseif (($origin_city != $destination_city) && strtolower($origin_state) == strtolower($destination_state)) {
            $zone_data = 'z2';
        } elseif (strtolower($origin_state) != strtolower($destination_state) && strtolower($origin_billing_zone) == strtolower($destination_billing_zone)) {
            if (strtolower($origin_billing_zone) == strtolower('NE/J&K/KL/AN') && strtolower($destination_billing_zone) == strtolower('NE/J&K/KL/AN')) {
                $zone_data = 'z5';
            } else {
                $zone_data = 'z3';
            }
        } elseif (strtolower($origin_city) != strtolower($destination_city) && ($origin_is_metro == 'Y' && $destination_is_metro == 'Y')) {
            $zone_data = 'z4';
        } elseif (strtolower($destination_state) == strtolower('JAMMU AND KASHMIR') || strtolower($destination_state) == strtolower('Kerala') || strtolower($destination_hubzonename) == strtolower('North East') || strtolower($destination_state) == strtolower('ANDAMAN AND NICOBAR')) {
            $zone_data = 'z5';
        } elseif (strtolower($origin_state) != strtolower($destination_state) && strtolower($origin_billing_zone) != strtolower($destination_billing_zone)) {
            $zone_data = 'z6';
        }
        return $zone_data;
    }
    function calculateCost()
    {  
        // $log = new Logs();
        if ($this->is_franchise == 'yes') {
            return $this->calculateCostFranchise();
        }

        if (!$this->origin || !$this->destination)
            return false;

        $fwd_price = new PlanPrice($this->plan, $this->courier_id, 'fwd');
        $rto_price = new PlanPrice($this->plan, $this->courier_id, 'rto');
        $add_weight_price = new PlanPrice($this->plan, $this->courier_id, 'weight');

        if (!$zone = $this->calculateZone($this->origin, $this->destination)) {
            // $log->create('Zone not found- pickup_'.$this->origin.'_Delivery_'.$this->destination,'NA','NA','franchise_error');
            $this->CI->user_logs_model->saveLogInDB('Zone not found pickup-' . $this->origin . '_Delivery_' . $this->destination, 'NA', 'NA', 'franchise_error');

            return false;
        }

        if (!empty($this->base_freight)) {
            $base_freight = $this->base_freight;
        } else {
            $base_freight = $fwd_price->getZonePrice($zone); // charge for first weight
        }

        if (!empty($this->base_rto_freight)) {
            $base_rto_freight = $this->base_rto_freight;
        } else {
            $base_rto_freight = $rto_price->getZonePrice($zone);
        }

        if (!empty($this->base_add_weight_freight)) {
            $base_add_weight_freight = $this->base_add_weight_freight;
        } else {
            $base_add_weight_freight = $add_weight_price->getZonePrice($zone);
        }
        // $log->create('Zone found- '.$zone,'NA','NA','franchise_error');

        $weight = (floor($this->weight / $this->courier->weight) >= 1) ? $this->weight : $this->courier->weight;

        $volumetric_weight = (($this->length * $this->breadth * $this->height) / $this->courier->volumetric_divisor) * 1000; //weight in grams

        $weight = max($weight, $volumetric_weight);

          $charged_weight = $this->courier->weight;  

        $shipping_charges = $base_freight * 1; // charge for first weight
    

        $total_rto_charges = $base_rto_freight;

        if (ceil($weight / $this->courier->weight) > 1) {
            //apply additional weight charges
            $additional_weight = $weight - $this->courier->weight; // in grams
            $additional_weight_charges = $base_add_weight_freight * ceil($additional_weight / $this->courier->additional_weight);
            $charged_weight = $this->courier->weight + (ceil($additional_weight / $this->courier->additional_weight) * $this->courier->additional_weight);
            $shipping_charges = $shipping_charges + $additional_weight_charges;

            $total_rto_charges = $total_rto_charges + $additional_weight_charges;
        }

        $cod_charges = 0;
        $type = strtolower($this->type);
        if ($type == 'cod')
        {
            $min_charges = $fwd_price->getMinCod();
            $cod_percentage = $fwd_price->getCodPercent();
            $percentage_charges = round(($this->cod_amount * $cod_percentage) / 100, 2);

            $cod_charges = max($min_charges, $percentage_charges);
        }
        elseif($type == 'reverse')
        {
            if($this->fulfillment_status == 'new')
            {
                if($this->setQCcheck == '1')
                {
                    $shipping_charges = $shipping_charges + '50';
                }
                else
                {
                    $shipping_charges = $shipping_charges;    
                }
            }
            elseif($this->fulfillment_status == 'booked')
            {
                $shipping_charges = $shipping_charges;
            }
            else
            {
                $shipping_charges = $shipping_charges;
            }
        }

        $total_charges = $shipping_charges + $cod_charges;

        return array(
            'zone' => $zone,
            'base_freight' => $base_freight,
            'base_rto_freight' => $base_rto_freight,
            'base_add_weight_freight' => $base_add_weight_freight,
            'courier_charges' => round($shipping_charges, 2),
            'cod_charges' => round($cod_charges, 2),
            'total' => round($total_charges, 2),
            'calculated_weight' => $charged_weight,
            'total_rto_charges' => round($total_rto_charges, 2)
        );
    }

    function calculateCostFranchise()
    {
        // $log = new Logs();
        if ($this->is_franchise != 'yes') {
            return $this->calculateCost();
        }
 
        if (!$this->origin || !$this->destination)
            return false;

        $weight = (floor($this->weight / $this->courier->weight) >= 1) ? $this->weight : $this->courier->weight;

        $volumetric_weight = (($this->length * $this->breadth * $this->height) / $this->courier->volumetric_divisor) * 1000; //weight in grams

        $weight = max($weight, $volumetric_weight);

        // if($weight > 20000){
        //     $res=['response'=>false, 'message'=>'B2C courier is not available for more then 20KG.'];
        //     echo json_encode($res);
        // }

        $fwd_price = new FranchiseeB2chPlanPrice($this->fplan, $this->courier_id, $weight, 'fwd');

        if (!$zone = $this->calculateZone($this->origin, $this->destination)) {
            // $log->create('Zone not found- pickup_'.$this->origin.'_Delivery_'.$this->destination,'NA','NA','franchise_error');
            $this->CI->user_logs_model->saveLogInDB('Zone not found- pickup_' . $this->origin . '_Delivery_' . $this->destination, 'NA', 'NA', 'franchise_error');
            return false;
        }
        // $log->create('Zone found- '.$zone,'NA','NA','franchise_error');
        $charged_weight = $fwd_price->getClosestWeight();

        $shipping_charges = $fwd_price->getZonePrice($zone); // charge for first weight

        // $log->create('shipping charges- '.$shipping_charges,'NA','NA','franchise_error');
        if (!$shipping_charges) {
            $this->CI->user_logs_model->saveLogInDB('shipping charges not Found- ' . $shipping_charges, 'NA', 'NA', 'franchise_error');
            // $log->create('shipping charges not Found ','NA','NA','franchise_error');
            return false;
        }

        $shipping_charges = preg_replace('/[^\d.]/', '', $shipping_charges);

        $cargo_gst_percentage = $this->CI->config->item('cargo_gst_percentage');
        // pr($cargo_gst_percentage,1);
        $gst_charges = 0;
        if ($cargo_gst_percentage) {
            $gst_charges = round(($shipping_charges * $cargo_gst_percentage) / 100, 1);
            $shipping_charges = $shipping_charges + $gst_charges;
        }

        $cod_charges = 0;
        $type = strtolower($this->type);
        if ($type == 'cod') {
            $min_charges = $fwd_price->getMinCod();
            $cod_percentage = $fwd_price->getCodPercent();
            $percentage_charges = round(($this->cod_amount * $cod_percentage) / 100, 2);

            $cod_charges = max($min_charges, $percentage_charges);
        }

        $total_charges = $shipping_charges + $cod_charges;

        $cargo_charges = array();
        $cargo_charges['plan'] = $this->fplan;
        $cargo_charges['origin'] = $this->origin;
        $cargo_charges['destination'] = $this->destination;
        $cargo_charges['zone'] = $zone;
        $cargo_charges['charged_weight'] = $charged_weight;
        $cargo_charges['base_freight'] = $shipping_charges;
        $cargo_charges['cod_charges'] = round($cod_charges, 2);
        $cargo_charges['gst_charges'] = $gst_charges;
        $cargo_charges['total_charges'] = round($total_charges, 2);
        // pr($cargo_charges,1);
        return array(
            'zone' => $zone,
            'base_freight' => $shipping_charges,
            'base_rto_freight' => $shipping_charges,
            'base_add_weight_freight' => '0.0',
            'courier_charges' => round($shipping_charges, 2),
            'cod_charges' => round($cod_charges, 2),
            'total' => round($total_charges, 2),
            'calculated_weight' => $charged_weight,
            'cargo_charges' => json_encode($cargo_charges)
        );
    }

}
