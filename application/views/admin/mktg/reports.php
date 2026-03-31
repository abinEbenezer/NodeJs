<form method="post" action="<?= base_url() ?>admin/mktg/v/reports">
    <div class="row m-t-15">

        <div class="col-sm-2">
            <label for="email">Date</label>
            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12 form-control-sm">
            <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
        </div>
        <div class="form-group col-sm-2">
            <label for="email">AD ID(s)</label>
            <input type="text" autocomplete="off" name="filter[ad_id]" value="<?= !empty($filter['ad_id']) ? $filter['ad_id'] : '' ?>" class="form-control form-control-sm" placeholder="Separated by comma">
        </div>
        <div class="form-group col-sm-2">
            <label for="email">Store Name</label>
            <input type="text" autocomplete="off" name="filter[store_name]" value="<?= !empty($filter['store_name']) ? $filter['store_name'] : '' ?>" class="form-control form-control-sm" placeholder="Separated by comma">
        </div>
        <div class="form-group col-sm-2">
            <label for="email">Campaign Name</label>
            <input type="text" autocomplete="off" name="filter[campaign_name]" value="<?= !empty($filter['campaign_name']) ? $filter['campaign_name'] : '' ?>" class="form-control form-control-sm" placeholder="Separated by comma">
        </div>
        <div class="form-group col-sm-2">
            <label for="email">SKU</label>
            <input type="text" autocomplete="off" name="filter[sku]" value="<?= !empty($filter['sku']) ? $filter['sku'] : '' ?>" class="form-control form-control-sm" placeholder="Separated by comma">
        </div>
        <div class="col-sm-2">
        </div>
        <div class="col-sm-2">
            <label for="email">Report Type:</label>
            <select name="filter[report_type]" class="form-control form-control-sm">
                <option value="date_wise">Date Wise Report</option>
                <option value="sku_wise">SKU Wise Report</option>
            </select>
        </div>
        <div class=" m-t-30 col-sm-2">
            <button type="submit" class="btn btn-sm btn-primary">Download</button>
            <a href="<?= base_url() ?>admin/mktg/v/reports" class="btn btn-sm btn-default">Clear</a>
        </div>



    </div>
</form>
