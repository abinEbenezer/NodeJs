<style>
    .dataTables_filter {
        display: none;
        width: 50%;
        float: right;
        text-align: right;
    }

    .dataTables_paginate {
        float: right;
        text-align: right;
    }
</style>
<div class="row m-t-10 action_row_default">

    <div class="col-sm-12">
        <form method="get" action="<?= base_url('admin/franchise_rsc_reports/v/load_distribution') ?>">
            <div class="row" id="filter_row">
                <div class="col-sm-3">
                <label class="font-secondary">Select Date</label>
                    <div class="row">
                        <div class="col-sm-12">
                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2">
                <label class="font-secondary">Select comparison</label>
                    <?php
                    $comparison = array(
                        'daily' => 'Daily',
                        'weekly' => 'Weekly',
                        'monthly' => 'Monthly',
                    );
                    $js = "class='form-control' required";
                    echo form_dropdown("filter[comparison]", $comparison, $filter['comparison'], $js);
                    ?>

                </div>
                <div class="form-group col-sm-2" style="margin-top:2px;">
                    <label class="font-secondary">Account Manager</label>
                    <select name="filter[manager_id]" class="form-control js-select2" style="width: 100% !important;">
                        <option value="">Select Manager</option>
                        <?php foreach ($admin_users as $a_user)
                        {
                            $manager_id = '';
                            if (!empty($filter['manager_id']))
                            $manager_id = $filter['manager_id'];    
                            ?>
                            <option <?php if ($manager_id == $a_user->id) { ?> selected <?php } ?> value="<?php echo $a_user->id; ?>"><?php echo ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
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
				<div class="col-sm-2" style="margin-top:32px;">
                    <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                    <a href="<?= base_url('admin/franchise_rsc_reports/v/load_distribution'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
                </div>

            </div>
        </form>
    </div>


    
</div>


<div class="row m-t-10">
    <div class="col-md-12">
        <div class="table-responsive">
            <?php
            switch ($filter['comparison']) {
                case 'daily':
                    include 'load_dist_daily.php';
                    break;
                case 'weekly':
                    include 'load_dist_weekly.php';
                    break;
                case 'monthly':
                    include 'load_dist_monthly.php';
                    break;
            }
            ?>
        </div>



    </div>
</div>