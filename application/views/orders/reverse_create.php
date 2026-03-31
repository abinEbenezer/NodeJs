<style>
.lines {
    position: relative;
    font-size: 20px;
    font-family: sans-serif;
    margin-bottom: 20px;
    border-top: 3px solid rebeccapurple;
    margin-top: 20px;
}

.lines:before{
    content: attr(data-text);
    background-color: #fff;
    position: absolute;
    text-align: center;
    left: 55%;
    width: 150px;
    margin-left: -110px;
    padding: 5px;
    top: -20px;
}
.lines2 {
    position: relative;
    font-size: 20px;
    font-family: sans-serif;
    margin-bottom: 20px;
    border-top: 3px solid rebeccapurple;
    margin-top: 20px;
}

.lines2:before{
    content: attr(data-text);
    background-color: #fff;
    position: absolute;
    text-align: center;
    left: 47%;
    width: 250px;
    margin-left: -110px;
    padding: 5px;
    top: -20px;
}
</style>
<form method="post" action="<?= current_url(); ?>" autocomplete="off" enctype="multipart/form-data">
    <div class="row">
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
                            <input type="text" name="alternate_phone" class="form-control" placeholder="Phone" value="<?= set_value('alternate_phone', !empty($order->alternate_phone) ? $order->alternate_phone : '') ?>" />
                        </div>
                    </div>
                    <div class="lines2" data-text="Product Reference Image"></div><br>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="input-group mb-3">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="product_img_1" id="firstimgupload">
                                    <input type="hidden" name="uploadedimage" value="<?= set_value('product_img_1', !empty($product->product_img_1) ? $product->product_img_1 : ''); ?>" id="uploadedfirstimg">
                                    <label class="custom-file-label">Image 1</label>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="product_img_2" id="secondimgupload">
                                    <input type="hidden" name="uploadedimage_2" value="<?= set_value('product_img_2', !empty($product->product_img_2) ? $product->product_img_2 : ''); ?>" id="uploadedsecondimg">
                                    <label class="custom-file-label">Image 2</label>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="product_img_3" id="thirdimgupload">
                                    <input type="hidden" name="uploadedimage_3" value="<?= set_value('product_img_3', !empty($product->product_img_3) ? $product->product_img_3 : ''); ?>" id="uploadedthirdimg">
                                    <label class="custom-file-label">Image 3</label>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="product_img_4" id="fourthimgupload">
                                    <input type="hidden" name="uploadedimage_4" value="<?= set_value('product_img_4', !empty($product->product_img_4) ? $product->product_img_4 : ''); ?>" id="uploadedfourthimg">
                                    <label class="custom-file-label">Image 4</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <div class="avatar avatar-xl" id="firstimage">
                                <img class="avatar-img rounded" src="<?= set_value('product_img_1', !empty($product->product_img_1) ? $product->product_img_1 : 'assets/order_product/no-img.png'); ?>" id="uploadedfirstimg_preview">
                                </div>
                                <div class="avatar avatar-xl" id="secondimage">
                                <img class="avatar-img rounded" src="<?= set_value('product_img_2', !empty($product->product_img_2) ? $product->product_img_2 : 'assets/order_product/no-img.png'); ?>" id="uploadedsecondimg_preview">
                                </div>
                            </div>
                            <div style="margin-top: 20px;">
                                <div class="avatar avatar-xl" id="thirdimage">
                                <img class="avatar-img rounded" src="<?= set_value('product_img_3', !empty($product->product_img_3) ? $product->product_img_3 : 'assets/order_product/no-img.png'); ?>" id="uploadedthirdimg_preview">
                                </div>
                                <div class="avatar avatar-xl" id="fourthimage">
                                <img class="avatar-img rounded" src="<?= set_value('product_img_4', !empty($product->product_img_4) ? $product->product_img_4 : 'assets/order_product/no-img.png'); ?>" id="uploadedfourthimg_preview">
                                </div>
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
                        Order Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-sm-6 input-group">
                            <label style="width: 90%;">Order Type</label>
                            <div class="input-group-append" style="height: 36px;">
                                <span class="input-group-text bg-gray-400">R-</span>
                            </div>
                            <input type="text" required="" class="form-control" name="order_id" placeholder="Order Id" value="<?= set_value('order_id', !empty($order->order_id) ? $order->order_id . (($clone) ? '-Copy' : '') : time()); ?>" >
                        </div>

                        <div class="form-group col-sm-6">
                            <label>Order Type</label>
                            <input type="text" disabled class="form-control" name="paymentmode" value="Reverse"/>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Categories</label>    
                        <select id="categories" required="" name="categories" class="form-control js-select2" style="width: 100% !important;">
                            <?php
                            $categories = set_value('categories', !empty($product->categories) ? $product->categories : '');
                            ?>
                            <option selected="" value="">Select Category</option>
                            <option <?php if ($categories == 'Appliances') { ?> selected="" <?php } ?> value="Appliances">Appliances</option>
                            <option <?php if ($categories == 'Beauty') { ?> selected="" <?php } ?> value="Beauty">Beauty</option>
                            <option <?php if ($categories == 'Baby Products') { ?> selected="" <?php } ?> value="Baby Products">Baby Products</option>
                            <option <?php if ($categories == 'Bags') { ?> selected="" <?php } ?> value="Bags">Bags</option>
                            <option <?php if ($categories == 'Books') { ?> selected="" <?php } ?> value="Books">Books</option>
                            <option <?php if ($categories == 'Car') { ?> selected="" <?php } ?> value="Car">Car</option>
                            <option <?php if ($categories == 'Computers') { ?> selected="" <?php } ?> value="Computers">Computers</option>
                            <option <?php if ($categories == 'Electronics') { ?> selected="" <?php } ?> value="Electronics">Electronics</option>
                            <option <?php if ($categories == 'Fitness') { ?> selected="" <?php } ?> value="Fitness">Fitness</option>
                            <option <?php if ($categories == 'Grocery') { ?> selected="" <?php } ?> value="Grocery">Grocery</option>
                            <option <?php if ($categories == 'Home') { ?> selected="" <?php } ?> value="Home">Home</option>
                            <option <?php if ($categories == 'Health') { ?> selected="" <?php } ?> value="Health">Health</option>
                            <option <?php if ($categories == 'Industrial') { ?> selected="" <?php } ?> value="Industrial">Industrial</option>
                            <option <?php if ($categories == 'Kids Fashion') { ?> selected="" <?php } ?> value="">Kids Fashion</option>
                            <option <?php if ($categories == 'Kitchen') { ?> selected="" <?php } ?> value="Kitchen">Kitchen</option>
                            <option <?php if ($categories == 'Luggage') { ?> selected="" <?php } ?> value="Luggage">Luggage</option>
                            <option <?php if ($categories == 'Mens Fashion') { ?> selected="" <?php } ?> value="Mens Fashion">Mens Fashion</option>
                            <option <?php if ($categories == 'Mobiles') { ?> selected="" <?php } ?> value="Mobiles">Mobiles</option>
                            <option <?php if ($categories == 'Motorbike') { ?> selected="" <?php } ?> value="Motorbike">Motorbike</option>
                            <option <?php if ($categories == 'Pets') { ?> selected="" <?php } ?> value="Pets">Pets</option>
                            <option <?php if ($categories == 'Sports') { ?> selected="" <?php } ?> value="Sports">Sports</option>
                            <option <?php if ($categories == 'TV') { ?> selected="" <?php } ?> value="TV">TV</option>
                            <option <?php if ($categories == 'Toys') { ?> selected="" <?php } ?> value="Toys">Toys</option>
                            <option <?php if ($categories == 'Womens Fashion') { ?> selected="" <?php } ?> value="Womens Fashion">Womens Fashion</option>
                            
                        </select>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label>Product Name</label>
                            <input type="text" id="product_name" name="product_name" required="" class="form-control" placeholder="Product Name" value="<?= set_value('product_name', !empty($product->product_name) ? $product->product_name : '') ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label>Quantity</label>
                            <input type="text" id="product_qty" name="product_qty" required="" class="form-control" placeholder="Product Quantity"  value="<?= set_value('product_qty', !empty($product->product_qty) ? $product->product_qty : '') ?>">
                        </div>
                        <div class="form-group col-sm-6">
                            <label>Amount</label>
                            <input type="text" id="product_amount" name="product_amount" class="form-control" required="" placeholder="Product Amount" value="<?= set_value('product_amount', !empty($order->order_amount) ? $order->order_amount : '') ?>">
                            <span style="color: #1b38da;font-size: 11px;">Your amount will be multiple with the quantity</span>
                        </div>
                    </div>
                    <div class="lines" data-text="QC Questions"></div>
                    <label class="cstm-switch" style="margin-bottom: 25px;font-weight: bold;">
                    <input type="checkbox" onclick="toggleText()" name="qccheck" value ='<?= set_value('qccheck', !empty($order->qccheck) ? $order->qccheck : '0');?>' <?php echo set_value('qccheck', !empty($order->qccheck) ? 'checked' : '');?>  class="cstm-switch-input" id="qccheck">
                    <span class="cstm-switch-indicator "></span>
                    <span class="cstm-switch-description">QC Questions</span>
                    </label>
                    <div class="row" id="qc_1" style="display:<?= set_value('qccheck', !empty($order->qccheck) ? 'flex':'none'); ?>">
                        <div class="form-group col-sm-6">
                            <div class="m-b-10">
                                <p class="font-secondary" style="font-weight: bold;">Usage</p>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='1' <?php if(isset($product->product_usage) && $product->product_usage == '1'){ echo 'checked'; } else {} ?> id="customRadioInline1" name="product_usage" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline1">Yes</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='0' <?php if(isset($product->product_usage) && $product->product_usage == '0'){ echo 'checked'; } else {} ?> id="customRadioInline2" name="product_usage" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline2">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-sm-6">
                            <div class="m-b-10">
                                <p class="font-secondary" style="font-weight: bold;">Damage</p>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='1' <?php if(isset($product->product_damage) && $product->product_damage == '1'){ echo 'checked'; } else {} ?> id="customRadioInline3" name="product_damage" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline3">Yes</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='0' <?php if(isset($product->product_damage) && $product->product_damage == '0'){ echo 'checked'; } else {} ?> id="customRadioInline4" name="product_damage" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline4">No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="qc_2" style="display:<?= set_value('qccheck', !empty($order->qccheck) ? 'flex':'none'); ?>">
                        <div class="form-group col-sm-4">
                            <div class="m-b-10">
                                <p class="font-secondary" style="font-weight: bold;">Brand Check</p>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='1' <?php if(isset($product->brandname) && $product->brandname == '1'){ echo 'checked'; } else {} ?> id="customRadioInline5" name="brandname" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline5">Yes</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='0' <?php if(isset($product->brandname) && $product->brandname == '0'){ echo 'checked'; } else {} ?> id="customRadioInline6" name="brandname" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline6">No</label>
                                </div>
                            </div>
                            <div class="m-b-10" id="brandnamesection" style="display:<?php if(isset($product->brandname) && $product->brandname == '1'){ echo 'block'; } else { echo 'none';} ?>">
                                <input type="text" value="<?= set_value('brandnametype', !empty($product->brand_name_text) ? $product->brand_name_text : '') ?>" name="brandnametype" placeholder="Brand Name" class="form-control">
                            </div>
                        </div>
                        <div class="form-group col-sm-4">
                            <div class="m-b-10">
                                <p class="font-secondary" style="font-weight: bold;">Product Size</p>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='1' <?php if(isset($product->productsize) && $product->productsize == '1'){ echo 'checked'; } else {} ?> id="customRadioInline7" name="productsize" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline7">Yes</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='0' <?php if(isset($product->productsize) && $product->productsize == '0'){ echo 'checked'; } else {} ?> id="customRadioInline8" name="productsize" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline8">No</label>
                                </div>
                            </div>
                            <div class="m-b-10" id="productsizesection" style="display:<?php if(isset($product->productsize) && $product->productsize == '1'){ echo 'block'; } else { echo 'none';} ?>">
                                <input type="text" value="<?= set_value('productsizetype', !empty($product->product_size_text) ? $product->product_size_text : '') ?>" name="productsizetype" placeholder="Product Size" class="form-control">
                            </div>
                        </div>
                        <div class="form-group col-sm-4">
                            <div class="m-b-10">
                                <p class="font-secondary" style="font-weight: bold;">Product Color</p>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='1' <?php if(isset($product->productcolor) && $product->productcolor == '1'){ echo 'checked'; } else {} ?> id="customRadioInline9" name="productcolor" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline9">Yes</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" value ='0' <?php if(isset($product->productcolor) && $product->productcolor == '0'){ echo 'checked'; } else {} ?> id="customRadioInline10" name="productcolor" class="custom-control-input">
                                    <label class="custom-control-label" for="customRadioInline10">No</label>
                                </div>
                            </div>
                            <div class="m-b-10" id="productcolorsection" style="display:<?php if(isset($product->productcolor) && $product->productcolor == '1'){ echo 'block'; } else { echo 'none';} ?>">
                                <input type="text" value="<?= set_value('productcolourtype', !empty($product->product_color_text) ? $product->product_color_text : '') ?>" name="productcolourtype" placeholder="Product Colour" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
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
                                </table><br>
                                <a style="float:right;" href="<?= !empty($order->id) ? 'orders/view/' . $order->id : 'orders/all'; ?>" name="cancel" class="btn btn-danger">Cancel</a>&nbsp; &nbsp;
                                <button style="float:right;margin-right: 5px;" type="submit" name="submit" class="btn btn-primary">Save</button>&nbsp;
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<!-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script> -->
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
function toggleText(){
  var x = document.getElementById("qc_1");
  var y = document.getElementById("qc_2");
  var value = document.getElementById("qccheck");
  var checked = $('#check_id').is(":checked");
  if (x.style.display === "none" || y.style.display === "none" || value == '1')
  {
    x.style.display = "flex";
    y.style.display = "flex";
    $("#qccheck").val('1');
  }
  else
  {
    $("#qccheck").val('0');
    x.style.display = "none";
    y.style.display = "none";
  }
}

$("#customRadioInline5").on("click", function() {
        $("#brandnamesection").show();
});
$("#customRadioInline6").on("click", function() {
        $("#brandnamesection").hide();
});

$("#customRadioInline7").on("click", function() {
        $("#productsizesection").show();
});
$("#customRadioInline8").on("click", function() {
        $("#productsizesection").hide();
});

$("#customRadioInline9").on("click", function() {
        $("#productcolorsection").show();
});
$("#customRadioInline10").on("click", function() {
        $("#productcolorsection").hide();
});

$("#firstimgupload").on("change", function() {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('product_img_1', file_data);
    $.ajax({
        url: 'orders/upload_first_img',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#uploadedfirstimg_preview").attr('src',data.success);
                $("#uploadedfirstimg").val(data.success);
            }
        }
    });
});

$("#secondimgupload").on("change", function()
{
    var file_data_1 = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('product_img_2', file_data_1);
    $.ajax({
        url: 'orders/upload_second_file',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#uploadedsecondimg_preview").attr('src',data.success);
                $("#uploadedsecondimg").val(data.success);
            }
        }
    });
});

$("#thirdimgupload").on("change", function()
{
    var file_data_2 = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('product_img_3', file_data_2);
    $.ajax({
        url: 'orders/upload_third_file',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#uploadedthirdimg_preview").attr('src',data.success);
                $("#uploadedthirdimg").val(data.success);
            }
        }
    });
});
$("#fourthimgupload").on("change", function()
{
    var file_data_4 = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('product_img_4', file_data_4);
    $.ajax({
        url: 'orders/upload_fourth_file',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#uploadedfourthimg_preview").attr('src',data.success);
                $("#uploadedfourthimg").val(data.success);
            }
        }
    });
});
</script>