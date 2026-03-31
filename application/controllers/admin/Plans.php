<?php

defined('BASEPATH') or exit('No direct script access allowed');

use \App\Lib\Pricing\PlanPrice;

class Plans extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('plans_lib');
        $this->userHasAccess('plans_view');
        $this->load->model('User_logs_model');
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
            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('plans/index');
    }

    function plans_list()
    {
        $this->userHasAccess('plans_view_price');
        $plans = $this->plans_lib->getAllPlans();

        $this->data['plans'] = $plans;
        return $this->load->view('admin/plans/pages/plans', $this->data, true);
    }

    function plan_users()
    {
        $this->userHasAccess('plan_users_count');
        $plans = $this->plans_lib->getUserCountByPlan();
        
        $this->data['plans'] = $plans;
        return $this->load->view('admin/plans/pages/plan_users', $this->data, true);
    }

    function add_plan($id = false)
    {
        $this->userHasAccess('plans_create');

        if ($id) {
            $plan = $this->plans_lib->getByID($id);
            if (empty($plan)) {
                $this->session->set_flashdata('error', 'Plan not found');
                redirect('admin/plans', true);
            }
            $this->data['plan_details'] = $plan;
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
            
           
            $get_add_plan = $this->plans_lib->get_PricingPlansDetails();
            
            $old_add_plan = json_encode($get_add_plan);
            if(!empty($get_add_plan))
            {
                $lastid = $this->User_logs_model->savePlanLogInDB($old_add_plan,'admin_error');
            }

            if ($id) {

                $this->User_logs_model->updatePlanLogInDB($lastid,'Add New Pricing Plan Name -'.implode(",",$save).')','admin_error');
                $this->plans_lib->updatePlan($id, $save);

            } else {
                $this->User_logs_model->updatePlanLogInDB($lastid,'Add New Pricing Plan Name -'.implode(",",$save).')','admin_error');
                $this->plans_lib->createPlan($save);
            }

            $this->session->set_flashdata('success', 'Details added successfully');
            redirect('admin/plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $plans = $this->plans_lib->getAllPlans();

        $this->data['plans'] = $plans;


        return $this->load->view('admin/plans/pages/add_plan', $this->data, true);
    }

    function add_pricing($plan_id = false)
    {
        $this->userHasAccess('plans_create');

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/plans', true);
        }

        $plan = $this->plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/plans', true);
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAll_CouriersPricing();

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

        $this->data['couriers'] = $couriers;

        $config = array();

        foreach ($couriers as $c) {
            for ($i = 1; $i <= 6; $i++) {
                $config[] = array(
                    'field' => "pricing[{$c->id}][fwd][z{$i}]",
                    'label' => $c->name . ' FWD Z' . $i,
                    'rules' => 'trim|required|numeric'
                );
                $config[] = array(
                    'field' => "pricing[{$c->id}][rto][z{$i}]",
                    'label' => $c->name . ' RTO Z' . $i,
                    'rules' => 'trim|required|numeric'
                );
                $config[] = array(
                    'field' => "pricing[{$c->id}][weight][z{$i}]",
                    'label' => $c->name . ' Add. Weight Z' . $i,
                    'rules' => 'trim|required|numeric'
                );
            }
            $config[] = array(
                'field' => "pricing[{$c->id}][fwd][min_cod]",
                'label' => $c->name . ' MIN COD',
                'rules' => 'trim|required|numeric'
            );
            $config[] = array(
                'field' => "pricing[{$c->id}][fwd][cod_percent]",
                'label' => $c->name . ' COD Percent',
                'rules' => 'trim|required|numeric'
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
                        'plan_id' => $plan_id,
                        'courier_id' => $courier_id,
                        'type' => $type,
                        'zone1' => round($zone['z1'], 2),
                        'zone2' => round($zone['z2'], 2),
                        'zone3' => round($zone['z3'], 2),
                        'zone4' => round($zone['z4'], 2),
                        'zone5' => round($zone['z5'], 2),
                        'zone6' => round($zone['z6'], 2),
                        'min_cod' => (!empty($zone['min_cod']) ? round($zone['min_cod'], 2) : '0'),
                        'cod_percent' => (!empty($zone['cod_percent']) ? round($zone['cod_percent'], 2) : '0'),
                    );
                    if ($existing = $this->plans_lib->getPlanDetailsByCourierAndType($plan_id, $courier_id, $type)) {
                        $this->plans_lib->updatePrice($existing->id, $save);
                    } else {
                        //insert this record
                        $this->plans_lib->createPrice($save);
                    }
                }
            }
                // This is log Details....
            $get_add_plan = $this->plans_lib->get_plan_details(); 
                    
            $old_add_plan = json_encode($get_add_plan);
            if(!empty($get_add_plan))
            {
                $lastid = $this->User_logs_model->savePlanLogInDB($old_add_plan,'admin_error');
            }
            $pricing_plan=json_encode($pricing);
            $this->User_logs_model->updatePlanLogInDB($lastid,'Update Pricing Plan Details -'.$pricing_plan.')','admin_error');
            $this->session->set_flashdata('success', 'Details Updated');
            redirect('admin/plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }



        $this->data['plan_details'] = $plan;

        $plan_pricing = $this->plans_lib->getPlanDetails($plan_id);

        $plan_price_list = array();

        if (!empty($plan_pricing))
            foreach ($plan_pricing  as $lp) {
                $plan_price_list[$lp->courier_id][$lp->type] = (array)$lp;
            }

        $this->data['landing_price'] = $plan_price_list;



        return $this->load->view('admin/plans/pages/add_pricing', $this->data, true);
    }

    function landing()
    {

        $this->userHasAccess('plans_edit_landing');

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAll_CouriersPricing();

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

        $this->data['couriers'] = $couriers;

        $config = array();

        foreach ($couriers as $c) {
            for ($i = 1; $i <= 6; $i++) {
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
                        'zone6' => round($zone['z6'], 2),
                        'min_cod' => (!empty($zone['min_cod']) ? round($zone['min_cod'], 2) : '0'),
                        'cod_percent' => (!empty($zone['cod_percent']) ? round($zone['cod_percent'], 2) : '0'),
                    );
                    if ($existing = $this->plans_lib->getLandingByCourierAndType($courier_id, $type)) {
                        $this->plans_lib->updateLandingPrice($existing->id, $save);
                    } else {
                        //insert this record
                        $this->plans_lib->createLandingPrice($save);
                    }
                }
            }
            // This is log Details....
            $get_landing_price = $this->plans_lib->get_landing_price();
            
            $old_landing_price = json_encode($get_landing_price);
            if(!empty($get_landing_price))
            {
                $lastid = $this->User_logs_model->savePlanLogInDB($old_landing_price,'admin_error');
            }
            $p=json_encode($pricing);
            $this->User_logs_model->updatePlanLogInDB($lastid,'Update landing Plan Details -'.$p.')','admin_error');
            
            $this->data['success'] = 'Pricing updated.';
        } else {
            $this->data['error'] = validation_errors();
        }

        $landing_price = $this->plans_lib->getAllLandingPrice();

        $landing_price_list = array();

        if (!empty($landing_price))
            foreach ($landing_price  as $lp) {
                $landing_price_list[$lp->courier_id][$lp->type] = (array)$lp;
            }

        $this->data['landing_price'] = $landing_price_list;


        return $this->load->view('admin/plans/pages/add_landing', $this->data, true);
    }

    function view_pricing($plan_id = false)
    {
        $this->userHasAccess('plans_view_price');

        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/plans', true);
        }

        $plan = $this->plans_lib->getByID($plan_id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/plans', true);
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAll_CouriersPricing();

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);
        
        $this->data['couriers'] = $couriers;

        $this->data['plan_details'] = $plan;

        $landing_price_list = array();


        foreach ($couriers  as $courier) {
            $landing_price_list[$courier->id]['fwd'] = new \App\Lib\Pricing\PlanPrice($plan->id, $courier->id, 'fwd');
            $landing_price_list[$courier->id]['rto'] = new \App\Lib\Pricing\PlanPrice($plan->id, $courier->id, 'rto');
            $landing_price_list[$courier->id]['weight'] = new \App\Lib\Pricing\PlanPrice($plan->id, $courier->id, 'weight');
        }

        $this->data['landing_price'] = $landing_price_list;

        return $this->load->view('admin/plans/pages/view_pricing', $this->data, true);
    }

    function copy_plan($id = false)
    {
        $this->userHasAccess('plans_create');

        if (!$id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('admin/plans', true);
        }


        $plan = $this->plans_lib->getByID($id);
        if (empty($plan)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('admin/plans', true);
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

            $plan_id = $this->plans_lib->createPlan($save);

            $copy_from_pricing = $this->plans_lib->getPlanDetails($id);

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
                        'zone6' => $lp->zone6,
                        'min_cod' => $lp->min_cod,
                        'cod_percent' => $lp->cod_percent,
                    );
                    $this->plans_lib->createPrice($save);
                }

            $this->session->set_flashdata('success', 'Plan copied successfully');
            redirect('admin/plans', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $plans = $this->plans_lib->getAllPlans();

        $this->data['plans'] = $plans;


        return $this->load->view('admin/plans/pages/copy_plan', $this->data, true);
    }

}
