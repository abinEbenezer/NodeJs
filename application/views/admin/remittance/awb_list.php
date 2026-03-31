<script>
    $(".create_partial_remittance").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/remittance/create_partial_remittance',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    window.location = '<?= base_url() . 'admin/remittance/reports/remittance' ?>';
                else if (data.error)
                    alert(data.error);
            }
        });
    });


    $("#select_all_checkbox").click(function() {
        if (this.checked) {
            $(".select_this_checkbox").attr('checked', "checked");
        } else {
            $(".select_this_checkbox").removeAttr('checked');
        }
        getTotal();
    });

    $("#need_amount").change(function() {
        var need_total = $("#need_amount").val();
        var total = 0;
        var selector = ".select_this_checkbox";
        $(selector).each(function() {
            if (total >= need_total) {
                $(this).removeAttr('checked');
            } else {
                $(this).attr('checked', "checked");
            }
            total += parseInt($(this).attr('data-order-amount'));

        });
        getTotal();
        console.log('hello');
    });

    function getTotal(isInit) {

        var total = 0;
        var selector = isInit ? ".select_this_checkbox" : ".select_this_checkbox:checked";
        $(selector).each(function() {
            total += parseInt($(this).attr('data-order-amount'));
        });
        //$("#tot_amount").val(sum.toFixed(3));

        if (total == 0) {
            $('#total_amount').html('0');
        } else {
            $('#total_amount').html(total);
        }

    }

    $(".select_this_checkbox").click(function(event) {
        getTotal();
    });
    getTotal(true);
</script>
<style>
    .modal_scroll {

        max-height: 400px;
        overflow-y: scroll;
        /* Add the ability to scroll */
    }
</style>

<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel">AWB List</h5>
    <div class="form-group row">
        <label class="col-sm-5">Match Amount</label>
        <input type="text" value="" class="form-control form-control-sm font-weight-bold col-sm-6" id="need_amount" placeholder="">
    </div>
</div>
<form class="create_partial_remittance" method="post">
    <div class="modal-body modal_scroll">
        <?php if (!empty($shipments)) { ?>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th><input data-switch="true" id="select_all_checkbox" checked="" type="checkbox"></th>
                            <th>Shipment Date</th>
                            <th>Courier Name</th>
                            <th>AWB Number</th>
                            <th>MPS Group ID</th>
                            <th>Amount (Collectable)</th>
                            <th>Order Amount</th>
                            <th>Delivered Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shipments as $shipment) { ?>
                            <?php if(!empty($shipment->collectable_amount)){ $order_amount =  $shipment->collectable_amount; }else{ $order_amount = $shipment->order_amount; } ?>
                            <tr>
                                <td><input value="<?= $shipment->id; ?>" type="checkbox" checked="" data-order-amount="<?= $order_amount; ?>" class="select_this_checkbox" name="shipping_ids[]"></td>
                                <td><?= date('Y-m-d', $shipment->created); ?></td>
                                <td><?= $shipment->courier_name; ?></td>
                                <td><?= $shipment->awb_number; ?></td>
                                <td><?= $shipment->parent_awb_number; ?></td>
                                <td><?= $order_amount; ?></td>
                                <td><?= $shipment->order_total; ?></td>
                                <td><?= date('Y-m-d', $shipment->delivered_time); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="alert alert-danger fade show" role="alert">
                <?= !empty($error) ? $error : 'No Records found'; ?>
            </div>
        <?php } ?>
    </div>
    <div class="modal-footer">

        <h5>Total amount: &#8377; <span id="total_amount">0</span> | </h5>

        <div class="custom-control custom-checkbox custom-control-inline">
            <input type="checkbox" name="walet_adjustment" value="yes" class="custom-control-input" id="customCheckDisabled1">
            <label class="custom-control-label" for="customCheckDisabled1">Adjust to Wallet</label>
        </div>
        <button type="submit" class="btn btn-primary">Create Remittance</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
</form>