<style>
.col_color{
            background-color: #00c0ff3b;
        }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Bank Details</h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#exampleModalCenter"><i class="mdi mdi-plus-circle"></i> Add Bank</button>
                        <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Bank List</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/bank_details/all') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Identifier</label>
                                            <select name="filter[identifier]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $identifier = '';
                                                if (!empty($filter['identifier']))
                                                    $pay_method = $filter['identifier'];
                                                ?>
                                                <option <?php if ($identifier == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($identifier == 'I') { ?> selected <?php } ?> value="i">I</option>
                                                <option <?php if ($identifier == 'N') { ?> selected <?php } ?> value="N">N</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Account Type</label>
                                            <select name="filter[acc_typr]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $acc_typr = '';
                                                if (!empty($filter['acc_typr']))
                                                    $pay_method = $filter['acc_typr'];
                                                ?>
                                                <option <?php if ($acc_typr == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($acc_typr == '10') { ?> selected <?php } ?> value="10">10</option>
                                                <option <?php if ($acc_typr == '11') { ?> selected <?php } ?> value="11">11</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">IFSC Code:</label>
                                            <input type="text" autocomplete="off" name="filter[ifsc_code]" value="<?= !empty($filter['ifsc_code']) ? $filter['ifsc_code'] : '' ?>" class="form-control" placeholder="Enter IFSC Code">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Branch Name:</label>
                                            <input type="text" autocomplete="off" name="filter[branch_name]" value="<?= !empty($filter['branch_name']) ? $filter['branch_name'] : '' ?>" class="form-control" placeholder="Enter Branch Name">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">City:</label>
                                            <input type="text" autocomplete="off" name="filter[branch_city]" value="<?= !empty($filter['branch_city']) ? $filter['branch_city'] : '' ?>" class="form-control" placeholder="Enter City Name">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">State:</label>
                                            <input type="text" autocomplete="off" name="filter[branch_state]" value="<?= !empty($filter['branch_state']) ? $filter['branch_state'] : '' ?>" class="form-control" placeholder="Enter State Name">
                                        </div>
                                        <div class="form-group col-sm-4" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/bank_details/all'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
						<div class="col-sm-12">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
								</div>
								<?php //if (in_array('users_verify', $user_details->permissions)) { ?>
									<div class="input-group-append">
										<button type="button" class="btn btn-outline-dark add_change_status"><i class="mdi mdi-message"></i> Change Status</button>
									</div>
								<?php // } ?>							
								
							</div>
						</div>
					</div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                 <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                <!--<th>ID</th> -->
                                <th>Identifier</th>
                                <th>Acc Type</th>
                                <th style="width: 16%;">Bank Name</th>
                                <th style="width: 16%;">IFSC / Branch</th>
                                <th style="width: 16%;">Address</th>
                                <th style="width: 16%;">City / State</th>
                                <th>Edit</th>
                                <!-- <th>Action</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($bankdetails)) {
                                foreach ($bankdetails as $bd) {
                            ?>
                            
                                    <tr class="<?php echo ($bd->bank_status == 1)?'col_color':'';?>">
                                    <td>
                                        <?php if ($bd->bank_status == '1') { ?>
										<input type="checkbox" name="checkbox[]" id="checkbox[]" class="multiple_checkboxes" value="<?php echo $bd->bank_id; ?>">
                                        <?php } ?>
									</td>
                                        <!-- <td>
                                        <input value="<?= $bd->bank_id; ?>" type="checkbox" class="order_id_checkbox" name="order_ids">
                                        </td>
                                        <td>
                                            <?= $bd->bank_id; ?>
                                        </td> -->
                                        <td><?= $bd->payment_identifier; ?></td>
                                        <td>
                                        <?= $bd->acc_type; ?>
                                        </td>
                                        <td>
                                        <?= $bd->bank_name; ?>
                                        </td>
                                        <td>
                                        <?= $bd->bank_ifsc; ?> / <?= $bd->bank_branch; ?>
                                        </td>
                                        <td>
                                        <?= $bd->bank_address; ?>
                                        </td>
                                        <td>
                                        <?= $bd->bank_city; ?> / <?= $bd->bank_state; ?>  
                                        </td>
                                        <td>
                                        <button type="button" class="btn btn-outline-primary shipnowbtn btn-sm" data-toggle="modal" data-target="#exampleModalCenteredit" onclick="return editankid('<?= $bd->bank_id; ?>','<?= $bd->payment_identifier; ?>','<?= $bd->acc_type; ?>','<?= $bd->bank_name; ?>','<?= $bd->bank_ifsc; ?>','<?= $bd->bank_branch; ?>','<?= $bd->bank_address; ?>','<?= $bd->bank_city; ?>','<?= $bd->bank_district; ?>','<?= $bd->bank_state; ?>')">Edit</button>
                                        <button type="button" class="btn btn-outline-danger btn-sm " onclick="delete_bank_details('<?= $bd->bank_id; ?>')">Delete</button>
                                        </td> 
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">No Records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-2">
                        <?php
                        $per_page_options = array(
                            '10' => '10',
                            '20' => '20',
                            '50' => '50',
                            '100' => '100',
                            '200' => '200',
                            '500' => '500',
                            '1000' => '1000',
                            '2000' => '2000',
                            '3000' => '3000',
                            '4000' => '4000',
                            '5000' => '5000',
                        );
                        $js = "class='form-control' onchange='per_page_records(this.value)'";
                        echo form_dropdown('per_page', $per_page_options, $limit, $js);
                        ?>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <ul class="pagination" style="float: right;margin-right: 40px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade import_orders_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" action="<?= base_url('admin/bank_details/uploadbank');?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Upload Bank List</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 p-b-10">
                            Download Sample Bank upload File : <a class="text-info" href="<?= $this->config->item("s3_base_url");  ?>assets/uploadbank.csv">Download</a>
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importFile" required>
                                        <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                    <!-- <div class="row border-top m-t-20">
                        <div class="col-sm-12 p-t-10 text-center">
                            <b>Bulk Order Update</b>
                        </div>
                        <div class="col-sm-12 p-t-10">
                            For bulk orders update export orders and import the file after updates.<br />
                        </div>
                    </div> -->
                </div>
            </form>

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
                    <?php include VIEWPATH . 'admin/bank_details/form_pages/add_bank_form.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <!--add bank popup stop-->
    <!--edit bank popup start-->

    <div class="modal fade" id="exampleModalCenteredit" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Edit Bank Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" class="all_bank_details_for_edit">
                    <?php include VIEWPATH . 'admin/bank_details/form_pages/edit_bank_form.php'; ?>
                </form>
            </div>
        </div>
    </div>

    <!--Change Status Popup start here-->
	<div class="modal fade " id="change-status-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="slideRightModalLabel">Set Status</h5>
				</div>
				<div class="modal-body">
					<form method="post" id="change_stauts">
						<div class="row">
							<div class="col-lg-12">
								<input type="hidden" id="bankIds" value="" name="bank_ids">
								<div class="form-group">
									<select name="status" required class="form-control" id="bank_status_id">
										<option value="">Choose Action</option>
										<option rel="0" value="updatestatus">Aproved</option>
										<option rel="1" value="updatestatus">Not Aproved</option>										
									</select>
								</div>
								<div class="modal-footer">
									<button type="submit" class="btn btn-primary" id="change_stauts_submit">Submit</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">
										Close
									</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
    <!--add bank popup0 stop-->

    <a id="back2Top" title="Back to top" href="#">&#10148;</a>
</div>
<script type="text/javascript">
function editankid(bankid,paymentidentifier,acctype,bankname,bankifsc,bankbranch,bankaddress,bankcity,bankdistrict,bankstate)
{
   
   
    $('#getibankid').val(bankid);
    $('#getpaymentidentifierbyids').val(paymentidentifier);
    
   
    $('#getacctypebyids').val(acctype);
    $('#getbankname').val(bankname);
    $('#getbankifsc').val(bankifsc);
    $('#getbankbranch').val(bankbranch);
    $('#getbankaddress').val(bankaddress);
    $('#getbankcity').val(bankcity);
    $('#getbankdistrict').val(bankdistrict);
    $('#getbankstate').val(bankstate);
    
    
}
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/bank_details/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $(window).scroll(function() {
        var height = $(window).scrollTop();
        if (height > 100) {
            $('#back2Top').fadeIn();
        } else {
            $('#back2Top').fadeOut();
        }
    });
    $(document).ready(function() {
        $("#back2Top").click(function(event) {
            event.preventDefault();
            $("html, body").animate({
                scrollTop: 0
            }, "slow");
            return false;
        });
    });

    $('.add_change_status').on('click', function(e) {
			var bank_ids = [];
			$.each($("input[class='multiple_checkboxes']:checked"), function() {
				bank_ids.push($(this).val());
			});
			if (bank_ids.length < 1) {
				alert('Please select records');
				return;
			}

			$("#bankIds").val(bank_ids);
			$('#change-status-modal').modal('show');
	});


    $('.multiple_checkboxes').change(function () {
        var selected_chkbx = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            selected_chkbx.push($(this).val());
        });

        if (selected_chkbx.length > 0) {
            $('.multiple_select_count').html(selected_chkbx.length);
            $('.action_row_selected').show();
            $('.action_row_default').hide();
        } else {
            $('.action_row_selected').hide();
            $('.action_row_default').show();
        }
    });

    $("#change_stauts_submit").on('click', function(e) {
			var bank_status_id = $('select#bank_status_id option:selected').val();
            
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
			if (verifyConfirm == true) {
				var checkValues = $('#bankIds').val();
				var status = $("select#bank_status_id option:selected").attr("rel");
				$.ajax({
						url: '<?php echo base_url() ?>admin/bank_details/' + bank_status_id,
						type: 'post',
						data: 'ids=' + checkValues + '&stauts=' + status
					})
					.done(function(data) {
						alert('Succsfully update');
						location.reload();
					});
			}
		});
</script>