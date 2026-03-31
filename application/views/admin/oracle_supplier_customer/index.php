<style>
/*th {
		text-align: center;
	}

	td {
		text-align: center;
	}*/
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-4">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Oracle Supplier & Customer
                        </h6>
                    </div>

                    <div class="col-sm-8 text-right">
                        <?php if (in_array('users_export', $user_details->permissions)) { ?>
                        <a href="<?= base_url('admin/oracle_supplier_customer/exportOracleCSV'); ?>
							<?php if (!empty($filter)) {
								echo "?" . http_build_query($_GET);
							} ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php } ?>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm"
                            <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i
                                class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm"
                            <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i
                                class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="get" action="<?= base_url('admin/oracle_supplier_customer/all') ?>">
                        <?php $status = !empty($filter['status']) ? $filter['status'] : '';?>
                        <div class="row" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;"
                            <?php } ?>>
                            <div class="col-sm-12">
                                <div class="form-row">
                                    <div class="col-sm-3">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <label for="email">From Date:</label>
                                                <input type="text" autocomplete="off"
                                                    data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>"
                                                    data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"
                                                    class="form-control date-range-picker col-sm-12">
                                                <input type="hidden" autocomplete="off" id="date-min"
                                                    name="filter[start_date]"
                                                    value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>"
                                                    placeholder="from">
                                                <input type="hidden" autocomplete="off" id="date-max"
                                                    name="filter[end_date]"
                                                    value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"
                                                    placeholder="to">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-sm-3" style="margin-top:2px;">
                                        <label class="font-secondary">Seller Id </label>
                                        <input type="text" autocomplete="off" name="filter[seller_ID]"
                                            value="<?= !empty($filter['seller_ID']) ? $filter['seller_ID'] : '' ?>"
                                            class="form-control" placeholder="Enter Seller ID With Comma">
                                    </div>
                                  
                                    <div class="form-group col-sm-3" style="margin-top:2px;">
										<label class="font-secondary">Multiple Franchise Name </label>

										<select class="selleer_post_name form-control" multiple style="width: 100% !important;" name="filter[id][]">
											<?php
											if(!empty($users)){
											foreach ($users as $values) {
											?>
												<option value="<?php echo $values->id; ?>" <?php if (!empty($filter['id']) && in_array($values->id, $filter['id'])) { ?> selected <?php } ?>><?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
											<?php
											}}
											?>
										</select>
									</div>



                                    <div class="form-group col-sm-3" style="margin-top:32px;">
                                        <!-- <input type="hidden" autocomplete="off" name="filter[status]" value="<?=$status;?>"> -->
                                        <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                        <a href="<?= base_url('admin/oracle_supplier_customer/all'); ?>"
                                            class="btn btn-sm btn-default">Clear</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                    <?php
					$applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
					$status_filters = $applied_filters;
					$status_filters['filter']['status'] = '';
					$status = !empty($_GET['filter']['status']) ? $_GET['filter']['status'] : ''
					?>


                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <!-- <th>
										<input data-switch="true" id="select_all_checkboxes" type="checkbox">
									</th> -->
                                    <th>Seller Details</th>
                                    <th style="width:10%;">Monthly Shipment</th>
                                    <th style="width:10%;">Sigup Date</th>
                                    <th style="width:10%;">Verified Date</th>
                                    <th style="width:10%;">KYC Date</th>
                                    <th style="width:9%;">Plan</th>
                                    <th>Manager</th>
                                    <th>Lead Source</th>
                                    <th>Status</th>
                                    <th>New IFSC</th>
                                    <th>Tags</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
								$user_info = $this->session->userdata('user_info');
								$user_id = $user_info->user_id;
								foreach ($userlist as $key=> $user) {
									$userStatus='';
								 if ($user->verified == '1') {
										$userStatus = 'Active';
									}
									if ($user->verified == '2') {
										$userStatus = 'InActive';
									}
									if ($user->verified == '0') {
										$userStatus = 'Process';
									}
									if($user->parent_id !=0){
										$userStatus = 'Seller Employee'.'<br>'.$user->parent_id;
										
									}
									if($user->verified ==3){
										$userStatus = 'Verify with KYC';
									}
									if($user->e_verified == 1 && $user->verified == 3)
									{
										$userStatus = 'Verified With E-KYC';
									}
									if($user->is_admin ==1){
										$userStatus = 'Xpressbees Employees';
									}
									
								?>
                                <tr id="<?php echo $user->id; ?>">
                                    <!-- <td>
											<?php //if ($user->verified == '1') { 
											?>
											<input type="checkbox" name="checkbox[]" id="checkbox[]" class="multiple_checkboxes" value="<?php echo $user->id; ?>"><?php //} 
																																									?>
										</td> -->
                                    <td>

                                        
                                        <?php echo $user->fname . ' ' . $user->lname; ?><br>
                                        <a target="_blank;"
                                            href="<?php echo base_url('admin/users/viewuser/'); ?><?php echo $user->id; ?>"
                                            style="color: #004080;font-weight:bold;">
                                            <?php echo $user->company_name; ?>
                                        </a><br>
                                        <?php echo $user->email; ?><br>
                                        <?php echo $user->phone; ?>
                                    </td>
                                    <td><?php echo $user->shipping_volume; ?></td>
                                    <td><?php echo date("j-M-Y", strtotime($user->created)); ?></td>
                                    <td>
                                        <?php if ($user->verified_date == "0") { ?>
                                        <?php } else { ?> <?php echo date("j-M-Y", $user->verified_date); ?>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($user->verify_kyc_date == "0") { ?>
                                        <?php } else { ?> <?php echo date("j-M-Y", $user->verify_kyc_date); ?>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php echo ucwords($user->pricing_plan); ?><br>
                                        <b>Balance:</b><?= $user->wallet_balance; ?><br>
                                        <b>Limit:</b><?= $user->wallet_limit; ?>
                                    </td>
                                    <td>
                                        <b>Acc Manager: </b>
                                        <?= ucwords($user->manager_fname . ' ' . $user->manager_lname); ?><br>
                                        <b>Sale Person: </b>
                                        <?= ucwords($user->sale_fname . ' ' . $user->sale_lname); ?>
                                    </td>
                                    <td><?= ucwords($user->lead_source); ?></td>
                                    <td><?= ucwords($userStatus); ?></td>
                                    <td><?php 
										 if(!empty($bankdetails[$key])){
										echo $bankdetails[$key][0]->bank_ifsc;
										  } ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($user->applied_tags)) { ?>
                                        <span data-toggle="tooltip" data-html="true"
                                            title="<?= str_replace(',', ', ', ucwords($user->applied_tags)); ?>">
                                            <i class="mdi mdi-tag-multiple"></i>
                                        </span>
                                        <?php } ?>
                                    </td>


                                    <td>

                                        <?php 
                                            //  if(empty($oracle_data[$key])){
                                                $supplierData = null;
                                                $customerData = null;
                                        
                                                // Loop and match by type
												if(!empty($oracle_data[$key])){
													foreach ($oracle_data[$key] as $entry) {
														if ($entry->type === 'supplier') {
															$supplierData = $entry;
														} elseif ($entry->type === 'customer') {
															$customerData = $entry;
														}
													}
												}
                                               
                                              
                                            ?>
                                        <div style="display: flex; flex-direction: column; gap: 10px;">


                                            <?php if (!empty($supplierData)) { ?>
                                            <span data-toggle="tooltip" data-html="true"
                                                title="<?= htmlspecialchars($supplierData->message.'<br />Registry Id:- '.$supplierData->registryId); ?>">
                                                <?php } ?>

                                                <a href="javascript:void(0);" id="<?= $user->id; ?>"
                                                        class="supplierBtn btn btn-primary btn-sm <?= ($supplierData && $supplierData->code == 200) ? 'disabled' : '' ?>">
                                                        Supplier
                                                    </a>
                                                    
                                                <!-- <a href="javascript:void(0);" id="<?= $user->id; ?>"
                                                    class="supplierBtn btn btn-primary btn-sm <?= ($supplierData) ? 'disabled' : '' ?>">
                                                    Supplier
                                                </a> -->

                                                <?php if (!empty($supplierData)) { ?>
                                            </span>
                                            <?php } ?>




                                            <?php if (!empty($customerData)) { ?>
                                            <span data-toggle="tooltip" data-html="true"
                                                title="<?= htmlspecialchars($customerData->message); ?>" >
                                                <?php } ?>

                                                <!-- <a href="javascript:void(0);" id="<?= $user->id; ?>"
                                                    class="customerBtn btn btn-success btn-sm <?= ($customerData) ? 'disabled' : '' ?>" <?= (!$supplierData) ? 'disabled style="display:none"' : '' ?>
>
                                                    Customer
                                                </a> -->

                                                <a href="javascript:void(0);" id="<?= $user->id; ?>"
                                                        class="customerBtn btn btn-success btn-sm <?= ($customerData && $customerData->code == 200) ? 'disabled' : '' ?>" <?= (!$supplierData) ? 'disabled style="display:none"' : '' ?>
                                            >
                                                        Customer
                                                    </a>

                                                <?php if (!empty($customerData)) { ?>
                                            </span>
                                            <?php } ?>




                                        </div>


                                    </td>

                                </tr>
                                <?php
								} 
								?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <?php
							$per_page_options = array(
								'10' => '10',
								'20' => '20',
								'50' => '50',
								'100' => '100',
								'200' => '200',
								'500' => '500',
							);

							$js = "class='form-control' onchange='per_page_records(this.value)'";
							echo form_dropdown('per_page', $per_page_options, $limit, $js);
							?>
                        </div>

                        <div class="col-sm-12 col-md-4">
                            <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">
                                Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?>
                                entries</div>
                        </div>
                        <div class="col-sm-12 col-md-7">
                            <ul class="pagination" style="float: right;">
                                <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    a.disabled {
        pointer-events: none;
        opacity: 0.6;
    }
    </style>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
         <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/oracle_supplier_customer/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }
    //Interest script//
    $('#typebox').hide();
    $("input[id$='otherradio']").click(function() {
        $('#typebox').show();
    });
    $("input[id$='withradio']").click(function() {
        $('#typebox').hide();
    });
    $("input[id$='withradio2']").click(function() {
        $('#typebox').hide();
    });

    $('#typeoffice').hide();
    $("input[id$='otherradiooffice']").click(function() {
        $('#typeoffice').show();
    });
    $("input[id$='withradiooffice']").click(function() {
        $('#typeoffice').hide();
    });
    $("input[id$='withradiooffice2']").click(function() {
        $('#typeoffice').hide();
    });
    $("input[id$='withradiooffice3']").click(function() {
        $('#typeoffice').hide();
    });

    $('#typeinfra').hide();
    $("input[id$='otherradioinfra']").click(function() {
        $('#typeinfra').show();
    });
    $("input[id$='withradioinfra']").click(function() {
        $('#typeinfra').hide();
    });
    $("input[id$='withradioinfra2']").click(function() {
        $('#typeinfra').hide();
    });

    $(".supplierBtn").click(function() {
        var seller_id = this.id;
        $('.supplierBtn').prop('disabled', true);

        $.ajax({
            url: '/admin/oracle_supplier_customer/createSupplier',
            type: "POST",
            data: {
                seller_id: seller_id
            },
            success: function(response) {
                console.log(response);
                // Parse JSON if needed
                if (typeof response === "string") {
                    response = JSON.parse(response);
                }

                if (response.status == 1 && response.code == 200) { // check numeric status
                    swal({
                        title: "Success!",
                        html: true,
                        content: {
                            element: "div",
                            attributes: {
                                innerHTML: `
                            <div style="text-align: center;">
                                ${response.data.SupplierContactId}<br><br>
                                <strong>Request ID:</strong> ${response.request_id}
                            </div>
                        `
                            },
                        },
                        // text: response.message + "\n\nRequest ID: " + response.request_id,
                        icon: "success",
                        buttons: true
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    swal({
                        title: "Error",
                        html: true,
                        content: {
                            element: "div",
                            attributes: {
                                innerHTML: `
                            <div style="text-align: center;">
                                ${response.message}<br><br>
                                <strong>Request ID:</strong> ${response.request_id}
                            </div>
                        `
                            },
                        },
                        icon: "error",
                        buttons: true
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr, status, error) {
                swal({
                    title: "AJAX Error",
                    text: "Unable to connect to server!",
                    icon: "error",
                    buttons: true
                });
            }
        });
    });

    $(".customerBtn").click(function() {
        var seller_id = this.id;
        $('.customerBtn').prop('disabled', true);

        $.ajax({
            url: '/admin/oracle_supplier_customer/createCustomer',
            type: "POST",
            data: {
                seller_id: seller_id
            },
            success: function(response) {
                // Parse JSON if needed
                if (typeof response === "string") {
                    response = JSON.parse(response);
                }

                if (response.status == 1 && response.code == 200) { // check numeric status
                    swal({
                        title: "Success!",
                        html: true,
                        content: {
                            element: "div",
                            attributes: {
                                innerHTML: `
                            <div style="text-align: center;">
                                ${response.data.AccountNumber}<br><br>
                                <strong>Request ID:</strong> ${response.request_id}
                            </div>
                        `
                            },
                        },
                        icon: "success",
                        buttons: true
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    swal({
                        title: "Error",
                        html: true,
                        content: {
                            element: "div",
                            attributes: {
                                innerHTML: `
                            <div style="text-align: center;">
                                ${response.message}<br><br>
                                <strong>Request ID:</strong> ${response.request_id}
                            </div>
                        `
                            },
                        },
                        icon: "error",
                        buttons: true
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr, status, error) {
                swal({
                    title: "AJAX Error",
                    text: "Unable to connect to server!",
                    icon: "error",
                    buttons: true
                });
            }
        });
    });
    </script>