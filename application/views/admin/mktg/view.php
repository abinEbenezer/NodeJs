<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Marketing
                        </h6>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view == 'users' || $view == 'edit_user') ? 'active' : '' ?>" href="admin/mktg/v/users">Accounts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view == 'spend_upload') ? 'active' : '' ?>" href="admin/mktg/v/spend_upload">Upload Spend</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view == 'upload_history') ? 'active' : '' ?>" href="admin/mktg/v/upload_history">Upload History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view == 'reports') ? 'active' : '' ?>" href="admin/mktg/v/reports">Reports</a>
                    </li>

                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>
<div class="modal fade upload_utr_modal"  tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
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
                                        <input type="file" class="custom-file-input" name="importFile" >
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