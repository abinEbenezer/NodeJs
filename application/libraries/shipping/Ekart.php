<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ekart extends MY_lib
{

    private $api_key;
    private $merchant_code;
    private $api_url;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_key = $this->CI->config->item('ekart_api_key');
        $this->merchant_code = $this->CI->config->item('ekart_merchant_code');
        //$this->api_url = 'https://staging.ekartlogistics.com/v2/'; //demo
        $this->api_url = 'https://api.ekartlogistics.com/v2/'; //live
    }

    function createOrder($order = array())
    {
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }

        $ord = $order['order'];
        $products = $order['products'];
        $customer = $order['customer'];
        $pickup = $order['pickup'];
        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;

        $products_array = array();

        foreach ($products as $product) {
            $products_array[] = array(
                'product_title' => $product['name'],
                'quantity' => $product['qty'],
                'cost' => array(
                    'total_sale_value' => $product['price']
                ),
                'seller_details' => array(
                    'gstin_id' => ''
                ),
                'item_attributes' => array(
                    array(
                        "name" => "order_id",
                        "value" => $ord['shipment_id']
                    ),
                    array(
                        "name" => "invoice_id",
                        "value" => $ord['shipment_id']
                    )
                )
            );
        }

        $post_data = array(
            'client_name' => $this->merchant_code,
            'services' => array(
                array(
                    'service_code' => 'ECONOMY', // REGULAR - AIR, ECONOMY - SURFACE, NDD
                    'service_details' => array(
                        array(
                            'service_leg' => 'FORWARD',
                            'service_data' => array(
                                // 'service_types' => array(
                                //     array(
                                //         'name' => 'regional_handover',
                                //         'vaue' => "true"
                                //     )
                                // ),
                                'vendor_name' => 'Ekart',
                                'amount_to_collect' => (strtolower($ord['payment_method']) == 'cod') ? round($ord['total']) : 0,
                                'source' => array(
                                    'address' => array(
                                        'first_name' => $pickup['name'],
                                        'address_line1' => $pickup['address_1'],
                                        'address_line2' => $pickup['address_2'],
                                        'pincode' => $pickup['zip'],
                                        'city' => $pickup['city'],
                                        'state' => $pickup['state'],
                                        'primary_contact_number' => $pickup['phone'],
                                    )
                                ),
                                'destination' => array(
                                    'address' => array(
                                        'first_name' => $customer['name'],
                                        'address_line1' => $customer['address'],
                                        'address_line2' => $customer['address_2'],
                                        'pincode' => $customer['zip'],
                                        'city' => $customer['city'],
                                        'state' => $customer['state'],
                                        'primary_contact_number' => $customer['phone'],
                                    )
                                ),
                                'return_location' => array(
                                    'address' => array(
                                        'first_name' => $rto['name'],
                                        'address_line1' => $rto['address_1'],
                                        'address_line2' => $rto['address_2'],
                                        'pincode' => $rto['zip'],
                                        'city' => $rto['city'],
                                        'state' => $rto['state'],
                                        'primary_contact_number' => $rto['phone'],
                                    )
                                )
                            ),
                            'shipment' => array(
                                'client_reference_id' => $ord['shipment_id'],
                                'tracking_id' => strtoupper($this->merchant_code) . ((strtolower($ord['payment_method']) == 'cod') ? 'C' : 'P') . sprintf('%010d', explode('/', $ord['shipment_id'])[1]),
                                'shipment_value' => round($ord['total'], 2),
                                'shipment_dimensions' => array(
                                    'length' => array(
                                        'value' => '10', //!empty($ord['length']) ? $ord['length'] : '10',
                                    ),
                                    'breadth' => array(
                                        'value' => '10', //!empty($ord['breadth']) ? $ord['breadth'] : '10',
                                    ),
                                    'height' => array(
                                        'value' => '10', //!empty($ord['height']) ? $ord['height'] : '10',
                                    ),
                                    'weight' => array(
                                        'value' => '0.5', //!empty($ord['weight']) ? round($ord['weight'] / 1000, 2) : '0.5',
                                    ),
                                ),
                                'shipment_items' => $products_array
                            )
                        )
                    )
                )
            )
        );

        $log = new Logs();
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $post_data);

        $post_data = json_encode($post_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_url . 'shipments/create',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Basic " . $this->api_key,
                "HTTP_X_MERCHANT_CODE: " . $this->merchant_code
            ),
            CURLOPT_POSTFIELDS => $post_data,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Request Data', $response);



        $return = array();
        if (empty($response->response)) {
            $this->error = 'Internal Error';
            return false;
        }

        $response = $response->response;

        $r = array();
        if (!empty($response[0]->status)) {
            switch ($response[0]->status) {
                case 'REQUEST_REJECTED':
                    $r['status'] = 'error';
                    $r['awb'] = $response[0]->message[0];
                    break;
                case 'REQUEST_RECEIVED':
                    $r['status'] = 'success';
                    $r['awb'] = $response[0]->tracking_id;
                    break;
            }
        } else {
            $r['status'] = 'error';
            $r['awb'] = $response[0]->api_response_message;
        }

        $return[$ord['shipment_id']] = $r;

        return $return;
    }

    function cancelAWB($awb = false)
    {
        if (!$awb)
            return false;

        $post_data = array(
            'request_id' => 'R04',
            'request_details' => array(
                array(
                    'tracking_id' => $awb,
                    'reason' => 'Seller Cancelled'
                )
            )
        );

        $post_data = json_encode($post_data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_url . 'shipments/rto/create',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "PUT",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Basic " . $this->api_key,
                "HTTP_X_MERCHANT_CODE: " . $this->merchant_code
            ),
            CURLOPT_POSTFIELDS => $post_data,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (empty($response))
            return false;

        return true;
    }




    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $post_data = array(
            'tracking_ids' => [$awb],

        );




        $post_data = json_encode($post_data);


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->api_url . 'shipments/track',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Basic " . $this->api_key,
                "HTTP_X_MERCHANT_CODE: " . $this->merchant_code
            ),
            CURLOPT_POSTFIELDS => $post_data,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);




        if (empty($response->{$awb}))
            return false;


        $return = array();

        foreach ($response as $r_awb => $shipment) {
            $delivered_time = 0;
            $history = array();
            $status_wise_logs = array();
            $hub_wise_logs = array();
            if (!empty($shipment->history)) {
                foreach ($shipment->history as $scan) {
                    $ship_status = $this->getShipStatus($scan->status);
                    $his = array(
                        'event_time' => strtotime($scan->event_date),
                        'status_code' => $scan->status,
                        'location' => $scan->city,
                        'message' => $scan->public_description,
                        'status' => $scan->public_description,
                        'ship_status' => $ship_status,
                    );
                    $history[] = $his;

                    if ($ship_status == 'delivered') {
                        $delivered_time = strtotime($scan->event_date);
                    }

                    $status_wise_logs[$ship_status][] = $his;
                    if (!empty($scan->hub_name) && $scan->status != 'shipment_expected')
                        $hub_wise_logs[strtolower($scan->hub_name)][] = strtotime($scan->event_date);
                }
            }

            $reached_at_des_hub = '';
            if (!empty($hub_wise_logs[strtolower($shipment->assigned_hub->name)])) {
                $reached_at_des_hub = min($hub_wise_logs[strtolower($shipment->assigned_hub->name)]);
            }


            $return_awb = array(
                'delivered_time' => $delivered_time,
                'weight' => (!empty($shipment->weight)) ? $shipment->weight * 1000 :  0,
                'expected_delivery_date' => (!empty($shipment->expected_delivery_date)) ? strtotime($shipment->expected_delivery_date) :  '',
                //'reached_at_destination_hub' => $reached_at_des_hub,
                'history' => $history
            );

            foreach ($status_wise_logs as $sw_key => $s_w_l) {
                switch ($sw_key) {
                    case 'in transit':
                        $transit_logs = $s_w_l;
                        array_multisort(array_column($transit_logs, 'event_time'), SORT_ASC, $transit_logs);
                        $return_awb['pickup_time'] = $transit_logs[0]['event_time'];
                        break;
                    case 'out for delivery':
                        $ofd_logs = $s_w_l;
                        $return_awb['total_ofd_attempts'] = count($ofd_logs);
                        array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                        $i = 0;
                        foreach ($ofd_logs as $of_key => $of_log) {
                            $return_awb['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                            $return_awb['last_attempt_date'] = $of_log['event_time'];
                        }
                        break;
                    case 'delivered':
                        $delivered_logs = $s_w_l;
                        array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
                        $return_awb['delivered_time'] = $delivered_logs[0]['event_time'];
                        break;
                    case 'exception':
                        $exception_logs = $s_w_l;
                        array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                        $return_awb['last_ndr_date'] = $exception_logs[0]['event_time'];
                        $return_awb['last_ndr_reason'] = $exception_logs[0]['message'];
                        break;
                    case 'rto in transit':
                        $rto_logs = $s_w_l;
                        array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                        $return_awb['rto_mark_date'] = $rto_logs[0]['event_time'];
                        break;
                    case 'rto delivered':
                        $rto_d_logs = $s_w_l;
                        array_multisort(array_column($rto_d_logs, 'event_time'), SORT_ASC, $rto_d_logs);
                        $return_awb['rto_delivered_date'] = $rto_d_logs[0]['event_time'];
                        break;
                }
            }

            array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
            $return_awb['shipment_status'] = strtolower($history[0]['status']);

            $return[$r_awb] = $return_awb;
        }



        return $return;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'shipment_created':
            case 'pickup_scheduled':
            case 'out_for_pickup':
            case 'pickup_reattempt':
            case 'pickup_cancelled':
                $ship_status = 'pending pickup';
                break;
            case 'pickup_complete':
            case 'in_transit':
            case 'shipment_expected':
            case 'undelivered':
            case 'untraceable':
                $ship_status = 'in transit';
                break;
            case 'out_for_delivery':
                $ship_status = 'out for delivery';
                break;
            case 'delivered':
                $ship_status = 'delivered';
                break;
            case 'unsuccessful_delivery_attempt_due_to_address_issues':
            case 'undelivered_due_to_rejection_by_customer':
            case 'undelivered_due_to_customer_unavailability':
            case 'undelivered_due_to_cash_unavailability':
            case 'unsuccessful_delivery_attempt_due_to_serviceability_issues':
                $ship_status = 'exception';
                break;
            case 'rto_created':
            case 'rto_received':
            case 'rto_in_transit':
                $ship_status = 'rto in transit';
                break;
            case 'rto_completed':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }
}
