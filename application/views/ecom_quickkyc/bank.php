<?php
$data['profile']=$profile;
$data['url']=$url=(isset($profile->agreement_status) && $profile->agreement_status==1 && $page_type=='agreement')?'agreement_upload':$page_type;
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
        <div class="container m-t-20">
            <?php if (!empty($this->session->flashdata('error'))) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php } ?>
        </div>
		<div class="col-lg-12 m-b-30">
        <div class="card m-b-30">                
            <div class="card-header">
                <div class="card-title">Profile and Company Details</div>
            </div>

            <div class="stepwizard">
                    <div class="stepwizard-row setup-panel">
                        <div class="stepwizard-step">
                        <a href="<?=base_url('ecomquickkyc'); ?>" type="button" class="btn btn-circle btn-light <?=$page_type=='kyc'?'btn-primary':'' ?>">1</a>
                        <p>KYC</p>
                        </div>
                        <div class="stepwizard-step">
                        <a href="<?=base_url('ecomquickkyc/companyInfo'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='company_info'?'btn-primary':'' ?>" >2</a>
                        <p>Company Info</p>
                        </div>
                        <div class="stepwizard-step">
                        <a href="<?=base_url('ecomquickkyc/bankDetails'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='bank_details'?'btn-primary':'' ?>" >3</a>
                        <p>Bank Details</p>
                        </div>
                        
                        <div class="stepwizard-step">
                        <a href="<?=base_url('ecomquickkyc/agreement'); ?>" type="button" class="btn btn-light btn-circle <?=$page_type=='agreement' || $page_type=='agreement_upload'?'btn-primary':'' ?>">4</a>
                        <p>Agreement</p>
                        </div>
                    </div>
                </div>
            
            <div class="card-body">
            <div class="tab-content" id="myTabContent2">                    
            <form method="post" action="<?= current_url(); ?>" id="franchise_profile" enctype="multipart/form-data">
                <div class="card-body setup-content" id="Bank_Details">
                    <div class="row">                    
                        <?php
                            if(!empty($profile->cmp_accntholder) && !empty($profile->cmp_accno) && !empty($profile->cmp_bankname) && !empty($profile->cmp_bankbranch) && !empty($profile->cmp_acctype) && !empty($profile->cmp_accifsc))
                            {
                            ?>
                            <div class="table-responsive">
                            <table class="table table-hover table-sm">
                            <thead>
                            <tr>
                            <th>Cheque Image</th>
                            <th>A/c. Name</th>
                            <th>A/c No</th>
                            <th>Bank Name</th>
                            <th>Branch</th>
                            <th>Address</th>
                            <th>Acc. Type</th>
                            <th>IFSC Code</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                    <?php if($profile->cmp_chequeimg == '')
                                    {
                                    ?>
                                    
                                    <?php    
                                    }
                                    else
                                    {
                                    ?>
                                        <a style="margin-top: 0%;margin-left: 10%;" href= "<?php echo (strpos($profile->cmp_chequeimg, "amazonaws.com") !== false) ? ($profile->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $profile->cmp_chequeimg); ?>" target="_blank" class="btn btn-primary btn-sm">View</a></td>
                                    <?php
                                    }
                                    ?>
                                    <td><?= $profile->cmp_accntholder; ?></td>
                                    <td><?= $profile->cmp_accno; ?></td>
                                    <td><?= $profile->cmp_bankname; ?></td>
                                    <td><?= $profile->cmp_bankbranch; ?></td>
                                    <td style="width: 15%;"><?= $profile->cmp_bank_add; ?></td>
                                    <td><?= $profile->cmp_acctype; ?></td>
                                    <td><?= $profile->cmp_accifsc; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <?php }else{ ?>
                    
                        <div class="col-md-6">
                            <div class="form-row">
                            <div class="form-group col-md-6 required">
                            <label class="control-label">Account Name</label>
                            <input type="text" autocomplete="nope" name="cmp_accntholder" class="form-control" value="<?=set_value('cmp_accntholder', !empty($profile->cmp_accntholder) ? $profile->cmp_accntholder : '');?>"/>
                            </div>                            
                            <div class="form-group col-md-6 required">
                            <label class="control-label">Account No.</label>
                            <input type="text" autocomplete="nope" name="cmp_accno" class="form-control" value="<?=set_value('cmp_accno', !empty($profile->cmp_accno) ? $profile->cmp_accno : '');?>"/>
                            </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6 required">
                                    <label class="control-label">IFSC Code</label>
                                    <input type="text" autocomplete="nope" name="cmp_accifsc" id="cmp_accifsc" class="form-control" value="<?=set_value('cmp_accifsc', !empty($profile->cmp_accifsc) ? $profile->cmp_accifsc : '');?>">
                                    <span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span><br/>
                                    <a id="show_button" data-toggle="modal" data-target="#exampleModalCenter"><i class="mdi mdi-plus-circle"></i> Add Bank</a>
                                </div>
                                <div class="form-group col-md-6 required">
                                    <label class="control-label">Bank Name</label>
                                    <input type="text" autocomplete="nope" name="cmp_bankname" id="cmp_bankname" class="form-control" value="<?=set_value('cmp_bankname', !empty($profile->cmp_bankname) ? $profile->cmp_bankname : '');?>" readonly/>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6 required">
                                    <label class="control-label">Bank Branch</label>
                                    <input type="text" autocomplete="nope" name="cmp_bankbranch" id="cmp_bankbranch" class="form-control" value="<?=set_value('cmp_bankbranch', !empty($profile->cmp_bankbranch) ? $profile->cmp_bankbranch : '');?>" readonly/>
                                </div>
                                <div class="form-group col-md-6 required">
                                    <label class="control-label">Bank Address</label>
                                    <textarea autocomplete="nope" name="cmp_bank_add" id="cmp_bank_add" class="form-control" readonly><?=set_value('cmp_bank_add', !empty($profile->cmp_bank_add) ? $profile->cmp_bank_add : '');?></textarea>	
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-6 required">
                                    <label class="control-label">Bank City</label>
                                    <input type="text" autocomplete="nope" name="cmp_bank_city" id="cmp_bank_city" class="form-control" value="<?=set_value('cmp_bank_city', !empty($profile->cmp_bank_city) ? $profile->cmp_bank_city : '');?>" readonly>
                                </div>
                                <div class="form-group col-md-6 required">
                                    <label class="control-label">Bank State</label>
                                    <input type="text" autocomplete="nope" name="cmp_bank_state" id="cmp_bank_state" class="form-control" value="<?=set_value('cmp_bank_state', !empty($profile->cmp_bank_state) ? $profile->cmp_bank_state : '');?>" readonly/>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-12 required">
                                    <label class="control-label">Account Type</label>
                                    <select class="form-control" name="cmp_bankacctype">
                                        <option value="">Select Account Type</option>
                                        <option value="Current Account" <?php echo set_select('cmp_bankacctype','Current Account', (!empty($profile->cmp_bankacctype) && $profile->cmp_bankacctype == "Current Account" ? TRUE : FALSE )); ?>>Current Account</option>
                                        <option value="Saving Account" <?php echo set_select('cmp_bankacctype','Saving Account', (!empty($profile->cmp_bankacctype) && $profile->cmp_bankacctype == "Saving Account" ? TRUE : FALSE )); ?>>Saving Account</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-row">
                                <div class="form-group col-md-6 required">
                                <label class="control-label">Upload Cancelled Cheque</label>
                                <input type="file" name="cmpchequeimg" id="cmpchequeimg">
                                <span id="message" style="color:#8b0001">(Only jpg,jpeg,png,pdf and size less then 2 Mb.)</span>
                                <input type="hidden" name="uploadedimage" value="<?= set_value('cmpchequeimg', !empty($profile->cmp_chequeimg) ? $profile->cmp_chequeimg : ''); ?>" id="logo_field">           
                            </div>
                        </div>
                        <div class="col-md-6" style="padding: 0px;">
                            <div class="form-group">
                                <span class="image-box-content">
                                    <img src="<?=base_url('assets/seller_company_Cheque/dummy_img.jpg');?>" id="cancel_check_preview" width="100" height="100">
                                </span>
                                </div>
                            </div>
                            <div class="form-group">
                                <button class="btn nextBtn btn-primary" name="bank_details" type="button">Save Changes</button>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
                </div>
            </form> 
                           
</div>
            </div>
        </div>
	</div>

     <!--add bank popup start-->
     <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Bank Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" class="all_bank_details">
                    <?php include VIEWPATH . 'ecom_quickkyc/add_bank_form.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <!--add bank popup stop-->

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <Script>
        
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
	
    var  allNextBtn = $('.nextBtn');                 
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
        window.location.href="<?=base_url('ecomquickkyc/CompanyInfo');?>";
    }
</script>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script type="text/javascript">
     $('#show_button').hide();
$("#cmp_accifsc").change(function(){
	var cmp_accifsc = $('#cmp_accifsc').val();
	document.getElementById('errormsg').innerHTML = "";
	if(cmp_accifsc == "")
	{
		$('#cmp_bankname').val('');
		$('#cmp_bankbranch').val('');
		$('#cmp_bank_add').val('');
		$('#cmp_bank_city').val('');
		$('#cmp_bank_state').val('');
	}
	else
	{
		$.ajax({
		type: 'POST',
		url: "profile/getbankdetails", //file which read zip code excel file
		data: { 'cmp_accifsc' : cmp_accifsc },
		success: function(data){
			if(data == ''){
				$('#cmp_bankname').val('');
				$('#cmp_bankbranch').val('');
				$('#cmp_bank_add').val('');
				$('#cmp_bank_city').val('');
				$('#cmp_bank_state').val('');
				document.getElementById('errormsg').innerHTML = "Bank details not get please fill.";
                $('#show_button').show();
				$('#pincode').focus();
				return false;
			}
			else{
				var getData = $.parseJSON(data);
				$('#cmp_bankname').val(getData.bank_name);
				$('#cmp_bankbranch').val(getData.branch);
				$('#cmp_bank_add').val(getData.address);
				$('#cmp_bank_city').val(getData.city);
				$('#cmp_bank_state').val(getData.state);
			}
		},
		});
	}
})

$("#cmpchequeimg").on("change", function()
{
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('cmpchequeimg', file_data);
    $.ajax({
        url: 'ecomquickkyc/upload_image_bank',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {

            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#logo_preview").attr('src',data.success);
                $("#logo_field").val(data.success);
            }
            else{
                $("#message").html(data.message);
            }
        }
    });
})
$(".all_bank_details").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'ecomquickkyc/bank_add_form',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                setTimeout(function () {
                    window.location.href = "<?php echo base_url('ecomquickkyc/bankDetails');?>"; 
                }, 2000); 
            }
            else {
                alert(data.error);
            }
        }
    });
});

</script>