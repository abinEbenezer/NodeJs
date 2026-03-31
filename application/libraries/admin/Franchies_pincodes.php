<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchies_pincodes extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/franchies_pincodes_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->franchies_pincodes_model, $method)) {
            throw new Exception('Undefined method pincode_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->franchies_pincodes_model, $method], $arguments);
    }

    function uploadPincodes()
    {
        if ($this->CI->input->post('is_franchise') == '1') {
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

            $this->deleteCourierPincodes();

                $insert = array();
                
                foreach ($csvData as $row_key => $row) {

                    
                        $insert[] = array(
                            'pincode' => $row['Pincode'],
                            'courier_id' => 0,
                            'area_code' => (!empty($row['Area Cod'])) ? $row['Area Cod'] : '',
                            'svccode' => (!empty($row['Svccode'])) ? $row['Svccode'] : '',
                            'process_code' => (!empty($row['Process Code'])) ? $row['Process Code'] : '',
                            'hubname' => (!empty($row['Hub Name'])) ? $row['Hub Name'] : '',
                            'hubzonename' => (!empty($row['Hub Zone Name'])) ? $row['Hub Zone Name'] : '',
                            'city' => (!empty($row['City'])) ? $row['City'] : '',
                            'state_code' => (!empty($row['State'])) ? $row['State'] : '',
                            'businessunit' => (!empty($row['Business Unit'])) ? $row['Business Unit'] : '',
                            'businessflow' => (!empty($row['Business Flow'])) ? $row['Business Flow'] : '',
                            'businessservice' => (!empty($row['Business Service'])) ? $row['Business Service'] : '',
                            'cod' => (!empty($row['COD'])) ? strtoupper($row['COD']) : 'N',
                            'prepaid' => (!empty($row['Prepaid'])) ? strtoupper($row['Prepaid']) : 'N',
                            'pickup' => (!empty($row['Pickup'])) ? strtoupper($row['Pickup']) : 'N',
                            'oda' => (!empty($row['Oda'])) ? strtoupper($row['Oda']) : 'N',
                            'is_reverse_pickup' => (!empty($row['Reverse Pickup'])) ? strtoupper($row['Reverse Pickup']) : 'N',
                            'isfuturedeactive' => (!empty($row['Is Future De Activate'])) ? strtoupper($row['Is Future De Activate']) : 'N',
                            'billingzone' => (!empty($row['Billing Zone'])) ? ($row['Billing Zone']) : '',
                        );
                   
                }

               
                if (!empty($insert))
                $this->batchInsert($insert);
           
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
                'field' => 'City',
                'label' => 'City',
                'rules' => 'trim',
            ),
            array(
                'field' => 'State',
                'label' => 'State',
                'rules' => 'trim',
            ),
            array(
                'field' => 'COD',
                'label' => 'COD',
                'rules' => 'trim|in_list[Y,N,y,n]',
            ),
            array(
                'field' => 'Prepaid',
                'label' => 'Prepaid',
                'rules' => 'trim|in_list[Y,N,y,n]',
            ),
            array(
                'field' => 'Pickup',
                'label' => 'Pickup',
                'rules' => 'trim|in_list[Y,N,y,n]',
            ),
            array(
                'field' => 'Area Code',
                'label' => 'Area Code',
                'rules' => 'trim',
            ),
            array(
                'field' => 'Reverse Pickup',
                'label' => 'Reverse Pickup',
                'rules' => 'trim|in_list[Y,N,y,n]',
            ),
            array(
                'field' => 'ODA',
                'label' => 'ODA',
                'rules' => 'trim|in_list[Y,N,y,n]',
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
