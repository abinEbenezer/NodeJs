<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-4">
                        <h6>Billing <?php
                                    switch ($view_page) {
                                        case 'recharge_logs':
                                            echo ' - Recharge Logs';
                                            break;
                                        case 'shipping_charges':
                                            echo ' - Shipping Charges';
                                            break;
                                        case 'weight_reconciliation':
                                            echo ' - Weight Reconciliation';
                                            break;
                                        case 'invoice':
                                            echo ' - Invoice';
                                            break;
                                        case 'upload_awb_billing':
                                            echo ' - Courier Billed';
                                            break;
                                        case 'wallet_adjustments':
                                            echo ' - Wallet Adjustment';
                                            break;
                                        case 'consolidated_wallet':
                                            echo 'Consolidated Wallet';
                                            break;
                                        default:
                                    }
                                    ?>
                        </h6>
                    </div>
                    <?php
                    switch ($view_page){
                        case 'invoice':
                    ?>
                           
                            <div class="col-sm-8" style="text-align: right;">
                                
                                <?php if (in_array('billing_invoices_export', $user_details->permissions)) { ?>
                                    <a href="<?= base_url('admin/billing/outstandingInvoice'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export Outstanding Invoice</a>&nbsp;
                                    <a href="<?= base_url('admin/billing/exportInvoice'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>&nbsp;
                                    <a href="<?= base_url('admin/billing/exportInvoiceData'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export Invoice Data</a>&nbsp;
                                <?php } ?>
                            </div>
                        <?php
                            break;
                        case 'credit_notes':
                        ?>
                            <?php if (in_array('billing_invoices_export', $user_details->permissions)) { ?>
                            <div class="col-sm-8 text-right">
                                <a href="<?= base_url('admin/billing/exportCreditNotes'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>&nbsp;
                                <a href="<?= base_url('admin/billing/exportCreditNoteData'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export CN Data</a>&nbsp;
                            <?php } ?>
                            </div>
                        <?php
                            break;
                        case 'shipping_charges':
                        ?>
                            <?php if (in_array('billing_shipping_charges_export', $user_details->permissions)) { ?>
                            <div class="col-sm-8 text-right">
                                <a href="<?= base_url('admin/billing/shippingChargesExport'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>&nbsp;
                                <?php } ?>
                            </div>
                        <?php
                            break;
                        case 'recharge_logs':
                        ?>
                            <?php if (in_array('billing_recharge_logs_export', $user_details->permissions)) { ?>
                                <div class="col-sm-8 text-right">
                                    <a href="<?= base_url('admin/billing/recharge_logsexportCSV'); ?><?php if (!empty($filter)) { echo "?" . http_build_query(array('filter' => $filter));}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>&nbsp;
                                    <?php } ?>
                                </div>
                    <?php
                            break;
                    }
                    ?>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                    <?php if (in_array('billing_recharge_logs', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'recharge_logs') ? 'active' : '' ?>" href="admin/billing/v/recharge_logs"><i class="mdi mdi-wallet"></i> Recharge Logs</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('billing_shipping_charges', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'shipping_charges') ? 'active' : '' ?>" href="admin/billing/v/shipping_charges"><i class="mdi mdi-truck-fast"></i> Shipping Charges</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('billing_invoices', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'invoice') ? 'active' : '' ?>" href="admin/billing/v/invoice"><i class="mdi mdi-file-pdf"></i> Invoice</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'credit_notes') ? 'active' : '' ?>" href="admin/billing/v/credit_notes"><i class="mdi mdi-file-pdf"></i> Credit Notes</a>
                        </li>

                    <?php } ?>


                    <?php if (in_array('billing_wallet_adjustment', $user_details->permissions)) { ?>

                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'wallet_adjustments') ? 'active' : '' ?>" href="admin/billing/v/wallet_adjustments"><i class="mdi mdi-wallet"></i> Wallet Adjustments</a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('billing_consolidated_wallet', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'consolidated_wallet') ? 'active' : '' ?>" href="admin/billing/v/consolidated_wallet"><i class="mdi mdi-file-pdf"></i> Consolidated Wallet</a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('freight_reversal', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'freight_reversal') ? 'active' : '' ?>" href="admin/billing/v/freight_reversal"><i class="mdi mdi-undo-variant"></i> Freight Reversal</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('security_deposit_log', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'security_deposit_log') ? 'active' : '' ?>" href="admin/billing/v/security_deposit_log"><i class="mdi mdi-wallet"></i> Security Deposit Log</a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('security_wallet', $user_details->permissions)) { ?>

                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'security_wallet') ? 'active' : '' ?>" href="admin/billing/v/security_wallet"><i class="mdi mdi-wallet"></i> Security Wallet</a>
                    </li>
                    <?php } ?>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>