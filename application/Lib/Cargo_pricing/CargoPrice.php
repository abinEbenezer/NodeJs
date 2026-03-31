<?php

namespace App\Lib\Cargo_pricing;

use App\Lib\BaseLib;

class CargoPrice extends BaseLib
{
    protected $base_data = [];
    protected $fuel_surcharge = '0';
    protected $docket_charges = '0';
    protected $weight = '0';
    protected $weight_charges = '0';
    protected $fov = '0';
    protected $fod = '0';
    protected $rto_charges = '0';
    protected $gst = '0';
    protected $oda_charges = '0';
    protected $oda_pricing = '0';
    protected $green_tax = '0';
    protected $open_pickup_delivery = '0';
    protected $appointment_delivery_charges = '0';
    protected $handling_of_shipment = '0';
    protected $closest_weight;
    protected $plan;

    function getBaseData()
    {
        return $this->base_data;
    }

    function setBaseData($value = [], $courier_id = false, $order_id = false, $order_product_id = false, $rate_per_kg = false, $rsc = false)
    { 

        if(is_array($order_id)) {
           
            return $this->setBaseDataCalculator($value, $courier_id, $order_id, $rate_per_kg);
        }

        //get courier details by courier_id
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($courier_id);

        //get order details by order_id
        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($order_id);

        //get order products details by order_id
        $products = $this->CI->orders_lib->getOrderProductsById($order_id, $order_product_id);
        if(empty($products))
            return false;

        //get pincode oda details by shipping zip
        $this->CI->load->library('pincode_lib');
        if($rsc == 'yes'){

            $oda_chargable = $this->CI->pincode_lib->checkRscShippingZipOdaChargable($order->shipping_zip, $courier_id);
            
        }
        else{
            $oda_chargable = $this->CI->pincode_lib->checkShippingZipOdaChargable($order->shipping_zip, $courier_id);
        }
       

        $order_amount = $order->order_amount;

        // Get Weight from data and set
        $weight = 0; // weight in grams
        $weightKg = 0; // weight in kg

        // Get Handling Of Shipment Charges Data from data and set        
        $handling_of_shipment = 0;

        foreach($products as $product) {
            $weight_1 = (floor($product->product_weight / $courier->weight) >= 1) ? $product->product_weight : $courier->weight;

            $additional_services_volume_conversion_cft = !empty($value['additional_services_volume_conversion_cft']) ? $value['additional_services_volume_conversion_cft'] : 6.5; // add ny
            // echo  $additional_services_volume_conversion_cft; die;
            $volumetric_weight = (($product->product_length * $product->product_breadth * $product->product_height) * $additional_services_volume_conversion_cft / $courier->volumetric_divisor) * 1000; // weight in grams

            $weight_1 = max($weight_1, $volumetric_weight);
            $weightKg_1 = round(($weight_1 / 1000), 2);

            // Logic change by Himanshu Batra as per given input
            if($weightKg_1 > 75) {
                $handling_of_shipment += $weightKg_1 * $product->product_qty * $value['handling_of_shipment_per_kg_76_to_100'];
            } else if($weightKg_1 > 50) {
                $handling_of_shipment += $weightKg_1 * $product->product_qty * $value['handling_of_shipment_per_kg_50_to_75'];
            }

            /*if($weightKg_1 > 75) {
                $handling_of_shipment += ($weightKg_1 - 75) * $value['handling_of_shipment_per_kg_76_to_100'];
                $handling_of_shipment += 25 * $value['handling_of_shipment_per_kg_50_to_75'];
            } else if($weightKg_1 > 50) {
                $handling_of_shipment += ($weightKg_1 - 50) * $value['handling_of_shipment_per_kg_50_to_75'];
            }*/

            $weight += $weight_1 * $product->product_qty;
            $weightKg += $weightKg_1 * $product->product_qty;
        }

        $this->setHandlingOfShipment($handling_of_shipment);

        $min_weight_per_shipment = !empty($value['min_weight_per_shipment']) ? $value['min_weight_per_shipment'] : 10;

        $weightKg = max($weightKg, $min_weight_per_shipment);

        $this->setWeight($weight);

        $weight_charges = ($weightKg * $rate_per_kg);

        // Get Weight in KG * Rate and set
        $this->setWeightCharges($weight_charges);

        // Get Fuel Surcharges from data and set
        $fuel_surcharge = !empty($value['fuel_surcharge_percentage_on_base_rate']) ? (int) (($value['fuel_surcharge_percentage_on_base_rate'] * $weight_charges) / 100) : 0;
        $this->setFuelSurcharge($fuel_surcharge);

        // Get Docket Charges from data and set
        $docket_charges = !empty($value['docket_charges']) ? $value['docket_charges'] : 0;
        $this->setDocketCharges($docket_charges);

        // Get Invoice Value from data and set
        $fov = !empty($value['fov_invoice']) ? (int) (($value['fov_invoice'] * $order_amount) / 100) : 0;
        $fov = max($fov, $value['fov_minimum']);
        $this->setFOV($fov);

        // Get FOD Value from data and set
        $fod = !empty($value['fod_per_docket']) ? $value['fod_per_docket'] : 0;
        $this->setFOD($fod);

        // Get RTO Charges from data and set
        // $rto_charges = !empty($value['rto_charges']) ? (int) ($value['rto_charges'] * $weightKg) : 0;
        $rto_charges = 0;
        $this->setRtoCharges($rto_charges);

        // Get GST Percentage from data and set
        $gst_percentage = !empty($value['gst_percentage']) ? $value['gst_percentage'] : 0;
        $this->setGST($gst_percentage);

        // Get ODA Charges from data and set
        $oda_charges = 0;
        $odaPricing = 0;
        if($oda_chargable) {
            $oda_charges = !empty($value['oda_charges_per_kg']) ? (int) ($value['oda_charges_per_kg'] * $weightKg) : 0;
            $oda_charges = max($oda_charges, $value['oda_charges_per_docket']);

            $odaPricing = json_encode(array('oda_charges_per_kg'=>$value['oda_charges_per_kg'],'oda_charges_per_docket' => $value['oda_charges_per_docket']));
        }
        $this->setOdaCharges($oda_charges);

        $this->setOdaPricing($odaPricing);

        $shipping_zip = $order->shipping_zip;

        // Get Green Tax from data and set
        $green_tax = (!empty($value['green_tax_per_kg']) && (substr($shipping_zip, 0, 2) === '11')) ? (int) ($value['green_tax_per_kg'] * $weightKg) : 0;
        if($green_tax)
            $green_tax = max($green_tax, $value['green_tax_per_docket']);
        $this->setGreenTax($green_tax);

        // Get Open Pickup/Delivery Data from data and set
        $open_pickup_delivery = !empty($value['open_pickup_delivery_per_kg']) ? (int) ($value['open_pickup_delivery_per_kg'] * $weightKg) : 0;
        $open_pickup_delivery = max($open_pickup_delivery, $value['open_pickup_delivery_per_docket']);
        $this->setOpenPickupDelivery($open_pickup_delivery);

        // Get Appointment Delivery Data from data and set
        // $appointment_delivery_charges = !empty($value['appointment_delivery_charges_per_kg']) ? (int) ($value['appointment_delivery_charges_per_kg'] * $weightKg) : 0;
        // $appointment_delivery_charges = max($appointment_delivery_charges, $value['appointment_delivery_charges_per_docket']);
       
        $appointment_delivery_charges = $this->CI->config->item('appointment_charges');
        $this->setAppointmentDeliveryCharges($appointment_delivery_charges);

        /*echo "<pre>fuel_surcharge: " . $fuel_surcharge . " => ((" . $value['fuel_surcharge_percentage_on_base_rate'] . "*" . $weight_charges . ") / 100 )";
        echo "<pre>docket_charges: " . $docket_charges . " => (" . $value['docket_charges'] . ")";
        echo "<pre>weight: " . $weight;
        echo "<pre>weight_kg: " . $weightKg;
        echo "<pre>rate_per_kg: " . $rate_per_kg;
        echo "<pre>weight_charges: " . $weight_charges;
        echo "<pre>fov: " . $fov;
        echo "<pre>fod: " . $fod;
        echo "<pre>rto_charges: " . $rto_charges;
        echo "<pre>gst_percentage: " . $gst_percentage;
        echo "<pre>oda_charges: " . $oda_charges;
        echo "<pre>green_tax: " . $green_tax;
        echo "<pre>open_pickup_delivery: " . $open_pickup_delivery;
        echo "<pre>appointment_delivery_charges_per_docket: " . $appointment_delivery_charges;
        echo "<pre>handling_of_shipment: " . $handling_of_shipment;
        die;*/

        return $this;
    }

    function getFuelSurcharge()
    {
        return $this->fuel_surcharge;
    }

    function setFuelSurcharge($value = '0')
    {
        $this->fuel_surcharge = $value;
        return $this;
    }

    function getDocketCharges()
    {
        return $this->docket_charges;
    }

    function setDocketCharges($value = '0')
    {
        $this->docket_charges = $value;
        return $this;
    }

    function getWeight()
    {
        return $this->weight;
    }

    function setWeight($value = '0')
    {
        $this->weight = $value;
        return $this;
    }

    function getWeightCharges()
    {
        return $this->weight_charges;
    }

    function setWeightCharges($value = '0')
    {
        $this->weight_charges = $value;
        return $this;
    }

    function getFOV()
    {
        return $this->fov;
    }

    function setFOV($value = '0')
    {
        $this->fov = $value;
        return $this;
    }

    function getFOD()
    {
        return $this->fod;
    }

    function setFOD($value = '0')
    {
        $this->fod = $value;
        return $this;
    }

    function getRtoCharges()
    {
        return $this->rto_charges;
    }

    function setRtoCharges($value = '0')
    {
        $this->rto_charges = $value;
        return $this;
    }

    function getGST()
    {
        return $this->gst;
    }

    function setGST($value = '0')
    {
        $this->gst = $value;
        return $this;
    }

    function getOdaCharges()
    {
        return $this->oda_charges;
    }

    function setOdaCharges($value = '0')
    {
        $this->oda_charges = $value;
        return $this;
    }

    function getOdaPricing()
    {
        return $this->oda_pricing;
    }

    function setOdaPricing($value = '0')
    {
        $this->oda_pricing = $value;
        return $this;
    }

    function getGreenTax()
    {
        return $this->green_tax;
    }

    function setGreenTax($value = '0')
    {
        $this->green_tax = $value;
        return $this;
    }

    function getOpenPickupDelivery()
    {
        return $this->open_pickup_delivery;
    }

    function setOpenPickupDelivery($value = '0')
    {
        $this->open_pickup_delivery = $value;
        return $this;
    }

    function getAppointmentDeliveryCharges()
    {
        return $this->appointment_delivery_charges;
    }

    function setAppointmentDeliveryCharges($value = '0')
    {
        $this->appointment_delivery_charges = $value;
        return $this;
    }

    function getHandlingOfShipment()
    {
        return $this->handling_of_shipment;
    }

    function setHandlingOfShipment($value = '0')
    {
        $this->handling_of_shipment = $value;
        return $this;
    }

    function getClosestWeight()
    {
        return round($this->closest_weight, 2);

    }
    
    function setBaseDataCalculator($value = [], $courier_id = false, $order_id = false, $rate_per_kg = false)
    {
        
      
        if(is_numeric($order_id)) {
            return $this->setBaseData($value, $courier_id, $order_id, $rate_per_kg);
        }

        $weight1 = $order_id['weight'];
        $weight = 0;
        $weightKg = 0; 
        $handling_of_shipment = 0;
        $total_weight=0;
        $total_weightKg=0;
        $no_boxes=array_sum($order_id['no_of_boxes']);
        $weight = $order_id['weight']/$no_boxes;
       
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($courier_id);

            foreach($order_id['no_of_boxes'] as $key => $vlaue_5){
            
               // $no_of_boxes += $vlaue;
                $length  =$order_id['length'][$key];
                $height  =$order_id['height'][$key];
                $breadth  =$order_id['breadth'][$key];
              

            //$weight_1 = (floor($weight / $courier->weight) >= 1) ? $weight : $courier->weight;
            $additional_services_volume_conversion_cft = !empty($value['additional_services_volume_conversion_cft']) ? $value['additional_services_volume_conversion_cft'] : 6.5; // add ny

            $weight_1 = $weight;
             $volumetric_weight = (($length* $breadth  * $height) * $additional_services_volume_conversion_cft / $courier->volumetric_divisor); 
            
             $weight_1 = max($weight_1, $volumetric_weight);
             
            $weightKg_1 = $weight_1;
            
            if($weightKg_1 > 75) {
                $handling_of_shipment += $weightKg_1 *$vlaue_5 * $value['handling_of_shipment_per_kg_76_to_100'];
            } else if($weightKg_1 > 50) {
                $handling_of_shipment += $weightKg_1  *$vlaue_5* $value['handling_of_shipment_per_kg_50_to_75'];
            }
            $total_weight += $weight_1*$vlaue_5;
            $total_weightKg += $weightKg_1*$vlaue_5;
               
           
         }
            
         
            $this->setHandlingOfShipment($handling_of_shipment);

        $this->CI->load->library('pincode_lib');
       // $oda_chargable = 0; 
        //get pincode oda details by shipping zip
       
       $oda_chargable = $this->CI->pincode_lib->checkShippingZipOdaChargable($order_id['destination'], $courier_id);
 
        $min_weight_per_shipment = !empty($value['min_weight_per_shipment']) ? $value['min_weight_per_shipment'] : 10;

        $weightKg = max($total_weightKg, $min_weight_per_shipment);

        $this->setWeight($total_weight);

        $weight_charges = ($weightKg * $rate_per_kg);

        // Get Weight in KG * Rate and set
        $this->setWeightCharges($weight_charges);

        // Get Fuel Surcharges from data and set
        $fuel_surcharge = !empty($value['fuel_surcharge_percentage_on_base_rate']) ? (int) (($value['fuel_surcharge_percentage_on_base_rate'] * $weight_charges) / 100) : 0;
        $this->setFuelSurcharge($fuel_surcharge);

        // Get Docket Charges from data and set
        $docket_charges = !empty($value['docket_charges']) ? $value['docket_charges'] : 0;
        $this->setDocketCharges($docket_charges);

        // Get Invoice Value from data and set
        $fov = !empty($value['fov_invoice']) ? (int) (($value['fov_invoice'] ) / 100) : 0;
        $fov = max($fov, $value['fov_minimum']);
        $this->setFOV($fov);

        // Get FOD Value from data and set
        $fod = !empty($value['fod_per_docket']) ? $value['fod_per_docket'] : 0;
        $this->setFOD($fod);

        // Get RTO Charges from data and set
        // $rto_charges = !empty($value['rto_charges']) ? (int) ($value['rto_charges'] * $weightKg) : 0;
        $rto_charges = 0;
        $this->setRtoCharges($rto_charges);

        // Get GST Percentage from data and set
        $gst_percentage = !empty($value['gst_percentage']) ? $value['gst_percentage'] : 0;
        $this->setGST($gst_percentage);

        // Get ODA Charges from data and set
        $oda_charges = 0;
        $odaPricing  = 0;
        if($oda_chargable) {
            $oda_charges = !empty($value['oda_charges_per_kg']) ? (int) ($value['oda_charges_per_kg'] * $weightKg) : 0;
            $oda_charges = max($oda_charges, $value['oda_charges_per_docket']);
           
            $odaPricing = json_encode(array('oda_charges_per_kg'=>$value['oda_charges_per_kg'],'oda_charges_per_docket' => $value['oda_charges_per_docket']));
        }
        $this->setOdaCharges($oda_charges);
        $this->setOdaPricing($odaPricing);

        $shipping_zip = $order_id['destination'];

        // Get Green Tax from data and set
        $green_tax = (!empty($value['green_tax_per_kg']) && (substr($shipping_zip, 0, 2) === '11')) ? (int) ($value['green_tax_per_kg'] * $weightKg) : 0;
        if($green_tax)
            $green_tax = max($green_tax, $value['green_tax_per_docket']);
        $this->setGreenTax($green_tax);

        // Get Open Pickup/Delivery Data from data and set
        $open_pickup_delivery = !empty($value['open_pickup_delivery_per_kg']) ? (int) ($value['open_pickup_delivery_per_kg'] * $weightKg) : 0;
        $open_pickup_delivery = max($open_pickup_delivery, $value['open_pickup_delivery_per_docket']);
        $this->setOpenPickupDelivery($open_pickup_delivery);

        // Get Appointment Delivery Data from data and set
        // $appointment_delivery_charges = !empty($value['appointment_delivery_charges_per_kg']) ? (int) ($value['appointment_delivery_charges_per_kg'] * $weightKg) : 0;
        // $appointment_delivery_charges = max($appointment_delivery_charges, $value['appointment_delivery_charges_per_docket']);
       
        $appointment_delivery_charges = $this->CI->config->item('appointment_charges');
        $this->setAppointmentDeliveryCharges($appointment_delivery_charges);

        return $this;
    }

 
}
