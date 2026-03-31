<style>
	 .alert {
        -webkit-animation: cssAnimation 5s forwards; 
        animation: cssAnimation 5s forwards;
    }
    @keyframes cssAnimation {
        0%   {opacity: 1;}
        90%  {opacity: 1;}
        100% {opacity: 0;}
    }
    @-webkit-keyframes cssAnimation {
        0%   {opacity: 1;}
        90%  {opacity: 1;}
        100% {opacity: 0;}
    }
</style>

<div class="card-body">
                <ul class="nav nav-tabs m-b-15">
                    <li class="nav-item">
                        <a class="nav-link active " href="/setting"><i class="mdi mdi-message-settings-variant"></i> Setting Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  " href="/channels/add/franchise_user_api"> <i class="mdi mdi-webhook"></i> Custom API</a>
                    </li>
                </ul>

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
		<form method="post" action="<?= $url; ?>" class="create_new_form">
		<div class="form-row">
				<div class="form-group col-sm-6">
					<label for="inputPassword" class="col-form-label">Name</label>
					<input type="text" class="form-control" required="" placeholder="Enter Name" name="name" value="<?php if (!empty($employee_info->fname)) echo $employee_info->fname; ?>">
				</div>
				<div class="form-group col-sm-6">
					<?php
					if (!empty($employee_info->id)) {
					?>
						<input type="hidden" name="employee_id"  value="<?= $employee_info->id; ?>">
					<?php
					}
					?>
					<label for="inputPassword" class="col-form-label">Email</label>
					<input type="email" readonly class="form-control" placeholder="Enter Email" required="" name="email" value="<?php if (!empty($employee_info->email)) echo $employee_info->email; ?>">
				</div>
			</div> 
			<div class="form-row">   
				<div class="form-group col-sm-6">
					<label for="inputPassword" class="col-form-label">Mobile No.</label>
					<input type="text"  readonly class="form-control" placeholder="Enter Mobile No" required="" name="phone" value="<?php if (!empty($employee_info->phone)) echo $employee_info->phone; ?>">
				</div>
				<div class="form-group col-sm-6">
					<label for="inputPassword" class="col-form-label">Set Password</label>
					<input type="password" placeholder="Enter Password" class="form-control" name="password">
				</div>
			</div>
			<div class="form-row"> 
				<div class="form-group col-sm-12">
					<label class="col-form-label">Address</label>
					<input name="address" type="text" autocomplete="nope"  required="required" class="pickup form-control" placeholder="Enter Address" value="<?php if(!empty($employee_info->address)) echo $employee_info->address; ?>">
				</div>
			</div>
			<div class="form-row">
				<div class="form-group col-sm-6">
					<label class="col-form-label">Pincode</label>
					<input type="text" autocomplete="nope" name="pincode"  required="required" class="pickup form-control" placeholder="Enter Pincode" value="<?php if(!empty($employee_info->pincode)) echo $employee_info->pincode ?>" minlength="6" maxlength="6">
				</div>
				<div class="form-group col-sm-6">
					<label class="col-form-label">City</label>
					<input type="text" autocomplete="nope" name="city" id="city" required="required" class="pickup form-control" placeholder="Enter City" value="<?php if(!empty($employee_info->city)) echo $employee_info->city; ?>">
				</div>
				
			</div>
				
			<div class="form-row">
				<div class="form-group col-sm-6">
					<label class="col-form-label">State</label>
					<select name="state" id="state" required="required" class="pickup form-control" placeholder="Enter State" style="width:100%;">
						<option value="">Select State</option>   
						<?php
							asort($state_codes);
							foreach ($state_codes as $key => $values) {
							?>
							<option <?php if (!empty($employee_info->state) && strtolower($employee_info->state) == strtolower($values)) { ?> selected <?php } ?> value="<?php echo ucwords($values); ?>"><?php echo ucwords($values); ?></option>
						<?php } ?>                                                        
					</select>
				</div>
				<div class="form-group col-sm-6">
					<label class="col-form-label">GST Number</label>
					<input type="text" autocomplete="nope" name="gst_number"  class="form-control" placeholder="Enter GST Number" value="<?php if(!empty($employee_info->gst_number)) echo $employee_info->gst_number ?>" minlength="15" maxlength="15">
				</div>
			</div>
			<div class="form-row">
				<div class="form-group col-sm-12">
					<label class="col-form-label">Pickup Location</label>
					<select  name="pickup_location"  required="required" class="form-control">
						<option value="">Select Pickup Location</option>
						<option value="franchise" <?php if(!empty($employee_info->pickup_location) && $employee_info->pickup_location=='franchise') echo 'selected'; ?>>Franchise Location</option>
						<option value="customer" <?php if(!empty($employee_info->pickup_location) && $employee_info->pickup_location=='customer') echo 'selected'; ?>>Customer Location</option>
					</select>
				</div>
				
			</div>
			<div class="form-row">
				<button type="submit" class="btn btn-primary">Save</button>
			</div>
		</div>
		
		</form>
		</div>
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

    $(".create_new_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'customer/add',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)

					$('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+data.error+'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'); 
					$("html, body").animate({ scrollTop:5 }, "slow");
            }
        });
    });
	</Script>