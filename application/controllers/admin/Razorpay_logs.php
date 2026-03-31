<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Razorpay_logs extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/bank_details_lib');
        $this->userHasAccess('razorpay_details');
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

        $apply_filters['start_date'] = strtotime("today midnight");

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

        if (!empty($filter['payment_id'])) {
            $apply_filters['payment_id'] = array_map('trim', explode(',', $filter['payment_id']));

            // $apply_filters['payment_id'] = $filter['payment_id'];
        }

        if (!empty($filter['razorpay_payment_id'])) {
            $apply_filters['razorpay_payment_id'] = $filter['razorpay_payment_id'];
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        // pr( $apply_filters,1);
        $total_row = $this->bank_details_lib->countByRazorpayLogsID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/razorpay_logs/all'),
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
        $razorpay_logs = $this->bank_details_lib->fetchRazorpayLogs($limit, $offset, $apply_filters);
        $this->data['razorpay_logs'] = $razorpay_logs;

        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {
                $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
            }
        }
      

        $this->data['seller_name'] = $selleid;

        $this->layout('razorpay_logs/index');
    }

    public function detailByRazorpayLog()
    {
        $data = array();
		$id = $this->input->get('log_details_data');
        $response  = $this->bank_details_lib->getRazorpayLogDetails($id);
        if(!empty($response))
        {
            
            $data = array('payment_id'   => $response->gateway_payment_id,
                          'data_details' => $response->gateway_data,				              						  
            );
            $this->data['json'] = array('success' => 'Log Details View Successfully.', 'data_get' => $data);
            echo json_encode($this->data['json']);                		
        }
        else
        {
            $data = array('message' => $this->form_validation->error_array());
            echo json_encode($data);die;
        }

    }
   
    function exportCSV()
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 500;
        else
            $limit = $per_page;


        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("today midnight");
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

        if (!empty($filter['payment_id'])) {
            // $apply_filters['payment_id'] = $filter['payment_id'];
            $apply_filters['payment_id'] = array_map('trim', explode(',', $filter['payment_id']));
        }

        if (!empty($filter['razorpay_payment_id'])) {
            $apply_filters['razorpay_payment_id'] = $filter['razorpay_payment_id'];
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
       
        // pr( $apply_filters,1);
        $this->data['filter'] = $filter;
        $orders = $this->bank_details_lib->fetchRazorpayLogs(15000, 0, $apply_filters);
       
        $filename = 'Razorpay' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Id", "Seller Id", "Seller Name",  "Payment Id", "Razorpay Payment Id", "Json Data", "Created");
        fputcsv($file, $header);
        foreach ($orders as $order) {
            $row = array(
                $order->id,
                $order->user_id,
                ucwords($order->fname . ' ' . $order->lname),
                $order->payment_id,
                $order->gateway_payment_id,
                $order->gateway_data,
                date('Y-m-d', $order->created_at),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


}
?>