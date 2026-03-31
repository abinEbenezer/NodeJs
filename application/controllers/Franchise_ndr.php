
<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchise_ndr extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('user_lib');
        $this->load->helper('text');
        $this->load->library('franchise_ndr_lib');
       

    }

    function index($page = 1)
    {
       $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        // $this->load->library('courier_lib');
        // $couriers = $this->courier_lib->userAvailableCouriers($this->user->account_id);

        // $this->data['couriers'] = $couriers;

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

        $total_row = $this->franchise_ndr_lib->countByUserID($this->user->account_id,$this->user->is_child, $apply_filters);
        $config = array(
            'base_url' => base_url('franchise_ndr/index'),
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
        $ndrs = $this->franchise_ndr_lib->getByUserID($this->user->account_id,$this->user->is_child, $limit, $offset, $apply_filters);
       
        $status_orders = array();
        $status_order_count = $this->franchise_ndr_lib->countByUserIDStatusGrouped($this->user->account_id,$this->user->is_child, $apply_filters);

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

        $this->layout('franchise_ndr/index');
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
        $ndrlist = $this->franchise_ndr_lib->getByUserID($this->user->account_id,$this->user->is_child, 10000, 0, $apply_filters);
        $filename = 'Exception_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("ID", "NDR Date", "Pickup Date", "Order Number", "Product Name", "Payment Type", "Order Amount", "Carrier", "AWB Number", "Order Status", "Customer Name", "Customer Phone", "Shipping Address", "City", "State", "Pincode", "Last Action By", "Attempts", "Details", "Seller Action", "Seller Remarks");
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
            redirect('franchise_ndr/index', true);
        }

        if ($this->form_validation->run()) {
            
        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->load->library('csvreader');
            // Parse data from CSV file
            $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
            if (empty($csvData)) {
                $this->session->set_flashdata('error', 'Blank CSV File');
                redirect('franchise_ndr/index', true);
            }
            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_upload_data($row)) {
                    $this->session->set_flashdata('error', 'Row no. ' . ($row_key + 1) . $this->data['error']);
                    redirect('franchise_ndr/index', true);
                }
            }

            foreach ($csvData as $row_key_2 => $row2) {

                //submit ndr
                $update = array(
                    'ndr_id' => $row2['ID'],
                    'action' => $row2['Seller Action'],
                    'remarks' => $row2['Seller Remarks'],
                    'source' => 'seller'
                );

               
                $this->franchise_ndr_lib->AddNDRAction($update, $this->user->account_id);
            }

            $this->session->set_flashdata('success', 'NDR Submitted Successfull');
            redirect('franchise_ndr/index', true);
        }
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
                'field' => 'Seller Action',
                'label' => 'Seller Action',
                'rules' => 'trim|required|in_list[re-attempt,hold 48 hours,rto]',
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