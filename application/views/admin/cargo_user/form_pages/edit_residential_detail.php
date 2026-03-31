					
					<div class="modal-body">
						<!-- <h4 class="nimbuspost_cmp">Residential Details</h4>
						<hr style="border-top: 1px solid #004080;"> -->
						<div class="row">
							<div class="form-group col-sm-12 required">
								<label class="control-label">Residential Address</label>
								<textarea name="editresaddress" class="form-control"><?php echo $singleuserdetail[0]->cmp_res_address; ?></textarea>
							</div>
						</div>
						<div class="row">
						<?php
						if (!empty($singleuserdetail[0]->sellerid)) {
						?>
							<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid;?>">
						<?php
						}
						?>
						<div class="form-group col-sm-4 required">
							<label class="control-label">Residential Pincode</label>
							<input type="text" id="respincode" class="form-control" autocomplete="nope" placeholder="Residential Pincode" name="cmp_res_pincode" value="<?php echo $singleuserdetail[0]->cmp_res_pincode; ?>" />
						    <span class="errormsg" id="errormsg" style="color: #8b0001;font-weight: bold;"></span>
						</div>
						<div class="form-group col-sm-4 required">
							<label class="control-label">Residential City</label>
							<input type="text" id="getrescity" class="form-control" autocomplete="nope" placeholder="Residential City" name="cmp_res_city"  value="<?php echo $singleuserdetail[0]->cmp_res_city; ?>" />
						</div>
						<div class="form-group col-sm-4 required">
							<label class="control-label">Residential State</label>
							<input type="text" id="getresstate" class="form-control" autocomplete="nope" placeholder="Residential State" name="cmp_res_state"  value="<?php echo $singleuserdetail[0]->cmp_res_state; ?>">
						</div>
						<div class="form-group col-sm-6 required">
							<label class="control-label">Residential Contact</label>
							<input type="test" class="form-control" name="cmp_res_contact" placeholder="Residential Contact" value="<?php echo $singleuserdetail[0]->cmp_res_contact; ?>">
						</div>
						<div class="form-group col-sm-6 required">
							<label class="control-label">Residential Alt Contact</label>
							<input type="text" class="form-control" placeholder="Residential Alt Contact" name="cmp_res_alt_contact" value="<?php echo $singleuserdetail[0]->cmp_res_alt_contact; ?>">
						</div>
						</div>
						
					<div class="modal-footer">
						<button type="submit" class="btn btn-primary">Save changes</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					</div>

                    
				