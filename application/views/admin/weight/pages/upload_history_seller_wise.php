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
        <form method="get" action="<?= base_url('admin/weight/v/upload_history') ?>">
            <div class="row" id="filter_row">
                <div class="col-sm-3">
                    <div class="row">
                        <div class="col-sm-12">
                            <label for="email">From Date:</label>
                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                        </div>
                    </div>
                </div>
                <div class="form-group col-sm-3">
                    <label class="font-secondary">Multiple Seller Name </label>
                    <select name="filter[seller_id][]" multiple class="allsellername form-control" style="width: 100% !important;">                                          
                            <?php
                            if(!empty($seller_name))
                            {
                                foreach ($seller_name as $values)
                                {
                            ?>
                                <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                                <?php
                                }
                            }
                            ?>
                    </select>
                </div>
                <div class="form-group col-sm-3">
                    <label class="font-secondary">Company Type </label>
                    <select name="filter[company_type]" class="form-control js-select2" style="width: 100% !important;">
                        <option value="">All</option>
                        <?php
                        $users_done = '';
                        if (!empty($filter['company_type']))
                            $users_done = $filter['company_type'];
                        ?>
                        <!-- <option <?php if ($users_done == "ecom") { ?> selected <?php } ?> value="ecom">Ecom</option> -->
                        <option <?php if ($users_done == "franchise") { ?> selected <?php } ?> value="franchise">Franchise</option>
                        <option <?php if ($users_done == "is_rsc_franchise") { ?> selected <?php } ?> value="is_rsc_franchise">Is Rsc Franchise</option>
                    </select>
                </div>
                <div class="col-sm-3" style="margin-top:32px;">
                    <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                    <a href="<?= base_url('admin/weight/v/upload_history'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
                </div>

            </div>
        </form>
    </div>
</div>
<form id="apply_weight_by_user_ids">
    <input type="hidden" name="start_date" value="<?= $filter['start_date'] ?>">
    <input type="hidden" name="end_date" value="<?= $filter['end_date'] ?>">

    <div class="row p-t-10 m-t-10  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
        <div class="col-sm-12">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                </div>
                <div class="input-group-append">
                    <?php if (in_array('weight_apply', $user_details->permissions)) { ?>
                        <button type="submit" class="btn btn-outline-dark"><i class="mdi mdi-weight"></i> Apply Weight</button>
                    <?php } ?>
                </div>

            </div>
        </div>
    </div>

    <div class="row  m-t-10">

        <div class="col-sm-12 table-responsive">
            <table class="table table-hover table-sm datatable table-bordered">
                <thead>
                    <tr>
                        <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                        <th>Seller Name</th>
                        <th>Company Type</th>
                        <th>Shipments Count</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $record) {
                    ?>
                            <tr>
                                <td><input value="<?= $record->user_id; ?>" type="checkbox" class="multiple_checkboxes" name="user_ids[]"></td>
                                <td><?= ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')'); ?></td>
                                <td><?= ucwords($record->is_franchise);?></td>
                                <td><?= $record->total_count; ?></td>
                                <td>
                                    <button type="button" data-seller-id="<?= $record->user_id ?>" class="btn btn-info btn-sm view_weight_awb_list">View AWB</button>
                                    <?php
                                    $url =
                                        array(
                                            'filter' => array(
                                                'start_date' => $filter['start_date'],
                                                'end_date' => $filter['end_date'],
                                                'seller_id' => $record->user_id,
                                            )
                                        );
                                    ?>
                                    <a href="admin/weight/sellerAWBexportCSV?<?= http_build_query($url) ?>" class="btn btn-outline-info btn-sm"><i class="mdi mdi-download"></i></button>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>

    </div>
</form>



<div class="modal fade view_awb_list" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="seller_awb_list_modal">

        </div>
    </div>
</div>
<script>
    $("#apply_weight_by_user_ids").submit(function(event) {
        event.preventDefault();
        if (!confirm("Are you sure?"))
            return;
        $.ajax({
            url: 'admin/weight/apply_user_id_weight',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.view_weight_awb_list').on('click', function(event) {
        event.preventDefault();
        var seller_id = $(this).attr('data-seller-id');
        $.ajax({
            url: 'admin/weight/seller_awb_list/',
            type: "POST",
            data: {
                user_id: seller_id,
                start_date: '<?= $filter['start_date']; ?>',
                end_date: '<?= $filter['end_date']; ?>',
            },
            cache: false,
            success: function(data) {
                $('#seller_awb_list_modal').html(data);
                $('.view_awb_list').modal('show');
            }
        });
    });
</script>