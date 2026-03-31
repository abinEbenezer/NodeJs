<script>
    $(".bulk_ship_form").submit(function(event) {
        event.preventDefault();

        var orderids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            orderids.push($(this).val());
        });
        var courier_id = $("input[name='courier_id']:checked").val();

        $.ajax({
            url: 'orders/bulk_ship',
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

    $('#select_warehouse_dropdown_bulk').on('change', function() {
        var warehouse_id = $(this).val();
        $.ajax({
            url: 'orders/getBulkShipCouriers/' + warehouse_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data) {
                $('#fulfillment_info').html(data);
            }
        });
    });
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
    <div class="modal-header">
        <h5 class="modal-title" id="mySmallModalLabel">Select Your Preferred Courier Company</h5>

    </div>
    <?php
    if (!empty($couriers)) {
    ?>
        <div class="modal-body modal_scroll">

            <div class="row border-bottom m-b-10">
                <div class="col-sm-6">
                    <?php if (!empty($warehouses)) { ?>
                        <div class="form-group">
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
                <div class="col-sm-6">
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
                                <input type="radio" required="" id="customRadio<?= $courier->id; ?>" name="courier_id" class="custom-control-input" value="<?= $courier->id; ?>">
                                <label class="custom-control-label" for="customRadio<?= $courier->id; ?>"><?= $courier->name; ?></label>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>

        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Ship</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

        </div>
    <?php } else { ?>
        <div class="modal-body">
            <div class="alert alert-danger fade show" role="alert">
                <?= !empty($error) ? $error : 'Not Serviceable'; ?>
            </div>
        </div>
    <?php } ?>
</form>