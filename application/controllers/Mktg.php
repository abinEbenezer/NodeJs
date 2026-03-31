<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Mktg extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('mktg_lib');
    }

    public function index() {
        
    }

    function add_user() {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Name',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'ad_account_name',
                'label' => 'Ads Account Name',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'ad_account_id',
                'label' => 'Ads Account ID',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'bm_name',
                'label' => 'Business Manager Name',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'bm_id',
                'label' => 'Business Manager ID',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'joining_url',
                'label' => 'Joining URL',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'backup_url',
                'label' => 'Backup URL',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_data = array(
                'name' => $this->input->post('name'),
                'ad_account_name' => $this->input->post('ad_account_name'),
                'ad_account_id' => $this->input->post('ad_account_id'),
                'bm_name' => $this->input->post('bm_name'),
                'bm_id' => $this->input->post('bm_id'),
                'joining_url' => $this->input->post('joining_url'),
                'backup_url' => $this->input->post('backup_url'),
            );
            if (!$this->mktg_lib->create_user($save_data)) {
                $this->data['error'] = $this->user_lib->get_error();
            } else {
                $this->session->set_flashdata('success', 'Details added successfully');
                redirect(base_url('mktg/add_user'));
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('mktg/add_user', 'mktg/layout');
    }

}
