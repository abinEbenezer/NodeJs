<?php if (in_array('duplicate_blocked_users_list', $user_details->permissions)) { ?>
	    <div class="row">
			<div class="col-lg-12">
				<div class="card m-b-30">
					<div class="card-header">
						<div class="row">
							<div class="col-sm-2">
								<h6 class="m-b-0">
								<i class="mdi mdi-checkbox-intermediate"></i>Duplicate Blocked Users List
								</h6>
							</div>
							<div class="col-sm-2">
								<div class="row clear_fix">
									<div class="col-md-12" id="respose"></div>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-hover table-sm">
									<thead>
										<tr>
											<th>Duplicate Seller Id</th>
											<th>Duplicate Seller Details</th>
											<th>Duplicate Type</th>
											<th>Signup Date</th>
											<th>Old Seller Id</th>
											<th>Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach ($userlist as $user) {
											$dupliSellerStatus='';
											
										 if ($user['block_status'] == '1') {
												$dupliSellerStatus = 'Blocked';
											}
											if ($user['block_status'] == '0') {
												$dupliSellerStatus = 'Approved';
											}

											if( $user['is_franchise']=='yes' && $user['is_rsc']=='no')
											{
												$userurl=base_url('admin/cargo_users/viewuser/');
											}
											if( $user['is_franchise']=='yes' && $user['is_rsc']=='yes')
											{
												$userurl=base_url('admin/franchise_rsc_user/viewuser/');
											}

											$url =
												array(
													'filter' => array(
														'seller_ID' => $user['user_id']
													)
												);

										?>
											<tr id="<?php echo $user['user_id']; ?>">
												<td>
													<a target="_blank" href="<?php echo $userurl; ?><?php echo $user['user_id']; ?>" style="color: #004080;font-weight:bold;">
													<?php echo $user['user_id']; ?>
													</a>
												</td>

												  <td>
													<?php echo $user['fname'] ; ?><br>
													<a target="_blank;" href="<?php echo $userurl; ?><?php echo $user['user_id']; ?>" style="color: #004080;font-weight:bold;">
														<?php echo $user['company_name']; ?>
													</a><br>
													<?php echo $user['cmp_email']; ?><br>
													<?php echo $user['cmp_phone']; ?>
												</td>
												<td><?php echo $user['duplicate_type']; ?></td>
												
												<td><?php echo date("j-M-Y", strtotime($user['created'])); ?></td>
							
												<td>
													
													<?php 
													foreach ($user["user_type"] as $old_user_type)  {
														if( $old_user_type->is_franchise=='yes' && $old_user_type->is_rsc=='no')
														{
															$olduserurl=base_url('admin/cargo_users/viewuser/');
														}
														if( $old_user_type->is_franchise=='yes' && $old_user_type->is_rsc=='yes')
														{
															$olduserurl=base_url('admin/franchise_rsc_user/viewuser/');
														}
													?>
													<a target="_blank;" href="<?php echo $olduserurl; ?>
													<?php echo $old_user_type->id; ?>">
													<button class="btn m-b-15 ml-2 mr-2 badge badge-soft-dark">
													<?php echo $old_user_type->id; ?>
													</button>
													</a> 
												<?php } ?>
												</td>
												<td><?= ucwords($dupliSellerStatus);?><br>
												</td>

												<td> <p><small><b><?php echo $user['remarks']?></b></small></p>
													<button type="button" class="btn btn-outline-primary btn-sm submit-response change_block_user_settings" data-id="<?= $user['user_id']; ?>">Take Action</button>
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
		</div>
        <!-- Approve Modal Start-->
		
        <div class="modal fade modal-slide-right edit_duplicate_user_modal"  tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" style="width: 415px !important;">
                <div class="modal-content" style="height:auto;" id="edit_duplicate_user_modal_content">
                    
                </div>
            </div>
        </div>

        <!-- End -->
        
<?php }?>
    <script type="text/javascript">
            <?php unset($_GET['perPage']); ?>

            function per_page_records(per_page = false) {
                var page_url = '<?= base_url('admin/users/blockedUsersList') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
                window.location.href = page_url;
            }
    </script> 
        
    <script type="text/javascript">
		$('.change_block_user_settings').on('click', function(e) {
        e.preventDefault();
        var user_id = $(this).attr('data-id');
		$('.edit_duplicate_user_modal').modal('show');
		$.ajax({
            url: 'admin/users/edit_blockuser',
            type: "POST",
            cache: false,
            data: {
                user_id: user_id,
            },
            success: function(data) {
                $('.edit_duplicate_user_modal').modal('show');
                $("#edit_duplicate_user_modal_content").html(data);
            }
        });
    });
           

       
    </script>

