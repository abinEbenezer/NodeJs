<?php

//echo "<pre>"; print_r($shipment); die;
$order_info = $shipment->order;
$shipment_info = $shipment->shipment;
$courier = $shipment->courier;
$company = $shipment->company;
$user = $shipment->user;
$tracking = $shipment->tracking;
$awb_number = $shipment->awb_number;
$edd = $shipment->shipment->edd;
$pdd = $shipment->shipment->pdd;
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" name="viewport">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>Order Tracking</title>
    <base href="/">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/atmos.min.css">
    <script src="<?= base_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url(); ?>assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/fonts/materialdesignicons/materialdesignicons.min.css">

    <style>
        .admin-sidebar {
            background-color: #212841 !important;
        }

        .container {
            /*width: 100% !important;
                max-width: none !important;*/
        }

        .admin-sidebar .menu .menu-item.active {
            background: #1a1f33 !important;
        }

        .admin-sidebar .menu .menu-item.opened .sub-menu {
            border-top: 1px solid rgba(255, 255, 255, .07) !important;
            border-bottom: 1px solid rgba(255, 255, 255, .07) !important;
            background: #1a1f33 !important;
        }

        .text-right {
            text-align: right !important;
        }

        .text-left {
            text-align: left !important;
        }

        .pull-up {
            margin-top: -65px;
        }

        .admin-main {
            padding-left: 0px !important;
        }

        table {
            font-weight: 500;
        }
    </style>
</head>

<body class="pace-done">
    <main class="admin-main">
        <!-- <header class="admin-header p-l-30">
             
                <h4><?= ucwords($user->company_name); ?></h4>
            

        </header> -->
        <header class="admin-header p-l-30">
            <?php
            if (!empty($aftership->logo)) {
            ?>
                <?php if (!empty($aftership->website_url)) { ?>
                    <a href="<?= prep_url($aftership->website_url); ?>" target="_blank"><img src="<?php echo base_url();?>assets/aftership/<?= $aftership->logo; ?>" style="max-width: 150px; max-height: 100px;"></a>
                <?php } else { ?>
                    <img src="<?php echo base_url();?>assets/aftership/<?= $aftership->logo; ?>" style="max-width: 150px; max-height: 100px;">
                <?php } ?>
            <?php
            } else { ?>
                <h4><?= ucwords($user->company_name); ?></h4>
            <?php } ?>


        </header>

        <section class="admin-content">
            <div class="bg-dark m-b-30" style="margin-bottom: 0px !important;">
                <div class="container">
                    <div class="row p-b-60 p-t-60" style="padding-bottom: 60px !important;padding-top: 0px !important;">
                        <div class="col-md-12 m-auto text-white p-b-20">
                            &nbsp;
                        </div>

                    </div>
                </div>
            </div>
            <div class="container-fluid pull-up">



                <div class="row">
                    <div class="col-lg-4">
                        <div class="card m-b-30">
                            <div class="card-header">
                                <div class="card-title">
                                    Order Information
                                </div>
                            </div>
                            <div class="list-group list  list-group-flush">
                                <?php if(isset( $shipment->tracking[0])){ ?>
                                <div class="list-group-item p-all-15 h6 ">
                                    <i class="mdi mdi-airplane-landing"></i> Current Order Status: <strong> <?php  echo $shipment->tracking[0]->status; ?></strong>
                                </div> 
                                <?php  } ?>
                                <div class="list-group-item p-all-15 h6 ">
                                    <i class="mdi mdi-briefcase"></i> Order number: <strong> <?= $order_info->order_id; ?></strong>
                                </div>
                                
                                
                                <div class="list-group-item p-all-15 h6 ">
                                    <i class="mdi mdi-cube-send"></i> Courier: <strong> <?= $courier->display_name; ?></strong>
                                </div>
                                <div class="list-group-item p-all-15 h6 ">
                                    <i class="mdi mdi-cube-send"></i> Tracking No: <strong> <?= $awb_number; ?></strong>
                                </div>
                                <!-- <?php if($edd != '0'){
                                    ?>
                                <div class="list-group-item p-all-15 h6 ">
                                   
                                    <i class="mdi mdi-cube-send"></i> 	Estimate Delivery Date: <strong> <?php  echo date('d-m-Y',$edd); ?></strong>
                                </div>
                                <?php }else{

                                }
                                    ?> -->
                                    <?php if($pdd != '0'){
                                    ?>
                                <div class="list-group-item p-all-15 h6 ">
                                    <i class="mdi mdi-cube-send"></i> Promise Delivery Date	: <strong> <?= date('d-m-Y', $pdd); ?></strong>
                                </div>
                                <?php }else{

                                }
                                    ?>



                            </div>
                        </div>
                     

                        <?php if (!empty($aftership->support_email) || !empty($aftership->support_phone) ) { ?>
                            <div class="card m-b-30">
                                <div class="card-header">
                                    <div class="card-title">
                                        Quick Links
                                    </div>
                                </div>
                                <div class="list-group list  list-group-flush">
                                    <?php if (!empty($aftership->support_email)) { ?>
                                        <div class="list-group-item p-all-15 h6 ">
                                            <i class="mdi mdi-email"></i> Support Email: <strong> <?= $aftership->support_email; ?></strong>
                                        </div>
                                    <?php } ?>
                                    <?php if (!empty($aftership->support_phone)) { ?>
                                        <div class="list-group-item p-all-15 h6 ">
                                            <i class="mdi mdi-phone"></i> Support Phone: <strong> <?= $aftership->support_phone; ?></strong>
                                        </div>
                                    <?php } ?>
                                    <?php if (!empty($aftership->privacy_policy_link)) { ?>
                                        <div class="list-group-item p-all-15 h6 ">
                                            <i class="mdi mdi-link"></i> Privacy Policy Link: 
                                            

                                            <strong><a href="<?= $aftership->privacy_policy_link; ?>" target="_blank"><?= $aftership->privacy_policy_link; ?></a></strong>
                                        </div>
                                    <?php } ?>




                                </div>
                            </div>
                        <?php } ?>
                        
                        <div class="card m-b-30">

                            <div class="list-group list  list-group-flush">

                                <div class="list-group-item h6 p-t-20 p-b-20  ">
                                    Shipping solution by <img src="<?php echo base_url();?>assets/company_logo/Logo.png" width="120">
                                </div>


                            </div>
                        </div>

                    </div>
                    <div class="col-lg-8 m-b-30">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Tracking History</div>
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
                                                                <?php if ($courier->courier_type == 'air') { ?>
                                                                    <i class="mdi mdi-airplane"></i>
                                                                <?php } else { ?>
                                                                    <i class="mdi mdi-truck"></i>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-auto">
                                                        <h6 class="m-0">Activity : <?= !empty($track->view_status) ? $track->view_status : $track->status; ?></h6>
                                                        <h6 class="m-0"><i class="mdi mdi-map-marker"></i> <?= $track->location; ?></h6>
                                                        <p class="m-0"> <?= $track->message; ?></p>
                                                        <?php if ($this->agent->is_mobile()) { ?>
                                                            <p class="m-0"> <?= date('M d, Y H:i', $track->event_time); ?></p>
                                                        <?php } ?>
                                                    </div>
                                                    <?php if (!$this->agent->is_mobile()) { ?>
                                                        <div class="ml-auto col-auto text-muted"><?= date('M d, Y H:i', $track->event_time); ?></div>
                                                    <?php } ?>
                                                </div>

                                            </div>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="timeline-item">
                                            <div class="timeline-wrapper text-danger">
                                                <p>Tracking history not available. Check again after some time.</p>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </section>
    </main>

</body>

</html>