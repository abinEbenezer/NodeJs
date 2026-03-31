<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Create Warehouse
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="<?= current_url(); ?>">
                    <div class="form-group">
                        <label>Warehouse Name</label>
                        <input type="text" class="form-control" required="" name="name" value="<?= set_value('name', !empty($warehouse->name) ? $warehouse->name : ''); ?>" placeholder="Warehouse Name" />
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Contact Name</label>
                            <input type="text" class="form-control" required="" name="contact_name" value="<?= set_value('contact_name', !empty($warehouse->contact_name) ? $warehouse->contact_name : ''); ?>" placeholder="Enter Contact Name">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Contact No.</label>
                            <input type="text" class="form-control" required="" name="phone" value="<?= set_value('phone', !empty($warehouse->phone) ? $warehouse->phone : ''); ?>" placeholder="Enter Contact No.">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address Line 1</label>
                        <input type="text" class="form-control" required="" name="address_1" value="<?= set_value('address_1', !empty($warehouse->address_1) ? $warehouse->address_1 : ''); ?>" placeholder="Address Line 1">
                    </div>
                    <div class="form-group">
                        <label>Address Line 2</label>
                        <input type="text" class="form-control" name="address_2" value="<?= set_value('address_2', !empty($warehouse->address_2) ? $warehouse->address_2 : ''); ?>" placeholder="Address Line 2">
                    </div>
                    <?php $is_disabled= !empty($warehouse)  ? '':'';?>
                    <div class="form-group">
                        <label>Pin Code</label>
                        <input type="text" class="form-control" required="" name="zip" onchange="get_pincode_data(this.value,'city','state')"  value="<?= set_value('zip', !empty($warehouse->zip) ? $warehouse->zip : ''); ?>" <?= $is_disabled; ?> placeholder="Enter Pin Code" minlength="6" maxlength="6">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>City</label>
                            <input type="text" class="form-control" id="city" required="" name="city" value="<?= set_value('city', !empty($warehouse->city) ? $warehouse->city : ''); ?>" <?= $is_disabled; ?> placeholder="Enter City">
                        </div>
                        <?php // pr($warehouse); ?>
                        <div class="form-group col-md-6">
                            <label>State</label>
                            <select name="state" id="state" class="form-control" required="" style="width: 100% !important;"  <?= $is_disabled; ?>>
                            
                                <option value="">Select State</option>
                                <?php
                                asort($state_codes);
                                foreach ($state_codes as $key => $values) {
                                ?>

                                <option <?php if (!empty($warehouse->state) && strtolower($warehouse->state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo strtolower($values); ?>"><?php echo ucwords($values); ?></option>
                                <?php } ?>                            
                               
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>GST Number</label>
                        <input type="text" class="form-control" name="gst_number" value="<?= set_value('gst_number', !empty($warehouse->gst_number) ? $warehouse->gst_number : ''); ?>" placeholder="GST Number">
                    </div>
                    <div class="form-group">
                        <label>Support Email (If any, Used on Label)</label>
                        <input type="email" class="form-control" name="support_email" value="<?= set_value('support_email', !empty($warehouse->support_email) ? $warehouse->support_email : ''); ?>" placeholder="">
                    </div>
                    <div class="form-group">
                        <label>Support Phone (If any, Used on Label)</label>
                        <input type="text" class="form-control" name="support_phone" value="<?= set_value('support_phone', !empty($warehouse->support_phone) ? $warehouse->support_phone : ''); ?>" placeholder="">
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_customer_contact', '1', set_value('hide_customer_contact', (isset($warehouse->hide_customer_contact) && $warehouse->hide_customer_contact == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled">Hide End Customer Contact Number in Label </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_address', '1', set_value('hide_label_address', (isset($warehouse->hide_label_address) && $warehouse->hide_label_address == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled1">Hide Warehouse Address in Label </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_pickup_mobile', '1', set_value('hide_label_pickup_mobile', (isset($warehouse->hide_label_pickup_mobile) && $warehouse->hide_label_pickup_mobile == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled2"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled2">Hide Warehouse Mobile Number in Label </label>

                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_products', '1', set_value('hide_label_products', (isset($warehouse->hide_label_products) && $warehouse->hide_label_products == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled3"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled3">Hide Product Details in Label </label>
                        </div>
                    </div>
                    <!-- hide consignor Details -->
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('hide_label_consignor_address', '1', set_value('hide_label_consignor_address', (isset($warehouse->hide_label_consignor_address) && $warehouse->hide_label_consignor_address == '1') ? true : false), 'class="custom-control-input" id="customCheckDisabled4"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled4">Hide Consignor Details in Label </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
    </div>
</div>
<script>
    
function get_pincode_data(pincode, city_id, state_id){
    $('#'+state_id).val('');
    $('#'+city_id).val('');
    if(pincode != "")
    {
        state_id = '#'+state_id;
        city_id = '#'+city_id;
       
        $.ajax({
        type: 'POST',
        url: "orders/getcitystate", //file which read zip code excel file
        data: { 'pincode' : pincode },
        success: function(data){
            if(data == ''){
                // $('#getcity').val('');
                // $('#getstate').val('');
                // document.getElementById('errormsg').innerHTML = "Pincode not available";
			    // $('#pincode').focus();
			    // return false;
            } else {
                getData = JSON.parse(data);
                $(city_id).val(getData.district);
               // alert((getData.state.toLowerCase()));
                $('#state').val(getData.state.toLowerCase());
            }
        },
        });
    }
}

</script>