<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rsc_cargo_pincodes extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/rsc_cargo_pincode_lib');
        $this->userHasAccess('rsc_cargo_pincodes'); 
        $this->load->library('session'); 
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
        $this->layout('rsc_cargo_pincode/index');
    }

    function pincode_list($page = 1)
    {
        
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $order_type = 'cargo';

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers($order_type);

        $this->data['couriers'] = $couriers;
        $filter = $this->input->get('filter');
        $apply_filters = array();


        // if (!empty($filter['pincode'])) {
        //     $apply_filters['pincode'] = $filter['pincode'];
        // }

        if (!empty($filter['pincode'])) {
            $apply_filters['pincode'] = array_map('trim', explode(',', $filter['pincode']));
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $apply_filters['order_type'] = $order_type;
      
        $total_row = $this->rsc_cargo_pincode_lib->countPincodes($apply_filters);
      
        $config = array(
            'base_url' => base_url('admin/rsc_cargo_pincodes/v/list'),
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
        $pincodes = $this->rsc_cargo_pincode_lib->getPincodesList($limit, $offset, $apply_filters);   
        $this->data['couriers'] = $couriers;
        $this->data['pincodes'] = $pincodes;
        $this->data['filter']   = $filter;
        
    // }
    // else{
    //     $pincodes = '';
    //     $this->data['offset'] =0;
    //     $this->data['limit'] =0;
    //     $this->data['couriers'] ='';
    //     $this->data['total_records'] = 0;
    //     $this->data['filter'] ='';
    // }
        $this->data['userId'] = $this->user->user_id;
        return $this->load->view('admin/rsc_cargo_pincode/pages/pincodes', $this->data, true);
    }

    function pincode_list_export()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        // if (!empty($filter['pincode'])) {
        //     $apply_filters['pincode'] = $filter['pincode'];
        // }
        if (!empty($filter['pincode'])) {
            $apply_filters['pincode'] = array_map('trim', explode(',', $filter['pincode']));
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $query = $this->rsc_cargo_pincode_lib->getPincodesList(500000, 0, $apply_filters, true);

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'rsc_cargo_pincodes.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Pincode", "Area Code", "Svc Code","Hub Name","Hub Zone Name", "City","State", "Bussiness Unit", "Bussiness Flow", "Bussiness Service", "Cod","Prepaid","Pickup","Oda","Reverse Pickup","Future Deactive","Billing Zone","On Approval");
        fputcsv($file, $header);
        while ($pincode = $export->next()) {
            $row = array(
                $pincode->pincode,
                ucwords($pincode->areacode),
                ucwords($pincode->svccode),
                ucwords($pincode->hubname),
                ucwords($pincode->hubzonename),
                ucwords($pincode->hubcity),
                ucwords($pincode->hubstate),
                ucwords($pincode->businessunit),
                ucwords($pincode->businessflow),
                ucwords($pincode->businessservice),
                ucwords($pincode->cod),
                ucwords($pincode->prepaid),
                ucwords($pincode->pickup),
                ucwords($pincode->oda),
                ucwords($pincode->hasreversepickupservice),
                ucwords($pincode->isfuturedeactive),
                ucwords($pincode->billingzone),
                ucwords($pincode->on_approval)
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

        $pincode = $this->rsc_cargo_pincode_lib->getByID($this->input->post('pincode_id'));
        if (!$pincode) {
            $this->data['json'] = array('error' => 'Pincode Not Available');
            $this->layout(false, 'json');
        }

        $this->data['pincode'] = $pincode;
        $this->data['userId'] = $this->user->user_id;

        $this->layout('rsc_cargo_pincode/edit_pincode', 'NONE');
    }

    function add_pincode()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|numeric|exact_length[6]',
            ),
            array(
                'field' => 'area_code',
                'label' => 'Area Code',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'svccode',
                'label' => 'Svc Code',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'hubname',
                'label' => 'Hub Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'hubzonename',
                'label' => 'Hub Zone Name',
                'rules' => 'trim|required',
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
            array(
                'field' => 'businessunit',
                'label' => 'Business Unit',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'businessflow',
                'label' => 'Business Flow',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'businessservice',
                'label' => 'Business Service',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'cod',
                'label' => 'COD',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'prepaid',
                'label' => 'Prepaid',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'pickup',
                'label' => 'Pickup',
                'rules' => 'trim|required|in_list[N,Y]',
            ),
            array(
                'field' => 'reverse_service',
                'label' => 'Reverse Pickup',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'isfuturedeactive',
                'label' => 'Future Deactive',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'billingzone',
                'label' => 'Billing Zone',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'oda',
                'label' => 'Oda',
                'rules' => 'trim|required|in_list[N,Y]',
            ),
            array(
                'field' => 'on_approval',
                'label' => 'On Approval',
                'rules' => 'trim|required|in_list[0,1]',
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run())
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
        }

        $pincode = $this->input->post('pincode');
        $getpincode = $this->rsc_cargo_pincode_lib->checkpincodeindb($pincode);
        if(empty($getpincode))
        {
            $save = array(
                'pincode'          => $this->input->post('pincode'),
                'areacode'         => $this->input->post('area_code'),
                'svccode'          => $this->input->post('svccode'),
                'hubname'          => $this->input->post('hubname'),
                'hubzonename'      => $this->input->post('hubzonename'),
                'hubcity'          => $this->input->post('city'),
                'hubstate'         => $this->input->post('state_code'),
                'businessunit'     => $this->input->post('businessunit'),
                'businessflow'     => $this->input->post('businessflow'),
                'businessservice'  => $this->input->post('businessservice'),
                'cod'              => $this->input->post('cod'),
                'prepaid'          => $this->input->post('prepaid'),
                'pickup'           => $this->input->post('pickup'),
                'oda'              => $this->input->post('oda'),
                'hasreversepickupservice'  => $this->input->post('reverse_service'),  
                'isfuturedeactive' => $this->input->post('isfuturedeactive'),
                'billingzone'      => $this->input->post('billingzone'),
                'on_approval'      => $this->input->post('on_approval'),
            );
            $this->rsc_cargo_pincode_lib->insertpincode($save);
            $this->data['json'] = array('success' => $pincode.' '.'Pincode Added Successfully');
            $this->layout(false, 'json');
        }
        else
        {
            $this->data['json'] = array('error' => $pincode .' '."Pincode is Already Exist Please Update The Pincode.");
            $this->layout(false, 'json');
        }
    }

    function save_pincode()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|numeric|exact_length[6]',
            ),
            array(
                'field' => 'area_code',
                'label' => 'Area Code',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'svccode',
                'label' => 'Svc Code',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'hubname',
                'label' => 'Hub Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'hubzonename',
                'label' => 'Hub Zone Name',
                'rules' => 'trim|required',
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
            array(
                'field' => 'businessunit',
                'label' => 'Business Unit',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'businessflow',
                'label' => 'Business Flow',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'businessservice',
                'label' => 'Business Service',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'cod',
                'label' => 'COD',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'prepaid',
                'label' => 'Prepaid',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'pickup',
                'label' => 'Pickup',
                'rules' => 'trim|required|in_list[N,Y]',
            ),
            array(
                'field' => 'reverse_service',
                'label' => 'Reverse Pickup',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'isfuturedeactive',
                'label' => 'Future Deactive',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'billingzone',
                'label' => 'Billing Zone',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'oda',
                'label' => 'Oda',
                'rules' => 'trim|required|in_list[N,Y]',
            ),
            array(
                'field' => 'on_approval',
                'label' => 'On Approval',
                'rules' => 'trim|required|in_list[0,1]',
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
        }

        $this->rsc_cargo_pincode_lib->getByID($this->input->post('pincode_id'));

        $save = array(
            'pincode'          => $this->input->post('pincode'),
            'areacode'         => $this->input->post('area_code'),
            'svccode'          => $this->input->post('svccode'),
            'hubname'          => $this->input->post('hubname'),
            'hubzonename'      => $this->input->post('hubzonename'),
            'hubcity'          => $this->input->post('city'),
            'hubstate'         => $this->input->post('state_code'),
            'businessunit'     => $this->input->post('businessunit'),
            'businessflow'     => $this->input->post('businessflow'),
            'businessservice'  => $this->input->post('businessservice'),
            'cod'              => $this->input->post('cod'),
            'prepaid'          => $this->input->post('prepaid'),
            'pickup'           => $this->input->post('pickup'),
            'oda'              => $this->input->post('oda'),
            'hasreversepickupservice'  => $this->input->post('reverse_service'),  
            'isfuturedeactive' => $this->input->post('isfuturedeactive'),
            'billingzone'      => $this->input->post('billingzone'),
            'on_approval'      => $this->input->post('on_approval'),
        );

        $this->rsc_cargo_pincode_lib->update($this->input->post('pincode_id'), $save);
        $this->data['json'] = array('success' => 'Pincode updated');
        $this->layout(false, 'json');
    }

    function upload()
    {
        if (!$this->rsc_cargo_pincode_lib->uploadPincodes()) {
            $this->data['error'] = $this->rsc_cargo_pincode_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Pincode uploaded successfully');
            redirect('admin/rsc_cargo_pincodes/v/upload', true);
        }

        $order_type = 'cargo';
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriersDetails($order_type);
        $this->data['couriers'] = $couriers;
        $this->data['userId'] = $this->user->user_id;

        return $this->load->view('admin/rsc_cargo_pincode/pages/upload', $this->data, true);
    }

    function file_check()
    {
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (isset($_FILES['importFile']['name']) && $_FILES['importFile']['name'] != "") {
            $mime = get_mime_by_extension($_FILES['importFile']['name']);
            $fileAr = explode('.', $_FILES['importFile']['name']);
           // pr(); die;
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
