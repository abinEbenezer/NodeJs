<?php

defined('BASEPATH') or exit('No direct script access allowed');
class Quickkyc extends User_controller
{
	public $duplicate;
	public $digilocker_token;

	public function __construct()
	{
		parent::__construct();
		$this->load->library('quickkyc_lib');
		$this->load->library('instantkyc_lib');
		$this->load->library('Profile_lib');
		$this->load->library('bank_verification_lib');
		$this->load->library('user_lib');
		$this->api_endpoint = $this->config->item('payment_ms_endpoint');
		$this->digilocker_token = $this->config->item('digilocker_token');
	}	

	public function index()
	{
		$this->data['page_type']='kyc';
		$profile    = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);		
		$this->data['profile']    = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('quickkyc/franchise_kyc');
	}
	
	function generate_otp_post()
    {
		$userid = $this->user->account_id;
        $data = array();
		$kyctype 			= $this->input->post('cmptype');
		$documentno 		= $this->input->post('documentno');
		
			$this->load->library('form_validation');			
			$config = array(								
				array(
					'field' => 'documentno',
					'label' => 'Aadhar Card',
					'rules' => 'trim|required|numeric|exact_length[12]',
				)
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				 $response  = $this->instantkyc_lib->getDetail($documentno);
				if (!empty($response))
				{
					$data = array('client_id' => $response->client_id, 'message' => 'Otp sent, Please check your register mobile no...');
					echo json_encode($data);
				}
				else
				{
					$data = array('message' => "Unable to generate the OTP or Invalid document number");
					echo json_encode($data);
				}
			}
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);
			}
		
    }


    // new create 31-01-2022
	function verifyAadhar()
	{
		$userid = $this->user->account_id;
		$this->load->library('form_validation');		
		$documentno 	= $this->input->post('documentno');
		$otp 			= $this->input->post('otp');
		$client_id 		= $this->input->post('client_id');
		$config = array(
			array(
				'field' => 'documentno',
				'label' => 'Aadhar Card',
				'rules' => 'trim|required|numeric|exact_length[12]'
			),
			array(
				'field' => 'otp',
				'label' => 'OTP',
				'rules' => 'trim|required|numeric|exact_length[6]'
			),
		);
		$this->form_validation->set_rules($config);
		$response  = $this->instantkyc_lib->verifyOTP($client_id, $otp);
		if(!empty($response))
			{
				$data = array('client_id'   => $response->data->client_id,
				              'full_name'   => $response->data->full_name,				              						  
							  'dob'      	=> $response->data->dob,
							  'gender'   	=> $response->data->gender,
							  'city'        => $response->data->address->dist,
                              'state'   	=> $response->data->address->state,
                              'pincode' 	=> $response->data->zip,
							  'address' 	=> $response->data->address->house . ' ' . $response->data->address->po . ' ' . $response->data->address->street . ' ' . $response->data->address->landmark.' '.$response->data->address->vtc.' '.$response->data->address->subdist.' '.$response->data->address->dist.' '.$response->data->address->state.' '.$response->data->zip.' '.$response->data->address->country,
			            );
				echo json_encode($data);die;	                		
			}
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);die;
			}

	}
	// new create 31-01-2022
	
  
	
	public function upload_soledoc_img_adharcard()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['aadharcarddocumentimage']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['aadharcarddocumentimage']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['aadharcarddocumentimage']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['aadharcarddocumentimage']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }

	public function upload_soledoc_img_pancard()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['pancarddocumentimage']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document_panimage/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['pancarddocumentimage']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['pancarddocumentimage']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document_panimage";
                $fileTempName = $_FILES['pancarddocumentimage']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }

	public function upload_soledoc_img_pancardpp()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['pancarddocumentimage1']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document_panimage/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['pancarddocumentimage1']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['pancarddocumentimage1']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document_panimage";
                $fileTempName = $_FILES['pancarddocumentimage1']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }
	public function upload_soledoc_img_otherdpp()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['otherdocumentimage']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['otherdocumentimage']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['otherdocumentimage']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['otherdocumentimage']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }

	public function upload_image_llp()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['pancarddocumentimage_llp']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document_panimage/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['pancarddocumentimage_llp']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['pancarddocumentimage_llp']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document_panimage";
                $fileTempName = $_FILES['pancarddocumentimage_llp']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }
	public function upload_image_llp_other()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['otherdocumentimage_llp']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['otherdocumentimage_llp']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['otherdocumentimage_llp']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['otherdocumentimage_llp']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }

	public function upload_image_pp()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['pancarddocumentimage_pp']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document_panimage/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['pancarddocumentimage_pp']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['pancarddocumentimage_pp']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document_panimage";
                $fileTempName = $_FILES['pancarddocumentimage_pp']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }
	public function upload_image_pp_other()
    {
        $this->load->library('s3');
        $ext = pathinfo($_FILES['otherdocumentimage_pp']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/kyc_document/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['otherdocumentimage_pp']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['otherdocumentimage_pp']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/kyc_document";
                $fileTempName = $_FILES['otherdocumentimage_pp']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }
   
	function submitkyc()
	{
		$this->data['page_type']='kyc';
        $this->load->library('form_validation');	
		$companytype = $this->input->post('companytype');
		$res=[];
		if ($companytype == "Sole Proprietorship")
		{
			$userid = $this->user->account_id;			
			$config = array(
				array(
					'field' => 'companytype',
					'label' => 'Document Type',
					'rules' => 'trim|required'
				),
				
				array(
					'field' => 'aadhardocumentno',
					'label' => 'Document ID',
					'rules' => 'trim|required'
				),
				// array(
				// 	'field' => 'otp',
				// 	'label' => 'OTP',
				// 	'rules' => 'trim|required|numeric|exact_length[6]'
				// ),
				array(
					'field' => 'uploadedimage',
					'label' => 'Upload Adhar card Image',
					'rules' => 'required'
				),
				array(
					'field' => 'uploadpancardimage',
					'label' => 'Upload Pan Card Image',
					'rules' => 'required'
				),
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				$kycdata = array(
					'user_id' 			=> $userid,
					'companytype' 		=> $companytype,
					'kycdoc_id' 		=> $_POST['aadhardocumentno'],
					'document_type'		=> $_POST['doctype'],
					'kycdoc_name' 		=> $_POST['full_name'],
					'cmp_res_city'    	=> $_POST['city'],
					'cmp_res_state'   	=> $_POST['state'],
					'cmp_res_pincode' 	=> $_POST['pincode'],
					'cmp_res_address' 	=> $_POST['address'], 
					'seller_gender'     => $_POST['gender'],
					'seller_dob'        => $_POST['dob'],
					'cmppanno'          => $_POST['pancardno'],
					'documentimage' 	=> $_POST['uploadedimage'],
					'pancarddocumentimage' => $_POST['uploadpancardimage'],
					'seller_gender'     => $_POST['gender'],
					'seller_dob'        => $_POST['dob'],
					'pan_card_name'     => $_POST['full_name_pan'],
					'creation_date' 	=> time(),
					'modification_date' => time(),
					'is_kyc'			=> 1,
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if (!empty($cmprecord) && $cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Updated Successfully');
					// redirect(base_url('ecomquickkyc/CompanyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Update Successfully');
					$this->layout(false, 'json');
					return;
					
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					// $res=['response'=>'true','message'=>'KYC Details Updated Successfully'];
					// $this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					// redirect(base_url('ecomquickkyc/CompanyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Saved Successfully');
					$this->layout(false, 'json');
					return;				
				}
			}
			else
			{
				//$this->data['error'] = validation_errors();
				$this->data['json'] = array('error' => strip_tags(validation_errors()));
                $this->layout(false, 'json');
                return;
			}
		}
		else if ($companytype == "Partnership")
		{
			$userid = $this->user->account_id;			
			$config = array(
				array(
					'field' => 'partner_name',
					'label' => 'Partner Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'partner_relation',
					'label' => 'S/o or D/o',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'partner_age',
					'label' => 'Age',
					'rules' => 'trim|numeric|required'
				),
				array(
					'field' => 'partner_address',
					'label' => 'Partner Address',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'pancardno1',
					'label' => 'Company Pan No',
					'rules' => 'trim|required|alpha_numeric|exact_length[10]'
				),
				array(
					'field' => 'full_name_pan1',
					'label' => 'Company Pan Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'second_document_type',
					'label' => 'Document Type',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'kycdoc_id',
					'label' => 'Document ID',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'kycdoc_name',
					'label' => 'Document Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'uploadpancardimageother',
					'label' => 'Upload other Image',
					'rules' => 'required'
				),
				array(
					'field' => 'uploadpancardimagepp',
					'label' => 'Upload Pan Card Image',
					'rules' => 'required'
				),
				
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				$kycdata = array(
					'user_id' 				=> $userid,
					'companytype' 			=> $companytype,
					'document_type' 		=> $_POST['second_document_type'],
					'kycdoc_id' 			=> $_POST['kycdoc_id'],
					'kycdoc_name' 			=> $_POST['kycdoc_name'],
					'cmppanno' 				=> $_POST['pancardno1'],
					'cmppanname' 			=> $_POST['full_name_pan1'],
					'documentimage' 		=> $_POST['uploadpancardimageother'],
					'pancarddocumentimage' 	=> $_POST['uploadpancardimagepp'],
					'creation_date' 		=> time(),
					'modification_date' 	=> time(),
					'is_kyc'				=> 1,
					'partner_name' 	        => $_POST['partner_name'],
					'partner_relation' 	    => $_POST['partner_relation'],
					'partner_age' 	        => $_POST['partner_age'],
					'partner_address' 	    => $_POST['partner_address'],
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Update Successfully');
					// redirect(base_url('ecomquickkyc/companyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Update Successfully');
					$this->layout(false, 'json');
					return;
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					// redirect(base_url('ecomquickkyc/companyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Saved Successfully');
					$this->layout(false, 'json');
					return;
				}
			}
			else
			{
				$this->data['json'] = array('error' => strip_tags(validation_errors()));
                $this->layout(false, 'json');
                return;
			}
		}
		else if ($companytype == "Limited Liability Partnership")
		{
			$userid = $this->user->account_id;
			
			$config = array(
				
				array(
					'field' => 'llp_signatory_name',
					'label' => 'Authorised Signatory Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'llp_in',
					'label' => 'LLP-IN',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'pancardno_llp',
					'label' => 'Company Pan No',
					'rules' => 'trim|required|alpha_numeric|exact_length[10]'
				),
				array(
					'field' => 'full_name_pan_llp',
					'label' => 'Company Pan Name',
					'rules' => 'trim|required'
				),	
				array(
					'field' => 'uploadpancardimageotherllp',
					'label' => 'Upload other Image',
					'rules' => 'required'
				),
				array(
					'field' => 'uploadpancardimage_llp',
					'label' => 'Upload Pan Card Image',
					'rules' => 'required'
				),
				array(
					'field' => 'second_document_type',
					'label' => 'Document Type',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'kycdoc_id',
					'label' => 'Document ID',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'kycdoc_name',
					'label' => 'Document Name',
					'rules' => 'trim|required'
				),			
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				$kycdata = array(
					'user_id' 				=> $userid,
					'companytype' 			=> $companytype,
					'document_type' 		=> $_POST['second_document_type'],
					'kycdoc_id' 			=> $_POST['kycdoc_id'],
					'kycdoc_name' 			=> $_POST['kycdoc_name'],
					'cmppanno' 				=> $_POST['pancardno_llp'],
					'cmppanname' 			=> $_POST['full_name_pan_llp'],
					'documentimage' 		=> $_POST['uploadpancardimageotherllp'],
					'pancarddocumentimage' 	=> $_POST['uploadpancardimage_llp'],
					'creation_date' 		=> time(),
					'modification_date' 	=> time(),
					'is_kyc'				=> 1,
					'llp_signatory_name' 	=> $_POST['llp_signatory_name'],
					'llp_insignatory_name' 	=> $_POST['llp_in'],
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Update Successfully');
					// redirect(base_url('ecomquickkyc/companyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Update Successfully');
					$this->layout(false, 'json');
					return;
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					// redirect(base_url('ecomquickkyc/companyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Saved Successfully');
					$this->layout(false, 'json');
					return;
				}
			}
			else
			{
				$this->data['json'] = array('error' => strip_tags(validation_errors()));
                $this->layout(false, 'json');
                return;
			}
		}
		else
		{
			$userid = $this->user->account_id;			
			$config = array(
				array(
					'field' => 'signatory_name',
					'label' => 'Authorised Signatory Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'cin',
					'label' => 'CIN',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'pancardno_pp',
					'label' => 'Company Pan No',
					'rules' => 'trim|required|alpha_numeric|exact_length[10]'
				),
				array(
					'field' => 'full_name_pan_pp',
					'label' => 'Company Pan Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'uploadpancardimage_p',
					'label' => 'Upload other Image',
					'rules' => 'required'
				),
				array(
					'field' => 'uploadpancardimagep',
					'label' => 'Upload Pan Card Image',
					'rules' => 'required'
				),
				array(
					'field' => 'second_document_type',
					'label' => 'Document Type',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'kycdoc_id',
					'label' => 'Document ID',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'kycdoc_name',
					'label' => 'Document Name',
					'rules' => 'trim|required'
				),
				
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				$kycdata = array(
					'user_id' 				=> $userid,
					'companytype' 			=> $companytype,
					'document_type' 		=> $_POST['second_document_type'],
					'kycdoc_id' 			=> $_POST['kycdoc_id'],
					'kycdoc_name' 			=> $_POST['kycdoc_name'],
					'cmppanno' 				=> $_POST['pancardno_pp'],
					'cmppanname' 			=> $_POST['full_name_pan_pp'],
					'documentimage' 		=> $_POST['uploadpancardimage_p'],
					'pancarddocumentimage' 	=> $_POST['uploadpancardimagep'],
					'creation_date' 		=> time(),
					'modification_date' 	=> time(),
					'is_kyc'				=> 1,
					'signatory_name' 	    => $_POST['signatory_name'],
					'cin' 	                => $_POST['cin'],
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Update Successfully');
					// redirect(base_url('ecomquickkyc/companyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Update Successfully');
					$this->layout(false, 'json');
					return;
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					// $this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					// redirect(base_url('ecomquickkyc/companyInfo'));
					$this->data['json'] = array('success' => 'KYC Details Saved Successfully');
					$this->layout(false, 'json');
					return;
				}
			}
			else
			{
				$this->data['json'] = array('error' => strip_tags(validation_errors()));
                $this->layout(false, 'json');
                return;
			}
		}
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('quickkyc/kyc');
	}
   
	// 
	// function submitkyc()
	// {
	// 	$this->data['page_type']='kyc';
    //     $this->load->library('form_validation');	
	// 	$companytype = $this->input->post('companytype');
	// 	$res=[];
	// 	if ($companytype == "Sole Proprietorship")
	// 	{
	// 		if (!empty($_FILES['aadharcarddocumentimage']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['aadharcarddocumentimage']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document";
	// 				$fileTempName = $_FILES['aadharcarddocumentimage']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_aadharCard = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('aadharcarddocumentimage', 'Upload Aadhar Card Image', 'required');
	// 		}

	// 		if (!empty($_FILES['pancarddocumentimage']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['pancarddocumentimage']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document_panimage/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document_panimage";
	// 				$fileTempName = $_FILES['pancarddocumentimage']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_PanCard = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('pancarddocumentimage', 'Upload PAN Card Image', 'required');
	// 		}
		
	// 		$userid = $this->user->account_id;			
	// 		$config = array(
	// 			array(
	// 				'field' => 'companytype',
	// 				'label' => 'Document Type',
	// 				'rules' => 'trim|required'
	// 			),
				
	// 			array(
	// 				'field' => 'aadhardocumentno',
	// 				'label' => 'Document ID',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'otp',
	// 				'label' => 'OTP',
	// 				'rules' => 'trim|required|numeric|exact_length[6]'
	// 			),
	// 		);
	// 		$this->form_validation->set_rules($config);
	// 		if ($this->form_validation->run())
	// 		{
	// 			$kycdata = array(
	// 				'user_id' 			=> $userid,
	// 				'companytype' 		=> $companytype,
	// 				'kycdoc_id' 		=> $_POST['aadhardocumentno'],
	// 				'document_type'		=> $_POST['doctype'],
	// 				'kycdoc_name' 		=> $_POST['full_name'],
	// 				'cmp_res_city'    	=> $_POST['city'],
	// 				'cmp_res_state'   	=> $_POST['state'],
	// 				'cmp_res_pincode' 	=> $_POST['pincode'],
	// 				'cmp_res_address' 	=> $_POST['address'], 
	// 				'seller_gender'     => $_POST['gender'],
	// 				'seller_dob'        => $_POST['dob'],
	// 				'cmppanno'          => $_POST['pancardno'],
	// 				'documentimage' 	=> $file_aadharCard,
	// 				'pancarddocumentimage' => $file_PanCard,
	// 				'seller_gender'     => $_POST['gender'],
	// 				'seller_dob'        => $_POST['dob'],
	// 				'pan_card_name'     => $_POST['full_name_pan'],
	// 				'creation_date' 	=> time(),
	// 				'modification_date' => time(),
	// 				'is_kyc'			=> 1,
	// 			);
	// 			$cmprecord = $this->profile_lib->checkcmprecord($userid);
	// 			if (!empty($cmprecord) && $cmprecord->user_id != Null && $cmprecord->user_id != "")
	// 			{
	// 				$this->profile_lib->update_kycdetails($userid, $kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Updated Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
					
	// 			}
	// 			else
	// 			{
	// 				$this->profile_lib->insert_kycdetails($kycdata);
	// 				 $res=['response'=>'true','message'=>'KYC Details Updated Successfully'];
	// 				 $this->session->set_flashdata('success', 'KYC Details Saved Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));				
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->data['error'] = validation_errors();
	// 		}
	// 	}
	// 	else if ($companytype == "Partnership")
	// 	{
	// 		if (!empty($_FILES['pancarddocumentimage1']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['pancarddocumentimage1']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document_panimage/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document_panimage";
	// 				$fileTempName = $_FILES['pancarddocumentimage1']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_PanCard1= $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('pancarddocumentimage1', 'Upload PAN Card Image', 'required');
	// 		}
	// 		if (!empty($_FILES['otherdocumentimage']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['otherdocumentimage']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document";
	// 				$fileTempName = $_FILES['otherdocumentimage']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_info2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('otherdocumentimage', 'Company Document Image', 'required');
	// 		}

	// 		$userid = $this->user->account_id;			
	// 		$config = array(
	// 			array(
	// 				'field' => 'partner_name',
	// 				'label' => 'Partner Name',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'partner_relation',
	// 				'label' => 'S/o or D/o',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'partner_age',
	// 				'label' => 'Age',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'partner_address',
	// 				'label' => 'Partner Address',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'pancardno1',
	// 				'label' => 'Company Pan No',
	// 				'rules' => 'trim|required|alpha_numeric|exact_length[10]'
	// 			),
	// 			array(
	// 				'field' => 'full_name_pan1',
	// 				'label' => 'Company Pan Name',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'second_document_type',
	// 				'label' => 'Document Type',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'kycdoc_id',
	// 				'label' => 'Document ID',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'kycdoc_name',
	// 				'label' => 'Document Name',
	// 				'rules' => 'trim|required'
	// 			),
				
	// 		);
	// 		$this->form_validation->set_rules($config);
	// 		if ($this->form_validation->run())
	// 		{
	// 			$kycdata = array(
	// 				'user_id' 				=> $userid,
	// 				'companytype' 			=> $companytype,
	// 				'document_type' 		=> $_POST['second_document_type'],
	// 				'kycdoc_id' 			=> $_POST['kycdoc_id'],
	// 				'kycdoc_name' 			=> $_POST['kycdoc_name'],
	// 				'cmppanno' 				=> $_POST['pancardno1'],
	// 				'cmppanname' 			=> $_POST['full_name_pan1'],
	// 				'documentimage' 		=> $file_info2,
	// 				'pancarddocumentimage' 	=> $file_PanCard1,
	// 				'creation_date' 		=> time(),
	// 				'modification_date' 	=> time(),
	// 				'is_kyc'				=> 1,
	// 				'partner_name' 	        => $_POST['partner_name'],
	// 				'partner_relation' 	    => $_POST['partner_relation'],
	// 				'partner_age' 	        => $_POST['partner_age'],
	// 				'partner_address' 	    => $_POST['partner_address'],
	// 			);
	// 			$cmprecord = $this->profile_lib->checkcmprecord($userid);
	// 			if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
	// 			{
	// 				$this->profile_lib->update_kycdetails($userid, $kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Update Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
	// 			}
	// 			else
	// 			{
	// 				$this->profile_lib->insert_kycdetails($kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->data['error'] = validation_errors();
	// 		}
	// 	}
	// 	else if ($companytype == "Limited Liability Partnership")
	// 	{
	// 		$userid = $this->user->account_id;
	// 		if (!empty($_FILES['pancarddocumentimage_llp']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['pancarddocumentimage_llp']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document_panimage/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document_panimage";
	// 				$fileTempName = $_FILES['pancarddocumentimage_llp']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_PanCard_llp= $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('pancarddocumentimage_llp', 'Upload PAN Card Image', 'required');
	// 		}
	// 		if (!empty($_FILES['otherdocumentimage_llp']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['otherdocumentimage_llp']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document";
	// 				$fileTempName = $_FILES['otherdocumentimage_llp']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_info_llp = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('otherdocumentimage_llp', 'Company Document Image', 'required');
	// 		}
			
	// 		$config = array(
				
	// 			array(
	// 				'field' => 'llp_signatory_name',
	// 				'label' => 'Authorised Signatory Name',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'llp_in',
	// 				'label' => 'LLP-IN',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'pancardno_llp',
	// 				'label' => 'Company Pan No',
	// 				'rules' => 'trim|required|alpha_numeric|exact_length[10]'
	// 			),
	// 			array(
	// 				'field' => 'full_name_pan_llp',
	// 				'label' => 'Company Pan Name',
	// 				'rules' => 'trim|required'
	// 			),				
	// 		);
	// 		$this->form_validation->set_rules($config);
	// 		if ($this->form_validation->run())
	// 		{
	// 			$kycdata = array(
	// 				'user_id' 				=> $userid,
	// 				'companytype' 			=> $companytype,
	// 				'document_type' 		=> $_POST['second_document_type'],
	// 				'kycdoc_id' 			=> $_POST['kycdoc_id'],
	// 				'kycdoc_name' 			=> $_POST['kycdoc_name'],
	// 				'cmppanno' 				=> $_POST['pancardno_llp'],
	// 				'cmppanname' 			=> $_POST['full_name_pan_llp'],
	// 				'documentimage' 		=> $file_info_llp,
	// 				'pancarddocumentimage' 	=> $file_PanCard_llp,
	// 				'creation_date' 		=> time(),
	// 				'modification_date' 	=> time(),
	// 				'is_kyc'				=> 1,
	// 				'llp_signatory_name' 	=> $_POST['llp_signatory_name'],
	// 				'llp_insignatory_name' 	=> $_POST['llp_in'],
	// 			);
	// 			$cmprecord = $this->profile_lib->checkcmprecord($userid);
	// 			if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
	// 			{
	// 				$this->profile_lib->update_kycdetails($userid, $kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Update Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
	// 			}
	// 			else
	// 			{
	// 				$this->profile_lib->insert_kycdetails($kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->data['error'] = validation_errors();
	// 		}
	// 	}
	// 	else
	// 	{
	// 		$userid = $this->user->account_id;
	// 		if (!empty($_FILES['pancarddocumentimage_pp']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['pancarddocumentimage_pp']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document_panimage/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document_panimage";
	// 				$fileTempName = $_FILES['pancarddocumentimage_pp']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_PanCard_pp= $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('pancarddocumentimage_llp', 'Upload PAN Card Image', 'required');
	// 		}
	// 		if (!empty($_FILES['otherdocumentimage_pp']['name']))
	// 		{
	// 			$this->load->library('s3');
	// 			$ext_3 = pathinfo($_FILES['otherdocumentimage_pp']['name'], PATHINFO_EXTENSION);
	// 			$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
	// 			if (in_array($ext_3, $img_ext_chk_3))
	// 			{
	// 				$config['upload_path'] = 'assets/kyc_document/';
	// 				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
	// 				$config['encrypt_name'] = TRUE;
	// 				$config['file_name'] = time() . rand(1111, 9999);
	// 				$upload_folder = "assets/kyc_document";
	// 				$fileTempName = $_FILES['otherdocumentimage_pp']['tmp_name'];
	// 				$image_name = $config['file_name'].'.'.strtolower($ext_3);
	// 				$file_info_pp = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
	// 			}
	// 			else
	// 			{
	// 				$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->form_validation->set_rules('otherdocumentimage_pp', 'Company Document Image', 'required');
	// 		}
			
	// 		$config = array(
	// 			array(
	// 				'field' => 'signatory_name',
	// 				'label' => 'Authorised Signatory Name',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'cin',
	// 				'label' => 'CIN',
	// 				'rules' => 'trim|required'
	// 			),
	// 			array(
	// 				'field' => 'pancardno_pp',
	// 				'label' => 'Company Pan No',
	// 				'rules' => 'trim|required|alpha_numeric|exact_length[10]'
	// 			),
	// 			array(
	// 				'field' => 'full_name_pan_pp',
	// 				'label' => 'Company Pan Name',
	// 				'rules' => 'trim|required'
	// 			),
				
	// 		);
	// 		$this->form_validation->set_rules($config);
	// 		if ($this->form_validation->run())
	// 		{
	// 			$kycdata = array(
	// 				'user_id' 				=> $userid,
	// 				'companytype' 			=> $companytype,
	// 				'document_type' 		=> $_POST['second_document_type'],
	// 				'kycdoc_id' 			=> $_POST['kycdoc_id'],
	// 				'kycdoc_name' 			=> $_POST['kycdoc_name'],
	// 				'cmppanno' 				=> $_POST['pancardno_pp'],
	// 				'cmppanname' 			=> $_POST['full_name_pan_pp'],
	// 				'documentimage' 		=> $file_info_pp,
	// 				'pancarddocumentimage' 	=> $file_PanCard_pp,
	// 				'creation_date' 		=> time(),
	// 				'modification_date' 	=> time(),
	// 				'is_kyc'				=> 1,
	// 				'signatory_name' 	    => $_POST['signatory_name'],
	// 				'cin' 	                => $_POST['cin'],
	// 			);
	// 			$cmprecord = $this->profile_lib->checkcmprecord($userid);
	// 			if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
	// 			{
	// 				$this->profile_lib->update_kycdetails($userid, $kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Update Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
	// 			}
	// 			else
	// 			{
	// 				$this->profile_lib->insert_kycdetails($kycdata);
	// 				$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
	// 				redirect(base_url('Quickkyc/franchiseCompanyInfo'));
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$this->data['error'] = validation_errors();
	// 		}
	// 	}
	// 	$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
	// 	$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
	// 	$this->data['profile'] = $profile;
	// 	$this->data['kycdetails'] = $kycdetails;
	// 	$this->layout('quickkyc/franchise_kyc');
	// }
   


	// creste on 02-2-2022
	function generate_otp1_post()
    {
		$userid = $this->user->account_id;
        $data = array();
		$kyctype 			= $this->input->post('cmptype');
		$pancardno 		= $this->input->post('pancardno');
		
			$this->load->library('form_validation');			
			$config = array(								
				array(
					'field' => 'pancardno',
					'label' => 'Document id',
					'rules' => 'trim|required',
				)
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				 $response  = $this->instantkyc_lib->get_PanDetail($pancardno);
				 //pr($response);die;
				if (!empty($response))
				{
					$data = array('client_id' => $response->client_id, 'message' => 'Otp sent, Please check your register mobile no...');
					echo json_encode($data);
				}
				else
				{
					$data = array('message' => "Unable to generate the OTP or Invalid document number");
					echo json_encode($data);
				}
			}
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);
			}
		
    }
    
	// creste on 02-2-2022
	function verifyPanDetails()
	{
        $userid = $this->user->account_id;
		$this->load->library('form_validation');		
		$pancardno 	= $this->input->post('pancardno');			
			$config = array(								
				array(
					'field' => 'pancardno',
					'label' => 'PAN Card',
					'rules' => 'trim|required|exact_length[10]',
				)
			);	
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
		    $response   = $this->instantkyc_lib->get_PanDetail($pancardno);
		    if(!empty($response))
			{
				$data = array('client_id'   => $response->data->client_id,
				              'full_name'   => $response->data->full_name,	 
                              'pan_number'  => $response->data->pan_number,
                              'category' 	=> $response->data->category,
							  );
				echo json_encode($data);	                		
			}
		   }
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);				
			}
	}

	
    // create on 01-02-2022
	function generate_otpgst_post()
    {
		$userid = $this->user->account_id;
        $data = array();
		$gst_no 		= $this->input->post('gst_no');		
			$this->load->library('form_validation');			
			$config = array(
				array(
					'field' => 'gst_no',
					'label' => 'Gst Number',
					'rules' => 'trim|alpha_numeric|exact_length[15]',
				)
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run())
			{
				$response  = $this->instantkyc_lib->get_GSTDetail($gst_no);
				
				if (!empty($response))
				{
					$data = array('client_id' => $response->client_id, 'message' => 'Otp sent, Please check your register mobile no...');
					echo json_encode($data);
				}
				else
				{
					$data = array('message' => "Unable to generate the OTP or Invalid document number");
					echo json_encode($data);
				}
			}
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);
			}
		
    }

	public function verifyGst()
	{
		$userid = $this->user->account_id;
		$this->load->library('form_validation');	
		$otp 			= $this->input->post('otp');
		$client_id 		= $this->input->post('client_id');
		$config = array(
			array(
				'field' => 'otp',
				'label' => 'OTP',
				'rules' => 'trim|required|numeric|exact_length[4]'
			),
		);
		$this->form_validation->set_rules($config);
		$response  = $this->instantkyc_lib->verifygstOTP($client_id, $otp);
		//pr($response);die;
		if(!empty($response))
			{
				$data = array('gstin'                     => $response->data->details->gstin,
				              'pan_no'                    => $response->data->details->pan_number,
				              'legal_name'                => $response->data->details->business_name,							  
							  'aadhaar_validation'        => $response->data->details->aadhaar_validation,
							  'date_of_registration'   	  => $response->data->details->date_of_registration,
							  'constitution_of_business'  => $response->data->details->constitution_of_business,
							  'taxpayer_type'   	      => $response->data->details->taxpayer_type,
							  'gstin_status'   	          => $response->data->details->gstin_status,							  
							  'email'                     => $response->data->details->contact_details->principal->email,
							  'mobile'                    => $response->data->details->contact_details->principal->mobile,
							  'nature_of_business'        => $response->data->details->contact_details->principal->nature_of_business,
							  'address'                   => $response->data->details->contact_details->principal->address,
                              );
				echo json_encode($data);	                		
			}
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);
			}
	}

	public function upload_GST_image()
	{
        $this->load->library('s3');
        $ext = pathinfo($_FILES['gstimage']['name'], PATHINFO_EXTENSION);
        $img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
        if (in_array($ext, $img_ext_chk)) {
            $upload_config['upload_path'] = 'assets/seller_company_gstimages/';
            $upload_config['allowed_types'] = 'jpg|jpeg|png|JPG|PNG|JPEG|pdf';
            $dname1 = explode(".", $_FILES['gstimage']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['gstimage']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $file_info_soledoc_img = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $file_info_soledoc_img);                
            }
            else{
                $upload_config['file_name'] = time() . rand(1111, 9999);
                $upload_folder = "assets/seller_company_gstimages";
                $fileTempName = $_FILES['gstimage']['tmp_name'];
                $image_name = $upload_config['file_name'].'.'.strtolower($ext);
                $file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                $this->data['json'] = array('success' => $file_info3);
       
            }
        } else {
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;           
        }             
        //upload successfull        
         $this->layout(false, 'json');
        return;
    }

	public function franchiseCompanyInfo()
	{
		$this->data['page_type']='company_info';
		$userid = $this->user->account_id;
		$cmpdata=[];
		$file_info = '';
		$this->load->library('form_validation');
		$exitimg = $this->profile_lib->checkimg($userid);
		if (!empty($_FILES['gstimage']['name']))
		{
			$this->load->library('s3');
			$ext_3 = pathinfo($_FILES['gstimage']['name'], PATHINFO_EXTENSION);
			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
			if (in_array($ext_3, $img_ext_chk_3))
			{
				$config['upload_path'] = 'assets/seller_company_gstimages';
				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
				$config['encrypt_name'] = TRUE;
				$config['file_name'] = time() . rand(1111, 9999);
				$upload_folder = "assets/seller_company_gstimages";
				$fileTempName = $_FILES['gstimage']['tmp_name'];
				$image_name = $config['file_name'].'.'.strtolower($ext_3);
				$file_info = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
			}
		}
		elseif(!empty($exitimg))
		{
			$file_info = $exitimg->cmp_gstimg;
		}
		else
		{
			$file_info = '';
		}
		$config = array(
			array(
				'field' => 'cmp_pan',
				'label' => 'Pan Card No',
				'rules' => 'trim|required|alpha_numeric|exact_length[10]'
			),
			array(
				'field' => 'cmp_gstno',
				'label' => 'Business GST Number',
				'rules' => 'trim|alpha_numeric|exact_length[15]'
			),
			array(
				'field' => 'cmp_address',
				'label' => 'Company Address',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_city',
				'label' => 'City',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_state',
				'label' => 'State',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_pincode',
				'label' => 'Pincode',
				'rules' => 'trim|required|exact_length[6]'
			),
			array(
				'field' => 'cmp_res_pincode',
				'label' => 'Residential Pincode',
				'rules' => 'trim|exact_length[6]'
			),
			array(
				'field' => 'cmp_distr',
				'label' => 'District',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_res_contact',
				'label' => 'Residential Contact Number',
				'rules' => 'trim|numeric|exact_length[10]'
			),
			array(
				'field' => 'cmp_office_phone',
				'label' => 'Office Telephone No',
				'rules' => 'trim|numeric|exact_length[10]'
			),
			array(
				'field' => 'cmp_res_alt_contact',
				'label' => 'Residential Alternate Contact Number',
				'rules' => 'trim|numeric|exact_length[10]'
			),
			array(
				'field' => 'relation',
				'label' => 'S/o or D/o',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'age',
				'label' => 'Age',
				'rules' => 'trim|required'
			),			
		);
		$this->form_validation->set_rules($config);
		if ($this->form_validation->run())
		{
			$cname       = $this->input->post('company_name');
			$legal_names = $this->input->post('legal_name');
			$cmp_gstno   = $this->input->post('cmp_gstno');
			if($cmp_gstno != '')
			{
				if($cname == $legal_names){
					$new_company_name = $cname;					  
				}else{
					$new_company_name = $legal_names;
				}
			}else
			{
				$new_company_name = $cname;
			}
			
			$userdata = array(
				'company_name' => $new_company_name,
			);
			
			$cmpdata = array(
				'user_id' 			=> $userid,
				'cmp_email' 		=> $this->input->post('cmp_email'),
				'cmp_pan' 			=> $this->input->post('cmp_pan'),
				'cmp_gstno' 		=> $this->input->post('cmp_gstno'),
				'cmp_address' 		=> $this->input->post('cmp_address'),
				'cmp_city' 			=> $this->input->post('cmp_city'),
				'cmp_state' 		=> $this->input->post('cmp_state'),
				'cmp_pincode' 		=> $this->input->post('cmp_pincode'),
				'cmp_distr'			=> $this->input->post('cmp_distr'),
				'cmp_office_phone'	=> $this->input->post('cmp_office_phone'),
				'cmp_res_address' 	=> $this->input->post('cmp_res_address'),
				'cmp_res_city' 		=> $this->input->post('cmp_res_city'),
				'cmp_res_state' 	=> $this->input->post('cmp_res_state'),
				'cmp_res_pincode' 	=> $this->input->post('cmp_res_pincode'),
				'cmp_res_contact'	=> $this->input->post('cmp_res_contact'),
				'cmp_res_alt_contact'=>$this->input->post('cmp_res_alt_contact'),
				'is_company_info'	=> '1',
				'cmp_gstimg' 		=> $file_info,
				'creation_date' 	=> time(),
				'modification_date' => time(),
				'relation'       	=> $this->input->post('relation'),
				'age'               => $this->input->post('age'),
				'constitution_of_business' => $this->input->post('constitution_of_business'),
				'taxpayer_type'            => $this->input->post('taxpayer_type'),
				'gstin_status'       	   => $this->input->post('gstin_status'),
			);

			$warehosue_data = array(
				'user_id'     =>  $this->user->account_id,
				'name'		  =>  $this->input->post('company_name'),
				'contact_name'=>  $this->input->post('fname').' '.$this->input->post('lname'),
				'address_1'   =>  $this->input->post('cmp_address'),
				'city'		  =>  $this->input->post('cmp_city'),
				'state'		  =>  $this->input->post('cmp_state'),
				'zip'		  =>  $this->input->post('cmp_pincode'),
				'gst_number'  =>  $this->input->post('cmp_gstno'),
				'phone'		  =>  $this->input->post('cmp_office_phone'),
				'country' 	  => 'India',
				'is_default'  => '1',
			);
			
			$cmprecord = $this->profile_lib->checkcmprecord($userid);
			if (!empty($cmprecord))
			{
				if(!empty($cmprecord->user_id) && $cmprecord->is_company_info == '0')
				{
					$this->profile_lib->insert_warehousedetails($warehosue_data);
					$this->profile_lib->insert_usersdetails($userdata);
					$this->profile_lib->update_companydetails($userid, $cmpdata);
					$this->session->set_flashdata('success', 'Company Details and Warehouse Stored Successfully..');
					redirect(base_url('quickkyc/franchiseBankDetails'));
				}
				else
				{
					$this->profile_lib->update_warehousedetails($userid, $warehosue_data);
					$this->profile_lib->update_usersdetails($userid, $userdata);
					$this->profile_lib->update_companydetails($userid, $cmpdata);
					$this->session->set_flashdata('success', 'Company Details and Warehouse Updated Successfully');
					redirect(base_url('quickkyc/franchiseBankDetails'));
				}
			}
		}
		else
		{
			$this->data['error'] = validation_errors();
		}
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('quickkyc/franchise_company_info');
	}


	// create on 07-02-2022
	function create_account_post()
    {
	    $acc_no        = $this->input->post('acc_no');
		$ifsc          = $this->input->post('cmp_accifsc');	

        $this->load->library('form_validation');
        $config = array(           
            array(
                'field' => 'cmp_accifsc',
                'label' => 'IFSC Code',
                'rules' => 'trim|required|min_length[11]|max_length[11]'
            ),
            
        );

        $this->form_validation->set_rules($config);
        if (!$this->form_validation->run()) {
            $data=array(
                'status' => false,
                'message' => strip_tags(validation_errors())
            );
			echo json_encode($data);
        }
        if (empty($acc_no) || empty($ifsc)) {
            $data=array(
                'status' => false,
                'message' => "Invalid Account Number or IFSC code"
            );
			echo json_encode($data);
        }

        $user_id = $this->user->account_id;
		$compydetail = $this->profile_lib->getprofileByUserID($user_id);

        if (!empty($compydetail))
		{
            $company_details['user_id'] = $compydetail->user_id;
            $company_details['cmp_accno'] = $compydetail->cmp_accno;
			$company_details['email'] = $compydetail->email;
			$company_details['phone'] = $compydetail->phone;
        }

        if (!empty($compydetail->cmp_accno) == $acc_no) {
            $data=array(
                'status' => false,
                'message' => "Account number is already exist !!"
            );
			echo json_encode($data);
        }

		$response   = $this->instantkyc_lib->get_BankDetail($acc_no,$ifsc);
		
		    if(!empty($response))
			{
				$data = array(
				              'full_name'      => $response->data->full_name,
							  'account_exists' => $response->data->account_exists,	 
                              'bank_code'      => $response->data->ifsc_details->bank_code,
                              'bank_name'      => $response->data->ifsc_details->bank_name,
							  'branch'         => $response->data->ifsc_details->branch,
							  'district'       => $response->data->ifsc_details->district,
							  'state'          => $response->data->ifsc_details->state,
                              'city'           => $response->data->ifsc_details->city,
							  'address'        => $response->data->ifsc_details->address,
							  );
				
				echo json_encode($data);	                		
			}
			else
			{
				$data = array('message' => $this->form_validation->error_array());
				echo json_encode($data);
			}
		
    }


	public function franchiseBankDetails()
	{
		$this->data['page_type']='bank_details';
		$userid = $this->user->account_id;
		$this->load->library('form_validation');
		if (!empty($_FILES['cmp_chequeimg']['name']))
		{
			$this->load->library('s3');
			$ext_3 = pathinfo($_FILES['cmp_chequeimg']['name'], PATHINFO_EXTENSION);
			$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
			if (in_array($ext_3, $img_ext_chk_3))
			{
				$config['upload_path'] = 'assets/seller_company_Cheque/';
				$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
				$config['encrypt_name'] = TRUE;
				$config['file_name'] = time() . rand(1111, 9999);
				$upload_folder = "assets/seller_company_Cheque";
				$fileTempName = $_FILES['cmp_chequeimg']['tmp_name'];
				$image_name = $config['file_name'].'.'.strtolower($ext_3);
				$file_info_cmp_cheque = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				unlink($upload_folder . $image_name);
			}
			else
			{
				$this->data['error'] = validation_errors();
			}
		}
		else
		{
			$this->form_validation->set_rules('cmp_chequeimg', 'Cancelled Cheque Image', 'required');
		}
		$config = array(
			array(
				'field' => 'cmp_accntholder',
				'label' => 'Account holder Name',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_accno',
				'label' => 'Account Number',
				'rules' => 'trim|required|alpha_numeric'
			),
			array(
				'field' => 'cmp_accifsc',
				'label' => 'Bank IFSC Code',
				'rules' => 'trim|required|alpha_numeric|exact_length[11]'
			),
			array(
				'field' => 'cmp_bankname',
				'label' => 'Bank Name',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_bankbranch',
				'label' => 'Bank Branch',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_bank_add',
				'label' => 'Bank Address',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_bank_city',
				'label' => 'Bank City',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_bank_state',
				'label' => 'Bank State',
				'rules' => 'trim|required'
			),
			array(
				'field' => 'cmp_bankacctype',
				'label' => 'Account Type',
				'rules' => 'required'
			),
			array(
				'field' => 'cmp_bank_state',
				'label' => 'State',
				'rules' => 'required'
			),
			array(
				'field' => 'cmp_bank_city',
				'label' => 'City',
				'rules' => 'required'
			),
			array(
				'field' => 'cmp_bank_add',
				'label' => 'Bank Address',
				'rules' => 'required'
			),			
		);
		$this->form_validation->set_rules($config);
		if ($this->form_validation->run()) {
			$cmpaccountdata = array(
				'user_id' 			=> 	$userid,
				'cmp_accntholder' 	=>	$_POST['cmp_accntholder'],
				'cmp_accno' 		=> 	$_POST['cmp_accno'],
				'cmp_acctype' 		=> 	$_POST['cmp_bankacctype'],
				'cmp_bankname' 		=> 	$_POST['cmp_bankname'],
				'cmp_bankbranch' 	=> 	$_POST['cmp_bankbranch'],
				'cmp_bank_state'	=>	$_POST['cmp_bank_state'],
				'cmp_bank_city'		=>	$_POST['cmp_bank_city'],
				'cmp_bank_add'		=>	$_POST['cmp_bank_add'],
				'cmp_accifsc' 		=> 	$_POST['cmp_accifsc'],
				'cmp_chequeimg' 	=> 	$file_info_cmp_cheque,
				'creation_date' 	=> 	time(),
				'modification_date' => 	time(),
				'is_bank'			=> '1',
			);
			$cmprecord = $this->profile_lib->checkcmprecord($userid);
			if (!empty($cmprecord->user_id))
			{
				$this->profile_lib->update_cmpbankdetails($userid, $cmpaccountdata);
				$this->session->set_flashdata('success', 'Updated Bank Details Successfully');
				$res=['response'=>'true','message'=>'Bank Details Updated Successfully'];
				redirect(base_url('Quickkyc/franchise_security_deposit'));
			} else {
				$this->profile_lib->insert_cmpbankdetails($cmpaccountdata);
				$this->session->set_flashdata('success', 'Saved Bank Details Successfully');
				redirect(base_url('Quickkyc/franchise_security_deposit'));
			}
		}
		else
		{
			$this->data['error'] = validation_errors();
		}
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('quickkyc/bank');
	}

	public function franchiseAgreement()
	{
		$this->data['page_type']='agreement';
		$this->load->library('Mycontarct_lib');
		$mycontract=$this->mycontarct_lib->getby_userid($this->user->account_id);
		$this->data['mycontract']    = $mycontract;
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		
        if($profile->agreement_status == '0')
		{
		$this->checkDuplicateUsers($kycdetails); // for check duplicate users 
		}
		if($profile->is_kyc == 1 && $profile->is_company_info == 1 && $profile->is_bank == 1 )
		{
			$status = $this->input->post('status');
		
			if($status == 'acceptaggrement')
			{        
				$this->load->library('s3');

				$userid = $this->user->account_id;
				$loginrole = $this->user->login;
				$mpdf = new \Mpdf\Mpdf([
					'tempDir' => './temp',
					'mode' => 'utf-8',
				]);
				$profile = $this->profile_lib->getprofileByUserID($userid);
				if($profile->login_role != '1')
 				{$pdf_content = $this->load->view('profile/franchise_agreement_pdf', array('profile' => $profile), true);
				 }
 				else
 				{					
 					$pdf_content = $this->load->view('profile/fba_franchise_agreement_pdf', array('profile' => $profile), true);
  				}
				//$pdf_content = $this->load->view('profile/franchise_agreement_pdf', array('profile' => $profile), true);
				$mpdf->WriteHTML($pdf_content);
				$file_name = date('YmdHis') . 'Agreementdownload' . rand(10, 99) . '.pdf';


				$upload_folder = "assets/company_agreement";

				$directory = 'assets/company_agreement/';

				// $mpdf->Output('assets/company_agreement/' . $file_name, 'F');
				$mpdf->Output($directory . $file_name, 'F');


				$file_info = $this->s3->amazonS3Upload($file_name, $directory . $file_name, $upload_folder);
			
				// unlink($directory . $file_name);

				
				$accpt_data = array(
					"user_id" 				=> $userid,
					"agreement_status" => '1',
					// "agreement_url" => $file_name,
					"agreement_url" => $file_info,
				);

				
						
					
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					if($cmprecord->is_franchise == 'yes' || $cmprecord->login_role == '1')
					{
					//	$userid=='70272' || $userid=='70561' || $userid=='6046'
						
						if(!empty($userid)){
							
							$this->request_mycontract($userid,$accpt_data);
						
					//	redirect(base_url('quickkyc/franchiseAgreement'));
				
							// $this->profile_lib->acceptagreementupdate($userid, $accpt_data);
							// $this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
							// redirect(base_url('quickkyc/franchiseAgreement'));

						}
						// else{
						// 	$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
						// 	$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						// redirect(base_url('quickkyc/franchiseAgreement'));
						// }
					}
					else
					{
						$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('quickkyc/agreement'));
					}
				}
				else
				{
					if($cmprecord->is_franchise == 'yes' || $cmprecord->login_role == '1')
					{
						$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('quickkyc/franchiseAgreement'));
					}
					else
					{
						$this->profile_lib->insert_acceptagreement($accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('quickkyc/agreement'));
					}
				}
			}
			elseif($status == 'uploadaggrement')
			{
				$this->load->library('form_validation');
				$userid = $this->user->account_id;
				if (!empty($_FILES['agreementupload']['name']))
				{
					if($_FILES['agreementupload']['error'] > 0)
					{
					$this->session->set_flashdata('error', 'File too large.');
					redirect(base_url('quickkyc/franchiseAgreement'));
					}
					$this->load->library('s3');
					$ext_4 = pathinfo($_FILES['agreementupload']['name'], PATHINFO_EXTENSION);
					$img_ext_chk_4 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
					if (in_array($ext_4, $img_ext_chk_4))
					{
						$config['upload_path'] = 'assets/seller_upload_agreement/';
						$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
						$config['encrypt_name'] = TRUE;
						$config['file_name'] = time() . rand(1111, 9999);
						$upload_folder = "assets/seller_upload_agreement";
						$fileTempName = $_FILES['agreementupload']['tmp_name'];
						$image_name = $config['file_name'].'.'.strtolower($ext_4);
						$file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
					}
					else
					{
						//$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG|PNG|PDF)');
						$this->session->set_flashdata('error', 'Invalid File Type.(Allowed only JPG|PNG|PDF)');
						redirect(base_url('quickkyc/franchiseAgreement'));
					}
				}
				else
				{
					$this->form_validation->set_rules('agreementupload', 'Document Image', 'required');
				}

				$user_data = array(
					"id" => $userid,
					"verified" => '3',
					"e_verified" => '1',
				);

				$accpt_data = array(
					"user_id" => $userid,
					"seller_upload_agree" => $file_info3,
					"upload_aggreement_status" => '1',
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->user_lib->updateusersdata($userid, $user_data);
					$this->profile_lib->updateuploadagreement($userid, $accpt_data);
					$res=['response'=>true, 'message'=>'Agreement Uploaded Successfully'];
					$this->session->set_flashdata('success', 'Agreement Uploaded Successfully');
					redirect(base_url('dash'));
				}
				else
				{
					$this->user_lib->updateusersdata($userid, $user_data);
					$this->profile_lib->insert_agreementupload($accpt_data);
					$this->session->set_flashdata('success', 'Agreement Uploaded Successfully');
					redirect(base_url('dash'));
				}
			}
			else
			{
				
				$this->data['profile'] = $profile;
				$this->data['kycdetails'] = $kycdetails;
				$this->layout('quickkyc/franchise_agreement');
			}
		}
		else
		{
			if(empty($profile->is_kyc))
			{
				$this->session->set_flashdata('error', 'Please Complete Your KYC Details');
				redirect('quickkyc');
			}
			elseif(empty($profile->is_company_info))
			{
				$this->session->set_flashdata('error', 'Please Complete Your Company Details');
				redirect('quickkyc/franchiseCompanyInfo');
			}
			else
			{
				$this->session->set_flashdata('error', 'Please Complete Your Bank Details');
				redirect('quickkyc/franchiseBankDetails');
			}
		}
	}
	
	public function franchise_security_deposit()
	{
		$this->data['page_type']='Security_Deposit';
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
       // $this->checkDuplicateUsers($kycdetails);
		$this->data['profile'] = $profile;
		//pr($this->data['profile']);die;
		$this->data['kycdetails'] = $kycdetails;
		$this->data['revenue_neft_payment_logs']=[];
		$this->load->library('revenue_guarantee_lib');
        $this->data['online_payment_log']=$this->revenue_guarantee_lib->getOnlinePaymentLog($this->user->account_id);

		if(isset($profile->revenue_payment_mode) && strtolower($profile->revenue_payment_mode) == 'neft') {
            $this->load->library('revenue_guarantee_lib');
            $this->data['revenue_neft_payment_logs'] = $this->revenue_guarantee_lib->getRevenueNeftPaymentLogs($this->user->account_id);
        }
		$this->layout('quickkyc/franchise_revenue_guarantee_deposit');
	}
		
	public function checkDuplicateUsers($kycdetails)
	{ 
		
		$this->duplicate = array(); 
		$this->duplicate['user_id'] = $kycdetails[0]->user_id;
		$this->duplicate['fname'] = $kycdetails[0]->fname;
		$this->duplicate['company_name'] = $kycdetails[0]->company_name;
		$this->duplicate['is_franchise'] = $kycdetails[0]->is_franchise;
		$this->duplicate['is_rsc'] = $kycdetails[0]->is_rsc;
		$this->duplicate['login_role'] = $kycdetails[0]->login_role;
		$this->duplicate['cmp_email'] = $kycdetails[0]->cmp_email;
		$this->duplicate['cmp_pan'] = $kycdetails[0]->cmp_pan;
		$this->duplicate['cmp_accno'] = $kycdetails[0]->cmp_accno;
		$this->duplicate['cmp_gstno'] = $kycdetails[0]->cmp_gstno;
		$this->duplicate['cmp_phone'] = $kycdetails[0]->cmp_phone;
		$this->duplicate['cmp_adhar_number'] = $kycdetails[0]->kycdoc_id;
		$this->duplicate['created'] = $kycdetails[0]->created;
		if(empty($kycdetails[0]->cmp_email))
		{
			return false;
		}
	    $dup_count = $this->quickkyc_lib->validateDuplicateUsers($this->duplicate);
		$include_old_user_id=explode(",",$dup_count->old_user_id);
		$old_user_id = array_diff($include_old_user_id, array($kycdetails[0]->user_id));
		if(count($old_user_id) > 0){
			$this->duplicate['old_user_id'] = implode(",",$old_user_id);
			$this->quickkyc_lib->insertDuplicateRecord($this->duplicate);
			 $blocked_status = $this->quickkyc_lib->fetchDuplicatedata($this->duplicate['user_id']);
			 if($blocked_status == '1'){
				$this->session->set_flashdata('error', 'Duplicate User: Verify Aadhar, PAN, GST and Account details. Kindly contact the finance team for support.');
				redirect('quickkyc');
			}
			
		}
		
	}


	function franchise_upload_bank_docs()
	{
		$this->load->library('s3');
		if (!empty($_FILES['guarenteedocs']['name'])) {
			$userid = $this->user->account_id;

			$config = array();
			$config['upload_path'] = 'assets/seller_upload_guarentee_docs/';
			$config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
			$this->load->library('upload', $config);

			$count = 0;

			foreach ($_FILES['guarenteedocs']['name'] as $key => $image) {
				
				$ext = pathinfo($_FILES['guarenteedocs']['name'][$key], PATHINFO_EXTENSION);
				$config['file_name'] = $userid . '_' . time() . rand(1111, 9999);
				
				$_FILES['file']['name']		= $_FILES['guarenteedocs']['name'][$key]; 
                $_FILES['file']['type']     = $_FILES['guarenteedocs']['type'][$key]; 
                $_FILES['file']['tmp_name'] = $_FILES['guarenteedocs']['tmp_name'][$key]; 
                $_FILES['file']['error']	= $_FILES['guarenteedocs']['error'][$key]; 
                $_FILES['file']['size']     = $_FILES['guarenteedocs']['size'][$key];

				$this->upload->initialize($config);
				if ($this->upload->do_upload('file')) {
					$uploadData = $this->upload->data();
					$guarenteedocs = $uploadData['file_name'];
					
					$image_name = $config['file_name'].'.'.$ext;
					$fileTempPath = "assets/seller_upload_guarentee_docs/" . $image_name;
					 $file_info_cmp_cheque = $this->s3->amazonS3Upload($image_name, $fileTempPath, $config['upload_path']);

					unlink($config['upload_path'] . $image_name);

					$guarentee_docs_data = array(
						"user_id" => $userid,
						"file_name" => $file_info_cmp_cheque,
						"created" => time()
					);

					$this->profile_lib->insert_guarentee_docs($guarentee_docs_data);

					$count++;
				}
			}

			if($count) {
				$this->session->set_flashdata('success', $count . ' Files Successfully uploaded.');
				redirect(base_url('quickkyc/franchise_security_deposit'));
			} else {
				$this->session->set_flashdata('error', 'Invalid file format.');
				redirect(base_url('quickkyc/franchise_security_deposit'));
			}

    	}

    	$this->session->set_flashdata('error', 'Invalid input.');
        redirect(base_url('quickkyc/franchise_security_deposit'));
    }

	function revenue_create_payment()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[10]|numeric'
            ),
            array(
                'field' => 'limit_type',
                'label' => 'Type',
                'rules' => 'trim|required|in_list[1,2]'
            )
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
        	$amount = $this->input->post('amount');
            $limit_type = $this->input->post('limit_type');
			$this->load->library('revenue_guarantee_lib');
			$order_id = $this->revenue_guarantee_lib->OrderPaymentcreatePayu($this->user->account_id, $amount);
			// log order creation failure
			if (!$order_id) {
				$this->load->library('payment_lib');
				$log_res = $this->payment_lib->insertPayuLogs([
					'user_id' => $this->user->account_id,
					'function_name' => 'revenue_create_payment_OrderPaymentcreatePayu_failed',
					'response' => json_encode(['amount' => $amount])
				]);
				if (!$log_res) {
					$err = date('Y-m-d H:i:s') . " - insertPayuLogs failed for OrderPaymentcreatePayu. user: {$this->user->account_id}, amount: {$amount}\n";
					@file_put_contents(APPPATH . 'logs/revenue_create_payment_errors.log', $err, FILE_APPEND);
				}
				$this->data['json'] = array('error' => 'Payment initialization failed. Please try again.');
				$this->layout(false, 'json');
				return;
			}

			$payment_id = $this->revenue_guarantee_lib->createUserPaymentPayu($this->user->account_id, $amount, $limit_type, $order_id);
			if (!$payment_id) {
				$this->load->library('payment_lib');
				$log_res = $this->payment_lib->insertPayuLogs([
					'user_id' => $this->user->account_id,
					'function_name' => 'revenue_create_payment_createUserPaymentPayu_failed',
					'response' => json_encode(['amount' => $amount, 'order_id' => $order_id, 'limit_type' => $limit_type])
				]);
				if (!$log_res) {
					$err = date('Y-m-d H:i:s') . " - insertPayuLogs failed for createUserPaymentPayu. user: {$this->user->account_id}, amount: {$amount}, order_id: {$order_id}, limit_type: {$limit_type}\n";
					@file_put_contents(APPPATH . 'logs/revenue_create_payment_errors.log', $err, FILE_APPEND);
				}
				$this->data['json'] = array('error' => 'Could not create payment record.');
				$this->layout(false, 'json');
				return;
			}

			$this->data['json'] = array(
				'success' => array(
					'payment_id' => $payment_id,
					'amount' => $amount,
					'limit_type' => $limit_type,
					'order_id' => $order_id
				)
			);

        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }


	function captured($gateway = false)
    {
        if (!$gateway)
            return false;

        $gateway = strtolower($gateway);

        $headers = getallheaders();

        $data = file_get_contents('php://input');
    	$this->load->library('revenue_guarantee_lib');
        if (!$this->revenue_guarantee_lib->webhookCapturedPayment($gateway, $data, $headers))
            echo $this->revenue_guarantee_lib->get_error();
        else
            echo 'Complete';
    }


	function franchise_response($gateway = false)
	{
    	$this->load->library('revenue_guarantee_lib');
        if (!$this->revenue_guarantee_lib->paymentResponse($gateway)) {
            $this->session->set_flashdata('error', $this->revenue_guarantee_lib->get_error());
            redirect(base_url('quickkyc/franchise_security_deposit'));
        }

        $this->session->set_flashdata('success', 'Amount Deposited Successfully');
        redirect(base_url('quickkyc/franchise_security_deposit'));
    }
	public function franchise_revenue_neft_payment()
	{
		$this->data['page_type']='revenue_guarantee_deposit';
		$this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'amount',
                'label' => 'Amount',
                'rules' => 'trim|required|min_length[1]|max_length[8]|numeric'
            ),
            array(
                'field' => 'utr_number',
                'label' => 'UTR Number',
                'rules' => 'trim|required|min_length[1]|max_length[50]'
            ),
            array(
                'field' => 'limit_type',
                'label' => 'Type',
                'rules' => 'trim|required|in_list[1,2]'
            )
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run())
		{
            $amount = (int) $this->input->post('amount');
            if($amount > 0) {
	            $save = array(
	                'user_id' => $this->user->account_id,
	                'limit_type' => $this->input->post('limit_type'),
	                'amount' => $amount,
	                'utr_number' => $this->input->post('utr_number')
	            );

	        	$this->load->library('revenue_guarantee_lib');
	            $this->revenue_guarantee_lib->saveNeftPayment($save);

	            $update_user = array(
	            	'revenue_payment_mode' => 'neft'
	            );
	        	$this->load->library('user_lib');
	            $this->user_lib->update_user($this->user->account_id, $update_user);

	            $this->session->set_flashdata('success', 'Payment details received');
	            redirect(base_url('quickkyc/franchise_security_deposit'));
	        }
            
            $this->session->set_flashdata('error', 'Invalid amount');
	        redirect(base_url('quickkyc/franchise_security_deposit'));
        } else {
			$this->data['error'] = validation_errors();
        }

        $profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('quickkyc/franchise_revenue_guarntee_deposit');
    }
		function apply_signatory(){
			
			$id = $this->input->post('id');
			$this->load->library('Mycontarct_lib');
		     $new_data=	$this->mycontarct_lib->get_request_singing_mycontract_apply($id);
			
				if($new_data){
					$this->data['json'] = array('succes' => "ok");
					

				}
				
		}

	function request_mycontract($userid =false,$accpt_data=false){


		$this->load->library('Mycontarct_lib');
		$new_data=$this->mycontarct_lib->request_mycontract($userid,$accpt_data);

		if($new_data){
		$this->data['json'] = array('succes' => "ok");


		}


	}


	// digilocker API


	public function initialize_digilocker() {
    // DigiLocker API URL
    $url = 'https://kyc-api.surepass.app/api/v1/digilocker/initialize';

    // Headers
    $headers = [
        'Authorization: Bearer '.$this->digilocker_token,
        'Content-Type: application/json'
    ];

    // Payload
    $payload = [
        'data' => [
            'signup_flow'  => true,
			// 'redirect_url' => 'https://stage.ship.xpressbees.com/Quickkyc?open=aadhaar' 
            'redirect_url' => 'https://ship.xpressbees.com/quickkyc?open=aadhaar' // redirect back to your page 
        ]
    ];

    // Initialize cURL
    $ch = curl_init($url);

    if (!$ch) {
        echo json_encode(['success' => false, 'message' => 'Failed to initialize cURL']);
        return;
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING       => '',
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => $headers,
    ]);

    // Execute request
    $response = curl_exec($ch);
    $error    = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Handle errors
    if ($error) {
        echo json_encode(['success' => false, 'message' => $error]);
        return;
    }

		// Decode JSON response
		$decoded = json_decode($response, true);

		if (json_last_error() === JSON_ERROR_NONE) {
			if (!isset($decoded['success'])) {
				$decoded['success'] = ($httpCode >= 200 && $httpCode < 300);
			}
			echo json_encode($decoded);
		} else {
			echo json_encode(['success' => $httpCode >= 200 && $httpCode < 300, 'raw' => $response]);
		}
	}

	// GET /ecomquickkyc/download_aadhar/{client_id}
	public function download_aadhar($client_id = '')
	{
		if (empty($client_id)) {
			echo json_encode(['success' => false, 'message' => 'Missing client_id']);
			return;
		}

		$url = 'https://kyc-api.surepass.app/api/v1/digilocker/download-aadhaar/' . rawurlencode($client_id);

		$headers = [
			'Authorization: Bearer '.$this->digilocker_token,
			'Content-Type: application/json'
		];

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		$response = curl_exec($ch);
		$error    = curl_error($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($error) {
			echo json_encode(['success' => false, 'message' => $error]);
			return;
		}

		$decoded = json_decode($response, true);
		if (json_last_error() === JSON_ERROR_NONE) {
			// Normalize success similar to frontend expectation
			if (!isset($decoded['success'])) {
				$decoded['success'] = ($httpCode >= 200 && $httpCode < 300);
			}
			echo json_encode($decoded);
		} else {
			echo json_encode(['success' => $httpCode >= 200 && $httpCode < 300, 'raw' => $response]);
		}
	}
	
}
?>