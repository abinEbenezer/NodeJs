<?php
$color_codes = array('#19b5fe', '#4d148c', '#0c9', '#f7bc06', '#95aac9', '#20c997', '#7140D1');
$courier_list = array();
foreach ($couriers as $courier) {
    $courier_list[$courier->id] = $courier;
}

?>
<?php 
     $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
      $session = $this->session->userdata();
        $user = $session['user_info']->user_id;
        ?>
<style>
    .row_scroll {

        max-height: 350px;
        overflow-y: scroll;
        /* Add the ability to scroll */
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .row_scroll::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE and Edge */
    .row_scroll {
        -ms-overflow-style: none;
    }

    .svg {
        height: 300px !important;
    }

    .pie-chart {
        position: relative;
        min-height: 312px;
        margin: 0;
        background: none !important;
        outline: 0px solid #ccc;
        /*float: right;
    text-align: right;*/
    }

    .pie-chart h2 {
        position: absolute;
        margin: 1rem;
    }

    .pie-chart cite {
        position: absolute;
        bottom: 0;
        font-size: 80%;
        padding: 1rem;
        color: gray;
    }

    .pie-chart figcaption {
        position: absolute;
        bottom: 1em;
        right: 1em;
        font-size: smaller;
        text-align: right;
    }

    .pie-chart span:after {
	display: inline-block;
	content: "";
	width: 0.8em;
	height: 0.8em;
	margin-left: 0.4em;
    height: 0.8em;
    color: #fff;
	border-radius: 0.2em;
	background: currentColor;
}
    .whname:after {
        color: #fff;
    }

    .whtotal:after {
        color: #fff;
    }

    canvas {
        width: 575px !important;
        height: 270px !important;
        float: left;
    }

    .canvasclass {
        display: block;
        width: 500px !important;
        height: 249px !important;
    }

    /*--Popup Design for seller Dashboard----*/

    .blink-bg
    {
        color: #fff;
        padding: 8px;
        display: block;
        border-radius: 5px;
        animation: blinkingBackground 2s infinite;
        background-color: #1056C0;
    }
    .blink-bgme
    {
        color: #fff;
        padding: 8px;
        display: block;
        border-radius: 5px;
        /* animation: blinkingBackground 2s infinite; */
        background-color: #1056C0;
    }
    @keyframes blinkingBackground
    {
        0%      { background-color: #10C018;}
        25%     { background-color: #1056C0;}
        50%     { background-color: #EF0A1A;}
        75%     { background-color: #254878;}
        100%    { background-color: #04A1D5;}
    }
    .stepwizard-step p {margin-top: 10px; margin-bottom: 0;}
        .stepwizard-row {
            display: flex; width: 100%;
        }
        .stepwizard { 
            width: 90%; margin: auto;
            position: relative;
        }
        .stepwizard-step button[disabled] {
            opacity: 1 !important;
            filter: alpha(opacity=100) !important;
        }
        .stepwizard-row:before1 {
            top: 20px;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #ccc; 
        }
        .stepwizard-step {
            flex-grow: 1;
            text-align: center;
            position: relative;
        }
        .stepwizard-step:after{top: 20px;
            bottom: 0;
            position: absolute;
            content: " ";
            width: 100%;
            height: 2px;
            background-color: #ccc; }
            .stepwizard-step:last-child:after{left: -50%;}
            .stepwizard-step .btn.btn-light{position: relative; z-index: 9; font-size: 16px;}
        .btn-circle {
            width: 40px;
            height: 40px;
            text-align: center;
            padding:  0;
            font-size: 12px;
            line-height: 40px;
            border-radius: 50%;
        }
        .stepwizard-step .btn.btn-light.btn-primary{color: #fff; border-color: #4c66fb; background-color: #4c66fb;}
        .stepwizard-step .btn[disabled]{pointer-events: none; cursor: not-allowed;}
        .has-error .control-label{color: #a94442;}
        .has-error .form-control{border-color: #a94442;}
        .finish:after {
                  background: #0c9;
                  animation-duration: 1s;
                  animation-name: slidein;
                  }
        .wave::after{
                     content: "";
                     position: absolute;
                     top: 0;
                     left: 0;
                     width: 100%;
                     height: 100%;
                     border-radius: 9999px;
                     background-color: hsl(199deg 99% 55%);
                     opacity: 0;
                     z-index: -1;
                     animation: sonarWave 2s linear infinite;
                  }
                  @keyframes sonarWave {
                              from {
                                 opacity: 0.4;
                              }
                              to {
                                 transform: scale(3);
                                 opacity: 0;
                              }
                           }
                           .seller-dash .col-lg-6{display: flex;}
                           .seller-dash .col-lg-6 .card{width:100%}
</style>
<?php //$is_child = $this->session->userdata('user_info')->is_child ?? 0;?>
<section class="admin-content">
    <div class="m-b-0">
        <div class="container-fluid">
            <div class="row" style="padding-top: 0px !important;">
                <div class="col-md-3 ">
                    <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
                        <div class="form-group">
                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                        </div>
                    </form>
                </div>
                <div class="col-md-3">
                </div>
                <div class="col-md-6 text-right text-white">
                    <h3 style="color: #393f4d !important">
                        <?php
                        date_default_timezone_set("Asia/Calcutta");
                        $date = date('A');
                        if ($date == 'PM') {
                            echo "Good Afternoon";
                        } else {
                            echo "Good Morning";
                        }
                        ?>
                        <?php $is_child_account = $this->session->userdata('user_info')->is_child ?? 0; ?>
                        <?= ($is_child_account > 0) ? $franchise_child->fname :   $user_details->fname . ' ' . $user_details->lname; ?>
                    </h3>
                    <p class="text-muted" style="color: #393f4d !important">Dashboard</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid p-t-20">
        <div class="row">
            <?php
            if($user_details->is_franchise == 'yes' || $user_details->login_role== '1')
            {
            ?>
                <div class="col-sm-12 p-all-15">
                    <div class="">
                        <div class="text-center text-white">
                            <div class="blink-bgme">
                                <b><i class="mdi mdi-chevron-double-right"></i>
                                <?php if(!empty($dynamic_message)){ echo str_replace('Please contact to support team', 'Ignore if the payment /recharge is done', $dynamic_message); } ?>                  
                                <i class="mdi mdi-chevron-double-left"></i>
                                </b>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card m-b-30 col-md-12 col-lg-12">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 my-auto">


                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- <p class="text-dafault" style="text-transform: capitalize;font-size: 14px;text-align: center;margin-block: auto;">
                                            <i class="mdi mdi-chevron-double-right "></i>
                                            <strong>Razorpay Recharge:</strong> Wallet recharge through Razorpay will be unavailable from <strong> 31.01.2025, 12:00 PM to 01.02.2025, 01:00 AM. </strong>
                                        </p> -->

                                        <!-- <p class="text-dafault" style="text-transform: capitalize;font-size: 14px;text-align: center;margin-block: auto;">
                                            <i class="mdi mdi-chevron-double-right "></i> <strong> Remittance Recharge:</strong> Wallet recharge via remittance will not be available on <strong>31.01.2025.</strong>
                                        </p> -->

                                        <!-- <p class="text-danger m-2 alert alert-danger text-center" style="text-transform: capitalize;font-size: 14px;text-align: center;margin-block: auto;">
                                            <strong>Wallet Balance</strong>: Ensure sufficient wallet balance to avoid disruption in business activities.
                                        </p> -->

                                        </di>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            else
            {
            ?>
               <div class="col-sm-12 p-all-15">
                    <div class="">
                        <div class="text-center text-white">
                            <div class="blink-bg" style = "background-color: #C01010;">
                                <b><i class="mdi mdi-chevron-double-right"></i>
                                Important Notice! Dear user, Panel has been moved to <a href="https://shipment.xpressbees.com">https://shipment.xpressbees.com</a>. Please login through <a href="https://shipment.xpressbees.com">new URL</a>.
                                <i class="mdi mdi-chevron-double-left"></i>
                                </b>
                            </div>
                        </div>
                    </div>
                </div> 
            <?php
            }
            ?>
            <?php if($user_details->is_franchise == 'no' && $user_details->e_verified == '0' && $user_details->login_role == 0){?>
                <div class="col-sm-12 p-all-15">               
                    <div class="card m-b-35 ">
                    <div class="card-header">
                        <div class="card-title"><i class="mdi mdi-run"></i> Follow the setup to complete quick kyc.</div>
                    </div> 
                        <div class="stepwizard mt-4 mb-3">
                            <div class="stepwizard-row setup-panel">
                                <div class="stepwizard-step <?= $verify[0]->is_kyc == "1"?'finish':'' ?>">
                                <a href="<?=base_url('ecomquickkyc'); ?>" type="button" class="btn btn-circle btn-light"><?php if($verify[0]->is_kyc == ""){?><i class="mdi mdi-run wave"></i> <?php }else{?> 1<?php } ?></a>
                                <p>KYC</p>
                                </div>
                                <div class="stepwizard-step <?= $verify[0]->is_company_info == "1"?'finish':'' ?>">
                                <a href="<?=base_url('ecomquickkyc/companyInfo'); ?>" type="button" class="btn btn-light btn-circle" ><?php if($verify[0]->is_kyc == "1" && $verify[0]->is_company_info == "0"){?><i class="mdi mdi-run wave"></i> <?php }else{?> 2<?php } ?></a>
                                <p>Company Info</p>
                                </div>
                                <div class="stepwizard-step <?= $verify[0]->is_bank == "1"?'finish':'' ?>">
                                <a href="<?=base_url('ecomquickkyc/bankDetails'); ?>" type="button" class="btn btn-light btn-circle" ><?php if($verify[0]->is_company_info == "1" && $verify[0]->is_bank == "0"){?><i class="mdi mdi-run wave"></i> <?php }else{?> 3<?php } ?></a>
                                <p>Bank Details</p>
                                </div>
                                
                                <div class="stepwizard-step <?= $verify[0]->is_bank == "1"?'finish':'' ?>">
                                <a href="<?=base_url('ecomquickkyc/agreement'); ?>" type="button" class="btn btn-light btn-circle"><?php if($verify[0]->is_bank == "1" && $verify[0]->e_verified == "0"){?><i class="mdi mdi-run wave"></i> <?php }else{?> 4<?php } ?></a>
                                <p>Agreement</p>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>
            <?php }else if($user_details->is_franchise == 'yes' && $user_details->verified != '3' && $is_child_account == 0 || $user_details->login_role== '1'){ ?>
            <div class="col-sm-12 p-all-15"> 
                <div class="card m-b-30"> 
                    <div class="card-header">
                        <div class="card-title"><i class="mdi mdi-run"></i> Follow the setup to complete quick kyc.</div>
                    </div> 
                    <div class="stepwizard mt-4 mb-3">
                        <div class="stepwizard-row setup-panel">
                            <div class="stepwizard-step <?= $verify[0]->is_kyc == "1"?'finish':'' ?>">
                            <a href="<?=base_url('quickkyc'); ?>" type="button" class="btn btn-circle btn-light"><?php if($verify[0]->is_kyc == ""){?><i class="mdi mdi-run wave"></i> <?php }else{?> 1<?php } ?></a>
                            <p>KYC</p>
                            </div>
                            <div class="stepwizard-step <?= $verify[0]->is_company_info == "1"?'finish':'' ?>">
                            <a href="<?=base_url('quickkyc/franchiseCompanyInfo'); ?>" type="button" class="btn btn-light btn-circle" ><?php if($verify[0]->is_kyc == "1" && $verify[0]->is_company_info == "0"){?><i class="mdi mdi-run wave"></i> <?php }else{?> 2<?php } ?></a>
                            <p>Company Info</p>
                            </div>
                            <div class="stepwizard-step <?= $verify[0]->is_bank == "1"?'finish':'' ?>">
                            <a href="<?=base_url('quickkyc/franchiseBankDetails'); ?>" type="button" class="btn btn-light btn-circle" ><?php if($verify[0]->is_company_info == "1" && $verify[0]->is_bank == "0"){?><i class="mdi mdi-run wave"></i> <?php }else{?> 3<?php } ?></a>
                            <p>Bank Details</p>
                            </div>
                            <div class="stepwizard-step <?= $verify[0]->agreement_status != "0"?'finish':'' ?>">
                            <a href="<?=base_url('quickkyc/franchise_security_deposit'); ?>" type="button" class="btn btn-light btn-circle"><?php if($verify[0]->agreement_status !=""){?><i class="mdi mdi-run wave"></i> <?php }else{?> 4<?php } ?></a>
                            <p>Security Deposit</p>
                            </div>
                            <div class="stepwizard-step <?= $verify[0]->agreement_status == "1"?'finish':'' ?>">
                            <a href="<?=base_url('quickkyc/franchiseAgreement'); ?>" type="button" class="btn btn-light btn-circle"><?php if($verify[0]->is_bank == "1" && $verify[0]->agreement_status == "0"){?><i class="mdi mdi-run wave"></i> <?php }else{?> 5<?php } ?></a>
                            <p>Agreement</p>
                            </div>
                        </div>
                    </div> 
                </div> 
            </div>          
            <?php }else if($user_details->is_franchise == 'yes' && $is_child_account > 0){ ?>

            <?php } ?>
            <div class="col-lg-4">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card m-b-20">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col my-auto">
                                        <div class="h6 text-muted ">Total Shipments</div>
                                    </div>

                                    <div class="col-auto my-auto">
                                        <div class="avatar">
                                            <div class="avatar-title rounded-circle badge-soft-danger"><i class="mdi mdi-heart  "></i></div>

                                        </div>
                                    </div>
                                </div>
                                <h1 class="display-4 fw-600"><?= thousandsFormat(!empty($stats->total_shipments) ? $stats->total_shipments : '0') ?></h1>
                                <div class="h6">
                                    <span class="text-success">(Total forward shipments)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card m-b-20">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col my-auto">
                                        <div class="h6 text-muted ">Delivered Orders </div>
                                    </div>

                                    <div class="col-auto my-auto">
                                        <div class="avatar">
                                            <div class="avatar-title rounded-circle bg-soft-primary">
                                                <i class="mdi mdi-script  "></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="display-4 fw-600"><?= !empty($stats->delivered) ? $stats->delivered : '0' ?></h1>
                                <div class="h6">
                                    <span class="text-danger"> Total forward delivered orders.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col my-auto">
                                        <div class="h6 text-muted ">Revenue </div>
                                    </div>

                                    <div class="col-auto my-auto">
                                        <div class="avatar">
                                            <div class="avatar-title rounded-circle bg-soft-primary">
                                                <i class="mdi mdi-script"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="display-4 fw-600">&#8377;<?= !empty($stats->revenue) ? round($stats->revenue, 0) : '0'; ?></h1>
                                <div class="h6">
                                    <span class="text-danger">
                                        <!--<i class="mdi mdi-arrow-bottom-right"></i> +0.65% </span>-->
                                        Value of Delivered Orders
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card m-b-20">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 my-auto">
                                <h2>Delivered Percentage </h2>
                                <p class="text-muted">
                                    Total Orders Delivered (in percentage)
                                </p>
                            </div>
                            <div class="col-lg-6">
                                <div style="overflow: hidden;max-height: 210px!important">
                                    <div id="chart-07"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php  
                $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
                  if($is_child_account > 0){ 
                ?>
                
               <?php }else{?>
                <div class="row">
                    <div class="col-lg-12 m-b-30">
                        <div class="card" style="height: 300px;">
                            <div class="card-body">
                                <canvas id="myChart3" class="build-chart" chart-data="myChart3"></canvas>
                                <script>
                                    var labelsvalue = '<?php echo $wherehouse_lables; ?>';
                                    var ar = labelsvalue.split(',');
                                    var myChart3 = {
                                        type: 'pie',
                                        data: {
                                            labels: Object.assign([], ar),
                                            datasets: [{
                                                label: 'Warehouse',
                                                data: [<?php echo $wherehouse_total; ?>],
                                                borderWidth: 1,
                                                backgroundColor: ['#4e79a7', '#f28e2c', '#e15759', '#76b7b2', '#59a14f', '#edc949']
                                            }]
                                        },
                                        options: {
                                            title: {
                                                display: true,
                                                text: 'Warehouse Wise Load'
                                            },
                                            tooltips: {
                                                mode: 'index',
                                                intersect: false
                                            },
                                            responsive: true,
                                        }
                                    };
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
               <?php } ?>
                

            </div>
                                </div>
                                <div class="row seller-dash">
            <div class="col-lg-6" style="margin-bottom:30px;">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title m-b-0">Shipment Status</div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="chartjs-02" class="chart-canvas canvasclass"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card m-b-30">
                    <div class="card-header">
                        <div class="card-title">State Wise Load</div>
                    </div>
                    <div class="card-body">
                        <div id="chart-02" style="margin-top: -40px;min-height: 305px !important;"></div>
                    </div>
                    <div class=""></div>
                </div>
            </div>
    </div>
    <div class="row">
            <?php  
                $is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
                  if($is_child_account > 0){ 
                ?>
                
               <?php }else{ ?>
            <div class="col-lg-12">

                <div class="card">

                    <div class="card-header bg-dark text-white">
                        <h5 style="float: left;">Customer Wise Shipments </h5>
                        <a href="<?= base_url('analytics/exportcsv'); ?><?php if (!empty($filter)) {
                                                                            echo "?" . http_build_query($_GET);
                                                                        } ?>" class="btn btn-sm" style="float: right;background: #fff;"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>

                    </div>
                    <div class="card-body row_scroll">
                        <div class="table-responsive ">

                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>
                                        <th>Customer Name</th>
                                        <th>Total</th>
                                        <th>NS</th>
                                        <th>PP</th>
                                        <th>IT</th>
                                        <th>OFD</th>
                                        <th>DL</th>
                                        <th>NDR</th>
                                        <th>RTO</th>

                                    </tr>
                                </thead>
                                <tbody>

                                <tbody>
                                    <?php
                                    if (!empty($customer_user)) {
                                        foreach ($customer_user as $value) {

                                    ?>
                                            <tr>
                                                <td style="max-width: 120px;"><?= $value->cus_name; ?> <?= $value->cusl_name; ?></td>
                                                <td><?= $value->total; ?></td>
                                                <td><?= $value->booked; ?></td>
                                                <td><?= $value->pending_pickup; ?></td>
                                                <td><?= $value->in_transit; ?></td>
                                                <td><?= $value->out_for_delivery; ?></td>
                                                <td><?= $value->delivered; ?></td>
                                                <td><?= $value->exception; ?></td>
                                                <td><?= $value->rto; ?> (<?= round(($value->rto / $value->total) * 100); ?>%)</td>




                                            </tr>
                                        <?php

                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="6" align="center">No records found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
            <?php } ?>



        </div>
    </div>
</section>
<?php
if ($stats->delivered == 0) {
    $percentage = 0;
} else {
    $percentage = round(((!empty($stats->delivered) ? $stats->delivered : '0') / (!empty($stats->total_shipments) ? $stats->total_shipments : '0')) * 100, 2);
}
?>
<?php
$shipment_load = array();
$ship_labels = array('Booked', 'Pending Pickup', 'In Transit', 'Delivered');
if (!empty($ship_status)) {

    $booked = $pending_pickup = $in_transit = $delivered = 0;
    //pr($ship_status);die;
    foreach ($ship_status as $ss) {
        $booked = $booked + $ss->booked;
        $pending_pickup = $pending_pickup + $ss->pending_pickup;
        $in_transit = $in_transit + $ss->in_transit;
        $delivered = $delivered + $ss->delivered;
    }
    $shipment_load = array('booked' => $booked, 'pending_pickup' => $pending_pickup, 'in_transit' => $in_transit, 'delivered' => $delivered);
}
?>


<!---->
<?php
$top_destination_dataset = array();
$top_destination_labels = array();
if (!empty($top_destinations)) {
    $top_destination_dataset = array_column($top_destinations, 'total');
    $top_destination_labels = array_column($top_destinations, 'state');
}
?>

<script>
    $(document).ready(function() {
        var prt = <?php echo $percentage; ?>;
        if ($("#chart-07").length) {
            var options = {
                chart: {
                    height: 350,
                    type: 'radialBar',
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        dataLabels: {
                            name: {
                                show: false
                            },
                            value: {
                                offsetY: 0,
                                fontSize: '22px'
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        shadeIntensity: 0.15,
                        inverseColors: false,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 50, 65, 91]
                    },
                },
                stroke: {
                    dashArray: 4
                },
                series: [prt],
            }
            var chart = new ApexCharts(
                document.querySelector("#chart-07"),
                options
            );
            chart.render();
        }
        // pie chartjs
        if ($("#chartjs-02").length) {
            new Chart(document.getElementById("chartjs-02"), {
                type: "pie",
                data: {
                    labels: ['<?= implode("','", $ship_labels) ?>'],
                    datasets: [{
                        label: "Shimpent",
                        data: [<?= implode(",", $shipment_load) ?>],
                        backgroundColor: ['<?= implode("','", $color_codes) ?>']
                    }]
                },
                options: {
                    maintainAspectRatio: true
                }
            })
        }

        if ($("#chart-02").length) {
            var options = {
                chart: {

                    type: 'bar',
                },
                colors: colors[1],
                plotOptions: {
                    bar: {
                        horizontal: true,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                series: [{
                    data: [<?= implode(",", $top_destination_dataset) ?>],
                }],
                xaxis: {
                    categories: ['<?= implode("','", $top_destination_labels) ?>'],
                },
                yaxis: {},
                tooltip: {}
            };

            var chart = new ApexCharts(
                document.querySelector("#chart-02"),
                options
            );

            chart.render();

        }
        dateRangeFunction = function() {
            $('.date_filter_form').submit();
        }
    });
</script>