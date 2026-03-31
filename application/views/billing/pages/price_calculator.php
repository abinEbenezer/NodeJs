<?php
$plan->plan_name = strtolower($plan->plan_name);
?>

<div class="row">
    <div class="col-sm-5">
        <form id="pricing_calculator_form" method="post" action="<?= base_url('tools/calculate_pricing'); ?>">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="m-b-0" style="text-align:center;">
                        Shipping Rates Calculator
                    </h5>
                </div>
            </div>
            <div class="row m-t-20">
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Pick-up Pincode</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                            </div>
                            <input type="text" name="origin" class="form-control" required="" placeholder="">
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Delivery Pincode</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                            </div>
                            <input type="text" name="destination" class="form-control" required="" placeholder="">
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Weight</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">Kg</div>
                            </div>
                            <input type="text" name="weight" class="form-control" required="" value="0.5" placeholder="">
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
                        <label>Value in INR</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text">&#8377;</div>
                            </div>
                            <input type="text" name="cod_amount" class="form-control" placeholder="e.g 1000">
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>COD</label>
                        <select required="" name="cod" class="form-control">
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


            <div class="table-responsive m-t-30">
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
                </table>
            </div>
        </form>


    </div>
    <div class="col-sm-7">
        <div class="card m-b-20">
            <div class="card-header bg-dark text-white">
                <h5 class="m-b-0" style="text-align:center;">
                    Pricing Plans
                </h5>
            </div>
        </div>

        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <?php 
            if (in_array($plan->plan_name, array('default','silver', 'gold', 'platinum'))) { 
                 if($plan->plan_name == 'default'){?>
                <li class="nav-item">
                    <a class="nav-link <?= ($plan->plan_name == 'default') ? 'active' : ''; ?>" id="home-tab-z" data-toggle="tab" href="#bronze" role="tab" aria-controls="home" aria-selected="true">Bronze <?= ($plan->plan_name == 'default') ? '(Active)' : ''; ?></a>
                </li>
            <?php } else if($plan->pricing_plan == 'Silver'){?>
                <li class="nav-item">
                    <a class="nav-link <?= ($plan->plan_name == 'silver') ? 'active' : ''; ?>" id="profile-tab-z" data-toggle="tab" href="#silver" role="tab" aria-controls="profile" aria-selected="false">Silver <?= ($plan->plan_name == 'silver') ? '(Active)' : ''; ?></a>
                </li>
            <?php } else if($plan->pricing_plan == 'Gold'){?>
                <li class="nav-item">
                    <a class="nav-link <?= ($plan->plan_name == 'gold') ? 'active' : ''; ?>" id="profile-tab-z" data-toggle="tab" href="#gold" role="tab" aria-controls="profile" aria-selected="false">Gold <?= ($plan->plan_name == 'gold') ? '(Active)' : ''; ?></a>
                </li>
            <?php } else if($plan->pricing_plan == 'Platinum'){?>
                <li class="nav-item">
                    <a class="nav-link <?= ($plan->plan_name == 'platinum') ? 'active' : ''; ?>" id="contact-tab-z" data-toggle="tab" href="#platinum" role="tab" aria-controls="contact" aria-selected="false">Platinum <?= ($plan->plan_name == 'platinum') ? '(Active)' : ''; ?></a>
                </li>
            <?php }} else { ?>
                <li class="nav-item">
                    <a class="nav-link active" id="contact-tab-z" data-toggle="tab" href="#custom" role="tab" aria-controls="contact" aria-selected="false">Custom (Active)</a>
                </li>
            <?php } ?>
        </ul>
        <div class="tab-content" id="myTabContent1">
            <?php if (in_array($plan->plan_name, array('default','silver', 'gold', 'platinum'))) { ?>
                <div class="tab-pane fade  <?= ($plan->plan_name == 'default') ? 'show active' : ''; ?>" id="bronze" role="tabpanel" aria-labelledby="home-tab">
                    <div class="table-responsive m-t-10">
                        <table class="table table-bordered table-sm text-left  table-hover ">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Courier</th>
                                    <th style="text-align: center;">Within City</th>
                                    <th style="text-align: center;">Within State</th>
                                    <th style="text-align: center;">Regional</th>
                                    <th style="text-align: center;">Metro to Metro</th>
                                    <th style="text-align: center;">NE, J&K, KL, AN</th>
                                    <th style="text-align: center;">Rest Of India</th>
                                    <th style="text-align: center;">COD Charges</th>
                                    <th style="text-align: center;">COD %</th>

                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                foreach ($couriers as $courier) {
                                    $price = new \App\Lib\Pricing\PlanPrice('1', $courier->id, 'fwd');
                                ?>
                                    <tr>
                                        <td style="text-align:center;"><?= ucwords($courier->name); ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone1Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone2Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone3Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone4Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone5Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone6Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getMinCod()) ?></td>
                                        <td style="text-align:center;"><?= $price->getCodPercent()?>%</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade <?= ($plan->plan_name == 'silver') ? 'show active' : ''; ?>" id="silver" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="table-responsive m-t-10">
                        <table class="table table-bordered table-sm text-left  table-hover ">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Courier</th>
                                    <th style="text-align: center;">Within City</th>
                                    <th style="text-align: center;">Within State</th>
                                    <th style="text-align: center;">Regional</th>
                                    <th style="text-align: center;">Metro To Metro</th>
                                    <th style="text-align: center;">NE, J&K, KL, AN</th>
                                    <th style="text-align: center;">Rest Of India</th>
                                    <th style="text-align: center;">COD Charges</th>
                                    <th style="text-align: center;">COD %</th>

                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                foreach ($couriers as $courier) {
                                    $price = new \App\Lib\Pricing\PlanPrice('2', $courier->id, 'fwd');
                                ?>
                                    <tr>
                                        <td style="text-align:center;"><?= ucwords($courier->name); ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone1Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone2Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone3Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone4Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone5Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone6Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getMinCod()) ?></td>
                                        <td style="text-align:center;"><?= $price->getCodPercent() ?>%</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade <?= ($plan->plan_name == 'gold') ? 'show active' : ''; ?>" id="gold" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="table-responsive m-t-10">
                        <table class="table table-bordered table-sm text-left  table-hover ">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Courier</th>
                                    <th style="text-align: center;">Within City</th>
                                    <th style="text-align: center;">Within State</th>
                                    <th style="text-align: center;">Regional</th>
                                    <th style="text-align: center;">Metro To Metro</th>
                                    <th style="text-align: center;">NE, J&K, KL, AN</th>
                                    <th style="text-align: center;">Rest Of India</th>
                                    <th style="text-align: center;">COD Charges</th>
                                    <th style="text-align: center;">COD %</th>

                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                foreach ($couriers as $courier) {
                                    $price = new \App\Lib\Pricing\PlanPrice('3', $courier->id, 'fwd');
                                ?>
                                    <tr>
                                        <td style="text-align:center;"><?= ucwords($courier->name); ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone1Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone2Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone3Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone4Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone5Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone6Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getMinCod()) ?></td>
                                        <td style="text-align:center;"><?= $price->getCodPercent() ?>%</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade <?= ($plan->plan_name == 'platinum') ? 'show active' : ''; ?>" id="platinum" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="table-responsive m-t-10">
                        <table class="table table-bordered table-sm text-left  table-hover ">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Courier</th>
                                    <th style="text-align: center;">Within City</th>
                                    <th style="text-align: center;">Within State</th>
                                    <th style="text-align: center;">Regional</th>
                                    <th style="text-align: center;">Metro To Metro</th>
                                    <th style="text-align: center;">NE, J&K, KL, AN</th>
                                    <th style="text-align: center;">Rest Of India</th>
                                    <th style="text-align: center;">COD Charges</th>
                                    <th style="text-align: center;">COD %</th>

                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                foreach ($couriers as $courier) {
                                    $price = new \App\Lib\Pricing\PlanPrice('4', $courier->id, 'fwd');
                                ?>
                                    <tr>
                                        <td style="text-align:center;"><?= ucwords($courier->name); ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone1Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone2Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone3Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone4Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone5Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone6Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getMinCod()) ?></td>
                                        <td style="text-align:center;"><?= $price->getCodPercent() ?>%</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } else { ?>
                <div class="tab-pane fade show active" id="custom" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="table-responsive m-t-10">
                        <table class="table table-bordered table-sm text-left  table-hover ">
                            <thead>
                                <tr>
                                    <th style="text-align: center;">Courier</th>
                                    <th style="text-align: center;">Within City</th>
                                    <th style="text-align: center;">Within State</th>
                                    <th style="text-align: center;">Regional</th>
                                    <th style="text-align: center;">Metro To Metro</th>
                                    <th style="text-align: center;">NE, J&K, KL, AN</th>
                                    <th style="text-align: center;">Rest Of India</th>
                                    <th style="text-align: center;">COD Charges</th>
                                    <th style="text-align: center;">COD %</th>

                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                foreach ($couriers as $courier) {
                                    $price = new \App\Lib\Pricing\PlanPrice($plan->id, $courier->id, 'fwd');
                                ?>
                                    <tr>
                                        <td style="text-align:center;"><?= ucwords($courier->name); ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone1Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone2Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone3Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone4Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone5Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getZone6Price()) ?></td>
                                        <td style="text-align:center;"><?= round($price->getMinCod()) ?></td>
                                        <td style="text-align:center;"><?= $price->getCodPercent()?>%</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="col-sm-12 p-all-15 border-top m-t-15">
        <div class="col-sm-8">
            <p><b>Terms & Conditions:</b></p>
            <ul style="text-align:justify;">
                <li>Above prices are inclusive of GST.</li>
                <li>Chargeable Weight will be Physical / Dead Weight or Volumetric Weight  whichever is Higher.</li>
                <li>COD Charges will be fixed COD charge or COD % of the order value whichever is Higher.</li>
                <li>Volumetric Weight (Kilogram) calculation as per IATA - Length (cm) x Breadth (cm) x Height (cm) / 5000</li>
                <li>Other Charges like Octroi charges, state entry tax and fees, address correction charges if applicable shall be charged extra.</li>
                <li>RTO (return to origin) shipment will be charged separately from the forward delivery rate, which will be same as Forward Rates.</li>
                <li>For any queries a ticket has to be raised on : wallet@xpressbees.com</li>
                <li>The maximum liability if any is limited to Rs. 2000/- in event of a claim by the Merchant, provided such claim is raised by the Merchant within one (1) month from the date of such damage or loss or theft.</li>
                <li>The Merchant shall not book / handover or allows to be handed over any Product which is banned, restricted, illegal, prohibited, stolen, infringing of any third-party rights, liquid materials, hazardous or dangerous or in breach of any law or regulation in force in India for the purpose of the logistics or delivery services</li>
                <li>Other terms and conditions will be applicable as defined in the agreement.</li>
            </ul>
        </div>
    </div>
</div>