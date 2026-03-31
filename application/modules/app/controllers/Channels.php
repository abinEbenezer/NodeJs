<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Channels extends RestController
{
    var $account_id = false;

    public function __construct()
    {

        parent::__construct('rest_app');

        $this->validateAPIToken();
        $this->load->library('channels_lib');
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
    {
        $channels = $this->channels_lib->getChannelsByUserID($this->account_id);
        if(empty($channels)){
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }
        $this->response([
            'status' => true,
            'data' => $channels
        ], 200); 
    }
   
}
