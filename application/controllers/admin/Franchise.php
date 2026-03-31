<?php

use Mpdf\Tag\Em;

defined('BASEPATH') OR exit('No direct script access allowed');

class Franchise extends Admin_controller{
    public function __construct() {
        parent::__construct();
        $this->userHasAccess('franchise');
        $this->load->library('admin/franchise_lib');
        $this->load->model('User_logs_model');
        $this->load->library('admin/fba_user_lib');
	}
    
    function index($page = 1) {

        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();
      // pr($filter); die;
      
        // $apply_filters['start_date'] = strtotime("-30 days midnight");
        // $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
       
            
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
            $this->data['user_id'] = $filter['seller_id'][0];
        }
        
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        // } else {
        //     $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        // } else {
        //     $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
         }

        if (!empty($filter['courier_type'])) {
            $apply_filters['courier_type'] = $filter['courier_type'];
        }
        if (!empty($filter['courier_mode'])) {
            $apply_filters['courier_mode'] = $filter['courier_mode'];
        }
 

        // $this->userHasAccess('franchise_courier_view');
        // pr($apply_filters); die;

        $total_row = $this->franchise_lib->countByUserID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/franchise/index/'),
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
        $this->data['filter'] = $filter;
        $couriers = $this->franchise_lib->fetchByUserID($limit, $offset, $apply_filters);

        $this->load->library('admin/user_lib');
        $seller_details = '';
        if (!empty($filter['seller_id']))
            $seller_details = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
        $this->data['seller_name'] = $seller_details;

        // pr($courier,1);
        if (!empty($couriers)) {
            foreach ($couriers as $key => $courier) {
                // pr($courier,1);
                $couriers[$key]->cod = $this->franchise_lib->GetAWBTotalListUnused($courier->user_id, $courier->courier_id);
                $couriers[$key]->b2ch = $this->franchise_lib->GetAWBUnusedB2chCount($courier->user_id,$courier->courier_id);
                $couriers[$key]->total_cargo_awb = $this->franchise_lib->GetCargoAWBTotalListUnused($courier->user_id, $courier->courier_id);
                $couriers[$key]->total_cargo_mps = $this->franchise_lib->GetCargoMPSTotalListUnused($courier->user_id, $courier->courier_id);
            }
        }
        // pr( $couriers, 1);
        $this->data['couriers'] = $couriers;


        $this->layout('franchise/index');

    }


    function b2c_courier($user_id = false, $id = false) {
        $this->userHasAccess('franchise_courier_create');

        $this->load->library('admin/user_lib');
        
         $courier_id = false;
        if ($id) {
            $courier = $this->franchise_lib->getByIDs($id, $user_id);
            if(empty($courier)) {
                $this->session->set_flashdata('error', 'Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['courier'] = $courier;
            $user_id = $courier->user_id;
            $courier_id = $courier->courier_id;
        }

        if(!empty($user_id)) {
            $seller_details = $this->fba_user_lib->getByID($user_id);
            if(empty($seller_details)) {
                $this->session->set_flashdata('error', 'Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['user'] = $seller_details;
        }

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'user_id',
                'label' => 'Seller Name',
                'rules' => 'trim|required|min_length[1]|max_length[50]|numeric'
            ),
            array(
                'field' => 'api_field_1',
                'label' => 'API Key',
                'rules' => 'trim|required|min_length[2]|max_length[100]|alpha_dash'
            ),
            array(
                'field' => 'api_field_2',
                'label' => 'Secret Key',
                'rules' => 'trim|required|min_length[2]|max_length[100]'
            ),
            array(
                'field' => 'api_field_3',
                'label' => 'Business Account Name',
                'rules' => 'trim|required|min_length[2]|max_length[100]'
            ),
            array(
                'field' => 'api_field_4',
                'label' => 'Username',
                'rules' => 'trim|required|min_length[2]|max_length[100]'
            ),
            array(
                'field' => 'api_field_5',
                'label' => 'Password',
                'rules' => 'trim|required|min_length[2]|max_length[100]'
            ),
            array(
                'field' => 'api_field_6',
                'label' => 'Account Type',
                'rules' => 'trim|required|in_list[b2c,b2ch]'
            ),
            array(
                'field' => 'api_field_7',
                'label' => 'Courier Type',
                'rules' => 'trim|required|in_list[surface,air]'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if(empty($user_id))
                $user_id = $this->input->post('user_id');

             // Log Details save in DB..
            $get_b2c_courier= $this->franchise_lib->all_courier_list($user_id);
            $old_b2c_courier = json_encode($get_b2c_courier);
            if(!empty($get_b2c_courier))
            {
                $lastid = $this->User_logs_model->saveuserLogInDB($user_id,$old_b2c_courier,'admin_error');
            }
            $temp_request = isset($_POST)?$_POST:'';
            $new_request= json_encode($temp_request);
            $this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update B2C Courier Details.'.$new_request.')','admin_error');     
     
            $save_courier = array(
                'name' => $this->input->post('name'),
                'display_name' => $this->input->post('api_field_3'),
                'code' => 'xb'.strtolower($this->input->post('api_field_7')),
                'courier_type' => strtolower($this->input->post('api_field_7')),
                'order_type' => 'ecom',
            );

            $save_franchise_courier = array(
                'name' => $this->input->post('name'),
                'api_field_1' => $this->input->post('api_field_1'),
                'api_field_2' => $this->input->post('api_field_2'),
                'api_field_3' => $this->input->post('api_field_3'),
                'api_field_4' => $this->input->post('api_field_4'),
                'api_field_5' => $this->input->post('api_field_5'),
                'api_field_6' => $this->input->post('api_field_6'),
                'api_field_7' => strtolower($this->input->post('api_field_7')),
                'status' => $this->input->post('status')
            );

            if ($id) {
                $this->franchise_lib->courier_update($courier_id, $save_courier);
                $this->franchise_lib->update($id, $save_franchise_courier);
                //$this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update Courier Details.'.implode(",",$save_courier).' Update Franchise Courier Details_'.implode(",",$save_franchise_courier).')','admin_error');
                $this->session->set_flashdata('success', 'Franchise Courier Updated Successfully');
            } else {
                $save_courier['user_id'] = $this->input->post('user_id');
                $courier_id = $this->franchise_lib->courier_create($save_courier);

                $save_franchise_courier['user_id'] = $this->input->post('user_id');
                $save_franchise_courier['courier_id'] = $courier_id;
        		$save_franchise_courier['courier_code'] = 'xpressbees_new';
                $this->franchise_lib->create($save_franchise_courier);

                // if($this->input->post('user_id') == '6046')
                // {
                   do_action('newawbbatch.create',$courier_id);
                // }
               // $this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update Courier Details.'.implode(",",$save_courier).' Update Franchise Courier Details_'.implode(",",$save_franchise_courier).')','admin_error');
                $this->session->set_flashdata('success', 'Franchise Courier Created Successfully');
            }

            $this->load->library('admin/userscourier_lib');
            $user_id = $user_id==false ? $this->input->post('user_id'): $user_id;
            $user_couriers = $this->userscourier_lib->getRecordsUserID($user_id);

            $user_couriers_id = !empty($user_couriers->id) ? $user_couriers->id : '';
            $courier_ids = !empty($user_couriers->courier_ids) ? explode(',', $user_couriers->courier_ids) : [];
            $disabled_couriers = !empty($user_couriers->disabled_couriers) ? explode(',', $user_couriers->disabled_couriers) : [];

            if(!empty($this->input->post('status'))) {
                $courier_ids[] = $courier_id;
                
                sort($courier_ids, SORT_NATURAL | SORT_FLAG_CASE);

                $save_user_couriers = array(
                    'user_id' => $user_id,
                    'courier_ids' => implode(',', array_unique($courier_ids))
                );

                $pos = array_search($courier_id, $disabled_couriers);
                if($pos !== false) {                    
                    unset($disabled_couriers[$pos]);
                    sort($disabled_couriers, SORT_NATURAL | SORT_FLAG_CASE);
                    $save_user_couriers['disabled_couriers'] = implode(',', array_unique($disabled_couriers));
                }
            } else {
                $disabled_couriers[] = $courier_id;
                
                sort($disabled_couriers, SORT_NATURAL | SORT_FLAG_CASE);

                $save_user_couriers = array(
                    'user_id' => $user_id,
                    'disabled_couriers' => implode(',', array_unique($disabled_couriers))
                );
                
                $pos = array_search($courier_id, $courier_ids);
                if($pos !== false) {
                    unset($courier_ids[$pos]);
                    sort($courier_ids, SORT_NATURAL | SORT_FLAG_CASE);
                    $save_user_couriers['courier_ids'] = implode(',', array_unique($courier_ids));
                }
            }

            if($user_couriers_id) {
                $this->userscourier_lib->update_courier($user_couriers_id, $save_user_couriers);
               // $this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update Courier Details.'.implode(",",$save_user_couriers).')','admin_error');
            } else {
                $this->userscourier_lib->insert_courier($save_user_couriers);
               // $this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update Courier Details.'.implode(",",$save_user_couriers).')','admin_error');
            }

            $filter['filter']['seller_id'][] = $user_id;
            $user_url = http_build_query($filter);

            redirect("admin/franchise/index/?$user_url", true);
        } else {
            $this->data['error'] = validation_errors();
        }
            
        $this->data['id'] = $id;
        $this->data['user_id'] = $user_id;
        $this->data['courier_id'] = $courier_id;

        $this->layout('franchise/b2c_courier');
    }

    function b2b_courier($user_id = false, $id = false) {

        $this->userHasAccess('franchise_courier_create');

        $this->load->library('admin/user_lib');
        
        $courier_id = false;
        if ($id) {
            $courier = $this->franchise_lib->getByIDs($id, $user_id);
            if(empty($courier)) {
                $this->session->set_flashdata('error', 'Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['courier'] = $courier;
            $user_id = $courier->user_id;
            $courier_id = $courier->courier_id;
        }

        if(!empty($user_id)) {
            $seller_details = $this->fba_user_lib->getByID($user_id);
            if(empty($seller_details)) {
                $this->session->set_flashdata('error', 'Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['user'] = $seller_details;
        }

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'user_id',
                'label' => 'Seller Name',
                'rules' => 'trim|required|min_length[1]|max_length[50]|numeric'
            ),
            array(
                'field' => 'api_field_1',
                'label' => 'API Key',
                'rules' => 'trim|required|min_length[2]|max_length[100]|alpha_dash'
            ),
            array(
                'field' => 'api_field_6',
                'label' => 'Account Type',
                'rules' => 'trim|required|in_list[b2b]'
            ),
            array(
                'field' => 'api_field_7',
                'label' => 'Courier Type',
                'rules' => 'trim|required|in_list[surface,air]'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            if(empty($user_id))
                $user_id = $this->input->post('user_id');

            // Log Details save in DB..
            $get_b2b_courier= $this->franchise_lib->all_courier_list($user_id);
            $old_b2b_courier = json_encode($get_b2b_courier);
            if(!empty($get_b2b_courier))
            {
                $lastid = $this->User_logs_model->saveuserLogInDB($user_id,$old_b2b_courier,'admin_error');
            }
            $temp_request = isset($_POST)?$_POST:'';
            $new_request= json_encode($temp_request);
            $this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update B2B Courier Details.'.$new_request.')','admin_error');     
     
            $save_courier = array(
                'name' => $this->input->post('name'),
                'display_name' => $this->input->post('name'),
                'code' => 'xb'.strtolower($this->input->post('api_field_7')),
                'courier_type' => strtolower($this->input->post('api_field_7')),
                'order_type' => 'cargo',
            );

            $save_franchise_courier = array(
                'name' => $this->input->post('name'),
                'api_field_1' => $this->input->post('api_field_1'),
                'api_field_6' => $this->input->post('api_field_6'),
                'api_field_7' => strtolower($this->input->post('api_field_7')),
                'status' => $this->input->post('status')
            );

            if ($id) {
                $this->franchise_lib->courier_update($courier_id, $save_courier);
                
                $this->franchise_lib->update($id, $save_franchise_courier);
                $this->User_logs_model->updateLogInDB($lastid,$user_id, 'Update Courier Details.'.implode(",",$save_courier).' Update Franchise Courier Details_'.implode(",",$save_franchise_courier).')','admin_error');
                $this->session->set_flashdata('success', 'Franchise Courier Updated Successfully');
            } else {
                $save_courier['user_id'] = $this->input->post('user_id');
                $courier_id = $this->franchise_lib->courier_create($save_courier);

                $save_franchise_courier['user_id'] = $this->input->post('user_id');
                $save_franchise_courier['courier_id'] = $courier_id;
                $save_franchise_courier['courier_code'] = 'xpressbees_cargo';
                
                $this->franchise_lib->create($save_franchise_courier);

                //Added By Simran Swati
                //  if($this->input->post('user_id') == '6046')
                //  {
                do_action('newcargoawbbatch.create',$courier_id);
                //  }

                $this->session->set_flashdata('success', 'Franchise Courier Created Successfully');
            }

            $this->load->library('admin/userscourier_lib');
            $user_couriers = $this->userscourier_lib->getRecordsUserID($user_id);

            $user_couriers_id = !empty($user_couriers->id) ? $user_couriers->id : '';
            $courier_ids = !empty($user_couriers->courier_ids) ? explode(',', $user_couriers->courier_ids) : [];
            $disabled_couriers = !empty($user_couriers->disabled_couriers) ? explode(',', $user_couriers->disabled_couriers) : [];

            if(!empty($this->input->post('status'))) {
                $courier_ids[] = $courier_id;
                
                sort($courier_ids, SORT_NATURAL | SORT_FLAG_CASE);

                $save_user_couriers = array(
                    'user_id' => $user_id,
                    'courier_ids' => implode(',', array_unique($courier_ids))
                );

                $pos = array_search($courier_id, $disabled_couriers);
                if($pos !== false) {                    
                    unset($disabled_couriers[$pos]);
                    sort($disabled_couriers, SORT_NATURAL | SORT_FLAG_CASE);
                    $save_user_couriers['disabled_couriers'] = implode(',', array_unique($disabled_couriers));
                }
            } else {
                $disabled_couriers[] = $courier_id;
                
                sort($disabled_couriers, SORT_NATURAL | SORT_FLAG_CASE);

                $save_user_couriers = array(
                    'user_id' => $user_id,
                    'disabled_couriers' => implode(',', array_unique($disabled_couriers))
                );
                
                $pos = array_search($courier_id, $courier_ids);
                if($pos !== false) {
                    unset($courier_ids[$pos]);
                    sort($courier_ids, SORT_NATURAL | SORT_FLAG_CASE);
                    $save_user_couriers['courier_ids'] = implode(',', array_unique($courier_ids));
                }
            }

            if($user_couriers_id) {
                $this->userscourier_lib->update_courier($user_couriers_id, $save_user_couriers);
            } else {
                $this->userscourier_lib->insert_courier($save_user_couriers);
            }
            $filter['filter']['seller_id'][] = $user_id;
            $user_url = http_build_query($filter);
            redirect("admin/franchise/index/?$user_url", true);

            //redirect("admin/franchise/index/$user_id", true);
        } else {
            $this->data['error'] = validation_errors();
        }
            
        $this->data['id'] = $id;
        $this->data['user_id'] = $user_id;
        $this->data['courier_id'] = $courier_id;

        $this->layout('franchise/b2b_courier');
    }

    function import_awb($user_id = false, $id = false) {
        $this->userHasAccess('franchise_awb_import');

        if (!$this->franchise_lib->uploadAWB()) {
            $this->data['error'] = $this->franchise_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'AWB uploaded successfully');
            redirect('admin/franchise/index', true);
        }

    	if(empty($user_id)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
        	redirect('admin/franchise/index', true);
        }

    	$seller_details = $this->fba_user_lib->getByID($user_id);
    	if(empty($seller_details)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
        	redirect('admin/franchise/index', true);
        }

        $courier_id = false;
        if ($id) {
            $courier = $this->franchise_lib->getByIDs($id, $user_id);
            if(empty($courier)) {
                $this->session->set_flashdata('error', 'Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['courier'] = $courier;
            $courier_id = $courier->courier_id;
        }

        if(empty($courier_id)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
            redirect('admin/franchise/index', true);
        }

        $this->load->library('admin/courier_lib');
        $couriers = $this->courier_lib->getByID($courier_id);
        if(empty($couriers)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
            redirect('admin/franchise/index', true);
        }

        $order_type = $couriers->order_type;
        
    	$this->data['user'] = $seller_details;

        $this->data['couriers'] = $couriers;

        $this->data['user_id'] = $user_id;

        $this->data['courier_id'] = $courier_id;
        
        $this->data['order_type'] = $order_type;

        if($order_type == 'cargo')
            $this->layout('franchise/b2b_awb_upload');
        else
            $this->layout('franchise/b2c_awb_upload');
    }

    function import_pincode($user_id = false, $id = false) {
        redirect('admin/franchise/index', true);
    }

    function file_check()
    {
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (isset($_FILES['importFile']['name']) && $_FILES['importFile']['name'] != "") {
            $mime = get_mime_by_extension($_FILES['importFile']['name']);
            $fileAr = explode('.', $_FILES['importFile']['name']);
            $ext = end($fileAr);
            if (($ext == 'csv') && in_array($mime, $allowed_mime_types)) {
                return true;
            } else {
                $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');
                return false;
            }
        } else {
            $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');
            return false;
        }
    }

    function import_b2c($user_id = false, $id = false){

       
        $this->userHasAccess('franchise_awb_import');
       
        if (!$this->franchise_lib->uploadAWB()) {
            $this->data['error'] = $this->franchise_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'AWB uploaded successfully');
            redirect('admin/franchise/index', true);
        }

    	if(empty($user_id)) {
            $this->session->set_flashdata('error', 'User id Invalid Request!');
        	redirect('admin/franchise/index', true);
        }

    	$seller_details = $this->fba_user_lib->getByID($user_id);
    	if(empty($seller_details)) {
            $this->session->set_flashdata('error', 'Seller Details Invalid Request!');
        	redirect('admin/franchise/index', true);
        }

        $courier_id = false;
        if ($id) {
            $courier = $this->franchise_lib->getByIDs($id, $user_id);
            if(empty($courier)) {
                $this->session->set_flashdata('error', 'Courier Id Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['courier'] = $courier;
            $courier_id = $courier->courier_id;
        }

        if(empty($courier_id)) {
            $this->session->set_flashdata('error', 'Courier Invalid Request!');
            redirect('admin/franchise/index', true);
        }

        $this->load->library('admin/courier_lib');
        $couriers = $this->courier_lib->getByID($courier_id);
        if(empty($couriers)) {
            $this->session->set_flashdata('error', 'Courier 2 Invalid Request!');
            redirect('admin/franchise/index', true);
        }
        
        $order_type = $couriers->order_type;
        
    	$this->data['user'] = $seller_details;

        $this->data['couriers'] = $couriers;

        $this->data['user_id'] = $user_id;

        $this->data['courier_id'] = $courier_id;
        
        $this->data['order_type'] = $order_type;
             
        //echo $courier_id;die();
        $awb_Total_COD_list=$this->franchise_lib->GetAWBTotalList($courier_id);
        $this->data['awb_Total_COD_list'] = $awb_Total_COD_list;
        //pr($awb_Total_COD_list);die();
        
        $awb_used_COD_list=$this->franchise_lib->GetAWBUsedCODList($courier_id);
        $this->data['awb_used_COD_list'] = $awb_used_COD_list;

        $awb_used_prepaid_list=$this->franchise_lib->GetAWBUsedPrepaidList($courier_id);
        $this->data['awb_used_prepaid_list'] = $awb_used_prepaid_list;
        
        $awb_total_Prepaid_list=$this->franchise_lib->GetAWBTotalPrepaidList($courier_id);
        $this->data['awb_total_Prepaid_list'] = $awb_total_Prepaid_list;
               
      
        if($order_type == 'cargo')
            $this->layout('franchise/new_b2c_awb_upload');
        else
            $this->layout('franchise/new_b2c_awb_upload');
    }

    function import_b2b($user_id = false, $id = false){
        $this->userHasAccess('franchise_awb_import');

        if (!$this->franchise_lib->uploadAWB()) {
            $this->data['error'] = $this->franchise_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'AWB uploaded successfully');
            redirect('admin/franchise/index', true);
        }

    	if(empty($user_id)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
        	redirect('admin/franchise/index', true);
        }

    	$seller_details = $this->fba_user_lib->getByID($user_id);
    	if(empty($seller_details)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
        	redirect('admin/franchise/index', true);
        }

        $courier_id = false;
        if ($id) {
            $courier = $this->franchise_lib->getByIDs($id, $user_id);
            if(empty($courier)) {
                $this->session->set_flashdata('error', 'Invalid Request!');
                redirect('admin/franchise/index', true);
            }

            $this->data['courier'] = $courier;
            $courier_id = $courier->courier_id;
        }

        if(empty($courier_id)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
            redirect('admin/franchise/index', true);
        }

        $this->load->library('admin/courier_lib');
        $couriers = $this->courier_lib->getByID($courier_id);
        if(empty($couriers)) {
            $this->session->set_flashdata('error', 'Invalid Request!');
            redirect('admin/franchise/index', true);
        }

        $order_type = $couriers->order_type;
        
    	$this->data['user'] = $seller_details;

        $this->data['couriers'] = $couriers;

        $this->data['user_id'] = $user_id;

        $this->data['courier_id'] = $courier_id;
        
        $this->data['order_type'] = $order_type;
       //echo $courier_id;die();
        $awb_Total_Parent_list=$this->franchise_lib->GetAWBTotalParentList($courier_id);
        $this->data['awb_Total_Parent_list'] = $awb_Total_Parent_list;
        
        $awb_used_Parent_list=$this->franchise_lib->GetAWBUsedParentList($courier_id);
        $this->data['awb_used_Parent_list'] = $awb_used_Parent_list;

        $awb_used_child_list=$this->franchise_lib->GetAWBUsedChildList($courier_id);
        $this->data['awb_used_child_list'] = $awb_used_child_list;
        
        $awb_total_child_list=$this->franchise_lib->GetAWBTotalChildList($courier_id);
        $this->data['awb_total_child_list'] = $awb_total_child_list;
        

        if($order_type == 'cargo')
            $this->layout('franchise/new_b2b_awb_upload');
        else
            $this->layout('franchise/new_b2b_awb_upload');
    }


     //  generated cargo awb number manual added BY simran
     function generateByAdminCargoAwb(){
        
      
        $this->load->library('admin/franchise_lib');
        $generated_type =  'cod';
        $courier_id     =   $this->input->post('courier_id');

        if(!$courier_id)
            return false;

        do_action('newcargoawbbatch.create',$courier_id);
        return true;
    
    }

 //-----------------End By Simran---------------------------------

    //  generated awb number manual
    function generateByAdminAwb(){
      
        $this->load->library('admin/franchise_lib');
        $courier_id     =   $this->input->post('courier_id');
        if(!$courier_id)
            return false;

        do_action('newawbbatch.create',$courier_id);
        return true;
    }

    // b2ch generated awb number manual

    function generateByB2chAwb(){
      
        $this->load->library('admin/franchise_lib');
        $courier_id     =   $this->input->post('courier_id');
        if(!$courier_id)
            return false;

        do_action('newawbbatch.create',$courier_id);
        return true;
    }

    function deleteAWB()
{
    $id = $this->input->post('id');       
    $fetch_courierid = $this->franchise_lib->fetch_CourierID($id);
    $courierid =  $fetch_courierid->courier_id;

    $deleted = $this->franchise_lib->deleteCargo_awblist($courierid);

    if ($deleted) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete courier.']);
    }
}

}
?>