<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Cancel extends RestController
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
        $this->load->library('jwt_lib');
        $api_data = $this->jwt_lib->validateAPI();
        $input_json = $this->input->raw_input_stream;
        if($api_data->is_franchise == 'no')
        {
            $b['user_id'] = $this->account_id;
            $input_json=  json_encode(array_merge(json_decode($input_json, true),json_decode(json_encode($b), true)));


            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $this->config->item("xb_prewallet_url")."saas/cancelduplicate",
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
       
       
        $input_data = json_decode($input_json, true);
        $this->form_validation->set_data($input_data);
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        $config = array(
            array(
                'field' => 'awb_number',
                'label' => 'Waybill Number',
                'rules' => 'trim|required|alpha_dash',
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run())
        {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $awb = $input_data['awb_number'];
        
            $shipment = $this->shipping_lib->getByAWB($awb, $this->account_id);
            if (empty($shipment))
                $this->response([
                    'status' => false,
                    'message' => 'Please Provide a Valid Waybill Number',
                ], 404);
        if (!in_array(strtolower($shipment->ship_status), array('new', 'booked', 'pending pickup')))
        {
            $error = 'Unable to Cancel - Current Status of Waybill Number is: ' . strtolower($shipment->ship_status);
            $res = ['response' => false, 'message' => $error];
            echo json_encode($res);
            exit;
        }
        else
        {
            if ($api_data->is_franchise == 'yes')
            {
                $this->load->library('courier_lib');
                $courier = $this->courier_lib->getByID($shipment->courier_id);
                $this->load->library('shipping/xpressbees_new_beta');
                $xb = new Xpressbees_new_beta(array('mode' => 'franchise', 'courier' => $courier));
                $cleared = $xb->cancelAWB($awb);
                $update = array(
                    'ship_status' => 'cancelled'
                );

                $this->shipping_lib->update($shipment->id, $update);

                $this->load->library('orders_lib');
                $order = $this->orders_lib->getByID($shipment->order_id);

                //update order
                $update_order = array(
                    'fulfillment_status' => 'new',
                );

                $this->orders_lib->update($order->id, $update_order);

                $this->load->library('wallet_lib');
                //refund the courier fees
                if ($shipment->courier_fees > 0) {
                    $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                    $wallet->setAmount($shipment->courier_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('Freight charges reversed for cancelled shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('freight');
                    //revert the fees
                    $wallet->creditDebitWallet();
                    $this->shipping_lib->update($shipment->id, array('fees_refunded' => '1'));
                }

                //refund the COD fees
                if ($shipment->cod_fees > 0) {
                    $wallet = new Wallet_lib(array('user_id' => $order->user_id));
                    $wallet->setAmount($shipment->cod_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('COD charges reversed for cancelled shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('cod');
                    //revert the fees
                    $wallet->creditDebitWallet();
                }
            }
            else
            {
                if (!$this->shipping_lib->cancelShipment($shipment->id, $this->account_id)) {
                    $this->response([
                        'status' => false,
                        'message' => $this->shipping_lib->get_error(),
                    ], 404);
                }
            }
            $res = ['response' => true, 'message' => $shipment->awb_number, 'Shipment Cancelled Successfully and Shipment Charge has been Refunded.'];
            echo json_encode($res);
            exit;
        }
    }
}
