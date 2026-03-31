<div class="row m-t-30">
    <div class="col-sm-6">
        <?php if (in_array('cargo_plans_import_landing', $user_details->permissions)) { ?>
            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                <input type="hidden" name="type" value="landing" />
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label>Plan</label>
                        <select required="" name="plan_id" class="form-control">
                            <option value="" selected="">Please Select</option>
                            <?php
                            if (!empty($plans)) {
                                array_multisort(array_column($plans, 'plan_name'), SORT_ASC, $couriers);
                                foreach ($plans as $plan) {
                            ?>
                            <option <?php if (set_value('plan_id') == $plan->id) { ?> selected="" <?php } ?> value="<?= $plan->id ?>"><?= ucwords($plan->plan_name); ?></option>
                            <?php } } ?>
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
                            <a href="<?= $this->config->item("s3_base_url");  ?>assets/cargo_tariff_card.csv" class="text-info">Download Sample File</a>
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