<?php if(!empty($inner_content)){?>
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Manage Staff Accounts
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">

                        <?php if ($view == 'list') { ?>
                            <a href="admin/staff/v/add_admin" class="btn btn-info btn-sm">Add New Admin</a>
                        <?php } ?>
                    </div>

                </div>
            </div>

<!-- for close button -->
<div class="col-sm-12 text-right">
			<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm"><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" style="display:none;"><i class="icon-placeholder mdi mdi-close"></i> Close</button>
					</div>
            <!-- start filter -->
			

<div class="row" id="filter_row" style="display:none;">
	<div class="col-lg-12">
		<div class="card m-b-30">
			<div class="card-header">
				<div class="row">
					<div class="col-sm-2">
						<h6 class="m-b-0">
							<!-- <i class="mdi mdi-checkbox-intermediate"></i> Active Users -->
						</h6>
					</div>
					<div class="col-sm-2">
						<div class="row clear_fix">
							<div class="col-md-12" id="respose"></div>
						</div>
					</div>
					<div class="col-sm-8 text-right">
						
							<!-- <a href="" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a> -->
						
						<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" ><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
						<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" ><i class="icon-placeholder mdi mdi-close"></i> Close</button>
					</div>
				</div>
				<div class="card-body">
					<form method="get" action="<?= base_url("admin/staff/v/list") ?>">
					
						<div class="row" id="filter_row" >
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
										<label for="email">Permission Level:</label>
										<select name='filter[admin_permission_level]' class="form-control js-select2" style="width: 100% !important;">
									
											<option  value="">Select Permission Level</option>
											<option <?php if(!empty($filter['admin_permission_level']) && $filter['admin_permission_level']=='global'){echo 'selected';}?> value="global">Global</option>
											<option <?php if(!empty($filter['admin_permission_level']) && $filter['admin_permission_level']=='restricted'){echo 'selected';}?> value="restricted">Account Level</option>
												</select>
									</div>
									
									<div class="form-group col-sm-3" style="margin-top:2px;">
										<label class="font-secondary">Select Employee </label>
										<select name="filter[manager_id][]" multiple class="form-control js-select2" style="width: 100% !important;">
											<option value="">Select Employee</option>
											<?php foreach ($admin_users as $a_user) { ?>
												<option value="<?= $a_user->id; ?>" <?php if (!empty($filter['manager_id']) && in_array($a_user->id, $filter['manager_id'])) { ?> selected <?php } ?>><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
											<?php } ?>
										</select>
									</div>
									
									
									
									
									
									
									
									<div class="form-group col-sm-3" style="margin-top:32px;">
										<!-- <input type="hidden" autocomplete="off" name="filter[status]" value="<?=$status;?>"> -->
										<button type="submit" class="btn btn-sm btn-primary">Apply</button>
										<a href="<?= base_url('admin/staff/v/list'); ?>" class="btn btn-sm btn-default">Clear</a>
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

<!-- end filter -->

            <div class="card-body">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view == 'list' || $view == 'assign_permission' || $view == 'add_admin') ? 'active' : '' ?>" href="admin/staff/v/list">Employees List</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
            
        </div>
    </div>
</div>
<?php }?>
<script type="text/javascript">
<?php unset($_GET['perPage']); ?>

function per_page_records(per_page = false) {
	
    var page_url = '<?= base_url('admin/staff/v/list') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
    window.location.href = page_url;
}
$(document).ready(function() {
			
$(".multipledelete").on('click', function(e) {
	
				var deleteConfirm = confirm("Are you sure You want to Delete this Employee ?");
				if (deleteConfirm == true) {
					e.preventDefault();
					var checkValues = $('.multiple_checkboxes:checked').map(function() {
						// alert(checkValues);
						return $(this).val();
					}).get();
					$.each(checkValues, function(i, val) {
						$("#" + val).remove();
					});
					$.ajax({
						url: '<?php echo base_url() ?>admin/staff/deleteusers',
						type: 'post',
						data: 'ids=' + checkValues
					}).done(function(data) {
						alert('Employee deleted successfully');
						
						//$("#respose").html(data);
						$('#allUsers').attr('checked', false);
						location.reload();
					});
				}
			});
		});



</script>