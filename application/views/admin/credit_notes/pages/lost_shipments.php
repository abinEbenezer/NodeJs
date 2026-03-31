<?php if (in_array('lost_damaged_cn', $user_details->permissions)) { ?>
    <div class="row m-t-30">
        <div class="col-sm-12 m-b-20">
            <b>CN against Lost & Damaged shipments</b>
            <p>Check upload status in file downloaded after update</p>
        </div>

        <div class="col-sm-6">

            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="exampleFormControlFile1"></label>
                        <input type="file" required="" name="importFile" class="form-control-file">
                        <small id="passwordHelpBlock" class="form-text">
                            <a href="<?= $this->config->item("s3_base_url");  ?>assets/lost_damaged_cn.csv?v=1" class="text-info">Download Sample File</a>
                        </small>
                    </div>
                    <div class="form-group col-sm-6">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Upload</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
<?php } ?>