<div class="row">
<div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">

                </h5>
            </div>
            <div class="card-body">
                <p><b>Webhooks are event notifications sent to URLs of your choice. Use these to receive real time shipment updates in your system.</b></p>
                <p><b>Name:</b> Used to easily identify webhook.</p>
                <p><b>Delivery URL:</b> URL where the webhook payload is delivered.</p>
                <p><b>Secret:</b> The Secret Key generates a hash of the delivered webhook and is provided in the request headers. No hash generated if left blank.</p>
                <p><b>Status:</b> Set to Active (delivers payload), Paused (does not deliver), or Disabled (does not deliver due delivery failures).</p>
                <p></p>
                <p><b>Timeout:</b> System has a five second timeout period. It waits five seconds for a response to each request to a webhook. If there is no response, or an error is returned, then request is marked as failed. If there are 100 consecutive failures, then the webhook automatically get disabled.</p>
                <p><b>Webhook Response:</b> Your webhook acknowledges that it received data by sending a 200 OK response. Any response outside of the 200 range, including 3XX HTTP redirection codes, indicates that you did not receive the webhook. System does not follow redirects for webhook notifications and considers them to be an error response.</p>

                <p><b>Verifying Webhooks: </b> Webhooks data can be verified by calculating a digital signature. Each webhook request includes a base64-encoded X-Hmac-SHA256 header, which is generated using the secret key along with the data sent in the request. Here is sample hash generation method:
                    <br />
                    <code>$hash = base64_encode(hash_hmac('sha256', 'webhook_data_here', 'your_secret_here', true));</code>
                </p>

                <p><b>Sample Payload:</b><br />
                    <code>
                        {
                        "awb_number": "4152912381315",
                        "status": "in transit",
                        "event_time": "2021-02-26 16:19:59",
                        "location": "Delhi",
                        "message": "Reached at nearest hub",
                        "rto_awb": ""
                        }
                    </code>
                </p>


            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Create Webhook
                </h5>
            </div>
            <div class="card-body">

                <form method="post" action="<?= current_url(); ?>">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" class="form-control" required="" name="name" value="<?= set_value('name', !empty($webhook->name) ? $webhook->name : ''); ?>" placeholder="Webhook Name" />
                    </div>
                    <div class="form-group">
                        <label>Delivery URL *</label>
                        <input type="text" class="form-control" required="" name="url" value="<?= set_value('url', !empty($webhook->url) ? $webhook->url : ''); ?>" placeholder="Webhook URL" />
                    </div>
                    <div class="form-group">
                        <label>Secret</label>
                        <input type="text" class="form-control" required="" name="secret" value="<?= set_value('secret', !empty($webhook->secret) ? $webhook->secret : ''); ?>" placeholder="Webhook Name" />
                    </div>

                    <div class="form-group">
                        <label>Status</label>

                        <?php
                        $status = array(
                            '1' => 'Active',
                            '0' => 'Paused',
                            '2' => 'Disabled'
                        );
                        $js = "class='form-control custom-select' required";
                        echo form_dropdown('status', $status, set_value('status', isset($webhook->status) ? $webhook->status : '0'), $js);
                        ?>


                    </div>


                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>