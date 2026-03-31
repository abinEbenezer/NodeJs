<div class="row m-t-30">
    <div class="col-sm-6">
        <?php if (in_array('cargo_import_pincodes', $user_details->permissions)) { ?>
            <?php 
                    // $id=$this->config->item('Cargo_pincode_access_Userid');
                    // if (in_array($userId, $id)){ ?>
            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                <div class="form-row">                
                    <div class="form-group col-sm-12 m-t-30">
                        <label for="exampleFormControlFile1">Pincodes CSV File</label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small id="passwordHelpBlock" class="form-text">
                            <a href="<?= $this->config->item("s3_base_url");  ?>assets/Cargo_pincode_format.csv?v=1" class="text-info">Download Sample File</a>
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