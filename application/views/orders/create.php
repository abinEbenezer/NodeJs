<form method="post" action="<?= current_url(); ?>" autocomplete="off">
    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Order Information
                    </h5>
                </div>

                <div class="card-body ">
                    <div class="form-group">
                        <label>Order ID</label>
                        <input type="text" required="" class="form-control" name="order_id" placeholder="Order Id" value="<?= set_value('order_id', !empty($order->order_id) ? $order->order_id . (($clone) ? '-Copy' : '') : time()); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Order Type</label>
                        <select id="paymenttype" required="" name="payment_method" class="form-control" onchange="get_order_type(this.value)">
                            <?php
                            $pay_selected = strtolower(set_value('payment_method', !empty($order->order_payment_type) ? $order->order_payment_type : ''));
                            ?>
                            <option <?php if ($pay_selected == 'cod') { ?> selected="" <?php } ?> value="COD">Cash on Delivery</option>
                            <option <?php if ($pay_selected == 'prepaid') { ?> selected="" <?php } ?> value="prepaid">Prepaid</option>
                        </select>
                    </div>
                </div>

            </div>
            <!--                    <div class="card m-b-30">
                                    <div class="card-body ">
                                        <div class="form-group">
                                            <label>Warehouse Address</label>
                                            <input type="text"  class="form-control" value="Get in db" disabled />
                                        </div>
                                    </div>
                                </div>-->
        </div>
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Shipping Information
                    </h5>
                </div>
                <div class="card-body ">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" name="name" required="" class="form-control" placeholder="Customer Name" value="<?= set_value('name', !empty($order->shipping_fname) ? $order->shipping_fname . ' ' . $order->shipping_lname : '') ?>" />
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>Address</label>
                            <textarea class="form-control" required="" name="address_1" placeholder="Shipping Address"><?= set_value('address_1', !empty($order->shipping_address) ? $order->shipping_address : '') ?></textarea>
                        </div>
                        <div class="form-group col-sm-6">
                            <label>Address 2 (Optional)</label>
                            <textarea class="form-control" name="address_2" placeholder="Address 2"><?= set_value('address_2', !empty($order->shipping_address_2) ? $order->shipping_address_2 : '') ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>Pin Code</label>
                            <input type="text" name="pincode" id="pincode" required="" class="form-control" placeholder="Pin Code" value="<?= set_value('pincode', !empty($order->shipping_zip) ? $order->shipping_zip : '') ?>" />
                            <span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>City</label>
                            <input type="text" name="city" id="getcity" required="" class="form-control" placeholder="City" value="<?= set_value('city', !empty($order->shipping_city) ? $order->shipping_city : '') ?>" />
                        </div>
                        <div class="form-group col-sm-6">
                            <label>State</label>
                            <input type="text" name="state" id="getstate" required="" class="form-control" placeholder="State" value="<?= set_value('state', !empty($order->shipping_state) ? $order->shipping_state : '') ?>" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>Phone</label>
                            <input type="text" name="phone" required="" class="form-control" placeholder="Phone" value="<?= set_value('phone', !empty($order->shipping_phone) ? $order->shipping_phone : '') ?>" />
                        </div>
                        <div class="form-group col-sm-6">
                            <label>Alternate Phone</label>
                            <input type="text" name="alt_phone" class="form-control" placeholder="Alternate Phone" value="<?= set_value('alt_phone', !empty($order->alternate_phone) ? $order->alternate_phone : '') ?>" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Total Amount(Rs)</th>
                                    <th>SKU (Optional)</th>
                                    <th>Add More</th>
                                </tr>
                            </thead>
                            <tbody id="field_wrapper" class="product_table_tbody">
                                <?php
                                $k = 0;
                                if (!empty($product)) {

                                    foreach ($product as $details) {
                                        $details = (object) $details;
                                ?>
                                        <tr id="customerfield<?php echo $k; ?>">
                                            <td>
                                                <input type="text" id="perproduct_ids<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="Product Name" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="products[<?= $k; ?>][product_qty]" id="basic_unit<?php echo $k; ?>" class="form-control" required="" value="<?= set_value('product_qty', !empty($details->product_qty) ? $details->product_qty : '1') ?>">
                                            </td>
                                            <td>
                                                <input type="text" id="productrate<?php echo $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control" placeholder="Amount" value="<?= set_value('product_price', !empty($details->product_price) ? $details->product_price : '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" id="productsku<?php echo $k; ?>" name="products[<?= $k; ?>][product_sku]" class="form-control" placeholder="SKU" value="<?= set_value('product_sku', !empty($details->product_sku) ? $details->product_sku : '') ?>">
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
                                            <input type="text" id="perproduct_ids0" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="Product Name" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                        </td>
                                        <td>
                                            <input type="text" name="products[<?= $k; ?>][product_qty]" id="basic_unit0" class="form-control" required="" value="<?= set_value("products[{$k}][product_qty]", '') ?>">
                                        </td>
                                        <td>
                                            <input type="text" id="productrate0" name="products[<?= $k; ?>][product_price]" required="" class="form-control" placeholder="Amount" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                        </td>
                                        <td>
                                            <input type="text" id="productsku0" name="products[<?= $k; ?>][product_sku]" class="form-control" placeholder="SKU" value="<?= set_value("products[{$k}][product_sku]", '') ?>">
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
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-body">
                    <table class="table-responsive">
                        <tbody>

                            <tr>
                                <th style="margin-top: 7px;display: block;">Weight*</th>
                                <td>
                                    <div class="input-group">
                                        <input type="text" name="weight" class="form-control" placeholder="in grams" value="<?= set_value('weight', !empty($order->package_weight) ? $order->package_weight : '') ?>">
                                    </div>
                                    <p>eg: 500, 300</p>
                                </td>
                            </tr>
                            <tr>
                                <th style="margin-top: 7px;display: block;">Dimensions*</th>
                                <td>
                                    <div class="input-group">
                                        <input type="text" name="length" class="form-control" placeholder="CM" value="<?= set_value('length', !empty($order->package_length) ? $order->package_length : '') ?>">
                                        <input type="text" name="height" class="form-control" placeholder="CM" value="<?= set_value('height', !empty($order->package_height) ? $order->package_height : '') ?>">
                                        <input type="text" name="breadth" class="form-control" placeholder="CM" value="<?= set_value('breadth', !empty($order->package_breadth) ? $order->package_breadth : '') ?>">
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="form-group col-sm-6">
                        <label>Shipping Charges</label>
                        <input type="text" name="shipping_charges" required="" class="form-control" placeholder="Shipping Charges" value="<?= set_value('shipping_charges', !empty($order->shipping_charges) ? $order->shipping_charges : '0') ?>" />
                    </div>
                    <div class="form-group col-sm-6">
                        <label>COD Charges</label>
                        <input type="text" name="cod_charges" required="" class="form-control" placeholder="COD Charges" value="<?= set_value('cod_charges', !empty($order->cod_charges) ? $order->cod_charges : '0') ?>" />
                    </div>
                    <div class="form-group col-sm-6">
                        <label>Discount</label>
                        <input type="text" name="discount" required="" class="form-control" placeholder="Discount Applied" value="<?= set_value('discount', !empty($order->discount) ? $order->discount : '0') ?>" />
                    </div>
                    <?php if(!empty($order->id)){ ?>
                    <div class="form-group col-sm-6">
                        <label>Collectable Amount</label>
                        <input type="number" name="collectable_amount" class="form-control text_size collectable_amount" placeholder="Total Amount" value="<?= set_value('collectable_amount', !empty($order->collectable_amount) ? $order->collectable_amount : '0') ?>" <?php if($order->order_payment_type=='prepaid'){ echo "readonly";}else{} ?>>


                    </div>
                    <?php } ?>
                    <button type="submit" name="submit" class="btn btn-primary">Save</button>&nbsp;
                    <a href="<?= !empty($order->id) ? 'orders/view/' . $order->id : 'orders/all'; ?>" name="cancel" class="btn btn-danger">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
<script type="text/javascript">
$("#pincode").change(function(){
    var pincode = $('#pincode').val();
    document.getElementById('errormsg').innerHTML = "";
    if(pincode == "")
    {
        $('#getcity').val('');
        $('#getstate').val('');
    }
    else
    {
        $.ajax({
        type: 'POST',
        url: "orders/getcitystate", //file which read zip code excel file
        data: { 'pincode' : pincode },
        success: function(data){
            if(data == ''){
                $('#getcity').val('');
                $('#getstate').val('');
                document.getElementById('errormsg').innerHTML = "Pincode not available";
			    $('#pincode').focus();
			    return false;
            }
            else{
                var getData = $.parseJSON(data);
                $('#getcity').val(getData.district);
                $('#getstate').val(getData.state);
            }
        },
        });
    }
})
    
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var addButton = $('#addmorefields');
        var wrapper = $('#field_wrapper');
        var x = <?= $k; ?>;
        $(addButton).click(function() {
            var fieldHTML = '<tr id="customerfield' + x + '">\
<td>\
<input type="text" id="perproduct_ids' + x + '"  name="products[' + x + '][product_name]" required="" class="form-control" placeholder="Product Name">\
</td>\
<td>\
<input type="text" name="products[' + x + '][product_qty]" id="basic_unit' + x + '" class="form-control"  required="" value="1">\
</td>\
<td>\
<input type="text" id="productrate' + x + '" name="products[' + x + '][product_price]" required="" class="form-control" placeholder="Amount">\
</td>\
<td>\
<input type="text" id="productsku' + x + '" name="products[' + x + '][product_sku]" class="form-control" placeholder="SKU">\
</td>\
<td>\
<a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
</tr>';
            x++;
            $(wrapper).append(fieldHTML);
            $('.js-example-data-array').select2();
        });
    });

    function removediv(id) {
        var element = document.getElementById("customerfield" + id);
        element.parentNode.removeChild(element);
    }

    function get_order_type(id){
      
       if(id=='prepaid'){
        $('.collectable_amount').val('0');
        $('.collectable_amount').attr('readonly', true);
    }
      else{
             
                $('.collectable_amount').val('<?= isset($order->collectable_amount)? $order->collectable_amount : 0; ?>'); 
                $(".collectable_amount").attr("readonly", false);
            }

        }

</script>