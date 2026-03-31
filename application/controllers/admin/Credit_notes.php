<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Credit_notes extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        //$this->userHasAccess('billing');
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

    function v($page = 'lost_shipments', $page_no = 1)
    {
        $inner_content = '';

        switch ($page) {
            case 'lost_shipments':
                $inner_content = $this->lost_shipments($page_no);
                break;
            case 'withdraw_wallet':
                $inner_content = $this->withdraw_wallet($page_no);
                break;
            case 'lostdamaged_shipments':
                $inner_content = $this->lostdamaged_shipments($page_no);
                break;
            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('credit_notes/view');
    }

    private function lost_shipments()
    {

        $this->load->library('admin/credit_notes_lib');
        if (!$this->credit_notes_lib->lostCNUpload()) {
            $this->data['error'] = $this->credit_notes_lib->get_error();
        } else {
            $this->data['success'] = 'File uploaded successfully';
        }

        return $this->load->view('admin/credit_notes/pages/lost_shipments', $this->data, true);
    }

    private function withdraw_wallet($page = 1)
    {
        $this->load->library('admin/bank_lib');

        $this->load->library('admin/credit_notes_lib');
        if (!$this->credit_notes_lib->walletToBankUpload()) {
            if (!empty($this->credit_notes_lib->get_error()))
                $this->data['error'] = $this->credit_notes_lib->get_error();
        } else {
            $this->data['success'] = 'File uploaded successfully';
        }


        $limit = 50;
        $filter = $this->input->get('filter');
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

        if (!empty($filter['withdraw_id'])) {
            $apply_filters['withdraw_id'] = array_map('trim', explode(',', $filter['withdraw_id']));
        }

        if (!empty($filter['utr_no'])) {
            $apply_filters['utr_no'] = array_map('trim', explode(',', $filter['utr_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['paid_status'])) {
            $apply_filters['paid_status'] = $filter['paid_status'];
        }

        $total_row = $this->bank_lib->countHistory($apply_filters);

        $config = array(
            'base_url' => base_url('admin/credit_notes/v/withdraw_wallet'),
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


        $payments = $this->bank_lib->getHistory($limit, $offset, $apply_filters);

        $this->load->library('admin/fba_user_lib');
        $seller_details = $this->fba_user_lib->getUserList();
        $this->data['users'] = $seller_details;


        $this->data['filter'] = $filter;

        $this->data['payments'] = $payments;


        return $this->load->view('admin/credit_notes/pages/withdraw_wallet', $this->data, true);
    }

    function exportWalletWithdraw()
    {
        $this->load->library('admin/bank_lib');

        $filter = $this->input->get('filter');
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

        if (!empty($filter['withdraw_id'])) {
            $apply_filters['withdraw_id'] = array_map('trim', explode(',', $filter['withdraw_id']));
        }

        if (!empty($filter['utr_no'])) {
            $apply_filters['utr_no'] = array_map('trim', explode(',', $filter['utr_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['paid_status'])) {
            $apply_filters['paid_status'] = $filter['paid_status'];
        }

        $payments = $this->bank_lib->getHistory(10000, 0, $apply_filters);

        $filename = 'waithdraw' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Payment ID", "Payment Date", "Company","Seller iD","Seller Email", "Wallet Balance", "Amount", "Paid", "Payment Date", "UTR Number",
            "Client_Code", "Product_Code", "Payment_Type", "Payment_Ref_No.", "Payment_Date", "Instrument Date", "Bank Name", "Dr_Ac_No", "Amount", "Bank_Code_Indicator", "Beneficiary_Code", "Beneficiary_Name", "Beneficiary_Bank", "Beneficiary_Branch / IFSC Code", "Beneficiary_Acc_No", "Location", "Print_Location", "Instrument_Number", "Ben_Add1", "Ben_Add2", "Ben_Add3", "Ben_Add4", "Beneficiary_Email", "Beneficiary_Mobile", "Debit_Narration", "Credit_Narration", "Payment Details 1", "Payment Details 2", "Payment Details 3", "Payment Details 4", "Enrichment_1", "Enrichment_", "Enrichment_3", "Enrichment_4", "Enrichment_5", "Enrichment_6", "Enrichment_7", "Enrichment_8", "Enrichment_9", "Enrichment_10", "Enrichment_11", "Enrichment_12", "Enrichment_13", "Enrichment_14", "Enrichment_15", "Enrichment_16", "Enrichment_17", "Enrichment_18", "Enrichment_19", "Enrichment_20"
        );
        fputcsv($file, $header);
        foreach ($payments as $remittance) {
            $row = array(
                $remittance->id,
                date('Y-m-d', $remittance->created),
                ucwords(empty($remittance->company_name) ? $remittance->user_company : $remittance->user_fname . ' ' . $remittance->user_lname),
                $remittance->user_id,
                $remittance->seller_email,
                round($remittance->wallet_balance, 2),
                round($remittance->amount, 2),
                ($remittance->paid == '1') ? 'Yes' : 'No',
                !empty($remittance->payment_date) ? date('Y-m-d', $remittance->payment_date) : '',
                $remittance->utr_number,
                'Xpressbees',
                'VENPAY',
                '',
                '',
                '',
                '',
                'AXIS BANK',
                '917020025953438',
                round($remittance->amount, 2),
                'M',
                '',
                ucwords($remittance->account_name),
                '',
                strtoupper($remittance->ifsc_code),
                "'" . $remittance->account_number,
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                "W-{$remittance->id} - {$remittance->account_name}",
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function importUTR()
    {

        $this->load->library('admin/credit_notes_lib');
        if (!$this->credit_notes_lib->uploadPaymentUTR()) {
            $this->session->set_flashdata('error', $this->credit_notes_lib->get_error());
        } else {
            $this->session->set_flashdata('success', 'Records has been updated');
        }

        redirect('admin/credit_notes/v/withdraw_wallet', true);
    }

    function lostdamaged_shipments($page = 1)
    {
        $this->load->library('admin/wallet_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['awb_no'])) {           
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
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

        $total_row = $this->wallet_lib->countByUserID_new($apply_filters);
       
        $config = array(
            'base_url' => base_url('admin/Credit_notes/v/lostdamaged_shipments'),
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
        $history = $this->wallet_lib->fetchByUserID_new($limit, $offset, $apply_filters);
        
        $this->load->library('admin/fba_user_lib');
        $seller_details = $this->fba_user_lib->getUserList();
        $this->data['users'] = $seller_details;
       // pr($seller_details);die;
        $this->data['history'] = $history;
        $this->data['filter'] = $filter;
        return $this->load->view('admin/credit_notes/pages/lostdamaged_shipments',$this->data, true);

    }

    function exportLostDamage()
    {
        $this->load->library('admin/wallet_lib');
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        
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


        $history = $this->wallet_lib->fetchByUserID_new(15000, 0, $apply_filters);
        $filename = 'lostdamaged' . time() . '.csv';

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment Created", "Seller Id", "Company Name", "Ref No", "AWB Number", "Credit","Closing Balance", "Status", "Description");
        fputcsv($file, $header);
        foreach ($history as $his) {             
            $row = array(
                date('Y-m-d', $his->created),
                ucwords($his->fname . ' ' . $his->lname),
                ucwords($his->company_name),
                $his->id,               
                $his->awb_number,
                ($his->type == 'credit') ? round($his->amount, 2) : '-',
                round($his->balance_after, 2),
                strtoupper($his->ship_status),
                ucwords($his->notes)               
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

}
