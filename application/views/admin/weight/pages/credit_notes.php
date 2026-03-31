<form method="get" action="<?= base_url('admin/weight/v/credit_notes'); ?>">
    <div class="row m-t-15 m-b-10">
        <div class="col-sm-2">

            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12 form-control-sm">
            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>

        <div class="col-sm-3">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('admin/weight/v/credit_notes'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
    </div>
</form>
<div class="row m-t-10">
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    foreach ($records as $record) {
                ?>
                        <tr>
                            <td><?= date('Y-m-d H:i', $record->credit_created); ?></td>
                            </td>
                            <td><?= round($record->credit_amount); ?></td>
                            <td>

                                <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-download"></i> Export
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" target="_blank" href="admin/weight/export_credit_notes/seller/<?= $record->group_id; ?>">Seller Wise</a>
                                    <a class="dropdown-item" target="_blank" href="admin/weight/export_credit_notes/awb/<?= $record->group_id; ?>">AWB Wise</a>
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