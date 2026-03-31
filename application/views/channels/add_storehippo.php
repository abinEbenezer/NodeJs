<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    StoreHippo Information 
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                    <h5 class="text-success">Use the Following Instructions to <strong style="color: blueviolet;"> Integrate Store Hippo: </strong></h5>
                    </div>
                    <iframe src="https://www.youtube.com/embed/waIdnPRrZHs" title="Store Hippo Integration with Xpressbees" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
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
                        <label>StoreHippo Store Name</label>
                        <input type="text" class="form-control" name="host" value="<?= set_value('host', !empty($channel->api_field_1) ? $channel->api_field_1 : ''); ?>" placeholder="Store name Only">
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            Use <b>StoreName</b> from https://<b>StoreName</b>.storehippo.com/
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Access Key</label>
                        <input type="password" class="form-control" name="api_key" value="<?= set_value('api_key', !empty($channel->api_field_2) ? $channel->api_field_2 : ''); ?>" placeholder="Access Key">
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
