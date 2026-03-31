<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Escalation_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('escalation_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->escalation_model, $method)) {
            throw new Exception('Undefined method escalation_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->escalation_model, $method], $arguments);
    }

    function create_escalation($user_id = false, $save = array())
    {
        // print_r($save);
        // die();
        if (!$user_id || empty($save))
            return false;
            $subType = isset($save['sub_type']) ? $save['sub_type']: '';
            Switch($subType)
            {
    
                case 'OTP request':
                     $priority='P1';
                     break;
                case 'urgent delivery':
                     $priority='P1';
                     break; 
                case 're-attempt':
                     $priority='P1';
                     break;    
                case 'RTO instruction':
                     $priority='P1';
                     break;  
                case 'self collect - branch address required':
                      $priority='P1';
                      break;
                case 'alternate contact / address':
                    $priority='P1';
                    break;  
               case 'POD required':
                    $priority='P2';
                    break;  
                case 'tech-error':
                    $priority='P1';
                    break;  
                case 'hold shipment':
                        $priority='P1';
                        break; 
                 case 'fake NDR':
                        $priority='P1';
                        break; 
                case 'RTO stuck in transit':
                        $priority='P2';
                        break;   
                case 'forward stuck in transit':
                        $priority='P2';
                        break; 
                 case 'fake delivery updated':
                        $priority='P1';
                        break;  
                case 'RTO undelivered':
                            $priority='P2';
                            break;                               
                case 'wrong product received':
                            $priority='P3';
                            break;   
                case 'shipment status':
                            $priority='P3';
                            break; 
                 case 'claim status':
                            $priority='P3';
                            break; 
                    
            }  
        

        $create = array(
            'user_id' => $user_id,
            'type' => !empty($save['type']) ? strtolower($save['type']) : '',
            'sub_type' => !empty($save['sub_type']) ? ($save['sub_type']) : '',
            'sub_issue_category' => !empty($save['sub_issue_category']) ? ($save['sub_issue_category']) : '',
            'subject' => !empty($save['subject']) ? strtolower($save['subject']) : '',
            'ref_id' => !empty($save['ref_id']) ? strtolower($save['ref_id']) : '',
            'created_by' => !empty($save['action_by']) ? strtolower($save['action_by']) : '',
            'escalation_status' => 'new',
            'priority'=>!empty($priority) ? $priority : 'P2',
        );
        $escalation_id = $this->insert($create);
        if (!$escalation_id)
            return false;

        $action = array(
            'remarks' => $save['remarks'],
            'action_by' => $save['action_by'],
            'attachments' => !empty($save['attachments']) ? $save['attachments'] : '',
            'action_user_id' => $user_id,
        );
      
        $this->submit_action($escalation_id, $action,$user_id);

        return true;
    }

    function submit_action($escalation_id = false, $save = array(),$user_id = false)
    {
        if (!$escalation_id || empty($save))
            return false;

        $update = array(
            'escalation_id' => $escalation_id,
            'remarks' => $save['remarks'],
            'attachments' => !empty($save['attachments']) ? $save['attachments'] : '',
            'action_by' => $save['action_by'],
            'action_user_id' => $user_id,
        );
        $action_id = $this->insert_action($update);

        $update_esc = array(
            'last_action_id' => $action_id,
            'last_action_by' => $save['action_by'],
        );
        $this->update($escalation_id, $update_esc);

        return $action_id;
    }

    function autoClosePickupTickets()
    {

        $escalations = $this->getPickupDoneEscalation();
        if (empty($escalations))
            return false;

        foreach ($escalations as $esc) {
            $update = array(
                'remarks' => 'Auto closed - Pickup Complete',
                'action_by' => 'Xpressbess',
                'status' => 'closed'
            );

            $this->submit_action($esc->escalation_id, $update);
        }

        return true;
    }

    function autoCloseShipmentTickets()
    {

        $escalations = $this->getShipmentDoneEscalation();
        if (empty($escalations))
            return false;


        foreach ($escalations as $esc) {
            $update = array(
                'remarks' => 'Auto closed - Shipment Delivered',
                'action_by' => 'Xpressbess',
                'status' => 'closed'
            );

            $this->submit_action($esc->escalation_id, $update);
        }

        return true;
    }
}
