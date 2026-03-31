<form method="post" action="<?= current_url(); ?>">
    <div class="row" id="filter_row">
        <div class="col-sm-3">
            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
            <input type="hidden" autocomplete="off" id="date-min" name="start_date" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max" name="end_date" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>
        <div class="form-group col-sm-3">
            <select name="seller_id" class="form-control postName form-control-sm" style="width: 100% !important;">
                <option value="">Select Seller</option>
                <?php
                // foreach ($users as $values) {
                //     $sellerid = '';
                //     if (!empty($filter['seller_id']))
                //         $sellerid = $filter['seller_id'];
                ?>
                    <!-- <option <?php if ($sellerid == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option> -->
                <?php
                //}
                ?>
                <option value="<?= !empty($filter['seller_id']) ? $filter['seller_id'] : '' ?>"> <?= !empty($seller_name) ? $seller_name : '' ?> </option>
                
            </select>
        </div>
        <div class="form-group col-sm-2">
            <select name="report_type" class="form-control" style="width: 100% !important;">
                <option value="consolidated">Consolidated</option>
                <option value="detailed">Detailed</option>
            </select>
        </div>
        <div class="col-sm-3">
            <button type="submit" class="btn btn-sm btn-outline-success" style="height: 33px;width: 72px;">Export</button>
            <a href="<?= base_url('admin/billing/v/consolidated_wallet'); ?>" class="btn btn-sm btn-outline-primary" style="height: 33px;width: 72px;">Clear</a>
        </div>
    </div>
</form>