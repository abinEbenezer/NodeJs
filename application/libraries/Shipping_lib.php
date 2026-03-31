<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Shipping_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('shipping_model');
        $this->CI->load->model('user_logs_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->shipping_model, $method)) {
            throw new Exception('Undefined method shipping_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->shipping_model, $method], $arguments);
    }

    function updateShipmentMessage($shipment_id = false, $message = false)
    {
        if (!$shipment_id)
            return false;

        $update = array(
            'message' => $message,
        );
        $this->update($shipment_id, $update);
        return true;
    }

    function processShipment($shipment_id = false, $generate_for_api = false)
    {
        $awb_data = array();

        $awb_data = $this->generate_awb($shipment_id);

        if (!empty($awb_data))
            return $awb_data;

        if (!$generate_for_api) {
            $this->routeProcessingShipment($shipment_id);
            return false;
        }
        while ($this->routeProcessingShipment($shipment_id, true)) {
            $awb_data = $this->generate_awb($shipment_id);
            if (!empty($awb_data))
                return $awb_data;
        }
        return $awb_data;
    }

    function generate_awb($shipment_id = false)
    {
        if (!$shipment_id) {
            $this->error = 'Invalid Shipment ID';
            return false;
        }
        //get shipping details for this order
        $shipment = $this->getByID($shipment_id);
        // pr($shipment);

        // ebn number validation 
        if ($shipment->order_total_amount > 49999) {
            $ebn_number = $this->getEbnNumberByOrderId($shipment->order_id);

            if(empty($ebn_number)){
                $this->error = 'Ebn number is empty';
                return false;
            }

            $this->CI->load->library('customer_lib');
            $ebn_response = $this->CI->customer_lib->validateEbnThroughApi($ebn_number->ebill_number);
            if ((!$ebn_response->isValid) && $ebn_response->statusCode != '200') {
                $this->error = $ebn_response->ebnMessage;
                return false;
            }
        }

       

        // echo "<br>";
        if (empty($shipment))
        {
            $this->error = 'Shipment Not Found';
            return false;
        }

        if (!empty($shipment->awb_number))
        {
            $this->updateShipmentMessage($shipment_id, 'Already Booked');
            return false;
        }
        //get order details from db
        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if (empty($order))
        {
            $this->updateShipmentMessage($shipment_id, 'Order Not Found');
            $this->error = 'Order Not Found';
            return false;
        }

        //get order product name cargo_order_invoice
        $products = $this->CI->orders_lib->getOrderProducts($order->id);
        if (empty($products))
        {
            $this->updateShipmentMessage($shipment_id, 'Product Details Missing');
            $this->error = 'Product Details Missing';
            return false;
        }

        //check user wallet balance
        $this->CI->load->library('wallet_lib');

        if (!$this->CI->wallet_lib->checkUserCanShip($order->user_id))
        {
            $this->updateShipmentMessage($shipment_id, 'Wallet balance is low');
            $this->error = 'Wallet balance is low';
            return false;
        }

        //get courier details
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);
        //pr($courier);
        if (empty($courier))
        {
            $this->updateShipmentMessage($shipment_id, 'Invalid Courier');
            $this->error = 'Invalid Courier';
            return false;
        }

        if ($courier->status != '1')
        {
            $this->updateShipmentMessage($shipment_id, 'Courier Not Active');
            $this->error = 'Courier not active';
            return false;
        }

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        if ($shipment->warehouse_id != '0') {
            $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
        } else {
            $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
        }
        if (empty($warehouse)) {
            if ((isset($warehouse->zip) && empty($warehouse->zip))  || (isset($warehouse->pincode) && empty($warehouse->pincode)))
                $this->error = 'Warehouse details missing';
            $this->updateShipmentMessage($shipment_id, 'Warehouse details Missing');
            return false;
        }

        $rto_warehouse = false;
        $is_rto_different = false;
        if($order->order_pickup_location=='drop-off')
        {
            $is_rto_different = true;
            $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
        }
        else
        // if ($shipment->rto_warehouse_id > 0 && $shipment->rto_warehouse_id != $shipment->warehouse_id)
        {
            $is_rto_different = true;
            $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
        }

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);

        $courier_shipment_id = 'XB/' . $shipment->id;
        $shipment_data = array(
            'order' => array(
                'id' => $order->id,
                'user_id' => $order->user_id,
                'seller_order_id' => $order->order_id,
                'payment_method' => strtolower($order->order_payment_type),
                'shipment_id' => $courier_shipment_id,
                'total' => $order->order_amount,
                'date' => $order->order_date,
                'weight' => (!empty($order->package_weight) && floor($order->package_weight / 500) >= 1) ? $order->package_weight : 500,
                'length' => !empty($order->package_length) ? $order->package_length : '10',
                'height' => !empty($order->package_height) ? $order->package_height : '10',
                'breadth' => !empty($order->package_breadth) ? $order->package_breadth : '10',
                'shipment_created' => $shipment->created,
                'essential_order' => $shipment->essential_order,
                'dg_order' => $shipment->dg_order,
                'qccheck' => !empty($order->qccheck) ? $order->qccheck : '',
                'fulfillment_status' => !empty($order->fulfillment_status) ? $order->fulfillment_status : '',
                'shipping_state' => $order->shipping_state,
                'awb_number' => !empty($order->awb_numbers) ? $order->awb_numbers : '',
                'child_id'   => !empty($order->child_id) ? $order->child_id : '',
                'order_pickup_location'   => !empty($order->order_pickup_location) ? $order->order_pickup_location : '',
                'collectable_amount'   => !empty($order->collectable_amount) ? $order->collectable_amount : '0',
            ),
            'customer' => array(
                'name' => $order->shipping_fname . ' ' . $order->shipping_lname,
                'address' => $order->shipping_address,
                'address_2' => $order->shipping_address_2,
                'city' => $order->shipping_city,
                'state' => $order->shipping_state,
                'country' => $order->shipping_country,
                'zip' => $order->shipping_zip,
                'phone' => $order->shipping_phone,
                'gst' => $order->shipping_gst_number,
                'alternate_phone' => $order->alternate_phone,
            ),
            'pickup' => array(
                'seller_company' => $user->company_name,
                'warehouse_id' => $warehouse->id,
                'name' => isset($warehouse->fname) ? $warehouse->fname : $warehouse->name,
                'contact_name' => isset($warehouse->contact_name) ? $warehouse->contact_name : $user->company_name,
                'address_1' => isset($warehouse->address_1) ? $warehouse->address_1 : $warehouse->address,
                'address_2' => isset($warehouse->address_2) ? $warehouse->address_2 : '',
                'city' => $warehouse->city,
                'state' => $warehouse->state,
                'country' => $warehouse->country,
                'zip' => isset($warehouse->zip) ? $warehouse->zip : $warehouse->pincode,
                'phone' => $warehouse->phone,
                'gst' => $warehouse->gst_number
            ),
        );
        if ($is_rto_different) {
            $shipment_data['rto'] = array(
                'warehouse_id' => $rto_warehouse->id,
                'name' => $rto_warehouse->name,
                'contact_name' => $rto_warehouse->contact_name,
                'address_1' => $rto_warehouse->address_1,
                'address_2' => $rto_warehouse->address_2,
                'city' => $rto_warehouse->city,
                'state' => $rto_warehouse->state,
                'country' => $rto_warehouse->country,
                'zip' => $rto_warehouse->zip,
                'phone' => $rto_warehouse->phone,
                'gst' => $rto_warehouse->gst_number
            );
        }

        foreach ($products as $product) {
            $shipment_data['products'][] = array(
                'name' => $product->product_name,
                'qty' => $product->product_qty,
                'sku' => $product->product_sku,
                'weight' => $product->product_weight,
                'price' => $product->product_price,
                'product_hsn_code' => $product->product_hsn_code,
                'product_tax_per' => $product->product_tax_per,
            );
        }
        //Reverse Shipment
        if ($order->order_payment_type == 'reverse') {
            $reverse_shipment_data = array(
                'order' => array(
                    'id' => $order->id,
                    'user_id' => $order->user_id,
                    'seller_order_id' => $order->order_id,
                    'payment_method' => strtolower($order->order_payment_type),
                    'shipment_id' => $courier_shipment_id,
                    'total' => $order->order_amount,
                    'date' => $order->order_date,
                    'weight' => (!empty($order->package_weight) && floor($order->package_weight / 500) >= 1) ? $order->package_weight : 500,
                    'length' => !empty($order->package_length) ? $order->package_length : '10',
                    'height' => !empty($order->package_height) ? $order->package_height : '10',
                    'breadth' => !empty($order->package_breadth) ? $order->package_breadth : '10',
                    'shipment_created' => $shipment->created,
                    'essential_order' => $shipment->essential_order,
                    'dg_order' => $shipment->dg_order,
                    'qccheck' => $order->qccheck,
                    'collectable_amount'   => !empty($order->collectable_amount) ? $order->collectable_amount : '0',
                ),
                'PickupDetails' => array(
                    'name' => $order->shipping_fname . ' ' . $order->shipping_lname,
                    'address' => $order->shipping_address,
                    'address_2' => $order->shipping_address_2,
                    'city' => $order->shipping_city,
                    'state' => $order->shipping_state,
                    'country' => $order->shipping_country,
                    'zip' => $order->shipping_zip,
                    'pickupphone' => $order->shipping_phone,
                ),
                'DropDetails' => array(
                    'seller_company' => $user->company_name,
                    'warehouse_id' => $warehouse->id,
                    'name' => $warehouse->name,
                    'contact_name' => $warehouse->contact_name,
                    'address_1' => $warehouse->address_1,
                    'city' => $warehouse->city,
                    'state' => $warehouse->state,
                    'country' => $warehouse->country,
                    'zip' => isset($warehouse->zip) ? $warehouse->zip : $warehouse->pincode,
                    'dropphone' => $warehouse->phone,
                    'alternate_phone' => $order->alternate_phone,
                ),
            );

            foreach ($products as $product) {
                $reverse_shipment_data['products'][] = array(
                    'name' => $product->product_name,
                    'qty' => $product->product_qty,
                    'sku' => $product->product_sku,
                    'weight' => $product->product_weight,
                    'price' => $product->product_price,
                    'categories' => !empty($product->categories) ? $product->categories : '',
                    'product_amount' => !empty($product->product_amount) ? $product->product_amount : '',
                    'product_damage' => !empty($product->product_damage) ? $product->product_damage : '',
                    'product_usage' => !empty($product->product_usage) ? $product->product_usage : '',
                    'brandname' => !empty($product->brandname) ? $product->brandname : '',
                    'productsize' => !empty($product->productsize) ? $product->productsize : '',
                    'productcolor' => !empty($product->productcolor) ? $product->productcolor : '',
                    'brand_name' => !empty($product->brand_name_text) ? $product->brand_name_text : '',
                    'product_size' => !empty($product->product_size_text) ? $product->product_size_text : '',
                    'product_color' => !empty($product->product_color_text) ? $product->product_color_text : '',
                    'productimg1' => !empty($product->product_img_1) ? $product->product_img_1 : '',
                    'productimg2' => !empty($product->product_img_2) ? $product->product_img_2 : '',
                    'productimg3' => !empty($product->product_img_3) ? $product->product_img_3 : '',
                    'productimg4' => !empty($product->product_img_4) ? $product->product_img_4 : '',
                );
            }
        }

        $awb = array();
        if ($user->is_franchise == 'yes') {
            $this->CI->load->library('shipping/xpressbees_new');
            $xb = new Xpressbees_new(array('mode' => 'franchise', 'courier' => $courier));
            if (!$awb = $xb->createOrder($shipment_data)) {
                $this->error = $xb->get_error();
                $this->updateShipmentMessage($shipment_id, $xb->get_error());
                return false;
            }
        }

        if (empty($awb) || !array_key_exists($courier_shipment_id, $awb)) {
            $this->error = 'Unable to create shipment';
            $this->updateShipmentMessage($shipment_id, 'Unable to create Shipment');
            return false;
        }

        if ($awb[$courier_shipment_id]['status'] == 'error') {
            $this->error = $awb[$courier_shipment_id]['awb'];
            $this->updateShipmentMessage($shipment_id, $awb[$courier_shipment_id]['awb']);
            return false;
        }

        //update awb in db
        $update = array(
            'awb_number' => $awb[$courier_shipment_id]['awb'],
            'ship_status' => 'booked',
            'label' => !empty($awb[$courier_shipment_id]['label']) ? $awb[$courier_shipment_id]['label'] : '',
            'shipment_info_1' => !empty($awb[$courier_shipment_id]['shipment_info_1']) ? $awb[$courier_shipment_id]['shipment_info_1'] : '',
            'message' => ''
        );
        //pr($update);die;

        $this->CI->load->config('pricing');
        //  common lib get parent and child couries types NY
        $this->CI->load->library('Common_types_lib');
        $types_data = $this->CI->common_types_lib->common_types_data($order->user_id, $order);

        if (!empty($types_data['customer']->child_pricing_plan_id)) {
            $this->CI->load->library('child_pricing_lib');
            $pricing = new Child_pricing_lib();
            $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);
        } else {
            $this->CI->load->library('pricing_lib');
            $pricing = new Pricing_lib();
            $pricing->setFranchisePlan($user->franchise_pricing_plan);
        }
        $pricing->setPlan($user->pricing_plan);
        $pricing->setCourier($courier->id);
        $pricing->setOrigin($shipment_data['pickup']['zip']);
        $pricing->setDestination($shipment_data['customer']['zip']);
        $pricing->setType($shipment_data['order']['payment_method']);

        if(strtolower($shipment_data['order']['payment_method']) == 'cod'){
            if($shipment_data['order']['collectable_amount'] > 0){
               $collectibleAmount = $shipment_data['order']['collectable_amount'];
            }else{
                $collectibleAmount = $shipment_data['order']['total'];
            }
            $pricing->setAmount($collectibleAmount);
        }else{
           $pricing->setAmount($shipment_data['order']['total']);
        }

        $pricing->setWeight($shipment_data['order']['weight']);
        $pricing->setLength($shipment_data['order']['length']);
        $pricing->setBreadth($shipment_data['order']['breadth']);
        $pricing->setHeight($shipment_data['order']['height']);
        if($order->order_pickup_location=='drop-off'){
         $pricing->setTariff_type($order->order_pickup_location);
        }
        $pricing->setQCcheck($shipment_data['order']['qccheck']);
        $pricing->fulfillment_status($shipment_data['order']['fulfillment_status']);
        $pricing->setUserFranchise($user->is_franchise);

        $shipping_cost = $pricing->calculateCost();
        //pr($shipping_cost,1);
        if (empty($shipping_cost))
        {
            $this->error = "Shipping Cost Not Found Please Try Again";
            $this->updateShipmentMessage($shipment_id, "Shipping Cost Not Found Please Try Again");
            return false;
        }
        $cost = $shipping_cost['total'];
        //check user wallet balance deduct only till -100
        $this->CI->load->library('wallet_lib');
        if (!$this->CI->wallet_lib->checkUserWalletBalance($order->user_id, $cost)) {
            $this->error = 'Wallet balance is low. Please recharge.';
            $this->updateShipmentMessage($shipment_id, 'Wallet balance is low. Please recharge.');
            return false;
        }

        $update['courier_fees'] = $shipping_cost['courier_charges'];
        $update['cod_fees'] = $shipping_cost['cod_charges'];
        $update['total_fees'] = $shipping_cost['total'];
        $update['zone'] = $shipping_cost['zone'];
        $update['calculated_weight'] = $shipping_cost['calculated_weight'];
        $update['cargo_charges'] = !empty($shipping_cost['cargo_charges']) ? $shipping_cost['cargo_charges'] : '';
        $update['order_type'] = $order->order_type;
        $update['business_type'] = $order->business_type;

        $update['base_freight'] = $shipping_cost['base_freight'];
        $update['base_rto_freight'] = $shipping_cost['base_rto_freight'];
        $update['base_add_weight_freight'] = $shipping_cost['base_add_weight_freight'];

        if ($shipping_cost['courier_charges'] > 0) {
            $wallet = new Wallet_lib(array('user_id' => $order->user_id));
            $wallet->setAmount($shipping_cost['courier_charges']);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('Freight Charges');
            $wallet->setRefID($shipment_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('freight');

            //deduct wallet for fees
            $wallet->creditDebitWallet();
        }
        if ($shipping_cost['cod_charges'] > 0) {
            $wallet = new Wallet_lib(array('user_id' => $order->user_id));
            $wallet->setAmount($shipping_cost['cod_charges']);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('COD Charges');
            $wallet->setRefID($shipment_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('cod');
            //deduct wallet for fees
            $wallet->creditDebitWallet();
        }
        $this->update($shipment->id, $update);
        
        // amazon 
        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);
        if(!empty($channel) && (strtolower($channel->channel) == 'amazon')){
            do_action('shipping.fullfillAmazon', $shipment->id);
        }
        else if(!empty($channel) && (strtolower($channel->channel) == 'shopify')){
            do_action('shipping.fullfillShopify', $shipment->id);
        }
        else if(!empty($channel) && (strtolower($channel->channel) == 'woocommerce')){
            do_action('shipping.fullfillWoocommerce', $shipment->id);
        }
        else{
            do_action('shipping.booked', $shipment->id);
        }

       

        return $awb[$courier_shipment_id];
    }

    function saasprocessshipment($shipment_id = false, $generate_for_api = false, $order = array())
    {
        $awb_data = array();
        $awb_data = $this->saas_generate_awb($shipment_id, $order);
        if (!empty($awb_data))
            return $awb_data;
        if (!$generate_for_api)
        {
            $this->routeProcessingShipment($shipment_id);
            return false;
        }
        while ($this->routeProcessingShipment($shipment_id, true))
        {
            $awb_data = $this->saas_generate_awb($shipment_id, $order);
            if (!empty($awb_data))
                return $awb_data;
        }
        return $awb_data;
    }


    function saas_generate_awb($shipment_id = false, $order = array())
    {
        if (!$shipment_id)
        {
            $this->error = 'Invalid Shipment ID';
            return false;
        }
        if (empty($order))
        {
            $this->updateShipmentMessage($shipment_id, 'Order Not Found');
            $this->error = 'Order Not found';
            return false;
        }
        $shipment = $this->getByID($shipment_id);

         // ebn number validation 
         if ($shipment->order_total_amount > 49999) {
            $ebn_number = $this->getEbnNumberByOrderId($shipment->order_id);
            
            if(empty($ebn_number)){
                $this->error = 'Ebn number is empty';
                return false;
            }

            $this->CI->load->library('customer_lib');
            $ebn_response = $this->CI->customer_lib->validateEbnThroughApi($ebn_number->ebill_number);
            if ((!$ebn_response->isValid) && $ebn_response->statusCode != '200') {
                $this->error = $ebn_response->ebnMessage;
                return false;
            }
        }

        if (empty($shipment))
        {
            $this->error = 'Shipment Not Found';
            return false;
        }
        if ($shipment->awb_number != '')
        {
            $this->updateShipmentMessage($shipment_id, 'Already Booked');
            return false;
        }
        $this->CI->load->library('orders_lib');
        $products = $this->CI->orders_lib->getOrderProducts($order->id);
        if (empty($products))
        {
            $this->updateShipmentMessage($shipment_id, 'Product Details Missing');
            $this->error = 'Product Details Missing';
            return false;
        }
        $this->CI->load->library('wallet_lib');
        if (!$this->CI->wallet_lib->checkUserCanShip($order->user_id))
        {
            $this->updateShipmentMessage($shipment_id, 'Wallet balance is low');
            $this->error = 'Wallet balance is low';
            return false;
        }
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);
        if (empty($courier))
        {
            $this->updateShipmentMessage($shipment_id, 'Invalid Courier');
            $this->error = 'Invalid Courier';
            return false;
        }
        if ($courier->status != '1')
        {
            $this->updateShipmentMessage($shipment_id, 'Courier Not Active');
            $this->error = 'Courier not active';
            return false;
        }
        $this->CI->load->library('warehouse_lib');
        if ($shipment->warehouse_id != '0')
        {
            $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
        }
        else
        {
            $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
        }
        if (empty($warehouse))
        {
            if ((isset($warehouse->zip) && empty($warehouse->zip))  || (isset($warehouse->pincode) && empty($warehouse->pincode)))
            $this->error = 'Warehouse details missing';
            $this->updateShipmentMessage($shipment_id, 'Warehouse details Missing');
            return false;
        }
        if ($shipment->rto_warehouse_id != '0' && $shipment->rto_warehouse_id != $shipment->warehouse_id)
        {
            $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
        }
        else
        {
            $rto_warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
        }
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);
        $courier_shipment_id = 'XB/' . $shipment->id;
        $shipment_data = array(
            'order' => array(
                'id' => $order->id,
                'user_id' => $order->user_id,
                'seller_order_id' => $order->order_id,
                'payment_method' => strtolower($order->order_payment_type),
                'shipment_id' => $courier_shipment_id,
                'total' => $order->order_amount,
                'date' => $order->order_date,
                'weight' => (!empty($order->package_weight) && floor($order->package_weight / 500) >= 1) ? $order->package_weight : 500,
                'length' => !empty($order->package_length) ? $order->package_length : '10',
                'height' => !empty($order->package_height) ? $order->package_height : '10',
                'breadth' => !empty($order->package_breadth) ? $order->package_breadth : '10',
                'shipment_created' => $shipment->created,
                'essential_order' => $shipment->essential_order,
                'dg_order' => $shipment->dg_order,
                'qccheck' => !empty($order->qccheck) ? $order->qccheck : '',
                'fulfillment_status' => !empty($order->fulfillment_status) ? $order->fulfillment_status : '',
                'shipping_state' => $order->shipping_state,
                'awb_number' => !empty($order->awb_numbers) ? $order->awb_numbers : '',
                'child_id'   => !empty($order->child_id) ? $order->child_id : '',
                'collectable_amount'   => !empty($order->collectable_amount) ? $order->collectable_amount : '0',
            ),
            'customer' => array(
                'name' => $order->shipping_fname . ' ' . $order->shipping_lname,
                'address' => $order->shipping_address,
                'address_2' => $order->shipping_address_2,
                'city' => $order->shipping_city,
                'state' => $order->shipping_state,
                'country' => $order->shipping_country,
                'zip' => $order->shipping_zip,
                'phone' => $order->shipping_phone,
                'gst' => $order->shipping_gst_number,
                'alternate_phone' => $order->alternate_phone,
            ),
            'pickup' => array(
                'seller_company' => $user->company_name,
                'warehouse_id' => $warehouse->id,
                'name' => isset($warehouse->fname) ? $warehouse->fname : $warehouse->name,
                'contact_name' => isset($warehouse->contact_name) ? $warehouse->contact_name : $user->company_name,
                'address_1' => isset($warehouse->address_1) ? $warehouse->address_1 : $warehouse->address,
                'address_2' => isset($warehouse->address_2) ? $warehouse->address_2 : '',
                'city' => $warehouse->city,
                'state' => $warehouse->state,
                'country' => $warehouse->country,
                'zip' => isset($warehouse->zip) ? $warehouse->zip : $warehouse->pincode,
                'phone' => $warehouse->phone,
                'gst' => $warehouse->gst_number
            ),
            'rto' => array(
                'warehouse_id' => $rto_warehouse->id,
                'name' => $rto_warehouse->name,
                'contact_name' => $rto_warehouse->contact_name,
                'address_1' => $rto_warehouse->address_1,
                'address_2' => $rto_warehouse->address_2,
                'city' => $rto_warehouse->city,
                'state' => $rto_warehouse->state,
                'country' => $rto_warehouse->country,
                'zip' => $rto_warehouse->zip,
                'phone' => $rto_warehouse->phone,
                'gst' => $rto_warehouse->gst_number
            ),
        );
        foreach ($products as $product)
        {
            $shipment_data['products'][] = array(
                'name' => $product->product_name,
                'qty' => $product->product_qty,
                'sku' => $product->product_sku,
                'weight' => $product->product_weight,
                'price' => $product->product_price,
                'product_hsn_code' => $product->product_hsn_code,
                'product_tax_per' => $product->product_tax_per,
            );
        }
        $awb = array();
        switch (strtoupper($courier->id))
        {
            case '1': //XpressBees Wallet Surface
                $this->CI->load->library('shipping/xpressbees');
                $xb = new Xpressbees(array('mode' => 'surface'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            case '2': //XpressBees Wallet 2kg
                $this->CI->load->library('shipping/xpressbees_new');
                $xb = new Xpressbees_new(array('mode' => '2_kg'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            case '3': //XpressBees Wallet 5kg
                $this->CI->load->library('shipping/xpressbees_new');
                $xb = new Xpressbees_new(array('mode' => '5_kg'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            case '4': //XpressBees Wallet 10kg
                $this->CI->load->library('shipping/xpressbees_new');
                $xb = new Xpressbees_new(array('mode' => '10_kg'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            case '5': //XpressBees Wallet 20kg
                $this->CI->load->library('shipping/xpressbees_new');
                $xb = new Xpressbees_new(array('mode' => '20_kg'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            case '6': //XpressBees Wallet Air
                $this->CI->load->library('shipping/xpressbees_new');
                $xb = new Xpressbees_new(array('mode' => 'air'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            case '12298': //XpressBees Wallet 1 kg
                $this->CI->load->library('shipping/xpressbees_new');
                $xb = new Xpressbees_new(array('mode' => '1_kg'));
                if (!$awb = $xb->createOrder($shipment_data))
                {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
                break;
            default:
            $this->updateShipmentMessage($shipment_id, 'Invalid Courier');
            return false;
        }
        if (empty($awb) || !array_key_exists($courier_shipment_id, $awb))
        {
            $this->error = 'Unable to create shipment';
            $this->updateShipmentMessage($shipment_id, 'Unable to create Shipment');
            return false;
        }
        if ($awb[$courier_shipment_id]['status'] == 'error')
        {
            $this->error = $awb[$courier_shipment_id]['awb'];
            $this->updateShipmentMessage($shipment_id, $awb[$courier_shipment_id]['awb']);
            return false;
        }
        $update = array(
            'awb_number' => $awb[$courier_shipment_id]['awb'],
            'ship_status' => 'booked',
            'label' => !empty($awb[$courier_shipment_id]['label']) ? $awb[$courier_shipment_id]['label'] : '',
            'shipment_info_1' => !empty($awb[$courier_shipment_id]['shipment_info_1']) ? $awb[$courier_shipment_id]['shipment_info_1'] : '',
            'message' => ''
        );
        $this->CI->load->config('pricing');
        $this->CI->load->library('Common_types_lib');
        $types_data = $this->CI->common_types_lib->common_types_data($order->user_id, $order);
        if (!empty($types_data['customer']->child_pricing_plan_id))
        {
            $this->CI->load->library('child_pricing_lib');
            $pricing = new Child_pricing_lib();
            $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);
        }
        else
        {
            $this->CI->load->library('pricing_lib');
            $pricing = new Pricing_lib();
            $pricing->setFranchisePlan($user->franchise_pricing_plan);
        }
        $pricing->setPlan($user->pricing_plan);
        $pricing->setCourier($courier->id);
        $pricing->setOrigin($shipment_data['pickup']['zip']);
        $pricing->setDestination($shipment_data['customer']['zip']);
        $pricing->setType($shipment_data['order']['payment_method']);
        if(strtolower($shipment_data['order']['payment_method']) == 'cod')
        {
            if($shipment_data['order']['collectable_amount'] > 0)
            {
               $collectibleAmount = $shipment_data['order']['collectable_amount'];
            }
            else
            {
                $collectibleAmount = $shipment_data['order']['total'];
            }
            $pricing->setAmount($collectibleAmount);
        }
        else
        {
           $pricing->setAmount($shipment_data['order']['total']);
        }
        $pricing->setWeight($shipment_data['order']['weight']);
        $pricing->setLength($shipment_data['order']['length']);
        $pricing->setBreadth($shipment_data['order']['breadth']);
        $pricing->setHeight($shipment_data['order']['height']);
        $pricing->setQCcheck($shipment_data['order']['qccheck']);
        $pricing->fulfillment_status($shipment_data['order']['fulfillment_status']);
        $pricing->setUserFranchise($user->is_franchise);
        $shipping_cost = $pricing->calculateCost();
        if (!empty($shipping_cost))
        {
            $cost = $shipping_cost['total'];
            $this->CI->load->library('wallet_lib');
            if (!$this->CI->wallet_lib->checkUserWalletBalance($order->user_id, $cost))
            {
                $this->error = 'Wallet balance is low. Please recharge.';
                $this->updateShipmentMessage($shipment_id, 'Wallet balance is low. Please recharge.');
                return false;
            }
            $update['courier_fees'] = $shipping_cost['courier_charges'];
            $update['cod_fees'] = $shipping_cost['cod_charges'];
            $update['total_fees'] = $shipping_cost['total'];
            $update['zone'] = $shipping_cost['zone'];
            $update['calculated_weight'] = $shipping_cost['calculated_weight'];
            $update['cargo_charges'] = !empty($shipping_cost['cargo_charges']) ? $shipping_cost['cargo_charges'] : '';
            $update['order_type'] = $order->order_type;
            $update['business_type'] = $order->business_type;
            $update['base_freight'] = $shipping_cost['base_freight'];
            $update['base_rto_freight'] = $shipping_cost['base_rto_freight'];
            $update['base_add_weight_freight'] = $shipping_cost['base_add_weight_freight'];
            if ($shipping_cost['courier_charges'] > 0)
            {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($shipping_cost['courier_charges']);
                $wallet->setTransactionType('debit');
                $wallet->setNotes('Freight Charges');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('freight');
                $wallet->creditDebitWallet();
            }
            if ($shipping_cost['cod_charges'] > 0)
            {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($shipping_cost['cod_charges']);
                $wallet->setTransactionType('debit');
                $wallet->setNotes('COD Charges');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('cod');
                $wallet->creditDebitWallet();
            }
        }
        $this->update($shipment->id, $update);
        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);
        if(!empty($channel) && (strtolower($channel->channel) == 'amazon'))
        {
            do_action('shipping.fullfillAmazon', $shipment->id);
        }
        else if(!empty($channel) && (strtolower($channel->channel) == 'shopify')){
            do_action('shipping.fullfillShopify', $shipment->id);
        }
        else if(!empty($channel) && (strtolower($channel->channel) == 'woocommerce')){
            do_action('shipping.fullfillWoocommerce', $shipment->id);
        }
        else
        {
            do_action('shipping.booked', $shipment->id);
        }
        return $awb[$courier_shipment_id];
    }
    
    function processRTOShipment($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);

        if (empty($shipment))
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        //check if rto charges are already applied
        if ($shipment->rto_charges > 0)
            return false;


        $update = array(
            'cod_reverse_amount' => $shipment->cod_fees,
            'rto_charges' => $shipment->courier_fees,
            'rto_extra_weight_charges' => $shipment->extra_weight_charges,
            'rto_date' => time(),
        );

        $this->update($shipment->id, $update);

        //apply rto charges

        $this->CI->load->library('wallet_lib');

        $wallet = new Wallet_lib(array('user_id' => $order->user_id));
        $wallet->setAmount($shipment->courier_fees + (($shipment->extra_weight_charges > 0) ? $shipment->extra_weight_charges : 0));
        $wallet->setTransactionType('debit');
        $wallet->setNotes('RTO Freight Charges 1');
        $wallet->setRefID($shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('rto_freight');

        //credit wallet for fees
        $wallet->creditDebitWallet();

        if ($shipment->cod_fees > 0) {
            //revert cod fees
            $wallet = new Wallet_lib(array('user_id' => $order->user_id));
            $wallet->setAmount($shipment->cod_fees);
            $wallet->setTransactionType('credit');
            $wallet->setNotes('COD Charge Reversed due to RTO');
            $wallet->setRefID($shipment_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('cod');

            //credit wallet for fees
            $wallet->creditDebitWallet();
        }

        return true;
    }

    function schedulePickup($user_id = false, $shipment_ids = false)
    {
        if (!$user_id || empty($shipment_ids)) {
            $this->error = 'Invalid Pickup Data';
            return false;
        }

        //get warehouse data
        $this->CI->load->library('warehouse_lib');
        $warehouses = $this->CI->warehouse_lib->getUserAllWarehouse($user_id);


        if (empty($warehouses)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        $warehouse_array = array();
        foreach ($warehouses as $warehouse) {
            $warehouse_array[$warehouse->id] = $warehouse;
            if ($warehouse->is_default)
                $warehouse_array['default'] = $warehouse;
        }

        //get all shipments by shipment ids
        $shipments = $this->getByIDBulk($shipment_ids);
        if (empty($shipment_ids)) {
            $this->error = 'No Shipment Found';
            return false;
        }

        $courier_count = array();
        foreach ($shipments as $shipment) {
            if (in_array($shipment->ship_status, array('booked', 'pending pickup')))
                $courier_count[$shipment->courier_id][$shipment->warehouse_id][] = $shipment->id;
        }

        if (empty($courier_count)) {
            $this->error = 'No Shipments Found For Pickup';
            return false;
        }

        $pickup_id = array();
        foreach ($courier_count as $c_key => $c_ount) {
            foreach ($c_ount as $warehouse_key => $warehouse_value) {
                $pickup_id = $this->processPickup($c_key, count($courier_count[$c_key][$warehouse_key]), ($warehouse_key == '0') ? $warehouse_array['default'] : $warehouse_array[$warehouse_key]);
                if (!$pickup_id)
                    return false;

                //mark shipments for this courier as pending pickup
                $this->markPickupRequested($courier_count[$c_key][$warehouse_key]);

                //save pickup info in DB

                $this->CI->load->library('pickups_lib');
                $pickup_info = array(
                    'user_id' => $user_id,
                    'courier_id' => $c_key,
                    'pickup_number' => $pickup_id,
                    //'shipment_ids' => implode(',', $courier_count[$c_key][$warehouse_key]),
                    'warehouse_id' => $warehouse_key,
                );


                $pickup_id = $this->CI->pickups_lib->insert($pickup_info);
                // pr( $pickup_id,1);

                foreach ($courier_count[$c_key][$warehouse_key] as $shipment_id) {
                    $pickup_data = array(
                        'user_id' => $user_id,
                        'pickup_id' => $pickup_id,
                        'shipment_id' => $shipment_id
                    );

                    $match_pickup_id = $this->CI->pickups_lib->matchPickupData($pickup_data);
                    if (empty($match_pickup_id->id)) {
                        $this->CI->pickups_lib->insert_pickup_data($pickup_data);
                    }
                }
            }
        }

        return $pickup_id;
    }

    function getPickupDateTime()
    {
        $holiday_list = $this->CI->config->item('courier_holiday_list');

        $pickup_time = '19:00:00';
        $pickup_date = date('Y-m-d');

        $now = new Datetime('now');

        $time1 = new DateTime('08:00');
        $time2 = new DateTime('14:00');
        $time3 = new DateTime('23:59');
        $time4 = new DateTime('00:01');

        //condition 1  check if before monrning 8
        if ($now >= $time4 && $now <= $time1) {
            $pickup_time = '10:00:00';
        }

        if ($now >= $time1 && $now <= $time2)
            $pickup_time = '16:00:00';

        if ($now >= $time2 && $now <= $time3) {
            $pickup_date = date('Y-m-d', strtotime('+1 day'));
            $pickup_time = '10:00:00';
        }

        $pickup_day = date('N', strtotime($pickup_date)); //1 for monday, 7 for sunday

        while ($pickup_day == '7' || in_array($pickup_date, $holiday_list)) {
            $pickup_date = date('Y-m-d', strtotime($pickup_date . '+1 day'));
            $pickup_day = date('N', strtotime($pickup_date));
        }

        return array('pickup_date' => $pickup_date, 'pickup_time' => $pickup_time);
    }


    private function processPickup($courier_id = false, $packets = 1, $warehouse = false)
    {
        if (!$courier_id) {
            $this->error = 'Courier Parntner not available';
            return false;
        }

        //get courier details
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($courier_id);

        $pickup_date_time = $this->getPickupDateTime();

        $pickup_date = $pickup_date_time['pickup_date'];
        $pickup_time = $pickup_date_time['pickup_time'];

        $pickup_id = 'N/A';

        if (!$pickup_id) {
            $this->error = 'Unable to place Pickup Request';
            return false;
        }

        do_action('courier.pickup_request', $courier_id);

        return $pickup_id;
    }

    function generateLabelinvoice($shipment_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");
        if (empty($shipment_ids))
            return false;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);

        $shipment_data = array();

        foreach ($shipment_ids as $shipment_id) {
            $order = $this->getShipmentDatainvoice($shipment_id);
            if (!in_array($order->shipment_details->ship_status, array('cancelled', 'new')))
                $shipment_data[] = $order;
        }

        $this->CI->load->library('orders_lib');
        $this->CI->load->library('franchise_pincode_lib');
        $customer = $this->CI->customer_lib->getUsers_id($user_id, $shipment_ids);

        if (empty($customer))
            return false;

        if (empty($shipment_data))
            return false;
        //  print_r($shipment_data);

        $pdf_content = $this->CI->load->view('shipping/invoice', array('shipments' => $shipment_data, 'format' => $format, 'shipment_data1' => $customer), true);

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/invoice/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        /*$aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'order_slip');
        unlink($directory . $file_name);*/
        $aws_file_name = base_url() . $directory . $file_name;

        return $aws_file_name;
    }

    function cargo_generateLabelinvoice($shipment_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");
        if (empty($shipment_ids))
            return false;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);

        $shipment_data = array();

        foreach ($shipment_ids as $shipment_id) {
            $order = $this->getShipmentDatainvoice_cargo($shipment_id);
            if (!in_array($order->shipment_details->ship_status, array('cancelled', 'new')))
                $shipment_data[] = $order;
        }

        if (empty($shipment_data))
            return false;

        $this->CI->load->library('orders_lib');
        $this->CI->load->library('franchise_pincode_lib');
        $customer = $this->CI->customer_lib->getUsers_id($user_id, $shipment_ids);

        if (empty($customer))
            return false;

        $pdf_content = $this->CI->load->view('shipping/invoice', array('shipments' => $shipment_data, 'format' => $format, 'shipment_data1' => $customer), true);

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/invoice/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        /*$aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'order_slip');
        unlink($directory . $file_name);*/
        $aws_file_name = base_url() . $directory . $file_name;

        return $aws_file_name;
    }

    function getShipmentDatainvoice_cargo($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        if (!$shipment = $this->getByID($shipment_id))
            return false;

        $this->CI->load->library('pincode_lib');

        $this->CI->load->library('orders_lib');
        $this->CI->load->library('customer_lib');
        $order = $this->CI->orders_lib->getByID_orders_cargo($shipment->order_id);
        if (!$order)
            return false;

        $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDatee($shipment->user_id, $shipment_id, $shipment->order_id, $shipment->created);
        if (!$invoiceDate)
            return false;

        if (!empty($order->cargo_charges)) {
            $franchies =  json_decode($order->cargo_charges);
            $franchies_data = $this->CI->orders_lib->getfranchies($franchies->origin);
            $data_rol = $this->CI->orders_lib->getfranchies($franchies->destination);
        }

        $shimmentDetails['ship_status'] = $shipment->ship_status;
        $shimmentDetails['invoice_date'] = $invoiceDate->created;
        $shimmentDetails['invoice_number'] = $invoiceDate->invoice_number;

        $return = array(
            'order' => $order,
            'shipment' => $shipment,
            'pincode' => $franchies_data,
            'pincode2' => $data_rol,
            'shipment_details' => (object)$shimmentDetails
        );

        return (object) $return;
    }

    function getShipmentDatainvoice($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        if (!$shipment = $this->getByID($shipment_id))
            return false;

        $this->CI->load->library('pincode_lib');

        $this->CI->load->library('orders_lib');
        $this->CI->load->library('customer_lib');
        $order = $this->CI->orders_lib->getByID_orders($shipment_id);

        $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDatee($shipment->user_id, $shipment_id, $shipment->order_id, $shipment->created);

        if (!empty($order->cargo_charges)) {
            $franchies =  json_decode($order->cargo_charges);
            $franchies_data = $this->CI->orders_lib->getfranchies($franchies->origin);
            $data_rol = $this->CI->orders_lib->getfranchies($franchies->destination);
        }

        $shimmentDetails['ship_status'] = $shipment->ship_status;
        $shimmentDetails['invoice_date'] = $invoiceDate->created;
        $shimmentDetails['invoice_number'] = $invoiceDate->invoice_number;

        $return = array(
            'order' => $order,
            'shipment' => $shipment,
            'pincode' => $franchies_data,
            'pincode2' => $data_rol,
            'shipment_details' => (object)$shimmentDetails
        );

        return (object) $return;
    }

    function generateLabel($shipment_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");

        if (empty($shipment_ids))
            return false;

        if ($format == 'thermal') {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [101, 154],
                'margin_left' => 0,
                'margin_top' => 0,
                'margin_right' => 0,
                'margin_bottom' => 0,
            ]);
        } else {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'margin_left' => 5,
                'margin_top' => 5,
                'margin_right' => 5,
                'margin_bottom' => 5,
            ]);
        }

        $shipment_data = array();
        foreach ($shipment_ids as $shipment_id) {
            if ($order = $this->getShipmentData($shipment_id)) {
                if ($user_id && $order->shipment->user_id != $user_id)
                    continue;

                if ($order->shipment->ship_status != 'cancelled')
                    $shipment_data[] = $order;
            }
        }

        if (empty($shipment_data))
            return false;

        $pdf_content = $this->CI->load->view('shipping/label', array('shipments' => $shipment_data, 'format' => $format), true);

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/labels/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'labels');
        //$mpdf->Output();
        unlink($directory . $file_name);

        return $aws_file_name;
    }

    function generateLabelCargo($shipment_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");

        if (empty($shipment_ids))
            return false;

        if ($user_id == '73918' || $user_id == '70824' || $user_id == '48683') {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'margin_left' => 0,
                'margin_top' => 0,                
                'margin_right' =>0,
                'margin_bottom' => 0,
                'format' => [100, 75], //page will be 2 inch wide x 1 inch height
               
            ]);
        } else {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                //'format' => [101, 154],
                'format' => [100, 75], //page will be 2 inch wide x 1 inch height
                'margin_left' => 2,
                'margin_top' => 5,                
                'margin_right' =>2,
                'margin_bottom' => 0,
            ]);
        }

        $this->CI->load->library('cargo_shipping_lib');

        $shipment_data = array();
        foreach ($shipment_ids as $shipment_id) {
            $shipment = $this->getByID($shipment_id);

            if ($user_id && $shipment->user_id != $user_id)
                continue;

            $cargo_seller = $this->CI->cargo_shipping_lib->getCargoSeller($shipment->order_id);
            if (empty($cargo_seller))
                continue;

            $cargo_seller = $cargo_seller[0];

            $source = $this->CI->cargo_shipping_lib->getHubName($cargo_seller->seller_pincode);
            if (empty($source))
                continue;

            $this->CI->load->library('orders_lib');
            $order = $this->CI->orders_lib->getByID($shipment->order_id);

            //get warehouse details
            $this->CI->load->library('warehouse_lib');

            if ($shipment->warehouse_id != '0') {
                $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
            } else {
                $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
            }

            $rto_warehouse = array();
            $is_rto_different = false;

            if ($shipment->rto_warehouse_id == '0' || $shipment->rto_warehouse_id == $shipment->warehouse_id) {
                $rto_warehouse = $warehouse;
                $is_rto_different = false;
            } else {
                $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
                $is_rto_different = true;
            }
            //pr($warehouse,1);

            $shipment->is_rto_different = $is_rto_different;

            if ($warehouse) {
                $address_1   = $warehouse->address_1;
                $city      = $warehouse->city;
                $state     = $warehouse->state;
                $country   = $warehouse->country;
                $zip       = $warehouse->zip;
                $phone     = $warehouse->phone;
                $name      = $warehouse->name;
            } else {
                $address_1 = $rto_warehouse->address_1;
                $city      = $rto_warehouse->city;
                $state     = $rto_warehouse->state;
                $country   = $rto_warehouse->country;
                $zip       = $rto_warehouse->zip;
                $phone     = $rto_warehouse->phone;
                $name      = $rto_warehouse->name;
            }

            $destination = $this->CI->cargo_shipping_lib->getHubName($order->shipping_zip);
            if (empty($destination))
                continue;

            $shipments = $this->getShipmentsByParentAWBNo($shipment->awb_number);

            if (!empty($shipments)) {
                $no_of_pieces = count($shipments);
                foreach ($shipments as $k => $shipment) {
                    $label_data = array();
                    $label_data['parent_awb_number'] = $shipment->awb_number;
                    $label_data['awb_number'] = $shipment->mps_number;
                    $label_data['source'] = $source->hubname;
                    $label_data['pincode'] = $source->pincode;
                    $label_data['destination'] = $destination->hubname;
                    $label_data['dis_pincode'] = $destination->pincode;
                    $label_data['pieces'] = ($k + 1) . '/' . $no_of_pieces;
                    $label_data['shipping_address'] = $order->shipping_address;
                    $label_data['shipping_phone'] = $order->shipping_phone;
                    $label_data['shipping_city'] = $order->shipping_city;
                    $label_data['shipping_state'] = $order->shipping_state;
                    $label_data['shipping_company_name'] = $order->shipping_company_name;
                    $label_data['shipping_country'] = $order->shipping_country;
                    $label_data['shipping_zip'] = $order->shipping_zip;
                    $label_data['order_id'] = $order->order_id;
                    $label_data['created'] = date("Y-m-d", $order->created);
                    $label_data['shipping_fname'] = $order->shipping_fname;
                    $label_data['shipping_lname'] = $order->shipping_lname;

                    $label_data['address_1'] = $address_1;
                    $label_data['city']      = $city;
                    $label_data['state']     = $state;
                    $label_data['country']   = $country;
                    $label_data['zip']       = $zip;
                    $label_data['phone']     = $phone;
                    $label_data['name']      = $name;

                    $shipment_data[] = $label_data;
                }
            }
        }

        //  pr($shipment_data, 1);

        if (empty($shipment_data))
            return false;

        $pdf_content = $this->CI->load->view('shipping/b2b_label', array('shipments' => $shipment_data, 'format' => $format), true);

        //pr($pdf_content, 1);
        // Load a stylesheet
        //$stylesheet = file_get_contents('assets/mpdfstyletables.css');

        //$mpdf->WriteHTML($stylesheet, 1); // The parameter 1 tells that this is css/style only and no body/html/text

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/labels/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'labels');
        //$mpdf->Output();
        unlink($directory . $file_name);

        return $aws_file_name;
    }

    function getShipmentData($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        if (!$shipment = $this->getByID($shipment_id))
            return false;

        $this->CI->load->library('pincode_lib');

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        //get products
        $products = $this->CI->orders_lib->getOrderProducts($order->id);

        //get courier data
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        //get warehouse details
        $this->CI->load->library('warehouse_lib');

        if ($shipment->warehouse_id != '0') {
            $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
        } else {
            $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
        }

        $rto_warehouse = array();
        $is_rto_different = false;

        if ($shipment->rto_warehouse_id == '0' || $shipment->rto_warehouse_id == $shipment->warehouse_id) {
            $rto_warehouse = $warehouse;
            $is_rto_different = false;
        } else {
            $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
            $is_rto_different = true;
        }

        $shipment->is_rto_different = $is_rto_different;

        //get company details
        $this->CI->load->library('profile_lib');
        $company = $this->CI->profile_lib->getCompanyByUserID($order->user_id);

        $company_user = $this->CI->profile_lib->getCompanyUserByUserID($order->customer_id);

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);

        //add area code to warehouse

        $pickup_pincode_details = $this->CI->pincode_lib->checkPickupServiceByCourier($warehouse->zip, $courier->id);

        $this->CI->load->library('apps/aftership_lib');
        $aftership_detail = $this->CI->aftership_lib->getByUserID($order->user_id);
        


        if (!empty($pickup_pincode_details)) {
            if (empty($pickup_pincode_details)) {
                //  $this->CI->User_logs_model->saveLogInDB('Pickup pincode_'.$pickup_pincode_details,'Request Data('.$pickup_pincode_details.')','','franchise_error');
            } else {
                $warehouse->area_code = $pickup_pincode_details->area_code;
            }
        }

        //add pincode code to courier

        if ($user->is_franchise == 'yes') {
            $this->CI->load->library('franchise_pincode_lib');
            $delivery_pincode_details = $this->CI->franchise_pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, '', $order->order_payment_type);
        } else {
            $delivery_pincode_details = $this->CI->pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, $courier->id, $order->order_payment_type);
        }

        if (!empty($delivery_pincode_details)) {
            if (empty($delivery_pincode_details)) {
                //  $this->CI->User_logs_model->saveLogInDB('Delivery pincode_'.$delivery_pincode_details,'Request Data('.$delivery_pincode_details.')','','franchise_error');

            } else {
                $courier->delivery_area_code = $delivery_pincode_details->area_code;
            }
        }

        if (empty($order->package_weight)) {
            $order->package_weight = 500;
        }
        if (!empty($shipment->calculated_weight) && $user->is_franchise == 'yes') {
            $order->package_weight = $shipment->calculated_weight;
        }

        if (empty($order->package_length)) {
            $order->package_length = '10';
        }

        if (empty($order->package_height)) {
            $order->package_height = '10';
        }

        if (empty($order->package_breadth)) {
            $order->package_breadth = '10';
        }

        $return = array(
            'order' => $order,
            'products' => $products,
            'shipment' => $shipment,
            'courier' => $courier,
            'warehouse' => $warehouse,
            'rto_warehouse' => $rto_warehouse,
            'company' => $company,
            'user' => $user,
            'company_user' => $company_user,
            'aftership'=>$aftership_detail

        );

        return (object) $return;
    }

    function getTrackingHistoryLive($shipment_id = false, $rto_tracking = false)
    {
        if (!$shipment_id)
            return false;

        if (!$shipment = $this->getByID($shipment_id))
            return false;

        $awb_number = false;

        if ($rto_tracking && !empty($shipment->rto_awb)) {
            $awb_number = $shipment->rto_awb;
        } else {
            $awb_number = $shipment->awb_number;
            $rto_tracking = false;
        }

        if (empty($awb_number))
            return false;

        if ($shipment->ship_status == 'cancelled')
            return false;

        //get tracking history from courier API
        //get courier data
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($shipment->user_id);
        if (empty($user))
            return false;

        $clear_db = false;
        if ($user->is_franchise == 'yes' || $user->login_role == 1 ) {
            if (strtolower($courier->order_type) == 'cargo') {
               
                // if($user->id == '6046'){
                $this->CI->load->library('shipping/xpressbees_cargo_beta');
                $xb = new Xpressbees_cargo_beta(array('mode' => 'franchise', 'courier' => $courier));
                $history = $xb->trackOrder($awb_number);
                $clear_db = true;
                // return false;
                // }else{
                //     $this->CI->load->library('shipping/xpressbees_cargo');
                //     $xb = new Xpressbees_cargo(array('mode' => 'franchise', 'courier' => $courier));
                //     $history = $xb->trackOrder($awb_number);
                //     $clear_db = false;

                // }

            } else {
                // if($user->id == '6046'){
                $this->CI->load->library('shipping/xpressbees_new_beta');
                $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier' => $courier));
                $history = $xb->trackOrder($awb_number);
                $clear_db = true;
                // }else{
                //     $this->CI->load->library('shipping/xpressbees_new');
                //     $xb = new Xpressbees_new(array('mode' => 'franchise', 'courier' => $courier));
                //     $history = $xb->trackOrder($awb_number);
                //     $clear_db = true;
                // }
            }
        } else {
            switch ($courier->id) {
                case '1': //XpressBees Wallet Surface
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => 'surface'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                case '6': //XpressBees Wallet Air
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => 'air'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;
                
                case '12298': //XpressBees Wallet 1 kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '1_kg'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                case '2': //XpressBees Wallet 2Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '2_kg'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                case '3': //XpressBees Wallet 5Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '5_kg'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                case '4': //XpressBees Wallet 10Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '10_kg'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                case '5': //XpressBees Wallet 20Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '20_kg'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                case '7': //Cargo
                    $this->CI->load->library('shipping/xpressbees_cargo_beta');
                    $xb = new Xpressbees_cargo_beta();
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = false;
                    break;

                case '8': //XpressBees Reverse Shipment
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => 'surface_reverse'));
                    $history = $xb->trackOrder($awb_number);
                    $clear_db = true;
                    break;

                default:
                    $this->error = 'Courier partner not available';
                    return false;
            }
        }

      
        if (empty($history[$awb_number])) {
            $this->updateShipmentMessage($shipment->id, $xb->get_error());
            return false;
        }

        if (($user->is_franchise == 'yes' || $user->login_role == 1) && (strtolower($courier->order_type) == 'cargo')) {
            if (!$this->trackCargoShipment($shipment, $history, $awb_number, $rto_tracking, $clear_db)) {
                $this->error = $this->get_error();
                return false;
            }

            return true;
        }

       

        //update tracking history in db
        $save = array();
        foreach ($history[$awb_number]['history'] as $awb_history) {
            if (!empty($awb_history['event_time']))
                if ($rto_tracking) {
                    $ship_status = ($awb_history['ship_status'] == 'delivered') ? 'rto delivered' : 'rto in transit';
                } else {
                    $ship_status = $awb_history['ship_status'];
                }
            $save[] = array(
                'awb_number' => $awb_number,
                'event_time' => $awb_history['event_time'],
                'status_code' => $awb_history['status_code'],
                'location' => $awb_history['location'],
                'message' => $awb_history['message'],
                'status' => $awb_history['status'],
                'ship_status' => (!empty($ship_status)) ? $ship_status : $awb_history['ship_status'],
                'rto_awb' => !empty($awb_history['rto_awb']) ? $awb_history['rto_awb'] : '',
            );
        }

        array_multisort(array_column($save, 'event_time'), SORT_DESC, $save);

        //delete existing tracking records for this AWB
        $this->CI->load->library('tracking_lib');

        if (empty($save))
            return false;

        if ($clear_db)
            $this->CI->tracking_lib->deleteByAWB($awb_number);
        else {
            //delete existing events for this AWB
            $this->CI->tracking_lib->deleteByAWBEventTime($awb_number, $save['0']['event_time']);
        }

        // if($shipment->courier_id == 1){
        //     $source = 'Track API';
        //     $this->CI->load->model('AWB_logs_model');
        //     $this->CI->AWB_logs_model->saveAWBLog($source,$awb_number,json_encode($save[0]));
        // }

        //insert fresh data in the table
        if (!empty($save))
            $this->CI->tracking_lib->batchInsert($save);

        if ($shipment->ship_status == 'cancelled' || $shipment->ship_status == 'delivered' || $shipment->ship_status == 'lost' || $shipment->ship_status == 'damaged')
            return false;

        $save_shipment_tracking = array(
            'shipment_id' => $shipment->id,
            'pickup_time' => (!empty($history[$awb_number]['pickup_time'])) ? $history[$awb_number]['pickup_time'] : '',
            'delivered_time' => (!empty($history[$awb_number]['delivered_time'])) ? $history[$awb_number]['delivered_time'] : '',
            'weight' => (!empty($history[$awb_number]['weight'])) ? $history[$awb_number]['weight'] : 0,
            'shipment_status' => (!empty($history[$awb_number]['shipment_status'])) ? $history[$awb_number]['shipment_status'] : '',
            'expected_delivery_date' => (!empty($history[$awb_number]['expected_delivery_date'])) ? $history[$awb_number]['expected_delivery_date'] : '',
            'reached_at_destination_hub' => (!empty($history[$awb_number]['reached_at_destination_hub'])) ? $history[$awb_number]['reached_at_destination_hub'] : '',
            'ofd_attempt_1_date' => (!empty($history[$awb_number]['ofd_attempt_1_date'])) ? $history[$awb_number]['ofd_attempt_1_date'] : '',
            'ofd_attempt_2_date' => (!empty($history[$awb_number]['ofd_attempt_2_date'])) ? $history[$awb_number]['ofd_attempt_2_date'] : '',
            'ofd_attempt_3_date' => (!empty($history[$awb_number]['ofd_attempt_3_date'])) ? $history[$awb_number]['ofd_attempt_3_date'] : '',
            'last_attempt_date' => (!empty($history[$awb_number]['last_attempt_date'])) ? $history[$awb_number]['last_attempt_date'] : '',
            'total_ofd_attempts' => (!empty($history[$awb_number]['total_ofd_attempts'])) ? $history[$awb_number]['total_ofd_attempts'] : 0,
            'rto_mark_date' => (!empty($history[$awb_number]['rto_mark_date'])) ? $history[$awb_number]['rto_mark_date'] : 0,
            'rto_delivered_date' => (!empty($history[$awb_number]['rto_delivered_date'])) ? $history[$awb_number]['rto_delivered_date'] : 0,
            'last_ndr_reason' => (!empty($history[$awb_number]['last_ndr_reason'])) ? $history[$awb_number]['last_ndr_reason'] : 0,
            'last_ndr_date' => (!empty($history[$awb_number]['last_ndr_date'])) ? $history[$awb_number]['last_ndr_date'] : 0,
        );

        if ($rto_tracking) {
            $save_shipment_tracking = array(
                'shipment_id' => $shipment->id,
                'rto_mark_date' => (!empty($history[$awb_number]['rto_mark_date'])) ? $history[$awb_number]['rto_mark_date'] : ((!empty($history[$awb_number]['pickup_time'])) ? $history[$awb_number]['pickup_time'] : 0),
                'rto_delivered_date' => (!empty($history[$awb_number]['rto_delivered_date'])) ? $history[$awb_number]['rto_delivered_date'] : ((!empty($history[$awb_number]['delivered_time'])) ? $history[$awb_number]['delivered_time'] : 0),
            );
        }

        $this->CI->tracking_lib->createUpdateShipmentTracking($shipment->id, $save_shipment_tracking);

        do_action('shipping.status', $shipment->id, $save[0]);
        return true;
    }

    function trackCargoShipment($shipment = false, $history_arr = false, $awb_number = false, $rto_tracking = false, $clear_db = false)
    {
      
        // empty($history_arr = $history_arr[$awb_number])
        if (empty($awb_number) || empty($shipment))
            return false;

        $this->CI->load->library('tracking_lib');

        foreach ($history_arr[$awb_number] as $awb_numbers => $history) {
            if (empty($history['history']))
                continue;

            // $mps_number = $awb_number; shipment_status

            $save = array();
            foreach ($history['history'] as $awb_history) {
                if (!empty($awb_history['event_time']))
                    if ($rto_tracking) {
                        $ship_status = ($awb_history['ship_status'] == 'delivered') ? 'rto delivered' : 'rto in transit';
                    } else {
                        $ship_status = $awb_history['ship_status'];
                    }

                $save[] = array(
                    'awb_number' => $awb_numbers,
                    'event_time' => $awb_history['event_time'],
                    'status_code' => $awb_history['status_code'],
                    'location' => $awb_history['location'],
                    'message' => $awb_history['message'],
                    'status' => $awb_history['status'],
                    'ship_status' => (!empty($ship_status)) ? $ship_status : $awb_history['ship_status'],
                    'rto_awb' => !empty($awb_history['rto_awb']) ? $awb_history['rto_awb'] : '',
                );
            }
 
            array_multisort(array_column($save, 'event_time'), SORT_DESC, $save);

            //delete existing tracking records for this AWB

            if (empty($save))
                return false;

            if ($clear_db) {
                $this->CI->tracking_lib->deleteByAWB($awb_numbers);
            } else {
                //delete existing events for this AWB
                $this->CI->tracking_lib->deleteByAWBEventTime($awb_numbers, $save['0']['event_time']);
            }

            //insert fresh data in the table
            if (!empty($save)) {
                $this->CI->tracking_lib->batchInsert($save);
            }
        }


         //update edd time in shipment data in the table
        $edd_time = !empty($history_arr[$awb_number]['edd']) ? $history_arr[$awb_number]['edd'] : '';

        if (!empty($edd_time)) {
            $this->update($shipment->id, array('edd' => strtotime($edd_time)));
        }

        $parent_save[] = array(
            'awb_number' => $awb_number,
            'event_time' => $history_arr[$awb_number]['parent_event_time'],
            'status_code' => $history_arr[$awb_number]['status_code'],
            'location' => $history_arr[$awb_number]['current_location'],
            'message' => $history_arr[$awb_number]['message'],
            'status' => $history_arr[$awb_number]['status'],
            'ship_status' => $history_arr[$awb_number]['shipment_status'],
            'rto_awb' => !empty($awb_history['rto_awb']) ? $awb_history['rto_awb'] : '',
        );

        //insert fresh data in the table
        if (!empty($parent_save)) {
            $this->CI->tracking_lib->batchInsert($parent_save);
        }

        if ($shipment->ship_status == 'cancelled' || $shipment->ship_status == 'lost' || $shipment->ship_status == 'damaged') {
            return false;
        }

        $history = array();
        $history = $history_arr[$awb_number];
        $history['shipment_status'] = $history_arr[$awb_number]['shipment_status'];


        if (!empty($history['history']))
            unset($history['history']);

        $save_shipment_tracking = array(
            'shipment_id' => $shipment->id,
            'pickup_time' => (!empty($history['pickup_time'])) ? $history['pickup_time'] : '',
            'delivered_time' => (!empty($history['delivered_time'])) ? $history['delivered_time'] : '',
            'weight' => (!empty($history['weight'])) ? $history['weight'] : 0,
            'shipment_status' => (!empty($history['shipment_status'])) ? $history['shipment_status'] : '',
            'expected_delivery_date' => (!empty($history['expected_delivery_date'])) ? $history['expected_delivery_date'] : '',
            'reached_at_destination_hub' => (!empty($history['reached_at_destination_hub'])) ? $history['reached_at_destination_hub'] : '',
            'ofd_attempt_1_date' => (!empty($history['ofd_attempt_1_date'])) ? $history['ofd_attempt_1_date'] : '',
            'ofd_attempt_2_date' => (!empty($history['ofd_attempt_2_date'])) ? $history['ofd_attempt_2_date'] : '',
            'ofd_attempt_3_date' => (!empty($history['ofd_attempt_3_date'])) ? $history['ofd_attempt_3_date'] : '',
            'last_attempt_date' => (!empty($history['last_attempt_date'])) ? $history['last_attempt_date'] : '',
            'total_ofd_attempts' => (!empty($history['total_ofd_attempts'])) ? $history['total_ofd_attempts'] : 0,
            'rto_mark_date' => (!empty($history['rto_mark_date'])) ? $history['rto_mark_date'] : 0,
            'rto_delivered_date' => (!empty($history['rto_delivered_date'])) ? $history['rto_delivered_date'] : 0,
            'last_ndr_reason' => (!empty($history['last_ndr_reason'])) ? $history['last_ndr_reason'] : 0,
            'last_ndr_date' => (!empty($history['last_ndr_date'])) ? $history['last_ndr_date'] : 0,
        );

        if ($rto_tracking) {
            $save_shipment_tracking = array(
                'shipment_id' => $shipment->id,
                'rto_mark_date' => (!empty($history['rto_mark_date'])) ? $history['rto_mark_date'] : ((!empty($history['pickup_time'])) ? $history['pickup_time'] : 0),
                'rto_delivered_date' => (!empty($history['rto_delivered_date'])) ? $history['rto_delivered_date'] : ((!empty($history['delivered_time'])) ? $history['delivered_time'] : 0),
            );
        }
        $this->CI->tracking_lib->createUpdateShipmentTracking($shipment->id, $save_shipment_tracking);

        do_action('shipping.status', $shipment->id, $save[0]);

        return true;
    }

    function saveTrackingStatus($status = false)
    { //single status
        if (empty($status['awb']))
            return false;

        $shipment = $this->getByAWB($status['awb']);

        if (empty($shipment))
            return false;

        $save = array(
            'awb_number' => $status['awb'],
            'event_time' => $status['event_time'],
            'status_code' => $status['status_code'],
            'location' => $status['location'],
            'message' => $status['message'],
            'status' => $status['status'],
            'ship_status' => $status['ship_status'],
            'rto_awb' => !empty($status['rto_awb']) ? $status['rto_awb'] : '',
        );

        $this->CI->load->library('tracking_lib');

        $this->CI->tracking_lib->deleteByAWBEventTime($save['awb_number'], $save['event_time']);

        $this->CI->tracking_lib->insert($save);
        //return true;


        $this->CI->load->library('tracking_lib');
        $tracking_history  =  $this->CI->tracking_lib->getByAWB($status['awb']);
        //pr($tracking_history);
        if (!empty($tracking_history)) {
            $status_wise_logs = array();
            foreach ($tracking_history as $th) {
                $status_wise_logs[strtolower($th->ship_status)][] = (array)$th;
            }
            //pr($status_wise_logs, true);

            $shipment_update = array();
            $shipment_update['shipment_status'] = $status['status'];
            $shipment_update['shipment_id'] = $shipment->id;

            foreach ($status_wise_logs as $sw_key => $s_w_l) {
                switch ($sw_key) {
                    case 'in transit':
                        $transit_logs = $s_w_l;
                        array_multisort(array_column($transit_logs, 'event_time'), SORT_ASC, $transit_logs);
                        $shipment_update['pickup_time'] = $transit_logs[0]['event_time'];
                        break;
                    case 'out for delivery':
                        $ofd_logs = $s_w_l;
                        $shipment_update['total_ofd_attempts'] = count($ofd_logs);
                        array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                        $i = 0;
                        foreach ($ofd_logs as $of_key => $of_log) {
                            if ($of_key <= 2)
                                $shipment_update['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                            $shipment_update['last_attempt_date'] = $of_log['event_time'];
                        }
                        break;
                    case 'delivered':
                        $delivered_logs = $s_w_l;
                        array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
                        $shipment_update['delivered_time'] = $delivered_logs[0]['event_time'];
                        break;
                    case 'exception':
                        $exception_logs = $s_w_l;
                        array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                        $shipment_update['last_ndr_date'] = $exception_logs[0]['event_time'];
                        $shipment_update['last_ndr_reason'] = $exception_logs[0]['message'];
                        break;
                    case 'rto in transit':
                        $rto_logs = $s_w_l;
                        array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                        $shipment_update['rto_mark_date'] = $rto_logs[0]['event_time'];
                        break;
                    case 'rto delivered':
                        $rto_d_logs = $s_w_l;
                        array_multisort(array_column($rto_d_logs, 'event_time'), SORT_ASC, $rto_d_logs);
                        $shipment_update['rto_delivered_date'] = $rto_d_logs[0]['event_time'];
                        break;
                }
            }

            $this->CI->tracking_lib->createUpdateShipmentTracking($shipment->id, $shipment_update);
        }

        if ($shipment->ship_status == 'cancelled' || $shipment->ship_status == 'delivered' || $shipment->ship_status == 'lost' || $shipment->ship_status == 'damaged' || $status['ship_status'] == 'pending pickup')
            return false;

        $view_status = $save['ship_status'];

        do_action('shipping.status', $shipment->id, $save);

        return true;
    }

    function getTrackingData($awb_number = false, $is_rto = false, $user_id = false)
    { //get data for tracking
        if (!$awb_number)
            return false;

        $shipment = false;
        // Check for MPS number
        $this->CI->db->select('awb_number');
        $this->CI->db->where('mps_number', $awb_number);
        $this->CI->db->limit(1);
        $q = $this->CI->db->get('order_mps');
        $mps_number = $q->row();

        if (!empty($mps_number)) {
            $awb_number = $mps_number->awb_number;
        } else {
            $awb_number = $awb_number;
        }

        if ($is_rto)
            $shipment = $this->getByRtoAWB($awb_number, $user_id);
        else
            $shipment = $this->getByAWB($awb_number, $user_id);

        if (empty($shipment))
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        //get courier data
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        //get tracking data
        $this->CI->load->library('tracking_lib');
        $tracking = $this->CI->tracking_lib->getByAWB($awb_number);

        //get company details
        $this->CI->load->library('profile_lib');
        $company = $this->CI->profile_lib->getCompanyByUserID($order->user_id);

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->profile_lib->getByID($order->user_id);

        $return = array(
            'order' => $order,
            'shipment' => $shipment,
            'courier' => $courier,
            'tracking' => $tracking,
            'company' => $company,
            'user' => $user,
            'awb_number' => $awb_number
        );

        return (object) $return;
    }

    function markChannelOrderFulfill($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment))
            return false;

        if(empty($shipment->awb_number) || strlen(trim($shipment->awb_number)) < 4)
            return false;

        if ((int)$shipment->channel_fulfilled != 0)
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if (empty($order)) {
            $update = array(
                'fulfillment_error' => 'Order Not Found',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        if (empty($order->channel_id)) {
            $update = array(
                'fulfillment_error' => 'Unable To Fullfill Custom Order',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);

        if (empty($channel)) {
            $update = array(
                'fulfillment_error' => 'Invalid Channel ID',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        if((int)$channel->auto_fulfill != 1)
        {
            $update = array(
                'fulfillment_error' => 'Fulfillment Disabled For This Channel',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('apps/aftership_lib');
        $aftership_data = $this->CI->aftership_lib->getByUserID($shipment->user_id);

        $trk_subdomain = false;
        if (!empty($aftership_data)) {
            if (!empty($aftership_data->subdomain)) {
                $trk_subdomain = strtolower($aftership_data->subdomain);
            }
        }

        $fulfilled = false;
        $fulfilled_error = false;
        
        switch (strtolower($channel->channel)) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel->id
                );

                // if($channel_id == '2415'){

                //     $load_name = 'shopify_' . $channel->id;
                //     $this->CI->load->library('channels/shopifyupdated', $config, $load_name);

                //     if (!$fulfilled = $this->CI->{$load_name}->fulfill_order($order->api_order_id, $courier->name, $shipment->awb_number, $trk_subdomain)) {
                //         $fulfilled_error = $this->CI->{$load_name}->get_error();
                //     }

                // }else{

                    $load_name = 'shopify_' . $channel->id;
                    $this->CI->load->library('channels/shopify', $config, $load_name);

                    if (!$fulfilled = $this->CI->{$load_name}->fulfill_order($order->api_order_id, $courier->name, $shipment->awb_number, $trk_subdomain)) {
                        $fulfilled_error = $this->CI->{$load_name}->get_error();
                    }

                // }

                
                break;
            case 'kartrocket':
                $config = array(
                    'channel_id' => $channel->id
                );
                $this->CI->load->library('channels/kartrocket');
                $kartrocket = new Kartrocket($config);

                if (!$fulfilled = $kartrocket->fulfill_order($order->api_order_id, $courier->name, $shipment->awb_number)) {
                    $fulfilled_error = $kartrocket->get_error();
                }
                break;
            case 'woocommerce':
                $config = array(
                    'channel_id' => $channel->id
                );
                $this->CI->load->library('channels/woocommerce');
                $woocommerce = new Woocommerce($config);

                if (!$fulfilled = $woocommerce->fulfill_order($order->api_order_id, $shipment->ship_status, $shipment->awb_number)) {
                    $fulfilled_error = $woocommerce->get_error();
                }
                break;  
            default:
                return false;
        }

        if ($fulfilled) {
            $update = array(
                'fulfillment_error' => 'fulfilled',
                'channel_fulfilled' => '1',
            );
        } else {
            $update = array(
                'fulfillment_error' => $fulfilled_error,
                'channel_fulfilled' => '2',
            );
        }
        $this->update($shipment_id, $update);

        return true;
    }

    function markChannelOrderFulfillNew($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment))
            return false;

        if(empty($shipment->awb_number) || strlen(trim($shipment->awb_number)) < 4)
            return false;

        if ((int)$shipment->channel_fulfilled != 0)
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if (empty($order)) {
            $update = array(
                'fulfillment_error' => 'Order Not Found',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        if (empty($order->channel_id)) {
            $update = array(
                'fulfillment_error' => 'Unable To Fullfill Custom Order',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);

        if (empty($channel)) {
            $update = array(
                'fulfillment_error' => 'Invalid Channel ID',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        if((int)$channel->auto_fulfill != 1)
        {
            $update = array(
                'fulfillment_error' => 'Fulfillment Disabled For This Channel',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('apps/aftership_lib');
        $aftership_data = $this->CI->aftership_lib->getByUserID($shipment->user_id);

        $trk_subdomain = false;
        if (!empty($aftership_data)) {
            if (!empty($aftership_data->subdomain)) {
                $trk_subdomain = strtolower($aftership_data->subdomain);
            }
        }

        $fulfilled = false;
        $fulfilled_error = false;
        
        $myfile = fopen("test1.txt", "a") or die("Unable to open file!");
        
        fwrite($myfile, print_r(PHP_EOL, true));
        fwrite($myfile, print_r("====== Channel ID ".$channel->id."====== Ship ID ".$shipment_id."======= AWB ".$shipment->awb_number."=============", true));
        
        switch (strtolower($channel->channel)) {
            case 'shopify':
                fwrite($myfile, print_r("In Shopify", true));
                $config = array(
                    'channel_id' => $channel->id
                );

                $load_name = 'shopify_' . $channel->id;
                $this->CI->load->library('channels/shopify', $config, $load_name);

                if (!$fulfilled = $this->CI->{$load_name}->fulfill_order($order->api_order_id, $courier->name, $shipment->awb_number, $trk_subdomain)) {
                    $fulfilled_error = $this->CI->{$load_name}->get_error();
                }
                break;
            case 'kartrocket':
                fwrite($myfile, print_r("In kartrocket", true));
                $config = array(
                    'channel_id' => $channel->id
                );
                $this->CI->load->library('channels/kartrocket');
                $kartrocket = new Kartrocket($config);

                if (!$fulfilled = $kartrocket->fulfill_order($order->api_order_id, $courier->name, $shipment->awb_number)) {
                    $fulfilled_error = $kartrocket->get_error();
                }
                break;
            case 'woocommerce':
                fwrite($myfile, print_r("In woocommerce", true));
                $config = array(
                    'channel_id' => $channel->id
                );
                $this->CI->load->library('channels/woocommerce');
                $woocommerce = new Woocommerce($config);

                if (!$fulfilled = $woocommerce->fulfill_order($order->api_order_id, $shipment->ship_status, $shipment->awb_number)) {
                    $fulfilled_error = $woocommerce->get_error();
                }
                break;
            default:
                return false;
        }
        fclose($myfile);

        if ($fulfilled) {
            $update = array(
                'fulfillment_error' => 'fulfilled',
                'channel_fulfilled' => '1',
            );
        } else {
            $update = array(
                'fulfillment_error' => $fulfilled_error,
                'channel_fulfilled' => '2',
            );
        }
        $this->update($shipment_id, $update);

        return true;
    }

    function pushWordpressMultipleStatus($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment))
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        if (empty($order) || empty($order->api_order_id))
            return false;

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);


        if (empty($channel) || $channel->auto_fulfill != '1' || strtolower($channel->channel) != 'woocommerce') {
            return false;
        }

        $ship_status = strtolower(str_replace(' ', '_', $shipment->ship_status));

        if (!empty($shipment->woocommerce_push)) {
            $shipment->woocommerce_push = json_decode($shipment->woocommerce_push);

            if (!empty($shipment->woocommerce_push->{$ship_status}) && $shipment->woocommerce_push->{$ship_status} == '1')
                return false;
        } else {
            $shipment->woocommerce_push = new stdClass();
        }

        $config = array(
            'channel_id' => $channel->id
        );
        $this->CI->load->library('channels/woocommerce');
        $woocommerce = new Woocommerce($config);

        if ($woocommerce->fulfill_order($order->api_order_id, $shipment->ship_status, $shipment->awb_number))
            return false;

        $shipment->woocommerce_push->{$ship_status} = '1';

        $update = array(
            'woocommerce_push' => json_encode($shipment->woocommerce_push),
        );

        $this->update($shipment_id, $update);

        return true;
    }

    function markChannelOrderPaid($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment))
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if (empty($order))
            return false;

        if (strtolower($order->order_payment_type) != 'cod')
            return false;

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);

        if (empty($channel) || $channel->auto_cod_paid != '1')
            return false;

        switch (strtolower($channel->channel)) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel->id
                );

                // if($channel_id == '2415'){

                //     $this->CI->load->library('channels/shopifyupdated');
                //     $shopify = new Shopify($config);

                //     $shopify->codMarkAsPaid($order->api_order_id);

                // }else{
                    $this->CI->load->library('channels/shopify');
                    $shopify = new Shopify($config);
    
                    $shopify->codMarkAsPaid($order->api_order_id);
                // }

                
                break;
            default:
                return false;
        }

        return true;
    }

    function cancelShipment($shipment_id = false, $user_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment)) {
            $this->error = 'Shipment not available';
            return false;
        }

        if ($shipment->order_type == 'cargo') {
            if (!$this->cancelCargoShipment($shipment_id, $user_id)) {
                $this->error = !empty($this->get_error()) ? $this->get_error() : 'Unable to cancel';
                return false;
            }
            return true;
        }

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if ($order->order_payment_type == 'reverse') // check order is forward and reverse
        {
            if (empty($order) || $order->user_id != $user_id) {
                $this->error = 'No Records Found';
                return false;
            }

            if (!in_array(strtolower($shipment->ship_status), array('new', 'booked', 'pending pickup'))) {
                $this->error = 'Unable to cancel';
                return false;
            }

            $update = array(
                'ship_status' => 'cancelled'
            );

            $this->update($shipment_id, $update); //update shipment

            //update order
            $update_order = array(
                'fulfillment_status' => 'new',
            );

            $this->CI->orders_lib->update($order->id, $update_order);

            $this->CI->load->library('wallet_lib');
            //refund the courier fees
            if ($shipment->courier_fees > 0) {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($shipment->courier_fees);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('Freight charges reversed for cancelled shipment');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('freight');
                //revert the fees
                $wallet->creditDebitWallet();
                $this->CI->shipping_lib->update($shipment_id, array('fees_refunded' => '1'));
            }

            //refund the COD fees
            if ($shipment->cod_fees > 0) {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($shipment->cod_fees);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('COD charges reversed for cancelled shipment');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('cod');
                //revert the fees
                $wallet->creditDebitWallet();
            }
            do_action('shipping.cancelled', $shipment->id);
        } else {
            if (empty($order) || $order->user_id != $user_id) {
                $this->error = 'No Records Found';
                return false;
            }

            if (!in_array(strtolower($shipment->ship_status), array('new', 'booked', 'pending pickup'))) {
                $this->error = 'Unable to cancel';
                return false;
            }

            $update = array(
                'ship_status' => 'cancelled'
            );

            $this->update($shipment_id, $update); //update shipment

            //update order
            $update_order = array(
                'fulfillment_status' => 'new',
            );

            $this->CI->orders_lib->update($order->id, $update_order);

            $this->CI->load->library('wallet_lib');
            //refund the courier fees
            if ($shipment->courier_fees > 0) {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($shipment->courier_fees);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('Freight charges reversed for cancelled shipment');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('freight');
                //revert the fees
                $wallet->creditDebitWallet();
                $this->CI->shipping_lib->update($shipment_id, array('fees_refunded' => '1'));
            }

            //refund the COD fees
            if ($shipment->cod_fees > 0) {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($shipment->cod_fees);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('COD charges reversed for cancelled shipment');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('cod');
                //revert the fees
                $wallet->creditDebitWallet();
            }
            do_action('shipping.cancelled', $shipment_id);
        }

        return true;
    }

    function cancelShipmentAtcourier($shipment_id = false)
    {
        if (!$shipment_id) {
            $this->error = 'Invalid ID';
            return false;
        }

        if (!$shipment = $this->getByID($shipment_id)) {
            $this->error = 'Invalid Shipment';
            return false;
        }

        // if ($shipment->ship_status != 'cancelled') {
        //     $this->error = 'Shipment is not cancelled';
        //     return false;
        // }

        $awb_number = $shipment->awb_number;

        if (empty($awb_number))
            return false;

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($shipment->user_id);
        if (empty($user))
            return false;

        if ($user->is_franchise == 'yes') {
            //get courier details

            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($shipment->courier_id);
            if (strtolower($courier->order_type) == 'cargo') {
                $this->CI->load->library('shipping/xpressbees_cargo_beta');
                $xb = new Xpressbees_cargo_beta(array('mode' => 'franchise', 'courier' => $courier));
                $cleared = $xb->cancelAWB($awb_number, $user);
            } else {
                $this->CI->load->library('shipping/xpressbees_new_beta');
                $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier' => $courier));
                $cleared = $xb->cancelAWB($awb_number);
            }
            // $this->CI->load->library('courier_lib');
            // $courier = $this->CI->courier_lib->getByID($shipment->courier_id);
            // if($user->id == '6046'){
            // $this->CI->load->library('shipping/xpressbees_new_beta');
            // $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier' => $courier));
            // $cleared = $xb->cancelAWB($awb_number);
            // }else{
            //     $this->CI->load->library('shipping/xpressbees_new');
            //     $xb = new Xpressbees_new(array('mode' => 'franchise', 'courier' => $courier));
            //     $cleared = $xb->cancelAWB($awb_number);
            // }
        } else {
            switch ($shipment->courier_id) {
                case '1': //XpressBees Wallet Surface
                    $this->CI->load->library('shipping/xpressbees');
                    $xb = new Xpressbees(array('mode' => 'surface'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;

                case '8': //XpressBees Reverse Surface
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => 'surface'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;

                case '6': //XpressBees Wallet Air
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => 'air'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;
                
                case '12298': //XpressBees Wallet 1 kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '1_kg'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;

                case '2': //XpressBees Wallet 2Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '2_kg'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;

                case '3': //XpressBees Wallet 5Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '5_kg'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;

                case '4': //XpressBees Wallet 10Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '10_kg'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;

                case '5': //XpressBees Wallet 20Kg
                    $this->CI->load->library('shipping/xpressbees_new');
                    $xb = new Xpressbees_new(array('mode' => '20_kg'));
                    $cleared = $xb->cancelAWB($awb_number);
                    break;
            }
        }

        return true;
    }

    function savePickupTime($shipment_id = false)
    {

        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);

        //no shipment
        if (!$shipment)
            return false;

        //shipment is already in transit
        if (in_array($shipment->ship_status, array('in transit')))
            return false;

        //shipment status is not booked or pending pickup
        if (!in_array($shipment->ship_status, array('booked', 'pending pickup')))
            return false;

        //shipment have pickup time 
        if (!empty($shipment->pickup_time))
            return false;

        $update = array(
            'pickup_time' => time(),
        );

        $this->update($shipment_id, $update);

        return true;
    }

    function saveDeliveredTime($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);

        //no shipment
        if (!$shipment)
            return false;

        //shipment is already delivered
        if (in_array($shipment->ship_status, array('delivered')))
            return false;

        //shipment have delivered time
        if (!empty($shipment->delivered_time))
            return false;

        $update = array(
            'delivered_time' => time(),
        );

        $this->update($shipment_id, $update);

        return true;
    }

    function getAPIShipments($filters = array())
    {
        $return = array();
        $shipments = $this->fetchAPIShipments($filters);

        if (!empty($shipments)) {
            foreach ($shipments as $shipment) {
                $return[] = array(
                    'id' => $shipment->id,
                    'order_id' => $shipment->order_id,
                    'order_number' => $shipment->order_number,
                    'created' => date('Y-m-d', $shipment->created),
                    'awb_number' => $shipment->awb_number,
                    'courier_id' => $shipment->courier_id,
                    'warehouse_id' => $shipment->warehouse_id,
                    'rto_warehouse_id' => $shipment->rto_warehouse_id,
                    'status' => $shipment->ship_status,
                    'shipment_info' => $shipment->shipment_info_1,
                );
            }
        }
        return $return;
    }

    function cancelUnshipped($user_id = false, $filter = array())
    {
        if (!$user_id)
            return false;

        //fetch unshipped shipments

        $shipments = $this->fetchUnshipped($user_id, $filter);

        if (empty($shipments))
            return false;

        foreach ($shipments as $shipment) {
            $this->cancelShipment($shipment->id, $user_id);
        }

        return true;
    }

    function sendInTransitSMS($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $shipment = $this->getShipmentByID($shipment_id);

        if (empty($shipment) || $shipment->in_transit_sms == '1')
            return false;


        if (strtolower($shipment->order_payment_type) == 'reverse')
            return false;

        if ($shipment->shipment_created < 1580275624)
            return false;

        $this->CI->load->library('apps/aftership_lib');
        $aftership_data = $this->CI->aftership_lib->getByUserID($shipment->user_id);

        $shipment->subdomain = '';
        if (!empty($aftership_data)) {

            if ($aftership_data->send_sms == '0')
                return false; //sms disabled


            if ($aftership_data->sms_from_name != '') {
                $shipment->company_name = $aftership_data->sms_from_name;
            }

            if ($aftership_data->from_name_channel == '1' && $shipment->channel_id > 0) {
                //if channel vailable
                $this->CI->load->library('channels_lib');
                $channel = $this->CI->channels_lib->getByID($shipment->channel_id);
                if (!empty($channel)) {
                    $shipment->company_name = $channel->channel_name;
                }
            }

            if (!empty($aftership_data->subdomain)) {
                $shipment->subdomain = strtolower($aftership_data->subdomain);
            }
        }


        $this->data['shipment'] = $shipment;



        $sms_content = $this->CI->load->view('sms/in_transit', $this->data, true);

        $this->CI->load->library('sms');
        $sms = new sms();
        $sms->send_sms($shipment->shipping_phone, $sms_content);

        $update = array(
            'in_transit_sms' => '1'
        );
        $this->update($shipment_id, $update);

        return true;
    }

    function routeProcessingShipment($shipment_id = false, $is_api_shipment = false)
    {
        if (!$shipment_id)
            return false;

        $record = $this->getProcessingShipmentsByID($shipment_id);

        if (empty($record))
            return false;

        if ($record->ship_status != 'new' || !empty($record->awb_number))
            return false;

        $this->CI->load->library('warehouse_lib');
        $this->CI->load->library('orders_lib');


        $warehouse = $this->CI->warehouse_lib->getByID($record->warehouse_id);


        $products = $this->CI->orders_lib->getOrderProductsGrouped($record->id);

        $allocation = new Allocation_lib($is_api_shipment);

        $allocation->setUserID($record->user_id);

        $skip_couriers = array();

        if (!empty($record->allocation_skip_courier)) {
            $s_cs = explode(',', $record->allocation_skip_courier);
            $skip_couriers = array_merge($skip_couriers, $s_cs);
        }
        $skip_couriers[] = $record->courier_id;

        foreach ($skip_couriers as $skip)
            $allocation->setSkipCourier($skip);


        $allocation->setProductName(!empty($products->product_name) ? $products->product_name : '');
        $allocation->setProductSKU(!empty($products->product_sku) ? $products->product_sku : '');

        $allocation->setPaymentMode($record->order_payment_type);
        $allocation->setOrderAmount($record->order_amount);

        $allocation->setPickupPincode($warehouse->zip);
        $allocation->setDeliveryPincode($record->shipping_zip);

        $allocation->setWeight($record->package_weight);
        $allocation->setLength($record->package_length);
        $allocation->setBreadth($record->package_breadth);
        $allocation->setHeight($record->package_height);

        $rule_courier_id = $allocation->getRuleBasedCourier();

        if (!$rule_courier_id)
            return false;

        $update = array(
            'courier_id' => $rule_courier_id,
            'allocation_skip_courier' => implode(',', $skip_couriers),
        );

        $this->update($record->shipment_id, $update);

        if ($is_api_shipment) {
            return $rule_courier_id;
        }

        do_action('shipping.new', $record->shipment_id, $rule_courier_id);

        return true;
    }

    function autoInvoice($shipment_ids = false, $format = 'thermal', $user_id = false, $inovice_type = false)
    {
       
        ini_set("pcre.backtrack_limit", "5000000");
        if (empty($shipment_ids))
            return false;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);


        $shipment_data = array();
        foreach ($shipment_ids as $shipment_id) {
            if($inovice_type == 'b2ch'){
                $order = $this->getB2chInvoiceData($shipment_id,$inovice_type);
            }else{
                $order = $this->getInvoiceData($shipment_id);
            }
            if (!in_array($order->shipment_details->ship_status, array('cancelled', 'new')))
                $shipment_data[] = $order;
        }

        if (empty($shipment_data))
            return false;

            
          
        $slip_type = 'order_slip_b2b';
        if ((!empty($shipment_data[0]->order->business_type) && $shipment_data[0]->order->business_type == 'b2c') || (empty($shipment_data[0]->order->business_type) && $shipment_data[0]->order->order_type == 'ecom')) {
            $slip_type = 'order_slip_b2c';
        } else if ((!empty($shipment_data[0]->order->business_type) && $shipment_data[0]->order->business_type == 'cargo') || (empty($shipment_data[0]->order->business_type) && $shipment_data[0]->order->order_type == 'cargo')) {
            $slip_type = 'cargo_slip';
        } else if ((!empty($shipment_data[0]->order->business_type) && $shipment_data[0]->order->business_type == 'b2c_heavy') || (empty($shipment_data[0]->order->business_type) && $shipment_data[0]->order->order_type == 'ecom')) {
            $slip_type = 'order_slip_b2ch';
        }
// echo "---".$inovice_type;
//         pr($shipment_data,1);

        $pdf_content = $this->CI->load->view('shipping/' . $slip_type, array('shipments' => $shipment_data, 'format' => $format), true);
        $mpdf->SetHTMLFooter('<p style="font-size:14px;text-align:center;">This is a computer generated invoice no signature is required.</p>');
        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');


        $directory = 'assets/tmp/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'order_invoice');
        unlink($directory . $file_name);

        return $aws_file_name;

    }

    function getInvoiceData($shipment_id = false)
    {
        $this->CI->load->library('shipping_lib');
        if (!$shipment = $this->CI->shipping_lib->getByID($shipment_id))
            return false;

        $shimmentDetails = array();

        $this->CI->load->library('orders_lib');
        //  $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDate($shipment->user_id, $shipment_id);
        $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDatee($shipment->user_id, $shipment_id, $shipment->order_id, $shipment->created);

        $order = $this->CI->orders_lib->getByID($shipment->order_id);


        $products = $this->CI->orders_lib->getOrderProducts($order->id);
     

        // $products = $this->CI->orders_lib->getOrderProductsWithGst($order->id,$shipment->user_id);

        $this->CI->load->config('pincodes');

        $this->gst_state_codes = $this->CI->config->item('gst_state_codes');
        $pincode_states = $this->CI->config->item('pincode_states');

        $destination_two_digit = substr($order->shipping_zip, 0, 2);
        $destination_state = isset($pincode_states[$destination_two_digit]) ? $pincode_states[$destination_two_digit] : false;
        $destination_state_code = array_search(strtolower($destination_state), $this->gst_state_codes);

        $this->origin_state_code = false;
        $this->origin_state = false;
        $warehouse = $consigner_details = $user = false;
        if (!empty($shipment)) {
            $this->CI->load->library('profile_lib');
            $companyDetails = $this->CI->profile_lib->getCompanyByUserID($order->user_id);

            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

            $this->CI->load->library('warehouse_lib');
            if ($shipment->warehouse_id == '0') {
                $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
            } else {
                $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
            }

            if (!empty($warehouse->gst_number)) {
                $gst_state = substr($warehouse->gst_number, 0, 2);
                $this->origin_state_code = $gst_state;
                $this->origin_state = array_key_exists($this->origin_state_code, $this->gst_state_codes) ? $this->gst_state_codes[$this->origin_state_code] : '';
            } else {
                $gst_state = array_search(strtolower($warehouse->state), $this->gst_state_codes);
                if ($gst_state) {
                    $this->origin_state_code = $gst_state;
                    $this->origin_state = $warehouse->state;
                }
            }

            //get consigner
            //$this->CI->load->library('consigner_details_lib');
            //$consigner_details = $this->CI->consigner_details_lib->getConsignerByOrderId($order->id, $order->user_id);

            $this->CI->load->library('customer_lib');
            $consigner_details = $this->CI->customer_lib->getUserAndWarehouseByID($order->customer_id);

            $this->CI->load->library('user_lib');
            $user = $this->CI->user_lib->getByID($order->user_id);
        }

        $product_order = array();
        $prod = array();
        if (!empty($products)) {
            foreach ($products as $key => $value) {
                $prod['id'] = $value->id;
                $prod['order_id'] = $value->order_id;
                $prod['product_id'] = !empty($value->product_id) ? $value->product_id : '';
                $prod['product_name'] = $value->product_name;
                $prod['product_qty'] = $value->product_qty;
                $prod['product_sku'] = $value->product_sku;
                $prod['product_price'] = $value->product_price;
                $prod['product_lbh_unit'] = $value->product_lbh_unit;
                $prod['length'] = $value->product_length;
                $prod['breadth'] = $value->product_breadth;
                $prod['height'] = $value->product_height;
                $prod['product_weight_unit'] = $value->product_weight_unit;
                $prod['product_weight'] = $value->product_weight;
                $prod['weight'] = $value->product_weight;
                $prod['igst'] = 0;
                $prod['hsn_code'] = $value->product_hsn_code;

                if (!empty($value->product_sku)) {
                    $product = $this->CI->orders_lib->getOrderProductsWith($value->product_sku, $order->user_id, "product_sku");
                    if (!empty($product)) {
                        $prod['length'] = $product->length;
                        $prod['breadth'] = $product->breadth;
                        $prod['height'] = $product->height;
                        $prod['weight'] = $product->weight;
                        $prod['igst'] = $product->igst;
                        $prod['hsn_code'] = $product->hsn_code;
                        $product_order[$key] = (object)$prod;
                        continue;
                    }
                }
                if (!empty($value->product_name)) {
                    $product = $this->CI->orders_lib->getOrderProductsWith($value->product_name, $order->user_id, "product_name");
                    if (!empty($product)) {
                        $prod['length'] = $product->length;
                        $prod['breadth'] = $product->breadth;
                        $prod['height'] = $product->height;
                        $prod['weight'] = $product->weight;
                        $prod['igst'] = $product->igst;
                        $prod['hsn_code'] = $product->hsn_code;
                        $product_order[$key] = (object)$prod;
                        continue;
                    }
                }
                $product_order[$key] = (object)$prod;
            }
        }

        $shimmentDetails['awb_number'] = $shipment->awb_number;
        $shimmentDetails['parent_awb_number'] = $shipment->parent_awb_number;
        $shimmentDetails['ship_status'] = $shipment->ship_status;
        $shimmentDetails['origin_state_code'] = $this->origin_state_code;
        $shimmentDetails['origin_state'] = $this->origin_state;
        $shimmentDetails['destination_state_code'] = $destination_state_code;
        $shimmentDetails['destination_state'] = $destination_state;

        $shimmentDetails['invoice_date'] = $invoiceDate->created;
        $shimmentDetails['invoice_number'] = $invoiceDate->invoice_number;

        $shimmentDetails['total_fees'] = $shipment->total_fees;
        $shimmentDetails['charged_weight'] = $shipment->calculated_weight;
        $shimmentDetails['updated_charges'] = $shipment->updated_charges;
        $shimmentDetails['charges'] = !empty($shipment->cargo_charges) ? json_decode($shipment->cargo_charges) : '';

        $return = array(
            'order' => $order,
            'products' => $product_order,
            'warehouse' => $warehouse,
            'courier' => $courier,
            'company_details' => $companyDetails,
            'consigner_details' => $consigner_details,
            'user' => $user,
            'shipment_details' => (object)$shimmentDetails
        );

        return (object) $return;
    }

    function cancelCargoShipment($shipment_id = false, $user_id = false)
    {
        
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment)) {
            $this->error = 'Shipment not available';
            return false;
        }

        if ($shipment->order_type == 'ecom') {
            if (!$this->cancelShipment($shipment_id, $user_id)) {
                return false;
            }
            return true;
        }

        if (!in_array(strtolower($shipment->ship_status), array('new', 'booked', 'pending pickup'))) {
            $this->error = 'Unable to cancel';
            return false;
        }

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if (empty($order) || $order->user_id != $user_id) {
            $this->error = 'No Records Found';
            return false;
        }

     /*   $update = array(
            'ship_status' => 'cancelled'
        );

        $this->update($shipment_id, $update); //update shipment

        //update order
        $update_order = array(
            'fulfillment_status' => 'new',
        );

        $this->CI->orders_lib->update($order->id, $update_order);

        $mps_shipments = $this->getShipmentsByParentAWBNo($shipment->awb_number);
        if (!empty($mps_shipments)) {
            $update = array(
                'ship_status' => 'cancelled'
            );
            $this->CI->shipping_lib->updateMPSByParentAWBNo($shipment->awb_number, $update); //update MPS AWB shipment
        }

        $this->CI->load->library('wallet_lib');
        //refund the courier fees
        if ($shipment->courier_fees > 0 && $shipment->fees_refunded != '1') {
            $wallet = new Wallet_lib(array('user_id' => $order->user_id));
            $wallet->setAmount($shipment->courier_fees);
            $wallet->setTransactionType('credit');
            $wallet->setNotes('Freight charges reversed for cancelled shipment');
            $wallet->setRefID($shipment_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('freight');
            //revert the fees
            $wallet->creditDebitWallet();

            $this->CI->shipping_lib->update($shipment_id, array('fees_refunded' => '1'));
        }

        //refund the COD fees
        if (($shipment->cod_fees > 0) && ($shipment->fees_refunded != '1')) {
            $wallet = new Wallet_lib(array('user_id' => $order->user_id));
            $wallet->setAmount($shipment->cod_fees);
            $wallet->setTransactionType('credit');
            $wallet->setNotes('COD charges reversed for cancelled shipment');
            $wallet->setRefID($shipment_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('cod');
            //revert the fees
            $wallet->creditDebitWallet();
        }

        if ($shipment->cargo_charges) {
            $cargo_charges =   json_decode($shipment->cargo_charges);
            if (($cargo_charges->oda_total) && ($cargo_charges->oda_total > 0)) {
                $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                $wallet->setAmount($cargo_charges->oda_total);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('ODA charges reversed for cancelled shipment');
                $wallet->setRefID($shipment_id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('freight');
                //revert the fees
                $wallet->creditDebitWallet();
            }
        }*/

        do_action('shipping.cancelled', $shipment_id);
       // $this->CI->shipping_lib->cancelShipmentAtcourier($shipment_id);

        return true;
    }

    function sendInTransitSMS_shipping($shipment_id = false)
    {

        if (!$shipment_id)
            return false;
        $shipment = $this->shipping_status_sms($shipment_id);

        if (empty($shipment) || $shipment->in_transit_sms == '1')
            return false;

        $this->CI->load->library('admin/user_lib');
        $user_data = $this->CI->user_lib->getByID($shipment->user_id);


        if (!empty($user_data)) {

            if ($user_data->send_sms == '0')
                return false; //sms disabled
        }

        if (strtolower($shipment->order_payment_type) == 'reverse')
            return false;



        if ($shipment->shipment_created < 1649097000)
            return false;

        $this->data['shipment'] = $shipment;

        $sms_content = $shipment;

        $this->CI->load->library('sms');
        $sms = new sms();

        // $sms->send_sms('8860524643', $sms_content);
        $sms->send_sms($shipment->shipping_phone, $sms_content);
        $update = array(
            'in_transit_sms' => '1'
        );
        $this->update($shipment_id, $update);

        return true;
    }


    //  rabinmq bulk upload fr order NY
    public function fr_bulk_order_ship_rmq($ship_id = false, $order_id = false)
    {
        $this->CI->load->model('orders_model');

        if (!$ship_id && $order_id)
            return false;


        // $order = $this->getByID($order_id);
        // echo "sss";  pr($order); die;
        if (!$awb_data = $this->CI->shipping_lib->processShipment($ship_id, true)) {
            //cancel order + shipment
            $this->error = $this->CI->shipping_lib->get_error();
            $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'cancelled'));
            $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
            return false;
        }

        $awb_data['shipment_id'] = $ship_id;

        // shipping charges not Found

        $shipment = $this->CI->shipping_lib->getByID($ship_id);
        if ($shipment) {
            $courier_fees = $shipment->courier_fees;
            if ($courier_fees <= 0) {
                $this->CI->shipping_lib->update($ship_id, array('ship_status' => 'new', 'message' => 'Shipping charges not found'));
                $this->CI->orders_model->updateFulfillmentStatus($order_id, 'new');
                return false;
            }
        }
    }

    function getFwdDestinationCode($courier_id = false, $picode = false){
 
             $this->CI->load->library('pincode_lib');
            if (!$courier_id && $picode)
                return false;
            
            $picodeFwdDCode = $this->CI->pincode_lib->checkPickupServiceByCourier($picode, $courier_id);

            if(!$picodeFwdDCode)
                return false;

            return $picodeFwdDCode->area_code;
            
    }

    function getFwdDestinationCodeFrranchise($pincode = false, $order_payment_type = false){

        $this->CI->load->library('franchise_pincode_lib');

        if (!$pincode && $order_payment_type)
            return false;
        
        $delivery_pincode_details = $this->CI->franchise_pincode_lib->checkPincodeServiceByCourier($pincode, '', $order_payment_type);

        if(!$delivery_pincode_details)
            return false;

        return $delivery_pincode_details->area_code;



    }

    /************************************B2ch Heavy Generated Awb**************************************/

    
    function processShipmentB2ch($shipment_id = array(), $generate_for_api = false)
    { 
        $awb_data = array();

        $awb_data = $this->generate_awb_b2ch($shipment_id);

        if (!empty($awb_data))
            return $awb_data;

        if (!$generate_for_api) {
            $this->routeProcessingShipment($shipment_id);
            return false;
        }
        while ($this->routeProcessingShipment($shipment_id, true)) {
            $awb_data = $this->generate_awb($shipment_id);
            if (!empty($awb_data))
                return $awb_data;
        }
        return $awb_data;
    }

    function generate_awb_b2ch($shipment_id = false)
    { 

        if (!$shipment_id) {
            $this->error = 'Invalid Shipment ID';
            return false;
        }
      //  get shipping details for this order
        $shipment = $this->getByID($shipment_id);

         // ebn number validation 
        if ($shipment->order_total_amount > 49999) {
            $ebn_number = $this->getEbnNumberByOrderId($shipment->order_id);
            
            if(empty($ebn_number)){
                $this->error = 'Ebn number is empty';
                return false;
            }

            $this->CI->load->library('customer_lib');
            $ebn_response = $this->CI->customer_lib->validateEbnThroughApi($ebn_number->ebill_number);
            if ((!$ebn_response->isValid) && $ebn_response->statusCode != '200') {
                $this->error = $ebn_response->ebnMessage;
                return false;
            }
        }

        if (empty($shipment)) {
            $this->error = 'Shipment Not Found';
            return false;
        }

        if ($shipment->awb_number != '') {
            $this->updateShipmentMessage($shipment_id, 'Already Booked');
            return false;
        }
        //get order details from db
        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
        if (empty($order)) {
            $this->updateShipmentMessage($shipment_id, 'Order Not Found');
            $this->error = 'Order Not Found';
            return false;
        }

        //get order product name
        $products = $this->CI->orders_lib->getOrderProductIds($shipment->order_product_id);
       
        if (empty($products)) {
            $this->updateShipmentMessage($shipment_id, 'Product Details Missing');
            $this->error = 'Product Details Missing';
            return false;
        }

        //check user wallet balance
        $this->CI->load->library('wallet_lib');

        if (!$this->CI->wallet_lib->checkUserCanShip($order->user_id)) {
            $this->updateShipmentMessage($shipment_id, 'Wallet balance is low');
            $this->error = 'Wallet balance is low';
            return false;
        }

        //get courier details
        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        if (empty($courier)) {
            $this->updateShipmentMessage($shipment_id, 'Invalid Courier');
            $this->error = 'Invalid Courier';
            return false;
        }

        if ($courier->status != '1') {
            $this->updateShipmentMessage($shipment_id, 'Courier Not Active');
            $this->error = 'Courier not active';
            return false;
        }

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        if (!empty($order->customer_id) && $shipment->warehouse_id != '0') {
            $this->CI->load->library('customer_lib');
            $warehouse = $this->CI->customer_lib->getByID($order->customer_id);
        } else if ($shipment->warehouse_id != '0') {
            $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
        } else {
            $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
        }
        if (empty($warehouse)) {
            if ((isset($warehouse->zip) && empty($warehouse->zip))  || (isset($warehouse->pincode) && empty($warehouse->pincode)))
                $this->error = 'Warehouse details missing';
            $this->updateShipmentMessage($shipment_id, 'Warehouse details Missing');
            return false;
        }

        $rto_warehouse = false;
        $is_rto_different = false;

        if ($shipment->rto_warehouse_id > 0 && $shipment->rto_warehouse_id != $shipment->warehouse_id) {
            $is_rto_different = true;
            $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
        }

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);

        $courier_shipment_id = 'XB/' . $shipment->id;
        $shipment_data = array(
            'order' => array(
                'id' => $order->id,
                'user_id' => $order->user_id,
                'seller_order_id' => $order->order_id,
                'payment_method' => strtolower($order->order_payment_type),
                'shipment_id' => $courier_shipment_id,
                'total' => $order->order_amount,
                'date' => $order->order_date,
                'weight' => (!empty($order->package_weight) && floor($order->package_weight / 500) >= 1) ? $order->package_weight : 500,
                'length' => !empty($order->package_length) ? $order->package_length : '10',
                'height' => !empty($order->package_height) ? $order->package_height : '10',
                'breadth' => !empty($order->package_breadth) ? $order->package_breadth : '10',
                'shipment_created' => $shipment->created,
                'essential_order' => $shipment->essential_order,
                'dg_order' => $shipment->dg_order,
                'qccheck' => !empty($order->qccheck) ? $order->qccheck : '',
                'fulfillment_status' => !empty($order->fulfillment_status) ? $order->fulfillment_status : '',
                'shipping_state' => $order->shipping_state,
                'awb_number' => !empty($order->awb_numbers) ? $order->awb_numbers : '',
                'child_id'   => !empty($order->child_id) ? $order->child_id : '',
                'collectable_amount'   => !empty($order->collectable_amount) ? $order->collectable_amount : '0',
            ),
            'customer' => array(
                'name' => $order->shipping_fname . ' ' . $order->shipping_lname,
                'address' => $order->shipping_address,
                'address_2' => $order->shipping_address_2,
                'city' => $order->shipping_city,
                'state' => $order->shipping_state,
                'country' => $order->shipping_country,
                'zip' => $order->shipping_zip,
                'phone' => $order->shipping_phone,
                'gst' => $order->shipping_gst_number,
                'alternate_phone' => $order->alternate_phone,
            ),
            'pickup' => array(
                'seller_company' => $user->company_name,
                'warehouse_id' => $warehouse->id,
                'name' => isset($warehouse->fname) ? $warehouse->fname : $warehouse->name,
                'contact_name' => isset($warehouse->contact_name) ? $warehouse->contact_name : $user->company_name,
                'address_1' => isset($warehouse->address_1) ? $warehouse->address_1 : $warehouse->address,
                'address_2' => isset($warehouse->address_2) ? $warehouse->address_2 : '',
                'city' => $warehouse->city,
                'state' => $warehouse->state,
                'country' => $warehouse->country,
                'zip' => isset($warehouse->zip) ? $warehouse->zip : $warehouse->pincode,
                'phone' => $warehouse->phone,
                'gst' => $warehouse->gst_number
            ),
        );
        if ($is_rto_different) {
            $shipment_data['rto'] = array(
                'warehouse_id' => $rto_warehouse->id,
                'name' => $rto_warehouse->name,
                'contact_name' => $rto_warehouse->contact_name,
                'address_1' => $rto_warehouse->address_1,
                'address_2' => $rto_warehouse->address_2,
                'city' => $rto_warehouse->city,
                'state' => $rto_warehouse->state,
                'country' => $rto_warehouse->country,
                'zip' => $rto_warehouse->zip,
                'phone' => $rto_warehouse->phone,
                'gst' => $rto_warehouse->gst_number
            );
        }

        foreach ($products as $product) {
            $shipment_data['products'][] = array(
                'name' => $product->product_name,
                'qty' => $product->product_qty,
                'sku' => $product->product_sku,
                'weight' => $product->product_weight,
                'price' => $product->product_price,
                'product_hsn_code' => $product->product_hsn_code,
                'product_tax_per' => $product->product_tax_per,
            );
        }

        //Reverse Shipment
        if ($order->order_payment_type == 'reverse') {
            $reverse_shipment_data = array(
                'order' => array(
                    'id' => $order->id,
                    'user_id' => $order->user_id,
                    'seller_order_id' => $order->order_id,
                    'payment_method' => strtolower($order->order_payment_type),
                    'shipment_id' => $courier_shipment_id,
                    'total' => $order->order_amount,
                    'date' => $order->order_date,
                    'weight' => (!empty($order->package_weight) && floor($order->package_weight / 500) >= 1) ? $order->package_weight : 500,
                    'length' => !empty($order->package_length) ? $order->package_length : '10',
                    'height' => !empty($order->package_height) ? $order->package_height : '10',
                    'breadth' => !empty($order->package_breadth) ? $order->package_breadth : '10',
                    'shipment_created' => $shipment->created,
                    'essential_order' => $shipment->essential_order,
                    'dg_order' => $shipment->dg_order,
                    'qccheck' => $order->qccheck,
                    'collectable_amount'   => !empty($order->collectable_amount) ? $order->collectable_amount : '0',
                ),
                'PickupDetails' => array(
                    'name' => $order->shipping_fname . ' ' . $order->shipping_lname,
                    'address' => $order->shipping_address,
                    'address_2' => $order->shipping_address_2,
                    'city' => $order->shipping_city,
                    'state' => $order->shipping_state,
                    'country' => $order->shipping_country,
                    'zip' => $order->shipping_zip,
                    'pickupphone' => $order->shipping_phone,
                ),
                'DropDetails' => array(
                    'seller_company' => $user->company_name,
                    'warehouse_id' => $warehouse->id,
                    'name' => $warehouse->name,
                    'contact_name' => $warehouse->contact_name,
                    'address_1' => $warehouse->address_1,
                    'city' => $warehouse->city,
                    'state' => $warehouse->state,
                    'country' => $warehouse->country,
                    'zip' => isset($warehouse->zip) ? $warehouse->zip : $warehouse->pincode,
                    'dropphone' => $warehouse->phone,
                    'alternate_phone' => $order->alternate_phone,
                ),
            );

            foreach ($products as $product) {
                $reverse_shipment_data['products'][] = array(
                    'name' => $product->product_name,
                    'qty' => $product->product_qty,
                    'sku' => $product->product_sku,
                    'weight' => $product->product_weight,
                    'price' => $product->product_price,
                    'categories' => !empty($product->categories) ? $product->categories : '',
                    'product_amount' => !empty($product->product_amount) ? $product->product_amount : '',
                    'product_damage' => !empty($product->product_damage) ? $product->product_damage : '',
                    'product_usage' => !empty($product->product_usage) ? $product->product_usage : '',
                    'brandname' => !empty($product->brandname) ? $product->brandname : '',
                    'productsize' => !empty($product->productsize) ? $product->productsize : '',
                    'productcolor' => !empty($product->productcolor) ? $product->productcolor : '',
                    'brand_name' => !empty($product->brand_name_text) ? $product->brand_name_text : '',
                    'product_size' => !empty($product->product_size_text) ? $product->product_size_text : '',
                    'product_color' => !empty($product->product_color_text) ? $product->product_color_text : '',
                    'productimg1' => !empty($product->product_img_1) ? $product->product_img_1 : '',
                    'productimg2' => !empty($product->product_img_2) ? $product->product_img_2 : '',
                    'productimg3' => !empty($product->product_img_3) ? $product->product_img_3 : '',
                    'productimg4' => !empty($product->product_img_4) ? $product->product_img_4 : '',
                );
            }
        }

        $awb = array();
         if ($user->is_franchise == 'yes' && $user->is_user_heavy == 1) {
           
                $this->CI->orders_lib->updateB2chGroupId($shipment->parent_awb_number);  
                          
                $this->CI->load->library('shipping/xpressbees_b2ch');
                $xb = new Xpressbees_b2ch(array('mode' => 'franchise', 'courier' => $courier));
                if (!$awb = $xb->createOrder($shipment_data,$shipment->parent_awb_number)) {
                    $this->error = $xb->get_error();
                    $this->updateShipmentMessage($shipment_id, $xb->get_error());
                    return false;
                }
            // update group id in table
           
                
        } 

        if (empty($awb) || !array_key_exists($courier_shipment_id, $awb)) {
            $this->error = 'Unable to create shipment';
            $this->updateShipmentMessage($shipment_id, 'Unable to create Shipment');
            return false;
        }

        if ($awb[$courier_shipment_id]['status'] == 'error') {
            $this->error = $awb[$courier_shipment_id]['awb'];
            $this->updateShipmentMessage($shipment_id, $awb[$courier_shipment_id]['awb']);
            return false;
        }

        //update awb in db
        $update = array(
            'awb_number' => $awb[$courier_shipment_id]['awb'],
            'ship_status' => 'booked',
            'label' => !empty($awb[$courier_shipment_id]['label']) ? $awb[$courier_shipment_id]['label'] : '',
            'shipment_info_1' => !empty($awb[$courier_shipment_id]['shipment_info_1']) ? $awb[$courier_shipment_id]['shipment_info_1'] : '',
            'message' => ''
        );


        // franchise b2ch 
            $this->CI->load->config('pricing');
            $this->CI->load->library('Pricing_b2ch_lib');

            $pricing = new Pricing_b2ch_lib();
            $pricing->setFranchisePlan($user->b2ch_pricing_plan);
            $pricing->setPlan($user->pricing_plan);
            $pricing->setCourier($courier->id);
            $pricing->setOrigin($shipment_data['pickup']['zip']);
            $pricing->setDestination($shipment_data['customer']['zip']);
            $pricing->setType($shipment_data['order']['payment_method']);
            $pricing->fulfillment_status($shipment_data['order']['fulfillment_status']);
            $pricing->setUserFranchise($user->is_franchise);
            $pricing->setQCcheck($shipment_data['order']['qccheck']);



        foreach ($products as $product) {

            if (strtolower($shipment_data['order']['payment_method']) == 'cod') {
                if ($product->collectible_amount > 0) {
                    $collectibleAmount = $product->collectible_amount;
                } else {
                    $collectibleAmount = $product->product_price;
                }
                $pricing->setAmount($collectibleAmount);
            } else {
                $pricing->setAmount($product->product_price);
            }
            $pricing->setWeight($product->product_weight);
            $pricing->setLength($product->product_length);
            $pricing->setBreadth($product->product_breadth);
            $pricing->setHeight($product->product_height);

            $shipping_cost = $pricing->calculateCost();
            // pr($shipping_cost,1);
            if (!empty($shipping_cost)) {

                $cost = $shipping_cost['total'];
                //check user wallet balance deduct only till -100
                $this->CI->load->library('wallet_lib');
                if (!$this->CI->wallet_lib->checkUserWalletBalance($order->user_id, $cost)) {
                    $this->error = 'Wallet balance is low. Please recharge.';
                    $this->updateShipmentMessage($shipment_id, 'Wallet balance is low. Please recharge.');
                    return false;
                }

                $update['courier_fees'] = $shipping_cost['courier_charges'];
                $update['cod_fees'] = $shipping_cost['cod_charges'];
                $update['total_fees'] = $shipping_cost['total'];
                $update['zone'] = $shipping_cost['zone'];
                $update['calculated_weight'] = $shipping_cost['calculated_weight'];
                $update['cargo_charges'] = !empty($shipping_cost['cargo_charges']) ? $shipping_cost['cargo_charges'] : '';
                $update['order_type'] = $order->order_type;
                $update['business_type'] = $order->business_type;

                $update['base_freight'] = $shipping_cost['base_freight'];
                $update['base_rto_freight'] = $shipping_cost['base_rto_freight'];
                $update['base_add_weight_freight'] = $shipping_cost['base_add_weight_freight'];

                if ($shipping_cost['courier_charges'] > 0) {
                    $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                    $wallet->setAmount($shipping_cost['courier_charges']);
                    $wallet->setTransactionType('debit');
                    $wallet->setNotes('Freight Charges');
                    $wallet->setRefID($shipment_id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('freight');

                    //deduct wallet for fees
                    $wallet->creditDebitWallet();
                }
                if ($shipping_cost['cod_charges'] > 0) {
                    $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                    $wallet->setAmount($shipping_cost['cod_charges']);
                    $wallet->setTransactionType('debit');
                    $wallet->setNotes('COD Charges');
                    $wallet->setRefID($shipment_id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('cod');
                    //deduct wallet for fees
                    $wallet->creditDebitWallet();
                }
            }
        }

        $this->update($shipment->id, $update);

        do_action('shipping.booked', $shipment->id);

        return $awb[$courier_shipment_id];
    }

    //  b2ch generate label
    function b2chGenerateLabel($parent_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");

        if (empty($parent_ids))
            return false;

        if ($format == 'thermal') {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [101, 154],
                'margin_left' => 0,
                'margin_top' => 0,
                'margin_right' => 0,
                'margin_bottom' => 0,
            ]);
        } else {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'margin_left' => 5,
                'margin_top' => 5,
                'margin_right' => 5,
                'margin_bottom' => 5,
            ]);
        }

 
        $this->CI->load->library('cargo_shipping_lib');

        // $shipment_ids = $this->CI->cargo_shipping_lib->getShippedByParentIds($parent_ids);

        // if(!$shipment_ids)
        //    return false;

        //    $shipmentIds = explode(',',$shipment_ids[0]->shipping_id);


        $shipment_data = array();
        foreach ($parent_ids as $parent_id) {

            if (!$shipments = $this->getByParentID($parent_id))
            return false;
            //$shipment = $this->getByID($parent_id);
          
            $no_of_pieces = count($shipments);
            foreach($shipments as  $k => $shipment){
            if ($user_id && $shipment->user_id != $user_id)
                continue;

           
            // $cargo_seller = $this->CI->cargo_shipping_lib->getCargoSeller($shipment->order_id);
            // if (empty($cargo_seller))
            //     continue;

            // $cargo_seller = $cargo_seller[0];

            // $source = $this->CI->cargo_shipping_lib->getHubName($cargo_seller->seller_pincode);
            // if (empty($source))
               // continue;

            $this->CI->load->library('orders_lib');
            $order = $this->CI->orders_lib->getByID($shipment->order_id);

            //get warehouse details
            $this->CI->load->library('warehouse_lib');

            if ($shipment->warehouse_id != '0') {
                $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
            } else {
                $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
            }
         
            $rto_warehouse = array();
            $is_rto_different = false;

            if ($shipment->rto_warehouse_id == '0' || $shipment->rto_warehouse_id == $shipment->warehouse_id) {
                $rto_warehouse = $warehouse;
                $is_rto_different = false;
            } else {
                $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
                $is_rto_different = true;
            }
          

            $shipment->is_rto_different = $is_rto_different;

            if ($warehouse) {
                $address_1   = $warehouse->address_1;
                $city      = $warehouse->city;
                $state     = $warehouse->state;
                $country   = $warehouse->country;
                $zip       = $warehouse->zip;
                $phone     = $warehouse->phone;
                $name      = $warehouse->name;
            } else {
                $address_1 = $rto_warehouse->address_1;
                $city      = $rto_warehouse->city;
                $state     = $rto_warehouse->state;
                $country   = $rto_warehouse->country;
                $zip       = $rto_warehouse->zip;
                $phone     = $rto_warehouse->phone;
                $name      = $rto_warehouse->name;
            }

           
            $destination = $this->CI->cargo_shipping_lib->getB2chHubName($order->shipping_zip);
            if (empty($destination))
                continue;

           // $shipments = $this->getShipmentsByParentAWBNo($shipment->awb_number);
            //$shipments = $this->getByParentID($shipment->awb_number);
           // $shipments = $this->getByID($shipment->id);

       //  pr( $shipments,1);
            // if (!empty($shipments)) {
            //     $no_of_pieces = count($shipments);
            //     foreach ($shipments as $k => $shipment) {
                    $label_data = array();
                    $label_data['parent_awb_number'] = $shipment->parent_awb_number;
                    $label_data['awb_number'] = $shipment->awb_number;
                    // $label_data['source'] = $source->hubname;
                    // $label_data['pincode'] = $source->pincode;
                    $label_data['destination'] = $destination->hubname;
                    $label_data['dis_pincode'] = $destination->pincode;
                    $label_data['pieces'] = ($k + 1) . '/' . $no_of_pieces;
                    $label_data['shipping_address'] = $order->shipping_address;
                    $label_data['shipping_phone'] = $order->shipping_phone;
                    $label_data['shipping_city'] = $order->shipping_city;
                    $label_data['shipping_state'] = $order->shipping_state;
                    $label_data['shipping_company_name'] = $order->shipping_company_name;
                    $label_data['shipping_country'] = $order->shipping_country;
                    $label_data['shipping_zip'] = $order->shipping_zip;
                    $label_data['order_id'] = $order->order_id;
                    $label_data['created'] = date("Y-m-d", $order->created);
                    $label_data['shipping_fname'] = $order->shipping_fname;
                    $label_data['shipping_lname'] = $order->shipping_lname;

                    $label_data['address_1'] = $address_1;
                    $label_data['city']      = $city;
                    $label_data['state']     = $state;
                    $label_data['country']   = $country;
                    $label_data['zip']       = $zip;
                    $label_data['phone']     = $phone;
                    $label_data['name']      = $name;

                    $shipment_data[] = $label_data;

                   // pr($shipment_data, 1);
                }
            // }
            // }
        }

        //  pr($shipment_data, 1);

        if (empty($shipment_data))
            return false;

        $pdf_content = $this->CI->load->view('shipping/b2ch-label', array('shipments' => $shipment_data, 'format' => $format), true);

        //pr($pdf_content, 1);
        // Load a stylesheet
        //$stylesheet = file_get_contents('assets/mpdfstyletables.css');

        //$mpdf->WriteHTML($stylesheet, 1); // The parameter 1 tells that this is css/style only and no body/html/text

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/labels/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'labels');
        //$mpdf->Output();
        unlink($directory . $file_name);

        return $aws_file_name;
       
    }

    function getB2chShipmentData($parent_id = false)
    {
        if (!$parent_id)
            return false;
        
        if (!$shipments = $this->getByParentID($parent_id))
            return false;

        $this->CI->load->library('pincode_lib');

        $this->CI->load->library('orders_lib');

        foreach ($shipments as $shipment) {
            $order = $this->CI->orders_lib->getByID($shipment->order_id);

            //get products
            
            $products = $this->CI->orders_lib->getB2chProductDetails($shipment->order_product_id);
           // pr($products,1);
            //get courier data
            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

            //get warehouse details
            $this->CI->load->library('warehouse_lib');

            if ($shipment->warehouse_id != '0') {
                $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
            } else {
                $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
            }

            $rto_warehouse = array();
            $is_rto_different = false;

            if ($shipment->rto_warehouse_id == '0' || $shipment->rto_warehouse_id == $shipment->warehouse_id) {
                $rto_warehouse = $warehouse;
                $is_rto_different = false;
            } else {
                $rto_warehouse = $this->CI->warehouse_lib->getByID($shipment->rto_warehouse_id);
                $is_rto_different = true;
            }

            $shipment->is_rto_different = $is_rto_different;

            //get company details
            $this->CI->load->library('profile_lib');
            $company = $this->CI->profile_lib->getCompanyByUserID($order->user_id);

            $company_user = $this->CI->profile_lib->getCompanyUserByUserID($order->customer_id);

            $this->CI->load->library('user_lib');
            $user = $this->CI->user_lib->getByID($order->user_id);

            //add area code to warehouse

            $pickup_pincode_details = $this->CI->pincode_lib->checkPickupServiceByCourier($warehouse->zip, $courier->id);

            if (!empty($pickup_pincode_details)) {
                if (empty($pickup_pincode_details)) {
                    //  $this->CI->User_logs_model->saveLogInDB('Pickup pincode_'.$pickup_pincode_details,'Request Data('.$pickup_pincode_details.')','','franchise_error');
                } else {
                    $warehouse->area_code = $pickup_pincode_details->area_code;
                }
            }

            if ($user->is_franchise == 'yes') {
                $this->CI->load->library('franchise_pincode_lib');
                $delivery_pincode_details = $this->CI->franchise_pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, '', $order->order_payment_type);
            } else {
                $delivery_pincode_details = $this->CI->pincode_lib->checkPincodeServiceByCourier($order->shipping_zip, $courier->id, $order->order_payment_type);
            }

            if (!empty($delivery_pincode_details)) {
                if (empty($delivery_pincode_details)) {
                    //  $this->CI->User_logs_model->saveLogInDB('Delivery pincode_'.$delivery_pincode_details,'Request Data('.$delivery_pincode_details.')','','franchise_error');

                } else {
                    $courier->delivery_area_code = $delivery_pincode_details->area_code;
                }
            }

            if (empty($order->package_weight)) {
                $order->package_weight = 500;
            }
            if (!empty($shipment->calculated_weight) && $user->is_franchise == 'yes') {
                $order->package_weight = $shipment->calculated_weight;
            }

            if (empty($order->package_length)) {
                $order->package_length = '10';
            }

            if (empty($order->package_height)) {
                $order->package_height = '10';
            }

            if (empty($order->package_breadth)) {
                $order->package_breadth = '10';
            }

            $return = array(
                'order' => $order,
                'products' => $products,
                'shipment' => $shipment,
                'courier' => $courier,
                'warehouse' => $warehouse,
                'rto_warehouse' => $rto_warehouse,
                'company' => $company,
                'user' => $user,
                'company_user' => $company_user

            );

            $shipment_data[] = $return;
           
        }
        return $shipment_data;
    }

    function b2chGenerateLabelinvoice($parent_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");
        if (empty($parent_ids))
            return false;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);

        $shipment_data = array();

        foreach ($parent_ids as $parent_id) {
            $orders = $this->getB2chShipmentDatainvoice($parent_id);
            foreach ($orders as $order) {

                if (!in_array($order['shipment_details']->ship_status, array('cancelled', 'new')))
                    $shipment_data[] = $order;

            }
        }

        //pr($shipment_data, 1);

        $this->CI->load->library('orders_lib');
        $this->CI->load->library('franchise_pincode_lib');
        $customer = $this->CI->customer_lib->getB2chUsers_id($user_id, $parent_ids);
        // $customer = $this->CI->customer_lib->getUsers_id($user_id, $shipment_ids);

        if (empty($customer))
            return false;

        if (empty($shipment_data))
            return false;
        // pr($shipment_data,1);

        $pdf_content = $this->CI->load->view('shipping/b2ch-invoice', array('shipments' => $shipment_data, 'format' => $format, 'shipment_data1' => $customer), true);

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/invoice/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = base_url() . $directory . $file_name;

        return $aws_file_name;
    }

    function getB2chShipmentDatainvoice($parent_id = false)
    {
        if (!$parent_id)
            return false;

        if (!$shipments = $this->getByParentID($parent_id))
            return false;

        $this->CI->load->library('pincode_lib');

        $this->CI->load->library('orders_lib');
        $this->CI->load->library('customer_lib');
        foreach ($shipments as $shipment) {
            $order = $this->CI->orders_lib->getByID_orders($shipment->id);
            $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDatee($shipment->user_id, $shipment->id, $shipment->order_id, $shipment->created);

            if (!empty($order->cargo_charges)) {
                $franchies = json_decode($order->cargo_charges);
                $franchies_data = $this->CI->orders_lib->getfranchies($franchies->origin);
                $data_rol = $this->CI->orders_lib->getfranchies($franchies->destination);
            }

            $shimmentDetails['ship_status'] = $shipment->ship_status;
            $shimmentDetails['invoice_date'] = $invoiceDate->created;
            $shimmentDetails['invoice_number'] = $invoiceDate->invoice_number;

            $return = array(
                'order' => $order,
                'shipment' => $shipment,
                'pincode' => $franchies_data,
                'pincode2' => $data_rol,
                'shipment_details' => (object) $shimmentDetails
            );

            $shipment_data[] = $return;

        }
        return $shipment_data;
    }


    function b2chSchedulePickup($user_id = false, $parent_ids = false)
    {
        if (!$user_id || empty($parent_ids)) {
            $this->error = 'Invalid Pickup Data';
            return false;
        }

        //get warehouse data
        $this->CI->load->library('warehouse_lib');
        $warehouses = $this->CI->warehouse_lib->getUserAllWarehouse($user_id);


        if (empty($warehouses)) {
            $this->error = 'Warehouse Details Missing';
            return false;
        }

        $warehouse_array = array();
        foreach ($warehouses as $warehouse) {
            $warehouse_array[$warehouse->id] = $warehouse;
            if ($warehouse->is_default)
                $warehouse_array['default'] = $warehouse;
        }

        //get all shipments by shipment ids
        $shipments = $this->getByParentID($parent_ids);
        
        if (empty($parent_ids)) {
            $this->error = 'No Shipment Found';
            return false;
        }

        $courier_count = array();
        foreach ($shipments as $shipment) {
            if (in_array($shipment->ship_status, array('booked', 'pending pickup')))
                $courier_count[$shipment->courier_id][$shipment->warehouse_id][] = $shipment->id;
        }

        if (empty($courier_count)) {
            $this->error = 'No Shipments Found For Pickup';
            return false;
        }

        $pickup_id = array();
        foreach ($courier_count as $c_key => $c_ount) {
            foreach ($c_ount as $warehouse_key => $warehouse_value) {
                $pickup_id = $this->processPickup($c_key, count($courier_count[$c_key][$warehouse_key]), ($warehouse_key == '0') ? $warehouse_array['default'] : $warehouse_array[$warehouse_key]);
                if (!$pickup_id)
                    return false;

                //mark shipments for this courier as pending pickup
                $this->markPickupRequested($courier_count[$c_key][$warehouse_key]);

                //save pickup info in DB

                $this->CI->load->library('pickups_lib');
                $pickup_info = array(
                    'user_id' => $user_id,
                    'courier_id' => $c_key,
                    'pickup_number' => $pickup_id,
                   // 'shipment_ids' => implode(',', $courier_count[$c_key][$warehouse_key]),
                    'warehouse_id' => $warehouse_key,
                );
                $pickup_id = $this->CI->pickups_lib->insert($pickup_info);

                foreach ($courier_count[$c_key][$warehouse_key] as $shipment_id) {
                    $pickup_data = array(
                        'user_id' => $user_id,
                        'pickup_id' => $pickup_id,
                        'shipment_id' => $shipment_id
                    );

                    $match_pickup_id = $this->CI->pickups_lib->matchPickupData($pickup_data);
                    if (empty($match_pickup_id->id)) {
                        $this->CI->pickups_lib->insert_pickup_data($pickup_data);
                    }
                }
            }
        }

        return $pickup_id;
    }

    function getB2chInvoiceData($shipment_id = false, $inovice_type = false){

        $this->CI->load->library('shipping_lib');
        if (!$shipment = $this->CI->shipping_lib->getByID($shipment_id))
            return false;

        $shimmentDetails = array();

        $this->CI->load->library('orders_lib');
       

        $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDatee($shipment->user_id, $shipment_id, $shipment->order_id, $shipment->created);

        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        $this->CI->load->config('pincodes');

        $this->gst_state_codes = $this->CI->config->item('gst_state_codes');
        $pincode_states = $this->CI->config->item('pincode_states');

        $destination_two_digit = substr($order->shipping_zip, 0, 2);
        $destination_state = isset($pincode_states[$destination_two_digit]) ? $pincode_states[$destination_two_digit] : false;
        $destination_state_code = array_search(strtolower($destination_state), $this->gst_state_codes);

        $this->origin_state_code = false;
        $this->origin_state = false;
        $warehouse = $consigner_details = $user = false;
        if (!empty($shipment)) {
            $this->CI->load->library('profile_lib');
            $companyDetails = $this->CI->profile_lib->getCompanyByUserID($order->user_id);

            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

            $this->CI->load->library('warehouse_lib');
            if ($shipment->warehouse_id == '0') {
                $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
            } else {
                $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
            }

            if (!empty($warehouse->gst_number)) {
                $gst_state = substr($warehouse->gst_number, 0, 2);
                $this->origin_state_code = $gst_state;
                $this->origin_state = array_key_exists($this->origin_state_code, $this->gst_state_codes) ? $this->gst_state_codes[$this->origin_state_code] : '';
            } else {
                $gst_state = array_search(strtolower($warehouse->state), $this->gst_state_codes);
                if ($gst_state) {
                    $this->origin_state_code = $gst_state;
                    $this->origin_state = $warehouse->state;
                }
            }


            $this->CI->load->library('customer_lib');
            $consigner_details = $this->CI->customer_lib->getUserAndWarehouseByID($order->customer_id);

            $this->CI->load->library('user_lib');
            $user = $this->CI->user_lib->getByID($order->user_id);
        }


        if($inovice_type == 's_invoice'){

           // $products = $this->CI->orders_lib->getB2chProductDetails($shipment->order_product_id);
           $shipment_ids = $this->CI->orders_lib->getShippedByParentProductIds($shipment->parent_awb_number);
        
           $productIds = explode(',',$shipment_ids[0]->order_product_id);
           $products = $this->CI->orders_lib->getB2chProductDetailsIn($productIds);
        }else{

            $shipment_ids = $this->CI->orders_lib->getShippedByParentProductIds($shipment->parent_awb_number);
        
            $productIds = explode(',',$shipment_ids[0]->order_product_id);
            $products = $this->CI->orders_lib->getB2chProductDetailsIn($productIds);
        }
      
  
        $product_order = array();
        $prod = array();
        if (!empty($products)) {
            foreach ($products as $key => $value) {
                $prod['id'] = $value->id;
                $prod['order_id'] = $value->order_id;
                $prod['product_id'] = !empty($value->product_id) ? $value->product_id : '';
                $prod['product_name'] = $value->product_name;
                $prod['product_qty'] = $value->product_qty;
                $prod['product_sku'] = $value->product_sku;
                $prod['product_price'] = $value->product_price;
                $prod['product_lbh_unit'] = $value->product_lbh_unit;
                $prod['length'] = $value->product_length;
                $prod['breadth'] = $value->product_breadth;
                $prod['height'] = $value->product_height;
                $prod['product_weight_unit'] = $value->product_weight_unit;
                $prod['product_weight'] = $value->product_weight;
                $prod['weight'] = $value->product_weight;
                $prod['igst'] = 0;
                $prod['hsn_code'] = $value->product_hsn_code;
                $prod['awb_number'] = $value->awb_number;
            

                if (!empty($value->product_sku)) {
                    $product = $this->CI->orders_lib->getOrderProductsWith($value->product_sku, $order->user_id, "product_sku");
                    if (!empty($product)) {
                        $prod['length'] = $product->length;
                        $prod['breadth'] = $product->breadth;
                        $prod['height'] = $product->height;
                        $prod['weight'] = $product->weight;
                        $prod['igst'] = $product->igst;
                        $prod['hsn_code'] = $product->hsn_code;
                        $product_order[$key] = (object)$prod;
                        continue;
                    }
                }
                if (!empty($value->product_name)) {
                    $product = $this->CI->orders_lib->getOrderProductsWith($value->product_name, $order->user_id, "product_name");
                    if (!empty($product)) {
                        $prod['length'] = $product->length;
                        $prod['breadth'] = $product->breadth;
                        $prod['height'] = $product->height;
                        $prod['weight'] = $product->weight;
                        $prod['igst'] = $product->igst;
                        $prod['hsn_code'] = $product->hsn_code;
                        $product_order[$key] = (object)$prod;
                        continue;
                    }
                }
                $product_order[$key] = (object)$prod;
            }
        }

        $shimmentDetails['awb_number'] = $shipment->awb_number;
        $shimmentDetails['parent_awb_number'] = $shipment->parent_awb_number;
        $shimmentDetails['ship_status'] = $shipment->ship_status;
        $shimmentDetails['origin_state_code'] = $this->origin_state_code;
        $shimmentDetails['origin_state'] = $this->origin_state;
        $shimmentDetails['destination_state_code'] = $destination_state_code;
        $shimmentDetails['destination_state'] = $destination_state;

        $shimmentDetails['invoice_date'] = $invoiceDate->created;
        $shimmentDetails['invoice_number'] = $invoiceDate->invoice_number;

        $shimmentDetails['total_fees'] = $shipment->total_fees;
        $shimmentDetails['charged_weight'] = $shipment->calculated_weight;
        $shimmentDetails['updated_charges'] = $shipment->updated_charges;
        $shimmentDetails['charges'] = !empty($shipment->cargo_charges) ? json_decode($shipment->cargo_charges) : '';

        $return = array(
            'order' => $order,
            'products' => $product_order,
            'warehouse' => $warehouse,
            'courier' => $courier,
            'company_details' => $companyDetails,
            'consigner_details' => $consigner_details,
            'user' => $user,
            'shipment_details' => (object)$shimmentDetails
        );

        return (object) $return;

    }


    function autoInvoiceB2ch($shipment_ids = false, $format = 'thermal', $user_id = false, $inovice_type = false)
    {
       
        ini_set("pcre.backtrack_limit", "5000000");
        if (empty($shipment_ids))
            return false;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);


        $shipment_data = array();
        
        foreach ($shipment_ids as $shipment_id) {
            $order = $this->getB2chInvoiceData($shipment_id,$inovice_type);
            if (!in_array($order->shipment_details->ship_status, array('cancelled', 'new')))
                $shipment_data[] = $order;
        }

        if (empty($shipment_data))
            return false;

            
          

        $slip_type = 'order_slip_b2ch';
        
// echo "---".$inovice_type;
    // pr($shipment_data,1);

        $pdf_content = $this->CI->load->view('shipping/' . $slip_type, array('shipments' => $shipment_data, 'format' => $format), true);
        $mpdf->SetHTMLFooter('<p style="font-size:14px;text-align:center;">This is a computer generated invoice no signature is required.</p>');
        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/tmp/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'order_invoice');
        unlink($directory . $file_name);

        return $aws_file_name;

    }

    //  amazon 

    function markChannelOrderFulfillAmazon($shipment_id = false)
    { 
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment))
            return false;

        if(empty($shipment->awb_number) || strlen(trim($shipment->awb_number)) < 4)
            return false;
 
        if ((int)$shipment->channel_fulfilled != 0)
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
       
        if (empty($order)) {
            $update = array(
                'fulfillment_error' => 'Order Not Found',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }
     
        if (empty($order->channel_id)) {
            $update = array(
                'fulfillment_error' => 'Unable To Fullfill Custom Order',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);

        if (empty($channel)) {
            $update = array(
                'fulfillment_error' => 'Invalid Channel ID',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        if((int)$channel->auto_fulfill != 1)
        {
            $update = array(
                'fulfillment_error' => 'Fulfillment Disabled For This Channel',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('apps/aftership_lib');
        $aftership_data = $this->CI->aftership_lib->getByUserID($shipment->user_id);

        $trk_subdomain = false;
        if (!empty($aftership_data)) {
            if (!empty($aftership_data->subdomain)) {
                $trk_subdomain = strtolower($aftership_data->subdomain);
            }
        }

        $fulfilled = false;
        $fulfilled_error = false;
        
        switch (strtolower($channel->channel)) {
            case 'amazon':
                    $config = array(
                        'channel_id' => $channel->id
                    );
                    $getAllCompanyCarrierIds = json_decode($channel->company_carrier_id,true);

                    foreach($getAllCompanyCarrierIds as $key => $getAllCompanyCarrierId){
                        if((int)$key == (int)$shipment->courier_id){
                        $company_carrier_id = $getAllCompanyCarrierId;
                        }
                    }
    
                    $this->CI->load->library('channels/amazon');
                    $amazon = new Amazon($config);
                    $fulfillData=array(
                        "order_id"=>$order->api_order_id,
                        "invoice_id"=>$order->easyecom_invoice_id,
                        "awb_number"=>$shipment->awb_number,
                        //"courier_id"=>$shipment->courier_id,
                        // "courier_id"=>$channel->company_carrier_id,
                        "courier_id"=>$company_carrier_id,
                        "channel_id"=>$order->channel_id,
                        "courier_name"=>"xpressbees",
                        "shipment_id"=>$shipment_id,
                        "marketplace_id" =>$order->marketplace_id

                    );
                    // pr($channel);
                    // pr($shipment);
                  //  pr($fulfillData,1);
                    if (!$fulfilled = $amazon->fulfill_order($fulfillData)) {
                        $fulfilled_error = $amazon->get_error();
                    }
                    break;    
            default:
                return false;
        }

        if ($fulfilled) {
            $update = array(
                'fulfillment_error' => 'fulfilled',
                'channel_fulfilled' => '1',
            );
        } else {
            $update = array(
                'fulfillment_error' => $fulfilled_error,
                'channel_fulfilled' => '2',
            );
        }
        $this->update($shipment_id, $update);

        return true;
    }

    function generateLrCargo($shipment_ids = false, $format = 'thermal', $user_id = false, $login_role = false,$hubdetail)
    {
        ini_set("pcre.backtrack_limit", "5000000");

        if (empty($shipment_ids))
            return false;

            if($login_role == '1')
        {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [450, 210],
                //'format' => [101.6, 76.2], //page will be 3 inch wide x 4 inch height
                'margin_left' => 2,
                'margin_top' => 5,                
                'margin_right' =>2,
                'margin_bottom' => 0,
            ]);
        }
        else
        {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                //'format' => [450, 210],
                'format' => [76.2, 101.6], //page will be 3 inch wide x 4 inch height
                'margin_left' => 2,
                'margin_top' => 5,                
                'margin_right' =>2,
                'margin_bottom' => 0,
            ]);

        }
        
        $this->CI->load->library('cargo_shipping_lib');

        $shipment_data = array();
        foreach ($shipment_ids as $shipment_id) {
            $shipment = $this->getByID($shipment_id);
            
            if ($user_id && $shipment->user_id != $user_id)
                continue;
            //get order details
            $this->CI->load->library('orders_lib');
            $order = $this->CI->orders_lib->getByID($shipment->order_id);
            $ordershipping = $this->CI->orders_lib->getOrderShipping($shipment->order_id);
            $orderProducts = $this->CI->orders_lib->getOrderProducts($shipment->order_id);

            //get consigner details
            $this->CI->load->library('customer_lib');

            $consigner = $this->CI->customer_lib->getByID($order->customer_id);
            
           $shipments = $this->getShipmentsByParentAWBNo($shipment->awb_number);

                    $label_data = array();
                    $label_data['parent_awb_number'] = $shipment->awb_number;
                    $label_data['shipping_date'] = date("Y-m-d",$shipment->created);
                  
                 
                    $label_data['shipping_address'] = $order->shipping_address;
                    $label_data['shipping_phone'] = $order->shipping_phone;
                    $label_data['shipping_city'] = $order->shipping_city;
                    $label_data['shipping_state'] = $order->shipping_state;
                    $label_data['shipping_company_name'] = $order->shipping_company_name;
                    $label_data['shipping_country'] = $order->shipping_country;
                    $label_data['shipping_zip'] = $order->shipping_zip;
                    $label_data['shipping_fname'] = $order->shipping_fname;
                    $label_data['shipping_lname'] = $order->shipping_lname;  
                    $label_data['shipping_gst_number'] = $order->shipping_gst_number;                  
                    
                    $label_data['package_length'] = $order->package_length;
                    $label_data['package_height'] = $order->package_height;
                    $label_data['package_breadth'] = $order->package_breadth;

                    $label_data['dimweight'] = round(($order->package_length * $order->package_height * $order->package_breadth) / 27000,2);

                    $label_data['no_of_boxes'] = count($shipments);
                    $label_data['order_weight'] = $order->package_weight;
                    $label_data['decl_value'] = $order->order_amount;
                    $label_data['charged_weight'] = round($ordershipping->calculated_weight/1000,2);
                    
                    $label_data['orderProducts'] = $orderProducts;
                    $sum = array_sum(array_column($orderProducts, 'product_qty'));
                    $label_data['totalproductsum'] = $sum;
                    $label_data['consigner_fname'] = $consigner->fname;
                    $label_data['consigner_lname'] = $consigner->lname;
                    $label_data['consigner_address'] = $consigner->address;
                    $label_data['consigner_phone'] = $consigner->phone;
                    $label_data['consigner_city'] = $consigner->city;
                    $label_data['consigner_state'] = $consigner->state;
                    $label_data['consigner_country'] = $consigner->country;
                    $label_data['consigner_zip'] = $consigner->pincode;
                    $label_data['consigner_zip'] = $consigner->pincode;
                    $label_data['gst_number'] = $consigner->gst_number;
                    $shipment_data[] = $label_data;
                }

                $hub = array();
                foreach($hubdetail as $key => $hubdetails)
                {                    
                    $hub['hubname'] = $hubdetails->hubname;                    
                }
        
            $this->CI->load->library('user_lib');
            $cmpaddress = $this->CI->user_lib->get_companyAddress($user_id);
            //echo $user_id;die;
            //pr($cmpaddress,1);
            $cmpaddress_data = array();
            if (!empty($cmpaddress)) {
                foreach ($cmpaddress as $k => $cmpaddress) {
                
                    $cmpaddress_data['company_name'] = $cmpaddress->company_name;
                    $cmpaddress_data['cmp_address']  = $cmpaddress->cmp_address;
                    $cmpaddress_data['cmp_city']     = $cmpaddress->cmp_city;
                    $cmpaddress_data['cmp_state']    = $cmpaddress->cmp_state;
                    $cmpaddress_data['cmp_pincode']  = $cmpaddress->cmp_pincode;
                
                }
        }
       
        //Added by simran swati

        if (empty($shipment_data))
            return false;

        if($login_role != '1')
        {
            $pdf_content = $this->CI->load->view('shipping/b2b_lr', array('cmpaddress' => $cmpaddress_data,'shipments' => $shipment_data, 'format' => $format), true);
        }
        else
        {
            $pdf_content = $this->CI->load->view('shipping/b2b_fba_lr', array('cmpaddress' => $cmpaddress_data,'shipments' => $shipment_data, 'format' => $format, 'hubdetail'=>$hub), true);
        }
        
        
        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/labels/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'b2b_lr');
        //$mpdf->Output();
        unlink($directory . $file_name);

        return $aws_file_name;
    }


    function fulfillAmazonConfirmOrder($shipment_id = false)
    { 
        if (!$shipment_id)
            return false;

        $shipment = $this->getByID($shipment_id);
        if (empty($shipment))
            return false;

        if(empty($shipment->awb_number) || strlen(trim($shipment->awb_number)) < 4)
            return false;
 
        if ((int)$shipment->channel_fulfilled != 0)
            return false;

        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);
       
        if (empty($order)) {
            $update = array(
                'fulfillment_error' => 'Order Not Found',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }
     
        if (empty($order->channel_id)) {
            $update = array(
                'fulfillment_error' => 'Unable To Fullfill Custom Order',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        $this->CI->load->library('channels_lib');
        $channel = $this->CI->channels_lib->getByID($order->channel_id);

        if (empty($channel)) {
            $update = array(
                'fulfillment_error' => 'Invalid Channel ID',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        if((int)$channel->auto_fulfill != 1)
        {
            $update = array(
                'fulfillment_error' => 'Fulfillment Disabled For This Channel',
                'channel_fulfilled' => '2',
            );

            $this->update($shipment_id, $update);
            return false;
        }

        $this->CI->load->library('apps/aftership_lib');
        $aftership_data = $this->CI->aftership_lib->getByUserID($shipment->user_id);

        $trk_subdomain = false;
        if (!empty($aftership_data)) {
            if (!empty($aftership_data->subdomain)) {
                $trk_subdomain = strtolower($aftership_data->subdomain);
            }
        }

        $fulfilled = false;
        $fulfilled_error = false;
        
        switch (strtolower($channel->channel)) {
            case 'amazon':
                    $config = array(
                        'channel_id' => $channel->id
                    );
                    $getAllCompanyCarrierIds = json_decode($channel->company_carrier_id,true);

                    foreach($getAllCompanyCarrierIds as $key => $getAllCompanyCarrierId){
                        if((int)$key == (int)$shipment->courier_id){
                        $company_carrier_id = $getAllCompanyCarrierId;
                        }
                    }
    
                    $this->CI->load->library('channels/amazon');
                    $amazon = new Amazon($config);
                    $fulfillData=array(
                        "order_id"=>$order->api_order_id,
                        "invoice_id"=>$order->easyecom_invoice_id,
                        "awb_number"=>$shipment->awb_number,
                        //"courier_id"=>$shipment->courier_id,
                        // "courier_id"=>$channel->company_carrier_id,
                        "courier_id"=>$company_carrier_id,
                        "channel_id"=>$order->channel_id,
                        "courier_name"=>"xpressbees",
                        "shipment_id"=>$shipment_id,
                        "marketplace_id" =>$order->marketplace_id

                    );

                    if (!$fulfilled = $amazon->fulfill_order_confirm_order($fulfillData)) {
                        $fulfilled_error = $amazon->get_error();
                    }
                    break;    
            default:
                return false;
        }

        if ($fulfilled) {
            $update = array(
                'fulfillment_error' => 'fulfilled',
                'channel_fulfilled' => '1',
            );
        } else {
            $update = array(
                'fulfillment_error' => $fulfilled_error,
                'channel_fulfilled' => '2',
            );
        }
        $this->update($shipment_id, $update);

        return true;
    }
    
    function shopify_tracking($shipment,$platform)
    {
        
        if(empty($shipment) && empty($platform))
        return false;
       //======================Push shipment status to shopify=================================
       $this->CI->load->library('channels_lib');
       $channel = $this->CI->channels_lib->getByID($platform->channel_id);
       $status_array = array('in transit','out for delivery', 'delivered','exception','pending pickup');
  
      if(!empty($channel) && ($channel->channel=='shopify') && (in_array($shipment->ship_status, $status_array)))
       {
        
           $getShopifyStatus = $this->getShopifyStatusByDetails($shipment->awb_number);
          
           $is_pushed = $getShopifyDetailID = '';
            if(!empty($getShopifyStatus))
            {
                $getShopifyDetailID =$getShopifyStatus->id;
                $track_status_array=explode(",",$getShopifyStatus->status);
                if(in_array('delivered',$track_status_array)) {
                    $is_pushed=false;
                 }
                 else if ((!in_array($shipment->ship_status,$track_status_array)))
                 {
                    
                    $is_pushed=true;
                    $st_array=explode(",",$getShopifyStatus->status);
                    array_push($st_array,$shipment->ship_status);
                 }

            }
            else
            {
                $is_pushed=true;
                $st_array= [$shipment->ship_status];
            }
           if ($is_pushed === true) {
                do_action('shopify.status',array("order_id"=>$platform->api_order_id,"status"=>array("ship_status"=>$shipment->ship_status,"channel_id"=>$platform->channel_id)));
                $status_array=array(
                    'awb_number' =>$shipment->awb_number,
                    'status' =>implode(",",$st_array)
                );
                
                 $this->upsertShopifyDetails($getShopifyDetailID,$status_array);
            }
      
        }
       
         //====================end by simran =================
    }




}
