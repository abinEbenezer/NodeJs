<div class="row">
    <div class="col-sm-12">
        <div class="card m-b-20">
            <div class="card-header bg-dark text-white">
                <h5 class="m-b-0" style="text-align:center;">
                    B2C Pricing Plans
                </h5>
            </div>
        </div>
        <!-- <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="contact-tab-z" data-toggle="tab" href="#custom" role="tab" aria-controls="contact" aria-selected="false">Custom (Active)</a>
            </li>
        </ul> -->
        <!-- <div class="tab-content" id="myTabContent1">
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
                            $courierArr = [];
                            foreach ($plan as $courier_type => $value) {
                            foreach ($value as $weight => $courier) {
                                if(!empty($this->session->userdata('user_info')->user_id)  && ($this->session->userdata('user_info')->user_id == '61796' || $this->session->userdata('user_info')->user_id == '64126'
                                || $this->session->userdata('user_info')->user_id == '56112' || $this->session->userdata('user_info')->user_id == '45636' 
                                || $this->session->userdata('user_info')->user_id == '44381' || $this->session->userdata('user_info')->user_id == '41754' 
                                || $this->session->userdata('user_info')->user_id == '43516' || $this->session->userdata('user_info')->user_id == '48843' 
                                || $this->session->userdata('user_info')->user_id == '49358' || $this->session->userdata('user_info')->user_id == '68391' 
                                || $this->session->userdata('user_info')->user_id == '52949'))
                                {
                                    $courier['z1'] = ($courier['z1']) ? round($courier['z1'],2) : '-';
                                    $courier['z2'] = ($courier['z2']) ?  round($courier['z2'],2) : '-';
                                    $courier['z3'] = ($courier['z3']) ?  round($courier['z3'],2) : '-';
                                    $courier['z4'] = ($courier['z4']) ?  round($courier['z4'],2) : '-';
                                    $courier['z5'] = ($courier['z5']) ?  round($courier['z5'],2) : '-';
                                    $courier['z6'] = ($courier['z6']) ?  round($courier['z6'],2) : '-';
                                }else{
                                    $courier_z1 = intval(preg_replace('/[^\d.]/', '', $courier['z1']));
                                    $courier_z2 = intval(preg_replace('/[^\d.]/', '', $courier['z2']));
                                    $courier_z3 = intval(preg_replace('/[^\d.]/', '', $courier['z3']));
                                    $courier_z4 = intval(preg_replace('/[^\d.]/', '', $courier['z4']));
                                    $courier_z5 = intval(preg_replace('/[^\d.]/', '', $courier['z5']));
                                    $courier_z6 = intval(preg_replace('/[^\d.]/', '', $courier['z6']));

                                    $courier['z1'] = ($courier_z1) ? $courier_z1 : '-';
                                    $courier['z2'] = ($courier_z2) ? $courier_z2 : '-';
                                    $courier['z3'] = ($courier_z3) ? $courier_z3 : '-';
                                    $courier['z4'] = ($courier_z4) ? $courier_z4 : '-';
                                    $courier['z5'] = ($courier_z5) ? $courier_z5 : '-';
                                    $courier['z6'] = ($courier_z6) ? $courier_z6 : '-';
                                }
                                
                            ?>
                            <tr>
                                <?php
                                if(empty($courierArr) || !array_key_exists($courier_type, $courierArr)) {
                                    $courierArr[$courier_type] = $courier_type;
                                ?>
                                <td rowspan="<?= count($value) ?>" style="text-align:center; font-weight: 700; vertical-align: middle;"><?= strtoupper($courier_type); ?></td>
                                <?php } ?>
                                <td style="text-align:center;"><?= $weight; ?></td>
                                <td style="text-align:center;"><?= $courier['z1']; ?></td>
                                <td style="text-align:center;"><?= $courier['z2']; ?></td>
                                <td style="text-align:center;"><?= $courier['z3']; ?></td>
                                <td style="text-align:center;"><?= $courier['z4']; ?></td>
                                <td style="text-align:center;"><?= $courier['z5']; ?></td>
                                <td style="text-align:center;"><?= $courier['z6']; ?></td>
                                <td style="text-align:center;"><?= $courier['min_cod']; ?></td>
                                <td style="text-align:center;"><?= $courier['cod_charges']; ?>%</td>
                            </tr>
                            <?php } } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div> -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" id="home-tab-z" data-toggle="tab" href="#custom" role="tab" aria-controls="home" aria-selected="true">Pickup</a>
					</li>
                    <?php   if(!empty($hubdetails)){
                                ?>
                    <li class="nav-item">
						<a class="nav-link" id="dropof-tab-z" data-toggle="tab" href="#dropof" role="tab" aria-controls="dropof" aria-selected="true">Drop off</a>
					</li>
                    <?php } ?>
</ul>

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
                                if($tariff->tariff_type=="pickup") {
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
                            foreach ($tariffs as $tariff) {
                                if($tariff->tariff_type=="drop-off") {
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
        </div>


    </div>
    <div class="col-sm-12 p-all-15 border-top m-t-15">
        <div class="col-sm-8">
            <p><b>Terms & Conditions:</b></p>
            <ul style="text-align:justify;">
                <li>Above prices are exclusive of GST.</li>
                <li>Chargeable Weight will be Physical / Dead Weight or Volumetric Weight whichever is Higher.</li>
                <li>COD Charges will be fixed COD charge or COD % of the order value whichever is Higher.</li>
                <li>Volumetric Weight (Kilogram) calculation as per IATA - Length (cm) x Breadth (cm) x Height (cm) / 5000</li>
                <li>Other Charges like Octroi charges, state entry tax and fees, address correction charges if applicable shall be charged extra.</li>
                <li>RTO (return to origin) shipment will be charged separately from the forward delivery rate, which will be same as Forward Rates.</li>
                <li>For any queries a ticket has to be raised on : wallet@xpressbees.com</li>
                <li>The maximum liability if any is limited to Rs. 1000/- in event of a claim by the Merchant, provided such claim is raised by the Merchant within one (1) month from the date of such damage or loss or theft.</li>
                <li>The Merchant shall not book / handover or allows to be handed over any Product which is banned, restricted, illegal, prohibited, stolen, infringing of any third-party rights, liquid materials, hazardous or dangerous or in breach of any law or regulation in force in India for the purpose of the logistics or delivery services</li>
                <li>Other terms and conditions will be applicable as defined in the agreement.</li>
                <li>Above prices are inclusive of 15% FSC</li>
            </ul>
        </div>
    </div>
</div>