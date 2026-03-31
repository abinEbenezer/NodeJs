<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Common_types_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->library('Customer_lib');
        $this->CI->load->library('child_plans_lib');
        $this->CI->load->library('user_lib');
        $this->CI->load->library('franchise_plans_lib');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->user_lib, $method)) {
            throw new Exception('Undefined method cargo_plans_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->user_lib, $method], $arguments);
    }


   public function common_types_data($user_id = false, $order = array()){

            if(!$order)
                return false;


            $type = array();
            $data = array();
         
            if(!empty($order->customer_id)){
                
                $data['customer'] = $this->CI->customer_lib->getByID($order->customer_id);
                if(!empty($data['customer']->child_pricing_plan_id)){
                    $p_id=$data['customer']->child_pricing_plan_id;
                    $franchiseTariffTypes = $this->CI->child_plans_lib->getTariffTypeByPlanId($p_id);
                   
                    foreach($franchiseTariffTypes as $key =>$franchiseTariffType){

                        $type[$franchiseTariffType->type] = $franchiseTariffType->type;
                    }
                }else{

                    $user = $this->CI->user_lib->getByID($user_id);
                    $plan_name=$user->franchise_pricing_plan;

                    $plan_details = $this->CI->franchise_plans_lib->getfranchisePlans($plan_name);
                    $p_id = $plan_details[0]->id;
                    
                    $franchiseTariffTypes = $this->CI->franchise_plans_lib->getTariffTypeByPlanId($p_id);
                   
                    foreach($franchiseTariffTypes as $key =>$franchiseTariffType){

                        $type[$franchiseTariffType->type] = $franchiseTariffType->type;
                    }
                }


            }else{
                
                $user = $this->CI->user_lib->getByID($user_id);

                $plan_name=$user->franchise_pricing_plan;

                $plan_details = $this->CI->franchise_plans_lib->getfranchisePlans($plan_name);
                $p_id = $plan_details[0]->id;
                
                $franchiseTariffTypes = $this->CI->franchise_plans_lib->getTariffTypeByPlanId($p_id);
               
                foreach($franchiseTariffTypes as $key =>$franchiseTariffType){

                    $type[$franchiseTariffType->type] = $franchiseTariffType->type;
                }

            }
            $data['type'] = $type;
            return $data;             
    }
   
}