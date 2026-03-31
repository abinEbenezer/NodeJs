<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4>P&L
                            <?php
                            switch ($view_page) {
                                case 'pnl':
                                    echo ' - Calculator';
                                    break;
                                case 'media_spends':
                                    echo ' - Media Spends';
                                    break;
                                case 'add_media_spends':
                                    echo ' - Add Media Spends';
                                    break;
                                case 'products':
                                    echo ' - Manage Products';
                                    break;
                                case 'performance':
                                    echo ' - Performance Tracking';
                                    break;


                                default :
                            }
                            ?>
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                       
                    </div>
                </div>

            </div>
            <div class="card-body" >
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'pnl') ? 'active' : '' ?> " href="apps/pltool/v/pnl"><i class="mdi mdi-calculator"></i> Profit & Loss</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'performance') ? 'active' : '' ?> " href="apps/pltool/v/performance"><i class="mdi mdi-chart-bar"></i>Performance Tracking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'media_spends') ? 'active' : '' ?> " href="apps/pltool/v/media_spends"><i class="mdi mdi-cash"></i> Media Spends</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'add_media_spends') ? 'active' : '' ?> " href="apps/pltool/v/add_media_spends"><i class="mdi mdi-plus"></i>Add Media Spends</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'products') ? 'active' : '' ?> " href="apps/pltool/v/products"><i class="mdi mdi-package-variant-closed"></i>Manage Products</a>
                    </li>



                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>
