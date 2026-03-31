<script>
    $(".create_partial_remittance").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/franchise_pincodes/save_pincode',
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

<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel"><i class="mdi mdi-map-marker"></i> Manage Serviceability for Pincode: <?= $pincode->pincode; ?></h5>
</div>
<form method="post" class="create_partial_remittance">
    <input type="hidden" name="pincode_id" value="<?= $pincode->id; ?>">
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Pincodes</label>

                <input type="text" class="form-control" name="pincode" value="<?php echo $pincode->pincode; ?>">

            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Hub Name</label>

                <input type="text" class="form-control" name="hubname" value="<?php echo $pincode->hubname; ?>">

            </div>
           

        </div>
        <div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">COD Delivery</label>

            <select class="form-control" name="cod">
                <option value="N" selected>N</option>
                <option value="Y" <?php if ($pincode->cod == 'Y') { ?> selected <?php } ?>>Y</option>
            </select>
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Prepaid Delivery</label>
            <select class="form-control" name="prepaid">
                <option value="N" selected>N</option>
                <option value="Y" <?php if ($pincode->prepaid == 'Y') { ?> selected <?php } ?>>Y</option>
            </select>
        </div>

        </div>

        <div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Pickup</label>
            <select class="form-control" name="pickup">
                <option value="N" selected>N</option>
                <option value="Y" <?php if ($pincode->pickup == 'Y') { ?> selected <?php } ?>>Y</option>
            </select>
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Reverse Pickup</label>
            <select class="form-control" name="is_reverse_pickup">
                <option value="N" selected>N</option>
                <option value="Y" <?php if ($pincode->is_reverse_pickup == 'Y') { ?> selected <?php } ?>>Y</option>
            </select>
        </div>

        </div>

        <div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Oda</label>
            <select class="form-control" name="oda">
                <option value="N" selected>N</option>
                <option value="Y" <?php if ($pincode->oda == 'Y') { ?> selected <?php } ?>>Y</option>
            </select>
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label"> Is Future Deactive</label>
            <select class="form-control" name="isfuturedeactive">
                <option value="N" selected>N</option>
                <option value="Y" <?php if ($pincode->isfuturedeactive == 'Y') { ?> selected <?php } ?>>Y</option>
            </select>
        </div>
        </div>

        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Svccode</label>

                <input type="text" class="form-control" name="svccode" value="<?php echo $pincode->svccode; ?>">

            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Process Code</label>

                <input type="text" class="form-control" name="process_code" value="<?php echo $pincode->process_code; ?>">

            </div>

        </div>

        <div class="row">
        <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Area Code</label>

                <input type="text" class="form-control" name="area_code" value="<?php echo $pincode->area_code; ?>">

            </div>
           
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Hub Zone Name</label>

                <input type="text" class="form-control" name="hubzonename" value="<?php echo $pincode->hubzonename; ?>">

            </div>

        </div>

        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">City</label>

                <input type="text" class="form-control" name="city" value="<?php echo $pincode->city; ?>">

            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">State Code</label>

                <input type="text" class="form-control" name="state_code" value="<?php echo $pincode->state_code; ?>">

            </div>

        </div>
        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Business Unit</label>

                <input type="text" class="form-control" name="businessunit" value="<?php echo $pincode->businessunit; ?>">

            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Business Flow</label>

                <input type="text" class="form-control" name="businessflow" value="<?php echo $pincode->businessflow; ?>">

            </div>

        </div>

        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Business Service</label>

                <input type="text" class="form-control" name="businessservice" value="<?php echo $pincode->businessservice; ?>">

            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Billing Zone</label>

                <input type="text" class="form-control" name="billingzone" value="<?php echo $pincode->billingzone; ?>">

            </div>

        </div>
 </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
</form>