<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i>Pannel Log List</h4>
                    </div>                
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/test_log/panel_logdetails'); ?>">
                    <div class="row" id="filter_row">
                    <div class="col-sm-3">
                        <label for="email">From Date:</label>
                        <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12">
                        <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                        <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

                    </div>
                    <div class="form-group col-sm-3">
                        <label class="font-secondary">Seller Name </label>
                            <select name="filter[seller_id][]" multiple class="postName form-control" style="width: 100% !important;">    
                                    <?php
                                         if(!empty($seller_name)){
                                             foreach ($seller_name as $values) {
                                     ?>
                                     <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                         
                                        <?php
                                     }
                                 }
                                ?>
                            </select>
                    </div>
                    <div class="col-sm-3"  style="margin-top:32px;">
                        <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                        <a href="<?= base_url('admin/test_log/panel_logdetails'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
                    </div>
                    </div>
                </form>  
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>S No</th>
                                    <th>Seller Id</th> 
                                    <th>Employee Id</th>                                
                                    <th>Created</th>
                                    <th>Action</th> 
                                </tr>
                            </thead>
                            <tbody> 
                            <?php 
                            
                            foreach ($all_Details as $log_details)
                            {
                            ?>                           
                                <tr>  
                                    <td><?php echo $log_details->id;  ?></td>                             
                                    <td><?php echo $log_details->user_id; ?></td>
                                    <td><?php echo $log_details->employee_id; ?></td>                                    
                                    <td><?php echo $log_details->created; ?></td>
                                    <td><button type="button" onclick="myFunction(<?php echo $log_details->id;?>)" data-toggle="modal"  data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn log_detail_data">View</button>
                                    </td>
                                </tr>
                                <?php } ?>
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
							);

							$js = "class='form-control' onchange='per_page_records(this.value)'";
							echo form_dropdown('per_page', $per_page_options, $limit, $js);
							?>
						</div>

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
    <a id="back2Top" title="Back to top" href="#">&#10148;</a>
</div>
    <div class="modal fade" id="log_form" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header" style="padding: 5px !important;">
                    <h5 class="modal-title" id="mySmallModalLabel">Log Details </h5>
                </div>
                <div class="modal-body" style="padding: 3px !important;">
                        <div class="input-group">
                            <textarea type="text" id="log_cell_details" value="" class="form-control" readonly style="height: 250px;"></textarea>
                        </div>
                    </div>
                    <div class="row" style="padding: 3px !important;">
                        <div class="col-sm-11 text-right">
                            <button type="button" id="button" class="btn btn-primary" onclick="copyToClipboard();">Copy</button>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
    var page_url = '<?= base_url('admin/test_log/panel_logdetails') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
    window.location.href = page_url;
    }
</script>
<script>
      function myFunction(id)
            {
                $.ajax({
                    url: 'admin/Test_log/Paneldetails',
                    type: "GET",
                    dataType: 'json',
                    data: {'log_details_data':id},
                    cache: false,
                    success: function(data)
                    {
                        if (data)
                        {
                            list = 'Message -\n'+data.data_get.message_details+'\n\n';
                            list += 'Data - \n'+data.data_get.data_details+'\n\n';
                         
                            if (list != '') {
                            $("#log_cell_details").val(list);
                            $('#log_form').modal('show');
                        }
                        } else {
                        $('#log_form').modal('hide');
                        }
                    }
                });
            }
        

    function copyToClipboard()
    {
        var textBox = document.getElementById("log_cell_details");
        textBox.select();
        document.execCommand("copy");
        var change = document.getElementById("button");
        if (change.innerHTML == "Copy")
        {
            change.innerHTML = "Copied";
        }
        else {
            change.innerHTML = "Copy";
        }
    }
</script>
