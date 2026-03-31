<!doctype html>
<html lang="en">
<style>
    header {
        box-shadow: 0 6px 5px -6px #666666;
    }
    
    .inner-banner {
        background: url(<?php echo base_url();?>assets/img/track-shipment.jpg);
        background-size: 65% 230px;
        background-repeat: no-repeat;
        background-position-x: right;
        background-color: #ffbe2e;
        width: 100%;
        height: 230px;
        position: relative;
    }
    
    .headtitle1 {
        position: absolute;
        left: 0%;
        top: 160px;
    }
    
    .headtitle1 h1 {
        font-weight: 400;
        text-transform: uppercase;
        font-size: 32px;
    }
    
    .headtitle1 h1 strong {
        font-size: 42px;
    }
    
    .btn-warning.btn-custom {
        background-color: #f5843a;
        font-weight: 600;
        font-size: 18px;
    }
</style>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
     -->
    <link rel="stylesheet" type="text/css" href="<?= base_url(); ?>assets/vendor/bootstrap/css/bootstrap.min.css">
    <title>Xpressbees</title>
</head>

<body>
    <header class="py-3">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="logo">
                        <img src="https://ship.xpressbees.com/assets/signup/images/Logo.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="inner-banner mt-1 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="headtitle1">
                        <h1><strong>Track</strong> Shipment</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tracking-box">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card my-2">
                        <div class="card-header">
                            <h4>Track Shipment</h4>
                        </div>
                        <div class="card-body">
                            
                            <div class="form-boxes m-4">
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
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" checked="" name="track_with" id="inlineRadio1" value="awb">
                                        <label class="form-check-label" for="inlineRadio1">AWB No.</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio"  name="track_with" id="inlineRadio2" value="order_id">
                                        <label class="form-check-label" for="inlineRadio2">Order ID</label>
                                    </div>
                                    <div class="form-group mt-4 order_id_track_box" style="display: none;">
                                        <label for="OrderID">Order ID</label>
                                        <input type="text" class="form-control form-control-md"  name="order_id" placeholder="Enter Order Id">
                                        <!-- <small id="emailHelp" class="form-text text-muted">Track multiple order separated by "comma"</small> -->
                                    </div>
                                    <div class="form-group mt-4 awb_track_box">
                                        <label for="AWBnumber">AWB Number</label>
                                        <input type="text" class="form-control form-control-md" name="awb_number" placeholder="Enter your Airway Bill/Tracking Number">
                                        <!-- <small id="emailHelp" class="form-text text-muted">Track multiple Awb separated by "comma"</small> -->
                                    </div>
                                    <div class="g-recaptcha" data-sitekey="6LdLpL8ZAAAAAKpSUsaTdJqQ9qGw3BMnqEjq_3nC" style="margin-left: 105px; width: 16%; margin-top: 8px;"></div>
                                    <div id="g-recaptcha-error" style="margin-left: 105px;"></div>
                                    <div class="g-recaptcha mb-3"><img src="g-recaptcha.jpg" alt="" width="280"></div>
                                    <button type="submit" class="btn btn-warning btn-custom text-white py-2 px-4">Submit</button>
                                </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script> -->
    <script src="<?php echo base_url(); ?>assets/franchise/js/slim.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/franchise/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/franchise/js/bootstrap.min.js"></script>	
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
</body>

</html>