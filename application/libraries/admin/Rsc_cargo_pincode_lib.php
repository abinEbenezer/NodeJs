<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rsc_cargo_pincode_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/rsc_cargo_pincode_model');
        $this->CI->load->model('User_logs_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->rsc_cargo_pincode_model, $method)) {
            throw new Exception('Undefined method pincode_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->rsc_cargo_pincode_model, $method], $arguments);
    }

    function uploadPincodes()
    {
        if($this->CI->input->post('is_franchise') == '1') {
            $this->CI->load->library('admin/franchise_pincode_lib');
            if (!$this->CI->franchise_pincode_lib->uploadPincodes()) {
                $this->error = $this->CI->franchise_pincode_lib->get_error();
                return false;
            } else {
                return true;
            }
        }

        $this->CI->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->CI->form_validation->set_rules($config);
        if (!$this->CI->form_validation->run()) {
            $this->error = validation_errors();
            return false;
        }

        if (is_uploaded_file($_FILES['importFile']['tmp_name'])) {
            // Load CSV reader library
            $this->CI->load->library('csvreader');
            // Parse data from CSV file

            $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);

            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_upload_data($this->CI->input->post('courier_id'), $row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }               
                $insert = array();
                $update = array();
                foreach ($csvData as $row_key => $row) {
                    $existing = $this->getCourierPincodes($row['Pincode']);

                    $existing_records = array();
                    if (!empty($existing)) {
                        foreach ($existing as $ext) {
                            $existing_records[$ext->pincode] = $ext;
                        }
                    }

                    if (array_key_exists($row['Pincode'], $existing_records)) {
                        $update[] = array(
                            'pincode' => $row['Pincode'],
                            'areacode' => (!empty($row['Area Code'])) ? $row['Area Code'] : '',
                            'svccode' => (!empty($row['Svc Code'])) ? $row['Svc Code'] : '',
                            'hubname' => (!empty($row['Hub Name'])) ? $row['Hub Name'] : '',
                            'hubzonename' => (!empty($row['Hub Zone Name'])) ? $row['Hub Zone Name'] : '',
                            'hubcity' => (!empty($row['City'])) ? $row['City'] : '',
                            'hubstate' => (!empty($row['State'])) ? $row['State'] : '',
                            'businessunit' => (!empty($row['Bussiness Unit'])) ? $row['Bussiness Unit'] : '',
                            'businessflow' => (!empty($row['Bussiness Flow'])) ? $row['Bussiness Flow'] : '',
                            'businessservice' => (!empty($row['Bussiness Service'])) ? $row['Bussiness Service'] : '',
                            'cod' => (!empty($row['Cod'])) ? strtoupper($row['Cod']) : 'N',
                            'prepaid' => (!empty($row['Prepaid'])) ? strtoupper($row['Prepaid']) : 'N',
                            'hasreversepickupservice' => (!empty($row['Reverse Pickup'])) ? strtoupper($row['Reverse Pickup']) : 'N',
                            'isfuturedeactive' => (!empty($row['Future Deactive'])) ? strtoupper($row['Future Deactive']) : 'N',
                            'billingzone' => (!empty($row['Billing Zone'])) ? ($row['Billing Zone']) : '',
                            'pickup' => (!empty($row['Pickup'])) ? strtoupper($row['Pickup']) : 'N',
                            'oda' => (!empty($row['Oda'])) ? strtoupper($row['Oda']) : 'N',
                            'on_approval' => (!empty($row['On Approval'])) ? strtoupper($row['On Approval']) : 'N',
                        );
                    } else {
                        $insert[] = array(
                            'pincode' => $row['Pincode'],
                            'areacode' => (!empty($row['Area Code'])) ? $row['Area Code'] : '',
                            'svccode' => (!empty($row['Svc Code'])) ? $row['Svc Code'] : '',
                            'hubname' => (!empty($row['Hub Name'])) ? $row['Hub Name'] : '',
                            'hubzonename' => (!empty($row['Hub Zone Name'])) ? $row['Hub Zone Name'] : '',
                            'hubcity' => (!empty($row['City'])) ? $row['City'] : '',
                            'hubstate' => (!empty($row['State'])) ? $row['State'] : '',
                            'businessunit' => (!empty($row['Bussiness Unit'])) ? $row['Bussiness Unit'] : '',
                            'businessflow' => (!empty($row['Bussiness Flow'])) ? $row['Bussiness Flow'] : '',
                            'businessservice' => (!empty($row['Bussiness Service'])) ? $row['Bussiness Service'] : '',
                            'cod' => (!empty($row['Cod'])) ? strtoupper($row['Cod']) : 'N',
                            'prepaid' => (!empty($row['Prepaid'])) ? strtoupper($row['Prepaid']) : 'N',
                            'hasreversepickupservice' => (!empty($row['Reverse Pickup'])) ? strtoupper($row['Reverse Pickup']) : 'N',
                            'isfuturedeactive' => (!empty($row['Future Deactive'])) ? strtoupper($row['Future Deactive']) : 'N',
                            'billingzone' => (!empty($row['Billing Zone'])) ? ($row['Billing Zone']) : '',
                            'pickup' => (!empty($row['Pickup'])) ? strtoupper($row['Pickup']) : 'N',
                            'oda' => (!empty($row['Oda'])) ? strtoupper($row['Oda']) : 'N',
                            'on_approval' => (!empty($row['On Approval'])) ? strtoupper($row['On Approval']) : 'N',
                        );
                    }
                }               
                if (!empty($insert))
                    $this->batchInsert($insert);
                if (!empty($update))
                    $this->batchUpdate($update);

                return true;
        }
        return true;
    }

    private function validate_upload_data($courier_id = false, $data = false)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Pincode',
                'label' => 'Pincode',
                'rules' => 'trim|required|numeric|exact_length[6]',
            ),
            array(
                'field' => 'Area Code',
                'label' => 'Area Code',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Svc Code',
                'label' => 'Svc Code',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Hub Name',
                'label' => 'Hub Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Hub Zone Name',
                'label' => 'Hub Zone Name',
                'rules' => 'trim|required',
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
                'field' => 'Bussiness Unit',
                'label' => 'Business Unit',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Bussiness Flow',
                'label' => 'Business Flow',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Bussiness Service',
                'label' => 'Business Service',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'Cod',
                'label' => 'COD',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'Prepaid',
                'label' => 'Prepaid',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            
            array(
                'field' => 'Reverse Pickup',
                'label' => 'Reverse Pickup',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'Future Deactive',
                'label' => 'Future Deactive',
                'rules' => 'trim|required|in_list[0,1]',
            ),
            array(
                'field' => 'Billing Zone',
                'label' => 'Billing Zone',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'On Approval',
                'label' => 'On Approval',
                'rules' => 'trim|required|in_list[0,1]',
            ),
        );
        
        $this->CI->form_validation->set_rules($config);

        if ($this->CI->form_validation->run()) {
            return true;
        } else {
            $this->error = validation_errors();
            return false;
        }
    }
}