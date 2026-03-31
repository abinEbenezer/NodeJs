<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Awb_records extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/awb_lib');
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
            case 'upload_awb':
                $inner_content = $this->upload_awb();
                break;
            default:
                $inner_content = $this->dashboard();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('awb/view');
    }

    function dashboard()
    {
        $xb_cod_not_used = $this->awb_lib->xb_cod_not_used();
        $this->data['xb_cod_not_used'] = $xb_cod_not_used;
        
        $xb_prepaid_not_used = $this->awb_lib->xb_prepaid_not_used();
        $this->data['xb_prepaid_not_used'] = $xb_prepaid_not_used;

        $xbair_cod_not_used = $this->awb_lib->xbair_cod_not_used();
        $this->data['xbair_cod_not_used'] = $xbair_cod_not_used;
        
        $xbair_prepaid_not_used = $this->awb_lib->xbair_prepaid_not_used();
        $this->data['xbair_prepaid_not_used'] = $xbair_prepaid_not_used;
        
        $xb_2kg_cod_not_used = $this->awb_lib->xb_2kg_cod_not_used();
        $this->data['xb_2kg_cod_not_used'] = $xb_2kg_cod_not_used;

        $xb_2kg_prepaid_not_used = $this->awb_lib->xb_2kg_prepaid_not_used();
        $this->data['xb_2kg_prepaid_not_used'] = $xb_2kg_prepaid_not_used;

        $xb_5kg_cod_not_used = $this->awb_lib->xb_5kg_cod_not_used();
        $this->data['xb_5kg_cod_not_used'] = $xb_5kg_cod_not_used;

        $xb_5kg_prepaid_not_used = $this->awb_lib->xb_5kg_prepaid_not_used();
        $this->data['xb_5kg_prepaid_not_used'] = $xb_5kg_prepaid_not_used;

        $xb_10kg_cod_not_used = $this->awb_lib->xb_10kg_cod_not_used();
        $this->data['xb_10kg_cod_not_used'] = $xb_10kg_cod_not_used;

        $xb_10kg_prepaid_not_used = $this->awb_lib->xb_10kg_prepaid_not_used();
        $this->data['xb_10kg_prepaid_not_used'] = $xb_10kg_prepaid_not_used;

        $xb_reverse_not_used = $this->awb_lib->xb_reverse_notused();
        $this->data['xb_reverse_not_used'] = $xb_reverse_not_used;
        return $this->load->view('admin/awb/pages/dashboard', $this->data, true);
    }

    function upload_awb()
    {
        if (!$this->awb_lib->uploadAWB())
        {
            $this->data['error'] = $this->awb_lib->get_error();
        }
        else
        {
            $this->session->set_flashdata('success', 'AWB uploaded successfully');
            redirect('admin/awb_records/index', true);
        }
        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriersecom();
        $this->data['couriers'] = $couriers;
        return $this->load->view('admin/awb/pages/upload_awb', $this->data, true);        
    }
}
?>