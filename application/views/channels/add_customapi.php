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
                Custom Api Information 
                </h5>
            </div>
            <div class="card-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                        <!-- <h5 class="text-success">Use the following instructions to integrate Custom Api:</h5> -->
                        <h5 class="text-success">Getting Started Follow below given steps to get started:</h5>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix mt-lg pr-lg ng-scope">
                    <ol class="pl-lg amazon-ints">
                    
                    <li>    
                    <b>Getting Started Follow below given steps to get started: </b></br>
                    Authentication Use your email and password to generate token using Users->Login endpoint. 
                         <br/>
                         
                    </li> 
                    <li>Use generated token in request header as Authorization: Bearer {token} with each API request.<br>
                    Support All the necessary information on integration is laid out in this document.Please read it thoroughly.</li>
                    <li> 
                    For any integration and API related support, you can feel free to drop us an email at wallet.support@xpressbees.com. <br> 
                    </li>
                    <!-- </li><b>In Integration Info section: </b><br/>  -->
                            <li>
                            Request Format Any data sent in any API endpoints is raw JSON format. No POST/GET data is accepted.
                                <!-- <a style="color:red" href="<?php echo base_url('')?>assets/custom_api/apidoc.pdf"  target="_blank">Use this link for rest of details</a> -->
                            </li>
                            <li class="text-success"><h5>API Documentation (Old - One endpoint to Create Shipment, Order, Shipping label, Manifest ): <a style="color:red" href="<?php echo $this->config->item("s3_base_url"); ?>assets/custom_api/apidoc.pdf"  target="_blank">Click Here</a></h5></li>
                            <li class="text-success"><h5>API Documentation (New - One endpoint to Create Shipment, Order, Shipping label, Manifest ): <a style="color:red" href="<?php echo $this->config->item("s3_base_url"); ?>assets/custom_api/apidoc_v1.1.5.pdf"  target="_blank">Click Here</a> <b>(Effective from 22-November-2022)</b></h5></li>
                        </ol>
                    </div>
                    </div>
            </div>
        </div>
    </div>
</div>