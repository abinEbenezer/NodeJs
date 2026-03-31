<div class="row">
	<div class="col-lg-12 m-b-30">
		<!--card begins-->
		<div class="card m-b-30">
			<div class="card-body">
				<ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" id="home-tab-z" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true"><i class="mdi mdi-upload"></i> Import/Upload AWBs</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="profile-tab-z" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">AWB Count</a>
					</li>
				</ul>
				<div class="tab-content" id="myTabContent1">
					<div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
                        <div class="row m-t-30">
                        <div class="col-sm-3">
                            <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                                <input type="hidden" name="user_id" value="<?= $user_id; ?>" />
                                <input type="hidden" name="courier_id" value="<?= $courier_id; ?>" />
                                <input type="hidden" name="order_type" value="<?= $order_type; ?>" />
                                <div class="form-row">
                                    <div class="col-sm-12 p-b-5">
                                        Seller : <b><?= $user->company_name; ?> ( <?= $user->fname . ' ' . $user->lname; ?> )</b>
                                    </div>
                                    <div class="col-sm-12 m-t-10">
                                        Courier : <b><?= $courier->name; ?></b>
                                    </div>
                                    <div class="col-sm-12 m-t-15">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" name="awb_type" required value="cod" checked class="custom-control-input" id="customCheckDisabled2">
                                            <label class="custom-control-label" for="customCheckDisabled2">COD</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" name="awb_type" required value="prepaid" class="custom-control-input" id="customCheckDisabled1">
                                            <label class="custom-control-label" for="customCheckDisabled1">Prepaid</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-sm-12 m-t-15">
                                        <label for="exampleFormControlFile1">CSV File</label>
                                        <input type="file" required="" name="importFile" class="form-control-file">
                                        <small class="form-text">
                                            <a href="<?= $this->config->item("s3_base_url");  ?>assets/b2c_awb_format.csv" class="text-info">Download Sample File</a>
                                        </small>
                                    </div>
                                    <div class="form-group col-sm-6">
                                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Upload</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
						</div>
					</div>
					<div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
						<div class="col-sm-12" style="padding-right: 0px!important;padding-left: 0px !important;">
							<div class="card">
								<div class="card-header">
									<h6><?= $courier->name; ?></h6>
								</div>
								<div class="form-row">
                                <div class="col-sm-12 p-b-5">
                                    COD AWB : <b><?php echo $awb_used_COD_list.'/'.$awb_Total_COD_list; ?></b>
                                </div>
                                <div class="col-sm-12 m-t-10">
                                    Prepaid AWB : <b><?php echo $awb_used_prepaid_list.'/'.$awb_total_Prepaid_list; ?></b>
                                </div>                                
                            </div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--card ends-->
	</div>
	<script>
		$('#companytype').change(function() {
			var cmpvalue = $(this).val();
			if (cmpvalue == "Sole Proprietorship") {
				$("#soleproprietorship").show();
				$("#partnership").hide();
			} else if (cmpvalue == "Partnership" || cmpvalue == "Limited Liability Partnership" || cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company") {
				$("#soleproprietorship").hide();
				$("#partnership").show();
			} else {
				$("#soleproprietorship").hide();
				$("#partnership").hide();
			}
		})

		$(document).on("keyup", "#remarktextarea", function(event) {
			var tval = $('#remarktextarea').val(),
				tlength = tval.length,
				set = 300,
				remain = parseInt(set - tlength);
			$('.countdown').text(remain);
			if (remain <= 0 && e.which !== 0 && e.charCode !== 0) {
				$('#remarktextarea').val((tval).substring(0, tlength - 1))
			}
		});
	</script>
</div>