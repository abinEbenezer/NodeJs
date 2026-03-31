<div class="row m-t-30">
    <div class="col-sm-6">
        <?php if (in_array('import_pincodes', $user_details->permissions)) { ?>
            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                <div class="form-row">
                    <!-- <div class="col-sm-12">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="is_franchise" value="1" class="custom-control-input" id="customCheckDisabled3">
                            <label class="custom-control-label" for="customCheckDisabled3">Franchise Courier</label>
                        </div>
                    </div> -->
                    <div class="form-group col-sm-6 m-t-15">
                        <label>Courier</label>
                        <select required="" name="courier_id" class="form-control js-select2" style="width: 100% !important;">
                            <option value="" selected="">Please Select</option>
                            <?php
                            if (!empty($couriers))
                                foreach ($couriers as $courier) {
                            ?>
                            <option <?php if (set_value('courier_id') == $courier->id) { ?> selected="" <?php } ?> value="<?= $courier->id ?>"><?= ucwords($courier->name); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-12 m-t-10">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="action" required value="update" checked class="custom-control-input" id="customCheckDisabled2">
                            <label class="custom-control-label" for="customCheckDisabled2">Update Records (Insert new recods or update existing)</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="action" required value="replace" class="custom-control-input" id="customCheckDisabled1">
                            <label class="custom-control-label" for="customCheckDisabled1">Replace Records (Delete all existing records and insert from the file)</label>
                        </div>
                    </div>
                    <div class="form-group col-sm-12 m-t-30">
                        <label for="exampleFormControlFile1">Pincodes CSV File</label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small id="passwordHelpBlock" class="form-text">
                            <a href="<?= $this->config->item("s3_base_url");  ?>assets/pincodes_format.csv" class="text-info">Download Sample File</a>
                        </small>
                    </div>
                    <div class="form-group col-sm-6">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Upload</button>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>
</div>