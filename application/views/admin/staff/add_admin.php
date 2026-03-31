<div class="row m-t-15">
    <div class="col-sm-12">
        <form action="<?php echo base_url('admin/staff/addAdminsubmit'); ?>" method="post" class="needs-validation" onsubmit="return confirm('Do you really want to make it admin?')">
            <div class="row">
                <div class="col-sm-12 ">
                    <div class="col-sm-4 ">
                    <h5 class="text-left p-b-10 fw-400">Add Admin User</h5>
                    <div class="form-group  col-md-12">
                        <div class="form-group col-sm-12" style="margin-top:2px;">
							<label class="font-secondary">Choose User for Admin Access</label>
                            <select class="postName form-control" style="width: 100% !important;" name="user_id">
                                <?php
                                if(!empty($users)){
                                foreach ($users as $values) {
                                ?>
                                    <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['id']) && in_array($values->id, $filter['id'])) { ?> selected <?php } ?>><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                                <?php
                                }}
                                ?>
                        
                            </select>
						</div>
                        <div class="form-row" style="margin-top: 15px;">
						<div class="form-group text-right  col-md-12">
						<button type="submit" class="btn btn-primary btn-md">Make Admin</button>
						</div>
						</div>
					</div>
					</div>
				</div>
            </div>
        </form>
    </div>
</div>