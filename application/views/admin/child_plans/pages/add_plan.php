<div class="row m-t-15">
    <div class="col-sm-12">
        <form action="<?= current_url(); ?>" method="post" class="needs-validation">
            <div class="row">
                <div class="col-sm-12 ">
                    <div class="col-sm-4 ">
                        <h5 class="text-left p-b-10 fw-400">Add New Pricing Plan</h5>
                        <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                            <div class="form-row">
                              
                                <div class="form-group col-sm-12">
                                    <label>Plan Name</label>
                                    <input type="text" required="" name="name"
                                        value="<?= set_value('name', (!empty($plan_details->plan_name) ? $plan_details->plan_name : '')) ?>"
                                        class="form-control" placeholder="">
                                </div>

                                <!-- <div class="form-group col-sm-12">

                                    <select required name='child_id' id="child_id"
                                        class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select Consigner</option>
                                        <?php

                                        foreach ($customer as $a) {

                                        ?>
                                        <option value="<?= $a->id; ?>"><?= $a->fname . '-' . $a->phone; ?></option>
                                        <?php } ?>
                                    </select>
                                </div> -->

                                <div class="form-group">
                                    <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Add
                                        Plan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>