<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    EasyEcom Information
                </h5>
            </div>
            <div class="card-body">


            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    General Information
                </h5>
                <p class="m-b-0 text-muted">
                    Follow these instructions on how to add Channel
                </p>
            </div>
            <div class="card-body ">
                <form method="post" id="courier_credentials_form" action="<?= current_url(); ?>">
                    <div class="form-group">
                        <label>Channel Name *</label>
                        <input type="text" required class="form-control" name="channel_name" value="<?= set_value('channel_name', !empty($channel->channel_name) ? $channel->channel_name : ''); ?>" placeholder="Channel Name">
                    </div>
                    <div class="form-group">
                        <label>User Email *</label>
                        <input type="text" required class="form-control" name="api_email" value="<?= set_value('api_email', !empty($channel->api_field_3) ? $channel->api_field_1 : ''); ?>" placeholder="Enter User Email">
                    </div>
                    <div class="form-group">
                        <label>Api Password *</label>
                        <input type="password" required class="form-control" name="api_password" value="<?= set_value('api_password', !empty($channel->api_field_2) ? $channel->api_field_2 : ''); ?>" placeholder="Enter Api Password">
                    </div>
                    <div class="form-group">
                        <label>Channel Code *</label>
                        <input type="text" required class="form-control" name="channel_code" value="<?= set_value('channel_code', !empty($channel->api_field_3) ? $channel->api_field_3 : ''); ?>" placeholder="Enter Channel Code">
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            Add Channel Code <b>(case sensitive)</b>
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Order Type *</label>
                        <select class="form-control" name="order_type">
                            <option value="">Select Order Type</option>
                            <option value="selfship" <?= (!empty($channel->api_field_4) && $channel->api_field_4 == 'selfship') ? 'selected="selected"' : ''?>>Selfship</option>
                            <option value="easyship" <?= (!empty($channel->api_field_4) && $channel->api_field_4 == 'easyship') ? 'selected="selected"' : ''?>>Easyship</option>
                            <option value="both" <?= (!empty($channel->api_field_4) && $channel->api_field_4 == 'both') ? 'selected="selected"' : ''?>>Both</option>
                        </select>
                    </div>
                    <br />

                    <div class="m-b-10 border-top p-t-20 m-t-20">
                        <h5 class="font-secondary float-left">
                            Map Couriers
                        </h5>
                        <span class="btn float-right btn-primary btn-sm new-mapping" style="cursor: pointer;" title="Add New"><i class="mdi mdi-plus-one"></i></span>
                    </div>
                    <br />
                    <hr />
                    <div class="form-group">
                        <div class="form-group mapping-list m-t-20">
                            <?php
                            if (!empty($mappedcouriers)) {
                                $ctr = 0;
                                foreach ($mappedcouriers as $listVal) {
                            ?>
                                    <div class="input-group mb-3 courier-mapping" data-index="<?= $ctr; ?>">
                                        <div class="col-sm-6">
                                            <select class="form-control  js-example-tokenizer" name="courier[<?= $ctr; ?>][name]" required>
                                                <option value="">Select Courier</option>
                                                <?php if (!empty($user_couriers)){
                                                foreach ($user_couriers as $courier) {
                                                    ?>
                                                    <option value="<?= $courier->id; ?>" <?= ($courier->id == $listVal->courier_id) ? 'selected="selected"' : ''; ?>><?= $courier->name; ?></option>
                                                <?php  } } ?>
                                            </select>
                                        </div>
                                        <div class="input-group-prepend col-sm-5">
                                            <input type="text" class="form-control" name="courier[<?= $ctr; ?>][code]" required value="<?= $listVal->easyecom_courier_id; ?>">
                                        </div>

                                        <div class="col-sm-1">
                                            <span class="btn btn-danger btn-sm remove-this" style="cursor: pointer;" title="Remove this"><i class="mdi mdi-minus"></i></span>
                                        </div>
                                    </div>
                                    <?php $ctr++; ?>
                                <?php }
                            } else {  ?>
                                <div class="input-group mb-3 courier-mapping" data-index="0">
                                    <div class="col-sm-6">
                                        <select class="form-control js-example-tokenizer" name="courier[0][name]" required>
                                            <option value="">Select Courier</option>
                                            <?php if (!empty($user_couriers)){
                                            foreach ($user_couriers as $courier) {
                                                ?>
                                                <option value="<?= $courier->id; ?>"><?= $courier->name; ?></option>
                                            <?php } }?>
                                        </select>
                                    </div>
                                    <div class="input-group-prepend col-sm-5">
                                        <input type="text" class="form-control" name="courier[0][code]" required>
                                    </div>

                                    <div class="col-sm-1">
                                        <span class="btn btn-danger btn-sm remove-this" style="cursor: pointer;" title="Remove this"><i class="mdi mdi-minus"></i></span>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                    </div>

                    <div class="form-group" id="show_courier_apiform">

                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $('.new-mapping').on('click', function() {
        var indexName = $('.courier-mapping:last').data('index');
        $('.mapping-list').append(`<div class="input-group mb-3 courier-mapping" data-index="` + (indexName + 1) + `">
                            <div class="col-sm-6">
                                <select class="form-control js-select2 js-example-tokenizer" name="courier[` + (indexName + 1) + `][name]" required>
                                    <option value="">Select Courier</option>
                                    <?php if (!empty($user_couriers)) foreach ($user_couriers as $courier) { ?>
                                        <option value="<?= $courier->id; ?>"><?= $courier->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="input-group-prepend col-sm-5">
                                <input type="text" class="form-control" name="courier[` + (indexName + 1) + `][code]" required>
                            </div>                            
                            <div class="col-sm-1">
                                <span class="btn btn-danger btn-sm remove-this" style="cursor: pointer;" title="Remove this"><i class="mdi mdi-minus"></i></span>
                            </div>
                        </div>`);
    });

    $(document).on('click', '.remove-this', function() {
        $(this).parent().parent().remove();
    });
</script>