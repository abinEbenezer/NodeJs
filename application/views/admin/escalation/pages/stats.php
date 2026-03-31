<div class="row m-t-40 ">

    <div class="col-sm-4">
        <p><b>Escalation TAT:</b></p>
        <ul class="list-unstyled">
            <li class=>Billing: <b>3 Days</b></li>
            <li>Pickups: <b>24 Hrs</b></li>
            <li>Weight: <b>14 Days</b></li>
            <li>Tech: <b>24 Hrs</b></li>
            <li>RCB : <b>30 Minutes</b></li>
            <li>Shipments:
                <ul>
                    <li>Re-attempt : <b>3 Days</b></li>
                    <li>Re-attempt Fake Remarks : <b>2 Days</b></li>
                    <li>Urgent Delivery : <b>3 Days</b></li>
                    <li>RTO Instructions : <b>24 Hrs</b></li>
                    <li>Stuck In Transit : <b>4 Days</b> (Also depends on situation)</li>
                    <li>Status Mismatch : <b>2 Days</b></li>
                    <li>Hold Shipment : <b>3 Days</b></li>
                    <li>Freight Charges Reversal : <b>3 Days</b></li>
                    <li>Lost or Damaged : <b>10 Days</b></li>
                    <li>Self Collect - Branch Address Required : <b>24 Hrs</b></li>
                    <li>Change Payment Type : <b>24 Hrs</b></li>
                    <li>Proof of Delivery : <b>3 Days</b></li>
                    <li>Others : <b>3 Days</b></li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="col-sm-8">

        <div class="table-responsive">
            <table class="table table-sm table-bordered font-weight-bold">

                <thead>
                    <tr>
                        <th>Escalation Type</th>
                        <th>0-3 Days</th>
                        <th>4-5 Days</th>
                        <th>6-10 Days</th>
                        <th>10+</th>
                        <th>TAT Breached</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $url = array(
                        'filter' => array(
                            'start_date' => date('Y-m-d', strtotime('- 3 days midnight')),
                            'end_date' => date('Y-m-d'),
                            'status_not_in' => array(
                                'pending from seller',
                                'closed',
                                'deleted',
                                'cancelled'
                            )
                        )
                    );
                    ?>
                    <?php if (!empty($stats)) {
                        foreach ($stats as $stat) {
                            pr($stat->escalation_type);die;
                    ?>
                            <tr>
                                <td>
                                    <span class="float-left">
                                        <?= ucwords($stat->escalation_type) ?>
                                    </span>
                                    <span class="float-right">
                                        <a data-expand-type="<?= str_replace(' ', '_', $stat->escalation_type) ?>" class="extend_am_shipment_esc text-info" href="#"> <i class="mdi mdi-account"></i> </a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $stat->less_than_3; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php
                                        $url['filter']['manager_id_in'] =  '';
                                        $url['filter']['start_date'] = date('Y-m-d', strtotime('- 3 days midnight'));
                                        $url['filter']['end_date'] = date('Y-m-d');
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $stat->less_than_5; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php
                                        $url['filter']['start_date'] = date('Y-m-d', strtotime('- 5 days midnight'));
                                        $url['filter']['end_date'] = date('Y-m-d', strtotime('- 4 days'));
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $stat->less_than_10; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php
                                        $url['filter']['start_date'] = date('Y-m-d', strtotime('- 10 days midnight'));
                                        $url['filter']['end_date'] = date('Y-m-d', strtotime('- 6 days'));
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $stat->more_than_10; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php
                                        $url['filter']['start_date'] = '2019-10-01';
                                        $url['filter']['end_date'] = date('Y-m-d', strtotime('- 11 days'));
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                    </span>
                                </td>
                                <td>

                                    <?= $stat->tat_breached; ?>

                                </td>
                            </tr>
                            <?php
                            if (isset($am_escalation_stats->{$stat->escalation_type})) {
                                foreach ($am_escalation_stats->{$stat->escalation_type} as $c_s) {
                            ?>
                                    <tr class=" courier_esc_row am_shipment_esc_<?= str_replace(' ', '_', $stat->escalation_type) ?>" style="display:none;">
                                        <td class="text-center">
                                            <?= ucwords($c_s->am_fname . ' ' . $c_s->am_lname); ?>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_3; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php
                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 3 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d');
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_5; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php
                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 5 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 4 days'));
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_10; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php
                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 10 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 6 days'));
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->more_than_10; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = '2019-10-01';
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 11 days'));
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/<?= $stat->escalation_type; ?>?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>

                                            <?= $c_s->tat_breached; ?>

                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>

                        <?php
                        }
                    } else { ?>
                        <tr>
                            <td class="text-center" colspan="6">No Records Found</td>
                        </tr>
                    <?php } ?>

                    <tr>
                        <td colspan="6 text-info" align="center"><b>Shipments</b></td>
                    </tr>

                    <?php if (!empty($shipment_stats)) {
                        foreach ($shipment_stats as $s_stat) {
                    ?>
                            <tr>
                                <td>
                                    <span class="float-left">
                                        <?= ucwords($s_stat->shipment_type) ?>
                                    </span>
                                    <span class="float-right">
                                        <a data-expand-type="<?= str_replace(' ', '_', $s_stat->shipment_type) ?>" class="extend_shipment_esc text-info" href="#"> <i class="mdi mdi-truck"></i></a> |
                                        <a data-expand-type="<?= str_replace(' ', '_', $s_stat->shipment_type) ?>" class="extend_am_shipment_esc text-info" href="#"> <i class="mdi mdi-account"></i> </a>
                                    </span>

                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $s_stat->less_than_3; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php
                                        unset($url['filter']['manager_id_in']);
                                        $url['filter']['start_date'] = date('Y-m-d', strtotime('- 3 days midnight'));
                                        $url['filter']['end_date'] = date('Y-m-d');
                                        $url['filter']['issue'] = $s_stat->shipment_type;
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $s_stat->less_than_5; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php

                                        $url['filter']['start_date'] = date('Y-m-d', strtotime('- 5 days midnight'));
                                        $url['filter']['end_date'] = date('Y-m-d', strtotime('- 4 days'));
                                        $url['filter']['issue'] = $s_stat->shipment_type;
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $s_stat->less_than_10; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php

                                        $url['filter']['start_date'] = date('Y-m-d', strtotime('- 10 days midnight'));
                                        $url['filter']['end_date'] = date('Y-m-d', strtotime('- 6 days'));
                                        $url['filter']['issue'] = $s_stat->shipment_type;
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                    </span>
                                </td>
                                <td>
                                    <span class="float-left">
                                        <?= $s_stat->more_than_10; ?>
                                    </span>
                                    <span class="float-right">
                                        <?php

                                        $url['filter']['start_date'] = '2019-10-01';
                                        $url['filter']['end_date'] = date('Y-m-d', strtotime('- 11 days'));
                                        $url['filter']['issue'] = $s_stat->shipment_type;
                                        ?>
                                        <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                    </span>
                                </td>
                                <td>

                                    <?= $s_stat->tat_breached; ?>

                                </td>
                            </tr>
                            <?php
                            if (isset($courier_stats->{$s_stat->shipment_type})) {
                                foreach ($courier_stats->{$s_stat->shipment_type} as $c_s) {
                            ?>
                                    <tr class=" courier_esc_row courier_esc_<?= str_replace(' ', '_', $s_stat->shipment_type) ?>" style="display:none;">
                                        <td class="text-center">
                                            <?= ucwords($c_s->courier_name) ?>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_3; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 3 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d');
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['courier_ids'] = array($c_s->courier_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_5; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 5 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 4 days'));
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['courier_ids'] = array($c_s->courier_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_10; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 10 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 6 days'));
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['courier_ids'] = array($c_s->courier_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->more_than_10; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = '2019-10-01';
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 11 days'));
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['courier_ids'] = array($c_s->courier_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>

                                            <?= $c_s->tat_breached; ?>

                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                            <?php
                            if (isset($am_shipment_stats->{$s_stat->shipment_type})) {
                                foreach ($am_shipment_stats->{$s_stat->shipment_type} as $c_s) {
                            ?>
                                    <tr class=" courier_esc_row am_shipment_esc_<?= str_replace(' ', '_', $s_stat->shipment_type) ?>" style="display:none;">
                                        <td class="text-center">
                                            <?= ucwords($c_s->am_fname . ' ' . $c_s->am_lname); ?>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_3; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php
                                                unset($url['filter']['courier_ids']);
                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 3 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d');
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_5; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 5 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 4 days'));
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->less_than_10; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = date('Y-m-d', strtotime('- 10 days midnight'));
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 6 days'));
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>
                                            <span class="float-left">
                                                <?= $c_s->more_than_10; ?>
                                            </span>
                                            <span class="float-right">
                                                <?php

                                                $url['filter']['start_date'] = '2019-10-01';
                                                $url['filter']['end_date'] = date('Y-m-d', strtotime('- 11 days'));
                                                $url['filter']['issue'] = $s_stat->shipment_type;
                                                $url['filter']['manager_id_in'] =  array($c_s->am_id);
                                                ?>
                                                <a target="_blank" href="admin/escalations/v/shipments?<?= http_build_query($url); ?>"><i class="mdi mdi-link-variant"></i></a>

                                            </span>
                                        </td>
                                        <td>

                                            <?= $c_s->tat_breached; ?>

                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>

                        <?php
                        }
                    } else { ?>
                        <tr>
                            <td class="text-center" colspan="6">No Records Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<script>
    $('.extend_shipment_esc').on('click', function(e) {
        event.preventDefault();
        var esc_type = $(this).attr('data-expand-type');
        if ($('.courier_esc_' + esc_type).is(":visible")) {
            $('.courier_esc_' + esc_type).hide();
        } else {
            $('.courier_esc_row').hide();
            $('.courier_esc_' + esc_type).show();
        }
    });

    $('.extend_am_shipment_esc').on('click', function(e) {
        event.preventDefault();
        var esc_type = $(this).attr('data-expand-type');
        if ($('.am_shipment_esc_' + esc_type).is(":visible")) {
            $('.am_shipment_esc_' + esc_type).hide();
        } else {
            $('.courier_esc_row').hide();
            $('.am_shipment_esc_' + esc_type).show();
        }
    });
</script>