<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4>Cargo Pricing Plan</h4>
                    </div>                   
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs m-b-15">
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'plan_users') ? 'active' : '' ?> " href="CargoPricingPlan/v/plan_users">Pricing Plans</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'tariff_view_rate') ? 'active' : '' ?> " href="CargoPricingPlan/v/tariff_view_rate">Tariff View Rate</a>
                        </li>    
                    </ul>
                    <?= $inner_content; ?>
                    
                </div>
            </div>            
        </div>
    </div>
</div>