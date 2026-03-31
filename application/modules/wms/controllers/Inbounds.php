<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Inbounds extends User_controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('inbound_lib');
    }

    function all()
    {
        $inbounds = $this->inbound_lib->getUserAllInbounds($this->user->account_id);
        $this->data['inbounds'] = $inbounds;
        $this->layout('inbounds/index');
    }

    function create($id = false)
    {

        $this->data['inbound_type'] = 'new';

        if ($id) {
            $inbound = $this->inbound_lib->getByID($id);
            if (empty($inbound) || $inbound->user_id != $this->user->account_id) {
                $this->session->set_flashdata('error', 'Not Found');
                redirect('wms/inbounds/all', true);
            }

            $this->load->library('catalog_lib');

            $catalog = $this->catalog_lib->getByID($inbound->catalog_id);

            $inbound->catalog_name = $catalog->product_name;

            $this->data['inbound'] = $inbound;

            $this->data['inbound_id'] = $id;

            $this->data['inbound_type'] = 'edit';
        }

        $this->createUpdateInbound();
    }

    private function createUpdateInbound()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');

        $config = array(
            array(
                'field' => 'catalog_id',
                'label' => 'Product',
                'rules' => 'trim|required|integer|greater_than_equal_to[0]',
            ),

            array(
                'field' => 'quantity',
                'label' => 'Quantity',
                'rules' => 'trim|required|integer|greater_than_equal_to[0]',
            ),
        );

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {

            $save = array(
                'catalog_id' => $this->input->post('catalog_id'),
                'quantity' => $this->input->post('quantity'),
            );
            switch ($this->data['inbound_type']) {
                case 'new':
                    $save['user_id'] = $this->user->account_id;
                    $inbound_id = $this->inbound_lib->create($save);
                    break;
                case 'edit':
                    $this->inbound_lib->update($this->data['inbound_id'], $save);
                    $inbound_id = $this->data['inbound_id'];
                    break;
                default:
            }

            $this->session->set_flashdata('success', 'Inbound Created');
            redirect('wms/inbounds/view/' . $inbound_id, true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('inbounds/create');
    }

    function getproducts()
    {
        $json = array();
        $search = $this->input->get('searchTerm');

        if ($search) {
            $this->load->library('catalog_lib');
            $productlist = $this->catalog_lib->searchByUserIDProductName($this->user->account_id, $search);

            if (!empty($productlist)) {
                foreach ($productlist as $product) {
                    $json[] = array(
                        'id' => $product->id,
                        'text' => $product->product_name,
                    );
                }
            }
        }

        echo json_encode($json);
        exit();
    }

    function download_barcode($id = false)
    {

        if (!$id) {
            $this->data['json'] = array('error' => 'Invalid Request');
            $this->layout(false, 'json');
        }

        $inbound = $this->inbound_lib->getByID($id);
        if (empty($inbound) || $inbound->user_id != $this->user->account_id) {
            $this->data['json'] = array('error' => 'Invalid Request');
            $this->layout(false, 'json');
        }

        $pdf = $this->inbound_lib->generateInboundBarcode($id);
        if (!$pdf) {
            $this->data['json'] = array('error' => 'Unable to generate file');
            $this->layout(false, 'json');
        }

        $this->data['json'] = array('success' => $pdf);
        $this->layout(false, 'json');
    }

    function view($id = false)
    {
        if (!$id)
            redirect('wms/inbounds/all', true);

        $inbound = $this->inbound_lib->getByID($id);
        if (empty($inbound) || $inbound->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('wms/inbounds/all', true);
        }

        $this->load->library('catalog_lib');

        $catalog = $this->catalog_lib->getByID($inbound->catalog_id);

        $inbound->catalog = $catalog;

        $this->data['inbound'] = $inbound;

        $this->layout('inbounds/view');
    }
}
