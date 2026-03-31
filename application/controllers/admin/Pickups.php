<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pickups extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/pickups_lib');
      
        $this->userHasAccess('pickups');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'dash', $page_no = 1)
    {
     
        $inner_content = '';
        switch ($page) {

            case 'dash':
                $inner_content = $this->dash($page_no);
                break;
                case 'dash_franchise':
                    $inner_content = $this->dash_franchise($page_no);
                    break;
                case 'dash_rsc':
                        $inner_content = $this->dash_rsc($page_no);
                        break;
            case 'list':
                $inner_content = $this->pickup_list($page_no);
                break;

            default:
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['view_page'] = $page;
        $this->layout('pickups/view');
    }

    function dash_franchise()
    {
      
        if (empty($this->data['user_details']) || !in_array('pickups_franchise_dashboard', $this->data['user_details']->permissions)) {
            redirect(base_url('admin/dash'));
        }
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-6 days midnight");

        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }
        $apply_filters['is_franchise'] = 'yes';
        $apply_filters['is_rsc'] = 'no';
        $order_type='ecom';
        $order_type1='cargo';
         if($order_type=='ecom'){
            $apply_filters['order_types']='ecom';
            $date_wise = $this->pickups_lib->dateWisePendingCount($apply_filters);
            $seller_courier_wise = $this->pickups_lib->sellerCourierPendingCount($apply_filters);
         }  
         if($order_type1=='cargo'){
            $apply_filters['order_types']='cargo';
            $date_wise1 = $this->pickups_lib->dateWisePendingCount($apply_filters);
            $seller_courier_wise1 = $this->pickups_lib->sellerCourierPendingCount($apply_filters);
        }      
        
        //pr($date_wise);die;
       
        $seller_wise = array();
        $courier_wise = array();

        foreach ($seller_courier_wise as $s_c_w) {
            $seller_wise[$s_c_w->user_id][] =  $s_c_w;
            $courier_wise[$s_c_w->courier_id][] =  $s_c_w;
        }
        $seller_wise1 = array();
        $courier_wise1 = array();

        foreach ($seller_courier_wise1 as $s_c_w) {
            $seller_wise1[$s_c_w->user_id][] =  $s_c_w;
            $courier_wise1[$s_c_w->courier_id][] =  $s_c_w;
        }
        $this->data['filter'] = $filter;

        $this->data['date_wise'] = $date_wise;
        $this->data['seller_wise'] = $seller_wise;
        $this->data['courier_wise'] = $courier_wise;
        $this->data['date_wise1'] = $date_wise1;
        $this->data['seller_wise1'] = $seller_wise1;
        $this->data['courier_wise1'] = $courier_wise1;
        $this->data['view_user'] = "dash_franchise";
       

        return $this->load->view('admin/pickups/pages/dash_franchise', $this->data, true);
    }


    function dash()
    {
        if (empty($this->data['user_details']) || !in_array('pickups_ecom_dashboard', $this->data['user_details']->permissions)) {
            redirect(base_url('admin/dash'));
        }

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-6 days midnight");

        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        $apply_filters['is_franchise'] = 'no';
        $apply_filters['is_rsc'] = 'no';
        $apply_filters['order_types']='ecom';
        $date_wise = $this->pickups_lib->dateWisePendingCount($apply_filters);
        //pr($date_wise);die;
        $seller_courier_wise = $this->pickups_lib->sellerCourierPendingCount($apply_filters);

        $seller_wise = array();
        $courier_wise = array();

        foreach ($seller_courier_wise as $s_c_w) {
            $seller_wise[$s_c_w->user_id][] =  $s_c_w;
            $courier_wise[$s_c_w->courier_id][] =  $s_c_w;
        }

        $this->data['filter'] = $filter;

        $this->data['date_wise'] = $date_wise;
        $this->data['seller_wise'] = $seller_wise;
        $this->data['courier_wise'] = $courier_wise;
        $this->data['view_user'] = "dash";
        return $this->load->view('admin/pickups/pages/dash', $this->data, true);
    }

    function dash_rsc()
    {
        if (empty($this->data['user_details']) || !in_array('pickups_rsc_dashboard', $this->data['user_details']->permissions)) {
            redirect(base_url('admin/dash'));
        }
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-6 days midnight");

        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }

        if (!empty($filter['end_date'])) {
            $apply_filters['end_date']  = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }
        $apply_filters['is_franchise'] = 'yes';
        $apply_filters['is_rsc'] = 'yes';
        $order_type='ecom';
        $order_type1='cargo';
         if($order_type=='ecom'){
            $apply_filters['order_types']='ecom';
            $date_wise = $this->pickups_lib->dateWisePendingCount($apply_filters);
            $seller_courier_wise = $this->pickups_lib->sellerCourierPendingCount($apply_filters);
         }  
         if($order_type1=='cargo'){
            $apply_filters['order_types']='cargo';
            $date_wise1 = $this->pickups_lib->dateWisePendingCount($apply_filters);
            $seller_courier_wise1 = $this->pickups_lib->sellerCourierPendingCount($apply_filters);
        }  
          $seller_wise = array();
        $courier_wise = array();

        foreach ($seller_courier_wise as $s_c_w) {
            $seller_wise[$s_c_w->user_id][] =  $s_c_w;
            $courier_wise[$s_c_w->courier_id][] =  $s_c_w;
        }
        $seller_wise1 = array();
        $courier_wise1 = array();

        foreach ($seller_courier_wise1 as $s_c_w) {
            $seller_wise1[$s_c_w->user_id][] =  $s_c_w;
            $courier_wise1[$s_c_w->courier_id][] =  $s_c_w;
        }
        $this->data['filter'] = $filter;

        $this->data['date_wise'] = $date_wise;
        $this->data['seller_wise'] = $seller_wise;
        $this->data['courier_wise'] = $courier_wise;
        $this->data['date_wise1'] = $date_wise1;
        $this->data['seller_wise1'] = $seller_wise1;
        $this->data['courier_wise1'] = $courier_wise1;
        $this->data['view_user'] = "dash_rsc";
        return $this->load->view('admin/pickups/pages/dash_franchise', $this->data, true);
    }


    function pickup_list($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();
        $this->data['couriers'] = $couriers;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['pickup_number'])) {
            $apply_filters['pickup_number'] = array_map('trim', explode(',', $filter['pickup_number']));
        }

        if (!empty($filter['awb_number'])) {
            $apply_filters['awb_number'] = array_map('trim', explode(',', $filter['awb_number']));
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }
        if (!empty($filter['pickup_done'])) {
            $apply_filters['pickup_done'] = $filter['pickup_done'];
        }
        if (!empty($filter['company_emails'])) {
            $apply_filters['company_emails'] = $filter['company_emails'];
        }
        if (!empty($filter['company_phone'])) {
            $apply_filters['company_phone'] = $filter['company_phone'];
        }
        if (!empty($filter['warehouse_phone'])) {
            $apply_filters['warehouse_phone'] = $filter['warehouse_phone'];
        }

        if (!empty($filter['users'])) {
            $apply_filters['users'] = $filter['users'];
        }

        
        $total_row = $this->pickups_lib->countUserPickups($apply_filters);
        $config = array(
            'base_url' => base_url('admin/pickups/v/list'),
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
        $manifests = $this->pickups_lib->getUserPickups($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
      $selleid = '';
      if (!empty($filter['seller_id'])) {
          if ($filter['seller_id'] != '') {
              $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
          }
      }

      $this->data['seller_name'] = $selleid;

        $this->data['pickups'] = $manifests;
        $this->data['filter'] = $filter;
        return $this->load->view('admin/pickups/pages/list', $this->data, true);
    }


    function exportCSV()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['pickup_number'])) {
            $apply_filters['pickup_number'] = array_map('trim', explode(',', $filter['pickup_number']));
        }
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }
        if (!empty($filter['pickup_done'])) {
            $apply_filters['pickup_done'] = $filter['pickup_done'];
        }
        if (!empty($filter['users'])) {
            $apply_filters['users'] = $filter['users'];
        }



        $this->data['filter'] = $filter;
        $pickuplist = $this->pickups_lib->getUserPickups(10000, 0, $apply_filters);
        //pr($pickuplist);die;
        $filename = 'Pickupssheet_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Courier Name", "Pickup Date", "Pickup Id", "Seller Id", "Seller Name", "Company Name", "Company Email", "Company Phone", "Warehouse Name", "Contact Name", "Contact Number", "Seller Address", "City", "State", "Pincode", "Status", "AWB Number");
        fputcsv($file, $header);
        foreach ($pickuplist as $pickup) {
            $row = array(
                ucwords($pickup->courier_name),
                date('M d, Y H:i', $pickup->created),
                $pickup->pickup_number,
                $pickup->user_id,
                ucwords($pickup->user_fname . ' ' . $pickup->user_lname),
                ucwords($pickup->user_company),
                ucwords($pickup->company_emails),
                ucwords($pickup->company_phone),
                ucwords($pickup->warehosuename),
                ucwords($pickup->contact_name),
                $pickup->warehouse_phone,
                ucwords($pickup->address_1 . ' ' . $pickup->address_2),
                $pickup->city,
                $pickup->state,
                $pickup->zip,
                ($pickup->pickup_done == '1') ? 'Yes' : 'No',
                $pickup->awb_number,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }
}
