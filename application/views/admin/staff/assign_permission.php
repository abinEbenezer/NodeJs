<?php
$user_permissions = array();
if (!empty($user->admin_permissions)) {
    $user_permissions = explode(',', $user->admin_permissions);
}
?>
<div class="row m-t-15">
    <div class="col-sm-12">
        <form action="<?= current_url(); ?>" method="post" class="needs-validation">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="text-left p-b-10 fw-400">Assign Permissions To Admin User</h5>
                    <ul>
                        <li class="list-group-item">Name : <?= ucwords($user->fname . ' ' . $user->lname) ?></li>
                        <li class="list-group-item">Email : <?= $user->email ?></li>
                        <li class="list-group-item">Phone : <?= $user->phone ?></li>
                    </ul>
                </div>
				<div class="col-md-4">
                    <h5 class="text-left p-b-10 fw-400">Level of Employee</h5>
					<div class="alert alert-success fade show" role="alert">
                        <div class="custom-control custom-radio">
                            <input type="radio" required="" id="customRadio1" name="access_level" class="custom-control-input" value="global" <?php echo set_radio('access_level', 'global', ((!empty($user->admin_permission_level) && $user->admin_permission_level == 'global') ? TRUE : FALSE)); ?>>
                            <label class="custom-control-label" for="customRadio1">Global</label>
                        </div>
                    </div>
					<div class="alert alert-success fade show" role="alert">
                        <div class="custom-control custom-radio">
                            <input type="radio" required="" id="customRadio2" name="access_level" class="custom-control-input" value="restricted" <?php echo set_radio('access_level', 'restricted', ((!empty($user->admin_permission_level) && $user->admin_permission_level == 'restricted') ? TRUE : FALSE)); ?>>
                            <label class="custom-control-label" for="customRadio2">Account Level</label>
                        </div>
                    </div>
                </div>
			</div>
                    
			<div class="row">
                    <!-- for select all checkbox -->
                    
                    <div class="col-sm-12 border-bottom p-b-15">
                   <div class="col-sm-12 border-bottom p-b-15">
											<!-- <div class="custom-control custom-checkbox custom-control-inline"> -->
                                
                                            &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" class="form-check-input" id="select_all_checkboxes">
    <label class="form-check-label" for="customCheckselectall"><h5><b>Select All</b></h5></label>

                        </div>
    
                <!-- end select alll checkbox -->
			<?php foreach ($permissions as $p_key =>  $permission) { ?>
				<div class="col-sm-12 m-b-5 p-b-5 m-t-10">
					<b><?= ucwords($p_key); ?></b>
				</div>
    
				<div class="col-sm-12 border-bottom p-b-15">
					<?php foreach ($permission as $sub_key => $sub_permission) { ?>
						<div class="custom-control custom-checkbox custom-control-inline">
							<?= form_checkbox('permission[]', $sub_key, set_value('', in_array($sub_key, $user_permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled' . $sub_key . '"'); ?>
							<label class="custom-control-label" for="customCheckDisabled<?= $sub_key; ?>"><?= ucwords($sub_permission); ?></label>
						</div>
					<?php  } ?>
				</div>
			<?php } ?>
			</div>
            
            <div class="form-row" style="margin-top: 15px;">
                <div class="form-group text-right  col-md-12">
                    <button type="submit" class="btn btn-primary btn-md">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script type="text/javascript">
$("#select_all_checkboxes").click(function() {
        if (this.checked) {
            $('.custom-control-input').each(function() {
                $(this).prop('checked', true).trigger('change');
            });
        } else {
            $('.custom-control-input').each(function() {
                $(this).prop('checked', false).trigger('change');
            });
        }
    });
</script>