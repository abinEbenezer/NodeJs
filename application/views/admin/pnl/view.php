<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Profit & Loss
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php
                        switch ($page_type) {
                            case 'profit_loss':
                        ?>
                                <button class="btn btn-sm btn-outline-dark dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-download"></i> Export
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <?php
                                    $url =
                                        array(
                                            'filter' => array(
                                                'start_date' => $filter['start_date'],
                                                'end_date' => $filter['end_date'],
                                            )
                                        );
                                    ?>

                                    <a class="dropdown-item" target="_blank" href="admin/pnl/exportProfitLossSellerWise?<?= http_build_query($url) ?>">Seller Wise</a>
                                    <a class="dropdown-item" target="_blank" href="admin/pnl/export_seller_awb?<?= http_build_query($url) ?>">AWB Wise</a>
                                </div>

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
                    <li class="nav-item">
                        <a class="nav-link <?= ($page_type == 'bill_upload') ? 'active' : '' ?>" href="admin/pnl/v/bill_upload">Bill Upload</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page_type == 'pending_bill') ? 'active' : '' ?>" href="admin/pnl/v/pending_bill">Pending Bill</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page_type == 'profit_loss') ? 'active' : '' ?>" href="admin/pnl/v/profit_loss">Profit & Loss</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>