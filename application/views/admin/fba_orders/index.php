<style>

</style>
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i>FBA B2B Orders List</h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php if (in_array('fba_orders_export', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/fba_orders/exportCSV'); ?><?php if (!empty($filter)) {
                                                                                    echo "?" . http_build_query($_GET);
                                                                                } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php } ?>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/fba_orders/all') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="col-sm-4">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <label for="email">From Date:</label>
                                                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker-user col-sm-12">
                                                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-4" style="margin-top:2px;">
                                            <label for="email">Order ID(s):</label>
                                            <input type="text" autocomplete="off" name="filter[order_ids]" value="<?= !empty($filter['order_ids']) ? $filter['order_ids'] : '' ?>" class="form-control" placeholder="Enter order ids seperted by comma">
                                        </div>
                                        <div class="col-sm-4">
                                            <label for="email"><span data-toggle="tooltip" data-html="true" title="" data-original-title="Search by Product or Customer Details">Search Query:</span></label>
                                            <input type="text" autocomplete="off" name="filter[search_query]" value="<?= !empty($filter['search_query']) ? $filter['search_query'] : '' ?>" class="form-control" placeholder="Search Anything">
                                        </div>
                                        <input type="hidden" class="is_rsc" value="no">
                                  
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Multiple Franchise Name</label>
                                            <select name="filter[seller_id][]" multiple class="selleer_post_name form-control" style="width: 100% !important;">
                                            <?php
                                              
                                              if(!empty($seller_name)){
                                                foreach ($seller_name as $values) {
                                        ?>
                                        <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                            
                                           <?php
                                        }
                                    }
                                   ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Method:</label>
                                            <select name="filter[pay_method]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $pay_method = '';
                                                if (!empty($filter['pay_method']))
                                                    $pay_method = $filter['pay_method'];
                                                ?>
                                                <option <?php if ($pay_method == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?> value="cod">COD</option>
                                                <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?> value="prepaid">Prepaid</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/fba_orders/all'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row border-top p-t-10">
                    <div class="col-sm-2">
                        <?php
                        $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                        $status_filters = $applied_filters;
                        $status_filters['filter']['fulfillment'] = '';
                        $btn_class = 'btn-default';
                        ?>
                        <a href="<?= base_url('admin/fba_orders/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm  <?= (!isset($_GET['filter']['fulfillment']) || $_GET['filter']['fulfillment'] == '') ? 'btn-info' : 'btn-default'; ?>">All</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['fulfillment'] = 'new';
                        ?>
                        <a href="<?= base_url('admin/fba_orders/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['fulfillment']) && $_GET['filter']['fulfillment'] == 'new') ? 'btn-info' : 'btn-default'; ?>">Not Shipped (<?= array_key_exists('new', $count_by_status) ? $count_by_status['new'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['fulfillment'] = 'booked';
                        ?>
                        <a href="<?= base_url('admin/fba_orders/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['fulfillment']) && $_GET['filter']['fulfillment'] == 'booked') ? 'btn-info' : 'btn-default'; ?>">Booked (<?= array_key_exists('booked', $count_by_status) ? $count_by_status['booked'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['fulfillment'] = 'cancelled';
                        ?>
                        <a href="<?= base_url('admin/fba_orders/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['fulfillment']) && $_GET['filter']['fulfillment'] == 'cancelled') ? 'btn-info' : 'btn-default'; ?>">Cancelled (<?= array_key_exists('cancelled', $count_by_status) ? $count_by_status['cancelled'] : '0' ?>)</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th><input data-switch="true" id="select_all_orders" type="checkbox"></th>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Seller</th>
                                <th>Product</th>
                                <th>Payment</th>
                                <th>Method</th>
                                <th style="width: 10%;">Customer</th>
                                <th>Zip Code</th>
                                <th>Weight</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($orders)) {
                                foreach ($orders as $order) {
                            ?>
                                    <tr>
                                        <td><?php if ($order->fulfillment_status == 'new') { ?><input value="<?= $order->id; ?>" type="checkbox" class="order_id_checkbox" name="order_ids"><?php } ?></td>
                                        <!--<td>
                                            <img src="assets/channel_icons/shopify.jpg" class="rounded-circle" width="25" alt="shopify">					
                                        </td>-->
                                        <td>
                                            <a style="color: #004080;font-weight:bold;" target="_blank" href="admin/fba_orders/view/<?= $order->id; ?>"><?= $order->order_id; ?></a>
                                        </td>
                                        <td><?= date('d-m-Y', $order->order_date); ?></td>
                                        <td>
                                            <?php
                                            $sellername = $order->user_fname . ' ' . $order->user_lname;
                                            $sellercmpy = $order->company_name;
                                            if($order->is_franchise=='yes' && $order->is_rsc=='no'){
                                                $userview_url="admin/cargo_users/viewuser/".$order->user_id;
                                            }
                                            if($order->is_franchise=='yes' && $order->is_rsc=='yes'){
                                                $userview_url="admin/franchise_rsc_user/viewuser/".$order->user_id;
                                            }
                                            if($order->login_role == '1')
                                            {
                                                $userview_url="admin/fba_users/viewuser/".$order->user_id;
                                            }
                                            ?>
                                            <a target="_blank" href="<?php echo $userview_url; ?>">
                                                <span data-toggle="tooltip" data-html="true" title="<?= $sellername . '<br>' . $sellercmpy; ?>"><?= mb_strimwidth($sellername, 0, 20, "..."); ?>
                                                </span>
                                            </a>
                                        </td>
                                        <td><?php
                                            $products = $order->products;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $products; ?>">
                                                <?= mb_strimwidth($products, 0, 14, "..."); ?>
                                            </span>
                                        </td>
                                        <td><?= $order->order_amount; ?></td>
                                        <td><?= strtoupper($order->order_payment_type); ?></td>
                                        <td>
                                            <?php
                                            $customername = ucwords($order->shipping_fname . ' ' . $order->shipping_lname);
                                            $customerphn = isset($order->shipping_phone) ? $order->shipping_phone : '';
                                            $customeradd1 = isset($order->shipping_address) ? $order->shipping_address : '';
                                            $customeradd2 = isset($order->shipping_address_2) ? $order->shipping_address_2 : '';
                                            $compltadd = $customeradd1 . ' ' . $customeradd2;
                                            $shippcity = $order->shipping_city;
                                            $shipstate = $order->shipping_state;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate; ?>">
                                                <?= mb_strimwidth($customername, 0, 14, "..."); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= ucwords($order->shipping_zip); ?>
                                        </td>
                                        <td>
                                            <?= is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0'; ?> Kg
                                        </td>
                                        <td>
                                            <?php if ($order->fulfillment_status == 'new') { ?>
                                                <button type="button" class="btn btn-outline-primary shipnowbtn btn-sm">Ship</button>
                                            <?php
                                            } elseif ($order->fulfillment_status == 'booked') {
                                            ?>
                                                <button type="button" class="btn btn-outline-success btn-sm">Booked</button>
                                            <?php
                                            } elseif ($order->fulfillment_status == 'cancelled') {
                                            ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>
                                            <?php } else {
                                            ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($order->fulfillment_status) ?></button>
                                            <?php
                                            }
                                            ?>
                                        </td>

                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">No Records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="row">

                    <div class="col-md-1">
                        <?php
                        $per_page_options = array(
                            '10' => '10',
                            '20' => '20',
                            '50' => '50',
                            '100' => '100',
                            '200' => '200',
                            '500' => '500',
                        );

                        $js = "class='form-control' onchange='per_page_records(this.value)'";
                        echo form_dropdown('per_page', $per_page_options, $limit, $js);
                        ?>
                    </div>

                    <div class="col-sm-12 col-md-4">
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <ul class="pagination" style="float: right;margin-right: 40px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <a id="back2Top" title="Back to top" href="#">&#10148;</a>
</div>
<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/fba_orders/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $(window).scroll(function() {
        var height = $(window).scrollTop();
        if (height > 100) {
            $('#back2Top').fadeIn();
        } else {
            $('#back2Top').fadeOut();
        }
    });
    $(document).ready(function() {
        $("#back2Top").click(function(event) {
            event.preventDefault();
            $("html, body").animate({
                scrollTop: 0
            }, "slow");
            return false;
        });
    });
</script>