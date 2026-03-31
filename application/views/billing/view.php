<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4>Billing
                            <?php
                            switch ($view_page) {
                                case 'price_calculator':
                                    if($is_franchise == 'yes' || $login_role == '1')
                                        echo ' - B2C Pricing';
                                    else
                                        echo ' - Price Calculator';
                                    break;

                                    case 'rate_calculate':
                                        if($is_franchise == 'yes' || $login_role == '1')
                                            echo ' - Rate Calculator';
                                        else
                                        echo ' ';
                                        break;
                                case 'plan_users':
                                        if($is_franchise == 'yes' || $login_role == '1')
                                            echo ' - B2B Pricing';
                                        else
                                          echo ''; 
                                        break;
                                case 'cod_remittance':
                                    echo ' - COD Remittance';
                                    break;
                                case 'recharge_logs':
                                    echo ' - Recharge Logs';
                                    break;
                                case 'shipping_charges':
                                    echo ' - Shipping Charges';
                                    break;
                                case 'invoice':
                                    echo ' - Invoice';
                                    break;
                                case 'credit_notes':
                                    echo ' - Credit Notes';
                                    break;
                                case 'weight_reconciliation':
                                    echo ' - Weight Reconciliation';
                                    break;
                                    case 'security_deposit_transaction':
                                        echo ' - Security Deposit Transaction';
                                        break;    
                                
                                default:
                            }
                            ?>
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php
                        switch ($view_page) {
                            case 'shipping_charges':
                        ?>
                                <a href="billing/shipping_charges_export<?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <?php
                                break;
                            case 'recharge_logs':
                            ?>
                                <a href="billing/recharge_logs_export<?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <?php
                                break;
                            case 'weight_reconciliation':
                            ?>
                                <a href="billing/weight_rec_export<?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php
                                break;
                                case 'security_deposit_transaction':
                                    ?>
                                            <a href="billing/export_security_deposit_transaction<?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                        <?php
                                            break;
                                
                        }
                        ?>

                    </div>
                </div>

            </div>
            <div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                <?php if($is_franchise == 'yes' || $login_role == '1'){ ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'rate_calculate') ? 'active' : '' ?> " href="billing/v/rate_calculate"><i class="mdi mdi-calculator"></i> <?= ($is_franchise == 'yes' || $login_role == '1') ? 'Rate Calculator' : ''; ?></a>
                    </li>
                    <?php } ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'price_calculator') ? 'active' : '' ?> " href="billing/v/price_calculator"><i class="mdi mdi-calculator"></i> <?= ($is_franchise == 'yes' || $login_role == '1') ? 'B2C Pricing' : 'Price Calculator'; ?></a>
                    </li>
                   
                   <?php  if($view_page == 'tariff_view_rate'){?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'tariff_view_rate') ? 'active' : '' ?> " href="billing/v/tariff_view_rate"><?= ($is_franchise == 'yes' || $login_role == '1') ? '<i class="mdi mdi-calculator"></i> B2B Pricing' : ''; ?></a>
                    </li>
                    <?php }else if($is_franchise == 'yes' || $login_role == '1'){ ?>
                        <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'plan_users') ? 'active' : '' ?> " href="billing/v/plan_users"> <?= ($is_franchise == 'yes' || $login_role == '1') ? '<i class="mdi mdi-calculator"></i> B2B Pricing' : ''; ?></a>
                        </li>
                   <?php } ?>
                   
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'cod_remittance') ? 'active' : '' ?> " href="billing/v/cod_remittance"><i class="mdi mdi-cash"></i> COD Remittance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'recharge_logs') ? 'active' : '' ?>" href="billing/v/recharge_logs"><i class="mdi mdi-wallet"></i> Wallet Transactions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'shipping_charges') ? 'active' : '' ?>" href="billing/v/shipping_charges"><i class="mdi mdi-truck-fast"></i> Shipping Charges</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'invoice') ? 'active' : '' ?>" href="billing/v/invoice"><i class="mdi mdi-file-pdf"></i> Invoice</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'credit_notes') ? 'active' : '' ?>" href="billing/v/credit_notes"><i class="mdi mdi-file-pdf"></i> Credit Notes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'weight_reconciliation') ? 'active' : '' ?>" href="billing/v/weight_reconciliation"><i class="mdi mdi-weight"></i> Weight Reconciliation</a>
                    </li>
                    <?php if($is_franchise == 'yes' || $login_role == '1'){ ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'security_deposit_transaction') ? 'active' : '' ?>" href="billing/v/security_deposit_transaction"><i class="mdi mdi-wallet"></i>Security Deposit Transaction</a>
                    </li>
                    <?php } ?>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>