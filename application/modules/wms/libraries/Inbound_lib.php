<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Inbound_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('inbound_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->inbound_model, $method)) {
            throw new Exception('Undefined method inbound_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->inbound_model, $method], $arguments);
    }

    function generateInboundBarcode($id = false)
    {
        if (!$id)
            return false;

        $inbound = $this->getByID($id);

        if (empty($inbound))
            return false;

        $this->CI->load->library('catalog_lib');

        $catalog = $this->CI->catalog_lib->getByID($inbound->catalog_id);

        $inbound->catalog = $catalog;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);

        $pdf_content = $this->CI->load->view('inbounds/barcode', array('catalog' => $catalog, 'inbound' => $inbound), true);

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/labels/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'wms_barcodes');
        //$mpdf->Output();
        unlink($directory . $file_name);

        return $aws_file_name;
    }
}
