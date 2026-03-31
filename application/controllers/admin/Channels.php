<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Channels extends Admin_controller{

    public function __construct() {
        parent::__construct();
        $this->load->library('admin/channels_lib');
         //$this->userHasAccess('channels');
    }

    public function all($page = 1)
	{
		$per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
        $limit = 50;
        else
        $limit = $per_page;
		$filter = $this->input->get('filter');
		$apply_filters = array();
		$apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
		if (!empty($filter['seller_id']))
        {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
		if (!empty($filter['start_date']))
        {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        }
		else
		{
			$filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
		}
        if (!empty($filter['end_date']))
        {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        }
		else
		{
			$filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
		}
		
		if (!empty($filter['channel']))
        {
            $apply_filters['channel'] = $filter['channel'];
        }
		
		if (!empty($filter['auto_fulfill']))
        {
            $apply_filters['auto_fulfill'] = $filter['auto_fulfill'];
        }
		
		if (!empty($filter['auto_cancel']))
        {
            $apply_filters['auto_cancel'] = $filter['auto_cancel'];
        }
		
		if (!empty($filter['auto_cod_paid']))
        {
            $apply_filters['auto_cod_paid'] = $filter['auto_cod_paid'];
        }
		
		$total_row = $this->channels_lib->countByUserID($apply_filters);
		$config = array(
            'base_url' => base_url('admin/channels/all'),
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
		$channels = $this->channels_lib->getChannelsByUserID($limit, $offset,$apply_filters);
		$this->load->library('admin/user_lib');
        $seller_details = $this->user_lib->getUserList();
        $this->data['users'] = $seller_details;
		$this->data['filter'] = $filter;
        $this->data['channels'] = $channels;
        $this->layout('channels/index');
    }

    public function marketplace($page = 1)
	{
       
		$per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
        $limit = 50;
        else
        $limit = $per_page;
		$filter = $this->input->get('filter');
		$apply_filters = array();
		$apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
		
		$total_row = $this->channels_lib->Countmarkelplace($apply_filters);
        
		$config = array(
            'base_url' => base_url('admin/channels/marketplace'),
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
		$channels = $this->channels_lib->fetchmarkelplace($limit, $offset,$apply_filters);
        // pr($channels,1);
		$this->data['filter'] = $filter;
        $this->data['channels'] = $channels;
        
        $this->layout('channels/marketplace');
    }
    public function edit_marketplace()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_id',
                'label' => 'Channel Id',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'email_id',
                'label' => 'Email Id',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'auth_pwd',
                'label' => 'Auth Password',
                'rules' => 'trim|required'
            ),
           
        );
        $status=$this->input->post('status');
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
         
        $channel_id=$this->input->post('channel_id');
        $save = array(
            
            'api_field_1'   => trim($this->input->post('email_id')),
            'api_field_2'   => trim($this->input->post('auth_pwd')),
            'status'=>trim($this->input->post('status'))
                        );
                     
        $this->channels_lib->update($channel_id, $save);
       // do_action('channel.courier', $channel_id);

        $users = $this->channels_lib->getUserIdByChannelId($channel_id);

        // pr($users,1);

            if ($status == 1) {
                $this->load->library('courier_lib');

                $user = $this->user_lib->getByID($users->user_id);
                if ($user->is_franchise == 'yes') {

                    $couriers = $this->courier_lib->getByUserIdAndType($users->user_id);

                    foreach ($couriers as $courier) {
                        $config['channel_id'] = $channel_id;
                        $config['mode'] = 'franchise';
                        $config['courier'][] = $courier;
                    }

                } else {
                    $config['channel_id'] = $channel_id;
                    $config['mode'] = 'ecom';
                }

                $this->load->library('channels/amazon', $config);
                $this->amazon->addCarrier($channel_id);
                do_action('channel.create', $channel_id);
            }
       
        $this->data['json'] = array('success' => 'done');  
          
        $this->session->set_flashdata('success', 'Marketplace Updated Successfully');
         }
         else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');

       
    }
}
