	<div class="row">
		<div class="col-lg-12 m-b-30">
			<div class="card m-b-30">
				<div class="card-header">
					<div class="card-title">Profile and Company Details</div>
				</div>
				<div class="card-body">
					<ul class="nav nav-tabs tab-line" id="myTab2" role="tablist">
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile');?>">Basic Company Info.</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/cmpaccountdetails');?>">Company Account Info.</a>
					</li>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/kycdetails');?>">KYC Details.</a>
					</li>
					<?php if(!empty($profile->is_franchise) && $profile->is_franchise == 'yes') { ?>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/revenue_guarantee_deposit');?>">Guarantee Deposit</a>
					</li>
					<?php } ?>
					<li class="nav-item">
					<a class="nav-link active" href="<?php echo base_url('profile/agreement');?>">Agreement</a>
					</li>
					</ul>
					<div class="tab-content" id="myTabContent2">
						<div class="tab-pane fade show active" id="line-profile" role="tabpanel" aria-labelledby="profile-tab">
							<?php
							if($profile->agreement_status == '1'){
							?>
							<div class="card-body">
							<br>
							<div class="form-group col-sm-6">
							<strong>Download Your Agreement</strong>
							<!-- <a class="btn btn-primary btn-sm" target="_blank" href="<?php echo base_url();?>assets/company_agreement/<?php echo $profile->agreement_url;?>">Download</a> -->
							<a class="btn btn-primary btn-sm" target="_blank" href="<?php echo $profile->agreement_url;?>">Download</a>
							</div>
							<!--<div class="form-group col-sm-6">
							<div class="card">
							<div class="card-header bg-dark text-white">
							<h5 class="m-b-0" style="text-align:center;">Upload Your Signed Agreement</h5>
							</div>
							</div>
							</div>
							<form method="post" action="<?php //echo base_url('profile/uploadagreement');?>" enctype="multipart/form-data">
							<div class="form-group col-sm-6">
							<label>Upload</label>
							<input type="file" required="" class="form-control" name="uploadagreement"/>
							</div>
							<div class="card-body">
							<button type="submit" name="submit" class="btn btn-primary">Upload</button>
							</div>
							</form>-->
							</div>
							<?php
							}
							else
							{
							?>
							<form method="post" action="<?php echo base_url('profile/agreementsubmit');?>">
							<div class="card-body" style="height: 200px;width: 75%;margin-top: 100px;overflow-y: scroll;">
							<?php include_once('agreement_pdf.php');?>
							</div>
							<div class="form-group" style="float: right;margin-right: 25%;margin-top: 5%;">
							<button class="btn btn-primary">I accept</button>
							</div>
							</form>
							<?php
							}
							?>
						</div>
						</div>
					</div>
				</div>
			</div>
		</div>
