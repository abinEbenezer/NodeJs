<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-account-multiple"></i> Customer
                        </h4>
                    </div>
                    <!-- <div class="col-md-6 text-right">
                        <button type="button" class="btn btn default btn-sm"  data-toggle="modal" data-target=".link_popup">Login</button>
                        <button type="button" class="btn btn default btn-sm "  data-toggle="modal" data-target=".create_new_employee" onclick="$('.create_new_form').find('input,select').val('');"> <i class="mdi mdi-plus"></i>Add New Customer</button>
                    </div> -->

                </div>
            </div>
            <div class="card-body">

            <div class="row">
    <div class="col-sm-12">
       
        <div class="col-sm-12 m-b-20">
                View pricing for <b><?= (!empty($plan_details->plan_name)) ? ucwords($plan_details->plan_name) : 'Default'; ?></b>
            </div>
        
        <div class="tab-content" id="myTabContent1">
            <div class="tab-pane fade show active" id="custom" role="tabpanel" aria-labelledby="contact-tab">
                <div class="table-responsive m-t-10">
                    <table class="table table-bordered table-sm text-left  table-hover ">
                        <thead>
                            <tr>
                                <th style="text-align: center;">Courier Mode</th>
                                <th style="text-align: center;">Weight (grams)</th>
                                <th style="text-align: center;">Within City (z1)</th>
                                <th style="text-align: center;">Within State (z2)</th>
                                <th style="text-align: center;">Regional (z3)</th>
                                <th style="text-align: center;">Metro To Metro (z4)</th>
                                <th style="text-align: center;">North East, J&K, KL, AN (z5)</th>
                                <th style="text-align: center;">Rest of India (z6)</th>
                                <th style="text-align: center;">COD Charges</th>
                                <th style="text-align: center;">COD %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($tariffs as $tariff) {
                            ?>
                            <tr>
                                <td style="text-align:center;"><?= (!empty($tariff->type)) ? ucwords($tariff->type) : 'Surface';  ?></td>
                                <td style="text-align:center;"><?= $tariff->weight; ?></td>
                                <td style="text-align:center;"><?= $tariff->z1; ?></td>
                                <td style="text-align:center;"><?= $tariff->z2; ?></td>
                                <td style="text-align:center;"><?= $tariff->z3; ?></td>
                                <td style="text-align:center;"><?= $tariff->z4; ?></td>
                                <td style="text-align:center;"><?= $tariff->z5; ?></td>
                                <td style="text-align:center;"><?= $tariff->z6; ?></td>
                                <td style="text-align:center;"><?= $tariff->min_cod; ?></td>
                                <td style="text-align:center;"><?= $tariff->cod_charges; ?>%</td>
                            </tr>
                            <?php  } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>