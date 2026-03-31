<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ndr extends Caller_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('ndr_lib');
        $this->userHasAccess('ndr');
    }

    function dialer($id = false)
    {
        //get one records for dialer and assign to this caller

        $apply_filters = array();

        $is_single =  false;

        if ($id) {
            $ndr = $this->ndr_lib->getByID($id);
            if (empty($ndr) || $ndr->caller_id != $this->user->user_id) {
                $this->session->set_flashdata('error', 'No Records Found');
                redirect('caller/ndr', true);
            }
            if (strtolower($ndr->last_action_by) != 'courier') {
                $this->session->set_flashdata('error', 'Already submitted');
                redirect('caller/ndr', true);
            }
            $is_single = true;
        } else {

            if (!empty($this->caller_rules->seller)) {
                $apply_filters['seller_ids'] = $this->caller_rules->seller;
            }

            if (!empty($this->caller_rules->sku)) {
                $apply_filters['sku_in'] = $this->caller_rules->sku;
            }

            $ndr = $this->ndr_lib->getNDRforDailer($apply_filters);

            if (empty($ndr)) {
                $this->session->set_flashdata('error', 'No Records Found');
                redirect('caller/ndr', true);
            }

            //assign this NDR to current caller
            $this->ndr_lib->assignCaller($ndr->id, $this->user->user_id);
        }



        //get order products
        $this->load->library('orders_lib');
        $order = $this->orders_lib->getByID($ndr->order_id);

        $products = $this->orders_lib->getOrderProducts($ndr->order_id);

        $this->load->library('shipping_lib');
        $shipment = $this->shipping_lib->getByID($ndr->shipment_id);

        $this->load->library('courier_lib');
        $courier = $this->courier_lib->getByID($shipment->courier_id);

        $this->data['ndr'] = $ndr;
        $this->data['products'] = $products;
        //$this->data['ndr_actions'] = $actions;
        $this->data['order'] = $order;
        $this->data['shipment'] = $shipment;
        $this->data['courier'] = $courier;

        $this->data['is_single'] = $is_single;


        $this->layout('ndr/dialer');
    }

    function index($page = 1)
    {

        $limit = 50;


        $filter = $this->input->get('filter');
        $apply_filters = array();



        if (!empty($this->caller_rules->seller)) {
            $apply_filters['seller_ids'] = $this->caller_rules->seller;
        }

        if (!empty($this->caller_rules->sku)) {
            $apply_filters['sku_in'] = $this->caller_rules->sku;
        }

        if (!empty($filter['call_status'])) {
            $apply_filters['call_status'] = $filter['call_status'];
        }

        $total_row = $this->ndr_lib->countIVRforCaller($this->user->user_id, $apply_filters);
        $config = array(
            'base_url' => base_url('caller/ndr/index'),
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
        $ndrs = $this->ndr_lib->getIVRforCaller($this->user->user_id, $limit, $offset, $apply_filters);

        //pr($ndrs, true);
        $this->data['ndrs'] = $ndrs;
        $this->data['filter'] = $filter;


        $this->layout('ndr/index');
    }



    function action()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'ndr_id',
                'label' => 'NDR ID',
                'rules' => 'trim|required|integer'
            ),
            array(
                'field' => 'action',
                'label' => 'Action',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $ndr_id = $this->input->post('ndr_id');
            $action = $this->input->post('action');
            $remarks = $this->input->post('remarks');

            $ndr = $this->ndr_lib->getByID($ndr_id);

            if (empty($ndr) || $ndr->caller_id != $this->user->user_id) {
                $this->data['json'] = array('error' => 'NDR Not Found');
            } else {
                //submit ndr
                $update = array(
                    'ndr_id' => $ndr_id,
                    'action' => $action,
                    'remarks' => $remarks,
                    'source' => 'seller'
                );
                if ($this->ndr_lib->AddNDRAction($update)) {
                    $this->session->set_flashdata('success', 'Action Submitted Successfully');
                    $this->data['json'] = array('success' => 'done');
                } else {
                    $this->data['json'] = array('error' => $this->ndr_lib->get_error());
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function change_status()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'ndr_id',
                'label' => 'NDR ID',
                'rules' => 'trim|required|integer'
            ),
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $ndr_id = $this->input->post('ndr_id');
            $status = $this->input->post('status');

            $ndr = $this->ndr_lib->getByID($ndr_id);

            if (empty($ndr) || $ndr->caller_id != $this->user->user_id) {
                $this->data['json'] = array('error' => 'NDR Not Found');
            } else {
                //submit ndr
                $update = array(
                    'caller_status' => $status,
                );
                if ($this->ndr_lib->update($ndr_id, $update)) {
                    $this->data['json'] = array('success' => 'done');
                } else {
                    $this->data['json'] = array('error' => $this->ndr_lib->get_error());
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }


    function action_history()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'ndr_id',
                'label' => 'NDR ID',
                'rules' => 'trim|required|min_length[1]|max_length[20]|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $ndr_id = $this->input->post('ndr_id');
            $this->data['ndr_id'] = $ndr_id;
            //fetch NDR fdetails
            $ndr = $this->ndr_lib->getByID($ndr_id);
            if ($ndr && $ndr->user_id == $this->user->account_id) {
                $history = $this->ndr_lib->ndrActionHistory($ndr_id);
                $this->data['history'] = $history;
                $this->data['json'] = array('success' => $this->load->view('ndr/ndr_action_history', $this->data, true));
            } else {
                $this->data['json'] = array('error' => 'Invalid request');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }
}
