<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    KartRocket Information 
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                        <h5 class="text-success">Use the following instructions to integrate KartRocket:</h5>

                    </div>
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
                        <input type="text" class="form-control" name="host" value="<?= set_value('host', !empty($channel->api_field_1) ? $channel->api_field_1 : ''); ?>" placeholder="Store URL including http(s)">
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            http://yourstore.com
                        </small>
                    </div>
                    <div class="form-group">
                        <label>API Key</label>
                        <input type="password" class="form-control" name="api_key" value="<?= set_value('api_key', !empty($channel->api_field_2) ? $channel->api_field_2 : ''); ?>" placeholder="API Key">
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <?= form_checkbox('auto_fulfill', '1', set_value('auto_fulfill', (isset($channel->auto_fulfill)) ? $channel->auto_fulfill : '1' ), 'class="custom-control-input" id="customCheckDisabled1"'); ?>
                            <label class="custom-control-label" for="customCheckDisabled1">Fulfill orders <small>(Enabling this will auto fulfill order in KartRocket when an order is shipped with Xpressbees)</small></label>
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
