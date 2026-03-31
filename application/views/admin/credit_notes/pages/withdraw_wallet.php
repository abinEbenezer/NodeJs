<?php if (in_array('wallet_to_bank_transfer', $user_details->permissions)) { ?>
    <div class="row m-t-10 p-t-10 withdraw_bank_form  border-bottom m-b-20 p-b-20" style="display: none;">
        <div class="col-sm-12 m-b-20">
            <b>Send seller wallet balance to bank account</b>
            <p>Check upload status in file downloaded after update</p>
        </div>

        <div class="col-sm-6">

            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data" id="wallet_transfer_form">
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="exampleFormControlFile1"></label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small id="passwordHelpBlock" class="form-text">
                            <a href="assets/wallet_to_bank.csv?v=2" class="text-info">Download Sample File</a>
                        </small>
                    </div>
                    <div class="form-group col-sm-6">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary disable_this_button">Upload</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <form method="get" action="<?= base_url('admin/credit_notes/v/withdraw_wallet') ?>">
                <div class="row m-t-20" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>>
                    <div class="col-sm-12">
                        <div class="form-row">
                            <div class="col-sm-3" style="margin-top:-30px;">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <label for="email">From Date:</label>
                                        <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                        <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                        <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-sm-3" style="margin-top:-30px;">
                                <label for="email">Withdraw ID:</label>
                                <input type="text" name="filter[withdraw_id]" value="<?= !empty($filter['withdraw_id']) ? $filter['withdraw_id'] : '' ?>" class="form-control" placeholder="Search Waithdraw ID">
                            </div>
                            <div class="form-group col-sm-3" style="margin-top:-30px;">
                                <label for="email">UTR No:</label>
                                <input type="text" name="filter[utr_no]" value="<?= !empty($filter['utr_no']) ? $filter['utr_no'] : '' ?>" class="form-control" placeholder="Search by UTR No.">
                            </div>
                            <div class="form-group col-sm-3" style="margin-top:-30px;">
                                <label for="email">Company Name:</label>
                                <select name="filter[seller_id]" class="form-control js-select2" style="width: 100% !important;">
                                    <option value="">Select Company </option>
                                    <?php
                                    $sellerid = '';
                                    if (!empty($filter['seller_id']))
                                        $sellerid = $filter['seller_id'];

                                    foreach ($users as $values) {
                                    ?>
                                        <option <?php if ($sellerid == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group col-sm-2">
                                <label for="email">Paid Status</label>
                                <select name="filter[paid_status]" class="form-control" style="width: 100% !important;">
                                    <?php
                                    $paid_status = '';
                                    if (!empty($filter['paid_status']))
                                        $paid_status = $filter['paid_status'];
                                    ?>
                                    <option <?php if ($paid_status == '') { ?> selected="" <?php } ?> value="">All</option>
                                    <option <?php if ($paid_status == 'no') { ?> selected="" <?php } ?> value="no">Unpaid</option>
                                    <option <?php if ($paid_status == 'yes') { ?> selected="" <?php } ?> value="yes">Paid</option>
                                </select>
                            </div>

                            <div class="form-group col-sm-2" style="margin-top:34px;">
                                <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                <a href="admin/credit_notes/v/withdraw_wallet" class="btn btn-sm btn-default">Clear</a>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
    <style>
        .table-sm th {
            text-align: center !important;
        }

        .table-sm td {
            text-align: center !important;
        }
    </style>
    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Withdraw ID</th>
                        <th>Company</th>
                        <th>Bank Details</th>
                        <th>Amount</th>
                        <th>Created</th>
                        <th>Paid</th>
                        <th>Payment Date</th>
                        <th>UTR No.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($payments)) {
                        $i = 1;
                        foreach ($payments as $payment) {
                    ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $payment->id; ?></td>
                                <td><?= ucwords(!empty($payment->user_company) ? $payment->user_company : $payment->user_fname . ' ' . $payment->user_lname); ?></td>
                                <td>
                                    <span data-toggle="tooltip" data-html="true" title="<?= $payment->account_name.'<br>'.$payment->account_number. '<br>' .$payment->ifsc_code. '<br>' .$payment->cmp_bankname.'<br>' . $payment->cmp_acctype.'<br>' . $payment->cmp_bank_city.'<br>' . $payment->cmp_bank_state.'<br>' . $payment->cmp_bank_add; ?>"> <?= mb_strimwidth($payment->account_name, 0, 20, "..."); ?>
                                    </span>
                                 </td>
                                <td>&#8377;<?= round($payment->amount, 2); ?></td>
                                <td><?= date('M d, Y', $payment->created); ?></td>
                                <td><?= ($payment->paid == '1') ? 'Yes' : 'No'; ?></td>
                                <td><?= !empty($payment->payment_date) ? date('M d, Y', $payment->payment_date) : ''; ?></td>
                                <td><?= $payment->utr_number; ?></td>

                            </tr>
                    <?php
                            $i++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade upload_utr_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content" id="fulfillment_info">
                <form method="post" action="<?= base_url('admin/credit_notes/importUTR'); ?>" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mySmallModalLabel">Upload UTR Sheet</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12 border-bottom p-b-10">
                                Download sample upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url"); ?>'assets/payment_utr_sheet.csv">Download</a>
                            </div>
                            <div class="col-sm-12 m-t-10">
                                <div class="m-b-10">
                                    <div class="input-group mb-3">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="importFile">
                                            <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                </form>
            </div>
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
        $("#wallet_transfer_form").submit(function() {
            $('.disable_this_button').prop('disabled', true);
        });


        $('.show_hide_payment_form').on('click', function(e) {
            $('.withdraw_bank_form').toggle();
        });
    </script>
<?php } ?>