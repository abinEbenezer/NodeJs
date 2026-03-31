<?php
$data['profile']=$profile;
$data['url'] = $url =(isset($profile->agreement_status) && $profile->agreement_status==1 && $page_type=='agreement')?'agreement_upload':$page_type;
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
       
		<div class="col-lg-12 m-b-30">
        <div class="card m-b-30">                
            <div class="card-header">
                <div class="card-title">Profile and Company Details</div>
            </div>
            <div class="stepwizard">
                <div class="stepwizard-row setup-panel">
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc'); ?>" type="button" class="btn btn-circle btn-light <?=$page_type=='kyc'?'btn-primary':'' ?>">1</a>
                    <p>KYC</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchiseCompanyInfo'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='company_info'?'btn-primary':'' ?>" >2</a>
                    <p>Company Info</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchiseBankDetails'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='bank_details'?'btn-primary':'' ?>" >3</a>
                    <p>Bank Details</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchise_security_deposit'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='Security_Deposit'?'btn-primary':'' ?>">4</a>
                    <p>Security Deposit</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchiseAgreement'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='agreement' || $page_type=='agreement_upload'?'btn-primary':'' ?>">5</a>
                    <p>Agreement</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="myTabContent2">
                <form method="post" autocomplete="off" id="kyc_form" enctype="multipart/form-data">                   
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
                                    <div id="aadhar_document" class="form-group">
                                        <label class="control-label">Aadhar Number </label>
                                        <div class="input-group">
                                            <input type="hidden" id="doctype" value="Aadhar Card" class="form-control" Name="doctype">
                                            <input type="text" id="documentno" value="<?php echo isset($profile->kycdoc_id) ? $profile->kycdoc_id : ''; ?>" class="form-control" Name="aadhardocumentno" maxlength="12" minlength="12" placeholder="Enter Aadhar Number" readonly>
                                           
                                            <?php if($profile->is_kyc==1){ ?>
                                            <div class="input-group-append">
                                            <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                            </div>
                                            <?php } else{ ?>
                                            <div class="input-group-append">
                                            <a href="javascript:void(0)" class="btn btn-success" onclick="sendotp();">Verify Aadhaar</a>
                                            <input type="hidden" Name="client_id" id="client_id">   
	
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <span id="message_arr"></span>
                                    </div>
                                    <!-- <div id="verifyShow" class="form-group required" style="display:none;">
                                        <label class="control-label">OTP</label>
                                        <div class="input-group">
                                        <input type="text" class="form-control" placeholder="OTP" id="otp" name="otp">
                                        <div class="input-group-append">
                                            <a href="javascript:void(0)" class="btn btn-primary" onclick="verifyotpaadhar();">Verify OTP</a>
                                        </div>
                                        <input type="hidden" Name="client_id" id="client_id">                                        
                                        </div>
                                        <span id="message"></span>
                                    </div>   -->
                                    <div  class="form-group required">
                                        <label class="control-label">Pan Number </label>
                                        <div class="input-group">
                                            <input type="text" id="pancardno" value="<?php echo $profile->cmppanno; ?>" class="form-control" Name="pancardno" maxlength="10" minlength="10" placeholder="Enter Pan Card Number">
                                            <?php if($profile->is_kyc==1){ ?>
                                            <div class="input-group-append">
                                            <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                            </div>
                                            <?php } else{ ?>
                                            <div class="input-group-append">
                                            <a href="javascript:void(0)" class="btn btn-success" onclick="sendpanotp();">Get Detail</a>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <span id="pan_message" value=""></span>
                                    </div>
                                    <div class="form-group">
                                        <?php if($profile->is_kyc==1){ ?>
                                        <button class="btn btn-primary" onclick="next_tab()" type="button">Next</button>
                                        <?php } else{ ?>
                                        <button class="btn nextBtn btn-primary"name="kyc" type="submit" >Save Changes</button>
                                        <?php } ?>
                                    </div>      
                                </div>
                                <?php if($profile->is_kyc==1){ ?>
                                    <div class="col-md-6"  style="margin-top: -100px;">                                   
                                        <strong style="margin-left:38%;color:#4c66fb">Aadhar Card Details</strong><hr style="border-top: 2px solid #000;">
                                        <div class="form-group">
                                            <label class="control-label">Full Name<span class="required">*</span></label>
                                            <div class="input-group">
                                                <input type="text" value="<?php echo $profile->kycdoc_name;?>" class="form-control" Name="full_name1" placeholder="Enter Full Name" readonly>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-6 form-group">
                                                <label class="control-label">DOB<span class="required">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" value="<?php echo $profile->seller_dob;?>" class="form-control" Name="dob" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label class="control-label">Gender<span class="required">*</span></label>
                                                <div class="input-group">
                                                    <input type="text" value="<?php echo $profile->seller_gender;?>" class="form-control" Name="gender" readonly>
                                                </div>
                                            </div>
                                        </div> 
                                        <div class="form-row" style="margin-bottom: -20px;">
                                            <div class="form-group col-md-6">
                                                <label class="control-label">Address<span class="required">*</span></label>
                                                <div class="input-group">
                                                    <textarea type="text" class="form-control" Name="address" readonly><?php echo $profile->cmp_res_address;?></textarea>
                                                </div>
                                            </div> 
                                            <div class="form-group col-md-6 required">
                                            <?php
                                            if(!empty($profile->documentimage))
                                            {
                                                $path = pathinfo($profile->documentimage, PATHINFO_EXTENSION);
                                                if($path == 'pdf')
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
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
                                                    <img src="<?php echo (strpos($profile->documentimage, "amazonaws.com") !== false) ? ($profile->documentimage) : (base_url() . 'assets/kyc_document/' . $profile->documentimage); ?>" style="width: 110px;height: 70px;display: block;">
                                                </div>
                                            <?php } }else{?>
                                            <?php } ?>
                                            </div>  
                                        </div> 
                                        <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label">Full Name<span class="required">*</span></label>
                                                <div class="input-group">
                                                <input type="text" value="<?php echo $profile->pan_card_name;?>" class="form-control" Name="full_name" placeholder="Enter Full Name" readonly>
                                            
                                                </div>
                                            </div> 
                                            <div class="form-group col-md-6 required">
                                            <?php
                                            if(!empty($profile->pancarddocumentimage))
                                            {
                                                $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                                                if($path == 'pdf')
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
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
                                                    <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 110px;height: 70px;display: block;">
                                                </div>
                                            <?php } }else{?>
                                            <?php } ?>
                                            </div>  
                                        </div>                                                  
                                    </div>
                                  <?php } else{?>
                                <div class="col-md-6" id="aadharshow" style="display: none;margin-top: -100px;">                                   
                                    <strong style="margin-left:38%;color:#4c66fb">Aadhar Card Details</strong><hr style="border-top: 2px solid #000;">
                                    <div id="aadhar_document" class="form-group">
                                        <label class="control-label">Full Name<span class="required">*</span></label>
                                        <div class="input-group">
                                            <input type="text" id="full_name" value="" class="form-control" Name="full_name" placeholder="Enter Full Name" readonly>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-md-6 form-group">
                                            <label class="control-label">DOB<span class="required">*</span></label>
                                            <div class="input-group">
                                                <input type="text" id="dob" value="" class="form-control" Name="dob" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="control-label">Gender<span class="required">*</span></label>
                                            <div class="input-group">
                                                <input type="text" id="gender" value="" class="form-control" Name="gender" readonly>
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label class="control-label">Address<span class="required">*</span></label>
                                            <div class="input-group">
                                                <textarea type="text" id="address" value="" class="form-control" Name="address" readonly></textarea>
                                            </div>
                                        </div> 
                                        <div class="form-group col-md-6 required">
                                            <label class="control-label">Upload Aadhar Card Image</label>
                                            <!-- <div class="input-group mb-3">
                                                <input type="file" name="aadharcarddocumentimage" id="aadharcarddocumentimage">
                                            </div> -->
                                            <div class="input-group mb-3">
                                                <input type="file" name="aadharcarddocumentimage" id="aadharcarddocumentimage">
                                                <span id="documentmessage" style="color:#8b0001"></span>
                                                <input type="hidden" name="uploadedimage" value="<?= set_value('aadharcarddocumentimage', !empty($profile->documentimage) ? $profile->documentimage : ''); ?>" id="logo_field"/>
                         
                                            </div>  
                                        </div>   
                                    </div>                                     
                                    <input type="hidden" id="city" value="" class="form-control" Name="city">  
                                    <input type="hidden" id="state" value="" class="form-control" Name="state">
                                    <input type="hidden" id="pincode" value="" class="form-control" Name="pincode">                                                         
                                </div>
                                <div class="col-md-6"></div>
                                <!-- Pan Preview  -->
                                <div class="col-md-6" id="verify_pan_details" style="display: none;margin-left: 51%;">                                   
                                    <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                        <label class="control-label">Full Name<span class="required">*</span></label>
                                        <div class="input-group">
                                            <input type="text" id="full_name_pan" value="" class="form-control" Name="full_name_pan" placeholder="Enter Full Name" readonly>
                                        </div>
                                        </div> 
                                        <div class="form-group col-md-6 required">
                                            <label class="control-label">Upload Pan Card Image</label>
                                            <div class="input-group mb-3">
                                                <input type="file" name="pancarddocumentimage" id="pancarddocumentimage">
                                                <span id="documentmessage" style="color:#8b0001"></span>
                                                <input type="hidden" name="uploadpancardimage" value="<?= set_value('pancarddocumentimage', !empty($profile->pancarddocumentimage) ? $profile->pancarddocumentimage : ''); ?>" id="logo_field1"/>
                                            </div>
                                        </div>  
                                    </div>                                                                                             
                                </div>
                                <?php } ?>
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
                                        <textarea class="form-control" autocomplete="nope" name="partner_address" ><?=set_value('partner_address', !empty($profile->partner_address) ? $profile->partner_address : '');?></textarea>
                                        </div>
                                        <div  class="form-group col-md-12 required">
                                            <label class="control-label">Pan Number </label>
                                            <div class="input-group">
                                                <input type="text" id="pancardno1" value="<?php echo $profile->cmppanno; ?>" class="form-control" maxlength="10" minlength="10" Name="pancardno1" placeholder="Enter Pan Card Number">
                                                <?php if($profile->is_kyc==1){ ?>
                                                    <div class="input-group-append">
                                                    <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                                    </div>
                                                <?php } else{ ?>
                                                <div class="input-group-append">
                                                <a href="javascript:void(0)" class="btn btn-success" onclick="sendpanotp1();">Get Detail</a>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <span id="pan_message1" value=""></span>
                                        </div>                                             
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
                                                    <input type="file" name="otherdocumentimage" id="otherdocumentimage">
                                                    <span id="documentmessagepp" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                    <input type="hidden" name="uploadpancardimageother" value="<?= set_value('pancarddocumentimage1', !empty($profile->documentimage) ? $profile->documentimage : ''); ?>" id="logo_fieldother"/>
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
                                        <button class="btn nextBtn btn-primary"name="kyc" type="submit">Save Changes</button>
                                    <?php } ?>
                                    </div>      
                                </div>                                 
                                <!-- Pan Preview  -->
                                <?php if($profile->is_kyc==1){ ?>
                                    <div class="col-md-6"  style="margin-top: -100px;"> 
                                        <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label">Full Name<span class="required">*</span></label>
                                                <div class="input-group">
                                                <input type="text" value="<?php echo $profile->cmppanname;?>" class="form-control" Name="full_name" placeholder="Enter Full Name" readonly>
                                            
                                                </div>
                                            </div> 
                                            <div class="form-group col-md-6 required">
                                            <?php
                                            if(!empty($profile->pancarddocumentimage))
                                            {
                                                $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                                                if($path == 'pdf')
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">Download PDF</label><br>
                                                    <a href="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                                </div>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">View Image</label>
                                                    <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 110px;height: 70px;display: block;">
                                                </div>
                                            <?php } }else{?>
                                            <?php } ?>
                                            </div> 
                                        </div>                                                  
                                    </div>
                                  <?php } else{?>
                                <div class="col-md-6" id="verify_pan_details1" style="display: none;margin-top: -105px;">                                   
                                    <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                        <label class="control-label">Full Name<span class="required">*</span></label>
                                        <div class="input-group">
                                            <input type="text" id="full_name_pan1" value="" class="form-control" Name="full_name_pan1" placeholder="Enter Full Name" readonly>
                                        </div>
                                        </div> 
                                        <div class="form-group col-md-6 required">
                                            <label class="control-label">Upload Pan Card Image</label>
                                            <div class="input-group mb-3">
                                                <input type="file" name="pancarddocumentimage1" id="pancarddocumentimage1">
                                                <span id="documentmessagepp" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                <input type="hidden" name="uploadpancardimagepp" value="<?= set_value('pancarddocumentimage1', !empty($profile->pancarddocumentimage) ? $profile->pancarddocumentimage : ''); ?>" id="logo_fieldpp"/>
                                            </div>
                                        </div>  
                                    </div>                                                                                             
                                </div>
                                <?php } ?>
                                         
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
                                        <div  class="form-group col-md-12 required">
                                            <label class="control-label">Pan Number</label>
                                            <div class="input-group">
                                                <input type="text" id="pancardno_llp" value="<?php echo $profile->cmppanno; ?>" class="form-control" Name="pancardno_llp" maxlength="10" minlength="10" placeholder="Enter Pan Card Number">
                                                <?php if($profile->is_kyc==1){ ?>
                                                    <div class="input-group-append">
                                                    <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                                    </div>
                                                <?php } else{ ?>
                                                <div class="input-group-append">
                                                <a href="javascript:void(0)" class="btn btn-success" onclick="sendpanotpllp();">Get Detail</a>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <span id="pan_message2" value=""></span>
                                        </div>                                         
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
                                                <input type="file" name="otherdocumentimage_llp" id="otherdocumentimage_llp">
                                                <span id="documentmessagell" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                <input type="hidden" name="uploadpancardimageotherllp" value="<?= set_value('otherdocumentimage_llp', !empty($profile->documentimage) ? $profile->documentimage : ''); ?>" id="logo_fieldllp"/>
                                               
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
                                    <button class="btn nextBtn btn-primary"name="kyc" type="submit">Save Changes</button>
                                    <?php } ?>
                                    </div>                                     
                                </div>

                                <!-- Pan Preview  -->
                                <?php if($profile->is_kyc==1){ ?>
                                    <div class="col-md-6"  style="margin-top: -100px;"> 
                                        <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label">Full Name<span class="required">*</span></label>
                                                <div class="input-group">
                                                <input type="text" value="<?php echo $profile->cmppanname;?>" class="form-control" Name="full_name_llp" placeholder="Enter Full Name" readonly>
                                            
                                                </div>
                                            </div> 
                                            <div class="form-group col-md-6 required">
                                            <?php
                                            if(!empty($profile->pancarddocumentimage))
                                            {
                                                $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                                                if($path == 'pdf')
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">Download PDF</label><br>
                                                    <a href="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                                </div>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">View Image</label>
                                                    <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 110px;height: 70px;display: block;">
                                                </div>
                                            <?php } }else{?>
                                            <?php } ?>
                                            </div>  
                                        </div>                                                  
                                    </div>
                                  <?php } else{?>
                                <div class="col-md-6" id="verify_pan_details_llp" style="display: none;margin-top: -105px;">                                   
                                    <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                        <label class="control-label">Full Name<span class="required">*</span></label>
                                        <div class="input-group">
                                            <input type="text" id="full_name_pan_llp" value="" class="form-control" Name="full_name_pan_llp" placeholder="Enter Full Name" readonly>
                                        </div>
                                        </div> 
                                        <div class="form-group col-md-6 required">
                                            <label class="control-label">Upload Pan Card Image</label>
                                            <div class="input-group mb-3">
                                                <input type="file" name="pancarddocumentimage_llp" id="pancarddocumentimage_llp">
                                                <span id="documentimage_llp" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                <input type="hidden" name="uploadpancardimage_llp" value="<?= set_value('pancarddocumentimage_llp', !empty($profile->pancarddocumentimage) ? $profile->pancarddocumentimage : ''); ?>" id="logo_field_llp"/>
                                               
                                            </div>
                                        </div>  
                                    </div>                                                                                             
                                </div>
                                <?php } ?>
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
                                        <div  class="form-group col-md-12 required">
                                            <label class="control-label">Pan Number</label>
                                            <div class="input-group">
                                                <input type="text" id="pancardno_pp" value="<?php echo $profile->cmppanno; ?>" class="form-control" Name="pancardno_pp" placeholder="Enter Pan Card Number">
                                                <?php if($profile->is_kyc==1){ ?>
                                                    <div class="input-group-append">
                                                    <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                                    </div>
                                                <?php } else{ ?>
                                                <div class="input-group-append">
                                                <a href="javascript:void(0)" class="btn btn-success" onclick="sendpanotp_pp();">Get Detail</a>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <span id="pan_message3" value=""></span>
                                        </div>  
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
                                                    <input type="file" name="otherdocumentimage_pp" id="otherdocumentimage_pp">
                                                    <span id="documentmessage_p" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                    <input type="hidden" name="uploadpancardimage_p" value="<?= set_value('otherdocumentimage_pp', !empty($profile->documentimage) ? $profile->documentimage : ''); ?>" id="logo_field_p"/>
                                               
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
                                        <button class="btn nextBtn btn-primary"name="kyc" type="submit">Save Changes</button>
                                        <?php } ?>
                                        </div>
                                </div>
                                
                                <!-- Pan Preview  -->
                                <?php if($profile->is_kyc==1){ ?>
                                    <div class="col-md-6" style="margin-top: -100px;"> 
                                        <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label">Full Name<span class="required">*</span></label>
                                                <div class="input-group">
                                                <input type="text" value="<?php echo $profile->cmppanname;?>" class="form-control" Name="full_name_pp" placeholder="Enter Full Name" readonly>
                                            
                                                </div>
                                            </div> 
                                            <div class="form-group col-md-6 required">
                                            <?php
                                            if(!empty($profile->pancarddocumentimage))
                                            {
                                                $path = pathinfo($profile->pancarddocumentimage, PATHINFO_EXTENSION);
                                                if($path == 'pdf')
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">Download PDF</label><br>
                                                    <a href="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                                </div>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">View Image</label>
                                                    <img src="<?php echo (strpos($profile->pancarddocumentimage, "amazonaws.com") !== false) ? ($profile->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $profile->pancarddocumentimage); ?>" style="width: 110px;height: 70px;display: block;">
                                                </div>
                                            <?php } }else{?>
                                            <?php } ?>
                                            </div>  
                                        </div>                                                  
                                    </div>
                                  <?php } else{?>
                                <div class="col-md-6" id="verify_pan_details_pp" style="display: none;margin-top: -105px;">                                   
                                    <strong style="margin-left:38%;color:#4c66fb">Pan Card Details</strong><hr style="border-top: 2px solid #000;">                                
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                        <label class="control-label">Full Name<span class="required">*</span></label>
                                        <div class="input-group">
                                            <input type="text" id="full_name_pan_pp" value="" class="form-control" Name="full_name_pan_pp" placeholder="Enter Full Name" readonly>
                                        </div>
                                        </div> 
                                        <div class="form-group col-md-6 required">
                                            <label class="control-label">Upload Pan Card Image</label>
                                            <div class="input-group mb-3">
                                                <input type="file" name="pancarddocumentimage_pp" id="pancarddocumentimage_pp">
                                                <span id="documentimage_p1" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                <input type="hidden" name="uploadpancardimagep" value="<?= set_value('pancarddocumentimage_pp', !empty($profile->pancarddocumentimage) ? $profile->pancarddocumentimage : ''); ?>" id="logo_field_pp"/>
                                            </div>
                                        </div> 
                                    </div>                                                                                             
                                </div>
                                <?php } ?>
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

        $('#documenttype').change(function()
        {
            var value = $(this).val();
            if(value == "e-aadhaar")
            {
                $("#aadhar_document").show();
                $("#gst_document").hide();
            }
            else if(value == "e-gst")
            {
                $("#aadhar_document").hide();
                $("#gst_document").show();
            }
            else
            {
                $("#aadhar_document").hide();
                $("#gst_document").hide();
            }
        });
        $('#partnershipdocumenttype').change(function()
        {
            var value = $(this).val();
            if(value == "e-aadhaar")
            {
                $("#partnershipaadhar_document").show();
                $("#partnershipgst_document").hide();
            }
            else if(value == "e-gst")
            {
                $("#partnershipaadhar_document").hide();
                $("#partnershipgst_document").show();
            }
            else
            {
                $("#partnershipaadhar_document").hide();
                $("#partnershipgst_document").hide();
            }
        });
        $('#llpdocumenttype').change(function()
        {
            var value = $(this).val();
            if(value == "e-aadhaar")
            {
                $("#llpaadhar_document").show();
                $("#llpgst_document").hide();
            }
            else if(value == "e-gst")
            {
                $("#llpaadhar_document").hide();
                $("#llpgst_document").show();
            }
            else
            {
                $("#llpaadhar_document").hide();
                $("#llpgst_document").hide();
            }
        });
        $('#plcdocumenttype').change(function()
        {
                var value = $(this).val();
                if(value == "e-aadhaar")
                {
                    $("#plcaadhar_document").show();
                    $("#plcgst_document").hide();
                }
                else if(value == "e-gst")
                {
                    $("#plcaadhar_document").hide();
                    $("#plcgst_document").show();
                }
                else
                {
                    $("#plcaadhar_document").hide();
                    $("#plcgst_document").hide();
                }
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
        window.location.href="<?=base_url('quickkyc/franchiseCompanyInfo');?>";
    }

    // function sendotp()
    // {
    //     var cmptype         = $('#companytype').val();
    //     var documentno      = $('#documentno').val();
    //     $.ajax({
    //         url: '<?php echo base_url();?>quickkyc/generate_otp_post',
    //         type: "POST",
    //         data: {'cmptype':cmptype,'documentno':documentno},
    //         cache: false,
    //         success: function(data)
    //         {
    //             if (data)
    //             {
                    
    //                 var details = JSON.parse(data);
    //                 if(details['message'] !=undefined){
    //                     $("#verifyShow").hide();
    //                 document.getElementById('message_arr').innerHTML = details['message'];
    //                 }
    //                 if(details['message']['documentno']!=undefined){
    //                     document.getElementById('message_arr').innerHTML = details['message']['documentno'];
    //                 }else{
    //                 $("#verifyShow").show();
    //                 document.getElementById('client_id').value = details['client_id'];  
    //                 } 
    //             }   
    //             else
    //             {
    //                 var details = JSON.parse(data);                    
    //                 document.getElementById('message').innerHTML =  details['message']['documentno'];
    //             }
    //         }
    //     });
    // }
    
      // Add verification state tracking
            let isAadhaarVerified = false;

            function setStatus(html) {
                $('#message').html(html);
            }

            function setDebug(obj) {
                $('#debug').text(typeof obj === 'string' ? obj : JSON.stringify(obj, null, 2)).show();
            }

            function disableButton(disabled) {
                $('#verifyBtn').prop('disabled', !!disabled);
            }

            function updateButtonState() {
                const verifyBtn = $('#verifyBtn');
                if (isAadhaarVerified) {
                    verifyBtn.removeClass('btn-success').addClass('btn-secondary');
                    verifyBtn.text('Verified');
                    verifyBtn.prop('disabled', true);
                    verifyBtn.attr('onclick', '');
                } else {
                    verifyBtn.removeClass('btn-secondary').addClass('btn-success');
                    verifyBtn.text('Verify Aadhaar');
                    verifyBtn.prop('disabled', false);
                    verifyBtn.attr('onclick', 'sendotp();');
                }
            }


		function sendotp() {
			const cmptype = $('#companytype').val();
			const documentno = $('#documentno').val();
			const url = '<?php echo base_url(); ?>quickkyc/initialize_digilocker';

			// if (!documentno) {
			// 	alert('Please enter your Aadhaar number');
			// 	return;
			// }

			disableButton(true);
			setStatus('Initializing DigiLocker session...');

			$.ajax({
				url: url,
				type: 'POST',
				data: { cmptype: cmptype, documentno: documentno },
				success: function (response) {
                    // alert(response);
					let res;
					try { res = typeof response === 'string' ? JSON.parse(response) : response; }
					catch (e) { setStatus('Invalid API response'); disableButton(false); return; }

					if (res && res.success && res.data && res.data.url) {
						// Persist client_id to continue after redirect back
                        // alert(res.data.client_id);
						if (res.data.client_id) {
							localStorage.setItem('client_id', res.data.client_id);
						}
						setStatus('Redirecting to DigiLocker...');
						window.location.href = res.data.url;
					} else {
						setStatus(res && res.message ? res.message : 'Unexpected API response.');
						setDebug(res);
						disableButton(false);
					}
				},
				error: function (xhr) {
					// setStatus('Failed to initialize DigiLocker.');
					setDebug(xhr.responseText || xhr.statusText);
					disableButton(false);
				}
			});
		}

		// On page load, if returning from DigiLocker and we still have client_id, fetch Aadhaar
		$(document).ready(function() {
			const clientId = localStorage.getItem('client_id');
            
			if (clientId) {
				// setStatus('Fetching Aadhaar details...');
				disableButton(true);

				$.ajax({
					url: '<?php echo base_url(); ?>quickkyc/download_aadhar/' + encodeURIComponent(clientId),
					type: 'GET',
					success: function (response) {
                     
						  let res;
                            try { 
                                res = typeof response === 'string' ? JSON.parse(response) : response; 
                            } catch (e) { 
                                alert('Invalid Aadhaar response'); 
                                // setDebug(response); 
                                return; 
                            }

                            if ((res && res.success === true) || res.status_code === 200) {
                                // setStatus('<b>Aadhaar downloaded successfully!</b>');
                                // setDebug(res);

                                $("#aadharshow").show();
                                if(clientId ==undefined || clientId ==''){
                                     $("#aadharshow").hide();
                                }
                                let genderValue = res.data.aadhaar_xml_data.gender;
                                document.getElementById("full_name").setAttribute('value', res.data.aadhaar_xml_data.full_name);
                                document.getElementById("dob").setAttribute('value', res.data.aadhaar_xml_data.dob);
                                document.getElementById("gender").setAttribute('value', genderValue === "M" ? "Male" : "Female");
                                document.getElementById('city').setAttribute('value', res.data.aadhaar_xml_data.dist); 
                                document.getElementById('state').setAttribute('value', res.data.aadhaar_xml_data.address.state);                     
                                document.getElementById('pincode').setAttribute('value', res.data.aadhaar_xml_data.zip); 
                                document.getElementById('address').innerHTML = res.data.aadhaar_xml_data.full_address;  

                                // ✅ Populate masked Aadhaar and disable input
                                if(res.data && res.data.aadhaar_xml_data && res.data.aadhaar_xml_data.masked_aadhaar){
                                    $('#documentno').val(res.data.aadhaar_xml_data.masked_aadhaar);
                                    $('#client_id').val(clientId);
                                    $('#documentno').prop('readonly', true);

                                    // Mark as verified and update button
                                    isAadhaarVerified = true;
                                    updateButtonState();
                                }
                            } else {
                                setStatus(res && res.message ? res.message : 'Failed to download Aadhaar.');
                                // setDebug(res);
                            }
					},
					error: function (xhr) {
						setStatus('Failed to download Aadhaar.');
						// setDebug(xhr.responseText || xhr.statusText);
					},
					complete: function () {
						// Clear to avoid re-trigger on refresh
						localStorage.removeItem('client_id');
						disableButton(false);
					}
				});
			}
		});
    

    function verifyotpaadhar()
    {
        
        var documentno      = $('#documentno').val();
        var otp             = $('#otp').val();
        var client_id       = $('#client_id').val();
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyAadhar',
            type: "POST",
            data: {'documentno':documentno,'otp':otp,'client_id':client_id},
            cache: false,
            success: function(data)
            {
                if(data)
                {
                    $("#aadharshow").show();
                    var details = JSON.parse(data);
                    if(details['client_id'] ==undefined || details['client_id'] ==''){
                        $("#aadharshow").hide();
                        document.getElementById('message').innerHTML = details['message']['otp'];
                    }
                    if(details['message'] == false)
                    {
                        document.getElementById('message').innerHTML = "Enter the valid otp number";
                    }
                    document.getElementById("full_name").setAttribute('value', details['full_name']);
                    document.getElementById("dob").setAttribute('value', details['dob']);
                    document.getElementById("gender").setAttribute('value', details['gender']);
                    document.getElementById('city').setAttribute('value', details['city']); 
                    document.getElementById('state').setAttribute('value', details['state']);                     
                    document.getElementById('pincode').setAttribute('value', details['pincode']); 
                    document.getElementById('address').innerHTML = details['address']; 
                }
                else{
                    var details = JSON.parse(data);                  
                    document.getElementById('message').innerHTML = details['message']['otp'];  
                }             
               
            }
            
        }); 
    } 

    function sendpanotp()
    {
        var cmptype         = $('#companytype').val();
        var pancardno       = $('#pancardno').val();

        if(pancardno.length === 0){
            document.getElementById('pan_message').innerHTML = "Please enter the pan card number";
            return true;
        }

        if(pancardno.length < 10){
            document.getElementById('pan_message').innerHTML = "Please enter the 10 digit pan card number";
            return true;
        }
        
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyPanDetails',
            type: "POST",
            data: {'cmptype':cmptype,'pancardno':pancardno},
            cache: false,
            success: function(data)
            {
                if (data)
                {
                    $("#verify_pan_details").show();
                    var details = JSON.parse(data);
                    if(details['full_name'] ==null){
                        $("#verify_pan_details").hide();
                        document.getElementById('pan_message').innerHTML = "Please enter the valid pan card number";
                       // alert("Please enter the valid pan card number");
                        
                    }
                    document.getElementById("full_name_pan").setAttribute('value', details['full_name']);                                    
                }   
                else
                {
                    var details = JSON.parse(data);
                    document.getElementById('pan_message').innerHTML = details['message'];
                }
            }
            
        });
    }
    

    function sendpanotpllp()
    {
        var cmptype     = $('#companytype').val();
        var pancardno   = $('#pancardno_llp').val();
        if(pancardno.length === 0){
            document.getElementById('pan_message2').innerHTML = "Please enter the pan card number";
            return true;
        }

        if(pancardno.length < 10){
            document.getElementById('pan_message2').innerHTML = "Please enter the 10 digit pan card number";
            return true;
        }
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyPanDetails',
            type: "POST",
            data: {'cmptype':cmptype,'pancardno':pancardno},
            cache: false,
            success: function(data)
            { 
                if (data)
                {
                    $("#verify_pan_details_llp").show();
                    var details = JSON.parse(data);
                    if(details['full_name'] ==null){
                        $("#verify_pan_details_llp").hide();
                        document.getElementById('pan_message2').innerHTML = "Please enter the valid pan card number";
                     
                    }
                    document.getElementById("full_name_pan_llp").setAttribute('value', details['full_name']);                                    
                }   
                else
                {
                    var details = JSON.parse(data);
                    document.getElementById('pan_message2').innerHTML = details['message'];
                }
            }
        });
    }
    
    function sendpanotp_pp()
    {
        var cmptype     = $('#companytype').val();
        var pancardno   = $('#pancardno_pp').val();
        if(pancardno.length === 0){
            document.getElementById('pan_message3').innerHTML = "Please enter the pan card number";
            return true;
        }

        if(pancardno.length < 10){
            document.getElementById('pan_message3').innerHTML = "Please enter the 10 digit pan card number";
            return true;
        }
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyPanDetails',
            type: "POST",
            data: {'cmptype':cmptype,'pancardno':pancardno},
            cache: false,
            success: function(data)
            { 
                if (data)
                {
                    $("#verify_pan_details_pp").show();
                    var details = JSON.parse(data);
                    if(details['full_name'] ==null){
                        $("#verify_pan_details_pp").hide();
                        document.getElementById('pan_message3').innerHTML = "Please enter the valid pan card number";
                     
                    }
                    document.getElementById("full_name_pan_pp").setAttribute('value', details['full_name']);                                    
                }   
                else
                {
                    var details = JSON.parse(data);
                    document.getElementById('pan_message3').innerHTML = details['message'];
                }
            }
        });
    }

    function sendpanotp1()
    {
        var cmptype         = $('#companytype').val();
        var pancardno       = $('#pancardno1').val();
        
        if(pancardno.length === 0){
            document.getElementById('pan_message1').innerHTML = "Please enter the pan card number";
            return true;
        }

        if(pancardno.length < 10){
            document.getElementById('pan_message1').innerHTML = "Please enter the 10 digit pan card number";
            return true;
        }
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyPanDetails',
            type: "POST",
            data: {'cmptype':cmptype,'pancardno':pancardno},
            cache: false,
            success: function(data)
            {
                if (data)
                {
                    $("#verify_pan_details1").show();
                    var details = JSON.parse(data);
                    if(details['full_name'] ==null){
                        $("#verify_pan_details1").hide();
                        document.getElementById('pan_message1').innerHTML = "Please enter the valid pan card number";
                     
                    }
                    document.getElementById("full_name_pan1").setAttribute('value', details['full_name']);                                    
                }   
                else
                {
                    var details = JSON.parse(data);
                    document.getElementById('pan_message1').innerHTML = details['message'];
                }
            }
        }); 
    }

    function verifyotppan()
    {
        var documentno      = $('#documentno').val();
        var otp             = $('#otp').val();
        var client_id1       = $('#client_id1').val();
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyPan',
            type: "POST",
            data: {'documentno':documentno,'otp':otp,'client_id1':client_id1},
            cache: false,
            success: function(data)
            {
                if(data)
                {
                    $("#Panshow").show();
                    var details = JSON.parse(data);
                    document.getElementById("full_name").setAttribute('value', details['full_name']);
                    document.getElementById("dob").setAttribute('value', details['dob']);
                    document.getElementById("gender").setAttribute('value', details['gender']);
                    document.getElementById('city').setAttribute('value', details['city']); 
                    document.getElementById('state').setAttribute('value', details['state']);                     
                    document.getElementById('pincode').setAttribute('value', details['pincode']); 
                    document.getElementById('address').innerHTML = details['address']; 
                }
                else{
                    var details = JSON.parse(data);
                    document.getElementById('message').innerHTML = details['message'];  
                }             
               
            }
            
        }); 
    } 

    function savekyc()
    {
        var cmptype         = $('#companytype').val();
        var documentno      = $('#documentno').val();
        var full_name       = $('#full_name').val();
        var dob             = $('#dob').val();
        var gender          = $('#gender').val();
        var address         = $('#address').val();
        var city            = $('#city').val();
        var state           = $('#state').val();
        var pincode         = $('#pincode').val();
        var otp             = $('#otp').val();
        var client_id       = $('#client_id').val();
        var aadharcarddocumentimage       = $('#aadharcarddocumentimage').val();
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/submitkyc',
            type: "POST",
            data: {'cmptype':cmptype,'documentno':documentno,'full_name':full_name,'dob':dob,'gender':gender,'address':address,'city':city,'state':state,'pincode':pincode,'otp':otp,'client_id':client_id,'aadharcarddocumentimage':aadharcarddocumentimage},
            cache: false,
            success: function(data)
            {
                if(data)
                {
                    alert(data);
                    var details = JSON.parse(data);
                    document.getElementById('message').innerHTML = details['message'];
                    let delay = 2000;
                    let url = "<?=base_url('quickkyc/franchiseCompanyInfo');?>";
                    setTimeout(function(){
                        location = url;
                        },2000)
                }   
                else
                {
                    var details = JSON.parse(data);
                    document.getElementById('message').innerHTML = details['message'];
                }
            }
        });
    }

    $("#aadharcarddocumentimage").on("change", function() {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('aadharcarddocumentimage', file_data);
    $.ajax({
        url: 'quickkyc/upload_soledoc_img_adharcard',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data.error)
                alert(data.error);
            if (data.success)
            {            
                $("#logo_preview").attr('src',data.success);
                $("#logo_field").val(data.success);
            }
            else
            {               
                $("#documentmessage").html(data.message);
            }
        }
        
    });
});
$("#pancarddocumentimage").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('pancarddocumentimage', file_data);
    $.ajax({
        url: 'quickkyc/upload_soledoc_img_pancard',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_field1").val(data.success);
            }
            else{
                $("#documentpanmessage").html(data.message);
            }
        }
    });
})

$("#pancarddocumentimage1").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('pancarddocumentimage1', file_data);
    $.ajax({
        url: 'quickkyc/upload_soledoc_img_pancardpp',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_fieldpp").val(data.success);
            }
            else{
                $("#documentmessagepp").html(data.message);
            }
        }
    });
})
$("#otherdocumentimage").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('otherdocumentimage', file_data);
    $.ajax({
        url: 'quickkyc/upload_soledoc_img_otherdpp',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_fieldother").val(data.success);
            }
            else{
                $("#documentmessagother").html(data.message);
            }
        }
    });
})

$("#otherdocumentimage_llp").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('otherdocumentimage_llp', file_data);
    $.ajax({
        url: 'quickkyc/upload_image_llp_other',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_fieldllp").val(data.success);
            }
            else{
                $("#documentmessagell").html(data.message);
            }
        }
    });
})

$("#pancarddocumentimage_llp").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('pancarddocumentimage_llp', file_data);
    $.ajax({
        url: 'quickkyc/upload_image_llp',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_field_llp").val(data.success);
            }
            else{
                $("#documentimage_llp").html(data.message);
            }
        }
    });
})

$("#otherdocumentimage_pp").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('otherdocumentimage_pp', file_data);
    $.ajax({
        url: 'quickkyc/upload_image_pp_other',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_field_p").val(data.success);
            }
            else{
                $("#documentmessage_p").html(data.message);
            }
        }
    });
})

$("#pancarddocumentimage_pp").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('pancarddocumentimage_pp', file_data);
    $.ajax({
        url: 'quickkyc/upload_image_pp',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_field_pp").val(data.success);
            }
            else{
                $("#documentimage_p1").html(data.message);
            }
        }
    });
})

$("#kyc_form").submit(function (event) {
   var data= event.preventDefault();
    $.ajax({
        url: 'ecomquickkyc/submitkyc',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                setTimeout(function () {
                    window.location.href = "<?php echo base_url('quickkyc/franchiseCompanyInfo');?>"; 
                }, 1000); 
            }
            else {
                alert(data.error);
            }
        }
    });
});


  window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const openParam = urlParams.get('open');

    if (openParam === 'aadhaar') {
      const companyTypeSelect = document.getElementById('companytype');

      if (companyTypeSelect) {
        // Set the dropdown value
        companyTypeSelect.value = 'Sole Proprietorship';

        // ✅ Trigger the same change event (runs the same function you use elsewhere)
        const event = new Event('change');
        companyTypeSelect.dispatchEvent(event);
      }

      // Focus and scroll to Aadhaar field
      const aadhaarInput = document.getElementById('documentno');
      if (aadhaarInput) {
        aadhaarInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        aadhaarInput.focus();
      }
    }
  });
  
</script>