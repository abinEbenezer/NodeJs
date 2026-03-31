<div class="row">
     <div class="col-lg-12">
         <div class="card m-b-30">
             <div class="card-header">
                 <div class="row">
                     <div class="col-sm-8">
                         <h4 class="m-b-0">
                             <i class="mdi mdi-checkbox-intermediate"></i> Franchise B2B  NDR
                         </h4>
                     </div>
                     <div class="col-sm-4 text-right">
                         <?php if (in_array('cargo_ndr_export', $user_details->permissions)) { ?>
                             <a href="<?= base_url('admin/fba_ndr/exportCSV'); ?><?php if (!empty($filter)) {
                                                                                 echo "?" . http_build_query($_GET);
                                                                             } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                         <?php } ?>
                         <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                         <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                     </div>
                 </div>
             </div>
             <div class="card-body">
                 <form method="get" action="<?= base_url('admin/cargo_ndr') ?>">
                     <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                         <div class="col-sm-12">
                             <div class="row m-b-10">
                                 <div class="col-sm-12">
                                     <div class="row">
                                         <div class="col-sm-3">
                                             <div class="row">
                                                 <div class="col-sm-12">
                                                     <label for="email">From Date:</label>
                                                     <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker-user col-sm-12">
                                                     <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                                     <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                                 </div>
                                             </div>
                                         </div>
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">Order ID(s):</label>
                                             <input type="text" autocomplete="off" name="filter[order_ids]" value="<?= !empty($filter['order_ids']) ? $filter['order_ids'] : '' ?>" class="form-control" placeholder="Enter order ids seperated by comma">
                                         </div>
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label for="email">AWB NO(s):</label>
                                             <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="Enter AWB no(s) seperated by comma">
                                         </div>
                                         <input type="hidden" class="is_rsc" value="no">
                                         <div class="form-group col-sm-3" style="margin-top:2px;">
                                             <label class="font-secondary">Multiple Franchise Name </label>
                                             <select name="filter[seller_id][]" multiple class="selleer_post_name form-control" style="width: 100% !important;">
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
                                         <div class="col-sm-2">
                                             <label for="email">Method:</label>
                                             <select name="filter[pay_method]" class="form-control js-select2" style="width: 100% !important;">
                                                 <?php
                                                 $pay_method = '';
                                                 if (!empty($filter['pay_method']))
                                                     $pay_method = $filter['pay_method'];
                                                 ?>
                                                 <option <?php if ($pay_method == '') { ?> selected <?php } ?> value="">All</option>
                                                 <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?> value="cod">COD</option>
                                                 <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?> value="prepaid">Prepaid</option>
                                             </select>
                                         </div>
                                         <div class="col-sm-3">
                                             <label for="email">Courier:</label>
                                             <select name="filter[courier_id]" class="form-control js-select2" style="width: 100% !important;">
                                                 <option value="">All</option>
                                                 <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                                                     <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
                                                 <?php } ?>
                                             </select>
                                         </div>
                                         <div class="col-sm-3">
                                             <label for="email">Attempts:</label>
                                             <select name="filter[attempts]" class="form-control js-select2" style="width: 100% !important;">
                                                 <?php
                                                 $attempts = '';
                                                 if (!empty($filter['attempts']))
                                                     $attempts = $filter['attempts'];
                                                 ?>
                                                 <option <?php if ($attempts == '') { ?> selected <?php } ?> value="">All</option>
                                                 <option <?php if ($attempts == '1') { ?> selected <?php } ?> value="1">Attempt 1</option>
                                                 <option <?php if ($attempts == '2') { ?> selected <?php } ?> value="2">Attempt 2</option>
                                                 <option <?php if ($attempts == '3') { ?> selected <?php } ?> value="3">Attempt 3</option>
                                             </select>
                                         </div>
                                         <div class="col-sm-3">
                                             <label for="email">NDR Type:</label>
                                             <select name="filter[ndr_type]" class="form-control js-select2" style="width: 100% !important;">
                                                 <?php
                                                 $ndr_type = '';
                                                 if (!empty($filter['ndr_type']))
                                                     $ndr_type = $filter['ndr_type'];
                                                 ?>
                                                 <option <?php if ($ndr_type == '') { ?> selected <?php } ?> value="">All</option>
                                                 <option <?php if ($ndr_type == 'fake') { ?> selected <?php } ?> value="fake">Fake</option>
                                                 <option <?php if ($ndr_type == 'genuine') { ?> selected <?php } ?> value="genuine">Genuine</option>
 
                                             </select>
                                         </div>
                                         <div class="col-sm-3" style="margin-top:27px;">
                                             <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                             <a href="<?= base_url('admin/cargo_ndr'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </form>
 
                 <div class="row bndr-top p-t-10">
                     <div class="col-sm-2">
                         <?php
                         $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                         $status_filters = $applied_filters;
                         $status_filters['filter']['status'] = '';
                         $btn_class = 'btn-default';
                         ?>
                         <a href="<?= base_url('admin/cargo_ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm  <?= (!isset($_GET['filter']['status']) || $_GET['filter']['status'] == '') ? 'btn-info' : 'btn-default'; ?>">Action Required (<?= (!empty($count_by_status->action_required)) ? $count_by_status->action_required : '0'; ?>)</a>
                     </div>
                     <div class="col-sm-2">
                         <?php
                         $status_filters['filter']['status'] = 'submitted';
                         ?>
                         <a href="<?= base_url('admin/cargo_ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'submitted') ? 'btn-info' : 'btn-default'; ?>">Action Requested (<?= (!empty($count_by_status->action_requested)) ? $count_by_status->action_requested : '0'; ?>)</a>
                     </div>
                     <div class="col-sm-2">
                         <?php
                         $status_filters['filter']['status'] = 'delivered';
                         ?>
                         <a href="<?= base_url('admin/cargo_ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'delivered') ? 'btn-info' : 'btn-default'; ?>">Delivered (<?= (!empty($count_by_status->delivered)) ? $count_by_status->delivered : '0'; ?>)</a>
                     </div>
                     <div class="col-sm-2">
                         <?php
                         $status_filters['filter']['status'] = 'rto';
                         ?>
                         <a href="<?= base_url('admin/cargo_ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'rto') ? 'btn-info' : 'btn-default'; ?>">RTO (<?= (!empty($count_by_status->rto)) ? $count_by_status->rto : '0'; ?>)</a>
                     </div>
                 </div>
                 <div class="table-responsive">
                     <table class="table table-hover table-sm">
                         <thead>
                             <tr>
                                 <th>NDR Date</th>
                                 <th>Order Id</th>
                                 <th style="width: 25px;">Seller</th>
                                 <th>Product</th>
                                 <th>Payment</th>
                                 <th>Customer</th>
                                 <th>Carrier</th>
                                 <th>Status</th>
                                 <th>Exception Info</th>
                             </tr>
                         </thead>
                         <tbody>
                             <?php
                             if (!empty($ndrs)) {
                                 foreach ($ndrs as $ndr) {
                             ?>
                                     <tr>
                                         <td><?= date('Y-m-d', $ndr->created); ?></td>
                                         <td><a target="_blank" class="text-info" href="admin/shipping/view/<?= $ndr->order_number; ?>"><?= $ndr->order_number; ?></a></td>
                                         <td>
                                             <?php echo ucwords($ndr->user_fname . ' ' . $ndr->user_lname); ?><br>
                                             <?php echo ucwords($ndr->sellercompany); ?>
                                         </td>
                                         <td>
                                             <span data-toggle="tooltip" data-html="true" title="<?= $ndr->products; ?>"><?= mb_strimwidth($ndr->products, 0, 14, "..."); ?>
                                             </span>
                                         </td>
                                         <td><?= $ndr->order_amount; ?>(<?= ucwords($ndr->order_payment_type) ?>)</td>
                                         <td>
                                             <?php
                                             $customername = ucwords($ndr->shipping_fname . ' ' . $ndr->shipping_lname);
                                             $customerphn = isset($ndr->shipping_phone) ? $ndr->shipping_phone : '';
                                             $customeradd1 = isset($ndr->shipping_address) ? $ndr->shipping_address : '';
                                             $customeradd2 = isset($ndr->shipping_address_2) ? $ndr->shipping_address_2 : '';
                                             $compltadd = $customeradd1 . ' ' . $customeradd2;
                                             $shippcity = $ndr->shipping_city;
                                             $shipstate = $ndr->shipping_state;
                                             ?>
                                             <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate; ?>">
                                                 <?= mb_strimwidth($customername, 0, 14, "..."); ?><br />
                                             </span>
                                             <?= $customerphn; ?>
                                         </td>
                                         <td>
                                             <?php
                                             $expressbees = "https://www.xpressbees.com/track";
                                             ?>
                                             <a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $expressbees; ?>"><?= ucwords($ndr->courier_name); ?></a><br>
                                             <i class="mdi mdi-arrow-right"></i><a target="blank" style="color: #4c66fb;" href="shipping/tracking/<?= $ndr->awb_number ?>"><?= ucwords($ndr->awb_number); ?></a><br>
                                         </td>
                                         <td><?= strtoupper($ndr->ship_status) ?> <?php if ($ndr->ship_status == 'rto' && !empty($ndr->rto_status)) {
                                                                                         echo strtoupper($ndr->rto_status);
                                                                                     } ?></td>
                                         <td style="width:200px;">
                                             <span class="text-success"><?= $ndr->ndr_attempt; ?> Attempt(s)</span><br />
                                             <?php if ($ndr->ndr_action == 'ndr') { ?>
                                                 <?= $ndr->ndr_remarks; ?><br />
                                             <?php } ?>
                                             <a class="text-info admin_show_ndr_history" href="#" data-ndr-id="<?= $ndr->id; ?>">Show History</a>
                                         </td>
                                     </tr>
                                     <tr style="display:none;" class="admin_ndr_history_tr admin_ndr_history_tr_<?= $ndr->id ?>">
                                         <td colspan="10" class="admin_ndr_history_td_<?= $ndr->id ?>"></td>
                                     </tr>
                                 <?php
                                 }
                             } else {
                                 ?>
                                 <tr>
                                     <td colspan="10" class="text-center">No Records Found</td>
                                 </tr>
                             <?php
                             }
                             ?>
 
                         </tbody>
                     </table>
                     <!--Remark Popup start here-->
                     <!--<div class="modal fade modal-slide-right " id="ndr_submit_model" tabindex="-1" role="dialog"
                          aria-labelledby="slideRightModalLabel" aria-hidden="true">
                         <div class="modal-dialog" role="document" style="width: 415px !important;">
                             <div class="modal-content" style="height:auto;">
                                 <div class="modal-header">
                                     <h5 class="modal-title" id="slideRightModalLabel">NDR Submit Form</h5>
                                     <button type="button" class="close" data-dismiss="modal"
                                             aria-label="Close">
                                         <span aria-hidden="true">&times;</span>
                                     </button>
                                 </div>
                                 <div class="modal-body">
                                     <form method="post" action="<?= base_url('admin/ndr/action'); ?>" id="ndr_submit_form">
                                         <div class="row">
                                             <div class="col-lg-12">
                                                 <div class="card-body">
                                                     <div class="form-group">
                                                         <input type="hidden" id="ndr_id" value="" name="ndr_id">
                                                         <select name="action" class="form-control">
                                                             <option value="">Choose Action</option>
                                                             <option value="rto">RTO</option>
                                                             <option value="re-attempt">Re-Attempt</option>
                                                             <option value="hold 48 hours">Hold For 48Hrs</option>
                                                         </select>
                                                     </div>
                                                     <div class="form-group">
                                                         <label>Remark</label>
                                                         <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
                                                     </div>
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
                     </div>-->
                 </div>
                 <div class="row">
                     <div class="col-sm-12 col-md-6">
                         <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                     </div>
                     <div class="col-sm-12 col-md-6">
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