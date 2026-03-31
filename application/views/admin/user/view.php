<?php

$is_franchise = ($singleuserdetail[0]->is_franchise == 'yes') ? 1 : 0;
?>
<style>
	.nimbuspost_cmp {
		text-align: center;
		color: #004080;
		font-weight: 600;
	}

	.text_right {
		float: right;
		margin: auto;
	}

	.row_scroll {

		max-height: 300px;
		overflow-y: scroll;
		/* Add the ability to scroll */
	}

	/* Hide scrollbar for Chrome, Safari and Opera */
	.row_scroll::-webkit-scrollbar {
		display: none;
	}

	/* Hide scrollbar for IE and Edge */
	.row_scroll {
		-ms-overflow-style: none;
	}

	.form-group.col-md-4.required .control-label:after {
		content: "*";
		color: red;
		font-weight: bold;
	}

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
</style>
<div class="row">
	<div class="col-md-12">
		<div class="card m-b-30">
			<div class="card-header">
				<div class="row">
					<div class="col-sm-10">
						<h4 class="m-b-0">
							<i class="mdi mdi-checkbox-intermediate"></i> <?php echo $singleuserdetail[0]->fname . ' ' . $singleuserdetail[0]->lname; ?>
						</h4>
					</div>
				</div>
			</div>
			<div class="card-body">
				<?php if(!empty($duplicate_pan_aadhar) && $singleuserdetail[0]->is_franchise=='no'){ ?>
				<div class="row">
					<div class="col-lg-12">
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
							Duplicate Users
							</div>
							<div class="card-body row_scroll">
								<div class="table-responsive">
									<table class="table table-hover table-sm">
										<thead>
											<tr>
												<th> Id</th>
												<th> Seller Name</th>
												<th> Wallet Balance</th>
												<th> Wallet Limit</th>
												<th> Signup  Date</th>
												<th> Pan No.</th>
												<th> AAdhar No.</th>
												<th> Gst</th>
												<th> Duplicate by</th>
											</tr>
										</thead>
										<tbody>
											<?php
											foreach($duplicate_pan_aadhar as $current_key => $value){
												if($singleuserdetail[0]->sellerid != $value->user_id){
												?>
												<tr>
												<td><?php echo $value->user_id;  ?></td>
												<td><?php echo $value->fname. ' '.$value->lname;  ?></td>
												<td><?php echo $value->wallet_balance;  ?></td>
												<td><?php echo $value->wallet_limit;  ?></td>
												<td><?php echo $value->created;  ?></td>
												<td><?php echo $value->cmp_pan;  ?></td>
												<td>
													<?php 
													if($value->document_type == "Aadhar Card"){
													echo $value->kycdoc_id; 
													} ?></td>
												<td><?php echo $value->cmp_gstno;  ?></td>
												<td><?php foreach ($duplicate_pan_aadhar as $search_key => $search_array) {
													if ($search_array->cmp_pan == $value->cmp_pan) {
														if ($search_key == $current_key) {
														echo $pan="Pan Number Duplicate";
														echo "<br>";
														}
														}
														if ($search_array->kycdoc_id == $value->kycdoc_id && $value->document_type == "Aadhar Card") {
															if ($search_key == $current_key && $value->document_type == "Aadhar Card") {
														echo    $aadhar="Aadhar Number Duplicate";
														echo "<br>";
															}
															}
															if(!empty($value->cmp_gstno)){
																if ($search_array->cmp_gstno == $value->cmp_gstno) {
																if ($search_key == $current_key) {
																$gst="Gst Number Duplicate";
																echo $gst;
																echo "<br>";
																}
															}
														}
												}  ?></td>
												</tr>
												<?php }
											}  ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php } ?>
				<div class="row">
					<div class="col-lg-4">
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Seller Details
								<?php if (in_array('users_edit_details', $user_details->permissions)) { ?>
									<i class="mdi mdi-lead-pencil" data-toggle="modal" data-target="#personaldetailsModal" style="float: right;"></i>
								<?php } ?>
							</div><br>
							<div class="list-group list list-group-flush">
								<?php
								if (!empty($singleuserdetail[0]->cmp_logo)) {
								?>
									<div class="text-center">
										<div class="avatar avatar-xl">
											<img class="avatar-img rounded-circle" src="<?php echo (strpos($singleuserdetail[0]->cmp_logo, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_logo) : (base_url() . 'assets/seller_company_logo/' . $singleuserdetail[0]->cmp_logo); ?>">
										</div>
									</div><br>
								<?php
								} else {
								?>
									<div class="text-center">
										<div class="avatar avatar-xl">
											<img class="avatar-img rounded-circle" src="<?php echo base_url(); ?>assets/seller_company_logo/dummy_img.jpg">
										</div>
									</div><br>
								<?php
								}
								?>

								<div class="list-group-item ">
									<strong>Seller Id:</strong>
									<p class="text_right"><?php echo $singleuserdetail[0]->sellerid; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Seller Name:</strong>
									<p class="text_right"><?php echo $singleuserdetail[0]->fname . ' ' . $singleuserdetail[0]->lname; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Company Name:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->company_name); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Company Add:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_address); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>City:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_city); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>State:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_state); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>District:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_distr); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Pin Code:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_pincode); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Pan Number:</strong>
									<?php
									
									if(!empty($singleuserdetail[0]->cmp_pan)){
									?>
									<a href="<?php echo (strpos($singleuserdetail[0]->cmp_pan, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_pan) : (base_url() . 'assets/kyc_document_panimage/'.$singleuserdetail[0]->pancarddocumentimage); ?>" class="text_right" style="margin-left: 15px;color: #0529f5;">View</a>
								<?php } ?>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_pan); ?> 
								</p>
								</div>								
								<div class="list-group-item ">
									<strong>GST Number:</strong>
									<?php
									if(!empty($singleuserdetail[0]->cmp_gstimg)){
									?>
									<a href="<?php echo (strpos($singleuserdetail[0]->cmp_gstimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_gstimg) : (base_url() . 'assets/seller_company_gstimages/' . $singleuserdetail[0]->cmp_gstimg); ?>" class="text_right" style="margin-left: 15px;color: #0529f5;">View</a>
									<?php
									}else{
									?>
									<?php
									}
									?>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cmp_gstno); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Signup Date:</strong>
									<p class="text_right"><?php echo date("j-M-Y", strtotime($singleuserdetail[0]->created)); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Verified Date:</strong>
									<p class="text_right">
										<?php if ($singleuserdetail[0]->verified_date == "0") { ?>
											<?php echo ""; ?>
										<?php } else { ?>
											<?php echo date("j-M-Y", $singleuserdetail[0]->verified_date); ?>
										<?php
										}
										?>
									</p>
								</div>
								<div class="list-group-item">
									<strong>Account Manager:</strong>
									<p class="text_right">
										<?php echo $singleuserdetail[0]->manager_fname . ' ' . $singleuserdetail[0]->manager_lname; ?>
									</p>
								</div>
								<div class="list-group-item">
									<strong>Sales Person:</strong>
									<p class="text_right">
										<?php echo $singleuserdetail[0]->sale_fname . ' ' . $singleuserdetail[0]->sale_lname; ?>
									</p>
								</div>
								<div class="list-group-item">
									<strong>Lead Source:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->lead_source); ?></p>
								</div>
								<div class="list-group-item">
									<strong>Monthly Shipment:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->shipping_volume); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Refered By:</strong>
									<p class="text_right">
										<?php
										if ($singleuserdetail[0]->referral_id == "0") {
											echo "Self Signup";
										} else {
											echo $referral_name[0]->referral_fname . ' ' . $referral_name[0]->referral_lname;
										}
										?>
									</p>
								</div>
								<div class="list-group-item ">
									<strong>Email:</strong>
									<p class="text_right"><?php echo $singleuserdetail[0]->email; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Contact No:</strong>
									<p class="text_right"><?php echo $singleuserdetail[0]->phone; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Company Email:</strong>
									<p class="text_right"><?php echo $singleuserdetail[0]->cmp_email; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Company Contact:</strong>
									<p class="text_right"><?php echo $singleuserdetail[0]->cmp_phone; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Current Plan:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->pricing_plan); ?></p>
								</div>
								<?php if($is_franchise) { ?>
								<div class="list-group-item ">
									<strong>Current Cargo Plan:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->cargo_pricing_plan); ?></p>
								</div>
								<?php } ?>

								<?php if($is_franchise) { ?>
								<div class="list-group-item ">
									<strong>Current Franchise Plan:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->franchise_pricing_plan); ?></p>
								</div>
								<?php } ?>
								<div class="list-group-item ">
									<strong>Current Balance</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->wallet_balance); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Advance Amount Limit:</strong>
									<p class="text_right"><?php echo ucwords($singleuserdetail[0]->wallet_limit); ?></p>
								</div>
							</div>
						</div>						
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Xpressbees Employee Code
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Employee Code</strong>
									<?php
									if (!empty($singleuserdetail[0]->xb_empcode)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst($singleuserdetail[0]->xb_empcode) . '</span>';
									}
									?>
									<br>
								</div>								
							</div>
						</div>
					</div>

					<div class="col-sm-4">
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Bank Details
								<?php if (in_array('users_bank_details', $user_details->permissions)) { ?>
									<i class="mdi mdi-lead-pencil" data-toggle="modal" data-target="#bankdetailsModal" style="float: right;"></i>
								<?php } ?>
							</div><br>
							<div class="list-group list list-group-flush">
								<?php
								if (!empty($singleuserdetail[0]->cmp_chequeimg))
								{
								?>
									<div class="text-center">
										<div class="avatar avatar-xl" style="height:35px !important;">
										<a class="btn btn-success btn-sm" href="<?php echo (strpos($singleuserdetail[0]->cmp_chequeimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $singleuserdetail[0]->cmp_chequeimg); ?>" target="_blank">View</a>
										</div>
									</div>
								<?php
								}
								else 
								{
								?>
									<div class="text-center">
										<div class="avatar avatar-xl">
											<img class="img-fluid img-thumbnail" src="<?php echo base_url(); ?>assets/seller_company_logo/dummy_img.jpg">
										</div>
									</div><br>
								<?php
								}
								?>
								<div class="list-group-item ">
									<strong>Account Name:</strong>
									<p class="text_right"><?= ucwords($singleuserdetail[0]->cmp_accntholder); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Account No:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_accno; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Bank Name:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_bankname; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Bank Branch:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_bankbranch; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Account Type:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_acctype; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>IFSC Code:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_accifsc; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Bank State:</strong>
									<p class="text_right"><?= ucwords($singleuserdetail[0]->cmp_bank_state); ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Bank City:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_bank_city; ?></p>
								</div>
								<div class="list-group-item ">
									<strong>Bank Address:</strong>
									<p class="text_right"><?= $singleuserdetail[0]->cmp_bank_add; ?></p>
								</div>
							</div>
						</div>

						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Agreement Accpeted
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Download Status</strong><br>
									<?php
									if ($singleuserdetail[0]->agreement_status == '0') {
									?>
									<p style="color:#8b0001;">Seller Not Accept The Agreement</p>
									<?php
									}else{
									?>
									<!-- <a target="_blanks" href="<?php echo base_url();?>assets/company_agreement/<?php echo $singleuserdetail[0]->agreement_url;?>" class="btn btn-outline-dark btn-sm">Download</a> -->
									<a target="_blanks" href="<?php echo $singleuserdetail[0]->agreement_url;?>" class="btn btn-outline-dark btn-sm">Download</a>
									<?php
									}
									?>
								</div>
							</div>
						</div>

						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Remarks
							</div>
							<div class="card-body">
								<blockquote class="trello-card"><a href="<?= $trello_card_url;?>"></a></blockquote>
								<script src="https://p.trellocdn.com/embed.min.js"></script>
							</div>
						</div>


						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Current Plan
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Plan</strong>
									<?php
									if (!empty($singleuserdetail[0]->pricing_plan)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst($singleuserdetail[0]->pricing_plan) . '</span>';
									}
									?>
									<br><br>
								</div>
								<?php if (in_array('users_pricing_plan', $user_details->permissions)) { ?>
									<div class="list-group-item ">
										<form method="post" class="seller_plan_form">
											<?php
											if (!empty($singleuserdetail[0]->sellerid)) {
											?>
												<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid; ?>">
											<?php
											}
											?>
											<?php // pr(array_reverse($planes));?>
											<select name="planname" class="form-control">
												<?php foreach(array_reverse($planes) as $plane){?>
														<option <?php if ($singleuserdetail[0]->pricing_plan == $plane->plan_name) { ?> selected <?php } ?> value="<?=$plane->plan_name;?>"><?=$plane->plan_name;?></option>
												<?php }?>
													

											</select><br>
											<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
												<button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
											</div>
										</form>
									</div>
								<?php } ?>
							</div>
						</div>

						<?php if($is_franchise) { ?>
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Current Cargo Plan
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Plan</strong>
									<?php
									if (!empty($singleuserdetail[0]->cargo_pricing_plan)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst($singleuserdetail[0]->cargo_pricing_plan) . '</span>';
									}
									?>
									<br><br>
								</div>
								<?php if (in_array('cargo_users_pricing_plan', $user_details->permissions)) { ?>
									<div class="list-group-item ">
										<form method="post" class="seller_cargo_plan_form">
											<?php if (!empty($singleuserdetail[0]->sellerid)) { ?>
											<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid; ?>">
											<?php } ?>
											<select name="cargoplanname" class="form-control">
											<?php if(!empty($cargoplans)) { foreach(array_reverse($cargoplans) as $plane) { ?>
												<option <?php if ($singleuserdetail[0]->cargo_pricing_plan == $plane->plan_name) { ?> selected <?php } ?> value="<?= $plane->plan_name; ?>"><?= $plane->plan_name; ?></option>
											<?php } } ?>
											</select><br>
											<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
												<button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
											</div>
										</form>
									</div>
								<?php } ?>
							</div>
						</div>
						<?php } ?>


						<?php if($is_franchise) { ?>
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Current Franchise Plan
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Plan</strong>
									<?php
									if (!empty($singleuserdetail[0]->franchise_pricing_plan)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst($singleuserdetail[0]->franchise_pricing_plan) . '</span>';
									}
									?>
									<br><br>
								</div>
								<?php if (in_array('franchise_users_pricing_plan', $user_details->permissions)) { ?>
									<div class="list-group-item ">
										<form method="post" class="seller_franchise_plan_form">
											<?php if (!empty($singleuserdetail[0]->sellerid)) { ?>
											<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid; ?>">
											<?php } ?>
											<select name="cargoplanname" class="form-control">
											<?php if(!empty($franchiseplans)) { foreach(array_reverse($franchiseplans) as $plane) { ?>
												<option <?php if ($singleuserdetail[0]->franchise_pricing_plan == $plane->plan_name) { ?> selected <?php } ?> value="<?= $plane->plan_name; ?>"><?= $plane->plan_name; ?></option>
											<?php } } ?>
											</select><br>
											<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
												<button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
											</div>
										</form>
									</div>
								<?php } ?>
							</div>
						</div>
						<?php } ?>

						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								User Settings
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Projected Shipments</strong>
									<?php
									if (!empty($singleuserdetail[0]->projected_shipments)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst($singleuserdetail[0]->projected_shipments) . '</span>';
									}
									?>
									<br><br>
									<strong>NDR Action Type</strong>
									<?php
									if (!empty($singleuserdetail[0]->ndr_action_type)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst($singleuserdetail[0]->ndr_action_type) . '</span>';
									}
									?>
									<br><br>
								</div>
								<?php /* if (in_array('users_settings', $user_details->permissions)) { */ ?>
								<div class="list-group-item ">
									<form method="post" id="FormId">
										<?php
										if (!empty($singleuserdetail[0]->sellerid)) {
										?>
											<input type="hidden" name="seller_id" id="seller_id" value="<?= $singleuserdetail[0]->sellerid; ?>">
										<?php
										}
										?>
										<input type="text" name="projected_shipments" class="form-control" placeholder="Projected Shipments" value="<?php if (!empty($singleuserdetail[0]->projected_shipments)) { echo $singleuserdetail[0]->projected_shipments; } ?>">
										<br>
										<select name="ndr_action_type" class="form-control">
											<option value="">Select NDR Type</option>
											<option <?php if ($singleuserdetail[0]->ndr_action_type == 'fake') { ?> selected <?php } ?> value="fake">Fake</option>
											<option <?php if ($singleuserdetail[0]->ndr_action_type == 'genuine') { ?> selected <?php } ?> value="genuine">Genuine</option>

										</select><br>
										<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
											<button type="submit" id="user_seting_form" class="btn btn-outline-dark btn-sm">Submit</button>
										</div>
									</form>
								</div>
								<?php // } 
								?>
							</div>
						</div>

						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Referred By
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item">
									<form method="post" action="<?php echo base_url(); ?>admin/users/referral_ids/<?php echo $singleuserdetail[0]->sellerid; ?>">
										<select required name="referralid" class="form-control js-select2" style="width: 100% !important;">
											<option value="">Select Seller</option>
											<?php
											foreach ($users as $values) {
											?>
												<option value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
											<?php
											}
											?>
										</select>
										<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
											<button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
										</div>
									</form>
								</div>
							</div>
						</div>

					</div>

					<div class="col-sm-4">
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								KYC Details
								<?php if (in_array('users_kyc_details', $user_details->permissions)) { ?>
									<i class="mdi mdi-lead-pencil" data-toggle="modal" data-target="#KYCdetailsModal" style="float: right;"></i>
								<?php } ?>
							</div><br>
							<?php
							if (
								$singleuserdetail[0]->companytype == 'Private Limited Company' ||
								$singleuserdetail[0]->companytype == 'Partnership' ||
								$singleuserdetail[0]->companytype == 'Limited Liability Partnership' ||
								$singleuserdetail[0]->companytype == 'Public Limited Company'
							) {
							?>
								<div class="list-group list list-group-flush">
									<div class="list-group-item ">
										<strong>Company Type:</strong>
										<p class="text_right"><?= ucwords($singleuserdetail[0]->companytype); ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Pan Card Name:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->cmppanname; ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Pan Card No:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->cmppanno; ?></p>
									</div>
									<br>
									<?php
									if (!empty($singleuserdetail[0]->pancarddocumentimage)) {
									?>
										<div class="text-center">
											<div class="avatar avatar-xl" style="height:35px !important;">
											<a class="btn btn-success btn-sm" href="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" target="_blank">View</a>
											</div>
										</div>
									<?php
									} else {
									?>
										<div class="text-center">
											<div class="avatar avatar-xl">
												<img class="avatar-img rounded-circle" src="<?php echo base_url(); ?>assets/seller_company_logo/dummy_img.jpg">
											</div>
										</div><br>
									<?php
									}
									?>
									<div>
										<strong style="text-align: center;display: block;background: green;color: #fff;margin: 10px;">Second Details</strong>
									</div>

									<div class="list-group-item">
										<strong>Document Type:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->document_type; ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Document Id:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->kycdoc_id; ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Document Name:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->kycdoc_name; ?></p>
									</div>
									<br>
									<div class="text-center">
										<div class="avatar avatar-xl">
											<a class="btn btn-success btn-sm" href="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage);?>" target="_blank">View</a>
										</div>
									</div>
								</div>
							<?php
							} else {
							?>
								<div class="list-group list list-group-flush">

									<?php
									if (!empty($singleuserdetail[0]->documentimage)) {
									?>
										<div class="text-center">
											<div class="avatar avatar-xl">
											<a class="btn btn-success btn-sm" href="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" target="_blank">View</a>
											</div>
										</div>
									<?php
									} else {
									?>
										<div class="text-center">
											<div class="avatar avatar-xl">
												<img class="avatar-img rounded-circle" src="<?php echo base_url(); ?>assets/seller_company_logo/dummy_img.jpg">
											</div>
										</div><br>
									<?php
									}
									?>
									<div class="list-group-item ">
										<strong>Company Type:</strong>
										<p class="text_right"><?= ucwords($singleuserdetail[0]->companytype); ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Document Type:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->document_type; ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Document Id:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->kycdoc_id; ?></p>
									</div>
									<div class="list-group-item ">
										<strong>Document Name:</strong>
										<p class="text_right"><?= $singleuserdetail[0]->kycdoc_name; ?></p>
									</div>
								</div>
							<?php
							}
							?>
						</div>
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Notes
								<?php //if (in_array('users_kyc_details', $user_details->permissions)) { 
								?>
								<a href="#" style="float: right;" data-toggle="modal" data-target="#NotedetailsModal" class="btn btn-sm btn-info"><i class="mdi mdi-plus"></i></a>

								<?php //} 
								?>
							</div>
							<br>
							<?php if (!empty($notes)) { ?>
								<div class="list-group list list-group-flush" style="height: 200px; overflow-y: scroll;">

									<?php
									foreach ($notes as $key => $value) {
									?>
										<div class="list-group-item ">
											<strong><?php echo ucfirst($value->category_issue); ?></strong> <span style="float: right;font-size: 10px;font-weight:bold; text-align:right;">Post by :<?php echo ucfirst($value->fname . ' ' . $value->lname); ?> <br><?php echo date("j-M-Y h:i:s", $value->created); ?></span><br>
											<p style="padding-left:5px;"><?php echo html_entity_decode($value->remarks); ?></p>


										</div>
									<?php
									} ?>

								</div> <?php } else { ?>
								<div class="list-group-item ">
									<a href="#" style="float:initial;font-size:10px;font-weight:bold; margin-left:160px;" data-toggle="modal" data-target="#NotedetailsModal" class="btn btn-sm btn-info">ADD NOTES</a>
								</div>
							<?php } ?>
						</div>
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Referrial Details
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item ">
									<strong>Current Status</strong>
									<?php
									if ($singleuserdetail[0]->can_refer == '1') {
									?>
										<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">Enabled</span>
									<?php
									} else {
									?>
										<span style="float: right;color: #f2545b;font-size: 14px;font-weight: bold;">Disabled</span>
									<?php
									}
									?>
									<br><br>
									<?php if (in_array('users_referral_details', $user_details->permissions)) { ?>
										<?php
										if ($singleuserdetail[0]->can_refer == '0' && $singleuserdetail[0]->cod == null && $singleuserdetail[0]->prepaid == null) {
										?>
											<a href="#" data-toggle="modal" data-target="#enable_model" class="btn btn-outline-dark btn-sm">Enable</a>
										<?php
										} elseif ($singleuserdetail[0]->can_refer == '1' && $singleuserdetail[0]->cod != null && $singleuserdetail[0]->prepaid != null) {
										?>
											<span>COD Price: <?php echo $singleuserdetail[0]->cod; ?></span><br>
											<span>Prepaid Price: <?php echo $singleuserdetail[0]->prepaid; ?></span><br><br>
											<a href="#" data-toggle="modal" data-target="#update_model" class="btn btn-outline-dark btn-sm">Update</a>
											<a href="<?php echo base_url('admin/users/disablesellerreferrial/' . $singleuserdetail[0]->sellerid); ?>" class="btn btn-outline-dark btn-sm">Disable</a>
										<?php
										} elseif ($singleuserdetail[0]->can_refer == '1' && $singleuserdetail[0]->cod == null && $singleuserdetail[0]->prepaid == null) {
										?>
											<span>COD Price: <?php echo $singleuserdetail[0]->cod; ?></span><br>
											<span>Prepaid Price: <?php echo $singleuserdetail[0]->prepaid; ?></span><br><br>
											<a href="#" data-toggle="modal" data-target="#update_model" class="btn btn-outline-dark btn-sm">Update</a>
											<a href="<?php echo base_url('admin/users/disablesellerreferrial/' . $singleuserdetail[0]->sellerid); ?>" class="btn btn-outline-dark btn-sm">Disable</a>
										<?php
										} else {
										?>
											<span>COD Price: <?php echo $singleuserdetail[0]->cod; ?></span><br>
											<span>Prepaid Price: <?php echo $singleuserdetail[0]->prepaid; ?></span><br><br>
											<a href="#" data-toggle="modal" data-target="#update_model" class="btn btn-outline-dark btn-sm">Update</a>
											<a href="<?php echo base_url('admin/users/enablesellerreferrial/' . $singleuserdetail[0]->sellerid); ?>" class="btn btn-outline-dark btn-sm">Enable</a>
										<?php
										}
										?>
									<?php } ?>
								</div>
							</div>
						</div>
						<!---->
						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Remittance
							</div><br>
							<div class="list-group list list-group-flush">

								<div class="list-group-item ">
									<strong>Remittance Cycle</strong>
									<?php
									if (!empty($singleuserdetail[0]->remittance_cycle)) {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">T+' . $singleuserdetail[0]->remittance_cycle . '</span>';
									}
									?>
									<br><br>
									<strong>Remittance On Hold</strong>
									<?php
									echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . $singleuserdetail[0]->remittance_on_hold_amount . '</span>';
									?>
									<br><br>
									<strong>Remittance Freeze</strong>
									<?php
									$freeze = !empty($singleuserdetail[0]->freeze_remittance) ? $singleuserdetail[0]->freeze_remittance : '0';
									if ($freeze == '0') {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">No</span>';
									} else {
										echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">Yes</span>';
									}
									?>
									<br><br>

								</div>
								<?php if (in_array('users_remittance_cycle', $user_details->permissions)) { ?>
									<div class="list-group-item ">

										<form method="post" action="<?php echo base_url(); ?>admin/users/freeze_remittance/<?php echo $singleuserdetail[0]->sellerid; ?>">
											<div class="form-group">
												<div class="custom-control custom-checkbox custom-control-inline">
													<?= form_checkbox('freeze_remittance', '1', set_value('freeze_remittance', (isset($singleuserdetail[0]->freeze_remittance) && $singleuserdetail[0]->freeze_remittance == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
													<label class="custom-control-label" for="customCheckDisabled1">Freeze Remittance</label>
												</div><br><br>

												<strong>Remittance Cycle:</strong>
												<select name="remittance_cycle" class="form-control">
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '1') { ?> selected <?php } ?> value="1">T+1</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '2') { ?> selected <?php } ?> value="2">T+2</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '3') { ?> selected <?php } ?> value="3">T+3</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '4') { ?> selected <?php } ?> value="4">T+4</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '5') { ?> selected <?php } ?> value="5">T+5</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '6') { ?> selected <?php } ?> value="6">T+6</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '7') { ?> selected <?php } ?> value="7">T+7</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '8') { ?> selected <?php } ?> value="8">T+8</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '9') { ?> selected <?php } ?> value="9">T+9</option>
													<option <?php if ($singleuserdetail[0]->remittance_cycle == '10') { ?> selected <?php } ?> value="10">T+10</option>
												</select>
												<div class="col-sm-2" style="margin-left: -14px;margin-top: 10px;">
													<button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
												</div>
											</div>
										</form>
									</div>
								<?php } ?>
							</div>
						</div>

						<!---->

						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Wallet Limit
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item">
									<strong>Limit</strong>
									<?php
									echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . set_value('wallet_limit', !empty($singleuserdetail[0]->wallet_limit) ? $singleuserdetail[0]->wallet_limit : '0') . '</span>';
									?>
									<br><br>
								</div>
								<?php if (in_array('users_wallet_limit', $user_details->permissions)) { ?>
									<div class="list-group-item">
										<form method="post" action="<?php echo base_url(); ?>admin/users/wallet_limit/<?php echo $singleuserdetail[0]->sellerid; ?>">
											<strong>Add Limit:</strong>
											<div class="form-group">
												<input type="text" name="wallet_limit" required="" class="form-control" placeholder="Enter Limit Amount" value="<?= set_value('wallet_limit', !empty($singleuserdetail[0]->wallet_limit) ? $singleuserdetail[0]->wallet_limit : '0'); ?>" />
											</div>
											<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
												<button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
											</div>
										</form>
									</div>
								<?php } ?>
							</div>
						</div>

						<div class="card m-b-30">
							<div class="card-header bg-dark text-white">
								Support Services
							</div><br>
							<div class="list-group list list-group-flush">
								<div class="list-group-item">
									<strong>Support Category</strong>
									<?php
									echo '<span style="float: right;color: #00cc99;font-size: 14px;font-weight: bold;">' . ucfirst(set_value('support_category', !empty($singleuserdetail[0]->support_category) ? $singleuserdetail[0]->support_category : '')) . '</span>';
									?>
									<br><br>
								</div>
								<?php /* if (in_array('users_support_type', $user_details->permissions)) {*/ ?>
								<form method="post" id="FormId_support_category">
									<div class="list-group-item">

										<?php if (!empty($singleuserdetail[0]->sellerid)) { ?>
											<input type="hidden" name="seller_id" id="seller_id" value="<?= $singleuserdetail[0]->sellerid; ?>">
										<?php } ?>

										<div class="form-group">
											<select name="support_category" class="form-control">
												<option value="">Support Category</option>
												<option <?php if ($singleuserdetail[0]->support_category == 'silver') { ?> selected <?php } ?> value="silver">Silver</option>
												<option <?php if ($singleuserdetail[0]->support_category == 'gold') { ?> selected <?php } ?> value="gold">Gold</option>
												<option <?php if ($singleuserdetail[0]->support_category == 'platinum') { ?> selected <?php } ?> value="platinum">Platinum</option>
												<option <?php if ($singleuserdetail[0]->support_category == 'diamond') { ?> selected <?php } ?> value="diamond">Diamond</option>
											</select><br>
										</div>
										<div class="col-sm-2" style="margin-top: 10px;float: right;padding: 0px !important;">
											<button type="submit" id="user_support_form" class="btn btn-outline-dark btn-sm">Submit</button>
										</div>

									</div>
								</form>
								<?php //} 
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-lg-12 m-b-30">
		<!--card begins-->
		<div class="card m-b-30">
			<div class="card-body">
				<ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" id="home-tab-z" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Remittance</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="profile-tab-z" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Channel</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="contact-tab-z" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Warehouse</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="employee-tab-z" data-toggle="tab" href="#employee" role="tab" aria-controls="employee" aria-selected="false">Employee</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="recharge-tab-z" data-toggle="tab" href="#recharge" role="tab" aria-controls="recharge" aria-selected="false">Recharge</a>
					</li>
				</ul>
				<div class="tab-content" id="myTabContent1">
					<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
							<div class="card">
								<div class="card-header">
									<h6>Remittance List</h6>
								</div>
								<div class="card-body row_scroll">
									<div class="table-responsive">
										<table class="table table-hover table-sm">
											<thead>
												<tr>
													<th>Rm Id</th>
													<th>COD AMOUNT</th>
													<th>CREATED</th>
													<th>PAID</th>
													<th>FREIGHT DEDUCTIONS</th>
													<th>REMITTANCE AMOUNT</th>
													<th>PAYMENT DATE</th>
													<th>UTR NO.</th>
													<th>Download</th>
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($total_remittance)) {
													foreach ($total_remittance as $tr) {
												?>
														<tr>
															<td><?= $tr->id; ?></td>
															<td>&#8377;<?= round($tr->amount, 2); ?></td>
															<td><?= date('M d, Y', $tr->created); ?></td>
															<td><?= ($tr->paid == '1') ? 'Yes' : 'No'; ?></td>
															<td>&#8377;<?= !empty($tr->freight_deductions) ? round($tr->freight_deductions, 2) : '0'; ?></td>
															<td>&#8377;<?= !empty($tr->remittance_amount) ? round($tr->remittance_amount, 2) : '0'; ?></td>
															<td><?= !empty($tr->payment_date) ? date('M d, Y', $tr->payment_date) : ''; ?></td>
															<td><?= $tr->utr_number; ?></td>
															<td><a href="admin/remittance/exportRemittanceAWB/<?= $tr->id; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>
														</tr>
													<?php
													}
												} else {
													?>
													<tr>
														<td colspan="4">No Records found</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
							<div class="card">
								<div class="card-header">
									<h6>Channel List</h6>
								</div>
								<div class="card-body row_scroll">
									<div class="table-responsive">
										<table class="table table-hover table-sm">
											<thead>
												<tr>
													<th>Channel Image</th>
													<th>Channel Name</th>
													<th>Store Name</th>
													<th>Created Date</th>
													<th>Update Date</th>
													<th>Auto Fullfill</th>
													<th>Auto Cancel</th>
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($channels)) {
													foreach ($channels as $channel) {
												?>
														<tr>
															<td>
																<div class="avatar avatar-sm ">
																	<?php
																	switch (strtolower($channel->channel)) {
																		case 'storehippo':
																			echo '<img src="assets/channel_icons/storehippo.png" class="avatar-img avatar-sm rounded-circle" alt="">';
																			break;
																		case 'shopify':
																			echo '<img src="assets/channel_icons/shopify.jpg" class="avatar-img avatar-sm rounded-circle" alt="">';
																			break;
																		case 'magento2':
																			echo '<img src="assets/channel_icons/magento.png" class="avatar-img avatar-sm rounded-circle" alt="">';
																			break;
																		case 'woocommerce':
																			echo '<img src="assets/channel_icons/woocommerce.png" class="avatar-img avatar-sm rounded-circle" alt="">';
																			break;
																	}
																	?>
																</div>
															</td>
															<td><?= ucfirst($channel->channel); ?></td>
															<td><?= ucfirst($channel->channel_name); ?></td>
															<td><?= date("Y-m-d H:i:s", $channel->created); ?></td>
															<td><?= date("Y-m-d H:i:s", $channel->modified); ?></td>
															<td><?= ($channel->auto_fulfill == '1') ? 'Yes' : 'No'; ?></td>
															<td><?= ($channel->auto_cancel == '1') ? 'Yes' : 'No'; ?></td>
														</tr>
													<?php
													}
												} else {
													?>
													<tr>
														<td colspan="4">No Records found</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
							<div class="card">
								<div class="card-header">
									<h6>Warehouse List</h6>
								</div>
								<div class="card-body row_scroll">
									<div class="table-responsive">
										<table class="table table-hover table-sm">
											<thead>
												<tr>
													<th>Name</th>
													<th>Warehouse</th>
													<th>Contact</th>
													<th>Email</th>
													<th>Address</th>
													<th>GST</th>
													<th>Label Hide</th>
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($userwarehosuedetail)) {
													foreach ($userwarehosuedetail as $wh) {
												?>
														<tr>
															<td><?= ucfirst($wh->name); ?></td>
															<td><?= ucfirst($wh->contact_name); ?></td>
															<td><?= ucfirst($wh->phone); ?></td>
															<td><?= ucfirst($wh->email); ?></td>
															<td><?= ucfirst($wh->address_1 . ' ' . $wh->address_2 . '<br>' . $wh->city . '<br>' . $wh->state . '<br>' . $wh->zip); ?></td>
															<td><?= ucfirst($wh->gst_number); ?></td>
															<td>
																<?php
																if ($wh->hide_label_address == '0') {
																	echo "No";
																} else {
																	echo "Yes";
																}
																?>
															</td>
														</tr>
													<?php
													}
												} else {
													?>
													<tr>
														<td colspan="4">No Records found</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>



					<div class="tab-pane fade" id="employee" role="tabpanel" aria-labelledby="employee-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
							<div class="card">
								<div class="card-header">
									<h6>Employee List</h6>
								</div>
								<div class="card-body row_scroll">
									<div class="table-responsive">
										<table class="table table-hover table-sm">
											<thead>
												<tr>
													<th>Employees Name</th>
													<th>Email</th>
													<th>Permission List</th>
													<th>Created Date</th>
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($employees)) {
													foreach ($employees as $emp) {
												?>
														<tr>
															<td><?= ucwords($emp->fname); ?></td>
															<td><?= $emp->email; ?></td>
															<td><?= $emp->permissions; ?></td>
															<td><?= date("j-M-Y", strtotime($emp->created)); ?></td>
														</tr>
													<?php
													}
												} else {
													?>
													<tr>
														<td colspan="4">No Records found</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="tab-pane fade" id="recharge" role="tabpanel" aria-labelledby="recharge-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
							<div class="card">
								<div class="card-header">
									<h6>Recharge List</h6>
								</div>
								<div class="card-body row_scroll">
									<div class="table-responsive">
										<table class="table table-hover table-sm">
											<thead>
												<tr>
													<th>Date</th>
													<th>Transaction Id's</th>
													<th>Credit</th>
													<th>Debit</th>
													<th>Description</th>
												</tr>
											</thead>
											<tbody>
												<?php
												if (!empty($rechargelogdetails)) {
													$i = 1;
													foreach ($rechargelogdetails as $his) {
												?>
														<tr>
															<td><?= (!empty($his->created)) ? date('M d, Y H:i', $his->created) : ''; ?></td>
															<td><?= $his->id; ?></td>
															<td>&#8377;<?= ($his->type == 'credit') ? round($his->amount, 2) : '0.00'; ?></td>
															<td>&#8377;<?= ($his->type == 'debit') ? round($his->amount, 2) : '0.00'; ?></td>
															<td><?= ucwords($his->notes); ?></td>
														</tr>
													<?php
														$i++;
													}
												} else {
													?>
													<tr>
														<td colspan="5" class="text-center">No Records Found</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
		<!--card ends-->
	</div>
	<!--Referrial Popup code start here-->
	<div class="modal fade modal-slide-right " id="enable_model" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document" style="width: 415px !important;">
			<div class="modal-content" style="height:auto;">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Referrial Form</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form method="post" action="<?= base_url('admin/users/referralform/' . $singleuserdetail[0]->sellerid); ?>">
						<?php include VIEWPATH . 'admin/user/form_pages/Referrial_form.php'; ?>
					</form>
				</div>
			</div>
		</div>
	</div>


	<div class="modal fade modal-slide-right " id="update_model" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document" style="width: 415px !important;">
			<div class="modal-content" style="height:auto;">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Referrial Form</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form method="post" action="<?= base_url('admin/users/referralupdateform/' . $singleuserdetail[0]->sellerid); ?>">
						<?php include VIEWPATH . 'admin/user/form_pages/update_referrial_form.php'; ?>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!--Referrial Popup code stop here-->


	<!--Edit Personal Details Popup Start here-->
	<div class="modal fade bd-example-modal-lg show" id="personaldetailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none; padding-right: 17px;" aria-modal="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Personal Details</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<form method="post" class="edit_personal_form" id="edit_personal_form">
					<?php include VIEWPATH . 'admin/user/form_pages/edit_seller_personal.php'; ?>
				</form>
			</div>
		</div>
	</div>
	<!--Edit Personal Details Popup Stop here-->

	<!--Edit Bank Details Popup Start here-->
	<div class="modal fade bd-example-modal-lg show" id="bankdetailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none; padding-right: 17px;" aria-modal="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Bank Details</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<form method="post" class="edit_seller_bankdetails" enctype="multipart/form-data">
					<?php include VIEWPATH . 'admin/user/form_pages/edit_seller_bank.php'; ?>
				</form>
			</div>
		</div>
	</div>
	<!--Edit Bank Details Popup Stop here-->

	<!--Edit KYC Details Popup Start here-->
	<div class="modal fade bd-example-modal-lg show" id="KYCdetailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none; padding-right: 17px;" aria-modal="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">KYC Details</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				</div>
				<form method="post" class="edit_seller_kycdetails" enctype="multipart/form-data">
					<?php include VIEWPATH . 'admin/user/form_pages/edit_seller_kyc.php'; ?>
				</form>
			</div>
		</div>
	</div>
	<!--Edit KYC Details Popup Stop here-->


	<!--Edit Notes Details Popup Start here-->

	<div class="modal fade bd-example-modal-md show" id="NotedetailsModal" role="dialog" aria-labelledby="exampleModalLabel" style="display: none; padding-right: 17px;" aria-modal="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Notes</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<form method="post" class="edit_notesdetails" enctype="multipart/form-data">
					<?php include VIEWPATH . 'admin/user/form_pages/notes.php'; ?>
				</form>
			</div>
		</div>
	</div>

	<!--Edit Notes Details Popup Stop here-->
	<script>
		$('#companytype').change(function() {
			var cmpvalue = $(this).val();
			if (cmpvalue == "Sole Proprietorship") {
				$("#soleproprietorship").show();
				$("#partnership").hide();
			} else if (cmpvalue == "Partnership" || cmpvalue == "Limited Liability Partnership" || cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company") {
				$("#soleproprietorship").hide();
				$("#partnership").show();
			} else {
				$("#soleproprietorship").hide();
				$("#partnership").hide();
			}
		})

		$(document).on("keyup", "#remarktextarea", function(event) {
			var tval = $('#remarktextarea').val(),
				tlength = tval.length,
				set = 300,
				remain = parseInt(set - tlength);
			$('.countdown').text(remain);
			if (remain <= 0 && e.which !== 0 && e.charCode !== 0) {
				$('#remarktextarea').val((tval).substring(0, tlength - 1))
			}
		});
	</script>
</div>