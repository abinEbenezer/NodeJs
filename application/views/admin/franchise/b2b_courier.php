<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Create/Edit Franchise Courier
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    General Information
                    <span class="float-right">
                        <a href="<?php echo base_url().'admin/franchise/index/'.$user_id?>" title="Back"><i class="mdi mdi-arrow-left"></i></a>
                    </span>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="<?= current_url(); ?>">
                    <input type="hidden" name="api_field_6" value="b2b" />
                    <input type="hidden" name="api_field_7" value="surface" />
                    <?php if(empty($id) && empty($user_id)) { ?>
                    <div class="form-group">
                        <label>Seller Name</label>
                        <select name="user_id" class="form-control getUserlist" required style="width: 100% !important;">
                            <option value="">Select Seller</option>
                        </select>
                    </div>
                    <?php } else { ?>
                    <div class="form-group">
                        <label>Seller Name</label>
                        <input type="hidden" name="user_id" value="<?= $user_id; ?>" readonly />
                        <input type="text" class="form-control" value="<?= $user->fname . ' ' . $user->lname; ?>" readonly />
                    </div>
                    <?php } ?>

                    <div class="form-group">
                        <label>Courier Name</label>
                        <input type="text" class="form-control" name="name" value="<?= set_value('name', !empty($courier->name) ? $courier->name : ''); ?>" placeholder="Enter Courier Name" required />
                    </div>

                    <div class="form-group">
                        <label>API Key</label>
                        <input type="text" class="form-control" name="api_field_1" value="<?= set_value('api_field_1', !empty($courier->api_field_1) ? $courier->api_field_1 : ''); ?>" placeholder="Enter API Key" required />
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <?php 
                            $status = set_value('status', ($courier->status != '') ? $courier->status : '');
                            ?>
                            <option value="">Select</option>
                            <option <?php if ($status == '1') { ?> selected="" <?php } ?> value="1">Enable</option>
                            <option <?php if ($status == '0') { ?> selected="" <?php } ?> value="0">Disable</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>