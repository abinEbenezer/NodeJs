<form method="post" action="<?= current_url(); ?>">
    <div class="row">
        
        <div class="col-sm-12">
            <div class="row m-b-10">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Website URL</label>
                        <input type="text" name="website_url" class="form-control" value="<?= set_value('website_url', !empty($aftership_data->website_url) ? $aftership_data->website_url : ''); ?>">
                    </div>
                </div>
                <div class="col-sm-3">
                <div class="form-group">
                        <label>Support Phone Number</label>
                        <input type="text" name="support_phone"  class="form-control" value="<?= set_value('support_phone', !empty($aftership_data->support_phone) ? $aftership_data->support_phone : ''); ?>" min="10" maxlength="10">
                    </div>
                </div>
            </div>
        </div> 
        <div class="col-sm-12">
            <div class="row m-b-10">
                <div class="col-sm-3">
                <div class="form-group">
                        <label>Support Email</label>
                        <input type="text" name="support_email" class="form-control" value="<?= set_value('support_email', !empty($aftership_data->support_email) ? $aftership_data->support_email : ''); ?>">
                    </div>
                </div>
                <div class="col-sm-3">
                <div class="form-group">
                        <label>Privacy Policy Link</label>
                        <input type="text" name="privacy_policy_link" class="form-control" value="<?= set_value('privacy_policy_link', !empty($aftership_data->privacy_policy_link) ? $aftership_data->privacy_policy_link : ''); ?>">
                    </div>
                </div>
            </div>
        </div> 
        <div class="col-sm-12">
            <div class="row m-b-10">
                <div class="col-sm-3">
                <div class="form-group">
                        <label>Logo</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFile">
                            <input type="hidden" name="logo" value="<?= set_value('logo', !empty($aftership_data->logo) ? $aftership_data->logo : ''); ?>" id="logo_field">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                        <!-- <br /><br /> -->
                   </div>
                </div>
                <div class="col-sm-3 m-2">
                <div class="form-group m-4">
                <div class="custom-control custom-checkbox custom-control-inline">
                      
                        <?= form_checkbox('show_label', '1', set_value('show_label', (isset($aftership_data->show_label)) ? $aftership_data->show_label : '1' ), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled1">Apply Same Logo on the Label</label>
                  </div>
                    </div>
                </div>
            </div>
        </div> 
        <div class="col-sm-12">
            <div class="row m-b-10">
                <div class="col-sm-3">
                <div class="col-sm-3">
                <div class="form-group">
                <img src="assets/aftership/<?= set_value('logo', !empty($aftership_data->logo) ? $aftership_data->logo : 'no-image.png'); ?>" id="logo_preview" width="100px" height="100px">
                      </div>
                </div>
            </div>
        </div> 
        <div class="col-sm-12">
            <div class="row m-b-10">
                <div class="col-sm-3">
                <div class="form-group">
        <button class="btn btn-primary">Submit</button>
        </div>
                        
                
            </div>
        </div> 

        
    </div>
</form>

<script>
    
    $(".custom-file-input").on("change", function() {
        var file_data = $(this).prop('files')[0];
        var form_data = new FormData();
        form_data.append('file', file_data);
        $.ajax({
            url: 'apps/aftership/upload_logo',
            type: "POST",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.error)
                    alert(data.error);
                if (data.success) {
                    $("#logo_preview").attr('src', 'assets/aftership/' + data.success);
                    $("#logo_field").val(data.success);
                }
            }
        });
    });
</script>