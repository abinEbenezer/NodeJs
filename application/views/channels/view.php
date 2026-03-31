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
                                        echo 'on channels';
                                    break; 
                                case 'order_import':
                                       echo 'child channels';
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
                        <a class="nav-link <?= ($view_page == 'on_channels') ? 'active' : '' ?>" href="channels/v/on_channels">Own</a>
                    </li>  
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'child_channels') ? 'active' : '' ?> " href="channels/v/child_channels">Child</a>
                    </li> 
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>