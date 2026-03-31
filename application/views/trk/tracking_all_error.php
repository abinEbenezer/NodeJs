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
        <header class="admin-header p-l-30">
             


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
                            
                        </div>
                       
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
                                <div class="card-title">Tracking All History</div>
                            </div>
                            <div class="card-body">
                                <div class="timeline-item">
                                    <div class="timeline-wrapper text-danger">
                                        <p><?php echo $message; ?></p>
                                    </div>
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