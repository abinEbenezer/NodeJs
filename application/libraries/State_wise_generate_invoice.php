<?php

defined('BASEPATH') or exit('No direct script access allowed');

class State_wise_generate_invoice extends MY_lib
{

    var $rows = array();
    var $month;
    var $start_date;
    var $end_date;
    var $user_id;
    var $gst_type = 'inside';
    var $company;
    var $csv_file_name;
    var $csv_file_name1;
    var $state_code = '27';
    var $place_of_supply = 'maharashtra';
    var $user_details;

    var $state_codes = array(
        '01' => 'jammu & kashmir',
        '02' => 'himachal pradesh',
        '03' => 'punjab',
        '04' => 'chandigarh',
        '05' => 'uttarakhand',
        '06' => 'haryana',
        '07' => 'delhi',
        '08' => 'rajasthan',
        '09' => 'uttar pradesh',
        '10' => 'bihar',
        '11' => 'sikkim',
        '12' => 'arunachal pradesh',
        '13' => 'nagaland',
        '14' => 'manipur',
        '15' => 'mizoram',
        '16' => 'tripura',
        '17' => 'meghalaya',
        '18' => 'assam',
        '19' => 'west bengal',
        '20' => 'jharkhand',
        '21' => 'odisha',
        '22' => 'chhattisgarh',
        '23' => 'madhya Pradesh',
        '24' => 'gujarat',
        '25' => 'daman & diu',
        '26' => 'dadra & nagar haveli & daman & diu ',
        '27' => 'maharashtra',
        '29' => 'karnataka',
        '30' => 'goa',
        '31' => 'lakshdweep',
        '32' => 'kerala',
        '33' => 'tamil nadu',
        '34' => 'puducherry',
        '35' => 'andaman & nicobar islands',
        '36' => 'telangana',
        '37' => 'andhra pradesh',
        '38' => 'ladakh',
        '96' => 'foreign country',
        '97' => 'other territory'
    );

    public function __construct($config = array())
    {
        parent::__construct();
        $this->CI->load->model('state_wise_invoice_model');


        if (empty($config['user_id']))
            return false;

        $this->user_id = $config['user_id'];

        // New Condition of generate invoice 15 days split     
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->user_id);
        if (($user->is_franchise == 'yes' || $user->login_role == 1) && $user->is_rsc == 'no') {
            // This Condition for Franchise Account
            $day = date('d'); 
          
            if ($day < 15) {
                $this->month = date('M Y', strtotime("last month"));
                $this->last_date = strtotime("last day of last month", mktime(23, 59, 59));
                $everyMonth16Date = strtotime(date('Y-m-16 00:00:00', $this->last_date));
                $this->start_date = $everyMonth16Date;
                $this->end_date = $this->last_date;
            } else {
                $this->month = date('M Y', strtotime("this month"));
                $this->start_date = strtotime("first day of this month midnight");
                $this->end_date = strtotime('+14 days 23:59:59', $this->start_date);
            }
        } else {

            $this->month = date('M Y', strtotime("last month"));
            $this->start_date = strtotime("first day of last month midnight");
            $this->end_date = strtotime('last day of last month', mktime(23, 59, 59));
        }

        $this->init();
    }

    function init()
    {
        $this->CI->load->library('setting_lib');
        $company_details = $this->CI->setting_lib->getsettingByUserID($this->user_id);
        $this->company = $company_details;

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->user_id);
        $this->user_details = $user;
        if (!empty($company_details)) {
            if (!empty($company_details->cmp_gstno)) {
                $gst_state = substr($company_details->cmp_gstno, 0, 2);
                if ($gst_state != '27')
                    $this->gst_type = 'outside';
                $this->state_code = $gst_state;
                $this->place_of_supply = array_key_exists($this->state_code, $this->state_codes) ? $this->state_codes[$this->state_code] : '';
            } elseif (!empty($this->company->cmp_state) && strtolower($this->company->cmp_state) != 'maharashtra') {
                $this->gst_type = 'outside';
                $gst_state = array_search(strtolower($this->company->cmp_state), $this->state_codes);
                if ($gst_state) {
                    $this->state_code = $gst_state;
                    $this->place_of_supply = $this->company->cmp_state;
                }
            }
        }
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->state_wise_invoice_model, $method)) {
            throw new Exception('Undefined method state_wise_invoice_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->state_wise_invoice_model, $method], $arguments);
    }

    function generateInvoiceForUser()
    {
        $user_id = $this->user_id;
        if (!$user_id)
            return false;
        $filter = array(
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        );
        //check if user invoice exists for this month

        $exists = $this->checkUserInvoiceExists($this->user_id, $this->month, $filter);
        if (!empty($exists))
            return false;

        //echo "ddd"; die;
        $exists = $this->checkUserCreditNoteExists($this->user_id, $this->month, $filter);
        if (!empty($exists))
            return false;

        //echo "ddd"; die;
        $this->addForwardtoCSV($user_id);
        if (empty($this->rows))
            return false;
        foreach ($this->rows as $key => $rows) {
            if (strtolower($this->rows[$key]['origin_state']) == strtolower($rows['origin_state'])) {
                $this->states[strtolower($rows['origin_state'])][] = $rows;
            }
        }
        /// statrt foreach
        foreach ($this->states as $s_key => $states) {
            $this->generateCSV($states);
            $invoice_total = array_sum(array_column($states, 'total'));
            $invoice_total_cargo = array_sum(array_column($states, 'total_cargo'));
            if (!empty($invoice_total)) {
                if ($invoice_total < 0) {
                    $this->generateCreditNote($states);
                } elseif ($invoice_total > 0) {
                    $this->generateGSTInvoice($states);
                }
            }
            if (!empty($invoice_total_cargo)) {

                if ($invoice_total_cargo < 0) {
                    $this->generateCreditNote_cargo($states);
                } elseif ($invoice_total_cargo > 0) {
                    $this->generateGSTInvoice_cargo($states);
                }
            }
        }
        //  end foreach 
    }

    private function generateCSV($states = array())
    {
        $this->CI->load->library('s3');

        $this->csv_file_name = $this->user_id.'_'.strtolower(str_replace(' ', '_', $states[0]['origin_state'])) . '_' . date('d-M-y') . '_' . time() . rand(11111, 99999) . '.csv';
        $invoice_total = array_sum(array_column($states, 'total'));
        $invoice_total_cargo = array_sum(array_column($states, 'total_cargo'));


        if (!empty($invoice_total)) {
            if ($invoice_total < 0) {
                $upload_folder = $upload_folder1 = "assets/invoices/cn";
            } else {
                $upload_folder = $upload_folder1 = "assets/invoices/invoice";
            }
        }

        if (!empty($invoice_total_cargo)) {
            if ($invoice_total_cargo < 0) {
                $upload_folder = $upload_folder1 = "assets/invoices/cn";
            } else {
                $upload_folder = $upload_folder1 = "assets/invoices/invoice";
            }
        }

        $directory = $directory1 = 'assets/tmp/';


        $file = fopen($directory . $this->csv_file_name, 'w');
        $header = array("Bill Type", "Carrier", "AWB Number", "Shipment Status", "Seller Company Name", "Shipment ID", "Order ID", "Payment Type", "Pincode", "City", "Zone", "Origin City", "Origin State", "Destination City", "Destination State", "Pickup Pincode", "Charged Weight", "Freight Charges", "COD Charges", "IGST", "SGST", "CGST", "Grand Total", "Order Type");
        fputcsv($file, $header);

        foreach ($states as $row) {

            $last_remove = array_splice($row, -8);
            if ($row['order_type'] == 'ecom')
                fputcsv($file, $row);
        }

        $csv_file_name = $this->CI->s3->amazonS3Upload($this->csv_file_name, $directory . $this->csv_file_name, $upload_folder);

        unlink($directory . $this->csv_file_name);


        $this->csv_file_name1 = $this->user_id.'_'.strtolower(str_replace(' ', '_', $states[0]['origin_state'])) . '_' . date('d-M-y') . '_' . time() . rand(11111, 99999) . '.csv';

        $file1 = fopen($directory1 . $this->csv_file_name1, 'w');
        fputcsv($file1, $header);

        foreach ($states as $row) {
            $last_remove = array_splice($row, -8);
            if ($row['order_type'] == 'cargo')
                fputcsv($file1, $row);
        }

        fclose($file);
        fclose($file1);

        $csv_file_name1 = $this->CI->s3->amazonS3Upload($this->csv_file_name1, $directory1 . $this->csv_file_name1, $upload_folder1);

        unlink($directory1 . $this->csv_file_name1);
    }

    function saveInvoiceData($type = 'invoice', $id = false, $order = false, $states = array())
    {

        if (!$id)
            return false;

        $save = array();
        foreach ($states as $row) {
            if ($row['order_type'] == 'cargo') {
                $igst = $row['igst_cargo'];
                $sgst = $row['sgst_cargo'];
                $cgst = $row['cgst_cargo'];
                $total = $row['total_cargo'];
            } elseif ($row['order_type'] == 'ecom') {
                $igst = $row['igst'];
                $sgst = $row['sgst'];
                $cgst = $row['cgst'];
                $total = $row['total'];
            }

            if ($row['order_type'] == $order) {
                $save[] = array(
                    'type' => $type,
                    'ref_id' => $id,
                    'charged_weight' => $row['weight'],
                    'freight_charges' => $row['courier_fees'],
                    'cod_charges' => $row['cod_fees'],
                    'igst' => $igst,
                    'sgst' => $sgst,
                    'cgst' => $cgst,
                    'total' => $total,
                    'courier' => $row['carrier'],
                    'awb_number' => $row['awb_number'],
                    'shipment_status' => $row['shipment_status'],
                    'seller_company_name' => $row['company_name'],
                    'shipment_id' => $row['shipment_id'],
                    'invoice_zone' => $row['inv_zone'],
                    'origin_city' => $row['origin_city'],
                    'origin_state' => $row['origin_state'],
                    'destination_city' => $row['destination_city'],
                    'destination_state' => $row['destination_state'],
                    'pickup_pincode' => $row['pickup_pincode'],
                    'order_id' => $row['order_id'],
                    'payment_type' => $row['payment_type'],
                    'order_type' => $row['order_type'],
                    'pincode' => $row['pincode'],
                    'city' => $row['city'],
                    'bill_type' => $row['bill_type'],
                    'forward_charges' => $row['forward_charges'],
                    'collectable_amount' => $row['collectable_amount'],
                    'shipment_created' => $row['shipment_created'],
                    'rto_charge' => $row['rto_charge'],
                    'pickup_date' => $row['pickup_date'],
                    'rto_mark_date' => $row['rto_mark_date']
                );
            }
        }
        $this->batchInsertInvoiceData($save);
        return true;
    }

    private function generateCreditNote($states = array())
    {

        $invoice_total = abs(array_sum(array_column($states, 'total')));

        $invoice_total_without_gst = round($invoice_total / 1.18, 2);

        $gst_date = $this->calculate_state_wise($invoice_total_without_gst, $states[0]['gstno'], $states[0]['cmp_state'], $states[0]['origin_state']);

        $igst = !empty($gst_date['igst']) ? $gst_date['igst'] : '0';
        $sgst = !empty($gst_date['sgst']) ? $gst_date['sgst'] : '0';
        $cgst = !empty($gst_date['cgst']) ? $gst_date['cgst'] : '0';

        $total = round($invoice_total_without_gst + $sgst + $cgst + $igst, 2);

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->user_id);

        $mode = 'credit_notes';
        if ($user->is_franchise == 'yes' && $user->is_rsc == 'no') {
            $user_type = 'FR';
        } else if ($user->is_franchise == 'yes' && $user->is_rsc == 'yes') {
            $user_type = 'RSC';
        }
        else if ($user->is_franchise == 'no' && $user->is_rsc == 'no' && $user->login_role == 1) {
            $user_type = 'FBA';
        }
        if(in_array(ucfirst($states[0]['origin_state']),$this->CI->config->item('extraState')))
        {
            $origin_state = 'Maharashtra';
        }else{
            $origin_state = ucfirst($states[0]['origin_state']);
        }

        $invoice_pre = $this->getInvoiceNumberByState($origin_state, $user_type, $mode);

        $invoice_credit_no = $invoice_pre->invoice_prefix . '/' . $invoice_pre->invoice_no;

        // if (!empty($total)) {

        //     $data['amount'] = $total;

        //     if ($user->is_franchise == 'yes' && $data['amount'] > 0) {
           
        //         $data['recharge_total_amount'] = $user->recharge_total_amount + $data['amount'];
        //         $this->CI->load->library('user_lib');
        //         $this->CI->user_lib->add_sub_recharge_invoice_amount($this->user_id, $data);
        //     }
        // }

        if (!empty($invoice_total_without_gst)) {
            $save = array(
                'user_id' => $this->user_id,
                'pre_gst' => $invoice_total_without_gst,
                'igst' => $igst,
                'sgst' => $sgst,
                'cgst' => $cgst,
                'total_amount' => $total,
                'month' => date('M Y', $this->start_date),
                'first_day_month' => $this->start_date,
                'last_day_month' => $this->end_date,
                'csv_file' => $this->csv_file_name,
                'order_type' => 'ecom',
                'state' => strtolower($states[0]['origin_state']),
                'invoice_credit_no' => $invoice_credit_no,
            );
            $invoice_cn_id = $this->insert_credit_note($save);

            $this->createInvoiceCNPDF($invoice_cn_id, true, $states[0]['origin_state'], $invoice_credit_no);

            $updatePrefix = array(
                'invoice_no' => $invoice_pre->invoice_no + 1,
            );
            $this->prefixUpdate($invoice_pre->id, $updatePrefix);
            $this->saveInvoiceData('credit', $invoice_cn_id, 'ecom', $states);
            do_action('invoice_credit.new', $invoice_cn_id);
        }

        return $invoice_cn_id;
    }
    private function generateCreditNote_cargo($states = array())
    {


        $invoice_total_cargo = abs(array_sum(array_column($states, 'total_cargo')));

        $invoice_total_without_gst_cargo = round($invoice_total_cargo / 1.18, 2);


        $gst_date = $this->calculate_state_wise($invoice_total_without_gst_cargo, $states[0]['gstno'], $states[0]['cmp_state'], $states[0]['origin_state']);

        $igst_cargo = !empty($gst_date['igst']) ? $gst_date['igst'] : '0';
        $sgst1_cargo = !empty($gst_date['sgst']) ? $gst_date['sgst'] : '0';
        $cgst1_cargo = !empty($gst_date['cgst']) ? $gst_date['cgst'] : '0';


        $total_cargo = round($invoice_total_without_gst_cargo + $igst_cargo + $cgst1_cargo + $sgst1_cargo, 2);


        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->user_id);

        $mode = 'credit_notes';

        if ($user->is_franchise == 'yes' && $user->is_rsc == 'no') {
            $user_type = 'FR';
        } else if ($user->is_franchise == 'yes' && $user->is_rsc == 'yes') {
            $user_type = 'RSC';
        }
        else if ($user->is_franchise == 'no' && $user->is_rsc == 'no' && $user->login_role == 1) {
            $user_type = 'FBA';
        }

        if(in_array(ucfirst($states[0]['origin_state']),$this->CI->config->item('extraState')))
        {
            $origin_state = 'Maharashtra';
        }else{
            $origin_state = ucfirst($states[0]['origin_state']);
        }


        $invoice_pre = $this->getInvoiceNumberByState($origin_state, $user_type, $mode);

        $invoice_credit_no = $invoice_pre->invoice_prefix . '/' . $invoice_pre->invoice_no;


        if (!empty($invoice_total_without_gst_cargo)) {
            $save = array(
                'user_id' => $this->user_id,
                'pre_gst' => $invoice_total_without_gst_cargo,
                'igst' => $igst_cargo,
                'sgst' => $sgst1_cargo,
                'cgst' => $cgst1_cargo,
                'total_amount' => $total_cargo,
                'month' => date('M Y', $this->start_date),
                'first_day_month' => $this->start_date,
                'last_day_month' => $this->end_date,
                'csv_file' => $this->csv_file_name1,
                'order_type' => 'cargo',
                'state' => strtolower($states[0]['origin_state']),
                'invoice_credit_no' => $invoice_credit_no,
            );

            $invoice_cn_id = $this->insert_credit_note($save);

            $this->createInvoiceCNPDF($invoice_cn_id, true, $states[0]['origin_state'], $invoice_credit_no);

            $updatePrefix = array(
                'invoice_no' => $invoice_pre->invoice_no + 1,
            );
            $this->prefixUpdate($invoice_pre->id, $updatePrefix);

            $this->saveInvoiceData('credit', $invoice_cn_id, 'cargo', $states);

            do_action('invoice_credit.new', $invoice_cn_id);
        }
        return $invoice_cn_id;
    }

    private function generateGSTInvoice($states = array())
    {

        $invoice_total = array_sum(array_column($states, 'total'));
        // $invoice_total = $row['total'];
        $invoice_total_without_gst = round($invoice_total / 1.18, 2);

        $gst_date = $this->calculate_state_wise($invoice_total_without_gst, $states[0]['gstno'], $states[0]['cmp_state'], $states[0]['origin_state']);

        $igst = !empty($gst_date['igst']) ? $gst_date['igst'] : '0';
        $sgst = !empty($gst_date['sgst']) ? $gst_date['sgst'] : '0';
        $cgst = !empty($gst_date['cgst']) ? $gst_date['cgst'] : '0';

        // $igst = ($this->gst_type == 'outside') ? round((($invoice_total_without_gst * 18) / 100), 2) : '0';
        // $sgst = ($this->gst_type == 'inside') ? round((($invoice_total_without_gst * 9) / 100), 2) : '0';
        // $cgst = ($this->gst_type == 'inside') ? round((($invoice_total_without_gst * 9) / 100), 2) : '0';
        $total = round($invoice_total_without_gst + $sgst + $sgst + $igst, 2);

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->user_id);

        // Total amonut of Franhcise invoice table
        if ($user->is_franchise == 'yes' || $user->login_role == 1) {
            $getLastInvoiceAmound = $this->getInvoiceAmound($this->user_id);

            if ($getLastInvoiceAmound) {
                $invoice_total_amount = $getLastInvoiceAmound->invoice_total_amount + $total;
            } else {
                $invoice_total_amount = $total;
            }
        } else {
            $invoice_total_amount = '0';
        }

        $mode = 'invoice';
        if ($user->is_franchise == 'yes' && $user->is_rsc == 'no') {
            $user_type = 'FR';
        } else if ($user->is_franchise == 'yes' && $user->is_rsc == 'yes') {
            $user_type = 'RSC';
        }
        else if ($user->is_franchise == 'no' && $user->is_rsc == 'no' && $user->login_role == 1) {
            $user_type = 'FBA';
        }

        if(in_array(ucfirst($states[0]['origin_state']),$this->CI->config->item('extraState')))
        {
            $origin_state = 'Maharashtra';
        }else{
            $origin_state = ucfirst($states[0]['origin_state']);
        }

        $invoice_pre = $this->getInvoiceNumberByState($origin_state, $user_type, $mode);

        $invoice_no = $invoice_pre->invoice_prefix . '/' . $invoice_pre->invoice_no;

        if (!empty($invoice_total_without_gst)) {
            $save = array(
                'user_id' => $this->user_id,
                'pre_gst' => $invoice_total_without_gst,
                'igst' => $igst,
                'sgst' => $sgst,
                'cgst' => $cgst,
                'total_amount' => $total,
                'invoice_total_amount' => $invoice_total_amount,
                'month' => date('M Y', $this->start_date),
                'first_day_month' => $this->start_date,
                'last_day_month' => $this->end_date,
                'csv_file' => $this->csv_file_name,
                'state' => strtolower($states[0]['origin_state']),
                'order_data' => 'ecom',
                'invoice_no' => $invoice_no,
            );
            $invoice_id = $this->insert($save);
            $order = 'ecom';
           
            $this->createInvoicePDF($invoice_id, true, $states[0]['origin_state'], $invoice_no);

            $updatePrefix = array(
                'invoice_no' => $invoice_pre->invoice_no + 1,
            );
            $this->prefixUpdate($invoice_pre->id, $updatePrefix);

            $this->saveInvoiceData('invoice', $invoice_id, $order, $states);
            do_action('invoice.new', $invoice_id);
        }

        return $invoice_id;
    }

    private function generateGSTInvoice_cargo($states)
    {

        $invoice_total_cargo = array_sum(array_column($states, 'total_cargo'));
        // $invoice_total_cargo = array_sum(array_column($this->rows, 'total_cargo'));

        $invoice_total_without_gst_cargo = round($invoice_total_cargo / 1.18, 2);

        $gst_date = $this->calculate_state_wise($invoice_total_without_gst_cargo, $states[0]['gstno'], $states[0]['cmp_state'], $states[0]['origin_state']);

        $igst_cargo = !empty($gst_date['igst']) ? $gst_date['igst'] : '0';
        $sgst_cargo = !empty($gst_date['sgst']) ? $gst_date['sgst'] : '0';
        $cgst_cargo = !empty($gst_date['cgst']) ? $gst_date['cgst'] : '0';

        $total_cargo = round($invoice_total_without_gst_cargo + $igst_cargo + $sgst_cargo + $cgst_cargo, 2);

        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($this->user_id);

        // Total amonut of Franhcise invoice table
        if ($user->is_franchise == 'yes' || $user->login_role == 1) {

            $getLastInvoiceAmound = $this->getInvoiceAmound($this->user_id);

            if ($getLastInvoiceAmound) {
                $invoice_total_amount = $getLastInvoiceAmound->invoice_total_amount + $total_cargo;
            } else {
                $invoice_total_amount = $total_cargo;
            }
        } else {
            $invoice_total_amount = '0';
        }

        $mode = 'invoice';
        if ($user->is_franchise == 'yes' && $user->is_rsc == 'no') {
            $user_type = 'FR';
        } else if ($user->is_franchise == 'yes' && $user->is_rsc == 'yes') {
            $user_type = 'RSC';
        }
        else if ($user->is_franchise == 'no' && $user->is_rsc == 'no' && $user->login_role == 1) {
            $user_type = 'FBA';
        }

        if(in_array(ucfirst($states[0]['origin_state']),$this->CI->config->item('extraState')))
        {
            $origin_state = 'Maharashtra';
        }else{
            $origin_state = ucfirst($states[0]['origin_state']);
        }

        $invoice_pre = $this->getInvoiceNumberByState($origin_state, $user_type, $mode);

        $invoice_no = $invoice_pre->invoice_prefix . '/' . $invoice_pre->invoice_no;

        if (!empty($invoice_total_without_gst_cargo)) {
            $save1 = array(
                'user_id' => $this->user_id,
                'pre_gst' => $invoice_total_without_gst_cargo,
                'igst' => $igst_cargo,
                'sgst' => $sgst_cargo,
                'cgst' => $cgst_cargo,
                'total_amount' => $total_cargo,
                'invoice_total_amount' => $invoice_total_amount,
                'month' => date('M Y', $this->start_date),
                'first_day_month' => $this->start_date,
                'last_day_month' => $this->end_date,
                'csv_file' => $this->csv_file_name1,
                'state' => strtolower($states[0]['origin_state']),
                'order_data' => 'cargo',
                'invoice_no' => $invoice_no,
            );
            $invoice_id = $this->insert($save1);
            $order = 'cargo';
           

            $this->createInvoicePDF($invoice_id, true, $states[0]['origin_state'], $invoice_no);
            $updatePrefix = array(
                'invoice_no' => $invoice_pre->invoice_no + 1,
            );
            $this->prefixUpdate($invoice_pre->id, $updatePrefix);
            $this->saveInvoiceData('invoice', $invoice_id, $order, $states);
            do_action('invoice.new', $invoice_id);
        }

        return $invoice_id;
    }


    private function addForwardtoCSV()
    {
        $user_id = $this->user_id;

        // $filter = array(
        //     'start_date' => strtotime('2022-03-04'),
        //     'end_date' => strtotime('2022-04-04'),
        // );
        $filter = array(
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        );
        $query = $this->getInvoiceTXNs($user_id, $filter);
        $this->CI->load->library('export_db');


        $export = new Export_db();
        $export->query($query);
        while ($shipment = $export->next()) {

            if ($shipment->order_type =='cargo' || $shipment->order_type =='ecom') {

                $shipment->package_weight = (!empty($shipment->package_weight)) ? $shipment->package_weight : '500';
                $s_cargo = array(
                    'bill_type' => (strtolower($shipment->order_payment_type) == 'reverse') ? 'Reverse' : 'Forward',
                    'awb_number' => $shipment->awb_number,
                    'carrier' => $shipment->courier_name,
                    'shipment_id' => $shipment->shipment_id,
                    'order_id' => $shipment->order_id,
                    'weight' => ($shipment->charged_weight > $shipment->package_weight) ? $shipment->charged_weight : $shipment->package_weight,
                    'pincode' => $shipment->shipping_zip,
                    'city' => $shipment->shipping_city,
                    'zone' => $shipment->inv_zone,
                    'origin_city' => $shipment->city,
                    'origin_state' => isset($shipment->billing_state) ? $shipment->billing_state : $shipment->state,
                    'pickup_pincode' => $shipment->zip,
                    'destination_city' => $shipment->destination_city,
                    'destination_state' => $shipment->destination_state,
                    'payment_type' => $shipment->order_payment_type,
                    'shipment_status' => $shipment->ship_status,
                    'freight_charges' => $shipment->freight_charges,
                    'cod_charges' => $shipment->cod_charges,
                    'rto_freight_charges' => $shipment->rto_freight_charges,
                    'extra_weight_charges' => $shipment->extra_weight_charges,
                    'rto_extra_weight_charges' => $shipment->rto_extra_weight_charges,
                    'order_type' => $shipment->order_type,
                    'gstno' => $shipment->gstno,
                    'cmp_state' => $shipment->cmp_state,
                    'collectable_amount' => $shipment->collectable_amount,
                    'shipment_created' => $shipment->shipment_created,
                    'pickup_date' => $shipment->pickup_date,
                    'rto_date' => $shipment->rto_date,
                    'courier_billed_weight'=> $shipment->courier_billed_weight,
                    'calculated_weight'=>$shipment->calculated_weight
                );
                $this->put_csv_row($s_cargo);
            }
            // if ($shipment->order_type == 'ecom') {

            //     $shipment->package_weight = (!empty($shipment->package_weight)) ? $shipment->package_weight : '500';
            //     $s_ecom = array(
                    // 'bill_type' => (strtolower($shipment->order_payment_type) == 'reverse') ? 'Reverse' : 'Forward',
                    // 'awb_number' => $shipment->awb_number,
                    // 'carrier' => $shipment->courier_name,
                    // 'shipment_id' => $shipment->shipment_id,
                    // 'order_id' => $shipment->order_id,
                    // 'weight' => ($shipment->charged_weight > $shipment->package_weight) ? $shipment->charged_weight : $shipment->package_weight,
                    // 'pincode' => $shipment->shipping_zip,
                    // 'city' => $shipment->shipping_city,
                    // 'zone' => $shipment->inv_zone,
                    // 'origin_city' => $shipment->city,
                    // 'origin_state' => isset($shipment->billing_state) ? $shipment->billing_state : $shipment->state,
                    // 'pickup_pincode' => $shipment->zip,
                    // 'destination_city' => $shipment->destination_city,
                    // 'destination_state' => $shipment->destination_state,
                    // 'payment_type' => $shipment->order_payment_type,
                    // 'shipment_status' => $shipment->ship_status,
                    // 'freight_charges' => $shipment->freight_charges,
                    // 'cod_charges' => $shipment->cod_charges,
                    // 'rto_freight_charges' => $shipment->rto_freight_charges,
                    // 'extra_weight_charges' => $shipment->extra_weight_charges,
                    // 'rto_extra_weight_charges' => $shipment->rto_extra_weight_charges,
                    // 'order_type' => $shipment->order_type,
                    // 'gstno' => $shipment->gstno,
                    // 'cmp_state' => $shipment->cmp_state,
                    // 'collectable_amount' => $shipment->collectable_amount,
                    // 'shipment_created' => $shipment->shipment_created,
                    // 'pickup_date' => $shipment->pickup_date,
                    // 'rto_date' => $shipment->rto_date
            //     );
            //     $this->put_csv_row($s_ecom);
            // }
        }
    }


    private function createInvoicePDF($invoice_id, $save_to_db = false, $wh_state = false, $invoice_no = false)
    {
        $this->CI->load->library('s3');

        if (!$invoice_id)
            return false;

        $invoice = $this->getByID($invoice_id);

        $invoice_cmp = $this->getByState($wh_state);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'margin_left' => 10,
            'margin_top' => 10,
            'margin_right' => 10,
            'margin_bottom' => 10,
            'tempDir' => './temp',
        ]);

        $invoice_data = array(
            'invoice' => $invoice,
            'invoice_no' => $invoice_no,
            'company' => $this->company,
            'user' => $this->user_details,
            'state_code' => $this->state_code,
            'place_of_supply' => $this->place_of_supply,
            'Xb_gst_dateils' => $invoice_cmp,
        );
        $pdf_content = $this->CI->load->view('invoice/invoice', $invoice_data, true);

        $mpdf->WriteHTML($pdf_content);

        $file_name = $this->user_id.'_'.$wh_state.'_'.date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';

        $upload_folder = "assets/invoices/invoice";

        $directory = 'assets/tmp/';

        $mpdf->Output($directory . $file_name, 'F');

        $file_info = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, $upload_folder);

        unlink($directory . $file_name);

        if ($save_to_db) {
            $update = array(
                'pdf_file' => $file_name,
            );
            $this->update($invoice_id, $update);
        }

        return $file_name;
    }

    private function createInvoiceCNPDF($invoice_id, $save_to_db = false, $wh_state, $invoice_credit_no)
    {

        $this->CI->load->library('s3');
        if (!$invoice_id)
            return false;

        $invoice = $this->getInvoiceCNByID($invoice_id);

        $invoice_cmp = $this->getByState($wh_state);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'margin_left' => 10,
            'margin_top' => 10,
            'margin_right' => 10,
            'margin_bottom' => 10,
            'tempDir' => './temp',
        ]);

        $invoice_data = array(
            'invoice' => $invoice,
            'invoice_credit_no' => $invoice_credit_no,
            'company' => $this->company,
            'user' => $this->user_details,
            'state_code' => $this->state_code,
            'place_of_supply' => $this->place_of_supply,
            'Xb_gst_dateils' => $invoice_cmp,
        );

        $pdf_content = $this->CI->load->view('invoice/credit_note', $invoice_data, true);

        $mpdf->WriteHTML($pdf_content);

        $file_name = $this->user_id.'_'.$wh_state.'_'.date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';


        $upload_folder = "assets/invoices/cn";

        $directory = 'assets/tmp/';

        $mpdf->Output($directory . $file_name, 'F');

        $file_info = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, $upload_folder);

        unlink($directory . $file_name);

        if ($save_to_db) {
            $update = array(
                'pdf_file' => $file_name,
            );
            $this->update_credit_note($invoice_id, $update);
        }

        return $file_name;
    }


    function put_csv_row($save = array())
    {

        if (empty($save))
            return false;


        if ($save['order_type'] == 'ecom') {
            $freight_charges = !empty($save['freight_charges']) ? round($save['freight_charges'] / 1.18, 2) : '0';
            $cod_charges = !empty($save['cod_charges']) ? round($save['cod_charges'] / 1.18, 2) : '0';
            $rto_freight_charges = !empty($save['rto_freight_charges']) ? round($save['rto_freight_charges'] / 1.18, 2) : '0';
            $extra_weight_charges = !empty($save['extra_weight_charges']) ? round($save['extra_weight_charges'] / 1.18, 2) : '0';
            $rto_extra_weight_charges = !empty($save['rto_extra_weight_charges']) ? round($save['rto_extra_weight_charges'] / 1.18, 2) : '0';

            $fees_total = $freight_charges + $cod_charges + $rto_freight_charges + $extra_weight_charges + $rto_extra_weight_charges;

            $gst_date = $this->calculate_state_wise($fees_total, $save['gstno'], $save['cmp_state'], $save['origin_state']);
            $igst = !empty($gst_date['igst']) ? $gst_date['igst'] : '0';
            $sgst = !empty($gst_date['sgst']) ? $gst_date['sgst'] : '0';
            $cgst = !empty($gst_date['cgst']) ? $gst_date['cgst'] : '0';
            $total = round($fees_total + $cgst + $sgst + $igst, 2);
            // $is_extra_weight = false;
            $inv_charge_weight='';
            $weight = round($save['weight'] / 1000, 1);
            if(($extra_weight_charges > 0 && $freight_charges == 0) || $extra_weight_charges < 0 && $freight_charges == 0)
            {
                // $is_extra_weight = true;
                $inv_charge_weight = $save['courier_billed_weight'] - $save['calculated_weight'];    
                $weight = round($inv_charge_weight / 1000, 1);
            }

            
            $r = array(
                'bill_type' => !empty($save['bill_type']) ? $save['bill_type'] : '',
                'carrier' => !empty($save['carrier']) ? $save['carrier'] : '',
                'awb_number' => !empty($save['awb_number']) ? $save['awb_number'] : '',
                'shipment_status' => !empty($save['shipment_status']) ? ucwords($save['shipment_status']) : '',
                'company_name' => $this->company->company_name,
                'shipment_id' => !empty($save['shipment_id']) ? $save['shipment_id'] : '',

                'order_id' => !empty($save['order_id']) ? $save['order_id'] : '',
                'payment_type' => !empty($save['payment_type']) ? strtoupper($save['payment_type']) : '',
                'pincode' => !empty($save['pincode']) ? $save['pincode'] : '',
                'city' => !empty($save['city']) ? $save['city'] : '',
                'inv_zone' => !empty($save['zone']) ? $save['zone'] : '',
                'origin_city' => !empty($save['origin_city']) ? $save['origin_city'] : '',
                'origin_state' => !empty($save['origin_state']) ? $save['origin_state'] : '',
                'destination_city' => !empty($save['destination_city']) ? $save['destination_city'] : '',
                'destination_state' => !empty($save['destination_state']) ? $save['destination_state'] : '',
                'pickup_pincode' => !empty($save['pickup_pincode']) ? $save['pickup_pincode'] : '',
                'weight' => ((strtoupper($save['shipment_status'])=='CANCELLED') && $total < 0 )? -1*$weight:$weight,
                'courier_fees' => $freight_charges + $rto_freight_charges + $extra_weight_charges + $rto_extra_weight_charges,
                'cod_fees' => $cod_charges,
                'igst' => $igst,
                'sgst' => $sgst,
                'cgst' => $cgst,
                'total' => $total,
                'order_type' => $save['order_type'],
                'gstno' => !empty($save['gstno']) ? $save['gstno'] : '',
                'cmp_state' => !empty($save['cmp_state']) ? $save['cmp_state'] : '',
                'forward_charges' =>  $freight_charges + $extra_weight_charges,
                'collectable_amount' => !empty($save['collectable_amount']) ? $save['collectable_amount'] : '',
                'shipment_created' => !empty($save['shipment_created']) ? $save['shipment_created'] : '',
                'rto_charge' => $rto_freight_charges + $rto_extra_weight_charges,
                'pickup_date' => !empty($save['pickup_date']) ? $save['pickup_date'] : '',
                'rto_mark_date' => !empty($save['rto_date']) ? $save['rto_date'] : ''
            );
            $this->rows[] = $r;
        }
        if ($save['order_type'] == 'cargo') {
            $freight_charges = !empty($save['freight_charges']) ? round($save['freight_charges'] / 1.18, 2) : '0';
            $cod_charges = !empty($save['cod_charges']) ? round($save['cod_charges'] / 1.18, 2) : '0';
            $rto_freight_charges = !empty($save['rto_freight_charges']) ? round($save['rto_freight_charges'] / 1.18, 2) : '0';
            $extra_weight_charges = !empty($save['extra_weight_charges']) ? round($save['extra_weight_charges'] / 1.18, 2) : '0';
            $rto_extra_weight_charges = !empty($save['rto_extra_weight_charges']) ? round($save['rto_extra_weight_charges'] / 1.18, 2) : '0';

            $fees_total = $freight_charges + $cod_charges + $rto_freight_charges + $extra_weight_charges + $rto_extra_weight_charges;

            $gst_date = $this->calculate_state_wise($fees_total, $save['gstno'], $save['cmp_state'], $save['origin_state']);
            $igst = !empty($gst_date['igst']) ? $gst_date['igst'] : '0';
            $sgst = !empty($gst_date['sgst']) ? $gst_date['sgst'] : '0';
            $cgst = !empty($gst_date['cgst']) ? $gst_date['cgst'] : '0';
            $total = round($fees_total + $cgst + $sgst + $igst, 2);
            // $is_extra_weight = false;
            $inv_charge_weight='';
            $weight = round($save['weight'] / 1000, 1);
            if(($extra_weight_charges > 0 && $freight_charges == 0) || $extra_weight_charges < 0 && $freight_charges == 0)
            {
                // $is_extra_weight = true;
                $inv_charge_weight = $save['courier_billed_weight'] - $save['calculated_weight'];    
                $weight = round($inv_charge_weight / 1000, 1);
            }


            $rsa = array(
                'bill_type' => !empty($save['bill_type']) ? $save['bill_type'] : '',
                'carrier' => !empty($save['carrier']) ? $save['carrier'] : '',
                'awb_number' => !empty($save['awb_number']) ? $save['awb_number'] : '',
                'shipment_status' => !empty($save['shipment_status']) ? ucwords($save['shipment_status']) : '',
                'company_name' => $this->company->company_name,
                'shipment_id' => !empty($save['shipment_id']) ? $save['shipment_id'] : '',
                'order_id' => !empty($save['order_id']) ? $save['order_id'] : '',
                'payment_type' => !empty($save['payment_type']) ? strtoupper($save['payment_type']) : '',
                'pincode' => !empty($save['pincode']) ? $save['pincode'] : '',
                'city' => !empty($save['city']) ? $save['city'] : '',
                'inv_zone' => !empty($save['zone']) ? $save['zone'] : '',
                'origin_city' => !empty($save['origin_city']) ? $save['origin_city'] : '',
                'origin_state' => !empty($save['origin_state']) ? $save['origin_state'] : '',
                'destination_city' => !empty($save['destination_city']) ? $save['destination_city'] : '',
                'destination_state' => !empty($save['destination_state']) ? $save['destination_state'] : '',
                'pickup_pincode' => !empty($save['pickup_pincode']) ? $save['pickup_pincode'] : '',
                'weight' => ((strtoupper($save['shipment_status'])=='CANCELLED') && $total < 0 )? -1*$weight:$weight,
                'courier_fees' => $freight_charges + $rto_freight_charges + $extra_weight_charges + $rto_extra_weight_charges,
                'cod_fees' => $cod_charges,
                'igst_cargo' => $igst,
                'sgst_cargo' => $sgst,
                'cgst_cargo' => $cgst,
                'total_cargo' => $total,
                'order_type' => $save['order_type'],
                'gstno' => !empty($save['gstno']) ? $save['gstno'] : '',
                'cmp_state' => !empty($save['cmp_state']) ? $save['cmp_state'] : '',
                'forward_charges' =>  $freight_charges + $extra_weight_charges,
                'collectable_amount' => !empty($save['collectable_amount']) ? $save['collectable_amount'] : '',
                'shipment_created' => !empty($save['shipment_created']) ? $save['shipment_created'] : '',
                'rto_charge' => $rto_freight_charges + $rto_extra_weight_charges,
                'pickup_date' => !empty($save['pickup_date']) ? $save['pickup_date'] : '',
                'rto_mark_date' => !empty($save['rto_date']) ? $save['rto_date'] : ''
            );
            $this->rows[] = $rsa;
        }
    }


    private function createInvoicePDFForPerticular($invoice_id, $save_to_db = false)
    {

        if (!$invoice_id)
            return false;

        $invoice = $this->getByID($invoice_id);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'margin_left' => 10,
            'margin_top' => 10,
            'margin_right' => 10,
            'margin_bottom' => 10,
            'tempDir' => './temp',
        ]);

        $invoice_data = array(
            'invoice' => $invoice,
            'company' => $this->company,
            'user' => $this->user_details,
            'state_code' => $this->state_code,
            'place_of_supply' => $this->place_of_supply,
        );

        $pdf_content = $this->CI->load->view('invoice/invoice', $invoice_data, true);

        $mpdf->WriteHTML($pdf_content);

        $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';
        //$mpdf->Output();
        $mpdf->Output('assets/invoice/' . $file_name, 'F');

        if ($save_to_db) {
            $update = array(
                'pdf_file' => $file_name,
            );
            $this->update($invoice_id, $update);
        }

        return $file_name;
    }



    public function create_pdf_invoice($invoice_id)
    {


        $this->createInvoicePDFForPerticular($invoice_id, true);
    }
    
    function calculate_state_wise($fees_total = false, $gstno = false, $cmp_state = false, $wherehouse_state = false)
    {
        $data = array();
        $extraState = $this->CI->config->item('extraState');

        if (in_array($wherehouse_state, $extraState)) {
            // $data['igst'] = round((($fees_total * 18) / 100), 2);
            $wherehouse_state = "Maharashtra";
        }

        if (!empty($gstno)) {

            $gst_state_code = substr($gstno, 0, 2);

            $gst_state = array_key_exists($gst_state_code, $this->state_codes) ? $this->state_codes[$gst_state_code] : '';

            if (strtolower($cmp_state) == strtolower($wherehouse_state) && strtolower($gst_state) == strtolower($wherehouse_state)) {
                $data['sgst'] = round((($fees_total * 9) / 100), 2);
                $data['cgst'] = round((($fees_total * 9) / 100), 2);
            } else {
                $data['igst'] = round((($fees_total * 18) / 100), 2);
            }
        } else {
            $data['sgst'] = round((($fees_total * 9) / 100), 2);
            $data['cgst'] = round((($fees_total * 9) / 100), 2);
        }

        return $data;
    }

    //  get state by pincode

    // function getStateByPincode($pincode = false)
    // {

    //     $this->CI->load->config('pincodes');
    //     $pincode_states = $this->CI->config->item('pincode_states');
    //     $pincode_three_states = $this->CI->config->item('three_digit_pincodes');
    //     $origin_two_digit = substr($pincode, 0, 2);
    //     $origin_three_digit = substr($pincode, 0, 3);

    //     $state = '';
    //     if (array_key_exists($origin_three_digit, $pincode_three_states)) {
    //         $state = $pincode_three_states[$origin_three_digit];
    //     } else if (array_key_exists($origin_two_digit, $pincode_states)) {
    //         $state = $pincode_states[$origin_two_digit];
    //     }

    //     return $state;
    // }

    // for testing only
    
    function generateInvoiceForUser_test($starts_date,$ends_date)
    {
        $user_id = $this->user_id;      
        if (!$user_id)
            return false;
        $filter = array(
            'start_date' => $starts_date,
            'end_date' => $ends_date,
        );

      //  pr($filter,1);
        //check if user invoice exists for this month

        $exists = $this->checkUserInvoiceExists($this->user_id, $this->month, $filter);
        if (!empty($exists))
            return false;

        //echo "ddd"; die;
        $exists = $this->checkUserCreditNoteExists($this->user_id, $this->month, $filter);
        if (!empty($exists))
            return false;

        //echo "ddd"; die;
        $this->addForwardtoCSV_test($user_id,$starts_date,$ends_date);
        if (empty($this->rows))
            return false;
        foreach ($this->rows as $key => $rows) {
            if (strtolower($this->rows[$key]['origin_state']) == strtolower($rows['origin_state'])) {
                $this->states[strtolower($rows['origin_state'])][] = $rows;
            }
        }

       // pr($this->states,1);
        /// statrt foreach
        foreach ($this->states as $s_key => $states) {
            $this->generateCSV($states);
            $invoice_total = array_sum(array_column($states, 'total'));
            $invoice_total_cargo = array_sum(array_column($states, 'total_cargo'));
            if (!empty($invoice_total)) {
                if ($invoice_total < 0) {
                    $this->generateCreditNote($states);
                } elseif ($invoice_total > 0) {
                    $this->generateGSTInvoice($states);
                }
            }
            if (!empty($invoice_total_cargo)) {

                if ($invoice_total_cargo < 0) {
                    $this->generateCreditNote_cargo($states);
                } elseif ($invoice_total_cargo > 0) {
                    $this->generateGSTInvoice_cargo($states);
                }
            }
        }
        //  end foreach 
    }


    private function addForwardtoCSV_test($user_id,$starts_date,$ends_date)
    {
        $user_id = $this->user_id;
       // $starts_date = strtotime($starts_date);
        //$ends_date = strtotime($ends_date);
        // $filter = array(
        //     'start_date' => strtotime('2022-03-04'),
        //     'end_date' => strtotime('2022-04-04'),
        // );
        $filter = array(
            'start_date' => $starts_date,
            'end_date' => $ends_date,
        );
        //pr($filter,1);
        $query = $this->getInvoiceTXNs($user_id, $filter);
        $this->CI->load->library('export_db');


        $export = new Export_db();
        $export->query($query);
        while ($shipment = $export->next()) {

            if ($shipment->order_type =='cargo' || $shipment->order_type =='ecom') {

                $shipment->package_weight = (!empty($shipment->package_weight)) ? $shipment->package_weight : '500';
               
                if($shipment->inv_zone == 'z1')
                $zone_name = ucwords("Within City");
                elseif($shipment->inv_zone == 'z2')
                $zone_name = ucwords("Within State");
                elseif($shipment->inv_zone == 'z3')
                $zone_name = ucwords("Regional");
                elseif($shipment->inv_zone == 'z4')
                $zone_name = ucwords("Metro to Metro");
                elseif($shipment->inv_zone == 'z5')
                $zone_name = ucwords("NE, J&K, KL, AN");
                else
                $zone_name = ucwords("Rest Of India");
               
               
                $s_cargo = array(
                    'bill_type' => (strtolower($shipment->order_payment_type) == 'reverse') ? 'Reverse' : 'Forward',
                    'origin_state' => isset($shipment->billing_state) ? $shipment->billing_state : $shipment->state,
                    'origin_city' => $shipment->city,
                    'pickup_pincode' => $shipment->zip,
                    'seller_company_name' => $shipment->company_name,
                    'pickup_date' => ($shipment->pickup_date != 0) ? date("Y-m-d", $shipment->pickup_date) : '',
                    'rto_date' => ($shipment->rto_date != 0) ? date("Y-m-d", $shipment->rto_date) : '',
                    'awb_number' => $shipment->awb_number,
                    'shipment_id' => $shipment->shipment_id,
                    'payment_type' => $shipment->order_payment_type,
                    'pincode' => $shipment->shipping_zip,
                    'destination_state' => $shipment->destination_state,
                    'destination_city' => $shipment->destination_city,
                    'carrier' => $shipment->courier_name,
                    'zone' => $shipment->inv_zone,
                    'zone_name' => $zone_name,
                    'calculated_weight'=>$shipment->calculated_weight,                    
                    'weight' => ($shipment->charged_weight > $shipment->package_weight) ? $shipment->charged_weight : $shipment->package_weight,
                    'courier_billed_weight'=> $shipment->courier_billed_weight,
                    'extra_weight' => 0,
                    'collectable_amount' => $shipment->collectable_amount,
                    'base_rate' => $shipment->base_rate,
                    'additional_rate' => 0,
                    'freight_charges' => $shipment->freight_charges,
                    'rto_freight_charges' => $shipment->rto_freight_charges,
                    'fuel_surcharge_amount' => 0,
                    'rto_discount_percentage' => 0,
                    'cod_charges' => $shipment->cod_charges,
                    'pickup_charges' => 0,
                    'rov_charges' => 0,
                    'extra_charge' => 0,
                    'net_charges' => 0,
                    'extra_weight_charges' => $shipment->extra_weight_charges,
                    'rto_extra_weight_charges' => $shipment->rto_extra_weight_charges,
                    'gstno' => $shipment->gstno,
                    'order_type' => $shipment->order_type,
                    'cmp_state' => $shipment->cmp_state, 
                    'shipment_status' => $shipment->ship_status, 
                );
                //pr($s_cargo,1);
                $this->put_csv_row($s_cargo);
            }
           
        }
    }
}