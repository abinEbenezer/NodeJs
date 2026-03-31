<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse_hub extends Admin_controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('admin/warehousehub_lib');
    }
	
	public function index($page = 1)
	{
		$per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();
		
		if (!empty($filter['seller_id'])){
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
		
		if (!empty($filter['pincode_id'])){
            $apply_filters['pincode_id'] = array_map('trim', explode(',', $filter['pincode_id']));
        }
		
		$total_row = $this->warehousehub_lib->countByAllWarehouse($apply_filters);
        $config = array(
            'base_url' => base_url('admin/warehouse_hub'),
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
        $warehouses = $this->warehousehub_lib->getUserAllWarehouse($limit, $offset,$apply_filters);
        //print_r($warehouses);die;
		$this->load->library('admin/user_lib');
        $seller_details = $this->user_lib->getUserList();
        $this->data['users'] = $seller_details;
		$this->data['filter'] = $filter;
		$this->data['warehouses'] = $warehouses;
        $this->layout('warehouse_hub/index');
    }

    public function createhub()
	{
		$this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier',
                'rules' => 'required'
            ),
            array(
                'field' => 'person_name',
                'label' => 'Person Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'person_email',
                'label' => 'Email',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'person_phone',
                'label' => 'Hub Number',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'hub_address',
                'label' => 'Address',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
			array(
                'field' => 'boy_name',
                'label' => 'Boy Name',
                'rules' => 'trim'
            ),
            array(
                'field' => 'boy_contact',
                'label' => 'Delivery Contact',
                'rules' => 'trim'
            ),
        );

        $this->form_validation->set_rules($config);
		if ($this->form_validation->run()) {
            $save = array(
                'pincode' 		=> $this->input->post('pincode'),
                'courier_id' 	=> $this->input->post('courier_id'),
                'person_name' 	=> $this->input->post('person_name'),
                'person_email' 	=> $this->input->post('person_email'),
                'person_phone' 	=> $this->input->post('person_phone'),
                'hub_address' 	=> $this->input->post('hub_address'),
                'boy_name' 		=> $this->input->post('boy_name'),
                'boy_contact' 	=> $this->input->post('boy_contact'),
            );
			$this->warehousehub_lib->create($save);
			$this->session->set_flashdata('success', 'Warehouse hub Added Successfully..!!');
			redirect('admin/warehouse_hub', true);
        }
		else
		{
            $this->data['error'] = validation_errors();
        }
		$this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();
        $this->data['couriers'] = $couriers;
        $this->layout('warehouse_hub/addhub');
    }
	
	public function uploadfile(){
		$this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'hubfileImport',
                'label' => 'Hub File',
                'rules' => 'callback_file_check'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()){
            if (is_uploaded_file($_FILES['hubfileImport']['tmp_name'])){        
				$this->load->library('csvreader');    
				$csvData = $this->csvreader->parse_csv($_FILES['hubfileImport']['tmp_name']);
                if (empty($csvData)){
                    $this->session->set_flashdata('error', 'Blank CSV File');
                    redirect('admin/warehouse_hub', true);
                }
                foreach ($csvData as $row_key_2 => $row2){
                    $save = array(
						'pincode' 		=> $row2['pincode'],
						'courier_id' 	=> $row2['courier_id'],
						'person_name' 	=> $row2['person_name'],
						'person_email' 	=> $row2['person_email'],
						'person_phone' 	=> $row2['person_phone'],
						'hub_address' 	=> $row2['hub_address'],
						'boy_contact' 	=> $row2['boy_contact'],
					);
					// print_r($save);die;
					$order_id = $this->warehousehub_lib->insertOrder($save);
                }
                $this->session->set_flashdata('success', 'Hub File Import Successfull');
                redirect('admin/warehouse_hub', true);
            }
        }else{
            $this->data['error'] = validation_errors();
            // echo $this->data['error'];die;
			$this->session->set_flashdata('error', $this->data['error']);
            redirect('admin/warehouse_hub', true);
        }
	}
	
	public function couriers_hub_list(){
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'expand_pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()){
            $expand_pincode = $this->input->post('expand_pincode');
            $hublist = $this->warehousehub_lib->allwarehousehub($expand_pincode);
            $this->data['hublist'] = $hublist;
            $this->data['json'] = array('success' => $this->load->view('admin/warehouse_hub/courier_hub', $this->data, true));
        }else{
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }
	
	public function exportCSV()
    {
		$filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['seller_id'])){
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
		
		if (!empty($filter['pincode_id'])){
            $apply_filters['pincode_id'] = array_map('trim', explode(',', $filter['pincode_id']));
        }

        $this->data['filter'] = $filter;
		
        $filename = 'warehouse_hub_'.date('Ymd').'.csv'; 
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$filename"); 
        header("Content-Type: application/csv; ");
        $warehouses = $this->warehousehub_lib->getUserAllWarehouse(10000, 0,$apply_filters);
        $file = fopen('php://output', 'w');
        $header = array("Seller Name", "Warehouse Name", "Contact Person", "Phone", "Location", "City", "Pincode");
        fputcsv($file, $header);
        foreach ($warehouses as $wh)
        {
			$row = array(
                $wh->user_fname . ' ' . $wh->user_lname,
                $wh->name,
                $wh->contact_name,
                $wh->phone,
                $wh->address_1 .' '.$wh->address_2,
                $wh->city,
                $wh->zip,
            );
            $pincode = $wh->zip;
            $warehousehub = $this->warehousehub_lib->getwarehousehub($pincode);
            if(count($warehousehub) != "")
            {
				fputcsv($file,$row);
                echo "\n";
				$header2 = "style='background-color:#333'";
				$header2 = array("Courier Name","Hub Contact Person","Hub Email","Hub Contact No","Hub Address","Boy Name","Contact");
                fputcsv($file,$header2);
                foreach ($warehousehub as $whub)
				{
					$hubrow = array(
						$whub->courier_name,
						$whub->person_name,
						$whub->person_email,
						$whub->person_phone,
						$whub->hub_address,
						$whub->boy_name,
						$whub->boy_contact,
					);
					fputcsv($file,$hubrow); 
                }
                echo "\n";
            }
			else
			{
				fputcsv($file, $row);
			}
        }		
		fclose($file); 
        exit; 
    }
	
	
	/*function edit_hub($hub_id = false)
	{
		if (!$hub_id)
        return false;
		$hubrecords = $this->warehousehub_lib->hubrecords($hub_id);
        $this->data['hubrecords'] = $hubrecords;
        $this->layout('admin/warehouse_hub/edit_hub_form', 'NONE');
    }*/
	
	function hub_delete($id = false){
        if (!$id)
            return false;
		$this->warehousehub_lib->deletehub($id);
        $this->session->set_flashdata('success', 'Warehouse Hub Deleted');
        redirect('admin/warehouse_hub', true);
    }
}
?>