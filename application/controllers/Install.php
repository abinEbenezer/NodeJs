<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Install extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('install_lib');
    }

    function index() {
        
    }

    function shopify() {
        $shop = $this->input->get('shop');

        $api_key = $this->config->item('shopify_key');

        if (!$shop)
            die('No shop defined');

        $scopes = "read_orders, write_orders";

        $redirect_uri = base_url('install/shopify_reponse');

        // Build install/approval URL to redirect to
        $install_url = "https://" . $shop . "/admin/oauth/authorize?client_id=" . $api_key . "&scope=" . $scopes . "&redirect_uri=" . urlencode($redirect_uri);
        header("Location: " . $install_url);
        die();
    }

    function shopify_reponse() {
        $api_key = $this->config->item('shopify_key');
        $api_secret = $this->config->item('shopify_secret');

        $params = $this->input->get();
        $params = array_diff_key($params, array('hmac' => '')); // Remove hmac from params
        ksort($params); // Sort params lexographically

        $hmac = $this->input->get('hmac');

        $computed_hmac = hash_hmac('sha256', http_build_query($params), $api_secret);

        if (!hash_equals($hmac, $computed_hmac))
            die('This request is NOT from Shopify!');

        $shopify_data = array(
            'shop' => $params['shop'],
            'code' => $params['code'],
        );
        if (!$channel_id = $this->install_lib->shopifyIntegration($shopify_data))
            die('Unable to add channel');

        $this->session->set_flashdata('success', 'Channel Added Successfuly');
        redirect(base_url('channels'));
    }

}
