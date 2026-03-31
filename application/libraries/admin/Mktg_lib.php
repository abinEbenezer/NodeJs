<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Mktg_lib extends MY_lib {

    public function __construct() {
        parent::__construct();
        $this->CI->load->model('admin/mktg_model');
    }

    public function __call($method, $arguments) {
        if (!method_exists($this->CI->mktg_model, $method)) {
            throw new Exception('Undefined method mktg_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->mktg_model, $method], $arguments);
    }

    function uploadSpend() {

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


        //upoad config
        $upload_config['upload_path'] = 'assets/mktg_spends/';
        $upload_config['allowed_types'] = 'csv';
        $upload_config['file_name'] = time() . rand(1111, 9999);

        $this->CI->load->library('upload', $upload_config);

        if (!$this->CI->upload->do_upload('importFile')) {
            $this->error = $this->CI->upload->display_errors();
        }

        //upload successfull
        $file_info = $this->CI->upload->data();

        $this->CI->load->library('csvreader');


        $csvData = $this->CI->csvreader->parse_csv($_FILES['importFile']['tmp_name']);

        if (empty($csvData)) {
            $this->error = 'Blank CSV File';
            return false;
        }


        $records = array();
        foreach ($csvData as $row_key => $row) {
            if (!$this->validate_upload_data($row)) {
                $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                return false;
            }
        }

        $save = array(
            'file_name' => $file_info['file_name'],
        );

        $upload_id = $this->save_upload($save);

        foreach ($csvData as $row_key => $row) {

            $campaign_name = $row['Campaign Name'];
            $campaign_parts = explode('|', $campaign_name);
            $campaign_name = (!empty($campaign_parts[0])) ? $campaign_parts[0] : '';
            $sku = (!empty($campaign_parts[1])) ? $campaign_parts[1] : '';
            $store_name = (!empty($campaign_parts[2])) ? $campaign_parts[2] : '';

            $record = array(
                'ad_account_id' => $row['Ad Account ID'],
                'ad_account_name' => $row['Ad Account Name'],
                'reporting_date' => strtotime($row['Date']),
                'roas' => $row['ROAS'],
                'orders' => $row['Orders'],
                'amount' => $row['Amount'],
                'campaign_name' => $campaign_name,
                'sku' => $sku,
                'store' => $store_name,
                'upload_id' => $upload_id
            );
            $records[] = $record;
        }

        $this->batchInsertStats($records);

        return true;
    }

    private function validate_upload_data($data) {
        $this->CI->form_validation->set_data($data);

        $this->CI->form_validation->set_message('required', '%s is required');
        $this->CI->form_validation->set_message('alpha_numeric', 'Only Characters & Numbers are allowed in %s');
        $this->CI->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'Ad Account ID',
                'label' => 'Ad Account ID',
                'rules' => 'trim|required|numeric|min_length[6]|max_length[20]',
            ),
            array(
                'field' => 'Ad Account Name',
                'label' => 'Ad Account Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]',
            ),
            array(
                'field' => 'Date',
                'label' => 'Date',
                'rules' => 'trim|required|min_length[2]|max_length[200]|alpha_dash',
            ),
            array(
                'field' => 'Campaign Name',
                'label' => 'Campaign Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]',
            ),
            array(
                'field' => 'ROAS',
                'label' => 'ROAS',
                'rules' => 'trim|numeric|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'Orders',
                'label' => 'Orders',
                'rules' => 'trim|integer|required|min_length[1]|max_length[200]',
            ),
            array(
                'field' => 'Amount',
                'label' => 'Amount',
                'rules' => 'trim|numeric|required|min_length[1]|max_length[200]',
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

    function exportDailyReport($filter = array()) {

        $records = $this->dailyReport($filter);

        $date_array = array();
        $store_date_array = array();
        if (!empty($records)) {
            foreach ($records as $rec) {
                $date_array[$rec->reporting_date][] = $rec;
                $store_date_array[$rec->store_name][$rec->reporting_date][] = $rec;
            }
        }




        $filename = 'MKTG Daily Report.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("DD-MM-YYYY", "Day", "Total Daily Spent");
        foreach ($store_date_array as $s_key => $sa) {
            $header[] = ucwords($s_key);
            $header[] = '';
        }
        fputcsv($file, $header);
        $header = array('', '', '');
        foreach ($store_date_array as $s_key => $sa) {
            $header[] = 'Spend';
            $header[] = 'Orders';
        }
        fputcsv($file, $header);
        foreach ($date_array as $da_key => $da) {
            $row = array(
                date('d-M-Y', strtotime($da_key)),
                date('l', strtotime($da_key)),
                round(array_sum(array_column((array) $da, 'spends'))),
            );
            foreach ($store_date_array as $sd_key => $sda) {
                $row[] = (!empty($sda[$da_key])) ? round(array_sum(array_column((array) $sda[$da_key], 'spends'))) : '0';
                $row[] = (!empty($sda[$da_key])) ? round(array_sum(array_column((array) $sda[$da_key], 'order_count'))) : '0';
            }
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }
    
    function exportSKUReport($filter = array()) {

        $records = $this->skuReport($filter);

        $date_array = array();
        $sku_date_array = array();
        if (!empty($records)) {
            foreach ($records as $rec) {
                $date_array[$rec->reporting_date][] = $rec;
                $sku_date_array[$rec->sku][$rec->reporting_date][] = $rec;
            }
        }




        $filename = 'MKTG SKU Report.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("DD-MM-YYYY", "Day", "Total Daily Spent");
        foreach ($sku_date_array as $s_key => $sa) {
            $header[] = $s_key;
            $header[] = '';
        }
        fputcsv($file, $header);
        $header = array('', '', '');
        foreach ($sku_date_array as $s_key => $sa) {
            $header[] = 'Spend';
            $header[] = 'Orders';
        }
        fputcsv($file, $header);
        foreach ($date_array as $da_key => $da) {
            $row = array(
                date('d-M-Y', strtotime($da_key)),
                date('l', strtotime($da_key)),
                round(array_sum(array_column((array) $da, 'spends'))),
            );
            foreach ($sku_date_array as $sd_key => $sda) {
                $row[] = (!empty($sda[$da_key])) ? round(array_sum(array_column((array) $sda[$da_key], 'spends'))) : '0';
                $row[] = (!empty($sda[$da_key])) ? round(array_sum(array_column((array) $sda[$da_key], 'order_count'))) : '0';
            }
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

}
