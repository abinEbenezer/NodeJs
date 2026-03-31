<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive" style="margin-top: 20px;">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>CN No. #</th>
                        <th>CN State</th>
                        <th>CN Type</th>
                        <th>CN Date</th>
                        <th>CN Period</th>
                        <th>CN Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($invoices)) {
                        foreach ($invoices as $invoice) {

                            if (!empty($invoice->invoice_credit_no)) {
                                $invoice_no = $invoice->invoice_credit_no;
                            } else {
                                if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) {
                                    if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'no') {

                                        $invoice_no = 'BB/M/FCN/' . sprintf('%03d', $invoice->id);
                                    } else if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'yes') {
                                        $invoice_no = 'BB/M/RCN/' . sprintf('%03d', $invoice->id);
                                    } else {
                                        $invoice_no = 'BB/MH/WCN/' . sprintf('%03d', $invoice->id);
                                    }
                                } else {
                                    $invoice_no = 'BB/MH/WCN/' . sprintf('%03d', $invoice->id);
                                }
                            }
                            ?>
                            <tr>
                                <td><?= $invoice_no; ?></td>
                                <td>
                                    <?= ucfirst(strtolower($invoice->state)); ?>
                                </td>
                                <td>
                                    <?= ucfirst(strtolower($invoice->order_type)); ?>
                                </td>
                                <td><?= date('Y-m-d', $invoice->created); ?></td>
                                <td><?= ucwords($invoice->month); ?></td>
                                <td>&#8377;<?= $invoice->total_amount; ?></td>
                                <td>
                                    
                                <!-- <a target="_blank" href="assets/invoice/<?= $invoice->csv_file; ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-file-excel"></i></a>
                                    <a target="_blank" href="assets/invoice/<?= $invoice->pdf_file; ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i></a> -->

                                    <a target="_blank" href="<?= $this->config->item("s3_base_url");  ?>assets/invoices/cn/<?= $invoice->csv_file; ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-file-excel"></i></a>

                                    <a target="_blank" href="<?= $this->config->item("s3_base_url");  ?>assets/invoices/cn/<?= $invoice->pdf_file; ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i></a>
                                
                                
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="8" class="text-center">No records found</td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </div>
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