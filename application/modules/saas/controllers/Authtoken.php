<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Authtoken extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');
        $this->load->library('user_lib');
        ini_set('display_errors', 1);
    }

    /**
     *  Login for SAAS Platform
     */

    function index_post()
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
        $token = $this->user_lib->commonuserApiLogin($input_data['email'], $input_data['password']);
        if (!$token) {
            $this->response([
                'status' => false,
                'message' => $this->user_lib->get_error(),
            ], 401);
        }
        $this->response([
            'status' => true,
            'data' => $token,
        ], 200);
    }
}
