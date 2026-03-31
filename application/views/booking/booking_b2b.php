<style>
    .summary-box {}

    .summary-box h5 {
        font-size: 16px;
        margin-bottom: 8px;
    }

    .summary-box ul {
        padding: 0;
    }

    .summary-box li {
        padding: 0;
        list-style: none;
        line-height: 24px;
        font-size: 12px;
        font-weight: 500;
    }

    .summary-box li span {
        color: #8B8A8A;
        margin-left: 8px;
    }

    tbody#field_wrapper {
        border-bottom: 1px solid #8b0001;
    }

    .table td,
    .table th {
        border-top: none !important;
    }

    .verticaltext {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }


    .expand {
        text-align: right;
        position: fixed;
        bottom: 0px;
        right: 36px;

        margin: auto;
        padding: 14px 10px;
    }

    .alert {
        margin: 14px 14px 9px 14px;
        -webkit-animation: cssAnimation 5s forwards;
        animation: cssAnimation 5s forwards;
    }

    @keyframes cssAnimation {
        0% {
            opacity: 1;
        }

        90% {
            opacity: 1;
        }

        100% {
            opacity: 0;
        }
    }

    @-webkit-keyframes cssAnimation {
        0% {
            opacity: 1;
        }

        90% {
            opacity: 1;
        }

        100% {
            opacity: 0;
        }
    }

    /*.tableclass {
        border-top: 1px solid;
    }*/
    /* .input-group>.custom-file,
    .input-group>.custom-select,
    .input-group>.form-control,
    .input-group>.form-control-plaintext {
        width: 100%;
    } */

    .input-group>.custom-select:not(:first-child),
    .input-group>.form-control:not(:first-child) {
        border-top-left-radius: .25rem;
        border-bottom-left-radius: .25rem;
    }

    .input-group>.custom-select:not(:last-child),
    .input-group>.form-control:not(:last-child) {
        border-top-right-radius: .25rem;
        border-bottom-right-radius: .25rem;
    }

    .form-inline.order-create .form-control {
        max-width: 79px;
    }

    .form-inline order-create2 .form-control {
        max-width: 170px;
    }

    .form-inline {
        flex-flow: inherit !important;
    }

    .cargo-line {
        border-bottom: 1px solid #dce4ec !important;
    }

    .custom-checkboxs {
        position: absolute;
        right: 8px;
        bottom: 6px;
        border: 1px solid #f3f3f3;
        padding: 4px 6px;
        border-radius: 5px;
    }
</style>
<?php $k = 0; ?>
<form id="regForm" action="/action_page.php" id="b2b">
    <div class="row tab first-tab-b2b mb-5">
        <div class="col-lg-6">
            <div class="card mb-2">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Order Information
                    </h5>
                </div>
                <div class="card-body">
                    <input type="hidden" name="id" value="0" id="newcreateid">
                    <div class="form-row">
                        <div class="form-group col-sm-6">
                            <label>Order ID</label>
                            <input type="text" autocomplete="nope" required="" class="form-control" id="order_id" name="order_id" placeholder="Order Id" minlength="5" maxlength="20">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>Order Type</label>
                            <select id="paymenttype" required="" name="payment_method" class="form-control">
                                <option value="">Select Order Type</option>
                                <option value="COD">Cash on Delivery</option>
                                <option value="prepaid">Prepaid</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-6" <?= $is_child_account > 0 ? 'style="display:none;"' : '' ?>>
                            <label>Pickup From</label>
                            <select required="" name="is_warehouse" required class="form-control" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                                <option value="1" <?= $default_child_warehouse == 1 ? 'selected' : ''; ?>>Franchise Location</option>
                                <option value="2" <?= $default_child_warehouse == 2 ? 'selected' : ''; ?>>Consignor Location</option>
                              <?php   if(!empty($hubdetails)){
                                ?>
                                <option value="3" <?= $default_child_warehouse == 3 ? 'selected' : ''; ?>>Drop-Off</option>
                           <?php } ?>
                            </select>
                        </div>

                       
                        <div class="form-group col-sm-6 dropoffdetatisls" <?= $is_child_account > 0 ? 'style="display:none;"' : '' ?>>
                            <label>Hub Details <span class="hub_addresss" data-toggle="tooltip"  title="" data-original-title=""> <i class="mdi mdi-information"></i> </span></label>
                            <select name="hub_center_id" id="hub_details" onchange="hub_centerDetails(this.value)" class="form-control hubdataa">

                                <option value="">Select Hub Details</option>
                                <?php
                               if(!empty($hubdetails)){
                                foreach ($hubdetails as $hub) {
                                ?>
                                    <option value="<?= $hub->hubid; ?>"><?= $hub->hubname.'- '.$hub->city .'- '. $hub->pincode."   ".$hub->cutofftime;  ?></option>
                                <?php }
                                } ?>

                            </select>
                        </div>

                        <div class="form-group col-sm-6 dropoffdetatisls">
                            <label>Contact Name</label>
                            <input type="text" autocomplete="nope" name="hub_contact_name" id="hub_contact_name" class="pickup form-control" placeholder="Enter Contact Name" value="<?= $is_child_account > 0 ? $cargo_sellers->phone ?? '' : ''; ?>" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                        </div>

                        <div class="form-group col-sm-6 dropoffdetatisls">
                            <label>Phone No</label>
                            <input type="text" autocomplete="nope" id="hub_phone_no" name="hub_phone_no" id="hub_phone_no" class="pickup form-control" placeholder="Enter Phone No" value="<?= $is_child_account > 0 ? $cargo_sellers->phone ?? '' : ''; ?>" minlength="10" maxlength="10" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card ">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Consignor Information
                    </h5>
                </div>
                <?php $is_disabled = !empty($cargo_sellers)  ? '' : ''; ?>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-sm-6">
                            <label>Consignor Name</label>

                            <select name="seller_name" class="form-control serchable-input" style="width: 100% !important;" required>
                                <option value="">Select Consignor</option>
                                <option value="new">New Consignor</option>
                                <?php
                                $cus_data = [];
                                foreach ($customer as $a) {
                                    $cus_data[$a->id] = $a;
                                ?>
                                    <option value="<?= $a->id; ?>"><?= $a->fname . '-' . $a->phone; ?></option>
                                <?php } ?>
                            </select>

                            <input type="hidden" name="seller_name" id="seller_name" placeholder="Consignor Name" required="" class="pickup form-control  mt-2" autocomplete="nope">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>Phone</label>
                            <input type="text" autocomplete="nope" name="seller_phone" id="seller_phone" required="" class="pickup form-control" placeholder="Enter Consignor Phone" value="<?= $is_child_account > 0 ? $cargo_sellers->phone ?? '' : ''; ?>" minlength="10" maxlength="10" <?= $is_child_account > 0 ? 'readonly' : ''; ?>>
                        </div>
                    </div>
                    <!-- <input type="checkbox" name="is_warehouse" id="checkvalue" value="1">
                    <label class="checkmark" for="checktc"><span>Pickup From Consigner Location</span></label> -->

                    <div class="see_consignerlocation_details">
                        <hr style="border-top: 2px solid;">
                        <div class="form-row">
                            <input type="hidden" name="seller_id" id="seller_id" value="<?= $cargo_sellers->id ?? '0'; ?>">
                            <div class="form-group col-sm-12">
                                <label>Pincode</label>
                                <input type="text" autocomplete="nope" name="seller_pincode" id="seller_pincode" required="" class="pickup form-control" onchange="get_pincode_data(this.value,'seller_city','seller_state')" placeholder="Enter Consignor Pincode" value="<?= $cargo_sellers->zip ?? '' ?>" <?= $is_disabled; ?> minlength="6" maxlength="6">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label>City</label>
                                <input type="text" autocomplete="nope" name="seller_city" id="seller_city" required="" class="pickup form-control" placeholder="Enter Consignor City" value="<?= $cargo_sellers->city ?? ''; ?>" <?= $is_disabled; ?>>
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
                        <div class="form-group">
                            <label>Consignor Address</label>
                            <input name="seller_address" type="text" autocomplete="nope" id="seller_address" required="" class="pickup form-control" placeholder="Enter Consignor Address" <?= $is_disabled; ?> value=<?= strip_tags($cargo_sellers->address_1) ?? '' ?>>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-sm-12">
                                <label>GST Number</label>
                                <input type="text" autocomplete="nope" name="seller_gst_number" id="seller_gst_number" class="form-control" placeholder="Enter GST Number" value="" minlength="15" maxlength="15">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Consignee Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-sm-6">
                            <label>Consignee Name</label>
                            <input type="text" autocomplete="nope" name="consignee_name" id="consignee_name" required="" class="destination form-control" placeholder="Enter Consignee Name" value="<?= set_value('consignee_name', !empty($order->shipping_fname) ? $order->shipping_fname : '') ?>">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>Phone</label>
                            <input type="text" autocomplete="nope" name="consignee_phone" id="consignee_phone" required="" class="destination form-control" placeholder="Enter Consignee Phone" value="<?= set_value('consignee_phone', !empty($order->shipping_phone) ? $order->shipping_phone : '') ?>" minlength="10" maxlength="10">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-12">
                            <label>Pincode</label>
                            <input type="text" autocomplete="nope" name="consignee_pincode" id="consignee_pincode" required="" onchange="get_pincode_data(this.value,'consignee_city','consignee_state')" class="destination form-control" placeholder="Enter Consignee Pincode" value="<?= set_value('consignee_pincode', !empty($order->shipping_zip) ? $order->shipping_zip : '') ?>" minlength="6" maxlength="6">
                        </div>
                    </div>
                    <div class="form-row">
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
                        <input type="text" autocomplete="nope" name="consignee_address" required="" id="consignee_address" class="destination form-control" placeholder="Enter Consignee Address" value="<?= set_value('consignee_address', !empty($order->shipping_address) ? $order->shipping_address : '') ?>">
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>GST Number</label>
                            <input type="text" autocomplete="nope" name="consignee_gst_number" class="form-control" placeholder="Enter GST Number" value="" minlength="15" maxlength="15">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row tab " style="margin-top: 25px;">
        <div class="col-lg-4">
            <div class="position-relative">
                <label class=newbtn>
                    <div class="card mb-5">
                        <input class="selct-b2b" name="business_type" id="optionsRadios1" value="B2C_section" type="radio">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 my-auto">
                                    <div class="check-icon">
                                        <i class="mdi mdi-check-all"></i>
                                    </div>
                                    <div class="media">
                                        <div class="avatar mr-3">
                                            <div class="avatar-title rounded-circle bg-danger">
                                                <i class="mdi mdi-package-variant-closed"></i>
                                            </div>
                                        </div>


                                        <div class="media-body p-t-5">
                                            <h5 class="m-b-0">B2C</h5>
                                            <p class="m-0">
                                                <span>For Small Shipments</span>
                                            </p>
                                        </div>

                                    </div>
                                    <span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </label>
                <?php if ($user->is_user_heavy == 1) { ?>
                    <div class="custom-checkboxs b2b_order_ship">
                        <label for="customCheck1" class="mb-0">MPS</label>

                        <input class="selct-b2b-haevy" name="business_type" id="optionsRadios2" value="B2CH" type="checkbox">
                    </div>
                <?php } ?>
            </div>
        </div>
        <!-- <div class="col-lg-4">
            <label class=newbtn>
                <div class="card">
                    <input class="selct-b2b"  name="business_type" id="optionsRadios2" value="B2CH" type="radio">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 my-auto">
                                <div class="check-icon">
                                    <i class="mdi mdi-check-all"></i>
                                </div>
                                <div class="media">
                                    <div class="avatar mr-3">
                                        <div
                                            class="avatar-title rounded-circle bg-danger">
                                            <i class="mdi mdi-truck"></i></div>
                                    </div>
                                    <div class="media-body p-t-5">
                                        <h5 class="m-b-0">B2C Heavy</h5>
                                        <p class="m-0">
                                            <span> For  Heavy Shipment from 5 Kg upto 20 Kg
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </label>
        </div> -->
        <div class="col-lg-4 b2b_order_ship">
            <label class=newbtn>
                <div class="card">
                    <input class="selct-b2b" name="business_type" id="optionsRadios3" value="B2B_section" type="radio">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 my-auto">
                                <div class="check-icon">
                                    <i class="mdi mdi-check-all"></i>
                                </div>
                                <div class="media">
                                    <div class="avatar mr-3">
                                        <div class="avatar-title rounded-circle bg-danger">
                                            <i class="mdi mdi-package-variant"></i>
                                        </div>
                                    </div>
                                    <div class="media-body p-t-5">
                                        <h5 class="m-b-0">B2B</h5>
                                        <p class="m-0">
                                            <span>
                                                For Bussiness Shipment Above 10 Kg
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </label>
        </div>
    </div>
    <div class="row tab" style="margin-top: 25px;">
        <div class="col-lg-12 B2C_section" style="display:none;">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="table-responsidisplayve">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                            <thead>
                                <tr>
                                    <th>Product Details</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="field_wrapperb2c" class="product_table_tbody">
                                <tr id="customerfield0">
                                    <td>
                                        <label>Product Description</label>
                                        <input type="text" autocomplete="nope" id="perproduct_ids0" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="Product Name" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                    </td>
                                    <td>
                                        <label>Quantity</label>
                                        <input type="text" autocomplete="nope" name="products[<?= $k; ?>][product_qty]" id="basic_unit0" class="form-control update_price qty" required="" value="<?= set_value("products[{$k}][product_qty]", '') ?>">
                                    </td>
                                    <td>
                                        <label>Total Amount</label>
                                        <input type="text" autocomplete="nope" id="productrate0" name="products[<?= $k; ?>][product_price]" required="" class="form-control update_price price total_amount" placeholder="Total Amount" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                    </td>
                                    <td>
                                        <label>Tax Rate (%) <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span></label>
                                        <input type="text" autocomplete="nope" id="producttaxrate0" name="products[<?= $k; ?>][product_tax_per]" class="form-control text_size" placeholder="TAX Rate %" value="<?= set_value("products[{$k}][product_tax_per]", '') ?>">
                                    </td>
                                    <td>
                                        <label>SKU</label>
                                        <input type="text" autocomplete="nope" id="productsku0" name="products[<?= $k; ?>][product_sku]" class="is_compulsory form-control" placeholder="SKU" value="<?= set_value("products[{$k}][product_sku]", '') ?>">
                                    </td>
                                    <td>
                                        <label>HSN Code</label>
                                        <input type="text" autocomplete="nope" id="producthsn0" name="products[<?= $k; ?>][product_hsn]" class="is_compulsory form-control" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_hsn]", '') ?>">
                                    </td>
                                    <td>
                                        <label>Action</label><br>
                                        <a class="btn btn-primary btn-sm" id="addmorefieldsb2c" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                            <thead>
                                <tr>
                                    <th>Invoice Details</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="field_wrapperb2c" class="product_table_tbody">
                                <tr id="customerebillb2c0">
                                    <td colspan="2">
                                        <label>Invoice Number</label>
                                        <input type="text" autocomplete="nope" id="invoice_number0" name="invoice[0][invoice_number]" class="is_compulsory form-control text_size" placeholder="Invoice Number" value="">
                                    </td>
                                    <td>
                                        <label>Invoice Date</label>
                                        <input type="date" id="invoice_date0" name="invoice[0][invoice_date]" class="is_compulsory form-control text_size" placeholder="Invoice Date" value="">
                                    </td>
                                    <td>
                                        <label>EBN Number <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/- and it should be 12 digits only."><i class="mdi mdi-information"></i></span></label>
                                        <input type="text" autocomplete="nope" id="ebill_number0" name="invoice[0][ebill_number]" class="is_compulsory form-control text_size" placeholder="EBN Number" value="">
                                    </td>
                                    <td>
                                        <label>EBN Expiry</label>
                                        <input type="date" id="ebill_expiry_date0" name="invoice[0][ebill_expiry_date]" class="is_compulsory form-control text_size" placeholder="EBN Expiry Date" value="">
                                    </td>
                                    <td>
                                        <label>Total Invoice</label>

                                        <input type="text" autocomplete="nope" id="total_invoice" name="invoice[0][total_invoice]" class=" form-control text_size total_invoice" placeholder="Total Invoice" value="" readonly>

                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(document).on("keyup", ".total_amount", function() {
                var sum = 0;
                $(".total_amount").each(function() {
                    sum += +$(this).val();
                });


                $(".total_invoice").val(sum);
            });
            // b2ch price
            $(document).on("keyup", ".total_amount_b2ch", function() {
                let sum = 0;
                let i = 0;
                $(".total_amount_b2ch").each(function(i) {

                    let qty = $('#qty_b2ch_' + i).val();
                    let price = $('#amount_b2ch_' + i).val();
                    sum += +(qty * price);
                    i++;
                });
                $(".total_invoice_b2ch").val(sum);

            });
            // qty qty_b2ch
            $(document).on("keyup", ".qty_b2ch", function() {
                let sum = 0;
                let j = 0;
                $(".qty_b2ch").each(function(j) {

                    let qty = $('#qty_b2ch_' + j).val();
                    let price = $('#amount_b2ch_' + j).val();
                    sum += +(qty * price);
                    j++;
                });
                $(".total_invoice_b2ch").val(sum);

            });
        </script>
        <div class="col-lg-6 B2C_section" style="display:none;">
            <div class="card m-b-30">
                <div class="card-body" style="padding-bottom: 25px;">
                    <table class="table-responsive">
                        <tbody>
                            <tr style="display: contents;">
                                <th style="margin-top: 7px;">Weight*</th>
                                <td style="padding-right: 20px;">
                                    <div class="input-group">
                                        <input type="text" autocomplete="nope" name="weight" class="is_compulsory form-control" placeholder="in grams" value="<?= set_value('weight', !empty($order->package_weight) ? $order->package_weight : '') ?>">
                                    </div>
                                    <small style="position: absolute;bottom: 5px;">eg: 500gm, 300gm</small>
                                </td>
                                <th style="margin-top: 7px;">Dimensions*</th>
                                <td>
                                    <div class="input-group">
                                        <input type="text" autocomplete="nope" name="length" class="is_compulsory form-control" placeholder="CM" value="<?= set_value('length', !empty($order->package_length) ? $order->package_length : '') ?>">
                                        <input type="text" autocomplete="nope" name="height" class="is_compulsory form-control" placeholder="CM" value="<?= set_value('height', !empty($order->package_height) ? $order->package_height : '') ?>">
                                        <input type="text" autocomplete="nope" name="breadth" class="is_compulsory form-control" placeholder="CM" value="<?= set_value('breadth', !empty($order->package_breadth) ? $order->package_breadth : '') ?>">
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- B2C Heavy Section Start -->
        <div class="col-lg-12 B2CH" style="display:none;">





            <div class="card m-b-30">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_invoices_table">
                            <thead>
                                <tr>
                                    <th class="bg-info text-white" style="font-size: 10px;">Invoices Details</th>
                                    <th class="bg-info text-white" style="font-size: 10px;"></th>
                                    <th class="bg-info text-white" style="font-size: 10px;"></th>
                                </tr>
                            </thead>
                            <div>
                                <tbody id="field_wrapper_invoices" class="invoices_table_tbody">
                                    <tr id="customerinvoices">
                                        <td>
                                            <label>Number of MPS (Max. 10 MPS Allowed)</label>
                                            <input type="text" autocomplete="nope" id="no_of_boxesb2cheavy" name="no_of_boxes" required="" class="form-control text_size" placeholder="Number of Boxes" value="1">

                                            <input type="hidden" id="no_of_invoices" name="no_of_invoices" required="" class="form-control text_size" placeholder="Number of Invoices" value="<?= set_value('no_of_invoices', !empty($order->no_of_invoices) ? $order->no_of_invoices : '1'); ?>">
                                        </td>
                                        <td>
                                            <label>Total Shipment Declared Value</label>
                                            <input type="text" autocomplete="nope" id="invoice_value" name="invoice_value" required="" class="form-control text_size" placeholder="Total Shipment Declared Value" value="<?= set_value('invoice_value', !empty($order->invoice_value) ? $order->invoice_value : '') ?>">
                                        </td>


                                        <!-- <td style="display:none;">
                                            <label>Number of Boxes</label>
                                            <input type="text" autocomplete="nope" id="no_of_boxesb2cheavy" name="no_of_boxes" required="" class="form-control text_size" placeholder="Number of Boxes" value="1">
                                        </td> -->
                                    </tr>
                                </tbody>
                            </div>
                        </table>
                    </div>
                    <!-- boxs -->


                    <div class="table-responsive">



                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                            <thead>
                                <tr>
                                    <th class="bg-grey" height="30"></th>
                                </tr>
                            </thead>
                            <!-- <tbody id="field_wrapper" class="product_table_tbody"> product_hsn_code -->
                            <tbody class="product_table_tbody  field_wrapper_b2cheavy" id="field_wrapper_b2c_heavy_product">
                                <tr>
                                    <td class="p-0">
                                        <table style="border-bottom: 2px solid #f0f0f0; margin-bottom:5px;">
                                            <tbody>

                                                <tr id="customerfieldb2cheavy<?= $k; ?>">

                                                    <td rowspan="3" class="align-middle bg-gray-400 text-right">
                                                        <div class="verticaltext ">
                                                            <b>Box </b>
                                                        </div>
                                                    </td>


                                                    <td width="450">
                                                        <label>Product Name</label>
                                                        <input type="text" autocomplete="nope" id="product_name<?= $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control text_size" placeholder="Box Name" value="<?= set_value("products[{$k}][product_name]", '') ?>">

                                                    </td>
                                                    <td width="180">
                                                        <label>SKU Code</label>

                                                        <input type="text" autocomplete="nope" id="productsku<?= $k; ?>" name="products[<?= $k; ?>][product_sku]" class="is_compulsory form-control" placeholder="SKU" value="<?= set_value("products[{$k}][product_sku]", '') ?>">


                                                    </td>
                                                    <td width="180">
                                                        <label>HSN</label>
                                                        <input type="text" autocomplete="nope" id="product_hsn_code<?= $k; ?>" name="products[<?= $k; ?>][product_hsn_code]" class="form-control text_size" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_hsn_code]", '') ?>">
                                                    </td>
                                                    <td width="180">

                                                        <label>Tax Rate (%) <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span></label>
                                                        <input type="text" autocomplete="nope" id="producttaxrate<?= $k; ?>" name="products[<?= $k; ?>][product_tax_per]" class="form-control text_size" placeholder="TAX Rate %" value="<?= set_value("products[{$k}][product_tax_per]", '') ?>">



                                                    </td>
                                                    <td width="180">
                                                        <label>Number of Boxes</label>
                                                        <input type="text" autocomplete="nope" name="products[<?= $k; ?>][product_qty]" id="qty_b2ch_<?= $k; ?>" class="form-control qty_b2ch" required="" value="<?= set_value("products[{$k}][product_qty]", '') ?>">
                                                    </td>
                                                    <td style="text-align: center;">
                                                        <label style="display: block;">Action</label>
                                                        <a class="btn btn-primary btn-sm" id="addmorefieldsB2C_heavy" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                    </td>


                                                </tr>

                                                <tr id="customerfieldb2cheavy<?= $k; ?>">
                                                    <td width="450">
                                                        <label>Weight/Box (in grams)</label>
                                                        <input type="text" id="product_weight<?= $k; ?>" name="products[<?= $k; ?>][product_weight]" required="" class="form-control text_size" placeholder="in grams" value="<?= set_value("products[{$k}][product_weight]", '') ?>">
                                                    </td>
                                                    <td colspan="2">
                                                        <label>LBH/Box (in cm)</label>

                                                        <div class="input-group">
                                                            <input type="text" autocomplete="nope" id="product_length<?= $k; ?>" name="products[<?= $k; ?>][product_length]" required="" class="form-control text_size" placeholder="L" value="<?= set_value("products[{$k}][product_length]", '') ?>">
                                                            <input type="text" autocomplete="nope" id="product_breadth<?= $k; ?>" name="products[<?= $k; ?>][product_breadth]" required="" class="form-control text_size" placeholder="B" value="<?= set_value("products[{$k}][product_breadth]", '') ?>">
                                                            <input type="text" autocomplete="nope" id="product_height<?= $k; ?>" name="products[<?= $k; ?>][product_height]" required="" class="form-control text_size" placeholder="H" value="<?= set_value("products[{$k}][product_height]", '') ?>">


                                                        </div>
                                                    </td>

                                                    <td width="200">
                                                        <label>Amount/Box</label>
                                                        <input type="text" autocomplete="nope" id="amount_b2ch_<?= $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control update_price price total_amount_b2ch" placeholder="Total Amount" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                                    </td>

                                                    <td width="200">
                                                        <label>Collectible Amount/Box</label>
                                                        <input type="text" autocomplete="nope" id="productrate<?= $k; ?>" name="products[<?= $k; ?>][collectible_amount]" class="form-control update_price price collectible_amount_boxes" placeholder="Collectible Amount" value="">


                                                    </td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>





                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_invoices_table">
                            <thead>
                                <tr>
                                    <th class="bg-grey text-dark" colspan="6" style="font-size: 10px;">Invoice Details</th>
                                </tr>
                            </thead>
                            <tbody id="field_wrapper_invoices" class="invoices_table_tbody">

                                <tr id="customerebillb2cheavy<?= $k; ?>">
                                    <td colspan="2">
                                        <label>Invoice Number</label>
                                        <input type="text" autocomplete="nope" id="invoice_number0" name="invoice[0][invoice_number]" class="is_compulsory form-control text_size" placeholder="Invoice Number" value="">
                                    </td>
                                    <td>
                                        <label>Invoice Date</label>
                                        <input type="date" id="invoice_date0" name="invoice[0][invoice_date]" class="is_compulsory form-control text_size" placeholder="Invoice Date" value="">
                                    </td>
                                    <td>
                                        <label>EBN Number <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/- and it should be 12 digits only."><i class="mdi mdi-information"></i></span></label>
                                        <input type="text" autocomplete="nope" id="ebill_number0" name="invoice[0][ebill_number]" class="is_compulsory form-control text_size" placeholder="EBN Number" value="">
                                    </td>
                                    <td>
                                        <label>EBN Expiry</label>
                                        <input type="date" id="ebill_expiry_date0" name="invoice[0][ebill_expiry_date]" class="is_compulsory form-control text_size" placeholder="EBN Expiry Date" value="">
                                    </td>
                                    <td>
                                        <label>Total Invoice</label>

                                        <!-- <input type="text" autocomplete="nope" id="total_invoice" name="invoice[0][total_invoice]" class=" form-control text_size total_invoice" placeholder="Total Invoice" value="" readonly> 
                                    -->
                                        <input type="text" autocomplete="nope" id="total_invoice" name="invoice[0][total_invoice]" class=" form-control text_size total_invoice_b2ch" placeholder="Total Invoice" value="" readonly>

                                    </td>
                                </tr>
                                <!-- <tr id="customerebillb2cheavy<?= $k; ?>">
            <td>
                <label>Invoice Number</label>
                <input type="text" autocomplete="nope" id="invoice_number<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number" value="<?= set_value("invoice[{$k}][invoice_number]", '') ?>">
               
            </td>
            <td>
                <label>Invoice date</label>
                <input type="date" id="invoice_date<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date" value="<?= set_value("invoice[{$k}][invoice_date]", ''); ?>">
            </td>
            <td>
                <label>EBN Number</label>
                <input type="text" autocomplete="nope" id="ebill_number<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_number]" class="form-control text_size" placeholder="EBN Number" value="<?= set_value("invoice[{$k}][ebill_number]", ''); ?>">
            </td>
            <td>
                <label>EBN Expiry</label>
                <input type="date" id="ebill_expiry_date<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date" value="<?= set_value("invoice[{$k}][ebill_expiry_date]", '') ?>">
            </td>
            <td>
                <label>Total Invoice</label>
                 

                <input type="text" autocomplete="nope" id="invoice_value<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value("invoice[{$k}][invoice_value]", '') ?>">
            </td>
        </tr> -->
                            </tbody>

                        </table>



                    </div>
                </div>
            </div>
        </div>
        <!--/////////////////////////////////////////B2B//////////////////////////////////////////-->
        <div class="col-lg-12 B2B_section" style="display:none;">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_invoices_table">
                            <thead>
                                <tr>
                                    <th colspan="4" class="bg-info text-white" style="font-size: 10px;">Invoices Details</th>
                                    <!-- <th class="bg-info text-white" style="font-size: 10px;"></th> -->
                                    <!-- <th class="bg-info text-white" style="font-size: 10px;"></th> -->
                                </tr>
                            </thead>
                            <div>
                                <tbody id="field_wrapper_invoices" class="invoices_table_tbody">
                                    <tr id="customerinvoices">
                                        <td>
                                            <label>Number of Invoices</label>
                                            <input type="text" id="no_of_invoicesb2b" name="no_of_invoices" required="" class="form-control text_size" placeholder="Number of Invoices" value="1">
                                        </td>
                                        <td>
                                            <label>Total Shipment Declared Value</label>
                                            <input type="text" autocomplete="nope" id="invoice_value" name="invoice_value" required="" class="form-control text_size" placeholder="Total Shipment Declared Value" value="<?= set_value('invoice_value', !empty($order->invoice_value) ? $order->invoice_value : '') ?>">
                                        </td>
                                        <td>
                                            <label>Number of Boxes</label>
                                            <input type="text" autocomplete="nope" id="no_of_boxesb2b" name="no_of_boxes" required="" class="form-control text_size" placeholder="Number of Boxes" value="1">
                                        </td>

                                        <!-- <tr>  -->
                                        <td>
                                            <label>Weight/Box</label>
                                            <div class="form-inline order-create2">
                                                <div class="form-group ">
                                                    <select id="global_weight_unit" name="global_weight_unit" required="" class="form-control text_size">
                                                        <option value="">Select</option>
                                                        <option value="gram" <?= set_select('global_weight_unit]', 'gram', FALSE); ?>>gram</option>
                                                        <option value="kg" <?= set_select('global_weight_unit]', 'kg', FALSE); ?>>kg</option>
                                                    </select>
                                                </div>
                                                <div class="form-group" style="width:70%">
                                                    <input type="text" autocomplete="nope" id="global_weight" name="global_weight" required="" class="form-control text_size" placeholder="Weight" value="<?= set_value("products[{$k}][product_weight]", '') ?>" style="width: 100%;">
                                                </div>
                                            </div>
                                        </td>
                                        <!-- </tr> -->



                                    </tr>
                                </tbody>
                            </div>
                        </table>
                    </div>

                    <div class="table-responsive b2b-table" id="field_wrapper_b2b_product">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table b2b-table-row<?= $k; ?>">
                            <thead>
                                <tr>
                                    <th class="bg-info text-white"></th>
                                    <th class="bg-info text-white" style="width: 18%;"></th>
                                    <th class="bg-info text-white" style="width: 12%;"></th>
                                    <th class="bg-info text-white" style="width: 12%;"></th>
                                    <th class="bg-info text-white" style="width: 12%;"></th>
                                    <th class="bg-info text-white" style="width: 12%;"></th>
                                    <th class="bg-info text-white" style="width: 12%;"></th>
                                    <th class="bg-info text-white" style="width: 12%;"></th>
                                    <th class="bg-info text-white"></th>
                                </tr>
                            </thead>
                            <tbody id="field_wrapper_b2b<?= $k; ?>" class="product_table_tbody">
                                <!-- <tr> <td colspan="28"> 
                                    <label>Weight Unit / Per Box</label>
                                        <div class="form-inline order-create2">
                                            <div class="form-group">
                                                <select id="global_weight_unit" name="global_weight_unit" required="" class="form-control text_size">
                                                    <option value="">Select</option>
                                                    <option value="gram" <?= set_select('global_weight_unit]', 'gram', FALSE); ?>>gram</option>
                                                    <option value="kg" <?= set_select('global_weight_unit]', 'kg', FALSE); ?>>kg</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autocomplete="nope" id="global_weight" name="global_weight" required="" class="form-control text_size" placeholder="Weight" value="<?= set_value("products[{$k}][product_weight]", '') ?>" style="width: 75%;">
                                            </div>
                                        </div>
                                    </td></tr> -->
                                <tr id="customerfieldb2b<?= $k; ?>">
                                    <td rowspan="3" class="align-middle bg-gray-400 text-right">
                                        <div class="verticaltext">
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <label>Product Description</label>
                                        <input type="text" autocomplete="nope" id="product_name<?= $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control text_size" placeholder="Box Name" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                    </td>


                                    <td colspan="2">
                                        <label>LBH Unit / LBH</label>
                                        <div class="form-inline order-create">
                                            <div class="form-group">
                                                <select id="product_lbh_unit<?= $k; ?>" name="products[<?= $k; ?>][product_lbh_unit]" required="" class="form-control text_size">
                                                    <option value="">Select</option>
                                                    <option value="cm" <?= set_select('products[{$k}][product_lbh_unit]', 'cm', FALSE); ?>>cm</option>
                                                    <option value="inch" <?= set_select('products[{$k}][product_lbh_unit]', 'inch', FALSE); ?>>inch</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autocomplete="nope" id="product_length<?= $k; ?>" name="products[<?= $k; ?>][product_length]" required="" class="form-control text_size" placeholder="L" value="<?= set_value("products[{$k}][product_length]", '') ?>">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autocomplete="nope" id="product_breadth0" name="products[<?= $k; ?>][product_breadth]" required="" class="form-control text_size" placeholder="B" value="<?= set_value("products[{$k}][product_breadth]", '') ?>">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autocomplete="nope" id="product_height0" name="products[<?= $k; ?>][product_height]" required="" class="form-control text_size" placeholder="H" value="<?= set_value("products[{$k}][product_height]", '') ?>">
                                            </div>
                                        </div>
                                    </td>
                                    <!-- <td colspan="2">
                                        <label>Weight Unit / Per Box</label>
                                        <div class="form-inline order-create2">
                                            <div class="form-group">
                                                <select id="product_weight_unit<?= $k; ?>" name="products[<?= $k; ?>][product_weight_unit]" required="" class="form-control text_size">
                                                    <option value="">Select</option>
                                                    <option value="gram" <?= set_select('products[{$k}][product_weight_unit]', 'gram', FALSE); ?>>gram</option>
                                                    <option value="kg" <?= set_select('products[{$k}][product_weight_unit]', 'kg', FALSE); ?>>kg</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" autocomplete="nope" id="product_weight<?= $k; ?>" name="products[<?= $k; ?>][product_weight]" required="" class="form-control text_size" placeholder="Weight" value="<?= set_value("products[{$k}][product_weight]", '') ?>" style="width: 75%;">
                                            </div>
                                        </div>
                                    </td> -->
                                    <td>
                                        <label>No of Boxes</label>
                                        <input type="text" id="product_qty<?= $k; ?>" name="products[<?= $k; ?>][product_qty]" required="" class="form-control text_size" placeholder="No of Boxes" value="1">
                                    </td>
                                    <td style="text-align: center;">
                                        <label style="display: block;">Action</label>
                                        <a class="btn btn-primary btn-sm" id="addmorefieldsB2B" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                    </td>
                                </tr>
                                <tr id="customerfieldb2b<?= $k; ?>">
                                    <td colspan="2">
                                        <label>HSN Code</label>
                                        <input type="text" autocomplete="nope" id="product_hsn_code<?= $k; ?>" name="products[<?= $k; ?>][product_hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_hsn_code]", '') ?>">
                                    </td>
                                    <td colspan="2">
                                        <label>Product Price</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="nope" id="product_price<?= $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control text_size" placeholder="Price" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                        </div>
                                    </td>
                                    <td colspan="2">
                                        <label>TAX Rate (%)</label>
                                        <div class="input-group">
                                            <input type="text" autocomplete="nope" id="product_tax_per<?= $k; ?>" name="products[<?= $k; ?>][product_tax_per]" required="" class="form-control text_size" placeholder="TAX Rate %" value="<?= set_value("products[{$k}][product_tax_per]", '') ?>">
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive b2b-table-invoice">
                        <table class="table  com-create-sales-table b2b-invoice-table-row<?= $k; ?>">
                            <thead>
                                <tr>
                                    <th class="bg-info text-white" style="width: 20%;">Invoice Number</th>
                                    <th class="bg-info text-white" style="width: 20%;">Invoice Date</th>
                                    <th class="bg-info text-white" style="width: 20%;"> Invoice Amount</th>
                                    <th class="bg-info text-white" style="width: 20%;">EBN Number <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/- and it should be 12 digits only."><i class="mdi mdi-information"></i></span></th>
                                    <th class="bg-info text-white" style="width: 20%;"><label>EBN Expiry</label></th>
                                    <th class="bg-info text-white" style="width: 10%;"></th>

                                </tr>
                            </thead>
                            <tbody id="field_wrapper_b2b_invoice" class="product_table_tbody">
                                <tr id="invoice-b2b-<?= $k; ?>">
                                    <td>

                                        <input type="text" autocomplete="nope" id="invoice_number<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number" value="<?= set_value("invoice[{$k}][invoice_number]", '') ?>">
                                    </td>
                                    <td>
                                        <input type="date" id="invoice_date<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date" value="<?= set_value("invoice[{$k}][invoice_date]", ''); ?>">
                                    </td>
                                    <td>

                                        <input type="text" autocomplete="nope" id="invoice_value<?= $k; ?>" name="invoice[<?= $k; ?>][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value("invoice[{$k}][invoice_value]", '') ?>">
                                    </td>
                                    <td>

                                        <input type="text" autocomplete="nope" id="ebill_number<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_number]" class="form-control text_size" placeholder="EBN Number" value="<?= set_value("invoice[{$k}][ebill_number]", ''); ?>">
                                    </td>
                                    <td colspan="2">
                                        <input type="date" id="ebill_expiry_date<?= $k; ?>" name="invoice[<?= $k; ?>][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date" value="<?= set_value("invoice[{$k}][ebill_expiry_date]", '') ?>">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--/////////////////////////////////////////B2B //////////////////////////////////////////-->
        <input type="hidden" name="courier_get" value="0">
        <input type="hidden" name="is_ship" value="0">

        <div class="col-lg-12 ship_type_option" style="display:none;">
            <div class="row">
            </div>
        </div>
    </div>
    <div class="row tab order_summary" style="margin-top: 25px;">
    </div>
    <div class="row tab" style="margin-top: 25px;">
        <input type="hidden" id="gs_shipping_id" value="0" name="gs_shipping_id">
        <div class="col-lg-6">
            <div class="card mb-2">
                <div class="card-header">
                    <h5 class="m-b-0" id="receipt">
                        Generate Receipt
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $is_child_field = 'text';
                    $is_child_hidden = '';
                    if ($is_child_account > 0) {
                        $is_child_hidden = 'style="display:none;"';
                        $is_child_field = 'hidden';
                    ?>
                        <h5>Your Order has been booked.
                            <!--<br>Generate Receipt By Clicking on Submit Button.-->
                        </h5>
                    <?php } else { ?>
                        <h5 id="order_booked" style="display:none">Your Order has been booked.
                        </h5>
                    <?php } ?>
                    <div class="form-group bill_generate" <?= $is_child_hidden; ?>>
                        <label>Bill Generated to XB</label>
                        <input type="<?= $is_child_field; ?>" autocomplete="nope" class="form-control" id="gs_total_fees" placeholder="" value="Bill Generated to XB" name="gs_total_fees" readonly="" disabled="">
                    </div>
                    <div class="form-group bill_generate" <?= $is_child_hidden; ?>>
                        <label>Invoice generated to Customer</label>
                        <input type="<?= $is_child_field; ?>" autocomplete="nope" class="form-control" id="gs_shipping_charges" placeholder="Invoice generated to Customer" value="" name="gs_shipping_charges" required readonly="">
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-6">
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div style="overflow:auto;">
                <div style="text-align: right;" id="testttt" class="exeee">
                    <button type="button" id="prevBtn" class="btn btn-info" onclick="nextPrev(-1)">Previous</button>
                    <button type="button" id="nextBtn" class="btn btn-primary" onclick="nextPrev(1, 'ship')">Next</button>
                </div>
            </div>
        </div>
    </div>
</form>


<style>
    .product-list .first-p {
        border-style: dotted;
        border-top: none;
        border-right: none;
        border-left: none;
        width: fit-content;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .second-p {
        margin-bottom: 0;
    }

    /* .product-price p {
        border-style: dotted;
        border-top: none;
        border-right: none;
        border-left: none;
    
    } */
</style>
<!--B2C Item Details-->

<script>
    window.onload = function() {
        document.getElementById('testttt').className = 'expand';
    };
</script>

<script type="text/javascript">
    $(document).ready(function() {

        $('select[name="payment_method"]').change();
        var addButton = $('#addmorefieldsb2c');
        var wrapper = $('#field_wrapperb2c');
        var x = <?= $k + 1; ?>;
        $(addButton).click(function() {
            var fieldHTML = '<tr id="customerfield' + x + '" class="tableclass">\
                <td>\
                <label>Product Description</label>\
                <input type="text" autocomplete="nope" id="perproduct_ids' + x + '"  name="products[' + x + '][product_name]" required="" class="form-control" placeholder="Product Name">\
                </td>\
                <td>\
                <label>Quantity</label>\
                <input type="text" autocomplete="nope" name="products[' + x + '][product_qty]" id="basic_unit' + x + '" placeholder="Quantity" class="form-control update_price qty"  required="">\
                </td>\
                <td>\
                <label>Total Amount</label>\
                <input type="text" autocomplete="nope" id="productrate' + x + '" name="products[' + x + '][product_price]" required="" class="form-control update_price price total_amount" placeholder="Amount">\
                </td>\
                <td>\
                <label>Tax Rate (%) <span data-toggle="tooltip" data-html="true" title="" data-original-title="Required only if the amount is greater than 49999/-"><i class="mdi mdi-information"></i></span></label>\
                <input type="text" autocomplete="nope" id="producttaxrate' + x + '" name="products[' + x + '][product_tax_per]" class="form-control update_price price" placeholder="Tax Rate %">\
                </td>\
                <td>\
                <label>SKU</label>\
                <input type="text" autocomplete="nope" id="productsku' + x + '" name="products[' + x + '][product_sku]" class="is_compulsory form-control" placeholder="SKU">\
                </td>\
                <td>\
                <label>HSN Code</label>\
                <input type="text" autocomplete="nope" id="producthsn' + x + '" name="products[' + x + '][product_hsn]" class="is_compulsory form-control" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_hsn]", '') ?>">\
                </td>\
                <td>\
                <label>Action</label><br />\
                <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removedivB2C(' + x + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
                </tr>\
                ';
            x++;
            $(wrapper).append(fieldHTML);
        });
    });

    function removedivB2C(id) {
        var element = document.getElementById("customerfield" + id);
        $('#customerebillb2c' + id).remove();
        element.parentNode.removeChild(element);
    }
    $('.dropoffdetatisls').hide();
    $('select[name="is_warehouse"]').on('change', function() {
        $('.serchable-input').val('').trigger('change');

        if ($('select[name="is_warehouse"]').val() == '2') {
            $('.dropoffdetatisls').hide();
            $('#seller_name, #seller_id').attr('readonly', false).val('');
            $('#seller_phone').val('');
            $('#hub_phone_no, #hub_details, #hub_city').attr('required', false);
            $('#seller_name, #seller_city, #seller_state, #seller_pincode, #seller_address').attr('required', true);

        } else if ($('select[name="is_warehouse"]').val() == '3') {
            $('.dropoffdetatisls').show();

            $('#hub_phone_no, #hub_details, #hub_city').attr('required', true);

        } else {
            $('.dropoffdetatisls').hide();
            var is_exist = "<?= $cargo_sellers->id ?? ''; ?>";
            if (is_exist == '') {
                $('#seller_id').attr('readonly', false);
                $('#seller_city, #seller_state, #seller_pincode, #seller_address').attr('required', true);
                $('#hub_phone_no, #hub_details, #hub_city').attr('required', false);
                return false;
            }
            //console.log("<?= strtolower($cargo_sellers->state) ?? ''; ?>");
            $('#seller_name').val("<?= $cargo_sellers->name ?? ''; ?>");
            $('#seller_city').val("<?= $cargo_sellers->city ?? ''; ?>");
            $('#seller_state').val("<?= strtolower($cargo_sellers->state) ?? ''; ?>");
            $('#seller_pincode').val("<?= $cargo_sellers->zip ?? ''; ?>");
            $('#seller_address').val(<?= json_encode($cargo_sellers->address_1) ?? ''; ?>);
            $('#seller_id').val("<?= $cargo_sellers->id ?? ''; ?>");


            $('#seller_id').attr('readonly', true);
        }
    });

    var currentTab = 0; // Current tab is set to be the first tab (0)
    showTab(currentTab); // Display the current tab
    ////////////////////////////////////////////////Next Step///////////////////////////////////
    function showTab(n) {
        // This function will display the specified tab of the form...
        var x = document.getElementsByClassName("tab");
        x[n].style.display = "flex";
        //... and fix the Previous/Next buttons:

        if (n == 0) {
            document.getElementById("prevBtn").style.display = "none";
        } else {
            document.getElementById("prevBtn").style.display = "inline";
        }
        if (n == (x.length - 1)) {
            document.getElementById("nextBtn").innerHTML = "Submit";
        } else {
            document.getElementById("nextBtn").innerHTML = "Next";
        }

        if ($(x[n]).hasClass('order_summary')) {
            document.getElementById("prevBtn").style.display = "none";
        }
    }

    function nextPrev(n, type = '') {

        $('.hub_addresss').attr('data-original-title', "").tooltip('hide');
        if ($('select[name="is_warehouse"]').val() == 3) {
            $('.b2b_order_ship').hide();
        } 

        $('.js-error').html('');

        var x = document.getElementsByClassName("tab");

        if (n == 1 && !validateForm(currentTab)) return false;
        // Hide the current tab:

        var is_response = true;
        if (currentTab <= 3 && n == -1 && $('input[name="courier_get"]').val() == '1' && $('input[name="is_ship"]').val() == '1') {
            $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Order Already Booked.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            $("html, body").animate({
                scrollTop: 5
            }, "slow");
            return false;
        }
        if (n == -1 && $('input[name="courier_get"]').val() == '1' && currentTab == '2' && $('input[name="is_ship"]').val() == '0') {
            $('input[name="courier_get"]').val(0);
            $('.ship_type_option').html('');
        }
        if (currentTab == 1 && n == 1) {
            is_response = false
            is_response = check_pincodes_availability();
        }
        if (currentTab == 2 && n == 1) {
            is_response = false;
            if ($('input[name="courier_get"]').val() == '1') {
                is_response = ship_data();
            } else {
                is_response = save_data();
            }
        }
        if (is_response == false) {
            return false;
        }
        x[currentTab].style.display = "none";
        $('.step:eq(' + currentTab + ')').parent().addClass('step-active');
        if (n == -1) {
            $('.step:eq(' + currentTab + ')').parent().removeClass('step-active');
            $('#tabs' + currentTab).removeClass('step-active');
            $('.step:eq(' + currentTab + ')').removeClass('finish');
        }

        // Increase or decrease the current tab by 1:
        currentTab = currentTab + n;

        // if you have reached the end of the form...    
        if (currentTab >= x.length) {
            // ... the form gets submitted:
            generate_receipt();
            $('#gs_shipping_id').parent().css('display', 'flex');
            currentTab = currentTab - n;
            //document.getElementById("regForm").submit();
            return false;
        }
        // Otherwise, display the correct tab:
        showTab(currentTab);
    }
    ////////////////////////////////////////////////Next Step///////////////////////////////////
    function validateForm(currentTab) {
        // This function deals with validation of the form fields
        var x, y, i, valid = true;
        $('.tab:eq(' + currentTab + ')').find('input, select').each(function() {
            $(this).removeClass('invalid');

            if ($(this).val() == "" && $(this).prop('disabled') == false && $(this).prop('required') == true) {
                // add an "invalid" class to the field:
                $(this).addClass('invalid');
                // and set the current valid status to false
                valid = false;
            }

            var input_val = $(this).val();
            var input_id = $(this).attr('id');

            if (input_val && (input_id == 'seller_phone' || input_id == 'seller_pincode' || input_id == 'consignee_phone' || input_id == 'consignee_pincode' || input_id == 'order_id')) {
                var phone_pattern = /^[6-9]\d{9}$/;
                var pincode_pattern = /^[1-9]\d{5}$/;
                var order_id_pattern = /^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9]+$/;
                var order_id_new = $("#order_id").val();
                if (input_id == 'order_id') {

                    if (order_id_new != '') {
                        $.ajax({
                            type: 'POST',
                            url: "form/getorder_id", //file which read zip code excel file
                            data: {
                                'order_id': order_id_new
                            },
                            async: false,
                            success: function(data) {
                                if (data != '') {
                                    $("#order_id").addClass('invalid');
                                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Order ID Already Exists. <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                                    $("html, body").animate({
                                        scrollTop: 5
                                    }, "slow");
                                    valid = false;

                                }
                            },
                        });
                    }
                    //   if(!input_val.match(order_id_pattern)){
                    //     $("#order_id").addClass('invalid');
                    //     $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">The Order ID field must be minimum 1 Number and 1 Alphanumeric character. <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'); 
                    //     $("html, body").animate({ scrollTop:5 }, "slow");
                    //     valid = false;
                    //   }
                    //   if(order_id_new.length < 5){
                    //     $("#order_id").addClass('invalid');
                    //     $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Minimum 5 Character Allowed <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'); 
                    //     $("html, body").animate({ scrollTop:5 }, "slow");
                    //     valid = false;
                    //   }

                }
                if (input_id == 'seller_phone' && !input_val.match(phone_pattern)) {
                    $("#seller_phone").addClass('invalid');
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Seller phone not valid.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    valid = false;
                }
                if (input_id == 'seller_pincode' && !input_val.match(pincode_pattern)) {
                    $("#seller_pincode").addClass('invalid');
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Seller pincode not valid.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    valid = false;
                }
                if (input_id == 'consignee_phone' && !input_val.match(phone_pattern)) {
                    $("#consignee_phone").addClass('invalid');
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Consignee phone not valid.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    valid = false;
                }
                if (input_id == 'consignee_pincode' && !input_val.match(pincode_pattern)) {
                    $("#consignee_pincode").addClass('invalid');
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Consignee pincode not valid.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    valid = false;
                }
            }

            if (currentTab == 1 && !$('input[name="business_type"]:checked').val()) {
                $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Courier mode not selected.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                $("html, body").animate({
                    scrollTop: 5
                }, "slow");
                valid = false;
            }
        });

        // If the valid status is true, mark the step as finished and valid:
        if (valid) {
            document.getElementsByClassName("step")[currentTab].className += " finish";
        }
        return valid; // return the valid status
    }
</script>

<script type="text/javascript">
    $('body').on('keypress', 'input[name="no_of_boxes"]', function() {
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
    $(document).ready(function() {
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
                    <input type="text" autocomplete="nope" id="invoice_number' + x + '" name="invoice[' + x + '][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number">\
                </td>\
                <td>\
                    <input type="date" id="invoice_date' + x + '" name="invoice[' + x + '][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date">\
                </td>\
                <td>\
                    <input type="text" autocomplete="nope" id="invoice_value' + x + '" name="invoice[' + x + '][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value">\
                </td>\
                <td>\
                    <input type="text" autocomplete="nope" id="ebill_number' + x + '" name="invoice[' + x + '][ebill_number]" class="form-control text_size" placeholder="EBN Number">\
                </td>\
                <td>\
                    <input type="date" id="ebill_expiry_date' + x + '" name="invoice[' + x + '][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date">\
                </td>\
            </tr>';

                $(wrapper).append(fieldHTML);
            }
        });

        //For B2C Heavy
        var wrapper = $('.field_wrapper_b2cheavy');


        $('body').on('click', '#addmorefieldsB2C_heavy', function() {


            var b2ch_count = parseFloat($('#field_wrapper_b2c_heavy_product tr:last').attr('id').split('customerfieldb2cheavy')[1]) + 1;

            var b2bboxcount = parseInt(b2ch_count) + parseInt(1);

            var fieldHTML = '<tr id="customerfieldb2cheavy' + b2ch_count + '" class="tableclass">\
                <td class="p-0">\
<table style="border-bottom: 2px solid #f0f0f0; margin-bottom:5px;">\
<tbody>\
<tr id="customerfieldb2cheavy' + b2ch_count + '">\
<td rowspan="3" class="align-middle bg-gray-400 text-right">\
<div class="verticaltext ">\
<b>Box </b>\
</div>\
</td>\
<td width="450">\
<label>Product Name</label>\
<input type="text" autocomplete="nope" id="product_name' + b2ch_count + '" name="products[' + b2ch_count + '][product_name]" required="" class="form-control text_size" placeholder="Box Name">\
</td>\
<td width="180">\
<label>SKU Code</label>\
<input type="text" autocomplete="nope" id="productsku' + b2ch_count + '" name="products[' + b2ch_count + '][product_sku]"  class="is_compulsory form-control" placeholder="SKU">\
</td>\
<td width="180">\
<label>HSN</label>\
<input type="text" autocomplete="nope" id="producthsn' + b2ch_count + '" name="products[' + b2ch_count + '][product_hsn_code]" class="is_compulsory form-control" placeholder="HSN Code">\
</td>\
<td width="180">\
<label>Tax Rate</label>\
<input type="text" autocomplete="nope" id="producttaxrate' + b2ch_count + '" name="products[' + b2ch_count + '][product_tax_per]" class="form-control text_size" placeholder="TAX Rate %">\
</td>\
<td width="180">\
<label>Number of Boxes</label>\
<input type="text" autocomplete="nope" name="products[' + b2ch_count + '][product_qty]" id="qty_b2ch_' + b2ch_count + '" class="form-control qty_b2ch" required="" >\
</td>\
<td style="text-align: center;">\
<label style="display: block;">Action</label>\
<a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removedivB2Cheavy(' + b2ch_count + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
</tr>\
<tr id="customerfieldb2cheavy' + b2ch_count + '">\
<td width="350">\
<label>Weight/Box (in grams)</label>\
<input type="text" id="product_weight' + b2ch_count + '" name="products[' + b2ch_count + '][product_weight]" required="" class="form-control text_size" placeholder="in grams" value="">\
</td>\
<td  colspan="2">\
<label>LBH/Box (in cm)</label>\
<div class="input-group">\
<input type="text" autocomplete="nope" id="product_length' + b2ch_count + '" name="products[' + b2ch_count + '][product_length]" required="" class="form-control text_size" placeholder="L" value="">\
<input type="text" autocomplete="nope" id="product_breadth' + b2ch_count + '" name="products[' + b2ch_count + '][product_breadth]" required="" class="form-control text_size" placeholder="B" value="">\
<input type="text" autocomplete="nope" id="product_height' + b2ch_count + '" name="products[' + b2ch_count + '][product_height]" required="" class="form-control text_size" placeholder="H" value="">\
</div>\
</td>\
<td width="200">\
<label>Amount/Box</label>\
<input type="text" autocomplete="nope" id="amount_b2ch_' + b2ch_count + '" name="products[' + b2ch_count + '][product_price]" required="" class="form-control  total_amount_b2ch" placeholder="Total Amount" value="">\
</td>\
<td width="200">\
<label>Collectible Amount/Box</label>\
<input type="text" autocomplete="nope" id="collectinleprice' + b2ch_count + '" name="products[' + b2ch_count + '][collectible_amount]" class="form-control update_price price collectible_amount_boxes" placeholder="Collectible Amount" value="">\
</td>\
</tr>\
</tbody>\
</table>\
</td>\
        </tr>';

            //b2ch_count++;
            $(wrapper).append(fieldHTML);
            no_of_boxes = $('#no_of_boxesb2cheavy').val() > 0 ? parseFloat($('#no_of_boxesb2cheavy').val()) + 1 : 2;
            $('#no_of_boxesb2cheavy').val(no_of_boxes);
            if ($('select[name="payment_method"]').val().toLowerCase() == 'prepaid') {
                // alert($('select[name="payment_method"]').val().toLowerCase());
                $(".collectible_amount_boxes").prop("readonly", true);
            }
        });

        //For B2B

        var wrapper1 = $('.b2b-table');

        $('body').on('click', '#addmorefieldsB2B', function() {
            var b2bcount = parseFloat($('#field_wrapper_b2b_product tr:last').attr('id').split('customerfieldb2b')[1]) + 1;

            var b2bboxcount = parseInt(b2bcount) + parseInt(1);

            var fieldHTML = '<table class="table invoice-detail-table create-invoice com-create-sales-table b2b-table-row' + b2bcount + '">\
            <thead>\
                <tr>\
                    <th class="bg-info text-white"></th>\
                    <th class="bg-info text-white" style="width: 18%;"></th>\
                    <th class="bg-info text-white" style="width: 12%;"></th>\
                    <th class="bg-info text-white" style="width: 12%;"></th>\
                    <th class="bg-info text-white" style="width: 12%;"></th>\
                    <th class="bg-info text-white" style="width: 12%;"></th>\
                    <th class="bg-info text-white" style="width: 12%;"></th>\
                    <th class="bg-info text-white" style="width: 12%;"></th>\
                    <th class="bg-info text-white"></th>\
                </tr>\
            </thead>\
            <tbody id="field_wrapper_b2b" class="product_table_tbody">\
        <tr id="customerfieldb2b' + b2bcount + '">\
        <td rowspan="3" class="align-middle bg-gray-400 text-right">\
            <div class="verticaltext ">\
            </div>\
        </td>\
        <td colspan="2">\
            <label>Product Description</label>\
            <input type="text" autocomplete="nope" id="product_name' + b2bcount + '" name="products[' + b2bcount + '][product_name]" required="" class="form-control text_size" placeholder="Box Name" value="">\
        </td>\
        <td colspan="2">\
            <label>LBH Unit / LBH</label>\
            <div class="form-inline order-create">\
                <div class="form-group">\
                    <select id="product_lbh_unit' + b2bcount + '" name="products[' + b2bcount + '][product_lbh_unit]" required="" class="form-control text_size">\
                        <option value="">Select</option>\
                        <option value="cm">cm</option>\
                        <option value="inch">inch</option>\
                    </select>\
                </div>\
                <div class="form-group">\
                    <input type="text" autocomplete="nope" id="product_length' + b2bcount + '" name="products[' + b2bcount + '][product_length]" required="" class="form-control text_size" placeholder="L" value="">\
                </div>\
                <div class="form-group">\
                    <input type="text" autocomplete="nope" id="product_breadth' + b2bcount + '" name="products[' + b2bcount + '][product_breadth]" required="" class="form-control text_size" placeholder="B" value="">\
                </div>\
                <div class="form-group">\
                    <input type="text" autocomplete="nope" id="product_height' + b2bcount + '" name="products[' + b2bcount + '][product_height]" required="" class="form-control text_size" placeholder="H" value="">\
                </div>\
            </div>\
        </td>\
        <td><label>No of Boxes</label><input type="text" id="product_qty' + b2bcount + '" name="products[' + b2bcount + '][product_qty]" required="" class="form-control text_size" placeholder="No of Boxes" value="1"></td>\
        <td style="text-align: center;">\
        <label style="display:block;">Action</label>\
            <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removedivB2B(' + b2bcount + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
    </tr>\
    <tr id="customerfieldb2b' + b2bcount + '">\
        <td colspan="2">\
            <label>HSN Code</label>\
            <input type="text" autocomplete="nope" id="product_hsn_code' + b2bcount + '" name="products[' + b2bcount + '][product_hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="">\
        </td>\
        <td colspan="2">\
            <label>Product Price</label>\
            <div class="input-group">\
                <input type="text" autocomplete="nope" id="product_price' + b2bcount + '" name="products[' + b2bcount + '][product_price]" required="" class="form-control text_size" placeholder="Price" value="">\
            </div>\
        </td>\
        <td colspan="2">\
            <label>TAX Rate (%)</label>\
            <div class="input-group">\
                <input type="text" autocomplete="nope" id="product_tax_per' + b2bcount + '" name="products[' + b2bcount + '][product_tax_per]" required="" class="form-control text_size" placeholder="TAX Rate %" value="">\
            </div>\
        </td>\
    </tr>\
    </tbody></table>';
            // b2bcount++;
            $(wrapper1).append(fieldHTML);
            no_of_boxes = $('#no_of_boxesb2b').val() > 0 ? parseFloat($('#no_of_boxesb2b').val()) + 1 : 2;
            $('#no_of_boxesb2b').val(no_of_boxes);
        });
    });


    $('#no_of_boxesb2cheavy').on('input', function(e) {
        return false;
        var no_of_rows = $(this).val();
        if (no_of_rows > 0) {
            previous_rows = $('#field_wrapper_b2cheavy').find('tr').length / 2;

            b2ch_count = parseFloat($('#field_wrapper_b2cheavy tr:last').attr('id').split('customerebillb2cheavy')[1]) + 1;
            if (no_of_rows < previous_rows) {
                for (l = previous_rows; l >= no_of_rows; l--) {
                    removedivB2Cheavy(b2ch_count);
                    b2ch_count--;
                }
            }
            for (l = previous_rows; l < no_of_rows; l++) {

                var fieldHTML = '<tr id="customerfieldb2cheavy' + b2ch_count + '" class="tableclass">\
            <td colspan=2>\
            <label>Product Description</label>\
            <input type="text" autocomplete="nope" id="product_name' + b2ch_count + '" name="products[' + b2ch_count + '][product_name]" required="" class="form-control text_size" placeholder="Box Name">\
            </td>\
            <td>\
            <label>HSN Code</label>\
            <input type="text" autocomplete="nope" id="product_hsn_code' + b2ch_count + '" name="products[' + b2ch_count + '][product_hsn_code]"  class="form-control text_size" placeholder="HSN Code">\
            </td>\
            <td>\
            <label>LBH Unit</label>\
            <select id="product_lbh_unit' + b2ch_count + '" name="products[' + b2ch_count + '][product_lbh_unit]" required="" class="form-control text_size" style="width: 90px;">\
            <option value="">Select</option>\
            <option value="cm">cm</option>\
            <option value="inch">inch</option>\
            </select>\
            </td>\
            <td class="lbh_size">\
            <label>LBH</label>\
            <div class="input-group">\
            <input type="text" autocomplete="nope" id="product_length' + b2ch_count + '" name="products[' + b2ch_count + '][product_length]" required="" class="form-control text_size length" placeholder="L">\
            <input type="text" autocomplete="nope" id="product_breadth' + b2ch_count + '" name="products[' + b2ch_count + '][product_breadth]" required="" class="form-control text_size breadth" placeholder="B">\
            <input type="text" autocomplete="nope" id="product_height' + b2ch_count + '" name="products[' + b2ch_count + '][product_height]" required="" class="form-control text_size height" placeholder="H">\
            </div>\
            </td>\
            <td>\
            <label>Weight Unit</label>\
            <select id="product_weight_unit' + b2ch_count + '" name="products[' + b2ch_count + '][product_weight_unit]" required="" class="form-control text_size" style="width: 90px;">\
            <option value="">Select</option>\
            <option value="gram">gram</option>\
            <option value="kg">kg</option>\
            </select>\
            </td>\
            <td>\
            <label>Weight</label>\
            <input type="text" autocomplete="nope" id="product_weight' + b2ch_count + '" name="products[' + b2ch_count + '][product_weight]" required="" class="form-control text_size" placeholder="Weight">\
            <input type="hidden" id="product_qty' + b2ch_count + '" name="products[' + b2ch_count + '][product_qty]" required="" value="1" class="form-control text_size" placeholder="No of Boxes">\
            </td>\
            <td>\
            <label>Action</label>\
            <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removedivB2Cheavy(' + b2ch_count + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
            </tr>\
            <tr id="customerebillb2cheavy' + b2ch_count + '">\
                <td colspan="3">\
                    <label>Invoice Number</label>\
                    <input type="text" autocomplete="nope" id="invoice_number' + b2ch_count + '" name="invoice[' + b2ch_count + '][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number">\
                </td>\
                <td>\
                    <label>Invoice Date</label>\
                    <input type="date" id="invoice_date' + b2ch_count + '" name="invoice[' + b2ch_count + '][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date">\
                </td>\
                <td>\
                    <label>Invoice Amount</label>\
                    <input type="text" autocomplete="nope" id="invoice_value' + b2ch_count + '" name="invoice[' + b2ch_count + '][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value">\
                </td>\
                <td>\
                    <label>EBN Number</label>\
                    <input type="text" autocomplete="nope" id="ebill_number' + b2ch_count + '" name="invoice[' + b2ch_count + '][ebill_number]" class="form-control text_size" placeholder="EBN Number">\
                </td>\
                <td>\
                    <label>EBN Expiry</label>\
                    <input type="date" id="ebill_expiry_date' + b2ch_count + '" name="invoice[' + b2ch_count + '][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date">\
                </td>\
            </tr>';
                b2ch_count++;
                $('#field_wrapper_b2cheavy').append(fieldHTML);
            }
        }
    });

    // $('#no_of_boxesb2b').on('input', function(e) {
    //     var no_of_rows=$(this).val();

    //     var b2bcount= parseFloat($('.b2b-table').find('table>tbody>tr:last').prop('id').split('customerebillb2b')[1])+1;

    //     if(no_of_rows> 0)
    //     {
    //         previous_rows=$('.b2b-table').find('table').length;
    //         if(no_of_rows < previous_rows)
    //         {
    //             for(l=previous_rows; l>=no_of_rows; l--) 
    //             {      
    //                 removedivB2B(b2bcount);
    //                 b2bcount--;
    //             }   
    //         }
    //         //add_row=no_of_rows - previous_rows; 
    //         for(m=previous_rows; m<no_of_rows; m++)
    //         {
    //             var fieldHTML ='<table class="table invoice-detail-table create-invoice com-create-sales-table b2b-table-row' + b2bcount + '">\
    //             <thead>\
    //                 <tr>\
    //                     <th class="bg-info text-white" style="width: 5%;"></th>\
    //                     <th class="bg-info text-white" style="width: 15%;"></th>\
    //                     <th class="bg-info text-white" style="width: 15%;"></th>\
    //                     <th class="bg-info text-white" style="width: 20%;"></th>\
    //                     <th class="bg-info text-white" style="width: 20%;"></th>\
    //                     <th class="bg-info text-white" style="width: 15%;"></th>\
    //                     <th class="bg-info text-white"></th>\
    //                     <th class="bg-info text-white"></th>\
    //                 </tr>\
    //             </thead>\
    //             <tbody id="field_wrapper_b2b" class="product_table_tbody">\
    //         <tr id="customerfieldb2b' + b2bcount + '">\
    //         <td rowspan="3" class="align-middle bg-gray-400 text-right">\
    //             <div class="verticaltext ">\
    //                 <b>Box </b>\
    //             </div>\
    //         </td>\
    //         <td>\
    //             <label>Product Description</label>\
    //             <input type="text" autocomplete="nope" id="product_name' + b2bcount + '" name="products[' + b2bcount + '][product_name]" required="" class="form-control text_size" placeholder="Box Name" value="">\
    //         </td>\
    //         <td>\
    //             <label>HSN Code</label>\
    //             <input type="text" autocomplete="nope" id="product_hsn_code' + b2bcount + '" name="products[' + b2bcount + '][product_hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="">\
    //         </td>\
    //         <td>\
    //             <label>LBH Unit / LBH</label>\
    //             <div class="input-group">\
    //                 <select id="product_lbh_unit' + b2bcount + '" name="products[' + b2bcount + '][product_lbh_unit]" required="" class="form-control text_size" style="width: 75px;">\
    //                     <option value="">Select</option>\
    //                     <option value="cm">cm</option>\
    //                     <option value="inch">inch</option>\
    //                 </select>\
    //                 <input type="text" autocomplete="nope" id="product_length' + b2bcount + '" name="products[' + b2bcount + '][product_length]" required="" class="form-control text_size" placeholder="L" value="" style="width: 60px;flex: inherit;">\
    //                 <input type="text" autocomplete="nope" id="product_breadth' + b2bcount + '" name="products[' + b2bcount + '][product_breadth]" required="" class="form-control text_size" placeholder="B" value="" style="width: 60px;flex: inherit;">\
    //                 <input type="text" autocomplete="nope" id="product_height' + b2bcount + '" name="products[' + b2bcount + '][product_height]" required="" class="form-control text_size" placeholder="H" value="" style="width: 60px;flex: inherit;">\
    //             </div>\
    //         </td>\
    //         <td>\
    //             <label>Weight Unit / Per Box</label>\
    //             <div class="input-group">\
    //                 <select id="product_weight_unit' + b2bcount + '" name="products[' + b2bcount + '][product_weight_unit]" required="" class="form-control text_size">\
    //                     <option value="">Select</option>\
    //                     <option value="gram">gram</option>\
    //                     <option value="kg">kg</option>\
    //                 </select>\
    //                 <input type="text" autocomplete="nope" id="product_weight' + b2bcount + '" name="products[' + b2bcount + '][product_weight]" required="" class="form-control text_size" placeholder="Weight" value="">\
    //             </div>\
    //         </td>\
    //         <td><label>No of Boxes</label><input type="text" id="product_qty' + b2bcount + '" name="products[' + b2bcount + '][product_qty]" required="" class="form-control text_size" placeholder="No of Boxes" value="1" style="width:75px;"></td>\
    //         <td style="text-align: center;">\
    //         <label style="display:block;">Action</label>\
    //             <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removedivB2B(' + b2bcount + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
    //     </tr>\
    //     </tbody></table>';
    //             b2bcount++;
    //             $('.b2b-table').append(fieldHTML);
    //         }


    //     }
    // });

    function removedivB2B(id) {

        $('.b2b-table-row' + id).remove();
        previous_rows = $('.b2b-table').find('table').length;
        //$('#customerebillb2b'+id).remove();
        $('#no_of_boxesb2b').val(previous_rows);

    }

    function removedivB2Cheavy(id) {
        $('#customerfieldb2cheavy' + id).remove();
        $('#customerebillb2cheavy' + id).remove();
        // previous_rows = $('#field_wrapper_b2cheavy').find('tr').length / 2;

        //Added BY simran Swati
        previous_rows = $('#no_of_boxesb2cheavy').val();
        previous_rows = previous_rows - 1;
        //======================

        $('#no_of_boxesb2cheavy').val(previous_rows);
    }

    $('body').on('input', '.update_price', function() {
        $('.is_compulsory').attr('required', false);
        var gt_total = 0;
        var amount = 0;
        $('#field_wrapperb2c').find('tr').each(function() {
            if ($(this).find('.qty').length > 0 || $(this).find('.price').length > 0) {
                var qty = $(this).find('.qty').val() == '' ? 1 : parseFloat($(this).find('.qty').val());
                var price = $(this).find('.price').val() == '' ? 0 : parseFloat($(this).find('.price').val());
                // var amount = (qty * price);
                var amount = (price);
                gt_total += amount;
            }
        });
        if (gt_total >= 50000) {
            $('.is_compulsory').attr('required', true);
        }

    });


    function save_data() {
        let is_success = false;
        $.ajax({
                url: '/form/save_order',
                type: 'post',
                data: $('#regForm').serialize(),
                async: false,
                datatype: 'JSON',
            })
            .done(function(data) {
                data = JSON.parse(data);

                if (data.response) {

                    $('#newcreateid').val(data.order_id);
                    $('#seller_id').val(data.warehouse_id);
                    $('.ship_type_option').show();
                    courier_data = data.data;
                    cargo_charges = JSON.parse(data.cargo_charges);

                    // alert(cargo_charges.plan);
                    console.log(courier_data);
                    var html = '';
                    html += '<div class="row">';
                    $.each(courier_data, function(key, value) {
                        var courier_id = courier_data[key].courier_id;
                        var code = courier_data[key].name;
                        var is_child_account = '<?= $is_child_account; ?>';
                        if (courier_data[key].charges > 0 && is_child_account == 0) {
                            var charges = '(&#x20B9;' + courier_data[key].charges + ')';
                        } else {
                            var charges = '';
                        }
                        business_type = $('input[name="business_type"]:checked').val().split('_')[0].toLowerCase();
                        // alert(courier_data[key].courier_order_type);
                        // alert(business_type);
                        if (courier_data[key].courier_order_type == business_type)
                            html += '<div class="col-lg-4"><label class=newbtn><div class="card mb-5"><input class="selct-b2b xb_type" name="xb_type" id="xb_type_option' + key + '" value="' + courier_id + '" type="radio"><div class="card-body px-3">';
                        if (courier_data[key].courier_order_type == 'b2ch')
                            html += '<div class="col-lg-4"><label class=newbtn><div class="card mb-5"><input class="selct-b2b xb_type" name="xb_type" id="xb_type_option' + key + '" value="' + courier_id + '" type="radio"><div class="card-body px-3">';

                        if (cargo_charges && is_child_account == 0) {
                            html += '<div class="row cargo-line pb-3">';
                        } else {
                            html += '<div class="row pb-3">';
                        }

                        html += '<div class="col-md-12 my-auto"><div class="check-icon"><i class="mdi mdi-check-all"></i></div><div class="media"><div class="avatar mr-3"><div class="avatar-title rounded-circle bg-danger"><i class="mdi mdi-package-variant-closed"></i></div></div><div class="media-body p-t-5"><h5 class="m-b-0">' + code + charges + '</h5><p class="m-0"><span>' + courier_data[key].courier_type + ' </span></p></div></div><span></span></div></div>';

                        if (cargo_charges && is_child_account == 0) {

                            if (cargo_charges.fuel_surcharge > 0) {
                                html += '<div class="row pt-3"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Fuel Surcharge</p><p class="text-right second-p">' + cargo_charges.fuel_surcharge + '</p></div></div></div>';
                            }
                            if (cargo_charges.docket_charges > 0) {
                                html += '<div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Docket Charges</p><p class="text-right second-p">' + cargo_charges.docket_charges + '</p></div></div></div>';
                            }
                            if (cargo_charges.weight_charges > 0) {
                                html += '<div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Weight Charges</p><p class="text-right second-p">' + cargo_charges.weight_charges + '</p></div></div></div>';
                            }
                            if (cargo_charges.fov > 0) {
                                html += '  <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Fov</p><p class="text-right second-p">' + cargo_charges.fov + '</p></div></div></div>';
                            }
                            if (cargo_charges.fod > 0) {
                                html += '<div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Fod</p><p class="text-right second-p">' + cargo_charges.fod + '</p></div></div></div>';
                            }
                            if (cargo_charges.green_tax > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Green Tax</p><p class="text-right second-p">' + cargo_charges.green_tax + '</p></div></div></div>';
                            }
                            if (cargo_charges.open_pickup_delivery > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Open Pickup Delivery</p><p class="text-right second-p">' + cargo_charges.open_pickup_delivery + '</p></div></div></div>';
                            }
                            if (cargo_charges.appointment_delivery_charges_per_docket > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Appointment Delivery Charges Per Docket</p><p class="text-right second-p">' + cargo_charges.appointment_delivery_charges_per_docket + '</p></div></div></div>';

                            }
                            if (cargo_charges.handling_of_shipment > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Handling Of Shipment</p><p class="text-right second-p">' + cargo_charges.handling_of_shipment + '</p></div></div></div>';
                            }
                            if (cargo_charges.gst_percentage > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Gst Percentage</p><p class="text-right second-p">' + cargo_charges.gst_percentage + '%</p></div></div></div>';
                            }
                            if (cargo_charges.base_freight > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Base Freight</p><p class="text-right second-p">' + cargo_charges.base_freight + '</p></div></div></div>';
                            }
                            if (cargo_charges.gst_charges > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Gst Charges</p><p class="text-right second-p">' + cargo_charges.gst_charges + '</p></div></div></div>';


                            }
                            if (cargo_charges.base_freight_total > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p"><b> Total Base Freight Charges</b></p><p class="text-right second-p"><b> ' + cargo_charges.base_freight_total + '</b></p></div></div></div>';
                            }

                            if (cargo_charges.oda_charges > 0) {
                                html += '<div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Oda Charges</p><p class="text-right second-p">' + cargo_charges.oda_charges + '</p></div></div></div>';
                            }
                            if (cargo_charges.oda_gst > 0) {
                                html += '<div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p">Oda Gst</p><p class="text-right second-p">' + cargo_charges.oda_gst + '</p></div></div></div>';
                            }
                            if (cargo_charges.oda_total > 0) {
                                html += '<div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p"><b> Oda Total</b></p><p class="text-right second-p"><b> ' + cargo_charges.oda_total + '</b></p></div></div></div>';
                            }
                            if (cargo_charges.total_charges_gst > 0) {
                                html += ' <div class="row"><div class="col-md-12"><div class="product-list d-flex justify-content-between "><p class="first-p"><b> Total Charges</b></p><p class="text-right second-p"><b> ' + cargo_charges.total_charges_gst + '</b></p></div></div></div>';
                            }
                        }
                        // end pricing loop 

                        html += '</div></div></label></div>';
                    });


                    html += '</div>';

                    $('.ship_type_option').html(html);
                    $('input[name="courier_get"]').val(1);
                    is_success = false;
                } else {
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data.message + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    is_success = false;
                }
            });

        return is_success;

    }
    $('select[name="payment_method"]').change(function() {
        $('#optionsRadios3').prop('disabled', false);
        $('#optionsRadios3').parent().parent().parent().show();
        if ($(this).val() == 'COD') {
            $('#optionsRadios3').prop('disabled', true);
            $('#optionsRadios3').parent().parent().parent().hide();
            $(".collectible_amount_boxes").prop("readonly", false);
        } else {
            $(".collectible_amount_boxes").prop("readonly", true);
        }
    });
    $('input[name="business_type"]').change(function() {
        var value = $('input[name="business_type"]:checked').val();
        var msp_box = $('#optionsRadios2').prop('checked');
        $('.B2C_section, .B2CH, .B2B_section').hide();
        $('.B2C_section, .B2CH, .B2B_section').find('input, select').attr('disabled', true);
        if (value == 'B2C_section' && (msp_box)) {
            $('.B2CH').show().find('input, select').attr('disabled', false);
        } else if (value == 'B2C_section') {
            $("#optionsRadios2").prop('checked', false);
            $('.B2C_section').show().find('input, select').attr('disabled', false);
        } else {
            $("#optionsRadios2").prop('checked', false);
            $('.B2B_section').show().find('input, select').attr('disabled', false);
        }

    });

    function ship_data() {
        let is_success = false;
        order_id = $('#newcreateid').val();
        courier_id = $('input[name="xb_type"]:checked').val();
        if (courier_id == '' || typeof courier_id === "undefined") {
            $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">Please Select Courier <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
            $("html, body").animate({
                scrollTop: 5
            }, "slow");
            return false;
        }
        warehouse_id = $('#seller_id').val();
        $.ajax({
                url: 'form/ship',
                type: 'post',
                data: {
                    'order_id': order_id,
                    'courier_id': courier_id,
                    'warehouse_id': warehouse_id
                },
                async: false,
                datatype: 'JSON',
            })
            .done(function(data) {
                data = JSON.parse(data);
                console.log(data.response);
                if (data.response) {
                    $('input[name="is_ship"]').val(1);
                    $('#gs_shipping_id').val(data.shipping_id);

                    if (data.shipment.updated_charges > 0) {
                        $('#gs_shipping_charges').val(data.shipment.updated_charges).prop('readonly', true);
                    } else {
                        $('#gs_shipping_charges').val(data.shipment.updated_charges_value).prop('readonly', false);
                    }
                    $('#gs_total_fees').val(data.shipment.total_fees);
                    get_order_summary(data.shipment);


                    is_success = data.response;
                } else {
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data.message + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    is_success = false;
                }
            });
        return is_success;
    }

    function check_pincodes_availability() {
        let is_success = false;
        $.ajax({
                url: 'form/check_pincodes_availability',
                type: 'post',
                data: $('#regForm').serialize(),
                async: false,
                datatype: 'JSON',
            })
            .done(function(data) {
                data = JSON.parse(data);
                if (data.response) {
                    is_success = data.response;
                } else {
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data.message + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    is_success = false;
                }
            });
        return is_success;
    }

    function get_order_summary(shipping) {
        shipping = JSON.parse(JSON.stringify(shipping).replace(/\:null/gi, "\:\"\""));

        //let is_success= false;
        // order_id=$('#newcreateid').val();
        // courier_id=$('input[name="xb_type"]:checked').val();
        // warehouse_id=$('#seller_id').val();
        // $.ajax({
        //     url: 'form/get_order_summary',
        //     type: 'post',
        //     data: $('#regForm').serialize(),
        //     async: false,
        //     datatype:'JSON',
        // })
        // .done(function(data)
        // {
        //    $('.order_summary').html(data);
        //});
        var is_business_type = $('input[name="business_type"]:checked').val();

        var msp_box = $('#optionsRadios2').prop('checked');

        var item = '';
        if (is_business_type == 'B2C_section' && (msp_box == false)) {
            business_type = 'B2C';
            invoices = shipping.invoices;
            item += '<div class="table-responsive">\
                <table class="table table-bordered summery-table">\
                    <thead>\
                    <tr>\
                        <th>Item Name</th>\
                        <th>Item Quantity</th>\
                        <th>Total Amount</th>\
                        <th>Item SKU</th>\
                    </tr>\
                    </thead>\
                    <tbody>';
            $.each(shipping.products, function(key, p) {

                item += "<tr>";
                item += "<td>" + p.product_name + "</td>";
                item += "<td>" + p.product_qty + "</td>";
                item += "<td>" + p.product_price + "</td>"
                item += "<td>" + p.product_sku + "</td>";
                item += "</tr>";
            });
            item += '</tbody></table></div>';
            item += '<div class="table-responsive">\
                <table class="table table-bordered summery-table">\
                    <thead>\
                    <tr>\
                        <th>Weight</th>\
                        <th>Length</th>\
                        <th>Breadth</th>\
                        <th>Height</th>\
                    </tr>\
                    </thead>\
                    <tbody>';
            item += "<tr>";
            item += "<td>" + shipping.order.package_weight + "</li>";
            item += "<td>" + shipping.order.package_length + "</li>";
            item += "<td>" + shipping.order.package_breadth + "</li>";
            item += "<td>" + shipping.order.package_height + "</li>";
            item += "</tr></tbody></table></div>";
            if (invoices.length > 0) {
                item += '<div class="table-responsive">\
                    <table class="table table-bordered summery-table">\
                        <thead>\
                        <tr>\
                            <th>Invoice Number</th>\
                            <th>Invoice Date</th>\
                            <th>EBN Number</th>\
                            <th>EBN Expiry</th>\
                        </tr>\
                        </thead>\
                        <tbody>';
                $.each(shipping.invoices, function(k, p) {
                    item += "<tr>";

                    item += "<td>" + invoices[k].invoice_number + "</td>";
                    item += "<td> " + invoices[k].invoice_date + "</td>";
                    item += "<td>" + invoices[k].ebill_number + "</td>";
                    item += "<td>" + invoices[k].ebill_expiry_date + "</td>";
                    item += "</tr>";
                });
                item += "</tbody></table></div>";
            }

        } else if (is_business_type == 'B2C_section' && (msp_box == true)) {

            business_type = 'B2C Heavy';
            //$('#gs_business_type').val(business_type);

            $(".bill_generate").css("display", "none");

            $("#order_booked").show();
            $("#receipt").hide();

            invoices = shipping.invoices;
            item += '<div class="table-responsive">\
                <table class="table table-bordered summery-table">\
                    <thead>\
                    <tr>\
                        <th>Item Name</th>\
                        <th>Item Quantity</th>\
                        <th>Total Amount</th>\
                        <th>Item SKU</th>\
                        <th>Weight</th>\
                        <th>Length</th>\
                        <th>Breadth</th>\
                        <th>Height</th>\
                    </tr>\
                    </thead>\
                    <tbody>';
            $.each(shipping.products, function(key, p) {

                item += "<tr>";
                item += "<td>" + p.product_name + "</td>";
                item += "<td>" + p.product_qty + "</td>";
                item += "<td>" + p.product_price + "</td>"
                item += "<td>" + p.product_sku + "</td>";
                item += "<td>" + p.product_weight + "</td>";
                item += "<td>" + p.product_length + "</td>";
                item += "<td>" + p.product_breadth + "</td>";
                item += "<td>" + p.product_height + "</td>";
                item += "</tr>";
            });
            item += '</tbody></table></div>';
            // item += '<div class="table-responsive">\
            //     <table class="table table-bordered summery-table">\
            //         <thead>\
            //         <tr>\
            //             <th>Weight</th>\
            //             <th>Length</th>\
            //             <th>Breadth</th>\
            //             <th>Height</th>\
            //         </tr>\
            //         </thead>\
            //         <tbody>';
            // item += "<tr>";
            // item += "<td>" + shipping.order.package_weight + "</li>";
            // item += "<td>" + shipping.order.package_length + "</li>";
            // item += "<td>" + shipping.order.package_breadth + "</li>";
            // item += "<td>" + shipping.order.package_height + "</li>";
            // item += "</tr></tbody></table></div>";
            if (invoices.length > 0) {
                item += '<div class="table-responsive">\
                    <table class="table table-bordered summery-table">\
                        <thead>\
                        <tr>\
                            <th>Invoice Number</th>\
                            <th>Invoice Date</th>\
                            <th>EBN Number</th>\
                            <th>EBN Expiry</th>\
                        </tr>\
                        </thead>\
                        <tbody>';
                $.each(shipping.invoices, function(k, p) {
                    item += "<tr>";

                    item += "<td>" + invoices[k].invoice_number + "</td>";
                    item += "<td> " + invoices[k].invoice_date + "</td>";
                    item += "<td>" + invoices[k].ebill_number + "</td>";
                    item += "<td>" + invoices[k].ebill_expiry_date + "</td>";
                    item += "</tr>";
                });
                item += "</tbody></table></div>";
            }
        }

        // else if (is_business_type == 'B2CH') {
        //     business_type = 'B2C Heavy';
        //     invoice = shipping.invoices;
        //     console.log(invoice);
        //     item += '<div class="table-responsive">\
        //         <table class="table table-bordered summery-table">\
        //             <thead>\
        //             <tr>\
        //                 <th>Item Name</th>\
        //                 <th>HSN Code</th>\
        //                 <th>LBH Unit / LBH</th>\
        //                 <th>Weight Unit / Per Box</th>\
        //                 <th>No of Boxes</th>\
        //                 <th>Invoice Number</th>\
        //                 <th>Invoice Date</th>\
        //                 <th>Invoice Amount</th>\
        //                 <th>EBN Number</th>\
        //                 <th>EBN Expiry</th>\
        //             </tr>\
        //             </thead>\
        //             <tbody>';
        //     $.each(shipping.products, function(k, p) {
        //         item += "<tr>";
        //         item += "<td>" + p.product_name + "</td>";
        //         item += "<td>" + p.product_hsn_code + "</td>";

        //         item += "<td> " + p.product_length + "/" + p.product_breadth + "/" + p.product_height + " " + p.product_lbh_unit + "</td>";

        //         item += "<td>" + p.product_weight + " " + p.product_weight_unit + "</td>";
        //         item += "<td>" + invoice[k].invoice_number + "</td>";
        //         item += "<td> " + invoice[k].invoice_date + "</td>";
        //         item += "<td>" + invoice[k].invoice_value + "</td>";
        //         item += "<td>" + invoice[k].ebill_number + "</td>";
        //         item += "<td>" + invoice[k].ebill_expiry_date + "</td>";
        //         item += "</tr>";
        //     });
        //     item += "</tbody></table></div>";
        // } 
        else {
            business_type = 'B2B';
            invoices = shipping.invoices;

            item += '<div class="table-responsive">\
                <table class="table table-bordered summery-table">\
                    <thead>\
                    <tr>\
                        <th>Item Name</th>\
                        <th>HSN Code</th>\
                         <th>LBH Unit / LBH</th>\
                         <th>Weight Unit / Per Box</th>\
                    </tr>\
                    </thead>\
                    <tbody>';
            $.each(shipping.products, function(k, p) {
                item += "<tr>";
                item += "<td>" + p.product_name + "</td>";
                item += "<td>" + p.product_hsn_code + "</td>";
                item += "<td>" + p.product_length + "/" + p.product_breadth + "/" + p.product_height + " " + p.product_lbh_unit + "</td>";
                item += "<td>" + p.product_weight + " gram</td>";
                // item += "<td>" + p.product_weight + " " + p.product_weight_unit + "</td>";
                item += "</tr>";
            });
            item += '</tbody></table></div>';

            if (invoices.length > 0) {
                item += '<div class="table-responsive">\
                    <table class="table table-bordered summery-table">\
                        <thead>\
                        <tr>\
                        <th>Invoice Number</th>\
                         <th>Invoice Date</th>\
                          <th>Invoice Amount</th>\
                          <th>EBN Number</th>\
                          <th>EBN Expiry</th>\
                        </tr>\
                        </thead>\
                        <tbody>';
                $.each(shipping.invoices, function(k, p) {
                    item += "<tr>";

                    item += "<td>" + invoices[k].invoice_number + "</td>";
                    item += "<td>" + invoices[k].invoice_date + "</td>";
                    item += "<td>" + invoices[k].invoice_value + "</td>";
                    item += "<td>" + invoices[k].ebill_number + "</td>";
                    item += "<td>" + invoices[k].ebill_expiry_date + "</td>";
                    item += "</tr>";
                });
                item += "</tbody></table></div>";
            }


            // item += '<div class="table-responsive">\
            //             <table class="table table-bordered summery-table">\
            //                 <thead>\
            //                 <tr>\
            //                     <th>Item Name</th>\
            //                     <th>HSN Code</th>\
            //                     <th>LBH Unit / LBH</th>\
            //                     <th>Weight Unit / Per Box</th>\
            //                     <th>Invoice Number</th>\
            //                     <th>Invoice Date</th>\
            //                     <th>Invoice Amount</th>\
            //                     <th>EBN Number</th>\
            //                     <th>EBN Expiry</th>\
            //                 </tr>\
            //                 </thead>\
            //                 <tbody>';
            //     $.each(shipping.products, function(k, p) {
            //         item +="<tr>";
            //         item +="<td>" + p.product_name + "</td>";
            //         item +="<td>"+ p.product_hsn_code + "</td>";

            //         item +="<td>"+ p.product_length + "/" + p.product_breadth + "/" + p.product_height +" "+p.product_lbh_unit +"</td>";

            //         item +="<td>"+ p.product_weight +" "+ p.product_weight_unit + "</td>";
            //         item +="<td>" + invoice[k].invoice_number  + "</td>";
            //         item +="<td>" + invoice[k].invoice_date + "</td>";
            //         item +="<td>" + invoice[k].invoice_value + "</td>";
            //         item +="<td>" + invoice[k].ebill_number + "</td>";
            //         item +="<td>"+ invoice[k].ebill_expiry_date +"</td>";
            //         item +="</tr>";
            //     }); 
            //     item +="</tbody></table></div>"; 
        }
        var invoice_details = '';
        if (shipping.order.invoice_value > 0 || shipping.order.no_of_boxes > 0) {
            invoice_details = '<div class="card-header">\
                    <h5 class="m-b-0">  Invoices Details </h5>\
                </div>\
                <div class="card-body summary-box">\
                    <ul>\
                        <li>Total Shipment Declared Value:\
                            <span>' + shipping.order.invoice_value + '</span></li>\
                        <li>Number of Items: <span>' + shipping.order.no_of_boxes + '</span></li>\
                    </ul>\
                </div>';
        }

        var data = '';
        data = '<div class="col-md-12">\
    <div class="row">\
        <div class="col-lg-4">\
            <div class="card mb-2">\
                <div class="card-header">\
                <h5 class="m-b-0">\
                    Order Information\
                </h5>\
                </div>\
                <div class="card-body summary-box">\
                    <ul>\
                        <li>Order ID : <span>' + shipping.order_id + '</span> </li>\
                        <li>Order Type: <span>' + shipping.order.order_payment_type + '</span></li>\
                    </ul>\
                </div>\
            </div>\
        </div>\
        <div class="col-lg-4">\
            <div class="card m-b-30">\
                <div class="card-header">\
                    <h5 class="m-b-0"> Consignee Information</h5>\
                </div>\
                <div class="card-body summary-box">\
                    <ul>\
                        <li>Name: <span>' + shipping.order.shipping_fname + '</span></li>\
                        <li>Phone: <span>' + shipping.order.shipping_phone + '</span></li>\
                        <li>Pincode: <span>' + shipping.order.shipping_zip + '</span></li>\
                        <li>City: <span>' + shipping.order.shipping_city + '</span></li>\
                        <li>State: <span>' + shipping.order.shipping_state + '</span></li>\
                        <li>Address: <span>' + shipping.order.shipping_address + '</span></li>\
                    </ul>\
                    <h6>' + business_type + '</h6>\
                </div>' + invoice_details + '</div>\
        </div>\
        <div class="col-md-4">\
            <div class="card m-b-30">\
            <div class="card-header">\
                <h5 class="m-b-0">\
                    Consignor Information\
                </h5>\
            </div>\
            <div class="card-body summary-box">\
                    <ul>\
                        <li>Consignor Name: <span>' + shipping.consigner.fname + '</span></li>\
                        <li>Phone: <span>' + shipping.consigner.phone + '</span></li>\
                        <li>Pincode: <span>' + shipping.consigner.zip + '</span></li>\
                        <li>City: <span>' + shipping.consigner.city + '</span></li>\
                        <li>State: <span>' + shipping.consigner.state + '</span></li>\
                        <li>Consignor Address: <span>' + shipping.consigner.address_1 + '</span> </li>\
                    </ul>\
                </div></div>\
        </div>\
        <div class="col-lg-12">\
            <div class="card m-b-30">\
                <div class="card-header">\
                    <h5 class="m-b-0">Item Details </h5>\
                </div>\
                <div class="card-body summary-box">' + item + '</div>\
            </div>\
        </div>\
    </div>\
</div>';
        $('.order_summary').html(data);
    }

    function generate_receipt() {
        let is_success = false;
        var is_child_account = '<?= $is_child_account; ?>';
        // alert(is_child_account);
        $.ajax({
                url: 'form/updateChargesFranchisee',
                type: 'post',
                data: $('#regForm').serialize(),
                async: false,
                datatype: 'JSON',
            })
            .done(function(data) {
                data = JSON.parse(data);

                if (data.response) {
                    is_success = data.response;
                    $('#gs_shipping_charges').prop('readonly', true);
                    var msp_box = $('#optionsRadios2').prop('checked');
                    let url = 'shipping/all';
                    if ($('input[name="business_type"]:checked').val() == 'B2B_section') {

                        url = 'shipping/cargo';
                    } else if ($('input[name="business_type"]:checked').val() == 'B2C_section' && msp_box == true) {
                        url = 'shipping/b2ch';
                    }

                    if (is_child_account > 0 && (data.order_type == 'ecom' && data.business_type == 'b2c')) {
                        window.location.href = url;
                    } else {
                        window.open(data.pdf, '_blank');
                        window.location.href = url;
                    }


                } else {
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data.message + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    is_success = false;
                }
            });
        return is_success;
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

            } else {
                //$('seller_id, #seller_name, #seller_city, #seller_state, #seller_pincode, #seller_address, #seller_id').val('');
                $('#seller_city').val(getData.city);
                $('#seller_state').val(getData.state.toLowerCase());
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
                $('#seller_pincode').val("<?= $cargo_sellers->zip ?? ''; ?>");
                $('#seller_address').val(<?= json_encode($cargo_sellers->address_1) ?? ''; ?>);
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

    $('#no_of_invoicesb2b').on('input', function(e) {
        var no_of_rows = $(this).val();

        var b2bcount = parseFloat($('#field_wrapper_b2b_invoice').find('tr:last').prop('id').split('invoice-b2b-')[1]) + 1;

        if (no_of_rows > 0) {
            previous_rows = $('#field_wrapper_b2b_invoice').find('tr').length;
            if (no_of_rows < previous_rows) {
                for (l = previous_rows; l >= no_of_rows; l--) {
                    $('#invoice-b2b-' + b2bcount).remove();
                    b2bcount--;
                }
            }
            //add_row=no_of_rows - previous_rows; 
            for (m = previous_rows; m < no_of_rows; m++) {
                var fieldHTML = '<tr id="invoice-b2b-' + b2bcount + '">\
                <td >\
                    <input type="text" autocomplete="nope" id="invoice_number' + b2bcount + '" name="invoice[' + b2bcount + '][invoice_number]" required="" class="form-control text_size" placeholder="Invoice Number" value="">\
                </td>\
                <td>\
                    <input type="date" id="invoice_date' + b2bcount + '" name="invoice[' + b2bcount + '][invoice_date]" required="" class="form-control text_size" placeholder="Invoice Date" value="">\
                </td>\
                <td>\
                    <input type="text" autocomplete="nope" id="invoice_value' + b2bcount + '" name="invoice[' + b2bcount + '][invoice_value]" required="" class="form-control text_size" placeholder="Invoice Value" value="">\
                </td>\
                <td>\
                    <input type="text" autocomplete="nope" id="ebill_number' + b2bcount + '" name="invoice[' + b2bcount + '][ebill_number]" class="form-control text_size" placeholder="EBN Number" value="">\
                </td>\
                <td colspan="2">\
                    <input type="date" id="ebill_expiry_date' + b2bcount + '" name="invoice[' + b2bcount + '][ebill_expiry_date]" class="form-control text_size" placeholder="EBN Expiry Date" value="">\
                </td>\
            </tr></tr>';
                b2bcount++;
                $('#field_wrapper_b2b_invoice').append(fieldHTML);
            }
        }
    });

    <?php if ($is_child_account > 0) { ?>
        $(document).ready(function() {
            var child_id = '<?= $child_id; ?>';
            $('.serchable-input').val(child_id).trigger('change');
            $('.serchable-input').select2("enable", false)
        });
    <?php } ?>




    function hub_city_new(val) {
        $('.hub_addresss').attr('data-original-title', "Foo").tooltip('hide');
        var city = val;
        $.ajax({
            type: 'POST',
            url: "form/getHubDetails", //file which read zip code excel file
            data: {
                'city': city
            },
            dataType: 'json',
            success: function(response) {
                $('#hub_details').find('option').not(':first').remove();
                $.each(response, function(index, data) {
                    $('#hub_details').append('<option value="' + data['hubid'] + '">' + data['hubid'] + ' (' + data['hubname'] + ')</option>');


                });
            },
        });
    }
    $('.hub_addresss').removeAttr('data-original-title');
    function hub_centerDetails(center_id) {
       var center_id = center_id
       
        if(center_id !=''){
        $.ajax({
            type: 'POST',
            url: "form/getHubDetails", //file which read zip code excel file
            data: {
                'center_id': center_id
            },
            dataType: 'json',
            success: function(response) {
                $('.hub_addresss').attr('data-original-title', "hide").tooltip('hide');
                $.each(response, function(index, data) {

             $(".hub_addresss").hover(function(){
            $(this).attr('data-original-title', '' + data["hubaddress"] + '').tooltip('show');
              }, function(){
                $(this).removeAttr('data-original-title',"");
            $(this).attr('data-original-title', "").tooltip('hide');
            });
 
             });
            },
        });
    }
    }


  
</script>