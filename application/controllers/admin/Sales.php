<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Sales extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->userHasAccess('salesreports');
        $this->load->library('admin/sales_lib');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'dashboard', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'active_accounts':
                $inner_content = $this->active_accounts();
                break;

            case 'shipment_stats':
                $inner_content = $this->shipment_stats();
                break;
            default:
                $inner_content = $this->dashboard();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('sales/view');
    }

    function dashboard()
    {
        return $this->load->view('admin/sales/pages/dashboard', $this->data, true);
    }

    function active_accounts()
    {
        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);  
        $sales_manager = !empty($user->id)? $user->id: '';
        $account_manager=   !empty($user->account_manager_id)?$user->account_manager_id:'';
        $filter = $this->input->get('filter');
        $apply_filters = array();
        
        if($user->account_manager_id==$this->user->user_id)
        {
            $apply_filters['account_manager_id']=$account_manager;
            $this->data['manager_id']=$account_manager;
        }
        else
        {
            $apply_filters['sales_manager_id']=$sales_manager;
            $this->data['manager_id']=$sales_manager;
        }
        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);

        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['sales_manager_id']))
            $apply_filters['sales_manager_id'] = $filter['sales_manager_id'];


        $active_accounts = $this->sales_lib->getActiveAccounts($apply_filters);
   
        $this->data['records'] = $active_accounts;

   
        $this->load->library('user_lib');
        $admin_users = $this->user_lib->getAdminUsers();

        $this->data['admin_users'] = $admin_users;

        $this->data['filter'] = $filter;
      

        return $this->load->view('admin/sales/pages/active_accounts', $this->data, true);
    }

    function shipment_stats()
    {
        $this->load->library('user_lib');
       
        $user = $this->user_lib->getByID($this->user->user_id);
      $sales_manager = !empty($user->id)? $user->id: '';
      $account_manager=   !empty($user->account_manager_id)?$user->account_manager_id:'';

        $filter = $this->input->get('filter');
        $apply_filters = array();
       
        if($user->account_manager_id==$this->user->user_id){
            $apply_filters['account_manager_id']=$account_manager;
            $this->data['manager_id']=$account_manager;
        }else{
            $apply_filters['sales_manager_id']=$sales_manager;
            $this->data['manager_id']=$sales_manager;
        }
        
        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);

        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['sales_manager_id']))
            $apply_filters['sales_manager_id'] = $filter['sales_manager_id'];


        $shipment_stats = $this->sales_lib->getShipmentStats($apply_filters);



        $records = array();
        if (!empty($shipment_stats))
            foreach ($shipment_stats as $stat) {
                $records[$stat->user_id]['company_name'] = $stat->company_name;
                $records[$stat->user_id]['fname'] = $stat->fname;
                $records[$stat->user_id]['lname'] = $stat->lname;
                $records[$stat->user_id]['sales_manager'] = $stat->sales_manager_fname . ' ' . $stat->sales_manager_lname;
                $records[$stat->user_id]['user_id'] = $stat->user_id;
                $records[$stat->user_id][strtolower($stat->shipment_date)] = $stat;
            }

        //pr($records, true);

        $this->data['records'] = json_decode(json_encode($records));

        $this->load->library('user_lib');
        $admin_users = $this->user_lib->getAdminUsers();

        $this->data['admin_users'] = $admin_users;

        $this->data['filter'] = $filter;

        return $this->load->view('admin/sales/pages/shipment_stats', $this->data, true);
    }
}