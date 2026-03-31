

    <form method="get" action="<?= base_url('billing/v/security_deposit_transaction'); ?>">
        <div class="row">
            <div class="col-sm-4">
                <label class="font-secondary">Date </label>
                <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

            </div>
            
            <div class="col-sm-4" style="margin-top:32px;">
                <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                <a href="<?= base_url('billing/v/security_deposit_transaction'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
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

