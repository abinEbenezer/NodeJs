<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel"><i class="mdi mdi-account"></i> Add new employee access</h5>
</div>
<div class="modal-body">
    <div class="form-group">
        <label for="inputPassword" class="col-form-label">Employee Name</label>
        <input type="text" class="form-control" required="" name="name" value="<?php if (!empty($employee_info->fname)) echo $employee_info->fname; ?>">
    </div>
    <div class="form-group">
        <?php
        if (!empty($employee_info->id)) {
        ?>
            <input type="hidden" name="employee_id" value="<?= $employee_info->id; ?>">
        <?php
        }
        ?>
        <label for="inputPassword" class="col-form-label">Employee Email</label>
        <input type="email" class="form-control" required="" name="email" value="<?php if (!empty($employee_info->email)) echo $employee_info->email; ?>">
    </div>
    <div class="form-group">
        <label for="inputPassword" class="col-form-label">Employee Mobile No.</label>
        <input type="text" class="form-control" required="" name="phone" value="<?php if (!empty($employee_info->phone)) echo $employee_info->phone; ?>">
    </div>
    <div class="form-group">
        <label for="inputPassword" class="col-form-label">Set Password</label>
        <input type="password" <?php if (empty($employee_info)) { ?> required="" <?php } ?>class="form-control" name="password">
        <?php if (!empty($employee_info)) { ?>
            <small id="passwordHelpBlock" class="form-text text-muted">
                Leave blank if you don't want to update
            </small>
        <?php } ?>
    </div>
    <div class="form-group">
        <label for="inputPassword" class="col-form-label">Set Permissions</label>
    </div>
    <?php
        $session = $this->session->userdata();
        $is_franchise = $session['user_info']->is_franchise;
        if($is_franchise == 'yes'){
        $permissions = array();
        if (!empty($employee_info->permissions)) {
            $permissions = explode(',', $employee_info->permissions);
        }
    ?>
    <div class="row">
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'orders', set_value('', in_array('orders', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                <label class="custom-control-label" for="customCheckDisabled1">Booking</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'shipments', set_value('', in_array('shipments', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled2"'); ?>
                <label class="custom-control-label" for="customCheckDisabled2">Tracking</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'billing', set_value('', in_array('billing', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled4"'); ?>
                <label class="custom-control-label" for="customCheckDisabled4">Billing</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'reports', set_value('', in_array('reports', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled8"'); ?>
                <label class="custom-control-label" for="customCheckDisabled8">Reports</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'settings', set_value('', in_array('settings', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled7"'); ?>
                <label class="custom-control-label" for="customCheckDisabled7">Settings</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'ndr', set_value('', in_array('ndr', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled6"'); ?>
                <label class="custom-control-label" for="customCheckDisabled6">NDR</label>
            </div>
        </div>
    </div>
    <?php }
        else if($is_franchise == 'no'){
        $permissions = array();
        if (!empty($employee_info->permissions)) {
            $permissions = explode(',', $employee_info->permissions);
        }
    ?>
     <div class="row">
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'orders', set_value('', in_array('orders', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                <label class="custom-control-label" for="customCheckDisabled1">Manage Orders</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'shipments', set_value('', in_array('shipments', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled2"'); ?>
                <label class="custom-control-label" for="customCheckDisabled2">Manage Shipments</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'ndr', set_value('', in_array('ndr', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled3"'); ?>
                <label class="custom-control-label" for="customCheckDisabled3">Manage Exception</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'billing', set_value('', in_array('billing', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled4"'); ?>
                <label class="custom-control-label" for="customCheckDisabled4">Billing</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'reports', set_value('', in_array('reports', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled8"'); ?>
                <label class="custom-control-label" for="customCheckDisabled8">Reports</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'apps', set_value('', in_array('apps', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled6"'); ?>
                <label class="custom-control-label" for="customCheckDisabled6">Addons</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'settings', set_value('', in_array('settings', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled7"'); ?>
                <label class="custom-control-label" for="customCheckDisabled7">Manage Settings</label>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="custom-control custom-checkbox custom-control-inline">
                <?= form_checkbox('permission[]', 'abandoned_checkouts', set_value('', in_array('abandoned_checkouts', $permissions) ? true : false), 'class="custom-control-input" id="customCheckDisabled9"'); ?>
                <label class="custom-control-label" for="customCheckDisabled9">Shopify Abandoned</label>
            </div>
        </div>
    </div>
    <?php }?>


</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>