                <div class="modal-body">
                    <div class="row">
                        <?php
						if (!empty($singleuserdetail[0]->sellerid)) {
						?>
							<input type="hidden" name="seller_id" value="<?= $singleuserdetail[0]->sellerid;?>">
						<?php
						}
						?>
                        <div class="form-group col-sm-12">
                            <label>Company Type</label>
                            <select class="form-control" name="companytype" id="companytype">
                                <option <?php if ($singleuserdetail[0]->companytype == '') { ?> selected <?php } ?> value="">Select Company Type</option>
                                <option <?php if ($singleuserdetail[0]->companytype == 'Sole Proprietorship') { ?> selected <?php } ?> value="Sole Proprietorship">Sole Proprietorship</option>
                                <option <?php if ($singleuserdetail[0]->companytype == 'Partnership') { ?> selected <?php } ?> value="Partnership">Partnership</option>
                                <option <?php if ($singleuserdetail[0]->companytype == 'Limited Liability Partnership') { ?> selected <?php } ?> value="Limited Liability Partnership">Limited Liability Partnership</option>
                                <option <?php if ($singleuserdetail[0]->companytype == 'Public Limited Company') { ?> selected <?php } ?> value="Public Limited Company">Public Limited Company</option>
                                <option <?php if ($singleuserdetail[0]->companytype == 'Private Limited Company') { ?> selected <?php } ?> value="Private Limited Company">Private Limited Company</option>
                                
                            </select>
                        </div>
                    </div>                    
                    <div id="soleproprietorship" style="display:<?php if (!empty($singleuserdetail[0]->companytype && $singleuserdetail[0]->companytype =='Sole Proprietorship')) { echo "block";}else { echo "none";}?>">
                        <div class="row">                            
                            <div class="form-group col-sm-12">
                                <label>Document Type</label>
                                <select name="document_type" class="form-control">
                                    <option <?php if ($singleuserdetail[0]->document_type == '') { ?> selected <?php } ?> value="">Select Document Type</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Aadhar Card') { ?> selected <?php } ?> value="Aadhar Card">Aadhar Card</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Bank Account Statment') { ?> selected <?php } ?> value="Bank Account Statment">Bank Account Statment</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Driving License') { ?> selected <?php } ?> value="Driving License">Driving License</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Valid Passport') { ?> selected <?php } ?> value="Valid Passport">Valid Passport</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Voter Id Card') { ?> selected <?php } ?> value="Voter Id Card">Voter Id Card</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Pan Card') { ?> selected <?php } ?> value="Pan Card">Pan Card</option>
                                </select>
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Document Number</label>
                                <input type="text" name="kycdoc_id" class="form-control" placeholder="Document Number" value="<?php echo $singleuserdetail[0]->kycdoc_id; ?>">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Name on Document</label>
                                <input type="text" name="kycdoc_name" class="form-control" placeholder="Name on Document" value="<?php echo $singleuserdetail[0]->kycdoc_name; ?>">
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" src="<?php echo set_value('soleimage', (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage)); ?>" id="soledoc_preview">
                            </div> -->
                            <?php
                                if(!empty($singleuserdetail[0]->documentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->documentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="soleimage" id="cargosoledocFile">
                                    <span id="solemessage" style="color:#8b0001"></span>
                                    <input type="hidden" name="uploadedsoleimage" value="<?= set_value('soleimage', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="soledoc_field">
                                </div>
								<!-- <label>Upload Picture</label>
								<div class="input-group">
									<input type="file" name="soleimage" class="custom-file-input" id="cargosoledocFile">
                                    <span id="solemessage" style="color:#8b0001"></span>
                            		<input type="hidden" name="uploadedsoleimage" value="<?= set_value('soleimage', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="soledoc_field">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div> -->
							</div>
                        </div>
                    </div>                                        
                    <div id="partnership1" style="display:<?php if (!empty($singleuserdetail[0]->companytype  && $singleuserdetail[0]->companytype == 'Partnership')) { echo "block";}else { echo "none";}?>";">
                        <div class="row">
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">Partner Name</label>
                            <input type="text" autocomplete="nope" name="partner_name" placeholder="Partner Name" class="form-control" value="<?php echo $singleuserdetail[0]->partner_name;?>"/>
                            </div>
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">S/O or D/O(Partner's)</label>
                            <input type="text" autocomplete="nope" name="partner_relation" Placeholder="S/O or D/O(Partner's)" class="form-control" value="<?php echo $singleuserdetail[0]->partner_relation;?>"/>
                            </div>
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">Age</label>
                            <input type="text" autocomplete="nope" name="partner_age" Placeholder="Age" class="form-control" value="<?php echo $singleuserdetail[0]->partner_age;?>"/>
                            </div>
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">Partner Address</label>
                            <textarea class="form-control" name="partner_address"><?php echo $singleuserdetail[0]->partner_address;?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-6 required">
                                <label>Pan Card Name</label>
                                <input type="text" name="cmppanname" class="form-control" placeholder="Pan Card Name" value="<?php echo $singleuserdetail[0]->cmppanname; ?>"/>
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Pan Card Number</label>
                                <input type="text" name="cmppanno" class="form-control" placeholder="Pan Card Number" value="<?php echo $singleuserdetail[0]->cmppanno; ?>" />
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" src="<?php echo set_value('documentinfo1', (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->pancarddocumentimage)); ?>" id="doc_preview1">
                            </div>
                            <div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="documentinfo1" class="custom-file-input" id="cargopartenrdocFile1">
                                    <span id="documentmessage" style="color:#8b0001"></span>                            		
                            		<input type="hidden" name="documentfile1" value="<?= set_value('documentinfo1', !empty($singleuserdetail[0]->pancarddocumentimage) ? $singleuserdetail[0]->pancarddocumentimage : ''); ?>" id="doc_field1">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->

                            <?php
                                if(!empty($singleuserdetail[0]->pancarddocumentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->pancarddocumentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="documentinfo1" id="cargopartenrdocFile1">
                                    <span id="documentmessage" style="color:#8b0001"></span>
                                    <input type="hidden" name="documentfile1" value="<?= set_value('documentinfo1', !empty($singleuserdetail[0]->pancarddocumentimage) ? $singleuserdetail[0]->pancarddocumentimage : ''); ?>" id="doc_field1">
                                </div> 
                            </div>
                        </div>
                        <hr style="margin-top: 50px;border-top: 2px solid #8b0001;">
                        </hr>
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <label class="control-label">Document Type</label>
                                <select class="form-control" name="company_document_type">
                                    <option <?php if ($singleuserdetail[0]->document_type == '') { ?> selected <?php } ?> value="">Select Document Type</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Bank Account Statment') { ?> selected <?php } ?> value="Bank Account Statment">Bank Account Statment</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Electricity Bill') { ?> selected <?php } ?> value="Electricity Bill">Electricity Bill</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Lease / Rent Agreement') { ?> selected <?php } ?> value="Lease / Rent Agreement">Lease / Rent Agreement</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Telephone Bill') { ?> selected <?php } ?> value="Telephone Bill">Telephone Bill</option>
                                </select>
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Document ID</label>
                                <input type="text" name="company_kycdoc_id" class="form-control" placeholder="Document Number" value="<?php echo $singleuserdetail[0]->kycdoc_id; ?>">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Document Name</label>
                                <input type="text" name="company_kycdoc_name" class="form-control" placeholder="Document Name" value="<?php echo $singleuserdetail[0]->kycdoc_name; ?>">
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" style="height: 200px;display: block;width: 80%;" src="<?php echo set_value('documentinfo2', (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage)); ?>" id="doc_preview2">
                            </div>
                            <div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="documentinfo2" class="custom-file-input" id="cargopartenrdocFile2">
                                    <span id="documentmessage2" style="color:#8b0001"></span>
                            		<input type="hidden" name="documentfile2" value="<?= set_value('documentinfo2', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="doc_field2">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->

                            <?php
                                if(!empty($singleuserdetail[0]->documentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->documentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="documentinfo2" id="cargopartenrdocFile2">
                                    <span id="documentmessage2" style="color:#8b0001"></span>
                                    <input type="hidden" name="documentfile2" value="<?= set_value('documentinfo2', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="doc_field2">
                                </div> 
                            </div>  
                        </div>                          
                    </div>
                    <div id="liability_partnership" style="display:<?php if (!empty($singleuserdetail[0]->companytype && $singleuserdetail[0]->companytype =='Limited Liability Partnership')) { echo "block";}else { echo "none";}?>";">
                        <div class="row">
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">Authorised Signatory Name</label>
                            <input type="text" autocomplete="nope" placeholder="Authorised Signatory Name" name="llp_signatory_name" class="form-control" value="<?php echo $singleuserdetail[0]->llp_signatory_name; ?>" />
                            </div>
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">LLP-IN</label>
                            <input type="text" autocomplete="nope" name="llp_in" placeholder="LLP-IN" class="form-control" value="<?php echo $singleuserdetail[0]->llp_insignatory_name; ?>" />
                            </div> 
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-6 required">
                                <label>Pan Card Name</label>
                                <input type="text" name="cmppanname" class="form-control" placeholder="Pan Card Name" value="<?php echo $singleuserdetail[0]->cmppanname; ?>"/>
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Pan Card Number</label>
                                <input type="text" name="cmppanno" class="form-control" placeholder="Pan Card Number" value="<?php echo $singleuserdetail[0]->cmppanno; ?>" />
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" src="<?php echo set_value('documentinfo12', (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->pancarddocumentimage)); ?>" id="doc_preview12">
                            </div>
                            <div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="documentinfo12" class="custom-file-input" id="cargopartenrdocFile12">
                                    <span id="documentmessage1" style="color:#8b0001"></span>                            		
                            		<input type="hidden" name="documentfile1" value="<?= set_value('documentinfo12', !empty($singleuserdetail[0]->pancarddocumentimage) ? $singleuserdetail[0]->pancarddocumentimage : ''); ?>" id="doc_field12">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->
                           
                            <?php
                                if(!empty($singleuserdetail[0]->pancarddocumentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->pancarddocumentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="documentinfo12" id="cargopartenrdocFile12">
                                    <span id="documentmessage1" style="color:#8b0001"></span>
                                    <input type="hidden" name="documentfile12" value="<?= set_value('documentinfo12', !empty($singleuserdetail[0]->pancarddocumentimage) ? $singleuserdetail[0]->pancarddocumentimage : ''); ?>" id="doc_field12">
                                </div> 
                            </div>
                        </div>
                        <hr style="margin-top: 50px;border-top: 2px solid #8b0001;">
                        </hr>
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <label class="control-label">Document Type</label>
                                <select class="form-control" name="company_document_type">
                                    <option <?php if ($singleuserdetail[0]->document_type == '') { ?> selected <?php } ?> value="">Select Document Type</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Bank Account Statment') { ?> selected <?php } ?> value="Bank Account Statment">Bank Account Statment</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Electricity Bill') { ?> selected <?php } ?> value="Electricity Bill">Electricity Bill</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Lease / Rent Agreement') { ?> selected <?php } ?> value="Lease / Rent Agreement">Lease / Rent Agreement</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Telephone Bill') { ?> selected <?php } ?> value="Telephone Bill">Telephone Bill</option>
                                </select>
                            </div>

                            <div class="form-group col-sm-6">
                                <label>Document ID</label>
                                <input type="text" name="company_kycdoc_id" class="form-control" placeholder="Document Number" value="<?php echo $singleuserdetail[0]->kycdoc_id; ?>">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Document Name</label>
                                <input type="text" name="company_kycdoc_name" class="form-control" placeholder="Document Name" value="<?php echo $singleuserdetail[0]->kycdoc_name; ?>">
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" style="height: 200px;display: block;width: 80%;" src="<?php echo set_value('documentinfo2', (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage)); ?>" id="doc_preview21">
                            </div>
                            <div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="documentinfo21" class="custom-file-input" id="cargopartenrdocFile21">
                                    <span id="documentmessage21" style="color:#8b0001"></span>
                            		<input type="hidden" name="documentfile2" value="<?= set_value('documentinfo2', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="doc_field21">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->
                            <?php
                                if(!empty($singleuserdetail[0]->documentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->documentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="documentinfo21" id="cargopartenrdocFile21">
                                    <span id="documentmessage21" style="color:#8b0001"></span>
                                    <input type="hidden" name="documentfilell" value="<?= set_value('documentinfo21', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="doc_field21">
                                </div> 
                            </div> 
                        </div>
                    </div>
                    <div id="partnership" style="display:<?php if (!empty($singleuserdetail[0]->companytype && $singleuserdetail[0]->companytype =='Private Limited Company' || $singleuserdetail[0]->companytype =='Public Limited Company')) { echo "block";}else { echo "none";}?>";">
                        <div class="row">
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">Authorised Signatory Name</label>
                            <input type="text" autocomplete="nope" placeholder="Authorised Signatory Name" name="signatory_name" class="form-control" value="<?php echo $singleuserdetail[0]->signatory_name; ?>" />
                            </div>
                            <div class="form-group col-sm-6 required">
                            <label class="control-label">CIN</label>
                            <input type="text" autocomplete="nope" name="cin" placeholder="CIN" class="form-control" value="<?php echo $singleuserdetail[0]->cin; ?>" />
                            </div> 
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-6 required">
                                <label>Pan Card Name</label>
                                <input type="text" name="cmppanname" class="form-control" placeholder="Pan Card Name" value="<?php echo $singleuserdetail[0]->cmppanname; ?>"/>
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Pan Card Number</label>
                                <input type="text" name="cmppanno" class="form-control" placeholder="Pan Card Number" value="<?php echo $singleuserdetail[0]->cmppanno; ?>" />
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" src="<?php echo set_value('documentinfopp1', (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->pancarddocumentimage)); ?>" id="doc_previewpp1">
                            </div>
                            <div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="documentinfopp1" class="custom-file-input" id="cargopartenrdocFilepp1">
                                    <span id="documentmessagepp" style="color:#8b0001"></span>                            		
                            		<input type="hidden" name="documentfile1" value="<?= set_value('documentinfopp1', !empty($singleuserdetail[0]->pancarddocumentimage) ? $singleuserdetail[0]->pancarddocumentimage : ''); ?>" id="doc_fieldpp1">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->
                            <?php
                                if(!empty($singleuserdetail[0]->pancarddocumentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->pancarddocumentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->pancarddocumentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->pancarddocumentimage) : (base_url() . 'assets/kyc_document_panimage/' . $singleuserdetail[0]->pancarddocumentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="documentinfopp1" id="cargopartenrdocFilepp1">
                                    <span id="documentmessagepp" style="color:#8b0001"></span>
                                    <input type="hidden" name="documentfilepp" value="<?= set_value('documentinfopp1', !empty($singleuserdetail[0]->pancarddocumentimage) ? $singleuserdetail[0]->pancarddocumentimage : ''); ?>" id="doc_fieldpp1">
                                </div> 
                            </div> 
                        </div>
                        <hr style="margin-top: 50px;border-top: 2px solid #8b0001;">
                        </hr>
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <label class="control-label">Document Type</label>
                                <select class="form-control" name="company_document_type">
                                    <option <?php if ($singleuserdetail[0]->document_type == '') { ?> selected <?php } ?> value="">Select Document Type</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Bank Account Statment') { ?> selected <?php } ?> value="Bank Account Statment">Bank Account Statment</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Electricity Bill') { ?> selected <?php } ?> value="Electricity Bill">Electricity Bill</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Lease / Rent Agreement') { ?> selected <?php } ?> value="Lease / Rent Agreement">Lease / Rent Agreement</option>
                                    <option <?php if ($singleuserdetail[0]->document_type == 'Telephone Bill') { ?> selected <?php } ?> value="Telephone Bill">Telephone Bill</option>
                                </select>
                            </div>

                            <div class="form-group col-sm-6">
                                <label>Document ID</label>
                                <input type="text" name="company_kycdoc_id" class="form-control" placeholder="Document Number" value="<?php echo $singleuserdetail[0]->kycdoc_id; ?>">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Document Name</label>
                                <input type="text" name="company_kycdoc_name" class="form-control" placeholder="Document Name" value="<?php echo $singleuserdetail[0]->kycdoc_name; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- <div class="form-group col-sm-6">
                                <label>Current Picture</label>
                                <img class="img-fluid img-thumbnail" style="height: 200px;display: block;width: 80%;" src="<?php echo set_value('documentinfopp2', (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage)); ?>" id="doc_previewpp2">
                            </div>
                            <div class="form-group col-sm-6">
								<label>Upload Picture</label>
								<div class="custom-file">
									<input type="file" name="documentinfopp2" class="custom-file-input" id="cargopartenrdocFilepp2">
                                    <span id="documentmessagepp2" style="color:#8b0001"></span>
                            		<input type="hidden" name="documentfile2" value="<?= set_value('documentinfopp2', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="doc_fieldpp2">
									<label class="custom-file-label" for="customFile">Choose file</label>
								</div>
							</div> -->
                            <?php
                                if(!empty($singleuserdetail[0]->documentimage))
                                {
                                    $path = pathinfo($singleuserdetail[0]->documentimage, PATHINFO_EXTENSION);
                                    if($path == 'pdf')
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Download PDF</label><br>
                                        <a href="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" class="btn btn-sm btn-info">Download Pdf</a>
                                    </div>
                                    <?php
                                    }
                                    else
                                    {
                                    ?>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">View Image</label>
                                        <img src="<?php echo (strpos($singleuserdetail[0]->documentimage, "amazonaws.com") !== false) ? ($singleuserdetail[0]->documentimage) : (base_url() . 'assets/kyc_document/' . $singleuserdetail[0]->documentimage); ?>" style="width: 40%;height: 80%;display: block;">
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
                                    <input type="file" name="documentinfopp2" id="cargopartenrdocFilepp2">
                                    <span id="documentmessagepp2" style="color:#8b0001"></span>
                                    <input type="hidden" name="documentfilepp" value="<?= set_value('documentinfopp2', !empty($singleuserdetail[0]->documentimage) ? $singleuserdetail[0]->documentimage : ''); ?>" id="doc_fieldpp2">
                                </div> 
                            </div>
                        </div>
                    </div>   
                </div>
                <div class="modal-footer">
                    <button type="Submit" class="btn btn-primary">Save changes</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"> Close </button>
                </div>