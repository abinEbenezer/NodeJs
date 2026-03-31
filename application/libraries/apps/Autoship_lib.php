<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Autoship_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('apps/autoship_model');
        add_filter('order_ship.available_couriers', $this, '_checkAutoShip', 1);
        add_filter('order_ship.courier_filter', $this, '_getAutoShipCourier', 1);
    }

    function _checkAutoShip($couriers = array(), $user_id = false) {
        if (!$user_id)
            return $couriers;


        //check if user has auto ship rules
        $user_rule = $this->getUserRule($user_id);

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

    function _getAutoShipCourier($courier_id = false, $order = false, $warehouse = false) {
        if (empty($order) || empty($warehouse))
            return $courier_id;

        if ($courier_id != 'autoship')
            return $courier_id;

        //check if user has auto ship rules
        $user_rule = $this->getUserRule($order->user_id);

        if (empty($user_rule))
            return $courier_id;

        $this->CI->load->library('pricing_lib');
        $pricing = new Pricing_lib();
        $pricing->setOrigin($warehouse->zip);
        $pricing->setDestination($order->shipping_zip);
        $zone = $pricing->calculateZone();

        if (empty($zone))
            return $courier_id;

        if ($user_rule->priority_type == 'custom') {
            $col = $zone . '_mode';

            if (empty($user_rule->{$col})) {
                return $courier_id;
            }

            switch ($user_rule->{$col}) {
                case 'cheapest_air':
                    $user_rule->cheapest_mode = 'air';
                    break;
                case 'cheapest_surface':
                    $user_rule->cheapest_mode = 'surface';
                    break;
                case 'cheapest_any':
                    $user_rule->cheapest_mode = 'any';
                    break;
                default:
                    return $user_rule->{$col};
            }
        }

        //need to send via cheapest courier
        $this->CI->load->library('courier_lib');
        $user_couriers = $this->CI->courier_lib->userAvailableCouriers($order->user_id);
        if (empty($user_couriers))
            return $courier_id;

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);

        $this->CI->load->library('pincode_lib');

        foreach ($user_couriers as $u_key => $user_courier) {
            if ($user_rule->cheapest_mode == 'any' || $user_courier->courier_type == $user_rule->cheapest_mode) {

                if ($this->CI->pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, $user_courier->id, $order->order_payment_type)) {
                    $pricing = new Pricing_lib();
                    $pricing->setPlan($user->pricing_plan);
                    $pricing->setCourier($user_courier->id);
                    $pricing->setOrigin($warehouse->zip);
                    $pricing->setDestination($order->shipping_zip);
                    $pricing->setType($order->order_payment_type);
                    $pricing->setAmount($order->order_amount);
                    $pricing->setWeight($order->package_weight);
                    $pricing->setLength($order->package_length);
                    $pricing->setBreadth($order->package_breadth);
                    $pricing->setHeight($order->package_height);

                    $shipping_cost = $pricing->calculateCost();
                    if (empty($shipping_cost))
                        unset($user_couriers[$u_key]);
                    else
                        $user_courier->charges = $shipping_cost['total'];
                }else {
                    unset($user_couriers[$u_key]);
                }
            } else {
                unset($user_couriers[$u_key]);
            }
        }

        if (empty($user_couriers))
            return $courier_id;

        array_multisort(array_column($user_couriers, 'charges'), SORT_ASC, $user_couriers);

        return $user_couriers[0]->id;
    }

    function __call($method, $arguments) {
        if (!method_exists($this->CI->autoship_model, $method)) {
            throw new Exception('Undefined method autoship_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->autoship_model, $method], $arguments);
    }

    function appEnabled($user_id = false) {
        if (!$user_id)
            return false;

        $user_rules = $this->getUserRule($user_id);

        if (empty($user_rules))
            return FALSE;

        return true;
    }

}
