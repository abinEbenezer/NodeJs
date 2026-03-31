<?php $state_codes = array('01' => 'jammu & kashmir','02' => 'himachal pradesh','03' => 'punjab','04' => 'chandigarh','05' => 'uttarakhand','06' => 'haryana','07' => 'delhi','08' => 'rajasthan','09' => 'uttar pradesh','10' => 'bihar','11' => 'sikkim','12' => 'arunachal pradesh','13' => 'nagaland','14' => 'manipur','15' => 'mizoram','16' => 'tripura','17' => 'meghalaya','18' => 'assam','19' => 'west bengal','20' => 'jharkhand','21' => 'odisha','22' => 'chhattisgarh','23' => 'madhya Pradesh','24' => 'gujarat','25' => 'daman & diu','26' => 'dadra & nagar haveli & daman & diu ','27' => 'maharashtra','29' => 'karnataka',	'30' => 'goa','31' => 'lakshdweep','32' => 'kerala','33' => 'tamil nadu','34' => 'puducherry','35' => 'andaman & nicobar islands','36' => 'telangana','37' => 'andhra pradesh','38' => 'ladakh','96' => 'foreign country','97' => 'other territory'); asort($state_codes);?>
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
	</style>
	<div class="row">
		<div class="col-lg-12 m-b-30">
			<div class="card m-b-30">
				<div class="card-header">
					<div class="card-title">Profile and Company Details</div>
				</div>
				<div class="card-body">
					<ul class="nav nav-tabs tab-line" id="myTab2" role="tablist">
					<li class="nav-item">
					<a class="nav-link active" href="<?php echo base_url('profile');?>">Basic Company Info.</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/cmpaccountdetails');?>">Company Account Info.</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/kycdetails');?>">KYC Details.</a>
					</li>
					<?php if(!empty($profile->is_franchise) && $profile->is_franchise == 'yes') { ?>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/revenue_guarantee_deposit');?>">Guarantee Deposit</a>
					</li>
					<?php } ?>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/agreement');?>">Agreement</a>
					</li>
					</ul>
					<div class="tab-content" id="myTabContent2">
						<div class="tab-pane fade show active" id="line-profile" role="tabpanel" aria-labelledby="profile-tab">
							<form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="form-row">
										<div class="form-group col-md-6">
										<label>Company Name </label>
										<input type="text" disabled name="company_name" class="form-control" value="<?= set_value('company_name', !empty($profile->company_name) ? $profile->company_name : '');?>"/>
										</div>
										<div class="form-group col-md-6">
										<label>Website URL</label>
										<input type="text" name="cmp_url" class="form-control" value="<?= set_value('cmp_url', !empty($profile->cmp_url) ? $profile->cmp_url : '');?>"/>
										</div>
										</div>
										<div class="form-row">
										<div class="form-group col-md-6 required">
										<label class="control-label">Email</label>
										<input type="email" name="cmp_email" class="form-control" value="<?= set_value('cmp_email', !empty($profile->cmp_email) ? $profile->cmp_email : '');?>"/>
										</div>
										<div class="form-group col-md-6 required">
										<label class="control-label">Contact No.</label>
										<input type="text" name="cmp_phone" class="form-control" value="<?= set_value('cmp_phone', !empty($profile->cmp_phone) ? $profile->cmp_phone : '');?>">
										</div>
										</div>
										<div class="form-row">
										<div class="form-group col-md-6 required">
										<label class="control-label">Pan Number</label>
										<input type="text" name="cmp_pan" class="form-control" value="<?= set_value('cmp_pan', !empty($profile->cmp_pan) ? $profile->cmp_pan : '');?>"/>
										</div>
										<div class="form-group col-md-6">
										<label>GST Number</label>
										<input type="text" name="cmp_gstno" class="form-control" value="<?= set_value('cmp_gstno', !empty($profile->cmp_gstno) ? $profile->cmp_gstno : '');?>"/>
										</div>
										</div>
										<div class="form-row">
										<div class="form-group col-md-12 required">
										<label class="control-label">Company Address</label>
										<textarea class="form-control" name="cmp_address"><?= set_value('cmp_address', !empty($profile->cmp_address) ? $profile->cmp_address : '');?></textarea>
										</div>
										</div>
										<div class="form-row">
										<div class="form-group col-md-6 required">
										<label class="control-label">City</label>
										<input type="text" name="cmp_city" class="form-control" value="<?= set_value('cmp_city', !empty($profile->cmp_city) ? $profile->cmp_city : '');?>"/>
										</div>
										<div class="form-group col-md-6 required">
										<label class="control-label">State</label>
										<select name="cmp_state" class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select State</option>
                                        <?php
										foreach ($state_codes as $key => $values) {
											?>
												<option <?php if (!empty($profile->cmp_state) && strtolower($profile->cmp_state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo ucwords($values); ?>"><?php echo ucwords($values); ?></option>
											<?php
											}
                                        ?>
                                    </select>
			
										</div>
										</div>
										<div class="form-row">
										<div class="form-group col-md-6 required">
										<label class="control-label">Pin Code</label>
										<input type="text" name="cmp_pincode" class="form-control" value="<?= set_value('cmp_pincode', !empty($profile->cmp_pincode) ? $profile->cmp_pincode : '');?>"/>
										</div>
										</div>
									</div>
									<div class="col-md-6">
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
										<div class="form-row">
											<div class="form-group col-md-6">
											<label>Upload Your GST</label>
											<div class="input-group mb-3">
											<div class="custom-file">
											<input type="file" class="custom-file-input" name="gstimage" id="gstimage">
											<label class="custom-file-label">Choose file</label>
											</div>
											</div>
											</div>
											<div class="form-group col-md-6">
											<span class="image-box-content">
											<?php if(!empty($profile->cmp_gstimg))
											{
											?>
											<img src="<?php echo (strpos($profile->cmp_gstimg, "amazonaws.com") !== false) ? ($profile->cmp_gstimg) : (base_url() . 'assets/seller_company_gstimages/' . $profile->cmp_gstimg); ?>" width="100" height="100">
											<?php
											}else{
											?>
											<img src="assets/seller_company_gstimages/dummy_img.jpg" id="gst_image" width="100" height="100">
											<?php } ?>
											</span>
											</div>
										</div>
									</div>
									<div class="form-group">
									<button class="btn btn-primary">Save Changes</button>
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
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
	<Script>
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
	
	
	function readURLgst(input)
	{
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#gst_image').attr('src', e.target.result);
			}
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#gstimage").change(function(){
        readURLgst(this);
    });
	
	
	function companychangefunction()
	{
		var value = document.getElementById("companybvalue").value;
		if(value == 'soloproprietorship')
		{
			document.getElementById("soloproprietorship_div").style.display = "block";
			document.getElementById("partnership_div").style.display = "none";
		}
		else if(value == 'partnership')
		{
			document.getElementById("soloproprietorship_div").style.display = "none";
			document.getElementById("partnership_div").style.display = "block";
		}
		else
		{
			document.getElementById("individualrow").style.display = "none";
			document.getElementById("companyrow").style.display = "none";
		}
	}
	</Script>