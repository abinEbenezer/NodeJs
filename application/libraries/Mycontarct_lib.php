<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Mycontarct_lib extends MY_lib
{

    var $user_id;

    public function __construct($config = array())
    {
        parent::__construct();
        $this->CI->load->model('admin/user_model');
        $this->CI->load->model('admin/my_contract_model');
    }

    public function getby_userid($user_id)
    {
        $users = $this->CI->my_contract_model->getByUserID($user_id);
        return $users;
    }

    public function request_mycontract($userid=false, $accpt_data=false)
    {

        if (!$userid)
            return false;
            if (!$accpt_data)
            return false;

           
        $user = $this->CI->my_contract_model->user_company_detail($userid);
      
         if (!$user)
            return false;
         if ($user->companytype == 'Sole Proprietorship') {
            $second_party_name = $user->fname .' '. $user->lname;
            $adhar = 'UID';
            $adhar_no = $user->kycdoc_id;
            $entity_type = 'Individual';
        } else {
            $second_party_name = $user->company_name;
            $adhar = 'PAN';
            $adhar_no = $user->cmppanno;
            $entity_type = 'Organization';
        }
       
        $state_code = $this->CI->config->item('contract_second_state_codes');
      
        $statecode=array_keys($state_code, strtolower($user->cmp_state));
  
    if(empty($statecode)){
        $this->CI->session->set_flashdata('error', 'Please enter valid state name');
        redirect(base_url('quickkyc/franchiseAgreement'));
    }
        // $url = base_url('/assets/company_agreement/' . $accpt_data['agreement_url']);
        $url = $accpt_data['agreement_url'];

        $pdf = base64_encode(file_get_contents($url));

        $data = array(

            'reference_id' => $user->id . strtotime($user->created),
            'content' => $pdf,
            'first_party_name' => 'BUSYBEES LOGISTICS SOLUTIONS PRIVATE LIMITED',
            'second_party_name' => $second_party_name,
            'duty_payer_phone_number' => $user->phone,
            'duty_payer_email_id' => $user->email,
         
           'first_party_address' => array(
                'street_address' => 'Building B1, Kumar Cerebrum IT Park, Kalyani Nagar',
                'locality' => '',
                'pincode' => '411014',
                'city' => 'Pune',
                'state' => 'MH',
                'country' => 'india'
            ),
            'second_party_address' => array(
               'street_address' => $user->cmp_address,
                 'locality' => $user->cmp_distr,
                'pincode' => $user->cmp_pincode,
                'city' => $user->cmp_city,
                'state'=> $statecode[0],
                
            ),
            'stamp_amount' => 600,
            'consideration_amount' => 1000,
           'stamp_state' => 'MH',
           'stamp_type' => 'eSBTR',
            'stamp_duty_paid_by' => 'Second Party',
            'document_category' => 1,
            'document_reference_no' => $user->phone,
            "second_party_details" => array(
                'second_party_entity_type' => $entity_type,
               // 'date_of_birth' => '22-08-1999',
                'father_or_husband_name' => 'test',
                'second_party_id_type' => $adhar,
                'second_party_id_number' => strtoupper($adhar_no),
            ),
            'second_party_phone_number' => $user->phone,
            'first_party_authorized_person_name' => 'test',
            'second_party_authorized_person_name' => 'test',
            "esbtr_details" => array(
                'district' => '2201-PUNE',
                'sub_registrar_office' => 'IGR008-HVL1_HAVELI NO1 SUB REGISTRAR',
                'property_address' => array(
                    'addressline_1' => 'SASAASSA',
                    'road' => 'Kalyani Nagar',
                    'town_village' => 'Pune',
                    'district' => 'Pune',
                    'state' => 'MH',
                    'pincode' => '411014'
                ),
                'property_area' => '400',
                'property_area_unit' => 'Sq. feet'
            ),
            

        );

        $data_string = json_encode($data);

        $ch = curl_init('http://20.197.22.139:50501/api/RequestStampPaper');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data_string)
            )
        );

        $result = curl_exec($ch);

        $err = curl_error($ch);
        curl_close($ch);
        $response = json_decode($result);

     
        if($response->status=='failure' || $response->status=='failed'){
            $this->CI->session->set_flashdata('error', $response->message);
            redirect(base_url('quickkyc/franchiseAgreement'));
        }
   
       if (!empty($response->transaction_id) && !empty($response->reference_id) && $response->status=='success') {
            $array = array(
                'user_id' => $userid,
                'reference_id' => $response->reference_id,
                'transaction_id' => $response->transaction_id,
                'content' => $pdf,
                'pincode'=>strtolower($user->cmp_state),
                'request_api_content' => json_encode($response),
            );
            

                $this->CI->my_contract_model->create($array);
            
                $profile = new profile_lib();
             $profile->acceptagreementupdate($userid, $accpt_data);
               // $this->profile_lib->acceptagreementupdate($userid, $accpt_data);
               $this->CI->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
							redirect(base_url('quickkyc/franchiseAgreement'));
        }

 }


    public function get_stamp_paper_mycontract($user_id = false)
    {
        if (!$user_id)
            return false;

            $this->CI->load->library('user_lib');
       
            $api = new user_lib();
            $user =  $api->get_mycontract($user_id);
      
       if (!$user)
            return false;
      

        $url = "http://20.197.22.139:50501/api/GetStampPaper";



        $data = array(
            'reference_id' => $user->reference_id,
            'transaction_id' => $user->transaction_id,
        );

       
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",

            ),
        ));
        $response_content = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response_content);
       
        if (!$response)
            return false;
        if(!empty($response->Message) && $response->Message=='An error has occurred.'){
         if($user->stamp_error==0){
            $array = array('stamp_error'=>1);
            $this->CI->my_contract_model->update($array);
         }
         else if($user->stamp_error==1){
            $array = array('stamp_error'=>2);
            $this->CI->my_contract_model->update($array);
         }
         else if($user->stamp_error==2){
            $array = array('stamp_error'=>3);
            $this->CI->my_contract_model->update($array);
         }
        }
              if (!empty($response->content)) {
            $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';
            $fileTempPath = "assets/pdf_agreement/" . $file_name;
            $pdf_b64 = base64_decode($response->content);
            file_put_contents($fileTempPath, $pdf_b64);
              
            $array = array(
                'status' => 1,
                'user_id' => $user_id,
                'stamp_content' => $response->content,
                'transaction_id' => $response->transaction_id,
                'reference_id' => $response->reference_id,
                'stamp_paper_content' => json_encode($response),
                'pdf_file'=>$file_name,
                'stamp_error'=>3
            );
            $this->CI->my_contract_model->update($array);
        }

        return true;
    }

    public function get_request_singing_mycontract($user_id)
    {

        if (!$user_id)
            return false;
            $user_detail = $this->CI->my_contract_model->getlist_sign($user_id);
     
        if (!$user_detail)
            return false;

            if($user_detail->is_franchise=='yes' && $user_detail->is_rsc=='yes'){
                // $email='shantanu.bangal@xpressbees.com';
                // $mobile='9999999999';
                // $zonal='Shantanu Bangal';
                $email=$user_detail->rsc_email;
                $mobile=$user_detail->rsc_mobile;
                $zonal=$user_detail->rsc_name;
            }
            else if($user_detail->is_franchise=='no' && $user_detail->is_rsc=='no' && $user_detail->login_role == 1)
            {
                $email= 'chandan.agrawal@xpressbees.com';
                $mobile= '9999999999';
                $zonal= 'Chandan Agrawal';
            }
            else{
                $email=$user_detail->email;
                $mobile=$user_detail->mobile;
                $zonal=$user_detail->hub_zone_name;
            }

        $url = "http://20.197.22.139:50501/api/RequestSigning";

        // $url_pdf = base_url('/assets/company_agreement/' . $user_detail->agreement_url);
        $url_pdf = $user_detail->agreement_url;
        $pdf =file_get_contents($url_pdf);
        $number = preg_match_all("/\/Page\W/", $pdf, $dummy);
      
         $page_no=intval($number)+1;
        
       //  $request_id = mt_rand(1111,9999);
         $request_id = $user_detail->user_id;

         $stamp = base64_decode($user_detail->stamp_content);

         $data = array(
            "Pre_Request_Party_Id" => $user_detail->user_id,
            "Pre_Request_ID" =>  $request_id,
           "SignatoryName" => $user_detail->fname . $user_detail->lname,
            "DocumentName" => "my_contract.pdf",
            "FileData" => base64_encode($stamp),
            "Email" => $user_detail->user_email,
             "Designation" => "testing",
            "ContactNo" => $user_detail->phone,
            "IsSign" => 0,
            "SignningDate" => "",
            "SignStatus" => "",
            "Category" => "Company",
            "PlaceOfSign" => "12",
            "ModeOfSign" => "2,3",
            "PagesOfSign" => "ALL",
            "SerialNo" => 1,
            "TypeOfSignatory" => "Signatory",
            "PageNos" => "",
            "NumberOfPages" => $page_no,
            "XBID"=> $request_id
        );

        $data1 = array(
            "Pre_Request_Party_Id" => $user_detail->id,
            "Pre_Request_ID" =>  $request_id,
            "SignatoryName" => $zonal,
            "DocumentName" => 'my_contract.pdf',
            "FileData" => base64_encode($stamp),
            "Email" => $email,
            "Designation" => 'testing',
            "ContactNo" => $mobile,
            "IsSign" => 0,
            "SignningDate" => "",
            "SignStatus" => "",
            "Category" => 'Party',
            "PlaceOfSign" => "9",
            "ModeOfSign" => "2,3",
            "PagesOfSign" => "ALL",
            "SerialNo" => 2,
            "TypeOfSignatory" => "Initiator",
            "PageNos" => "",
            "NumberOfPages" => $page_no,
            "XBID" => $request_id

        );
        $total_data = [$data, $data1];
      
        $aray_json = json_encode($total_data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $aray_json,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
            ),
        ));
        $response = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);
       
        $response = json_decode($response);
       
        if (!empty($response->IsSuccess)) {
            $array = array(

                'user_id' => $user_id,
                'request_singing_status' => $response->IsSuccess,
                'reference_id_singing' => json_encode($response),
                'pre_request_id'=> $request_id,
                'request_sign'=>json_encode($total_data)
            );
            $this->CI->my_contract_model->update($array);
        }

        return true;
    }


    public function get_signatory($user_id)
    {
        if (!$user_id)
            return false;
        $users = $this->CI->my_contract_model->getByUserID($user_id);

        $data = array(
          "RequestID" =>$users->pre_request_id,
       );
        $url = "http://20.197.22.139:50501/api/Get_Signatory";

       
        $aray_json = json_encode($data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $aray_json,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
            ),
        ));
        $response_content = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response_content);

        if (!empty($response->Response[0]) && !empty($response->Response[0]->Signatories)) {
            $array = array(
                'user_id' => $user_id,
                'status_first_party' => $response->Response[0]->Signatories[0]->Status,
                'status_second_party' => $response->Response[0]->Signatories[1]->Status,
                'signatory_id' => json_encode($response),
            );
            $this->CI->my_contract_model->update_mycontract($array);
        }

        if (!empty($response->Response[0]->Base64FileData)) {
            $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';
            $fileTempPath = "temp/" . $file_name;
            $pdf_b64 = base64_decode($response->Response[0]->Base64FileData);
            $file = file_put_contents($fileTempPath, $pdf_b64);
            $upload_folder = "assets/pdf_agreement";
            $this->CI->load->library('s3');
            $file_info = $this->CI->s3->amazonS3Upload($file_name, $fileTempPath, $upload_folder);
            if ($file_info) {
                $array = array(
                    'user_id' => $user_id,
                    'status_first_party' => 'confirm',
                    'status_second_party' => 'confirm',
                    'signatory_id' => json_encode($response),
                    'signatory_content' => $file_info
                );

                $this->CI->my_contract_model->update_mycontract($array);
                $user_data = array(
                    "verified" => '3',
                    "e_verified" => '1',
                );
                $this->CI->load->library('user_lib');
                $this->CI->user_lib->update($user_id, $user_data);
            }
            unlink($fileTempPath);
        }
       

        

        if (!$response)
            return false;


        return true;
    }



    public function bulk_stamp_paper_mycontract()
    {

        $user = $this->CI->my_contract_model->get_mycontract();
     
         if (!$user)
            return false;

          foreach($user as $value){

        $url = "http://20.197.22.139:50501/api/GetStampPaper";
       $data = array(
            'reference_id' => $value->reference_id,
            'transaction_id' => $value->transaction_id,
        );
       

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",

            ),
        ));
        $response_content = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response_content);
 
        if (!$response)
            return false;
            if(!empty($response->Message) && $response->Message=='An error has occurred.'){
                if($user->stamp_error==0){
                   $array = array('stamp_error'=>1);
                   $this->CI->my_contract_model->update($array);
                }
                else if($user->stamp_error==1){
                   $array = array('stamp_error'=>2);
                   $this->CI->my_contract_model->update($array);
                }
                else if($user->stamp_error==2){
                   $array = array('stamp_error'=>3);
                   $this->CI->my_contract_model->update($array);
                }
               }

        if (!empty($response->content)) {
            $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';
            $fileTempPath = "assets/pdf_agreement/" . $file_name;
            $pdf_b64 = base64_decode($response->content);
            file_put_contents($fileTempPath, $pdf_b64);
            $array = array(

                'user_id' => $value->user_id,
                'status' => 1,
                'stamp_content' => $response->content,
                'transaction_id' => $response->transaction_id,
                'reference_id' => $response->reference_id,
                'stamp_paper_content' => json_encode($response),
                'stamp_status'=>1,
                'pdf_file'=>$file_name,
                
            );
            $this->CI->my_contract_model->update($array);
        }

       }
          return true;
    }

    public function bulk_request_singing_mycontract()
    {

        $user = $this->CI->my_contract_model->get_mycontract_list_sign();
        if (!$user)
            return false;
        foreach($user as $value){
        
        $user_id = $value->user_id;
        
        $user_detail = $this->CI->my_contract_model->getlist_sign($user_id);
   
        // if (!$user_detail)
        //     return false;

        $url = "http://20.197.22.139:50501/api/RequestSigning";

        if($user_detail->is_franchise=='yes' && $user_detail->is_rsc=='yes'){
            // $email='shantanu.bangal@xpressbees.com';
            // $mobile='9999999999';
            // $zonal='Shantanu Bangal';
            $email=$user_detail->rsc_email;
            $mobile=$user_detail->rsc_mobile;
            $zonal=$user_detail->rsc_name;
        }
        else if($user_detail->is_franchise=='no' && $user_detail->is_rsc=='no' && $user_detail->login_role == 1)
        {
            $email= 'chandan.agrawal@xpressbees.com';
            $mobile= '9999999999';
            $zonal= 'Chandan Agrawal';
        }
        else{
            $email=$user_detail->email;
            $mobile=$user_detail->mobile;
            $zonal=$user_detail->hub_zone_name;
        }

        // $pdf = base64_decode($user_detail->stamp_content);
        // $path =  base_url('/assets/pdf_agreement/' . $user_detail->agreement_url);
        // $file_name = file_get_contents($path);
        // $number = preg_match_all("/\/Page\W/", $file_name, $dummy);
        //  $page_no=intval($number);

        //  $url_pdf = base_url('/assets/company_agreement/' . $user_detail->agreement_url);
         $url_pdf = $user_detail->agreement_url;
         $pdf =file_get_contents($url_pdf);
         $number = preg_match_all("/\/Page\W/", $pdf, $dummy);
       
          $page_no=intval($number)+1;
         
         // $request_id = mt_rand(1111,9999);
          $request_id = $user_detail->user_id;
 
          $stamp = base64_decode($user_detail->stamp_content);

        $data = array(
            "Pre_Request_Party_Id" => $user_detail->user_id,
            "Pre_Request_ID" => $request_id,
           "SignatoryName" => $user_detail->fname . $user_detail->lname,
            "DocumentName" => "my_contract.pdf",
            "FileData" => base64_encode($stamp),
           "Email" => $user_detail->user_email,
            "Designation" => "testing",
            "ContactNo" => $user_detail->phone,
            "IsSign" => 0,
            "SignningDate" => "",
            "SignStatus" => "",
            "Category" => "Company",
            "PlaceOfSign" => "12",
            "ModeOfSign" => "2,3",
            "PagesOfSign" => "ALL",
            "SerialNo" => 1,
            "TypeOfSignatory" => "Signatory",
            "PageNos" => "",
            "NumberOfPages" => $page_no,
            "XBID"=> $request_id
        );

        $data1 = array(
            "Pre_Request_Party_Id" => $user_detail->id,
            "Pre_Request_ID" =>$request_id,
            "SignatoryName" => $zonal,
            "DocumentName" => 'my_contract.pdf',
            "FileData" => base64_encode($stamp),
            "Email" => $email,
            "Designation" => 'testing',
            "ContactNo" => $mobile,
            "IsSign" => 0,
            "SignningDate" => "",
            "SignStatus" => "",
            "Category" => 'Party',
            "PlaceOfSign" => "9",
            "ModeOfSign" => "2,3",
            "PagesOfSign" => "ALL",
            "SerialNo" => 2,
            "TypeOfSignatory" => "Initiator",
            "PageNos" => "",
            "NumberOfPages" => $page_no,
            "XBID"=> $request_id

        );
        
        $total_data = [$data, $data1];
       
        $aray_json = json_encode($total_data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $aray_json,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
            ),
        ));
        $response = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);
        if (!empty($response->IsSuccess)) {

            
            $array = array(
                'user_id' => $user_id,
                'request_singing_status' => $response->IsSuccess,
                'reference_id_singing' => json_encode($response),
                'pre_request_id'=> $request_id,
                'request_sign'=>json_encode($total_data)

            );
            $this->CI->my_contract_model->update($array);
        }

        return true;
    }

    }
    public function bulk_get_signatory()
    {
        $user = $this->CI->my_contract_model->get_mycontract_list_sign_signatory();
       
        if (!$user)
            return false;
            foreach($user as $value){
                $users = $this->CI->my_contract_model->getByUserID($value->user_id);
               
        if(!$users->pre_request_id)
        return false;
        $data = array(
            "RequestID" => $users->pre_request_id,
          
      );

        $url = "http://20.197.22.139:50501/api/Get_Signatory";

        
        $aray_json = json_encode($data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $aray_json,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
            ),
        ));
        $response_content = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response_content);

        if (!empty($response->Response[0]) && !empty($response->Response[0]->Signatories)) {
            $array = array(
                'user_id' => $value->user_id,
                'status_first_party' => $response->Response[0]->Signatories[0]->Status,
                'status_second_party' => $response->Response[0]->Signatories[1]->Status,
                'signatory_id' => json_encode($response),
            );
            $this->CI->my_contract_model->update_mycontract($array);
        }

        if (!empty($response->Response[0]->Base64FileData)) {
            $file_name = date('d-M-y') . '_' . time() . rand(1111, 9999) . '.pdf';
            $fileTempPath = "temp/" . $file_name;
            $pdf_b64 = base64_decode($response->Response[0]->Base64FileData);
            $file = file_put_contents($fileTempPath, $pdf_b64);
            $upload_folder = "assets/pdf_agreement";
            $this->CI->load->library('s3');
            $file_info = $this->CI->s3->amazonS3Upload($file_name, $fileTempPath, $upload_folder);
            if ($file_info) {
                $array = array(
                    'user_id' => $value->user_id,
                    'status_first_party' => 'confirm',
                    'status_second_party' => 'confirm',
                    'signatory_id' => json_encode($response),
                    'signatory_content' => $file_info
                );

                $this->CI->my_contract_model->update_mycontract($array);
                ////E KYC Verified
                $user_data = array(
                    "verified" => '3',
                    "e_verified" => '1',
                );
                $this->CI->load->library('user_lib');
                $this->CI->user_lib->update($value->user_id, $user_data);
                ////E KYC Verified
            }
            unlink($fileTempPath);
        }
       


        if (!$response)
            return false;

    }
        return true;
    }


    public function get_request_singing_mycontract_apply($user_id)
    {

        if (!$user_id)
            return false;
            $user_detail = $this->CI->my_contract_model->getlist_sign_apply($user_id);
     
        if (!$user_detail)
            return false;

            if($user_detail->is_franchise=='yes' && $user_detail->is_rsc=='yes'){
                // $email='shantanu.bangal@xpressbees.com';
                // $mobile='9999999999';
                // $zonal='Shantanu Bangal';
                $email=$user_detail->rsc_email;
                $mobile=$user_detail->rsc_mobile;
                $zonal=$user_detail->rsc_name;
            }
            else if($user_detail->is_franchise=='no' && $user_detail->is_rsc=='no' && $user_detail->login_role == 1)
            {
                $email= 'chandan.agrawal@xpressbees.com';
                $mobile= '9999999999';
                $zonal= 'Chandan Agrawal';
            }
            else{
                $email=$user_detail->email;
                $mobile=$user_detail->mobile;
                $zonal=$user_detail->hub_zone_name;
            }

        $url = "http://20.197.22.139:50501/api/RequestSigning";

        // $url_pdf = base_url('/assets/company_agreement/' . $user_detail->agreement_url);
        $url_pdf = $user_detail->agreement_url;
        $pdf =file_get_contents($url_pdf);
        $number = preg_match_all("/\/Page\W/", $pdf, $dummy);
      
         $page_no=intval($number)+1;
        
       //  $request_id = mt_rand(1111,9999);
         $request_id = $user_detail->user_id;

         $stamp = base64_decode($user_detail->stamp_content);

         $data = array(
            "Pre_Request_Party_Id" => $user_detail->user_id,
            "Pre_Request_ID" =>  $request_id,
           "SignatoryName" => $user_detail->fname . $user_detail->lname,
            "DocumentName" => "my_contract.pdf",
            "FileData" => base64_encode($stamp),
            "Email" => $user_detail->user_email,
             "Designation" => "testing",
            "ContactNo" => $user_detail->phone,
            "IsSign" => 0,
            "SignningDate" => "",
            "SignStatus" => "",
            "Category" => "Company",
            "PlaceOfSign" => "12",
            "ModeOfSign" => "2,3",
            "PagesOfSign" => "ALL",
            "SerialNo" => 1,
            "TypeOfSignatory" => "Signatory",
            "PageNos" => "",
            "NumberOfPages" => $page_no,
            "XBID"=> $request_id
        );

        $data1 = array(
            "Pre_Request_Party_Id" => $user_detail->id,
            "Pre_Request_ID" =>  $request_id,
            "SignatoryName" => $zonal,
            "DocumentName" => 'my_contract.pdf',
            "FileData" => base64_encode($stamp),
            "Email" => $email,
            "Designation" => 'testing',
            "ContactNo" => $mobile,
            "IsSign" => 0,
            "SignningDate" => "",
            "SignStatus" => "",
            "Category" => 'Party',
            "PlaceOfSign" => "9",
            "ModeOfSign" => "2,3",
            "PagesOfSign" => "ALL",
            "SerialNo" => 2,
            "TypeOfSignatory" => "Initiator",
            "PageNos" => "",
            "NumberOfPages" => $page_no,
            "XBID"=> $request_id

        );
        $total_data = [$data, $data1];
      
        $aray_json = json_encode($total_data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $aray_json,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
            ),
        ));
        $response = curl_exec($curl);

        $err = curl_error($curl);
        curl_close($curl);
       
        $response = json_decode($response);
       
        if (!empty($response->IsSuccess)) {
            $array = array(

                'user_id' => $user_id,
                'request_singing_status' => $response->IsSuccess,
                'reference_id_singing' => json_encode($response),
                'pre_request_id'=> $request_id,
                'request_sign'=>json_encode($total_data)
            );
            $this->CI->my_contract_model->update($array);
            
        }

        return true;
    }
  
}
