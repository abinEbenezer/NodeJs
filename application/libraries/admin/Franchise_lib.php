<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Franchise_lib extends MY_lib
{
    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('admin/franchise_model');
        $this->CI->load->model('User_logs_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->franchise_model, $method)) {
            throw new Exception('Undefined method franchise_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->franchise_model, $method], $arguments);
    }

    function uploadAWB()
    {
        $this->CI->load->library('form_validation');
        //pr($_POST,1);

        $config = array(
            array(
                'field' => 'user_id',
                'label' => 'Seller Name',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'courier_id',
                'label' => 'Courier Name',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'order_type',
                'label' => 'Courier Type',
                'rules' => 'trim|required|in_list[ecom,cargo]',
            ),
            array(
                'field' => 'awb_type',
                'label' => 'AWB Type',
                'rules' => 'trim|in_list[cod,prepaid]',
            ),
            array(
                'field' => 'is_parent_child',
                'label' => 'Parent Or Child',
                'rules' => 'trim|in_list[parent,child]',
            ),
            array(
                'field' => 'importFile',
                'label' => 'Import File',
                'rules' => 'callback_file_check'
            )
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
                if (!$this->validate_upload_data($row)) {
                    $this->error = 'Row no. ' . ($row_key + 1) . $this->error;
                    return false;
                }
            }
            $courier_id = $this->CI->input->post('courier_id');
            $order_type = $this->CI->input->post('order_type');
            // Log Details save in DB..
            if (isset($_POST)) {
                $user_id = $_POST['user_id'];
            }
            $get_uploadAWB = $this->CI->franchise_model->all_courier_list($user_id);
            $old_get_uploadAWB = json_encode($get_uploadAWB);
            if (!empty($get_uploadAWB)) {
                $lastid = $this->CI->User_logs_model->saveuserLogInDB($user_id, $old_get_uploadAWB, 'admin_error');
            }
            $temp_request = isset($_POST) ? $_POST : '';
            $new_request = json_encode($temp_request);
            $this->CI->User_logs_model->updateLogInDB($lastid, $user_id, 'Updated Import Courier Details.' . $new_request . ')', 'admin_error');


            if ($order_type == 'cargo') {
                $is_parent_child = $this->CI->input->post('is_parent_child');

                $save = array();
                foreach ($csvData as $row_key => $row) {
                    $s = array(
                        'courier_id' => $courier_id,
                        'awb_number' => $row['AWB Number'],
                        'awb_type' => 'cod+prepaid',
                        'is_parent_child' => $is_parent_child,
                        'used' => '0',
                        'mode' => 'forward',
                    );
                    $save[] = $s;
                }

                $this->batchInsertCargo($save);
            } else {
                $awb_type = $this->CI->input->post('awb_type');
                $save = array();
                foreach ($csvData as $row_key => $row) {
                    $s = array(
                        'courier_id' => $courier_id,
                        'awb_number' => $row['AWB Number'],
                        'awb_type' => $awb_type,
                        'used' => '0',
                        'mode' => 'forward',
                    );
                    $save[] = $s;
                }
                $this->batchInsert($save);
            }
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

    function generateNewBatchID($courier_id = false)
    {
       
        if (!$courier_id)
            return false;


        $type = 'cod';
        $courierData = $this->getByCourierID($courier_id);
        
        if (empty($courierData))
            return false;

        $this->CI->load->library('shipping/xpressbees_new_beta');
        $xb = new Xpressbees_new_beta();
       
        $getBatchId = $xb->generateBatchId($type, $courierData->api_field_1);

        $this->courier_update_batchId($courier_id, array('api_response' => json_encode($getBatchId)));

        if (strtolower($getBatchId->ReturnMessage) == 'successful') {
            $this->courier_update_batchId($courier_id, array('api_field_9' => $getBatchId->BatchID));
            if($getBatchId->BatchID){
                do_action('newbatchawb.create',$courier_id);
            }
                return true;
        } else {
                return false;
        }
    }

    function generateFranchiseNewAwb($courier_id = false)
    {
        
        if (!$courier_id)
            return false;

        $type = 'cod';
        $courierData = $this->getByCourierID($courier_id);
      
        if (empty($courierData))
            return false;

        if($courierData->api_field_6 == 'b2ch'){
            $this->generateB2chAwbSeries($courierData);
            return true;
        }

        $this->CI->load->library('shipping/xpressbees_new_beta');
        $xb = new Xpressbees_new_beta();

        $XBKey = $courierData->api_field_9;

        $batchIdData = array('user_id'=>$courierData->user_id,
            'courier_id' => $courier_id,
            'batchid' => $XBKey,
            'services_type' => 'cod+prepaid',
            'created' => date('Y-m-d H:i:s'),
            'modified' => date('Y-m-d H:i:s'));

        $data = array(
            'BusinessUnit' => 'ECOM',
            'ServiceType' => 'FORWARD',
            'BatchID' => $XBKey
        );
    
        $getAWBNoSeries = $xb->GetAWBNumberGeneratedSeries($courierData->api_field_1,$data); 
        //$this->courier_update_batchId($courier_id, array('api_response' => json_encode($getAWBNoSeries)));

            $data_item_list = array();
            if($getAWBNoSeries->ReturnMessage == 'Successful'){
                foreach($getAWBNoSeries->AWBNoSeries as $key => $AWBNoSeries){
                    $data_item_list[] = array('courier_id'=>$courier_id,
                            'awb_number' => $AWBNoSeries,
                            'awb_type' => 'cod+prepaid',
                            'used' => '0',
                            'mode' => 'forward'
                            );
                }
            
                $insertAWBNumberSr =  $this->insertAWBNumberSr($data_item_list);
                if($insertAWBNumberSr){
                    $this->insertBatchId($batchIdData);
                    return true;
                }

            }
    
        }


        function CargoAWBNumberGeneratedSeries($courier_id=false){
            
           
            $franchiseCourierDetails = $this->getByCourierID($courier_id);

            $XBaccessKey = $franchiseCourierDetails->api_field_1;
            
            $token=$this->CI->config->item('b2b_token');
            

            $this->CI->load->library('shipping/xpressbees_new_beta');
            $xb = new Xpressbees_new_beta();
            
            
            $awbdata = array(
                'xbaccesskey' => $XBaccessKey,
                'routemode' => 'Surface',
                'awbtype' => 'AWB'
            );
           
            $getAWBNoSeries = $xb->GetcargoAWBNumberGeneratedSeries($token,$awbdata); 
          
                $data_item_list = array();
                if($getAWBNoSeries->status == 'SUCCESS'){
                    foreach($getAWBNoSeries->data as $AWBNoSeries){
                        $data_item_list[] = array('courier_id'=>$courier_id,
                                'awb_number' => $AWBNoSeries,
                                'awb_type' => 'cod+prepaid',
                                'used' => '0',
                                'mode' => 'forward',
                                'is_parent_child'=>'parent'
                                );
                    }
                    
                    //$data_item_list
                   $insertAWBNumberSr =  $this->insertCargoAWBNumberSr($data_item_list);
                    //return true;

                    $mpsdata = array(
                        'xbaccesskey' => $XBaccessKey,
                        'routemode' => 'Surface',
                        'awbtype' => 'MPS'
                    );
                       
                    $getMPSNoSeries = $xb->GetcargoAWBNumberGeneratedSeries($token,$mpsdata); 
                   
                           
                        $data_mps_list = array();
                        if($getMPSNoSeries->status == 'SUCCESS'){
                            foreach($getMPSNoSeries->data as $getMPSNoSeries){
                                $data_mps_list[] = array('courier_id'=>$courier_id,
                                        'awb_number' => $getMPSNoSeries,
                                        'awb_type' => 'cod+prepaid',
                                        'used' => '0',
                                        'mode' => 'forward',
                                        'is_parent_child'=>'child'
                                        );
                            }
        
                            
                            $insertMPSNumberSr1 =  $this->insertCargoAWBNumberSr($data_mps_list);
                            return true;
                        
                        }
                
                }
            
            
    
        }


        function UpdateCargoAWBNumberGeneratedSeries($courier_id=false){
            
           
            $franchiseCourierDetails = $this->getByCourierID($courier_id);

           
            $XBaccessKey = $franchiseCourierDetails->api_field_1;
          
           
            $token=$this->CI->config->item('b2b_token');

            $this->CI->load->library('shipping/xpressbees_new_beta');
            $xb = new Xpressbees_new_beta();
            
            
            $awbdata = array(
                'xbaccesskey' => $XBaccessKey,
                'routemode' => 'Surface',
                'awbtype' => 'AWB'
            );
           
            $getAWBNoSeries = $xb->GetcargoAWBNumberGeneratedSeries($token,$awbdata); 
          
                $data_item_list = array();
                if($getAWBNoSeries->status == 'SUCCESS'){
                    foreach($getAWBNoSeries->data as $AWBNoSeries){
                        $data_item_list[] = array('courier_id'=>$courier_id,
                                'awb_number' => $AWBNoSeries,
                                'awb_type' => 'cod+prepaid',
                                'used' => '0',
                                'mode' => 'forward',
                                'is_parent_child'=>'parent'
                                );
                    }
                    
                    //$data_item_list
                   $insertAWBNumberSr =  $this->insertCargoAWBNumberSr($data_item_list);
                    //return true;
                
                }
            
           
        }

        function updateCargoMPSNumberGeneratedSeries($courier_id=false){
            
           
            $franchiseCourierDetails = $this->getByCourierID($courier_id);
           
            $XBaccessKey = $franchiseCourierDetails->api_field_1;
           
            $token=$this->CI->config->item('b2b_token');

            $this->CI->load->library('shipping/xpressbees_new_beta');
            $xb = new Xpressbees_new_beta();
            
            
            $mpsdata = array(
                'xbaccesskey' => $XBaccessKey,
                'routemode' => 'Surface',
                'awbtype' => 'MPS'
            );
               
            $getMPSNoSeries = $xb->GetcargoAWBNumberGeneratedSeries($token,$mpsdata); 
           
                   
                $data_mps_list = array();
                if($getMPSNoSeries->status == 'SUCCESS'){
                    foreach($getMPSNoSeries->data as $getMPSNoSeries){
                        $data_mps_list[] = array('courier_id'=>$courier_id,
                                'awb_number' => $getMPSNoSeries,
                                'awb_type' => 'cod+prepaid',
                                'used' => '0',
                                'mode' => 'forward',
                                'is_parent_child'=>'child'
                                );
                    }

                    
                    $insertMPSNumberSr =  $this->insertCargoAWBNumberSr($data_mps_list);
                    return true;
                
                }
    
        }

        // Generated B2ch Awb Number Jobquequ

    function generateB2chAwbSeries($courierData = array())
    {
        if (empty($courierData))
            return false;

        $this->CI->load->library('shipping/xpressbees_new_beta');
        $xb = new Xpressbees_new_beta();

        $XBKey = $courierData->api_field_9;

        $batchIdData = array(
            'user_id' => $courierData->user_id,
            'courier_id' => $courierData->courier_id,
            'batchid' => $XBKey,
            'services_type' => 'cod+prepaid',
            'created' => date('Y-m-d H:i:s'),
            'modified' => date('Y-m-d H:i:s')
        );

        $data = array(
            'BusinessUnit' => 'ECOM',
            'ServiceType' => 'FORWARD',
            'BatchID' => $XBKey
        );

        $getAWBNoSeries = $xb->GetAWBNumberGeneratedSeries($courierData->api_field_1, $data);

        $data_item_list = array();
        if ($getAWBNoSeries->ReturnMessage == 'Successful') {
            foreach ($getAWBNoSeries->AWBNoSeries as $key => $AWBNoSeries) {
                $data_item_list[] = array(
                    'courier_id' =>  $courierData->courier_id,
                    'awb_number' => $AWBNoSeries,
                    'awb_type' => 'cod+prepaid',
                    'used' => '0',
                    'mode' => 'forward'
                );
            }

            $insertAWBNumberB2ch = $this->insertAWBNumberB2ch($data_item_list);
            if ($insertAWBNumberB2ch) {
                $this->insertBatchId($batchIdData);
                return true;
            }

        }
    }


}
