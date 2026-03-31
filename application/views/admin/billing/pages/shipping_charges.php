<form method="get" action="<?= base_url('admin/billing/v/shipping_charges') ?>">
    <div class="row" id="filter_row">
        <div class="col-sm-3">
        
            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>
        <div class="form-group col-sm-3">
            <select name="filter[seller_id][]" multiple class="postName form-control" style="width: 100% !important;">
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
        <div class="col-sm-2">
       
            <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="AWB Separated by comma">
        </div>

        <div class="col-sm-2">
               
                <select name="filter[users]" class="form-control js-select2" style="width: 100% !important;">
                    <?php
                    $users_done = '';
                    if (!empty($filter['users']))
                        $users_done = $filter['users'];
                    ?>
                    <option <?php if ($users_done == '') { ?> selected <?php } ?> value="">Select Company Type</option>
                    <!-- <option <?php if ($users_done == 'no') { ?> selected <?php } ?> value="no">Ecom</option> -->
                    <option <?php if ($users_done == 'yes') { ?> selected <?php } ?> value="yes">Franchise</option>
                    <option <?php if ($users_done == 'rsc') { ?> selected <?php } ?> value="rsc">Rsc</option>
                    <option <?php if ($users_done == '1') { ?> selected <?php } ?> value="1">FBA</option>
                </select>
            </div>
            
        <div class="col-sm-2">
            <button type="submit" class="btn btn-sm btn-outline-success" style="height: 33px;width: 72px;">Apply</button>
            <a href="<?= base_url('admin/billing/v/shipping_charges'); ?>" class="btn btn-sm btn-outline-primary" style="height: 33px;width: 72px;">Clear</a>
        </div>


    </div>
</form>

<div class="table-responsive" style="margin-top: 20px;">
    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>Shipment Created</th>
                <th>Company Name</th>
                <th>Courier</th>
                <th>AWB Number</th>
                <th>Status</th>
                <th>Freight Charges(&#8377;)</th>
                <th>COD Charges(&#8377;)</th>
                <th>Entered Wgt(kg)</th>
                <th>Applied Wgt(kg)</th>
                <th>Extra Wgt Charges(&#8377;)</th>
                <th>RTO Charges</th>
                <th>COD Charge Reversed</th>
                <th>RTO Extra Wgt Charges</th>
                <th>Total Charges</th>
                <th>Courier Billed</th>
                <th>P/L</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($history)) {
                $i = 1;
                foreach ($history as $his) {
                    if ($his->order_type == 'cargo')
                        $his->package_weight = $his->calculated_weight;
            ?>
                    <tr>
                        <td><?= (!empty($his->shipping_created)) ? date('M d, Y', $his->shipping_created) : ''; ?></td>
                        <td><?= ucwords($his->company_name); ?></td>
                        <td><?= ucwords($his->courier_name); ?></td>
                        <td><a class="text-info" target="blank" href="admin/shipping/all?filter[awb_no]=<?= $his->awb_number; ?>"><?= $his->awb_number; ?></a></td>
                        <td><?= strtoupper($his->ship_status); ?></td>
                        <td><?= $his->courier_fees; ?></td>
                        <td><?= $his->cod_fees; ?></td>
                        <td><?= !empty($his->package_weight) ? round($his->package_weight / 1000, 1) : '0.5'; ?></td>
                        <td><?= ($his->charged_weight > $his->package_weight) ? round($his->charged_weight / 1000, 1) : '-'; ?></td>
                        <td>
                            <?= ($his->extra_weight_charges > 0) ? round($his->extra_weight_charges, 2) : '-'; ?>
                        </td>
                        <td><?= ($his->rto_charges > 0) ? round($his->rto_charges, 2) : '-'; ?></td>
                        <td><?= ($his->cod_reverse_amount > 0) ? '-' . round($his->cod_reverse_amount, 2) : '-'; ?></td>
                        <td><?= ($his->rto_extra_weight_charges > 0) ? round($his->rto_extra_weight_charges, 2) : '-'; ?></td>

                        <td><?php
                            $total = (($his->courier_fees > 0) ? round($his->courier_fees, 2) : '0') + (($his->cod_fees > 0) ? round($his->cod_fees, 2) : '0') + (($his->extra_weight_charges > 0) ? round($his->extra_weight_charges, 2) : '0') + (($his->rto_charges > 0) ? round($his->rto_charges, 2) : '0') + (($his->rto_extra_weight_charges > 0) ? round($his->rto_extra_weight_charges, 2) : '0') - (($his->cod_reverse_amount > 0) ? round($his->cod_reverse_amount, 2) : '0');
                            echo round($total, 2);
                            ?></td>
                        <td><?= $his->courier_billed ?></td>
                        <td><?= ($his->courier_billed > 0) ? round($total - $his->courier_billed, 2) : '0'; ?></td>


                    </tr>
                <?php
                    $i++;
                }
            } else {
                ?>
                <tr>
                    <td colspan="15" class="text-center">No Records Found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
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