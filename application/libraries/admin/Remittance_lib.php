<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Remittance_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/remittance_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->remittance_model, $method)) {
            throw new Exception('Undefined method remittance_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->remittance_model, $method], $arguments);
    }

    function sendRemittanceEmail($remittance_id = false)
    {
        if (!$remittance_id)
            return false;

        $remittance = $this->getByID($remittance_id);

        if (empty($remittance))
            return false;

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($remittance->user_id);

        $this->CI->load->library('email_lib');
        $email = new Email_lib();

        $email->to($user->email);

        $email->subject("Xpressbess COD Remittance Dt-" . date('d-m-Y', $remittance->payment_date));
        $email->message($this->CI->load->view('emails/remittance_paid', array('remittance' => $remittance, 'user' => $user), true));
        $email->send();

        return true;
    }

    function createRemittanceByUserID($user_id = false)
    {
        if (!$user_id)
            return false;
        //get total unpaid amount for this user

        $this->CI->load->library('admin/user_lib');

        $user = $this->CI->user_lib->getByID($user_id);

        $this->CI->load->library('admin/shipping_lib');

        $shipments = $this->CI->shipping_lib->remittanceCycleAWbs($user_id);
        

        if (empty($shipments))
            return false;


        $shipment_list = array_column((array) $shipments, 'id');

        $total_shipment_amount = round(array_sum(array_column((array) $shipments, 'order_amount')), 2);
       
        if ($user->remittance_on_hold_amount >= 0) {
            // $total_remittance_due = $this->CI->shipping_lib->calculateTotalPayableRemittance($user_id);
          
            // $pending_remittance = round($total_remittance_due - $total_shipment_amount);

            // if ($pending_remittance < $user->remittance_on_hold_amount) {
            if ($total_shipment_amount > $user->remittance_on_hold_amount) {
              
                // $total_shipment_amount = 0;
                //create custom remittance for this
                //regenerate shipment list again
                array_multisort(array_column($shipments, 'delivered_time'), SORT_ASC, $shipments);

                //how much remittance can be processed
                $new_remittance_to_process = round($total_shipment_amount - $user->remittance_on_hold_amount);
              
                $new_remittance_shipments = array();
 
                foreach ($shipments as $shipment) {
                   
                    if((float) $shipment->order_amount <= $new_remittance_to_process){
                        $new_remittance_to_process = $new_remittance_to_process - $shipment->order_amount;
                        $new_remittance_shipments[] = $shipment;
                    }
                  //  if ($total_shipment_amount >= $new_remittance_to_process) {
                        // $total_shipment_amount += $shipment->order_amount;
                        // $new_remittance_to_process += $shipment->order_amount;
                        // $new_remittance_shipments[] = $shipment;
                 //   }
                    
                }
                // pr($new_remittance_shipments,1);
                if (empty($new_remittance_shipments))
                    return false;

                $shipment_list = array_column((array) $new_remittance_shipments, 'id');
                $total_shipment_amount = round(array_sum(array_column((array) $new_remittance_shipments, 'order_amount')), 2);


                $save = array(
                    'user_id' => $user_id,
                    'amount' => $total_shipment_amount,
                    'paid' => '0',
                    'shipping_ids' => implode(',', $shipment_list),
                );

                $remittance_id = $this->createRemittance($save);

                     //update all orders with this menifest id for this order

                 $this->CI->shipping_lib->updateRemittanceID($shipment_list, $remittance_id);
                 return $remittance_id;
            }
        }

        // $save = array(
        //     'user_id' => $user_id,
        //     'amount' => $total_shipment_amount,
        //     'paid' => '0',
        //     'shipping_ids' => implode(',', $shipment_list),
        // );


        // $remittance_id = $this->createRemittance($save);

        // //update all orders with this menifest id for this order

        // $this->CI->shipping_lib->updateRemittanceID($shipment_list, $remittance_id);
        // return $remittance_id;
    }

    function createRemittanceByShipmentID($shipment_ids = array(), $is_wallet_adjustment = false, $seller_created = false)
    {

        if (empty($shipment_ids))
            return false;



        //get shipments for these ids
        $this->CI->load->library('admin/shipping_lib');

        $shipments = $this->CI->shipping_lib->remittanceShipmentList($shipment_ids);



        if (empty($shipments))
            return false;

        $pay_array = array();
        foreach ($shipments as $shipment) {
            $pay_array[$shipment->user_id][] = $shipment;
        }

        if (empty($pay_array))
            return false;
        $this->CI->load->library('admin/user_lib');
        
        foreach ($pay_array as $pa_key => $pa) {
            $shipment_list = array_column((array) $pa, 'id');


            $total_shipment_amount = round(array_sum(array_column((array) $pa, 'order_amount')), 2);


            $user = $this->CI->user_lib->getByID($pa_key);

            if ($user->remittance_on_hold_amount > 0) {
                
                $total_remittance_due = $this->CI->shipping_lib->calculateTotalPayableRemittance($pa_key);
              
                $pending_remittance = round($total_remittance_due - $total_shipment_amount);
               
                if ($pending_remittance < $user->remittance_on_hold_amount) {
                    $total_shipment_amount = 0;
                    //create custom remittance for this
                    //regenerate shipment list again
                    array_multisort(array_column($pa, 'delivered_time'), SORT_ASC, $pa);

                    //how much remittance can be processed
                    $new_remittance_to_process = round($total_remittance_due - $user->remittance_on_hold_amount);

                    $new_remittance_shipments = array();
                    foreach ($pa as $ps) {
                        if ($total_shipment_amount <= $new_remittance_to_process) {
                            $total_shipment_amount += $ps->order_amount;
                            $new_remittance_shipments[] = $ps;
                        }
                    }

                    if (empty($new_remittance_shipments) || $new_remittance_to_process <= 100)
                        return false;

                    $shipment_list = array_column((array) $new_remittance_shipments, 'id');
                    $total_shipment_amount = round(array_sum(array_column((array) $new_remittance_shipments, 'order_amount')), 2);
                }
            }
         
            $save = array(
                'user_id' => $pa_key,
                'amount' => $total_shipment_amount,
                'paid' => '0',
                'shipping_ids' => implode(',', $shipment_list),
                'seller_created' => ($seller_created) ? '1' : '0',
            );

            $remittance_id = $this->createRemittance($save);

            //update all orders with this menifest id for this order

            $this->CI->shipping_lib->updateRemittanceID($shipment_list, $remittance_id);

            if ($is_wallet_adjustment) {
                $remittance = $this->getByID($remittance_id);
                $this->updateRemittanceUTR($remittance_id, 'Wallet Adjustment', 0, $remittance->amount);
            }
        }
        return true;
    }

    function updateRemittanceUTR($remittance_id = false, $utr_number = false, $remittance_amount = 0, $freight_deductions = 0)
    {
        if (!$remittance_id || !$utr_number)
            return false;

        $update = array(
            'utr_number' => $utr_number,
            'paid' => '1',
            'payment_date' => time(),
            'remittance_amount' => $remittance_amount,
            'freight_deductions' => $freight_deductions
        );

        $remittance = $this->getByID($remittance_id);


        $this->update($remittance_id, $update);



        

        if ($freight_deductions > 0) {
            $this->CI->load->library('wallet_lib');
            $wallet = new Wallet_lib();
            $wallet->setUserID($remittance->user_id);
            $wallet->setAmount($freight_deductions);
            $wallet->setTransactionType('credit');
            $wallet->setNotes('Freight deductions from COD remittance');
            $wallet->setTxnFor('cod');
            $wallet->setRefID($remittance_id);
            $wallet->creditDebitWallet();
        }

        $this->CI->load->library('admin/user_lib');
        $user = $this->CI->user_lib->getByID($remittance->user_id);
        if ($user->is_franchise == 'yes' && $freight_deductions > 0) {
            $data['recharge_total_amount'] = $user->recharge_total_amount + $freight_deductions;

            $this->CI->user_lib->add_sub_recharge_invoice_amount($remittance->user_id, $data);
            do_action('check_user_block', $remittance->user_id);
        }

        do_action('remittance.paid', $remittance_id);

        return true;
    }

    function getShippingDetails($remittance_id = false)
    {

        if (!$remittance_id)
            return false;

        $remittance = $this->getById($remittance_id);

        if (empty($remittance))
            return false;

        $shipping_ids = explode(',', $remittance->shipping_ids);
        if (empty($shipping_ids))
            return false;

        $this->CI->load->library('admin/shipping_lib');
        $shipments = $this->CI->shipping_lib->shipmentDetailsBulkIds(10000, 0, array('shipment_ids' => $shipping_ids));
        return $shipments;
    }

    function uploadReceipt()
    {

        $this->CI->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'date',
                'label' => 'Date',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'amount',
                'label' => 'amount',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'utr_number',
                'label' => 'UTR Number',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->CI->form_validation->set_rules($config);
        if (!$this->CI->form_validation->run()) {
            $this->error = validation_errors();
            return false;
        }


        //upload config
        $upload_config['upload_path'] = 'assets/cod_receipts/';
        $upload_config['allowed_types'] = 'csv';
        $upload_config['file_name'] = time() . rand(1111, 9999);

        $this->CI->load->library('upload', $upload_config);

        if (!$this->CI->upload->do_upload('importFile')) {
            $this->error = $this->CI->upload->display_errors();
        }

        //upload successfull
        $file_info = $this->CI->upload->data();

        $this->CI->load->library('csvreader');

        $this->CI->load->library('admin/shipping_lib');

        $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);

        if (empty($csvData)) {
            $this->error = 'Blank CSV File';
            return false;
        }


        $awb_array = array();
        foreach ($csvData as $row_key => $row) {
            if (array_key_exists($row['AWB Number'], $awb_array)) {
                $this->error = 'Duplicate Records for AWB: ' . $row['AWB Number'];
                return false;
            }
            $awb_array[$row['AWB Number']] = $row['AWB Number'];
            if (!$this->validate_upload_data($row)) {
                $this->error = 'Row no. ' . ($row_key + 1) . $this->data['error'];
                return false;
            }
        }



        //check if awb are already paid

        $uploaded_courier_id = $this->CI->input->post('courier_id');
        if (in_array($uploaded_courier_id, array('8', '9'))) //for dtdc air and surface
            $uploaded_courier_id = array('8', '9');
        else
            $uploaded_courier_id = explode(',', $uploaded_courier_id);


        //check if already exits
        $utr_exists = $this->CI->remittance_lib->codUploadHistoryByUTR($this->CI->input->post('courier_id'), $this->CI->input->post('utr_number'));
        if (!empty($utr_exists)) {
            $this->error = 'Records already exists for UTR Number: ' . $this->CI->input->post('utr_number');
        }

        $existing = $this->CI->shipping_lib->checkReceiptsBulk(array_values($awb_array), $uploaded_courier_id);

        if (empty($existing)) {
            $this->error = 'No records found';
            return false;
        }


        $db_records = array();
        foreach ($existing as $exist) {
            $db_records[$exist->awb_number] = $exist;
        }


        $save = array(
            'courier_id' => $this->CI->input->post('courier_id'),
            'amount' => $this->CI->input->post('amount'),
            'utr_number' => $this->CI->input->post('utr_number'),
            'file_name' => $file_info['file_name'],
            'payment_date' => strtotime($this->CI->input->post('date')),
        );

        $receipt_id = $this->CI->remittance_lib->saveCODUpload($save);

        //update shipping table for the payment info
        $update = array();
        foreach ($csvData as $row_key => $row) {
            if (array_key_exists($row['AWB Number'], $db_records) && $db_records[$row['AWB Number']]->receipt_id <= 0) {
                $update[] = array(
                    'id' => $db_records[$row['AWB Number']]->id,
                    'receipt_id' => $receipt_id,
                    'receipt_amount' => $row['Amount'],
                );
            }
        }

        $this->CI->shipping_lib->updateReceiptBYAwb($update);
        return true;
    }

    private function validate_upload_data($data)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'AWB Number',
                'label' => 'AWB Number',
                'rules' => 'trim|required|alpha_numeric|min_length[6]|max_length[20]',
            ),
            array(
                'field' => 'Amount',
                'label' => 'Amount',
                'rules' => 'trim|required|numeric',
            ),
        );

        $this->CI->form_validation->set_rules($config);

        if ($this->CI->form_validation->run()) {
            return true;
        } else {
            $this->error = validation_errors();
            return false;
        }
    }
}
