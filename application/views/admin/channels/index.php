<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Channel</h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
				<form method="get" action="<?= base_url('admin/channels/all') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="col-sm-4">
                                            <div class="row">
                                                <div class="col-sm-12">
													<label for="email">From Date:</label>
													<input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12">
													<input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
													<input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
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
                                                    <option <?php if ($sellerid == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>												
                                        <div class="form-group col-sm-4" style="margin-top:2px;">
                                            <label for="email">Channel:</label>
                                            <select name="filter[channel]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $channel = '';
                                                if (!empty($filter['channel']))
                                                    $channel = $filter['channel'];
                                                ?>
                                                <option <?php if ($channel == '') { ?> selected <?php } ?>  value="">All</option>
                                                <option <?php if ($channel == 'shopify') { ?> selected <?php } ?> value="shopify">Shopify</option>
                                                <option <?php if ($channel == 'woocommerce') { ?> selected <?php } ?> value="woocommerce">Woocommerce</option>
                                                <option <?php if ($channel == 'kartrocket') { ?> selected <?php } ?> value="kartrocket">Kartrocket</option>
                                                <option <?php if ($channel == 'magento2') { ?> selected <?php } ?> value="magento2">Magento 2</option>
                                                <option <?php if ($channel == 'storehippo') { ?> selected <?php } ?> value="storehippo">Storehippo</option>
                                            </select>
                                        </div>
										<div class="form-group col-sm-4" style="margin-top:2px;">
                                            <label for="email">Auto Fullfilll:</label>
                                            <select name="filter[auto_fulfill]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $auto_fulfill = '';
                                                if (!empty($filter['auto_fulfill']))
                                                    $auto_fulfill = $filter['auto_fulfill'];
                                                ?>
                                                <option <?php if ($auto_fulfill == '') { ?> selected <?php } ?>  value="">All</option>
                                                <option <?php if ($auto_fulfill == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
                                                <option <?php if ($auto_fulfill == 'no') { ?> selected <?php } ?> value="no">No</option>
                                            </select>
                                        </div>
										<div class="form-group col-sm-4" style="margin-top:2px;">
                                            <label for="email">Auto Cancel:</label>
                                            <select name="filter[auto_cancel]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $auto_cancel = '';
                                                if (!empty($filter['auto_cancel']))
                                                    $auto_cancel = $filter['auto_cancel'];
                                                ?>
                                                <option <?php if ($auto_cancel == '') { ?> selected <?php } ?>  value="">All</option>
                                                <option <?php if ($auto_cancel == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
                                                <option <?php if ($auto_cancel == 'no') { ?> selected <?php } ?> value="no">No</option>
                                            </select>
                                        </div>
										<div class="form-group col-sm-4" style="margin-top:2px;">
                                            <label for="email">Auto Paid Mark:</label>
                                            <select name="filter[auto_cod_paid]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $auto_cod_paid = '';
                                                if (!empty($filter['auto_cod_paid']))
                                                    $auto_cod_paid = $filter['auto_cod_paid'];
                                                ?>
                                                <option <?php if ($auto_cod_paid == '') { ?> selected <?php } ?>  value="">All</option>
                                                <option <?php if ($auto_cod_paid == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
                                                <option <?php if ($auto_cod_paid == 'no') { ?> selected <?php } ?> value="no">No</option>
                                            </select>
                                        </div>
										<div class="form-group col-sm-4" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/channels/all'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
									</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
				
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
							<tr>
                                <th>User Name</th>
                                <th>Company Name</th>
                                <th>Channel Name</th>
                                <th style="width: 15%;">Store Name</th>
                                <th style="width: 15%;">Website URL</th>
                                <th>Auto Fullfilll</th>
                                <th>Auto Cancel</th>
                                <th>Auto Paid Mark</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($channels)) {
                                foreach ($channels as $channel) {
									?>
                                    <tr>
                                        <td><a target="_blank;" href="<?php echo base_url('admin/users/viewuser/'); ?><?php echo $channel->userid; ?>" style="color: #004080;font-weight:bold;"><?= ucfirst($channel->fname . ' ' . $channel->lname); ?></a></td>
                                        <td><?= ucfirst($channel->company_name); ?></td>
                                        <td><?= ucfirst($channel->channel); ?></td>
                                        <td><?= ucfirst($channel->channel_name); ?></td>
                                        <td><a href="<?php echo prep_url($channel->api_field_1);?>" target="_blank;"><?= $channel->api_field_1; ?></a></td>
                                        <td><?= ucfirst($channel->auto_fulfill =='1')? 'Yes' : 'No'; ?></td>
                                        <td><?= ucfirst($channel->auto_cancel=='1')? 'Yes' : 'No'; ?></td>
                                        <td><?= ucfirst($channel->auto_cod_paid=='1')? 'Yes' : 'No'; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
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
                            <?php if (isset($pagination)) { ?> <?php echo $pagination ?> <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>