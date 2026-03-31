<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Remittance
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php
                        switch ($report_type) {
                            case 'receipt_history':
                        ?>
                                <?php if (in_array('remittance_receipt_export', $user_details->permissions)) { ?>
                                    <a href="<?= base_url('admin/remittance/exportReceiptHistory'); ?><?php
                                                                                                        if (!empty($filter)) {
                                                                                                            echo "?" . http_build_query($_GET);
                                                                                                        }
                                                                                                        ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                <?php } ?>
                                <?php if (in_array('remittance_receipt_upload', $user_details->permissions)) { ?>
                                    <a href="<?= base_url('admin/remittance/reports/receipt_upload'); ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-upload"></i> Upload Bank Receipts</a>
                                <?php } ?>
                            <?php
                                break;
                            case 'remittance':
                            ?>
                             <?php if (in_array('remittance_history_bulkexport', $user_details->permissions)) { ?>
                             <a href="<?= base_url('admin/remittance/bulkexportCSVRemittance'); ?><?php
                                                                                                    if (!empty($filter)) {
                                                                                                        echo "?" . http_build_query($_GET);
                                                                                                    }
                                                                                                    ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Bulk Export</a>

                                                                                                    <?php } ?>
                                <?php if (in_array('remittance_history_export', $user_details->permissions)) { ?>
                                <a href="<?= base_url('admin/remittance/exportCSVRemittance'); ?><?php
                                                                                                    if (!empty($filter)) {
                                                                                                        echo "?" . http_build_query($_GET);
                                                                                                    }
                                                                                                    ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                <?php } ?>
                                <?php if (in_array('remittance_upload_utr', $user_details->permissions)) { ?>
                                <button type="button" class="btn btn-sm btn-outline-dark" data-toggle="modal" data-target=".upload_utr_modal"><i class="mdi mdi-arrow-up-bold-circle"></i> Upload UTR</button>
                                <?php } ?>
                            <?php
                                break;
                            case 'seller':
                            ?>
                            <a href="<?= base_url('admin/remittance/exportReportSellerPayable'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <?php
                                break;
                            case 'courier_dues':
                            ?>
                                <a href="<?= base_url('admin/remittance/exportReportCourierWiseDues'); ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php
                                break;
                            default:
                        }
                        ?>

                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <!-- <?php if (in_array('remittance_receipt_upload', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($report_type == 'receipt_upload') ? 'active' : '' ?>" href="admin/remittance/reports/receipt_upload">Receipts Upload</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('remittance_receipt_history', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($report_type == 'receipt_history') ? 'active' : '' ?>" href="admin/remittance/reports/receipt_history">Receipts History</a>
                        </li>
                    <?php } ?> -->
                    <?php if (in_array('remittance_analysis', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($report_type == 'remittance_analysis') ? 'active' : '' ?>" href="admin/remittance/reports/remittance_analysis">Remittance Analysis</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('create_remittance', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($report_type == 'seller') ? 'active' : '' ?>" href="admin/remittance/reports/seller">Seller Payable</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('remittance_history', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($report_type == 'remittance') ? 'active' : '' ?>" href="admin/remittance/reports/remittance">Remittance</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('billing_recharge_logs', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($report_type == 'courier_dues') ? 'active' : '' ?>" href="admin/remittance/reports/courier_dues">Courier Expected Dues</a>
                        </li>
                    <?php } ?>

                    <li class="nav-item">
                        <a class="nav-link <?= ($report_type == 'missing_bank') ? 'active' : '' ?>" href="admin/remittance/reports/missing_bank">Missing Bank</a>
                    </li>

                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>
<div class="modal fade upload_utr_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" action="<?= base_url('admin/remittance/importUTR'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Upload UTR Sheet</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 border-bottom p-b-10">
                            Download sample upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url") ?>assets/utr_sheet.csv">Download</a>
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