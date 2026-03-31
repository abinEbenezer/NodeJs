<div class="row m-t-30">
    <div class="col-sm-6">
        <form method="post" action="<?= current_url();?>" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group col-sm-6">
                    <label>Courier</label>
                    <select required="" name="courier_id" class="form-control js-select2" style="width: 100%;">
                        <option value="" selected="">Please Select</option>
                        <?php
                        if (!empty($couriers))
                            foreach ($couriers as $courier) {
                        ?>
                            <option <?php if (set_value('courier_id') == $courier->id) { ?> selected="" <?php } ?> value="<?= $courier->id ?>"><?= ucwords($courier->name); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group col-sm-6">
                    <label>Select Method</label>
                    <select name="method" class="form-control js-select2" style="width: 100%;">
                        <option value="">Select Payment Method</option>
                        <option value="cod">COD</option>
                        <option value="prepaid">PREPAID</option>
                        <option value="reverse">REVERSE</option>
                    </select>
                </div>
                <div class="form-group col-sm-6">
                    <label>Select Mode</label>
                    <select name="mode" class="form-control js-select2" style="width: 100%;">
                        <option value="">Select Mode</option>
                        <option value="forward">FORWARD</option>
                        <option value="reverse">REVERSE</option>
                    </select>
                </div>
                <div class="form-group col-sm-6">
                    <label for="exampleFormControlFile1">Receipt CSV File</label>
                    <input type="file" required="" name="importFile" class="form-control-file">
                    <small id="passwordHelpBlock" class="form-text">
                        <a href="<?= $this->config->item("s3_base_url");  ?>assets/b2c_awb_format.csv" class="text-info">Download Sample File</a>
                    </small>
                </div>
                <div class="form-group col-sm-6">
                    <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Upload</button>
                </div>
            </div>
        </form>
    </div>
</div>