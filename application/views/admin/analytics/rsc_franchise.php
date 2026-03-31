<?php
$color_codes = array('#19b5fe', '#4d148c', '#0c9', '#f7bc06', '#95aac9', '#20c997');
$courier_list = array();
foreach ($couriers as $courier) {
    $courier_list[$courier->id] = $courier;
}
?>



<style>
    .row_scroll {

        max-height: 300px;
        overflow-y: scroll;
        /* Add the ability to scroll */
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
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3 ">
                        <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
                            <div class="form-group">
                                <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker-user col-sm-12">
                                <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3"></div>
                    <div class="col-sm-6 text-right">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Dashboard</h4>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="card text-white bg-secondary mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_orders)) ? $total_orders : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-package-variant-closed"></i> Total Orders<br>
                                    (Value of Total Orders)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_shipments)) ? $total_shipments : '0'; ?></h2>
                                <p class="card-text" style="margin-bottom: 0rem !important;"><i class="mdi mdi-truck-fast"></i> Total Shipments</p>
                                <small style="font-size: 10px;letter-spacing: -.1px;font-weight: bold;">  Avg. Per Day <?= (!empty($avg_shipments)) ? round($avg_shipments) : '0'; ?> / Est.This Month <?= (!empty($projected_shipment)) ? round($projected_shipment) : '0'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-info mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($active_users)) ? $active_users : '0'; ?> / <?= (!empty($total_users)) ? $total_users : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-account-multiple"></i> Active / New Users<br />
                                    (New Signups)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_payments)) ? round($total_payments) : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-currency-inr"></i> Total Payments<br>
                                    (Value of wallet recharge)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Orders B2C</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller</th>
                                <th>Orders</th>
                                <th>Not Shipped</th>
                                <th>Booked</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($seller_orders)) {
                                foreach ($seller_orders as $seller_order) {
                            ?>
                                    <tr>
                                        <td><?= $seller_order->company_name; ?></td>
                                        <td><?= $seller_order->total; ?></td>
                                        <td><?= $seller_order->new; ?></td>
                                        <td><?= $seller_order->booked; ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4">No records found</td>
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
            <div class="card-header bg-dark text-white">
                <h5>Shipments B2C</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">

                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller</th>
                                <th>Total</th>
                                <th>NS</th>
                                <th>PP</th>
                                <th>IT</th>
                                <th>DL</th>
                                <th>NDR</th>
                                <th>RTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($seller_shipments)) {
                                foreach ($seller_shipments as $seller_shipment) {
                            ?>
                                    <tr>
                                        <td style="max-width: 120px;"><?= $seller_shipment->company_name; ?></td>
                                        <td><?= $seller_shipment->total; ?></td>
                                        <td><?= $seller_shipment->booked; ?></td>
                                        <td><?= $seller_shipment->pending_pickup; ?></td>
                                        <td><?= $seller_shipment->in_transit; ?></td>
                                        <td><?= $seller_shipment->delivered; ?></td>
                                        <td><?= $seller_shipment->exception; ?></td>
                                        <td><?= $seller_shipment->rto; ?> (<?= round(($seller_shipment->rto / $seller_shipment->total) * 100); ?>%)</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7">No records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row m-t-15">

    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Orders B2B</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller</th>
                                <th>Orders</th>
                                <th>Not Shipped</th>
                                <th>Booked</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($seller_orders1)) {
                                foreach ($seller_orders1 as $seller_order) {
                            ?>
                                    <tr>
                                        <td><?= $seller_order->company_name; ?></td>
                                        <td><?= $seller_order->total; ?></td>
                                        <td><?= $seller_order->new; ?></td>
                                        <td><?= $seller_order->booked; ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4">No records found</td>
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
            <div class="card-header bg-dark text-white">
                <h5>Shipments B2B</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">

                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller</th>
                                <th>Total</th>
                                <th>NS</th>
                                <th>PP</th>
                                <th>IT</th>
                                <th>DL</th>
                                <th>NDR</th>
                                <th>RTO</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php


                            if (!empty($seller_shipments12)) {
                                foreach ($seller_shipments12 as $key => $seller_shipment) {



                            ?>
                                    <tr>
                                        <td style="max-width: 120px;"><?= $seller_shipment->company_name; ?></td>

                                        <td><?php
                                            $c = explode(',', $seller_shipment->status);

                                            $b = array_unique($c);

                                            $a = explode(',', $seller_shipment->total);
                                            $cwe = array_unique($a);
                                            $a = [];
                                            $x = [];
                                            $y = [];
                                            $z = [];
                                            $zr = [];
                                            $zt = [];
                                            $zy = [];
                                            $zu = [];

                                            foreach ($cwe as $k => $v) {
                                                $zy[] = $v;

                                                if ($v == $b[$k] . '@#booked') {
                                                    $a[] = $v;
                                                } else if ($x == $b[$k] . '@#delivered') {
                                                    $x[] = $v;
                                                } else if ($v == $b[$k] . '@#pending pickup') {
                                                    $y[] = $v;
                                                } else if ($v == $b[$k] . '@#delivered') {
                                                    $zu[] = $v;
                                                } else if ($v == $b[$k] . '@#in transit') {
                                                    $z[] = $v;
                                                } else if ($v == $b[$k] . '@#rto') {
                                                    $zr[] = $v;
                                                } else if ($v == $b[$k] . '@#exception') {
                                                    $zt[] = $v;
                                                }
                                            }
                                            print_r(count($zy));


                                            ?></td>

                                        <td><?php print_r(count($a));
                                            ?></td>
                                        <td><?php print_r(count($y)); ?></td>
                                        <td><?php print_r(count($z)); ?></td>
                                        <td><?php print_r(count($zu)); ?></td>
                                        <td><?php print_r(count($zt)); ?></td>
                                        <td><?php print_r(count($zr)); ?></td>



                                    </tr>
                                <?php
                                }
                                ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7">No records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row m-t-15">
    <div class="col-sm-6">

        <div class="card">
         
            <div class="card-header bg-dark text-white">
                <h5>Courier Wise Load</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">

                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Franchise Name</th>
                                <th>Total Shipment</th>
                                <th>Courier Fees</th>
                                <th>Total Fees</th>
                                <th>Customer Fees</th>
                               
                            </tr>
                        </thead>
                        <tbody>

                            <?php


                            if (!empty($courier_data)) {
                                foreach ($courier_data as $key => $seller_shipment) {



                            ?>
                                    <tr>
                                        <td style="max-width: 120px;"><?= $seller_shipment->company_name; ?></td>

                                      <td><?php echo $seller_shipment->filip_status; ?></td>
                                     
                                      <td><?php echo number_format($seller_shipment->couriert_fees,2); ?></td>
                                      <td><?php echo number_format($seller_shipment->total_fesss,2); ?></td>
                                      <td><?php echo number_format($seller_shipment->billing_amopunt_fees,2); ?></td>
                                      
                                     


                                      
                                    </tr>
                                <?php
                                }
                                ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7">No records found</td>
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
            <div class="card-header bg-dark text-white">
                <h5>Courier Wise Status</h5>
            </div>
            <div class="card-body row_scroll">


                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>

                                <th>Courier</th>
                                <th>Total</th>
                                <th>NS</th>
                                <th>PP</th>
                                <th>IT</th>
                                <th>OFD</th>
                                <th>DL</th>
                                <th>NDR</th>
                                <th>RTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($courier_status)) {
                                foreach ($courier_status as $courier_stat) {
                                    if (array_key_exists($courier_stat->courier_id, $courier_list)) {
                            ?>
                                        <tr>
                                            <td style="max-width: 120px;"><?= $courier_list[$courier_stat->courier_id]->name; ?></td>
                                            <td><?= $courier_stat->total; ?></td>
                                            <td><?= $courier_stat->booked; ?></td>
                                            <td><?= $courier_stat->pending_pickup; ?></td>
                                            <td><?= $courier_stat->in_transit; ?></td>
                                            <td><?= $courier_stat->out_for_delivery; ?></td>
                                            <td><?= $courier_stat->delivered; ?></td>
                                            <td><?= $courier_stat->exception; ?></td>
                                            <td><?= $courier_stat->rto; ?> (<?= round(($courier_stat->rto / $courier_stat->total) * 100); ?>%)</td>
                                        </tr>
                                <?php
                                    }
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" align="center">No records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>


    </div>
</div>
<script>
    $(document).ready(function() {
        dateRangeFunction = function() {
            $('.date_filter_form').submit();
        }
    });
</script>