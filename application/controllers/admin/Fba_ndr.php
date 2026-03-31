<?php
 
 defined('BASEPATH') or exit('No direct script access allowed');
 
 class Fba_ndr extends Admin_controller
 {
 
     public function __construct()
     {
         parent::__construct();
         $this->load->library('admin/ndr_lib');
         $this->userHasAccess('cargo_ndr');
     }
 
     function index($page = 1)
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
 
         $apply_filters['start_date'] = strtotime("-7 days midnight");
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
 
         if (!empty($filter['pay_method'])) {
             $apply_filters['pay_method'] = $filter['pay_method'];
         }
 
         if (!empty($filter['courier_id'])) {
             $apply_filters['courier_id'] = $filter['courier_id'];
         }
 
         if (!empty($filter['seller_id'])) {
             $apply_filters['seller_id'] = $filter['seller_id'];
         }
 
         if (!empty($filter['status'])) {
             $apply_filters['status'] = $filter['status'];
         }
 
         if (!empty($filter['attempts'])) {
             $apply_filters['attempts'] = $filter['attempts'];
         }
 
         if (!empty($filter['order_ids'])) {
             $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
         }
 
         if (!empty($filter['awb_no'])) {
             $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
         }
         if (!empty($filter['ndr_type'])) {
             $apply_filters['ndr_type'] = $filter['ndr_type'];
         }
 
         $apply_filters['status'] = 'franchise';
         $apply_filters['logn_role'] = '1';
  
         $total_row = $this->ndr_lib->countByUserID($apply_filters);
         $config = array(
             'base_url' => base_url('admin/fba_ndr/index'),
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
         $ndrs = $this->ndr_lib->getByUserID($limit, $offset, $apply_filters);
         $this->load->library('admin/user_lib');
        // $seller_details = $this->user_lib->getUserList();
        // $this->data['users'] = $seller_details;
         $selleid = '';
         if (!empty($filter['seller_id'])) {
             if ($filter['seller_id'] != '') {
                 $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
                 //$sname = (!empty($selleid[0]->user_fname) ? $selleid[0]->user_fname : '') . ' ' . (!empty($selleid[0]->user_lname) ? $selleid[0]->user_lname : '') . ' (' . (!empty($selleid[0]->company_name) ? $selleid[0]->company_name : '') . ')';
             }
         }
 
         $this->data['seller_name'] = $selleid;
 
         $status_orders = array();
         $status_order_count = $this->ndr_lib->countByUserIDStatusGrouped($apply_filters);
         $this->data['count_by_status'] = $status_order_count;
         $this->data['ndrs'] = $ndrs;
         $this->data['filter'] = $filter;
         $this->layout('fba_ndr/index');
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
             $ndr = $this->ndr_lib->getByID($ndr_id);
             if (!empty($ndr)) {
                 $history = $this->ndr_lib->ndrActionHistory($ndr_id);
                 $this->data['history'] = $history;
                 $this->data['json'] = array('success' => $this->load->view('admin/ndr/ndr_action_history', $this->data, true));
             } else {
                 $this->data['json'] = array('error' => 'Invalid request');
             }
         } else {
             $this->data['json'] = array('error' => strip_tags(validation_errors()));
         }
         $this->layout(false, 'json');
     }
 
 
     function exportCSV()
     {
         $filter = $this->input->get('filter');
         $apply_filters = array();
         $apply_filters['start_date'] = strtotime("-7 days midnight");
         $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
         if (!empty($filter['start_date'])) {
             $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
         } else {
             $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
         }
         if (!empty($filter['pay_method'])) {
             $apply_filters['pay_method'] = $filter['pay_method'];
         }
         if (!empty($filter['courier_id'])) {
             $apply_filters['courier_id'] = $filter['courier_id'];
         }
         if (!empty($filter['seller_id'])) {
             $apply_filters['seller_id'] = $filter['seller_id'];
         }
         if (!empty($filter['status'])) {
             $apply_filters['status'] = $filter['status'];
         }
         if (!empty($filter['order_ids'])) {
             $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
         }
         if (!empty($filter['awb_no'])) {
             $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
         }
         if (!empty($filter['ndr_type'])) {
             $apply_filters['ndr_type'] = $filter['ndr_type'];
         }
         $apply_filters['order_type'] = 'cargo';
         $apply_filters['status'] = 'franchise';        
         $apply_filters['logn_role'] = '1';
 
         $this->data['filter'] = $filter;
         $ndrlist = $this->ndr_lib->getNdrCsvdetails($apply_filters);
         //pr($ndrlist,true);die;
         $this->load->library('export_db');
 
         $export = new Export_db();
 
         $export->query($ndrlist);
 
         $filename = 'Exceptionsheet_' . time() . '.csv';
         header("Content-Description: File Transfer");
         header("Content-Disposition: attachment; filename=$filename");
         header("Content-Type: application/csv; ");
         $file = fopen('php://output', 'w');
         $header = array("NDR Date", "Order Number", "Seller Id", "Seller Name", "Product Name", "Payment", "Payment Type", "Customer Name", "Phone Number", "Alternate Phone", "Address", "City", "State", "Zip Code", "Courier Name", "AWB Number", "Status","NDR Remark Type");
         for ($i = 1; $i <= 5; $i++) {
             $header[] = "Remark {$i} Date";
             $header[] = "Remark {$i} Action";
             $header[] = "Remark {$i} Remarks";
             $header[] = "Remark {$i} Attempts";
             $header[] = "Remark {$i} By";
         }
         fputcsv($file, $header);
         while ($ndr = $export->next()) {
             $row = array(
                 date('Y-m-d', $ndr->created),
                 $ndr->order_number,
                 $ndr->user_id,
                 ucwords($ndr->user_fname . ' ' . $ndr->user_lname),
                 $ndr->products,
                 $ndr->order_amount,
                 $ndr->order_payment_type,
                 $ndr->shipping_fname . ' ' . $ndr->shipping_lname,
                 $ndr->shipping_phone,
                 !empty($ndr->alternate_phone) ? $ndr->alternate_phone : '',
                 $ndr->shipping_address,
                 $ndr->shipping_city,
                 $ndr->shipping_state,
                 $ndr->shipping_zip,
                 $ndr->courier_name,
                 $ndr->awb_number,
                 ucwords($ndr->ship_status . (($ndr->ship_status == 'rto' && !empty($ndr->rto_status)) ? ' ' . $ndr->rto_status : '')),
                 ucwords($ndr->ndr_action_type),
             );
             $remarks = $this->addRemarksToCSV($ndr->remarks);
             if (!empty($remarks))
                 foreach ($remarks as $rmk) {
                     $row[] = ($rmk['created'] != '' && $rmk['created'] > 0) ? date('Y-m-d', (int)$rmk['created']) : '';
                     $row[] = ucwords($rmk['action']);
                     $row[] = $rmk['remarks'];
                     $row[] = $rmk['attempt'];
                     $row[] = $rmk['source'];
                 }
 
             fputcsv($file, $row);
         }
         fclose($file);
         exit;
     }
 
     private function addRemarksToCSV($grouped_remarks = array())
     {
         $remarks = array();
         if (!empty($grouped_remarks)) {
             $all_remarks =   explode("|||", $grouped_remarks);
             if (!empty($all_remarks)) {
                 foreach ($all_remarks as $single_remark) {
                     $single_remark = explode('<->', $single_remark);
                     $remarks[] = array(
                         'created' => (!empty($single_remark[0])) ? $single_remark[0] : '',
                         'action' => (!empty($single_remark[1])) ? $single_remark[1] : '',
                         'remarks' => (!empty($single_remark[2])) ? $single_remark[2] : '',
                         'attempt' => (!empty($single_remark[3])) ? $single_remark[3] : '',
                         'source' => (!empty($single_remark[4])) ? $single_remark[4] : '',
                     );
                 }
                 array_multisort(array_column($remarks, 'created'), SORT_DESC, $remarks);
             }
         }
         return $remarks;
     }
 }