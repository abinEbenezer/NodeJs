<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Staff extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/staff_lib');
        $this->userHasAccess('staff');
        //ini_set('display_errors', 1);
        ini_set('memory_limit', '512M');
    }

    function index()
    {
        $this->v();
    }
    
    function v($view = 'list', $page = 0)
    {
        $inner_content = '';
        switch ($view) {
            case 'list':
                $inner_content = $this->listUsers($page);
                break;
            case 'add_admin':
                $inner_content = $this->addAdmin($page);
                break;
            case 'assign_permission':
                $inner_content = $this->assignPermission($page);
                break;
            case 'telecaller_list':
                $inner_content = $this->listTelecallers($page);
                break;
            case 'add_telecaller':
                $inner_content = $this->addTelecaller($page);
                break;
            case 'telecaller_rules':
                $inner_content = $this->telecallerRules($page);
                break;

            default:
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view'] = $view;
        $this->layout('staff/view');
    }

    public function listUsers($page=1)
    {
        //list admin users
        
        $per_page=$this->input->get('perPage');
        
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 100;
        else
            $limit = $per_page;
        
        $filter = $this->input->get('filter');
        $apply_filters = array();
        
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
            
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['manager_id'])) {
            $apply_filters['id'] = $filter['manager_id'];
        }
        if (!empty($filter['admin_permission_level'])) {
            $apply_filters['admin_permission_level'] = $filter['admin_permission_level'];
        }

        $total_row = $this->staff_lib->countemployee($apply_filters);
        $config = array(
            'base_url' => base_url('admin/staff/v/list'),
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
        $offset = $limit * ($page?$page:1 - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;

        $admin_users = $this->staff_lib->getAdminUsers($limit, $offset, $apply_filters);

        $this->data['admin_users'] = $admin_users;
        $this->data['filter'] = $filter;
        return $this->load->view('admin/staff/list', $this->data, true);
    }

    public function deleteusers()
    {
        $userids = $this->input->post('ids');
        $exploreids = explode(",", $userids);
        $this->staff_lib->deleteuser($exploreids);
    }


    function listTelecallers($page = 1)
    {
        //list admin telecallers
        $admin_users = $this->staff_lib->getAdminTelecallers();

        $this->data['admin_users'] = $admin_users;
        return $this->load->view('admin/staff/telecaller_list', $this->data, true);
    }


    function addAdmin()
    {
        $this->load->library('admin/user_lib');
        $seller_details = '';
        if (!empty($filter['id']))
            $seller_details = $this->user_lib->getUserListFilter($filter['id']);
        $this->data['users'] = $seller_details;
        return $this->load->view('admin/staff/add_admin', $this->data, true);
    }

    function addAdminsubmit()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('user_id');
        $config = array(
            array(
                'field' => 'user_id',
                'label' => 'User',
                'rules' => 'trim|required|min_length[1]|max_length[40]|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
        {
            $id = $this->input->post('user_id');
            $save = array(
                'is_admin' => '1'
            );
            $this->user_lib->update($id, $save);
            $this->session->set_flashdata('success', 'Admin User Added');
            redirect('admin/staff/v/list');
        } else {
            $this->data['error'] = validation_errors();
        }
        $users = $this->user_lib->allUsers();
        $this->data['users'] = $users;
        return $this->load->view('admin/staff/add_admin', $this->data, true);
    }

    function addTelecaller($id = false)
    {

        $this->load->library('admin/user_lib');

        $this->load->library('form_validation');

        $config = array(
            array(
                'field' => 'user_id',
                'label' => 'User',
                'rules' => 'trim|required|min_length[1]|max_length[40]|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $id = $this->input->post('user_id');
            $save = array(
                'is_admin' => '1', //admin telecaller
                'user_type' => 'telecaller'
            );

            $this->user_lib->update($id, $save);


            $this->session->set_flashdata('success', 'Telecaller Added');
            redirect('admin/staff/v/telecaller_list');
        } else {
            $this->data['error'] = validation_errors();
        }


        $users = $this->user_lib->allUsers();
        $this->data['users'] = $users;

        return $this->load->view('admin/staff/add_telecaller', $this->data, true);
    }

    function assignPermission($id = false)
    {
        $this->load->library('admin/user_lib');
        $user = $this->user_lib->getByID($id);
        if (empty($user || $user->is_admin == '0')) {
            $this->session->set_flashdata('error', 'User is not admin');
            redirect('admin/staff/v/list');
        }

        $this->load->library('form_validation');

        $config = array(
            array(
                'field' => 'permission[]',
                'label' => 'Permission',
                'rules' => 'trim'
            ),
            array(
                'field' => 'access_level',
                'label' => 'Access Level',
                'rules' => 'trim|required'
            ),

        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $permissions = $this->input->post('permission');
            $save = array(
                'admin_permissions' => !empty($permissions) ? implode(',', $permissions) : '',
                'admin_permission_level' => $this->input->post('access_level'),
            );

            $this->user_lib->update($id, $save);

            $this->session->set_flashdata('success', 'Records Saved.');
            redirect('admin/staff/v/list');
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->load->config('admin_permissions');
        $permissions = $this->config->item('admin_permissions');


        $this->data['permissions'] = $permissions;

        $this->data['user'] = $user;
        return $this->load->view('admin/staff/assign_permission', $this->data, true);
    }


    function telecallerRules($id = false)
    {
        $this->load->library('admin/user_lib');
        $user = $this->user_lib->getByID($id);
        if (empty($user || $user->is_admin == '0' || $user->user_type != 'telecaller')) {
            $this->session->set_flashdata('error', 'User is not admin telecaller');
            redirect('admin/staff/v/telecaller_list');
        }

        $this->load->library('telecaller_lib');



        $rules = $this->telecaller_lib->getByUserID($id);

        if (!empty($rules)) {
            $rules->rules = json_decode($rules->rules);
            $this->data['rules'] = $rules;
        }



        $this->data['user'] = $user;

        $users = $this->user_lib->allUsers();
        $this->data['users'] = $users;

        return $this->load->view('admin/staff/telecaller_rules', $this->data, true);
    }

    function addTelecallerRule()
    {

        $this->load->library('admin/user_lib');
        $this->load->library('telecaller_lib');

        $this->load->library('form_validation');

        //        pr($this->input->post(), true);

        $config = array(
            array(
                'field' => 'ivr_type',
                'label' => 'dialer Type',
                'rules' => 'trim|required|in_list[ivr,local]'
            ),
            array(
                'field' => 'user_id',
                'label' => 'USER ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'permissions[]',
                'label' => 'Permission',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'seller[]',
                'label' => 'Seller',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'sku',
                'label' => 'SKU',
                'rules' => 'trim'
            ),

        );

        if ($this->input->post('ivr_type') == 'local') {
            $config[] = array(
                'field' => 'ivr_extension',
                'label' => 'Extension',
                'rules' => 'trim|required|numeric'
            );
        } else {
            $config[] = array(
                'field' => 'ivr_extension',
                'label' => 'Extension',
                'rules' => 'trim|numeric'
            );
        }

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $id = $this->input->post('user_id');
            $rules = array(
                'ivr_type' => $this->input->post('ivr_type'),
                'ivr_extension' => $this->input->post('ivr_extension'),
                'permissions' => $this->input->post('permissions'),
                'seller' => $this->input->post('seller'),
                'sku' => array_map('trim', explode(',', $this->input->post('sku')))
            );

            $this->telecaller_lib->create_update_rules($id, $rules);
            //create update rule

            $this->data['json'] = array('success' => 'done');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }

        $this->layout(false, 'json');
    }


    function removeAdmin($id = false)
    {
        $this->load->library('admin/user_lib');
        $user = $this->user_lib->getByID($id);
        if (empty($user || $user->is_admin == '0')) {
            $this->session->set_flashdata('error', 'User is not admin');
            redirect('admin/staff/v/list');
        }

        $save = array(
            'is_admin' => '0',
            'admin_permissions' => ''
        );

        $this->user_lib->update($id, $save);

        $this->session->set_flashdata('success', 'Admin Access Removed');
        redirect('admin/staff/v/list');
    }

    function removeTelecaller($id = false)
    {
        $this->load->library('admin/user_lib');
        $user = $this->user_lib->getByID($id);
        if (empty($user || $user->is_admin == '0' || $user->user_type != 'telecaller')) {
            $this->session->set_flashdata('error', 'User is not admin telecaller');
            redirect('admin/staff/v/telecaller_list');
        }

        $this->load->library('telecaller_lib');
        $deleted = $this->telecaller_lib->delete_telecaller($id);
        if ($deleted)
            $this->session->set_flashdata('success', 'Telecaller  Removed');
        else
            $this->session->set_flashdata('error', 'Unable to delete');
        redirect('admin/staff/v/telecaller_list');
    }
}
