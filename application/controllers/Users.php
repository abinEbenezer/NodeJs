<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Users extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('user_lib');
    }

    
    public function index()
    {
        self::login();
    }

    function signup()
    {

        redirect('https://shipment.xpressbees.com/', true);

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_volume',
                'label' => 'Shipping Volume',
                'rules' => 'trim|required'
            ),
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
                'field' => 'companyname',
                'label' => 'Company Name',
                'rules' => 'trim|required|min_length[2]|max_length[50]'
            ),
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'trim|required|min_length[6]|max_length[50]'
            ),
            array(
                'field' => 'phone',
                'label' => 'Contact Number',
                'rules' => 'trim|required|exact_length[10]|numeric'
            ),
            array(
                'field' => 'aggreetc',
                'label' => 'Privacy Statement Check box',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_data = array(
                'fname' => $this->input->post('fname'),
                'lname' => $this->input->post('lname'),
                'company_name' => $this->input->post('companyname'),
                'email' => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'phone' => $this->input->post('phone'),
                'shipping_volume'=>$this->input->post('shipping_volume'),
                'status' => '1',
            );
            if (!$new_user_id = $this->user_lib->create_user($save_data)) {
                $this->data['error'] = $this->user_lib->get_error();
            } else {
                do_action('users.signup', $new_user_id);
                $this->session->set_flashdata('success', 'Account Created. Please login to continue.');
                redirect(base_url('users?register=success'));
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('user/signup', 'signup_layout');
    }
    function login($type='main')
    {
        if($type =='customer')
        {
            $this->load->library('Customer_lib');
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'username',
                    'label' => 'Username',
                    'rules' => 'trim|required|min_length[3]|max_length[200]'
                ),
                array(
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'trim|required|max_length[50]'
                ),
            );

            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                //login
                $username = $this->input->post('username');
                $password = $this->input->post('password');
                if ($user = $this->customer_lib->user_login($username, $password)) {
                    //pr($user);die;
                            redirect('dash', true);
                    
                } else {
                    $this->data['error'] = $this->customer_lib->get_error();
                }
            } else {
                $this->data['error'] = validation_errors();
            }

            $this->layout('customer/login', 'login_layout');
        }
        else if($type=='main')
        {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'email',
                    'label' => 'Email',
                    'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
                ),
                array(
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'trim|required|max_length[50]'
                ),
            );

            $this->form_validation->set_rules($config);
            if ($this->form_validation->run())
            {
                $email = $this->input->post('email');
                $password = $this->input->post('password');
                $userDetails = $this->user_lib->userByEmailPassword($email, sha1($password));
                if (isset($userDetails->is_admin) && $userDetails->is_admin == '1')
                {
                    $token = $this->user_lib->userApiLogin($email, $password);
                    $userDetails->token=$token;
                    self::userAdminOtp($userDetails);
                    return false;
                }
                if ($user = $this->user_lib->user_login($email, $password))
                {
                    if (!empty($r = $this->input->post('r')))
                    {
                        redirect(urldecode(($r)), true);
                    }
                    else
                    {
                        if($user->login_role == '1' && $user->is_franchise='no')
                        {
                            redirect('fba_franchise_dashboard', true);
                        }
                        if (strtolower($user->user_type) == 'telecaller')
                        {
                            redirect('caller', true);
                        }
                        if($user->is_franchise == 'no')
                        {
                            redirect('https://shipment.xpressbees.com/', true);
                        }
                        if($user->is_admin == '1' && $user->is_franchise == 'yes')
                        {
                            redirect('franchise_dashboard', true);
                        }
                        if($user->verified == '0' && $user->is_franchise == 'yes')
                        {
                            redirect('quickkyc',true);
                        }
                        if($user->verified == '0' && $user->is_rsc == 'yes')
                        {
                            redirect('quickkyc',true);
                        }
                        if ($user->is_admin == '1')
                        {
                            redirect('franchise_dashboard', true);
                        }
                        else
                            redirect('dash', true);
                    }
                }
                else
                {
                    $this->data['error'] = $this->user_lib->get_error();
                }
            }
            else
            {
                $this->data['error'] = validation_errors();
            }
            $this->layout('user/login', 'login_layout');
        }
        else
        {
            redirect('users');
        }    
    }

    function userAdminOtp($userDetails)
    {
        if (empty($userDetails->email))
        {
            $this->data['error'] = 'Email is Not Registered';
            $this->layout('user/login', 'login_layout');
            return false;
        }
        $otp = rand(1111, 9999);
        $this->data["otp"] = $otp;
        $update['login_otp'] = $otp;
        $this->user_lib->sendOTPViaEmail($userDetails->id, $otp);
        $this->user_lib->update_user_otp($userDetails->id, $update);
        $this->session->set_userdata('user_id', $userDetails->id);
        $this->session->set_userdata('email', $userDetails->email);
        $this->session->set_userdata('token', $userDetails->token);
        redirect("users/admin_otp");
    }
    function admin_otp()
    {
        $user_id = $this->session->userdata('user_id');
        $user_details = $this->user_lib->get_user_otp($user_id);
        if (!empty($this->input->post('resend')))
        {
            $otp = rand(1111, 9999);
            $this->data["otp"] = $otp;
            $update['login_otp'] = $otp;
            $this->user_lib->sendOTPViaEmail($user_id, $otp);
            $this->user_lib->update_user_otp($user_id, $update);
            $this->session->set_flashdata('success', 'OTP has been sent successfully');
            redirect("users/admin_otp");
        }
        if (!empty($this->input->post('entered_otp')))
        {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'entered_otp',
                    'label' => 'OTP No.',
                    'rules' => 'trim|required|exact_length[4]|numeric'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $entered_otp = $this->input->post('entered_otp');
                if (!empty($user_details->login_otp) && $user_details->login_otp == $entered_otp)
                {
                    self::login_with_otp();
                }
                else
                {
                    $this->session->set_flashdata('error', 'Invalid OTP');
                    redirect("users/admin_otp");
                }
            }
            else {
                $this->data['error'] = validation_errors();
            }
            
        }
        $this->layout('user/admin_otp', 'login_layout');
    }

    function login_with_otp()
    {
        $user_id = $this->session->userdata('user_id');
        $token = $this->session->userdata('token');
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('token');
        $save_session = (object) array(
            'user_id' => $user_id,
            'expire' => time() + 14400,
        );
        $this->auth->save_session($save_session);
        redirect('franchise_dashboard', true);
    }


    function forgot($type="main")
    {
        if($type =='customer')
        {
            $this->load->library('Customer_lib');
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'email',
                    'label' => 'Email',
                    'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                //login
                $email = $this->input->post('email');
                if ($this->customer_lib->forgot_password($email)) {
                    $this->session->set_flashdata('success', 'Password Reset Link has been sent to your registered Email Address.');
                    redirect('users/login/'.$type, true);
                } else {
                    $this->data['error'] = $this->user_lib->get_error();
                }
            } else {
                $this->data['error'] = validation_errors();
            }
            $this->layout('customer/forgot', 'forgot_layout');
        }
        else if($type=='main')
        {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'email',
                    'label' => 'Email',
                    'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                //login
                $email = $this->input->post('email');
                if ($this->user_lib->forgot_password($email)) {
                    $this->session->set_flashdata('success', 'Password Reset Link has been sent to your registered Email Address.');
                    redirect('users/login', true);
                } else {
                    $this->data['error'] = $this->user_lib->get_error();
                }
            } else {
                $this->data['error'] = validation_errors();
            }
            $this->layout('user/forgot', 'forgot_layout');
        }
        else
        {
            redirect('users/forgot');
        }  
    }

    function reset($type="main", $token = false)
    {
        $token = $this->uri->segment(3, 0);
        if($type =='customer')
        {
            $this->load->library('Customer_lib');
            if (!$token || !$this->customer_lib->validatePasswordResetToken($token)) {
                $this->session->set_flashdata('error', 'Password reset token is invalid or expired');
                redirect('users/forgot/'.$type, true);
            }

            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]'
                ),
                array(
                    'field' => 'passconf',
                    'label' => 'Confirm Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]|matches[password]'
                ),
            );

            $this->form_validation->set_rules($config);

            if ($this->form_validation->run()) {
                //login
                $password = $this->input->post('password');

                if (!$this->customer_lib->resetPassword($token, $password)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    $this->session->set_flashdata('success', 'Password updated successfully');
                    redirect('users/login/'.$type, true);
                }
            } else {
                $this->data['error'] = validation_errors();
            }

            $this->layout('customer/reset', 'login_layout');
        }
        else
        {
            if (!$token || !$this->user_lib->validatePasswordResetToken($token)) {
                $this->session->set_flashdata('error', 'Password reset token is invalid or expired');
                redirect('users/forgot', true);
            }

            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]'
                ),
                array(
                    'field' => 'passconf',
                    'label' => 'Confirm Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]|matches[password]'
                ),
            );

            $this->form_validation->set_rules($config);

            if ($this->form_validation->run()) {
                //login
                $password = $this->input->post('password');

                if (!$this->user_lib->resetPassword($token, $password)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    $this->session->set_flashdata('success', 'Password updated successfully');
                    redirect('users/login', true);
                }
            } else {
                $this->data['error'] = validation_errors();
            }

            $this->layout('user/reset', 'login_layout');
        }
    }

    function login_with_token($token = false)
    {
        if (!$token || !$user_data = $this->user_lib->validatePasswordResetToken($token)) {
            $this->session->set_flashdata('error', 'Login token is invalid or expired');
            redirect('users', true);
        }

        if (!empty($this->input->get('admin_id')))
        {
            $admin_logs  = array(
                'admin_id'  => $this->input->get('admin_id'),
                'user_id'   => $user_data->user_id,
                'msg'       => "Admin logged In to Seller Account",
                'type'      => 'admin',
                "created" => time(),
            );
            $this->user_lib->acc_activity_logs($admin_logs);
            $admin_activity_status  = array(
                'admin_activity'  => "1",
            );
            $this->user_lib->update_admin_activity($user_data->user_id, $admin_activity_status);
        }

        $save_session = (object) array(
            'user_id' =>  $user_data->user_id,
            'expire' => time() + 14400,
        );

        $this->auth->save_session($save_session);

        if (!empty($r = $this->input->get('r'))) {
            redirect(urldecode($r));
        } else {
            redirect(base_url('dash'));
        }
    }

    function logout()
    {
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $is_session_franchise= $this->session->userdata('user_info')->is_franchise ?? 'no';
        $this->user_lib->logout();
        $url = ($is_child_account > 0 && strtolower($is_session_franchise) =='yes') ? 'users/login/customer':'users';
        redirect($url);
    }


    function franchise_signup()
    {
        $currentURL = current_url();
        if(!empty($currentURL))
        {
            $this->load->library('form_validation');
            $interest = $this->input->post('interest');
            $officesetup = $this->input->post('officesetup');
            $currentinfra = $this->input->post('currentinfra');
       
            $config = array(
                array(
                    'field' => 'franchisename',
                    'label' => 'Franchisee Name',
                    'rules' => 'trim|required|min_length[2]|max_length[60]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'fcompname',
                    'label' => 'Company Name',
                    'rules' => 'trim|required|min_length[5]|max_length[40]'
                ),
                array(
                    'field' => 'franchisemobile',
                    'label' => 'Franchisee Mobile',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'franchiseemail',
                    'label' => 'Franchisee Email',
                    'rules' => 'trim|required|min_length[2]|max_length[60]'
                ),
                array(
                    'field' => 'franchisepass',
                    'label' => 'Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]'
                ),
                
                array(
                    'field' => 'state',
                    'label' => 'State',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'city',
                    'label' => 'City',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'area',
                    'label' => 'Area',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'pincode',
                    'label' => 'Pincode',
                    'rules' => 'trim|required|numeric|min_length[6]|max_length[6]'
                )
            );
            if(!empty($interest))
            {
                $interest = $this->input->post('interest');
                if($interest == 'other')
                {
                    $interest = $this->input->post('typeinterest');
                    $other_interest_rule = array(
                        'field' => 'typeinterest',
                        'label' => 'Business Interest',
                        'rules' => 'trim|required|min_length[3]|max_length[50]'
                    );
                    array_push($config,$other_interest_rule);
                };
            }
            if(!empty($officesetup)){
                $officesetup = $this->input->post('officesetup');
                if($officesetup == 'other')
                {
                    $officesetup = $this->input->post('typeofficesetup');
                    $other_officesetup_rule = array(
                        'field' => 'typeofficesetup',
                        'label' => 'Office Setup',
                        'rules' => 'trim|required'
                    );
                    array_push($config,$other_officesetup_rule);
                };
            }
            if(!empty($currentinfra)){
                $currentinfra = $this->input->post('currentinfra');
                if($currentinfra == 'other')
                {
                    $currentinfra = $this->input->post('typecurrentinfra');
                    $other_currentinfra_rule = array(
                        'field' => 'typecurrentinfra',
                        'label' => 'Current infrastructures',
                        'rules' => 'trim|required'
                    );
                    array_push($config,$other_currentinfra_rule);
                };
            }
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $save_data = array(
                    'fname' => $this->input->post('franchisename'),
                    'phone' => $this->input->post('franchisemobile'),
                    'email' => $this->input->post('franchiseemail'),
                    'password' => $this->input->post('franchisepass'),
                    'company_name' => $this->input->post('fcompname'),
                    // 'buss_interest' => $this->input->post('interest'),
                    // 'other_buss_interest' => $this->input->post('typeinterest'),
                    // 'office_setup' => $this->input->post('officesetup'),
                    // 'other_office_setup' => $this->input->post('typeofficesetup'),
                    // 'current_infra' => $this->input->post('currentinfra'),
                    // 'other_current_infra' => $this->input->post('typecurrentinfra'),
                    'francise_state' => $this->input->post('state'),
                    'frachise_pincode' => $this->input->post('pincode'),
                    'status' => '1',
                    'is_franchise' => 'yes',
                    'francise_area'=>$this->input->post('area'),
                    'francise_city'=>$this->input->post('city'),
                );
                if (!$new_user_id = $this->user_lib->create_user($save_data)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    do_action('users.signup', $new_user_id);
                    $this->session->set_flashdata('success', 'Account Created. Please login to continue.');
                    redirect(base_url('users?register=success'));
                }
            }else{
            $this->data['error'] = validation_errors();
            }
            $this->layout('user/franchise', 'franchise_layout');
        }
    }

    function franchise_signup_rsc()
    {
        $currentURL = current_url();
        if(!empty($currentURL))
        {
            $this->load->library('form_validation');
            $interest = $this->input->post('interest');
            $officesetup = $this->input->post('officesetup');
            $currentinfra = $this->input->post('currentinfra');
       
            $config = array(
                array(
                    'field' => 'franchisename',
                    'label' => 'Franchisee Name',
                    'rules' => 'trim|required|min_length[2]|max_length[60]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'fcompname',
                    'label' => 'Company Name',
                    'rules' => 'trim|required|min_length[2]|max_length[60]'
                ),
                array(
                    'field' => 'franchisemobile',
                    'label' => 'Franchisee Mobile',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'franchiseemail',
                    'label' => 'Franchisee Email',
                    'rules' => 'trim|required|min_length[2]|max_length[60]'
                ),
                array(
                    'field' => 'franchisepass',
                    'label' => 'Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]'
                ),
                
                array(
                    'field' => 'state',
                    'label' => 'State',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'city',
                    'label' => 'City',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'area',
                    'label' => 'Area',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'pincode',
                    'label' => 'Pincode',
                    'rules' => 'trim|required|numeric|min_length[6]|max_length[6]'
                ),
                array(
                    'field' => 'franchisersccode',
                    'label' => 'RSC Code',
                    'rules' => 'trim|required|alpha_numeric_spaces'
                )
            );
            if(!empty($interest))
            {
                $interest = $this->input->post('interest');
                if($interest == 'other')
                {
                    $interest = $this->input->post('typeinterest');
                    $other_interest_rule = array(
                        'field' => 'typeinterest',
                        'label' => 'Business Interest',
                        'rules' => 'trim|required|min_length[3]|max_length[50]'
                    );
                    array_push($config,$other_interest_rule);
                };
            }
            if(!empty($officesetup))
            {
                $officesetup = $this->input->post('officesetup');
                if($officesetup == 'other')
                {
                    $officesetup = $this->input->post('typeofficesetup');
                    $other_officesetup_rule = array(
                        'field' => 'typeofficesetup',
                        'label' => 'Office Setup',
                        'rules' => 'trim|required'
                    );
                    array_push($config,$other_officesetup_rule);
                };
            }
            if(!empty($currentinfra))
            {
                $currentinfra = $this->input->post('currentinfra');
                if($currentinfra == 'other')
                {
                    $currentinfra = $this->input->post('typecurrentinfra');
                    $other_currentinfra_rule = array(
                        'field' => 'typecurrentinfra',
                        'label' => 'Current infrastructures',
                        'rules' => 'trim|required'
                    );
                    array_push($config,$other_currentinfra_rule);
                };
            }
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $save_data = array(
                    'fname' => $this->input->post('franchisename'),
                    'phone' => $this->input->post('franchisemobile'),
                    'email' => $this->input->post('franchiseemail'),
                    'password' => $this->input->post('franchisepass'),
                    'company_name' => $this->input->post('fcompname'),
                    'francise_state' => $this->input->post('state'),
                    'frachise_pincode' => $this->input->post('pincode'),
                    'status' => '1',
                    'is_franchise' => 'yes',
                    'rsc_code' => $this->input->post('franchisersccode'),
                    'is_rsc' => 'yes',
                    'francise_area'=>$this->input->post('area'),
                    'francise_city'=>$this->input->post('city'),
                );
                if (!$new_user_id = $this->user_lib->create_user($save_data)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    do_action('users.signup', $new_user_id);
                    $this->session->set_flashdata('success', 'Account Created. Please login to continue.');
                    redirect(base_url('users?register=success'));
                }
            }else{
            $this->data['error'] = validation_errors();
            }
            $this->layout('user/franchise_rsc', 'franchise_layout');
        }
    }

    function xpressbees_ads()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'fname',
                'label' => 'Name',
                'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
            ),
            array(
                'field' => 'companyname',
                'label' => 'Company Name',
                'rules' => 'trim|required|min_length[2]|max_length[50]'
            ),
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'trim|required|min_length[6]|max_length[50]'
            ),
            array(
                'field' => 'phone',
                'label' => 'Contact Number',
                'rules' => 'trim|required|exact_length[10]|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_data = array(
                'fname' => $this->input->post('fname'),
                'company_name' => $this->input->post('companyname'),
                'email' => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'phone' => $this->input->post('phone'),
                'status' => '1',
            );
            if (!$new_user_id = $this->user_lib->create_user($save_data)) {
                $this->data['error'] = $this->user_lib->get_error();
            } else {
                do_action('users.signup', $new_user_id);
                $this->session->set_flashdata('success', 'Account Created. Please login to continue.');
                redirect(base_url('users?register=success'));
            }
        } else {
            $this->data['error'] = validation_errors();
        }
        $this->layout('user/google_ads', 'google_ads_layout');
    }

    function franchise_signup_fba()
    {
        $currentURL = current_url();
        if(!empty($currentURL))
        {
            $this->load->library('form_validation');
            $interest = $this->input->post('interest');
            $officesetup = $this->input->post('officesetup');
            $currentinfra = $this->input->post('currentinfra');
       
            $config = array(
                array(
                    'field' => 'franchisename',
                    'label' => 'Franchisee Name',
                    'rules' => 'trim|required|min_length[2]|max_length[60]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'fcompname',
                    'label' => 'Company Name',
                    'rules' => 'trim|required|min_length[5]|max_length[40]'
                ),
                array(
                    'field' => 'franchisemobile',
                    'label' => 'Franchisee Mobile',
                    'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
                ),
                array(
                    'field' => 'franchiseemail',
                    'label' => 'Franchisee Email',
                    'rules' => 'trim|required|min_length[2]|max_length[60]'
                ),
                array(
                    'field' => 'franchisepass',
                    'label' => 'Password',
                    'rules' => 'trim|required|min_length[6]|max_length[50]'
                ),
                
                array(
                    'field' => 'state',
                    'label' => 'State',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'city',
                    'label' => 'City',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'area',
                    'label' => 'Area',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'pincode',
                    'label' => 'Pincode',
                    'rules' => 'trim|required|numeric|min_length[6]|max_length[6]'
                )
            );
            if(!empty($interest))
            {
                $interest = $this->input->post('interest');
                if($interest == 'other')
                {
                    $interest = $this->input->post('typeinterest');
                    $other_interest_rule = array(
                        'field' => 'typeinterest',
                        'label' => 'Business Interest',
                        'rules' => 'trim|required|min_length[3]|max_length[50]'
                    );
                    array_push($config,$other_interest_rule);
                };
            }
            if(!empty($officesetup)){
                $officesetup = $this->input->post('officesetup');
                if($officesetup == 'other')
                {
                    $officesetup = $this->input->post('typeofficesetup');
                    $other_officesetup_rule = array(
                        'field' => 'typeofficesetup',
                        'label' => 'Office Setup',
                        'rules' => 'trim|required'
                    );
                    array_push($config,$other_officesetup_rule);
                };
            }
            if(!empty($currentinfra)){
                $currentinfra = $this->input->post('currentinfra');
                if($currentinfra == 'other')
                {
                    $currentinfra = $this->input->post('typecurrentinfra');
                    $other_currentinfra_rule = array(
                        'field' => 'typecurrentinfra',
                        'label' => 'Current infrastructures',
                        'rules' => 'trim|required'
                    );
                    array_push($config,$other_currentinfra_rule);
                };
            }
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $save_data = array(
                    'fname' => $this->input->post('franchisename'),
                    'phone' => $this->input->post('franchisemobile'),
                    'email' => $this->input->post('franchiseemail'),
                    'password' => $this->input->post('franchisepass'),
                    'company_name' => $this->input->post('fcompname'),
                    // 'buss_interest' => $this->input->post('interest'),
                    // 'other_buss_interest' => $this->input->post('typeinterest'),
                    // 'office_setup' => $this->input->post('officesetup'),
                    // 'other_office_setup' => $this->input->post('typeofficesetup'),
                    // 'current_infra' => $this->input->post('currentinfra'),
                    // 'other_current_infra' => $this->input->post('typecurrentinfra'),
                    'francise_state' => $this->input->post('state'),
                    'frachise_pincode' => $this->input->post('pincode'),
                    'status' => '1',
                    'is_franchise' => 'no',
                    'login_role'=> '1',
                    'francise_area'=>$this->input->post('area'),
                    'francise_city'=>$this->input->post('city'),
                );
                if (!$new_user_id = $this->user_lib->create_user($save_data)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    do_action('users.signup', $new_user_id);
                    $this->session->set_flashdata('success', 'Account Created. Please login to continue.');
                    redirect(base_url('users?register=success'));
                }
            }else{
            $this->data['error'] = validation_errors();
            }
            $this->layout('user/franchise_fba', 'franchise_layout');
        }
    }
}
