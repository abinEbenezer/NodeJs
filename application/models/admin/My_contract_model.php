<?php

class My_contract_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'my_contract';
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

  

    function delete($id = false)
    {
        if (!$id)
            return false;

        $this->db->where('id', $id);
        $this->db->delete($this->table);

        return true;
    }

    function update_mycontract($save = array())
    {
        if (empty($save))
            return false;

        $this->db->set($save);
        
        if(!empty($save['user_id'])){
            $this->db->where('user_id', $save['user_id']);
        }
        
        $this->db->update($this->table);
        return true;
    }

    function update($save = array())
    {
        if (empty($save))
            return false;

        $this->db->set($save);
        if(!empty($save['transaction_id'])){
            $this->db->where('transaction_id', $save['transaction_id']);
        }
        if(!empty($save['reference_id'])){
            $this->db->where('reference_id', $save['reference_id']);
        }
        if(!empty($save['user_id'])){
            $this->db->where('user_id', $save['user_id']);
        }
        
        $this->db->update($this->table);
        return true;
    }

    function getlist_sign($id){
            
        $this->db->select("my_contract_zonal.*,users.id as user_id,users.email as user_email,users.created,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,company_details.agreement_url,my_contract.content,my_contract.stamp_content,users.is_franchise,users.is_rsc,users.login_role,my_contract.pdf_file");
         $this->db->where_in('users.id' ,$id);
         $this->db->where('my_contract.status' ,1);
         $this->db->where('my_contract.request_singing_status' ,0);
        $this->db->join('my_contract_zonal', 'my_contract_zonal.state =my_contract.pincode', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id =my_contract.user_id', 'LEFT');
        $this->db->join('users', 'users.id =my_contract.user_id', 'LEFT');
        $this->db->group_by('my_contract_zonal.state');
        $q = $this->db->get('my_contract');
        return $q->row();
            }


    function getlist($id)
    {

        $this->db->select("my_contract_zonal.*,users.id as user_id,users.email as user_email,users.created,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,company_details.agreement_url,my_contract.content,my_contract.stamp_content,users.is_franchise,users.is_rsc,users.login_role,my_contract.pdf_file");
        $this->db->where_in('users.id', $id);
        $this->db->where_in('my_contract.status', 1);
        $this->db->join('my_contract_zonal', 'my_contract_zonal.state =my_contract.pincode', 'LEFT');
        $this->db->join('company_details', 'company_details.user_id =my_contract.user_id', 'LEFT');
        $this->db->join('users', 'users.id =my_contract.user_id', 'LEFT');
        $this->db->group_by('my_contract_zonal.state');
        $q = $this->db->get('my_contract');
        return $q->row();
    }

     function getByUserID($user_id = false) {
           if (!$user_id)
          return false;
        
          $this->db->where('user_id', $user_id);
        //  $this->db->limit(1);
         $q = $this->db->get($this->table);
         return $q->row();
            }

            public function user_company_detail($user_id){
       
                $this->db->select("users.id,users.email,users.created,,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,company_details.user_id,company_details.cmp_pan,company_details.kycdoc_id,company_details.cmp_gstno,company_details.document_type,company_details.agreement_url,company_details.companytype,company_details.cmp_address,company_details.cmp_state,company_details.cmp_city,company_details.cmp_pincode,company_details.cmp_distr,company_details.cmppanno");
                $this->db->where('users.id' ,$user_id);
                $this->db->join('company_details', 'company_details.user_id =users.id', 'LEFT');
                $q = $this->db->get('users');
             return $q->row();
            }


            public function get_mycontract_list(){
                $this->db->select("*");
                $this->db->where('user_id !=' ,'');
                $this->db->where('stamp_status' ,'0');
                 $q = $this->db->get('my_contract');
             return $q->result();
            }

            public function get_mycontract(){

                $this->db->select("*");
                $this->db->where('status' ,'0');
                $this->db->where('stamp_error!=' ,'3');
                 $q = $this->db->get('my_contract');
              
             return $q->result();
            }

            public function get_signatory_list(){
                $this->db->select("*");
                $this->db->where('user_id !=' ,'');
                $this->db->where('stamp_status' ,'1');
                $this->db->where('payment_status' ,'1');
                 $q = $this->db->get('my_contract');
             return $q->result();
            }

            public function get_mycontract_list_sign(){
                $this->db->select("*");
                $this->db->where('user_id !=' ,'');
                $this->db->where('status' ,1);
         $this->db->where('request_singing_status' ,0);
                 $q = $this->db->get('my_contract');
             return $q->result();
            }


         

            public function get_mycontract_list_sign_signatory(){

                    $this->db->select("user_id");
                    $this->db->where('user_id !=' ,'');
                    $this->db->where('pre_request_id !=' ,'');
                    $this->db->where('status' ,1);
                    $this->db->where('stamp_status' ,1);
         $this->db->where('request_singing_status' ,1);
        //  $this->db->where('signatory_content is NOT NULL', NULL, FALSE);
        //  $this->db->or_where('signatory_content=','' );
         $this->db->where('status_first_party !=','confirm' );
         
          $q = $this->db->get('my_contract');
        
             return $q->result();
            }


            // function getlist_contract($apply_filters = array())
            // {
            
            //     $this->db->select("my_contract_zonal.*,my_contract.status,my_contract.status_first_party,my_contract.status_second_party,my_contract.signatory_content,my_contract.pre_request_id,users.id as user_id,users.email as user_email,users.created,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,company_details.agreement_url,my_contract.content,my_contract.stamp_content,users.is_franchise,users.is_rsc,my_contract.pdf_file");
            //     $this->db->join('my_contract_zonal', 'my_contract_zonal.state =my_contract.pincode', 'LEFT');
            //     $this->db->join('company_details', 'company_details.user_id =my_contract.user_id', 'LEFT');
            //     $this->db->join('users', 'users.id =my_contract.user_id', 'LEFT');
            //     $this->db->where('users.id !=' ,'');
            //     if (!empty($apply_filters['seller_id']))
            //     {
            //         $this->db->where_in('users.id', $apply_filters['seller_id']);
            //     }
            //     $this->db->group_by('my_contract_zonal.state');
            //     $q = $this->db->get('my_contract');
            //     return $q->result();
            // }
            function getuserlist_contract($limit = 50, $offset = 0,$apply_filters = array())
            {
            
                $this->db->select("my_contract.status,my_contract.status_first_party,my_contract.status_second_party,my_contract.signatory_content,my_contract.pre_request_id,users.id as user_id,users.email as user_email,users.created,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,
                my_contract.content,my_contract.stamp_content,users.is_franchise,users.is_rsc,users.francise_state as state,my_contract.pdf_file");
               
               // $this->db->join('company_details', 'company_details.user_id =users.id', 'INNER');
                $this->db->join('my_contract', 'my_contract.user_id =users.id', 'left');
                //$this->db->where('users.id !=' ,'');
                $this->db->group_start();
                $this->db->where('users.is_franchise', 'yes');
                $this->db->or_where('users.login_role', 1);
                $this->db->group_end();
                if (!empty($apply_filters['seller_id']))
                {
                    $this->db->where_in('users.id', $apply_filters['seller_id']);
                }
                if (!empty($apply_filters['start_date'])) {
                    $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
                }
        
                if (!empty($apply_filters['end_date'])) {
                    $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
                }
                 $this->db->limit($limit);
                 $this->db->offset($offset);
                  $q= $this->db->get('users');
                 // $this->db->last_query();
                 // die();
              
                return $q->result();
            }
            function countuserlist_contract($apply_filters = array())
            {
            
                $this->db->select("count(*) as total");
               
               // $this->db->join('company_details', 'company_details.user_id =users.id', 'INNER');
                $this->db->join('my_contract', 'my_contract.user_id =users.id', 'left');
                //$this->db->where('users.id !=' ,'');
                $this->db->where('users.is_franchise' ,'yes');
                if (!empty($apply_filters['seller_id']))
                {
                    $this->db->where_in('users.id', $apply_filters['seller_id']);
                }
                if (!empty($apply_filters['start_date'])) {
                    $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
                }
        
                if (!empty($apply_filters['end_date'])) {
                    $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
                }
               
                $q = $this->db->get('users');

               // echo $this->db->last_query();
              
                return $q->row()->total;
            }
            function exportuserlist_contract($limit = 50, $offset = 0,$apply_filters = array())
            {
            
                $this->db->select("my_contract.status,my_contract.status_first_party,my_contract.status_second_party,my_contract.signatory_content,my_contract.pre_request_id,users.id as user_id,users.email as user_email,users.created,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,
                my_contract.content,my_contract.stamp_content,users.is_franchise,users.is_rsc,users.francise_state as state,my_contract.pdf_file");
               
                $this->db->join('my_contract', 'my_contract.user_id =users.id', 'left');
               
                $this->db->where('users.is_franchise' ,'yes');
                if (!empty($apply_filters['seller_id']))
                {
                    $this->db->where_in('users.id', $apply_filters['seller_id']);
                }
                if (!empty($apply_filters['start_date'])) {
                    $this->db->where("users.created >= '" . $apply_filters['start_date'] . "'");
                }
        
                if (!empty($apply_filters['end_date'])) {
                    $this->db->where("users.created <= '" . $apply_filters['end_date'] . "'");
                }
                $this->db->limit($limit);
                $this->db->offset($offset);
                $this->db->from('users');
                
                return $query =   $this->db->get_compiled_select();
               
            }



                    function getlist_sign_apply($id){
            
                        $this->db->select("my_contract_zonal.*,users.id as user_id,users.email as user_email,users.created,users.phone,users.fname,users.lname,users.company_name,users.wallet_balance,users.wallet_limit,users.created,company_details.agreement_url,my_contract.content,my_contract.stamp_content,users.is_franchise,users.is_rsc,users.login_role,my_contract.pdf_file");
                         $this->db->where_in('users.id' ,$id);
                         $this->db->where('my_contract.status' ,1);
                        // $this->db->where('my_contract.request_singing_status' ,0);
                        $this->db->join('my_contract_zonal', 'my_contract_zonal.state =my_contract.pincode', 'LEFT');
                        $this->db->join('company_details', 'company_details.user_id =my_contract.user_id', 'LEFT');
                        $this->db->join('users', 'users.id =my_contract.user_id', 'LEFT');
                        $this->db->group_by('my_contract_zonal.state');
                        $q = $this->db->get('my_contract');
                        return $q->row();
                            }

                            function getlist_contract_count($filter = array()){
               
                                $this->db->select('count(*) as total');
                                $this->db->join('my_contract_zonal', 'my_contract_zonal.state =my_contract.pincode', 'LEFT');
                                $this->db->join('company_details', 'company_details.user_id =my_contract.user_id', 'LEFT');
                                $this->db->join('users', 'users.id =my_contract.user_id', 'LEFT');
                                $this->db->where('users.id !=' ,'');
                                if (!empty($filter['seller_id'])) {
                                    $this->db->where_in('users.id', $filter['seller_id']);
                                }
                                $this->db->group_by('my_contract_zonal.state');
                                $q = $this->db->get('my_contract');
                                return $q->row()->total;
                                    }
}
