<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4><i class="mdi mdi-checkbox-intermediate"></i>Courier Awb Dashboard </h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dashboard') ? 'active' : '' ?> " href="admin/awb_records/v/dashboard">Dashboad</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'upload_awb') ? 'active' : '' ?> " href="admin/awb_records/v/upload_awb">Upload Awb</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>