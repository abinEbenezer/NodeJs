<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Billing_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
    }

    function adjustWalletForm($user_id = false)
    {
        if (!$user_id)
            return false;

        $this->CI->load->library('form_validation');
        $config = array(
            array(
                'field' => 'txn_for',
                'label' => 'Adjustment For',
                'rules' => 'trim|required|in_list[cod,recharge,rechargepayu,neft,shipment,volume,others]'
            ),
            array(
                'field' => 'txn_type',
                'label' => 'Adjustment Type',
                'rules' => 'trim|required|in_list[credit,debit]'
            ),
            array(
                'field' => 'ref_id',
                'label' => 'Reference No',
                'rules' => 'trim|alpha_numeric'
            ),
            array(
                'field' => 'shipment_id',
                'label' => 'Shipment Id',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|greater_than[0]'
            ),
            array(
                'field' => 'notes',
                'label' => 'Notes',
                'rules' => 'trim|required'
            ),
        );
       
        $this->CI->form_validation->set_rules($config);

        if (!$this->CI->form_validation->run()) {           
            $this->error = validation_errors();           
            return false;
        }

        $this->CI->load->library('wallet_lib');      

        $wallet = new Wallet_lib();

        $wallet->setUserID($user_id);
        $wallet->setAmount($this->CI->input->post('amount'));
        $wallet->setTransactionType($this->CI->input->post('txn_type'));
        $wallet->setNotes($this->CI->input->post('notes'));
        $wallet->setTxnFor($this->CI->input->post('txn_for'));
        $wallet->setRefID($this->CI->input->post('ref_id'));
        
        if ($this->CI->input->post('txn_for') == 'shipment')
        $wallet->setTxnRef($this->CI->input->post('txn_ref'));
        $wallet->setShipmentId($this->CI->input->post('shipment_id'));

        $wallet->setRefID($this->CI->input->post('ref_id'));

        $wallet->creditDebitWallet();
        //$log->update($admin_id, $user_id, 'Wallet balance ' . $this->CI->input->post('txn_type') . 'ed with Rs.' . $this->CI->input->post('amount'));

        // $this->CI->load->library('admin/user_lib');
        // $user = $this->CI->user_lib->getByID($user_id);
        // if ($user->is_franchise == 'yes' && $this->CI->input->post('amount') > 0) {
        //     $data['recharge_total_amount'] = $user->recharge_total_amount + $this->CI->input->post('amount');

        //     $this->CI->user_lib->add_sub_recharge_invoice_amount($user_id, $data);
        // }

        return true;
    }

    private function validate_weight_file_data($data)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'AWB Number',
                'label' => 'AWB Number',
                'rules' => 'trim|required|alpha_numeric|min_length[6]|max_length[20]',
            ),
            array(
                'field' => 'Weight',
                'label' => 'Weight',
                'rules' => 'trim|required|integer',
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

    private function validate_courier_billing_file_data($data)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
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

    function importCourierBilling()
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


            $update = array();
            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_courier_billing_file_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $apply_filters = array(
                'shipment_ids' => array_column($csvData, 'AWB Number'),
            );

            $this->CI->load->library('admin/shipping_lib');


            $existing = $this->CI->shipping_lib->getShipmentsforWeightRec($apply_filters);

            if (empty($existing)) {
                $this->error = 'No records found';
                return false;
            }


            $db_records = array();
            foreach ($existing as $exist) {
                $db_records[$exist->awb_number] = $exist;
            }

            //check if amount is same

            $extra_records = array();
            foreach ($csvData as $csv_key => $csv_row) {
                if (!array_key_exists($csv_row['AWB Number'], $db_records))
                    $extra_records[] = $csv_row['AWB Number'];
                elseif ($db_records[$csv_row['AWB Number']]->courier_billed == '0')
                    $update[] = array(
                        'awb_number' => trim($csv_row['AWB Number']),
                        'courier_billed' => trim($csv_row['Amount'])
                    );
            }
            if (!empty($extra_records)) {
                $this->error = 'Upload Failed. Plase note doen these AWB No Does not exists<br/> ' . implode('<br/>', $extra_records);
                return false;
            }



            $this->CI->shipping_lib->updateBilledAmountbyAWB($update);


            return true;
        }
    }

    function importWeightFile()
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

            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_weight_file_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }


            $apply_filters = array(
                'shipment_ids' => array_column($csvData, 'AWB Number'),
            );

            $this->CI->load->library('admin/shipping_lib');


            $existing = $this->CI->shipping_lib->getShipmentsforWeightRec($apply_filters);

            if (empty($existing)) {
                $this->error = 'No records found';
                return false;
            }


            $db_records = array();
            foreach ($existing as $exist) {
                $db_records[$exist->awb_number] = $exist;
            }

            //check if amount is same
            foreach ($csvData as $csv_key => $csv_row) {
                if (array_key_exists($csv_row['AWB Number'], $db_records))
                    $db_records[$csv_row['AWB Number']]->uploaded_weight = $csv_row['Weight'];
            }


            return $db_records;
        }
    }

    function freightReversalUpload()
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

            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_freight_reversal_file_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $this->CI->load->library('wallet_lib');
            $this->CI->load->library('shipping_lib');


            foreach ($csvData as $row2) {
                $awb_number = $row2['AWB Number'];

                $shipment = $this->CI->shipping_lib->getByAWB($awb_number);

                $update = array();
                if (empty($shipment) || $shipment->all_freight_reversed == '1')
                    continue;

                $update['total_fees'] = '0';


                if ($shipment->courier_fees > 0 && $shipment->fees_refunded == '0') {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->courier_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('Freight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('freight');
                    $wallet->creditDebitWallet();
                    $update['courier_fees'] = '0';
                }

                if ($shipment->cod_fees > 0 && $shipment->fees_refunded == '0') {


                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->cod_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('COD Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('cod');
                    $wallet->creditDebitWallet();

                    $update['cod_fees'] = '0';
                }

                if ($shipment->cod_reverse_amount > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->cod_reverse_amount);
                    $wallet->setTransactionType('debit');
                    $wallet->setNotes('RTO-COD Amount Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('cod');
                    $wallet->creditDebitWallet();
                    $update['cod_reverse_amount'] = '0';
                }

                if ($shipment->rto_charges > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->rto_charges);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('RTO Freight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('rto_freight');
                    $wallet->creditDebitWallet();
                    $update['rto_charges'] = '0';
                }

                if ($shipment->extra_weight_charges > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->extra_weight_charges);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('Extra Weight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('extra_weight');
                    $wallet->creditDebitWallet();
                    $update['extra_weight_charges'] = '0';
                }

                if ($shipment->rto_extra_weight_charges > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->rto_extra_weight_charges);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('RTO Extra Weight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('rto_extra_weight');
                    $wallet->creditDebitWallet();
                    $update['rto_extra_weight_charges'] = '0';
                }

                $update['all_freight_reversed'] = '1';

                $this->CI->shipping_lib->update($shipment->id, $update);
            }

            return true;
        }
    }

    private function validate_freight_reversal_file_data($data)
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
        );

        $this->CI->form_validation->set_rules($config);

        if ($this->CI->form_validation->run()) {
            return true;
        } else {
            $this->error = validation_errors();
            return false;
        }
    }

    function wallet_adjustments_upload()
    {
        $this->CI->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'action',
                'label' => 'Action',
                'rules' => 'trim|required|in_list[replace,update]',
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

        if (is_uploaded_file($_FILES['bulk_wallet_adjustment']['tmp_name'])) {
            // Load CSV reader library
            $this->CI->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->CI->csvreader->parse_csv($_FILES['bulk_wallet_adjustment']['tmp_name']);
            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_freight_reversal_file_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $this->CI->load->library('wallet_lib');
            $this->CI->load->library('shipping_lib');


            foreach ($csvData as $row2) {
                $awb_number = $row2['AWB Number'];

                $shipment = $this->CI->shipping_lib->getByAWB($awb_number);

                $update = array();
                if (empty($shipment) || $shipment->all_freight_reversed == '1')
                    continue;

                $update['total_fees'] = '0';


                if ($shipment->courier_fees > 0 && $shipment->fees_refunded == '0') {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->courier_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('Freight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('freight');
                    $wallet->creditDebitWallet();
                    $update['courier_fees'] = '0';
                }

                if ($shipment->cod_fees > 0 && $shipment->fees_refunded == '0') {


                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->cod_fees);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('COD Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('cod');
                    $wallet->creditDebitWallet();

                    $update['cod_fees'] = '0';
                }

                if ($shipment->cod_reverse_amount > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->cod_reverse_amount);
                    $wallet->setTransactionType('debit');
                    $wallet->setNotes('RTO-COD Amount Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('cod');
                    $wallet->creditDebitWallet();
                    $update['cod_reverse_amount'] = '0';
                }

                if ($shipment->rto_charges > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->rto_charges);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('RTO Freight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('rto_freight');
                    $wallet->creditDebitWallet();
                    $update['rto_charges'] = '0';
                }

                if ($shipment->extra_weight_charges > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->extra_weight_charges);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('Extra Weight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('extra_weight');
                    $wallet->creditDebitWallet();
                    $update['extra_weight_charges'] = '0';
                }

                if ($shipment->rto_extra_weight_charges > 0) {
                    $wallet = new Wallet_lib();
                    $wallet->setUserID($shipment->user_id);
                    $wallet->setAmount($shipment->rto_extra_weight_charges);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('RTO Extra Weight Charges Reversal');
                    $wallet->setTxnFor('shipment');
                    $wallet->setRefID($shipment->id);
                    $wallet->setTxnRef('rto_extra_weight');
                    $wallet->creditDebitWallet();
                    $update['rto_extra_weight_charges'] = '0';
                }

                $update['all_freight_reversed'] = '1';

                $this->CI->shipping_lib->update($shipment->id, $update);
            }

            return true;
        }
    }

}
