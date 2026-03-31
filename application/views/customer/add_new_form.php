<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel"><i class="mdi mdi-account"></i> Add New Consignor / Customer Access</h5>
</div>
<div class="modal-body">
    <div class="form-row">
        <div class="form-group col-sm-6">
            <label for="inputPassword" class="col-form-label">Name</label>
            <input type="text" class="form-control" required="" placeholder="Enter Name" name="name" value="<?php if (!empty($employee_info->fname)) echo $employee_info->fname; ?>">
        </div>
        <div class="form-group col-sm-6">
            <?php
            if (!empty($employee_info->id)) {
            ?>
                <input type="hidden" name="employee_id"  value="<?= $employee_info->id; ?>">
            <?php
            }
            ?>
            <label for="inputPassword" class="col-form-label">Email</label>
            <input type="email" class="form-control" placeholder="Enter Email"  name="email" value="<?php if (!empty($employee_info->email)) echo $employee_info->email; ?>">
        </div>
    </div> 
    <div class="form-row">   
        <div class="form-group col-sm-6">
            <label for="inputPassword" class="col-form-label">Mobile No.</label>
            <input type="text" class="form-control" placeholder="Enter Mobile No" required="" name="phone" value="<?php if (!empty($employee_info->phone)) echo $employee_info->phone; ?>">
        </div>
        <div class="form-group col-sm-6">
            <label for="inputPassword" class="col-form-label">Set Password</label>
            <input type="password" placeholder="Enter Password" class="form-control" name="password">
        </div>
    </div>
    <div class="form-row"> 
        <div class="form-group col-sm-12">
            <label class="col-form-label">Address</label>
            <input name="address" type="text" autocomplete="nope"  required="required" class="pickup form-control" placeholder="Enter Address" value="<?php if(!empty($employee_info->address)) echo $employee_info->address; ?>">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-sm-6">
            <label class="col-form-label">Pincode</label>
            <input type="text" autocomplete="nope" name="pincode"  required="required" class="pickup form-control" placeholder="Enter Pincode" value="<?php if(!empty($employee_info->pincode)) echo $employee_info->pincode ?>" minlength="6" maxlength="6">
        </div>
        <div class="form-group col-sm-6">
            <label class="col-form-label">City</label>
            <input type="text" autocomplete="nope" name="city" id="city" required="required" class="pickup form-control" placeholder="Enter City" value="<?php if(!empty($employee_info->city)) echo $employee_info->city; ?>">
        </div>
        
    </div>
        
    <div class="form-row">
        <div class="form-group col-sm-6">
            <label class="col-form-label">State</label>
            <select name="state" id="state" required="required" class="pickup form-control" placeholder="Enter State" style="width:100%;">
                <option value="">Select State</option>   
                <?php
                    asort($state_codes);
                    foreach ($state_codes as $key => $values) {
                    ?>
                    <option <?php if (!empty($employee_info->state) && strtolower($employee_info->state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo strtolower($values); ?>"><?php echo ucwords($values); ?></option>
                <?php } ?>                                                        
            </select>
        </div>
        <div class="form-group col-sm-6">
            <label class="col-form-label">GST Number</label>
            <input type="text" autocomplete="nope" name="gst_number"  class="form-control" placeholder="Enter GST Number" value="<?php if(!empty($employee_info->gst_number)) echo $employee_info->gst_number ?>" minlength="15" maxlength="15">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-sm-12">
            <label class="col-form-label">Pickup Location</label>
            <select  name="pickup_location"  required="required" class="form-control">
                <option value="">Select Pickup Location</option>
                <option value="franchise" <?php if(!empty($employee_info->pickup_location) && $employee_info->pickup_location=='franchise') echo 'selected'; ?>>Franchise Location</option>
                <option value="customer" <?php if(!empty($employee_info->pickup_location) && $employee_info->pickup_location=='customer') echo 'selected'; ?>>Customer Location</option>
            </select>
        </div>
        
    </div>
    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_name', '1', set_value('hide_label_name', (isset($employee_info->hide_label_name) && $employee_info->hide_label_name == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled2"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled2">Hide Consignor Name in the label </label>
                        </div>
                    </div>
    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_address', '1', set_value('hide_label_address', (isset($employee_info->hide_label_address) && $employee_info->hide_label_address == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled1">Hide Consignor address  in the label </label>

                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_pickup_mobile', '1', set_value('hide_label_pickup_mobile', (isset($employee_info->hide_label_pickup_mobile) && $employee_info->hide_label_pickup_mobile == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled3"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled3">Hide Consignor mobile number in the label </label>

                        </div>
                    </div>
                    
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>