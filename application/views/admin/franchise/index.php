<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Couriers List
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="admin/franchise/b2c_courier<?php echo (!empty($user_id)) ? '/'.$user_id : ''; ?>" class="btn btn-default btn-sm"> <i class="mdi mdi-plus"></i> New B2C Courier</a>
                        <a href="admin/franchise/b2b_courier<?php echo (!empty($user_id)) ? '/'.$user_id : ''; ?>" class="btn btn-default btn-sm"> <i class="mdi mdi-plus"></i> New B2B Courier</a>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" style=""><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" style="display: none;"><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>
            </div>

            <form method="get" action="<?= base_url('admin/franchise/index/') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                    <div class="col-sm-4">
										<div class="row">
											<div class="col-sm-12">
												<label for="email">From Date:</label>
												<input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
												<input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
												<input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
											</div>
										</div>
									</div>
                                      <?php // pr($seller_name);  die; ?>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Multiple Seller Name </label>

                                            <select name="filter[seller_id][]" multiple class="postName form-control" style="width: 100% !important;">    
                                      
                                                 <?php
                                                    if(!empty($seller_name)){
                                                        foreach ($seller_name as $values) {
                                                ?>
                                                <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id,$filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
									
                                                   <?php
                                                }
                                            }
                                           ?>
                                            </select>
                                        </div>

                                            
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Courier Type:</label>
                                            <select name="filter[courier_type]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $courier_type = '';
                                                if (!empty($filter['courier_type']))
                                                    $courier_type = $filter['courier_type'];
                                                ?>
                                                <option <?php if ($courier_type == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($courier_type == 'b2b') { ?> selected <?php } ?> value="b2b">B2B</option>
                                                <option <?php if ($courier_type == 'b2c') { ?> selected <?php } ?> value="b2c">B2C</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Courier Mode:</label>
                                            <select name="filter[courier_mode]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                               
                                                $courier_mode = '';
                                                if (!empty($filter['courier_mode']))
                                                    $courier_mode = $filter['courier_mode'];
                                                ?>
                                                <option <?php if ($courier_mode == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($courier_mode == 'air') { ?> selected <?php } ?> value="air">Air</option>
                                                <option <?php if ($courier_mode == 'surface') { ?> selected <?php } ?> value="surface">Surface</option>
                                            </select>
                                        </div>


                                         <div class="form-group col-sm-3" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/franchise/index/'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Seller Id</th>
                                <th>Courier Name</th>
                                <th>Account Type</th>
                                <th>Courier Type</th>
                                <th>Status</th>
                                <th>AWB Count (COD+PP) </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($couriers)) {
                                foreach ($couriers as $courier) {
                            ?>
                            <tr>
                                <td><?= $courier->user_id; ?></td>
                                <td><?= $courier->name; ?></td>
                                <td><?= strtoupper(str_replace('_', ' ', $courier->api_field_6)); ?></td>
                                <td><?= ucfirst($courier->api_field_7); ?></td>
                                <td><?= ($courier->status == '1') ? 'Enabled' : 'Disabled'; ?></td>
                                <td>
                                <?php if($courier->api_field_6=='b2c'){ echo $courier->cod; }else{  echo "";  } 

                                if($courier->api_field_6 == 'b2ch'){ echo $courier->b2ch; }else{  echo "";  } 

                                if($courier->api_field_6=='b2b'){ echo "AWB: ".$courier->total_cargo_awb."<br>"."MPS: ".$courier->total_cargo_mps; } ?>
                                </td>
                                <td>
                                    <?php if(strtolower($courier->api_field_6) == 'b2b') { ?>
                                    <a href="admin/franchise/b2b_courier/<?= $courier->user_id; ?>/<?= $courier->id; ?>" title="Edit" class="btn btn-primary btn-sm" target="_blank"><i class="mdi mdi-lead-pencil"></i></a>
                                    <?php } else { ?>
                                    <a href="admin/franchise/b2c_courier/<?= $courier->user_id; ?>/<?= $courier->id; ?>" title="Edit" class="btn btn-primary btn-sm" target="_blank"><i class="mdi mdi-lead-pencil"></i></a>
                                    <?php } ?>
                                    <?php /*if($courier->status == '1') { ?>
                                    <button class="btn btn-danger btn-sm confirm_sel_btn" title="Disable" value="<?= $courier->id; ?>"><i class="mdi mdi-delete"></i> </button>
                                    <?php } else { ?>
                                    <button class="btn btn-success btn-sm confirm_enable_btn" title="Enable" value="<?= $courier->id; ?>"><i class="mdi mdi-checkbox-marked-outline"></i> </button>
                                    <?php }*/ ?>
                                    <?php if (in_array('franchise_awb_import', $user_details->permissions)) { ?>
                                    <!-- <a href="admin/franchise/import_awb/<?//= $courier->user_id; ?>/<?//= $courier->id; ?>" title="Import AWB" class="btn btn-warning btn-sm" target="_blank"><i class="mdi mdi-upload"></i></a>-->
                                   <?php  if(strtolower($courier->api_field_6) == 'b2b'){?>
                                      <a href="admin/franchise/import_b2b/<?= $courier->user_id; ?>/<?= $courier->id; ?>" title="Import AWB" class="btn btn-warning btn-sm" target="_blank"><i class="mdi mdi-upload"></i></a> 
                                    
                                  <?php }else{?>
                                    <a href="admin/franchise/import_b2c/<?= $courier->user_id; ?>/<?= $courier->id; ?>" title="Import AWB" class="btn btn-warning btn-sm" target="_blank"><i class="mdi mdi-upload"></i></a> 
                                    
                                    <?php } } ?>
                                    
                                <?php if (in_array('manual_generate_awb_number', $user_details->permissions)) { 
                                  
                                    if($courier->api_field_6=='b2c' && $courier->status == '1' ){?>
                                     <button type="button" class="btn btn-primary generated_awb" id="<?= $courier->courier_id; ?>" >Awb Generate</button>
                                     
                                      <!--<button data-id="<?= $courier->courier_id; ?>" data-toggle="modal" data-target="#myModal" class="ModalClick btn btn-sm btn-info">Awb Generate </button>-->
                                <?php }

                                     } ?>
                                     <!----Added By Simran Swati--->
                                       <?php 
                                      if (in_array('manual_generate_cargo_awb_number', $user_details->permissions)) { 
                                  
                                 if($courier->api_field_6=='b2b' && $courier->status == '1' ){?>
                                    <button type="button" class="btn btn-primary generated_cargo_awb" id="<?= $courier->courier_id; ?>" >Awb Generate</button>
                                   
                                    <?php 
                                    if (in_array('delete_AWB', $user_details->permissions)) { ?>
                                    <button type="button" class="btn btn-danger delete-button" data-id="<?= $courier->id; ?>">Delete</button>

                                    <?php }
                                    }
                                    }

                                //   b2ch 
                                       
                                    if (in_array('manual_generate_b2ch_awb_number', $user_details->permissions)) {

                                        if ($courier->api_field_6 == 'b2ch' && $courier->status == '1') { ?>
                                        <button type="button" class="btn btn-primary b2ch_generated_awb" id="<?= $courier->courier_id; ?>" >Awb Generate</button>

                                    <?php }
                                    }
                                    ?>
                                   
                                    
                                </td>
                            </tr>
                            <?php } } else { ?>
                            <tr>
                                <td colspan="4">No Records found</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
						<!-- <div class="col-md-1">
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
						</div> -->

						<div class="col-sm-12 col-md-4">
							<div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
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


<!-- <div class="modal fade" tabindex="-1" role="dialog" id="myModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Generate Awb Number</h4>
      </div>
      <div class="modal-body">
      <div class="row">
        
            <div class="col-md-12">
                 <div class="col-md-6">
                    <label class="radio-inline">
                        <input class="form-check-input" type="radio" id="generated_type" name="generated_type" value="cod">COD
                    </label>
                          
                    </div>

                    <div class="col-md-6">
                    <label class="radio-inline">
                        <input class="form-check-input" type="radio" id="generated_type" name="generated_type" value="prepaid">
                       Prepaid</label>
                    </div>
            </div>
        </div>
        <input type="hidden" name="courier_id" id="fr_courier_id" >
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="generated_awb_number">Submit</button>
      </div>
    </div>
  </div>
</div>-->




<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<!-- <script type="text/javascript">
    $(".ModalClick").click(function () {
        var passedID = $(this).data('id');
        $('#fr_courier_id').val(passedID);
    });
</script> -->

    <script type="text/javascript">
   $(".generated_awb").click(function() {
        var courier_id = this.id;
        $('.generated_awb').prop('disabled', true);
        $.ajax({
            url: '/admin/franchise/generateByAdminAwb',
            type: "POST",
            data: {courier_id:courier_id},
            success: function (response) {
                // alert(response);
                // if (response == 1){
                //     alert(response);
                        swal({
                            title: "Generate Awb Number Successfully",
                            text: "Your Generate Awb Number successfully",
                            icon: "success",
                            buttons: true
                        }).then((willDelete) =>{
                            location.reload();
                        });
                    // }else{
                    //     swal({
                    //             title: 'Something Wrong Please Try Again?',
                    //             text: 'Something Wrong Please Try Again?.',
                    //             type: 'warning',
                    //             showCancelButton: true,
                    //             confirmButtonColor: '#DD6B55',
                    //             confirmButtonText: 'Yes!',
                    //             cancelButtonText: 'No.'
                                
                    //         }).then((willDelete) =>{
                    //         location.reload();
                    //     });

                    // } 
                        
            }
        });

    });

    $(".generated_cargo_awb").click(function() {
        var courier_id = this.id;
       // alert(courier_id)
        $('.generated_cargo_awb').prop('disabled', true);
        $.ajax({
            url: '/admin/franchise/generateByAdminCargoAwb',
            type: "POST",
            data: {courier_id:courier_id},
            success: function (response) {
                // alert(response);
                // if (response == 1){
                //     alert(response);
                        swal({
                            title: "Generate Cargo Awb Number Successfully",
                            text: "Your Cargo Generate Awb Number successfully",
                            icon: "success",
                            buttons: true
                        }).then((willDelete) =>{
                            location.reload();
                        });
                    // }else{
                    //     swal({
                    //             title: 'Something Wrong Please Try Again?',
                    //             text: 'Something Wrong Please Try Again?.',
                    //             type: 'warning',
                    //             showCancelButton: true,
                    //             confirmButtonColor: '#DD6B55',
                    //             confirmButtonText: 'Yes!',
                    //             cancelButtonText: 'No.'
                                
                    //         }).then((willDelete) =>{
                    //         location.reload();
                    //     });

                    // } 
                        
            }
        });

    });


    // b2ch generated awb number
    $(".b2ch_generated_awb").click(function() {
        var courier_id = this.id;
        $('.b2ch_generated_awb').prop('disabled', true);
        $.ajax({
            url: '/admin/franchise/generateByB2chAwb',
            type: "POST",
            data: {courier_id:courier_id},
            success: function (response) {
                        swal({
                            title: "Generate Awb Number Successfully",
                            text: "Your Generate Awb Number successfully",
                            icon: "success",
                            buttons: true
                        }).then((willDelete) =>{
                            location.reload();
                        });
            }
        });

    });
    </script>

<script type="text/javascript">
$(document).ready(function (){
    $('.confirm_sel_btn').click(function(e) {
        e.preventDefault();
        swal({
            title: "Are you sure?",
            text: "Do you want to disable this courier?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: '/couriers/update_status',
                    type: "POST",
                    data: {id:$(this).val(), status:'0'},
                    success: function (response) {
                        swal({
                            title: "Disabled Successfully",
                            text: "Your Courier has been disabled successfully",
                            icon: "success",
                            buttons: true
                        }).then((willDelete) =>{
                            location.reload();
                        });
                    }
                });
            }
        });
    });

    $('.confirm_enable_btn').click(function(e) {
        e.preventDefault();
        var id = $(this).val();
        swal({
            title: "Are you sure?",
            text: "Do you want to enable this courier?",
            icon: "success",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: '/couriers/update_status',
                    type: "POST",
                    data: {id:$(this).val(), status:'1'},
                    success: function (response) {
                        swal({
                            title: "Enabled Successfully",
                            text: "Your Courier has been enabled successfully",
                            icon: "success",
                            buttons: true
                        }).then((willDelete) =>{
                            location.reload();
                        })
                    }
                }); 
            }
        });
    });
});

// AWB delete button code 

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.delete-button').forEach(button => {
        button.addEventListener('click', function () {
            const courierId = this.getAttribute('data-id'); 

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url("admin/Franchise/deleteAWB"); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({ id: courierId }),
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire(
                                    'Deleted!',
                                    'The courier has been deleted.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                                document.querySelector(`button[data-id="${courierId}"]`).closest('tr').remove();
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while deleting the courier.',
                                    'error'
                                );
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the courier.',
                                'error'
                            );
                        });
                }
            });
        });
    });
});
</script>