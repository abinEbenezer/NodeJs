<?php
$courier_list = array();
foreach ($couriers as $courier) {
    $courier_list[$courier->id] = $courier;
}
?>

<div class="row">
    <div class="col-sm-6">
        <form id="pricing_calculator_form" method="post" action="<?= base_url('tools/calculate_pricing'); ?>">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Shipping Rates Calculator
                    </h5>
                </div>
                <div class="card-body ">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Pick-up Pincode *</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                                    </div>
                                    <input type="text" name="origin" class="form-control"required="" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Delivery Pincode *</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                                    </div>
                                    <input type="text" name="destination" class="form-control" required="" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Weight *</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Kg</div>
                                    </div>
                                    <input type="text" name="weight" class="form-control" required="" value="0.5" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Value in INR</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">&#8377;</div>
                                    </div>
                                    <input type="text" name="cod_amount" class="form-control" placeholder="e.g 1000">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>L(cm)</label>
                                <input type="text" name="length" class="form-control" required="" value="10" placeholder="cm">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>H(cm)</label>
                                <input type="text" name="height" class="form-control" required="" value="10" placeholder="cm">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>B(cm)</label>
                                <input type="text" name="breadth" class="form-control" required="" value="10" placeholder="cm">
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>COD</label>
                                <select required="" name="cod"  class="form-control">
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>
                        </div>
                        <div class="row m-t-20">
                            <div class="col-sm-12 text-center">
                                <button type="submit" style="margin-top: 8px;margin-left: 15px;" name="submit" class="btn btn-primary"><i class="mdi mdi-calculator"></i> Calculate</button>
                            </div>
                        </div>

                    </div>


                    <div class="table-responsive m-t-30" >
                        <table class="table table-bordered table-sm text-left  table-hover " id="calculated_price" style="display:none;">
                            <thead>
                                <tr>
                                    <th style="text-align: center">S.No</th>
                                    <th style="text-align: center">Provider</th>
                                    <th style="text-align: center">Courier Charges</th>
                                    <th style="text-align: center">COD Charges</th>
                                    <th style="text-align: center">Total Charges</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right">*GST Additional</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>



                </div>
            </div>
        </form>


    </div>
    <div class="col-sm-6">
        <div class="card">
            <div class="card-header">
                <h5 class="m-b-0">
                    Pricing
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-left  table-hover ">
                        <thead>
                            <tr>
                                <th style="text-align: center">Courier</th>
                                <th style="text-align: center">Within City</th>
                                <th style="text-align: center">Within State</th>
                                <th style="text-align: center">Metro To Metro</th>
                                <th style="text-align: center">Rest of India</th>
                                <th style="text-align: center">North East, J&K</th>
                                <th style="text-align: center">COD Charges</th>
                                <th style="text-align: center">COD %</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($pricing))
                                foreach ($pricing as $key => $plan_pricing) {
                                    ?>
                                    <tr>
                                        <td><?= ucwords(isset($courier_list[$key]) ? $courier_list[$key]->name : ''); ?></td>
                                        <td><?= round($plan_pricing['z1'] - ($plan_pricing['z1'] * 15 / 100)) ?></td>
                                        <td><?= round($plan_pricing['z2'] - ($plan_pricing['z2'] * 15 / 100)) ?></td>
                                        <td><?= round($plan_pricing['z3'] - ($plan_pricing['z3'] * 15 / 100)) ?></td>
                                        <td><?= round($plan_pricing['z4'] - ($plan_pricing['z4'] * 15 / 100)) ?></td>
                                        <td><?= round($plan_pricing['z5'] - ($plan_pricing['z5'] * 15 / 100)) ?></td>
                                        <td><?= round($plan_pricing['min_cod'] - ($plan_pricing['min_cod'] * 15 / 100)) ?></td>
                                        <td><?= round($plan_pricing['cod_charges'] - ($plan_pricing['cod_charges'] * 15 / 100), 1) ?>%</td>
                                    </tr>
                                <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-right">*GST Additional</div>
            </div>
        </div>
    </div>
</div>

