<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Marketplace List
                        </h4>
                    </div>
                    <!-- <div class="col-md-6 text-right">
                       <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" style=""><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" style="display: none;"><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div> -->
                </div>
            </div>

            <!-- <form method="get" action="<?= base_url('admin/franchise/index/') ?>"> -->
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
                                <th>Channel</th>
                                <th>Channel Name</th>
                                <th>Status</th>
                                <th>Credential</th>
                                
                                
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($channels)) {
                                foreach ($channels as $channel) {
                            ?>
                            <tr>
                                <td><?= $channel->user_id; ?></td>
                                <td><?= $channel->channel; ?></td>
                                <td><?= $channel->channel_name; ?></td>
                                <td><?php if($channel->status==0 && $channel->channel=='amazon') { ?>
                                            <button type="button" class="btn btn-outline-warning btn-sm" >Pending</button></td>
                                            <?php } else if($channel->status==1 && $channel->channel=='amazon') { ?>
                                                <button type="button" class="btn btn-outline-success btn-sm" >Success</button></td>
                                                <?php } else if($channel->status==2 && $channel->channel=='amazon') { ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm" >Deleted</button></td>
                                                <?php } else if($channel->status==0 && $channel->channel!='amazon') { ?>
                                                    <button type="button" class="btn btn-outline-success btn-sm" >Success</button></td>
                                               <?php } ?></td>
                                <td>Seller Id:- <small><?= $channel->api_field_3; ?></small><br>
                                MWS Auth Token:-<small><?= $channel->api_field_6; ?></small>
                               </td>
                               <td>      <button class="btn btn-outline-info btn-sm show_edit_marketplace" data-channel-id="<?= $channel->id; ?>" data-email-id="<?= $channel->api_field_1; ?>" data-auth-pwd="<?= $channel->api_field_2; ?>"  data-status="<?= $channel->status; ?>">Edit</button>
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

<div class="modal fade " id="edit-market-place-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Edit Marketplace Information</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="change_marketplace_form">
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="hidden" id="" class="channel_id" value="" name="channel_id" value="">
                            <div class="form-group">
                                <label for="email">Email Id:</label>
                               <input type="email" name="email_id" value="" class="form-control email_id" required>
                               
                            </div>
                            <div class="form-group">
                                <label for="password">API Password:</label>
                               <input type="password" name="auth_pwd" value="" class="form-control auth_pwd" required>
                               
                            </div>
                            <div class="form-group">
                                <label for="password">status</label>
                               <select name="status"  class="form-control status" required>
                               <option value="">Choose Status</option>
                                <option value="0">Pending</option>
                                <option value="1">Success</option>
                                <option value="2">Deleted</option>
                                </select>
                               
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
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

<script>
    $('.show_edit_marketplace').on('click', function(e) {
        e.preventDefault();
        

        var channel_id = $(this).attr('data-channel-id');
        
       $(".channel_id").val($(this).attr('data-channel-id'));
       $(".email_id").val($(this).attr('data-email-id'));
       $(".auth_pwd").val($(this).attr('data-auth-pwd'));
       $(".status").val($(this).attr('data-status'));
       

        $('#edit-market-place-modal').modal('show');
    });

    $("#change_marketplace_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/channels/edit_marketplace',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

</script>


