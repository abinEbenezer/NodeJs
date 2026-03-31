<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Serviceabilityandprice extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');
        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    function index_get()
    {
        $this->load->library('jwt_lib');
        $api_data = $this->jwt_lib->validateAPI();
        $return = array();
        $this->load->library('courier_lib');
        if($api_data->is_franchise == 'no')
        $results = $this->serviceability_post();
        else
        $results = $this->calculate_pricing_post();
        if (!empty($results)) {
            foreach ($results as $result) {
                $return[] = array(
                    'id' => $result->id,
                    'name' => $result->name
                );
            }
        }

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }

    // Ecom Pincode Servicebility Only
    function serviceability_post()
    {
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $config = array(
            array(
                'field' => 'origin',
                'label' => 'Origin',
                'rules' => 'trim|required|integer|exact_length[6]',
            ),
            array(
                'field' => 'destination',
                'label' => 'Destination',
                'rules' => 'trim|required|integer|exact_length[6]',
            ),
            array(
                'field' => 'payment_type',
                'label' => 'Payment Type',
                'rules' => 'trim|required|in_list[cod,prepaid]',
            ),
            array(
                'field' => 'weight',
                'label' => 'Package Weight',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'length',
                'label' => 'Package Length',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'breadth',
                'label' => 'Package Breadth',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'height',
                'label' => 'Package Height',
                'rules' => 'trim|integer|greater_than_equal_to[0]',
            ),
        );

        if (!empty($input_data['payment_type']) && $input_data['payment_type'] == 'cod') {
            $config[] = array(
                'field' => 'cod_amount',
                'label' => 'Order Amount',
                'rules' => 'trim|required|numeric|greater_than[0]',
            );
        } else {
            $config[] = array(
                'field' => 'cod_amount',
                'label' => 'Order Amount',
                'rules' => 'trim|numeric|greater_than[0]',
            );
        }


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->account_id);
        $origin = $input_data['origin'];
        $destination = $input_data['destination'];
        $weight = (!empty($input_data['weight'])) ? $input_data['weight'] : '500';
        $length = (!empty($input_data['length'])) ? $input_data['length'] : '10';
        $height = (!empty($input_data['breadth'])) ? $input_data['breadth'] : '10';
        $breadth = (!empty($input_data['height'])) ? $input_data['height'] : '10';
        $payment_type = strtolower($input_data['payment_type']);
        $order_amount = (!empty($input_data['cod_amount'])) ? $input_data['cod_amount'] : '0';
        $this->load->library('pincode_lib');
        $this->load->library('courier_lib');
        $user_couriers = $this->courier_lib->userAvailableCouriers($this->account_id);
        $servicalbe_couriers = array();
        //check pickup service
        $pickups_couriers = $this->pincode_lib->getPickupService($origin);
        if (empty($pickups_couriers)) {
            $this->response([
                'status' => true,
                'data' => $servicalbe_couriers,
            ], 200);
        }
        $pickup_courier_list = array();
        foreach ($pickups_couriers as $pickups_courier) {
            $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
        }
        //check delivery pincode serviceblity
        $delivery_couriers = $this->pincode_lib->getPincodeService($destination, $payment_type);
        if (!empty($delivery_couriers)) { //get courier price
            foreach ($delivery_couriers as $c_key => $courier) {
                if (!array_key_exists($courier->id, $pickup_courier_list)) {
                    unset($delivery_couriers[$c_key]);
                }

                if (!array_key_exists($courier->id, $user_couriers))
                    unset($delivery_couriers[$c_key]);
                $pricing = new Pricing_lib();
                $pricing->setPlan($user->pricing_plan);
                $pricing->setFranchisePlan($user->franchise_pricing_plan);
                $pricing->setCourier($courier->id);
                $pricing->setOrigin($origin);
                $pricing->setDestination($destination);
                $pricing->setType($payment_type);
                $pricing->setAmount($order_amount);
                $pricing->setWeight($weight);
                $pricing->setLength($length);
                $pricing->setBreadth($breadth);
                $pricing->setHeight($height);
                $shipping_cost = $pricing->calculateCost();
                if (!empty($shipping_cost)) {
                    $courier->charges = (object)$shipping_cost;
                }
            }
        }
        if (empty($delivery_couriers)) {
            $this->response([
                'status' => true,
                'data' => $servicalbe_couriers,
            ], 200);
        }
        foreach ($delivery_couriers as $c) {
            $servicalbe_couriers[] = array(
                'id' => $c->id,
                'name' => $c->name,
                'freight_charges' => $c->charges->courier_charges,
                'cod_charges' => $c->charges->cod_charges,
                'total_charges' => $c->charges->total,
                'min_weight' => (int)$c->weight,
                'chargeable_weight' =>  (int)$c->charges->calculated_weight,
            );
        }
        $this->response([
            'status' => true,
            'data' => $servicalbe_couriers,
        ], 200);
    }

    function calculate_pricing_post()
    {
        $this->validateAPIToken();
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->load->library('form_validation');
        $this->form_validation->set_data($input_data);
        $ecom = $input_data['order_type_user'];
        $config = array(
            array(
                'field' => 'order_type_user',
                'label' => 'order type user',
                'rules' => 'trim|required|in_list[ecom,cargo,ECOM,CARGO]'
            ),
        );

        if (!empty($ecom) && $ecom == 'cargo') {
            $config = array(
                array(
                    'field' => 'origin',
                    'label' => 'Origin Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'destination',
                    'label' => 'Destination Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'weight',
                    'label' => 'Weight',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'no_of_boxes[]',
                    'label' => 'no of boxes',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'length[]',
                    'label' => 'length',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'height[]',
                    'label' => 'height',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'breadth[]',
                    'label' => 'breadth',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),

            );
        } else if (!empty($ecom) && $ecom == 'ecom') {
            $config = array(
                array(
                    'field' => 'origin',
                    'label' => 'Origin Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'destination',
                    'label' => 'Destination Pincode',
                    'rules' => 'trim|required|exact_length[6]|numeric'
                ),
                array(
                    'field' => 'weight',
                    'label' => 'Weight',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),

                array(
                    'field' => 'order_type_user',
                    'label' => 'order type user',
                    'rules' => 'trim|required|in_list[ecom,cargo,ECOM,CARGO]'
                ),
                array(
                    'field' => 'cod',
                    'label' => 'COD',
                    'rules' => 'trim|required|in_list[yes,no]'
                ),

                array(
                    'field' => 'length',
                    'label' => 'length',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'height',
                    'label' => 'height',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'breadth',
                    'label' => 'breadth',
                    'rules' => 'trim|required|numeric|greater_than[0]'
                ),
                array(
                    'field' => 'cod_amount',
                    'label' => 'cod amount',
                    'rules' => 'trim|numeric|greater_than[0]'
                ),
            );

            
        }

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        if ($this->form_validation->run()) {

            $users_id = $this->account_id;
            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($users_id);
            $origin = $input_data['origin'];
            $destination = $input_data['destination'];
            $weight = $input_data['weight'] * 1000;
            $length = $input_data['length'];
            $height = $input_data['height'];
            $breadth = $input_data['breadth'];
            if (!empty($ecom) && $ecom == 'ecom') {
                $cod = $input_data['cod'];
                if ($cod == 'yes') {
                    $order_type = 'cod';
                } else {
                    $order_type = 'prepaid';
                }
            } else {
                $order_type = 'cod';
            }
            if (!empty($ecom) && $ecom == 'ecom') {
                $cod_amount = $input_data['cod_amount'];
            }
            $return = array();
            if ($user->is_franchise == 'yes') {
                $this->load->library('courier_lib');
                $user_couriers = $this->courier_lib->userAvailableFranchiseCouriers($users_id, strtolower($ecom));
                $ecom = $input_data['order_type_user'];
                if ($ecom == "ecom") {
                    $this->load->library('franchise_pincode_lib');

                    $couriers = $this->franchise_pincode_lib->getPincodeService($users_id, $destination, $order_type, strtolower($ecom));
                } else {
                    $this->load->library('admin/cargo_pincode_lib');
                    $couriers = $this->cargo_pincode_lib->getPincodeService($users_id, $destination, $order_type, strtolower($ecom));
                }
                if ($ecom == 'ecom' && !empty($couriers)) {
                    if ($input_data['cod'] == 'yes' && $input_data['cod_amount']=='') {
                     $this->response([
                            'status' => false,
                            'message' => "The Cod Amount field is required."
                        ], 404);
                        exit;
                    }

                    $new = [];
                    foreach ($couriers as $key => $courier) {
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$key]);
                            continue;
                        }
                        $pricing = new Pricing_lib();
                        $pricing->setFranchisePlan($user->franchise_pricing_plan);
                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($origin);
                        $pricing->setDestination($destination);
                        $pricing->setType($order_type);
                        $pricing->setAmount($cod_amount);
                        $pricing->setWeight($weight);
                        $pricing->setLength($length);
                        $pricing->setBreadth($breadth);
                        $pricing->setHeight($height);
                        $price = $pricing->calculateCostFranchise_new();
                        $new['name'] = $courier->name;
                        $new['courier_charges'] = $price['courier_charges'];
                        $new['cod_charges'] = $price['cod_charges'];
                        $new['total_price'] = $price['total'];
                        $return[] = $new;
                    }
                    $this->response(['status' => true, 'message' => $return], 200);
                    exit;
                } else if ($ecom == 'cargo' && !empty($couriers)) {
                    $this->load->library('cargo_pricing_lib');
                    $new = [];
                    foreach ($couriers as $key => $courier) {
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$key]);
                            continue;
                        }


                        $pricing = new Cargo_pricing_lib();
                        $pricing->setPlan($user->cargo_pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrderId($input_data);
                        $pricing->setOrigin($origin);
                        $pricing->setDestination($destination);
                        $pricing->setType($order_type);
                        $price = $pricing->calculateCost();

                        $courier->courier_charges = $price['courier_charges'];
                        $courier->cod_charges = $price['cod_charges'];
                        $courier->total_price = $price['total'];
                        $courier->cargo_charges = $price['cargo_charges1'];

                        $new['name'] = $courier->name;
                        $new['courier_charges'] = $price['cargo_charges1'];
                    }
                    $this->response(['status' => true, 'message' => $new], 200);
                    exit;
                }
            } else {
                $this->response([
                    'status' => false,
                    'message' => strip_tags(validation_errors())
                ], 401);
                exit;
            }
        }
    }
}
?>