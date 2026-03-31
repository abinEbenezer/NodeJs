<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Zonal_head extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/zonal_head_lib');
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
                $inner_content = $this->zonal_head_list($page_no);
                break;
            case 'listexport':
                $inner_content = $this->zonal_head_list_export();
                break;
            case 'upload':
                $inner_content = $this->upload($page_no);
                break;

            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('zonal_head/index');
    }

    function zonal_head_list($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        // if (!empty($filter['pincode'])) {
        //     $apply_filters['pincode'] = $filter['pincode'];
        // }

        $total_row = $this->zonal_head_lib->countZonalheads($apply_filters);
       
        $config = array(
            'base_url' => base_url('admin/zonal_head/v/list'),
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
        $zonalheads = $this->zonal_head_lib->getZonalheadList($limit, $offset, $apply_filters);

        $this->data['zonalheads'] = $zonalheads;
        $this->data['filter'] = $filter;

        return $this->load->view('admin/zonal_head/pages/zonal_heads', $this->data, true);
    }

    function zonal_head_list_export()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        // if (!empty($filter['pincode'])) {
        //     $apply_filters['pincode'] = $filter['pincode'];
        // }

        $query = $this->zonal_head_lib->getZonalheadList(500000, 0, $apply_filters, true);

        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);
        
        $filename = 'zonal_heads.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Seller Id", "Zone", "Zone Head Name", "Zone Head Email Id", "Zone Head Phone No", "Area Manager Name", "Area Manager Email Id", "Area Manager Phone No","Executive Name","Executive Email Id","Executive Phone No");
        fputcsv($file, $header);
        while ($zonal_head = $export->next()) {
            $row = array(
                $zonal_head->seller_id,
                ucwords($zonal_head->zone),
                ucwords($zonal_head->zh_name),
                $zonal_head->zh_email,
                ucwords($zonal_head->zh_phone),
                $zonal_head->arm_name,
                $zonal_head->arm_email,
                $zonal_head->arm_phone,
                $zonal_head->exe_name,
                $zonal_head->exe_email,
                $zonal_head->exe_phone,

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function edit_zonal_head()
    {
       
        $zonalhead = $this->zonal_head_lib->getByID($this->input->post('zonalhead_id'));    
 
        if (!$zonalhead) {
            $this->data['json'] = array('error' => 'seller_id Not Available');
            $this->layout(false, 'json');
        }

        $this->data['zonalhead'] = $zonalhead;

        $this->layout('zonal_head/edit_zonal_head', 'NONE');
    }


    function save_zonal_head()
    {
         $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'seller_id',
                'label' => 'Seller ID',
                'rules' => 'trim|required',
            ),
        
        );

         $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
        }

        $this->zonal_head_lib->getByID($this->input->post('id'));
        
        $save = array(
            'seller_id' => $this->input->post('seller_id'),
            'zone' => $this->input->post('zone'),
            'zh_name' => $this->input->post('zh_name'),
            'zh_email' => $this->input->post('zh_email'),
            'zh_phone' => $this->input->post('zh_phone'),
            'arm_name' => $this->input->post('arm_name'),
            'arm_email' => $this->input->post('arm_email'),
            'arm_phone' => $this->input->post('arm_phone'),
            'exe_name' => $this->input->post('exe_name'),
            'exe_email' => $this->input->post('exe_email'),
            'exe_phone' => $this->input->post('exe_phone'),

        );

        $this->zonal_head_lib->update($this->input->post('id'), $save);

        $this->data['json'] = array('success' => 'zonal head updated');
        $this->layout(false, 'json');
    }

    function upload()
    {
        if (!$this->zonal_head_lib->uploadZonal_heads()) {
            $this->data['error'] = $this->zonal_head_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'zonal  uploaded successfully');
            redirect('admin/zonal_head/v/list', true);
        }


        return $this->load->view('admin/zonal_head/pages/upload', $this->data, true);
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
