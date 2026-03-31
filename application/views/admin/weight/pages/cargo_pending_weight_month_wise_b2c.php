<div class="table-responsive">
    <table class="table table-hover table-sm table-bordered">

        <thead>
            <tr>
                <th>Month</th>
                <th>Pending Weight Upload</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>

            <?php

            if (!empty($month_wise_b2c)) {
                foreach ($month_wise_b2c as $m_w) {
                    $start_date = strtotime(date("Y-m-d", strtotime($m_w->shipment_date)) . ", first day of this month");
                    $end_date = strtotime(date("Y-m-d", strtotime($m_w->shipment_date)) . ", last day of this month");
                    $url =
                        array(
                            'filter' => array(
                                'start_date' => date("Y-m-d",$start_date),
                                'end_date' => date("Y-m-d",$end_date),
                                'weight_uploaded' => 'no',
                                'ship_status_not_in' => array('booked', 'new', 'cancelled', 'pending pickup')
                            )
                        );
                        //pr($url);die;
            ?>
                    <tr>
                        <td><?= $m_w->shipment_date; ?></td>
                        <td><?= $m_w->total_count; ?></td>
                        <td>
                            <?php if($is_rsc=='yes'){
                                ?>
                <a href="admin/franchise_shipping_rsc/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>

                        <?php
                            }else{
                                        ?>

<a href="admin/franchies_shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                          
<?php
                            }
                            ?>
                             <!-- <a href="admin/shipping/exportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a> -->
                        </td>
                    </tr>
                <?php
                }
                ?>

            <?php
            } else {
            ?>
                <tr>
                    <td colspan="3" class="text-center">No Records Found</td>
                </tr>
            <?php } ?>

        </tbody>
    </table>
</div>