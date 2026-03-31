<style>
    .row_scroll {

        max-height:  500px;
        overflow-y: scroll; /* Add the ability to scroll */
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .row_scroll::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE and Edge */
    .row_scroll {
        -ms-overflow-style: none;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-10">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Referrals
                        </h4>
                    </div>
                    <div class="col-sm-2 text-right">
                        <div class="form-group m-b-0">
                            <select id="paymenttype" required="" name="date_range" onchange="window.location = '<?= current_url() ?>?date_range=' + this.value" class="form-control">
                                <option <?php if ($date_range == 'today') { ?> selected="" <?php } ?> value="today">Today</option>
                                <option <?php if ($date_range == 'yesterday') { ?> selected="" <?php } ?> value="yesterday">Yesterday</option>
                                <option <?php if ($date_range == 'last7') { ?> selected="" <?php } ?> value="last7">Last 7 Days</option>
                                <option <?php if ($date_range == 'last30' || empty($date_range)) { ?> selected="" <?php } ?> value="last30" >Last 30 Days</option>
                                <option <?php if ($date_range == 'this_month') { ?> selected="" <?php } ?> value="this_month">This Month</option>
                                <option <?php if ($date_range == 'last_month') { ?> selected="" <?php } ?> value="last_month">Last Month</option>
                                <option <?php if ($date_range == 'lifetime') { ?> selected="" <?php } ?> value="lifetime">All Time</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <div class="row m-b-10 border-top p-t-10">
                    <div class="col-sm-3 text-center border-right">
                        <h5>Referral</h5>
                        <h5><?= $total_refers; ?></h5>
                    </div>
                    <div class="col-sm-9 text-center ">
                        <h5>Your Referral Link</h5>
                        <h5 class="text-info"><?= base_url() ?>?ref=<?= $user_details->account_id; ?></h5>
                    </div>


                </div>

                <div class="row m-b-10 border-top p-t-10">

                    <div class="col-sm-3 text-center border-right">
                        <h5>Total Shipments</h5>
                        <h5><?= (!empty($shipment_stats->total_shipments) ? $shipment_stats->total_shipments : '0') ?></h5>
                    </div>
                    <div class="col-sm-3 text-center border-right">
                        <h5>COD Shipments</h5>
                        <h5><?= (!empty($shipment_stats->cod_shipments) ? $shipment_stats->cod_shipments : '0') ?></h5>
                    </div>
                    <div class="col-sm-3 text-center border-right">
                        <h5>Prepaid Shipments</h5>
                        <h5><?= (!empty($shipment_stats->prepaid_shipments) ? $shipment_stats->prepaid_shipments : '0') ?></h5>
                    </div>
                    <div class="col-sm-3 text-center ">
                        <h5>Total Commission</h5>
                        <h5>&#8377;<?= round(((!empty($refer_rate)) ? (($shipment_stats->cod_shipments * $refer_rate->cod) + ($shipment_stats->prepaid_shipments * $refer_rate->prepaid)) : '0'),2) ?></h5>
                    </div>


                </div>

            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-6">
                <div class="card">
                    <div class="card-header bg-dark text-white" >
                        <h5>Working Sellers</h5>
                    </div>
                    <div class="card-body row_scroll">

                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>
                                        <th>Seller</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($seller_stats)) {
                                        foreach ($seller_stats as $st) {
                                            ?>
                                            <tr>
                                                <td><?= ucwords($st->company_name); ?></td>
                                                
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="1">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>


            </div>
            <div class="col-sm-6">
                <div class="card">
                    <div class="card-header bg-dark text-white" >
                        <h5>Referrals</h5>
                    </div>
                    <div class="card-body row_scroll">

                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>

                                        <th>Date</th>
                                        <th>Seller</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($refers)) {
                                        foreach ($refers as $rf) {
                                            ?>
                                            <tr>
                                                <td><?= date('Y-m-d', strtotime($rf->created)); ?></td>
                                                <td><?= ucwords($rf->company_name); ?></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="2">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
