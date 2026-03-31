<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Crm extends User_controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('apps/crm_lib');
        $this->userHasAccess('apps');
    }

    function index() {

        $filled = $this->crm_lib->getByUserID($this->user->account_id);
        if (!empty($filled)) {
            $this->data['filled'] = $filled;
        }

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'customer_name_words_count',
                'label' => 'Customer name minimum words count',
                'rules' => 'trim|numeric|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'customer_name_negative_words',
                'label' => 'Customer name does not contains words',
                'rules' => 'trim|min_length[1]|max_length[1000]'
            ),
            array(
                'field' => 'address_words_counts',
                'label' => 'Shipping Address minimum words count',
                'rules' => 'trim|numeric|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'address_negative_words',
                'label' => 'Shipping address does not contains words',
                'rules' => 'trim|min_length[1]|max_length[1000]'
            ),
            array(
                'field' => 'pincode_not_start_with',
                'label' => 'Pincode Does Not Starts With',
                'rules' => 'trim|min_length[1]|max_length[1000]'
            ),
            array(
                'field' => 'repeat_customer',
                'label' => 'No repeat customer in',
                'rules' => 'trim|numeric|min_length[1]|max_length[10]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            
            $save = array(
                'user_id' => $this->user->account_id,
                'mobile_length' => $this->input->post('mobile_length'),
                'pincode_length' => $this->input->post('pincode_length'),
                'customer_name_words_count' => $this->input->post('customer_name_words_count'),
                'customer_name_negative_words' => $this->input->post('customer_name_negative_words'),
                'address_words_count' => $this->input->post('address_words_count'),
                'address_negative_words' => $this->input->post('address_negative_words'),
                'pincode_not_start_with' => $this->input->post('pincode_not_start_with'),
                'repeat_customer' => $this->input->post('repeat_customer'),
            );
            if (!empty($filled)) {
                $this->crm_lib->update($filled->id, $save);
            } else {
                $this->crm_lib->create($save);
            }
            $this->data['success'] = 'Details has been saved.';
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('apps/crm');
    }

}
