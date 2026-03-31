<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Oracle_supplier_customer extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/oracle_supplier_customer_lib');
        $this->userHasAccess('razorpay_details');
        ini_set('memory_limit', '512M');
    }

    function all($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;
        $filter = $this->input->get('filter');
        $apply_filters = array();
        $status = !empty($filter['status']) ? $filter['status'] : '';

        $min_allowed_date = '2025-04-01';

        if (!empty($filter['start_date']) && $filter['start_date'] >= $min_allowed_date) {
            $apply_filters['start_date'] = $filter['start_date'];
        } else {
            $apply_filters['start_date'] = $min_allowed_date;
        }
        $apply_filters['end_date']    = !empty($filter['end_date']) ? $filter['end_date'] : '';

        if (!empty($filter['seller_ID'])) {
        $apply_filters['seller_ID'] = array_map('trim', explode(',', $filter['seller_ID']));

            // $seller_IDs = array_map('trim', explode(',', $filter['seller_ID']));
            // // pr($seller_IDs,1);
            // // $seller_ID=get_seller_ids($seller_IDs);

            // $apply_filters['seller_ID']= $seller_ID;
        }
        if (!empty($filter['id'])) {
            $apply_filters['id'] = $filter['id'];
        }
       
        $apply_filters['status'] = 'active';
        $apply_filters['franchise_done'] = 'yes';

        $total_row = $this->oracle_supplier_customer_lib->countByUserID($apply_filters);
        $config = array(
            'base_url' => base_url('admin/oracle_supplier_customer/all'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;
        $userlist = $this->oracle_supplier_customer_lib->fetchByUserID($limit, $offset, $apply_filters);


        $this->load->library('admin/user_lib');
        $seller_details = '';
        if (!empty($filter['id']))
            $seller_details = $this->oracle_supplier_customer_lib->getUserListFilter($filter['id']);
        
        $this->data['users'] = $seller_details;
        $this->data['userlist'] = $userlist;
        $this->data['filter'] = $filter;
        $bank_deta=[];
        $oracle_data =[];
        if (!empty($userlist)) {
           
            foreach($userlist as $us)
            {
            $user_id= $us->id;
            $bank_deta[] = $this->oracle_supplier_customer_lib->getBankIfsc($user_id);
            $oracle_data[] = $this->oracle_supplier_customer_lib->getOracleData($user_id);
            }
        }
      
        //  pr($this->data['users'],1);
        $admin_users  = $this->oracle_supplier_customer_lib->getAdminUsers();
        $this->data['admin_users'] = $admin_users;
        $this->data['bankdetails'] = $bank_deta;
        $this->data['oracle_data'] = $oracle_data;
        

        $this->layout('oracle_supplier_customer/index');
    }


    // create supplier in oracle 
    function createSupplier(){
            
        $seller_id     =   $this->input->post('seller_id');

        if(!$seller_id)
            return false;

        $getSellerDetails = $this->oracle_supplier_customer_lib->getSellerDetailsByIds($seller_id);
        if(!$getSellerDetails)
            return false;

            
        $cin_Number = '';
        if($getSellerDetails->companytype == 'Public Limited Company' || $getSellerDetails->companytype == 'Private Limited Company'){
            $cin_Number = $getSellerDetails->cin;
        }


        $type_of_creditor ='';
        if($getSellerDetails->is_franchise =='yes' && $getSellerDetails->is_rsc =='no'){
            $type_of_creditor  = 'COD Payable Franchise';
        }
        if($getSellerDetails->is_franchise =='yes' && $getSellerDetails->is_rsc =='yes'){
             $type_of_creditor  = 'COD Payable RSC Franchise';
        }


        $data = array();
        $data['id'] = 3; // fix
        $data['seller_id'] = $getSellerDetails->seller_id;
        $data['first_name'] = $getSellerDetails->fname;
        $data['last_name'] = $getSellerDetails->lname;
        $data['mobile_number'] = $getSellerDetails->phone;
        // $data['address'] = ucfirst($getSellerDetails->cmp_address);
        $data['address'] = ucfirst(substr($getSellerDetails->cmp_address, 0, 150)); 
        $data['city'] = $getSellerDetails->cmp_city;
        $data['state'] = $getSellerDetails->cmp_state;
        $data['pincode'] = $getSellerDetails->cmp_pincode;
        $data['pan_number'] = strtoupper($getSellerDetails->cmp_pan);
        $data['company_name'] = $getSellerDetails->company_name;
        $data['ifsc_code'] = $getSellerDetails->cmp_accifsc;
        $data['account_type'] = $getSellerDetails->cmp_acctype;
        $data['account_number'] = $getSellerDetails->cmp_accno;
        $data['remark'] = $getSellerDetails->cmp_accntholder;
        // $data['supplier_name'] =  $getSellerDetails->fname.' '.$getSellerDetails->lname;
        $data['supplier_name'] =  strtoupper($getSellerDetails->pan_card_name). '\\' .strtoupper($getSellerDetails->cmp_pan);
        $data['bank_account'] = $getSellerDetails->cmp_accno;
        $data['cmp_accntholder']  = $getSellerDetails->cmp_accntholder ?? '';
        $data['cmp_accifsc']  = $getSellerDetails->cmp_accifsc ?? '';
        $data['email'] =  $getSellerDetails->email ?? '';

        $data['cin_Number'] = $cin_Number;
        // $data['address_Name'] = 'COD Payable Wallet';
        $data['address_Name'] = $getSellerDetails->cmp_state;
        $data['supplier_Site'] = $getSellerDetails->company_name . ' - ' . $getSellerDetails->seller_id . ' (Franchise COD)';

        $data['agreement_date'] = date("Y-m-d", strtotime($getSellerDetails->created));
        $data['type_of_creditor'] = $type_of_creditor;

        

        // pr($data,1);
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, "https://stage-oracle.nimbuspost.com/api/v1/createOracle");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'authorization: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoibmltdXNfeHByZXNzYmVzcyIsImlhdCI6MTc0NTM4OTE1NiwiZXhwIjoyMDYwNzQ5MTU2fQ.SCxPCd0FahQyj_Qg2u7tlkEsYgS1oXHwr0QgTX5yf1c'
        ]);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            log_message('error', 'Curl error: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        // Convert JSON response to array
        $responseArray = json_decode($response, true);

        $responoseData = [];
        if ($responseArray['code'] == 200) {
            $message = 'Supplier created successfully. Account Number: ' . $responseArray['data']['SupplierContactId'];
            $responoseData['partyId'] = $responseArray['data']['partyId'] ?? 0;
            $responoseData['registryId'] = $responseArray['data']['RegistryId'] ?? 0;
            $responoseData['supplierAddressId'] = $responseArray['data']['SupplierAddressId'] ?? 0;
            $responoseData['supplierSiteId'] = $responseArray['data']['SupplierSiteId'] ?? 0;
        } else {
            $message = $responseArray['message'] ?? 'Something went wrong.';
        }
        
        $this->oracle_supplier_customer_lib->insertOrUpdateResponse($seller_id, $responseArray['code'], $message, 'supplier', $responoseData);

        echo json_encode($responseArray);
        exit;

    }

    function createCustomer(){
        $seller_id     =   $this->input->post('seller_id');

        if(!$seller_id)
            return false;

       
       
        $getSellerDetails = $this->oracle_supplier_customer_lib->getSellerDetailsByIds($seller_id);
        if(!$getSellerDetails)
            return false;


        $getPartyAdd = $this->oracle_supplier_customer_lib->getPartyAddressI($seller_id);
        if(!$getPartyAdd)
            return false;


        $data = array();
        $data['id'] = 3; // fix
        $data['seller_id'] =  $getSellerDetails->seller_id;
        $data['pan_number'] = strtoupper($getSellerDetails->cmp_pan);
        // $data['account_name'] = $getSellerDetails->fname.' '.$getSellerDetails->lname;
        $data['partyId'] = $getPartyAdd->partyId ?? 0;
        $data['RegistryId'] =  $getPartyAdd->registryId ?? 0;
        $data['SupplierAddressId'] = $getPartyAdd->supplierAddressId ?? 0;
        $data['cmp_accntholder']  = $getSellerDetails->cmp_accntholder ?? '';
        $data['cmp_accifsc']  = $getSellerDetails->cmp_accifsc ?? '';

        $data['account_name'] = $getSellerDetails->company_name . '-' . $getSellerDetails->seller_id.' (Franchise Freight)';

        $data['customer_group'] = "Franchise";  // fixed
        $data['fifo_applicable'] = "YES";  // fixed
        $data['sales_personName'] = $getSellerDetails->sale_fname .' '. $getSellerDetails->sale_lname;
        $data['credit_control_personName'] = $getSellerDetails->acc_manager_fname .' '. $getSellerDetails->acc_manager_lname;
        $data['legal_name'] = $getSellerDetails->pan_card_name ?? '';
        $data['parent_ledger_group'] = "Trade Receivable";
        $data['vertical'] = 4113;  // fixed
        $data['cin'] =  $getSellerDetails->cin ?? '';
        $data['tan'] = $getSellerDetails->cmp_tanno ?? '';
        $data['registration_number'] = $getSellerDetails->cmp_gstno ?? '';
        $data['agreement_date'] = date("Y-m-d", strtotime($getSellerDetails->created));
        
        $ch = curl_init();
        $ch = curl_init('https://stage-oracle.nimbuspost.com/api/v1/createCustomer');
 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'authorization: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoibmltdXNfeHByZXNzYmVzcyIsImlhdCI6MTc0NTM4OTE1NiwiZXhwIjoyMDYwNzQ5MTU2fQ.SCxPCd0FahQyj_Qg2u7tlkEsYgS1oXHwr0QgTX5yf1c'
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            log_message('error', 'Curl error: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        // Convert JSON response to array
        $responseArray = json_decode($response, true);

        if ($responseArray['code'] == 200) {
            $message = 'Customer created successfully. Account Number: ' . $responseArray['data']['AccountNumber'];
        } else {
            $message = $responseArray['message'] ?? 'Something went wrong.';
        }

        $this->oracle_supplier_customer_lib->insertOrUpdateResponse($seller_id, $responseArray['code'], $message,'customer');

        echo json_encode($responseArray);
        exit;

    }
   
    function exportOracleCSV()
    {

        $filter = $this->input->get('filter');
        $apply_filters = array();
        $status = !empty($filter['status']) ? $filter['status'] : '';

         $min_allowed_date = '2025-04-23';

        if (!empty($filter['start_date']) && $filter['start_date'] >= $min_allowed_date) {
            $apply_filters['start_date'] = $filter['start_date'];
        } else {
            $apply_filters['start_date'] = $min_allowed_date;
        }
        $apply_filters['end_date']    = !empty($filter['end_date']) ? $filter['end_date'] : '';

      

        if (!empty($filter['seller_ID'])) {
            $seller_IDs = array_map('trim', explode(',', $filter['seller_ID']));

            $apply_filters['seller_ID'] = array();
            $seller_ID=get_seller_ids($seller_IDs);
            $apply_filters['seller_ID']= $seller_ID;
        }

       
        $apply_filters['status'] = 'active';
        $apply_filters['franchise_done'] = 'no';

        $this->data['filter'] = $filter;
        $query = $this->oracle_supplier_customer_lib->fetchByOracleUserIDAllExports(1000000, 0, $apply_filters);
        //pr($query);die;
        $this->load->library('export_db');

        $export = new Export_db();
        $export->query($query);

        $filename = 'OracleSellerActiveList_' . time() . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        $file = fopen('php://output', 'w');
        $header = array(
            "User Id",
            "Sign up Date",
            "Verified Date",
            "Verify KYC Date",
            "Company",
            "Seller Name",
            "Seller Email",
            "Seller Contact",
            "Status",
            "Company Email",
            "Company Phone",
            "Company Type",
            "Company GST",
            "GST Constitution of Business",
            "GST Pan No.",
            "GST Taxpayer Type",
            "GST Status",
            "Company Pan Number",
            "Company Address",
            "Company City",
            "Company State",
            "Company Pincode",
            "Company Account Name",
            "Company Account Number",
            "IFSC Code",
            "Account Type",
            "Wallet Balance",
            "Wallet Limit",
            "Price Plan",
            "Register Date",
            "Remittance Cycle",
            "Account Manager Name",
            "Sales Person Name",
            "Lead Source",
            "Support Category",
            "Remittance Freeze",
            "Remittance Freeze Reason",
            "Freeze Reason Remark",
            "Remittance Frequency",
            "COD Hybrid Status",
            "Users Tag",
            "Liability Standard",
            "Liability SDD/NDD",
        );

        fputcsv($file, $header);
        while ($user = $export->next()) {

            if ($user->verified == '1') {
                $userStatus = 'Active';
            }
            if ($user->verified == '2') {
                $userStatus = 'InActive';
            }
            if ($user->verified == '0') {
                $userStatus = 'Process';
            }
            if ($user->verified == '3') {
                $userStatus = 'Verify with KYC';
            }
            if ($user->parent_id != 0) {
                $userStatus = 'Seller Employee';
            }
            if ($user->verified_date == '0') {
                $varifiy_date = "";
            } else {
                $varifiy_date = date("j-M-Y", $user->verified_date);
            }
            if ($user->verify_kyc_date == '0') {
                $verify_kyc_date = "";
            } else {
                $verify_kyc_date = date("j-M-Y", $user->verify_kyc_date);
            }
            $row = array(
                $user->seller_id,
                date("j-M-Y", strtotime($user->created)),
                $varifiy_date,
                $verify_kyc_date,
                ucwords($user->company_name),
                ucwords($user->fname . ' ' . $user->lname),
                $user->email,
                $user->phone,
                $userStatus,
                $user->cmp_email,
                $user->cmp_phone,
                ucwords($user->companytype),
                strtoupper($user->cmp_gstno),
                strtoupper($user->constitution_of_business),
                strtoupper($user->gstin_pan_no),
                strtoupper($user->taxpayer_type),
                strtoupper($user->gstin_status),
                strtoupper($user->cmp_pan),
                $user->cmp_address,
                ucwords($user->cmp_city),
                ucwords($user->cmp_state),
                $user->cmp_pincode,
                ucwords($user->cmp_accntholder),
                $user->cmp_accno,
                strtoupper($user->cmp_accifsc),
                ucwords($user->cmp_acctype),
                $user->wallet_balance,
                $user->wallet_limit,
                ucwords($user->pricing_plan),
                date("j-M-Y", strtotime($user->created)),
                'T+' . $user->remittance_cycle,
                ucwords($user->manager_fname . ' ' . $user->manager_lname),
                ucwords($user->sale_fname . ' ' . $user->sale_lname),
                ucwords($user->lead_source),
                ucwords($user->support_category),
                ($user->freeze_remittance == '0') ? 'No' : 'Yes',
                ucwords($user->reason_freeze_remittance),
                ucwords($user->reason_freeze_remark),
                ($user->remittance_transfer == '2') ? 'Weekly Twice' : 'Weekly Thrice',
                ($user->cod_hybrid_status == '1') ? 'Hybrid' : 'Non Hybrid',
                ucwords($user->applied_tags),
                $user->liability_standard,
                $user->liability_sdd_ndd,

            );
            fputcsv($file, $row);
        }
        fclose($file);
        exit;
    }


}
?>