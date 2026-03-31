<div class="row">
    <div class="col-sm-12">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" id="home-tab-z" data-toggle="tab" href="#custom" role="tab" aria-controls="home" aria-selected="true">Pickup</a>
					</li>
                    <li class="nav-item">
						<a class="nav-link" id="dropof-tab-z" data-toggle="tab" href="#dropof" role="tab" aria-controls="dropof" aria-selected="true">Drop off</a>
					</li>
</ul>
       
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
                            $tariff_dropof=$tariffs;
                            foreach ($tariffs as $tariff) {
                                if(($tariff->tariff_type=='') || ($tariff->tariff_type=='pickup') || ($tariff->tariff_type==null)) {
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
                            <?php  }
                         } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane" id="dropof" role="tabpanel" aria-labelledby="contact-tab">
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
                            foreach ($tariff_dropof as $tariff) {
                                if($tariff->tariff_type=='drop-off') {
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
                            <?php  }  } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>