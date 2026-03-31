
<div class="row m-t-15">
    <div class="col-sm-12">
        <!-- hidden popup -->
        <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
            <div class="col-sm-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                    </div>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-dark multipledelete"><i class="mdi mdi-message"></i> Delete Employee</button>
                    </div>
                                        
                                    </div>
            </div>
        </div>
        <!-- end popup -->
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>
                        <input type="checkbox" id="select_all_checkboxes" class="multiple_select_count">
                        </th>
                        <th>ID</th>
                        <th>Employee Details</th>
                        <th>Permission Level</th>
                        <th style="width: 60%;">Permission Accesss</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // pr($admin_users);die;
                    if (!empty($admin_users)) {
                        $i = 1;
                        foreach ($admin_users as $user) {
							$permission = str_replace(',','  ,  ',$user->admin_permissions);
                    ?>
                            <tr>
                               
                                
										<td>
											
												<input id='delete_all_users' class="multiple_checkboxes" type="checkbox" name="checkbox[]" id="checkbox[]"  value="<?php echo $user->id; ?>">
										</td>
                                        <td><?= $user->id; ?></td>
                                <td><?= ucwords($user->fname . ' ' . $user->lname); ?><br><?= $user->email; ?></td>
                                <td><?= $user->admin_permission_level; ?></td>
                                <td><span><?= ucwords($permission);?></span></td>
                                <td>
								<button class="btn btn-sm btn-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								Action
								</button>
								<div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
								<a href="admin/staff/v/assign_permission/<?= $user->id; ?>" class="dropdown-item">Edit</a>
								<a href="admin/staff/removeAdmin/<?= $user->id; ?>" onclick="return confirm('Are you sure?')" class="dropdown-item">Remove</a>
								</div>
                                </td>

                            </tr>
                    <?php
                            $i++;
                        }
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