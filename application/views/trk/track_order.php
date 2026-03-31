<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" name="viewport">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>Track Your Order</title>
    <base href="/">
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/atmos.min.css">
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/fonts/materialdesignicons/materialdesignicons.min.css">

</head>

<body class="jumbo-page">
    <section class="gradient-01">
        <div class="container ">
            <div class="row m-h-100 ">
                <div class="col-md-10 col-lg-8 m-auto">
                    <div class="bg-white rounded m-t-100 m-b-80  shadow-lg  ">
                        <div class=" padding-box-2 p-all-25">
                            <div class="">
                                <div class="text-center p-b-20">
                                     
                                        <div class="avatar avatar-lg">
                                            <span class="avatar-title rounded-circle bg-success"> <i class="mdi mdi-map-marker"></i> </span>
                                        </div>

                                </div>
                                <h3 class="text-center">Track Order</h3>
                                <p class="text-muted text-center">

                                </p>
                                <?php if (!empty($error)) { ?>
                                    <div class="alert alert-danger fade show" role="alert">
                                        <?= $error; ?>
                                    </div>
                                <?php } ?>
                                <?php if (!empty($shipments)) { ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm">
                                            <thead>
                                                <tr>
                                                    <th>No#</th>
                                                    <th>Product</th>
                                                    <th>AWB Number</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1;
                                                foreach ($shipments as $shipment) { ?>
                                                    <tr>
                                                        <td><?= $i; ?></td>
                                                        <td><?= ucwords($shipment->products) ?></td>
                                                        <td><?= $shipment->awb_number ?></td>
                                                        <td><?= ucwords($shipment->ship_status) ?></td>
                                                        <td><a target="_blank" href="trk/<?= $shipment->awb_number; ?>" class="btn btn-info btn-sm">Track Here</a></td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                <?php } else { ?> 
                                        <?php 
                                             $currentURL = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                                        ?>
                                    <form method="post" action="<?= $currentURL; ?>">
                                        <div class="row">
                                        <div class="col-sm-6">
                                                <div class="alert alert-primary fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" checked="" id="customRadio2" name="track_with" class="custom-control-input courier_priority" value="order_id">
                                                        <label class="custom-control-label" for="customRadio2">Order ID</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm-6">
                                                <div class="alert alert-primary fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadio1" name="track_with" class="custom-control-input courier_priority" value="awb">
                                                        <label class="custom-control-label" for="customRadio1">AWB Number</label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-sm-12">
                                                <h5>Enter Details</h5>
                                            </div>
                                        </div>
                                        <div class="row order_id_track_box" >
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="inputPassword" class="col-form-label">Order ID</label>
                                                    <input type="text" class="form-control" name="order_id" placeholder="Order ID">
                                                </div>
                                            </div>
                                            <!-- <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="inputPassword" class="col-form-label">Mobile Number</label>
                                                    <input type="text" class="form-control" name="mobile" placeholder="Enter Mobile Number">
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="row awb_track_box" style="display: none;">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="inputPassword" class="col-form-label">AWB Number</label>
                                                    <input type="text" class="form-control" name="awb_number" placeholder="Enter your Airway Bill/Tracking Number">
                                                </div>
                                            </div>
                                        </div>
                                        

                                        <div class="row m-t-20">
                                            <div class="col-sm-12 text-center">
                                                <button class="btn btn-primary">Submit</button>
                                            </div>

                                        </div>

                                        <div class="row m-t-40">
                                           

                                        </div>

                                    </form>
                                <?php } ?>
                            </div>

                        </div>

                    </div>
                    <div class="row m-t-40">
                        <div class="col-sm-12 text-center text-white">
                            <b>Shipping solution by</b> <img src="<?php echo base_url();?>assets/company_logo/Logo.png" width="80">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


</body>

</html>


<script>
    $("input[name='track_with']").click(function() {
        var radioValue = $("input[name='track_with']:checked").val();
        $('.awb_track_box').hide();
        $('.order_id_track_box').hide();
        if (radioValue == 'awb') {
            $('.awb_track_box').show();
        } else if (radioValue == 'order_id') {
            $('.order_id_track_box').show();
        }
    });
</script>