<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Orders extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('orders_lib');
        $this->userHasAccess('orders');

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);
        $this->is_franchise = $user->is_franchise;
        $this->login_role = $user->login_role;
    }

    function cargo($page = 1)
    {
        if ($this->is_franchise != 'yes' && $this->login_role == '0')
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

        $order_type = ($order_type && in_array($order_type, array('cargo'))) ? $order_type : 'ecom';
        $apply_filters['order_type'] = $order_type;

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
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


        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['fulfillment'])) {
            $apply_filters['fulfillment'] = $filter['fulfillment'];
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['segment_id'])) {
            $segment_id = $filter['segment_id'];
            $apply_filters['segment_id'] = $filter['segment_id'];
        } else {
            $apply_filters['segment_id'] = '';
            $segment_id = false;
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['channel_tags'])) {
            $apply_filters['channel_tags'] = $filter['channel_tags'];
        }


        $url_segment = $this->uri->segment(2);
        if ($url_segment == 'cargo') {
            $config["base_url"] = base_url('orders/cargo');
            $base_url = base_url('orders/cargo');
        } else {
            $config["base_url"] = base_url('orders/all');
            $base_url = base_url('orders/all');
        }

        $apply_filters = apply_filters('order_filters.apply_filter', $apply_filters, $apply_filters['segment_id'], $this->user->account_id);

        // $total_row = $this->orders_lib->countByUserID($this->user->account_id, $apply_filters);

        $status_orders = array();
        $status_order_count = $this->orders_lib->countByUserIDStatusGrouped($this->user->account_id, $apply_filters);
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
      
        $total_row=$total;

        $config = array(
            'base_url' => $base_url,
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
        $orders = $this->orders_lib->fetchByUserID($this->user->account_id, $limit, $offset, $apply_filters);


        // $status_orders = array();
        // $status_order_count = $this->orders_lib->countByUserIDStatusGrouped($this->user->account_id, $apply_filters);
        // if (!empty($status_order_count))
        //     foreach ($status_order_count as $status_count) {
        //         $status_orders[strtolower($status_count->fulfillment_status)] = $status_count->total_count;
        //     }
        $this->load->library('channels_lib');
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id);
        $this->data['channels'] = $channels;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;

        $this->data['current_segment'] = $segment_id;

        $user_filters = array();
        $user_filters = apply_filters('order_filters.list', $user_filters, $this->user->account_id);

        $this->data['segments'] = $user_filters;

        //check ivr is enabled
        $ivr_enabled = apply_filters('ivr.orders_enabled', false, $this->user->account_id);

        $this->data['ivr_enabled'] = $ivr_enabled;

        $this->data['order_type'] = $order_type;

        //get user details
        $this->data['is_franchise'] = ($this->is_franchise == 'yes') ? 1 : 0;
        $this->load->library('customer_lib');

        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse($this->user->account_id);

        $this->data['user_id_seller']=$this->user->account_id;

        $this->layout('orders/index');
    }

    /* View Page by Vikalp 18-10-2019--- */

    public function validate_gst_number($gst_number) 
    {
        
        if (empty($gst_number)) {
            return true;
        }
        if ($gst_number === 'URP') {
            return true;
        }
        if (strlen($gst_number) === 15 && ctype_alnum($gst_number)) {
            return true;
        }
        $this->form_validation->set_message('validate_gst_number', 'The GST must be a valid 15-character alphanumeric GST number or "URP".');
        return false;
    }

    function view($id = false, $order_type = 'ecom')
    {

        $redirect_path = ($order_type && in_array($order_type, array('cargo'))) ? 'orders/' . $order_type : 'orders/all';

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
        $shipping = $this->shipping_lib->getByOrderID($order->id, $order_type);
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
        $cargo_sellers = array();
        if ($order_type && in_array($order_type, array('cargo'))) {
            //get cargo order products
            $products = $this->orders_lib->getCargoOrderProducts($order->id);
            //$mpscount = $this->orders_lib->getCargoOrderProductsMpsCount($order->id);
            $invoice = $this->orders_lib->getInvoiceDetailsByOrder($order->id);
           
            //get cargo sellers
            $cargo_sellers = $this->orders_lib->getCargoSeller($id);
            $cargo_sellers = $cargo_sellers;
        } else {
            //get order products
            $products = $this->orders_lib->getOrderProducts($order->id);
        }
        if (empty($shipping)) {
            $pod_link = '';
        } else {
            $pod_link = $this->shipping_lib->getshippingDetails_link($shipping->id);
        }
        
        $this->load->library('warehousedrop_lib');
        $warehouse_drop = $this->warehousedrop_lib->getByOrderID($order->id);
        
        $hub_details=$this->warehousedrop_lib->getUserhub($order->user_id);
        if(!empty($hub_details)){
            $hubid=explode(',',$hub_details->hub_id);
            $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
           }

        // $this->load->library('channels_lib'); 
        // $channel = $this->channels_lib->getByID($order->channel_id);
        $this->data['order'] = $order;
        $this->data['drop_off'] = $warehouse_drop;
      
        $this->data['warehouse'] = $warehouse;
        $this->data['rtowarehouse'] = $rtowarehouse;
        $this->data['products'] = $products;
       
        $this->data['shipping'] = $shipping;
        $this->data['courier'] = $courier;
        $this->data['order_type'] = $order_type;
        $this->data['cargo_sellers'] = $cargo_sellers;
        $this->data['invoice'] = $invoice;
        $this->data['pod_links'] = $pod_link;
        $this->data['consigner'] = $consigner;
        // $this->data['channel'] = $channel;
       // $this->data['mpscount'] = $mpscount;

        $layout = (in_array($order_type, array('cargo'))) ? 'orders/view_cargo' : 'orders/view';

        $this->layout($layout);
    }

    /* View Page by Vikalp 18-10-2019 stop--- */

    function view_cargo($id = false)
    {
        $order_type = 'cargo';
        self::view($id, $order_type);
    }

    /* Edit Values by Vikalp 18-10-2019--- */

    function orderdetailsedit()
    {
        $orderid = $this->input->post('orderid');
        $firstname = $this->input->post('firstname');
        $lastname = $this->input->post('lastname');
        $firstadd = $this->input->post('firstadd');
        $secondadd = $this->input->post('secondadd');
        $customercity = $this->input->post('customercity');
        $customerstate = $this->input->post('customerstate');
        $customercountry = $this->input->post('customercountry');
        $customerzipcode = $this->input->post('customerzipcode');
        $customercell = $this->input->post('customercell');
        $productnewname = $this->input->post('productnewname');
        $productnewqty = $this->input->post('productnewqty');

        $customereditarray = array(
            'customer_name' => $firstname . ' ' . $lastname,
            'shipping_fname' => $firstname,
            'shipping_lname' => $lastname,
            'shipping_address' => $firstadd,
            'shipping_address_2' => $secondadd,
            'shipping_city' => $customercity,
            'shipping_state' => $customerstate,
            'shipping_zip' => $customerzipcode,
            'shipping_country' => $customercountry,
            'shipping_phone' => $customercell,
        );

        $this->orders_lib->updateorder($orderid, $customereditarray, $productnewname, $productnewqty);
        redirect('orders/all', 'refresh');
    }

    /* Edit Values by Vikalp 18-10-2019--- */

    function exportCSV()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $order_type = (!empty($_GET['order_type']) && in_array($_GET['order_type'], array('cargo'))) ? $_GET['order_type'] : 'ecom';
        $apply_filters['order_type'] = $order_type;

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

       
        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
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

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['fulfillment'])) {
            $apply_filters['fulfillment'] = $filter['fulfillment'];
        }

        if (!empty($filter['segment_id'])) {
            $apply_filters['segment_id'] = $filter['segment_id'];
        } else {
            $apply_filters['segment_id'] = '';
        }
        


        $this->data['filter'] = $filter;

        $apply_filters = apply_filters('order_filters.apply_filter', $apply_filters, $apply_filters['segment_id'], $this->user->account_id);

        $orders = $this->orders_lib->exportByUserID($this->user->account_id, 10000, 0, $apply_filters);

        $all_orders = array();
        foreach ($orders as $order) {
            if (!array_key_exists($order->id, $all_orders)) {
                $all_orders[$order->id] = $order;
            }
            $all_orders[$order->id]->products[] = (object) array(
                'name' => $order->product_name,
                'qty' => $order->product_qty,
                'price' => $order->product_price,
                'sku' => $order->product_sku,
            );
        }


        $filename = 'Order_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("ID", "Order ID", "Order Date", "COD Collectable Amount",  "Order Amount", "Payment Type","Channel Tags", "Tags", "First Name", "Last Name", "Phone","Alternate Phone", "Address 1", "Address 2", "City", "State", "Country", "Pincode", "Weight(gm)", "Length(cm)", "Height(cm)", "Breadth(cm)", "Status", "Shipping Charges", "Discount", "SKU(1)", "Product(1)", "Quantity(1)", "Price(1)", "SKU(2)", "Product(2)", "Quantity(2)", "Price(2)", "SKU(3)", "Product(3)", "Quantity(3)", "Price(3)", "SKU(4)", "Product(4)", "Quantity(4)", "Price(4)", "SKU(5)", "Product(5)", "Quantity(5)", "Price(5)", "SKU(6)", "Product(6)", "Quantity(6)", "Price(6)", "SKU(7)", "Product(7)", "Quantity(7)", "Price(7)", "SKU(8)", "Product(8)", "Quantity(8)", "Price(8)", "SKU(9)", "Product(9)", "Quantity(9)", "Price(9)", "SKU(10)", "Product(10)", "Quantity(10)", "Price(10)");
        fputcsv($file, $header);
        foreach ($all_orders as $order) {
            
            $row = array(
                $order->id,
                $order->order_id,
                date('Y-m-d', $order->order_date),
                $order->collectable_amount,
                $order->order_amount,
                $order->order_payment_type,
                $order->order_tags,
                $order->applied_tags,
                $order->shipping_fname,
                $order->shipping_lname,
                $order->shipping_phone,
                $order->alternate_phone,
                $order->shipping_address,
                $order->shipping_address_2,
                $order->shipping_city,
                $order->shipping_state,
                $order->shipping_country,
                $order->shipping_zip,
                $order->package_weight,
                $order->package_length,
                $order->package_height,
                $order->package_breadth,
                ($order->fulfillment_status == 'new') ? 'Not Booked' : $order->fulfillment_status,
                $order->shipping_charges,
                $order->discount,
            );
            for ($i = 0; $i <= 9; $i++) {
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

    function get_delivery_info($order_id = false, $warehouse_id = false)
    {
        if (empty($order_id)) {
            $this->data['error'] = 'Invalid Request';
            $this->layout(true, 'json');
        }

        $order = $this->orders_lib->getByID($order_id);
        if (empty($order) || $order->user_id != $this->user->account_id) {
            $this->data['error'] = 'Invalid Request';
            $this->layout('orders/delivery_info', 'NONE');
        } else {
            $order_type = $order->order_type;

            $order_layout = 'orders/delivery_info';
            if ($order_type == 'cargo') {
                $order_layout = 'orders/cargo_delivery_info';
            }

            //get warehouse details
            $this->load->library('warehouse_lib');

            $cookie_warehouse = isset($_COOKIE['default_warehouse_' . $this->user->account_id]) ? $_COOKIE['default_warehouse_' . $this->user->account_id] : '';

            if ($warehouse_id) {
                setcookie('default_warehouse_' . $this->user->account_id, $warehouse_id, time() + (86400 * 30), '/'); // 86400 = 1 day
            } elseif (!empty($cookie_warehouse)) {
                $warehouse_id = $cookie_warehouse;
            } else {
                $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
                if (!empty($default_warehouse)) {
                    $warehouse_id = $default_warehouse->id;
                } else {
                    $this->data['error'] = 'Please set default warehouse in settings';
                    $this->layout($order_layout, 'NONE');
                    return;
                }
            }

            $warehouse = $this->warehouse_lib->getByID($warehouse_id);

            $this->data['selected_warehouse'] = $warehouse_id;

            //get user details
            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($order->user_id);

            //check user wallet balance
            $this->load->library('wallet_lib');

            if (!$this->wallet_lib->checkUserCanShip($order->user_id)) {
                $this->data['error'] = 'Wallet balance is low. Please recharge.';
                $this->layout($order_layout, 'NONE');
                return;
            }

            if (empty($warehouse) || empty($warehouse->zip)) {
                $this->data['error'] = 'Warehouse Details Missing';
                $this->layout($order_layout, 'NONE');
            } else {
                $this->load->library('pincode_lib');

                $pin_code = $order->shipping_zip;

                $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);
                $this->data['warehouses'] = $warehouses;

                $this->data['order'] = $order;
                $this->data['order_type'] = $order_type;

                if (strtolower($order->order_payment_type) == 'reverse') {
                    //check for pickup availale
                    $pickups_couriers = $this->pincode_lib->getReversePickupAvailabel($pin_code);
                    if (empty($pickups_couriers)) {
                        $this->data['error'] = 'Pickup Not Available';
                        $this->layout($order_layout, 'NONE');
                        return;
                    }
                    $pickup_courier_list = array();
                    foreach ($pickups_couriers as $pickups_courier) {
                        $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
                    }
                    $this->load->library('courier_lib');
                    $user_couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);
                    $couriers = $this->pincode_lib->getReversePincodeService($warehouse->zip, $order_type);
                    if ($order_type == 'ecom' && !empty($couriers)) { //get courier price
                        $this->load->library('pricing_lib');
                        foreach ($couriers as $c_key => $courier) {
                            if (!array_key_exists($courier->id, $pickup_courier_list)) {
                                unset($couriers[$c_key]);
                            }
                            if (!array_key_exists($courier->id, $user_couriers))
                                unset($couriers[$c_key]);

                            $pricing = new Pricing_lib();
                            $pricing->setFranchisePlan($user->franchise_pricing_plan);
                            $pricing->setPlan($user->pricing_plan);
                            $pricing->setCourier($courier->id);
                            $pricing->setOrigin($pin_code);
                            $pricing->setDestination($warehouse->zip);
                            $pricing->setType($order->order_payment_type);
                            $pricing->setAmount($order->order_amount);
                            $pricing->setWeight($order->package_weight);
                            $pricing->setLength($order->package_length);
                            $pricing->setBreadth($order->package_breadth);
                            $pricing->setHeight($order->package_height);
                            $pricing->setQCcheck($order->qccheck);
                            $pricing->fulfillment_status($order->fulfillment_status);
                            $shipping_cost = $pricing->calculateCost();
                            if (!empty($shipping_cost)) {
                                $courier->charges = $shipping_cost['total'];
                            }
                        }
                    }

                    array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);
                } elseif (strtolower($order->order_payment_type) == 'cod' || strtolower($order->order_payment_type) == 'prepaid') {
                    //check for pickup availale
                    $pickups_couriers = $this->pincode_lib->getPickupService($warehouse->zip);
                    if (empty($pickups_couriers)) {
                        $this->data['error'] = 'Pickup Not Available';
                        $this->layout($order_layout, 'NONE');
                        return;
                    }

                    $pickup_courier_list = array();
                    foreach ($pickups_couriers as $pickups_courier) {
                        $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
                    }

                    $this->load->library('courier_lib');
                    $user_couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

                    //check pin code serviceblity

                    $couriers = $this->pincode_lib->getPincodeService($pin_code, $order->order_payment_type, $order_type);

                    if ($order_type == 'ecom' && !empty($couriers)) { //get courier price
                        $this->load->library('pricing_lib');

                        $this->load->config('pricing');
                        $cargo_pricing_plans = $this->config->item('cargo_pricing_plans');

                        foreach ($couriers as $c_key => $courier) {
                            if (($this->is_franchise == 'yes') && !array_key_exists($courier->id, $cargo_pricing_plans)) {
                                unset($couriers[$c_key]);
                                continue;
                            }
                            if (!array_key_exists($courier->id, $pickup_courier_list)) {
                                unset($couriers[$c_key]);
                            }
                            if (!array_key_exists($courier->id, $user_couriers)) {
                                unset($couriers[$c_key]);
                            }

                            $pricing = new Pricing_lib();
                            $pricing->setFranchisePlan($user->franchise_pricing_plan);
                            $pricing->setPlan($user->pricing_plan);
                            $pricing->setCourier($courier->id);
                            $pricing->setOrigin($warehouse->zip);
                            $pricing->setDestination($pin_code);
                            $pricing->setType($order->order_payment_type);
                            $pricing->setAmount($order->order_amount);
                            $pricing->setWeight($order->package_weight);
                            $pricing->setLength($order->package_length);
                            $pricing->setBreadth($order->package_breadth);
                            $pricing->setHeight($order->package_height);
                            $pricing->setQCcheck($order->qccheck);
                            $pricing->fulfillment_status($order->fulfillment_status);
                            $shipping_cost = $pricing->calculateCost();
                            if (($this->is_franchise == 'yes') && empty($shipping_cost['total'])) {
                                unset($couriers[$c_key]);
                                continue;
                            }

                            if (!empty($shipping_cost)) {
                                $courier->charges = $shipping_cost['total'];
                            }
                        }
                    }

                    array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

                    //push ekart at top
                    $ekart_position = false;
                    $ekart_array = false;

                    $sf_position = false;
                    $sf_array = false;
                    foreach ($couriers as $c_a_key =>  $c_a) {
                        if ($c_a->id == '15') { // ekart
                            $ekart_position = $c_a_key;
                            $ekart_array = $c_a;
                        }

                        if ($c_a->id == '4') { // shadowfax
                            $sf_position = $c_a_key;
                            $sf_array = $c_a;
                        }
                    }

                    if ($ekart_position) {
                        $ekart_array->name = "<i class='mdi mdi-star'></i> " . $ekart_array->name;
                        unset($couriers[$ekart_position]);
                        array_unshift($couriers, $ekart_array);
                    }

                    if ($sf_position) {
                        $sf_array->name = "<i class='mdi mdi-star'></i> " . $sf_array->name;
                        unset($couriers[$sf_position]);
                        array_unshift($couriers, $sf_array);
                    }
                } else {
                    //check for pickup availale
                    $pickups_couriers = $this->pincode_lib->getPickupService($warehouse->zip);

                    if (empty($pickups_couriers)) {
                        $this->data['error'] = 'Pickup Not Available';
                        $this->layout($order_layout, 'NONE');
                        return;
                    }

                    $pickup_courier_list = array();
                    foreach ($pickups_couriers as $pickups_courier) {
                        $pickup_courier_list[$pickups_courier->id] = $pickups_courier;
                    }

                    $this->load->library('courier_lib');
                    $user_couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

                    //check pin code serviceblity

                    $couriers = $this->pincode_lib->getPincodeService($pin_code, $order->order_payment_type, $order_type);

                    if ($order_type == 'ecom' && !empty($couriers)) { //get courier price
                        $this->load->library('pricing_lib');
                        foreach ($couriers as $c_key => $courier) {
                            if (!array_key_exists($courier->id, $pickup_courier_list)) {
                                unset($couriers[$c_key]);
                            }
                            if (!array_key_exists($courier->id, $user_couriers)) {
                                unset($couriers[$c_key]);
                            }

                            $pricing = new Pricing_lib();
                            $pricing->setFranchisePlan($user->franchise_pricing_plan);
                            $pricing->setPlan($user->pricing_plan);
                            $pricing->setCourier($courier->id);
                            $pricing->setOrigin($warehouse->zip);
                            $pricing->setDestination($pin_code);
                            $pricing->setType($order->order_payment_type);
                            $pricing->setAmount($order->order_amount);
                            $pricing->setWeight($order->package_weight);
                            $pricing->setLength($order->package_length);
                            $pricing->setBreadth($order->package_breadth);
                            $pricing->setHeight($order->package_height);
                            $pricing->setQCcheck($order->qccheck);
                            $pricing->fulfillment_status($order->fulfillment_status);
                            $shipping_cost = $pricing->calculateCost();
                            if (!empty($shipping_cost)) {
                                $courier->charges = $shipping_cost['total'];
                            }
                        }
                    }

                    array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

                    //push ekart at top
                    $ekart_position = false;
                    $ekart_array = false;

                    $sf_position = false;
                    $sf_array = false;
                    foreach ($couriers as $c_a_key =>  $c_a) {
                        if ($c_a->id == '15') { // ekart
                            $ekart_position = $c_a_key;
                            $ekart_array = $c_a;
                        }

                        if ($c_a->id == '4') { // shadowfax
                            $sf_position = $c_a_key;
                            $sf_array = $c_a;
                        }
                    }

                    if ($ekart_position) {
                        $ekart_array->name = "<i class='mdi mdi-star'></i> " . $ekart_array->name;
                        unset($couriers[$ekart_position]);
                        array_unshift($couriers, $ekart_array);
                    }

                    if ($sf_position) {
                        $sf_array->name = "<i class='mdi mdi-star'></i> " . $sf_array->name;
                        unset($couriers[$sf_position]);
                        array_unshift($couriers, $sf_array);
                    }
                }

                $couriers = apply_filters('order_ship.available_couriers', $couriers, $this->user->account_id);

                $this->data['couriers'] = $couriers;

                $this->layout($order_layout, 'NONE');
            }
        }
    }

    function getBulkShipCouriers($warehouse_id = false)
    {
        $this->load->library('courier_lib');
        //get warehouse details
        $this->load->library('warehouse_lib');
        $cookie_warehouse = isset($_COOKIE['default_warehouse_' . $this->user->account_id]) ? $_COOKIE['default_warehouse_' . $this->user->account_id] : '';

        if ($warehouse_id) {
            setcookie('default_warehouse' . $this->user->account_id, $warehouse_id, time() + (86400 * 30), '/'); // 86400 = 1 day
        } elseif (!empty($cookie_warehouse)) {
            $warehouse_id = $cookie_warehouse;
        } else {
            $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
            if (!empty($default_warehouse))
                $warehouse_id = $default_warehouse->id;
        }

        $warehouse = $this->warehouse_lib->getByID($warehouse_id);

        $this->data['selected_warehouse'] = $warehouse_id;

        //check user wallet balance
        $this->load->library('wallet_lib');

        if (!$this->wallet_lib->checkUserCanShip($this->user->account_id)) {
            $this->data['error'] = 'Wallet balance is low. Please recharge.';
            $this->layout('orders/bulk_ship_couriers', 'NONE');
            return;
        }

        if (empty($warehouse)) {
            $this->data['error'] = 'Warehouse Details Missing';
        } else {


            $couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);
            array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

            //push ekart at top
            $ekart_position = false;
            $ekart_array = false;
            $sf_position = false;
            $sf_array = false;
            foreach ($couriers as $c_a_key =>  $c_a) {
                if ($c_a->id == '15') { // ekart
                    $ekart_position = $c_a_key;
                    $ekart_array = $c_a;
                }

                if ($c_a->id == '4') { // shadowfax
                    $sf_position = $c_a_key;
                    $sf_array = $c_a;
                }
            }

            if ($ekart_position) {
                $ekart_array->name = "<i class='mdi mdi-star'></i> " . $ekart_array->name;
                unset($couriers[$ekart_position]);
                array_unshift($couriers, $ekart_array);
            }
            if ($sf_position) {
                $sf_array->name = "<i class='mdi mdi-star'></i> " . $sf_array->name;
                unset($couriers[$sf_position]);
                array_unshift($couriers, $sf_array);
            }



            $couriers = apply_filters('order_ship.available_couriers', $couriers, $this->user->account_id);

            $this->data['couriers'] = $couriers;
            //$services;
        }

        $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);


        $this->data['warehouses'] = $warehouses;

        $this->layout('orders/bulk_ship_couriers', 'NONE');
    }

    function cancel()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required|min_length[1]|max_length[20]|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $order_id = $this->input->post('order_id');
            //process order shipment
            if (!$this->orders_lib->cancelOrder($order_id, $this->user->account_id)) {
                $this->data['json'] = array('error' => $this->orders_lib->get_error());
            } else {
                $this->data['json'] = array('success' => 'Cancelled');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function cancel_cargo()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required|min_length[1]|max_length[20]|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $order_id = $this->input->post('order_id');

            //get shipping details
            $this->load->library('shipping_lib');
            $shippingIds = $this->shipping_lib->getShipmentIDsByOrderID($order_id);

            if (!empty($shippingIds->ids)) {
                $this->data['json'] = array('error' => 'Something went wrong.');
            }

            //process order shipment
            if (!$this->orders_lib->cancelOrder($order_id, $this->user->account_id)) {
                $this->data['json'] = array('error' => $this->orders_lib->get_error());
            } else {
                $shippingIds = explode(",", $shippingIds->ids);

                $update = array(
                    'ship_status' => 'cancelled'
                );

                $this->shipping_lib->updateCargo($shippingIds, $update);

                $this->data['json'] = array('success' => 'Cancelled');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function bulk_cancel()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_ids[]',
                'label' => 'Order ID',
                'rules' => 'trim|required|numeric'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $order_ids = $this->input->post('order_ids');
            foreach ($order_ids as $order_id) {
                $this->orders_lib->cancelOrder($order_id, $this->user->account_id);
            }
            $this->data['json'] = array('success' => 'Cancelled');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function ship()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required|min_length[1]|max_length[20]|numeric'
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'Pickup Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'rto_warehouse_id',
                'label' => 'RTO Warehouse',
                'rules' => 'trim|integer|min_length[1]|max_length[10]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $order_id = $this->input->post('order_id');
            $courier_id = $this->input->post('courier_id');
            $warehouse_id = $this->input->post('warehouse_id');
            $rto_warehouse_id = !empty($this->input->post('rto_warehouse_id')) ? $this->input->post('rto_warehouse_id') : $warehouse_id;

            $essential_order = ($this->input->post('essential_order')) ? $this->input->post('essential_order') : 0;
            $dg_order = ($this->input->post('dg_order')) ? $this->input->post('dg_order') : 0;
            //process order shipment

            $order = $this->orders_lib->getByID($order_id);
            if (empty($order) || $order->user_id != $this->user->account_id) {
                $this->data['json'] = array('error' => 'Invalid Request');
            } elseif ($order->fulfillment_status != 'new') {
                $this->data['json'] = array('error' => 'Order is already booked');
            } else {
                //process order for shipment
                if (!$this->orders_lib->processOrderShipment($order_id, $courier_id, $this->user->account_id, $warehouse_id, $rto_warehouse_id, $essential_order)) {
                    $this->data['json'] = array('error' => $this->orders_lib->get_error());
                } else {
                    $this->data['json'] = array('success' => 'booked');
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function bulk_ship()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'rto_warehouse_id',
                'label' => 'RTO Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
        );


        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            //check if user is verified
            $this->load->library('user_lib');

            $order_ids = $this->input->post('order_ids');
            $courier_id = $this->input->post('courier_id');
            $warehouse_id = $this->input->post('warehouse_id');
            $rto_warehouse_id = $this->input->post('rto_warehouse_id');
            $essential_order = ($this->input->post('essential_order')) ? $this->input->post('essential_order') : 0;

            if (!empty($order_ids)) {
                foreach ($order_ids as $order_id) {
                    if (!$this->orders_lib->processOrderShipment($order_id, $courier_id, $this->user->account_id, $warehouse_id, $rto_warehouse_id, $essential_order))
                        $this->session->set_flashdata('error', $this->orders_lib->get_error());
                }
            }
            $this->data['json'] = array('success' => 'booked');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function import()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );
        $collectable_err = [];
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
                // Load CSV reader library
                $this->load->library('csvreader');
                // Parse data from CSV file
                $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('orders/all', true);
                }
                foreach ($csvData as $row_key => $row) {
                    if (!$this->validate_upload_data($row)) {
                        $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                        redirect('orders/all', true);
                    }
                }

                foreach ($csvData as $row_key_2 => $row2) {

                    $order_id = false;
                    $payment_type = strtolower($row2['Payment Type']);
                    if ($payment_type == 'cod') {
                        $payment_type = 'COD';
                    } else {
                        $payment_type = 'prepaid';
                    }

                    if($payment_type == 'prepaid' && $row2['COD Collectable Amount'] > 0){
                        $collectable_err[] = 'Collectable amount should be zero in case of prepaid';
                        continue;
                    }

                    $products = array();
                    $order_total = 0;

                    for ($i = 1; $i <= 3; $i++) {
                        if (!empty($row2["Product({$i})"])) {
                            $products[] = array(
                                'product_name' => $row2["Product({$i})"],
                                'product_sku' => $row2["SKU({$i})"],
                                'product_qty' => $row2["Quantity({$i})"],
                                'product_price' => $row2["Total Price({$i})"],
                            );
                            // $order_total += $row2["Quantity({$i})"] * $row2["Price({$i})"];
                            $order_total += $row2["Total Price({$i})"];
                          
                        }
                    }

                    $collectibleAmount = 0;
                    if (strtolower($payment_type) == 'cod') {
                        $collectibleAmount = $order_total +  $row2["Shipping Charges"] + $row2["COD Charges"] - $row2["Discount"];
                    }

                    $order_total = $order_total +  $row2["Shipping Charges"] + $row2["COD Charges"] - $row2["Discount"];

                  
                    $save_order = array(
                        'user_id' => $this->user->account_id,
                        'order_id' => $row2['Order ID'],
                        'order_date' => time(),
                        'order_amount' => $order_total,
                        'order_payment_type' => $payment_type,
                        'shipping_fname' => $row2['First Name'],
                        'shipping_lname' => $row2['Last Name'],
                        'shipping_address' => $row2['Address 1'],
                        'shipping_address_2' => $row2['Address 2'],
                        'shipping_phone' => $row2['Phone'],
                        'alternate_phone' => $row2['Alternate phone'],
                        'shipping_city' => $row2['City'],
                        'shipping_state' => $row2['State'],
                        'shipping_country' => 'India',
                        'shipping_zip' => $row2['Pincode'],
                        'package_weight' => (floor($row2['Weight(gm)'] / 500) >= 1) ? $row2['Weight(gm)'] : 500,
                        'package_length' => $row2['Length(cm)'],
                        'package_height' => $row2['Height(cm)'],
                        'package_breadth' => $row2['Breadth(cm)'],
                        'shipping_charges' => $row2['Shipping Charges'],
                        'cod_charges' => $row2['COD Charges'],
                        'discount' => $row2['Discount'],
                        'collectable_amount' => !empty($row2['COD Collectable Amount']) ? $row2['COD Collectable Amount'] : $collectibleAmount,
                        'applied_tags' => !empty($row2['Tags']) ? $row2['Tags'] : ''
                    );

                    if (!empty($row2['ID'])) {
                        $order = $this->orders_lib->getByID($row2['ID']);

                        if (empty($order) || $order->user_id != $this->user->account_id || $order->fulfillment_status != 'new')
                            continue;

                        $save_order['order_date'] = $order->order_date;

                        $this->orders_lib->update($row2['ID'], $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($row2['ID']);
                        $order_id = $row2['ID'];
                    } else {
                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insertOrder($save_order);
                    }

                    foreach ($products as $product) {
                        $product['order_id'] = $order_id;
                        $this->orders_lib->insertProduct($product);
                    }
                }

                if (count($collectable_err) > 0) {
                    $this->session->set_flashdata('error', 'Collectable amount should be zero in case of prepaid.' );
                }
                else{
                    $this->session->set_flashdata('success', 'Import Successfull');
                }
                // die();
                redirect('orders/all', true);
            }
        } else {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('orders/all', true);
        }
    }



    private function validate_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'ID',
                'label' => 'ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Order ID',
                'label' => 'Order ID',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Payment Type',
                'label' => 'Payment Type',
                'rules' => 'trim|required|in_list[prepaid,Prepaid,PREPAID,COD,cod,Cod]',
            ),
            array(
                'field' => 'Tags',
                'label' => 'Tags',
                'rules' => 'trim|max_length[200]',
            ),
            array(
                'field' => 'First Name',
                'label' => 'First Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Last Name',
                'label' => 'Last Name',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Address 1',
                'label' => 'Address 1',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Address 2',
                'label' => 'Address 2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Phone',
                'label' => 'Phone',
                'rules' => 'trim|required|exact_length[10]',
            ),
            array(
                'field' => 'Alternate phone',
                'label' => 'Alternate phone',
                'rules' => 'trim|exact_length[10]',
            ),
            array(
                'field' => 'City',
                'label' => 'City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'State',
                'label' => 'State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'Weight(gm)',
                'label' => 'Weight(gm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Length(cm)',
                'label' => 'Length(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Height(cm)',
                'label' => 'Height(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Breadth(cm)',
                'label' => 'Breadth(cm)',
                'rules' => 'trim|numeric',
            ),

            array(
                'field' => 'Shipping Charges',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'COD Charges',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Discount',
                'label' => 'Discount',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Product(1)',
                'label' => 'Product(1)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'SKU(1)',
                'label' => 'SKU(1)',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Total Price(1)',
                'label' => 'Total Price(1)',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'Quantity(1)',
                'label' => 'Quanitity(1)',
                'rules' => 'trim|required|numeric',
            ),
        );



        for ($i = 2; $i <= 3; $i++) {
            if (!empty($data["Product({$i})"]) || !empty($data["SKU({$i})"]) || !empty($data["Price({$i})"]) || !empty($data["Quanitity({$i})"])) {
                $config[] =  array(
                    'field' => "Product({$i})",
                    'label' => "Product({$i})",
                    'rules' => 'trim|required',
                );
                $config[] = array(
                    'field' => "SKU({$i})",
                    'label' => "SKU({$i})",
                    'rules' => 'trim',
                );
                $config[] = array(
                    'field' => "Total Price({$i})",
                    'label' => "Total Price({$i})",
                    'rules' => 'trim|required|numeric',
                );
                $config[] = array(
                    'field' => "Quantity({$i})",
                    'label' => "Quanitity({$i})",
                    'rules' => 'trim|required|numeric',
                );
            }
        }



        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }

    function validate_order_date($date = false)
    {
        if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $date)) {
            return true;
        } else {
            $this->form_validation->set_message('validate_order_date', 'Order date format should be YYYY-MM-DD.');
            return false;
        }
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

    function import_reverse()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importreverseFile',
                'label' => 'Import Reverse File',
                'rules' => 'callback_file_check_reverse'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if (is_uploaded_file($_FILES['importreverseFile']['tmp_name'])) {
                // Load CSV reader library
                $this->load->library('csvreader');
                // Parse data from CSV file
                $csvData = $this->csvreader->parse_csv($_FILES['importreverseFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('orders/all', true);
                }
                foreach ($csvData as $row_key => $row) {
                    if (!$this->validate_reverse_upload_data($row)) {
                        $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                        redirect('orders/all', true);
                    }
                }

                foreach ($csvData as $row_key_2 => $row2) {

                    $order_id = false;
                    $payment_type = strtolower($row2['Payment Type']);
                    $QC_check = strtolower($row2['QC Check']);
                    $Usage = strtolower($row2['Usage']);
                    $Damage = strtolower($row2['Damage']);
                    $Brand_Check = strtolower($row2['Brand Check']);
                    $name_value = strtolower($row2['Brand Name']);
                    $Product_Size = strtolower($row2['Product Size']);
                    $size_value = strtolower($row2['Product Size Value']);
                    $Product_Colour = strtolower($row2['Product Colour']);
                    $color_value = strtolower($row2['Product Colour Value']);
                    if ($payment_type == 'Reverse') {
                        $payment_type = 'reverse';
                    } elseif ($payment_type == 'REVERSE') {
                        $payment_type = 'reverse';
                    } else {
                        $payment_type = 'reverse';
                    }

                    if ($QC_check == 'yes') {
                        $QC_check = '1';
                    } else {
                        $QC_check = '0';
                    }


                    if ($Usage == 'yes') {
                        $Usage = '1';
                    } else {
                        $Usage = '0';
                    }
                    if ($Damage == 'yes') {
                        $Damage = '1';
                    } else {
                        $Damage = '0';
                    }
                    if ($Brand_Check == 'yes') {
                        $Brand_Check = '1';
                    } else {
                        $Brand_Check = '0';
                    }
                    if ($Product_Size == 'yes') {
                        $Product_Size = '1';
                    } else {
                        $Product_Size = '0';
                    }
                    if ($Product_Colour == 'yes') {
                        $Product_Colour = '1';
                    } else {
                        $Product_Colour = '0';
                    }

                    $products = array();
                    $order_total = 0;

                    $order_total = $row2["Quantity"] * $row2["Price"];

                    $save_order = array(
                        'user_id' => $this->user->account_id,
                        'order_id' => 'R-' . '' . $row2['Order ID'],
                        'order_date' => time(),
                        'order_amount' => $order_total,
                        'order_payment_type' => $payment_type,
                        'shipping_fname' => $row2['First Name'],
                        'shipping_lname' => $row2['Last Name'],
                        'shipping_address' => $row2['Address 1'],
                        'shipping_address_2' => $row2['Address 2'],
                        'shipping_phone' => $row2['Phone'],
                        'alternate_phone' => $row2['Alternate phone'],
                        'shipping_city' => $row2['City'],
                        'shipping_state' => $row2['State'],
                        'shipping_country' => 'India',
                        'shipping_zip' => $row2['Pincode'],
                        'package_weight' => (floor($row2['Weight(gm)'] / 500) >= 1) ? $row2['Weight(gm)'] : 500,
                        'package_length' => $row2['Length(cm)'],
                        'package_height' => $row2['Height(cm)'],
                        'package_breadth' => $row2['Breadth(cm)'],
                        'applied_tags' => !empty($row2['Tags']) ? $row2['Tags'] : '',
                        'qccheck'       => $QC_check,
                    );

                    if (!empty($row2['ID'])) {
                        $order = $this->orders_lib->getByID($row2['ID']);

                        if (empty($order) || $order->user_id != $this->user->account_id || $order->fulfillment_status != 'new')
                            continue;

                        $save_order['order_date'] = $order->order_date;

                        $this->orders_lib->update($row2['ID'], $save_order);

                        //delte existing products for this order
                        $this->orders_lib->deleteOrderProduct($row2['ID']);
                        $order_id = $row2['ID'];
                    } else {
                        //insert the product and get the order ID
                        $order_id = $this->orders_lib->insert_reverse_Order($save_order);
                    }
                    $products = array(
                        'order_id'      => $order_id,
                        'product_name'  => $row2["Product"],
                        'product_qty'   => $row2["Quantity"],
                        'product_price' => $row2["Price"],
                        'categories'    => $row2["Categories"],
                        'product_usage' => $Usage,
                        'product_damage' => $Damage,
                        'brandname'     => $Brand_Check,
                        'brand_name_text' => $name_value,
                        'productsize'   => $Product_Size,
                        'product_size_text' => $size_value,
                        'productcolor'  => $Product_Colour,
                        'product_color_text' => $color_value,
                        'product_img_1' => $row2["Image1"],
                        'product_img_2' => $row2["Image2"],
                        'product_img_3' => $row2["Image3"],
                        'product_img_4' => $row2["Image4"],
                    );
                    $this->orders_lib->bulk_insert_reverse_Product($products);
                }

                $this->session->set_flashdata('success', 'Import Successfull');
                redirect('orders/all', true);
            }
        } else {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('orders/all', true);
        }
    }

    private function validate_reverse_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'ID',
                'label' => 'ID',
                'rules' => 'trim|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Order ID',
                'label' => 'Order ID',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Payment Type',
                'label' => 'Payment Type',
                'rules' => 'trim|required|in_list[reverse,REVERSE,Reverse]',
            ),
            array(
                'field' => 'Tags',
                'label' => 'Tags',
                'rules' => 'trim|max_length[200]',
            ),
            array(
                'field' => 'First Name',
                'label' => 'First Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Last Name',
                'label' => 'Last Name',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Address 1',
                'label' => 'Address 1',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Address 2',
                'label' => 'Address 2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Phone',
                'label' => 'Phone',
                'rules' => 'trim|required|exact_length[10]',
            ),
            array(
                'field' => 'Alternate phone',
                'label' => 'Phone',
                'rules' => 'trim|exact_length[10]',
            ),
            array(
                'field' => 'City',
                'label' => 'City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'State',
                'label' => 'State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'Weight(gm)',
                'label' => 'Weight(gm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Length(cm)',
                'label' => 'Length(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Height(cm)',
                'label' => 'Height(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Breadth(cm)',
                'label' => 'Breadth(cm)',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'Categories',
                'label' => 'Categories',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Product',
                'label' => 'Product',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Price',
                'label' => 'Price',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'Usage',
                'label' => 'Usage',
                'rules' => 'trim|required|in_list[yes,YES,Yes,no,NO,No]',
            ),
            array(
                'field' => 'Damage',
                'label' => 'Damage',
                'rules' => 'trim|required|in_list[yes,YES,Yes,no,NO,No]',
            ),
            array(
                'field' => 'Brand Check',
                'label' => 'Brand check',
                'rules' => 'trim|required|in_list[yes,YES,Yes,no,NO,No]',
            ),
            array(
                'field' => 'Product Size',
                'label' => 'Product Size',
                'rules' => 'trim|required|in_list[yes,YES,Yes,no,NO,No]',
            ),
            array(
                'field' => 'Product Colour',
                'label' => 'Product Colour',
                'rules' => 'trim|required|in_list[yes,YES,Yes,no,NO,No]',
            ),
            array(
                'field' => 'Image1',
                'label' => 'Image1',
                'rules' => 'trim|required|callback_valid_url',
            ),
            array(
                'field' => 'Image2',
                'label' => 'Image2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Image3',
                'label' => 'Image3',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Image4',
                'label' => 'Image4',
                'rules' => 'trim',
            ),
        );
        if ($this->input->post('QC Check') == 'yes' || $this->input->post('QC Check') == 'Yes' || $this->input->post('QC Check') == 'YES') {
            $config[] = array(
                'field' => 'Quantity',
                'label' => 'Quanitity',
                'rules' => 'trim|required|numeric|in_list[1]',
            );
        }
        if ($this->input->post('Brand Check') == 'yes' || $this->input->post('Brand Check') == 'Yes' || $this->input->post('Brand Check') == 'YES') {
            $config[] = array(
                'field' => 'Brand Name',
                'label' => 'Brand Name',
                'rules' => 'trim|required',
            );
        }
        if ($this->input->post('Product Size') == 'yes' || $this->input->post('Product Size') == 'Yes' || $this->input->post('Product Size') == 'YES') {
            $config[] = array(
                'field' => 'Product Size Value',
                'label' => 'Product Size Value',
                'rules' => 'trim|required',
            );
        }
        if ($this->input->post('Product Colour') == 'yes' || $this->input->post('Product Colour') == 'Yes' || $this->input->post('Product Colour') == 'YES') {
            $config[] = array(
                'field' => 'Product Colour Value',
                'label' => 'Product Colour Value',
                'rules' => 'trim|required',
            );
        }
        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }

    function valid_url($Image1)
    {

        $pattern = "/^(http|https|ftp):\/\/([A-Z0-9][A-Z0-9_-]*(?:\.[A-Z0-9][A-Z0-9_-]*)+):?(\d+)?\/?/i";
        if (!preg_match($pattern, $Image1)) {
            return FALSE;
        }
        return TRUE;
    }

    function file_check_reverse()
    {
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (isset($_FILES['importreverseFile']['name']) && $_FILES['importreverseFile']['name'] != "") {
            $mime = get_mime_by_extension($_FILES['importreverseFile']['name']);
            $fileAr = explode('.', $_FILES['importreverseFile']['name']);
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

    function create($id = false, $clone = false)
    {

        $this->data['order_type'] = 'new';

        if ($clone == 'clone') {
            $clone = true;
        } else
            $clone = false;

        if ($id) {
            $order = $this->orders_lib->getByID($id);
            if (empty($order) || $order->user_id != $this->user->account_id) {
                $this->session->set_flashdata('error', 'Not Found');
                redirect('orders/all', true);
            }

            if ($order->fulfillment_status != 'new' && !$clone) {
                $this->session->set_flashdata('error', 'Order is not editable');
                redirect('orders/all', true);
            }
            $this->data['order'] = $order;
            //get order products

            $products = $this->orders_lib->getOrderProducts($order->id);
            $this->data['product'] = $products;
            $this->data['order_id'] = $id;
        }

        $this->data['clone'] = $clone;

        if ($id && !$clone)
            $this->data['order_type'] = 'edit';


        $this->createUpdateOrder();
    }

    function reverse_create($id = false, $clone = false)
    {
        $ordercategories = $this->orders_lib->getOrdercategories();
        $this->data['order_type'] = 'new';
        if ($clone == 'clone') {
            $clone = true;
        } else
            $clone = false;
        if ($id) {
            $order = $this->orders_lib->getByID($id);
            if (empty($order) || $order->user_id != $this->user->account_id) {
                $this->session->set_flashdata('error', 'Not Found');
                redirect('orders/all', true);
            }

            if ($order->fulfillment_status != 'new' && !$clone) {
                $this->session->set_flashdata('error', 'Order is not editable');
                redirect('orders/all', true);
            }
            $this->data['order'] = $order;
            $products = $this->orders_lib->getOrderreverseProducts($order->id);
            $this->data['product'] = $products;
            $this->data['order_id'] = $id;
        }
        $this->data['clone'] = $clone;
        if ($id && !$clone)
            $this->data['order_type'] = 'edit';
        $this->createreverseUpdateOrder();
    }

    function checkout_order($id = false)
    {

        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('orders/all', true);
        }

        $this->data['order_type'] = 'checkout';

        $this->load->library('apps/checkouts_lib');

        $checkout = $this->checkouts_lib->getByID($id);
        if (empty($checkout) || $checkout->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Not Found');
            redirect('orders/all', true);
        }

        $order = (object) array(
            'shipping_fname' => $checkout->shipping_fname,
            'shipping_lname' => $checkout->shipping_lname,
            'shipping_address' => $checkout->shipping_address,
            'shipping_address_2' => $checkout->shipping_address_2,
            'shipping_city' => $checkout->shipping_city,
            'shipping_state' => $checkout->shipping_state,
            'shipping_zip' => $checkout->shipping_zip,
            'shipping_phone' => $checkout->shipping_phone,
        );

        $this->data['order'] = $order;
        //get order products

        $checkout_poducts = $this->checkouts_lib->getCheckoutProducts($id);

        $this->data['product'] = $checkout_poducts;


        $this->createUpdateOrder();
    }

    private function createUpdateOrder()
    {

        $this->load->library('form_validation');

        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'payment_method',
                'label' => 'Payment Method',
                'rules' => 'trim|required|in_list[prepaid,COD,reverse]',
            ),
            array(
                'field' => 'name',
                'label' => 'Customer Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'address_1',
                'label' => 'Address 1',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'address_2',
                'label' => 'Address 2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'city',
                'label' => 'City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'state',
                'label' => 'State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'phone',
                'label' => 'Phone',
                'rules' => 'trim|required|exact_length[10]|numeric',
            ),
            array(
                'field' => 'alt_phone',
                'label' => 'Alternate Phone',
                'rules' => 'trim|exact_length[10]|numeric',
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'length',
                'label' => 'Length',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'height',
                'label' => 'Height',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'breadth',
                'label' => 'Breadth',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'shipping_charges',
                'label' => 'Shipping Charges',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'cod_charges',
                'label' => 'COD Charges',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'discount',
                'label' => 'Discount',
                'rules' => 'trim|numeric',
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {

            $save_product = array();
            $order_total = 0;
            $products = $this->input->post('products');
            foreach ($products as $product) {
                $save_product[] = array(
                    'product_name' => $product['product_name'],
                    'product_qty' => $product['product_qty'],
                    'product_sku' => $product['product_sku'],
                    'product_price' => $product['product_price'],
                );

                // $order_total += $product['product_qty'] * $product['product_price'];
                $order_total += $product['product_price'];
            }

            $order_id = isset($this->data['order_id']) ? $this->data['order_id']:'';
            $discount = $this->orders_lib->getdetailsbyID($order_id);
           
            // if(!empty($discount->db_discount) && $discount->db_discount > '0' || $this->input->post('discount') >= '0') // true
            // {
            //     if(!empty($discount->order_amount) &&  $discount->order_amount == '0' || empty($discount->order_amount))
            //     {
            //         $order_total = $order_total + $this->input->post('shipping_charges') + $this->input->post('cod_charges') - $this->input->post('discount');
            //     }
            //     else
            //     {
            //         if($discount->db_discount == $this->input->post('discount')) // true
            //         {
            //             $order_total = $discount->order_amount;
            //         }
            //         else
            //         {
            //             $order_total = $order_total + $this->input->post('shipping_charges') + $this->input->post('cod_charges') - $this->input->post('discount');
            //         }
            //     }
            // }
            // else
            // {
            //     $order_total = $discount->order_amount;
            // }

            $order_total = $order_total + $this->input->post('shipping_charges') + $this->input->post('cod_charges') - $this->input->post('discount');
           
            if(strtolower($this->input->post('payment_method')) == 'cod' && $this->input->post('collectable_amount') > $order_total){
                
                $this->session->set_flashdata('error', "Collectable amount should be less than or equal to order amount n");
                redirect('orders/view/' . $order_id, true);
                exit;
               
            }

            $collectibleAmount = 0;
            if(strtolower($this->input->post('payment_method')) == 'cod'){
                if($this->input->post('collectable_amount') > 0){
                   $collectibleAmount = $this->input->post('collectable_amount');
                }else{
                    $collectibleAmount = $order_total;
                }
            }
            
            $order_save = array(
                'order_id'           => $this->input->post('order_id'),
                'order_amount'       => $order_total,
                'order_payment_type' => $this->input->post('payment_method'),
                'shipping_fname'     => $this->input->post('name'),
                'shipping_lname'     => '',
                'shipping_address'   => $this->input->post('address_1'),
                'shipping_address_2' => $this->input->post('address_2'),
                'shipping_phone'     => $this->input->post('phone'),
                'alternate_phone'    => $this->input->post('alt_phone'),
                'shipping_city'      => $this->input->post('city'),
                'shipping_state'     => $this->input->post('state'),
                'shipping_country'   => 'India',
                'shipping_zip'       => $this->input->post('pincode'),
                'package_weight'     => (!empty($this->input->post('weight')) && floor($this->input->post('weight') / 500) >= 1) ? $this->input->post('weight') : 500,
                'package_length'     => $this->input->post('length'),
                'package_height'     => $this->input->post('height'),
                'package_breadth'    => $this->input->post('breadth'),
                'shipping_charges'   => $this->input->post('shipping_charges'),
                'cod_charges'        => $this->input->post('cod_charges'),
                'discount'           => $this->input->post('discount'),
                'collectable_amount' => $collectibleAmount,

            );
            switch ($this->data['order_type']) {
                case 'new':
                case 'checkout':
                    $order_save['user_id'] = $this->user->account_id;
                    $order_save['order_date'] = time();
                    //insert the product and get the order ID
                    $order_id = $this->orders_lib->insertOrder($order_save);
                    break;
                case 'edit':
                    $this->orders_lib->update($this->data['order_id'], $order_save);

                    //delte existing products for this order
                    $this->orders_lib->deleteOrderProduct($this->data['order_id']);
                    $order_id = $this->data['order_id'];
                    break;
                default:
            }


            foreach ($save_product as $single_product) {
                $single_product['order_id'] = $order_id;
                $this->orders_lib->insertProduct($single_product);
            }

            $this->session->set_flashdata('success', 'Order Saved');
            redirect('orders/view/' . $order_id, true);
        } else {
            $this->data['error'] = validation_errors();

            if (!empty($this->input->post('products')))
                $this->data['product'] = $this->input->post('products');
        }

        $this->layout('orders/create');
    }

    function upload_first_img()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['product_img_1']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'JPG');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/order_product';
            $upload_config['allowed_types'] = 'jpg|JPG|';
            $upload_config['encrypt_name'] = TRUE;
            $upload_config['file_name'] = time() . rand(1111, 9999);
            $upload_folder = "assets/order_product";
            $fileTempName = $_FILES['product_img_1']['tmp_name'];
            $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
            $file_info = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
            $this->data['json'] = array('success' => $file_info);
            $this->layout(false, 'json');
            return;
        } else {
            //$this->error = $this->upload->display_errors();
            $this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
            $this->layout(false, 'json');
            return;
        }
    }

    function upload_second_file()
    {
        $this->load->library('s3');
        $ext_2 = pathinfo($_FILES['product_img_2']['name'], PATHINFO_EXTENSION);
        $img_ext_chk_2 = array('jpg', 'JPG');
        if (in_array($ext_2, $img_ext_chk_2)) {
            $config['upload_path'] = 'assets/order_product/';
            $config['allowed_types'] = 'jpg|JPG';
            $config['encrypt_name'] = TRUE;
            $config['file_name'] = time() . rand(1111, 9999);
            $upload_folder = "assets/order_product";
            $fileTempName = $_FILES['product_img_2']['tmp_name'];
            $image_name = $config['file_name'] . '.' . strtolower($ext_2);
            $file_info2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
            $this->data['json'] = array('success' => $file_info2);
            $this->layout(false, 'json');
            return;
        } else {
            //$this->error = $this->upload->display_errors();
            $this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
            $this->layout(false, 'json');
            return;
        }
    }

    function upload_third_file()
    {
        $this->load->library('s3');
        $ext_3 = pathinfo($_FILES['product_img_3']['name'], PATHINFO_EXTENSION);
        $img_ext_chk_3 = array('jpg', 'JPG');
        if (in_array($ext_3, $img_ext_chk_3)) {
            $config['upload_path'] = 'assets/order_product/';
            $config['allowed_types'] = 'jpg|JPG';
            $config['encrypt_name'] = TRUE;
            $config['file_name'] = time() . rand(1111, 9999);
            $upload_folder = "assets/order_product";
            $fileTempName = $_FILES['product_img_3']['tmp_name'];
            $image_name = $config['file_name'] . '.' . strtolower($ext_3);
            $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
            $this->data['json'] = array('success' => $file_info3);
            $this->layout(false, 'json');
            return;
        } else {
            //$this->error = $this->upload->display_errors();
            $this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
            $this->layout(false, 'json');
            return;
        }
    }

    function upload_fourth_file()
    {
        $this->load->library('s3');
        $ext_4 = pathinfo($_FILES['product_img_4']['name'], PATHINFO_EXTENSION);
        $img_ext_chk_4 = array('jpg', 'JPG');
        if (in_array($ext_4, $img_ext_chk_4)) {
            $config['upload_path'] = 'assets/order_product/';
            $config['allowed_types'] = 'jpg|JPG';
            $config['encrypt_name'] = TRUE;
            $config['file_name'] = time() . rand(1111, 9999);
            $upload_folder = "assets/order_product";
            $fileTempName = $_FILES['product_img_4']['tmp_name'];
            $image_name = $config['file_name'] . '.' . strtolower($ext_4);
            $file_info4 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
            $this->data['json'] = array('success' => $file_info4);
            $this->layout(false, 'json');
            return;
        } else {
            //$this->error = $this->upload->display_errors();
            $this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
            $this->layout(false, 'json');
            return;
        }
    }

    private function createreverseUpdateOrder()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'name',
                'label' => 'Customer Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'address_1',
                'label' => 'Address 1',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'address_2',
                'label' => 'Address 2',
                'rules' => 'trim',
            ),
            array(
                'field' => 'city',
                'label' => 'City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'state',
                'label' => 'State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'phone',
                'label' => 'Phone',
                'rules' => 'trim|required|exact_length[10]|numeric',
            ),
            array(
                'field' => 'alt_phone',
                'label' => 'Alternate Phone',
                'rules' => 'trim|exact_length[10]|numeric',
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'length',
                'label' => 'Length',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'height',
                'label' => 'Height',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'breadth',
                'label' => 'Breadth',
                'rules' => 'trim|numeric',
            ),
            array(
                'field' => 'categories',
                'label' => 'Categories',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'product_name',
                'label' => 'Product Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'product_amount',
                'label' => 'Product Amount',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'uploadedimage',
                'label' => 'Product Image',
                'rules' => 'trim|required',
            ),
        );
        if ($this->input->post('qccheck') == '1') {
            $product_usage =  $this->input->post('product_usage');
            $product_damage =  $this->input->post('product_damage');
            $product_brandname =  $this->input->post('brandname');

            $config[] = array(
                'field' => 'product_qty',
                'label' => 'Product Quantity',
                'rules' => 'trim|required|in_list[1]',
            );
            if ($product_brandname == '1') {
                $brandnametype = $this->input->post('brandnametype');
                $config[] = array(
                    'field' => 'brandnametype',
                    'label' => 'Brand Name',
                    'rules' => 'trim|required'
                );
            } else {
                $brandnametype = "";
            }
            $product_productsize =  $this->input->post('productsize');
            if ($product_productsize == '1') {
                $productsizetype = $this->input->post('productsizetype');
                $config[] = array(
                    'field' => 'productsizetype',
                    'label' => 'Product Size',
                    'rules' => 'trim|required'
                );
            } else {
                $productsizetype = "";
            }
            $product_productcolor =  $this->input->post('productcolor');
            if ($product_productcolor == '1') {
                $productcolourtype = $this->input->post('productcolourtype');
                $config[] = array(
                    'field' => 'productcolourtype',
                    'label' => 'Brand Name',
                    'rules' => 'trim|required'
                );
            } else {
                $productcolourtype = "";
            }
        } else {
            $product_usage =  '0';
            $product_damage =  '0';
            $product_brandname =  '0';
            $product_productsize =  '0';
            $product_productcolor =  '0';
            $productcolourtype = "0";
            $productsizetype = "0";
            $brandnametype = "0";
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $order_total = 0;
            $order_total = $this->input->post('product_qty') * $this->input->post('product_amount');
            $order_save = array(
                'order_id' => 'R-' . '' . $this->input->post('order_id'),
                'order_amount' => $order_total,
                'order_payment_type' => 'reverse',
                'shipping_fname' => $this->input->post('name'),
                'shipping_lname' => '',
                'shipping_address' => $this->input->post('address_1'),
                'shipping_address_2' => $this->input->post('address_2'),
                'shipping_phone' => $this->input->post('phone'),
                'alternate_phone' => $this->input->post('alternate_phone'),
                'shipping_city' => $this->input->post('city'),
                'shipping_state' => $this->input->post('state'),
                'shipping_country' => 'India',
                'shipping_zip' => $this->input->post('pincode'),
                'package_weight' => (!empty($this->input->post('weight')) && floor($this->input->post('weight') / 500) >= 1) ? $this->input->post('weight') : 500,
                'package_length' => $this->input->post('length'),
                'package_height' => $this->input->post('height'),
                'package_breadth' => $this->input->post('breadth'),
                'qccheck' => !empty($this->input->post('qccheck') == '1') ? 1 : 0
            );
            //pr($this->data['order_type']);die;
            switch ($this->data['order_type']) {
                case 'new':
                case 'checkout':
                    $order_save['user_id'] = $this->user->account_id;
                    $order_save['order_date'] = time();
                    //insert the product and get the order ID
                    $order_id =  $this->orders_lib->insertReverseOrder($order_save);
                    $save_product = array(
                        'order_id ' => $order_id,
                        'categories' => $this->input->post('categories'),
                        'product_name' => $this->input->post('product_name'),
                        'product_qty' => $this->input->post('product_qty'),
                        'product_price' => $this->input->post('product_amount'),
                        'product_amount' => $this->input->post('product_amount'),
                        'product_usage' => $product_usage,
                        'product_damage' => $product_damage,
                        'brandname' => $product_brandname,
                        'brand_name_text' => $brandnametype,
                        'productsize' => $product_productsize,
                        'product_size_text' => $productsizetype,
                        'productcolor' => $product_productcolor,
                        'product_color_text	' => $productcolourtype,
                        'product_img_1' => $this->input->post('uploadedimage'),
                        'product_img_2' => $this->input->post('uploadedimage_2'),
                        'product_img_3' => $this->input->post('uploadedimage_3'),
                        'product_img_4' => $this->input->post('uploadedimage_4'),
                    );
                    //pr($save_product);die;
                    $this->orders_lib->insertreverseProduct($save_product);
                    break;
                case 'edit':
                    $save_product = array(
                        'order_id ' => $this->data['order_id'],
                        'categories' => $this->input->post('categories'),
                        'product_name' => $this->input->post('product_name'),
                        'product_qty' => $this->input->post('product_qty'),
                        'product_price' => $this->input->post('product_amount'),
                        'product_amount' => $this->input->post('product_amount'),
                        'product_usage' => $product_usage,
                        'product_damage' => $product_damage,
                        'brandname' => $product_brandname,
                        'brand_name_text' => $brandnametype,
                        'productsize' => $product_productsize,
                        'product_size_text' => $productsizetype,
                        'productcolor' => $product_productcolor,
                        'product_color_text	' => $productcolourtype,
                        'product_img_1' => $this->input->post('uploadedimage'),
                        'product_img_2' => $this->input->post('uploadedimage_2'),
                        'product_img_3' => $this->input->post('uploadedimage_3'),
                        'product_img_4' => $this->input->post('uploadedimage_4'),
                    );
                    $this->orders_lib->updatereverseorder($this->data['order_id'], $order_save);
                    $this->orders_lib->updatereverseproduct($this->data['order_id'], $save_product);
                    //$this->orders_lib->deleteOrderProduct($this->data['order_id']);
                    $order_id = $this->data['order_id'];
                    break;
                default:
            }
            $this->session->set_flashdata('success', 'Order Saved');
            redirect('orders/view/' . $order_id, true);
        } else {
            $this->data['error'] = validation_errors();

            if (!empty($this->input->post('products')))
                $this->data['product'] = $this->input->post('products');
        }
        $this->layout('orders/reverse_create');
    }

    function refresh()
    {
        $this->load->library('channels_lib');
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id);
       
        if (!empty($channels)) {
            foreach ($channels as $channel) {
                if(in_array($channel->channel, ['woocommerce','shopify','amazon']))
                   do_action("channels.refreshOrders_{$channel->channel}", $channel->id);
                else    
                    do_action('channels.refreshOrders', $channel->id);
            }
        }
        
        $this->data['json'] = array('success' => 'Refresh request received.');
        $this->layout(false, 'json');
    }

    function add_edit_segment($id = false)
    {
        $edit_data = false;

        if ($id) {
            $edit_data = $this->segment_lib->getByID($id);
            if (empty($edit_data) || $edit_data->user_id != $this->user->account_id) {
                $this->data['json'] = array('error' => 'Invalid Request');
                $this->layout(false, 'json');
                return;
            }
        }





        $this->data['edit_data'] = $edit_data;

        $this->layout('orders/segment_form', 'NONE');
    }

    function add_segment()
    {

        $this->load->library('segment_lib');
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Segment Name',
                'rules' => 'trim|required|max_length[20]'
            ),
            array(
                'field' => 'filter_id',
                'label' => 'Segment ID',
                'rules' => 'trim|numeric'
            ),
            array(
                'field' => 'filter[]',
                'label' => 'Rules',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'filter_type',
                'label' => 'Filter Type',
                'rules' => 'trim|required|in_list[or,and]'
            ),

        );


        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $name = strtolower($this->input->post('name'));
        $filter_id = $this->input->post('filter_id');
        $filters = $this->input->post('filter');
        $filter_type = $this->input->post('filter_type');

        $rules = array();


        foreach ($filters as $filter) {
            if (empty($filter['field']) || empty($filter['condition']) || empty($filter['value'])) {
                $this->data['json'] = array('error' => 'All fileds are required');
                $this->layout(false, 'json');
                return;
            }
            $rules[] = $filter;
        }


        $save = array(
            'filter_name' => $name,
            'filter_type' => $filter_type,
            'user_id' => $this->user->account_id,
            'conditions' => base64_encode(json_encode($rules)),
        );

        if ($filter_id) {
            $edit_data = $this->segment_lib->getByID($filter_id);
            if (empty($edit_data) || $edit_data->user_id != $this->user->account_id) {
                $this->data['json'] = array('error' => 'Invalid Request');
                $this->layout(false, 'json');
                return;
            }
            $this->segment_lib->update($filter_id, $save);
        } else {
            $this->segment_lib->create($save);
        }

        $this->data['json'] = array('success' => 'Segment created successfully');
        $this->layout(false, 'json');
        return;
    }

    function delete_segment()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'filter_id',
                'label' => 'Filter ID',
                'rules' => 'trim|numeric|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $filter_id = $this->input->post('filter_id');



        $filter_data = $this->segment_lib->getByID($filter_id);
        if (empty($filter_data) || $filter_data->user_id != $this->user->account_id) {
            $this->data['json'] = array('error' => 'Invalid Request');
            $this->layout(false, 'json');
            return;
        }

        $this->segment_lib->delete($filter_id);


        $this->data['json'] = array('success' => 'Record deleted successfully');
        $this->layout(false, 'json');
        return;
    }

    public function getcitystate()
    {
        $pincode = $this->input->post('pincode');
        $this->load->library('pincode_lib');
        $pin_code = $this->pincode_lib->get_citystate_ecom($pincode);
        if (!empty($pin_code)) {
            $arr['district'] = $pin_code['0']->city;
            $arr['state'] = $pin_code['0']->state_code;
            echo json_encode($arr);
        }
    }

    public function getForm()
    {
        $this->input->post('type');
        if ($this->input->post('type') == '1') {
            $this->load->view('orders/b2c');
        } else {
            $this->load->view('orders/b2b');
        }
    }

    function getBulkShipFranchise($warehouse_id = false)
    { 
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $courier_type = $this->input->get('courier_type');
        $order_id = $this->input->get('order_id');
        $this->load->library('orders_lib');
        $order=$this->orders_lib->getById($order_id);
       

     
        if (!$courier_type) {
            $this->data['error'] = 'Courier type is blank.';
            $this->layout('orders/bulk_ship_franchise_couriers', 'NONE');
            return;
        }
       
        $this->load->library('courier_lib');
        //get warehouse details
        $this->load->library('warehouse_lib');
        $this->load->library('warehousedrop_lib');
     
        $hub_details = $this->warehousedrop_lib->getUserhub($this->user->account_id);
       if(!empty($hub_details) && ($is_child_account==0)){
        $hubid=explode(',',$hub_details->hub_id);
        $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
       }
      
        $default_warehouse = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);
        if (!empty($default_warehouse))
            $warehouse_id = $default_warehouse->id;

        $warehouse = $this->warehouse_lib->getByID($warehouse_id);

        $this->data['selected_warehouse'] = $warehouse_id;

        //check user wallet balance
        $this->load->library('wallet_lib');

        if (!$this->wallet_lib->checkUserCanShip($this->user->account_id)) {
            $this->data['error'] = 'Wallet balance is low. Please recharge.';
            $this->layout('orders/bulk_ship_franchise_couriers', 'NONE');
            return;
        }

         // Used for TAT
        if (!$this->wallet_lib->checkUserByTatStatus($this->user->account_id)) {
            $this->data['error'] = $this->wallet_lib->getMessageBillingBlockStatus();
            $this->layout('orders/bulk_ship_franchise_couriers', 'NONE');
            return;
        }

        if (empty($warehouse)) {
            $this->data['error'] = 'Warehouse Details Missing';
            $this->layout('orders/bulk_ship_franchise_couriers', 'NONE');
            return;
        }


        $this->load->library('admin/franchise_lib');
        $couriers = $this->franchise_lib->getB2CCouriersByUserID($this->user->account_id,$courier_type);

        if ($courier_type != 'b2ch') {
            $couriers = apply_filters('order_ship.available_couriers', $couriers, $this->user->account_id);
        }

        if (empty($couriers)) {
            $this->data['error'] = 'Couriers Details Missing';
            $this->layout('orders/bulk_ship_franchise_couriers', 'NONE');
            return;
        }
        $this->data['couriers'] = $couriers;
        $this->data['order_id'] = $order_id;

        $warehouses = $this->warehouse_lib->getUserAllWarehouse($this->user->account_id, true);

        $this->data['warehouses'] = $warehouses;

        if($courier_type == 'b2ch'){
            $this->layout('orders/bulk_ship_b2ch_couriers', 'NONE');
        }else{
            $this->layout('orders/bulk_ship_franchise_couriers', 'NONE');
        }
      
    }


    function bulk_ship_franchise()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'rto_warehouse_id',
                'label' => 'RTO Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
        );


        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            //check if user is verified
            $this->load->library('user_lib');

            $order_ids = $this->input->post('order_ids');
            $courier_id = $this->input->post('courier_id');
            $warehouse_id = $this->input->post('warehouse_id');
            $rto_warehouse_id = $this->input->post('rto_warehouse_id');
            $essential_order = ($this->input->post('essential_order')) ? $this->input->post('essential_order') : 0;

            $rses = [
                'courier_id' => $courier_id,
                'user_id' => $this->user->account_id,
                'warehouse_id' => $warehouse_id,
                'rto_warehouse_id' => $rto_warehouse_id,
                'essential_order' => $essential_order,
            ];
            if (!empty($order_ids)) {
                foreach ($order_ids as $order_id) { // old fn processFranchiseOrderShipment
                    // do_action('bulkship.new', $order_id,$rses);
                    do_action('bulkship.bulk_ship', $order_id,$rses);

                    // if (!$this->orders_lib->franchiseOrderShipmentBulkOrders($order_id, $courier_id, $this->user->account_id, $warehouse_id, $rto_warehouse_id, $essential_order))
                    //     $this->session->set_flashdata('error', $this->orders_lib->get_error());
                }
            }
            $this->data['json'] = array('success' => 'booked');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function bulk_ship_franchise_dropoff()
    {
    
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'rto_warehouse_id',
                'label' => 'RTO Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'hub_phone_no',
                'label' => 'Phone no ',
                'rules' => 'trim|required|integer|min_length[10]|max_length[10]'
            ),
            array(
                'field' => 'hub_center_id',
                'label' => 'Hub Details',
                'rules' => 'trim|required'
            ),
        );


        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            //check if user is verified
            $this->load->library('user_lib');
            $order_ids = $this->input->post('order_ids');
            $courier_id = $this->input->post('courier_id');
            $hub_center_id = $this->input->post('hub_center_id');
            $hub_contact_name = $this->input->post('hub_contact_name');
            $hub_phone_no = $this->input->post('hub_phone_no');
            $warehouse_id = $this->input->post('warehouse_id');
            $rto_warehouse_id = $this->input->post('rto_warehouse_id');
            $essential_order = ($this->input->post('essential_order')) ? $this->input->post('essential_order') : 0;
            $hub_detail=[];
            $hub_detail=array(
                'hub_center_id'=>$hub_center_id,
                'hub_contact_name'=>$hub_contact_name,
                'hub_phone_no'=>$hub_phone_no
                );
             
            if (!empty($order_ids)) {
               foreach ($order_ids as $order_id) { 
                 if (!$this->orders_lib->franchiseOrderShipmentBulkOrdersdrop_off($order_id, $courier_id, $this->user->account_id, $warehouse_id, $rto_warehouse_id, $essential_order,$hub_detail))
                            $this->session->set_flashdata('error', $this->orders_lib->get_error());
                    }
             }
            $this->data['json'] = array('success' => 'booked');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }
    function consigner_add()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'consigner_id',
                'label' => 'Consignor ',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'order_id',
                'label' => 'Orders',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $order_id = $this->input->post('order_id');
        $consigner_id = $this->input->post('consigner_id');

        if (!empty($consigner_id) && !empty($order_id))
            $warehouse = $this->orders_lib->GetWareHouseIdByCusId($consigner_id);
            $exploreids = explode(",", $order_id);
        $save = array(
            'customer_id' => $consigner_id,
            'warehouse_id' => $warehouse->warehouse_id,
        );

        foreach ($exploreids as $id) {
            $this->orders_lib->update($id, $save);
        }
        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }


    //////// b2ch listing page /////////////

    function b2ch($page = 1, $order_type = 'ecom')
    {


        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $order_type = ($order_type && in_array($order_type, array('cargo'))) ? $order_type : 'ecom';
        $apply_filters['order_type'] = $order_type;

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['search_query'])) {
            $apply_filters['search_query'] = $filter['search_query'];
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


        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['fulfillment'])) {
            $apply_filters['fulfillment'] = $filter['fulfillment'];
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['segment_id'])) {
            $segment_id = $filter['segment_id'];
            $apply_filters['segment_id'] = $filter['segment_id'];
        } else {
            $apply_filters['segment_id'] = '';
            $segment_id = false;
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['channel_tags'])) {
            $apply_filters['channel_tags'] = $filter['channel_tags'];
        }


        $url_segment = $this->uri->segment(2);
        if ($url_segment == 'cargo') {
            $config["base_url"] = base_url('orders/cargo');
            $base_url = base_url('orders/cargo');
        } else {
            $config["base_url"] = base_url('orders/all');
            $base_url = base_url('orders/all');
        }

        $apply_filters = apply_filters('order_filters.apply_filter', $apply_filters, $apply_filters['segment_id'], $this->user->account_id);

        $total_row = $this->orders_lib->b2chCountByUserID($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => $base_url,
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
        $orders = $this->orders_lib->fetchB2chByUserID($this->user->account_id, $limit, $offset, $apply_filters);


        $status_orders = array();
        $status_order_count = $this->orders_lib->countB2chByUserIDStatusGrouped($this->user->account_id, $apply_filters);
        if (!empty($status_order_count))
            foreach ($status_order_count as $status_count) {
                $status_orders[strtolower($status_count->fulfillment_status)] = $status_count->total_count;
            }
        $this->load->library('channels_lib');
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id);
        $this->data['channels'] = $channels;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;

        $this->data['current_segment'] = $segment_id;

        $user_filters = array();
        $user_filters = apply_filters('order_filters.list', $user_filters, $this->user->account_id);

        $this->data['segments'] = $user_filters;

        //check ivr is enabled
        $ivr_enabled = apply_filters('ivr.orders_enabled', false, $this->user->account_id);

        $this->data['ivr_enabled'] = $ivr_enabled;

        $this->data['order_type'] = $order_type;

        //get user details
        $this->data['is_franchise'] = ($this->is_franchise == 'yes') ? 1 : 0;
        $this->load->library('customer_lib');

        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse($this->user->account_id);

        $this->data['user_id_seller']=$this->user->account_id;
       
        $this->layout('orders/b2ch-index');
    }

    
    function b2chexportCSV()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $order_type = (!empty($_GET['order_type']) && in_array($_GET['order_type'], array('cargo'))) ? $_GET['order_type'] : 'ecom';
        $apply_filters['order_type'] = $order_type;

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['order_ids'])) {
            $apply_filters['order_ids'] = array_map('trim', explode(',', $filter['order_ids']));
        }

       
        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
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

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        if (!empty($filter['fulfillment'])) {
            $apply_filters['fulfillment'] = $filter['fulfillment'];
        }

        if (!empty($filter['segment_id'])) {
            $apply_filters['segment_id'] = $filter['segment_id'];
        } else {
            $apply_filters['segment_id'] = '';
        }
        


        $this->data['filter'] = $filter;

        $apply_filters = apply_filters('order_filters.apply_filter', $apply_filters, $apply_filters['segment_id'], $this->user->account_id);

        $orders = $this->orders_lib->b2chexportByUserID($this->user->account_id, 10000, 0, $apply_filters);

        $all_orders = array();
        foreach ($orders as $order) {
            if (!array_key_exists($order->id, $all_orders)) {
                $all_orders[$order->id] = $order;
            }
            $all_orders[$order->id]->products[] = (object) array(
                'name' => $order->product_name,
                'qty' => $order->product_qty,
                'price' => $order->product_price,
                'sku' => $order->product_sku,
            );
        }


        $filename = 'Order_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("ID", "Order ID", "Order Date", "COD Collectable Amount",  "Order Amount", "Payment Type","Channel Tags", "Tags", "First Name", "Last Name", "Phone","Alternate Phone", "Address 1", "Address 2", "City", "State", "Country", "Pincode", "Weight(gm)", "Length(cm)", "Height(cm)", "Breadth(cm)", "Status", "Shipping Charges", "Discount", "SKU(1)", "Product(1)", "Quantity(1)", "Price(1)", "SKU(2)", "Product(2)", "Quantity(2)", "Price(2)", "SKU(3)", "Product(3)", "Quantity(3)", "Price(3)", "SKU(4)", "Product(4)", "Quantity(4)", "Price(4)", "SKU(5)", "Product(5)", "Quantity(5)", "Price(5)", "SKU(6)", "Product(6)", "Quantity(6)", "Price(6)", "SKU(7)", "Product(7)", "Quantity(7)", "Price(7)", "SKU(8)", "Product(8)", "Quantity(8)", "Price(8)", "SKU(9)", "Product(9)", "Quantity(9)", "Price(9)", "SKU(10)", "Product(10)", "Quantity(10)", "Price(10)");
        fputcsv($file, $header);
        foreach ($all_orders as $order) {
            
            $row = array(
                $order->id,
                $order->order_id,
                date('Y-m-d', $order->order_date),
                $order->collectable_amount,
                $order->order_amount,
                $order->order_payment_type,
                $order->order_tags,
                $order->applied_tags,
                $order->shipping_fname,
                $order->shipping_lname,
                $order->shipping_phone,
                $order->alternate_phone,
                $order->shipping_address,
                $order->shipping_address_2,
                $order->shipping_city,
                $order->shipping_state,
                $order->shipping_country,
                $order->shipping_zip,
                $order->package_weight,
                $order->package_length,
                $order->package_height,
                $order->package_breadth,
                ($order->fulfillment_status == 'new') ? 'Not Booked' : $order->fulfillment_status,
                $order->shipping_charges,
                $order->discount,
            );
            for ($i = 0; $i <= 9; $i++) {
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


    //  bulk ship b2ch below are ode  

    function bulk_ship_b2ch()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier ID',
                'rules' => 'trim|required|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'warehouse_id',
                'label' => 'Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
            array(
                'field' => 'rto_warehouse_id',
                'label' => 'RTO Warehouse',
                'rules' => 'trim|required|integer|min_length[1]|max_length[10]'
            ),
        );


        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            //check if user is verified
            $this->load->library('user_lib');

            $order_ids = $this->input->post('order_ids');
            $courier_id = $this->input->post('courier_id');
            $warehouse_id = $this->input->post('warehouse_id');
            $rto_warehouse_id = $this->input->post('rto_warehouse_id');
            $essential_order = ($this->input->post('essential_order')) ? $this->input->post('essential_order') : 0;

            if (!empty($order_ids)) {
                foreach ($order_ids as $order_id) { // old fn processFranchiseOrderShipment
                    if (!$this->orders_lib->b2chOrderShipmentBulkOrders($order_id, $courier_id, $this->user->account_id, $warehouse_id, $rto_warehouse_id, $essential_order))
                        $this->session->set_flashdata('error', $this->orders_lib->get_error());
                }
            }
            $this->data['json'] = array('success' => 'booked');
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }


    //Added By Simran Swati
   public  function cargo_import()
    {
        
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
         {
            if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
                // Load CSV reader library
                $this->load->library('csvreader');
                // Parse data from CSV file
                $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('orders/cargo', true);
                }

                foreach ($csvData as $row_key => $row) 
                {
                
                    if (!$this->validate_csv_upload_data($row)) {
                        $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                        redirect('orders/cargo', true);
                    }
                }
               
                
                $import_message_array = array();
                $warehouse_error =$consigner_id= [];
                $invoice_ebn_err = $invoice_ebn_expiry_err = [];
                $invoice_value_err=$gst_req_err=[];
                
                $orders = $products =$unique_order_id=$unique_invoice_no=$unique_product= $product_details = $unique_invoice = $invoices =$cargo_seller_save=$product_invoice_details= array();
                foreach ($csvData as $row_key_2 => $row2)
                 {
                    
                    if ($this->login_role == '1') {
                        $row2['Product Name (m)'] = !empty($row2['Product Name (m)']) ? $row2['Product Name (m)'] : '0';
                        $row2['Product HSN Code (m)'] = !empty($row2['Product HSN Code (m)']) ? $row2['Product HSN Code (m)'] : '0';
                        $row2['Product Price'] = !empty($row2['Product Price']) ? $row2['Product Price'] : 0;
                        $row2['Product Tax Rate (m)'] = !empty($row2['Product Tax Rate (m)']) ? $row2['Product Tax Rate (m)'] : 0;
                    }

                       $order_id_total= $row2['Order ID (m)'];
                       $order_total_data = $this->orders_lib->getByUserOrderID_orderid($this->user->account_id,$order_id_total);
                       
                       if(!empty($order_total_data)){
                        $order_id_row = [];
                        $order_id_row[] = $row2['Order ID (m)'];
                        continue;
                       }

                    $this->load->library('warehouse_lib');
                    if (strtolower($row2['Pickup From (m)']) == 'franchise') {
                        $is_exist = $this->warehouse_lib->getUserDefaultWarehouse($this->user->account_id);

                        if (empty($is_exist)) {
                            $warehouse_error[] = $row2['Order ID (m)'];
                            continue;
                        }
                        $warehouse_id = $is_exist->id;
                    }
                    $this->load->library('customer_lib');
                    

                    $cus_data = $this->customer_lib->getByUser($row2['Consigner Id (m)']);
                   
                    if (empty($cus_data)) {
                        $consigner_id[] = $row2['Order ID (m)'];
                        continue;
                    }
                    if (strtolower($row2['Pickup From (m)']) == 'consigner') {


                            $warehouse_id = $cus_data->warehouse_id;
                       
                    }
                    $cus_id = $cus_data->id;
                
                    $order_id = false;
                    $order_total = 0;

                    $row2['Consignee Address (m)'] = trim(preg_replace('/\s+/', ' ', str_replace(array("\r\n","\r","\n"), ' ', trim($row2['Consignee Address (m)']))));

                        if (!in_array($row2['Order ID (m)'], $unique_order_id)) {
                            array_push($unique_order_id,$row2['Order ID (m)']);
                          
                        $orders[$row2['Order ID (m)']] = array(
                        'order_id' => $row2['Order ID (m)'],
                        'order_payment_type' => $row2['Payment Type (m)'],
                        'shipping_fname' => $row2['Consignee Name  (m)'],
                        'shipping_address' => $row2['Consignee Address (m)'],
                        'shipping_phone' => $row2['Consignee Phone Number (m)'],
                        'shipping_city' => $row2['Consignee City (m)'],
                        'shipping_state' => $row2['Consignee State (m)'],
                        'shipping_country' => 'India',
                        'shipping_zip' => $row2['Consignee Pincode (m)'],
                        'shipping_gst_number' => (!empty($row2['Consignee GST Number'])) ? $row2['Consignee GST Number'] : '',
                        'warehouse_id'=>$warehouse_id,
                        'customer_id' => $cus_id,
                        'business_type' => 'b2b',
                    );
                   }
                   if (in_array($row2['Order ID (m)'], $unique_order_id)) {
                    $unique_invoice_array = array(
                        'order_id' => $row2['Order ID (m)'],
                        'invoice_number'    => $row2['Invoice Number (m)'],
                        );
    
                    $unique_invoice_id = md5(json_encode($unique_invoice_array));
                    if (!in_array($unique_invoice_id, $unique_invoice_no)) 
                        {
                        array_push($unique_invoice_no,$unique_invoice_id);  
                      $invoices[$row2['Order ID (m)']][] = array(
                        'invoice_number'    => $row2['Invoice Number (m)'],
                        'invoice_date'      => date('Y-m-d', strtotime($row2['Invoice Date (m)'])),
                        'invoice_value'     => $row2['Invoice Amount (m)'],
                        'ebill_number'      => $row2['EBN Number (m)'],
                        'ebill_expiry_date' => !empty($row2['EBN Expiry (m)']) ? date('Y-m-d', strtotime($row2['EBN Expiry (m)'])) : ''
                    );
              
                }
                }
                if (in_array($row2['Order ID (m)'], $unique_order_id)) {
                    $unique_product_order = array(
                        'order_id' => $row2['Order ID (m)'],
                        'invoice_number'    => $row2['Invoice Number (m)'],
                        'product_name'          => $row2['Product Name (m)'],
                        'product_hsn_code'      => $row2['Product HSN Code (m)'],
                        'product_length'        => $row2['Product Length(cm) (m)'],
                        'product_breadth'       => $row2['Product Breadth(cm) (m)'],
                        'product_height'        => $row2['Product Height(cm) (m)'],
                        'product_price'         => $row2['Product Price'],
                        'product_qty'           => $row2['No of boxes(m)'],
                        'product_sku'           => $row2['Product Name (m)'],
                        'product_weight'        => $row2['Product Weight(gm) (m)'],
                        'product_lbh_unit'      => 'cm',
                        'product_weight_unit'   => 'gram',
                        'product_tax_per'       => $row2['Product Tax Rate (m)'],
                        'product_price_total'   =>  $row2['No of boxes(m)'] * $row2['Product Price'],  //quantity*price
                        'product_weight_total'  =>  $row2['No of boxes(m)'] * $row2['Product Weight(gm) (m)'] //quantity*product weight
    
                        );
    
                    $unique_product_id = md5(json_encode($unique_product_order));
                   if (!in_array($unique_product_id, $unique_product)) { 
        
                        array_push($unique_product,$unique_product_id);
                        
                        $product = array(
                        'product_name'          => $row2['Product Name (m)'],
                        'product_hsn_code'      => $row2['Product HSN Code (m)'],
                        'product_length'        => $row2['Product Length(cm) (m)'],
                        'product_breadth'       => $row2['Product Breadth(cm) (m)'],
                        'product_height'        => $row2['Product Height(cm) (m)'],
                        'product_price'         => $row2['Product Price'],
                        'product_qty'           => $row2['No of boxes(m)'],
                        'product_sku'           => $row2['Product Name (m)'],
                        'product_weight'        => $row2['Product Weight(gm) (m)'],
                        'product_lbh_unit'      => 'cm',
                        'product_weight_unit'   => 'gram',
                        'product_tax_per'       => $row2['Product Tax Rate (m)'],
                        'product_price_total'   =>  $row2['No of boxes(m)'] * $row2['Product Price'],  //quantity*price
                        'product_weight_total'  =>  $row2['No of boxes(m)'] * $row2['Product Weight(gm) (m)'] //quantity*product weight

                        );
                       $products[$row2['Order ID (m)']][] = $product;
                    
                }
            }
               
                   
                
                }
            
            //   pr($orders);
            //   pr($products);
            //   pr($invoices);
            //  die();
                foreach ($orders as $key => $order) {
                    
                    $product_weight = !empty($products[$key]) ? array_sum(array_column($products[$key], 'product_weight_total')) : 500;

                    $no_of_invoices = !empty($invoices[$key]) ? count($invoices[$key]) : 1;

                    $order_amount = !empty($products[$key]) ? array_sum(array_column($products[$key], 'product_price_total')) : 0;

                    $no_of_boxes = !empty($products[$key]) ? array_sum(array_column($products[$key], 'product_qty')) : 1;

                    $invoice_value = !empty($invoices[$key]) ? array_sum(array_column($invoices[$key], 'invoice_value')) : 0;
                    $insert_order = true; 
                    //echo $invoice_value ;
                    //die();
                    
                    foreach($invoices[$key] as $inv_key => $single_invoice)
                    {
                        $inv_val='';
                       
                     foreach($invoices[$key][$inv_key] as $k=>$v)
                     {
                        
                        // if($k=='product_price_total')
                        // {
                        //     $order_value=$v;
                        // }
                       if($k=='invoice_value')
                       {
                        $inv_val=$v;
                       }
                        
                      //  echo $inv_val;
                        //echo $inv_val.'<br>';
                       // echo  $inv_val;

                       
                    //    if($order_value != $inv_val) {
                        
                    //     $insert_order = false;
                    //     $invoice_value_err[] = $order["order_id"];
                    //     continue;
                       
                    // }
                        if($inv_val > 49999 && $k=='ebill_number' && empty($v))
                        {
                           
                            $insert_order = false;  
                            $invoice_ebn_err[] = $order["order_id"];
                            continue;
                        }
                        if($inv_val > 49999 && $k=='ebill_expiry_date' && empty($v))
                        {
                            $insert_order = false;  
                            $invoice_ebn_expiry_err[] = $order["order_id"];
                            continue;
                        }
                        
                        if($inv_val > 49999 && empty($order['shipping_gst_number']) ) {
                            $insert_order = false;
                            $gst_req_err[] = $order["order_id"];
                            continue;
                        }
                    
                     }
                    }
                    
                    $order_save = array_merge($order, array(
                        'user_id'           => $this->user->account_id,
                        //'order_amount'      => $order_amount,
                        'order_amount'      => $invoice_value,
                        'order_date'        => time(),
                        'order_type'        => 'cargo',
                        'package_weight'    => $product_weight,
                        'no_of_invoices'    => $no_of_invoices,
                        'invoice_value'     => $invoice_value,
                        'no_of_boxes'       => $no_of_boxes
                    ));
                    $cus_data = $this->customer_lib->getByID($order['customer_id']);
                    $cargo_seller_save = array(
                        'user_id'               => $cus_data->parent_id,
                        'seller_name'           => $cus_data->fname,
                        'seller_company_name'   => $cus_data->fname,
                        'seller_address'        => $cus_data->address,
                        'seller_phone'          => $cus_data->phone,
                         'seller_email'          => $cus_data->email,
                        'seller_city'           => $cus_data->city,
                        'seller_state'          => $cus_data->state,
                        'seller_country'        => 'India',
                        'seller_pincode'        => $cus_data->pincode,
                        'seller_gst_number'     => $cus_data->gst_number
                    );
                    
                 
                    if($insert_order) {
                        $order_id = $this->orders_lib->insertimportOrder($order_save);
                        $cargo_seller=array_merge($cargo_seller_save,
                        array('order_id'=>$order_id));
                        $this->orders_lib->insertCargoSeller($cargo_seller);
                    }
                    
                    if(!empty($order_id)) {
                        $import_message_array[$order['order_id']] = "Success";

                        foreach ($products[$key] as $prod_key => $single_product) {
                            if($this->login_role == '1') {
                                unset($single_product['product_price_total']);
                                unset($single_product['product_weight_total']);
                            }
                            else
                            {
                                if(!empty($single_product['product_price_total']))
                                unset($single_product['product_price_total']);

                            if(!empty($single_product['product_weight_total']))
                                unset($single_product['product_weight_total']);
                            }
                            

                            $single_product['order_id'] = $order_id;
                            $order_product_id = $this->orders_lib->insertProduct($single_product);

                        }

                        foreach ($invoices[$key] as $inv_key => $single_invoice) {
                            $invoices[$key][$inv_key]['order_id'] = $order_id;

                            $this->orders_lib->insertInvoice($invoices[$key][$inv_key]);
                        }
                       } else {
                        
                        $import_message_array[$order['order_id']] = "Failed";
                        
                    }
                }
             

                if (!empty($order_id_row) && count($order_id_row) > 0) {
                    $this->session->set_flashdata('error', '<b> This Order Ids ' . implode(',', array_unique($order_id_row)) .'  Already Exists.' );
                }
                else
                if (count($warehouse_error) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($warehouse_error)) . '</b>  these Order Ids franchise warehouse not found.');
                }
                else
                if (count($consigner_id) > 0) {
                    $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($consigner_id)) . '</b>  these Order Ids franchise Consignor Id not found.');
                }
                else
                if (count($invoice_ebn_err) > 0) {
                $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_ebn_err)) . '</b>  these Order Ids EBN number required.');
               }
               else
               if (count($invoice_ebn_expiry_err) > 0) {
                $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_ebn_expiry_err)) . '</b>  these Order Ids EBN Expiry required.');
               }
               else
               if (count($invoice_value_err) > 0) {
                $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($invoice_value_err)) . '</b>  Mismatch Total Invoice Value.');
               }
               else
               if (count($gst_req_err) > 0) {
                $this->session->set_flashdata('error', '<b>' . implode(',', array_unique($gst_req_err)) . '</b>  GST Details Required invoice value greater than 49999.');
               }
               else
               {
                $this->session->set_flashdata('success', 'Cargo Order Import is Completed.');
               }
                redirect('orders/cargo', true);
            }
        } else {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('orders/cargo', true);
        }
    }

    function b2chview($id = false, $order_type = 'ecom')
    {

        $redirect_path = 'orders/b2ch';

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
        $shipping = $this->shipping_lib->getByOrderID($order->id, $order_type);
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

        //get order products
        $products = $this->orders_lib->getOrderProducts($order->id);

        if (empty($shipping)) {
            $pod_link = '';
        } else {
            $pod_link = $this->shipping_lib->getshippingDetails_link($shipping->id);
        }

        //pr($shipping->awb_number);die;
        $this->data['order'] = $order;
        $this->data['warehouse'] = $warehouse;
        $this->data['rtowarehouse'] = $rtowarehouse;
        $this->data['products'] = $products;
        $this->data['shipping'] = $shipping;
        $this->data['courier'] = $courier;
        $this->data['order_type'] = $order_type;
        $this->data['invoice'] = $invoice;
        $this->data['pod_links'] = $pod_link;
        $this->data['consigner'] = $consigner;

        $layout = 'orders/b2chview';

        $this->layout($layout);
    }

//Added By Simran Swati
    private function validate_csv_upload_data($data)
    {
        $this->form_validation->set_data($data);

        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');
        

        $config = array(
            
            array(
                'field' => 'Order ID (m)',
                'label' => 'Order ID (m)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consigner Id (m)',
                'label' => 'Consignor Id (m)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Payment Type (m)',
                'label' => 'Payment Type (m)',
                'rules' => 'trim|required|in_list[prepaid]',
            ),
            array(
                'field' => 'Pickup From (m)',
                'label' => 'Pickup From (m)',
                'rules' => 'trim|required|in_list[Franchise,Consigner]',
            ),
            // array(
            //     'field' => 'Consignee Company Name',
            //     'label' => 'Consignee Company Name',
            //     'rules' => 'trim',
            // ),
            
            array(
                'field' => 'Consignee Address (m)',
                'label' => 'Consignee Address (m)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Consignee Phone Number (m)',
                'label' => 'Consignee Phone Number (m)',
                'rules' => 'trim|required|exact_length[10]',
            ),
            array(
                'field' => 'Consignee City (m)',
                'label' => 'Consignee City (m)',
                'rules' => 'trim|required|regex_match[/^[][a-zA-Z@# ,().]+$/]',
            ),
            array(
                'field' => 'Consignee State (m)',
                'label' => 'Consignee State (m)',
                'rules' => 'trim|required|regex_match[/^[][a-zA-Z@# ,().]+$/]',
            ),
            array(
                'field' => 'Consignee Pincode (m)',
                'label' => 'Consignee Pincode (m)',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            array(
                'field' => 'Consignee GST Number',
                'label' => 'Consignee GST Number',
                'rules' => 'trim|alpha_numeric|exact_length[15]',
            ),
            
            array(
                'field' => 'Product Weight(gm) (m)',
                'label' => 'Product Weight(gm) (m)',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Product Length(cm) (m)',
                'label' => 'Product Length(cm) (m)',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Product Height(cm) (m)',
                'label' => 'Product Height(cm) (m)',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Product Breadth(cm) (m)',
                'label' => 'Product Breadth(cm) (m)',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Invoice Number (m)',
                'label' => 'Invoice Number (m)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Invoice Date (m)',
                'label' => 'Invoice Date (m)',
                //'rules' => 'trim|required|exact_length[10]',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Invoice Amount (m)',
                'label' => 'Invoice Amount (m)',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'EBN Number (m)',
                'label' => 'EBN Number (m)',
                'rules' => 'trim',
            ),
            array(
                'field' => 'EBN Expiry (m)',
                'label' => 'EBN Expiry (m)',
                'rules' => 'trim',
            )
        );

        if($this->login_role != '1')
        {
            $config = array(
            array(
                'field' => 'Product Name (m)',
                'label' => 'Product Name (m)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Product HSN Code (m)',
                'label' => 'Product HSN Code (m)',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'Product Price',
                'label' => 'Product Price',
                'rules' => 'trim|required|numeric|greater_than[0]',
            ),
            array(
                'field' => 'Product Tax Rate (m)',
                'label' => 'Product Tax Rate (m)',
                'rules' => 'trim|required|numeric|greater_than[0]',
            )
            );
        }
        else
        {
            $config = array(
            array(
                'field' => 'Product Name (m)',
                'label' => 'Product Name (m)',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Product HSN Code (m)',
                'label' => 'Product HSN Code (m)',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Product Price',
                'label' => 'Product Price',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Product Tax Rate (m)',
                'label' => 'Product Tax Rate (m)',
                'rules' => 'trim',
            ),
        );
        }


        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $this->form_validation->reset_validation();
            return true;
        } else {
            $this->data['error'] = validation_errors();
            $this->form_validation->reset_validation();
            return false;
        }
    }
  //==========================end by Simran Swati=======================  

}
