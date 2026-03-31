<?php
exit;
$is_franchise = ($user_details->is_franchise == 'yes') ? 1 : 0;
if($is_franchise) {
	$min_revenue_value = !empty($user_details->min_revenue_value) ? $user_details->min_revenue_value : 0;
	$user_revenue_value = !empty($user_details->user_revenue_value) ? $user_details->user_revenue_value : 0;
	$revenue_payment_mode = !empty($user_details->revenue_payment_mode) ? $user_details->revenue_payment_mode : '';

	$style = "";
	if(!$min_revenue_value && !$user_revenue_value) {
		$style = "style='display: none;'";
	}
?>

<div class="alert alert-danger print-error-msg" style="display:none"></div>
<style>
	.form-group.col-md-6.required .control-label:after {
		content:"*";
		color:red;
		font-weight: bold;
	}
	.form-group.col-md-12.required .control-label:after {
		content:"*";
		color:red;
		font-weight: bold;
	}
	.radio-label {
	    display: inline-block;
	    margin-top: 0.4rem;
	}
	.mr-2 {
	    margin-right: 2rem !important;
	}
	.custom-control-input {
    	position: inherit;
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
						<a class="nav-link" href="<?php echo base_url('profile/kycdetails');?>">KYC Details.</a>
					</li>
					<?php if($is_franchise) { ?>
					<li class="nav-item">
						<a class="nav-link active" href="<?php echo base_url('profile/revenue_guarantee_deposit');?>">Guarantee Deposit</a>
					</li>
					<?php } ?>
					<li class="nav-item">
						<a class="nav-link" href="<?php echo base_url('profile/agreement');?>">Agreement</a>
					</li>
				</ul>
				<div class="tab-content" id="myTabContent2">
					<div class="tab-pane fade show active" id="line-contact" role="tabpanel" aria-labelledby="line-contact-tab">
						<div class="card-body">
							<div class="row m-t-20">
								<div class="col-sm-2">
									<label class="control-label">Monthly Business Commitment: </label>
							    </div>
							    <?php if($min_revenue_value || $user_revenue_value) { ?>
							    <div class="col-sm-4">
									<strong class="btn-outline-success"><?= $min_revenue_value; ?></strong>
									<input type="hidden" name="user_revenue_value" id="user_revenue_value" class="form-control" required value="<?= $min_revenue_value; ?>"/>
								</div>
								<?php } else { ?>
								<div class="col-md-2">
									<input type="text" name="user_revenue_value" id="user_revenue_value" class="form-control" required value="<?= $user_revenue_value;?>" maxlength="8" onkeypress="if(isNaN(String.fromCharCode(event.keyCode))) return false;" />
								</div>
								<?php } ?>

								<div class="col-sm-2">
									<label class="control-label">Monthly Business Commitment: </label>
							    </div>
							    <?php if($min_revenue_value || $user_revenue_value) { ?>
							    <div class="col-sm-4">
									<strong class="btn-outline-success"><?= $min_revenue_value; ?></strong>
									<input type="hidden" name="user_revenue_value" id="user_revenue_value" class="form-control" required value="<?= $min_revenue_value; ?>"/>
								</div>
								<?php } else { ?>
								<div class="col-md-2">
									<input type="text" name="user_revenue_value" id="user_revenue_value" class="form-control" required value="<?= $user_revenue_value;?>" maxlength="8" onkeypress="if(isNaN(String.fromCharCode(event.keyCode))) return false;" />
								</div>
								<?php } ?>
							</div>

							<div class="row m-t-30">
								<div class="custom-control custom-radio col-sm-2">
	                                <input type="radio" required="" id="customRadioSD" name="courier_id" class="custom-control-input" checked="checked" value="Security Deposit">
	                                <label class="custom-control-label" for="customRadioSD">Security Deposit</label>
	                            </div>
								<div class="custom-control custom-radio col-sm-2">
	                                <input type="radio" required="" id="customRadioBank" name="courier_id" class="custom-control-input" value="Bank Guarantee">
	                                <label class="custom-control-label" for="customRadioBank">Bank Guarantee</label>
	                            </div>
		                    </div>

						    <?php if(empty($min_revenue_value) || empty($user_revenue_value) || ($min_revenue_value >= $user_revenue_value)) { ?>
							<div class="row m-t-30 text-center btn_revenue" <?= $style; ?>>
							    <div class="col-sm-4">
							    	<?php if(!$revenue_payment_mode) { ?>
									<button type="button" data-toggle="modal" data-target=".xb_recharge_wallet_form" data-dismiss="modal" class="btn btn-outline-info btn-sm">Pay Online</button>
									<?php } ?>
							    	<?php if(!$revenue_payment_mode || ($revenue_payment_mode == 'neft')) { ?>
	                    			<!-- <button type="button" data-toggle="modal" data-target=".xb_recharge_wallet_neft" data-dismiss="modal" class="btn btn-outline-info btn-sm">Pay NEFT</button> -->
									<?php } ?>
	                    		</div>
							</div>
							<?php } ?>

							<div class="row m-t-30 text-center upload_bank_docs" style="display:none;">
								<form method="post" action="profile/upload_bank_docs" enctype="multipart/form-data">
								    <div class="col-sm-4">
			                            <div class="m-b-10">
			                                <div class="input-group mb-3">
			                                    <div class="custom-file">
			                                        <input type="file" class="custom-file-input" name="guarenteedocs[]" required="required" multiple="multiple" accept="image/*,.pdf,.doc,.docx">
			                                        <label class="custom-file-label" for="inputGroupFile02">Upload docs</label>
			                                    </div>
			                                </div>
			                            </div>
			                        </div>
			                        <div class="col-sm-4">
		                    			<button class="btn btn-primary">Submit</button>
		                    		</div>
	                    		</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade xb_recharge_wallet_form" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Your Guarentee Amount</h5>
            </div>
            <div class="modal-body">
                <p>Enter the guarentee amount</p>
				<div class="row">
				    <div class="col-sm-4">
				    	<label class="col-form-label">Amount</label>
				    </div>
				    <div class="col-sm-6">
				        <label class="col-form-label"><strong class="btn-outline-success revenue_value"><?= $min_revenue_value; ?></strong></label>
				    </div>
				</div>
				<div class="row">
				    <div class="col-sm-4">
				        <label class="text-right col-form-label">Payment Option</label>
				    </div>
				    <div class="col-sm-8">
				        <label>
				            <input type="radio" name="recharge_option" value="razorpay" checked>
				            <label style="margin-top: 7px;">Razorpay</label>
				        </label>
				    </div>
				</div>
				<div class="row">
				    <div class="col-sm-12 text-center">
				        <button type="button" class="btn btn-primary revenue_guarantee_button">Pay</button>
				    </div>
				</div>
				<form id="rzp_success_form" method="post" action="profile/response/razorpay">
				    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
				</form>
			</div>
		</div>
    </div>
</div>

<!-- <div class="modal fade xb_recharge_wallet_neft" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="fulfillment_info">
            <div class="modal-header">
                <h5 class="modal-title" id="mySmallModalLabel">Make NEFT</h5>
            </div>
            <div class="modal-body">
                <p>Make payment to below given account details</p>
                <div class="row">
                    <div class="col-sm-6">
                        <b>NEFT Bank Details</b><br>
                        Xpressbees Private Limited<br>
                        Kotak Mahindra Bank<br>
                        A/c <b>8413861638</b><br>
                        <b>KKBK0000187</b><br>
                        Saket New Delhi - 110017
                    </div>
                    <div class="col-sm-6">
                        <form method="post" action="profile/revenue_neft_payment">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Amount</label>
                                <div class="col-sm-8">
                                    <label class="col-form-label"><strong class="btn-outline-success revenue_value"><?= $min_revenue_value; ?></strong></label>
                                    <input type="text" name="amount" id="amount" class="form-control" value="<?= $min_revenue_value; ?>"/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">UTR Number</label>
                                <div class="col-sm-8">
                                    <input type="text" required="" name="utr_number" class="form-control" placeholder="Bank txn ref#">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-center">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<script src="https://checkout.razorpay.com/v1/checkout.js?v=1.0.0"></script>
<script>
$(document).ready(function() {
	$('input[type="radio"]').click(function(){
        var inputValue = $(this).attr("value");
        if(inputValue == 'Bank Guarantee') {
        	$(".btn_revenue").css('display', 'none');
        	$(".upload_bank_docs").css('display', 'block');
        } else {
        	$(".btn_revenue").css('display', 'block');
        	$(".upload_bank_docs").css('display', 'none');
        }
    });

	$("#user_revenue_value").keyup(function() {
		var inputValue = $('input[type="radio"]:checked').attr("value");
		$('.btn_revenue').css('display', 'none');
        var user_revenue_value = parseInt($(this).val());
        var min_revenue_value = parseInt(<?= $min_revenue_value; ?>);
        if((inputValue == 'Security Deposit') && (min_revenue_value == '0') && (user_revenue_value > 0) && !isNaN(user_revenue_value)) {
        	$(".revenue_value").html(user_revenue_value);
        	$("#amount").val(user_revenue_value);

        	$('.btn_revenue').css('display', 'block');
        }
    });
});

function revenue_guarantee_pay_razorpay(amount = 0, payment_id = false) {
	if (payment_id == '')
        return false;
    var options = {
        "key": "<?= $this->config->item('razorpay_key_revenue'); ?>", // Enter the Key ID generated from the Dashboard
        "amount": amount * 100,
        "currency": "INR",
        "name": "Xpressbees",
        "description": "Revenue Deposit",
        "handler": revenue_guarantee_rzp_response,
        "prefill": {
            "name": "<?= $user_details->fname . ' ' . $user_details->lname; ?>",
            "email": "<?= $user_details->email; ?>",
            "contact": "<?= $user_details->phone ?>"
        },
        "notes": {
            "payment_id": payment_id,
        },
        "theme": {
            "color": "#12263f"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
}

function revenue_guarantee_rzp_response(response) {
    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
    document.getElementById('rzp_success_form').submit();
}
</script>
<?php } ?>