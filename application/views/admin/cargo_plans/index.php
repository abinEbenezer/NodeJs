<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6><i class="mdi mdi-checkbox-intermediate"></i> Cargo Pricing Plans</h6>
                    </div>
                    <div class="col-sm-6 text-right"></div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                    <?php if (in_array('cargo_plans_view_price', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (in_array($view_page, array('plans', 'add_plan', 'add_pricing', 'view_pricing', 'copy_plan')) ? 'active' : '') ?>" href="admin/cargo_plans/v/plans">Pricing Plans</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('cargo_plans_import_landing', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'import_landing') ? 'active' : '' ?>" href="admin/cargo_plans/v/import_landing">Import Tariff Rate</a>
                        </li>
                    <?php } ?>
                    <?php //if (in_array('cargotariff', $user_details->permissions)) { ?>
                        <!-- <li class="nav-item"> -->
                            <!-- <a class="nav-link <?= ($view_page == 'tariff_view') ? 'active' : '' ?>" href="admin/cargo_plans/v/tariff_view">Tariff View Rate</a> -->
                        <!-- </li> -->
                    <?php //} ?>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>