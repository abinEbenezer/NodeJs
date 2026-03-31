<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Autoship extends User_controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('apps/autoship_lib');
        $this->userHasAccess('apps');
    }

    function index() {

        $user_rules = $this->autoship_lib->getUserRule($this->user->account_id);

        //get user autoship filters
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'priority_type',
                'label' => 'Courier Priority',
                'rules' => 'trim|required|in_list[cheapest,custom]'
            ),
        );

        if ($this->input->post('priority_type') == 'cheapest') {
            $config[] = array(
                'field' => 'cheapest_mode',
                'label' => 'Cheapest Mode',
                'rules' => 'trim|required|in_list[air,surface,any]'
            );
        }
        if ($this->input->post('priority_type') == 'custom') {
            $config[] = array(
                'field' => 'z1_mode',
                'label' => 'Within City',
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => 'z2_mode',
                'label' => 'Within State',
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => 'z3_mode',
                'label' => 'Metro to Metro',
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => 'z4_mode',
                'label' => 'Rest of India',
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => 'z5_mode',
                'label' => 'North East, J&K',
                'rules' => 'trim|required'
            );
        }

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            //save the details to db

            $save = array(
                'user_id' => $this->user->account_id,
                'priority_type' => (!empty($this->input->post('priority_type'))) ? $this->input->post('priority_type') : '',
                'cheapest_mode' => (!empty($this->input->post('cheapest_mode'))) ? $this->input->post('cheapest_mode') : '',
                'z1_mode' => (!empty($this->input->post('z1_mode'))) ? $this->input->post('z1_mode') : '',
                'z2_mode' => (!empty($this->input->post('z2_mode'))) ? $this->input->post('z2_mode') : '',
                'z3_mode' => (!empty($this->input->post('z3_mode'))) ? $this->input->post('z3_mode') : '',
                'z4_mode' => (!empty($this->input->post('z4_mode'))) ? $this->input->post('z4_mode') : '',
                'z5_mode' => (!empty($this->input->post('z5_mode'))) ? $this->input->post('z5_mode') : '',
            );

            if (!empty($user_rules)) {

                $this->autoship_lib->update($user_rules->id, $save);
            } else {
                $this->autoship_lib->create($save);
            }

            $user_rules = $this->autoship_lib->getUserRule($this->user->account_id);
            $this->data['success'] = 'Courier Priority Saved';
        } else {
            $this->data['error'] = validation_errors();
        }


        $this->load->library('courier_lib');
        $this->data['couriers'] = $this->courier_lib->userAvailableCouriers($this->user->account_id);

        $this->data['rule'] = $user_rules;

        $this->layout('apps/autoship/autoship');
    }

}
