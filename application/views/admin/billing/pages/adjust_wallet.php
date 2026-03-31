<div class="row m-t-30">
    <div class="col-sm-12 m-b-30">
        <b>Please select a seller to proceed</b>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <select name="filter[seller_id]" class="form-control js-select2 form-control-sm" onchange='show_user_page(this.value)' style="width: 100% !important;">
                <option value="">Select Seller</option>
                <?php
                foreach ($users as $values)
                {
                ?>
                    <option value="<?php echo $values->id; ?>"><?= $values->id; ?> - <?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                <?php
                }
                ?>
                <!-- <option value="<?= !empty($filter['seller_id']) ? $filter['seller_id'] : '' ?>"> <?= !empty($seller_name) ? $seller_name : '' ?> </option> -->
            </select>
        </div>
    </div>
    <?php if (in_array('billing_wallet_adjustment_bulk', $user_details->permissions)){?>
    <div class="col-sm-3" style="margin-top: 4px;">
    or &nbsp;&nbsp;&nbsp;&nbsp; <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".bulk_action_popup"><i class="mdi mdi-arrow-up-bold-circle"></i> Bulk Import</button>
    </div>
    <?php
    }
    ?>
</div>

<div class="modal fade bulk_action_popup" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Bulk Action</h5>
            </div>
            <div class="modal-body">
                <form method="post" action="<?= base_url('admin/billing/bulk_action_import'); ?>" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group files">
                                <label>Attachments </label>
                                <input type="file" name="importFile" id="filetoupload" class="form-control">
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" id="close" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <div class="col-sm-12 p-b-10 border-top p-t-20">
                            Download sample upload file:<br />
                            <a class="text-info" href="assets/wallet_adjuestment.csv">Download</a><br />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function show_user_page(user_id = false) {
        var page_url = '<?= current_url(); ?>/' + user_id;
        window.location.href = page_url;
    }
    $('#document').ready(function(){
        $('#close').on('click', function(){
            $('#filetoupload').val('');
    });
});
</script>