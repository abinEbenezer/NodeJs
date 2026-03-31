<?php

Class Trello extends MY_lib {

    public function __construct() {
        $this->CI = & get_instance();
        $this->api_key = $this->CI->config->item('trello_key');
        $this->api_secret = $this->CI->config->item('trello_secret');
        $this->list_id = $this->CI->config->item('trello_list_id');
    }

    function create_card($name = false, $description = false) {
        $post_data = array(
            'key' => $this->api_key,
            'token' => $this->api_secret,
            'name' => $name,
            'desc' => $description,
            'idList' => $this->list_id,
            'pos' => 'top'
        );
        $api_url = "https://api.trello.com/1/cards?" . http_build_query($post_data);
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
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        if (empty($response) || empty($response->id))
            return false;

        return array(
            'id' => $response->id,
            'url' => $response->url
        );
    }

}
