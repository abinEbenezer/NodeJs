<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-apps"></i> Addons
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">

                    </div>
                </div>
            </div>
            <div class="card-body bg-secondary">

                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <a href="allocation">
                            <div class="card m-b-30">
                                <div class="card-header bg-dark text-white">
                                    <h5>Order Allocation Engine</h5>
                                </div>
                                <div class="card-body m-t-20">
                                    <h6 class="card-subtitle mb-2 text-muted">Set Courier priorities for your shipments</h6>
                                    <p class="text-right"><button class="btn btn-dark"><i class="mdi mdi-arrow-right"></i></button></p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <a href="apps/checkouts/settings">
                            <div class="card m-b-30">
                                <div class="card-header bg-dark text-white">
                                    <h5>Abandoned Checkouts</h5>
                                </div>
                                <div class="card-body m-t-20">
                                    <h6 class="card-subtitle mb-2 text-muted">Manage your shopify abandoned checkouts</h6>
                                    <p class="text-right"><button class="btn btn-dark"><i class="mdi mdi-arrow-right"></i></button></p>
                                </div>
                            </div>
                        </a>

                    </div>
                    <div class="col-md-6 col-lg-4">
                        <a href="apps/aftership">
                            <div class="card m-b-30">
                                <div class="card-header bg-dark text-white">
                                    <h5>Aftership</h5>
                                </div>
                                <div class="card-body m-t-20">
                                    <h6 class="card-subtitle mb-2 text-muted">Personalized Tracking Page</h6>
                                    <p class="text-right"><button class="btn btn-dark"><i class="mdi mdi-arrow-right"></i></button></p>
                                </div>
                            </div>
                        </a>

                    </div>

                    <?php //if ($user_details->id == '457' || $user_details->id == '355' || $user_details->id == '363' || $user_details->id == '464' || $user_details->id == '180' || $user_details->id == '237') { 
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <a href="apps/ivr">
                            <div class="card m-b-30">
                                <div class="card-header bg-dark text-white">
                                    <h5>IVR</h5>
                                </div>
                                <div class="card-body m-t-20">
                                    <h6 class="card-subtitle mb-2 text-muted">Automated call solution</h6>
                                    <p class="text-right"><button class="btn btn-dark"><i class="mdi mdi-deskphone"></i></button></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php // } 
                    ?>
                    <?php if ($user_details->id == '457' || $user_details->id == '355') { ?>
                        <div class="col-md-6 col-lg-4">
                            <a href="apps/pltool">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>P&L Cal</h5>
                                    </div>
                                    <div class="card-body m-t-20">
                                        <h6 class="card-subtitle mb-2 text-muted">Calculate your profit & Loss</h6>
                                        <p class="text-right"><button class="btn btn-dark"><i class="mdi mdi-arrow-right"></i></button></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php } ?>

                </div>


            </div>
        </div>
    </div>
</div>