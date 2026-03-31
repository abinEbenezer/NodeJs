<?php

namespace App\Lib\Pricing;

use App\Lib\Pricing\Price;

class FranchiseePlanPrice extends Price
{
    protected $plan;
    protected $plan_id;
    protected $courier;
    protected $courier_type;
    protected $mode = 'fwd';
    protected $weight = '500';
    protected $courier_data;
    protected $closest_weight;
    protected $setTariff_type;
    protected $tariff_type;

    function __construct($plan_id, $courier_id, $weight = '500', $mode = 'fwd',$setTariff_type=false)
    {
        parent::__construct();
        $this->plan_id = $plan_id;
        $this->courier = $courier_id;
        $this->mode = $mode;
        $this->weight = $weight;
        $this->setTariff_type = $setTariff_type;
        if($this->setTariff_type=='drop-off')
        {
            $this->tariff_type='drop-off';  
        }
        else
        {
            $this->tariff_type='pickup';   
        }

        $this->setPlan();
        $this->setCourierData();
        $this->getPlanPrice();
    }

    private function setPlan()
    {
        if (!$this->plan_id)
            return false;

        $this->CI->load->library('plans_lib');
        $plan = $this->CI->plans_lib->getByID($this->plan_id);

        if (empty($plan))
            return false;

        $this->plan = $plan;
    }

    private function setCourierData()
    {
        if (!$this->courier)
            return false;

        $this->CI->load->library('courier_lib');
        $courier_data = $this->CI->courier_lib->getByID($this->courier);
        //pr($courier_data,1);

        if (empty($courier_data))
            return false;

        $this->courier_type = $courier_data->courier_type;
        $this->courier_data = $courier_data;
    }

    function getPlanPriceNew()
    {

        $this->CI->load->config('pricing');
        $cargo_pricing_plans = $this->CI->config->item('cargo_pricing_plans');

        if (empty($cargo_pricing_plans[$this->courier]))
            return false;

        $cargo_pricing_plans = $cargo_pricing_plans[$this->courier];

        $keys = array_keys($cargo_pricing_plans);

        sort($keys, SORT_NATURAL | SORT_FLAG_CASE);

        $this->closest_weight = $this->weight;

        $slab_weight = ($this->weight >= '1000') ? '1000' : '500';

        $kg_weight = (int) ($this->weight / $slab_weight);
        $gm_weight = $this->weight % $slab_weight;

        $abs_weight = $slab_weight * $kg_weight;

        $nearest_weight = $this->getClosest($abs_weight, $keys);

        if(empty($cargo_pricing_plans[$nearest_weight]))
            return false;

        $cargo_pricing_plans = $cargo_pricing_plans[$nearest_weight];

        $min_cod = !empty($cargo_pricing_plans['min_cod']) ? $cargo_pricing_plans['min_cod'] : '0';
        $cod_charges = !empty($cargo_pricing_plans['cod_charges']) ? $cargo_pricing_plans['cod_charges'] : '0';

        $price_zone1 = str_replace(',', '', $cargo_pricing_plans['z1']);
        $price_zone2 = str_replace(',', '', $cargo_pricing_plans['z2']);
        $price_zone3 = str_replace(',', '', $cargo_pricing_plans['z3']);
        $price_zone4 = str_replace(',', '', $cargo_pricing_plans['z4']);
        $price_zone5 = str_replace(',', '', $cargo_pricing_plans['z5']);
        $price_zone6 = str_replace(',', '', $cargo_pricing_plans['z6']);

        if($gm_weight && !empty($cargo_pricing_plans['addwgt'])) {
            $add_price_zone1 = $cargo_pricing_plans['addwgt'][$slab_weight]['z1_addwgt'];
            $add_price_zone2 = $cargo_pricing_plans['addwgt'][$slab_weight]['z2_addwgt'];
            $add_price_zone3 = $cargo_pricing_plans['addwgt'][$slab_weight]['z3_addwgt'];
            $add_price_zone4 = $cargo_pricing_plans['addwgt'][$slab_weight]['z4_addwgt'];
            $add_price_zone5 = $cargo_pricing_plans['addwgt'][$slab_weight]['z5_addwgt'];
            $add_price_zone6 = $cargo_pricing_plans['addwgt'][$slab_weight]['z6_addwgt'];

            if($slab_weight >= '1000') {
                $add_price_zone1 = round(($add_price_zone1 * $gm_weight) / 1000, 2);
                $add_price_zone2 = round(($add_price_zone2 * $gm_weight) / 1000, 2);
                $add_price_zone3 = round(($add_price_zone3 * $gm_weight) / 1000, 2);
                $add_price_zone4 = round(($add_price_zone4 * $gm_weight) / 1000, 2);
                $add_price_zone5 = round(($add_price_zone5 * $gm_weight) / 1000, 2);
                $add_price_zone6 = round(($add_price_zone6 * $gm_weight) / 1000, 2);
            }

            $price_zone1 += $add_price_zone1;
            $price_zone2 += $add_price_zone2;
            $price_zone3 += $add_price_zone3;
            $price_zone4 += $add_price_zone4;
            $price_zone5 += $add_price_zone5;
            $price_zone6 += $add_price_zone6;
        }

        $this->setZone1Price($price_zone1);
        $this->setZone2Price($price_zone2);
        $this->setZone3Price($price_zone3);
        $this->setZone4Price($price_zone4);
        $this->setZone5Price($price_zone5);
        $this->setZone6Price($price_zone6);
        $this->setMinCod($min_cod);
        $this->setCodPercent($cod_charges);
    }

    function getPlanPrice_bin()
    {

        if (empty($this->courier_type))
            return false;

        $this->CI->load->config('pricing');
        $cargo_pricing_plans = $this->CI->config->item('cargo_pricing_plans');

        if (empty($cargo_pricing_plans[$this->courier_type]))
            return false;

        $cargo_pricing_plans = $cargo_pricing_plans[$this->courier_type];

        $keys = array_keys($cargo_pricing_plans);

        sort($keys, SORT_NATURAL | SORT_FLAG_CASE);

        $nearest_weight = $this->getClosest($this->weight, $keys);

        $this->closest_weight = $nearest_weight;

        if(empty($cargo_pricing_plans[$nearest_weight]))
            return false;

        $cargo_pricing_plans = $cargo_pricing_plans[$nearest_weight];

        $min_cod = !empty($cargo_pricing_plans['min_cod']) ? $cargo_pricing_plans['min_cod'] : '0';
        $cod_charges = !empty($cargo_pricing_plans['cod_charges']) ? $cargo_pricing_plans['cod_charges'] : '0';

        if(($this->mode == 'weight') && !empty($cargo_pricing_plans['addwgt'])) {
            $additional_weight = ($this->weight > '500') ? '1000' : '500';
            $price_zone1 = $cargo_pricing_plans['addwgt'][$additional_weight]['z1_addwgt'];
            $price_zone2 = $cargo_pricing_plans['addwgt'][$additional_weight]['z2_addwgt'];
            $price_zone3 = $cargo_pricing_plans['addwgt'][$additional_weight]['z3_addwgt'];
            $price_zone4 = $cargo_pricing_plans['addwgt'][$additional_weight]['z4_addwgt'];
            $price_zone5 = $cargo_pricing_plans['addwgt'][$additional_weight]['z5_addwgt'];
            $price_zone6 = $cargo_pricing_plans['addwgt'][$additional_weight]['z6_addwgt'];
        } else {
            $price_zone1 = $cargo_pricing_plans['z1'];
            $price_zone2 = $cargo_pricing_plans['z2'];
            $price_zone3 = $cargo_pricing_plans['z3'];
            $price_zone4 = $cargo_pricing_plans['z4'];
            $price_zone5 = $cargo_pricing_plans['z5'];
            $price_zone6 = $cargo_pricing_plans['z6'];
        }

        $price_zone1 = str_replace(',', '', $price_zone1);
        $price_zone2 = str_replace(',', '', $price_zone2);
        $price_zone3 = str_replace(',', '', $price_zone3);
        $price_zone4 = str_replace(',', '', $price_zone4);
        $price_zone5 = str_replace(',', '', $price_zone5);
        $price_zone6 = str_replace(',', '', $price_zone6);

        $this->setZone1Price($price_zone1);
        $this->setZone2Price($price_zone2);
        $this->setZone3Price($price_zone3);
        $this->setZone4Price($price_zone4);
        $this->setZone5Price($price_zone5);
        $this->setZone6Price($price_zone6);
        $this->setMinCod($min_cod);
        $this->setCodPercent($cod_charges);
    }

    function getPlanPrice()
    {
        if (empty($this->courier_type))
            return false;

        $this->CI->load->library('plans_lib');

        // $this->CI->load->config('pricing');
        // $cargo_pricing_plans = $this->CI->config->item('cargo_pricing_plans');

        // if (empty($cargo_pricing_plans[$this->courier_type]))
        //     return false;

        // $cargo_pricing_plans = $cargo_pricing_plans[$this->courier_type];

        $franchiseTariffWeights = $this->CI->plans_lib->getFranchiseTariffWeight($this->plan_id,$this->courier_type,$this->tariff_type);

        $keys = array();
        foreach($franchiseTariffWeights as $franchiseTariffWeight){

            $keys[] = $franchiseTariffWeight->weight;

        }
        // $keys = array_keys($cargo_pricing_plans);

        sort($keys, SORT_NATURAL | SORT_FLAG_CASE);

        $nearest_weight = $this->getClosest($this->weight, $keys);
        // pr($nearest_weight,1);
        $this->closest_weight = $nearest_weight;

        $franchiseTarrifNearestWeight = $this->CI->plans_lib->franchiseTarrifNearestWeight($this->plan_id,$this->courier_type, $this->closest_weight,$this->tariff_type);
        // pr($franchiseTarrifNearestWeight->z1,1);

        if(empty($franchiseTarrifNearestWeight))
            return false;

        // $cargo_pricing_plans = $cargo_pricing_plans[$nearest_weight];

        $min_cod = !empty($franchiseTarrifNearestWeight->min_cod) ? $franchiseTarrifNearestWeight->min_cod : '0';
        $cod_charges = !empty($franchiseTarrifNearestWeight->cod_charges) ? $franchiseTarrifNearestWeight->cod_charges : '0';

        // if(($this->mode == 'weight') && !empty($cargo_pricing_plans['addwgt'])) {
        //     $additional_weight = ($this->weight > '500') ? '1000' : '500';
        //     $price_zone1 = $cargo_pricing_plans['addwgt'][$additional_weight]['z1_addwgt'];
        //     $price_zone2 = $cargo_pricing_plans['addwgt'][$additional_weight]['z2_addwgt'];
        //     $price_zone3 = $cargo_pricing_plans['addwgt'][$additional_weight]['z3_addwgt'];
        //     $price_zone4 = $cargo_pricing_plans['addwgt'][$additional_weight]['z4_addwgt'];
        //     $price_zone5 = $cargo_pricing_plans['addwgt'][$additional_weight]['z5_addwgt'];
        //     $price_zone6 = $cargo_pricing_plans['addwgt'][$additional_weight]['z6_addwgt'];
        // } else {
            // $price_zone1 = $cargo_pricing_plans['z1'];
            // $price_zone2 = $cargo_pricing_plans['z2'];
            // $price_zone3 = $cargo_pricing_plans['z3'];
            // $price_zone4 = $cargo_pricing_plans['z4'];
            // $price_zone5 = $cargo_pricing_plans['z5'];
            // $price_zone6 = $cargo_pricing_plans['z6'];
        // }

        // $price_zone1 = str_replace(',', '', $price_zone1);
        // $price_zone2 = str_replace(',', '', $price_zone2);
        // $price_zone3 = str_replace(',', '', $price_zone3);
        // $price_zone4 = str_replace(',', '', $price_zone4);
        // $price_zone5 = str_replace(',', '', $price_zone5);
        // $price_zone6 = str_replace(',', '', $price_zone6);

        $price_zone1 = $franchiseTarrifNearestWeight->z1;
        $price_zone2 = $franchiseTarrifNearestWeight->z2;
        $price_zone3 = $franchiseTarrifNearestWeight->z3;
        $price_zone4 = $franchiseTarrifNearestWeight->z4;
        $price_zone5 = $franchiseTarrifNearestWeight->z5;
        $price_zone6 = $franchiseTarrifNearestWeight->z6;

        $this->setZone1Price($price_zone1);
        $this->setZone2Price($price_zone2);
        $this->setZone3Price($price_zone3);
        $this->setZone4Price($price_zone4);
        $this->setZone5Price($price_zone5);
        $this->setZone6Price($price_zone6);
        $this->setMinCod($min_cod);
        $this->setCodPercent($cod_charges);
    }

    function getClosest($search, $arr) {
        $closest = null;
        foreach ($arr as $item) {
            if ($closest === null && (($item - $search) >= 0)) {
                $closest = $item;
            }
        }

        return $closest;
    }

    function getZone1Margin()
    {
        return $this->zone1_price;
    }

    function getZone2Margin()
    {
        return $this->zone2_price;
    }

    function getZone3Margin()
    {
        return $this->zone3_price;
    }

    function getZone4Margin()
    {
        return $this->zone4_price;
    }

    function getZone5Margin()
    {
        return $this->zone5_price;
    }
    function getZone6Margin()
    {
        return $this->zone6_price;
    }

    function getCodMargin()
    {
        return $this->min_cod;
    }

    function getCodPercentMargin()
    {
        return $this->cod_percent;
    }

    function getZone1Price()
    {
        return round($this->zone1_price, 2);
    }

    function getZone2Price()
    {
        return round($this->zone2_price, 2);
    }

    function getZone3Price()
    {
        return round($this->zone3_price, 2);
    }

    function getZone4Price()
    {
        return round($this->zone4_price, 2);
    }

    function getZone5Price()
    {
        return round($this->zone5_price, 2);
    }
    function getZone6Price()
    {
        return round($this->zone6_price, 2);
    }

    function getMinCod()
    {
        return round($this->min_cod, 2);
    }

    function getCodPercent()
    {
        return round($this->cod_percent, 2);
    }

    function getClosestWeight()
    {
        return round($this->closest_weight, 2);
    }
}
