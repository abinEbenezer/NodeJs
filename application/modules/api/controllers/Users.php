<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Users extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');
        $this->load->library('user_lib');
        ini_set('display_errors', 1);
    }

    /**
     *  Login for ecom users ('is_franchise', 'no')
     */

    function login_post()
    {
        $this->response([
            'status' => false,
            'message' => 'Please retry this endpoint (https://shipment.xpressbees.com)'
        ], 404);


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

    /**
     *  Login for franchise users ('is_franchise', 'yes')
     */
    function franchise_login_post()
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

        $token = $this->user_lib->userApiLoginfranchise($input_data['email'], $input_data['password']);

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

    function franchise_logintest_post()
    {
        // $input_json = $this->input->raw_input_stream;

        // $input_data = json_decode($input_json, true);

        // $this->form_validation->set_data($input_data);

       // $this->load->library('form_validation');
        // $config = array(
        //     array(
        //         'field' => 'email',
        //         'label' => 'Email',
        //         'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
        //     ),
        //     array(
        //         'field' => 'password',
        //         'label' => 'Password',
        //         'rules' => 'trim|required|min_length[6]|max_length[50]'
        //     )
        // );

      //  $this->form_validation->set_rules($config);

        // if (!$this->form_validation->run()) {
        //     $this->response([
        //         'status' => false,
        //         'message' => strip_tags(validation_errors())
        //     ], 404);
        // }

        $token = $this->user_lib->userApiLoginfranchisetest("");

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


    function franchise_user_login_post()
    {

        $input_json = $this->input->raw_input_stream;

        $input_data = json_decode($input_json, true);

        $this->form_validation->set_data($input_data);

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
        $this->load->model('customer_model');

        $user = $this->customer_model->userByEmailPassword($input_data['username'], sha1($input_data['password']));
        // pr($user,1);
        if (empty($user)) {
            $this->response([
                'status' => false,
                'message' =>  'Invalid username or password',
            ], 404);
        }

        $this->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
            'parent_id' => $user->parent_id,
            'email' => $user->email
        );

        $token = $this->jwt_lib->encode($jwt_data, 10800);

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
   
}
