<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-8">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-account"></i> CRM
                        </h4>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="row m-t-30">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header bg-dark text-white" id="headingOne">
                                <h4 class="mb-0">
                                    Verified Orders
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body">
                                    <form action="<?= current_url() ?>"  method="post" autocomplete="false">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="row ">
                                                    <div class="col-sm-12">
                                                        <h6>Auto verify new orders which follow all the below selected rules</h6>
                                                    </div>

                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Mobile number is of 10 digit
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="custom-control custom-checkbox">
                                                            <?= form_checkbox('mobile_length', '1', set_value('mobile_length', !empty($filled->mobile_length) ? true : false), 'class="custom-control-input" id="customCheck1"'); ?>
                                                            <label class="custom-control-label" for="customCheck1"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Pincode is 6 digit
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <div class="custom-control custom-checkbox">
                                                            <?= form_checkbox('pincode_length', '1', set_value('pincode_length', !empty($filled->pincode_length) ? true : false), 'class="custom-control-input" id="customCheck2"'); ?>

                                                            <label class="custom-control-label" for="customCheck2"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Customer name minimum words count
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text"  name="customer_name_words_count" value="<?= set_value('customer_name_words_count', !empty($filled->customer_name_words_count) ? $filled->customer_name_words_count : '') ?>" class="form-control" placeholder="">

                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Customer name does not contains words
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <textarea  name="customer_name_negative_words"  class="form-control" placeholder=""><?= set_value('customer_name_negative_words', !empty($filled->customer_name_negative_words) ? $filled->customer_name_negative_words : '') ?></textarea>
                                                            <small id="passwordHelpBlock" class="form-text text-muted">
                                                                Comma(,) separated list of words
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Shipping Address minimum words count
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <input type="text"  name="address_words_count" value="<?= set_value('address_words_count', !empty($filled->address_words_count) ? $filled->address_words_count : '') ?>" class="form-control" placeholder="" autocomplete="off">
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Shipping address does not contains words
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <textarea  name="address_negative_words" value="" class="form-control" placeholder=""><?= set_value('address_negative_words', !empty($filled->address_negative_words) ? $filled->address_negative_words : '') ?></textarea>
                                                            <small id="passwordHelpBlock" class="form-text text-muted">
                                                                Comma(,) separated list of words
                                                            </small>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        Pincode Does Not Starts With
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <textarea  name="pincode_not_start_with" value="" class="form-control" placeholder=""><?= set_value('pincode_not_start_with', !empty($filled->pincode_not_start_with) ? $filled->pincode_not_start_with : '') ?></textarea>
                                                            <small id="passwordHelpBlock" class="form-text text-muted">
                                                                Comma(,) separated list of pincodes
                                                            </small>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row border-bottom p-all-15">
                                                    <div class="col-sm-6">
                                                        No repeat customer in
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <?php
                                                            $dropdown_values = array(
                                                                '' => 'Select',
                                                                '7' => 'Last 7 Days',
                                                                '10' => 'Last 10 Days',
                                                                '15' => 'Last 15 Days',
                                                                '30' => 'Last 1 Month'
                                                            );
                                                            echo form_dropdown('repeat_customer', $dropdown_values, set_value('repeat_customer', !empty($filled->repeat_customer) ? $filled->repeat_customer : ''), 'class="form-control"');
                                                            ?>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row p-all-15">
                                                    <div class="col-sm-12 text-center">
                                                        <div class="form-group text-center m-t-30">
                                                            <button class="btn btn-primary">Save</button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
