            <div class="row">
                <div class="col-md-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Shipment ID</th>
                                            <th>Shipment Date</th>
                                            <th>Courier Name</th>
                                            <th>AWB No</th>
                                            <th>Shipment status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($shiphistory)) {
                                            foreach ($shiphistory as $shiphistory) {
                                        ?>
                                                <tr>
                                                    <td><?php echo $shiphistory->shipping_id ?></td>
                                                    <td><?= date('d-m-Y', $shiphistory->shipping_created); ?></td>
                                                    <td><?= $shiphistory->courier_name; ?></td>
                                                    <td>
                                                    <span><a class="text-info" href="shipping/tracking/<?= $shiphistory->awb_number; ?>" target="blank"><?= strtoupper($shiphistory->awb_number); ?></a></span>
                                                    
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
                                                            <button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($shiphistory->ship_status); ?></button>
                                                        <?php } elseif ($shiphistory->ship_status == 'cancelled') {
                                                        ?>
                                                            <button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>
                                                        <?php } elseif ($shiphistory->ship_status == 'exception') { ?>
                                                            <button <?php if (!empty($shiphistory->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $shiphistory->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Exception</button>
                                                        <?php } else { ?>
                                                            <button type="button" class="btn btn-outline-info btn-sm"><?= $shiphistory->ship_status; ?></button>
                                                        <?php } ?>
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
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="m-b-0">
                                        <i class="mdi mdi-checkbox-intermediate"></i> Orders
                                    </h4>
                                </div>
                                <div class="col-md-6 text-right">
                                    <?php
                                    if ($order->fulfillment_status == "new") {
                                    ?>
                                        <button class="btn btn-danger btn-sm" data-order-id='<?= $order->id; ?>'> <i class="mdi mdi-cancel"></i> Cancel</button>
                                    <?php } elseif ($order->fulfillment_status == "cancelled") {
                                    ?>
                                        <button class="btn btn-danger btn-sm">Cancelled</button>
                                    <?php
                                    } else {
                                    ?>
                                        <button class="btn btn-success btn-sm"><i class="mdi mdi-package-variant-closed"></i> <?= ucwords($order->fulfillment_status); ?></button>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="<?php echo base_url('orders/orderdetailsedit') ?>">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h4 class="font-primary">Order</h4>
                                        <div class="">
                                            <strong>Order No:</strong>
                                            <span><?php echo $order->order_id; ?></span>
                                        </div>
                                        <div class="">
                                            <strong>Date:</strong>
                                            <span><?php echo date('M d, Y', $order->order_date); ?></span>
                                        </div>
                                        <div class="">
                                            <strong>Payment Type:</strong>
                                            <span><?php echo ucwords($order->order_payment_type); ?></span>
                                        </div>
                                        <div class="">
                                            <strong>Order Weight:</strong>
                                            <span><?= is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0'; ?> Kg</span>
                                        </div>
                                        <div class="">
                                            <strong>Dimension:</strong>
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
                                        </div>
                                        <?php 
                                        // pr($shipping,1);
                                        if (!empty($shipping)) { ?>
                                            <hr />
                                            <div>
                                                <?php if (!empty($courier)) { ?>
                                                    <strong>Courier:</strong>
                                                    <span><?= ucwords($courier->name); ?></span><br />
                                                <?php } ?>
                                                <strong>MPS Group ID:</strong>
                                                <!-- <span><a class="text-info" href="shipping/tracking/<?= $shipping->awb_number; ?>" target="blank"><?= $shipping->awb_number; ?></a></span> -->
                                               <?php echo $shipping->parent_awb_number; ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Warehouse Details</h5>
                                        <?php if (!empty($shipping)) { ?>
                                            <address class="m-t-10">
                                                <?php echo $warehouse->name; ?><br>
                                                <?php echo $warehouse->phone; ?><br>
                                                <?php echo $warehouse->address_1; ?><br>
                                                <?php echo $warehouse->address_2; ?><br>
                                                <?php echo $warehouse->city; ?>, <?php echo $warehouse->state; ?><br>
                                                <?php echo $warehouse->country; ?>, <?php echo $warehouse->zip; ?><br>
                                                <strong>GST No:</strong> <?php echo $warehouse->gst_number; ?>
                                            </address>
                                        <?php } else { ?>
                                            Not Shipped
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <h5>
                                            Customer Details
                                        </h5>
                                        <address class="m-t-10" id="oldinfo">
                                            <?php echo ucwords($order->shipping_fname . ' ' . $order->shipping_lname); ?><br>
                                            <?php echo $order->shipping_address; ?>,<?php echo $order->shipping_address_2; ?><br>
                                            <?php echo $order->shipping_city; ?>, <?php echo $order->shipping_state; ?> <?php echo $order->shipping_zip; ?><br>
                                            <?php echo $order->shipping_country; ?><br>
                                            <?php echo $order->shipping_phone; ?><br>
                                        </address>
                                        <div style="display:none;" id="updatedname">
                                            <div class="card-body">
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label>First Name</label>
                                                        <input type="text" name="firstname" class="form-control" value="<?php echo $order->shipping_fname; ?>" placeholder="Enter First Name">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>Last Name</label>
                                                        <input type="text" name="lastname" value="<?php echo $order->shipping_lname; ?>" class="form-control" placeholder="Enter Last Name">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label>First Address</label>
                                                        <input type="text" class="form-control" name="firstadd" value="<?php echo $order->shipping_address; ?>" placeholder="Enter First Address">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>Second Address</label>
                                                        <input type="text" name="secondadd" value="<?php echo $order->shipping_address_2; ?>" class="form-control" placeholder="Enter Second Address">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label>City</label>
                                                        <input type="text" class="form-control" name="customercity" value="<?php echo $order->shipping_city; ?>" placeholder="Enter Customer City">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>State</label>
                                                        <input type="text" name="customerstate" value="<?php echo $order->shipping_state; ?>" class="form-control" placeholder="Enter Customer State">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label>Country</label>
                                                        <input type="text" class="form-control" name="customercountry" value="<?php echo $order->shipping_country; ?>" placeholder="Enter Customer Country">
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <label>Zip Code</label>
                                                        <input type="text" name="customerzipcode" value="<?php echo $order->shipping_zip; ?>" class="form-control" placeholder="Enter Zip Code.">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <label>Phone</label>
                                                        <input type="hidden" name="orderid" value="<?php echo $order->order_id; ?>">
                                                        <input type="text" name="customercell" value="<?php echo $order->shipping_phone; ?>" class="form-control" placeholder="Enter Customer Phone">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
                                                    <td class="text-right"><?php echo $details->product_price; ?></td>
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
                                                <td colspan="2" class="text-right">COD Charges</td>
                                                <td colspan="2" class="text-right"><?php echo $order->cod_charges; ?> Rs.</td>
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
                                <!--<div class="text-md-right">
                                <input type="submit" class="btn btn-success" value="Save" />
                                <a href="#!" class="btn btn-primary"> <i class="mdi mdi-refresh"></i> &nbsp; Reset</a>
                                </div>-->
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                    <div class="modal-content" id="fulfillment_info">

                    </div>
                </div>
            </div>