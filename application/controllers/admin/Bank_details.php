<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bank_details extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/bank_details_lib');
        $this->userHasAccess('account_bank_details');
        $this->load->model('User_logs_model');
        ini_set('memory_limit', '512M');
    }

    function all($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 500;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['identifier'])) {
            $apply_filters['identifier'] = $filter['identifier'];
        }

        if (!empty($filter['acc_typr'])) {
            $apply_filters['acc_typr'] = $filter['acc_typr'];
        }

        if (!empty($filter['ifsc_code'])) {
            $apply_filters['ifsc_code'] = $filter['ifsc_code'];
        }

        if (!empty($filter['branch_name'])) {
            $apply_filters['branch_name'] = $filter['branch_name'];
        }

        if (!empty($filter['branch_city'])) {
            $apply_filters['branch_city'] = $filter['branch_city'];
        }

        if (!empty($filter['branch_state'])) {
            $apply_filters['branch_state'] = $filter['branch_state'];
        }
        
        
        $total_row = $this->bank_details_lib->countByUserID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/bank_details/all'),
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
        $this->data['limit']  = $limit;
        $this->data['offset'] = $offset;
        $this->data['filter'] = $filter;
        $bankdetails = $this->bank_details_lib->fetchbankdetails($limit, $offset, $apply_filters);
        $this->data['bankdetails'] = $bankdetails;
        $this->layout('bank_details/index');
    }

    public function  bank_add_form()
    {
        $this->load->library('form_validation');        
        $config = array(
            array(
                'field' => 'identifier',
                'label' => 'Idenitier',
                'rules' => 'required'
            ),
            array(
                'field' => 'acc_type',
                'label' => 'Account Type',
                'rules' => 'required'
            ),
            array(
                'field' => 'bankname',
                'label' => 'Bank Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'ifsccode',
                'label' => 'Bank IFSC Code',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'branch',
                'label' => 'Bank Branch',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_add',
                'label' => 'Bank Address',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_city',
                'label' => 'Bank City',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_district',
                'label' => 'Bank District',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_state',
                'label' => 'Bank State',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $insertaccountdata = array(
                'payment_identifier' => $this->input->post('identifier'),
                'acc_type' => $this->input->post('acc_type'),
                'bank_name' => $this->input->post('bankname'),
                'bank_ifsc' => $this->input->post('ifsccode'),
                'bank_branch' => $this->input->post('branch'),
                'bank_address' => $this->input->post('bank_add'),
                'bank_city' => $this->input->post('bank_city'),
                'bank_district' => $this->input->post('bank_district'),
                'bank_state' => $this->input->post('bank_state'),
            );

            $this->User_logs_model->saveuserLogInDB('','Add New Bank Details-'.implode(",",$insertaccountdata),'admin_error');
        
            $this->bank_details_lib->add_new_bank($insertaccountdata);
            $this->data['json'] = array('success' => 'Bank Details Saved Successfully');
            $this->layout(false, 'json');
            return;
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
    }


    public function bank_edit_form()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'bank_id',
                'label' => 'Bank Id',
                'rules' => 'required'
            ),
            array(
                'field' => 'identifier',
                'label' => 'Idenitier',
                'rules' => 'required'
            ),
            array(
                'field' => 'acc_type',
                'label' => 'Account Type',
                'rules' => 'required'
            ),
            array(
                'field' => 'bankname',
                'label' => 'Bank Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'ifsccode',
                'label' => 'Bank IFSC Code',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'branch',
                'label' => 'Bank Branch',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_add',
                'label' => 'Bank Address',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_city',
                'label' => 'Bank City',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_district',
                'label' => 'Bank District',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bank_state',
                'label' => 'Bank State',
                'rules' => 'trim|required'
            ),
        );
        
        $bank_id=$this->input->post('bank_id');
        $get_BankDetails= $this->bank_details_lib->all_BankDetails_list($bank_id);
        $old_BankDetails = json_encode($get_BankDetails);
        if(!empty($get_BankDetails))
        {
            $lastid = $this->User_logs_model->saveuserLogInDB('',$old_BankDetails,'admin_error');
         
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $editaccountdata = array(
                'bank_id' => $this->input->post('bank_id'),
                'payment_identifier' => $this->input->post('identifier'),
                'acc_type' => $this->input->post('acc_type'),
                'bank_name' => $this->input->post('bankname'),
                'bank_ifsc' => $this->input->post('ifsccode'),
                'bank_branch' => $this->input->post('branch'),
                'bank_address' => $this->input->post('bank_add'),
                'bank_city' => $this->input->post('bank_city'),
                'bank_district' => $this->input->post('bank_district'),
                'bank_state' => $this->input->post('bank_state'),
            );
            $this->User_logs_model->updateLogInDB($lastid,'', 'Update Bank details -'.implode(",",$editaccountdata).')','admin_ecom_error');
          
            $this->bank_details_lib->edit_new_bank($editaccountdata);
            $this->data['json'] = array('success' => 'Bank Details Edit Successfully');
            $this->layout(false, 'json');
            return;
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
    }


    public function bank_data_delete()
    {
      $id=  $this->input->post('id');
      if(!empty($id))
      {
        $this->bank_details_lib->delete($id);
        $this->data['json'] = array('success' => 'Bank Details Deleted Successfully');
            $this->layout(false, 'json');
            return;

      }
      else
      {
        $this->data['json'] = array('success' => 'Something Wrong');
        $this->layout(false, 'json');
        return;

      }
    }

    public function updatestatus()
    {  
        $userids = $this->input->post('ids');
        $stauts = $this->input->post('stauts');
        
        $exploreids = explode(",", $userids);
        $save = array(
            'bank_status' => $stauts,
        );
       
        foreach ($exploreids as $id) {
            $this->bank_details_lib->update($id, $save);
        }
        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }

    function uploadbank()
    {
        if (!$this->bank_details_lib->uploadBanks()) {
            $this->data['error'] = $this->bank_details_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'Banks Uploaded Successfully');
            redirect('admin/bank_details/all', true);
        }
        return $this->load->view('admin/franchise_pincodes/pages/upload', $this->data, true);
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
}
?>