<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Shipping extends User_controller
{

    public function __construct()
    {
        // ini_set('display_errors', 1);
        parent::__construct();
        $this->load->library('shipping_lib');
        $this->userHasAccess('shipments');
    }

    function cargo($page = 1)
    {
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);
        if ($user->is_franchise != 'yes' && $user->login_role == '0')
            redirect('dash', true);

        $order_type = 'cargo';
        self::all($page, $order_type);
    }

    function all($page = 1, $order_type = 'ecom')
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showinguserscourier($this->user->account_id);
        $cou_list = [];
        foreach ($couriers as $key => $courier) {
            $cou_list[$courier->id] =$courier;
        }
        $this->data['cou_list'] = $cou_list;
        
        $order_type = ($order_type && in_array($order_type, array('cargo'))) ? $order_type : 'ecom';
        $apply_filters['order_type'] = $order_type;

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);

        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        if (!empty($filter['ship_status'])) {
            $apply_filters['ship_status'] = $filter['ship_status'];
        }

        if (!empty($filter['rto_status'])) {
            $apply_filters['rto_status'] = $filter['rto_status'];
        }

        if (!empty($filter['ship_status_in']) && is_array($filter['ship_status_in'])) {
            $apply_filters['ship_status_in'] = $filter['ship_status_in'];
        }

        if (!empty($filter['stuck']) && $filter['stuck'] = 'yes')
        {
            $apply_filters['stuck'] = $filter['stuck'];
        }

        if (!empty($filter['awb_no']))
        {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['warehouse_id']))
        {
            $apply_filters['warehouse_id'] = $filter['warehouse_id'];
        }

        if (!empty($filter['product_name']))
        {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['channel_id']))
        {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        $status_orders = array();
        $status_order_count = $this->shipping_lib->countByUserIDStatusGrouped($this->user->account_id, $apply_filters);
        $total_row = 0; 
        if (!empty($status_order_count))
        {
            foreach ($status_order_count as $status_count)
            {
                $status_orders[strtolower($status_count->ship_status)] = $status_count->total_count;
            }
            if(empty($filter['ship_status']) || $filter['ship_status'] =='rto')
            {
                $total_row = array_sum($status_orders);
                if ((!empty($filter['open_shipments']) && $filter['open_shipments'] = 'yes') || (!empty($filter['ship_status']) && $filter['ship_status'] =='rto'))
                    $total_row = $this->shipping_lib->countByUserID($this->user->account_id, $apply_filters);
            }
            else if(in_array($filter['ship_status'], ['in transit', 'pending pickup', 'booked', 'out for delivery', 'delivered', 'lost', 'damaged', 'new', 'cancelled']))
            {
                $total_row = $status_orders[strtolower($filter['ship_status'])] ?? 0;
            }
        }
        $baseurl = ($order_type && in_array($order_type, array('cargo'))) ? base_url('shipping/cargo') : base_url('shipping/all');
        $config = array(
            'base_url' => $baseurl,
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

        $orders = $this->shipping_lib->getByUserID($this->user->account_id, $limit, $offset, $apply_filters);
        

        $this->load->library('warehouse_lib');
        $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);

        $this->load->library('channels_lib');
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id);
        $this->data['channels'] = $channels;       
       
        $this->data['warehouses'] = $warehouses;
        $this->data['filter'] = $filter;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;
        $this->data['order_type'] = $order_type;
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);
        $this->data['is_franchise'] = ($user->is_franchise == 'yes') ? 1 : 0;

        $layout = (in_array($order_type, array('cargo'))) ? 'shipping/cargo' : 'shipping/index';

        $this->layout($layout);
    }

    function exportCSV()
    {

        ini_set('memory_limit', '1024M');
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
        if (!empty($filter['order_type']))
        {
            $apply_filters['order_type'] = $filter['order_type'];
        }
        else
        {
            $apply_filters['order_type'] = 'ecom';
        }

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        if (!empty($filter['ship_status'])) {
            $apply_filters['ship_status'] = $filter['ship_status'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['rto_status'])) {
            $apply_filters['rto_status'] = $filter['rto_status'];
        }

        if (!empty($filter['ship_status_in']) && is_array($filter['ship_status_in'])) {
            $apply_filters['ship_status_in'] = $filter['ship_status_in'];
        }

        if (!empty($filter['ship_status_not_in']) && is_array($filter['ship_status_not_in'])) {
            $apply_filters['ship_status_not_in'] = $filter['ship_status_not_in'];
        }

        if (!empty($filter['state_in'])) {
            $apply_filters['state_in'] = explode(',', $filter['state_in']);
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['warehouse_id'])) {
            $apply_filters['warehouse_id'] = $filter['warehouse_id'];
        }

        if (!empty($filter['stuck']) && $filter['stuck'] = 'yes') {
            $apply_filters['stuck'] = $filter['stuck'];
        }

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showinguserscourier($this->user->account_id);
        $cou_list = [];
        foreach ($couriers as $key => $courier) {
            $cou_list[$courier->id] =$courier;
            # code...
        }
        
        $this->data['filter'] = $filter;
       
        $query = $this->shipping_lib->exportByUserID($this->user->account_id, 150000000, 0, $apply_filters);

        $this->load->library('export_db');
        $export = new Export_db('slave');
        $export->query($query);

        $filename = 'Shipments_' . time() . '.csv';

        $header = array(
            "ID", "Shipment ID", "Order Id", "Order Date", "Shipment Date", "COD Collectable Amount",
            "Payment", "Payment Mode", "Courier", "AWB Number", "Fullfillment Status",
            "POD Link", "RTO AWB","Customer Name", "Phone Number", "Address", "Address 2",
            "City", "State", "Country", "Zip Code","Warehouse Name", "Warehouse City", 
            "Warehouse State", "Warehouse Pincode", "Zone","Tracking Status", "Status Update Date",
            "Delivery Date", "Remittance Paid", "Remittance ID", "Remittance Date","Shipping Charges",
            "Discount","Total OFD Attempts", "First OFD Date", "Last OFD Date", "Latest NDR Reason",
            "Promise Delivery Date","SKU(1)", "Product(1)", "Quantity(1)",
            "Price(1)", "SKU(2)", "Product(2)", "Quantity(2)", "Price(2)", "SKU(3)", "Product(3)",
            "Quantity(3)", "Price(3)", "SKU(4)", "Product(4)", "Quantity(4)", "Price(4)", "SKU(5)", "Product(5)",
            "Quantity(5)", "Price(5)", "SKU(6)", "Product(6)","Quantity(6)", "Price(6)","SKU(7)", "Product(7)","Quantity(7)", "Price(7)","SKU(8)", "Product(8)","Quantity(8)", "Price(8)"
            );

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');

        fputcsv($file, $header);

        while ($order = $export->next()) {
            if($order->pdd !=0){
                $pdd= date('d-m-Y', $order->pdd);
            }else{
                $pdd='';
            }

            $collectibleAmount = 0;
            if(strtolower($order->order_payment_type) == 'cod'){
                if($order->collectable_amount > 0){
                   $collectibleAmount = $order->collectable_amount;
                }else{
                    $collectibleAmount = $order->order_amount;
                }
            }

            $row = array(
                $order->id,
                $order->shipment_id,
                $order->order_id,
                date('Y-m-d', $order->order_date),
                date('Y-m-d', $order->shipping_created),
                $collectibleAmount,
                $order->order_amount,
                $order->order_payment_type,
                $cou_list[$order->courier_id]->display_name ?? '',
                $order->awb_number,
                $order->fulfillment_error,
                $order->pod_link,
                $order->rto_awb,
                $order->shipping_fname . ' ' . $order->shipping_lname,
                $order->shipping_phone,
                $order->shipping_address,
                $order->shipping_address_2,
                $order->shipping_city,
                $order->shipping_state,
                $order->shipping_country,
                $order->shipping_zip,
                $order->warehouse_name,
                $order->warehouse_city,
                $order->warehouse_state,
                $order->warehouse_pincode,
                $order->shipping_zone,

                ($order->ship_status == 'new') ? 'Processing' : (($order->ship_status == 'rto') ? 'RTO' . (!empty($order->rto_status) ? ucwords(' ' . $order->rto_status) : '') : ucwords($order->ship_status)),
                ($order->status_updated_at > 0) ? date('Y-m-d', $order->status_updated_at) : '',
                (!empty($order->delivered_time)) ? date('Y-m-d', $order->delivered_time) : '',
                ($order->remittance_id > 0) ? 'Yes' : 'No',
                ($order->remittance_id > 0) ? $order->remittance_id : '',
                (!empty($order->remittance_date)) ? date('Y-m-d', $order->remittance_date) : '',
                $order->shipping_charges,
                $order->discount,
                $order->total_ofd_attempts,
                ($order->first_delivery_attempt_date > 0) ? date('Y-m-d', $order->first_delivery_attempt_date) : '',
                ($order->last_attempt_date > 0) ? date('Y-m-d', $order->last_attempt_date) : '',
                $order->last_ndr_reason,
                // $edd,
                $pdd,
            );

            // for ($i = 0; $i <= 2; $i++) {
            //     $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->sku : '';
            //     $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->name : '';
            //     $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->qty : '';
            //     $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->price : '';
            // }
            $this->load->library('orders_lib');
            $products = $this->orders_lib->getOrderProducts($order->id);
            if (!empty($products)) {
                foreach ($products as $prod) {
                    $row[] = !empty($prod->product_sku) ? $prod->product_sku : '';
                    $row[] = !empty($prod->product_name) ? $prod->product_name : '';
                    $row[] = !empty($prod->product_qty) ? $prod->product_qty : '';
                    $row[] = !empty($prod->product_price) ? $prod->product_price : '';
                }
            }
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function bulk_pickup()
    {
        $this->load->model('User_logs_model');
        $shipping_ids = $this->input->post('shipping_ids');
        if (empty($shipping_ids))
        {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        }
        else
        {
            //pickup request by shipment ids
            if (!$this->shipping_lib->schedulePickup($this->user->account_id, $shipping_ids))
            {
                $this->user_logs_model->saveLogInDB('Unable to generate pickup pincode'.$shipping_ids,'Request Data('.$this->user->account_id.')','','franchise_error');
                $this->data['json'] = array('error' => $this->shipping_lib->get_error()); 
                $this->data['json'];die;         
            }
            else
                $this->data['json'] = array('success' => 'done');
        }
        $this->layout(false, 'json');
    }

    function bulk_cancel()
    {
        $shipping_ids = $this->input->post('shipping_ids');
       // $errorarr=array();
      //  $return=array();
        if (empty($shipping_ids)) {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        } else {
            foreach ($shipping_ids as $ship_id) {
                $this->shipping_lib->cancelShipment($ship_id, $this->user->account_id);
                $shipment = $this->shipping_lib->getByID($ship_id);
                $order_type=$shipment->order_type;
                // if(!empty($shipment->message) && $shipment->order_type == 'cargo')
                // {
                // $errorarr['msg']=$shipment->message;
                // $errorarr['status']="Not Cancelled";
                // $errorarr['awb_no']=$shipment->awb_number;
                // $return[]=$errorarr;
                // }
              }
            // if(count($return)>0)
            // {
            //     $this->data['json'] = array('res'=>$return);     
            // }
            // else
            // {
                $this->data['json'] = array('success' => 'done','order_type'=>$order_type);    
            //}
            
                     
        }
        $this->layout(false, 'json');
    }

    function generate_label()
    {
        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('user_lib');
        // child label changes
        $user_data = json_decode(json_encode($this->user), true);
        if(array_key_exists('is_child', $user_data)) {
            $customer_uid = $user_data['is_child'];
            $u_id = $user_data['user_id'];
            $this->load->library('Customer_lib');
            $user = $this->customer_lib->getByID($customer_uid);
            if(empty($user->label_format))
              $user = $this->user_lib->getByID($u_id);

        }else{
            $user_id = $user_data['user_id'];
            $user = $this->user_lib->getByID($user_id);
        }
        if (!empty($shipping_ids)) {
            $pdf = $this->shipping_lib->generateLabel($shipping_ids, $user->label_format);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }


    function invoice_generate_label()
    {
        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('user_lib');
        //$user = $this->user_lib->getByID($this->user->user_id);

        $user_data = json_decode(json_encode($this->user), true);
        if(array_key_exists('is_child', $user_data)) {
            $customer_uid = $user_data['is_child'];
            $u_id = $user_data['user_id'];
            $this->load->library('Customer_lib');
            $user = $this->customer_lib->getByID($customer_uid);
            if(empty($user->label_format))
              $user = $this->user_lib->getByID($u_id);

        }else{
            $user_id = $user_data['user_id'];
            $user = $this->user_lib->getByID($user_id);
        }

        if (!empty($shipping_ids)) {
            $pdf = $this->shipping_lib->generateLabelinvoice($shipping_ids, $user->label_format, $this->user->user_id);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }

    function cargo_invoice_generate_label()
    {
        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('user_lib');
        //$user = $this->user_lib->getByID($this->user->user_id);

        $user_data = json_decode(json_encode($this->user), true);
        if(array_key_exists('is_child', $user_data)) {
            $customer_uid = $user_data['is_child'];
            $u_id = $user_data['user_id'];
            $this->load->library('Customer_lib');
            $user = $this->customer_lib->getByID($customer_uid);
            if(empty($user->label_format))
              $user = $this->user_lib->getByID($u_id);

        }else{
            $user_id = $user_data['user_id'];
            $user = $this->user_lib->getByID($user_id);
        }

        if (!empty($shipping_ids)) {
            $pdf = $this->shipping_lib->cargo_generateLabelinvoice($shipping_ids, $user->label_format, $this->user->user_id);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }

    function cargo_generate_label()
    {
        $shipping_ids = $this->input->post('shipping_ids');
        $this->load->library('user_lib');
        //$user = $this->user_lib->getByID($this->user->user_id);

        $user_data = json_decode(json_encode($this->user), true);
        if(array_key_exists('is_child', $user_data)) {
            $customer_uid = $user_data['is_child'];
            $u_id = $user_data['user_id'];
            $this->load->library('Customer_lib');
            $user = $this->customer_lib->getByID($customer_uid);
            if(empty($user->label_format))
              $user = $this->user_lib->getByID($u_id);

        }else{
            $user_id = $user_data['user_id'];
            $user = $this->user_lib->getByID($user_id);
        }

        if (!empty($shipping_ids)) {
            $pdf = $this->shipping_lib->generateLabelCargo($shipping_ids, $user->label_format);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }

    function cargo_generate_lr()
    {
        $shipping_ids = $this->input->post('shipping_ids');

        $this->load->library('user_lib');
        //$user = $this->user_lib->getByID($this->user->user_id);

        $this->load->library('warehousedrop_lib');
         $hub_details = $this->warehousedrop_lib->getUserhub($this->user->user_id);      
         if(!empty($hub_details)){
             $hubid=explode(',',$hub_details->hub_id);
             $hubdetail = $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
             }

        $user_data = json_decode(json_encode($this->user), true);
        if(array_key_exists('is_child', $user_data)) {
            $customer_uid = $user_data['is_child'];
            $u_id = $user_data['user_id'];
            $this->load->library('Customer_lib');
            $user = $this->customer_lib->getByID($customer_uid);
            if(empty($user->label_format))
              $user = $this->user_lib->getByID($u_id);

        }else{
            $user_id = $user_data['user_id'];
            $user = $this->user_lib->getByID($user_id);
        }
        $login_role = $this->user->login_role;
        
        if (!empty($shipping_ids)) {
            $pdf = $this->shipping_lib->generateLrCargo($shipping_ids, $user->label_format,$this->user->user_id,$login_role,$hubdetail);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }

    function escalate()
    {
        $this->load->library('escalation_lib');

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipment_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'issue',
                'label' => 'Issue Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|min_length[3]|max_length[500]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $shipment_ids = $this->input->post('shipment_id');
            $remarks = $this->input->post('remarks');
            $issue = $this->input->post('issue');

            $shipment_ids = explode(',', $shipment_ids);
            foreach ($shipment_ids as $shipment_id) {
                //submit shipment escalation
                $update = array(
                    'type' => 'shipment',
                    'sub_type' => $issue,
                    'ref_id' => $shipment_id,
                    'remarks' => $remarks,
                    'action_by' => 'seller'
                );
                if ($this->escalation_lib->create_escalation($this->user->account_id, $update)) {
                    $this->data['json'] = array('success' => 'done');
                } else {
                    $this->data['json'] = array('error' => $this->escalation_lib->get_error());
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function updateCharges()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'gs_order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'gs_shipping_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'gs_order_amount',
                'label' => 'Order Amount',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'gs_shipping_charges',
                'label' => 'Updated Fees',
                'rules' => 'trim|required|numeric|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'gs_parent_awb_number',
                'label' => 'AWB No',
                'rules' => 'trim|required|min_length[1]|max_length[20]'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $error = false;

            $shipment_id = $this->input->post('gs_shipping_id');
            $awb_number = $this->input->post('gs_parent_awb_number');
            $updated_charges = $this->input->post('gs_shipping_charges');

            $shipment = $this->shipping_lib->getByID($shipment_id);
            if (!empty($shipment)) {
                if (!empty($shipment->updated_charges)) {
                    $updated_charges = $shipment->updated_charges;
                } else {
                    $courier_type = !empty($shipment->courier_mode) ? $shipment->courier_mode : 'surface';

                    $this->load->config('pricing');
                    $mrp_markup = $this->config->item('mrp_markup');

                    $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                    $flat_percentage = ($shipment->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                    $min_charges = $shipment->total_fees;
                    $max_charges = ($shipment->total_fees) ? round(($shipment->total_fees * $flat_percentage) / 100, 2) : $shipment->total_fees;

                    if (($min_charges > $updated_charges) || ($max_charges < $updated_charges)) {
                        $error = true;
                        $this->data['json'] = array('error' => "Please enter charges between $min_charges and $max_charges");
                    } else {
                        $update = array(
                            'updated_charges' => $updated_charges
                        );

                        $this->shipping_lib->updateByParentAWBNo($awb_number, $update);
                    }
                }

                if (!$error) {
                    $this->load->library('cargo_shipping_lib');
                    /*$pdf = $this->cargo_shipping_lib->generateSlip($shipment_id);
                    $this->data['json'] = array('success' => $pdf);*/

                    $this->load->library('user_lib');
                    $user = $this->user_lib->getByID($this->user->account_id);
                    $inovice_type = 'b2c';
                    if (!empty($shipment_id)) {
                        $pdf = $this->cargo_shipping_lib->autoInvoice([$shipment_id], $user->label_format,$inovice_type);
                        $this->data['json'] = array('success' => $pdf);
                    } else {
                        $this->data['json'] = array('error' => 'Please select Shipments first');
                    }
                }
            } else {
                $this->data['json'] = array('error' => 'Please select valid shipment');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }

        $this->layout(false, 'json');
    }

    function updateChargesFranchisee()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'gs_shipping_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'gs_shipping_charges',
                'label' => 'Updated Fees',
                'rules' => 'trim|required|numeric|min_length[1]|max_length[10]'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $error = false;

            $shipment_id = $this->input->post('gs_shipping_id');

            $updated_charges = $this->input->post('gs_shipping_charges');

            $shipment = $this->shipping_lib->getByID($shipment_id);

            $courier_type = !empty($shipment->courier_mode) ? $shipment->courier_mode : 'surface';
            if (empty($shipment->updated_charges)) {
                $this->load->config('pricing');
                $mrp_markup = $this->config->item('mrp_markup');

                $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                $flat_percentage = ($shipment->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                $min_charges = $shipment->total_fees;
                $max_charges = ($shipment->total_fees) ? round(($shipment->total_fees * $flat_percentage) / 100, 2) : $shipment->total_fees;

                if (($min_charges > $updated_charges) || ($max_charges < $updated_charges)) {
                    $error = true;
                    $this->data['json'] = array('error' => "Please enter charges between $min_charges and $max_charges");
                } else {
                    $update = array(
                        'updated_charges' => $updated_charges
                    );

                    $this->shipping_lib->update($shipment_id, $update);
                }
            }

            if (!$error) {
                $this->load->library('user_lib');
                $user = $this->user_lib->getByID($this->user->account_id);
                $inovice_type = 'b2c';
                if (!empty($shipment_id)) {
                    $pdf = $this->shipping_lib->autoInvoice([$shipment_id], $user->label_format,$this->user->account_id,$inovice_type);
                    $this->data['json'] = array('success' => $pdf);
                } else {
                    $this->data['json'] = array('error' => 'Please select Shipments first');
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }

        $this->layout(false, 'json');
    }


    function action_history()
    {
        $ndr_id = $this->input->get('ndr_id');
        if (!empty($ndr_id)) {

            $history = $this->shipping_lib->order_mps_shipping($ndr_id);

            if ($history != '') {

                $this->data['json'] = array('success' => 'Employee updated successfully.', 'status' => 'data_success', 'data_get' => $history);
                echo json_encode($this->data['json']);
            }
        }
        else {
            $this->data['json'] = array('error' => 'Invalid request');
        }
    }

    ///////// b2ch order listing /////////////////
    function b2ch($page = 1, $order_type = 'ecom')
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        //load courier lsit
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();

        $this->data['couriers'] = $couriers;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $order_type = ($order_type && in_array($order_type, array('cargo'))) ? $order_type : 'ecom';
        $apply_filters['order_type'] = $order_type;

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);

        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        if (!empty($filter['ship_status'])) {
            $apply_filters['ship_status'] = $filter['ship_status'];
        }

        if (!empty($filter['rto_status'])) {
            $apply_filters['rto_status'] = $filter['rto_status'];
        }

        if (!empty($filter['ship_status_in']) && is_array($filter['ship_status_in'])) {
            $apply_filters['ship_status_in'] = $filter['ship_status_in'];
        }

        if (!empty($filter['stuck']) && $filter['stuck'] = 'yes') {
            $apply_filters['stuck'] = $filter['stuck'];
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['warehouse_id'])) {
            $apply_filters['warehouse_id'] = $filter['warehouse_id'];
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        $total_row = $this->shipping_lib->b2chBountByUserID($this->user->account_id, $apply_filters);
        // pr($total_row, 1);
        $config = array(
            'base_url' => base_url('shipping/all'),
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

        $orders = $this->shipping_lib->getB2chByUserID($this->user->account_id, $limit, $offset, $apply_filters);
        $status_orders = array();
        $status_order_count = $this->shipping_lib->countB2chByUserIDStatusGrouped($this->user->account_id, $apply_filters);
      
        if (!empty($status_order_count))
            foreach ($status_order_count as $status_count) {
                $status_orders[strtolower($status_count->ship_status)] = $status_count->total_count;
            }

        $status_awb = array();
        // if (!empty($orders))
        // foreach ($orders as  $key => $order) {

        //      $orders[$key]->orderStatusByGroupID = $this->shipping_lib->getParentIdByAwbStatus($order->parent_awb_number);
        //     // array_push($orders,  $status_awb['test']);

        // }

     //   pr($orders,1);
        //    pr($status_orders);die;
        $this->load->library('warehouse_lib');
        $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);

        $this->load->library('channels_lib');
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id);
        $this->data['channels'] = $channels;       
       
        $this->data['warehouses'] = $warehouses;
        $this->data['filter'] = $filter;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;

        $this->data['order_type'] = $order_type;

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);
        $this->data['is_franchise'] = ($user->is_franchise == 'yes') ? 1 : 0;

        $this->layout('shipping/b2ch-index');
       
    }

    
    function b2chexportCSV()
    {
        ini_set('memory_limit', '512M');

        $filter = $this->input->get('filter');
        $apply_filters = array();


        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['order_type']))
        {
            $apply_filters['order_type'] = $filter['order_type'];
        }
        else
        {
            $apply_filters['order_type'] = 'ecom';
        }

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        if (!empty($filter['ship_status'])) {
            $apply_filters['ship_status'] = $filter['ship_status'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['rto_status'])) {
            $apply_filters['rto_status'] = $filter['rto_status'];
        }

        if (!empty($filter['ship_status_in']) && is_array($filter['ship_status_in'])) {
            $apply_filters['ship_status_in'] = $filter['ship_status_in'];
        }

        if (!empty($filter['ship_status_not_in']) && is_array($filter['ship_status_not_in'])) {
            $apply_filters['ship_status_not_in'] = $filter['ship_status_not_in'];
        }

        if (!empty($filter['state_in'])) {
            $apply_filters['state_in'] = explode(',', $filter['state_in']);
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['warehouse_id'])) {
            $apply_filters['warehouse_id'] = $filter['warehouse_id'];
        }

        if (!empty($filter['stuck']) && $filter['stuck'] = 'yes') {
            $apply_filters['stuck'] = $filter['stuck'];
        }

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }


        $this->data['filter'] = $filter;
        $orders = $this->shipping_lib->b2chExportByUserID($this->user->account_id, 0, $apply_filters);

        $all_orders = array();
        foreach ($orders as $order) {
            if (!array_key_exists($order->shipment_id, $all_orders)) {
                $all_orders[$order->shipment_id] = $order;
            }
            $all_orders[$order->shipment_id]->products[] = (object) array(
                'name' => $order->product_name,
                'qty' => $order->product_qty,
                'price' => $order->product_price,
                'sku' => $order->product_sku,
            );
        }

        $filename = 'Shipments_' . time() . '.csv';

        $header = array(
            "ID", "Shipment ID", "Order Id", "Order Date", "Shipment Date", "COD Collectable Amount",
            "Payment", "Payment Mode", "Courier", "AWB Number", "Fullfillment Status",
             "RTO AWB","Customer Name", "Phone Number", "Address", "Address 2",
            "City", "State", "Country", "Zip Code","Warehouse Name", "Warehouse City", 
            "Warehouse State", "Warehouse Pincode", "Zone","Tracking Status", "Status Update Date",
            "Delivery Date", "Remittance Paid", "Remittance ID", "Remittance Date","Shipping Charges",
            "Discount","Total OFD Attempts", "First OFD Date", "Last OFD Date", "Latest NDR Reason",
             "Promise Delivery Date","SKU(1)", "Product(1)", "Quantity(1)",
            "Price(1)", "SKU(2)", "Product(2)", "Quantity(2)", "Price(2)", "SKU(3)", "Product(3)",
            "Quantity(3)", "Price(3)"
            );

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');

        fputcsv($file, $header);
        foreach ($all_orders as $order) {
            // if($order->edd !=0){
            // $edd=date('d-m-Y', $order->edd);
            // } else{
            //     $edd='';
            // }
            if($order->pdd !=0){
                $pdd= date('d-m-Y', $order->pdd);
            }else{
                $pdd='';
            }

            $collectibleAmount = 0;
            if(strtolower($order->order_payment_type) == 'cod'){
                if($order->collectable_amount > 0){
                   $collectibleAmount = $order->collectable_amount;
                }else{
                    $collectibleAmount = $order->order_amount;
                }
            }

            $row = array(
                $order->id,
                $order->shipment_id,
                $order->order_id,
                date('Y-m-d', $order->order_date),
                date('Y-m-d', $order->shipping_created),
                $collectibleAmount,
                $order->order_amount,
                $order->order_payment_type,
                $order->courier_name,
                $order->awb_number,
                $order->fulfillment_error,
                $order->rto_awb,
                $order->shipping_fname . ' ' . $order->shipping_lname,
                $order->shipping_phone,
                $order->shipping_address,
                $order->shipping_address_2,
                $order->shipping_city,
                $order->shipping_state,
                $order->shipping_country,
                $order->shipping_zip,
                $order->warehouse_name,
                $order->warehouse_city,
                $order->warehouse_state,
                $order->warehouse_pincode,
                $order->shipping_zone,

                ($order->ship_status == 'new') ? 'Processing' : (($order->ship_status == 'rto') ? 'RTO' . (!empty($order->rto_status) ? ucwords(' ' . $order->rto_status) : '') : ucwords($order->ship_status)),
                ($order->status_updated_at > 0) ? date('Y-m-d', $order->status_updated_at) : '',
                (!empty($order->delivered_time)) ? date('Y-m-d', $order->delivered_time) : '',
                ($order->remittance_id > 0) ? 'Yes' : 'No',
                ($order->remittance_id > 0) ? $order->remittance_id : '',
                (!empty($order->remittance_date)) ? date('Y-m-d', $order->remittance_date) : '',
                $order->shipping_charges,
                $order->discount,
                $order->total_ofd_attempts,
                ($order->first_delivery_attempt_date > 0) ? date('Y-m-d', $order->first_delivery_attempt_date) : '',
                ($order->last_attempt_date > 0) ? date('Y-m-d', $order->last_attempt_date) : '',
                $order->last_ndr_reason,
                // $edd,
                $pdd,
            );

            for ($i = 0; $i <= 2; $i++) {
                $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->sku : '';
                $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->name : '';
                $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->qty : '';
                $row[] = array_key_exists($i, $order->products) ? $order->products[$i]->price : '';
            }


            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function b2chview($id = false, $parent_awb_number = false, $order_type = 'ecom')
    {
        

        $this->load->library('orders_lib');

        $redirect_path = 'shipping/b2ch';

        if (!$id)
            redirect($redirect_path, true);

        $order = $this->orders_lib->getByID($id);

        if (empty($order) || $order->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect($redirect_path, true);
        }

        $warehouse = false;
        $rtowarehouse = false;
        //get shipping details
        $this->load->library('shipping_lib');
        $shipping = $this->shipping_lib->getB2chByOrderID($order->id, $parent_awb_number, $order_type);
        // get Invoice details
        $invoice = $this->orders_lib->getInvoiceDetailsByOrderID($order->id, $order_type);
       
        $this->load->library('customer_lib');
        $consigner = $this->customer_lib->getByID($order->customer_id);
       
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
                $rtowarehouse = $this->warehouse_lib->getByID($shipping->rto_warehouse_id);
                //  pr($warehouse);die;
            }
        }

        $products = array();
        $products = $this->orders_lib->getB2chOrderProducts($order->id,$parent_awb_number);
        if (empty($shipping)) {
            $pod_link = '';
        } else {
            $pod_link = $this->shipping_lib->getshippingDetails_link($shipping->id);
        }

        $this->data['order'] = $order;
        $this->data['group_id'] = $parent_awb_number;
        $this->data['warehouse'] = $warehouse;
        $this->data['rtowarehouse'] = $rtowarehouse;
        $this->data['products'] = $products;
        $this->data['shipping'] = $shipping;
        $this->data['courier'] = $courier;
        $this->data['order_type'] = $order_type;
        $this->data['invoice'] = $invoice;
        $this->data['pod_links'] = $pod_link;
        $this->data['consigner'] = $consigner;

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);
        $this->data['is_franchise'] = ($user->is_franchise == 'yes') ? 1 : 0;
        
        $layout =  'shipping/b2ch-view';

        $this->layout($layout);
    }

    // b2ch generate label

    function b2ch_generate_label()
    {
        $parent_ids = $this->input->post('shipping_ids');

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);

        if (!empty($parent_ids)) {
            $pdf = $this->shipping_lib->b2chGenerateLabel($parent_ids, $user->label_format);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }

    function b2ch_invoice_generate_label()
    {
        $parent_ids = $this->input->post('shipping_ids');

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);

        if (!empty($parent_ids)) {
            $pdf = $this->shipping_lib->b2chGenerateLabelinvoice($parent_ids, $user->label_format, $this->user->user_id);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select shipments first');
        }

        $this->layout(false, 'json');
    }

    function b2ch_bulk_pickup()
    {
        $this->load->model('User_logs_model');
        $parent_ids = $this->input->post('shipping_ids');
       
        if (empty($parent_ids))
        {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        }
        else
        {
            //pickup request by shipment ids
            if (!$this->shipping_lib->b2chSchedulePickup($this->user->account_id, $parent_ids))
            {
                $this->user_logs_model->saveLogInDB('Unable to generate pickup pincode'.$parent_ids,'Request Data('.$this->user->account_id.')','','franchise_error');
                $this->data['json'] = array('error' => $this->shipping_lib->get_error()); 
                $this->data['json'];die;         
            }
            else
                $this->data['json'] = array('success' => 'done');
        }
        $this->layout(false, 'json');
    }


    function updateB2chChargesFranchisee()
    {  
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'gs_shipping_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'gs_shipping_charges',
                'label' => 'Updated Fees',
                'rules' => 'trim|required|numeric|min_length[1]|max_length[10]'
            )
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $error = false;

            $shipment_id = $this->input->post('gs_shipping_id');

            $updated_charges = $this->input->post('gs_shipping_charges');
            $order_id = $this->input->post('gs_order_id');
            $total_courier_charge = $this->input->post('gs_total_fees');

            $shipment = $this->shipping_lib->getByID($shipment_id);

            $courier_type = !empty($shipment->courier_mode) ? $shipment->courier_mode : 'surface';
            if (empty($shipment->updated_charges)) {
                $this->load->config('pricing');
                $mrp_markup = $this->config->item('mrp_markup');

                $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                $flat_percentage = ($shipment->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                // $min_charges = $shipment->total_fees;
                // $max_charges = ($shipment->total_fees) ? round(($shipment->total_fees * $flat_percentage) / 100, 2) : $shipment->total_fees;
                $min_charges = $total_courier_charge;
                $max_charges = ( $total_courier_charge) ? round(( $total_courier_charge * $flat_percentage) / 100, 2) :  $total_courier_charge;

                if (($min_charges > $updated_charges) || ($max_charges < $updated_charges)) {
                    $error = true;
                    $this->data['json'] = array('error' => "Please enter charges between $min_charges and $max_charges");
                } else {
                    $update = array(
                        'updated_charges' => $updated_charges
                    );

                    //$this->shipping_lib->update($shipment_id, $update);
                    $this->shipping_lib->update_charges($order_id, $update);
                }
            }

            if (!$error) {
                $this->load->library('user_lib');
                $user = $this->user_lib->getByID($this->user->account_id);
               // $shipment=$this->shipping_lib->getb2chOrderdetail($order_id);
               
                
                //$shipment_id=explode(",",$shipment->shipping_id);
                

                if (!empty($shipment_id)) {
                    $inovice_type = 's_invoice';
                    $pdf = $this->shipping_lib->autoInvoiceB2ch([$shipment_id], $user->label_format,$this->user->account_id,$inovice_type);
                    $this->data['json'] = array('success' => $pdf);
                } else {
                    $this->data['json'] = array('error' => 'Please select Shipments first');
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }

        $this->layout(false, 'json');
    }


    function b2ch_bulk_cancel()
    {
        $parent_ids = $this->input->post('shipping_ids');

        if (empty($parent_ids)) {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        } else {

            $this->load->library('cargo_shipping_lib');

            $shipment_ids = $this->cargo_shipping_lib->getShippedByParentIds($parent_ids);

            if (!$shipment_ids)
                return false;

            $shipmentIds = explode(',', $shipment_ids[0]->shipping_id);

            foreach ($shipmentIds as $ship_id) {
                $this->shipping_lib->cancelShipment($ship_id, $this->user->account_id);
            }
            $this->data['json'] = array('success' => 'done');
        }
        $this->layout(false, 'json');
    }
    function getorderdetail()
    {
        
        $order_detail=$this->shipping_lib->getb2chOrderdetail($_POST['order_id']);
        $orderarray=array("total_courier_price"=>$order_detail->total_courier_price,
        "total_updated_charges"=>$order_detail->total_updated_charges
    );
        echo json_encode($orderarray);
        
    }


}
