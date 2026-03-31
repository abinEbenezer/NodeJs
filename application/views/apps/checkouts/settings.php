<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-cart-outline"></i> Abandoned Checkouts - Settings
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">

                    </div>

                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= current_url(); ?>">

                    <div class="row">
                        <div class="col-sm-12 m-b-10">
                            <label for="inputPassword" class="col-form-label">Select the channels to enable Abandoned</label>
                        </div>
                        <?php
                        if (!empty($stores)) {
                            foreach ($stores as $store) {
                        ?>
                                <div class="col-sm-4">
                                    <div class="alert alert-success fade show" role="alert">
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <?= form_checkbox('stores[]', $store->id, set_value(false, $store->abandoned_checkouts ? true : false), 'class="custom-control-input" id="customCheckDisabled' . $store->id . '"'); ?>
                                            <label class="custom-control-label" for="customCheckDisabled<?= $store->id ?>"> <?= $store->channel_name; ?></label>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                        } else {
                            ?>
                            <div class="col-sm-4">
                                <div class="alert alert-danger fade show" role="alert">
                                    Please add a shopify channel.
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                    </div>

                    <div class="row m-t-20">
                        <div class="col-sm-12 text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
            </div>

        </div>
    </div>
</div>