<script>
$(".ship_form").submit(function(event) {
    event.preventDefault();
    $.ajax({
        url: 'orders/ship',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function(data) {
            if (data.success)
                location.reload();
            else if (data.error)
                alert(data.error);
        }
    });
});

$('#select_warehouse_dropdown').on('change', function() {
    var order_id = $(this).attr('data-order-id');
    var warehouse_id = $(this).val();
    $.ajax({
        url: 'orders/get_delivery_info/' + order_id + '/' + warehouse_id,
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

        max-height: 350px;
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
<form class="ship_form" method="post">
    <input type="hidden" name="order_id" value="<?= !empty($order->id) ? $order->id : ''; ?>">
    <div class="modal-header">
        <h5 class="modal-title" id="mySmallModalLabel">Ship Your Package Now</h5>
    </div>
    <?php if (!empty($warehouses)) { ?>
    <div class="modal-body modal_scroll">
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="inputPassword" class=" text-right col-form-label">Pickup Warehouse</label>
                    <div class="">
                        <select class="form-control" name="warehouse_id" data-order-id="<?= !empty($order->id) ? $order->id : ''; ?>" id="select_warehouse_dropdown">
                            <?php foreach ($warehouses as $warehouse) { ?>
                            <option <?php if ($warehouse->id == $selected_warehouse) { ?> selected="" <?php } ?> value="<?= $warehouse->id; ?>"><?= ucwords($warehouse->name); ?><?php if ($warehouse->is_default) { ?> (Default) <?php } ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="inputPassword" class=" text-right col-form-label">RTO Warehouse</label>
                    <div class="">
                        <select class="form-control" name="rto_warehouse_id">
                            <?php foreach ($warehouses as $warehouse) { ?>
                            <option <?php if ($warehouse->id == $selected_warehouse) { ?> selected="" <?php } ?> value="<?= $warehouse->id; ?>"><?= ucwords($warehouse->name); ?><?php if ($warehouse->is_default) { ?> (Default) <?php } ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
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
            <?php if (!empty($couriers)) { foreach ($couriers as $courier) { ?>
            <div class="col-sm-6">
                <div class="alert <?php if (!empty($courier->highlight) && $courier->highlight == 'yes') { ?> alert-warning <?php } else { ?>alert-success <?php } ?> fade show" role="alert">
                    <div class="custom-control custom-radio">
                        <input type="radio" required="" id="customRadio<?= $courier->id; ?>" name="courier_id" class="custom-control-input" value="<?= $courier->courier_id; ?>">
                        <label class="custom-control-label" for="customRadio<?= $courier->id; ?>"><?= $courier->name; ?> <?php if (!empty($courier->charges)) { ?> (&#8377;<?= round($courier->charges, 2); ?>) <?php } ?></label>
                    </div>
                </div>
            </div>
            <?php } } else { ?>
            <div class="col-sm-12">
                <div class="m-b-10">
                    <div class="alert alert-danger fade show" role="alert">
                        <?= !empty($error) ? $error : 'Not Serviceable'; ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php if (!empty($couriers)) { ?>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Ship</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
    <?php } } else { ?>
    <div class="modal-body">
        <div class="m-b-10">
            <div class="alert alert-danger fade show" role="alert">
                <?= !empty($error) ? $error : 'Not Serviceable'; ?>
            </div>
        </div>
    </div>
    <?php } ?>
</form>