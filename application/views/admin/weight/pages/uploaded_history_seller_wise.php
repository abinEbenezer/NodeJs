<style>
    .dataTables_filter {
        display: none;
        width: 50%;
        float: right;
        text-align: right;
    }

    .dataTables_paginate {
        float: right;
        text-align: right;
    }
</style>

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



<div class="row  m-t-10">

    <div class="col-sm-12 table-responsive">
        <table class="table table-hover table-sm datatable table-bordered">
            <thead>
                <tr>
                    <th>Seller Name</th>
                    <th>Shipment Count</th>
                    <th>Applied Charges (FWD)</th>
                    <th>Applied Charges (RTO)</th>
                    <th>Pending Charges (FWD)</th>
                    <th>Pending Charges (RTO)</th>
                    <th>Remittance on Hold</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    foreach ($records as $record) {
                ?>
                        <tr>
                            <td><?= ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')'); ?></td>
                            <td><?= $record->total_shipments; ?></td>
                            <td><?= round($record->extra_weight_charges); ?></td>
                            <td><?= round($record->rto_extra_weight_charges); ?></td>
                            <td><?= round($record->pending_weight_charges); ?></td>
                            <td><?= round($record->pending_rto_weight_charges); ?></td>
                            <td><?= round($record->remittance_on_hold_amount); ?></td>
                            <td>
                                <?php
                                $url = array(
                                    'filter' => array(
                                        'start_date' => $filter['start_date'],
                                        'end_date' => $filter['end_date'],
                                        'view_by' => 'awb',
                                        'seller_id' => $record->user_id
                                    )
                                );
                                ?>
                                <a href="admin/weight/v/weight_uploaded?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                            </td>

                        </tr>
                <?php
                    }
                }
                ?>

            </tbody>
        </table>
    </div>

</div>