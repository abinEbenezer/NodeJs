<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Reports extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->userHasAccess('reports');
        $this->load->library('reports_lib');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'generate_report', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'generate_report':
                $inner_content = $this->generate_report();
                break;
            case 'daily_summary':
                $inner_content = $this->daily_order_summary();
                break;
            case 'state_summary':
                $inner_content = $this->state_order_summary();
                break;


            default:
                $inner_content = $this->daily_order_summary();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('reports/view');
    }

    function generate_report()
    {
        $filter = $this->input->post('filter');

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);


        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        $this->data['filter'] = $filter;

        $this->generateReport();
        return $this->load->view('reports/pages/generate_report', $this->data, true);
    }

    function generateReport()
    {
        
        ini_set('memory_limit', '512M');
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'fields[]',
                'label' => 'Fields',
                'rules' => 'trim|required'
            ),

        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            return false;
        }


        $filter = $this->input->post('filter');

        $fields = $this->input->post('fields[]');

        $apply_filters = array();

        $all_fields = array(
            'channel_id' => 'Channel Name',
            'order_number' => '#Number',
            'order_date' => 'Order Date',
            'order_amount' => 'Amount',
            'order_payment_type' => 'Payment Type',
            'shipping_fname' => 'First Name',
            'shipping_lname' => 'Last Name',
            'shipping_address' => 'Address 1',
            'shipping_address_2' => 'Address 2',
            'shipping_phone' => 'Phone',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_zip' => 'Pincode',
            'package_weight' => 'Weight',
            'package_length' => 'Length',
            'package_height' => 'Height',
            'package_breadth' => 'Breadth',
            'fulfillment_status' => 'Order Status',
            'shipping_charges' => 'Shipping Charges',
            'discount' => 'Discount Applied',
            'courier_id' => 'Courier Name',
            'shipment_date' => 'Shipment Date',
            'awb_number' => 'AWB Number',
            'ship_status' => 'Shipment Status',
            'remittance_id' => 'Remittance ID',
            'pickup_time' => 'Pickup Time',
            'delivered_time' => 'Delivered Time',
            'charged_weight' => 'Charged Weight',
            'zone' => 'Zone',
            'status_updated_at' => 'Last Status Updated',

        );





        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);

        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);


        $apply_filters['user_id'] = $this->user->account_id;


        $shipments = $this->reports_lib->shipmentsByUserID($apply_filters);

        $shipment_ids = array_column($shipments, 'shipment_id');


        $this->load->library('ndr_lib');
        $all_ndr = $this->ndr_lib->getAllNDR($shipment_ids);
        $ndr_data = array();
        foreach ($all_ndr as $a_ndr) {
            $ndr_data[$a_ndr->shipment_id][$a_ndr->attempt] = array(
                'time' => $a_ndr->event_time,
                'remarks' => $a_ndr->remarks
            );
        }







        $all_shipments = array();
        foreach ($shipments as $order) {
            if (!array_key_exists($order->shipment_id, $all_shipments)) {
                $all_shipments[$order->shipment_id] = $order;
            }
            $all_shipments[$order->shipment_id]->products[] = (object) array(
                'name' => $order->product_name,
                'qty' => $order->product_qty,
                'price' => $order->product_price,
                'sku' => $order->product_sku,
            );
        }



        $filename = 'Report_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array('Shipment ID');
        foreach ($fields as $f) {
            if (array_key_exists($f, $all_fields)) {
                $header[] = $all_fields[$f];
            }
        }

        if (in_array('attempts', $fields)) {
            $header[] = 'Attempts Count';
            $header[] = 'Last Exception Date';
            $header[] = 'Exception Remarks';
        }

        if (in_array('products', $fields)) {
            $header[] = "SKU(1)";
            $header[] =  "Product(1)";
            $header[] = "Quantity(1)";
            $header[] = "Price(1)";
            $header[] = "SKU(2)";
            $header[] = "Product(2)";
            $header[] = "Quantity(2)";
            $header[] = "Price(2)";
            $header[] = "SKU(3)";
            $header[] = "Product(3)";
            $header[] = "Quantity(3)";
            $header[] = "Price(3)";
        }




        fputcsv($file, $header);


        foreach ($all_shipments as $shipment) {
            $row = array();
            $row[] = $shipment->shipment_id;

            foreach ($fields as  $f) {
                if (array_key_exists($f, $all_fields)) {
                    switch ($f) {
                        case 'order_date':
                        case 'shipment_date':
                        case 'pickup_time':
                        case 'delivered_time':
                        case 'status_updated_at':
                            $row[] = ($shipment->{$f} > 0) ? date('Y-m-d', $shipment->{$f}) : '';
                            break;
                        case 'ship_status':
                            $row[] = ($shipment->ship_status == 'rto') ? $shipment->ship_status . ' ' . $shipment->rto_status : $shipment->ship_status;
                            break;
                        default:
                            $row[] = $shipment->{$f};
                    }
                }
            }
            if (in_array('attempts', $fields)) {
                if (!empty($ndr_data[$shipment->shipment_id])) {
                    $ndr_info = $ndr_data[$shipment->shipment_id];
                    $row[] = count($ndr_info);

                    array_multisort(array_column($ndr_info, 'time'), SORT_DESC, $ndr_info);
                    $row[] = date('Y-m-d', $ndr_info[0]['time']);
                    $row[] = $ndr_info[0]['remarks'];
                } else {
                    $row[] = '';
                    $row[] = '';
                    $row[] = '';
                }
            }
            if (in_array('products', $fields)) {
                for ($i = 0; $i <= 2; $i++) {
                    $row[] = array_key_exists($i, $shipment->products) ? $shipment->products[$i]->sku : '';
                    $row[] = array_key_exists($i, $shipment->products) ? $shipment->products[$i]->name : '';
                    $row[] = array_key_exists($i, $shipment->products) ? $shipment->products[$i]->qty : '';
                    $row[] = array_key_exists($i, $shipment->products) ? $shipment->products[$i]->price : '';
                }
            }

            fputcsv($file, $row);
        }
        exit;
    }

    function daily_order_summary($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 10;
        else
            $limit = $per_page;

        //load courier lsit
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

        $this->data['couriers'] = $couriers;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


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


        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }





        $total_row = $this->reports_lib->count_daily_order_summary($this->user->account_id, $apply_filters);

        $config = array(
            'base_url' => base_url('reports/v/daily_summary'),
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


        $shipments = $this->reports_lib->daily_order_summary($this->user->account_id, $limit, $offset, $apply_filters);

        $this->data['filter'] = $filter;
        $this->data['shipments'] = $shipments;

        return $this->load->view('reports/pages/daily_order_summary', $this->data, true);
    }

    function state_order_summary($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 10;
        else
            $limit = $per_page;

        //load courier lsit
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

        $this->data['couriers'] = $couriers;

        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;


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


        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }



        $summary = $this->reports_lib->pincode_wise_summary($this->user->account_id, $apply_filters);

        $this->load->config('pincodes');
        $pincode_states = $this->config->item('pincode_states');

        $states_summary = array();
        if (!empty($summary)) {
            foreach ($summary as $sum) {
                if (array_key_exists($sum->pincode_first_letter, $pincode_states)) {
                    $states_summary[$pincode_states[$sum->pincode_first_letter]][] = $sum;
                } else {
                    $states_summary['others'][] = $sum;
                }
            }

            if (!empty($states_summary)) {
                foreach ($states_summary as $state => $s_m) {
                    $states_summary[$state] = array(
                        'state' => $state,
                        'codes' => array_column($s_m, 'pincode_first_letter'),
                        'in_transit' => array_sum(array_column($s_m, 'in_transit')),
                        'delivered' => array_sum(array_column($s_m, 'delivered')),
                        'rto' => array_sum(array_column($s_m, 'rto')),
                        'exception' => array_sum(array_column($s_m, 'exception')),
                        'total' => array_sum(array_column($s_m, 'total')),
                    );
                }
            }

            array_multisort(array_column($states_summary, 'total'), SORT_DESC, $states_summary);
        }



        $this->data['filter'] = $filter;
        $this->data['shipments'] = json_decode(json_encode($states_summary));

        return $this->load->view('reports/pages/state_wise_summary', $this->data, true);
    }

    function daily_order_summary_products()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'expand_date',
                'label' => 'Date',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $expand_date = $this->input->post('expand_date');

            //fetch products details


            $start_date = strtotime(trim($expand_date) . ' 00:00:00');


            $end_date = strtotime(trim($expand_date) . ' 23:59:59');


            $shipments = $this->reports_lib->productWiseStatusDistribution($this->user->account_id, $start_date, $end_date);

            $this->data['shipments'] = $shipments;
            $this->data['json'] = array('success' => $this->load->view('reports/daily_order_summary_products', $this->data, true));
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function state_order_summary_couriers()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'expand_state',
                'label' => 'States',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $expand_states = $this->input->post('expand_state');
            $expand_states = explode('_', $expand_states);

            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');

            if (!empty($start_date))
                $start_date = strtotime(trim($start_date) . ' 00:00:00');
            else
                $start_date = strtotime("first day of oct 2019 midnight");

            if (!empty($end_date))
                $end_date = strtotime(trim($end_date) . ' 23:59:59');
            else
                $end_date = time();


            $shipments = $this->reports_lib->courierWiseStateStatusDistribution($this->user->account_id, $expand_states, $start_date, $end_date);


            $this->data['shipments'] = $shipments;
            $this->data['json'] = array('success' => $this->load->view('reports/state_order_summary_couriers', $this->data, true));
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }
}
