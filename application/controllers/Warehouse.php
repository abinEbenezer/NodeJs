<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Warehouse extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('warehouse_lib');
        $this->userHasAccess('settings');
    }

    public function index()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['warehouse_type'])) {
            $apply_filters['warehouse_type']= $filter['warehouse_type'];
        }
        else
        {
            $apply_filters['warehouse_type']='All';   
        }
        $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id,"",$apply_filters);
        $this->data['filter'] = $filter;
        $this->data['warehouses'] = $warehouses;
        $this->layout('warehouse/index');
    }

    function add($id = false)
    {
        $warehouse = array();
        if ($id) {
            $warehouse = $this->warehouse_lib->getByID($id);
            if (empty($warehouse) || $warehouse->user_id != $this->user->account_id) {
                $this->session->set_flashdata('error', 'No Records Found');
                redirect('warehouse', true);
            }
        }

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Warehouse Name',
                'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
            ),
            array(
                'field' => 'contact_name',
                'label' => 'Contact Name',
                'rules' => 'trim|required|min_length[2]|max_length[20]'
            ),
            array(
                'field' => 'phone',
                'label' => 'Contact No.',
                'rules' => 'trim|required|exact_length[10]|numeric'
            ),
            array(
                'field' => 'address_1',
                'label' => 'Address 1',
                'rules' => 'trim|required|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'address_2',
                'label' => 'Address 2',
                'rules' => 'trim|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'city',
                'label' => 'City',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'state',
                'label' => 'State',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'zip',
                'label' => 'Pin Code',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'gst_number',
                'label' => 'GST Number',
                'rules' => 'trim|exact_length[15]|alpha_numeric'
            ),
            array(
                'field' => 'hide_customer_contact',
                'label' => 'Hide Customer Contact',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'hide_label_address',
                'label' => 'Hide Warehouse Address',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'hide_label_pickup_mobile',
                'label' => 'Hide Warehouse Mobile',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'hide_label_products',
                'label' => 'Hide Products',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'hide_label_consignor_address',
                'label' => 'Hide Consignor',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'support_email',
                'label' => 'Support Email',
                'rules' => 'trim|valid_email'
            ),
            array(
                'field' => 'support_phone',
                'label' => 'Support Phone',
                'rules' => 'trim|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'name' => $this->input->post('name'),
                'contact_name' => $this->input->post('contact_name'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'address_1' => $this->input->post('address_1'),
                'address_2' => $this->input->post('address_2'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'country' => 'India',
                'zip' => $this->input->post('zip'),
                'gst_number' => $this->input->post('gst_number'),
                'hide_label_address' => ($this->input->post('hide_label_address') == '1') ? '1' : '0',
                'hide_label_pickup_mobile' => ($this->input->post('hide_label_pickup_mobile') == '1') ? '1' : '0',
                'hide_label_products' => ($this->input->post('hide_label_products') == '1') ? '1' : '0',
                'hide_customer_contact'=> ($this->input->post('hide_customer_contact') == '1') ? '1' : '0',
                'hide_label_consignor_address'=> ($this->input->post('hide_label_consignor_address') == '1') ? '1' : '0',
                'support_email' => $this->input->post('support_email'),
                'support_phone' => $this->input->post('support_phone'),
            );

            if (!empty($warehouse)) {
                $this->warehouse_lib->update($warehouse->id, $save);
                $this->session->set_flashdata('success', 'Warehouse Updated');
                redirect('warehouse', true);
            } else {
                $user_warehouse = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);
                if (empty($user_warehouse)) {
                    $save['is_default'] = '1';
                }

                $save['active'] = '1';
                $new_id = $this->warehouse_lib->create($save);
                $this->session->set_flashdata('success', 'Warehouse Created');
                redirect('warehouse', true);
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['warehouse'] = $warehouse;
        $this->data['state_codes'] = $this->config->item('state_codes');
        $this->layout('warehouse/add');
    }

    function toggle_status($warehouse_id = false)
    {

        if (!$warehouse_id)
            return false;


        $change_status = $this->warehouse_lib->toogleStatus($warehouse_id, $this->user->account_id);

        if (!$change_status) {
            $this->session->set_flashdata('error', $this->warehouse_lib->get_error());
        } else {
            $this->session->set_flashdata('success', 'Warehouse Status Changed');
        }


        redirect('warehouse', true);
    }

    function toggle_default($warehouse_id = false)
    {

        if (!$warehouse_id)
            return false;


        $toggle_default = $this->warehouse_lib->makeDefault($warehouse_id, $this->user->account_id);

        if (!$toggle_default) {
            $this->session->set_flashdata('error', $this->warehouse_lib->get_error());
        } else {
            $this->session->set_flashdata('success', 'Records Updated');
        }


        redirect('warehouse', true);
    }

    public function get_customer()
    {
        $phone = $this->input->post('phone');
        $pickup_details = $this->warehouse_lib->getBycustomerphone($phone);
        if(!empty($pickup_details))
        {
            $arr['contact_name']= $pickup_details['0']->contact_name;
            $arr['phone']= $pickup_details['0']->phone;
            $arr['city']= $pickup_details['0']->city;
            $arr['state']= $pickup_details['0']->state;
            $arr['zip']= $pickup_details['0']->zip;
            $arr['pickup_address']= $pickup_details['0']->address_1 .' '.$pickup_details['0']->address_2 ;
            $arr['id']=$pickup_details[0]->id;
            echo json_encode($arr);
        }
    }
}
