<div class="row m-t-30">
    <div class="col-sm-6">
        <?php if (in_array('franchise_plans_import_landing', $user_details->permissions)) { ?>
            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                <input type="hidden" name="plan_id" value="<?= $plan->id?>" />
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        
                        <label>Tariff Type</label>
                        <select required="" name="type" class="form-control">
                            <option value="">Please Select</option>
                            <option value="pickup surface" >Pickup Surface</option>
                            <option value="pickup air">Pickup AIR</option>
                            <option value="drop-off surface" >Drop-off Surface</option> 
                            <option value="drop-off air">Drop-off AIR</option>
                            
                        </select>
                    </div>
                    <div class="col-sm-12">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="action" required value="replace" checked class="custom-control-input" id="customCheckDisabled1">
                            <label class="custom-control-label" for="customCheckDisabled1">Replace Records (Delete all existing records and insert from the file)</label>
                        </div>
                    </div>
                    <div class="form-group col-sm-12 m-t-30">
                        <label>Tariff CSV File</label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small class="form-text">
                            <a href="<?= $this->config->item("s3_base_url");  ?>assets/franchise_tariff_price.csv" class="text-info">Download Sample File</a>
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