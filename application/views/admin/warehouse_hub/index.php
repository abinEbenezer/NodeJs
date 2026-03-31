<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
				<div class="row">
					<div class="col-sm-8">
						<h6 class="m-b-0">
							<i class="mdi mdi-checkbox-intermediate"></i> Manage Warehouse and Hub Details
						</h6>
					</div>
					<div class="col-sm-4 text-right">
					<a href="<?= base_url('admin/warehouse_hub/exportCSV'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>    
					<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
						<button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
					<a href="admin/warehouse_hub/createhub" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-plus"></i>Add Hub</a>	
					</div>
				</div>
			</div>
            <div class="card-body">
				<form method="get" action="<?= base_url('admin/warehouse_hub') ?>">
					<div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
						<div class="col-sm-12">
							<div class="card m-b-30">
								<div class="card-body">
									<div class="form-row">
										<div class="col-sm-4">
											<div class="row">
												<div class="col-sm-12">
													<label for="email">Pincode</label>
													<input type="text" class="form-control" name="filter[pincode_id]" value="<?= !empty($filter['pincode_id']) ? $filter['pincode_id'] : '' ?>" placeholder="Enter pincode">
												</div>
											</div>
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
										<div class="form-group col-sm-4" style="margin-top:32px;">
										<button type="submit" class="btn btn-sm btn-primary">Apply</button>
										<a href="<?= base_url('admin/warehouse_hub');?>" class="btn btn-sm btn-default">Clear</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
                <div class="table-responsive">
                    <table class="table table-hover table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Seller Name</th>
								<th>Warehouse Name</th>
                                <th>Contact Person</th>
                                <th>Phone</th>
                                <th style="width:35%;">Location</th>
                                <th>City</th>
								<th>Pincode</th>
							</tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($warehouses)){
								foreach ($warehouses as $wh)
									{
									?>
                                    <tr>
                                        <td><a data-expand-pincode="<?= $wh->zip;?>" class="expand_courier_hub" href="#"><?= ucfirst($wh->user_fname .' '.$wh->user_lname);?><i class="mdi mdi-details" style="float: right;"></i></a></td>
										<td><?= ucfirst($wh->name);?></td>
										<td><?= ucfirst($wh->contact_name);?></td>
										<td><i class="mdi mdi-cellphone"></i> <?= $wh->phone;?></td>
                                        <td style="text-align: justify;"><?= $wh->address_1 . '<br/> ' . $wh->address_2;?></td>
										<td><?= $wh->city;?></td>
										<td><?= $wh->zip;?></td>
									</tr>
									<tr style="display:none;" class="expanded_courier_hub_tr expanded_courier_hub_tr_<?= $wh->zip; ?>">
									<td colspan="9" class="expanded_courier_hub_td_<?= $wh->zip; ?>"></td>
									</tr>
									<?php
									}
								}
								else
								{
                                ?>
                                <tr>
                                    <td colspan="4">No Records found</td>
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
</div>
<script type="text/javascript">
	<?php unset($_GET['perPage']); ?>
	function per_page_records(per_page = false) {
		var page_url = '<?= base_url('admin/warehouse_hub') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
		window.location.href = page_url;
	}
</script>