<style>
	/*th {
		text-align: center;
	}

	td {
		text-align: center;
	}*/
</style>
<div class="row">
	<div class="col-lg-12">
		<div class="card m-b-30">
			<div class="card-header">
				<div class="row">
					<div class="col-sm-2">
						<h6 class="m-b-0">
							<i class="mdi mdi-checkbox-intermediate"></i> Franchise User List
						</h6>
					</div>
					<div class="col-sm-2">
						<div class="row clear_fix">
							<div class="col-md-12" id="respose"></div>
						</div>
					</div>
					<div class="col-sm-8 text-right">
						<?php if (in_array('cargo_users_export', $user_details->permissions)) { ?>
							<a href="<?= base_url('admin/cargo_users/exportCSV'); ?>
							<?php if (!empty($filter)) {
								echo "?" . http_build_query($_GET);
							} ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
						<?php } ?>
						<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
						<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
					</div>
				</div>
				<div class="card-body">
					<form method="get" action="<?= base_url('admin/cargo_users/all') ?>">
					<?php $status = !empty($filter['status']) ? $filter['status'] : '';?>
						<div class="row" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>>
							<div class="col-sm-12">
								<div class="form-row">
									<div class="col-sm-3">
										<div class="row">
											<div class="col-sm-12">
												<label for="email">From Date:</label>
												<input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
												<input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
												<input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
											</div>
										</div>
									</div>
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label class="font-secondary">Franchise Id </label>
										<input type="text" autocomplete="off" name="filter[seller_ID]" value="<?= !empty($filter['seller_ID']) ? $filter['seller_ID'] : '' ?>" class="form-control" placeholder="Enter Franchise ID With Comma">
									</div>
									<input type="hidden" class="is_rsc" value="no">
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label class="font-secondary">Multiple Franchise Name </label>

										<select class="selleer_post_name form-control" multiple style="width: 100% !important;" name="filter[id][]">
											<?php
											if(!empty($users)){
											foreach ($users as $values) {
											?>
												<option value="<?php echo $values->id; ?>" <?php if (!empty($filter['id']) && in_array($values->id, $filter['id'])) { ?> selected <?php } ?>><?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
											<?php
											}}
											?>
										</select>
									</div>
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label class="font-secondary">Multiple Account Manager </label>
										<select name="filter[manager_id][]" multiple class="form-control js-select2" style="width: 100% !important;">
											<option value="">Select Manager</option>
											<?php foreach ($admin_users as $a_user) { ?>
												<option value="<?= $a_user->id; ?>" <?php if (!empty($filter['manager_id']) && in_array($a_user->id, $filter['manager_id'])) { ?> selected <?php } ?>><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
											<?php } ?>
										</select>
									</div>
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label class="font-secondary">Multiple Sales Person </label>
										<select name="filter[sale_manager_id][]" multiple class="form-control js-select2" style="width: 100% !important;">
											<option value="">Select Sales Person</option>
											<?php foreach ($admin_users as $a_user) { ?>
												<option value="<?= $a_user->id; ?>" <?php if (!empty($filter['sale_manager_id']) && in_array($a_user->id, $filter['sale_manager_id'])) { ?> selected <?php } ?>><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
											<?php } ?>

										</select>
									</div>
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label for="email">Email:</label>
										<input type="text" autocomplete="off" name="filter[email]" value="<?= !empty($filter['email']) ? $filter['email'] : '' ?>" class="form-control" placeholder="Email">
									</div>
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label for="email">Phone:</label>
										<input type="text" autocomplete="off" name="filter[phone]" value="<?= !empty($filter['phone']) ? $filter['phone'] : '' ?>" class="form-control" placeholder="Phone Number">
									</div>
									<div class="form-group col-sm-3">
										<label for="email">Recharge Done:</label>
										<select name="filter[recharge_status]" class="form-control js-select2" style="width: 100% !important;">
											<?php
											$recharge_status = '';
											if (!empty($filter['recharge_status']))
												$recharge_status = $filter['recharge_status'];
											?>
											<option <?php if ($recharge_status == '') { ?> selected <?php } ?> value="">All
											</option>
											<option <?php if ($recharge_status == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
											<option <?php if ($recharge_status == 'no') { ?> selected <?php } ?> value="no">No</option>
										</select>
									</div>
									<div class="form-group col-sm-3">
										<label for="email">Bank Details Done:</label>
										<select name="filter[bank_details]" class="form-control js-select2" style="width: 100% !important;">
											<?php
											$bank_details = '';
											if (!empty($filter['bank_details']))
												$bank_details = $filter['bank_details'];
											?>
											<option <?php if ($bank_details == '') { ?> selected <?php } ?> value="">All
											</option>
											<option <?php if ($bank_details == 'bankdetails') { ?> selected <?php } ?> value="bankdetails">Bank Details
											</option>
											<option <?php if ($bank_details == 'nocancelcheque') { ?> selected <?php } ?> value="nocancelcheque">No Cancel Cheque
											</option>
										</select>
									</div>
									<div class="form-group col-sm-3">
										<label for="email">KYC Done:</label>
										<select name="filter[kyc_done]" class="form-control js-select2" style="width: 100% !important;">
											<?php
											$kyc_done = '';
											if (!empty($filter['kyc_done']))
												$kyc_done = $filter['kyc_done'];
											?>
											<option <?php if ($kyc_done == '') { ?> selected <?php } ?> value="">All
											</option>
											<option <?php if ($kyc_done == 'yes') { ?> selected <?php } ?> value="yes">Yes
											</option>
											<option <?php if ($kyc_done == 'no') { ?> selected <?php } ?> value="no">No
											</option>
										</select>
									</div>
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label for="email">Lead Source:</label>
										<select name='filter[lead_source]' class="form-control js-select2" style="width: 100% !important;">
										<?php
											$lead_source = '';
											if (!empty($filter['lead_source']))
												$lead_source = $filter['lead_source'];
											?>
											<option <?php if ($lead_source == '') { ?> selected <?php } ?> value="">Select Lead Source</option>
											<option <?php if ($lead_source == 'SMS Campion') { ?> selected <?php } ?> value="SMS Campion">SMS Campion</option>
											<option <?php if ($lead_source == 'WEB Enquiries') { ?> selected <?php } ?> value="WEB Enquiries">WEB Enquiries</option>
											<option <?php if ($lead_source == 'Internal Reference') { ?> selected <?php } ?> value="Internal Reference">Internal Reference</option>
											<option <?php if ($lead_source == 'Client Reference') { ?> selected <?php } ?> value="Client Reference">Client Reference</option>
											<option <?php if ($lead_source == 'Sales Onboarding') { ?> selected <?php } ?> value="Sales Onboarding">Sales Onboarding</option>
										</select>
									</div>
									<?php if (in_array('billing_block_status_tat', $user_details->permissions)) { ?>
									<div class="form-group col-sm-3">
										<label for="email">Billing Block Status:</label>
										<select name="filter[block_status]" class="form-control js-select2" style="width: 100% !important;">
											<?php
											$block_status = '';
											if (!empty($filter['block_status']))
												$block_status = $filter['block_status'];
											?>
											<option <?php if ($block_status == '') { ?> selected <?php } ?> value="">All
											</option>
											<option <?php if ($block_status == 'yes') { ?> selected <?php } ?> value="yes">Block</option>
											<option <?php if ($block_status == 'no') { ?> selected <?php } ?> value="no">Unblock</option>
										</select>
									</div>
									<?php } ?>

									<?php  if (in_array('billing_block_cl_status', $user_details->permissions)) { ?>
									<div class="form-group col-sm-3">
										<label for="email">Credit Limit Status:</label>
										<select name="filter[cl_status]" class="form-control js-select2" style="width: 100% !important;">
											<?php
											$cl_status = '';
											if (!empty($filter['cl_status']))
												$cl_status = $filter['cl_status'];
											?>
											<option <?php if ($cl_status == '') { ?> selected <?php } ?> value="">All
											</option>
											<option <?php if ($cl_status == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
											<option <?php if ($cl_status == 'no') { ?> selected <?php } ?> value="no">No</option>
										</select>
									</div>
									<?php } ?>


									<?php if (in_array('franchise_plan_users_count', $user_details->permissions)) { ?>
										<div class="form-group col-sm-3">
										<label>Franchise Pricing Plan</label>
										<select name="filter[franchise_pricing_plan]" class="form-control js-select2" style="width: 100% !important;">
											<option value="">Select Franchise Plan</option>
											<?php
											if (!empty($franchise_plan)) {
												foreach ($franchise_plan as $plan) {
											?>
													<option value="<?php echo $plan->plan_name; ?>" <?php if (!empty($filter['franchise_pricing_plan']) && strtolower($filter['franchise_pricing_plan']) == strtolower($plan->plan_name)) { ?> selected <?php } ?>><?php echo ucwords($plan->plan_name); ?></option>
											<?php }
											} ?>
										</select>
									</div>
									<?php } ?>
									<div class="form-group col-sm-3">
										<label for="email">COD Hybrid Status:</label>
										<select name="filter[hybrid_status]" class="form-control js-select2" style="width: 100% !important;">
											<?php
											$hybrid_status = '';
											if (!empty($filter['hybrid_status']))
												$hybrid_status = $filter['hybrid_status'];
											?>
											<option <?php if ($hybrid_status == '') { ?> selected <?php } ?> value="">All</option>
											<option <?php if ($hybrid_status == '1') { ?> selected <?php } ?> value="1">Non Hybrid</option>
											<option <?php if ($hybrid_status == '2') { ?> selected <?php } ?> value="2">Hybrid</option>
										</select>
									</div>

									<div class="form-group col-sm-3" style="margin-top:2px;">
 										<label for="tags">User Tags:</label>
 										<input type="text" autocomplete="off" name="filter[tags]" value="<?= !empty($filter['tags']) ? $filter['tags'] : '' ?>" class="form-control" placeholder="Tag name here">
 									</div>
									 <div class="form-group col-sm-9" style="margin-top:32px;">
									 </div>

									<div class="form-group col-sm-3" style="margin-top:32px; text-align: end;">
										<!-- <input type="hidden" autocomplete="off" name="filter[status]" value="<?=$status;?>"> -->
										<button type="submit" class="btn btn-sm btn-primary">Apply</button>
										<a href="<?= base_url('admin/cargo_users/all'); ?>" class="btn btn-sm btn-default">Clear</a>
									</div>
								</div>

							</div>
						</div>
					</form>
					<?php
					$applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
					$status_filters = $applied_filters;
					$status_filters['filter']['status'] = '';
					$status = !empty($_GET['filter']['status']) ? $_GET['filter']['status'] : ''
					?>
					<div class="row">
						<div class="col-sm-12">
							<ul class="nav nav-tabs">
							<li class="nav-item">
									<a class="nav-link <?= (empty($status)) ? 'active' : ''; ?>" href="<?= base_url('admin/cargo_users/all') . '?' . http_build_query($status_filters); ?>">ALL</a>
								</li>
								<li class="nav-item">
								<?php $status_filters['filter']['status'] = 'active'; ?>
									<a class="nav-link <?= (!empty($status) && $status == 'active') ? 'active' : ''; ?>" href="<?= base_url('admin/cargo_users/all') . '?' . http_build_query($status_filters); ?>">Active</a>
								</li>
								<!--<li class="nav-item">
								<?php $status_filters['filter']['status'] = 'Verify with KYC'; ?>
									<a class="nav-link <?= (!empty($status) && $status == 'Verify with KYC') ? 'Verify with KYC' : ''; ?>" href="<?= base_url('admin/cargo_users/all') . '?' . http_build_query($status_filters); ?>">Verify with KYC</a>
								</li>-->
								<li class="nav-item">
									<?php $status_filters['filter']['status'] = 'process'; ?>
									<a class="nav-link <?= (!empty($status) && $status == 'process') ? 'active' : ''; ?>" href="<?= base_url('admin/cargo_users/all') . '?' . http_build_query($status_filters); ?>">Process</a>
								</li>
								<li class="nav-item">
									<?php $status_filters['filter']['status'] = 'junk'; ?>
									<a class="nav-link <?= (!empty($status) && $status == 'junk') ? 'active' : ''; ?>" href="<?= base_url('admin/cargo_users/all') . '?' . http_build_query($status_filters); ?>">Junk Account</a>
								</li>
							</ul>
						</div>
					</div>
					<div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
						<div class="col-sm-12">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
								</div>
								<?php if (in_array('cargo_users_verify', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" class="btn btn-outline-dark add_change_status"><i class="mdi mdi-message"></i> Change Status</button>
									</div>
								<?php  } ?>
								<?php if (in_array('cargo_users_account_manager', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" class="btn btn-outline-dark add_account_manager"><i class="mdi mdi-message"></i> Set Account manager</button>
									</div>
								<?php } ?>
								<!--<?php if (in_array('cargo_users_zonal', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" class="btn btn-outline-dark add_Zonal"><i class="mdi mdi-message"></i> Set Zonal</button>
									</div>
								<?php } ?>-->
								<?php if (in_array('cargo_users_sales_manager', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" class="btn btn-outline-dark add_sale_person"><i class="mdi mdi-message"></i> Set Sales Person</button>
									</div> <?php } ?>
								<?php if (in_array('cargo_users_account_manager', $user_details->permissions)) { ?>
									<button class="btn btn-outline-dark btn-sm remove_manager" id="remove_all_manager"><i class="mdi mdi-check"></i>Remove Account Manager</button>
								<?php } ?>
								<?php if (in_array('cargo_lead_source', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" class="btn btn-outline-dark lead_source"><i class="mdi mdi-message"></i> Set Lead Source</button>
									</div>
								<?php } ?>
								<?php  if (in_array('cargo_xb_employee_code', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" id="bulk_xbempcode_submit" class="btn btn-outline-dark"><i class="mdi mdi-message"></i> Set XB Employee Code</button>
									</div>
								<?php  } ?>

								<?php  if (in_array('billing_block_cl_status', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" id="bulk_tat_credit_limit_status" class="btn btn-outline-dark"><i class="mdi mdi-message"></i> Set Credit Limit Status</button>
									</div>
								<?php  } ?>

								<?php  if (in_array('billing_block_status_tat', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" id="billing_block_status" class="btn btn-outline-dark"><i class="mdi mdi-message"></i>Set Billing Block Status</button>
									</div>
								<?php  } ?>

								<?php if (in_array('users_tag', $user_details->permissions)) { ?>
 									<button class="btn btn-outline-dark dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
 										<i class="mdi mdi-tag-multiple"></i> Tags
 									</button>
 								<?php } ?>
 								<div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
 									<button class="dropdown-item user_add_remove_tags_button" data-toggle="modal" data-tag-action="users/add" data-target=".user_add_remove_tags">Add Tags</button>
 									<button class="dropdown-item user_add_remove_tags_button" data-toggle="modal" data-tag-action="users/remove" data-target=".user_add_remove_tags">Remove Tags</button>
	 								</div>

							</div>
						</div>
					</div>

					<div class="table-responsive">
						<table class="table table-hover table-sm">
							<thead>
								<tr>
									<th>
										<input data-switch="true" id="select_all_checkboxes" type="checkbox">
									</th>
									<th>ID</th>
									<th>Seller Details</th>
									<th style="width:10%;">Sigup Date</th>
									<th style="width:10%;">Verified Date</th>
									<th style="width:10%;">KYC Date</th>
									<th style="width:9%;">Plan</th>
									<th>Manager Details</th>
									<th>Lead Source</th>
									<th>Status</th>
									<th>Tags</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($userlist as $user) {
									$userStatus='';
									$usereverfiyStatus = '';
								 if ($user->verified == '1') {
										$userStatus = 'Active';
									}
									if ($user->verified == '2') {
										$userStatus = 'InActive';
									}
									if ($user->verified == '0') {
										$userStatus = 'Process';
									}
									if($user->parent_id !=0){
										$userStatus = 'Seller Employee';
									}
									if($user->verified ==3)
									{
										$userStatus = 'Verify with KYC';
										//$usereverfiyStatus = 'Verified Manually';
									}
									if($user->e_verified == 1 && $user->verified == 3)
									{
										$userStatus = 'Verified With E-KYC';
									}
									if($user->is_admin ==1){
										$userStatus = 'Xpressbees Employees';
									}
								?>
									<tr id="<?php echo $user->id; ?>">
										<td>
											<?php //if ($user->verified == '1') { 
											?>
											<input type="checkbox" name="checkbox[]" id="checkbox[]" class="multiple_checkboxes" value="<?php echo $user->id; ?>"><?php //} 
																																									?>
										</td>
										<td>
											<a target="_blank;" href="<?php echo base_url('admin/cargo_users/viewuser/'); ?><?php echo $user->id; ?>" style="color: #004080;font-weight:bold;">
											<?php echo $user->id; ?>
											</a>
										</td>
										<td>
											<?php echo $user->fname . ' ' . $user->lname; ?><br>
											<a target="_blank;" href="<?php echo base_url('admin/cargo_users/viewuser/'); ?><?php echo $user->id; ?>" style="color: #004080;font-weight:bold;">
												<?php echo $user->company_name; ?>
											</a><br>
											<?php echo $user->email; ?><br>
											<?php echo $user->phone; ?>
										</td>
										<td><?php echo date("j-M-Y", strtotime($user->created)); ?></td>
										<td>
											<?php if ($user->verified_date == "0") { ?>
											<?php } else { ?> <?php echo date("j-M-Y", $user->verified_date); ?>
											<?php } ?>
										</td>
										<td>
											<?php if ($user->verify_kyc_date == "0") { ?>
											<?php } else { ?> <?php echo date("j-M-Y", $user->verify_kyc_date); ?>
											<?php } ?>
										</td>
										<td>
										<?php echo ucwords($user->pricing_plan); ?><br>
										<b>Balance:</b><?= $user->wallet_balance; ?><br>
										<b>Limit:</b><?= $user->wallet_limit; ?>
										</td>
										<td>
										<b>Acc Manager: </b> <?= ucwords($user->manager_fname . ' ' . $user->manager_lname); ?><br>
										<b>Sale Person: </b> 
										<?php //ucwords($user->sale_fname . ' ' . $user->sale_lname); ?>
										<?= ucwords($user->zonal_head_name); ?>
										</td>
										<td><?= ucwords($user->lead_source); ?></td>
										<td><?= ucwords($userStatus);?><br><?= ucwords($usereverfiyStatus);?>
										
									<td>
									<?php if (!empty($user->applied_tags)) { ?>
										<span data-toggle="tooltip" data-html="true" title="<?= str_replace(',', ', ', ucwords($user->applied_tags)); ?>">
											<i class="mdi mdi-tag-multiple"></i>
										</span>
									<?php } ?>
									</td>
									</td>
										<?php
										if($user->is_admin !='1'){ ?>
										<td>
											<?php if (in_array('cargo_users_login', $user_details->permissions)) { ?>
												<?php if (!$user->is_admin && !empty($user->login_token)) { ?>
													<a href="<?php echo base_url('cargo_users/login_with_token/' . $user->login_token); ?>" class="btn btn-primary btn-sm">Login</a>
												<?php } ?>
											<?php } ?>
										</td>
										<?php } ?>
									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
					<div class="row">
						<div class="col-md-1">
							<?php
							$per_page_options = array(
								'10' => '10',
								'20' => '20',
								'50' => '50',
								'100' => '100',
								'200' => '200',
								'500' => '500',
							);

							$js = "class='form-control' onchange='per_page_records(this.value)'";
							echo form_dropdown('per_page', $per_page_options, $limit, $js);
							?>
						</div>

						<div class="col-sm-12 col-md-4">
							<div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
						</div>
						<div class="col-sm-12 col-md-7">
							<ul class="pagination" style="float: right;">
								<?php if (isset($pagination)) { ?>
									<?php echo $pagination ?>
								<?php } ?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!--Change Status Popup start here-->
	<div class="modal fade " id="change-status-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Status</h5>
				</div>
				<div class="modal-body">
					<form method="post" id="change_stauts">
						<div class="row">
							<div class="col-lg-12">
								<input type="hidden" id="esc_ids" value="" name="escalation_ids">
								<div class="form-group">
									<select name="status" required class="form-control" id="esc_status_id">
										<option value="">Choose Action</option>
										<option rel="0" value="updatestatus">Process Seller</option>
										<!-- <option rel="1" value="updatestatus">Verify Franchise</option> -->
										<option rel="2" value="updatestatus">Move to Junk</option>
										<option rel="3" value="updatestatus">Verify With KYC</option>
									</select>
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-primary" id="change_stauts_submit">Submit</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">
										Close
									</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!--Account Status Popup start here-->
	<div class="modal fade " id="account_manager-modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Account Manager</h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-lg-12">
							<?php if (in_array('cargo_users_account_manager', $user_details->permissions)) { ?>
								<form method="post" id="apply_manager_form" action="admin/cargo_users/apply_manager">
									<div class="form-group">

										<select required name='manager_id' id="manager_id" class="form-control js-select2" style="width: 100% !important;">
											<option value="">Set Account Manager</option>
											<?php foreach ($admin_users as $a_user) { ?>
												<option value="<?= $a_user->id; ?>"><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
											<?php } ?>
										</select>
										<div class="modal-footer">
											<input type="hidden" id="esc_ids" value="" name="escalation_ids">
											<button type="submit" class="btn btn-primary" id="change_account_submit">Submit</button>
											<button type="button" class="btn btn-secondary" data-dismiss="modal">
												Close
											</button>
										</div>

									</div>
								</form>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    <div class="modal fade " id="zonal_manager-modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Zonal</h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-lg-12">
							<?php if (in_array('cargo_users_zonal', $user_details->permissions)) { ?>
								<form method="post" id="apply_manager_form" action="admin/cargo_users/apply_manager">
									<div class="form-group">

										<select required name='zonal_id' id="zonal_id" class="form-control js-select2" style="width: 100% !important;">
											<option value="">Set  Zonal</option>
											<?php foreach ($zonal as $zonal_user) { ?>
												<option value="<?= $zonal_user->id; ?>"><?= ucwords($zonal_user->name); ?></option>
											<?php } ?>
										</select>
										<div class="modal-footer">
											<input type="hidden" id="esc_ids" value="" name="escalation_ids">
											<button type="submit" class="btn btn-primary" id="change_zonal_submit">Submit</button>
											<button type="button" class="btn btn-secondary" data-dismiss="modal">
												Close
											</button>
										</div>

									</div>
								</form>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade " id="change_sale-modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Sale person</h5>
				</div>
				<div class="modal-body">
					<?php if (in_array('cargo_users_sales_manager', $user_details->permissions)) { ?>
						<form method="post" id="apply_sale_form">
							<div class="row">
								<div class="col-lg-12">
									<input type="hidden" id="esc_ids" value="" name="escalation_ids">
									<div class="form-group">
										<select required name='sale_id' id='sale_id' class="form-control js-select2" style="width: 100% !important;">
											<option value="">Set Sale Person</option>
											<?php foreach ($admin_users as $a_user) { ?>
												<option value="<?= $a_user->id; ?>"><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
											<?php } ?>
										</select>
									</div>
									<div class="modal-footer">
										<button type="submit" class="btn btn-primary" id="change_sale_submit">Submit</button>
										<button type="button" class="btn btn-secondary" data-dismiss="modal">
											Close
										</button>
									</div>
								</div>
							</div>
						</form>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>


	<div class="modal fade " id="lead_source-modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Lead Souce</h5>
				</div>
				<div class="modal-body">
					<?php if (in_array('cargo_lead_source', $user_details->permissions)) { ?>
						<form method="post" id="apply_sale_form">
							<div class="row">
								<div class="col-lg-12">
									<input type="hidden" id="esc_ids" value="" name="escalation_ids">
									<div class="form-group">
										<select name='lead_source' id='lead_source' class="form-control js-select2" style="width: 100% !important;">
											<option value="">Set Lead Source</option>
											<option value="SMS Campion">SMS Campion</option>
											<option value="WEB Enquiries">WEB Enquiries</option>
											<option value="Internal Reference">Internal Reference</option>
											<option value="Client Reference">Client Reference</option>
											<option value="Sales Onboarding">Sales Onboarding</option>
											<option value="Facebook Campaign">Facebook Campaign</option>
											<option value="Email Campaign">Email Campaign</option>
											<option value="Direct Lead">Direct Lead</option>
										</select>
									</div>
									<div class="modal-footer">
										<button type="submit" class="btn btn-primary" id="lead_source_submit">Submit</button>
										<button type="button" class="btn btn-secondary" data-dismiss="modal">
											Close
										</button>
									</div>
								</div>
							</div>
						</form>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
    
	<!-- Bulk Xpressbees employee code -->
	<div class="modal fade " id="bulk_empcode_modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Xpressbees Employee Code</h5>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-lg-12">
							<?php if (in_array('cargo_xb_employee_code', $user_details->permissions)) { ?>
								<form method="post" id="apply_bulkemp_form">
								<input type="hidden" id="esc_ids" value="" name="escalation_ids">
									<div class="form-group">
                                        <div class="form-group col-md-12 required">
											<label class="control-label">Xpressbees Employee Code</label>
											<input type="text" class="form-control" placeholder="Xpressbees Employee Code"  id= "xb_emp_code" name="xb_emp_code"/>
										</div>
										<div class="modal-footer">										    
											<button type="submit" class="btn btn-primary" id="bulk_xb_empcode_submit">Submit</button>
											<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
										</div>

									</div>
								</form>
							<?php } ?>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>


	<!--Change Status Billing block status by bulk user id  start here-->
	<div class="modal fade " id="bulk_credit_limit_modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Credit Limit Status</h5>
				</div>
				<div class="modal-body">
					<form method="post" id="change_stauts">
						<div class="row">
							<div class="col-lg-12">
								<input type="hidden" id="cl_ids" value="" name="cl_user_ids">
								<div class="form-group">
								<select name="credit_limit_status_tat_id" id="credit_limit_status_tat_id" class="form-control billing_block_type">
									<option value="">Select Credit Limit Status</option>
									<option value='1'>Yes</option>
									<option value='0'>No</option>

								</select>
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-primary" id="change_credit_limit_stauts_submit">Submit</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">
										Close
									</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>


	<div class="modal fade " id="billing_block_limit_modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Billing Block Status</h5>
				</div>
				<div class="modal-body">
					<form method="post" id="change_stauts">
						<div class="row">
							<div class="col-lg-12">
								<input type="hidden" id="cl_ids_block" value="" name="cl_user_ids">
								<div class="form-group">
								<select name="billing_block_status" id="invaoice_tat_type" class="form-control billing_block_type">
										<option value="">Select Billing Block Status</option>
										<option  value="1">Block</option>
										<option  value="0">Unblock</option>

									</select>
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-primary" id="change_billing_block_status">Submit</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">
										Close
									</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!--Change Status Billing block status by bulk user id  end here-->

	<div class="modal fade user_add_remove_tags" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
 		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
 			<div class="modal-content" id="user_add_remove_tags">
 			</div>
 		</div>
 	</div>

	
	<!--sale person Status Popup start here-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('#allUsers').click(function(event) {
				if (this.checked) {
					$('.multiple_checkboxes').each(function() {
						this.checked = true;
					});
				} else {
					$('.multiple_checkboxes').each(function() {
						this.checked = false;
					});
				}
			});	
			$("#remove_all_manager").on('click', function(e) {
				var verifyConfirm = confirm("Are you sure You want to Remove the Manager?");
				if (verifyConfirm == true) {
					e.preventDefault();
					var sellerid = [];
					$.each($(".multiple_checkboxes:checked"), function() {
						sellerid.push($(this).val());
					});
					var checkValues = sellerid.join(",");
					$.ajax({
							url: '<?php echo base_url() ?>admin/cargo_users/removemanager',
							type: 'post',
							data: 'ids=' + checkValues
						})
						.done(function(data) {
							location.reload();
						});
				}
			});
			$("#delete_all_users").on('click', function(e) {
				var deleteConfirm = confirm("Are you sure You want to Delete this User");
				if (deleteConfirm == true) {
					e.preventDefault();
					var checkValues = $('.multiple_checkboxes:checked').map(function() {
						return $(this).val();
					}).get();
					$.each(checkValues, function(i, val) {
						$("#" + val).remove();
					});
					$.ajax({
						url: '<?php echo base_url() ?>admin/cargo_users/deleteusers',
						type: 'post',
						data: 'ids=' + checkValues
					}).done(function(data) {
						$("#respose").html(data);
						$('#allUsers').attr('checked', false);
					});
				}
			});
		});

		$("#push_to_leadsquared").on('click', function(e) {
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var sellerpush = [];
				$.each($(".sub_chk:checked"), function() {
					sellerpush.push($(this).val());
				});

				var checkValues = sellerpush.join(",");
				$.ajax({
						url: '<?php echo base_url() ?>admin/cargo_users/pushlead',
						type: 'post',
						data: 'ids=' + checkValues
					})
					.done(function(data) {
						location.reload();
					});
			}
		});


		$("#export_to_leads").on('click', function(e) {
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var sellerpush = [];
				$.each($(".sub_chk:checked"), function() {
					sellerpush.push($(this).val());
				});

				var checkValues = sellerpush.join(",");
				$.ajax({
						url: '<?php echo base_url() ?>admin/cargo_users/exportCSV',
						type: 'get',
						data: 'ids=' + checkValues
					})
					.done(function(data) {
						location.reload();
					});
			}
		});

		$('.add_change_status').on('click', function(e) {
			var escalation_ids = [];
			$.each($("input[class='multiple_checkboxes']:checked"), function() {
				escalation_ids.push($(this).val());
			});
			if (escalation_ids.length < 1) {
				alert('Please select records');
				return;
			}

			$("#esc_ids").val(escalation_ids);
			$('#change-status-modal').modal('show');
		});

		$('.add_account_manager').on('click', function(e) {
			var escalation_ids = [];
			$.each($("input[class='multiple_checkboxes']:checked"), function() {
				escalation_ids.push($(this).val());
			});
			if (escalation_ids.length < 1) {
				alert('Please select records');
				return;
			}

			$("#esc_ids").val(escalation_ids);
			$('#account_manager-modal').modal('show');
		});
		$('.add_Zonal').on('click', function(e) {
			var escalation_ids = [];
			$.each($("input[class='multiple_checkboxes']:checked"), function() {
				escalation_ids.push($(this).val());
			});
			if (escalation_ids.length < 1) {
				alert('Please select records');
				return;
			}

			$("#esc_ids").val(escalation_ids);
			$('#zonal_manager-modal').modal('show');
		});

		$('.add_sale_person').on('click', function(e) {
			var escalation_ids = [];
			$.each($("input[class='multiple_checkboxes']:checked"), function() {
				escalation_ids.push($(this).val());
			});
			if (escalation_ids.length < 1) {
				alert('Please select records');
				return;
			}

			$("#esc_ids").val(escalation_ids);
			$('#change_sale-modal').modal('show');
		});

		$('.lead_source').on('click', function(e) {
			var escalation_ids = [];
			$.each($("input[class='multiple_checkboxes']:checked"), function() {
				escalation_ids.push($(this).val());
			});
			if (escalation_ids.length < 1) {
				alert('Please select records');
				return;
			}

			$("#esc_ids").val(escalation_ids);
			$('#lead_source-modal').modal('show');
		});

		$("#change_stauts_submit").on('click', function(e) {
			var esc_status_id = $('select#esc_status_id option:selected').val();
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var checkValues = $('#esc_ids').val();
				var status = $("select#esc_status_id option:selected").attr("rel");
				
				$.ajax({
						url: '<?php echo base_url() ?>admin/cargo_users/' + esc_status_id,
						type: 'post',
						data: 'ids=' + checkValues + '&stauts=' + status
					})
					.done(function(data) {
						//alert('Succsfully update');
						location.reload();
					});
			}
		});

		$("#change_account_submit").on('click', function(e) {
			var manager_id = $('select#manager_id option:selected').val();
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var user_ids = $('#esc_ids').val();
				//alert(user_ids);
				$.ajax({
					url: 'admin/cargo_users/assign_manager',
					type: "POST",
					data: {
						user_ids: user_ids,
						manager_id: manager_id
					},
					cache: false,
					success: function(data) {
						if (data.success)
							location.reload();
						else if (data.error)
							alert(data.error);
					}
				});
			}
		});
		$("#change_zonal_submit").on('click', function(e) {
			var zonal_id = $('select#zonal_id option:selected').val();
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var user_ids = $('#esc_ids').val();
				//alert(user_ids);
				$.ajax({
					url: 'admin/cargo_users/zonal_manager',
					type: "POST",
					data: {
						user_ids: user_ids,
						zonal_id: zonal_id
					},
					cache: false,
					success: function(data) {
						if (data.success)
							location.reload();
						else if (data.error)
							alert(data.error);
					}
				});
			}
		});
		$("#change_sale_submit").on('click', function(e) {
			var sale_id = $('select#sale_id option:selected').val();
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var user_ids = $('#esc_ids').val();
				//alert(user_ids);
				$.ajax({
					url: 'admin/cargo_users/assign_sales',
					type: "POST",
					data: {
						user_ids: user_ids,
						sale_id: sale_id
					},
					cache: false,
					success: function(data) {
						if (data.success)
							location.reload();
						else if (data.error)
							alert(data.error);
					}
				});
			}
		});

		$("#lead_source_submit").on('click', function(e) {
			
			var lead_source = $('select#lead_source option:selected').val();
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var user_ids = $('#esc_ids').val();
				//alert(user_ids);
				$.ajax({
					url: 'admin/cargo_users/lead_source_form',
					type: "POST",
					data: {
						user_ids: user_ids,
						lead_source: lead_source
					},
					cache: false,
					success: function(data) {
						if (data.success)
							location.reload();
						else if (data.error)
							alert(data.error);
					}
				});
			}
		});

		
		<?php unset($_GET['perPage']); ?>

		function per_page_records(per_page = false) {
			var page_url = '<?= base_url('admin/cargo_users/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
			window.location.href = page_url;
		}
	</script>
	 <script type="text/javascript">
        $('.postName').select2({
			minimumInputLength: 3,
            placeholder: 'Select an item',
            ajax: {
                url: 'admin/cargo_users/seller_name',
                dataType: 'json',
                delay: 250,
                data: function (data) {
                    return {
                        searchTerm: data.term // search term
                    };
                },
                processResults: function (response) {
                    return {
                        results:response
                    };
                },
                cache: true
			},
        });
    </script>