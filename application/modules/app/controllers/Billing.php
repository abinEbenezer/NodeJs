<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Billing extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_app');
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

    function wallethistory_get()
    {
        $this->load->library('wallet_lib');

        $input_data = $this->input->get();
        $limit = 50;
        $page_no = 1;
        $apply_filters = array();

        if (!empty($input_data['txn_for'])) {
            switch ($input_data['txn_for']) {
                case 'shipment_refund':
                    $apply_filters['txn_for'] = 'shipment';
                    $apply_filters['txn_ref'] = 'refund';
                    break;
                default:
                    $apply_filters['txn_for'] = $input_data['txn_for'];
                    break;
            }
        }
        if (!empty($input_data['shipment_id'])) {
            $apply_filters['shipment_id'] = $input_data['shipment_id'];
        }

        if (!empty($input_data['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($input_data['start_date']) . ' 00:00:00');
        }

        if (!empty($input_data['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($input_data['end_date']) . ' 23:59:59');
        }

        if (!empty($input_data['page_no'])) {
            $page_no = $input_data['page_no'];
        }
        if (!empty($input_data['limit'])) {
            $limit = $input_data['limit'];
        }

        $offset = ($page_no - 1) * $limit;
        $wallet_history = $this->wallet_lib->fetchByUserID($this->account_id, $limit, $offset, $apply_filters);

        foreach($wallet_history as $k=>$history){
            $wallet_history[$k]->created_time = date("M d, Y H:i", $history->created);
            unset($history->created);
        }

        if (empty($wallet_history)) {
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }

        $this->response([
            'status' => true,
            'data' => (array) $wallet_history
        ], 200);
    }

    function cod_remittance_get()
    {
        $input_data = $this->input->get();
        $limit = 50;
        $page_no = 1;

        $this->load->library('remittance_lib');
        $this->load->library('shipping_lib');

        $remitted_amount = $this->remittance_lib->remittedAmount($this->account_id);

        $last_remittance = $this->remittance_lib->lastRemittance($this->account_id);

        $next_remittance = $this->shipping_lib->nextRemittance($this->account_id);

        $total_remittance_due = $this->shipping_lib->totalRemittanceDue($this->account_id);
        
        if (!empty($input_data['page_no'])) {
            $page_no = $input_data['page_no'];
        }
        if (!empty($input_data['limit'])) {
            $limit = $input_data['limit'];
        }
        
        $offset = ($page_no - 1) * $limit;
        $history = $this->remittance_lib->remittanceHistory($this->account_id, $limit, $offset);

        foreach($history as $k=>$his) {
            $history[$k]->payment_date = date('M d, Y', $history[$k]->payment_date);
            $history[$k]->created = date('M d, Y', $history[$k]->created);
        }
        $history = (array) $history;
        $this->response([
            'status' => true,
            'data' => (!empty($history) ? $history : array()),
            'remitted_amount' => (!empty($remitted_amount) ? $remitted_amount : 0),
            'last_remittance' => (!empty($last_remittance) ? $last_remittance : 0),
            'next_remittance' => ((!empty($next_remittance->total_due)) ? $next_remittance->total_due : 0),
            'total_remittance_due' => ((!empty($total_remittance_due->total_due)) ? $total_remittance_due->total_due : 0)
        ], 200);
    }

    // by sahil
    function create_payment_post()
    {
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);

        $this->load->library('form_validation');
        $this->form_validation->set_data($input_data);
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $amount = $input_data['amount'];
            if ($amount >= 200) {


                $this->load->library('payment_lib');
                $payment_id = $this->payment_lib->createUserPayment($this->account_id, $amount);
                $this->response([
                    'status' => true,
                    'payment_id' => $payment_id,
                    'amount' => $amount,
                ], 200);
            } else {

                $this->response([
                    'status' => false,
                    'message' => 'Minimum Recharge Amount is Rs.200'
                ], 404);
            }
        } else {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
    }

    function payment_response_post($gateway = false)
    {
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);

        $this->load->library('payment_lib');
        $this->payment_lib->set_payment_id('');
        $this->payment_lib->set_payment_id($input_data['razorpay_payment_id']);
        $pay = $this->payment_lib->paymentResponse($gateway . '_app');

        if (!$pay) {
            $this->response([
                'status' => false,
                'message' => $this->payment_lib->get_error()
            ], 404);
        }
        $this->response([
            'status' => true,
            'message' => 'Wallet Credited Successfully'
        ], 200);
    }

    function recharge_from_remittance_post()
    {
        $this->load->library('form_validation');
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|numeric'
            )
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => "Invalid input",
                'message' => preg_replace("/(\n)+/m", ' ', strip_tags(validation_errors()))
            ], 404);
        }

        if($input_data['amount'] < 1000) {
            $this->response([
                'status' => false,
                'message' => "Minimum Recharge Amount Limit is Rs. 1000"
            ], 404);
        }

        $this->load->library('billing_lib');
        if (!$this->billing_lib->rechargeFromRemittance($this->account_id, $input_data['amount'])) {
            $this->data['json'] = array('error' => $this->billing_lib->get_error());
            $this->response([
                'status' => false,
                'message' => $this->billing_lib->get_error()
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'message' => "Recharge successfully completed"
            ], 200);
        }
    }

    function neft_payment_post()
    {
        $this->load->library('form_validation');

        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'utr_number',
                'label' => 'UTR Number',
                'rules' => 'trim|required'
            )
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => "Invalid input",
                'message' => preg_replace("/(\n)+/m", ' ', strip_tags(validation_errors()))
            ], 404);
        }
        
        if($input_data['amount'] < 200) {
            $this->response([
                'status' => false,
                'message' => "Minimum Recharge Amount Limit is Rs. 200"
            ], 404);
        }
        
        $save = array(
            'user_id' => $this->account_id,
            'amount' => $input_data['amount'],
            'utr_number' => $input_data['utr_number']
        );
        
        $this->load->library('payment_lib');
        $this->payment_lib->saveNeftPayment($save);
        $this->response([
            'status' => true,
            'message' => "Payment details received"
        ], 200);
    }
}
