<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Warehouse extends RestController
{

    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');
        $this->methods['index_get']['limit'] = 10;
        $this->methods['create_post']['limit'] = 10;
        if (!empty($this->_apiuser))
            $this->account_id = $this->_apiuser->user_id;
        $this->load->library('warehouse_lib');
    }

    //get all orders from the db. Default is 50
    function index_get()
    {

        $return = array();
        $results = $this->warehouse_lib->getUserAllWarehouse($this->account_id);

        if (!empty($results)) {
            foreach ($results as $result) {
                $return[] = array(
                    'id' => $result->id,
                    'name' => $result->name,
                    'active' => $result->active
                );
            }
        }

        $this->response([
            'status' => true,
            'data' => $return
        ], 200);
    }

    function create_post()
    {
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
                'field' => 'hide_label_address',
                'label' => 'Hide Warehouse Address',
                'rules' => 'trim|in_list[0,1]'
            ),
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        $save = array(
            'user_id' => $this->account_id,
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
        );


        $user_warehouse = $this->warehouse_lib->getUserAllWarehouse($this->account_id, true);

        if (empty($user_warehouse)) {
            $save['is_default'] = '1';
        }

        $save['active'] = '1';
        $new_id = $this->warehouse_lib->create($save);

        $this->warehouse_lib->createUpdateWarehouseWithCourier($new_id);

        $this->response([
            'status' => true,
            'data' => $new_id
        ], 200);
    }
}
