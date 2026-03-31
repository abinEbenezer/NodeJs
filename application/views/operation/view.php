<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4><i class="mdi mdi-checkbox-intermediate"></i> Control Tower
                            <?php
                            switch ($view_page) {
                                case 'dashboard':
                                    echo ' - NDR';
                                    break;
                                case 'stuck':
                                    echo ' - Stuck shipments';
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
                        <a class="nav-link <?= ($view_page == 'dashboard') ? 'active' : '' ?> " href="operation/v/dashboard">NDR</a>
                    </li>
                
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>