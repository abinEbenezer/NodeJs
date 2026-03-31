<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Amazon Information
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
                        <label>Seller Id *</label>
                        <input type="text" required class="form-control" name="amazon_seller_id" value="<?= set_value('amazon_seller_id', !empty($channel->api_field_3) ? $channel->api_field_3 : ''); ?>" placeholder="Enter Seller Id">
                    </div>
                    <div class="form-group">
                        <label>MWS Auth Token *</label>
                        <input type="text" required class="form-control" name="amazon_auth_token" value="<?= set_value('amazon_auth_token', !empty($channel->api_field_6) ? $channel->api_field_6 : ''); ?>" placeholder="Enter MWS Auth Token">
                    </div>
                   
                    <br />
                    <hr />
                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
