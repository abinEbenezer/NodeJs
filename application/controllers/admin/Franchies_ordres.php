<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchies_ordres extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/orders_lib');
        $this->userHasAccess('franchise_orders_view');
        $this->load->library('user_lib');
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

        $apply_filters['start_date'] = strtotime("today midnight");

        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }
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
        if (!empty($filter['fulfillment'])) {
            $apply_filters['fulfillment'] = $filter['fulfillment'];
        }
       
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['franchise_done'] = 'yes';
        $apply_filters['order_type'] = 'ecom';
        $apply_filters['status'] = 'franchise';
        $apply_filters['is_rsc'] = 'no';
      //  $apply_filters['order_type'] = 'cargo';
        $status_orders = array();
        $status_order_count = $this->orders_lib->countByUserIDStatusGrouped($apply_filters);
        $total=0;
        if (!empty($status_order_count))
        {
            
            foreach ($status_order_count as $status_count) {
                $status_orders[strtolower($status_count->fulfillment_status)] = $status_count->total_count;
            }
            if(empty($filter['fulfillment']))
                    $total=array_sum($status_orders);
                else if(in_array($filter['fulfillment'],['new', 'booked', 'cancelled']))
                    $total=$status_orders[$filter['fulfillment']] ?? 0; 
               
        } 
       //$total_row = $this->orders_lib->countByUserID($apply_filters);
        $total_row=$total;
        $config = array(
            'base_url' => base_url('admin/franchies_ordres/all'),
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
        $orders = $this->orders_lib->fetchByUserID($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');

      $selleid = '';
      if (!empty($filter['seller_id'])) {
          if($filter['seller_id'] != ''){
              
              $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
            //  $sname = (!empty($selleid[0]->user_fname) ? $selleid[0]->user_fname : '') . ' ' . (!empty($selleid[0]->user_lname) ? $selleid[0]->user_lname : '') .' ('. (!empty($selleid[0]->company_name) ? $selleid[0]->company_name : '') . ')';
          }
      }

        $this->data['seller_name'] = $selleid;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;
        $this->layout('franchies_orders/index');
    }

    function view($id = false)
    {
        if (!$id)
            redirect('admin/cargo_orders/all', true);

        $order = $this->orders_lib->getByID($id);
        $userdetails = $this->user_lib->getByID($order->user_id);
       // pr($userdetails,1);

        if (empty($order)) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('admin/cargo_orders/all', true);
        }
        if($userdetails->is_franchise=='no')
        {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('admin/cargo_orders/all', true);
        }
        $warehouse = false;
        //get shipping details
        $this->load->library('admin/shipping_lib');
        $shipping = $this->shipping_lib->getByOrderID($order->id);
        $courier = false;
        if (!empty($shipping)) {
            //get courioer details
            $this->load->library('courier_lib');
            $courier = $this->courier_lib->getByID($shipping->courier_id);
            //get warehouse details
            $this->load->library('warehouse_lib');
            if ($shipping->warehouse_id == '0') {
                $warehouse = $this->warehouse_lib->getUserWarehouse($order->user_id);
            } else {
                $warehouse = $this->warehouse_lib->getByID($shipping->warehouse_id);
            }
        }
        // get shippment history
        $shippinghistory = $this->shipping_lib->getByOrderhistory($order->id);
        //get order products
        $products = $this->orders_lib->getOrderProducts($order->id);
        $this->data['order'] = $order;
        $this->data['warehouse'] = $warehouse;
        $this->data['products'] = $products;
        $this->data['shiphistory'] = $shippinghistory;
        $this->data['shipping'] = $shipping;
        $this->data['courier'] = $courier;
        $this->layout('orders/view');
    }


    function exportCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $apply_filters['start_date'] = strtotime("today midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }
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
        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }
        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }
        if (!empty($filter['fulfillment'])) {
            $apply_filters['fulfillment'] = $filter['fulfillment'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['status'] = 'franchise';
        $apply_filters['is_rsc'] = 'no';

        $apply_filters['order_type'] = 'ecom';
       
        $this->data['filter'] = $filter;
        $orders = $this->orders_lib->fetchByUserID(15000, 0, $apply_filters);
        $filename = 'Order_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Order Id", "Order Date", "Seller Id", "Seller Name", "Product Name", "Payment", "Payment Type", "Customer Name", "Phone Number", "Address", "City", "State", "Zip Code", "Weight(GRAM)", "Status");
        fputcsv($file, $header);
        foreach ($orders as $order) {
            $row = array(
                $order->order_id,
                date('Y-m-d', $order->order_date),
                $order->user_id,
                ucwords($order->user_fname . ' ' . $order->user_lname),
                $order->products,
                $order->order_amount,
                $order->order_payment_type,
                $order->shipping_fname . ' ' . $order->shipping_lname,
                $order->shipping_phone,
                $order->shipping_address,
                $order->shipping_city,
                $order->shipping_state,
                $order->shipping_zip,
                $order->package_weight,
                ($order->fulfillment_status == 'new') ? 'Not Booked' : $order->fulfillment_status,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }
}
