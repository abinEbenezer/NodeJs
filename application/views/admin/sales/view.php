<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4><i class="mdi mdi-checkbox-intermediate"></i> Sales Dashboard </h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dashboard') ? 'active' : '' ?> " href="admin/sales/v/dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'active_accounts') ? 'active' : '' ?> " href="admin/sales/v/active_accounts">Active Accounts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'shipment_stats') ? 'active' : '' ?> " href="admin/sales/v/shipment_stats">Shipment Stats</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>