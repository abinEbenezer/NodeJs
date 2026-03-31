<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pnl extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/pnl_lib');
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

    function index()
    {
        $this->v();
    }

    function v($page_type = 'bill_upload', $page = 1)
    {
        $inner_content = '';
        switch ($page_type) {
            case 'bill_upload':
                $inner_content = $this->billUpload();
                break;
            case 'pending_bill':
                $inner_content = $this->pendingBill();
                break;
            case 'profit_loss':
                $inner_content = $this->profitLoss();
                break;
            default:
                $inner_content = $this->billUpload();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['page_type'] = $page_type;
        $this->layout('pnl/view');
    }

    private function pendingBill()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        $courier_wise = $this->pnl_lib->courierPendingBillCount($apply_filters);


        $this->data['filter'] = $filter;


        $this->data['courier_wise'] = $courier_wise;

        return $this->load->view('admin/pnl/pages/pending_bill', $this->data, true);
    }


    private function profitLoss()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        $profit_loss = $this->pnl_lib->profitLossSellerWise($apply_filters);


        $this->data['filter'] = $filter;


        $this->data['records'] = $profit_loss;

        return $this->load->view('admin/pnl/pages/profit_loss', $this->data, true);
    }

    function exportProfitLossSellerWise()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        }

        $records = $this->pnl_lib->profitLossSellerWise($apply_filters);

        $filename = 'PnL_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Seller Name",
            "Wallet Balance",
            "Seller Charged",
            "Fees Refunded",
            "Courier Billed",
            "P&L Total"

        );
        fputcsv($file, $header);
        foreach ($records as $record) {
            $row = array(
                ucwords($record->company_name . '(' . $record->fname . ' ' . $record->lname . ')'),
                round($record->wallet_balance, 2),
                round($record->fee_charged, 2),
                round($record->fee_refunded, 2),
                round($record->courier_billed, 2),
                round(($record->fee_charged - $record->fee_refunded) - $record->courier_billed, 2)

            );
            fputcsv($file, $row);
        }
    }


    function export_seller_awb()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id']  = $filter['seller_id'];
        }

        $query = $this->pnl_lib->exportProfitLossAWBWise($apply_filters);

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'PnL_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Shipment Date",
            "Seller Name",
            "Courier",
            "AWB Number",
            "Freight Charges",
            "COD Charges",
            "RTO Charges",
            "Extra Weight Charges",
            "RTO Extra Weight Charges",
            "COD Charges Refunded",
            "Total Charges",
            "Courier Billed",
            "P&L",
            "Fees Refunded",

        );
        fputcsv($file, $header);
        while ($record = $export->next()) {
            if ($record->fees_refunded == '1') {
                $record->courier_fees = 0;
                $record->cod_fees = 0;
            }
            $total_fees = round($record->courier_fees + $record->cod_fees + $record->rto_charges + $record->extra_weight_charges + $record->rto_extra_weight_charges - $record->cod_reverse_amount, 2);
            $row = array(
                date('Y-m-d', $record->shipment_created),
                ucwords($record->company_name . '(' . $record->fname . ' ' . $record->lname . ')'),
                ucwords($record->courier_name),
                $record->awb_number,
                $record->courier_fees,
                $record->cod_fees,
                $record->rto_charges,
                $record->extra_weight_charges,
                $record->rto_extra_weight_charges,
                '-' . $record->cod_reverse_amount,
                $total_fees,
                round($record->courier_billed, 2),
                round($total_fees - $record->courier_billed, 2),
                ($record->fees_refunded == '1') ? 'Yes' : 'No',
            );
            fputcsv($file, $row);
        }
    }


    private function billUpload()
    {
        if (!$this->pnl_lib->billFileUpload()) {
            $this->data['error'] = $this->pnl_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'File uploaded successfully');
            redirect('admin/pnl/v/bill_upload', true);
        }

        return $this->load->view('admin/pnl/pages/bill_upload', $this->data, true);
    }
}
