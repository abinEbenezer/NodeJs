            <style>
                .text_right {
                    float: right;
                    margin: auto;
                }

                .card {
                    box-shadow: none !important;
                }
            </style>
            <div class="row">
                <div class="col-md-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Shipment ID</th>
                                            <th>Seller Details</th>
                                            <th>Shipment Date</th>
                                            <th>Courier Name</th>
                                            <th>AWB No</th>
                                            <th>POD</th>
                                            <th>Shipment status</th>
                                            <!--  <th>Message status</th>-->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($shiphistory)) {
                                            foreach ($shiphistory as $shiphistory) {
                                                if($shiphistory->is_franchise=='yes' && $shiphistory->is_rsc=='no'){
                                                    $userview_url="admin/cargo_users/viewuser/".$shiphistory->user_id;
                                                }
                                                if($shiphistory->is_franchise=='yes' && $shiphistory->is_rsc=='yes'){
                                                    $userview_url="admin/franchise_rsc_user/viewuser/".$shiphistory->user_id;
                                                }
                                                if($shiphistory->login_role=='1'){
                                                    $userview_url="admin/fba_users/viewuser/".$shiphistory->user_id;
                                                }
                                        ?>
                                                <tr>
                                                    <td><?php echo $shiphistory->shipping_id ?></td>
                                                    <td>
                                                        <a target="_blank" style="color: #004080;font-weight:bold;" href="<?php echo $userview_url; ?>">
                                                            <?= $shiphistory->fname . ' ' . $shiphistory->lname; ?><br><?= $shiphistory->company_name; ?>
                                                        </a>
                                                    </td>
                                                    <td><?= date('d-m-Y', $shiphistory->shipping_created); ?></td>
                                                    <td><?= $shiphistory->courier_name; ?></td>
                                                    <td><?= strtoupper($shiphistory->awb_number); ?> </td>
                                                    <td>
                                                        <?php if (!empty($pod_link->pod_link)) { ?><a target="blank" title="pod" style="color: #4c66fb;" href="<?php echo $pod_link->pod_link; ?>"><i class="mdi mdi-file-pdf-box" style="font-size:25px"></i></a><?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($shiphistory->ship_status == 'new') { ?>
                                                            <button <?php if (!empty($shiphistory->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $shiphistory->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Processing</button>
                                                        <?php } else if ($shiphistory->ship_status == 'booked') { ?>
                                                            <button type="button" class="btn btn-outline-success btn-sm">Booked</button>
                                                        <?php } elseif ($shiphistory->ship_status == 'pending pickup') { ?>
                                                            <button type="button" class="btn btn-outline-info btn-sm">Waiting for Pickup</button>
                                                        <?php } elseif (in_array($shiphistory->ship_status, array('lost', 'damaged'))) {
                                                        ?>
                                                            <button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($shiphistory->ship_status) ?></button>
                                                        <?php } elseif ($shiphistory->ship_status == 'cancelled') {
                                                        ?>
                                                            <button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>
                                                        <?php } elseif ($shiphistory->ship_status == 'exception') { ?>
                                                            <button <?php if (!empty($shiphistory->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $shiphistory->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Exception</button>
                                                        <?php } else { ?>
                                                            <button type="button" class="btn btn-outline-info btn-sm"><?= $shiphistory->ship_status; ?></button>
                                                        <?php } ?>
                                                    </td>
                                                    <!--  <td>
                                                        <?php if ($shiphistory->sms == '0') { ?>
                                                            <a class="btn btn-outline-warning btn-sm">Not Sent</a>
                                                        <?php } else {
                                                        ?>
                                                            <button type="button" class="btn btn-outline-info btn-sm">Sent</button>
                                                        <?php
                                                        } ?>
                                                    </td>-->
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
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm" style="width: 115%;">
                                    <thead>
                                        <tr>
                                            <th>Pick Date</th>
                                            <th>Del. Date</th>
                                            <th>Exp. Del. Date</th>
                                            <th>Reached At Des. Hub</th>
                                            <th>OFD Att. Date's</th>
                                            <th>Total OFD Att.</th>
                                            <th>RTO Mark Date</th>
                                            <th>RTO Del. Date</th>
                                            <th>Last NDR Reason</th>
                                            <th>Last NDR Date</th>
                                            <th>Last Att. Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($ship_tracking)) {
                                            foreach ($ship_tracking as $ship_tracking) {
                                        ?>
                                                <tr>
                                                    <td><?php  if ($ship_tracking->pickup_time == '0') {
                                                        ?>
                                                        Not Track
                                                     <?php }else{ 
                                                         echo date('d-m-Y', $ship_tracking->pickup_time);
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->delivered_time == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->delivered_time); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->expected_delivery_date == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->expected_delivery_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->reached_at_destination_hub == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->reached_at_destination_hub); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->ofd_attempt_1_date == '0') {
                                                        ?>
                                                            First Attempt: Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            First Attempt: <?= date('d-m-Y', $ship_tracking->ofd_attempt_1_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                        <br>
                                                        <?php
                                                        if ($ship_tracking->ofd_attempt_2_date == '0') {
                                                        ?>
                                                            Second Attempt: Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            Second Attempt: <?= date('d-m-Y', $ship_tracking->ofd_attempt_2_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                        <br>
                                                        <?php
                                                        if ($ship_tracking->ofd_attempt_3_date == '0') {
                                                        ?>
                                                            Third Attempt: Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            Third Attempt: <?= date('d-m-Y', $ship_tracking->ofd_attempt_3_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?= $ship_tracking->total_ofd_attempts; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->rto_mark_date == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->rto_mark_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->rto_delivered_date == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->rto_delivered_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?= $ship_tracking->last_ndr_reason; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->last_ndr_date == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->last_ndr_date); ?>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if ($ship_tracking->last_attempt_date == '0') {
                                                        ?>
                                                            Not Track
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <?= date('d-m-Y', $ship_tracking->last_attempt_date); ?>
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
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-md-12 m-b-40">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            Order Details
                                        </div><br>
                                        <div class="list-group list  list-group-flush">
                                            <div class="list-group-item ">
                                                <strong>Order No:</strong>
                                                <p class="text_right"><?php echo $order->order_id; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Date:</strong>
                                                <p class="text_right"><?php echo date('M d, Y', $order->order_date); ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Payment Type:</strong>
                                                <p class="text_right"><?php echo ucwords($order->order_payment_type); ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Order Weight:</strong>
                                                <p class="text_right"><?= is_numeric($order->package_weight) ? round($order->package_weight) : '0'; ?> g</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Charged Weight:</strong>
                                                <p class="text_right"><?= is_numeric($shipping->charged_weight) ? round($shipping->charged_weight) : '0'; ?> g</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Dimension:</strong>
                                                <p class="text_right">
                                                    <?php
                                                    if (empty($order->package_length && $order->package_height && $order->package_breadth)) {
                                                    ?>
                                                        <span>Null</span>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <span>
                                                            <?= $order->package_length . ' x ' . $order->package_height . ' x ' . $order->package_breadth; ?>
                                                        </span>
                                                    <?php
                                                    }
                                                    ?>
                                                </p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Grand Total:</strong>
                                                <p class="text_right"><?php echo $order->order_amount; ?> ₹.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            Customer Details
                                        </div><br>
                                        <div class="list-group list  list-group-flush">
                                            <div class="list-group-item ">
                                                <strong>Customer Name:</strong>
                                                <p class="text_right"><?php echo ucwords($order->shipping_fname . ' ' . $order->shipping_lname); ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Address:</strong>
                                                <p class="text_right"><?php echo $order->shipping_address; ?>,<?php echo $order->shipping_address_2; ?> <?php echo $order->shipping_city; ?>, <?php echo $order->shipping_state; ?>, <?php echo $order->shipping_zip; ?>, <?php echo $order->shipping_country; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Phone</strong>
                                                <p class="text_right"><?php echo $order->shipping_phone; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Alternate Phone</strong>
                                                <p class="text_right"><?php echo $order->alternate_phone; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            Warehouse Details
                                        </div><br>
                                        <div class="list-group list  list-group-flush">
                                            <div class="list-group-item ">
                                                <strong>Warehouse Name:</strong>
                                                <p class="text_right"><?php echo $warehouse->name; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Warehouse Phone:</strong>
                                                <p class="text_right"><?php echo $warehouse->phone; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Warehouse Add:</strong>
                                                <p class="text_right"><?php echo $warehouse->address_1 . ' ' . $warehouse->address_2 . ' ' . $warehouse->city . ' ' . $warehouse->state . ' ' . $warehouse->country . ' ' . $warehouse->zip; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>GST No:</strong>
                                                <p class="text_right"><?php echo $warehouse->gst_number; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    if ($shipping->warehouse_id != $shipping->rto_warehouse_id && $shipping->rto_warehouse_id != '0') {
                                    ?>
                                        <div class="card m-b-30">
                                            <div class="card-header bg-dark text-white">
                                                RTO Details
                                            </div><br>
                                            <div class="list-group list  list-group-flush">
                                                <div class="list-group-item ">
                                                    <strong>Warehouse Name:</strong>
                                                    <p class="text_right"><?php echo $rtowarehouse->name; ?></p>
                                                </div>
                                                <div class="list-group-item ">
                                                    <strong>Warehouse Phone:</strong>
                                                    <p class="text_right"><?php echo $rtowarehouse->phone; ?></p>
                                                </div>
                                                <div class="list-group-item ">
                                                    <strong>Warehouse Add:</strong>
                                                    <p class="text_right"><?php echo $rtowarehouse->address_1 . ' ' . $rtowarehouse->address_2 . ' ' . $rtowarehouse->city . ' ' . $rtowarehouse->state . ' ' . $rtowarehouse->country . ' ' . $rtowarehouse->zip; ?></p>
                                                </div>
                                                <div class="list-group-item ">
                                                    <strong>GST No:</strong>
                                                    <p class="text_right"><?php echo $rtowarehouse->gst_number; ?></p>
                                                </div>
                                            </div>
                                        </div><?php
                                            } else {
                                                ?>
                                    <?php
                                            }
                                    ?>
                                </div>
                                <div class="col-md-6">
                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            Courier Details
                                        </div><br>
                                        <div class="list-group list  list-group-flush">
                                            <div class="list-group-item ">
                                                <strong>Courier Name:</strong>
                                                <p class="text_right"><?php echo ucwords($shiphistory->courier_name); ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>AWB No:</strong>
                                                <p class="text_right"><?php echo $shiphistory->awb_number; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Current Status:</strong>
                                                <p class="text_right"><?php echo ucwords($shiphistory->ship_status); ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Zone:</strong>
                                                <p class="text_right"><?php echo ucwords($shiphistory->zone); ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            Billing Details
                                        </div>
                                        <?php
                                        if ($order->order_type == 'cargo') {
                                        ?>
                                            <div>
                                                <button type="button" onclick="myFunction(<?= $order->shipment_id ?>)" data-toggle="modal" data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn" style="float: right; margin: 5px 0 0 0;">Cargo Chrages</button>
                                            </div>
                                        <?php } ?><br>
                                        <div class="list-group list  list-group-flush">
                                            <div class="list-group-item ">
                                                <strong>Courier Charge:</strong>
                                                <p class="text_right"><?= $shipping->courier_fees; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>COD Fees:</strong>
                                                <p class="text_right"><?= $shipping->cod_fees; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Total Fees:</strong>
                                                <p class="text_right"><?= $shipping->total_fees; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Reversed:</strong>
                                                <p class="text_right"><?php echo ($shipping->fees_refunded == '1') ? 'Yes' : 'No'; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>COD Reverse Amount:</strong>
                                                <p class="text_right"><?php echo $shipping->cod_reverse_amount; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Applied Weight:</strong>
                                                <p class="text_right"><?= is_numeric($order->package_weight) ? round($order->package_weight) : '0'; ?> g</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Weight Charged:</strong>
                                                <p class="text_right"><?= $shipping->charged_weight; ?> g</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>RTO Charged:</strong>
                                                <p class="text_right"><?= $shipping->rto_charges; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>RTO Extra Charged Weight:</strong>
                                                <p class="text_right"><?= $shipping->rto_extra_weight_charges; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>RTO Date:</strong>
                                                <p class="text_right"> <?= ($shipping->rto_date == '0') ? 'Null' : date('M d, Y', $shipping->rto_date); ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Extra Charged Weight:</strong>
                                                <p class="text_right"><?= $shipping->extra_weight_charges; ?></p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            Remittance Details
                                        </div><br>
                                        <div class="list-group list  list-group-flush">
                                            <div class="list-group-item ">
                                                <strong>Receipt Id:</strong>
                                                <p class="text_right"><?= $shipping->receipt_id; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Receipt Amount:</strong>
                                                <p class="text_right"><?= $shipping->receipt_amount; ?> ₹.</p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Remittance Id:</strong>
                                                <p class="text_right"><?= $shipping->remittance_id; ?></p>
                                            </div>
                                            <div class="list-group-item ">
                                                <strong>Fees Refunded:</strong>
                                                <p class="text_right"><?= $shipping->fees_refunded; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if (!empty($shipping)) { ?>
                                        <hr />
                                        <div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="table-responsive ">
                                <table class="table m-t-50">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Product</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-right">Product Total</th>
                                            <th class="text-right">Product SKU</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $k = 0;
                                        foreach ($products as $details) {
                                        ?>
                                            <tr>
                                                <td class="text-center" id="oldproductname">
                                                    <p class="text-black m-0"><?php echo $details->product_name; ?></p>
                                                </td>
                                                <td class="text-center" id="oldproductqty"><?php echo $details->product_qty; ?>
                                                </td>
                                                <td class="text-right"><?php echo $details->product_price; ?> ₹.</td>
                                                <td class="text-right"><?php echo $details->product_sku; ?></td>
                                            </tr>
                                        <?php
                                            $k++;
                                        }
                                        ?>
                                        <tr class="bg-light">
                                            <td colspan="2" class="text-right">Shipping Charge</td>
                                            <td colspan="2" class="text-right"><?php echo $order->shipping_charges; ?> ₹.</td>
                                        </tr>
                                        <tr class="bg-light">
                                            <td colspan="2" class="text-right">Discount Charge</td>
                                            <td colspan="2" class="text-right"><?php echo $order->discount; ?> ₹.</td>
                                        </tr>
                                        <tr class="bg-light">
                                            <td colspan="2" class="text-right">Grand Total</td>
                                            <td colspan="2" class="text-right"><?php echo $order->order_amount; ?> ₹.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                    <div class="modal-content" id="fulfillment_info">
                    </div>
                </div>
            </div>
            <div class="modal fade" id="log_form" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Cargo Charges </h5>
                </div>
                <div class="modal-body">
                        <div class="input-group">
                            <textarea type="text" id="log_cell_details" value="" class="form-control" readonly style="height: 200px;"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-11 text-right">
                            <button type="button" id="button" class="btn btn-primary" onclick="copyToClipboard();">Copy</button>
                        </div>
                    </div><br/>
                    
                </div>
            </div>
        </div>
            <script>
                function myFunction(id) {


                    $.ajax({
                        url: 'admin/cargo_shipping/cargo_charges',
                        type: "GET",
                        dataType: 'json',
                        data: {
                            'shipment_id': id
                        },
                        cache: false,
                        success: function(data) {

                            if (data) {
                                list = data.data_get.cargo_charges + '\n\n';
                            

                                if (list != '') {
                                    $("#log_cell_details").val(list);
                                    $('#log_form').modal('show');
                                }
                            } else {
                                $('#log_form').modal('hide');
                            }
                        }
                    });
                }


                function copyToClipboard() {
                    var textBox = document.getElementById("log_cell_details");
                    textBox.select();
                    document.execCommand("copy");
                    var change = document.getElementById("button");
                    if (change.innerHTML == "Copy") {
                        change.innerHTML = "Copied";
                    } else {
                        change.innerHTML = "Copy";
                    }
                }
            </script>