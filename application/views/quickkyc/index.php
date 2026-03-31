            <style>
                .form-group.col-md-6.required .control-label:after {
                    content: "*";
                    color: red;
                    font-weight: bold;
                }

                .form-group.col-md-12.required .control-label:after {
                    content: "*";
                    color: red;
                    font-weight: bold;
                }
                #message
                {
                    color: #009973;
                    font-weight: 600;
                }
            </style>
            <div class="row">
                <div class="col-lg-6 m-b-30">
                    <div class="card shadow-lg">
                        <div class="p-all-25">
                            <div id="rootwizard">
                                <ul class="nav nav-pills nav-justified mb-3">
                                    <li class="nav-item">
                                        <a class="nav-link show <?php if($this->uri->uri_string() == 'quickkyc'){echo 'active';}?>" href="<?php echo base_url('quickkyc');?>" data-toggle="tab">Verify Identity</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link show <?php if($this->uri->uri_string() == 'quickkyc/bank_verfication'){echo 'active';}?>" href="<?php echo base_url('quickkyc/bank_verfication');?>" data-toggle="tab">Bank Account Details</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link show" href="#tab3" data-toggle="tab" >Agreement</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane p-b-20 show active" id="tab1">
                                        <form method="post" id="kyc_form_data">
                                            <?php
                                                $companytype = set_value('companytype', !empty($profile->companytype) ? $profile->companytype : '');
                                            ?>
                                            <div class="form-group">
                                                <label>Select Type of KYC</label>
                                                <select id="kyctype" class="form-control" Name="kyctype">
                                                    <option value="">Select Type</option>
                                                    <option value="Sole Proprietorship"<?php echo set_select('companytype','Sole Proprietorship', (!empty($profile->companytype) && $profile->companytype == "Sole Proprietorship" ? TRUE : FALSE )); ?>>Sole Proprietorship</option>
                                                    <option value="Partnership"<?php echo set_select('companytype','Partnership', (!empty($profile->companytype) && $profile->companytype == "Partnership" ? TRUE : FALSE )); ?>>Partnership</option>
                                                    <option value="Limited Liability Partnership"<?php echo set_select('companytype','Limited Liability Partnership', (!empty($profile->companytype) && $profile->companytype == "Limited Liability Partnership" ? TRUE : FALSE )); ?>>Limited Liability Partnership</option>
                                                    <option value="Public Limited Company"<?php echo set_select('companytype','Public Limited Company', (!empty($profile->companytype) && $profile->companytype == "Public Limited Company" ? TRUE : FALSE )); ?>>Public Limited Company</option>
                                                    <option value="Private Limited Company"<?php echo set_select('companytype','Private Limited Company', (!empty($profile->companytype) && $profile->companytype == "Private Limited Company" ? TRUE : FALSE )); ?>>Private Limited Company</option>
                                                </select>
                                            </div>
                                            <div>
                                                <div class="form-group">
                                                    <label>Document Type<span class="required">*</span></label>
                                                    <select id="documenttype" class="form-control" Name="documenttype">
                                                        <option value="">Select Document Type</option>
                                                        <option value="e-aadhaar" <?php echo set_select('documenttype','e-aadhaar', (!empty($profile->document_type) && $profile->document_type == "e-aadhaar" ? TRUE : FALSE )); ?>>Aadhar Card</option>
                                                        <option value="e-gst" <?php echo set_select('documenttype','e-gst', (!empty($profile->document_type) && $profile->document_type == "e-gst" ? TRUE : FALSE )); ?>>GST Number</option>
                                                    </select>
                                                </div>
                                                <div id="aadhar_document" class="form-group" <?= $profile->document_type =='e-aadhaar'?'': 'style="display:none;"';?>>
                                                    <label class="control-label">Aadhar Number<span class="required">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" id="documentno" value="<?php echo $profile->kycdoc_id; ?>" class="form-control" Name="aadhardocumentno" placeholder="Enter Aadhar Number">
                                                        <div class="input-group-append">
                                                        <button type="submit" class="btn btn-success">Send OTP</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="gst_document" class="form-group" <?= $profile->document_type =='e-gst'?'': 'style="display:none;"';?>>
                                                    <label class="control-label">GST Number<span class="required">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" id="documentno" value="<?php echo $profile->kycdoc_id; ?>" class="form-control" Name="gstdocumentno" placeholder="Enter GST Number">
                                                        <div class="input-group-append">
                                                        <button type="submit" class="btn btn-success">Send OTP</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="verifyShow" class="form-group" style="display:none;">
                                                    <label>OTP<span class="required">*</span></label>
                                                    <input type="text" class="form-control" placeholder="OTP" id="otp" name="otp">
                                                    <input type="hidden" Name="client_id" id="client_id">
                                                    <span id="message"></span>
                                                </div>
                                            </div>
                                        </form>
                                        <ul id="submitulsection" class="nav nav-pills justify-content-between wizard" style="display:none;">
                                            <li class="nav-item next" <?= $profile->is_kyc =='1'?'': 'style="display:none;"';?>>
                                                <button onclick="kycSubmit();" class="nav-link btn btn-warning">Update Identity</button>
                                            </li>
                                            <li class="nav-item next">
                                                <button onclick="kycSubmit();" class="nav-link btn btn-primary">Submit</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
            <script>
            $('#documenttype').change(function()
            {
                var value = $(this).val();
                if(value == "e-aadhaar")
                {
                    $("#aadhar_document").show();
                    $("#gst_document").hide();
                }
                else if(value == "e-gst")
                {
                    $("#aadhar_document").hide();
                    $("#gst_document").show();
                }
                else
                {
                    $("#aadhar_document").hide();
                    $("#gst_document").hide();
                }
            });

            $("#kyc_form_data").submit(function(event)
            {
                event.preventDefault();
                $.ajax({
                    url: '<?php echo base_url();?>quickkyc/generate_otp_post',
                    type: "POST",
                    data: $(this).serialize(),
                    cache: false,
                    success: function(data)
                    {
                        if (data)
                        {
                            $("#verifyShow").show();
                            $("#submitulsection").show();
                            var details = JSON.parse(data);
                            document.getElementById('message').innerHTML = details['message'];
                            document.getElementById('client_id').value = details['client_id'];
                            
                        }   
                        else
                        {
                            var details = JSON.parse(data);
                            document.getElementById('message').innerHTML = details['message'];
                        }
                    }
                });
            });
            
            function kycSubmit()
            {
                var type            = $('#kyctype').val();
                var documenttype    = $('#documenttype').val();
                var documentno      = $('#documentno').val();
                var client_id       = $('#client_id').val();
                var otp             = $('#otp').val();
                event.preventDefault();
                $.ajax({
                    url: '<?php echo base_url();?>quickkyc/create_post',
                    type: "POST",
                    data: {'type':type,'documenttype':documenttype,'documentno':documentno,'client_id':client_id,'otp':otp},
                    cache: false,
                    success: function(data)
                    {
                        if (data)
                        {
                            var details = JSON.parse(data);
                            document.getElementById('message').innerHTML = details['message'];
                        }   
                        else
                        {
                            var details = JSON.parse(data);
                            document.getElementById('message').innerHTML = details['message'];
                        }
                    }
                });
            }
            </script>