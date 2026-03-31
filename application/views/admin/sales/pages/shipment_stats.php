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
<div class="row">
    <div class="col-sm-12">
        <form method="get" action="<?= current_url(); ?>">
            <div class="row m-b-10" id="filter_row">
                <div class="col-sm-12">
                    <div class="row m-b-10">
                        <div class="col-sm-3">
                            <div class="row">
                                <div class="col-sm-12">
                                    <label for="email">Date Range:</label>
                                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                </div>
                            </div>
                        </div>


                        <div class="form-group col-sm-3" style="margin-top:2px;">
                            <label class="font-secondary">Sales Manager </label>
                            <select name="filter[sales_manager_id]" class="form-control js-select2" style="width: 100% !important;">
                                <option value="">Select Sales Manager</option>
                                <?php foreach ($admin_users as $a_user) {
                                     if($manager_id!=$a_user->id){
                                ?>
                                    <option value="<?= $a_user->id; ?>" <?php if (!empty($filter['sales_manager_id']) && $filter['sales_manager_id'] == $a_user->id) { ?> selected="" <?php } ?>><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
                                <?php }
                                }
                                ?>

                            </select>
                        </div>
                        <div class="col-sm-2" style="margin-top:27px;">
                            <button type="submit" class="btn btn-sm btn-success">Apply</button>
                            <a href="<?= base_url('admin/sales/v/shipment_stats'); ?>" class="btn btn-sm btn-primary">Clear</a>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="row  m-t-10">
    <div class="col-sm-12 table-responsive">
        <table class="table table-hover table-sm datatable">
            <thead>
                <tr>
                    <th>Seller Name</th>
                    <th>Sales Manager</th>
                    <?php
                    $loop_date = $filter['end_date'];
                    while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime($filter['start_date']))) {
                        echo "<th class=' row-fixed text-center' >" . date('F Y', strtotime($loop_date)) . "</th>";
                        $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                    }

                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_sum = array();
                foreach ($records as $record) { ?>
                    <tr>
                        <th><?= ucwords($record->company_name) ?> (<?= ucwords($record->fname . ' ' . $record->lname) ?>) <a target="_blank" href="admin/users/viewuser/<?= $record->user_id; ?>"><i class="mdi mdi-link-variant"></i></a></th>
                        <th><?= ucwords($record->sales_manager) ?></th>
                        <?php
                        $loop_date = $filter['end_date'];
                        while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime($filter['start_date']))) {
                            $month = strtolower(date('Y-m', strtotime($loop_date)));
                            echo '<th class="text-center">';
                            echo $total_sum[$month][] =  (isset($record->{$month})) ?  $record->{$month}->total_shipments : '0';
                            echo '</th>';
                            $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                        }
                        ?>


                    </tr>
                <?php } ?>
                <tr>
                    <th colspan="2">Total Count</th>
                    <?php
                    $loop_date = $filter['end_date'];
                    while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime($filter['start_date']))) {
                        $month = strtolower(date('Y-m', strtotime($loop_date)));
                        echo '<th class="text-center">';
                        echo (isset($total_sum[$month])) ? array_sum($total_sum[$month]) : '0';
                        echo '</th>';
                        $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                    }
                    ?>
                </tr>
            </tbody>
        </table>
    </div>
</div>