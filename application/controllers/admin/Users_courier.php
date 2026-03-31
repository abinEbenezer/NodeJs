<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Users_courier extends Admin_controller{

    public function __construct() {
        parent::__construct();
		$this->load->library('admin/userscourier_lib');
        $this->load->library('admin/user_lib');
	}

    function all($user_id = false)
    {
        if ($user_id){
            return $this->user_courier_form($user_id);
        }
        else{
            $this->load->library('admin/user_lib');
            $users = $this->user_lib->getUserList();
            $this->data['users'] = $users;
            return $this->layout('users_couriers/index');
        }
    }

    function user_courier_form($user_id = false)
	{
        $user = $this->user_lib->getByID($user_id);
        if (empty($user) || $user->parent_id != '0'){
            $this->session->set_flashdata('error', 'Somthing Wrong');
            redirect(base_url('admin/users_courier/all'), true);
        }
		$courierrecords = $this->userscourier_lib->getRecordsUserID($user_id);
        $this->data['courierrecords']= $courierrecords;	
		$this->data['user'] = $user;
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->showingToUsers();
        $this->data['couriers'] = $couriers;
        return $this->layout('users_couriers/courier_visible');
    }
	
	function enabledisableform($user_id = false)
	{
		if (!$user_id)
        return false;
		$enableid	= implode(',',$this->input->post('enabledid'));
		$disableid	= implode(',',$this->input->post('disableid'));
		$getrecord = $this->userscourier_lib->getusercourierid($user_id);
		if(!empty($getrecord->id)){
			$id = $getrecord->id;
			$change_data = array(
			'user_id' => $user_id,
			'courier_ids' => $enableid,
			'disabled_couriers' => $disableid,
			);
			$this->userscourier_lib->update_courier($id,$change_data);
			$this->session->set_flashdata('success', 'Record Updated in Database Successfully');
			redirect(base_url('admin/users_courier/all/' .$user_id));
		}
        else{
			$save_data = array(
			'user_id' => $user_id,
			'courier_ids' => $enableid,
			'disabled_couriers' => $disableid,
			);
			$this->userscourier_lib->insert_courier($save_data);
			$this->session->set_flashdata('success', 'Record Saved in Database Successfully');
			redirect(base_url('admin/users_courier/all/' .$user_id));
		}
    }
}

?>