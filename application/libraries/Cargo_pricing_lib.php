<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Lib\Cargo_pricing\CargoPlanPrice;

class Cargo_pricing_lib extends MY_lib
{
    protected $plan = false;
    protected $courier_id = false;
    protected $courier = false;
    protected $order_id = false;
    protected $order_product_id = false;
    protected $origin = false;
    protected $destination = false;
    protected $type = false;
    protected $rsc = false;
    //////////////  add this section 
    protected $weight = 500;
    protected $length = 10;
    protected $height = 10;
    protected $breadth = 10;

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

    function setRscStatus($value = false)
    {
        $this->rsc = $value;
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

    function calculateRatePerKg()
    {
        $rsc_status = $this->rsc;
        $origin = trim($this->origin);
        $destination = trim($this->destination);
        $plan_id = $this->plan;
        if (!$origin || !$destination)
            return false;

        if (!is_numeric($origin) || strlen($origin) != 6)
            return false;

        if (!is_numeric($destination) || strlen($destination) != 6)
            return false;

        $this->CI->load->library('cargo_plans_lib');
        if($rsc_status == 'yes'){
            $originZone = $this->CI->cargo_plans_lib->getRscZoneByPincode($origin);
            $destinationZone = $this->CI->cargo_plans_lib->getRscZoneByPincode($destination);
        }else{

            $originZone = $this->CI->cargo_plans_lib->getZoneByPincode($origin);

            $destinationZone = $this->CI->cargo_plans_lib->getZoneByPincode($destination);

        }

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

    function calculateCost()
    {

        if (!$this->origin || !$this->destination || !$this->plan)
            return false;
        
        if (!$rate_per_kg = $this->calculateRatePerKg($this->origin, $this->destination))
            return false;
       
        $fwd_price = new CargoPlanPrice($this->plan, $this->courier_id, $this->order_id, $this->order_product_id, $rate_per_kg, 'fwd',$this->rsc);
       // pr($fwd_price,1);
        if (!$fwd_price)
            return false;

        $total_charges = 0;
        $total_charges += $fwd_price->getFuelSurcharge();
        $total_charges += $fwd_price->getDocketCharges();
        $total_charges += $fwd_price->getWeightCharges();
        $total_charges += $fwd_price->getFOV();
        $total_charges += $fwd_price->getFOD();
      
        $total_charges += $fwd_price->getGreenTax();
        $total_charges += $fwd_price->getOpenPickupDelivery();
        $total_charges += $fwd_price->getAppointmentDeliveryCharges();
        $total_charges += $fwd_price->getHandlingOfShipment();

        $OdaCharges = $fwd_price->getOdaCharges();

        $gst_charges = round((($total_charges * $fwd_price->getGST()) / 100), 2);

        $oda_gst = round((($OdaCharges * $fwd_price->getGST()) / 100), 2);


        $total_charges_gst = $total_charges + $gst_charges + $OdaCharges + $oda_gst;

        $cargo_charges = array();
        $cargo_charges['plan'] = $this->plan;
        $cargo_charges['origin'] = $this->origin;
        $cargo_charges['destination'] = $this->destination;
        $cargo_charges['rate_per_kg'] = $rate_per_kg;
        $cargo_charges['calculated_weight'] = $fwd_price->getWeight();
        $cargo_charges['fuel_surcharge'] = $fwd_price->getFuelSurcharge();
        $cargo_charges['docket_charges'] = $fwd_price->getDocketCharges();
        $cargo_charges['weight_charges'] = round($fwd_price->getWeightCharges(),2);
        $cargo_charges['fov'] = $fwd_price->getFOV();
        $cargo_charges['fod'] = $fwd_price->getFOD();

        $cargo_charges['green_tax'] = $fwd_price->getGreenTax();
        $cargo_charges['open_pickup_delivery'] = $fwd_price->getOpenPickupDelivery();
        $cargo_charges['appointment_delivery_charges_per_docket'] = $fwd_price->getAppointmentDeliveryCharges();
        $cargo_charges['handling_of_shipment'] = $fwd_price->getHandlingOfShipment();
        $cargo_charges['gst_percentage'] = $fwd_price->getGST();
        $cargo_charges['base_freight'] = $total_charges;
        $cargo_charges['gst_charges'] = $gst_charges;
        $cargo_charges['base_freight_total'] = round($total_charges + $gst_charges, 2);
        if($fwd_price->getOdaCharges() > 0){
            $cargo_charges['oda_charges'] = $fwd_price->getOdaCharges();
            $cargo_charges['oda_gst'] = $oda_gst;
            $cargo_charges['oda_total'] = round($fwd_price->getOdaCharges() + $oda_gst, 2);
        }else{
            $cargo_charges['oda_charges'] = $fwd_price->getOdaCharges();
        }
        $cargo_charges['total_charges_gst'] = round($total_charges_gst, 2);
        $cargo_charges['oda_pricing'] = $fwd_price->getOdaPricing();
    
       // echo json_encode($cargo_charges); die;
     
        return array(
            'zone' => '',
            'base_freight' => $total_charges,
            'base_rto_freight' => 0,
            'base_add_weight_freight' => 0,
            'courier_charges' => round($total_charges_gst, 2),
            'cod_charges' => 0,
            'total' => round($total_charges_gst, 2),
            'calculated_weight' => $fwd_price->getWeight(),
            'cargo_charges' => json_encode($cargo_charges),
            'cargo_charges1' => $cargo_charges
        );
    }

    //  b2b weight calculation 

    function frB2bCalculateCost()
    {   
        if (!$this->origin || !$this->destination)
            return false;

        $weight = (floor($this->weight / $this->courier->weight) >= 1) ? $this->weight : $this->courier->weight;

        $volumetric_weight = (($this->length * $this->breadth * $this->height) * $this->getAdditionalServicesVolumeConversionCft($this->plan)  / $this->courier->volumetric_divisor) * 1000; //weight in grams

        $weight = max($weight, $volumetric_weight);
        //$weight_1 = max($weight_1, $volumetric_weight);
        $weightKg_1 = round(($weight / 1000), 2);
        
        //echo $weightKg_1; die;
        if (!$rate_per_kg = $this->calculateRatePerKg($this->origin, $this->destination))
            return false;
//echo $rate_per_kg;

    //$fwd_price = new FranchiseePlanPrice($this->plan, $this->courier_id, $weight, 'fwd');
   // echo "---llpp--".$rate_per_kg; die;

        $fwd_price = new CargoPlanPrice($this->plan, $this->courier_id, $this->order_id, $this->order_product_id, $weightKg_1, 'fwd');

       
        //pr($fwd_price); die;
        if (!$fwd_price)
            return false;

        $total_charges = 0;
        $total_charges += $fwd_price->getFuelSurcharge();
        $total_charges += $fwd_price->getDocketCharges();
        $total_charges += $fwd_price->getWeightCharges();
        $total_charges += $fwd_price->getFOV();
        $total_charges += $fwd_price->getFOD();
        $total_charges += $fwd_price->getOdaCharges();
        $total_charges += $fwd_price->getGreenTax();
        $total_charges += $fwd_price->getOpenPickupDelivery();
        $total_charges += $fwd_price->getAppointmentDeliveryCharges();
        $total_charges += $fwd_price->getHandlingOfShipment();

        $gst_charges = round((($total_charges * $fwd_price->getGST()) / 100), 2);

        $total_charges_gst = $total_charges + $gst_charges;

        $cargo_charges = array();
        $cargo_charges['plan'] = $this->plan;
        $cargo_charges['origin'] = $this->origin;
        $cargo_charges['destination'] = $this->destination;
        $cargo_charges['rate_per_kg'] = $rate_per_kg;
        $cargo_charges['fuel_surcharge'] = $fwd_price->getFuelSurcharge();
        $cargo_charges['docket_charges'] = $fwd_price->getDocketCharges();
        $cargo_charges['weight_charges'] = $fwd_price->getWeightCharges();
        $cargo_charges['fov'] = $fwd_price->getFOV();
        $cargo_charges['fod'] = $fwd_price->getFOD();
        //$cargo_charges['oda_charges'] = $fwd_price->getOdaCharges();
        $cargo_charges['green_tax'] = $fwd_price->getGreenTax();
        $cargo_charges['open_pickup_delivery'] = $fwd_price->getOpenPickupDelivery();
        $cargo_charges['appointment_delivery_charges_per_docket'] = $fwd_price->getAppointmentDeliveryCharges();
        $cargo_charges['handling_of_shipment'] = $fwd_price->getHandlingOfShipment();
        $cargo_charges['gst_percentage'] = $fwd_price->getGST();
        $cargo_charges['base_freight'] = $total_charges;
        $cargo_charges['gst_charges'] = $gst_charges;
        $cargo_charges['total_charges_gst'] = round($total_charges_gst, 2);
        $cargo_charges['charged_weight'] = $weight;
        if($fwd_price->getOdaCharges() > 0){
            $cargo_charges['oda_charges'] = $fwd_price->getOdaCharges();
            $cargo_charges['oda_gst'] = round(($fwd_price->getOdaCharges()*18)/100);
            $cargo_charges['oda_total'] = $fwd_price->getOdaCharges() + $cargo_charges['oda_gst'] ;
        }else{
            $cargo_charges['oda_charges'] = $fwd_price->getOdaCharges();
        }
        $cargo_charges['oda_pricing'] = $fwd_price->getOdaPricing();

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

    function getAdditionalServicesVolumeConversionCft($plan = false){

        $this->CI->load->library('cargo_plans_lib');
        $field_name = 'additional_services_volume_conversion_cft';
        $cft = $this->CI->cargo_plans_lib->getFieldValue($plan, $field_name);
       
        $cft_charge = !empty($cft->field_value) ? $cft->field_value : 6.5;

        return $cft_charge;
    }

}