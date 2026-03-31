<?php if (in_array('stuck_shipments', $user_details->permissions)) { ?>
    <?php
    $courier_list = array();
    foreach ($couriers as $courier) {
        $courier_list[$courier->id] = $courier;
    }
    ?>
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12 bg-info text-white p-t-10 m-b-10">
                    <p><b>Shipments which have no movement in last 3 days</b></p>
                </div>

                <div class="col-sm-6">
                    <h4 class="border-bottom p-b-10 m-t-10">Total shipments: <b><?= array_sum(array_column($stucks, 'total')); ?></b></h4>
                    <div class="table-responsive m-t-20">
                        <table class="table table-hover table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Courier</th>
                                    <th>Total Count</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($stucks)) {
                                    foreach ($stucks as $single) {
                                        $url =
                                            array(
                                                'filter' => array(
                                                    'start_date' => '2019-10-01',
                                                    'end_date' => date('Y-m-d', strtotime('tomorrow midnight') - 1),
                                                    'ship_status_in' => array(
                                                        'in transit',
                                                        'out for delivery',
                                                        'exception',
                                                    ),
                                                    'stuck' => 'yes',
                                                    'courier_id' => $single->courier_id
                                                )
                                            );
                                ?>
                                        <tr>
                                            <td><?= array_key_exists($single->courier_id, $courier_list) ? ucwords($courier_list[$single->courier_id]->name) : 'N/A'; ?></td>
                                            <td><?= $single->total; ?></td>
                                            <td><a href="admin/shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                                                <a href="admin/shipping/exportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>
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
                <div class="col-sm-6">

                </div>
            </div>
        </div>

    </div>
<?php } ?>