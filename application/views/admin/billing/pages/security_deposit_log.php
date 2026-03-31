<div class="col-sm-12 text-right">
<?php if (in_array('security_deposit_export', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/billing/export_security_deposite_log'); ?><?php
                if (!empty($filter)) {
                    echo "?" . http_build_query($_GET);
                }
                ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php } ?>
</div>

<?php if (in_array('security_deposit_log', $user_details->permissions)) { ?>
    <form method="get" action="<?= base_url('admin/billing/v/security_deposit_log'); ?>">
        <div class="row">
            <div class="col-sm-2">
                <label class="font-secondary">Date </label>
                <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

            </div>
            <!-- <div class="col-sm-2">
                <div class="form-group">
                    <label class="font-secondary">Transaction Type </label>
                    <select class="form-control js-select2" name="filter[deposit_from]" id="filter_wallet_txn">
                        <?php
                        $txn_for = '';
                        if (!empty($filter['deposit_from']))
                            $deposit_from = $filter['deposit_from'];
                        ?>
                        <option <?php if ($deposit_from == 'all') { ?> selected="" <?php } ?> value="all">Show All</option>
                        <option <?php if ($deposit_from == 'online') { ?> selected="" <?php } ?> value="online">Recharge - Razorpay (Online)</option>
                        <option <?php if ($deposit_from == 'neft') { ?> selected="" <?php } ?> value="neft">Recharge - NEFT</option>
                    </select>
                </div>

            </div> -->
            <div class="form-group col-sm-3">
                <label class="font-secondary">Seller Name</label>
                <select name="filter[seller_id][]" multiple class="postName form-control" style="width: 100% !important;">
                    <?php
                        if(!empty($seller_name))
                        {
                            foreach ($seller_name as $values)
                            {
                    ?>
                    <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                    <?php
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group col-sm-3">
                <label class="font-secondary">Company Type </label>
                <select name="filter[company_type]" class="form-control js-select2" style="width: 100% !important;">
                    <option value="">All</option>
                    <?php
                    $users_done = '';
                    if (!empty($filter['company_type']))
                        $users_done = $filter['company_type'];
                    ?>
                    <!-- <option <?php if ($users_done == "ecom") { ?> selected <?php } ?> value="ecom">Ecom</option> -->
                    <option <?php if ($users_done == "franchise") { ?> selected <?php } ?> value="franchise">Franchise</option>
                    <option <?php if ($users_done == "is_rsc_franchise") { ?> selected <?php } ?> value="is_rsc_franchise">Is Rsc Franchise</option>
                    <option <?php if ($users_done == '1') { ?> selected <?php } ?> value="1">Is FBA</option>
                </select>
            </div>
            <div class="col-sm-2" style="margin-top:32px;">
                <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                <a href="<?= base_url('admin/billing/v/security_deposit_log'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
            </div>
        </div>
    </form>
    <div class="table-responsive" style="margin-top: 20px;">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Seller Name</th>
                    <th>Company Name</th>
                    <th>Txn Type</th>
                    <th>Transaction ID</th>
                    <th>Credit(&#8377;)</th>
                    <th>Debit(&#8377;)</th>
                    <th>CLOSING BALANCE(&#8377;)</th>
                    <th>DESCRIPTION</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($history)) {
                    $i = 1;
                    foreach ($history as $his) {
                ?>
                        <tr>
                            <td><?= (!empty($his->date)) ? date('M d, Y H:i', $his->date) : ''; ?></td>
                            <td><?= $his->fname . ' ' . $his->lname; ?></td>
                            <td><?= $his->company_name; ?></td>
                            <td><?= $his->txn_for; ?></td>
                            
                            <td>#<?= $his->id; ?></td>
                            <td><?= ($his->type == 'credit') ? round($his->amount, 2) : '-' ?></td>
                            <td><?= ($his->type == 'debit') ? round($his->amount, 2) : '-' ?></td>
                            <td><?= round($his->balance_after, 2) ?></td>

                            <td><?= ucwords($his->notes); ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8" class="text-center">No Records Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="row">

        <div class="col-sm-12 col-md-6">
            <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
        </div>
        <div class="col-sm-12 col-md-6">
            <ul class="pagination" style="float: right;">
                <?php if (isset($pagination)) { ?>
                    <?php echo $pagination ?>
                <?php } ?>
            </ul>

        </div>
    </div>

<?php } ?>