<?php
if($user_details->is_franchise == 'yes' && $user_details->int_login == '1')
{
    $this->load->library('user_lib');
    $get_token = $this->user_lib->getLoginToken($user_details->id);
}
else
{

}
$is_franchise = ($user_details->is_franchise == 'yes') ? 1 : 0;
$is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
$controller = $this->uri->segment(1);
$mehtod = $this->uri->segment(2);
$mehtod1 = $this->uri->segment(3);
if ($controller != '')
    if (!empty($mehtod)) {
        if (!empty($mehtod1)) {
            $url = $controller . '/' . $mehtod . '/' . $mehtod1;
        } else {
            $url = $controller . '/' . $mehtod;
        }
    } else {

        $url = $controller;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" name="viewport">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title><?php echo $page_title; ?></title>
    <base href="/">
    <link rel="icon" type="image/x-icon" href="<?= $this->config->item("s3_base_url");  ?>assets/favicon.png" />
    <link rel="icon" href="<?= $this->config->item("s3_base_url");  ?>assets/favicon.png" type="image/png" sizes="16x16">
    <link rel="stylesheet" href="assets/vendor/pace/pace.css">
    <script src="assets/vendor/pace/pace.min.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/jquery-scrollbar/jquery.scrollbar.css">
    <link rel="stylesheet" href="assets/vendor/select2/css/select2.min.css">
    <link rel="stylesheet" href="assets/vendor/jquery-ui/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="assets/vendor/timepicker/bootstrap-timepicker.min.css">
    <link rel="stylesheet" href="assets/fonts/jost/jost.css">
    <link rel="stylesheet" type="text/css" href="assets/fonts/materialdesignicons/materialdesignicons.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/atmos.min.css">
    <link rel="stylesheet" href="assets/vendor/datedropper/datedropper.min.css">
    <link rel="stylesheet" href="assets/vendor/dropzone/dropzone.css">
    <link rel="stylesheet" type="text/css" href="assets/css/custom.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap-tagsinput.css">
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-152000555-1"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-152000555-1');
    gtag('config', 'AW-369022235');
    </script>
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '474578230486042');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=474578230486042&ev=PageView&noscript=1"/></noscript>
    <style>
        .admin-header
        {
            padding:0px;
        }
        .admin-sidebar {
            background-color: #393f4d !important;
            margin-top: 64px;
            color: #fff;
        }
        .admin-sidebar .menu .menu-item .menu-link .menu-label
        {
            display: table-cell;
            vertical-align: middle;
            color: #fff;
            font-weight: bold;
        }
        .admin-sidebar .menu .menu-item>.menu-link:hover .icon-placeholder, .admin-sidebar .menu .menu-item>.menu-link:hover .menu-label
        {
            color: #fff !important;
        }

        .admin-sidebar .menu .menu-item .menu-link .menu-icon
        {
            position: relative;
            display: table-cell;
            width: 40px;
            height: 40px;
            margin-top: auto;
            margin-bottom: auto;
            margin-left: auto;
            text-align: center;
            vertical-align: middle;
            border-radius: .25rem;
            background: #393f4d;
            color: #fff;
            font-size: 22px;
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
        .apexcharts-toolbar
        {
            display: none !important;
        }
        .svg
        {
            height: 238px!important;
        }
        .pie-chart {
            background:
                radial-gradient(
                    circle closest-side,
                    transparent 66%,
                    white 0
                ),
                conic-gradient(
                    #4e79a7 0,
                    #4e79a7 38%,
                    #f28e2c 0,
                    #f28e2c 61%,
                    #e15759 0,
                    #e15759 77%,
                    #76b7b2 0,
                    #76b7b2 87%,
                    #59a14f 0,
                    #59a14f 93%,
                    #edc949 0,
                    #edc949 100%
            );
            position: relative;
            
            min-height: 312px;
            margin: 0;
            outline: 1px solid #ccc;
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
            border-radius: 0.2em;
            background: currentColor;
        }
        div#load_screen
        {
            background: #000;
            opacity: 0.5;
            position: fixed;
            z-index: 10;
            top: 0px;
            width: 100%;
            height: 1600px;
        }

        div#load_screen>div#loading
        {
            color: #fff;
            width: 120px;
            height: 24px;
            margin: 300px auto;
        }
        iframe
        {
            aspect-ratio: 16/9;
            width: 100%;
        }
    </style>
</head>
<body class="pace-done">
    <?php
    if($user_details->is_franchise == 'yes' || $user_details->login_role=='1') 
    {
        ?>
        <aside class="admin-sidebar">
            <div class="admin-sidebar-wrapper js-scrollbar">
                <ul class="menu">
                    <li class="menu-item">
                        <a href="dash" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Dashboard</span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-view-dashboard"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                    <li class="menu-item">
                 <?php if($user_details->is_user_heavy == 1) 
                        { ?>
                        <a href="form/booking_order" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">New Booking</span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-package-variant-closed"></i>
                            </span>
                        </a>
                    <?php }else{ ?>

                        <a href="form/create_order" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">New Booking</span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-package-variant-closed"></i>
                            </span>
                        </a>

                   <?php  } ?>
                    </li>
                    <?php if (in_array('cargo_orders', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="#" class="open-dropdown menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Booking
                                    <span class="menu-arrow"></span>
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-package-variant-closed"></i>
                                </span>
                            </a>
                            <!--submenu-->
                            <ul class="sub-menu">
                                <?php
                                if($user_details->login_role == '0') {?>
                                <li class="menu-item">
                                    <a href="orders/all" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2C</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-package-variant-closed"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                            <?php } ?>
                           
                                <li class="menu-item">
                                    <a href="orders/cargo" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2B</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-package-variant-closed"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                        <?php if($b2ch_orders_count > 0) 
                            { ?>
                            <li class="menu-item">
                                <a href="orders/b2ch" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">B2CH</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>

                            <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                    <?php if (in_array('cargo_shipments', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="#" class="open-dropdown menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Tracking
                                        <span class="menu-arrow"></span>
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-truck-fast"></i>
                                </span>
                            </a>
                            <!--submenu-->
                            
                            <ul class="sub-menu">
                            <?php
                                if($user_details->login_role == '0') {?>
                                <li class="menu-item">
                                    <a href="shipping/all" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2C</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-truck-fast"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                                <?php } ?>
                                <li class="menu-item">
                                    <a href="shipping/cargo" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2B</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-truck-fast"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>

                          <?php if($b2ch_orders_count > 0) 
                            { ?>
                            <li class="menu-item">
                                    <a href="shipping/b2ch" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2CH</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-truck-fast"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>

                            <?php } ?>

                            </ul>
                        </li>
                    <?php } ?>

                    <?php if (in_array('ndr', $user_details->permissions) && $is_child_account == 0) { ?>
                        <li class="menu-item">
                            <a href="ndr" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">NDR
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-shield-remove"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>

                    <?php                   
                     if (in_array('shipments', $user_details->permissions) && $user_details->parent_id >0) { ?>
                          <li class="menu-item">
                            <a href="#" class="open-dropdown menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Tracking
                                        <span class="menu-arrow"></span>
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-truck-fast"></i>
                                </span>
                            </a>
                            <!--submenu-->
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="shipping/all" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2C</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-truck-fast"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                                <li class="menu-item">
                                    <a href="shipping/cargo" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2B</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-truck-fast"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                            </ul>
                        </li>
                    <?php } ?>

                    <?php if (in_array('orders', $user_details->permissions) && $user_details->parent_id >0) { ?>
                    <li class="menu-item">
                            <a href="#" class="open-dropdown menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Booking
                                        <span class="menu-arrow"></span>
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-package-variant-closed"></i>
                                </span>
                            </a>
                            <!--submenu-->
                            <ul class="sub-menu">
                                <li class="menu-item">
                                    <a href="orders/all" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2C</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-package-variant-closed"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                                <li class="menu-item">
                                    <a href="orders/cargo" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2B</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-package-variant-closed"></i>
                                        </span>
                                    </a>
                                    <!--submenu-->
                                </li>
                            </ul>
                        </li>
                    <?php } ?>

                    <?php if ($is_child_account != 0 && $is_franchise==1) { ?>
                        <li class="menu-item">
                            <a href="franchise_ndr" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">NDR
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-shield-remove"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>
                    <?php if (in_array('billing', $user_details->permissions) && $is_child_account == 0) { ?>
                        <?php if (!in_array($user_details->account_id, array('1115', '1112', '2551', '2752', '5415','6293'))) { ?>
                            <li class="menu-item">
                                <a href="billing" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Billing
                                        </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-cash"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                    <?php } ?>
                        <!-- <li class="menu-item">
                            <a href="CargoPricingPlan" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Cargo Pricing Plan
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li> -->
                    <?php if (in_array('reports', $user_details->permissions) && $is_child_account == 0) { ?>
                        <li class="menu-item">
                            <a href="reports" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Reports
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-file-document"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>
                    <?php if (!empty($side_menu_custom)) { ?>
                    <?php foreach ($side_menu_custom as $side_menu_item) {
                        if (in_array($side_menu_item['permissions'], $user_details->permissions) && $is_child_account == 0) {
                    ?>
                        <li class="menu-item">
                            <a href="<?= $side_menu_item['url'] ?>" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name"><?= ucwords($side_menu_item['name']) ?>
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi <?= $side_menu_item['icon'] ?>"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } } ?>
                    <?php } ?>
 

                    <li class="menu-item">
                        <a href="pincode_serviceability" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Addons</span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-package-variant-closed"></i>
                            </span>
                        </a>
                    </li>
                   
                    <li class="menu-item">
                        <a href="setting/main" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Settings
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-settings"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                    <?php if($is_child_account == 0){ ?>
                    <li class="menu-item">
                        <a href="escalations" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Support
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-help"></i>
                            </span>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </aside>
        <?php
    }
    else
    {
    ?>
    <aside class="admin-sidebar">
        <div class="admin-sidebar-wrapper js-scrollbar">
            <ul class="menu">
                <li class="menu-item">
                    <a href="dash" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Dashboard</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-view-dashboard"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
                <?php if (in_array('orders', $user_details->permissions)) { ?>
                    <li class="menu-item">
                        <a href="orders/all" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Orders</span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-package-variant-closed"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>
                <?php if (in_array('shipments', $user_details->permissions)) { ?>
                    <li class="menu-item">
                        <a href="shipping/all" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Shipments
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-truck-fast"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>

                <?php if ($is_franchise) { ?>
                <?php if (in_array('cargo_orders', $user_details->permissions)) { ?>
                    <li class="menu-item">
                        <a href="orders/cargo" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Cargo Orders</span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-package-variant-closed"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>
                <?php if (in_array('cargo_shipments', $user_details->permissions)) { ?>
                    <li class="menu-item">
                        <a href="shipping/cargo" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Cargo Shipments
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-truck-fast"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>
                <?php } ?>
                
                <?php if (in_array('ndr', $user_details->permissions)) { ?>
                    <li class="menu-item">
                        <a href="ndr" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">NDR
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-shield-remove"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>
                <?php if (in_array('billing', $user_details->permissions)) { ?>
                    <?php if (!in_array($user_details->account_id, array('1115', '1112', '2551', '2752', '5415','6293'))) { ?>
                        <li class="menu-item">
                            <a href="billing" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Billing
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>
                <?php } ?>              

                <?php if (in_array('reports', $user_details->permissions)) { ?>
                    <li class="menu-item">
                        <a href="reports" class="menu-link">
                            <span class="menu-label">
                                <span class="menu-name">Reports
                                </span>
                            </span>
                            <span class="menu-icon">
                                <i class="mdi mdi-file-document"></i>
                            </span>
                        </a>
                        <!--submenu-->
                    </li>
                <?php } ?>
                <?php if (!empty($side_menu_custom)) { ?>
                    <?php foreach ($side_menu_custom as $side_menu_item) {
                        if (in_array($side_menu_item['permissions'], $user_details->permissions)) {
                    ?>
                            <li class="menu-item">
                                <a href="<?= $side_menu_item['url'] ?>" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"><?= ucwords($side_menu_item['name']) ?>
                                        </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi <?= $side_menu_item['icon'] ?>"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                    <?php
                        }
                    } ?>
                <?php } ?>
                <li class="menu-item">
                    <a href="escalations" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Escalations
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-help"></i>
                        </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="setting/main" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Settings
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-settings"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
                <li class="menu-item">
                    <a href="users/logout" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Logout
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-logout"></i>
                        </span>
                    </a>
                </li>
                <!-- <?php if ($user_details->verified != '0' || $user_details->parent_id != '0') { ?>
                <li class="menu-item">
                    <a href="escalations" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Support
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-help"></i>
                        </span>
                    </a>
                </li>
                <?php } ?> -->
            </ul>
        </div>
    </aside>
    <?php } ?>
    

    <main class="admin-main">
        <!--site header begins user-->
        <header class="admin-header">
            <p><img src="assets/company_logo/Logo.png" style="margin-left: 25px;margin-top: 10px;" alt="Xpressbees"></p>
            <a href="#" class="sidebar-toggle" data-toggleclass="sidebar-open" data-target="body"> </a>
            <?php
            if($user_details->is_franchise == 'no' && $user_details->login_role == 0 && $user_details->e_verified == '1')
            {
                if(!empty($company_details))
                {
                    if(strtolower($company_details->cmp_pan) != strtolower($company_details->gstin_pan_no))
                    {
                    ?>
                    <div class="col-md-4" style="font-size: 11px;font-weight: bold;color: #b00114;">
                    You have entered Mismatching Details of KYC PAN NUMBER & GSTIN PAN NUMBER, In case of mismatch of KYC PAN NUMBER & GSTIN PAN NUMBER, GST Credit will not be provided on GSTIN
                    </div>
                <?php
                    }
                } 
            }
            else
            {
            ?>
            
            <?php
            }
            ?>
            <nav class=" ml-auto">
                <ul class="nav align-items-center">
                    <li class="nav-item m-r-10" style="margin-left:1px;">
                        <?php 
                        if ($controller == 'shipping' && !empty($filter['search_for']))
                        {
                            $search_for  = $filter['search_for'];
                        }
                        else if ($controller == 'shipping' && !empty($filter['search_for']))
                        {
                            $search_for  = $filter['search_for'];
                        }
                        else
                        {
                            $search_for  = 'shipment B2C';
                            $url = 'shipping/all';
                        }
                        ?>
                        <form method="get" action="<?= base_url($url) ?>" id="AwbSerach">
                            <?php
                                $search_for = '';
                                if (!empty($filter['search_for']))
                                $search_for = $filter['search_for'];
                            ?>
                            <div class="input-group search-panel">
                                <div class="input-group-prepend">
                                    <button id="btnvalue" class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span id="search_concept"><?php echo empty($search_for) ? 'Shipment' : (($search_for == 'ndr') ? strtoupper($search_for) : ucfirst(str_replace('_', ' ', $search_for))); ?></span></button>
                                    <div class="dropdown-menu">
                                        <?php 
                                            if($user_details->login_role != '1')
                                            {?>
                                                <a class="dropdown-item searchByAwb" href="#shipment_(B2C)" value="shipment_B2C">Shipment (B2C)</a>
                                        
                                           <?php
                                            }
                                            ?>
                                        <?php  if (!empty($user_details->is_franchise) && !empty($is_franchise) && ($user_details->parent_id == 0)) {
                                            if (in_array('cargo_orders', $user_details->permissions)) { ?>
                                        <a class="dropdown-item searchByAwb" href="#shipment_(B2B)" value="shipment_B2B">Shipment (B2B)</a>
                                        <?php } 
                                        } else if (in_array('b2b', $user_details->permissions)) { ?>
                                            <?php if (in_array('cargo_orders', $user_details->permissions)) { ?>
                                                <a class="dropdown-item searchByAwb" href="#shipment_(B2B)" value="shipment_B2B">Shipment (B2B)</a>
                                                <?php }
                                        } else if ($user_details->login_role == '1') { ?>
                                            <a class="dropdown-item searchByAwb" href="#shipment_(B2B)" value="shipment_B2B">Shipment (B2B)</a>
                                       <?php }
                                        ?>
                                
                                    </div>
                                </div>
                                <input type="text" class="form-control" autocomplete="off" name="filter[awb_no]" placeholder="Search AWB Number(s)" aria-describedby="basic-addon2" required>
                                <input type="hidden" autocomplete="off" name="filter[start_date]" value="2019-01-01" placeholder="from">
                                <input type="hidden" autocomplete="off" name="filter[end_date]" value="<?php echo date('Y-m-d'); ?>" placeholder="to">
                                <input type="hidden" name="filter[search_for]" id="search_for" value="<?= $search_for ?>">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-sm btn-dark"><span class="mdi mdi-magnify" style="font-size: initial;"></span></button>
                                </div>
                            </div>
                        </form>
                    </li>
                    <?php
                    if(isset($this->session->userdata('user_info')->user_id))
                    {
                        $userId= $this->session->userdata('user_info')->user_id;
                    ?>
                    <li class="nav-item">
                    <a href="http://<?php echo $userId; ?>.ordrtrak.live/" target="_blank" class="btn btn-sm btn-info m-r-10"><i class="mdi mdi-cube-send"></i> Tracking</a>
                     
                     <!-- <a href="trk/track_order" target="_blank" class="btn btn-sm btn-info m-r-10"><i class="mdi mdi-cube-send"></i> Tracking Page</a>
                     -->
                    </li>
                    <?php
                    }
                    ?>
                    <?php
                    if($user_details->is_franchise == 'yes' || $user_details->login_role == '0')
                    {
                    ?>
                        <li class="nav-item">
                        <a href="setting/pincode_list_export" class="btn btn-sm btn-info m-r-10"><i class="mdi mdi-download"></i>B2C Pincodes</a>
                        </li>
                    
                    <?php
                    }
                    else
                    {
                    ?>
                    <li class="nav-item">
                        <a href="setting/pincodes" class="btn btn-sm btn-info m-r-10"><i class="mdi mdi-download"></i> Serviceable Pincodes</a>
                    </li>
                    <?php        
                    }
                    ?>
                    <?php if (in_array('billing', $user_details->permissions) && $is_child_account == 0) { ?>
                        <li class="nav-item">
                            <button class="btn btn-sm btn-light" data-toggle="tooltip" data-html="true">Balance &#8377;<?= (!empty($user_details->wallet_balance) ? round($user_details->wallet_balance, 2) : '0') ?></button>
                        </li>&nbsp;&nbsp;
                        <?php if($user_details->is_franchise == 'yes' || $user_details->is_rsc == 'yes' || $user_details->login_role == '1'  && $is_child_account == 0) { ?>
                        <li class="nav-item">
                            <button class="btn btn-sm btn-light" data-toggle="tooltip" data-html="true">Current Limit &#8377;<?= (!empty($user_details->wallet_limit) ? round($user_details->wallet_limit, 2) : '0') ?></button>
                        </li>
                        <?php } ?>
                            <?php if (($user_details->is_franchise == 'yes' || $user_details->is_rsc == 'yes' || $user_details->login_role == '1') && $user_details->verified == '3' || $user_details->verified == '1') { ?>
                            <li class="nav-item m-l-10">
                                <button class="btn btn-sm btn-success" style="background:#12263f!important;border: 1px solid #12263f!important;" data-toggle="modal" data-target=".recharge_wallet_form">
                                    <i class="mdi mdi-flash"></i> Recharge
                                </button>
                            </li>
                        <?php } ?>
                       
                    <?php } ?>
                    <li class="nav-item dropdown show">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><?= ($is_child_account > 0)? $franchise_child->fname :   $user_details->fname . ' ' . $user_details->lname; ?></a>
                        <div class="dropdown-menu  dropdown-menu-right">
                            <?php if (in_array('settings', $user_details->permissions) && $is_child_account == 0)
                            {
                                if($user_details->is_franchise == 'yes' || $user_details->login_role == '1')
                                {
                            ?>
                                <a class="dropdown-item" href="Quickkyc">Profile</a>
                            <?php
                                }
                                else
                                {
                            ?>
                                <a class="dropdown-item" href="ecomquickkyc">Profile</a>
                                <?php
                                }
                            }
                            ?>
                            <?php
                            if($user_details->int_login == '0')
                            {
                            ?>
                            
                            <?php
                            }
                            else
                            {
                            ?>
                            <a href="http://crossborderfranchise.xbees.in/users/intl_franchise_login/<?php echo $get_token;?>" target="_blank" class="dropdown-item">International Login</a>
                            <?php
                            }
                            ?>
                            <?php
                            if($user_details->email == 'demo@xpressbees.com' || $user_details->email == 'demo1@xpressbees.com')
                            {
                            ?>
                            
                            <?php
                            }
                            else
                            {
                            ?>
                                <a class="dropdown-item" href="setting">Settings</a>
                            <?php
                            }
                            ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="users/logout"> Logout</a>
                        </div>
                    </li>
                </ul>
           </nav>
           

        </header>
        <div class="js-error"></div>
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
            <div class="m-b-30" style="margin-bottom: 0px !important;">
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
    <div class="modal fade recharge_wallet_form" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content" id="fulfillment_info">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Upgrade Your Shipping Limit</h5>
                </div>
                <div class="modal-body">
                    <?php include VIEWPATH . 'billing/recharge_form.php'; ?>
                </div>
                <div class="modal-footer">
                    <?php if($user_details->is_franchise == 'no' && $user_details->freeze_remittance == '0')
                    {
                    ?>
                        <button type="button" data-toggle="modal" data-target=".adjust_wallet_from_remittance_popup" data-dismiss="modal" class="btn btn-outline-info btn-sm">Recharge from Remittance</button>
                    <?php
                    }
                    else
                    {
                    ?>
                    
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade adjust_wallet_from_remittance_popup" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content" id="fulfillment_info">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Recharge Wallet From COD Remittance</h5>
                </div>
                <div class="modal-body">
                    <?php include VIEWPATH . 'billing/remittance_recharge.php'; ?>
                </div>

                <div class="modal-footer">
                    <button type="button" data-toggle="modal" data-target=".recharge_wallet_form" data-dismiss="modal" class="btn btn-outline-info btn-sm">Recharge Online</button>
                    <button type="button" data-toggle="modal" data-target=".recharge_wallet_neft" data-dismiss="modal" class="btn btn-outline-info btn-sm">Pay NEFT</button>
                </div>


            </div>
        </div>
    </div>


    <div class="modal fade add_remove_tags" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content" id="add_remove_tags">

            </div>
        </div>
    </div>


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
    <script src="assets/vendor/timepicker/bootstrap-timepicker.min.js"></script>
    <script src="assets/vendor/datedropper/datedropper.min.js"></script>
    <script src="assets/vendor/dropzone/dropzone.js"></script>
    <script src="assets/js/form-data.js?v=1.0"></script>
    <script src="assets/vendor/apexchart/apexcharts.min.js"></script>
    <script src="assets/vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="assets/js/chartjs-util.js"></script>
    <script src="assets/js/chartjs-data.js"></script>
    <script src="assets/js/loader.js"></script>
    <link href="assets/css/loader.css" rel="stylesheet">
    <script src="assets/js/custom.js?v=1.4.12"></script>
    <script src="assets/js/bootstrap-tagsinput.js?v=1.4.4"></script>

    <!--<script src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="assets/js/googlechart-data.js"></script>-->
    <script>
        // $('.serchable-input').select2({ minimumInputLength: 3 });
        $('.serchable-input').select2({
            minimumInputLength: 3,
            placeholder: 'Select Consignor',    
                language: {
                    noResults: function() {
                    return `<button style="width: 100%" type="button"
                    class="btn btn-primary"
                    onClick='add_new()'>+ Add New Consignor</button>
                    </li>`;
                    }
                },
            
                escapeMarkup: function (markup) {
                    return markup;
                }
            });
            
        function add_new()
        {
            $('.serchable-input').val('new').trigger('change').select2('close');
        }
        $(document).ready(function()
        {
            $(".searchByAwb").on('click', function()
            {
                var url = $(this).attr("href").replace("#", "");
                $('#search_for').val(url);
                switch (url) {
                    case "shipment_(B2C)":
                        $("#AwbSerach").attr('action', '<?= base_url('shipping/all') ?>');
                        break;
                    case "shipment_(B2B)":
                        $("#AwbSerach").attr('action', '<?= base_url('shipping/cargo') ?>');
                        break;
                    default:
                        $("#AwbSerach").attr('action', '<?= base_url('shipping/all') ?>');
                }
            });

            $('.search-panel .dropdown-menu').find('a').click(function(e) {
                e.preventDefault();
                var param = $(this).attr("href").replace("#", "");
                var concept = $(this).html();
                $('.search-panel span#search_concept').html(concept);
                $('#search_for').val(param);
            });
        });
    </script>
</body>

</html>