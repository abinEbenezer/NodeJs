<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Channel extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    function index_get()
    {   $this->load->library('channels_lib');
        $return = array();
        $results = $this->channels_lib->getChannelsByUserID($this->account_id);
        if($results){
        $this->response([
            'status' => true,
            'data' => $results
        ], 200);
        }
        else
        {
            $this->response([
                'status' => false,
                'data' => [],
                'message' =>'No data Found.'
            ], 200);
        }
    }

  
}
