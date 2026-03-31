<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6><i class="mdi mdi-checkbox-intermediate"></i> Child Pricing Plans</h6>
                    </div>
                    <div class="col-sm-6 text-right"></div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                <?php if (in_array('child_pricing_plan', $user_details->permissions)) { ?>

                        <li class="nav-item">
                            <a class="nav-link <?= (in_array($view_page, array('plans', 'add_plan', 'add_pricing', 'view_pricing', 'copy_plan')) ? 'active' : '') ?>" href="admin/child_plans/v/plans">Pricing Plans</a>
                        </li>

                <?php  } if (in_array('child_consignor_listing', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'consignor_list') ? 'active' : '' ?>" href="admin/child_plans/v/consignor_list">	Consignor Listing </a>
                        </li>
                <?php } if (in_array('child_plan_count', $user_details->permissions)) { ?>
                   
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'plan_users') ? 'active' : '' ?>" href="admin/child_plans/v/plan_users">Plan Users Count</a>
                    </li>
                  
                    <?php } ?>
                    
                </ul>   
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>