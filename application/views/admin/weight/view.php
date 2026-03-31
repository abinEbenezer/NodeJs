<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Weight Reconciliation
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php
                        switch ($page_type) {
                            case 'weight_uploaded':
                        ?>
                                <?php if (in_array('weight_applied_export', $user_details->permissions)) { ?>
                                    <a href="admin/weight/exportUploadedWeight?<?= http_build_query($_GET) ?>" target="_blank" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                <?php } ?>
                            <?php
                                break;
                            case 'product_report':
                            ?>
                                <?php if (in_array('weight_product_report', $user_details->permissions)) { ?>
                                    <a href="admin/weight/exportProductReport?<?= http_build_query($_GET) ?>" target="_blank" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                <?php } ?>
                            <?php
                                break;
                            case 'upload_history':
                                $url =
                                    array(
                                        'filter' => array(
                                            'start_date' => $filter['start_date'],
                                            'end_date' => $filter['end_date'],
                                        )
                                    );
                            ?>
                                <?php if (in_array('weight_upload_history', $user_details->permissions)) { ?>

                                    <a href="admin/weight/sellerAWBexportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                <?php } ?>
                        <?php
                            default:
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <?php if (in_array('weight_upload', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'weight_upload') ? 'active' : '' ?>" href="admin/weight/v/weight_upload">Weight Upload</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('weight_upload_history', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'upload_history') ? 'active' : '' ?>" href="admin/weight/v/upload_history">Upload History</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('weight_pending', $user_details->permissions)) { ?>
                        <!-- <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'pending_weight') ? 'active' : '' ?>" href="admin/weight/v/pending_weight">Pending Weight(Ecom)</a>
                        </li> -->
                    <?php } ?>
                    <?php if (in_array('cargo_weight_pending', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'cargo_weight_pending') ? 'active' : '' ?>" href="admin/weight/v/cargo_weight_pending">Pending Weight(Franchise)</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('cargo_weight_pending_rsc', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'cargo_weight_pending_rsc') ? 'active' : '' ?>" href="admin/weight/v/cargo_weight_pending_rsc">Pending Weight(Rsc)</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('weight_applied', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'weight_uploaded') ? 'active' : '' ?>" href="admin/weight/v/weight_uploaded">Extra Weight Applied</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('weight_product_report', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'product_report') ? 'active' : '' ?>" href="admin/weight/v/product_report">Product Weight Report</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('weight_upload_credits', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page_type == 'credit_upload') ? 'active' : '' ?>" href="admin/weight/v/credit_upload">Credit Upload</a>
                        </li>
                    <?php } ?>
                    
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>