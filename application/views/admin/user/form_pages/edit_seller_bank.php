<div class="modal-body">
						<div class="row">
						<?php
						if (!empty($singleuserdetail[0]->sellerid)) {
						?>
							<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid;?>">
						<?php
						}
						?>
							<div class="form-group col-sm-6 required">
								<label>Account Name</label>
								<input type="text" name="cmp_accntholder" class="form-control" placeholder="Account Holder Name" value="<?php echo $singleuserdetail[0]->cmp_accntholder; ?>" />
							</div>
							<div class="form-group col-sm-6">
								<label>Account Number</label>
								<input type="text" name="cmp_accno" class="form-control" placeholder="Account Number" value="<?php echo $singleuserdetail[0]->cmp_accno; ?>">
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-6">
								<label>IFSC Code</label>
								<input type="text" name="cmp_accifsc" id="cmp_accifsc" class="form-control" placeholder="IFSC Code" value="<?php echo $singleuserdetail[0]->cmp_accifsc; ?>" />
								<span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span>
							</div>
							<div class="form-group col-sm-6">
								<label>Bank Name</label>
								<input type="text" name="cmp_bankname" id="cmp_bankname" class="form-control" placeholder="Bank Name" value="<?php echo $singleuserdetail[0]->cmp_bankname; ?>">
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-6">
								<label>Bank Branch</label>
								<input type="text" name="cmp_bankbranch" id="cmp_bankbranch" class="form-control" placeholder="Bank Branch" value="<?php echo $singleuserdetail[0]->cmp_bankbranch; ?>">
							</div>
							<div class="form-group col-sm-6">
								<label>Address</label>
								<textarea class="form-control" id="cmp_bank_add" name="cmp_bank_add"><?php echo $singleuserdetail[0]->cmp_bank_add; ?></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-6">
								<label>City</label>
								<input type="text" name="cmp_bank_city" id="cmp_bank_city" class="form-control" placeholder="City" value="<?php echo $singleuserdetail[0]->cmp_bank_city; ?>" />
							</div>
							<div class="form-group col-sm-6">
								<label>State</label>
								<input type="text" name="cmp_bank_state" id="cmp_bank_state" class="form-control" placeholder="State" value="<?php echo $singleuserdetail[0]->cmp_bank_state; ?>" />
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12">
								<label>Account Type</label>
								<select name="bankacctype" class="form-control">
									<option <?php if ($singleuserdetail[0]->cmp_acctype == '') { ?> selected <?php } ?> value="">Select Account Type</option>
									<option <?php if ($singleuserdetail[0]->cmp_acctype == 'Current Account') { ?> selected <?php } ?> value="Current Account">Current Account</option>
									<option <?php if ($singleuserdetail[0]->cmp_acctype == 'Saving Account') { ?> selected <?php } ?> value="Saving Account">Saving Account</option>
								</select>
							</div>
						</div>
						<div class="row">
							<!-- <div class="form-group col-sm-6">
								<label>Current Picture</label>
								<img class="img-fluid img-thumbnail" src="<?php echo set_value('chequeimage', (strpos($singleuserdetail[0]->cmp_chequeimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $singleuserdetail[0]->cmp_chequeimg)); ?>" id="logo_preview">
							</div>
							<div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="chequeimage" class="custom-file-input" id="bankcustomFile">
                            		<span id="message" style="color:#8b0001"></span>
									<input type="hidden" name="uploadedimage" value="<?= set_value('chequeimage', !empty($singleuserdetail[0]->cmp_chequeimg) ? $singleuserdetail[0]->cmp_chequeimg : ''); ?>" id="logo_field">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->

							<?php
                                if(!empty($singleuserdetail[0]->cmp_chequeimg))
                                {
                                    $path = pathinfo($singleuserdetail[0]->cmp_chequeimg, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->cmp_chequeimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $singleuserdetail[0]->cmp_chequeimg); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->cmp_chequeimg, "amazonaws.com") !== false) ? ($singleuserdetail[0]->cmp_chequeimg) : (base_url() . 'assets/seller_company_Cheque/' . $singleuserdetail[0]->cmp_chequeimg); ?>" style="width: 40%;height: 80%;display: block;">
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
                                <label class="control-label">Upload Picture</label>
                                <div class="input-group">
                                    <input type="file" name="chequeimage" id="cargobankcustomFile">
                                    <span id="message" style="color:#8b0001"></span>
                                    <input type="hidden" name="uploadedimage" value="<?= set_value('chequeimage', !empty($singleuserdetail[0]->cmp_chequeimg) ? $singleuserdetail[0]->cmp_chequeimg : ''); ?>" id="logo_field">
                                </div> 
                            </div> 	

						</div>
					</div>
					<div class="modal-footer">
						<button type="Submit" class="btn btn-primary">Save changes</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal"> Close </button>
					</div>