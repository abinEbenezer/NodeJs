<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Setting extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('Setting_lib');
        $this->load->library('admin/franchies_pincodes');
    }

    function main()
    {
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        if($is_child_account == 0){
             $this->layout('setting/front');
        }else{
            $this->layout('setting/child/front');
        }
       
    }

    public function index()
    {
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $is_session_franchise= $this->session->userdata('user_info')->is_franchise ?? 'no';
        if($is_child_account > 0 && strtolower($is_session_franchise) =='yes')
        {
            $this->load->library('Customer_lib');
            $employee = $this->customer_lib->getByID($is_child_account);
            $this->data['employee_info'] = $employee;
            $this->data['state_codes'] = $this->config->item('state_codes');
            $this->layout('setting/customer_profile'); 
            return false;
            
        }
        


        $userid = $this->user->user_id;
        $this->load->library('form_validation');
        $newcell = $this->input->post('phone');
        $currentcell = $this->setting_lib->checkphone($userid);
        if($newcell == $currentcell->phone)
        {
            $config = array(
                array(
                    'field' => 'fname',
                    'label' => 'First Name',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'lname',
                    'label' => 'Last Name',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'phone',
                    'label' => 'Contact Number',
                    'rules' => 'trim|required|exact_length[10]|numeric'
                ),
            );
            if (!empty($this->input->post('currentpassword')) || !empty($this->input->post('checkpassword'))) {
                $config[] = array(
                    'field' => 'currentpassword',
                    'label' => 'New Password',
                    'rules' => 'trim|min_length[6]|max_length[50]'
                );
                $config[] = array(
                    'field' => 'checkpassword',
                    'label' => 'Confirm Password',
                    'rules' => 'trim|min_length[6]|max_length[50]|matches[currentpassword]'
                );
            }
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $save_data = array(
                    'fname'      => $this->input->post('fname'),
                    'lname'      => $this->input->post('lname'),
                    'phone'      => $this->input->post('phone'),
                );
                if (!empty($this->input->post('currentpassword'))) {
                    $save_data['password'] = SHA1($this->input->post('currentpassword'));
                }
                if (!$this->setting_lib->update_user($userid, $save_data)) {
                    $this->data['error'] = $this->setting_lib->get_error();
                } else {
                    $this->session->set_flashdata('success', 'Account Details Updated Successfully');
                    redirect(base_url('setting'));
                }
            } else {
                $this->data['error'] = validation_errors();
            }
        }
        else
        {
            $config = array(
                array(
                    'field' => 'fname',
                    'label' => 'First Name',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'lname',
                    'label' => 'Last Name',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'phone',
                    'label' => 'Contact Number',
                    'rules' => 'trim|required|exact_length[10]|numeric|callback_isPhoneExist'
                ),
            );
            if (!empty($this->input->post('currentpassword')) || !empty($this->input->post('checkpassword'))) {
                $config[] = array(
                    'field' => 'currentpassword',
                    'label' => 'New Password',
                    'rules' => 'trim|min_length[6]|max_length[50]'
                );
                $config[] = array(
                    'field' => 'checkpassword',
                    'label' => 'Confirm Password',
                    'rules' => 'trim|min_length[6]|max_length[50]|matches[currentpassword]'
                );
            }
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $save_data = array(
                    'fname' => $this->input->post('fname'),
                    'lname' => $this->input->post('lname'),
                    'phone' => $this->input->post('phone'),
                );
                if (!empty($this->input->post('currentpassword'))) {
                    $save_data['password'] = SHA1($this->input->post('currentpassword'));
                }
                if (!$this->setting_lib->update_user($userid, $save_data)) {
                    $this->data['error'] = $this->setting_lib->get_error();
                } else {
                    $this->session->set_flashdata('success', 'Account Details Updated Successfully');
                    redirect(base_url('setting'));
                }
            } else {
                $this->data['error'] = validation_errors();
            }

        }

        
        $setting = $this->setting_lib->getsettingByUserID($this->user->user_id);
        $this->data['setting'] = $setting;
        $this->layout('setting/index');
    }

    public function isPhoneExist($newcell){
		
		$this->load->library('form_validation');
        $is_exist = $this->setting_lib->isPhoneExist($newcell);
        if ($is_exist) {
            $this->form_validation->set_message('isPhoneExist','Contact Number is already exist.');
            return false;
        } else {
            return true;
        }
	}

    function label()
    {
        $this->userHasAccess('shipments');
        $this->load->library('user_lib');
        
        $user_data = json_decode(json_encode($this->user), true);
        if(array_key_exists('is_child', $user_data)) {
            $customer_uid = $user_data['is_child'];
            $u_id = $user_data['user_id'];
            $this->load->library('Customer_lib');
            $user = $this->customer_lib->getByID($customer_uid);
            if(empty($user->label_format))
              $user = $this->user_lib->getByID($u_id);

        }else{
            $user_id = $user_data['user_id'];
            $user = $this->user_lib->getByID($user_id);
        }
    
        //get user autoship filters
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'label_format',
                'label' => 'Label Format',
                'rules' => 'trim|required|in_list[thermal,standard]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'label_format' => $this->input->post('label_format'),
            );
            if(array_key_exists('is_child', $user_data))
            {
                $customer_uid = $user_data['is_child'];
                $this->load->library('Customer_lib');
                $this->customer_lib->update_user($customer_uid, $save);

            }
            else{
                $this->user_lib->update($user->id, $save);
            }
            $this->data['success'] = 'Label Settings Saved';
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['label_format'] = $user->label_format;

        $this->layout('setting/label');
    }

    function pincodes()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pickup_pincode',
                'label' => 'Pickup Pincode',
                'rules' => 'trim|required|numeric|exact_length[6]'
            ),
        );
        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $pickup = $this->input->post('pickup_pincode');
            $this->load->library('pincode_lib');
            $this->load->library('pricing_lib');
            $query = $this->pincode_lib->serviceablePincodesList();
            $this->load->library('export_db');

            $export = new Export_db();
            $export->query($query);
            $available = array();
            while ($pin = $export->next()) {

                if (!array_key_exists($pin->pincode, $available))
                    $available[$pin->pincode] = $pin;
                else {
                    if ($pin->cod == 'Y')
                        $available[$pin->pincode]->cod = 'Y';
                    if ($pin->prepaid == 'Y')
                        $available[$pin->pincode]->prepaid = 'Y';

                    if ($pin->pickup == 'Y')
                        $available[$pin->pincode]->pickup = 'Y';
                }
            }

            $filename = 'Pincodes.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Pincode", "City", "State", "COD Delivery", "Prepaid Delivery", "Pickup", "Zone");
            fputcsv($file, $header);
            foreach ($available as $pincode) {
                $pricing = new Pricing_lib();
                $pricing->setOrigin($pickup);
                $pricing->setDestination($pincode->pincode);
                $pincode->zone = $pricing->calculateZone();
                $row = array(
                    $pincode->pincode,
                    ucwords($pincode->city),
                    ucwords($pincode->state_code),
                    $pincode->cod,
                    $pincode->prepaid,
                    $pincode->pickup,
                    ucwords($pincode->zone),
                );
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
        } else {
            $this->data['error'] = validation_errors();
        }
        $this->layout('setting/pincodes');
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
        $filename = 'B2C_Pincodes_List.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Pincode",  "City", "State", "COD Delivery", "Prepaid Delivery", "Pickup");
        fputcsv($file, $header);
        while ($pincode = $export->next()) {
            $row = array(
                $pincode->pincode,
                ucwords($pincode->city),
                ucwords($pincode->state_code),
                ucwords($pincode->cod),
                ucwords($pincode->prepaid),
                ucwords($pincode->pickup),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function mrp_markup()
    {
        $this->userHasAccess('shipments');

        $user_id = $this->user->user_id;
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($user_id);

        if ($user->is_franchise != 'yes') {
            redirect(base_url('setting/main'));
        }

        $this->load->library('mrp_markup_lib');

        $this->load->config('pricing');
        $mrp_markup = $this->config->item('mrp_markup');
        $surface_min = !empty($mrp_markup['surface']['percentage']['min']) ? $mrp_markup['surface']['percentage']['min'] : '100';
        $surface_max = !empty($mrp_markup['surface']['percentage']['max']) ? $mrp_markup['surface']['percentage']['max'] : '100';
        $air_min = !empty($mrp_markup['air']['percentage']['min']) ? $mrp_markup['air']['percentage']['min'] : '100';
        $air_max = !empty($mrp_markup['air']['percentage']['max']) ? $mrp_markup['air']['percentage']['max'] : '100';

        //get user autoship filters
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'surface',
                'label' => 'Surface (%)',
                'rules' => "trim|required|less_than_equal_to[$surface_max]|greater_than_equal_to[$surface_min]"
            ),
            array(
                'field' => 'air',
                'label' => 'Air (%)',
                'rules' => "trim|required|less_than_equal_to[$air_max]|greater_than_equal_to[$air_min]"
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $user_id,
                'courier_type' => 'surface',
                'mode' => 'fwd',
                'flat_percentage' => $this->input->post('surface')
            );

            $mrp_markup_surface = $this->mrp_markup_lib->getDetailsByFilters($save);
            if(empty($mrp_markup_surface)) {
                $this->mrp_markup_lib->create($save);
            } else {
                $this->mrp_markup_lib->update($mrp_markup_surface->id, $save);
            }

            $save = array(
                'user_id' => $user_id,
                'courier_type' => 'air',
                'mode' => 'fwd',
                'flat_percentage' => $this->input->post('air')
            );

            $mrp_markup_air = $this->mrp_markup_lib->getDetailsByFilters($save);
            if(empty($mrp_markup_air)) {
                $this->mrp_markup_lib->create($save);
            } else {
                $this->mrp_markup_lib->update($mrp_markup_air->id, $save);
            }

            $this->data['success'] = 'MRP Markup Settings Saved';
        } else {
            $this->data['error'] = validation_errors();
        }

        $mrp_markup_data = $this->mrp_markup_lib->getByUserId($user_id, 'fwd');
        $this->data['mrp_markup_data'] = $mrp_markup_data;

        $this->layout('setting/mrp_markup');
    }
}