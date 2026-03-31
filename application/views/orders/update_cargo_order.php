<style>
    .card {
        box-shadow: none;
    }

    .card:hover {
        box-shadow: none;
    }

    .card-header {
        padding: 10px;
    }

    .table thead th {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: unset;
        text-transform: initial;
        color: #95aac9;
        border-bottom-width: 1px;
        background-color: #f9fbfd;
        text-align: center;
    }

    .text_size {
        font-size: 12px;
    }

    .table thead th {
        text-align: left !important;
    }

    .table td {
        padding: .4rem;
    }
</style>
<section class="admin-content">
    <div class="container-fuild">
        <div class="row m-h-100 align-items-center justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg">
                    <div class="p-all-25">
                        <form id="commentForm" method="post" action="<?= base_url('form/createUpdateOrder/'.$order_id); ?>" class="form-horizontal" enctype="multipart/form-data">
                      
                        <div id="rootwizard">
                                <div class="tab-content">
                                    <div class="" id="cargo_form_div">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Order Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <?php $div =''; if(!empty($order->awb_numbers)){ $div="col-sm-3";  }else{ $div="col-sm-4"; } ?>     
                                                        <div class="row">
                                                        <input type="hidden" name="order_type_new" id="order_type_new" required="" class="form-control" placeholder="Enter Consignor Name" value="<?= $order_type; ?>">
                                                            <div class="form-group <?php echo $div; ?>">
                                                                <label>Order ID</label>
                                                                <input type="text" name="order_id" id="order_id" required="" class="form-control" placeholder="Enter Consignor Name" value="<?= set_value('order_id', !empty($order->order_id) ? $order->order_id . (($clone) ? '-Copy' : '') : time()); ?>">
                                                            </div>
                                                            <div class="form-group <?php echo $div; ?>">
                                                                <label>Order Type</label>
                                                                <select id="paymenttype" required="" name="payment_method" class="form-control"  onchange="get_order_type(this.value)">
                                                                    <?php
                                                                    $pay_selected = strtolower(set_value('payment_method', !empty($order->order_payment_type) ? $order->order_payment_type : ''));
                                                                    ?>
                                                                    <option <?php if ($pay_selected == 'cod') { ?> selected="" <?php } ?> value="COD">Cash on Delivery</option>
                                                                    <option <?php if ($pay_selected == 'prepaid') { ?> selected="" <?php } ?> value="prepaid">Prepaid</option>
                                                                </select>
                                                            </div>
                                                            <?php if($is_child_account>0)
                                                            {

                                                            }
                                                            else { ?>
                                                            <div class="form-group <?php echo $div; ?>">
                                                                <label>Pickup From </label>
                                                                <select required="" name="is_warehouse" required class="form-control" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                                                                <?php 
                                                              
                                                                      if(!empty($hubdetails)){
                                                                        if($order->order_pickup_location== 'drop-off'){
                                                                   ?>
                                                                    <option value="1" >Franchise Location</option>
                                                                    <option value="2" >Consignor Location</option>
                                                                    <option value="3" <?php if(!empty($order->order_pickup_location) && $order->order_pickup_location=='drop-off'){ echo 'selected'; }?>>Drop off</option>
                                                                    
                                                                     <?php
                                                                        }   
                                                                        else{
                                                                            ?>
                                                                     <option value="1" <?php if(!empty($cargo_sellers->is_franchisee) && $cargo_sellers->is_franchisee==1){ echo 'selected'; }?>>Franchise Location</option>
                                                                    <option value="2" <?php if(!empty($cargo_sellers->is_franchisee) && $cargo_sellers->is_franchisee==2){ echo 'selected'; }?>>Consignor Location</option>
                                                                     <option value="3" >Drop off</option>
                                                                    

                                                                        <?php

                                                                        }
                                                            } 
                                                              else {
                                                                    ?>
                                                                    <option value="1" <?php if(!empty($cargo_sellers->is_franchisee) && $cargo_sellers->is_franchisee==1){ echo 'selected'; }?>>Franchise Location</option>
                                                                    <option value="2" <?php if(!empty($cargo_sellers->is_franchisee) && $cargo_sellers->is_franchisee==2){ echo 'selected'; }?>>Consignor Location</option>
                                                                   
                                                                    
                                                                    <?php
                                                                }
                                                                ?>
                                                                
                                                                </select>
                                                            </div>
                                                            <?php } ?>
                                                            <!--- update awb number --->
                                                        <?php if(!empty($order->awb_numbers)){ ?>
                                                            <div class="form-group <?php echo $div; ?>">
                                                                <label>Awb Number</label>
                                                                <input type="text" name="awb_number" id="awb_number" class="form-control" placeholder="Enter Awb Number" value="<?= set_value('awb_numbers', !empty($order->awb_numbers) ? $order->awb_numbers : ''); ?>">
                                                            </div>
                                                        <?php } ?>

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12 dropoffDetails" style="display:none">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Drop Off Details
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                            
                                                        <div class="row">
                                                         
                                                           
                                                            <div class="form-group col-sm-4">
                                                            <label>Hub Details <span class="hub_addresss" data-toggle="tooltip" data-html="true" title="" data-original-title=""> <i class="mdi mdi-information"></i> </span></label>
                                                                <select  name="hub_center_id" id="hub_details" onchange="hub_centerDetails(this.value)" class="form-control">
                                                                     <option value="" disabled>Select Hub Details</option>
                                                                        <?php
                                                                        if(!empty($hubdetails)){
                                                                        foreach ($hubdetails as $hub) {
                                                                        ?>
                                                                            <option value="<?= $hub->hubid; ?>" <?php if(!empty($warehouse_drop->hub_center_id) && $warehouse_drop->hub_center_id == $hub->hubid){ echo 'selected';} ?>><?= $hub->hubname.'- '.$hub->city .'- '. $hub->pincode ."   ".$hub->cutofftime; ?></option>
                                                                        <?php }
                                                                        } ?>

                                                                        </select>
                                                            </div>
                                                            <div class="form-group col-sm-4">
                                                            <label>Contact Name</label>
                                                      <input type="text" autocomplete="nope" name="hub_contact_name" id="hub_contact_name" class="pickup form-control" placeholder="Enter Contact Name" value="<?=  !empty($warehouse_drop->hub_contact_name) ? $warehouse_drop->hub_contact_name : '' ?>">
                     
                                                            </div>
                                                            <div class="form-group col-sm-4">
                                                            <label>Phone No</label>
                                                            <input type="text" autocomplete="nope" id="hub_phone_no" name="hub_phone_no" id="hub_phone_no"  class="pickup form-control" placeholder="Enter Phone No" value="<?=  !empty($warehouse_drop->hub_phone_no) ? $warehouse_drop->hub_phone_no : '' ?>" minlength="10" maxlength="10" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                                                        </div>

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Consignor Information
                                                        </h5>
                                                    </div>
                                                    <?php $is_disabled = !empty($cargo_sellers)  ? '' : ''; ?>
                                                    <div class="card-body">
                                                        <input type="hidden" name="seller_id" id="seller_id" value="<?= $default_warehouse->id ?? '0'; ?>">

                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Consignor Name</label>
                                                                <?php if($is_child_account>0)
                                                                    { ?>
                                                                <select name="customer_id" class="form-control" style="width: 100% !important;" required>
                                                                
                                                                    <?php } else { ?>
                                                                        <select name="customer_id" class="form-control serchable-input" style="width: 100% !important;" required>
                                                                <option value="">Select Consignor</option>
                                                                    <option value="new">New Consignor</option>
                                                                    <?php } ?>
                                                                    <?php
                                                                    $cus_data = [];
                                                                    foreach ($customer as $a) {
                                                                        $cus_data[$a->id] = $a;
                                                                    ?>
                                                                        <?php if($is_child_account>0)
                                                                    { ?>
                                                                    <option value="<?= $a->id; ?>" <?= ($order->child_id == $a->id) ? 'selected' : ''; ?>><?= $a->fname . '-' . $a->phone; ?></option>

                                                                   <?php } else { ?>
                                                                        <option value="<?= $a->id; ?>" <?= ($order->customer_id == $a->id) ? 'selected' : ''; ?>><?= $a->fname . '-' . $a->phone; ?></option>
                                                                    <?php } }?>
                                                                    
                                                                </select>
                                                                <input type="hidden" name="seller_name" id="seller_name" placeholder="Consignor Name" required="" class="pickup form-control  mt-2" autocomplete="nope">

                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" autocomplete="nope" name="seller_phone" id="seller_phone" required="" class="pickup form-control" placeholder="Enter Consignor Phone" value="<?= $cargo_sellers->phone ?? ''; ?>" minlength="10" maxlength="10" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Pincode</label>
                                                            <input type="text" autocomplete="nope" name="seller_pincode" id="seller_pincode" required="" class="pickup form-control" onchange="get_pincode_data(this.value,'seller_city','seller_state')" placeholder="Enter Consignor Pincode" value="<?= $cargo_sellers->pincode ?? '' ?>" minlength="6" maxlength="6">

                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" autocomplete="nope" name="seller_city" id="seller_city" required="" class="pickup form-control" placeholder="Enter Consignor City" value="<?= $cargo_sellers->city ?? ''; ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <select name="seller_state" id="seller_state" required="" class="pickup form-control" placeholder="Enter Consignor State" <?= $is_disabled; ?> style="width:100%;">
                                                                    <option value="">Select State</option>
                                                                    <?php
                                                                    asort($state_codes);
                                                                    foreach ($state_codes as $key => $values) {
                                                                    ?>
                                                                        <option <?php if (isset($cargo_sellers->state) && strtolower($cargo_sellers->state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo strtolower($values); ?>"><?php echo ucwords($values); ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group ">
                                                            <label>Consigner Address</label>
                                                            <input name="seller_address" type="text" autocomplete="nope" id="seller_address" required="" class="pickup form-control" placeholder="Enter Consignor Address" <?= $is_disabled; ?> value="<?= (!empty($cargo_sellers->address) ? $cargo_sellers->address : '') ?>">

                                                        </div>
                                                        <div class="form-group ">
                                                            <label>GST Number <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span></label>
                                                            <input type="text" autocomplete="nope" name="seller_gst_number" id="seller_gst_number" class="form-control" placeholder="Enter GST Number" value="<?= strip_tags($cargo_sellers->gst_number) ?? '' ?>" minlength="15" maxlength="15">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white" style="background: #4c66fb !important;">
                                                        <h5 class="m-b-0">
                                                            Consignee Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Consignee Name</label>
                                                                <input type="text" autocomplete="nope" name="consignee_name" id="consignee_name" required="" class="destination form-control" placeholder="Enter Consignee Name" value="<?= set_value('consignee_name', !empty($order->shipping_fname) ? $order->shipping_fname." ".$order->shipping_lname : '') ?>">

                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" autocomplete="nope" name="consignee_phone" id="consignee_phone" required="" class="destination form-control" placeholder="Enter Consignee Phone" value="<?= set_value('consignee_phone', !empty($order->shipping_phone) ? $order->shipping_phone : '') ?>" minlength="10" maxlength="10">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Pincode</label>
                                                            <input type="text" autocomplete="nope" name="consignee_pincode" id="consignee_pincode" required="" onchange="get_pincode_data(this.value,'consignee_city','consignee_state')" class="destination form-control" placeholder="Enter Consignee Pincode" value="<?= set_value('consignee_pincode', !empty($order->shipping_zip) ? $order->shipping_zip : '') ?>" minlength="6" maxlength="6">
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" autocomplete="nope" name="consignee_city" id="consignee_city" required="" class="destination form-control" placeholder="Enter Consignee City" value="<?= set_value('consignee_city', !empty($order->shipping_city) ? $order->shipping_city : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <select name="consignee_state" id="consignee_state" required="" class="destination form-control" placeholder="Enter Consignee State">

                                                                    <option value="">Select State</option>
                                                                    <?php
                                                                    asort($state_codes);
                                                                    foreach ($state_codes as $key => $values) {
                                                                    ?>
                                                                        <option <?php if (!empty($order->shipping_state) && strtolower($order->shipping_state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo strtolower($values); ?>"><?php echo ucwords($values); ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Consignee Address</label>
                                                            <input type="text" autocomplete="nope" name="consignee_address" required="" id="consignee_address" class="destination form-control" placeholder="Enter Consignee Address" value="<?= set_value('consignee_address', !empty($order->shipping_address) ? $order->shipping_address." ".$order->shipping_address_2 : '') ?>">

                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-12">
                                                                <label>GST Number <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span></label>
                                                                <input type="text" autocomplete="nope" id="consignee_gst_number"  name="consignee_gst_number" class="form-control" placeholder="Enter GST Number" value="<?= set_value('consignee_gst_number', !empty($order->shipping_gst_number) ? $order->shipping_gst_number : '') ?>" minlength="15" maxlength="15">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                            <div class="table-responsive">

                                                <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">Product Description</th>
                                                            <th class="bg-info text-white">Quantity</th>
                                                            <th class="bg-info text-white">Total Amount</th>
                                                            <th class="bg-info text-white">Tax Rate (%) <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span> </th>
                                                            <th class="bg-info text-white">SKU(Optional)</th>
                                                            <th class="bg-info text-white">HSN Code <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span></th>

                                                            <th class="bg-info text-white">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper" class="product_table_tbody" >
                                                        <?php
                                                        
                                                        $k = 0;
                                                        if (!empty($product)) {
                                                            foreach ($product as $details) {
                                                                $details = (object) $details;
                                                                // echo "<pre>"; print_r($details); die;

                                                                if (empty($error)) {
                                                                    if (strtolower($details->product_lbh_unit) == 'inch') {
                                                                        $details->product_length = ceil($details->product_length / 2.54);
                                                                        $details->product_breadth = ceil($details->product_breadth / 2.54);
                                                                        $details->product_height = ceil($details->product_height / 2.54);
                                                                    }

                                                                    if (strtolower($details->product_weight_unit) == 'kg') {
                                                                        $details->product_weight = ceil($details->product_weight / 1000);
                                                                    }
                                                                }
                                                        ?>
                                                                <tr id="customerfield<?php echo $k; ?>" class="item custom_field_product">
                                                                    <td>
                                                                        <input type="hidden" name="products[<?= $k; ?>][pro_id]" value="<?= set_value('pro_id', !empty($details->id) ? $details->id : '') ?>">
                                                                        <input type="text" id="product_name<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control text_size" placeholder="Product Name" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_qty<?php echo $k; ?>" name="products[<?= $k; ?>][product_qty]" required="" class="form-control text_size qty4" placeholder="Product Qty" value="<?= set_value('product_qty', !empty($details->product_qty) ? $details->product_qty : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_price<?php echo $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control text_size qty5" placeholder="Product Price" value="<?= set_value('product_price', !empty($details->product_price) ? $details->product_price : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_tax_per<?php echo $k; ?>" name="products[<?= $k; ?>][product_tax_per]" class="form-control text_size tax_rate_load  product_tax_per<?php echo $k; ?>" placeholder="Product Tax Per" value="<?= set_value('product_tax_per', !empty($details->product_tax_per) ? $details->product_tax_per : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_sku<?php echo $k; ?>" name="products[<?= $k; ?>][product_sku]"  class="form-control text_size" placeholder="Product Sku" value="<?= set_value('product_sku', !empty($details->product_sku) ? $details->product_sku : '') ?>">

                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_hsn<?php echo $k; ?>" name="products[<?= $k; ?>][product_hsn]"  class="form-control text_size  tax_rate_load_hsn product_hsn<?php echo $k; ?>" placeholder="Product Hsn" value="<?= set_value('product_hsn', !empty($details->product_hsn_code) ? $details->product_hsn_code : '') ?>">
                                                                    </td>


                                                                    <?php if ($k == 0) { ?>
                                                                        <td>
                                                                            <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                        </td>
                                                                    <?php } else { ?>
                                                                        <td>
                                                                            <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv23('<?php echo $details->id; ?>');" title="Remove Field"><i class="mdi mdi-minus-circle-outline"></i></a>
                                                                        </td>
                                                                    <?php } ?>
                                                                </tr>
                                                            <?php
                                                                $k++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr id="customerfield<?= $k; ?>">
                                                                <td>
                                                                    <input type="text" id="product_name<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control text_size" placeholder="Product Name" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_qty<?php echo $k; ?>" name="products[<?= $k; ?>][product_qty]" required="" class="form-control text_size" placeholder="Product Qty" value="<?= set_value('product_qty', !empty($details->product_qty) ? $details->product_qty : '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_price<?php echo $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control text_size tax_rate_load product_tax_per<?php echo $k; ?>" placeholder="Product Price" value="<?= set_value('product_price', !empty($details->product_price) ? $details->product_price : '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_tax_per<?php echo $k; ?>" name="products[<?= $k; ?>][product_tax_per]"  class="form-control text_size" placeholder="Product Tax Per" value="<?= set_value('product_tax_per', !empty($details->product_tax_per) ? $details->product_tax_per : '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_sku<?php echo $k; ?>" name="products[<?= $k; ?>][product_sku]"  class="form-control text_size" placeholder="Product Sku" value="<?= set_value('product_sku', !empty($details->product_sku) ? $details->product_sku : '') ?>">

                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_hsn<?php echo $k; ?>" name="products[<?= $k; ?>][product_hsn]"  class="form-control text_size tax_rate_load_hsn product_hsn<?php echo $k; ?>" placeholder="Product Hsn" value="<?= set_value('product_hsn', !empty($details->product_hsn) ? $details->product_hsn : '') ?>">
                                                                </td>



                                                                <td>
                                                                    <a class="btn btn-primary btn-sm <?php echo $k; ?>" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                            $k++;
                                                        }
                                                        
                                                        ?>
                                                        
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table invoice-detail-table create-invoice com-create-sales-table product_ebill_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">Invoice Number</th>
                                                            <th class="bg-info text-white">Invoice Date</th>

                                                            <th class="bg-info text-white">EBN Number <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/- and it should be 12 digits only."><i class="mdi mdi-information"></i></span></th>
                                                            <th class="bg-info text-white">EBN Expiry</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper_ebill" class="ebill_table_tbody">
                                                        <?php
                                                        $k = 0;
                                                        if (!empty($invoice)) {
                                                            foreach ($invoice as $details) {
                                                                $customerebillcls = ($k > 0) ? 'customerebillcls' : '';
                                                                $details = (object) $details;
                                                        ?>
                                                                <tr class="" id="customerebill<?= $k; ?>">
                                                                    <td>
                                                                        <input type="hidden" name="invoice[<?= $k; ?>][invo_id]" value="<?= set_value('invo_id', !empty($details->id) ? $details->id : '') ?>">

                                                                        <input type="text" id="invoice_number<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_number]"  class="form-control text_size" placeholder="Invoice Number" value="<?= set_value('invoice_number', !empty($details->invoice_number) ? $details->invoice_number : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="date" id="invoice_date<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_date]"  class="form-control text_size" placeholder="Invoice Date" value="<?= set_value('invoice_date', !empty($details->invoice_date) ? $details->invoice_date : '') ?>">
                                                                    </td>

                                                                    <td>
                                                                        <input type="text" id="ebill_number<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_number]"  onchange="get_ebill_data(this.value,'ebill_expiry_date0')" class="form-control text_size ebn_expiry_date" placeholder="EBN Number" value="<?= set_value('ebill_number', !empty($details->ebill_number) ? $details->ebill_number : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="date" id="ebill_expiry_date<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date" value="<?= set_value('ebill_expiry_date', !empty($details->ebill_expiry_date) ? $details->ebill_expiry_date : '') ?>"  readonly>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                                $k++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr id="customerebill<?= $k; ?>">
                                                                <td>
                                                                    <input type="text" id="invoice_number<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_number]"  class="form-control text_size" placeholder="Invoice Number" value="<?= set_value("invoice[{$k}][invoice_number]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="date" id="invoice_date<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_date]"  class="form-control text_size" placeholder="Invoice Date" value="<?= set_value("invoice[{$k}][invoice_date]", ''); ?>">
                                                                </td>

                                                                <td>
                                                                    <input type="text" id="ebill_number<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_number]"  onchange="get_ebill_data(this.value,'ebill_expiry_date0')" class="form-control text_size ebn_expiry_date" placeholder="EBN Number" value="<?= set_value("invoice[{$k}][ebill_number]", ''); ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="date" id="ebill_expiry_date<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date" value="<?= set_value("invoice[{$k}][ebill_expiry_date]", '') ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                            $k++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table invoice-detail-table create-invoice com-create-sales-table product_ebill_table">
                                                <tbody>
                                                    <tr style="display: contents;">
                                                        <th style="margin-top: 7px;">Weight*</th>
                                                        <td style="padding-right: 20px;">
                                                            <div class="input-group">
                                                                <input type="text" autocomplete="nope" name="weight" class="is_compulsory form-control" placeholder="in grams" value="<?= set_value('weight', !empty($order->package_weight) ? $order->package_weight : '') ?>">
                                                            </div>
                                                            <small style="position: absolute;">eg: 500gm, 300gm</small>
                                                        </td>
                                                        <th style="margin-top: 7px;">Dimensions*</th>
                                                        <td>
                                                            <div class="input-group">
                                                                <input type="text" autocomplete="nope" name="length" class="is_compulsory form-control" placeholder="CM" value="<?= set_value('length', !empty($order->package_length) ? $order->package_length : '') ?>">
                                                                <br> <input type="text" autocomplete="nope" name="height" class="is_compulsory form-control" placeholder="CM" value="<?= set_value('height', !empty($order->package_height) ? $order->package_height : '') ?>">
                                                                <br> <input type="text" autocomplete="nope" name="breadth" class="is_compulsory form-control" placeholder="CM" value="<?= set_value('breadth', !empty($order->package_breadth) ? $order->package_breadth : '') ?>">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="table-responsive">
                                                <table class="table create-invoice com-create-sales-table product_ebill_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">Shipping Charges</th>
                                                            <?php if ($order->tax_amount > 0) { ?>
                                                            <th class="bg-info text-white">Tax Amount</th>
                                                            <?php } ?>
                                                            <th class="bg-info text-white">COD Charges</th>
                                                            <th class="bg-info text-white">Discount</th>
                                                            <th class="bg-info text-white">Total Amount</th>
                                                            <th class="bg-info text-white">Collectable Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper_ebill" class="ebill_table_tbody">
                                                        
                                                                <tr class="">
                                                                    <td>
                                                                      
                                                                        <input type="number"  name="shipping_charges" class="form-control text_size qty1" placeholder="Shipping Charges" value="<?= set_value('shipping_charges', !empty($order->shipping_charges) ? $order->shipping_charges : '0.00') ?>">
                                                                    </td>
                                                                    <?php if ($order->tax_amount > 0) { ?>
                                                                    <td>
                                                                      
                                                                        <input type="number" readonly name="tax_amount" class="form-control text_size qty1" placeholder="Tax Amount" value="<?= set_value('tax_amount', !empty($order->tax_amount) ? $order->tax_amount : '0.00') ?>">
                                                                    </td>
                                                                    <?php } ?>
                                                                    <td>
                                                                    <input type="number"  name="cod_charges"  class="form-control text_size qty1" placeholder="COD Charges" value="<?= set_value('cod_charges', !empty($order->cod_charges) ? $order->cod_charges : '0.00') ?>">
                                                                  </td>

                                                                    <td>
                                                                    <input type="number"  name="discount" class="form-control text_size qty3" placeholder="Discount Applied" value="<?= set_value('discount', !empty($order->discount) ? $order->discount : '0.00') ?>">
                                                                   </td>
                                                                    <td>
                                                                    <input type="text"  readonly  class="form-control text_size total_order_amount" placeholder="Total Amount" value="<?= set_value('order_amount', !empty($order->order_amount) ? $order->order_amount : '0.00') ?>">
                                                                  </td>
                                                                  <td>
                                                                    <input type="text"    name="collectable_amount"  class="form-control text_size collectable_amount" placeholder="Total Amount" value="<?= set_value('collectable_amount', !empty($order->collectable_amount) ? $order->collectable_amount : '0.00') ?>" <?php if($order->order_payment_type=='prepaid'){ echo "readonly";}else{} ?>>
                                                                  </td>
                                                                </tr>
                                                           
                                                    </tbody>
                                                </table>
                                            </div>
                                        <div class="form-group text-right">
                                        <input type="hidden" name="sellers_id" id="sellers_id" required="" class="form-control" value="<?= $order->user_id;?>">
                                            <button type="submit" class="btn btn-success update_cargo_order" id="couriernext" >Submit</button>
                                            <a class="btn btn-dark" href="orders/all" id="previoussection">Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="assets/vendor/select2/js/select2.full.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#no_of_invoices, #no_of_boxes').on('keypress', function(event) {
            // check against minimum length and backspace
            if (event.keyCode != 8) {
                var regex = new RegExp("^[0-9]*$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
            }
        });

        $("#no_of_invoices").on("change", function() {
            var m = $(this).val();
            if (m < 1 || isNaN(m)) {
                $(this).val('');
                $(this).focus();
                alert('Invalid number of invoices value.');
                return false;
            }

            var j = 1;
            var no_of_invoices = "<?= !empty($order->no_of_invoices) ? $order->no_of_invoices : ''; ?>";

            if (m < no_of_invoices) {
                $(this).val('');
                $(this).focus();
                alert('Unable to decrease value of number of invoices.');
                return false;
            }

            if (no_of_invoices && no_of_invoices > 1) {
                j = no_of_invoices;
            }

            $(".customerebillcls").remove();

            var wrapper = $('#field_wrapper_ebill');
            for (var x = j; x <= m - 1; x++) {
                var fieldHTML = '<tr class="customerebillcls" id="customerebill' + x + '">\
                <td>\
                    <input type="text" id="invoice_number' + x + '" name="invoice[' + x + '][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number">\
                </td>\
                <td>\
                    <input type="date" id="invoice_date' + x + '" name="invoice[' + x + '][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date">\
                </td>\
                <td>\
                    <input type="text" id="invoice_value' + x + '" name="invoice[' + x + '][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value">\
                </td>\
                <td>\
                    <input type="text" id="ebill_number' + x + '" name="invoice[' + x + '][ebill_number]" class="form-control text_size ebn_expiry_date" placeholder="EBN Number">\
                </td>\
                <td>\
                    <input type="date" id="ebill_expiry_date' + x + '" name="invoice[' + x + '][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date">\
                </td>\
            </tr>';

                $(wrapper).append(fieldHTML);
            }
        });

        var addButton = $('#addmorefields');
        var wrapper = $('#field_wrapper');
        var x = <?= count($product); ?>;
      
        $(addButton).click(function() {
            var fieldHTML = '<tr id="customerfield' + x + '" class="item custom_field_product">\
<td>\<input type="text" id="product_name' + x + '" name="products[' + x + '][product_name]" required="" class="form-control text_size" placeholder="Product Name">\
</td>\
<td>\
<input type="text" id="product_qty' + x + '" name="products[' + x + '][product_qty]" required="" class="form-control text_size qty4" placeholder="Product Qty">\
</td>\
<td>\
<input type="text" id="product_price' + x + '" name="products[' + x + '][product_price]" required="" class="form-control text_size qty5" placeholder="Product Price">\
</td>\
<td>\
<input type="text" id="product_tax_per_d' + x + '" name="products[' + x + '][product_tax_per]" class="form-control text_size tax_rate_load_e  product_tax_per_d' + x + '" placeholder="Product Tax">\
</td>\
<td>\
<input type="text" id="product_sku' + x + '" name="products[' + x + '][product_sku]"  class="form-control text_size" placeholder="Product Sku">\
</td>\
<td>\
<input type="text" id="product_hsn' + x + '" name="products[' + x + '][product_hsn]"  class="form-control text_size tax_rate_load_hsn_e  product_hsn' + x + '" placeholder="Product Hsn">\
</td>\<td>\
<a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
</tr>';
            x++;
            $(wrapper).append(fieldHTML);
        });
    });

    function removediv(id) {
          var product_qty = $("#product_qty" + id).val();
            var product_price = $("#product_price" + id).val();
            var total = product_qty * product_price;

            var total_order_amount = $('.total_order_amount').val();

            var total_amount = total_order_amount - total;

            $('.total_order_amount').val(total_amount);
        var element = document.getElementById("customerfield" + id);
        element.parentNode.removeChild(element);
    }

    $('.getConsignerlist').select2({
        minimumInputLength: 3,
        placeholder: 'Search Here',
        ajax: {
            url: 'franchisee/orders/get_consigner',
            dataType: 'json',
            delay: 250,
            data: function(data) {
                return {
                    searchTerm: data.term // search term
                };
            },
            processResults: function(response) {
                return {
                    results: response
                };
            },
            cache: true
        },
    });

    function show_consigner_info(id) {
        $('#seller_name').val('');
        $('#seller_company_name').val('');
        $('#seller_address').val('');
        $('#seller_phone').val('');
        $('#seller_email').val('');
        $('#seller_city').val('');
        $('#seller_state').val('');
        $('#seller_pincode').val('');
        $('#seller_gst_number').val('');

        if (id) {
            $.ajax({
                type: 'POST',
                url: "franchisee/orders/get_consigner_by_id",
                data: {
                    'id': id
                },
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        $('#seller_name').val(data.seller_name);
                        $('#seller_company_name').val(data.seller_company_name);
                        $('#seller_address').val(data.seller_address);
                        $('#seller_phone').val(data.seller_phone);
                        $('#seller_email').val(data.seller_email);
                        $('#seller_city').val(data.seller_city);
                        $('#seller_state').val(data.seller_state);
                        $('#seller_pincode').val(data.seller_pincode);
                        $('#seller_gst_number').val(data.seller_gst_number);
                    }
                },
            });
        }
    }

    function get_pincode_data(pincode, city_id, state_id) {
        $('#' + state_id).val('');
        $('#' + city_id).val('');
        if (pincode != "") {
            state_id = '#' + state_id;
            city_id = '#' + city_id;
            $.ajax({
                type: 'POST',
                url: "orders/getcitystate", //file which read zip code excel file
                data: {
                    'pincode': pincode
                },
                success: function(data) {
                    if (data == '') {
                        // $('#getcity').val('');
                        // $('#getstate').val('');
                        // document.getElementById('errormsg').innerHTML = "Pincode not available";
                        // $('#pincode').focus();
                        // return false;
                    } else {
                        getData = JSON.parse(data);
                        $(city_id).val(getData.district);
                        $(state_id).val(getData.state.toLowerCase());
                    }
                },
            });
        }
    }
    function get_ebill_data(ebn_number, ebill_expiry_date0) {
        $('#' + ebill_expiry_date0).val('');
        $('#' + b2c_name).attr('readonly', true);
        if (ebn_number != "") {
            ebill_expiry_date0 = '#' + ebill_expiry_date0;
            $.ajax({
                type: 'POST',
                url: "form/get_ebill_number", // get ebn number pi
                data: {
                    'ebn_number': ebn_number
                },
                success: function(data) {
                    if (data == '') {
                        $('#' + b2c_name).attr('readonly', false);
                    } else {
                        getData = JSON.parse(data);
                         $(ebill_expiry_date0).val(getData.ebill_expiry_date);
                    }
                },
            });
        }
    }
    $('.serchable-input').on('change', function() {
        $('#seller_phone').val('').prop('readonly', false);
        $('#seller_name').val('');
        if ($(this).val() == '') {
            return false;
        }

        if ($(this).val() != 'new') {
            $('#seller_name').prop('type', 'hidden');
            var data = <?= json_encode($cus_data); ?>;

            $('#seller_phone').val(data[$(".serchable-input option:selected").val()].phone).prop('readonly', true);
            $('#seller_name').val(data[$(".serchable-input option:selected").val()].fname);
            var getData = data[$(".serchable-input option:selected").val()];
            if ($('select[name="is_warehouse"]').val() == '2') {

                $('#seller_city').val(getData.city);
                $('#seller_state').val(getData.state.toLowerCase());
                $('#seller_pincode').val(getData.zip);
                $('#seller_address').val(getData.address_1);
                $('#seller_id').val(getData.warehouse_id);
                $('#seller_gst_number').val(getData.gst_number);
                $('#seller_name, #seller_id').attr('readonly', true);
                $('.dropoffDetails').hide();

            }
            else if ($('select[name="is_warehouse"]').val() == '3') {
            $('.dropoffDetails').show();
            $('#seller_city').val(getData.city);
                $('#seller_state').val(getData.state.toLowerCase());
                $('#seller_pincode').val(getData.zip);
                $('#seller_address').val(getData.address_1);
                $('#seller_gst_number').val(getData.gst_number);
                $('#seller_name, #seller_id').attr('readonly', true);

         

        } 
            else {
                //$('seller_id, #seller_name, #seller_city, #seller_state, #seller_pincode, #seller_address, #seller_id').val('');
                $('#seller_city').val(getData.city);
                $('#seller_state').val(getData.state.toLowerCase());
               // $('#seller_pincode').val(getData.pincode);
               $('#seller_pincode').val(getData.zip);
                $('#seller_address').val(getData.address_1);
                $('#seller_gst_number').val(getData.gst_number);
                $('#seller_id').val("<?= $cargo_sellers->id ?? ''; ?>");

                $('#seller_name, #seller_id').attr('readonly', false);
                $('#seller_city, #seller_state, #seller_pincode, #seller_address').attr('required', true);

                //return false;
            }
        } else {
            if ($('select[name="is_warehouse"]').val() == '1') {
                $('#seller_city').val("<?= $cargo_sellers->city ?? ''; ?>");
                $('#seller_state').val("<?= strtolower($cargo_sellers->state) ?? ''; ?>");
                $('#seller_pincode').val("<?= $cargo_sellers->pincode ?? ''; ?>");
                $('#seller_address').val(<?= json_encode($cargo_sellers->address) ?? ''; ?>);
                $('#seller_id').val("<?= $cargo_sellers->id ?? ''; ?>");

                $('#seller_name, #seller_id').attr('readonly', false);
                $('#seller_city, #seller_state, #seller_pincode, #seller_address').attr('required', true);
                $('#seller_name').prop('type', 'text');
            } else {
                $('#seller_name').prop('type', 'text');
                $('#seller_name, #seller_id').attr('readonly', false).val('');
                $('#seller_city, #seller_state, #seller_pincode, #seller_address,#seller_phone').attr('required', true);
            }
        }
    });


function  removediv23(id){
    
        if (id != "") {
            
            $.ajax({
                type: 'POST',
                url: "form/delete_product", //file which read zip code excel file
                data: {
                    'id': id
                },
                success: function(data) {
                   
                    if (data.success =='Success') {
                        location.reload();
                    } else {
                       
                    }
                },
            });
        }
}

$(document).on("keyup", ".qty1,.qty3,.item,.qty4,.qty5", function() {
            var sum = 0;
        $(".qty1").each(function(){
                sum += +$(this).val();
            });

            total=0;
        $('.item').each(function() {
             //var qty = $(this).find('.qty4').val();
           var qty =1;
            var price = $(this).find('.qty5').val();
            total += qty * price;
            
        });

            sum2=(sum+total)-$(".qty3").val();
            $(".total_order_amount").val(sum2.toFixed(2));
        });

        $('#couriernext').on('click',function(){
           var total_order=$(".total_order_amount").val();
           var invoice_number0=$("#invoice_number0").val();
          
           var invoice_date0=$("#invoice_date0").val();
           var ebill_number0=$("#ebill_number0").val();
           var ebill_expiry_date0=$("#ebill_expiry_date0").val();
           var consignee_gst_number=$("#consignee_gst_number").val();
           var seller_gst_number=$("#seller_gst_number").val();
           var emptyFields = Array();
           $(".tax_rate_load").each(function(i){  
           if(!this.value)
            {
             emptyFields.push(this.getAttribute("class"));
               }            
             });


             var emptyFieldsh = Array();
           $(".tax_rate_load_hsn").each(function(i){  
           if(!this.value)
            {
                emptyFieldsh.push(this.getAttribute("class"));
               }            
             });

         var emptyFields_w = Array();
           $(".tax_rate_load_e").each(function(i){  
            if(!this.value)
          {
           emptyFields_w.push(this.getAttribute("class"));
           }            
          });

          var emptyFields_wh = Array();
           $(".tax_rate_load_hsn_e").each(function(i){  
            if(!this.value)
          {
            emptyFields_wh.push(this.getAttribute("class"));
           }            
          });
        //  alert($('#'+emptyFields_w).val());
        if(total_order>49999 && ( seller_gst_number==''||  seller_gst_number==undefined) ){
              alert('Consignor Gst Number Required');
              return false;
           }
           else if(total_order>49999 && (consignee_gst_number==''|| consignee_gst_number==undefined) ){
              alert('Consignee Gst Number Required');
              return false;
           }
          else if(total_order>49999 && (invoice_number0==''|| invoice_number0==undefined) ){
              alert('Invoice Number Required');
              return false;
           }
           else if(total_order>49999 && (invoice_date0==''|| invoice_date0==undefined) ){
              alert('Invoice Date Required');
              return false;
           }
           else if(total_order>49999 && (ebill_number0==''|| ebill_number0==undefined) ){
              alert('EBN Number Required');
              return false;
           }
           else if(total_order>49999 && (ebill_expiry_date0==''|| ebill_expiry_date0==undefined) ){
              alert('EBN Expiry Required');
              return false;
           }
         else if(total_order>49999 && emptyFields!='' && ($('.'+emptyFields).val() == '' || $('.'+emptyFields).val()==undefined)){
        alert('Tax Rate Required');
              return false;
           }
           else if(total_order>49999 && emptyFieldsh!='' && ($('.'+emptyFieldsh).val() == '' || $('.'+emptyFieldsh).val()==undefined)){
        alert('HSN Code Required');
              return false;
           }
           else if(total_order>49999 && emptyFields_w!='' && ($('.'+emptyFields_w).val()==' ' || $('.'+emptyFields_w).val()==undefined)){
        alert('Tax Rate Required');
              return false;
           }
           else if(total_order>49999 && emptyFields_wh!='' && ($('.'+emptyFields_wh).val()==' ' || $('.'+emptyFields_wh).val()==undefined)){
        alert('HSN Code Required');
              return false;
           }

          
        })
      function get_order_type(id){
       if(id=='prepaid'){
        $('.collectable_amount').val('0.00');
         $('.collectable_amount').prop('readonly', true);
    }
      else{
             
                $('.collectable_amount').val(<?= $order->collectable_amount; ?>); 
                $('.collectable_amount').prop('readonly', false);
            }

        }

        $('select[name="is_warehouse"]').on('change', function() {
        if($('select[name="is_warehouse"]').val() == '2')
         {
            $('#seller_id').attr('readonly', false).val('');

         }  
        if ($('select[name="is_warehouse"]').val() == '3') {
            $('.dropoffDetails').show();
         } else{
            $('.dropoffDetails').hide();
        }
    });
    function hub_centerDetails(center_id) {
      
      var center_id = center_id
      $.ajax({
          type: 'POST',
          url: "form/getHubDetails", //file which read zip code excel file
          data: {
              'center_id': center_id
          },
          dataType: 'json',
          success: function(response) {
              $('.hub_addresss').attr('data-original-title', "").tooltip('hide');
              $.each(response, function(index, data){

           $(".hub_addresss").hover(function(){
          $(this).attr('data-original-title', '' + data["hubaddress"] + '').tooltip('show');
            }, function(){
          $(this).attr('data-original-title', "Foo").tooltip('hide');
          });

           });
          },
      });
  }


 <?php if(!empty($hubdetails) && $order->order_pickup_location== 'drop-off'){
    ?>
    $('.dropoffDetails').show();

 <?php  }
 else{
    ?>
    $('.dropoffDetails').hide();
    <?php
 }
 ?>
  
</script>
