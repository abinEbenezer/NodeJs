<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchise_plans_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('franchise_plans_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->franchise_plans_model, $method)) {
            throw new Exception('Undefined method cargo_plans_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->franchise_plans_model, $method], $arguments);
    }


    private function validate_upload_data($plan_id = false,$type = false,$data = false)
    {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'WEIGHT(GRAMS)',
                'label' => 'WEIGHT(GRAMS)',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'WITHIN CITY(Z1)',
                'label' => 'WITHIN CITY(Z1)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'WITHIN STATE(Z2)',
                'label' => 'WITHIN STATE(Z2)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'REGIONAL(Z3)',
                'label' => 'REGIONAL(Z3)',
                'rules' => 'trim|required',
            ),
            
            array(
                'field' => 'METRO TO METRO(Z4)',
                'label' => 'METRO TO METRO(Z4)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'SPECIAL DEST(Z5)',
                'label' => 'SPECIAL DEST(Z5)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'REST OF INDIA(Z6)',
                'label' => 'REST OF INDIA(Z6)',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'COD CHARGES',
                'label' => 'COD CHARGES',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'COD(%)',
                'label' => 'COD(%)',
                'rules' => 'trim|required',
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

    function uploadLandingPrice()
    {

        $this->CI->load->library('form_validation');

        $config = array(

            array(
                'field' => 'plan_id',
                'label' => 'Plan',
                'rules' => 'trim|numeric',
            ),
            // array(
            //     'field' => 'type',
            //     'label' => 'Type',
            //     'rules' => 'trim|required|in_list[surface,air,dropof_air,dropof_surface]',
            // ),
            array(
                'field' => 'action',
                'label' => 'Action',
                'rules' => 'trim|required|in_list[replace]',
            ),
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

            $filepath = $_FILES['importFile']['tmp_name'];

            // $csvData = $this->CI->csvreader->parse_csv($filepath);
            $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);

            if (empty($csvData)) {
                $this->error = 'Blank CSV File';
                return false;
            }

            // $courier_id = $this->CI->input->post('courier_id');
            $plan_id = $this->CI->input->post('plan_id');
            $type = explode(" ", $this->CI->input->post('type'));
            $tarif_type=$type[0];
            $mod_type=$type[1];
            // echo $type[1];
            // die();
         
           // $type = strtolower($this->CI->input->post('type'));

            foreach ($csvData as $row_key => $row) {
                if (!$this->validate_upload_data($plan_id,$type,$row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }

            $save = array();
            foreach ($csvData as $row) {

                $s = array(
                    'plan_id' => $plan_id,
                    'type' => strtolower($mod_type),
                    'weight' => $row['WEIGHT(GRAMS)'],
                    'z1' => $row['WITHIN CITY(Z1)'],
                    'z2' => $row['WITHIN STATE(Z2)'],
                    'z3' => $row['REGIONAL(Z3)'],
                    'z4' => $row['METRO TO METRO(Z4)'],
                    'z5' => $row['SPECIAL DEST(Z5)'],
                    'z6' => $row['REST OF INDIA(Z6)'],
                    'min_cod' => $row['COD CHARGES'],
                    'cod_charges' => $row['COD(%)'],
                    'tariff_type'=>strtolower($tarif_type)
                );
                $save[] = $s;
            }

            $this->deleteLandingTariff($plan_id,$mod_type,$tarif_type);
            $this->batchInsertLandingTariff($save);
            
            return true;
        }
    }
}
