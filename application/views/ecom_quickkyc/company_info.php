<?php
$state_codes = $this->config->item('state_codes');
asort($state_codes);
$data['state_codes'] = $state_codes;
$data['profile'] = $profile;
$data['url'] = $url = (isset($profile->agreement_status) && $profile->agreement_status == 1 && $page_type == 'agreement') ? 'agreement_upload' : $page_type;
?>
<style>
    .form-group.col-md-6.required .control-label:after {
        content: "*";
        color: red;
        font-weight: bold;
    }

    .form-group.col-md-12.required .control-label:after {
        content: "*";
        color: red;
        font-weight: bold;
    }

    .form-group.required .control-label:after {
        content: "*";
        color: red;
        font-weight: bold;
    }

    .form-group {
        margin-bottom: 30px;
    }

    .form-group label {
        font-weight: 500;
    }

    .tab-content .card-body {
        border: 2px solid #ecf1f8;
        margin-top: 30px;
    }

    .card.boxes {
        padding: 20px;
        border: 2px solid #f2f2f2;
    }

    .stepwizard-step p {
        margin-top: 10px;
        margin-bottom: 0;
    }

    .stepwizard-row {
        display: flex;
        width: 100%;
    }

    .stepwizard {
        width: 90%;
        margin: auto;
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

    .stepwizard-step:after {
        top: 20px;
        bottom: 0;
        position: absolute;
        content: " ";
        width: 100%;
        height: 2px;
        background-color: #ccc;
    }

    .stepwizard-step:last-child:after {
        left: -50%;
    }

    .stepwizard-step .btn.btn-light {
        position: relative;
        z-index: 9;
        font-size: 16px;
    }

    .btn-circle {
        width: 40px;
        height: 40px;
        text-align: center;
        padding: 0;
        font-size: 12px;
        line-height: 40px;
        border-radius: 50%;
    }

    .stepwizard-step .btn.btn-light.btn-primary {
        color: #fff;
        border-color: #4c66fb;
        background-color: #4c66fb;
    }

    .stepwizard-step .btn[disabled] {
        pointer-events: none;
        cursor: not-allowed;
    }

    .has-error .control-label {
        color: #a94442;
    }

    .has-error .form-control {
        border-color: #a94442;
    }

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
                        <a href="<?= base_url('ecomquickkyc'); ?>" type="button" class="btn btn-circle btn-light <?= $page_type == 'kyc' ? 'btn-primary' : '' ?>">1</a>
                        <p>KYC</p>
                    </div>
                    <div class="stepwizard-step">
                        <a href="<?= base_url('ecomquickkyc/companyInfo'); ?>" type="button" class="btn btn-light btn-circle <?= $page_type == 'company_info' ? 'btn-primary' : '' ?>">2</a>
                        <p>Company Info</p>
                    </div>
                    <div class="stepwizard-step">
                        <a href="<?= base_url('ecomquickkyc/bankDetails'); ?>" type="button" class="btn btn-light btn-circle <?= $page_type == 'bank_details' ? 'btn-primary' : '' ?>">3</a>
                        <p>Bank Details</p>
                    </div>
                    <div class="stepwizard-step">
                        <a href="<?= base_url('ecomquickkyc/agreement'); ?>" type="button" class="btn btn-light btn-circle <?= $page_type == 'agreement' || $page_type == 'agreement_upload' ? 'btn-primary' : '' ?>">4</a>
                        <p>Agreement</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="tab-content" id="myTabContent2">
                    <form method="POST" class="company_form" enctype="multipart/form-data">
                        <div class="card-body setup-content" id="Company_Info">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">First Name</label>
                                        <input type="hidden" name="fname" value="<?= set_value('fname', !empty($profile->fname) ? $profile->fname : ''); ?>" />
                                        <input type="text" disabled class="form-control" value="<?= set_value('fname', !empty($profile->fname) ? $profile->fname : ''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Last Name</label>
                                        <input type="hidden" name="lname" class="form-control" value="<?= set_value('lname', !empty($profile->lname) ? $profile->lname : ''); ?>" />
                                        <input type="text" disabled class="form-control" value="<?= set_value('lname', !empty($profile->lname) ? $profile->lname : ''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Email</label>
                                        <input type="hidden" name="cmp_email" class="form-control" value="<?= set_value('cmp_email', !empty($profile->email) ? $profile->email : ''); ?>" />

                                        <input type="email" name="cmp_email" class="form-control" disabled value="<?= set_value('cmp_email', !empty($profile->email) ? $profile->email : ''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Contact No.</label>
                                        <input type="text" name="cmp_phone" class="form-control" disabled value="<?= set_value('cmp_phone', !empty($profile->phone) ? $profile->phone : ''); ?>">
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Firm Name </label>
                                    <input type="hidden" name="company_name" class="form-control" value="<?= set_value('company_name', !empty($profile->company_name) ? $profile->company_name : ''); ?>" />
                                    <input type="text" disabled class="form-control" value="<?= set_value('company_name', !empty($profile->company_name) ? $profile->company_name : ''); ?>" />
                                </div>
                                <?php
                                $pancard = (isset($profile->document_type) && strtolower($profile->document_type) == strtolower('Pan Card')) ? $profile->kycdoc_id ?? '' : $profile->cmppanno;
                                ?>
                                <div class="form-group col-md-3 required">
                                    <label class="control-label">Pan Card No</label>
                                    <input type="text" id="pan_no" autocomplete="nope" name="cmp_pan" class="form-control" value="<?= set_value('cmp_pan', !empty($pancard) ? $pancard : ''); ?>" readonly />
                                </div>
                                <div class="form-group  col-md-3 required">
                                    <div class="form-group">
                                        <label class="control-label">S/O or D/O</label>
                                        <input type="text" name="relation" class="form-control" value="<?= set_value('relation', !empty($profile->relation) ? $profile->relation : ''); ?>" required />
                                    </div>
                                </div>
                                <div class="form-group col-md-3 required">
                                    <div class="form-group">
                                        <label class="control-label">Age</label>
                                        <input type="text" name="age" class="form-control" value="<?= set_value('age', !empty($profile->age) ? $profile->age : ''); ?>" required />
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Website URL</label>
                                    <input type="text" name="cmp_url" class="form-control" value="<?= set_value('cmp_url', !empty($profile->cmp_url) ? $profile->cmp_url : 'www.abc.com'); ?>">
                                </div>
                                <div class="col-md-5">
										<div class="form-row">
											<div class="form-group col-md-6">
												<label>Upload Your Company Logo</label>
												<div class="input-group mb-3">
													<div class="custom-file">
														<input type="file" class="custom-file-input" name="picture" id="imglogo">
														<label class="custom-file-label">Choose file</label>
													</div>
												</div>
											</div>
											<div class="form-group col-md-6">
												<span class="image-box-content">
													<?php if(!empty($profile->cmp_logo)){ ?>
													<img src="<?php echo (strpos($profile->cmp_logo, "amazonaws.com") !== false) ? ($profile->cmp_logo) : (base_url() . 'assets/seller_company_logo/' . $profile->cmp_logo); ?>" width="100" height="100">
													<?php } else{ ?>
														<img src="assets/seller_company_logo/dummy_img.jpg" id="logo_img" width="100" height="100">
													<?php } ?>
												</span>
											</div>
										</div>
									</div>
                                <div class="col-md-12">
                                    <hr>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">GST Number</label>
                                                <div class="input-group">
                                                    <?php if (!empty($profile->cmp_gstno) && $profile->is_company_info == 1) { ?>
                                                        <input type="text" autocomplete="nope" id="gst_no" name="cmp_gstno" class="form-control" value="<?= set_value('cmp_gstno', !empty($profile->cmp_gstno) ? $profile->cmp_gstno : ''); ?>" readonly />
                                                        <div class="input-group-append">
                                                            <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                                        </div>
                                                    <?php } else { ?>
                                                        <input type="text" autocomplete="nope" id="gst_no" name="cmp_gstno" class="form-control" value="<?= set_value('cmp_gstno', !empty($profile->cmp_gstno) ? $profile->cmp_gstno : ''); ?>" />
                                                        <div class="input-group-append">
                                                            <a href="javascript:void(0)" class="btn btn-success" onclick="sendgstotp();">Send OTP</a>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div id="verifyShow" class="form-group" style="display:none;">
                                                <label>OTP</label>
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
                                        <div class="col-md-8">
                                            <strong style="margin-left:38%;color:#4c66fb">GST Details</strong>
                                            <hr style="border-top: 2px solid #000;margin-top: 10px;">
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label>Legal Name</label>
                                                    <input type="text" id="legal_name" name="legal_name" class="form-control" value="<?= set_value('legal_name', !empty($profile->company_name) ? $profile->company_name : ''); ?>" readonly />
                                                </div>
                                                <div class="form-group col-md-6 required">
                                                    <label class="control-label">Constitution of Business</label>
                                                    <input type="text" id="constitution_of_business" autocomplete="nope" name="constitution_of_business" class="form-control" value="<?= set_value('constitution_of_business', !empty($profile->constitution_of_business) ? $profile->constitution_of_business : ''); ?>" readonly />
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="control-label">Taxpayer Type</label>
                                                    <div class="input-group">
                                                        <input type="text" id="taxpayer_type" autocomplete="nope" name="taxpayer_type" class="form-control" value="<?= set_value('taxpayer_type', !empty($profile->taxpayer_type) ? $profile->taxpayer_type : ''); ?>" readonly />
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="control-label">Gst Status</label>
                                                    <div class="input-group">
                                                        <input type="text" id="gstin_status" autocomplete="nope" name="gstin_status" class="form-control" value="<?= set_value('gstin_status', !empty($profile->gstin_status) ? $profile->gstin_status : ''); ?>" readonly />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="control-label">GST Pan Card Number</label>
                                                    <div class="input-group">
                                                        <input type="text" id="gstin_pan_no" autocomplete="nope" name="gstin_pan_no" class="form-control" value="<?= set_value('gstin_pan_no', !empty($profile->gstin_pan_no) ? $profile->gstin_pan_no : ''); ?>" readonly />
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-4" <?= (isset($profile->cmp_gstimg) && $profile->cmp_gstimg == '') ? 'required' : '' ?>">
                                                    <label class="control-label">Upload Your GST</label><br>
                                                    <input type="file" name="gstimage" id="gstimage"><br>
                                                    <span id="gst_msg" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                                    <input type="hidden" name="uploadgstimage" value="<?= set_value('gstimage', !empty($profile->cmp_gstimg) ? $profile->cmp_gstimg : ''); ?>" id="logo_field_p" />
                                                </div>
                                                <?php
                                                if (!empty($profile->cmp_gstimg)) {
                                                    $path = pathinfo($profile->cmp_gstimg, PATHINFO_EXTENSION);
                                                    if ($path == 'pdf') {
                                                ?>
                                                        <div class="form-group col-md-4">
                                                            <span class="image-box-content">
                                                                <a href="<?php echo $profile->cmp_gstimg; ?>" class="btn btn-sm btn-info m-t-25">Download GST PDF</a>
                                                            </span>
                                                        </div>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <div class="form-group col-md-4">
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
                                        <?php
                                        //pr($profile);die;
                                        ?>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">TAN Number</label>
                                                <div class="input-group">
                                                    <?php if (!empty($profile->cmp_tanno)) { ?>
                                                        <input type="text" autocomplete="nope" id="tan_no" name="cmp_tanno" class="form-control"  maxlength="10" value="<?= set_value('cmp_tanno', !empty($profile->cmp_tanno) ? $profile->cmp_tanno : ''); ?>" readonly />
                                                        <div class="input-group-append">
                                                            <a href="javascript:void(0)" class="btn btn" style="background-color:#109693;color:#fff;">Verified</a>
                                                        </div>
                                                    <?php } else { ?>
                                                        <input type="text" autocomplete="nope" id="tan_no" name="cmp_tanno" class="form-control" maxlength="10" value="<?= set_value('cmp_tanno', !empty($profile->cmp_tanno) ? $profile->cmp_tanno : ''); ?>" />
                                                        <div class="input-group-append">
                                                            <a href="javascript:void(0)" class="btn btn-success" onclick="sendtan();">Get Detail</a>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div id="tan_message" style="color:red;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <strong style="margin-left:38%;color:#4c66fb">Tan Number Details</strong>
                                            <hr style="border-top: 2px solid #000;margin-top: 10px;">
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="control-label">Full Name<span class="required">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" id="full_name_tan" class="form-control" Name="full_name_tan" placeholder="Enter Full Name" value="<?= set_value('full_name_tan', !empty($profile->cmp_tanname) ? $profile->cmp_tanname : ''); ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group required">
                                        <label class="control-label">Residential Address</label>
                                        <textarea class="form-control" autocomplete="nope" rows="5" id="res_add" name="cmp_res_address" required><?= set_value('cmp_res_address', !empty($profile->cmp_res_address) ? $profile->cmp_res_address : ''); ?> </textarea>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-row">
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">Pin Code</label>
                                            <input type="text" id="pincode1" autocomplete="nope" name="cmp_res_pincode" class="form-control" onchange="get_pincode_data(this.value,'cmp_res_city','cmp_res_state')" value="<?= set_value('cmp_res_pincode', !empty($profile->cmp_res_pincode) ? $profile->cmp_res_pincode : ''); ?>" required />
                                            <span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span>
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">City</label>
                                            <input type="text" id="getcity" autocomplete="nope" name="cmp_res_city" class="form-control cmp_res_city" value="<?= set_value('cmp_res_city', !empty($profile->cmp_res_city) ? $profile->cmp_res_city : ''); ?>" required />
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">State</label>
                                            <select name="cmp_res_state" id="getstate" required class="form-control cmp_res_state">
                                                <option value="">Select State</option>
                                                <?php
                                                asort($state_codes);
                                                foreach ($state_codes as $key => $values) {
                                                ?>
                                                    <option <?php if (!empty($profile->cmp_res_state) && strtolower($profile->cmp_res_state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo strtolower($values); ?>"><?php echo ucwords($values); ?></option>
                                                <?php } ?>
                                            </select>

                                            <!-- <input type="text" id="getstate" autocomplete="nope" name="cmp_res_state"  class="form-control" value="<?= set_value('cmp_res_state', !empty($profile->cmp_res_state) ? $profile->cmp_res_state : ''); ?>" required/> -->
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">Contact No</label>
                                            <input type="text" autocomplete="nope" id="res_contact" name="cmp_res_contact" class="form-control" maxlength="10" value="<?= set_value('cmp_res_contact', !empty($profile->cmp_res_contact) ? $profile->cmp_res_contact : ''); ?>" required />
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label">Alternate Contact No</label>
                                            <input type="text" autocomplete="nope" name="cmp_res_alt_contact" class="form-control" maxlength="10" value="<?= set_value('cmp_res_alt_contact', !empty($profile->cmp_res_alt_contact) ? $profile->cmp_res_alt_contact : ''); ?>" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                </div>
                                <div class="col-md-12">
                                    <input type="checkbox" value="" name="filltoo" id="filltoo" onclick="filladd()" /> Office Address same as Residential Address <br />
                                </div><br /> <br />
                                <div class="col-md-4">
                                    <div class="form-group required">
                                        <label class="control-label">Office Address</label>
                                        <textarea autocomplete="nope" class="form-control" id="office_address" rows="5" name="cmp_address" required><?= set_value('cmp_address', !empty($profile->cmp_address) ? $profile->cmp_address : ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-row">
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">Pin Code</label>
                                            <input type="text" id="officepincode1" autocomplete="nope" name="cmp_pincode" class="form-control" onchange="get_pincode_data1(this.value,'cmp_city','cmp_state')" value="<?= set_value('cmp_pincode', !empty($profile->cmp_pincode) ? $profile->cmp_pincode : ''); ?>" required />
                                            <span class="errormsg" id="officeerrormsg" style="color: #8b0001;font-weight: bold;"></span>
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">City</label>
                                            <input type="text" id="officecity" autocomplete="nope" name="cmp_city" class="form-control cmp_city" value="<?= set_value('cmp_city', !empty($profile->cmp_city) ? $profile->cmp_city : ''); ?>" required />
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">District</label>
                                            <input type="text" autocomplete="nope" name="cmp_distr" class="form-control" value="<?= set_value('cmp_distr', !empty($profile->cmp_distr) ? $profile->cmp_distr : ''); ?>" required />
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">State</label>
                                            <select name="cmp_state" id="officestate" required class="form-control cmp_state">
                                                <option value="">Select State</option>
                                                <?php
                                                asort($state_codes);
                                                foreach ($state_codes as $key => $values) {
                                                ?>
                                                    <option <?php if (!empty($profile->cmp_state) && strtolower($profile->cmp_state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo strtolower($values); ?>"><?php echo ucwords($values); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4 required">
                                            <label class="control-label">Telephone No</label>
                                            <input type="text" autocomplete="nope" id="officephone" name="cmp_office_phone" class="form-control" value="<?= set_value('cmp_office_phone', !empty($profile->cmp_office_phone) ? $profile->cmp_office_phone : ''); ?>" maxlength="10" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="checkbox" value="1" name="warehouse" id="warehouse" /> Office address to create warehouse<br />
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <a href="<?php echo base_url('ecomquickkyc') ?>"><button class="btn btn-primary prevBtn pull-left" type="button" name="company_info">Back</button></a>
                                        <button class="btn btn-primary nextBtn pull-left" type="submit">Next</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js"></script>

<Script>
    function loadImg(path) {
        $('#' + path).attr('src', URL.createObjectURL(event.target.files[0]));
    }

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#logo_img').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imglogo").change(function() {
        readURL(this);
    });

    function readURLgst(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#gst_image').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#gstimage").change(function() {
        readURLgst(this);
    });

    function companychangefunction() {
        var value = document.getElementById("companybvalue").value;
        if (value == 'soloproprietorship') {
            document.getElementById("soloproprietorship_div").style.display = "block";
            document.getElementById("partnership_div").style.display = "none";
        } else if (value == 'partnership') {
            document.getElementById("soloproprietorship_div").style.display = "none";
            document.getElementById("partnership_div").style.display = "block";
        } else {
            document.getElementById("individualrow").style.display = "none";
            document.getElementById("companyrow").style.display = "none";
        }
    }
</Script>
<script type="text/javascript">
    $(document).ready(function() {
        var is_kyc = "<?php echo $profile->is_kyc ?? '0'; ?>";
        if (is_kyc == 1) {
            $('#KYC').find('input,select').prop('disabled', true);
            $('#KYC').find('button[name="kyc"]').prop('name', '');
        }
    });
    $('#companytype').change(function() {
        var cmpvalue = $(this).val();
        if (cmpvalue == "Sole Proprietorship") {
            $("#soleproprietorship").show();
            $("#partnership").hide();
            $("#partnership input").prop("disabled", true);
            $("#partnership select").prop("disabled", true);

            $("#soleproprietorship input").prop("disabled", false);
            $("#soleproprietorship select").prop("disabled", false);
        } else if (cmpvalue == "Partnership" || cmpvalue == "Limited Liability Partnership" || cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company") {
            $("#soleproprietorship").hide();

            $("#partnership").show();
            $("#partnership input").prop("disabled", false);
            $("#partnership select").prop("disabled", false);

            $("#soleproprietorship input").prop("disabled", true);
            $("#soleproprietorship select").prop("disabled", true);
        } else {
            $("#soleproprietorship").hide();
            $("#partnership").hide();
            $("#partnership input").prop("disabled", true);
            $("#partnership select").prop("disabled", true);
            $("#soleproprietorship input").prop("disabled", true);
            $("#soleproprietorship select").prop("disabled", true);

        }
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#logo_img').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imglogo").change(function() {
        readURL(this);
    });
    var allNextBtn = $('.nextBtn');
    allNextBtn.click(function() {
        var curStep = $(this).closest(".setup-content"),
            curStepBtn = curStep.attr("id"),
            curInputs = curStep.find("input,select,textarea"),
            isValid = true;

        for (var i = 0; i < curInputs.length; i++) {
            if ($(curInputs[i]).is(':disabled') == false) {
                if (!curInputs[i].validity.valid) {
                    isValid = false;
                    $(curInputs[i]).closest(".form-group").addClass("has-error");
                }

            }
        }
        if (isValid == true && $(this).attr('name') != '') {
            $('form#franchise_profile').submit();
        }


    });

    function next_tab() {
        window.location.href = "<?= base_url('ecomquickkyc/CompanyInfo'); ?>";
    }
</script>
<script>
    $("#pincode").change(function() {
        var pincode = $('#pincode').val();
        document.getElementById('errormsg').innerHTML = "";
        if (pincode == "") {
            $('#getcity').val('');
            $('#getstate').val('');
        } else {
            $.ajax({
                type: 'POST',
                url: "profile/getcitystate", //file which read zip code excel file
                data: {
                    'pincode': pincode
                },
                success: function(data) {
                    if (data == '') {
                        $('#getcity').val('');
                        $('#getstate').val('');
                        document.getElementById('errormsg').innerHTML = "Pincode not available";
                        $('#pincode').focus();
                        return false;
                    } else {
                        var getData = $.parseJSON(data);
                        $('#getcity').val(getData.district);
                        $('#getstate').val(getData.state);
                    }
                },
            });
        }
    });
    $("#officepincode").change(function() {
        var officepincode = $('#officepincode').val();
        document.getElementById('officeerrormsg').innerHTML = "";
        if (officepincode == "") {
            $('#getcity').val('');
            $('#getstate').val('');
        } else {
            $.ajax({
                type: 'POST',
                url: "profile/getofficecitystate", //file which read zip code excel file
                data: {
                    'officepincode': officepincode
                },
                success: function(data) {
                    if (data == '') {
                        $('#officecity').val('');
                        $('#officestate').val('');
                        document.getElementById('officeerrormsg').innerHTML = "Pincode not available";
                        $('#officepincode').focus();
                        return false;
                    } else {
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
    function sendgstotp() {
        var gst_no = $('#gst_no').val();
        if (gst_no == '') {
            return false;
        }
        $.ajax({
            url: '<?php echo base_url(); ?>ecomquickkyc/generate_otpgst_post',
            type: "POST",
            data: {
                'gst_no': gst_no
            },
            cache: false,
            success: function(data) {
                if (data) {
                    $("#verifyShow").show();
                    var details = JSON.parse(data);
                    if (details['message'] != undefined) {
                        document.getElementById('message').innerHTML = details['message'];
                    }
                    if (details['message']['gst_no'] != undefined) {
                        document.getElementById('message').innerHTML = details['message']['gst_no'];
                    }

                    document.getElementById('client_id').value = details['client_id'];
                } else {
                    var details = JSON.parse(data);
                    document.getElementById('message').innerHTML = details['message']['gst_no'];
                }
            }
        });
    }

    function verifyotpgst() {
        var otp = $('#otp').val();
        var client_id = $('#client_id').val();
        if (otp == '') {
            return false;
        }
        $.ajax({
            url: '<?php echo base_url(); ?>ecomquickkyc/verifyGst',
            type: "POST",
            data: {
                'otp': otp,
                'client_id': client_id
            },
            cache: false,
            success: function(data) {
                if (data) {
                    $("#gst_detail_show").show();
                    var details = JSON.parse(data);
                    if (details['message'] == false) {
                        document.getElementById('message').innerHTML = "Enter the valid otp number";
                        document.getElementById("gst_no").setAttribute('value', '');
                        document.getElementById("legal_name").setAttribute('value', '');
                        document.getElementById('constitution_of_business').setAttribute('value', '');
                        document.getElementById('taxpayer_type').setAttribute('value', '');
                        document.getElementById("gstin_status").setAttribute('value', '');
                        document.getElementById("gstin_pan_no").setAttribute('value', '');
                        document.getElementById('office_address').innerHTML = '';
                    }              
                    else {
                        document.getElementById("gst_no").setAttribute('value', details['gstin']);
                        document.getElementById("legal_name").setAttribute('value', details['business_name']);
                        document.getElementById('constitution_of_business').setAttribute('value', details['constitution_of_business']);
                        document.getElementById('taxpayer_type').setAttribute('value', details['taxpayer_type']);
                        document.getElementById("gstin_status").setAttribute('value', details['gstin_status']);
                        document.getElementById("gstin_pan_no").setAttribute('value', details['gstin_pan_no']);
                        document.getElementById('office_address').innerHTML = details['address'];
                    }

                } else {
                    var details = JSON.parse(data);
                    document.getElementById('message').innerHTML = "Enter the valid otp number";
                    document.getElementById("gst_no").setAttribute('value', '');
                    document.getElementById("legal_name").setAttribute('value', '');
                    document.getElementById('constitution_of_business').setAttribute('value', '');
                    document.getElementById('taxpayer_type').setAttribute('value', '');
                    document.getElementById("gstin_status").setAttribute('value', '');
                    document.getElementById("gstin_pan_no").setAttribute('value', '');
                    document.getElementById('office_address').innerHTML = '';
                }

            }

        });
    }

    function sendtan() {
        var cmptype = $('#companytype').val();
        var tan_no = $('#tan_no').val();
        if (tan_no == '') {
            return false;
        }
        $.ajax({
            url: '<?php echo base_url(); ?>ecomquickkyc/verifyTanDetails',
            type: "POST",
            data: {
                'tan_no': tan_no
            },
            cache: false,
            success: function(data) {
                if (data) {
                    $("#verify_tan_details").show();
                    var details = JSON.parse(data);

                    if (details['name'] == null) {
                        document.getElementById('tan_message').innerHTML = "Enter the valid Tan number";
                        document.getElementById("full_name_tan").setAttribute('value', '');
                    } else {
                        document.getElementById('tan_message').innerHTML = " ";
                        document.getElementById("full_name_tan").setAttribute('value', details['name']);
                    }
                } else {
                    var details = JSON.parse(data);
                    document.getElementById('message1').innerHTML = details['message'];
                }
            }
        });
    }
</script>
<script>
    $("#gstimage").on("change", function() {
        var file_data = $(this).prop('files')[0];
        var form_data = new FormData();
        form_data.append('gstimage', file_data);
        $.ajax({
            url: 'ecomquickkyc/upload_GST_image',
            type: "POST",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {

                if (data.error)
                    alert(data.error);
                if (data.success) {
                    $("#logo_preview").attr('src', data.success);
                    $("#logo_field_p").val(data.success);
                } else {
                    $("#gst_msg").html(data.message);
                }
            }
        });
    })
</script>

<!-- for state auto select through pincode -->
<script>
    function get_pincode_data(pincode, city_id, state_id) {

        $('.' + state_id).val('');
        $('.' + city_id).val('');
        if (pincode != "") {
            state_id = '.' + state_id;
            city_id = '.' + city_id;

            $.ajax({
                type: 'POST',
                url: "ecomquickkyc/getcitystate", //file which read zip code excel file
                data: {
                    'pincode': pincode
                },
                success: function(data) {
                    if (data == '') {
                        $(city_id).val('');
                        $(city_id).val('');
                        document.getElementById('errormsg').innerHTML = "Pincode not available";
                        $('#pincode').focus();
                        return false;
                    } else {
                        getData = JSON.parse(data);
                        document.getElementById('errormsg').innerHTML = " ";
                        $(city_id).val(getData.district);
                        $(state_id).val(getData.state.toLowerCase());
                    }
                },
            });
        }
    }

    function get_pincode_data1(pincode, city_id, state_id) {

        $('.' + state_id).val('');
        $('.' + city_id).val('');
        if (pincode != "") {
            state_id = '.' + state_id;
            city_id = '.' + city_id;

            $.ajax({
                type: 'POST',
                url: "ecomquickkyc/getcitystate", //file which read zip code excel file
                data: {
                    'pincode': pincode
                },
                success: function(data) {
                    if (data == '') {
                        $(city_id).val('');
                        $(city_id).val('');
                        document.getElementById('officeerrormsg').innerHTML = "Pincode not available";
                        $('#pincode').focus();
                        return false;
                    } else {
                        getData = JSON.parse(data);
                        document.getElementById('officeerrormsg').innerHTML = " ";
                        $(city_id).val(getData.district);
                        $(state_id).val(getData.state.toLowerCase());
                    }
                },
            });
        }
    }

    function filladd() {
        if (filltoo.checked == true) {
            var res_add = document.getElementById("res_add").value;
            var pincode = document.getElementById("pincode1").value;
            var getcity = document.getElementById("getcity").value;
            var getstate = document.getElementById("getstate").value;
            var res_contact = document.getElementById("res_contact").value;


            var copyres_add = res_add;
            var copypincode = pincode;
            var copycity = getcity;
            var copystate = getstate;
            var copyres_contact = res_contact;

            document.getElementById("office_address").value = copyres_add;
            document.getElementById("officepincode1").value = copypincode;
            document.getElementById("officecity").value = copycity;
            document.getElementById("officestate").value = copystate;
            document.getElementById("officephone").value = copyres_contact;
        } else if (filltoo.checked == false) {
            document.getElementById("office_address").value = '';
            document.getElementById("officepincode1").value = '';
            document.getElementById("officecity").value = '';
            document.getElementById("officestate").value = '';
            document.getElementById("officephone").value = '';
        }
    }

    $(".company_form").submit(function(event) {
        event.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: "ecomquickkyc/company_save",
            type: "POST",
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.success) {
                    alert(data.success);

                    setTimeout(function() {
                        window.location.href = "<?php echo base_url('ecomquickkyc/bankDetails'); ?>";
                    }, 2000);
                } else {
                    alert(data.error);
                }
            }
        });
    });
</script>