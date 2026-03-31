<style>
 th
 {
 	text-align: center !important;
 }
 td
 {
 	text-align: center !important;
 }
 </style>
 	<div class="row">
             <div class="col-lg-12">
                 <!--card begins-->
                 <div class="card m-b-30">
                     <div class="card-header">
 						<div class="row">
                             <div class="col-sm-8">
                                 <h6 class="m-b-0">
                                 <i class="mdi mdi-checkbox-intermediate"></i> Submitted Lists
                                 </h6>
                             </div>
                             <div class="col-sm-4 text-right">
 							<a href="<?= base_url('admin/fba_ndr/submitexceptionexportCSV');?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
 						    <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                             <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                             </div>
                         </div>
 					</div>
                     <div class="card-body">
 						<form method="get" action="<?= base_url('admin/fba_ndr/submitted') ?>">
                             <div class="row m-b-10" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>>
                                 <div class="col-sm-12">
                                     <div class="row m-b-10">
                                         <div class="col-sm-12">
                                             <div class="row">
                                                 <div class="col-sm-3">
 													<div class="row">
 														<div class="col-sm-12">
 															<label for="email">From Date:</label>
 															<input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12">
 															<input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
 															<input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
 														</div>
 													</div>
                                                 </div>
                                                 <div class="col-sm-3" style="margin-top:2px;">
                                                     <label for="email">Courier:</label>
                                                     <select name="filter[courier_id]" class="form-control">
                                                         <option value="">All</option>
                                                         <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                                                      <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
 													 <?php } ?>
                                                     </select>
                                                 </div>
 												<div class="form-group col-sm-4" style="margin-top:2px;">
 													<label class="font-secondary">Seller Name </label>
 													<select name="filter[seller_id]" class="form-control js-select2" style="width: 100% !important;">
 														<option value="">Select Seller</option>
 														<?php
 														foreach ($users as $values) {
 														$sellerid = '';
 														if (!empty($filter['seller_id']))
 														$sellerid = $filter['seller_id'];
 														?>
 														<option <?php if ($sellerid == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname);?> (<?php echo ucwords($values->company_name)?>)</option>
 														<?php
 														}
 														?>
 													</select>
 												</div>
 												<div class="form-group col-sm-4" style="margin-top:2px;">
 													<label for="email">AWB NO(s):</label>
 													<input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="Enter AWB no(s) seperated by comma">
                                                     </div>
                                                 <div class="col-sm-2" style="margin-top:32px;">
                                                     <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                                     <a href="<?= base_url('admin/fba_ndr/submitted'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </form>
 						
                         <ul class="nav nav-tabs" >
                             <li class="nav-item">
                                 <a class="nav-link " href="admin/ndr">NDR</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link active" href="admin/ndr/submitted">NDR Submit</a>
                             </li>
                         </ul>
 
                         <div class="table-responsive">
                             <div class="table-responsive">
                                 <table class="table table-hover table-sm">
                                     <thead>
                                         <tr>
                                             <th>Order</th>
                                             <th>Submit Date</th>
 											<th>Seller Name</th>
                                             <th>Product</th>
                                             <th>Payment</th>
                                             <th>Customer</th>
                                             <th>Carrier</th>
                                             <th>Status</th>
                                             <th>Action</th>
                                             <th>Remark</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php
                                         if (!empty($ndrs)) {
                                             foreach ($ndrs as $ndr) {
                                                 ?>
                                                 <tr>
                                                     <td>
                                                     <a style="color: #004080;font-weight:bold;" target="_blank" href="admin/orders/view/<?= $ndr->pryid; ?>"><?= $ndr->order_id; ?></a>
 													</td>
                                                     <td><?= date('M d, Y', $ndr->submitted_date); ?></td>
 													<td><a target="_blank;" href="<?php echo base_url('admin/users/viewuser/');?><?php echo $ndr->userid;?>" style="color: #004080;font-weight:bold;"><?php echo ucwords($ndr->user_fname .' '.$ndr->user_lname);?></a></td>
                                                     <td>
                                                         <span data-toggle="tooltip" data-html="true" title="<?= $ndr->product_name; ?>">
                                                             <?= mb_strimwidth($ndr->product_name, 0, 14, "..."); ?>
                                                         </span>     
                                                     </td>
                                                     <td><?= $ndr->order_amount; ?><br><?= $ndr->payment_type; ?></td>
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
                                                     <span data-toggle="tooltip" data-html="true" 
                                                           title="<?= $customername . '<br>' . $customerphn . '<br>' .$compltadd . '<br>' . $shippcity . '<br>' . $shipstate;?>">
                                                               <?= mb_strimwidth($customername, 0, 14, "..."); ?>
                                                     </span>
                                                 </td>
                                                 <td>
 												<?php
 												$delhiveryurl = "https://www.delhivery.com/track/package/";
                                                 $fedexurl = "https://www.fedex.com/apps/fedextrack/index.html?tracknumbers=";
                                                 $fedexlasturl = "&cntry_code=in";
 												$bluedarturl = "https://www.bluedart.com/trackdartresultthirdparty?trackFor=0&trackNo=";
 												$ecomexpressurl = "https://ecomexpress.in/tracking/?awb_field=";
 												$dtdcurl = "https://www.dtdc.in/tracking/tracking_results_detail.asp";
 												if (ucwords($ndr->courier_name) == "Delhivery Air" || $ndr->courier_name == "Delhivery Surface" || $ndr->courier_name == "Delhivery Surface 2 K.G") {
 													?>
 													<a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $delhiveryurl . '' . $ndr->awb_number ?>"><?= ucwords($ndr->courier_name); ?></a>
 													<?php
 												}
 												elseif(ucwords($ndr->courier_name) == "Bluedart")
 												{
 												?>
 												<a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $bluedarturl . '' . $ndr->awb_number;?>"><?= ucwords($ndr->courier_name); ?></a>
 												<?php
 												}
 												elseif(ucwords($ndr->courier_name) == "EcomExpress")
 												{
 												?>
 												<a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $ecomexpressurl . '' . $ndr->awb_number;?>"><?= ucwords($ndr->courier_name); ?></a>
 												<?php
 												}
 												elseif(ucwords($ndr->courier_name) == "DTDC Air" ||ucwords($ndr->courier_name) == "DTDC Surface")
 												{
 												?>
 												<a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $dtdcurl;?>"><?= ucwords($ndr->courier_name); ?></a>
 												<?php
 												}
 												else
 												{
 												?>
 												<a style="color: #0d1c2f;font-weight: bold;" target="_blank" href="<?= $fedexurl . '' . $ndr->awb_number . '' . $fedexlasturl ?>"><?= ucwords($ndr->courier_name); ?></a>
 												<?php
 												}
                                                 ?>
 												<br/>
                                                 <?php if (!empty($ndr->awb_number)) { ?><a style="color:#004080;font-weight: bold;" target="blank" href="shipping/tracking/<?= $ndr->awb_number ?>"><?= ucwords($ndr->awb_number); ?></a><?php } ?>
                                                 </td>
                                                 <td style="width:15%;">
 												<?= $ndr->message ?>
                                                 </td>
 												<td><?= $ndr->action; ?></td>
                                                 <td style="width: 15%;text-align: left !important;"><?= $ndr->remarks; ?></td>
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
 						<ul class="pagination" style="float: right;margin-right: 0px;">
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
 		function per_page_records(per_page = false)
 		{
 			var page_url = '<?= base_url('admin/fba_ndr/submitted') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
 			window.location.href = page_url;
 		}
 		</script>