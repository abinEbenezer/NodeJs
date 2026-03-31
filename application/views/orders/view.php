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
                            <i class="mdi mdi-checkbox-intermediate"></i> <?= ($user_details->is_franchise == 'yes') ? "Franchise Orders" : "Orders"; ?>
                        </h4>
                    </div>
                   
                    <div class="col-md-6 text-right">
                        <?php
                        if ($order->fulfillment_status == "new")
                        {

                            if($user_details->is_franchise == 'no' && $order_type == 'ecom'){
                                $edit_path = 'orders/create';
                          
                            }elseif($user_details->is_franchise == 'yes'){
                                $edit_path = ($order_type && in_array($order_type, array('cargo'))) ? 'franchisee/orders/create_'.$order_type : 'form/update_order';
                          
                            }
                             if (!$valid_shipment)
                            {
                                if($order->order_payment_type == 'reverse')
                                {
                            ?>
                            <a href="orders/reverse_create/<?= $order->id; ?>" data-toggle="tooltip" data-html="true" title="<?= $valid_shipment_error; ?>" class="btn btn-outline-warning btn-sm"><i class="mdi mdi-pencil"></i> Edit</a>
                            <?php
                                }
                                else
                                {
                                ?>
                            <a href="<?= $edit_path; ?>/<?= $order->id; ?>" data-toggle="tooltip" data-html="true" title="<?= $valid_shipment_error; ?>" class="btn btn-outline-warning btn-sm"><i class="mdi mdi-pencil"></i> Edit</a>    
                                <?php
                                }
                            }
                            else
                            {
                                if($order->order_payment_type == 'reverse')
                                {
                            ?>
                                <button class="btn btn-outline-dark text-info shipnowbtn btn-sm" data-order-id='<?= $order->id; ?>' data-toggle="modal" data-target=".bd-example-modal-sm"><i class="mdi mdi-package-variant-closed"></i> Ship</button>
                                <a href="orders/reverse_create/<?= $order->id; ?>" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-pencil"></i> Edit</a>
                            <?php
                                }
                                else{
                                    ?>
                                <a href="<?= $edit_path; ?>/<?= $order->id; ?>" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-pencil"></i> Edit</a>    
                                    <?php        
                                    }
                            }
                            ?>
                            <button class="btn btn-outline-dark text-danger btn-sm cancel_order" data-order-id='<?= $order->id; ?>'> <i class="mdi mdi-cancel"></i> Cancel</button>
                        <?php } elseif ($order->fulfillment_status == "cancelled") {
                        ?>
                            <button class="btn btn-outline-danger btn-sm">Cancelled</button>
                        <?php
                        } 
                        elseif ($order->fulfillment_status == "fulfilled" && $order->fulfilled_from_api == "fulfill from store")
                        {
                        ?>
                            <button style="background-color: #19b5fe; color: white" class="btn btn-sm" data-toggle="tooltip" data-html="true" title="<?= ucwords($order->fulfilled_from_api);?>"><?php echo ucwords($order->fulfillment_status);?></button>
                        <?php
                        }
                        else
                        {
                        ?>
                            <button class="btn btn-outline-success btn-sm"><i class="mdi mdi-package-variant-closed"></i> <?= ucwords($order->fulfillment_status); ?></button>
                        <?php
                        }
                        ?>
                        <?php if($user_details->is_franchise == 'no' && $order_type == 'ecom')
                        {
                            if($order->order_payment_type == 'reverse')
                                {
                            ?>
                                <a href="orders/reverse_create/<?= $order->id; ?>/clone" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-content-copy"></i> Clone</a>
                            <?php
                            }
                            else
                            {
                            ?>
                                <a href="orders/create/<?= $order->id; ?>/clone" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-content-copy"></i> Clone</a>
                            <?php
                            }
                        }

                        if($user_details->is_franchise == 'yes' && $order_type == 'ecom'){
                            ?>
                                <a href="form/update_order/<?= $order->id; ?>/clone" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-content-copy"></i> Clone</a>
                         
                            <?php
                        }
                            ?>
                    </div>
                </div>
            </div>

            <?php
            $row_cls_width_style = 'style="max-width: 25%;"';
            if($order_type && in_array($order_type, array('cargo'))) {
                $row_cls_width_style = 'style="max-width: 20%;"';
            } ?>

            <form method="post" action="<?php echo base_url('orders/orderdetailsedit') ?>">
                <div class="card-body">
                    <div class="row"> 
                        <div class="col-md-3" <?php //$row_cls_width_style; ?>>
                            <h5>Order</h5>
                            <div class="pb-1">
                                <strong>Order No:</strong>
                                <span><?php echo $order->order_id; ?></span>
                            </div>
                            <div class="pb-1">
                                <strong>Date:</strong>
                                <span><?php echo date('M d, Y', $order->order_date); ?></span>
                            </div>
                            <div class="pb-1">
                                <strong>Payment Type:</strong>
                                <span><?php echo ucwords($order->order_payment_type); ?></span>
                            </div>
                            <div class="pb-1">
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
                            <?php if($order->order_payment_type == 'reverse')
                            {
                            ?>
                                <div>
                                <strong>Category</strong>
                                <span><?php echo ucwords($products[0]->categories); ?></span>
                                </div>
                                <div>
                                <strong>QC Check Status</strong>
                                <span><?php echo !empty($order->qccheck == '1') ? 'Yes' : 'No'; ?></span>
                                </div>
                            <?php
                            }
                            ?>
                            <?php if (!empty($shipping)) { ?>
                                <hr />
                                <div>
                                    <?php if (!empty($courier)) { ?>
                                        <strong>Courier:</strong>
                                        <span><?= ucwords($courier->name); ?></span><br />
                                    <?php } ?>
                                    <!-- <?php if (!empty($shipping->awb_number)) { ?>
                                        <strong>AWB:</strong>
                                        <span><?= ucwords($shipping->awb_number); ?></span><br />
                                    <?php } ?> -->
                                    <span>AWB : <a class="text-info" href="shipping/tracking/<?= $shipping->awb_number; ?>" target="blank"><?= $shipping->awb_number; ?></a></span>
                                    &nbsp;<?php 
                                        if (!empty($pod_links->pod_link)) { ?>
                                            <a target="blank" style="color: #4c66fb;" href="<?php echo $pod_links->pod_link; ?>"><i class="mdi mdi-file-pdf-box" style="font-size:25px"></i></a><?php } ?>
                                </div>
                                <?php } ?> 
                            </div>     
                        <div class="col-md-3" >
                            <h5>  
                            <?= ($order_type == 'ecom' && $user_details->is_franchise == 'yes') ? 'Warehouse/RTO' : 'Warehouse'; ?> Details
                            </h5>
                           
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
                        <?php if($user_details->is_franchise == 'no'){ ?>
                        <div class="col-md-3">
                            <h5>
                                <!-- RTO Details -->
                             <?php echo 'RTO Details'; ?>
                            </h5>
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
                            <?php } else {?> <span>Pickup Address and RTO Address are same<span>
                            <?php } } else { ?> Not Shipped <?php } ?>
                        </div>
                        <?php } ?>
                        <div class="col-md-3">
                            <h5>
                                <!-- Consignee Details -->
                            <?= ($user_details->is_franchise == 'yes') ? 'Consignee' : 'Customer'; ?> Details                    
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
                                Alternate Phone <?php echo $order->alternate_phone; ?><br>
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
                        <?php if($user_details->is_franchise == 'yes'){ ?>
                        <div class="col-md-3">
                            <h5>
                                <!-- Customer Details -->
                            <?= ($user_details->is_franchise == 'yes') ? 'Consignor' : ''; ?> Details
                            </h5>
                           <?php if (!empty($consigner)) { ?>
                            <address class="m-t-10" id="oldinfo">
                                <?php echo ucwords($consigner->fname . ' ' . $consigner->lname); ?><br>
                                <?php echo $consigner->address; ?><br>
                                <?php echo $consigner->city; ?>, <?php echo $consigner->state; ?> <?php echo $consigner->pincode; ?><br>
                                <?php echo $consigner->country; ?><br>
                                <?php echo $consigner->phone; ?><br>
                                <?php echo '<b>GST No:</b> ' . $consigner->gst_number; ?><br>
                            </address>
                            <?php }else {?>
                                <address class="m-t-10" id="oldinfo">
                                    NA
                                </address>
                                <?php }?>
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
                        <?php } ?>
                

                        <?php if($user_details->is_franchise == 'yes'){ ?>
                            <?php if (!empty($drop_off->hub_phone_no) && $order->order_pickup_location=='drop-off' && !empty($hubdetails)) { ?>
                        <div class="col-md-3">
                        <hr />
                            <h5>
                                <!-- Customer Details -->
                            <?= ($user_details->is_franchise == 'yes') ? 'Drop off Details' : ''; ?> 
                            </h5>
                            <div class="pb-1">
                                <strong>Name:</strong>
                                <span><?php echo $drop_off->hub_contact_name; ?></span>
                            </div>
                            <div class="pb-1">
                                <strong>Phone No:</strong>
                                <span><?php echo $drop_off->hub_phone_no; ?></span>
                            </div>
                            <div class="pb-1">
                                <strong>Address:</strong>
                                <span><?php echo $drop_off->hubaddress; ?></span>
                            </div>
                            <div class="pb-1">
                                <strong>City:</strong>
                                <span><?php echo $drop_off->hub_city; ?></span>
                            </div>
                           
                        </div>
                        <?php }
                        } ?>
                        <?php
                        if($order_type && in_array($order_type, array('cargo')) && $cargo_sellers) {
                        ?>
                        <div class="col-md-4">
                            <h5> 
                                <?= ($order_type && in_array($order_type, array('cargo'))) ? 'Seller' : 'Customer'; ?> Details
                            </h5>
                            <address class="m-t-10" id="oldinfo">
                                <?php echo ucwords($cargo_sellers->seller_name); ?><br>
                                <?php if (!empty($cargo_sellers->seller_company_name)) {
                                    echo ucwords($cargo_sellers->seller_company_name) . '<br/>';
                                }; ?>
                                <?php echo $cargo_sellers->seller_address; ?><br>
                                <?php echo $cargo_sellers->seller_city; ?>, <?php echo $cargo_sellers->seller_state; ?> <?php echo $cargo_sellers->seller_pincode; ?><br>
                                <?php echo $cargo_sellers->seller_country; ?><br>
                                <?php echo $cargo_sellers->seller_phone; ?><br>
                            </address>
                        </div>
                        <?php
                        }
                        ?>
                      
                </div>
                <!-- Invoce Details -->
                
                <?php  if($order_type == 'ecom' && $user_details->is_franchise =='yes' && (!empty($order->id))){ ?>
                   <?php if($invoice !=''){?>                       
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
                                <tr>                    
                                    <td class="text-left"><?php echo $invoice->invoice_number; ?></td> 
                                    <td class="text-left"><?php echo $invoice->invoice_date; ?></td>
                                    <td class="text-left"><?php echo $invoice->ebill_number; ?></td>  
                                    <td class="text-left"><?php echo $invoice->ebill_expiry_date; ?></td>  
                                </tr>                             
                            </tbody>
                        </table>
                </div>
                <?php }else{ ?>
                <?php } } ?>
                <!-- End of the Invoice Details  -->    
                    <div class="table-responsive">
                        <table class="table m-t-50">
                            <thead>
                                <tr>
                                    <?php
                                    //if($order_type && in_array($order_type, array('cargo')) && $cargo_sellers) {
                                    if($order_type=='ecom' && $user_details->is_franchise == 'yes') {                                   
                                    ?>
                                    <th class="text-left">Product Description</th>
                                    <th class="text-left">Quanitity</th>
                                    <!-- <th class="text-left">Amount</th> -->
                                    <th class="text-left">SKU</th>
                                    <th class="text-left">HSN Code</th>
                                    <th class="text-right">Total</th>
                                    <?php } else { ?>
                                    <th class="text-center">Product</th>
                                    <th class="text-right">Product SKU</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-right">Product Price</th>
                                    <th class="text-right">Product Total</th>
                                   
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k = 0;
                                //if($order_type && in_array($order_type, array('cargo')) && $cargo_sellers) {
                                    if($order_type=='ecom' && $user_details->is_franchise == 'yes') {                                    
                                    foreach ($products as $details) {
                                ?>
                                    <tr>
                                        <td class="text-left"><?php echo $details->product_name; ?></td>
                                        <td class="text-left"><?php echo $details->product_qty; ?></td>
                                        <!-- <td class="text-left"><?php echo $details->product_amount; ?></td> -->
                                        <td class="text-left"><?php echo $details->product_sku; ?></td>
                                        <td class="text-left"><?php echo $details->product_hsn_code; ?></td>                                      
                                        <td class="text-right"><?php echo $details->product_price; ?></td>
                                    </tr>
                                <?php
                                    $k++;
                                    }
                                } else {
                                    foreach ($products as $details) {
                                ?>
                                    <tr>
                                        <td class="text-center" id="oldproductname">
                                            <p class="text-black m-0"><?php echo $details->product_name; ?></p>
                                        </td>
                                        <td class="text-right"><?php echo $details->product_sku; ?></td>
                                        <td class="text-center" id="oldproductqty">
                                            <?php echo $details->product_qty; ?>
                                        </td>
                                         <td class="text-right"><?php echo $details->product_price/$details->product_qty; ?></td> 
                                        <td class="text-right"><?php echo $details->product_price; ?></td>
                                    </tr>
                                <?php
                                    $k++;
                                    }
                                }
                                ?>

                                <?php if($order->order_payment_type == 'reverse')
                                {
                                ?>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Product Usage</td>
                                        <td colspan="2" class="text-right"><?php echo !empty($products[0]->product_usage == '1') ? 'Yes' : 'No'; ?></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Product Damage</td>
                                        <td colspan="2" class="text-right"><?php echo !empty($products[0]->product_damage == '1') ? 'Yes' : 'No'; ?></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Brand Check</td>
                                        <td colspan="2" class="text-right"><?php echo !empty($products[0]->brandname == '1') ? 'Yes' : 'No'; ?></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Product Size</td>
                                        <td colspan="2" class="text-right"><?php echo !empty($products[0]->productsize == '1') ? 'Yes' : 'No'; ?></td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Product Colour</td>
                                        <td colspan="2" class="text-right"><?php echo !empty($products[0]->productcolor == '1') ? 'Yes' : 'No'; ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <?php if($order_type == 'ecom' && $user_details->is_franchise =="no") {

                                     if ($order->shipping_charges > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">Shipping Charges</td>
                                        <td colspan="4" class="text-right"><?php echo $order->shipping_charges; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                               
                                <?php if ($order->cod_charges > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">COD Charges</td>
                                        <td colspan="4" class="text-right"><?php echo $order->cod_charges; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <?php if ($order->discount > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">Discount</td>
                                        <td colspan="4" class="text-right"><?php echo $order->discount; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <tr class="bg-light">
                                    <td colspan="4" class="text-right">Grand Total</td>
                                    <td colspan="4" class="text-right"><?php echo $order->order_amount; ?> Rs.</td>
                                </tr>
                                <?php if ($order->collectable_amount > 0) { ?>
                                   
                                   <tr class="bg-light">
                                       <td colspan="4" class="text-right">Collectable Amount</td>
                                       <td colspan="4" class="text-right"><?php echo $order->collectable_amount; ?> Rs.</td>
                                   </tr>
                               <?php } ?>

                                <?php } else { 
                                    if ($order->shipping_charges > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">Shipping Charges</td>
                                        <td colspan="4" class="text-right"><?php echo $order->shipping_charges; ?> Rs.</td>
                                    </tr>
                                <?php } 
                                if ($order->tax_amount > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">Tax Amount</td>
                                        <td colspan="4" class="text-right"><?php echo $order->tax_amount; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <?php if ($order->cod_charges > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">COD Charges</td>
                                        <td colspan="4" class="text-right"><?php echo $order->cod_charges; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <?php if ($order->discount > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">Discount</td>
                                        <td colspan="4" class="text-right"><?php echo $order->discount; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <tr class="bg-light">
                                    <td colspan="4" class="text-right">Grand Total</td>
                                    <td colspan="4" class="text-right"><?php echo $order->order_amount; ?> Rs.</td>
                                </tr>
                             <?php if ($order->collectable_amount > 0) { ?>
                                   
                                    <tr class="bg-light">
                                        <td colspan="4" class="text-right">Collectable Amount</td>
                                        <td colspan="4" class="text-right"><?php echo $order->collectable_amount; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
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