<?php
$courier_list = array();
$courier_dropdown = array('' => 'Select');
if (!empty($couriers)) {
    foreach ($couriers as $courier) {
        $courier_list[$courier->id] = $courier;
        $courier_dropdown[$courier->id] = $courier->name;
    }
}
?>
<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel">Set New Rule</h5>
</div>
<div class="modal-body">
    <?php
    if (!empty($rule_info->id)) {
        ?>
        <input type="hidden" name="rule_id" value="<?= $rule_info->id; ?>"> 
        <?php
    }
    ?>

    <div class="row">
        <div class="col-sm-12">
            <b>Set Courier Priorities</b>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-sm-4">
            <label for="inputPassword" class="col-form-label">Within City</label>
            <?php
            $js = 'class="custom-select" required="required"';
            echo form_dropdown('z1_mode', $courier_dropdown, (!empty($rule_info->z1_mode)) ? $rule_info->z1_mode : '', $js);
            ?>
        </div>
        <div class="form-group col-sm-4">
            <label for="inputPassword" class="col-form-label">Within State</label>
            <?php
            echo form_dropdown('z2_mode', $courier_dropdown, (!empty($rule_info->z2_mode)) ? $rule_info->z2_mode : '', $js);
            ?>
        </div>
        <div class="form-group col-sm-4">
            <label for="inputPassword" class="col-form-label">Metro To Metro</label>
            <?php
            echo form_dropdown('z3_mode', $courier_dropdown, (!empty($rule_info->z3_mode)) ? $rule_info->z3_mode : '', $js);
            ?>
        </div>
        <div class="form-group col-sm-4">
            <label for="inputPassword" class="col-form-label">Rest of India</label>
            <?php
            echo form_dropdown('z4_mode', $courier_dropdown, (!empty($rule_info->z4_mode)) ? $rule_info->z4_mode : '', $js);
            ?>
        </div>
        <div class="form-group col-sm-4">
            <label for="inputPassword" class="col-form-label">North East, J&K</label>
            <?php
            echo form_dropdown('z5_mode', $courier_dropdown, (!empty($rule_info->z5_mode)) ? $rule_info->z5_mode : '', $js);
            ?>
        </div>
    </div>

</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>