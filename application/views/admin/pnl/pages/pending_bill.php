<div class="row m-t-20">
    <div class="col-sm-12">
        <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                        <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                        <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="col-sm-12">

        <div class="table-responsive">
            <table class="table table-hover table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Courier Name</th>
                        <th>Pending Weight Count</th>
                        <th>
                            <?php
                            $url =
                                array(
                                    'filter' => array(
                                        'start_date' => $filter['start_date'],
                                        'end_date' => $filter['end_date'],
                                        'courier_billed' => 'no',
                                        'ship_status_not_in' => array('booked', 'new', 'cancelled', 'pending pickup')
                                    )
                                );
                            ?>

                            <a href="admin/shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View All</a>
                            <a href="admin/shipping/exportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>

                        </th>

                    </tr>
                </thead>
                <tbody>

                    <?php
                    if (!empty($courier_wise)) {
                        foreach ($courier_wise as $c_w) {
                            $url =
                                array(
                                    'filter' => array(
                                        'start_date' => $filter['start_date'],
                                        'end_date' => $filter['end_date'],
                                        'courier_id' => $c_w->courier_id,
                                        'courier_billed' => 'no',
                                        'ship_status_not_in' => array('booked', 'new', 'cancelled', 'pending pickup')
                                    )
                                );
                    ?>
                            <tr>
                                <td><?= ucwords($c_w->courier_name); ?></td>
                                <td><?= $c_w->total_count; ?></td>
                                <td>
                                    <a href="admin/shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                                    <a href="admin/shipping/exportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="3" class="text-center">No Records Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>
<script>
    $(document).ready(function() {
        dateRangeFunction = function() {
            $('.date_filter_form').submit();
        }
    });
</script>