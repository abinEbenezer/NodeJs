<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Status_lib extends MY_lib
{

    private $status_map = array(
        'booked' => 'forward',
        'pending pickup' => 'forward',
        'in transit' => 'forward',
        'out for delivery' => 'forward',
        'exception' => 'forward',
        'delivered' => 'forward',
        'rto' => 'rto',
        'lost' => 'forward',
        'damaged' => 'forward',
        'cancelled' => 'cancelled',
    );

    protected $shipment = false;
    protected $shipment_id = false;

    protected $status_data = array();

    protected $shipment_update = array();

    public function __construct($config = array())
    {
        parent::__construct();
        $this->CI->load->library('admin/shipping_lib');
        $this->CI->load->library('wallet_lib');

        if (!empty($config['shipment_id']))
            $this->setShipmentID($config['shipment_id']);

        if (!empty($config))
            $this->status_data = $config;
    }

    function updateStatus()
    {
        if (!$this->shipment)
            return false;
        if (empty($this->status_data['ship_status']))
            return false;
        $new_status = strtolower($this->status_data['ship_status']);
        switch ($new_status)
        {
            case 'in transit':
                $this->CI->load->library('pickups_lib');
                $this->CI->pickups_lib->markPickedUP($this->shipment->id, $this->shipment->user_id);
                $this->savePickupTime();
                break;
            case 'delivered':
                $this->saveDeliveredTime();
                break;
            case 'rto in transit':
            case 'rto delivered':
            case 'rto lost':
            case 'rto damaged':
            case 'rto in transit':
            case 'rto':
                $this->processRTOShipment();
                switch ($new_status) {
                    case 'rto in transit':
                        $this->shipment_update['rto_status'] = 'in transit';
                        break;
                    case 'rto delivered':
                        $this->shipment_update['rto_status'] = 'delivered';
                        break;
                    case 'rto lost':
                        $this->shipment_update['rto_status'] = 'lost';
                        break;
                    case 'rto damaged':
                        $this->shipment_update['rto_status'] = 'damaged';
                        break;
                    default:
                }

                if (!empty($this->status_data['rto_awb'])) $this->shipment_update['rto_awb'] = $this->status_data['rto_awb'];

                $new_status = 'rto';
                break;
            case 'pending pickup':
            case 'out for delivery':
            case 'booked':
            case 'cancelled':
            case 'lost':
            case 'damaged':
            case 'exception':
                break;
            default:
                return false;
        }
        $this->shipment_update['ship_status'] = $new_status;
        if (!empty($this->status_data['event_time']))
        {
            $this->shipment_update['status_updated_at'] = $this->status_data['event_time'];
        }
        $this->shipment->ship_status = $new_status;
        $this->updateShipment();
        $new_status_lib = new Status_lib();
        $new_status_lib->setShipmentID($this->shipment->id);
        $new_status_lib->applyAccurateCharges();
        $this->trigger_webhook();
        return true;
    }


    private function trigger_webhook()
    {
        if (!$this->shipment)
            return false;

        $this->CI->load->library('webhook_lib');
        $this->CI->load->library('orders_lib');
        $platform = $this->CI->orders_lib->getByID($this->shipment->order_id);
        $this->CI->shipping_lib->shopify_tracking($this->shipment, $platform);
        $webhook_data = array(
            'order_id' => $this->shipment->order_id,
            'order_number' => !empty($platform->order_id) ? $platform->order_id : '',
            'awb_number' => $this->shipment->awb_number,
            'event_time' => isset($this->status_data['event_time']) ? $this->status_data['event_time'] : time(),
            'ship_status' => isset($this->status_data['ship_status']) ? $this->status_data['ship_status'] : '',
            'location' => isset($this->status_data['location']) ? $this->status_data['location'] : '',
            'message' => isset($this->status_data['message']) ? $this->status_data['message'] : '',
            'rto_awb' => $this->shipment->rto_awb,
        );
        $webhook = new Webhook_lib();
        $webhook->triggetWebhook($this->shipment->user_id, $this->shipment->id, $webhook_data);
        return true;
    }

    private function updateShipment()
    {
        if (!$this->shipment)
            return false;

        if (empty($this->shipment_update))
            return false;

        $this->CI->shipping_lib->update($this->shipment->id, $this->shipment_update);
    }

    private function savePickupTime()
    {
        if (!$this->shipment)
            return false;

        //shipment is already in transit
        if (in_array($this->shipment->ship_status, array('in transit')))
            return false;

        //shipment status is not booked or pending pickup
        if (!in_array($this->shipment->ship_status, array('booked', 'pending pickup')))
            return false;

        //shipment have pickup time 
        if (!empty($this->shipment->pickup_time))
            return false;


        $this->shipment_update['pickup_time'] = time();

        return true;
    }

    private function saveDeliveredTime()
    {
        if (!$this->shipment)
            return false;
        if (in_array($this->shipment->ship_status, array('delivered')))
            return false;
        if (!empty($this->shipment->delivered_time))
            return false;
        $this->shipment_update['delivered_time'] = $this->status_data['event_time'];
        return true;
    }

    private function processRTOShipment()
    {
        if (!$this->shipment)
            return false;

        //check if rto charges are already applied
        if ($this->shipment->rto_charges > 0)
            return false;

        $this->debitRTOCharges();
        $this->refundCODCharges();
        if ($this->shipment->extra_weight_charges > 0 && $this->shipment->rto_extra_weight_charges <= 0)
            $this->debitRTOExtraWeightCharges();

        $this->shipment_update['cod_reverse_amount'] = $this->shipment->cod_fees;
        $this->shipment_update['rto_charges'] = $this->shipment->courier_fees;
        $this->shipment_update['rto_extra_weight_charges'] = $this->shipment->extra_weight_charges;
        $this->shipment_update['rto_date'] = time();

        return true;
    }


    function setShipmentID($value = false)
    {
        if (!$value)
            return false;

        $this->shipment_id = $value;
        $this->shipment = $this->CI->shipping_lib->getByID($this->shipment_id);
    }

    function applyAccurateCharges()
    {
        if (!$this->shipment)
            return false;

        $this->shipment->ship_status = strtolower($this->shipment->ship_status);

        if (!array_key_exists($this->shipment->ship_status, $this->status_map))
            return false;

        $status_to_charge = $this->status_map[$this->shipment->ship_status];
       

        switch ($status_to_charge) {
            case 'forward':
                $this->applyAccurateForwardCharges();
                break;
            case 'rto':
                $this->applyAccurateRTOCharges();
                break;
            case 'cancelled':
                $this->applyCancelledCharges();
                break;
            default:
                return false;
        }

        $this->updateShipment();
    }

    private function applyAccurateForwardCharges()
    {
        if (!$this->shipment)
            return false;
          
             
       
       


        $this->shipment_update['rto_date'] = '0';

        if ($this->shipment->fees_refunded  == '1') {
            
            $this->debitFreightCharges();

            if ($this->shipment->cod_fees > 0) {
                $this->debitCODCharges();
            }
            $this->shipment_update['fees_refunded'] = '0';
        }

        if ($this->shipment->rto_charges > 0) {
            $this->refundRTOCharges();
            $this->shipment_update['rto_charges'] = '0';
        }

        if ($this->shipment->cod_reverse_amount > 0) {
            $this->debitCODCharges();
            $this->shipment_update['cod_reverse_amount'] = '0';
        }

        if ($this->shipment->rto_extra_weight_charges > 0) {
            $this->refundRTOExtraWeightCharges();
            $this->shipment_update['rto_extra_weight_charges'] = '0';
        }


        return true;
    }

    private function applyAccurateRTOCharges()
    {
        if (!$this->shipment)
            return false;


        $this->shipment_update['delivered_time'] = '0';

        if ($this->shipment->fees_refunded  == '1') {
            $this->debitFreightCharges();

            if ($this->shipment->cod_fees > 0) {
                $this->debitCODCharges();
            }
            $this->shipment_update['fees_refunded'] = '0';
        }

        if ($this->shipment->rto_charges <= 0) {
            $this->debitRTOCharges();
            $this->shipment_update['rto_charges'] = $this->shipment->courier_fees;
        }

        if ($this->shipment->cod_reverse_amount <= 0) {
            $this->refundCODCharges();
            $this->shipment_update['cod_reverse_amount'] = $this->shipment->cod_fees;
        }

        if ((int)$this->shipment->extra_weight_charges > 0 && $this->shipment->rto_extra_weight_charges <= 0) {
            $this->debitRTOExtraWeightCharges();
            $this->shipment_update['rto_extra_weight_charges'] = $this->shipment->extra_weight_charges;
        }


        return true;
    }

    private function applyCancelledCharges()
    {
        if (!$this->shipment)
            return false;

        $update_order = array(
            'fulfillment_status' => 'new',
        );
        $this->CI->load->library('orders_lib');
        $this->CI->orders_lib->update($this->shipment->order_id, $update_order);
        if ($this->shipment->fees_refunded  == '0') {
            if ($this->shipment->order_type== 'cargo') {

            $this->shipment->freight_type_notes='Freight Charges Reversed For Cancelled Shipment';
            }
           
            $this->refundFreightCharges();
            
            if ($this->shipment->cod_fees > 0) {
                $this->refundCODCharges();
            }
             //Refund ODA charge for cargo added by simran
             if ($this->shipment->order_type== 'cargo') {
                $this->shipment->oda_type_notes='ODA Charges Reversed For Cancelled Shipment';
                $this->shipment->ref='freight';
                $this->refundODAcharge();
            }

            $this->shipment_update['fees_refunded'] = '1';
        }

        if ($this->shipment->rto_charges > 0) {
            $this->refundRTOCharges();
            $this->shipment_update['rto_charges'] = '0';
        }

        if ($this->shipment->cod_reverse_amount > 0) {
            $this->debitCODCharges();
            $this->shipment_update['cod_reverse_amount'] = '0';
        }

        return true;
    }


    //debit freight Charges
    private function debitFreightCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->courier_fees;
        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('debit');
        $wallet->setNotes('Freight Charges');
        $wallet->setRefID($this->shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('freight');
        $wallet->creditDebitWallet();
    }

    //refund freight Charges
    private function refundFreightCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->courier_fees;
        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('credit');
        $notes = isset($this->shipment->freight_type_notes) ? $this->shipment->freight_type_notes : 'Freight Charges';
        $wallet->setNotes($notes);
        $wallet->setRefID($this->shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('freight');
        $wallet->creditDebitWallet();
    }

    //Apply COD Charges
    private function debitCODCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->cod_fees;
        if ($amount)
            $fees = $amount;


        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('debit');
        $wallet->setNotes('COD Charges');
        $wallet->setRefID($this->shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('cod');
        $wallet->creditDebitWallet();
    }

    //apply rto charges
    private function debitRTOCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->shipment->user_id);

        if (empty($user))
            return false;

        //get order details
        $this->CI->load->library('orders_lib');
        $order = $this->CI->orders_lib->getByID($this->shipment->order_id);

        if (empty($order))
            return false;

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($this->shipment->warehouse_id);

        if (empty($warehouse))
            return false;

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

        $pricing->setCourier($this->shipment->courier_id);
        $pricing->setBaseFreight($this->shipment->base_freight);
        $pricing->setRtoFreight($this->shipment->base_rto_freight);
        $pricing->setExtraFreight($this->shipment->base_add_weight_freight);
        $pricing->setOrigin($warehouse->zip);
        $pricing->setDestination($order->shipping_zip);
        $pricing->setType($order->order_payment_type);
        $pricing->setAmount($order->order_amount);
        $pricing->setWeight($order->package_weight);
        $pricing->setLength($order->package_length);
        $pricing->setBreadth($order->package_breadth);
        $pricing->setHeight($order->package_height);

        $shipping_cost = $pricing->calculateCost();

        // $fees = $shipping_cost['total_rto_charges'];
        // if ($fees > 0) {
        //     $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        //     $wallet->setAmount($fees);
        //     $wallet->setTransactionType('debit');
        //     $wallet->setNotes('RTO Freight Charges 2');
        //     $wallet->setRefID($this->shipment_id);
        //     $wallet->setTxnFor('shipment');
        //     $wallet->setTxnRef('rto_freight');
        //     $wallet->creditDebitWallet();
        // }

        $type = ' RTO Freight Charges';
        if ($this->shipment->order_type == 'cargo') {
            $type = ' B2B RTO Freight Charges';
            $this->refundODAcharge(); // ODA
        }



        $fees = $this->shipment->courier_fees;
        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('debit');
        $wallet->setNotes($type);
        $wallet->setRefID($this->shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('rto_freight');
        $wallet->creditDebitWallet();

       
    }


    //refund RTO Charges
    private function refundRTOCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->rto_charges;
        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('credit');
        $wallet->setNotes('RTO Freight Charges');
        $wallet->setRefID($this->shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('rto_freight');
        $wallet->creditDebitWallet();
    }

    //refund ODA Charges
    private function refundODAcharge()
    {
        $rto_data = $this->shipment;
        // echo $rto_data->id;
        // pr($this->shipment);

        // echo $rto_data->cargo_charges;  die;

        if (!$rto_data)
            return false;

        if ($rto_data->cargo_charges) {

            $cargo_charges =   json_decode($rto_data->cargo_charges);
            if($cargo_charges && $cargo_charges->oda_charges > 0){
                if (($cargo_charges->oda_total) && ($cargo_charges->oda_total > 0)) {
                    $wallet = new Wallet_lib(array('user_id' => $rto_data->user_id));
                    $wallet->setAmount($cargo_charges->oda_total);
                    $wallet->setTransactionType('credit');
                    $notes = isset($rto_data->oda_type_notes) ? $rto_data->oda_type_notes : 'ODA Charge Reverse Due to RTO ';
                    $ref = isset($rto_data->ref) ? $rto_data->ref : 'rto_freight';
                    $wallet->setNotes($notes);  
                    $wallet->setTxnRef($ref);
                    $wallet->setRefID($rto_data->id);
                    $wallet->setTxnFor('shipment');
                    
                    //revert the fees
                    $wallet->creditDebitWallet();
                
            }
            }
        }
    }

    private function refundCODCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->cod_fees;
        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('credit');
        $wallet->setNotes('COD Charges');
        $wallet->setRefID($this->shipment_id);
        $wallet->setTxnFor('shipment');
        $wallet->setTxnRef('cod');
        $wallet->creditDebitWallet();
    }


    private function refundRTOExtraWeightCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->rto_extra_weight_charges;

        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('credit');
        $wallet->setNotes('RTO Extra Weight Charges');
        $wallet->setTxnFor('shipment');
        $wallet->setRefID($this->shipment->id);
        $wallet->setTxnRef('rto_extra_weight');
        $wallet->creditDebitWallet();
    }

    private function debitRTOExtraWeightCharges($amount = false)
    {
        if (!$this->shipment)
            return false;

        $fees = $this->shipment->extra_weight_charges;

        if ($amount)
            $fees = $amount;

        $wallet = new Wallet_lib(array('user_id' => $this->shipment->user_id));
        $wallet->setAmount($fees);
        $wallet->setTransactionType('debit');
        $wallet->setNotes('RTO Extra Weight Charges');
        $wallet->setTxnFor('shipment');
        $wallet->setRefID($this->shipment->id);
        $wallet->setTxnRef('rto_extra_weight');
        $wallet->creditDebitWallet();
    }
}
