<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Zonal_head_lib extends MY_lib {

    public function __construct() {
        parent::__construct();

        $this->CI->load->model('admin/Zonal_head_model');
    }

    public function __call($method, $arguments){
        if (!method_exists($this->CI->Zonal_head_model, $method)){
            throw new Exception('Undefined method Zonal_head_model::' . $method . '() called');
        }
        return call_user_func_array([$this->CI->Zonal_head_model, $method], $arguments);
    }
    function uploadZonal_heads() 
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
        if (!$this->CI->form_validation->run()) {
            $this->error = validation_errors();
            return false;
        }

        if(isset($_FILES['importFile']['tmp_name']))
        {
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
                if (!$this->validate_upload_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }   
           $this->deleteAllzonalheads();
                $save = array();
                foreach ($csvData as $row_key => $row) {
                    $s = array(
                        'seller_id' => $row['Seller Id'],
                        'zone' => $row['Zone'],
                        'zh_name' => (!empty($row['Zone Head Name'])) ? $row['Zone Head Name'] : '',
                        'zh_email' => (!empty($row['Zone Head Email Id'])) ? $row['Zone Head Email Id'] : '',
                        'zh_phone' => (!empty($row['Zone Head Phone No'])) ? $row['Zone Head Phone No'] : '',
                        'arm_name' => (!empty($row['Area Manager Name'])) ? $row['Area Manager Name'] : '',
                        'arm_email' => (!empty($row['Area Manager Email Id'])) ? $row['Area Manager Email Id'] : '',
                        'arm_phone' => (!empty($row['Area Manager Phone No'])) ? $row['Area Manager Phone No'] : '',
                        'exe_name' => (!empty($row['Executive Name'])) ? $row['Executive Name'] : '',
                        'exe_email' => (!empty($row['Executive Email Id'])) ? $row['Executive Email Id'] : '',
                        'exe_phone' => (!empty($row['Executive Phone No'])) ? $row['Executive Phone No'] : '',
                       
                    );
                    $save[] = $s;
                }
                
                $this->batchInsert($save);
                return true;
        }
    }

    }

    private function validate_upload_data($data = false)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Zone Head Phone No',
                'label' => 'Zone Head Phone No',
                'rules' => 'trim|numeric|exact_length[10]',
            ),
            array(
                'field' => 'Area Manager Phone No',
                'label' => 'Area Manager Phone No',
                'rules' => 'trim|numeric|exact_length[10]',
            ),
            array(
                'field' => 'Executive Manager Phone No',
                'label' => 'Executive Manager Phone No',
                'rules' => 'trim|numeric|exact_length[10]',
            ),
            // array(
            //     'field' => 'Seller id',
            //     'label' => 'Seller Id',
            //     'rules' => 'callback_check_seller_id',
            // ),

            
        );

        $this->CI->form_validation->set_rules($config);

        if ($this->CI->form_validation->run()) {
            return true;
        } else {
            $this->error = validation_errors();
            return false;
        }
    }

    // function check_seller_id($id)
    // {
    //     if($this->input->post('seller_id'));
    //     $this->form_validation->set_message('check_seller_id', 'seller id already Exist');
    //     return false;

    // }
   
}
?>