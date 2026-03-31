<?php

defined('BASEPATH') or exit('No direct script access allowed');
class Profile extends User_controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('Profile_lib');
		$this->userHasAccess('settings');

	}
	
	public function franchiseKyc()
	{
		$this->data['page_type']='kyc';
        $this->load->library('form_validation');	
		$companytype = $this->input->post('companytype');
		$res=[];
		if ($companytype == "Sole Proprietorship")
		{
			$userid = $this->user->account_id;
			if (!empty($_FILES['solodocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['solodocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document";
					$fileTempName = $_FILES['solodocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info3 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('documentimage', 'Document Image', 'required');
			}
			$config = array(
				array(
					'field' => 'document_type',
					'label' => 'Document Type',
					'rules' => 'required'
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
					'user_id' 			=> $userid,
					'companytype' 		=> $companytype,
					'document_type' 	=> $_POST['document_type'],
					'kycdoc_id' 		=> $_POST['kycdoc_id'],
					'kycdoc_name' 		=> $_POST['kycdoc_name'],
					'documentimage' 	=> $file_info3,
					'creation_date' 	=> time(),
					'modification_date' => time(),
					'is_kyc'			=> 1,
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if (!empty($cmprecord) && $cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					$this->session->set_flashdata('success', 'KYC Details Updated Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					$res=['response'=>'true','message'=>'KYC Details Updated Successfully'];
					$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
			}
			else
			{
				$this->data['error'] = validation_errors();
			}
		}
		else if ($companytype == "Partnership")
		{
			$userid = $this->user->account_id;
			if (!empty($_FILES['pancarddocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['pancarddocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document_panimage/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document_panimage";
					$fileTempName = $_FILES['pancarddocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info1 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('pancarddocumentimage', 'Pan Card Image', 'required');
			}
			if (!empty($_FILES['otherdocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['otherdocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document";
					$fileTempName = $_FILES['otherdocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('companydocumentimage', 'Company Document Image', 'required');
			}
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
					'rules' => 'trim|required'
				),
				array(
					'field' => 'partner_address',
					'label' => 'Partner Address',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'cmppanno',
					'label' => 'Company Pan No',
					'rules' => 'trim|required|alpha_numeric|exact_length[10]'
				),
				array(
					'field' => 'cmppanname',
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
					'cmppanno' 				=> $_POST['cmppanno'],
					'cmppanname' 			=> $_POST['cmppanname'],
					'documentimage' 		=> $file_info2,
					'pancarddocumentimage' 	=> $file_info1,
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
					$this->session->set_flashdata('success', 'KYC Details Update Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
			}
			else
			{
				$this->data['error'] = validation_errors();
			}
		}
		else if ($companytype == "Limited Liability Partnership")
		{
			$userid = $this->user->account_id;
			if (!empty($_FILES['pancarddocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['pancarddocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document_panimage/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document_panimage";
					$fileTempName = $_FILES['pancarddocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info1 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('pancarddocumentimage', 'Pan Card Image', 'required');
			}
			if (!empty($_FILES['otherdocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['otherdocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document";
					$fileTempName = $_FILES['otherdocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('companydocumentimage', 'Company Document Image', 'required');
			}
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
					'field' => 'cmppanno',
					'label' => 'Company Pan No',
					'rules' => 'trim|required|alpha_numeric|exact_length[10]'
				),
				array(
					'field' => 'cmppanname',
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
					'cmppanno' 				=> $_POST['cmppanno'],
					'cmppanname' 			=> $_POST['cmppanname'],
					'documentimage' 		=> $file_info2,
					'pancarddocumentimage' 	=> $file_info1,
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
					$this->session->set_flashdata('success', 'KYC Details Update Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
			}
			else
			{
				$this->data['error'] = validation_errors();
			}
		}
		else
		{
			$userid = $this->user->account_id;
			if (!empty($_FILES['pancarddocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['pancarddocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document_panimage/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document_panimage";
					$fileTempName = $_FILES['pancarddocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info1 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('pancarddocumentimage', 'Pan Card Image', 'required');
			}
			if (!empty($_FILES['otherdocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext_3 = pathinfo($_FILES['otherdocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk_3 = array('jpg','JPG','jpeg','JPEG','PNG','png','pdf','PDF');
				if (in_array($ext_3, $img_ext_chk_3))
				{
					$config['upload_path'] = 'assets/kyc_document/';
					$config['allowed_types'] = 'jpg|JPG|jpeg|JPEG|PNG|png|pdf|PDF';
					$config['encrypt_name'] = TRUE;
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document";
					$fileTempName = $_FILES['otherdocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext_3);
					$file_info2 = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				}
				else
				{
					$this->data['json'] = array('error' => 'Invalid File Type.(Allowed only JPG)');
				}
			}
			else
			{
				$this->form_validation->set_rules('companydocumentimage', 'Company Document Image', 'required');
			}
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
					'field' => 'cmppanno',
					'label' => 'Company Pan No',
					'rules' => 'trim|required|alpha_numeric|exact_length[10]'
				),
				array(
					'field' => 'cmppanname',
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
					'cmppanno' 				=> $_POST['cmppanno'],
					'cmppanname' 			=> $_POST['cmppanname'],
					'documentimage' 		=> $file_info2,
					'pancarddocumentimage' 	=> $file_info1,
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
					$this->session->set_flashdata('success', 'KYC Details Update Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
				else
				{
					$this->profile_lib->insert_kycdetails($kycdata);
					$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					redirect(base_url('profile/franchiseCompanyInfo'));
				}
			}
			else
			{
				$this->data['error'] = validation_errors();
			}
		}
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('profile/franchise_kyc');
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
			$userdata = array(
				'company_name' => $this->input->post('company_name'),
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
			);
			$warehosue_data = array(
				'user_id' 	=>		$this->user->account_id,
				'name'		=> 		$this->input->post('company_name'),
				'contact_name'=> 	$this->input->post('fname').' '.$this->input->post('lname'),
				'address_1' =>		$this->input->post('cmp_address'),
				'city'		=>		$this->input->post('cmp_city'),
				'state'		=>		$this->input->post('cmp_state'),
				'zip'		=>		$this->input->post('cmp_pincode'),
				'gst_number'=>		$this->input->post('cmp_gstno'),
				'phone'		=>  	$this->input->post('cmp_office_phone'),
				'country' 	=> 		'India',
				'is_default'=> 		'1',
			);
			$cmprecord = $this->profile_lib->checkcmprecord($userid);
			$warehouserecord = $this->profile_lib->checkcmpwarehouse($userid);
			if(!empty($cmprecord->user_id) && $cmprecord->user_id == $userid)
			{
				//echo "Update agr company data hai tab..";die;
				$this->profile_lib->update_usersdetails($userid, $userdata);
				$this->profile_lib->update_companydetails($userid, $cmpdata);
			}
			else
			{
				//echo "first time insert agr company data hai but company info 1 nahi ho tab..";die;
				$this->profile_lib->insert_usersdetails($userdata);
				$this->profile_lib->insert_companydetails($cmpdata);
			}
			if(!empty($warehouserecord))
			{
				if(!empty($warehouserecord->user_id) && $warehouserecord->is_default == '1')
				{
					$this->profile_lib->update_warehousedetails($userid, $warehosue_data);
					$this->session->set_flashdata('success', 'Updated Company Details Successfully');
					redirect(base_url('profile/franchiseBankDetails'));
				}
			}
			else
			{
				$this->profile_lib->insert_warehousedetails($warehosue_data);
				$this->session->set_flashdata('success', 'Saved Company Details Successfully');
				redirect(base_url('profile/franchiseBankDetails'));
			}
		}
		else
		{
			$this->data['error'] = validation_errors();
		}
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		//pr($profile);die;
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('profile/franchise_company_info');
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
				redirect(base_url('profile/franchise_security_deposit'));
			} else {
				$this->profile_lib->insert_cmpbankdetails($cmpaccountdata);
				$this->session->set_flashdata('success', 'Saved Bank Details Successfully');
				redirect(base_url('profile/franchise_security_deposit'));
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
		$this->layout('profile/franchise_bank_details');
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
            $payment_id = $this->revenue_guarantee_lib->createUserPayment($this->user->account_id, $amount, $limit_type);
            $this->data['json'] = array(
                'success' => array(
                    'payment_id' => $payment_id,
                    'amount' => $amount,
                    'limit_type' => $limit_type,
                )
            );
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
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
	            redirect(base_url('profile/franchise_security_deposit'));
	        }
            
            $this->session->set_flashdata('error', 'Invalid amount');
	        redirect(base_url('profile/franchise_security_deposit'));
        } else {
			$this->data['error'] = validation_errors();
        }

        $profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('profile/franchise_revenue_guarntee_deposit');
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
            redirect(base_url('profile/franchise_security_deposit'));
        }

        $this->session->set_flashdata('success', 'Amount Deposited Successfully');
        redirect(base_url('profile/franchise_security_deposit'));
    }
	function franchise_upload_bank_docs()
	{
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
						"file_name" =>$file_info_cmp_cheque,
						"created" => time()
					);

					$this->profile_lib->insert_guarentee_docs($guarentee_docs_data);

					$count++;
				}
			}

			if($count) {
				$this->session->set_flashdata('success', $count . ' Files Successfully uploaded.');
				redirect(base_url('profile/franchise_security_deposit'));
			} else {
				$this->session->set_flashdata('error', 'Invalid file format.');
				redirect(base_url('profile/franchise_security_deposit'));
			}

    	}

    	$this->session->set_flashdata('error', 'Invalid input.');
        redirect(base_url('profile/franchise_security_deposit'));
    }
	
	public function franchiseAgreement()
	{	 
		$this->data['page_type']='agreement';
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		if($profile->is_kyc == 1 && $profile->is_company_info == 1 && $profile->is_bank == 1 )
		{
			$status = $this->input->post('status');
			if($status == 'acceptaggrement')
			{
				$this->load->library('s3');
				$userid = $this->user->account_id;
				$mpdf = new \Mpdf\Mpdf([
					'tempDir' => './temp',
					'mode' => 'utf-8',
				]);
				$profile = $this->profile_lib->getprofileByUserID($userid);
				if($profile->login_role != '1')
 				{
 					$pdf_content = $this->load->view('profile/franchise_agreement_pdf', array('profile' => $profile), true);
 				
 				}
 				else
 				{
 					$pdf_content = $this->load->view('profile/fba_agreement_pdf', array('profile' => $profile), true);
 				
 				}$mpdf->WriteHTML($pdf_content);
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
					"agreement_url" => $file_info,
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					if($cmprecord->is_franchise == 'yes')
					{
						$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('profile/franchiseAgreement'));
					}
					else
					{
						$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('profile/agreement'));
					}
				}
				else
				{
					if($cmprecord->is_franchise == 'yes')
					{
						$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('profile/franchiseAgreement'));
					}
					else
					{
						$this->profile_lib->insert_acceptagreement($accpt_data);
						$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
						redirect(base_url('profile/agreement'));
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
					redirect(base_url('profile/franchiseAgreement'));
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
						redirect(base_url('profile/franchiseAgreement'));
					}
				}
				else
				{
					$this->form_validation->set_rules('agreementupload', 'Document Image', 'required');
				}
				$accpt_data = array(
					"user_id" 				=> $userid,
					"seller_upload_agree" => $file_info3,
					"upload_aggreement_status" => '1',
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
				{
					$this->profile_lib->updateuploadagreement($userid, $accpt_data);
					$res=['response'=>true, 'message'=>'Agreement Uploaded Successfully'];
					$this->session->set_flashdata('success', 'Agreement Uploaded Successfully');
					redirect(base_url('profile/franchiseAgreement'));
				}
				else
				{
					$this->profile_lib->insert_agreementupload($accpt_data);
					$this->session->set_flashdata('success', 'Agreement Uploaded Successfully');
					redirect(base_url('profile/franchiseAgreement'));
				}
			}
			else
			{
				$this->data['profile'] = $profile;
				$this->data['kycdetails'] = $kycdetails;
				$this->layout('profile/franchise_agreement');
			}
		}
		else
		{
			if(empty($profile->is_kyc))
			{
				$this->session->set_flashdata('error', 'Please Complete Your KYC Details');
				redirect('profile/franchiseKyc');
			}
			elseif(empty($profile->is_company_info))
			{
				$this->session->set_flashdata('error', 'Please Complete Your Company Details');
				redirect('profile/franchiseCompanyInfo');
			}
			else
			{
				$this->session->set_flashdata('error', 'Please Complete Your Bank Details');
				redirect('profile/franchiseBankDetails');
			}
		}
	}
	
	public function franchise_security_deposit()
	{
		$this->data['page_type']='Security_Deposit';
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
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
		$this->layout('profile/franchise_revenue_guarantee_deposit');
	}
	
	public function index()
	{
		$userid = $this->user->account_id;
		$this->load->library('form_validation');
		if (!empty($_FILES['picture']['name']))
		{
			$this->load->library('s3');
			$ext = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
			$config['upload_path'] = 'assets/seller_company_logo/';
			$img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf','PDF');
            if (in_array($ext, $img_ext_chk)) {
			$config['allowed_types'] = 'jpg|jpeg|png|JPG|JPEG|PNG|pdf|PDF';
			$dname1 = explode(".", $_FILES['picture']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['picture']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $picture = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $picture);                
            }
            else{
			$config['file_name'] = time() . rand(1111, 9999);
			$upload_folder = "assets/seller_company_logo";
			$fileTempName = $_FILES['picture']['tmp_name'];
            $image_name = $config['file_name'].'.'.strtolower($ext);
            $picture = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
            $this->data['json'] = array('success' =>$picture);
			}
			} else {
				$picture = "";
			}
		} else {
			$picture = "";
		}
		if (!empty($_FILES['gstimage']['name']))
		{
			$this->load->library('s3');
			$ext = pathinfo($_FILES['gstimage']['name'], PATHINFO_EXTENSION);
			$img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf','PDF');
            if (in_array($ext, $img_ext_chk)) {
			$config['upload_path'] = 'assets/seller_company_gstimages/';
			$config['allowed_types'] = 'jpg|jpeg|png|pdf|PDF|JPG|JPEG|PNG|pdf|PDF';
			$dname1 = explode(".", $_FILES['gstimage']['name']);
            $endext1 = end($dname1);
            $size=$_FILES['gstimage']['size'];
            if($endext1 == "pdf" && $size>10485760)
            {
                $gstimage = array('File Size under 10 MB.');
                $this->data['json'] = array('message' => $gstimage);                
            }
            else{
			$config['file_name'] = time() . rand(1111, 9999);
			$upload_folder = "assets/seller_company_gstimages";
            $fileTempName = $_FILES['gstimage']['tmp_name'];
            $image_name = $config['file_name'].'.'.strtolower($ext);
            $gstimage = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
            $this->data['json'] = array('success' =>$gstimage);
			// $this->load->library('upload', $config);
			// $this->upload->initialize($config);
			// if ($this->upload->do_upload('gstimage')) {
			// 	$uploadData = $this->upload->data();
			// 	$gstimage = $uploadData['file_name'];
			} 
		}else {
				$gstimage = "";
			}
		} else {
			$gstimage = "";
		}
		$config = array(
			array(
				'field' => 'cmp_email',
				'label' => 'Email Address',
				'rules' => 'trim|required|valid_email'
			),
			array(
				'field' => 'cmp_phone',
				'label' => 'Contact Number',
				'rules' => 'trim|required|numeric|exact_length[10]'
			),
			array(
				'field' => 'cmp_pan',
				'label' => 'Business Pan Card No',
				'rules' => 'trim|required|alpha_numeric|exact_length[10]'
			),
			array(
				'field' => 'cmp_address',
				'label' => 'Office Address',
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
				'rules' => 'trim|required'
			)
		);
		$this->form_validation->set_rules($config);
		if ($this->form_validation->run())
		{
			$cmpdata = array(
				'user_id' 			=> $userid,
				'cmp_url' 			=> $this->input->post('cmp_url'),
				'cmp_email' 		=> $this->input->post('cmp_email'),
				'cmp_phone' 		=> $this->input->post('cmp_phone'),
				'cmp_pan' 			=> $this->input->post('cmp_pan'),
				'cmp_gstno' 		=> $this->input->post('cmp_gstno'),
				'cmp_address' 		=> $this->input->post('cmp_address'),
				'cmp_city' 			=> $this->input->post('cmp_city'),
				'cmp_state' 		=> $this->input->post('cmp_state'),
				'cmp_pincode' 		=> $this->input->post('cmp_pincode'),
				'cmp_logo' 			=> $picture,
				'cmp_gstimg' 		=> $gstimage,
				'creation_date' 	=> time(),
				'modification_date' => time(),
			);
			$cmprecord = $this->profile_lib->checkcmprecord($userid);
			if ($cmprecord->user_id != Null && $cmprecord->user_id != "") {
				$this->profile_lib->update_companydetails($userid, $cmpdata);
				$this->session->set_flashdata('success', 'Updated Company Details Successfully');
				redirect(base_url('profile'));
			} else {
				$this->profile_lib->insert_companydetails($cmpdata);
				$this->session->set_flashdata('success', 'Saved Company Details Successfully');
				redirect(base_url('profile'));
			}
		} else {
			$this->data['error'] = validation_errors();
		}

		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$this->data['profile'] = $profile;

		if($profile->is_franchise == 'yes') {
			redirect('profile/franchisekyc');
		}

		$this->layout('profile/index');
	}
	
	public function cmpaccountdetails()
	{
		$userid = $this->user->account_id;
		$this->load->library('form_validation');
		if (!empty($_FILES['chequeimage']['name'])) 
		{
			$this->load->library('s3');
			$ext = pathinfo($_FILES['chequeimage']['name'], PATHINFO_EXTENSION);
			$img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf','PDF');
			if (in_array($ext, $img_ext_chk)) 
			{
				$config['upload_path'] = 'assets/seller_company_Cheque/';
				$config['allowed_types'] = 'jpg|jpeg|png|JPG|JPEG|PNG|pdf|PDF';
				$dname1 = explode(".", $_FILES['chequeimage']['name']);
				$endext1 = end($dname1);
				$size=$_FILES['chequeimage']['size'];
				if($endext1 == "pdf" && $size>10485760)
				{
					$chequeimage = array('File Size under 10 MB.');
					$this->data['json'] = array('message' => $chequeimage);                
				}
                else{
				$config['file_name'] = time() . rand(1111, 9999);
				$upload_folder = "assets/seller_company_Cheque";
                $fileTempName = $_FILES['chequeimage']['tmp_name'];
                $image_name = $config['file_name'].'.'.strtolower($ext);
                $chequeimage = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
				unlink($upload_folder . $image_name);

				}
			} else {
					$chequeimage = "";
				}
		} else {
			$this->form_validation->set_rules('chequeimage', 'Cancelled Cheque Image', 'required');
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
				'rules' => 'trim|required|numeric'
			),
			array(
				'field' => 'cmp_accifsc',
				'label' => 'Bank IFSC Code',
				'rules' => 'trim|required'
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
				'field' => 'bankacctype',
				'label' => 'Account Type',
				'rules' => 'required'
			),
			
		);
		$this->form_validation->set_rules($config);
		if ($this->form_validation->run()) {
			$cmpaccountdata = array(
				'user_id' => $userid,
				'cmp_accntholder' => $this->input->post('cmp_accntholder'),
				'cmp_accno' => $this->input->post('cmp_accno'),
				'cmp_acctype' => $this->input->post('bankacctype'),
				'cmp_bankname' => $this->input->post('cmp_bankname'),
				'cmp_bankbranch' => $this->input->post('cmp_bankbranch'),
				'cmp_accifsc' => $this->input->post('cmp_accifsc'),
				'cmp_bank_city' => $this->input->post('cmp_bank_city'),
				'cmp_bank_state' => $this->input->post('cmp_bank_state'),
				'cmp_bank_add' => $this->input->post('cmp_bank_add'),
				'cmp_chequeimg' => $chequeimage,
				'creation_date' => time(),
				'modification_date' => time(),
			);
			$cmprecord = $this->profile_lib->checkcmprecord($userid);
			if (!empty($cmprecord->user_id))
			{
				$this->profile_lib->update_cmpbankdetails($userid, $cmpaccountdata);
				$this->session->set_flashdata('success', 'Updated Bank Details Successfully');
				redirect(base_url('profile'));
			} else {
				$this->profile_lib->insert_cmpbankdetails($cmpaccountdata);
				$this->session->set_flashdata('success', 'Saved Bank Details Successfully');
				redirect(base_url('profile'));
			}
		} else {
			$this->data['error'] = validation_errors();
		}

		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$bankdetails = $this->profile_lib->getbankdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['bankdetails'] = $bankdetails;
		$this->layout('profile/cmpaccount');
	}
	public function kycdetails()
	{
		$companytype = $this->input->post('companytype');
		if ($companytype == "Sole Proprietorship")
		{
			$userid = $this->user->account_id;
			$this->load->library('form_validation');
			if (!empty($_FILES['documentimage']['name'])) 
			{
				$this->load->library('s3');
				$ext = pathinfo($_FILES['documentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');				
				if (in_array($ext, $img_ext_chk))
				{
					$config['upload_path'] = 'assets/kyc_document/';
					$config['allowed_types'] = 'jpg|jpeg|png|JPG|JPEG|PNG';
					$dname1 = explode(".", $_FILES['documentimage']['name']);
					$endext1 = end($dname1);
					$size=$_FILES['documentimage']['size'];
					if($endext1 == "pdf" && $size>10485760)
					{
						$documentimage = array('File Size under 10 MB.');
						$this->data['json'] = array('message' => $documentimage);                
					}
					else{
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document";
					$fileTempName = $_FILES['documentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext);
					$documentimage = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);						
					} 
				}else {
						$documentimage = "";
					}
			}else {
				$this->form_validation->set_rules('documentimage', 'Document Image', 'required');
			}
			$config = array(
				array(
					'field' => 'document_type',
					'label' => 'Document Type',
					'rules' => 'required'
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
			if ($this->form_validation->run()) {
				$kycdata = array(
					'user_id' 			=> $userid,
					'companytype' 		=> $companytype,
					'document_type' 	=> $this->input->post('document_type'),
					'kycdoc_id' 		=> $this->input->post('kycdoc_id'),
					'kycdoc_name' 		=> $this->input->post('kycdoc_name'),
					'documentimage' 	=> $documentimage,
					'creation_date' 	=> time(),
					'modification_date' => time(),
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "") {
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					$this->session->set_flashdata('success', 'KYC Details Updated Successfully');
					redirect(base_url('profile'));
				} else {
					$this->profile_lib->insert_kycdetails($kycdata);
					$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					redirect(base_url('profile'));
				}
			} else {
				$this->data['error'] = validation_errors();
			}
		} else {
			$userid = $this->user->account_id;
			$this->load->library('form_validation');
			if (!empty($_FILES['pancarddocumentimage']['name']))
			{
				$this->load->library('s3');
				$ext = pathinfo($_FILES['pancarddocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');
				if (in_array($ext, $img_ext_chk))
				{
					$config['upload_path'] = 'assets/kyc_document_panimage/';
					$config['allowed_types'] = 'jpg|jpeg|png|JPG|JPEG|PNG|pdf|PDF';
					$dname1 = explode(".", $_FILES['pancarddocumentimage']['name']);
					$endext1 = end($dname1);
					$size=$_FILES['pancarddocumentimage']['size'];
					if($endext1 == "pdf" && $size>10485760)
					{
						$pancarddocumentimage = array('File Size under 10 MB.');
						$this->data['json'] = array('message' => $pancarddocumentimage);                
					}
					else{
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document_panimage";
					$fileTempName = $_FILES['pancarddocumentimage']['tmp_name'];
					$image_name = $config['file_name'].'.'.strtolower($ext);
					$pancarddocumentimage = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
					}
				} else {
						$pancarddocumentimage = "";
					}
			} else {
				$this->form_validation->set_rules('pancarddocumentimage', 'Pan Card Image', 'required');
			}
			if (!empty($_FILES['companydocumentimage']['name'])) 
			{
				$ext = pathinfo($_FILES['companydocumentimage']['name'], PATHINFO_EXTENSION);
				$img_ext_chk = array('jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG','pdf', 'PDF');				
				if (in_array($ext, $img_ext_chk)) 
				{
					$config['upload_path'] = 'assets/kyc_document/';
					$config['allowed_types'] = 'jpg|jpeg|png|JPG|JPEG|PNG|pdf|PDF';
					$dname1 = explode(".", $_FILES['companydocumentimage']['name']);
					$endext1 = end($dname1);
					$size=$_FILES['companydocumentimage']['size'];
					if($endext1 == "pdf" && $size>10485760)
					{
						$companydocumentimage = array('File Size under 10 MB.');
						$this->data['json']   = array('message' => $companydocumentimage);                
					}
					else{
					$config['file_name'] = time() . rand(1111, 9999);
					$upload_folder = "assets/kyc_document";
					$fileTempName  = $_FILES['companydocumentimage']['tmp_name'];
					$image_name    = $config['file_name'].'.'.strtolower($ext);
					$companydocumentimage = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
					}
				}else {
						$companydocumentimage = "";
					} 
			} else {
				$this->form_validation->set_rules('companydocumentimage', 'Company Document Image', 'required');
			}
			$config = array(
				array(
					'field' => 'cmppanno',
					'label' => 'Company Pan No',
					'rules' => 'required'
				),
				array(
					'field' => 'cmppanname',
					'label' => 'Company Pan Name',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'company_document_type',
					'label' => 'Document Type',
					'rules' => 'required'
				),
				array(
					'field' => 'company_kycdoc_id',
					'label' => 'Document ID',
					'rules' => 'trim|required'
				),
				array(
					'field' => 'company_kycdoc_name',
					'label' => 'Document Name',
					'rules' => 'trim|required'
				),
			);
			$this->form_validation->set_rules($config);
			if ($this->form_validation->run()) {
				$kycdata = array(
					'user_id' 				=> $userid,
					'companytype' 			=> $companytype,
					'document_type' 		=> $this->input->post('company_document_type'),
					'kycdoc_id' 			=> $this->input->post('company_kycdoc_id'),
					'kycdoc_name' 			=> $this->input->post('company_kycdoc_name'),
					'cmppanno' 				=> $this->input->post('cmppanno'),
					'cmppanname' 			=> $this->input->post('cmppanname'),
					'documentimage' 		=> $companydocumentimage,
					'pancarddocumentimage' 	=> $pancarddocumentimage,
					'creation_date' 		=> time(),
					'modification_date' 	=> time(),
				);
				$cmprecord = $this->profile_lib->checkcmprecord($userid);
				if ($cmprecord->user_id != Null && $cmprecord->user_id != "") {
					$this->profile_lib->update_kycdetails($userid, $kycdata);
					$this->session->set_flashdata('success', 'KYC Details Updated Successfully');
					redirect(base_url('profile'));
				} else {
					$this->profile_lib->insert_kycdetails($kycdata);
					$this->session->set_flashdata('success', 'KYC Details Saved Successfully');
					redirect(base_url('profile'));
				}
			} else {
				$this->data['error'] = validation_errors();
			}
		}
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$kycdetails = $this->profile_lib->getkycdetailsByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->data['kycdetails'] = $kycdetails;
		$this->layout('profile/kycdetails');
	}

	public function agreement()
	{
		$userid = $this->user->account_id;
		$profile = $this->profile_lib->getprofileByUserID($this->user->account_id);
		$this->data['profile'] = $profile;
		$this->layout('profile/agreement_layout');
	}
	
	public function agreementsubmit()
	{
		$this->load->library('s3');
		$userid = $this->user->account_id;
		$mpdf = new \Mpdf\Mpdf([
			'tempDir' => './temp',
			'mode' => 'utf-8',
		]);
		$profile = $this->profile_lib->getprofileByUserID($userid);
		$pdf_content = $this->load->view('profile/agreement_pdf', array('profile' => $profile), true);
		$mpdf->WriteHTML($pdf_content);
		$file_name = date('YmdHis') . 'Agreementdownload' . rand(10, 99) . '.pdf';
		// $mpdf->Output('assets/company_agreement/' . $file_name, 'F');

		$upload_folder = "assets/company_agreement";

		$directory = 'assets/company_agreement/';
		$mpdf->Output($directory . $file_name, 'F');

		$file_info = $this->s3->amazonS3Upload($file_name, $directory . $file_name, $upload_folder);
	
		// unlink($directory . $file_name);
	
	
		$accpt_data = array(
			"user_id" 				=> $userid,
			"agreement_status" => '1',
			"agreement_url" => $file_info,
		);
		$cmprecord = $this->profile_lib->checkcmprecord($userid);
		if ($cmprecord->user_id != Null && $cmprecord->user_id != "")
		{
			if($cmprecord->is_franchise == 'yes')
			{
				$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
				$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
				redirect(base_url('profile/franchiseAgreement'));
			}
			else
			{
				$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
				$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
				redirect(base_url('profile/agreement'));
			}
		}
		else
		{
			if($cmprecord->is_franchise == 'yes')
			{
				$this->profile_lib->acceptagreementupdate($userid, $accpt_data);
				$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
				redirect(base_url('profile/franchiseAgreement'));
			}
			else
			{
				$this->profile_lib->insert_acceptagreement($accpt_data);
				$this->session->set_flashdata('success', 'Agreement File Accepted Successfully Please Download Your Agreement');
				redirect(base_url('profile/agreement'));
			}
		}
	}

	public function uploadagreement()
	{
		$userid = $this->user->account_id;
		if (!empty($_FILES['uploadagreement']['name'])) {
			$config['upload_path'] = 'assets/seller_upload_agreement/';
			$config['allowed_types'] = 'jpg|jpeg|png|pdf';
			$config['file_name'] = time() . rand(1111, 9999);
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('uploadagreement')) {
				$uploadData = $this->upload->data();
				$uploadagreement = $uploadData['file_name'];
			} else {
				$uploadagreement = "";
			}
		} else {
			$this->form_validation->set_rules('uploadagreement', 'Upload Agreement', 'required');
		}
		$accpt_data = array(
			"user_id" 				=> $userid,
			"seller_upload_agree" => $uploadagreement,
		);
		$cmprecord = $this->profile_lib->checkcmprecord($userid);
		if ($cmprecord->user_id != Null && $cmprecord->user_id != "") {
			$this->profile_lib->updateuploadagreement($userid, $accpt_data);
			redirect(base_url('profile'));
		} else {
			$this->profile_lib->insert_agreementupload($accpt_data);
			redirect(base_url('profile'));
		}
	}

	public function getbankdetails(){
        $cmp_accifsc = $this->input->post('cmp_accifsc');
        $cmp_accifsc = $this->profile_lib->get_bankdetails($cmp_accifsc);
        if(!empty($cmp_accifsc))
        {
            $arr['bank_name']= $cmp_accifsc['0']->bank_name;
            $arr['ifsc']= $cmp_accifsc['0']->bank_ifsc;
            $arr['branch']= $cmp_accifsc['0']->bank_branch;
			$arr['address']= $cmp_accifsc['0']->bank_address;
			$arr['city']= $cmp_accifsc['0']->bank_city;
			$arr['district']= $cmp_accifsc['0']->bank_district;
			$arr['state']= $cmp_accifsc['0']->bank_state;
			echo json_encode($arr);
        }
    }

	public function getcitystate()
	{
        $pincode = $this->input->post('pincode');
        $this->load->library('pincode_lib');
        $pin_code = $this->pincode_lib->get_citystate($pincode);
        if(!empty($pin_code))
        {
            $arr['district']= $pin_code['0']->city;
            $arr['state']= $pin_code['0']->state_code;
            echo json_encode($arr);
        }
    }
	
    public function getofficecitystate()
	{
        $officepincode = $this->input->post('officepincode');
        $this->load->library('pincode_lib');
        $pin_code = $this->pincode_lib->get_citystate($officepincode);
        if(!empty($pin_code))
        {
            $arr['district']= $pin_code['0']->city;
            $arr['state']= $pin_code['0']->state_code;
            echo json_encode($arr);
        }
    }
}
