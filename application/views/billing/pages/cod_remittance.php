<div class="row m-b-20">
    <div class="col-sm-3 text-center border-right">
        <h5>Remitted Till Date</h5>
        <h5><b>&#8377;</b><?= (!empty($remitted_amount)) ? round($remitted_amount) : '0' ?></h5>
    </div>
    <div class="col-sm-3 text-center border-right">
        <h5>Last Remittance</h5>
        <h5><b>&#8377;</b><?= (!empty($last_remittance)) ? round($last_remittance) : '0' ?></h5>
    </div>
    <div class="col-sm-3 text-center border-right">
        <h5>Next Remittance<small>(Expected)</small></h5>
        <h5><b>&#8377;</b><?= (!empty($next_remittance->total_due)) ? round($next_remittance->total_due) : '0' ?></h5>
    </div>
    <div class="col-sm-3 text-center">
        <h5>Total Remittance Due</h5>
        <h5><b>&#8377;</b><?= (!empty($total_remittance_due->total_due)) ? round($total_remittance_due->total_due) : '0' ?></h5>
    </div>
</div>
<div class="table-responsive" style="margin-top: 10px;">
    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Remittance ID#</th>
                <th>COD Amount</th>
                <th>Status</th>
                <th>Payment Date</th>
                <th>Freight Deductions</th>
                <th>REMITTANCE AMOUNT</th>
                <th>Payment Ref#</th>
                <th>Download</th>

            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($history)) {
                $i = 1;
                foreach ($history as $his) {
            ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td><?= $his->id; ?></td>
                        <td>&#8377;<?= round($his->amount, 2); ?></td>
                        <td><?= ($his->paid == '1') ? 'Paid' : 'Pending'; ?></td>
                        <td><?= (!empty($his->payment_date)) ? date('M d, Y', $his->payment_date) : ''; ?></td>
                        <td>&#8377;<?= (!empty($his->freight_deductions)) ? round($his->freight_deductions) : 0 ?></td>
                        <td>&#8377;<?= round($his->remittance_amount, 2); ?></td>
                        <td><?= $his->utr_number; ?></td>
                        <td><a href="remittance/exportAWB/<?= $his->id ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>
                    </tr>
                <?php
                    $i++;
                }
            } else {
                ?>
                <tr>
                    <td colspan="9" class="text-center">No Records Found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>