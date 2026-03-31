<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Awb_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/awb_model');
        $this->CI->load->model('User_logs_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->awb_model, $method)) {
            throw new Exception('Undefined method awb_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->awb_model, $method], $arguments);
    }

    function uploadAWB()
    {
        $this->CI->load->library('form_validation');
        $config = array(
            array(
                'field' => 'courier_id',
                'label' => 'Courier Name',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'method',
                'label' => 'Payment Method',
                'rules' => 'trim|in_list[cod,prepaid,reverse]',
            ),
            array(
                'field' => 'mode',
                'label' => 'Mode',
                'rules' => 'trim|in_list[forward,reverse]',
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
            if (empty($csvData))
            {
                $this->error = 'Blank CSV File';
                return false;
            }
            foreach ($csvData as $row_key => $row)
            {
                if (!$this->validate_upload_data($row))
                {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }
            $courier_id     = $this->CI->input->post('courier_id');
            $payment_type   = $this->CI->input->post('method');
            $mode           = $this->CI->input->post('mode');
            $save = array();
            foreach ($csvData as $row_key => $row)
            {
                $s = array(
                    'courier_id' => $courier_id,
                    'awb_number' => $row['AWB Number'],
                    'awb_type' => $payment_type,
                    'used' => '0',
                    'mode' => $mode,
                );
                $save[] = $s;
            }
            $this->batchInsert($save);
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
                'field' => 'AWB Number',
                'label' => 'AWB Number',
                'rules' => 'trim|required|alpha_numeric',
            )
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
