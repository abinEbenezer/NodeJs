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
                        <form id="commentForm" method="post" action="<?= current_url(); ?>" class="form-horizontal" enctype="multipart/form-data">
                            <input type="hidden" required="" name="order_id" value="<?= set_value('order_id', !empty($order->order_id) ? $order->order_id . (($clone) ? '-Copy' : '') : time()); ?>" />
                            <input type="hidden" required="" name="payment_method" value="<?= set_value('payment_method', !empty($order->order_payment_type) ? $order->order_payment_type : 'prepaid'); ?>" />
                            <div id="rootwizard">
                                <!--<ul class="nav nav-pills nav-justified">
                                    <li class="nav-item"><a class="nav-link active show" href="#tab1" id="tab1id" data-toggle="tab">1</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab2" id="activeid2" data-toggle="tab">2</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab3" id="activeid" data-toggle="tab">3</a></li>
                                </ul>-->
                                <div class="tab-content">
                                    <div class="" id="cargo_form_div">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Consigner Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-sm-12">
                                                                <label>Search By Name or Company Name</label>
                                                                <select name="filter[seller_id]" class="form-control getConsignerlist" onchange='show_consigner_info(this.value)'>
                                                                    <option value="">Search Here</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Consigner Name</label>
                                                                <input type="text" name="seller_name" id="seller_name" required="" class="form-control" placeholder="Enter Consigner Name" value="<?= set_value('seller_name', !empty($cargo_sellers->seller_name) ? $cargo_sellers->seller_name : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Company Name</label>
                                                                <input type="text" name="seller_company_name" id="seller_company_name" required="" class="form-control" placeholder="Enter Consigner Company" value="<?= set_value('seller_company_name', !empty($cargo_sellers->seller_company_name) ? $cargo_sellers->seller_company_name : '') ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Consigner Address</label>
                                                            <textarea name="seller_address" id="seller_address" required="" class="form-control" placeholder="Enter Consigner Address"><?= set_value('seller_address', !empty($cargo_sellers->seller_address) ? $cargo_sellers->seller_address : '') ?></textarea>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" name="seller_phone" id="seller_phone" required="" class="form-control" placeholder="Enter Consigner Phone" value="<?= set_value('seller_phone', !empty($cargo_sellers->seller_phone) ? $cargo_sellers->seller_phone : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Email (Optional)</label>
                                                                <input type="text" name="seller_email" id="seller_email" class="form-control" placeholder="Enter Consigner Email" value="<?= set_value('seller_email', !empty($cargo_sellers->seller_email) ? $cargo_sellers->seller_email : '') ?>">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" name="seller_city" id="seller_city" required="" class="form-control" placeholder="Enter Consigner City" value="<?= set_value('seller_city', !empty($cargo_sellers->seller_city) ? $cargo_sellers->seller_city : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <input type="text" name="seller_state" id="seller_state" required="" class="form-control" placeholder="Enter Consigner State" value="<?= set_value('seller_state', !empty($cargo_sellers->seller_state) ? $cargo_sellers->seller_state : '') ?>">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Pincode</label>
                                                                <input type="text" name="seller_pincode" id="seller_pincode" required="" class="form-control" placeholder="Enter Consigner Pincode" value="<?= set_value('seller_pincode', !empty($cargo_sellers->seller_pincode) ? $cargo_sellers->seller_pincode : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>GST Number (Optional)</label>
                                                                <input type="text" name="seller_gst_number" id="seller_gst_number" class="form-control" placeholder="Enter GST Number" value="<?= set_value('seller_gst_number', !empty($cargo_sellers->seller_gst_number) ? $cargo_sellers->seller_gst_number : '') ?>">
                                                            </div>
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
                                                                <input type="text" name="consignee_name" required="" class="form-control" placeholder="Enter Consignee Name" value="<?= set_value('consignee_name', !empty($order->shipping_fname) ? $order->shipping_fname : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Company Name</label>
                                                                <input type="text" name="consignee_company_name" required="" class="form-control" placeholder="Enter Consignee Company" value="<?= set_value('consignee_company_name', !empty($order->shipping_company_name) ? $order->shipping_company_name : '') ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Consignee Address</label>
                                                            <textarea name="consignee_address" required="" class="form-control" placeholder="Enter Consignee Address"><?= set_value('consignee_address', !empty($order->shipping_address) ? $order->shipping_address : '') ?></textarea>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" name="consignee_phone" required="" class="form-control" placeholder="Enter Consignee Phone" value="<?= set_value('consignee_phone', !empty($order->shipping_phone) ? $order->shipping_phone : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Email (Optional)</label>
                                                                <input type="text" name="consignee_email" class="form-control" placeholder="Enter Consignee Email" value="<?= set_value('consignee_email', !empty($order->shipping_email) ? $order->shipping_email : '') ?>">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" name="consignee_city" required="" class="form-control" placeholder="Enter Consignee City" value="<?= set_value('consignee_city', !empty($order->shipping_city) ? $order->shipping_city : '') ?>">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <input type="text" name="consignee_state" required="" class="form-control" placeholder="Enter Consignee State" value="<?= set_value('consignee_state', !empty($order->shipping_state) ? $order->shipping_state : '') ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Pincode</label>
                                                            <input type="text" name="consignee_pincode" required="" class="form-control" placeholder="Enter Consignee Pincode" value="<?= set_value('consignee_pincode', !empty($order->shipping_zip) ? $order->shipping_zip : '') ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>GST Number (Optional)</label>
                                                            <input type="text" name="consignee_gst_number" class="form-control" placeholder="Enter GST Number" value="<?= set_value('consignee_gst_number', !empty($order->shipping_gst_number) ? $order->shipping_gst_number : '') ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">Box Name</th>
                                                            <th class="bg-info text-white">HSN Code</th>
                                                            <th class="bg-info text-white">LBH Unit</th>
                                                            <th class="bg-info text-white">LBH</th>
                                                            <th class="bg-info text-white">Weight Unit</th>
                                                            <th class="bg-info text-white">Weight</th>
                                                            <th class="bg-info text-white">Invoice Value</th>
                                                            <th class="bg-info text-white">No of Boxes</th>
                                                            <th class="bg-info text-white">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper" class="product_table_tbody">
                                                        <?php
                                                        $k = 0;
                                                        if (!empty($product)) {
                                                            foreach ($product as $details) {
                                                                $details = (object) $details;
                                                                // echo "<pre>"; print_r($details); die;

                                                                if(empty($error)) {
                                                                    if(strtolower($details->product_lbh_unit) == 'inch') {
                                                                        $details->product_length = ceil($details->product_length/2.54);
                                                                        $details->product_breadth = ceil($details->product_breadth/2.54);
                                                                        $details->product_height = ceil($details->product_height/2.54);
                                                                    }

                                                                    if(strtolower($details->product_weight_unit) == 'kg') {
                                                                        $details->product_weight = ceil($details->product_weight/1000);
                                                                    }
                                                                }
                                                        ?>
                                                                <tr id="customerfield<?php echo $k; ?>">
                                                                    <td>
                                                                        <input type="text" id="product_name<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control text_size" placeholder="Box Name" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_hsn_code<?php echo $k; ?>" name="products[<?= $k; ?>][product_hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="<?= set_value('product_hsn_code', !empty($details->product_hsn_code) ? $details->product_hsn_code : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <select id="product_lbh_unit<?php echo $k; ?>" name="products[<?= $k; ?>][product_lbh_unit]" required="" class="form-control text_size" style="width: 90px;">
                                                                            <option value="">Select</option>
                                                                            <option value="cm" <?= set_select('products[{$k}][product_lbh_unit]', 'cm', (!empty($details->product_lbh_unit) && $details->product_lbh_unit == 'cm') ? TRUE : FALSE); ?>>cm</option>
                                                                            <option value="inch" <?= set_select('products[{$k}][product_lbh_unit]', 'inch', (!empty($details->product_lbh_unit) && $details->product_lbh_unit == 'inch') ? TRUE : FALSE); ?>>inch</option>
                                                                        </select>
                                                                    </td>
                                                                    <td style="width: 240px;">
                                                                        <div class="input-group">
                                                                            <input type="text" id="product_length<?php echo $k; ?>" name="products[<?= $k; ?>][product_length]" required="" class="form-control text_size" placeholder="L" value="<?= set_value('product_length', !empty($details->product_length) ? $details->product_length : '') ?>">
                                                                            <input type="text" id="product_breadth<?php echo $k; ?>" name="products[<?= $k; ?>][product_breadth]" required="" class="form-control text_size" placeholder="B" value="<?= set_value('product_breadth', !empty($details->product_breadth) ? $details->product_breadth : '') ?>">
                                                                            <input type="text" id="product_height<?php echo $k; ?>" name="products[<?= $k; ?>][product_height]" required="" class="form-control text_size" placeholder="H" value="<?= set_value('product_height', !empty($details->product_height) ? $details->product_height : '') ?>">
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <select id="product_weight_unit<?php echo $k; ?>" name="products[<?= $k; ?>][product_weight_unit]" required="" class="form-control text_size" style="width: 90px;">
                                                                            <option value="">Select</option>
                                                                            <option value="gram" <?= set_select('products[{$k}][product_weight_unit]', 'gram', (!empty($details->product_weight_unit) && $details->product_weight_unit == 'gram') ? TRUE : FALSE); ?>>gram</option>
                                                                            <option value="kg" <?= set_select('products[{$k}][product_weight_unit]', 'kg', (!empty($details->product_weight_unit) && $details->product_weight_unit == 'kg') ? TRUE : FALSE); ?>>kg</option>
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_weight<?php echo $k; ?>" name="products[<?= $k; ?>][product_weight]" required="" class="form-control text_size" placeholder="weight" value="<?= set_value('product_weight', !empty($details->product_weight) ? $details->product_weight : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="product_price<?php echo $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value('product_price', !empty($details->product_price) ? $details->product_price : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" id="product_qty<?php echo $k; ?>" name="products[<?= $k; ?>][product_qty]" required="" class="form-control text_size" placeholder="No of Boxes" value="<?= set_value('product_qty', !empty($details->product_qty) ? $details->product_qty : '1') ?>">
                                                                    </td>
                                                                    <?php if ($k == 0) { ?>
                                                                        <td>
                                                                            <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                        </td>
                                                                    <?php } else { ?>
                                                                        <td>
                                                                            <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv('<?php echo $k; ?>');" title="Remove Field"><i class="mdi mdi-minus-circle-outline"></i></a>
                                                                        </td>
                                                                    <?php } ?>
                                                                </tr>
                                                            <?php
                                                                $k++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr id="customerfield0">
                                                                <td>
                                                                    <input type="text" id="product_name0" name="products[<?= $k; ?>][product_name]" required="" class="form-control text_size" placeholder="Box Name" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_hsn_code0" name="products[<?= $k; ?>][product_hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_hsn_code]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <select id="product_lbh_unit0" name="products[<?= $k; ?>][product_lbh_unit]" required="" class="form-control text_size" style="width: 90px;">
                                                                        <option value="">Select</option>
                                                                        <option value="cm" <?= set_select('products[{$k}][product_lbh_unit]', 'cm', FALSE); ?>>cm</option>
                                                                        <option value="inch" <?= set_select('products[{$k}][product_lbh_unit]', 'inch', FALSE); ?>>inch</option>
                                                                    </select>
                                                                </td>
                                                                <td style="width: 240px;">
                                                                    <div class="input-group">
                                                                        <input type="text" id="product_length0" name="products[<?= $k; ?>][product_length]" required="" class="form-control text_size" placeholder="L" value="<?= set_value("products[{$k}][product_length]", '') ?>">
                                                                        <input type="text" id="product_breadth0" name="products[<?= $k; ?>][product_breadth]" required="" class="form-control text_size" placeholder="B" value="<?= set_value("products[{$k}][product_breadth]", '') ?>">
                                                                        <input type="text" id="product_height0" name="products[<?= $k; ?>][product_height]" required="" class="form-control text_size" placeholder="H" value="<?= set_value("products[{$k}][product_height]", '') ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <select id="product_weight_unit0" name="products[<?= $k; ?>][product_weight_unit]" required="" class="form-control text_size" style="width: 90px;">
                                                                        <option value="">Select</option>
                                                                        <option value="gram" <?= set_select('products[{$k}][product_weight_unit]', 'gram', FALSE); ?>>gram</option>
                                                                        <option value="kg" <?= set_select('products[{$k}][product_weight_unit]', 'kg', TRUE); ?>>kg</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_weight0" name="products[<?= $k; ?>][product_weight]" required="" class="form-control text_size" placeholder="Weight" value="<?= set_value("products[{$k}][product_weight]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="product_price0" name="products[<?= $k; ?>][product_price]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="number" id="product_qty0" name="products[<?= $k; ?>][product_qty]" required="" class="form-control text_size" placeholder="No of Boxes" value="<?= set_value("products[{$k}][product_qty]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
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
                                                            <th class="bg-info text-white">EBN Number</th>
                                                            <th class="bg-info text-white">EBN Expiry</th>
                                                            <th class="bg-info text-white">Invoice Number</th>
                                                            <th class="bg-info text-white">Invoice Date</th>
                                                            <th class="bg-info text-white">Invoice Amount</th>
                                                            <th class="bg-info text-white">Total Boxes</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper_ebill" class="ebill_table_tbody">
                                                        <tr id="customerebill">
                                                            <td>
                                                                <input type="text" name="ebill_number" class="form-control text_size" placeholder="EBN Number" value="<?= set_value('ebill_number', !empty($order->ebill_number) ? $order->ebill_number : ''); ?>">
                                                            </td>
                                                            <td>
                                                                <input type="date" id="ebill_expiry_date" name="ebill_expiry_date" class="form-control text_size" placeholder="EBN Expiry Date" value="<?= set_value('ebill_expiry_date', !empty($order->ebill_expiry_date) ? date('Y-m-d', strtotime($order->ebill_expiry_date)) : '') ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text" id="invoice_number" name="invoice[0][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number" value="<?= set_value('invoice[0][invoice_number]', !empty($cargo_invoices->invoice_number) ? $cargo_invoices->invoice_number : '') ?>">
                                                            </td>
                                                            <td>
                                                                <input type="date" id="invoice_date" name="invoice[0][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date" value="<?= set_value('invoice[0][invoice_date]', !empty($cargo_invoices->invoice_date) ? date('Y-m-d', strtotime($cargo_invoices->invoice_date)) : ''); ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text" id="invoice_value" name="invoice[0][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value('invoice[0][invoice_value]', !empty($cargo_invoices->invoice_value) ? $cargo_invoices->invoice_value : '0') ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text" id="total_qty" name="invoice[0][total_qty]" required="" class="form-control text_size" placeholder="Total Boxes" value="<?= set_value('invoice[0][total_qty]', !empty($cargo_invoices->total_qty) ? $cargo_invoices->total_qty : '0') ?>">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="form-group text-right">
                                            <button type="submit" class="btn btn-success" id="couriernext">Next</button>
                                            <a class="btn btn-dark" href="orders/cargo" id="previoussection">Back</a>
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
    var addButton = $('#addmorefields');
    var wrapper = $('#field_wrapper');
    var x = <?= $k; ?>;
    $(addButton).click(function() {
        var fieldHTML = '<tr id="customerfield' + x + '">\
<td>\
<input type="text" id="product_name' + x + '" name="products[' + x + '][product_name]" required="" class="form-control text_size" placeholder="Box Name">\
</td>\
<td>\
<input type="text" id="product_hsn_code' + x + '" name="products[' + x + '][product_hsn_code]" required="" class="form-control text_size" placeholder="HSN Code">\
</td>\
<td>\
<select id="product_lbh_unit' + x + '" name="products[' + x + '][product_lbh_unit]" required="" class="form-control text_size" style="width: 90px;">\
<option value="">Select</option>\
<option value="cm">cm</option>\
<option value="inch">inch</option>\
</select>\
</td>\
<td>\
<div class="input-group">\
<input type="text" id="product_length' + x + '" name="products[' + x + '][product_length]" required="" class="form-control text_size" placeholder="L">\
<input type="text" id="product_breadth' + x + '" name="products[' + x + '][product_breadth]" required="" class="form-control text_size" placeholder="B">\
<input type="text" id="product_height' + x + '" name="products[' + x + '][product_height]" required="" class="form-control text_size" placeholder="H">\
</div>\
</td>\
<td>\
<select id="product_weight_unit' + x + '" name="products[' + x + '][product_weight_unit]" required="" class="form-control text_size" style="width: 90px;">\
<option value="">Select</option>\
<option value="gram">gram</option>\
<option value="kg" selected="kg">kg</option>\
</select>\
</td>\
<td>\
<input type="text" id="product_weight' + x + '" name="products[' + x + '][product_weight]" required="" class="form-control text_size" placeholder="Weight">\
</td>\
<td>\
<input type="text" id="product_price' + x + '" name="products[' + x + '][product_price]" required="" class="form-control text_size" placeholder="Invoice Value">\
</td>\
<td>\
<input type="number" id="product_qty' + x + '" name="products[' + x + '][product_qty]" required="" class="form-control text_size" placeholder="No of Boxes">\
</td>\
<td>\
<a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
</tr>';
        x++;
        $(wrapper).append(fieldHTML);
    });
});

function removediv(id) {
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
        data: function (data) {
            return {
                searchTerm: data.term // search term
            };
        },
        processResults: function (response) {
            return {
                results:response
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

    if(id) {
        $.ajax({
            type: 'POST',
            url: "franchisee/orders/get_consigner_by_id",
            data: {'id': id},
            dataType: 'json',
            success: function(data) {
                if(data) {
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
</script>