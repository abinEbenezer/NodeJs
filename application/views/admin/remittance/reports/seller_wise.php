<style>
    .dataTables_filter {
        display: none;
        width: 50%;
        float: right;
        text-align: right;
    }

    .dataTables_paginate {
        float: right;
        text-align: right;
    }

    .user-type {
        position: relative;
        width: 100%;
    }

    .user-type .user-type-form {
        position: absolute;
        top: 10px;
        width: 200px;
        z-index: 99;
        left: 38px;
    }

    .user-type .user-type-form select {
        width: 124px;
        height: 28px;
        border: 1px solid #e8eef3;
        border-radius: 4px;
        color: #a0b2ce;
        background-color: white;
    }
</style>

<div class="row">
    <div class="col-sm-9">
        <form method="get" action="<?= base_url('admin/remittance/reports/seller') ?>">
        <div class="row" id="filter_row" style="margin-top: 2%;">
            <div class="col-md-12">
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="email">Company Name:</label>
                        <select name="filter[seller_id]" class="company_post_name form-control" style="width: 100% !important;">
                            <?php
                            ?>
                            <option value="<?= !empty($filter['seller_id']) ? $filter['seller_id'] : '' ?>"> <?= !empty($seller_name) ? $seller_name : '' ?> </option>
                            <?php
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="email">Seller Type</label>
                        <select name="filter[is_franchise]" class="form-control js-select2" style="width: 100% !important;">
                            <?php
                            $is_franchise = '';
                            if (!empty($filter['is_franchise']))
                                $is_franchise = $filter['is_franchise'];
                            ?>
                            <option <?php if ($is_franchise == '') { ?> selected="" <?php } ?> value="">All</option>
                            <option <?php if ($is_franchise == 'yes') { ?> selected="" <?php } ?> value="yes">Franchise</option>
                            <option <?php if ($is_franchise == 'rsc') { ?> selected="" <?php } ?> value="rsc">Rsc</option>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="email">Seller Block Status</label>
                        <select name="filter[is_block]" class="form-control js-select2" style="width: 100% !important;">
                            <?php
                            $is_block = '';
                            if (!empty($filter['is_block']))
                                $is_block = $filter['is_block'];
                            ?>
                            <option <?php if ($is_block == '') { ?> selected="" <?php } ?> value="">All</option>
                            <option <?php if ($is_block == '1') { ?> selected="" <?php } ?> value="1">Block</option>
                            <option <?php if ($is_block == '2') { ?> selected="" <?php } ?> value="2">Un-Block</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3" style="margin-top:34px;">
                        <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                        <a href="<?= current_url(); ?>" class="btn btn-sm btn-default">Clear</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

</div>
        <div class="row  m-t-10">
            <div class="p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                <div class="col-sm-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-outline-success create_remittance"><i class="mdi mdi-plus"></i> Create Remittance</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                    <tr style="text-align: center;">
                            <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                            <th style="width: 10%;">Seller Details</th>
                            <th style="width: 13%;">Bank Details</th>
                            <th>Wallet Balance</th>
                            <th>On Hold</th>
                            <th style="width: 13%;">Total Remittance Pending</th>
                            <th style="width: 12%;">Remittance Cycle</th>
                            <th style="width: 15%;">Remittance Amount</th>
                            <th style="width: 15%;">Expected Due</th>
                        </tr>
                    </thead>
                    <tbody style="text-align: center;">
                        <?php
                        if (!empty($records)) {
                            foreach ($records as $record) {
                                if($record->is_franchise == 'yes')
                                {
                                    $url = "admin/cargo_users/viewuser/$record->user_id";
                                }
                                else
                                {
                                    $url = "admin/franchise_rsc_user/viewuser/$record->user_id";
                                }
                        ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($record->companytype) && !empty($record->cmp_chequeimg)) { ?>
                                            <input value="<?= $record->user_id ?>" type="checkbox" class="multiple_checkboxes" name="user_ids[]">
                                        <?php
                                        } else {
                                        ?>

                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?= ucwords($record->user_fname . ' ' . $record->user_lname);?>
                                        <br>
                                        <a style="color: #004080;font-weight:bold;" target="_blank" href="<?php echo $url;?>">
                                            <?= ucwords($record->user_company);?>
                                        </a>
                                    </td>
                                    <td>
                                        <span data-toggle="tooltip" data-html="true" title="<?= $record->cmp_accntholder.'<br>'.$record->cmp_accno. '<br>' .$record->cmp_accifsc. '<br>' .$record->cmp_bankname.'<br>' . $record->cmp_acctype.'<br>' . $record->cmp_bank_city.'<br>' . $record->cmp_bank_state.'<br>' . $record->cmp_bank_add; ?>"> <?= mb_strimwidth($record->cmp_accntholder, 0, 20, "..."); ?></span>
                                    </td>
                                    <td><?= round($record->wallet_balance, 2); ?></td>
                                    <td><?= round($record->remittance_on_hold_amount, 2); ?></td>
                                    <td><?= round($record->total_cod_due, 2); ?></td>
                                    <td>T+<?= $record->remittance_cycle; ?></td>
                                    <td style="width: 10%;">
                                        <span>
                                            <?= round($record->remittance_cycle_total, 2); ?>
                                        </span>
                                        <span style="margin-left: 10%;">
                                            <?php if ($record->remittance_cycle_total > 0) {
                                            ?>
                                                <?php if (!empty($record->companytype) && !empty($record->cmp_chequeimg)) {
                                                ?>
                                                    <button class="btn btn-sm btn-outline-dark btn_awb_list_remittance_cycle" type="button" data-seller-id='<?= $record->user_id; ?>' data-toggle="modal" data-target=".view_awb_list"><i class="mdi mdi-file-find"></i> </button>
                                                <?php
                                                } else {
                                                ?>
                                                    <button class="btn btn-sm btn-outline-dark btn_awb_list_remittance_cycle" data-toggle="tooltip" data-html="true" title="Bank Details or KYC Not Upload" type="button" data-seller-id='<?= $record->user_id; ?>'><i class="mdi mdi-file-find"></i> </button>
                                                <?php
                                                }
                                                ?>
                                            <?php
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td style="width: 10%;">
                                        <span>
                                            <?= $due = round($record->seller_expected - $record->early_paid, 2); ?>
                                        </span>
                                        <span style="margin-left: 10%;">
                                            <?php if ($due > 0) {
                                            ?>
                                                <?php if (!empty($record->companytype) && !empty($record->cmp_chequeimg)) { ?>
                                                    <button class="btn btn-sm btn-outline-dark btn_awb_list_expected" type="button" data-seller-id='<?= $record->user_id; ?>' data-toggle="modal" data-target=".view_awb_list"><i class="mdi mdi-file-find"></i> </button>
                                                    <a href="admin/remittance/exportExpectedDues/seller/<?= $record->user_id; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                                <?php
                                                } else {
                                                ?>
                                                    <button class="btn btn-sm btn-outline-dark btn_awb_list_expected" data-toggle="tooltip" data-html="true" title="Bank Details or KYC Not Upload" type="button"><i class="mdi mdi-file-find"></i> </button>
                                                    <a href="admin/remittance/exportExpectedDues/seller/<?= $record->user_id; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </span>
                                    </td>

                                </tr>
                        <?php
                            }
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    <div class="modal fade view_awb_list" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content" id="seller_awb_list_modal">
            </div>
        </div>
    </div>