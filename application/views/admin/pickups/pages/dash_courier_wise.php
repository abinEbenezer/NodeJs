<div class="table-responsive">
    <table class="table table-hover table-sm table-bordered">
        <thead>
            <tr>
                <th>Courier Name</th>
                <th>Pending Pickup Count</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>

            <?php
            if (!empty($courier_wise)) {
                foreach ($courier_wise as $c_id =>  $c_w) {
                    $total_count = array_sum(array_column($c_w, 'total_count'));
                    $url =
                        array(
                            'filter' => array(
                                'start_date' => $filter['start_date'],
                                'end_date' => $filter['end_date'],
                                'courier_id' => $c_id,
                                'ship_status' => 'pending pickup'
                            )
                        );
            ?>
                    <tr>
                        <td><?= ucwords($c_w[0]->courier_name); ?></td>
                        <td><?= $total_count; ?></td>
                        <td>
                            <?php
                             if($view_user=='dash'){
                                $url_d="admin/shipping/all"; 
                                $export="admin/shipping/exportCSV"; 
                                }elseif($view_user=='dash_franchise'){
                                    $url_d="admin/franchies_shipping/all"; 
                                    $export="admin/franchies_shipping/exportCSV"; 
                                }
                                elseif($view_user=='dash_rsc'){
                                    $url_d="admin/franchise_shipping_rsc/all"; 
                                $export="admin/franchise_shipping_rsc/exportCSV"; 
                                }
                                ?>

                            <a href="<?=  $url_d ?>?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                            <a href="<?= $export ?>?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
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