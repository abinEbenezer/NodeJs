<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4><i class="mdi mdi-checkbox-intermediate"></i> Reports
                            <?php
                            switch ($view_page) {
                                case 'generate_report':
                                    echo ' - Custom Report';
                                    break;
                                case 'daily_summary':
                                    echo ' - Daily Order Summary';
                                    break;
                                case 'state_summary':
                                    echo ' - State Wise Summary';
                                    break;

                                default:
                            }
                            ?>
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">


                    </div>
                </div>

            </div>
            <div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'generate_report') ? 'active' : '' ?> " href="reports/v/generate_report">Custom Reports</a>
                    </li>
                    <!--<li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'daily_summary') ? 'active' : '' ?> " href="reports/v/daily_summary">Daily Summary</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'state_summary') ? 'active' : '' ?> " href="reports/v/state_summary">State Wise Summary</a>
                    </li>-->
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>