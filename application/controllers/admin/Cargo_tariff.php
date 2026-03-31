<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cargo_tariff extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/tariff_lib');
        $this->userHasAccess('cargotariff');
    }

    function view($report = 'tariff_view', $page = 1)
    {
        $inner_content = '';
        switch ($report) {
            // case 'tariff_upload':
            //     $inner_content = $this->reportReceiptUpload();
            //     break;
            case 'tariff_view':
                $inner_content = $this->tariff_view_page($page);
                break;
            default:
                break;
        }
        $this->data['inner_content'] = $inner_content;
        $this->data['report_type'] = $report;
        $this->layout('tariff_card/view');
    }

    function reportReceiptUpload()
    {
        return $this->load->view('admin/tariff_card/pages/tariff_uplaod', $this->data, true);
    }
    
    function tariff_view_page()
    {
        $allData = $this->tariff_lib->get();
        $this->data['ratedata'] = $allData;
        return $this->load->view('admin/tariff_card/pages/tariff_rate_view', $this->data, true);
    }

    public function updaterate()
    {
        $this->load->library('form_validation');
        $id = $this->input->post('id');
        $updatevalue = $this->input->post('val');
        $config = array(
            array(
                'field' => 'val',
                'label' => 'Rate',
                'rules' => 'trim|numeric|greater_than_equal_to[0]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $updaterate = array(
                'rate' => $this->input->post('val'),
            );
            $this->tariff_lib->edit_rate($updaterate,$id);
            $this->data['json'] = array('success' => 'Tariff Rate Edit Successfully');
            $this->layout(false, 'json');
            return;
        }
        else
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return;
        }
    }

    function landing()
    {

        $this->userHasAccess('plans_edit_landing');

        $this->load->library('courier_lib');
        $couriers = $this->courier_lib->listAllCouriers();

        array_multisort(array_column($couriers, 'name'), SORT_ASC, $couriers);

        $this->data['couriers'] = $couriers;

        $config = array();

        foreach ($couriers as $c) {
            for ($i = 1; $i <= 5; $i++) {
                $config[] = array(
                    'field' => "pricing[{$c->id}][fwd][z{$i}]",
                    'label' => $c->name . ' FWD Z' . $i,
                    'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
                );
                $config[] = array(
                    'field' => "pricing[{$c->id}][rto][z{$i}]",
                    'label' => $c->name . ' RTO Z' . $i,
                    'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
                );
                $config[] = array(
                    'field' => "pricing[{$c->id}][weight][z{$i}]",
                    'label' => $c->name . ' Add. Weight Z' . $i,
                    'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
                );
            }
            $config[] = array(
                'field' => "pricing[{$c->id}][fwd][min_cod]",
                'label' => $c->name . ' MIN COD',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
            );
            $config[] = array(
                'field' => "pricing[{$c->id}][fwd][cod_percent]",
                'label' => $c->name . ' COD Percent',
                'rules' => 'trim|required|numeric|greater_than_equal_to[0]'
            );
        }

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            $pricing = $this->input->post('pricing');

            //all correct now save to table
            foreach ($pricing as $courier_id => $price) {
                foreach ($price as $type => $zone) {
                    //check if records exists
                    $save = array(
                        'courier_id' => $courier_id,
                        'type' => $type,
                        'zone1' => round($zone['z1'], 2),
                        'zone2' => round($zone['z2'], 2),
                        'zone3' => round($zone['z3'], 2),
                        'zone4' => round($zone['z4'], 2),
                        'zone5' => round($zone['z5'], 2),
                        'min_cod' => (!empty($zone['min_cod']) ? round($zone['min_cod'], 2) : '0'),
                        'cod_percent' => (!empty($zone['cod_percent']) ? round($zone['cod_percent'], 2) : '0'),
                    );
                    if ($existing = $this->plans_lib->getLandingByCourierAndType($courier_id, $type)) {
                        $this->plans_lib->updateLandingPrice($existing->id, $save);
                    } else {
                        //insert this record
                        $this->plans_lib->createLandingPrice($save);
                    }
                }
            }
            $this->data['success'] = 'Pricing updated.';
        } else {
            $this->data['error'] = validation_errors();
        }

        $landing_price = $this->plans_lib->getAllLandingPrice();

        $landing_price_list = array();

        if (!empty($landing_price))
            foreach ($landing_price  as $lp) {
                $landing_price_list[$lp->courier_id][$lp->type] = (array)$lp;
            }

        $this->data['landing_price'] = $landing_price_list;


        return $this->load->view('admin/plans/pages/add_landing', $this->data, true);
    }
}
?>