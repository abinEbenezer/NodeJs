<?php

class Escalation_model extends MY_model
{

    protected $filters = array();

    protected $limit = 50;
    protected $offset = 0;

    protected $return_query = false;

    public function __construct()
    {
        parent::__construct();
        $this->table = 'escalations';
        $this->action_table = 'escalation_action';
        $this->transfer = 'escalation_transfer';
    }

    function insert($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        //for update in escalation_action
        $updateData = array(
            "action_by" => 'Xpressbees',
        );
        $data = $this->update_escalation_action($id,$updateData);
        if ($data == 'true' || $data == '1') {
            $this->db->set($save);
            $this->db->where('id', $id);
            $this->db->update($this->table);
            return true;
        }
   
    }

    function update_escalation_action($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('escalation_id', $id);
        $this->db->update($this->action_table);
        return true;
    }

    public function get_refer_id($awb)
    {
        $result = $this->db->select('id')->from('order_shipping')->where('awb_number', $awb)->get()->result_array();
        return $result['0']['id'];
    }

   
    public function get_departmentname($escalation_id)
    {

        $result = $this->db->select('type')->from('escalations')->where('id', $escalation_id)->get()->result_array();
        return $result['0']['type'];
    }

    public function check_manifest_id($check=array())
    {

        if(empty($check))
        return false;
       
       

        $manifest_id =  $this->db->select('id')->from('pickups')->where('id', $check['manifest_id'])->where('user_id', $check['user_id'])->where('pickup_done','0')->get()->result_array();
        
        if(!empty($manifest_id) || count($manifest_id) >0)
        {
            return 'true';
        }

        

    }
     public function check_awb_number_in_order_shipping($check=array())
     {

     
        if(empty($check))
        return false;
        
        $ref_id =  $this->db->select('ref_id')->from('escalations')->where('user_id', $check['user_id'])->get()->result_array();
      
        if(empty($ref_id) || count($ref_id)=='0')
        {
            return 'false';
        }


        if(count($ref_id) >0)
        {

            for($i=0;$i<count($ref_id);$i++)
            {
               
                $result =  $this->db->select('awb_number')->where('awb_number',$check['awb_numbers'])->from('order_shipping')->where('id',$ref_id[$i]['ref_id'])->get()->result_array();
                
           
                if(!empty($result))
                {
                  return '0';
                }
               
                
                
            }
          
        }


     }
    public function check_awb_number($check=array())
    {
     
        if(empty($check))
        return false;
        
        $id =  $this->db->select('id')->from('escalation_transfer')->where('user_id', $check['user_id'])->get()->result_array();
        
        if (empty($id) || count($id) =='0')
        {
          
          return true;
        }
        if(count($id) >0)
        {

            for($i=0;$i<count($id);$i++)
            {
                $result =  $this->db->select('awb_numbers')->from('escalation_transfer')->where('id',$id[$i]['id'])->get()->result_array();
                $explode =  explode(",", $result['0']['awb_numbers']);
                
 
                if (in_array($check['awb_numbers'], $explode)) {

                   
                   return '0';
                }
               
                
                
            }
        }
    }


    //for department transfer with awb number

    function insert_transfer_with_awb($save = array())
    {
        if (empty($save))
            return false;
        $result =  $this->db->select('id,awb_numbers')->from('escalation_transfer')->where('esc_id', $save['esc_id'])->get()->result_array();


        if (count($result) > 0) {
            $explode =  explode(",", $result['0']['awb_numbers']);

            if (in_array($save['awb_numbers'], $explode)) {

                $this->db->set('type', $save['type'])->set('sub_type', $save['sub_type'])->set('remarks', $save['remarks'])->where('esc_id', $save['esc_id'])->update($this->transfer);
                
                return $this->db->insert_id();
            } else {

                $val = $result['0']['awb_numbers'];

                $new = $val . ',' . $save['awb_numbers'];

                $this->db->set('awb_numbers', $new)->where('esc_id', $save['esc_id'])->update($this->transfer);

                return $this->db->insert_id();
            }
        } else {
            $save['created'] = time();

            $this->db->insert($this->transfer, $save);
            return $this->db->insert_id();
        }
    }

    //for department transfer without awb number
    public function insert_transfer_without_awb($save = array())
    {
        if (empty($save))
            return false;

        $result =  $this->db->select('id,awb_numbers')->from('escalation_transfer')->where('esc_id', $save['esc_id'])->get()->result_array();

        if (count($result) > 0) {



            $this->db->set('type', $save['type'])->set('sub_type', $save['sub_type'])->set('remarks', $save['remarks'])->where('esc_id', $save['esc_id'])->update($this->transfer);

            return true;
        } else {
            $save['created'] = time();

            $this->db->insert($this->transfer, $save);
            return true;
        }
    }

    function insert_action($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();

        $this->db->insert($this->action_table, $save);
        return $this->db->insert_id();
    }

    function setLimit(int $value)
    {
        $this->limit = $value;
    }

    function applyLimit()
    {
        $this->db->limit($this->limit);
    }

    function setOffset(int $value)
    {
        $this->offset = $value;
    }

    function applyOffset()
    {
        $this->db->offset($this->offset);
    }




    function setStatusFilter($value = false)
    {
        $this->filters['status'] = $value;
    }

    function applyStatusFilter()
    {
        if (!empty($this->filters['status']))
            switch (strtolower($this->filters['status'])) {
                case 'seller replied':
                    $this->db->where('escalations.last_action_by', 'seller');
                    $this->db->where_not_in('escalations.escalation_status', array('new', 'closed'));
                    break;
                case 'reopened':
                    $this->db->where('escalations.last_action_by', 'seller');
                    $this->db->where_in('escalations.escalation_status', array('closed'));
                    break;
                case 'transferred':
                    // $this->db->where('escalations.last_action_by', 'seller');
                    $this->db->where_in('escalation_transfer.escalation_status', array('transferred'));
                    break;
                default:

                    $this->db->where('escalations.escalation_status', $this->filters['status']);
            }
    }

    function setMultiStatusFilter(array $values)
    {
        $this->filters['status_in'] = $values;
    }

    function applyMultiStatusFilter()
    {
        if (!empty($this->filters['status_in'])) {
            $this->db->where_in('escalations.escalation_status', $this->filters['status_in']);
        }
    }

    function setMultiStatusNotInFilter(array $values)
    {
        $this->filters['status_not_in'] = $values;
    }

    function applyMultiStatusNotinFilter()
    {
        if (!empty($this->filters['status_not_in']))
            $this->db->where_not_in('escalations.escalation_status', $this->filters['status_not_in']);
    }

    function setCourierFilter($value = false)
    {
        $this->filters['courier_id'] = $value;
    }

    function applyCourierFilter()
    {
        if (!empty($this->filters['courier_id']))
            $this->db->where('order_shipping.courier_id', $this->filters['courier_id']);
    }

    function setMultiCourierFilter(array $values)
    {
        $this->filters['courier_id_in'] = $values;
    }

    function applyMultiCourierFilter()
    {
        if (!empty($this->filters['courier_id_in']))
            $this->db->where_in('order_shipping.courier_id', $this->filters['courier_id_in']);
    }

    function setStartDateFilter(int $start_date)
    {
        $this->filters['start_date'] = $start_date;
    }

    function setEndDateFilter(int $end_date)
    {
        $this->filters['end_date'] = $end_date;
    }

    function applyDateFilter()
    {
        if (!empty($this->filters['start_date']))
            $this->db->where("escalations.created >= " . $this->filters['start_date']);
        if (!empty($this->filters['end_date']))
            $this->db->where("escalations.created <= " . $this->filters['end_date']);
    }

    function setSellerFilter($value = false)
    {
        $this->filters['seller_id'] = $value;
    }

    function applySellerFilter()
    {
        if (!empty($this->filters['seller_id']))
            $this->db->where_in('escalations.user_id', $this->filters['seller_id']);
    }

    function setMultiSellerFilter(array $values)
    {
        $this->filters['seller_id_in'] = $values;
    }

    function applyMultiSellerFilter()
    {
        if (!empty($this->filters['seller_id_in']))
            $this->db->where_in('escalations.user_id', $this->filters['seller_id_in']);
    }

    function setEscalationIDFilter(array $values)
    {
        $this->filters['escalation_id_in'] = $values;
    }

    function applyEscalationIDFilter()
    {
        if (!empty($this->filters['escalation_id_in']))
            $this->db->where_in('escalations.id', $this->filters['escalation_id_in']);
    }

    function setMultiEscalationIDFilter(array $values)
    {
        $this->filters['escalation_id_in'] = $values;
    }

    function applyMultiEscalationIDFilter()
    {
        if (!empty($this->filters['escalation_id_in']))
            $this->db->where_in('escalations.id', $this->filters['escalation_id_in']);
    }

    function setManagerFilter($value = false)
    {
        $this->filters['manager_id'] = $value;
    }

    function setSupportCategoryFilter($value = false)
    {
        $this->filters['support_category'] = $value;
    }

    function setSupport_user($value = false)
    {
        $this->filters['users'] = $value;
    }

    function applySupportCategoryFilter()
    {
        if (!empty($this->filters['support_category']))
            $this->db->where_in('users.support_category', $this->filters['support_category']);
    }

    function applyManagerFilter()
    {
        if (!empty($this->filters['manager_id']))
            $this->db->where('users.account_manager_id', $this->filters['manager_id']);
    }

    function applysetSupport_user()
    {
        if (!empty($this->filters['users']))
        {
        if($this->filters['users']=='rsc'){
            $this->db->where_in('users.is_rsc', 'yes');
            $this->db->where_in('users.is_franchise', 'yes');
 
        }else if($this->filters['users']=='1') {
            $this->db->where_in('users.login_role', '1');
        }
        else{
            $this->db->where_in('users.is_franchise', $this->filters['users']);
            $this->db->where_in('users.is_rsc', 'no');
 
        }
      }
      else
      {
        $this->db->group_start()
        ->where_in('users.is_franchise', 'yes')
        ->or_where_in('users.login_role', '1')
        ->group_end();
      }
     // echo $this->db->last_query
    }

    function setMultiManagerFilter(array $values)
    {
        $this->filters['manager_id_in'] = $values;
    }

    function applyMultiManagerFilter()
    {
        if (!empty($this->filters['manager_id_in']))
            $this->db->where_in('escalations.agent_id', $this->filters['manager_id_in']);
    }

    function setRaisedByFilter($value = false)
    {
        $this->filters['raised_by'] = $value;
    }

    function applyRaisedByFilter()
    {
        if (!empty($this->filters['raised_by']))
            $this->db->where('escalations.created_by', $this->filters['raised_by']);
    }


    function setEscTypeFilter($value = false)
    {
        $this->filters['escalation_type'] = $value;
    }

    function applyEscTypeFilter()
    {
        if (!empty($this->filters['escalation_type']))
            $this->db->where('escalations.type', $this->filters['escalation_type']);
    }

    function setEscSubTypeFilter($value = false)
    {
        $this->filters['escalation_sub_type'] = $value;
    }
    function setPriorityFilter($value = false)
    {
        $this->filters['priority'] = $value;  
    }
    function applyPriorityFilter()
    {
        if (!empty($this->filters['priority']))
        $this->db->where('escalations.priority', $this->filters['priority']);
    }

    function applyEscSubTypeFilter()
    {
        if (!empty($this->filters['escalation_sub_type']))
            $this->db->where('escalations.sub_type', $this->filters['escalation_sub_type']);
    }


    function applyFilters()
    {
        $this->applyMultiStatusFilter();
        $this->applyMultiStatusNotinFilter();
        $this->applyCourierFilter();
        $this->applyMultiCourierFilter();
        $this->applyDateFilter();
        $this->applySellerFilter();
        $this->applyMultiSellerFilter();
        $this->applyEscalationIDFilter();
        $this->applyMultiEscalationIDFilter();
        $this->applyManagerFilter();
        $this->applyMultiManagerFilter();
        $this->applyRaisedByFilter();
        $this->applyEscTypeFilter();
        $this->applyEscSubTypeFilter();
        $this->applySupportCategoryFilter();
        $this->applysetSupport_user();
        $this->applyPriorityFilter();
    }




    function getEscalationAction($esc_id = false)
    {
        if (!$esc_id)
            return false;

        $this->db->select('escalation_action.*, users.fname, users.lname,users.is_admin');

        $this->db->where('escalation_id', $esc_id);
        $this->db->order_by('id', 'desc');

        $this->db->join('users', 'users.id = escalation_action.action_user_id', 'LEFT');
        $q = $this->db->get($this->action_table);
        return $q->result();
    }


    function escalationStatsCal()
    {
        $this->db->select(
            "e.type as escalation_type,"
                . "sum(case when (e.created >= " . strtotime('-3 days midnight') . " ) then 1 else 0 end) as less_than_3,"
                . "sum(case when (e.created < " . strtotime('-3 days midnight') . " and e.created >= " . strtotime('-5 days midnight') . " ) then 1 else 0 end) as less_than_5,"
                . "sum(case when (e.created < " . strtotime('-5 days midnight') . " and e.created >= " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as less_than_10,"
                . "sum(case when ( e.created < " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as more_than_10,"
                . "sum(case
                 when (e.type = 'pickup' and e.created < " . (time() - $this->config->item('esc_pickup_tat')) . " ) then 1
                 when (e.type = 'tech' and e.created < " . (time() - $this->config->item('esc_tech_tat')) . " ) then 1
                 when (e.type = 'weight' and e.created < " . (time() - $this->config->item('esc_weight_tat')) . " ) then 1
                 when (e.type = 'billing' and e.created < " . (time() - $this->config->item('esc_billing_tat')) . " ) then 1
                 when (e.type = 'callback' and e.created < " . (time() - $this->config->item('esc_callback_tat')) . " ) then 1
                  else 0 end) as tat_breached,"
                . "sum(1)  as total_escalations"
        );

        $this->db->where_not_in('e.escalation_status', array('pending from seller', 'cancelled', 'closed', 'deleted'));
        $this->db->where('e.type !=', 'shipment');
        $this->db->group_by('e.type');

        $this->db->order_by('total_escalations', 'desc');

        $q = $this->db->get($this->table . ' as e');

        return $q->result();
    }

    function escalationStatsCalAccountManagerWise()
    {
        $this->db->select(
            "e.type as escalation_type,"
                . "sum(case when (e.created >= " . strtotime('-3 days midnight') . " ) then 1 else 0 end) as less_than_3,"
                . "sum(case when (e.created < " . strtotime('-3 days midnight') . " and e.created >= " . strtotime('-5 days midnight') . " ) then 1 else 0 end) as less_than_5,"
                . "sum(case when (e.created < " . strtotime('-5 days midnight') . " and e.created >= " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as less_than_10,"
                . "sum(case when ( e.created < " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as more_than_10,"
                . "sum(case
                 when (e.type = 'pickup' and e.created < " . (time() - $this->config->item('esc_pickup_tat')) . " ) then 1
                 when (e.type = 'tech' and e.created < " . (time() - $this->config->item('esc_tech_tat')) . " ) then 1
                 when (e.type = 'weight' and e.created < " . (time() - $this->config->item('esc_weight_tat')) . " ) then 1
                 when (e.type = 'billing' and e.created < " . (time() - $this->config->item('esc_billing_tat')) . " ) then 1
                 when (e.type = 'callback' and e.created < " . (time() - $this->config->item('esc_callback_tat')) . " ) then 1
                  else 0 end) as tat_breached,"
                . "sum(1)  as total_escalations,"
                . "am.fname as am_fname,"
                . "am.lname as am_lname,"
                . "am.id as am_id,"
        );

        $this->db->where_not_in('e.escalation_status', array('pending from seller', 'cancelled', 'closed', 'deleted'));
        $this->db->where('e.type !=', 'shipment');
        $this->db->group_by('e.type, u.account_manager_id');

        $this->db->order_by('total_escalations', 'desc');

        $this->db->join('users as u', 'u.id = e.user_id', 'LEFT');
        $this->db->join('users as am', 'am.id = u.account_manager_id', 'LEFT');

        $q = $this->db->get($this->table . ' as e');

        return $q->result();
    }

    // function shipemntEscalationStatsCalold()
    // {
    //     $this->db->select(
    //         "e.sub_type as shipment_type,"
    //             . "sum(case when (e.created >= " . strtotime('-3 days midnight') . " ) then 1 else 0 end) as less_than_3,"
    //             . "sum(case when (e.created < " . strtotime('-3 days midnight') . " and e.created >= " . strtotime('-5 days midnight') . " ) then 1 else 0 end) as less_than_5,"
    //             . "sum(case when (e.created < " . strtotime('-5 days midnight') . " and e.created >= " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as less_than_10,"
    //             . "sum(case when ( e.created < " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as more_than_10,"
    //             . "sum(case
    //              when (e.sub_type = 're-attempt - fake remarks' and e.created < " . (time() - $this->config->item('esc_shipment_re_attempt_fr')) . " ) then 1
    //              when (e.sub_type = 'urgent delivery' and e.created < " . (time() - $this->config->item('esc_shipment_urgent_delivery')) . " ) then 1
    //              when (e.sub_type = 're-attempt' and e.created < " . (time() - $this->config->item('esc_shipment_re_attempt')) . " ) then 1
    //              when (e.sub_type = 'stuck in transit' and e.created < " . (time() - $this->config->item('esc_shipment_stuck_shipment')) . " ) then 1
    //              when (e.sub_type = 'hold shipment' and e.created < " . (time() - $this->config->item('esc_shipment_hold_shipment')) . " ) then 1
    //              when (e.sub_type = 'lost or damaged' and e.created < " . (time() - $this->config->item('esc_shipment_lost_damanged')) . " ) then 1
    //              when (e.sub_type = 'status mismatch' and e.created < " . (time() - $this->config->item('esc_shipment_status_mismatch')) . " ) then 1
    //              when (e.sub_type = 'proof of delivery' and e.created < " . (time() - $this->config->item('esc_shipment_proof_of_delivery')) . " ) then 1
    //              when (e.sub_type = 'self collect - branch address required' and e.created < " . (time() - $this->config->item('esc_shipment_self_collect')) . " ) then 1
    //              when (e.sub_type = 'rto instruction' and e.created < " . (time() - $this->config->item('esc_shipment_rto_instructions')) . " ) then 1
    //              when (e.sub_type = 'freight charges reversal' and e.created < " . (time() - $this->config->item('esc_shipment_charges_reversal')) . " ) then 1
    //              when (e.sub_type = 'change payment type' and e.created < " . (time() - $this->config->item('esc_shipment_change_payment_type')) . " ) then 1
    //              when (e.sub_type = 'other' and e.created < " . (time() - $this->config->item('esc_shipment_others')) . " ) then 1
    //               else 0 end) as tat_breached,"
    //             . "sum(1)  as total_escalations"
    //     );

    //     $this->db->where_not_in('e.escalation_status', array('pending from seller', 'cancelled', 'closed', 'deleted'));
    //     $this->db->where('e.type', 'shipment');
    //     $this->db->group_by('e.sub_type');

    //     $this->db->order_by('total_escalations', 'desc');

    //     $q = $this->db->get($this->table . ' as e');

    //     return $q->result();
    // }

    function shipemntEscalationStatsCal($start_date, $end_date,$shipment)
    {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		
       
        $this->db->select(
            "e.sub_type as issue_type,"
              
                . "sum(case
                 when (e.sub_type = 'OTP request' and e.created < " . (time() - $this->config->item('request_otp_request')) . " and e.created < " . strtotime('+1 days midnight') . " ) then 1 
                 when (e.sub_type = 're-attempt' and e.created < " . (time() - $this->config->item('request_reattempt')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                 when (e.sub_type = 'RTO instruction' and e.created < " . (time() - $this->config->item('request_rto_instruction')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                 when (e.sub_type = 'self collect - branch address required' and e.created < " . (time() - $this->config->item('request_self_collect_branch_address_required')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                 when (e.sub_type = 'alternate contact / address' and e.created < " . (time() - $this->config->item('request_alternate_contact_address')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                 when (e.sub_type = 'tech-error' and e.created < " . (time() - $this->config->item('request_tech_error')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                 when (e.sub_type = 'hold shipment' and e.created < " . (time() - $this->config->item('request_hold_shipment')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                 when (e.sub_type = 'shipment status' and e.created < " . (time() - $this->config->item('query_shipment_status')) . " and e.created < " . strtotime('+1 days midnight') . ") then 1
                  else 0 end) as less_than_1,"
                 
                  . "sum(case
                 when (e.sub_type = 'urgent delivery' and e.created < " . (time() - $this->config->item('request_urgent_delivery')) . " and e.created < " . strtotime('+2 days midnight') . " ) then 1
                 when (e.sub_type = 'fake NDR' and e.created < " . (time() - $this->config->item('complaint_fake_ndr')) . " and e.created < " . strtotime('+2 days midnight') . ") then 1
                 when (e.sub_type = 'fake delivery updated' and e.created < " . (time() - $this->config->item('compliant_fake_delivery_updated')) . " and e.created < " . strtotime('+2 days midnight') . ") then 1
                 when (e.sub_type = 'RTO undelivered' and e.created < " . (time() - $this->config->item('compliant_rto_undelivered')) . " and e.created < " . strtotime('+2 days midnight') . ") then 1
                 when (e.sub_type = 'wrong product recieved' and e.created < " . (time() - $this->config->item('compliant_wrong_product_recieved')) . " and e.created < " . strtotime('+2 days midnight') . ") then 1
                  else 0 end) as less_than_2,"

                  . "sum(case
                 when (e.sub_type = 'POD required' and e.created < " . (time() - $this->config->item('request_pod_required')) . " and e.created < " . strtotime('+3 days midnight') . ") then 1
                 when (e.sub_type = 'forward stuck in transit' and e.created < " . (time() - $this->config->item('complaint_forward_stuck_in_transit')) . " and e.created < " . strtotime('+3 days midnight') . ") then 1
                 when (e.sub_type = 'RTO stuck in transit' and e.created < " . (time() - $this->config->item('compliant_rto_stuck_in_transit')) . " and e.created < " . strtotime('+3 days midnight') . ") then 1
                  else 0 end) as less_than_3,"

                  . "sum(case
                   when (e.sub_type = 'claim status' and e.created < " . (time() - $this->config->item('query_claim_status')) . " and e.created < " . strtotime('+7 days midnight') . ") then 1
                  else 0 end) as less_than_7,"
                  
                . "sum(1)  as total_escalations"
        );

        if(!empty($shipment))
        {
        $this->db->where('e.type', $shipment);
        }
        $this->db->where('e.created >=', $start_date);
       $this->db->where('e.created <=', $end_date);
        $this->db->group_by('e.sub_type');
       
        $this->db->order_by('total_escalations', 'desc');

        $q = $this->db->get($this->table . ' as e');

        return $q->result();
    }


    function shipemntEscalationCourierWise()
    {
        $this->db->select(
            "e.sub_type as shipment_type,"
                . "c.name as courier_name,"
                . "c.id as courier_id,"
                . "sum(1)  as total_escalations,"
                . "sum(case when (e.created >= " . strtotime('-3 days midnight') . " ) then 1 else 0 end) as less_than_3,"
                . "sum(case when (e.created < " . strtotime('-3 days midnight') . " and e.created >= " . strtotime('-5 days midnight') . " ) then 1 else 0 end) as less_than_5,"
                . "sum(case when (e.created < " . strtotime('-5 days midnight') . " and e.created >= " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as less_than_10,"
                . "sum(case when ( e.created < " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as more_than_10,"
                . "sum(case
                 when (e.sub_type = 're-attempt - fake remarks' and e.created < " . (time() - $this->config->item('esc_shipment_re_attempt_fr')) . " ) then 1
                 when (e.sub_type = 'urgent delivery' and e.created < " . (time() - $this->config->item('esc_shipment_urgent_delivery')) . " ) then 1
                 when (e.sub_type = 're-attempt' and e.created < " . (time() - $this->config->item('esc_shipment_re_attempt')) . " ) then 1
                 when (e.sub_type = 'stuck in transit' and e.created < " . (time() - $this->config->item('esc_shipment_stuck_shipment')) . " ) then 1
                 when (e.sub_type = 'hold shipment' and e.created < " . (time() - $this->config->item('esc_shipment_hold_shipment')) . " ) then 1
                 when (e.sub_type = 'lost or damaged' and e.created < " . (time() - $this->config->item('esc_shipment_lost_damanged')) . " ) then 1
                 when (e.sub_type = 'status mismatch' and e.created < " . (time() - $this->config->item('esc_shipment_status_mismatch')) . " ) then 1
                 when (e.sub_type = 'proof of delivery' and e.created < " . (time() - $this->config->item('esc_shipment_proof_of_delivery')) . " ) then 1
                 when (e.sub_type = 'self collect - branch address required' and e.created < " . (time() - $this->config->item('esc_shipment_self_collect')) . " ) then 1
                 when (e.sub_type = 'rto instruction' and e.created < " . (time() - $this->config->item('esc_shipment_rto_instructions')) . " ) then 1
                 when (e.sub_type = 'freight charges reversal' and e.created < " . (time() - $this->config->item('esc_shipment_charges_reversal')) . " ) then 1
                 when (e.sub_type = 'change payment type' and e.created < " . (time() - $this->config->item('esc_shipment_change_payment_type')) . " ) then 1
                 when (e.sub_type = 'other' and e.created < " . (time() - $this->config->item('esc_shipment_others')) . " ) then 1
                  else 0 end) as tat_breached,"
        );

        $this->db->where_not_in('e.escalation_status', array('pending from seller', 'cancelled', 'closed', 'deleted'));
        $this->db->where('e.type', 'shipment');

        $this->db->join('order_shipping as s', 's.id = e.ref_id', 'LEFT');
        $this->db->join('courier as c', 'c.id = s.courier_id', 'LEFT');
        $this->db->group_by('e.sub_type, s.courier_id');

        $this->db->order_by('total_escalations', 'desc');

        $q = $this->db->get($this->table . ' as e');

        return $q->result();
    }


    function shipemntEscalationAccountManagerWise()
    {
        
        $this->db->select(
            "e.sub_type as shipment_type,"
                . "am.fname as am_fname,"
                . "am.lname as am_lname,"
                . "am.id as am_id,"
                . "sum(1)  as total_escalations,"
                . "sum(case when (e.created >= " . strtotime('-3 days midnight') . " ) then 1 else 0 end) as less_than_3,"
                . "sum(case when (e.created < " . strtotime('-3 days midnight') . " and e.created >= " . strtotime('-5 days midnight') . " ) then 1 else 0 end) as less_than_5,"
                . "sum(case when (e.created < " . strtotime('-5 days midnight') . " and e.created >= " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as less_than_10,"
                . "sum(case when ( e.created < " . strtotime('-10 days midnight') . " ) then 1 else 0 end) as more_than_10,"
                . "sum(case
                 when (e.sub_type = 're-attempt - fake remarks' and e.created < " . (time() - $this->config->item('esc_shipment_re_attempt_fr')) . " ) then 1
                 when (e.sub_type = 'urgent delivery' and e.created < " . (time() - $this->config->item('esc_shipment_urgent_delivery')) . " ) then 1
                 when (e.sub_type = 're-attempt' and e.created < " . (time() - $this->config->item('esc_shipment_re_attempt')) . " ) then 1
                 when (e.sub_type = 'stuck in transit' and e.created < " . (time() - $this->config->item('esc_shipment_stuck_shipment')) . " ) then 1
                 when (e.sub_type = 'hold shipment' and e.created < " . (time() - $this->config->item('esc_shipment_hold_shipment')) . " ) then 1
                 when (e.sub_type = 'lost or damaged' and e.created < " . (time() - $this->config->item('esc_shipment_lost_damanged')) . " ) then 1
                 when (e.sub_type = 'status mismatch' and e.created < " . (time() - $this->config->item('esc_shipment_status_mismatch')) . " ) then 1
                 when (e.sub_type = 'proof of delivery' and e.created < " . (time() - $this->config->item('esc_shipment_proof_of_delivery')) . " ) then 1
                 when (e.sub_type = 'self collect - branch address required' and e.created < " . (time() - $this->config->item('esc_shipment_self_collect')) . " ) then 1
                 when (e.sub_type = 'rto instruction' and e.created < " . (time() - $this->config->item('esc_shipment_rto_instructions')) . " ) then 1
                 when (e.sub_type = 'freight charges reversal' and e.created < " . (time() - $this->config->item('esc_shipment_charges_reversal')) . " ) then 1
                 when (e.sub_type = 'change payment type' and e.created < " . (time() - $this->config->item('esc_shipment_change_payment_type')) . " ) then 1
                 when (e.sub_type = 'other' and e.created < " . (time() - $this->config->item('esc_shipment_others')) . " ) then 1
                  else 0 end) as tat_breached,"
        );

        $this->db->where_not_in('e.escalation_status', array('pending from seller', 'cancelled', 'closed', 'deleted'));
        $this->db->where('e.type', 'shipment');

        $this->db->group_by('e.sub_type, u.account_manager_id');

        $this->db->join('users as u', 'u.id = e.user_id', 'LEFT');
        $this->db->join('users as am', 'am.id = u.account_manager_id', 'LEFT');


        $this->db->order_by('total_escalations', 'desc');

        $q = $this->db->get($this->table . ' as e');

        return $q->result();
    }


    function getWeightEscIDUsingAWBNumber($awb_number = false)
    {
        if (!$awb_number)
            return false;
        $this->db->select('e.id');

        $this->db->limit(1);

        $this->db->where('e.type', 'weight');

        $this->db->where('s.awb_number', $awb_number);

        $this->db->join('escalations as e', " e.ref_id = s.id and e.type='weight'");
        $q = $this->db->get('order_shipping as s');
        return $q->row()->id;
    }

    function countTickets($start_date = false, $end_date = false,$shipment="") {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(*) as total_tikets,
        sum(case when priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when priority="P3" THEN 1 ELSE 0 END) as total_p3'
    );
       $this->db->where('created >=', $start_date);
       $this->db->where('created <=', $end_date);
       if(!empty($shipment))
       {
       $this->db->where('type', $shipment);
       }
        $q = $this->db->get($this->table);
       
        return $q->row();
	
    }

    function countTicketsOpen($start_date = false, $end_date = false,$shipment="") {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(*) as total_tikets_open,
        sum(case when priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when priority="P3" THEN 1 ELSE 0 END) as total_p3');
       $this->db->where('created >=', $start_date);
       $this->db->where('created <=', $end_date);
       $this->db->where('escalation_status', 'new');
       if(!empty($shipment))
       {
       $this->db->where('type', $shipment);
       }
        $q = $this->db->get($this->table);
        return $q->row();
	
    }
    
    function countTicketsclose($start_date = false, $end_date = false,$shipment="") {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(*) as total_tikets_close,
        sum(case when priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when priority="P3" THEN 1 ELSE 0 END) as total_p3');
       $this->db->where('created >=', $start_date);
       $this->db->where('created <=', $end_date);
       $this->db->where('escalation_status', 'closed');
       if(!empty($shipment))
       {
       $this->db->where('type', $shipment);
       }
        $q = $this->db->get($this->table);
        
		return $q->row();
    }
    function countTicketsPendingfromseller($start_date = false, $end_date = false,$shipment="") {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(*) as total_tikets_pending,
        sum(case when priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when priority="P3" THEN 1 ELSE 0 END) as total_p3');
       $this->db->where('created >=', $start_date);
       $this->db->where('created <=', $end_date);
       $this->db->where('escalation_status', 'pending from seller');
       if(!empty($shipment))
       {
       $this->db->where('type', $shipment);
       }
        $q = $this->db->get($this->table);
        
		return $q->row();
    }
    function countTicketsRepliedseller($start_date = false, $end_date = false,$shipment="")
    {
        $this->db->select('count(*) as total_replied,
        sum(case when escalations.priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when escalations.priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when escalations.priority="P3" THEN 1 ELSE 0 END) as total_p3');
        $this->db->where_not_in('escalations.escalation_status', array('new', 'closed'));
        $this->db->where('escalations.last_action_by', 'seller');
        $this->db->where('escalations.created >=', $start_date);
        $this->db->where('escalations.created <=', $end_date);
        if(!empty($shipment))
       {
       $this->db->where('escalations.type', $shipment);
       }
        $this->db->join('escalation_action', 'escalation_action.id=escalations.last_action_id');
        
        $q = $this->db->get($this->table);
        return $q->row();
    }
    function PriorityWiseEscalation($start_date = false, $end_date = false)
    {

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('e.type as shipment_type,count(*) as total_tikets,
        sum(case when e.priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when e.priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when e.priority="P3" THEN 1 ELSE 0 END) as total_p3,
        sum(case when e.priority="P1" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p1,
        sum(case when e.priority="P2" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p2,
        sum(case when e.priority="P3" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p3,
        
        sum(case when e.priority="P1" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p1,
        sum(case when e.priority="P2" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p2,
        sum(case when e.priority="P3" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p3,
        
        sum(case when e.priority="P1" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p1,
        sum(case when e.priority="P2" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p2,
        sum(case when e.priority="P3" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p3,
        
        sum(case when e.priority="P1" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p1,
        sum(case when e.priority="P2" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p2,
        sum(case when e.priority="P3" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p3,
       '
    );
       $this->db->where('e.created >=', $start_date);
       $this->db->where('e.created <=', $end_date);
    
       $this->db->group_by('e.type');
       
        $q = $this->db->get($this->table . ' as e');
        
        return $q->result();
        
	
    }

    function UserWiseEscalation($start_date = false, $end_date = false)
    {

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(*) as total_tikets,
        sum(case when e.priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when e.priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when e.priority="P3" THEN 1 ELSE 0 END) as total_p3,
        sum(case when e.priority="P1" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p1,
        sum(case when e.priority="P2" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p2,
        sum(case when e.priority="P3" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p3,
        
        sum(case when e.priority="P1" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p1,
        sum(case when e.priority="P2" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p2,
        sum(case when e.priority="P3" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p3,
        
        sum(case when e.priority="P1" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p1,
        sum(case when e.priority="P2" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p2,
        sum(case when e.priority="P3" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p3,
        
        sum(case when e.priority="P1" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p1,
        sum(case when e.priority="P2" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p2,
        sum(case when e.priority="P3" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p3,
        u.fname,u.lname'
       

    );
       $this->db->where('e.created >=', $start_date);
       $this->db->where('e.created <=', $end_date);
    
       $this->db->join('users as u','u.id=e.agent_id');
       $this->db->group_by('e.agent_id');
       
        $q = $this->db->get($this->table . ' as e');
        // echo $this->db->last_query();
        // die();

        return $q->result();
        
	
    }


    function exportUserWiseEscalation($start_date = false, $end_date = false)
    {

        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();
		$this->db->select('count(*) as total_tikets,
        sum(case when e.priority="P1" THEN 1 ELSE 0 END) as total_p1,
        sum(case when e.priority="P2" THEN 1 ELSE 0 END) as total_p2,
        sum(case when e.priority="P3" THEN 1 ELSE 0 END) as total_p3,
        sum(case when e.priority="P1" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p1,
        sum(case when e.priority="P2" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p2,
        sum(case when e.priority="P3" and e.escalation_status="new" THEN 1 ELSE 0 END) as total_open_p3,
        
        sum(case when e.priority="P1" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p1,
        sum(case when e.priority="P2" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p2,
        sum(case when e.priority="P3" and e.escalation_status="closed" THEN 1 ELSE 0 END) as total_closed_p3,
        
        sum(case when e.priority="P1" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p1,
        sum(case when e.priority="P2" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p2,
        sum(case when e.priority="P3" and e.escalation_status="pending from seller" THEN 1 ELSE 0 END) as total_pending_p3,
        
        sum(case when e.priority="P1" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p1,
        sum(case when e.priority="P2" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p2,
        sum(case when e.priority="P3" and e.escalation_status != "new" and e.escalation_status != "closed" and e.last_action_by = "seller" THEN 1 ELSE 0 END) as total_replied_p3,
        u.fname,u.lname'
       

    );
       $this->db->where('e.created >=', $start_date);
       $this->db->where('e.created <=', $end_date);
    
       $this->db->join('users as u','u.id=e.agent_id');
       $this->db->group_by('e.agent_id');
       
        $this->db->from($this->table . ' as e');
        // echo $this->db->last_query();
        // die();

       // return $q->result();
        return $query =   $this->db->get_compiled_select();
        
	
    }

   
  
}
