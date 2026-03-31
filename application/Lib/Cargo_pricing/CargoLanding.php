<?php

namespace App\Lib\Cargo_pricing;

use App\Lib\Cargo_pricing\CargoPrice;

class CargoLanding extends CargoPrice
{
    protected $courier;
    protected $order_id;
    protected $order_product_id;
    protected $rate_per_kg;
    protected $mode = 'fwd';
    protected $plan_id;
    protected $rsc;

    function __construct($courier_id = false, $order_id, $order_product_id = false, $rate_per_kg, $mode = 'fwd', $plan_id = false, $rsc = false)
    {
        parent::__construct();
        $this->courier = $courier_id;
        $this->order_id = $order_id;
        $this->order_product_id = $order_product_id;
        $this->rate_per_kg = $rate_per_kg;
        $this->mode = $mode;
        $this->plan_id = $plan_id;
        $this->rsc = $rsc;
        $this->loadPricing();
    }

    function loadPricing()
    {
       
        $this->CI->load->library('cargo_plans_lib');
        $landing = $this->CI->cargo_plans_lib->getLandingByCourierAndType($this->plan_id, $this->mode);


        $plan_price_list = array();

        if (!empty($landing)) {
            foreach ($landing as $lp) {
                $plan_price_list[$lp->field_name] = (!empty($lp->field_value)) ? $lp->field_value : 0;
            }
        }

        if (empty($plan_price_list))
            return false;

        
        $this->setBaseData($plan_price_list, $this->courier, $this->order_id, $this->order_product_id, $this->rate_per_kg, $this->rsc);
    }
}
