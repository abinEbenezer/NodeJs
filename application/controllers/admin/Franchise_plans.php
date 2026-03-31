<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchise_plans extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('franchise_plans_lib');
        $this->userHasAccess('franchise_plans_view');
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
            case 'plan_users':
                    $inner_content = $this->plan_users();
                    break;
            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('franchise_plans/index');
    }

    function plans_list()
    {
        $this->userHasAccess('franchise_plans_view');
        $plans = $this->franchise_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;
        return $this->load->view('admin/franchise_plans/pages/plans', $this->data, true);
    }

    function add_plan($id = false)
    {

        $this->userHasAccess('franchise_plans_create');

        if ($id) {
            $plan = $this->franchise_plans_lib->getByID($id);
            if (empty($plan)) {
                $this->session->set_flashdata('error', 'Plan not found');
                redirect('admin/franchise_plans', true);
            }
            $this->data['plan_details'] = $plan;
        }

        $plan_exist = $this->franchise_plans_lib->getPlanByName($this->input->post('name'));
        if (!empty($plan_exist)) {
            $this->session->set_flashdata('error', 'Plan already exist');
            redirect('admin/franchise_plans', true);
        }
        
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Plan Name',
                'rules' => 'trim|required|min_length[3]|max_length[20]'
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $save = array(
                'plan_name' => $this->input->post('name')
            );
           
            if ($id) {
                $this->franchise_plans_lib->updatePlan($id, $save);
            } else {
                $this->franchise_plans_lib->createPlan($save);
            }

            $this->session->set_flashdata('success', 'Details added successfully');
            redirect('admin/franchise_plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $plans = $this->franchise_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;


        return $this->load->view('admin/franchise_plans/pages/add_plan', $this->data, true);
    }

    function view_pricing($plan_id = false)
    {
        $this->userHasAccess('franchise_plans_view_price');

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/franchise_plans', true);
        }

        $plan = $this->franchise_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/franchise_plans', true);
        }

        $this->data['plan_details'] = $plan;

        $landing_price_list = array();

        $landing_price_list = $this->franchise_plans_lib->getTariffDetailsByPlanId($plan_id);

        $this->data['tariffs'] = $landing_price_list;

        return $this->load->view('admin/franchise_plans/pages/view_pricing', $this->data, true);
    }

    function import_tariff($plan_id = false)
    {
        $this->userHasAccess('franchise_plans_import_landing');

        if (!$this->franchise_plans_lib->uploadLandingPrice()) {
            $this->data['error'] = $this->franchise_plans_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Pricing uploaded successfully');
            redirect('admin/franchise_plans/v/add_pricing', true);
        }
        
        $plan = $this->franchise_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/franchise_plans', true);
        }

        $this->data['plan'] = $plan;

        return $this->load->view('admin/franchise_plans/pages/add_pricing', $this->data, true);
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
        $this->userHasAccess('franchise_plan_users_count');
        $plans = $this->franchise_plans_lib->getUserCountByPlan();

        $this->data['plans'] = $plans;
        return $this->load->view('admin/franchise_plans/pages/plan_users', $this->data, true);
    }
}
