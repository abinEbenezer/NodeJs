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

<div class="row m-t-10 action_row_default">

    <div class="col-sm-6">
        <form method="get" action="<?= base_url('admin/pnl/v/profit_loss') ?>">
            <div class="row" id="filter_row">
                <div class="col-sm-4">

                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12 form-control-sm">
                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

                </div>
                <div class="col-sm-3">
                    <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                    <a href="<?= base_url('admin/pnl/v/profit_loss'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
                </div>

            </div>
        </form>

    </div>


    <div class="col-sm-3 text-right">
        <input type="text" id="searchDatatable" autocomplete="off" class="form-control form-control-sm" placeholder="Search by seller name">
    </div>
</div>
<form id="apply_weight_by_user_ids">
    <input type="hidden" name="start_date" value="<?= $filter['start_date'] ?>">
    <input type="hidden" name="end_date" value="<?= $filter['end_date'] ?>">

    <div class="row p-t-10 m-t-10  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
        <div class="col-sm-12">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                </div>
                <div class="input-group-append">
                    <button type="submit" class="btn btn-outline-dark"><i class="mdi mdi-weight"></i> Apply Weight</button>
                </div>

            </div>
        </div>
    </div>

    <div class="row  m-t-10">

        <div class="col-sm-12 table-responsive">
            <table class="table table-hover table-sm datatable table-bordered">
                <thead>
                    <tr>
                        <th>Seller Name</th>
                        <th>Wallet Balance</th>
                        <th>Seller Charged</th>
                        <th>Fees Refunded</th>
                        <th>Courier Billed</th>
                        <th>P&L Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $record) {
                    ?>
                            <tr>
                                <td><?= ucwords($record->company_name . '(' . $record->fname . ' ' . $record->lname . ')') ?></td>
                                <td><?= round($record->wallet_balance, 2); ?></td>
                                <td><?= round($record->fee_charged, 2); ?></td>
                                <td><?= round($record->fee_refunded, 2); ?></td>
                                <td><?= round($record->courier_billed, 2); ?></td>
                                <td><?= round(($record->fee_charged - $record->fee_refunded) - $record->courier_billed, 2) ?></td>
                                <td>
                                    <?php
                                    $url =
                                        array(
                                            'filter' => array(
                                                'start_date' => $filter['start_date'],
                                                'end_date' => $filter['end_date'],
                                                'seller_id' => $record->user_id,
                                            )
                                        );
                                    ?>

                                    <a href="admin/pnl/export_seller_awb?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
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
</form>