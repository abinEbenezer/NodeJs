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
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Razorpay Logs</h4>
                    </div>
                    <div class="col-sm-6 text-right">

                        <?php if (in_array('razorpay_logs_export', $user_details->permissions)) { ?>
                        <a href="<?= base_url('admin/razorpay_logs/exportCSV'); ?><?php if (!empty($filter)) {
                                    echo "?" . http_build_query($_GET);
                                } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php } ?>


                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/razorpay_logs/all') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">

                                    <div class="col-sm-3">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <label for="email">From Date:</label>
                                                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                                </div>
                                            
                                            </div>
                                        </div>
                                        
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Payment Id:</label>
                                            <input type="text" autocomplete="off" name="filter[payment_id]" value="<?= !empty($filter['payment_id']) ? $filter['payment_id'] : '' ?>" class="form-control" placeholder="Enter payment id comma separated">
                                        </div>

                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Razorpay Payment Id:</label>
                                            <input type="text" autocomplete="off" name="filter[razorpay_payment_id]" value="<?= !empty($filter['razorpay_payment_id']) ? $filter['razorpay_payment_id'] : '' ?>" class="form-control" placeholder="Enter Razorpay Payment Id">
                                        </div>


                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Multiple Franchise Name </label>
                                            <select name="filter[seller_id][]" multiple class="selleer_post_name form-control" style="width: 100% !important;">
                                            <?php

                                                if (!empty($seller_name)) {
                                                    foreach ($seller_name as $values) {
                                                        ?>
                                                        <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id . ' ' . ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                                        
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        </div>
                                   
                                        
                                        <div class="form-group col-sm-3" style="margin-top:32px; text-align: end;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/razorpay_logs/all'); ?>" class="btn btn-sm btn-default">Clear</a>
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
                               
                                <th>ID</th>
                                <th>seller id</th>
                                <th>seller Name</th>
                                <th>Payment id</th>
                                <th>Razorpay Payment id</th>
                                <th style="width: 16%;">Json Data</th>
                                <th>Created</th>
                                <!-- <th>Action</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i=1;
                            if (!empty($razorpay_logs)) {
                                foreach ($razorpay_logs as $bd) {
                            ?>
                            
                                    <tr class="<?php echo ($i%2 == 1)?'col_color':'';?>">
                                   
                                  
                                        <td><?= $i; ?></td>
                                        <td><?= $bd->user_id; ?></td>
                                        <td>
                                        <?= $bd->fname.' '.$bd->lname.'<br />'.$bd->company_name; ?>
                                        </td>
                                        
                                        <td>
                                        <?= $bd->payment_id; ?>
                                        </td>

                                        <td>
                                        <?= $bd->gateway_payment_id; ?>
                                        </td>

                                        <td>
                                        <button type="button" onclick="myFunction(<?php echo $bd->id;?>)" data-toggle="modal"  data-dismiss="modal" class="btn btn-outline-info btn-sm payment_btn log_detail_data">View</button>
                                        </td>

                                        <td>
                                              <?= date('Y-m-d h i',$bd->created_at); ?>
                                        </td>
                                        
                                    </tr>
                                <?php
                               $i++; }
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
            var page_url = '<?= base_url('admin/razorpay_logs/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
            window.location.href = page_url;
        }


function myFunction(id)
            {
                
               // var log_detail_data=   $(id).val();
               //alert(id);
                $.ajax({
                    url: 'admin/razorpay_logs/detailByRazorpayLog',
                    type: "GET",
                    dataType: 'json',
                    data: {'log_details_data':id},
                    cache: false,
                    success: function(data)
                    {
                        
                        if (data)
                        {
                            list = 'Payment id -\n'+data.data_get.payment_id+'\n\n';
                            list += 'Response - \n'+data.data_get.data_details+'\n\n';
                         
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