<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse extends Admin_controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('admin/warehouse_model');
        $this->load->library('admin/user_lib');
    }

    public function showlist($page = 1)
    {

        $filter = $this->input->get('filter');
      
        $view = 'seller';

        if (!empty($filter['view_by'])) {
            $view  = $filter['view_by'];
        }

        switch ($view) {
            case 'seller':
                return  $this->all($page);
                break;
            case 'warehouse':
                if(empty($filter['seller_id']))
                {
                    $filter['view_by'] = 'warehouse';
                    $this->session->set_flashdata('error', 'please select Seller');
                    redirect('admin/warehouse/all', true);
                    
                }
                else
                {
                    
                    return  $this->list($page);
                }
                break;
            default:
        }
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
            if (!empty($filter['user_type'])) {
                $apply_filters['user_type'] = $filter['user_type'];
            }
            if (!empty($filter['view_by'])) {
                $apply_filters['view_by'] = $filter['view_by'];
            }
            $filter['view_by']='seller';
            if (!empty($filter['pincode'])) {
                $apply_filters['pincode'] = $filter['pincode'];
            }
            if (!empty($filter['city'])) {
                $apply_filters['city'] = $filter['city'];
            }
            
           
            $total_row = $this->warehouse_model->CountUserwiseAllWarehouse($apply_filters);
            $config = array(
                'base_url' => base_url('admin/warehouse/all'),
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
            $this->load->library('admin/user_lib');
            $selleid = '';
            if (!empty($filter['seller_id'])) {
                
                    
                    $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
                  
            }
            $this->data['seller_name'] = $selleid;
            $userlist=array();
            $warehouses = $this->warehouse_model->getUserwiseAllWarehouse($limit,$offset,$apply_filters);
           
            if(!empty($warehouses))
            {
             foreach($warehouses as $value)   
             {
                 $a=array('seller_id'=>$value->user_id);
                 //$no_of_warehouse=$this->warehouse_model->CountWarehouse($a);
                  $userlist[]=
                      array("user_id"=>$value->user_id,
                      "user_fname"=>$value->user_fname,
                        "user_lname"=>$value->user_lname,
                      "email"=>$value->email,
                       //"no_of_warehouse"=>$no_of_warehouse,
                       "no_of_warehouse"=>$value->no_of_warehouse,
                       "company_name"=>$value->company_name,
                       "is_franchise"=>$value->is_franchise,
                       "is_rsc"=>$value->is_rsc

                   );
               

             }
            }
           // pr($userlist,1);

            $this->data['warehouses'] = $userlist;
            $this->layout('warehouse/index');
    }
    function list($page=1)
    { 
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
            $filter = $this->input->get('filter');
          //  pr( $filter,1);
           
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
            if (!empty($filter['user_type'])) {
                $apply_filters['user_type'] = $filter['user_type'];
            }
            if (!empty($filter['view_by'])) {
                $apply_filters['view_by'] = $filter['view_by'];
            }
            if (!empty($filter['pincode'])) {
                $apply_filters['pincode'] = $filter['pincode'];
            }
            if (!empty($filter['city'])) {
                $apply_filters['city'] = $filter['city'];
            }
          // pr($apply_filters,1);
           
            $total_row = $this->warehouse_model->CountWarehouse($apply_filters);
            $config = array(
                'base_url' => base_url('admin/warehouse/list'),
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
             $this->load->library('admin/user_lib');
            $selleid = '';
            if (!empty($filter['seller_id'])) {
                
                    
                    $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
                  
            }
            $this->data['seller_name'] = $selleid;
             $warehouses = $this->warehouse_model->getAllWarehouse($limit, $offset,$apply_filters);
             $this->data['warehouses'] = $warehouses;
             $this->layout('warehouse/list');
    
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
        if (!empty($filter['user_type'])) {
            $apply_filters['user_type'] = $filter['user_type'];
        }
        if (!empty($filter['pincode'])) {
            $apply_filters['pincode'] = $filter['pincode'];
        }
        if (!empty($filter['city'])) {
            $apply_filters['city'] = $filter['city'];
        }
        
        $userwise_warehouse_count = $this->warehouse_model->exportUserwiseAllWarehouseCount(150000000, 0,$apply_filters);
        //  echo $this->db->last_query();
        // die();
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($userwise_warehouse_count);
       
        $filename = 'userwise_warehouse_count' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Seller id",
            "Seller Name",
            "Company Name",
            "Warehouse Count"
           
           );
        fputcsv($file, $header);
      
            while ($userlist = $export->next()) {
              //  $a=array('seller_id'=>$userlist->user_id);
               // $no_of_warehouse=$this->warehouse_model->CountWarehouse($a);
                
            $row = array(
                $userlist->user_id,
                ucwords($userlist->user_fname .' '.$userlist->user_lname),
                ucwords($userlist->company_name),
                $userlist->no_of_warehouse
               
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function exportUserWarehouselist()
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
        if (!empty($filter['user_type'])) {
            $apply_filters['user_type'] = $filter['user_type'];
        }
        if (!empty($filter['pincode'])) {
            $apply_filters['pincode'] = $filter['pincode'];
        }
        if (!empty($filter['city'])) {
            $apply_filters['city'] = $filter['city'];
        }
        
        $warehouses = $this->warehouse_model->getAllWarehouse(150000000, 0,$apply_filters);
        //  echo $this->db->last_query();
        // die();
       // $this->load->library('export_db');

       // $export = new Export_db();
       // $export->query($userwise_warehouse_count);
       
        $filename = 'warehouse_list_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Seller id",
            "Warehouse Name",
            "Contact Person",
            "Phone",
            "Address1",
            "Address2",
            "City",
            "State",
            "Pincode",
            "GSTNO"
           
           );
        fputcsv($file, $header);
      
          //  while ($userlist = $export->next()) {
                foreach($warehouses as $warehouse){
                
            $row = array(
                $warehouse->user_id,
                $warehouse->name,
                $warehouse->contact_name,
                $warehouse->phone,
                $warehouse->address_1,
                $warehouse->address_2,
                $warehouse->city,
                $warehouse->state,
                $warehouse->zip,
                $warehouse->gst_number
                        );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


   
	
	
}
?>