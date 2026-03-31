<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Billing extends User_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('payment_lib');
        $this->userHasAccess('billing');
        $this->load->library('cargo_plans_lib');
        $this->load->library('remittance_lib');
        //$this->output->enable_profiler(TRUE);
    }

    function index()
    {
        self::v();
    }

    function v($page = 'price_calculator', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'price_calculator':
                $inner_content = $this->price_calculator();
                break;
            case 'plan_users':
                $inner_content = $this->plan_users($page_no);
                break;
            case 'tariff_view_rate':
                $inner_content = $this->tariff_view_rate();
                break;
            case 'tariff_view_export':
                $inner_content = $this->tariff_export();
                break;
            case 'cod_remittance':
                $inner_content = $this->cod_remittance();
                break;
            case 'recharge_logs':
                $inner_content = $this->recharge_logs($page_no);
                break;
            case 'shipping_charges':
                $inner_content = $this->shipping_charges($page_no);
                break;
            case 'invoice':
                $inner_content = $this->invoice($page_no);
                break;
            case 'credit_notes':
                $inner_content = $this->credit_notes($page_no);
                break;
            case 'weight_reconciliation':
                $inner_content = $this->weight_reconciliation($page_no);
                break;
            case 'rate_calculate':
               $inner_content = $this->rate_calculate($page_no);
                break;
            case 'security_deposit_transaction':
                $inner_content = $this->security_deposit_transaction($page_no);
                break;    
            default:
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['is_franchise'] = $this->user->is_franchise;
        $this->data['login_role'] = $this->user->login_role;
        $this->data['view_page'] = $page;
        $this->layout('billing/view');
    }

    function weight_reconciliation($page = 1)
    {
        $this->load->library('weight_lib');
        $this->load->library('pricing_lib');

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();

        $this->data['couriers'] = $couriers;

        $this->data['dispute_time_limit'] = $this->config->item('weight_dispute_time_limit');
        $limit = 50;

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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }


        $total_row = $this->weight_lib->countWeightUploadHistory($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('billing/v/weight_reconciliation'),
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
        $history = $this->weight_lib->getWeightUploadHistory($this->user->account_id, $limit, $offset, $apply_filters);

        $this->data['records'] = $history;


        $this->data['filter'] = $filter;

        return $this->load->view('billing/pages/weight_reconciliation', $this->data, true);
    }


    function weight_rec_export()
    {
        $this->load->library('weight_lib');
        $this->load->library('pricing_lib');

        $this->data['dispute_time_limit'] = $this->config->item('weight_dispute_time_limit');
        $limit = 50;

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

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }

        $history = $this->weight_lib->getWeightUploadHistory($this->user->account_id, 10000, 0, $apply_filters);

        $filename = 'Weight_Reconciliation' . time() . rand(1111, 9999) . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Weight Applied Date", "Courier", "AWB Number", "Entered Weight", "Entered LxBxH", "Applied Weight", "Products");
        fputcsv($file, $header);
        foreach ($history as $his) {
            $row = array(
                date('Y-m-d', $his->weight_applied_date),
                ucwords($his->courier_name),
                $his->awb_number,
                ((!empty($his->package_weight)) ? $his->package_weight : '0') . 'g',
                ((!empty($his->package_length)) ? $his->package_length : '10') . 'x' . ((!empty($his->package_breadth)) ? $his->package_breadth : '10') . 'x' . ((!empty($his->package_height)) ? $his->package_height : '10'),
                $his->charged_weight . 'g',
                ucwords($his->product_name),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


    function invoice($page = 1)
    {

        $this->load->library('invoice_lib');
        $limit = 100;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $total_row = $this->invoice_lib->countInvoice($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('billing/v/invoice'),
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
        $invoices = $this->invoice_lib->fetchInvocie($this->user->account_id, $limit, $offset, $apply_filters);

        $this->data['invoices'] = $invoices;
        $this->data['filter'] = $filter;
        
        return $this->load->view('billing/pages/invoices', $this->data, true);
    }

    function credit_notes($page = 1)
    {
        $this->load->library('invoice_lib');
        $limit = 50;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $total_row = $this->invoice_lib->countCreditNotes($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('billing/v/credit_notes'),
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
        $invoices = $this->invoice_lib->fetchCreditNotes($this->user->account_id, $limit, $offset, $apply_filters);

        $this->data['invoices'] = $invoices;
        $this->data['filter'] = $filter;
        return $this->load->view('billing/pages/credit_notes', $this->data, true);
    }

    function price_calculator()
    {
        $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->account_id);
        if($user->is_franchise == 'yes' || $user->login_role == '1') {
            // $this->load->config('pricing');

            // $cargo_pricing_plans = $this->config->item('cargo_pricing_plans');
            // $this->data['plan'] = $cargo_pricing_plans;
            $this->load->library('franchise_plans_lib');

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($this->user->account_id);
            $plan_name=$user->franchise_pricing_plan;

            $plan_details = $this->franchise_plans_lib->getfranchisePlans($plan_name);
            $p_id = $plan_details[0]->id;
            
            $landing_price_list = $this->franchise_plans_lib->getTariffDetailsByPlanId($p_id);

            $this->data['tariffs'] = $landing_price_list;
            $hub_details=array();
            $this->load->library('warehousedrop_lib');
            $hub_details = $this->warehousedrop_lib->getUserhub($this->user->account_id);
            
           
            if(!empty($hub_details) && ($is_child_account==0)){   
            $hubid=explode(',',$hub_details->hub_id);
            $this->data['hubdetails'] = $this->warehousedrop_lib->gethubId($hubid);
            }

            // pr($this->data['plan'],1);

            return $this->load->view('billing/pages/price_calculator_franchise', $this->data, true);
        } else {
            $this->load->library('pricing_lib');
            $this->load->library('courier_lib');
            $couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

            $this->data['couriers'] = $couriers;
            $this->data['user'] = $user;

            $this->load->library('plans_lib');

            // $this->data['plan'] = $this->plans_lib->getPlanByName($user->pricing_plan);
            $this->data['plan'] = $this->plans_lib->getPlanBySellerIdName($this->user->account_id,$user->pricing_plan);
            return $this->load->view('billing/pages/price_calculator', $this->data, true);
        }
    }

    function rate_calculate()
    {
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->account_id);
        
            $this->load->library('pricing_lib');
            $this->load->library('courier_lib');
            $couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

            $this->data['couriers'] = $couriers;
            $this->data['user'] = $user;

            $this->load->library('plans_lib');

            // $this->data['plan'] = $this->plans_lib->getPlanByName($user->pricing_plan);
            $this->data['plan'] = $this->plans_lib->getPlanBySellerIdName($this->user->account_id,$user->pricing_plan);
            return $this->load->view('billing/pages/rate_calculator', $this->data, true);
        
    }

    
    function calculate_pricing()
    {
        $this->load->library('form_validation');

        $ecom=$this->input->post('order_type_user');
       if(!empty($ecom) &&$ecom=='cargo'){
        $config = array(
            array(
                'field' => 'origin',
                'label' => 'Origin Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'destination',
                'label' => 'Destination Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|required|numeric|greater_than[0]'
            ),
            
        );
        
       }
       else{
        $config = array(
            array(
                'field' => 'origin',
                'label' => 'Origin Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'destination',
                'label' => 'Destination Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric'
            ),
            array(
                'field' => 'weight',
                'label' => 'Weight',
                'rules' => 'trim|required|numeric|greater_than[0]'
            ),
            array(
                'field' => 'cod',
                'label' => 'COD',
                'rules' => 'trim|required|in_list[yes,no]'
            ),
        );
        if ($this->input->post('cod') == 'yes') {
            $config[] = array(
                'field' => 'cod_amount',
                'label' => 'COD Amount',
                'rules' => 'trim|required|numeric'
            );
        }
       }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($this->user->account_id);

            $origin = $this->input->post('origin');
            $destination = $this->input->post('destination');
            $weight = $this->input->post('weight') * 1000;
            $length = $this->input->post('length');
            $height = $this->input->post('height');
            $breadth = $this->input->post('breadth');

            $cod = $this->input->post('cod');
            if ($cod == 'yes') {
                $order_type = 'cod';
            } else {
                $order_type = 'prepaid';
            }
            $cod_amount = $this->input->post('cod_amount');

            $this->load->library('pricing_lib');

            $this->load->library('pincode_lib');
            $this->load->library('courier_lib');

            // if($user->is_franchise == 'no') {
           
            // $user_couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);
            // }
            $return = array();
            if($user->is_franchise == 'yes' || $user->login_role == '1') {

                $user_couriers = $this->courier_lib->userAvailableFranchiseCouriers($this->user->account_id, strtolower($ecom));
           
                $this->load->library('franchise_pincode_lib');
                $this->load->library('admin/cargo_pincode_lib');
                $ecom=$this->input->post('order_type_user');
                if($ecom=="ecom"){
                $couriers = $this->franchise_pincode_lib->getPincodeService($this->user->account_id, $destination, $order_type, strtolower($ecom));
                }
                else{
                     $couriers = $this->cargo_pincode_lib->getPincodeService($this->user->account_id, $destination, $order_type, strtolower($ecom));
                    
                }
                if (!empty($couriers) && $ecom=="ecom") { 
               
                    foreach ($couriers as $key => $courier) {
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$key]);
                            continue;
                        }
    
                        $pricing = new Pricing_lib();
                        $pricing->setFranchisePlan($user->franchise_pricing_plan);
                        $pricing->setPlan($user->pricing_plan);
                        $pricing->setCourier($courier->id);
                        $pricing->setOrigin($origin);
                        $pricing->setDestination($destination);
                        $pricing->setType($order_type);
                        $pricing->setAmount($cod_amount);
                        $pricing->setWeight($weight);
                        $pricing->setLength($length);
                        $pricing->setBreadth($breadth);
                        $pricing->setHeight($height);
                        $price = $pricing->calculateCost();
                        $courier->courier_charges = $price['courier_charges'];
                        $courier->cod_charges = $price['cod_charges'];
                        $courier->total_price = $price['total'];
                        $return[] = $courier;
                    }
                 
                    $this->data['json'] = array('success' => $return);
                }
              else  if (!empty($couriers) && $ecom=="cargo") { 
              
                $this->load->library('cargo_pricing_lib');
                    foreach ($couriers as $key => $courier) {
                        if (!array_key_exists($courier->id, $user_couriers)) {
                            unset($couriers[$key]);
                            continue;
                        }
                      
    
                            $pricing = new Cargo_pricing_lib();
                            $pricing->setPlan($user->cargo_pricing_plan);
                            $pricing->setCourier($courier->id);
                            $pricing->setOrderId($this->input->post());
                            $pricing->setOrigin($origin);
                            $pricing->setDestination($destination);
                            $pricing->setType($order_type);
                            $price = $pricing->calculateCost();
                      
                        $courier->courier_charges = $price['courier_charges'];
                        $courier->cod_charges = $price['cod_charges'];
                        $courier->total_price = $price['total'];
                        $courier->cargo_charges = $price['cargo_charges1'];
                        
                        $return[] = $courier;
                    }
                   
                    $this->data['json'] = array('success' => $return);
                }
                
                else {
                    $this->data['json'] = array('error' => 'Delivery pincode is not serviceable');
                }
           
            }
            
            else{
           
            $user_couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);
            $couriers = $this->pincode_lib->getPincodeService($destination,$order_type);
            if (!empty($couriers)) { //get courier price
                foreach ($couriers as $key => $courier) {
                    if (!array_key_exists($courier->id, $user_couriers)) {
                        unset($couriers[$key]);
                        continue;
                    }

                    if (!$this->pincode_lib->checkPickupServiceByCourier($origin, $courier->id)) {
                        unset($couriers[$key]);
                        continue;
                    }

                    $pricing = new Pricing_lib();
                    $pricing->setFranchisePlan($user->franchise_pricing_plan);
                    $pricing->setPlan($user->pricing_plan);
                    $pricing->setCourier($courier->id);
                    $pricing->setOrigin($origin);
                    $pricing->setDestination($destination);
                    $pricing->setType($order_type);
                    $pricing->setAmount($cod_amount);
                    $pricing->setWeight($weight);
                    $pricing->setLength($length);
                    $pricing->setBreadth($breadth);
                    $pricing->setHeight($height);
                    $price = $pricing->calculateCost();
                    $courier->courier_charges = round($price['courier_charges']);
                    $courier->cod_charges = round($price['cod_charges']);
                    $courier->total_price = round($price['total']);
                    $return[] = $courier;
                }
             
                $this->data['json'] = array('success' => $return);
            } else {
                $this->data['json'] = array('error' => 'Delivery pincode is not serviceable');
            }
            }
            

            
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }

        $this->layout(false, 'json');
    }

    function create_payment()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $amount = $this->input->post('amount');
            if ($amount >= 200) {


                $this->load->library('payment_lib');
                $order_id = $this->payment_lib->OrderPaymentcreate($this->user->account_id, $amount);
                $payment_id = $this->payment_lib->createUserPayment($this->user->account_id, $amount, $order_id);
                $this->data['json'] = array(
                    'success' => array(
                        'payment_id' => $payment_id,
                        'amount' => $amount,
                        'order_id' => $order_id,
                    )
                );
            } else {
                $this->data['json'] = array('error' => 'Minimum Recharge Amount is Rs.200');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function neft_payment()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
            ),
            array(
                'field' => 'utr_number',
                'label' => 'UTR Number',
                'rules' => 'trim|required|min_length[1]|max_length[50]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $amount = $this->input->post('amount');
            $utr = $this->input->post('utr_number');

            $save = array(
                'user_id' => $this->user->account_id,
                'amount' => $amount,
                'utr_number' => $utr
            );
            $this->payment_lib->saveNeftPayment($save);

            $this->session->set_flashdata('success', 'Payment details received');
            redirect(base_url('dash'));
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->session->set_flashdata('error', $this->data['error']);
        redirect(base_url('dash'));
    }

    function recharge_logs($page = 1)
    {

        $this->load->library('wallet_lib');

        $limit = 50;

        $filter = $this->input->get('filter');

        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['txn_for'])) {
            switch ($filter['txn_for']) {
                case 'shipment_refund':
                    $apply_filters['txn_for'] = 'shipment';
                    $apply_filters['txn_ref'] = 'refund';
                    break;
                default:
                    $apply_filters['txn_for'] = $filter['txn_for'];
            }
        }

        if (!empty($filter['shipment_id'])) {
            $apply_filters['shipment_id'] = $filter['shipment_id'];
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);


        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        $total_row = $this->wallet_lib->countByUserID($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('billing/v/recharge_logs'),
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
        $history = $this->wallet_lib->fetchByUserID($this->user->account_id, $limit, $offset, $apply_filters);
       // pr( $history , 1);
        $this->data['history'] = $history;

        $this->data['filter'] = $filter;

        $wallet_balance = $this->wallet_lib->getWalletBalance($this->user->account_id);

        $this->data['wallet_balance'] = $wallet_balance;

        return $this->load->view('billing/pages/recharge_logs', $this->data, true);
    }

    function recharge_logs_export()
    {
        $this->load->library('wallet_lib');

        $filter = $this->input->get('filter');

        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


        if (!empty($filter['txn_for'])) {
            switch ($filter['txn_for']) {
                case 'shipment_refund':
                    $apply_filters['txn_for'] = 'shipment';
                    $apply_filters['txn_ref'] = 'refund';
                    break;
                default:
                    $apply_filters['txn_for'] = $filter['txn_for'];
            }
        }

        if (!empty($filter['shipment_id'])) {
            $apply_filters['shipment_id'] = $filter['shipment_id'];
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);


        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);


        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        // $history = $this->wallet_lib->fetchByUserID($this->user->account_id, 10000, 0, $apply_filters);

        $query = $this->wallet_lib->exportByCompiledRechage($this->user->account_id,$apply_filters);
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'Recharge_logs_' . time() . rand(1111, 9999) . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("DATE", "TXN TYPE", "REF NO#", "TRANSACTION ID", "CREDIT(₹)", "DEBIT(₹)", "CLOSING BALANCE(₹)", "DESCRIPTION", "PRICING");
        fputcsv($file, $header);
        while ($his = $export->next()) {
            if(!empty($his->response)){
                $response_arr = array_keys(json_decode($his->response,true));
            }

           if(!empty($his->response) && $response_arr[0] == 'child_plan') { $pricing = "Child";  }else{ $pricing = "Parent"; }


            switch ($his->txn_for) {
                case 'shipment':
                    $txn_type = 'Shipping';
                    break;
                case 'credits':
                    $txn_type = 'Credit Note';
                    break;
                case 'cod':
                    $txn_type = 'COD Adjustments';
                    break;
                case 'neft':
                    $txn_type = 'Recharge - NEFT';
                    break;
                case 'recharge':
                    $txn_type = 'Recharge - Razorpay';
                    break;
                case 'rechargepayu':
                    $txn_type = 'Recharge - Payu';
                    break;
                default:
                    $txn_type = '-';
            };

            $row = array(
                (!empty($his->created)) ? date('M d, Y', $his->created) : '',
                $txn_type,
                ($his->txn_for == 'shipment') ? $his->awb_number : '-',
                '#' . $his->id,
                ($his->type == 'credit') ? round($his->amount, 2) : '-',
                ($his->type == 'debit') ? round($his->amount, 2) : '-',
                round($his->balance_after, 2),
                ucwords($his->notes),
                ucwords($pricing),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function billing_dues($page = 1)
    {

        $this->load->library('dues_lib');

        $last_txn = $this->dues_lib->userLastTransaction($this->user->account_id);

        $limit = 50;

        $filter = $this->input->get('filter');

        $total_row = $this->dues_lib->countByUserID($this->user->account_id);
        $config = array(
            'base_url' => base_url('billing/v/billing_dues'),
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
        $history = $this->dues_lib->fetchByUserID($this->user->account_id, $limit, $offset);
        $this->data['history'] = $history;

        $this->data['filter'] = $filter;

        $this->data['last_txn'] = $last_txn;

        return $this->load->view('billing/pages/billing_dues', $this->data, true);
    }

    function shipping_charges($page = 1)
    {

        $this->load->library('shipping_lib');

        $limit = 50;

        $filter = $this->input->get('filter');
        $apply_filters = array();



        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');



        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');


        $total_row = $this->shipping_lib->countByUserID($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('billing/v/shipping_charges'),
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
        $history = $this->shipping_lib->getshippingchargesByUserID($this->user->account_id, $limit, $offset, $apply_filters);
        $this->data['history'] = $history;


        $this->data['filter'] = $filter;

        return $this->load->view('billing/pages/shipping_charges', $this->data, true);
    }

    function shipping_charges_export()
    {
        $this->load->library('shipping_lib');
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['awb_no']))
        {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }
        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        $this->data['filter'] = $filter;
        $query = $this->shipping_lib->exportShipmentscharges($this->user->account_id, 100000, 0, $apply_filters);
        $this->load->library('export_db');
        $export = new Export_db();
        $export->query($query);
        $filename = 'Shipping_charges_' . time() . rand(1111, 9999) . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Shipment Created", "Product SKU", "Products", "Total QTY", "Courier", "AWB Number", "Status", "Freight Charges", "COD Charges", "ENTERED WGT(KG)", "APPLIED WGT(KG)", "Extra Weight(KG)", "EXTRA FREIGHT CHARGES", "RTO Charges", "COD Charge Reversed", "RTO Extra Wgt Charges", "TOTAL CHARGES");
        fputcsv($file, $header);
        while ($his = $export->next())
        {
            $total = (($his->courier_fees > 0) ? round($his->courier_fees, 2) : '0') + (($his->cod_fees > 0) ? round($his->cod_fees, 2) : '0') + (($his->extra_weight_charges > 0) ? round($his->extra_weight_charges, 2) : '0') + (($his->rto_charges > 0) ? round($his->rto_charges, 2) : '0') + (($his->rto_extra_weight_charges > 0) ? round($his->rto_extra_weight_charges, 2) : '0') - (($his->cod_reverse_amount > 0) ? round($his->cod_reverse_amount, 2) : '0');
            if($his->order_type == 'cargo')
                $his->package_weight = $his->calculated_weight;
            $row = array(
                date('Y-m-d', $his->shipping_created),
                $his->products_sku,
                $his->products,
                $his->prod_qty,
                ucwords($his->courier_name),
                $his->awb_number,
                strtoupper($his->ship_status),
                round($his->courier_fees, 2),
                round($his->cod_fees, 2),
                !empty($his->package_weight) ? round($his->package_weight / 1000, 2) : '0.5',
                ($his->charged_weight > $his->package_weight) ? round($his->charged_weight / 1000, 2) : '0',
                ($his->charged_weight && ($his->charged_weight - $his->package_weight) > 0) ? round(($his->charged_weight - $his->package_weight) / 1000, 2) : '0',
                ($his->extra_weight_charges > 0) ? round($his->extra_weight_charges, 2) : '0',
                ($his->rto_charges > 0) ? round($his->rto_charges, 2) : '0',
                ($his->cod_reverse_amount > 0) ? '-' . round($his->cod_reverse_amount, 2) : '0',
                ($his->rto_extra_weight_charges > 0) ? round($his->rto_extra_weight_charges, 2) : '0',
                round($total, 2)
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function cod_remittance()
    {
        $this->data['history'] = $this->remittance_lib->remittanceHistory($this->user->account_id);
        $this->data['remitted_amount'] = array_sum(array_column($this->data['history'], 'amount'));
        $this->data['last_remittance'] = $this->data['history']['0']->amount ?? 0;
        $this->load->library('shipping_lib');
        $this->data['total_remittance_due'] = $this->shipping_lib->totalRemittanceDue($this->user->account_id);
        $this->data['next_remittance'] = $this->shipping_lib->nextRemittance($this->user->account_id);
        return $this->load->view('billing/pages/cod_remittance', $this->data, true);
    }

    function recharge_from_remittance()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $amount = $this->input->post('amount');
            if ($amount >= 1000) {
                //create wallet recharge for this amount
                $this->load->library('billing_lib');
                if (!$this->billing_lib->rechargeFromRemittance($this->user->account_id, $amount)) {
                    $this->data['json'] = array('error' => $this->billing_lib->get_error());
                } else {
                    $this->data['json'] = array('success' => 'recharge successfull');
                }
            } else {
                $this->data['json'] = array('error' => 'Minimum Recharge Amount is Rs.1000');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function weight_dispute()
    {
        $this->load->library('escalation_lib');
        $this->load->library('shipping_lib');
        $this->load->library('s3');

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipment_id',
                'label' => 'Shipment ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|min_length[3]'
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $config1 = array();
        $config1['upload_path'] = 'assets/escalations/';
        $config1['allowed_types'] = '*';
        $config1['max_size'] = 5000;
        $config1['encrypt_name'] = TRUE;

        $this->load->library('upload', $config1);

        $filesCount =  (!empty($_FILES['importFile'])) ? count($_FILES['importFile']['name']) : 0;

        $uploadData = array();
        $upload_folder = "escalations";

        for ($i = 0; $i < $filesCount; $i++) {
            if (!empty($_FILES['importFile']['name'][$i])) {
                $extension = explode(".", $_FILES['importFile']['name'][$i]);
                $new_name = time() . rand(100, 999) . '.' . end($extension);

                $config['file_name'] = $new_name;

                $fileTempName = $_FILES['importFile']['tmp_name'][$i];
                $image_name = $new_name;

                $file_name = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);

                if ($file_name) {
                    $uploadData[] = $file_name;
                } else {
                    $this->data['json'] = array('error' => "Unable to upload file");
                    $this->layout(false, 'json');
                    return;
                }

                /*$_FILES['file']['name'] = $_FILES['importFile']['name'][$i];
                $_FILES['file']['type'] = $_FILES['importFile']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['importFile']['tmp_name'][$i];
                $_FILES['file']['error'] = $_FILES['importFile']['error'][$i];
                $_FILES['file']['size'] = $_FILES['importFile']['size'][$i];

                // File upload configuration
                // Load and initialize upload library

                $this->upload->initialize($config1);

                // Upload file to server
                if ($this->upload->do_upload('file')) {
                    // Uploaded file data
                    $fileData = $this->upload->data();
                    $uploadData[] = $fileData['file_name'];
                } else {
                    $this->data['json'] = array('error' => strip_tags($this->upload->display_errors()));
                    $this->layout(false, 'json');
                    return;
                }*/
            }
        }

        $shipment_ids = $this->input->post('shipment_id');
        $remarks = $this->input->post('remarks');

        $shipment_ids = explode(',', $shipment_ids);
        foreach ($shipment_ids as $shipment_id) {
            $shipment = $this->shipping_lib->getByID($shipment_id);
            if (empty($shipment) || $shipment->user_id != $this->user->account_id  || $shipment->weight_dispute_raised == '1' || $shipment->weight_dispute_accepted == '1')
                continue;
            if ($shipment->weight_applied_date < (time() - $this->config->item('weight_dispute_time_limit')))
                continue;
            //submit shipment escalation
            $update = array(
                'type' => 'weight',
                'ref_id' => $shipment_id,
                'remarks' => $remarks,
                'action_by' => 'seller',
                'attachments' => implode(',', $uploadData)
            );
            if ($this->escalation_lib->create_escalation($shipment->user_id, $update)) {
                $this->data['json'] = array('success' => 'done');
                $update_shipment = array(
                    'weight_dispute_raised' => '1',
                );
                $this->shipping_lib->update($shipment->id, $update_shipment);
            } else {
                $this->data['json'] = array('error' => $this->escalation_lib->get_error());
            }
        }
        $this->data['json'] = array('success' => 'done');

        $this->layout(false, 'json');
    }

    function accept_weight()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipping_ids[]',
                'label' => 'Shipment IDs',
                'rules' => 'trim|required'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $shipment_ids = $this->input->post('shipping_ids');

        if (empty($shipment_ids)) {
            $this->data['json'] = array('error' => 'Please select shipments.');
            $this->layout(false, 'json');
            return;
        }

        $this->load->library('admin/apply_weight');
        $this->load->library('admin/shipping_lib');


        foreach ($shipment_ids as $shipment_id) {
            $shipment = $this->shipping_lib->getByID($shipment_id);

            if (empty($shipment) || $shipment->user_id != $this->user->account_id || $shipment->weight_dispute_accepted == '1' || $shipment->weight_dispute_raised == '1')
                continue;

            $apply_weight = new Apply_weight();
            $apply_weight->setShipmentID($shipment_id);
            $apply_weight->setWonBy('courier');
            $done = $apply_weight->applyAndSavePendingWeightCharges();

            if ($done) {
                $save = array(
                    'weight_dispute_accepted' => '1',
                );

                $this->shipping_lib->update($shipment_id, $save);
            }
        }


        $this->data['json'] = array('success' => 'Applied successfully');
        $this->layout(false, 'json');
        return;
    }

    function plan_users($plan_id = false, $page = 'plan_users')
    {

        $inner_content = '';
        switch ($page) {
            case 'tariff_view_rate':
                $inner_content = $this->tariff_view_rate();
                break;
            case 'tariff_view_export':
                $inner_content = $this->tariff_export();
                break;
            default:
        }

        $this->data['inner_content'] = $inner_content;
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->account_id);
        $plan_name=$user->cargo_pricing_plan;
        $this->data['is_franchise'] = $this->user->is_franchise;
        if (!$plan_id) {
            $this->session->set_flashdata('error', 'Please select a plan');
            redirect('billing/plan_users', true);
        }

        $plan_details = $this->cargo_plans_lib->getCargoPlans($plan_name);
        $p_id = $plan_details[0]->id;
        $plan = $this->cargo_plans_lib->getCargoPlans_detailsById($p_id);
        $this->data['plan_details'] = $plan;
        $this->data['landing_price']  = $this->cargo_plans_lib->getPlanDetailsByCourierId($p_id);
        $this->data['view_page'] = $page;
        
        return $this->load->view('billing/pages/view_pricing', $this->data, true);
    }

    function tariff_view_rate($page = 'tariff_view_rate')
        {
            $inner_content = '';
            switch ($page) {
                case 'plan_users':
                    $inner_content = $this->plan_users();
                    break;
                case 'tariff_view_export':
                    $inner_content = $this->tariff_export();
                    break;
                default:
            }

            $this->data['inner_content'] = $inner_content;
          
            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($this->user->account_id);
            $plan_name=$user->cargo_pricing_plan;
    
            $plan_details = $this->cargo_plans_lib->getCargoPlans($plan_name);
            $p_id = $plan_details[0]->id;

            
            $this->data['is_franchise'] = $this->user->is_franchise;
            $allData = $this->cargo_plans_lib->getAlltariff($p_id);
            $this->data['plan_id'] = $p_id;
            $this->data['ratedata'] = $allData;
            $this->data['view_page'] = $page;
            return $this->load->view('billing/pages/tariff_rate_view', $this->data, true);
        }

        public function tariff_export()
        {

            $this->load->library('user_lib');
            $user = $this->user_lib->getByID($this->user->account_id);
            $plan_name=$user->cargo_pricing_plan;
    
            $plan_details = $this->cargo_plans_lib->getCargoPlans($plan_name);
            $p_id = $plan_details[0]->id;

            $allData = $this->cargo_plans_lib->getAlltariff($p_id);
            $filename = 'Cargo_Tariff_Rate_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Id", "Pickup", "Destination","Rate");
            fputcsv($file, $header);
            foreach ($allData as $ad){
                $row = array(
                    $ad->id,
                    $ad->pickup,
                    $ad->destination,
                    $ad->rate,
                );
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
        }

     function security_deposit_transaction($page=1)
     {
        $this->load->library('wallet_lib');
        $limit = 50;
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
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        
        $total_row = $this->wallet_lib->countSecurityDepositUser($this->user->account_id,$apply_filters);

        $config = array(
            'base_url' => base_url('billing/v/security_deposit_transaction'),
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
        $history = $this->wallet_lib->fetchSecurityDepositUser($limit, $offset, $apply_filters,$this->user->account_id);
        $this->load->library('user_lib');
       
        $this->data['history'] = $history;
        $this->data['filter'] = $filter;

      
        return $this->load->view('billing/pages/security_deposit_transaction', $this->data, true);

     }  
     
     function export_security_deposit_transaction(){
        $this->load->library('wallet_lib');
    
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
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

            $security_deposite = $this->wallet_lib->fetchSecurityDepositUser(15000, 0, $apply_filters,$this->user->account_id);
            $filename = 'Security_deposite_' . time() . '.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/csv; ");
            $file = fopen('php://output', 'w');
            $header = array("Date","Seller ID","Seller Name", "Company Name","Txn Type" ,"Transaction Id","Credit","Debit","Closing Balance","Description");
            fputcsv($file, $header);
            foreach ($security_deposite as $his) {
                $row = array(
                    date('M d, Y H:i', $his->date),
                    $his->uid,
                    $his->fname . ' ' . $his->lname,
                    $his->company_name,
                    $his->txn_for,
                    "#".$his->id,
                    ($his->type == 'credit') ? round($his->amount, 2) : '-',
                    ($his->type == 'debit') ? round($his->amount, 2) : '-',
                    round($his->balance_after, 2),
                    ucwords($his->notes)

                );
                fputcsv($file, $row);
            }
            fclose($file);
            exit;
        
        
    }

}
