<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchise_pincodes extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/franchies_pincodes');
        $this->userHasAccess('franchise_pincodes');
        $this->load->model('User_logs_model');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'list', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {

            case 'list':
                $inner_content = $this->pincode_list($page_no);
                break;
            case 'listexport':
                $inner_content = $this->pincode_list_export();
                break;
            case 'upload':
                $inner_content = $this->upload($page_no);
                break;

            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('franchise_pincodes/index');
    }

    function pincode_list($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers();

        $this->data['couriers'] = $couriers;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['pincode'])) {
            $apply_filters['pincode'] = $filter['pincode'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $total_row = $this->franchies_pincodes->countPincodes($apply_filters);
        $config = array(
            'base_url' => base_url('admin/franchise_pincodes/v/list'),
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
        $pincodes = $this->franchies_pincodes->getPincodesList($limit, $offset, $apply_filters);

        $this->data['couriers'] = $couriers;
        $this->data['pincodes'] = $pincodes;
        $this->data['filter'] = $filter;

        return $this->load->view('admin/franchise_pincodes/pages/pincodes', $this->data, true);
    }

    function pincode_list_export()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['pincode'])) {
            $apply_filters['pincode'] = $filter['pincode'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $query = $this->franchies_pincodes->getPincodesList(500000, 0, $apply_filters, true);

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'pincodes.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');

        $header = array("Pincode",  "City", "State", "COD Delivery", "Prepaid Delivery", "Pickup", "Reverse Pickup");
        fputcsv($file, $header);
        while ($pincode = $export->next()) {
            $row = array(
                $pincode->pincode,
               ucwords($pincode->city),
                ucwords($pincode->state_code),
                ucwords($pincode->cod),
                ucwords($pincode->prepaid),
                ucwords($pincode->pickup),
                ucwords($pincode->is_reverse_pickup)
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function edit_pincode()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pincode_id',
                'label' => 'Pincode ID',
                'rules' => 'trim|required|numeric',
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
        }

        $pincode = $this->franchies_pincodes->getByID($this->input->post('pincode_id'));
        if (!$pincode) {
            $this->data['json'] = array('error' => 'Pincode Not Available');
            $this->layout(false, 'json');
        }

        $this->data['pincode'] = $pincode;

        $this->layout('franchise_pincodes/edit_pincode', 'NONE');
    }


    function save_pincode()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pincode_id',
                'label' => 'Pincode ID',
                'rules' => 'trim|required|numeric[6]',
            ),
            array(
                'field' => 'cod',
                'label' => 'COD',
                'rules' => 'trim|required|in_list[Y,N]',
            ),
            array(
                'field' => 'prepaid',
                'label' => 'Prepaid',
                'rules' => 'trim|required|in_list[Y,N]',
            ),
            array(
                'field' => 'pickup',
                'label' => 'Pickup',
                'rules' => 'trim|required|in_list[Y,N]',
            ),
            array(
                'field' => 'is_reverse_pickup',
                'label' => 'Reverse Pickup',
                'rules' => 'trim|required|in_list[Y,N]',
            ),
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|numeric|max_length[6]|min_length[6]',
            ),
            array(
                'field' => 'city',
                'label' => 'City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'state_code',
                'label' => 'State',
                'rules' => 'trim|required',
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
        }

        $this->franchies_pincodes->getByID($this->input->post('pincode_id'));
        // if(!empty($pincode))
        // {
        //     $new_pincode=json_encode($pincode);
        //     $lastid = $this->User_logs_model->saveuserLogInDB('',$new_pincode,'admin_error');
        // }
       
        // $temp_request = isset($_POST)?$_POST:'';
        // $new_request= json_encode($temp_request);
        // $this->User_logs_model->updateLogInDB($lastid,'', 'Update Franchise Pincode Details.'.$new_request.')','admin_error');

        $save = array(
            'cod' => $this->input->post('cod'),
            'prepaid' => $this->input->post('prepaid'),
            'pickup' => $this->input->post('pickup'),
            'is_reverse_pickup' => $this->input->post('is_reverse_pickup'),
            'pincode' => $this->input->post('pincode'),
            'hubname' => $this->input->post('hubname'),
            'oda' => $this->input->post('oda'),
            'isfuturedeactive' => $this->input->post('isfuturedeactive'),
            'svccode' => $this->input->post('svccode'),
            'process_code' => $this->input->post('process_code'),
            'area_code' => $this->input->post('area_code'),
            'hubzonename' => $this->input->post('hubzonename'),
            'city' => $this->input->post('city'),
            'state_code' => $this->input->post('state_code'),
            'businessunit' => $this->input->post('businessunit'),
            'businessflow' => $this->input->post('businessflow'),
            'businessservice' => $this->input->post('businessservice'),
            'billingzone' => $this->input->post('billingzone'),

        );

        $this->franchies_pincodes->update($this->input->post('pincode_id'), $save);

        $this->data['json'] = array('success' => 'pincode updated');
        $this->layout(false, 'json');
    }

    function upload()
    {
        if (!$this->franchies_pincodes->uploadPincodes()) {
            $this->data['error'] = $this->franchies_pincodes->get_error();
        } else {
            $this->session->set_flashdata('success', 'Pincode uploaded successfully');
            redirect('admin/franchise_pincodes/v/upload', true);
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriersDetails();
        $this->data['couriers'] = $couriers;

        return $this->load->view('admin/franchise_pincodes/pages/upload', $this->data, true);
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
}
