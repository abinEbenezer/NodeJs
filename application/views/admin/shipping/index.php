<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Shipments
                        </h6>
                    </div>
                    <div class="col-sm-6 text-right">
                        <?php if (in_array('shipment_change_status', $user_details->permissions)) { ?>
                            <a href="admin/shipmentstatus/all" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-pencil"></i> Change Status</a>
                        <?php } ?>
                        <?php if (in_array('shipment_change_status', $user_details->permissions)) { ?>
                            <a href="admin/shipping/paymentmode" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-cash"></i> Change Payment Mode</a>
                        <?php } ?>
                        <?php if (in_array('shipments_export', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/shipping/exportCSV'); ?><?php
                                                                                   if (!empty($filter)) {
                                                                                       echo "?" . http_build_query($_GET);
                                                                                   }
                                                                                    ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php } ?>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/shipping/all') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="col-sm-3">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <label for="email">From Date:</label>
                                                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker-user col-sm-12">
                                                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Order ID(s):</label>
                                            <input type="text" autocomplete="off" name="filter[order_ids]" value="<?= !empty($filter['order_ids']) ? $filter['order_ids'] : '' ?>" class="form-control" placeholder="Enter order ids seperated by comma">
                                        </div>
                                        <div class="col-sm-3" style="margin-top:2px;">
                                            <label for="email">
                                                <span data-toggle="tooltip" data-html="true" title="" data-original-title="Search by Product or Customer Details">Search Query:</span>
                                            </label><input type="text" autocomplete="off" name="filter[search_query]" value="<?= !empty($filter['search_query']) ? $filter['search_query'] : '' ?>" class="form-control" placeholder="Search Anything">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">AWB NO(s):</label>
                                            <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="Enter AWB no(s) seperated by comma">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Courier:</label>
                                            <select name="filter[courier_id]" class="form-control js-select2" style="width: 100% !important;">
                                                <option value="">All</option>
                                                <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                                                    <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-3">
                                            <label for="email">Method:</label>
                                            <select name="filter[pay_method]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $pay_method = '';
                                                if (!empty($filter['pay_method']))
                                                    $pay_method = $filter['pay_method'];
                                                ?>
                                                <option <?php if ($pay_method == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?> value="cod">COD</option>
                                                <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?> value="prepaid">Prepaid
                                                </option>
                                                <option <?php if ($pay_method == 'reverse') { ?> selected <?php } ?> value="reverse">Reverse</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-4" style="margin-top:2px;">
                                            <label class="font-secondary">Multiple Seller Name </label>
                                             <select name="filter[seller_id][]" multiple class="postDataName form-control" style="width: 100% !important;">                                                
                                             <?php
                                              
                                              if(!empty($seller_name)){
                                                foreach ($seller_name as $values) {
                                        ?>
                                        <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                            
                                           <?php
                                        }
                                    }
                                   ?>    </select>
                                        </div>
                                        <div class="form-group col-sm-2" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/shipping/all'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
                                    </div>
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
                        $status_filters['filter']['open_shipments'] = '';
                        $btn_class = 'btn-default';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm  <?= (!isset($_GET['filter']['ship_status']) || $_GET['filter']['ship_status'] == '') ? 'btn-info' : 'btn-default'; ?>">All</a>
                    </div>
                    <div class="col-sm-1">
                        <?php
                        $status_filters['filter']['ship_status'] = 'new';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'new') ? 'btn-info' : 'btn-default'; ?>">New</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'booked';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'booked') ? 'btn-info' : 'btn-default'; ?>">Booked (<?= array_key_exists('booked', $count_by_status) ? $count_by_status['booked'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'pending pickup';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'pending pickup') ? 'btn-info' : 'btn-default'; ?>">PP (<?= array_key_exists('pending pickup', $count_by_status) ? $count_by_status['pending pickup'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['ship_status'] = 'in transit';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'in transit') ? 'btn-info' : 'btn-default'; ?>">IT (<?= array_key_exists('in transit', $count_by_status) ? $count_by_status['in transit'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-1">
                        <?php
                        $status_filters['filter']['ship_status'] = 'out for delivery';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'out for delivery') ? 'btn-info' : 'btn-default'; ?>">OFD (<?= array_key_exists('out for delivery', $count_by_status) ? $count_by_status['out for delivery'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-1">
                        <?php
                        $status_filters['filter']['ship_status'] = 'delivered';
                        ?>
                        <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['ship_status']) && $_GET['filter']['ship_status'] == 'delivered') ? 'btn-info' : 'btn-default'; ?>">DL (<?= array_key_exists('delivered', $count_by_status) ? $count_by_status['delivered'] : '0' ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <button class="btn btn-sm btn-block <?= (isset($_GET['filter']['ship_status']) && in_array($_GET['filter']['ship_status'], array('rto', 'lost', 'damaged', 'cancelled'))) ? 'btn-info' : 'btn-default'; ?> dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= (isset($_GET['filter']['ship_status']) && in_array($_GET['filter']['ship_status'], array('rto', 'lost', 'damaged', 'cancelled'))) ? ucwords($_GET['filter']['ship_status']) : 'More'; ?> <?= !empty($_GET['filter']['rto_status']) ? ucwords($_GET['filter']['rto_status']) : ''; ?>
                        </button>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                            <?php
                            $status_filters['filter']['ship_status'] = 'cancelled';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Cancelled</a>
                            <?php
                            $status_filters['filter']['ship_status'] = 'lost';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Lost</a>
                            <?php
                            $status_filters['filter']['ship_status'] = 'damaged';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Damaged</a>
                            <?php
                            $status_filters['filter']['ship_status'] = 'rto';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO All</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'in transit';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO In Transit</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'delivered';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO Delivered</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'lost';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO Lost</a>
                            <?php
                            $status_filters['filter']['rto_status'] = 'damaged';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">RTO Damaged</a>
                            <?php
                            $status_filters['filter']['ship_status'] = '';
                            $status_filters['filter']['rto_status'] = '';
                            $status_filters['filter']['open_shipments'] = 'yes';
                            ?>
                            <a href="<?= base_url('admin/shipping/all') . '?' . http_build_query($status_filters); ?>" class="dropdown-item">Open Shipments</a>

                        </div>
                    </div>

                </div>
                <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">
                                <?php if (in_array('cancel_shipment', $user_details->permissions)) { ?>
                                    <button class="btn btn-outline-dark btn-sm admin-bulk-cancel-button"><i class="mdi mdi-cancel text-danger"></i> Cancel Process</button>
                                <?php } ?>
                                <?php if (in_array('shipment_escalate', $user_details->permissions)) { ?>
                                    <button class="btn btn-outline-dark create-shipment-escalation-button"><i class="mdi mdi-message-text-outline"></i> Escalate</button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Seller</th>
                                <th>Product</th>
                                <th>Weight</th>
                                <th>Payment</th>
                                <th style="width:10px;">Customer</th>
                                <th>Carrier</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($orders)) {
                                foreach ($orders as $order) {
                                    $sellername = $order->user_fname . ' ' . $order->user_lname;
                            ?>
                                    <tr>

                                        <td><input value="<?= $order->shipping_id; ?>" type="checkbox" class="multiple_checkboxes" name="shipping_ids"></td>
                                        <td>
                                            <a target='_blank' style="color: #004080;font-weight:bold;" href="admin/shipping/view/<?= $order->id; ?>"><?php echo $order->order_id; ?></a>
                                        </td>
                                        <td><?= date('d-m-Y', $order->shipping_created); ?></td>
                                        <td>
                                            <?php
                                            $sellercmpy = $order->company_name;
                                            ?>
                                            <a target="_blank" href="admin/users/viewuser/<?php echo $order->user_id; ?>">
                                                <span data-toggle="tooltip" data-html="true" title="<?= $sellername . '<br>' . $sellercmpy; ?>"> <?= mb_strimwidth($sellername, 0, 20, "..."); ?>
                                                </span>
                                            </a>
                                        </td>
                                        <td>
                                            <?php
                                            $products = $order->products;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $products; ?>"><?= mb_strimwidth($products, 0, 14, "..."); ?>
                                            </span>
                                        </td>
                                        <td><?= is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0'; ?> Kg</td>
                                        <td><?= $order->order_amount; ?> (<?= strtoupper($order->order_payment_type); ?>)</td>

                                        <td>
                                            <?php
                                            $customername = ucwords($order->shipping_fname . ' ' . $order->shipping_lname);
                                            $customerphn = isset($order->shipping_phone) ? $order->shipping_phone : '';
                                            $alt_phone = isset($order->alternate_phone) ? $order->alternate_phone : '';
                                            $customeradd1 = isset($order->shipping_address) ? $order->shipping_address : '';
                                            $customeradd2 = isset($order->shipping_address_2) ? $order->shipping_address_2 : '';
                                            $compltadd = $customeradd1 . ' ' . $customeradd2;
                                            $shippcity = $order->shipping_city;
                                            $shipstate = $order->shipping_state;
                                            $shipzip = $order->shipping_zip;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . $customerphn . '<br>'. '<br>' . $alt_phone . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate . '<br>' . $shipzip; ?>">
                                                <?= mb_strimwidth($customername, 0, 14, "..."); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $expressbees = "https://www.xpressbees.com/track";
                                            ?>
                                            <a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $expressbees; ?>"><?= ucwords($order->courier_name); ?></a><br>
                                            <i class="mdi mdi-arrow-right"></i><a target="blank" style="color: #4c66fb;" href="shipping/tracking/<?= $order->awb_number ?>"><?= ucwords($order->awb_number); ?></a><br>
                                        </td>

                                        <td style="width:12%;">

                                            <?php if ($order->ship_status == 'new') { ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm">Processing</button>
                                                <br><?php if (!empty($order->ship_message)) { ?><span style="color:#8b0001;"><?= $order->ship_message; ?></span><?php } ?>
                                            <?php } else if ($order->ship_status == 'booked') { ?>
                                                <button type="button" class="btn btn-outline-success btn-sm">Booked</button>
                                            <?php } elseif ($order->ship_status == 'pending pickup') { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm">Waiting for Pickup</button>
                                            <?php } elseif (in_array($order->ship_status, array('lost', 'damaged'))) {
                                            ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($order->ship_status) ?></button>
                                            <?php } elseif ($order->ship_status == 'rto') { ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm">RTO <?= !empty($order->rto_status) ? ucwords($order->rto_status) : '' ?> </button>
                                            <?php } elseif ($order->ship_status == 'cancelled') {
                                            ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>
                                            <?php } elseif ($order->ship_status == 'exception') { ?>
                                                <button <?php if (!empty($order->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $order->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Exception</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm"><?= $order->ship_status; ?></button>
                                            <?php } ?>

                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center">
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
                    <div class="col-sm-12 col-md-7">
                        <ul class="pagination" style="float: right;
                            margin-right: 40px;">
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
                                <!-- <select name="issue" required class="form-control">
                                    <option value="">Choose one</option>
                                    <option value="proof of delivery">Proof of Delivery</option>
                                    <option value="re-attempt">Re-attempt</option>
                                    <option value="self collect - branch address required">Self Collect - Branch Address Required</option>
                                    <option value="forward stuck in transit">Forward Stuck In Transit</option>
                                    <option value="forward delivery dispute">Forward Delivery Dispute</option>
                                    <option value="rto stuck in transit">RTO Stuck In Transit</option>
                                    <option value="rto delivery dispute">RTO Delivery Dispute</option>
                                    <option value="hold shipment">Hold Shipment</option>
                                    <option value="rto instruction">RTO Instruction</option>
                                    <option value="change payment type">Change Payment Type - COD/Prepaid</option>
                                    <option value="reverse pickup delivery issue">Reverse Pickup Delivery Issue</option>
                                    <option value="status mismatch">Status Mismatch</option>
                                    <option value="other">Other</option>
                                </select> -->
                                <?php
                                $issues=array(
                                    '' => 'Choose one',
                                    'OTP request' => 'OTP request',
                                    'urgent delivery' => 'Urgent Delivery',
                                    're-attempt' => 'Reattempt',
                                    'RTO instruction' => 'RTO Instruction',
                                    'self collect - branch address required' => 'Self collect - Branch address required',
                                    'alternate contact / address' => 'Alternate contact / address',
                                    'POD required' => 'POD required',
                                    'tech-error' => 'Tech Error',
                                    'hold shipment' => 'Hold shipment',
                                    'fake NDR' => 'Fake NDR',
                                    'forward stuck in transit' => 'Forward stuck in transit',
                                    'RTO stuck in transit' => 'RTO stuck in transit',
                                    'fake delivery updated' => 'Fake delivery updated',
                                    'RTO undelivered' => 'RTO undelivered',
                                    'wrong product received' => 'Wrong product received',
                                    'shipment status'=>'Shipment Status',
                                    'claim status'=>'Claim Status'
                                    

                             );
                             $js = "class='form-control'";
                             echo form_dropdown('filter[issue]', $issues, !empty($filter['issue']) ? $filter['issue'] : '', $js);
                             ?>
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

<!--View Shipmet-->
<div class="modal fade modal-slide-right" id="shipment-view-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <input style="display:none;" type="hidden" name="shipmentajaxid" id="shipmentajaxid">
            <div class="invoiceviewmaindata" id="showshipmentdataids"></div>
            <div class="modal-footer"></div>
        </div>
    </div>
</div>
<!--View Shipment-->

<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/shipping/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $('.pickup-shipment-button').on('click', function(e){
        e.preventDefault();
        var shipment_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipment_ids.push($(this).val());
        });
        if (shipment_ids.length < 1) {
            alert('Please select records');
            return;
        }
        $.ajax({
            url: 'admin/actions/create_pickup',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                   console.log(data.success);
                  //  location.reload();
                } else if (data.error)
                    alert(data.error);
            }
        });

        console.log(shipment_ids);
    })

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
            url: 'admin/actions/escalate_shipment',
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

    function Shipmentlookchange(action, id) {
        document.getElementById('shipmentajaxid').value = id;
        $('#showshipmentdataids').hide();
        $.ajax({
            url: "<?php echo base_url(); ?>admin/shipping/shipmentviewAjax",
            type: 'POST',
            data: {
                'id': id
            },
            success: function(data) {
                $('#showshipmentdataids').show();
                $('#shipment-view-modal').modal('show');
                document.getElementById('showshipmentdataids').innerHTML = data;
            }
        });
    }
</script>



