<form method="get" action="<?= base_url('admin/weight/v/upload_history'); ?>">
    <div class="row m-t-15 m-b-10">
        <div class="col-sm-2">

            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12 form-control-sm">
            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>

        <div class="col-sm-3">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('admin/weight/v/upload_history'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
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
                <button type="button" class="btn btn-outline-dark"><i class="mdi mdi-weight"></i> Apply Weight</button>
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
                    <th>Weight Upload Date</th>
                    <th>Seller</th>
                    <th>Seller Entered Weight</th>
                    <th>Courier Weight</th>
                    <th>Courier</th>
                    <th>Product</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    foreach ($records as $record) {
                ?>
                        <tr>
                            <td><input value="<?= $record->shipment_id; ?>" type="checkbox" class="multiple_checkboxes" name="shipment_ids"></td>
                            <td><?= date('Y-m-d', $record->weight_upload_date); ?></td>
                            <td><a class="text-info" href="admin/users/viewuser/<?= $record->user_id; ?>" target="_blank"> <?= ucwords($record->company_name); ?> (<?= ucwords($record->fname . ' ' . $record->lname); ?>) </a> </td>
                            <td style="min-width:100px;"><b>Weight</b> <?= (!empty($record->package_weight)) ? $record->package_weight : '0'; ?>g<br />
                                <b>Charged Weight </b> <?= (!empty($record->calculated_weight)) ? $records->calculated_weight : '0'; ?>g<br />
                                <b>LxBxH</b>: <?= (!empty($record->package_length)) ? $record->package_length : '0'; ?>x<?= (!empty($record->package_breadth)) ? $record->package_breadth : '0'; ?>x<?= (!empty($record->package_height)) ? $record->package_height : '0'; ?>
                            </td>
                            <td style="min-width:150px;"><b>Billed Weight</b> <?= (!empty($record->courier_billed_weight)) ? $record->courier_billed_weight : '0'; ?>g<br />
                                <b>Actual Weight</b> <?= (!empty($record->courier_actual_weight)) ? $record->courier_actual_weight : '0'; ?>g<br />
                                <b>Vol. Weight</b> <?= (!empty($record->courier_volumetric_weight)) ? $record->courier_volumetric_weight : '0'; ?>g<br />
                                <b>LxBxH:</b> <?= (!empty($record->courier_length)) ? $record->courier_length : '0'; ?>x<?= (!empty($record->courier_breadth)) ? $record->courier_breadth : '0'; ?>x<?= (!empty($record->courier_height)) ? $record->courier_height : '0'; ?>
                            </td>
                            <td><?= ucwords($record->courier_name); ?><br />
                                <b><a class="text-primary" href="#"><?= $record->awb_number; ?></a></b>
                            </td>
                            <td>
                                <span data-toggle="tooltip" data-html="true" title="<?= ucwords($record->product_name) ?>">
                                    <?= ucwords(mb_strimwidth($record->product_name, 0, 30, "...")); ?>
                                </span>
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