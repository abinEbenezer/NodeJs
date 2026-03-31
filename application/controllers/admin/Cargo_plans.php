<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cargo_plans extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('cargo_plans_lib');
        $this->userHasAccess('cargo_plans_view');
        $this->load->model('User_logs_model');

        $this->order_type = 'cargo';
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
            case 'add_pricing':
                $inner_content = $this->add_pricing($page_no);
                break;
            case 'landing':
                $inner_content = $this->landing($page_no);
                break;
            case 'view_pricing':
                $inner_content = $this->view_pricing($page_no);
                break;
            case 'copy_plan':
                $inner_content = $this->copy_plan($page_no);
                break;
            case 'plan_users':
                $inner_content = $this->plan_users();
                break;
            case 'tariff_view':
                $inner_content = $this->tariff_view_page($page_no);
                break;
            case 'tariff_view_export':
                $inner_content = $this->tariff_export($page_no);
                break;
            case 'import_landing':
                $inner_content = $this->import_landing();
                break;
            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('cargo_plans/index');
    }

    function tariff_view_page($plan_id = false)
    {

       $this->userHasAccess('cargotariff');

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/cargo_plans', true);
        }

        $plan = $this->cargo_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/cargo_plans', true);
        }

        $allData = $this->cargo_plans_lib->getAlltariff($plan_id);
       
        $this->data['plan_id'] = $plan_id;
        $this->data['plan_details'] = $plan;
        $this->data['ratedata'] = $allData;

        return $this->load->view('admin/cargo_plans/pages/tariff_rate_view', $this->data, true);
    }

    public function tariff_export($plan_id = false)
    {
        $allData = $this->cargo_plans_lib->getAlltariff($plan_id);
        $filename = 'Cargo_Tariff_Rate_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Id", "Pickup", "Destination","Rate");
        fputcsv($file, $header);
        foreach ($allData as $ad){
            $row = array(
                $ad->id,
                $ad->pickup,
                $ad->destination,
                $ad->rate,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function tariff_import()
    {

        if (!$this->cargo_plans_lib->uploadTariff()) {
            $this->data['error'] = $this->pincode_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Pincode uploaded successfully');
            redirect('admin/cargo_plans/v/tariff_view', true);
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriersDetails();
        $this->data['couriers'] = $couriers;

        return $this->load->view('admin/cargo_plans/v/tariff_view', $this->data, true);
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

    // function tariff_import()
    // {
    //     $this->load->library('form_validation');
    //     $config = array(
    //         array(
    //             'field' => 'importFile',
    //             'label' => 'Import File',
    //             'rules' => 'callback_file_check'
    //         ),
    //     );
    //     $this->form_validation->set_rules($config);
    //     if ($this->form_validation->run()) {
    //         if (is_uploaded_file($_FILES['importFile']['tmp_name'])){
    //             // Load CSV reader library
    //             $this->load->library('csvreader');
    //             // Parse data from CSV file
    //             $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
    //             if (empty($csvData)) {
    //                 $this->session->set_flashdata('error', 'Blank CSV File');
    //                 redirect('admin/cargo_plans/v/tariff_view', true);
    //             }
    //             foreach ($csvData as $row_key => $row) {
    //                 if (!$this->validate_upload_data($row)) {
    //                     $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
    //                     redirect('admin/cargo_plans/v/tariff_view', true);
    //                 }
    //             }
    //             foreach ($csvData as $row_key_2 => $row2){
    //                 $save_order = array(
    //                     'id' => $row2['Id'],
    //                     'pickup' => $row2['Pickup'],
    //                     'destination' => $row2['Destination'],
    //                     'rate' => $row2['Rate'],
    //                 );
    //                 pr($save_order);die;
    //                 if (!empty($row2['Id']))
    //                 {
    //                     $id = $this->cargo_plans_lib->getrowByID($row2['Id']);
    //                     $this->cargo_plans_lib->updatetariff($row2['Id'], $save_order);
    //                     $this->session->set_flashdata('success', 'Tariff Update Successfull');
    //                 } else {
    //                     //insert the product and get the order ID
    //                     $id = $this->cargo_plans_lib->insertTariff($save_order);
    //                     $this->session->set_flashdata('success', 'New Tariff Store Successfull');
    //                 }            
    //             }
    //             redirect('admin/cargo_plans/v/tariff_view', true);
    //         }
    //     } else {
    //         $this->data['error'] = validation_errors();
    //         $this->session->set_flashdata('error', $this->data['error']);
    //         redirect('admin/cargo_plans/v/tariff_view', true);
    //     }
    // }

    


    private function validate_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Id',
                'label' => 'Id',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Pickup',
                'label' => 'Pickup Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Destination',
                'label' => 'Destination Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Rate',
                'label' => 'Rate',
                'rules' => 'trim|required',
            ),
        );
        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }

    function plans_list()
    {
        $this->userHasAccess('cargo_plans_view_price');
        $plans = $this->cargo_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;
        return $this->load->view('admin/cargo_plans/pages/plans', $this->data, true);
    }

    function plan_users()
    {
        $this->userHasAccess('cargo_plan_users_count');
        $plans = $this->cargo_plans_lib->getUserCountByPlan();

        $this->data['plans'] = $plans;
        return $this->load->view('admin/cargo_plans/pages/plan_users', $this->data, true);
    }

    function add_plan($id = false)
    {

        $this->userHasAccess('cargo_plans_create');

        if ($id) {
            $plan = $this->cargo_plans_lib->getByID($id);
            if (empty($plan)) {
                $this->session->set_flashdata('error', 'Plan not found');
                redirect('admin/cargo_plans', true);
            }
            $this->data['plan_details'] = $plan;
        }

        $plan_exist = $this->cargo_plans_lib->getPlanByName($this->input->post('name'));
        if (!empty($plan_exist)) {
            $this->session->set_flashdata('error', 'Plan already exist');
            redirect('admin/cargo_plans', true);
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
            $get_add_plan = $this->cargo_plans_lib->get_CargoPricingPlansDetails();        
            $old_add_plan = json_encode($get_add_plan);
            if(!empty($get_add_plan))
            {
                $lastid = $this->User_logs_model->savePlanLogInDB($old_add_plan,'admin_error');
            } 
            if ($id) {
                $this->User_logs_model->updatePlanLogInDB($lastid,'Add New Cargo Pricing Plan Name -'.implode(",",$save).')','admin_error');
                $this->cargo_plans_lib->updatePlan($id, $save);
            } else {
                $this->User_logs_model->updatePlanLogInDB($lastid,'Add New Cargo Pricing Plan Name -'.implode(",",$save).')','admin_error');
                $this->cargo_plans_lib->createPlan($save);
            }

            $this->session->set_flashdata('success', 'Details added successfully');
            redirect('admin/cargo_plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $plans = $this->cargo_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;


        return $this->load->view('admin/cargo_plans/pages/add_plan', $this->data, true);
    }

    function add_pricing($plan_id = false)
    {
        $this->userHasAccess('cargo_plans_create');

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/cargo_plans', true);
        }

        $plan = $this->cargo_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/cargo_plans', true);
        }

        /*$this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers('cargo');

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

        $this->data['couriers'] = $couriers;*/
        if ($this->input->post()) {
            $pricing = $this->input->post('pricing');
            $type = 'fwd';

            $courier_id = 0;

            //all correct now save to table
            foreach ($pricing as $plan_id => $price) {
                foreach ($price as $field_name => $field_value) {
                    if(!is_numeric($field_value)) {
                        $this->session->set_flashdata('error', 'Invalid Field Details.');
                        redirect('admin/cargo_plans', true);
                    }

                    $save['plan_id'] = $plan_id;
                    $save['courier_id'] = $courier_id;
                    $save['type'] = $type;
                    $save['field_name'] = $field_name;
                    $save['field_value'] = $field_value;

                    //check if records exists
                    if ($existing = $this->cargo_plans_lib->getPlanDetailsByCourierAndTypeAndFieldName($plan_id, $courier_id, $type, $field_name)) {
                        $this->cargo_plans_lib->updatePrice($existing->id, $save);
                    } else {
                        $this->cargo_plans_lib->createPrice($save);
                    }
                }
            }
            // This is log Details....
            $get_add_plan = $this->cargo_plans_lib->get_cargo_plan_details();            
            $old_add_plan = json_encode($get_add_plan);
            if(!empty($get_add_plan))
            {
                $lastid = $this->User_logs_model->savePlanLogInDB($old_add_plan,'admin_error');
            }
            $p=json_encode($pricing);
            $this->User_logs_model->updatePlanLogInDB($lastid,'Update Cargo Pricing Plan Details -'.$p.')','admin_error');
            $this->session->set_flashdata('success', 'Details Updated');
            redirect('admin/cargo_plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['plan_details'] = $plan;

        $plan_pricing = $this->cargo_plans_lib->getPlanDetails($plan_id);

        $plan_price_list = array();

        if (!empty($plan_pricing)) {
            foreach ($plan_pricing as $lp) {
                $plan_price_list[$plan_id][$lp->field_name] = (!empty($lp->field_value)) ? $lp->field_value : 0;
            }
        }

        $this->data['landing_price'] = $plan_price_list;

        return $this->load->view('admin/cargo_plans/pages/add_pricing', $this->data, true);
    }

    function landing()
    {
        exit();
        $this->userHasAccess('cargo_plans_edit_landing');

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers('cargo');

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

        $this->data['couriers'] = $couriers;

        $config = array();

        foreach ($couriers as $c) {
            for ($i = 1; $i <= 5; $i++) {
                $config[] = array(
                    'field' => "pricing[{$c->id}][fwd][z{$i}]",
                    'label' => $c->name . ' FWD Z' . $i,
                    'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
                );
                $config[] = array(
                    'field' => "pricing[{$c->id}][rto][z{$i}]",
                    'label' => $c->name . ' RTO Z' . $i,
                    'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
                );
                $config[] = array(
                    'field' => "pricing[{$c->id}][weight][z{$i}]",
                    'label' => $c->name . ' Add. Weight Z' . $i,
                    'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
                );
            }
            $config[] = array(
                'field' => "pricing[{$c->id}][fwd][min_cod]",
                'label' => $c->name . ' MIN COD',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
            );
            $config[] = array(
                'field' => "pricing[{$c->id}][fwd][cod_percent]",
                'label' => $c->name . ' COD Percent',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
            );
        }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $pricing = $this->input->post('pricing');

            //all correct now save to table
            foreach ($pricing as $courier_id => $price) {
                foreach ($price as $type => $zone) {
                    //check if records exists
                    $save = array(
                        'courier_id' => $courier_id,
                        'type' => $type,
                        'zone1' => round($zone['z1'], 2),
                        'zone2' => round($zone['z2'], 2),
                        'zone3' => round($zone['z3'], 2),
                        'zone4' => round($zone['z4'], 2),
                        'zone5' => round($zone['z5'], 2),
                        'min_cod' => (!empty($zone['min_cod']) ? round($zone['min_cod'], 2) : '0'),
                        'cod_percent' => (!empty($zone['cod_percent']) ? round($zone['cod_percent'], 2) : '0'),
                    );
                    if ($existing = $this->cargo_plans_lib->getLandingByCourierAndType($courier_id, $type)) {
                        $this->cargo_plans_lib->updateLandingPrice($existing->id, $save);
                    } else {
                        //insert this record
                        $this->cargo_plans_lib->createLandingPrice($save);
                    }
                }
            }
            $this->data['success'] = 'Pricing updated.';
        } else {
            $this->data['error'] = validation_errors();
        }

        $landing_price = $this->cargo_plans_lib->getAllLandingPrice();

        $landing_price_list = array();

        if (!empty($landing_price))
            foreach ($landing_price  as $lp) {
                $landing_price_list[$lp->courier_id][$lp->type] = (array)$lp;
            }

        $this->data['landing_price'] = $landing_price_list;


        return $this->load->view('admin/cargo_plans/pages/add_landing', $this->data, true);
    }

    function view_pricing($plan_id = false)
    {
        $this->userHasAccess('cargo_plans_view_price');

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/cargo_plans', true);
        }

        $plan = $this->cargo_plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/cargo_plans', true);
        }

        /*$this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers('cargo');

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);
        
        $this->data['couriers'] = $couriers;*/

        $this->data['plan_details'] = $plan;

        $landing_price_list = array();

        $landing_price_list[$plan_id] = $this->cargo_plans_lib->getPlanDetailsByCourierId($plan_id);

        $this->data['landing_price'] = $landing_price_list;

        return $this->load->view('admin/cargo_plans/pages/view_pricing', $this->data, true);
    }

    function copy_plan($id = false)
    {
        $this->userHasAccess('cargo_plans_create');

        if (!$id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/cargo_plans', true);
        }


        $plan = $this->cargo_plans_lib->getByID($id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/cargo_plans', true);
        }
        $this->data['plan_details'] = $plan;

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

            $plan_id = $this->cargo_plans_lib->createPlan($save);

            $copy_from_pricing = $this->cargo_plans_lib->getPlanDetails($id);

            if (!empty($copy_from_pricing))
                foreach ($copy_from_pricing  as $lp) {
                    $save = array(
                        'plan_id' => $plan_id,
                        'courier_id' => $lp->courier_id,
                        'type' => $lp->type,
                        'zone1' => $lp->zone1,
                        'zone2' => $lp->zone2,
                        'zone3' => $lp->zone3,
                        'zone4' => $lp->zone4,
                        'zone5' => $lp->zone5,
                        'min_cod' => $lp->min_cod,
                        'cod_percent' => $lp->cod_percent,
                    );
                    $this->cargo_plans_lib->createPrice($save);
                }

            $this->session->set_flashdata('success', 'Plan copied successfully');
            redirect('admin/cargo_plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $plans = $this->cargo_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;


        return $this->load->view('admin/cargo_plans/pages/copy_plan', $this->data, true);
    }

    function import_landing()
    {
        $this->userHasAccess('cargo_plans_import_landing');

        if (!$this->cargo_plans_lib->uploadLandingPrice()) {
            $this->data['error'] = $this->cargo_plans_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Pricing uploaded successfully');
            redirect('admin/cargo_plans/v/import_landing', true);
        }
        
        $plans = $this->cargo_plans_lib->getAllPlans();

        $this->data['plans'] = $plans;

        return $this->load->view('admin/cargo_plans/pages/import_landing', $this->data, true);
    }
}
