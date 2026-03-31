<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Process_backend extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->_init();
    }

    function _init()
    {
        add_action('users.signup', $this, '_newUserSignup');
        add_action('order_dump.new', $this, '_insertDumpOrder');
        add_action('shipping.new', $this, '_generateAWBCourierWise');
        add_action('shipping.track', $this, '_trackShipment');
        add_action('shipping.track_rto', $this, '_trackRTOShipment');
        add_action('shipping.track_reverse', $this, '_trackreverseShipment');
        add_action('shipping.booked', $this, '_fulfillChannel');
        add_action('shipping.cancelled', $this, '_cancelCourierAWB');
        add_action('shipping.status', $this, '_manageShippingStatus');
        add_action('shipping.status', $this, '_manageException');
        // add_action('shopify.status', $this, '_updateShopifyStatus');
        add_action('webhook.trigger', $this, '_triggerWebhook');
        add_action('channel.create', $this, '_newChannelAdded');
        add_action('channel.create', $this, '_addWebhook');
        add_action('order.cancelled', $this, '_cancelOrderAtChannel');
        add_action('channels.refreshOrders', $this, '_getNewOrders');
        add_action('channels.refreshOrders_shopify', $this, '_getShopifyNewOrders');
        add_action('channels.refreshOrders_woocommerce', $this, '_getWoocommerceNewOrders');
        add_action('channels.refreshOrders_amazon', $this, '_getAmazonNewOrders');

        
        add_action('channels.fetchAbandoned', $this, '_fetchAbandonedCheckouts');
        add_action('invoice.fr_generate', $this, '_generateNewFrInvoice');
        add_action('ndr.new_action', $this, '_sendNDRsms');
        add_action('remittance.paid', $this, '_sendRemittanceEmail');
        add_action('checkout.complete', $this, '_markCheckoutAsRecovered');
        add_action('user.wallet_recharged', $this, '_processPendingShipments');
        add_action('tracking.delete_duplicate', $this, '_deleteDuplicatTracking');
        add_action('newawbbatch.create', $this, '_newawbbatch');
        add_action('newbatchawb.create', $this, '_newbatchawb');
        add_action('frbulkshipping.new', $this, '_franchiseGenerateAWBCourierWise');
        add_action('ndralternatenumber.update', $this, '_ndralternatenumber');
        add_action('b2chbulkshipping.new', $this, '_b2chGenerateAWBCourierWise');
        add_action('newcargoawbbatch.create', $this, '_newcargoawbbatch');
        add_action('updatecargoawbbatch.update', $this, '_updatecargoawbbatch');
        add_action('updatecargompsbatch.update', $this, '_updatecargompsbatch');
        // add_action('stamp.generate_stamp', $this, '_generateNewStamp');
        // add_action('request_sign.generate_request_sign', $this, '_generateNewRequestSign');
        // add_action('signatory.generate_signatory', $this, '_generateNewSignatory');
        // add_action('channel.update', $this, '_addWebhook');
        // add_action('invoice.new', $this, '_sendInvoiceEmail');
        // add_action('invoice_credit.new', $this, '_sendInvoiceCreditNoteEmail');
        
        add_action('shipping.fullfillNew', $this, '_fulfillChannelNew');
        add_action('shipping.fullfillAmazon', $this, '_fulfillChannelAmazon');
        add_action('shipping.fullfillShopify', $this, '_fulfillChannelShopify');
        add_action('shipping.fullfillWoocommerce', $this, '_fulfillChannelWoocommerce');
        add_action('check_user_block', $this, '_check_user_block_status');
        add_action('shopify.status', $this, '_updateShopifyStatus');
        // add_action('bulkship.new', $this, '__bulkshipOrders');
        add_action('tracking_dump.new', $this, '_insertDumpTracking');
        add_action('bulkship.bulk_ship', $this, '__bulkshipOrders');
    }

    function _deleteDuplicatTracking($awb = false)
    {
        if (!$awb)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('tracking_history', array('awb' => $awb), true, 'tracking.delete_dupicate');
        } 
        else {
            $this->CI->load->library('tracking_lib');
            $this->CI->tracking_lib->copyTracking($awb);
            //$this->CI->tracking_lib->schedule_copy_tracking($awb);
        }
    }

    function _newUserSignup($user_id = false)
    {
        if (!$user_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('user_signup', array('user_id' => $user_id), true, 'user_signup.new');
        }
    }

    // function _insertDumpOrder($dump_id = false)
    // {
    //     if (!$dump_id)
    //         return false;

    //     if (ENVIRONMENT != 'development') {
    //         $this->CI->load->library('events');
    //         $this->CI->events->send_to_exchange('order_dump', array('dump_id' => $dump_id), true, 'order_dump.new');
    //     }
    // }

    function _insertDumpOrder($dump_id = false,$channel_id = false)
    {
        if (!$dump_id)
            return false;
        if(empty($channel_id))
            $channel_id =0;
        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $lastDigit = substr($channel_id, -1);
            $queueNumber = $lastDigit % 2;
            $this->CI->events->send_to_exchange('order_dump', array('dump_id' => $dump_id), true, 'order_dump.new.'.$queueNumber);
        } 
    }

    function _processPendingShipments($user_id = false)
    {
        if (!$user_id)
            return false;


        $this->CI->db->select('id');
        $this->CI->db->where('ship_status', 'new');
        $this->CI->db->where('user_id', $user_id);
        $this->CI->db->order_by('created', 'desc');
        $q = $this->CI->db->get('order_shipping');
        $shipments =  $q->result();

        if (empty($shipments))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            foreach ($shipments as $shipment)
                $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment->id), true, 'shipment.generate_awb');
        }

        return true;
    }

    function _markCheckoutAsRecovered($checkout_id = false)
    {
        if (!$checkout_id)
            return false;

        $this->CI->load->library('apps/checkouts_lib');
        $this->CI->checkouts_lib->markAsComplete($checkout_id);
        return true;
    }

    function _sendInvoiceEmail($invoice_id = false)
    {
        if (!$invoice_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('invoice_lib');
            $this->CI->invoice_lib->sendInvoiceEmail($invoice_id);
        }
        return true;
    }

    // function _updateShopifyStatus($order_id = false, $status = false)
    // {
    //     if (!$status || empty($order_id))
    //         return false;

    //     if (ENVIRONMENT != 'development') {
    //         $this->CI->load->library('events');
    //         $this->CI->events->send_to_exchange('shopify_status', array('order_id' => $order_id, 'status' => $status), true, 'shopify.status');
    //     } else {
    //         $this->CI->load->library('channels/shopify');
    //         $shopify = new Shopify(array('channel_id' => $status['channel_id']));
    //         $shopify->shopify_status_update($order_id, $status, $status['update_order_status']);
    //     }
    // }

    function _triggerWebhook($webhook_id = false, $webhook_data = false)
    {
        if (!$webhook_id || empty($webhook_data))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('webhooks', array('webhook_id' => $webhook_id, 'webhook_data' => $webhook_data), true, 'webhook.trigger');
        }
    }

    function _sendInvoiceCreditNoteEmail($invoice_id = false)
    {
        if (!$invoice_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('invoice_lib');
            $this->CI->invoice_lib->sendInvoiceCreditNoteEmail($invoice_id);
        }
        return true;
    }


    function _cancelCourierAWB($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.cancelled');
        } else {
            $this->CI->load->library('shipping_lib');
            $this->CI->shipping_lib->cancelShipmentAtcourier($shipment_id);
        }
        return true;
    }

    function _sendRemittanceEmail($remittance_id = false)
    {
        if (!$remittance_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('admin/remittance_lib');
            $this->CI->remittance_lib->sendRemittanceEmail($remittance_id);
        }

        return true;
    }



    function _sendNDRsms($action_id = false)
    {
        if (!$action_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('ndr', array('action_id' => $action_id), true, 'ndr.action');
        } else {
            $this->CI->load->library('ndr_lib');
            $this->CI->ndr_lib->sendNdrSms($action_id);
        }
    }

    function _generateNewFrInvoice($user_id = false, $month = false)
    {
        
        if (!$user_id)
            return false;

        // if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('invoice', array('user_id' => $user_id, 'month' => $month), true, 'invoice.fr_generate');
        // }
    }

    function _cancelOrderAtChannel($order_id = false)
    {
        if (!$order_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('orders', array('order_id' => $order_id), true, 'order.cancelled');
        }
    }

    function _manageShippingStatus($shipment_id = false, $event = false)
    {
        if (!$shipment_id || empty($event))
            return false;

        $status = strtolower($event['ship_status']);

        $this->CI->load->library('status_lib');

        $shipment_array = $event;

        $shipment_array['shipment_id'] = $shipment_id;

        $status_lib = new Status_lib($shipment_array);

        $status_lib->updateStatus();

        $this->_pushShippingStatus($shipment_id, $status);

        return true;
    }

    function _pushShippingStatus($shipment_id = false, $status = false)
    {
        if (!$shipment_id || !$status)
            return false;

        $status = str_replace(' ', '_', $status);

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, "shipment.status.{$status}");
        }
    }

    function _manageException($shipment_id = false, $event = false)
    {
        $this->CI->load->library('ndr_lib');
        $this->CI->ndr_lib->manageNDRAgainstShipStatus($shipment_id, $event);
        return true;
    }

    function _savePickupTime($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->CI->load->library('shipping_lib');
        $this->CI->shipping_lib->savePickupTime($shipment_id);
        return true;
    }

    function _saveDeliveredTime($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->CI->load->library('shipping_lib');
        $this->CI->shipping_lib->saveDeliveredTime($shipment_id);
        return true;
    }

    function _markPickupRequest($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->CI->load->library('pickups_lib');
        $this->CI->pickups_lib->markPickedUP($shipment_id);
        return true;
    }


    function _generateAWB($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.generate_awb');
        }
    }

    function _generateAWBCourierWise($shipment_id = false, $courier_id = false)
    {

        if (empty($shipment_id) || empty($courier_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.generate_awb.' . $courier_id);
        }
    }

    function _trackShipment($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.tracking_history');
        }
    }

    function _newawbbatch($courier_id = false)
    {    

        if (!$courier_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('awb_batch_generate', array('courier_id' => $courier_id), true, 'newawbbatch.create');
        }
    }


    function _newbatchawb($courier_id = false)
    {

        if (!$courier_id)
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('b2c_awb_generate', array('courier_id' => $courier_id), true, 'newbatchawb.create');
        }
    }

    function _ndralternatenumber($ndr_id = false){

        if (!$ndr_id)
        return false;

        $this->CI->load->library('events');
        $this->CI->events->send_to_exchange('update_ndr_data', array('ndr_id' => $ndr_id), true, 'ndralternatenumber.update');
   
    }

    function _trackRTOShipment($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.rto_tracking_history');
        }
    }

    function _trackreverseShipment($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.reverse_tracking_history');
        }
    }

    function _getNewOrders($channel_id = false)
    {

        if (empty($channel_id))
            return false;

       if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('channels', array('channel_id' => $channel_id), true, 'channels.refresh_orders');
        }
    }

    function _fetchAbandonedCheckouts($channel_id = false)
    {
        if (empty($channel_id))
            return false;



        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('channels', array('channel_id' => $channel_id), true, 'channels.refresh_abandoned');
        }
    }

    function _fulfillChannel($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipment.fulfill_channel_order');
        }
    }

    function _newChannelAdded($channel_id = false)
    {
        if (!$channel_id)
            return false;

        $this->CI->load->library('orders_lib');
        $this->CI->orders_lib->fetchOrders($channel_id);

        return true;
    }

    function _addWebhook($channel_id = false)
    {
        $this->CI->load->library('channels_lib');

        $channel = $this->CI->channels_lib->getBYID($channel_id);
        if (empty($channel))
            return false;

        switch ($channel->channel) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel_id
                );
                $load_name = 'shopify_' . $channel_id;

                // if($channel_id == '2415'){

                //     $this->CI->load->library('channels/shopifyupdated', $config, $load_name);
                //     $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id));
                //     $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'cancelled');
                //     $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'updated');

                // }else{
                    $this->CI->load->library('channels/shopify', $config, $load_name);
                    $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id));
                    $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'cancelled');
                    $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'updated');
                // }
                
                break;
            case 'woocommerce':
                $config = array(
                    'channel_id' => $channel_id
                );
                $load_name = 'woocommerce_' . $channel_id;
                $this->CI->load->library('channels/woocommerce', $config, $load_name);
                $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id));
                $this->CI->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'cancelled');
                break;
            default:
                return false;
        }
        return true;
    }

    // function _generateNewStamp($user_id = false)
    // {
        
        
    //     if (!$user_id)
    //         return false;

    //     //if (ENVIRONMENT != 'development') {
    //         $this->CI->load->library('events');
    //         $this->CI->events->send_to_exchange('stamp', array('user_id' => $user_id), true, 'stamp.generate_stamp');
    //     //}
    // }

    // function _generateNewRequestSign($user_id = false)
    // {
        
    //     if (!$user_id)
    //         return false;

    //     if (ENVIRONMENT != 'development') {
    //         $this->CI->load->library('events');
    //         $this->CI->events->send_to_exchange('request_sign', array('user_id' => $user_id), true, 'request_sign.generate_request_sign');
    //     }
    // }
    // function _generateNewSignatory($user_id = false)
    // {
        
    //     if (!$user_id)
    //         return false;

    //     if (ENVIRONMENT != 'development') {
    //         $this->CI->load->library('events');
    //         $this->CI->events->send_to_exchange('signatory', array('user_id' => $user_id), true, 'signatory.generate_signatory');
    //     }
    // }


    function _franchiseGenerateAWBCourierWise($shipment_id = false, $order_id = false)
    {

        if (empty($shipment_id) || empty($order_id))
            return false;

        if (ENVIRONMENT != 'development') {
           
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('franchise_shipment', array('shipment_id' => $shipment_id, 'order_id' => $order_id), true, 'frbulkshipping.new');
        }


    }
    function _newcargoawbbatch($courier_id = false)
    {   
        if (!$courier_id)
            return false;
       if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('cargo_awb_batch_generate', array('courier_id' => $courier_id), true, 'newcargoawbbatch.create');
        }
    }
    function _updatecargoawbbatch($courier_id = false)
    {
        if (!$courier_id)
        return false;
    if (ENVIRONMENT != 'development') {
        $this->CI->load->library('events');
        $this->CI->events->send_to_exchange('cargo_update_awb_batch_generate', array('courier_id' => $courier_id), true, 'updatecargoawbbatch.update');
    }

    }
    function _updatecargompsbatch($courier_id = false)
    {
        if (!$courier_id)
        return false;
   if (ENVIRONMENT != 'development') {
        $this->CI->load->library('events');
        $this->CI->events->send_to_exchange('cargo_update_mps_batch_generate', array('courier_id' => $courier_id), true, 'updatecargompsbatch.update');
   }

    }
    function _createcourier($channel_id)
    {
        if (!$channel_id)
        return false;
   if (ENVIRONMENT != 'development') {
        $this->CI->load->library('events');
        $this->CI->events->send_to_exchange('create_courier_generate', array('channel_id' => $channel_id), true, 'channel.courier');
  }

    }


    function _fulfillChannelNew($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        // if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipping.fullfillNew');
        // }
    }


    // b2ch rm queue

    function _b2chGenerateAWBCourierWise($shipment_id = false, $order_id = false){

        if (empty($shipment_id) || empty($order_id))
        return false;

    //if (ENVIRONMENT != 'development') {
       
        $this->CI->load->library('events');
        $this->CI->events->send_to_exchange('b2ch_shipment', array('shipment_id' => $shipment_id, 'order_id' => $order_id), true, 'b2chbulkshipping.new');
    //}


    }

    function _fulfillChannelAmazon($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        // if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipping.fullfillAmazon');
        // }
    }
    function _fulfillChannelShopify($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipping.fullfillShopify');
        }
    }
    function _fulfillChannelWoocommerce($shipment_id = false)
    {

        if (empty($shipment_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shipment', array('shipment_id' => $shipment_id), true, 'shipping.fullfillWoocommerce');
        }
    }
    function _getShopifyNewOrders($channel_id = false)
    {

        if (empty($channel_id))
            return false;

     if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('channels', array('channel_id' => $channel_id), true, 'channels.shopify_refresh_orders');
       }
    }
    function _getWoocommerceNewOrders($channel_id = false)
    {

        if (empty($channel_id))
            return false;

       if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('channels', array('channel_id' => $channel_id), true, 'channels.woocommerce_refresh_orders');
       }
    }
    function _getAmazonNewOrders($channel_id = false)
    {

        if (empty($channel_id))
            return false;

      if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('channels', array('channel_id' => $channel_id), true, 'channels.amazon_refresh_orders');
       }
    }

    function _check_user_block_status($user_id =false)
    {
        if (empty($user_id))
            return false;

        if (ENVIRONMENT != 'development') {
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('user_block', array('user_id' => $user_id), true, 'check_user_block_status');
        }
    }
    function _updateShopifyStatus($order_id = false, $status = false)
    {
        if (!$status || empty($order_id))
            return false;
        //if (ENVIRONMENT != 'development') {
            // sleep(2);
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('shopify_status', array('order_id' => $order_id, 'status' => $status), true, 'shopify.status');
        // } 
        
    }

    function __bulkshipOrders($order_id = false, $data = false)
    {
        if (!is_array($data)) {
            return false;
        }
        $order_id = $order_id ?? null;
        $courier_id = $data['courier_id'] ?? null;
        $user_id = $data['user_id'] ?? null;
        $warehouse_id = $data['warehouse_id'] ?? null;
        $rto_warehouse_id = $data['rto_warehouse_id'] ?? null;
        $essential_order = $data['essential_order'] ?? null;

        $requiredParameters = [$order_id, $courier_id, $warehouse_id, $rto_warehouse_id];
        if (array_filter($requiredParameters) !== $requiredParameters) {
            return false;
        }
        $this->CI->load->library('events');
        $this->CI->events->send_to_exchange('b2c_bulk_ship_orders', array('order_id' => $order_id, 'courier_id' => $courier_id, 'user_id' => $user_id, 'warehouse_id' => $warehouse_id, 'rto_warehouse_id' => $rto_warehouse_id, 'essential_order' => $essential_order), true, 'bulkship.bulk_ship');
    }

    function _insertDumpTracking($tracking_id = false, $display_name=false)
    {
        if (!$tracking_id)
            return false;

        if (ENVIRONMENT != 'development') {   

            $queue_name = 'new';
            
            
            $this->CI->load->library('events');
            $this->CI->events->send_to_exchange('tracking_dump', array('tracking_id' => $tracking_id), true, 'tracking_dump.' . $queue_name);
         } else {
            $this->CI->load->library('tracking_dump_lib');
            $this->CI->tracking_dump_lib->processDumpTracking($tracking_id);
        }
    }

}

