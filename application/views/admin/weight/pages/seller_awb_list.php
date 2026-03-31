<script>
    $("#select_all_checkbox").click(function() {
        if (this.checked) {
            $(".select_this_checkbox").attr('checked', "checked");
        } else {
            $(".select_this_checkbox").removeAttr('checked');
        }
    });

    $(".apply_weight_by_shipment_ids").submit(function(event) {
        event.preventDefault();
        if (!confirm("Are you sure?"))
            return;
        $.ajax({
            url: 'admin/weight/apply_shipment_id_weight',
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
</div>
<form class="apply_weight_by_shipment_ids" method="post">
    <div class="modal-body modal_scroll">
        <?php if (!empty($records)) { ?>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th><input data-switch="true" id="select_all_checkbox" type="checkbox"></th>
                            <th>Weight Upload Date</th>
                            <th>Seller Entered Weight</th>
                            <th>Courier Weight</th>
                            <th>Courier</th>
                            <th>Product</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        if (!empty($records)) {
                            foreach ($records as $record) {
                        ?>
                                <tr>
                                    <td><input value="<?= $record->shipment_id; ?>" type="checkbox" class="select_this_checkbox" name="shipping_ids[]"></td>
                                    <td><?= date('Y-m-d', $record->weight_upload_date); ?></td>
                                    <td style="min-width:100px;"><b>Entered Weight</b> <?= (!empty($record->package_weight)) ? $record->package_weight : '0'; ?>g<br />
                                        <b>Billed Weight </b> <?= (!empty($record->calculated_weight)) ? $record->calculated_weight : '0'; ?>g<br />
                                        <b>LxBxH</b>: <?= (!empty($record->package_length)) ? $record->package_length : '0'; ?>x<?= (!empty($record->package_breadth)) ? $record->package_breadth : '0'; ?>x<?= (!empty($record->package_height)) ? $record->package_height : '0'; ?>
                                    </td>
                                    <td style="min-width:150px;"><b>Billed Weight</b> <?= (!empty($record->courier_billed_weight)) ? $record->courier_billed_weight : '0'; ?>g<br />
                                        <b>Actual Weight</b> <?= (!empty($record->courier_actual_weight)) ? $record->courier_actual_weight : '0'; ?>g<br />
                                        <b>Vol. Weight</b> <?= (!empty($record->courier_volumetric_weight)) ? $record->courier_volumetric_weight : '0'; ?>g<br />
                                        <b>LxBxH:</b> <?= (!empty($record->courier_length)) ? $record->courier_length : '0'; ?>x<?= (!empty($record->courier_breadth)) ? $record->courier_breadth : '0'; ?>x<?= (!empty($record->courier_height)) ? $record->courier_height : '0'; ?>
                                    </td>
                                    <td><?= ucwords($record->courier_name); ?><br />
                                        <b><a class="text-primary" href="#"><?= $record->awb_number; ?></a></b>
                                    </td>
                                    <td>
                                        <span data-toggle="tooltip" data-html="true" title="<?= ucwords($record->product_name) ?>">
                                            <?= ucwords(mb_strimwidth($record->product_name, 0, 30, "...")); ?>
                                        </span>
                                    </td>

                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td class="text-center" colspan="11">No Records Found</td>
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
        <button type="submit" class="btn btn-primary">Apply Weight</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
</form>