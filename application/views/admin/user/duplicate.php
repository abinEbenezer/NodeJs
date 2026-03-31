<?php if (in_array('duplicate_users', $user_details->permissions)) { ?>
<div class="row">
	<div class="col-lg-12">
		<div class="card m-b-30">
			<div class="card-header">
				<div class="row">
					<div class="col-sm-2">
						<h6 class="m-b-0">
							<i class="mdi mdi-checkbox-intermediate"></i> Duplicate Users List
						</h6>
					</div>
					<div class="col-sm-2">
						<div class="row clear_fix">
							<div class="col-md-12" id="respose"></div>
						</div>
					</div>
				
					<div class="col-sm-8 text-right">
						<?php if (in_array('duplicate_users_export', $user_details->permissions)) { ?>
							<a href="<?= base_url('admin/users/exportCSV_duplicate'); ?>
							<?php if (!empty($filter)) {
								echo "?" . http_build_query($_GET);
							} ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
						<?php } ?>
						</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-hover table-sm">
							<thead>
								<tr>
									<th>Duplicate Seller</th>
									<th>Duplicate Type</th>
									<th style="width:10%;">Total</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($userlist as $user) {
									if( $user->is_franchise=='yes' && $user->is_rsc=='no')
									{
										$userurl=base_url('admin/cargo_users/all/?');
									}
									if( $user->is_franchise=='yes' && $user->is_rsc=='yes')
									{
										$userurl=base_url('admin/franchise_rsc_user/all/?');
									}
									if( $user->is_franchise=='no' && $user->is_rsc=='no' && $user->login_role==1)
									{
										$userurl=base_url('admin/fba_users/all/?');
									}


									$url =
										array(
											'filter' => array(
												'seller_ID' => $user->duplicate_ids
											)
										);

								?>
									<tr id="<?php echo $user->user_id; ?>">


										<td>
											<?php echo $user->name; ?><br>
										
											<a target="_blank;" href="<?php echo $userurl ?><?= http_build_query($url) ?>" style="color: #004080;font-weight:bold;">
												<?php echo $user->company_name; ?>
											</a><br>
										</td>
										<td>
											<?php echo ucfirst($user->duplicate_type); ?>
										</td>
										<td>
											<?php echo $user->total; ?>
										</td>

										<td>
											<a href="<?php echo $userurl . http_build_query($url); ?>" class="btn btn-primary btn-sm" target="_blank;">View</a>

										</td>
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
							<ul class="pagination" style="float: right;margin-right: 40px;">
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
	<script type="text/javascript">
		<?php unset($_GET['perPage']); ?>

		function per_page_records(per_page = false) {
			var page_url = '<?= base_url('admin/users/duplicate') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
			window.location.href = page_url;
		}
	</script>

	<?php }?>
