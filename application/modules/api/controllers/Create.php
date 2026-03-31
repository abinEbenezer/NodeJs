<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';
class Create extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        
        parent::__construct();
        $this->validateAPIToken();

        $this->load->library('user_lib');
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

public function key_post()
{
    $this->load->library('jwt_lib');
    $this->load->library('user_api_lib');

    
  $decodedData=  $this->jwt_lib->validateAPI();
     if(empty($decodedData->user_id))
     {
         
         $this->response([
            'status' => false,
            'message' =>"something wrong",
        ], 404);
     }

    $varData= $this->user_api_lib->generateAPI($decodedData->user_id);
    $this->response([
        'status' => $varData,
        'message' => "created",
    ], 200);

}


}