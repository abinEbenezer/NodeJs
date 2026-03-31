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
					<a class="nav-link" href="<?php echo base_url('profile');?>">Basic Company Info.</a>
					</li>
					<li class="nav-item">
					<a class="nav-link active" href="<?php echo base_url('profile/cmpaccountdetails');?>">Company Account Info.</a>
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
						<div class="tab-pane fade show active" id="line-contact" role="tabpanel" aria-labelledby="line-contact-tab">
							<?php
							if(!empty($bankdetails[0]->cmp_accntholder) && !empty($bankdetails[0]->cmp_accno) && !empty($bankdetails[0]->cmp_bankname) && !empty($bankdetails[0]->cmp_bankbranch) && !empty($bankdetails[0]->cmp_acctype) && !empty($bankdetails[0]->cmp_accifsc))
							{
							?>
							<div class="table-responsive">
							<table class="table table-hover table-sm">
							<thead>
                            <tr>
							<th>Cheque Image</th>
							<th>A/c. Name</th>
							<th>A/c No</th>
							<th>Bank Name</th>
							<th>Branch</th>
							<th>Address</th>
							<th>Acc. Type</th>
							<th>IFSC Code</th>
                            </tr>
							</thead>
							<tbody>
                            <?php
							foreach ($bankdetails as $pr)
							{
                            ?>
								<tr>
								<td>
								<?php
								if(empty($pr->cmp_chequeimg))
								{
								?>
								
								<?php
								}
								else
								{
								?>
								<a style="margin-top: 0%;margin-left: 10%;" href= "<?php echo (strpos($pr->cmp_chequeimg, "amazonaws.com") !== false) ? ($pr->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $pr->cmp_chequeimg); ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
								<?php
								}
								?>
								</td>
								<td><?= $pr->cmp_accntholder; ?></td>
								<td><?= $pr->cmp_accno; ?></td>
								<td><?= $pr->cmp_bankname; ?></td>
								<td><?= $pr->cmp_bankbranch; ?></td>
								<td style="width: 15%;"><?= $pr->cmp_bankaddress; ?></td>
								<td><?= $pr->cmp_acctype; ?></td>
								<td><?= $pr->cmp_accifsc; ?></td>
								</tr>
							<?php
							}
							?>
							</tbody>
							</table>
							</div>
							<?php
							}
							else{
							?>
							<form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="form-row">
										<div class="form-group col-md-6 required">
										<label class="control-label">Account Name</label>
										<input type="text" name="cmp_accntholder" class="form-control" required value="<?= set_value('cmp_accntholder', !empty($profile->cmp_accntholder) ? $profile->cmp_accntholder : '');?>"/>
										</div>
										
										<div class="form-group col-md-6 required">
										<label class="control-label">Account No.</label>
										<input type="text" name="cmp_accno" class="form-control" required value="<?= set_value('cmp_accno', !empty($profile->cmp_accno) ? $profile->cmp_accno : '');?>"/>
										</div>
										</div>
										<div class="form-row">
											<div class="form-group col-md-6 required">
												<label class="control-label">IFSC Code</label>
												<input type="text" name="cmp_accifsc" id="cmp_accifsc" required class="form-control" value="<?= set_value('cmp_accifsc', !empty($profile->cmp_accifsc) ? $profile->cmp_accifsc : '');?>">
												<span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span>
											</div>
											<div class="form-group col-md-6 required">
												<label class="control-label">Bank Name</label>
												<input type="text" name="cmp_bankname" id="cmp_bankname" class="form-control" required value="<?= set_value('cmp_bankname', !empty($profile->cmp_bankname) ? $profile->cmp_bankname : '');?>"/>
											</div>
										</div>

										<div class="form-row">
											<div class="form-group col-md-6 required">
												<label class="control-label">Bank Branch</label>
												<input type="text" name="cmp_bankbranch" id="cmp_bankbranch" class="form-control" required value="<?= set_value('cmp_bankbranch', !empty($profile->cmp_bankbranch) ? $profile->cmp_bankbranch : '');?>"/>
											</div>
											<div class="form-group col-md-6 required">
												<label class="control-label">Bank Address</label>
												<textarea name="cmp_bank_add" id="cmp_bank_add" required class="form-control"></textarea>	
											</div>
										</div>
										
										<div class="form-row">
											<div class="form-group col-md-6 required">
												<label class="control-label">Bank City</label>
												<input type="text" name="cmp_bank_city" id="cmp_bank_city" required class="form-control" value="<?= set_value('cmp_bank_city', !empty($profile->cmp_bank_city) ? $profile->cmp_bank_city : '');?>">
											</div>
											<div class="form-group col-md-6 required">
												<label class="control-label">Bank State</label>
												<input type="text" name="cmp_bank_state" id="cmp_bank_state" class="form-control" required value="<?= set_value('cmp_bank_state', !empty($profile->cmp_bank_state) ? $profile->cmp_bank_state : '');?>"/>
											</div>
										</div>

										<div class="form-row">
											<div class="form-group col-md-12 required">
												<label class="control-label">Account Type</label>
													<select class="form-control" name="bankacctype" required>
														<option id="hidetandcpopup" <?php if ($profile->cmp_acctype == '' || empty($profile->cmp_acctype)) { ?> selected="" <?php } ?> value="">Select Account Type</option>
														<option <?php if ($profile->cmp_acctype == 'Current Account') { ?> selected="" <?php } ?> value="Current Account">Current Account</option>
														<option id="showtandcpopup" <?php if ($profile->cmp_acctype == 'Saving Account') { ?> selected="" <?php } ?> value="Saving Account">Saving Account</option>
													</select>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-row">
											<div class="form-group col-md-6">
											<label>Upload Cancelled Cheque</label>
											<div class="input-group mb-3">
											<div class="custom-file">
											<input type="file" class="custom-file-input" name="chequeimage" id="cancelcheque">
											<label class="custom-file-label">Choose file</label>
											</div>
											</div>
										</div>
									</div>
									<div class="col-md-6" style="padding: 0px;">
										<div class="form-group">
												<span class="image-box-content">
													<?php if(!empty($profile->cmp_chequeimg)){ ?>
													<img src="<?php echo (strpos($pr->cmp_chequeimg, "amazonaws.com") !== false) ? ($pr->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $pr->cmp_chequeimg); ?>" width="100" height="100">
													<?php } else{ ?>
														<img src="assets/seller_company_Cheque/dummy_img.jpg" id="cancel_check_preview" width="100" height="100">
													<?php } ?>
												</span>
											</div>
										</div>
										<div class="form-group">
											<button class="btn btn-primary">Save Changes</button>
										</div>
									</div>
								</div>
							</div>
							</form>
							<?php
							}
							?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
		<script type="text/javascript">
		$("#cmp_accifsc").change(function(){
			var cmp_accifsc = $('#cmp_accifsc').val();
			document.getElementById('errormsg').innerHTML = "";
			if(cmp_accifsc == "")
			{
				$('#cmp_bankname').val('');
				$('#cmp_bankbranch').val('');
				$('#cmp_bank_add').val('');
				$('#cmp_bank_city').val('');
				$('#cmp_bank_state').val('');
			}
			else
			{
				$.ajax({
				type: 'POST',
				url: "profile/getbankdetails", //file which read zip code excel file
				data: { 'cmp_accifsc' : cmp_accifsc },
				success: function(data){
					if(data == ''){
						$('#cmp_bankname').val('');
						$('#cmp_bankbranch').val('');
						$('#cmp_bank_add').val('');
						$('#cmp_bank_city').val('');
						$('#cmp_bank_state').val('');
						document.getElementById('errormsg').innerHTML = "Bank details not get please fill.";
						$('#pincode').focus();
						return false;
					}
					else{
						var getData = $.parseJSON(data);
						$('#cmp_bankname').val(getData.bank_name);
						$('#cmp_bankbranch').val(getData.branch);
						$('#cmp_bank_add').val(getData.address);
						$('#cmp_bank_city').val(getData.city);
						$('#cmp_bank_state').val(getData.state);
					}
				},
				});
			}
		})
		</script>
		<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
		<Script>
			function readURL(input)
			{
				if (input.files && input.files[0]) {
					var reader = new FileReader();
					
					reader.onload = function (e) {
						$('#cancel_check_preview').attr('src', e.target.result);
					}
					
					reader.readAsDataURL(input.files[0]);
				}
			}
			
			$("#cancelcheque").change(function(){
				readURL(this);
			});
		</Script>