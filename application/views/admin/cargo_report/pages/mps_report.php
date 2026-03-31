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
</style>
<div class="row m-t-10 action_row_default">
   <div class="col-sm-12">
        <form method="get" action="<?= base_url('admin/cargo_report/v/mps_report') ?>">
            <div class="row" id="filter_row">
                <div class="col-sm-3">
                <label class="font-secondary">Select Date</label>
                    <div class="row">
                        <div class="col-sm-12">
                            
                             <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                          
                        </div>
                    </div>
                </div>
                
                <div class="form-group col-sm-3" style="margin-top:2px;">
                <input type="hidden" class="is_rsc" value="no">
                    <label class="font-secondary">Multiple Seller Name</label>
                    <select name="filter[seller_id][]" multiple class="selleer_post_name form-control" style="width: 100% !important;">
                            <?php
                                              
                                              if(!empty($seller_name)){
                                                foreach ($seller_name as $values) {
                                        ?>
                                        <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                            
                                           <?php
                                        }
                                    }
                                   ?>
							</select>
                            
                </div>
                <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">AWB NO(s):</label>
                                            <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="Enter AWB no(s) seperated by comma">
                                        </div>
				<div class="col-sm-3" style="margin-top:32px;">
                    <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                    <a href="<?= base_url('admin/cargo_report/v/mps_report'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
                    <?php if (in_array('cargo_shipments_export', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/cargo_report/export_mpsdata_CSV'); ?><?php
                                                                                    if (!empty($filter)) {
                                                                                        echo "?" . http_build_query($_GET);
                                                                                    }
                                                                                    ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                    <?php  } ?>
                </div>
                
            </div>
        </form>
    </div>


</div>


<div class="row m-t-10">
    <div class="col-md-12">
       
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
                                <th>POD</th>                           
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
                                            <a target='_blank' style="color: #004080;font-weight:bold;" href="admin/cargo_report/view_cargo/<?= $order->id; ?>"><?php echo $order->order_id; ?></a>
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
                                            $customeradd1 = isset($order->shipping_address) ? $order->shipping_address : '';
                                            $customeradd2 = isset($order->shipping_address_2) ? $order->shipping_address_2 : '';
                                            $compltadd = $customeradd1 . ' ' . $customeradd2;
                                            $shippcity = $order->shipping_city;
                                            $shipstate = $order->shipping_state;
                                            $shipzip = $order->shipping_zip;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate . '<br>' . $shipzip; ?>">
                                                <?= mb_strimwidth($customername, 0, 14, "..."); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $expressbees = "https://www.xpressbees.com/track";
                                            ?>
                                            <a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $expressbees; ?>"><?= ucwords($order->courier_name); ?></a><br>
                                            <i class="mdi mdi-arrow-right"></i><a target="blank" style="color: #4c66fb;" href="shipping/tracking/<?= $order->awb_number ?>"><?= ucwords($order->awb_number); ?></a>
                                            <?php //if($order->ship_status == 'new' || $order->ship_status == 'cancelled'){?>
                                                    <?php // } else{ ?>
                                               </td>
                                        <td>
                                            <?php if (!empty($order->pod_link)) { ?><a target="blank" style="color: #4c66fb;" title="pod" href="<?php echo $order->pod_link; ?>"><i class="mdi mdi-file-pdf-box" style="font-size:25px"></i></a><?php } ?><br>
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