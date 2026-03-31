	<div class="alert alert-danger print-error-msg" style="display:none"></div>
	<style>
	.form-group.col-md-6.required .control-label:after
	{
		content:"*";
		color:red;
		font-weight: bold;
	}
	.form-group.col-md-12.required .control-label:after
	{
		content:"*";
		color:red;
		font-weight: bold;
	}
	</style>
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
					<a class="nav-link active" href="<?php echo base_url('profile/kycdetails');?>">KYC Details.</a>
					</li>
					<?php if(!empty($profile->is_franchise) && $profile->is_franchise == 'yes') { ?>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/revenue_guarantee_deposit');?>">Guarantee Deposit</a>
					</li>
					<?php } ?>
					<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url('profile/agreement');?>">Agreement</a>
					</li>
					</ul>
					<div class="tab-content" id="myTabContent2">
		<div class="tab-pane fade show active" id="line-contact" role="tabpanel" aria-labelledby="line-contact-tab">
		
		<?php
		if(!empty($kycdetails[0]->companytype))
		{
			if($kycdetails[0]->companytype == "Sole Proprietorship")
			{
			?>
			<div class="table-responsive">
			<table class="table table-hover table-sm">
			<thead>
			<tr>
			<th>Document Image</th>
			<th>Type</th>
			<th>Document Type</th>
			<th>Document Id</th>
			<th>Document Name</th>
			</tr>
			</thead>
			<tbody>
			<?php
			foreach ($kycdetails as $pr)
			{
			?>
			<tr>
			<td>
			<?php
			if(empty($pr->documentimage))
			{
			?>
			
			<?php
			}
			else
			{
			?>
			<a style="margin-top: 0%;margin-left: 10%;" href= "<?php echo (strpos($pr->documentimage, "amazonaws.com") !== false) ? ($pr->documentimage) : (base_url() . 'assets/kyc_document/' . $pr->documentimage); ?>" target="_blank" class="btn btn-primary btn-sm">View
			<?php
			}
			?>
			</a>
			</td>
			<td><?= $pr->companytype;?></td>
			<td><?= $pr->document_type; ?></td>
			<td><?= $pr->kycdoc_id; ?></td>
			<td><?= $pr->kycdoc_name; ?></td>
			</tr>
			<?php
			}
			?>
			</tbody>
			</table>
			</div>
			<?php
			}
			else
			{
			?>
				<div class="table-responsive">
				<table class="table table-hover table-sm">
				<thead>
				<tr>
				<th>Document Image</th>
				<th>Pan Card Image</th>
				<th>Pan Id</th>
				<th>Pan Name</th>
				<th>Type</th>
				<th>Document Type</th>
				<th>Document Id</th>
				<th>Document Name</th>
				</tr>
				</thead>
				<tbody>
				<?php
				foreach ($kycdetails as $pr)
				{
				?>
				<tr>
				<td>
				<?php
				if(empty($pr->documentimage))
				{
				?>
				
				<?php
				}
				else
				{
				?>
				<a style="margin-top: 0%;margin-left: 10%;" href= "<?php echo (strpos($pr->documentimage, "amazonaws.com") !== false) ? ($pr->documentimage) : (base_url() . 'assets/kyc_document/' . $pr->documentimage); ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
				<?php
				}
				?>
				</td>
				<td>
				<?php
				if(empty($pr->pancarddocumentimage))
				{
				?>
				
				<?php
				}
				else
				{
				?>
				<a style="margin-top:0%;margin-left: 10%;" href= "<?php echo (strpos($pr->pancarddocumentimage, "amazonaws.com") !== false) ? ($pr->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $pr->pancarddocumentimage); ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
				<?php
				}
				?>
				</td>
				<td><?= $pr->cmppanno; ?></td>
				<td><?= $pr->cmppanname; ?></td>
				<td><?= $pr->companytype; ?></td>
				<td><?= $pr->document_type; ?></td>
				<td><?= $pr->kycdoc_id; ?></td>
				<td><?= $pr->kycdoc_name; ?></td>
				</tr>
				<?php
				}
				?>
				</tbody>
				</table>
				</div>
			<?php
			}
		}
			else
			{
			?>
				<form method="post" action="<?= current_url();?>" enctype="multipart/form-data">
				<div class="card-body" id="companyform" style="padding: 0px !important;">
				<div class="row">
					<div class="col-md-6">
						<br>
						<div class="form-row">
							<div class="form-group col-md-12">
							<label>Select Type of KYC</label>
							<select class="form-control" name="companytype" id="companytype">
							<option value="">Select Type</option>
							<option value="Sole Proprietorship">Sole Proprietorship</option>
							<option value="Partnership">Partnership</option>
							<option value="Limited Liability Partnership">Limited Liability Partnership</option>
							<option value="Public Limited Company">Public Limited Company</option>
							<option value="Private Limited Company">Private Limited Company</option>
							</select>
							</div>
						</div>
					</div>
				</div>
			
			<!--Company Subcategory Type  soleproprietorship form start here-->
			<div class="row" id="soleproprietorship" style="display:none;">
			<div class="col-md-6">
				<div class="form-row">
					<div class="form-group col-md-12 required">
						<label class="control-label">Document Type</label>
						<select class="form-control" name="document_type">
						<option value="">Select Document Type</option>
						<option value="Aadhar Card">Aadhar Card</option>
						<option value="Bank Account Statment">Bank Account Statment</option>
						<option value="Driving License">Driving License</option>
						<option value="Valid Passport">Valid Passport</option>
						<option value="Voter Id Card">Voter Id Card</option>
						<option value="Pan Card">Pan Card</option>
						</select>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6 required">
					<label class="control-label">Document ID</label>
					<input type="text" name="kycdoc_id" class="form-control" value="<?= set_value('kycdoc_id', !empty($profile->kycdoc_id) ? $profile->kycdoc_id : '');?>"/>
					</div>
					<div class="form-group col-md-6 required">
					<label class="control-label">Name on Document</label>
					<input type="text" name="kycdoc_name" class="form-control" value="<?= set_value('kycdoc_name', !empty($profile->kycdoc_name) ? $profile->kycdoc_name : '');?>"/>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group col-md-6 required">
					<label class="control-label">Upload Document Image</label>
					<div class="input-group mb-3">
					<input type="file" name="documentimage">
					</div>
					</div>
				</div>
				<div class="form-group">
				<button class="btn btn-primary">Save Changes</button>
				</div>
			</div>
			</div>
			<!--Company Subcategory Type soloproprietorship form stop here-->
			
			<!--Company Subcategory Type partnership form start here-->
			<div class="row" id="partnership" style="display:none;">
			<div class="col-md-6">
				<div class="form-row">
					<div class="form-group col-md-12 required">
					<label class="control-label">Document 1 - Company PAN Card Number</label>
					<input type="text" name="cmppanno" class="form-control" value="<?= set_value('cmppanno', !empty($profile->cmppanno) ? $profile->cmppanno : '');?>"/>
					</div>
					<div class="form-group col-md-12 required">
					<label class="control-label">Enter Name on Pan Card</label>
					<input type="text" name="cmppanname" class="form-control" value="<?= set_value('cmppanname', !empty($profile->cmppanname) ? $profile->cmppanname : '');?>"/>
					</div>
				</div>
				
				<div class="form-row">
					<div class="form-group col-md-6 required">
					<label class="control-label">Upload Document Image</label>
					<div class="input-group mb-3">
					<input type="file" name="pancarddocumentimage">
					</div>
					</div>
				</div>
				
				<div class="card">
				<div class="card-header bg-dark text-white">
				<h5 class="m-b-0" style="text-align:center;">Second Section</h5>
				</div>
				</div><br>
				<div class="form-row">
					<div class="form-group col-md-12 required">
						<label class="control-label">Document Type</label>
						<select class="form-control" name="company_document_type">
						<option value="">Select Document Type</option>
						<option value="Bank Account Statment">Bank Account Statment</option>
						<option value="Electricity Bill">Electricity Bill</option>
						<option value="Lease / Rent Agreement">Lease / Rent Agreement</option>
						<option value="Telephone Bill">Telephone Bill</option>
						</select>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6 required">
					<label class="control-label">Document ID</label>
					<input type="text" name="company_kycdoc_id" class="form-control" value="<?= set_value('kycdoc_id', !empty($profile->kycdoc_id) ? $profile->kycdoc_id : '');?>"/>
					</div>
					<div class="form-group col-md-6 required">
					<label class="control-label">Name on Document</label>
					<input type="text" name="company_kycdoc_name" class="form-control" value="<?= set_value('kycdoc_name', !empty($profile->kycdoc_name) ? $profile->kycdoc_name : '');?>"/>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group col-md-6 required">
					<label class="control-label">Upload Document Image</label>
					<div class="input-group mb-3">
					<input type="file" name="companydocumentimage">
					</div>
					</div>
				</div>
				<div class="form-group">
				<button class="btn btn-primary">Save Changes</button>
				</div>
			</div>
			</div>
			<!--Company Subcategory Type partnership form stop here-->
		</div>
		<!--Company form stop here-->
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
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
<script>
$('#companytype').change(function()
{ 
	var cmpvalue = $(this).val();
	if(cmpvalue == "Sole Proprietorship")
	{
		$("#soleproprietorship").show();
		$("#partnership").hide();
	}
	else if(cmpvalue == "Partnership" || cmpvalue == "Limited Liability Partnership" || cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company")
	{
		$("#soleproprietorship").hide();
		$("#partnership").show();
	}
	else
	{
		$("#soleproprietorship").hide();
		$("#partnership").hide();
	}
})
</script>