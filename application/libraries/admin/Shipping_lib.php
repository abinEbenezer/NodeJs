<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Shipping_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/shipping_model', 'shp_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->shp_model, $method)) {
            throw new Exception('Undefined method shipping_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->shp_model, $method], $arguments);
    }

    function applyAWBWeight($id = false, $weight = false) {
        if (!$id || !$weight)
            return false;

        $shipment = $this->getByID($id);

        if (!$shipment)
            return false;

        if ($shipment->extra_weight_charges > '0')
            return false;

        $this->CI->load->library('admin/orders_lib');
        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        if (!$order)
            return false;

        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

        if (!$courier)
            return false;

        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);

        if (!$warehouse)
            return false;

        $this->CI->load->library('admin/user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);

          //  common lib get parent and child couries types NY
          $this->CI->load->library('Common_types_lib');
          $types_data = $this->CI->common_types_lib->common_types_data($order->user_id,$order);
  
          if(!empty($types_data['customer']->child_pricing_plan_id)){
              $this->CI->load->library('child_pricing_lib');
              $pricing = new Child_pricing_lib();
              $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);
          }else{
                $this->CI->load->library('pricing_lib');
                $pricing = new Pricing_lib();
                $pricing->setFranchisePlan($user->franchise_pricing_plan);
          }
      

        $pricing->setPlan($user->pricing_plan);
      
        $pricing->setCourier($shipment->courier_id);
        if (strtolower($order->order_payment_type) == 'reverse') {
            $pricing->setOrigin($order->shipping_zip);
            $pricing->setDestination($warehouse->zip);
            $pricing->setType('reverse');
        } else {
            $pricing->setOrigin($warehouse->zip);
            $pricing->setDestination($order->shipping_zip);
        }
        $pricing->setWeight($weight);
        $pricing->setLength($order->package_length);
        $pricing->setHeight($order->package_height);
        $pricing->setBreadth($order->package_breadth);
        $shipping_cost = $pricing->calculateCost();

        if (empty($shipping_cost))
            return false;

        $chargeable_amount = $shipping_cost['courier_charges'];
        $charged_amount = $shipment->courier_fees;

        $this->CI->load->library('wallet_lib');

        if ($chargeable_amount > $charged_amount) {
            $extra_charge = round($chargeable_amount - $charged_amount, 2);
            $wallet = new Wallet_lib();
            $wallet->setUserID($user->id);
            $wallet->setAmount($extra_charge);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('Weight Reconciliation Charges');
            $wallet->setTxnFor('shipment');
            $wallet->setRefID($shipment->id);
            $wallet->setTxnRef('extra_weight');
            $wallet->creditDebitWallet();

            $save = array(
                'charged_weight' => $weight,
                'extra_weight_charges' => $extra_charge,
            );

            //apply rto weight charges
            if ($shipment->ship_status == 'rto') {
                $wallet = new Wallet_lib();
                $wallet->setUserID($user->id);
                $wallet->setAmount($extra_charge);
                $wallet->setTransactionType('debit');
                $wallet->setNotes('RTO Weight Reconciliation Charges');
                $wallet->setTxnFor('shipment');
                $wallet->setRefID($shipment->id);
                $wallet->setTxnRef('rto_extra_weight');
                $wallet->creditDebitWallet();
                $save['rto_extra_weight_charges'] = $extra_charge;
            }
            $this->update($shipment->id, $save);
        }
        return true;
    }

    function cancelShipment($shipment_id = false) {
        if (!$shipment_id)
            return false;
        
        $shipment = $this->getByID($shipment_id);
        if (empty($shipment)) {
            $this->error = 'Shipment not available';
            return false;
        }

        if (!in_array(strtolower($shipment->ship_status), array('new'))) {
            $this->error = 'Unable to cancel';
            return false;
        }

        $update = array(
            'ship_status' => 'cancelled'
        );
        $this->update($shipment_id, $update);
        return true;
    }

    function change_payment_mode($shipment = array(),$shipment_id = false,$order_id = false,$seller_id = false,$total_charge= false,$cod_charges = false)
    {
        if (!$shipment)
            return false;
        $this->CI->load->library('shipping/xpressbees_new');
        $xb = new Xpressbees_new(array('mode' => 'surface'));
        $payment_type = $xb->change_payment_type($shipment);
        $return = json_decode($payment_type);
        if(!empty($return) && $return->ReturnCode == '100')
        {
            //Order Table update
            $ordersave = array(
                'order_payment_type' => $shipment['payment_type']
            );
            $order = $this->CI->orders_lib->update($order_id, $ordersave);
            $totalfees = $total_charge - $cod_charges;
            
            // Order Shipping Table update
            $shipmentsave = array(
                'cod_fees'      => '0',
                'total_fees'    => $totalfees,
                'order_payment_type' => $shipment['payment_type']
            );
            $shipment = $this->updateshipment($shipment_id, $shipmentsave);
            
            
            //This code is used to refund the amount in seller wallet.
            $this->CI->load->library('wallet_lib');
            $wallet = new Wallet_lib();
            $wallet->setUserID($seller_id);
            $wallet->setAmount($cod_charges);
            $wallet->setTransactionType('credit');
            $wallet->setNotes('COD Charges Reversed For Converted COD to Prepaid Shipment');
            $wallet->setTxnFor('shipment');
            $wallet->setRefID($shipment_id);
            $wallet->setTxnRef('cod_to_prepaid');
            $wallet->creditDebitWallet();
        }
        return $payment_type;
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