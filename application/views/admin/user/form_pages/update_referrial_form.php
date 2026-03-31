<div class="row">
    <div class="col-lg-12">
        <div class="card-body">
            <div class="form-group">
                <label>COD Price</label>
                <input class="form-control" name="codupdateprice" value="<?php echo $singleuserdetail[0]->cod; ?>" placeholder="Enter COD Price" />
            </div>
            <div class="form-group">
                <label>Prepaid Price</label>
                <input class="form-control" name="prepaidupdateprice" value="<?php echo $singleuserdetail[0]->prepaid; ?>" placeholder="Enter Prepaid Price" />
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                Close
            </button>
        </div>
    </div>
</div>