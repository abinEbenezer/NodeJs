					
					<div class="modal-body">
						<h4 class="nimbuspost_cmp">Login Details</h4>
						<hr style="border-top: 1px solid #004080;">
						<div class="row">
						<?php
						if (!empty($singleuserdetail[0]->sellerid)) {
						?>
							<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid;?>">
						<?php
						}
						?>
						<div class="form-group col-sm-4 required">
							<label class="control-label">First Name</label>
							<input type="text" class="form-control" placeholder="First Name" name="firstsellername" value="<?php echo $singleuserdetail[0]->fname; ?>" />
						</div>
						<div class="form-group col-sm-4 required">
							<label class="control-label">Last Name</label>
							<input type="text" class="form-control" placeholder="Last Name" name="lastsellername" value="<?php echo $singleuserdetail[0]->lname; ?>" />
						</div>
						<div class="form-group col-sm-4 required">
							<label class="control-label">Company Name</label>
							<input type="text" class="form-control" placeholder="Company Name" name="editcmpname" value="<?php echo $singleuserdetail[0]->company_name; ?>">
						</div>
						<div class="form-group col-sm-6 required">
							<label class="control-label">Email</label>
							<input type="email" class="form-control" name="useremail" placeholder="Company Email" value="<?php echo $singleuserdetail[0]->email; ?>">
						</div>
						<div class="form-group col-sm-6 required">
							<label class="control-label">Contact No</label>
							<input type="text" class="form-control" placeholder="Company Phone" name="editphone" value="<?php echo $singleuserdetail[0]->phone; ?>">
						</div>
						<div class="form-group col-sm-6 required">
							<label class="control-label">S/O or D/O</label>
							<input type="text" class="form-control" name="relation" placeholder="S/O or D/O" value="<?php echo $singleuserdetail[0]->relation; ?>">
						</div>
						<div class="form-group col-sm-6 required">
							<label class="control-label">Age</label>
							<input type="text" class="form-control" placeholder="Age" name="age" value="<?php echo $singleuserdetail[0]->age; ?>">
						</div>
						</div>
						<hr style="border-top: 1px solid #004080;">
						<h4 class="nimbuspost_cmp">Company Details</h4>
						<div class="row">
							<div class="form-group col-sm-6 required">
								<label class="control-label">Company Email</label>
								<input type="email" class="form-control" placeholder="Company Email" name="editcmpemail" value="<?php echo $singleuserdetail[0]->cmp_email; ?>">
							</div>
							<div class="form-group col-sm-6 required">
								<label class="control-label">Company Contact </label>
								<input type="text" class="form-control" placeholder="Company Phone" name="editcmpphone" value="<?php echo $singleuserdetail[0]->cmp_phone; ?>">
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 required">
								<label class="control-label">Company Add</label>
								<textarea name="editaddress" class="form-control"><?php echo $singleuserdetail[0]->cmp_address; ?></textarea>
							</div>
						</div>
						<div class="row">
							
							<div class="form-group col-sm-3 required">
								<label class="control-label">Pin Code</label>
								<input type="text" class="form-control" id="pincode" name="editpincode" placeholder="Pin Code" value="<?php echo $singleuserdetail[0]->cmp_pincode; ?>">
							</div>
							<div class="form-group col-sm-3 required">
								<label class="control-label">City</label>
								<input type="text" name="editcity" id="getcity" class="form-control" placeholder="City" value="<?php echo $singleuserdetail[0]->cmp_city; ?>" />
							</div>
							<div class="form-group col-sm-3 required">
								<label class="control-label">District</label>
								<input type="text" class="form-control" name="editdistrict" placeholder="Pin District" value="<?php echo $singleuserdetail[0]->cmp_distr; ?>">
							</div>
							<div class="form-group col-sm-3 required">
								<label class="control-label">State</label>
								<input type="text" name="editstate" id="getstate" class="form-control" placeholder="State" value="<?php echo $singleuserdetail[0]->cmp_state; ?>" />
							</div>
							
						</div>
						<div class="row">
							<div class="form-group col-sm-6 required">
								<label class="control-label">Pan Number</label>
								<input type="text" class="form-control" name="editpanno" placeholder="Pan No" value="<?php echo $singleuserdetail[0]->cmp_pan; ?>">
							</div>
							<div class="form-group col-sm-6">
								<label>GST Number</label>
								<input type="text" class="form-control" placeholder="GST No." name="editgstno" value="<?php echo $singleuserdetail[0]->cmp_gstno; ?>">
							</div>
						</div>
						<div class="row">
						<?php
                                if(!empty($singleuserdetail[0]->cmp_gstimg))
                                {
                                    $path = pathinfo($singleuserdetail[0]->cmp_gstimg, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download GST PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->cmp_gstimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_gstimg) : (base_url() . 'assets/seller_company_gstimages/' . $singleuserdetail[0]->cmp_gstimg); ?>" class="btn btn-sm btn-info">Download GST PDF</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->cmp_gstimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_gstimg) : (base_url() . 'assets/seller_company_gstimages/' . $singleuserdetail[0]->cmp_gstimg); ?>" style="width: 40%;height: 80%;display: block;">
                                    </div>
                                    <?php
                                    }
                                }
                                else
                                {
                        ?>
                            <?php
                            }
                            ?>			
					   <div class="form-group col-sm-6">
                                <label class="control-label">Upload GST</label>
                                <div class="input-group">
                                    <input type="file" name="gstfileupload" id="gstupload">
                                    <span id="gstmessage" style="color:#8b0001"></span>
                                    <input type="hidden" name="gstfile" value="<?= set_value('gstfileupload', !empty($singleuserdetail[0]->cmp_gstimg) ? $singleuserdetail[0]->cmp_gstimg : ''); ?>" id="gst_file2">
                                </div> 
                        </div>   
					</div>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-primary">Save changes</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					</div>
                    
<script>
$("#pincode").change(function(){
	//alert("test");die();
    var pincode = $('#pincode').val();
    document.getElementById('errormsg').innerHTML = "";
    if(pincode == "")
    {
        $('#getcity').val('');
        $('#getstate').val('');
    }
    else
    {
        $.ajax({
        type: 'POST',
        url: "profile/getcitystate", //file which read zip code excel file
        data: {'pincode' : pincode },
        success: function(data){
            if(data == ''){
                $('#getcity').val('');
                $('#getstate').val('');
                document.getElementById('errormsg').innerHTML = "Pincode not available";
			    $('#pincode').focus();
			    return false;
            }
            else{
                var getData = $.parseJSON(data);
                $('#getcity').val(getData.district);
                $('#getstate').val(getData.state);
            }
        },
        });
    }
});

</script>