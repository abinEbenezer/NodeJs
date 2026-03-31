		<div class="row">
		<div class="col-lg-12 m-b-30">
		<div class="card m-b-30">
		<div class="card-header">
		<div class="card-title">Setting Details</div>
		</div>
		<div class="card-body">		
		<?php 	
		$is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
		$url = $is_child_account > 0 ? base_url('franchaise/'):current_url();
		
		?>
		<form method="post" action="<?= $url; ?>">
		<div class="col-md-6">
		<div class="form-group col-md-12">
		<label>First Name</label>
		<input type="text" name="fname" value="<?= set_value('fname', !empty($setting->fname) ? $setting->fname : '') ?>" class="form-control" placeholder="First Name">
		</div>
		<div class="form-group col-md-12">
		<label>Last Name</label>
		<input type="text" name="lname" value="<?= set_value('lname', !empty($setting->lname) ? $setting->lname : '') ?>" class="form-control" placeholder="Last Name">
		</div>
		<div class="form-group col-md-12">
		<label>Email</label>
		<input type="email" disabled name="email" class="form-control" id="inputEmail4" placeholder="Email" value="<?php echo $setting->email;?>">
		</div>
		<div class="form-group col-md-12">
		<label>Phone</label>
		<input type="text" name="phone" class="form-control" placeholder="Phone" value="<?= set_value('phone', !empty($setting->phone) ? $setting->phone : '') ?>">
		</div>
		<?php if($setting->is_franchise == "yes"){?>
		<div class="form-group col-md-12">
		<label>Xpressbees Employee Code</label>
		<input type="text" class="form-control" name="xp_emp_code" placeholder="Enter Employee Code" value="<?php echo set_value('xp_emp_code', !empty($setting->xb_empcode ) ? $setting->xb_empcode : '');?>">
		</div>
		<?php }else{?>

		<?php } ?>
		<div class="form-group col-md-12">
		<label>New Password</label>
		<input type="password" class="form-control" name="currentpassword" placeholder="Enter Password" value="<?php echo set_value('currentpassword');?>">
		</div>
		<div class="form-group col-md-12">
		<label>Confirm Password</label>
		<input type="password" class="form-control" name="checkpassword" placeholder="Enter confirm Password" value="<?php echo set_value('checkpassword');?>">
		</div>
		<div class="form-group">
		<button class="btn btn-primary">Save Changes</button>
		</div>
		</div>
		</form>
		</div>
		</div>
		</div>
		</div>
	<script src=""></script>
	<Script> 
	function companychangefunction()
	{
		var value = document.getElementById("companybvalue").value;
		if(value == 'soloproprietorship')
		{
			document.getElementById("soloproprietorship_div").style.display = "block";
			document.getElementById("partnership_div").style.display = "none";
		}
		else if(value == 'partnership')
		{
			document.getElementById("soloproprietorship_div").style.display = "none";
			document.getElementById("partnership_div").style.display = "block";
		}
		else
		{
			document.getElementById("individualrow").style.display = "none";
			document.getElementById("companyrow").style.display = "none";
		}
	}
	</Script>