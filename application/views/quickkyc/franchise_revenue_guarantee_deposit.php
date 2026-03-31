<?php
$is_franchise = ($profile->is_franchise == 'yes') ? 1 : 0;
$min_revenue_value = !empty($profile->min_revenue_value) ? $profile->min_revenue_value : 0;
$user_revenue_value = !empty($profile->user_revenue_value) ? $profile->user_revenue_value : 0;
$revenue_payment_mode = !empty($profile->revenue_payment_mode) ? $profile->revenue_payment_mode : '';
$additional_revenue_value = !empty($profile->user_revenue_value) ? $profile->user_revenue_value : 0;
?>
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
        .form-group.required .control-label:after {
            content: "*";
            color: red;
            font-weight: bold;
        }
        .form-group{margin-bottom: 30px;}
        .form-group label {font-weight: 500;}
        .tab-content .card-body{border: 2px solid #ecf1f8; margin-top: 30px;} 
        .card.boxes{ padding: 20px; border: 2px solid #f2f2f2;}
        .stepwizard-step p {margin-top: 10px; margin-bottom: 0;}
        .stepwizard-row {
            display: flex; width: 100%;
        }
        .stepwizard { 
            width: 90%; margin: auto;
            position: relative;
        }
        .stepwizard-step button[disabled] {
            opacity: 1 !important;
            filter: alpha(opacity=100) !important;
        }
        .stepwizard-row:before1 {
            top: 20px;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #ccc; 
        }
        .stepwizard-step {
            flex-grow: 1;
            text-align: center;
            position: relative;
        }
        .stepwizard-step:after{top: 20px;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #ccc; }
            .stepwizard-step:last-child:after{left: -50%;}
            .stepwizard-step .btn.btn-light{position: relative; z-index: 9; font-size: 16px;}
        .btn-circle {
            width: 40px;
            height: 40px;
            text-align: center;
            padding:  0;
            font-size: 12px;
            line-height: 40px;
            border-radius: 50%;
        }
        .stepwizard-step .btn.btn-light.btn-primary{color: #fff; border-color: #4c66fb; background-color: #4c66fb;}
        .stepwizard-step .btn[disabled]{pointer-events: none; cursor: not-allowed;}
        .has-error .control-label{color: #a94442;}
        .has-error .form-control{border-color: #a94442;}

        /*#Company_Info, #Bank_Details, #Agreement, #Payment
        {
            display:none;
        }*/
        
    </style>
    <div class="row">
		<div class="col-lg-12 m-b-30">
        <div class="card m-b-30">                
            <div class="card-header">
                <div class="card-title">Profile and Company Details</div>
            </div>

            <div class="stepwizard">
                <div class="stepwizard-row setup-panel">
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc'); ?>" type="button" class="btn btn-circle btn-light <?=$page_type=='kyc'?'btn-primary':'' ?>">1</a>
                    <p>KYC</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchiseCompanyInfo'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='company_info'?'btn-primary':'' ?>" >2</a>
                    <p>Company Info</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchiseBankDetails'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='bank_details'?'btn-primary':'' ?>" >3</a>
                    <p>Bank Details</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchise_security_deposit'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='Security_Deposit'?'btn-primary':'' ?>">4</a>
                    <p>Security Deposit</p>
                    </div>
                    <div class="stepwizard-step">
                    <a href="<?=base_url('quickkyc/franchiseAgreement'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='agreement' || $page_type=='agreement_upload'?'btn-primary':'' ?>">5</a>
                    <p>Agreement</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="myTabContent2">
					<div class="tab-pane fade show active" id="line-contact" role="tabpanel" aria-labelledby="line-contact-tab">
						<div class="card-body">
							<div class="row">
								<div class="col-md-6">
									<div class="row m-t-20">
										<div class="col-sm-5">
											<label class="control-label font-weight-bold">Monthly Business Commitment: </label>
									    </div>
										<?php
                                        if(!empty($revenue_neft_payment_logs)){
                                        ?>
                                        <div class="col-md-7">
											<input type="text" disabled name="user_revenue_value" id="user_revenue_value" class="form-control" required value="0" maxlength="8" onkeypress="if(isNaN(String.fromCharCode(event.keyCode))) return false;" />
										</div>
                                        <?php
                                        }
                                        else{
                                        ?>
                                        <div class="col-md-7">
											<input type="text" name="user_revenue_value" id="user_revenue_value" class="form-control" required value="0" maxlength="8" onkeypress="if(isNaN(String.fromCharCode(event.keyCode))) return false;" />
										</div>
                                        <?php
                                        }
                                        ?>
									</div>

									<div class="row m-t-30 pl-3">
										<div class="custom-control custom-radio col-sm-4">
							                <input type="radio" required="" id="customRadioSD" name="courier_id" class="custom-control-input" checked="checked" value="Security Deposit">
							                <label class="custom-control-label" for="customRadioSD">Security Deposit</label>
							            </div>
										<div class="custom-control custom-radio col-sm-4">
							                <input type="radio" required="" id="customRadioBank" name="courier_id" class="custom-control-input" value="Bank Guarantee">
							                <label class="custom-control-label" for="customRadioBank">Bank Guarantee</label>
							            </div>
							        </div>

									<div class="row m-t-30 text-center btn_revenue" >
									    <div class="col-sm-8 ">
                                            <div class="d-inline-block">
											<button type="button" data-limit-type="1" data-toggle="modal" data-target=".xb_recharge_wallet_form" data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn">Pay Online</button>
							    			<!-- <button type="button" data-limit-type="1" data-toggle="modal" data-target=".xb_recharge_wallet_neft" data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn">Pay NEFT</button> -->
							    		</div>
							    		</div>
									</div>

									<div class="row m-t-30 text-center upload_bank_docs" style="display:none;">
                                        <div class="col-sm- p-b-10">
                                            Download Bank Guarantee Sample File : <a class="text-info" href="<?= $this->config->item("s3_base_url");  ?>assets/BG_Format_Updated.docx">Download</a>
                                        </div><br>
                                        <form method="post" action="quickkyc/franchise_upload_bank_docs" enctype="multipart/form-data">
										    <div class="col-sm-12">

							                    <div class="m-b-10">
							                        <div class="input-group mb-3">
							                            <div class="custom-file">
							                                <input type="file" class="custom-file-input" name="guarenteedocs[]" required="required" multiple="multiple" accept="image/*,.pdf,.doc,.docx">
							                                <label class="custom-file-label" for="inputGroupFile02">Upload docs</label>
							                            </div>
							                        </div>
							                    </div>
							                </div>
							                <div class="col-sm-12">
							        			<button class="btn btn-primary">Submit</button>
							        		</div>
							    		</form>
									</div>

									<div class="row m-t-50 border-top">
										<div class="col-sm-5 m-t-50">
											<label class="control-label font-weight-bold">Additional Business Limit: </label>
									    </div>
                                        <?php
                                        if(!empty($revenue_neft_payment_logs)){
                                        ?>
                                        <div class="col-md-7 m-t-50">
											<input type="text" name="additional_revenue_value" id="additional_revenue_value" class="form-control" required value="0" maxlength="8" onkeypress="if(isNaN(String.fromCharCode(event.keyCode))) return false;" />
										</div>
                                        <?php
                                        }
                                        else{
                                        ?>
                                        <div class="col-md-7 m-t-50">
											<input type="text" disabled name="additional_revenue_value" id="additional_revenue_value" class="form-control" required value="0" maxlength="8" onkeypress="if(isNaN(String.fromCharCode(event.keyCode))) return false;" />
										</div>
                                        <?php
                                        }
                                        ?>
									</div>
									<div class="row m-t-30 text-center additional_btn_revenue" style="display: none;">
									    <div class="col-sm-8">
											<button type="button" data-limit-type="2" data-toggle="modal" data-target=".xb_recharge_wallet_form" data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn">Pay Online</button>
							    			<!-- <button type="button" data-limit-type="2" data-toggle="modal" data-target=".xb_recharge_wallet_neft" data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn">Pay NEFT</button> -->
							    		</div>
									</div>
                                    <br><br>
                                    <div class="form-group">
                                        <a href="<?=base_url('quickkyc/franchiseAgreement');?>" class="btn btn-primary" type="button">Next</a>
                                    </div>
                                </div>
								<div class="col-md-6">	
									<!--Show Logs-->
									<?php //if(!empty($revenue_neft_payment_logs)) { ?>
										<!-- <h6 class="mt-2 font-weight-bold">NEFT Details</h6>
										<div class="scroll_text">
											<table width="100%" class="table">
												<thead>
													<tr>
														<th>UTR Number</th>
														<th>Deposit Date</th>
														<th>Amount</th>
														<th>Status</th>
													</tr>
												</thead>
												<tbody>
													<?php foreach ($revenue_neft_payment_logs as $neft_log) {
													?>
													<tr>
														<td height="30"><?= $neft_log->utr_number; ?></td>
														<td><?= date('M-d-Y', $neft_log->created); ?></td>
														<td><?= $neft_log->amount; ?></td>
														<td class="status_<?= $neft_log->id; ?>">
															<?php if($neft_log->status > 0) {
																echo ($neft_log->status == 1) ? '<span class="text-success">Approved</span>' : '<span class="text-danger">Rejected</span>';
																} else { echo '<span class="text-warning">Under Processing</span>'; }  ?>
														</td>
													</tr>
													<?php } ?>
												</tbody>
											</table>
										</div> -->
									<?php //}  ?>
									<?php if(!empty($guarentee_docs)) { ?>
										<h6 class="mt-2 font-weight-bold">Bank Guarentee Details</h6>
										<div class="scroll_text">
											<table width="100%" class="table">
												<!-- <thead>
													<tr>
														<th>Date</th>
														<th>Document</th>
													</tr>
												</thead> -->
												<tbody>
													<?php
													 foreach ($guarentee_docs as $docs) {
													?>
													<tr>
														<td>
														Bank guarentee document uploaded on <?= date('M-d-Y', $docs->created); ?></td>
														<!-- <td><a style="margin-top: 0%;margin-left: 10%;" href="<?=base_url('assets/seller_upload_guarentee_docs/'. $docs->file_name);?>" target="_blank" class="btn btn-primary btn-sm">View</a></td> -->
													</tr>
													<?php } ?>
												</tbody>
											</table>
										</div>
									<?php } ?>

									<?php //if(!empty($online_payment_log)) { ?>
										<!-- <h6 class="mt-2 font-weight-bold">Online Payment Details</h6>
										<div class="scroll_text">
											<table width="100%" class="table">
												<thead>
													<tr>
														<th>Date</th>
														<th>Amount</th>
														<th>Status</th>
													</tr>
												</thead>
												<tbody>
													<?php
													foreach ($online_payment_log as $log) {
													?>
													<tr>
														<td><?= date('M-d-Y', $log->created); ?></td>
														<td><?=$log->amount;?></td>
														<td><?=$log->paid==1 ? '<span class="text-success">Success</span>':'<span class="text-danger">Failed</span>' ;?></td>
														</td>
													</tr>
													<?php } ?>
												</tbody>
											</table>
										</div> -->
									<?php //} ?>
								</div>
								<!--Show Logs-->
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
									        <label class="col-form-label"><strong class="btn-outline-success revenue_value additional_revenue_value">0</strong></label>
									    </div>
									</div>
                                    <!-- ===== RAZORPAY REMOVED - ONLY PAYU PAYMENT GATEWAY ===== -->
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="text-right col-form-label">Payment Gateway</label>
                                        </div>
                                        <label>
									            <input type="radio" name="recharge_option" value="payu" checked>
									            <label style="margin-top: 7px;">PayU</label>
									    </label>
                                    </div>
									<div class="row">
									    <div class="col-sm-12 text-center">
									        <button type="button" class="btn btn-primary revenue_guarantee_button">Pay</button>
									    </div>
									</div>
									<!-- ===== PAYUI FORM FOR SECURITY DEPOSIT ===== -->
									<form id="revenue_guarantee_payu_form" method="post" action="payu_security_deposit/checkout">
									    <input type="hidden" name="amount" id="payu_amount" value="">
									    <input type="hidden" name="firstname" id="payu_firstname" value="<?= $profile->fname . ' ' . $profile->lname; ?>">
									    <input type="hidden" name="email" id="payu_email" value="<?= $profile->email; ?>">
									    <input type="hidden" name="phone" id="payu_phone" value="<?= $profile->phone; ?>">
									    <input type="hidden" name="filter[order_ids]" id="payu_order_id" value="">
									    <!-- Payment type identifier: security_deposit or wallet_recharge -->
									    <input type="hidden" name="payment_type" id="payu_payment_type" value="security_deposit">
									    <input type="hidden" name="surl" value="<?=base_url('Payment_Security_Deposit/payustatus'); ?>">
									    <input type="hidden" name="furl" value="<?=base_url('Payment_Security_Deposit/payustatus'); ?>">
									</form>
									<!-- ===== END PAYUI FORM ===== -->
								</div>
							</div>
					    </div>
					</div>

					<div class="modal fade xb_recharge_wallet_neft" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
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
					                        <form method="post" action="quickkyc/franchise_revenue_neft_payment">
					                        	<input type="hidden" name="limit_type" class="limit_type" value="0"/>
					                            <div class="form-group row">
					                                <label class="col-sm-4 col-form-label">Amount</label>
					                                <div class="col-sm-8">
					                                    <input type="text" name="amount" id="amount" class="form-control" value="0"/>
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
					</div>
				</div>
            </div>
        </div>
	</div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script>
        function loadImg(path){
            $('#'+path).attr('src', URL.createObjectURL(event.target.files[0]));
        }        
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#logo_img').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#imglogo").change(function () {
            readURL(this);
        });
        function readURLgst(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#gst_image').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#gstimage").change(function () {
            readURLgst(this);
        });
        function companychangefunction() {
            var value = document.getElementById("companybvalue").value;
            if (value == 'soloproprietorship') {
                document.getElementById("soloproprietorship_div").style.display = "block";
                document.getElementById("partnership_div").style.display = "none";
            }
            else if (value == 'partnership') {
                document.getElementById("soloproprietorship_div").style.display = "none";
                document.getElementById("partnership_div").style.display = "block";
            }
            else {
                document.getElementById("individualrow").style.display = "none";
                document.getElementById("companyrow").style.display = "none";
            }
        }
        </Script>
        <script type="text/javascript">
            $(document).ready(function () {
                 var is_kyc="<?php echo $profile->is_kyc ?? '0'; ?>";
                 if(is_kyc==1){
                     $('#KYC').find('input,select').prop('disabled', true);
                     $('#KYC').find('button[name="kyc"]').prop('name', '');
                }
         });
        // $('#customRadioSD').click(function()
        // {
        //     ('.btn_revenue').show();
        // })
        // $('#customRadioBank').click(function()
        // {

        // })

        $('#companytype').change(function()
        { 
            var cmpvalue = $(this).val();
            if(cmpvalue == "Sole Proprietorship")
            {
                $("#soleproprietorship").show();
                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);

                $("#soleproprietorship input").prop("disabled", false);
                $("#soleproprietorship select").prop("disabled", false);
            }
            else if(cmpvalue == "Partnership" || cmpvalue == "Limited Liability Partnership" || cmpvalue == "Public Limited Company" || cmpvalue == "Private Limited Company")
            {
                $("#soleproprietorship").hide();

                $("#partnership").show();
                $("#partnership input").prop("disabled", false);
                $("#partnership select").prop("disabled", false);

                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
            }
            else
            {
                $("#soleproprietorship").hide();
                $("#partnership").hide();
                $("#partnership input").prop("disabled", true);
                $("#partnership select").prop("disabled", true);
                $("#soleproprietorship input").prop("disabled", true);
                $("#soleproprietorship select").prop("disabled", true);
                
            }
        })
       
	function readURL(input)
	{
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#logo_img').attr('src', e.target.result);
			}
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imglogo").change(function(){
        readURL(this);
    });
	
    var allNextBtn = $('.nextBtn');                 
    allNextBtn.click(function(){
        var curStep = $(this).closest(".setup-content"),
            curStepBtn = curStep.attr("id"),
            curInputs = curStep.find("input,select,textarea"),
            isValid = true;

        for(var i=0; i<curInputs.length; i++){
            if($(curInputs[i]).is(':disabled')==false)
            {
                if (!curInputs[i].validity.valid){
                    isValid = false;
                    $(curInputs[i]).closest(".form-group").addClass("has-error");
                }
                
            }    
        }
        if (isValid==true && $(this).attr('name')!='')
        {
            $('form#franchise_profile').submit();
        }
    });    
    function next_tab()
    {
        window.location.href="<?=base_url('quickkyc/franchiseCompanyInfo');?>";
    }
</script>


<!-- <script src="https://checkout.razorpay.com/v1/checkout.js?v=1.0.0"></script> -->
<script>
$(document).ready(function() {
    $('input[type="radio"]').click(function() {
        var inputValue = $(this).attr("value");
        if(inputValue == 'Bank Guarantee') {
            $(".btn_revenue").css('display', 'none');
            $(".upload_bank_docs").css('display', 'block');
        } else {
            $(".btn_revenue").css('display', 'block');
            $(".upload_bank_docs").css('display', 'none');
        }
    });

    $('.payment_btn').click(function() {
        var limit_type = $(this).data("limit-type");
        $(".limit_type").val(limit_type);
        // Update PayU form with correct amount when Pay buttons are clicked
        var amount = ($(".limit_type").val() == '2') ? $('#additional_revenue_value').val() : $('#user_revenue_value').val();
        if (!amount || isNaN(amount) || parseFloat(amount) < 100) {
            alert('Minimum payment amount is Rs. 100');
            return false;
        }
        document.getElementById('payu_amount').value = amount;
        document.getElementById('payu_order_id').value = amount;
    });
    $('.d-inline-block').attr('data-toggle', 'tooltip');
 
 $('.d-inline-block').attr('tabindex', '0');
 $('.d-inline-block').attr('data-placement', 'top');
 $('.d-inline-block').attr('title', 'Minimum Monthly Business Commitment is 10000');

    $(".payment_btn").prop('disabled', true);
    $("#user_revenue_value").keyup(function() {
        var inputValue = $('input[type="radio"]:checked').attr("value");
        //$('.btn_revenue').css('display', 'none');
        $('.d-inline-block').attr('data-toggle', 'tooltip');
 
 $('.d-inline-block').attr('tabindex', '0');
 $('.d-inline-block').attr('data-placement', 'top');
 $('.d-inline-block').attr('title', 'Minimum Monthly Business Commitment is 10000');
        $(".payment_btn").prop('disabled', true);
        var user_revenue_value = parseInt($(this).val());
        if((inputValue == 'Security Deposit') && (user_revenue_value > 9999) && !isNaN(user_revenue_value)) {
            $(".revenue_value").html(user_revenue_value);
            $("#amount").val(user_revenue_value);
            $(".payment_btn").prop('disabled', false);
            $('.d-inline-block').attr('data-toggle', '');
 
 $('.d-inline-block').attr('tabindex', '');
 $('.d-inline-block').attr('data-placement', '');
 $('.d-inline-block').attr('title', '');
           // $('.btn_revenue').css('display', 'block');
        }
    });

    $("#additional_revenue_value").keyup(function() {
        $('.additional_btn_revenue').css('display', 'none');
        var additional_revenue_value = parseInt($(this).val());
        if((additional_revenue_value > 0) && !isNaN(additional_revenue_value)) {
            $(".additional_revenue_value").html(additional_revenue_value);
            $("#amount").val(additional_revenue_value);
            $('.additional_btn_revenue').css('display', 'block');
        }
    });
});

/* ===== RAZORPAY FUNCTIONS COMMENTED OUT - USING PAYU ONLY ===== */
/*
function revenue_guarantee_pay_razorpay(amount = 0, payment_id = false, order_id = false) {
    if (payment_id == '')
        return false;
    var options = {
        "key": "<?= $this->config->item('razorpay_key'); ?>", // Enter the Key ID generated from the Dashboard
        "amount": amount * 100,
        "order_id": order_id,
        "currency": "INR",
        "name": "Xpressbees",
        "description": "Security Deposit",
        "handler": revenue_guarantee_rzp_response,
        "prefill": {
            "name": "<?= $profile->fname . ' ' . $profile->lname; ?>",
            "email": "<?= $profile->email; ?>",
            "contact": "<?= $profile->phone ?>"
        },
        "notes": {
            "seller_id" : "<?= $profile->user_id?>",
            "payment_id": payment_id,
            "order_id": "SD_"+order_id,
        },
        "theme": {
            "color": "#12263f"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
}

function revenue_guarantee_rzp_response(response) {
    document.getElementById('revenue_guarantee_razorpay_payment_id').value = response.razorpay_payment_id;
    document.getElementById('revenue_guarantee_rzp_success_form').submit();
}
*/ /* ===== END RAZORPAY FUNCTIONS ===== */
</script>   
<!-- ===== PAYU PAYMENT HANDLER SCRIPT ===== -->
<script>
$(document).ready(function(){
    $('.revenue_guarantee_button').on('click', function(e){
        e.preventDefault();
        
        // Get the amount based on limit type
        var amount = ($('.limit_type').val() == '2') ? $('#additional_revenue_value').val() : $('#user_revenue_value').val();
        
        // Validate amount - minimum is 100
        if (!amount || isNaN(amount) || parseFloat(amount) < 100) {
            alert('Minimum payment amount is Rs. 100');
            return false;
        }
        
        // Set form values for PayU
        document.getElementById('payu_amount').value = amount;
        document.getElementById('payu_order_id').value = amount;
        
        // Submit form to PayU checkout handler
        console.log('Submitting PayU form with amount: ' + amount);
        document.getElementById('revenue_guarantee_payu_form').submit();
    });
});

function revenue_guarantee_pay_payu(amount = 0, payment_id = false, order_id = false) {
    // Validate amount - minimum is Rs. 100
    if (!amount || isNaN(amount) || parseFloat(amount) < 100) {
        alert('Minimum payment amount is Rs. 100');
        return false;
    }
    
    if (!payment_id || !order_id) {
        alert('Payment initialization failed. Please try again.');
        return false;
    }
    
    // Populate PayU form fields with values from AJAX response
    document.getElementById('payu_amount').value = amount;
    document.getElementById('payu_order_id').value = order_id;
    
    // Add payment_type to form (security_deposit for revenue guarantee)
    document.getElementById('payu_payment_type').value = 'security_deposit';
    
    // Submit form to server-side PayU checkout controller
    console.log('Submitting PayU form - Amount: ' + amount + ', Order ID: ' + order_id + ', Payment ID: ' + payment_id);
    document.getElementById('revenue_guarantee_payu_form').submit();
}
</script>
<!-- ===== END PAYU HANDLER SCRIPT ===== -->