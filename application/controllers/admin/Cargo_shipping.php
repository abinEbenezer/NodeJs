<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cargo_shipping extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/shipping_lib');
        $this->load->library('admin/orders_lib');
        $this->load->library('admin/warehousehub_lib');
        $this->userHasAccess('cargo_shipments');
    }

    function all($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers('cargo');
        $this->data['couriers'] = $couriers;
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

        if (!empty($filter['shipment_id'])) {
            $apply_filters['shipment_id'] = array_map('trim', explode(',', $filter['shipment_id']));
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

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        if (!empty($filter['ship_status'])) {
            $apply_filters['ship_status'] = $filter['ship_status'];
        }

        if (!empty($filter['ship_status_in']) && is_array($filter['ship_status_in'])) {
            $apply_filters['ship_status_in'] = $filter['ship_status_in'];
        }

        if (!empty($filter['ship_status_not_in']) && is_array($filter['ship_status_not_in'])) {
            $apply_filters['ship_status_not_in'] = $filter['ship_status_not_in'];
        }

        if (!empty($filter['rto_status'])) {
            $apply_filters['rto_status'] = $filter['rto_status'];
        }

        if (!empty($filter['stuck']) && $filter['stuck'] = 'yes') {
            $apply_filters['stuck'] = $filter['stuck'];
        }

        if (!empty($filter['open_shipments']) && $filter['open_shipments'] = 'yes') {
            $apply_filters['open_shipments'] = $filter['open_shipments'];
        }

        if (!empty($filter['weight_uploaded'])) {
            $apply_filters['weight_uploaded'] = $filter['weight_uploaded'];
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['courier_billed'])) {
            $apply_filters['courier_billed'] = $filter['courier_billed'];
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['franchise_done'] = 'yes';
        $apply_filters['status'] = 'franchise';
        $apply_filters['order_type'] = 'cargo';
        $apply_filters['is_rsc'] = 'no';

        // $total_row = $this->shipping_lib->countByUserID($apply_filters);
        $status_orders = array();
        $status_order_count = $this->shipping_lib->countByUserIDStatusGrouped($apply_filters);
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
                    $total_row = $this->shipping_lib->countByUserID($apply_filters);
            }
            else if(in_array($filter['ship_status'], ['in transit', 'pending pickup', 'booked', 'out for delivery', 'delivered', 'lost', 'damaged', 'new', 'cancelled']))
            {
                $total_row = $status_orders[strtolower($filter['ship_status'])] ?? 0;
            }
        }
        $config = array(
            'base_url' => base_url('admin/cargo_shipping/all'),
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
        $orders = $this->shipping_lib->getByUserID($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        //$seller_details = $this->user_lib->getUserList($this->restricted_permissions);
       // $this->data['users'] = $seller_details;
       $selleid = '';
       if (!empty($filter['seller_id'])) {
           if($filter['seller_id'] != ''){
               
               $selleid = $this->user_lib->getUserListFilter($filter['seller_id']);
              // $sname = (!empty($selleid[0]->user_fname) ? $selleid[0]->user_fname : '') . ' ' . (!empty($selleid[0]->user_lname) ? $selleid[0]->user_lname : '') .' ('. (!empty($selleid[0]->company_name) ? $selleid[0]->company_name : '') . ')';
           }
       }      
         
        $this->data['seller_name'] = $selleid;
        

        $this->data['filter'] = $filter;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;
        $this->layout('cargo_shipping/index');
    }


    function view($id = false)
    {
        if (!$id)
            redirect('admin/orders/all', true);
        $order = $this->orders_lib->getByID($id);
        //pr($order);die;
        if (empty($order)) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('admin/orders/all', true);
        }
        $shipping = $this->shipping_lib->getByOrderID($order->id);
        $courier = false;
        if (!empty($shipping)) {
            $this->load->library('courier_lib');
            $courier = $this->courier_lib->getByID($shipping->courier_id);
            $this->load->library('warehouse_lib');
            $warehouse = $this->warehouse_lib->getByID($shipping->warehouse_id);
            $rtowarehouse = $this->warehouse_lib->getByID($shipping->rto_warehouse_id);
        }
        $shippinghistory = $this->shipping_lib->getByOrderhistory($order->id);
        //pr($shippinghistory);die;
        $ship_id = $shippinghistory[0]->shipping_id;
        $ship_tracking = $this->shipping_lib->getshipmenttracking($ship_id);
        $products = $this->orders_lib->getOrderProducts($order->id);
        $this->data['order'] = $order;
        $this->data['warehouse'] = $warehouse;
        $this->data['rtowarehouse'] = $rtowarehouse;
        $this->data['products'] = $products;
        $this->data['shiphistory'] = $shippinghistory;
        $this->data['ship_tracking'] = $ship_tracking;
        $this->data['shipping'] = $shipping;
        $this->data['courier'] = $courier;
        $this->layout('shipping/view');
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
        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
        }
        if (!empty($filter['shipment_id'])) {
            $apply_filters['shipment_id'] = array_map('trim', explode(',', $filter['shipment_id']));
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
        if (!empty($filter['open_shipments']) && $filter['open_shipments'] = 'yes') {
            $apply_filters['open_shipments'] = $filter['open_shipments'];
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
        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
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
        if (!empty($filter['stuck']) && $filter['stuck'] = 'yes') {
            $apply_filters['stuck'] = $filter['stuck'];
        }
        if (!empty($filter['weight_uploaded'])) {
            $apply_filters['weight_uploaded'] = $filter['weight_uploaded'];
        }
        if (!empty($filter['courier_billed'])) {
            $apply_filters['courier_billed'] = $filter['courier_billed'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['status'] = 'franchise';
        $apply_filters['order_type'] = 'cargo';
        $apply_filters['is_rsc'] = 'no';
        $this->data['filter'] = $filter;
        $channels=$this->channels_lib->getChannels();
       $user_channels = array();
        if (!empty($channels)) {
            foreach ($channels as $channel) {
                $user_channels[$channel->channel_id] = $channel->channel;
             
            }
        }
        $query = $this->shipping_lib->exportShipmentsfranchies(150000000, 0, $apply_filters);
        $this->load->library('export_db');
        $export = new Export_db('slave');
        $export->query($query);
        $filename = 'Cargo_Shipments_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Xpressbess Order ID",
            "Xpressbess Shipment ID",
            "channel",
            "Order Number",
            "Order Date",
            "Shipment Date",
            "Courier",
            "Mode of Transport",
            "Franchisee XB  Bussines Name",
            "AWB Number",
            //"Parent AWB",
            "MPS Number Count",
            //"POD Link",
            "Shipment Status",
            "Estimate Delivery Date" ,
            "Promise Delivery Date",
            "Seller Id",
            "Seller Company",
            "Seller Name",
            "Product Info",
            "Product SKU",
            "Product Quantity",
            "Order Amount",
            "COD Collectable Amount",
            "Payment Mode",
            "Customer Name",
            "Phone Number",
            "Address",
            "Address 2",
            "City",
            "State",
            "Zip Code",
            "Warehouse Name",
            "Warehouse Phone",
            "Warehouse Address",
            "Warehouse City",
            "Warehouse State",
            "Warehouse Pin Code",
            "Lane",
            
            //tracking info
            "Status Updated at",
            "Pickup Request Date",
            "Pickup Date",
            "Pickup Time",
            "Ageing From Pickup Date",
            "Reached At Destination Date",
            "Reached At Destination Time",
            "No.Of Delivery Attempts",
            "First Delivery Attempt Date",
            "Last Delivery Attempt Date",
            "Expected Date of Delivery",
            "Delivery Date",
            "RTO Initiated Date",
            "RTO Delivered Date",
            "Latest NDR Reason",
            "Number of NDRs marked against shipment",


            //remittance info
            "Courier COD Receipt ID",
            "COD Amount Received from Courier",
            "Remittance Paid",
            "Remittance ID",
            
            //weight info
            "Seller Dead Weight",
            "Seller LxBxH",
            "Booking Billed Weight",
            "Courier Charged Weight",
            "Seller Charged Weight",
            "Weight Uploaded Date",
            "Weight Applied Date",
            "Pending Weight Charges",
            "Weight Dispute Raised",

            //billing info
           
            "Freight Charges",
            "COD Charges",
            "RTO Charges",
            "COD Refunds for RTO",
            "Extra Weight Charges",
            "RTO Extra Weight Charges",
            //"plan",
            "Pricing plan",
            "Zone",
            "Actual TAT",
            "PDD TAT",
            "Origin Pincode",
            "Destination Pincode",
            "Rate Per KG",
            "Fuel Surcharge",
            "Docket Charges",
            "Weight Charges",
            "FOV",
            "FOD",
            "ODA Charges",
            "ODA GST Charges",
            "Green Tax",
            "Open Pickup Delivery",
            "Appointment Delivery Charges per Docket",
            "Handling of Shipment",
            "GST Percentage",
            "Base Freight",
            "Extra Weight Taxeble Charge",
            "GST Charges",
            "Grand Total",
        );
        fputcsv($file, $header);
        $cargo_charge = array();
        while ($order = $export->next()) {
            $cargo_charge = json_decode($order->cargo_charges);
            $charge = (!empty($order->extra_weight_charges)?$order->extra_weight_charges:0);
            $extrachagre = $charge/1.18;
            $base_freight=(!empty($cargo_charge->base_freight)?$cargo_charge->base_freight:0);
            $final_base = ($base_freight + round($extrachagre, 2));
            $final_base_with_gst = $final_base * '18';
            $cal = $final_base_with_gst/100;
            $oda_gst= (!empty($cargo_charge->oda_gst)?$cargo_charge->oda_gst:0);
            $oda_charges= (!empty($cargo_charge->oda_charges)?$cargo_charge->oda_charges:0);
            if(!empty($oda_gst) && $oda_charges > 0){
                $odagst = $oda_gst;
                $odachagre = $oda_charges + $oda_gst;
            }
            else{
                $odagst = '0';
                $odachagre = $oda_charges + 0;
            }
            $finalamt = ($base_freight + round($extrachagre, 2) + round($cal, 2) + $odachagre);
            $channel=array_key_exists($order->channel_id, $user_channels) ? $user_channels[$order->channel_id] : '';
            $delivered_date = $order->delivered_date; 
            $pickup_date = $order->pickup_date;
            if(empty($pickup_date))
            {
                $pickup_date = $order->pickup_time;   
            }
            $pdd_date=$order->pdd;  //promise delivery date
            if(empty($delivered_date) || empty($pickup_date))
            {
                $actual_tat=0;
            }
            else
            {
            $noofdays=get_no_of_days($delivered_date,$pickup_date);
            $actual_tat=$noofdays;
            }
            if(empty($pickup_date) || empty($pdd_date))
            {
                $pdd_tat=0;  
            }
            else
            {
                $noofdays=get_no_of_days($pdd_date,$pickup_date);
                $pdd_tat=$noofdays;
            }
          
            $row = array(
                $order->id,
                $order->shipping_id,
                $channel,
                $order->order_id,
                date('Y-m-d', $order->order_date),
                date('Y-m-d', $order->shipping_created),
                $order->courier_name,
                ucwords($order->courier_type),
                $order->api_field_3,
                $order->awb_number,
               // $order->awb_number,
                $order->mps_number,
               // $order->pod_link,
                ($order->ship_status == 'new') ? 'Processing' : (($order->ship_status == 'rto') ? 'RTO' . (!empty($order->rto_status) ? ucwords(' ' . $order->rto_status) : '') : ucwords($order->ship_status)),
                (date('Y-m-d', $order->edd) == '1970-01-01') ? "" : (date('Y-m-d', $order->edd)),
                (date('Y-m-d', $order->pdd) == '1970-01-01') ? "" : (date('Y-m-d', $order->pdd)),
                $order->userid,
                ucwords($order->company_name),
                ucwords($order->user_fname . ' ' . $order->user_lname),
                str_replace(';', ',', $order->products),
                str_replace(';', ',', $order->products_sku),
                $order->products_qty,
                $order->order_amount,
                $order->collectable_amount,
                $order->order_payment_type,
                str_replace(';', ',', $order->shipping_fname . ' ' . $order->shipping_lname),
                $order->shipping_phone,
                str_replace(';', ',', $order->shipping_address),
                str_replace(';', ',', $order->shipping_address_2),
                str_replace(';', ',', $order->shipping_city),
                str_replace(';', ',', $order->shipping_state),
                $order->shipping_zip,
                $order->whname,
                $order->whphone,
                str_replace(';', ',', $order->address_1 . ' ' . $order->address_2),
                $order->whcity,
                $order->whstate,
                $order->whzip,
                ucwords($order->zone),
                ($order->status_updated_at > 0) ? date('Y-m-d', $order->status_updated_at) : '',
                ($order->pending_pickup_date > 0) ? date('Y-m-d', $order->pending_pickup_date) : '',
                ($pickup_date > 0) ? date("Y-m-d", $pickup_date) : '',
                ($pickup_date > 0) ? date("H:i:s", $pickup_date) : '',
                ($pickup_date > 0) ? floor(abs(strtotime('today midnight') - strtotime(date('Y-m-d', $pickup_date) . ' midnight')) / 86400) : '',
                ($order->reached_at_destination_date != 0) ? date("Y-m-d", $order->reached_at_destination_date) : '',
                ($order->reached_at_destination_date != 0) ? date("H:i:s", $order->reached_at_destination_date) : '',
                $order->total_ofd_attempts,
                ($order->first_delivery_attempt_date != 0) ? date("Y-m-d", $order->first_delivery_attempt_date) : '',
                ($order->last_attempt_date > 0) ? date("Y-m-d", $order->last_attempt_date) : '',
                ($order->edd != 0) ? date("Y-m-d", $order->edd) : '',
                (!empty($order->delivered_time)) ? date('Y-m-d', $order->delivered_time) : '',
                ($order->rto_initiated_date != 0) ? date("Y-m-d", $order->rto_initiated_date) : '',
                ($order->rto_delivered_date != 0) ? date("Y-m-d", $order->rto_delivered_date) : '',
                ($order->last_ndr_reason != '0') ? $order->last_ndr_reason : '',
                ($order->total_attempts > '0') ? $order->total_attempts : '0',


                ($order->receipt_id > 0) ? $order->receipt_id : '',
                ($order->receipt_amount > 0) ? $order->receipt_amount : '',
                ($order->remittance_id > 0) ? 'Yes' : 'No',
                ($order->remittance_id > 0) ? $order->remittance_id : '',
                
                is_numeric($order->package_weight) ? $order->package_weight : '0',
                $order->package_length . 'x' . $order->package_breadth . 'x' . $order->package_height,
                round($order->calculated_weight),
                $order->courier_billed_weight,
                is_numeric($order->charged_weight) ? $order->charged_weight : '0',
                ($order->weight_upload_date > 0) ? date('Y-m-d', $order->weight_upload_date) : '',
                ($order->weight_applied_date > 0) ? date('Y-m-d', $order->weight_applied_date) : '',
                ($order->pending_weight_charges > 0) ? round($order->pending_weight_charges) : '0',
                ($order->weight_dispute_raised == '1') ? 'Yes' : 'No',


                //billing info
                
                ($order->fees_refunded == '1') ? '0' : round($order->courier_fees, 2),
                ($order->fees_refunded == '1') ? '0' : round($order->cod_fees, 2),
                round($order->rto_charges, 2),
                round($order->cod_reverse_amount, 2),
                round($order->extra_weight_charges, 2),
                round($order->rto_extra_weight_charges, 2),
                //$cargo_charge->plan,
                $order->cargo_pricing_plan,
                $order->billingzone,
                $actual_tat,
                $pdd_tat,
                (!empty($cargo_charge->origin)) ? $cargo_charge->origin : '',
                (!empty($cargo_charge->destination)) ? $cargo_charge->destination : '',
                (!empty($cargo_charge->rate_per_kg)) ? $cargo_charge->rate_per_kg : '',
                (!empty($cargo_charge->fuel_surcharge)) ? $cargo_charge->fuel_surcharge : '',
                (!empty($cargo_charge->docket_charges)) ? $cargo_charge->docket_charges : '',
                (!empty($cargo_charge->weight_charges)) ? $cargo_charge->weight_charges : '',
                (!empty($cargo_charge->fov)) ? $cargo_charge->fov : '',
                
               
                (!empty($cargo_charge->fod)) ? $cargo_charge->fod : '0',
                (!empty($cargo_charge->oda_charges)) ? $cargo_charge->oda_charges : '0',
                $odagst,
                (!empty($cargo_charge->green_tax)) ? $cargo_charge->green_tax : '0',
                (!empty($cargo_charge->open_pickup_delivery)) ? $cargo_charge->open_pickup_delivery : '0',
                (!empty($cargo_charge->appointment_delivery_charges_per_docket)) ? $cargo_charge->appointment_delivery_charges_per_docket : '0',
                (!empty($cargo_charge->handling_of_shipment)) ? $cargo_charge->handling_of_shipment : '0',
                (!empty($cargo_charge->gst_percentage)) ? $cargo_charge->gst_percentage : '0',   
                (!empty($cargo_charge->base_freight)) ? $cargo_charge->base_freight : '0',               
                round($extrachagre, 2),
                round($cal, 2),

                round($finalamt, 2),

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function bulk_pickup()
    {
        $shipping_ids = $this->input->post('shipping_ids');
        if (empty($shipping_ids)) {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        } else {

            $this->shipping_lib->schedulePickup($this->user->user_id, $shipping_ids);

            if (!empty($shipping_ids))
                $this->shipping_lib->markPickupRequested($shipping_ids);


            $this->data['json'] = array('success' => 'done');
        }
        $this->layout(false, 'json');
    }

    function generate_label()
    {
        $shipping_ids = $this->input->post('shipping_ids');

        if (!empty($shipping_ids)) {
            $pdf = $this->shipping_lib->generateLabel($shipping_ids);
            $this->data['json'] = array('success' => $pdf);
        } else {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        }




        $this->layout(false, 'json');
    }

    function tracking($awb = false)
    {
        if (!$awb)
            return false;


        $shipment = $this->shipping_lib->getTrackingData($awb);
        if (empty($shipment->tracking))
            $this->data['error'] = 'Tracking Info Not Available';
        $this->data['shipment'] = $shipment;

        $this->layout('shipping/tracking');
    }

    function bulk_cancel_process()
    {
        $shipping_ids = $this->input->post('shipping_ids');
        if (empty($shipping_ids)) {
            $this->data['json'] = array('error' => 'Please select Shipments first');
        } else {
            foreach ($shipping_ids as $ship_id) {
                $cancelled = $this->shipping_lib->cancelShipment($ship_id);
                if ($cancelled) {
                    $orderId = $this->shipping_lib->getOrderId($ship_id);
                    $this->orders_lib->newordermark($orderId);
                }
            }
            $this->data['json'] = array('success' => 'done');
        }
        $this->layout(false, 'json');
    }

    public function shipmentviewAjax()
    {
        $id = $this->input->post('id');
        if (!$id)
            redirect('admin/shipping/all', true);

        $order = $this->orders_lib->getByID($id);
        if (empty($order)) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('admin/shipping/all', true);
        }
        $shipping = $this->shipping_lib->getByOrderID($order->id);
        $shippinghistory = $this->shipping_lib->getByOrderhistory($order->id);
        $courier = false;
        if (!empty($shipping)) {
            $this->load->library('courier_lib');
            $courier = $this->courier_lib->getByID($shipping->courier_id);
            $this->load->library('warehouse_lib');
            $warehouse = $this->warehouse_lib->getByID($shipping->warehouse_id);
        }
        $products = $this->orders_lib->getOrderProducts($order->id);
        $this->data['order'] = $order;
        $this->data['warehouse'] = $warehouse;
        $this->data['products'] = $products;
        $this->data['shipping'] = $shipping;
        $this->data['shippinghistory'] = $shippinghistory;
        $this->data['courier'] = $courier;
        return $this->load->view('admin/shipping/shipment_view', $this->data);
    }
    
    function cargo_charges(){
        $data = array();
		$shipment_id = $this->input->get('shipment_id');
        $response  = $this->shipping_lib->getByID($shipment_id);
        
        if(!empty($response))
        {
            
            $data = array('cargo_charges'   => $response->cargo_charges,
                          				              						  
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

}
?>