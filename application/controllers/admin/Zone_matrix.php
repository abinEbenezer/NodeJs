<?php

defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class Zone_matrix extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
         $this->separator = ';';
        // Enclosure used to decorate each field
        $this->enclosure = '"';
        // Maximum row size to be used for decoding
        $this->max_row_size = 40960;
    }

    function index()
    {
        $memory_size = memory_get_usage();
        $memory_unit = array('Bytes','KB','MB','GB','TB','PB');
        // Display memory size into kb, mb etc.
        echo 'Used Memory : '.round($memory_size/pow(1024,($x=floor(log($memory_size,1024)))),2).' '.$memory_unit[$x]."\n";
        $admin_users = $this->user_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;

        $this->layout('zone_matrix/index');
    }
    public function import2(){
        error_reporting(-1);

        // Same as error_reporting(E_ALL);
        ini_set('error_reporting', E_ALL);
        print_r($_FILES);
        $file_mimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel.sheet.binary.macroEnabled.12');
        if(isset($_FILES['importFile']['name']) && in_array($_FILES['importFile']['type'], $file_mimes)) {
            echo $_FILES['importFile']['name'];
            $arr_file = explode('.', $_FILES['importFile']['name']);
            $extension = end($arr_file);
            if('csv' == $extension){
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            }
            $spreadsheet = $reader->load($_FILES['importFile']['tmp_name']);
            print_r($reader);
            $sheetData = $spreadsheet->getActiveSheet()->toArray();
            echo "<pre>";
            print_r($sheetData);

            
        }
    }
    function escape_string($data){
        $result = array();
        foreach($data as $row){
            $result[] = trim(str_replace('"', '', $row));
        }
        return $result;
    }
    function import()
    {
        echo $memory_size = memory_get_usage();
        ini_set('memory_limit', '20000M'); ini_set('max_execution_time', '6000');
        // $save_invoice=[];
        // $this->load->library('form_validation');
        // $config = array(
        //     array(
        //         'field' => 'importFile',
        //         'label' => 'Import File',
        //         'rules' => 'callback_file_check'
        //     ),
        // );
        
        // $this->form_validation->set_rules($config);
        // if ($this->form_validation->run()) {
            //$csvFile = fopen('assets/csv/Zone Matrix_10-12-2021- 1V2.csv', 'r');
        
                // Get Fields and values
                // $fields = fgetcsv($csvFile, $this->max_row_size, $this->separator, $this->enclosure);
                // $pincode = explode(',', $fields[0]);
                // $state = explode(',', $fields[1]);
                // $city = explode(',', $fields[2]);
                // $zone = explode(',', $fields[3]);
                
                $fields = file('assets/csv/z2.csv');
                $pincode = explode(',', $fields[0]);
                $state = explode(',', $fields[1]);
                $city = explode(',', $fields[2]);
                $zone = explode(',', $fields[3]);
                $row = [];
                foreach($pincode as $k=> $p)
                {
                    if($k > 0){
                    $row =  ['pincode'=>$p, 'state'=>$state[$k], 'city'=>$city[$k], 'zone' =>$zone[$k]];
                    $this->db->insert('pickup_pincodes',$row);
                    }
                }
                exit;
                
                // Store CSV data in an array
                $csvData = array();
                $i = 1;
                while(($row = fgetcsv($csvFile, $this->max_row_size, $this->separator, $this->enclosure)) !== FALSE){
                    // Skip empty lines
                    if($row != NULL){
                        $values = explode(',', $row[0]);
                        //$values = $row[0];
                        if(count($keys) == count($values)){
                            $arr        = array();
                            $new_values = array();
                            $new_values = $this->escape_string($values);
                            for($j = 0; $j < count($keys); $j++){
                                if($keys[$j] != ""){
                                    $arr[$keys[$j]] = $new_values[$j];
                                }
                            }
                            $csvData[$i] = $arr;

                            pr($arr);
                            $i++;
                        }
                    }
                }
                // Close opened CSV file
                fclose($csvFile);
            
            // } else {
            //     $this->data['error'] = validation_errors();
            //     $this->session->set_flashdata('error', $this->data['error']);
            //     redirect('admin/zone_matrix/', true);
            // }
                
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
