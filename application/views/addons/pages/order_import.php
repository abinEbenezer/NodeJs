<div class="row m-t-30">
    <div class="col-sm-6">
            <form method="post" action="<?php echo base_url('pincode_serviceability/OrderImport') ?>" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="exampleFormControlFile1">Company Name</label>
                        <input type="text" required="" name="company_name" class="form-control" maxlength="10" placeholder="Enter Company Name">
                        <br/>
                        <label for="exampleFormControlFile1">Upload</label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small id="passwordHelpBlock" class="form-text">
                        <a href="<?= $this->config->item("s3_base_url");  ?>assets/order_import_file.csv?v=1" class="text-info">Download Sample File</a>
                        </small>                    
                    <div class="form-group">
                        <button type="submit" id="upload_submit" style="margin-top: 20px;" class="btn btn-primary">Upload</button>
                    </div>
                    </div>
                </div>
            </form>
    </div>
</div>

<!-- <script>
     $("#upload_submit").submit(function(event) {
        event.preventDefault();
        var formData = new FormData(this);
         // console.log(formData);
        $.ajax({
            url: "pincode_serviceability/OrderImport",
            type: "POST",
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                alert(data);
                if (data.success) {
                    alert(data.success);
                } else {
                    alert(data.error);
                }
            }
        });
    });
</script> -->