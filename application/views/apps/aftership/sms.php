<form method="post" action="<?= current_url(); ?>">
    <div class="row">
        <div class="col-sm-6">
            <div class="row m-b-10">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label><b>SMS Notifications</b></label>
                        <select required="" name="send_sms" class="form-control">
                            <?php
                            $send_sms = set_value('send_sms', isset($aftership_data->send_sms) ? $aftership_data->send_sms : '1');
                            ?>
                            <option <?php if ($send_sms == '1') { ?> selected="" <?php } ?> value="1">Send SMS</option>
                            <option <?php if ($send_sms == '0') { ?> selected="" <?php } ?> value="0">Do Not Send SMS</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><b>Send SMS from brand name:</b></label>
                    </div>
                    <div class="alert alert-success fade show" role="alert">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('from_name_channel', '1', set_value('from_name_channel', ((!empty($aftership_data) && $aftership_data->from_name_channel == '1') ? true : false)), 'class="custom-control-input" id="customCheckDisabled2"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled2">Use Channel Name (If Available)</label>
                        </div>
                    </div>
                    <div class="form-group text-center">
                        <b>OR</b>
                    </div>
                    <div class="form-group">
                        <label>Use Brand Name in SMS</label>
                        <input type="text" name="from_name" class="form-control" value="<?= set_value('from_name', !empty($aftership_data->sms_from_name) ? $aftership_data->sms_from_name : ''); ?>">
                    </div>


                    <div class="form-group text-center">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <b>Sample SMS:</b><br />
            Your order #1234 from BRAND-NAME has been shipped via Delhivery. Track Here: http://ordr.live/trk/XXXXXXXXXXX
        </div>

    </div>
</form>