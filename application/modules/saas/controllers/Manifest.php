<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Manifest extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();

        $this->load->library('orders_lib');
        $this->load->library('shipping_lib');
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

    function index_post()
    {
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $api_data = $this->jwt_lib->validateAPI();

        if($api_data->is_franchise == 'no')
        {
            $b['user_id'] = $this->account_id;
            $input_json=  json_encode(array_merge(json_decode($input_json, true),json_decode(json_encode($b), true)));


            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $this->config->item("xb_prewallet_url")."saas/manifestduplicate",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $input_json,
                CURLOPT_HTTPHEADER => array(
                    "NP-API-KEY: 9843cd81a7be410daf34cf5b4f579c74c80a53f7979",
                ),
            )
            );

            $response = curl_exec($curl);

            echo $response;
            die;
        }

        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $config = array(
            array(
                'field' => 'awbs[]',
                'label' => 'AWB Numbers',
                'rules' => 'trim|required',
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $awbs = $input_data['awbs'];
        if (empty($awbs) || !is_array($awbs))
            $this->response([
                'status' => false,
                'message' => 'Please send awbs in array format.'
            ], 404);

        if (count($awbs) > 100)
            $this->response([
                'status' => false,
                'message' => 'Only 100 AWBs are allowed'
            ], 404);


        //get awb records from DB
        $shipments = $this->shipping_lib->getByAWBsMultipleWithUserID($this->account_id, $awbs);

        if (empty($shipments))
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);

        $shipment_ids = array_column($shipments, 'id');
        $pickup_ids = $this->shipping_lib->schedulePickup($this->account_id, $shipment_ids);

        if (empty($pickup_ids))
            $this->response([
                'status' => false,
                'message' => $this->shipping_lib->get_error(),
            ], 404);
        //now generate manifest for all these shipments
        $this->load->library('pickups_lib');
        $manifest = $this->pickups_lib->download_manifest(array($pickup_ids), $this->account_id);
        $this->response([
            'status' => true,
            'data' => $manifest,
        ], 200);
    }

}
