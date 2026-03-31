
<div class="row">
    <div class="col-md-6 col-lg-4">
        <div class="card m-b-30">
            <div class="card-body">
                <div class="text-center ">
                    <img src="assets/channel_icons/shopify.jpg" class="rounded-circle" width="80" alt="">
                </div>
                <h4 class="text-center m-t-20">
                    Shopify
                </h4>
                <div class="text-center p-b-20">
                    <a class="btn btn-primary" href="channels/add/shopify">Integrate</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card m-b-30">
            <div class="card-body">
                <div class="text-center ">
                    <img src="assets/channel_icons/woocommerce.png" class="rounded-circle" width="80" alt="">
                </div>
                <h4 class="text-center m-t-20">
                    Woocommerce
                </h4>
                <div class="text-center p-b-20">
                    <a class="btn btn-primary" href="channels/add/woocommerce">Integrate</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card m-b-30">
            <div class="card-body">
                <div class="text-center ">
                    <img src="assets/channel_icons/magento.png" class="rounded-circle" width="80" alt="">
                </div>
                <h4 class="text-center m-t-20">
                    Magento 2
                </h4>
                <div class="text-center p-b-20">
                    <a class="btn btn-primary" href="channels/add/magento2" >Integrate</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card m-b-30">
            <div class="card-body">
                <div class="text-center ">
                    <img src="assets/channel_icons/storehippo.png" class="rounded-circle" width="80" alt="">
                </div>
                <h4 class="text-center m-t-20">
                    Store Hippo
                </h4>
                <div class="text-center p-b-20">
                    <a class="btn btn-primary" href="channels/add/storehippo" >Integrate</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card m-b-30">
            <div class="card-body">
                <div class="text-center ">
                    <img src="assets/channel_icons/kartrocket.png" class="rounded-circle" width="80" alt="">
                </div>
                <h4 class="text-center m-t-20">
                    Kartrocket
                </h4>
                <div class="text-center p-b-20">
                    <a class="btn btn-primary" href="channels/add/kartrocket" >Integrate</a>
                </div>
            </div>
        </div>
    </div>
    <?php
//     if($user_details->id== 6046 || $user_details->id==70735 || $user_details->id==74132 || $user_details->id==80046) 
//    { ?>
    <div class="col-md-6 col-lg-4">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="text-center ">
                        <img src="assets/channel_icons/amazon.jpg" class="rounded-circle" width="80" alt="" style="height: 75px;">
                    </div>
                    <h4 class="text-center m-t-20">
                    Amazon
                    </h4>
                    <div class="text-center p-b-20">
                        <a class="btn btn-primary" href="channels/add/amazon" >Integrate</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
//    }
        ?>
    <?php
        if($user_details->is_franchise == 'yes')
        {
    ?>
        <div class="col-md-6 col-lg-4">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="text-center ">
                        <img src="assets/channel_icons/custom_api.jpg" class="rounded-circle" width="80" alt="" style="height: 75px;">
                    </div>
                    <h4 class="text-center m-t-20">
                    Custom Api
                    </h4>
                    <div class="text-center p-b-20">
                        <a class="btn btn-primary" href="channels/add/franchise_api">Integrate</a>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    else
    {
    ?>
        <div class="col-md-6 col-lg-4">
            <div class="card m-b-30">
                <div class="card-body">
                    <div class="text-center ">
                        <img src="assets/channel_icons/custom_api.jpg" class="rounded-circle" width="80" alt="" style="height: 75px;">
                    </div>
                    <h4 class="text-center m-t-20">
                    Custom Api
                    </h4>
                    <div class="text-center p-b-20">
                        <a class="btn btn-primary" href="channels/add/custom_api" >Integrate</a>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    
</div>
