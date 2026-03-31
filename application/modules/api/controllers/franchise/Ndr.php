<?php

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/RestController.php';

class Ndr extends RestController
{
    var $account_id = false;

    public function __construct()
    {
        parent::__construct('rest_api');

        $this->validateAPIToken();
        $this->load->library('franchise_ndr_lib');
    }

    private function validateAPIToken()
    {
        $this->load->library('jwt_lib');

        try {
            $api_data = $this->jwt_lib->validateAPI();

            if ($api_data->parent_id == '0')
                $this->account_id = $api_data->user_id;
            else
                $this->account_id = $api_data->parent_id;
        } catch (Exception $e) {
            $this->response([
                'status' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    function index_get()
    {
        $input_data = $this->input->get();
        $apply_filters = array();
        $limit = 250;
        $page = 1;
        $this->form_validation->set_data($this->input->get());
        $this->form_validation->set_message('required', '%s is required');
        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are  allowed in %s');
        $config = array(
            array(
                'field' => 'page_no',
                'label' => 'page_no',
                'rules' => 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            ),
            array(
                'field' => 'per_page',
                'label' => 'per_page',
                'rules' => 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[250]',
            )
        );

        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run() && !empty(validation_errors())) {
            $this->response([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ], 404);
        }

        if (!empty($input_data['awb_number'])) {
            $apply_filters['awb_number'] = array_map('trim', explode(',', $input_data['awb_number']));
        }

        $apply_filters['last_action'] = 'ndr';


        if (!empty($input_data['page_no'])) {
            $page = $input_data['page_no'];
        }

        if (!empty($input_data['per_page'])) {
            $limit = $input_data['per_page'];
        }
        $returnNDR = array();
        $offset = ($page - 1) * $limit;
        $ndrs = $this->franchise_ndr_lib->getByUserIDndrAPI($this->account_id, $limit, $offset, $apply_filters);
        if (empty($ndrs)) {
            $this->response([
                'status' => false,
                'message' => 'No record found'
            ], 404);
        }

        foreach ($ndrs as $key => $value) {
            $returnNDR[$key]['awb_number'] = $value->awb_number;
            $returnNDR[$key]['event_date'] = date('Y-m-d',$value->last_event);
            $returnNDR[$key]['courier_remarks'] = $value->latest_remarks;
            $returnNDR[$key]['total_attempts'] = $value->total_attempts;
        }
        $this->response([
            'status' => true,
            'data' => $returnNDR
        ], 200);
    }

    function create_post()
    {
        $input_json = $this->input->raw_input_stream;
        $input_data = json_decode($input_json, true);
        $return = array();
        if (count($input_data) > 0 && count($input_data) < 51)
        {
            foreach ($input_data as $key=>$row)
            {
                $this->form_validation->reset_validation();
                if (!array_key_exists("awb",$input_data[$key]))
                {
                    $return[$key]['status'] = false;
                    $return[$key]['awb'] = !empty($row['awb']) ? $row['awb'] :'';
                    $return[$key]['message'] = 'Awb field is required';
                    continue;
                }
                if (!array_key_exists("action",$input_data[$key]))
                {
                    $return[$key]['status'] = false;
                    $return[$key]['awb'] = !empty($row['awb']) ? $row['awb'] :'';
                    $return[$key]['message'] = 'Action field is required';
                    continue;
                }            
                //exit();
                $this->form_validation->set_data($row);
                
                $this->load->library('form_validation');

                $config = array(
                    array(
                        'field' => 'awb',
                        'label' => 'AWB Number',
                        'rules' => 'trim|required'
                    ),
                    array(
                        'field' => 'action',
                        'label' => 'Action',
                        'rules' => 'trim|required|in_list[re-attempt,update-phone,update-address]'

                    ),
                    array(
                        'field' => 'remarks',
                        'label' => 'Remarks',
                        'rules' => 'trim|required|max_length[200]'
                    ),
                    array(
                        'field' => 're_attempt_date',
                        'label' => 'Re Attempt Date',
                        'rules' => 'trim|required|callback_valid_date'
                    ),
                );

                switch (strtolower($row['action']))
                {
                    case 're-attempt':
                        $ndr_rules = array(
                            array(
                                'field' => 'action_data[re_attempt_date]',
                                'label' => 'Re-Attempt Date',
                                'rules' => 'trim|callback_valid_date'
                            ),
                        );
                        $config = array_merge($config, $ndr_rules);
                        $action = 're-attempt';
                        break;
                    case 'update-address':
                        $ndr_rules = array(
                            array(
                                'field' => 'action_data[name]',
                                'label' => 'Customer Name',
                                'rules' => 'trim|required|max_length[50]'
                            ),
                            array(
                                'field' => 'action_data[address_1]',
                                'label' => 'Customer Address 1',
                                'rules' => 'trim|required|min_length[10]|max_length[200]'
                            ),
                            array(
                                'field' => 'action_data[address_2]',
                                'label' => 'Customer Address 2',
                                'rules' => 'trim|max_length[200]'
                            ),
                            
                        );
                        $config = array_merge($config, $ndr_rules);
                        $action = 'update-address';

                        break;
                    case 'update-phone':
                        $ndr_rules = array(
                            array(
                                'field' => 'action_data[phone]',
                                'label' => 'Phone Number',
                                'rules' => 'trim|required|exact_length[10]|numeric'
                            )
                        );
                        $config = array_merge($config, $ndr_rules);
                        $action = 'update-phone';
                        break;
                    default:
                }

                $this->form_validation->set_rules($config);
                if ($this->form_validation->run())
                {
                    $awb_no = $row['awb'];
                    if (!empty($awb_no))
                    {
                        $this->load->library('shipping_lib');
                        $shipment_id = $this->shipping_lib->getByAWB($awb_no, $this->account_id);
                        if (empty($shipment_id))
                        {
                            $return[$key]['status'] = false;
                            $return[$key]['awb'] = $row['awb'];
                            $return[$key]['message'] = 'NDR not found';
                            continue;
                        }
                        $ndr_ids = $this->franchise_ndr_lib->getByShippingID($shipment_id->id);
                        if (empty($ndr_ids) || ($ndr_ids->user_id != $this->account_id))
                        {
                            $return[$key]['status'] = false;
                            $return[$key]['awb'] = $row['awb'];
                            $return[$key]['message'] = 'NDR not found';
                            continue;
                        }
                        $ndr_id = $ndr_ids->id;

                    }
                    $remarks =  !empty($row['remarks']) ? $row['remarks'] : '';
                    $re_attempt_date = !empty($row['re_attempt_date']) ? strtotime(trim($row['re_attempt_date']) . ' 23:59:59') : '';
                    $name = !empty($row['action_data']['name']) ? $row['action_data']['name'] : '';
                    $address_1 = !empty($row['action_data']['address_1']) ? $row['action_data']['address_1'] : '';
                    $address_2 = !empty($row['action_data']['address_2']) ? $row['action_data']['address_2'] : '';
                    $phone = !empty($row['action_data']['phone']) ? $row['action_data']['phone'] : '';
                    $update = array(
                        'ndr_id' => $ndr_id,
                        'action' => $action,
                        'remarks' => $remarks,
                        'source' => 'seller',
                        're_attempt_date' => $re_attempt_date,
                        'customer_details_name' => $name,
                        'customer_details_address_1' => $address_1,
                       // 'customer_details_address_2' => $address_2,
                        'customer_contact_phone' => $phone,
                    );

                    $this->load->library('orders_lib');
                    if($action == 'update-phone'){
                      
                        $seller_contact = $phone;
                        $update_alter = array('alternate_phone' => $seller_contact);
                        $this->orders_lib->update($shipment_id->order_id, $update_alter);
                    }else if($action == 'update-address'){
                       
                        $update_alter = array('shipping_address' => $address_1);
                        $this->orders_lib->update($shipment_id->order_id, $update_alter);
                    }
                //   pr(  $update,1);
                    if ($this->franchise_ndr_lib->AddNDRAction($update, $this->account_id))
                    { 
                      
                        $return[$key]['status'] = true;
                        $return[$key]['awb'] = $row['awb'];
                        $return[$key]['message'] = 'NDR Submitted Successfully';
                        do_action('ndralternatenumber.update',$ndr_id);
                        continue;
                    }
                    else
                    {
                        $return[$key]['status'] = false;
                        $return[$key]['awb'] = $row['awb'];
                        $return[$key]['message'] = $this->franchise_ndr_lib->get_error();
                        continue;
                    }
                   

                }
                else
                {
                    $return[$key]['status'] = false;
                    $return[$key]['awb'] = $row['awb'];
                    $return[$key]['message'] = strip_tags(validation_errors());
                }
            }
            $this->response($return, 200);
        }
        else
        {
            $this->response([
                'status' => false,
                'message' => 'Only 50 Ndr AWB are allowed'
            ], 404);
        }
    }


    function valid_date($date)
    {  
        if (empty($date)) {
            return true;
        }
        if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $date)) {
            $re_attempt_date = strtotime(trim($date) . ' 23:59:59'); 
             $today_date  = strtotime('today 23:59:59'); 
            if ($re_attempt_date <= $today_date){
                $this->form_validation->set_message('valid_date', 'Re-attempt date should be future date.');
                return false;
            }
            return true;
        } else {
            $this->form_validation->set_message('valid_date', 'Date format : YYYY-MM-DD');
            return false;
        }
    }

}
?>