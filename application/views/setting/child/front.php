<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-settings"></i> Settings
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                    </div>
                </div>
            </div>
            <div class="card-body bg-secondary">
                <div class="row">
                    <?php if (in_array('settings', $user_details->permissions)) { ?>
                        <div class="col-lg-4">
                            <a href="channels">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Channels</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-store mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Import orders from your online store</h6>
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