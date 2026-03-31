<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Shipmentstatus extends Admin_controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('shipping_lib');
        $this->userHasAccess('shipments');
    }

    function all() {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'shipmentstatus',
                'label' => 'Shipment Status',
                'rules' => 'required'
            ),
            array(
                'field' => 'awbnumbers',
                'label' => 'Awb Number',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $shipmentstatus = $this->input->post('shipmentstatus');
            $awbnumbers = array_map('trim', explode(',', $this->input->post('awbnumbers')));
           // pr($awbnumbers,1);
            $awb_not_exist= $update_same_status=[];
           
           for($i=0;$i<count($awbnumbers);$i++)
           {
            $AwbList = $this->shipping_lib->getByAWBsMultiple($awbnumbers[$i]);
             //pr($AwbList,1);
             
             if(!empty($AwbList))
             {
            foreach ($AwbList as $Awbl) {
                if($Awbl->ship_status!=$shipmentstatus)
                {
                do_action('shipping.status', $Awbl->id, array('ship_status' => $shipmentstatus, 'event_time' => time()));
                }
                else{
                    $update_same_status[] = $Awbl->awb_number;
                }
            }
           
        }
            else
            {
                $awb_not_exist[] = $awbnumbers[$i];
            }
        } 
        if (count($update_same_status) > 0) {
            $this->data['error']= '<b>' . implode(',', array_unique($update_same_status)) . '</b>  Shipment status is already  "'.$shipmentstatus.'"';
       
        }
        else
        if (count($awb_not_exist) > 0) {
        
            $this->data['error']= '<b>' . implode(',', array_unique($awb_not_exist)) . '</b> Awb Number does not exist';  
        }
        else
        {
            $this->data['success'] = 'AWB Shipment Status Update Successfully'; 
        }
       }
        
        else {
            $this->data['error'] = validation_errors();
        }
        $this->layout('shipment_status/index');
    }

}
