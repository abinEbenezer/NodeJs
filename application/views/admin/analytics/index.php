<?php
$color_codes = array('#19b5fe', '#4d148c', '#0c9', '#f7bc06', '#95aac9', '#20c997');
$courier_list = array();
foreach ($couriers as $courier) {
    $courier_list[$courier->id] = $courier;
}
?>



<style>
    .row_scroll {

        max-height:  300px;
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
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
					<div class="col-md-3 ">
                    <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
                        <div class="form-group">
                            <input type="text" autocomplete="off"  data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker-user col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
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
                        <div class="card text-white bg-secondary mb-3" style="box-shadow: none;">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_orders)) ? $total_orders : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-package-variant-closed"></i> Total Orders<br>
                                    (Value of Total Orders)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-success mb-3" style="height: 114px;box-shadow: none;">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_shipments)) ? $total_shipments : '0'; ?></h2>
                                <p class="card-text" style="margin-bottom: 0px;"><i class="mdi mdi-truck-fast"></i> Total Shipments</p>
                                <small style="font-size: 10px;letter-spacing: -.1px;font-weight: bold;">  Avg. Per Day <?= (!empty($avg_shipments)) ? round($avg_shipments) : '0'; ?> / Est.This Month <?= (!empty($projected_shipment)) ? round($projected_shipment) : '0'; ?></small>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-sm-3">
                        <div class="card text-white bg-info mb-3" style="box-shadow: none;">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($active_users)) ? $active_users : '0'; ?> / <?= (!empty($total_users)) ? $total_users : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-account-multiple"></i> Active / New Users<br/>
                                    (New Signups)</p>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-sm-3">
                        <div class="card text-white mb-3" style="background: #109693 !important;box-shadow: none;">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($active_users_ekyc)) ? $active_users_ekyc : '0'; ?> / <?= (!empty($total_users)) ? $total_users : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-account-multiple"></i> Active / New Users<br/>
                                    (New Signups Via E- KYC)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-primary mb-3" style="box-shadow: none;">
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
            <div class="card-header bg-dark text-white" >              
            <h5>Orders</h5> 
            <div class="card-controls">
                <?php ?>
                    <a href="<?= base_url('admin/analytics/exportOrder'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);} ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                <?php ?>
                </div> 
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller ID</th>
                                <th style="width: 50%;">Seller</th>
                                <th>Orders</th>
                                <th>NS</th>
                                <th>Booked</th>
                                <th>Fulfilled</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($seller_orders)) {
                                foreach ($seller_orders as $seller_order) {
                                    ?>
                                    <tr>
                                        <td><?= $seller_order->user_id; ?></td>
                                        <td><?= $seller_order->company_name; ?></td>
                                        <td><?= $seller_order->total; ?></td>
                                        <td><?= $seller_order->new; ?></td>
                                        <td><?= $seller_order->booked; ?></td>
                                        <td><?= $seller_order->fulfilled; ?></td>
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
            <div class="card-header bg-dark text-white" >
                <h5>Shipments</h5>
                <div class="card-controls">
                <?php ?><a href="<?= base_url('admin/analytics/exportship'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a><?php ?>
                </div> 
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller ID</th>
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
                                        <td><?= $seller_shipment->user_id; ?></td>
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
        <div class="card-header bg-dark text-white" ><h5>Courier Wise Load</h5></div>
        <div class="card m-b-30">
            <div class="card-body">
                <?php
                $courier_load_dataset = array();
                $courier_load_labels = array();
                if (!empty($courier_status)) {
                    foreach ($courier_status as $courier_load) {
                        if (array_key_exists($courier_load->courier_id, $courier_list)) {
                            $courier_load_dataset[] = $courier_load->total;
                            $courier_load_labels[] = $courier_list[$courier_load->courier_id]->name;
                        }
                    }
                }
                ?>
                <canvas id="myChart3" class="build-chart" chart-data="myChart3"  height="200"></canvas>

                <script>
                    var myChart3 = {
                        type: 'pie',
                        data: {
                            labels: ['<?= implode("','", $courier_load_labels) ?>'],
                            datasets: [{
                                    label: 'Courier',
                                    data: [<?= implode(",", $courier_load_dataset) ?>],
                                    borderWidth: 1,
                                    backgroundColor: ['<?= implode("','", $color_codes) ?>']
                                }]
                        },
                        options: {
                            title: {
                                display: true,
                                text: ''
                            },
                            tooltips: {
                                mode: 'index',
                                intersect: false
                            },
                            responsive: true,
                        }
                    };
                </script>
            </div>
        </div>
    </div>


    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white" >
                <h5>Courier Wise Status</h5>
                <div class="card-controls">
                <?php //if (in_array('orders_export', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/analytics/exportCourier'); ?><?php if (!empty($filter)) {
                                                                                    echo "?" . http_build_query($_GET);
                                                                                } ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php //} ?>
                </div> 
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
    $(document).ready(function () {
        dateRangeFunction = function () {
            $('.date_filter_form').submit();
        }
    });
</script>