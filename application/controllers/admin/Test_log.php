<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Test_log extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/user_lib');
        $this->load->library('admin/orders_lib');
        $this->load->library('admin/user_lib');
    }

    function index($page = 1)
    {
      //  error_reporting(0);
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $filter = $this->input->get('filter');
        $apply_filters = array();
        
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        $apply_filters['start_date'] = date('Y-m-d 23:59:59');
       
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = trim($filter['start_date']) . ' 00:00:00';
        } else {
            $filter['start_date'] = date('Y-m-d');
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = trim($filter['end_date']) . ' 23:59:59';
        } else {
            $filter['end_date'] = date('Y-m-d');
        }

        $total_row = $this->orders_lib->countBySellerID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/test_log/index'),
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
        $this->data['limit']         = $limit;
        $this->data['offset']        = $offset;
        $this->data['filter']        = $filter;
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {
                $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
              }
        }
        $this->data['seller_name'] = $selleid;
        //if(($filter['start_date'] !='') && ($filter['end_date'] !='') && $filter['seller_id'] != '' && ($filter['seller_id'] != 'Undefined')){
            $this->data['all_Details'] = $this->orders_lib->get_allDetails($limit, $offset, $apply_filters);
       // }
        $this->layout('log/log_details');
    }

    public function detailByLog()
    {
        $data = array();
		$log_detail_data = $this->input->get('log_details_data');
        $response  = $this->orders_lib->get_logDetails($log_detail_data);
        if(!empty($response))
        {
            
            $data = array('message_details'   => $response->message,
                          'data_details'      => $response->data,				              						  
            );
            $this->data['json'] = array('success' => 'Log Details View Successfully.', 'data_get' => $data);
            echo json_encode($this->data['json']);                		
        }
        else
        {
            $data = array('message' => $this->form_validation->error_array());
            echo json_encode($data);die;
        }

    }
    
    function panel_logdetails($page = 1)
    {
      
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $filter = $this->input->get('filter');
        $apply_filters = array();
        
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        $apply_filters['start_date'] = date('Y-m-d 23:59:59');
       
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = trim($filter['start_date']) . ' 00:00:00';
        } else {
            $filter['start_date'] = date('Y-m-d');
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = trim($filter['end_date']) . ' 23:59:59';
        } else {
            $filter['end_date'] = date('Y-m-d');
        }

        $total_row = $this->orders_lib->countBySellerID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/test_log/panel_logdetails'),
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
        $this->data['limit']         = $limit;
        $this->data['offset']        = $offset;
        $this->data['filter']        = $filter;
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {
                $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
              }
        }
        $this->data['seller_name'] = $selleid;
        $this->data['all_Details'] = $this->orders_lib->get_allPannelDetails($limit, $offset, $apply_filters);
        $this->layout('log/panel_logDetails');
    }

    public function Paneldetails()
    {
        $data = array();
		$log_detail_data = $this->input->get('log_details_data');
        $response        = $this->orders_lib->get_pannellogDetails($log_detail_data);
        if(!empty($response))
        {
            
            $data = array('message_details'   => $response->olddetails,
                          'data_details'      => $response->newdetails,				              						  
            );
            $this->data['json'] = array('success' => 'Log Details View Successfully.', 'data_get' => $data);
            echo json_encode($this->data['json']);                		
        }
        else
        {
            $data = array('message' => $this->form_validation->error_array());
            echo json_encode($data);die;
        }

    }
}