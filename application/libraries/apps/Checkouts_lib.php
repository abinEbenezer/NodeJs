<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Checkouts_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('apps/checkouts_model');
        $this->CI->load->library('channels_lib');

        add_filter('side_menu.menu_filters', $this, '_getMenuItem', 1);
    }

    function _getMenuItem($menu_items = array(), $user_id = false)
    {
        if (!$user_id)
            return $menu_items;

        $stores = $this->CI->channels_lib->getChannelsByChannelName($user_id, false, true);
        if (!empty($stores)) {

            $item = array(
                'name' => 'Abandoned',
                'url' => 'apps/checkouts',
                'permissions' => 'abandoned_checkouts',
                'icon' => 'mdi mdi-cart-outline',
            );

            array_unshift($menu_items, $item);
        }

        return $menu_items;
    }

    function __call($method, $arguments)
    {
        if (!method_exists($this->CI->checkouts_model, $method)) {
            throw new Exception('Undefined method checkouts_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->checkouts_model, $method], $arguments);
    }

    function enableAbandonedChackout($store_id = false)
    {
        if (!$store_id)
            return false;


        $save = array(
            'abandoned_checkouts' => '1',
        );
        $this->CI->channels_lib->update($store_id, $save);
        return false;
    }

    function disableAbandonedChackout($store_id = false)
    {
        if (!$store_id)
            return false;


        $save = array(
            'abandoned_checkouts' => '0',
        );
        $this->CI->channels_lib->update($store_id, $save);
        return false;
    }

    function getShopifyCheckouts($channel_id = false)
    {
        if (!$channel_id)
            return false;

        if (!$channel = $this->CI->channels_lib->getByID($channel_id))
            return false;

       /*  if ($channel->channel != 'shopify')
            return false;
        $this->CI->load->library('channels/shopify');
        $shopify = new Shopify(array('channel_id' => $channel_id));
        $checkouts = $shopify->fetchAbandonedCheckouts(); */

        if ($channel->channel== '')
        return false;

        switch ($channel->channel) {
            case 'shopify':
                $this->CI->load->library('channels/shopify');
                $shopify = new Shopify(array('channel_id' => $channel_id));
                $checkouts = $shopify->fetchAbandonedCheckouts();
                break;

            case 'kwikfunnels':
                $this->CI->load->library('channels/kwikfunnels');
                $kwikfunnels = new Kwikfunnels(array('channel_id' => $channel_id));
                $checkouts = $kwikfunnels->fetchAbandonedCheckouts();
                break;   
            default:
                 break;  
        }

        if (empty($checkouts))
            return false;

        $orders = array();

        foreach ($checkouts as $checkout) {
            $ord = array(
                'checkout_id' => $checkout->id,
                'user_id' => $channel->user_id,
                'channel_id' => $channel->id,
                'checkout_created' => strtotime($checkout->created_at),
                'email' => $checkout->email,
                'order_amount' => round($checkout->total_price, 2),
                'order_payment_type' => $checkout->gateway,
                'completed' => !empty($checkout->completed_at) ? '1' : '0',
                'checkout_url' => $checkout->abandoned_checkout_url,
                'shipping_fname' => !empty($checkout->shipping_address->first_name) ? $checkout->shipping_address->first_name : '',
                'shipping_company_name' => !empty($checkout->shipping_address->company) ? $checkout->shipping_address->company : '',
                'shipping_lname' => !empty($checkout->shipping_address->last_name) ? $checkout->shipping_address->last_name : '',
                'shipping_address' => !empty($checkout->shipping_address->address1) ? $checkout->shipping_address->address1 : '',
                'shipping_address_2' => !empty($checkout->shipping_address->address2) ? $checkout->shipping_address->address2 : '',
                'shipping_phone' => $this->formatPhone(!empty($checkout->shipping_address->phone) ? $checkout->shipping_address->phone : ''),
                'shipping_city' => !empty($checkout->shipping_address->city) ? $checkout->shipping_address->city : '',
                'shipping_state' => !empty($checkout->shipping_address->province) ? $checkout->shipping_address->province : '',
                'shipping_country' => !empty($checkout->shipping_address->country) ? $checkout->shipping_address->country : '',
                'shipping_zip' => preg_replace('/\D/', '', !empty($checkout->shipping_address->zip) ? $checkout->shipping_address->zip : ''),
            );
            if (!empty($checkout->line_items))
                foreach ($checkout->line_items as $product) {
                    $ord['products'][] = array(
                        'product_name' => $product->title,
                        'product_qty' => $product->quantity,
                        'product_sku' => $product->sku,
                        'product_price' => round($product->price, 2),
                    );
                }
            $this->insertOrder($ord);
        }

        return true;
    }

    function insertOrder($order = false)
    {
        if (!$order)
            return false;

        $order_products = !empty($order['products']) ? $order['products'] : array();
        unset($order['products']);

        //get existing checkout
        $existing = $this->getChannelCheckoutID($order['channel_id'], $order['checkout_id']);

        if (!empty($existing)) {
            $this->update($existing->id, $order);
            $checkout_id = $existing->id;
            $this->deleteCheckoutProduct($checkout_id);
        } else {
            $checkout_id = $this->create($order);
        }

        if (!empty($order_products)) {
            foreach ($order_products as $product) {
                $save_prod = array();
                $save_prod['checkout_id'] = $checkout_id;
                $save_prod['product_name'] = $product['product_name'];
                $save_prod['product_qty'] = $product['product_qty'];
                $save_prod['product_sku'] = $product['product_sku'];
                $save_prod['product_price'] = $product['product_price'];
                $this->insertProduct($save_prod);
            }
        }
        return $checkout_id;
    }


    function formatPhone($phone = false)
    {
        if (!$phone)
            return false;
        $phone = preg_replace('/\D/', '', $phone);
        $phone = substr($phone, -10);
        return $phone;
    }

    function markAsComplete($checkout_id = false)
    {
        if (!$checkout_id)
            return false;
        $update = array(
            'completed' => '1',
        );
        $this->updateByCheckoutID($checkout_id, $update);
        return true;
    }
    function getKwikfunnelsCheckouts($channel_id = false)
    {
        if (!$channel_id)
            return false;

        if (!$channel = $this->CI->channels_lib->getByID($channel_id))
            return false;

        if ($channel->channel != 'kwikfunnels')
            return false;

        $this->CI->load->library('channels/kwikfunnels');
        $kwikfunnels = new Kwikfunnels(array('channel_id' => $channel_id));
        $checkouts = $kwikfunnels->fetchAbandonedCheckouts();
        if (empty($checkouts))
            return false;

        $orders = array();

        foreach ($checkouts as $checkout) {
            $checkout = (object)$checkout;
            $ord = array(
                'checkout_id' => $checkout->id,
                'user_id' => $channel->user_id,
                'channel_id' => $channel->id,
                'checkout_created' => strtotime($checkout->create_at),
                'email' => $checkout->email,
                'order_amount' => round($checkout->cart_total, 2),
                'order_payment_type' => '',
                'completed' => !empty($checkout->completed_at) ? '1' : '0',
                'checkout_url' => $checkout->domain_name,
                'shipping_fname' => !empty($checkout->shipping_first_name) ? $checkout->shipping_last_name : (!empty($checkout->billing_first_name) ? $checkout->billing_last_name : ''),
                'shipping_company_name' =>!empty($checkout->shipping_company) ? $checkout->shipping_company : (!empty($checkout->billing_company) ? $checkout->billing_company : ''),
                'shipping_lname' => !empty($checkout->shipping_last_name) ? $checkout->shipping_last_name : '',
                'shipping_address' =>  !empty($checkout->shipping_address_1) ? $checkout->shipping_address_1 : (!empty($checkout->billing_address_1) ? $checkout->billing_address_1 : ''),
                'shipping_address_2' =>  !empty($checkout->shipping_address_2) ? $checkout->shipping_address_2 : (!empty($checkout->billing_address_2) ? $checkout->billing_address_2 : ''),
                'shipping_phone' => $this->formatPhone(!empty($checkout->billing_phone) ? $checkout->billing_phone : ''),
                'shipping_city' =>  !empty($checkout->shipping_city) ? $checkout->shipping_city : (!empty($checkout->billing_city) ? $checkout->billing_city : ''),
                'shipping_state' =>  !empty($checkout->shipping_state) ? $checkout->shipping_state : (!empty($checkout->billing_state) ? $checkout->billing_state : ''),
                'shipping_country' =>  !empty($checkout->shipping_country) ? $checkout->shipping_country : (!empty($checkout->billing_country) ? $checkout->billing_country : ''),
                'shipping_zip' => preg_replace('/\D/', '',  !empty($checkout->shipping_postcode) ? $checkout->shipping_postcode : (!empty($checkout->billing_postcode) ? $checkout->billing_postcode : '')),
            );
            if (!empty($checkout->product_details))
                foreach ($checkout->product_details as $product) {
                    $product = (object)$product;
                    $ord['products'][] = array(
                        'product_name' => $product->product_name,
                        'product_qty' => $product->quantity,
                        'product_sku' => '',
                        'product_price' => '',
                    );
                }
            $this->insertOrder($ord);
        }

        return true;
    }
}
