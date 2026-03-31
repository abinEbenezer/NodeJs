<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Waybilldetails extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');
        $this->validateAPIToken();
        $this->load->library('orders_lib');
        $this->load->library('shipping_lib');
        $this->load->library('user_lib');
        $this->load->library('tracking_lib');
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');
        try
        {
            $api_data = $this->jwt_lib->validateAPI();
            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        }
        catch (Exception $e)
        {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    function index_get()
    {
  
        header('Content-Type: application/json; charset=utf-8');
        $this->load->library('form_validation');
        $api_data = $this->jwt_lib->validateAPI();
        $input_json = $this->input->raw_input_stream;

        if($api_data->is_franchise == 'no')
        {
            // $b['user_id'] = $this->account_id;
            // $input_json=  json_encode(array_merge(json_decode($input_json, true),json_decode(json_encode($b), true)));


            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $this->config->item("xb_prewallet_url")."saas/waybilldetailsduplicate",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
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


        $input_data = json_decode($input_json, true);
        if ($input_data) {
            $this->form_validation->set_data($input_data);
            $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
            $config = array(
                array(
                    'field' => 'awb_number',
                    'label' => 'AWB Number',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $awb_number = $input_data['awb_number'];
                $shipment = $this->shipping_lib->getByAWB($awb_number);
                if (!$shipment) {
                    $error = 'Please Provide a Valid Waybill Numbers';
                    $res = ['response' => false, 'message' => $error];
                    echo json_encode($res);
                    exit;
                }
                if (in_array(strtolower($shipment->ship_status), array('cancelled', 'lost', 'damaged', 'pending pickup'))) {
                    $error = 'Current status: ' . $shipment->ship_status;
                    $res = ['response' => true, 'message' => $error];
                    echo json_encode($res);
                    exit;
                }
                $user = $this->user_lib->getByID($shipment->user_id);
                $tracking_history = $this->tracking_lib->getByAWB($awb_number);
                if (!empty($tracking_history)) {
                    $status_wise_logs = array();
                    foreach ($tracking_history as $th) {
                        $status_wise_logs[strtolower($th->ship_status)][] = (array) $th;
                    }
                    $res = ['response' => true, 'message' => 'Shipment track record found.', 'tracking_data' => $status_wise_logs];
                    echo json_encode($res);
                    exit;
                } else {
                    $res = ['response' => false, 'message' => 'No record found.'];
                    echo json_encode($res);
                    exit;
                }
            } else {
                $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
                $res = ['status' => false, 'message' => $errors];
                $this->response($res, 422);
            }
        } else {
            $errors = !empty(validation_errors()) ? validation_errors() : 'Invalid Request';
            $res = ['status' => false, 'message' => $errors];
            $this->response($res, 422);
        }
    }
}
?>