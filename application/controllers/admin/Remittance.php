<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Remittance extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/remittance_lib');
        $this->userHasAccess('remittance');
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

    private function validate_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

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

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            return true;
        } else {
            $this->data['error'] = validation_errors();
            return false;
        }
    }

    function receipt($id = false, $report = 'awb')
    {
        if (!$id || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid Data');
            redirect('admin/remittance/reports/receipt_history', true);
        }

        //receipt details

        $receipt = $this->remittance_lib->getReceiptByID($id);

        if (empty($receipt)) {
            $this->session->set_flashdata('error', 'Invalid Data');
            redirect('admin/remittance/reports/receipt_history', true);
        }

        $this->data['receipt'] = $receipt;

        $inner_content = '';
        switch ($report) {
            case 'awb':
                $inner_content = $this->receiptAwbReport($id);
                break;
            case 'seller':
                $inner_content = $this->receiptSellerReport($id);
                break;
            default:
                $inner_content = $this->receiptAwbReport($id);
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['report_type'] = $report;
        $this->layout('remittance/receipt');
    }

    private function receiptAwbReport($receipt_id = false)
    {

        //get records by receipt id

        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->getByReceiptID($receipt_id);

        $this->data['records'] = $records;
        return $this->load->view('admin/remittance/receipt_awb_report', $this->data, true);
    }

    private function receiptSellerReport($receipt_id = false)
    {

        //get records by receipt id

        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->sellerRecordsbyreceiptID($receipt_id);
        $this->data['records'] = $records;
        return $this->load->view('admin/remittance/receipt_seller_report', $this->data, true);
    }

    function reports($report = 'seller', $page = 1)
    {
        $inner_content = '';
        switch ($report) {
            case 'seller':
                $inner_content = $this->reportSellerWise();
                break;
            case 'remittance_analysis':
                $inner_content = $this->reportRemittanceAnalysis();
                break;

            case 'courier_dues':
                $inner_content = $this->reportCourierWiseDues();
                break;
            case 'receipt_history':
                $inner_content = $this->reportReceiptHistory($page);
                break;
            case 'receipt_upload':
                $inner_content = $this->reportReceiptUpload();
                break;
            case 'remittance':
                $inner_content = $this->reportRemittance($page);
                break;
            case 'missing_bank':
                $inner_content = $this->reportMissingBank($page);
                break;
            default:

                //$inner_content = $this->receiptAwbReport($id);
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['report_type'] = $report;
        $this->layout('remittance/reports');
    }

    function reportMissingBank()
    {
        $this->load->library('admin/shipping_lib');
        $records = $this->remittance_lib->remittanceMissingBankDetails();

        $this->data['records'] = $records;

        return $this->load->view('admin/remittance/reports/missing_bank', $this->data, true);
    }

    function reportRemittanceAnalysis()
    {
        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->sellerRemittanceAnalysis();

        $this->data['records'] = $records;

        return $this->load->view('admin/remittance/reports/remittance_analysis', $this->data, true);
    }

    private function reportReceiptUpload()
    {

        if (!$this->remittance_lib->uploadReceipt()) {
            $this->data['error'] = $this->remittance_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Receipt uploaded successfully');
            redirect('admin/remittance/reports/receipt_history', true);
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers();
        $this->data['couriers'] = $couriers;
        return $this->load->view('admin/remittance/reports/receipt_upload', $this->data, true);
    }

    private function reportReceiptHistory($page = 1)
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['utr_no'])) {
            $apply_filters['utr_no'] = array_map('trim', explode(',', $filter['utr_no']));
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $limit = 50;

        $total_row = $this->remittance_lib->countCodUploadHistory($apply_filters);
        $config = array(
            'base_url' => base_url('admin/remittance/reports/receipt_history'),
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
        $this->data['filter'] = $filter;

        $history = $this->remittance_lib->codUploadHistory($limit, $offset, $apply_filters);
        $this->data['history'] = $history;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers();
        $this->data['couriers'] = $couriers;

        return $this->load->view('admin/remittance/reports/receipt_history', $this->data, true);
    }

    function exportReceiptHistory()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['utr_no'])) {
            $apply_filters['utr_no'] = array_map('trim', explode(',', $filter['utr_no']));
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }


        $records = $this->remittance_lib->codUploadHistory(15000, 0, $apply_filters);
        $filename = 'ReceiptHistory.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Date", "Receipt ID", "Carrier", "Amount", "Payment Date", "UTR No");
        fputcsv($file, $header);
        foreach ($records as $rec) {
            $row = array(
                date('Y-m-d', $rec->created),
                $rec->id,
                ucwords($rec->courier_name),
                $rec->amount,
                date('Y-m-d', $rec->payment_date),
                $rec->utr_number
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportCSVRemittance()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-7 days midnight");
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

        if (!empty($filter['remittance_id'])) {
            $apply_filters['remittance_id'] = array_map('trim', explode(',', $filter['remittance_id']));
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

        if (!empty($filter['created_by'])) {
            $apply_filters['created_by'] = $filter['created_by'];
        }

        if (!empty($filter['is_franchise'])) {
            $apply_filters['is_franchise'] = $filter['is_franchise'];
        }
        if (!empty($filter['cod_hybrid_status']))
        {
            $apply_filters['cod_hybrid_status'] = $filter['cod_hybrid_status'];
        }
        
        $remittances = $this->remittance_lib->remittanceHistory(15000, 0, $apply_filters);
        $filename = 'remittance_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Remittance ID",
            "Payment Identifier",
            "Remittance Date",
            "Created By",
            "Seller Id",
            "Company",
            "Email",
            "Contact Number",
            "Hybrid Status",
            "Wallet Balance",
             "COD Amount",
            //"Collectable Amount",
            "Freight Deductions",
            "Remittance Paid",
            "Paid",
            "Payment Date",
            "UTR Number",
            "Client_Code",
            "Amount",
            "Beneficiary_Name",
            "Beneficiary_Bank",
            "Beneficiary_Acc_No",
            "Beneficiary_Branch / IFSC Code",
            "A/c type",
            
        );
        fputcsv($file, $header);
        foreach ($remittances as $remittance) {
            $row = array(
                $remittance->id,
                $remittance->payment_identifier,
                date('Y-m-d', $remittance->created),
                ($remittance->seller_created == '1') ? 'Seller' : 'XPRESSBEES',
                $remittance->user_id,
                ucwords(empty($remittance->company_name) ? $remittance->user_company : $remittance->user_fname . ' ' . $remittance->user_lname),
                ucwords($remittance->seller_email),
                ucwords($remittance->seller_phone),
                ($remittance->cod_hybrid_status == '1') ? 'Non Hybrid' : 'Hybrid',
                round($remittance->wallet_balance, 2),
                round($remittance->amount, 2),
                round($remittance->freight_deductions, 2),
                round($remittance->remittance_amount, 2),
                ($remittance->paid == '1') ? 'Yes' : 'No',
                !empty($remittance->payment_date) ? date('Y-m-d', $remittance->payment_date) : '',
                $remittance->utr_number,
                'XPRESSBEES',
                round($remittance->amount, 2),
                ucwords($remittance->account_name),
                "{$remittance->id} - {$remittance->account_name}",
                "`" .$remittance->account_number,
                strtoupper($remittance->ifsc_code),
                $remittance->acc_type,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }



    function bulkexportCSVRemittance()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-7 days midnight");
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

        if (!empty($filter['remittance_id'])) {
            $apply_filters['remittance_id'] = array_map('trim', explode(',', $filter['remittance_id']));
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

        if (!empty($filter['created_by'])) {
            $apply_filters['created_by'] = $filter['created_by'];
        }

        if (!empty($filter['is_franchise'])) {
            $apply_filters['is_franchise'] = $filter['is_franchise'];
        }


        $query = $this->remittance_lib->bulkremittanceexportcompile(100000, 0, $apply_filters);
        $export = new Export_db();
        $export->query($query);
        
        $filename = 'bulkremittance_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Remittance ID",
            "Shipment Date",
            "Seller ID",
            "Seller Name",
            "Seller Company",
            "Courier Name",
            "AWB Number",
            "Delivered Date",
            "Collectable Amount",
            "order Amount",
            "Shipment Status",
            "Remittance Status",
            "Remitted Date(If paid)",
            "Remitted by",
            "As on Date TAT",
            "Order Type",
            "Client Mail ID",
            "Client Contact Number",
            "UTR No",
          
        );
        fputcsv($file, $header);

        while ($remittance = $export->next())
        {
            $row = array(
                $remittance->id,
                date('d-M-Y', $remittance->shipment_date),
                $remittance->seller_id,
                ucwords( $remittance->user_fname.' ' .$remittance->user_lname),
                ucwords(empty($remittance->company_name) ? $remittance->user_company : $remittance->user_fname . ' ' . $remittance->user_lname),
                $remittance->courier,
                $remittance->awb_number,
                date('d-M-Y', $remittance->delivered_date),
                $remittance->amount,
                $remittance->order_total,
                ucwords($remittance->shipment_status),
                ($remittance->paid == '1') ? 'Yes' : 'No',
                !empty($remittance->payment_date) ? date('d-M-Y', $remittance->payment_date) : '',
                ($remittance->seller_created == '1') ? 'Seller' : 'Xpressbees',
                'T+'.$remittance->remittance_cycle,
                $remittance->order_type,
                ucwords($remittance->seller_email),
                ucwords($remittance->seller_phone), 
                $remittance->utr_number,
              
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    private function validate_utr_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Remittance ID',
                'label' => 'Remittance ID',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'UTR Number',
                'label' => 'UTR Number',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Freight Deductions',
                'label' => 'Freight Deductions',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]',
            ),
            array(
                'field' => 'Remittance Paid',
                'label' => 'Remittance Paid',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            return true;
        } else {
            $this->data['error'] = validation_errors();
            return false;
        }
    }

    function importUTR()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
                // Load CSV reader library
                $this->load->library('csvreader');
                // Parse data from CSV file
                $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('admin/remittance/reports/remittance', true);
                }
                foreach ($csvData as $row_key => $row) {
                    if (!$this->validate_utr_upload_data($row)) {
                        $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                        redirect('admin/remittance/reports/remittance', true);
                    }
                }

                //fetch and check if remittance ids are paid or not
                $apply_filters = array(
                    'remittance_id' => array_column($csvData, 'Remittance ID'),
                );

                $existing = $this->remittance_lib->remittanceHistory(15000, 0, $apply_filters);

                if (empty($existing)) {
                    $this->session->set_flashdata('error', 'No records found');
                    redirect('admin/remittance/reports/remittance', true);
                }


                $db_records = array();
                foreach ($existing as $exist) {
                    $db_records[$exist->id] = $exist;
                    if ($exist->paid == '1') {
                        $this->data['error'] = 'Already paid for remittance ID #' . $exist->id;
                        $this->session->set_flashdata('error', $this->data['error']);
                        redirect('admin/remittance/reports/remittance', true);
                    }
                }

                //check if amount is same
                foreach ($csvData as $csv_key => $csv_row) {
                    if (empty($db_records[$csv_row['Remittance ID']])) {
                        $this->session->set_flashdata('error', 'Remittance ID #' . $csv_row['Remitance ID'] . ' Does Not Exists.');
                        redirect('admin/remittance/reports/remittance', true);
                    }


                    if ((int)($csv_row['Freight Deductions'] + $csv_row['Remittance Paid']) != (int)$db_records[$csv_row['Remittance ID']]->amount) {
                        $this->session->set_flashdata('error', 'Remittance ID #' . $csv_row['Remittance ID'] . ' amount mismatch.');
                        redirect('admin/remittance/reports/remittance', true);
                    }
                }


                //update UTR for each record
                foreach ($csvData as $csv_key => $csv_row) {
                    $this->remittance_lib->updateRemittanceUTR($csv_row['Remittance ID'], $csv_row['UTR Number'], $csv_row['Remittance Paid'], $csv_row['Freight Deductions']);
                }

                $this->session->set_flashdata('success', 'Records has been updated');
                redirect('admin/remittance/reports/remittance', true);
            }
        } else {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('admin/remittance/reports/remittance', true);
        }
    }

    private function reportRemittance($page = 1)
    {
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();
        
        $apply_filters['start_date'] = strtotime("-7 days midnight");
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

        if (!empty($filter['remittance_id'])) {
            $apply_filters['remittance_id'] = array_map('trim', explode(',', $filter['remittance_id']));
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

        if (!empty($filter['created_by'])) {
            $apply_filters['created_by'] = $filter['created_by'];
        }
        if (!empty($filter['is_franchise'])) {
            $apply_filters['is_franchise'] = $filter['is_franchise'];
        }
        if (!empty($filter['cod_hybrid_status'])) {
            $apply_filters['cod_hybrid_status'] = $filter['cod_hybrid_status'];
        }

        $total_row = $this->remittance_lib->countRemittanceHistory($apply_filters);

        $config = array(
            'base_url' => base_url('admin/remittance/reports/remittance'),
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


        $remittances = $this->remittance_lib->remittanceHistory($limit, $offset, $apply_filters);
     

        $this->load->library('admin/fba_user_lib');
        // $seller_details = $this->fba_user_lib->getUserList();
        // $this->data['users'] = $seller_details;

        $sname = '';
        if (!empty($filter['seller_id'])) {
            if($filter['seller_id'] != ''){
                
                $selleid = $this->fba_user_lib->getShipSellerName($filter['seller_id']);
                $sname = (!empty($selleid[0]->user_fname) ? $selleid[0]->user_fname : '') . ' ' . (!empty($selleid[0]->user_lname) ? $selleid[0]->user_lname : '') .' ('. (!empty($selleid[0]->company_name) ? $selleid[0]->company_name : '') . ')';
            }
        }

        $this->data['filter'] = $filter;
        $this->data['remittances'] = $remittances;
        $this->data['seller_name'] = $sname;
        return $this->load->view('admin/remittance/reports/remittance', $this->data, true);
    }

    private function reportSellerWise()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['seller_id']))
        {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['is_franchise']))
        {
            $apply_filters['is_franchise'] = $filter['is_franchise'];
        }
        if (!empty($filter['is_block']))
        {
            $apply_filters['is_block'] = $filter['is_block'];
        }
        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->sellerPendingTotals($apply_filters);
        $this->load->library('admin/fba_user_lib');
        $sname = '';
        if (!empty($filter['seller_id']))
        {
            if($filter['seller_id'] != '')
            {
                $selleid = $this->fba_user_lib->getShipSellerName($filter['seller_id']);
                $sname = (!empty($selleid[0]->user_fname) ? $selleid[0]->user_fname : '') . ' ' . (!empty($selleid[0]->user_lname) ? $selleid[0]->user_lname : '') .' ('. (!empty($selleid[0]->company_name) ? $selleid[0]->company_name : '') . ')';
            }
        }
        $this->data['filter'] = $filter;
        $this->data['seller_name'] = $sname;
        $this->data['records'] = $records;
        return $this->load->view('admin/remittance/reports/seller_wise', $this->data, true);
    }

    function create_bulk_remittance_process()
    {
        $user_ids = $this->input->post('ids');
        $exploreids = explode(",", $user_ids);
        if (empty($exploreids))
        {
            $this->data['json'] = array('error' => 'Please Select The Seller For Remittance.');
        }
        else
        {
            foreach ($exploreids as $user_id)
            {
                $this->remittance_lib->createRemittanceByUserID($user_id);
            }
            $this->data['json'] = array('success' => 'Remittance Created Successfully.!');
        }
        $this->layout(false, 'json');
    }

    function exportReportSellerPayable()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['seller_id']))
        {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['is_franchise']))
        {
            $apply_filters['is_franchise'] = $filter['is_franchise'];
        }
        if (!empty($filter['is_block']))
        {
            $apply_filters['is_block'] = $filter['is_block'];
        }
        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->sellerPendingTotals($apply_filters);
        $filename = 'SellerPayable.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller Id","Seller Name","Company Name","Account Holdername","Bank Account","IFSC","Bank Name","Account Type","Bank City","Bank State","Bank Address", "Wallet Balance", "Remittance on Hold", "Remittance Cycle", "Remittance Amount", "received From Courier", "Expected", "Eearly Paid", "Expected Due");
        fputcsv($file, $header);
        foreach ($records as $rec) {
            $row = array(
                $rec->user_id,
                $rec->user_fname.' '.$rec->user_lname,
                $rec->user_company,
                $rec->cmp_accntholder,
                $rec->cmp_accno,
                $rec->cmp_accifsc,
                $rec->cmp_bankname,
                $rec->cmp_acctype,
                $rec->cmp_bank_city,
                $rec->cmp_bank_state,
                $rec->cmp_bank_add,
                round($rec->wallet_balance, 2),
                round($rec->remittance_on_hold_amount, 2),
                'T-' . $rec->remittance_cycle,
                round($rec->remittance_cycle_total, 2),
                round($rec->receipt_uploaded, 2),
                round($rec->seller_expected, 2),
                round($rec->early_paid, 2),
                round($rec->seller_expected - $rec->early_paid, 2),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    private function reportCourierWiseDues()
    {

        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->courierDues();
        $this->data['records'] = $records;

        return $this->load->view('admin/remittance/reports/courier_wise_dues', $this->data, true);
    }

    function exportReportCourierWiseDues()
    {
        $this->load->library('admin/shipping_lib');
        $records = $this->shipping_lib->courierDues();
        $filename = 'SellerExpectedDues.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Courier", "Amount");
        fputcsv($file, $header);
        foreach ($records as $rec) {
            $row = array(
                $rec->courier_name,
                $rec->due_total,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportRemittanceAWB($remittance_id = false)
    {
        if (!$remittance_id) {
            $this->session->set_flashdata('error', 'Details Missing');
            redirect(base_url('admin/remittance/reports/remittance'));
        }

        $remittance = $this->remittance_lib->getByID($remittance_id);
        if (empty($remittance)) {
            $this->session->set_flashdata('error', 'Invalid Access');
            redirect(base_url('admin/remittance/reports/remittance'));
        }

        $shipments = $this->remittance_lib->getShippingDetails($remittance_id);
       
        $filename = 'Remittance_' . $remittance_id . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment ID", "Shipment Date", "Order ID", "Carrier Name", "AWB", "Collectable Amount", "Order Amount", "Delivery Date");
        fputcsv($file, $header);
        foreach ($shipments as $shipment) {
            $row = array(
                $shipment->shipping_id,
                (!empty($shipment->shipping_created)) ? date('d-M-Y', $shipment->shipping_created) : '',
                $shipment->order_id,
                $shipment->courier_name,
                $shipment->awb_number,
                $shipment->order_amount,
                $shipment->order_total,
                (!empty($shipment->delivered_time)) ? date('d-M-Y', $shipment->delivered_time) : ''
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportExpectedDues($type = 'seller', $id = false)
    {
        if (!$type || !$id) {
            $this->session->set_flashdata('error', 'Details Missing');
            redirect(base_url('admin/remittance/reports/dues'));
        }

        $this->load->library('admin/shipping_lib');
        $filter = array();
        if ($type == 'seller') {
            $filter['seller_id'] = $id;
        } elseif ($type == 'courier') {
            $filter['courier_id'] = $id;
        }

        $query = $this->shipping_lib->expectedDues($filter);
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        
        $filename = 'ExpectedDues_' . $id . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment ID", "Shipment Date", "Seller Company", "Courier Name", "AWB Number", "Collectable Amount", "Order Amount", "Early Paid", "Delivered Date");
        fputcsv($file, $header);
        while ($shipment = $export->next()) {
            $row = array(
                $shipment->id,
                (!empty($shipment->created)) ? date('d-M-Y', $shipment->created) : '',
                $shipment->user_company,
                $shipment->courier_name,
                $shipment->awb_number,
                $shipment->order_amount,
                $shipment->order_total,
                ($shipment->remittance_id > 0) ? 'Yes' : 'No',
                (!empty($shipment->delivered_time)) ? date('d-M-Y', $shipment->delivered_time) : '',
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function seller_awb_list($seller_id = false)
    {
        if (empty($seller_id)) {
            $this->data['error'] = 'Invalid Seller ID';
            $this->layout('remittance/awb_list', 'NONE');
            return;
        }
        $this->load->library('admin/shipping_lib');
        $shipments = $this->shipping_lib->payableShipmentsOfUser($seller_id);

        $this->data['shipments'] = $shipments;

        $this->layout('remittance/awb_list', 'NONE');
        return;
    }

    function seller_freight_history($seller_id = false)
    {
        if (empty($seller_id)) {
            $this->data['error'] = 'Invalid Seller ID';
            $this->layout('remittance/seller_freight_history', 'NONE');
            return;
        }
        $this->load->library('admin/wallet_lib');
        $history = $this->wallet_lib->sellerWallerRechargeNAdjustments($seller_id);
        $this->data['history'] = $history;

        $this->layout('remittance/seller_freight_history', 'NONE');
        return;
    }

    function create_partial_remittance()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_ids[]',
                'label' => 'Shipments ID',
                'rules' => 'trim|required|numeric'
            ),
        );



        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        //create remittance for these shipment ids

        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('admin/remittance_lib');

        $wallet_adjust = false;
        if ($this->input->post('walet_adjustment') == 'yes')
            $wallet_adjust = true;

        if (!$this->remittance_lib->createRemittanceByShipmentID($shipping_ids, $wallet_adjust)) {
            $this->data['json'] = array('error' => 'Unable to create remittance');
            $this->layout(false, 'json');
            return;
        }

        $this->data['json'] = array('success' => 'Remittance Created');
        $this->layout(false, 'json');
    }

    function sellerExpectedAwbList($seller_id = false)
    {
        if (empty($seller_id)) {
            $this->data['error'] = 'Invalid Seller ID';
            $this->layout('remittance/awb_list', 'NONE');
            return;
        }
        $this->load->library('admin/shipping_lib');
        $shipments = $this->shipping_lib->expectedShipmentsOfUser($seller_id);

        $this->data['shipments'] = $shipments;

        $this->layout('remittance/awb_list', 'NONE');
        return;
    }

    function sellerRemittanceCycleAWBs($seller_id = false)
    {
        if (empty($seller_id)) {
            $this->data['error'] = 'Invalid Seller ID';
            $this->layout('remittance/awb_list', 'NONE');
            return;
        }
        $this->load->library('admin/shipping_lib');
        $shipments = $this->shipping_lib->remittanceCycleAWbs($seller_id);

        $this->data['shipments'] = $shipments;

        $this->layout('remittance/awb_list', 'NONE');
        return;
    }

    function payEarlyCOD()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_ids[]',
                'label' => 'Shipments ID',
                'rules' => 'trim|required|numeric'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        //create remittance for these shipment ids

        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('admin/remittance_lib');

        $wallet_adjust = false;
        if ($this->input->post('walet_adjustment') == 'yes')
            $wallet_adjust = true;

        if (!$this->remittance_lib->createRemittanceByShipmentID($shipping_ids, $wallet_adjust)) {
            $this->data['json'] = array('error' => 'Unable to create remittance');
            $this->layout(false, 'json');
            return;
        }

        $this->data['json'] = array('success' => 'Remittance Created');
        $this->layout(false, 'json');
    }

    function payRemittanceCyclePartial()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_ids[]',
                'label' => 'Shipments ID',
                'rules' => 'trim|required|numeric'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        //create remittance for these shipment ids

        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('admin/remittance_lib');

        $wallet_adjust = false;
        if ($this->input->post('walet_adjustment') == 'yes')
            $wallet_adjust = true;

        if (!$this->remittance_lib->createRemittanceByShipmentID($shipping_ids,  $wallet_adjust)) {
            $this->data['json'] = array('error' => 'Unable to create remittance');
            $this->layout(false, 'json');
            return;
        }

        $this->data['json'] = array('success' => 'Remittance Created');
        $this->layout(false, 'json');
    }
}
