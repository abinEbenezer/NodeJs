<?php
$order_info = $shipment->order;
$shipment_info = $shipment->shipment;
$courier = $shipment->courier;
$tracking = $shipment->tracking;
?>

<?php if (!empty($tracking)) { ?>
    <div class="row">
        <div class="col-lg-4 order-1 order-lg-0 m-b-30">
            <div class="card m-b-30">
                <div class="card-header">
                    <div class="card-title">
                        Order Information
                    </div>
                </div>
                <div class="list-group list  list-group-flush">
                    <div class="list-group-item p-all-15 h6 ">
                        <i class="mdi mdi-briefcase"></i> Order number:  <strong> <?= $order_info->order_id; ?></strong>
                    </div>
                    <div class="list-group-item p-all-15 h6 ">
                        <i class="mdi mdi-cube-send"></i> AWB Number: <strong> <?= $shipment_info->awb_number; ?></strong>
                    </div>
                    <div class="list-group-item p-all-15 h6 ">
                        <i class="mdi mdi-map-marker"></i><strong> <?= $tracking[0]->location; ?></strong>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-8 m-b-30">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Timeline</div>

                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php
                        if (!empty($tracking)) {
                            foreach ($tracking as $track) {
                                ?>
                                <div class="timeline-item">
                                    <div class="timeline-wrapper">
                                        <div class="">
                                            <div class="avatar avatar-sm">
                                                <div class="avatar-title bg-info rounded-circle">
                                                    <i class="mdi mdi-buffer"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <h6 class="m-0">Activity : <?= !empty($track->view_status) ? $track->view_status : $track->status; ?></h6>
                                            <h6 class="m-0"><i class="mdi mdi-map-marker"></i> <?= $track->location; ?></h6>
                                            <p class="m-0"> <?= $track->message; ?></p>
                                        </div>
                                        <div class="ml-auto col-auto text-muted"><?= date('M d, Y', $track->event_time); ?></div>
                                    </div>

                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
