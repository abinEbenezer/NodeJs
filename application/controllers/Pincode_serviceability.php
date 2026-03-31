<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pincode_serviceability extends User_Controller
{

    public function __construct()
    {
        parent::__construct();
        // $this->load->library('payment_lib');
        // $this->userHasAccess('billing');
        $this->load->library('user_lib');
        $this->load->helper('text');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'pincode_service', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'pincode_service':
                $inner_content = $this->pincode_service();
                break;          
            case 'order_import':
                $inner_content = $this->order_import();
                break; 
            case 'Generate_b2b_LR':
                $inner_content = $this->Generate_b2b_LR();
                break;
            case 'Awb_allocated':
                $inner_content = $this->Awb_allocated();
                break;   
            default:
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['is_franchise'] = $this->user->is_franchise;

        $this->data['view_page'] = $page;
        $this->layout('addons/view');
    }

    function pincode_service()
    {
        return $this->load->view('addons/pages/pincode_check', $this->data, true);
    
    }

    function pincode_service1()
    {
        $this->load->library('form_validation');        
        $config = array(
            array(
                'field' => 'shipment_mode',
                'label' => 'Shipment Mode',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'origin_pincode',
                'label' => 'Origin Pincode',
                'rules' => 'trim|exact_length[6]|numeric|required'
            ),
            array(
                'field' => 'destination_pincode',
                'label' => 'Destination Pincode',
                'rules' => 'trim|exact_length[6]|numeric|required'
            ),                       
        );
        
       $this->form_validation->set_rules($config); 

        if ($this->form_validation->run()) 
        {   
            $shipment_mode       = $this->input->post('shipment_mode');
            $origin_pincode      = $this->input->post('origin_pincode');
            $destination_pincode = $this->input->post('destination_pincode');
            $payment_type        = $this->input->post('payment_type');
            if($shipment_mode == 'b2c')
            {
                $this->db->where(['pincode' => $origin_pincode]);
                if($origin_pincode){
                    $this->db->where(['pickup' => 'Y']);
                }
                $this->db->limit(1);
                $OriginPincode = $this->db->get('franchise_pincodes')->result();
                
                // Zone matrix
                $this->db->where(['pincode' => $origin_pincode]);
                $this->db->limit(1);
                $OriginZonePincode = $this->db->get('pincodes_zone_matrix')->result(); 

                $this->db->where(['pincode' => $destination_pincode]);
                if($payment_type == 'cod'){
                    $this->db->where(['cod' => 'Y']);
                }elseif($payment_type == 'prepaid'){
                    $this->db->where(['prepaid' => 'Y']);
                }
                $this->db->limit(1);
                $DestinationPincode = $this->db->get('franchise_pincodes')->result();
                // Zone matrix
                $this->db->where(['pincode' => $destination_pincode]);
                if($payment_type == 'cod'){
                    $this->db->where(['cod' => 'Y']);
                }elseif($payment_type == 'prepaid'){
                    $this->db->where(['prepaid' => 'Y']);
                }
                $this->db->limit(1);
                $DestinationZonePincode = $this->db->get('pincodes_zone_matrix')->result();
                
                if ((empty($DestinationPincode) && !empty($OriginPincode)) || (empty($DestinationZonePincode) && !empty($OriginZonePincode))) {
                    $data = ['response' => false, 'error' => 'Destination Pincode is not serviceable.'];
                    echo json_encode($data);
                    exit;
                   } 
                else if ((empty($OriginPincode) && !empty($DestinationPincode)) || (empty($OriginZonePincode) && !empty($DestinationZonePincode))) {
                    $data = ['response' => false, 'error' => 'Origin Pincode is not serviceable.'];
                    echo json_encode($data);
                    exit;  
                } 
                else if ((empty($DestinationPincode) && empty($OriginPincode)) || (empty($OriginZonePincode) && empty($DestinationZonePincode))) 
                {
                    $data = ['response' => false, 'error' => 'Origin & Destination Pincode is not serviceable.'];
                    echo json_encode($data);
                    exit;    
                }
                else {                    
                    $data = ['response' => false, 'message' => 'Given Pin-Code is serviceable.'];
                    echo json_encode($data);
                    exit;
                }
            }
            else if($shipment_mode == 'b2b')
            {
                $this->db->where(['pincode' => $origin_pincode]);
                if($origin_pincode){
                    $this->db->where(['pickup' => 'Y']);
                }
                $this->db->limit(1);
                $OriginCargoPincode = $this->db->get('rsc_cargo_pincodes')->result();

                $this->db->where(['pincode' => $destination_pincode]);
                if($payment_type == 'prepaid'){
                    $this->db->where(['prepaid' => '1']);
                }
                $this->db->limit(1);
                $DestinationCargoPincode = $this->db->get('rsc_cargo_pincodes')->result();
                
                if (empty($DestinationCargoPincode) && !empty($OriginCargoPincode)) {
                    $data = ['response' => false, 'error' => 'Destination Pincode is not serviceable.'];
                    echo json_encode($data);
                    exit;
                   } 
                else if (empty($OriginCargoPincode) && !empty($DestinationCargoPincode)) {
                    $data = ['response' => false, 'error' => 'Origin Pincode is not serviceable.'];
                    echo json_encode($data);
                    exit;  
                } 
                else if (empty($DestinationCargoPincode) && empty($OriginCargoPincode)) 
                {
                    $data = ['response' => false, 'error' => 'Origin & Destination Pincode is not serviceable.'];
                    echo json_encode($data);
                    exit;    
                }
                else {                    
                    $data = ['response' => false, 'message' => 'Given Pin-Code is serviceable.'];
                    echo json_encode($data);
                    exit;
                }
            }
            return $this->load->view('addons/pages/pincode_check', $this->data, true);
        }
        else
        { 
            $this->data['json'] = array('errors' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        
    
    }

    public function order_import()
    {
        return $this->load->view('addons/pages/order_import', $this->data, true);
    }

    public function OrderImport()
    {
        $company_name = $this->input->post('company_name');
        $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'importFile',
                    'label' => 'Import File',
                    'rules' => 'callback_file_check'
                ),
            );
    
            $this->form_validation->set_rules($config);


        ini_set("pcre.backtrack_limit", "5000000");

        $format='thermal';
        if ($format == 'thermal') {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [75, 25], //page will be 2 inch wide x 1 inch height
                'margin_left' => 0,
                'margin_top' => 5,
                'margin_right' => 0,
                'margin_bottom' => 0,
            ]);
        } else {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [75, 25],
                'margin_left' => 0,
                'margin_top' => 5,
                'margin_right' => 0,
                'margin_bottom' =>0,
            ]);
        }     
            $file_name=$_FILES['importFile']['name'];
            if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
                // Load CSV reader library
                $this->load->library('csvreader');
                // Parse data from CSV file
                $csvData = $this->csvreader->parse_csv($_FILES['importFile']['tmp_name']);
                if (empty($csvData)) {
                    $this->error = 'Blank CSV File';
                    return false;
                }
                
                $cs = array();
                foreach($csvData as $cs_data)
                {
                    if($cs_data['OrderID'] !='')
                    {
                      $cs[] = $cs_data['OrderID'].','.$company_name;
                    }
                }
                $pdf_content = $this->load->view('addons/label', array('orders' => $cs,'format' => $format), true);
                $mpdf->WriteHTML($pdf_content);
               
                
                $this->load->library('s3');
                $directory = 'assets/labels/';
                $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
                $mpdf->Output($directory . $file_name, 'D');
                unlink($directory . $file_name);
            }
    }

    public function Generate_b2b_LR()
    {
        return $this->load->view('addons/pages/generate_b2b_LR', $this->data, true);
    }

    public function Generateb2b_LR()
    {
        $session = $this->session->userdata();
        $user = $session['user_info']->user_id;

        $cmpaddress = $this->user_lib->get_companyAddress($user);

        $cmpaddress_data = array();
        if (!empty($cmpaddress)) {
            foreach ($cmpaddress as $k => $cmpaddress) {
                $label_data = array();
                $label_data['company_name'] = $cmpaddress->company_name;
                $label_data['cmp_address']  = $cmpaddress->cmp_address;
                $label_data['cmp_city']     = $cmpaddress->cmp_city;
                $label_data['cmp_state']    = $cmpaddress->cmp_state;
                $label_data['cmp_pincode']  = $cmpaddress->cmp_pincode;
                $cmpaddress_data[] = $label_data;
            }
        }
        
        ini_set("pcre.backtrack_limit", "5000000");
        // $format='thermal';
        // if ($format == 'thermal') {
            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => './temp',
                'mode' => 'utf-8',
                'format' => [165, 160],
                'margin_left' => 5,
                'margin_top' => 5,
                'margin_right' => 5,
                'margin_bottom' => 0,
            ]);
        // } else {
        //     $mpdf = new \Mpdf\Mpdf([
        //         'tempDir' => './temp',
        //         'mode' => 'utf-8',
        //         'margin_left' => 5,
        //         'margin_top' => 5,
        //         'margin_right' => 5,
        //         'margin_bottom' => 0,
        //     ]);
        // } 
        // $pdf_content = $this->load->view('addons/b2b_lr',$this->data, true);  
        // $mpdf->WriteHTML($pdf_content); 
        $pdf_content = $this->load->view('addons/b2b_lr', array('cmpaddress' => $cmpaddress_data,'format' => $format), true);
        $mpdf->WriteHTML($pdf_content); 
        $directory = 'assets/labels/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'D');
        unlink($directory . $file_name);
    }

    public function Awb_allocated($page = 1)
    { 
        $per_page = $this->input->get('perPage');
        if(!empty($this->uri->segment(4)))
        {
            $page = $this->uri->segment(4);
        }
        
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
           


        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['awb_type'])) {
            $apply_filters['awb_type'] = $filter['awb_type'];
        }else{
            $apply_filters['awb_type'] = 'unallocated';
        }

        if (!empty($filter['courier_type'])) {
            $apply_filters['courier_type'] = $filter['courier_type'];
        }else{
            $apply_filters['courier_type'] = 'b2c';
        }

        if (!empty($filter['courier_mode'])) {
            $apply_filters['courier_mode'] = $filter['courier_mode'];
        }

        if (!empty($filter['consigner_id'])) {
            $apply_filters['consigner_id'] = $filter['consigner_id'];
        }
    //    pr($apply_filters); die; courier_type
        $total_row = $this->user_lib->countByAwbNumberID($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('pincode_serviceability/v/Awb_allocated/'),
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

        $this->data['awb_lists'] = $this->user_lib->fetchByChildIDAwbLists($this->user->account_id, $limit, $offset, $apply_filters);

        $status_orders = array();
        $this->data['count_by_status'] = $status_orders;

        $this->load->library('customer_lib');
        $this->data['customer'] = $this->customer_lib->getUserAndWarehouse($this->user->account_id);

        return $this->load->view('addons/pages/awb/index', $this->data, true);
        //return $this->load->view('addons/pages/awb/awb_allocated', $this->data, true);
    }

    function assign_consigner()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'consigner_id',
                'label' => 'Consignor ',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'awb_id',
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
        $awb_id = $this->input->post('awb_id');
        $consigner_id = $this->input->post('consigner_id');
        $courier_type = $this->input->post('courier_type');

        if (!empty($consigner_id) && !empty($awb_id))
            $exploreids = explode(",", $awb_id);
            $save = array(
                'user_child_id' => $consigner_id,
            );

            foreach ($exploreids as $id) {
                $this->user_lib->updateAwbNumberByIds($id, $courier_type, $save);
            }
            $this->data['json'] = array('success' => 'Success');
            $this->layout(false, 'json');
    }


    function exportCSV()
    {
        ini_set('memory_limit', '512M');

        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['awb_type'])) {
            $apply_filters['awb_type'] = $filter['awb_type'];
        }else{
            $apply_filters['awb_type'] = 'unallocated';
        }

        if (!empty($filter['courier_type'])) {
            $apply_filters['courier_type'] = $filter['courier_type'];
        }else{
            $apply_filters['courier_type'] = 'b2c';
        }

        if (!empty($filter['courier_mode'])) {
            $apply_filters['courier_mode'] = $filter['courier_mode'];
        }

        if (!empty($filter['consigner_id'])) {
            $apply_filters['consigner_id'] = $filter['consigner_id'];
        }

        $this->data['filter'] = $filter;
        $awb_lists = $this->user_lib->exportAwbNumberByUSerID($this->user->account_id, $apply_filters);
//pr($awb_lists); die;
        $filename = 'Consigner_Awb' . time() . '.csv';

        $header = array(
             "AWB Number", "Consignor / Customer Name", "Phone", "Courier Mode"
        );

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        
        fputcsv($file, $header);
        foreach ($awb_lists as $awb_list) {
            $row = array(
               // $awb_list->id,
                $awb_list->awb_number,
                $awb_list->username.'-'.$awb_list->fname.' '.$awb_list->lname,
                $awb_list->phone,
                $awb_list->api_field_7,
            );

            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

}