<?php
$data['profile']=$profile;
$data['url']=$url=(isset($profile->agreement_status) && $profile->agreement_status==1 && $page_type=='agreement')?'agreement_upload':$page_type;
?>
	<style>
        .form-group.col-md-6.required .control-label:after
        {
            content:"*";
            color:red;
            font-weight: bold;
        }
        .form-group.col-md-12.required .control-label:after
        {
            content:"*";
            color:red;
            font-weight: bold;
        }
        .form-group.required .control-label:after {
            content: "*";
            color: red;
            font-weight: bold;
        }
        .form-group{margin-bottom: 30px;}
        .form-group label {font-weight: 500;}
        .tab-content .card-body{border: 2px solid #ecf1f8; margin-top: 30px;} 
        .card.boxes{ padding: 20px; border: 2px solid #f2f2f2;}
        .stepwizard-step p {margin-top: 10px; margin-bottom: 0;}
        .stepwizard-row {
            display: flex; width: 100%;
        }
        .stepwizard { 
            width: 90%; margin: auto;
            position: relative;
        }
        .stepwizard-step button[disabled] {
            opacity: 1 !important;
            filter: alpha(opacity=100) !important;
        }
        .stepwizard-row:before1 {
            top: 20px;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #ccc; 
        }
        .stepwizard-step {
            flex-grow: 1;
            text-align: center;
            position: relative;
        }
        .stepwizard-step:after{top: 20px;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #ccc; }
            .stepwizard-step:last-child:after{left: -50%;}
            .stepwizard-step .btn.btn-light{position: relative; z-index: 9; font-size: 16px;}
        .btn-circle {
            width: 40px;
            height: 40px;
            text-align: center;
            padding:  0;
            font-size: 12px;
            line-height: 40px;
            border-radius: 50%;
        }
        .stepwizard-step .btn.btn-light.btn-primary{color: #fff; border-color: #4c66fb; background-color: #4c66fb;}
        .stepwizard-step .btn[disabled]{pointer-events: none; cursor: not-allowed;}
        .has-error .control-label{color: #a94442;}
        .has-error .form-control{border-color: #a94442;}

        /*#Company_Info, #Bank_Details, #Agreement, #Payment
        {
            display:none;
        }*/
        
    </style>
    <div class="row">
        <div class="container m-t-20">
            <?php if (!empty($this->session->flashdata('error'))) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php } ?>
        </div>
		<div class="col-lg-12 m-b-30">
        <div class="card m-b-30">                
            <div class="card-header">
                <div class="card-title">Profile and Company Details</div>
            </div>
            <div class="stepwizard">
                <div class="stepwizard-row setup-panel">
                    <div class="stepwizard-step">
                    <a href="<?=base_url('profile/franchiseKyc'); ?>" type="button" class="btn btn-circle btn-light <?=$page_type=='kyc'?'btn-primary':'' ?>">1</a>
                    <p>KYC</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('profile/franchiseCompanyInfo'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='company_info'?'btn-primary':'' ?>" >2</a>
                    <p>Company Info</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('profile/franchiseBankDetails'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='bank_details'?'btn-primary':'' ?>" >3</a>
                    <p>Bank Details</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('profile/franchise_security_deposit'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='Security_Deposit'?'btn-primary':'' ?>">4</a>
                    <p>Security Deposit</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('profile/franchiseAgreement'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='agreement' || $page_type=='agreement_upload'?'btn-primary':'' ?>">5</a>
                    <p>Agreement</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="myTabContent2">
                    <form method="post" autocomplete="off" action="<?= current_url(); ?>" id="franchise_profile" enctype="multipart/form-data">
                        <div class="card-body setup-content" id="KYC">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                        <?php
                                            $companytype = set_value('companytype', !empty($profile->companytype) ? $profile->companytype : '');
                                        ?>
                                        <label>Select Type of KYC</label>
                                        <select class="form-control" name="companytype" id="companytype">
                                        <option value="">Select Type</option>
                                        <option value="Sole Proprietorship"<?php echo set_select('companytype','Sole Proprietorship', (!empty($profile->companytype) && $profile->companytype == "Sole Proprietorship" ? TRUE : FALSE )); ?>>Sole Proprietorship</option>
                                        <option value="Partnership"<?php echo set_select('companytype','Partnership', (!empty($profile->companytype) && $profile->companytype == "Partnership" ? TRUE : FALSE )); ?>>Partnership</option>
                                        <option value="Limited Liability Partnership"<?php echo set_select('companytype','Limited Liability Partnership', (!empty($profile->companytype) && $profile->companytype == "Limited Liability Partnership" ? TRUE : FALSE )); ?>>Limited Liability Partnership</option>
                                        <option value="Public Limited Company"<?php echo set_select('companytype','Public Limited Company', (!empty($profile->companytype) && $profile->companytype == "Public Limited Company" ? TRUE : FALSE )); ?>>Public Limited Company</option>
                                        <option value="Private Limited Company"<?php echo set_select('companytype','Private Limited Company', (!empty($profile->companytype) && $profile->companytype == "Private Limited Company" ? TRUE : FALSE )); ?>>Private Limited Company</option>
                                        </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="soleproprietorship" <?= $companytype=='Sole Proprietorship'?'': 'style="display:none;"';?>>
                                <div class="col-md-6">
                                    <div class="form-row">
                                        <div class="form-group col-md-12 required">
                                            <label class="control-label">Document Type</label>
                                            <select class="form-control" name="document_type">
                                            <option value="">Select Document Type</option>
                                            <option value="Aadhar Card" <?php echo set_select('document_type','Aadhar Card', (!empty($profile->document_type) && $profile->document_type == "Aadhar Card" ? TRUE : FALSE )); ?>>Aadhar Card</option>
                                            <option value="Bank Account Statment" <?php echo set_select('document_type','Bank Account Statment', (!empty($profile->document_type) && $profile->document_type == "Bank Account Statment" ? TRUE : FALSE )); ?>>Bank Account Statment</option>
                                            <option value="Driving License" <?php echo set_select('document_type','Driving License', (!empty($profile->document_type) && $profile->document_type == "Driving License" ? TRUE : FALSE )); ?>>Driving License</option>
                                            <option value="Valid Passport" <?php echo set_select('document_type','Valid Passport', (!empty($profile->document_type) && $profile->document_type == "Valid Passport" ? TRUE : FALSE )); ?>>Valid Passport</option>
                                            <option value="Voter Id Card" <?php echo set_select('document_type','Voter Id Card', (!empty($profile->document_type) && $profile->document_type == "Voter Id Card" ? TRUE : FALSE )); ?>>Voter Id Card</option>
                                            <option value="Pan Card" <?php echo set_select('document_type','Pan Card', (!empty($profile->document_type) && $profile->document_type == "Pan Card" ? TRUE : FALSE )); ?>>Pan Card</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6 required">
                                        <label class="control-label">Document ID</label>
                                        <input type="text" autocomplete="nope" name="kycdoc_id" class="form-control" value="<?=set_value('kycdoc_id', !empty($profile->kycdoc_id) ? $profile->kycdoc_id : '');?>"/>
                                        </div>
                                        <div class="form-group col-md-6 required">
                                        <label class="control-label">Name on Document</label>
                                        <input type="text" autocomplete="nope" name="kycdoc_name" class="form-control" value="<?=set_value('kycdoc_name', !empty($profile->kycdoc_name) ? $profile->kycdoc_name : '');?>"/>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6 required">
                                            <label class="control-label">Upload Document Image</label>
                                            <div class="input-group mb-3">
                                                <input type="file" name="solodocumentimage">
                                            </div>
                                        </div>
                                        <?php
                                        if(!empty($profile->documentimage))
                                        {
                                            $path = pathinfo($profile->documentimage, PATHINFO_EXTENSION);
                                            if($path == 'pdf')
                                            {
                                            ?>
                                            <div class="form-group col-md-6">
                                                <label class="control-label">Download Image</label><br>
                                                <a href="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" class="btn btn-sm btn-info">Download Image</a>
                                            </div>
                                            <?php
                                            }
                                            else
                                            {
                                            ?>
                                            <div class="form-group col-md-6">
                                                <label class="control-label">View Image</label>
                                                <img src="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>"" style="width: 40%;height: 80%;display: block;">
                                            </div>
                                            <?php
                                            }
                                        }
                                        else
                                        {
                                        ?>

                                        <?php
                                        }
                                        ?>
                                    </div>
                                    <div class="form-group">
                                    <?php if($profile->is_kyc==1){ ?>
                                    <button class="btn btn-primary" onclick="next_tab()" type="button">Next</button>
                                    <?php } else{ ?>
                                    <button class="btn nextBtn btn-primary"name="kyc" type="button">Save Changes</button>
                                    <?php } ?>
                                    </div>
                                </div>
                            </div>
        <!--Company Subcategory Type soloproprietorship form stop here-->
        <!--Company Subcategory Type partnership form start here -->
        <div class="row" id="partnership1" <?=($companytype == "Partnership")?'':'style="display:none;"';?>>
            <div class="col-md-6">
                <div class="form-row">
                   <div class="form-group col-md-12 required">
                    <label class="control-label">Partner Name</label>
                    <input type="text" autocomplete="nope" name="partner_name" class="form-control" value="<?=set_value('partner_name', !empty($profile->partner_name) ? $profile->partner_name : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">S/O or D/O(Partner's)</label>
                    <input type="text" autocomplete="nope" name="partner_relation" class="form-control" value="<?=set_value('partner_relation', !empty($profile->partner_relation) ? $profile->partner_relation : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Age</label>
                    <input type="text" autocomplete="nope" name="partner_age" class="form-control" value="<?=set_value('partner_age', !empty($profile->partner_age) ? $profile->partner_age : '');?>"/>
                    </div>
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Partner Address</label>
                    <textarea class="form-control" autocomplete="nope" name="partner_address"><?=set_value('partner_address', !empty($profile->partner_address) ? $profile->partner_address : '');?></textarea>
                    </div>
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Document 1 - Company PAN Card Number</label>
                    <input type="text" autocomplete="nope" name="cmppanno" class="form-control" value="<?=set_value('cmppanno', !empty($profile->cmppanno) ? $profile->cmppanno : '');?>"/>
                    </div>                    
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Enter Name on Pan Card</label>
                    <input type="text" autocomplete="nope" name="cmppanname" class="form-control" value="<?=set_value('cmppanname', !empty($profile->cmppanname) ? $profile->cmppanname : '');?>"/>
                    </div>                  
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                        <label class="control-label">Upload Document Image</label>
                        <div class="input-group mb-3">
                            <input type="file" name="pancarddocumentimage">
                        </div>
                    </div>
                    <?php
                    //if(!empty($profile->pancarddocumentimage)){
                    ?>
                    <!-- <div class="form-group col-md-6">
                        <label class="control-label">View Image</label>
                        <img src="<?php echo $profile->pancarddocumentimage;?>" style="width: 40%;height: 80%;display: block;">
                    </div> -->
                    <?php
                    //}else{
                    ?>
                    <?php
                    //}
                    ?>
                    <?php
                        if(!empty($profile->pancarddocumentimage))
                        {
                            $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                            if($path == 'pdf')
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">Download PDF</label><br>
                                <a href="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                            </div>
                            <?php
                            }
                            else
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">View Image</label>
                                <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 40%;height: 80%;display: block;">
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                    ?>
                    <?php
                    }
                    ?>
                </div> 
                <div class="card">
                <div class="card-header bg-dark text-white">
                <h5 class="m-b-0" style="text-align:center;">Second Section</h5>
                </div>
                </div><br>
                <div class="form-row">
                    <div class="form-group col-md-12 required">
                        <label class="control-label">Document Type</label>
                        <select class="form-control" name="second_document_type">
                        <option value="">Select Document Type</option>
                        <option value="Bank Account Statment" <?php echo set_select('second_document_type','Bank Account Statment', (!empty($profile->document_type) && $profile->document_type == "Bank Account Statment" ? TRUE : FALSE )); ?>>Bank Account Statment</option>
                        <option value="Electricity Bill" <?php echo set_select('second_document_type','Electricity Bill', (!empty($profile->document_type) && $profile->document_type == "Electricity Bill" ? TRUE : FALSE )); ?>>Electricity Bill</option>
                        <option value="Lease / Rent Agreement" <?php echo set_select('second_document_type','Lease / Rent Agreement', (!empty($profile->document_type) && $profile->document_type == "Lease / Rent Agreement" ? TRUE : FALSE )); ?>>Lease / Rent Agreement</option>
                        <option value="Telephone Bill" <?php echo set_select('second_document_type','Telephone Bill', (!empty($profile->document_type) && $profile->document_type == "Telephone Bill" ? TRUE : FALSE )); ?>>Telephone Bill</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Document ID</label>
                    <input type="text" autocomplete="nope" name="kycdoc_id" class="form-control" value="<?=set_value('kycdoc_id', !empty($profile->kycdoc_id) ? $profile->kycdoc_id : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Name on Document</label>
                    <input type="text" autocomplete="nope" name="kycdoc_name" class="form-control" value="<?=set_value('kycdoc_name', !empty($profile->kycdoc_name) ? $profile->kycdoc_name : '');?>"/>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                        <label class="control-label">Upload Document Image</label>
                        <div class="input-group mb-3">
                            <input type="file" name="otherdocumentimage">
                        </div>
                    </div>
                    <?php
                        if(!empty($profile->documentimage))
                        {
                            $path = pathinfo($profile->documentimage, PATHINFO_EXTENSION);
                            if($path == 'pdf')
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">Download PDF</label><br>
                                <a href="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                            </div>
                            <?php
                            }
                            else
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">View Image</label>
                                <img src="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                    ?>
                    <?php
                    }
                    ?>
                </div>
                <div class="form-group">
                <?php if($profile->is_kyc==1){ ?>
                <button class="btn btn-primary" onclick="next_tab()" type="button">Next</button>
                <?php } else{ ?>
                <button class="btn nextBtn btn-primary"name="kyc" type="button">Save Changes</button>
            <?php } ?>
                </div> 
            </div>           
        </div> 
        <!-- Company Subcategory Type partnership form end here -->
        <!-- Company Subcategory Type liability partnership form start here -->
        <div class="row" id="liability_partnership" <?=($companytype == "Limited Liability Partnership")?'':'style="display:none;"';?>>
            <div class="col-md-6">
                <div class="form-row">  
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Authorised Signatory Name</label>
                    <input type="text" autocomplete="nope" name="llp_signatory_name" class="form-control" value="<?=set_value('llp_signatory_name', !empty($profile->llp_signatory_name) ? $profile->llp_signatory_name : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">LLP-IN</label>
                    <input type="text" autocomplete="nope" name="llp_in" class="form-control" value="<?=set_value('llp_in', !empty($profile->llp_insignatory_name) ? $profile->llp_insignatory_name : '');?>"/>
                    </div>               
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Document 1 - Company PAN Card Number</label>
                    <input type="text" autocomplete="nope" name="cmppanno" class="form-control" value="<?=set_value('cmppanno', !empty($profile->cmppanno) ? $profile->cmppanno : '');?>"/>
                    </div>                    
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Enter Name on Pan Card</label>
                    <input type="text" autocomplete="nope" name="cmppanname" class="form-control" value="<?=set_value('cmppanname', !empty($profile->cmppanname) ? $profile->cmppanname : '');?>"/>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                        <label class="control-label">Upload Document Image</label>
                        <div class="input-group mb-3">
                            <input type="file" name="pancarddocumentimage">
                        </div>
                    </div>
                    <!-- <?php
                    //if(!empty($profile->pancarddocumentimage)){
                    ?>
                    <div class="form-group col-md-6">
                        <label class="control-label">View Image</label>
                        <img src="<?php // echo $profile->pancarddocumentimage;?>" style="width: 40%;height: 80%;display: block;">
                    </div>
                    <?php
                   // }else{
                    ?>
                    <?php
                    //}
                    ?> -->
                     <?php
                        if(!empty($profile->pancarddocumentimage))
                        {
                            $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                            if($path == 'pdf')
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">Download PDF</label><br>
                                <a href="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                            </div>
                            <?php
                            }
                            else
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">View Image</label>
                                <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 40%;height: 80%;display: block;">
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                    ?>
                    <?php
                    }
                    ?>
                </div>
                
                <div class="card">
                <div class="card-header bg-dark text-white">
                <h5 class="m-b-0" style="text-align:center;">Second Section</h5>
                </div>
                </div><br>
                <div class="form-row">
                    <div class="form-group col-md-12 required">
                        <label class="control-label">Document Type</label>
                        <select class="form-control" name="second_document_type">
                        <option value="">Select Document Type</option>
                        <option value="Bank Account Statment" <?php echo set_select('second_document_type','Bank Account Statment', (!empty($profile->document_type) && $profile->document_type == "Bank Account Statment" ? TRUE : FALSE )); ?>>Bank Account Statment</option>
                        <option value="Electricity Bill" <?php echo set_select('second_document_type','Electricity Bill', (!empty($profile->document_type) && $profile->document_type == "Electricity Bill" ? TRUE : FALSE )); ?>>Electricity Bill</option>
                        <option value="Lease / Rent Agreement" <?php echo set_select('second_document_type','Lease / Rent Agreement', (!empty($profile->document_type) && $profile->document_type == "Lease / Rent Agreement" ? TRUE : FALSE )); ?>>Lease / Rent Agreement</option>
                        <option value="Telephone Bill" <?php echo set_select('second_document_type','Telephone Bill', (!empty($profile->document_type) && $profile->document_type == "Telephone Bill" ? TRUE : FALSE )); ?>>Telephone Bill</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Document ID</label>
                    <input type="text" autocomplete="nope" name="kycdoc_id" class="form-control" value="<?=set_value('kycdoc_id', !empty($profile->kycdoc_id) ? $profile->kycdoc_id : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Name on Document</label>
                    <input type="text" autocomplete="nope" name="kycdoc_name" class="form-control" value="<?=set_value('kycdoc_name', !empty($profile->kycdoc_name) ? $profile->kycdoc_name : '');?>"/>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6 required">
                        <label class="control-label">Upload Document Image</label>
                        <div class="input-group mb-3">
                            <input type="file" name="otherdocumentimage">
                        </div>
                    </div>
                    <?php
                        if(!empty($profile->documentimage))
                        {
                            $path = pathinfo($profile->documentimage, PATHINFO_EXTENSION);
                            if($path == 'pdf')
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">Download PDF</label><br>
                                <a href="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                            </div>
                            <?php
                            }
                            else
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">View Image</label>
                                <img src="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                    ?>
                    <?php
                    }
                    ?>
                </div>
                <div class="form-group">
                <?php if($profile->is_kyc==1){ ?>
                <button class="btn btn-primary" onclick="next_tab()" type="button">Next</button>
                <?php } else{ ?>
                <button class="btn nextBtn btn-primary"name="kyc" type="button">Save Changes</button>
            <?php } ?>
                </div>
            </div>
        </div>
         <!-- Company Subcategory Type liability partnership form end here -->
        <!--Company Subcategory Type partnership form start here-->
        <div class="row" id="partnership" <?=($companytype == "Public Limited Company" || $companytype == "Private Limited Company")?'':'style="display:none;"';?>>
            <div class="col-md-6">
                <div class="form-row"> 
                <div class="form-group col-md-6 required">
                    <label class="control-label">Authorised Signatory Name</label>
                    <input type="text" autocomplete="nope" name="signatory_name" class="form-control" value="<?=set_value('signatory_name', !empty($profile->signatory_name) ? $profile->signatory_name : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">CIN</label>
                    <input type="text" autocomplete="nope" name="cin" class="form-control" value="<?=set_value('cin', !empty($profile->cin) ? $profile->cin : '');?>"/>
                    </div>                 
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Document 1 - Company PAN Card Number</label>
                    <input type="text" autocomplete="nope" name="cmppanno" class="form-control" value="<?=set_value('cmppanno', !empty($profile->cmppanno) ? $profile->cmppanno : '');?>"/>
                    </div>                    
                    <div class="form-group col-md-12 required">
                    <label class="control-label">Enter Name on Pan Card</label>
                    <input type="text" autocomplete="nope" name="cmppanname" class="form-control" value="<?=set_value('cmppanname', !empty($profile->cmppanname) ? $profile->cmppanname : '');?>"/>
                    </div>
                </div>                
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                        <label class="control-label">Upload Document Image</label>
                        <div class="input-group mb-3">
                            <input type="file" name="pancarddocumentimage">
                        </div>
                    </div>
                    <?php
                   // if(!empty($profile->pancarddocumentimage)){
                    ?>
                    <!-- <div class="form-group col-md-6">
                        <label class="control-label">View Image</label>
                        <img src="<?php echo $profile->pancarddocumentimage;?>" style="width: 40%;height: 80%;display: block;">
                    </div> -->
                    <?php
                    //}else{
                    ?>
                    <?php
                    //}
                    ?>
                     <?php
                        if(!empty($profile->pancarddocumentimage))
                        {
                            $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                            if($path == 'pdf')
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">Download PDF</label><br>
                                <a href="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                            </div>
                            <?php
                            }
                            else
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">View Image</label>
                                <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 40%;height: 80%;display: block;">
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                    ?>
                    <?php
                    }
                    ?>
                </div>
                
                <div class="card">
                <div class="card-header bg-dark text-white">
                <h5 class="m-b-0" style="text-align:center;">Second Section</h5>
                </div>
                </div><br>
                <div class="form-row">
                    <div class="form-group col-md-12 required">
                        <label class="control-label">Document Type</label>
                        <select class="form-control" name="second_document_type">
                        <option value="">Select Document Type</option>
                        <option value="Bank Account Statment" <?php echo set_select('second_document_type','Bank Account Statment', (!empty($profile->document_type) && $profile->document_type == "Bank Account Statment" ? TRUE : FALSE )); ?>>Bank Account Statment</option>
                        <option value="Electricity Bill" <?php echo set_select('second_document_type','Electricity Bill', (!empty($profile->document_type) && $profile->document_type == "Electricity Bill" ? TRUE : FALSE )); ?>>Electricity Bill</option>
                        <option value="Lease / Rent Agreement" <?php echo set_select('second_document_type','Lease / Rent Agreement', (!empty($profile->document_type) && $profile->document_type == "Lease / Rent Agreement" ? TRUE : FALSE )); ?>>Lease / Rent Agreement</option>
                        <option value="Telephone Bill" <?php echo set_select('second_document_type','Telephone Bill', (!empty($profile->document_type) && $profile->document_type == "Telephone Bill" ? TRUE : FALSE )); ?>>Telephone Bill</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Document ID</label>
                    <input type="text" autocomplete="nope" name="kycdoc_id" class="form-control" value="<?=set_value('kycdoc_id', !empty($profile->kycdoc_id) ? $profile->kycdoc_id : '');?>"/>
                    </div>
                    <div class="form-group col-md-6 required">
                    <label class="control-label">Name on Document</label>
                    <input type="text" autocomplete="nope" name="kycdoc_name" class="form-control" value="<?=set_value('kycdoc_name', !empty($profile->kycdoc_name) ? $profile->kycdoc_name : '');?>"/>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6 required">
                        <label class="control-label">Upload Document Image</label>
                        <div class="input-group mb-3">
                            <input type="file" name="otherdocumentimage">
                        </div>
                    </div>
                    <?php
                    //if(!empty($profile->documentimage)){
                    ?>
                    <!-- <div class="form-group col-md-6">
                        <label class="control-label">View Image</label>
                        <img src="<?php// echo $profile->documentimage;?>" style="width: 40%;height: 80%;display: block;">
                    </div> -->
                    <?php
                    //}
                    //else{
                    ?>
                    <?php
                    //}
                    ?>
                    <?php
                        if(!empty($profile->documentimage))
                        {
                            $path = pathinfo($profile->documentimage, PATHINFO_EXTENSION);
                            if($path == 'pdf')
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">Download PDF</label><br>
                                <a href="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                            </div>
                            <?php
                            }
                            else
                            {
                            ?>
                            <div class="form-group col-md-6">
                                <label class="control-label">View Image</label>
                                <img src="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
                            </div>
                            <?php
                            }
                        }
                        else
                        {
                    ?>
                    <?php
                    }
                    ?>
                </div>
                <div class="form-group">
                <?php if($profile->is_kyc==1){ ?>
                <button class="btn btn-primary" onclick="next_tab()" type="button">Next</button>
                <?php } else{ ?>
                <button class="btn nextBtn btn-primary"name="kyc" type="button">Save Changes</button>
            <?php } ?>
                </div>
            </div>
        </div>
            <!--Company Subcategory Type partnership form stop here-->
    </div>
            <!--End KYC SEC-->
</form>
</div>
            </div>
        </div>
	</div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <Script>
        
        function loadImg(path){
            $('#'+path).attr('src', URL.createObjectURL(event.target.files[0]));
        }        
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#logo_img').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#imglogo").change(function () {
            readURL(this);
        });
        function readURLgst(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#gst_image').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#gstimage").change(function () {
            readURLgst(this);
        });
        function companychangefunction() {
            var value = document.getElementById("companybvalue").value;
            if (value == 'soloproprietorship') {
                document.getElementById("soloproprietorship_div").style.display = "block";
                document.getElementById("partnership_div").style.display = "none";
                document.getElementById("partnership1_div").style.display = "none";
                document.getElementById("liability_partnership").style.display = "none";
                
            }
            else if (value == 'partnership') {
                document.getElementById("soloproprietorship_div").style.display = "none";
                document.getElementById("partnership_div").style.display = "none";
                document.getElementById("liability_partnership").style.display = "none";
                document.getElementById("partnership1_div").style.display = "block";
            }
            else if (value == 'Limited Liability Partnership') {
                document.getElementById("soloproprietorship_div").style.display = "none";
                document.getElementById("partnership_div").style.display = "none";
                document.getElementById("partnership1_div").style.display = "none";
                document.getElementById("liability_partnership").style.display = "block";
            }
            else {
                document.getElementById("individualrow").style.display = "none";
                document.getElementById("companyrow").style.display = "none";
            }
        }
        </Script>
        <script type="text/javascript">
            $(document).ready(function () {
                 var is_kyc="<?php echo $profile->is_kyc ?? '0'; ?>";
                 if(is_kyc==1){
                     $('#KYC').find('input,select').prop('disabled', true);
                     $('#KYC').find('button[name="kyc"]').prop('name', '');
                }
         });
            
        $('#companytype').change(function()
        { 
            var cmpvalue = $(this).val();
            if(cmpvalue == "Sole Proprietorship")
            {
                $("#soleproprietorship").show();
                $("#partnership1").hide();
                $("#partnership1 input").prop("disabled", true);
                $("#partnership1 select").prop("disabled", true);

                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);

                $("#liability_partnership").hide();
                $("#liability_partnership input").prop("disabled", true);
                $("#liability_partnership select").prop("disabled", true);

                $("#soleproprietorship input").prop("disabled", false);
                $("#soleproprietorship select").prop("disabled", false);
            }
            else if(cmpvalue == "Partnership")
            {
                $("#soleproprietorship").hide();
               
                $("#partnership1").show();
                $("#partnership1 input").prop("disabled", false);
                $("#partnership1 select").prop("disabled", false);
                
                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);

                $("#liability_partnership").hide();
                $("#liability_partnership input").prop("disabled", true);
                $("#liability_partnership select").prop("disabled", true);

                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
            }
            else if(cmpvalue == "Limited Liability Partnership")
            {
                $("#soleproprietorship").hide();
                
                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);

                $("#partnership1").hide();
                $("#partnership1 input").prop("disabled", true);
                $("#partnership1 select").prop("disabled", true);
                
                $("#liability_partnership").show();
                $("#liability_partnership input").prop("disabled", false);
                $("#liability_partnership select").prop("disabled", false);

                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
            }
            else if(cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company")
            {
                $("#soleproprietorship").hide();
                $("#partnership1").hide();
                $("#partnership1 input").prop("disabled", true);
                $("#partnership1 select").prop("disabled", true);

                $("#liability_partnership").hide();
                $("#liability_partnership input").prop("disabled", true);
                $("#liability_partnership select").prop("disabled", true);

                $("#partnership").show();
                $("#partnership input").prop("disabled", false);
                $("#partnership select").prop("disabled", false);

                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
            }
            else
            {
                $("#soleproprietorship").hide();
                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);

                $("#partnership1").hide();
                $("#partnership1 input").prop("disabled", true);
                $("#partnership1 select").prop("disabled", true);

                $("#liability_partnership").hide();
                $("#liability_partnership input").prop("disabled", true);
                $("#liability_partnership select").prop("disabled", true);
                
                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
                
            }
        })
       
	function readURL(input)
	{
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#logo_img').attr('src', e.target.result);
			}
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imglogo").change(function(){
        readURL(this);
    });
	
    var  allNextBtn = $('.nextBtn');                 
    allNextBtn.click(function(){
        var curStep = $(this).closest(".setup-content"),
            curStepBtn = curStep.attr("id"),
            curInputs = curStep.find("input,select,textarea"),
            isValid = true;

        for(var i=0; i<curInputs.length; i++){
            if($(curInputs[i]).is(':disabled')==false)
            {
                if (!curInputs[i].validity.valid){
                    isValid = false;
                    $(curInputs[i]).closest(".form-group").addClass("has-error");
                }
                
            }    
        }
        if (isValid==true && $(this).attr('name')!='')
        {
            $('form#franchise_profile').submit();
        }

                
    });    
    function next_tab()
    {
        window.location.href="<?=base_url('profile/franchiseCompanyInfo');?>";
    }
</script>