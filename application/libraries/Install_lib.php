<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Install_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
    }

    function shopifyIntegration($params = array()) {
        if (empty($params['shop']) || empty($params['code']))
            return false;


        $api_key = $this->CI->config->item('shopify_key');
        $api_secret = $this->CI->config->item('shopify_secret');
        // Set variables for our request
        $query = array(
            "client_id" => $api_key, // Your API key
            "client_secret" => $api_secret, // Your app credentials (secret key)
            "code" => $params['code'] // Grab the access key from the URL
        );


        // Generate access token URL
        $access_token_url = "https://" . $params['shop'] . "/admin/oauth/access_token";

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $access_token_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($query)
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $result = json_decode($response);

        if (empty($result->access_token))
            return false;

        $access_token = $result->access_token;
        //now save the details in db for this integration
        //check if user is logged in 
        $auth = new Auth();
        $logged_in_user = $auth->logged_in();


        $this->CI->load->library('user_lib');

        if ($logged_in_user) {

            $this_user = new User_lib();
            $this_user_details = $this_user->getByID($logged_in_user->user_id);

            if ($this_user_details->parent_id == '0') {
                $logged_in_user->account_id = $logged_in_user->user_id;
            } else {
                $logged_in_user->account_id = $this_user_details->parent_id;
            }

            $user_id = $logged_in_user->account_id;
        } else {
            //get store details
            $api_url = "https://" . $params['shop'] . "/admin/api/2019-10/shop.json";

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt_array($curl, array(
                CURLOPT_URL => $api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "content-type: application/x-www-form-urlencoded",
                    "X-Shopify-Access-Token: " . $access_token
                ),
            ));
            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);

            $result_store = json_decode($response);

            if (empty($result_store->shop))
                return false;

            $user_email = $result_store->shop->email;

            $user_data = array(
                'company' => $result_store->shop->name,
                'phone' => $result_store->shop->phone
            );


            $user = new User_lib();
            $user_id = $user->createFetchAccountWithEmail($user_email, $user_data);
            if ($user_id) {
                $save_session = (object) array(
                            'user_id' => $user_id,
                            'expire' => time() + 14400,
                );

                $auth->save_session($save_session);
            }
        }

        if (!$user_id)
            return false;


        //check if channel is already integrated by this suer

        $this->CI->load->library('channels_lib');
        $channel_exists = $this->CI->channels_lib->isChannelExists($user_id, 'shopify', $params['shop']);
        if (!empty($channel_exists))
            return false;


        $save = array(
            'user_id' => $user_id,
            'channel' => 'shopify',
            'channel_name' => 'Shopify',
            'api_field_1' => $params['shop'],
            'api_field_3' => $access_token,
            'integration_type' => 'auto'
        );

        $this->CI->load->library('channels_lib');

        $new_id = $this->CI->channels_lib->create($save);
        do_action('channel.create', $new_id);

        return $new_id;
    }

}

?>