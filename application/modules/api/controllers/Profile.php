<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Profile extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();
        $this->methods['index_get']['limit'] = 10;
        // $this->methods['create_post']['limit'] = 10;
        // $this->methods['autoship_order_post']['limit'] = 10;
        // $this->methods['cancel_post']['limit'] = 10;
        // $this->methods['ship_post']['limit'] = 10;

        if (!empty($this->_apiuser))
            $this->account_id = $this->_apiuser->user_id;
            $this->load->library('profile_lib');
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
    //get all orders from the db. Default is 50
    function index_get()
    {

        $data = $this->profile_lib->getprofileByUserID($this->account_id);
        if($data)
        {
        
            $profile = [
                'fname'             => $data->fname,
                'lname'             => $data->lname,
                'company_name'      => $data->company_name,
                'email'             => $data->email,
                'phone'             => $data->phone,
                'wallet_balance'    => $data->wallet_balance,
                'pricing_plan'      => $data->pricing_plan,
                'wallet_limit'      => $data->wallet_limit,
                'cmp_url'           => $data->cmp_url,
                'cmp_email'         => $data->cmp_email,
                'cmp_phone'         => $data->cmp_phone,
                'cmp_address'       => $data->cmp_address,
                'cmp_city'          => $data->cmp_city,
                'cmp_state'         => $data->cmp_state,
                'cmp_pincode'       => $data->cmp_pincode,
                'cmp_office_phone'  => $data->cmp_office_phone,

            ];
            $response = [
                'status'  => true,
                'data'     => $profile
            ];
        
            $this->response($response, 200);
        }
        else
        {
            $response = [
                'status'  => false,
                'message' => 'No data Found.'
            ];
        
            $this->response($response, 422);
        }
    }

    
}
