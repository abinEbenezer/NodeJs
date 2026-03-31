<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Escalation_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('admin/escalation_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->escalation_model, $method)) {
            throw new Exception('Undefined method escalation_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->escalation_model, $method], $arguments);
    }

    function mergeEscStatus($status = false, $last_action_by = false)
    {
        if (!$status)
            return false;
        if (!$last_action_by)
            return $status;

        $status = strtolower($status);
        $last_action_by = strtolower($last_action_by);

        if ($status == 'closed' && $last_action_by == 'seller')
            return 're-opened';

        if (!in_array($status, array('new', 'closed')) && $last_action_by == 'seller')
            return 'seller replied';

        return $status;
    }

    function create_escalation($user_id = false, $save = array())
    {
        if (!$user_id || empty($save))
            return false;

        $create = array(
            'user_id' => $user_id,
            'type' => !empty($save['type']) ? strtolower($save['type']) : '',
            'sub_type' => !empty($save['sub_type']) ? strtolower($save['sub_type']) : '',
            'sub_issue_category' => !empty($save['sub_issue_category']) ? strtolower($save['sub_issue_category']) : '',
            'ref_id' => $this->get_refer_id($save['awb_numbers']) ? $this->get_refer_id($save['awb_numbers']) : '',
            'created_by' => !empty($save['action_by']) ? strtolower($save['action_by']) : '',
            'escalation_status' => 'new'
        );

        $escalation_id = $this->insert($create);

        if (!$escalation_id)
            return false;

        $action = array(
            'remarks' => $save['remarks'],
            'action_by' => $save['action_by'],
            'attachments' => !empty($save['attachments']) ? $save['attachments'] : '',
            'action_user_id' => !empty($user_id) ? $user_id : '',
        );

        $this->submit_action($escalation_id, $action);
        return true;
    }

    function create_escalation_without_awb($user_id = false, $save = array())
    {

        if (!$user_id || empty($save))
            return false;

        $create = array(
            'user_id' => $user_id,
            'type' => !empty($save['type']) ? strtolower($save['type']) : '',
            'sub_type' => !empty($save['sub_type']) ? strtolower($save['sub_type']) : '',
            'ref_id' => $save['manifest_id'],
            'created_by' => !empty($save['action_by']) ? strtolower($save['action_by']) : '',
            'escalation_status' => 'new'
        );

        $escalation_id = $this->insert($create);

        if (!$escalation_id)
            return false;

        $action = array(
            'remarks' => '',
            'action_by' => $save['action_by'] ? $save['action_by'] : '',
            'attachments' => !empty($save['attachments']) ? $save['attachments'] : '',
            'action_user_id' => !empty($user_id) ? $user_id : '',
        );

        $this->submit_action($escalation_id, $action);
        return true;
    }

    function submit_action($escalation_id = false, $save = array())
    {

        if (!$escalation_id || empty($save))
            return false;

        $update = array(
            'escalation_id' => $escalation_id,
            'remarks' => $save['remarks'],
            'action_by' => $save['action_by'],
            'attachments' => !empty($save['attachments']) ? $save['attachments'] : '',
            'action_user_id' => !empty($save['action_user_id']) ? $save['action_user_id'] : '',
        );
        $action_id = $this->insert_action($update);
        if($save['status'] == 'closed')
        {
            $update_esc = array(
                'modified' => time(),
                'escalation_status' => $save['status'],
                'last_action_id' => $action_id,
                'last_action_by' => $save['action_by'],
                'close_date' =>time(),
                'escalation_close_date' =>time(),
            );
        }
        else
        {
            $update_esc = array(
                'modified' => time(),
                'escalation_status' => $save['status'],
                'last_action_id' => $action_id,
                'last_action_by' => $save['action_by']
            );
        }
        $this->update($escalation_id, $update_esc);
        return $action_id;
    }

    function close_weight_dispute($esc_id = false, $won_by = false, $final_weight  = false,  $user_id = false)
    {
        if (!$esc_id || !$won_by)
            return false;

        $esc = $this->getByID($esc_id);


        if (empty($esc) || $esc->type != 'weight' || empty($esc->ref_id))
            return false;

        $this->CI->load->library('admin/apply_weight');

        $apply_weight = new Apply_weight();
        $apply_weight->setShipmentID($esc->ref_id);
        $apply_weight->setWonBy($won_by);
        $apply_weight->setFinalWeight($final_weight);

        $weight_closed = $apply_weight->closeWeightDispute();

        //$weight_closed = $this->CI->weight_lib->closeWeightDispute($esc->ref_id, $won_by);

        if (!$weight_closed)
            return false;

        //close this escalation

        $message = 'Auto Closed - Dispute closed in favour of ' . $won_by;
        if ($final_weight)
            $message = 'Auto Closed - Dispute closed with final weight ' . $final_weight . 'g';

        $save = array(
            'remarks' => $message,
            'action_by' => 'Xpressbess',
            'status' => 'closed',
            'action_user_id' => $user_id,
        );
        $this->submit_action($esc_id, $save);

        return true;
    }


    public function change_department_with_awbnumber($escalation_id = false, $update = array())
    {

        // pr($update);die;
        if (!$escalation_id || empty($update))
            return false;
        $checkawbnumberfromshipingtable =  $this->check_awb_number_in_order_shipping($update);

        if ($checkawbnumberfromshipingtable != '0') {
            $checkawbnumber = $this->check_awb_number($update);

            if ($checkawbnumber != '0') {

                // update escalation 
                $updateData = array(

                    "escalation_status" => $update['escalation_status'],
                    "last_action_by" => 'Xpressbees',
                );
                $action_id = $this->update($escalation_id, $updateData);

                // insert into escalation transfer table 
                if ($action_id == 'true') {

                    $update['action_by'] = 'Xpressbees';
                    $returnval =   $this->create_escalation($update['user_id'], $update);
                    if (!empty($returnval)) {

                        $insert_transfer = array(


                            'user_id' => $update['user_id'],
                            'esc_id' => $escalation_id,
                            'type' => $update['type'],
                            'old_type' => $this->get_departmentname($escalation_id),
                            'sub_type' => $update['sub_type'],
                            'user_id' => $update['user_id'],
                            'awb_numbers' => $update['awb_numbers'],
                            'remarks' => $update['remarks'],

                        );
                        $action_id = $this->insert_transfer_with_awb($insert_transfer);
                    }
                }
            }
            else
            {
                return 'false';
            }
        }
        else
        {
            return 'false';
        }
    }


    public function change_department_without_awbnumber($escalation_id = false, $update = array())
    {

        if (!$escalation_id || empty($update))
            return false;
        // update escalation 
        $updateData = array(

            "escalation_status" => $update['escalation_status'],
        );
        $action_id = $this->update($escalation_id, $updateData);
        // insert into escalation transfer table 
        if ($action_id == 'true') {
            $insert_transfer = array(


                'user_id' => $update['user_id'],
                'esc_id' => $escalation_id,
                'type' => $update['type'],
                'sub_type' => $update['sub_type'],
                'user_id' => $update['user_id'],
                // 'awb_numbers' => $update['awb_numbers'],
                'remarks' => $update['remarks'],

            );
            return   $action_id = $this->insert_transfer_without_awb($insert_transfer);
        }
    }

    public function pickup_tranfer($escalation_id = false, $update = array())
    {
        if (!$escalation_id || empty($update))
            return false;

        $manifest_id = $this->check_manifest_id($update);
        // pr($manifest_id);die;
        if ($manifest_id == 'true') {


            // update escalation 
            $updateData = array(

                "escalation_status" => $update['escalation_status'],
                "last_action_by" => 'Xpressbees',
            );
            $action_id = $this->update($escalation_id, $updateData);
            // pr($action_id);die;
            // insert into escalation transfer table 

            if ($action_id == 'true') {

                $update['action_by'] = 'Xpressbees';
                $returnval =   $this->create_escalation_without_awb($update['user_id'], $update);
                if (!empty($returnval)) {

                    $insert_transfer = array(


                        'user_id' => $update['user_id'],
                        'esc_id' => $escalation_id,
                        'type' => $update['type'],
                        'old_type' => $this->get_departmentname($escalation_id),
                        'sub_type' => '',
                        'awb_numbers' => $update['awb_numbers'],
                        'remarks' => '',

                    );
                    $action_id = $this->insert_transfer_without_awb($insert_transfer);
                }
            }
        }
        else
            {
                return 'false';
            }
    }
}
