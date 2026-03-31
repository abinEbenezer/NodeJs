<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Users extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_app');

        $this->load->library('user_lib');
    }

    function login_post()
    {
        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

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
                'rules' => 'trim|required|min_length[6]|max_length[50]'
            )
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $token = $this->user_lib->userApiLogin($input_data['email'], $input_data['password']);
        if (!$token) {
            $this->response([
                'status' => false,
                'message' => $this->user_lib->get_error(),
            ], 401);
        }

        $this->response([
            'status' => true,
            'data' => $token
        ], 200);
    }

    function authToken_post()
    {
        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'username',
                'label' => 'Username',
                'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'trim|required|min_length[6]|max_length[50]'
            )
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => "INVALID_CREDENTIALS",
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $token = $this->user_lib->userApiLogin($input_data['username'], $input_data['password']);
        if (!$token) {
            $this->response([
                'status' => "INVALID_CREDENTIALS",
                'message' => $this->user_lib->get_error(),
            ], 401);
        }

        $this->response([
            'status' => 'SUCCESS',
            'token' => $token
        ], 200);
    }

    function signup_post(){

         $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $this->load->library('form_validation');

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
                'field' => 'company_name',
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
            )
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $input_data['status'] = '1';
        $user_id = $this->user_lib->create_user($input_data);
        if (!$user_id) {
            $this->response([
                'status' => false,
                'message' => $this->user_lib->get_error(),
            ], 401);
        }
        $this->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user_id,
            'parent_id' => ''
        );

        $token = $this->jwt_lib->encode($jwt_data, 10800);
        $this->response([
            'status' => true,
            'token' => $token
        ], 200);
    }

    function forgot_post()
    {

        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
            ),

        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }
        $res = $this->user_lib->forgot_password($input_data['email']);
        if (!$res) {
            $this->response([
                'status' => false,
                'message' => $this->user_lib->get_error(),
            ], 401);
        }

        $this->response([
            'status' => true,
            'message' => $res
        ], 200);
    }
   
}
