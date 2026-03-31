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
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-flash"></i> AutoShip - Courier Priority
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">

                    </div>

                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= current_url(); ?>">

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="alert alert-success fade show" role="alert">
                                <div class="custom-control custom-radio">
                                    <input type="radio" required="" id="customRadio1" name="priority_type" class="custom-control-input courier_priority" value="cheapest" <?php echo set_radio('priority_type', 'cheapest', ((!empty($rule->priority_type) && $rule->priority_type == 'cheapest') ? TRUE : FALSE)); ?>>
                                    <label class="custom-control-label" for="customRadio1">Cheapest</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="alert alert-primary fade show" role="alert">
                                <div class="custom-control custom-radio">
                                    <input type="radio" required="" id="customRadio2" name="priority_type" class="custom-control-input courier_priority" value="custom"  <?php echo set_radio('priority_type', 'custom', ((!empty($rule->priority_type) && $rule->priority_type == 'custom') ? TRUE : FALSE)); ?>>
                                    <label class="custom-control-label" for="customRadio2">Custom</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $courier_list = array();
                    $courier_dropdown = array();
                    if (!empty($couriers)) {
                        foreach ($couriers as $courier) {
                            $courier_list[$courier->id] = $courier;
                            $courier_dropdown[$courier->id] = $courier->name;
                        }
                    }
                    ?>

                    <div class="row cheapest_form" <?php if (empty($rule->priority_type) || $rule->priority_type != 'cheapest') { ?>style="display: none;" <?php } ?>>
                        <div class="col-sm-12">
                            <h6>Cheapest in Mode:</h6>
                        </div>
                        <div class="col-sm-2">
                            <div class="alert alert-info fade show" role="alert">
                                <div class="custom-control custom-radio">
                                    <input type="radio"  id="customRadio3" name="cheapest_mode" class="custom-control-input courier_priority" value="air" <?php echo set_radio('cheapest_mode', 'air', ((!empty($rule->cheapest_mode) && $rule->cheapest_mode == 'air') ? TRUE : FALSE)); ?>>
                                    <label class="custom-control-label" for="customRadio3"><i class="mdi mdi-airplane"></i> Air</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="alert alert-info fade show" role="alert">
                                <div class="custom-control custom-radio">
                                    <input type="radio"  id="customRadio4" name="cheapest_mode" class="custom-control-input courier_priority" value="surface" <?php echo set_radio('cheapest_mode', 'surface', ((!empty($rule->cheapest_mode) && $rule->cheapest_mode == 'surface') ? TRUE : FALSE)); ?>>
                                    <label class="custom-control-label" for="customRadio4"><i class="mdi mdi-truck"></i> Surface</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="alert alert-info fade show" role="alert">
                                <div class="custom-control custom-radio">
                                    <input type="radio"  id="customRadio5" name="cheapest_mode" class="custom-control-input courier_priority" value="any" <?php echo set_radio('cheapest_mode', 'any', ((!empty($rule->cheapest_mode) && $rule->cheapest_mode == 'any') ? TRUE : FALSE)); ?>>
                                    <label class="custom-control-label" for="customRadio5">Any Mode</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row custom_form" <?php if (empty($rule->priority_type) || $rule->priority_type != 'custom') { ?>style="display: none;" <?php } ?>>
                        <div class="form-group col-sm-2">
                            <label for="inputPassword" class="col-form-label">Within City</label>
                            <select name="z1_mode" class="custom-select">
                                <option value="">Select</option>
                                <option value="cheapest_air" <?php echo set_select('z1_mode', 'cheapest_air', ((!empty($rule->z1_mode) && $rule->z1_mode == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                <option value="cheapest_surface" <?php echo set_select('z1_mode', 'cheapest_surface', ((!empty($rule->z1_mode) && $rule->z1_mode == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                <option value="cheapest_any" <?php echo set_select('z1_mode', 'cheapest_any', ((!empty($rule->z1_mode) && $rule->z1_mode == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                <option value="" disabled="">--------------</option>
                                <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                    <option value="<?= $cd_key; ?>" <?php echo set_select('z1_mode', $cd_key, ((!empty($rule->z1_mode) && $rule->z1_mode == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-sm-2">
                            <label for="inputPassword" class="col-form-label">Within State</label>
                            <select name="z2_mode" class="custom-select">
                                <option value="">Select</option>
                                <option value="cheapest_air" <?php echo set_select('z2_mode', 'cheapest_air', ((!empty($rule->z2_mode) && $rule->z2_mode == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                <option value="cheapest_surface" <?php echo set_select('z2_mode', 'cheapest_surface', ((!empty($rule->z2_mode) && $rule->z2_mode == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                <option value="cheapest_any" <?php echo set_select('z2_mode', 'cheapest_any', ((!empty($rule->z2_mode) && $rule->z2_mode == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                <option value="" disabled="">--------------</option>
                                <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                    <option value="<?= $cd_key; ?>" <?php echo set_select('z2_mode', $cd_key, ((!empty($rule->z2_mode) && $rule->z2_mode == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-sm-2">
                            <label for="inputPassword" class="col-form-label">Metro To Metro</label>
                            <select name="z3_mode" class="custom-select">
                                <option value="">Select</option>
                                <option value="cheapest_air" <?php echo set_select('z3_mode', 'cheapest_air', ((!empty($rule->z3_mode) && $rule->z3_mode == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                <option value="cheapest_surface" <?php echo set_select('z3_mode', 'cheapest_surface', ((!empty($rule->z3_mode) && $rule->z3_mode == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                <option value="cheapest_any" <?php echo set_select('z3_mode', 'cheapest_any', ((!empty($rule->z3_mode) && $rule->z3_mode == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                <option value="" disabled="">--------------</option>
                                <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                    <option value="<?= $cd_key; ?>" <?php echo set_select('z3_mode', $cd_key, ((!empty($rule->z3_mode) && $rule->z3_mode == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-sm-2">
                            <label for="inputPassword" class="col-form-label">Rest of India</label>
                            <select name="z4_mode" class="custom-select">
                                <option value="">Select</option>
                                <option value="cheapest_air" <?php echo set_select('z4_mode', 'cheapest_air', ((!empty($rule->z4_mode) && $rule->z4_mode == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                <option value="cheapest_surface" <?php echo set_select('z4_mode', 'cheapest_surface', ((!empty($rule->z4_mode) && $rule->z4_mode == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                <option value="cheapest_any" <?php echo set_select('z4_mode', 'cheapest_any', ((!empty($rule->z4_mode) && $rule->z4_mode == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                <option value="" disabled="">--------------</option>
                                <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                    <option value="<?= $cd_key; ?>" <?php echo set_select('z4_mode', $cd_key, ((!empty($rule->z4_mode) && $rule->z4_mode == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-sm-2">
                            <label for="inputPassword" class="col-form-label">North East, J&K</label>
                            <select name="z5_mode" class="custom-select">
                                <option value="">Select</option>
                                <option value="cheapest_air" <?php echo set_select('z5_mode', 'cheapest_air', ((!empty($rule->z5_mode) && $rule->z5_mode == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                <option value="cheapest_surface" <?php echo set_select('z5_mode', 'cheapest_surface', ((!empty($rule->z5_mode) && $rule->z5_mode == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                <option value="cheapest_any" <?php echo set_select('z5_mode', 'cheapest_any', ((!empty($rule->z5_mode) && $rule->z5_mode == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                <option value="" disabled="">--------------</option>
                                <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                    <option value="<?= $cd_key; ?>" <?php echo set_select('z5_mode', $cd_key, ((!empty($rule->z5_mode) && $rule->z5_mode == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="row m-t-20">
                        <div class="col-sm-12 text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
            </div>

        </div>
    </div>
</div>
</div>


<script>
    $("input[name='priority_type']").click(function () {
        var radioValue = $("input[name='priority_type']:checked").val();
        $('.custom_form').hide();
        $('.cheapest_form').hide();
        if (radioValue == 'custom') {
            $('.custom_form').show();
        } else if (radioValue == 'cheapest') {
            $('.cheapest_form').show();
        }
    });

</script>

