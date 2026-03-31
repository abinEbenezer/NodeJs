<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Tariff Rate
                        </h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs">
                    <!-- <li class="nav-item">
                        <a class="nav-link <?= ($report_type == 'tariff_upload') ? 'active' : '' ?>" href="admin/cargo_tariff/view/tariff_upload">Upload Tariff Rate</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link <?= ($report_type == 'tariff_view') ? 'active' : '' ?>" href="admin/cargo_tariff/view/tariff_view">Tariff View Rate</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>