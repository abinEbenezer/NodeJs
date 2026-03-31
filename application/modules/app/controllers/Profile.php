<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Profile extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_app');

        $this->validateAPIToken();
        $this->load->library('Setting_lib');
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }


    function index_get()
    {

        $setting = $this->setting_lib->getsettingByUserID($this->account_id);

        if (empty($setting)) {
            $this->response([
                'status' => false,
                'message' => 'No records found'
            ], 404);
        }

        $this->response([
            'status' => true,
            'data' => $setting
        ], 200);
    }

    function setting_update_post()
    {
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
                'field' => 'phone',
                'label' => 'Contact Number',
                'rules' => 'trim|required|exact_length[10]|numeric'
            )
        );

        if (!empty($input_data['currentpassword']) || !empty($input_data['checkpassword'])) {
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
        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $save_data = array(
            'fname' => $input_data['fname'],
            'lname' => $input_data['lname'],
            'phone' => $input_data['phone'],
        );
        if (!empty($input_data['currentpassword'])) {
            $save_data['password'] = SHA1($input_data['currentpassword']);
        }
        if (!$this->setting_lib->update_user($this->account_id, $save_data)) {
            $this->response([
                'status' => false,
                'message' => $this->setting_lib->get_error()
            ], 404);
        } else {
            $this->response([
                'status' => true,
                'token' => 'Account Details Updated Successfully'
            ], 200);
        }
    }
}
