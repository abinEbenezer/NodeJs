<div class="row m-t-30">
    <div class="col-sm-6">
        <?php if (in_array('weight_upload', $user_details->permissions)) { ?>
            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="exampleFormControlFile1">Weight Reconciliation CSV File</label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small id="passwordHelpBlock" class="form-text">
                            <a href="assets/weight_file.csv?v=1" class="text-info">Download Sample File</a>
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