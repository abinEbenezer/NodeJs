<?php

namespace App\Lib\Cargo_pricing;

use App\Lib\Cargo_pricing\CargoPrice;
use App\Lib\Cargo_pricing\CargoLanding;

class CargoPlanPrice extends CargoPrice
{
    protected $plan;
    protected $plan_id;
    protected $courier;
    protected $order_id;
    protected $order_product_id;
    protected $rate_per_kg;
    protected $base;
    protected $mode = 'fwd';
    protected $rsc;

    function __construct($plan_id, $courier_id = false, $order_id, $order_product_id = false, $rate_per_kg, $mode = 'fwd' , $rsc = false)
    {
        parent::__construct();
        $this->plan_id = $plan_id;
        $this->courier = $courier_id;
        $this->order_id = $order_id;
        $this->order_product_id = $order_product_id;
        $this->rate_per_kg = $rate_per_kg;
        $this->mode = $mode;
        $this->rsc = $rsc;
        
        $this->base = new CargoLanding($courier_id, $order_id, $order_product_id, $rate_per_kg, $mode, $plan_id,$rsc);

        $this->setPlan();
        $this->getPlanPrice();
    }

    private function setPlan()
    {
        if (!$this->plan_id)
            return false;

        $this->CI->load->library('cargo_plans_lib');
        $plan = $this->CI->cargo_plans_lib->getByID($this->plan_id);

        if (empty($plan))
            return false;

        $this->plan = $plan;
    }

    function getPlanPrice()
    {
        
        if (!$this->plan_id)
            return false;

        $this->CI->load->library('cargo_plans_lib');
        $price = $this->CI->cargo_plans_lib->getPlanDetailsByCourierAndType($this->plan_id, $this->courier, $this->mode);

        if (empty($price))
            return false;

        $plan_price_list = array();

        if (!empty($price)) {
            foreach ($price as $lp) {
                $plan_price_list[$lp->field_name] = (!empty($lp->field_value)) ? $lp->field_value : 0;
            }
        }

        if (empty($plan_price_list))
            return false;

        $this->setBaseData($plan_price_list, $this->courier, $this->order_id, $this->order_product_id, $this->rate_per_kg, $this->rsc);
    }
}