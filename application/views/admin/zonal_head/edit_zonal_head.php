<script>
    $(".edit_zonal_head").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/zonal_head/save_zonal_head',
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
    <h5 class="modal-title" id="mySmallModalLabel">
        <!-- <i class="mdi mdi-map-marker"></i>  -->
        Edit Zonal Head </h5>
</div>
<form method="post" class="edit_zonal_head">
    <input type="hidden" name="id" value="<?= $zonalhead->id; ?>">
    <div class="modal-body">
     <div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">seller Id</label>
            <input type="text" class="form-control" name="seller_id" value="<?= $zonalhead->seller_id; ?>">
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Zone</label>
            <input type="text" class="form-control" name="zone" value="<?= $zonalhead->zone; ?>">
        </div>
    </div>
    <div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">ZH Name</label>
            <input type="text" class="form-control" name="zh_name" value="<?= $zonalhead->zh_name; ?>">
        </div>
        <div class="form-group col-sm-6">
            <label for="inputPassword" class="col-form-label">ZH Email</label>
            <input type="text" class="form-control"  name="zh_email" value="<?= $zonalhead->zh_email; ?>">
        </div>
    </div>
    <div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">ZH Phone No</label>
            <input type="text" class="form-control"  name="zh_phone" value="<?= $zonalhead->zh_phone; ?>">
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Area Manager Name</label>
            <input type="text"  class="form-control" name="arm_name" value="<?= $zonalhead->arm_name; ?>">
        </div>

</div>
<div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Area Manager Email</label>
            <input type="text" class="form-control"  name="arm_email" value="<?= $zonalhead->arm_email; ?>">
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Area Manager Phone No</label>
            <input type="text"  class="form-control" name="arm_phone" value="<?= $zonalhead->arm_phone; ?>">
        </div>
</div>

<div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Executive Name</label>
            <input type="text" name="exe_name" class="form-control"  value="<?= $zonalhead->exe_name; ?>">
        </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Executive Email</label>
            <input type="text" class="form-control" name="exe_email" value="<?= $zonalhead->exe_email; ?>">
        </div>
</div>
<div class="row">
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Executive Phone No</label>
            <input type="text"  class="form-control" name="exe_phone" value="<?= $zonalhead->exe_phone; ?>">
        </div>
</div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
</form>