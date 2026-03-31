<?php
$filter_fields = array(
    '0' => 'Disable',
    '1' => 'Enable'
);
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-deskphone"></i> IVR - Automated Call Solution
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">

                    </div>

                </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?= current_url(); ?>">

                    <div class="row">
                        <div class="col-sm-12 bg-info text-white p-t-10 m-b-10">
                            <p><b>IVR Call Charges Applied (~60 Paise/Minute)</b></p>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">

                                <label for="inputPassword" class="col-form-label">IVR for Orders</label>
                                <?php
                                $js = 'class="custom-select"';
                                echo form_dropdown("orders_ivr", $filter_fields, (!empty($ivr->orders_ivr)) ? $ivr->orders_ivr : '0', $js);
                                ?>
                            </div>
                            <div class="form-group">

                                <label for="inputPassword" class="col-form-label">IVR for NDR</label>
                                <?php
                                $js = 'class="custom-select"';
                                echo form_dropdown("ndr_ivr", $filter_fields, (!empty($ivr->ndr_ivr)) ? $ivr->ndr_ivr : '0', $js);
                                ?>
                            </div>
                            <div class="form-group">

                                <label for="inputPassword" class="col-form-label">IVR for Abandoned</label>
                                <?php
                                $js = 'class="custom-select"';
                                echo form_dropdown("abandoned_ivr", $filter_fields, (!empty($ivr->abandoned_ivr)) ? $ivr->abandoned_ivr : '0', $js);
                                ?>
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>



            </div>

        </div>
    </div>
</div>
</div>