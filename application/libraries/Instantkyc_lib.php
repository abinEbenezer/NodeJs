<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Instantkyc_lib extends MY_lib
{
    public function __construct()
    {
        parent::__construct();
        $this->CI = get_instance();
        $this->CI->load->config('myconfig');
        $this->key = $this->CI->config->item('instant_kyc_key');
        $this->url = "https://kyc-api.aadhaarkyc.io/api/v1/";
       // $this->url = "https://kyc-api.aadhaarkyc.io/api/v1/pan/pan";
    }

     // new create 31-01-2021
     function getDetail($id_number = false)
     {
         if (!$id_number)
             return false;
 
         $input = json_encode(array('id_number' => $id_number));
 
                 $response = $this->getCurlOutput('aadhaar-v2/generate-otp', $input);
                 if (empty($response))
                     return false;
 
                 if (!$response->success)
                     return false;
 
                 if (isset($response->data->client_id))
                     $response->client_id = $response->data->client_id;
 
         return $response;
     }


    function getCurlOutput($endpoint = false, $input = false)
    {

        if (empty($input))
            return false;

        $url =  $this->url . $endpoint;
        //pr($url);die;
        try {
            $ch = curl_init();
            $authorization = "Authorization: Bearer " . $this->key;
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", $authorization));
            curl_setopt($ch, CURLOPT_POSTFIELDS, $input);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            $server_output = curl_exec($ch);

            if (curl_errno($ch)) {
                return false;
            }
            curl_close($ch);

            $response = json_decode($server_output);
            return $response;
        } catch (Exception $e) {
            return false;
        }
    }

    // new create in 31-01-2022
    function verifyOTP($client_id, $otp)
    {
        
        $input = json_encode(array('client_id' => $client_id, 'otp' => $otp));
        $endpoint = 'aadhaar-v2/submit-otp'; //live
        $response = $this->getCurlOutput($endpoint, $input);
        if (empty($response))
            return false;

        if (!$response->success)
            return false;

        return $response;
    }

    function get_GSTDetail($id_number = false)
     {
         if (!$id_number)
             return false;
 
            $input = json_encode(array('id_number' => $id_number)); 
            $response = $this->getCurlOutput('corporate-otp/gstin/init', $input);
            if (empty($response->data))
                return false;

            $otp_by = $response->data->client_id;
            $input = json_encode(array('client_id' => $otp_by, "type" => "mobile"));
            $response = $this->getCurlOutput('corporate-otp/gstin/generate-otp', $input);
            if (empty($response))
                return false;

            if (!$response->success)
                return false;

            $response->client_id = $otp_by;
 
         return $response;
     }

     function verifygstOTP($client_id, $otp)
    {
        
        $input = json_encode(array('client_id' => $client_id, 'otp' => $otp));
        $endpoint = 'corporate-otp/gstin/submit-otp'; //live
        $response = $this->getCurlOutput($endpoint, $input);
        if (empty($response))
            return false;

        if (!$response->success)
            return false;

        return $response;
    }

    function get_PanDetail($id_number = false)
    {
        if (!$id_number)
            return false;

           $input = json_encode(array('id_number' => $id_number)); 
           $response = $this->getCurlOutput('pan/pan', $input);
           //pr($response);die;
        return $response;
    }

    function verifyPencard($pancardno, $dob_pan, $full_name_pan)
    {

        $input = json_encode(array('id_number' => $pancardno, 'dob' => $dob_pan, 'full_name' => $full_name_pan));
        $endpoint = 'pan/pan-verify'; // live
        $response = $this->getCurlOutput($endpoint, $input);
        // pr($response);die;

        if (empty($response))
            return false;

        if (!$response->success)
            return false;

        return $response;
    }

    function get_TanDetail($id_number = false)
    {
        if (!$id_number)
            return false;
           $input = json_encode(array('id_number' => $id_number)); 
           $response = $this->getCurlOutput('tan/', $input);
           //pr($response);die;
        return $response;
    }

    
    // function getDetail($doc_type = false, $id_number = false)
    // {
    //     if (!$id_number || !$doc_type)
    //         return false;

    //     $input = json_encode(array('id_number' => $id_number));

    //     switch ($doc_type) {

    //         case 'e-gst':

    //             $response = $this->getCurlOutput('corporate-otp/gstin/init', $input);
    //             if (empty($response->data))
    //                 return false;

    //             $otp_by = $response->data->client_id;
    //             $input = json_encode(array('client_id' => $otp_by, "type" => "mobile"));
    //             $response = $this->getCurlOutput('corporate-otp/gstin/generate-otp', $input);
    //             if (empty($response))
    //                 return false;

    //             if (!$response->success)
    //                 return false;

    //             $response->client_id = $otp_by;
    //             break;

    //         case 'e-aadhaar':
    //             $response = $this->getCurlOutput('aadhaar-v2/generate-otp', $input);
    //             if (empty($response))
    //                 return false;

    //             if (!$response->success)
    //                 return false;

    //             if (isset($response->data->client_id))
    //                 $response->client_id = $response->data->client_id;

    //             break;
    //         default:
    //     }

    //     return $response;
    // }

     // function verifyOTP($doc_type, $client_id, $otp)
    // {

    //     $input = json_encode(array('client_id' => $client_id, 'otp' => $otp));
    //     if ($doc_type == 'e-aadhaar') {
    //         $endpoint = 'aadhaar-v2/submit-otp'; //live
    //     }
    //     if ($doc_type == 'e-gst') {
    //         $endpoint = 'corporate-otp/gstin/submit-otp'; // live
    //     }
    //     $response = $this->getCurlOutput($endpoint, $input);
    //     if (empty($response))
    //         return false;

    //     if (!$response->success)
    //         return false;

    //     return $response;
    // }
}
