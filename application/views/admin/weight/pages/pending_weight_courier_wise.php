<div class="table-responsive">
    <table class="table table-hover table-sm table-bordered">
        <thead>
            <tr>
                <th>Courier Name</th>
                <th>Pending Weight Count</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>

            <?php
            if (!empty($courier_wise)) {
                foreach ($courier_wise as $c_w) {
                    $url =
                        array(
                            'filter' => array(
                                'start_date' =>$filter['start_date'],
                                'end_date' =>$filter['end_date'],
                                'courier_id' =>$c_w->courier_id,
                                'weight_uploaded' =>'no',
                                'ship_status_not_in' => array('booked', 'new', 'cancelled', 'pending pickup')
                            )
                        );
            ?>
                    <tr>
                        <td><?= ucwords($c_w->courier_name); ?></td>
                        <td><?= $c_w->total_count; ?></td>
                        <td>
                            <a href="admin/shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                            <!-- <a href="admin/shipping/exportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a> -->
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