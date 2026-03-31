<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ndr extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('ndr_lib');
        $this->userHasAccess('ndr');
    }

    function index($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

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

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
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

        if (!empty($filter['ndr_id'])) {
            $apply_filters['ndr_id'] = array_map('trim', explode(',', $filter['ndr_id']));
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }

        $total_row = $this->ndr_lib->countByUserID($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('ndr/index'),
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
        $ndrs = $this->ndr_lib->getByUserID($this->user->account_id, $limit, $offset, $apply_filters);

        $status_orders = array();
        $status_order_count = $this->ndr_lib->countByUserIDStatusGrouped($this->user->account_id, $apply_filters);

        $this->data['count_by_status'] = $status_order_count;
        //pr($ndrs, true);
        $this->data['ndrs'] = $ndrs;
        $this->data['filter'] = $filter;

        $this->load->library('channels_lib');
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id);
        $this->data['channels'] = $channels;

        //check ivr is enabled
        $ivr_enabled = apply_filters('ivr.ndr_enabled', false, $this->user->account_id);

        $this->data['ivr_enabled'] = $ivr_enabled;

        $this->layout('ndr/index');
    }

    function exportCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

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

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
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

        if (!empty($filter['ndr_id'])) {
            $apply_filters['export_all'] = 'yes';
            $apply_filters['ndr_id'] = array_map('trim', explode(',', $filter['ndr_id']));
        }

        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

        if (!empty($filter['channel_id'])) {
            $apply_filters['channel_id'] = $filter['channel_id'];
        }


        $this->data['filter'] = $filter;
        $ndrlist = $this->ndr_lib->getByUserID($this->user->account_id, 10000, 0, $apply_filters);
        $filename = 'Exception_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("ID", "NDR Date", "Pickup Date", "Order Number", "Product Name", "Payment Type", "Order Amount", "Carrier", "AWB Number", "Order Status", "Promise Delivery Date", "Customer Name", "Customer Phone", "Shipping Address", "City", "State", "Pincode", "Last Action By", "Attempts", "Details","Reattempt Date", "Alternate Mobile Number", "Seller Action",  "Seller Remarks");
        fputcsv($file, $header);

        foreach ($ndrlist as $ndr) {
            $row = array(
                $ndr->id,
                date('Y-m-d', $ndr->created),
                date('Y-m-d', $ndr->pickup_time),
                $ndr->order_number,
                $ndr->products,
                $ndr->order_payment_type,
                $ndr->order_amount,
                $ndr->courier_name,
                $ndr->awb_number,
                ucwords($ndr->ship_status . (($ndr->ship_status == 'rto' && !empty($ndr->rto_status)) ? ' ' . $ndr->rto_status : '')),
                (date('Y-m-d', $ndr->pdd) == '1970-01-01') ? "" : (date('Y-m-d', $ndr->pdd)),
                $ndr->shipping_fname . ' ' . $ndr->shipping_lname,
                $ndr->shipping_phone,
                $ndr->shipping_address . ' ' . $ndr->shipping_address_2,
                $ndr->shipping_city,
                $ndr->shipping_state,
                $ndr->shipping_zip,
                $ndr->ndr_source,
                $ndr->ndr_attempt,
                $ndr->ndr_remarks,
                '',
                $ndr->alternate_phone,
                '',
                ''
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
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

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['error'] = validation_errors();
            $this->session->set_flashdata('error', $this->data['error']);
            redirect('ndr/index', true);
        }


        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->session->set_flashdata('error', 'Blank CSV File');
                redirect('ndr/index', true);
            }

            foreach ($csvData as $row_key => $row) {

                if (!$this->validate_upload_data($row)) {
                    $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                    redirect('ndr/index', true);
                }
            }

            
            foreach ($csvData as $row_key_2 => $row2) {

                //submit ndr
                $update = array(
                    'ndr_id' => $row2['ID'],
                    'action' => $row2['Seller Action'],
                    'remarks' => $row2['Seller Remarks'],
                    'seller_reattempt_date' => strtotime($row2['Reattempt Date']),
                    'source' => 'seller'
                   // 'alternate_phone' => $row2['Alternate Mobile Number']
                );

                $this->ndr_lib->AddNDRAction($update, $this->user->account_id);

                $this->load->library('orders_lib');

                if($row2['Seller Action'] == 'update-phone'){

                    $seller_contact = $row2['Alternate Mobile Number'];
                    $update_alter = array('alternate_phone' => $seller_contact);
                    $ndr = $this->ndr_lib->getByID($row2['ID']);
                    $this->orders_lib->update($ndr->order_id, $update_alter);

                }else if($row2['Seller Action'] == 'update-address'){

                    $shipping_address = $row2['Shipping Address'];
                    $update_alter = array('shipping_address' => $shipping_address);
                    $ndr = $this->ndr_lib->getByID($row2['ID']);
                    $this->orders_lib->update($ndr->order_id, $update_alter);
                }

                
                do_action('ndralternatenumber.update',$row2['ID']);

            }

            $this->session->set_flashdata('success', 'NDR Submitted Successfull');
            redirect('ndr/index', true);
        }
    }

    private function validate_upload_data($data)
    {
        if (!empty($data['Seller Action']))
            $data['Seller Action'] = strtolower($data['Seller Action']);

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
                'field' => 'Alternate Mobile Number',
                'label' => 'Alternate Mobile Number',
                'rules' => 'trim|numeric|min_length[10]|max_length[12]',
            ),
            array(
                'field' => 'Seller Action',
                'label' => 'Seller Action',
                'rules' => 'trim|required|in_list[re-attempt,hold 48 hours,rto,update-phone,update-address]',
            ),
            array(
                'field' => 'Seller Remarks',
                'label' => 'Seller Remarks',
                'rules' => 'trim|required',
            ),

        );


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


    function action()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'ndr_id',
                'label' => 'NDR ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'action',
                'label' => 'Action',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'reattemptdate',
                'label' => 'Re-Attempt Date',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'phone_number',
                'label' => 'Phone Number',
                // 'rules' => 'trim|integer|in_list[update-phone]|min_length[10]|max_length[10]'
                'rules' => 'trim|numeric|min_length[10]|max_length[12]',
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $ndr_ids = $this->input->post('ndr_id');
            $action = $this->input->post('action');
            $reattempt = strtotime($this->input->post('reattemptdate'));
            $remarks = $this->input->post('remarks');
            $phone_number = $this->input->post('phone_number');
            $alternateCustomerAddress = $this->input->post('alternateCustomerAddress'); 
            $ndr_ids = explode(',', $ndr_ids);
           
            $shipment_id = $this->ndr_lib->getshipmentdata($this->input->post('ndr_id'));

            $this->load->library('shipping_lib');

            $awb_no = $this->shipping_lib->getByID($shipment_id->shipment_id);

            $this->load->library('orders_lib');

            $order_data = $this->orders_lib->getByID($shipment_id->order_id);

            $awbnumber = $awb_no->awb_number;

            if($action == 'update-phone'){
                $seller_contact = $phone_number;
                $update_alter = array('alternate_phone' => $seller_contact);
                $this->orders_lib->update($shipment_id->order_id, $update_alter);
                $seller_address = $order_data->shipping_address . ' ' . $order_data->shipping_address_2 . ' ' . $order_data->shipping_city . ' ' . $order_data->shipping_state;
            }else if($action == 'update-address'){
                $update_alter = array('shipping_address' => $alternateCustomerAddress);
                $this->orders_lib->update($shipment_id->order_id, $update_alter);
                $seller_contact = $order_data->shipping_phone;
                $seller_address = $alternateCustomerAddress . ' ' . $order_data->shipping_address_2 . ' ' . $order_data->shipping_city . ' ' . $order_data->shipping_state;
            }else{
                $seller_contact = $order_data->shipping_phone;
                $seller_address = $order_data->shipping_address . ' ' . $order_data->shipping_address_2 . ' ' . $order_data->shipping_city . ' ' . $order_data->shipping_state;
            }


            
            $seller_pincode = $order_data->shipping_zip;
            foreach ($ndr_ids as $ndr_id) {
                //submit ndr
                $update = array(
                    'ndr_id' => $ndr_id,
                    'action' => $action,
                    'seller_reattempt_date' => $reattempt,
                    'remarks' => $remarks,
                    'source' => 'seller'
                );
                //pr($update);die; reattempt_Action
                if ($this->ndr_lib->AddNDRAction($update, $this->user->account_id)) {
                    if ($action != 'rto') {
                        $this->ndr_lib->reattempt_Action($update, $awbnumber, $seller_contact, $seller_address, $seller_pincode, $this->user->account_id);
                    } else {
                        $this->ndr_lib->RTOAction($update, $awbnumber, $this->user->account_id);
                    }

                    $this->session->set_flashdata('success', 'NDR Submitted Successfully.');
                    $this->data['json'] = array('success' => 'done');
                } else {
                    $this->data['json'] = array('error' => $this->ndr_lib->get_error());
                }
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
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
            //fetch NDR fdetails
            $ndr = $this->ndr_lib->getByID($ndr_id);
            if ($ndr && $ndr->user_id == $this->user->account_id) {
                $history = $this->ndr_lib->ndrActionHistory($ndr_id);
                $this->data['history'] = $history;
                $this->data['json'] = array('success' => $this->load->view('ndr/ndr_action_history', $this->data, true));
            } else {
                $this->data['json'] = array('error' => 'Invalid request');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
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

}
