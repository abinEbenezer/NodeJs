<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Weight extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/weight_lib');
        //$this->userHasAccess('weight');
        $this->load->model('User_logs_model');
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

    function v($page_type = 'weight_upload', $page = 1)
    {
        $inner_content = '';
        switch ($page_type) {
            case 'weight_upload':
                $inner_content = $this->weightUpload();
                break;
            case 'upload_history':
                $inner_content = $this->uploadHistory($page);
                break;
            case 'pending_weight':
                $inner_content = $this->pendingWeight($page);
                break;
            case 'cargo_weight_pending':
                $inner_content = $this->CargoPendingWeight($page);
                break;
                case 'cargo_weight_pending_rsc':
                    $inner_content = $this->CargoPendingWeight_rsc($page);
                    break;
            case 'weight_uploaded':
                $inner_content = $this->uploadedWeight($page);
                break;
            case 'product_report':
                $inner_content = $this->product_report($page);
                break;
            case 'credit_upload':
                $inner_content = $this->creditUpload();
                break;
            case 'credit_notes':
                $inner_content = $this->creditNotes();
                break;
            default:
                $inner_content = $this->weightUpload();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['page_type'] = $page_type;
        $this->layout('weight/view');
    }

    function product_report($page = 1)
    {
        $per_page = $this->input->get('perPage');

        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;


        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['comparison'] = 'product';
        $apply_filters['start_date'] = strtotime("first day of last month midnight");
        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['comparison'])) {
            $apply_filters['comparison'] = strtolower($filter['comparison']);
        }

        $filter['comparison'] = $apply_filters['comparison'];

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);


        if (!empty($filter['product'])) {
            $apply_filters['product'] = $filter['product'];
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $total_row = $this->weight_lib->countProductWeightHistory($apply_filters);
        $config = array(
            'base_url' => base_url('admin/weight/v/product_report'),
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

        $this->load->library('admin/user_lib');
        $seller_details = $this->user_lib->getUserList();
        $this->data['users'] = $seller_details;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers();
        $this->data['couriers'] = $couriers;



        $records = $this->weight_lib->getProductWeightHistory(50, 0, $apply_filters);

        $this->data['records'] = $records;


        $this->data['filter'] = $filter;
        return $this->load->view('admin/weight/pages/product_report', $this->data, true);
    }

    function exportProductReport()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['comparison'] = 'product';

        $apply_filters['start_date'] = strtotime("first day of last month midnight");
        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['comparison'])) {
            $apply_filters['comparison'] = strtolower($filter['comparison']);
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);


        if (!empty($filter['product'])) {
            $apply_filters['product'] = $filter['product'];
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }


        $records = $this->weight_lib->getProductWeightHistory(10000, 0, $apply_filters);

        $filename = 'products_weight.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Product", "0.5KG", "1KG", "1.5KG", "2KG", "2-4KG", "5KG", "5-10KG", "Above 10KG");
        switch ($apply_filters['comparison']) {
            case 'seller':
                $header[0] = "Seller";
                break;
            case 'courier':
                $header[0] = "Courier";
                break;
        }
        fputcsv($file, $header);
        foreach ($records as $record) {
            switch ($apply_filters['comparison']) {
                case 'seller':
                    $first = ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')');
                    break;
                case 'courier':
                    $first = ucwords($record->courier_name);
                    break;
                default:
                    $first = ucwords($record->product_name);
            }
            $row = array(
                $first,
                $record->slab_500,
                $record->slab_1000,
                $record->slab_1500,
                $record->slab_2000,
                $record->slab_4000,
                $record->slab_5000,
                $record->slab_10000,
                $record->slab_above_10000,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    private function uploadedWeight($page = 1)
    {


        $filter = $this->input->get('filter');

        $view = 'seller';

        if (!empty($filter['view_by'])) {
            $view  = $filter['view_by'];
        }

        switch ($view) {
            case 'seller':
                return  $this->uploadedHistorySellerWise($page);
                break;
            case 'awb':
                return  $this->uploadedHistoryAWBWise($page);
                break;
            default:
        }
    }

    function uploadedHistorySellerWise($page = 1)
    {
        
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        $records = $this->weight_lib->getUploadedHistorySellerWise($apply_filters);


        $this->load->library('admin/user_lib');
        $seller_details = $this->user_lib->getUserList();
        $this->data['users'] = $seller_details;

        $this->data['records'] = $records;


        $this->data['filter'] = $filter;
        return $this->load->view('admin/weight/pages/uploaded_history_seller_wise', $this->data, true);
    }

    function uploadedHistoryAWBWise($page = 1)
    {

        $per_page = $this->input->get('perPage');

        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;


        $apply_filters['start_date'] = strtotime("-30 days midnight");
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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        $total_row = $this->weight_lib->countWeightUploadedHistory($apply_filters);
        $config = array(
            'base_url' => base_url('admin/weight/v/weight_uploaded'),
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

        $this->load->library('admin/user_lib');
        $seller_details = $this->user_lib->getUserList();
        $this->data['users'] = $seller_details;



        $records = $this->weight_lib->getWeightUploadedHistory($limit, $offset, $apply_filters);

        $this->data['records'] = $records;


        $this->data['filter'] = $filter;
        return $this->load->view('admin/weight/pages/weight_uploaded', $this->data, true);
    }

    private function creditNotes($page = 1)
    {

        $this->load->library('admin/weight_credits');
        $per_page = $this->input->get('perPage');

        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;


        $filter = $this->input->get('filter');
        $apply_filters = array();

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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        $total_row = $this->weight_credits->countWeightCreditHistory($apply_filters);
        $config = array(
            'base_url' => base_url('admin/weight/v/credit_notes'),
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

        // $this->load->library('admin/user_lib');
        // $seller_details = $this->user_lib->getUserList();
        // $this->data['users'] = $seller_details;

        $records = $this->weight_credits->getWeightCreditHistory($limit, $offset, $apply_filters);

        $this->data['records'] = $records;


        $this->data['filter'] = $filter;
        return $this->load->view('admin/weight/pages/credit_notes', $this->data, true);
    }

    function export_credit_notes($type = false, $id = false)
    {

        if (!$id)
            return false;

        switch ($type) {
            case 'seller':
                $this->exportCreditSellerWise($id);
                break;
            case 'awb':
                $this->exportCreditAWBWise($id);
                break;
            default:
        }
    }

    private function exportCreditAWBWise($id = false)
    {
        if (!$id)
            return false;

        $this->load->library('admin/weight_credits');
        $records = $this->weight_credits->getWeightCreditHistoryAWB($id);

        $filename = 'Credit_AWB_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("AWB Number", "Seller", "Old Weight", "New Weight", "Old Charges", "New Charges", "Refunded Amount", "Remarks");
        fputcsv($file, $header);
        foreach ($records as $record) {
            $row = array(
                $record->awb_number,
                ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')'),
                $record->before_weight,
                $record->after_weight,
                $record->before_charges,
                $record->after_charges,
                $record->amount,
                $record->notes
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    private function exportCreditSellerWise($id = false)
    {
        if (!$id)
            return false;

        $this->load->library('admin/weight_credits');
        $records = $this->weight_credits->getWeightCreditHistorySeller($id);

        $filename = 'Credit_Seller_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller Company", "Seller Name", "Amount");
        fputcsv($file, $header);
        foreach ($records as $record) {
            $row = array(
                ucwords($record->company_name),
                ucwords($record->fname . ' ' . $record->lname),
                $record->amount,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportUploadedWeight($page = 1)
    {

        $filter = $this->input->get('filter');

        $view = 'seller';

        if (!empty($filter['view_by'])) {
            $view  = $filter['view_by'];
        }


        switch ($view) {
            case 'seller':
                return  $this->exportUploadedHistorySellerWise();
                break;
            case 'awb':
                return  $this->exportUploadedHistoryAWBWise();
                break;
            default:
        }
    }

    function exportUploadedHistorySellerWise()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        $records = $this->weight_lib->getUploadedHistorySellerWise($apply_filters);

        $filename = 'WeightUploadedSellerWise' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller ID", "Seller Name", "Seller Company", "Shipment Count", "Applied Charges (FWD)", "Applied Charges (RTO)", "Pending Charges (FWD)", "Pending Charges (RTO)", "Remittance on Hold");
        fputcsv($file, $header);
        foreach ($records as $record) {
            $row = array(
                $record->user_id,
                ucwords($record->fname . ' ' . $record->lname),
                ucwords($record->company_name),
                $record->total_shipments,
                round($record->extra_weight_charges),
                round($record->rto_extra_weight_charges),
                round($record->pending_weight_charges),
                round($record->pending_rto_weight_charges),
                round($record->remittance_on_hold_amount)

            );

            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportUploadedHistoryAWBWise()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }


        $query = $this->weight_lib->exportWeightUploadedHistory(1000000, 0, $apply_filters);

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);


        $filename = 'Weight_applied_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment Date", "Weight Applied Date", "Seller", "AWB Number", "Courier", "Seller Entered Weight", "Billed Weight", "Seller LxBxH",  "Courier Billed Weight", "Courier Actual Weight", "Courier Vol. Weight", "Courier LxBxH", "Charged Weight", "Weight Charges Applied", "Extra Weight Charges", "RTO Extra Weight Charges");
        fputcsv($file, $header);
        while ($record = $export->next()) {
            $extra_weight_charges_applied = 'no';
            if ($record->extra_weight_charges > 0)
                $extra_weight_charges_applied = 'yes';
            $row = array(
                date('Y-m-d', $record->created),
                date('Y-m-d', $record->weight_applied_date),
                ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')'),
                $record->awb_number,
                ucwords($record->courier_name),
                (!empty($record->package_weight)) ? $record->package_weight : '0',
                (!empty($record->calculated_weight)) ? $record->calculated_weight : '0',
                ((!empty($record->package_length)) ? $record->package_length : '0') . 'x' .
                    ((!empty($record->package_breadth)) ? $record->package_breadth : '0') . 'x' .
                    ((!empty($record->package_height)) ? $record->package_height : '0'),
                (!empty($record->courier_billed_weight)) ? $record->courier_billed_weight : '0',
                (!empty($record->courier_actual_weight)) ? $record->courier_actual_weight : '0',
                (!empty($record->courier_volumetric_weight)) ? $record->courier_volumetric_weight : '0',
                ((!empty($record->courier_length)) ? $record->courier_length : '0') . 'x' .
                    ((!empty($record->courier_breadth)) ? $record->courier_breadth : '0') . 'x' .
                    ((!empty($record->courier_height)) ? $record->courier_height : '0'),
                $record->charged_weight,
                ucwords($extra_weight_charges_applied),
                ($extra_weight_charges_applied == 'yes') ? round($record->extra_weight_charges, 2) : round($record->pending_weight_charges, 2),
                ($extra_weight_charges_applied == 'yes') ? round($record->rto_extra_weight_charges, 2) : (($record->ship_status == 'rto') ? round($record->pending_weight_charges, 2) : '0')


            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    private function pendingWeight()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
       

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date'] = strtotime("last day of last month 23:59:59");


        if (!empty($filter['start_date'])) {           
            $apply_filters['start_date'] = strtotime($filter['start_date'].'00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {            
            $apply_filters['end_date']  = strtotime($filter['end_date']. ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
            //pr($filter['end_date']);die;
        }
        //pr($apply_filters);
        $month_wise = $this->weight_lib->monthWisePendingWeightCount($apply_filters);

        $courier_wise = $this->weight_lib->courierPendingWeightCount($apply_filters);


        $this->data['filter'] = $filter;

        $this->data['month_wise'] = $month_wise;

        $this->data['courier_wise'] = $courier_wise;

        return $this->load->view('admin/weight/pages/pending_weight', $this->data, true);
    }

    // private function pendingWeight()
    // {
    //     $filter = $this->input->get('filter');
    //     $apply_filters = array();
        
    //     $apply_filters['start_date'] = strtotime("today midnight");
    //     $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

    //     if (!empty($filter['start_date'])) {
    //         $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
    //     } else {
    //         $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
    //     }

    //     if (!empty($filter['end_date'])) {
    //         $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
    //     } else {
    //         $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
    //     }


    //     $month_wise = $this->weight_lib->monthWisePendingWeightCount($apply_filters);

    //     $courier_wise = $this->weight_lib->courierPendingWeightCount($apply_filters);


    //     $this->data['filter'] = $filter;

    //     $this->data['month_wise'] = $month_wise;

    //     $this->data['courier_wise'] = $courier_wise;

    //     return $this->load->view('admin/weight/pages/pending_weight', $this->data, true);
    // }

  

    private function creditUpload()
    {
        if (!$this->weight_lib->creditFileUpload()) {
            $this->data['error'] = $this->weight_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'File uploaded successfully');
            redirect('admin/weight/v/credit_upload', true);
        }

        return $this->load->view('admin/weight/pages/credit_upload', $this->data, true);
    }

    private function weightUpload()
    {
        if (!$this->weight_lib->weightFileUpload()) {
            $this->data['error'] = $this->weight_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'File uploaded successfully');
            redirect('admin/weight/v/weight_upload', true);
        }

        return $this->load->view('admin/weight/pages/weight_upload', $this->data, true);
    }

    private function uploadHistoryAWBWise($page = 1)
    {

        $per_page = $this->input->get('perPage');

        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;


        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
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

        $total_row = $this->weight_lib->countWeightUploadHistory($apply_filters);
        $config = array(
            'base_url' => base_url('admin/weight/v/upload_history'),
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


        //weight whihc is upladed but not charged to seller
        $records = $this->weight_lib->getWeightUploadHistory(50, 0, $apply_filters);

        $this->data['records'] = $records;


        $this->data['filter'] = $filter;
        return $this->load->view('admin/weight/pages/upload_history', $this->data, true);
    }

    private function uploadHistory()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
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

        $records = $this->weight_lib->getUploadHistorySellerWise($apply_filters);

        $this->data['records'] = $records;


        $this->data['filter'] = $filter;
        return $this->load->view('admin/weight/pages/upload_history_seller_wise', $this->data, true);
    }

    function sellerAWBexportCSV()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if (!empty($filter['company_type'])) {
            $apply_filters['company_type'] = $filter['company_type'];
        }

        $query = $this->weight_lib->exportWeightUploadHistory(1000000, 0, $apply_filters);

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'Weight_uploaded_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment Date", "Weight Upload Date", "Weight Applied Date",  "Dispute Status", "Seller", "Company Type", "AWB Number", "Courier", "Seller Entered Weight", "Seller Charged Weight", "Seller LxBxH",  "Courier Billed Weight", "Courier Actual Weight", "Courier Vol. Weight", "Courier LxBxH", "Products");
        fputcsv($file, $header);
        while ($record = $export->next()) {

            if ($record->dispute_raised > 0 && $record->dispute_closed > 0) {
                $status = 'Closed';
            } else if($record->dispute_raised > 0 && $record->dispute_closed == 0) {
                $status = 'Raised';
            }else{
                $status = '';
            }

            $row = array(
                date('Y-m-d', $record->created),
                date('Y-m-d', $record->weight_upload_date),
                (!empty($record->applied_date)) ? date('Y-m-d', $record->applied_date) : '',
                $status,
                ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')'),
                ucwords($record->is_franchise),
                $record->awb_number,
                ucwords($record->courier_name),
                (!empty($record->package_weight)) ? $record->package_weight : '0',
                (!empty($record->calculated_weight)) ? $record->calculated_weight : '0',
                ((!empty($record->package_length)) ? $record->package_length : '0') . 'x' .
                    ((!empty($record->package_breadth)) ? $record->package_breadth : '0') . 'x' .
                    ((!empty($record->package_height)) ? $record->package_height : '0'),
                (!empty($record->courier_billed_weight)) ? $record->courier_billed_weight : '0',
                (!empty($record->courier_actual_weight)) ? $record->courier_actual_weight : '0',
                (!empty($record->courier_volumetric_weight)) ? $record->courier_volumetric_weight : '0',
                ((!empty($record->courier_length)) ? $record->courier_length : '0') . 'x' .
                    ((!empty($record->courier_breadth)) ? $record->courier_breadth : '0') . 'x' .
                    ((!empty($record->courier_height)) ? $record->courier_height : '0'),
                ucwords($record->product_name)

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function seller_awb_list()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'user_id',
                'label' => 'User ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'start_date',
                'label' => 'From Date',
                'rules' => 'trim'
            ),
            array(
                'field' => 'end_date',
                'label' => 'End Date',
                'rules' => 'trim'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['error'] = strip_tags(validation_errors());
            $this->layout('weight/pages/seller_awb_list', 'NONE');
            return;
        }

        $user_id = $this->input->post('user_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');



        $apply_filters = array();
        $apply_filters['seller_id'] = $user_id;

        if (!empty($start_date))
            $apply_filters['start_date'] = strtotime(trim($start_date) . ' 00:00:00');

        if (!empty($end_date))
            $apply_filters['end_date'] = strtotime(trim($end_date) . ' 23:59:59');

        $records = $this->weight_lib->getWeightUploadHistory(1000000, 0, $apply_filters);

        $this->data['records'] = $records;

        $this->layout('weight/pages/seller_awb_list', 'NONE');
        return;
    }

    function apply_shipment_id_weight()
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

        //apply weight for these shipments

        $shipping_ids = $this->input->post('shipping_ids');

        foreach ($shipping_ids as $ship_id) {
            $this->weight_lib->applyWeight($ship_id);
        }
        $this->data['json'] = array('success' => 'Weight applied successfully');
        $this->layout(false, 'json');
        return;
    }

    function apply_user_id_weight()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'user_ids[]',
                'label' => 'User ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'start_date',
                'label' => 'Start Date',
                'rules' => 'trim'
            ),
            array(
                'field' => 'end_date',
                'label' => 'End Date',
                'rules' => 'trim'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        //apply weight for these users

        $user_ids = $this->input->post('user_ids');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
             

        $apply_filters = array();
        $apply_filters['seller_id_in'] = $user_ids;

        if (!empty($start_date))
            $apply_filters['start_date'] = strtotime(trim($start_date) . ' 00:00:00');

        if (!empty($end_date))
            $apply_filters['end_date'] = strtotime(trim($end_date) . ' 23:59:59');

        $records = $this->weight_lib->getWeightUploadHistory(1000000, 0, $apply_filters);
        if (!empty($records))
            foreach ($records as $record) {
                $this->weight_lib->applyWeight($record->shipment_id);
            }

        $this->data['json'] = array('success' => 'Weight applied successfully');
        $this->layout(false, 'json');
        return;
    }

    function apply_pending_weight_charges()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_ids[]',
                'label' => 'Shipment IDs',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'action',
                'label' => 'Action',
                'rules' => 'trim|required|in_list[apply,reverse]'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        //apply weight for these users

        $shipment_ids = $this->input->post('shipping_ids');
        $action = $this->input->post('action');

        if (empty($shipment_ids)) {
            $this->data['json'] = array('error' => 'Please select shipments.');
            $this->layout(false, 'json');
            return;
        }

        $this->load->library('admin/apply_weight');

        foreach ($shipment_ids as $shipment_id) {
            $apply_weight = new Apply_weight();
            $apply_weight->setShipmentID($shipment_id);
            $apply_weight->setWonBy(($action == 'apply') ? 'courier' : 'seller');
            $apply_weight->applyAndSavePendingWeightCharges();
        }


        $this->data['json'] = array('success' => 'Applied successfully');
        $this->layout(false, 'json');
        return;
    }

     function CargoPendingWeight()
    {
        
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date']   = strtotime("last day of last month 23:59:59");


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

        $apply_filters['is_franchise'] = 'yes';
        $apply_filters['is_rsc'] = 'no';
        $month_wise_B2C = $this->weight_lib->monthWisePendingWeightCountForB2C($apply_filters);

        $month_wise_B2B = $this->weight_lib->monthWisePendingWeightCountForB2B($apply_filters);

        //pr($month_wise);

        $seller_wise_b2c = $this->weight_lib->sellerwisePendingWeight_B2C($apply_filters);
        $seller_wise_b2b = $this->weight_lib->sellerwisePendingWeight_B2B($apply_filters);

        $this->data['filter'] = $filter;

        $this->data['month_wise_b2c'] = $month_wise_B2C;
        $this->data['month_wise_b2b'] = $month_wise_B2B;
        $this->data['is_rsc'] = 'no';
        $this->data['seller_shipment']  = $seller_wise_b2c;
        $this->data['seller_shipment1'] = $seller_wise_b2b;
        return $this->load->view('admin/weight/pages/cargo_weight_pending', $this->data, true);
    }
    function CargoPendingWeight_rsc()
    {
        
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("first day of last month midnight");

        $apply_filters['end_date']   = strtotime("last day of last month 23:59:59");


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

        $apply_filters['is_franchise'] = 'yes';
        $apply_filters['is_rsc'] = 'yes';
        $month_wise_B2C = $this->weight_lib->monthWisePendingWeightCountForB2C($apply_filters);

        $month_wise_B2B = $this->weight_lib->monthWisePendingWeightCountForB2B($apply_filters);

        //pr($month_wise);

        $seller_wise_b2c = $this->weight_lib->sellerwisePendingWeight_B2C($apply_filters);
        $seller_wise_b2b = $this->weight_lib->sellerwisePendingWeight_B2B($apply_filters);

        $this->data['filter'] = $filter;

        $this->data['month_wise_b2c'] = $month_wise_B2C;
        $this->data['month_wise_b2b'] = $month_wise_B2B;
        $this->data['is_rsc'] = 'yes';

        $this->data['seller_shipment']  = $seller_wise_b2c;
        $this->data['seller_shipment1'] = $seller_wise_b2b;
        return $this->load->view('admin/weight/pages/cargo_weight_pending', $this->data, true);
    }
}
