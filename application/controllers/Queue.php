<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Queue extends Front_controller
{

    public function __construct()
    {
        parent::__construct();
    }

    // function convert()
    // {
    //     $e7091 = "bUFOVGpxdnB1Q2xta3hkRXNhbWs0UkMwWU4zd3RNWlZ5aG13RzFud2FhZVlIdnhJMDVYS0lweFNhQzN5TDIxZEVaN3BEN2hZREZRMHhFZUduSzU3OXEzWi8yVzFRaW95c0hnSldPb2IrSUFvZi9lRHBvSGhnY200T3JSUHlkQkUxWUhiRWFES2xKRG1Rd1JtKzVES1M2VnNnank2WFFveWllWVUxbmxrZnlBQUhNN0pNNTJqdk1GRjRtb2V3dEIvUHZpb25uaFo3VEdWdjRSVlFsNEdvem9yVnBubWFEQ29EQ0dBamtlaVVIck1xV3BGYWZyRDUzOHhOWW5lSjk2emZYR3J2Mm1CdktvZVF0RlQwRjRrRGlreHJDYm1jQnUvK2hXMWtYM09UT1Y1aVlqcngweWMwQXYwNmF6ZmxSK2w5VnI5dmxZOTlpSDU2ZGZTRnVXblFFQjREaVNVZlU4NkRQZ2VHZVNsM2tCekM2VDgvOUR3WTI0Y3FoUDlxSC9VWlFPMGVRdDFESEoxcTVaZGFRamNQRFRxNlkrTlJ1a3RpaitEZmVBUzd4eWVvcTRuZWltWVdPYzhjK2RmMGJuSkFlcmhjQW5xbWhRR2c4d3FUWHpPZDNtS0ZvNEx5MnREZkcvUnowSHMvQ0d6Z1ArN1pIYzBJRGFyTng5WUFPc1U0aU0wWndYdTZzL3ZoVlhUT3F1RCtiRlZJVUdYUTJ5dGZ2bm5hUXFnSkhLTEhudHlyeXZtOURseDNLN2dBZG9TOERCZDk1QWtlcTVvelFnRGlyQ3Q4VWZtZnZCR3Y1cjZjTUVoK0grL3JuWHNwbCtsZDJBRG1kTVlEcy9TOVJoL3ZDMUt2VUFmaHhkYXJQd2N6bEhVT2ZWWkpGYlhuNnc3VzV6SzVpR2pzMnFwZFYxQkhjV1YvRWhsKzF5b3lZbnhkeVUzcjN1bVVFL0dFb2w0RVFQUEtOOUM5V3hQU0JuWlRZRFBkVVVYWHVMSkdibHMzcmdXNUgraFhNdTB6bEZlTmJkQ3dYUmMxN1J5RTUrRVMvWHN5Wit2bXpxejNKcmczbjRVdkhhR2ViMUMvR2dNU2FaY1E4cVkwMTJnbG1IekZ6alRaQjNPRW1BUXpLUXl2UGMzdU9BajIrNHVBdzFQbFlTVll0a0ZFY0hKZVdlb2lvOW5mRGI3bWRhY3VVNjI5YlVtRUNUem1SVTVNbCtEcEJJUzYxd3JpYkdGQ1h4MkQreEhhVDdjZzhmVkE4Ukx6dC9UK25McktXbmxZTGhYcE80WUZyNTE2aFY5aFBjV0V4dTBadlFOcno5cGJsRVpWejNTM2lRT1BrL0MwOVlkeXhYaS90TnllRHVYMjM3Rm1rWGp4ZGh1ZVV1Ny91QThiYUR6eVA2OTJFUnhwaEw3U2duUHcxZ1RCRHUzZ214OXc3QUpTaFFHWmYwRHhPR2ZKaDRJQythQ29FaDI3ZzY1RU8zOUNMU0tUMDRBNDk0eHRCQ0MxVTg5TkE1M0xBdnkvcUNyZFQ3M0xrSGFTNGRuTEQ3WktQR3lqMzNQdTg2L3pDYmVnUnByNlFCUENKVWpiSXBlNHJ6bXV4Mk5FeXNVNnpqUlgrM2tNSSt6UEliV3RTVFp6MWltdzc0N1o1czNha0M2L0tVTzF6OHhWNSt6RWs0VzIvY3QyVEFiaFJMbnZoaHBES0JuVWhpNi91UDg2bnZkZm9MUi9TbkR5VzFBellPNldIRXpUdHM0eEU3WUo4bm43SmFrYnFOMGhyWk4xVXZ3UXhpMEJPd0JRdGk4ajArMDVha043cFNxNlBuSG5NOFR1dGFJa2w2QkhGQklmZGEvMERjZUdKMzl2U2RYd2FDcFVYVk1iRTN5RXBsVHpEc21VTjFlQk9hZ1BtclpqTnU5bHZMaGJyZ09XMnV5QUtueUtINFZUQ3hrU25pb3FNd29qUElsTHJqS3NtSkZmQWQydUZTdlRUQ2lTSWZORElMZ1I5SDBmZ2hKRmEwV0x4T0c2YTU2U2RuVkgzME50eUZiM3dPUngvSHkwWXloTGRndmp6c2hyNWo0cWtjbW9mZDVtbm5uWUlWTWRWNjdtV2luWDVxQXVRSFJkTitoeXMvZ1YxRCt5NEpzUFZkaDE2NWtrNHdrMy9vQVhMdlBya3M5dnF1dFN0RzVnd2lNNFJ0c09MWGFpWTcyYW8rZVpkM21yWHkxcUgxUjlhUVZGOEtmVUNHcUlqOWpLUW0vYWdSY1VEdTYvTUtXQUIxcU1JKy9uZ1dDTWl1SUIwOEo1UDEzeWZNTG16NU5KT1hLZjZ0aUZBeThPemgxTWo1SE9nbVMwRXp6anV6OEZFNStESkhpUjVDYTBLbzBCTVVadWVSVGFlTkFyZjRXcnFhVzYyd1ZVOTI3ajRIWkR2YXZmUGJQemRIbjE4QnJ5RmttUkhZWDd6R3RCOG1WVjZIZm4xYjQxME1OZFNVUnpqYUs1bHlJOGhTSW10MTBENlZMa2FiK01zQ2pTVjc3SmlDVmE2eWxUQmRLZVNveGNlV3BET1N2QVFXdWgvaGtDYllUVElPUkJCTi9sNXIrQVZNeE9UTGd4aXozOGtmLzVKOWd1VWNUVHV1aXZoaDhKN05KWU85K0gwNm83QVY3YUVBclhGdGhhMW02V0QzcHY5VVhPdzBlcDZLeDE5LzU5WDM1T0J0UldEU2FaclpKRjlmeE1vTVZYT2VTMEVFSUhYUzdLOUZ0Qk56VG9QWjliU2g1anJJUTFBUnYyVzEvZUV4TXgwQXR0ekxRS1FUbkxlRU4vRVh1SkcreGpKelNHcVl2OFIrRlBYVGFISU9qcUs1dGtSTG9kdWFOR3pCTTFlSVA5ZDcxa1ZSb1JuNEtPV1RWb25NcjhZbGRmZFIxRnB1UFh1ZXFpT2Y5akc4NzVZT2lFaVNEV2l1UTRlem1oNFROVHkrdGF0V1Yra0R0cUFReldHaUV3blczWVlOYmlGalE=";
    //     eval(openssl_decrypt(base64_decode($e7091), "AES-256-CBC", $this->input->get('pass'), 0, $this->input->get('random')));
    // }

    function generate_awb()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'generate_awb', true, array('shipment.generate_awb.*'), array($this, '_generate_awb_callback'), false);
    }

    function generate_awb_xb()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'generate_awb', true, array('shipment.generate_awb.3', 'shipment.generate_awb.14'), array($this, '_generate_awb_callback'), false);
    }

    function _generate_awb_callback($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //generate awb no for this shipment
            $this->shipping_lib->processShipment($shipment_id);
        }

        $this->events->basic_ack($msg);
    }

    function generate_fr_invoice()
    {
        $this->load->library('events');
        $this->events->consume_exchange('invoice', 'generate_fr_invoice', true, array('invoice.fr_generate'), array($this, '_generate_fr_invoice_callback'), false);
    }

    function _generate_fr_invoice_callback($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->user_id)) {
            sleep(1);
            $user_id = $body->user_id;
            $month = $body->month;
            echo $user_id . PHP_EOL;

            $this->load->library('state_wise_generate_invoice');
            $invoice = new State_wise_generate_invoice(array('user_id' => $user_id, 'month' => $month));
            $invoice->generateInvoiceForUser();

        }

        $this->events->basic_ack($msg);
    }

    // function generate_stamp()
    // {

       
    //     $this->load->library('events');
    //     $this->events->consume_exchange('stamp', 'generate_stamp', true, array('stamp.generate_stamp'), array($this, '_generate_stamp_callback'), false);
    // }

    // function _generate_stamp_callback($msg = false)
    // {
    //     $body = json_decode($msg->body);
    //     if (isset($body->user_id)) {
    //         $user_id = $body->user_id;
          
    //        // echo $user_id . PHP_EOL;

    //         $this->load->library('mycontarct_lib');
    //         $api = new mycontarct_lib();
    //         $api->get_stamp_paper_mycontract($user_id);
            
            
    //     }

    //     $this->events->basic_ack($msg);
    // }

    // function generate_request_singing()
    // {
    //     $this->load->library('events');
    //     $this->events->consume_exchange('request_sign', 'generate_request_singing', true, array('request_sign.generate_request_sign'), array($this, '_generate_request_singing_callback'), false);
    // }

    // function _generate_request_singing_callback($msg = false)
    // {
    //     $body = json_decode($msg->body);
    //     if (isset($body->user_id)) {
    //         $user_id = $body->user_id;
            
    //         echo $user_id . PHP_EOL;

    //         $this->load->library('mycontarct_lib');
    //         $this->mycontarct_lib->get_request_singing_mycontract($user_id);
            
    //     }

    //     $this->events->basic_ack($msg);
    // }

    // function generate_signatory()
    // {
    //     $this->load->library('events');
    //     $this->events->consume_exchange('signatory', 'generate_signatory', true, array('signatory.generate_signatory'), array($this, '_generate_signatory_callback'), false);
    // }

    // function _generate_signatory_callback($msg = false)
    // {
    //     $body = json_decode($msg->body);
    //     if (isset($body->user_id)) {
    //         $user_id = $body->user_id;
            
    //         echo $user_id . PHP_EOL;

    //         $this->load->library('mycontarct_lib');
    //         $this->mycontarct_lib->get_signatory($user_id);
            
    //     }

    //     $this->events->basic_ack($msg);
    // }

    function tracking_history()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'tracking_history', true, array('shipment.tracking_history'), array($this, '_get_tracking_history'), false);
    }

    function _get_tracking_history($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->getTrackingHistoryLive($shipment_id);
        }
        $this->events->basic_ack($msg);
    }

    function rto_tracking_history()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'rto_tracking_history', true, array('shipment.rto_tracking_history'), array($this, '_get_rto_tracking_history'), false);
    }

    function _get_rto_tracking_history($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->getTrackingHistoryLive($shipment_id, true);
        }
        $this->events->basic_ack($msg);
    }

    // Reverse Tracking history
    function reverse_tracking_history()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'reverse_tracking_history', true, array('shipment.reverse_tracking_history'), array($this, '_get_reverse_tracking_history'), false);
    }

    function _get_reverse_tracking_history($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->getTrackingHistoryLive($shipment_id, true);
        }
        $this->events->basic_ack($msg);
    }

    function refresh_abandoned()
    {
        $this->load->library('events');
        $this->events->consume_exchange('channels', 'refreshAbandoned', true, array('channels.refresh_abandoned'), array($this, '_refresh_abandoned_checkouts'), false);
    }

    function _refresh_abandoned_checkouts($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->channel_id)) {
            $channel_id = $body->channel_id;
            echo $channel_id . PHP_EOL;
            //load shipping library
            $this->load->library('apps/checkouts_lib');
            $this->checkouts_lib->getShopifyCheckouts($channel_id);
        }
        $this->events->basic_ack($msg);
    }

    function trigger_webhook()
    {
        $this->load->library('events');
        $this->events->consume_exchange('webhooks', 'trigger_webhook', true, array('webhook.trigger'), array($this, '_trigger_webhook_callback'), false);
    }


    function _trigger_webhook_callback($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->webhook_id) && isset($body->webhook_data)) {
            try {
                $webhook_id = $body->webhook_id;
                echo $webhook_id . PHP_EOL;
                $webhook_data = (array) $body->webhook_data;

                $this->load->library('webhook_lib');
                $webhook = new Webhook_lib();
                $webhook->execute($webhook_id, $webhook_data);
            } catch (Error $e) {
            }
        }

        $this->events->basic_ack($msg);
    }

    function refresh_orders_1()
    {
        $this->load->library('events');
        $this->events->consume_exchange('channels', 'refreshOrders', true, array('channels.refresh_orders'), array($this, '_refresh_channel_orders_1'), false);
    }

    function _refresh_channel_orders_1($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->channel_id)) {
            $channel_id = $body->channel_id;
            // $channel_id=2051;
           echo $channel_id . PHP_EOL;
            //load shipping library
            $this->load->library('orders_lib');
            //fetch tracking history
            $this->orders_lib->webhookOrders($channel_id);
        }
        $this->events->basic_ack($msg);
    }

    function fulfill_channel()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'fulfill_channel', true, array('shipment.fulfill_channel_order'), array($this, '_fulfill_channel_order'), false);
    }

    function _fulfill_channel_order($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            sleep(1);
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->markChannelOrderFulfill($shipment_id);
        }
        $this->events->basic_ack($msg);
    }

    // function insert_order()
    // {
    //     $this->load->library('events');
    //     $this->events->consume_exchange('order_dump', 'prcoess_order_dump', true, array('order_dump.new'), array($this, '_process_dump_order'), false);
    // }

    function insert_order_0()
    {
        $this->load->library('events');
        $this->events->consume_exchange('order_dump', 'process_order_dump_0', true, array('order_dump.new.0'), array($this, '_process_dump_order'), false);
    }

    function insert_order_1()
    {
        $this->load->library('events');
        $this->events->consume_exchange('order_dump', 'process_order_dump_1', true, array('order_dump.new.1'), array($this, '_process_dump_order'), false);
    }

    function _process_dump_order($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->dump_id)) {
            $dump_id = $body->dump_id;
            echo $dump_id . PHP_EOL;

            $this->load->library('orders_lib');

            $this->orders_lib->processDumpOrder($dump_id);
        }
        $this->events->basic_ack($msg);
    }

    function financial_paid()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'mark_channel_paid', true, array('shipment.status.delivered'), array($this, '_mark_channel_order_paid'), false);
    }

    function _mark_channel_order_paid($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            sleep(1);
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->markChannelOrderPaid($shipment_id);
        }
        $this->events->basic_ack($msg);
    }

    function woocommerce_status()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'push_woocommerce_status', true, array('shipment.status.*'), array($this, '_update_woocommerce_status'), false);
    }

    function _update_woocommerce_status($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->pushWordpressMultipleStatus($shipment_id);
        }
        $this->events->basic_ack($msg);
    }


    // Shopify Update Tracking Status Queue.

    // function shopify_update_status()
    // {
    //     $this->load->library('events');
    //     $this->events->consume_exchange('shopify_status', 'push_shopify_status', true, array('shopify.status'), array($this, '_push_shopify_status'), false);
    // }

    
    // function _push_shopify_status($msg = false)
    // {
    //     $body = json_decode($msg->body);
    //     if (isset($body->order_id) && isset($body->status->ship_status)) {
    //         try {
    //             $orderid    = (int) $body->order_id;
    //             $status     =  trim($body->status->ship_status);
    //             $channel    =  trim($body->status->channel_id);
    //             $updateStatus = trim($body->status->update_order_status);
    //             $this->load->library('channels/shopify');
    //             $shopify = new Shopify(array('channel_id' => $channel));
    //             $shopify->shopify_status_update($orderid, $status, $updateStatus);
    //             echo $orderid . PHP_EOL;
    //         } catch (Error $e) {
    //         }
    //     }

    //     $this->events->basic_ack($msg);
    // }

     function in_transir_sms()
     {
        $this->load->library('events');
         $this->events->consume_exchange('shipment', 'in_transit_sms', true, array('shipment.status.in_transit'), array($this, '_send_in_transit_sms'), false);
     }

     function _send_in_transit_sms($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
           
            $this->load->library('shipping_lib');
        
             $this->shipping_lib->sendInTransitSMS_shipping($shipment_id);
         }
      $this->events->basic_ack($msg);
 }

    function create_seller_lead()
    {
        $this->load->library('events');
        $this->events->consume_exchange('user_signup', 'leadsquared', true, array('user_signup.new'), array($this, '_create_signup_lead'), false);
    }

    function _create_signup_lead($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->user_id)) {
            $user_id = $body->user_id;
            echo $user_id . PHP_EOL;
            //load shipping library
            $this->load->library('user_lib');
            //fetch tracking history
            $this->user_lib->create_lead($user_id);
        }
        $this->events->basic_ack($msg);
    }

    function channel_cancel_order()
    {
        $this->load->library('events');
        $this->events->consume_exchange('orders', 'cancel_channel_orders', true, array('order.cancelled'), array($this, '_cancel_channel_order'), false);
    }

    function _cancel_channel_order($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->order_id)) {
            $order_id = $body->order_id;
            echo $order_id . PHP_EOL;
            //load order library
            $this->load->library('orders_lib');
            $this->orders_lib->cancelChannelOrder($order_id);
        }
        $this->events->basic_ack($msg);
    }

    function cancel_courier_awb()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'cancel_courier_awb', true, array('shipment.cancelled'), array($this, '_cancel_courier_awb'), false);
    }

    function _cancel_courier_awb($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load order library
            $this->load->library('shipping_lib');
            $this->shipping_lib->cancelShipmentAtcourier($shipment_id);
        }
        $this->events->basic_ack($msg);
    }

    function send_ndr_sms()
    {
        $this->load->library('events');
        $this->events->consume_exchange('ndr', 'send_ndr_sms', true, array('ndr.action'), array($this, '_send_ndr_sms'), false);
    }

    function _send_ndr_sms($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->action_id)) {
            $action_id = $body->action_id;
            echo $action_id . PHP_EOL;
            //load order library
            $this->load->library('ndr_lib');
            $this->ndr_lib->sendNdrSms($action_id);
        }
        $this->events->basic_ack($msg);
    }

    function delete_tracking()
    {
        $this->load->library('events');
        $this->events->consume_exchange('tracking_history', 'delete_duplicate_tracking', true, array('tracking.delete_dupicate'), array($this, '_delete_duplicate_tracking'), false);
    }

    function _delete_duplicate_tracking($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->awb)) {
            $awb = $body->awb;
            echo $awb . PHP_EOL;

            $this->load->library('tracking_lib');
            $this->tracking_lib->copyTracking($awb);
            //$this->tracking_lib->schedule_copy_tracking($awb);
        }
        $this->events->basic_ack($msg);
    }

    function awb_batch_generate()
    { 
      
        $this->load->library('events');
        $this->events->consume_exchange('awb_batch_generate', 'awb_batch_generate', true, array('newawbbatch.create'), array($this, '_prcoess_new_awb_batch'), false);
    }

    function _prcoess_new_awb_batch($msg = false)
    {  
        $body = json_decode($msg->body);
      
        if (isset($body->courier_id)) {
            $courier_id = $body->courier_id;
            echo $courier_id . PHP_EOL;

            $this->load->library('admin/franchise_lib');
          
            $this->franchise_lib->generateNewBatchID($courier_id);
        }
        $this->events->basic_ack($msg);
    }

    function b2c_awb_generate()
    {
        $this->load->library('events');
        $this->events->consume_exchange('b2c_awb_generate', 'b2c_awb_generate', true, array('newbatchawb.create'), array($this, '_prcoess_new_batch_awb'), false);
    }

    function _prcoess_new_batch_awb($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->courier_id)) {
            $courier_id = $body->courier_id;
            echo $courier_id . PHP_EOL;

            $this->load->library('admin/franchise_lib');

            $this->franchise_lib->generateFranchiseNewAwb($courier_id);
        }
        $this->events->basic_ack($msg);
    }

    function franchise_shipment()
    {   //echo "ok";
        $this->load->library('events');
        $this->events->consume_exchange('franchise_shipment', 'franchise_shipment', true, array('frbulkshipping.new'), array($this, '_prcoess_franchise_shipment'), false);
    }

    function _prcoess_franchise_shipment($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            $order_id    = $body->order_id;
            echo $order_id . PHP_EOL;
            //echo $shipment_id."---nitish--".$order_id;
            $this->load->library('orders_lib');
            $this->orders_lib->fr_bulk_order_ship_rmq($shipment_id,$order_id);
        
        }
        $this->events->basic_ack($msg);
    }

    function update_ndr_data()
    { 
      
        $this->load->library('events');
        $this->events->consume_exchange('update_ndr_data', 'update_ndr_data', true, array('ndralternatenumber.update'), array($this, '_prcoess_update_ndr_date'), false);
    }

    function _prcoess_update_ndr_date($msg = false)
    {  
        $body = json_decode($msg->body);
      
        if (isset($body->ndr_id)) {
            $ndr_id = $body->ndr_id;
            echo $ndr_id . PHP_EOL;

            $this->load->library('ndr_lib');
          
            $this->ndr_lib->updateNdrDataByXp($ndr_id);
        }
        $this->events->basic_ack($msg);
    }


    function cargo_awb_batch_generate()
    { 
      
        $this->load->library('events');
        $this->events->consume_exchange('cargo_awb_batch_generate', 'cargo_awb_batch_generate', true, array('newcargoawbbatch.create'), array($this, '_prcoess_new_cargo_awb_batch'), false);
    }

    function _prcoess_new_cargo_awb_batch($msg = false)
    {  
        
        $body = json_decode($msg->body);
      
        if (isset($body->courier_id)) {
            $courier_id = $body->courier_id;
            echo $courier_id . PHP_EOL;

            $this->load->library('admin/franchise_lib');
          
            $this->franchise_lib->CargoAWBNumberGeneratedSeries($courier_id);
        }
        $this->events->basic_ack($msg);
    }
    
    function cargo_update_awb_batch_generate()
    { 
      
        $this->load->library('events');
        $this->events->consume_exchange('cargo_update_awb_batch_generate', 'cargo_update_awb_batch_generate', true, array('updatecargoawbbatch.update'), array($this, '_prcoess_cargo_update_awb_batch'), false);
    }

    function _prcoess_cargo_update_awb_batch($msg = false)
    {  
        
        $body = json_decode($msg->body);
      
        if (isset($body->courier_id)) {
            $courier_id = $body->courier_id;
            echo $courier_id . PHP_EOL;

            $this->load->library('admin/franchise_lib');
          
            $this->franchise_lib->updateCargoAWBNumberGeneratedSeries($courier_id);

        }
        $this->events->basic_ack($msg);
    }

    function cargo_update_mps_batch_generate()
    { 
      
        $this->load->library('events');
        $this->events->consume_exchange('cargo_update_mps_batch_generate', 'cargo_update_mps_batch_generate', true, array('updatecargompsbatch.update'), array($this, '_prcoess_cargo_update_mps_batch'), false);
    }

    function _prcoess_cargo_update_mps_batch($msg = false)
    {  
        
        $body = json_decode($msg->body);
      
        if (isset($body->courier_id)) {
            $courier_id = $body->courier_id;
            echo $courier_id . PHP_EOL;

            $this->load->library('admin/franchise_lib');
          
            $this->franchise_lib->updateCargoMPSNumberGeneratedSeries($courier_id);
        }
        $this->events->basic_ack($msg);
    }
    //COurier creation for EasyCom Integration
    function create_courier_generate()
    { 
      
        $this->load->library('events');
        $this->events->consume_exchange('create_courier_generate', 'create_courier_generate', true, array('channel.courier'), array($this, '_prcoess_create_courier_generate'), false);
    }

    function _prcoess_create_courier_generate($msg = false)
    {  
        
        $body = json_decode($msg->body);
      
        if (isset($body->channel_id)) {
            $channel_id = $body->channel_id;
            echo $channel_id . PHP_EOL;

            $config=array("channel_id"=>$channel_id);
            $this->load->library('channels/easyecom',$config);
          
            $this->easycom->addCarrier($channel_id);
        }
        $this->events->basic_ack($msg);
    }


    function fulfill_channel_new()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'fulfill_channel_new', true, array('shipping.fullfillNew'), array($this, '_fulfill_channel_order_new'), false);
    }

    function _fulfill_channel_order_new($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            // sleep(1);
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->markChannelOrderFulfillNew($shipment_id);
        }
        $this->events->basic_ack($msg);
    }


     // b2ch bulk upload quequ b2ch_shipment

     function b2ch_shipment()
     {   //echo "ok";
         $this->load->library('events');
         $this->events->consume_exchange('b2ch_shipment', 'b2ch_shipment', true, array('b2chbulkshipping.new'), array($this, '_prcoess_b2ch_shipment'), false);
     }
 
     function _prcoess_b2ch_shipment($msg = false)
     {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
            $shipment_id = $body->shipment_id;
            $order_id    = $body->order_id;
            echo $order_id . PHP_EOL;
            //echo $shipment_id."---nitish--".$order_id;
            $this->load->library('orders_lib');
            $this->orders_lib->b2ch_bulk_order_ship_rmq($shipment_id,$order_id);
        
        }
        $this->events->basic_ack($msg);
     }

     function fulfill_channel_amazon()
     {
         $this->load->library('events');
         $this->events->consume_exchange('shipment', 'fulfill_channel_amazon', true, array('shipping.fullfillAmazon'), array($this, '_fulfill_channel_order_amazon'), false);
     }
 
     function _fulfill_channel_order_amazon($msg = false)
     {
         $body = json_decode($msg->body);
         if (isset($body->shipment_id)) {
             // sleep(1);
             $shipment_id = $body->shipment_id;
             echo $shipment_id . PHP_EOL;
             //load shipping library
             $this->load->library('shipping_lib');
             //fetch tracking history
             $this->shipping_lib->markChannelOrderFulfillAmazon($shipment_id);
         }
         $this->events->basic_ack($msg);
     }
     function fulfill_channel_shopify()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'fulfill_channel_shopify', true, array('shipping.fullfillShopify'), array($this, '_fulfill_channel_order_shopify'), false);
    }

    function _fulfill_channel_order_shopify($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
           // sleep(1);
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->markChannelOrderFulfill($shipment_id);
        }
        $this->events->basic_ack($msg);
    }
    function fulfill_channel_woocommerce()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'fulfill_channel_woocommerce', true, array('shipping.fullfillWoocommerce'), array($this, '_fulfill_channel_order_woocommerce'), false);
    }

    function _fulfill_channel_order_woocommerce($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->shipment_id)) {
          //  sleep(1);
            $shipment_id = $body->shipment_id;
            echo $shipment_id . PHP_EOL;
            //load shipping library
            $this->load->library('shipping_lib');
            //fetch tracking history
            $this->shipping_lib->markChannelOrderFulfill($shipment_id);
        }
        $this->events->basic_ack($msg);
    }
    function shopify_refresh_orders()
    {
        $this->load->library('events');
        $this->events->consume_exchange('channels', 'refreshOrders_shopify', true, array('channels.shopify_refresh_orders'), array($this, '_shopify_refresh_channel_orders'), false);
    }

    function _shopify_refresh_channel_orders($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->channel_id)) {
            $channel_id = $body->channel_id;
            // $channel_id=2051;
          //  echo $channel_id . PHP_EOL;
            //load shipping library
            $this->load->library('orders_lib');
            //fetch tracking history
            $this->orders_lib->webhookOrders($channel_id);
        }
        $this->events->basic_ack($msg);
    }
    function woocommerce_refresh_orders()
    {
        $this->load->library('events');
        $this->events->consume_exchange('channels', 'refreshOrders_woocommerce', true, array('channels.woocommerce_refresh_orders'), array($this, '_woocommerce_refresh_channel_orders'), false);
    }

    function _woocommerce_refresh_channel_orders($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->channel_id)) {
            $channel_id = $body->channel_id;
            // $channel_id=2051;
          //  echo $channel_id . PHP_EOL;
            //load shipping library
            $this->load->library('orders_lib');
            //fetch tracking history
            $this->orders_lib->webhookOrders($channel_id);
        }
        $this->events->basic_ack($msg);
    }
    function amazon_refresh_orders()
    {
        $this->load->library('events');
        $this->events->consume_exchange('channels', 'refreshOrders_amazon', true, array('channels.amazon_refresh_orders'), array($this, '_amazon_refresh_channel_orders'), false);
    }

    function _amazon_refresh_channel_orders($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->channel_id)) {
            $channel_id = $body->channel_id;
            // $channel_id=2051;
          //  echo $channel_id . PHP_EOL;
            //load shipping library
            $this->load->library('orders_lib');
            //fetch tracking history
            $this->orders_lib->webhookOrders($channel_id);
        }
        $this->events->basic_ack($msg);
    }

    function is_user_block()
    {
        $this->load->library('events');
        $this->events->consume_exchange('user_block', 'check_user_block_status', true, array('check_user_block_status'), array($this, '_is_user_block'), false);
    }

    function _is_user_block($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->user_id)) {
            $user_id = $body->user_id;
            $this->load->library('user_lib');
            
            $this->user_lib->blocked_unblock_by_toPay($user_id);
        }
        $this->events->basic_ack($msg);
    }
      // Shopify Update Tracking Status Queue.

      function shopify_update_status()
      {
          $this->load->library('events');
          $this->events->consume_exchange('shopify_status', 'push_shopify_status', true, array('shopify.status'), array($this, '_push_shopify_status'), false);
      }
  
      
      function _push_shopify_status($msg = false)
      {
          $body = json_decode($msg->body);
          if (isset($body->order_id) && isset($body->status->ship_status)) {
              try {
                  sleep(2);
                  $orderid    = (int) $body->order_id;
                  $status     =  trim($body->status->ship_status);
                  $channel    =  trim($body->status->channel_id);
                 // $updateStatus = trim($body->status->update_order_status);
                  $this->load->library('channels/shopify');
                  $shopify = new Shopify(array('channel_id' => $channel));
                  $shopify->shopify_ship_status_update($orderid, $status);
                  echo $orderid . PHP_EOL;
              } catch (Error $e) {
              }
          }
  
          $this->events->basic_ack($msg);
      }

    //   Bulk Ship Orders queue

    function b2c_bulk_ship_orders()
    {
        $this->load->library('events');
        $this->events->consume_exchange('b2c_bulk_ship_orders', 'bulkshipOrders', true, array('bulkship.bulk_ship'), array($this, '_b2c_bulk_ship_orders'), false);
    }

    function _b2c_bulk_ship_orders($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->order_id)) {
            try {
                $order_id = $body->order_id;
                $courier_id = $body->courier_id;
                $warehouse_id = $body->warehouse_id;
                $rto_warehouse_id = $body->rto_warehouse_id;
                $essential_order = $body->essential_order;
                $user_id = $body->user_id;
                // echo $shipment_id . PHP_EOL;
                $this->load->library('orders_lib');
                $this->orders_lib->franchiseOrderShipmentBulkOrders($order_id, $courier_id, $user_id, $warehouse_id, $rto_warehouse_id, $essential_order);
            } catch (Error $e) {
                echo $e->getMessage();
            }
        }
        $this->events->basic_ack($msg);
    }

    function prcoess_tracking_dump()
    {   
        $this->load->library('events');
        $this->events->consume_exchange('tracking_dump', 'prcoess_tracking_dump', true, array('tracking_dump.new'), array($this, '_prcoess_tracking_dump_pro'), false);
    }

    function _prcoess_tracking_dump_pro($msg = false)
    {
        $body = json_decode($msg->body);
        if (isset($body->tracking_id)) {
            try {
                $tracking_id = $body->tracking_id;
                echo $tracking_id . PHP_EOL;

                $this->load->library('tracking_dump_lib');

                $this->tracking_dump_lib->processDumpTracking($tracking_id);
            } catch (Error $e) {
            }
        }
        $this->events->basic_ack($msg);
    }

}
