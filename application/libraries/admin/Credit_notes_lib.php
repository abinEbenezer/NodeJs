<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Credit_notes_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->library('csv_lib');
        $this->CI->load->model('User_logs_model');
    }

    function lostCNUpload()
    {
        $this->CI->load->library('form_validation');
        $config = array(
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



        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->CI->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

            $file_name=$_FILES['importFile']['name'];
            $lastid= $this->CI->User_logs_model->saveuserLogInDB('','uploaded File Name-'.$file_name,'admin_error');
            
            foreach ($csvData as $row_key => $row) {
                if (!$this->validateLostCNData($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $this->CI->load->library('wallet_lib');
            $this->CI->load->library('shipping_lib');



            $csv = new Csv_lib();

            $csv->add_row(array('AWB Number', 'CN Type', 'Amount', 'Message'));

            foreach ($csvData as $row2) {
                $awb_number = $row2['AWB Number'];
                $cn_type = strtolower($row2['CN Type']);
                $cn_amount = round($row2['Amount'], 2);

                $new_request= json_encode($row2);
                $this->CI->User_logs_model->updateLogInDB($lastid,'', 'Update lostdamaged File Data Details.'.$new_request.')','admin_error');     
     
                $csv_row = array(
                    $row2['AWB Number'],
                    $row2['CN Type'],
                    round($row2['Amount'], 2)
                );

                $shipment = $this->CI->shipping_lib->getByAWB($awb_number);

                $update = array();
                if (empty($shipment)) {
                    $csv_row[] = 'Shipment Not Found';
                    $csv->add_row($csv_row);
                    continue;
                }

                if ($cn_type == 'lost') {
                    if ($shipment->ship_status != 'lost') {
                        $csv_row[] = 'Shipment status is not LOST';
                        $csv->add_row($csv_row);
                        continue;
                    }
                    if ($shipment->lost_cn_issued == 1) {
                        $csv_row[] = 'CN already issued';
                        $csv->add_row($csv_row);
                        continue;
                    }
                }

                if ($cn_type == 'damaged') {
                    if ($shipment->ship_status != 'damaged') {
                        $csv_row[] = 'Shipment status is not DAMAGED';
                        $csv->add_row($csv_row);
                        continue;
                    }
                    if ($shipment->damaged_cn_issued == 1) {
                        $csv_row[] = 'CN already issued';
                        $csv->add_row($csv_row);
                        continue;
                    }
                }


                $wallet = new Wallet_lib();
                $wallet->setUserID($shipment->user_id);
                $wallet->setAmount($cn_amount);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('CN against ' . ucwords($cn_type) . ' shipment');
                $wallet->setTxnFor('shipment');
                $wallet->setRefID($shipment->id);
                $wallet->setTxnRef($cn_type . '_cn');
                $wallet->creditDebitWallet();
                $update['lost_cn_issued'] = '1';

                $csv_row[] = 'Success';
                $csv->add_row($csv_row);

                $this->CI->shipping_lib->update($shipment->id, $update);
                //  users table update recharge_total_amount 
                $this->CI->load->library('admin/user_lib');
                $user = $this->CI->user_lib->getByID($shipment->user_id);
                if ($user->is_franchise == 'yes' && $cn_amount > 0) {
                    $data['recharge_total_amount'] = $user->recharge_total_amount + $cn_amount;

                    $this->CI->user_lib->add_sub_recharge_invoice_amount($shipment->user_id, $data);
                    do_action('check_user_block', $shipment->user_id);
                }
            }

            $csv->export_csv();

            return true;
        }
    }

    private function validateLostCNData($data)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $this->CI->form_validation->set_message('alpha_dash', 'Only Characters, Numbers & Dash are  allowed in %s');

        $config = array(
            array(
                'field' => 'AWB Number',
                'label' => 'AWB Number',
                'rules' => 'trim|required|alpha_dash|min_length[6]|max_length[20]',
            ),
            array(
                'field' => 'CN Type',
                'label' => 'Cn Type',
                'rules' => 'trim|required|in_list[Lost,Damaged]',
            ),
            array(
                'field' => 'Amount',
                'label' => 'Amount',
                'rules' => 'trim|required|numeric|greater_than[0]',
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

    function walletToBankUpload()
    {
        $this->CI->load->library('form_validation');
        $config = array(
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

       

        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->CI->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

             
            $file_name=$_FILES['importFile']['name'];
            $lastid= $this->CI->User_logs_model->saveuserLogInDB('','uploaded File Name-'.$file_name,'admin_error');
           
           
            foreach ($csvData as $row_key => $row) {
                if (!$this->validateWalletToBankData($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $this->CI->load->library('wallet_lib');
            $this->CI->load->library('admin/bank_lib');
            $this->CI->load->library('admin/user_lib');

            $csv = new Csv_lib();

            $csv->add_row(array('User ID', 'Amount', 'Extra Pay', 'Message'));

            foreach ($csvData as $row2) {
                $user_id = $row2['User ID'];
                $amount = round($row2['Amount'], 2);
                $extra_pay = $row2['Extra Pay'];
               
                $new_request= json_encode($row2);
                $this->CI->User_logs_model->updateLogInDB($lastid,'', 'Update wallet To BankUpload Data Details.'.$new_request.')','admin_error');     
     
                $csv_row = array(
                    $row2['User ID'],
                    $row2['Amount'],
                    $row2['Extra Pay'],
                );

                $user = $this->CI->user_lib->getByID($user_id);

                if (empty($user)) {
                    $csv_row[] = 'Seller Not Found';
                    $csv->add_row($csv_row);
                    continue;
                }

                if ($extra_pay == 'no' && $user->wallet_balance < $amount) {
                    $csv_row[] = 'Available wallet balance is ' . round($user->wallet_balance);
                    $csv->add_row($csv_row);
                    continue;
                }

                $wallet = new Wallet_lib();
                $wallet->setUserID($user_id);
                $wallet->setAmount($amount);
                $wallet->setTransactionType('debit');
                $wallet->setNotes('Transferred to bank');
                $wallet->setTxnFor('withdraw');
                $wallet->setRefID();
                $wallet->setTxnRef();
                $wallet->creditDebitWallet();

                $save = array(
                    'user_id' => $user_id,
                    'amount' => $amount,
                    'paid' => '0',
                );
               
               
                $this->CI->bank_lib->create($save);

                $csv_row[] = 'Success';
                $csv->add_row($csv_row);
            }

            $csv->export_csv();

            return true;
        }
    }

    private function validateWalletToBankData($data)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $this->CI->form_validation->set_message('alpha_dash', 'Only Characters, Numbers & Dash are  allowed in %s');

        $config = array(
            array(
                'field' => 'User ID',
                'label' => 'User ID',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Amount',
                'label' => 'Amount',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Extra Pay',
                'label' => 'Extra Pay',
                'rules' => 'trim|required|in_list[yes,no]',
            )
        );

        $this->CI->form_validation->set_rules($config);

        if ($this->CI->form_validation->run()) {
            return true;
        } else {
            $this->error = validation_errors();
            return false;
        }
    }


    function uploadPaymentUTR()
    {
        $this->CI->load->library('form_validation');
        $config = array(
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



        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->CI->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

             
            $file_name=$_FILES['importFile']['name'];
            $lastid= $this->CI->User_logs_model->saveuserLogInDB('','uploaded File Name-'.$file_name,'admin_error');
           
           
            foreach ($csvData as $row_key => $row) {
                if (!$this->validatePaymentUTRData($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $this->CI->load->library('admin/bank_lib');

            foreach ($csvData as $row2) {
                $payment_id = $row2['Payment ID'];
                $utr = $row2['UTR Number'];
               
                $new_request= json_encode($row2);
                $this->CI->User_logs_model->updateLogInDB($lastid,'', 'Update File Data Details.'.$new_request.')','admin_error');     
     

                $payment = $this->CI->bank_lib->getByID($payment_id);

                if (empty($payment) || $payment->paid == '1')
                    continue;

                $save = array(
                    'utr_number' => $utr,
                    'payment_date' => time(),
                    'paid' => '1'
                );
               
               
                $this->CI->bank_lib->update($payment_id, $save);
            }

            return true;
        }
    }

    private function validatePaymentUTRData($data)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $this->CI->form_validation->set_message('alpha_dash', 'Only Characters, Numbers & Dash are  allowed in %s');

        $config = array(
            array(
                'field' => 'Payment ID',
                'label' => 'Payment ID',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'UTR Number',
                'label' => 'UTR Number',
                'rules' => 'trim|required|max_length[100]',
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
