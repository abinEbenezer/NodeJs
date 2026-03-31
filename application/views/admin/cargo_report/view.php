<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4><i class="mdi mdi-checkbox-intermediate"></i>Franchise B2B Reports
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">


                    </div>
                </div>

            </div>
            <div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dashboard') ? 'active' : '' ?> " href="admin/cargo_report/v/dashboard">Reports Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'daily_summary') ? 'active' : '' ?> " href="admin/cargo_report/v/daily_summary">Daily Summary</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'state_summary') ? 'active' : '' ?> " href="admin/cargo_report/v/state_summary">State Wise Summary</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'load_distribution') ? 'active' : '' ?> " href="admin/cargo_report/v/load_distribution">Load Distribution</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'mps_report') ? 'active' : '' ?> " href="admin/cargo_report/v/mps_report">MPS Report</a>
                    </li>
                    
                    
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>