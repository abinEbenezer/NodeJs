<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Allocation_lib extends MY_lib
{
    protected $user_id = false;
    protected $user_data = false;
    protected $product_name = false;
    protected $product_sku = false;
    protected $payment_mode = false;
    protected $order_amount = 0;
    protected $pickup_pincode = false;
    protected $delivery_pincode = false;
    protected $zone = false;
    protected $weight = 0;
    protected $user_filters = false;
    protected $length = 10;
    protected $height = 10;
    protected $breadth = 10;
    protected $is_api_order = false;

    protected $skip_courier = array();

    //protected $courier_pricing = false;

    protected $order_type = false;


    public function __construct($is_api_order = false)
    {
        parent::__construct();
        $this->CI->load->library('user_lib');
        $this->CI->load->library('pincode_lib');
        $this->CI->load->library('pricing_lib');
        $this->CI->load->library('courier_lib');
        $this->CI->load->library('franchise_pincode_lib');

        $this->CI->load->model('allocation_model');
        $this->is_api_order = $is_api_order;

        add_filter('order_ship.available_couriers', $this, '_checkAutoShip', 1);
        add_filter('order_ship.courier_filter', $this, '_getAutoShipCourier', 1);
    }

    function _checkAutoShip($couriers = array(), $user_id = false)
    {

        if (!$user_id)
            return $couriers;

        //check if user has auto ship rules
        $user_rule = $this->getUserfilters($user_id, true);

        if (empty($user_rule))
            return $couriers;

        $autoship = (object) array(
            'id' => 'autoship',
            'courier_id' => 'autoship',
            'name' => "<i class='mdi mdi-flash'></i> Autoship"
        );

        array_unshift($couriers, $autoship);

        return $couriers;
    }

    function _getAutoShipCourier($courier_id = false, $order = false, $warehouse = false, $is_api_order = false)
    {
        if (empty($order) || empty($warehouse))
            return $courier_id;

        if ($courier_id != 'autoship')
            return $courier_id;

        $allocation = new Allocation_lib($is_api_order);

        $allocation->setUserID($order->user_id);
        $allocation->setOrderType($order->order_type);
        $allocation->setProductName($order->order_products_grouped);
        $allocation->setProductSKU($order->order_sku_grouped);

        $allocation->setPaymentMode($order->order_payment_type);
        $allocation->setOrderAmount($order->order_amount);

        $allocation->setPickupPincode($warehouse->zip);
        $allocation->setDeliveryPincode($order->shipping_zip);

        $allocation->setWeight($order->package_weight);
        $allocation->setLength($order->package_length);
        $allocation->setBreadth($order->package_breadth);
        $allocation->setHeight($order->package_height);

        return $allocation->getRuleBasedCourier();
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->allocation_model, $method)) {
            throw new Exception('Undefined method allocation_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->allocation_model, $method], $arguments);
    }

    function setUserID($value = false)
    {
        if (!$value)
            return false;

        $this->user_id = $value;

        $this->user_filters = $this->getUserfilters($this->user_id, true);


        $this->user_data = $this->CI->user_lib->getByID($this->user_id);
    }

    function setProductName($value = false)
    {
        $this->product_name = strtolower($value);
    }

    function setProductSKU($value = false)
    {
        $this->product_sku = strtolower($value);
    }

    function setPaymentMode($value = false)
    {
        $this->payment_mode = strtolower($value);
    }

    function setOrderType($value = false)
    {
        $this->order_type = strtolower($value);
    }

    function setOrderAmount($value = false)
    {
        $this->order_amount = $value;
    }

    function setPickupPincode($value = false)
    {
        $this->pickup_pincode = $value;
    }

    function setDeliveryPincode($value = false)
    {
        $this->delivery_pincode = $value;
    }

    function getZone()
    {
        $pricing = new Pricing_lib();

        $pricing->setOrigin($this->pickup_pincode);
        $pricing->setDestination($this->delivery_pincode);

        $this->zone = $pricing->calculateZone();
        return $this->zone;
    }

    function setWeight($value = false)
    {
        if (!$value)
            return false;
        $this->weight = $value;
    }
    function setLength($value = false)
    {
        if (!$value)
            return false;

        $this->length = $value;
    }
    function setBreadth($value = false)
    {
        if (!$value)
            return false;

        $this->breadth = $value;
    }
    function setHeight($value = false)
    {
        if (!$value)
            return false;

        $this->height = $value;
    }

    function setSkipCourier(int $courier_id)
    {
        $this->skip_courier[] = $courier_id;
    }
    function getRuleBasedCourier()
    {
        $rule = $this->getMathchingRule();
       
        if (!$rule)
            return false;



        return $this->getCourierForRule($rule);
    }

    function getMathchingRule()
    {
        if (empty($this->user_filters))
            return false;

        foreach ($this->user_filters as $filter) {
            if ($this->checkIfRuleMatch($filter)) {

                return $filter;
            }
        }
    }

    function getCourierForRule(object $rule)
    { 
      
        $user_couriers = $this->CI->courier_lib->userAvailableCouriers($this->user_id);
        
        if (!$user_couriers)
            return false;


        if (empty($rule->courier_priority_5)) {
            $rule->courier_priority_5 = '5';
            $rule->courier_priority_6 = '15';
            $rule->courier_priority_7 = '1';
            $rule->courier_priority_8 = '3';
            $rule->courier_priority_9 = '4';
            $rule->courier_priority_10 = '8';
            $rule->courier_priority_11 = '18';
            $rule->courier_priority_12 = '16';
        }




        for ($i = 1; $i <= 12; $i++) {
            $courier_priority = 'courier_priority_' . $i;
            $courier_id = (!empty($rule->{$courier_priority})) ? $rule->{$courier_priority} : false;

            if (empty($courier_id))
                continue;

            if (in_array($courier_id, $this->skip_courier) || !isset($user_couriers[$courier_id]))
                continue;



            //check if courier is servicable
            if (!$this->checkIfServicable($courier_id))
                continue;


            return $courier_id;
        }
    }

    function checkIfRuleMatch(object $rule)
    {
        if (!$rule)
            return false;

        if (empty($rule->conditions))
            return false;

        $matches = array();

        foreach ($rule->conditions as $condition) {
            $matches[] = $this->checkIfConditionMatch($condition);
        }

        if ($rule->filter_type == 'or') {
            foreach ($matches as $match) {
                if ($match)
                    return true;
            }
            return false;
        }

        if ($rule->filter_type == 'and') {
            foreach ($matches as $match) {
                if (!$match)
                    return false;
            }
            return true;
        }
    }

    function checkIfConditionMatch(object $condition)
    {
        if (!$condition)
            return false;

        $fields = array(
            'payment_type' => $this->payment_mode,
            'order_amount' => $this->order_amount,
            'pickup_pincode' => $this->pickup_pincode,
            'delivery_pincode' => $this->delivery_pincode,
            'zone' => $this->getZone(),
            'weight' => $this->weight,
            'product_name' => $this->product_name,
            'product_sku' => $this->product_sku,
        );

        if (!isset($fields[$condition->field]))
            return false;

        $field_value = strtolower($fields[$condition->field]);

        if (empty($field_value))
            return false;

        $comparison = $condition->condition;


        $comparison_value = strtolower($condition->value);

        switch ($comparison) {
            case 'is':
                if ($field_value == $comparison_value)
                    return true;
                break;
            case 'is_not':
                if ($field_value != $comparison_value)
                    return true;
                break;
            case 'is_not':
                if ($field_value != $comparison_value)
                    return true;
                break;
            case 'greater_than':
                if ($field_value > $comparison_value)
                    return true;
                break;
            case 'less_than':
                if ($field_value < $comparison_value)
                    return true;
                break;
            case 'starts_with':
                if (substr($field_value, 0, strlen($comparison_value)) === $comparison_value)
                    return true;
                break;
            case 'contain':
                if (strpos($field_value, $comparison_value) !== false)
                    return true;
                break;
            case 'any_of':
                $comparison_value = array_map('trim', explode(',', $comparison_value));
                if (in_array($field_value, $comparison_value))
                    return true;
                break;
            default:
                return false;
        }

        return false;
    }

    function getUserfilters($user_id = false, $active = false)
    {
        if (!$user_id)
            return false;

        $filters = $this->CI->allocation_model->getUserfilters($user_id, $active);
        if (!empty($filters))
            foreach ($filters as $fil) {
                $fil->conditions = $this->decodeConditions($fil->conditions);
            }
        elseif ($this->is_api_order) {
            //set default rules set inside config.
            $this->CI->load->config('allocation');
            $filters = $this->CI->config->item('default_allocation_rules');
            $filters = json_decode(json_encode($filters));
        }

        return $filters;
    }

    function getByID($id = false)
    {
        if (!$id)
            return false;

        $filter = $this->CI->allocation_model->getByID($id);
        if (!empty($filter))
            $filter->conditions = $this->decodeConditions($filter->conditions);

        return $filter;
    }

    function decodeConditions($conditions = false)
    {
        if (!$conditions)
            return false;

        return json_decode(base64_decode($conditions));
    }

    function checkIfServicable(int $courier_id)
    {
       
        $pincode_lib = new Pincode_lib();
        $franchise_pincode_lib = new Franchise_pincode_lib();
        if ($this->payment_mode == 'reverse') {
            //pincodes will reverse for reverse pickup

            //check if pickup available
            if (!$pincode_lib->checkReversePickupServiceByCourier($this->delivery_pincode, $courier_id))
                return false;

            //check if delivery available
            if (!$pincode_lib->checkReversePincodeServiceByCourier($this->pickup_pincode, $courier_id))
                return false;
        }

        //  echo "--testt--".$this->payment_mode; die;
        if (!$franchise_pincode_lib->getPickupService($this->pickup_pincode, strtolower($this->order_type)))
            return false;

            
        if (!$franchise_pincode_lib->getPincodeService($this->user_id, $this->delivery_pincode, $this->payment_mode, strtolower($this->order_type)))
            return false;

        return true;
    }
}
