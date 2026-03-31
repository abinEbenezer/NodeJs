<?php if (in_array('franchise_awb_import', $user_details->permissions)) { ?>
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6><i class="mdi mdi-checkbox-intermediate"></i> Franchise AWBs</h6>
                    </div>
                    <div class="col-sm-6 text-right">
                        <span class="float-right">
                            <a href="<?php echo base_url().'admin/franchise/index/'.$user_id?>" title="Back"><i class="mdi mdi-arrow-left"></i></a>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                    <li class="nav-item">
                        <a class="nav-link active" href="javascript:;"><i class="mdi mdi-upload"></i> Import/Upload AWBs</a>
                    </li>
                </ul>
                <div class="row m-t-30">
                    <div class="col-sm-3">
                        <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                            <input type="hidden" name="user_id" value="<?= $user_id; ?>" />
                            <input type="hidden" name="courier_id" value="<?= $courier_id; ?>" />
                            <input type="hidden" name="order_type" value="<?= $order_type; ?>" />
                            <div class="form-row">
                                <div class="col-sm-12 p-b-5">
                                    Seller : <b><?= $user->company_name; ?> ( <?= $user->fname . ' ' . $user->lname; ?> )</b>
                                </div>
                                <div class="col-sm-12 m-t-10">
                                    Courier : <b><?= $courier->name; ?></b>
                                </div>
                                <div class="col-sm-12 m-t-15">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" name="is_parent_child" required value="parent" checked class="custom-control-input" id="customCheckDisabled2">
                                        <label class="custom-control-label" for="customCheckDisabled2">Parent AWB</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" name="is_parent_child" required value="child" class="custom-control-input" id="customCheckDisabled1">
                                        <label class="custom-control-label" for="customCheckDisabled1">Child AWB</label>
                                    </div>
                                </div>
                                <div class="form-group col-sm-12 m-t-15">
                                    <label for="exampleFormControlFile1">CSV File</label>
                                    <input type="file" required="" name="importFile" class="form-control-file">
                                    <small class="form-text">
                                        <a href="<?= $this->config->item("s3_base_url");  ?>assets/b2b_awb_format.csv" class="text-info">Download Sample File</a>
                                    </small>
                                </div>
                                <div class="form-group col-sm-6">
                                    <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Upload</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>