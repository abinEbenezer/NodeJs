<?php if (in_array('billing_recharge_logs', $user_details->permissions)) { ?>
    <form method="get" action="<?= base_url('admin/billing/v/recharge_logs'); ?>">
        <div class="row">
            <div class="col-sm-3">
                <label for="email">From Date:</label>
                <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="email">Payment Type:</label>
                    <select class="form-control" name="filter[txn_for]" id="filter_wallet_txn">
                        <?php
                        $txn_for = '';
                        if (!empty($filter['txn_for']))
                            $txn_for = $filter['txn_for'];
                        ?>
                        <option <?php if ($txn_for == '') { ?> selected="" <?php } ?> value="">Show All</option>
                        <option <?php if ($txn_for == 'all_payments') { ?> selected="" <?php } ?> value="all_payments">All Payments</option>
                        <option <?php if ($txn_for == 'cod') { ?> selected="" <?php } ?> value="cod">COD Adjustments</option>
                        <option <?php if ($txn_for == 'recharge') { ?> selected="" <?php } ?> value="recharge">Recharge - Razorpay</option>
                        <option <?php if ($txn_for == 'rechargepayu') { ?> selected="" <?php } ?> value="rechargepayu">Recharge - Payu</option>
                        <option <?php if ($txn_for == 'neft') { ?> selected="" <?php } ?> value="neft">Recharge - NEFT</option>
                        <option <?php if ($txn_for == 'shipment') { ?> selected="" <?php } ?> value="shipment">Shipments</option>
                    </select>
                </div>
            </div>
            <div class="form-group col-sm-3">
                <label for="email">Seller id:</label>
                <select name="filter[seller_id]" class="form-control selleer_post_name form-control-sm" style="width: 100% !important;">
                    <option value="">Select Seller</option>
                     <option value="<?= !empty($filter['seller_id']) ? $filter['seller_id'] : '' ?>"> <?= !empty($seller_name) ? $seller_name : '' ?> </option>
                </select>
            </div>
            <div class="form-group col-sm-3">
                <label for="email">Company Type:</label>
                <select name="filter[users]" class="form-control js-select2" style="width: 100% !important;">
                    <?php
                    $users_done = '';
                    if (!empty($filter['users']))
                        $users_done = $filter['users'];
                    ?>
                    <option <?php if ($users_done == '') { ?> selected <?php } ?> value="">All</option>
                    <!-- <option <?php if ($users_done == 'no') { ?> selected <?php } ?> value="no">Ecom</option> -->
                    <option <?php if ($users_done == 'yes') { ?> selected <?php } ?> value="yes">Franchise</option>
                    <option <?php if ($users_done == 'rsc') { ?> selected <?php } ?> value="rsc">Rsc</option>
                    <option <?php if ($users_done == '1') { ?> selected <?php } ?> value="1">FBA</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="email">AWB NO(s):</label>
                <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="AWB no(s) separated by comma">
            </div>
            <div class="col-sm-3 m-t-30">
                <button type="submit" class="btn btn-sm btn-outline-success" style="height: 33px;width: 72px;">Apply</button>
                <a href="<?= base_url('admin/billing/v/recharge_logs'); ?>" class="btn btn-sm btn-outline-primary" style="height: 33px;width: 72px;">Clear</a>
            </div>
        </div>
    </form>
    <div class="table-responsive" style="margin-top: 20px;">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Seller Name</th>
                    <th>Company Name</th>
                    <th>Txn Type</th>
                    <th>Ref No#</th>
                    <th>Transaction ID</th>
                    <th>Credit(&#8377;)</th>
                    <th>Debit(&#8377;)</th>
                    <th>Closing Balance(&#8377;)</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($history)) {
                    $i = 1;
                    foreach ($history as $his) {
                        if($his->is_franchise=='yes' && $his->is_rsc=='no'){
                            $userview_url="admin/cargo_users/viewuser/".$his->user_id;
                        }
                        if($his->is_franchise=='yes' && $his->is_rsc=='yes'){
                            $userview_url="admin/franchise_rsc_user/viewuser/".$his->user_id;
                        }
                        if($his->is_franchise=='no' && $his->is_rsc=='no' && $his->login_role == 1){
                            $userview_url="admin/Fba_users/viewuser/".$his->user_id;
                        }
                ?>
                        <tr>
                            <td><?= (!empty($his->created)) ? date('M d, Y H:i', $his->created) : ''; ?></td>
                            <td><?= $his->fname . ' ' . $his->lname; ?></td>
                            <td><a target="_blank;" href="<?php echo $userview_url ?>" style="color: #004080;font-weight:bold;"><?= $his->company_name; ?></a></td>
                            <td><?php
                                switch ($his->txn_for) {
                                    case 'shipment':
                                        echo 'Shipping';
                                        break;
                                    case 'credits':
                                        echo 'Credit Note';
                                        break;
                                    case 'cod':
                                        echo 'COD Adjustments';
                                        break;
                                    case 'neft':
                                        echo 'Recharge - NEFT';
                                        break;
                                    case 'recharge':
                                        echo 'Recharge - Razorpay';
                                        break;
                                    case 'rechargepayu':
                                        echo 'Recharge - Payu';
                                        break;
                                    default:
                                        echo '-';
                                }
                                ?></td>
                            <td>
                                <?php
                                if ($his->txn_for == 'shipment') {
                                ?>
                                    <a target="blank" class="text-info" href="admin/billing/v/shipping_charges?filter[awb_no]=<?= $his->awb_number; ?>"><?= $his->awb_number; ?></a>
                                <?php
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td>#<?= $his->id; ?></td>
                            <td><?= ($his->type == 'credit') ? round($his->amount, 2) : '-' ?></td>
                            <td><?= ($his->type == 'debit') ? round($his->amount, 2) : '-' ?></td>
                            <td><?= round($his->balance_after, 2) ?></td>

                            <td><?= ucwords($his->notes); ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8" class="text-center">No Records Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="row">

        <div class="col-sm-12 col-md-6">
            <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
        </div>
        <div class="col-sm-12 col-md-6">
            <ul class="pagination" style="float: right;">
                <?php if (isset($pagination)) { ?>
                    <?php echo $pagination ?>
                <?php } ?>
            </ul>

        </div>
    </div>

<?php } ?>