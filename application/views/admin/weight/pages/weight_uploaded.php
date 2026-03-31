<form method="get" action="<?= base_url('admin/weight/v/weight_uploaded'); ?>">
    <div class="row m-t-15 m-b-10">
        <div class="col-sm-2">

            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12 form-control-sm">
            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>
        <div class="form-group col-sm-3">
            <select name="filter[seller_id]" class="form-control js-select2 form-control-sm" style="width: 100% !important;">
                <option value="">Select Seller</option>
                <?php
                foreach ($users as $values) {
                    $sellerid = '';
                    if (!empty($filter['seller_id']))
                        $sellerid = $filter['seller_id'];
                ?>
                    <option <?php if ($sellerid == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="col-sm-2">
            <?php
            $comparison = array(
                'seller' => 'Seller Wise',
                'awb' => 'AWB Wise',
            );
            $js = "class='form-control'";
            echo form_dropdown("filter[view_by]", $comparison, (!empty($filter['view_by'])) ? $filter['view_by'] : 'seller', $js);
            ?>

        </div>
        <div class="col-sm-3">
            <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control form-control-sm" placeholder="AWB Separated by comma">
        </div>

        <div class="col-sm-2">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('admin/weight/v/weight_uploaded'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
    </div>
</form>
<div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
    <div class="col-sm-12">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
            </div>
            <div class="input-group-append">
                <?php if (in_array('weight_apply_pending_charges', $user_details->permissions)) { ?>
                    <button type="button" class="btn btn-outline-dark apply_weight_charges_button" data-action="apply"><i class="mdi mdi-cash"></i> Apply Pending Charges</button>
                <?php } ?>
                <?php if (in_array('weight_revert_charges', $user_details->permissions)) { ?>
                    <button type="button" class="btn btn-outline-dark apply_weight_charges_button" data-action="reverse"><i class="mdi mdi-undo-variant"></i> Revert Weight Charges</button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="row m-t-10">
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                    <th>Weight Applied Date</th>
                    <th>AWB</th>
                    <th>Seller</th>
                    <th>Seller Entered Weight</th>
                    <th>Courier Weight</th>
                    <th>Charges Applied</th>
                    <th>Weight Charges</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    foreach ($records as $record) {
                ?>
                        <tr>
                            <td><input value="<?= $record->shipment_id; ?>" type="checkbox" class="multiple_checkboxes" name="shipment_ids"></td>
                            <td><?= date('Y-m-d', $record->weight_applied_date); ?></td>
                            <td><?= ucwords($record->courier_name); ?><br />
                                <b><a target="_blank" class="text-primary" href="shipping/tracking/<?= $record->awb_number; ?>"><?= $record->awb_number; ?></a></b>
                            </td>

                            <td><a class="text-info" href="admin/users/viewuser/<?= $record->user_id; ?>" target="_blank"> <?= ucwords($record->company_name); ?> (<?= ucwords($record->fname . ' ' . $record->lname); ?>) </a> </td>
                            <td style="min-width:100px;">
                                <b>LxBxH</b>: <?= (!empty($record->package_length)) ? $record->package_length : '0'; ?>x<?= (!empty($record->package_breadth)) ? $record->package_breadth : '0'; ?>x<?= (!empty($record->package_height)) ? $record->package_height : '0'; ?><br />
                                <b>Weight</b> <?= (!empty($record->package_weight)) ? $record->package_weight : '0'; ?>g<br />
                                <b>Billed Weight </b> <?= (!empty($record->calculated_weight)) ? $record->calculated_weight : '0'; ?>g
                            </td>
                            <td style="min-width:150px;"><b>Billed Weight</b> <?= (!empty($record->courier_billed_weight)) ? $record->courier_billed_weight : '0'; ?>g<br />
                                <b>Actual Weight</b> <?= (!empty($record->courier_actual_weight)) ? $record->courier_actual_weight : '0'; ?>g<br />
                                <b>Vol. Weight</b> <?= (!empty($record->courier_volumetric_weight)) ? $record->courier_volumetric_weight : '0'; ?>g<br />
                                <b>LxBxH:</b> <?= (!empty($record->courier_length)) ? $record->courier_length : '0'; ?>x<?= (!empty($record->courier_breadth)) ? $record->courier_breadth : '0'; ?>x<?= (!empty($record->courier_height)) ? $record->courier_height : '0'; ?>
                            </td>
                            <td>
                                <?= ($record->pending_weight_charges > 0) ? 'No' : 'Yes'; ?>
                            </td>
                            <td>
                                <?php
                                if ($record->pending_weight_charges > 0) {
                                ?>
                                    <b>Forward</b> : <?= round($record->pending_weight_charges, 2); ?><br />
                                    <?php if ($record->ship_status == 'rto') { ?>
                                        <b>RTO</b> : <?= round($record->pending_weight_charges, 2); ?><br />
                                    <?php } ?>
                                <?php

                                } else {
                                ?>
                                    <b>Forward</b> : <?= round($record->extra_weight_charges, 2); ?><br />
                                    <?php if ($record->ship_status == 'rto') { ?>
                                        <b>RTO</b> : <?= round($record->rto_extra_weight_charges, 2); ?><br />
                                    <?php } ?>
                                <?php } ?>

                            </td>
                            <td>
                                <?php
                                $url =
                                    array(
                                        'filter' => array(
                                            'start_date' => '2019-10-01',
                                            'end_date' => date('Y-m-d'),
                                            'awb_no' => $record->awb_number,
                                        ),
                                    );
                                ?>
                                <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    View
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" target="_blank" href="admin/shipping/all?<?= http_build_query($url) ?>">View Shipment</a>
                                    <a class="dropdown-item" target="_blank" href="admin/billing/v/shipping_charges?<?= http_build_query($url) ?>">Shipping Charges</a>
                                </div>
                            </td>

                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td class="text-center" colspan="11">No Records Found</td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-sm-12 col-md-6">
        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
    </div>
    <div class="col-sm-12 col-md-6">
        <ul class="pagination" style="float: right;
            margin-right: 0px;">
            <?php if (isset($pagination)) { ?>
                <?php echo $pagination ?>
            <?php } ?>
        </ul>
    </div>
</div>

<script>
    $('.apply_weight_charges_button').on('click', function(event) {
        event.preventDefault();

        var action = $(this).attr('data-action');

        var shipment_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipment_ids.push($(this).val());
        });
        if (shipment_ids.length < 1) {
            alert('Please select records');
            return;
        }

        if (!confirm("Are you sure?"))
            return;


        $.ajax({
            url: 'admin/weight/apply_pending_weight_charges',
            type: "POST",
            data: {
                shipping_ids: shipment_ids,
                action: action
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
</script>