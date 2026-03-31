<?php

class SMS extends MY_lib
{

    var $api_key;
    var $sender_id = 'NMPOST';
    var $route = '4';
    var $country = '91';
    var $sms = array(
        array(
            'message' => 'hello',
            'to' => '7895214868'
        ),

    );

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->api_key = $this->CI->config->item('msg91_api_key');
    }

    function set_sender_id($sender_id = false)
    {
        if (!$sender_id || strlen($sender_id) != 6)
            return false;

        $this->sender_id = $sender_id;
    }

    function send_sms($mobile = false, $data = false)
    {


        if (!$mobile || !$data)
            return false;

        $curl = curl_init();



        $post_data = array(
            'flow_id' => '624ad39b4499163fa428ec33',
            'sender' => $this->sender_id,
            'mobiles' => '91' . $mobile,
            'customer_name' => $data->shipping_fname,
            'order_number' => $data->order_id_sm,
            'awb_number' => $data->awb_number,
            'consignor_name' =>  $data->cus_name . ' ' . $data->cusl_name,
            'courier_name' => 'XPRESSBEES',
            'couriers_name' => 'xpressbees',
            'tracking_url' => 'https://www.xpressbees.com/track?isawb=Yes&trackid='.$data->awb_number
        );


        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.msg91.com/api/v5/flow",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($post_data),
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => array(
                "authkey: {$this->api_key}",
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        //pr($response);
        curl_close($curl);

        if ($err) {
            return false;
        } else {
            return true;
        }
    }
}
