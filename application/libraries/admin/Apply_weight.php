<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apply_weight extends MY_lib
{
    protected $shipment;
    protected $shipment_id = false;
    protected $won_by = false;
    protected $final_weight = false;
    protected $save = array();



    public function __construct()
    {
        parent::__construct();

        $this->CI->load->library('admin/shipping_lib');
        $this->CI->load->library('wallet_lib');
        $this->CI->load->library('user_lib');
    }


    function setShipmentID($value = false)
    {
        if (!$value)
            return false;

        $this->shipment_id = $value;
        $this->shipment = $this->CI->shipping_lib->getByID($this->shipment_id);
    }

    function setWonBy($value = false)
    {
        if (!$value)
            return false;

        $this->won_by = strtolower($value);
    }

    function setFinalWeight($value = false)
    {
        if (!$value)
            return false;

        $this->final_weight = $value;
    }

    protected function markWeightDisputeClose()
    {
        if (empty($this->shipment))
            return false;

        $this->save['weight_dispute_closed'] =  '1';

        return true;
    }

    function applyCNForWeight()
    {
        if (!$this->shipment || $this->final_weight < 0)
            return false;


        $dispute_closed = $this->applyNewWeight();

        if (!$dispute_closed)
            return false;

        $this->saveData();

        return true;
    }


    function closeWeightDispute()
    {

        if (!$this->shipment || !$this->won_by)
            return false;

        if ($this->shipment->weight_applied_date <= strtotime('2020-09-22 00:00:00'))
            return false;

        
        //weight dispute already closed
        if ($this->shipment->weight_dispute_closed == '1')
            return false;

         
        $dispute_closed = false;

        if ($this->final_weight > 0) {
            //apply charges based on new weight
           
            $dispute_closed = $this->applyNewWeight();
        } else {

            if ($this->shipment->pending_weight_charges > 0)
                $dispute_closed = $this->applyPendingWeightCharges();

            elseif ($this->shipment->extra_weight_charges > 0)
                $dispute_closed = $this->processExtraWeightCharges();
            else
                $dispute_closed = true;
        }

        if (!$dispute_closed)
            return false;

        $this->markWeightDisputeClose();

        $this->saveData();

        return true;
    }

    protected function saveData()
    {
        if (empty($this->save))
            return false;

        $this->CI->shipping_lib->update($this->shipment->id, $this->save);
        return true;
    }
    protected function applyNewWeight()
    {
       
        if ($this->final_weight <= 0)
            return false;

        $this->CI->load->library('admin/orders_lib');
        $order = $this->CI->orders_lib->getByID($this->shipment->order_id);

        if (!$order)
            return false;

        $this->CI->load->library('courier_lib');
        $courier = $this->CI->courier_lib->getByID($this->shipment->courier_id);

        if (!$courier)
            return false;

        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($this->shipment->warehouse_id);

        if (!$warehouse)
            return false;

        $this->CI->load->library('admin/user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);
       
       
        //this b2b condition 
        if($user->is_franchise == 'yes' && $this->shipment->order_type == 'cargo')
        {     
            // if ($this->final_weight > $this->shipment->courier_actual_weight)
            //       return false;

                  
            $this->applyWeightB2bEsacalation($this->shipment, $order, $warehouse, $user);
            return true;
        }


      

        $this->CI->load->config('pricing');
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
       
        $pricing->setCourier($this->shipment->courier_id);
        $pricing->setUserFranchise($user->is_franchise);
        $pricing->setBaseFreight($this->shipment->base_freight);
        $pricing->setRtoFreight($this->shipment->base_rto_freight);
        $pricing->setExtraFreight($this->shipment->base_add_weight_freight);
        if (strtolower($order->order_payment_type) == 'reverse'){
            $pricing->setOrigin($order->shipping_zip);
            $pricing->setDestination($warehouse->zip);
            $pricing->setType('reverse');
        }else{
            $pricing->setOrigin($warehouse->zip);
            $pricing->setDestination($order->shipping_zip);
        }
        $pricing->setWeight($this->final_weight);
        $shipping_cost = $pricing->calculateCost();

        if (empty($shipping_cost))
            return false;

        $chargeable_amount = $shipping_cost['courier_charges'];
        $old_shipping_charges = $this->shipment->courier_fees;
        
        $this->CI->load->library('wallet_lib');

        $old_shipping_charges = $this->shipment->courier_fees;
        $old_extra_charges = $this->shipment->extra_weight_charges;
        $new_extra_charges = round($chargeable_amount - $old_shipping_charges, 2);


        $this->save['pending_weight_charges'] = '0';
        $this->save['charged_weight'] = $this->final_weight;

        $this->releaseHoldRemittance();

        if ($old_extra_charges <= 0 && $new_extra_charges > 0) {
          
            return $this->applyNewExtraWeightCharges($new_extra_charges);
        }
       
        return $this->adjustExtraWeightCharges($new_extra_charges);
    }

    function applyNewExtraWeightCharges($amount = false)
    {
        if (!$amount)
            return false;


        $this->applyForwardWeightCharges($amount);

        $this->save['extra_weight_charges'] = $amount;

        if ($this->shipment->ship_status == 'rto') {
            $this->applyRTOWeightCharges($amount);
            $this->save['rto_extra_weight_charges'] = $amount;
        }
       
        return true;
    }

    function adjustExtraWeightCharges($amount = false)
    {

        if ($amount < 0)
            $amount = '0';


        if ($this->shipment->extra_weight_charges <= $amount)
            return true;

        //refund extra charges if any
      
        // $extra_charges = round($this->shipment->extra_weight_charges - $amount);

        $extra_charges = $this->shipment->extra_weight_charges - $amount;


        if ($extra_charges <= 0)
            return true;

        $this->refundForwardWeightCharges($extra_charges);
        $this->save['extra_weight_charges'] = $amount;

        if ($this->shipment->ship_status == 'rto' && $this->shipment->rto_extra_weight_charges > 0) {
            $this->refundRTOWeightCharges($extra_charges);
            $this->save['rto_extra_weight_charges'] = $amount;
        }

        return true;
    }

    function processExtraWeightCharges()
    {
        if ($this->shipment->extra_weight_charges <= 0 ||  $this->shipment->weight_dispute_closed == '1')
            return false;

        switch ($this->won_by) {
            case 'seller':
                return $this->applyExistingChargesToSeller();
                break;
            case 'courier':
                return  $this->applyExistingChargesToCourier();
                break;
            default:
                return false;
        }

        return true;
    }

    protected function applyExistingChargesToSeller()
    {
        if (empty($this->shipment))
            return false;

        $this->refundForwardWeightCharges();
        $this->refundRTOWeightCharges();


        $this->save['pending_weight_charges'] = '0';
        $this->save['extra_weight_charges'] = '0';
        $this->save['rto_extra_weight_charges'] = '0';
        $this->save['charged_weight'] = '0';

        $this->releaseHoldRemittance();

        return true;
    }

    protected function applyExistingChargesToCourier()
    {
        if (empty($this->shipment))
            return false;

        $this->save['pending_weight_charges'] = '0';

        $this->releaseHoldRemittance();

        return true;
    }

    function applyAndSavePendingWeightCharges()
    {
        if ($this->shipment->weight_applied_date <= strtotime('2020-09-22 00:00:00'))
            return false;

        $applied = $this->applyPendingWeightCharges();
        if (!$applied)
            return false;

        $this->saveData();

        return true;
    }


    function applyPendingWeightCharges()
    {
        if (empty($this->shipment))
            return false;

        if ($this->shipment->pending_weight_charges <= 0 || $this->shipment->weight_dispute_closed == '1')
            return false;

        switch ($this->won_by) {
            case 'seller':
                return $this->applyPendingChargesToSeller();
                break;
            case 'courier':
                return  $this->applyPendingChargesToCourier();
                break;
            default:
                return false;
        }
        return true;
    }

    protected function applyPendingChargesToCourier()
    {
        if (empty($this->shipment))
            return false;

        $this->applyForwardWeightCharges();

        $this->save['extra_weight_charges'] = $this->shipment->pending_weight_charges;

        if ($this->shipment->ship_status == 'rto') {
            $this->applyRTOWeightCharges();
            $this->save['rto_extra_weight_charges'] = $this->shipment->pending_weight_charges;
        }

        $this->save['pending_weight_charges'] = '0';

        $this->releaseHoldRemittance();

        return true;
    }

    protected function applyPendingChargesToSeller()
    {
        if (empty($this->shipment))
            return false;

        $this->save['pending_weight_charges'] = '0';
        $this->save['charged_weight'] = '0';


        $this->releaseHoldRemittance();

        return true;
    }

    protected function releaseHoldRemittance()
    {
        $this->CI->user_lib->hold_release_remittance($this->shipment->user_id, $this->shipment->pending_weight_charges, 'release');
    }

    protected function applyForwardWeightCharges($amount = false)
    {
        if (empty($this->shipment))
            return false;

        $set_amount = $this->shipment->pending_weight_charges;

        if ($amount)
            $set_amount = $amount;

        //charge balance from customer wallet
        $wallet = new Wallet_lib();
        $wallet->setUserID($this->shipment->user_id);
        $wallet->setAmount($set_amount);
        $wallet->setTransactionType('debit');
        $wallet->setNotes('Extra Weight Charges Applied');
        $wallet->setTxnFor('shipment');
        $wallet->setRefID($this->shipment->id);
        $wallet->setTxnRef('extra_weight');

        if (!$wallet->creditDebitWallet())
            return false;

        return true;
    }

    protected function applyRTOWeightCharges($amount = false)
    {
        if (empty($this->shipment))
            return false;

        if ($this->shipment->ship_status != 'rto')
            return false;

        $set_amount = $this->shipment->pending_weight_charges;

        if ($amount)
            $set_amount = $amount;

        $wallet = new Wallet_lib();
        $wallet->setUserID($this->shipment->user_id);
        $wallet->setAmount($set_amount);
        $wallet->setTransactionType('debit');
        $wallet->setNotes('RTO Extra Weight Charges Applied');
        $wallet->setTxnFor('shipment');
        $wallet->setRefID($this->shipment->id);
        $wallet->setTxnRef('rto_extra_weight');

        if (!$wallet->creditDebitWallet())
            return false;

        return true;
    }

    protected function refundForwardWeightCharges($amount = false)
    {
        if (empty($this->shipment))
            return false;


        if (!$amount) {
            if ($this->shipment->extra_weight_charges <= 0)
                return false;

            $amount = $this->shipment->extra_weight_charges;
        }

        //charge balance from customer wallet
        $wallet = new Wallet_lib();
        $wallet->setUserID($this->shipment->user_id);
        $wallet->setAmount($amount);
        $wallet->setTransactionType('credit');
        $wallet->setNotes('Extra Weight Charges Refunded');
        $wallet->setTxnFor('shipment');
        $wallet->setRefID($this->shipment->id);
        $wallet->setTxnRef('extra_weight');

        if (!$wallet->creditDebitWallet())
            return false;

        return true;
    }

    protected function refundRTOWeightCharges($amount = false)
    {
        if (empty($this->shipment))
            return false;

        if ($this->shipment->ship_status != 'rto')
            return false;

        if (!$amount) {
            if ($this->shipment->rto_extra_weight_charges <= 0)
                return false;

            $amount = $this->shipment->rto_extra_weight_charges;
        }


        $wallet = new Wallet_lib();
        $wallet->setUserID($this->shipment->user_id);
        $wallet->setAmount($amount);
        $wallet->setTransactionType('credit');
        $wallet->setNotes('RTO Extra Weight Charges Refunded');
        $wallet->setTxnFor('shipment');
        $wallet->setRefID($this->shipment->id);
        $wallet->setTxnRef('rto_extra_weight');

        if (!$wallet->creditDebitWallet())
            return false;

        return true;
    }


     //  b2b apply weight start code
     function applyWeightB2bEsacalation($shipment = array(), $order =  array(), $warehouse =  array(), $user =  array()){

        $no_of_boxes  = isset($order->no_of_boxes) ? $order->no_of_boxes : 1;
        $courier_charges = 0;
        $this->CI->load->library('Cargo_pricing_extra_lib');
        $pricing = new Cargo_pricing_extra_lib();
        $pricing->setPlan($user->cargo_pricing_plan);
        $pricing->setCourier($shipment->courier_id);
        $pricing->setOrderId($order->id);
        $pricing->setNoBox($no_of_boxes);
        $pricing->setShipmentId($shipment->id); /// add this
        
        if (strtolower($order->order_payment_type) == 'reverse'){
            
            $pricing->setOrigin($order->shipping_zip);
            $pricing->setDestination($warehouse->zip);
            $pricing->setType('reverse');
        }else{
            
            $pricing->setOrigin($warehouse->zip);
            $pricing->setDestination($order->shipping_zip);
        }
       


        $bille_weight      = round(($this->final_weight / 1000), 2);

        $calculated_weight = round(($shipment->calculated_weight / 1000), 2);

        $final_weight = ceil($bille_weight) - ceil($calculated_weight);
        $f_weight = $final_weight * 1000;

        $shipping_cost = array();
        if(!empty($f_weight)){
            $pricing->setOldWeight($calculated_weight);
            $pricing->setWeight($f_weight);
             $shipping_cost = $pricing->frB2bCalculateCost();
        }


        if (!empty($shipping_cost)) {
            
            $courier_charges += $shipping_cost['total'];
        }

        $chargeable_amount = $courier_charges;

        $this->CI->load->library('wallet_lib');

        if($chargeable_amount){
            $new_extra_charges = $chargeable_amount;
        }else{
            $new_extra_charges = 0;
        }
      
        $old_extra_charges = $this->shipment->extra_weight_charges;

        $this->save['pending_weight_charges'] = '0';
        $this->save['charged_weight'] = $f_weight;
     
        $this->releaseHoldRemittance();

        if ($old_extra_charges <= 0 && $new_extra_charges > 0) {
          
            return $this->applyNewExtraWeightCharges($new_extra_charges);
        }
       
        return $this->adjustExtraWeightCharges($new_extra_charges);


        // if($chargeable_amount){
        //     return $this->applyNewExtraWeightCharges($new_extra_charges);
        // }

        // return $this->adjustExtraWeightCharges($new_extra_charges);
       
    }
    
}
