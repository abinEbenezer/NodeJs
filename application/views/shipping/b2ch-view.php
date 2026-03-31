<?php
$is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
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
                            <i class="mdi mdi-checkbox-intermediate"></i> <?= ($user_details->is_franchise == 'yes') ? "B2CH Orders" : "Orders"; ?>
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                      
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
                                <strong>MPS Group ID:</strong>
                                <span><?php if(!empty($group_id)) echo ucwords($group_id); ?></span>
                            </div>
                            <!-- <div class="pb-1">
                                <strong>Order Weight:</strong>
                                <span><?= is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0'; ?> Kg</span>
                            </div> -->
                            <?php // pr($order,1); ?>
                          
                            <?php if (!empty($shipping)) { ?>
                                
                                <!-- <div>
                                    <?php if (!empty($courier)) { ?>
                                        <strong>Courier:</strong>
                                        <span><?= ucwords($courier->name); ?></span><br />
                                    <?php } ?>
                                  
                                    <span>AWB : <a class="text-info" href="shipping/tracking/<?= $shipping->awb_number; ?>" target="blank"><?= $shipping->awb_number; ?></a></span>
                                </div> -->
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


                
                <div class="table-responsive">
                        <table class="table m-t-50">
                            <thead>
                                <tr>                                    
                                    <th class="text-left">Box Name</th>
                                    <th class="text-left">HSN Code</th>
                                   
                                    <th class="text-left">LBH Unit</th>
                                    <th class="text-left">Length</th>
                                    <th class="text-left">Breadth</th>
                                    <th class="text-left">Height</th>
                                    <th class="text-left">Weight Unit</th>
                                    <th class="text-left">Weight</th>
                                    <th class="text-left">AWB Number</th>
                                    <th class="text-left">Tax</th>
                                    <th class="text-left">Price</th>
                                    <th class="text-left">Status</th>
                                    <?php if($user_details->is_franchise && $is_child_account == 0) { ?>
                                        <!-- <th>Slip</th> -->
                                        <?php } ?>

                                </tr>
                            </thead>
                            <tbody>
                                <?php // pr($products,1);
                                $k = 0;
                                if($order_type) {
                                    $order_amount = 0;
                                    $collectable_amount = 0;  
                                    foreach ($products as $details) {
                                        $order_amount       += $details->product_price;
                                        $collectable_amount += (!empty($details->collectible_amount)) ? $details->collectible_amount : $details->product_price ;

                                        if(strtolower($details->product_lbh_unit) == 'inch') {
                                            $details->product_length = ceil($details->product_length/2.54);
                                            $details->product_breadth = ceil($details->product_breadth/2.54);
                                            $details->product_height = ceil($details->product_height/2.54);
                                        }

                                        if(strtolower($details->product_weight_unit) == 'kg') {
                                            $details->product_weight = round(($details->product_weight/1000), 2);
                                        }
                                        ?>
                                    <tr>
                                        <td class="text-left"><?php echo $details->product_sku ; ?></td>
                                        <td class="text-left"><?php echo $details->product_hsn_code; ?></td>
                                      
                                        <td class="text-left"><?php echo $details->product_lbh_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_length; ?></td>
                                        <td class="text-left"><?php echo $details->product_breadth; ?></td>
                                        <td class="text-left"><?php echo $details->product_height; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight; ?></td>
                                        <td class="text-left">
                                            
                                        <?php if (!empty($details->awb_number)) { ?><a target="blank" style="color: #4c66fb;" href="shipping/tracking/<?= $details->awb_number ?>"><?= ucwords($details->awb_number); ?></a><?php } ?>
                                        
                                        </td>
                                        <td class="text-left"><?php echo $details->product_tax_per; ?></td>
                                        <td class="text-left"><?php echo $details->product_price; ?></td>


                                        <td>
                                            <?php $details->ship_status = strtolower($details->ship_status); ?>

                                            <?php if ($details->ship_status == 'new') { ?>
                                                <button <?php if (!empty($details->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $details->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Processing</button>
                                            <?php } else if ($details->ship_status == 'booked') { ?>
                                                <button type="button" class="btn btn-outline-success btn-sm">Booked</button>
                                            <?php } elseif ($details->ship_status == 'pending pickup') { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm">Waiting for Pickup</button>
                                            <?php } elseif ($details->ship_status == 'cancelled') { ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm" <?php if (!empty($details->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $details->ship_message; ?>" <?php } ?>>Cancelled</button>
                                            <?php } elseif (in_array($details->ship_status, array('lost', 'damaged'))) { ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($details->ship_status); ?></button>
                                            <?php } elseif ($details->ship_status == 'rto') { ?>
                                                <button type="button" class="btn btn-outline-warning btn-sm">RTO <?= !empty($details->rto_status) ? ucwords($details->rto_status) : '' ?> </button>
                                            <?php } elseif ($details->ship_status == 'exception') { ?>
                                                <button <?php if (!empty($details->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $details->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-info btn-sm">Exception</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm"><?= ucwords($details->ship_status); ?></button>
                                            <?php } ?>
                                        </td>




                                        <?php
                                        if($is_franchise) {
                                            $updated_charges = $details->updated_charges;

                                            // $courier_type = !empty($order->courier_type) ? $order->courier_type : 'surface';
                                            // if($courier_type && empty($updated_charges)) {
                                            //     $mrp_markup_data = !empty($mrp_markup[$courier_type]['percentage']) ? $mrp_markup[$courier_type]['percentage'] : '';

                                            //     $flat_percentage = (empty($order->calculated_weight) || $order->calculated_weight == '500') ? $mrp_markup_data['500'] : $mrp_markup_data['other'];

                                            //     $updated_charges = ($flat_percentage) ? round(($order->total_fees * $flat_percentage) / 100, 2) : '';
                                            }
                                        ?>

                                        <!-- <td>
                                           <?php if($is_franchise && $is_child_account == 0) { ?>
                                            <?php if ($details->ship_status == 'booked' || $details->ship_status == 'pending pickup') { ?>
                                                <button type="button" class="btn btn-outline-info btn-sm generate-slip-button" data-order-id="<?= $details->id; ?>" data-shipping-id="<?= $details->shipping_id; ?>" data-order-amount="<?= $details->product_price; ?>" data-total-fees="<?= $details->total_fees; ?>" data-updated-fees="<?= $updated_charges; ?>" data-is-updated-fees="<?= $details->updated_charges; ?>"><i class="mdi mdi-file-pdf"></i></button>
                                            <?php } } ?>
                                        </td> -->
                                        <!-- <td class="text-right"></td> -->
                                    </tr>
                                <?php
                                    $k++;
                                    }
                                 ?>                                
                                <tr class="bg-light">
                                    <td colspan="7" class="text-right">Grand Total</td>
                                    <td colspan="7" class="text-right"><?php echo $order_amount; ?> Rs.</td>
                                </tr>
                                <?php if($shipping->order_payment_type!='prepaid')
                                { ?>
                                <tr class="bg-light">
                                    <td colspan="7" class="text-right">Collectable Amount</td>
                                    <td colspan="7" class="text-right"><?php echo $collectable_amount; ?> Rs.</td>
                                </tr>
                                <?php } ?>

                                <?php } else{?>
                                    <td colspan="9" class="text-center">No data Found</td>                              
                               <?php } ?>                               
                            </tbody>
                        </table>
                    </div>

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
            url: 'shipping/updateB2chChargesFranchisee',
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