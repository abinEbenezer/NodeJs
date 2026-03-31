<div class="row  m-t-10 m-b-10">
    <div class="col-sm-12 text-right">
        <button type="button" class="btn btn-default show_hide_filter btn-sm" <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
        <button type="button" class="btn btn-default show_hide_filter btn-sm" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i></button>
    </div>
</div>
<form method="get" action="<?= base_url('admin/remittance/reports/receipt_history') ?>">
    <div class="row" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>>
        <div class="col-sm-12">
            <div class="form-row">
                <div class="form-group col-sm-4">
                    <label>Carrier</label>
                    <select   name="filter[courier_id]" class="form-control js-select2" style="width: 100% !important;">
                        <option value="" selected="">Please Select</option>
                        <?php
                        $courier_id = '';
                        if (!empty($filter['courier_id']))
                            $courier_id = $filter['courier_id'];
                        
                        if (!empty($couriers))
                            foreach ($couriers as $courier) {
                                ?>
                                <option <?php if ($courier_id == $courier->id) { ?> selected="" <?php } ?> value="<?= $courier->id ?>"><?= ucwords($courier->name); ?></option>
                            <?php } ?>

                    </select>
                </div>
                <div class="form-group col-sm-4" style="margin-top:2px;">
                    <label for="email">UTR No:</label>
                    <input type="text" name="filter[utr_no]" value="<?= !empty($filter['utr_no']) ? $filter['utr_no'] : '' ?>"class="form-control" placeholder="Search by UTR No.">
                </div>
                
                <div class="form-group col-sm-4" style="margin-top:32px;">
                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                    <a href="<?= current_url(); ?>" class="btn btn-sm btn-default">Clear</a>
                </div>
            </div>

        </div>
    </div>
</form>
<style>
    .table-sm th
    {
        text-align: center !important;
    }
    .table-sm td
    {
        text-align: center !important;
    }
</style>
<div class="row m-t-10">
    <!--<div class="col-sm-10">
    </div>
    <div class="col-sm-2 text-right">
            <button type="button" class="btn btn-default show_hide_filter" <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
            <button type="button" class="btn btn-default show_hide_filter" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i></button>
    </div>-->
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Receipt ID</th>
                    <th>Carrier</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>UTR No.</th>
                    <th>Download</th>
                    <th>Report</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($history)) {
                    $i = 1;
                    foreach ($history as $hist) {
                        ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= date('Y-m-d', $hist->created); ?></td>
                            <td><?= $hist->id; ?></td>
                            <td><?= ucwords($hist->courier_name); ?></td>
                            <td><?= $hist->amount; ?></td>
                            <td><?= date('M d, Y', $hist->payment_date); ?></td>
                            <td><?= $hist->utr_number; ?></td>
                            <td><a href="assets/cod_receipts/<?= $hist->file_name ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>
                            <td><a href="admin/remittance/receipt/<?= $hist->id; ?>/awb" class="btn btn-sm btn-outline-primary">Details</a></td>
                        </tr>
                        <?php
                        $i++;
                    }
                }
                ?>

            </tbody>
        </table>
    </div>    
</div>

<div class="row">
    <div class="col-sm-12 col-md-6">
        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
    </div>
    <div class="col-sm-12 col-md-6">
        <ul class="pagination" style="float: right;
            margin-right: 0px;">
            <?php if (isset($pagination)) { ?>
                <?php echo $pagination ?>
            <?php } ?>
        </ul>
    </div>
</div>