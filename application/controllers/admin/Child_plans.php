<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Child_plans extends Admin_controller
{

    public function __construct()
    { 
        parent::__construct();
        $this->load->library('child_plans_lib');
        $this->userHasAccess('child_pricing_plan');
    
    }

    function index()
    {  
        self::v();
    }

    function v($page = 'plans', $page_no = 0)
    {  
        $inner_content = '';
        switch ($page) {
            case 'plans':
                $inner_content = $this->plans_list();
                break;
            case 'add_plan':
                $inner_content = $this->add_plan($page_no);
                break;
            case 'view_pricing':
                $inner_content = $this->view_pricing($page_no);
                break;
            case 'import_tariff':
                $inner_content = $this->import_tariff($page_no);
                break;    
            case 'landing':
                $inner_content = $this->landing($page_no);
                break;
            case 'consignor_list':
                    $inner_content = $this->consignor_list();
                    break;
            case 'plan_users':
                $inner_content = $this->plan_users();
                break;
            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('child_plans/index');
    }

    function plans_list($page = 1)
    { 
        $per_page = $this->input->get('perPage');
        if(!empty($this->uri->segment(5)))
        {
            $page = $this->uri->segment(5);
        }
        
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
           
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['consigner_id'])) {
            $apply_filters['consigner_id'] = $filter['consigner_id'];
        }

        $total_row = $this->child_plans_lib->countByAwbNumberID($apply_filters);
        $config = array(
            'base_url' => base_url('pincode_serviceability/v/Awb_allocated/'),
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
       //$this->user->account_id
        $this->load->library('customer_lib');
        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse();

        $plans = $this->child_plans_lib->getAllPlans($limit, $offset, $apply_filters);
        $this->data['plans'] = $plans;
       
        return $this->load->view('admin/child_plans/pages/plans', $this->data, true);
    }

    function add_plan($id = false)
    {  
 
        if ($id) {
            $plan = $this->child_plans_lib->getByID($id);
            if (empty($plan)) {
                $this->session->set_flashdata('error', 'Plan not found');
                redirect('admin/child_plans', true);
            }
            $this->data['plan_details'] = $plan;
        }
      


        $plan_exist = $this->child_plans_lib->getPlanByName($this->input->post('name'));
 
        if (!empty($plan_exist)) {
            $this->session->set_flashdata('error', 'Child Pricing Plan with this Name is alrady exist.');
            redirect('admin/child_plans', true);
        }
        
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Plan Name',
                'rules' => 'trim|required|min_length[3]|max_length[20]'
            ),
            // array(
            //     'field' => 'child_id',
            //     'label' => 'consigner Name',
            //     'rules' => 'trim|required'
            // ),
        );
      
        $this->form_validation->set_rules($config);
      
        if ($this->form_validation->run()) {
            $save = array(
                //'parent_id' => $this->user->account_id,
                //'child_id'  => $this->input->post('child_id'),
                'plan_name' => $this->input->post('name')
            );
           
            if ($id) {
                $this->child_plans_lib->updatePlan($id, $save);
            } else {
                $this->child_plans_lib->createPlan($save);
            }
           
            $this->session->set_flashdata('success', 'Details added successfully');
            redirect('admin/child_plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $plans = $this->child_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;

        $this->load->library('customer_lib');
        //$this->data['customer'] = $this->customer_lib->getUserAndWarehouse();
       

        return $this->load->view('admin/child_plans/pages/add_plan', $this->data, true);
    }

    function view_pricing($plan_id = false)
    {

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/child_plans', true);
        }

        $plan = $this->child_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/child_plans', true);
        }

        $this->data['plan_details'] = $plan;

        $landing_price_list = array();

        $landing_price_list = $this->child_plans_lib->getTariffDetailsByPlanId($plan_id);

        $this->data['tariffs'] = $landing_price_list;

        return $this->load->view('admin/child_plans/pages/view_pricing', $this->data, true);
    }

    function import_tariff($plan_id = false)
    {

        if (!$this->child_plans_lib->uploadLandingPrice()) {
            $this->data['error'] = $this->child_plans_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Pricing uploaded successfully');
            redirect('admin/child_plans', true);
        }
        
        $plan = $this->child_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/child_plans', true);
        }

        $this->data['plan'] = $plan;
 
        return $this->load->view('admin/child_plans/pages/add_pricing', $this->data, true);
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


    function plan_users()
    {
       
        $plans = $this->child_plans_lib->getUserCountByPlan();
       
        $plans_details = $this->child_plans_lib->getChildPlanDetails();
        $this->data['plans'] = $plans;
        $this->data['plans_details'] = $plans_details;
        return $this->load->view('admin/child_plans/pages/plan_users', $this->data, true);
    }


    function consignor_list($page = 1)
    { 
        $per_page = $this->input->get('perPage');
        if(!empty($this->uri->segment(5)))
        {
            $page = $this->uri->segment(5);
        }
        
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
           
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }else{
            $apply_filters['id'] = 'N/A'; // defualt
        }

        if (!empty($filter['consigner_id'])) {
            $apply_filters['consigner_id'] = $filter['consigner_id'];
        }
    
//if(!empty($apply_filters)){}

        $total_row = $this->child_plans_lib->countSellerByConsignor($apply_filters);
         
        $config = array(
            'base_url' => base_url('admin/child_plans/v/consignor_list'),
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
       
        $this->load->library('admin/user_lib');
        $seller_details = '';
        if (!empty($filter['id']))
            $seller_details = $this->user_lib->getUserListFilter($filter['id']);
        $this->data['users'] = $seller_details;

         
        $this->load->library('customer_lib');
        $custmer_details = '';
        if (!empty($filter['id']))
         $custmer_details = $this->child_plans_lib->getUserAndWarehouseByID($filter['id']);
        $this->data['customer'] = $custmer_details;

       //pr( $custmer_details ); die;
        $plans = $this->child_plans_lib->getAllConsignorList($limit, $offset, $apply_filters);
        $this->data['plans'] = $plans;


        $this->data['plan_lists'] = $this->child_plans_lib->getPlanLists();
       
        return $this->load->view('admin/child_plans/pages/consignor_list', $this->data, true);
    }


    function getConsinorList()
    {
            $user_ids = $this->input->post('user_ids');
            if(!$user_ids)
                return false;

            $customers = $this->child_plans_lib->getUserAndWarehouse($user_ids);
            $this->data['json'] = $customers;
            $this->layout(false, 'json');

    }

    function assign_planname_consignor()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'cus_id',
                'label' => 'Consigner ',
                'rules' => 'trim|required'
            ),
            // array(
            //     'field' => 'seller_id',
            //     'label' => 'Seller Name',
            //     'rules' => 'trim|required'
            // ),
            array(
                'field' => 'plan_id',
                'label' => 'Plan Name',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $cus_id = $this->input->post('cus_id');
        $plan_id = $this->input->post('plan_id');
        if(!$cus_id &&!$plan_id)
            return false;

        
        if (!empty($cus_id) && !empty($cus_id))
            $cus_ids = explode(",", $cus_id);
            $save = array(
                'child_pricing_plan_id' => $plan_id,
            );
            $this->load->library('Customer_lib');
            foreach ($cus_ids as $id) {
                $parentData = $this->customer_lib->getByID($id);
              
                $this->child_plans_lib->updateCustomerByParenetId($id, $parentData->parent_id, $save);
            }
            $this->data['json'] = array('success' => 'Success');
            $this->layout(false, 'json');
    }
    

    function remove_plan_consignor(){
        $this->load->library('form_validation');
    //    pr($this->input->post(),1);
        $config = array(
            array(
                'field' => 'cus_id[]',
                'label' => 'Consigner ',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'seller_id[]',
                'label' => 'Seller Name',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $cus_id = $this->input->post('cus_id');
        $seller_id = $this->input->post('seller_id');
        if(!$cus_id &&!$seller_id)
            return false;

        
        if (!empty($cus_id) && !empty($cus_id))
        // pr($cus_id,1);
        //     $cus_ids = explode(",", $cus_id);
            $save = array(
                'child_pricing_plan_id' => 0,
            );
            $this->load->library('Customer_lib');
            foreach ($cus_id as $id) {
                $parentData = $this->customer_lib->getByID($id);
              
                $this->child_plans_lib->updateCustomerByParenetId($id, $parentData->parent_id, $save);
            }
            $this->data['json'] = array('success' => 'Success');
            $this->layout(false, 'json');
    }

    function exportChildPlan(){

        $invoicesData = $this->child_plans_lib->getChildPlanDetails(15000, 0);
     
        $filename = 'child_plan_details.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Sr. No.", "Consignor Code", "Consignor Name", "Franchise Id", "Franchise Name", "Plan Name");
        fputcsv($file, $header);
        $i = 1;
     
        foreach ($invoicesData as $reverse)
        { 
            $row = array(
                $i,
                ucwords($reverse->username),
                ucwords($reverse->fname),
                $reverse->seller_id,
                ucwords($reverse->company_name),
                ucwords($reverse->plan_name),

                
            );
           fputcsv($file, $row);
           $i++;
           
        }
        
        fclose($file);
        exit;
    
    }

}
