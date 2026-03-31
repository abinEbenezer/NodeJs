<form method="get" action="<?= base_url('billing/v/recharge_logs'); ?>">
    <div class="row">
        <div class="col-md-3">
            <label for="email">From Date:</label>
            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
        </div>
        <div class="col-md-3">
            <label for="email">Recharge Type:</label>
            <div class="form-group">
                <select class="form-control" name="filter[txn_for]" id="filter_wallet_txn">
                    <?php
                    $txn_for = '';
                    if (!empty($filter['txn_for']))
                        $txn_for = $filter['txn_for'];
                    ?>
                    <option <?php if ($txn_for == '') { ?> selected="" <?php } ?> value="">Show All</option>
                    <option <?php if ($txn_for == 'cod') { ?> selected="" <?php } ?> value="cod">COD Adjustments</option>
                    <option <?php if ($txn_for == 'recharge') { ?> selected="" <?php } ?> value="recharge">Recharge - Razorpay</option>
                    <option <?php if ($txn_for == 'rechargepayu') { ?> selected="" <?php } ?> value="rechargepayu">Recharge - Payu</option>
                    <option <?php if ($txn_for == 'neft') { ?> selected="" <?php } ?> value="neft">Recharge - NEFT</option>
                    <option <?php if ($txn_for == 'shipment') { ?> selected="" <?php } ?> value="shipment">Shipments</option>
                    <option <?php if ($txn_for == 'shipment_refund') { ?> selected="" <?php } ?> value="shipment_refund">Shipments - Refunds</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label for="email">AWB NO(s):</label>
            <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="AWB no(s) separated by comma">
        </div>
        <div class="col-sm-3 m-t-30">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('billing/v/recharge_logs'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>


        <div class="col-sm-5 text-center">
            <h6>Wallet Balance: <b>&#8377;<?= !empty($wallet_balance) ? $wallet_balance : '0'; ?></b></h6>
        </div>
    </div>
</form>
<div class="table-responsive" style="margin-top: 20px;">
    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>Date</th>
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
                    $pricing = '';
                     $wallet_fix_date = strtotime(date('2022-10-6'));
                     $wallet_date = $his->created;
                      // pr($his,1);
                    if (($his->order_type != 'cargo' && $his->business_type !='')  && ($wallet_fix_date < $wallet_date) &&  ($his->txn_for == 'shipment')) {
                        if (!empty($his->response)) {
                            $response_arr = array_keys(json_decode($his->response, true));
                        }

                        if (!empty($his->response) && $response_arr[0] == 'child_plan') {
                            $pricing = "-(Child)";
                        } else {
                            $pricing = "-(Parent)";
                        }
                    }
            ?>
                    <tr>
                        <td><?= (!empty($his->created)) ? date('M d, Y H:i', $his->created) : ''; ?></td>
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
                                <a target="blank" class="text-info" href="billing/v/shipping_charges?filter[awb_no]=<?= $his->awb_number; ?>"><?= $his->awb_number; ?></a>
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

                        <td><?= ucwords($his->notes) . '' . $pricing; ?></td>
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