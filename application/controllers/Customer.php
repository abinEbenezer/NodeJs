<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends User_controller {

    public function __construct() {
        
        parent::__construct();
        $this->load->library('Customer_lib');
        //$this->userHasAccess('settings');
        
    }

    function index() {

        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['child_pricing_plan_id'])) {
            $apply_filters['child_pricing_plan_id'] = $filter['child_pricing_plan_id'];
        }
        $employees = $this->customer_lib->getUsers($this->user->account_id,$apply_filters);
        $this->data['employees'] = $employees;

        // $this->load->library('child_plans_lib');
        // $this->data['plans'] = $this->child_plans_lib->getPlanByParentId($this->user->account_id);

        $this->data['state_codes'] = $this->config->item('state_codes');
        $this->layout('customer/index');
    }
    

    function add() {
        $this->load->library('form_validation');

        $id = $this->input->post('employee_id');

        $config = array(
            array(
                'field' => 'name',
                'label' => 'Name',
                'rules' => 'trim|required|min_length[2]|max_length[40]|alpha_numeric_spaces'
            ),
            // array(
            //     'field' => 'email',
            //     'label' => 'Email',
            //     'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
            // ),
            array(
                'field' => 'phone',
                'label' => 'Phone No.',
                'rules' => 'trim|required|exact_length[10]|integer|greater_than[0]'
            ),
            array(
                'field' => 'address',
                'label' => 'Address',
                'rules' => 'trim|required|max_length[200]'
            ),
            array(
                'field' => 'city',
                'label' => 'City',
                'rules' => 'trim|required|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'state',
                'label' => 'State',
                'rules' => 'trim|required|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|exact_length[6]|integer|greater_than[0]'
            ),
            array(
                'field' => 'gst_number',
                'label' => 'GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'pickup_location',
                'label' => 'State',
                'rules' => 'trim|required|min_length[3]|max_length[200]'
            ),
        );
        if (!empty($id)) {
            $config[] = array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'trim|min_length[6]|max_length[50]'
            );
        } else {
            $config[] = array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'trim|required|min_length[6]|max_length[50]'
            );
        }

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        // $permission = $this->input->post('permission');
        // if (!empty($permission)) {
        //     $permission = implode(',', array_map('trim', $permission));
        // }
        
        $save = array(
            'parent_id' => $this->user->account_id,
            'fname' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'password' => $this->input->post('password'),
            //'permissions' => $permission,
            'status' => '1',
            'address' => $this->input->post('address'),
            'city' => $this->input->post('city'),
            'state' => $this->input->post('state'),
            'pincode' => $this->input->post('pincode'),
            'gst_number' => $this->input->post('gst_number'),
            'pickup_location' => $this->input->post('pickup_location'),
            'is_login'=>1,
            'hide_label_pickup_mobile'=>$this->input->post('hide_label_pickup_mobile'),
            'hide_label_address'=>$this->input->post('hide_label_address'),
            'hide_label_name'=>$this->input->post('hide_label_name'),
 
        );

        if (!empty($id)) {
            $employee = $this->customer_lib->getByID($id);

            if (empty($employee) || $employee->parent_id != $this->user->account_id) {
                $this->data['json'] = array('error' => 'Invalid Access');
                $this->layout(false, 'json');
                return;
            }
            ///////////////////////////
            if($this->input->post('pickup_location') !=$employee->pickup_location){
                if($this->input->post('pickup_location') =='franchise')
                {
                    $this->load->library('warehouse_lib');
                    $warehouse=$this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
                    $warehouse_id = $warehouse->id;
                }
                else
                {
                    $this->load->library('warehouse_lib');
                    $warehouse_data = [
                        'user_id'       => $this->user->account_id,
                        'name'          => $this->input->post('name'),
                        'contact_name'  => $this->input->post('name'),
                        'phone'         => $this->input->post('phone'),
                        'zip'           => $this->input->post('pincode'),
                        'city'          => $this->input->post('city'),
                        'state'         => $this->input->post('state'),
                        'country'       => 'India',
                        'address_1'     => trim($this->input->post('address')),
                        'gst_number'    => strtoupper($this->input->post('gst_number')),
                        'is_franchisee' => '2', 
                        'is_default'    => '0', 
                    ];            
                    $warehouse_id = $this->warehouse_lib->create($warehouse_data);
                }
                $save['warehouse_id']=$warehouse_id;
            }    
            ///////////////////////////
            if (empty($save['password']))
                unset($save['password']);

            if (!$this->customer_lib->update_user($id, $save)) {
                $this->data['json'] = array('error' => $this->customer_lib->get_error());
                $this->layout(false, 'json');
                return;
            }
            $this->data['json'] = array('success' => 'Record Updated');
            $this->layout(false, 'json');
            return;
        } else {

            if($this->input->post('pickup_location') =='franchise')
            {
                $this->load->library('warehouse_lib');
                $warehouse=$this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
                $warehouse_id = $warehouse->id;
            }
            else
            {
                $this->load->library('warehouse_lib');
                $warehouse_data = [
                    'user_id'       => $this->user->account_id,
                    'name'          => $this->input->post('name'),
                    'contact_name'  => $this->input->post('name'),
                    'phone'         => $this->input->post('phone'),
                    'zip'           => $this->input->post('pincode'),
                    'city'          => $this->input->post('city'),
                    'state'         => $this->input->post('state'),
                    'country'       => 'India',
                    'address_1'     => trim($this->input->post('address')),
                    'gst_number'    => strtoupper($this->input->post('gst_number')),
                    'is_franchisee' => '2', 
                    'is_default'    => '0', 
                ];            
                $warehouse_id = $this->warehouse_lib->create($warehouse_data);
            }
            $save['warehouse_id']=$warehouse_id;
            if (!$this->customer_lib->create_user($save)) {
                $this->data['json'] = array('error' => $this->customer_lib->get_error());
                $this->layout(false, 'json');
                return;
            }
            $this->data['json'] = array('success' => 'Employee Record Saved');
            $this->layout(false, 'json');
            return;
        }
    }

    function edit($id = false) {
        if (!$id)
            return false;

        $employee = $this->customer_lib->getByID($id);

        if (empty($employee) || $employee->parent_id != $this->user->account_id) {
            return false;
        }

        $this->data['employee_info'] = $employee;
        $this->data['state_codes'] = $this->config->item('state_codes');
        $this->layout('customer/add_new_form', 'NONE');
    }

    function assign_plans(){

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'cus_id',
                'label' => 'Consignor ',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'plan_id',
                'label' => 'plan name',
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
        $child_pricing_plan_id = $this->input->post('plan_id');

        if (!empty($cus_id) && !empty($child_pricing_plan_id))
            $save = array(
                'child_pricing_plan_id' => $child_pricing_plan_id,
            );
            $this->customer_lib->update_user($cus_id, $save);
            
            $this->data['json'] = array('success' => 'Success');
            $this->layout(false, 'json');
    }

    function plan_list($consignor_id = false){
        $this->load->library('child_plans_lib');
        if (!$consignor_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('customer', true);
        }

        
        $employee = $this->customer_lib->getByID($consignor_id);

        
       // pr($employee->child_pricing_plan_id); die;
        if (empty($employee->child_pricing_plan_id)) {
            $this->session->set_flashdata('error', 'Plan not found');
            redirect('customer', true);
        }

        $plan = $this->child_plans_lib->getByID($employee->child_pricing_plan_id);

        $this->data['plan_details'] = $plan;

        $landing_price_list = array();

        $landing_price_list = $this->child_plans_lib->getTariffDetailsByPlanId($employee->child_pricing_plan_id);
//pr($landing_price_list); die;
        $this->data['tariffs'] = $landing_price_list;

        $this->layout('customer/view_pricing');
       // return $this->load->view('customer/view_pricing', $this->data, true);

    }

    function bulk_delete()
     {
         $this->load->library('form_validation');
         $config = array(
             array(
                 'field' => 'customer_ids[]',
                 'label' => 'Customer ID',
                 'rules' => 'trim|required|numeric'
             ),
         );
 
         $this->form_validation->set_rules($config);
         if ($this->form_validation->run()) {
             $customer_ids = $this->input->post('customer_ids');
             foreach ($customer_ids as $customer_id) {
                 $update['status']='0';
                 $update['is_login']=0;
                 $this->customer_lib->update($customer_id,$update);
             }
             $this->data['json'] = array('success' => 'Cancelled');
         } else {
	             $this->data['json'] = array('error' => strip_tags(validation_errors()));
         }
         $this->layout(false, 'json');
     }

}
