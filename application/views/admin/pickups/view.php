<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6>Pickups <?php
                                    switch ($view_page) {
                                         case 'dash':
                                             echo ' - Ecom Dashboard';
                                             break; 
                                                case 'dash_franchise':
                                              echo ' - Franchise Dashboard';
                                                break;
                                                 case 'dash_rsc':
                                                  echo ' - Rsc Dashboard';
                                                 break;
                                                  case 'list':
                                                  echo ' - List';
                                                  break;

                                                  default:
                                    }
                                    ?>
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">

                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs">
                <?php if (in_array('pickups_ecom_dashboard', $user_details->permissions)){ ?>
                    <!-- <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dash') ? 'active' : '' ?>" href="admin/pickups/v/dash">Dashboard Ecom</a>
                    </li> -->
                    <?php
                    }
                     if (in_array('pickups_franchise_dashboard', $user_details->permissions)) {?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dash_franchise') ? 'active' : '' ?>" href="admin/pickups/v/dash_franchise">Dashboard Franchise</a>
                    </li>
                    <?php 
                     }
                    if (in_array('pickups_rsc_dashboard', $user_details->permissions)){ ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dash_rsc') ? 'active' : '' ?>" href="admin/pickups/v/dash_rsc">Dashboard Rsc</a>
                    </li>
                    <?php  }?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'list') ? 'active' : '' ?>" href="admin/pickups/v/list">Pickup List</a>
                    </li>

                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>