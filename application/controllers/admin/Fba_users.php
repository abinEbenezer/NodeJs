<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fba_users extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/user_lib');
        $this->load->library('admin/fba_user_lib');
        $this->userHasAccess('cargo_users');
        $this->load->helper('download');
        $this->load->library('plans_lib');
        $this->load->library('cargo_plans_lib');
        $this->load->model('User_logs_model');
        $this->load->library('franchise_plans_lib');
        $this->load->library('b2ch_plans_lib');
    }

    function all($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $status = !empty($filter['status']) ? $filter['status'] : '';

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }

        if (!empty($filter['seller_ID'])) {
            $apply_filters['seller_ID'] = array_map('trim', explode(',', $filter['seller_ID']));
        }

        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }

        if (!empty($filter['manager_id'])) {
            $apply_filters['manager_id'] = $filter['manager_id'];
        }

        if (!empty($filter['sale_manager_id'])) {
            $apply_filters['sale_manager_id'] = $filter['sale_manager_id'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        if (!empty($filter['pricing_plan'])) {
            $apply_filters['pricing_plan'] = $filter['pricing_plan'];
        }
        if (!empty($filter['support_category'])) {
            $apply_filters['support_category'] = $filter['support_category'];
        }
        if (!empty($filter['status'])) {
            $apply_filters['status'] = $filter['status'];
        }
        if (!empty($filter['kyc_done'])) {
            $apply_filters['kyc_done'] = $filter['kyc_done'];
        }
        if (!empty($filter['bank_details'])) {
            $apply_filters['bank_details'] = $filter['bank_details'];
        }
        if (!empty($filter['recharge_status'])) {
            $apply_filters['recharge_status'] = $filter['recharge_status'];
        }
        if (!empty($filter['lead_source'])) {
            $apply_filters['lead_source'] = $filter['lead_source'];
        }

        if (!empty($filter['block_status'])) {
            $apply_filters['block_status'] = $filter['block_status'];
        }

        if (!empty($filter['cl_status'])) {
            $apply_filters['cl_status'] = $filter['cl_status'];
        }

        if (!empty($filter['franchise_pricing_plan'])) {
            $apply_filters['franchise_pricing_plan'] = $filter['franchise_pricing_plan'];
        }

        if (!empty($filter['hybrid_status'])) {
            $apply_filters['hybrid_status'] = $filter['hybrid_status'];
        }

        if (!empty($filter['tags'])) {
            $apply_filters['tags'] = strtolower($filter['tags']);
        }

        $apply_filters['franchise_done'] = 'no';
        $apply_filters['src_done'] = 'no';
        $apply_filters['login_role'] = '1';
        $total_row = $this->fba_user_lib->countByUserID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/fba_users/all'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $userlist = $this->fba_user_lib->fetchByUserID($limit, $offset, $apply_filters);
        if (!empty($userlist)) {
            foreach ($userlist as $ul) {
                $ul->login_token = $this->fba_user_lib->getLoginToken($ul->id);
            }
        }
        $this->load->library('admin/user_lib');
        $seller_details = '';
        if (!empty($filter['id']))
            $seller_details = $this->fba_user_lib->getUserListFilter($filter['id']);
        $this->data['users'] = $seller_details;
        $this->data['userlist'] = $userlist;
        $this->data['filter'] = $filter;

        $admin_users = $this->fba_user_lib->getAdminUsers();
        $this->load->library('admin/zonal_lib');
        $zonal = $this->zonal_lib->get();
        $this->data['admin_users'] = $admin_users;
        $this->data['zonal'] = $zonal;
        $franchiseplan = $this->fba_user_lib->franchisePlanList();
        $this->data['franchise_plan'] = $franchiseplan;
        $this->layout('fba_user/index');
    }

    function exportCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $status = !empty($filter['status']) ? $filter['status'] : '';
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }

        if (!empty($filter['seller_ID'])) {
            $apply_filters['seller_ID'] = array_map('trim', explode(',', $filter['seller_ID']));
        }

        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }

        if (!empty($filter['manager_id'])) {
            $apply_filters['manager_id'] = $filter['manager_id'];
        }

        if (!empty($filter['sale_manager_id'])) {
            $apply_filters['sale_manager_id'] = $filter['sale_manager_id'];
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        if (!empty($filter['pricing_plan'])) {
            $apply_filters['pricing_plan'] = $filter['pricing_plan'];
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        if (!empty($filter['support_category'])) {
            $apply_filters['support_category'] = $filter['support_category'];
        }
        if (!empty($filter['status'])) {
            $apply_filters['status'] = $filter['status'];
        }
        if (!empty($filter['kyc_done'])) {
            $apply_filters['kyc_done'] = $filter['kyc_done'];
        }
        if (!empty($filter['bank_details'])) {
            $apply_filters['bank_details'] = $filter['bank_details'];
        }

        if (!empty($filter['recharge_status'])) {
            $apply_filters['recharge_status'] = $filter['recharge_status'];
        }
        if (!empty($filter['lead_source'])) {
            $apply_filters['lead_source'] = $filter['lead_source'];
        }
         if (!empty($filter['block_status'])) {
            $apply_filters['block_status'] = $filter['block_status'];
        }
        if (!empty($filter['cl_status'])) {
            $apply_filters['cl_status'] = $filter['cl_status'];
        }

        if (!empty($filter['franchise_pricing_plan'])) {
            $apply_filters['franchise_pricing_plan'] = $filter['franchise_pricing_plan'];
        }

        if (!empty($filter['franchise_pricing_plan'])) {
            $apply_filters['franchise_pricing_plan'] = $filter['franchise_pricing_plan'];
        }

        if (!empty($filter['hybrid_status'])) {
            $apply_filters['hybrid_status'] = $filter['hybrid_status'];
        }

        // $apply_filters['franchise_done'] = 'yes';
        // $apply_filters['src_done'] = 'no';
        $apply_filters['login_role'] = '1';
        $this->data['filter'] = $filter;
        $query = $this->fba_user_lib->fetchByUserIDAllExports(1000000, 0, $apply_filters);
        $this->load->library('export_db');
        $export = new Export_db();
        $export->query($query);
        $filename = 'FranchiseActiveList_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "User Id",
            "Sign up Date",
            "Verified Date",
            "Verify KYC Date",
            "Company",
            "Seller Name",
            "Seller Email",
            "Seller Contact",
            "Status",
            "Company Email",
            "Company Phone",
            "Company Type",
            "Company GST",
            "GST Constitution of Business",
            "GST Pan No.",
            "GST Taxpayer Type",
            "GST Status",
            "Company Pan Number",
            "Company Address",
            "Company City",
            "Company State",
            "Company Pincode",
            "Company Account Name",
            "Company Account Number",
            "IFSC Code",
            "Account Type",
            "Wallet Balance",
            "Wallet Limit",
            "Security Deposit",
            "Price Plan",
            "Register Date",
            "Remittance Cycle",
            "Account Manager Name",
            "Sales Person Name",
            "Lead Source",
            "Support Category",
            "Billing Block Status",
            "Credit Limit Status",
            "Franchise Pricing Plan",
            "Cargo Price Plan",
            "Remittance Freeze",
            "Remittance Freeze Reason",
            "Remittance Freeze Remarks",
            "COD Hybrid Status",
            "Users Tag",
        );

        fputcsv($file, $header);
        while ($user = $export->next()) {

            if ($user->verified == '1') {
                $userStatus = 'Active';
            }
            if ($user->verified == '2') {
                $userStatus = 'InActive';
            }
            if ($user->verified == '0') {
                $userStatus = 'Process';
            }
            if ($user->verified == '3') {
                $userStatus = 'Verify with KYC';
            }
            if ($user->parent_id != 0) {
                $userStatus = 'Seller Employee';
            }
            if ($user->verified_date == '0') {
                $varifiy_date = "";
            } else {
                $varifiy_date = date("j-M-Y", $user->verified_date);
            }
            if ($user->verify_kyc_date == '0') {
                $verify_kyc_date = "";
            } else {
                $verify_kyc_date = date("j-M-Y", $user->verify_kyc_date);
            }
            $row = array(
                $user->seller_id,
                date("j-M-Y", strtotime($user->u_created)),
                $varifiy_date,
                $verify_kyc_date,
                ucwords($user->company_name),
                ucwords($user->fname . ' ' . $user->lname),
                $user->email,
                $user->phone,
                $userStatus,
                $user->cmp_email,
                $user->cmp_phone,
                ucwords($user->companytype),
                strtoupper($user->cmp_gstno),
                strtoupper($user->constitution_of_business),
                strtoupper($user->gstin_pan_no),
                strtoupper($user->taxpayer_type),
                strtoupper($user->gstin_status),
                strtoupper($user->cmp_pan),
                $user->cmp_address,
                ucwords($user->cmp_city),
                ucwords($user->cmp_state),
                $user->cmp_pincode,
                ucwords($user->cmp_accntholder),
                $user->cmp_accno,
                strtoupper($user->cmp_accifsc),
                ucwords($user->cmp_acctype),
                $user->wallet_balance,
                $user->wallet_limit,
                $user->sd_total,
                ucwords($user->pricing_plan),
                date("j-M-Y", strtotime($user->u_created)),
                'T+' . $user->remittance_cycle,
                ucwords($user->manager_fname . ' ' . $user->manager_lname),
                //ucwords($user->sale_fname . ' ' . $user->sale_lname),
                ucwords($user->zonal_head_name),
                ucwords($user->lead_source),
                ucwords($user->support_category),
                $user->block_status,
                $user->cl_status,
                $user->franchise_pricing_plan,
                ucwords($user->cargo_pricing_plan),
                ($user->freeze_remittance == '0') ? 'No' : 'Yes',
                ucwords($user->reason_freeze_remittance),
                ucwords($user->reason_freeze_remark),
                ($user->cod_hybrid_status == '1') ? 'Non Hybrid' : 'Hybrid',
                ucwords($user->applied_tags),
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    public function processseller($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }
        if (!empty($filter['kyc_done'])) {
            $apply_filters['kyc_done'] = $filter['kyc_done'];
        }

        if (!empty($filter['bank_details'])) {
            $apply_filters['bank_details'] = $filter['bank_details'];
        }
        if (!empty($filter['recharge_status'])) {
            $apply_filters['recharge_status'] = $filter['recharge_status'];
        }

        if (!empty($filter['seller_ID'])) {
            $apply_filters['seller_ID'] = array_map('trim', explode(',', $filter['seller_ID']));
        }

        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }

        if (!empty($filter['lead_source'])) {
            $apply_filters['lead_source'] = $filter['lead_source'];
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        if (!empty($filter['manager_id'])) {
            $apply_filters['manager_id'] = $filter['manager_id'];
        }

        if (!empty($filter['sale_manager_id'])) {
            $apply_filters['sale_manager_id'] = $filter['sale_manager_id'];
        }
        $apply_filters['franchise_done'] = 'yes';

        $total_row = $this->fba_user_lib->countByUserIDprocess($apply_filters);
        $config = array(
            'base_url' => base_url('admin/fba_users/processseller'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $this->data['filter'] = $filter;
        $userlist = $this->fba_user_lib->fetchByUserIDprocess($limit, $offset, $apply_filters);
        if (!empty($userlist)) {
            foreach ($userlist as $ul) {
                $ul->login_token = $this->fba_user_lib->getLoginToken($ul->id);
            }
        }
        $this->load->library('admin/user_lib');
        $seller_details = $this->fba_user_lib->getUserprocessList($this->restricted_permissions);
        $this->data['users'] = $seller_details;
        $this->data['userlist'] = $userlist;
        $admin_users = $this->fba_user_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;
        $this->layout('fba_users/process');
    }

    function processexportCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }
        if (!empty($filter['bank_details'])) {
            $apply_filters['bank_details'] = $filter['bank_details'];
        }
        if (!empty($filter['kyc_done'])) {
            $apply_filters['kyc_done'] = $filter['kyc_done'];
        }
        if (!empty($filter['recharge_status'])) {
            $apply_filters['recharge_status'] = $filter['recharge_status'];
        }
        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }
        if (!empty($filter['lead_source'])) {
            $apply_filters['lead_source'] = $filter['lead_source'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['franchise_done'] = 'yes';

        $this->data['filter'] = $filter;
        $userlist = $this->fba_user_lib->fetchByUserIDprocess(10000, 0, $apply_filters);
        $filename = 'SellerProcessList_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Name", "Plan", "Company", "Email", "Company Contact", "LeadSquared Id", "Warehouse", "Warehouse Address", "Warehouse Phone", "Company GST", "Date", "Verified Status");
        fputcsv($file, $header);
        foreach ($userlist as $user) {
            $row = array(
                $user->fname . ' ' . $user->lname,
                $user->pricing_plan,
                $user->company_name,
                $user->email,
                $user->phone,
                $user->name,
                $user->address_1 . ' ' . $user->address_2 . ' ' . $user->city . ' ' . $user->state . ' ' . $user->zip,
                $user->pickupcell,
                $user->gst_number,
                date("j-M-Y", strtotime($user->created)),
                ($user->verified == '1') ? 'Yes' : 'No',
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    public function verifyusers()
    {
        $userids = $this->input->post('ids');
        $get_verifyusers = $this->fba_user_lib->all_UsersComp_list($userids);
        $old_verifyusers = json_encode($get_verifyusers);
        if (!empty($get_verifyusers)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($userids, $old_verifyusers, 'admin_Franchise_error');
        }
        $exploreids = explode(",", $userids);
        $updateverify = array(
            'verified' => '1',
        );

        /*foreach ($exploreids as $user_id) {
            $log = new Log();
            $log->update($this->user->user_id, $user_id, 'Account Verified');
        }*/
        $this->fba_user_lib->updateuserverify($exploreids, $updateverify);
        $this->User_logs_model->updateLogInDB($lastid, $userids, 'Update Verify Users -' . implode(",", $updateverify) . ')', 'admin_Franchise_error');
        $this->fba_user_lib->updateVerifyDate($exploreids);
    }

    public function updatestatus()
    {
        $userids = $this->input->post('ids');
        $stauts = $this->input->post('stauts');
        $get_updatestatus = $this->fba_user_lib->all_UsersComp_list($userids);
        $old_updatestatus = json_encode($get_updatestatus);
        if (!empty($get_updatestatus)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($userids, $old_updatestatus, 'admin_Franchise_error');
        }
        $exploreids = explode(",", $userids);
        $save = array(
            'verified' => $stauts,
        );

        $this->User_logs_model->updateLogInDB($lastid, $userids, 'Update Status -' . implode(",", $save) . ')', 'admin_Franchise_error');
        if ($stauts == 1) {
            $this->fba_user_lib->updateVerifyDate($exploreids);
        }
        if ($stauts == 3) {
            $this->fba_user_lib->updatekycVerifyDate($exploreids);
        }
        foreach ($exploreids as $id) {
            $this->fba_user_lib->update($id, $save);
        }
        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }

    public function removemanager()
    {
        $userids = $this->input->post('ids');
        $get_removemanager = $this->fba_user_lib->all_UsersComp_list($userids);
        $old_removemanager = json_encode($get_removemanager);
        if (!empty($get_removemanager)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($userids, $old_removemanager, 'admin_Franchise_error');
        }
        $exploreids = explode(",", $userids);
        $save = array(
            'account_manager_id' => '',
        );
        $this->User_logs_model->updateLogInDB($lastid, $userids, 'Update remove manager -' . implode(",", $save) . ')', 'admin_Franchise_error');
        foreach ($exploreids as $id) {
            $this->fba_user_lib->update($id, $save);
        }
    }

    public function processusers()
    {
        $userids = $this->input->post('ids');
        $exploreids = explode(",", $userids);
        $get_processusers = $this->fba_user_lib->all_UsersComp_list($userids);
        $old_processusers = json_encode($get_processusers);
        if (!empty($get_processusers)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($userids, $old_processusers, 'admin_Franchise_error');
        }
        $updateprocess = array(
            'verified' => '0',
        );
        $this->User_logs_model->updateLogInDB($lastid, $userids, 'Update Process Users -' . implode(",", $updateprocess) . ')', 'admin_Franchise_error');
        $this->fba_user_lib->updateuserprocess($exploreids, $updateprocess);
    }

    public function deleteusers()
    {
        $userids = $this->input->post('ids');
        $exploreids = explode(",", $userids);
        $this->fba_user_lib->deleteuser($exploreids);
    }

    public function viewuser($id = false)
    {
        if (!$id)
            redirect('fba_users/all', true);

        $singleuserdetail = $this->fba_user_lib->singleuserview($id);
        if($singleuserdetail[0]->is_franchise=='no' &&  $singleuserdetail[0]->login_role=='0')
        redirect('admin/fba_users/all', true);
        if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
            $this->session->set_flashdata('error', 'No permission');
            redirect('admin/fba_users/all');
        }
        if(!empty($singleuserdetail[0]->cmp_state))
        {
            $state=$singleuserdetail[0]->cmp_state;
            $zonal = $this->fba_user_lib->get_zonal($state);
            $this->data['zonal'] = $zonal;
        }
        $userwarehosuedetail = $this->fba_user_lib->sellerwarehouse($id);
        $userchanneldetail = $this->fba_user_lib->userchannelview($id);
        $selleremployeedetail = $this->fba_user_lib->selleremployeeview($id);
        $sellerrechargelogdetail = $this->fba_user_lib->sellerrechargelogview($id);
        $total_remittance = $this->fba_user_lib->total_remittance($id);
        $seller_details = $this->fba_user_lib->getUserList($this->restricted_permissions);
        $this->data['singleuserdetail'] = $singleuserdetail;
        $this->data['userwarehosuedetail'] = $userwarehosuedetail;
        $this->data['channels'] = $userchanneldetail;
        $this->data['employees'] = $selleremployeedetail;
        $this->data['rechargelogdetails'] = $sellerrechargelogdetail;
        $this->data['total_remittance'] = $total_remittance;
        $this->data['cargoplans'] = $this->cargo_plans_lib->getAllPlans();
        $this->data['franchiseplans'] = $this->franchise_plans_lib->getAllPlans();
        $this->data['b2chplans'] = $this->b2ch_plans_lib->getAllPlans();
        $this->load->library('warehousedrop_lib');
        $this->data['hub_deatils'] = $this->warehousedrop_lib->getUserHubDetails();
        $this->data['user_hub'] = $this->warehousedrop_lib->getUserhub($id);
        $this->data['user_id'] = $id;
        $this->load->library('revenue_guarantee_lib');
        if (strtolower($singleuserdetail[0]->revenue_payment_mode) == 'neft')
        {
            $this->data['revenue_neft_payment_logs'] = $this->revenue_guarantee_lib->getRevenueNeftPaymentLogs($id);
        }
        $this->data['bank_guarantee_docs'] = $this->revenue_guarantee_lib->getBankGuaranteeDocs($id);
        $this->layout('fba_user/view');
    }

    public function frachise_int_login()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $config = array(
            array(
                'field' => 'enable_disable',
                'label' => 'Enable or Disable',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
        {
            $change_data = array(
                'int_login' => $this->input->post('enable_disable'),
            );
            $this->fba_user_lib->change_enable_disable($id, $change_data);
            $this->data['json'] = array('success' => 'Now Seller Login To International Franchise');
            $this->layout(false, 'json');
            return;
        }
        else
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $singleuserdetail = $this->fba_user_lib->singleuserview($id);
        if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
            $this->session->set_flashdata('error', 'No permission');
            redirect('admin/fba_users/all');
        }
    }

    public function frachise_hub_details()
    {
      
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $city = $this->input->post('city');
        $this->load->library('warehousedrop_lib');
            
        $hubId= $this->warehousedrop_lib->getCitybyHubId($city);
     
        $config = array(
            array(
                'field' => 'seller_id',
                'label' => 'Hub Id',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
        {
            $save = array(
                'city' => implode(',',$this->input->post('city')),
                'hub_id' => $hubId->hubid,
                'user_id'=>$id
            );
          
            $this->load->library('warehousedrop_lib');
            
            $user_hub= $this->warehousedrop_lib->getUserhub($id);
            if(!empty($user_hub)){
                $this->warehousedrop_lib->update_user_hub($id,$save);
                $this->data['json'] = array('success' => 'Drop off Details update successfully');
            }else{
                $this->warehousedrop_lib->create_user_hub($save);
                $this->data['json'] = array('success' => 'Drop off Details create successfully');
            }
            
           
            $this->layout(false, 'json');
            return;
        }
        else
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $singleuserdetail = $this->fba_user_lib->singleuserview($id);
        if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
            $this->session->set_flashdata('error', 'No permission');
            redirect('admin/fba_users/all');
        }
    }

    function referral_ids($id = false)
    {
        $this->load->library('form_validation');
        $get_referralDetails = $this->fba_user_lib->all_UsersComp_list($id);
        $old_referralDetails = json_encode($get_referralDetails);
        if (!empty($get_referralDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_referralDetails, 'admin_Franchise_error');
        }
        $refid = $this->input->post('referralid');
        $config = array(
            array(
                'field' => 'referralid',
                'label' => 'Referral Id',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $this->fba_user_lib->insertreferrallink($id, $refid);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Referral Ids -' . $refid . ')', 'admin_Franchise_error');
            $this->session->set_flashdata('success', 'Refferral Id Added Successfully');
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        } else {
            $this->data['error'] = validation_errors();

            redirect(base_url('admin/fba_users/viewuser/' . $id));
        }
    }


    public function sellerplan()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $get_sellerplan = $this->fba_user_lib->all_UsersComp_list($id);
        $old_sellerplan = json_encode($get_sellerplan);
        if (!empty($get_sellerplan)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_sellerplan, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'planname',
                'label' => 'Plan',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $change_data = array(
                'pricing_plan' => $this->input->post('planname'),
            );
            $this->fba_user_lib->change_pricing_plan($id, $change_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Plan Name -' . implode(",", $change_data) . ')', 'admin_Franchise_error');
            $this->data['json'] = array('success' => 'Plan Updated Successfully');
            $this->layout(false, 'json');
            return;
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));

            $this->layout(false, 'json');
            return;
        }
        $singleuserdetail = $this->fba_user_lib->singleuserview($id);
        if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
            $this->session->set_flashdata('error', 'No permission');
            redirect('admin/fba_users/all');
        }
    }

    public function sellercargoplan()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $get_CargoPlanDetails = $this->fba_user_lib->all_UsersComp_list($id);
        $old_sellercargoplan = json_encode($get_CargoPlanDetails);
        if (!empty($get_CargoPlanDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_sellercargoplan, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'cargoplanname',
                'label' => 'Cargo Plan',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $change_data = array(
                'cargo_pricing_plan' => $this->input->post('cargoplanname'),
            );
            $this->fba_user_lib->change_cargo_pricing_plan($id, $change_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Cargo Plan Name -' . implode(",", $change_data) . ')', 'admin_Franchise_error');
            $this->data['json'] = array('success' => 'Cargo Plan Updated Successfully');
            $this->layout(false, 'json');
            return;
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));

            $this->layout(false, 'json');
            return;
        }

        $singleuserdetail = $this->fba_user_lib->singleuserview($id);
        if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
            $this->session->set_flashdata('error', 'No permission');
            redirect('admin/fba_users/all');
        }
    }


    public function Wallet_limit($id = false)
    {
        if (!$id)
            redirect('cargo_users/all', true);

        $this->load->library('form_validation');
        $get_Wallet_limit = $this->fba_user_lib->all_UsersComp_list($id);
        $old_Wallet_limit = json_encode($get_Wallet_limit);
        if (!empty($get_Wallet_limit)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_Wallet_limit, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'wallet_limit',
                'label' => 'Wallet Limit',
                'rules' => 'required|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $data = array(
                'wallet_limit' => $this->input->post('wallet_limit'),
            );
            $this->fba_user_lib->add_wallet_balance($id, $data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Wallet-' . implode(",", $data) . ')', 'admin_franchise_error');
            $this->data['success'] = "Wallet Limit Updated Successfully";
        } else {
            $this->data['error'] = validation_errors();
        }
        $singleuserdetail = $this->fba_user_lib->singleuserview($id);
        $referral_id = $singleuserdetail[0]->referral_id;
        $referral_name = $this->fba_user_lib->referral_name($referral_id);
        $userwarehosuedetail = $this->fba_user_lib->sellerwarehouse($id);
        $userchanneldetail = $this->fba_user_lib->userchannelview($id);
        $selleremployeedetail = $this->fba_user_lib->selleremployeeview($id);
        $sellercompanydetail = $this->fba_user_lib->sellercompanyview($id);
        $sellerbankdetail = $this->fba_user_lib->sellerbankview($id);
        $sellerrechargelogdetail = $this->fba_user_lib->sellerrechargelogview($id);
        $total_remittance = $this->fba_user_lib->total_remittance($id);
        $this->data['singleuserdetail'] = $singleuserdetail;
        $this->data['referral_name'] = $referral_name;
        $this->data['userwarehosuedetail'] = $userwarehosuedetail;
        $this->data['channels'] = $userchanneldetail;
        $this->data['employees'] = $selleremployeedetail;
        $this->data['companydetails'] = $sellercompanydetail;
        $this->data['bankdetails'] = $sellerbankdetail;
        $this->data['rechargelogdetails'] = $sellerrechargelogdetail;
        $this->data['total_remittance'] = $total_remittance;
        $this->data['trello_card_url'] = $this->fba_user_lib->getTrelloURL($id);        
        redirect('admin/fba_users/all');
    }

    public function selleremployee($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }

        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }

        if (!empty($filter['seller_ID'])) {
            $apply_filters['seller_ID'] = array_map('trim', explode(',', $filter['seller_ID']));
        }


        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        $total_row = $this->fba_user_lib->countByUserIDemployee($apply_filters);
        $config = array(
            'base_url' => base_url('admin/fba_users/processseller'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $this->data['filter'] = $filter;
        $employeelist = $this->fba_user_lib->fetchByUserIDemployee($limit, $offset, $apply_filters);
        if (!empty($employeelist)) {
            foreach ($employeelist as $ul) {
                $ul->login_token = $this->fba_user_lib->getLoginToken($ul->id);
            }
        }
        $this->load->library('admin/user_lib');
        $seller_details = $this->fba_user_lib->getUserprocessList($this->restricted_permissions);
        $this->data['users'] = $seller_details;
        $this->data['employeelist'] = $employeelist;
        $this->layout('fba_users/employees');
    }

    function selleremployeeCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }
        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        $this->data['filter'] = $filter;
        $userlist = $this->fba_user_lib->fetchByUserIDemployee(10000, 0, $apply_filters);
        $filename = 'EmployeeList_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Date", "Employee Name", "Email", "Permisssion");
        fputcsv($file, $header);
        foreach ($userlist as $user) {
            $row = array(
                date("j-M-Y", strtotime($user->created)),
                $user->fname,
                $user->email,
                $user->permissions,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    public function junkseller($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }

        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }

        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }

        if (!empty($filter['seller_ID'])) {
            $apply_filters['seller_ID'] = array_map('trim', explode(',', $filter['seller_ID']));
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        $total_row = $this->fba_user_lib->countByUserIDjunk($apply_filters);
        $config = array(
            'base_url' => base_url('admin/fba_users/processseller'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $this->data['filter'] = $filter;
        $userlist = $this->fba_user_lib->fetchByUserIDjunk($limit, $offset, $apply_filters);
        if (!empty($userlist)) {
            foreach ($userlist as $ul) {
                $ul->login_token = $this->fba_user_lib->getLoginToken($ul->id);
            }
        }
        $this->load->library('admin/user_lib');
        $seller_details = $this->fba_user_lib->getUserjunkList($this->restricted_permissions);
        $this->data['users'] = $seller_details;
        $this->data['userlist'] = $userlist;
        $this->layout('fba_users/junkseller');
    }

    function junksellerCSV()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = (trim($filter['start_date']) . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = (trim($filter['end_date']) . ' 23:59:59');
        }
        if (!empty($filter['email'])) {
            $apply_filters['email'] = $filter['email'];
        }
        if (!empty($filter['phone'])) {
            $apply_filters['phone'] = $filter['phone'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['franchise_done'] = 'yes';

        $this->data['filter'] = $filter;
        $userlist = $this->fba_user_lib->fetchByUserIDemployee(10000, 0, $apply_filters);
        $filename = 'EmployeeList_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array("Date", "Employee Name", "Email", "Permisssion");
        fputcsv($file, $header);
        foreach ($userlist as $user) {
            $row = array(
                date("j-M-Y", strtotime($user->created)),
                $user->fname,
                $user->email,
                $user->permissions,
            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }

    function referralform($id = false)
    {
        $this->load->library('form_validation');
        $get_referralform = $this->fba_user_lib->all_UsersComp_list($id);
        $old_referralform = json_encode($get_referralform);
        if (!empty($get_referralform)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_referralform, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'codprice',
                'label' => 'COD Price',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'prepaidprice',
                'label' => 'Prepaid Price',
                'rules' => 'required|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $change_user_data = array(
                'can_refer' => '1',
            );
            $this->fba_user_lib->change_user_referral($id, $change_user_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Refferal Price-' . implode(",", $change_user_data) . ')', 'admin_franchise_error');

            $add_refferal_price = array(
                'user_id' => $id,
                'cod' => $this->input->post('codprice'),
                'prepaid' => $this->input->post('prepaidprice'),
            );
            $this->fba_user_lib->add_user_referral($add_refferal_price);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Refferal Price-' . implode(",", $add_refferal_price) . ')', 'admin_franchise_error');

            $this->session->set_flashdata('success', 'Refferral Generated Successfully');
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        } else {
            $this->data['error'] = validation_errors();

            redirect(base_url('admin/fba_users/viewuser/' . $id));
        }
    }

    function referralupdateform($id = false)
    {

        $this->load->library('form_validation');
        $get_referralupdateform = $this->fba_user_lib->sellercmpbank($id);
        $oldDetails = json_encode($get_referralupdateform);
        if (!empty($get_referralupdateform)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $oldDetails, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'codupdateprice',
                'label' => 'COD Price',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'prepaidupdateprice',
                'label' => 'Prepaid Price',
                'rules' => 'required|numeric'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $update_refferal_price = array(
                'user_id' => $id,
                'cod' => $this->input->post('codupdateprice'),
                'prepaid' => $this->input->post('prepaidupdateprice'),
            );
            $this->fba_user_lib->update_user_referral_price($id, $update_refferal_price);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Refferal Price-' . implode(",", $update_refferal_price) . ')', 'admin_Franchise_error');
            $this->session->set_flashdata('success', 'Refferral Price Update Successfully');
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        } else {
            $this->data['error'] = validation_errors();

            redirect(base_url('admin/fba_users/viewuser/' . $id));
        }
    }

    function disablesellerreferrial($id = false)
    {
        $get_disablesellerreferrial = $this->fba_user_lib->all_UsersComp_list($id);
        $old_disablesellerreferrial = json_encode($get_disablesellerreferrial);
        if (!empty($get_disablesellerreferrial)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_disablesellerreferrial, 'admin_Franchise_error');
        }
        $change_user_data = array(
            'can_refer' => '0'
        );
        $this->fba_user_lib->disable_user_referral($id, $change_user_data);
        $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Disable Seller Referrial.' . implode(",", $change_user_data) . ')', 'admin_Franchise_error');
        $this->session->set_flashdata('success', 'Seller Refferral Disable Successfully');
        redirect(base_url('admin/fba_users/viewuser/' . $id));
    }

    function enablesellerreferrial($id = false)
    {
        $get_enablesellerreferrial = $this->fba_user_lib->all_UsersComp_list($id);
        $old_enablesellerreferrial = json_encode($get_enablesellerreferrial);
        if (!empty($get_enablesellerreferrial)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_enablesellerreferrial, 'admin_Franchise_error');
        }
        $change_user_data = array(
            'can_refer' => '1'
        );
        $this->fba_user_lib->enable_user_referral($id, $change_user_data);
        $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Enable Seller Referrial.' . implode(",", $change_user_data) . ')', 'admin_Franchise_error');
        $this->session->set_flashdata('success', 'Seller Refferral Enable Successfully');
        redirect(base_url('admin/fba_users/viewuser/' . $id));
    }

    function sellerpersonaldetailsedit()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $get_SellerDetails = $this->fba_user_lib->all_UsersComp_list($id);
        $selleroldDetails = json_encode($get_SellerDetails);
        if (!empty($get_SellerDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $selleroldDetails, 'admin_Franchise_error');
        }
        $newselleremail = $this->input->post('useremail');
        $sellerrecord  = $this->fba_user_lib->checksellerrecord($id);
        $oldemail = $sellerrecord->email;
        if ($oldemail == $newselleremail) {
            $config = array(
                array(
                    'field' => 'firstsellername',
                    'label' => 'First Seller Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'lastsellername',
                    'label' => 'Last Seller Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'editcmpname',
                    'label' => 'Company Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'useremail',
                    'label' => 'Email',
                    'rules' => 'trim|required',
                ),
                array(
                    'field' => 'editphone',
                    'label' => 'Phone',
                    'rules' => 'trim|required|exact_length[10]|integer|greater_than[0]'
                ),
                array(
                    'field' => 'editcmpphone',
                    'label' => 'Company Phone',
                    'rules' => 'trim|exact_length[10]|integer|greater_than[0]'
                ),
                array(
                    'field' => 'editaddress',
                    'label' => 'Address',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editcity',
                    'label' => 'City',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editstate',
                    'label' => 'State',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editdistrict',
                    'label' => 'District',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editpincode',
                    'label' => 'Pin Code',
                    'rules' => 'trim|numeric'
                ),
                array(
                    'field' => 'editpanno',
                    'label' => 'Pan Number',
                    'rules' => 'trim|exact_length[10]'
                ),
                array(
                    'field' => 'editgstno',
                    'label' => 'GST Number',
                    'rules' => 'trim|exact_length[15]'
                ),
                array(
                    'field' => 'gstfile',
                    'label' => 'Upload GST',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'relation',
                    'label' => 'S/o or D/o',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'age',
                    'label' => 'Age',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if (!$this->form_validation->run()) {
                $this->data['json'] = array('error' => strip_tags(validation_errors()));
                $this->layout(false, 'json');
                return;
            }
            $cmprecord  = $this->fba_user_lib->checkcmprecord($id);
            if ($cmprecord->user_id != Null) {
                $edit_seller_info = array(
                    'fname'         => $this->input->post('firstsellername'),
                    'lname'         => $this->input->post('lastsellername'),
                    'company_name'  => $this->input->post('editcmpname'),
                    'email'         => $this->input->post('useremail'),
                    'phone'         => $this->input->post('editphone'),
                );
                $edit_personal_data = array(
                    'cmp_email'     => $this->input->post('editcmpemail'),
                    'cmp_phone'     => $this->input->post('editcmpphone'),
                    'cmp_address'   => $this->input->post('editaddress'),
                    'cmp_city'      => $this->input->post('editcity'),
                    'cmp_state'     => $this->input->post('editstate'),
                    'cmp_distr'     => $this->input->post('editdistrict'),
                    'cmp_pincode'   => $this->input->post('editpincode'),
                    'cmp_pan'       => $this->input->post('editpanno'),
                    'cmp_gstno'     => $this->input->post('editgstno'),
                    'cmp_gstimg'    => $this->input->post('gstfile'),
                    'relation'      => $this->input->post('relation'),
                    'age'          => $this->input->post('age'),
                );
                $this->fba_user_lib->update_seller_details($id, $edit_seller_info);
                $this->fba_user_lib->update_seller_personal_details($id, $edit_personal_data);
                $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Seller Details.' . implode(",", $edit_seller_info) . ' Update Personal Details_' . implode(",", $edit_personal_data) . ')', 'admin_franchise_error');
                $this->data['json'] = array('success' => 'Seller Details Updated Successfully');
                $this->layout(false, 'json');
                return;
            } else {
                $edit_seller_info = array(
                    'fname'         => $this->input->post('firstsellername'),
                    'lname'         => $this->input->post('lastsellername'),
                    'company_name'  => $this->input->post('editcmpname'),
                    'phone'         => $this->input->post('editphone'),
                );

                $insert_data = array(
                    'user_id' => $id,
                    'cmp_email'     => $this->input->post('editcmpemail'),
                    'cmp_phone'     => $this->input->post('editphone'),
                    'cmp_address'   => $this->input->post('editaddress'),
                    'cmp_city'      => $this->input->post('editcity'),
                    'cmp_state'     => $this->input->post('editstate'),
                    'cmp_distr'     => $this->input->post('editdistrict'),
                    'cmp_pincode'   => $this->input->post('editpincode'),
                    'cmp_pan'       => $this->input->post('editpanno'),
                    'cmp_gstno'     => $this->input->post('editgstno'),
                    'cmp_gstimg'     => $this->input->post('gstfile'),
                    'relation'      => $this->input->post('relation'),
                    'age'          => $this->input->post('age'),
                );
                $this->fba_user_lib->update_seller_details($id, $edit_seller_info);
                $this->fba_user_lib->insert_personal($insert_data);
                $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Seller Details.' . implode(",", $edit_seller_info) . ' Update Personal Details_' . implode(",", $insert_data) . ')', 'admin_franchise_error');
                $this->data['json'] = array('success' => 'Seller Details Insert Successfully');
                $this->layout(false, 'json');
                return;
            }
        } else {
            $config = array(
                array(
                    'field' => 'firstsellername',
                    'label' => 'First Seller Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'lastsellername',
                    'label' => 'Last Seller Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'editcmpname',
                    'label' => 'Company Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'useremail',
                    'label' => 'Email',
                    'rules' => 'trim|required|callback_isEmailExist',
                ),
                array(
                    'field' => 'editphone',
                    'label' => 'Phone',
                    'rules' => 'trim|required|exact_length[10]|integer|greater_than[0]'
                ),
                array(
                    'field' => 'editcmpphone',
                    'label' => 'Company Phone',
                    'rules' => 'trim|exact_length[10]|integer|greater_than[0]'
                ),
                array(
                    'field' => 'editaddress',
                    'label' => 'Address',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editcity',
                    'label' => 'City',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editstate',
                    'label' => 'State',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editdistrict',
                    'label' => 'District',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'editpincode',
                    'label' => 'Pin Code',
                    'rules' => 'trim|numeric'
                ),
                array(
                    'field' => 'editpanno',
                    'label' => 'Pan Number',
                    'rules' => 'trim|exact_length[10]'
                ),
                array(
                    'field' => 'editgstno',
                    'label' => 'GST Number',
                    'rules' => 'trim|exact_length[15]'
                ),
                array(
                    'field' => 'gstfile',
                    'label' => 'Upload GST',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'relation',
                    'label' => 'S/o or D/o',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'age',
                    'label' => 'Age',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if (!$this->form_validation->run()) {
                $this->data['json'] = array('error' => strip_tags(validation_errors()));
                $this->layout(false, 'json');
                return;
            }
            $cmprecord  = $this->fba_user_lib->checkcmprecord($id);
            if ($cmprecord->user_id != Null) {
                $edit_seller_info = array(
                    'fname'         => $this->input->post('firstsellername'),
                    'lname'         => $this->input->post('lastsellername'),
                    'company_name'  => $this->input->post('editcmpname'),
                    'email'         => $this->input->post('useremail'),
                    'phone'         => $this->input->post('editphone'),
                );
                $edit_personal_data = array(
                    'cmp_email'     => $this->input->post('editcmpemail'),
                    'cmp_phone'     => $this->input->post('editcmpphone'),
                    'cmp_address'   => $this->input->post('editaddress'),
                    'cmp_city'      => $this->input->post('editcity'),
                    'cmp_state'     => $this->input->post('editstate'),
                    'cmp_distr'     => $this->input->post('editdistrict'),
                    'cmp_pincode'   => $this->input->post('editpincode'),
                    'cmp_pan'       => $this->input->post('editpanno'),
                    'cmp_gstno'     => $this->input->post('editgstno'),
                    'cmp_gstimg'     => $this->input->post('gstfile'),
                    'relation'      => $this->input->post('relation'),
                    'age'          => $this->input->post('age'),
                );
                $this->fba_user_lib->update_seller_details($id, $edit_seller_info);
                $this->fba_user_lib->update_seller_personal_details($id, $edit_personal_data);
                $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Seller Details.' . implode(",", $edit_seller_info) . ' Update Personal Details_' . implode(",", $edit_personal_data) . ')', 'admin_franchise_error');
                $this->data['json'] = array('success' => 'Seller Details Updated Successfully');
                $this->layout(false, 'json');
                return;
            } else {
                $edit_seller_info = array(
                    'fname'         => $this->input->post('firstsellername'),
                    'lname'         => $this->input->post('lastsellername'),
                    'company_name'  => $this->input->post('editcmpname'),
                    'phone'         => $this->input->post('editphone'),
                );

                $insert_data = array(
                    'user_id' => $id,
                    'cmp_email'     => $this->input->post('editcmpemail'),
                    'cmp_phone'     => $this->input->post('editphone'),
                    'cmp_address'   => $this->input->post('editaddress'),
                    'cmp_city'      => $this->input->post('editcity'),
                    'cmp_state'     => $this->input->post('editstate'),
                    'cmp_distr'     => $this->input->post('editdistrict'),
                    'cmp_pincode'   => $this->input->post('editpincode'),
                    'cmp_pan'       => $this->input->post('editpanno'),
                    'cmp_gstno'     => $this->input->post('editgstno'),
                    'cmp_gstimg'    => $this->input->post('gstfile'),
                    'relation'      => $this->input->post('relation'),
                    'age'           => $this->input->post('age'),
                );
                $this->fba_user_lib->update_seller_details($id, $edit_seller_info);
                $this->fba_user_lib->insert_personal($insert_data);
                $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Seller Details.' . implode(",", $edit_seller_info) . ' Update Personal Details_' . implode(",", $insert_data) . ')', 'admin_franchise_error');
                $this->data['json'] = array('success' => 'Seller Details Insert Successfully');
                $this->layout(false, 'json');
                return;
            }
        }
    }

    public function isEmailExist($newselleremail)
    {
        $this->load->library('form_validation');
        $is_exist = $this->fba_user_lib->isEmailExist($newselleremail);
        if ($is_exist) {
            $this->form_validation->set_message(
                'isEmailExist',
                'Email address is already exist.'
            );
            return false;
        } else {
            return true;
        }
    }

    function cargo_upload_cheque_img()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['chequeimage']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk))
        {
            $upload_config['upload_path'] = 'assets/seller_company_Cheque/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['chequeimage']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['chequeimage']['size'];
            if ($endext1 == "pdf" && $size > 5242880)
            {
                $this->data['json'] = array('error' => "PDF File Size Under 5 MB.");
                $this->layout(false, 'json');
                return;
            }
            else if($size > 5242880)
            {
                $this->data['json'] = array('error' => "Image File Size Under 5 MB.");
                $this->layout(false, 'json');
                return;
            }
            else
            {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/seller_company_Cheque/";
                $fileTempName = $_FILES['chequeimage']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_cmp_cheque = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                unlink($upload_folder . $image_name);
                $this->data['json'] = array('success' => $file_info_cmp_cheque);
            }
        }
        else
        {
            $this->data['json'] = array('error' => "Image File Ext. is Not Match Allow Only (jpg,png,jpeg,pdf) or File Size Is Under 5 MB");
            $this->layout(false, 'json');
            return;
        }
        $this->layout(false, 'json');
        return;
    }

    public function bankdetailsedit()
    {
        $id = $this->input->post('seller_id');

        $get_BankDetails = $this->fba_user_lib->sellercmpbank($id);
        $BankoldDetails = json_encode($get_BankDetails);
        if (!empty($get_BankDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $BankoldDetails, 'admin_franchise_error');
        }
        $config = array(
            array(
                'field' => 'cmp_accntholder',
                'label' => 'Account holder Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_accno',
                'label' => 'Account Number',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'cmp_accifsc',
                'label' => 'Bank IFSC Code',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_bankname',
                'label' => 'Bank Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_bankbranch',
                'label' => 'Bank Branch',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_bank_add',
                'label' => 'Bank Address',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_bank_city',
                'label' => 'Bank City',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_bank_state',
                'label' => 'Bank State',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'bankacctype',
                'label' => 'Account Type',
                'rules' => 'required'
            ),

            array(
                'field' => 'uploadedimage',
                'label' => 'Cancel Cheque',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $updateaccountdata = array(
                'cmp_accntholder'    => $this->input->post('cmp_accntholder'),
                'cmp_accno'          => $this->input->post('cmp_accno'),
                'cmp_acctype'        => $this->input->post('bankacctype'),
                'cmp_bankname'       => $this->input->post('cmp_bankname'),
                'cmp_bankbranch'     => $this->input->post('cmp_bankbranch'),
                'cmp_accifsc'        => $this->input->post('cmp_accifsc'),
                'cmp_bank_city'      => $this->input->post('cmp_bank_city'),
                'cmp_bank_state'     => $this->input->post('cmp_bank_state'),
                'cmp_bank_add'       => $this->input->post('cmp_bank_add'),
                'cmp_chequeimg'      => $this->input->post('uploadedimage'),
                'creation_date'      => time(),
                'modification_date'  => time(),
            );
            //pr($updateaccountdata);die;
            $cmprecord = $this->fba_user_lib->checkcmprecord($id);
            if (!empty($cmprecord)) {

                $this->fba_user_lib->update_sellercmpbank($id, $updateaccountdata);
                $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Bank Details.' . implode(",", $updateaccountdata) . ')', 'admin_franchise_error');
                $this->data['json'] = array('success' => 'Updated Bank Details Successfully');
                $this->layout(false, 'json');
                return;
            } else {
                $insertaccountdata = array(
                    'user_id'           => $id,
                    'cmp_accntholder'   => $this->input->post('cmp_accntholder'),
                    'cmp_accno'         => $this->input->post('cmp_accno'),
                    'cmp_acctype'       => $this->input->post('bankacctype'),
                    'cmp_bankname'      => $this->input->post('cmp_bankname'),
                    'cmp_bankbranch'    => $this->input->post('cmp_bankbranch'),
                    'cmp_accifsc'       => $this->input->post('cmp_accifsc'),
                    'cmp_bank_city'     => $this->input->post('cmp_bank_city'),
                    'cmp_bank_state'    => $this->input->post('cmp_bank_state'),
                    'cmp_bank_add'      => $this->input->post('cmp_bank_add'),
                    'cmp_chequeimg'     => $this->input->post('uploadedimage'),
                    'creation_date'     => time(),
                    'modification_date' => time(),
                );
                $this->fba_user_lib->insert_cmpbankdetails($insertaccountdata);
                $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Bank Details.' . implode(",", $insertaccountdata) . ')', 'admin_franchise_error');
                $this->data['json'] = array('success' => 'Insert Bank Details Successfully');
                $this->layout(false, 'json');
                return;
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            // $this->User_logs_model->updateLogInDB($lastid,$id,$this->data['json'],'admin_franchise_error'); 
            $this->layout(false, 'json');
            return;
        }
    }

    public function upload_soledoc_img()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['soleimage']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['soleimage']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['soleimage']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['soleimage']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_soledoc_img = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_soledoc_img);
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }
        //upload successfull        
        $this->layout(false, 'json');
        return;
    }

    function frachise_form_submit($id = false)
    {
        $this->load->library('form_validation');
        $interest = $this->input->post('interest');
        $officesetup = $this->input->post('officesetup');
        $currentinfra = $this->input->post('currentinfra');
        // $sid=$this->uri->segment(4);
        // $get_frachise_form_Details = $this->fba_user_lib->all_UsersComp_list($id);
        // $frachise_form = json_encode($get_frachise_form_Details);
        // if(!empty($get_frachise_form_Details))
        // {
        //     $lastid = $this->User_logs_model->saveuserLogInDB($id,$frachise_form,'admin_franchise_error');
        // }
        $config = array(
            array(
                'field' => 'interest',
                'label' => 'Business Interest',
                'rules' => 'trim|required|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'officesetup',
                'label' => 'Office Setup',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'currentinfra',
                'label' => 'Current infrastructures',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'state',
                'label' => 'State',
                'rules' => 'required'
            ),
            array(
                'field' => 'pincode',
                'label' => 'Pincode',
                'rules' => 'required'
            )
        );
        if (!empty($interest)) {
            $interest = $this->input->post('interest');
            if ($interest == 'other') {
                $interest = $this->input->post('typeinterest');
                $other_interest_rule = array(
                    'field' => 'typeinterest',
                    'label' => 'Business Interest',
                    'rules' => 'trim|required|min_length[3]|max_length[50]'
                );
                array_push($config, $other_interest_rule);
            };
        }
        if (!empty($officesetup)) {
            $officesetup = $this->input->post('officesetup');
            if ($officesetup == 'other') {
                $officesetup = $this->input->post('typeofficesetup');
                $other_officesetup_rule = array(
                    'field' => 'typeofficesetup',
                    'label' => 'Office Setup',
                    'rules' => 'trim|required'
                );
                array_push($config, $other_officesetup_rule);
            };
        }
        if (!empty($currentinfra)) {
            $currentinfra = $this->input->post('currentinfra');
            if ($currentinfra == 'other') {
                $currentinfra = $this->input->post('typecurrentinfra');
                $other_currentinfra_rule = array(
                    'field' => 'typecurrentinfra',
                    'label' => 'Current infrastructures',
                    'rules' => 'trim|required'
                );
                array_push($config, $other_currentinfra_rule);
            };
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_data = array(
                'buss_interest' => $this->input->post('interest'),
                'other_buss_interest' => $this->input->post('typeinterest'),
                'office_setup' => $this->input->post('officesetup'),
                'other_office_setup' => $this->input->post('typeofficesetup'),
                'current_infra' => $this->input->post('currentinfra'),
                'other_current_infra' => $this->input->post('typecurrentinfra'),
                'francise_state' => $this->input->post('state'),
                'frachise_pincode' => $this->input->post('pincode'),
                'status' => '1',
                'is_franchise' => 'yes',
            );
            $this->fba_user_lib->updatefranchisedetails($id, $save_data);
            // $this->User_logs_model->updateLogInDB($lastid,$id, '(Update Frachise Form Details.'.implode(",",$save_data).')','admin_franchise_error'); 
            $this->session->set_flashdata('success', 'Franchise Details Update Successfully.');
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        } else {
            $this->data['error'] = validation_errors();
            // $this->User_logs_model->updateLogInDB($lastid,$id,$this->data['error'],'admin_franchise_error'); 
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        }
        redirect(base_url('admin/fba_users/viewuser/' . $id));
    }

    public function upload_doc1()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['documentinfo1']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document_panimage/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['documentinfo1']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['documentinfo1']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_doc1 = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_doc1);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document_panimage";
                $fileTempName = $_FILES['documentinfo1']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_doc1 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_doc1);
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }
        //upload successfull  
        $this->layout(false, 'json');
        return;
    }
    public function upload_doc12()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['documentinfo12']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document_panimage/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['documentinfo12']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['documentinfo12']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_doc12 = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_doc12);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document_panimage";
                $fileTempName = $_FILES['documentinfo12']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_doc12 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_doc12);
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }
        //upload successfull  
        $this->layout(false, 'json');
        return;
    }
    public function upload_doc2()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['documentinfo2']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['documentinfo2']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['documentinfo2']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_doc2 = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_doc2);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['documentinfo2']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_doc2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_doc2);
            }
        } else {

            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }

        //upload successfull
        $this->layout(false, 'json');
        return;
    }

    public function upload_doc21()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['documentinfo21']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['documentinfo21']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['documentinfo21']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_doc21 = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_doc21);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['documentinfo21']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_doc21 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_doc21);
            }
        } else {

            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }

        //upload successfull
        $this->layout(false, 'json');
        return;
    }
    public function upload_docpp()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['documentinfopp1']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['documentinfopp1']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['documentinfopp1']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_docpp = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_docpp);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['documentinfopp1']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_docpp = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_docpp);
            }
        } else {

            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }

        //upload successfull
        $this->layout(false, 'json');
        return;
    }
    public function upload_docpp2()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['documentinfopp2']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['documentinfopp2']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['documentinfopp2']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_docpp2 = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_docpp2);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['documentinfopp2']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_docpp2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_docpp2);
            }
        } else {

            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }

        //upload successfull
        $this->layout(false, 'json');
        return;
    }

    public function upload_gstfile()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['gstfileupload']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG', 'pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/seller_company_gstimages/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['gstfileupload']['name']);
            $endext1 = end($dname1);
            $size = $_FILES['gstfileupload']['size'];
            if ($endext1 == "pdf" && $size > 10485760) {
                $file_info_uplaoad_docpp2 = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_uplaoad_docpp2);
            } else {
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/seller_company_gstimages";
                $fileTempName = $_FILES['gstfileupload']['tmp_name'];
                $image_name = $upload_config['file_name'] . '.' . strtolower($ext);
                $file_info_uplaoad_docpp2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info_uplaoad_docpp2);
            }
        } else {

            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }

        //upload successfull
        $this->layout(false, 'json');
        return;
    }

    function editsellerkycdetails()
    {
        $id = $this->input->post('seller_id');
        $companytype = $this->input->post('companytype');
        $get_kycDetails = $this->fba_user_lib->sellercmpbank($id);
        $kycoldDetails = json_encode($get_kycDetails);
        if (!empty($get_kycDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $kycoldDetails, 'admin_franchise_error');
        }

        if ($companytype == "Sole Proprietorship") {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'document_type',
                    'label' => 'Document Type',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'kycdoc_id',
                    'label' => 'Document Number',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'kycdoc_name',
                    'label' => 'Document Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'uploadedsoleimage',
                    'label' => 'Upload Picture',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $kycdata = array(
                    'user_id'           => $id,
                    'companytype'       => $companytype,
                    'document_type'     => $this->input->post('document_type'),
                    'kycdoc_id'         => $this->input->post('kycdoc_id'),
                    'kycdoc_name'       => $this->input->post('kycdoc_name'),
                    'documentimage'     => $this->input->post('uploadedsoleimage'),
                    'creation_date'     => time(),
                    'modification_date' => time(),
                );
                $cmprecord = $this->fba_user_lib->checkcmprecord($id);

                if (!empty($cmprecord->user_id)) {
                    $this->fba_user_lib->update_kycdetails($id, $kycdata);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdata) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'Sole Kyc Details Updated Successfully');
                    $this->layout(false, 'json');
                    return;
                } else {
                    $this->fba_user_lib->insert_kycdetails($kycdata);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdata) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'Sole Kyc Details Saved Successfully');
                    $this->layout(false, 'json');
                    return;
                }
            } else {
                $this->data['json'] = array('error' => strip_tags(validation_errors()));

                $this->layout(false, 'json');
                return;
            }
        } else if ($companytype == "Partnership") {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'partner_name',
                    'label' => 'Partner Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'partner_relation',
                    'label' => 'S/o or D/o',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'partner_age',
                    'label' => 'Age',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'partner_address',
                    'label' => 'Partner Address',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'cmppanno',
                    'label' => 'Company Pan No',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'cmppanname',
                    'label' => 'Company Pan Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'company_document_type',
                    'label' => 'Document Type',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'company_kycdoc_id',
                    'label' => 'Document ID',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'company_kycdoc_name',
                    'label' => 'Document Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'documentfile1',
                    'label' => 'First Document',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'documentfile2',
                    'label' => 'Second Document',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $kycdatapart = array(
                    'user_id'               => $id,
                    'companytype'           => $companytype,
                    'document_type'         => $this->input->post('company_document_type'),
                    'kycdoc_id'             => $this->input->post('company_kycdoc_id'),
                    'kycdoc_name'           => $this->input->post('company_kycdoc_name'),
                    'cmppanno'              => $this->input->post('cmppanno'),
                    'cmppanname'            => $this->input->post('cmppanname'),
                    'pancarddocumentimage'  => $this->input->post('documentfile1'),
                    'documentimage'         => $this->input->post('documentfile2'),
                    'creation_date'         => time(),
                    'modification_date'     => time(),
                    'partner_name'          => $this->input->post('partner_name'),
                    'partner_relation'      => $this->input->post('partner_relation'),
                    'partner_age'           => $this->input->post('partner_age'),
                    'partner_address'       =>  $this->input->post('partner_address'),
                );
                // pr($kycdata);die;
                $cmprecord = $this->fba_user_lib->checkcmprecord($id);

                if ($cmprecord->user_id != Null) {
                    $this->fba_user_lib->update_kycdetails($cmprecord->user_id, $kycdatapart);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdatapart) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'KYC Details Updated Successfully');
                    $this->layout(false, 'json');
                    return;
                } else {
                    $this->fba_user_lib->insert_kycdetails($kycdatapart);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdatapart) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'KYC Details Saved Successfully');
                    $this->layout(false, 'json');
                    return;
                }
            } else {
                $this->data['json'] = array('error' => strip_tags(validation_errors()));

                $this->layout(false, 'json');
                return;
            }
        } else if ($companytype == "Limited Liability Partnership") {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'llp_signatory_name',
                    'label' => 'Authorised Signatory Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'llp_in',
                    'label' => 'LLP-IN',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'cmppanno',
                    'label' => 'Company Pan No',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'cmppanname',
                    'label' => 'Company Pan Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'company_document_type',
                    'label' => 'Document Type',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'company_kycdoc_id',
                    'label' => 'Document ID',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'company_kycdoc_name',
                    'label' => 'Document Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'documentfile12',
                    'label' => 'First Document',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'documentfilell',
                    'label' => 'Second Document',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $kycdatallp = array(
                    'user_id'               => $id,
                    'companytype'           => $companytype,
                    'document_type'         => $this->input->post('company_document_type'),
                    'kycdoc_id'             => $this->input->post('company_kycdoc_id'),
                    'kycdoc_name'           => $this->input->post('company_kycdoc_name'),
                    'cmppanno'              => $this->input->post('cmppanno'),
                    'cmppanname'            => $this->input->post('cmppanname'),
                    'pancarddocumentimage'  => $this->input->post('documentfile12'),
                    'documentimage'         => $this->input->post('documentfilell'),
                    'creation_date'         => time(),
                    'modification_date'     => time(),
                    'llp_signatory_name'     => $_POST['llp_signatory_name'],
                    'llp_insignatory_name'     => $_POST['llp_in'],
                );
                $cmprecord = $this->fba_user_lib->checkcmprecord($id);

                if ($cmprecord->user_id != Null) {
                    $this->fba_user_lib->update_kycdetails($cmprecord->user_id, $kycdatallp);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdatallp) . ')', 'admin_franchise_error');

                    $this->data['json'] = array('success' => 'KYC Details Updated Successfully');
                    $this->layout(false, 'json');
                    return;
                } else {
                    $this->fba_user_lib->insert_kycdetails($kycdatallp);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdatallp) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'KYC Details Saved Successfully');
                    $this->layout(false, 'json');
                    return;
                }
            } else {
                $this->data['json'] = array('error' => strip_tags(validation_errors()));

                $this->layout(false, 'json');
                return;
            }
        } else if ($companytype == "Public Limited Company" || $companytype == "Private Limited Company") {
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field' => 'signatory_name',
                    'label' => 'Authorised Signatory Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'cin',
                    'label' => 'CIN',
                    'rules' => 'trim|required'
                ),

                array(
                    'field' => 'cmppanno',
                    'label' => 'Company Pan No',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'cmppanname',
                    'label' => 'Company Pan Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'company_document_type',
                    'label' => 'Document Type',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'company_kycdoc_id',
                    'label' => 'Document ID',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'company_kycdoc_name',
                    'label' => 'Document Name',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'documentfilepp',
                    'label' => 'First Document',
                    'rules' => 'trim|required'
                ),
                array(
                    'field' => 'documentfilepp',
                    'label' => 'Second Document',
                    'rules' => 'trim|required'
                ),
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {
                $kycdatapp = array(
                    'user_id'               => $id,
                    'companytype'           => $companytype,
                    'document_type'         => $this->input->post('company_document_type'),
                    'kycdoc_id'             => $this->input->post('company_kycdoc_id'),
                    'kycdoc_name'           => $this->input->post('company_kycdoc_name'),
                    'cmppanno'              => $this->input->post('cmppanno'),
                    'cmppanname'            => $this->input->post('cmppanname'),
                    'pancarddocumentimage'  => $this->input->post('documentfilepp'),
                    'documentimage'         => $this->input->post('documentfilepp'),
                    'creation_date'         => time(),
                    'modification_date'     => time(),
                    'signatory_name'         => $_POST['signatory_name'],
                    'cin'                     => $_POST['cin'],
                );
                $cmprecord = $this->fba_user_lib->checkcmprecord($id);

                if ($cmprecord->user_id != Null) {
                    $this->fba_user_lib->update_kycdetails($cmprecord->user_id, $kycdatapp);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdatapp) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'KYC Details Updated Successfully');
                    $this->layout(false, 'json');
                    return;
                } else {
                    $this->fba_user_lib->insert_kycdetails($kycdatapp);
                    $this->User_logs_model->updateLogInDB($lastid, $id, '(Update Kyc Details.' . implode(",", $kycdatapp) . ')', 'admin_franchise_error');
                    $this->data['json'] = array('success' => 'KYC Details Saved Successfully');
                    $this->layout(false, 'json');
                    return;
                }
            } else {
                $this->data['json'] = array('error' => strip_tags(validation_errors()));

                $this->layout(false, 'json');
                return;
            }
        }
    }

    function freeze_remittance()
    {
        $this->load->library('form_validation');
        $get_freeze_remittance = $this->fba_user_lib->all_UsersComp_list($this->input->post('seller_id'));
        $oldsfreeze_remittanceDetails = json_encode($get_freeze_remittance);
        if (!empty($get_freeze_remittance))
        {
            $lastid = $this->User_logs_model->saveuserLogInDB($this->input->post('seller_id'), $oldsfreeze_remittanceDetails, 'admin_ecom_error');
        }
        $config = array(
            array(
                'field' => 'freeze_remittance',
                'label' => 'Freeze Remittance',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'remittance_cycle',
                'label' => 'Remittance Cycle',
                'rules' => 'required'
            ),
        );
        if($this->input->post('freeze_remittance') == '1')
        {
            $config[] = array(
                'field' => 'reason_freeze_remittance',
                'label' => 'Reason for Freeze Remittance',
                'rules' => 'required',
            );
        }
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
        {
            $freeze_save = array(
                'freeze_remittance' => ($this->input->post('freeze_remittance') == '1') ? '1' : '0',
                'remittance_cycle' => $this->input->post('remittance_cycle'),
                'remittance_transfer' => $this->input->post('remittance_transfer'),
                'cod_hybrid_status' => $this->input->post('cod_hybrid_status'),
            );
            $this->fba_user_lib->change_freeze_plan($this->input->post('seller_id'), $freeze_save);
            $get_seller = $this->fba_user_lib->getsellerdata($this->input->post('seller_id'));
            if($get_seller->freeze_remittance == '0')
            {
                $remittance_freeze = array(
                    'reason_freeze_remittance' => "",
                    'reason_freeze_remark' => "",
                    'modified'          => time(),    
                );
                $this->fba_user_lib->freeze_remittance_change($this->input->post('seller_id'), $remittance_freeze);
            }
            else
            {
                $get_remittance_data = $this->fba_user_lib->getremittancedata($this->input->post('seller_id'));
                if(!empty($get_remittance_data))
                {
                    if($this->input->post('reason_freeze_remittance') != 'others')
                    {
                        $remittance_freeze = array(
                            'reason_freeze_remittance' => $this->input->post('reason_freeze_remittance'),
                            'reason_freeze_remark' => "",
                            'modified'          => time(),    
                        );
                        $this->fba_user_lib->freeze_remittance_change($this->input->post('seller_id'), $remittance_freeze);    
                    }
                    else
                    {
                        $remittance_freeze = array(
                            'reason_freeze_remittance' => $this->input->post('reason_freeze_remittance'),
                            'reason_freeze_remark' => $this->input->post('reason_freeze_remark'),
                            'modified'          => time(),    
                        );
                        $this->fba_user_lib->freeze_remittance_change($this->input->post('seller_id'), $remittance_freeze);
                    }
                }
                else
                {
                    $remittance_freeze = array(
                        'user_id'                   => $this->input->post('seller_id'),
                        'reason_freeze_remittance'  => $this->input->post('reason_freeze_remittance'),
                        'reason_freeze_remark'      => $this->input->post('reason_freeze_remark'),
                        'created'                   => time(),
                        'modified'                  => time(),
                    );
                    $this->fba_user_lib->freeze_remittance_add($remittance_freeze);
                }
            }
            $this->User_logs_model->updateLogInDB($lastid, $this->input->post('seller_id'), '(Update Freeze Remittance Details-' . implode(",", $freeze_save) . ')', 'admin_ecom_error');
            $this->data['json'] = array('success' => 'Remittance Freeze has been Updated Successfully.');
            $this->layout(false, 'json');
        }
        else
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
    }

    function assign_manager()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'manager_id',
                'label' => 'Account Manager',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'user_ids',
                'label' => 'Users',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $userids = $this->input->post('user_ids');
        $manager_id = $this->input->post('manager_id');
        $get_assign_sales = $this->fba_user_lib->all_UsersComp_list($userids);
        $old_assign_sales = json_encode($get_assign_sales);
        if (!empty($get_assign_sales)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($userids, $old_assign_sales, 'admin_Franchise_error');
        }
        if (!empty($manager_id) && !empty($userids))
            $exploreids = explode(",", $userids);
        $save = array(
            'account_manager_id' => $manager_id,
        );
        $this->User_logs_model->updateLogInDB($lastid, $userids, 'Update Assign Manager Id-' . implode(",", $save) . ')', 'admin_Franchise_error');

        foreach ($exploreids as $id) {
            $this->fba_user_lib->update($id, $save);
        }
        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }

    function assign_sales()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'sale_id',
                'label' => 'Account Manager',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'user_ids',
                'label' => 'Users',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $sale_id = $this->input->post('sale_id');
        $user_ids = $this->input->post('user_ids');
        $get_assign_sales = $this->fba_user_lib->all_UsersComp_list($user_ids);
        $old_assign_sales = json_encode($get_assign_sales);
        if (!empty($get_assign_sales)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($user_ids, $old_assign_sales, 'admin_Franchise_error');
        }
        if (!empty($sale_id) && !empty($user_ids))
            $exploreids = explode(",", $user_ids);
        $save = array(
            'sale_manager_id' => $sale_id,
        );
        $this->User_logs_model->updateLogInDB($lastid, $user_ids, 'Update Assign Manager Id-' . implode(",", $save) . ')', 'admin_Franchise_error');

        foreach ($exploreids as $id) {
            $this->fba_user_lib->update($id, $save);
        }

        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }

    function lead_source_form()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'lead_source',
                'label' => 'Lead Source',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'user_ids',
                'label' => 'Users',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $lead_source = $this->input->post('lead_source');
        $user_ids = $this->input->post('user_ids');
        $get_lead_source_form = $this->fba_user_lib->all_UsersComp_list($user_ids);
        $old_lead_source_form = json_encode($get_lead_source_form);
        if (!empty($get_lead_source_form)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($user_ids, $old_lead_source_form, 'admin_Franchise_error');
        }
        if (!empty($lead_source) && !empty($user_ids))
            $exploreids = explode(",", $user_ids);
        $save = array(
            'lead_source' => $lead_source,
        );
        $this->User_logs_model->updateLogInDB($lastid, $user_ids, 'Update lead Source form Details-' . implode(",", $save) . ')', 'admin_Franchise_error');
        foreach ($exploreids as $id) {
            $this->fba_user_lib->update($id, $save);
        }

        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }

    public function pushlead()
    {
        $userids = $this->input->post('ids');
        $exploreids = explode(",", $userids);

        foreach ($exploreids as $id) {
            do_action('users.signup', $id);
        }
    }

    public function settinguser()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $get_settingDetails = $this->fba_user_lib->all_UsersComp_list($id);
        $oldssettingDetails = json_encode($get_settingDetails);
        if (!empty($get_settingDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $oldssettingDetails, 'admin_franchise_error');
        }
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('projected_shipments', 'Projected shipments', 'numeric');
        if ($this->form_validation->run()) {
            $change_data = array();
            $change_data['projected_shipments'] = $this->input->post('projected_shipments');
            $change_data['ndr_action_type'] = $this->input->post('ndr_action_type');

            $this->fba_user_lib->update($id, $change_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, '(Update User Setting Details_Projected Shipment_' . $change_data['projected_shipments'] . '  Ndr Action Type_' . $change_data['ndr_action_type'] . ')', 'admin_Franchise_error');
            $this->data['json'] = array('success' => 'User settings successfully update');
            $this->layout(false, 'json');
            return;
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));

            $this->layout(false, 'json');
            return;
        }
    }

    public function supportcategory()
    {
        $id = $this->input->post('seller_id');
        $get_scategoryDetails = $this->fba_user_lib->all_UsersComp_list($id);
        $oldscatDetails = json_encode($get_scategoryDetails);
        if (!empty($get_scategoryDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $oldscatDetails, 'admin_franchise_error');
        }

        $change_data = array();
        $change_data['support_category'] = $this->input->post('support_category');
        $this->fba_user_lib->update($id, $change_data);
        $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Support Category Details.' . implode(",", $change_data) . ')', 'admin_franchise_error');
        $this->data['json'] = array('success' => 'Support Services successfully update');
        $this->layout(false, 'json');
        return true;
    }

    public function seller_name()
    {
        $search = $this->input->get('searchTerm');
        if (empty($search)) {
            $json = [];
        } else {
            $is_franchise = 'yes';
            $seller_details = $this->fba_user_lib->getSellerList($search, $is_franchise);
            if (!empty($seller_details)) {
                foreach ($seller_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' => $ul->user_fname . ' ' . $ul->user_lname . '(' . $ul->company_name . ')'];
                }
            }
        }
        echo json_encode($json);
        exit();
    }

    public function notesdetailsedit()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'issue',
                'label' => 'Issue',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $insertnote = array(
                'user_id' => $this->input->post('seller_id'),
                'category_issue' => $this->input->post('issue'),
                'remarks' => htmlentities($this->input->post('remarks')),
                'by_user_id' => $this->input->post('user_id'),
                'created' => time(),
            );
            $this->fba_user_lib->insert_notesdetails($insertnote);
            $this->data['json'] = array('success' => 'Record has been successfully saved');
            $this->layout(false, 'json');
            return;
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
    }

    public function revenue_guarantee($id = false)
    {
        if (empty($id) || !is_numeric($id)) {
            $this->session->set_flashdata('error', 'Invalid franchise details.');
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        }

        $this->load->library('form_validation');
        $admin_id = $this->user->user_id;
        $get_revenueDetails = $this->fba_user_lib->all_UsersComp_list($id);
        $RevenueoldDetails = json_encode($get_revenueDetails);
        if (!empty($get_revenueDetails)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $RevenueoldDetails, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'is_min_revenue',
                'label' => 'Enable/Disable Minimum Revenue Guarantee',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'min_revenue_value',
                'label' => 'Minimum Revenue Guarantee Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric|greater_than_equal_to[0]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $change_data = array();
            $change_data['is_min_revenue'] = $this->input->post('is_min_revenue');
            $change_data['min_revenue_value'] = $this->input->post('min_revenue_value');
            $this->fba_user_lib->update($id, $change_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Revenue Guarantee Details.' . implode(",", $change_data) . ')', 'admin_Franchise_error');
            $this->session->set_flashdata('success', 'Minimum revenue guarantee successfully update');
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect(base_url('admin/fba_users/viewuser/' . $id));
        }
    }

    public function revenue_change_status($id = false)
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'log_id',
                'label' => 'Log ID',
                'rules' => 'trim|numeric|required'
            ),
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'trim|numeric|in_list[0,1,2]'
            ),
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $log_id = $this->input->post('log_id');
        $status = $this->input->post('status');

        $this->load->library('revenue_guarantee_lib');
        $filter_data = $this->revenue_guarantee_lib->getRevenueNeftPaymentLogs($id, $log_id);
        if (empty($filter_data)) {
            $this->data['json'] = array('error' => 'Invalid Request');
            $this->layout(false, 'json');
            return;
        }

        if ($status == 1) {
            // not save the payment and credit the wallet
            $this->load->library('wallet_limit_lib');

            $text = ($filter_data[0]->limit_type == '1') ? 'Security Deposit' : 'Additional Security Deposit';

            $wallet = new Wallet_limit_lib(array('user_id' => $id));
            $wallet->setAmount($filter_data[0]->amount);
            $wallet->setTransactionType('credit');
            $wallet->setNotes("Credit Applied for $text Ref#" . $log_id);
            $wallet->setTxnFor($text);
            $wallet->setRefID($log_id);
            $wallet->creditDebitWalletLimit();

            /*$singleuserdetail = $this->fba_user_lib->singleuserview($id);
            if(!empty($filter_data[0]->amount)) {
                $wallet_limit = $singleuserdetail[0]->wallet_limit - $filter_data[0]->amount;
                $user_revenue_value = $singleuserdetail[0]->user_revenue_value + $filter_data[0]->amount;
                $update = array(
                    'wallet_limit' => $wallet_limit,
                    'user_revenue_value' => $user_revenue_value
                );
                $this->fba_user_lib->update($id, $update);
            }*/
        }

        $save = array(
            'status' => $status,
        );

        $this->revenue_guarantee_lib->updateRevenueNeftPayment($save, $log_id);

        $this->data['json'] = array('success' => 'Status Changed successfully');
        $this->layout(false, 'json');
        return;
    }

    function residentialdetailsedit()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('seller_id');
        $admin_id = $this->user->user_id;
        $residential_details = $this->fba_user_lib->all_UsersComp_list($id);
        $old_residential_details = json_encode($residential_details);
        if (!empty($residential_details)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($id, $old_residential_details, 'admin_Franchise_error');
        }
        $config = array(
            array(
                'field' => 'editresaddress',
                'label' => 'Residential Address',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_res_pincode',
                'label' => 'Residential Pincode',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_res_city',
                'label' => 'Residential City',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_res_state',
                'label' => 'Residential State',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'cmp_res_contact',
                'label' => 'Residential Contact',
                'rules' => 'trim|required|exact_length[10]|integer|greater_than[0]',
            ),
            array(
                'field' => 'cmp_res_alt_contact',
                'label' => 'Residential Alt Contact',
                'rules' => 'trim|required|exact_length[10]|integer|greater_than[0]'
            ),

        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $cmprecord  = $this->fba_user_lib->checkcmprecord($id);
        if ($cmprecord->user_id != Null) {
            $edit_residential_data = array(
                'cmp_res_address'     => $this->input->post('editresaddress'),
                'cmp_res_pincode'     => $this->input->post('cmp_res_pincode'),
                'cmp_res_city'        => $this->input->post('cmp_res_city'),
                'cmp_res_state'       => $this->input->post('cmp_res_state'),
                'cmp_res_contact'     => $this->input->post('cmp_res_contact'),
                'cmp_res_alt_contact' => $this->input->post('cmp_res_alt_contact')
            );
            //pr($edit_residential_data);die;
            $this->fba_user_lib->update_residential_details($id, $edit_residential_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Residential Details.' . implode(",", $edit_residential_data) . ')', 'admin_Franchise_error');
            $this->data['json'] = array('success' => 'Residential Details Updated Successfully');
            $this->layout(false, 'json');
            return;
        } else {
            $insert_data = array(
                'user_id' => $id,
                'cmp_res_address'     => $this->input->post('editresaddress'),
                'cmp_res_pincode'     => $this->input->post('cmp_res_pincode'),
                'cmp_res_city'        => $this->input->post('cmp_res_city'),
                'cmp_res_state'       => $this->input->post('cmp_res_state'),
                'cmp_res_contact'     => $this->input->post('cmp_res_contact'),
                'cmp_res_alt_contact' => $this->input->post('cmp_res_alt_contact')
            );

            $this->fba_user_lib->insert_personal($insert_data);
            $this->User_logs_model->updateLogInDB($lastid, $id, 'Update Residential Details.' . implode(",", $insert_data) . ')', 'admin_Franchise_error');
            $this->data['json'] = array('success' => 'Residential Details Updated Successfully');
            $this->layout(false, 'json');
            return;
        }
    }

    public function getrescitystate()
    {
        $pincode = $this->input->post('respincode');
        $pin_code = $this->fba_user_lib->get_rescitystate($pincode);
        if (!empty($pin_code)) {
            $arr['district'] = $pin_code['0']->city;
            $arr['state'] = $pin_code['0']->state_code;
            echo json_encode($arr);
        }
    }

    public function sms_setting()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'sms_send',
                'label' => 'Sms Send',
                'rules' => 'trim|required'
            ),

        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $send_sms = $this->input->post('sms_send');
        $user_id = $this->input->post('user_id');


        $save = array(
            'send_sms' => $send_sms,
        );

        $this->fba_user_lib->update($user_id, $save);
if($send_sms==1){
    $this->data['json'] = array('success' => 'Sms Enable successfully');
     
}else{
    $this->data['json'] = array('success' => 'Sms Disable successfully');
     
}
          $this->layout(false, 'json');
        return;
    }

    function zonal_manager()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'zonal_id',
                'label' => 'Zonal',
                'rules' => 'trim|required|numeric'
            ),
            array(
                'field' => 'user_ids',
                'label' => 'Users',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $userids = $this->input->post('user_ids');
        $zonal_id = $this->input->post('zonal_id');
        
        if (!empty($zonal_id) && !empty($userids))
            $exploreids = explode(",", $userids);
        $save = array(
            'zonal_id' => $zonal_id,
        );
       
        foreach ($exploreids as $id) {
            $this->fba_user_lib->update($id, $save);
        }
        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }



    public function sellerfranchiseplan()
    {
         $this->load->library('form_validation');
         $id = $this->input->post('seller_id');
         
         $config = array(
             array(
                 'field' => 'cargoplanname',
                 'label' => 'Franchise Plan',
                 'rules' => 'required'
             ),
         );
         $this->form_validation->set_rules($config);
         if ($this->form_validation->run()) {
             $change_data = array(
                 'franchise_pricing_plan' => $this->input->post('cargoplanname'),
             );
             $this->fba_user_lib->change_franchise_pricing_plan($id, $change_data);
             $this->data['json'] = array('success' => 'Franchise Plan Updated Successfully');
             $this->layout(false, 'json');
             return;
         } else {
             $this->data['json'] = array('error' => strip_tags(validation_errors()));
             $this->layout(false, 'json');
             return;
         }
 
         $singleuserdetail = $this->fba_user_lib->singleuserview($id);
         if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
             $this->session->set_flashdata('error', 'No permission');
             redirect('admin/users/all');
         }
	}

    //  Billing block status
    function billling_block_status(){
        
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'billing_block_type',
                'label' => 'Billing Block Status',
                'rules' => 'trim|required'
            ),

        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }

        $billing_block_type = $this->input->post('billing_block_type');
        $user_id            = $this->input->post('user_id');


        $save = array(
            'block_status' => $billing_block_type,
        );

        $this->fba_user_lib->update($user_id, $save);

        if($billing_block_type == 1){
           $this->data['json'] = array('success' => 'Billing Block successfully');

        }else{
          $this->data['json'] = array('success' => 'Billing Unblock successfully');

        }
          $this->layout(false, 'json');
        return;

    }
   

    //  credit limit code start for tat
    function credit_limit_form()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'credit_limit_status_tat_id',
                'label' => 'Credit Limit Status',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'user_ids',
                'label' => 'Users',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $status = (int)$this->input->post('credit_limit_status_tat_id');
        $user_ids = $this->input->post('user_ids');
      
        $get_lead_source_form = $this->fba_user_lib->all_UsersComp_list($user_ids);
        $status = json_encode($status);
        if (!empty($get_lead_source_form)) {
            $lastid = $this->User_logs_model->saveuserLogInDB($user_ids, $status, 'admin_Franchise_error');
        }
        if (!empty($user_ids))
            $exploreids = explode(",", $user_ids);
            $save = array(
                'cl_status' => trim($status),
            );
        $this->User_logs_model->updateLogInDB($lastid, $user_ids, 'Update lead Source form Details-' . implode(",", $save) . ')', 'admin_Franchise_error');
      
        foreach ($exploreids as $id) {
        // pr( $save ); 
            $this->fba_user_lib->update($id, $save);
        }

        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }


    function billing_block_form()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'billing_block',
                'label' => 'Billing Block Status',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'user_ids',
                'label' => 'Users',
                'rules' => 'trim|required'
            ),
        );
        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
        $billing_block_type = (int)$this->input->post('billing_block');
        $user_ids = $this->input->post('user_ids');
      
       
       
        if (!empty($user_ids))
            $exploreids = explode(",", $user_ids);
            $save = array(
                'block_status' => $billing_block_type,
            );
    
       
        foreach ($exploreids as $id) {
        // pr( $save ); 
            $this->fba_user_lib->update($id, $save);
        }

        $this->data['json'] = array('success' => 'Success');
        $this->layout(false, 'json');
    }

    function enableb2cheavy(){

        $user_id  = $this->uri->segment(4);
        $status_id  = $this->uri->segment(5);
        if($user_id || $status_id){

            $data = array('is_user_heavy' => $status_id);
            $this->fba_user_lib->update($user_id, $data);

            $this->session->set_flashdata('success', 'B2CH Heavy update successfully');
            redirect(base_url('admin/fba_users/viewuser/' . $user_id));
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect(base_url('admin/fba_users/viewuser/' . $user_id));
        }
      
    }

    /*******************************b2ch update plan*************************************/

    public function sellerb2chsplan()
    {
         $this->load->library('form_validation');
         $id = $this->input->post('seller_id');
         
         $config = array(
             array(
                 'field' => 'b2chplanname',
                 'label' => 'B2ch Plan',
                 'rules' => 'required'
             ),
         );
         $this->form_validation->set_rules($config);
         if ($this->form_validation->run()) {
             $change_data = array(
                 'b2ch_pricing_plan' => $this->input->post('b2chplanname'),
             );
             $this->fba_user_lib->change_franchise_pricing_plan($id, $change_data);
             $this->data['json'] = array('success' => 'B2ch Plan Updated Successfully');
             $this->layout(false, 'json');
             return;
         } else {
             $this->data['json'] = array('error' => strip_tags(validation_errors()));
             $this->layout(false, 'json');
             return;
         }
 
         $singleuserdetail = $this->fba_user_lib->singleuserview($id);
         if ($this->restricted_permissions && $singleuserdetail[0]->account_manager_id != $this->restricted_permissions) {
             $this->session->set_flashdata('error', 'No permission');
             redirect('admin/users/all');
         }
	}

}
