<script>
    $(".bulk_ship_form_ship").on('click', function(event) {
        event.preventDefault();

         var orderids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            orderids.push($(this).val());
        });
        
         if(orderids !=''){
            orderids=orderids;
        }else{
            var orderids_1 = [];
        $.each($("input[name='order_id']"), function() {
            orderids_1.push($(this).val());
        });
            
            orderids=orderids_1;
        }
      
        var courier_id = $("input[name='courier_id']:checked").val();


        $.ajax({
            url: 'orders/bulk_ship_franchise',
            type: "POST",
            data: {
                order_ids: orderids,
                courier_id: courier_id,
                warehouse_id: $("#select_warehouse_dropdown_bulk").val(),
                rto_warehouse_id: $("#select_rto_warehouse_dropdown_bulk").val(),
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);

            }
        });

    });

    $(".bulk_ship_form_dropof").on('click', function(event) {
        event.preventDefault();
       
        var orderids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            orderids.push($(this).val());
        });
        if(orderids !=''){
            orderids=orderids;
        }else{
            var orderids_1 = [];
        $.each($("input[name='order_id']"), function() {
            orderids_1.push($(this).val());
        });
            
            orderids=orderids_1;
        }
      
        var courier_id = $("input[name='courier_id']:checked").val();
      
        var hub_center_id = $("select[name='hub_center_id']").val();
        var hub_contact_name = $("input[name='hub_contact_name']").val();
        var hub_phone_no = $("input[name='hub_phone_no']").val();
        $.ajax({
            url: 'orders/bulk_ship_franchise_dropoff',
            type: "POST",
            data: {
                order_ids: orderids,
                courier_id: courier_id,
                hub_center_id: hub_center_id,
                hub_contact_name: hub_contact_name,
                hub_phone_no: hub_phone_no,
                warehouse_id: $("#select_warehouse_dropdown_bulk").val(),
                rto_warehouse_id: $("#select_rto_warehouse_dropdown_bulk").val(),
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);

            }
        });

    });

    $('.bulk_ship_form_dropof').hide();
    $('.hub_addresss').attr('data-original-title', "").tooltip('hide');
    $('.dropOffDetails').hide();
    $('.dropoffdetatisls').hide();
    $('.bulk_ship_form_dropof').hide();
        $('.close_drop').hide();
    $('.single_order_cost_express').on('click', function(e) {
        $('.pickup_location').show();
        $('.dropOffDetails').hide();
        $('.dropoffdetatisls').hide();
       $('.hub_addresss').attr('data-original-title', "").tooltip('hide');
    });

    $('.single_order_cost_rates').on('click', function(e) {
        $('.hub_addresss').attr('data-original-title', "").tooltip('hide');
        $('.pickup_location').hide();
        $('.dropOffDetails').show();
        $('.dropoffdetatisls').show();
        $('.bulk_ship_form_dropof').show();
        $('.close_drop').show();
        var orderids = $("input[name='order_id']").val();
      
        if(orderids !=''){
            $.ajax({
            type: 'POST',
            url: "form/getHubDetailsOrders", //file which read zip code excel file
            data: {
                'orderids': orderids
            },
            dataType: 'json',
            success: function(response) {
                $.each(response, function(index, data) {
                   
                    val2=data['hub_center_id'];
                    phone_no=data['hub_phone_no'];
                    contact_name=data['hub_contact_name'];

                    $(".hubdetailsdata").val(val2).change();
                    $(".hub_phone_no").val(phone_no);
                    $(".hub_contact_name").val(contact_name);
                 
                  
                

                });
 

               
            },
        });
        }
        
    });

    function hub_city_new(val) {
        $('.hub_addresss').attr('data-original-title', "").tooltip('hide');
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
                $.each(response, function(index, data) {
                    $(".hub_addresss").hover(function(){
            $(this).attr('data-original-title', '' + data["hubaddress"] + '').tooltip('show');
              }, function(){
            $(this).attr('data-original-title', "Foo").tooltip('hide');
            });
 

                });
            },
        });
    }
</script>
<style>
    .modal_scroll {

        height: 450px;
        overflow-y: scroll;
        /* Add the ability to scroll */
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .modal_scroll::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE and Edge */
    .modal_scroll {
        -ms-overflow-style: none;
    }
</style>
<form class="bulk_ship_form" method="post">
    <input type="hidden" name="order_id" value="<?= $order_id ?>">
    <div class="modal-header">
        <h5 class="modal-title" id="mySmallModalLabel">Select Your Preferred Courier Company</h5>

    </div>
    <?php
    if (!empty($couriers)) {
    ?>
        <div class="modal-body modal_scroll">
            <div class="tab-box">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active single_order_cost_express" data-toggle="tab" data-id="Express" aria-controls="home" aria-selected="true">Pickup Location</a>
                    </li>
                    <?php if(!empty($hubdetails)){
                        ?>
                   
                    <li class="nav-item">
                        <a class="nav-link single_order_cost_rates" id="profile-tab-z" data-toggle="tab" data-id="Deferred" aria-controls="profile" aria-selected="false">Drop off</a>
                    </li>
                    <?php } ?>
                </ul>
                <div class="tab-content" id="myTabContent1">

                </div>
            </div>
            <div class="row border-bottom m-b-10">
                <div class="col-sm-6">
                    <?php if (!empty($warehouses)) { ?>
                        <div class="form-group pickup_location">
                            <label for="inputPassword" class=" text-right col-form-label">Pickup Warehouse</label>
                            <div class="">
                                <select class="form-control" name="warehouse_id" id="select_warehouse_dropdown_bulk">
                                    <?php
                                    foreach ($warehouses as $warehouse) {
                                    ?>
                                        <option <?php if ($warehouse->id == $selected_warehouse) { ?> selected="" <?php } ?> value="<?= $warehouse->id; ?>"><?= ucwords($warehouse->name); ?><?php if ($warehouse->is_default) { ?> (Default) <?php } ?></option>
                                    <?php
                                    }
                                    ?>

                                </select>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-sm-6 pickup_location">
                    <?php if (!empty($warehouses)) { ?>
                        <div class="form-group">
                            <label for="inputPassword" class=" text-right col-form-label">RTO Warehouse</label>
                            <div class="">
                                <select class="form-control" name="rto_warehouse_id" id="select_rto_warehouse_dropdown_bulk">
                                    <?php
                                    foreach ($warehouses as $warehouse) {
                                    ?>
                                        <option <?php if ($warehouse->id == $selected_warehouse) { ?> selected="" <?php } ?> value="<?= $warehouse->id; ?>"><?= ucwords($warehouse->name); ?><?php if ($warehouse->is_default) { ?> (Default) <?php } ?></option>
                                    <?php
                                    }
                                    ?>

                                </select>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="row border-bottom m-b-10 dropOffDetails" style="display:none;">
               
                <div class="col-sm-12">

                    <div class="form-group">
                        <label>Hub Details <span class="hub_addresss" data-toggle="tooltip" data-html="true" title="" data-original-title=""> <i class="mdi mdi-information"></i> </span></label>
                        <div class="">
                            <select required="" name="hub_center_id" id="hub_details"  class="form-control hubdetailsdata">

                            <option value="" >Select Hub Details</option>
                                <?php
                               
                                foreach ($hubdetails as $hub) {
                                ?>
                                    <option value="<?= $hub->hubid; ?>"><?= $hub->hubname.'- '.$hub->city .'- '. $hub->pincode ."   ".$hub->cutofftime; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="form-group col-sm-6 dropoffdetatisls">
                    <label>Contact Name</label>
                    <input type="text" autocomplete="nope" name="hub_contact_name" id="hub_contact_name" class="pickup form-control hub_contact_name" placeholder="Enter Contact Name" value="">
                </div>

                <div class="form-group col-sm-6 dropoffdetatisls">
                    <label>Phone No</label>
                    <input type="text" autocomplete="nope" id="hub_phone_no" name="hub_phone_no" id="hub_phone_no" required="" class="pickup form-control hub_phone_no" placeholder="Enter Phone No" value="" minlength="10" maxlength="10">
                </div>
            </div>

            <div class="row border-bottom m-b-10">

                <div class="col-sm-6">
                    <div class="alert alert-info fade show" role="alert">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" name="essential_order" class="custom-control-input" id="essential_order" value="1">
                            <label class="custom-control-label" for="essential_order">Check this if order contain essential items</label>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="alert alert-info fade show" role="alert">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" name="dg_order" class="custom-control-input" id="dg_order" value="1">
                            <label class="custom-control-label" for="dg_order">Check this if order contain dangerous goods</label>

                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php
                foreach ($couriers as $courier) {
                ?>
                    <div class="col-sm-6">
                        <div class="alert alert-success fade show" role="alert">
                            <div class="custom-control custom-radio">
                                <input type="radio" required="" id="customRadio<?= $courier->courier_id; ?>" name="courier_id" class="custom-control-input" value="<?= $courier->courier_id; ?>">
                                <label class="custom-control-label" for="customRadio<?= $courier->courier_id; ?>"><?= $courier->name; ?></label>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>

        </div>
        <div class="modal-footer pickup_location">
            <button type="submit" class="btn btn-primary bulk_ship_form_ship">Ship</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

        </div>
        <div class="modal-footer dropoffdetatisls">
            <button type="submit" class="btn btn-primary bulk_ship_form_dropof dropoffdetatisls">Ship</button>
            <button type="button" class="btn btn-secondary close_drop"  data-dismiss="modal">Close</button>

        </div>
    <?php } else { ?>
        <div class="modal-body">
            <div class="alert alert-danger fade show" role="alert">
                <?= !empty($error) ? $error : 'Not Serviceable'; ?>
            </div>
        </div>
    <?php } ?>
</form>