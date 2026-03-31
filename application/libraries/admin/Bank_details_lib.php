<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Bank_details_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/bank_details_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->bank_details_model, $method)) {
            throw new Exception('Undefined method bank_details_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->bank_details_model, $method], $arguments);
    }

    function uploadBanks()
    {
        $this->CI->load->library('form_validation');
        $config = array(
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            ),
        );

        $this->CI->form_validation->set_rules($config);
        if (!$this->CI->form_validation->run())
        {
            $this->error = validation_errors();
            return false;
        }
        
        if (is_uploaded_file($_FILES['importFile']['tmp_name']))
        {
            
            $this->CI->load->library('csvreader');
            
            $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);

            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_upload_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            //$this->deleteBankRecords();

            $insert = array();
            
            foreach ($csvData as $row_key => $row)
            {
                $insert[] = array(
                    'payment_identifier' => $row['IDENTIFIER'],
                    'acc_type' => $row['ACCOUNT TYPE'],
                    'bank_name' => $row['BANK NAME'],
                    'bank_ifsc' => $row['IFSC CODE'],
                    'bank_branch' => $row['BRANCH'],
                    'bank_address' => $row['BANK ADDRESS'],
                    'bank_city' => $row['CITY1'],
                    'bank_district' => $row['CITY2'],
                    'bank_state' => $row['STATE'],
                    'bank_status' => $row['STATUS'],
                );
            }
            if (!empty($insert))
            
            $this->batchInsert($insert);
            
            return true;
        }
        return true;
    }

    private function validate_upload_data($data = false)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'IDENTIFIER',
                'label' => 'IDENTIFIER',
                'rules' => 'trim|required|alpha',
            ),
            array(
                'field' => 'ACCOUNT TYPE',
                'label' => 'ACCOUNT TYPE',
                'rules' => 'trim|required|numeric|in_list[11,10]',
            ),
            array(
                'field' => 'BANK NAME',
                'label' => 'BANK NAME',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'IFSC CODE',
                'label' => 'IFSC CODE',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'BRANCH',
                'label' => 'BRANCH Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'BANK ADDRESS',
                'label' => 'BANK ADDRESS',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'CITY1',
                'label' => 'CITY 1',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'CITY2',
                'label' => 'CITY 2',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'STATE',
                'label' => 'STATE',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'STATUS',
                'label' => 'STATUS',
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
