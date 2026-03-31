<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6>Credit Notes
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php
                        switch ($view_page) {
                            case 'withdraw_wallet':
                        ?>
                                <?php if (in_array('wallet_to_bank_transfer', $user_details->permissions)) { ?>

                                    <a href="<?= base_url('admin/credit_notes/exportWalletWithdraw'); ?><?php
                                                                                                        if (!empty($filter)) {
                                                                                                            echo "?" . http_build_query($_GET);
                                                                                                        }
                                                                                                        ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                                    <button type="button" class="btn btn-outline-dark btn-sm show_hide_payment_form"><i class="icon-placeholder mdi mdi-plus"></i> New Payment</button>

                                    <button type="button" class="btn btn-sm btn-outline-dark" data-toggle="modal" data-target=".upload_utr_modal"><i class="mdi mdi-arrow-up-bold-circle"></i> Upload UTR</button>
                                <?php }?>

                        <?php
                                break;
                        }
                        switch ($view_page) {
                            case 'lostdamaged_shipments':
                        ?>
                        <?php if (in_array('lost_damage_list', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/Credit_notes/exportLostDamage'); ?><?php if (!empty($filter)) {echo "?". http_build_query($_GET); }?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <?php } ?>
                            <?php  break; }  ?>
                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                    <?php if (in_array('lost_damaged_cn', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'lost_shipments') ? 'active' : '' ?>" href="admin/credit_notes/v/lost_shipments"><i class="mdi mdi-truck"></i> Lost & Damaged</a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('wallet_to_bank_transfer', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'withdraw_wallet') ? 'active' : '' ?>" href="admin/credit_notes/v/withdraw_wallet"><i class="mdi mdi-bank"></i> Wallet to Bank</a>
                        </li>
                    <?php } ?>
                    <?php // if (in_array('lost_damaged_cn', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'lostdamaged_shipments') ? 'active' : '' ?>" href="admin/credit_notes/v/lostdamaged_shipments"><i class="mdi mdi-truck"></i> Lost & Damaged List</a>
                        </li>
                    <?php //} ?>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>