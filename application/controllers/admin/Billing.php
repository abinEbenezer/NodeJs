<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Billing extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->userHasAccess('billing');
        $this->load->library('admin/fba_user_lib');
    }

    function index()
    {
        self::v();
    }

    function file_check()
    {
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (isset($_FILES['importFile']['name']) && $_FILES['importFile']['name'] != "") {
            $mime = get_mime_by_extension($_FILES['importFile']['name']);
            $fileAr = explode('.', $_FILES['importFile']['name']);
            $ext = end($fileAr);
            if (($ext == 'csv') && in_array($mime, $allowed_mime_types)) {
                return true;
            } else {
                $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');
                return false;
            }
        } else {
            $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');
            return false;
        }
    }

    function v($page = 'recharge_logs', $page_no = 1)
    {
        $inner_content = '';

        switch ($page) {

            case 'recharge_logs':
                $inner_content = $this->recharge_logs($page_no);
                break;
            case 'shipping_charges':
                $inner_content = $this->shipping_charges($page_no);
                break;
            case 'weight_reconciliation':
                $inner_content = $this->weight_reconciliation($page_no);
                break;
            case 'invoice':
                $inner_content = $this->invoice($page_no);
                break;
            case 'credit_notes':
                $inner_content = $this->credit_notes($page_no);
                break;
            case 'upload_awb_billing':
                $inner_content = $this->uploadAwbBilling();
                break;
            case 'wallet_adjustments':
                if ($page_no == '1')
                    $page_no = false;
                $inner_content = $this->adjust_wallet($page_no);
                break;
            case 'price_calculator':
                $inner_content = $this->price_calculator();
                break;
            case 'consolidated_wallet':
                $inner_content = $this->consolidated_wallet();
                break;
            case 'freight_reversal':
                $inner_content = $this->freight_reversal();
                break;
            case 'security_deposit_log':
                $inner_content = $this->security_deposit_log($page_no);
                break;
            case 'security_wallet':
                if ($page_no == '1')
                    $page_no = false;
                $inner_content = $this->security_wallet($page_no);
                break;
            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('billing/view');
    }


    private function freight_reversal()
    {
        $this->load->library('admin/billing_lib');
        if (!$this->billing_lib->freightReversalUpload()) {
            $this->data['error'] = $this->billing_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'File uploaded successfully');
            redirect('admin/billing/v/freight_reversal', true);
        }

        return $this->load->view('admin/billing/pages/freight_reversal', $this->data, true);
    }



    function consolidated_wallet()
    {

        $this->load->library('admin/user_lib');
        $seller_details = $this->fba_user_lib->getUserList();

        $this->load->library('admin/wallet_lib');


        $filter = array(
            'start_date' => date('Y-m-d', strtotime("01 OCT 2019 midnight")),
            'end_date' => date('Y-m-d', strtotime("tomorrow midnight") - 1),
        );

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'start_date',
                'label' => 'Date',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'end_date',
                'label' => 'Date',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'seller_id',
                'label' => 'Seller ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'report_type',
                'label' => 'Report Type',
                'rules' => 'trim|required'
            ),

        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            switch ($this->input->post('report_type')) {
                case 'consolidated':
                    $this->downloadConsolidatedReport();
                    break;
                case 'detailed':
                    $this->downloadDetailedWalletReport();
                    break;
            }
        } else {
            $this->data['error'] = validation_errors();
        }


        $this->data['users'] = $seller_details;
        $this->data['filter'] = $filter;


        return $this->load->view('admin/billing/pages/consolidated_wallet', $this->data, true);
    }

    private function downloadDetailedWalletReport()
    {
        $start_date  = strtotime($this->input->post('start_date') . ' 00:00:00');
        $end_date  = strtotime($this->input->post('end_date') . ' 23:59:59');
        $seller_id  = $this->input->post('end_date');
        $apply_filter = array(
            'start_date' => strtotime($this->input->post('start_date') . ' 00:00:00'),
            'end_date' => strtotime($this->input->post('end_date') . ' 23:59:59'),
            'seller_id' => $this->input->post('seller_id'),
        );

        $query = $this->wallet_lib->exportDetailedWalletReport($apply_filter);
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);
        $filename = 'consolidated_wallet_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Date", "Seller ID", "Seller Name", "Seller Company", "Amount", "Balance After", "Type", "Notes", "Shipping Id", "Awb Number", "TXN Type", "TXN Sub Type");
        fputcsv($file, $header);
        while ($record = $export->next()) {

            $row = array(
                date('Y-m-d H:i:s', $record->created),
                $record->user_id,
                ucwords($record->fname . ' ' . $record->lname),
                ucwords($record->company_name),
                round($record->amount, 2),
                round($record->balance_after, 2),
                $record->type,
                $record->notes,
                $record->shipment_id,
                $record->awb_number,
                ucwords($record->txn_for),
                ucwords($record->txn_ref),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    private function downloadConsolidatedReport()
    {
        $start_date  = strtotime($this->input->post('start_date') . ' 00:00:00');
        $end_date  = strtotime($this->input->post('end_date') . ' 23:59:59');
        $seller_id  = $this->input->post('end_date');
        $apply_filter = array(
            'start_date' => strtotime($this->input->post('start_date') . ' 00:00:00'),
            'end_date' => strtotime($this->input->post('end_date') . ' 23:59:59'),
            'seller_id' => $this->input->post('seller_id'),
        );

        $query = $this->wallet_lib->consolidated_wallet($apply_filter);
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);
        $filename = 'consolidated_wallet_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller ID", "Seller Name", "Seller Company", "Total Credits", "Total Debits", "Wallet Balance");
        fputcsv($file, $header);
        while ($record = $export->next()) {
            $row = array(
                $record->user_id,
                ucwords($record->user_fname . ' ' . $record->user_lname),
                ucwords($record->company_name),
                round($record->credit_amount),
                round($record->debit_amount),
                round($record->wallet_balance),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function uploadAwbBilling()
    {
        $this->load->library('admin/billing_lib');

        if (!$this->billing_lib->importCourierBilling()) {
            $this->data['error'] = $this->billing_lib->get_error();
        } else {
            $this->data['success'] = 'Records has been updated';
        }

        return $this->load->view('admin/billing/pages/upload_weight_upload', $this->data, true);
    }

    function adjust_wallet($user_id = false)
    {
        if ($user_id) {
            return $this->adjust_wallet_for_user($user_id);
        } else {
            //list all users

            $this->load->library('admin/user_lib');
            $users = $this->fba_user_lib->getUserList();
            $this->data['users'] = $users;

            return $this->load->view('admin/billing/pages/adjust_wallet', $this->data, true);
        }
    }

    function adjust_wallet_for_user($user_id = false)
    {
        $this->load->library('admin/billing_lib');

        $this->load->library('admin/user_lib');
        $user = $this->fba_user_lib->getByID($user_id);

        if (empty($user) || $user->parent_id != '0') {
            $this->session->set_flashdata('error', 'Wallet Adjustment not available for this user');
            redirect(base_url('admin/billing/v/wallet_adjustments'), true);
        }

        $this->data['user'] = $user;


        if (!$this->billing_lib->adjustWalletForm($user_id)) {
            $this->data['error'] = $this->billing_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Wallet Adjustment Done');
            redirect(current_url(), true);
        }

        return $this->load->view('admin/billing/pages/adjust_wallet_user', $this->data, true);
    }

    function invoice($page = 1)
    {

        $this->load->library('admin/invoice_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }

        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        if (!empty($filter['fil_state_code'])) {
            $apply_filters['fil_state_code'] = $filter['fil_state_code'];
        }

        $total_row = $this->invoice_lib->countInvoice($apply_filters);
        $config = array(
            'base_url' => base_url('admin/billing/v/invoice'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $invoices = $this->invoice_lib->fetchInvocie($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        // $seller_details = $this->fba_user_lib->getUserList();
        // $this->data['users'] = $seller_details;


        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }
        $this->data['seller_name'] = $selleid;
        $this->data['invoices'] = $invoices;
        $this->data['filter'] = $filter;
        $this->data['gst_state_codes'] = $this->config->item('gst_state_codes');


        $invoices_months = $this->invoice_lib->fetchInvoiceMonthrouped();
        $this->data['months'] = $invoices_months;

        return $this->load->view('admin/billing/pages/invoices', $this->data, true);
    }


    function exportInvoice()
    {
        $this->load->library('admin/invoice_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        if (!empty($filter['fil_state_code'])) {
            $apply_filters['fil_state_code'] = $filter['fil_state_code'];
        }

        $invoices = $this->invoice_lib->fetchInvocie(15000, 0, $apply_filters);
       
        $filename = 'Invoices.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Invoice ID", "Invoice Date", "Seller Id", "Seller First Name", "Seller Last Name", "Seller Company", "Seller Email", "Seller Address", "GST No", "State","Billing State", "Shipping Charges", "IGST", "CGST", "SGST", "Invoice Amount", "Month", "Month Period", "Description", "HSN CODE", "GST Percentage", "CSV", "PDF");
        fputcsv($file, $header);
       //  pr($invoices,1);
        foreach ($invoices as $invoice)
        {
            $extraState = array('Manipur', 'Nagaland', 'Andaman & Nicobar', 'Ladakh', 'Lakshadweep');
            if (in_array(ucwords($invoice->state), $extraState)) {
                $Xb_gst_dateils_state = 'Maharashtra';
            }else{
              $Xb_gst_dateils_state = $invoice->state;
            }

            if (!empty($invoice->invoice_no)) {
                $invoice_no = $invoice->invoice_no;
            } else {
                if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) {
                    if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'no') {
                        $invoice_no = 'BLS/M/WF/' . $invoice->id;
                    } else if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'yes') {
                        $invoice_no = 'BLS/M/WR/' . $invoice->id;
                    } else {
                        $invoice_no = 'BLS/MH/WE/' . $invoice->id;
                    }
                } else {
                    $invoice_no = 'BLS/MH/WE/' . $invoice->id;
                }
            }
            

            if($invoice->order_data=='ecom')
            {
                $shiping_charges="Shipping Charges";
            }
            else
            {
                $shiping_charges="Transportation Charges";
            }

            $row = array(
                $invoice_no,
                date('d-M-Y', $invoice->created),
                $invoice->sellerid,
                ucwords($invoice->firstname),
                ucwords($invoice->lastname),
                ucwords($invoice->company_name),
                $invoice->user_email,
                ucwords($invoice->cmp_address . ' ' . $invoice->cmp_city),
                ucwords($invoice->cmp_gstno),
                ucwords($invoice->cmp_state),
                ucwords($Xb_gst_dateils_state),
                round($invoice->pre_gst, 2),
                round($invoice->igst, 2),
                round($invoice->cgst, 2),
                round($invoice->sgst, 2),
                round($invoice->total_amount, 2),
                strtoupper($invoice->month),
                ($invoice->first_day_month == '0' && $invoice->last_day_month == '0') ? '' : date('d', $invoice->first_day_month) . ' To ' . date('d M Y', $invoice->last_day_month),
                $shiping_charges,
                '996812',
                '18',
                $this->config->item("s3_base_url") . 'assets/invoices/invoice/' . $invoice->csv_file,
                $this->config->item("s3_base_url") . 'assets/invoices/invoice/' . $invoice->pdf_file,

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }



    function exportCreditNotes()
    {
        $this->load->library('admin/invoice_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        if (!empty($filter['fil_state_code'])) {
            $apply_filters['fil_state_code'] = $filter['fil_state_code'];
        }


        $invoices = $this->invoice_lib->fetchCreditNotes(15000, 0, $apply_filters);
        // pr($invoices);die;
        $filename = 'CreditNotes.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Credit Note ID", "CN Date", "Seller Id", "Seller First Name", "Seller Last Name", "Seller Company", "Seller Email", "Seller Address", "GST No", "State", "Shipping Charges", "IGST", "CGST", "SGST", "CN Amount", "Month", "Month Period", "Description", "HSN CODE", "GST Percentage", "CSV", "PDF");
        fputcsv($file, $header);
        foreach ($invoices as $invoice) {

            // if ($invoice->order_type == 'ecom') {
            //     $invoice_no = 'BLS/MH/WE/CN/';
            //     $shiping_charge = "Shipping Charges";
            // } else if ($invoice->order_type == 'cargo') {
            //     $invoice_no = 'BLS/MH/WC/CN/';
            //     $shiping_charge = "Transportation Charges";
            // } else {
            //     $invoice_no = 'BLS/MH/WE/CN/';
            //     $shiping_charge = "Shipping Charges";
            // }

            
               // $invoice_no ='BLS/MH/WF/CN/';
                // $shiping_charge="Shipping Charges";

                // ecom and invoice value is greater than or equal to 980
            if($invoice->id >= 980 && $invoice->order_type =='ecom')
            {
                $shiping_charge="Shipping Charges";
            }
            // ecom and invoice value is lessthan to 980
            else if($invoice->id < 980 && $invoice->order_type =="ecom")
            {
                $shiping_charge="Shipping Charges";
            }
            // cargo and invoice value is greater than or equal to 980
            else if($invoice->id >= 980 && $invoice->order_type =='cargo')
            {
                $shiping_charge="Transportation Charges";
            }
            // cargo and invoice value is lessthan to 980
            else if($invoice->id < 980 && $invoice->order_type =='cargo')
            {
                $shiping_charge="Transportation Charges";
            }
            else
            {
                $shiping_charge="Shipping Charges";
            }

            if (!empty($invoice->invoice_credit_no)) {
                $invoice_no = $invoice->invoice_credit_no;
            } else {

                if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) {
                    if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'no') {

                        $invoice_no = 'BB/M/FCN/'.$invoice->id;
                    } else if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'yes') {
                        $invoice_no = 'BB/M/RCN/'.$invoice->id;
                    } else {
                        $invoice_no = 'BB/MH/WCN/'.$invoice->id;
                    }
                } else {
                    $invoice_no = 'BB/MH/WCN/'.$invoice->id;
                }
            }
    

            $row = array(
                $invoice_no,
                date('d-M-Y', $invoice->created),
                $invoice->sellerid,
                ucwords($invoice->firstname),
                ucwords($invoice->lastname),
                ucwords($invoice->company_name),
                $invoice->user_email,
                ucwords($invoice->cmp_address . ' ' . $invoice->cmp_city),
                ucwords($invoice->cmp_gstno),
                ucwords($invoice->cmp_state),
                round($invoice->pre_gst, 2),
                round($invoice->igst, 2),
                round($invoice->cgst, 2),
                round($invoice->sgst, 2),
                round($invoice->total_amount, 2),
                strtoupper($invoice->month),
                ($invoice->first_day_month == '0' && $invoice->last_day_month == '0') ? '' : date('d', $invoice->first_day_month) . ' To ' . date('d M Y', $invoice->last_day_month),
                $shiping_charge,
                '996812',
                '18',
                $this->config->item("s3_base_url") . 'assets/invoices/cn/' . $invoice->csv_file,
                $this->config->item("s3_base_url") . 'assets/invoices/cn/' . $invoice->pdf_file,

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function credit_notes($page = 1)
    {

        $this->load->library('admin/invoice_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        if (!empty($filter['fil_state_code'])) {
            $apply_filters['fil_state_code'] = $filter['fil_state_code'];
        }


        $total_row = $this->invoice_lib->countCreditNotes($apply_filters);
        $config = array(
            'base_url' => base_url('admin/billing/v/credit_notes'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $invoices = $this->invoice_lib->fetchCreditNotes($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }
        $this->data['seller_name'] = $selleid;
        $this->data['invoices'] = $invoices;
        $this->data['filter'] = $filter;
        $this->data['gst_state_codes'] = $this->config->item('gst_state_codes');

        $invoices_months = $this->invoice_lib->fetchCreditNotesMonthrouped();
        $this->data['months'] = $invoices_months;

        return $this->load->view('admin/billing/pages/credit_notes', $this->data, true);
    }


    function weight_reconciliation()
    {
        $this->load->library('admin/billing_lib');
        if (!$shipments = $this->billing_lib->importWeightFile()) {
            $this->data['error'] = $this->billing_lib->get_error();
        }

        if (!empty($shipments)) {
            $this->data['shipments'] = $shipments;
        }
        return $this->load->view('admin/billing/pages/weight_reconciliation', $this->data, true);
    }

    function apply_weight()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_ids[]',
                'label' => 'Shipments ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'uploaded_weight[]',
                'label' => 'Uploaded Weight',
                'rules' => 'trim|required|numeric'
            ),
        );



        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/billing/v/weight_reconciliation', true);
        }

        $shipping_ids = $this->input->post('shipping_ids');
        $weights = $this->input->post('uploaded_weight');

        $this->load->library('admin/shipping_lib');
        foreach ($shipping_ids as $shipping_id) {
            $this->shipping_lib->applyAWBWeight($shipping_id, $weights[$shipping_id]);
        }

        $this->session->set_flashdata('success', 'Records has been updated');
        redirect('admin/billing/v/weight_reconciliation', true);
    }

    function recharge_logs($page = 1)
    {
        $this->load->library('admin/wallet_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        if ($filter == null) {
            $filter['txn_for'] = "recharge";
        } else {
            $filter = $this->input->get('filter');
        }
        $apply_filters = array();
        if (!empty($filter['txn_for'])) {
            $apply_filters['txn_for'] = $filter['txn_for'];
        }

        if (!empty($filter['shipment_id'])) {
            $apply_filters['shipment_id'] = $filter['shipment_id'];
        }

        $apply_filters['start_date'] = strtotime("-6 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['users'])) {
            $apply_filters['users'] = $filter['users'];
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        $total_row = $this->wallet_lib->countByUserID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/billing/v/recharge_logs'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $history = $this->wallet_lib->fetchByUserID($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }
        $this->data['seller_name'] = $selleid;
        $this->data['history'] = $history;
        $this->data['filter'] = $filter;
        return $this->load->view('admin/billing/pages/recharge_logs', $this->data, true);
    }

    function recharge_logsexportCSV()
    {
        $this->load->library('admin/wallet_lib');
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['txn_for'])) {
            $apply_filters['txn_for'] = $filter['txn_for'];
        }

        if (!empty($filter['shipment_id'])) {
            $apply_filters['shipment_id'] = $filter['shipment_id'];
        }

        $apply_filters['start_date'] = strtotime("-6 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['users'])) {
            $apply_filters['users'] = $filter['users'];
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        $this->data['filter'] = $filter;
        $history = $this->wallet_lib->fetchByUserID(80000, 0, $apply_filters);
        // pr($history);die;
        $filename = 'recharge_logs_sheet_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Date","Time","Seller id", "Seller Name", "User Type", "Company Name", "Transation ID", "TXN Type", "Credit", "Debit", "Description");
        fputcsv($file, $header);
        foreach ($history as $his) {
            $txn_for = '';
            switch ($his->txn_for) {
                case 'shipment':
                    $txn_for =  'Shipping';
                    break;
                case 'credits':
                    $txn_for =  'Credit Note';
                    break;
                case 'cod':
                    $txn_for =  'COD Adjustments';
                    break;
                case 'neft':
                    $txn_for =  'Recharge - NEFT';
                    break;
                case 'recharge':
                    $txn_for =  'Recharge - Razorpay';
                    break;
                case 'rechargepayu':
                    $txn_for = 'Recharge - Payu';
                    break;
                default:
                    $txn_for =  '-';
            };
            if ($his->is_franchise == 'no') {
                $user_type = "Ecom";
            } elseif ($his->is_franchise == 'yes' && $his->is_rsc == 'no') {
                $user_type = "Franchise";
            } elseif ($his->is_franchise == 'yes' && $his->is_rsc == 'yes') {
                $user_type = "Rsc";
            }
            $row = array(
                date('Y-m-d', $his->created),
                date('h:i:s a', $his->created),
                $his->user_id,
                ucwords($his->fname . ' ' . $his->lname),
                ucwords($user_type),
                $his->company_name,
                $his->id,
                ucwords($txn_for),
                $his->type == 'credit' ? round($his->amount, 2) : '0.00',
                $his->type == 'debit' ? round($his->amount, 2) : '0.00',
                $his->notes,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function shipping_charges($page = 1)
    {
        $this->load->library('admin/shipping_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        $apply_filters['start_date'] = strtotime("today midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['users'])) {
            $apply_filters['users'] = $filter['users'];
        }
       
        $total_row = $this->shipping_lib->countByUserID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/billing/v/shipping_charges'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $history = $this->shipping_lib->getByUserID($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }
        $this->data['seller_name'] = $selleid;
        $this->data['history'] = $history;
        $this->data['filter'] = $filter;
        return $this->load->view('admin/billing/pages/shipping_charges', $this->data, true);
    }

    function shippingChargesExport()
    {
        $this->load->library('admin/shipping_lib');

        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        $apply_filters['start_date'] = strtotime("today midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['users'])) {
            $apply_filters['users'] = $filter['users'];
        }

        $history = $this->shipping_lib->exportShipments(150000000, 0, $apply_filters);
        $this->load->library('export_db');
        $export = new Export_db();
        $export->query($history);
        $filename = 'shipping_charges' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment Created", "Seller Id", "Company Name", "Courier", "AWB Number", "Status", "Freight Charges", "COD Charges", "ENTERED WGT(KG)", "APPLIED WGT(KG)", "EXTRA WGT CHARGES", "RTO Charges", "COD Charge Reversed", "RTO Extra Wgt Charges", "TOTAL CHARGES", "Courier Billed", "P/L");
        fputcsv($file, $header);
        while ($history = $export->next()) {
            $total = (($history->courier_fees > 0) ? round($history->courier_fees, 2) : '0') + (($history->cod_fees > 0) ? round($history->cod_fees, 2) : '0') + (($history->extra_weight_charges > 0) ? round($history->extra_weight_charges, 2) : '0') + (($history->rto_charges > 0) ? round($history->rto_charges, 2) : '0') + (($history->rto_extra_weight_charges > 0) ? round($history->rto_extra_weight_charges, 2) : '0') - (($history->cod_reverse_amount > 0) ? round($history->cod_reverse_amount, 2) : '0');

            if ($history->order_type == 'cargo')
                $history->package_weight = $history->calculated_weight;

            $row = array(
                date('Y-m-d', $history->shipping_created),
                $history->user_id,
                ucwords($history->company_name),
                ucwords($history->courier_name),
                $history->awb_number,
                strtoupper($history->ship_status),
                round($history->courier_fees, 2),
                round($history->cod_fees, 2),
                !empty($history->package_weight) ? round($history->package_weight / 1000, 3) : '0.5',
                ($history->charged_weight > $history->package_weight) ? round($history->charged_weight / 1000, 3) : '0',
                ($history->extra_weight_charges > 0) ? round($history->extra_weight_charges, 2) : '0',
                ($history->rto_charges > 0) ? round($history->rto_charges, 2) : '0',
                ($history->cod_reverse_amount > 0) ? '-' . round($history->cod_reverse_amount, 2) : '0',
                ($history->rto_extra_weight_charges > 0) ? round($history->rto_extra_weight_charges, 2) : '0',
                round($total, 2),
                round($history->courier_billed, 2),
                ($history->courier_billed > 0) ? round($total - $history->courier_billed, 2) : '0'
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function price_calculator()
    {
        $this->load->library('pricing_lib');
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->userAvailableCouriers();
        $this->load->library('admin/user_lib');
        $users = $this->fba_user_lib->getUserList();
        $this->data['users'] = $users;
        $this->data['couriers'] = $couriers;
        $this->data['pricing'] = $this->pricing_lib->getAllPlans();
        return $this->load->view('admin/billing/pages/price_calculator', $this->data, true);
    }

    function calculate_pricing()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'seller_id',
                'label' => 'Seller Name',
                'rules' => 'required'
            ),
            array(
                'field' => 'origin',
                'label' => 'Origin Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'destination',
                'label' => 'Destination Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|required|numeric|greater_than[0]'
            ),
            array(
                'field' => 'cod',
                'label' => 'COD',
                'rules' => 'trim|required|in_list[yes,no]'
            ),
        );
        if ($this->input->post('cod') == 'yes') {
            $config[] = array(
                'field' => 'cod_amount',
                'label' => 'COD Amount',
                'rules' => 'trim|required|numeric'
            );
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $this->load->library('user_lib');
            $user = $this->fba_user_lib->getByID($this->input->post('seller_id'));
            $origin = $this->input->post('origin');
            $destination = $this->input->post('destination');
            $weight = $this->input->post('weight') * 1000;
            $length = $this->input->post('length');
            $height = $this->input->post('height');
            $breadth = $this->input->post('breadth');

            $cod = $this->input->post('cod');
            if ($cod == 'yes') {
                $order_type = 'cod';
            } else {
                $order_type = 'prepaid';
            }
            $cod_amount = $this->input->post('cod_amount');
            $this->load->library('pricing_lib');
            $this->load->library('courier_lib');
            $user_couriers = $this->courier_lib->userAvailableCouriers($this->input->post('seller_id'));
            //check pin code serviceblity
            $this->load->library('pincode_lib');
            $couriers = $this->pincode_lib->getPincodeService($destination, $order_type);
            $return = array();
            if (!empty($couriers)) { //get courier price
                foreach ($couriers as $key => $courier) {
                    if (!array_key_exists($courier->id, $user_couriers)) {
                        unset($couriers[$key]);
                    } else {
                        $pricing = new Pricing_lib();
                        $pricing->setFranchisePlan($user->franchise_pricing_plan);
                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($origin);
                        $pricing->setDestination($destination);
                        $pricing->setType($order_type);
                        $pricing->setAmount($cod_amount);
                        $pricing->setWeight($weight);
                        $pricing->setLength($length);
                        $pricing->setBreadth($breadth);
                        $pricing->setHeight($height);
                        $price = $pricing->calculateCost();
                        $courier->courier_charges = round($price['courier_charges']);
                        $courier->cod_charges = round($price['cod_charges']);
                        $courier->total_price = round($price['total']);
                        $return[] = $courier;
                    }
                }
                $this->data['json'] = array('success' => $return);
            } else {
                $this->data['json'] = array('error' => 'Delivery pincode is not serviceable');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function exportInvoiceData()
    {
        $this->load->library('admin/invoice_lib');
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        if (!empty($filter['fil_state_code'])) {
            $apply_filters['fil_state_code'] = $filter['fil_state_code'];
        }



        $query = $this->invoice_lib->exportInvoiceDataReport($apply_filters);
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db('slave');
        $export->query($query);
        $filename = 'export_invoice_data_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller ID", 
        "Seller Name", 
        "Seller Company Name", 
        //"Invoice Month", 
        "Invoice period",
        "Invoice Number",
        "Billing State", 
        "Bill Type", 
        "Carrier", 
        "AWB Number", 
        "Shipment Status", 
        "Shipment ID", 
        "Zone", 
        "Zone Name",
        "Origin City", 
        "Origin State", 
       // "Destination City", 
        "Destination State", 
        "Pickup Pincode",
        "Shipment Date", 
        "Shipment Inscan Date",
        "Shipment RTO mark Date",
        "Order ID",
        //"Order Type",
        "Description",
        "Payment Type", 
        "Destination Pincode", 
        "City", 
        "Charged Weight", 
        "Freight Charges", 
        "Forward Charges",
        //"Payment status", 
        "COD Charges", 
        "COD Collectable Amount",
        "RTO Charges ", 
        "IGST", 
        "SGST", 
        "CGST", 
        "Grand Total");
        fputcsv($file, $header);
        $zone_name = '';
        while ($record = $export->next()) {

            if($record->invoice_zone == 'z1')
            $zone_name = ucwords("Within City");
            elseif($record->invoice_zone == 'z2')
            $zone_name = ucwords("Within State");
            elseif($record->invoice_zone == 'z3')
            $zone_name = ucwords("Regional");
            elseif($record->invoice_zone == 'z4')
            $zone_name = ucwords("Metro to Metro");
            elseif($record->invoice_zone == 'z5')
            $zone_name = ucwords("NE, J&K, KL, AN");
            else
            $zone_name = ucwords("Rest Of India");
            $extraState = array('Manipur', 'Nagaland', 'Andaman & Nicobar', 'Ladakh', 'Lakshadweep');
            if (in_array(ucwords($record->billing_state), $extraState)) {
                $Xb_gst_dateils_state = 'Maharashtra';
            }else{
              $Xb_gst_dateils_state = $record->billing_state;
            }
            if($record->order_type=='ecom')
            {
                $shiping_charges="Shipping Charges";
            }
            else
            {
                $shiping_charges="Transportation Charges";
            }

            if($record->order_type=='ecom')
            {
                $charged_weight=GetEcomChargedWeight($record->charged_weight);
            }
            else
            {
                $charged_weight=GetCargoChargedWeight($record->charged_weight); 
            }
            if($record->charged_weight < 0)
            {
                $charged_weight = $record->charged_weight;
            } 
           

            $row = array(
                $record->sellerid,
                ucwords($record->firstname . ' ' . $record->lastname),
                $record->seller_company_name,
               // $record->month,
               date('d', $record->first_day_month)." To ".date('d M Y', $record->last_day_month),
                ($record->invoice_no)?$record->invoice_no:$record->invoice_id,
                $Xb_gst_dateils_state,
                $record->bill_type,
                ucwords($record->courier),
                $record->awb_number,
                ucwords($record->shipment_status),
                $record->shipment_id,
                $record->invoice_zone,
                $zone_name,
                $record->origin_city,
                $record->origin_state,
           
                $record->destination_state,
                $record->pickup_pincode,
                ($record->shipment_created > 0) ? date("Y-m-d", $record->shipment_created) : '',
                ($record->pickup_date > 0) ? date("Y-m-d", $record->pickup_date) : '',
                ($record->rto_mark_date != 0) ? date("Y-m-d", $record->rto_mark_date) : '',
                $record->order_id,
                $shiping_charges,
                $record->payment_type,
                $record->pincode,
                $record->city,
                round($charged_weight, 2),
                round($record->freight_charges, 2),
                round($record->forward_charges, 2),
                round($record->cod_charges, 2),
                round($record->collectable_amount, 2),

                //$record->shipment_status == 'Rto' ? round($record->cod_charges, 2) : '0',
                $record->shipment_status == 'Rto' ? round($record->rto_charge, 2) : '0',
                round($record->igst, 2),
                round($record->sgst, 2),
                round($record->cgst, 2),
                round($record->total, 2),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportCreditNoteData()
    {
        $this->load->library('admin/invoice_lib');
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        $query = $this->invoice_lib->exportCreditNoteDataReport($apply_filters);
        //pr($query);die;


        $this->load->library('export_db');

        $export = new Export_db('slave');
        $export->query($query);
        $filename = 'export_credit_data_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller ID","Seller Name","Company Name", "Credit Note Period", "Credit Note Number","Billing State", "Bill Type", "Carrier", "AWB Number", "Shipment Status", "Shipment ID", "Zone", "Origin City", "Origin State", "Destination City", "Destination State", "Pickup Pincode","Shipment Date", "Shipment Inscan Date", "Shipment RTO mark Date", "Order ID","Description", "Payment Type", "Destination Pincode", "City", "Charged Weight", "Freight Charges","Forward Charges", "COD Charges","COD Collectable Amount","RTO Charges", "IGST", "SGST", "CGST", "Grand Total");
        fputcsv($file, $header);
        while ($record = $export->next()) {

            $extraState = array('Manipur', 'Nagaland', 'Andaman & Nicobar', 'Ladakh', 'Lakshadweep');
            if (in_array(ucwords($record->billing_state), $extraState)) {
                $Xb_gst_dateils_state = 'Maharashtra';
            }else{
              $Xb_gst_dateils_state = $record->billing_state;
            }
            if($record->order_type=='ecom')
            {
                $shiping_charges="Shipping Charges";
            }
            else
            {
                $shiping_charges="Transportation Charges";
            }

            if($record->order_type=='ecom')
            {
                $charged_weight=GetEcomChargedWeight($record->charged_weight);
            }
            else
            {
               $charged_weight=GetCargoChargedWeight($record->charged_weight);    
            }
            if($record->charged_weight < 0)
            {
                $charged_weight = $record->charged_weight;
            } 
            $row = array(
                $record->sellerid,
                ucwords($record->firstname . ' ' . $record->lastname),
                ucwords($record->company_name),
               
               // $record->month,
                date('d', $record->first_day_month)." To ".date('d M Y', $record->last_day_month),
                ($record->invoice_credit_no)?$record->invoice_credit_no:$record->invoice_id,
                $Xb_gst_dateils_state,
                $record->bill_type,
                ucwords($record->courier),
                $record->awb_number,
                ucwords($record->shipment_status),
                $record->shipment_id,
                $record->invoice_zone,
                $record->origin_city,
                $record->origin_state,
                $record->destination_city,
                $record->destination_state,
                $record->pickup_pincode,
                ($record->shipment_created > 0) ? date("Y-m-d", $record->shipment_created) : '',
                ($record->pickup_date > 0) ? date("Y-m-d", $record->pickup_date) : '',
                ($record->rto_mark_date != 0) ? date("Y-m-d", $record->rto_mark_date) : '',
                $record->order_id,
                $shiping_charges,
                $record->payment_type,
                $record->pincode,
                $record->city,
                $charged_weight,
                round($record->freight_charges, 2),
                round($record->forward_charges, 2),
                round($record->cod_charges, 2),
                round($record->collectable_amount, 2),
               // $record->shipment_status == 'Rto' ? round(($record->freight_charges/2), 2) : '0',
                $record->shipment_status == 'Rto' ? round($record->rto_charge, 2) : '0',
                round($record->igst, 2),
                round($record->sgst, 2),
                round($record->cgst, 2),
                round($record->total, 2),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function security_deposit_log($page = 1)
    {
        $this->load->library('admin/wallet_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        // if ($filter == null) {
        //     $filter['deposit_from'] = "all";
        // } else {
        //     $filter = $this->input->get('filter');
        // }
        $apply_filters = array();
        // if (!empty($filter['deposit_from'])) {
        //     $apply_filters['deposit_from'] = $filter['deposit_from'];
        // }

        $apply_filters['start_date'] = strtotime("-6 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        $total_row = $this->wallet_lib->countSecurityDepositUser($apply_filters);

        $config = array(
            'base_url' => base_url('admin/billing/v/security_deposit_log'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $history = $this->wallet_lib->fetchSecurityDepositUser($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
            }
        }

        $this->data['seller_name'] = $selleid;
        $this->data['history'] = $history;
        $this->data['filter'] = $filter;

        // $this->output->enable_profiler(TRUE);
        return $this->load->view('admin/billing/pages/security_deposit_log', $this->data, true);
    }


    function security_wallet($user_id = false)
    {
        if ($user_id) {
            return $this->security_wallet_for_user($user_id);
        } else {
            $data['title'] = 'Deposit Wallet';
            return $this->load->view('admin/billing/pages/deposit_wallet', $data, true);
        }
    }

    function security_wallet_for_user($user_id = false)
    {
        $this->load->library('admin/billing_lib');

        $this->load->library('admin/user_lib');
        $user = $this->fba_user_lib->getByID($user_id);

        if (empty($user) || $user->parent_id != '0') {
            $this->session->set_flashdata('error', 'Deposit Wallet not available for this user');
            redirect(base_url('admin/billing/v/deposit_wallet_user'), true);
        }

        $this->data['user'] = $user;

        if (!$user_id)
            return false;

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'txn_for',
                'label' => 'Adjustment For',
                'rules' => 'trim|required|in_list[recharge,neft]'
            ),
            array(
                'field' => 'txn_type',
                'label' => 'Adjustment Type',
                'rules' => 'trim|required|in_list[credit,debit]'
            ),
            array(
                'field' => 'ref_id',
                'label' => 'Reference No',
                'rules' => 'trim|required|alpha_numeric'
            ),
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|greater_than[0]'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {

            $amount = (int) $this->input->post('amount');
            if ($amount > 0) {

                $txn_for = $this->input->post('txn_for');
                $txn_type = $this->input->post('txn_type');

                $response_online;
                $response_neft;

                if ($txn_for == 'neft') {
                    $save = array(
                        'user_id' => $user_id,
                        'amount' => $amount,
                        'utr_number' => $this->input->post('ref_id'),
                        'status' => '1'
                    );

                    $this->load->library('revenue_guarantee_lib');
                    $response_neft = $this->revenue_guarantee_lib->saveNeftPayment($save);
                } else if ($txn_for == 'recharge') {

                    $save = array(
                        'user_id' => $user_id,
                        'amount' => $amount,
                        'gateway_payment_id' => $this->input->post('ref_id'),
                        'paid' => '1'
                    );

                    $this->load->library('revenue_guarantee_lib');

                    $response_online = $this->revenue_guarantee_lib->insert($save);
                }

                if (!empty($response_online)) {
                    if ($txn_type == 'credit') {
                        $notes = "Credit Applied for Security Deposit (Online) Ref#" . $response_online;
                    } else {
                        $notes = "Debit Applied for Security Deposit (Online) Ref#" . $response_online;
                    }

                    $ref_id = $response_online;
                } elseif (!empty($response_neft)) {
                    if ($txn_type == 'credit') {
                        $notes = "Credit Applied for Security Deposit Ref#" . $response_neft;
                    } else {
                        $notes = "Debit Applied for Security Deposit Ref#" . $response_neft;
                    }

                    $ref_id = $response_neft;
                }

                $this->load->library('admin/user_lib');

                $balance_before = $user->wallet_limit;

                $this->fba_user_lib->credit_debit_wallet_limit($user_id, $amount, $txn_type);

                $user = $this->fba_user_lib->getByID($user_id);

                $after_wallet = $user->wallet_limit;

                //save history to db
                $history = array(
                    'user_id' => $user_id,
                    'balance_before' => round($balance_before, 2),
                    'amount' => round($amount, 2),
                    'balance_after' => round($after_wallet, 2),
                    'type' =>  $txn_type,
                    'ref_id' => trim($ref_id),
                    'txn_for' => 'Security Deposit',
                    'txn_ref' => trim($this->input->post('ref_id')),
                    'notes' => $notes
                );

                $this->load->model('Wallet_limit_model');

                $history_id = $this->Wallet_limit_model->insert_history($history);

                $this->session->set_flashdata('success', 'Security Deposit Done');
                redirect(current_url(), true);
            }
            $this->data['error'] = validation_errors();
            return false;
        } else {
            $this->data['error'] = validation_errors();
        }
        return $this->load->view('admin/billing/pages/deposit_wallet_user', $this->data, true);
    }

    function bulk_wallet_adjustments()
    {
        $this->load->library('admin/billing_lib');
        if (!$this->billing_lib->wallet_adjustments_upload()) {
            $this->data['error'] = $this->billing_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'File uploaded successfully');
            redirect('admin/billing/v/wallet_adjustments', true);
        }

        return $this->load->view('admin/billing/pages/wallet_adjustments', $this->data, true);
    }


    function export_security_deposite_log(){
        $this->load->library('admin/wallet_lib');
    
        $filter = $this->input->get('filter');
        if ($filter == null) {
            $filter['deposit_from'] = "all";
        } else {
            $filter = $this->input->get('filter');
        }
        $apply_filters = array();
        

        $apply_filters['start_date'] = strtotime("-6 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }
           
            $security_deposite = $this->wallet_lib->fetchSecurityDepositUser(15000, 0, $apply_filters);
    
            $filename = 'Security_deposite_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Date","Seller ID","Seller Name", "Company Name","Txn Type" ,"Transaction Id","Credit","Debit","Closing Balance","Description");
            fputcsv($file, $header);
            foreach ($security_deposite as $his) {
                $row = array(
                    date('M d, Y H:i', $his->date),
                    $his->uid,
                    $his->fname . ' ' . $his->lname,
                    $his->company_name,
                    $his->txn_for,
                    "#".$his->id,
                    ($his->type == 'credit') ? round($his->amount, 2) : '-',
                    ($his->type == 'debit') ? round($his->amount, 2) : '-',
                    round($his->balance_after, 2),
                    ucwords($his->notes)

                );
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
        
        
    }


    // outstanding invoice

    function outstandingInvoice()
    {
        $this->load->library('admin/invoice_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['month'])) {
            $apply_filters['month'] = $filter['month'];
        }
        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        if (!empty($filter['fil_state_code'])) {
            $this->db->like('invoice.state', strtolower($filter['fil_state_code']), 'both');
        }

        $invoicesData = $this->invoice_lib->fetchInvocieOutstanding(15000, 0, $apply_filters);
       

        $invoicesUsers = array();
        foreach ($invoicesData as $u_key => $useList) {
            $invoicesUsers[$useList->sellerid][] = $useList;
        }
     

        $data1 = array();

        foreach ($invoicesUsers as $key_s => $invoices) {

            $final_total_amount = 0;
            $remaining_recharge_total_amount = 0;
            foreach ($invoices as $key => $invoice) {

                //    pr($invoice,1);
                $data = array();
                $data['id'] = $invoice->id;
                $data['month'] = $invoice->month;
                if ($key_s == $invoice->sellerid) {

                    $data['recharge_total_amount'] = $invoice->recharge_total_amount;
                    $data['total_amount'] = $invoice->total_amount;
                    $final_total_amount = $final_total_amount + $data['total_amount'];
                    $data['final_total_amount'] = $final_total_amount;
                    $remaining_recharge_total_amount = $final_total_amount - $data['recharge_total_amount'];
                    $data['remaining_recharge_total_amount'] = $remaining_recharge_total_amount;

                    if ($remaining_recharge_total_amount < 0) {
                        $data['outstandingAmount'] = 0;
                    } elseif ($data['total_amount'] > $remaining_recharge_total_amount) {
                        $data['outstandingAmount'] = $remaining_recharge_total_amount;
                    } else {
                        $data['outstandingAmount'] = $invoice->total_amount;
                    }
                } else {
                    $remaining_recharge_total_amount = 0;
                }


                $data['company_name'] = $invoice->company_name;
                $data['created'] = $invoice->created;
                $data['sellerid'] = $invoice->sellerid;
                $data['invoice_no'] = $invoice->invoice_no;
                $data['is_franchise'] = $invoice->is_franchise;
                $data['is_rsc'] = $invoice->is_rsc;
                // $data['id'] = $invoice->id;

                $data1[] = $data;
            }
        }
        // pr( $data1 ); die;
        $reverses = array_reverse($data1, true);

        $filename = 'Outstanding.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Sr. No.", "Seller Id", "Seller Company", "Invoice No.", "Invoice Date", "Billed Amount", "Outstanding Amount");
        fputcsv($file, $header);
        $i = 1;

        foreach ($reverses as $reverse)
        {

            if (!empty($reverse['invoice_no'])) {
                $invoice_no = $reverse['invoice_no'];
            } else {

                if (strtotime($this->config->item("invice_fr_date")) < $reverse['created']) {

                    if ($reverse['is_franchise'] == 'yes' && $reverse['is_rsc'] == 'no') {
                        $invoice_no = 'BLS/M/WF/'.$reverse['id'];
                    } else if ($reverse['is_franchise'] == 'yes' && $reverse['is_rsc'] == 'yes') {
                        $invoice_no = 'BLS/M/WR/'.$reverse['id'];
                    } else {
                        $invoice_no = 'BLS/MH/WE/'.$reverse['id'];
                    }
                } else {
                    $invoice_no = 'BLS/MH/WE/'.$reverse['id'];
                }
            }
            
            $row = array(
                $i,
                $reverse['sellerid'],
                ucwords($reverse['company_name']),
                $invoice_no,
                date('d-M-Y', $reverse['created']),
                round($reverse['total_amount'], 2),
                round($reverse['outstandingAmount'], 2),


            );
            fputcsv($file, $row);
            $i++;
        }
        fclose($file);
        exit;
    }

    public function bulk_action_import()
    {
        $this->load->library('wallet_lib');
        $wallet = new Wallet_lib();

        if ((isset($_FILES['importFile']['tmp_name'])) && (empty($_FILES['importFile']['tmp_name']))) {
            $this->session->set_flashdata('error', 'please Upload file');
            redirect('admin/billing/v/wallet_adjustments', true);
        }
        $ext = pathinfo($_FILES['importFile']['name'], PATHINFO_EXTENSION);
        if ($ext != "csv") {
            $this->session->set_flashdata('error', 'please Upload only csv file');
            redirect('admin/billing/v/wallet_adjustments', true);
        }
        if (is_uploaded_file($_FILES['importFile']['tmp_name']))
        {
            $this->load->library('csvreader');
            $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData))
            {
                $this->session->set_flashdata('error', 'Blank CSV File');
                redirect('admin/billing/v/wallet_adjustments', true);
            }
            $import_message_array = array();
            $this->load->library('form_validation');
            $error = "";
            $user_error = "";
            $this->data['error'] = '';
            //pr($csvData);die;
            $txn_ref_array = array('freight', 'cod', 'rto_freight', 'extra_weight', 'rto_extra_weight');
            foreach ($csvData as $row_key => $row)
            {
                $str1 = array_change_key_case($row);
                if(count($str1)>7)
                {        
                    $this->session->set_flashdata('error', 'You can add only selected header field');
                    redirect('admin/billing/v/wallet_adjustments', true);  
                }
                if (!array_key_exists("seller id", $str1))
                {
                    $this->session->set_flashdata('error', 'Seller Id header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (!array_key_exists("adjustment for", $str1))
                {
                    $this->session->set_flashdata('error', 'Adjustment For header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (!array_key_exists("txn ref", $str1))
                {
                    $this->session->set_flashdata('error', 'Txn Ref For header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (!array_key_exists("adjustment type", $str1))
                {
                    $this->session->set_flashdata('error', 'Adjustment Type header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (!array_key_exists("ref no", $str1))
                {
                    $this->session->set_flashdata('error', 'Ref No header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (!array_key_exists("amount", $str1))
                {
                    $this->session->set_flashdata('error', 'Amount header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (!array_key_exists("remarks", $str1))
                {
                    $this->session->set_flashdata('error', 'Remarks  header is missing.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }
                if (array_key_exists("status", $str1))
                {
                    $this->session->set_flashdata('error', 'Invalid status header.');
                    redirect('admin/billing/v/wallet_adjustments', true);
                }

                if (strtolower($str1['adjustment for']) == 'shipment') {
                        if (!in_array($str1['txn ref'], $txn_ref_array)) {
                            $this->session->set_flashdata('error', '<b> Please check the txn ref i.e ' . implode(',', array_unique($txn_ref_array)) .'  used in sample file.</b>' );
                            redirect('admin/billing/v/wallet_adjustments', true);
                        }
                }
            }
         
            $filename = 'bulk_import_wallet_adjustment' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Seller Id", "Adjustment For", "Txn Ref", "Adjustment Type", "Ref No", "Amount", "Remarks", "Status");
            fputcsv($file, $header);
            $this->load->library('admin/billing_lib');
            $this->load->library('admin/user_lib');
            foreach ($csvData as $row_key1 => $row)
            {
                $str =  array_change_key_case($row);
                $user = $this->fba_user_lib->getByID($str['seller id']);
                $str1 = array(
                    'sellerid' => $str['seller id'],
                    'adjustmentfor' => strtolower($str['adjustment for']), //product_sku
                    'txnref' => strtolower($str['txn ref']),
                    'adjustmenttype' => strtolower($str['adjustment type']),
                    'refno' => $str['ref no'],
                    'amount' => $str['amount'],
                    'remarks' => $str['remarks'],
                );
                if (empty($user) || $user->parent_id != '0')
                {
                    $user_error = "Wallet Adjustment not available for this user";
                    if(empty($str['seller id']))
                    {
                        $user_error = "Seller id is missing";    
                    }
                    $row = array(
                        $str['seller id'],
                        $str['adjustment for'],
                        $str['txn ref'],
                        $str['adjustment type'],
                        $str['ref no'],
                        $str['amount'],
                        $str['remarks'],
                        "Failed -  " . $user_error,
                    );
                    fputcsv($file, $row);  //exit;   
                }
                else
                {
                    $this->data['user'] = $user;
                    if (!$this->validate_upload_data($str1))
                    {
                        $row = array(
                            $str['seller id'],
                            $str['adjustment for'],
                            $str['txn ref'],
                            $str['adjustment type'],
                            $str['ref no'],
                            $str['amount'],
                            $str['remarks'],
                            "Failed - " . strip_tags($this->data['error']),

                        );
                        fputcsv($file, $row);
                    }
                    else
                    {
                        $wallet->setUserID($str['seller id']);
                        $wallet->setAmount($str['amount']);
                        $wallet->setTransactionType(strtolower($str['adjustment type']));
                        $wallet->setNotes($str['remarks']);
                        $wallet->setTxnFor(strtolower($str['adjustment for']));

                        if (strtolower($str['adjustment for']) == 'shipment')
                            $wallet->setTxnRef($str['txn ref']);

                        $wallet->setRefID($str['ref no']);
                        $ref_id =  $wallet->creditDebitWallet();

                        $data = array(
                            'wallet_history_id' => $ref_id,
                            'user_id'=> $this->user->user_id
                        );
                        $this->load->library('admin/wallet_adjustment_lib');
                        $this->load->wallet_adjustment_lib->create($data);
                        $row = array(
                            $str['seller id'],
                            $str['adjustment for'],
                            $str['txn ref'],
                            $str['adjustment type'],
                            $str['ref no'],
                            $str['amount'],
                            $str['remarks'],
                            "Success",
                        );
                        fputcsv($file, $row);
                    }
                }
            }
            fclose($file);
        }
    }

    private function validate_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $config = array(
            array(
                'field' => 'sellerid',
                'label' => 'Seller Id',
                'rules' => 'required'
            ),
            array(
                'field' => 'adjustmentfor',
                'label' => 'Adjustment For',
                'rules' => 'trim|required|in_list[cod,recharge,rechargepayu,neft,shipment,volume,others]'
            ),
            array(
                'field' => 'adjustmenttype',
                'label' => 'Adjustment Type',
                'rules' => 'trim|required|in_list[credit,debit]'
            ),
            array(
                'field' => 'refno',
                'label' => 'Reference No',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|greater_than[0]'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required'
            ),
        );

        if (strtolower($data['adjustmentfor']) == 'shipment') {
            $array =  array(
                'field' => 'txnref',
                'label' => 'Txn Ref',
                'rules' => 'trim|required|in_list[freight,cod,rto_freight,extra_weight,rto_extra_weight]',
            );

            $array =  array(
                'field' => 'refno',
                'label' => 'Reference No',
                'rules' => 'trim|numeric|callback_check_shipment'
            );

            array_push($config, $array);
        }

        if (strtolower($data['adjustmentfor']) == 'volume') {
            $array =  array(
                'field' => 'adjustmenttype',
                'label' => 'Adjustment Type',
                'rules' => 'trim|required|in_list[credit]',
            );

            array_push($config, $array);
        }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }

    function check_shipment($ship = false)
    {
        $this->load->library('admin/shipping_lib');
        $return = $this->shipping_lib->getshipmentId($ship);
        if(empty($return))
        {
            return false;
        }
        if($return->id == $ship)
        {
            return true;
        }
        else
            return false;
    }
}
