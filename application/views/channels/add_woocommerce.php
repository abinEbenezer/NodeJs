<?php
$wp_status = array(
    'any' => 'Any',
    'pending' => 'Pending',
    'processing' => 'Processing',
    'on-hold' => 'On Hold',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'refunded' => 'Refunded',
    'failed' => 'Failed',
    'trash' => 'Trash'
);

if (!empty($channel->status_to_fetch)) {

    foreach (explode(',', $channel->status_to_fetch) as $st_fetch) {
        if (!isset($wp_status[$st_fetch]))
            $wp_status[$st_fetch] = ucwords($st_fetch);
    }
}


if (!empty($channel->push_status_multiple)) {
    $channel->push_status_multiple = json_decode($channel->push_status_multiple);
    foreach ($channel->push_status_multiple as  $status_value) {
        $lower_name = strtolower($status_value);
        if (!isset($wp_status[$lower_name]))
            $wp_status[strtolower($lower_name)] = ucwords($lower_name);
    }
}
?>

<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    WooCommerce Information
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                        <h5 class="text-info">Use the Following Instructions to <strong style="color: blueviolet;"> Plugin Integrate in WooCommerce :</strong></h5>
                    </div>
                    <iframe src="https://www.youtube.com/embed/L5mRuNeVzHo" title="Weight and dimensions Plugin in WooCommerce" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    <h5 class="text mt-4"><strong style="color:red;">NOTE: </strong> <a style="color: blue;" href="<?php echo $this->config->item("s3_base_url"); ?>assets/plugin/xpressbees.zip">Click Here </a> to Download WooCommerce Plugin For Weight and Dimension.</h4>
                </div>
                <br>
                <hr style="color: black;border: 1px solid;">
                <br>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                        <h5 class="text-success">Use the Following Instructions to <strong style="color: blueviolet;"> Integrate WooCommerce: </strong></h5>
                    </div>
                    <iframe src="https://www.youtube.com/embed/IKI2BfaG23Q" title="Use the Following Instructions to Integrate WooCommerce" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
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
                <form method="post" action="<?= current_url(); ?>">
                    <div class="form-group">
                        <label>Channel Name</label>
                        <input type="text" class="form-control" name="channel_name" placeholder="Channel Name" value="<?= set_value('channel_name', !empty($channel->channel_name) ? $channel->channel_name : ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Store URL</label>
                        <input type="text" required class="form-control" name="host" value="<?= set_value('host', !empty($channel->api_field_1) ? $channel->api_field_1 : ''); ?>" placeholder="Store URL including http(s)">
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            http://yourstore.com
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Consumer Key</label>
                        <input type="text" required class="form-control" name="api_key" value="<?= set_value('api_key', !empty($channel->api_field_2) ? $channel->api_field_2 : ''); ?>" placeholder="Enter Consumer Key">
                    </div>
                    <div class="form-group">
                        <label>Consumer Secret</label>
                        <input type="password" required class="form-control" name="api_password" value="<?= set_value('api_password', !empty($channel->api_field_3) ? $channel->api_field_3 : ''); ?>" placeholder="Enter Consumer Secret">
                    </div>

                    <div class="m-b-10 border-top p-t-20 m-t-20">
                        <h5 class="font-secondary">
                            Map Order Status
                        </h5>
                    </div>

                    <div class="form-group">
                        <p class="m-b-0 text-muted">
                            Please mention order statuses from your WooCommerce store that you want to pull into the Xpressbees for shipping
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Order Status to Fetch</label>
                        <?php
                        $js = 'required multiple class="form-control js-example-tokenizer"';
                        echo form_dropdown('status_to_fetch[]', $wp_status, set_value('status_to_fetch', !empty($channel->status_to_fetch) ? explode(',', $channel->status_to_fetch) : array('pending', 'processing')), $js);
                        ?>
                    </div>

                    <div class="m-b-10 border-top p-t-20 m-t-20">
                        <h5 class="font-secondary">
                            Push Order Status
                        </h5>
                    </div>
                    <div class=" form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('auto_fulfill', '1', set_value('auto_fulfill', (isset($channel->auto_fulfill)) ? $channel->auto_fulfill : '1'), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled1">Push Order Status <small>(Enabling this will auto update status in your WooCommerce as per the selection below)</small></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <p class="m-b-0 text-muted">
                            Please select or create order status which you want to push on your channel.<br />
                            Make sure the same status exists in your WooCommerce dashboard.
                        </p>
                    </div>



                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend col-sm-4">
                                <span class="input-group-text bg-gray-300 col-sm-12" id="basic-addon2">Booked</span>
                            </div>
                            <?php
                            unset($wp_status['any']);
                            unset($wp_status['failed']);
                            unset($wp_status['trash']);
                            $wp_status[''] = 'No Action';
                            $js = 'required class="form-control  js-example-tokenizer"';
                            echo form_dropdown('push_status[booked]', $wp_status, set_value('push_status[booked]', !empty($channel->push_status_multiple->booked) ? $channel->push_status_multiple->booked : ''), $js);
                            ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend col-sm-4">
                                <span class="input-group-text bg-gray-300 col-sm-12" id="basic-addon2">In Transit</span>
                            </div>
                            <?php
                            $js = 'required class="form-control  js-example-tokenizer"';
                            echo form_dropdown('push_status[in_transit]', $wp_status, set_value('push_status[in_transit]', !empty($channel->push_status_multiple->in_transit) ? $channel->push_status_multiple->in_transit : ''), $js);
                            ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend col-sm-4">
                                <span class="input-group-text bg-gray-300 col-sm-12" id="basic-addon2">Delivered</span>
                            </div>
                            <?php
                            $js = 'required class="form-control  js-example-tokenizer"';
                            echo form_dropdown('push_status[delivered]', $wp_status, set_value('push_status[delivered]', !empty($channel->push_status_multiple->delivered) ? $channel->push_status_multiple->delivered : ''), $js);
                            ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend col-sm-4">
                                <span class="input-group-text bg-gray-300 col-sm-12" id="basic-addon2">RTO</span>
                            </div>
                            <?php
                            $js = 'required class="form-control  js-example-tokenizer"';
                            echo form_dropdown('push_status[rto]', $wp_status, set_value('push_status[rto]', !empty($channel->push_status_multiple->rto) ? $channel->push_status_multiple->rto : ''), $js);
                            ?>
                        </div>
                    </div>



                    <div class="m-b-10 border-top p-t-20 m-t-20">
                        <h5 class="font-secondary">
                            Map Payment Status
                        </h5>
                    </div>

                    <div class="form-group">
                        <p class="m-b-0 text-muted">
                            Map your payment gateway/titles against COD and Prepaid payments.
                        </p>
                    </div>
                    <div class="form-group">
                        <label>COD Payment Titles</label>
                        <input type="text" required class="form-control" name="cod_titles" value="<?= set_value('cod_titles', !empty($channel->cod_titles) ? $channel->cod_titles : 'cash on delivery'); ?>" placeholder="Comma Separated Titles">
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            Enter comma Separated COD payment titles like: Cash on delivery, check payments etc
                        </small>
                    </div>


                    <div class="form-group">
                        <label>Prepaid Payment Titles</label>
                        <div class="input-group mb-3">
                            <?php
                            $separator = array(
                                '' => 'Separate By',
                                ',' => 'Separate By Comma (,)',
                                '/' => 'Separate by Slash (/)',
                                '|' => 'Separate by Bar (|)',

                            );
                            $js = "class='form-control custom-select col-sm-4' required";
                            echo form_dropdown('prepaid_separator', $separator, set_value('prepaid_separator', !empty($channel->prepaid_separator) ? $channel->prepaid_separator : ''), $js);
                            ?>
                            <div class="input-group-append col-sm-8">
                                <input type="text" required class="form-control" name="prepaid_titles" value="<?= set_value('prepaid_titles', !empty($channel->prepaid_titles) ? $channel->prepaid_titles : ''); ?>" placeholder="Comma Separated Titles">
                            </div>

                        </div>
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            Enter your Prepaid payment titles using a Separator from the list
                        </small>
                    </div>


                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>