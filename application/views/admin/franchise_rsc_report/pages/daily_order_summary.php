<div class="row">
    <div class="col-md-12">
        <form method="get" action="<?= current_url(); ?>">
            <div class="row m-b-10" id="filter_row">
                <div class="col-sm-12">
                    <div class="row m-b-10">
                        <div class="col-sm-3">
                            <div class="row">
                                <div class="col-sm-12">
                                    <label for="email">Date Range:</label>
                                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12">
                                    <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                    <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <label for="email">Method:</label>
                            <select name="filter[pay_method]" class="form-control">
                                <?php
                                $pay_method = '';
                                if (!empty($filter['pay_method']))
                                    $pay_method = $filter['pay_method'];
                                ?>
                                <option <?php if ($pay_method == '') { ?> selected <?php } ?>  value="">All</option>
                                <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?> value="cod">COD</option>
                                <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?> value="prepaid">Prepaid</option>
                            </select>
                        </div>
                        <div class="form-group col-sm-2">
							<label for="email">Courier:</label>
							<select name="filter[courier_id]" class="form-control js-select2" style="width: 100% !important;">
								<option value="">All</option>
								<?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
										<option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
									<?php } ?>
							</select>
						</div>
                        <input type="hidden" class="is_rsc" value="yes">
                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Multiple Franchise Name</label>
                                            <select name="filter[seller_id][]" multiple class="selleer_post_name form-control" style="width: 100% !important;">
                                            <?php
                                              
                                              if(!empty($seller_name)){
                                                foreach ($seller_name as $values) {
                                        ?>
                                        <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                            
                                           <?php
                                        }
                                    }
                                   ?>
                                            </select>
                                        </div>
                        <div class="col-sm-2" style="margin-top:27px;">
                            <button type="submit" class="btn btn-sm btn-success">Apply</button>
                            <a href="<?= base_url('admin/franchise_rsc_reports/v/daily_summary'); ?>" class="btn btn-sm btn-primary">Clear</a>
                        </div>

                    </div>
                </div>



            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover table-sm table-bordered" >
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Shipment Picked</th>
                        <th>In Transit</th>
                        <th>Exception</th>
                        <th>Delivered</th>
                        <th>RTO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($shipments)) {
                        foreach ($shipments as $shipment) {
                            ?>
                            <tr>
                                <td><a data-expand-date="<?= $shipment->shipment_date; ?>" cargo_data_expand="ecom" franchise_data_expand="franchise" class="expand_daily_order_summary"  href="#"><?= $shipment->shipment_date; ?> <i class="mdi mdi-details "></i></a></td>
                                <td>
                                    <span class="float-left">
                                        <?= $shipment->total; ?>
                                    </span>
                                    <span class="float-right">
                                        <a href="admin/shipping/exportCSV?filter[start_date]=<?= $shipment->shipment_date; ?>&filter[end_date]=<?= $shipment->shipment_date; ?>&filter[ship_status_not_in][]=booked&filter[ship_status_not_in][]=pending+pickup&filter[pay_method]=<?= (!empty($_GET['filter']['pay_method'])) ? urlencode($_GET['filter']['pay_method']) : '' ?>&filter[courier_id]=<?= (!empty($_GET['filter']['courier_id'])) ? $_GET['filter']['courier_id'] : '' ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $shipment->in_transit; ?> (<?= ($shipment->in_transit > 0) ? round(($shipment->in_transit / $shipment->total) * 100, 2) : 0; ?>%)
                                    </span>
                                    <span class="float-right">
                                        <a href="admin/shipping/exportCSV?filter[start_date]=<?= $shipment->shipment_date; ?>&filter[end_date]=<?= $shipment->shipment_date; ?>&filter[ship_status_in][]=in transit&filter[ship_status_in][]=out for delivery&filter[pay_method]=<?= (!empty($_GET['filter']['pay_method'])) ? urlencode($_GET['filter']['pay_method']) : '' ?>&filter[courier_id]=<?= (!empty($_GET['filter']['courier_id'])) ? $_GET['filter']['courier_id'] : '' ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $shipment->exception; ?> (<?= ($shipment->exception > 0) ? round(($shipment->exception / $shipment->total) * 100, 2) : 0; ?>%)
                                    </span>
                                    <span class="float-right">
                                        <a href="admin/shipping/exportCSV?filter[start_date]=<?= $shipment->shipment_date; ?>&filter[end_date]=<?= $shipment->shipment_date; ?>&filter[ship_status_in][]=exception&filter[pay_method]=<?= (!empty($_GET['filter']['pay_method'])) ? urlencode($_GET['filter']['pay_method']) : '' ?>&filter[courier_id]=<?= (!empty($_GET['filter']['courier_id'])) ? $_GET['filter']['courier_id'] : '' ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $shipment->delivered; ?> (<?= ($shipment->delivered > 0) ? round(($shipment->delivered / $shipment->total) * 100, 2) : 0; ?>%)
                                    </span>
                                    <span class="float-right">
                                        <a href="admin/shipping/exportCSV?filter[start_date]=<?= $shipment->shipment_date; ?>&filter[end_date]=<?= $shipment->shipment_date; ?>&filter[ship_status_in][]=delivered&filter[pay_method]=<?= (!empty($_GET['filter']['pay_method'])) ? urlencode($_GET['filter']['pay_method']) : '' ?>&filter[courier_id]=<?= (!empty($_GET['filter']['courier_id'])) ? $_GET['filter']['courier_id'] : '' ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $shipment->rto; ?> (<?= ($shipment->rto > 0) ? round(($shipment->rto / $shipment->total) * 100, 2) : 0; ?>%)
                                    </span>
                                    <span class="float-right">
                                        <a href="admin/shipping/exportCSV?filter[start_date]=<?= $shipment->shipment_date; ?>&filter[end_date]=<?= $shipment->shipment_date; ?>&filter[ship_status_in][]=rto&filter[pay_method]=<?= (!empty($_GET['filter']['pay_method'])) ? urlencode($_GET['filter']['pay_method']) : '' ?>&filter[courier_id]=<?= (!empty($_GET['filter']['courier_id'])) ? $_GET['filter']['courier_id'] : '' ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                    </span>
                                </td>
                            </tr>
                            <tr style="display:none;" class="expanded_daily_order_summary_tr expanded_daily_order_summary_tr_<?= $shipment->shipment_date; ?>">
                                <td colspan="9" class="expanded_daily_order_summary_td_<?= $shipment->shipment_date; ?>"></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" class="text-center">No Records Found</td>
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
            <div class="col-sm-12 col-md-6">
                <ul class="pagination" style="float: right;
                    margin-right: -50px;">
                    <?php if (isset($pagination)) { ?>
                        <?php echo $pagination ?>
                    <?php } ?>
                </ul>

            </div>
        </div>

    </div>
</div>



<script>
<?php unset($_GET['perPage']); ?>
    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/franchise_rsc_reports/v/daily_summary') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }
</script>