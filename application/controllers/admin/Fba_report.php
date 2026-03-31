<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Fba_report extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->userHasAccess('fba_reports');
        $this->load->library('admin/reports_lib');
        $this->load->library('admin/shipping_lib');
        //ini_set('display_errors', 1);
        //ini_set("error_log", "./run-error.log");
        ini_set('memory_limit', '512M');
    }

    function index()
    {
        self::v();
    }

    function v($page = 'dashboard', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'dashboard':
                $inner_content = $this->dashboard();
                break;
            case 'daily_summary':
                $inner_content = $this->daily_order_summary();
                break;
            case 'state_summary':
                $inner_content = $this->state_order_summary();
                break;
            case 'load_distribution':
                $inner_content = $this->load_distribution();
                break;
            case 'seller_wise_report':
                $inner_content = $this->seller_wise_report();
                break;

            case 'sales_team_report':
                $inner_content = $this->sales_team_report();
                break;
            case 'mps_report':
                $inner_content = $this->mps_report();
                break;    
            default:
                $inner_content = $this->dashboard();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('fba_report/view');
    }

    function dashboard()
    {
        return $this->load->view('admin/fba_report/pages/dashboard', $this->data, true);
    }



    function load_distribution()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['comparison'] = 'daily';
        $apply_filters['start_date'] = strtotime("-6 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['comparison'])) {
            $apply_filters['comparison'] = strtolower($filter['comparison']);
        }

        if (!empty($filter['manager_id'])) {
            $apply_filters['manager_id'] = $filter['manager_id'];
        }


        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        $filter['comparison'] = $apply_filters['comparison'];
        $apply_filters['login_role'] = '1';
        $apply_filters['status'] = 'franchise';
        $apply_filters['order_type'] = 'cargo';


        $stats = $this->reports_lib->seller_load_distribution($apply_filters);
        $records = array();
        if (!empty($stats))
            foreach ($stats as $stat) {
                $records[$stat->user_id]['company_name'] = $stat->company_name;
                $records[$stat->user_id]['fname'] = $stat->fname;
                $records[$stat->user_id]['lname'] = $stat->lname;
                $records[$stat->user_id]['user_id'] = $stat->user_id;
                $records[$stat->user_id][strtolower($stat->shipment_date)] = $stat;
            }

            $selleid = '';
            if (!empty($filter['seller_id'])) {
                if ($filter['seller_id'] != '') {
                    $this->load->library('admin/fba_user_lib');
                    $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
                 }
            }
      
            $this->data['seller_name'] = $selleid;
    

        $this->data['records'] = json_decode(json_encode($records));
        $this->load->library('admin/fba_user_lib');
        $admin_users = $this->fba_user_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;
        $this->data['filter'] = $filter;

        return $this->load->view('admin/fba_report/pages/load_distribution', $this->data, true);
    }

    function seller_wise_report()
    {
        return $this->load->view('admin/fba_report/pages/seller_wise_report', $this->data, true);
    }

    function kam_wise_report()
    {
        return $this->load->view('admin/fba_report/pages/kam_wise_report', $this->data, true);
    }

    function sales_team_report()
    {
        return $this->load->view('admin/fba_report/pages/sales_wise_report', $this->data, true);
    }

    function daily_order_summary($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->list_couriers(true);
        $this->data['couriers'] = $couriers;
        $filter = $this->input->get('filter');
        $apply_filters = array();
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
        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }
        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }
        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['login_role'] = '1';
        $apply_filters['status'] = 'franchise';
        $apply_filters['order_type'] = 'cargo';
        $total_row = $this->reports_lib->count_daily_order_summary($apply_filters);

        $config = array(
            'base_url' => base_url('admin/fba_report/v/daily_summary'),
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
        $shipments = $this->reports_lib->daily_order_summary($limit, $offset, $apply_filters);
        $this->load->library('admin/user_lib');
        //  $seller_details = $this->fba_user_lib->getUserList($this->restricted_permissions);
        //  $this->data['users'] = $seller_details;
        $selleid = '';
        if (!empty($filter['seller_id'])) {
            if ($filter['seller_id'] != '') {

                $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
                        }
        }

        $this->data['seller_name'] = $selleid;

        $this->data['filter'] = $filter;
        $this->data['shipments'] = $shipments;
        return $this->load->view('admin/fba_report/pages/daily_order_summary', $this->data, true);
    }

    function state_order_summary($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;

        //load courier lsit
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->list_couriers(true);
        $this->data['couriers'] = $couriers;
        $filter = $this->input->get('filter');
        $apply_filters = array();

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

        if (!empty($filter['pay_method'])) {
            $apply_filters['pay_method'] = $filter['pay_method'];
        }

        if (!empty($filter['courier_id'])) {
            $apply_filters['courier_id'] = $filter['courier_id'];
        }


        if (!empty($filter['product_name'])) {
            $apply_filters['product_name'] = $filter['product_name'];
        }

        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }

        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }
        $apply_filters['login_role'] = '1';
        $apply_filters['status'] = 'franchise';
        $apply_filters['order_type'] = 'cargo';

        $summary = $this->reports_lib->pincode_wise_summary($apply_filters);

        $this->load->config('pincodes');
        $pincode_states = $this->config->item('pincode_states');

        $states_summary = array();
        if (!empty($summary)) {
            foreach ($summary as $sum) {
                if (array_key_exists($sum->pincode_first_letter, $pincode_states)) {
                    $states_summary[$pincode_states[$sum->pincode_first_letter]][] = $sum;
                } else {
                    $states_summary['others'][] = $sum;
                }
            }

            if (!empty($states_summary)) {
                foreach ($states_summary as $state => $s_m) {
                    $states_summary[$state] = array(
                        'state' => $state,
                        'codes' => array_column($s_m, 'pincode_first_letter'),
                        'in_transit' => array_sum(array_column($s_m, 'in_transit')),
                        'delivered' => array_sum(array_column($s_m, 'delivered')),
                        'rto' => array_sum(array_column($s_m, 'rto')),
                        'exception' => array_sum(array_column($s_m, 'exception')),
                        'total' => array_sum(array_column($s_m, 'total')),
                    );
                }
            }

            array_multisort(array_column($states_summary, 'total'), SORT_DESC, $states_summary);
        }
        $this->load->library('admin/user_lib');
      //  $seller_details = $this->fba_user_lib->getUserList($this->restricted_permissions);
      //  $this->data['users'] = $seller_details;

      $selleid = '';
      if (!empty($filter['seller_id'])) {
          if($filter['seller_id'] != ''){
              
              $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
                }
      }

       $this->data['seller_name'] = $selleid;

        $this->data['filter'] = $filter;
        $this->data['shipments'] = json_decode(json_encode($states_summary));

        return $this->load->view('admin/fba_report/pages/state_wise_summary', $this->data, true);
    }

    function daily_order_summary_seller()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'expand_date',
                'label' => 'Date',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $expand_date = $this->input->post('expand_date');

            $start_date = strtotime(trim($expand_date) . ' 00:00:00');

            $end_date = strtotime(trim($expand_date) . ' 23:59:59');

            $shipments = $this->reports_lib->productWiseStatusDistribution($start_date, $end_date);

            $this->data['shipments'] = $shipments;
            $this->data['json'] = array('success' => $this->load->view('admin/reports/daily_order_summary_seller', $this->data, true));
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function state_order_summary_couriers()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'expand_state',
                'label' => 'States',
                'rules' => 'trim|required'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $expand_states = $this->input->post('expand_state');
            $expand_states = explode('_', $expand_states);

            $start_date = $this->input->post('start_date');
            $end_date = $this->input->post('end_date');

            if (!empty($start_date))
                $start_date = strtotime(trim($start_date) . ' 00:00:00');
            else
                $start_date = strtotime("first day of oct 2019 midnight");

            if (!empty($end_date))
                $end_date = strtotime(trim($end_date) . ' 23:59:59');
            else
                $end_date = time();


            $shipments = $this->reports_lib->courierWiseStateStatusDistribution($expand_states, $start_date, $end_date);

            $this->data['shipments'] = $shipments;
            $this->data['json'] = array('success' => $this->load->view('admin/reports/state_order_summary_couriers', $this->data, true));
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function kam_report()
    {
        if (empty($this->data['user_details']) || !in_array('kam_report', $this->data['user_details']->permissions)) {
            redirect(base_url());
        }
        $filter = $this->input->get('filter');
        $apply_filters = array();


        if (!empty($filter['manager_id'])) {
            $apply_filters['manager_id'] = $filter['manager_id'];
        }
        if (!empty($filter['sale_manager_id'])) {
            $apply_filters['sale_manager_id'] = $filter['sale_manager_id'];
        }
        if (!empty($filter['sellers_id'])) {
            $apply_filters['sellers_id'] = $filter['sellers_id'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }

        $order_weekly_stats = $this->reports_lib->seller_order_report_weekly($apply_filters);
        $ship_weekly_stats = $this->reports_lib->seller_ship_report_weekly($apply_filters);
        $order_monthly_stats = $this->reports_lib->seller_order_report_monthly($apply_filters);
        $ship_monthly_stats = $this->reports_lib->seller_ship_report_monthly($apply_filters);
        $user_arr = array();
        $order_record = array();
        foreach ($order_weekly_stats as $order_user) {
            $user_arr[] = $order_user->user_id;
            $order_record[$order_user->user_id][$order_user->shipment_week_ord] = $order_user->total_order;
        }
        $ship_record = array();
        foreach ($ship_weekly_stats as $ship_user) {
            $user_arr[] = $ship_user->user_id;
            $ship_record[$ship_user->user_id][$ship_user->shipment_week] = $ship_user->booked;
        }

        $order_mon_record = array();
        foreach ($order_monthly_stats as $ord_mon_user) {
            $user_arr[] = $ord_mon_user->user_id;
            $order_mon_record[$ord_mon_user->user_id][strtolower($ord_mon_user->shipment_mon_ord)] = $ord_mon_user->total_order;
        }

        $ship_mon_record = array();
        foreach ($ship_monthly_stats as $ship_mon_user) {
            $user_arr[] = $ship_mon_user->user_id;
            $ship_mon_record[$ship_mon_user->user_id][strtolower($ship_mon_user->shipment_mon)] = $ship_mon_user->booked;
        }
        $all_users_id = implode(",", array_unique($user_arr));
        $users_record =  $this->reports_lib->kam_users_data($all_users_id, $apply_filters);
        $records = array();
        if (!empty($users_record))
            foreach ($users_record as $stat) {
                $records[$stat->user_id]['company_name'] = $stat->company_name;
                $records[$stat->user_id]['seller_id'] = $stat->user_id;
                $records[$stat->user_id]['fname'] = $stat->fname;
                $records[$stat->user_id]['lname'] = $stat->lname;
                $records[$stat->user_id]['user_id'] = $stat->user_id;
                $records[$stat->user_id]['status'] = $stat->status;
                $records[$stat->user_id]['am_name'] = $stat->am_name;
                $records[$stat->user_id]['phone'] = $stat->phone;
                $records[$stat->user_id]['sm_name'] = $stat->sm_name;
                $records[$stat->user_id]['ord'] = isset($order_record[$stat->user_id]) ? $order_record[$stat->user_id] : array();
                $records[$stat->user_id]['ship'] = isset($ship_record[$stat->user_id]) ? $ship_record[$stat->user_id] : array();
                $records[$stat->user_id]['ord_mon'] = isset($order_mon_record[$stat->user_id]) ? $order_mon_record[$stat->user_id] : array();
                $records[$stat->user_id]['ship_mon'] = isset($ship_mon_record[$stat->user_id]) ? $ship_mon_record[$stat->user_id] : array();
            }
        $this->data['records'] = json_decode(json_encode($records));
        $this->load->library('admin/user_lib');
        $admin_users = $this->fba_user_lib->getAdminUsers();
        $seller_details = '';
        if (!empty($filter['sellers_id']))
            $seller_details = $this->fba_user_lib->getUserListFilter($filter['sellers_id']);

        $this->data['admin_users'] = $admin_users;
        $this->data['sellers'] = $seller_details;
        $this->data['filter'] = $filter;

        return $this->load->view('admin/fba_report/pages/kam_report', $this->data, true);
    }

    function kam_report_export()
    {
        $filter = $this->input->get('filter');
        $apply_filters = array();

        if (!empty($filter['manager_id'])) {
            $apply_filters['manager_id'] = $filter['manager_id'];
        }
        if (!empty($filter['sale_manager_id'])) {
            $apply_filters['sale_manager_id'] = $filter['sale_manager_id'];
        }
        if (!empty($filter['sellers_id'])) {
            $apply_filters['sellers_id'] = $filter['sellers_id'];
        }
        if ($this->restricted_permissions) {
            $apply_filters['account_manager_id'] = $this->user->user_id;
        }


        $stats = $this->reports_lib->seller_kam_report($apply_filters);
        $stats_month = $this->reports_lib->seller_kam_report_monthly($apply_filters);
        $notes_all = $this->reports_lib->seller_kam_notes($apply_filters);
        $notes_recoreds = array();
        if (!empty($notes_all)) {
            foreach ($notes_all as $notes) {
                if (!empty($notes->notes)) {
                    $notes_recoreds[$notes->user_id] = $notes->notes;
                }
            }
        }
        // pr($notes_recoreds);
        //die;
        $records = array();
        if (!empty($stats))
            foreach ($stats as $stat) {
                $records[$stat->user_id]['company_name'] = $stat->company_name;
                $records[$stat->user_id]['seller_id'] = $stat->user_id;
                $records[$stat->user_id]['fname'] = $stat->fname;
                $records[$stat->user_id]['lname'] = $stat->lname;
                $records[$stat->user_id]['user_id'] = $stat->user_id;
                $records[$stat->user_id]['status'] = $stat->status;
                $records[$stat->user_id]['am_name'] = $stat->am_name;
                $records[$stat->user_id]['phone'] = $stat->phone;
                $records[$stat->user_id]['sm_name'] = $stat->sm_name;

                //$records[$stat->user_id]['ship'][strtolower($stat->shipment_week)] = $stat->booked;
                if (!empty($stat->booked)) {
                    $shipArr = explode(",", $stat->booked);
                    if (is_array($shipArr)) {
                        foreach ($shipArr as $week_ship) {
                            $weekshipArr = explode("-", $week_ship);
                            $records[$stat->user_id]['ship'][$weekshipArr[0]] = $weekshipArr[1];
                        }
                    }
                }
                if (!empty($stat->total_order)) {
                    $orderArr = explode(",", $stat->total_order);
                    if (is_array($orderArr)) {
                        foreach ($orderArr as $week_order) {
                            $weekArr = explode("-", $week_order);
                            $records[$stat->user_id]['ord'][$weekArr[0]] = $weekArr[1];
                        }
                    }
                }
            }
        $records_mon = array();
        if (!empty($stats_month))
            foreach ($stats_month as $stats_mon) {

                //$records_mon[$stats_mon->user_id]['ship'][strtolower($stats_mon->shipment_mon)] = $stats_mon->booked;
                if (!empty($stats_mon->booked)) {
                    $ordershipArr = explode(",", $stats_mon->booked);
                    if (is_array($ordershipArr)) {
                        foreach ($ordershipArr as $mon_ship) {
                            $monshipArr = explode("-", $mon_ship);
                            $records_mon[$stats_mon->user_id]['ship_mon'][strtolower($monshipArr[0])] = $monshipArr[1];
                        }
                    }
                }
                if (!empty($stats_mon->total_order)) {
                    $orderArr = explode(",", $stats_mon->total_order);
                    if (is_array($orderArr)) {
                        foreach ($orderArr as $mon_order) {
                            $monArr = explode("-", $mon_order);
                            $records_mon[$stats_mon->user_id]['ord_mon'][strtolower($monArr[0])] = $monArr[1];
                        }
                    }
                }
            }

        $this->data['records'] = json_decode(json_encode($records));
        $this->data['records_mon'] = json_decode(json_encode($records_mon));
        //notes_recoreds
        $this->data['notes_recoreds'] = json_decode(json_encode($notes_recoreds));
        return $this->load->view('admin/fba_report/pages/kam_report_export', $this->data, true);
    }

    function seller_kam_report($filter = array())
    {

        $this->db->select(
            "
            o.user_id user_id_ord,
            DATE_FORMAT(FROM_UNIXTIME(o.order_date), '%v') as shipment_week_ord,
            count(o.id) as total_order"
        );
        $start_date = strtotime(date("Y-m-01") . ' 00:00:00');

        if (!empty($start_date)) {
            $this->db->where("o.order_date >= " . $start_date);
        }
        $end_date = strtotime(date("Y-m-t") . ' 23:59:59');

        if (!empty($end_date)) {
            $this->db->where("o.order_date <= " . $end_date);
        }

        if (!empty($filter['manager_id'])) {
            $this->db->where('u.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('u.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where('u.id', $filter['sellers_id']);
        }
        $this->db->where('u.verified', '1');
        $this->db->where('o.fulfillment_status !=', 'cancelled');
        $this->db->group_by('user_id_ord,shipment_week_ord');
        $this->db->join('users as u', 'o.user_id = u.id', 'LEFT');
        $this->db->from('orders as o');
        $order_sub_query = $this->db->get_compiled_select();

        $this->db->select(
            "
            s.user_id,
            DATE_FORMAT(FROM_UNIXTIME(s.created), '%v') as shipment_week,
            count(s.id) as booked"
        );

        if (!empty($start_date)) {
            $this->db->where("s.created >= " . $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where("s.created <= " . $end_date);
        }
        if (!empty($filter['manager_id'])) {
            $this->db->where('us.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('us.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where('us.id', $filter['sellers_id']);
        }
        $this->sldbave->where('us.verified', '1');
        $this->db->where('s.ship_status!=', 'cancelled');
        $this->db->group_by('s.user_id,shipment_week');
        $this->db->join('users as us', 's.user_id = us.id', 'LEFT');

        $this->db->from('order_shipping as s');
        $ship_sub_query = $this->db->get_compiled_select();

        $this->db->select(
            "ud.id user_id,
            ud.company_name,
            ud.fname,
            ud.lname,ud.phone,ud.status,CONCAT(am.fname,' ',am.lname ) as am_name,CONCAT(sm.fname,' ',sm.lname ) as sm_name,GROUP_CONCAT(DISTINCT ship.shipment_week,'-',ship.booked) booked,GROUP_CONCAT(DISTINCT ord.shipment_week_ord,'-',ord.total_order) total_order"
        );

        if (!empty($filter['manager_id'])) {
            $this->db->where('ud.account_manager_id', $filter['manager_id']);
        }
        if (!empty($filter['sale_manager_id'])) {
            $this->db->where('ud.sale_manager_id', $filter['sale_manager_id']);
        }
        if (!empty($filter['sellers_id'])) {
            $this->db->where('ud.id', $filter['sellers_id']);
        }
        $this->db->where('ud.verified', '1');
        $this->db->where('ud.is_admin', '0');
        $this->db->group_by('ud.id');
        $this->db->join('(' . $order_sub_query . ') as ord', 'ord.user_id_ord=ud.id', 'LEFT');
        $this->db->join('(' . $ship_sub_query . ') as ship', 'ship.user_id=ud.id', 'LEFT');

        $this->db->join('users as am', 'am.id = ud.account_manager_id', 'LEFT');
        $this->db->join('users as sm', 'sm.id = ud.sale_manager_id', 'LEFT');
        $q = $this->db->get('users as ud');
        return $q->result();
    }
    function mps_report($page = 1)
    {
   
          
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        
         $filter = $this->input->get('filter');
       
        $apply_filters = array();

       $apply_filters['start_date'] = strtotime("today midnight");
       $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;
        
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
       
        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } 
        else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } 
        else {
            $fislter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }
        
        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }

       // $apply_filters['franchise_done'] = 'yes';
        $apply_filters['status'] = 'franchise';
        $apply_filters['order_type'] = 'cargo';
        $apply_filters['login_role'] = '1';

        $total_row=0;
        if(!empty($this->input->get('filter')))
        {
            $total_row = $this->shipping_lib->countByUserID($apply_filters);
        }
        $config = array(
            'base_url' => base_url('admin/fba_report/v/mps_report'),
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
        
       $orders=array();
        if(!empty($this->input->get('filter')))
        {
            $orders = $this->shipping_lib->getByUserID($limit, $offset, $apply_filters);
            // echo $this->db->last_query();
            //die();
        }
      
        $this->load->library('admin/user_lib');
       
       $selleid = '';
       if (!empty($filter['seller_id'])) {
           if($filter['seller_id'] != ''){
               
               $selleid = $this->fba_user_lib->getUserListFilter($filter['seller_id']);
           }
       }      
         
        $this->data['seller_name'] = $selleid;
        $status_orders = array();
        $status_order_count = $this->shipping_lib->countByUserIDStatusGrouped($apply_filters);
        if (!empty($status_order_count))
            foreach ($status_order_count as $status_count) {
                $status_orders[strtolower($status_count->ship_status)] = $status_count->total_count;
            }
            
         
       $this->data['filter'] = $filter;
        $this->data['orders'] = $orders;
        $this->data['count_by_status'] = $status_orders;

        
   
        return $this->load->view('admin/fba_report/pages/mps_report', $this->data, true);
    }

    function export_mpsdata_CSV()
    {

     $filter = $this->input->get('filter');
        $apply_filters = array();
        $apply_filters['start_date'] = strtotime("-6 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
   
        if (!empty($filter['awb_no'])) {
            $apply_filters['awb_no'] = array_map('trim', explode(',', $filter['awb_no']));
        }
        if (!empty($filter['seller_id'])) {
            $apply_filters['seller_id'] = $filter['seller_id'];
        }
        // $query=array();
        // if(!empty($this->input->get('filter')))
        // {
        $query = $this->reports_lib->export_mps_data($apply_filters);
       // }
        
        
         
         // $this->db->last_query();
         // die();
        
        $this->load->library('export_db');
        $export = new Export_db();
        $export->query($query);
        $filename = 'MPS_DATA_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "Shipment id",
            "Order id",
            "Order number",
            "Order date",
           "Shipment date",
            "Seller Name",
            "Seller Company name",
            "Seller id",
            "Parent AWB number",
            " Total Weight",
            "Child AWB Number",
            "Child AWB weight",
            "Child AWB length",
            "Child AWB breadth",
            "Child AWB Height",
            "Status"

           
        );
        fputcsv($file, $header);
         if(!empty($this->input->get('filter')))
         {
        while ($mpsdata = $export->next()) {
           
            $row = array(
                $mpsdata->shipment_id,
                $mpsdata->order_id,
                $mpsdata->order_number,
                $mpsdata->order_date,
               $mpsdata->shipment_date,
                $mpsdata->fname . ' ' . $mpsdata->lname,
                $mpsdata->company_name,
                $mpsdata->seller_id,
                $mpsdata->awb_number,
                $mpsdata->total_weight,
                $mpsdata->mps_number,
                $mpsdata->mps_weight,
                $mpsdata->mps_length,
                $mpsdata->mps_breadth,
                $mpsdata->mps_height,
                $mpsdata->status,

            );
            fputcsv($file, $row);
        }
    }
        fclose($file);
        exit;
    }

    function view_cargo($id = false, $order_type = 'cargo')
    {

         $this->load->library('orders_lib');
         $order = $this->orders_lib->getByID($id);
        
        $products = array();
        $cargo_sellers = array();
        if ($order_type && in_array($order_type, array('cargo'))) {
            //get cargo order products
            $products = $this->orders_lib->getCargoOrderProducts($order->id);
           
            //get cargo sellers
            $cargo_sellers = $this->orders_lib->getCargoSeller($id);
            $cargo_sellers = $cargo_sellers;
        } else {
            //get order products
            $products = $this->orders_lib->getOrderProducts($order->id);
        }
        

        $this->data['order'] = $order;
        $this->data['products'] = $products;
        $this->data['order_type'] = $order_type;
        $this->data['cargo_sellers'] = $cargo_sellers;
        $this->layout('fba_report/pages/view_cargo');
    }
}
