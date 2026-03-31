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
                                <h3 class="text-center">Track Your Shipment</h3>
                                <p class="text-muted text-center">

                                </p>
                                <?php if (!empty($error)) { ?>
                                    <div class="alert alert-danger fade show" role="alert">
                                        <?= $error; ?>
                                    </div>
                                <?php } ?>
                                                                
                                        <?php 
                                             // $currentURL = 'http://nitish.xb.com/';
                                              $currentURL = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                                        ?>
                                    <form method="post" action="<?= $currentURL; ?>">
                                       
                                       
                                        <div class="row">
                                        <div class="col-sm-3">
                                        </div>
                                            <div class="col-sm-6">
                                                <div class="form-group" >
                                                    <!-- <label for="inputPassword" class="col-form-label">AWB Number</label> -->
                                                    <input type="text" class="form-control" name="awb_number" placeholder="Enter your Airway Bill/Tracking Number">
                                                </div>
                                            </div>
                                        <div class="col-sm-3">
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