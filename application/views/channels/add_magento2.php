<?php
$magento_status = array(
    'pending' => 'Pending',
    'processing' => 'Processing',
    'holded' => 'On Hold',
    'completed' => 'Completed',
    'canceled' => 'Cancelled',
    'closed' => 'Closed',
    'fraud' => 'Suspected Fraud',
    'pending_payment' => 'Pending Payment'
);?>
<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Magento 2 Information 
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                        <h5 class="text-success">Use the following instructions to integrate Magento V2.x:</h5>

                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                    <ol class="pl-lg amazon-ints">
                    <li>Login to Magento Admin Panel.</li>
                    <li>Go to System > Permissions > User roles > Click on "Add New role" Button.
                    </li><b>In Role section: </b></br>
                    Enter "XpressbeesRole" in role name field (Role Info Tab).
                    Select "Custom" in Resource Access field (Role Resources Tab).<br/>
                    Select "Sales" in Resource field.<br/>
                    Click on "Save role" shown at the top right corner<br/>
                    </li> 
                    <li>Go to System > Permissions > All Users > Click on "Add New User" Button.</li>    
                    <b>In User section: </b></br>
                        Under User Info tab, fill all required info user name, first name etc.<br>
                        Then click on "User role", for example XpressbeesRole to give access .
                         <br/>
                         Click on "Save user" shown at the top right corner.<br/>
                    </li> 
                    </li><b>In Integration Info section: </b><br/> 
                            <li>Copy User Name,Password and paste in the form given here.</li>
                        </ol>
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
                        <input type="text" required class="form-control" name="channel_name" placeholder="Channel Name" value="<?= set_value('channel_name', !empty($channel->channel_name) ? $channel->channel_name : ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Store URL</label>
                        <input type="text" required class="form-control" name="host" value="<?= set_value('host', !empty($channel->api_field_1) ? $channel->api_field_1 : ''); ?>" placeholder="Store URL including http(s)">
                        <small id="passwordHelpBlock" class="form-text text-muted">
                            http://yourstore.com
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" required class="form-control" name="consumer_api_key" value="<?= set_value('consumer_api_key', !empty($channel->api_field_2) ? $channel->api_field_2 : ''); ?>" placeholder="Username">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" required class="form-control" name="consumer_api_secret" value="<?= set_value('consumer_api_secret', !empty($channel->api_field_3) ? $channel->api_field_3 : ''); ?>" placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label>Order Status to Fetch (Type to create your own status)</label>
                        <?php
                        $js = 'required multiple class="form-control js-example-tokenizer"';
                        echo form_dropdown('status_to_fetch[]', $magento_status, set_value('status_to_fetch', !empty($channel->status_to_fetch) ? explode(',', $channel->status_to_fetch) : array('pending', 'processing')), $js);
                        ?>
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