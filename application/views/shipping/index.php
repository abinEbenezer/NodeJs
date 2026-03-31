<?php
$is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
$this->load->config('pricing');
$mrp_markup = $this->config->item('mrp_markup');

$user_channels = array();
$channelname=array();
if (!empty($channels)) {
    foreach ($channels as $channel) {
        $user_channels[$channel->id] = $channel->channel_name;
        $channelname[$channel->id]=$channel->channel;
    }
}
//pr($channelname);

?>

<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Shipments
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="setting/label" target="_blank" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-printer"></i><i class="mdi mdi-settings"></i></a>
                        <a href="<?= base_url('shipping/exportCSV'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>

                        <?php 
                        if($user_details->is_franchise == 'no')
                        {
                        ?>
                        <a href="pickups" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-printer"></i> Manifest</a>
                        <?php
                        }
                        else
                        {
                        ?>
                        <a href="pickups" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-printer"></i> Manifest</a>
                        <?php
                        }
                        ?>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>

                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('shipping/all') ?>">
                    <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">
                                <div class="col-sm-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="email">From Date:</label>
                                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <label for="email">Order ID(s):</label>
                                    <input type="text" autocomplete="off" name="filter[order_ids]" value="<?= !empty($filter['order_ids']) ? $filter['order_ids'] : '' ?>" class="form-control" placeholder="Order ids seperated by comma">
                                </div>
                                <div class="col-sm-3">
                                    <label for="email">
                                        <span data-toggle="tooltip" data-html="true" title="" data-original-title="Search by Product or Customer Details">Search Query:</span>
                                    </label>
                                    <input type="text" autocomplete="off" name="filter[search_query]" value="<?= !empty($filter['search_query']) ? $filter['search_query'] : '' ?>" class="form-control" placeholder="Search Anything">
                                </div>
                                <div class="col-sm-3">
                                    <label for="email">AWB NO(s):</label>
                                    <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="AWB no(s) separated by comma">
                                </div>
                                <div class="col-sm-3 m-t-10">
                                    <label for="email">Product Name:</label>
                                    <input type="text" autocomplete="off" name="filter[product_name]" value="<?= !empty($filter['product_name']) ? $filter['product_name'] : '' ?>" class="form-control" placeholder="Product name to search">
                                </div>
                                <div class="col-sm-3 m-t-10">
                                    <label for="email">Channel:</label>
                                    <select name="filter[channel_id]" class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select Channel</option>
                                        <option value="custom" <?php if (!empty($filter['channel_id']) && $filter['channel_id'] == 'custom') { ?> selected <?php } ?>>Custom Orders</option>
                                        <?php
                                        foreach ($channels as $values) {
                                            $channel_id = '';
                                            if (!empty($filter['channel_id']))
                                                $channel_id = $filter['channel_id'];
                                        ?>
                                            <option <?php if ($channel_id == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->channel_name); ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-sm-2 m-t-10">
                                    <label for="email">Type:</label>
                                    <select name="filter[pay_method]" class="form-control">
                                        <?php
                                        $pay_method = '';
                                        if (!empty($filter['pay_method']))
                                            $pay_method = $filter['pay_method'];
                                        ?>
                                        <option <?php if ($pay_method == '') { ?> selected <?php } ?> value="">All</option>
                                        <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?> value="cod">COD</option>
                                        <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?> value="prepaid">Prepaid</option>
                                        <option <?php if ($pay_method == 'reverse') { ?> selected <?php } ?> value="reverse">Reverse</option>
                                    </select>
                                </div>
                                <div class="col-sm-2 m-t-10">
                                    <label for="email">Warehouse:</label>
                                    <select name="filter[warehouse_id]" class="form-control">
                                        <option value="">All</option>
                                        <?php if (!empty($warehouses)) foreach ($warehouses as $warehouse) { ?>
                                            <option value="<?= $warehouse->id; ?>" <?php if (!empty($filter['warehouse_id']) && $filter['warehouse_id'] == $warehouse->id) { ?> selected="" <?php } ?>><?= ucwords($warehouse->name); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-sm-2 m-t-40">
                                    <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    <a href="<?= base_url('shipping/all'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row border-top p-t-10 action_row_default">
                    <div class="col-sm-1">
                        <?php
                        $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                        $status_filters = $applied_filters;
                        $status_filters['filter']['ship_status'] = '';
                        $status_filters['filter']['rto_status'] = '';
                        $btn_class = 'btn-default';
                        ?>
                        <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block btn-sm m-b-15 ml-2 mr-2  <?= (!isset($_GET['filter']['ship_status']) || $_GET['filter']['ship_status'] == '') ? 'btn-info' : 'btn-default'; ?>">All</a>
                    </div>
                    <div class="col-sm-1">
                        <?php
                        $status_filters['filter']['ship_status'] = 'booked';
                        ?>
                        <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block btn-sm m-b-15 ml-2 mr-2 <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'booked') ? 'btn-info' : 'btn-default'; ?>">Booked (<?= array_key_exists('booked', $count_by_status) ? $count_by_status['booked'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'pending pickup';
                        ?>
                        <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block btn-sm m-b-15 ml-2 mr-2 <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'pending pickup') ? 'btn-info' : 'btn-default'; ?>">Pending Pickup (<?= array_key_exists('pending pickup', $count_by_status) ? $count_by_status['pending pickup'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'in transit';
                        ?>
                        <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block btn-sm m-b-15 ml-2 mr-2 <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'in transit') ? 'btn-info' : 'btn-default'; ?>">In Transit (<?= array_key_exists('in transit', $count_by_status) ? $count_by_status['in transit'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'out for delivery';
                        ?>
                        <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block btn-sm m-b-15 ml-2 mr-2 <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'out for delivery') ? 'btn-info' : 'btn-default'; ?>">Out For Delivery (<?= array_key_exists('out for delivery', $count_by_status) ? $count_by_status['out for delivery'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'delivered';
                        ?>
                        <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block btn-sm m-b-15 ml-2 mr-2 <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'delivered') ? 'btn-info' : 'btn-default'; ?>">Delivered (<?= array_key_exists('delivered', $count_by_status) ? $count_by_status['delivered'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">

                        <button class="btn btn-sm btn-block <?= (isset($_GET['filter']['ship_status']) && in_array($_GET['filter']['ship_status'], array('rto', 'lost', 'damaged', 'cancelled'))) ? 'btn-info' : 'btn-default'; ?> dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= (isset($_GET['filter']['ship_status']) && in_array($_GET['filter']['ship_status'], array('rto', 'lost', 'damaged', 'cancelled'))) ? ucwords($_GET['filter']['ship_status']) : 'More'; ?> <?= !empty($_GET['filter']['rto_status']) ? ucwords($_GET['filter']['rto_status']) : ''; ?>
                        </button>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <?php
                            $status_filters['filter']['ship_status'] = 'cancelled';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Cancelled</a>
                            <?php
                            $status_filters['filter']['ship_status'] = 'lost';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Lost</a>
                            <?php
                            $status_filters['filter']['ship_status'] = 'damaged';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Damaged</a>
                            <?php
                            $status_filters['filter']['ship_status'] = 'rto';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO All</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'in transit';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO In Transit</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'delivered';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO Delivered</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'lost';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO Lost</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'damaged';
                            ?>
                            <a href="<?= base_url('shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO Damaged</a>

                        </div>
                    </div>


                </div>
                <div class="row p-t-10 border-top p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">
                                <button class="btn btn-outline-dark generate-label-button"> <i class="mdi mdi-arrow-up-bold-circle"></i> Bulk Label</button>
                                <?php if($is_franchise && $is_child_account == 0) { ?>
                                    <button class="btn btn-outline-dark invoice-label-button"> <i class="mdi mdi-file-pdf"></i>Invoice Summary</button> 
                                <?php } ?>
                                <button class="btn btn-outline-dark bulk-pickup-button"> <i class="mdi mdi-package-variant-closed"></i> Pickup</button>
                                <button class="btn btn-outline-dark bulk-cancel-button"><i class="mdi mdi-cancel text-danger"></i> Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                <th>Channel</th>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Payment</th>
                                <th>Method</th>
                                <th style="width:10%;">Customer</th>
                                <th>Carrier</th>
                                <th>AWB</th>
                                <th>Tags</th>
                                <th>Status</th>
                                <?php if($is_franchise && $is_child_account == 0) { ?><th>Slip</th><?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($orders)) {
                                foreach ($orders as $order) {
                            ?>
                                    <tr>
                                        <td><?php if (/*$order->ship_status != 'new' && */$order->ship_status != 'cancelled') { ?><input value="<?= $order->shipping_id; ?>" type="checkbox" class="multiple_checkboxes" name="shipping_ids"><?php } ?></td>
                                        <td><?= array_key_exists($order->channel_id, $user_channels) ? $user_channels[$order->channel_id] : 'Custom'; ?></td>
                                        <td>
                                            <a style="color: #4c66fb;" target="_blank" href="orders/view/<?= $order->id; ?>"><?= $order->order_id; ?></a>
                                        </td>

                                        <td><?= date('d-m-Y', $order->shipping_created); ?></td>
                                        <td>
                                            <?php
                                            $products = $order->products;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $products; ?>"> <?= mb_strimwidth($products, 0, 14, "..."); ?></span>
                                        </td>
                                        <td><?= $order->order_amount; ?></td>
                                        <td><?= strtoupper($order->order_payment_type); ?><?php if ($order->remittance_id != '0') { ?> <span data-toggle="tooltip" data-html="true" title="Remittance Paid"><span class="text-success">(P)</span></span> <?php } ?></td>
                                        <td>
                                            <?php
                                            $customercompany_name = ucwords($order->shipping_company_name);
                                            $customername = ucwords($order->shipping_fname . ' ' . $order->shipping_lname);
                                            $customerphn = isset($order->shipping_phone) ? $order->shipping_phone : '';
                                            $customeradd1 = isset($order->shipping_address) ? $order->shipping_address : '';
                                            $customeradd2 = isset($order->shipping_address_2) ? $order->shipping_address_2 : '';
                                            $compltadd = $customeradd1 . ' ' . $customeradd2;
                                            $shippcity = $order->shipping_city;
                                            $shipstate = $order->shipping_state;
                                            $shipzip = $order->shipping_zip;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . (!empty($customercompany_name) ? ucwords($customercompany_name) . '<br/>' : '') . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate . '<br>' . $shipzip; ?>"> <?= mb_strimwidth($customername, 0, 14, "..."); ?></span>
                                        </td>
                                        <td>
                                            <?= ucwords($cou_list[$order->courier_id]->display_name ?? ''); ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($order->rto_awb)) { ?>
                                                <?php if (!empty($order->awb_number)) { ?><i class="mdi mdi-arrow-right"></i><a target="blank" style="color: #4c66fb;" href="shipping/tracking/<?= $order->awb_number ?>"><?= ucwords($order->awb_number); ?></a><?php } ?>
                                                <br /><i class="mdi mdi-arrow-left"></i><a target="blank" class="text-info" href="shipping/tracking/r/<?= $order->rto_awb ?>"><?= ucwords($order->rto_awb); ?></a>
                                            <?php } else {
                                            ?>
                                                <?php if (!empty($order->awb_number)) { ?><a target="blank" style="color: #4c66fb;" href="shipping/tracking/<?= $order->awb_number ?>"><?= ucwords($order->awb_number); ?></a><?php } ?>
                                            <?php }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($order->shipment_applied_tags)) { ?>
                                                <span data-toggle="tooltip" data-html="true" title="<?= str_replace(',', ', ', ucwords($order->shipment_applied_tags)); ?>">
                                                    <i class="mdi mdi-tag-multiple"></i>
                                                </span>
                                            <?php } ?>

                                            

                                            <?php 
                                            foreach($channelname as $key=>$value)
                                            {
                                            if( $order->channel_id==$key && $value=="amazon" &&($order->channel_fulfilled==0 || $order->channel_fulfilled==2)) { ?>
                                                <span data-toggle="tooltip" data-html="true" title="<?= str_replace(',', ', ', ucwords("unfulfilled")); ?>">
                                                    <i class="mdi mdi-tag-multiple"></i>
                                                </span>
                                            <?php }  } ?>

                                        </td>
                                        <td>
                                            <?php $order->ship_status = strtolower($order->ship_status); ?>

                                            <?php if ($order->ship_status == 'new') { ?>
                                                <button <?php if (!empty($order->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $order->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Processing</button>
                                            <?php } else if ($order->ship_status == 'booked') { ?>
                                                <button type="button" class="btn btn-outline-success btn-sm">Booked</button>
                                            <?php } elseif ($order->ship_status == 'pending pickup') { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm">
                                                    <?=($order->order_pickup_location=='drop-off')?"To be Dropped":"Waiting for Pickup"; ?></button>
                                            <?php } elseif ($order->ship_status == 'cancelled') { ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm" <?php if (!empty($order->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $order->ship_message; ?>" <?php } ?>>Cancelled</button>
                                            <?php } elseif (in_array($order->ship_status, array('lost', 'damaged'))) { ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($order->ship_status); ?></button>
                                            <?php } elseif ($order->ship_status == 'rto') { ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm">RTO <?= !empty($order->rto_status) ? ucwords($order->rto_status) : '' ?> </button>
                                            <?php } elseif ($order->ship_status == 'exception') { ?>
                                                <button <?php if (!empty($order->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $order->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-info btn-sm">Exception</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm"><?= ucwords($order->ship_status); ?></button>
                                            <?php } ?>
                                        </td>
                                        <?php
                                        if($is_franchise) {
                                            $updated_charges = $order->updated_charges;

                                            $courier_type = !empty($order->courier_type) ? $order->courier_type : 'surface';
                                            if($courier_type && empty($updated_charges)) {
                                                $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                                                $flat_percentage = (empty($order->calculated_weight) || $order->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                                                $updated_charges = ($flat_percentage) ? round(($order->total_fees * $flat_percentage) / 100, 2) : '';
                                            }
                                        ?>
                                        <td>
                                           <?php if($is_franchise && $is_child_account == 0) { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm generate-slip-button" data-order-id="<?= $order->id; ?>" data-shipping-id="<?= $order->shipping_id; ?>" data-order-amount="<?= $order->order_amount; ?>" data-total-fees="<?= $order->total_fees; ?>" data-updated-fees="<?= $updated_charges; ?>" data-is-updated-fees="<?= $order->updated_charges; ?>"><i class="mdi mdi-file-pdf"></i></button>
                                            <?php } ?>
                                        </td>
                                        <?php } ?>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">
                                        No Records Found.
                                    </td>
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
                    <div class="col-sm-12 col-md-6">
                        <ul class="pagination" style="float: right;
                            margin-right: -50px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Remark Popup start here-->
<div class="modal fade " id="create-shipment-escilation-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Ecsalate Shipment</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="escalate_shipment_form">
                    <div class="row">
                        <div class="col-lg-12">

                            <div class="form-group">
                                <label>Select Issue</label>
                                <select name="issue" required class="form-control">
                                    <option value="">Choose one</option>
                                    <option value="re-attempt - fake remarks">Re-attempt - Fake Remarks</option>
                                    <option value="re-attempt">Re-attempt</option>
                                    <option value="urgent delivery">Urgent Delivery</option>
                                    <option value="status mismatch">Status Mismatch</option>
                                    <option value="stuck in transit">Stuck in Transit</option>
                                    <option value="proof of delivery">Proof of Delivery</option>
                                    <option value="lost or damaged">Lost or Damaged</option>
                                    <option value="hold shipment">Hold Shipment</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <input type="hidden" id="esc_shipment_id" value="" name="shipment_id">
                                <label>Remarks (Optional)</label>
                                <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="generate-slip-button-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Generate Slip</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="gs_shipment_form">
                    <input type="hidden" id="gs_shipping_id" value="" name="gs_shipping_id">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Bill Generated to XB</label>
                                <input type="text" class="form-control" id="gs_total_fees" placeholder="" value="Bill Generated to XB" name="gs_total_fees" readonly="" disabled />
                            </div>

                            <div class="form-group">
                                <label>Invoice generated to Customer</label>
                                <input type="text" class="form-control" id="gs_shipping_charges" placeholder="Invoice generated to Customer" value="" name="gs_shipping_charges" required />
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Generate Slip</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('shipping/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    function bulkmanifest() {
        var orderids = [];
        $.each($("input[name='shipping_ids']:checked"), function() {
            orderids.push($(this).val());
        });
        var orderarr = orderids.join(",");
        if (orderarr != '') {
            var dataarr = {
                action: 'bulkmanifest',
                orderid: orderarr
            };
            $.ajax({
                url: '<?php echo base_url(); ?>' + 'administrator/bulkmanifest',
                data: dataarr,
                type: "post",
                datatype: "JSON",
                cache: false,
                success: function(data) {
                    location.reload();
                }
            });
        } else {
            alert('Please select the order');
        }
    }

    $('.create-shipment-escalation-button').on('click', function(e) {
        e.preventDefault();
        var shipment_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipment_ids.push($(this).val());
        });

        if (shipment_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#esc_shipment_id").val(shipment_ids);
        $('#create-shipment-escilation-modal').modal('show');
    });

    $("#escalate_shipment_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'shipping/escalate',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                    alert('Request escalated successfully');
                    location.reload();
                } else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.generate-slip-button').on('click', function(e) {
        e.preventDefault();

        var shipping_id = $(this).data('shipping-id');
        var total_fees = $(this).data('total-fees');
        var updated_charges = $(this).data('updated-fees');
        var is_updated_charges = $(this).data('is-updated-fees');

        $('#gs_shipping_id').val(shipping_id);
        $('#gs_total_fees').val(total_fees);
        $('#gs_shipping_charges').val(updated_charges);

        if(is_updated_charges > 0) {
            $('#gs_shipping_charges').prop('readonly', true);
        }

        $('#generate-slip-button-modal').modal('show');
    });

    $("#gs_shipment_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'shipping/updateChargesFranchisee',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                    window.open(data.success, "_blank");
                    location.reload();
                } else if (data.error) {
                    alert(data.error);
                }
            }
        });
    });
</script>