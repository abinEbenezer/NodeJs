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

 
.loader {
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  width: 20px;
  height: 20px;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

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
                        <div class="card-body setup-content" id="Company_Info" >
                            <div class="row">
                            <div class="col-md-6">
                          <?php 
                          if(!empty($mycontract)){
                              ?>
                            <div class="form-group col-sm-9">
                                            <strong>Agreement Status</strong>
                                            <button type="button" class="btn btn-sm  ml-4 <?php if( !empty($mycontract->status) && $mycontract->status==1){ echo "btn-success";}else{echo "btn-danger";} ?>" style="float:right"><?php if( !empty($mycontract->status) && $mycontract->status==1){ echo "Confirm";}else{echo "Pending";

                                            } ?></button>
                            </div>
                     
                         <!--   <div class="form-group col-sm-9">
                                            <strong>Apply For Signatory</strong>
                                            <button type="button" class="btn btn-sm  ml-4 btn-danger" onclick="apply_signatory(<?php echo $mycontract->user_id; ?>)"  <?php if($mycontract->stamp_content =='' || $mycontract->request_singing_status==1){echo "disabled"; }else{} ?>  style="float:right">Apply</button>
                            </div>-->
                            <div class="form-group col-sm-9">
                                            <strong>Signatory Status:</strong>
                                                    </div>
                            <div class="form-group col-sm-9">
                                            <strong>Second Party</strong>
                                            <button type="button" class="btn btn-sm  ml-4 <?php if( !empty($mycontract->status_first_party) && $mycontract->status_first_party=="confirm"){ echo "btn-success";}else{echo "btn-danger";} ?>" style="float:right"><?php if( !empty($mycontract->status_first_party) ){ echo $mycontract->status_first_party;}else{echo "Pending";} ?></button>
                            </div>
                            <div class="form-group col-sm-9">
                                            <strong>First Party</strong>
                                            <button type="button" class="btn btn-sm  ml-4 <?php if( !empty($mycontract->status_second_party) && $mycontract->status_second_party=="confirm"){ echo "btn-success";}else{echo "btn-danger";} ?>" style="float:right"><?php if( !empty($mycontract->status_second_party) ){ echo $mycontract->status_second_party;}else{echo "Pending";} ?></button>
                            </div>
                            <div class="form-group col-sm-9">
                                            <strong>Final Agreement  Status</strong>
                                            <button type="button" class="btn btn-sm  ml-4 <?php if( !empty($mycontract->signatory_content)){ echo "btn-success";}else{echo "btn-danger";} ?>" style="float:right"><?php if( !empty($mycontract->signatory_content) ){ echo 'Completed';}else{echo "Pending";} ?></button>
                            </div>
                            <?php } ?>
                            </div>
                                <div class="col-md-12">
                                    <?php
                                    if(!empty($profile->seller_upload_agree) && $profile->agreement_status == '1' && $profile->upload_aggreement_status == '1')
                                    {
                                    ?>
                                    <?php
                                            if(!empty($mycontract->signatory_content) ) {               
                                            ?>
                                        <div class="form-group col-sm-6">
                                            
                                            <strong>Download Your Agreement</strong>
                                           <!-- <a class="btn btn-primary btn-sm  ml-4" target="_blank" href="<?php echo base_url();?>assets/company_agreement/<?php echo $profile->agreement_url;?>">Download</a>-->
                                         
                                           <a class="btn btn-primary btn-sm  ml-4" target="_blank" href="<?= $mycontract->signatory_content; ?>">Download</a>
                                           
                                        </div>
                                        <?php }else if(empty($mycontract->content)){
                                            ?>
 <div class="form-group col-sm-6">
                                            
                                            <strong>Download Your Agreement</strong>
                                           <!-- <a class="btn btn-primary btn-sm  ml-4" target="_blank" href="<?php echo base_url();?>assets/company_agreement/<?php echo $profile->agreement_url;?>">Download</a> -->
                                           <a class="btn btn-primary btn-sm  ml-4" target="_blank" href="<?php echo $profile->agreement_url;?>">Download</a>
                                              
                                        </div>

                                        <div class="form-group col-sm-6">
                                            <strong>Download Your Uploaded Agreement</strong>
                                            <a class="btn btn-primary btn-sm  ml-4" target="_blank" href="<?php echo $profile->seller_upload_agree;?>">Download</a>
                                        </div>
                                        </div>
                                            <?php
                                        } ?>
                                       
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                        <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                                        <?php
                                        if($profile->agreement_status == '0' && $profile->login_role != '1')
                                        {
                                        ?>
                                            <div class="card-body" style="height: 400px;width: 100%;margin-top: 0px;overflow-y: scroll;">
                                                <?php include_once('franchise_agreement_pdf.php');?>
                                            </div>
                                            <div class="form-group m-t-20" style="float: right;display: flex;">
                                                <label>
                                                <input type="hidden" value="acceptaggrement" name="status">
                                                     <input type="checkbox" require name="agreement_status" class="btn btn-primary"> I accept the Aggrement
                                                 </label>
                                                 <br>
                                                 <button type="submit" class="btn nextBtn btn-primary" id="franchise_agreement" style="margin-left: 20px;margin-top: -5px;">Submit</button>
                                                 <button type="submit" class="btn nextBtn" id="franchise_agreement2" style="margin-left: 20px;margin-top: -5px;"><div class="loader"></div></button>
                                               
                                             </div>
                                         <?php
                                         }
                                         else if($profile->agreement_status == '0' && $profile->login_role == '1')
                                         {
                                         ?>
                                             <div class="card-body" style="height: 400px;width: 100%;margin-top: 0px;overflow-y: scroll;">
                                                 <?php include_once('fba_agreement_pdf.php');?>
                                             </div>
                                             <div class="form-group m-t-20" style="float: right;display: flex;">
                                                 <label>
                                                    <input type="hidden" value="acceptaggrement" name="status">
                                                    <input type="checkbox" require name="agreement_status" class="btn btn-primary"> I accept the Aggrement
                                                </label>
                                                <br>
                                                <button type="submit" class="btn nextBtn btn-primary" id="franchise_agreement" style="margin-left: 20px;margin-top: -5px;">Submit</button>
                                                <button type="submit" class="btn nextBtn" id="franchise_agreement2" style="margin-left: 20px;margin-top: -5px;"><div class="loader"></div></button>
                                              
                                            </div>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <?php
                                            if(!empty($mycontract->signatory_content)) {               
                                            ?>
                                            <div class="form-group col-sm-12">
                                                <h3>Download Your Agreement</h3>
                                                <a class="btn btn-primary btn-sm ml-4" target="_blank" href="<?= $mycontract->signatory_content; ?>">Download</a>
                                            </div>
                                            <?php } elseif(empty($mycontract->user_id) && $profile->agreement_status == '1'){
                                                ?>
                                                    <h3>Download Your Agreement</h3>
                                                    <!-- <a class="btn btn-primary btn-sm ml-4" target="_blank" href="<?php echo base_url();?>assets/company_agreement/<?php echo $profile->agreement_url;?>">Download</a> -->

                                                    <a class="btn btn-primary btn-sm ml-4" target="_blank" href="<?php echo $profile->agreement_url;?>">Download</a>

                                               <div class="form-group col-sm-6">
                                                <label>Upload Your Signed Agreement</label><br>
                                                <input type="hidden" value="uploadaggrement" name="status">
                                                <input type="file" name="agreementupload">
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button type="submit" class="btn nextBtn btn-primary">Upload Agreement</button>
                                                </div>
                                            </div>
                                                <?php
                                                }?>
                                          
                                        </form>   
                                        <?php
                                        }
                                    }
                                        ?>
                                        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	</div>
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
    });    
    function next_tab()
    {
        window.location.href="<?=base_url('quickkyc/franchiseCompanyInfo');?>";
    }

    function apply_signatory(id){
       
        $.ajax({
            url: 'quickkyc/apply_signatory',
            type: "POST",
            data: {
                id: id,
            },
            datatype: "JSON",
            cache: false,
            success: function (data) {
                alert(data);
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    }
    $('#franchise_agreement2').hide();
    $('#franchise_agreement').on('click',function(){

        $('#franchise_agreement').hide();
        $('#franchise_agreement2').show();
        $.ajax({
                url: 'quickkyc/request_mycontract',
                type: "GET",
                datatype: "JSON",
                cache: false,
                success: function(data)
                {
                    if (data.success){
               
                    location.reload();
                }
                else if (data.error){

                    alert(data.error);
                }
                }
            });
     
        
    });
</script>