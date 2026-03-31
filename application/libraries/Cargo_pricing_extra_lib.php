<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Lib\Cargo_pricing\CargoPlanPrice;

class Cargo_pricing_extra_lib extends MY_lib
{
    protected $plan = false;
    protected $courier_id = false;
    protected $courier = false;
    protected $order_id = false;
    protected $order_product_id = false;
    protected $origin = false;
    protected $destination = false;
    protected $type = false;
    //////////////  add this section 
    protected $weight = 500;
    protected $length = 10;
    protected $height = 10;
    protected $breadth = 10;
    protected $oldWeight = 500;
    protected $setNoBox = false;
    protected $shipment_id = false;

    public function __construct($params = false)
    {
        parent::__construct();
        if (!empty($params)) {
            foreach ($params as $key => $param)
                $this->{$key} = $param;
        }
    }

    function setPlan($value = false)
    {
        $this->CI->load->library('cargo_plans_lib');
        $plan = $this->CI->cargo_plans_lib->getPlanByName($value);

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

    function setOrderId($value = false)
    {
        $this->order_id = $value;
    }

    function setShipmentId($value = false)
    {
        $this->shipment_id = $value;
    }

    function setOrderProductId($value = false)
    {
        $this->order_product_id = $value;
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

    function setWeight($value = '0')
    {
        $this->weight = $value;
        return $this;
    }

    function setOldWeight($value = '0')
    {
        $this->oldWeight = $value;
        return $this;
    }

    function setNoBox($value = false)
    {
        $this->setNoBox = $value;
        return $this;
    }

    function getExtraFuelSurcharge($plan = false, $weight= false,$rate_per_kg = false){

        $this->CI->load->library('cargo_plans_lib');
        $field_name = 'fuel_surcharge_percentage_on_base_rate';
        $fuelPrice = $this->CI->cargo_plans_lib->getFieldValue($plan, $field_name);
       
        $fuel_surcharge = !empty($fuelPrice->field_value) ? (($fuelPrice->field_value * $weight * $rate_per_kg) / 100) : 0;

        return round($fuel_surcharge,2);

    }

    function getAdditionalServicesVolumeConversionCft($plan = false){

        $this->CI->load->library('cargo_plans_lib');
        $field_name = 'additional_services_volume_conversion_cft';
        $cft = $this->CI->cargo_plans_lib->getFieldValue($plan, $field_name);
       
        $cft_charge = !empty($cft->field_value) ? $cft->field_value : 6.5;

        return $cft_charge;
    }


    function getExtraHandlingOfShipment($plan = false, $newWeight = false, $oldWeight = false, $setNoBox = false){

        $total_weight = $newWeight + $oldWeight;

        $this->CI->load->library('cargo_plans_lib');
        if($oldWeight){

            $oldweightDiv = ($oldWeight/$setNoBox);
            $handling_of_shipment_old = 0;
            if($oldweightDiv > 75) {
               
                $get76kg = $this->CI->cargo_plans_lib->getFieldValue($plan, 'handling_of_shipment_per_kg_76_to_100');
    
                $handling_of_shipment_old += $oldweightDiv * $get76kg->field_value * $setNoBox;
            } else if($oldweightDiv > 50) {
                $get50kg = $this->CI->cargo_plans_lib->getFieldValue($plan, 'handling_of_shipment_per_kg_50_to_75');
                $handling_of_shipment_old += $oldweightDiv * $get50kg->field_value * $setNoBox;
            }
        }
        if($total_weight){
            $total_weightDiv = ($total_weight/$setNoBox);
            $handling_of_shipment_new = 0;
            if($total_weightDiv > 75) {
                $get76kg = $this->CI->cargo_plans_lib->getFieldValue($plan, 'handling_of_shipment_per_kg_76_to_100');
    
                $handling_of_shipment_new += $total_weightDiv * $get76kg->field_value * $setNoBox;
            } else if($total_weightDiv > 50) {
                $get50kg = $this->CI->cargo_plans_lib->getFieldValue($plan, 'handling_of_shipment_per_kg_50_to_75');
                $handling_of_shipment_new += $total_weightDiv * $get50kg->field_value * $setNoBox;
            }
        }

        $total_handiling = $handling_of_shipment_new - $handling_of_shipment_old;
        return $total_handiling;
        

    }
    function calculateRatePerKg()
    {
        $origin = $this->origin;
        $destination = $this->destination;
        $plan_id = $this->plan;
        if (!$origin || !$destination)
            return false;

        if (!is_numeric($origin) || strlen($origin) != 6)
            return false;

        if (!is_numeric($destination) || strlen($destination) != 6)
            return false;

        $this->CI->load->library('cargo_plans_lib');

        $originZone = $this->CI->cargo_plans_lib->getZoneByPincode($origin);

        $destinationZone = $this->CI->cargo_plans_lib->getZoneByPincode($destination);

        if (!$originZone || !$destinationZone)
            return false;

        $origin = $originZone->billingzone;
        $destination = $destinationZone->billingzone;

        $cargoTariffRates = $this->CI->cargo_plans_lib->getCargoTariffRates($origin, $destination, $plan_id);

        if (!$cargoTariffRates)
            return false;

        $rate_per_kg = $cargoTariffRates->rate;

        return $rate_per_kg;
    }

    //  b2b weight calculation 

    function frB2bCalculateCost()
    {   
        if (!$this->origin || !$this->destination)
            return false;

        $weight = (floor($this->weight / $this->courier->weight) >= 1) ? $this->weight : $this->courier->weight;

        // $volumetric_weight = (($this->length * $this->breadth * $this->height) * 6.5 / $this->courier->volumetric_divisor) * 1000; //weight in grams

        $volumetric_weight = (($this->length * $this->breadth * $this->height) * $this->getAdditionalServicesVolumeConversionCft($this->plan) / $this->courier->volumetric_divisor) * 1000; //weight in grams


        $weight = max($weight, $volumetric_weight);
        //$weight_1 = max($weight_1, $volumetric_weight);
        $weightKg_1 = round(($weight / 1000), 2);
        
 
        if (!$rate_per_kg = $this->calculateRatePerKg($this->origin, $this->destination))
            return false;

        $fwd_price = new CargoPlanPrice($this->plan, $this->courier_id, $this->order_id, $this->order_product_id, $rate_per_kg, 'fwd');

        if (!$fwd_price)
            return false;

        // $oda_total_weight = $this->oldWeight + $weightKg_1;
        // $shipment_id = $this->shipment_id;
      
        // if (!$oda_per_kg = $this->odaCalculateRatePerKg($this->plan, $this->destination,$oda_total_weight,$shipment_id))
        //      $oda_per_kg = 0;

        $total_charges = 0;
       // $total_charges += $fwd_price->getFuelSurcharge();
       $total_charges += $this->getExtraFuelSurcharge($this->plan, $weightKg_1,$rate_per_kg);
       $total_charges += round($weightKg_1 * $rate_per_kg);
       $total_charges += $this->getExtraHandlingOfShipment($this->plan,$weightKg_1,$this->oldWeight,$this->setNoBox);
    //    $total_charges += $oda_per_kg;

        $gst_charges = round((($total_charges * $fwd_price->getGST()) / 100), 2);

        $total_charges_gst = $total_charges + $gst_charges;

        $cargo_charges = array();
        $cargo_charges['plan'] = $this->plan;
        $cargo_charges['origin'] = $this->origin;
        $cargo_charges['destination'] = $this->destination;
        $cargo_charges['rate_per_kg'] = $rate_per_kg;
        $cargo_charges['fuel_surcharge'] = $this->getExtraFuelSurcharge($this->plan, $weightKg_1,$rate_per_kg);
       // $cargo_charges['docket_charges'] = $fwd_price->getDocketCharges();
        $cargo_charges['weight_charges'] = round($weightKg_1 * $rate_per_kg);
        // $cargo_charges['oda_charges'] = $oda_per_kg;
        $cargo_charges['handling_of_shipment'] = $this->getExtraHandlingOfShipment($this->plan,$weightKg_1,$this->oldWeight,$this->setNoBox);
        $cargo_charges['gst_percentage'] = $fwd_price->getGST();
        $cargo_charges['base_freight'] = $total_charges;
        $cargo_charges['gst_charges'] = $gst_charges;
        $cargo_charges['total_charges_gst'] = round($total_charges_gst, 2);
        $cargo_charges['charged_weight'] = $weight;
       
        //pr($cargo_charges); die;
        return array(
            'zone' => '',
            'base_freight' => $total_charges,
            'base_rto_freight' => 0,
            'base_add_weight_freight' => 0,
            'courier_charges' => round($total_charges_gst, 2),
            'cod_charges' => 0,
            'total' => round($total_charges_gst, 2),
            'calculated_weight' => $weight,
            'cargo_charges' => json_encode($cargo_charges)
        );
    }

    function odaCalculateRatePerKg($plan_id = false, $destination = false, $weightKg = false, $shipment_id = false){

        if (!$plan_id || !$destination)
            return false;

        if (!is_numeric($destination) || strlen($destination) != 6)
            return false;

        $this->CI->load->library('cargo_plans_lib');

        $getJsonData = $this->CI->cargo_plans_lib->getJsonDataById($shipment_id);
     
        if (!$getJsonData)
            return false;

        $cargo_charges =   json_decode($getJsonData->cargo_charges);
        if($cargo_charges->oda_charges == 0)
            return false;
                     
        $oda_pricing = json_decode($cargo_charges->oda_pricing);

        $oda_charges_per_kg = $oda_pricing->oda_charges_per_kg;

        $oda_charges_per_docket = $oda_pricing->oda_charges_per_docket;

        // get Oda charges
        $oda_charges = !empty($oda_charges_per_kg) ? (int) ($oda_charges_per_kg * $weightKg) : 0;
    
        $oda_charges = max($oda_charges, $oda_charges_per_docket);

        // echo $cargo_charges->oda_charges."--------------".$oda_charges; die;
        $new_oda_charge = 0;
        if($cargo_charges->oda_charges < $oda_charges){
            $new_oda_charge = $oda_charges - $cargo_charges->oda_charges;
        }
        return $new_oda_charge;
    }

}