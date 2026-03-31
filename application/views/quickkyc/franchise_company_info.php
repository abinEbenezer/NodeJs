<?php
$state_codes = $this->config->item('state_codes');
asort($state_codes);
$data['state_codes']=$state_codes;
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
                        <form method="post" action="<?= current_url(); ?>" id="franchise_profile" enctype="multipart/form-data">    
                            <div class="card-body setup-content" id="Company_Info" >
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">First Name</label>
                                            <input type="hidden" name="fname" value="<?=set_value('fname', !empty($profile->fname) ? $profile->fname : '');?>"/>
                                            <input type="text" disabled class="form-control" value="<?=set_value('fname', !empty($profile->fname) ? $profile->fname : '');?>" />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Last Name</label>
                                            <input type="hidden" name="lname" class="form-control" value="<?=set_value('lname', !empty($profile->lname) ? $profile->lname : '');?>" />
                                            <input type="text" disabled class="form-control" value="<?=set_value('lname', !empty($profile->lname) ? $profile->lname : '');?>" />
                                        </div>
                                    </div>
                                    <div class="form-group  col-md-3 required">
                                        <div class="form-group">
                                            <label class="control-label">S/O or D/O</label>
                                            <input type="text" name="relation" class="form-control" value="<?=set_value('relation', !empty($profile->relation) ? $profile->relation : '');?>" required/>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-3 required">
                                        <div class="form-group">
                                            <label class="control-label">Age</label>
                                             <input type="text" name="age"  class="form-control" value="<?=set_value('age', !empty($profile->age) ? $profile->age : '');?>" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Email</label>
                                            <input type="hidden" name="cmp_email" class="form-control" value="<?=set_value('cmp_email', !empty($profile->email) ? $profile->email : '');?>" />
                                           
                                            <input type="email" name="cmp_email"
                                                class="form-control" disabled
                                                value="<?=set_value('cmp_email', !empty($profile->email) ? $profile->email : '');?>" />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Contact No.</label>
                                            <input type="text" name="cmp_phone" class="form-control" disabled
                                                value="<?=set_value('cmp_phone', !empty($profile->phone) ? $profile->phone : '');?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12"><hr></div>
                                    </div>
                                    <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label>Firm Name </label>
                                                <input type="hidden" name="company_name" class="form-control" value="<?=set_value('company_name', !empty($profile->company_name) ? $profile->company_name : '');?>" />
                                                <input type="text" disabled class="form-control" value="<?= set_value('company_name', !empty($profile->company_name) ? $profile->company_name : '');?>" />
                                            </div>
                                            <?php 
                                                $pancard= (isset($profile->document_type) && strtolower($profile->document_type)==strtolower('Pan Card'))? $profile->kycdoc_id ?? '':$profile->cmppanno; 
                                            ?>
                                            <div class="form-group col-md-3 required">
                                                <label class="control-label">Pan Card No</label>
                                                <input type="text" id="pan_no" autocomplete="nope" name="cmp_pan" class="form-control" value="<?= set_value('cmp_pan', !empty($pancard) ? $pancard : '');?>" readonly/>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label">GST Number</label>
                                                <div class="input-group">
                                                <?php if(!empty($profile->cmp_gstno) && $profile->is_company_info == 1){ ?>
                                                    <input type="text" autocomplete="nope" id="gst_no" name="cmp_gstno" class="form-control" value="<?= set_value('cmp_gstno', !empty($profile->cmp_gstno) ? $profile->cmp_gstno : '');?>" readonly/>
                                                    <div class="input-group-append">
                                                    <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                                    </div>
                                                    <?php } else{ ?>
                                                    <input type="text" autocomplete="nope" id="gst_no" name="cmp_gstno" class="form-control" value="<?= set_value('cmp_gstno', !empty($profile->cmp_gstno) ? $profile->cmp_gstno : '');?>" />
                                                    <div class="input-group-append">
                                                    <a href="javascript:void(0)" class="btn btn-success" onclick="sendgstotp();">Send OTP</a>
                                                    </div>
                                                   <?php } ?>
                                                </div>
                                            </div>
                                            <div id="verifyShow" class="form-group col-md-3" style="display:none;">
                                                <label>OTP<span class="required">*</span></label>
                                                <div class="input-group">
                                                <input type="text" class="form-control" placeholder="OTP" id="otp" name="otp">
                                                <div class="input-group-append">
                                                    <a href="javascript:void(0)" class="btn btn-primary" onclick="verifyotpgst();">Verify OTP</a>
                                                    </div>
                                                <input type="hidden" Name="client_id" id="client_id">                                        
                                                </div>
                                                <span id="message"></span>
                                            </div>
                                        </div> 
                                    </div>
                                    <?php if(!empty($profile->cmp_gstno) && $profile->is_company_info == 1){?>
                                    <div class="col-md-12">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label>Legal Name</label>
                                                  <input type="text" class="form-control" name="legal_name" value="<?php echo $profile->company_name; ?>" readonly/>
                                            </div>                                           
                                            <div class="form-group col-md-3 required">
                                                <label class="control-label">Constitution of Business</label>
                                                <input type="text" id="constitution_of_business" autocomplete="nope" name="constitution_of_business" class="form-control" value="<?php echo $profile->constitution_of_business; ?>" readonly/>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label">Taxpayer Type</label>
                                                <div class="input-group">
                                                <input type="text" id="taxpayer_type" autocomplete="nope" name="taxpayer_type" class="form-control" value="<?php echo $profile->taxpayer_type; ?>" readonly/>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label">Gst Status</label>
                                                <div class="input-group">
                                                <input type="text" id="gstin_status" autocomplete="nope" name="gstin_status" class="form-control" value="<?php echo $profile->gstin_status;?>" readonly/>
                                                </div>
                                            </div>                                            
                                        </div> 
                                        <div class="col-md-6">
                                            <div class="form-row">
                                                <!-- <div class="form-group col-md-6 <?=(isset($profile->cmp_gstimg) && $profile->cmp_gstimg=='')?'required':''?>">
                                                    <label class="control-label">Upload Your GST</label>
                                                    <input type="file" name="gstimage" id="gstimage">
                                                </div> -->
                                                
                                                <?php
                                                 if(!empty($profile->cmp_gstimg))
                                                 {
                                                $path = pathinfo($profile->cmp_gstimg, PATHINFO_EXTENSION);
                                                if($path == 'pdf')
                                                {
                                                ?>
                                                <div class="form-group col-md-8">
                                                    <label class="control-label">Download PDF</label><br>
                                                    <a href="<?php echo (strpos($profile->cmp_gstimg, "amazonaws.com") !== false) ? ($profile->cmp_gstimg) : (base_url() . 'assets/seller_company_gstimages/' . $profile->cmp_gstimg); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                                </div>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <div class="form-group col-md-6">
                                                    <label class="control-label">View Image</label>
                                                    <img src="<?php echo (strpos($profile->cmp_gstimg, "amazonaws.com") !== false) ? ($profile->cmp_gstimg) : (base_url() . 'assets/seller_company_gstimages/' . $profile->cmp_gstimg); ?>" style="width: 110px;height: 70px;display: block;">
                                                </div>
                                            <?php } }else{?>
                                            <?php } ?>
                                            </div>
                                        </div>                                                                    
                                    </div>
                                    <?php } else{?>
                                    <div class="col-md-12" id="gst_detail_show" style="display: none;">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label>Legal Name</label>
                                                  <input type="text" id="legal_name" name="legal_name" class="form-control" value="" readonly/>
                                            </div>                                           
                                            <div class="form-group col-md-3 required">
                                                <label class="control-label">Constitution of Business</label>
                                                <input type="text" id="constitution_of_business" autocomplete="nope" name="constitution_of_business" class="form-control" value="" readonly/>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label">Taxpayer Type</label>
                                                <div class="input-group">
                                                <input type="text" id="taxpayer_type" autocomplete="nope" name="taxpayer_type" class="form-control" value="" readonly/>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label">Gst Status</label>
                                                <div class="input-group">
                                                <input type="text" id="gstin_status" autocomplete="nope" name="gstin_status" class="form-control" value="" readonly/>
                                                </div>
                                            </div>                                            
                                        </div> 
                                        <div class="col-md-6">
                                            <div class="form-row">
                                                <div class="form-group col-md-6 <?=(isset($profile->cmp_gstimg) && $profile->cmp_gstimg=='')?'required':''?>">
                                                    <label class="control-label">Upload Your GST</label>
                                                    <input type="file" name="gstimage" id="gstimage">
                                                </div>
                                                <?php
                                                if(!empty($profile->cmp_gstimg))
                                                {
                                                    $path = pathinfo($profile->cmp_gstimg, PATHINFO_EXTENSION);
                                                    if($path == 'pdf')
                                                    {
                                                    ?>
                                                    <div class="form-group col-md-6">
                                                        <span class="image-box-content">
                                                        <a href="<?php echo $profile->cmp_gstimg; ?>" class="btn btn-sm btn-info m-t-25">Download GST PDF</a>
                                                        </span>
                                                    </div>
                                                    <?php
                                                    }
                                                    else
                                                    {
                                                    ?>
                                                        <div class="form-group col-md-6">
                                                            <span class="image-box-content">
                                                                <img src="<?php echo $profile->cmp_gstimg; ?>" width="100" height="90">
                                                            </span>
                                                        </div>
                                                    <?php
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>                                                                    
                                    </div>
                                    <?php } ?>
                                    <div class="row">
                                            <div class="col-md-12"><hr></div>
                                            <div class="col-md-4">
                                                <div class="form-group ">
                                                    <label class="control-label">Residential Address </label>
                                                    <textarea class="form-control" autocomplete="nope" rows="5"
                                                        name="cmp_res_address"><?=set_value('cmp_res_address', !empty($profile->cmp_res_address) ? $profile->cmp_res_address : '');?> </textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="control-label">Pin Code</label>
                                                    <input type="text" id="pincode" autocomplete="nope" name="cmp_res_pincode" class="form-control" value="<?=set_value('cmp_res_pincode', !empty($profile->cmp_res_pincode) ? $profile->cmp_res_pincode : '');?>" />
                                                    <span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span>
                                                </div>
                                                <div class="form-group col-md-4 ">
                                                    <label class="control-label">City</label>
                                                    <input type="text" id="getcity" autocomplete="nope" name="cmp_res_city"  class="form-control" value="<?=set_value('cmp_res_city', !empty($profile->cmp_res_city) ? $profile->cmp_res_city : '');?>" />
                                                </div>
                                                <div class="form-group col-md-4 ">
                                                    <label class="control-label">State</label>
                                                    <input type="text" id="getstate" autocomplete="nope" name="cmp_res_state"  class="form-control" value="<?=set_value('cmp_res_state', !empty($profile->cmp_res_state) ? $profile->cmp_res_state : '');?>" />
                                                </div>
                                                <div class="form-group col-md-4 ">
                                                    <label class="control-label">Contact No</label>
                                                    <input type="text" autocomplete="nope" name="cmp_res_contact" class="form-control" value="<?=set_value('cmp_res_contact', !empty($profile->cmp_res_contact) ? $profile->cmp_res_contact : '');?>" />
                                                </div>
                                                <div class="form-group col-md-4 ">
                                                    <label class="control-label">Alternate Contact No</label>
                                                    <input type="text" autocomplete="nope" name="cmp_res_alt_contact" class="form-control" value="<?=set_value('cmp_res_alt_contact', !empty($profile->cmp_res_alt_contact) ? $profile->cmp_res_alt_contact : '');?>" />
                                                </div>
                                                </div>                                                  
                                                
                                        </div>
                                    </div>
                                    <div class="row">
                                            <div class="col-md-12"><hr></div>
                                        <div class="col-md-4">
                                            <div class="form-group required">
                                                <label class="control-label">Office Address</label>
                                                <textarea autocomplete="nope" class="form-control" id="office_address" rows="5" name="cmp_address" required><?=set_value('cmp_address', !empty($profile->cmp_address) ? $profile->cmp_address : '');?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="form-row">
                                            <div class="form-group col-md-4 required">
                                                <label class="control-label">Pin Code</label>
                                                <input type="text" id="officepincode" autocomplete="nope" name="cmp_pincode" class="form-control" value="<?=set_value('cmp_pincode', !empty($profile->cmp_pincode) ? $profile->cmp_pincode : '');?>" required/>
                                                <span class="errormsg" id="officeerrormsg" style="color: #8b0001;font-weight: bold;"></span>
                                            </div>
                                            <div class="form-group col-md-4 required">
                                                <label class="control-label">City</label>
                                                <input type="text" id="officecity" autocomplete="nope" name="cmp_city" class="form-control" value="<?=set_value('cmp_city', !empty($profile->cmp_city) ? $profile->cmp_city : '');?>" required/>
                                            </div>
                                            <div class="form-group col-md-4 required">
                                                <label class="control-label">District</label>
                                                <input type="text" autocomplete="nope" name="cmp_distr" class="form-control" value="<?=set_value('cmp_distr', !empty($profile->cmp_distr) ? $profile->cmp_distr : '');?>" required/>
                                            </div>
                                            <div class="form-group col-md-4 required">
                                                <label class="control-label">State</label>
                                                <input type="text" id="officestate" autocomplete="nope" name="cmp_state" class="form-control" value="<?=set_value('cmp_state', !empty($profile->cmp_state) ? $profile->cmp_state : '');?>" required />
                                            </div>
                                            <div class="form-group col-md-4 required">
                                                <label class="control-label">Telephone No</label>
                                                <input type="text" autocomplete="nope" name="cmp_office_phone" class="form-control" value="<?=set_value('cmp_office_phone', !empty($profile->cmp_office_phone) ? $profile->cmp_office_phone : '');?>" required/>
                                            </div>
                                        </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-primary prevBtn pull-left" type="button" name="company_info">Back</button>
                                        <button class="btn btn-primary nextBtn pull-left" type="button">Next</button>
                                    </div>
                                </div>
                            </div>    
                        </div>
                    </form>
                </div>
            </div>
        </div>
	</div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <Script>
        function loadImg(path)
        {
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
            }
            else if (value == 'partnership') {
                document.getElementById("soloproprietorship_div").style.display = "none";
                document.getElementById("partnership_div").style.display = "block";
            }
            else {
                document.getElementById("individualrow").style.display = "none";
                document.getElementById("companyrow").style.display = "none";
            }
        }
    </Script>
    <script type="text/javascript">
        $(document).ready(function (){
            var is_kyc="<?php echo $profile->is_kyc ?? '0'; ?>";
            if(is_kyc==1)
            {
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
                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);

                $("#soleproprietorship input").prop("disabled", false);
                $("#soleproprietorship select").prop("disabled", false);
            }
            else if(cmpvalue == "Partnership" || cmpvalue == "Limited Liability Partnership" || cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company")
            {
                $("#soleproprietorship").hide();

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
                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
                
            }
        });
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
    </script>
    <script>
        $("#pincode").change(function(){
            var pincode = $('#pincode').val();
            document.getElementById('errormsg').innerHTML = "";
            if(pincode == "")
            {
                $('#getcity').val('');
                $('#getstate').val('');
            }
            else
            {
                $.ajax({
                type: 'POST',
                url: "profile/getcitystate", //file which read zip code excel file
                data: {'pincode' : pincode },
                success: function(data){
                    if(data == ''){
                        $('#getcity').val('');
                        $('#getstate').val('');
                        document.getElementById('errormsg').innerHTML = "Pincode not available";
                        $('#pincode').focus();
                        return false;
                    }
                    else{
                        var getData = $.parseJSON(data);
                        $('#getcity').val(getData.district);
                        $('#getstate').val(getData.state);
                    }
                },
                });
            }
        });
        $("#officepincode").change(function(){
            var officepincode = $('#officepincode').val();
            document.getElementById('officeerrormsg').innerHTML = "";
            if(officepincode == "")
            {
                $('#getcity').val('');
                $('#getstate').val('');
            }
            else
            {
                $.ajax({
                type: 'POST',
                url: "profile/getofficecitystate", //file which read zip code excel file
                data: {'officepincode' : officepincode },
                success: function(data){
                    if(data == ''){
                        $('#officecity').val('');
                        $('#officestate').val('');
                        document.getElementById('officeerrormsg').innerHTML = "Pincode not available";
                        $('#officepincode').focus();
                        return false;
                    }
                    else{
                        var getData = $.parseJSON(data);
                        $('#officecity').val(getData.district);
                        $('#officestate').val(getData.state);
                    }
                },
                });
            }
        });
    </script>
    <script type="text/javascript">
    function sendgstotp()
        {
            var gst_no  = $('#gst_no').val();
            $.ajax({
                url: '<?php echo base_url();?>quickkyc/generate_otpgst_post',
                type: "POST",
                data: {'gst_no':gst_no},
                cache: false,
                success: function(data)
                {
                    if (data)
                    {
                        $("#verifyShow").show();
                        var details = JSON.parse(data);
                        document.getElementById('message').innerHTML = details['message'];
                        document.getElementById('client_id').value = details['client_id'];                        
                    }   
                    else
                    {
                        var details = JSON.parse(data);
                        document.getElementById('message').innerHTML = details['message'];
                    }
                }
            });
        }
    function verifyotpgst()
    {
        
        var gst_no      = $('#gst_no').val();
        var otp         = $('#otp').val();
        var client_id   = $('#client_id').val();
        $.ajax({
            url: '<?php echo base_url();?>quickkyc/verifyGst',
            type: "POST",
            data: {'gst_no':gst_no,'otp':otp,'client_id':client_id},
            cache: false,
            success: function(data)
            {
                if(data)
                {
                    $("#gst_detail_show").show();
                    var details = JSON.parse(data);
                    document.getElementById("gst_no").setAttribute('value', details['gstin']);
                    document.getElementById("legal_name").setAttribute('value', details['legal_name']);                    
                    document.getElementById('constitution_of_business').setAttribute('value', details['constitution_of_business']);                     
                    document.getElementById('taxpayer_type').setAttribute('value', details['taxpayer_type']);                    
                    document.getElementById("gstin_status").setAttribute('value', details['gstin_status']);                    
                    document.getElementById('office_address').innerHTML = details['address']; 
                }
                else{
                    var details = JSON.parse(data);
                    document.getElementById('message').innerHTML = details['message'];  
                }             
               
            }
            
        }); 
    } 
    </script>