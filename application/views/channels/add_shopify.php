<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Shopify Add Information
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                        <h5 class="text-success">Use the following instructions to integrate Shopify:</h5>
                        <ol class="pl-lg amazon-ints">
                            <li>Login to Shopify Admin Panel.</li>
                            <li>Go to Apps.</li>
                            <li>Click on Develop Apps for your Store Button.</li>
                            <li>Click on Create a App.</li>
                            <li>Enter App name in Popup and click on Create App.</li>
                            <li>Click on Configure Admin API Scope Button</li>
                            <li>Search Order,Shipping, Assigned Fullfillment Orders, Order editing and give permission both (Read and Write)</li>
                            <li>Now Click on Save Button and then Click on Install Apps Button</li>
                            <li>Here you will find Shopify Reveal token Once, API Key, Shared Secret.</li>
                            <li>Copy the identifiers and integrate the channel.</li>
                        </ol>
                    </div>
                    <iframe src="https://www.youtube.com/embed/QtxUipbKoLk" title="Xpressbees integration with Shopify" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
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
                    <?php if (empty($channel) || $channel->integration_type != 'auto') { ?>
                        <div class="form-group">
                            <label>Admin API Access token</label>
                            <input type="password" class="form-control" name="api_password" value="<?= set_value('api_password', !empty($channel->api_field_3) ? $channel->api_field_3 : ''); ?>" placeholder="Enter Password">
                        </div>
                        <div class="form-group">
                            <label>API Key</label>
                            <input type="text" class="form-control" name="api_key" value="<?= set_value('api_key', !empty($channel->api_field_2) ? $channel->api_field_2 : ''); ?>" placeholder="Enter API Key">
                        </div>
                        <div class="form-group">
                            <label>Shared Secret</label>
                            <input type="password" class="form-control" name="shared_secret" value="<?= set_value('shared_secret', !empty($channel->api_field_4) ? $channel->api_field_4 : ''); ?>" placeholder="Enter Shared Secret">
                        </div>
                        <div class="form-group">
                            <label>Store URL</label>
                            <input type="text" class="form-control" name="host" value="<?= set_value('host', !empty($channel->api_field_1) ? $channel->api_field_1 : ''); ?>" placeholder="Enter Store URL">
                            <small id="passwordHelpBlock" class="form-text text-muted">
                                Store URL should be like <b>yourstore.myshopify.com</b>
                            </small>
                        </div>
                    <?php } ?>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('auto_fulfill', '1', set_value('auto_fulfill', (isset($channel->auto_fulfill)) ? $channel->auto_fulfill : '1'), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled1">Fulfill orders <small>(Enabling this will auto fulfill order in Shopify when an order is shipped with Xpressbees)</small></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('auto_cancel', '1', set_value('auto_cancel', (isset($channel->auto_cancel)) ? $channel->auto_cancel : '1'), 'class="custom-control-input" id="customCheckDisabled2"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled2">Cancel orders <small>(Enabling this will auto cancel order in Shopify when order is cancelled in Xpressbees)</small></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('auto_cod_paid', '1', set_value('auto_cod_paid', (isset($channel->auto_cod_paid)) ? $channel->auto_cod_paid : '1'), 'class="custom-control-input" id="customCheckDisabled3"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled3">Mark as paid <small>(Mark COD orders as paid in Shopify when orders are delivered to customer)</small></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('accept_fulfilled', '1', set_value('accept_fulfilled', (isset($channel->accept_fulfilled)) ? $channel->accept_fulfilled : '1'), 'class="custom-control-input" id="customCheckDisabled4"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled4">Accept Fulfilled Order <small>(By enabling this order will automatically get fulfilled at Xpressbees when fulfilled by customer from your store.)</small></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>