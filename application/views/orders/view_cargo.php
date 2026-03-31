<?php
$details_required = array(
    'order_id' => 'Order ID',
    'shipping_fname' => 'Customer Name',
    'shipping_address' => 'Address',
    'shipping_city' => 'City',
    'shipping_state' => 'State',
    'shipping_zip' => 'Pin Code',
    'shipping_phone' => 'Phone Number',
    'order_amount' => 'Order Amount',
    'order_payment_type' => 'Payment Type'
);
$valid_shipment = true;
$valid_shipment_error = '';
foreach ($details_required as $d_key => $d_value) {
    if (empty($order->{$d_key})) {
        $valid_shipment = false;
        $valid_shipment_error .= $details_required[$d_key] . ', ';
    } else {
        switch ($d_key) {
            case 'shipping_phone':
                if (!isValidPhone($order->{$d_key})) {
                    $valid_shipment = false;
                    $valid_shipment_error .= $details_required[$d_key] . ', ';
                }
                break;
            case 'shipping_zip':
                if (!isValidZip($order->{$d_key})) {
                    $valid_shipment = false;
                    $valid_shipment_error .= $details_required[$d_key] . ', ';
                }
                break;
        }
    }
}
?>
<div class="row">
    <div class="col-md-12 m-b-40">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> <?= ($order_type == 'cargo') ? "Cargo Orders" : "Orders"; ?>
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <?php
                        if ($order->fulfillment_status == "new") {
                            $edit_path = ($order_type && in_array($order_type, array('cargo'))) ? 'franchisee/orders/create_'.$order_type : 'orders/create';
                            if (!$valid_shipment) {
                            ?>
                                <a href="<?= $edit_path; ?>/<?= $order->id; ?>" data-toggle="tooltip" data-html="true" title="<?= $valid_shipment_error; ?>" class="btn btn-outline-warning btn-sm"><i class="mdi mdi-pencil"></i> Edit</a>
                            <?php } else { ?>
                                <!-- <button class="btn btn-outline-dark text-info shipnowbtn btn-sm" data-order-id='<?= $order->id; ?>' data-toggle="modal" data-target=".bd-example-modal-sm"><i class="mdi mdi-package-variant-closed"></i> Ship</button> -->
                                <a href="<?= $edit_path; ?>/<?= $order->id; ?>" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-pencil"></i> Edit</a>
                            <?php } ?>
                            <button class="btn btn-outline-dark text-danger btn-sm cancel_cargo" data-order-id='<?= $order->id; ?>'> <i class="mdi mdi-cancel"></i> Cancel</button>
                        <?php } elseif ($order->fulfillment_status == "cancelled") {
                        ?>
                            <button class="btn btn-outline-danger btn-sm">Cancelled</button>
                        <?php
                        } else {
                        ?>
                            <button class="btn btn-outline-success btn-sm"><i class="mdi mdi-package-variant-closed"></i> <?= ucwords($order->fulfillment_status); ?></button>
                        <?php
                        }
                        ?>
                        <?php if($order_type == 'ecom') { ?>
                        <a href="orders/create/<?= $order->id; ?>/clone" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-content-copy"></i> Clone</a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <?php
            $row_cls_width_style = 'style="max-width: 25%;"';
            /*if($order_type && in_array($order_type, array('cargo'))) {
                $row_cls_width_style = 'style="max-width: 20%;"';
            }*/ ?>

            <form method="post" action="<?php echo base_url('orders/orderdetailsedit') ?>">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3" <?= $row_cls_width_style; ?>>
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
                                <!-- <span> <?php
                                        // if(strtolower($products[0]->product_weight_unit) == 'kg') {
                                           
                                            // echo $order->package_weight . ' Kg';
                                        // }else{
                                            // echo round(($order->package_weight/1000), 2). ' Kg';
                                        // }
                                        ?></span> -->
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
                            <?php if (!empty($shipping)) { ?>
                                <hr />
                                <div>
                                    <?php if (!empty($courier)) { ?>
                                        <strong>Courier:</strong>
                                        <span><?= ucwords($courier->name); ?></span><br />
                                    <?php } ?>
                                    <?php if (!empty($shipping->awb_number)) { ?>
                                        <strong>AWB:</strong>
                                        <span><?= ucwords($shipping->awb_number); ?>
                                        &nbsp;<?php 
                                        if (!empty($pod_links->pod_link)) { ?>
                                            <a target="blank" style="color: #4c66fb;" href="<?php echo $pod_links->pod_link; ?>"><i class="mdi mdi-file-pdf-box" style="font-size:25px"></i></a><?php } ?>
                                        </span><br />
                                        <?php } ?>
                                    <?php if (!empty($products)) { ?>   
                                    <strong>MPS Count:</strong>
                                    <span><?= ucwords($order->no_of_boxes); ?>
                                    <?php } ?>
                                    <?php 
                                        if (0 && !empty($shipping->awb_number) && ($awb_number = explode(",", $shipping->awb_number))) {
                                        foreach ($awb_number as $awb) {
                                    ?>
                                    <br />
                                    <span><a class="text-info" href="shipping/tracking/<?= $awb; ?>" target="blank"><?= $awb; ?></a></span>
                                    <?php } } ?>
                                </div>
                                <?php } ?>
                        </div>
                        <div class="col-md-3" <?= $row_cls_width_style; ?>>
                            <h5>Warehouse Details</h5>
                            <?php if (!empty($warehouse)) { ?>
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
                        <?php if(0) { ?>
                        <div class="col-md-3" <?= $row_cls_width_style; ?>>
                            <h5>RTO Details</h5>
                            <?php
                            if (!empty($shipping)) {
                                if ($shipping->warehouse_id != $shipping->rto_warehouse_id && $shipping->rto_warehouse_id != '0') {
                            ?>
                                    <address class="m-t-10">
                                        <?php echo $rtowarehouse->name; ?><br>
                                        <?php echo $rtowarehouse->phone; ?><br>
                                        <?php echo $rtowarehouse->address_1 . ' ' . $rtowarehouse->address_2; ?><br>
                                        <?php echo $rtowarehouse->city . ' ' . $rtowarehouse->state; ?>
                                        <?php echo $rtowarehouse->country; ?>, <?php echo $rtowarehouse->zip; ?><br>
                                        <strong>GST No:</strong> <?php echo $rtowarehouse->gst_number; ?>
                                    </address>
                                <?php
                                } else {
                                ?>
                                    <span>Pickup Address and RTO Address are same<span>
                                        <?php
                                    }
                                } else {
                                        ?>
                                        Not Shipped
                                    <?php
                                }
                                    ?>
                        </div>
                        <?php } ?>
                        <div class="col-md-3" <?= $row_cls_width_style; ?>>
                            <h5>
                                Consignee Details
                            </h5>
                            <address class="m-t-10" id="oldinfo">
                                <?php echo ucwords($order->shipping_fname . ' ' . $order->shipping_lname); ?><br>
                                <?php if (!empty($order->shipping_company_name)) {
                                    echo ucwords($order->shipping_company_name) . '<br/>';
                                }; ?>
                                <?php echo $order->shipping_address; ?>,<?php echo $order->shipping_address_2; ?><br>
                                <?php echo $order->shipping_city; ?>, <?php echo $order->shipping_state; ?> <?php echo $order->shipping_zip; ?><br>
                                <?php echo $order->shipping_country; ?><br>
                                <?php echo $order->shipping_phone; ?><br>
                                <?php echo '<b>GST No:</b> ' . $order->shipping_gst_number; ?><br>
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

                        <?php
                        if($order_type=='cargo' && $cargo_sellers) {
                        ?>
                        <div class="col-md-3" <?= $row_cls_width_style; ?>>
                            <h5> Consignor Details </h5>
                            <address class="m-t-10" id="oldinfo">
                                <?php echo ucwords($cargo_sellers[0]->seller_name); ?><br>
                                <?php if (!empty($cargo_sellers[0]->seller_company_name)) {
                                    echo ucwords($cargo_sellers[0]->seller_company_name) . '<br/>';
                                }; ?>
                                <?php echo $cargo_sellers[0]->seller_address; ?><br>
                                <?php echo $cargo_sellers[0]->seller_city; ?>, <?php echo $cargo_sellers[0]->seller_state; ?> <?php echo $cargo_sellers[0]->seller_pincode; ?><br>
                                <?php echo $cargo_sellers[0]->seller_country; ?><br>
                                <?php echo $cargo_sellers[0]->seller_phone; ?><br>
                                <?php echo '<b>GST No:</b> ' . $cargo_sellers[0]->seller_gst_number; ?><br>
                            </address>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table m-t-50 table-bordered">
                            <thead>
                                <tr>                                  
                                    <th class="text-left">Invoice Number</th>
                                    <th class="text-left">Invoice Date</th>
                                    <th class="text-left">EBN Number</th>
                                    <th class="text-left">EBN Expiry</th>                                  
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if(count($invoice)>0)
                                      {
                                    foreach($invoice as $invoice)
                                    {?>                                                                
                                <tr>                    
                                    <td class="text-left"><?php echo $invoice->invoice_number; ?></td> 
                                    <td class="text-left"><?php echo $invoice->invoice_date; ?></td>
                                    <td class="text-left"><?php echo $invoice->ebill_number; ?></td>  
                                    <td class="text-left"><?php echo $invoice->ebill_expiry_date; ?></td>  
                                </tr> 
                                <?php } }else{?>
                                <tr><td colspan="4" class="text-center">No Data Found</td></tr>
                                <?php } ?>                            
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive">
                        <table class="table m-t-50">
                            <thead>
                                <tr>                                    
                                    <th class="text-left">Box Name</th>
                                    <th class="text-left">HSN Code</th>
                                    <th class="text-left">MPS No</th>
                                    <th class="text-left">LBH Unit</th>
                                    <th class="text-left">Length</th>
                                    <th class="text-left">Breadth</th>
                                    <th class="text-left">Height</th>
                                    <th class="text-left">Weight Unit</th>
                                    <th class="text-left">Weight</th>
                                    <th class="text-left">Tax</th>
                                    <th class="text-left">Price</th>
                                    <!-- <th class="text-right">No of Boxes</th> -->
                                    <!-- <th class="text-right"></th>                                     -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k = 0;
                                if($order_type && in_array($order_type, array('cargo')) && $cargo_sellers) {
                                    foreach ($products as $details) {
                                        if(strtolower($details->product_lbh_unit) == 'inch') {
                                            $details->product_length = ceil($details->product_length/2.54);
                                            $details->product_breadth = ceil($details->product_breadth/2.54);
                                            $details->product_height = ceil($details->product_height/2.54);
                                        }

                                        if(strtolower($details->product_weight_unit) == 'kg') {
                                            $details->product_weight = round(($details->product_weight/1000), 2);
                                        }
                                        ?>
                                        <?php $product_qty=$details->product_qty;
                                       
                                       if(($product_qty>1) && empty($details->awb_number)) {
                                           
                                       for($j=1;$j<=$product_qty;$j++) {
                                        ?>
                                    <tr>
                                        <td class="text-left"><?php echo $details->product_sku ; ?></td>
                                        <td class="text-left"><?php echo $details->product_hsn_code; ?></td>
                                        <td class="text-left">
                                            <?php if(!empty($details->awb_number)) {
                                                $mpsArr = explode(",", $details->awb_number);
                                                foreach($mpsArr as $mps) {
                                            ?>
                                            <!-- <div><a class="text-info" href="shipping/tracking/<?= $mps; ?>" target="blank"><?= $mps; ?></a></div> -->
                                            <div><?= $mps; ?></div>
                                            <?php } }  ?>
                                        </td>
                                        <td class="text-left"><?php echo $details->product_lbh_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_length; ?></td>
                                        <td class="text-left"><?php echo $details->product_breadth; ?></td>
                                        <td class="text-left"><?php echo $details->product_height; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight; ?></td>
                                        <td class="text-left"><?php echo $details->product_tax_per; ?></td>
                                        <td class="text-left"><?php echo $details->product_price; ?></td>
                                        <!-- <td class="text-right"><?php echo $details->product_qty; ?></td> -->
                                        <!-- <td class="text-right"></td> -->
                                    </tr>
                                    <?php } }
                                     else { ?>
                                        <tr>
                                        <td class="text-left"><?php echo $details->product_sku ; ?></td>
                                        <td class="text-left"><?php echo $details->product_hsn_code; ?></td>
                                        <td class="text-left">
                                            <?php if(!empty($details->awb_number)) {
                                                $mpsArr = explode(",", $details->awb_number);
                                                foreach($mpsArr as $mps) {
                                            ?>
                                            <!-- <div><a class="text-info" href="shipping/tracking/<?= $mps; ?>" target="blank"><?= $mps; ?></a></div> -->
                                            <div><?= $mps; ?></div>
                                            <?php } }  ?>
                                        </td>
                                        <td class="text-left"><?php echo $details->product_lbh_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_length; ?></td>
                                        <td class="text-left"><?php echo $details->product_breadth; ?></td>
                                        <td class="text-left"><?php echo $details->product_height; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight; ?></td>
                                        <td class="text-left"><?php echo $details->product_tax_per; ?></td>
                                        <td class="text-left"><?php echo $details->product_price; ?></td>
                                        <!-- <td class="text-right"><?php echo $details->product_qty; ?></td> -->
                                        <!-- <td class="text-right"></td> -->
                                    </tr>
                                    <?php } ?>
                                <?php
                                    $k++;
                                    }
                                 ?>                                
                                <tr class="bg-light">
                                    <td colspan="7" class="text-right">Grand Total</td>
                                    <td colspan="7" class="text-right"><?php echo $order->order_amount; ?> Rs.</td>
                                </tr>
                                <?php } else{?>
                                    <td colspan="9" class="text-center">No data Found</td>                              
                               <?php } ?>                               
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
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="fulfillment_info">

        </div>
    </div>
</div>