<?php

defined('BASEPATH') or exit('No direct script access allowed');

class My_contract_dashboard extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/my_contract_lib');
        $this->userHasAccess('my_contract_dashboard');
        $this->load->library('admin/fba_user_lib');
    }

    function all($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
            $filter = $this->input->get('filter');
           
            $apply_filters = array();
            
            if (!empty($filter['seller_id'])) {
                $apply_filters['seller_id'] = $filter['seller_id'];
            }
            
            if (!empty($filter['start_date'])) {
                $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
            }
            if (!empty($filter['end_date'])) {
                $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
            }
           
            $total_row = $this->my_contract_lib->countuserlist_contract($apply_filters);
            $config = array(
                'base_url' => base_url('admin/my_contract_dashboard/all'),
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
           
            
            $this->load->library('admin/user_lib');
            $selleid = '';
            if (!empty($filter['seller_id'])) {
                
                    
                    $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
                  
            }
      
             $this->data['seller_name'] = $selleid;
             $this->load->library("pagination");
             $this->pagination->initialize($config);
             $this->data["pagination"] = $this->pagination->create_links();
             $offset = $limit * ($page - 1);
             $this->data['total_records'] = $total_row;
             $this->data['limit'] = $limit;
             $this->data['offset'] = $offset;
             $this->data['filter'] = $filter;
             $contract = $this->my_contract_lib->getuserlist_contract($limit = 50, $offset = 0,$apply_filters);
       
        $this->data['contract'] = $contract;
        $this->layout('mycontract/index');
    }

    function exportCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }
        $mycontractlist = $this->my_contract_lib->exportuserlist_contract(150000000, 0,$apply_filters);
        //  echo $this->db->last_query();
        // die();
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($mycontractlist);
        
       
        //pr($mycontractlist);die;
        $filename = 'mycontract' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Seller id",
            "Seller Name",
            "Company Name",
            "Seller Email",
            "Seller Phone",
            "Franchise",
            "RSC",
            "Created Date",
            "Seller State",
            "Agreement Status",
            "Second Party Status",
            "First Party Status",
            "Final Agreement Status");
        fputcsv($file, $header);
       // foreach ($mycontractlist as $mcl) {
            while ($mcl = $export->next()) {
                if(!empty($mcl->status))
                {
                    $status=($mcl->status) == '1' ? "Confirm" : "Pending";
                    $status_second_party=$mcl->status_second_party? ucwords($mcl->status_second_party):"Pending";
                    $status_first_party=$mcl->status_first_party?ucwords($mcl->status_first_party):"Pending";
                    $signatory_content=($mcl->signatory_content) ? "Completed" : "Pending";
                } 
                else
                {   
                    $status="N/A";
                    $status_second_party="N/A";
                    $status_first_party="N/A";
                    $signatory_content="N/A";    

                }  


            $row = array(
                $mcl->user_id,
                ucwords($mcl->fname .' '.$mcl->lname),
                ucwords($mcl->company_name),
                ucwords($mcl->user_email),
                $mcl->phone,
                ucwords($mcl->is_franchise),
                ucwords($mcl->is_rsc),
                $mcl->created,
                $mcl->state,
                $status,
                $status_first_party,
                $status_second_party,
                $signatory_content

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }






















}