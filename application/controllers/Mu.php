<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Mu extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('user_lib');
    }

    function index($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $total_row = $this->user_lib->countSubUsers($this->user->account_id);
        $config = array(
            'base_url' => base_url('mu/index'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;

        $escalations = $this->user_lib->getSubUsers($this->user->account_id, $limit, $offset);

        $this->data['users'] = $escalations;
        $this->layout('mu/index');
    }
    function create_user($id = false)
    {
        if ($id) {
            $user = $this->user_lib->getByID($id);
            if (empty($user) || $user->parent_client != $this->user->account_id) {
                $this->session->set_flashdata('error', 'Invalid Access');
                redirect(base_url('mu'));
            }
            $this->data['user'] = $user;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'company_name',
                'label' => 'Company Name',
                'rules' => 'trim|required|min_length[2]|max_length[50]'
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
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'trim|required|min_length[3]|max_length[200]|valid_email'
            ),
            array(
                'field' => 'phone',
                'label' => 'Phone Number',
                'rules' => 'trim|required|exact_length[10]|numeric'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_data = array(
                'fname' => $this->input->post('fname'),
                'lname' => $this->input->post('lname'),
                'company_name' => $this->input->post('company_name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'status' => '1',
                'parent_client' => $this->user->account_id,
            );

            if (!empty($id)) {
                if (!$this->user_lib->update_user($id, $save_data)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    $this->session->set_flashdata('success', 'Account updated.');
                    redirect(base_url('mu'));
                }
            } else {
                if (!$new_user_id = $this->user_lib->create_user($save_data)) {
                    $this->data['error'] = $this->user_lib->get_error();
                } else {
                    do_action('users.signup', $new_user_id);
                    $this->session->set_flashdata('success', 'Account Created.');
                    redirect(base_url('mu'));
                }
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('mu/create_user');
    }
}
