<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4>
                            <?php
                            switch ($view_page) {
                                case 'pincode_service':
                                        echo 'Check Pincode';
                                    break; 
                                case 'order_import':
                                       echo 'Generate Order Sticker';
                                    break;   
                                case 'Generate_b2b_LR':
                                    echo 'GENERATE B2B LR';
                                    break; 
                                case 'Awb_allocated':
                                   // echo 'Awb Allocated';
                                    break; 
                                default:
                            }
                            ?>
                        </h4>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'pincode_service') ? 'active' : '' ?>" href="pincode_serviceability/v/pincode_service"><i class="mdi mdi-map-marker"></i>Check Pincode</a>
                    </li>  
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'order_import') ? 'active' : '' ?> " href="pincode_serviceability/v/order_import">Order Sticker</a>
                    </li> 
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'Generate_b2b_LR') ? 'active' : '' ?> " href="pincode_serviceability/v/Generate_b2b_LR">B2B LR</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'Awb_allocated') ? 'active' : '' ?> " href="pincode_serviceability/v/Awb_allocated">Awb List</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>