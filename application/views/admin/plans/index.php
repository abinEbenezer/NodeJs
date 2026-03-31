<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6><i class="mdi mdi-checkbox-intermediate"></i> Pricing Plans</h6>
                    </div>
                    <div class="col-sm-6 text-right">

                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                    <?php if (in_array('plans_view_price', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (in_array($view_page, array('plans', 'add_plan', 'add_pricing', 'view_pricing', 'copy_plan')) ? 'active' : '') ?>" href="admin/plans/v/plans">Pricing Plans</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('plans_edit_landing', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'landing') ? 'active' : '' ?>" href="admin/plans/v/landing">Landing Price</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('plan_users_count', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'plan_users') ? 'active' : '' ?>" href="admin/plans/v/plan_users">Plan Users Count</a>
                        </li>
                    <?php } ?>


                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>