<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel"><i class="mdi mdi-account"></i>Edit Warehouse Hub Details</h5>
</div>
<div class="modal-body">
    <div class="form-group">
        <label for="inputPassword" class="col-form-label">Pincode</label>
        <input type="text" class="form-control" disabled name="pincode" value="<?php if (!empty($hubrecords->pincode)) echo $hubrecords->pincode; ?>">
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>