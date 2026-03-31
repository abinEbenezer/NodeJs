<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" name="viewport">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>Nimbuspost</title>
    <base href="/">
    <link rel="icon" type="image/x-icon" href="assets/img/logo.png" />
    <link rel="icon" href="assets/img/logo.png" type="image/png" sizes="16x16">
    <link rel="stylesheet" href="assets/vendor/pace/pace.css">
    <script src="assets/vendor/pace/pace.min.js"></script>
    <!--vendors-->
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/jquery-scrollbar/jquery.scrollbar.css">
    <link rel="stylesheet" href="assets/vendor/select2/css/select2.min.css">
    <link rel="stylesheet" href="assets/vendor/jquery-ui/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="assets/vendor/timepicker/bootstrap-timepicker.min.css">
    <!-- <link href="https://fonts.googleapis.com/css?family=Hind+Vadodara:400,500,600" rel="stylesheet"> -->
    <link rel="stylesheet" href="assets/fonts/jost/jost.css">
    <link rel="stylesheet" type="text/css" href="assets/fonts/materialdesignicons/materialdesignicons.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/atmos.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap-tagsinput.css">
    <script src="assets/vendor/jquery/jquery.min.js"></script>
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
            margin-top: -80px;
        }

        table {
            font-weight: 500;
        }

        .action_row_selected {
            top: 65px;
            background-color: #fff !important;
            z-index: 995;

        }
    </style>
    <style>
        div#load_screen {
            background: #000;
            opacity: 0.5;
            position: fixed;
            z-index: 10;
            top: 0px;
            width: 100%;
            height: 1600px;
        }

        div#load_screen>div#loading {
            color: #fff;
            width: 120px;
            height: 24px;
            margin: 300px auto;
        }
    </style>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-KK53LP4');
    </script>
    <!-- End Google Tag Manager -->
</head>

<body class="pace-done">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KK53LP4" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand">
            <p><img src="assets/company_logo/Nimbus_Logo.png" width="150" alt="Nimbus Logo"></p>
            <div class="ml-auto">
                <!--<a href="#" class="admin-pin-sidebar btn-ghost btn btn-rounded-circle pinned"></a>
                    <a href="#" class="admin-close-sidebar"></a>-->
            </div>
        </div>
        <div class="admin-sidebar-wrapper js-scrollbar">
            <ul class="menu">
                <li class="menu-item ">
                    <a href="caller/dash" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Dashboard</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-view-dashboard"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
                

                <?php if (in_array('ndr', $user_details->permissions)) { ?>
                    <li class="menu-item ">
                        <a href="caller/ndr" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Exception
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-shield-remove"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>

            </ul>
        </div>
    </aside>
    <main class="admin-main">
        <!--site header begins-->
        <header class="admin-header">
            <p><img src="assets/company_logo/Nimbus_Logo.png" style="margin-left: 25px;margin-top: 10px;" width="150" alt="Nimbus Logo"></p>
            <a href="#" class="sidebar-toggle" data-toggleclass="sidebar-open" data-target="body"> </a>
            <nav class=" ml-auto">
                <ul class="nav align-items-center">


                    <li class="nav-item dropdown show">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <?php echo $user_details->fname . ' ' . $user_details->lname; ?>
                        </a>
                        <div class="dropdown-menu  dropdown-menu-right">

                            <a class="dropdown-item" href="users/logout"> Logout</a>
                        </div>
                    </li>
                </ul>
            </nav>


        </header>
        <?php if (!empty($success) || !empty($error)) { ?>
            <div class="container m-t-20">
                <?php if (!empty($success)) { ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $success; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php } ?>
                <?php if (!empty($error)) { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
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
                <?= $maincontent; ?>
            </div>
        </section>
    </main>


    <script src="assets/vendor/jquery-ui/jquery-ui.min.js"></script>
    <script src="assets/vendor/popper/popper.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/vendor/select2/js/select2.full.min.js"></script>
    <script src="assets/vendor/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="assets/vendor/listjs/listjs.min.js"></script>
    <script src="assets/vendor/moment/moment.min.js"></script>
    <script src="assets/vendor/daterangepicker/daterangepicker.js"></script>
    <script src="assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <script src="assets/vendor/bootstrap-notify/bootstrap-notify.min.js"></script>
    <script src="assets/js/atmos.min.js"></script>
    <!--page specific scripts for demo-->
    <!--Additional Page includes-->
    <script src="assets/vendor/apexchart/apexcharts.min.js"></script>
    <!--chart data for current dashboard-->
    <script src="assets/js/custom.js?v=1.4.11"></script>
    <script src="assets/vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="assets/js/chartjs-util.js"></script>
    <script src="assets/js/chartjs-data.js?v=1"></script>
    <script src="assets/js/bootstrap-tagsinput.js"></script>

</body>

</html>