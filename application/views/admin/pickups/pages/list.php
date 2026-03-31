 <div class="row">
     <div class="col-lg-12">
         <!--card begins-->
         <div class="card m-b-30">
             <div class="card-header">
                 <div class="row">
                     <div class="col-sm-10">
                     </div>
                     <div class="col-sm-2 text-right">
                         <?php if (in_array('pickups_export', $user_details->permissions)) { ?>
                             <a href="<?= base_url('admin/pickups/exportCSV'); ?><?php if (!empty($filter)) {
                                                                                        echo "?" . http_build_query($_GET);
                                                                                    } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                         <?php } ?>
                         <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                         <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                     </div>
                 </div>

             </div>
             <div class="card-body">
                 <form method="get" action="<?= base_url('admin/pickups/v/list') ?>">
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
                                             <label for="email">Pickup ID:</label>
                                             <input type="text" name="filter[pickup_number]" value="<?= !empty($filter['pickup_number']) ? $filter['pickup_number'] : '' ?>" class="form-control" placeholder="Pickup Number to search">
                                         </div>
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">AWB NO(s):</label>
                                             <input type="text" name="filter[awb_number]" value="<?= !empty($filter['awb_number']) ? $filter['awb_number'] : '' ?>" class="form-control" placeholder="AWD number to search (comma seprated)">
                                         </div>
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label class="font-secondary">Multiple Seller Name </label>
                                             <select name="filter[seller_id][]" multiple class="form-control postName" style="width: 100% !important;">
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
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">Courier Name:</label>
                                             <select name="filter[courier_id]" class="form-control js-select2" style="width: 100% !important;">
                                                 <option value="">All</option>
                                                 <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                                                     <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
                                                 <?php } ?>
                                             </select>
                                         </div>
                                         <!-- <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Pickup:</label>
                                            <select name="filter[pickup_done]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $pickup_done = '';
                                                if (!empty($filter['pickup_done']))
                                                    $pickup_done = $filter['pickup_done'];
                                                ?>
                                                <option <?php if ($pickup_done == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($pickup_done == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
                                                <option <?php if ($pickup_done == 'no') { ?> selected <?php } ?> value="no">No</option>
                                            </select>
                                         </div> -->
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">Seller Email:</label>
                                             <input type="text" name="filter[company_emails]" value="<?= !empty($filter['company_emails']) ? $filter['company_emails'] : '' ?>" class="form-control" placeholder="Company Email">
                                         </div>
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">Seller Contact:</label>
                                             <input type="text" name="filter[company_phone]" value="<?= !empty($filter['company_phone']) ? $filter['company_phone'] : '' ?>" class="form-control" placeholder="Company Phone">
                                         </div>
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">Warehouse Contact:</label>
                                             <input type="text" name="filter[warehouse_phone]" value="<?= !empty($filter['warehouse_phone']) ? $filter['warehouse_phone'] : '' ?>" class="form-control" placeholder="Warehouse Phone">
                                         </div>

                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">Users:</label>
                                             <select name="filter[users]" class="form-control js-select2" style="width: 100% !important;">
                                                 <?php
                                                    $users_done = '';
                                                    if (!empty($filter['users']))
                                                        $users_done = $filter['users'];
                                                    ?>
                                                 <option <?php if ($users_done == '') { ?> selected <?php } ?> value="">All</option>
                                                 <!-- <option <?php if ($users_done == 'no') { ?> selected <?php } ?> value="no">Ecom</option> -->
                                                 <option <?php if ($users_done == 'yes') { ?> selected <?php } ?> value="yes">Franchise</option>
                                                 <option <?php if ($users_done == 'rsc') { ?> selected <?php } ?> value="rsc">Rsc</option>
                                 
                                                </select>
                                         </div>
                                         <div class="form-group col-sm-2" style="margin-top:32px;">
                                             <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                             <a href="<?= base_url('admin/pickups'); ?>" class="btn btn-sm btn-default">Clear</a>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </form>
                 <div class="table-responsive">
                     <div class="table-responsive">
                         <table class="table table-hover table-sm">
                             <thead>
                                 <tr>
                                     <th>#</th>
                                     <th>Seller Name</th>
                                     <th>Company Name</th>
                                     <th>Warehouse Name</th>
                                     <th>Contact Name</th>
                                     <th>Courier</th>
                                     <th>Number of Orders</th>
                                     <th>Pickup ID</th>
                                     <th>Raised AT</th>
                                     <th>Pickup Done</th>
                                     <th>View AWB</th>

                                 </tr>
                             </thead>
                             <tbody>
                                 <?php
                                    if (!empty($pickups)) {
                                        $i = 1;
                                        foreach ($pickups as $pickup) {
                                            if($pickup->is_franchise=='yes' && $pickup->is_rsc=='no'){
                                                $userview_url="admin/cargo_users/viewuser/".$pickup->user_id;
                                            }
                                            if($pickup->is_franchise=='yes' && $pickup->is_rsc=='yes'){
                                                $userview_url="admin/franchise_rsc_user/viewuser/".$pickup->user_id;
                                            }
                                        //  pr($pickup,1);
                                    ?>
                                         <tr>
                                             <td><?= $i; ?></td>
                                             <td><?= ucwords($pickup->user_fname . ' ' . $pickup->user_lname); ?></td>

                                             <td><a target="_blank" href="<?php echo $userview_url; ?>"><?= ucwords($pickup->user_company); ?></a><br>
                                                 <strong style="color:#8b0001;"><?php echo $pickup->company_emails; ?><br><?php echo $pickup->company_phone; ?></strong></td>
                                             <td><?= ucwords($pickup->warehosuename); ?></td>
                                             <td><?= ucwords($pickup->contact_name); ?><br><strong style="color:#8b0001;"><?php echo $pickup->warehouse_phone; ?></strong></td>
                                             <td><?= ucwords($pickup->courier_name); ?></td>
                                             <td><?php
                                                    $shipments = explode(',', $pickup->shipment_ids);
                                                    echo count($shipments);
                                                    ?>
                                             </td>
                                             <td><?= $pickup->pickup_number; ?></td>
                                             <td><?= date('M d, Y H:i', $pickup->created); ?></td>
                                             <td><?= ($pickup->pickup_done == '1') ? 'Yes' : 'No'; ?></td>
                                             <td>
                                                 <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                     Action
                                                 </button>

                                                 <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                    <?php if($pickup->is_franchise == 'yes'){ ?>

                                                        <a href="<?= base_url('admin/franchies_shipping/all'); ?>?filter[start_date]=2019-10-01&filter[end_date]=<?= date('Y-m-d'); ?>&filter[shipment_id]=<?= $pickup->shipment_ids; ?>" class="dropdown-item" target="blank">VIEW AWB</a>

                                                    <?php }else if($pickup->is_rsc == 'yes'){ ?>

                                                        <a href="<?= base_url('admin/franchise_shipping_rsc/all'); ?>?filter[start_date]=2019-10-01&filter[end_date]=<?= date('Y-m-d'); ?>&filter[shipment_id]=<?= $pickup->shipment_ids; ?>" class="dropdown-item" target="blank">VIEW AWB</a>

                                                    <?php }else{ ?>

                                                        <a href="<?= base_url('admin/shipping/all'); ?>?filter[start_date]=2019-10-01&filter[end_date]=<?= date('Y-m-d'); ?>&filter[shipment_id]=<?= $pickup->shipment_ids; ?>" class="dropdown-item" target="blank">VIEW AWB</a>

                                                    <?php } ?>
                                                    


                                                     <?php if (in_array('pickups_escalate', $user_details->permissions)) { ?>
                                                         <a class="dropdown-item pickup-escalation-button" href="#" data-toggle="modal" data-target="#pickup-escilation-modal" data-pickup-id="<?= $pickup->id; ?>">Escalate</a>
                                                     <?php } ?>
                                                 </div>
                                             </td>

                                         </tr>
                                     <?php
                                            $i++;
                                        }
                                    } else {
                                        ?>
                                     <tr>
                                         <td class="text-center" colspan="6">No Records Found</td>
                                     </tr>
                                 <?php } ?>
                             </tbody>
                         </table>
                     </div>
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
                         <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                     </div>
                     <div class="col-sm-12 col-md-7">
                         <ul class="pagination" style="float: right;
						margin-right: 0px;">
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
 <script type="text/javascript">
     <?php unset($_GET['perPage']); ?>

     function per_page_records(per_page = false) {
         var page_url = '<?= base_url('admin/pickups/v/list') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
         window.location.href = page_url;
     }
 </script>

 <div class="modal fade " id="pickup-escilation-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-md" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="slideRightModalLabel">Ecsalate Pickup Request</h5>
             </div>
             <div class="modal-body">
                 <form method="post" id="escalate_pickup">
                     <div class="row">
                         <div class="col-lg-12">

                             <div class="form-group">
                                 <input type="hidden" id="esc_pickup_id" value="" name="pickup_id">
                                 <label>Remarks (Optional)</label>
                                 <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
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
     $('.pickup-escalation-button').on('click', function(e) {
         var pickup_id = $(this).attr('data-pickup-id');
         $("#esc_pickup_id").val(pickup_id);
     });

     $("#escalate_pickup").submit(function(event) {
         event.preventDefault();
         $.ajax({
             url: 'admin/actions/escalate_pickup',
             type: "POST",
             data: $(this).serialize(),
             cache: false,
             success: function(data) {
                 if (data.success) {
                     alert('Escalated successfully');
                     location.reload();
                 } else if (data.error)
                     alert(data.error);
             }
         });
     });
 </script>