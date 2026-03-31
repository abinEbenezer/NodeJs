<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Mktg extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/mktg_lib');
        $this->userHasAccess('marketing');
    }

    function index()
    {
        $this->v();
    }

    function v($view = 'users', $page = 1)
    {
        $inner_content = '';
        switch ($view) {
            case 'users':
                $inner_content = $this->listUsers($page);
                break;
            case 'edit_user':
                $inner_content = $this->editUser($page);
                break;
            case 'spend_upload':
                $inner_content = $this->spendUpload($page);
                break;
            case 'upload_history':
                $inner_content = $this->uploadHistory($page);
                break;
            case 'reports':
                $inner_content = $this->allReports($page);
                break;

            default:
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view'] = $view;
        $this->layout('mktg/view');
    }

    private function allReports()
    {
        $filter = $this->input->post('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");

        $apply_filters['end_date'] = strtotime("today midnight") - 1;

        if (!empty($filter['start_date'])) {
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        } else {
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        } else {
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);
        }

        if (!empty($filter['ad_id'])) {
            $apply_filters['ad_id'] = array_map('trim', explode(',', $filter['ad_id']));
        }
        if (!empty($filter['store_name'])) {
            $apply_filters['store_name'] = array_map('trim', explode(',', $filter['store_name']));
        }
        if (!empty($filter['campaign_name'])) {
            $apply_filters['campaign_name'] = array_map('trim', explode(',', $filter['campaign_name']));
        }
        if (!empty($filter['sku'])) {
            $apply_filters['sku'] = array_map('trim', explode(',', $filter['sku']));
        }

        if (!empty($filter['report_type'])) {
            switch ($filter['report_type']) {
                case 'date_wise':
                    $this->mktg_lib->exportDailyReport($apply_filters);
                    break;
                case 'sku_wise':
                    $this->mktg_lib->exportSKUReport($apply_filters);
                    break;
                default:
            }
        }

        $this->data['filter'] = $filter;

        return $this->load->view('admin/mktg/reports', $this->data, true);
    }

    private function spendUpload()
    {

        if (!$this->mktg_lib->uploadSpend()) {
            $this->data['error'] = $this->mktg_lib->get_error();
        } else {
            $this->session->set_flashdata('success', 'File uploaded successfully');
            redirect('admin/mktg/v/upload_history', true);
        }


        return $this->load->view('admin/mktg/spend_upload', $this->data, true);
    }

    private function uploadHistory($page = false)
    {
        $history = $this->mktg_lib->upload_history();
        $this->data['history'] = $history;


        return $this->load->view('admin/mktg/upload_history', $this->data, true);
    }

    private function listUsers($page = false)
    {
        $accounts = $this->mktg_lib->list_users();
        $this->data['accounts'] = $accounts;

        return $this->load->view('admin/mktg/list_users', $this->data, true);
    }

    private function editUser($id = false)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid Account');
            redirect(base_url('admin/mktg/v/users'));
        }

        $account = $this->mktg_lib->getAccount($id);
        $this->data['account'] = $account;

        if (empty($account)) {
            $this->session->set_flashdata('error', 'Invalid Account');
            redirect(base_url('admin/mktg/v/users'));
        }

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'name',
                'label' => 'Name',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'ad_account_name',
                'label' => 'Ads Account Name',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'ad_account_id',
                'label' => 'Ads Account ID',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'bm_name',
                'label' => 'Business Manager Name',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'bm_id',
                'label' => 'Business Manager ID',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'joining_url',
                'label' => 'Joining URL',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'backup_url',
                'label' => 'Backup URL',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
            array(
                'field' => 'card_no',
                'label' => 'Card No',
                'rules' => 'trim|required|min_length[4]|max_length[16]|numeric'
            ),
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'trim|required|min_length[1]|max_length[100]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save_data = array(
                'name' => $this->input->post('name'),
                'ad_account_name' => $this->input->post('ad_account_name'),
                'ad_account_id' => $this->input->post('ad_account_id'),
                'bm_name' => $this->input->post('bm_name'),
                'bm_id' => $this->input->post('bm_id'),
                'joining_url' => $this->input->post('joining_url'),
                'backup_url' => $this->input->post('backup_url'),
                'card_no' => $this->input->post('card_no'),
                'status' => $this->input->post('status'),
            );
            if (!$this->mktg_lib->update_user($id, $save_data)) {
                $this->data['error'] = $this->user_lib->get_error();
            } else {
                $this->session->set_flashdata('success', 'Details added successfully');
                redirect(base_url('admin/mktg/v/users'));
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        return $this->load->view('admin/mktg/edit_user', $this->data, true);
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
