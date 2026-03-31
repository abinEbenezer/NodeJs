<?php

// class Exotel extends MY_lib
// {

//     var $from;
//     var $to;
//     var $callerId;
//     var $callbackURL;
//     var $callbackContentType = 'application/json';
//     var $api_key;
//     var $api_token;
//     var $api_sid;

//     public function __construct()
//     {
//         $this->CI = &get_instance();
//         $this->api_key = $this->CI->config->item('exotel_api_key');
//         $this->api_token = $this->CI->config->item('exotel_api_token');
//         $this->api_sid = $this->CI->config->item('exotel_api_sid');
//         $this->callerId = $this->CI->config->item('exotel_callerid');
//     }

//     function setFrom($from = false)
//     {
//         $this->from = $from;
//     }

//     function setTo($to = false)
//     {
//         $this->to = $to;
//     }

//     function setAdminCalling()
//     {
//         $this->callerId = $this->CI->config->item('exotel_admin_callerid');
//     }

//     function setCallbackURL($url = false)
//     {
//         $this->callbackURL = $url;
//     }

//     function make_call()
//     {
//         if (!$this->from || !$this->to) {
//             $this->error = 'Invalid numbers';
//             return false;
//         }

//         $post_data = array(
//             'From' => '0' . $this->from,
//             'To' => '0' . $this->to,
//             'CallerId' => $this->callerId,
//             'StatusCallback' => $this->callbackURL,
//             'StatusCallbackContentType' => $this->callbackContentType
//         );

//         $url = "https://" . $this->api_key . ":" . $this->api_token . "@api.exotel.com/v1/Accounts/" . $this->api_sid . "/Calls/connect.json";
//         $ch = curl_init();
//         curl_setopt($ch, CURLOPT_VERBOSE, 1);
//         curl_setopt($ch, CURLOPT_URL, $url);
//         curl_setopt($ch, CURLOPT_POST, 1);
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//         curl_setopt($ch, CURLOPT_FAILONERROR, 0);
//         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
//         curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
//         $http_result = curl_exec($ch);
//         curl_close($ch);
//         $result = json_decode($http_result);
//         if (!empty($result->Call->Sid)) {
//             return $result->Call->Sid;
//         }

//         if (!empty($result->RestException)) {
//             $this->error = $result->RestException->Message;
//             return false;
//         }

//         return false;
//     }
// }
