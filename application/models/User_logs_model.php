<?php

class User_logs_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'user_logs';
    }


    function saveLogInDB($channel = 'log', $message = false, $data = array(), $user_id = false)
    {
        
        $data = json_encode($data);
        $user_id = isset($this->session->userdata('user_info')->user_id)?$this->session->userdata('user_info')->user_id:$user_id;
        
        $save = array(
            'user_id' => $user_id,
            'channel' => $channel,
            'message' => $message,
            'data' => $data,
            'created_at' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s"),
        );
        $this->db->insert($this->table, $save);
        return;
       
    }
    function saveuserLogInDB($id =false,$user_details=false, $user_id = false)
    {

        $user_id = $this->session->userdata('user_info')->user_id;
        
        $save = array(
            'user_id'     => $id,
            'employee_id' => $user_id,
            'olddetails'  => $user_details,
            'newdetails'  => '',
            'created'     => date("Y-m-d H:i:s"),
            'updated'     => date("Y-m-d H:i:s"),            
        );
        $this->db->insert('panel_log', $save);      
        return $this->db->insert_id();       
    }

    function updateLogInDB($lastid=false,$id=false,$new_details=false)
    {
        $user_id = $this->session->userdata('user_info')->user_id;
        
        $save = array(
            'user_id'     => $id,
            'employee_id' => $user_id,
            'newdetails'  => $new_details,
            'updated'     => date("Y-m-d H:i:s"),            
        );
        $this->db->where('id',$lastid);
        $this->db->update('panel_log', $save);
        return; 
    }

    function savePlanLogInDB($plan_details=false, $user_id = false)
    {

        $user_id = $this->session->userdata('user_info')->user_id;
        
        $save = array(
            'user_id'     => '',
            'employee_id' => $user_id,
            'olddetails'  => $plan_details,
            'newdetails'  => '',
            'created'     => date("Y-m-d H:i:s"),
            'updated'     => date("Y-m-d H:i:s"),            
        );
        $this->db->insert('panel_log', $save);      
        return $this->db->insert_id();       
    }

    function updatePlanLogInDB($lastid=false,$new_Plandetails=false)
    {
        $user_id = $this->session->userdata('user_info')->user_id;
        
        $save = array(
            'user_id'     => '',
            'employee_id' => $user_id,
            'newdetails'  => $new_Plandetails,
            'updated'     => date("Y-m-d H:i:s"),            
        );
        $this->db->where('id',$lastid);
        $this->db->update('panel_log', $save);
        return; 
    }
}
