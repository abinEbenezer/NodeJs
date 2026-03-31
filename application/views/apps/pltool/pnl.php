<form method="get" action="<?= base_url('apps/pltool/v/pnl'); ?>">
    <div class="row">
        <div class="col-sm-3">

            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12 form-control-sm">
            <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>

        <div class="col-sm-3">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('apps/pltool/v/pnl'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
    </div>
</form>

<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>

                        <th>SKU</th>
                        <th>Product Name</th>
                        <th>Total Orders</th>
                        <th>Total Shipped</th>
                        <th>Qty Shipped</th>
                        <th>Media Cost</th>
                        <th>Shipping Cost</th>
                        <th>Per Product Cost</th>
                        <th>Shipped Product Cost</th>
                        <th>Delivered Count</th>
                        <th>Delivered Value</th>
                        <th>Delivered Product Cost</th>
                        <th>Gross Profit</th>
                        <th>Profit per Product</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($reports)) {
                        foreach ($reports as $report) {
                            ?>
                            <tr>
                                <td><?= strtoupper($report->product_sku); ?></td>
                                <td><?= ucwords($report->product_name); ?></td>
                                <td><?= $report->total_orders; ?></td>
                                <td><?= $report->total_shipments; ?></td>
                                <td><?= $report->qty_shipped; ?></td>
                                <td><?= $medis_spends = (!empty($sku_spends[$report->product_sku]) ? $sku_spends[$report->product_sku]->amount : '0') ?></td>
                                <td><?= round($report->shipment_fees); ?></td>
                                <td><?= $product_cost = round($report->product_cost) ?></td>
                                <td><?= $shipped_product_cost = round($report->qty_shipped * $product_cost) ?></td>
                                <td><?= $report->total_delivered; ?></td>
                                <td><?= round($report->delivered_value); ?></td>
                                <td><?= $delivered_product_cost = round($report->total_delivered * $product_cost) ?></td>
                                <td><?= $gross_profit = round($report->delivered_value - ($report->shipment_fees + $medis_spends + $delivered_product_cost)) ?></td>
                                <td><?= ($report->total_delivered > 0) ? round($gross_profit / $report->total_delivered) : '0' ?></td>

                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="14" class="text-center">No Records Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

