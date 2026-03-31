<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class users_rsc_pincode extends Admin_controller{

    public function __construct() {
        parent::__construct();
		$this->load->library('admin/users_rsc_pincode_lib');
        $this->load->library('admin/user_lib');
		$this->load->library('admin/fba_user_lib');
		$this->user_lib = new User_lib();
		
	}

    function all($user_id = false)
    {
        if ($user_id){
            return $this->user_courier_form($user_id);
        }
        else{
            $this->load->library('admin/user_lib');
            $users = $this->fba_user_lib->getUserList();
            $this->data['users'] = $users;
            return $this->layout('users_rsc_pincode/index');
        }
    }

    function user_courier_form($user_id = false)
	{
        $user = $this->fba_user_lib->getByID($user_id);
        if (empty($user) || $user->parent_id != '0'){
            $this->session->set_flashdata('error', 'Somthing Wrong');
            redirect(base_url('admin/users_rsc_pincode/all'), true);
        }
		$courierrecords = $this->users_rsc_pincode_lib->getRecordsUserID($user_id);
        $this->data['courierrecords']= $courierrecords;	
		//pr($courierrecords); die;
		$this->data['user'] = $user;
        $this->load->library('admin/rsc_cargo_pincode_lib');
        $rscpincode = $this->rsc_cargo_pincode_lib->rscPincodeShowingToUsers();
        $this->data['rscpincode'] = $rscpincode;
        return $this->layout('users_rsc_pincode/rsc_pincode_visible');
    }
	
	function enabledisableform($user_id = false)
	{
		if (!$user_id)
        return false;
		$enableid	= implode(',',$this->input->post('enabledid'));
		$disableid	= implode(',',$this->input->post('disableid'));
		$getrecord = $this->users_rsc_pincode_lib->getusercourierid($user_id);
		if(!empty($getrecord->id)){
			$id = $getrecord->id;
			$change_data = array(
			'user_id' => $user_id,
			'rsc_pincode' => $enableid,
			'disabled_rsc_pincode' => $disableid,
			);
			$this->users_rsc_pincode_lib->update_courier($id,$change_data);
			$this->session->set_flashdata('success', 'Record Updated in Database Successfully');
			redirect(base_url('admin/users_rsc_pincode/all/' .$user_id));
		}
        else{
			$save_data = array(
			'user_id' => $user_id,
			'rsc_pincode' => $enableid,
			'disabled_rsc_pincode' => $disableid,
			);
			$this->users_rsc_pincode_lib->insert_courier($save_data);
			$this->session->set_flashdata('success', 'Record Saved in Database Successfully');
			redirect(base_url('admin/users_rsc_pincode/all/' .$user_id));
		}
    }
	function show_disable_courier() {
		$pincode = $this->input->post('pincode');
		$this->load->library('admin/rsc_cargo_pincode_lib');
        $rscpincode = $this->rsc_cargo_pincode_lib->rscPincodeShowingToUsers($pincode);
		$this->data['json'] = array('res'=>$rscpincode);   
		//pr($this->data['json']); die;
		$this->layout(false, 'json');
       
	}
}

?>