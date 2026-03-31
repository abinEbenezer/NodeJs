<?php
$courier_list = array();
$courier_dropdown = array();
$courier_names = array(
    'cheapest_air' => 'Cheapest (Air)',
    'cheapest_surface' => 'Cheapest (Surface)',
    'cheapest_any' => 'Cheapest (Any)',
);

if (!empty($couriers)) {
    foreach ($couriers as $courier) {
        $courier_list[$courier->id] = $courier;
        $courier_dropdown[$courier->id] = $courier->name;
        $courier_names[$courier->id] = $courier->name;
    }
}
?>

<?php
$filter_fields = array(
    '' => 'Select',
    'payment_type' => 'Payment Mode',
    'order_amount' => 'Order Amount',
    'pickup_pincode' => 'Pickup Pincode',
    'delivery_pincode' => 'Delivery Pincode',
    'zone' => 'Zone',
    'weight' => 'Weight',
    'product_name' => 'Product Name',
    'product_sku' => 'Product SKU',
);

$filter_conditions = array(
    '' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
        'starts_with' => 'Starts with',
        'greater_than' => 'Greater than',
        'less_than' => 'Less than',
    ),
    'default' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
        'starts_with' => 'Starts with',
        'greater_than' => 'Greater than',
        'less_than' => 'Less than',
    ),

    'payment_type' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
    ),
    'state' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
    ),
    'zone' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
    ),
    'order_amount' => array(
        'greater_than' => 'Greater than',
        'less_than' => 'Less than',
    ),
    'weight' => array(
        'greater_than' => 'Greater than',
        'less_than' => 'Less than',
    ),
    'pickup_pincode' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
        'any_of' => 'Any of (Comma Separated)',
    ),
    'delivery_pincode' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
        'starts_with' => 'Starts with',
        'any_of' => 'Any of (Comma Separated)',
    ),
    'product_name' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
        'starts_with' => 'Starts with',
        'contain' => 'Contain word',
        'any_of' => 'Any of (Comma Separated)',
    ),
    'product_sku' => array(
        'is' => 'Is',
        'is_not' => 'Is not',
        'starts_with' => 'Starts with',
        'contain' => 'Contain word',
        'any_of' => 'Any of (Comma Separated)',
    ),
);

$filter_values = array(
    'payment_type' => array(
        '' => 'Select',
        'cod' => 'COD',
        'prepaid' => 'Prepaid',
        'reverse' => 'Reverse',
    ),
    'zone' => array(
        '' => 'Select',
        'z1' => 'Z1',
        'z2' => 'Z2',
        'z3' => 'Z3',
        'z4' => 'Z4',
        'z5' => 'Z5',
    )
);



?>
<div class="row">
    <div class="col-sm-6">
        <div class="list-group">
            <?php
            if (!empty($filters)) {
                $c = 1;
                foreach ($filters as $filter) {
                    $filter_rules = $filter->conditions;
                    $conditions = array();
                    foreach ($filter_rules as $f_rl) {
                        $conditions[] = ucwords((array_key_exists($f_rl->field, $filter_fields) ? $filter_fields[$f_rl->field] : '')
                            . ' ' . (array_key_exists($f_rl->condition, $filter_conditions[$f_rl->field]) ? $filter_conditions[$f_rl->field][$f_rl->condition] : '')
                            . ' ' . $f_rl->value);
                    }
            ?>
                    <a href="allocation/v/edit_rule/<?= $filter->id; ?>" class="list-group-item list-group-item-action flex-column align-items-start <?= (!empty($edit_id) && $edit_id == $filter->id) ? 'active' : ''; ?>">
                        <div class="row border-bottom p-all-10 m-b-10">
                            <div class="col-sm-8 d-flex w-100   justify-content-between ">
                                <h5 class="mb-1"><?= $c; ?>. <?= ucwords($filter->filter_name); ?></h5>
                            </div>
                            <div class="col-sm-2">
                                <i class="mdi mdi-arrow-up"></i> #<?= $filter->priority; ?>
                            </div>
                            <div class="col-sm-2 text-right">
                                <label class="cstm-switch">
                                    <input type="checkbox" data-rule-id="<?= $filter->id; ?>" <?php if ($filter->status == '1') {
                                                                                                    echo 'checked';
                                                                                                } ?> name="option" value="<?= $filter->status ?>" class="cstm-switch-input">
                                    <span class="cstm-switch-indicator bg-success "></span>
                                </label>
                            </div>
                        </div>
                        <p class="mb-1"><?= implode(" <b>" . strtoupper($filter->filter_type) . "</b> ", $conditions) ?> </p>
                        <div class="row">

                            <?php for ($j = 1; $j <= 4; $j++) {
                                echo "<div class='col-sm-6'>";
                                echo "<b>Priority {$j}</b>: ";
                                $p = 'courier_priority_' . $j;
                                echo (array_key_exists($filter->{$p}, $courier_names)) ? $courier_names[$filter->{$p}] : 'No Set';
                                echo '</div>';
                            } ?>
                        </div>

                        </p>
                    </a>


                <?php
                    $c++;
                }
            } else {
                ?>
                <b>No rules found. Add one using form give at right side.</b>
            <?php } ?>
        </div>
    </div>
    <div class="col-sm-6">
        <form method="post" class="create_new_order_filter_form" id="create_new_order_filter_form">
            <input type="hidden" name="filter_id" value="<?= (!empty($edit_id)) ? $edit_id : '' ?>">
            <div class="card">
                <div class="card-header bg-gray-300 ">
                    <h5><?= (!empty($edit_id)) ? 'Edit' : 'Add New'; ?> Shipping Rule</h5>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-sm-8">

                            <label for="inputPassword" class="col-form-label">Rule Name</label>
                            <input type="text" class="form-control" required="" name="name" value="<?php if (!empty($edit_data->filter_name)) echo $edit_data->filter_name; ?>">
                        </div>
                        <div class="form-group col-sm-4">

                            <label for="inputPassword" class="col-form-label">Set Priority</label>
                            <input type="number" class="form-control" required="" name="priority" value="<?php if (!empty($edit_data->priority)) echo $edit_data->priority; ?>">
                        </div>
                    </div>


                    <div class="form-row p-l-30 border-top p-t-20">
                        <div class="custom-control custom-radio col-sm-6">
                            <input type="radio" required="" id="customRadio1" name="filter_type" class="custom-control-input courier_priority" <?php echo set_radio('filter_type', 'or', ((empty($edit_data->filter_type) || $edit_data->filter_type == 'or') ? TRUE : FALSE)); ?> value="or">
                            <label class="custom-control-label" for="customRadio1">Match Any of the Below</label>
                        </div>
                        <div class="custom-control custom-radio col-sm-6">
                            <input type="radio" required="" id="customRadio2" name="filter_type" class="custom-control-input courier_priority" <?php echo set_radio('filter_type', 'and', ((!empty($edit_data->filter_type) && $edit_data->filter_type == 'and') ? TRUE : FALSE)); ?> value="and">
                            <label class="custom-control-label" for="customRadio2">Match All of the Below</label>
                        </div>
                    </div>

                    <div class="card-body  filter-body">
                        <?php
                        $edit_rules_count = '1';
                        if (!empty($edit_data->conditions)) {
                            $edit_conditions = $edit_data->conditions;
                            $edit_rules_count = count($edit_conditions);
                        }
                        ?>
                        <?php for ($i = 0; $i < $edit_rules_count; $i++) { ?>
                            <div class="row bg-gray-300 p-t-20 m-b-10 <?php if ($i > 0) echo 'border-top border-light '; ?>" id="filter_number_<?= $i; ?>">
                                <div class="col-sm-6">
                                    <div class="form-group">

                                        <?php
                                        $js = 'class="custom-select" required onchange="on_field_change(' . $i . ',this.value)" ';
                                        echo form_dropdown("filter[{$i}][field]", $filter_fields, (!empty($edit_conditions[$i]->field)) ? $edit_conditions[$i]->field : '', $js);
                                        ?>

                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">

                                        <?php
                                        $js = 'class="custom-select" required id="filter_' . $i . '_conditions"';
                                        echo form_dropdown("filter[{$i}][condition]", (!empty($edit_conditions[$i]->field)) ? $filter_conditions[$edit_conditions[$i]->field] : $filter_conditions[''], (!empty($edit_conditions[$i]->condition)) ? $edit_conditions[$i]->condition : '', $js);
                                        ?>

                                    </div>
                                </div>
                                <div class="col-sm-10">
                                    <div class="form-group" id="filter_<?= $i; ?>_value">
                                        <?php if ((!empty($edit_conditions[$i]->field))  && !empty($filter_values[$edit_conditions[$i]->field])) { ?>

                                            <?php
                                            $js = 'class="custom-select" required';
                                            echo form_dropdown("filter[{$i}][value]", $filter_values[$edit_conditions[$i]->field], (!empty($edit_conditions[$i]->value)) ? $edit_conditions[$i]->value : '', $js);
                                            ?>

                                        <?php } else { ?>

                                            <textarea class="form-control" rows="1" required="" name="filter[<?= $i; ?>][value]" placeholder=""><?= (!empty($edit_conditions[$i]->value)) ? $edit_conditions[$i]->value : '' ?></textarea>

                                        <?php }  ?>
                                    </div>
                                </div>
                                <?php if ($i > 0) { ?>
                                    <div class="col-sm-2 text-right">
                                        <button type="button" class="btn btn-link btn-sm" onclick="deleteFilterRow('<?= $i; ?>');"><i class="mdi mdi-delete-circle mdi-18px"></i></button>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>

                    </div>
                    <div class="form-row border-bottom">
                        <div class="form-group col-sm-12 text-center">
                            <button type="button" class="btn-outline-info btn-rounded-circle btn-sm btn add_new_condition"><i class="mdi mdi-plus"></i></button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row m-b-10">
                            <div class="col-sm-12">
                                <h5>Courier Priority</h5>
                            </div>
                        </div>
                        <div class=" row bg-gray-300 p-t-20 m-b-10">
                            <div class="form-group col-sm-6">
                                <label for="inputPassword" class="col-form-label">Priority 1</label>
                                <select name="courier_priority_1" required class="custom-select">
                                    <option value="">Select</option>
                                    <!-- <option value="cheapest_air" <?php echo set_select('courier_priority_1', 'cheapest_air', ((!empty($edit_data->courier_priority_1) && $edit_data->courier_priority_1 == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                    <option value="cheapest_surface" <?php echo set_select('courier_priority_1', 'cheapest_surface', ((!empty($edit_data->courier_priority_1) && $edit_data->courier_priority_1 == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                    <option value="cheapest_any" <?php echo set_select('courier_priority_1', 'cheapest_any', ((!empty($edit_data->courier_priority_1) && $edit_data->courier_priority_1 == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                    <option value="" disabled="">--------------</option> -->
                                    <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                        <option value="<?= $cd_key; ?>" <?php echo set_select('courier_priority_1', $cd_key, ((!empty($edit_data->courier_priority_1) && $edit_data->courier_priority_1 == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="inputPassword" class="col-form-label">Priority 2</label>
                                <select name="courier_priority_2" required class="custom-select">
                                    <option value="">Select</option>
                                    <!-- <option value="cheapest_air" <?php echo set_select('courier_priority_2', 'cheapest_air', ((!empty($edit_data->courier_priority_2) && $edit_data->courier_priority_2 == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                    <option value="cheapest_surface" <?php echo set_select('courier_priority_2', 'cheapest_surface', ((!empty($edit_data->courier_priority_2) && $edit_data->courier_priority_2 == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                    <option value="cheapest_any" <?php echo set_select('courier_priority_2', 'cheapest_any', ((!empty($edit_data->courier_priority_2) && $edit_data->courier_priority_2 == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                    <option value="" disabled="">--------------</option> -->
                                    <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                        <option value="<?= $cd_key; ?>" <?php echo set_select('courier_priority_2', $cd_key, ((!empty($edit_data->courier_priority_2) && $edit_data->courier_priority_2 == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="inputPassword" class="col-form-label">Priority 3</label>
                                <select name="courier_priority_3" class="custom-select">
                                    <option value="">Select</option>
                                    <!-- <option value="cheapest_air" <?php echo set_select('courier_priority_3', 'cheapest_air', ((!empty($edit_data->courier_priority_3) && $edit_data->courier_priority_3 == 'cheapest_air') ? TRUE : FALSE)); ?>>Cheapest (Air)</option>
                                    <option value="cheapest_surface" <?php echo set_select('courier_priority_3', 'cheapest_surface', ((!empty($edit_data->courier_priority_3) && $edit_data->courier_priority_3 == 'cheapest_surface') ? TRUE : FALSE)); ?>>Cheapest (Surface)</option>
                                    <option value="cheapest_any" <?php echo set_select('courier_priority_3', 'cheapest_any', ((!empty($edit_data->courier_priority_3) && $edit_data->courier_priority_3 == 'cheapest_any') ? TRUE : FALSE)); ?>>Cheapest (Any)</option>
                                    <option value="" disabled="">--------------</option> -->
                                    <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                        <option value="<?= $cd_key; ?>" <?php echo set_select('courier_priority_3', $cd_key, ((!empty($edit_data->courier_priority_3) && $edit_data->courier_priority_3 == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="inputPassword" class="col-form-label">Priority 4</label>
                                <select name="courier_priority_4" class="custom-select">
                                    <option value="">Select</option>
                                    <?php foreach ($courier_dropdown as $cd_key => $cd) { ?>
                                        <option value="<?= $cd_key; ?>" <?php echo set_select('courier_priority_4', $cd_key, ((!empty($edit_data->courier_priority_4) && $edit_data->courier_priority_4 == $cd_key) ? TRUE : FALSE)); ?>><?= $cd; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="allocation/v/rules" class="btn btn-secondary">Cancel</a>
                    <?php if (!empty($edit_id)) { ?>
                        <button type="button" class="btn btn-outline-danger delete_order_filter" data-filter-id="<?= $edit_id; ?>"><i class="mdi mdi-delete-circle"></i></button>
                    <?php } ?>
                </div>
            </div>


        </form>
    </div>

</div>

<script>
    $(".create_new_order_filter_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'allocation/add_filter',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    window.location.href = 'allocation/v/rules';
                else if (data.error) {
                    $(".admin-content").alertNotify({
                        message: data.error,
                        type: 'danger',
                        dismiss: true
                    })
                }

            }
        });
    });
    $(".delete_order_filter").click(function(event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var filter_id = $(this).attr('data-filter-id');
        $.ajax({
            url: 'allocation/delete_rule',
            type: "POST",
            data: {
                filter_id: filter_id,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    window.location.href = 'allocation/v/rules';
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    var x = <?= $i; ?>;
    $('.add_new_condition').click(function() {
        var fieldHTML = '<div class="row bg-gray-300 p-t-20 m-b-10 border-top border-light" id="filter_number_' + x + '"><div class="col-sm-6"><div class="form-group"><select name="filter[' + x + '][field]" onchange="on_field_change(' + x + ',this.value)" required class="custom-select"><?php
                                                                                                                                                                                                                                                                                                foreach ($filter_fields as $f_key => $ff) {
                                                                                                                                                                                                                                                                                                    echo '<option value="' . $f_key . '">' . $ff . '</option>';
                                                                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                                                                ?>\
                            </select>\
                        </div>\
                    </div>\
                    <div class="col-sm-6">\
                        <div class="form-group">\
                          <select name="filter[' + x + '][condition]" id="filter_' + x + '_conditions" required class="custom-select">\
                            </select>\
                        </div>\
                    </div>\
                    <div class="col-sm-10">\
                        <div class="form-group" id="filter_' + x + '_value">\
                            <textarea class="form-control" rows="1" required="" name="filter[' + x + '][value]" placeholder=""></textarea>\
                                <small  id="filter_' + x + '_help_text" class="form-text text-muted"></small>\
                        </div>\
                    </div>\
                    <div class="col-sm-2 text-right">\
                        <button type="button" class="btn btn-link btn-sm" onclick="deleteFilterRow(' + x + ');"><i class="mdi mdi-delete-circle mdi-18px"></i></button>\
                    </div></div></div>';
        x++;
        $('.filter-body').append(fieldHTML);
    });

    function deleteFilterRow(id) {
        var element = document.getElementById("filter_number_" + id);
        element.parentNode.removeChild(element);
    }

    function on_field_change(row = false, value = false) {
        var options = '';

        var values_options = '<textarea class="form-control" rows="1" required="" name="filter[' + row + '][value]" placeholder=""></textarea>';
        document.getElementById("filter_" + row + "_value").innerHTML = values_options;

        switch (value) {
            case 'payment_type':
                options = '<?php
                            foreach ($filter_conditions['payment_type'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                var values_options = '<select name="filter[' + row + '][value]" class="custom-select" required=""><?php
                                                                                                                    foreach ($filter_values['payment_type'] as $c_key => $fc) {
                                                                                                                        echo '<option value="' . $c_key . '">' . $fc . '</option>';
                                                                                                                    }
                                                                                                                    ?></select>';
                document.getElementById("filter_" + row + "_value").innerHTML = values_options;
                break;

            case 'order_amount':
                options = '<?php
                            foreach ($filter_conditions['order_amount'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            case 'pickup_pincode':
                options = '<?php
                            foreach ($filter_conditions['pickup_pincode'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            case 'delivery_pincode':
                options = '<?php
                            foreach ($filter_conditions['delivery_pincode'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            case 'state':
                options = '<?php
                            foreach ($filter_conditions['state'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            case 'zone':
                options = '<?php
                            foreach ($filter_conditions['zone'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                var values_options = '<select name="filter[' + row + '][value]" class="custom-select" required=""><?php
                                                                                                                    foreach ($filter_values['zone'] as $c_key => $fc) {
                                                                                                                        echo '<option value="' . $c_key . '">' . $fc . '</option>';
                                                                                                                    }
                                                                                                                    ?></select>';
                document.getElementById("filter_" + row + "_value").innerHTML = values_options;

                break;
            case 'weight':
                options = '<?php
                            foreach ($filter_conditions['weight'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            case 'product_name':
                options = '<?php
                            foreach ($filter_conditions['product_name'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            case 'product_sku':
                options = '<?php
                            foreach ($filter_conditions['product_sku'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
                break;
            default:
                options = '<?php
                            foreach ($filter_conditions['default'] as $c_key => $fc) {
                                echo '<option value="' . $c_key . '">' . $fc . '</option>';
                            }
                            ?>';
        }

        document.getElementById("filter_" + row + "_conditions").innerHTML = options;
    }

    $('.cstm-switch-input').change(function() {
        var rule_id = $(this).attr('data-rule-id');
        var status = 0;
        if ($(this).is(':checked'))
            var status = 1;

        $.ajax({
            url: 'allocation/change_status',
            type: "POST",
            data: {
                rule_id: rule_id,
                status: status,
            },
            cache: false,
            success: function(data) {
                if (data.error) {
                    $(".admin-content").alertNotify({
                        message: data.error,
                        type: 'danger',
                        dismiss: true
                    });
                }

            }
        });
    });
</script>