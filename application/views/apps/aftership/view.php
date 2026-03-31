<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4><i class="mdi mdi-checkbox-intermediate"></i> Custom
                            <?php
                            switch ($view_page) {
                                case 'settings':
                                    echo ' - Tracking Page';
                                    break;
                                case 'sms':
                                    echo ' - SMS Settings';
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
                    <!-- <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'settings') ? 'active' : '' ?> " href="apps/aftership/v/settings">Tracking Page</a>
                    </li> -->
                    <!-- <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'sms') ? 'active' : '' ?> " href="apps/aftership/v/sms">SMS Notification</a>
                    </li> -->


                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>