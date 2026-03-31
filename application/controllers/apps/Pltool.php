<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pltool extends User_controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('apps/pnl_lib');
        $this->userHasAccess('apps');
    }

    function index() {
        self::v();
    }

    function v($page = 'pnl', $page_no = 1) {
        $inner_content = '';
        switch ($page) {
            case 'pnl':
                $inner_content = $this->pnl();
                break;
            case 'media_spends':
                $inner_content = $this->media_spends();
                break;
            case 'add_media_spends':
                $inner_content = $this->add_media_spends();
                break;
            case 'products':
                $inner_content = $this->products();
                break;
            case 'performance':
                $inner_content = $this->performance();
                break;

            default:
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('apps/pltool/view');
    }

    function pnl() {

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


        //get sku wise spend records for given date
        $sku_media_spends = $this->pnl_lib->getMediaSpendsForDateRange($this->user->account_id, $filter['start_date'], $filter['end_date']);
        $sku_spends = array();
        if (!empty($sku_media_spends)) {
            foreach ($sku_media_spends as $sku_media_spend) {
                $sku_spends[$sku_media_spend->sku] = $sku_media_spend;
            }
        }


        $reports = $this->pnl_lib->getByUserID($this->user->account_id, 50, 0, $apply_filters);
        $this->data['reports'] = $reports;

        $this->data['sku_spends'] = $sku_spends;

        $this->data['filter'] = $filter;

        return $this->load->view('apps/pltool/pnl', $this->data, true);
    }

    function performance() {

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


        //get sku wise spend records for given date
        $sku_media_spends = $this->pnl_lib->getMediaSpendsForDateRange($this->user->account_id, $filter['start_date'], $filter['end_date']);
        $sku_spends = array();
        if (!empty($sku_media_spends)) {
            foreach ($sku_media_spends as $sku_media_spend) {
                $sku_spends[$sku_media_spend->sku] = $sku_media_spend;
            }
        }


        $reports = $this->pnl_lib->getPerformanceData($this->user->account_id, $apply_filters);
        
        $records = array();
        if (!empty($reports)) {
            foreach ($reports as $report) {
                $records[$report->product_sku]['product_name'] = $report->product_name;
                $records[$report->product_sku]['rows'][$report->order_date] = $report;
            }
        }


        $this->data['records'] = $records;

        $this->data['sku_spends'] = $sku_spends;

        $this->data['filter'] = $filter;

        return $this->load->view('apps/pltool/performance', $this->data, true);
    }

    function media_spends() {
    	$page = $this->uri->segment(5);
    	if (empty($page) || !is_numeric($page))
            $page = 1;
        else
            $page = $page;

    	$per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        	
        $offset = $limit * ($page - 1);

        $records = $this->pnl_lib->getUserSpendRecords($this->user->account_id, $offset, $limit);
        $this->data['records'] = $records;

        $total_row = $this->pnl_lib->countUserSpendRecords($this->user->account_id);
        $config = array(
            'base_url' => base_url('apps/pltool/v/media_spends'),
            'total_rows' => count($total_row),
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

        

        $this->data['total_records'] = count($total_row);
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;


        return $this->load->view('apps/pltool/media_spends', $this->data, true);
    }

    function add_media_spends() {
        $for_date = $this->input->get('spend_date');

        if (!empty($this->input->post('spend_date'))) {
            $for_date = $this->input->post('spend_date');
        }
        $records = array();

        $sku_existing_records = array();
        if (!empty($for_date)) {
            $records = $this->pnl_lib->getShipmentsSKUWise($this->user->account_id, $for_date);
            $this->data['skus'] = $records;
            $this->data['spend_date'] = $for_date;

            //get sku wise records for this date
            $existing_records = $this->pnl_lib->getMediaSpendsForDate($this->user->account_id, $for_date);

            if (!empty($existing_records)) {
                foreach ($existing_records as $exis_records) {
                    $sku_existing_records[$exis_records->sku] = $exis_records;
                }
            }
        }



        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'spend_date',
                'label' => 'Spend Date',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'spends[]',
                'label' => 'Spends',
                'rules' => 'trim|numeric|greater_than_equal_to[0]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $spend_date = $this->input->post('spend_date');
            $spends = $this->input->post('spends');

            foreach ($spends as $spend) {
                $save = array(
                    'user_id' => $this->user->user_id,
                    'sku' => $spend['sku'],
                    'amount' => $spend['amount'],
                    'gst_paid' => $spend['gst_paid'],
                    'spend_date' => $spend_date
                );
                if (array_key_exists($spend['sku'], $sku_existing_records)) {
                    $this->pnl_lib->updateMediaSpend($sku_existing_records[$spend['sku']]->id, $save);
                } else {
                    if (!empty($spend['amount']))
                        $this->pnl_lib->createMediaSpend($save);
                }
            }

            $this->session->set_flashdata('success', 'Records Saved');
            redirect(base_url('apps/pltool/v/media_spends'), true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['sku_existing_records'] = $sku_existing_records;


        return $this->load->view('apps/pltool/add_media_spends', $this->data, true);
    }

    function products() {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'cost[]',
                'label' => 'Cost',
                'rules' => 'trim'
            ),
            array(
                'field' => 'sku[]',
                'label' => 'SKU',
                'rules' => 'trim'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            if (!empty($this->input->post('sku'))) {
                $sku = $this->input->post('sku');
                $this->pnl_lib->deleteProducts($this->user->account_id);
                foreach ($sku as $s) {
                    if (!empty($s['sku'])) {
                        $save = array(
                            'user_id' => $this->user->account_id,
                            'sku' => trim($s['sku']),
                            'product_name' => $s['product_name']
                        );
                        $this->pnl_lib->create_product($save);
                    }
                }
            }
            if (!empty($this->input->post('cost'))) {
                $cost = $this->input->post('cost');
                foreach ($cost as $c) {
                    if (!empty($c['cost'])) {
                        $this->pnl_lib->save_cost($this->user->account_id, $c['sku'], $c['cost']);
                    }
                }
            }
            
            $this->data['success'] = 'Records Saved';
        } else {
            $this->data['error'] = validation_errors();
        }


        $products = $this->pnl_lib->getUserProducts($this->user->account_id);

        $saved_products = $this->pnl_lib->get_saved_products($this->user->account_id);

        $this->data['products'] = $products;
        $this->data['saved_products'] = $saved_products;


        return $this->load->view('apps/pltool/add_cost', $this->data, true);
    }

}
